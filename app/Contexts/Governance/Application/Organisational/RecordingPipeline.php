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
            // S3-1c (F-1): another command won the race; the commit was rolled back. Nothing recorded; a retry is evaluated again.
            return GovernanceOutcome::refused(ApplicationRefusal::ConcurrentChange);
        }

        return GovernanceOutcome::recorded($result->events);
    }
}
