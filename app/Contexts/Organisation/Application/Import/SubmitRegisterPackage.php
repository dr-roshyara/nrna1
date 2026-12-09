<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 (PBDIGIT-433; D-455 in-process synthetic submission; plan Rev 2.1 §6.1): submit one register package for one
 * organisation. The rows are the Domain's typed rows (the closed schema; S5S2-4). There is deliberately NO fingerprint
 * field: Organisation computes fp(P) itself and never trusts a supplied one (S5S2-8, D-398). The snapshot id is named by
 * the submitter, like the package id.
 */
final readonly class SubmitRegisterPackage
{
    /** @var list<PackageRow> */
    public array $rows;

    public function __construct(
        public TenantId $organisation,
        public string $package,
        public string $referenceDate,
        public string $snapshot,
        PackageRow ...$rows,
    ) {
        $this->rows = array_values($rows);
    }
}
