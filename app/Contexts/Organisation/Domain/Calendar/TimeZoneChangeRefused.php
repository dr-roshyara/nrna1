<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Calendar;

/** PL-13 P1 (D-379): a later time-zone setting that is back-dated, out of order or without a reason. */
final class TimeZoneChangeRefused extends \DomainException
{
}
