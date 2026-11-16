<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/**
 * S2-6a interim (contract §9): a future part (D-246, S2-6b) or a renewal (S2-6c) is not decided yet. It is a TECHNICAL
 * deferral: nothing is recorded, the relay retries. No producer exists before Governance S3, and S2-6b / c land first.
 */
final class PushedPartNotYetSupported extends \RuntimeException
{
}
