<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\UnitsAsAt;
use App\Contexts\Governance\Domain\Organisational\ActiveUnits;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Organisation\Application\Published\RootUnitIdentity;
use App\Contexts\Platform\Application\Published\RoutedOrganisation;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1c step 6 (D-276 A′, D-280; ORG-03 interim): Organisation's answer "which units are active on this day", until
 * Organisation S4 exists: **only the organisation's root unit**, with the identity Organisation's published language
 * derives (RootUnitIdentity). Passes UnitsAsAtContractTestCase, as S4's adapter will.
 *
 * - Answers only for the current routed organisation that the registry routes now (Platform's published
 *   RoutedOrganisation); any other organisation is refused (NotTheRoutedOrganisation).
 * - **Explicit limitations:** no other unit (attaching one is impossible until S4); days before the organisation's
 *   registration are NOT refused yet, because no Day ↔ calendar mapping exists (PL-13, blocked by S4). **D-336:** deferred
 *   to Organisation S4, which must supply the mapping and implement and verify the refusal; the requirement (plan D-278
 *   §7a) stands. Do not add a date mapping here. Not Organisation integration.
 */
final class InterimRootUnitsAsAt implements UnitsAsAt
{
    public function __construct(private readonly RoutedOrganisation $routed)
    {
    }

    public function asAt(TenantId $organisation, Day $day): ActiveUnits
    {
        if (!$this->routed->isRegistryRouted($organisation)) {
            throw new NotTheRoutedOrganisation('Units are answered only for the organisation this operation is routed to.');
        }

        return ActiveUnits::asAt($organisation, $day, UnitRef::of($organisation->value(), RootUnitIdentity::rootUnitId($organisation)));
    }
}
