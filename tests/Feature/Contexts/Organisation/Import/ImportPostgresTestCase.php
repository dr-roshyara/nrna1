<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Organisation\Domain\Import\OutcomeKind;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RowOutcome;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use Illuminate\Database\Connection;
use Tests\Feature\Contexts\Organisation\Calendar\OrganisationCalendarPostgresTestCase;

/**
 * S-5 Step 3.2 (PBDIGIT-433; D-459) on the throwaway cluster only (scripts/testing/membership-pg.sh): two REAL
 * organisation databases migrated with the organisation migration set (now including the import migration). Never the
 * development database. Synthetic `.test` data only (caveat E).
 */
abstract class ImportPostgresTestCase extends OrganisationCalendarPostgresTestCase
{
    protected const GOLDEN_FP_P = 'sha256:15a3eb6568c97e2fd2c5d3b8651477dd0a9a4b2a7fd4e52264a2b56baa9d292c';
    protected const GOLDEN_FP_V = 'sha256:a3b65f55a43faa8d8911490c0abe5e17a7ff2d3e872d7f5482a842df0b52a035';

    protected function tearDown(): void
    {
        $this->app->forgetInstance(OrganisationContext::class);
        parent::tearDown();
    }

    /** Production-style routing: the organisation's context is bound, as EstablishOrganisationContext does. */
    protected function route(string $organisation): void
    {
        $this->app->forgetScopedInstances();
        $this->app->instance(OrganisationContext::class, $this->contexts[$organisation]);
    }

    /** The golden package of ImportFingerprintsTest (Step 1; hashes computed outside the implementation). */
    protected static function goldenPackage(string $id = 'synthetic-pilot-2026-11'): RegisterPackage
    {
        return RegisterPackage::submit($id, '2026-11-01',
            new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRow('r-002', null, null, '2021-06-01', null, null),
        );
    }

    protected static function goldenSnapshot(RegisterPackage $package, string $fpP = self::GOLDEN_FP_P, string $id = 'snap-001'): ValidationSnapshot
    {
        return ValidationSnapshot::of($id, $package, $fpP, [
            RowOutcome::of('r-001', OutcomeKind::Importable, null),
            RowOutcome::of('r-002', OutcomeKind::Held, 'member-number-missing'),
        ]);
    }

    /**
     * Writes BELOW the append-only triggers, as only a superuser on this throwaway cluster can (a tamper that the
     * application can never perform): `session_replication_role = replica` skips ordinary and constraint triggers.
     */
    protected function tamper(Connection $db, string ...$statements): void
    {
        $db->transaction(function () use ($db, $statements): void {
            $db->statement('SET LOCAL session_replication_role = replica');
            foreach ($statements as $sql) {
                $db->statement($sql);
            }
        });
    }
}
