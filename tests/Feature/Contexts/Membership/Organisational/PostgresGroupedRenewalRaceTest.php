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
 * PBDIGIT-354 S2-6c-1 (D-177 C-3, H-2, M-8): grouped renewals under real concurrency. Forked processes, each with its
 * own PostgreSQL connection and the real ledger clock, released together (as PostgresHeldExclusionRaceTest).
 * - the same group delivered twice at once → one set of facts; both deliveries answer the same outcome;
 * - two different parts for one group at once → exactly one applies; the other is a conflicting duplicate;
 * - a single renewal of one member racing the group → both stand, the group never half-applied.
 */
#[Group('membership-race')]
final class PostgresGroupedRenewalRaceTest extends MembershipPostgresTestCase
{
    private const ROUNDS = 4;

    protected function setUp(): void
    {
        parent::setUp();
        if (!function_exists('pcntl_fork')) {
            $this->markTestSkipped('pcntl is not available');
        }
    }

    private static function members(): PostgresMemberRepository
    {
        return new PostgresMemberRepository(DB::connection(), new PostgresLedgerClockReader());
    }

    private static function useCase(): ApplyPushedPart
    {
        return new ApplyPushedPart(self::members(), new PostgresPushReceiptStore(DB::connection()), new PostgresMemberOfFact(DB::connection()),
            new PostgresHeldPartStore(DB::connection()), new PostgresGroupAppend(DB::connection(), self::members()));
    }

    /** @param list<string> $persons */
    private static function renewal(string $org, array $persons, ?string $group, string $part, int $until = 20_730): PushedPart
    {
        return PushedPart::renewal($org, $part, 'res-9', TimePoint::of(20_100), TimePoint::of(20_100), Instant::of(1_737_100_000_000_000), 'board', 'sitting-9',
            new PushedCompetence('authorised', CompetenceKind::WorkedOut, 's', 'v', TimePoint::of(20_100), Instant::of(1), 'sha256:c'), "sha256:{$part}",
            array_map(static fn (string $p) => new PushedRenewalItem($p, 'A1', TimePoint::of($until)), $persons),
            $group === null ? null : new PushedGroup($group, count($persons)));
    }

    private function organisation(): string
    {
        $org = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $org, 'name' => 's26c-race', 'slug' => 's26c-race-' . $org, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        foreach ([['P1', 'M1'], ['P2', 'M2'], ['P3', 'M3']] as [$person, $member]) {
            $this->assertTrue((new AdmitMemberHandler(self::members(), new FakeAuthority()))->handle(
                new AdmitMember($org, $person, $member, 'A1', 20_000, 20_000, 20_365, false, 'registrar-1', 'decl', null, "k-{$member}"))->isAppended());
        }

        return $org;
    }

    /** @return array{0: string, 1: ?string, 2: ?string} status, reason, member */
    private static function apply(string $org, PushedPart $part): array
    {
        $o = self::useCase()->apply(TenantId::fromString($org), $part);

        return [$o->status->value, $o->reason, $o->memberId];
    }

    /** @return list<string> renew facts */
    private static function renews(string $org): array
    {
        return array_map(static fn ($r) => "{$r->membership_id}:{$r->fact_id}",
            DB::select("SELECT membership_id, fact_id FROM org_membership_facts WHERE organisation_id = ? AND kind = 'renew' ORDER BY membership_id, fact_id", [$org]));
    }

    /**
     * @param list<\Closure(): array> $work
     * @return list<array>
     */
    private function race(array $work): array
    {
        $dir = sys_get_temp_dir() . '/s26c-race-' . Str::random(8);
        mkdir($dir);
        $barrier = "$dir/go";
        DB::disconnect();
        $pids = [];
        foreach ($work as $c => $job) {
            $pid = pcntl_fork();
            if ($pid === 0) {
                DB::purge();
                $deadline = microtime(true) + 5;
                while (!file_exists($barrier) && microtime(true) < $deadline) {
                    usleep(200);
                }
                try {
                    $result = $job();
                } catch (\Throwable $e) {
                    $result = ['error', $e::class . ': ' . $e->getMessage()];
                }
                file_put_contents("$dir/$c.json", json_encode($result));
                DB::disconnect();
                posix_kill(posix_getpid(), SIGKILL);   // no PHPUnit shutdown in the child
            }
            $pids[] = $pid;
        }
        usleep(50_000);
        touch($barrier);
        foreach ($pids as $pid) {
            pcntl_waitpid($pid, $status);
        }
        DB::reconnect();
        $results = [];
        foreach (array_keys($work) as $c) {
            $results[] = json_decode((string) @file_get_contents("$dir/$c.json"), true) ?? ['error', 'no result'];
        }
        array_map('unlink', glob("$dir/*") ?: []);
        rmdir($dir);

        return $results;
    }

    public function test_m8_the_same_group_delivered_twice_at_once_applies_once_and_both_answer_applied(): void
    {
        for ($round = 1; $round <= self::ROUNDS; $round++) {
            $org = $this->organisation();
            $part = fn () => self::apply($org, self::renewal($org, ['P1', 'P2', 'P3'], 'g-1', 'part-r'));

            $results = $this->race([$part, $part]);

            $context = "round $round " . json_encode($results);
            $this->assertSame(['M1:gov:part-r#1', 'M2:gov:part-r#2', 'M3:gov:part-r#3'], self::renews($org), "$context: one set of facts");
            $this->assertSame([['applied', null, null], ['applied', null, null]], $results, "$context: the loser answers the recorded outcome");
            $this->assertSame(1, (int) DB::selectOne("SELECT count(*) AS n FROM org_membership_push_receipts WHERE organisation_id = ? AND part_id = 'part-r' AND status = 'applied'", [$org])->n, $context);
        }
    }

    public function test_m8_two_different_parts_for_one_group_at_once_apply_exactly_one(): void
    {
        for ($round = 1; $round <= self::ROUNDS; $round++) {
            $org = $this->organisation();

            $results = $this->race([
                fn () => self::apply($org, self::renewal($org, ['P1', 'P2'], 'g-1', 'part-a')),
                fn () => self::apply($org, self::renewal($org, ['P1', 'P2'], 'g-1', 'part-b', 21_000)),
            ]);

            $context = "round $round " . json_encode($results);
            $statuses = array_map(static fn (array $r) => $r[0], $results);
            sort($statuses);
            $this->assertSame(['applied', 'conflicting-duplicate'], $statuses, $context);
            $winner = $results[0][0] === 'applied' ? 'part-a' : 'part-b';
            $this->assertSame(["M1:gov:{$winner}#1", "M2:gov:{$winner}#2"], self::renews($org), "$context: only the winner's facts, complete");
        }
    }

    private static function annulment(string $org, ?string $targetPart, string $part, ?string $person = null, ?string $fact = null): PushedPart
    {
        return PushedPart::annulment($org, $part, 'res-10', TimePoint::of(20_120), TimePoint::of(20_120), Instant::of(1_738_800_000_000_000), 'board', 'sitting-10',
            new PushedCompetence('authorised', CompetenceKind::WorkedOut, 's', 'v', TimePoint::of(20_120), Instant::of(1), 'sha256:c'), $targetPart, $fact, null,
            "sha256:{$part}", targetPersonRef: $person);
    }

    /** @return list<string> live annul facts */
    private static function annuls(string $org): array
    {
        return array_map(static fn ($r) => "{$r->membership_id}:{$r->fact_id}",
            DB::select("SELECT membership_id, fact_id FROM org_membership_facts WHERE organisation_id = ? AND kind = 'annul' ORDER BY membership_id, fact_id", [$org]));
    }

    /**
     * D-273 vs D-262: the group's annulment and an individual annulment of ONE of its renewals, released together.
     * Exactly one of two committed states: the individual one won (it alone annulled M2's renewal; the group annulment is
     * refused and wrote nothing) or the group one won (every renewal annulled; the individual one is refused).
     */
    public function test_d273_a_group_annulment_racing_an_individual_annulment_is_all_or_nothing(): void
    {
        $winners = [];
        for ($round = 1; $round <= self::ROUNDS; $round++) {
            $org = $this->organisation();
            self::apply($org, self::renewal($org, ['P1', 'P2', 'P3'], 'g-1', 'part-r'));

            [$group, $single] = $this->race([
                fn () => self::apply($org, self::annulment($org, 'part-r', 'part-ag')),
                fn () => self::apply($org, self::annulment($org, null, 'part-ai', 'P2', 'gov:part-r#2')),
            ]);

            $context = "round $round " . json_encode([$group, $single, self::annuls($org)]);
            if ($group[0] === 'applied') {
                $this->assertSame(['M1:gov:part-ag#1', 'M2:gov:part-ag#2', 'M3:gov:part-ag#3'], self::annuls($org), "$context: the whole group");
                $this->assertSame('inapplicable', $single[0], $context);
                $winners[] = 'group';
            } else {
                $this->assertSame(['applied', null, 'M2'], $single, $context);
                $this->assertSame(['inapplicable', 'target-2:refused:target_not_live'], [$group[0], $group[1]], $context);
                $this->assertSame(['M2:gov:part-ai'], self::annuls($org), "$context: nothing of the group annulment");
                $winners[] = 'single';
            }
        }

        $this->assertCount(self::ROUNDS, $winners);
    }

    public function test_d273_two_group_annulments_at_once_annul_once(): void
    {
        for ($round = 1; $round <= self::ROUNDS; $round++) {
            $org = $this->organisation();
            self::apply($org, self::renewal($org, ['P1', 'P2'], 'g-1', 'part-r'));

            $results = $this->race([
                fn () => self::apply($org, self::annulment($org, 'part-r', 'part-a1')),
                fn () => self::apply($org, self::annulment($org, 'part-r', 'part-a2')),
            ]);

            $context = "round $round " . json_encode([$results, self::annuls($org)]);
            $statuses = array_map(static fn (array $r) => $r[0], $results);
            sort($statuses);
            $this->assertSame(['applied', 'inapplicable'], $statuses, $context);
            $this->assertCount(2, self::annuls($org), "$context: one annulment per renewal, from one part");
        }
    }

    public function test_h2_a_single_renewal_racing_the_group_never_leaves_the_group_half_applied(): void
    {
        for ($round = 1; $round <= self::ROUNDS; $round++) {
            $org = $this->organisation();

            $results = $this->race([
                fn () => self::apply($org, self::renewal($org, ['P1', 'P2', 'P3'], 'g-1', 'part-g')),
                fn () => self::apply($org, self::renewal($org, ['P2'], null, 'part-s', 20_500)),
            ]);

            $context = "round $round " . json_encode($results);
            $this->assertSame([['applied', null, null], ['applied', null, 'M2']], $results, $context);
            $this->assertSame(['M1:gov:part-g#1', 'M2:gov:part-g#2', 'M2:gov:part-s#1', 'M3:gov:part-g#3'], self::renews($org), "$context: the whole group and the single one");
        }
    }
}
