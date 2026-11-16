<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Adapters\Governance;

/**
 * PBDIGIT-354 S2-6a: a `governance.membership-part` event delivered by the organisation's outbox relay (platform guide
 * 09), in that organisation's context. It carries the raw payload: parsing happens in the listener, so that a part
 * which cannot be read is RECORDED as inapplicable instead of failing the delivery.
 */
final readonly class GovernanceMembershipPartDelivered
{
    /** @param array<string, mixed> $payload */
    public function __construct(public array $payload)
    {
    }
}
