<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar\Ports;

/** PL-13 P1 (D-376): the acts `CalendarAuthority` is asked about. Internal vocabulary, revisable. */
enum CalendarAct: string
{
    case EstablishTimeZone = 'establish-time-zone';
    case RecordEstablishedExistence = 'record-established-existence';
}
