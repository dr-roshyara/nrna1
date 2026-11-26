<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar;

/**
 * PL-13 P1 (plan v4.1 §5; F-4, F-5): the one explicit outcome of a calendar command. `Unavailable` is distinct from
 * every refusal. EP-01 has no idempotency key: an identical retry after success is refused as AlreadyEstablished /
 * AlreadyRecorded (explicit EP-01 behaviour, not a domain rule).
 */
enum CalendarCommandOutcome: string
{
    case Recorded = 'recorded';
    case NotAuthorised = 'not-authorised';
    case InvalidShape = 'invalid-shape';
    case UnknownZone = 'unknown-zone';
    case AlreadyEstablished = 'already-established';
    case AlreadyRecorded = 'already-recorded';
    case Unavailable = 'unavailable';
}
