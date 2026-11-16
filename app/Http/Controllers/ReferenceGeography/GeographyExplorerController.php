<?php

declare(strict_types=1);

namespace App\Http\Controllers\ReferenceGeography;

use App\Contexts\ReferenceGeography\Application\Published\GeographyReadModel;
use App\Contexts\ReferenceGeography\Application\Published\Knowledge;
use App\Contexts\ReferenceGeography\Application\Published\KnowledgeNotAvailable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * PBDIGIT-355 (frontend M1): read-only Reference Geography explorer. Depends ONLY on the published contract
 * (GeographyReadModel), never on Geography's ports or infrastructure (no-bypass guard, rule 6). No write route.
 *
 * Close once, then pin: the entry asks "as officially known now" (knowledgeAtTime closes the boundary: a short write the
 * contract allows the read side), then redirects to a position; every pinned page reads with knowledgeAt(position)
 * only, so browsing never writes and every page of one visit shows the same publication.
 */
final class GeographyExplorerController
{
    /** The frontend locale codes (SetLocale) as language codes: `np` is Nepal's country code, Nepali is `ne`. */
    private const LANGUAGES = ['en' => 'en', 'de' => 'de', 'np' => 'ne'];
    /** PBDIGIT-369 G-M2 defaults (proposal §C) */
    private const SEARCH_LIMIT = 20;
    private const HISTORY_LIMIT = 50;
    private const PLACE_PUBLICATIONS = 20;

    public function __construct(private readonly GeographyReadModel $geography)
    {
    }

    public function entry(Request $request): RedirectResponse
    {
        $date = $this->validDate($request);
        try {
            $knowledge = $this->geography->knowledgeAtTime(now()->format('Y-m-d H:i:s.uP'));
        } catch (KnowledgeNotAvailable) {
            abort(503, 'Reference Geography is busy. Please try again.');
        }

        return redirect(route('geography.explorer', ['position' => $knowledge->position, 'date' => $date], false));
    }

    public function explorer(Request $request, int $position): Response
    {
        $date = $this->validDate($request);
        $data = $this->pageData($this->pinned($position), $date);
        $places = $data->topLevel();

        return Inertia::render('ReferenceGeography/Explorer', $this->common($position, $date) + [
            'places' => $places,
            'empty' => $places === [],
        ]);
    }

    public function place(Request $request, int $position, string $unitId): Response
    {
        $date = $this->validDate($request);
        $data = $this->pageData($this->pinned($position), $date);
        $place = $data->place($unitId);
        if ($place === null) {
            abort(404);
        }
        // PBDIGIT-369 G-M2-4 (D-264): the place's publications, newest first, with their approval status
        [$publications, $more] = $data->placePublications($unitId, self::PLACE_PUBLICATIONS);

        return Inertia::render('ReferenceGeography/Place', $this->common($position, $date) + [
            'place' => $place,
            'publications' => $publications,
            'publicationsMore' => $more,
            'publicationsUrl' => route('geography.publications', ['position' => $position, 'date' => $date], false),
        ]);
    }

    /** PBDIGIT-369 G-M2-1: which places a name or code may mean, at the pinned position and the valid date. A suggestion only (D-79). */
    public function search(Request $request, int $position): Response
    {
        $v = $request->validate([
            'q' => ['required', 'string', 'max:100'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'within' => ['nullable', 'uuid', 'required_with:scheme'],
            'scheme' => ['nullable', 'string', 'max:64', 'required_with:within'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);
        $date = (string) ($v['date'] ?? now()->toDateString());
        $data = $this->pageData($this->pinned($position), $date);

        return Inertia::render('ReferenceGeography/Search', $this->common($position, $date) + [
            'query' => $v['q'],
            'results' => $data->search($v['q'], $v['within'] ?? null, $v['scheme'] ?? null, (int) ($v['limit'] ?? self::SEARCH_LIMIT)),
        ]);
    }

    /** PBDIGIT-369 G-M2-2: the publications after `after`, in order, up to the pinned position; paged by position. */
    public function publications(Request $request, int $position): Response
    {
        $v = $request->validate([
            'after' => ['nullable', 'integer', 'min:0'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $date = (string) ($v['date'] ?? now()->toDateString());
        $limit = (int) ($v['limit'] ?? self::HISTORY_LIMIT);
        $entries = $this->pageData($this->pinned($position), $date)->publications((int) ($v['after'] ?? 0), $limit);

        return Inertia::render('ReferenceGeography/Publications', $this->common($position, $date) + [
            'entries' => $entries,
            'nextAfter' => count($entries) === $limit ? $entries[$limit - 1]['position'] : null,
        ]);
    }

    /** PBDIGIT-369 G-M2-3: one publication and its D-90 approval status and history, as known at the pinned position. */
    public function publication(Request $request, int $position, int $publication): Response
    {
        $date = $this->validDate($request);
        if ($publication < 1 || $publication > $position) {
            abort(404);
        }
        $detail = $this->pageData($this->pinned($position), $date)->publication($publication);
        if ($detail === null) {
            abort(404);
        }

        return Inertia::render('ReferenceGeography/Publication', $this->common($position, $date) + $detail);
    }

    private function pinned(int $position): Knowledge
    {
        try {
            return $this->geography->knowledgeAt($position);
        } catch (KnowledgeNotAvailable) {
            abort(404);
        }
    }

    private function pageData(Knowledge $knowledge, string $date): ExplorerPageData
    {
        return new ExplorerPageData($this->geography, $knowledge, $date, $this->language());
    }

    /** @return array<string, mixed> */
    private function common(int $position, string $date): array
    {
        return [
            'knownAt' => [
                'position' => $position,
                'latestUrl' => route('geography.entry', ['date' => $date], false),
                'explorerUrl' => route('geography.explorer', ['position' => $position, 'date' => $date], false),
            ],
            'validDate' => $date,
            'language' => $this->language(),
        ];
    }

    private function validDate(Request $request): string
    {
        $request->validate(['date' => ['nullable', 'date_format:Y-m-d']]);

        return (string) ($request->query('date') ?? now()->toDateString());
    }

    private function language(): string
    {
        return self::LANGUAGES[app()->getLocale()] ?? 'en';
    }
}
