# PL-13 EP-01 P1: final readiness challenge

| | |
|---|---|
| **Status** | **READ-ONLY CHALLENGE.** It decides nothing, modifies no plan and authorises nothing |
| **Author** | Session A, the author of plan v3: **not independent assurance** |
| **Subject** | `2026-11-26-pl-13-ep-01-implementation-plan-v3-candidate.md` (unchanged) |
| **Tests run** | **none** (read-only round) |

**Evidence labels:** VERIFIED (CODE) · VERIFIED (TEST CODE, read, not run) · DOCUMENTED · INFERRED · PROPOSED

## Disagreements and self-corrections, stated first
1. **Plan v3's single aggregate is no longer justified.** I proposed it, but after D-374 removed A-6, **no invariant spans the time-zone settings and the established existence**. One aggregate would couple two independent facts in one concurrency boundary (§4, correction C-2).
2. **Plan v3 has two concrete defects** (§15):
   - **no clock port:** the establishment instant would have to come from the caller, so it could be back-dated, which undermines D-374;
   - **an unworkable instant type:** Organisation cannot use Membership's `Instant` (a cross-context import, rule A-3), and `Shared` is a closed list (rule A-6).
3. **Two of the three proposed new architecture guards are redundant.** The existing ratchet already enforces them for every context, including Organisation (§10).
4. **The standing instruction asks for a commit at the end of each step; this prompt forbids it.** I follow the prompt. Nothing is staged or committed.

## 1. Executive verdict
**READY WITH MINOR PLAN CORRECTIONS.**
- There are **ten corrections** (§16), none of which needs a new Principal decision.
- They are all within the plan's own design latitude: a clock port, two aggregates, the instant and date types, guard reuse, test hygiene and classification notes.
- **Five approvals that are still unrecorded must be recorded before the P1 go:** PQ-4, U-1, U-2, U-3 and the gates. PQ-1 is recommended too. PQ-2 and PQ-6 are needed only before P3 and MEM-06 (§13).

## 2. Evidence basis
| Fact | Label |
|---|---|
| **The architecture ratchet** (`tests/Architecture/Support/ArchitectureRatchet.php`, `violations()`) scans **every** file under `app/Contexts/<Context>/<Layer>/`. It applies: **A-1** in `Domain` (no `Illuminate\`, `Laravel\`, `App\Models\`, no facade calls); **A-2** in `Application` (no facades, Eloquent, `App\Models\`); **A-3** for any layer (no import of another context except `Shared` and listed published types). `ArchitectureRatchetTest::test_the_source_tree_has_no_violation_outside_the_baseline_and_no_stale_entry` fails on any new violation | VERIFIED (CODE + TEST CODE) |
| The ratchet's known blind spots: class names inside strings; Eloquent `->save()` (`test_known_blind_spots_stay_documented`) | VERIFIED (TEST CODE) |
| `Shared` is a closed list (`tests/Architecture/baselines/shared-contents.json`; rule A-6) | VERIFIED (CODE) |
| `Instant` exists only as `app/Contexts/Membership/Domain/Organisational/Instant.php` | VERIFIED (CODE) |
| `App\Contexts\Shared\Domain\ValueObjects\ActorId`: an opaque non-empty string value | VERIFIED (CODE) |
| Governance's doubles live in `tests/Unit/Contexts/Governance/Application/Organisational/Doubles/` (for example `StubRecordingAuthority`, which records what was asked and returns the answer the test chose) | VERIFIED (TEST CODE) |
| `app/Contexts/Organisation/` holds only `Application/Published/RootUnitIdentity.php`; the last commit touching it is `031ff641f` (S3-1c) | VERIFIED (CODE, git log) |
| The worktrees are `nrna1-identity-i4`, `nrna1-s5-g1` and two `.claude/worktrees/kos-*`. **None works on Organisation** | VERIFIED (git worktree list) |
| **The main tree carries other sessions' uncommitted changes** (for example `tests/Architecture/MembershipDecisionCreationTest.php`) | VERIFIED (git status) |
| `Day` refuses negative values; it has no origin | VERIFIED (CODE) |
| D-148, D-239, D-276, D-280, D-336, D-339, D-356, D-369 … D-374 | DOCUMENTED (register) |

## 3. P1 scope assessment
| Question | Answer |
|---|---|
| 1. What P1 demonstrates | that the domain rules hold; time-zone setting selection by instant, with the D-374 refusal; recording of established existence (both bases, the required conflict declaration, record-once); authority asked before every write; two-organisation isolation; that the query's answers and refusals are deterministic |
| 2. Not until P2 | durability, compare-and-set under real concurrency, real IANA ids, daylight saving, the date line, the organisation database, the migration |
| 3. Not until P3 | Governance's `Day`, "today", the boundary refusal, `UnitsAsAt` |
| 4. Unnecessary abstraction | **the single-aggregate coupling** (C-2). Otherwise none |
| 5. Premature design | none, if the change method stays domain-only (it is needed for the T2 timeline) |
| 6. Missing capability | **a clock port** (C-1); **Organisation's own instant and date types** (C-4) |
| 7. Code outside scope | **none**, if `ActorId` is reused from `Shared` and no type is added to `Shared` |

**P1 is not usable functionality.** It is a verified core with no runtime entry point. The commands cannot be resolved (no `CalendarAuthority` implementation), and no route, provider or job exists. That is intended (U-1).

## 4. Domain model assessment
**Aggregate boundary.**
- After D-374, the two facts share **no invariant**:
  - the time zone's history depends only on its own settings;
  - established existence depends only on itself.
- One aggregate would make recording existence conflict with a concurrent time-zone write for no domain reason.
- **PROPOSED (C-2): two small aggregates**, each with its own repository port (Rule 9: repositories per aggregate):
  - **`OrganisationTimeZone`** holds the settings history;
  - **`EstablishedExistence`** holds the single fact, recorded once.
- **One query** (`OrganisationCalendarQuery`) reads both.

**Framework independence.**
- The model needs only PHP's standard library (`checkdate` for date validity) and `Shared`'s `TenantId` and `ActorId`.
- **No `DateTimeZone` in the domain:** zone arithmetic sits behind `ZoneRules`.
- The domain is testable without infrastructure.

**Domain rules versus authorisation.**
- The aggregates enforce shape and history rules only.
- The application asks `CalendarAuthority` before loading or changing anything.

**Record-once** is an **EP-01 restriction** (U-3, pending the correction procedure), **not a permanent invariant**. The code and the guide must say so (C-7).

## 5. Time-zone timelines (D-369, D-374)
**Settings:**
- `S1 = (Z1, effectiveFrom = T1)`, established at `T1`. This is the clock instant, never caller-supplied (C-1).
- `S2 = (Z2, effectiveFrom = T2, reason)`, set through the domain method with `T2 ≥ recordedAt₂`.

Instants are integers in microseconds; "just before" means one microsecond earlier.

| Query `t` | Answer | Why |
|---|---|---|
| any `t`, no setting | `NotEstablished` | no substitute (D-239) |
| `T1 − 1µs` | `BeforeCalendar` | D-374 |
| `T1` | date in `Z1` | effective from is inclusive |
| `T1 < t < T2` | date in `Z1` | the latest setting with effective-from at or before `t` |
| `T2 − 1µs` | date in `Z1` | — |
| `T2` | date in `Z2` | inclusive |
| `t > T2` | date in `Z2` | — |

**Verified properties (by construction):**
- the selection is deterministic (a total order on effective-from);
- `S1` is never rewritten;
- adding `S2` changes answers only for `t ≥ T2 ≥ recordedAt₂`;
- no answer exists before `T1`;
- nothing derives `T1` from the existence date (the two aggregates are independent).

**Remaining ambiguity (C-8):** an answer for a **future** instant (`t > now`) can change when a later setting is recorded. No consumer asks about the future: all callers ask about "now" (final challenge, S-1).
- **PROPOSED:** document such answers as provisional.
- **Do not add a clock to the query:** it stays deterministic.

## 6. Established-existence model
**Shape:** `EstablishedExistence{date: CalendarDate, basis, supportingRefs (≥ 1), conflictDeclaration, recordedBy: ActorId, recordedAt}`.

| Scenario | Recorded | Not confused with |
|---|---|---|
| founding protocol dated F | `F`, `FoundingEstablished` | — |
| minutes dated X | `X`, `ExistenceEstablished`; **never shown as "founded"** (D-371) | the founding date |
| joining on J, no evidence | **nothing**: there is no input for a joining date | joining (D-370) |
| "founded during 1998" | **nothing from it**: no input accepts a period or a year (D-373) | an inferred date |
| naming decision dated N | `N`, `ExistenceEstablished`, **only if the registrar submits it** | a founding date; an automatic default |
| conflicting sources | the registrar's determination with `Known(refs)`, or nothing | an adjudication |
| an evidence reference | an opaque non-empty string | proof: the platform does not read it |

**The system does not judge.** It checks only:
- the date is valid;
- the basis is stated;
- there is at least one supporting reference;
- a conflict declaration is present, with at least one reference when it is "known".

No evidence subsystem is created.

**OBSERVATION (C-10):** D-148 says that the platform "checks that the documents exist". P1 checks presence only. Checking existence needs a document store, so it is deferred and noted; D-371 itself only requires presence.

## 7. Application and authorisation boundary
- **Order in each handler:**
  1. ask `CalendarAuthority::mayRecord(O, ActorId, act)`;
  2. only if allowed, load, apply and save.

  Tests assert that a denial leaves the repository untouched and that the question was asked (the `StubRecordingAuthority` pattern).
- **No bypass:** the handler is the only write path, and the aggregates have no public setters.
- **`ActorId` (Shared) is reused as the opaque actor.** It is not an Identity, Platform or Governance type.
- **Not usable in production:** no `app/` implementation of the port, no provider, no route. The guide documents the absence.
- **`ZoneRules` (application port)** validates zone ids and converts. The domain holds a `ZoneId` value that is syntactically non-empty (C-3).
- **The clock (C-1):** an Organisation application port, `OrganisationClock::now(): Instant`, gives both `effectiveFrom` of the first setting and `recordedAt`. The caller never supplies them.

## 8. Test-double assessment
| What a fixed-offset `ZoneRules` double can verify | What it cannot verify |
|---|---|
| setting selection and the boundaries at `T1` and `T2` | daylight saving |
| a local date that differs from the UTC date (an offset rolling past midnight) | real IANA ids |
| query orchestration and refusals | date-line jumps |
| repository interaction | correctness of real zone rules (P2) |

**To avoid misleading tests (C-6):** use **fictional zone ids** (for example `Test/Plus02`, `Test/Minus05`), never real zone names, so that no P1 test appears to prove real zone behaviour.

## 9. Minimal test matrix (P1)
| # | Test | Protects against |
|---|---|---|
| 1 | establish a time zone (allowed) → stored; `effectiveFrom` = clock now | caller back-dating (D-374) |
| 2 | establish a second time → refused | a silent re-establishment rewriting history |
| 3 | change through the domain method: `effectiveFrom` before `recordedAt` → refused; empty reason → refused; valid → appended | PQ-4, D-369 |
| 4 | the §5 timeline (seven queries) | wrong selection, history rewrite, D-374 |
| 5 | an offset rollover: a local date ≠ the UTC date | UTC substitution |
| 6 | an unknown zone id → refused, nothing written | invalid zones |
| 7 | record existence, `FoundingEstablished` and `ExistenceEstablished` → answered with that basis | collapsing the bases |
| 8 | no supporting reference / missing basis / missing conflict declaration / `Known` without references / invalid date (e.g. 2023-02-29) → each refused, nothing written | D-371, D-372 |
| 9 | `NoneKnown` and `Known(refs)` both recorded as declared | concealing a conflict |
| 10 | second recording → refused | U-3 |
| 11 | authority denied → refused, nothing written, the question was asked; granted → written (for both commands) | an authorisation bypass |
| 12 | two organisations: settings and existence of A are never answered for B | isolation |
| 13 | query refusals: `NotEstablished` (no zone; no existence), `BeforeCalendar` | substitutes |
| 14 | architecture: no `app/` class implements `CalendarAuthority` | U-1 (a production-authority illusion) |

**"No period input" and "no derived date" are structural:** no constructor accepts a year, a period or a joining date, and code review checks this. A test cannot meaningfully prove that something is absent beyond this.

## 10. Architecture verification assessment
| Guard | Status | P1 action |
|---|---|---|
| Organisation Domain purity | **already enforced by A-1** for all contexts (VERIFIED (CODE)). Blind spot: libraries like Carbon are not flagged, so P1 uses only PHP's standard library | **reuse; add nothing** |
| Organisation Application boundary | **A-2** (VERIFIED (CODE)) | reuse |
| Organisation imports no other context | **A-3** (VERIFIED (CODE)); `Shared` is allowed (`TenantId`, `ActorId`) | **reuse; add nothing** |
| no production `CalendarAuthority` | not covered | **add one small test** (#14) |
| the full Architecture suite | 4 known failures (PBDIGIT-358) | gate B: no new failures |

## 11. Governance boundary assessment
- **P1 touches no Governance file and needs no Governance type.**
- **P3 compatibility (INFERRED; to be handled in P3, not P1):**
  - `CalendarDate → Day` (days since 0001-01-01) in Governance Infrastructure;
  - Organisation's `Instant` ↔ `GovernanceClock`'s `DateTimeImmutable`, converted in the Governance adapter;
  - Organisation's P2 store must use the **routed organisation connection** that the interim adapter's lock uses (D-339). This is a P2/P3 design point.
- **D-276:** `InterimRootUnitsAsAt` is untouched until P3 and then only extended; it is retired with S4.

## 12. Acceptance traceability (P1)
| Requirement | Source | Test or evidence | Slice | Gap |
|---|---|---|---|---|
| time zone owned by Organisation, never substituted | D-239, D-369 | #5, #13 | P1 | — |
| history kept, forward only, reason | D-369, PQ-4 | #2, #3, #4 | P1 | PQ-4 unrecorded |
| no answer before establishment | D-374 | #1, #4 | P1 | — |
| established existence, two bases | D-371 | #7 | P1 | — |
| required conflict declaration | D-372 | #8, #9 | P1 | — |
| no date from a period or joining | D-371, D-373 | structural plus review | P1 | — |
| record once | U-3 | #10 | P1 | U-3 unrecorded |
| authority asked; no production answer | U-1 | #11, #14 | P1 | U-1 unrecorded |
| no change command | U-2 | review (no handler exists) | P1 | U-2 unrecorded |
| isolation | Rule 9 (testing) | #12 | P1 | — |
| purity and no cross-context import | Hexagonal rules | existing A-1 … A-3 | P1 | — |
| real zones, persistence | D-369 | — | P2 | — |
| Day, today, boundary refusal | D-336, D-356, PQ-2 | — | P3 | PQ-2 unrecorded |

**The gates** (plan v3 §10, A … F) are observable (the files and runs named), reproducible (one command each), discriminating (§9), proportionate and reviewable. **No gate implies the next.**

## 13. Approval prerequisites
| Approval | Needed for P1? | Note |
|---|---|---|
| U-1 | **yes** | the port and its absence |
| U-2 | **yes** | no change command |
| U-3 | **yes** | record once |
| PQ-4 | **yes** | the domain change rule (#3) |
| gate model | **yes** | the go relies on it |
| PQ-1 | recommended | gives the authority question its meaning; no P1 code depends on who answers |
| PQ-2 | no: before P3 | — |
| PQ-6 | no: before MEM-06 | — |

**Consistency:**
- the recording must keep each approval's exact scope;
- PQ-5 must **not** be recorded, because D-371 … D-373 replaced it;
- PQ-3 must not be recorded, because D-374 withdrew it.

**No new blocking decision.**

## 14. Feasibility and file boundaries
- **Files:**
  - `app/Contexts/Organisation/Domain/Calendar/…` (the two aggregates and their value objects);
  - `app/Contexts/Organisation/Application/Calendar/…` (the commands, handlers, ports, query);
  - `tests/Unit/Contexts/Organisation/…` (including `Doubles/`);
  - `tests/Architecture/<one new test>`;
  - `developer_guide/organisation/…`;
  - `docs/publicdigit/organisation/evidence/…`.

  **No `Shared` addition. No change to `RootUnitIdentity`.**
- **Collisions:** no other session works on Organisation. But **the main tree holds other sessions' uncommitted architecture-test changes**, which would make gate B's suite run ambiguous.
- **PROPOSED (C-9), for the go:** a dedicated worktree and branch from `9cfd8d857`, as for I-4.
- **Conventions to reuse:**
  - `final readonly` value objects with private constructors and named factories (as `Day`);
  - doubles under `Doubles/` that record what was asked;
  - unit tests run with `--no-configuration --bootstrap vendor/autoload.php`.

## 15. Defects, ambiguities and risks
| # | Item | Kind |
|---|---|---|
| F-1 | no clock port: the establishment instant would come from the caller (back-dating, which defeats D-374) | **defect** |
| F-2 | `Instant` is Membership's; using it breaks A-3, and `Shared` is closed | **defect** |
| F-3 | the single aggregate couples independent facts | design defect |
| F-4 | v3 I-1 says the aggregate checks zones "through a port", but the ports are in Application | ambiguity |
| F-5 | answers for future instants are provisional | ambiguity (low) |
| F-6 | two proposed guards are redundant with A-1 and A-3 | over-specification |
| F-7 | real zone names in P1 tests would mislead | test risk |
| F-8 | record-once could be read as permanent | classification |
| F-9 | the main tree's uncommitted architecture tests from other sessions | operational risk |
| F-10 | D-148's "documents exist" check is not implemented | deferred, noted |

## 16. Proposed minimal plan corrections (not applied)
| # | Correction |
|---|---|
| C-1 | add the Organisation application port `OrganisationClock::now(): Instant`; the first `effectiveFrom` and every `recordedAt` come from it |
| C-2 | replace `OrganisationCalendar` with two aggregates, `OrganisationTimeZone` and `EstablishedExistence`, each with its own repository port; the one query reads both |
| C-3 | `ZoneId` (domain) holds a non-empty string; validity is checked by the application through `ZoneRules` before the domain call |
| C-4 | Organisation's own `Instant` (integer microseconds) and `CalendarDate` (validated with `checkdate`); reuse `Shared`'s `ActorId` for actors; add nothing to `Shared` |
| C-5 | architecture: rely on the existing ratchet (A-1 … A-3); add only "no `app/` implementation of `CalendarAuthority`" |
| C-6 | fictional zone ids in P1 doubles |
| C-7 | record-once is labelled an EP-01 restriction (U-3), pending the correction procedure |
| C-8 | document that answers for future instants are provisional; no clock in the query |
| C-9 | the P1 go names a dedicated worktree and branch from `9cfd8d857` |
| C-10 | note that the D-148 document-existence check is deferred |

## 17. Final recommendation
**READY WITH MINOR PLAN CORRECTIONS.**
1. Record the unrecorded approvals: PQ-4, U-1, U-2, U-3, the gates, and PQ-1 (recommended). Not PQ-3 or PQ-5.
2. Session A applies C-1 … C-10 to plan v3 as a recorded revision.
3. The Principal accepts the corrected plan.
4. A P1 go: dedicated worktree, the §14 file boundaries, the §9 tests, gate B evidence, the developer guide, one authorised commit.

**This report makes no decision and authorises no implementation, commit, push, merge, migration or production use.**
