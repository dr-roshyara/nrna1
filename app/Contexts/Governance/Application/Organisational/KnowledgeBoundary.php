<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/**
 * S3-1d-1: the answer of KnowledgeBoundaryQuery. `closedThrough` (epoch microseconds) is the boundary that was read,
 * reported in every state; only `Closed` allows a Governance query to give a business answer (G-Q1 (d): never a
 * negative answer from incomplete knowledge).
 */
final readonly class KnowledgeBoundary
{
    private function __construct(public KnowledgeState $state, public ?int $closedThrough)
    {
    }

    public static function closed(int $closedThrough): self
    {
        return new self(KnowledgeState::Closed, $closedThrough);
    }

    public static function notClosed(?int $storedBoundary): self
    {
        return new self(KnowledgeState::NotClosed, $storedBoundary);
    }

    public static function historyNotKept(?int $boundary): self
    {
        return new self(KnowledgeState::HistoryNotKept, $boundary);
    }

    public function isClosed(): bool
    {
        return $this->state === KnowledgeState::Closed;
    }
}
