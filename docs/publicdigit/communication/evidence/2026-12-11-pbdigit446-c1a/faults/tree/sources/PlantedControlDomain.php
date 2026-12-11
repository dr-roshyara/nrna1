<?php

declare(strict_types=1);

namespace App\Contexts\Communication\Domain\Newsletter;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

final class PlantedControlDomain
{
    public function length(string $s, TenantId $t): int
    {
        return mb_strlen(sprintf('%s', $s), 'UTF-8') + strlen($s);
    }
}
