<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/**
 * S3-1d-1: what one close-then-read observed, in epoch microseconds of the organisation database's clock.
 * `requestedAt`: the clock when the question arrived (read before closing). `closedThrough`: the committed boundary
 * after the close (null: never closed). Facts only; KnowledgeBoundaryQuery decides what they mean.
 */
final readonly class BoundaryReading
{
    public function __construct(public int $requestedAt, public ?int $closedThrough)
    {
    }
}
