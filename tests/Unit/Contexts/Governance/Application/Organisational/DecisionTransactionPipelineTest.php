<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\ApplicationRefusal;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\ConcurrentChange;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAnswer;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAuthorityPort;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingRequest;
use App\Contexts\Governance\Application\Organisational\RecordingPipeline;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\GovernanceRuleViolation;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S3-1c Amendment 1 (A2, D-337): the order of a Governance command. Outside the lock: the first request-key recall
 * and the authority question. Inside ONE decision transaction (`GovernanceUnitOfWork::decide`, which takes the
 * organisation's DecisionLog head first): a second recall, every decision read, and the commit. A spy records the
 * order; the PostgreSQL proof is PostgresDecisionTransactionRaceTest.
 */
final class DecisionTransactionPipelineTest extends TestCase
{
    private const ORG = 'aaaaaaaa-1111-4111-8111-111111111111';

    /** @var list<string> */
    private array $log = [];

    private function spy(?string $recalledInside = null, bool $loseRace = false): GovernanceUnitOfWork
    {
        $log = &$this->log;

        return new class ($log, $recalledInside, $loseRace) implements GovernanceUnitOfWork {
            private bool $inside = false;

            public function __construct(private array &$log, private readonly ?string $recalledInside, private readonly bool $loseRace)
            {
            }

            public function recall(TenantId $organisation, IdempotencyKey $key): ?string
            {
                $this->log[] = $this->inside ? 'recall:inside' : 'recall:outside';

                return $this->inside ? $this->recalledInside : null;
            }

            public function decide(TenantId $organisation, \Closure $work): mixed
            {
                $this->log[] = 'decide:begin';
                $this->inside = true;
                try {
                    return $work();
                } finally {
                    $this->inside = false;
                    $this->log[] = 'decide:end';
                }
            }

            public function commit(TenantId $organisation, IdempotencyKey $key, string $fingerprint, Changes $changes, ?string $recordingEvidence): void
            {
                $this->log[] = $this->inside ? 'commit:inside' : 'commit:outside';
                if ($this->loseRace) {
                    throw new ConcurrentChange('gov_organs');
                }
            }
        };
    }

    private function authority(): RecordingAuthorityPort
    {
        $log = &$this->log;

        return new class ($log) implements RecordingAuthorityPort {
            public function __construct(private array &$log)
            {
            }

            public function check(RecordingRequest $request): RecordingAnswer
            {
                $this->log[] = 'authority';

                return RecordingAnswer::authorised('authority:registrar');
            }
        };
    }

    private function runCommand(GovernanceUnitOfWork $uow, \Closure $decision): \App\Contexts\Governance\Application\Organisational\GovernanceOutcome
    {
        $org = TenantId::fromString(self::ORG);
        $request = new RecordingRequest($org, PersonRef::fromString('P-7'), PositionId::fromString('registrar'), Day::of(200), RecordingAct::EstablishOrgan, IdempotencyKey::fromString('k-1'));

        return (new RecordingPipeline($uow, $this->authority()))->run($org, IdempotencyKey::fromString('k-1'), 'fp-1', $request, $decision);
    }

    public function test_recall_and_authority_outside_then_recall_decision_and_commit_inside_one_decision_transaction(): void
    {
        $outcome = $this->runCommand($this->spy(), function (): Changes {
            $this->log[] = 'decision-reads';

            return new Changes();
        });

        $this->assertSame(OutcomeKind::Recorded, $outcome->kind);
        $this->assertSame(['recall:outside', 'authority', 'decide:begin', 'recall:inside', 'decision-reads', 'commit:inside', 'decide:end'], $this->log);
    }

    public function test_a_same_key_recorded_meanwhile_is_a_replay_found_inside_and_nothing_is_decided_or_committed(): void
    {
        $outcome = $this->runCommand($this->spy(recalledInside: 'fp-1'), function (): Changes {
            $this->log[] = 'decision-reads';

            return new Changes();
        });

        $this->assertSame(OutcomeKind::Replayed, $outcome->kind);
        $this->assertNotContains('decision-reads', $this->log);
        $this->assertNotContains('commit:inside', $this->log);
    }

    public function test_a_same_key_with_another_fingerprint_recorded_meanwhile_keeps_the_established_refusal(): void
    {
        $outcome = $this->runCommand($this->spy(recalledInside: 'fp-OTHER'), static fn (): Changes => new Changes());

        $this->assertSame([OutcomeKind::Refused, ApplicationRefusal::IdempotencyKeyReused], [$outcome->kind, $outcome->refusal]);
    }

    public function test_a_refusal_or_rule_violation_inside_commits_nothing(): void
    {
        $refused = $this->runCommand($this->spy(), static fn (): ApplicationRefusal => ApplicationRefusal::UnknownOrgan);
        $violated = $this->runCommand($this->spy(), static function (): Changes {
            throw new GovernanceRuleViolation(Violation::OrganEnded);
        });

        $this->assertSame(ApplicationRefusal::UnknownOrgan, $refused->refusal);
        $this->assertSame(Violation::OrganEnded, $violated->violation);
        $this->assertNotContains('commit:inside', $this->log);
        $this->assertNotContains('commit:outside', $this->log);
    }

    public function test_a_lost_race_is_concurrent_change_and_a_retry_repeats_the_whole_decision_under_the_lock(): void
    {
        $reads = 0;
        $decision = function () use (&$reads): Changes {
            ++$reads;

            return new Changes();
        };

        $first = $this->runCommand($this->spy(loseRace: true), $decision);
        $retry = $this->runCommand($this->spy(), $decision);

        $this->assertSame(ApplicationRefusal::ConcurrentChange, $first->refusal);
        $this->assertSame(OutcomeKind::Recorded, $retry->kind);
        $this->assertSame(2, $reads, 'the retry re-ran the decision');
        $this->assertSame(2, count(array_keys($this->log, 'decide:begin')), 'each attempt decided under the lock');
    }
}
