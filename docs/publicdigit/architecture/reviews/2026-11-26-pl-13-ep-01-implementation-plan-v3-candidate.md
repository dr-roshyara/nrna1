# PL-13 EP-01: minimum Organisation calendar: implementation plan v3 (CANDIDATE)

## 0. Status and history
| | |
|---|---|
| **Status** | **CANDIDATE, awaiting Principal acceptance.** It authorises no implementation. **P1 needs its own go**, naming the branch or worktree, the scope, the verification and any commit |
| **Author** | Session A (plan reconciliation; not an independent review) |
| **Supersedes** | plan v2 `2026-11-26-pl-13-ep-01-implementation-plan-candidate.md` (kept unchanged as history; its Annex A holds v1) |
| **Reconciled with** | the reconciliation proposal (A-1 … A-14) and the final semantic/temporal challenge (`2026-11-26-pl-13-ep-01-final-semantic-temporal-challenge.md`) |

**Labels:** ACCEPTED DECISION · APPROVED, UNRECORDED (a Principal approval of 2026-11-26 without a decision number yet) · CANDIDATE DESIGN

## 1. Sources of every requirement
| Source | Status | Content used here |
|---|---|---|
| D-148 | ACCEPTED DECISION | the registrar records from evidence; challengeable; the platform checks only presence |
| D-239, D-369 | ACCEPTED DECISION | Organisation owns the time zone; effective-dated; history kept; never inferred |
| D-276, D-280 | ACCEPTED DECISION | interim `UnitsAsAt`; retired only in S4's unit-store commit; one contract test |
| D-336, D-356 | ACCEPTED DECISION | refuse days before the boundary; delivered with PL-13; no informal conversion; "today" |
| D-339 | ACCEPTED DECISION | no registry read inside the decision lock |
| D-370 as refined by **D-371** | ACCEPTED DECISION | the boundary = **established existence** (date + basis); joining is separate |
| **D-372** | ACCEPTED DECISION | conflicting evidence: determination + required declaration, or nothing |
| **D-373** | ACCEPTED DECISION | no date from a period |
| **D-374** | ACCEPTED DECISION | the calendar answers only from the first time zone's establishment instant (PQ-3 withdrawn) |
| PQ-1 | APPROVED, UNRECORDED | the founding registrar establishes the initial settings; the administrator office is deferred |
| PQ-2 | APPROVED, UNRECORDED | `Day` counts from 0001-01-01 (the offset to 1970 is 719 162 days) |
| PQ-4 | APPROVED, UNRECORDED | changes, when authorised, apply forward only, with a reason |
| PQ-6 | APPROVED, UNRECORDED | MEM-06 separate |
| U-1, U-2, U-3 | APPROVED, UNRECORDED | Organisation-owned authority port with no production answer; no time-zone change command until the office exists; no correction, a production gate |
| lifecycle gates | APPROVED, UNRECORDED | A … F, separate |

**Discrepancy:** the "approved, unrecorded" rows need a recording authorisation before the P1 go (§12).

## 2. Scope
**In scope (PL-13):**
- the time-zone setting (establishment; the forward-only change rule in the domain);
- the established-existence fact;
- the `localDateAt` and `establishedExistence` queries;
- Governance's "today" and boundary;
- the `Day` conversion;
- tests, developer guides, evidence.

**Out of scope:**
- the administrator office;
- any time-zone change command;
- correction and challenge;
- historical calendar answers before establishment (D-374);
- the production authority mechanism, I-6;
- MEM-06;
- Organisation S4 and the unit store;
- holidays (D-299);
- UI (P4);
- production.

## 3. Domain model (CANDIDATE DESIGN)
**Organisation context:**
- **Aggregate `OrganisationCalendar`** (one per organisation):
  - `settings`: an append-only, ordered list of `TimeZoneSetting{zoneId, effectiveFrom, reason?, recordedBy, recordedAt}`;
  - `existence`: an optional `EstablishedExistence`.
- **`EstablishedExistence{date, basis, evidenceRefs (≥ 1), conflictDeclaration, recordedBy, recordedAt}`:**
  - `basis` is `FoundingEstablished` or `ExistenceEstablished` (D-371);
  - `conflictDeclaration` is `NoneKnown` or `Known(conflictingRefs ≥ 1)`, **required, no default** (D-372).

**Invariants:**

| # | Invariant | Source |
|---|---|---|
| I-1 | a zone id is valid (checked through a zone-rules port) | D-369 |
| I-2 | the first setting's `effectiveFrom` = its establishment instant | **D-374** |
| I-3 | a later setting (domain method only, no command in EP-01): `effectiveFrom ≥ recordedAt` and a non-empty reason; ordered; never rewritten | PQ-4, D-369 |
| I-4 | established existence is recorded **at most once**; a second recording is refused; never rewritten | U-3 |
| I-5 | it has at least one evidence reference, a stated basis, a valid date and a conflict declaration | D-371, D-372 |
| I-6 | no field accepts a period, a joining date or a derived date; **the domain never computes a date** | D-371, D-373 |

**What the domain does not do:**
- authority (the application asks the port);
- judging evidence;
- adjudicating conflicts.

## 4. Application (CANDIDATE DESIGN)
**Commands:**
- `EstablishTimeZone(O, zoneId, actor)`;
- `RecordEstablishedExistence(O, date, basis, evidenceRefs, conflictDeclaration, actor)`.

  **No change command** (U-2).

**Ports (Organisation Application, consumer-owned):**
- **`CalendarAuthority::mayRecord(O, actorRef, act)`:**
  - `actorRef` is opaque;
  - `act` ∈ {`establish-time-zone`, `record-established-existence`} (internal, revisable);
  - **no implementation under `app/` in EP-01**, so the commands are not wired anywhere (U-1);
  - doubles only under `tests/`.
- **`ZoneRules`:** `isValid(zoneId)` and `localDate(zoneId, instant)`. P1 uses a fixed-offset double; P2 adds the real adapter.
- **`OrganisationCalendarRepository`.**

**Published query** (Organisation Application, Published Language):
```
localDateAt(TenantId O, Instant t) → CalendarDate | Refusal
establishedExistence(TenantId O)   → {CalendarDate date, Basis basis} | Refusal
Refusal: NotEstablished · BeforeCalendar (t < first establishment instant; D-374) · Unavailable · NotTheRoutedOrganisation
```
- **No consumer receives a zone id, the evidence or the conflict list.** They stay with Organisation's record.
- **"Founded on" may only ever be displayed for the `FoundingEstablished` basis** (D-371).

## 5. Time-zone behaviour (D-374)
- `localDateAt(O, t)`:
  - **`t` before the first setting's establishment instant** → `BeforeCalendar`;
  - **no setting** → `NotEstablished`;
  - otherwise, the setting with the latest `effectiveFrom ≤ t`, converted by `ZoneRules`.
- **No fallback**: not UTC, not the server's zone, not a user's zone, not the legacy `organisations.timezone` (D-239).
- **Recording established existence never changes any time-zone answer.** The time zone and existence are independent; A-6 is removed.

## 6. Governance integration (P3; D-276, D-336, D-339)
- **`InterimRootUnitsAsAt` is extended, not replaced or retired.** It gains one check through a new Governance port, `OrganisationExistenceBoundary::boundaryOf(O): Day` (the name is Governance's):
  - no established existence → `ExistenceBoundaryNotEstablished`;
  - `day < boundary` → `BeforeExistenceBoundary`;
  - unreadable → `Unavailable`.
- **It throws; it never returns an empty unit list.**
- **Retirement stays with S4's unit-store commit (D-276).** P3 updates the adapter's pre-D-356 docblock.
- **`OrganisationToday::today(O): Day`** = `localDateAt(O, GovernanceClock::now())` converted (D-356).
- **The `Day` ↔ `CalendarDate` arithmetic lives in Governance Infrastructure**; `Day` = days since 0001-01-01 (PQ-2). Governance Domain imports nothing from Organisation or Membership.
- **Organisation's store is in the organisation's own database**, on the routed connection; no registry read (D-339).
- **Governance → Organisation's published language is the existing direction** (`RootUnitIdentity`). There is no Organisation → Governance dependency.
- **`UnitsAsAtContractTestCase` gains the refusal cases** (D-336 (3)); the in-memory double and the interim adapter both pass.

## 7. Failure and refusal matrix
| Case | Answer | Never |
|---|---|---|
| no time zone | `NotEstablished` | UTC or another substitute |
| instant before establishment | `BeforeCalendar` | a guessed date (D-374) |
| no established existence | `NotEstablished`; Governance `ExistenceBoundaryNotEstablished` | the joining date, a period, a default |
| day before the boundary | `BeforeExistenceBoundary` | an empty unit list |
| unreadable | `Unavailable` | cache or default |
| another organisation | `NotTheRoutedOrganisation` | — |
| authority denied or absent | command refused, or not wired | a fake in `app/` |
| second existence recording | refused | overwrite |
| missing evidence, basis or conflict declaration; invalid date or zone | refused | partial write |

## 8. Compatibility (corrected)
- **Governance's Establish and Attach already cannot run outside tests**: `RecordingAuthorityPort` is unbound (inferred from code, not executed). **P3's refusal therefore changes test behaviour only** until an authority adapter is bound. Before that happens, a recording path for established existence must exist.
- **No runtime recording path exists in EP-01.** There is no administrator or operator instruction. Tests create their own data, named as test data; fixtures are never evidence.
- **The P2 migration is schema-only and writes no rows** (asserted by a test). It is for development and test only, under the approval control (D-288).

## 9. Slices
| Slice | Contents | Does not include |
|---|---|---|
| **P1** | Organisation **Domain + Application**: §3, §4 (two commands, three ports, the query over the repository port), §5 with a fixed-offset `ZoneRules` double; in-memory repository and authority doubles in `tests/` | migrations, persistence, Infrastructure, providers, Governance, Membership, Platform, Identity, UI, real zone data, change command, correction |
| **P2** | PostgreSQL store (organisation database), Organisation migration path + approval control, compare-and-set, the real `ZoneRules` adapter with real daylight-saving and date-line tests, the published-language baseline entries | consumers, wiring |
| **P3** | §6: Governance ports and adapters, arithmetic tests, interim adapter refusal, contract test extension, ratchet and baseline entries, the binding of Organisation's query | the unit store, S4, Membership |
| P4 (later) | the settings screen | until the administrator office, I-6 |
| MEM-06 | Membership binding with executors | its own go |

### P1 acceptance criteria (gate A)
1. **The aggregate enforces I-1 … I-6.** Each rule has an allowed-case test and a test for each refusal reason.
2. **Both commands refuse when the authority double denies**, and work when it grants.
3. **§5 refusals and answers**, including `BeforeCalendar` exactly at and before the establishment instant, and two settings applied at their boundaries (the second set through the domain method).
4. **Established existence:** both bases; a conflict declaration that is required and lists references when "known"; a second recording refused; no derived dates (no API accepts a period).
5. **Two organisations isolated** in the query.
6. **Architecture:**
   - (a) Organisation Domain has no framework import, following the pattern of `ReferenceGeographyDomainPurityTest`;
   - (b) no `app/` class implements `CalendarAuthority`;
   - (c) Organisation imports no other context: **first check whether the existing cross-context ratchet (`ArchitectureRatchetTest`) already enforces this. Reuse it if so; add a guard only if it does not.**
7. **File scope:** only `app/Contexts/Organisation/{Domain,Application}/`, `tests/`, the developer guide and the evidence. **Stop and report otherwise.**

## 10. Lifecycle gates
| Gate | Meaning | Is not |
|---|---|---|
| **A. Implementation complete** | §9 P1 criteria | verified, accepted |
| **B. Verification evidence** | the RED run recorded before the code; the GREEN run; the Architecture suite with no new failures beyond the 4 known ones (PBDIGIT-358); redacted evidence | reviewed |
| **C. Developer documentation** | the developer guide and its index (no administrator instructions: no runtime path) | accepted |
| **D. Fixed commit** | **only if the P1 go explicitly authorises it**, on the branch or worktree it names; one commit; no push, no merge | acceptance |
| **E. Independent review** | a commissioned fresh reviewer examines commit D | acceptance |
| **F. Principal acceptance** | the Principal accepts or rejects | merge, push, production migration, newsletter sending |

**No gate implies the next one.** Acceptance does not authorise merge; merge does not authorise push; push does not authorise a production migration; a production migration does not authorise sending newsletters.

## 11. Production-readiness gates (all open)
1. a correction or challenge procedure for established existence (D-371, U-3);
2. the production authority mechanism for `CalendarAuthority` (U-1), with I-6;
3. the administrator office, before any time-zone change (U-2);
4. the production migration authorisation (D-288).

## 12. Unresolved matters
- The recording of PQ-1, PQ-2, PQ-4, PQ-6, U-1 … U-3 and the gates: **needed before the P1 go.**
- **ASSUMPTION** (from the final challenge): the naming decision carries a date. It is relevant only as an example of existence evidence; no rule depends on it.

## 13. What P1 does not authorise
P1 does not authorise any of the following:
- persistence, migrations or Infrastructure;
- Governance, Membership, Platform or Identity changes;
- UI;
- a production authority mechanism;
- time-zone changes or corrections;
- historical calendar answers;
- merge, push or deployment;
- any work in P2 or P3.

**Traceability:** D-148, D-239, D-276, D-280, D-288, D-299, D-336, D-339, D-356, D-369, D-370, D-371 … D-374 · PQ-1, PQ-2, PQ-4, PQ-6, U-1 … U-3 (approved, unrecorded) · plan v2 · reconciliation proposal A-1 … A-14 (A-6 removed by D-374) · final challenge §3 … §10.
