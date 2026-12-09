<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/**
 * S-5 Step 4 (PBDIGIT-433; plan Rev 2.3 §C; D-476): why the pre-checks refuse an attested package. The string is the
 * refused run's stored reason (migration 500400 `org_import_runs_reason`); **only the reason is stored**.
 *
 * `retryable()` is DERIVED, never stored: true means a new run may succeed later (the cause can pass: Governance's
 * boundary closes, the calendar answers, time moves on); there is no automatic retry. `run-in-progress` and
 * `package-unknown` are results only and never recorded, so they are not reasons here.
 */
enum PreCheckRefusal: string
{
    case PackageIntegrity = 'package-integrity';
    case AttestationMismatch = 'attestation-mismatch';
    case AttestationUnavailable = 'attestation-unavailable';
    case AttestationUnreadable = 'attestation-unreadable';
    case ConflictingAttestations = 'conflicting-attestations';
    case CalendarUnavailable = 'calendar-unavailable';
    case NoOrganisationToday = 'no-organisation-today';
    case ReferenceDateInFuture = 'reference-date-in-future';
    case AttestationNotYetInEffect = 'attestation-not-yet-in-effect';

    public function retryable(): bool
    {
        return match ($this) {
            self::AttestationUnavailable, self::CalendarUnavailable, self::ReferenceDateInFuture, self::AttestationNotYetInEffect => true,
            self::PackageIntegrity, self::AttestationMismatch, self::AttestationUnreadable, self::ConflictingAttestations, self::NoOrganisationToday => false,
        };
    }
}
