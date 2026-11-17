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

    /**
     * @param list<string> $factIds the facts of $memberId (single-member outcomes)
     * @param list<FactRef> $spread S2-6c: the (record, fact) pairs of a MULTI-member `applied` outcome ($memberId null)
     */
    private function __construct(public PushOutcomeStatus $status, public ?string $reason, public ?string $memberId, public array $factIds, public array $spread = [])
    {
    }

    /**
     * S2-6c: an `applied` outcome over one or more records (a renewal, a grouped renewal, D-273's annulment of one).
     * One record keeps the single shape (`memberId` + `factIds`); several records name every pair.
     *
     * @param list<FactRef> $facts
     */
    public static function appliedTo(array $facts): self
    {
        if ($facts === []) {
            throw new \InvalidArgumentException('An applied outcome names its facts.');
        }
        $members = array_values(array_unique(array_map(static fn (FactRef $f): string => $f->memberId, $facts)));
        if (count($members) === 1) {
            return new self(PushOutcomeStatus::Applied, null, $members[0], array_map(static fn (FactRef $f): string => $f->factId, $facts));
        }

        return new self(PushOutcomeStatus::Applied, null, null, array_map(static fn (FactRef $f): string => $f->factId, $facts), $facts);
    }

    /** @return list<FactRef> every (record, fact) this outcome names, whatever its shape */
    public function factRefs(): array
    {
        if ($this->spread !== []) {
            return $this->spread;
        }

        return $this->memberId === null ? [] : array_map(fn (string $f): FactRef => new FactRef((string) $this->memberId, $f), $this->factIds);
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

    /**
     * @param list<string> $factIds for rehydration by a store
     * @param list<FactRef> $spread a multi-member `applied` outcome's pairs
     */
    public static function of(PushOutcomeStatus $status, ?string $reason, ?string $memberId, array $factIds, array $spread = []): self
    {
        return new self($status, $reason, $memberId, $factIds, $spread);
    }

    public function isFinal(): bool
    {
        return $this->status === PushOutcomeStatus::Applied
            || $this->status === PushOutcomeStatus::Cancelled
            ||($this->status === PushOutcomeStatus::Inapplicable && $this->reason !== self::TARGET_NOT_YET_APPLIED);
    }
}
