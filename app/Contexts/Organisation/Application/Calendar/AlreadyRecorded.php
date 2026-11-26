<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar;

/** PL-13 P1: established existence is already recorded for the organisation; nothing was overwritten (plan v4.1 §4.3, F-1; D-378). */
final class AlreadyRecorded extends \RuntimeException
{
}
