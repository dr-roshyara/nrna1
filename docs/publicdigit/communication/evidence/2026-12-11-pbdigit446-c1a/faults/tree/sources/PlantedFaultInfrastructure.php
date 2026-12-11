<?php

declare(strict_types=1);

namespace App\Contexts\Communication\Infrastructure;

use App\Models\User;

final class PlantedFaultInfrastructure
{
    public function organisation(): ?int
    {
        return \current_organisation_id();
    }
}
