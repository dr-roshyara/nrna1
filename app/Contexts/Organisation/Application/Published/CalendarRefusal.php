<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/**
 * PL-13 published language (plan v4.1 §6): why the organisation calendar gives no answer. There is never a fallback.
 *
 * - NotEstablished: the fact is not recorded for this organisation.
 * - BeforeCalendar: the instant is before the organisation's first time zone was established (D-374).
 * - Unavailable: the answer cannot be produced now: the store or clock could not be read, or the stored zone or date
 *   is not usable with the installed zone rules; an operator must look. (Widened by PL-13 P2, a named change to this
 *   published contract, plan Rev 2.3 §3 P2, N-5: one value, not a new dimension — every consumer reacts the same way,
 *   undetermined, never a default.)
 *
 * PL-13 O-1 (PBDIGIT-448, a named additive change): `OrganisationNowAnswer` uses this vocabulary unchanged —
 * `NotEstablished` (no stored time zone; the clock is not read) and `Unavailable`; `now()` never answers `BeforeCalendar`.
 */
enum CalendarRefusal: string
{
    case NotEstablished = 'not-established';
    case BeforeCalendar = 'before-calendar';
    case Unavailable = 'unavailable';
}
