<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

/**
 * S-5 Step 3.3 (D-460 F5): the executing backend does not (or can no longer be shown to) own the run's lock. Nothing
 * protected ran. Never waiting, never success: the run stops writing; its `running` row is marked `interrupted` by the
 * next run that takes the lock (plan Rev 2.1 §6.2, §7 "a process crash").
 */
final class ImportLockLost extends \RuntimeException
{
}
