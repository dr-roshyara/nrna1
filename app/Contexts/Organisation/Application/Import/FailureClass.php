<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

/** S-5 Step 3.3 (D-460 F4): the run's treatment of an exception (plan Rev 2.1 §6.2, §7). */
enum FailureClass: string
{
    /** An allow-listed transient database error: the row may wait; the run continues (it can write only while it still owns the lock). */
    case Transient = 'transient';
    /** The run no longer owns its lock: it stops writing; never waiting, never success. */
    case LockLost = 'lock-lost';
    /** Everything else: the run fails (fail closed). */
    case Fatal = 'fatal';
}
