<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure;

use App\Contexts\Governance\Application\Organisational\BootstrapFoundingRegistrar;
use App\Contexts\Governance\Application\Organisational\BootstrapFoundingRegistrarHandler;
use App\Contexts\Governance\Application\Organisational\FileFoundingDocument;
use App\Contexts\Governance\Application\Organisational\FileFoundingDocumentHandler;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Platform\Application\Ports\FounderDocuments;
use App\Contexts\Platform\Application\Ports\FoundingRegistrars;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (D-433 Q-4, Q-6; I-TDD-02 §9.2 6a/6b): Platform's founding ports answered by GOVERNANCE's own
 * application commands — the GB-1 filing command and BootstrapFoundingRegistrar — never by Governance's tables.
 * Consumer-owned ports with the adapter in Platform Infrastructure (the pattern of IdentityBindingsAdapter), each
 * import recorded in the architecture-ratchet baseline under D-433. It runs only inside the dedicated provisioning
 * process, routed to its one organisation, so the handlers' routed ports reach that organisation's database only.
 *
 * - filing: recorded or replayed (the same content) is fine; any refusal throws with its named reason;
 * - the founding registrar: recorded or replayed is fine (the idempotency key is fixed per organisation, so a repeat of
 *   step 6 replays); its start day is the founding decision's date as a Governance Day (GovernanceDays, D-412).
 * A refusal message names the reason and the reference only: never document bytes, never the address.
 */
final class GovernanceFoundingRecords implements FounderDocuments, FoundingRegistrars
{
    private const REGISTRAR_KEY = 'platform-founding-step-6:founding-registrar';

    public function __construct(
        private readonly FileFoundingDocumentHandler $filing,
        private readonly BootstrapFoundingRegistrarHandler $registrars,
    ) {
    }

    public function file(TenantId $organisation, string $ref, string $mediaType, string $bytes, string $expectedFingerprint): void
    {
        $outcome = $this->filing->handle(new FileFoundingDocument($organisation->value(), $ref, $mediaType, $bytes, $expectedFingerprint));
        if ($outcome->kind !== OutcomeKind::Recorded && $outcome->kind !== OutcomeKind::Replayed) {
            throw new FoundingStepRefused(sprintf('The founding document %s was not filed (%s).', $ref, $outcome->refusal?->value ?? $outcome->kind->value));
        }
    }

    public function record(TenantId $organisation, string $office, string $person, string $fromDate, string $statutesRef, string $namingDecisionRef): void
    {
        [$y, $m, $d] = array_map('intval', explode('-', $fromDate));
        $outcome = $this->registrars->handle(new BootstrapFoundingRegistrar($organisation->value(), $office, $person,
            GovernanceDays::dayOf($y, $m, $d), $statutesRef, $namingDecisionRef, self::REGISTRAR_KEY));
        if ($outcome->kind !== OutcomeKind::Recorded && $outcome->kind !== OutcomeKind::Replayed) {
            throw new FoundingStepRefused(sprintf('The founding registrar was not recorded (%s%s).',
                $outcome->refusal?->value ?? $outcome->violation?->value ?? $outcome->kind->value, $outcome->detail === null ? '' : ': ' . $outcome->detail));
        }
    }
}
