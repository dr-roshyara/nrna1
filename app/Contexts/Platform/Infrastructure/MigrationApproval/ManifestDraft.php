<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval;

/** PBDIGIT-359: an UNSIGNED manifest draft and the migrations that are new or changed since the previous manifest. */
final class ManifestDraft
{
    /** @param list<string> $newOrChanged */
    public function __construct(public readonly string $bytes, public readonly array $newOrChanged)
    {
    }
}
