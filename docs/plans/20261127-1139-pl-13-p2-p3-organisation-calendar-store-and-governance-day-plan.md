# PL-13 P2/P3: the Organisation calendar store, the date ↔ Day conversion and "today" (implementation plan)

## 1. Status
**ACCEPTED (Rev 2.3; D-421, 2026-11-27) — IMPLEMENTATION NOT AUTHORISED.**
- The two-phase `UnitsAsAt` contract is decision **D-420**.
- **P3a:** go given 2026-11-27; implemented and tested in worktree branch `governance/pl13-p3a-governance-days`; independent review ACCEPT WITH CHANGES, with its findings addressed; **ACCEPTED for development and test (D-422); MERGED into `election-flow-updated` (`3ef8b165b`) and verified in the main tree (Architecture: only the 4 known PBDIGIT-358 failures).**
- **P2:** go given 2026-11-27; implemented and tested in worktree branch `organisation/pl13-p2-calendar-store` (guide `organisation/03`); independent review ACCEPT WITH CHANGES, findings fixed (self-verified); **ACCEPTED for development and test (D-424); MERGED into `election-flow-updated` (`c18cdf2e1`) and verified in the main tree (Architecture: only the 4 known PBDIGIT-358 failures; evidence `25`).**
- **P3b is split by D-425 (2026-11-27), amending this plan:**
  - **P3b-1:** Governance's `OrganisationDays::today` only (port, adapter over `OrganisationCalendarQuery::today()` and `GovernanceDays`, binding, baseline). **Authorised for development and test.**
  - **P3b-2:** the two-phase `UnitsAsAt` (§3 P3b), `existenceStart`, and the refusals `ExistenceNotEstablished` / `BeforeEstablishedExistence`. **DEFERRED; not in the minimum target (D-423).** The §3 P3b text below stays as the design for P3b-2.
  - **Until P3b-2:** D-336's restriction stays unenforced by the interim adapter, as D-336 (2) documents.
- **D-426 (2026-11-27) amends D-425: P3b-1 is DEFERRED too.** No code was written. It has no consumer in the minimum target, since Communication and Deliberation take `GovernanceDays::dayOf(OrganisationCalendarQuery::today())` through published contracts, within their own slices. **All of P3b moves to PBDIGIT-418.** **The plan is COMPLETE for P1, P3a and P2**; its §3 P3b text stays as the design for PBDIGIT-418.
- *(Note from the review follow-up, P3a-2: I-2's exemption for `DateOrdinal` is not used. That file contains nothing the guard forbids, so the guard scans it; an exemption is a permission, not an obligation.)*

*(Until 2026-11-27 this plan was a candidate: "CANDIDATE — NOT ACCEPTED — IMPLEMENTATION NOT AUTHORISED".)*

| Rev | Date | Change |
|---|---|---|
| 1 | 2026-11-27 | first candidate, from the discovery report |
| 2 | 2026-11-27 | **addresses independent-review findings F-1 … F-12** (`docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-candidate-plan-independent-review.md`, verdict REVISE). **F-1 option (a)**, as authorised by the Principal, is adopted. D-371 ↔ D-417 reconciled by **D-419**. Resolution table: §14 (`f6b473023`) |
| **2.1** | 2026-11-27 | **corrects a conflict with D-356 and D-336 (3)** (found by Session A; Rev 2 at `f6b473023`).<br>• **The error:** Rev 2 placed the pre-existence refusal in `RecordingPipeline` and left `UnitsAsAt` and its contract test unchanged. **D-356 places that refusal in the interim `UnitsAsAt`**, and D-336 (3) requires `UnitsAsAtContractTestCase` to be extended.<br>• **The correction:** the existence start is still resolved **before the lock** (F-1 option (a), D-339), by the two handlers, and is **passed in memory as an explicit argument** to `UnitsAsAt::asAt`. The adapter applies the refusal and returns a typed `UnitsAnswer` (F-2). The contract test is extended.<br>• `RecordingPipeline` is no longer changed. No decision is changed. Go: the Principal, 2026-11-27 (`2e37fc0ab`) |
| **2.2** | 2026-11-27 | **addresses the second independent review's N-1 … N-8** (`docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-rev-2-1-second-independent-review.md`, ACCEPT WITH CHANGES).<br>• **N-1 option (a):** a **two-phase `UnitsAsAt`**. `prepare(organisation): UnitsView` runs before the lock and sources the existence start itself; the pure `UnitsView::asAt(day): UnitsAnswer` runs inside the lock. No caller passes an Organisation fact.<br>• **N-2:** P2 does **not** modify `manifest.json`.<br>• **N-3 … N-8:** precedence, the lock-aware double, zone failures, stale documents, Day-0 defaults, wording.<br>Story **PBDIGIT-416**. Go: the Principal, 2026-11-27. Resolution: §15 (`91c0d1475`) |
| **2.3** | 2026-11-27 | **addresses the focused review's R2-1 … R2-10** (`docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-rev-2-2-focused-independent-review.md`, ACCEPT WITH CHANGES, no blocker):<br>• **R2-1:** the Day-0 default also goes in `GovernancePostgresTestCase`, listed as a 20th file;<br>• **R2-2:** the non-routed case is adapter-specific; the purity test works from outside;<br>• **R2-3:** `ZoneRulesUnusable`, with the warning written in Infrastructure;<br>• **R2-4:** a token-based provenance test and a private constructor;<br>• **R2-5:** the draft decision in §16, to be recorded as D-420 with plan acceptance;<br>• **R2-6 … R2-10:** precedence rows, R-12 wording, the marker, the demo note, `today` routing, the spies.<br>**Text and specification only; the design is unchanged.** Go: the Principal, 2026-11-27. Resolution: §17 |

**Basis:**
- the discovery report `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-discovery-report.md`;
- PL-13 plan v4.1 §11 (D-382);
- the master plan rev 4 gate GB-3 (D-411).

**Decisions:**
- **D-415:** P3 split into P3a and P3b; P3a in Governance Application/PublishedLanguage (amends D-412's placement clause only).
- **D-416:** the calendar-recording authority is a separate follow-on, planned with S-6.
- **D-417:** fail closed when existence is not recorded; its outcome wording is corrected by **D-419**:
  - not recorded, or a day before existence → a **named refusal**;
  - **waiting** only when the answer cannot be determined.
- **D-418:** the organisation database's clock.

**Story:** PBDIGIT-416.

**Still needed before any go:**
1. ~~a focused independent review of Rev 2.2~~ (done: ACCEPT WITH CHANGES, `961a3d816`; addressed by this Rev 2.3);
2. ~~plan acceptance, together with recording the draft decision in §16 as D-420~~ (done: **D-420** recorded; plan accepted as **D-421**);
3. **a separate go per slice** (still needed: P3a first).

## 2. Objective
- **P3a:** one published, pure conversion between calendar dates and Governance `Day` (D-412).
- **P2:**
  - persist the organisation calendar (P1's two aggregates) in each organisation's own database, with real IANA zone rules and the organisation database's clock (D-418), behind the existing ports;
  - add Organisation's published "today".
- **P3b:**
  - give Governance the organisation's "today" and its existence start as `Day`s;
  - **deliver D-336's restriction in the interim `UnitsAsAt`, as D-356 requires:** days before the existence start are refused, and so is an organisation with no recorded existence (D-371, D-419). The port is two-phase: prepared before the lock, answered inside it. This happens **without any other-context I/O inside the decision lock** (D-339).

## 3. Scope by slice (each needs its own go; proposed order P3a → P2 → P3b)

### P3a: the conversion (Governance)
**In scope:**
- `GovernanceDays::dayOf(int $y, int $m, int $d): int` and `dateOf(int $day): array{0:int,1:int,2:int}`;
- pure integer days-from-civil arithmetic: no `DateTime*`, no `calendar` extension, nothing forbidden by `GovernanceOrganisationalPurityTest`;
- D-412: 0001-01-01 = 0; non-negative; years 1 … 9999 (D-375);
- the guard of I-2 (§5).

**Files (proposed):**
- `app/Contexts/Governance/Application/Organisational/PublishedLanguage/GovernanceDays.php`;
- `tests/Unit/Contexts/Governance/Application/Organisational/PublishedLanguage/GovernanceDaysTest.php`, whose `DateTimeImmutable` cross-check is allowed because it lives under `tests/`;
- `tests/Architecture/GovernanceDayConversionGuardTest.php`;
- `tests/Architecture/baselines/published-language.json`, only if the A-3 ratchet requires an entry for the new published type;
- guide `developer_guide/governance/24_…`.

**`GovernanceOrganisationalPurityTest` constrains this file**, because it scans `Application/Organisational/**`.

### P2: the Organisation calendar store (Organisation)
**The Organisation Infrastructure skeleton** (created by P2; S-3 later adds to the same migration path; no order between P2 and S-3 is decided):
- `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/`, added to `config/organisation_routing.php` `migration_paths`;
- `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php`, registered in `config/app.php` next to the Governance providers. **Development and test only (D-288),** stated in its docblock as the Governance provider does.

**One migration (`…_500100_create_organisation_calendar`):**
- **`org_calendar_time_zones`** (organisation PK, version).
- **`org_calendar_time_zone_settings`** (organisation, sequence, zone_id, effective_from_us, reason, recorded_by, recorded_at_us):
  - `UNIQUE(organisation, sequence)`;
  - **a `BEFORE UPDATE OR DELETE` trigger that raises** (the append-only precedent of the Governance and Membership organisation migrations);
  - **a `BEFORE INSERT` trigger that raises unless `effective_from_us` is greater than the organisation's latest stored value**. The database enforces it, and the repository also refuses it before writing (F-7; second review F-7 note).
- **`org_calendar_established_existence`** (organisation PK, date, basis, supporting_refs jsonb, conflict jsonb, recorded_by, recorded_at_us):
  - the same append-only trigger.
- **Each table's `organisation` column** is constrained to the organisation database's own identity (`organisation_identity`, which the organisation migration set already provides). The exact form follows the existing organisation-migration precedent. A row for another organisation then cannot be written even by mistake (F-9).

**Adapters:**
- `PostgresOrganisationTimeZoneRepository` and `PostgresEstablishedExistenceRepository`, through Platform's published `RoutedOrganisationConnection` (`NotTheRoutedOrganisation` for any other organisation);
- `PhpIanaZoneRules`;
- `OrganisationDatabaseClock`: reads `clock_timestamp()` on the routed connection, as `GovernanceDecisionLogCloser` does. Any failure → `CalendarStoreUnavailable`.

**The published "today" (additive change to P1's published contract, named here):** `OrganisationCalendarQuery::today(TenantId): LocalDateAnswer`.
- It reads `OrganisationClock` **once** and answers like `localDateAt`.
- Its constructor gains `OrganisationClock`.
- Organisation owns its calendar *and* its clock (D-418), so no other context reads an organisation clock of its own.

**P1 application changes, named and in scope:**
- `EstablishTimeZoneHandler` and `RecordEstablishedExistenceHandler` read `$this->clock->now()` **inside** their `CalendarStoreUnavailable` handling, so that a database-clock failure becomes `Unavailable` (F-6b);
- **A vanished zone or an out-of-range date (N-5, F-6c):**
  - **Rev 2.3 (R2-3) replaces the detection and warning below.**
    - `ZoneRules::localDateOf` declares a named Application exception, **`ZoneRulesUnusable`** (`Organisation/Application/Calendar/Ports/ZoneRulesUnusable.php`). `PhpIanaZoneRules` throws it when the zone is no longer in the installed tzdb, or when the resulting year falls outside 1 … 9999.
    - **`PhpIanaZoneRules` writes the operator warning itself, in Infrastructure, at that throw** (`Log::warning`, with the zone id and the reason, never personal data). `isKnown` stays silent, so a mistyped zone id at the establish step (`EstablishTimeZoneHandler`) never raises a warning.
    - `OrganisationCalendarQuery` (Application) catches `ZoneRulesUnusable` and answers `refused(Unavailable)`. It uses no facade.

    *Superseded Rev 2.2 text, kept for traceability:* **detection:** `localDateAt` and `today` call `ZoneRules::isKnown($zone)` **before** `localDateOf`. A zone that is no longer known (for example after a tzdb upgrade removed it) answers `refused(Unavailable)`. A resulting year outside 1 … 9999 (`InvalidCalendarValue` from `CalendarDate`) is caught and also answers `refused(Unavailable)`;
  - **`ZoneRules`' docblock** names `ZoneRulesUnusable` as `localDateOf`'s only failure;
  - **`today` and routing (R2-10):** `today` first reads the time-zone history through the routed repository, so a non-routed organisation raises `NotTheRoutedOrganisation` **before any clock read**. It is never answered `Unavailable` (I-6). Only then does it read `OrganisationClock::now()` once;
- **Published-contract change, named (N-5):** `CalendarRefusal::Unavailable`'s docblock widens from "the store could not be read" to **"the answer cannot be produced now: the store or clock could not be read, or the stored zone or date is not usable with the installed zone rules; an operator must look"**.
  - **Model-integrity check:** a separate case would be a new value, not a new dimension. Every consumer reacts the same way (undetermined → wait, never a default), and the repair is operational in both cases. So no new case is added. If a consumer ever needs to react differently, that is a separate published-contract change.
- **Docblocks corrected:**
  - `OrganisationClock`, to D-418: "the organisation database's clock", not "the application's clock";
  - `OrganisationCalendarQuery`: "not bound in any provider in P1" becomes "bound by `OrganisationServiceProvider` (P2)" (N-6).

**Bindings:**
- the two repositories, `ZoneRules`, `OrganisationClock` and `OrganisationCalendarQuery`;
- **`CalendarAuthority` is NOT bound** (D-376, D-416).

**Files:**
- `app/Contexts/Organisation/Infrastructure/**`;
- the P1 files named above;
- `config/organisation_routing.php` (one line) and `config/app.php` (one line);
- **`database/migration-approvals/manifest.json` is NOT modified** (N-2; §8);
- `tests/Feature/Contexts/Organisation/Calendar/**` and `tests/Unit/Contexts/Organisation/Calendar/**`;
- guide `developer_guide/organisation/03_…`.

### P3b: Governance's "today" and the existence boundary in `UnitsAsAt` (Governance)
**The Governance port** `Application/Organisational/Ports/OrganisationDays`:
- `today(TenantId): DayAnswer`;
- `existenceStart(TenantId): ExistenceStart`.

The answers are Governance-owned types: `Day`, plus `Recorded(Day)` / `NotRecorded` / `Undetermined`.

**Its Infrastructure adapter** `Infrastructure/Organisational/PublishedCalendarOrganisationDays`:
- calls Organisation's published `OrganisationCalendarQuery` (`today`, `establishedExistence`) and converts dates only through `GovernanceDays`;
- **reads no clock of its own** (F-3);
- **is the only `app/` class that constructs `ExistenceStart::recorded(...)`** (architecture test, §7 P3b-9).

**The two-phase `UnitsAsAt` port (Rev 2.2, N-1 option (a); D-276, D-336, D-339, D-356, D-371, D-419).**

`UnitsAsAt` stays "Organisation's answer" (D-276). The adapter itself sources every fact it uses; **no caller passes an Organisation fact in.**
- **Phase 1, before the decision lock:** `UnitsAsAt::prepare(TenantId $organisation): UnitsView`.
  - It does all the I/O the answer needs.
  - The interim adapter:
    - checks the routed identity (D-339: `RoutedOrganisation::current()`; any other organisation → `NotTheRoutedOrganisation`);
    - obtains the existence start **itself**, through `OrganisationDays::existenceStart`.
- **Phase 2, inside the lock:** `UnitsView::asAt(Day $day): UnitsAnswer`.
  - **Pure, immutable, no I/O.**
  - `UnitsView` is a Governance Application `Ports` interface (`organisation(): TenantId`, `asAt(Day): UnitsAnswer`). Its implementations live only in Infrastructure and `tests/` (architecture test, §7 P3b-9).
  - The interim view, `InterimRootUnitsView` (Infrastructure, final), holds the organisation, its root unit and the `ExistenceStart`. It answers:
    - `Recorded(s)` and `day < s` → `beforeExistence`;
    - `Recorded(s)` and `day ≥ s` → `active(ActiveUnits with the root unit)`;
    - `NotRecorded` → `existenceNotEstablished`;
    - `Undetermined` → `undetermined`.
- **`UnitsAnswer`** (Governance Application `Ports`): `active(ActiveUnits)` | `beforeExistence()` | `existenceNotEstablished()` | `undetermined(string)`. **An empty `ActiveUnits` never stands for "refused" or "undetermined" (F-2).**

**In the two handlers that read units** (`EstablishOrganHandler`, `AttachUnitHandler`; the only callers in `app/`, already verified):
- `$view = $this->units->prepare($organisation)` **before** `$this->pipeline->run(...)`;
- the closure calls `$view->asAt($day)` and maps the answer:
  - `beforeExistence` → `ApplicationRefusal::BeforeEstablishedExistence`;
  - `existenceNotEstablished` → `ApplicationRefusal::ExistenceNotEstablished`;
  - `undetermined` → `GovernanceOutcome::waiting(...)`;
  - `active` → the domain call as today.
- The closures' return type widens from `Changes|ApplicationRefusal` to `Changes|ApplicationRefusal|GovernanceOutcome`. `RecordingPipeline` already accepts that, and `PostgresGovernanceStore::decide` rolls back when `commit()` is not called, so a `waiting` records nothing.
- A defensive check: `$view->organisation()` equals the command's organisation, otherwise `NotTheRoutedOrganisation`.

**`RecordingPipeline` is not changed. No other handler changes.**

**Why this is safe:**
- **Ownership (N-1):** the existence fact reaches the answer only through the adapter that owns the answer.
  - **Construction is restricted in two ways (R2-4):**
    - `ExistenceStart` has a **private constructor**, so it is built only through its named constructors;
    - the I-14 provenance test (§7 P3b-9) restricts where `ExistenceStart::recorded` is called and where `UnitsView` is implemented.
  - **The test is a token scan, not proof:** reflection, `eval` or dynamically built class names are not detectable textually and are left to review.
  - **Forward note:** S4's view must not call `ExistenceStart::recorded` itself; if it needs to, I-14 is revised in S4's plan.
- **Staleness (D-378):** existence is recorded at most once in EP-01, by an atomic `add`, and never changed. A view prepared before the lock therefore can go stale only in one direction, from "not recorded" to "recorded", and that fails closed. If existence is recorded between `prepare` and the lock, the act is refused or waits, which is fail-closed; it is never recorded on a guessed start.
- **Lock (D-339):** inside the lock the closure reads Governance's own store, as today. **There is no other-context I/O:** `asAt` on a prepared view is pure.
- **Failures:** a failed `prepare` happens outside any transaction, so it cannot abort the decision transaction.

**Contract (D-336 (3)):**
- `UnitsAsAtContractTestCase` becomes a contract over `prepare` + `asAt`. Its hooks:
  - `subject()`;
  - `twoOrganisations()`;
  - `anActiveDay()`;
  - **new:** `givenExistence(TenantId, ExistenceStart)`, which sets the adapter's *own* source of existence (the `InMemoryOrganisationDays` double for the interim adapter; S4's store later);
  - **new:** `aDayBefore(Day)`.
- **Every adapter passes it:** `InterimRootUnitsAsAt`, `InMemoryUnitsAsAt` (updated) via `InMemoryUnitsAsAtContractTest`, and later Organisation S4's adapter (D-276's retirement rule: same contract test).
- **The existing five cases are kept.** Each calls `givenExistence` for **both** organisations, with `Recorded(start)` on or before the active day (R2-2).
- **New cases, run against every adapter:**
  - day = start → `active`;
  - start − 1 → `beforeExistence`;
  - `NotRecorded` → `existenceNotEstablished`;
  - `Undetermined` → `undetermined`;
  - **purity, tested from outside (R2-2):** `prepare`, then change the source through `givenExistence`, then `asAt` must still give the **old** answer, and asking twice gives the same answer.
- **Adapter-specific, not in the shared contract (R2-2):** `prepare` for a non-routed organisation → `NotTheRoutedOrganisation`.
  - The in-memory double has no routing, and the interim contract subject always routes to the organisation asked, so this case cannot fail for every adapter.
  - It stays in `InterimRootUnitsAsAtTest`: the existing `test_f_r4_*` cases move from `asAt` to `prepare`.
  - S4's plan adds its own.

**New `ApplicationRefusal` cases:**
- `ExistenceNotEstablished` (D-371, D-419);
- `BeforeEstablishedExistence` (D-336).

**Test doubles (N-4, N-7):**
- the new `tests/…/Doubles/InMemoryOrganisationDays` (recorded / not recorded / undetermined / throws);
- `InMemoryUnitsAsAt` is updated to two phases;
- **The `Recorded(Day 0)` default is set in both base classes** that build the units double, so every existing expectation (days 0, 10, 40) is unchanged:
  - **`CommandTestCase`** (the 8 Unit files);
  - **`GovernancePostgresTestCase`** (`:84`), which feeds `$this->units` to all 11 Feature tests (R2-1).
- **The doubles themselves default to no recorded existence**, so fail-closed behaviour stays visible in any test that does not set it;
- **the lock-aware double:** `InMemoryGovernanceStore::decide` gains a decision depth (incremented and decremented around `$work()` in `try/finally`) and `isDeciding(): bool`;
- **the spies (R2-10):**
  - **`SpyUnitsAsAt`** wraps an adapter, records `isDeciding()` at every `prepare`, and returns a **spying view** that records `isDeciding()` at every `asAt`;
  - **source reads are observed in `InMemoryOrganisationDays`**, which records `isDeciding()` at every `existenceStart` call.

**The provider binding:** `OrganisationDays` → the adapter, in `GovernanceOrganisationalServiceProvider` (development and test only, D-288). `UnitsAsAt` stays bound to `InterimRootUnitsAsAt`.

**The published-language baseline:** entries for `OrganisationCalendarQuery`, `LocalDateAnswer`, `EstablishedExistenceAnswer` and `CalendarRefusal`, as imported by Governance **Infrastructure only**. Governance Application may not import Organisation, which `GovernanceOrganisationalPurityTest` already enforces.

**Files:**
- `app/Contexts/Governance/Application/Organisational/{ApplicationRefusal, EstablishOrganHandler, AttachUnitHandler}.php`;
- `…/Ports/{OrganisationDays, ExistenceStart, DayAnswer, UnitsAsAt, UnitsView, UnitsAnswer}.php`;
- `…/Ports/GovernanceUnitOfWork.php`: **docblock only**. The lock rule's list of permitted in-process reads names the prepared `UnitsView` (N-6);
- `app/Contexts/Governance/Infrastructure/Organisational/{PublishedCalendarOrganisationDays, InterimRootUnitsAsAt, InterimRootUnitsView, GovernanceOrganisationalServiceProvider}.php`;
- **tests:**
  - `tests/Unit/Contexts/Governance/Application/Organisational/Ports/{UnitsAsAtContractTestCase, InMemoryUnitsAsAtContractTest}.php`;
  - `tests/…/Doubles/{InMemoryUnitsAsAt, InMemoryOrganisationDays, InMemoryGovernanceStore, SpyUnitsAsAt}.php`;
  - `tests/Unit/Contexts/Governance/Infrastructure/Organisational/InterimRootUnitsAsAtTest.php`;
  - `CommandTestCase`;
  - **`tests/Feature/Contexts/Governance/Organisational/GovernancePostgresTestCase.php`** (a separate file: the Day-0 default; R2-1).
- **Every test that constructs the two handlers: 19 files (11 Feature + 8 Unit; verified by Session A).** They change only in construction, and the exact list is recorded in the RED evidence. **With `GovernancePostgresTestCase` that makes 20 files.**
- `app/Contexts/Organisation/Application/Calendar/Ports/{ZoneRules, ZoneRulesUnusable}.php` (P2; R2-3).
- **A new PostgreSQL base** `tests/Feature/Contexts/Governance/Organisational/GovernanceWithCalendarPostgresTestCase.php`: it migrates the Governance **and** Organisation calendar sets and binds the real adapters (§7 P3b-7). The existing base keeps `InMemoryUnitsAsAt`.
- `tests/Architecture/baselines/published-language.json`;
- `tests/Architecture/GovernanceUnitsViewProvenanceTest.php` (§7 P3b-9);
- **guides:**
  - `developer_guide/governance/25_…` (new);
  - **updated, because D-336 (2)'s documented limitation becomes the delivered rule (N-6):** `developer_guide/governance/15_s3_1c_6_interim_root_unit_and_n1_tests.md` and `developer_guide/organisation/01_root_unit_identity.md`.

## 4. Exclusions
- **Other slices:** S-3, S-4, S-5, S-6, S-7; MEM-06.
- **Authority:** any `CalendarAuthority` implementation (D-376; D-416: a separate follow-on, planned with S-6).
- **Not built:**
  - a time-zone change command (D-377);
  - correction or challenge of existence (D-378);
  - historical "as known at" answers;
  - **commands computing their recording day from "today"** (O-1);
  - a UI.
- **Not used:** `organisations.timezone`; any event or outbox for calendar facts.
- **Not changed:**
  - `RecordingPipeline` (Rev 2.1);
  - the decision-lock rule (D-339; option (b) of F-1 is not adopted);
  - the master plan;
  - the D-393 slice ids;
  - Membership's `DateOrdinal` and `StorableValidTime`.
- **Production:**
  - no production migration or deployment;
  - **no production recording of calendar facts before a correction or challenge procedure exists (D-371, D-378: a production gate)**;
  - no manifest signature.

## 5. Invariants
| Id | Invariant | Source |
|---|---|---|
| I-1 | `dayOf(0001-01-01) = 0` and `dayOf(1970-01-01) = 719 162`. `dateOf(dayOf(d)) = d` for every valid d. Days are non-negative. Years outside 1 … 9999, or invalid dates, are refused (`InvalidArgumentException`) | D-412, D-375 |
| I-2 | **One conversion for Governance `Day`.** No `app/` file other than `GovernanceDays` contains the 0001-01-01 offset (`719162`, after removing numeric separators) or `gregoriantojd` / `cal_to_jd` / `jdto*`. **Allowlist, with reasons:** Membership's `DateOrdinal` and `StorableValidTime` (decided Membership representation, EP-Q6 = T1, days since 1970; not Governance `Day`). Consumers that need a `Day` call `GovernanceDays`; they never hard-code the offset | D-356, D-412 |
| I-3 | Time-zone settings are append-only and forward-only: `UNIQUE(organisation, sequence)`; `effective_from` strictly increases; UPDATE or DELETE is refused by the database; a stale version → `ConcurrentChange` | D-369, D-379, plan v4.1 §4.3 |
| I-4 | Existence is recorded at most once per organisation (primary key); a second `add` → `AlreadyRecorded`; UPDATE or DELETE is refused by the database | D-378 |
| I-5 | Any store, connection **or clock** failure → `CalendarStoreUnavailable` inside Organisation, and `Unavailable` at its boundary. It is distinct from "none" and from a conflict, and nothing partial is written | plan v4.1 F-4 |
| I-6 | Each organisation's calendar lives only in its own database. A non-routed organisation → `NotTheRoutedOrganisation`, which propagates (§6) | D-339 |
| I-7 | The local date comes from the IANA rules of the organisation's zone. **No default zone, no UTC substitute, no `organisations.timezone`** | D-239 |
| I-8 | "today" and the existence start are answered only from the published query. No setting / before the calendar / unavailable → undetermined; existence not recorded → `NotRecorded`; never a default | D-357, D-167 |
| I-9 | **`UnitsAsAt` refuses days before the existence start** (D-356: in the interim adapter; every adapter, by contract). **The adapter sources the existence start itself in `prepare`; no caller supplies it** (N-1). **A Governance act that needs units:** a day before the recorded start → `BeforeEstablishedExistence`; existence not recorded → `ExistenceNotEstablished`; undetermined → waiting; **on or after the start → proceeds** | D-336, D-356, D-371, D-419 |
| I-10 | `CalendarAuthority` has no implementation in `app/` | D-376, D-416 |
| I-11 | The Governance and Organisation domains stay framework-free. **Governance imports Organisation's published types only, and only in Infrastructure.** P3a lives in Governance Application/PublishedLanguage, never in Infrastructure | A-1 … A-3, D-412, D-415 |
| I-12 | **The organisation's "now" is its database's clock.** `OrganisationDatabaseClock` is the only production `OrganisationClock`, and Governance reads no clock for "today" | D-418 |
| I-13 | **No other-context I/O inside the Governance decision lock.** `UnitsAsAt::prepare` (with its existence read) runs before `pipeline->run`. Inside `decide()` the closure reads Governance's own store, as today, plus the pure, prepared `UnitsView` | D-339, F-1, N-8 |
| I-14 | **Provenance:** in `app/`, only `PublishedCalendarOrganisationDays` calls `ExistenceStart::recorded` (whose constructor is private), and `UnitsView` is implemented only in Infrastructure (and `tests/`). Checked on tokens; reflection, `eval` and dynamic class names are left to review | D-276, N-1, R2-4 |

## 6. Failure semantics (F-6): exception → outcome, one test per row
**A. Organisation (P2)**

| Operation | Condition | Outcome |
|---|---|---|
| repositories `find` / `save` / `add` | the connection or query fails | `CalendarStoreUnavailable`; nothing written |
| repositories | organisation ≠ the routed one | `NotTheRoutedOrganisation` propagates (Platform's published exception, as in every existing routed adapter); nothing written |
| `OrganisationDatabaseClock::now` | the clock query fails | `CalendarStoreUnavailable` |
| `EstablishTimeZoneHandler`, `RecordEstablishedExistenceHandler` | the clock fails | `CalendarCommandOutcome::Unavailable`; nothing written |
| `localDateAt`, `today` | the store or clock is unavailable | `refused(Unavailable)` |
| `localDateAt`, `today` | no zone established / before the calendar | `refused(NotEstablished)` / `refused(BeforeCalendar)` |
| `localDateAt`, `today` | the stored zone is no longer in the installed tzdb (`PhpIanaZoneRules` throws `ZoneRulesUnusable` and logs the warning; Rev 2.3) | `refused(Unavailable)`; no fallback zone |
| `localDateAt`, `today` | the resulting year is outside 1 … 9999 (`PhpIanaZoneRules` throws `ZoneRulesUnusable` and logs the warning; Rev 2.3) | `refused(Unavailable)`; no `InvalidCalendarValue` reaches a caller |
| `establishedExistence` | unavailable / none | `refused(Unavailable)` / `refused(NotEstablished)` |

**B. Governance (P3b)**

| Existence start sourced by `prepare` (before the lock), and day | `UnitsView::asAt` answer (inside the lock) | Command outcome |
|---|---|---|
| `Recorded(s)`, day ≥ s | `active(units)` | the domain decides, as today |
| `Recorded(s)`, day < s | `beforeExistence` | `refused(BeforeEstablishedExistence)` |
| `NotRecorded` (the query answered `NotEstablished`) | `existenceNotEstablished` | `refused(ExistenceNotEstablished)` |
| `Undetermined` (`Unavailable`) | `undetermined` | `waiting(...)`; rolled back, nothing recorded |

| Other condition | Outcome |
|---|---|
| `prepare`: organisation ≠ routed, or `OrganisationDays` throws `NotTheRoutedOrganisation` | propagates before `pipeline->run`; no transaction is open, so nothing is recorded |
| `prepare`'s view is for another organisation than the command (defensive; precedence row 1a) | `NotTheRoutedOrganisation`; nothing recorded |

**Precedence (N-3), highest first, one test per row.** `prepare` runs before `pipeline->run`, so every attempt, including a replay or an unauthorised one, costs one existence read. That is accepted: it keeps `RecordingPipeline` unchanged, and the read is a single indexed lookup.

| # | Condition | Outcome |
|---|---|---|
| 1 | `prepare` throws (not routed) | the exception propagates |
| 1a | the prepared view's organisation ≠ the command's organisation (defensive; R2-6) | `NotTheRoutedOrganisation`, before `pipeline->run`; nothing recorded |
| 2 | the idempotency key is known with the same fingerprint | `replayed`, whatever the units answer would be |
| 3 | the key is known with another fingerprint | `refused(IdempotencyKeyReused)` |
| 4 | recording authority `Undetermined` / `Refused` | `waiting` / `refused(RecordingNotAuthorised)`, whatever the units answer would be |
| 5 | inside the lock, the key appears again | `replayed` / `refused(IdempotencyKeyReused)` |
| 6 | `EstablishOrgan`: the id is already used; then a basis refusal | `refused(IdAlreadyUsed)`; then the basis refusal. These come **before** the units answer (the closure order today, `EstablishOrganHandler`) |
| 7 | `AttachUnit`: an unknown organ; then a basis refusal (R2-6) | `refused(UnknownOrgan)` (`AttachUnitHandler.php:39-41`); then the basis refusal (l.43-45). Both come **before** the units answer (l.48) |
| 8 | the units answer: `beforeExistence` / `existenceNotEstablished` / `undetermined` | as the table above |
| 9 | `active` | the domain decides (`GovernanceRuleViolation` → `refusedByRule`) |

**Conversion in `PublishedCalendarOrganisationDays` (R2-6: a separate table)**

| Published answer | Governance answer |
|---|---|
| `establishedExistence`: a date | `ExistenceStart::recorded(GovernanceDays::dayOf(...))` |
| `establishedExistence`: `NotEstablished` / `Unavailable` | `NotRecorded` / `Undetermined` |
| a stored date that `GovernanceDays` rejects (cannot occur with valid data; defensive) | `Undetermined` → waiting |
| `today`: a date | `Day` via `GovernanceDays` |
| `today`: `Unavailable` / `NotEstablished` / `BeforeCalendar` | `Undetermined` |

## 7. Test-first plan (per slice; RED is recorded before each GREEN and honestly classified)

### P3a (unit)
1. `dayOf(1,1,1) = 0`.
2. `dayOf(1970,1,1) = 719 162`.
3. Leap days: 2000-02-29 and 2024-02-29 valid; 1900-02-29 invalid.
4. 9999-12-31 is the maximum; year 0 and year 10000 are refused.
5. Round trips over a sampled range, cross-checked against `DateTimeImmutable::diff` in the test only.
6. A negative day is refused by `dateOf`.
7. **The I-2 guard:**
   - it scans `app/**/*.php` with numeric separators removed, and fails on `719162`, `gregoriantojd`, `cal_to_jd` or `jdto` outside `GovernanceDays` and the allowlist;
   - **self-test:** a fixture string containing `719_162` is detected.
   - **Blind spots, stated in the test and the guide:** an offset computed at runtime, or a conversion through `DateTime` arithmetic, is not detectable textually. Review covers those.
8. **A planted fault:** offset + 1 fails tests 1, 2 and 5.

### P2 (unit + PostgreSQL in the isolated harness)
1. **`PhpIanaZoneRules`:**
   - a known and an unknown id;
   - a daylight-saving transition (`Europe/Berlin`);
   - the date line (`Pacific/Kiritimati` vs `Pacific/Pago_Pago`);
   - a local date different from UTC.
2. **The P1 port-contract tests, re-run against the PostgreSQL adapters:** a stale version, a duplicate `add`, create-when-exists.
3. **I-3, I-4 (append-only):**
   - an `UPDATE` and a `DELETE` on each table are refused by the database;
   - a duplicate `(organisation, sequence)` is refused;
   - a non-increasing `effective_from` is refused **by the database trigger** (a direct insert), and by the repository before writing.
4. **I-5 (unavailable):**
   - a revoked grant or a closed connection → `CalendarStoreUnavailable`, and nothing is written;
   - a clock failure in each handler → `Unavailable`, and nothing is written.
5. A round trip of both aggregates; settings order preserved; `jsonb` references compared by value.
6. **I-6 (isolation, strengthened):**
   - routed to B, `find`, `save` and `add` for A each throw `NotTheRoutedOrganisation`, and B's tables are unchanged;
   - a direct insert of a row for another organisation is refused by the identity constraint;
   - unrouted → refused.
7. **The query end to end on PostgreSQL:**
   - `localDateAt`, `today` and `establishedExistence` per §6 table A, one test per row;
   - **zone no longer known, or year out of range → `PhpIanaZoneRules` throws `ZoneRulesUnusable` and logs one operator warning → the query answers `Unavailable`** (N-5, R2-3);
   - **an unknown zone id at the establish step → `UnknownZone`, with no warning logged** (R2-3);
   - **`today` for a non-routed organisation → `NotTheRoutedOrganisation`, with no clock read** (R2-10; a spy clock records zero calls).
8. **I-12 (the clock):**
   - `OrganisationDatabaseClock` returns the database's `clock_timestamp()`; the test compares it with a value read on the same connection;
   - **a planted fault** substitutes PHP's `microtime` and is detected by a harness session whose clock differs from the application's. **The mechanism is fixed at RED time and recorded in the evidence.**
   - `today` is shown to use the bound clock (a double clock moved across local midnight changes the answer).
9. **Architecture:**
   - `CalendarAuthority` absence still green;
   - no `organisations.timezone` read in `app/Contexts/Organisation` **or** in Governance's P3b adapter;
   - the ratchet.
10. **A planted fault:** remove the version check → the concurrency test fails.

### P3b (unit + PostgreSQL)
1. **`OrganisationDays.today`:** a zone set → the local date as a `Day` via `GovernanceDays`; no zone / before the calendar / unavailable → `Undetermined`.
2. **`existenceStart`:**
   - recorded → `Recorded(Day)`;
   - not recorded → `NotRecorded`;
   - **store unavailable → `Undetermined`**;
   - **organisation not routed → `NotTheRoutedOrganisation` propagates** (also for `today`).
3. **The two-phase `UnitsAsAt` contract (D-336 (3), D-356), extended and run against `InterimRootUnitsAsAt` and `InMemoryUnitsAsAt`.** Existence is set through the adapter's *own* source (`givenExistence`), never passed to `asAt`:
   - **the boundary:** day = start → `active`; day = start − 1 → `beforeExistence`;
   - `NotRecorded` → `existenceNotEstablished`;
   - `Undetermined` → `undetermined`;
   - **never an empty `active` in place of these** (F-2);
   - `asAt` twice on one view → the same answer, with no further source reads;
   - `prepare` for a non-routed organisation → `NotTheRoutedOrganisation`;
   - the existing five cases still hold.
4. **The handlers, `EstablishOrganHandler` and `AttachUnitHandler`,** each row of §6 table B:
   - start day recorded;
   - start − 1 → `BeforeEstablishedExistence`;
   - not recorded → `ExistenceNotEstablished`;
   - undetermined → waiting;
   - **nothing is recorded in any refused or waiting case.**
5. **The precedence table (N-3):** one test per row 1, 1a, 2 … 9 of §6 B (for example, a replay while existence is undetermined → `replayed`; an unauthorised attempt while it is undetermined → `RecordingNotAuthorised`; a used id plus a day before existence → `IdAlreadyUsed`).
6. **I-13 (lock discipline; N-4):**
   - with the lock-aware `InMemoryGovernanceStore` (decision depth, `isDeciding()`), the spies assert that **`prepare` (recorded by `SpyUnitsAsAt`) and every `existenceStart` read (recorded by `InMemoryOrganisationDays`) happen while `isDeciding()` is false**, and that `asAt` (recorded by the spying view) happens while it is true;
   - **a planted fault** moves `prepare` into the decision closure → the test fails.
7. **PostgreSQL end to end** on the new `GovernanceWithCalendarPostgresTestCase` (both migration sets, real adapters), with **realistic dates converted by `GovernanceDays`** (for example existence 2026-01-15; acts on 2026-01-15 and 2026-01-14) (N-7):
   - on the start day → recorded;
   - the day before → refused;
   - a missing existence → refused;
   - a lost connection during `prepare` → nothing recorded.
8. **The `OrganisationDays` contract test** runs against the in-memory double and the real adapter.
9. **I-14 provenance (N-1, R2-4): `GovernanceUnitsViewProvenanceTest`.** It works on **PHP tokens** (`PhpToken::tokenize`), not on raw text:
   - `ExistenceStart::recorded(` is called in `app/` only in `PublishedCalendarOrganisationDays`, **whether reached through a `use` alias or a fully qualified name**;
   - `UnitsView` is implemented only under `app/Contexts/*/Infrastructure/` and `tests/`. This covers named classes, **anonymous classes** (`new class … implements`), **aliased imports**, and **lists of several interfaces after `implements`**;
   - **Governance Application contains no fully qualified `…\Governance\Infrastructure\…` or `…\Organisation\…` reference**, which closes the gap that `GovernanceOrganisationalPurityTest` checks only `use` imports;
   - **`ExistenceStart`'s constructor is private** (checked by reflection);
   - **self-test:** a fixture violating each rule is detected.
   - **Not detectable, left to review:** reflection, `eval`, and dynamically built class names.
10. **The baseline:**
    - the Organisation published types listed;
    - the A-3 ratchet green;
    - **Governance's Domain and Application import nothing from Organisation.**
11. **The existing suites stay green unchanged in expectation:** `CommandTestCase` defaults to `Recorded(Day 0)` (N-7). The 19 files that construct the two handlers are updated only in construction.
12. **A planted fault:** `<=` instead of `<` in `InterimRootUnitsView`'s boundary → test 3's start-day case fails.

## 8. Migration implications (F-5: corrected)
**The actual state, verified 2026-11-27:**
- `database/migration-approvals/manifest.json` is an **unsigned draft** (267 entries; no signature file; D-288 (B));
- the gate is skipped in `local` and `testing` (`UNPROTECTED_ENVIRONMENTS`), **unless the database carries the protected marker** (`EnvironmentAndMarkerClassifier`; R2-8);
- Membership's 10 organisation migrations are listed, but **Governance's 4 (`400100` … `400400`) are not**. That gap is recorded as **PBDIGIT-414** and is outside this plan.

**P2's migration:**
- it is named `…_500100_…` (no clash with `…_300x00` or `…_400x00`);
- it runs in the isolated PostgreSQL harness during RED/GREEN, **with no signature required there**;
- **P2 does NOT modify `manifest.json` and does not run `platform:migrations:manifest` (N-2).**
  - That command rewrites the manifest from *every* migration file. It would also add Governance's four missing files, which is PBDIGIT-414's unauthorised work.
  - It also requires `--ref/--by/--at` approval attributions, and D-288 (B) says placeholder approval fields are not an approval.
  - The manifest is the artifact D-288 identifies by its hash.
- **Instead, once the schema is final** (at the slice's VERIFY), the slice evidence records the **proposed entry**: the migration's path and its SHA-256.
- **The manifest update belongs to PBDIGIT-414 (or an explicitly authorised successor)**, together with the D-288 (A) migration-by-migration readiness review.
- **Signing belongs to the Human Arb Chief alone** (D-254, D-288), and is required before the migration runs against any **protected** database. Session A never signs, never edits the manifest and never marks a protected database.

**Environments:** development and test only.

## 9. Dependencies and coordination (F-11: corrected)
- **P3a:** none.
- **P2:**
  - none beyond P1;
  - **no order between P2 and S-3 is decided** (the master plan says so); whichever comes second reuses the skeleton that exists.
- **P3b:** P2 and P3a.
- **The master plan (D-411)** lists S-4's dependency as "PL-13 P3 delivered", and this plan does not change that.
  - **Proposed annotation, for the Principal (not made, not decided):** "S-4 needs P3a for the `TimePoint` ↔ `Day` bridge; S-4's D-205 (1) upper bound also needs a recording 'today' for Membership, which belongs to MEM-06 / S-4."
  - **P3a alone therefore does not fully unblock S-4.**
- **S-7** needs P3b.
- **Real calendar recording** needs the D-416 follow-on (planned with S-6).
- **How S-4 will bridge** (for its own plan): Membership `TimePoint` (days since 1970) → a calendar date via Membership's own `DateOrdinal` → `GovernanceDays::dayOf`. Never by adding a hard-coded offset.

## 10. Risks
| Risk | Mitigation |
|---|---|
| R-1 (no recorder) | accepted for now; the D-416 follow-on, planned with S-6 |
| R-2 (the manifest) | §8: P2 does not touch the manifest; the proposed entry (path, SHA-256) goes in the evidence; PBDIGIT-414 or a successor updates it; the Human Arb Chief signs before any protected run |
| R-3 (tz data drift) | §6: a vanished zone → `Unavailable` plus an operator warning; tzdb version in the evidence; a guide note |
| R-4 (`organisations.timezone`) | the guard, widened to the P3b adapter |
| R-5 (S-3 skeleton clash) | whichever comes second reuses the skeleton; no order assumed |
| R-6 (Governance acts refused until existence is recorded) | accepted (D-371, D-419); recording existence is an early founding step, with D-416. **For demos:** today no `app/` or `routes/` entry point resolves either handler. **Once they are wired to an entry point**, and with P3b bound, development environments will refuse `EstablishOrgan` and `AttachUnit` with `ExistenceNotEstablished`, because no existence can be recorded outside tests until the D-416 follow-on exists (R2-9) |
| R-7 (the clock) | decided (D-418); I-12 tests |
| R-8 (a start read before the lock goes stale) | impossible under D-378 (record once); if a correction procedure is ever decided, the read-before-the-lock design must be re-examined, and that is recorded in the guide |
| R-9 (the I-2 guard's textual blind spots) | stated in the test and the guide; review covers them |
| R-10 (the two-phase `UnitsAsAt` touches every caller and test double) | the callers in `app/` are exactly the two handlers (**already verified**, second review); 19 test files construct them, and the exact list goes in the RED evidence; the contract test binds every adapter, including S4's later one |
| R-11 (a fabricated existence fact) | **closed by design (Rev 2.2):** no caller passes one. I-14's provenance test restricts `ExistenceStart::recorded` and `UnitsView` implementations |
| R-12 (a prepared view goes stale before the lock) | the interim view's root unit is derived and fixed, and existence is recorded once (D-378). So **in EP-01 a view can go stale only from "not recorded" to "recorded", which fails closed** (R2-7). **For Organisation S4's adapter** (units that can end or change), view freshness between `prepare` and the lock **must be argued in S4's own plan**, as D-339 already did for routing eligibility ("takes effect at the next request or attempt"). Recorded here; not decided here |

## 11. Acceptance criteria and evidence per slice
**Acceptance criteria** (restored in Rev 2.2; they were in Rev 1 §6):
- I-1 … I-14 are each shown by the named tests of §7;
- the existing P1 and Governance suites stay green;
- **after any merge, the main-tree Architecture suite has only the 4 known PBDIGIT-358 failures;**
- P2 additionally: the tzdb version and the proposed manifest entry (path, SHA-256) are recorded in the evidence.

**Evidence:** the master plan §7 standard:
- a worktree;
- RED/GREEN files;
- the PostgreSQL harness record (pinned image);
- the guards;
- a planted fault;
- SHA256SUMS;
- the reproducible tested-diff hash (`tested-diff-hash.sh` pattern);
- a developer guide;
- an independent review;
- separately authorised commit, merge and acceptance;
- post-merge main-tree verification.

## 12. Administrator instructions (only when implemented)
**P2: nothing for the administrator to do in this plan.**
- P2's migration runs only in the isolated harness and in development/test organisation databases. There the approval gate is not applied, **unless the database carries the protected marker** (`EnvironmentAndMarkerClassifier`; R2-8). P2 never marks a database and never runs against a marked one.
- The slice evidence records the migration's path and SHA-256 as the **proposed** manifest entry.

**Later, and only under PBDIGIT-414 (or an authorised successor):** the Human Arb Chief, before any protected-database run:
1. reviews the drafted manifest, including the proposed entry;
2. runs `php artisan platform:migrations:sign --key=<absolute path of the secret key file, outside the repository>` (**the Human Arb Chief only**);
3. runs `php artisan platform:migrations:check` to verify it.

**No production step.**

**For anyone running a development demo after P3b:** today no entry point resolves either handler. **Once one does**, "establish organ" and "attach unit" are refused with `ExistenceNotEstablished` until an existence date can be recorded (D-416 follow-on). This is expected (R-6), not a defect.

## 13. Progress
- [x] Discovery (2026-11-27)
- [x] PD-1 … PD-4 decided (2026-11-27; D-415 … D-418); D-417's outcome corrected by D-419
- [x] Independent plan review (2026-11-27): **REVISE**, with 1 blocker (F-1, Organisation I/O inside the decision lock) — `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-candidate-plan-independent-review.md`
- [x] Rev 2 addressing F-1 … F-12 (`f6b473023`; §14)
- [x] Rev 2.1: the D-356 / D-336 (3) correction (`2e37fc0ab`)
- [x] Second independent review of Rev 2.1 (2026-11-27): **ACCEPT WITH CHANGES**, no blocker; N-1 and N-2 MAJOR — `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-rev-2-1-second-independent-review.md`
- [x] Rev 2.2 addressing N-1 … N-8 (this revision; §15); story PBDIGIT-416
- [x] Focused independent review of Rev 2.2 (2026-11-27): **ACCEPT WITH CHANGES**, no blocker; R2-1 … R2-5 minor, R2-6 … R2-10 nits; R2-5 asks for the port-shape change to be recorded as a decision — `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-rev-2-2-focused-independent-review.md`
- [x] Rev 2.3 addressing R2-1 … R2-10 (this revision; §17), with the draft decision in §16
- [x] Plan accepted (**D-421**) and the two-phase port recorded as **D-420** (the Principal, 2026-11-27; register §11.219)
- [x] P3a go (the Principal, 2026-11-27) → implemented and tested in worktree branch `governance/pl13-p3a-governance-days` (guide `governance/24`); accepted (D-422) and merged (`3ef8b165b`)
- [x] P2 go (the Principal, 2026-11-27) → implemented and tested in worktree branch `organisation/pl13-p2-calendar-store` (guide `organisation/03`); independent review and acceptance pending; merge NOT authorised.
  - **Implementation note, a deviation from §3 P2 forced by the code:** one `RoutedOrganisationCalendarStore` is impossible, because both P1 ports declare `find(TenantId)` with different return types. There are two routed adapters instead (`RoutedOrganisationTimeZoneRepository`, `RoutedEstablishedExistenceRepository`), with the same routing rule.
  - **Also:** both writes run in a transaction, because of Laravel's reconnect-and-retry outside one (evidence `05`).
  - **Independent review of P2** (`6ac6b07a7`): ACCEPT WITH CHANGES; P2-1 (TRUNCATE) major, P2-2 … P2-10 minor or nit. All fixed in the worktree follow-up, test-first. The clock planted fault of §7 P2-8 is now recorded (evidence `19`, `20`). The follow-up's paths are tier R1.
  - **Notes from the follow-up:**
    - **I-3's "nothing is rewritten"** is enforced by the database (append-only, TRUNCATE included). **The version / settings coupling is enforced by the repository only** (P2-3).
    - **The repository does not itself check a non-increasing `effective_from`:** the domain's `change()` refuses it before, and the trigger after (P2-9).
- [x] P2 accepted (**D-424**, 3e2f8ae32) and merged (`c18cdf2e1`, `--no-ff` of `28fd4624e`; conflict only in `.claude/CONTEXT-publicdigit.md`, both entries kept); main-tree verification in evidence `25`
- [x] P3b split (**D-425**): P3b-1 go given 2026-11-27; P3b-2 deferred
- [x] P3b-1 **deferred by D-426** (no consumer in the minimum target; no code written)
- [x] P3b-1 and P3b-2 moved to **PBDIGIT-418** (needs its own go); PBDIGIT-416 closed DONE for P3a and P2

## 14. First-review findings (F-1 … F-12) → resolution (Rev 2; Rev 2.1 / 2.2 changes marked)
| Finding | Resolution | Where |
|---|---|---|
| F-1 (blocker) | **Option (a):** all Organisation reads happen before the lock. *(Rev 2.2: in `UnitsAsAt::prepare`, called by the two handlers before `pipeline->run`)*; safe under D-378; lock rule unchanged; lock-aware tripwire and planted fault | §3 P3b, I-13, §7 P3b-6 |
| F-2 | Typed `UnitsAnswer` (active / beforeExistence / existenceNotEstablished / undetermined). Named refusals `ExistenceNotEstablished` and `BeforeEstablishedExistence`; waiting only for undetermined (D-419). *(Rev 2.2: answered by the prepared `UnitsView`)* | §3 P3b, §6 B, I-9, §7 P3b-3 |
| D-356 / D-336 (3) (Rev 2.1, Session A's finding) | The refusal lives in the interim `UnitsAsAt` (Rev 2.2: its prepared view), as D-356 says, and the contract test is extended for every adapter, as D-336 (3) says | §3 P3b, I-9, §7 P3b-3 |
| F-3 | Organisation's published `today()` (an additive contract change, named) reads `OrganisationDatabaseClock` (`clock_timestamp()`). Governance reads no clock. Docblock corrected. Clock tests and a planted fault | §3 P2, I-12, §7 P2-8 |
| F-4 | I-2 scoped to Governance `Day`; a normalised guard with a self-test; allowlist `DateOrdinal`, `StorableValidTime`; blind spots stated; S-4 bridge described | I-2, §7 P3a-7, §9 |
| F-5 | The real manifest state; the Human Arb Chief signs; signature before protected runs only; the Governance gap → PBDIGIT-414. *(Rev 2.2, N-2: P2 does not modify the manifest)* | §8, §12 |
| F-6 | Exception → outcome tables A and B, one test per row; P1 handler change named and scoped | §6, §3 P2 |
| F-7 | `UNIQUE(organisation, sequence)`; append-only triggers; strictly increasing `effective_from`; tests | §3 P2, I-3, §7 P2-3 |
| F-8 | Existence unavailable → undetermined; not routed for `today` and `existenceStart`; start day and start − 1 | §7 P3b-2, P3b-3 |
| F-9 | `find`/`save`/`add` refused for A while routed to B; an identity constraint on the `organisation` columns | §3 P2, §7 P2-6 |
| F-10 | `config/app.php`, D-288 gating, the purity test, the doubles, the baseline and routing config are listed | §3 |
| F-11 | No dependency asserted beyond the master plan; the annotation is only a proposal; P3a does not fully unblock S-4 | §9 |
| F-12 | Guard widened to the P3b adapter; the D-371 production gate cited; "P2 before S-3" removed | §4, §7 P2-9, §9 |

## 15. Second-review findings (N-1 … N-8) → Rev 2.2 resolution
| Finding | Resolution | Where |
|---|---|---|
| N-1 (MAJOR) | **Option (a):** a two-phase `UnitsAsAt`. `prepare` sources the existence start itself, before the lock; the pure `UnitsView::asAt` runs inside it. The I-14 provenance test restricts `ExistenceStart::recorded` and `UnitsView` implementations. S4's view freshness is recorded as R-12 for S4's plan | §3 P3b, I-9, I-14, §7 P3b-3/9, R-11, R-12 |
| N-2 (MAJOR) | P2 does not modify `manifest.json` or run the drafting command; the proposed entry (path, SHA-256) goes in the evidence; PBDIGIT-414 or a successor updates the manifest; D-288 requirements preserved | §3 P2 files, §8, §12, R-2 |
| N-3 | A precedence table (rows 1 … 9), one test per row; the cost of one read per attempt is accepted and justified | §6 B, §7 P3b-5 |
| N-4 | A lock-aware `InMemoryGovernanceStore` (decision depth, `isDeciding()`) and `SpyUnitsAsAt`; the 19 constructing test files (including 11 Feature tests and `GovernancePostgresTestCase`) in scope; a new `GovernanceWithCalendarPostgresTestCase` | §3 P3b, §7 P3b-6/7/11 |
| N-5 | *(Rev 2.3, R2-3: the mechanism is `ZoneRulesUnusable`; see §17)* `isKnown` checked before `localDateOf`; an out-of-range year is caught; both → `Unavailable` plus an operator warning; the `CalendarRefusal::Unavailable` docblock widened as a **named published-contract change**, with the model-integrity reasoning | §3 P2, §6 A, §7 P2-7 |
| N-6 | Added: guides `governance/15` and `organisation/01`; the `GovernanceUnitOfWork` docblock; the `OrganisationCalendarQuery` docblock | §3 P2, §3 P3b |
| N-7 | `CommandTestCase` defaults to `Recorded(Day 0)`; PostgreSQL end-to-end uses realistic `GovernanceDays`-derived dates | §3 P3b, §7 P3b-7/11 |
| N-8 | I-13 reworded ("no other-context I/O"); §14's heading corrected; R-10 says "already verified"; F-7's strict increase is enforced by a database trigger | §5, §14, R-10, §3 P2 |

## 16. Decision D-420 (R2-5) — RECORDED 2026-11-27 (register §11.219; the register's text is authoritative; the draft below is kept as written)
> **D-420 (draft): The `UnitsAsAt` port becomes two-phase.**
> **The change:** `UnitsAsAt::prepare(TenantId): UnitsView` runs **before** the Governance decision lock and sources every fact the answer needs itself, including the organisation's established-existence start (D-371, through Governance's `OrganisationDays`). `UnitsView::asAt(Day): UnitsAnswer` is **pure** and runs inside the lock. It answers `active` / `beforeExistence` / `existenceNotEstablished` / `undetermined` (D-419).
> **This replaces** the single-call `asAt(TenantId, Day): ActiveUnits` shape authorised in **D-297 (3)**.
> **It binds Organisation S4's adapter** through the shared contract test (D-276's retirement rule; D-280 "one contract test").
> **Preserves:**
> • D-276: Organisation's answer, sourced by the adapter;
> • D-336 (3): the contract test is extended;
> • D-339: no other-context I/O inside the lock;
> • D-356: the refusal is delivered by the interim `UnitsAsAt`.
> **Not decided here:** how S4 keeps its prepared view fresh between `prepare` and the lock (R-12) is for S4's own plan.
> **Accepts no plan and authorises no implementation by itself.**

## 17. Focused-review findings (R2-1 … R2-10) → Rev 2.3 resolution
| Finding | Resolution | Where |
|---|---|---|
| R2-1 | `GovernancePostgresTestCase` listed separately (20 files in all); the Day-0 default goes in it and in `CommandTestCase`; the doubles themselves default to no recorded existence | §3 P3b doubles and files |
| R2-2 | The five existing cases call `givenExistence` for both organisations; purity is tested from outside (prepare, change the source, the old answer remains); the non-routed case is adapter-specific (`InterimRootUnitsAsAtTest`, `test_f_r4_*` moved to `prepare`) | §3 P3b contract |
| R2-3 | `ZoneRulesUnusable` (an Application port exception) is thrown by `PhpIanaZoneRules`, which writes the warning in Infrastructure; the query maps it to `Unavailable` with no facade; `isKnown` stays silent | §3 P2, §7 P2-7 |
| R2-4 | `ExistenceStart` has a private constructor; a token-based provenance test (aliases, fully qualified names, anonymous classes, lists of several interfaces) also bans fully qualified Infrastructure/Organisation references in Application; residue left to review; forward note for S4 | §3 P3b, I-14, §7 P3b-9 |
| R2-5 | Draft decision for D-420, to be recorded with plan acceptance | §16 |
| R2-6 | Precedence row 7 names the real order; row 1a is the defensive organisation check; the conversion rows are a separate table | §6 B |
| R2-7 | R-12 now says a view can go stale only from "not recorded" to "recorded", which fails closed | §10, §3 P3b |
| R2-8 | "unless the database carries the protected marker" | §8, §12 |
| R2-9 | The demo refusal applies only once an entry point resolves the handlers | R-6, §12 |
| R2-10 | `today` checks routing before any clock read (a spy clock records zero calls); the spying view and `InMemoryOrganisationDays` are named as the spies | §3 P2, §3 P3b, §7 P2-7, §7 P3b-6 |

**Traceability:** D-239, D-254, D-276, D-280, D-288, D-297, D-336, D-339, D-356, D-357, D-369 … D-382, D-394, D-411, D-412, D-415 … D-421 · PL-13 plan v4.1 · the discovery report 2026-11-27 · the independent reviews 2026-11-27 (first and second) · master plan rev 4 GB-3 · PBDIGIT-414, PBDIGIT-416 · the focused review 2026-11-27 · supersedes Rev 1 (`ed608198f`), Rev 2 (`f6b473023`), Rev 2.1 (`2e37fc0ab`) and Rev 2.2 (`91c0d1475`) of this file (same path).
