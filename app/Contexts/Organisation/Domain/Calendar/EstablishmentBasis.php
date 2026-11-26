<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Calendar;

/**
 * PL-13 P1 (D-371): what the founding registrar's evidence establishes about the recorded date.
 *
 * - FoundingEstablished: the organisation was founded on that date.
 * - ExistenceEstablished: the organisation existed on that date (founded on or before it). Never shown as "founded".
 */
enum EstablishmentBasis: string
{
    case FoundingEstablished = 'founding-established';
    case ExistenceEstablished = 'existence-established';
}
