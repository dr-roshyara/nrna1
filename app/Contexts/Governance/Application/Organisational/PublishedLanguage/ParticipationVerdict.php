<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * S3-1d G-1 (PBDIGIT-447; D-368 F5; plan Rev 2.8 §4 G-1b): the explicit verdict of Governance's K-7 participation
 * answer — `answered` (a rule, for the day asked) or `refused` (no rule; a reason and the day asked).
 */
enum ParticipationVerdict: string
{
    case Answered = 'answered';
    case Refused = 'refused';
}
