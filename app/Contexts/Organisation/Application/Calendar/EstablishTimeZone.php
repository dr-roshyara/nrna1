<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar;

use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** PL-13 P1 command (plan v4.1 §5): establish an organisation's first time zone. It carries NO instant (D-374). */
final readonly class EstablishTimeZone
{
    public function __construct(public TenantId $organisation, public ActorId $actor, public string $zoneId)
    {
    }
}
