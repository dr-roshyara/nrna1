# 06 — PBDIGIT-430: a "known" zone is one the tzdb lists AND `\DateTimeZone` constructs

> **Status:** implemented test-first on branch `organisation/pbdigit430-iana-zone-known` (D-499: development and test only). Not merged and not accepted; acceptance and merge are separate acts.

## Purpose
`PhpIanaZoneRules::isKnown` used to treat every id in `\DateTimeZone::listIdentifiers(ALL_WITH_BC)` as a zone. Some PHP builds use the system tzdb. On those, the listing also names files in the zoneinfo directory that are not zones. On PHP 8.5.11 with tzdb 2026.3 these are `leapseconds` and `tzdata.zi`, which `new \DateTimeZone(...)` refuses. Such an id could pass the establish step (`EstablishTimeZoneHandler` → `isKnown`). Every later `localDateOf` would then throw an **unnamed** `DateInvalidTimeZoneException`. `OrganisationCalendarQuery::today()` and the S-6e authority check catch or propagate only the named `ZoneRulesUnusable`, so the raw exception would escape both.

## Where it fits
`app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php` is the P2 adapter behind the Application port `ZoneRules` (guide 03). The port's contract, "whether the installed rules know this zone identifier (exact)", is unchanged; the adapter now honours it.

## Key files
| File | Change |
|---|---|
| `app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php` | `isKnown` filters the listing through `constructs()`; docblock line |
| `tests/Unit/Contexts/Organisation/Calendar/Infrastructure/PhpIanaZoneRulesTest.php` | two tests (see Testing) |
| `docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/` | needs log, briefing, RED/GREEN, regression evidence |

## Design decisions
- **Intersection, not construction alone.** `new \DateTimeZone('europe/berlin')` succeeds (construction ignores case), but identifiers are exact (`PhpIanaZoneRulesTest.php:44`). So the known set stays the listing, minus what does not construct.
- **No hard-coded names.** Non-zone entries are found by trying to construct them, so other builds' extra files are excluded as well.
- **Memoised once per instance**, as before: one construction pass over about 600 ids.
- **Narrow catch:** only `\DateInvalidTimeZoneException` (PHP ≥ 8.3, `composer.json` `^8.3`); any other error propagates.
- **Silent:** `isKnown` still writes no warning (R2-3). A non-zone id in `localDateOf` now takes the existing path: `ZoneRulesUnusable` plus one operator warning.
- **Must stay known:** tzdb fixed-offset zones (review P2-10 b), in particular `Etc/GMT+12`, which the founding-registrar authority uses (D-452 Q-E2), and deprecated links such as `US/Pacific`.

## How it works
```php
public function isKnown(ZoneId $zone): bool
{
    $this->known ??= array_fill_keys(array_filter(\DateTimeZone::listIdentifiers(\DateTimeZone::ALL_WITH_BC), self::constructs(...)), true);

    return isset($this->known[$zone->value()]);
}

private static function constructs(string $id): bool
{
    try {
        new \DateTimeZone($id);

        return true;
    } catch (\DateInvalidTimeZoneException) {
        return false;
    }
}
```
Building `\DateTimeZone` here is allowed: this file is the one exempt converter in `OrganisationCalendarConversionGuardTest` (D-356, D-453).

## How to use / extend
Nothing changes for callers. If a future rule narrows "known" further (for example, excluding deprecated links), change it **here only**, add the case to the invariant test, and record the decision first. Never fall back to a default zone or UTC (D-369, D-426).

## Testing
- `test_a_listed_tzdb_entry_that_is_not_a_zone_is_not_known`: over the **whole** installed listing, every id `isKnown` accepts must construct. `leapseconds` and `tzdata.zi` are not known; `Etc/GMT+12` and `US/Pacific` are; no warning.
- `test_a_listed_entry_that_is_not_a_zone_is_unusable_by_name_with_one_operator_warning`: `localDateOf('leapseconds', …)` throws `ZoneRulesUnusable` and writes exactly one warning.
- Run: `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation`. Calendar PostgreSQL tests: `scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation/Calendar` (isolated harness).

## Pitfalls
- These tests depend on the platform tzdb. Where the build does not list `leapseconds`, its assertion passes trivially. The whole-listing invariant is the real guard.
- A worktree needs its own `vendor/` (copy it, e.g. `cp -a --reflink=auto`). A symlinked `vendor/` makes Composer's autoloader load the **main tree's** `app/`, so the tests would not test your change.

## Traceability
PBDIGIT-430 · D-471, D-499 (+ annotation) · PL-13 P2 (D-424; plan `20261127-1139-…` R2-3) · D-452 Q-E2 · plan `docs/plans/20261204-0635-pbdigit430-iana-zone-known-plan.md` · commits RED `020291b21`, GREEN `c15539b53`.
