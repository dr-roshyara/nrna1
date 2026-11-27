<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Calendar;

use App\Contexts\Platform\Application\Published\RoutedOrganisation;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;

/**
 * PL-13 P2 test double of Platform's published routing (D-233): ONE current routed organisation, whose own database
 * connection is the only one handed out; any other organisation, or none, is NotTheRoutedOrganisation — the same
 * contract as Platform's production adapter.
 */
final class TestRouting implements RoutedOrganisation, RoutedOrganisationConnection
{
    /** @param array<string, Connection> $connections organisation id => its own database connection */
    public function __construct(private readonly array $connections, private ?string $current = null)
    {
    }

    public function routeTo(?string $organisation): void
    {
        $this->current = $organisation;
    }

    public function current(): ?TenantId
    {
        return $this->current === null ? null : TenantId::fromString($this->current);
    }

    public function connectionFor(TenantId $organisation): Connection
    {
        if ($this->current === null || $organisation->value() !== $this->current) {
            throw new NotTheRoutedOrganisation('Not the routed organisation (test routing).');
        }

        return $this->connections[$this->current];
    }

    public function isRegistryRouted(TenantId $organisation): bool
    {
        return $organisation->value() === $this->current;
    }
}
