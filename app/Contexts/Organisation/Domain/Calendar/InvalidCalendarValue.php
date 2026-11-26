<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Calendar;

/** PL-13 P1: a calendar value whose shape is invalid (an impossible date, an empty id or reference, …). */
final class InvalidCalendarValue extends \DomainException
{
}
