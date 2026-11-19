<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Application\Organisational\Ports\OrganRepository;
use App\Contexts\Governance\Application\Organisational\Ports\PositionRepository;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Shared\Infrastructure\Outbox\EventHydratorRegistry;
use Illuminate\Support\ServiceProvider;

/**
 * S3-1c (D-335): the wiring of the NEW Governance model (D-277: kept apart from the legacy GovernanceServiceProvider,
 * which never imports the new model; GovernanceOrganisationalPurityTest).
 *
 * ONE RoutedGovernanceStore per request or queued job (`scoped`) for all five ports: a version read through one port is
 * the one the commit checks through another, and nothing loaded survives into the next request or job.
 * Development and test only (D-288). `RecordingAuthorityPort`, `UnitsAsAt` and `FiledDocuments` are not bound here:
 * their adapters are S3-1d / Organisation S4 / a later slice; the interim UnitsAsAt is S3-1c step 6.
 */
final class GovernanceOrganisationalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(RoutedGovernanceStore::class);
        foreach ([OrganRepository::class, PositionRepository::class, ResolutionRepository::class, FoundingRegistrarRepository::class, GovernanceUnitOfWork::class] as $port) {
            $this->app->bind($port, static fn ($app): RoutedGovernanceStore => $app->make(RoutedGovernanceStore::class));
        }
    }

    /** D-333: Governance owns the hydrators of the events it produces (Event Registry, ADR-T3). */
    public function boot(): void
    {
        $hydrators = $this->app->make(EventHydratorRegistry::class);
        foreach (GovernanceFactRecordedHydrator::EVENT_TYPES as $type) {
            $hydrators->register(new GovernanceFactRecordedHydrator($type));
        }
    }
}
