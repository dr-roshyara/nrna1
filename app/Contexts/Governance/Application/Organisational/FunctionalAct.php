<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Domain\Organisational\PositionKind;

/**
 * S3-1d-2 (thin slice §6.2): an act a functional office authorises. `send-newsletter(series)` needs an editor term for
 * that series (D-58, D-60); `moderate(forum)` a moderator term for that forum, directly (D-150; D-357: no containing-
 * forum coverage). Membership acts are not here (D-355; S3-1e).
 */
final readonly class FunctionalAct
{
    private function __construct(public string $kind, public string $scopeRef)
    {
        if (trim($scopeRef) === '') {
            throw new \InvalidArgumentException('A functional act names its series or forum.');
        }
    }

    public static function sendNewsletter(string $seriesRef): self
    {
        return new self('send-newsletter', $seriesRef);
    }

    public static function moderate(string $forumRef): self
    {
        return new self('moderate', $forumRef);
    }

    /** The office kind (PositionKind::$kind) whose term authorises this act. */
    public function officeKind(): string
    {
        return $this->kind === 'send-newsletter' ? 'newsletter-editor' : 'forum-moderator';
    }

    /** Whether this office is exactly the one for this act (same kind, same series or forum). */
    public function isCoveredBy(PositionKind $office): bool
    {
        return $office->kind === $this->officeKind()
            && ($this->kind === 'send-newsletter' ? $office->seriesRef : $office->forumRef) === $this->scopeRef;
    }
}
