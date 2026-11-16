<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval;

/**
 * PBDIGIT-359: the gate's permission to run a pending set. For a protected target it carries what the execution
 * record needs (D-255): the manifest digest and each migration's approval reference.
 */
final class GateDecision
{
    private function __construct(public readonly bool $protected, public readonly ?string $manifestDigest, private readonly ?ApprovalManifest $manifest)
    {
    }

    public static function unprotected(): self
    {
        return new self(false, null, null);
    }

    public static function approved(ApprovalManifest $manifest): self
    {
        return new self(true, $manifest->digest(), $manifest);
    }

    public function approvalRefOf(string $migration): ?string
    {
        return $this->manifest?->entry($migration)?->approvalRef;
    }
}
