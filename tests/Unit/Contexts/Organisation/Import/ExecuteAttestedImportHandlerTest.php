<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImport;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImportHandler;
use App\Contexts\Organisation\Application\Import\ImportPreChecks;
use App\Contexts\Organisation\Application\Import\ImportRunLifecycle;
use App\Contexts\Organisation\Application\Import\Ports\AttestationAnswerUnexpected;
use App\Contexts\Organisation\Application\Import\Ports\AttestationReads;
use App\Contexts\Organisation\Application\Import\Ports\CitedPartAnswer;
use App\Contexts\Organisation\Application\Import\Ports\ImportLease;
use App\Contexts\Organisation\Application\Import\Ports\ImportLock;
use App\Contexts\Organisation\Application\Import\Ports\ImportLockLost;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreIntegrityFailure;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreUnavailable;
use App\Contexts\Organisation\Application\Import\Ports\LockRelease;
use App\Contexts\Organisation\Application\Import\Ports\PackageAttestationsList;
use App\Contexts\Organisation\Application\Import\Ports\RunInputs;
use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;
use App\Contexts\Organisation\Application\Import\PreCheckResult;
use App\Contexts\Organisation\Application\Published\OrganisationCalendarQuery;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use App\Contexts\Organisation\Domain\Import\AttestedPart;
use App\Contexts\Organisation\Domain\Import\OutcomeKind;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\PreCheckRefusal;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RowOutcome;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\FailingClock;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\FixedOffsetZoneRules;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\IncrementingClock;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryEstablishedExistenceRepository;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryOrganisationTimeZoneRepository;

/**
 * S-5 Step 4, slice 4.4 (PBDIGIT-433; plan Rev 2.3 §C "ExecuteAttestedImportHandler", §E, §F, §G; D-482): the handler's
 * orchestration with fakes (the real `ImportRunLifecycle` and `ImportPreChecks`; the real calendar query over its own
 * test doubles). PostgreSQL end to end: ExecuteAttestedImportPostgresTest.
 *
 * Order (plan §C): lock (stale runs marked) → find (null → package-unknown, unrecorded; integrity failure from find
 * only → package-integrity, recorded; unparseable stored reference date → package-integrity, recorded) → C-1 → GB-4 →
 * today ONCE → dates. Each later input is read only if the earlier stage passed. A refusal is recorded through
 * `protect` with the command's `RunInputs`; a pass opens NO run. Reads run outside `protect`. Exceptions propagate.
 * **R42-5 (D-482):** GB-4 and the date check are given exactly the `AttestedPart` the C-1 read returned.
 */
final class ExecuteAttestedImportHandlerTest extends TestCase
{
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';
    private const FP_OTHER = 'sha256:9999999999999999999999999999999999999999999999999999999999999999';

    private Step4Lock $lock;
    private Step4RunStore $runs;
    private Step4ImportStore $store;
    private Step4AttestationReads $reads;
    private OrganisationTimeZoneRepository $zones;
    private object $clock;

    protected function setUp(): void
    {
        $this->lock = new Step4Lock();
        $this->runs = new Step4RunStore($this->lock);
        $this->store = new Step4ImportStore(self::stored());
        $this->reads = new Step4AttestationReads($this->lock);
        $this->reads->partAnswer = CitedPartAnswer::found(self::part());
        $this->reads->listAnswer = PackageAttestationsList::consistent([self::part()]);
        $zones = new InMemoryOrganisationTimeZoneRepository();
        $zones->seed(OrganisationTimeZone::establish(F::orgA(), ZoneId::fromString('Test/Plus00'), F::registrar(), F::at('2026-01-10T12:00:00Z')));
        $this->zones = $zones;
        $this->clock = new IncrementingClock(F::micros('2026-11-25T12:00:00Z'));
    }

    // ---- fixtures ---------------------------------------------------------------------------------------------------

    private static function stored(): StoredSubmission
    {
        $package = RegisterPackage::submit('pkg-1', '2026-11-01', new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', null, 'ada@synthetic-pilot.test'));

        return new StoredSubmission($package, self::FP_P, ValidationSnapshot::of('snap-001', $package, self::FP_P,
            [RowOutcome::of('r-001', OutcomeKind::Importable, null)]), self::FP_V);
    }

    /** A stored package whose reference date does not parse: unreachable through submit() (it refuses it), built here to test the fail-closed branch. */
    private static function storedWithReferenceDate(string $referenceDate): StoredSubmission
    {
        $good = self::stored();
        $bad = (new \ReflectionClass(RegisterPackage::class))->newInstanceWithoutConstructor();
        (function () use ($good, $referenceDate): void {
            $this->id = $good->package->id;
            $this->referenceDate = $referenceDate;
            $this->rows = $good->package->rows();
        })->call($bad);

        return new StoredSubmission($bad, self::FP_P, $good->snapshot, self::FP_V);
    }

    /** @param array<string, string> $override */
    private static function part(array $override = [], ?CalendarDate $decision = null, ?CalendarDate $effective = null): AttestedPart
    {
        $f = $override + ['resolutionRef' => 'res-a', 'partRef' => 'p-att', 'package' => 'pkg-1', 'packageFingerprint' => self::FP_P,
            'snapshot' => 'snap-001', 'snapshotFingerprint' => self::FP_V, 'referenceDate' => '2026-11-01', 'validationVersion' => 'organisation-import/v1'];

        return AttestedPart::of($f['resolutionRef'], $f['partRef'], $f['package'], $f['packageFingerprint'], $f['snapshot'], $f['snapshotFingerprint'],
            $f['referenceDate'], $f['validationVersion'], $decision ?? CalendarDate::of(2026, 11, 20), $effective ?? CalendarDate::of(2026, 11, 21));
    }

    private static function command(string $package = 'pkg-1'): ExecuteAttestedImport
    {
        return new ExecuteAttestedImport(F::orgA(), $package, 'res-a', 'p-att', ActorId::fromString('importer-1'));
    }

    private function handler(?OrganisationTimeZoneRepository $zones = null): ExecuteAttestedImportHandler
    {
        return new ExecuteAttestedImportHandler(new ImportRunLifecycle($this->lock, $this->runs), $this->store, $this->reads,
            new OrganisationCalendarQuery($zones ?? $this->zones, new InMemoryEstablishedExistenceRepository(), new FixedOffsetZoneRules(), $this->clock),
            new ImportPreChecks());
    }

    private function assertRefusedAndRecorded(PreCheckResult $result, PreCheckRefusal $reason): void
    {
        $this->assertTrue($result->isRefused(), 'expected a refusal');
        $this->assertSame($reason, $result->refusal);
        $this->assertSame('run-1', $result->run);
        $this->assertCount(1, $this->runs->opened, 'exactly one refused run');
        $this->assertSame([RunState::Refused, $reason->value, true], [$this->runs->opened[0]['state'], $this->runs->opened[0]['reason'], $this->runs->opened[0]['protected']]);
        $this->assertSame(['importer-1', 'res-a', 'p-att'], [$this->runs->opened[0]['inputs']->importer->value(),
            $this->runs->opened[0]['inputs']->resolutionRef, $this->runs->opened[0]['inputs']->partRef], 'the run carries the command\'s inputs');
        $this->assertSame(1, $this->lock->released);
    }

    // ---- the command, before any lock (S4P-8, S4R-6) -----------------------------------------------------------------

    public function test_a_malformed_command_never_reaches_the_lock(): void
    {
        foreach ([fn () => self::command('pkg/1'), fn () => new ExecuteAttestedImport(F::orgA(), 'pkg-1', ' ', 'p-att', ActorId::fromString('importer-1'))] as $make) {
            try {
                $this->handler()->handle($make());
                $this->fail('a malformed command was handled');
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
        $this->assertSame([0, []], [$this->lock->acquired, $this->runs->writes], 'nothing acquired, nothing marked, nothing written');
    }

    // ---- lock and package ---------------------------------------------------------------------------------------------

    public function test_without_the_lock_the_result_is_run_in_progress_and_nothing_is_read_or_written(): void
    {
        $this->lock->available = false;

        $result = $this->handler()->handle(self::command());

        $this->assertTrue($result->isRunInProgress());
        $this->assertTrue($result->retryable());
        $this->assertSame([[], [], 0, 0], [$this->store->finds, $this->reads->calls, $this->runs->opened === [] ? 0 : 1, $this->clock->calls]);
    }

    public function test_a_well_formed_package_never_submitted_is_package_unknown_unrecorded_after_the_lock(): void
    {
        $this->store->stored = null;

        $result = $this->handler()->handle(self::command('pkg-never'));

        $this->assertTrue($result->isPackageUnknown());
        $this->assertFalse($result->retryable());
        $this->assertSame([1, ['pkg-never'], [], [], 0], [$this->lock->acquired, $this->store->finds, $this->reads->calls, $this->runs->opened, $this->clock->calls]);
        $this->assertSame(1, $this->lock->released);
    }

    public function test_an_integrity_failure_from_find_is_a_recorded_package_integrity_refusal_before_any_read(): void
    {
        $this->store->throws = new ImportStoreIntegrityFailure('tampered (fake)');

        $result = $this->handler()->handle(self::command());

        $this->assertRefusedAndRecorded($result, PreCheckRefusal::PackageIntegrity);
        $this->assertSame([], $this->reads->calls, 'C-1 is never read');
    }

    public function test_an_unparseable_stored_reference_date_is_a_recorded_package_integrity_refusal_before_any_read(): void
    {
        $this->store->stored = self::storedWithReferenceDate('2026-13-45');

        $result = $this->handler()->handle(self::command());

        $this->assertRefusedAndRecorded($result, PreCheckRefusal::PackageIntegrity);
        $this->assertSame([], $this->reads->calls, 'C-1 is never read');
    }

    // ---- the three stages, the early stop and the order across them (plan §G test 8) ----------------------------------

    public function test_a_c1_refusal_stops_gb4_and_today_are_never_read(): void
    {
        $this->reads->partAnswer = CitedPartAnswer::notFound();

        $result = $this->handler()->handle(self::command());

        $this->assertRefusedAndRecorded($result, PreCheckRefusal::AttestationMismatch);
        $this->assertSame(['C-1'], $this->reads->calls);
        $this->assertSame(0, $this->clock->calls);
    }

    public function test_c1_unknown_is_retryable_unavailable(): void
    {
        $this->reads->partAnswer = CitedPartAnswer::unknown('boundary-not-closed');

        $result = $this->handler()->handle(self::command());

        $this->assertRefusedAndRecorded($result, PreCheckRefusal::AttestationUnavailable);
        $this->assertTrue($result->retryable());
    }

    public function test_a_gb4_refusal_stops_today_is_never_read(): void
    {
        $this->reads->listAnswer = PackageAttestationsList::conflicting([self::part(), self::part(['resolutionRef' => 'res-b', 'packageFingerprint' => self::FP_OTHER])]);

        $result = $this->handler()->handle(self::command());

        $this->assertRefusedAndRecorded($result, PreCheckRefusal::ConflictingAttestations);
        $this->assertSame(['C-1', 'GB-4'], $this->reads->calls);
        $this->assertSame(0, $this->clock->calls);
    }

    public function test_order_across_stages_the_first_refusal_wins(): void
    {
        // integrity versus C-1 unknown → package-integrity (C-1 never read)
        $this->store->throws = new ImportStoreIntegrityFailure('x');
        $this->reads->partAnswer = CitedPartAnswer::unknown('basis-not-established');
        $this->assertSame(PreCheckRefusal::PackageIntegrity, $this->handler()->handle(self::command())->refusal);

        // C-1 and GB-4 both failing → the C-1 reason
        $this->setUp();
        $this->reads->partAnswer = CitedPartAnswer::found(self::part(['snapshot' => 'snap-other']));
        $this->reads->listAnswer = PackageAttestationsList::conflicting([self::part(), self::part(['packageFingerprint' => self::FP_OTHER])]);
        $this->assertSame(PreCheckRefusal::AttestationMismatch, $this->handler()->handle(self::command())->refusal);

        // calendar refused while the dates would also fail → the calendar reason
        $this->setUp();
        $this->reads->partAnswer = CitedPartAnswer::found(self::part([], null, CalendarDate::of(2099, 1, 1)));
        $this->reads->listAnswer = PackageAttestationsList::consistent([self::part([], null, CalendarDate::of(2099, 1, 1))]);
        $this->clock = new FailingClock();
        $this->assertSame(PreCheckRefusal::CalendarUnavailable, $this->handler()->handle(self::command())->refusal);
    }

    public function test_the_dates_stage_refusals(): void
    {
        $this->reads->partAnswer = CitedPartAnswer::found(self::part([], null, CalendarDate::of(2026, 11, 26)));
        $this->reads->listAnswer = PackageAttestationsList::consistent([self::part([], null, CalendarDate::of(2026, 11, 26))]);
        $this->assertRefusedAndRecorded($this->handler()->handle(self::command()), PreCheckRefusal::AttestationNotYetInEffect);

        $this->setUp();
        $this->assertSame(PreCheckRefusal::NoOrganisationToday, $this->handler(new InMemoryOrganisationTimeZoneRepository())->handle(self::command())->refusal);
    }

    // ---- today, read once (plan §G test 9) ----------------------------------------------------------------------------

    public function test_a_pass_reads_today_exactly_once_and_opens_no_run(): void
    {
        $result = $this->handler()->handle(self::command());

        $this->assertTrue($result->isPassed());
        $this->assertSame(1, $this->clock->calls, 'today() read once');
        $this->assertSame([], $this->runs->opened, 'a passed pre-check opens no run (G3)');
        $this->assertSame(['C-1', 'GB-4'], $this->reads->calls);
        $this->assertTrue($result->today->equals(CalendarDate::of(2026, 11, 25)));
        $this->assertSame(1, $this->lock->released);
    }

    public function test_a_date_refusal_also_reads_today_once(): void
    {
        $this->reads->partAnswer = CitedPartAnswer::found(self::part([], null, CalendarDate::of(2026, 11, 26)));
        $this->reads->listAnswer = PackageAttestationsList::consistent([self::part([], null, CalendarDate::of(2026, 11, 26))]);

        $this->handler()->handle(self::command());

        $this->assertSame(1, $this->clock->calls);
    }

    // ---- R42-5: the exact C-1 part, at BOTH hand-offs (D-482) ---------------------------------------------------------

    public function test_r42_5_gb4_is_given_the_c1_part_not_a_listed_part_with_the_same_citation(): void
    {
        // C-1's part agrees with the stored package; GB-4 lists a part with the SAME citation but another snapshot fp.
        // Given C-1's part, GB-4 sees a disagreeing attestation → refuses. A handler that took the listed part (or
        // rebuilt one by citation) would compare it with itself and pass.
        $this->reads->listAnswer = PackageAttestationsList::consistent([self::part(['snapshotFingerprint' => self::FP_OTHER])]);

        $result = $this->handler()->handle(self::command());

        $this->assertRefusedAndRecorded($result, PreCheckRefusal::ConflictingAttestations);
    }

    public function test_r42_5_the_date_check_is_given_the_c1_part_and_the_pass_carries_that_very_instance(): void
    {
        // C-1's part is in effect since 2026-11-21; GB-4 lists a part with the same citation and six fields but an
        // effective day in the future. Given C-1's part, the dates pass; a handler that took the listed part would refuse.
        $c1 = self::part();
        $this->reads->partAnswer = CitedPartAnswer::found($c1);
        $this->reads->listAnswer = PackageAttestationsList::consistent([self::part([], null, CalendarDate::of(2099, 1, 1))]);

        $result = $this->handler()->handle(self::command());

        $this->assertTrue($result->isPassed(), 'the dates were checked against the C-1 part');
        $this->assertSame($c1, $result->attested, 'the very instance C-1 returned is handed on (Step 5 continues from it)');
    }

    // ---- exceptions propagate; nothing recorded; the lock is released (plan §G test 6, S4R-5, tests 2 and 7) ----------

    public function test_every_failure_propagates_with_no_run_and_the_lock_released(): void
    {
        $cases = [
            'store unavailable' => [ImportStoreUnavailable::class, fn () => $this->store->throws = new ImportStoreUnavailable('down')],
            'C-1 not the routed organisation' => [NotTheRoutedOrganisation::class, fn () => $this->reads->partThrows = new NotTheRoutedOrganisation('x')],
            'GB-4 not the routed organisation' => [NotTheRoutedOrganisation::class, fn () => $this->reads->listThrows = new NotTheRoutedOrganisation('x')],
            "Governance's own \\InvalidArgumentException" => [\InvalidArgumentException::class, fn () => $this->reads->partThrows = new \InvalidArgumentException('Governance refused the id')],
            'an unlisted reason (adapter)' => [AttestationAnswerUnexpected::class, fn () => $this->reads->listThrows = new AttestationAnswerUnexpected('history-not-kept')],
            'a day out of range (adapter)' => [\InvalidArgumentException::class, fn () => $this->reads->partThrows = new \InvalidArgumentException('Day 3652059 is outside')],
            'today: not the routed organisation' => [NotTheRoutedOrganisation::class, fn () => $this->zones = new Step4ThrowingZones()],
        ];
        foreach ($cases as $name => [$expected, $arrange]) {
            $this->setUp();
            $arrange();
            try {
                $this->handler($this->zones)->handle(self::command());
                $this->fail("{$name}: no exception");
            } catch (\Throwable $e) {
                $this->assertInstanceOf($expected, $e, $name);
            }
            $this->assertSame([[], 1], [$this->runs->opened, $this->lock->released], "{$name}: nothing recorded, lock released");
        }
    }

    public function test_a_rejected_refused_run_write_propagates_unchanged_never_as_package_integrity(): void
    {
        foreach ([new ImportStoreUnavailable('23514 (fake)'), new ImportStoreIntegrityFailure('23505 (fake)')] as $rejection) {
            $this->setUp();
            $this->reads->partAnswer = CitedPartAnswer::notFound();
            $this->runs->openThrows = $rejection;
            try {
                $this->handler()->handle(self::command());
                $this->fail('the rejected write was swallowed');
            } catch (\Throwable $e) {
                $this->assertSame($rejection, $e, 'the run store\'s own failure propagates as is (test 7: not turned into package-integrity)');
            }
            $this->assertSame(1, $this->lock->released);
        }
    }

    public function test_a_lock_lost_before_the_refused_run_write_propagates_and_nothing_is_recorded(): void
    {
        $this->reads->partAnswer = CitedPartAnswer::notFound();
        $this->lock->loseOnProtectCall = 2;   // the 1st protect is interruptStale; the 2nd is the refused-run write

        try {
            $this->handler()->handle(self::command());
            $this->fail('lock loss was swallowed');
        } catch (ImportLockLost) {
            $this->addToAssertionCount(1);
        }
        $this->assertSame([[], 1], [$this->runs->opened, $this->lock->released]);
    }

    // ---- transactions and stale runs ----------------------------------------------------------------------------------

    public function test_reads_run_outside_protect_and_only_the_run_write_is_protected(): void
    {
        $this->reads->listAnswer = PackageAttestationsList::conflicting([self::part(), self::part(['packageFingerprint' => self::FP_OTHER])]);

        $this->handler()->handle(self::command());

        $this->assertSame(['C-1', 'GB-4'], $this->reads->calls, 'no read ran inside protect');
        $this->assertSame(['interrupt:protected', 'open:refused:protected'], $this->runs->writes);
    }

    public function test_stale_runs_are_marked_first_and_reported(): void
    {
        $this->runs->stale = 2;

        $result = $this->handler()->handle(self::command());

        $this->assertSame(2, $result->interrupted);
        $this->assertSame('interrupt:protected', $this->runs->writes[0]);
    }
}

final class Step4Lock implements ImportLock
{
    public bool $available = true;
    public bool $inside = false;
    public int $acquired = 0;
    public int $released = 0;
    public ?int $loseOnProtectCall = null;
    private int $protects = 0;

    public function acquire(TenantId $organisation, string $package): ?ImportLease
    {
        $this->acquired++;

        return $this->available ? new ImportLease($organisation, $package) : null;
    }

    public function protect(ImportLease $lease, \Closure $operation): mixed
    {
        if (++$this->protects === $this->loseOnProtectCall) {
            throw new ImportLockLost('the fake lost the lock');
        }
        $this->inside = true;
        try {
            return $operation();
        } finally {
            $this->inside = false;
        }
    }

    public function release(ImportLease $lease): LockRelease
    {
        $this->released++;

        return LockRelease::Released;
    }
}

final class Step4RunStore implements ImportRunStore
{
    public int $stale = 0;
    /** @var list<string> */
    public array $writes = [];
    /** @var list<array{state: RunState, reason: ?string, inputs: RunInputs, protected: bool}> */
    public array $opened = [];
    public ?\Throwable $openThrows = null;

    public function __construct(private readonly Step4Lock $lock)
    {
    }

    public function interruptStale(TenantId $organisation, string $package): int
    {
        $this->writes[] = 'interrupt:' . ($this->lock->inside ? 'protected' : 'UNPROTECTED');

        return $this->stale;
    }

    public function open(TenantId $organisation, string $package, RunState $state, ?string $reason, RunInputs $inputs): string
    {
        $this->writes[] = 'open:' . $state->value . ':' . ($this->lock->inside ? 'protected' : 'UNPROTECTED');
        if ($this->openThrows !== null) {   // one-shot: a handler that caught it and wrote again would then succeed (and be caught)
            [$e, $this->openThrows] = [$this->openThrows, null];
            throw $e;
        }
        $this->opened[] = ['state' => $state, 'reason' => $reason, 'inputs' => $inputs, 'protected' => $this->lock->inside];

        return 'run-1';
    }

    public function end(TenantId $organisation, string $package, string $run, RunState $to, ?string $reason): bool
    {
        throw new \LogicException('Step 4 never ends a run');
    }

    public function runs(TenantId $organisation, string $package): array
    {
        return [];
    }
}

final class Step4ImportStore implements ImportStore
{
    /** @var list<string> */
    public array $finds = [];
    public ?\Throwable $throws = null;

    public function __construct(public ?StoredSubmission $stored)
    {
    }

    public function find(TenantId $organisation, string $package): ?StoredSubmission
    {
        $this->finds[] = $package;
        if ($this->throws !== null) {
            throw $this->throws;
        }

        return $this->stored;
    }

    public function save(TenantId $organisation, RegisterPackage $package, string $packageFingerprint, ValidationSnapshot $snapshot, string $snapshotFingerprint): void
    {
        throw new \LogicException('Step 4 never saves a package');
    }
}

final class Step4AttestationReads implements AttestationReads
{
    /** @var list<string> */
    public array $calls = [];
    public ?CitedPartAnswer $partAnswer = null;
    public ?PackageAttestationsList $listAnswer = null;
    public ?\Throwable $partThrows = null;
    public ?\Throwable $listThrows = null;

    public function __construct(private readonly Step4Lock $lock)
    {
    }

    public function part(TenantId $organisation, string $resolutionRef, string $partRef): CitedPartAnswer
    {
        $this->calls[] = 'C-1' . ($this->lock->inside ? ':INSIDE-PROTECT' : '');
        if ($this->partThrows !== null) {
            throw $this->partThrows;
        }

        return $this->partAnswer ?? throw new \LogicException('no C-1 answer arranged');
    }

    public function ofPackage(TenantId $organisation, string $package): PackageAttestationsList
    {
        $this->calls[] = 'GB-4' . ($this->lock->inside ? ':INSIDE-PROTECT' : '');
        if ($this->listThrows !== null) {
            throw $this->listThrows;
        }

        return $this->listAnswer ?? throw new \LogicException('no GB-4 answer arranged');
    }
}

final class Step4ThrowingZones implements OrganisationTimeZoneRepository
{
    public function find(TenantId $organisation): ?\App\Contexts\Organisation\Application\Calendar\Ports\VersionedTimeZone
    {
        throw new NotTheRoutedOrganisation('today asked for another organisation (fake)');
    }

    public function save(OrganisationTimeZone $timeZone, ?int $expectedVersion): void
    {
        throw new \LogicException('not used');
    }
}
