<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/**
 * PL-13 published language (plan v4.1 §6): why the organisation calendar gives no answer. There is never a fallback.
 *
 * - NotEstablished: the fact is not recorded for this organisation.
 * - BeforeCalendar: the instant is before the organisation's first time zone was established (D-374).
 * - Unavailable: the store could not be read.
 */
enum CalendarRefusal: string
{
    case NotEstablished = 'not-established';
    case BeforeCalendar = 'before-calendar';
    case Unavailable = 'unavailable';
}
