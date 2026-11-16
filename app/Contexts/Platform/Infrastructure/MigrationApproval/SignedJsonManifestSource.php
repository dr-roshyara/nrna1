<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\ApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\InvalidApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\Ports\ApprovalManifestSource;

/**
 * PBDIGIT-359 (D-252, design §8): the manifest file and its detached signature, verified against the public key
 * deployed OUTSIDE the repository (config migration_approval.public_key ← MIGRATION_APPROVAL_PUBLIC_KEY). The bytes are
 * read once, verified, and only then parsed: a manifest is never interpreted before its signature holds.
 */
final class SignedJsonManifestSource implements ApprovalManifestSource
{
    public function __construct(private readonly string $manifestPath, private readonly string $signaturePath, private readonly ?string $publicKey)
    {
    }

    public function load(): ApprovalManifest
    {
        if (!ManifestSigner::isPublicKey($this->publicKey)) {
            throw InvalidApprovalManifest::signature('no valid public verification key is deployed (MIGRATION_APPROVAL_PUBLIC_KEY)');
        }
        $bytes = is_file($this->manifestPath) ? @file_get_contents($this->manifestPath) : false;
        if ($bytes === false) {
            throw new InvalidApprovalManifest("the approval manifest cannot be read ({$this->manifestPath})");
        }
        $signature = is_file($this->signaturePath) ? @file_get_contents($this->signaturePath) : false;
        if ($signature === false) {
            throw InvalidApprovalManifest::signature("the manifest signature is missing ({$this->signaturePath})");
        }
        if (!ManifestSigner::verify($bytes, $signature, (string) $this->publicKey)) {
            throw InvalidApprovalManifest::signature('the approval manifest\'s signature does not verify against the deployed public key');
        }

        return ApprovalManifest::fromJson($bytes);
    }
}
