<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

use App\Contexts\Organisation\Domain\People\ContactEmail;
use App\Contexts\Organisation\Domain\People\InvalidPersonValue;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonName;

/**
 * S-5 (PBDIGIT-433; D-457; plan Rev 2.1 §5.1): the row-outcome rules of validation version `organisation-import/v1`, in
 * the plan's order — the first rule that applies decides. Pure: the number holdings come from the Application layer.
 *
 *  1 shape: no start → Refused start-date-unavailable (D-345); start/term end not a calendar date, name or contact
 *    invalid → Refused invalid-shape:<field> (D-388; contact Q-S5-8 (a)). A blank name is ABSENT, not invalid (Q-S5-5).
 *  2 member number missing/empty → Held member-number-missing; invalid → Held member-number-invalid (D-414 (i), D-446)
 *  3 a valid number on two or more rows → Held member-number-duplicated, every such row (D-388)
 *  4 start after the reference date → Refused start-after-reference-date (D-439 T-3)
 *  5 term end ≤ start → Held contradictory-term (Q-S5-11 (a); D-388, D-414 (i))
 *  6 the number held by a record not created from this (package, row) → Held number-already-held (Q-S5-9 (b))
 *  7 held by the record created from this row → continue (own record)
 *  8 no term end → ImportableProjectedLapsed (D-390);  9 otherwise → Importable.
 *  A term already ended before the reference date is Importable as given (D-388, D-390; S5V-12).
 */
final class RegisterValidation
{
    public const VERSION = 'organisation-import/v1';

    /**
     * @param array<string, NumberHolding> $holdings member number → who holds it today (absent = nobody)
     * @return list<RowOutcome> one per row, in row order
     */
    public static function validate(RegisterPackage $package, array $holdings): array
    {
        // S5S2-2 (D-459): an unexpected holdings value fails closed — it is never read as "nobody holds this number"
        foreach ($holdings as $number => $holding) {
            if (!$holding instanceof NumberHolding) {
                throw new \InvalidArgumentException("The holding of member number '{$number}' is not a NumberHolding.");
            }
        }
        $reference = IsoDate::parse($package->referenceDate);
        $counts = [];
        foreach ($package->rows() as $row) {
            $number = self::validNumber($row->memberNumber);
            if ($number !== null) {
                $counts["\0" . $number] = ($counts["\0" . $number] ?? 0) + 1;
            }
        }

        $outcomes = [];
        foreach ($package->rows() as $row) {
            $outcomes[] = self::rowOutcome($row, $reference, $counts, $holdings);
        }

        return $outcomes;
    }

    /** @param array<string, int> $counts @param array<string, NumberHolding> $holdings */
    private static function rowOutcome(PackageRow $row, ?\App\Contexts\Organisation\Domain\Calendar\CalendarDate $reference, array $counts, array $holdings): RowOutcome
    {
        $refuse = static fn (string $reason): RowOutcome => RowOutcome::of($row->row, OutcomeKind::Refused, $reason);
        $hold = static fn (string $reason): RowOutcome => RowOutcome::of($row->row, OutcomeKind::Held, $reason);

        // 1 shape
        if ($row->startDate === null || $row->startDate === '') {
            return $refuse('start-date-unavailable');
        }
        $start = IsoDate::parse($row->startDate);
        if ($start === null) {
            return $refuse('invalid-shape:startDate');
        }
        $end = $row->termEnd === null ? null : IsoDate::parse($row->termEnd);
        if ($row->termEnd !== null && $end === null) {
            return $refuse('invalid-shape:termEnd');
        }
        if ($row->name !== null && trim($row->name) !== '' && !self::isValid(static fn () => PersonName::fromString($row->name))) {
            return $refuse('invalid-shape:name');
        }
        if ($row->contactEmail !== null && !self::isValid(static fn () => ContactEmail::fromString($row->contactEmail))) {
            return $refuse('invalid-shape:contactEmail');
        }

        // 2 member number
        if ($row->memberNumber === null || $row->memberNumber === '') {
            return $hold('member-number-missing');
        }
        $number = self::validNumber($row->memberNumber);
        if ($number === null) {
            return $hold('member-number-invalid');
        }

        // 3 duplicated within the package
        if (($counts["\0" . $number] ?? 0) > 1) {
            return $hold('member-number-duplicated');
        }

        // 4 start after the reference date
        if ($reference !== null && $reference->isBefore($start)) {
            return $refuse('start-after-reference-date');
        }

        // 5 contradictory term
        if ($end !== null && !$start->isBefore($end)) {
            return $hold('contradictory-term');
        }

        // 6 / 7 who holds the number
        if (($holdings[$number] ?? null) === NumberHolding::OtherRecord) {
            return $hold('number-already-held');
        }

        // 8 / 9
        return RowOutcome::of($row->row, $end === null ? OutcomeKind::ImportableProjectedLapsed : OutcomeKind::Importable, null);
    }

    private static function validNumber(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return self::isValid(static fn () => MemberNumber::fromString($value)) ? $value : null;
    }

    /** @param \Closure(): mixed $construct */
    private static function isValid(\Closure $construct): bool
    {
        try {
            $construct();

            return true;
        } catch (InvalidPersonValue) {
            return false;
        }
    }
}
