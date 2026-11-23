<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/**
 * S3-1d-1: whether a Governance query may answer from the knowledge it reads (D-216 G-Q1; D-357).
 * - Closed: the boundary covers the question; the current state is the knowledge as at it.
 * - NotClosed: the boundary does not reach the question (busy head, clock regression, never closed, τ beyond it).
 *   Each query then gives its own indeterminate answer: AuthorityCheck Unknown, T-1 Refused, K-7 refused (G-Q1 (c)).
 * - HistoryNotKept: an earlier knowledge state was asked; Governance stores current state only (D-357, Q-S3D-2 = A).
 */
enum KnowledgeState: string
{
    case Closed = 'closed';
    case NotClosed = 'boundary-not-closed';
    case HistoryNotKept = 'history-not-kept';
}
