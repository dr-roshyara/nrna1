<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/** S2-6 (contract §4.2): a technical failure (concurrency, record time). Nothing is recorded; the relay retries the delivery. */
final class TransientPushFailure extends \RuntimeException
{
}
