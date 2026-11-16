<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval;

/** PBDIGIT-359: the policy's answer for a whole pending set: approved only with no violation at all. */
final class Verdict
{
    /** @param list<Violation> $violations */
    public function __construct(private readonly array $violations)
    {
    }

    public function isApproved(): bool
    {
        return $this->violations === [];
    }

    /** @return list<Violation> */
    public function violations(): array
    {
        return $this->violations;
    }
}
