<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application;

use App\Contexts\Platform\Application\Ports\BootstrapClaims;
use App\Contexts\Platform\Application\Ports\FounderDocuments;
use App\Contexts\Platform\Application\Ports\FoundingRegistrars;
use App\Contexts\Platform\Application\Ports\FoundingStepLog;
use App\Contexts\Platform\Application\Ports\RegistrarCodeDelivery;
use App\Contexts\Platform\Application\Ports\RegistrarReferences;
use App\Contexts\Platform\Application\Ports\ServedOrganisationRepository;
use App\Contexts\Platform\Application\Ports\SyntheticPilots;
use App\Contexts\Platform\Domain\PlatformStatus;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1, founding step 6 INSIDE the dedicated provisioning process, routed to its one organisation
 * (D-433 Q-4; Platform design F-02; I-TDD-02 §9.2–9.3). Provisioning is a technical operation acting for the
 * organisation (D-166); it records evidence and confers no authority (D-148, D-385).
 *
 * 0. the gates again, inside the process (Q-8: synthetic pilot; `provisioning`);
 * 1. 6a/6b: file the statutes and the naming decision (GB-1);
 * 2. 6c: R = the reference for the local entry `founding:registrar` (Q-5);
 * 3. 6b: the founding registrar recorded, person = R (Q-6), from the filed documents;
 * 4. §9.3: unless a code was already delivered, the bootstrap op id is recorded in the step log BEFORE Identity is
 *    called; the claim is issued; if the retry of an undelivered op answers "already issued" (no code, INV-CLM-5),
 *    delivery is uncertain, so a NEW op id makes a deliberate reissue;
 * 5. 6d: the code delivered once to the submitted address; then the op is marked delivered.
 * Every step is idempotent; any refusal stops the sequence (FoundingStepRefused), and repeating the step resumes it.
 */
final class WriteFoundingRecords
{
    public const REGISTRAR_ENTRY = 'founding:registrar';

    public function __construct(
        private readonly ServedOrganisationRepository $registry,
        private readonly SyntheticPilots $pilots,
        private readonly FounderDocuments $documents,
        private readonly RegistrarReferences $references,
        private readonly FoundingRegistrars $registrars,
        private readonly FoundingStepLog $log,
        private readonly BootstrapClaims $claims,
        private readonly RegistrarCodeDelivery $delivery,
    ) {
    }

    /** @throws FoundingRefused | FoundingStepRefused */
    public function write(TenantId $id, FoundingSubmission $s): void
    {
        $o = $this->registry->find($id) ?? throw new FoundingRefused("Organisation {$id->value()} is not in the registry.");
        if ($o->status() !== PlatformStatus::Provisioning) {
            throw new FoundingRefused("Organisation {$id->value()} is not provisioning; founding records are written only before it is operational.");
        }
        if (!$this->pilots->permits($id)) {
            throw new FoundingRefused("Organisation {$id->value()} is not a synthetic pilot in development or test (D-427, D-433).");
        }

        foreach ($s->documents() as $d) {
            $this->documents->file($id, $d['ref'], $d['mediaType'], $d['bytes'], $d['expectedFingerprint']);
        }
        $r = $this->references->referenceFor($id, self::REGISTRAR_ENTRY);
        $this->registrars->record($id, $s->registrarOffice, $r, $s->registrarFrom, $s->statutesRef, $s->namingDecisionRef);

        $current = $this->log->currentBootstrapOperation($id);
        if ($current !== null && $current['delivered']) {
            return;   // settled: the code was delivered (or redeemed) once; nothing is sent again
        }
        if (!$this->delivery->accepts($s->registrarAddress())) {
            // review S6c1-8: never ask Identity for a code that could not be delivered
            throw new FoundingStepRefused("No delivery of the founding registrar's code is available for organisation {$id->value()}; no code was requested.");
        }
        $op = $current['opId'] ?? $this->log->startBootstrapOperation($id);
        $issue = $this->claims->issue($id, $r, $s->namingDecisionRef, $op);
        if (!$issue->isNew() && !$issue->isRedeemed()) {
            $op = $this->log->startBootstrapOperation($id);   // deliberate reissue (§9.3): the earlier code's delivery is uncertain
            $issue = $this->claims->issue($id, $r, $s->namingDecisionRef, $op);
            if (!$issue->isNew() && !$issue->isRedeemed()) {
                throw new FoundingStepRefused("The bootstrap claim of organisation {$id->value()} could not be reissued.");
            }
        }
        if ($issue->isRedeemed()) {
            // review S6c1-2: the registrar has already redeemed a bootstrap code (a crash came after the delivery): nothing
            // is left to deliver. The latest operation is marked, so a repeat returns at once instead of refusing for ever.
            $this->log->markDelivered($id, $op);

            return;
        }
        if (($this->log->currentBootstrapOperation($id)['opId'] ?? null) !== $op) {
            // review S6c1-1, behind the per-organisation lock: a concurrent run started a newer operation, so this code is
            // (or will be) revoked; delivering it would replace the valid one. Nothing is delivered; repeat the step.
            throw new FoundingStepRefused("A concurrent founding run superseded this one for organisation {$id->value()}; nothing was delivered.");
        }
        $this->delivery->deliver($id, $s->registrarAddress(), (string) $issue->code);
        $this->log->markDelivered($id, $op);
    }
}
