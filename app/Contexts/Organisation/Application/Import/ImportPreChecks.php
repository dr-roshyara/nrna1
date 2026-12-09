<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Application\Import\Ports\AttestationAnswerUnexpected;
use App\Contexts\Organisation\Application\Import\Ports\CitedPartAnswer;
use App\Contexts\Organisation\Application\Import\Ports\PackageAttestationsList;
use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;
use App\Contexts\Organisation\Application\Published\CalendarRefusal;
use App\Contexts\Organisation\Application\Published\LocalDateAnswer;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\AttestedPart;
use App\Contexts\Organisation\Domain\Import\PreCheckRefusal;

/**
 * S-5 Step 4, slice 4.2 (PBDIGIT-433; plan Rev 2.3 §C "ImportPreChecks"; D-476): the three pre-check stages of plan
 * §6.1 steps 3–5, PURE — no I/O, no clock, no store, no Governance. Each stage returns `null` (pass) or the FIRST refusal
 * of its own stage. The handler (slice 4.4) reads one input at a time and calls the stages in order, stopping at the
 * first refusal (S4P-6); this class does not decide that order across stages.
 *
 * **The six attested fields** (D-397, Q-S5-10 (a)) are compared by exact string equality — no trim, no case folding:
 * package ↔ P's id, packageFingerprint ↔ fp(P), snapshot ↔ V's id, snapshotFingerprint ↔ fp(V), referenceDate ↔ P's
 * reference date as stored, validationVersion ↔ V's validation version.
 *
 * A pass states only that the evidence agrees with the stored package and the dates allow it now: **found is not
 * authority** (C-2 is Step 5's).
 */
final readonly class ImportPreChecks
{
    /** Stage 1 (C-1): the cited part exists and attests exactly the stored package and snapshot. */
    public function citedPart(CitedPartAnswer $answer, StoredSubmission $stored): ?PreCheckRefusal
    {
        if ($answer->isUnknown()) {
            return self::unknown($answer->reason);
        }
        if ($answer->isNotFound() || $answer->part === null) {
            return PreCheckRefusal::AttestationMismatch;
        }

        return self::sixFields($answer->part) === [$stored->package->id, $stored->packageFingerprint, $stored->snapshot->id,
            $stored->snapshotFingerprint, $stored->package->referenceDate, $stored->snapshot->validationVersion]
            ? null
            : PreCheckRefusal::AttestationMismatch;
    }

    /**
     * Stage 2 (GB-4): every recorded attestation of the package agrees with the cited part on all six fields, and the
     * cited part is among them. Governance's own `conflicting` verdict refuses even if the comparison would pass;
     * identical duplicates pass (Q-G2).
     */
    public function packageAttestations(PackageAttestationsList $list, AttestedPart $cited): ?PreCheckRefusal
    {
        if ($list->isUnknown()) {
            return self::unknown($list->reason);
        }
        if ($list->isConflicting()) {
            return PreCheckRefusal::ConflictingAttestations;
        }
        $listed = false;
        foreach ($list->attestations as $attestation) {
            if (self::sixFields($attestation) !== self::sixFields($cited)) {
                return PreCheckRefusal::ConflictingAttestations;
            }
            $listed = $listed || ($attestation->resolutionRef === $cited->resolutionRef && $attestation->partRef === $cited->partRef);
        }

        return $listed ? null : PreCheckRefusal::ConflictingAttestations;
    }

    /**
     * Stage 3 (dates; Q-S5-12 (a), S5V-4): the organisation's today, read ONCE by the handler, then
     * referenceDate ≤ today, and today ≥ the effective day and ≥ the decision day. Equality passes.
     * `$referenceDate` is P's reference date already parsed by the handler (an unparseable one is `package-integrity`
     * there, before any read).
     *
     * @throws AttestationAnswerUnexpected a calendar refusal this stage does not map (unreachable by construction today;
     *         kept as a fail-closed safeguard; the `cases()` test turns RED first if a case is added)
     */
    public function dates(LocalDateAnswer $today, CalendarDate $referenceDate, AttestedPart $cited): ?PreCheckRefusal
    {
        if ($today->isRefused()) {
            return match ($today->refusal()) {
                CalendarRefusal::Unavailable => PreCheckRefusal::CalendarUnavailable,
                CalendarRefusal::NotEstablished, CalendarRefusal::BeforeCalendar => PreCheckRefusal::NoOrganisationToday,
                default => throw new AttestationAnswerUnexpected('The organisation calendar refused with a reason the pre-checks do not map.'),
            };
        }
        $day = CalendarDate::of((int) $today->year(), (int) $today->month(), (int) $today->day());
        if ($day->isBefore($referenceDate)) {
            return PreCheckRefusal::ReferenceDateInFuture;
        }
        if ($day->isBefore($cited->effectiveDate) || $day->isBefore($cited->decisionDate)) {
            return PreCheckRefusal::AttestationNotYetInEffect;
        }

        return null;
    }

    /** @return list<string> the six attested fields, in one fixed order */
    private static function sixFields(AttestedPart $p): array
    {
        return [$p->package, $p->packageFingerprint, $p->snapshot, $p->snapshotFingerprint, $p->referenceDate, $p->validationVersion];
    }

    /** The port admits only the two listed reasons; anything else is not interpreted (fail closed). */
    private static function unknown(?string $reason): PreCheckRefusal
    {
        return match ($reason) {
            CitedPartAnswer::BOUNDARY_NOT_CLOSED => PreCheckRefusal::AttestationUnavailable,
            CitedPartAnswer::BASIS_NOT_ESTABLISHED => PreCheckRefusal::AttestationUnreadable,
            default => throw new AttestationAnswerUnexpected("An unknown answer with an unlisted reason: '" . ($reason ?? 'null') . "'."),
        };
    }
}
