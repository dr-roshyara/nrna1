<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application;

use App\Contexts\Platform\Application\Ports\FoundingRecordsProvisioner;
use App\Contexts\Platform\Application\Ports\ServedOrganisationRepository;
use App\Contexts\Platform\Application\Ports\SyntheticPilots;
use App\Contexts\Platform\Domain\PlatformStatus;
use App\Contexts\Platform\Domain\SchemaState;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1, founding step 6 (Platform design F-02 / F-03; I-TDD-02 §9.2; D-433), the administrator's side:
 * the organisation must be `provisioning` with its locator bound and its schema current (step 3 done), and a synthetic
 * pilot (D-433 Q-8). Only then is the submission handed to the organisation's DEDICATED provisioning process, where
 * WriteFoundingRecords runs routed to that one organisation (Q-4). Never makes it operational (step 7 is
 * FoundOrganisation::markOperational). Repeating the step resumes it: every part is idempotent.
 */
final class RecordFoundingRecords
{
    public function __construct(
        private readonly ServedOrganisationRepository $registry,
        private readonly SyntheticPilots $pilots,
        private readonly FoundingRecordsProvisioner $provisioner,
    ) {
    }

    /** @throws FoundingRefused | FoundingStepRefused | ProvisioningFailed */
    public function record(TenantId $id, FoundingSubmission $submission): void
    {
        $o = $this->registry->find($id) ?? throw new FoundingRefused("Organisation {$id->value()} is not in the registry.");
        if ($o->status() !== PlatformStatus::Provisioning || $o->locator() === null || $o->schemaState() !== SchemaState::Current) {
            throw new FoundingRefused("Organisation {$id->value()} is not provisioning with a prepared database (founding step 3 first).");
        }
        if (!$this->pilots->permits($id)) {
            throw new FoundingRefused("Organisation {$id->value()} is not a synthetic pilot in development or test; founding step 6 is not authorised for it (D-427, D-433).");
        }
        $this->provisioner->record($id, $submission);
    }
}
