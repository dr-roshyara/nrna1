<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Infrastructure\Import\ImportFingerprints;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\Jcs;
use App\Contexts\Organisation\Infrastructure\Import\PackageRowFields;
use App\Contexts\Organisation\Infrastructure\Import\SnapshotOutcomeFields;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 1 (PBDIGIT-433; D-398 TD-1; D-457; plan Rev 2.1 §5.0, §6.1, §6.3; caveat B): the fingerprint contract.
 * fp(X) = "sha256:" + lower-case hex SHA-256 of the restricted-JCS bytes of X, where
 * P = {"package","referenceDate","rows":[{"row","memberNumber","name","startDate","termEnd","contactEmail"}]} and
 * V = {"snapshot","package","packageFingerprint","validationVersion","outcomes":[{"row","outcome","reason"}]} —
 * every key ALWAYS present, absent values as null, rows and outcomes in row order.
 *
 * GOLDEN values were computed OUTSIDE the implementation: the canonical strings are hand-written; the hashes come from
 * Python's hashlib and coreutils `sha256sum` (evidence 02). Synthetic `.test` data only (caveat E).
 */
final class ImportFingerprintsTest extends TestCase
{
    private const GOLDEN_P = '{"package":"synthetic-pilot-2026-11","referenceDate":"2026-11-01","rows":[{"contactEmail":"ada@synthetic-pilot.test","memberNumber":"M-0001","name":"Ada Example","row":"r-001","startDate":"2020-01-15","termEnd":"2027-01-14"},{"contactEmail":null,"memberNumber":null,"name":null,"row":"r-002","startDate":"2021-06-01","termEnd":null}]}';
    private const GOLDEN_FP_P = 'sha256:15a3eb6568c97e2fd2c5d3b8651477dd0a9a4b2a7fd4e52264a2b56baa9d292c';
    private const GOLDEN_V = '{"outcomes":[{"outcome":"importable","reason":null,"row":"r-001"},{"outcome":"held","reason":"member-number-missing","row":"r-002"}],"package":"synthetic-pilot-2026-11","packageFingerprint":"sha256:15a3eb6568c97e2fd2c5d3b8651477dd0a9a4b2a7fd4e52264a2b56baa9d292c","snapshot":"snap-001","validationVersion":"organisation-import/v1"}';
    private const GOLDEN_FP_V = 'sha256:a3b65f55a43faa8d8911490c0abe5e17a7ff2d3e872d7f5482a842df0b52a035';

    /** @return list<PackageRowFields> */
    private static function rows(): array
    {
        return [
            new PackageRowFields('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRowFields('r-002', null, null, '2021-06-01', null, null),
        ];
    }

    private static function fpP(?array $rows = null, string $package = 'synthetic-pilot-2026-11', string $ref = '2026-11-01'): string
    {
        return ImportFingerprints::fingerprint(ImportFingerprints::package($package, $ref, ...($rows ?? self::rows())));
    }

    public function test_the_package_canonical_form_and_fingerprint_equal_the_golden_values(): void
    {
        $tree = ImportFingerprints::package('synthetic-pilot-2026-11', '2026-11-01', ...self::rows());

        $this->assertSame(self::GOLDEN_P, Jcs::serialise($tree));
        $this->assertSame(self::GOLDEN_FP_P, ImportFingerprints::fingerprint($tree));
    }

    public function test_the_snapshot_canonical_form_and_fingerprint_equal_the_golden_values_and_name_the_package(): void
    {
        $tree = ImportFingerprints::snapshot('snap-001', 'synthetic-pilot-2026-11', self::GOLDEN_FP_P, 'organisation-import/v1',
            new SnapshotOutcomeFields('r-001', 'importable', null),
            new SnapshotOutcomeFields('r-002', 'held', 'member-number-missing'));

        $this->assertSame(self::GOLDEN_V, Jcs::serialise($tree));
        $this->assertSame(self::GOLDEN_FP_V, ImportFingerprints::fingerprint($tree));
    }

    public function test_submission_and_execution_constructions_give_the_identical_fingerprint(): void
    {
        // "submission": built from the submitted values; "execution": rebuilt later from stored values (fresh objects)
        $submission = self::fpP();
        $execution = self::fpP([
            new PackageRowFields('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRowFields('r-002', null, null, '2021-06-01', null, null),
        ]);

        $this->assertSame($submission, $execution);
        $this->assertSame($submission, self::fpP(), 'reproducible on repeat');
        $this->assertMatchesRegularExpression('/^sha256:[0-9a-f]{64}$/D', $submission);
    }

    /** @return iterable<string, array{\Closure(): string}> one field changed at a time */
    public static function singleFieldChanges(): iterable
    {
        $r2 = new PackageRowFields('r-002', null, null, '2021-06-01', null, null);
        yield 'package id' => [static fn () => self::fpP(package: 'synthetic-pilot-2026-12')];
        yield 'reference date' => [static fn () => self::fpP(ref: '2026-11-02')];
        yield 'row id' => [static fn () => self::fpP([new PackageRowFields('r-009', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'), $r2])];
        yield 'member number' => [static fn () => self::fpP([new PackageRowFields('r-001', 'M-0002', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'), $r2])];
        yield 'name' => [static fn () => self::fpP([new PackageRowFields('r-001', 'M-0001', 'Ada Exampl', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'), $r2])];
        yield 'start date' => [static fn () => self::fpP([new PackageRowFields('r-001', 'M-0001', 'Ada Example', '2020-01-16', '2027-01-14', 'ada@synthetic-pilot.test'), $r2])];
        yield 'term end' => [static fn () => self::fpP([new PackageRowFields('r-001', 'M-0001', 'Ada Example', '2020-01-15', null, 'ada@synthetic-pilot.test'), $r2])];
        yield 'contact e-mail' => [static fn () => self::fpP([new PackageRowFields('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'eve@synthetic-pilot.test'), $r2])];
        yield 'null versus empty string' => [static fn () => self::fpP([new PackageRowFields('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'), new PackageRowFields('r-002', '', null, '2021-06-01', null, null)])];
        yield 'row order' => [static fn () => self::fpP([$r2, new PackageRowFields('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test')])];
        yield 'one row fewer' => [static fn () => self::fpP([$r2])];
    }

    /** @param \Closure(): string $changed */
    #[DataProvider('singleFieldChanges')]
    public function test_any_single_change_alters_the_package_fingerprint(\Closure $changed): void
    {
        $this->assertNotSame(self::GOLDEN_FP_P, $changed());
    }

    public function test_the_snapshot_fingerprint_changes_with_its_package_fingerprint_version_and_any_outcome(): void
    {
        $base = static fn (string $fpP = self::GOLDEN_FP_P, string $version = 'organisation-import/v1', ?string $reason = 'member-number-missing'): string => ImportFingerprints::fingerprint(
            ImportFingerprints::snapshot('snap-001', 'synthetic-pilot-2026-11', $fpP, $version,
                new SnapshotOutcomeFields('r-001', 'importable', null), new SnapshotOutcomeFields('r-002', 'held', $reason)));

        $this->assertSame(self::GOLDEN_FP_V, $base());
        $this->assertNotSame(self::GOLDEN_FP_V, $base(fpP: 'sha256:' . str_repeat('0', 64)), 'V is bound to fp(P)');
        $this->assertNotSame(self::GOLDEN_FP_V, $base(version: 'organisation-import/v2'));
        $this->assertNotSame(self::GOLDEN_FP_V, $base(reason: null), 'a null reason differs from a present one');
    }
}
