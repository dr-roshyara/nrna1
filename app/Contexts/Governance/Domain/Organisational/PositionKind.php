<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * Governance S3-1a-2 (D-157 GTS §4, §6.1): an ordinary office, or a FUNCTIONAL office. A functional office is a newsletter
 * editor (series + unit scope) or a forum moderator (forum scope). These are kinds of Position, not new aggregates.
 */
final readonly class PositionKind
{
    private function __construct(
        public string $kind,
        public ?string $title = null,
        public ?string $seriesRef = null,
        public ?UnitRef $unitScope = null,
        public ?string $forumRef = null,
    ) {
    }

    public static function ordinary(string $title): self
    {
        return new self('ordinary', title: self::required($title, 'An office has a title.'));
    }

    public static function newsletterEditor(string $seriesRef, UnitRef $unitScope): self
    {
        return new self('newsletter-editor', seriesRef: self::required($seriesRef, 'An editor office names its series.'), unitScope: $unitScope);
    }

    public static function forumModerator(string $forumRef): self
    {
        return new self('forum-moderator', forumRef: self::required($forumRef, 'A moderator office names its forum.'));
    }

    private static function required(string $value, string $message): string
    {
        if (trim($value) === '') {
            throw new \InvalidArgumentException($message);
        }

        return $value;
    }
}
