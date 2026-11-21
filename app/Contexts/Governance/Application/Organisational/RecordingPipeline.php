<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\AnswerKind;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\ConcurrentChange;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAuthorityPort;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingRequest;
use App\Contexts\Governance\Domain\Organisational\GovernanceRuleViolation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * Governance S3-1b (D-297): the one path every command takes.
 * 1. **Idempotency:** a known key with the same fingerprint is a replay (no question, no effect); with another fingerprint it is refused.
 * 2. **Recording authority** (when the command is a registrar's recording): asked through the port, on every attempt.
 *    AuthorityCheck answers it in S3-1d (GTS §5). `Refused` refuses; `Undetermined` waits (D-291). Nothing is inferred
 *    from a role, hierarchy or ownership (D-167, D-291).
 * 3. **The domain decides:** a `GovernanceRuleViolation` is a refusal naming the rule.
 * 4. **One commit** of all changed aggregates, their events and the authority evidence (the two-layer basis, D-159).
 * A refusal is not remembered: a retry with the same key is evaluated again.
 */
final readonly class RecordingPipeline
{
    public function __construct(private GovernanceUnitOfWork $unitOfWork, private ?RecordingAuthorityPort $authority = null)
    {
    }

    /** @param \Closure(): (Changes|ApplicationRefusal|GovernanceOutcome) $decide */
    public function run(TenantId $organisation, IdempotencyKey $key, string $fingerprint, ?RecordingRequest $request, \Closure $decide): GovernanceOutcome
    {
        $known = $this->unitOfWork->recall($organisation, $key);
        if ($known !== null) {
            return $known === $fingerprint ? GovernanceOutcome::replayed() : GovernanceOutcome::refused(ApplicationRefusal::IdempotencyKeyReused);
        }
        $evidence = null;
        if ($request !== null) {
            $answer = ($this->authority ?? throw new \LogicException('A recording command needs the recording-authority port.'))->check($request);
            if ($answer->kind === AnswerKind::Undetermined) {
                return GovernanceOutcome::waiting($answer->detail);
            }
            if ($answer->kind === AnswerKind::Refused) {
                return GovernanceOutcome::refused(ApplicationRefusal::RecordingNotAuthorised, $answer->detail);
            }
            $evidence = $answer->detail;
        }
        // S3-1c Amendment 1 (F-01, A2): the decision's reads and its commit run in ONE transaction, under the
        // organisation's DecisionLog head lock. The authority question above stays outside: no lock is held while
        // another context answers. A refusal or a violation inside rolls everything back.
        return $this->unitOfWork->decide($organisation, function () use ($organisation, $key, $fingerprint, $decide, $evidence): GovernanceOutcome {
            $known = $this->unitOfWork->recall($organisation, $key);   // again, under the lock: a same-key command may have won
            if ($known !== null) {
                return $known === $fingerprint ? GovernanceOutcome::replayed() : GovernanceOutcome::refused(ApplicationRefusal::IdempotencyKeyReused);
            }
            try {
                $result = $decide();
            } catch (GovernanceRuleViolation $violation) {
                return GovernanceOutcome::refusedByRule($violation->violation);
            }
            if ($result instanceof ApplicationRefusal) {
                return GovernanceOutcome::refused($result);
            }
            if ($result instanceof GovernanceOutcome) {
                return $result;
            }
            try {
                $this->unitOfWork->commit($organisation, $key, $fingerprint, $result, $evidence);
            } catch (ConcurrentChange) {
                // a lost race on a version or a unique key: rolled back; nothing recorded; a retry decides again
                return GovernanceOutcome::refused(ApplicationRefusal::ConcurrentChange);
            }

            return GovernanceOutcome::recorded($result->events);
        });
    }
}
