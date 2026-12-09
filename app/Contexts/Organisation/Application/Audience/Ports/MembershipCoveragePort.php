<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Audience\Ports;

use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-445 K-4a.1 (plan Rev 2.2 §5; D-210, D-536, D-539): what Organisation needs from Membership to build its
 * audience — each person's coverage as Membership states it at τ. Membership owns standing (D-103); Organisation only
 * reads it, through this port, whose one adapter calls Membership's published C2 `CoverageKnownAt`.
 *
 * - At most MAX_REFS references per call (C2 pages at the same size; more is a caller error, `\InvalidArgumentException`).
 *   A caller that needs more pages with the SAME τ.
 * - The reading is complete (one item per reference, in the order asked) or refused; a refusal is never "no members".
 * - Anything else (routing, the ledger's closing step, the database) propagates unconverted.
 */
interface MembershipCoveragePort
{
    public const MAX_REFS = 1_000;

    /** @param list<IssuedPersonRef> $refs */
    public function byPersonRefs(TenantId $organisation, array $refs, Instant $tau): MembershipCoverageReading;
}
