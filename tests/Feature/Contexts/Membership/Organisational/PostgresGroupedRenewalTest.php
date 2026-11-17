<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Membership\Organisational;

use App\Contexts\Membership\Application\Organisational\AdmitMember;
use App\Contexts\Membership\Application\Organisational\AdmitMemberHandler;
use App\Contexts\Membership\Application\Organisational\IdempotencyKey;
use App\Contexts\Membership\Application\Organisational\Ports\GroupMarker;
use App\Contexts\Membership\Application\Organisational\Ports\GroupMemberAppend;
use App\Contexts\Membership\Application\Organisational\Push\ApplyPushedPart;
use App\Contexts\Membership\Application\Organisational\Push\FactRef;
use App\Contexts\Membership\Application\Organisational\Push\PushedCompetence;
use App\Contexts\Membership\Application\Organisational\Push\PushedGroup;
use App\Contexts\Membership\Application\Organisational\Push\PushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedPartKind;
use App\Contexts\Membership\Application\Organisational\Push\PushedRenewalItem;
use App\Contexts\Membership\Application\Organisational\Push\PushOutcome;
use App\Contexts\Membership\Application\Organisational\Push\PushOutcomeStatus;
use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Membership\Domain\Organisational\Provenance;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresGroupAppend;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresHeldPartStore;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresLedgerClockReader;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberOfFact;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberRepository;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresPushReceiptStore;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Unit\Contexts\Membership\Application\Organisational\Support\FakeAuthority;

/**
 * PBDIGIT-354 S2-6c-1 on PostgreSQL (D-177 C-3, H-2, M-8; contract §4, §5, §8): a renewal part, ungrouped or an
 * indivisible group, is applied ALL OR NOTHING in one transaction: the clock row, the group marker (before any append),
 * every member's Renew, and the part's receipt (with its (record, fact) pairs when several records are named).
 * Day ordinals: 20000 = 2024-10-04 (admissions, term to 20365); the renewal is decided and effective on 20100.
 */
final class PostgresGroupedRenewalTest extends MembershipPostgresTestCase
{
    private static function members(): PostgresMemberRepository
    {
        return new PostgresMemberRepository(DB::connection(), new PostgresLedgerClockReader());
    }

    private static function useCase(): ApplyPushedPart
    {
        return new ApplyPushedPart(self::members(), new PostgresPushReceiptStore(DB::connection()), new PostgresMemberOfFact(DB::connection()),
            new PostgresHeldPartStore(DB::connection()), new PostgresGroupAppend(DB::connection(), self::members()));
    }

    private static function competence(): PushedCompetence
    {
        return new PushedCompetence('authorised', CompetenceKind::WorkedOut, 'statute §7', '2026-03', TimePoint::of(20_100), Instant::of(1_737_000_000_000_000), 'sha256:c');
    }

    /** @param list<array{0: string, 1: string, 2: ?int}> $items */
    private static function renewal(string $org, array $items, ?string $group = 'g-1', string $part = 'part-r', string $fingerprint = 'sha256:r'): PushedPart
    {
        return PushedPart::renewal($org, $part, 'res-9', TimePoint::of(20_100), TimePoint::of(20_100), Instant::of(1_737_100_000_000_000), 'board', 'sitting-9',
            self::competence(), $fingerprint,
            array_map(static fn (array $i) => new PushedRenewalItem($i[0], $i[1], $i[2] === null ? TimePoint::infinity() : TimePoint::of($i[2])), $items),
            $group === null ? null : new PushedGroup($group, count($items)));
    }

    private function organisation(): string
    {
        $org = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $org, 'name' => 's26c', 'slug' => 's26c-' . $org, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        foreach ([['P1', 'M1'], ['P2', 'M2']] as [$person, $member]) {
            $this->assertTrue((new AdmitMemberHandler(self::members(), new FakeAuthority()))->handle(
                new AdmitMember($org, $person, $member, 'A1', 20_000, 20_000, 20_365, false, 'registrar-1', 'decl-fixture', null, "k-admit-{$member}"))->isAppended());
        }

        return $org;
    }

    /** @return list<string> */
    private static function log(string $org): array
    {
        return array_map(static fn ($r) => "{$r->membership_id}:{$r->kind}:{$r->fact_id}",
            DB::select('SELECT membership_id, kind, fact_id FROM org_membership_facts WHERE organisation_id = ? ORDER BY membership_id, seq', [$org]));
    }

    /** @return list<string> */
    private static function receipts(string $org): array
    {
        return array_map(static fn ($r) => "{$r->part_id}:{$r->status}" . ($r->reason === null ? '' : "({$r->reason})") . ' ' . ($r->membership_id ?? '-') . " {$r->fact_ids}",
            DB::select('SELECT part_id, status, reason, membership_id, fact_ids::text AS fact_ids FROM org_membership_push_receipts WHERE organisation_id = ? ORDER BY seq', [$org]));
    }

    public function test_an_ungrouped_renewal_is_appended_with_its_receipt_in_one_transaction(): void
    {
        $org = $this->organisation();

        $out = self::useCase()->apply(TenantId::fromString($org), self::renewal($org, [['P1', 'A1', 20_730]], null));

        $this->assertSame([PushOutcomeStatus::Applied, 'M1'], [$out->status, $out->memberId]);
        $this->assertContains('M1:renew:gov:part-r#1', self::log($org));
        $this->assertSame(['part-r:applied M1 ["gov:part-r#1"]'], self::receipts($org));
        $this->assertSame(0, (int) DB::selectOne('SELECT count(*) AS n FROM org_membership_push_groups WHERE organisation_id = ?', [$org])->n, 'no group, no marker');
    }

    public function test_c3_a_group_renews_every_member_and_its_receipt_names_every_pair(): void
    {
        $org = $this->organisation();

        $out = self::useCase()->apply(TenantId::fromString($org), self::renewal($org, [['P1', 'A1', 20_730], ['P2', 'A1', null]]));

        $this->assertSame(['M1:admit:A1', 'M1:renew:gov:part-r#1', 'M2:admit:A1', 'M2:renew:gov:part-r#2'], self::log($org));
        $this->assertSame(['part-r:applied - ["gov:part-r#1", "gov:part-r#2"]'], self::receipts($org));
        $this->assertEquals($out, (new PostgresPushReceiptStore(DB::connection()))->outcomeOf(TenantId::fromString($org), 'part-r')?->outcome, 'the pairs round-trip');
        $this->assertSame([['M1', 'gov:part-r#1'], ['M2', 'gov:part-r#2']], array_map(static fn (FactRef $f) => [$f->memberId, $f->factId], $out->factRefs()));
        $this->assertSame('part-r', DB::table('org_membership_push_groups')->where('organisation_id', $org)->where('resolution_id', 'res-9')->where('group_id', 'g-1')->value('part_id'));
    }

    public function test_c3_a_record_time_failure_of_the_last_member_leaves_nothing_for_anyone(): void
    {
        $org = $this->organisation();
        $t = TenantId::fromString($org);
        $fresh = self::members()->load($t, MemberId::fromString('M1'));
        $stale = self::members()->load($t, MemberId::fromString('M2'));
        $by = Provenance::decision('board');
        $d1 = $fresh->decideRenew(FactId::fromString('gov:part-z#1'), TimePoint::of(20_100), TimePoint::of(20_100), TimePoint::of(20_730), $by, Instant::of(1));
        $d2 = $stale->decideRenew(FactId::fromString('gov:part-z#2'), TimePoint::of(20_100), TimePoint::of(20_100), TimePoint::of(20_730), $by, Instant::of(1));
        self::useCase()->apply($t, self::renewal($org, [['P2', 'A1', 20_500]], null, 'part-other', 'sha256:o'));   // M2 changes: $d2 is now stale

        $result = (new PostgresGroupAppend(DB::connection(), self::members()))->appendAll($t, new GroupMarker('res-z', 'g-z', 'part-z'), [
            new GroupMemberAppend(MemberId::fromString('M1'), $d1, IdempotencyKey::fromString('pushed-part:part-z#1'), 'sha256:z'),
            new GroupMemberAppend(MemberId::fromString('M2'), $d2, IdempotencyKey::fromString('pushed-part:part-z#2'), 'sha256:z'),
        ], new PushReceipt('part-z', 'sha256:z', PushedPartKind::Renewal, PushOutcome::appliedTo([new FactRef('M1', 'gov:part-z#1'), new FactRef('M2', 'gov:part-z#2')])));

        $this->assertFalse($result->isAppended());
        $this->assertSame('failed', $result->kind);
        $this->assertNotContains('M1:renew:gov:part-z#1', self::log($org), "M1's Renew was rolled back with the group");
        $this->assertSame(0, (int) DB::selectOne("SELECT count(*) AS n FROM org_membership_push_groups WHERE organisation_id = ? AND group_id = 'g-z'", [$org])->n, 'no marker');
        $this->assertSame(0, (int) DB::selectOne("SELECT count(*) AS n FROM org_membership_push_receipts WHERE organisation_id = ? AND part_id = 'part-z'", [$org])->n, 'no receipt');
    }

    public function test_m8_a_different_part_for_an_applied_group_is_a_conflicting_duplicate_and_writes_nothing(): void
    {
        $org = $this->organisation();
        self::useCase()->apply(TenantId::fromString($org), self::renewal($org, [['P1', 'A1', 20_730], ['P2', 'A1', 20_730]]));
        $before = self::log($org);

        $out = self::useCase()->apply(TenantId::fromString($org), self::renewal($org, [['P1', 'A1', 21_000], ['P2', 'A1', 21_000]], part: 'part-r2', fingerprint: 'sha256:r2'));

        $this->assertSame(PushOutcomeStatus::ConflictingDuplicate, $out->status);
        $this->assertSame($before, self::log($org));
    }

    public function test_a_failure_inside_the_transaction_after_the_appends_leaves_nothing(): void
    {
        $org = $this->organisation();
        $t = TenantId::fromString($org);
        $m1 = self::members()->load($t, MemberId::fromString('M1'));
        $d1 = $m1->decideRenew(FactId::fromString('gov:part-y#1'), TimePoint::of(20_100), TimePoint::of(20_100), TimePoint::of(20_730), Provenance::decision('board'), Instant::of(1));

        try {
            // the receipt names a record that does not exist: its pair violates the foreign key AFTER the append
            (new PostgresGroupAppend(DB::connection(), self::members()))->appendAll($t, null, [
                new GroupMemberAppend(MemberId::fromString('M1'), $d1, IdempotencyKey::fromString('pushed-part:part-y#1'), 'sha256:y'),
            ], new PushReceipt('part-y', 'sha256:y', PushedPartKind::Renewal, PushOutcome::appliedTo([new FactRef('M1', 'gov:part-y#1'), new FactRef('M-NONE', 'gov:part-y#2')])));
            $this->fail('the receipt must be refused by the database');
        } catch (QueryException) {
        }

        $this->assertNotContains('M1:renew:gov:part-y#1', self::log($org), 'the Renew rolled back with the failed receipt');
        $this->assertSame(0, (int) DB::selectOne("SELECT count(*) AS n FROM org_membership_push_receipts WHERE organisation_id = ? AND part_id = 'part-y'", [$org])->n);
    }

    public function test_the_same_group_key_in_another_organisation_is_its_own_group(): void
    {
        $a = $this->organisation();
        $b = $this->organisation();

        self::useCase()->apply(TenantId::fromString($a), self::renewal($a, [['P1', 'A1', 20_730], ['P2', 'A1', 20_730]]));
        $out = self::useCase()->apply(TenantId::fromString($b), self::renewal($b, [['P1', 'A1', 20_730], ['P2', 'A1', 20_730]]));

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
    }

    private static function annulment(string $org, ?string $targetPart, ?string $person = null, ?string $fact = null, string $part = 'part-an'): PushedPart
    {
        return PushedPart::annulment($org, $part, 'res-10', TimePoint::of(20_120), TimePoint::of(20_120), Instant::of(1_738_800_000_000_000), 'board', 'sitting-10',
            self::competence(), $targetPart, $fact, null, "sha256:{$part}", targetPersonRef: $person);
    }

    /** D-273 on PostgreSQL: one Annul per record, the receipt naming every pair, in one transaction. */
    public function test_d273_a_grouped_renewal_is_annulled_as_a_whole(): void
    {
        $org = $this->organisation();
        self::useCase()->apply(TenantId::fromString($org), self::renewal($org, [['P1', 'A1', 20_730], ['P2', 'A1', 20_730]]));

        $out = self::useCase()->apply(TenantId::fromString($org), self::annulment($org, 'part-r'));

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
        $this->assertSame(['M1:admit:A1', 'M1:renew:gov:part-r#1', 'M1:annul:gov:part-an#1', 'M2:admit:A1', 'M2:renew:gov:part-r#2', 'M2:annul:gov:part-an#2'], self::log($org));
        $this->assertEquals($out, (new PostgresPushReceiptStore(DB::connection()))->outcomeOf(TenantId::fromString($org), 'part-an')?->outcome);
    }

    public function test_d273_when_one_renewal_was_already_annulled_alone_the_group_annulment_writes_nothing(): void
    {
        $org = $this->organisation();
        self::useCase()->apply(TenantId::fromString($org), self::renewal($org, [['P1', 'A1', 20_730], ['P2', 'A1', 20_730]]));
        self::useCase()->apply(TenantId::fromString($org), self::annulment($org, null, 'P2', 'gov:part-r#2', 'part-one'));
        $before = self::log($org);

        $out = self::useCase()->apply(TenantId::fromString($org), self::annulment($org, 'part-r'));

        $this->assertSame('target-2:refused:target_not_live', $out->reason);
        $this->assertSame($before, self::log($org), "P1's renewal stands: nothing of the group annulment remains");
    }

    /** D-275: no group-level event. A group (and its annulment) writes only the per-record C1 event every append writes. */
    public function test_d275_a_group_and_its_annulment_emit_no_group_level_event(): void
    {
        $org = $this->organisation();
        self::useCase()->apply(TenantId::fromString($org), self::renewal($org, [['P1', 'A1', 20_730], ['P2', 'A1', 20_730]]));
        self::useCase()->apply(TenantId::fromString($org), self::annulment($org, 'part-r'));

        $types = array_map(static fn ($r) => $r->event_type, DB::select('SELECT DISTINCT event_type FROM outbox_events WHERE organisation_id = ?', [$org]));

        $this->assertSame([\App\Contexts\Membership\Infrastructure\Organisational\MembershipCoverageResolvedOutbox::EVENT_TYPE], $types, 'only C1; outcomes are queried per part (D-248)');
    }

    /** D-273 under organisation isolation: an annulment names a part of ITS organisation only. */
    public function test_d273_another_organisations_annulment_never_touches_this_group(): void
    {
        $a = $this->organisation();
        $b = $this->organisation();
        self::useCase()->apply(TenantId::fromString($a), self::renewal($a, [['P1', 'A1', 20_730], ['P2', 'A1', 20_730]]));
        $before = self::log($a);

        $out = self::useCase()->apply(TenantId::fromString($b), self::annulment($b, 'part-r'));

        $this->assertSame('target-not-yet-applied', $out->reason, "B has no part-r");
        $this->assertSame($before, self::log($a), "A's group is untouched");
    }

    public function test_the_schema_keeps_multi_record_outcomes_narrow_and_the_new_rows_insert_only(): void
    {
        $org = $this->organisation();
        self::useCase()->apply(TenantId::fromString($org), self::renewal($org, [['P1', 'A1', 20_730], ['P2', 'A1', 20_730]]));

        try {
            DB::insert("INSERT INTO org_membership_push_receipts (organisation_id, part_id, content_fingerprint, kind, status, fact_ids) VALUES (?, 'part-q', 'sha256:q', 'exclusion', 'applied', '[\"a\", \"b\"]'::jsonb)", [$org]);
            $this->fail('a multi-record applied exclusion must be refused');
        } catch (QueryException $e) {
            $this->assertStringContainsString('org_membership_push_receipts_status_check', $e->getMessage());
        }
        foreach (['org_membership_push_groups', 'org_membership_push_receipt_facts'] as $table) {
            try {
                DB::statement("DELETE FROM {$table} WHERE organisation_id = ?", [$org]);
                $this->fail("{$table} must be insert-only");
            } catch (QueryException $e) {
                $this->assertStringContainsString('insert-only', $e->getMessage());
            }
        }
    }
}
