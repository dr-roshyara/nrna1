<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/**
 * S-5 (PBDIGIT-433; plan Rev 2.1 §5.0): one register row exactly as submitted — the closed six-field schema. Values are
 * raw strings or null; their meaning is judged by RegisterValidation (§5.1), never here. The row id is checked by the
 * package (§5.0).
 *
 * S5S2-4 (D-459): the parameters are checked at run time, so a caller without strict_types cannot turn 1 or true into
 * "1" here (the fingerprint would then treat them as the same row).
 */
final readonly class PackageRow
{
    public string $row;
    public ?string $memberNumber;
    public ?string $name;
    public ?string $startDate;
    public ?string $termEnd;
    public ?string $contactEmail;

    public function __construct(mixed $row, mixed $memberNumber, mixed $name, mixed $startDate, mixed $termEnd, mixed $contactEmail)
    {
        if (!is_string($row)) {
            throw new RegisterPackageRefused('A row id is a string.');
        }
        foreach (['memberNumber' => $memberNumber, 'name' => $name, 'startDate' => $startDate, 'termEnd' => $termEnd, 'contactEmail' => $contactEmail] as $field => $value) {
            if ($value !== null && !is_string($value)) {
                throw new RegisterPackageRefused("The row field '{$field}' is a string or null.");
            }
            if ($value !== null && !mb_check_encoding($value, 'UTF-8')) {   // S5S2-4 (D-459): refused at the Domain boundary
                throw new RegisterPackageRefused("The row field '{$field}' is not valid UTF-8.");
            }
        }
        $this->row = $row;
        $this->memberNumber = $memberNumber;
        $this->name = $name;
        $this->startDate = $startDate;
        $this->termEnd = $termEnd;
        $this->contactEmail = $contactEmail;
    }
}
