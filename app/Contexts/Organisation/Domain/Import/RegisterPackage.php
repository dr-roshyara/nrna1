<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/**
 * S-5 (PBDIGIT-433; D-387, D-388; D-457; plan Rev 2.1 §5.0, §6.1): a submitted member register package P — immutable.
 * The package-level rules hold or the package is refused: a package id and row ids matching ^[A-Za-z0-9._-]{1,64}$,
 * row ids unique, a reference date that is a calendar date (ISO YYYY-MM-DD; "the date as of which the Organisation
 * declares the register true", D-398 TD-2), at least one row, rows in submitted order. "An attested package is never
 * changed" (D-388): there is no mutator.
 */
final readonly class RegisterPackage
{
    private const ID = '/^[A-Za-z0-9._-]{1,64}$/D';

    /** @param list<PackageRow> $rows */
    private function __construct(public string $id, public string $referenceDate, private array $rows)
    {
    }

    /**
     * S-5 Step 4, slice 4.4 (D-482; the Principal's package-id decision of 2026-12-02): the package-id rule this class
     * already applies at submission, exposed so a command can refuse a malformed id BEFORE any lock. Same constant, no
     * change to the pattern or to `submit`.
     */
    public static function isPackageId(string $value): bool
    {
        return preg_match(self::ID, $value) === 1;
    }

    public static function submit(string $id, string $referenceDate, PackageRow ...$rows): self
    {
        if (preg_match(self::ID, $id) !== 1) {
            throw new RegisterPackageRefused('A package id matches ^[A-Za-z0-9._-]{1,64}$.');
        }
        if (IsoDate::parse($referenceDate) === null) {
            throw new RegisterPackageRefused('The reference date must be an ISO calendar date: YYYY-MM-DD.');
        }
        if ($rows === []) {
            throw new RegisterPackageRefused('A package has at least one row.');
        }
        $seen = [];
        foreach ($rows as $row) {
            if (preg_match(self::ID, $row->row) !== 1) {
                throw new RegisterPackageRefused('A row id matches ^[A-Za-z0-9._-]{1,64}$.');
            }
            if (isset($seen["\0" . $row->row])) {
                throw new RegisterPackageRefused("The row id '{$row->row}' appears twice.");
            }
            $seen["\0" . $row->row] = true;
        }

        return new self($id, $referenceDate, array_values($rows));
    }

    /** @return list<PackageRow> in submitted order */
    public function rows(): array
    {
        return $this->rows;
    }
}
