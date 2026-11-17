<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Membership\Organisational;

use App\Contexts\Membership\Application\Organisational\AdmitMember;
use App\Contexts\Membership\Application\Organisational\AdmitMemberHandler;
use App\Contexts\Membership\Application\Organisational\Ports\PushReceiptStorePort;
use App\Contexts\Membership\Application\Organisational\Push\ApplyPushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedCompetence;
use App\Contexts\Membership\Application\Organisational\Push\PushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushOutcomeStatus;
use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Membership\Application\Organisational\ScheduleResignation;
use App\Contexts\Membership\Application\Organisational\ScheduleResignationHandler;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresHeldPartStore;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberOfFact;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberRepository;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresPushReceiptStore;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresScheduledResignationStore;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Support\FixedOffsetOrganisationCalendar;
use Tests\Support\ScriptedLedgerClockReader;
use Tests\Unit\Contexts\Membership\Application\Organisational\Support\FakeAuthority;

/**
 * PBDIGIT-354 S2-6a on PostgreSQL (D-247, D-248, D-257, D-258): a pushed part through the real repository, receipts
 * and fact lookup. The command key commits WITH the fact, so "applied" is atomic; a receipt lost between the append and
 * its write is rebuilt from the key on redelivery. Receipts are append-only with one final outcome per part.
 * Day ordinals: 20000 = 2024-10-04 (admission), 20010 (declaration), 20020, 20030 = 2024-11-03, 20035 = 2024-11-08.
 */
final class PostgresPushedPartTest extends MembershipPostgresTestCase
{
    private int $minute = 0;

    private static function at(int $day, int $hour = 0, int $minute = 0): int
    {
        return ($day * 86_400 + $hour * 3_600 + $minute * 60) * 1_000_000;
    }

    private function members(): PostgresMemberRepository
    {
        $reading = self::at(20_035, 9, $this->minute++);

        return new PostgresMemberRepository(DB::connection(), new ScriptedLedgerClockReader(static fn (): int => $reading));
    }

    private function useCase(?PushReceiptStorePort $receipts = null): ApplyPushedPart
    {
        return new ApplyPushedPart($this->members(), $receipts ?? new PostgresPushReceiptStore(DB::connection()), new PostgresMemberOfFact(DB::connection()),
            new PostgresHeldPartStore(DB::connection()), new \App\Contexts\Membership\Infrastructure\Organisational\PostgresGroupAppend(DB::connection(), $this->members()));
    }

    /** an organisation with P1 admitted as M1 (period A1); optionally P2 as M2 with the SAME period fact id A1 */
    private function organisation(bool $second = false): TenantId
    {
        $org = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $org, 'name' => 's26a', 'slug' => 's26a-' . $org, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        foreach ($second ? [['P1', 'M1'], ['P2', 'M2']] : [['P1', 'M1']] as [$person, $member]) {
            $admit = self::at(20_000, 9, $this->minute++);
            $this->assertTrue((new AdmitMemberHandler(new PostgresMemberRepository(DB::connection(), new ScriptedLedgerClockReader(static fn (): int => $admit)), new FakeAuthority()))->handle(
                new AdmitMember($org, $person, $member, 'A1', 20_000, 20_000, 20_365, false, 'registrar-1', 'decl-fixture', null, "k-admit-{$member}"))->isAppended());
        }

        return TenantId::fromString($org);
    }

    private static function competence(): PushedCompetence
    {
        return new PushedCompetence('authorised', CompetenceKind::WorkedOut, 'statute §12(3)', '2026-03', TimePoint::of(20_030), Instant::of(self::at(20_030, 19)), 'sha256:9f2c');
    }

    private static function exclusion(TenantId $org, string $part = 'part-x', int $day = 20_030, string $fingerprint = 'sha256:aa'): PushedPart
    {
        return PushedPart::exclusion($org->value(), $part, 'res-1', TimePoint::of($day), TimePoint::of($day), Instant::of(self::at($day, 20)), 'board', 'sitting-1',
            self::competence(), 'P1', 'A1', $fingerprint);
    }

    private static function annulment(TenantId $org, ?string $targetPart, ?string $targetFact = null, string $part = 'part-an'): PushedPart
    {
        return PushedPart::annulment($org->value(), $part, 'res-2', TimePoint::of(20_032), TimePoint::of(20_032), Instant::of(self::at(20_032, 20)), 'board', 'sitting-2',
            self::competence(), $targetPart, $targetFact, null, 'sha256:bb');
    }

    /** @return list<string> */
    private static function log(TenantId $org): array
    {
        return array_map(static fn ($r) => "{$r->membership_id}:{$r->kind}:{$r->fact_id}" . ($r->effective_at === null ? '' : "@{$r->effective_at}"),
            DB::select('SELECT membership_id, kind, fact_id, effective_at FROM org_membership_facts WHERE organisation_id = ? ORDER BY membership_id, seq', [$org->value()]));
    }

    /** @return list<string> */
    private static function receipts(TenantId $org): array
    {
        return array_map(static fn ($r) => "{$r->part_id}:{$r->status}" . ($r->reason === null ? '' : "({$r->reason})") . ($r->membership_id === null ? '' : " {$r->membership_id} {$r->fact_ids}"),
            DB::select('SELECT part_id, status, reason, membership_id, fact_ids::text AS fact_ids FROM org_membership_push_receipts WHERE organisation_id = ? ORDER BY seq', [$org->value()]));
    }

    public function test_an_exclusion_is_appended_with_its_evidence_and_its_receipt(): void
    {
        $org = $this->organisation();

        $out = $this->useCase()->apply($org, self::exclusion($org));

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
        $this->assertSame(['M1:admit:A1@2024-10-04', 'M1:end:gov:part-x@2024-11-03'], self::log($org));
        $this->assertSame(['part-x:applied M1 ["gov:part-x"]'], self::receipts($org));
        $p = json_decode((string) DB::table('org_membership_facts')->where('organisation_id', $org->value())->where('fact_id', 'gov:part-x')->value('provenance'), true);
        $this->assertSame('board', $p['actorOrSource']);
        $this->assertSame('exclusion', DB::table('org_membership_facts')->where('organisation_id', $org->value())->where('fact_id', 'gov:part-x')->value('end_kind'));
        $this->assertSame(1, (int) DB::selectOne("SELECT count(*) AS n FROM org_membership_commands WHERE organisation_id = ? AND idempotency_key = 'pushed-part:part-x'", [$org->value()])->n, 'the key committed with the fact');
    }

    public function test_redelivery_and_a_conflicting_duplicate(): void
    {
        $org = $this->organisation();
        $this->useCase()->apply($org, self::exclusion($org));

        $this->assertSame(PushOutcomeStatus::Applied, $this->useCase()->apply($org, self::exclusion($org))->status);
        $this->assertSame(PushOutcomeStatus::ConflictingDuplicate, $this->useCase()->apply($org, self::exclusion($org, fingerprint: 'sha256:other'))->status);

        $this->assertSame(['M1:admit:A1@2024-10-04', 'M1:end:gov:part-x@2024-11-03'], self::log($org));
        $this->assertSame(['part-x:applied M1 ["gov:part-x"]', 'part-x:conflicting-duplicate'], self::receipts($org));
    }

    public function test_a_receipt_lost_after_the_append_is_rebuilt_from_the_key_on_redelivery(): void
    {
        $org = $this->organisation();
        $failing = new class implements PushReceiptStorePort {
            public function record(TenantId $tenant, PushReceipt $receipt): void
            {
                throw new \RuntimeException('crash after the append');
            }

            public function outcomeOf(TenantId $tenant, string $partId): ?PushReceipt
            {
                return null;
            }
        };
        try {
            $this->useCase($failing)->apply($org, self::exclusion($org));
            $this->fail('expected the crash');
        } catch (\RuntimeException) {
        }
        $this->assertSame([], self::receipts($org));

        $this->assertSame(PushOutcomeStatus::Applied, $this->useCase()->apply($org, self::exclusion($org))->status);

        $this->assertSame(['M1:admit:A1@2024-10-04', 'M1:end:gov:part-x@2024-11-03'], self::log($org), 'one End, not two');
        $this->assertSame(['part-x:applied M1 ["gov:part-x"]'], self::receipts($org));
    }

    public function test_d240_an_exclusion_on_or_after_a_pending_scheduled_resignation_is_inapplicable(): void
    {
        $org = $this->organisation();
        $store = new PostgresScheduledResignationStore(DB::connection(), new ScriptedLedgerClockReader(static fn (): int => self::at(20_020, 12)), new FixedOffsetOrganisationCalendar(0));
        $this->assertTrue((new ScheduleResignationHandler($this->members(), $store, new FakeAuthority()))->handle(
            new ScheduleResignation($org->value(), 'M1', 'D1', 20_010, 20_030, 'P1', null, 'k-schedule'))->isRecorded());

        $out = $this->useCase()->apply($org, self::exclusion($org));

        $this->assertSame('pending-scheduled-resignation', $out->reason);
        $this->assertSame(['M1:admit:A1@2024-10-04'], self::log($org));
        $this->assertSame(['part-x:inapplicable(pending-scheduled-resignation)'], self::receipts($org));
    }

    public function test_d247_out_of_order_then_resent_and_applied(): void
    {
        $org = $this->organisation();

        $this->assertSame('target-not-yet-applied', $this->useCase()->apply($org, self::annulment($org, 'part-x'))->reason);
        $this->useCase()->apply($org, self::exclusion($org));
        $this->assertSame(PushOutcomeStatus::Applied, $this->useCase()->apply($org, self::annulment($org, 'part-x'))->status);

        $this->assertSame(['M1:admit:A1@2024-10-04', 'M1:end:gov:part-x@2024-11-03', 'M1:annul:gov:part-an'], self::log($org));
        $this->assertSame(['part-an:inapplicable(target-not-yet-applied)', 'part-x:applied M1 ["gov:part-x"]', 'part-an:applied M1 ["gov:part-an"]'], self::receipts($org));
    }

    public function test_d258_annulment_by_fact_reference_and_q18_ambiguity(): void
    {
        $org = $this->organisation(second: true);

        $this->assertSame('target-ambiguous', $this->useCase()->apply($org, self::annulment($org, null, 'A1'))->reason, 'A1 is held by M1 and M2');
        $this->assertSame('target-not-found', $this->useCase()->apply($org, self::annulment($org, null, 'NOPE', 'part-an2'))->reason);
        $this->assertSame(['M1:admit:A1@2024-10-04', 'M2:admit:A1@2024-10-04'], self::log($org));

        $single = $this->organisation();
        $this->assertSame(PushOutcomeStatus::Applied, $this->useCase()->apply($single, self::annulment($single, null, 'A1'))->status);
        $this->assertSame(['M1:admit:A1@2024-10-04', 'M1:annul:gov:part-an'], self::log($single));
    }

    /** D-262 on PostgreSQL: {personRef, factRef} names one fact even when members share the fact id; only in the tenant's own records. */
    public function test_d262_annulment_by_person_and_fact_is_exact_and_organisation_scoped(): void
    {
        $org = $this->organisation(second: true);   // M1 (P1) and M2 (P2) both hold fact id A1
        $other = $this->organisation();              // another organisation: P1 there too, also with A1
        $part = PushedPart::annulment($org->value(), 'part-pf', 'res-5', TimePoint::of(20_032), TimePoint::of(20_032), Instant::of(self::at(20_032, 20)), 'board', 'sitting-3',
            self::competence(), null, 'A1', null, 'sha256:pf', targetPersonRef: 'P2');

        $out = $this->useCase()->apply($org, $part);

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
        $this->assertSame('M2', $out->memberId);
        $this->assertSame(['M1:admit:A1@2024-10-04', 'M2:admit:A1@2024-10-04', 'M2:annul:gov:part-pf'], self::log($org));
        $this->assertSame(['M1:admit:A1@2024-10-04'], self::log($other), 'the other organisation is untouched');
        $this->assertSame('target-not-found', $this->useCase()->apply($org, PushedPart::annulment($org->value(), 'part-pf9', 'res-5', TimePoint::of(20_032), TimePoint::of(20_032),
            Instant::of(self::at(20_032, 20)), 'board', 'sitting-3', self::competence(), null, 'A1', null, 'sha256:pf9', targetPersonRef: 'P9'))->reason);
    }

    public function test_receipts_are_organisation_scoped(): void
    {
        $a = $this->organisation();
        $b = $this->organisation();
        $this->useCase()->apply($a, self::exclusion($a));

        $this->assertSame('target-not-yet-applied', $this->useCase()->apply($b, self::annulment($b, 'part-x'))->reason, "A's part is not B's");
        $this->assertSame(['M1:admit:A1@2024-10-04'], self::log($b));
    }

    public function test_receipts_are_append_only_with_one_final_outcome_per_part(): void
    {
        $org = $this->organisation();
        $this->useCase()->apply($org, self::exclusion($org));

        foreach (["UPDATE org_membership_push_receipts SET reason = 'x' WHERE organisation_id = ?", 'DELETE FROM org_membership_push_receipts WHERE organisation_id = ?'] as $sql) {
            try {
                DB::statement($sql, [$org->value()]);
                $this->fail("{$sql} must be refused");
            } catch (QueryException $e) {
                $this->assertStringContainsString('append-only', $e->getMessage());
            }
        }
        try {
            DB::insert("INSERT INTO org_membership_push_receipts (organisation_id, part_id, content_fingerprint, kind, status, reason) VALUES (?, 'part-x', 'sha256:zz', 'exclusion', 'inapplicable', 'refused:x')", [$org->value()]);
            $this->fail('a second final outcome must be refused');
        } catch (QueryException $e) {
            $this->assertStringContainsString('org_membership_push_receipts_one_final', $e->getMessage());
        }
        (new PostgresPushReceiptStore(DB::connection()))->record($org, new PushReceipt('part-x', 'sha256:zz', \App\Contexts\Membership\Application\Organisational\Push\PushedPartKind::Exclusion,
            \App\Contexts\Membership\Application\Organisational\Push\PushOutcome::inapplicable('refused:x')));
        $this->assertSame(['part-x:applied M1 ["gov:part-x"]'], self::receipts($org), 'the store ignores a second final outcome: the first stands');
    }

    private static function futureExclusion(TenantId $org, string $fingerprint = 'sha256:fx'): PushedPart
    {
        return PushedPart::exclusion($org->value(), 'part-x', 'res-1', TimePoint::of(20_030), TimePoint::of(20_040), Instant::of(self::at(20_030, 20)), 'board', 'sitting-1',
            self::competence(), 'P1', 'A1', $fingerprint);
    }

    /** S2-6b on PostgreSQL (D-246, D-270): held outside the ledger, round-tripped exactly, once per part, organisation-scoped. */
    public function test_s2_6b_a_future_exclusion_is_held_round_trips_and_is_scoped(): void
    {
        $org = $this->organisation();
        $other = $this->organisation();

        $out = $this->useCase()->apply($org, self::futureExclusion($org));
        $this->useCase()->apply($org, self::futureExclusion($org));   // redelivery

        $this->assertSame(PushOutcomeStatus::Held, $out->status);
        $this->assertSame(['M1:admit:A1@2024-10-04'], self::log($org), 'nothing enters the ledger');
        $this->assertSame(['part-x:held M1 []'], self::receipts($org));
        $this->assertSame(1, (int) DB::selectOne('SELECT count(*) AS n FROM org_membership_held_parts WHERE organisation_id = ?', [$org->value()])->n);
        $held = (new PostgresHeldPartStore(DB::connection()))->find($org, 'part-x');
        $this->assertEquals(self::futureExclusion($org), $held?->part, 'the part round-trips exactly');
        $this->assertSame('M1', $held?->memberId);
        $this->assertNull((new PostgresHeldPartStore(DB::connection()))->find($other, 'part-x'), "another organisation never sees it");
    }

    /** D-259, D-272 on PostgreSQL: the cancellation is the held part's one final outcome; the annulment is applied with no fact. */
    public function test_d272_an_annulment_cancels_a_held_part_and_a_second_one_is_inapplicable(): void
    {
        $org = $this->organisation();
        $this->useCase()->apply($org, self::futureExclusion($org));

        $out = $this->useCase()->apply($org, self::annulment($org, 'part-x'));
        $second = $this->useCase()->apply($org, self::annulment($org, 'part-x', part: 'part-an2'));

        $this->assertSame([PushOutcomeStatus::Applied, 'M1', []], [$out->status, $out->memberId, $out->factIds]);
        $this->assertSame('target-cancelled', $second->reason);
        $this->assertSame(['part-x:held M1 []', 'part-x:cancelled(part-an) M1 []', 'part-an:applied M1 []', 'part-an2:inapplicable(target-cancelled)'], self::receipts($org));
        $this->assertSame(['M1:admit:A1@2024-10-04'], self::log($org));
    }

    /** D-272: `applied` may name no fact ONLY for an annulment; held parts are insert-only. */
    public function test_d272_the_schema_keeps_the_relaxation_narrow_and_held_parts_insert_only(): void
    {
        $org = $this->organisation();
        try {
            DB::insert("INSERT INTO org_membership_push_receipts (organisation_id, part_id, content_fingerprint, kind, status, membership_id) VALUES (?, 'part-q', 'sha256:q', 'exclusion', 'applied', 'M1')", [$org->value()]);
            $this->fail('an applied exclusion without a fact must be refused');
        } catch (QueryException $e) {
            $this->assertStringContainsString('org_membership_push_receipts_status_check', $e->getMessage());
        }
        $this->useCase()->apply($org, self::futureExclusion($org));
        foreach (["UPDATE org_membership_held_parts SET member_id = 'M9' WHERE organisation_id = ?", 'DELETE FROM org_membership_held_parts WHERE organisation_id = ?'] as $sql) {
            try {
                DB::statement($sql, [$org->value()]);
                $this->fail("{$sql} must be refused");
            } catch (QueryException $e) {
                $this->assertStringContainsString('insert-only', $e->getMessage());
            }
        }
    }
}
