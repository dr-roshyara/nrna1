<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-6e (PBDIGIT-419; D-452 D-S1 (A); plan Rev 2.1 §5.2): the founding-registrar eligibility rule, ONE implementation
 * shared by
 * - the internal recording authority `FoundingRegistrarRecordingAuthority` (GB-1, D-431), which adds its own office
 *   check between the holder and the commencement step and keeps its answers unchanged, and
 * - the published `FoundingRegistrarQuery` (D-433 Q-1), which asks "is this person the registrar on this day, with its
 *   documents filed" WITHOUT the office.
 *
 * The steps are separate so that each caller keeps its order of checks and reads: holder and commencement read nothing;
 * documents are read last, statutes first, stopping at the first one not filed (D-148: recorded from the filed statutes
 * and the naming decision). Internal, not published. Never consults a bootstrap binding (D-391 (5); guarded by
 * `tests/Architecture/GovernanceRecordingAuthorityBoundaryTest.php`).
 */
final readonly class FoundingRegistrarEligibility
{
    public function __construct(
        private FoundingRegistrarRepository $registrars,
        private FiledDocuments $filed,
    ) {
    }

    /** The organisation's recorded founding registrar, or null when none is recorded (D-167: undetermined). */
    public function registrarOf(TenantId $organisation): ?FoundingRegistrar
    {
        return $this->registrars->findFoundingRegistrar($organisation);
    }

    public function isHolder(FoundingRegistrar $registrar, PersonRef $person): bool
    {
        return $registrar->holder->equals($person);
    }

    /** The commencement day itself counts. */
    public function hasCommenced(FoundingRegistrar $registrar, Day $day): bool
    {
        return !$day->isBefore($registrar->from);
    }

    /** The first founding document not filed for THIS organisation (statutes first), or null when both are filed. */
    public function firstUnfiledDocument(TenantId $organisation, FoundingRegistrar $registrar): ?string
    {
        foreach ([$registrar->statutesRef, $registrar->namingDecisionRef] as $document) {
            if (!$this->filed->isFiled($organisation, $document)) {
                return $document;
            }
        }

        return null;
    }

    /** Registrar recorded, this person its holder, the day not before its commencement, both documents filed. No office. */
    public function isEligible(TenantId $organisation, PersonRef $person, Day $day): bool
    {
        $registrar = $this->registrarOf($organisation);

        return $registrar !== null
            && $this->isHolder($registrar, $person)
            && $this->hasCommenced($registrar, $day)
            && $this->firstUnfiledDocument($organisation, $registrar) === null;
    }
}
