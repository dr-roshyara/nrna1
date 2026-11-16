<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Adapters\Governance;

use App\Contexts\Shared\Infrastructure\Outbox\EventHydrator;

/**
 * PBDIGIT-354 S2-6a (D-257): the hydrator of `governance.membership-part`.
 * INTERIM OWNERSHIP (recorded deviation): the convention is that the PRODUCER registers the hydrators of its events
 * (Blueprint Push B §6). Governance S3, the producer, does not exist yet, so the consumer registers it so that S2-6
 * can be proved through the real relay. When Governance S3 produces the event, the registration moves to Governance.
 */
final class GovernanceMembershipPartHydrator implements EventHydrator
{
    public const EVENT_TYPE = 'governance.membership-part';

    public function eventType(): string
    {
        return self::EVENT_TYPE;
    }

    public function hydrate(array $payload): object
    {
        return new GovernanceMembershipPartDelivered($payload);
    }
}
