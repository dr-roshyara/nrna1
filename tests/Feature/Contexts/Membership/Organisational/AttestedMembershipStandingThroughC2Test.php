<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Membership\Organisational;

use App\Contexts\Membership\Application\Organisational\CoverageKnownAt;
use App\Contexts\Membership\Application\Organisational\Ports\MembershipSourceOfTruthPort;
use App\Contexts\Membership\Application\Organisational\Ports\WorkingOrganisationPort;
use App\Contexts\Membership\Application\Organisational\PublishedLanguage\CoverageInterval;
use App\Contexts\Membership\Application\Organisational\PublishedLanguage\CoverageKnownAtItem;
use App\Contexts\Membership\Application\Organisational\RecordAttestedMembership;
use App\Contexts\Membership\Application\Organisational\RecordAttestedMembershipHandler;
use App\Contexts\Membership\Domain\Organisational\AttestedCitation;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\PersonRef;
use App\Contexts\Membership\Domain\Organisational\RefusalReason;
use App\Contexts\Membership\Infrastructure\Organisational\LedgerClockCloser;
use App\Contexts\Membership\Infrastructure\Organisational\LedgerClockCloserBoundary;
use App\Contexts\Membership\Infrastructure\Organisational\MembershipCoverageResolvedOutbox;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberRepository;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Support\ScriptedLedgerClockReader;
use Tests\Unit\Contexts\Membership\Application\Organisational\Support\FakeAuthority;

/**
 * PBDIGIT-429 (GB-5 / MEM-12 B0; plan docs/plans/20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md
 * Rev 3 §6; D-450, D-451): characterisation evidence that the EXISTING C2 `CoverageKnownAt` states memberships
 * recorded by S-4 `RecordAttestedMembership` (D-441) correctly, on PostgreSQL with the real repository and the real
 * closer. T-1, T-2, T-3 and T-7 here; T-4 and T-5 (routing) in Tests\Feature\Contexts\Platform\MembershipThroughRoutingTest.
 *
 * B-2: this is evidence for the Membership-side contribution relevant to A-9 ONLY. It does not satisfy A-9: the
 * audience is Organisation's K-4 (CR-02:37; M-TDD-01 rev 4 :76-77), outside this story. No production code is
 * changed by it. Synthetic data only.
 *
 * Days are Membership day ordinals (days since 1970-01-01): e = 20 000 (2024-10-04), u = 20 365 (2025-10-04),
 * the register's reference date 20 005, the recording date 20 010. Instants are scripted ledger-clock readings (µs).
 */
final class AttestedMembershipStandingThroughC2Test extends MembershipPostgresTestCase
{
    private const E = 20_000;
    private const E_DATE = '2024-10-04';
    private const U = 20_365;
    private const U_DATE = '2025-10-04';

    /** @var list<int> */
    private array $readings = [];

    private function reader(): ScriptedLedgerClockReader
    {
        return new ScriptedLedgerClockReader(fn (): int => array_shift($this->readings) ?? throw new \LogicException('unexpected ledger-clock reading'));
    }

    private function organisation(): TenantId
    {
        $id = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $id, 'name' => 'b0', 'slug' => 'b0-' . $id, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);

        return TenantId::fromString($id);
    }

    private function c2(TenantId $t): CoverageKnownAt
    {
        return new CoverageKnownAt(
            new PostgresMemberRepository(DB::connection(), $this->reader()),
            new LedgerClockCloserBoundary(new LedgerClockCloser(DB::connection(), $this->reader())),
            new class () implements MembershipSourceOfTruthPort {
                public function isLedger(TenantId $organisation): bool { return true; }   // TEST ONLY: routing is T-5's subject
            },
            new class ($t) implements WorkingOrganisationPort {
                public function __construct(private TenantId $t) {}
                public function current(): ?TenantId { return $this->t; }
            },
        );
    }

    private static function citation(): AttestedCitation
    {
        return AttestedCitation::of('resolution-R1', 'part-P1', 'package-1', 'sha256:' . str_repeat('a', 64), 'snapshot-1', 'sha256:' . str_repeat('b', 64), 20_005);
    }

    /** one attested register row through S-4's handler and the real repository; the append reads the clock at $recordedAt */
    private function record(TenantId $t, ?int $until, string $key, string $factId, ?int $recordedAt)
    {
        $this->readings = $recordedAt === null ? [] : [$recordedAt];
        $outcome = (new RecordAttestedMembershipHandler(new PostgresMemberRepository(DB::connection(), $this->reader()), new FakeAuthority()))
            ->handle(new RecordAttestedMembership($t->value(), 'P1', 'M-P1', $factId, self::E, 20_010, $until, false, self::citation(), 'importer-1', 'synthetic register row', $key));
        $this->assertSame([], $this->readings, 'every scripted reading was used, and no other');

        return $outcome;
    }

    /** C2 by the holder's PersonRef at τ, after the real closer closed the boundary at $closeAt */
    private function known(TenantId $t, int $tau, int $closeAt): CoverageKnownAtItem
    {
        $this->readings = [$closeAt];
        $answer = $this->c2($t)->byPersonRefs($t, [PersonRef::fromString('P1')], Instant::of($tau));
        $this->assertTrue($answer->isComplete(), 'C2 answered completely');
        $this->assertSame($closeAt, $answer->closedThroughMicros());
        $this->assertCount(1, $answer->items());

        return $answer->items()[0];
    }

    /** @return list<array{0: string, 1: ?string}> */
    private static function dates(array $intervals): array
    {
        return array_map(static fn (CoverageInterval $i): array => [$i->from, $i->to], $intervals);
    }

    public function test_t1_an_attested_member_with_a_term_is_stated_with_its_facts_as_known_at_tau(): void
    {
        $t = $this->organisation();
        $this->assertTrue($this->record($t, self::U, 'k1', 'A1', 100)->isAppended());

        $now = $this->known($t, 2_000, 2_000);
        $this->assertNull($now->membershipId, 'keyed by personRef');
        $this->assertSame('P1', $now->personRef);
        $this->assertSame(1, $now->seq);
        $this->assertSame([[self::E_DATE, null]], self::dates($now->coverage), 'coverage: the period lifetime, open (a lapse stays inside coverage)');
        $this->assertSame([[self::E_DATE, self::U_DATE]], self::dates($now->inForce), 'in force for the attested term only');
        $this->assertSame([], $now->suspended);

        $before = $this->known($t, 50, 2_100);   // τ before the recording instant (100), within the closed boundary
        $this->assertSame([0, [], [], []], [$before->seq, $before->coverage, $before->inForce, $before->suspended], 'not yet known at τ₀');
    }

    public function test_t2_a_row_with_no_term_recorded_is_covered_but_never_in_force_d390(): void
    {
        $t = $this->organisation();
        $this->assertTrue($this->record($t, null, 'k1', 'A1', 100)->isAppended());

        $now = $this->known($t, 2_000, 2_000);
        $this->assertSame(1, $now->seq);
        $this->assertSame([[self::E_DATE, null]], self::dates($now->coverage));
        $this->assertSame([], $now->inForce, 'no term recorded is lapsed, never open-ended (Admit.php:10-11; D-390, D-346): outside a D-161 audience');
        $this->assertSame([], $now->suspended);
    }

    public function test_t3_already_recorded_and_held_rows_change_nothing_c2_states_d388_d440(): void
    {
        $t = $this->organisation();
        $this->assertTrue($this->record($t, self::U, 'k1', 'A1', 100)->isAppended());
        $first = $this->known($t, 2_000, 2_000);

        $same = $this->record($t, self::U, 'k2', 'A2', null);           // identical facts, another row key: no clock reading, no append
        $different = $this->record($t, 20_400, 'k3', 'A3', null);       // the same holder with a different term
        $this->assertSame(RefusalReason::MembershipAlreadyRecorded, $same->domainRefusal());
        $this->assertSame(RefusalReason::MembershipHeldDifferentFacts, $different->domainRefusal());

        $later = $this->known($t, 3_000, 3_000);
        $this->assertEquals($first, $later, 'C2 states exactly what it stated before the two rows: same seq, same intervals');
    }

    public function test_t7_c2_over_attested_memberships_writes_no_fact_and_no_c1_event(): void
    {
        $t = $this->organisation();
        $this->assertTrue($this->record($t, self::U, 'k1', 'A1', 100)->isAppended());
        $counts = static fn (): array => [
            DB::table('org_membership_facts')->where('organisation_id', $t->value())->count(),
            DB::table('outbox_events')->where('organisation_id', $t->value())->where('event_type', MembershipCoverageResolvedOutbox::EVENT_TYPE)->count(),
        ];
        $before = $counts();
        $this->assertSame([1, 1], $before, 'the attested Admit and its one C1 event');

        $this->known($t, 2_000, 2_000);
        $this->known($t, 50, 2_100);
        $this->readings = [2_200];
        $this->c2($t)->byPersonRefs($t, [PersonRef::fromString('P-none')], Instant::of(2_200));

        $this->assertSame($before, $counts(), 'C2 is read-only: only the boundary moves');
    }
}
