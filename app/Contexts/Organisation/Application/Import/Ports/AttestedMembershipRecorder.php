<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 5, slice 5.2 (PBDIGIT-433; plan Rev 1.4.1 §C.4; D-494): Organisation's port for recording one attested row
 * as a membership fact through Membership's S-4. Membership owns the fact; Organisation only sends the frozen intent.
 * - `fingerprintOf` is S-4's own command fingerprint of the intent **for that organisation** (D-494 (1): S-4 hashes the
 *   tenant). It is frozen into the intent at c0 and asserted equal before every send (§C.2 step c).
 * - `record` sends the intent exactly once per call. It is **never called inside a transaction** (Governance's C-2
 *   refuses to run inside one) and catches nothing: every exception propagates for the executor to classify.
 * - **A passed pre-check is never authority:** S-4 evaluates `record-attested-membership` on the recording date (C-2).
 */
interface AttestedMembershipRecorder
{
    public function fingerprintOf(TenantId $organisation, RowIntent $intent): string;

    public function record(TenantId $organisation, RowIntent $intent): RecorderAnswer;
}
