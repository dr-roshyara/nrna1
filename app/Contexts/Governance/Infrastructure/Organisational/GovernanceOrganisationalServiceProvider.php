<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocumentsRecorder;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAuthorityPort;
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
 * Development and test only (D-288). `UnitsAsAt` is the interim root-unit adapter (step 6) until Organisation S4.
 * PBDIGIT-420 GB-1 (D-431 G-3): `FiledDocuments` (read) and `FiledDocumentsRecorder` (write) are bound to the routed
 * filed-documents adapter, and `RecordingAuthorityPort` to the S-1 founding-registrar authority (D-393, D-395), so the
 * founding registrar can be recorded and recognised outside tests. Each is bound only here
 * (tests/Architecture/GovernanceFiledDocumentsGuardTest.php); production stays locked by D-288 (G-4).
 */
final class GovernanceOrganisationalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(RoutedGovernanceStore::class);
        foreach ([OrganRepository::class, PositionRepository::class, ResolutionRepository::class, FoundingRegistrarRepository::class, GovernanceUnitOfWork::class] as $port) {
            $this->app->bind($port, static fn ($app): RoutedGovernanceStore => $app->make(RoutedGovernanceStore::class));
        }
        // step 6: the interim root-unit-only answer (D-276 A′, D-280), until Organisation S4 replaces it
        $this->app->bind(\App\Contexts\Governance\Application\Organisational\Ports\UnitsAsAt::class, InterimRootUnitsAsAt::class);
        // S3-1d-1: the one knowledge boundary every Governance query reads (close, then read; D-216 A-01 / G-Q1)
        $this->app->bind(\App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge::class, RoutedGovernanceKnowledge::class);
        // S3-1d-2: the read port for AuthorityCheck, on the same scoped routed store as the other ports
        $this->app->bind(\App\Contexts\Governance\Application\Organisational\Ports\FunctionalOffices::class, static fn ($app): RoutedGovernanceStore => $app->make(RoutedGovernanceStore::class));
        // PBDIGIT-420 GB-1 (D-431 G-3): the filed founding documents (read and write ports apart) and the recording authority
        $this->app->bind(FiledDocuments::class, RoutedFiledDocuments::class);
        $this->app->bind(FiledDocumentsRecorder::class, RoutedFiledDocuments::class);
        $this->app->bind(RecordingAuthorityPort::class, FoundingRegistrarRecordingAuthority::class);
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
