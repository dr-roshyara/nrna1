<?php

declare(strict_types=1);

namespace App\Http\Controllers\ReferenceGeography;

use App\Contexts\ReferenceGeography\Application\Published\GeographyReadModel;
use App\Contexts\ReferenceGeography\Application\Published\Knowledge;
use App\Contexts\ReferenceGeography\Application\Published\LookupMatch;
use App\Contexts\ReferenceGeography\Application\Published\Place;
use App\Contexts\ReferenceGeography\Application\Published\PublicationEntry;

/**
 * PBDIGIT-355 (frontend M1): page data for the read-only Geography explorer, composed ONLY from Reference Geography's
 * published contract (GeographyReadModel). Presentation only: it decides no Geography fact.
 * - every answer is read at ONE Knowledge (the pinned position) and one valid date;
 * - the top level and the children come from the contract's topLevelAt and childrenInAnySchemeOf (Principal decision
 *   2026-11-15): the page never scans every place; it reads a profile only for the places it shows;
 * - a label is the CLDR display name in the user's language ("display"), the platform fallback ("display_fallback",
 *   never presented as a translation), else an attributed source name ("source"), else nothing ("none").
 */
final class ExplorerPageData
{
    public function __construct(
        private readonly GeographyReadModel $geography,
        private readonly Knowledge $knowledge,
        private readonly string $validDate,
        private readonly string $language,
    ) {
    }

    /** @return list<array<string, mixed>> */
    public function topLevel(): array
    {
        $top = [];
        foreach ($this->geography->topLevelAt($this->validDate, $this->knowledge) as $unitId) {
            $place = $this->geography->place($unitId, $this->validDate, $this->knowledge);
            $top[] = $place === null ? $this->bare($unitId) : $this->summary($place);
        }

        return self::sorted($top);
    }

    /** @return array<string, mixed>|null */
    public function place(string $unitId): ?array
    {
        $place = $this->geography->place($unitId, $this->validDate, $this->knowledge);
        if ($place === null) {
            return null;
        }
        $parents = [];
        foreach ($place->parents as $scheme => $parentId) {
            $parent = $this->geography->place($parentId, $this->validDate, $this->knowledge);
            $parents[] = ['scheme' => $scheme] + ($parent === null ? $this->bare($parentId) : $this->summary($parent));
        }
        $children = [];
        foreach ($this->geography->childrenInAnySchemeOf($unitId, $this->validDate, $this->knowledge) as $child) {
            $profile = $this->geography->place($child['unitId'], $this->validDate, $this->knowledge);
            $children[] = ['scheme' => $child['scheme']] + ($profile === null ? $this->bare($child['unitId']) : $this->summary($profile));
        }
        $display = $this->geography->displayName($unitId, $this->language, $this->validDate, $this->knowledge);

        return [
            'unitId' => $place->unitId,
            'validAt' => $place->validAt,
            'exists' => $place->exists,
            'label' => $this->label($place),
            'displayName' => $display === null ? null : [
                'value' => $display->value,
                'origin' => $display->origin,
                'resolvedLocale' => $display->resolvedLocale,
                'cldrRelease' => $display->cldrRelease,
                'fallbackLocale' => $display->fallbackLocale,
            ],
            'sourceNames' => $place->names,
            'classifications' => $place->classifications,
            'identifiers' => $place->identifiers,
            'disputedKinds' => $place->disputedKinds,
            'mergedInto' => $place->mergedInto === null ? null : ['unitId' => $place->mergedInto, 'url' => $this->url($place->mergedInto)],
            'parents' => $parents,
            'children' => self::byScheme(self::sorted($children)),
        ];
    }

    /**
     * PBDIGIT-369 G-M2-1: lookup results, best first, each with its label and a link at the same position and date.
     *
     * @return list<array<string, mixed>>
     */
    public function search(string $text, ?string $withinUnitId, ?string $scheme, int $limit): array
    {
        return array_map(fn (LookupMatch $m): array => [
            'unitId' => $m->unitId,
            'label' => $this->labelOf($m->unitId),
            'quality' => $m->quality,
            'matchedOn' => $m->matchedOn,
            'matchedValue' => $m->matchedValue,
            'detail' => $m->detail,
            'partial' => $m->partial,
            'mergedInto' => $m->mergedInto === null ? null : ['unitId' => $m->mergedInto, 'placeUrl' => $this->url($m->mergedInto)],
            'placeUrl' => $this->url($m->unitId),
        ], $this->geography->lookup($text, $this->validDate, $this->knowledge, $withinUnitId, $scheme, $limit));
    }

    /**
     * PBDIGIT-369 G-M2-2: publications after $after, ascending, up to the knowledge.
     *
     * @return list<array<string, mixed>>
     */
    public function publications(int $after, int $limit): array
    {
        return array_map($this->entry(...), $this->geography->publicationsSince($after, $this->knowledge, $limit));
    }

    /**
     * PBDIGIT-369 G-M2-3: one publication and its D-90 approval, as known at the knowledge; null if not published by then.
     *
     * @return array{entry: array<string, mixed>, approval: ?array<string, mixed>}|null
     */
    public function publication(int $position): ?array
    {
        $found = $this->geography->publicationsSince($position - 1, $this->knowledge, 1);
        if ($found === [] || $found[0]->position !== $position) {
            return null;
        }
        $approval = $this->geography->approvalStatus($position, $this->knowledge);

        return [
            'entry' => $this->entry($found[0]),
            'approval' => $approval === null ? null : [
                'status' => $approval->status,
                'knownAt' => $approval->knownAt,
                'correctedAt' => $approval->correctedAt,
                'events' => $approval->events,
            ],
        ];
    }

    /**
     * PBDIGIT-369 G-M2-4 (D-264): the place's publications, newest first, at most $limit, with each revision's approval
     * status; and whether there are more.
     *
     * @return array{0: list<array<string, mixed>>, 1: bool}
     */
    public function placePublications(string $unitId, int $limit): array
    {
        $found = $this->geography->publicationsConcerning($unitId, $this->knowledge, $limit + 1);
        $list = array_map(fn (PublicationEntry $e): array => [
            'position' => $e->position,
            'kind' => $e->kind,
            'approvalStatus' => $e->kind === 'revision' ? $this->geography->approvalStatus($e->position, $this->knowledge)?->status : null,
            'detailUrl' => $this->detailUrl($e->position),
        ], array_slice($found, 0, $limit));

        return [$list, count($found) > $limit];
    }

    /** @return array<string, mixed> */
    private function entry(PublicationEntry $e): array
    {
        return [
            'position' => $e->position,
            'recordedAt' => $e->recordedAt,
            'kind' => $e->kind,
            'noticeKind' => $e->noticeKind,
            'concernsPosition' => $e->concernsPosition,
            'correctsPosition' => $e->correctsPosition,
            'claimKinds' => $e->claimKinds,
            'subjects' => array_map(fn (string $unitId): array => ['unitId' => $unitId, 'label' => $this->labelOf($unitId), 'placeUrl' => $this->url($unitId)], $e->subjects),
            'merges' => $e->merges,
            'detailUrl' => $this->detailUrl($e->position),
        ];
    }

    /** @return array{value: ?string, kind: string, language: ?string} */
    private function labelOf(string $unitId): array
    {
        $place = $this->geography->place($unitId, $this->validDate, $this->knowledge);

        return $place === null ? ['value' => null, 'kind' => 'none', 'language' => null] : $this->label($place);
    }

    private function detailUrl(int $publication): string
    {
        return route('geography.publication', ['position' => $this->knowledge->position, 'publication' => $publication, 'date' => $this->validDate], false);
    }

    /** @return array<string, mixed> */
    private function summary(Place $place): array
    {
        return [
            'unitId' => $place->unitId,
            'label' => $this->label($place),
            'classifications' => $place->classifications,
            'url' => $this->url($place->unitId),
        ];
    }

    /** @return array<string, mixed> a parent named by a published claim but without a profile at this date */
    private function bare(string $unitId): array
    {
        return ['unitId' => $unitId, 'label' => ['value' => null, 'kind' => 'none', 'language' => null], 'classifications' => [], 'url' => $this->url($unitId)];
    }

    /** @return array{value: ?string, kind: string, language: ?string} */
    private function label(Place $place): array
    {
        $display = $this->geography->displayName($place->unitId, $this->language, $this->validDate, $this->knowledge);
        if ($display !== null) {
            return $display->origin === 'CLDR'
                ? ['value' => $display->value, 'kind' => 'display', 'language' => $display->resolvedLocale]
                : ['value' => $display->value, 'kind' => 'display_fallback', 'language' => $display->fallbackLocale];
        }
        $chosen = null;
        foreach ($place->names as $name) {
            if ($name['language'] === $this->language) {
                $chosen = $name;
                break;
            }
            $chosen ??= $name;
        }

        return $chosen === null
            ? ['value' => null, 'kind' => 'none', 'language' => null]
            : ['value' => $chosen['value'], 'kind' => 'source', 'language' => $chosen['language']];
    }

    private function url(string $unitId): string
    {
        return route('geography.place', ['position' => $this->knowledge->position, 'unitId' => $unitId, 'date' => $this->validDate], false);
    }

    /**
     * @param list<array<string, mixed>> $items
     * @return list<array<string, mixed>>
     */
    private static function sorted(array $items): array
    {
        usort($items, static fn (array $a, array $b): int => [(string) $a['label']['value'], $a['unitId']] <=> [(string) $b['label']['value'], $b['unitId']]);

        return $items;
    }

    /**
     * Children grouped by scheme, so a page can show one group per scheme. usort is stable (PHP 8), so within a
     * scheme the label order of sorted() is kept.
     *
     * @param list<array<string, mixed>> $items
     * @return list<array<string, mixed>>
     */
    private static function byScheme(array $items): array
    {
        usort($items, static fn (array $a, array $b): int => $a['scheme'] <=> $b['scheme']);

        return $items;
    }
}
