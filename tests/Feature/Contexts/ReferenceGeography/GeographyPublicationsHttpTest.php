<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\ReferenceGeography;

use App\Contexts\ReferenceGeography\Domain\SlotKey;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * PBDIGIT-369 G-M2 (D-263 … D-265) on the isolated cluster: the read-only web routes over the published contract.
 * - search (lookup), publication history (publicationsSince), publication detail with the D-90 approval status, and a
 *   place's publications (publicationsConcerning, D-264);
 * - every page is pinned to {position}: nothing published later leaks into it; a position beyond the knowledge → 404;
 * - signed-in users only (D-265); GET only; props built from published types only (no person data).
 * The Vue pages are Session B's (PBDIGIT-365): the component is asserted by name WITHOUT requiring its file.
 * The cluster is shared: every test uses fresh units and unique names, and asserts relative to its own publications.
 */
final class GeographyPublicationsHttpTest extends RefgeoPostgresTestCase
{
    use DirectPublishing;

    private function signedIn(): self
    {
        return $this->actingAs(User::factory()->create())->withSession(['locale' => 'en']);
    }

    /** a name no other test publishes, so a fuzzy lookup finds only this test's place */
    private static function uniqueName(): string
    {
        return 'Gmtwo' . strtolower(Str::random(10)) . 'ville';
    }

    private static function last(): int
    {
        return (int) DB::selectOne('SELECT last_position FROM refgeo_sequence')->last_position;
    }

    public function test_a_guest_is_sent_to_sign_in(): void
    {
        foreach (['/geography/k/0/search?q=x', '/geography/k/0/publications', '/geography/k/1/publications/1'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_no_write_method_is_routed(): void
    {
        $p = self::publish(self::c(SlotKey::existence(self::unit()), 'exists'));
        foreach (["/geography/k/{$p}/search", "/geography/k/{$p}/publications", "/geography/k/{$p}/publications/{$p}"] as $url) {
            foreach (['post', 'put', 'delete'] as $method) {
                $this->signedIn()->{$method}($url)->assertStatus(405);
            }
        }
    }

    public function test_search_finds_a_published_place_and_links_it_at_the_same_position_and_date(): void
    {
        $unit = self::unit();
        $name = self::uniqueName();
        $p = self::publish(self::c(SlotKey::existence($unit), 'exists'), self::c(SlotKey::sourceName($unit, 'gazette', 'en', 'official'), $name));

        $this->signedIn()->get("/geography/k/{$p}/search?q={$name}&date=2020-01-01")
            ->assertOk()
            ->assertInertia(function (Assert $page) use ($unit, $name, $p): void {
                $page->component('ReferenceGeography/Search', false)->where('knownAt.position', $p)->where('validDate', '2020-01-01')->where('query', $name);
                $results = $page->toArray()['props']['results'];
                $this->assertSame($unit->value(), $results[0]['unitId']);
                $this->assertSame(['unitId', 'label', 'quality', 'matchedOn', 'matchedValue', 'detail', 'partial', 'mergedInto', 'placeUrl'], array_keys($results[0]));
                $this->assertSame('exact', $results[0]['quality']);
                $this->assertSame('name', $results[0]['matchedOn']);
                $this->assertSame(['value' => $name, 'kind' => 'source', 'language' => 'en'], $results[0]['label']);
                $this->assertSame("/geography/k/{$p}/places/{$unit->value()}?date=2020-01-01", $results[0]['placeUrl']);
                $this->assertNull($results[0]['mergedInto']);
            });
    }

    public function test_search_at_an_earlier_position_does_not_see_a_later_publication(): void
    {
        $before = self::publish(self::c(SlotKey::existence(self::unit()), 'exists'));
        $unit = self::unit();
        $name = self::uniqueName();
        self::publish(self::c(SlotKey::existence($unit), 'exists'), self::c(SlotKey::sourceName($unit, 'gazette', 'en', 'official'), $name));

        $this->signedIn()->get("/geography/k/{$before}/search?q={$name}&date=2020-01-01")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('ReferenceGeography/Search', false)->where('results', []));
    }

    public function test_search_validation(): void
    {
        $p = self::publish(self::c(SlotKey::existence(self::unit()), 'exists'));
        $base = "/geography/k/{$p}/search";
        $this->signedIn()->get("{$base}")->assertSessionHasErrors('q');
        $this->signedIn()->get("{$base}?q=" . str_repeat('a', 101))->assertSessionHasErrors('q');
        $this->signedIn()->get("{$base}?q=x&date=2020-02-30")->assertSessionHasErrors('date');
        $this->signedIn()->get("{$base}?q=x&within=" . self::unit()->value())->assertSessionHasErrors('scheme');
        $this->signedIn()->get("{$base}?q=x&scheme=admin")->assertSessionHasErrors('within');
        $this->signedIn()->get("{$base}?q=x&within=not-a-uuid&scheme=admin")->assertSessionHasErrors('within');
        $this->signedIn()->get("{$base}?q=x&limit=0")->assertSessionHasErrors('limit');
        $this->signedIn()->get("{$base}?q=x&limit=51")->assertSessionHasErrors('limit');
        $this->signedIn()->get('/geography/k/' . (self::last() + 1) . '/search?q=x')->assertNotFound();
    }

    public function test_history_pages_by_position_and_never_shows_a_later_publication(): void
    {
        $unit = self::unit();
        $name = self::uniqueName();
        $first = self::publish(self::c(SlotKey::existence($unit), 'exists'), self::c(SlotKey::sourceName($unit, 'gazette', 'en', 'official'), $name));
        $second = self::publish(self::c(SlotKey::existence(self::unit()), 'exists'));

        $this->signedIn()->get("/geography/k/{$second}/publications?after=" . ($first - 1) . '&limit=1&date=2020-01-01')
            ->assertOk()
            ->assertInertia(function (Assert $page) use ($first, $second, $unit, $name): void {
                $page->component('ReferenceGeography/Publications', false)->where('knownAt.position', $second)->where('nextAfter', $first);
                $entries = $page->toArray()['props']['entries'];
                $this->assertSame([$first], array_column($entries, 'position'));
                $this->assertSame(['position', 'recordedAt', 'kind', 'noticeKind', 'concernsPosition', 'correctsPosition', 'claimKinds', 'subjects', 'merges', 'detailUrl'], array_keys($entries[0]));
                $this->assertSame('revision', $entries[0]['kind']);
                $this->assertSame(['EXISTENCE', 'SOURCE_NAME'], $entries[0]['claimKinds']);
                $this->assertSame([['unitId' => $unit->value(), 'label' => ['value' => $name, 'kind' => 'source', 'language' => 'en'],
                    'placeUrl' => "/geography/k/{$second}/places/{$unit->value()}?date=2020-01-01"]], $entries[0]['subjects']);
                $this->assertSame("/geography/k/{$second}/publications/{$first}?date=2020-01-01", $entries[0]['detailUrl']);
            });
        $this->signedIn()->get("/geography/k/{$second}/publications?after={$first}&limit=1")
            ->assertInertia(fn (Assert $page) => $page->component('ReferenceGeography/Publications', false)->where('entries.0.position', $second));
        $this->signedIn()->get("/geography/k/{$second}/publications?after={$second}")
            ->assertInertia(fn (Assert $page) => $page->component('ReferenceGeography/Publications', false)->where('entries', [])->where('nextAfter', null));
        $this->signedIn()->get("/geography/k/{$first}/publications?after=" . ($first - 1))
            ->assertInertia(fn (Assert $page) => $page->component('ReferenceGeography/Publications', false)
                ->where('entries.0.position', $first)->where('nextAfter', null)->has('entries', 1));
    }

    public function test_history_validation_and_position_beyond_the_knowledge(): void
    {
        $p = self::publish(self::c(SlotKey::existence(self::unit()), 'exists'));
        $this->signedIn()->get("/geography/k/{$p}/publications?after=-1")->assertSessionHasErrors('after');
        $this->signedIn()->get("/geography/k/{$p}/publications?limit=0")->assertSessionHasErrors('limit');
        $this->signedIn()->get("/geography/k/{$p}/publications?limit=101")->assertSessionHasErrors('limit');
        $this->signedIn()->get('/geography/k/' . (self::last() + 1) . '/publications')->assertNotFound();
    }

    public function test_publication_detail_shows_its_approval_status_as_known_at_the_position(): void
    {
        $first = self::publish(self::c(SlotKey::existence(self::unit()), 'exists'));
        $second = self::publish(self::c(SlotKey::existence(self::unit()), 'exists'));

        $this->signedIn()->get("/geography/k/{$second}/publications/{$first}")
            ->assertOk()
            ->assertInertia(function (Assert $page) use ($first, $second): void {
                $page->component('ReferenceGeography/Publication', false)->where('knownAt.position', $second)->where('entry.position', $first);
                $approval = $page->toArray()['props']['approval'];
                $this->assertSame(['status', 'knownAt', 'correctedAt', 'events'], array_keys($approval));
                $this->assertSame('approved', $approval['status']);
                $this->assertSame($second, $approval['knownAt']);
                $this->assertSame([], $approval['events']);
            });
        $this->signedIn()->get("/geography/k/{$first}/publications/{$second}")->assertNotFound();
        $this->signedIn()->get("/geography/k/{$second}/publications/0")->assertNotFound();
    }

    public function test_a_place_lists_its_publications_newest_first_with_their_approval_status(): void
    {
        $unit = self::unit();
        $first = self::publish(self::c(SlotKey::existence($unit), 'exists'));
        self::publish(self::c(SlotKey::existence(self::unit()), 'exists'));
        $third = self::publish(self::c(SlotKey::sourceName($unit, 'gazette', 'en', 'official'), self::uniqueName()));

        $this->signedIn()->get("/geography/k/{$third}/places/{$unit->value()}?date=2020-01-01")
            ->assertOk()
            ->assertInertia(function (Assert $page) use ($first, $third): void {
                $page->component('ReferenceGeography/Place')->where('publicationsMore', false)
                    ->where('publicationsUrl', "/geography/k/{$third}/publications?date=2020-01-01");
                $this->assertSame([
                    ['position' => $third, 'kind' => 'revision', 'approvalStatus' => 'approved', 'detailUrl' => "/geography/k/{$third}/publications/{$third}?date=2020-01-01"],
                    ['position' => $first, 'kind' => 'revision', 'approvalStatus' => 'approved', 'detailUrl' => "/geography/k/{$third}/publications/{$first}?date=2020-01-01"],
                ], $page->toArray()['props']['publications']);
            });
        $this->signedIn()->get("/geography/k/{$first}/places/{$unit->value()}?date=2020-01-01")
            ->assertInertia(fn (Assert $page) => $page->component('ReferenceGeography/Place')->where('publications.0.position', $first)->has('publications', 1));
    }

    public function test_a_place_with_more_than_twenty_publications_shows_twenty_and_says_there_are_more(): void
    {
        $unit = self::unit();
        $positions = [self::publish(self::c(SlotKey::existence($unit), 'exists'))];
        for ($i = 1; $i <= 20; $i++) {
            $positions[] = self::publish(self::c(SlotKey::sourceNameValue($unit, 'gazette', 'en', 'alternative', "alias {$i}"), 'x'));
        }
        $last = end($positions);

        $this->signedIn()->get("/geography/k/{$last}/places/{$unit->value()}?date=2020-01-01")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('ReferenceGeography/Place')
                ->where('publicationsMore', true)
                ->has('publications', 20)
                ->where('publications.0.position', $last)
                ->where('publications.19.position', $positions[1]));
    }
}
