<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/** PBDIGIT-354 S2-6 (D-257): what a Governance part asks of Membership. */
enum PushedPartKind: string
{
    case Exclusion = 'exclusion';
    case Annulment = 'annulment';
    case Renewal = 'renewal';
}
