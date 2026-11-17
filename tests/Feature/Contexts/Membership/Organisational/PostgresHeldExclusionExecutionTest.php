<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Membership\Organisational;

use App\Contexts\Membership\Application\Organisational\AdmitMember;
use App\Contexts\Membership\Application\Organisational\AdmitMemberHandler;
use App\Contexts\Membership\Application\Organisational\Ports\OrganisationCalendar;
use App\Contexts\Membership\Application\Organisational\Push\ApplyPushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedCompetence;
use App\Contexts\Membership\Application\Organisational\Push\PushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushOutcomeStatus;
use App\Contexts\Membership\Application\Organisational\ScheduleResignation;
use App\Contexts\Membership\Application\Organisational\ScheduleResignationHandler;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Membership\Infrastructure\Organisational\ClosingStepExecutions;
use App\Contexts\Membership\Infrastructure\Organisational\HeldExclusionExecutor;
use App\Contexts\Membership\Infrastructure\Organisational\LedgerClockCloser;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresHeldPartStore;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresLedgerClockReader;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberOfFact;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberRepository;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresPushReceiptStore;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresScheduledResignationStore;
use App\Contexts\Membership\Infrastructure\Organisational\ScheduledResignationExecutor;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Unit\Contexts\Membership\Application\Organisational\Support\FakeAuthority;

/**
 * PBDIGIT-354 S2-6b-2 on PostgreSQL (D-246, D-270; R-2 … R-4): the ledger close executes due held exclusions, in its own
 * transaction (holding the organisation's clock row), AFTER due scheduled resignations (D-240: they take effect first).
 * - On or after the effective date: one End(exclusion), effective on the held date, the organ's provenance and adoption
 *   kept; the part's final outcome `applied`. Before the date: nothing. Re-running the close: nothing more.
 * - A cancelled held part is never executed (its final outcome stands).
 * - The period already ended (e.g. the member's own resignation, executed first in the same close) →
 *   `inapplicable(no-open-period)`, final, nothing appended. A pending LATER resignation does not refuse it (D-240 refuses
 *   only an End on or after its date): the exclusion ends the period and the declaration is superseded (MI-3).
 * Day ordinals: 20000 = 2024-10-04 (admission); the organ decided 20030 (2024-11-03), effective 20040 (2024-11-13).
 */
final class PostgresHeldExclusionExecutionTest extends MembershipPostgresTestCase
{
    private const DUE = 20_040;

    private static function calendar(int $day): OrganisationCalendar
    {
        return new class ($day) implements OrganisationCalendar {
            public function __construct(private int $day) {}
            public function localDateAt(TenantId $organisation, Instant $t): TimePoint
            {
                return TimePoint::of($this->day);
            }
        };
    }

    private static function members(): PostgresMemberRepository
    {
        return new PostgresMemberRepository(DB::connection(), new PostgresLedgerClockReader());
    }

    private static function close(string $org, int $day): void
    {
        $cal = self::calendar($day);
        (new LedgerClockCloser(DB::connection(), new PostgresLedgerClockReader(),
            new ClosingStepExecutions([new ScheduledResignationExecutor($cal), new HeldExclusionExecutor($cal)])))->closeOrRead(TenantId::fromString($org));
    }

    private static function useCase(): ApplyPushedPart
    {
        return new ApplyPushedPart(self::members(), new PostgresPushReceiptStore(DB::connection()), new PostgresMemberOfFact(DB::connection()),
            new PostgresHeldPartStore(DB::connection()), new \App\Contexts\Membership\Infrastructure\Organisational\PostgresGroupAppend(DB::connection(), self::members()));
    }

    private static function competence(): PushedCompetence
    {
        return new PushedCompetence('authorised', CompetenceKind::WorkedOut, 'statute §12(3)', '2026-03', TimePoint::of(20_030), Instant::of(1_730_662_000_000_000), 'sha256:9f2c');
    }

    private static function heldExclusion(string $org): PushedPart
    {
        return PushedPart::exclusion($org, 'part-x', 'res-1', TimePoint::of(20_030), TimePoint::of(self::DUE), Instant::of(1_730_662_930_000_000), 'board', 'sitting-1',
            self::competence(), 'P1', 'A1', 'sha256:fx');
    }

    /** an organisation with P1 admitted as M1 (period A1) and part-x held */
    private function organisation(?int $resignationOn = null): string
    {
        $org = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $org, 'name' => 's26b2', 'slug' => 's26b2-' . $org, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        $this->assertTrue((new AdmitMemberHandler(self::members(), new FakeAuthority()))->handle(
            new AdmitMember($org, 'P1', 'M1', 'A1', 20_000, 20_000, 20_365, false, 'registrar-1', 'decl-fixture', null, 'k-admit'))->isAppended());
        if ($resignationOn !== null) {
            $store = new PostgresScheduledResignationStore(DB::connection(), new PostgresLedgerClockReader(), self::calendar(20_031));
            $this->assertTrue((new ScheduleResignationHandler(self::members(), $store, new FakeAuthority()))->handle(
                new ScheduleResignation($org, 'M1', 'D1', 20_031, $resignationOn, 'P1', null, 'k-schedule'))->isRecorded());
        }
        $this->assertSame(PushOutcomeStatus::Held, self::useCase()->apply(TenantId::fromString($org), self::heldExclusion($org))->status);

        return $org;
    }

    /** @return list<string> */
    private static function log(string $org): array
    {
        return array_map(static fn ($r) => "{$r->membership_id}:{$r->kind}:{$r->fact_id}" . ($r->effective_at === null ? '' : "@{$r->effective_at}"),
            DB::select('SELECT membership_id, kind, fact_id, effective_at FROM org_membership_facts WHERE organisation_id = ? ORDER BY membership_id, seq', [$org]));
    }

    /** @return list<string> */
    private static function receipts(string $org): array
    {
        return array_map(static fn ($r) => "{$r->part_id}:{$r->status}" . ($r->reason === null ? '' : "({$r->reason})") . ($r->membership_id === null ? '' : " {$r->fact_ids}"),
            DB::select('SELECT part_id, status, reason, membership_id, fact_ids::text AS fact_ids FROM org_membership_push_receipts WHERE organisation_id = ? ORDER BY seq', [$org]));
    }

    public function test_d270_the_close_executes_a_due_held_exclusion_once_on_its_date_keeping_the_organs_decision(): void
    {
        $org = $this->organisation();

        self::close($org, self::DUE - 1);
        $this->assertSame(['M1:admit:A1@2024-10-04'], self::log($org), 'not before its date');

        self::close($org, self::DUE);
        self::close($org, self::DUE + 3);   // a later close finds nothing more to do

        $this->assertSame(['M1:admit:A1@2024-10-04', 'M1:end:gov:part-x@2024-11-13'], self::log($org));
        $this->assertSame(['part-x:held []', 'part-x:applied ["gov:part-x"]'], self::receipts($org));
        $fact = DB::table('org_membership_facts')->where('organisation_id', $org)->where('fact_id', 'gov:part-x')->first();
        $this->assertSame('exclusion', $fact->end_kind);
        $this->assertSame('board', json_decode((string) $fact->provenance, true)['actorOrSource'], "the organ's provenance");
        $this->assertSame(1_730_662_930, (int) DB::selectOne('SELECT extract(epoch from decided_at)::bigint AS s FROM org_membership_facts WHERE organisation_id = ? AND fact_id = ?', [$org, 'gov:part-x'])->s,
            "decided when the organ adopted it, not when executed (D-270)");
        $this->assertSame(1, (int) DB::selectOne("SELECT count(*) AS n FROM org_membership_commands WHERE organisation_id = ? AND idempotency_key = 'pushed-part:part-x'", [$org])->n);
    }

    public function test_a_cancelled_held_exclusion_is_never_executed(): void
    {
        $org = $this->organisation();
        $annul = PushedPart::annulment($org, 'part-an', 'res-2', TimePoint::of(20_035), TimePoint::of(20_035), Instant::of(1_731_000_000_000_000), 'board', 'sitting-2',
            self::competence(), 'part-x', null, null, 'sha256:an');
        self::useCase()->apply(TenantId::fromString($org), $annul);

        self::close($org, self::DUE);

        $this->assertSame(['M1:admit:A1@2024-10-04'], self::log($org));
        $this->assertSame(['part-x:held []', 'part-x:cancelled(part-an) []', 'part-an:applied []'], self::receipts($org));
    }

    public function test_r3_a_period_already_ended_before_the_date_makes_it_finally_inapplicable(): void
    {
        $org = $this->organisation(resignationOn: 20_035);   // the member's own scheduled resignation, earlier

        self::close($org, self::DUE);   // the resignation first (D-240), then the exclusion

        $this->assertSame(['M1:admit:A1@2024-10-04', 'M1:end:scheduled-resignation:D1@2024-11-08'], self::log($org));
        $this->assertSame(['part-x:held []', 'part-x:inapplicable(no-open-period)'], self::receipts($org));
    }

    /** D-240 refuses only an End ON OR AFTER a pending resignation's date; an exclusion before it ends the period (MI-3). */
    public function test_d240_an_exclusion_before_a_pending_later_resignation_takes_effect_and_the_resignation_is_superseded(): void
    {
        $org = $this->organisation(resignationOn: 20_050);

        self::close($org, self::DUE);
        self::close($org, 20_050);

        $this->assertSame(['M1:admit:A1@2024-10-04', 'M1:end:gov:part-x@2024-11-13'], self::log($org), 'one End only');
        $this->assertSame(['part-x:held []', 'part-x:applied ["gov:part-x"]'], self::receipts($org));
        $this->assertSame('superseded', DB::table('org_membership_scheduled_resignations')->where('organisation_id', $org)->value('state'));
    }

    public function test_an_executed_exclusion_is_annulled_by_the_normal_route_afterwards(): void
    {
        $org = $this->organisation();
        self::close($org, self::DUE);
        $annul = PushedPart::annulment($org, 'part-an', 'res-2', TimePoint::of(20_045), TimePoint::of(20_045), Instant::of(1_731_700_000_000_000), 'board', 'sitting-2',
            self::competence(), 'part-x', null, null, 'sha256:an');

        $out = self::useCase()->apply(TenantId::fromString($org), $annul);

        $this->assertSame([PushOutcomeStatus::Applied, ['gov:part-an']], [$out->status, $out->factIds], 'annuls the written fact');
    }

    /** Crash after claiming and appending, before the close commits: nothing survives; the next close executes it once. */
    public function test_a_failure_inside_the_close_leaves_nothing_and_a_retry_executes_once(): void
    {
        $org = $this->organisation();
        $closedBefore = DB::table('org_membership_ledger_clocks')->where('organisation_id', $org)->value('closed_through');
        $crashing = new class (new HeldExclusionExecutor(self::calendar(self::DUE))) implements \App\Contexts\Membership\Infrastructure\Organisational\DueScheduledResignations {
            public function __construct(private \App\Contexts\Membership\Infrastructure\Organisational\DueScheduledResignations $inner) {}
            public function executeDue(\Illuminate\Database\Connection $db, TenantId $organisation, Instant $t): void
            {
                $this->inner->executeDue($db, $organisation, $t);
                throw new \RuntimeException('the process stops before the close commits');
            }
        };

        (new LedgerClockCloser(DB::connection(), new PostgresLedgerClockReader(), $crashing))->closeOrRead(TenantId::fromString($org));

        $this->assertSame(['M1:admit:A1@2024-10-04'], self::log($org), 'no fact');
        $this->assertSame(['part-x:held []'], self::receipts($org), 'no claim: the part is still waiting');
        $this->assertSame($closedBefore, DB::table('org_membership_ledger_clocks')->where('organisation_id', $org)->value('closed_through'), 'closedThrough unchanged');

        self::close($org, self::DUE);
        self::close($org, self::DUE);

        $this->assertSame(['M1:admit:A1@2024-10-04', 'M1:end:gov:part-x@2024-11-13'], self::log($org));
        $this->assertSame(['part-x:held []', 'part-x:applied ["gov:part-x"]'], self::receipts($org));
    }

    public function test_the_close_executes_only_its_own_organisations_held_parts(): void
    {
        $a = $this->organisation();
        $b = $this->organisation();

        self::close($a, self::DUE);

        $this->assertSame(['M1:admit:A1@2024-10-04', 'M1:end:gov:part-x@2024-11-13'], self::log($a));
        $this->assertSame(['M1:admit:A1@2024-10-04'], self::log($b), "B's held part waits for B's own close");
        $this->assertSame(['part-x:held []'], self::receipts($b));
    }
}
