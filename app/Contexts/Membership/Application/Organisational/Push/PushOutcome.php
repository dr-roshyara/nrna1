<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/**
 * PBDIGIT-354 S2-6 (D-248): the outcome of one part, recorded in the organisation's own database.
 * FINAL: `applied`, and `inapplicable` for every reason but one. NOT final:
 * - `inapplicable(target-not-yet-applied)` (D-247: Governance re-sends after the target applies; a redelivery decides
 *   again);
 * - `conflicting-duplicate` (recorded beside the first outcome, which stands).
 */
final readonly class PushOutcome
{
    public const TARGET_NOT_YET_APPLIED = 'target-not-yet-applied';

    /** @param list<string> $factIds */
    private function __construct(public PushOutcomeStatus $status, public ?string $reason, public ?string $memberId, public array $factIds)
    {
    }

    /** @param list<string> $factIds */
    public static function applied(string $memberId, array $factIds): self
    {
        return new self(PushOutcomeStatus::Applied, null, $memberId, $factIds);
    }

    public static function inapplicable(string $reason): self
    {
        return new self(PushOutcomeStatus::Inapplicable, $reason, null, []);
    }

    /** S2-6b (D-246): held outside the ledger, waiting for its date; non-final. */
    public static function held(string $memberId): self
    {
        return new self(PushOutcomeStatus::Held, null, $memberId, []);
    }

    /** S2-6b (D-259, D-272): a held part set aside before its date; final; the reason names the cancelling part. */
    public static function cancelled(string $memberId, string $byPartId): self
    {
        return new self(PushOutcomeStatus::Cancelled, $byPartId, $memberId, []);
    }

    public static function conflictingDuplicate(): self
    {
        return new self(PushOutcomeStatus::ConflictingDuplicate, null, null, []);
    }

    /** @param list<string> $factIds for rehydration by a store */
    public static function of(PushOutcomeStatus $status, ?string $reason, ?string $memberId, array $factIds): self
    {
        return new self($status, $reason, $memberId, $factIds);
    }

    public function isFinal(): bool
    {
        return $this->status === PushOutcomeStatus::Applied
            || $this->status === PushOutcomeStatus::Cancelled
            ||($this->status === PushOutcomeStatus::Inapplicable && $this->reason !== self::TARGET_NOT_YET_APPLIED);
    }
}
