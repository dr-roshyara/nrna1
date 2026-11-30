<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreConflict;
use App\Contexts\Organisation\Application\Import\Ports\NumberHoldings;
use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;
use App\Contexts\Organisation\Application\Import\SubmissionOutcome;
use App\Contexts\Organisation\Application\Import\SubmitRegisterPackage;
use App\Contexts\Organisation\Application\Import\SubmitRegisterPackageHandler;
use App\Contexts\Organisation\Domain\Import\NumberHolding;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterPackageRefused;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 3.1 (PBDIGIT-433; D-387, D-388, D-398, D-455, D-459; plan Rev 2.1 §6.1; S5S2-4, S5S2-8): submitting ONE
 * register package for one organisation. Organisation computes fp(P) itself (the command carries no fingerprint),
 * validates once against the number holdings it reads, and stores P with its ONE snapshot V (D-455). A re-submission of
 * the same content returns the stored P and V unchanged; the same package id with other content is refused (D-388: an
 * attested package is never changed). Synthetic `.test` data only.
 */
final class SubmitRegisterPackageHandlerTest extends TestCase
{
    private const O = 'aaaaaaaa-1111-4111-8111-111111111111';
    private const GOLDEN_FP_P = 'sha256:15a3eb6568c97e2fd2c5d3b8651477dd0a9a4b2a7fd4e52264a2b56baa9d292c';
    private const GOLDEN_FP_V = 'sha256:a3b65f55a43faa8d8911490c0abe5e17a7ff2d3e872d7f5482a842df0b52a035';

    private InMemoryImportStoreForTest $store;
    private FakeNumberHoldings $holdings;

    protected function setUp(): void
    {
        $this->store = new InMemoryImportStoreForTest();
        $this->holdings = new FakeNumberHoldings();
    }

    private function handler(): SubmitRegisterPackageHandler
    {
        return new SubmitRegisterPackageHandler($this->store, $this->holdings, new JcsPackageFingerprint());
    }

    /** @return list<PackageRow> */
    private static function goldenRows(): array
    {
        return [
            new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRow('r-002', null, null, '2021-06-01', null, null),
        ];
    }

    private static function command(string $org = self::O, string $package = 'synthetic-pilot-2026-11', string $snapshot = 'snap-001', ?array $rows = null): SubmitRegisterPackage
    {
        return new SubmitRegisterPackage(TenantId::fromString($org), $package, '2026-11-01', $snapshot, ...($rows ?? self::goldenRows()));
    }

    public function test_a_package_is_submitted_with_fingerprints_computed_by_organisation_and_stored_with_its_one_snapshot(): void
    {
        $receipt = $this->handler()->handle(self::command());

        $this->assertSame(SubmissionOutcome::Submitted, $receipt->outcome);
        $this->assertSame(['synthetic-pilot-2026-11', self::GOLDEN_FP_P, 'snap-001', self::GOLDEN_FP_V, '2026-11-01', 'organisation-import/v1'],
            [$receipt->package, $receipt->packageFingerprint, $receipt->snapshot, $receipt->snapshotFingerprint, $receipt->referenceDate, $receipt->validationVersion]);
        $stored = $this->store->find(TenantId::fromString(self::O), 'synthetic-pilot-2026-11');
        $this->assertNotNull($stored);
        $this->assertSame([self::GOLDEN_FP_P, self::GOLDEN_FP_V], [$stored->packageFingerprint, $stored->snapshotFingerprint]);
        $this->assertSame(['r-001'], $stored->snapshot->importableRows());
        $this->assertSame([self::O], $this->holdings->askedFor, 'holdings read for this organisation, once');
    }

    public function test_the_command_carries_no_fingerprint_s5s2_8(): void
    {
        $names = array_map(static fn (\ReflectionProperty $p): string => strtolower($p->getName()), (new \ReflectionClass(SubmitRegisterPackage::class))->getProperties());

        $this->assertSame([], array_values(array_filter($names, static fn (string $n): bool => str_contains($n, 'fingerprint') || str_contains($n, 'hash'))));
    }

    public function test_the_holdings_decide_the_snapshot(): void
    {
        $this->holdings->map = ['M-0001' => NumberHolding::OtherRecord];

        $receipt = $this->handler()->handle(self::command());

        $this->assertSame([], $this->store->find(TenantId::fromString(self::O), 'synthetic-pilot-2026-11')?->snapshot->importableRows());
        $this->assertNotSame(self::GOLDEN_FP_V, $receipt->snapshotFingerprint);
    }

    public function test_a_package_level_refusal_stores_nothing_and_reads_no_holdings(): void
    {
        $receipt = $this->handler()->handle(self::command(package: 'bad id'));

        $this->assertSame(SubmissionOutcome::Refused, $receipt->outcome);
        $this->assertSame('package-refused', $receipt->reason);
        $this->assertSame(0, $this->store->saves);
        $this->assertSame([], $this->holdings->askedFor);
    }

    public function test_an_invalid_snapshot_id_stores_nothing(): void
    {
        $receipt = $this->handler()->handle(self::command(snapshot: 'snap 1'));

        $this->assertSame([SubmissionOutcome::Refused, 'snapshot-refused'], [$receipt->outcome, $receipt->reason]);
        $this->assertSame(0, $this->store->saves);
    }

    public function test_resubmitting_the_same_content_returns_the_stored_package_and_snapshot_unchanged(): void
    {
        $first = $this->handler()->handle(self::command());
        $this->holdings->map = ['M-0001' => NumberHolding::OtherRecord];   // would give another snapshot if re-validated

        $again = $this->handler()->handle(self::command(snapshot: 'snap-002'));

        $this->assertSame(SubmissionOutcome::AlreadySubmitted, $again->outcome);
        $this->assertSame([$first->packageFingerprint, $first->snapshot, $first->snapshotFingerprint],
            [$again->packageFingerprint, $again->snapshot, $again->snapshotFingerprint], 'one package, one snapshot (D-455); never re-validated');
        $this->assertSame(1, $this->store->saves);
        $this->assertSame([self::O], $this->holdings->askedFor);
    }

    public function test_the_same_package_id_with_other_content_is_refused_and_the_stored_package_is_unchanged(): void
    {
        $this->handler()->handle(self::command());
        $changed = [new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-15', 'ada@synthetic-pilot.test')];

        $receipt = $this->handler()->handle(self::command(rows: $changed));

        $this->assertSame([SubmissionOutcome::Refused, 'package-content-differs'], [$receipt->outcome, $receipt->reason]);
        $this->assertSame(self::GOLDEN_FP_P, $this->store->find(TenantId::fromString(self::O), 'synthetic-pilot-2026-11')?->packageFingerprint);
        $this->assertSame(1, $this->store->saves);
    }

    public function test_the_same_package_id_in_another_organisation_is_independent(): void
    {
        $this->handler()->handle(self::command());
        $receipt = $this->handler()->handle(self::command(org: 'bbbbbbbb-2222-4222-8222-222222222222',
            rows: [new PackageRow('r-001', 'M-9', null, '2020-01-15', null, null)]));

        $this->assertSame(SubmissionOutcome::Submitted, $receipt->outcome);
        $this->assertSame(2, $this->store->saves);
    }

    public function test_a_concurrent_submission_of_the_same_content_is_already_submitted_and_of_other_content_refused(): void
    {
        $this->store->conflictWith = self::GOLDEN_FP_P;   // another process stored the same package between find and save
        $this->assertSame(SubmissionOutcome::AlreadySubmitted, $this->handler()->handle(self::command())->outcome);

        $this->setUp();
        $this->store->conflictWith = 'sha256:' . str_repeat('0', 64);
        $receipt = $this->handler()->handle(self::command());
        $this->assertSame([SubmissionOutcome::Refused, 'package-content-differs'], [$receipt->outcome, $receipt->reason]);
    }

    public function test_a_holdings_failure_propagates_and_nothing_is_stored(): void
    {
        $this->holdings->failure = new \RuntimeException('person store down');

        try {
            $this->handler()->handle(self::command());
            $this->fail('expected the failure to propagate');
        } catch (\RuntimeException $e) {
            $this->assertSame('person store down', $e->getMessage());
        }
        $this->assertSame(0, $this->store->saves);
    }

    public function test_invalid_utf8_in_a_row_is_refused_before_anything_is_submitted_s5s2_4(): void
    {
        $this->expectException(RegisterPackageRefused::class);
        new PackageRow('r-001', 'M-0001', "Ada \xC3\x28", '2020-01-15', null, null);
    }
}

/** test double: an organisation-keyed in-memory store with an optional simulated concurrent winner */
final class InMemoryImportStoreForTest implements ImportStore
{
    /** @var array<string, StoredSubmission> */
    public array $rows = [];
    public int $saves = 0;
    public ?string $conflictWith = null;

    public function find(TenantId $organisation, string $package): ?StoredSubmission
    {
        return $this->rows[$organisation->value() . '|' . $package] ?? null;
    }

    public function save(TenantId $organisation, RegisterPackage $package, string $packageFingerprint, ValidationSnapshot $snapshot, string $snapshotFingerprint): void
    {
        if ($this->conflictWith !== null) {
            $winner = $this->conflictWith;
            $this->conflictWith = null;
            $this->rows[$organisation->value() . '|' . $package->id] = new StoredSubmission($package, $winner, $snapshot, $snapshotFingerprint);
            throw new ImportStoreConflict('another submission won');
        }
        $this->saves++;
        $this->rows[$organisation->value() . '|' . $package->id] = new StoredSubmission($package, $packageFingerprint, $snapshot, $snapshotFingerprint);
    }
}

final class FakeNumberHoldings implements NumberHoldings
{
    /** @var array<string, mixed> */
    public array $map = [];
    /** @var list<string> */
    public array $askedFor = [];
    public ?\Throwable $failure = null;

    public function of(TenantId $organisation, RegisterPackage $package): array
    {
        $this->askedFor[] = $organisation->value();
        if ($this->failure !== null) {
            throw $this->failure;
        }

        return $this->map;
    }
}
