<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/** ISO-9 (S2-6): a part naming another organisation is never applied and never recorded here. The relay has refused it already. */
final class PushedPartForAnotherOrganisation extends \RuntimeException
{
}
