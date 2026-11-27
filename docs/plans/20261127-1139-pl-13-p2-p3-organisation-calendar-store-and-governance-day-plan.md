# PL-13 P2/P3: the Organisation calendar store, the date ↔ Day conversion and "today" (implementation plan)

## 1. Status
**CANDIDATE — NOT ACCEPTED. IMPLEMENTATION IS NOT AUTHORISED.**

**Basis:**
- the discovery report `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-discovery-report.md`;
- PL-13 plan v4.1 §11 (D-382);
- the master plan rev 4 gate GB-3 (D-411).

**Decisions:** PD-1 … PD-4 were decided as recommended, recorded as **D-415** (split P3; P3a in Governance Application/PublishedLanguage, amending one clause of D-412), **D-416** (the calendar-recording authority as a separate follow-on with S-6), **D-417** (fail closed when existence is not recorded) and **D-418** (the organisation database's clock).

**Still needed before any go:**
1. an independent plan review;
2. plan acceptance;
3. **a separate go per slice.**

## 2. Objective
- **P3a:** one published, pure conversion between calendar dates and Governance `Day` (D-412).
- **P2:** persist the organisation calendar (P1's two aggregates) in each organisation's own database, with real IANA zone rules and a system clock, behind the existing ports.
- **P3b:** give Governance the organisation's "today" and its existence start as `Day`s, and refuse days before existence (D-336).

## 3. Scope by slice (each needs its own go; proposed order P3a → P2 → P3b)
| Slice | In scope | Files (proposed) |
|---|---|---|
| **P3a** | **The conversion:**<br>• `PublishedLanguage\GovernanceDays::dayOf(int y, int m, int d): int` and `dateOf(int day): array{0:int,1:int,2:int}`;<br>• a pure integer days-from-civil algorithm, with no `calendar` extension;<br>• **D-412:** 0001-01-01 = 0, non-negative, years 1 … 9999 (D-375) | `app/Contexts/Governance/Application/Organisational/PublishedLanguage/GovernanceDays.php`; unit tests; guide `governance/24` |
| **P2** | **The Organisation Infrastructure skeleton** (owned by P2, reused by S-3):<br>• `Infrastructure/Database/OrganisationMigrations/`, registered in `config/organisation_routing.php`;<br>• `OrganisationServiceProvider`.<br>**One migration:**<br>• `org_calendar_time_zones` (organisation, version);<br>• `org_calendar_time_zone_settings` (organisation, sequence, zone_id, effective_from_us, reason, recorded_by, recorded_at_us; append-only);<br>• `org_calendar_established_existence` (organisation PK, date, basis, supporting_refs jsonb, conflict jsonb, recorded_by, recorded_at_us).<br>**Adapters:** `PostgresOrganisationTimeZoneRepository`, `PostgresEstablishedExistenceRepository`, `RoutedOrganisationCalendarStore`, `PhpIanaZoneRules`, `OrganisationDatabaseClock`.<br>**Bindings:** the ports and `OrganisationCalendarQuery`. **`CalendarAuthority` is NOT bound** (D-376) | `app/Contexts/Organisation/Infrastructure/**`; `config/organisation_routing.php` (one line); `database/migration-approvals/manifest.json` (**the Principal signs**); `tests/Feature/Contexts/Organisation/Calendar/**`; guide `organisation/03` |
| **P3b** | **The Governance port and its use:**<br>• the Governance port `OrganisationDays` (`today`, `existenceStart`) and its Infrastructure adapter over the published `OrganisationCalendarQuery` and P3a;<br>• **the D-336 refusal in `InterimRootUnitsAsAt`** (D-417: not recorded → Unknown / waits), with `UnitsAsAtContractTestCase` extended;<br>• the provider binding;<br>• **the published-language baseline additions** for the Organisation types Governance imports | `app/Contexts/Governance/{Application,Infrastructure}/Organisational/…`; `tests/Architecture/baselines/published-language.json`; tests; guide `governance/25` |

## 4. Exclusions
- **Other slices:** S-3, S-4, S-5, S-6, S-7; MEM-06.
- **Authority:** any `CalendarAuthority` implementation (D-416: a separate follow-on, planned with S-6).
- **Not built:**
  - a time-zone change command (D-377);
  - correction or challenge of existence (D-378);
  - historical "as known at" answers;
  - **commands computing their recording day from "today"** (O-1);
  - a UI.
- **Not used:** `organisations.timezone`; any event or outbox for calendar facts.
- **Production:** no production migration or deployment.

## 5. Invariants
| Id | Invariant | Source |
|---|---|---|
| I-1 | `dayOf(0001-01-01) = 0`; `dayOf(1970-01-01) = 719 162`; `dateOf(dayOf(d)) = d` for every valid d; days are non-negative; years outside 1 … 9999 or invalid dates are refused (`InvalidArgumentException`) | D-412, D-375 |
| I-2 | **One conversion only.** No other `app/` class computes the 719 162 offset or a date ↔ day mapping | D-356 |
| I-3 | Time-zone settings are append-only and forward-only; a stale version → `ConcurrentChange`; nothing is rewritten | D-369, D-379, plan v4.1 §4.3 |
| I-4 | Existence is recorded at most once per organisation (the database primary key); a second `add` → `AlreadyRecorded` | D-378 |
| I-5 | Any store or connection failure → `CalendarStoreUnavailable`, distinct from "none" and from a conflict; nothing partial is written | plan v4.1 F-4 |
| I-6 | Each organisation's calendar lives only in its own database. A non-routed organisation → `NotTheRoutedOrganisation` | D-339 |
| I-7 | The local date comes from the IANA rules of the organisation's zone. **No default zone, no UTC substitute, no `organisations.timezone`** | D-239 |
| I-8 | "today" and the existence start are answered only from the published query; **no setting / before the calendar / unavailable → `Unknown`**; not recorded → `NotRecorded`; never a default | D-357, D-167 |
| I-9 | **`InterimRootUnitsAsAt` refuses a day before the existence start, and waits (Unknown) when existence is not recorded** | D-336, D-417 |
| I-10 | `CalendarAuthority` has no implementation in `app/` | D-376 |
| I-11 | The Governance and Organisation domains stay framework-free. **Governance imports only Organisation's published types.** P3a lives in Governance Application/PublishedLanguage, never in Infrastructure | A-1 … A-3, D-412, D-415 |
| I-12 | The organisation's "now" is the organisation database's clock, never the application server's clock | D-418 |

## 6. Acceptance criteria
- I-1 … I-12 are each shown by named tests.
- The existing P1 and Governance suites stay green.
- **After any merge, the main-tree Architecture suite has only the 4 known PBDIGIT-358 failures.**
- Each slice follows the master plan §7 evidence standard.
- **P2 additionally:** the migration is listed and signed in the approval manifest by the Principal **before** any database run; the tzdb version is recorded in the evidence.

## 7. Test-first plan (per slice; RED is recorded before each GREEN and honestly classified)
**P3a (unit):**
1. `dayOf(1,1,1) = 0`.
2. `dayOf(1970,1,1) = 719 162`.
3. Leap days: 2000-02-29 and 2024-02-29 valid; 1900-02-29 invalid.
4. 9999-12-31 is the maximum; year 0 and 10000 are refused.
5. Round trips over a sampled range, cross-checked against `DateTimeImmutable::diff`.
6. A negative day is refused by `dateOf`.
7. **A guard (I-2):** no other `app/` file contains `719162`, `gregoriantojd` or a date ↔ day conversion.
8. **A planted fault:** offset + 1 fails the tests.

**P2 (unit + PostgreSQL in the isolated harness):**
1. `PhpIanaZoneRules`:
   - a known and an unknown id;
   - a daylight-saving transition (for example `Europe/Berlin` on a change date);
   - the date line (`Pacific/Kiritimati` vs `Pacific/Pago_Pago`);
   - a local date different from UTC.
2. The P1 port-contract tests, **re-run against the PostgreSQL adapters:** a stale version, a duplicate `add`, create-when-exists.
3. **Unavailable:** a revoked grant or a closed connection → `CalendarStoreUnavailable`; nothing is written.
4. A round trip of both aggregates; settings order preserved; `jsonb` references compared by value.
5. **Two organisations:** routed to B, A's calendar is absent; a non-routed organisation → `NotTheRoutedOrganisation`.
6. The query end to end on PostgreSQL: `localDateAt` and `establishedExistence`, as plan v4.1 §6.
7. **Architecture:**
   - `CalendarAuthority` absence still green;
   - no `organisations.timezone` read in `app/Contexts/Organisation`;
   - the ratchet.
8. **A planted fault:** remove the version check → the concurrency test fails.

**P3b (unit + PostgreSQL):**
1. `today`: a zone set → the local date as a `Day` (via P3a); no zone / before the calendar / unavailable → `Unknown`.
2. `existenceStart`: recorded → a `Day`; not recorded → `NotRecorded`.
3. `InterimRootUnitsAsAt`, extended through `UnitsAsAtContractTestCase`:
   - a day before existence → refused;
   - existence not recorded → Unknown (waits);
   - on or after → units.
4. **PostgreSQL end to end** with the real adapters.
5. **The baseline:** the Organisation published types listed; the A-3 ratchet green; **Governance's domain imports nothing from Organisation**.
6. **A planted fault:** compare `<=` instead of `<` at the existence boundary → the test fails.

## 8. Migration implications
- **P2 creates the first Organisation migration path.** S-3 adds its own migrations to the same path later.
- **Naming:** a dated prefix, distinct from Membership (`…_300x00`) and Governance (`…_400x00`). **Proposed: `…_500x00`.**
- **Every migration must be in the signed manifest** (PBDIGIT-359). The Principal signs. **Development and test only.**

## 9. Dependencies and coordination
- **P3a:** none.
- **P2:** none beyond P1. **It must be merged before S-3 starts**, or S-3 must reuse whatever skeleton exists.
- **P3b:** P2 and P3a.
- **S-4** needs P3a. **S-7** needs P3b. **Real calendar recording needs the D-416 follow-on** (planned with S-6).

## 10. Risks
| Risk | Mitigation |
|---|---|
| R-1 (no recorder) | accepted for now; the D-416 follow-on, planned with S-6 |
| R-2 (the manifest signature) | a planned administrator step |
| R-3 (tz data drift) | evidence plus a guide note |
| R-4 (`organisations.timezone`) | a guard |
| R-5 (S-3 skeleton clash) | P2 owns the skeleton |
| R-6 (the D-336 wait blocks Governance until existence is recorded) | accepted (D-417); recording existence is an early founding step, with D-416 |
| R-7 (the clock) | decided (D-418) |

## 11. Evidence per slice
The master plan §7 standard: a worktree; RED/GREEN files; the PostgreSQL harness record (pinned image); the guards; a planted fault; SHA256SUMS; the reproducible tested-diff hash (`tested-diff-hash.sh` pattern); a developer guide; an independent review; separately authorised commit, merge and acceptance; post-merge main-tree verification.

## 12. Administrator instructions (only when implemented)
- **P2 only:** the Principal reviews and signs the migration-approval manifest entry for the new Organisation migration, using the existing commands (PBDIGIT-359, D-254):
  1. `php artisan platform:migrations:manifest` drafts the entry;
  2. `php artisan platform:migrations:sign --key=<absolute path of the secret key file, outside the repository>`;
  3. `php artisan platform:migrations:check` verifies it.

  The migration is applied to development and test organisation databases only.
- No production step.

## 13. Progress
- [x] Discovery (2026-11-27)
- [x] PD-1 … PD-4 decided (2026-11-27; D-415 … D-418)
- [x] Independent plan review (2026-11-27): **REVISE**, with 1 blocker (F-1, Organisation I/O inside the decision lock) — `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-candidate-plan-independent-review.md`
- [ ] Rev 2 addressing F-1 … F-12
- [ ] Plan accepted; per-slice go

**Traceability:** D-239, D-254, D-336, D-339, D-356, D-357, D-369 … D-382, D-394, D-411, D-412, D-415 … D-418 · PL-13 plan v4.1 · the discovery report 2026-11-27 · master plan rev 4 GB-3.
