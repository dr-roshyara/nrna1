<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

/**
 * S3-1b (D-297; GTS §5): the registrar's authority to record. **AuthorityCheck answers it (S3-1d); S3-1b only asks.**
 * With no adapter there is no recording: the commands fail closed.
 */
interface RecordingAuthorityPort
{
    public function check(RecordingRequest $request): RecordingAnswer;
}
