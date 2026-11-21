<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\ApplicationRefusal;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAnswer;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingRequest;
use App\Contexts\Governance\Application\Organisational\RecordingPipeline;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\GovernanceRuleViolation;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\StubRecordingAuthority;

/**
 * S3-1b (D-297): every recording command runs the same pipeline:
 * (1) idempotency: the same key with the same command is a replay, with no second effect; with another command it is refused;
 * (2) the registrar's authority to record is ASKED (GTS §5: AuthorityCheck answers it in S3-1d); `Undetermined` waits (D-291);
 * (3) the domain decides; (4) everything is committed at once, with the authority evidence (the two-layer basis, D-159).
 */
final class RecordingPipelineTest extends TestCase
{
    private const ORG = 'aaaaaaaa-1111-4111-8111-111111111111';

    private InMemoryGovernanceStore $store;
    private StubRecordingAuthority $authority;

    protected function setUp(): void
    {
        $this->store = new InMemoryGovernanceStore();
        $this->authority = new StubRecordingAuthority(RecordingAnswer::authorised('authority:registrar-tenure-T1'));
    }

    private function runCommand(string $key = 'k-1', string $fingerprint = 'fp-1', ?\Closure $decide = null): \App\Contexts\Governance\Application\Organisational\GovernanceOutcome
    {
        $org = TenantId::fromString(self::ORG);
        $request = new RecordingRequest($org, PersonRef::fromString('P-7'), PositionId::fromString('registrar'), Day::of(200), RecordingAct::EstablishOrgan, IdempotencyKey::fromString($key));

        return (new RecordingPipeline($this->store, $this->authority))->run($org, IdempotencyKey::fromString($key), $fingerprint, $request,
            $decide ?? static fn (): Changes => new Changes(events: [new \stdClass()]));
    }

    public function test_an_authorised_command_is_committed_once_with_its_events_and_the_authority_evidence(): void
    {
        $outcome = $this->runCommand();

        $this->assertSame(OutcomeKind::Recorded, $outcome->kind);
        $this->assertCount(1, $outcome->events);
        $this->assertSame([1, 'authority:registrar-tenure-T1'], [$this->store->commits, $this->store->lastEvidence]);
        $this->assertSame(RecordingAct::EstablishOrgan, $this->authority->asked[0]->act);
    }

    public function test_the_same_key_and_command_is_a_replay_without_a_second_effect_or_question(): void
    {
        $this->runCommand();
        $outcome = $this->runCommand();

        $this->assertSame(OutcomeKind::Replayed, $outcome->kind);
        $this->assertSame([], $outcome->events);
        $this->assertSame([1, 1], [$this->store->commits, count($this->authority->asked)]);
    }

    public function test_the_same_key_with_another_command_is_refused(): void
    {
        $this->runCommand();
        $outcome = $this->runCommand(fingerprint: 'fp-2');

        $this->assertSame([OutcomeKind::Refused, ApplicationRefusal::IdempotencyKeyReused], [$outcome->kind, $outcome->refusal]);
        $this->assertSame(1, $this->store->commits);
    }

    public function test_a_refused_recording_authority_records_nothing(): void
    {
        $this->authority->answer = RecordingAnswer::refused('not the registrar on day 200');
        $outcome = $this->runCommand();

        $this->assertSame([OutcomeKind::Refused, ApplicationRefusal::RecordingNotAuthorised, 'not the registrar on day 200'],
            [$outcome->kind, $outcome->refusal, $outcome->detail]);
        $this->assertSame(0, $this->store->commits);
    }

    public function test_an_undetermined_recording_authority_waits_and_records_nothing(): void
    {
        $this->authority->answer = RecordingAnswer::undetermined('rules silent');
        $outcome = $this->runCommand();

        $this->assertSame([OutcomeKind::Waiting, 'rules silent'], [$outcome->kind, $outcome->detail]);
        $this->assertSame(0, $this->store->commits);
    }

    public function test_a_domain_rule_violation_is_a_refusal_naming_the_rule_and_records_nothing(): void
    {
        $outcome = $this->runCommand(decide: static fn () => throw new GovernanceRuleViolation(Violation::OrganEnded));

        $this->assertSame([OutcomeKind::Refused, Violation::OrganEnded, null], [$outcome->kind, $outcome->violation, $outcome->refusal]);
        $this->assertSame(0, $this->store->commits);
    }

    public function test_an_application_refusal_records_nothing_and_a_retry_is_evaluated_again(): void
    {
        $outcome = $this->runCommand(decide: static fn (): ApplicationRefusal => ApplicationRefusal::UnknownOrgan);
        $retry = $this->runCommand();

        $this->assertSame([OutcomeKind::Refused, ApplicationRefusal::UnknownOrgan], [$outcome->kind, $outcome->refusal]);
        $this->assertSame(OutcomeKind::Recorded, $retry->kind);
    }

    public function test_keys_are_scoped_per_organisation(): void
    {
        $this->runCommand();
        $other = TenantId::fromString('bbbbbbbb-2222-4222-8222-222222222222');
        $request = new RecordingRequest($other, PersonRef::fromString('P-9'), PositionId::fromString('registrar'), Day::of(200), RecordingAct::EstablishOrgan, IdempotencyKey::fromString('k-1'));

        $outcome = (new RecordingPipeline($this->store, $this->authority))->run($other, IdempotencyKey::fromString('k-1'), 'fp-other', $request,
            static fn (): Changes => new Changes());

        $this->assertSame(OutcomeKind::Recorded, $outcome->kind);
    }

    /** S3-1c step 3 (F-1): a write that lost a race is refused as a concurrent change; nothing recorded; a retry is evaluated again. */
    public function test_a_concurrent_change_is_a_clean_refusal_and_a_retry_is_evaluated_again(): void
    {
        $org = TenantId::fromString(self::ORG);
        $request = new RecordingRequest($org, PersonRef::fromString('P-7'), PositionId::fromString('registrar'), Day::of(200), RecordingAct::EstablishOrgan, IdempotencyKey::fromString('k-1'));
        $losing = new class implements \App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork {
            public int $commits = 0;

            public function recall(TenantId $organisation, IdempotencyKey $key): ?string
            {
                return null;
            }

            public function decide(TenantId $organisation, \Closure $work): mixed
            {
                return $work();
            }

            public function commit(TenantId $organisation, IdempotencyKey $key, string $fingerprint, Changes $changes, ?string $recordingEvidence): void
            {
                ++$this->commits;
                throw new \App\Contexts\Governance\Application\Organisational\Ports\ConcurrentChange('gov_organs');
            }
        };

        $outcome = (new RecordingPipeline($losing, $this->authority))->run($org, IdempotencyKey::fromString('k-1'), 'fp-1', $request, static fn (): Changes => new Changes());

        $this->assertSame([OutcomeKind::Refused, ApplicationRefusal::ConcurrentChange], [$outcome->kind, $outcome->refusal]);
        $this->assertSame(1, $losing->commits);
        $this->assertSame(OutcomeKind::Recorded, $this->runCommand()->kind, 'a retry is evaluated again and may succeed');
        $this->assertSame('concurrent change of gov_organs', (new \App\Contexts\Governance\Application\Organisational\Ports\ConcurrentChange('gov_organs'))->getMessage());
    }

    public function test_a_recording_command_without_an_authority_port_is_a_programming_error(): void
    {
        $org = TenantId::fromString(self::ORG);
        $request = new RecordingRequest($org, PersonRef::fromString('P-7'), PositionId::fromString('registrar'), Day::of(200), RecordingAct::EndOrgan, IdempotencyKey::fromString('k'));

        $this->expectException(\LogicException::class);
        (new RecordingPipeline($this->store))->run($org, IdempotencyKey::fromString('k'), 'fp', $request, static fn (): Changes => new Changes());
    }
}
