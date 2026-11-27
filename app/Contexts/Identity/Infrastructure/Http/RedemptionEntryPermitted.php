<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Infrastructure\Http;

/**
 * PBDIGIT-419 S-6d (plan §15.4; D-244, D-327): whether the claim-redemption PAGE is open. Claim redemption (I-3) is
 * accepted for development and test only; its production conditions (C-1 throttle values, C-2 load evidence, C-3
 * PI-17b) are open. So the page is open ONLY in the `local` and `testing` environments AND when
 * `identity.redemption_entry.enabled` is on. Anywhere else it is closed whatever the switch says
 * (tests/Architecture/IdentityRedeemEntryTest.php).
 */
final class RedemptionEntryPermitted
{
    private const ALLOWED_ENVIRONMENTS = ['local', 'testing'];

    public function __construct(private readonly string $environment, private readonly bool $enabled)
    {
    }

    public function permitted(): bool
    {
        return $this->enabled && in_array($this->environment, self::ALLOWED_ENVIRONMENTS, true);
    }
}
