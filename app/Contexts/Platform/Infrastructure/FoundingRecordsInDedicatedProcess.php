<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure;

use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Platform\Application\FoundingSubmission;
use App\Contexts\Platform\Application\Ports\ServedOrganisationRepository;
use App\Contexts\Platform\Application\ResolvedOrganisation;
use App\Contexts\Platform\Application\WriteFoundingRecords;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Container\Container;
use Illuminate\Database\ConnectionInterface;

/**
 * PBDIGIT-419 S-6c-1 (D-433 Q-4): founding step 6 inside the organisation's DEDICATED provisioning process.
 * - only in that process (DedicatedProvisioningProcess::requireFor), for exactly its one organisation;
 * - the locator comes from the REGISTRY, never from the caller;
 * - the process becomes a routed operation for that organisation only: its OrganisationContext is bound in the
 *   container (as the E-1 / E-2 middleware do per request / job), so Governance's and GB-1's routed ports reach this
 *   organisation's database and refuse any other (NotTheRoutedOrganisation);
 * - after the step — succeeded or failed — the binding and every scoped instance are forgotten and the connection is
 *   released (finally). The process then ends: nothing outlives it. It is not a general tenant switch.
 * - review S6c1-1: ONE run per organisation at a time. The whole step runs under a session-level advisory lock on the
 *   CENTRAL connection (the one the step log uses), keyed by the organisation. A second run finds it taken and is
 *   refused at once — before any document, reference or code — rather than waiting; the lock is released in finally
 *   (and by PostgreSQL when the process's connection ends). Session-level locks need a direct (or session-pooled)
 *   connection: behind a transaction-pooling proxy this lock would not hold.
 */
final class FoundingRecordsInDedicatedProcess
{
    private const LOCK = "hashtextextended('platform:founding-step-6:' || ?, 0)";

    public function __construct(
        private readonly ServedOrganisationRepository $registry,
        private readonly OrganisationConnectionFactory $factory,
        private readonly Container $container,
        private readonly ConnectionInterface $central,
    ) {
    }

    public function write(TenantId $id, FoundingSubmission $submission): void
    {
        DedicatedProvisioningProcess::requireFor($id);
        if (!(bool) $this->central->selectOne('SELECT pg_try_advisory_lock(' . self::LOCK . ') AS locked', [$id->value()])->locked) {
            throw new FoundingStepRefused('Another founding run for this organisation is in progress; nothing was done. Repeat it when that run has ended.');
        }
        try {
            $o = $this->registry->find($id) ?? throw new OrganisationProvisioningRefused("Organisation {$id->value()} is not in the registry.");
            $locator = $o->locator() ?? throw new OrganisationProvisioningRefused("Organisation {$id->value()} has no database locator.");
            $context = $this->factory->establish(new ResolvedOrganisation($id, $locator));
            $this->container->instance(OrganisationContext::class, $context);
            $this->container->forgetScopedInstances();
            try {
                $this->container->make(WriteFoundingRecords::class)->write($id, $submission);
            } finally {
                $this->container->forgetInstance(OrganisationContext::class);
                $this->container->forgetScopedInstances();
                $this->factory->release($context);
            }
        } finally {
            $this->central->selectOne('SELECT pg_advisory_unlock(' . self::LOCK . ') AS unlocked', [$id->value()]);
        }
    }
}
