<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational\Doubles;

use App\Contexts\Governance\Application\Organisational\Ports\RecordingAnswer;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAuthorityPort;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingRequest;

/** Test double: AuthorityCheck answers the registrar's authority to record in S3-1d; here the test chooses the answer. */
final class StubRecordingAuthority implements RecordingAuthorityPort
{
    /** @var list<RecordingRequest> */
    public array $asked = [];

    public function __construct(public RecordingAnswer $answer)
    {
    }

    public function check(RecordingRequest $request): RecordingAnswer
    {
        $this->asked[] = $request;

        return $this->answer;
    }
}
