<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\Ports\PackageFingerprint;
use App\Contexts\Organisation\Domain\Import\OutcomeKind;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use App\Contexts\Organisation\Domain\Import\RowOutcome;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshotRefused;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 2 (D-457, D-458; plan Rev 2.1 §6.1, §6.6; S5S1-7): the snapshot V is bound to exactly one package P and its
 * fingerprint and covers exactly P's rows in order; the Application port `PackageFingerprint` speaks Domain types only,
 * and its Infrastructure adapter reproduces Step 1's GOLDEN fingerprints (computed independently with hashlib/sha256sum).
 */
final class ValidationSnapshotAndFingerprintPortTest extends TestCase
{
    private const GOLDEN_FP_P = 'sha256:15a3eb6568c97e2fd2c5d3b8651477dd0a9a4b2a7fd4e52264a2b56baa9d292c';
    private const GOLDEN_FP_V = 'sha256:a3b65f55a43faa8d8911490c0abe5e17a7ff2d3e872d7f5482a842df0b52a035';

    private static function golden(): RegisterPackage
    {
        return RegisterPackage::submit('synthetic-pilot-2026-11', '2026-11-01',
            new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRow('r-002', null, null, '2021-06-01', null, null));
    }

    private static function port(): PackageFingerprint
    {
        return new JcsPackageFingerprint();
    }

    public function test_the_domain_package_through_the_port_gives_the_golden_package_fingerprint(): void
    {
        $this->assertSame(self::GOLDEN_FP_P, self::port()->package(self::golden()));
    }

    public function test_the_validated_snapshot_through_the_port_gives_the_golden_snapshot_fingerprint(): void
    {
        $p = self::golden();
        $v = ValidationSnapshot::of('snap-001', $p, self::port()->package($p), RegisterValidation::validate($p, []));

        $this->assertSame([OutcomeKind::Importable, OutcomeKind::Held], array_map(static fn (RowOutcome $o) => $o->kind, $v->outcomes()));
        $this->assertSame(self::GOLDEN_FP_V, self::port()->snapshot($v));
    }

    /** D-387: execution may run only the Importable rows of the snapshot — importable and projected-lapsed, never held or refused */
    public function test_the_importable_set_is_exactly_the_importable_and_projected_lapsed_rows(): void
    {
        $p = RegisterPackage::submit('pkg', '2026-11-01',
            new PackageRow('r-1', 'M-1', null, '2020-01-01', '2027-01-01', null),
            new PackageRow('r-2', 'M-2', null, '2020-01-01', null, null),
            new PackageRow('r-3', null, null, '2020-01-01', null, null),
            new PackageRow('r-4', 'M-4', null, null, null, null));
        $v = ValidationSnapshot::of('snap', $p, self::port()->package($p), RegisterValidation::validate($p, []));

        $this->assertSame(['r-1', 'r-2'], $v->importableRows());
    }

    public function test_submission_and_execution_give_the_same_fingerprints(): void
    {
        $this->assertSame(self::port()->package(self::golden()), self::port()->package(self::golden()));
    }

    public function test_a_snapshot_must_cover_exactly_its_packages_rows_in_order(): void
    {
        $p = self::golden();
        $fp = self::port()->package($p);
        $outcomes = RegisterValidation::validate($p, []);

        foreach ([
            'missing row' => [$outcomes[0]],
            'reordered' => [$outcomes[1], $outcomes[0]],
            'foreign row' => [$outcomes[0], RowOutcome::of('r-999', OutcomeKind::Importable, null)],
        ] as $label => $wrong) {
            try {
                ValidationSnapshot::of('snap-001', $p, $fp, $wrong);
                $this->fail("accepted: $label");
            } catch (ValidationSnapshotRefused) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_a_snapshot_requires_a_wellformed_id_and_package_fingerprint(): void
    {
        $p = self::golden();
        $outcomes = RegisterValidation::validate($p, []);

        foreach ([['snap 1', self::GOLDEN_FP_P], ['snap-001', 'sha1:abc'], ['snap-001', strtoupper(self::GOLDEN_FP_P)]] as [$id, $fp]) {
            try {
                ValidationSnapshot::of($id, $p, $fp, $outcomes);
                $this->fail("accepted: $id / $fp");
            } catch (ValidationSnapshotRefused) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_the_application_port_names_no_infrastructure_type_s5s1_7(): void
    {
        $code = (string) file_get_contents(dirname(__DIR__, 5) . '/app/Contexts/Organisation/Application/Import/Ports/PackageFingerprint.php');

        preg_match_all('/^use\s+([^;]+);/m', $code, $m);
        $this->assertNotSame([], $m[1]);
        foreach ($m[1] as $import) {
            $this->assertStringStartsWith('App\\Contexts\\Organisation\\Domain\\', $import, "the port may name only Domain types, not $import");
        }
    }
}
