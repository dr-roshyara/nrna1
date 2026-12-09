<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Application\Import\FailureClass;

/**
 * S-5 Step 3.3 (D-460 F4; plan Rev 2.1 §6.2 "Exception policy", S5V-1): how a run treats an exception. FAIL CLOSED by
 * default; only the plan's allow-list of transient database errors is Transient. The SQLSTATE lives in Infrastructure.
 */
interface FailureClassifier
{
    public function classify(\Throwable $failure): FailureClass;
}
