<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\TimePoint;

/**
 * PBDIGIT-354 S2-6 (D-257 contract v1): Membership's own view of a Governance part, already parsed and validated by
 * the inbound adapter. No Governance class reaches Membership. `partId` is the business identity; the content
 * fingerprint distinguishes a redelivery (same) from a conflicting duplicate (different).
 *
 * A part is FUTURE exactly when its effective date is after its decision date (D-205 (3): a fact never takes effect
 * after its decision date); it is then held (D-246, S2-6b), not applied now.
 */
final readonly class PushedPart
{
    private function __construct(
        public string $organisationId,
        public string $partId,
        public string $resolutionId,
        public PushedPartKind $kind,
        public TimePoint $decisionDate,
        public TimePoint $effectiveDate,
        public Instant $adoptedAt,
        public string $organRef,
        public string $sittingRef,
        public PushedCompetence $competence,
        public string $contentFingerprint,
        public ?string $personRef = null,
        public ?string $periodRef = null,
        public ?string $targetPartId = null,
        public ?string $targetFactRef = null,
        public ?PushedRemedy $remedy = null,
        public ?string $targetPersonRef = null,
        /** @var list<PushedRenewalItem> S2-6c: a renewal's items, in order */
        public array $items = [],
        public ?PushedGroup $group = null,
    ) {
        foreach (['organisationId' => $organisationId, 'partId' => $partId, 'resolutionId' => $resolutionId, 'organRef' => $organRef,
            'sittingRef' => $sittingRef, 'contentFingerprint' => $contentFingerprint] as $field => $value) {
            if (trim($value) === '') {
                throw new \InvalidArgumentException("A pushed part needs {$field}.");
            }
        }
    }

    public static function exclusion(string $organisationId, string $partId, string $resolutionId, TimePoint $decisionDate, TimePoint $effectiveDate, Instant $adoptedAt,
        string $organRef, string $sittingRef, PushedCompetence $competence, string $personRef, string $periodRef, string $contentFingerprint): self
    {
        if (trim($personRef) === '' || trim($periodRef) === '') {
            throw new \InvalidArgumentException('An exclusion names the person and the period.');
        }

        return new self($organisationId, $partId, $resolutionId, PushedPartKind::Exclusion, $decisionDate, $effectiveDate, $adoptedAt, $organRef, $sittingRef,
            $competence, $contentFingerprint, personRef: $personRef, periodRef: $periodRef);
    }

    /**
     * D-258: exactly one target, by part (a pushed decision) or by Membership fact reference (an act recorded in
     * Membership). D-262: a fact reference names its PERSON too ({personRef, factRef}): one membership record per person
     * per organisation, fact ids unique within it, so exactly one fact. A bare fact reference is still read (legacy
     * shape, fail-closed when several members hold the id). A person reference never comes without a fact reference.
     */
    public static function annulment(string $organisationId, string $partId, string $resolutionId, TimePoint $decisionDate, TimePoint $effectiveDate, Instant $adoptedAt,
        string $organRef, string $sittingRef, PushedCompetence $competence, ?string $targetPartId, ?string $targetFactRef, ?PushedRemedy $remedy, string $contentFingerprint,
        ?string $targetPersonRef = null): self
    {
        $hasFact = $targetFactRef !== null && trim($targetFactRef) !== '';
        if (($targetPartId === null || trim($targetPartId) === '') === !$hasFact) {
            throw new \InvalidArgumentException('An annulment names exactly one target: a part or a fact reference.');
        }
        if ($targetPersonRef !== null && (trim($targetPersonRef) === '' || !$hasFact)) {
            throw new \InvalidArgumentException('A person reference names the record of a fact reference; it never comes alone or with a part (D-262).');
        }

        return new self($organisationId, $partId, $resolutionId, PushedPartKind::Annulment, $decisionDate, $effectiveDate, $adoptedAt, $organRef, $sittingRef,
            $competence, $contentFingerprint, targetPartId: $targetPartId, targetFactRef: $targetFactRef, remedy: $remedy, targetPersonRef: $targetPersonRef);
    }

    /** S2-6c carries the items and the group; S2-6a only recognises the kind. */
    /**
     * S2-6c (contract §4): without a group exactly one item; with a group exactly `size` items (the whole group travels
     * as one part).
     *
     * @param list<PushedRenewalItem> $items
     */
    public static function renewal(string $organisationId, string $partId, string $resolutionId, TimePoint $decisionDate, TimePoint $effectiveDate, Instant $adoptedAt,
        string $organRef, string $sittingRef, PushedCompetence $competence, string $contentFingerprint, array $items, ?PushedGroup $group = null): self
    {
        if (!array_is_list($items) || $items === [] || array_filter($items, static fn ($i): bool => !$i instanceof PushedRenewalItem) !== []) {
            throw new \InvalidArgumentException('A renewal carries a list of items.');
        }
        if ($group === null ? count($items) !== 1 : count($items) !== $group->size) {
            throw new \InvalidArgumentException('An ungrouped renewal has one item; a group carries all of its items.');
        }

        return new self($organisationId, $partId, $resolutionId, PushedPartKind::Renewal, $decisionDate, $effectiveDate, $adoptedAt, $organRef, $sittingRef,
            $competence, $contentFingerprint, items: $items, group: $group);
    }

    /** S2-6c (contract §5): the fact id of item $n (from 1) of a renewal part. */
    public function itemFactId(int $n): string
    {
        if ($n < 1 || $n > count($this->items)) {
            throw new \OutOfRangeException("Part {$this->partId} has no item {$n}.");
        }

        return 'gov:' . $this->partId . '#' . $n;
    }

    public function isFuture(): bool
    {
        return $this->decisionDate->isBefore($this->effectiveDate);
    }

    /** the command key: the part's identity in Membership's idempotency table (committed with the fact) */
    public function idempotencyKey(): string
    {
        return 'pushed-part:' . $this->partId;
    }

    /** the fact a part produces: derived from its identity, so a redelivery also meets the kernel's DuplicateFactId */
    public function factId(): string
    {
        return 'gov:' . $this->partId;
    }
}
