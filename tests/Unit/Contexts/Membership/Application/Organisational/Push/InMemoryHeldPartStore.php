<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Membership\Application\Organisational\Push;

use App\Contexts\Membership\Application\Organisational\Ports\HeldPartStorePort;
use App\Contexts\Membership\Application\Organisational\Push\HeldPart;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** PBDIGIT-354 S2-6b (D-246): held parts in memory; insert-only, one per (organisation, part), as the table. */
final class InMemoryHeldPartStore implements HeldPartStorePort
{
    /** @var array<string, HeldPart> */
    public array $rows = [];

    public function hold(TenantId $tenant, HeldPart $held): void
    {
        $this->rows[$tenant->value() . '|' . $held->part->partId] ??= $held;
    }

    public function find(TenantId $tenant, string $partId): ?HeldPart
    {
        return $this->rows[$tenant->value() . '|' . $partId] ?? null;
    }
}
