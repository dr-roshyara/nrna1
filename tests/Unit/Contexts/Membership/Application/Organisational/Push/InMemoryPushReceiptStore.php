<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Membership\Application\Organisational\Push;

use App\Contexts\Membership\Application\Organisational\Ports\PushReceiptStorePort;
use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** In-memory PushReceiptStorePort for the S2-6a unit tests: append-only rows, the same reading rules as PostgreSQL. */
final class InMemoryPushReceiptStore implements PushReceiptStorePort
{
    /** @var list<PushReceipt> */
    public array $rows = [];
    /** @var list<string> */
    private array $tenants = [];

    public function record(TenantId $tenant, PushReceipt $receipt): void
    {
        if ($receipt->outcome->isFinal() && $this->outcomeOf($tenant, $receipt->partId) !== null) {
            return;   // one final outcome per part: the first stands (the database's partial unique index)
        }
        $this->rows[] = $receipt;
        $this->tenants[] = $tenant->value();
    }

    public function outcomeOf(TenantId $tenant, string $partId): ?PushReceipt
    {
        foreach ($this->rows as $i => $row) {
            if ($this->tenants[$i] === $tenant->value() && $row->partId === $partId && $row->outcome->isFinal()) {
                return $row;
            }
        }

        return null;
    }
}
