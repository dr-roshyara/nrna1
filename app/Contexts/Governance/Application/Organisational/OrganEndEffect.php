<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\PositionRepository;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * D-145 across aggregates: when a command ends an organ, its offices and their terms end with it, **in the same commit**.
 * An organ that did not end (e.g. a joint committee detached from one of its units by a resolution, D-296) changes nothing else.
 */
final readonly class OrganEndEffect
{
    public function __construct(private PositionRepository $positions)
    {
    }

    public function changes(TenantId $organisation, Organ $organ): Changes
    {
        $events = $organ->releaseEvents();
        $changed = [];
        $endedOn = $organ->endedOn();
        if ($endedOn !== null) {
            foreach ($this->positions->positionsOfOrgan($organisation, $organ->id()) as $position) {
                if ($position->isAbolishedAt($endedOn)) {
                    continue;
                }
                $position->organEnded($organ);
                $changed[] = $position;
                array_push($events, ...$position->releaseEvents());
            }
        }

        return new Changes(organs: [$organ], positions: $changed, events: $events);
    }
}
