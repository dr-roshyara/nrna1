<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * D-361: what a designate-editor resolution part designates, as defined fields of its content: the person
 * (`person`, a PersonRef value), the newsletter series (`series`) and the unit (`unit`, a unit id of the resolution's
 * organisation). A designate-editor part without all three is refused when recorded (Resolution::record); a part
 * recorded before this rule has none, and `fromPart` returns null for it: what it designates cannot be established.
 * Not general action-type matching (D-300 option B stays undecided): only this approved appointment-evidence check.
 */
final readonly class EditorDesignation
{
    public const PERSON = 'person';
    public const SERIES = 'series';
    public const UNIT = 'unit';

    private function __construct(public PersonRef $person, public string $series, public string $unitId)
    {
    }

    /** The designation stated by a designate-editor part; null for another part type or an incomplete one. */
    public static function fromPart(Part $part): ?self
    {
        if ($part->type !== PartType::DesignateEditor) {
            return null;
        }
        $values = [];
        foreach ([self::PERSON, self::SERIES, self::UNIT] as $field) {
            $value = trim((string) ($part->content[$field] ?? ''));
            if ($value === '') {
                return null;
            }
            $values[$field] = $value;
        }

        return new self(PersonRef::fromString($values[self::PERSON]), $values[self::SERIES], $values[self::UNIT]);
    }

    /** Whether this designation is of $holder to exactly this editor office (same series, same unit). */
    public function designates(PersonRef $holder, PositionKind $office): bool
    {
        return $office->kind === 'newsletter-editor'
            && $this->person->equals($holder)
            && $office->seriesRef === $this->series
            && $office->unitScope !== null && $office->unitScope->unitId() === $this->unitId;
    }
}
