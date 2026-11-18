<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Membership\Application\Organisational\Push;

use App\Contexts\Membership\Application\Organisational\AdmitMember;
use App\Contexts\Membership\Application\Organisational\AdmitMemberHandler;
use App\Contexts\Membership\Application\Organisational\Ports\AppendOutcome;
use App\Contexts\Membership\Application\Organisational\Ports\AppendResult;
use App\Contexts\Membership\Application\Organisational\Ports\MemberRepositoryPort;
use App\Contexts\Membership\Application\Organisational\Push\ApplyPushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedCompetence;
use App\Contexts\Membership\Application\Organisational\Push\PushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedPartForAnotherOrganisation;
use App\Contexts\Membership\Application\Organisational\Push\PushedPartKind;
use App\Contexts\Membership\Application\Organisational\Push\PushedPartNotYetSupported;
use App\Contexts\Membership\Application\Organisational\Push\FactRef;
use App\Contexts\Membership\Application\Organisational\Push\PushedGroup;
use App\Contexts\Membership\Application\Organisational\Push\PushedRemedy;
use App\Contexts\Membership\Application\Organisational\Push\PushedRenewalItem;
use App\Contexts\Membership\Application\Organisational\Push\PushOutcome;
use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Membership\Application\Organisational\Push\PushOutcomeStatus;
use App\Contexts\Membership\Application\Organisational\Push\TransientPushFailure;
use App\Contexts\Membership\Domain\Organisational\AuthorityOutcome;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\Decision;
use App\Contexts\Membership\Domain\Organisational\End;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Membership\Application\Organisational\IdempotencyKey;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Doubles\InMemoryMemberRepository;
use Tests\Unit\Contexts\Membership\Application\Organisational\Support\FakeAuthority;

/**
 * PBDIGIT-354 S2-6a (D-246 … D-249, D-257 … D-259): applying a Governance part to the ledger.
 * - Governance decided and evaluated competence; Membership records that evaluation as EVIDENCE (an authority port
 *   answering from the part) and applies the part under its own invariants. No second authority model.
 * - Identity = partId: a redelivery returns the recorded outcome; the same partId with other content is a conflicting
 *   duplicate, recorded beside the first outcome and never applied.
 * - Business refusals are recorded outcomes; technical failures throw (the relay retries) and record nothing.
 * - D-247: `target-not-yet-applied` is the one non-final outcome (Governance re-sends; a redelivery decides again).
 * - S2-6a interim: future parts (S2-6b) and renewals (S2-6c) are not decided yet: they throw, record nothing.
 * Day ordinals: P1 admitted at 1 (period A1, term [1, 100)), by a registrar (decision provenance).
 */
final class ApplyPushedPartTest extends TestCase
{
    private const ORG = 'O1';
    private InMemoryMemberRepository $repo;
    private InMemoryPushReceiptStore $receipts;
    private InMemoryMemberOfFact $facts;
    private InMemoryHeldPartStore $held;
    private InMemoryGroupAppend $group;

    protected function setUp(): void
    {
        $clock = 100;
        $this->repo = new InMemoryMemberRepository(static function () use (&$clock): int {
            return $clock++;
        });
        $this->receipts = new InMemoryPushReceiptStore();
        $this->facts = new InMemoryMemberOfFact();
        $this->held = new InMemoryHeldPartStore();
        $this->group = new InMemoryGroupAppend($this->repo, $this->receipts);
        $this->assertTrue((new AdmitMemberHandler($this->repo, new FakeAuthority()))->handle(
            new AdmitMember(self::ORG, 'P1', 'M-P1', 'A1', 1, 1, 100, false, 'registrar-1', 'decl-fixture', null, 'k-admit'))->isAppended());
        $this->facts->map('A1', 'M-P1');
    }

    private function useCase(?MemberRepositoryPort $repo = null, int $maxGroupSize = ApplyPushedPart::MAX_GROUP_SIZE): ApplyPushedPart
    {
        return new ApplyPushedPart($repo ?? $this->repo, $this->receipts, $this->facts, $this->held, $this->group, $maxGroupSize);
    }

    private static function competence(string $outcome = 'authorised', ?CompetenceKind $kind = CompetenceKind::WorkedOut): PushedCompetence
    {
        return new PushedCompetence($outcome, $kind, 'statute §12(3)', '2026-03', TimePoint::of(50), Instant::of(49), 'sha256:9f2c');
    }

    private static function exclusion(string $part = 'part-x', int $decision = 50, int $effective = 50, string $fingerprint = 'sha256:aa', string $person = 'P1', ?PushedCompetence $competence = null, string $org = self::ORG): PushedPart
    {
        return PushedPart::exclusion($org, $part, 'res-1', TimePoint::of($decision), TimePoint::of($effective), Instant::of(60), 'board', 'sitting-1',
            $competence ?? self::competence(), $person, 'A1', $fingerprint);
    }

    private static function annulByPart(string $target, string $part = 'part-an', string $fingerprint = 'sha256:bb', ?PushedRemedy $remedy = null): PushedPart
    {
        return PushedPart::annulment(self::ORG, $part, 'res-2', TimePoint::of(70), TimePoint::of(70), Instant::of(80), 'board', 'sitting-2',
            self::competence(), $target, null, $remedy, $fingerprint);
    }

    private static function annulByFact(string $fact, string $part = 'part-af', ?PushedRemedy $remedy = null): PushedPart
    {
        return PushedPart::annulment(self::ORG, $part, 'res-3', TimePoint::of(70), TimePoint::of(70), Instant::of(80), 'board', 'sitting-2',
            self::competence(), null, $fact, $remedy, 'sha256:cc');
    }

    private function member(): \App\Contexts\Membership\Domain\Organisational\Member
    {
        return $this->repo->load(TenantId::fromString(self::ORG), MemberId::fromString('M-P1'));
    }

    /** @return list<string> */
    private function factIds(): array
    {
        return array_map(static fn ($r) => $r->fact()->id()->value(), $this->member()->log());
    }

    private function fact(string $id): object
    {
        foreach ($this->member()->log() as $recorded) {
            if ($recorded->fact()->id()->value() === $id) {
                return $recorded->fact();
            }
        }
        $this->fail("no fact {$id}");
    }

    public function test_an_exclusion_is_applied_as_an_end_with_the_part_as_authority_evidence(): void
    {
        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion());

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
        $this->assertSame(['gov:part-x'], $out->factIds);
        $this->assertSame('M-P1', $out->memberId);
        $this->assertFalse($this->member()->resolve()->isMember(TimePoint::of(50)));
        $this->assertTrue($this->member()->resolve()->isMember(TimePoint::of(49)));
        $end = $this->fact('gov:part-x');
        $this->assertInstanceOf(End::class, $end);
        $this->assertSame('exclusion', $end->kind()->value());
        $evidence = $end->provenance()->authorityEvidence();
        $this->assertSame('board', $end->provenance()->actorOrSource());
        $this->assertSame('organ:board', $evidence->capacity());
        $this->assertSame('statute §12(3)', $evidence->ruleRef());
        $this->assertTrue($evidence->competenceVerified());
        $this->assertSame(AuthorityOutcome::Authorised, $evidence->basis()->outcome());
        $this->assertSame(CompetenceKind::WorkedOut, $evidence->basis()->competenceKind());
        $this->assertSame('part-x', $evidence->basis()->decisionRef());
        $this->assertSame(['sha256:9f2c', 'sitting-1'], $evidence->basis()->evidence());
        $this->assertCount(1, $this->receipts->rows);
    }

    public function test_an_asserted_competence_is_recorded_as_not_verified(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(competence: self::competence(kind: CompetenceKind::Asserted)));

        $this->assertFalse($this->fact('gov:part-x')->provenance()->authorityEvidence()->competenceVerified());
    }

    public function test_a_redelivery_returns_the_recorded_outcome_and_appends_nothing(): void
    {
        $first = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion());
        $calls = $this->repo->appendCalls;

        $again = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion());

        $this->assertEquals($first, $again);
        $this->assertSame($calls, $this->repo->appendCalls, 'nothing decided again');
        $this->assertSame(['A1', 'gov:part-x'], $this->factIds());
        $this->assertCount(1, $this->receipts->rows);
    }

    public function test_a_final_refusal_stands_on_redelivery_even_after_the_ledger_changed(): void
    {
        $first = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(person: 'P2'));
        $this->assertSame('subject-not-member', $first->reason);
        $this->assertTrue((new AdmitMemberHandler($this->repo, new FakeAuthority()))->handle(
            new AdmitMember(self::ORG, 'P2', 'M-P2', 'A1', 1, 1, 100, false, 'registrar-1', 'decl-fixture', null, 'k-admit-2'))->isAppended());

        $again = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(person: 'P2'));

        $this->assertEquals($first, $again, 'the recorded outcome is the answer; the part is not decided again');
        $this->assertTrue($this->repo->load(TenantId::fromString(self::ORG), MemberId::fromString('M-P2'))->resolve()->isMember(TimePoint::of(60)));
    }

    public function test_the_same_part_with_other_content_is_a_conflicting_duplicate_never_applied(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion());

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(effective: 45, decision: 50, fingerprint: 'sha256:other'));

        $this->assertSame(PushOutcomeStatus::ConflictingDuplicate, $out->status);
        $this->assertSame(['A1', 'gov:part-x'], $this->factIds());
        $this->assertSame([PushOutcomeStatus::Applied, PushOutcomeStatus::ConflictingDuplicate], array_map(static fn ($r) => $r->outcome->status, $this->receipts->rows));
        $this->assertSame(PushOutcomeStatus::Applied, $this->receipts->outcomeOf(TenantId::fromString(self::ORG), 'part-x')?->outcome->status, 'the first outcome stands');
    }

    public function test_a_conflict_found_through_the_command_key_after_a_lost_receipt_is_also_a_conflicting_duplicate(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion());
        $this->receipts->rows = [];   // a crash between the append and the receipt

        $this->assertSame(PushOutcomeStatus::Applied, $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion())->status, 'same content: applied, from the key');
        $this->receipts->rows = [];
        $this->assertSame(PushOutcomeStatus::ConflictingDuplicate, $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(fingerprint: 'sha256:other'))->status);
        $this->assertSame(['A1', 'gov:part-x'], $this->factIds());
    }

    public function test_an_exclusion_of_a_person_who_is_not_a_member_is_inapplicable(): void
    {
        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(person: 'P9'));

        $this->assertSame(PushOutcomeStatus::Inapplicable, $out->status);
        $this->assertSame('subject-not-member', $out->reason);
        $this->assertSame(['A1'], $this->factIds());
    }

    public function test_a_kernel_refusal_is_inapplicable_with_its_reason_named(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion());

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(part: 'part-y', decision: 60, effective: 60, fingerprint: 'sha256:y'));

        $this->assertSame(PushOutcomeStatus::Inapplicable, $out->status);
        $this->assertStringStartsWith('refused:', (string) $out->reason);
        $this->assertSame(['A1', 'gov:part-x'], $this->factIds());
    }

    public function test_a_part_without_an_established_authorisation_is_inapplicable_and_never_decided(): void
    {
        foreach ([['not-authorised', null], ['authorised', CompetenceKind::GapDeclared], ['authorised', CompetenceKind::OwnAct], ['authorised', null]] as $i => [$outcome, $kind]) {
            $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(part: "p{$i}", competence: self::competence($outcome, $kind)));
            $this->assertSame('authority-not-established', $out->reason, "case {$i}");
        }
        $this->assertSame(['A1'], $this->factIds());
    }

    public function test_a_part_of_another_organisation_is_never_applied_nor_recorded(): void
    {
        $this->expectException(PushedPartForAnotherOrganisation::class);
        try {
            $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(org: 'O2'));
        } finally {
            $this->assertSame([], $this->receipts->rows);
            $this->assertSame(['A1'], $this->factIds());
        }
    }

    /** S2-6b (D-246, D-270): a future exclusion is HELD outside the ledger; the outcome `held` is non-final. Replaces the S2-6a interim test. */
    public function test_s2_6b_a_future_exclusion_is_held_outside_the_ledger(): void
    {
        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(decision: 50, effective: 55));

        $this->assertSame(PushOutcomeStatus::Held, $out->status);
        $this->assertSame('M-P1', $out->memberId);
        $this->assertSame([], $out->factIds);
        $this->assertFalse($out->isFinal());
        $this->assertSame(['A1'], $this->factIds(), 'nothing enters the ledger');
        $this->assertSame('M-P1', $this->held->find(TenantId::fromString(self::ORG), 'part-x')?->memberId);
        $this->assertNull($this->receipts->outcomeOf(TenantId::fromString(self::ORG), 'part-x'), 'no final outcome yet');
        $this->assertCount(1, $this->receipts->rows, 'the held outcome is recorded (D-248)');
    }

    public function test_s2_6b_a_redelivered_held_part_answers_held_and_records_nothing_new(): void
    {
        $first = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(effective: 55));

        $again = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(effective: 55));

        $this->assertEquals($first, $again);
        $this->assertCount(1, $this->receipts->rows);
        $this->assertCount(1, $this->held->rows);
    }

    public function test_s2_6b_a_held_part_redelivered_with_other_content_is_a_conflicting_duplicate_and_stays_held(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(effective: 55));

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(effective: 56, fingerprint: 'sha256:other'));

        $this->assertSame(PushOutcomeStatus::ConflictingDuplicate, $out->status);
        $this->assertSame('sha256:aa', $this->held->find(TenantId::fromString(self::ORG), 'part-x')?->part->contentFingerprint, 'the first stands');
        $this->assertSame(['A1'], $this->factIds());
    }

    public function test_s2_6b_a_future_exclusion_of_a_person_who_is_not_a_member_is_finally_inapplicable_and_never_held(): void
    {
        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(effective: 55, person: 'P9'));

        $this->assertSame('subject-not-member', $out->reason);
        $this->assertTrue($out->isFinal());
        $this->assertSame([], $this->held->rows);
    }

    public function test_d271_a_future_dated_annulment_is_refused_finally(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion());
        $future = PushedPart::annulment(self::ORG, 'part-an', 'res-2', TimePoint::of(70), TimePoint::of(75), Instant::of(80), 'board', 'sitting-2',
            self::competence(), 'part-x', null, null, 'sha256:bb');

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), $future);

        $this->assertSame(PushOutcomeStatus::Inapplicable, $out->status);
        $this->assertSame('annulment-has-no-future-date', $out->reason);
        $this->assertTrue($out->isFinal());
        $this->assertSame(['A1', 'gov:part-x'], $this->factIds(), 'the exclusion stands');
    }

    public function test_d259_d272_an_annulment_of_a_held_part_cancels_it_and_writes_no_fact(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(effective: 55));

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-x'));

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
        $this->assertSame('M-P1', $out->memberId);
        $this->assertSame([], $out->factIds, 'D-272: applied, naming the member and no fact');
        $target = $this->receipts->outcomeOf(TenantId::fromString(self::ORG), 'part-x')?->outcome;
        $this->assertSame(PushOutcomeStatus::Cancelled, $target?->status);
        $this->assertSame('part-an', $target?->reason, 'the cancelling part is named');
        $this->assertTrue($target?->isFinal());
        $this->assertSame(['A1'], $this->factIds(), 'nothing enters the ledger');
        $this->assertEquals($out, $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-x')), 'redelivery');
    }

    public function test_d272_a_second_annulment_of_an_already_cancelled_part_is_inapplicable(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(effective: 55));
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-x'));

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-x', 'part-an2', 'sha256:b2'));

        $this->assertSame('target-cancelled', $out->reason);
    }

    public function test_d272_a_cancelling_annulment_whose_own_outcome_was_lost_is_applied_on_redelivery(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(effective: 55));
        $tenant = TenantId::fromString(self::ORG);
        $this->receipts->record($tenant, new \App\Contexts\Membership\Application\Organisational\Push\PushReceipt('part-x', 'sha256:aa', PushedPartKind::Exclusion,
            \App\Contexts\Membership\Application\Organisational\Push\PushOutcome::cancelled('M-P1', 'part-an')));   // a crash after the cancellation

        $out = $this->useCase()->apply($tenant, self::annulByPart('part-x'));

        $this->assertSame([PushOutcomeStatus::Applied, 'M-P1', []], [$out->status, $out->memberId, $out->factIds]);
    }

    /** @param list<array{0: string, 1: string, 2: int}> $items person, period, until */
    private static function renewal(array $items, ?string $group = null, string $part = 'part-r', int $decision = 50, int $effective = 50, string $fingerprint = 'sha256:r'): PushedPart
    {
        return PushedPart::renewal(self::ORG, $part, 'res-4', TimePoint::of($decision), TimePoint::of($effective), Instant::of(60), 'board', 'sitting-1', self::competence(),
            $fingerprint, array_map(static fn (array $i) => new PushedRenewalItem($i[0], $i[1], TimePoint::of($i[2])), $items),
            $group === null ? null : new PushedGroup($group, count($items)));
    }

    private function member2(): \App\Contexts\Membership\Domain\Organisational\Member
    {
        return $this->repo->load(TenantId::fromString(self::ORG), MemberId::fromString('M-P2'));
    }

    /** @return list<string> */
    private static function log(\App\Contexts\Membership\Domain\Organisational\Member $m): array
    {
        return array_map(static fn ($r) => $r->fact()->id()->value(), $m->log());
    }

    public function test_s2_6c_an_ungrouped_renewal_extends_the_named_period(): void
    {
        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 200]]));

        $this->assertSame([PushOutcomeStatus::Applied, 'M-P1', ['gov:part-r#1']], [$out->status, $out->memberId, $out->factIds]);
        $this->assertTrue($this->member()->resolve()->isMember(TimePoint::of(150)), 'the term now reaches 200');
        $this->assertSame(PushOutcomeStatus::Applied, $this->receipts->outcomeOf(TenantId::fromString(self::ORG), 'part-r')?->outcome->status);
    }

    public function test_s2_6c_a_group_renews_every_member_in_one_append(): void
    {
        $this->admitSecond();

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 200], ['P2', 'A1', 300]], 'g-1'));

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
        $this->assertNull($out->memberId, 'several members');
        $this->assertSame([['M-P1', 'gov:part-r#1'], ['M-P2', 'gov:part-r#2']], array_map(static fn (FactRef $f) => [$f->memberId, $f->factId], $out->factRefs()));
        $this->assertSame(1, $this->group->calls);
        $this->assertTrue($this->member2()->resolve()->isMember(TimePoint::of(250)));
    }

    /** @return iterable<string, array{0: list<array{0: string, 1: string, 2: int}>, 1: string}> */
    public static function refusedGroups(): iterable
    {
        yield 'a person who is not a member' => [[['P1', 'A1', 200], ['P9', 'A1', 200]], 'item-2:subject-not-member'];
        yield 'a kernel refusal (empty segment)' => [[['P1', 'A1', 200], ['P2', 'A1', 40]], 'item-2:refused:empty_segment'];
        yield 'another period than the one the renewal extends' => [[['P1', 'B7', 200], ['P2', 'A1', 200]], 'item-1:period-mismatch'];
    }

    /** @param list<array{0: string, 1: string, 2: int}> $items */
    #[\PHPUnit\Framework\Attributes\DataProvider('refusedGroups')]
    public function test_d177_c3_one_refused_item_refuses_the_whole_group_and_nothing_is_written(array $items, string $reason): void
    {
        $this->admitSecond();

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal($items, 'g-1'));

        $this->assertSame([PushOutcomeStatus::Inapplicable, $reason], [$out->status, $out->reason]);
        $this->assertSame(0, $this->group->calls, 'nothing is appended for anyone');
        $this->assertSame(['A1'], self::log($this->member()));
        $this->assertSame(['A1'], self::log($this->member2()));
    }

    public function test_d274_a_future_dated_renewal_is_refused_finally(): void
    {
        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 200]], effective: 55));

        $this->assertSame('renewal-has-no-future-date', $out->reason);
        $this->assertTrue($out->isFinal());
        $this->assertSame([], $this->held->rows, 'never held (D-274: holding is for exclusions only)');
    }

    public function test_c3_a_group_above_the_size_bound_is_refused_never_split(): void
    {
        $this->admitSecond();

        $out = $this->useCase(maxGroupSize: 1)->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 200], ['P2', 'A1', 200]], 'g-1'));

        $this->assertSame('group-too-large', $out->reason);
        $this->assertSame(0, $this->group->calls);
    }

    public function test_m8_a_redelivery_answers_the_recorded_outcome_and_a_different_part_for_the_same_group_is_a_conflicting_duplicate(): void
    {
        $this->admitSecond();
        $first = $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 200], ['P2', 'A1', 300]], 'g-1'));

        $again = $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 200], ['P2', 'A1', 300]], 'g-1'));
        $other = $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 400], ['P2', 'A1', 400]], 'g-1', 'part-r2', fingerprint: 'sha256:r2'));

        $this->assertEquals($first, $again);
        $this->assertSame(PushOutcomeStatus::ConflictingDuplicate, $other->status, 'the group was already applied by part-r');
        $this->assertSame(['A1', 'gov:part-r#1'], self::log($this->member()), 'applied once');
    }

    private function renewedGroup(): void
    {
        $this->admitSecond();
        $this->assertSame(PushOutcomeStatus::Applied, $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 200], ['P2', 'A1', 300]], 'g-1'))->status);
        $this->assertTrue($this->member()->resolve()->isMember(TimePoint::of(150)));
    }

    /** D-273: an annulment by part of a grouped renewal sets aside EVERY renewal of the group, in one append. */
    public function test_d273_an_annulment_of_a_grouped_renewal_sets_aside_every_renewal_together(): void
    {
        $this->renewedGroup();
        $calls = $this->group->calls;

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-r'));

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
        $this->assertSame([['M-P1', 'gov:part-an#1'], ['M-P2', 'gov:part-an#2']], array_map(static fn (FactRef $f) => [$f->memberId, $f->factId], $out->factRefs()));
        $this->assertSame($calls + 1, $this->group->calls, 'one all-or-nothing append');
        $this->assertFalse($this->member()->resolve()->isMember(TimePoint::of(150)), "P1's renewal set aside: the term ends at 100 again");
        $this->assertFalse($this->member2()->resolve()->isMember(TimePoint::of(150)), "P2's too");
        $this->assertEquals($out, $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-r')), 'redelivery answers the recorded outcome');
    }

    /** D-273: if any one renewal cannot be annulled, NONE is, and the reason names it. */
    public function test_d273_one_renewal_that_cannot_be_annulled_refuses_the_whole_annulment(): void
    {
        $this->renewedGroup();
        $this->assertSame(PushOutcomeStatus::Applied, $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPersonAndFact('P2', 'gov:part-r#2'))->status,
            "P2's renewal annulled on its own (D-262; D-273 does not forbid it)");
        $calls = $this->group->calls;

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-r'));

        $this->assertSame([PushOutcomeStatus::Inapplicable, 'target-2:refused:target_not_live'], [$out->status, $out->reason]);
        $this->assertSame($calls, $this->group->calls, 'nothing appended');
        $this->assertTrue($this->member()->resolve()->isMember(TimePoint::of(150)), "P1's renewal stands");
    }

    public function test_d273_a_concurrency_conflict_decides_the_whole_annulment_again(): void
    {
        $this->renewedGroup();
        $this->group->failNext = 1;

        $this->assertSame(PushOutcomeStatus::Applied, $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-r'))->status);
        $this->assertFalse($this->member2()->resolve()->isMember(TimePoint::of(150)));
    }

    public function test_a_concurrency_conflict_retries_the_whole_group_and_exhaustion_is_transient(): void
    {
        $this->admitSecond();
        $this->group->failNext = 1;

        $this->assertSame(PushOutcomeStatus::Applied, $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 200], ['P2', 'A1', 300]], 'g-1'))->status);

        $this->group->failNext = 99;
        $this->expectException(TransientPushFailure::class);
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 400]], part: 'part-r3', fingerprint: 'sha256:r3'));
    }

    public function test_an_annulment_by_part_sets_aside_the_applied_exclusion(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion());

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-x'));

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
        $this->assertSame(['gov:part-an'], $out->factIds);
        $this->assertTrue($this->member()->resolve()->isMember(TimePoint::of(60)), 'the exclusion is set aside');
        $this->assertSame(['A1', 'gov:part-x', 'gov:part-an'], $this->factIds(), 'nothing rewritten');
    }

    public function test_d247_an_annulment_before_its_target_is_not_yet_applicable_and_decided_again_on_redelivery(): void
    {
        $first = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-x'));
        $this->assertSame(PushOutcomeStatus::Inapplicable, $first->status);
        $this->assertSame('target-not-yet-applied', $first->reason);

        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion());
        $again = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-x'));

        $this->assertSame(PushOutcomeStatus::Applied, $again->status, 'the re-sent part is decided again');
        $this->assertTrue($this->member()->resolve()->isMember(TimePoint::of(60)));
        $this->assertSame(PushOutcomeStatus::Applied, $this->receipts->outcomeOf(TenantId::fromString(self::ORG), 'part-an')?->outcome->status);
    }

    public function test_an_annulment_of_a_part_that_was_refused_is_finally_inapplicable(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion(person: 'P9'));

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-x'));

        $this->assertSame('target-not-applied', $out->reason);
    }

    public function test_d258_an_annulment_by_fact_reference_sets_aside_an_act_recorded_in_membership(): void
    {
        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByFact('A1'));

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
        $this->assertFalse($this->member()->resolve()->isMember(TimePoint::of(10)), 'the admission is annulled');
    }

    public function test_an_annulment_by_an_unknown_fact_reference_is_inapplicable(): void
    {
        $this->assertSame('target-not-found', $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByFact('NOPE'))->reason);
    }

    public function test_q18_a_fact_reference_held_by_several_members_is_ambiguous_and_never_applied(): void
    {
        $this->facts->map('A1', 'M-P2');   // fact ids are unique per member only (the ledger's unique index)

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByFact('A1'));

        $this->assertSame('target-ambiguous', $out->reason);
        $this->assertSame(['A1'], $this->factIds());
    }

    private static function annulByPersonAndFact(string $person, string $fact, string $part = 'part-pf', string $fingerprint = 'sha256:pf'): PushedPart
    {
        return PushedPart::annulment(self::ORG, $part, 'res-5', TimePoint::of(70), TimePoint::of(70), Instant::of(80), 'board', 'sitting-3',
            self::competence(), null, $fact, null, $fingerprint, targetPersonRef: $person);
    }

    private function admitSecond(): void
    {
        $this->assertTrue((new AdmitMemberHandler($this->repo, new FakeAuthority()))->handle(
            new AdmitMember(self::ORG, 'P2', 'M-P2', 'A1', 1, 1, 100, false, 'registrar-1', 'decl-fixture', null, 'k-admit-2'))->isAppended());
        $this->facts->map('A1', 'M-P2');   // P2's period has the SAME fact id: fact ids are unique per member only
    }

    public function test_d262_an_annulment_by_person_and_fact_names_exactly_one_fact_even_when_the_fact_id_is_shared(): void
    {
        $this->admitSecond();

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPersonAndFact('P2', 'A1'));

        $this->assertSame(PushOutcomeStatus::Applied, $out->status);
        $this->assertSame('M-P2', $out->memberId);
        $this->assertFalse($this->repo->load(TenantId::fromString(self::ORG), MemberId::fromString('M-P2'))->resolve()->isMember(TimePoint::of(10)), "P2's admission annulled");
        $this->assertTrue($this->member()->resolve()->isMember(TimePoint::of(10)), "P1's admission, with the same fact id, untouched");
    }

    public function test_d262_a_person_who_is_not_a_member_or_a_fact_not_in_their_record_is_not_found(): void
    {
        $this->assertSame('target-not-found', $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPersonAndFact('P9', 'A1'))->reason);
        $this->assertSame('target-not-found', $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPersonAndFact('P1', 'NOPE', 'part-pf2'))->reason);
        $this->assertSame(['A1'], $this->factIds());
    }

    public function test_d262_redelivery_and_conflicting_content_keep_their_rules(): void
    {
        $first = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPersonAndFact('P1', 'A1'));

        $this->assertEquals($first, $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPersonAndFact('P1', 'A1')));
        $this->assertSame(PushOutcomeStatus::ConflictingDuplicate,
            $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPersonAndFact('P1', 'A1', fingerprint: 'sha256:other'))->status);
        $this->assertSame(['A1', 'gov:part-pf'], $this->factIds());
    }

    public function test_d262_a_bare_fact_reference_still_fails_closed_when_ambiguous(): void
    {
        $this->admitSecond();

        $this->assertSame('target-ambiguous', $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByFact('A1'))->reason);
    }

    public function test_d262_a_person_reference_belongs_only_with_a_fact_reference(): void
    {
        foreach ([[null, null, 'P1'], ['part-x', null, 'P1']] as [$part, $fact, $person]) {
            try {
                PushedPart::annulment(self::ORG, 'part-bad', 'res-6', TimePoint::of(70), TimePoint::of(70), Instant::of(80), 'board', 'sitting-3',
                    self::competence(), $part, $fact, null, 'sha256:bad', targetPersonRef: $person);
                $this->fail('accepted a person reference without a fact reference');
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_route_2_a_remedy_is_carried_as_evidence(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion());

        $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-x', remedy: new PushedRemedy('adj-det-2027-004', 'rem-1')));

        $basis = $this->fact('gov:part-an')->provenance()->authorityEvidence()->basis();
        $this->assertSame(['sha256:9f2c', 'sitting-2', 'determination:adj-det-2027-004', 'remedy:rem-1'], $basis->evidence());
    }

    public function test_a_rejected_part_is_recorded_once_as_inapplicable_and_never_decided(): void
    {
        $rejected = new \App\Contexts\Membership\Application\Organisational\Push\RejectedPart(self::ORG, 'part-v2', 'sha256:v2', PushedPartKind::Exclusion, 'unsupported-version');

        $first = $this->useCase()->reject(TenantId::fromString(self::ORG), $rejected);
        $again = $this->useCase()->reject(TenantId::fromString(self::ORG), $rejected);

        $this->assertSame('unsupported-version', $first->reason);
        $this->assertEquals($first, $again);
        $this->assertCount(1, $this->receipts->rows);
        $this->assertSame(['A1'], $this->factIds());
    }

    public function test_a_rejected_redelivery_of_an_applied_part_is_a_conflicting_duplicate(): void
    {
        $this->useCase()->apply(TenantId::fromString(self::ORG), self::exclusion());

        $out = $this->useCase()->reject(TenantId::fromString(self::ORG),
            new \App\Contexts\Membership\Application\Organisational\Push\RejectedPart(self::ORG, 'part-x', 'sha256:bad', PushedPartKind::Exclusion, 'malformed'));

        $this->assertSame(PushOutcomeStatus::ConflictingDuplicate, $out->status);
        $this->assertSame(PushOutcomeStatus::Applied, $this->receipts->outcomeOf(TenantId::fromString(self::ORG), 'part-x')?->outcome->status);
    }

    public function test_a_rejected_part_of_another_organisation_is_never_recorded(): void
    {
        $this->expectException(PushedPartForAnotherOrganisation::class);
        $this->useCase()->reject(TenantId::fromString(self::ORG),
            new \App\Contexts\Membership\Application\Organisational\Push\RejectedPart('O2', 'part-z', 'sha256:z', PushedPartKind::Exclusion, 'malformed'));
    }

    public function test_a_technical_failure_throws_and_records_nothing_so_the_relay_retries(): void
    {
        $conflicting = new class ($this->repo) implements MemberRepositoryPort {
            public function __construct(private InMemoryMemberRepository $inner)
            {
            }

            public function load(TenantId $t, MemberId $id): ?\App\Contexts\Membership\Domain\Organisational\Member
            {
                return $this->inner->load($t, $id);
            }

            public function findByHolder(TenantId $t, \App\Contexts\Membership\Domain\Organisational\PersonRef $h): ?\App\Contexts\Membership\Domain\Organisational\Member
            {
                return $this->inner->findByHolder($t, $h);
            }

            public function create(TenantId $t, MemberId $id, \App\Contexts\Membership\Domain\Organisational\PersonRef $h): \App\Contexts\Membership\Application\Organisational\Ports\CreateResult
            {
                return $this->inner->create($t, $id, $h);
            }

            public function appliedCommand(TenantId $t, IdempotencyKey $k): ?\App\Contexts\Membership\Application\Organisational\Ports\AppliedCommand
            {
                return $this->inner->appliedCommand($t, $k);
            }

            public function append(TenantId $t, MemberId $id, Decision $d, IdempotencyKey $k, string $f): AppendResult
            {
                return AppendResult::failed(AppendOutcome::ConcurrencyConflict);
            }
        };

        try {
            $this->useCase($conflicting)->apply(TenantId::fromString(self::ORG), self::exclusion());
            $this->fail('expected TransientPushFailure');
        } catch (TransientPushFailure) {
        }
        $this->assertSame([], $this->receipts->rows);
        $this->assertSame(['A1'], $this->factIds());
    }

    // ─── PBDIGIT-388 (D-292): tests for implemented rules that P-O-4's mutation run found unproven ──────────────────────

    /** T-1 (D-177 C-3, D-273): a renewal group naming the same person twice is refused whole; nothing is written. */
    public function test_pbdigit388_t1_a_renewal_group_naming_one_person_twice_is_refused_and_writes_nothing(): void
    {
        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 200], ['P1', 'A1', 300]], 'g-dup'));

        $this->assertSame([PushOutcomeStatus::Inapplicable, 'item-2:duplicate-person'], [$out->status, $out->reason]);
        $this->assertSame(0, $this->group->calls, 'nothing appended');
        $this->assertSame(['A1'], self::log($this->member()), 'P1 is not renewed at all, not even once');
    }

    /**
     * T-2 (D-273): an annulment whose target names one record twice is refused whole (one Annul per record per append).
     * The duplicate can only come from a recorded outcome; it is planted here, behind the receipt port, to prove the guard.
     */
    public function test_pbdigit388_t2_an_annulment_naming_one_record_twice_is_refused_and_writes_nothing(): void
    {
        $this->assertSame(PushOutcomeStatus::Applied, $this->useCase()->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 200]]))->status);
        $this->receipts->record(TenantId::fromString(self::ORG), new PushReceipt('part-twice', 'sha256:tw', PushedPartKind::Renewal,
            PushOutcome::appliedTo([new FactRef('M-P1', 'gov:part-r#1'), new FactRef('M-P1', 'gov:part-r#1')])));
        $calls = $this->group->calls;

        $out = $this->useCase()->apply(TenantId::fromString(self::ORG), self::annulByPart('part-twice'));

        $this->assertSame([PushOutcomeStatus::Inapplicable, 'target-2:duplicate-record'], [$out->status, $out->reason]);
        $this->assertSame($calls, $this->group->calls, 'nothing appended');
        $this->assertSame(['A1', 'gov:part-r#1'], self::log($this->member()), 'the renewal stands');
    }

    /** T-3 (D-287): a group of EXACTLY the bound is applied; one more is refused (unit level; the real 200 is PostgresGroupSizeBoundTest). */
    public function test_pbdigit388_t3_a_group_of_exactly_the_bound_is_applied(): void
    {
        $this->admitSecond();

        $out = $this->useCase(maxGroupSize: 2)->apply(TenantId::fromString(self::ORG), self::renewal([['P1', 'A1', 200], ['P2', 'A1', 300]], 'g-at'));

        $this->assertSame(PushOutcomeStatus::Applied, $out->status, 'count == bound is inside the bound');
        $this->assertCount(2, $out->factRefs());
    }
}
