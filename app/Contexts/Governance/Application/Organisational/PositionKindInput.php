<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Domain\Organisational\PositionKind;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** The kind of office to create (GTS §6.1): ordinary, newsletter editor (series + unit scope) or forum moderator (forum). */
final readonly class PositionKindInput
{
    private function __construct(public string $kind, public ?string $title, public ?string $seriesRef, public ?string $scopeUnitId, public ?string $forumRef)
    {
    }

    public static function ordinary(string $title): self
    {
        return new self('ordinary', $title, null, null, null);
    }

    /** The scope unit is a unit of the organisation the command is for (D-276, D-280: its id comes from Organisation). */
    public static function newsletterEditor(string $seriesRef, string $scopeUnitId): self
    {
        return new self('newsletter-editor', null, $seriesRef, $scopeUnitId, null);
    }

    public static function forumModerator(string $forumRef): self
    {
        return new self('forum-moderator', null, null, null, $forumRef);
    }

    public function toDomain(TenantId $organisation): PositionKind
    {
        return match ($this->kind) {
            'newsletter-editor' => PositionKind::newsletterEditor((string) $this->seriesRef, UnitRef::of($organisation->value(), (string) $this->scopeUnitId)),
            'forum-moderator' => PositionKind::forumModerator((string) $this->forumRef),
            default => PositionKind::ordinary((string) $this->title),
        };
    }
}
