<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

enum OutcomeKind: string
{
    case Recorded = 'recorded';
    case Replayed = 'replayed';
    case Refused = 'refused';
    /** D-291: the recording authority is `Undetermined`; nothing is recorded, and the act waits. */
    case Waiting = 'waiting';
}
