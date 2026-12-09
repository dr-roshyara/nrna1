<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/**
 * S-5 (PBDIGIT-433; D-387; D-457; plan Rev 2.1 §6.1): the validation snapshot V — immutable and bound to exactly ONE
 * package: it names the package id and the package's fingerprint, carries the validation version, and holds exactly one
 * outcome per package row, in row order. The competent organ attests (P, fp(P), V, fp(V)) (D-387).
 */
final readonly class ValidationSnapshot
{
    private const ID = '/^[A-Za-z0-9._-]{1,64}$/D';
    private const FINGERPRINT = '/^sha256:[0-9a-f]{64}$/D';

    /** @param list<RowOutcome> $outcomes */
    private function __construct(
        public string $id,
        public string $packageId,
        public string $packageFingerprint,
        public string $validationVersion,
        private array $outcomes,
    ) {
    }

    /** @param list<RowOutcome> $outcomes */
    public static function of(string $id, RegisterPackage $package, string $packageFingerprint, array $outcomes): self
    {
        if (preg_match(self::ID, $id) !== 1) {
            throw new ValidationSnapshotRefused('A snapshot id matches ^[A-Za-z0-9._-]{1,64}$.');
        }
        if (preg_match(self::FINGERPRINT, $packageFingerprint) !== 1) {
            throw new ValidationSnapshotRefused('A package fingerprint is sha256: followed by 64 lower-case hex digits.');
        }
        $rows = array_map(static fn (PackageRow $r): string => $r->row, $package->rows());
        $covered = array_map(static fn (RowOutcome $o): string => $o->row, array_values($outcomes));
        if ($rows !== $covered) {
            throw new ValidationSnapshotRefused('A snapshot holds exactly one outcome per package row, in row order.');
        }

        return new self($id, $package->id, $packageFingerprint, RegisterValidation::VERSION, array_values($outcomes));
    }

    /** @return list<RowOutcome> in row order */
    public function outcomes(): array
    {
        return $this->outcomes;
    }

    /** @return list<string> the row ids S-5 may execute (D-387: the Importable rows of the snapshot, nothing else) */
    public function importableRows(): array
    {
        return array_values(array_map(static fn (RowOutcome $o): string => $o->row,
            array_filter($this->outcomes, static fn (RowOutcome $o): bool => $o->kind->isImportable())));
    }
}
