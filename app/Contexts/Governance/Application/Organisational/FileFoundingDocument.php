<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/**
 * Command (PBDIGIT-420 GB-1; D-431 G-3; D-148): file a founding document — the statutes, or the competent body's decision
 * naming the registrar — in the organisation's own records. Its caller is founding step 6b (provisioning, acting for
 * the organisation; S-6c, not yet built). `expectedFingerprint` is the fingerprint the application was made with
 * (I-TDD-02 §9.4): it is CHECKED against the bytes, never trusted.
 */
final readonly class FileFoundingDocument
{
    public function __construct(
        public string $tenantId,
        public string $documentRef,
        public string $mediaType,
        public string $bytes,
        public string $expectedFingerprint,
    ) {
    }
}
