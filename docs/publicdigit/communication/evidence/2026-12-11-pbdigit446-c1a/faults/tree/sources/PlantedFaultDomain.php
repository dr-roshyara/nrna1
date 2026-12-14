<?php

declare(strict_types=1);

namespace App\Contexts\Communication\Domain\Newsletter;

final class PlantedFaultDomain
{
    public function at(): int
    {
        $c = new \Carbon\Carbon();

        return time();
    }
}
