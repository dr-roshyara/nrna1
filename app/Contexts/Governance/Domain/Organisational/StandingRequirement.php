<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * S3-1d-4 (D-161, D-168): the Membership standing a participation rule requires for an act. Governance states the
 * requirement only; Membership reports the standing (C1/C2 `inForce`, `suspended`) and the consumer applies it.
 */
enum StandingRequirement: string
{
    /** in force and not suspended ("in good standing", D-161) */
    case InForceAndNotSuspended = 'in-force-and-not-suspended';
    /** any membership where the person belongs, including lapsed and suspended (D-161: they can still read) */
    case Belonging = 'belonging';
}
