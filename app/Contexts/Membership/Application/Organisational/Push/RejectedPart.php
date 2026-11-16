<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/**
 * PBDIGIT-354 S2-6a (D-257 §3): a part that names its organisation, identity and kind, but cannot be read
 * (`unsupported-version`, `malformed`). It is recorded as inapplicable with that reason and never decided.
 */
final readonly class RejectedPart
{
    public function __construct(
        public string $organisationId,
        public string $partId,
        public string $contentFingerprint,
        public PushedPartKind $kind,
        public string $reason,
    ) {
        if (trim($partId) === '' || trim($organisationId) === '' || trim($contentFingerprint) === '' || trim($reason) === '') {
            throw new \InvalidArgumentException('A rejected part still names its organisation, identity, fingerprint and reason.');
        }
    }
}
