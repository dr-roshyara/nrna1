<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\ImportRunLifecycle;
use App\Contexts\Organisation\Application\Import\Ports\ImportLease;
use App\Contexts\Organisation\Application\Import\Ports\ImportLock;
use App\Contexts\Organisation\Application\Import\Ports\ImportLockLost;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunRecord;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunStore;
use App\Contexts\Organisation\Application\Import\Ports\LockRelease;
use App\Contexts\Organisation\Application\Import\Ports\RunInputs;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 3.3 (PBDIGIT-433; D-460; plan Rev 2.1 §6.2): the run lifecycle's orchestration, with fakes. The REAL
 * ownership proof, session loss and concurrency are proven on PostgreSQL (PostgresImportRunLockTest).
 * - No lock → `refused (run-in-progress)`, NOTHING written, the body never runs (D-460 (b)).
 * - With the lock: stale `running` runs are marked `interrupted` first, under protection; then the body runs.
 * - The lock is released after a normal body AND after a throwing body; the release outcome is reported, never assumed.
 * - Every run write (interrupt, open, end) goes through `protect`; an invalid opening or ending state is refused before
 *   anything is written.
 */
final class ImportRunLifecycleTest extends TestCase
{
    private const O = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';

    private FakeImportLock $lock;
    private FakeImportRunStore $runs;
    private ImportRunLifecycle $lifecycle;

    protected function setUp(): void
    {
        $this->lock = new FakeImportLock();
        $this->runs = new FakeImportRunStore($this->lock);
        $this->lifecycle = new ImportRunLifecycle($this->lock, $this->runs);
    }

    private static function o(): TenantId
    {
        return TenantId::fromString(self::O);
    }

    /** Slice 4.3 (D-479): every opened run names its importer and cited part; these tests do not depend on the values. */
    private static function inputs(): RunInputs
    {
        return new RunInputs(ActorId::fromString('importer-1'), 'res-a', 'p-att');
    }

    public function test_without_the_lock_the_attempt_is_refused_nothing_is_written_and_the_body_never_runs(): void
    {
        $this->lock->available = false;
        $ran = false;
        $result = $this->lifecycle->underLock(self::o(), 'pkg-1', function () use (&$ran) { $ran = true; });

        self::assertFalse($result->acquired);
        self::assertSame('run-in-progress', $result->refusal);
        self::assertFalse($ran);
        self::assertSame([], $this->runs->writes);
        self::assertSame([], $this->lock->released);
    }

    public function test_with_the_lock_stale_runs_are_interrupted_under_protection_before_the_body_and_the_lock_is_released(): void
    {
        $this->runs->stale = 2;
        $order = [];
        $result = $this->lifecycle->underLock(self::o(), 'pkg-1', function (ImportLease $lease) use (&$order) {
            $order[] = 'body:' . $lease->package;

            return 'done';
        });

        self::assertTrue($result->acquired);
        self::assertSame('done', $result->value);
        self::assertSame(2, $result->interrupted);
        self::assertSame(LockRelease::Released, $result->release);
        self::assertSame(['interrupt:protected'], $this->runs->writes);
        self::assertSame(['body:pkg-1'], $order);
        self::assertCount(1, $this->lock->released);
    }

    public function test_the_lock_is_released_when_the_body_throws_and_the_exception_propagates(): void
    {
        try {
            $this->lifecycle->underLock(self::o(), 'pkg-1', function () { throw new \DomainException('body failed'); });
            self::fail('the body exception was swallowed');
        } catch (\DomainException $e) {
            self::assertSame('body failed', $e->getMessage());
        }
        self::assertCount(1, $this->lock->released);
    }

    public function test_the_lock_is_released_when_interrupting_stale_runs_fails(): void
    {
        $this->lock->loseOwnership = true;
        try {
            $this->lifecycle->underLock(self::o(), 'pkg-1', function () { self::fail('the body ran without proven ownership'); });
            self::fail('lock loss was swallowed');
        } catch (ImportLockLost) {
        }
        self::assertSame([], $this->runs->writes);
        self::assertCount(1, $this->lock->released);
    }

    public function test_an_unverified_release_is_reported_as_such_never_as_released(): void
    {
        $this->lock->releaseOutcome = LockRelease::SessionEnded;
        $result = $this->lifecycle->underLock(self::o(), 'pkg-1', fn () => null);
        self::assertSame(LockRelease::SessionEnded, $result->release);
    }

    public function test_open_and_end_write_only_under_protection(): void
    {
        $this->lifecycle->underLock(self::o(), 'pkg-1', function (ImportLease $lease) {
            $run = $this->lifecycle->open($lease, RunState::Running, null, self::inputs());
            self::assertTrue($this->lifecycle->end($lease, $run, RunState::Completed, null));
        });
        self::assertSame(['interrupt:protected', 'open:running:protected', 'end:completed:protected'], $this->runs->writes);
    }

    public function test_lock_loss_before_a_write_stops_the_write(): void
    {
        $this->lifecycle->underLock(self::o(), 'pkg-1', function (ImportLease $lease) {
            $this->lock->loseOwnership = true;
            try {
                $this->lifecycle->open($lease, RunState::Running, null, self::inputs());
                self::fail('a run was opened without proven ownership');
            } catch (ImportLockLost) {
            }
        });
        self::assertSame(['interrupt:protected'], $this->runs->writes);
    }

    public function test_a_run_opens_only_as_running_or_refused_and_ends_only_as_an_end_state(): void
    {
        $this->lifecycle->underLock(self::o(), 'pkg-1', function (ImportLease $lease) {
            foreach ([RunState::Completed, RunState::CompletedWithWaiting, RunState::Failed, RunState::Interrupted] as $state) {
                try {
                    $this->lifecycle->open($lease, $state, $state->requiresReason() ? 'x' : null, self::inputs());
                    self::fail("opened as {$state->value}");
                } catch (\InvalidArgumentException) {
                }
            }
            foreach ([RunState::Running, RunState::Refused] as $state) {
                try {
                    $this->lifecycle->end($lease, 'run-1', $state, $state->requiresReason() ? 'x' : null);
                    self::fail("ended as {$state->value}");
                } catch (\InvalidArgumentException) {
                }
            }
            foreach ([[RunState::Refused, null], [RunState::Running, 'x']] as [$state, $reason]) {
                try {
                    $this->lifecycle->open($lease, $state, $reason, self::inputs());
                    self::fail("{$state->value} opened with a wrong reason");
                } catch (\InvalidArgumentException) {
                }
            }
        });
        self::assertSame(['interrupt:protected'], $this->runs->writes);
    }

    public function test_a_lost_compare_and_set_is_reported_not_assumed(): void
    {
        $this->runs->endSucceeds = false;
        $this->lifecycle->underLock(self::o(), 'pkg-1', function (ImportLease $lease) {
            self::assertFalse($this->lifecycle->end($lease, 'run-1', RunState::Completed, null));
        });
    }
}

final class FakeImportLock implements ImportLock
{
    public bool $available = true;
    public bool $loseOwnership = false;
    public bool $inside = false;
    public LockRelease $releaseOutcome = LockRelease::Released;
    /** @var list<ImportLease> */
    public array $released = [];

    public function acquire(TenantId $organisation, string $package): ?ImportLease
    {
        return $this->available ? new ImportLease($organisation, $package) : null;
    }

    public function protect(ImportLease $lease, \Closure $operation): mixed
    {
        if ($this->loseOwnership) {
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
        $this->released[] = $lease;

        return $this->releaseOutcome;
    }
}

final class FakeImportRunStore implements ImportRunStore
{
    /** @var list<string> */
    public array $writes = [];
    public int $stale = 0;
    public bool $endSucceeds = true;

    public function __construct(private readonly FakeImportLock $lock)
    {
    }

    private function mark(string $what): void
    {
        $this->writes[] = $what . ($this->lock->inside ? ':protected' : ':UNPROTECTED');
    }

    public function interruptStale(TenantId $organisation, string $package): int
    {
        $this->mark('interrupt');

        return $this->stale;
    }

    public function open(TenantId $organisation, string $package, RunState $state, ?string $reason, RunInputs $inputs): string
    {
        $this->mark('open:' . $state->value);

        return 'run-1';
    }

    public function end(TenantId $organisation, string $package, string $run, RunState $to, ?string $reason): bool
    {
        $this->mark('end:' . $to->value . ($package === 'pkg-1' ? '' : ':WRONG-PACKAGE'));

        return $this->endSucceeds;
    }

    public function runs(TenantId $organisation, string $package): array
    {
        return [];
    }
}
