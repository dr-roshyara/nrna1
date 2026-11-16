<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval;

/** PBDIGIT-359 (design §6): one approved migration: its identity, exact content, scope and approval. */
final class ManifestEntry
{
    public function __construct(
        public readonly string $migration,
        public readonly MigrationScope $scope,
        public readonly string $sha256,
        public readonly string $approvalRef,
        public readonly string $approvedBy,
        public readonly string $approvedAt,
        public readonly ?string $path,
    ) {
    }
}
