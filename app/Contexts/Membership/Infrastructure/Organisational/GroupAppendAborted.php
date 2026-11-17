<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Application\Organisational\Ports\GroupAppendResult;

/** Internal to PostgresGroupAppend: aborts the group's transaction (rolling everything back) and carries the result. */
final class GroupAppendAborted extends \RuntimeException
{
    public function __construct(public readonly GroupAppendResult $result)
    {
        parent::__construct("Group append aborted: {$result->kind}.");
    }
}
