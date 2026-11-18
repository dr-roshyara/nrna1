<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Membership\Organisational;

use App\Contexts\Membership\Application\Organisational\AdmitMember;
use App\Contexts\Membership\Application\Organisational\AdmitMemberHandler;
use App\Contexts\Membership\Application\Organisational\Push\ApplyPushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedCompetence;
use App\Contexts\Membership\Application\Organisational\Push\PushedGroup;
use App\Contexts\Membership\Application\Organisational\Push\PushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedRenewalItem;
use App\Contexts\Membership\Application\Organisational\Push\PushOutcomeStatus;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresGroupAppend;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresHeldPartStore;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresLedgerClockReader;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberOfFact;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberRepository;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresPushReceiptStore;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Group;
use Tests\Unit\Contexts\Membership\Application\Organisational\Support\FakeAuthority;

/**
 * PBDIGIT-354 S2-6c-1 (D-177 C-3): the group size bound is MEASURED. A group of exactly ApplyPushedPart::MAX_GROUP_SIZE
 * members is applied in one transaction; its duration (the time the organisation's ledger-clock row is held, i.e. how
 * long other membership writes wait) is printed for the evidence and must stay below the budget. One item more is
 * refused as `group-too-large` and writes nothing.
 */
#[Group('membership-measure')]
final class PostgresGroupSizeBoundTest extends MembershipPostgresTestCase
{
    /** the longest the organisation's membership writes may wait for one group (seconds) */
    private const BUDGET_SECONDS = 2.0;

    private static function members(): PostgresMemberRepository
    {
        return new PostgresMemberRepository(DB::connection(), new PostgresLedgerClockReader());
    }

    public function test_c3_a_group_at_the_bound_applies_within_the_budget_and_one_more_is_refused(): void
    {
        $max = ApplyPushedPart::MAX_GROUP_SIZE;
        $org = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $org, 'name' => 's26c-size', 'slug' => 's26c-size-' . $org, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        $admit = new AdmitMemberHandler(self::members(), new FakeAuthority());
        for ($i = 1; $i <= $max + 1; $i++) {
            $this->assertTrue($admit->handle(new AdmitMember($org, "P{$i}", "M{$i}", 'A1', 20_000, 20_000, 20_365, false, 'registrar-1', 'decl', null, "k-{$i}"))->isAppended());
        }
        $useCase = new ApplyPushedPart(self::members(), new PostgresPushReceiptStore(DB::connection()), new PostgresMemberOfFact(DB::connection()),
            new PostgresHeldPartStore(DB::connection()), new PostgresGroupAppend(DB::connection(), self::members()));
        $part = static function (int $n, string $id) use ($org): PushedPart {
            $items = [];
            for ($i = 1; $i <= $n; $i++) {
                $items[] = new PushedRenewalItem("P{$i}", 'A1', TimePoint::of(20_730));
            }

            return PushedPart::renewal($org, $id, 'res-size', TimePoint::of(20_100), TimePoint::of(20_100), Instant::of(1_737_100_000_000_000), 'board', 'sitting',
                new PushedCompetence('authorised', CompetenceKind::WorkedOut, 's', 'v', TimePoint::of(20_100), Instant::of(1), 'sha256:c'), "sha256:{$id}",
                $items, new PushedGroup("g-{$id}", $n));
        };

        $this->assertSame(200, $max, 'D-287: the release-1 cap is 200; this test runs against the real constant, never an injected bound');
        $this->assertSame('group-too-large', $useCase->apply(TenantId::fromString($org), $part($max + 1, 'over'))->reason);
        // D-287 / D-177 C-3: the refused group is all or none, so NONE of its 201 members is renewed and no group marker
        // exists. Its only trace is the one final `inapplicable` outcome the push contract records for every part (D-248).
        $this->assertSame(0, DB::table('org_membership_facts')->where('organisation_id', $org)->where('kind', 'renew')->count(), 'no renewal fact for anyone');
        $this->assertSame(0, DB::table('org_membership_push_groups')->where('organisation_id', $org)->count(), 'no group marker');
        $receipts = DB::table('org_membership_push_receipts')->where('organisation_id', $org)->get(['part_id', 'status', 'reason', 'fact_ids']);
        $this->assertCount(1, $receipts, 'exactly one outcome: the refusal itself');
        $this->assertSame(['over', 'inapplicable', 'group-too-large', '[]'], [$receipts[0]->part_id, $receipts[0]->status, $receipts[0]->reason, $receipts[0]->fact_ids]);
        $started = microtime(true);
        $out = $useCase->apply(TenantId::fromString($org), $part($max, 'at'));
        $seconds = microtime(true) - $started;
        fwrite(STDERR, sprintf("\n[S2-6c size bound] %d items applied in one transaction in %.3f s (budget %.1f s)\n", $max, $seconds, self::BUDGET_SECONDS));

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
        $this->assertCount($max, $out->factRefs());
        $this->assertLessThan(self::BUDGET_SECONDS, $seconds);
    }
}
