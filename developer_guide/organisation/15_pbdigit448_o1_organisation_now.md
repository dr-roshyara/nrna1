# 15. O-1: the organisation's published "now"

**Story:** PBDIGIT-448 (O-1) · **Status:** implemented test-first on branch `organisation/pbdigit448-o1` (worktree `../nrna1-pbdigit448-o1`, base `e7eff1cae`) under the Principal's GO-2 (D-552). Independent review ACCEPT WITH CONDITIONS (evidence and record fixes only, applied in fix-up O-1b). Awaiting the Principal's acceptance; not merged. · **Plan:** `docs/plans/20261210-1830-pbdigit448-o1-organisation-published-now-plan.md` Rev 1.5.2 (rulings D-551: Q-O1-1 YES, Q-O1-2 (b)). · **Evidence:** `docs/publicdigit/organisation/evidence/2026-12-11-pbdigit448-o1/`.

## Purpose
Newsletter R1 fixes **one instant τ** for a whole send, read from the organisation's own clock (D-548, S-7 Q-1 (d)). Organisation already published the organisation's local **date** (`today()`, `localDateAt()`), but not its **instant**. O-1 adds exactly that, so a consumer never reads a second clock: `OrganisationCalendarQuery::now()`.

## Where it fits
- **Context and layer:** Organisation, Application, published language (`App\Contexts\Organisation\Application\Published\`).
- **Owner:** Organisation, of organisational time (D-418). The consumer is Communication's C-2, through its own `SendClock` port (not part of this story).
- **No new concept:** "now" is the existing `OrganisationClock` reading, exposed through the existing published query. There is no new port, clock or adapter.

## Key files
| File | Change |
|---|---|
| `app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php` | `now(TenantId): OrganisationNowAnswer`; docblock names "PL-13 O-1" as a second named additive change |
| `app/Contexts/Organisation/Application/Published/OrganisationNowAnswer.php` | new: the published answer |
| `app/Contexts/Organisation/Application/Published/CalendarRefusal.php` | docblock only: `now()` uses the vocabulary unchanged and never answers `BeforeCalendar` |
| `tests/Unit/Contexts/Organisation/Calendar/Published/OrganisationCalendarNowTest.php` | new: O-T1 … O-T6, O-T9, O-T10, X-8 |
| `tests/Feature/Contexts/Organisation/Calendar/PostgresOrganisationCalendarQueryTest.php` | two cases: O-T7, O-T7b |

## Design decisions
- **The clock is the organisation database's** `clock_timestamp()` (D-418), through `OrganisationDatabaseClock` on the routed connection. Never PHP's clock, the server's time zone or the developer machine.
- **The history is read first (O1P-2).** `OrganisationClock::now()` takes no organisation: its adapter reads whatever connection is routed. The routed time-zone history read (`RoutedOrganisationTimeZoneRepository::find`) is the only thing that ties the `$organisation` argument to that clock. So no path may read the clock before it.
- **No stored zone → `NotEstablished`, and the clock is not read** (D-551 Q-O1-1 YES). There is no fallback.
- **An instant has no zone.** The answer exposes no zone and no date; the local date of τ is asked separately through `localDateAt($organisation, τ)`. Hence `now()` never refuses `BeforeCalendar`, and does not consult a stored zone the installed rules cannot use (`localDateAt` refuses those).
- **Publication (D-551 Q-O1-2 (b)):** O-1 lists nothing in `tests/Architecture/baselines/published-language.json`. The first importing slice (C-2) lists the calendar types it imports (D-408's pattern, S-7 Q-6).

## How it works
```php
public function now(TenantId $organisation): OrganisationNowAnswer
{
    try {
        $stored = $this->timeZones->find($organisation);   // routing + established-organisation check
    } catch (CalendarStoreUnavailable) {
        return OrganisationNowAnswer::refused(CalendarRefusal::Unavailable);
    }
    if ($stored === null) {
        return OrganisationNowAnswer::refused(CalendarRefusal::NotEstablished);   // the clock is not read
    }
    try {
        $now = $this->clock->now();                          // once
    } catch (CalendarStoreUnavailable) {
        return OrganisationNowAnswer::refused(CalendarRefusal::Unavailable);
    }

    return OrganisationNowAnswer::at($now->epochMicros());
}
```
`NotTheRoutedOrganisation`, from either read, is **not** caught: it propagates (I-6), exactly as for `today()`.

`OrganisationNowAnswer` follows the `LocalDateAnswer` model: `at(int $epochMicros)`, `refused(CalendarRefusal)`, `isRefused()`, `epochMicros(): ?int`, `refusal(): ?CalendarRefusal`. No Domain type crosses (`Instant` stays internal).

## How to use it (a consumer)
```php
$now = $calendar->now($organisation);
if ($now->isRefused()) {
    // NotEstablished or Unavailable: refuse the operation, with that reason; never substitute another clock
    return Refusal::because($now->refusal());   // illustrative: your own refusal path
}
$tau = $now->epochMicros();
$date = $calendar->localDateAt($organisation, $tau);   // may refuse BeforeCalendar or Unavailable
```
Use one `now()` per operation and pass τ on: that is the point of the contract.

## Testing
- **Unit** (`OrganisationCalendarNowTest`, in-memory history and fake clocks): the fake clock is fixed at 1987-03-04, **far from real time**, so reading the application clock is caught (O-T1). Other cases: history before the clock; a not-routed error from either side propagates; unavailable history or clock; no zone (clock not read); exactly one read per call; tenant isolation (A has a zone, B none; no clock read for B); an unusable zone; a zone not yet in effect; the answer's exact API by reflection.
- **PostgreSQL** (isolated harness only, `scripts/testing/membership-pg.sh`): `now()` lies between two `clock_timestamp()` readings, an end-to-end wiring check only (both test databases share one cluster clock); `now(B)` while routed to A throws `NotTheRoutedOrganisation`.

## Pitfalls
- **Never read the clock first** "because the history read is slower": the history read is the tenant binding.
- **Never catch `NotTheRoutedOrganisation`** as `Unavailable`: a routing fault is a programming or wiring error, not an unavailable store.
- **Never derive a date from `epochMicros()` yourself** (no `date()`, no server zone). Ask `localDateAt()`.

**Traceability:** D-418 · D-548 (Q-1 (d)) · D-551 (Q-O1-1, Q-O1-2) · D-552 (GO-2) · S-7 plan §4, §8 (O-1) · PL-13 P2 · CLAUDE.md Rule 9.
