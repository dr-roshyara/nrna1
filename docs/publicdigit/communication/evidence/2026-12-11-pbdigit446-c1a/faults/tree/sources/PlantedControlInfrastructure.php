<?php

declare(strict_types=1);

namespace App\Contexts\Communication\Infrastructure;

use App\Contexts\Communication\Domain\Newsletter\PlantedControlDomain;

final class PlantedControlInfrastructure
{
    public function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now');
    }
}
