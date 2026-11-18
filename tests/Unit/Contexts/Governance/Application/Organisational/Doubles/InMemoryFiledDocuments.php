<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational\Doubles;

use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

final class InMemoryFiledDocuments implements FiledDocuments
{
    /** @var array<string, true> */
    private array $filed = [];

    public function file(TenantId $organisation, string $documentRef): void
    {
        $this->filed[$organisation->value() . '|' . $documentRef] = true;
    }

    public function isFiled(TenantId $organisation, string $documentRef): bool
    {
        return isset($this->filed[$organisation->value() . '|' . $documentRef]);
    }
}
