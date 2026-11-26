# PL-13 EP-01: minimum Organisation calendar: implementation plan v4 (CANDIDATE)

## 0. Status and history
| | |
|---|---|
| **Status** | **CANDIDATE, awaiting Principal review and acceptance.** It authorises no implementation, worktree, branch or commit. **P1 needs its own go** |
| **Author** | Session A (plan reconciliation; not an independent review) |
| **Supersedes** | v3 `2026-11-26-pl-13-ep-01-implementation-plan-v3-candidate.md`, kept unchanged. v2 and v1 are kept in `…-implementation-plan-candidate.md` |
| **Applies** | corrections C-1 … C-10 of `2026-11-26-pl-13-ep-01-p1-final-readiness-challenge.md`, as agreed in direction by the Principal, plus the Principal's three clarifications: one captured instant per command; the query contract; proportionality |

**Evidence labels:** ACCEPTED DECISION · APPROVED, UNRECORDED · VERIFIED (CODE) · INFERRED · PROPOSED

## 1. Sources
| Source | Status | Used for |
|---|---|---|
| D-148 | ACCEPTED DECISION | recording from evidence; challengeable; the platform does not judge |
| D-239, D-369 | ACCEPTED DECISION | Organisation owns the time zone; effective-dated; history kept; no substitute |
| D-276, D-280 | ACCEPTED DECISION | the interim `UnitsAsAt` stays until S4's unit-store commit |
| D-336, D-339, D-356 | ACCEPTED DECISION | Governance's boundary refusal; no registry read in the lock; "today"; delivered with PL-13 |
| D-370 as refined by D-371; D-372; D-373 | ACCEPTED DECISION | established existence (date and basis); required conflict declaration; no date from a period |
| D-374 | ACCEPTED DECISION | no calendar answer before the first establishment instant |
| PQ-1, PQ-4, U-1, U-2, U-3, gate model | APPROVED, UNRECORDED | needed before the P1 go (§12) |
| PQ-2, PQ-6 | APPROVED, UNRECORDED | needed before P3 and MEM-06 respectively |
| the architecture ratchet: A-1 (domain purity), A-2 (application), A-3 (cross-context imports, except `Shared` and the listed published language); `Shared` is a closed list (A-6) | VERIFIED (CODE) | §8 |
| Membership's `Instant` is Membership's own type (`app/Contexts/Membership/Domain/Organisational/Instant.php`); `Shared\Domain\ValueObjects\ActorId` is an opaque, non-empty string | VERIFIED (CODE) | §3 |

**Not recorded and not to be recorded:**
- **PQ-3**, withdrawn by D-374;
- **PQ-5**, replaced by D-371 … D-373.

## 2. Scope
- **P1 (this plan's first slice):** Organisation **Domain + Application**, in-memory behaviour through test doubles, tests, the developer guide and the evidence.
- **P2:** persistence, real zone rules, the migration.
- **P3:** Governance integration.
- **MEM-06:** separate.

**Not in PL-13:**
- the administrator office;
- any time-zone change command;
- correction or challenge;
- historical calendar answers;
- a production authority mechanism, I-6;
- S4;
- UI;
- production.

**Proportionality:** none of the following are introduced:
- event sourcing;
- distributed transactions;
- snapshot frameworks;
- a calendar framework;
- a shared temporal library;
- an evidence or document subsystem;
- production authorisation;
- UI.

## 3. Organisation value types (C-4, C-3)
All are `final readonly` with a private constructor and named factories, following the `Day` convention (VERIFIED (CODE)). They live in `app/Contexts/Organisation/Domain/Calendar/`.

| Type | Representation | Validation | Comparison | Arithmetic |
|---|---|---|---|---|
| **`Instant`** | an integer number of **microseconds since 1970-01-01T00:00:00Z** | any PHP `int`. The platform is 64-bit (`PHP_INT_SIZE` = 8, VERIFIED on the development host), giving about ±292 000 years, so overflow is not reachable from real clocks | `isBefore`, `equals` (integer compare) | **none in P1** (tests write `T−1` as literal integers) |
| **`CalendarDate`** | year, month, day | `checkdate`; **year 1 … 9999** (PROPOSED: a representation bound matching PQ-2's origin and PHP's date range; not a domain rule) | lexicographic on (year, month, day): `isBefore`, `equals` | **none in P1.** Conversion to a Governance `Day` is P3, in Governance Infrastructure |
| **`ZoneId`** | a non-empty, trimmed string | non-empty only; **whether a zone exists is checked by the application through `ZoneRules`** (C-3) | `equals` | none |
| **`EvidenceRef`** | a non-empty, trimmed string | non-empty only. **It is a reference, not evidence** (C-10) | `equals` | none |
| actor | **`Shared\Domain\ValueObjects\ActorId`** (reused; opaque) | its own | — | — |

- **Nothing is added to `Shared`; Membership's `Instant` is not imported.**
- **Adapters translate at the boundaries in later slices:**
  - P3: Governance's `DateTimeImmutable` → `Instant`, and `CalendarDate` → `Day`;
  - MEM-06: Membership's `Instant` ↔ Organisation's `Instant`.

## 4. Two aggregates (C-2)
**Why two:**
- after D-374, **no invariant spans the time-zone history and the established existence**;
- the time-zone answers no longer depend on existence (A-6 removed), and existence never depends on the time zone;
- one aggregate would create a false consistency and concurrency boundary.

### 4.1 `OrganisationTimeZone` (one per organisation)
- **State:** the `organisation` (`TenantId`) and an ordered, append-only list of `TimeZoneSetting{zoneId, effectiveFrom: Instant, reason: ?string, recordedBy: ActorId, recordedAt: Instant}`.
- **Factory `establish(O, zoneId, actor, at: Instant)`:** the first setting, with `effectiveFrom = recordedAt = at`. **`at` is supplied by the application's captured clock instant, never by a caller** (C-1, D-374).
- **Domain method `change(zoneId, effectiveFrom, reason, actor, at)`:**
  - refused if `effectiveFrom` is before `at`, or the reason is empty;
  - refused if `effectiveFrom` is not after the last setting's `effectiveFrom`;
  - otherwise appended (PQ-4, D-369).
  - **No application command calls it in EP-01** (U-2). It exists so that the domain rule and the second-setting timeline are tested.
- **`settingAt(t: Instant): TimeZoneSetting | BeforeCalendar`:** the setting with the latest `effectiveFrom ≤ t`; before the first setting, `BeforeCalendar`.

### 4.2 `EstablishedExistence` (at most one per organisation)
- **State:** `organisation`, `date: CalendarDate`, `basis` (`FoundingEstablished` | `ExistenceEstablished`), `supportingRefs` (≥ 1 `EvidenceRef`), `conflictDeclaration` (`NoneKnown` | `Known(conflictingRefs ≥ 1)`), `recordedBy: ActorId`, `recordedAt: Instant`.
- **Factory `record(…)`:** checks the shape only. **It judges no evidence and adjudicates no conflict** (D-148, D-372).
- **Record-once (C-7):** the application refuses a second recording when the repository already holds one. **This is an EP-01 RESTRICTION (U-3), pending a correction or challenge procedure. It is not a permanent domain invariant**, and the class docblock and the guide say so. No correction workflow exists.
- **What no input accepts:** a period, a year, a joining date or a derived date (D-371, D-373). **The code computes no date.**

### 4.3 Repository ports (Application, one per aggregate)
- `OrganisationTimeZoneRepository`: `find(O): ?OrganisationTimeZone`, `save(OrganisationTimeZone)`;
- `EstablishedExistenceRepository`: `find(O): ?EstablishedExistence`, `add(EstablishedExistence)`.
- **Either port may throw `CalendarStoreUnavailable`** (an Organisation application exception), which is distinct from "not found" (`null`).
- **P1 implementations are in-memory doubles in `tests/`.** They can be configured to throw `CalendarStoreUnavailable`.

## 5. Application (C-1, C-3)
**Ports:**
- `OrganisationClock::now(): Instant`;
- `ZoneRules::isKnown(ZoneId): bool` and `localDateOf(ZoneId, Instant): CalendarDate`;
- `CalendarAuthority::mayRecord(TenantId, ActorId, CalendarAct): bool`, where `CalendarAct` ∈ {`EstablishTimeZone`, `RecordEstablishedExistence`};
- the two repositories.

**Commands and handlers. One instant is captured per execution (C-1):**

| Step | `EstablishTimeZoneHandler(O, zoneId, actor)` | `RecordEstablishedExistenceHandler(O, date, basis, supportingRefs, conflictDeclaration, actor)` |
|---|---|---|
| 1 | `at = clock.now()`, **once** | `at = clock.now()`, **once** |
| 2 | `authority.mayRecord(O, actor, EstablishTimeZone)`; false → refused, nothing read or written | the same, with `RecordEstablishedExistence` |
| 3 | `zoneRules.isKnown(zoneId)`; false → refused, nothing written | (no zone) |
| 4 | `repo.find(O)` is not null → refused (already established) | `repo.find(O)` is not null → refused (EP-01 restriction, C-7) |
| 5 | `OrganisationTimeZone::establish(O, zoneId, actor, at)`; `save` | `EstablishedExistence::record(…, actor, at)`; `add` |

- **The caller supplies no instant.** The handler is the only write path.
- **Validation cannot be bypassed:** the zone check and the authority check precede construction.
- **The domain receives explicit values and touches no clock or framework.**

## 6. The published query (Organisation, Published Language)
**`OrganisationCalendarQuery` has two independent methods. Each reads exactly one aggregate**, so no method needs a snapshot across the two:

```
localDateAt(TenantId O, Instant t) → CalendarDate | CalendarRefusal   (reads OrganisationTimeZone only; converts with ZoneRules)
establishedExistence(TenantId O)   → {CalendarDate date, Basis basis} | CalendarRefusal   (reads EstablishedExistence only)
CalendarRefusal: NotEstablished · BeforeCalendar · Unavailable
```
(`NotTheRoutedOrganisation` belongs to the P2/P3 routing adapter, not to P1.)

| State | `localDateAt(O, t)` | `establishedExistence(O)` |
|---|---|---|
| neither fact | `NotEstablished` | `NotEstablished` |
| only the time zone | a date (or `BeforeCalendar`) | `NotEstablished` |
| only existence | `NotEstablished` | date and basis |
| time-zone store unavailable | `Unavailable` | unaffected |
| existence store unavailable | unaffected | `Unavailable` |
| `t` before the first establishment instant | `BeforeCalendar` | — |
| `t` at or after a later setting's `effectiveFrom` | the later setting's date | — |

- **No defaults or fallbacks:** not UTC, the server, a user's zone, the legacy column, the joining date or a period.
- **No snapshot is promised across the two methods.** A consumer needing both calls both, and may see facts recorded between the calls. **P2 note (INFERRED):** this is harmless, because the two facts are independent and each is append-only or recorded once; P2 designs no transaction for it.
- **Future instants (C-8):** an answer for `t` after the latest recorded setting is **provisional**; a later setting can change it. The query stays deterministic over the stored history and has no clock.
- **Exposure:** the query returns no zone id, evidence reference or conflict list.
  - Those stay in Organisation's records for the registrar's audit (a later read model).
  - **"Founded on" may only be displayed for `FoundingEstablished`** (D-371).

## 7. Time-zone timeline (D-369, D-374)
`S1 = (Z1, T1)` is established at `T1`; `S2 = (Z2, T2)` is set through the domain method with `T2 ≥ recordedAt₂`.

| `t` | Answer |
|---|---|
| any `t`, no setting | `NotEstablished` |
| `T1 − 1` | `BeforeCalendar` |
| `T1` | date in `Z1` |
| between | date in `Z1` |
| `T2 − 1` | date in `Z1` |
| `T2` and after | date in `Z2` |

`S1` is never rewritten, and `T1` is never derived from the existence date.

## 8. Architecture verification (C-5)
- **Reused, not duplicated (VERIFIED (CODE)):**
  - A-1 (`Domain`: no `Illuminate\`, `Laravel\`, `App\Models\`, no facades);
  - A-2 (`Application`: no facades, Eloquent, `App\Models\`);
  - A-3 (no other context except `Shared` and the published language).

  `ArchitectureRatchetTest` fails on any new violation, for Organisation as for every context.
- **Known ratchet limits** (VERIFIED (TEST CODE)): class names inside strings are not seen; libraries such as Carbon are not flagged. **P1 uses only PHP's standard library and `Shared`'s `TenantId` / `ActorId`; review checks this.**
- **One new guard:** a test that scans `app/` and fails if any class `implements` `CalendarAuthority`.
  - **It verifies** that no production implementation exists (U-1).
  - **It does not verify** anything about bindings, the doubles' behaviour or future production authority. Being text-based, it shares the ratchet's blind spot for indirect declarations.

## 9. Test doubles (C-6)
- Tests use a deterministic **`FixedOffsetZoneRules`**, with **fictional ids only** (for example `Test/Plus02`, `Test/Minus05`).
- Also a **`FixedClock`**, in-memory repositories (with an "unavailable" switch), and a **`StubCalendarAuthority`** that records what was asked (the pattern of Governance's `StubRecordingAuthority`).
- All live under `tests/Unit/Contexts/Organisation/…/Doubles/`.
- **P1 does not verify** real IANA ids, daylight saving, date-line behaviour or the production zone database. **Those are P2.**

## 10. Evidence-reference limitation (C-10)
- P1 records evidence **references** and checks only:
  - presence;
  - the data-shape rules (a valid date, a stated basis, at least one supporting reference, a conflict declaration with at least one reference when it is "known").
- **It does not retrieve, verify, evaluate or adjudicate any document.**
- D-148's "checks that the documents exist" needs a document store; **that check is deferred.** The guide states this.
- No test, guide or name may imply that evidence was verified or that a conflict was resolved.

## 11. Slices
| Slice | Contents | Excludes |
|---|---|---|
| **P1** | §3 … §10 | persistence, migrations, Infrastructure, providers, routes, Governance, Membership, Platform, Identity, UI, a change command, correction |
| **P2** | PostgreSQL stores (organisation database, the routed connection Governance's lock uses, D-339), the Organisation migration path + approval control (development and test), compare-and-set for `OrganisationTimeZone`, the real `ZoneRules` (IANA, daylight saving, date line), the published-language baseline | consumers |
| **P3** | Governance ports and adapters (the existence boundary as `Day`; "today"), `CalendarDate → Day` (PQ-2), the interim adapter's one new refusal (D-276 kept), the contract test extended, the provider bindings of the query | S4, Membership |
| MEM-06 | Membership binding with executors | its own go |

## 12. Prerequisites (approved, unrecorded; not recorded here)
| Approval | P1 | Later |
|---|---|---|
| U-1 (port, no production answer) | **required** | — |
| U-2 (no change command) | **required** | — |
| U-3 (record once, EP-01) | **required** | — |
| PQ-4 (forward only, reason) | **required** (domain `change`) | — |
| gate model | **required** (the go) | — |
| PQ-1 (registrar first; office deferred) | recommended (the meaning of the act) | — |
| PQ-2 (`Day` origin) | — | P3 |
| PQ-6 (MEM-06 separate) | — | MEM-06 |

## 13. P1 test matrix and traceability
| # | Test | Requirement | Source |
|---|---|---|---|
| 1 | establish: stored with `effectiveFrom = recordedAt = clock instant` (one capture, asserted with a clock double counting calls) | no back-dating; consistent timestamps | D-374, C-1 |
| 2 | establish twice → refused | history not rewritten | D-369 |
| 3 | unknown zone id → refused, nothing written | valid zone | C-3 |
| 4 | domain `change`: back-dated, empty reason or out of order → refused; valid → appended | forward only, reason | PQ-4, D-369 |
| 5 | the §7 timeline | selection, D-374 | D-369, D-374 |
| 6 | offset rollover (local date ≠ UTC date) | no UTC substitute | D-239 |
| 7 | existence with each basis → answered with that basis | two bases | D-371 |
| 8 | missing supporting reference / basis / conflict declaration; `Known` without references; invalid date → refused, nothing written | data shape | D-371, D-372 |
| 9 | `NoneKnown` and `Known(refs)` stored as declared | no concealment | D-372 |
| 10 | second existence recording → refused | EP-01 restriction | U-3, C-7 |
| 11 | authority denied → refused, repository untouched, question recorded; granted → written (both commands) | no bypass | U-1 |
| 12 | two organisations isolated (both aggregates, both query methods) | isolation | testing rule 9 |
| 13 | the §6 query table, including `Unavailable` from each store independently | the query contract | §6 |
| 14 | architecture: no `app/` class implements `CalendarAuthority` | no production authority | U-1, C-5 |

"No period, year or joining-date input" and "no computed date" are **structural** (no such parameter exists). Review checks them.

## 14. Lifecycle gates (approved, unrecorded)
| Gate | Meaning | Is not |
|---|---|---|
| A. Implementation complete | §13 in the §15 file scope | verified |
| B. Verification evidence | the RED run recorded before the code; the GREEN run; the Architecture suite with no new failures beyond the 4 known ones (PBDIGIT-358), **run in the dedicated worktree** | reviewed |
| C. Developer documentation | `developer_guide/organisation/` step guide and index; **no administrator instructions** (no runtime path) | accepted |
| D. Fixed commit | **only if the P1 go explicitly authorises it**; one commit on the named branch; no push or merge | acceptance |
| E. Independent review | a commissioned reviewer examines commit D | acceptance |
| F. Principal acceptance | accept or reject | merge, push, production migration, newsletter sending |

## 15. File boundaries and worktree (C-9)
- **Files:**
  - `app/Contexts/Organisation/Domain/Calendar/*`;
  - `app/Contexts/Organisation/Application/Calendar/*` (including the published query under `Application/Published/` beside `RootUnitIdentity`);
  - `tests/Unit/Contexts/Organisation/**`;
  - one `tests/Architecture/*` test (§8);
  - `developer_guide/organisation/*`;
  - `docs/publicdigit/organisation/evidence/*`.
- **Nothing else.** If anything else is needed, **stop and report.**
- **Worktree (to be confirmed at the go, not created now):**
  - a dedicated worktree and branch based on **`9cfd8d857`**. The commit exists and is the current `HEAD` (VERIFIED (git), 2026-11-26). It contains D-369 … D-374 and plan v3; **v4 and the readiness reports are not in it until committed.**
  - **Before creating it, confirm that:**
    - the base is still appropriate;
    - the branch name is unused;
    - the new worktree is clean;
    - no existing worktree is touched (`nrna1-identity-i4`, `nrna1-s5-g1` and the `.claude/worktrees/*` entries stay untouched);
    - the main tree's uncommitted files from other sessions are not carried over.

## 16. What P1 does not authorise
P1 does not authorise any of the following:
- persistence, migrations, Infrastructure, providers or routes;
- Governance, Membership, Platform or Identity changes;
- UI;
- a production authority;
- a change command or correction;
- historical answers;
- verified evidence;
- push, merge, deployment or production use;
- P2, P3 or MEM-06.

**Traceability:** D-148, D-239, D-276, D-280, D-288, D-336, D-339, D-356, D-369 … D-374 · PQ-1, PQ-2, PQ-4, PQ-6, U-1 … U-3, gates (approved, unrecorded) · readiness challenge C-1 … C-10 · plan v3.
