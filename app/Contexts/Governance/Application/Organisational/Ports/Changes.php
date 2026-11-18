<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\Resolution;

/** What one command changed: the aggregates to store and the events they raised, committed together. */
final readonly class Changes
{
    /**
     * @param list<Organ> $organs
     * @param list<Position> $positions
     * @param list<Resolution> $resolutions
     * @param list<object> $events
     */
    public function __construct(
        public array $organs = [],
        public array $positions = [],
        public array $resolutions = [],
        public ?FoundingRegistrar $foundingRegistrar = null,
        public array $events = [],
    ) {
    }
}
