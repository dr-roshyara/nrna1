<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestation;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestationsAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestationsOutcome;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationOutcome;
use App\Contexts\Governance\Application\Organisational\RegisterAttestationLookup;
use App\Contexts\Governance\Application\Organisational\RegisterPackageAttestations;
use App\Contexts\Organisation\Application\Import\Ports\AttestationAnswerUnexpected;
use App\Contexts\Organisation\Application\Import\Ports\AttestationReads;
use App\Contexts\Organisation\Application\Import\Ports\CitedPartAnswer;
use App\Contexts\Organisation\Application\Import\Ports\PackageAttestationsList;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\AttestedPart;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 4, slice 4.1 (PBDIGIT-433; plan Rev 2.3 §C; D-473 G1, G4): Organisation's anti-corruption adapter towards
 * Governance's PUBLISHED attestation reads — C-1 (`RegisterAttestationLookup`) and GB-4 (`RegisterPackageAttestations`).
 * Organisation's Domain and Application import nothing of Governance (D-376); only this Infrastructure class does, and
 * only published language (the seven C-1 / GB-4 types of D-457 Q-S5-13 (i), plus the already published GovernanceDays).
 *
 * - **Semantics unchanged:** Governance's outcome and its items are carried as given; nothing is inferred, nothing is
 *   classified here (Governance's own Conflicting verdict is carried; the six-field comparison is slice 4.2's).
 * - **Every current outcome case is mapped explicitly.** The `default` arm is unreachable by construction for the
 *   current closed enums; it stays as a fail-closed safeguard for a case added later, which the `cases()` tests turn
 *   RED first (M2).
 * - **Reasons:** only `boundary-not-closed` and `basis-not-established` pass; any other → AttestationAnswerUnexpected.
 *   A Found answer missing any field it must carry → AttestationAnswerUnexpected (fail closed).
 * - **Days:** Governance day ordinals become Organisation `CalendarDate`s through `GovernanceDays::dateOf` only (the one
 *   conversion, D-356, D-412); an ordinal out of range propagates `GovernanceDays`'s own refusal.
 * - **Failures propagate:** a non-routed organisation (`NotTheRoutedOrganisation`), an open transaction (Governance's
 *   `\LogicException`), a malformed citation or package id (`\InvalidArgumentException`) and store failures are not
 *   caught. Ask outside any transaction; the reads close Governance's boundary (their only write).
 *
 * Bound in `OrganisationServiceProvider`, development and test only (D-288). No production caller (D-455).
 */
final readonly class GovernanceAttestationReads implements AttestationReads
{
    public function __construct(private RegisterAttestationLookup $lookup, private RegisterPackageAttestations $packages)
    {
    }

    public function part(TenantId $organisation, string $resolutionRef, string $partRef): CitedPartAnswer
    {
        return self::citedPartAnswer($this->lookup->find($organisation, $resolutionRef, $partRef));
    }

    public function ofPackage(TenantId $organisation, string $package): PackageAttestationsList
    {
        return self::packageAttestationsList($this->packages->list($organisation, $package));
    }

    /** C-1 → Organisation (public for the `cases()` exhaustiveness tests, which build answers with C-1's own factories). */
    public static function citedPartAnswer(RegisterAttestationAnswer $answer): CitedPartAnswer
    {
        return match ($answer->outcome) {
            RegisterAttestationOutcome::Found => CitedPartAnswer::found(self::foundPart($answer)),
            RegisterAttestationOutcome::NotFound => CitedPartAnswer::notFound(),
            RegisterAttestationOutcome::Unknown => CitedPartAnswer::unknown(self::listedReason($answer->reason, 'C-1')),
            default => throw new AttestationAnswerUnexpected("C-1 answered an outcome Organisation does not map: {$answer->outcome->value}."),
        };
    }

    /** GB-4 → Organisation (public for the `cases()` exhaustiveness tests, which build answers with GB-4's own factories). */
    public static function packageAttestationsList(PackageAttestationsAnswer $answer): PackageAttestationsList
    {
        return match ($answer->outcome) {
            PackageAttestationsOutcome::None => PackageAttestationsList::none(),
            PackageAttestationsOutcome::Consistent => PackageAttestationsList::consistent(self::items($answer)),
            PackageAttestationsOutcome::Conflicting => PackageAttestationsList::conflicting(self::items($answer)),
            PackageAttestationsOutcome::Unknown => PackageAttestationsList::unknown(self::listedReason($answer->reason, 'GB-4')),
            default => throw new AttestationAnswerUnexpected("GB-4 answered an outcome Organisation does not map: {$answer->outcome->value}."),
        };
    }

    private static function foundPart(RegisterAttestationAnswer $a): AttestedPart
    {
        $missing = static fn (string $field): never => throw new AttestationAnswerUnexpected("C-1 answered Found without {$field}.");

        return AttestedPart::of(
            $a->resolutionRef ?? $missing('resolutionRef'),
            $a->partRef ?? $missing('partRef'),
            $a->package ?? $missing('package'),
            $a->packageFingerprint ?? $missing('packageFingerprint'),
            $a->snapshot ?? $missing('snapshot'),
            $a->snapshotFingerprint ?? $missing('snapshotFingerprint'),
            $a->referenceDate ?? $missing('referenceDate'),
            $a->validationVersion ?? $missing('validationVersion'),
            self::date($a->decisionDay ?? $missing('decisionDay')),
            self::date($a->effectiveDay ?? $missing('effectiveDay')),
        );
    }

    /** @return list<AttestedPart> in Governance's order */
    private static function items(PackageAttestationsAnswer $answer): array
    {
        return array_map(static fn (PackageAttestation $a): AttestedPart => AttestedPart::of($a->resolutionRef, $a->partRef, $a->package,
            $a->packageFingerprint, $a->snapshot, $a->snapshotFingerprint, $a->referenceDate, $a->validationVersion,
            self::date($a->decisionDay), self::date($a->effectiveDay)), array_values($answer->attestations));
    }

    private static function listedReason(?string $reason, string $read): string
    {
        if ($reason === null || !CitedPartAnswer::isListedReason($reason)) {
            throw new AttestationAnswerUnexpected("{$read} answered Unknown with an unlisted reason: '" . ($reason ?? 'null') . "'.");
        }

        return $reason;
    }

    /** @throws \InvalidArgumentException GovernanceDays's own refusal of an ordinal out of range, unchanged */
    private static function date(int $governanceDay): CalendarDate
    {
        [$year, $month, $day] = GovernanceDays::dateOf($governanceDay);

        return CalendarDate::of($year, $month, $day);
    }
}
