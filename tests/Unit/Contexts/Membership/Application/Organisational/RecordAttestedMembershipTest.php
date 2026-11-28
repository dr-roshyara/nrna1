<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Membership\Application\Organisational;

use App\Contexts\Membership\Application\Organisational\ApplicationRefusal;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityCheckPort;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityDecision;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityRequest;
use App\Contexts\Membership\Application\Organisational\Ports\MembershipAct;
use App\Contexts\Membership\Application\Organisational\RecordAttestedMembership;
use App\Contexts\Membership\Application\Organisational\RecordAttestedMembershipHandler;
use App\Contexts\Membership\Domain\Organisational\AttestedCitation;
use App\Contexts\Membership\Domain\Organisational\AuthorityBasis;
use App\Contexts\Membership\Domain\Organisational\AuthorityEvidence;
use App\Contexts\Membership\Domain\Organisational\AuthorityOutcome;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Membership\Domain\Organisational\PersonRef;
use App\Contexts\Membership\Domain\Organisational\ProvenanceKind;
use App\Contexts\Membership\Domain\Organisational\RefusalReason;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Membership\Infrastructure\Organisational\ProvenanceJson;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Doubles\InMemoryMemberRepository;

/**
 * PBDIGIT-401 / FWJ S-4 (D-384, D-389, D-438, D-439; plan docs/plans/20261127-2254-s4-…): Membership records the members
 * of an attested register as attested membership facts — not an admission. The citation of exactly one attested part
 * travels with the authority request and is kept on the fact (D-397, T-6). Synthetic data only.
 */
final class RecordAttestedMembershipTest extends TestCase
{
    private InMemoryMemberRepository $repo;
    /** @var object{requests: list<AuthorityRequest>, outcome: AuthorityOutcome}&AuthorityCheckPort */
    private AuthorityCheckPort $authority;

    protected function setUp(): void
    {
        $clock = 100;
        $this->repo = new InMemoryMemberRepository(static function () use (&$clock): int {
            return $clock++;
        });
        $this->authority = new class implements AuthorityCheckPort {
            /** @var list<AuthorityRequest> */
            public array $requests = [];
            public AuthorityOutcome $outcome = AuthorityOutcome::Authorised;

            public function check(TenantId $tenant, AuthorityRequest $request): AuthorityDecision
            {
                $this->requests[] = $request;
                $ok = $this->outcome === AuthorityOutcome::Authorised;
                $basis = AuthorityBasis::of($this->outcome, $ok ? null : 'part-not-found', $request->at, $ok ? CompetenceKind::WorkedOut : null, 'resolution:R1/part:P1', ['sitting:S1']);

                return AuthorityDecision::of(AuthorityEvidence::of($request->actor, 'attested-part', 'rule:statutes', 'v1', $ok, Instant::of(count($this->requests)), true, $basis));
            }
        };
    }

    /** D-440 (2): the register's reference date (TD-2, a Membership day) travels and is stored with the citation */
    private static function citation(int $referenceDate = 30): AttestedCitation
    {
        return AttestedCitation::of('resolution-R1', 'part-P1', 'package-1', 'sha256:' . str_repeat('a', 64), 'snapshot-1', 'sha256:' . str_repeat('b', 64), $referenceDate);
    }

    /** effectiveAt 10, recorded on day 40, register true as of day 30, a finite term to day 400 */
    private function record(string $person = 'P1', string $key = 'k1', int $effectiveAt = 10, int $recordingDate = 40, int $referenceDate = 30,
        ?int $until = 400, bool $unlimited = false, ?AttestedCitation $citation = null, ?RecordAttestedMembershipHandler $handler = null)
    {
        return ($handler ?? new RecordAttestedMembershipHandler($this->repo, $this->authority))->handle(new RecordAttestedMembership(
            'O1', $person, 'M-' . $person, 'A-' . $person . '-' . $key, $effectiveAt, $recordingDate, $until, $unlimited,
            $citation ?? self::citation($referenceDate), 'importer-1', 'synthetic register row', $key));
    }

    private function member(string $person = 'P1')
    {
        return $this->repo->load(TenantId::fromString('O1'), MemberId::fromString('M-' . $person));
    }

    public function test_an_attested_row_is_recorded_with_its_citation_and_the_authority_evidence(): void
    {
        $outcome = $this->record();

        $this->assertTrue($outcome->isAppended());
        $fact = $this->member()->log()[0]->fact();
        $this->assertSame([10, 400], [$fact->effectiveAt()->ordinal(), $fact->initialTermUntil()?->ordinal()]);
        $p = $fact->provenance();
        $this->assertSame(ProvenanceKind::Attested, $p->kind());
        $this->assertTrue(self::citation()->equals($p->citation()), 'the cited part is kept on the fact (D-397, T-6)');
        $this->assertSame('importer-1', $p->importer());
        $this->assertSame(40, $p->authorityEvidence()?->basis()->evaluatedFor()->ordinal(), 'evaluated for the recording date (T-2)');
    }

    public function test_the_authority_is_asked_for_record_attested_membership_on_the_recording_date_with_the_citation(): void
    {
        $this->record();

        $this->assertCount(1, $this->authority->requests);
        $r = $this->authority->requests[0];
        $this->assertSame(MembershipAct::RecordAttested, $r->act);
        $this->assertSame('record-attested-membership', $r->act->value, 'Governance\'s act name (D-396)');
        $this->assertSame(['P1', 40, null], [$r->subject?->value(), $r->at->ordinal(), $r->partRef]);
        $this->assertTrue(self::citation()->equals($r->citation));
    }

    public function test_a_membership_taking_effect_after_its_recording_date_is_refused_d205_1(): void
    {
        $outcome = $this->record(effectiveAt: 41, recordingDate: 40, referenceDate: 45);

        $this->assertSame(RefusalReason::EffectiveDateAfterDecisionDate, $outcome->domainRefusal());
        $this->assertSame([], $this->authority->requests, 'refused before anyone is asked');
        $this->assertNull($this->member(), 'and before a Member exists');
    }

    public function test_a_member_without_any_recorded_fact_is_not_already_recorded(): void
    {
        // a Member row can exist without facts (the shared loop creates it after the authorisation); it must not block
        $this->repo->create(TenantId::fromString('O1'), MemberId::fromString('M-P1'), PersonRef::fromString('P1'));

        $this->assertTrue($this->record()->isAppended());
        $this->assertCount(1, $this->member()->log());
    }

    public function test_a_membership_starting_after_the_registers_reference_date_is_refused_before_asking_t3(): void
    {
        $outcome = $this->record(effectiveAt: 31, recordingDate: 40, referenceDate: 30);

        $this->assertSame(RefusalReason::EffectiveDateAfterRegisterReferenceDate, $outcome->domainRefusal());
        $this->assertSame([], $this->authority->requests, 'refused before anyone is asked');
        $this->assertNull($this->member());
    }

    public function test_an_open_ended_term_is_refused_until_a_determination_exists_t5(): void
    {
        $outcome = $this->record(until: null, unlimited: true);

        $this->assertSame(RefusalReason::OpenEndedTermNeedsDetermination, $outcome->domainRefusal());
        $this->assertSame([], $this->authority->requests);
        $this->assertNull($this->member());
    }

    public function test_a_row_without_a_term_is_recorded_as_no_term_recorded(): void
    {
        $this->assertTrue($this->record(until: null)->isAppended());

        $this->assertNull($this->member()->log()[0]->fact()->initialTermUntil(), 'no term recorded; never open-ended (D-390)');
    }

    public function test_the_same_attested_facts_again_are_already_recorded_and_nothing_is_added_d440(): void
    {
        $this->record('P1', 'k1');
        $before = $this->member()->version();

        $outcome = $this->record('P1', 'k2');

        $this->assertSame(RefusalReason::MembershipAlreadyRecorded, $outcome->domainRefusal(), 'D-388: correspondence with identical facts');
        $this->assertCount(1, $this->authority->requests, 'not asked again');
        $this->assertSame($before, $this->member()->version(), 'no fact added');
    }

    public function test_different_facts_for_a_recorded_holder_are_held_and_nothing_is_overwritten_d440(): void
    {
        $this->record('P1', 'k1');
        $before = $this->member()->version();

        foreach (['another start' => ['effectiveAt' => 5], 'another term' => ['until' => 500], 'no term' => ['until' => null],
            'another part' => ['citation' => AttestedCitation::of('resolution-R1', 'part-P2', 'package-1', 'sha256:' . str_repeat('a', 64), 'snapshot-1', 'sha256:' . str_repeat('b', 64), 30)]] as $what => $change) {
            $outcome = $this->record('P1', 'k-' . $what, ...$change);
            $this->assertSame(RefusalReason::MembershipHeldDifferentFacts, $outcome->domainRefusal(), "{$what}: D-388 held");
        }
        $this->assertCount(1, $this->authority->requests);
        $this->assertSame($before, $this->member()->version(), 'nothing overwritten (D-388)');
    }

    public function test_a_concurrent_import_of_the_same_holder_is_reported_already_recorded_not_overlapping_s4_6(): void
    {
        // review S4-6: while this command is being authorised, another import records the same holder with the same facts
        $repo = $this->repo;
        $inner = null;
        $racing = new class ($this->authority, static function () use (&$inner): void { $inner(); }) implements AuthorityCheckPort {
            private bool $raced = false;

            public function __construct(private readonly AuthorityCheckPort $real, private readonly \Closure $race)
            {
            }

            public function check(TenantId $tenant, AuthorityRequest $request): AuthorityDecision
            {
                if (!$this->raced) {
                    $this->raced = true;
                    ($this->race)();
                }

                return $this->real->check($tenant, $request);
            }
        };
        $inner = fn () => $this->record('P1', 'k-inner');

        $outcome = $this->record('P1', 'k-outer', handler: new RecordAttestedMembershipHandler($repo, $racing));

        $this->assertSame(RefusalReason::MembershipAlreadyRecorded, $outcome->domainRefusal(), 'the add-only rule, not a ledger overlap, answers');
        $this->assertCount(1, $this->member()->log());
    }

    public function test_the_authoritys_reason_reaches_the_caller_on_a_refusal_s4_1(): void
    {
        $this->authority->outcome = AuthorityOutcome::NotAuthorised;

        $outcome = $this->record();

        $this->assertSame(ApplicationRefusal::NotAuthorised, $outcome->applicationRefusal());
        $this->assertSame('part-not-found', $outcome->authorityReason(), 'D-405: the reason carried unchanged to S-5');
    }

    public function test_a_start_on_the_recording_date_or_on_the_reference_date_is_accepted_s4_10(): void
    {
        $this->assertTrue($this->record('P1', 'k1', effectiveAt: 40, recordingDate: 40, referenceDate: 45)->isAppended(), 'effectiveAt = recording date');
        $this->assertTrue($this->record('P2', 'k2', effectiveAt: 30, recordingDate: 40, referenceDate: 30)->isAppended(), 'effectiveAt = reference date');
    }

    public function test_the_reference_date_is_stored_with_the_citation_d440(): void
    {
        $this->record(referenceDate: 33);

        $citation = $this->member()->log()[0]->fact()->provenance()->citation();
        $this->assertSame(33, $citation?->registerReferenceDate);
        $this->assertSame(33, ProvenanceJson::decode(ProvenanceJson::encode($this->member()->log()[0]->fact()->provenance()))->citation()?->registerReferenceDate);
    }

    public function test_attested_provenance_never_carries_a_refusal_as_evidence_s4_14(): void
    {
        $refused = AuthorityEvidence::of('importer-1', 'attested-part', 'rule', 'v1', false, Instant::of(1), false,
            AuthorityBasis::of(AuthorityOutcome::NotAuthorised, 'x', TimePoint::of(40), null, null, []));

        $this->expectException(\InvalidArgumentException::class);
        \App\Contexts\Membership\Domain\Organisational\Provenance::attestedByPart(self::citation(), 'importer-1', $refused);
    }

    public function test_a_stored_attested_source_that_does_not_match_its_citation_is_refused_s4_14(): void
    {
        $this->record();
        $json = json_decode(ProvenanceJson::encode($this->member()->log()[0]->fact()->provenance()), true);
        $json['actorOrSource'] = 'tampered/source';

        $this->expectException(\UnexpectedValueException::class);
        ProvenanceJson::decode(json_encode($json));
    }

    public function test_a_repeat_with_the_same_key_answers_the_same_and_asks_once(): void
    {
        $first = $this->record();
        $again = $this->record();

        $this->assertTrue($again->isAppended());
        $this->assertSame($first->appended()->factId(), $again->appended()->factId());
        $this->assertCount(1, $this->authority->requests);
    }

    public function test_a_refusal_by_the_authority_records_nothing_and_undetermined_is_not_not_authorised(): void
    {
        $this->authority->outcome = AuthorityOutcome::NotAuthorised;
        $this->assertSame(ApplicationRefusal::NotAuthorised, $this->record('P1', 'k1')->applicationRefusal());
        $this->authority->outcome = AuthorityOutcome::Undetermined;
        $this->assertSame(ApplicationRefusal::AuthorityUndetermined, $this->record('P2', 'k2')->applicationRefusal(), 'D-405: fail closed, carried distinctly');

        $this->assertNull($this->member('P1'));
        $this->assertNull($this->member('P2'));
    }

    public function test_only_the_attested_act_carries_a_citation_and_it_always_does(): void
    {
        $at = TimePoint::of(40);
        $person = PersonRef::fromString('P1');
        foreach ([
            'attested without a citation' => static fn () => new AuthorityRequest(MembershipAct::RecordAttested, 'importer-1', $person, null, $at, null, 'k'),
            'an admission with a citation' => static fn () => new AuthorityRequest(MembershipAct::Admit, 'registrar-1', $person, null, $at, null, 'k', citation: self::citation()),
        ] as $what => $build) {
            try {
                $build();
                $this->fail("{$what} was accepted");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_the_citation_survives_storage(): void
    {
        $this->record();
        $p = $this->member()->log()[0]->fact()->provenance();

        $back = ProvenanceJson::decode(ProvenanceJson::encode($p));

        $this->assertSame(ProvenanceKind::Attested, $back->kind());
        $this->assertTrue(self::citation()->equals($back->citation()));
        $this->assertSame('importer-1', $back->importer());
        $this->assertSame(40, $back->authorityEvidence()?->basis()->evaluatedFor()->ordinal());
    }

    public function test_a_citation_names_exactly_one_part_with_sha256_fingerprints(): void
    {
        foreach ([['', 'p', 'k', 'sha256:' . str_repeat('a', 64), 's', 'sha256:' . str_repeat('b', 64), 30],
            ['r', 'p', 'k', 'md5:abc', 's', 'sha256:' . str_repeat('b', 64), 30],
            ['r', 'p', 'k', 'sha256:' . str_repeat('a', 64), 's', 'sha256:' . str_repeat('B', 64), 30]] as $i => $args) {
            try {
                AttestedCitation::of(...$args);
                $this->fail("case {$i} accepted");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
