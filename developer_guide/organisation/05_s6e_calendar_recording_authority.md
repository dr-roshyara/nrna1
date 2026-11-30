# 05 — S-6e: the calendar-recording authority (who may set the organisation's time zone)

> **Status:** implemented on branch `organisation/s6e-calendar-recording-authority` (plan Rev 2.1, approved by D-452). Development and test only (D-288). **Independent implementation review: ACCEPT WITH CHANGES; all findings fixed test-first (D-453). Awaiting the Principal's acceptance.** No production code calls the calendar commands yet.

## Purpose
Before S-6e, `CalendarAuthority` had no implementation (D-376, D-416), so no real organisation could record its time zone, and `OrganisationCalendarQuery::today()` always answered `NotEstablished`. S-6e builds and binds the one authority D-381 names: **the founding registrar, and only the founding registrar**, may record the two calendar acts. It proves in a PostgreSQL end-to-end test that afterwards `today()` answers a date.

What S-6e does **not** do: no page, no HTTP edge, no established-existence flow (D-449). A caller tripwire keeps the calendar commands without production callers until the page (S-6e-2) or S-6c-2b is authorised (D-452 Q-E4). Outside tests, no organisation obtains a "today" yet.

## Where it fits
```
Organisation Application        EstablishTimeZoneHandler / RecordEstablishedExistenceHandler
  (no Governance import, D-376)        │ read the clock ONCE ($at), then
                                       ▼
                                 CalendarAuthority::mayRecord(org, actor, act, $at)      ← port (Organisation)
                                       │
Organisation Infrastructure      GovernanceFoundingRegistrarCalendarAuthority             ← the ONE implementation
                                       │ day = ZoneRules::localDateOf(Etc/GMT+12, $at) → GovernanceDays::dayOf
                                       ▼
Governance Application (published) FoundingRegistrarQuery::isFoundingRegistrar(org, R, day): bool
                                       │ close, then read (KnowledgeBoundaryQuery)
                                       ▼
Governance Application (internal)  FoundingRegistrarEligibility  ◄── also used by FoundingRegistrarRecordingAuthority (GB-1)
```

## Key files
| File | Role |
|---|---|
| `app/Contexts/Organisation/Application/Calendar/Ports/CalendarAuthority.php` | The port; since S-6e it takes `Instant $at` (D-452 Q-E1) |
| `app/Contexts/Organisation/Application/Calendar/EstablishTimeZoneHandler.php`, `RecordEstablishedExistenceHandler.php` | Pass the instant they already read; ask before any repository access |
| `app/Contexts/Organisation/Infrastructure/Calendar/GovernanceFoundingRegistrarCalendarAuthority.php` | The adapter towards Governance's published query |
| `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php` | Binds `CalendarAuthority` → the adapter |
| `app/Contexts/Governance/Application/Organisational/FoundingRegistrarQuery.php` | Governance's published question (listed in `tests/Architecture/baselines/published-language.json`) |
| `app/Contexts/Governance/Application/Organisational/FoundingRegistrarEligibility.php` | The shared rule: holder, commencement, filed documents (no office) |
| `app/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthority.php` | GB-1's internal recording authority, now delegating to the shared rule, office check unchanged |

## Design decisions (D-452)
- **Q-E1 (a):** the authority is asked about the instant the handler already read, so the authority day and the recorded instant are the same moment. The adapter reads no clock. The Governance boundary close reads the database clock separately; that is a different question ("is knowledge closed now").
- **Q-E2 (a), a named single-purpose exception:** before the zone exists the organisation has no local date. The authority day is the calendar date of `$at` in `Etc/GMT+12` (UTC−12, the earliest local date on Earth; POSIX sign inversion: `Etc/GMT+12` is *behind* UTC), computed **only** through `ZoneRules::localDateOf`. The check therefore never accepts an act before the registrar's commencement in any zone. A correct refusal can last up to **26 hours** after local commencement (UTC+14); a retry then succeeds. This narrowly overrides D-356 and D-426 (1) for this check only. **It is not a precedent and never a fallback for `today()`.**
- **Q-E3 (a):** both calendar acts use the same rule and the same day (D-381).
- **Q-E4 (a):** caller tripwire (`tests/Architecture/OrganisationCalendarCallerTest.php`).
- **Q-E5 (a):** the published query closes the knowledge boundary, then reads (D-357, D-366). If the boundary is not closed, it answers `false`. Inside an open transaction the close throws `\LogicException`, which propagates.
- **D-S1 (A):** the eligibility rule was extracted once, behaviour-preserving, rather than copied. Characterisation tests pinned GB-1's exact answers, reasons, office precedence and read order first. **Disclosed deviation (S6EI-3, accepted by D-453 (2)):** the class exposes four step methods (`registrarOf`, `isHolder`, `hasCommenced`, `firstUnfiledDocument`) plus `isEligible`, not the plan's two steps. The order of the steps therefore lives in two places (`isEligible` and the authority's `check`), so a change to the rule must touch both.
- **D-S2:** operational failures (store, `ZoneRulesUnusable`), a tenant mismatch (`NotTheRoutedOrganisation`), integrity errors and programming errors **propagate**. Nothing is caught, so nothing becomes `true` or `false` by accident; the handlers ask before any write, so nothing is recorded. Under this choice an outage reaches the caller as an exception, not as `Unavailable`.
- **The query stays `bool` (D-433).** `false` is never final: it collapses "boundary not closed" (transient), "undetermined" (D-167: no registrar yet, a document not yet filed) and "refused". The query's docblock lists these consumer obligations.

## How it works (from the committed code)
```php
// GovernanceFoundingRegistrarCalendarAuthority::mayRecord — only the two decided acts, no default arm (S6EI-2)
return match ($act) {
    CalendarAct::EstablishTimeZone, CalendarAct::RecordEstablishedExistence => $this->isFoundingRegistrarOn($organisation, $actor, $at),
};

// … isFoundingRegistrarOn
$date = $this->zoneRules->localDateOf(ZoneId::fromString(self::EARLIEST_DATE_ZONE), $at);   // 'Etc/GMT+12'
$day = GovernanceDays::dayOf($date->year(), $date->month(), $date->day());

return $this->registrars->isFoundingRegistrar($organisation, $actor->value(), $day);
```
```php
// FoundingRegistrarQuery::isFoundingRegistrar
$person = PersonRef::fromString($personRef);   // malformed → \InvalidArgumentException before any read
$on = Day::of($day);
if (!$this->knowledge->asKnownNow($organisation)->isClosed()) {
    return false;
}
return (new FoundingRegistrarEligibility($this->registrars, $this->filed))->isEligible($organisation, $person, $on);
```
`ActorId` carries R, Identity's reference, which is the registrar's Governance `PersonRef` (D-433 Q-6). The bootstrap binding is never consulted (D-391 (5)).

## How to use / extend
- **Do not call the calendar handlers from production code** until the page or S-6c-2b is authorised. That change must update `OrganisationCalendarCallerTest`'s allow-list deliberately, under its own decision.
- **A new consumer of `FoundingRegistrarQuery`** must honour its docblock obligations: `false` is not final; it is not a recording authority (the office is not checked); ask outside any transaction; exceptions propagate.
- **Do not reuse `Etc/GMT+12` elsewhere.** `OrganisationCalendarConversionGuardTest` allows that literal only in the adapter, and allows instant → date conversion only in `PhpIanaZoneRules`.
- **A second `CalendarAuthority` implementation** fails `OrganisationCalendarAuthorityBindingTest`. Replacing the authority needs a decision, and the guard is changed, never deleted (S-6 plan R-4).

## Testing
- Unit:
  - `tests/Unit/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthorityTest.php` (characterisation);
  - `tests/Unit/Contexts/Governance/Application/Organisational/FoundingRegistrarEligibilityTest.php`;
  - `…/FoundingRegistrarQueryTest.php`;
  - `tests/Unit/Contexts/Organisation/Calendar/Infrastructure/GovernanceFoundingRegistrarCalendarAuthorityTest.php`, covering the day boundary at 11:59:59 / 12:00:00 UTC, the 26-hour window, a spy `ZoneRules`, and propagation;
  - the two handler tests (instant passed; authority asked before any repository call).
- Architecture:
  - `OrganisationCalendarAuthorityBindingTest` (replaces the old absence test);
  - `OrganisationCalendarCallerTest`;
  - `OrganisationCalendarConversionGuardTest`;
  - `GovernanceRecordingAuthorityBoundaryTest`, extended to the shared rule and the query.
- PostgreSQL, on the isolated harness only:
  - `tests/Feature/Contexts/Organisation/Calendar/S6eCalendarAuthorityEndToEndTest.php` founds two synthetic organisations through S-6c-1's real path;
  - it routes like Platform's E-2 job middleware and uses the production container;
  - it checks: refusals with nothing recorded, tenant mismatch, open transaction, the registrar establishing `Europe/Berlin`, `today()` answering, isolation, before commencement, and a naming decision not filed (with a control that succeeds once it is filed).
  - Run the whole Organisation PostgreSQL directory, `tests/Feature/Contexts/Organisation` (65 tests); the harness's default suite does not include it.

  ```bash
  MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation/Calendar/S6eCalendarAuthorityEndToEndTest.php
  ```
- Evidence (19 planted faults, the review fixes in 09a–09i): `docs/publicdigit/organisation/evidence/2026-11-29-pbdigit419-s6e/`.

## Pitfalls
- **Never wrap the calendar command in a transaction.** The Governance boundary close throws inside one; that is a programming error and propagates.
- **"Nothing recorded" excludes `gov_decision_log_heads`:** the boundary close writes the head row by design.
- **The "document not filed" case is not produced by S-6c-1's path** (step 6 refuses before recording a registrar), but it IS reachable by INSERT: `gov_founding_registrars` has no foreign key to `gov_filed_documents`, and the append-only triggers block only UPDATE / DELETE / TRUNCATE. The end-to-end test builds it that way, with a control (S6EI-4). Never delete a filed document in a test; the trigger refuses it by design.
- **The harness's "full" suite does not include `tests/Feature/Contexts/Organisation`** (`phpunit.membership-pg.xml`). Run that directory explicitly (S6EI-1).
- **Adding a `CalendarAct` case** fails the adapter's enum pin, and an unhandled act raises `\UnhandledMatchError` (fail closed). A new act needs its own authority decision (S6EI-2).
- **The inspection connection in tests:** `OrganisationConnectionFactory` names a connection after the organisation, so releasing a routed operation also closes an inspection connection to the same organisation. Open and release per inspection.

## Administrator instructions
None: no migration, no new runtime setting. Production stays locked (D-288).

**Traceability:** PBDIGIT-419 · D-381, D-391 (5), D-416, D-426, D-433 (Q-1, Q-6), D-449, D-452 · plan `docs/plans/20261129-1516-s6e-calendar-recording-authority-tactical-design-plan.md` Rev 2.1 · reviews `docs/publicdigit/architecture/reviews/2026-11-29-pbdigit419-s6e-plan-independent-review.md`, `…-rev2-independent-validation.md`.
