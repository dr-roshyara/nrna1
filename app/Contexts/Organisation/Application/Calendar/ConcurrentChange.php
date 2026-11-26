<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar;

/** PL-13 P1: a time-zone write lost against a concurrent writer: "create" when one exists, or a stale version (plan v4.1 §4.3, F-1). */
final class ConcurrentChange extends \RuntimeException
{
}
