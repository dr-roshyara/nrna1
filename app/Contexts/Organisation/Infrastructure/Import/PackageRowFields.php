<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsRefused;

/**
 * S-5 (plan Rev 2.1 §5.0): the six fields of one register row EXACTLY as fingerprinted — the closed schema. Values are
 * the submitted strings (or null), unvalidated here: validation is the snapshot's job; the fingerprint covers what was
 * submitted. Only `row` is never null (it identifies the row within the package).
 *
 * S5S1-1 (D-458): parameters are checked at run time, so a caller without strict_types cannot turn 1 or true into "1".
 */
final readonly class PackageRowFields
{
    public string $row;
    public ?string $memberNumber;
    public ?string $name;
    public ?string $startDate;
    public ?string $termEnd;
    public ?string $contactEmail;

    public function __construct(mixed $row, mixed $memberNumber, mixed $name, mixed $startDate, mixed $termEnd, mixed $contactEmail)
    {
        $this->row = FieldValues::string($row, 'row');
        $this->memberNumber = FieldValues::nullableString($memberNumber, 'memberNumber');
        $this->name = FieldValues::nullableString($name, 'name');
        $this->startDate = FieldValues::nullableString($startDate, 'startDate');
        $this->termEnd = FieldValues::nullableString($termEnd, 'termEnd');
        $this->contactEmail = FieldValues::nullableString($contactEmail, 'contactEmail');
    }
}
