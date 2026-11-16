<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Adapters\Governance;

use App\Contexts\Membership\Application\Organisational\Push\ApplyPushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedPart;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\Log;

/**
 * PBDIGIT-354 S2-6a: the inbound adapter, Membership's anti-corruption layer towards Governance (with
 * GovernanceMembershipPartPayload). Listens for a delivered `governance.membership-part` (in the organisation's
 * context, from its own outbox relay), parses it, and applies or rejects it through ApplyPushedPart.
 * - Business outcomes (applied, inapplicable, conflicting duplicate) return normally: the relay marks the row completed.
 * - Anything thrown (unidentifiable, another organisation, a technical failure, an S2-6a interim deferral) fails the
 *   delivery: the relay retries, then marks it `failed` for operators. The routed adapters refuse any organisation
 *   other than the routed one, a second guard after ISO-9.
 */
final class ApplyDeliveredGovernancePart
{
    public function __construct(private readonly ApplyPushedPart $useCase)
    {
    }

    public function handle(GovernanceMembershipPartDelivered $event): void
    {
        $part = GovernanceMembershipPartPayload::parse($event->payload);
        $tenant = TenantId::fromString($part->organisationId);
        $outcome = $part instanceof PushedPart ? $this->useCase->apply($tenant, $part) : $this->useCase->reject($tenant, $part);
        Log::info('membership.push.outcome', ['organisation_id' => $part->organisationId, 'part_id' => $part->partId,
            'status' => $outcome->status->value, 'reason' => $outcome->reason]);
    }
}
