# PL-13 EP-01: minimum Organisation calendar: implementation plan (REVISED CANDIDATE v2)

## 0. Revision history
| Version | Date | Change |
|---|---|---|
| v1 | 2026-11-26 | first candidate, with PQ-1 … PQ-6 open. **Kept verbatim as Annex A** (the file was never committed, so the annex is its only record) |
| **v2** | 2026-11-26 | applies the Principal's answers to PQ-1 … PQ-6 and the findings F-1 … F-7 of the decision brief (`2026-11-26-pl-13-ep-01-principal-decision-brief.md`); corrects two v1/brief overstatements (§16) |

## 1. Status and authority
| | |
|---|---|
| **Status** | **REVISED CANDIDATE plan for the Principal's review.** Every design element is a **PROPOSAL**. It authorises no implementation; **P1 needs its own go** |
| **Author** | Session A (plan revision; not an independent review) |
| **Governing decisions** | D-148, D-160, D-174, D-193, D-239, D-276, D-280, D-311, D-336, D-339, D-356, D-367, D-369, D-370 |
| **Principal answers applied** | PQ-1 … PQ-6 as approved 2026-11-26 ("I accept the recommendations written in the document"). **They have no decision numbers yet**; recording them (proposed D-371 … D-376) is outside this revision (§19) |
| **Register row** | PL-13 (`docs/publicdigit/implementation-roadmap.md`) |

## 2. Executive summary
- **PL-13 gives each organisation an evidence-based calendar owned by Organisation:**
  - the organisation's local date at any moment;
  - the organisation's founding date, with its evidence.

  **Governance gets two things from it:**
  - "today" as a `Day`;
  - the refusal of days before the founding date in `UnitsAsAt`.
- **Approved answers:**
  - **who:** the founding registrar sets the initial calendar;
  - **day count:** `Day` counts from 0001-01-01;
  - **before the first setting:** the first time zone applies from the founding date;
  - **changes:** they apply from now on, with a recorded reason;
  - **uncertain founding date:** conservative, evidence-based, or no date at all (fail closed);
  - **Membership:** MEM-06 stays separate.
- **Architectural corrections from v1:**
  - **F-1 (D-276):** the interim adapter is **extended, not replaced**;
  - **F-2:** no `today()` operation; Governance derives "today" from `localDateAt(O, now)`;
  - **F-3:** the aggregate is finalised against the decisions.
- **Slices:**
  - **P1:** Organisation domain and application, in memory;
  - **P2:** PostgreSQL store and the published query;
  - **P3:** Governance consumption;
  - **P4:** the settings screen, later;
  - **MEM-06:** separate.

## 3. Scope and exclusions
**In scope:**
- the time-zone setting with effective-dated history and recorded reasons;
- the founding date with its evidence and kind;
- `localDateAt` and `foundedOn`;
- the `Day` ↔ date conversion at Governance's infrastructure boundary;
- the interim `UnitsAsAt` refusing days before founding;
- Governance's "today";
- tests, developer guides, administrator instructions.

**Out of scope:**
- the "organisation administrator" office and its permission (PQ-1, deferred);
- I-6 and claim codes;
- MEM-06;
- Organisation's unit store;
- the S4 transition;
- retroactive correction;
- holidays and scheduling (D-299);
- production migrations or authorisation;
- changes in other contexts beyond P3's Governance adapter.

## 4. Verified source inventory
| Source | Fact | Label |
|---|---|---|
| D-239 | Organisation owns the calendar and its setting; Membership owns no time zone and uses neither `organisations.timezone` nor UTC | ACCEPTED |
| D-276 | until S4, Governance learns units only through `UnitsAsAt`, whose interim adapter knows only the root unit, "active from the organisation's registration". **"S4 replaces the interim adapter in the same commit that creates Organisation's unit store"** | ACCEPTED |
| D-280 | root-unit id derived from the organisation id; one contract test for the interim adapter and S4's | ACCEPTED |
| D-336 (as partly amended by D-356) | the refusal of days before registration; verified by **extending `UnitsAsAtContractTestCase`**; (4) no informal day-to-date mapping. D-356 brings the refusal forward to PL-13 | ACCEPTED |
| D-339 | the interim adapter answers only for `RoutedOrganisation::current()`; **no registry read inside the decision lock** | ACCEPTED |
| D-369, D-370 | time zone: Organisation's, set in the organisation's settings by its owner or administrator, effective-dated, history kept; registration = the organisation's own founding date with evidence; joining is separate | ACCEPTED |
| D-148 | the founding registrar, named by the organisation's competent body, records **from evidence**; "recording is not deciding" | ACCEPTED |
| `app/Contexts/Governance/Infrastructure/Organisational/InterimRootUnitsAsAt.php` | refuses another organisation (`NotTheRoutedOrganisation`); "days before the organisation's registration are NOT refused yet"; its docblock still says "deferred to Organisation S4 … Do not add a date mapping here" (text from before D-356) | VERIFIED |
| `GovernanceOrganisationalServiceProvider.php:32-33` | binds `UnitsAsAt` → `InterimRootUnitsAsAt` | VERIFIED |
| `EstablishOrganHandler.php:50`, `AttachUnitHandler.php:48` | **the only two consumers of `UnitsAsAt`** | VERIFIED |
| `tests/Feature/.../GovernancePostgresTestCase.php:41,84` | Governance's PostgreSQL tests use the **`InMemoryUnitsAsAt` double**, not the interim adapter | VERIFIED |
| `UnitsAsAtContractTestCase.php` | 5 tests; run by `InMemoryUnitsAsAtContractTest` and `InterimRootUnitsAsAtTest` | VERIFIED |
| `Governance/Domain/Organisational/Day.php` | a day ordinal, origin not stated, negative values refused | VERIFIED |
| `Governance/Application/Ports/GovernanceClock.php` | `now(): DateTimeImmutable` (implemented by `SystemClock`) | VERIFIED |
| `Membership/Application/Organisational/Ports/OrganisationCalendar.php` | `localDateAt(TenantId, Instant): TimePoint` (days since 1970) | VERIFIED |
| `MembershipServiceProvider.php:125-128` | the calendar is bound **together with** the resignation executor | VERIFIED |
| `app/Contexts/Organisation/` | only `Application/Published/RootUnitIdentity.php` | VERIFIED |
| `config/organisation_routing.php:21-25` | organisation-database migration paths for Platform, Membership and Governance; none for Organisation | VERIFIED |
| Governance published language (`Application/Organisational/PublishedLanguage/`) | `AuthorityAnswer`, `AuthorityVerdict`, `GovernanceFactRecorded`, `ParticipationRuleAnswer`; **no published "is this the founding registrar?" query** | VERIFIED |
| 0001-01-01 → 1970-01-01 | **719 162 days** (PHP calendar arithmetic, computed for the brief) | VERIFIED |

## 5. Approved decisions applied (pending decision numbers)
| # | Approved answer | Where applied |
|---|---|---|
| PQ-1 | The **founding registrar**, on the organisation's founding decision and evidence, establishes the initial founding date and time zone. A future **organisation administrator office** may change settings later; its definition and permissions are **deferred** | §8 (authority port), §17 |
| PQ-2 | `Day` counts from **0001-01-01** (proleptic Gregorian, day 0 = 0001-01-01) | §11 |
| PQ-3 | the **first time zone applies from the founding date**; never permits acts before founding | §9 |
| PQ-4 | changes and corrections apply **from now on**; history preserved; **a reason is recorded** | §8, §9 |
| PQ-5 | **conservative, evidence-based founding date**; never 1 January by default; no reliable evidence → **no founding date, Governance fails closed** | §12 |
| PQ-6 | MEM-06 separate | §3, §17 |

## 6. Domain ownership (PROPOSAL)
| Fact | Owner | Consumers |
|---|---|---|
| time-zone settings (zone id, effective from, reason, recorded by, recorded at) | **Organisation** | `localDateAt` |
| founding date (date, kind, evidence reference, conflict note, recorded by) | **Organisation** | Governance (`UnitsAsAt`); later others |
| joining PublicDigit | **Platform** (registry) | not used by PL-13 (D-370) |
| `Day` | Governance | — |
| "today" for Governance | Governance, via its own port, from `GovernanceClock` + `localDateAt` | — |
| Membership's local date | Membership's existing port (MEM-06 binds it) | — |

**Strategic check:**
- **Owner:** Organisation.
- **Other contexts:** Governance consumes Organisation's published query (an existing direction: `RootUnitIdentity`, `UnitsAsAt`).
- **The context map gains a dependency.** Organisation's authority check for the registrar needs a Governance answer. **This adds an Organisation → Governance dependency, the reverse direction (UNRESOLVED U-1, §19).** P1 keeps it behind an Organisation port with a fake, so P1 does not decide it.

## 7. Conceptual contract (Organisation, Published Language): minimal
```
OrganisationCalendarQuery (Organisation Application, published)
  localDateAt(TenantId O, Instant t) → CalendarDate        | CalendarRefusal
  foundedOn(TenantId O)              → FoundingAnswer      | CalendarRefusal
CalendarDate   : year, month, day (a plain civil date, no zone)
FoundingAnswer : CalendarDate date, FoundingKind kind (Exact | ExistedNoLaterThan), evidenceRef
CalendarRefusal: NotEstablished · BeforeCalendar (t before the first setting applies, PQ-3) · Unavailable · NotTheRoutedOrganisation
```
- **F-2 applied:** no `today()`. "Now" belongs to the consumer's clock, so the query stays deterministic and testable.
- **No consumer receives a time zone.** The IANA conversion runs in Organisation's Infrastructure; the domain stores the zone **id** only.
- `FoundingKind` is disclosed, but **the boundary is the date in both cases** (PQ-5).

## 8. Organisation calendar model (PROPOSAL, finalised against PQ-1, PQ-3 … PQ-5)
**Aggregate `OrganisationCalendar`, one per organisation:**
- `settings`: an ordered, append-only list of `TimeZoneSetting{zoneId, effectiveFrom, reason, recordedBy, recordedAt}`;
- `founding`: an optional `Founding{date, kind, evidenceRef, conflictNote?, recordedBy, recordedAt}`.

**Invariants:**
1. A zone id is a valid IANA id. Validity is checked through a domain port, so the domain stays framework-free.
2. **The first setting** is established by `EstablishTimeZone`.
   - Its effect starts **from the founding date** if one is recorded (PQ-3).
   - Otherwise it starts from the establishment instant, and extends back to the founding date once that is recorded (§9).
3. **Every later setting** has `effectiveFrom ≥ recordedAt` (from now on, PQ-4) and **a non-empty reason**.
4. The settings are strictly ordered by `effectiveFrom`; history is never rewritten or deleted.
5. The founding date is recorded **at most once in P1**, with a non-empty evidence reference and a kind.
   - A recorded founding date is **not changeable in P1**. Correcting it is a retroactive change, which this plan excludes (U-3).
   - **Conflicting evidence:** the recorded date is the conservative (latest) candidate, with the conflict noted (PQ-5).

**Commands (Application):**
- `EstablishTimeZone(O, zoneId, actor)`;
- `ChangeTimeZone(O, zoneId, effectiveFrom, reason, actor)`;
- `RecordFounding(O, date, kind, evidenceRef, conflictNote?, actor)`.

**Authority:**
- Every command asks an Organisation Application port, `CalendarAuthority::mayRecord(O, actor, act)`.
- **P1 ships only an in-memory fake.**
  - PQ-1: the initial acts are allowed for the founding registrar.
  - `ChangeTimeZone` is refused for everyone until the administrator office is defined (deferred).
- The production adapter is outside P1 (U-1).

**What the platform does not do:**
- It never derives a founding date: not from the joining date, a document's upload time or a default.
- It never picks a time zone from a user, the server or the legacy `organisations.timezone`.

## 9. Time-zone behaviour
- `localDateAt(O, t)` applies the setting with the latest `effectiveFrom ≤ t` and returns the civil date in that zone.
- **The first setting's start (PQ-3):**
  - the start of the founding date in that zone, if the founding date is recorded;
  - otherwise the establishment instant.
- **Recording the founding date later** moves the first setting's start back to the founding date. This only turns earlier `BeforeCalendar` refusals into dates; **no earlier answer changes from one date to another**.
- **Moments before the first setting's start** → `BeforeCalendar`, never a guessed date.
- **A change or correction (PQ-4)** is a new setting effective from now or later, with its reason. Earlier answers never change. **No retroactive correction exists** (U-3).
- **No setting, unreadable storage, another organisation** → `NotEstablished`, `Unavailable`, `NotTheRoutedOrganisation`. **No fallback** to UTC, the server's zone, a user's zone or the legacy column.

## 10. `localDateAt` requirements
- **Input:** an organisation and an instant (epoch microseconds, as Membership's `Instant`).
- **Output:** the civil date.
- **Unit tests:** DST changes (around the switch hours), a zone east of UTC+12 and west of UTC−10 (date-line cases), and a setting change taking effect exactly at its `effectiveFrom`.

## 11. `Day` origin and the conversion boundary (PQ-2)
- **`Day(n)` = the civil date n days after 0001-01-01** (proleptic Gregorian).
  - `Day`'s code is unchanged; **its docblock gains the origin** (a documentation change in P3).
  - Existing tests' small numbers denote dates in year 1. That is harmless; they only compare days.
- **Conversion** `Day ↔ CalendarDate` and, at MEM-06, `Day ↔ TimePoint` (= Day − 719 162):
  - pure arithmetic, **in Governance Infrastructure** (the adapter that turns Organisation's `CalendarDate` into a `Day`);
  - **never in Governance Domain**, and never through a time zone.
  - Governance Domain imports nothing from Membership or Organisation.
- **The arithmetic is verified by tests:** 0001-01-01 ↔ 0; 1970-01-01 ↔ 719 162; a leap day (2024-02-29); a century non-leap (1900-03-01 after 1900-02-28); 2000-02-29; round-trip for a range.

## 12. Founding date model and boundary (PQ-5, D-370)
**Meaning:** the earliest date the organisation is shown by reliable evidence to have existed as an organisation. **It is not the PublicDigit joining date** (D-370).

**Rules:**

| Evidence | Recorded |
|---|---|
| exact date supported | the date, kind `Exact`, the evidence reference |
| only a year or period known | the earliest date the evidence demonstrably shows the organisation already existed (e.g. its earliest dated document), kind `ExistedNoLaterThan`. **Never 1 January by default** |
| conflicting evidence | the conservative date, i.e. **the latest** candidate that reliable evidence supports, kind `ExistedNoLaterThan`, conflict noted |
| no reliable evidence | **nothing is recorded**; Governance refuses (below) |

**Refusal (P3):** the interim `UnitsAsAt` throws a refusal, never an empty unit list:
- no founding date → `FoundingNotEstablished`;
- `day < founding` → `BeforeFounding`;
- Organisation's calendar unreadable → `Unavailable`.

The two consumers (Establish, Attach) let the refusal abort the act without writing, as they already do for `NotTheRoutedOrganisation`.

**Evidence:**
- the platform stores the **reference** (to a filed document, D-148 pattern) and checks only that it is present;
- it does not judge the evidence;
- "recorded from evidence" stays challengeable (D-148).

## 13. Interim Governance integration (F-1, D-276, D-339)
- **`InterimRootUnitsAsAt` stays bound and keeps all its responsibilities:**
  - root unit only;
  - D-280 identity;
  - `RoutedOrganisation::current()` only.
- **P3 adds exactly one responsibility:** before answering, it asks a new **Governance port `OrganisationFounding::foundedOn(O): Day`**.
  - The port's adapter (Governance Infrastructure) calls Organisation's published `foundedOn` and converts the date to a `Day` (§11).
  - The interim adapter then refuses as §12.
- **Its docblock is updated:**
  - D-356 supersedes the "deferred to S4 … do not add a date mapping" sentence;
  - it records that **retirement stays with S4's unit-store commit (D-276)**.
- **D-339:**
  - Organisation's store lives in the **organisation's own database**, on the routed connection used inside the lock, so no central registry read happens;
  - the adapter does **not** call Platform's registry;
  - an architecture guard asserts that the adapter imports no registry class.
- **No cross-context table access.** Governance never reads Organisation's tables; it calls the published query.
- **Governance "today" (for S3-1e and D-367):**
  - a Governance port `OrganisationToday::today(O): Day`;
  - its adapter: `localDateAt(O, GovernanceClock::now())` → `Day`.
  - It is not consumed in PL-13 beyond its own tests.
- **Not done:**
  - no Organisation unit store;
  - no `OrganisationUnitsAsAt`;
  - no S4 transition;
  - no retirement.

## 14. Failure and refusal matrix
| Case | Answer | Never |
|---|---|---|
| no time zone | `NotEstablished` | UTC, the server's or a user's zone, the legacy column |
| instant before the first setting's start | `BeforeCalendar` | a guessed date |
| no founding date | `foundedOn` → `NotEstablished`; `UnitsAsAt` → `FoundingNotEstablished` | the joining day, 1 January, a fixture date |
| `Day` before founding | `BeforeFounding` | an empty unit list |
| Organisation storage unreadable | `Unavailable`; the Governance act refuses | cache, default, partial write |
| another organisation | `NotTheRoutedOrganisation` | — |
| invalid zone, back-dated change, missing reason, missing evidence | command refused | partial write |
| second `RecordFounding` | refused (correction excluded, U-3) | overwrite |
| concurrent change | compare-and-set conflict (P2) | lost update |

## 15. Compatibility and migration analysis (Principal's concern)
- **What changes, and when:** only P3 changes Governance behaviour. Organisation adds new facts in P1 and P2 without changing anything existing.
- **Affected acts:** **only Establish organ and Attach unit** (the two `UnitsAsAt` consumers).
  - Acts on organs that already exist (appointments, resolutions, AuthorityCheck) do not consult `UnitsAsAt` and are unchanged.
  - *(Correction of the brief's F-4, which said "no Governance act".)*
- **Existing organisations without a founding date** (development and test databases only; Governance is not in production, D-288):
  - after P3, **Establish and Attach are refused** with `FoundingNotEstablished` until a founding date is recorded;
  - already-established organs and their records stay valid and readable;
  - **nothing is migrated or derived.**
- **Migrations (P2):**
  - **one schema migration** creates Organisation's empty tables in the organisation database;
  - **no data migration**: it writes no founding date or time zone;
  - an architecture or migration test asserts that the migration inserts no rows;
  - development and test only, under the approval control (PL-05, D-288).
- **Development and test establishment:**
  - **tests** establish founding dates **inside each test** through the Organisation commands or in-memory fakes, named as test data;
  - **development databases:** an operator records a founding date through the real `RecordFounding` command (an administrator instruction in P2's guide), with a real or explicitly-labelled development evidence reference;
  - **a test fixture is never authoritative evidence.** Fixtures live only in `tests/`; no seeder writes founding dates.
- **Test impact:**
  - **Governance's PostgreSQL tests use the `InMemoryUnitsAsAt` double**, so they are unaffected *(correction of the brief's F-4)*;
  - affected: `InterimRootUnitsAsAtTest` (needs an `OrganisationFounding` fake with a founding date) and the extended contract test;
  - `InMemoryUnitsAsAt` must also implement the pre-founding refusal to keep passing the extended contract.
- **User-visible refusal:**
  - no screen exists yet (P4);
  - refusals carry stable reason codes (`FoundingNotEstablished`, `BeforeFounding`, `Unavailable`) for a later message such as "This organisation's founding date has not been recorded yet. Ask your founding registrar to record it with the founding evidence.";
  - the i18n text comes with the first screen.
- **Organisation data unavailable:** the act refuses (`Unavailable`) and the decision transaction rolls back. There is no retry inside the lock.

## 16. Corrections to the v1 plan and the brief
| Item | v1 / brief said | Corrected |
|---|---|---|
| F-1 | `OrganisationUnitsAsAt` replaces the interim adapter | extend the interim adapter; retirement with S4 (D-276) |
| F-2 | `today(O)` in the published query | removed; Governance derives today |
| F-4 (brief) | "no Governance act" can be recorded; PostgreSQL fixtures need changes | only Establish and Attach are refused; PostgreSQL tests use a double and are unaffected |
| v1 PQ-3 | the first setting applies backwards to all time | applies from the founding date (approved) |
| v1 PQ-5 | "require a full date" | conservative evidence rule (approved) |
| v1 §8 | `CorrectFounding` command | removed (retroactive; U-3) |

## 17. Implementation slices (none authorised)
| Slice | Goal | Depends on | Excludes |
|---|---|---|---|
| **P1** | Organisation **Domain + Application only**: the aggregate, value objects, the three commands, the `CalendarAuthority` port (fake), the `OrganisationCalendarQuery` (over an in-memory repository), the IANA zone port with an in-memory implementation for tests | this plan approved; a P1 go | persistence, migrations, real authority, consumers, Governance changes, UI |
| **P2** | PostgreSQL store (organisation database), migration path + approval control, compare-and-set, the IANA conversion adapter, the query wired in a provider; administrator instructions for development establishment | P1 accepted | consumers |
| **P3** | Governance: `Day` origin docblock; the `OrganisationFounding` and `OrganisationToday` ports and adapters; the conversion arithmetic; interim `UnitsAsAt` refusal; contract test extended; `InMemoryUnitsAsAt` updated; ratchet entries | P2 accepted | the unit store, S4, Membership |
| P4 (later) | settings screen | the administrator office defined (PQ-1 deferred), I-6 | — |
| MEM-06 | Membership binding with executors | P2; its own go | — |

### Acceptance criteria for P1 (exact)
1. **The RED is recorded:** tests are written before code, and their failing run is kept as evidence.
2. **Domain:**
   - invariants 1–5 of §8, each with a passing test for the allowed case and each refusal reason;
   - no Laravel or framework import in `app/Contexts/Organisation/Domain` (architecture guard green).
3. **Time-zone logic (with the in-memory zone port backed by PHP's tz data in tests only):**
   - §9 behaviour, including `BeforeCalendar`, PQ-3 start, a change effective at exactly `effectiveFrom`, and the back-extension when the founding date is recorded after the time zone;
   - DST and date-line cases (§10).
4. **Founding:**
   - each row of §12 (exact, `ExistedNoLaterThan`, conflict note, none);
   - a second `RecordFounding` refused;
   - an empty evidence reference refused.
5. **Authority:**
   - every command refused when `CalendarAuthority` denies;
   - with the P1 fake, the registrar may establish and record, and `ChangeTimeZone` is refused for everyone.
6. **Query:**
   - answers and refusals per §14 for **two organisations** (isolation);
   - no consumer type exposes a zone id.
7. **Scope:**
   - no migration, provider binding, Governance, Membership or Platform file changed;
   - the import ratchet unchanged, or raised only with a history comment.
8. **Verification:**
   - the new unit tests pass;
   - the Architecture suite shows no new failures beyond the 4 pre-existing ones (PBDIGIT-358).
9. **Documentation:**
   - developer guide `developer_guide/organisation/<nn>_pl13_p1_…md` and `00_index.md`;
   - evidence under `docs/publicdigit/organisation/evidence/`;
   - no administrator instructions are needed in P1 (no runtime path).
10. **Commit and review:**
   - one commit carrying its story ID;
   - an independent review commissioned (G-34);
   - acceptance by the Principal.

## 18. Risks
- **U-1, the authority adapter**, can block the real use of P2/P3 even when they are technically done.
- **The IANA tz data varies by PHP and OS version** (operational; record the version in the evidence).
- **Founding dates recorded as `ExistedNoLaterThan`** may refuse genuine early acts. This is accepted as the safe side.
- **Development organisations need a recorded founding date after P3** (operator step; §15).
- **The interim adapter's docblock** still forbids a date mapping (pre-D-356 text) and must be updated in P3, not P1.

## 19. Unresolved questions and remaining dependencies
| # | Question | Blocks |
|---|---|---|
| **U-1** | How Organisation's `CalendarAuthority` adapter learns that an actor is the founding registrar. Governance publishes **no** registrar query. Options: a new published Governance answer (a new Organisation → Governance dependency, i.e. a **context-map change**), or the registrar's recording happening through a Governance act that Organisation consumes | the production authority adapter (after P2); **not P1** |
| U-2 | Reconciling PQ-1 with D-369's wording "set in the organisation's settings by its owner or administrator": the registrar's initial entry is read as acting for the organisation under D-148 until the administrator office exists | the record of the decisions (§1) |
| U-3 | A procedure to correct a wrongly recorded founding date (retroactive by nature) | nothing in PL-13; later |
| U-4 | Recording the approved answers as D-371 … D-376 | traceability before the P1 go |
| — | I-6 (the registrar's sign-in and linkage); the administrator office; MEM-06; S4 | P4, production use |

## 20. Dependencies and critical path
- Plan approved → P1 → P2 → P3.
- P3 precedes S3-1e and Newsletter R1 (D-356); it also supplies "today" for D-367's send-time check.
- MEM-06 follows P2 with its own go.

## 21. Recommended next step
1. The Principal reviews this v2 and resolves or defers U-1 … U-4 (U-4 recommended **before** the P1 go).
2. The Principal approves the plan.
3. A separate **P1 go**.
4. P1 is reviewed before P2.

**Traceability:** D-148, D-160, D-174, D-193, D-239, D-276, D-280, D-288, D-299, D-311, D-336, D-339, D-356, D-367, D-369, D-370 · decision brief `2026-11-26-pl-13-ep-01-principal-decision-brief.md` · paths in §4 · supersedes v1 (Annex A).

---

## Annex A: candidate v1 (superseded by v2; text verbatim, only its headings demoted by two levels to nest under this annex)

### PL-13 EP-01: minimum Organisation calendar: implementation plan (candidate)

#### 1. Status and authority
| | |
|---|---|
| **Status** | **CANDIDATE plan for the Principal's review.** Every design element below is a **PROPOSAL**. It creates no authority and authorises no implementation |
| **Author** | Session A (read-only design round; not an independent review) |
| **Governing decisions** | D-239, D-276, D-280, D-336, D-339, D-356, D-366 … D-368, **D-369** (time zone: Organisation-owned, set in the organisation's settings by its owner or administrator, effective-dated, history kept), **D-370** (registration = the organisation's own founding date, supported by evidence; the joining day is a separate fact) |
| **Register row** | PL-13 (`docs/publicdigit/implementation-roadmap.md`) |

#### 2. Executive summary
- **PL-13 gives every context the organisation's own calendar:**
  - the local date at any instant;
  - "today";
  - the mapping between Governance's `Day` and calendar dates;
  - the organisation's founding date, below which Governance's root unit does not exist (D-336, D-370).
- **Organisation owns it** (D-239, D-369). Membership already has the consumer port (`OrganisationCalendar::localDateAt`); Governance gets its own.
- **Proposed in three implementation slices:**
  - **P1:** the Organisation domain and application (calendar settings with effective-dated history; the founding date with evidence);
  - **P2:** persistence in the organisation's own database and Organisation's published calendar query;
  - **P3:** Governance consumption ("today", the `Day` mapping, and D-336's refusal in `UnitsAsAt`).
- Binding Membership's `OrganisationCalendar` is **deliberately left out**: it must be switched together with the scheduled-resignation executor, which is MEM-06, a separate authorised change.
- **Six questions need the Principal before implementation (§20).** The most important:
  - **PQ-1:** who the organisation's "owner or administrator" is in the new model;
  - **PQ-2:** the origin of `Day`: with a 1970 origin and `Day` refusing negative values, **organisations founded before 1970 could not record their founding date**.

#### 3. Scope and exclusions
- **In scope:**
  - the organisation's time-zone setting (history and effective dates);
  - the founding date with its evidence reference;
  - the local-date and "today" queries;
  - the `Day` ↔ date mapping;
  - Governance's `UnitsAsAt` refusing days before the founding date;
  - Governance's source of "today";
  - tests and the developer guide.
- **Out of scope:**
  - Membership's calendar binding and executors (MEM-06);
  - S3-1e, I-6, `manage-claims`, the import, Newsletter;
  - Organisation S4 (units, belonging);
  - holidays, working days, scheduling (D-299 deferred);
  - production;
  - the settings screen, until PQ-1 (P4 is a placeholder).

#### 4. Verified source inventory
| Source | Fact | Label |
|---|---|---|
| D-239 (register) | Membership owns the consumer port `OrganisationCalendar` ("the organisation's local calendar date at instant t"); **Organisation owns the implementation and the setting**; Membership must not read the legacy `organisations.timezone`, own a time zone or use UTC as a substitute | ACCEPTED |
| D-276, D-280 | until S4, Governance learns active units through Organisation's `UnitsAsAt`: only the root unit, "active from the organisation's registration"; its identity is derived from the organisation id | ACCEPTED |
| D-336, D-356 | the refusal of days before registration is delivered with PL-13 and verified by extending `UnitsAsAtContractTestCase`; **no informal date conversion**; PL-13 needs its own plan | ACCEPTED |
| D-339 | `InterimRootUnitsAsAt` runs **inside Governance's decision lock** and does no registry read | ACCEPTED |
| D-369, D-370 | as above | ACCEPTED (recorded 2026-11-26) |
| `app/Contexts/Membership/Application/Organisational/Ports/OrganisationCalendar.php:24` | `localDateAt(TenantId, Instant): TimePoint` (days since 1970, UTC arithmetic); a failure must throw | VERIFIED |
| `MembershipServiceProvider.php:125-128` | "Bind the calendar and switch the closer to `ScheduledResignationExecutor` TOGETHER, in one authorised change" | VERIFIED |
| `app/Contexts/Governance/Domain/Organisational/Day.php` | "an organisation-local calendar date, as a day ordinal"; **no origin stated; refuses negative values** | VERIFIED |
| `app/Contexts/Governance/Application/Organisational/Ports/UnitsAsAt.php`; `Infrastructure/Organisational/InterimRootUnitsAsAt.php` | port `asAt(TenantId, Day)`; interim root-only adapter; "days before the registration are NOT refused yet" | VERIFIED |
| `tests/Unit/Contexts/Governance/Application/Organisational/Ports/UnitsAsAtContractTestCase.php` | 5 contract tests; every adapter must pass | VERIFIED |
| `app/Contexts/Organisation/` | only `Application/Published/RootUnitIdentity.php`: **no Organisation domain, store or migrations exist** | VERIFIED |
| `config/organisation_routing.php:21-25` | organisation-database migration paths per context (Platform, Membership, Governance); none for Organisation | VERIFIED |
| `app/Contexts/Platform/Domain/FoundingApplication.php`; D-174; D-193 R-B | the founding application names the registrar and platform contacts; **a contact receives no authority** | VERIFIED / ACCEPTED |
| `config/app.php:94` | `'timezone' => 'UTC'` (server time; must never stand in for an organisation's calendar) | VERIFIED |

#### 5. Accepted decisions and constraints (summary)
- Organisation owns the calendar and its setting (D-239, D-369).
- The owner or administrator sets the time zone (D-369).
- A change is effective-dated and history is kept (D-369).
- The founding date is the historical boundary; the joining day is separate (D-370).
- No informal conversion (D-356).
- No registry read inside Governance's decision lock (D-339).
- Membership owns no time zone (D-239).
- No cross-context table access.

#### 6. Domain ownership (PROPOSAL)
| Fact | Owner | Consumers |
|---|---|---|
| the organisation's time-zone settings (zone id, effective from, who set it, when) | **Organisation** | Organisation's calendar query |
| the founding date and its evidence reference | **Organisation** | Governance (`UnitsAsAt`), later Membership |
| the joining day | **Platform** (the registry already records the founding and operational transitions) | Organisation may read it through Platform's published routing; Governance never |
| `Day` (Governance's day ordinal) | Governance's own type | — |
| "today" for a Governance act | Governance asks Organisation through its own port | — |
| the local date for Membership | Membership's existing `OrganisationCalendar` port | — (MEM-06 binds it) |

#### 7. Proposed conceptual contract (Organisation, Published Language)
```
OrganisationCalendarQuery (Organisation Application, published)
  localDateAt(TenantId O, Instant t)  → CalendarDate | Refusal
  today(TenantId O)                   → CalendarDate | Refusal     = localDateAt(O, now)
  foundedOn(TenantId O)               → CalendarDate + evidenceRef | Refusal
Refusal: NotEstablished (no calendar or founding date recorded) · Unavailable (cannot read) · NotTheRoutedOrganisation
```
- `CalendarDate` is a plain date. The Organisation domain stores the zone **id**. The conversion from an instant to a local date uses the IANA rules in **Infrastructure** (PHP's tz database), keeping "the domain never sees a time zone" true for every consumer.
- **No consumer receives a time zone, only dates.**

#### 8. Organisation calendar model (PROPOSAL)
- **`OrganisationCalendar`** (aggregate, per organisation) holds an ordered list of `TimeZoneSetting{zoneId, effectiveFrom: Instant, setBy, setAt, basis}` and a `Founding{date, evidenceRef, recordedBy}`.
- **Invariants:**
  - zone ids must be valid IANA ids;
  - settings are strictly ordered by `effectiveFrom`;
  - a new setting's `effectiveFrom` is **not earlier than now** (history cannot be rewritten);
  - one founding date (changed only by an explicit correction, which keeps the old value).
- **Commands:**
  - `SetTimeZone(O, zoneId, effectiveFrom, actor)`;
  - `RecordFounding(O, date, evidenceRef, actor)`;
  - `CorrectFounding(O, date, evidenceRef, reason, actor)`.
- **Authority:** per PQ-1.

#### 9. Historical time-zone mapping
- `localDateAt(O, t)` uses the setting with the latest `effectiveFrom ≤ t`.
- **Before the first setting:** see PQ-3. Proposal: the first setting applies backwards to all earlier instants (the organisation's earlier zone is not known otherwise; refusing would make every historical date unusable).
- **Changes are never retroactive** (an invariant), so a past date's mapping never changes. A correction of a wrong setting is a **new** setting effective from now, plus a recorded correction note. Retroactive correction is PQ-4's alternative.

#### 10. `localDateAt` requirements
- **Input:** the organisation and an instant (epoch microseconds, as Membership's `Instant` and Governance's boundary).
- **Output:** the calendar date in the organisation's zone in force at that instant.
- **Refusals:** no calendar established → `NotEstablished`; storage unreadable → `Unavailable`; another organisation → refused.
- **Never** falls back to the server's UTC, a user's zone or a default.

#### 11. `Day` provenance and semantics
- `Day` today is an ordinal with no stated origin, non-negative (`Day.php`); tests use small numbers.
- **PQ-2:** a fixed origin is needed for the mapping. The options:
  - **(a) days since 0001-01-01** (proleptic Gregorian): `Day` stays non-negative and covers any founding date; the mapping to Membership's `TimePoint` (days since 1970) is the constant offset 719 162 (the same civil-date arithmetic as Membership's `DateOrdinal`);
  - **(b) days since 1970 like `TimePoint`:** then `Day` must accept negative values (a change to an accepted type).

  **Recommendation: (a)**: no change to `Day`, only its documented origin.
- **The mapping is a fixed arithmetic rule, not a conversion through a time zone.** A `Day` is already a local date; the time zone only matters when going from an instant to a date (§10).

#### 12. Founding (registration) boundary
- `foundedOn(O)` comes from Organisation's record, entered with its evidence reference (D-370).
- **Who records it:** proposal: the founding registrar, from the founding evidence (as D-148 records offices from evidence). PQ-1 decides whether the administrator may.
- **Governance consumption:** `UnitsAsAt` refuses a `Day` before the founding date (D-336), verified by extending `UnitsAsAtContractTestCase`.
- **D-339:** the read happens inside the decision lock, so the founding date must be read from **the organisation's own database**, which Organisation's adapter uses on the same routed connection. **No central registry read.**
- **Founding date missing:** proposal: fail closed. `UnitsAsAt` refuses (`NotEstablished`), so no Governance act can be recorded until the founding date is entered. This makes recording it part of onboarding.
- **Uncertain founding date** (e.g. only a year is known): PQ-5.

#### 13. Temporal integrity
- **Settings are append-only** (history kept, D-369). The founding date changes only by an explicit correction, keeping the old value.
- **Concurrency:** one aggregate per organisation, version compare-and-set (the pattern of the Governance and Membership stores).
- **What consumers may rely on:** a date given for a past instant never changes later, except through an explicit, recorded founding correction, which can change `UnitsAsAt` answers for days around it. That is a disclosed effect.
- No cache across requests; no shared-τ machinery (D-367 excludes it).

#### 14. Integration architecture
```
Organisation (Domain: OrganisationCalendar; Application: commands + OrganisationCalendarQuery [published];
              Infrastructure: PostgreSQL store in the organisation's own database; IANA conversion)
        ▲                                   ▲
        │ Governance Infrastructure adapter │ (later, MEM-06) Membership Infrastructure adapter
        │  - GovernanceToday port: today(O) → Day (via the §11 mapping)
        │  - UnitsAsAt: OrganisationUnitsAsAt (replaces InterimRootUnitsAsAt): root unit only, refuses Day < founding
Governance                              Membership (OrganisationCalendar port already exists)
```
- **No context reads another's tables.** The adapters live in the consumer's Infrastructure and call Organisation's published query (the pattern of I-4's Platform adapter).
- **The import architecture ratchet records the new imports.**
- Organisation gets its own organisation-database migration path, added to `config/organisation_routing.php`. **Its migration needs the approval control** (PL-05; dev/test only, D-288).

#### 15. Failure and refusal matrix
| Case | Answer | Never |
|---|---|---|
| no time zone set | `localDateAt` / `today` → `NotEstablished` | UTC or the server's zone |
| storage unreadable | `Unavailable` (consumers refuse their act) | a cached or guessed date |
| invalid zone id, or `effectiveFrom` in the past | command refused | partial write |
| founding date missing | `UnitsAsAt` refused (`NotEstablished`) | the joining day as a substitute (D-370) |
| `Day` before founding | `UnitsAsAt` refused (D-336) | an empty unit list read as "no unit" |
| another organisation | refused (routing) | — |
| concurrent change | compare-and-set conflict, retry | lost update |

#### 16. Test strategy and acceptance criteria
| Level | Proves | Acceptance |
|---|---|---|
| Organisation domain unit | ordering, no back-dating, valid zones, founding correction keeps history | invariants hold; each refusal has its reason |
| Organisation application | commands with authority (PQ-1), the query's answers and refusals | as §15 |
| Contract | `OrganisationCalendarQuery` for two organisations; DST edges (an instant before and after a change); the date line | dates match the IANA rules; organisations isolated |
| `UnitsAsAtContractTestCase` (extended) | a day before founding refused; on and after founding the root unit | **both the interim and the new adapter pass** (D-280, D-336) |
| PostgreSQL (isolated harness) | store, history, compare-and-set, the organisation's own database | as above |
| Governance | "today" via the port; the `Day` mapping (§11) round-trips | no informal conversion |
| Architecture | Organisation's domain framework-free; consumers import only the published query; ratchet entries | guards green |

**No test has been run for this plan.**

#### 17. Implementation slices (PROPOSAL; none authorised)
| Slice | Goal | Depends on | Excludes |
|---|---|---|---|
| **P1** | Organisation domain and application: `OrganisationCalendar`, the commands, the query (with in-memory fakes) | PQ-1 … PQ-5 | storage, consumers |
| **P2** | PostgreSQL store in the organisation database; migration (dev/test, approval control); the published query wired | P1 | consumers |
| **P3** | Governance: the `Day` origin documented (PQ-2); a "today" port and adapter; `OrganisationUnitsAsAt` refusing days before founding; contract test extended | P2 | Membership |
| P4 (later) | the settings screen and route for the owner or administrator | PQ-1; P2 | — |
| MEM-06 (separate) | bind Membership's `OrganisationCalendar` **together with** the executors | P2; its own go | — |

Each slice is test-first, with a developer guide, evidence, an independent review and the Principal's acceptance.

#### 18. Risks and unresolved questions
- **PQ-1** (who administers) can block P1's authority checks. Mitigation: P1 can be built with the authority check behind a port, decided before P2.
- **PQ-2** (the `Day` origin): if (b), `Day` changes, an accepted Governance type.
- **Onboarding order:** with a fail-closed founding date, the founding date must be recorded **before** any Governance act, so existing development data and tests need it.
- **The IANA tz database** depends on the PHP and OS version (operational).
- **Existing Governance tests** use small `Day` numbers; under (a) they denote early years (harmless, but worth a note).

#### 19. Dependency and critical-path assessment
PL-13 (P1 → P2 → P3) precedes S3-1e and Newsletter R1 (D-356). P3 also supplies the editor check's "today" (D-367). MEM-06 follows P2 when authorised. **Critical path: PQ decisions → P1 → P2 → P3.**

#### 20. Principal decision checklist
| # | Question | Options | Recommendation |
|---|---|---|---|
| **PQ-1** | Who is the organisation's "owner or administrator" (D-369) in the new model? | (a) an office the organisation's competent organ designates by a resolution part (like the editor, D-361), with an AuthorityCheck act "manage organisation settings" · (b) the organisation's platform contacts, which needs amending D-193 R-B ("no authority") · (c) the founding registrar (D-148) for the first setting, then (a) | **(c) then (a):** the registrar records the initial time zone and founding date at onboarding; later changes by the designated administrator office |
| **PQ-2** | The origin of `Day` | (a) days since 0001-01-01 · (b) days since 1970, with negative values allowed | **(a)** |
| **PQ-3** | Dates before the first time-zone setting | the first setting applies backwards / refuse | **apply backwards** |
| **PQ-4** | Correcting a wrong time-zone setting | a new setting from now (history immutable) / a retroactive correction | **from now**, with a note |
| **PQ-5** | A founding date known only approximately | require a full date / allow a year with a documented convention | **require a full date**; if unknown, the evidence's earliest dated act |
| **PQ-6** | Is MEM-06 (Membership calendar plus executors) in PL-13? | in / separate | **separate** (its own go) |

#### 21. Recommended next bounded step
The Principal answers PQ-1 … PQ-6. Session A then finalises this plan, and the Principal approves it. A separate go follows for **P1** only.

**Traceability:** D-148, D-160, D-174, D-193, D-222, D-239, D-276, D-280, D-288, D-299, D-336, D-339, D-356, D-361, D-366 … D-370 · register rows PL-13, ORG-03, MEM-06 · `UnitsAsAt`, `InterimRootUnitsAsAt`, `UnitsAsAtContractTestCase`, `Day`, `OrganisationCalendar` (paths in §4).
