<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval;

use RuntimeException;

/** PBDIGIT-359 (design §6, §14 MA-MANIFEST / MA-SIGNATURE): the manifest cannot be trusted; nothing may run. */
final class InvalidApprovalManifest extends RuntimeException
{
    public function __construct(string $reason, public readonly string $code_ = 'MA-MANIFEST')
    {
        parent::__construct($reason);
    }

    public static function signature(string $reason): self
    {
        return new self($reason, 'MA-SIGNATURE');
    }
}
