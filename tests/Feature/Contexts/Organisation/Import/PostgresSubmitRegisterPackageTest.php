<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\NumberHoldings;
use App\Contexts\Organisation\Application\Import\Ports\PackageFingerprint;
use App\Contexts\Organisation\Application\Import\SubmissionOutcome;
use App\Contexts\Organisation\Application\Import\SubmitRegisterPackage;
use App\Contexts\Organisation\Application\Import\SubmitRegisterPackageHandler;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 3.2 (PBDIGIT-433; D-388, D-455, D-459): Step 3.1's submission over the REAL routed PostgreSQL store. The
 * number holdings are a fixed empty answer here: Organisation's own holdings adapter is Step 3.4, not this step.
 */
final class PostgresSubmitRegisterPackageTest extends ImportPostgresTestCase
{
    private function submit(string $referenceDate = '2026-11-01', string $snapshot = 'snap-001'): \App\Contexts\Organisation\Application\Import\SubmissionReceipt
    {
        $handler = new SubmitRegisterPackageHandler(app(ImportStore::class), new class implements NumberHoldings {
            public function of(TenantId $organisation, RegisterPackage $package): array
            {
                return [];
            }
        }, app(PackageFingerprint::class));

        return $handler->handle(new SubmitRegisterPackage(self::org(self::A), 'synthetic-pilot-2026-11', $referenceDate, $snapshot,
            new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRow('r-002', null, null, '2021-06-01', null, null),
        ));
    }

    public function test_submitted_then_already_submitted_then_other_content_refused_and_the_stored_package_never_changes(): void
    {
        $this->route(self::A);

        $first = $this->submit();
        self::assertSame(SubmissionOutcome::Submitted, $first->outcome);
        self::assertSame([self::GOLDEN_FP_P, 'snap-001', self::GOLDEN_FP_V], [$first->packageFingerprint, $first->snapshot, $first->snapshotFingerprint]);

        $again = $this->submit(snapshot: 'snap-other');   // a re-submission cannot replace the snapshot
        self::assertSame(SubmissionOutcome::AlreadySubmitted, $again->outcome);
        self::assertSame([self::GOLDEN_FP_P, 'snap-001', self::GOLDEN_FP_V], [$again->packageFingerprint, $again->snapshot, $again->snapshotFingerprint]);

        $other = $this->submit(referenceDate: '2026-11-02');
        self::assertSame(SubmissionOutcome::Refused, $other->outcome);
        self::assertSame('package-content-differs', $other->reason);

        self::assertSame(1, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_import_packages')->n);
        self::assertSame('snap-001', $this->db(self::A)->selectOne('SELECT snapshot FROM org_import_packages')->snapshot);
    }
}
