<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

/** S-5 Step 3.3 (D-460): what releasing the run lock verifiably did. A release is never assumed. */
enum LockRelease: string
{
    /** PostgreSQL confirmed: this session held the lock and has released it. */
    case Released = 'released';
    /** PostgreSQL answered that this session did not hold it (lost earlier, e.g. with its session); nothing released. */
    case NotHeld = 'not-held';
    /** The release could not be verified, so the session was closed: PostgreSQL releases every lock of an ended session. */
    case SessionEnded = 'session-ended';
}
