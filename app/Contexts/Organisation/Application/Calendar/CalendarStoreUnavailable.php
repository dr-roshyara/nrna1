<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar;

/** PL-13 P1: a calendar store cannot be read or written. Distinct from "not found" and from a conflict (plan v4.1 §4.3, F-4). */
final class CalendarStoreUnavailable extends \RuntimeException
{
}
