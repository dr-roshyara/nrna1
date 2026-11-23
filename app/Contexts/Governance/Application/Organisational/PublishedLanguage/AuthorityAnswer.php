<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * S3-1d-2: Governance's published AuthorityCheck answer (thin slice §6.2; D-202: a decision can be explained later).
 * The consumer stores it as the basis of its act; a later change never rewrites it.
 *
 * - Authorised: `tenureRef`, `positionRef`, `competenceKind` (worked-out | asserted | recorded-from-evidence), `citation`
 *   (the rule and its version, or the registrar's evidence), `resolutionRef` / `partRef` (null for a registrar record).
 * - NotAuthorised / Unknown: `reason` (no-valid-term, competence-not-established | boundary-not-closed,
 *   history-not-kept, basis-not-established).
 * - `closedThrough`: the knowledge boundary the answer was read at (epoch µs of the organisation database's clock).
 * No other person's identity is ever returned.
 */
final readonly class AuthorityAnswer
{
    private function __construct(
        public AuthorityVerdict $verdict,
        public ?string $reason,
        public ?int $closedThrough,
        public ?string $tenureRef = null,
        public ?string $positionRef = null,
        public ?string $competenceKind = null,
        public ?string $citation = null,
        public ?string $resolutionRef = null,
        public ?string $partRef = null,
    ) {
    }

    public static function authorised(?int $closedThrough, string $tenureRef, string $positionRef, string $competenceKind, string $citation, ?string $resolutionRef, ?string $partRef): self
    {
        return new self(AuthorityVerdict::Authorised, null, $closedThrough, $tenureRef, $positionRef, $competenceKind, $citation, $resolutionRef, $partRef);
    }

    public static function notAuthorised(?int $closedThrough, string $reason): self
    {
        return new self(AuthorityVerdict::NotAuthorised, $reason, $closedThrough);
    }

    public static function unknown(?int $closedThrough, string $reason): self
    {
        return new self(AuthorityVerdict::Unknown, $reason, $closedThrough);
    }
}
