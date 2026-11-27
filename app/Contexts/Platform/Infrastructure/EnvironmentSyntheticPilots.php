<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure;

use App\Contexts\Platform\Application\Ports\SyntheticPilots;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (D-433 Q-8): an organisation is a synthetic pilot only in the `local` or `testing` environment AND
 * when its id is on `platform.synthetic_pilots`. An allow-list of environments: an unknown, misspelt or empty
 * environment is refused, as is `production` (the default when APP_ENV is unset).
 */
final class EnvironmentSyntheticPilots implements SyntheticPilots
{
    private const ALLOWED_ENVIRONMENTS = ['local', 'testing'];

    /** @param list<string> $allowList */
    public function __construct(private readonly string $environment, private readonly array $allowList)
    {
    }

    public function permits(TenantId $organisation): bool
    {
        return in_array($this->environment, self::ALLOWED_ENVIRONMENTS, true)
            && in_array($organisation->value(), $this->allowList, true);
    }
}
