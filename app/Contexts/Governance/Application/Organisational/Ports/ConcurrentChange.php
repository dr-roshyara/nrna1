<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

/**
 * S3-1c step 3 (F-1; D-335): thrown by `GovernanceUnitOfWork::commit` when the write lost a race: a record it changed
 * was changed by another command since it was loaded, or a unique fact (an id, the founding registrar, a request key)
 * was recorded concurrently. The whole commit was rolled back; nothing is recorded. The pipeline answers it as the
 * refusal `concurrent_change`; a retry is evaluated again (and replays if the same key was recorded meanwhile).
 */
final class ConcurrentChange extends \RuntimeException
{
    public function __construct(public readonly string $record)
    {
        parent::__construct("concurrent change of {$record}");
    }
}
