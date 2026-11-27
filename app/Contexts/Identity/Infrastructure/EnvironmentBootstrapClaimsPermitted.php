<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Infrastructure;

use App\Contexts\Identity\Application\Ports\BootstrapClaimsPermitted;

/**
 * PBDIGIT-419 S-6a (D-429 DD-5 (1)): bootstrap claims are permitted ONLY in the `local` or `testing` environment AND
 * when `identity.bootstrap_claims.enabled` is on. Every other environment, including `production`, is refused whatever
 * the setting says (D-244 (4), D-428 (4)). An allow-list, so an unknown or misspelt environment is refused too.
 */
final class EnvironmentBootstrapClaimsPermitted implements BootstrapClaimsPermitted
{
    private const ALLOWED = ['local', 'testing'];

    public function __construct(private readonly string $environment, private readonly bool $enabled)
    {
    }

    public function permitted(): bool
    {
        return $this->enabled && in_array($this->environment, self::ALLOWED, true);
    }
}
