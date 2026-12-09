<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Audience\Published;

use App\Contexts\Organisation\Application\Published\MemberOfScope;
use App\Contexts\Organisation\Application\Published\MembersOfScopeAnswer;
use App\Contexts\Organisation\Application\Published\MembersOfScopeRefusal;
use App\Contexts\Organisation\Application\Published\ScopeInterval;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-445 K-4a.2 — the S4 SUCCESSION CONTRACT (plan Rev 2.2 §5 "The S4 succession contract", D-354; precedent
 * D-280, `InterimRootUnitsAsAt`). K-4a's interim root audience extends this abstract test case, and S4-f's
 * `MembersOfScopeAsAt` (which replaces or extends it) MUST extend it too. It states only what S4 must preserve for the
 * root scope; it says nothing about units below the root, which K-4a refuses and S4 will answer.
 *
 * The rules (M-TDD-01 rev 4 :49, :147, :149, :205; plan §5 Q-C, Q-8; blueprint :185):
 * - a person is a member of the scope at τ iff Membership's COVERAGE contains d, the organisation-local date of τ;
 *   coverage is half-open [from, to), `to = null` open-ended — so lapsed and suspended members are members, ended ones
 *   are not, and the end day itself is outside;
 * - a reference without a membership is not a member;
 * - each member's intervals are returned raw, exactly as Membership states them;
 * - the answer carries d and the knowledge boundary closedThrough;
 * - a refusal is a refusal: never an empty list.
 */
abstract class MembersOfScopeAsAtContract extends TestCase
{
    protected const TAU = 1_764_590_400_000_000;   // 2025-12-01T12:00:00Z, epoch microseconds
    protected const D = '2025-12-01';
    protected const CLOSED_THROUGH = 1_764_590_400_000_500;

    /**
     * Arrange the scope's root so that its local date at self::TAU is self::D, Membership's knowledge boundary for the
     * answer is exactly self::CLOSED_THROUGH, and Membership states, at that τ, exactly $people: person reference
     * (32 lower-case hex) => null (no membership) or the three lists of [from, ?to].
     * Return the query for the root at self::TAU.
     *
     * @param array<string, array{coverage: list<array{string, ?string}>, inForce: list<array{string, ?string}>, suspended: list<array{string, ?string}>}|null> $people
     * @return \Closure(): MembersOfScopeAnswer
     */
    abstract protected function rootAnswering(array $people): \Closure;

    /**
     * Arrange the root so that the query is refused for $reason, one of `contractRefusals()`. Return the query for the
     * root at a τ of the implementer's choosing for which that refusal arises (calendar-before-calendar needs a τ
     * before the organisation's calendar). For BoundaryNotClosed, arrange a knowledge boundary that EXISTS and lies
     * below τ: the refusal must carry it.
     *
     * @return \Closure(): MembersOfScopeAnswer
     */
    abstract protected function rootRefusing(MembersOfScopeRefusal $reason): \Closure;

    private static function ref(string $c): string
    {
        return str_repeat($c, 32);
    }

    /** @param list<MemberOfScope> $members @return list<string> */
    private static function refs(array $members): array
    {
        return array_map(static fn (MemberOfScope $m): string => $m->personRef, $members);
    }

    /** @param list<ScopeInterval> $intervals @return list<array{string, ?string}> */
    private static function raw(array $intervals): array
    {
        return array_map(static fn (ScopeInterval $i): array => [$i->from, $i->to], $intervals);
    }

    private static function covered(array $coverage, array $inForce = [], array $suspended = []): array
    {
        return ['coverage' => $coverage, 'inForce' => $inForce, 'suspended' => $suspended];
    }

    public function test_contract_a_member_is_a_person_whose_coverage_contains_the_local_date(): void
    {
        $answer = ($this->rootAnswering([
            self::ref('a') => self::covered([['2020-01-15', null]], [['2020-01-15', '2027-01-14']]),            // in force
            self::ref('b') => self::covered([['2019-01-01', null]], [['2019-01-01', '2025-06-30']]),            // lapsed: in coverage
            self::ref('c') => self::covered([['2021-06-01', null]], [['2021-06-01', null]], [['2025-11-20', '2025-12-10']]),   // suspended
            self::ref('d') => self::covered([['2021-06-01', '2025-12-01']]),                                    // ended ON d: out
            self::ref('e') => self::covered([['2021-06-01', '2025-11-01']]),                                    // ended before d
            self::ref('f') => self::covered([['2025-12-02', null]]),                                            // starts after d
            self::ref('0') => self::covered([['2025-12-01', '2025-12-02']]),                                    // exactly d
            self::ref('1') => null,                                                                             // no membership
        ]))();

        $this->assertTrue($answer->isComplete());
        $members = self::refs($answer->members());
        sort($members);   // the contract fixes WHO is a member, not the order (K-4a orders by R; S4 may order otherwise)
        $this->assertSame([self::ref('0'), self::ref('a'), self::ref('b'), self::ref('c')], $members,
            'coverage contains d: in force, lapsed and suspended included; ended (also on d), future and no membership excluded');
    }

    public function test_contract_a_members_intervals_are_returned_raw(): void
    {
        $answer = ($this->rootAnswering([
            self::ref('c') => self::covered([['2021-06-01', null]], [['2021-06-01', '2026-05-31']], [['2025-11-20', '2025-12-10']]),
        ]))();

        [$member] = $answer->members();
        $this->assertSame([['2021-06-01', null]], self::raw($member->coverage));
        $this->assertSame([['2021-06-01', '2026-05-31']], self::raw($member->inForce));
        $this->assertSame([['2025-11-20', '2025-12-10']], self::raw($member->suspended));
    }

    public function test_contract_the_answer_carries_the_local_date_and_the_knowledge_boundary(): void
    {
        $answer = ($this->rootAnswering([self::ref('a') => self::covered([['2020-01-15', null]])]))();

        $this->assertSame(self::D, $answer->localDate());
        $this->assertSame(self::CLOSED_THROUGH, $answer->closedThroughMicros());
        $this->assertNull($answer->refusal());
    }

    public function test_contract_a_scope_without_members_is_a_complete_empty_answer(): void
    {
        $answer = ($this->rootAnswering([]))();

        $this->assertTrue($answer->isComplete());
        $this->assertSame([], $answer->members());
        $this->assertSame(self::D, $answer->localDate());
    }

    /**
     * The refusals S4 must preserve: Membership's (the knowledge boundary, the source of truth, the organisation) and the
     * calendar's. NOT part of the contract (K-4a.2b, review K42R-1): UnitNotSupported (K-4a's interim root limit) and
     * PersonStoreUnavailable (it exists because K-4a takes its keys from Organisation's person records, Q-1 (a); S4 may
     * derive keys otherwise). K-4a's own test covers both.
     *
     * @return iterable<string, array{MembersOfScopeRefusal}>
     */
    public static function contractRefusals(): iterable
    {
        foreach (MembersOfScopeRefusal::cases() as $r) {
            if (!in_array($r, [MembersOfScopeRefusal::UnitNotSupported, MembersOfScopeRefusal::PersonStoreUnavailable], true)) {
                yield $r->value => [$r];
            }
        }
    }

    public function test_contract_a_boundary_refusal_carries_the_boundary_reached(): void
    {
        $answer = ($this->rootRefusing(MembersOfScopeRefusal::BoundaryNotClosed))();

        $this->assertSame(MembersOfScopeRefusal::BoundaryNotClosed, $answer->refusal());
        $this->assertIsInt($answer->closedThroughMicros(), 'the boundary reached travels with the refusal (plan §5 step 6)');
        $this->assertLessThan(self::TAU, $answer->closedThroughMicros());
    }

    public function test_contract_coverage_in_several_spans_counts_only_where_a_span_contains_d(): void
    {
        $answer = ($this->rootAnswering([
            self::ref('a') => self::covered([['2020-01-01', '2025-11-01'], ['2025-11-20', null]]),   // d in the second span
            self::ref('b') => self::covered([['2020-01-01', '2025-11-01'], ['2025-12-05', null]]),   // d in the gap
        ]))();

        $this->assertSame([self::ref('a')], self::refs($answer->members()), 'a gap in coverage is not membership');
    }

    #[DataProvider('contractRefusals')]
    public function test_contract_a_refusal_is_never_an_empty_list(MembersOfScopeRefusal $reason): void
    {
        $answer = ($this->rootRefusing($reason))();

        $this->assertFalse($answer->isComplete());
        $this->assertSame($reason, $answer->refusal());
        $this->expectException(\LogicException::class);
        $answer->members();
    }
}
