# PL-13 EP-01: Principal reconciliation and plan-amendment proposal

| | |
|---|---|
| **Status** | **PROPOSAL. Decides nothing, records no decision, assigns no number, authorises no implementation, changes no plan** (§10) |
| **Author** | Session A (the author of plan v2 and of both briefs: **not an independent review**) |
| **Inputs** | the final brief `2026-11-26-pl-13-ep-01-final-principal-decision-brief.md`; plan v2 `2026-11-26-pl-13-ep-01-implementation-plan-candidate.md`; the first brief `2026-11-26-pl-13-ep-01-principal-decision-brief.md`; the Principal's review of the final brief (2026-11-26) |
| **Branch** | `election-flow-updated` (verified) |

**Labels:** ACCEPTED DECISION · EXISTING CONTRACT · IMPLEMENTED BEHAVIOUR · OBSERVATION · CANDIDATE DESIGN · RECOMMENDATION · PRINCIPAL DECISION REQUIRED

## Disagreements and self-corrections, stated first
1. **I withdraw the mechanical conflict rule** of the final brief §7, row 3 ("use the later supported date"). The Principal's challenge B is right: resolving conflicting evidence is the registrar's evidentiary judgment (D-148), not a software algorithm (§4).
2. **The approved PQ-5 goes beyond the recorded text of D-370. Rewording alone is not enough.**
   - D-370 says the boundary is "the organisation's own founding date, supported by its founding evidence".
   - A boundary taken from **evidence of existence** (no founding established) is a **refinement of D-370**, and the recording must say so explicitly.
   - PRINCIPAL DECISION REQUIRED (§7, Q-1).
3. **The name `foundedOn` misstates the concept** whenever the recorded date is only evidence of existence. I propose renaming the published concept (§4.4), so that the founding / existence / boundary distinction survives naming, tests and documentation (the Principal's challenge C).
4. **v2 §9 contains an error.** It claims that recording the founding date later "only turns earlier refusals into dates". That is false when the recorded boundary date lies **after** the day the time zone was established: some earlier date answers would become refusals. The fix is in §5, A-6.
5. **The standing instruction is to commit at the end of each step; this prompt forbids commits.** I follow the prompt. Nothing is staged or committed.

## 1. Executive recommendation
- **The Principal's direction is consistent with the accepted decisions and the existing contracts:**
  - U-1 A: an Organisation-owned authority port, unbound;
  - U-2 A: no change command until the office exists;
  - U-3 A: correction deferred, as a production gate;
  - the P1 / P2 / P3 boundaries;
  - D-276 preserved.
- **Before plan acceptance, three things need the Principal:**
  - the PQ-5 semantics, as a refinement of D-370 (§4, Q-1 … Q-3);
  - the authority port's scope (Q-4);
  - the branch and worktree for P1 (Q-6).
- **After those decisions and their recording, the v2 amendment is small** (§5: 14 targeted edits; no section rewritten wholesale).

## 2. Verified findings
| # | Finding | Evidence | Label |
|---|---|---|---|
| V-1 | `RecordingAuthorityPort` is "the registrar's authority to record. AuthorityCheck answers it (S3-1d); S3-1b only asks. With no adapter there is no recording: the commands fail closed" | `Governance/Application/Organisational/Ports/RecordingAuthorityPort.php` | EXISTING CONTRACT |
| V-2 | **It is not bound:** "`RecordingAuthorityPort` and `FiledDocuments` are not bound here" | `GovernanceOrganisationalServiceProvider.php:22`; `grep "RecordingAuthorityPort::class" app` finds no binding | IMPLEMENTED BEHAVIOUR |
| V-3 | `EstablishOrganHandler` (`:27`) and `AttachUnitHandler` (`:26`) require it in their constructors (via `RecordingPipeline`) | the handlers | IMPLEMENTED BEHAVIOUR |
| V-4 | **Consequence:** outside tests, these handlers cannot be resolved, so the commands do not run | V-2 + V-3. **Not run as a test in this round** (no test runs allowed). The failure would be a container resolution error, not a domain refusal | OBSERVATION (strong; inferred from code, not executed) |
| V-5 | `FoundingRegistrar`: recorded from `statutesRef` and `namingDecisionRef`; "Recording it creates no authority" | `Governance/Domain/Organisational/FoundingRegistrar.php` | EXISTING CONTRACT |
| V-6 | **Organisation imports only** `Shared\Domain\ValueObjects\TenantId` and `Ramsey\Uuid` (one file, `RootUnitIdentity.php`); no other context | `grep "^use" app/Contexts/Organisation -r` | IMPLEMENTED BEHAVIOUR |
| V-7 | **No architecture test guards the Organisation context's imports.** Cross-context use of published types is baselined in `tests/Architecture/baselines/published-language.json` (it lists `Organisation\Application\Published\RootUnitIdentity`) and checked by `ArchitectureRatchetTest` | the baseline file; `grep` of `tests/Architecture` | IMPLEMENTED BEHAVIOUR |
| V-8 | `InterimRootUnitsAsAt`: root only; `RoutedOrganisation::current()` only (D-339); "days before the organisation's registration are NOT refused yet"; its docblock still says "deferred to Organisation S4 … Do not add a date mapping here" (pre-D-356 text) | the adapter | IMPLEMENTED BEHAVIOUR |
| V-9 | D-276 retirement rule: "S4 replaces the interim adapter in the same commit that creates Organisation's unit store". D-280: one contract test for both adapters | register §11.152 | ACCEPTED DECISION |
| V-10 | D-336 (3): extend `UnitsAsAtContractTestCase` with the refusal; D-356: delivered with PL-13, "no informal or temporary date conversion" | register | ACCEPTED DECISION |
| V-11 | D-339: no registry read inside the decision lock | register | ACCEPTED DECISION |
| V-12 | D-369: set by the owner or administrator; effective-dated; history kept; who the owner is, undecided. D-370: boundary = "own founding date, supported by its founding evidence"; joining is separate | register §11.201 | ACCEPTED DECISION |
| V-13 | plan v2: §7 `foundedOn` / `FoundingKind{Exact, ExistedNoLaterThan}`; §8 three commands including `ChangeTimeZone`; §9 back-extension; §12 "conflicting evidence → the latest candidate"; §15 operator establishment on development databases; §17 P1 item 3 with real-tz tests | plan v2 | CANDIDATE DESIGN |

## 3. Decision-by-decision reconciliation

### 3.1 U-1: authority (Option A)
**Consistent with accepted ownership and dependency principles: yes.**
- **The port is consumer-owned**, declared where it is consumed. That is the established pattern:
  - Governance's `RecordingAuthorityPort` and `UnitsAsAt`;
  - Membership's `OrganisationCalendar`.
- **An unbound port means fail-closed.** That is the existing contract wording of V-1.
- **No cross-context import:** V-6 stays true in P1. The actor reference is an **opaque string**: no Identity type (`ActingRef`), no Platform account, no Governance `PersonRef`.

**Implementation details that need the Principal:**

| # | Detail | Why the Principal decides |
|---|---|---|
| Q-4a | the **act vocabulary** the port is asked about (for example `establish-time-zone`, `record-existence-boundary`) | the names become the future authority contract that the production mechanism must answer |
| Q-4b | what an **absent binding** looks like at runtime in P2 and P3: **(i)** the commands are simply not wired (a resolution error, as Governance today), or **(ii)** an explicit refuse-all adapter with a stable reason | (ii) is a production binding of an authority answer, even a negative one |

  **RECOMMENDATION:** (i). It matches Governance and binds nothing.

**Test boundary (the Principal's challenge D):**
- the port's docblock states that it represents the question "may this actor record this act for this organisation?", and that **no answer exists in EP-01**;
- **the architecture test: no class under `app/` implements the port.** This is directly checkable and stronger than "no provider binds a fake";
- doubles live only under `tests/` and are named as doubles (for example `GrantingCalendarAuthorityDouble`);
- no test or guide says the registrar "was verified".

### 3.2 U-2: time-zone changes (Option A)
- **No invented authority is needed:**
  - EP-01 has `EstablishTimeZone` only;
  - the forward-only rule lives in the aggregate (a domain method with tests);
  - **no application command for changes** (an always-refusing command is dead code).
- **Ambiguities in effective dates** (OBSERVATION):
  - (a) **"Start of the boundary day" in a zone:** midnight may not exist on a daylight-saving day. Proposed: *the first instant whose local date in that zone is on or after the boundary date*.
  - (b) **May a future change be scheduled**, or must changes take effect immediately? There is no change command in EP-01, so this is **deferred** with the office.
  - (c) **v2's back-extension edge case:** see the fourth self-correction, and A-6.

### 3.3 U-3: correction (Option A)
**The plan must state (A-7):**
- the boundary is recorded **once** in EP-01;
- a second recording is refused;
- nothing is rewritten;
- correction and challenge are deferred.

**The deferral does not remove the legitimacy risk.** A wrongly early boundary would let Governance accept acts on days the organisation may not have existed. **It only moves the risk to a production gate:** no production recording of a boundary until a correction or challenge procedure is decided.

### 3.4 PQ-1, PQ-3, PQ-4, PQ-6
- **PQ-1:** read together with U-1 A. "Initial establishment by the registrar" is the *authority basis*. EP-01 implements no check of it.
- **PQ-3:** kept, with A-6.
- **PQ-4:** kept as a domain rule only (forward-only, reason required); no command.
- **PQ-6:** unchanged.

## 4. PQ-5 domain-semantic challenge

### 4.1 Six concepts kept apart
| # | Concept | Meaning | Who determines it | Accepted? |
|---|---|---|---|---|
| 1 | **Founding date** | the date the organisation was founded (an event) | the registrar, from evidence of the founding event | D-370 names it as the boundary: ACCEPTED DECISION |
| 2 | **Evidence of existence** | a dated source showing the organisation existed on that date (minutes, a filed decision, the naming decision) | the registrar | not in D-370: **UNRESOLVED** |
| 3 | **Existence boundary** | the date Governance uses: days before it are refused | equals 1 when 1 is established; otherwise, under the approved PQ-5, a date established under 2 | PQ-5 approved, **unrecorded, refines D-370** (Q-1) |
| 4 | **Conflicting evidence** | sources that disagree about 1 or 2 | the registrar's judgment; **never software** | **UNRESOLVED** (Q-2) |
| 5 | **Evidentiary judgment** | deciding which source is reliable, and what it establishes | the registrar (D-148: "from evidence", challengeable) | ACCEPTED DECISION (D-148) |
| 6 | **Software validation** | what the platform checks: an evidence reference is present; the kind is stated; the date is a real calendar date | the platform; **it never judges content** (D-148: "the platform only checks that the documents exist") | ACCEPTED DECISION (D-148) |

### 4.2 The propositions challenged
| Proposition | Verdict |
|---|---|
| an existence date can be read as the founding date | **False.** Existence on X implies only that the founding was **on or before** X |
| the latest supported date is universally right for conflicts | **False** (withdrawn, first self-correction). The registrar may find one source unreliable; software cannot know |
| the naming decision establishes the founding date | **False.** It is evidence of existence on its date (concept 2). The registrar **may** use it; it never becomes the boundary automatically |
| conflict can be resolved mechanically | **False.** The registrar resolves it, or records nothing (fail-closed) |

### 4.3 Do `Exact` and `ExistedNoLaterThan` represent this?
- **`ExistedNoLaterThan` is semantically right.** "Existence on X" is the statement "founded no later than X".
- **`Exact` is the wrong word.** The distinction is not about precision; it is about what was established: the **founding event** or **existence**.
- **Proposed basis values (RECOMMENDATION):**
  - **`FoundingEstablished`**: the evidence establishes the founding on this date;
  - **`ExistenceEstablished`**: the evidence establishes existence on this date; the founding was on or before it.

### 4.4 Proposed domain-language formulation (RECOMMENDATION, not a rule)
> **Existence boundary.** The organisation's existence boundary is a date recorded by the founding registrar from evidence, together with its basis:
> - **founding established**, when the evidence establishes that the organisation was founded on that date; or
> - **existence established**, when the evidence establishes only that the organisation existed on that date (it was founded on or before it).
>
> **Governance refuses acts dated before the existence boundary.** The boundary is never taken from the PublicDigit joining date, a default or a software calculation.
>
> **Where evidence conflicts or is not reliable, the registrar either records a boundary they can establish, citing the evidence and noting the conflict, or records nothing.** If nothing is recorded, Governance refuses the acts that need the boundary.
>
> **The platform checks only:** an evidence reference is present, the basis is stated, and the date is a valid calendar date.

**Naming consequences (A-3):**
- the published query becomes `existenceBoundary(O)`, returning the date and its basis;
- **only a `FoundingEstablished` basis may ever be shown to users as "founded on"**;
- the error codes become `ExistenceBoundaryNotEstablished` and `BeforeExistenceBoundary`.

### 4.5 Accepted, recommended, unresolved
- **Accepted:**
  - the founding date is the boundary (D-370);
  - joining is separate (D-370);
  - the registrar records from evidence and the record is challengeable; the platform does not judge (D-148).
- **Recommended:** §4.3, §4.4.
- **Unresolved, Principal:**
  - **Q-1:** may the boundary rest on evidence of existence (refining D-370)?
  - **Q-2:** the registrar's conflict duty: record with a conflict note, or record nothing?
  - **Q-3:** may a registrar record a date that is a logical consequence of the evidence (for example, a source stating "founded in 1998" → existence on 1998-12-31), or only dates that a source states directly? **RECOMMENDATION:** only dates a source states directly. A derived date is a calculation, and calculations are what PQ-5 rules out.

## 5. Proposed amendments to plan v2 (targeted; history kept by a v3 row in §0)
| # | v2 section | Amendment | Why |
|---|---|---|---|
| A-1 | §0, §1 | add the v3 row; cite the recorded decisions by number once recorded | traceability |
| A-2 | §6, §8 | `CalendarAuthority` described as in §3.1: consumer-owned; opaque actor; act vocabulary per Q-4a; **no implementation under `app/` in EP-01** | U-1 |
| A-3 | §6, §7, §12, §14 | "founding date" → **existence boundary** with basis `FoundingEstablished` / `ExistenceEstablished`; `foundedOn` → `existenceBoundary`; the refusal names of §4.4 | PQ-5, challenge C |
| A-4 | §12 | replace the evidence table with §4.4. **Delete** "conflicting evidence → the latest candidate"; conflict = the registrar's judgment or nothing; the naming decision is existence evidence only, never automatic | challenges A–C |
| A-5 | §8 | commands: **`EstablishTimeZone` and `RecordExistenceBoundary` only**; the forward-only change remains as a domain method; `ChangeTimeZone` removed from the application | U-2 |
| A-6 | §9 | first setting start = **the earlier of** its establishment instant and the first instant of the boundary date in that zone (§3.2 a). Then a later boundary recording can only turn refusals into dates, never the reverse | fourth self-correction |
| A-7 | §8, §18, §19 | U-3 text of §3.3, **including the production gate** | U-3 |
| A-8 | §15 | **delete** the operator instruction to record on development databases; state that no runtime recording path exists in EP-01; tests create their own data, named as test data | final brief R-1 |
| A-9 | §15 | Establish and Attach **already cannot run outside tests** (V-4); P3's refusal changes test behaviour only until an authority adapter is bound; at that point a boundary-recording path must exist first | final brief R-2 |
| A-10 | §17 P1 item 3, P2 | P1 uses a deterministic fixed-offset zone fake; **real IANA, daylight-saving and date-line tests move to P2** | final brief R-3 |
| A-11 | §17 P1 | architecture tests: (1) `Organisation` imports only `Organisation`, `Shared` and approved libraries; (2) `Organisation\Domain` has no framework import; (3) no `app/` class implements `CalendarAuthority` | V-6, V-7 |
| A-12 | §13 | unchanged in substance. Restate: the interim adapter is extended in P3 only (one new refusal through a Governance port); not replaced, not retired; D-276's S4 rule. The docblock updated in P3 | D-276, V-8 |
| A-13 | §17 | replace "acceptance criteria" item 10 with the gates of §8; add **stop conditions**: stop and report if P1 needs any file outside `app/Contexts/Organisation/{Domain,Application}`, `tests/` and the developer guide and evidence, or any decision not recorded | lifecycle |
| A-14 | §3, §17 | explicit exclusions restated: no Infrastructure, migrations, providers, Governance, Membership, Platform, Identity or UI in P1; no production | scope |

## 6. Scope and dependency analysis

### P1: Organisation Domain + Application only
- **Independence: yes, if A-5, A-10 and A-11 are applied.**
- **Contents:**
  - the aggregate;
  - value objects (zone id, existence boundary, basis, setting);
  - ports (`CalendarAuthority`, a zone-rules port, a repository port);
  - two commands;
  - the query over the repository port.
- **Test doubles in `tests/`:**
  - a fixed-offset zone fake;
  - an in-memory repository;
  - a granting and a denying authority double.
- **Nothing else:** no migration, provider, Infrastructure class, other context or UI.
- **Minimum tests:**
  - domain rules and refusals;
  - two-organisation isolation;
  - the three architecture tests of A-11.

### P2
- **Contents:**
  - a PostgreSQL store in the organisation's database;
  - Organisation's migration path, with approval control (development and test);
  - compare-and-set;
  - the real zone-rules adapter (PHP's timezone database);
  - real daylight-saving and date-line tests;
  - the published-language baseline entry for the new published types.
- **Challenged:**
  - the administrator instructions for development establishment are **removed** (A-8);
  - **wiring the query in a provider can wait for P3**, its first consumer (RECOMMENDATION: P2 tests construct the adapter directly).

### P3
**Governance:**
- the `Day` origin docblock (PQ-2);
- ports `OrganisationExistenceBoundary` and `OrganisationToday`, with their adapters in Governance Infrastructure;
- the arithmetic and its tests;
- the interim adapter's one new refusal;
- the contract test extended;
- `InMemoryUnitsAsAt` updated;
- the baseline and ratchet entries;
- the provider binding of Organisation's query.

**Dependency:** Governance → Organisation's published language. This is the existing direction (V-7 lists `RootUnitIdentity`), so **no new direction**. The read happens on the routed organisation connection inside the lock, with no registry read (D-339).

## 7. Risks and unresolved Principal questions
| # | Question or risk | Blocks |
|---|---|---|
| **Q-1** | may the existence boundary rest on evidence of existence when the founding is not established (a refinement of D-370)? | plan acceptance |
| **Q-2** | the registrar's duty under conflicting evidence: record with a conflict note, or record nothing? | plan acceptance |
| **Q-3** | directly stated dates only, or also dates derived from a stated period? (RECOMMENDATION: directly stated only) | plan acceptance |
| **Q-4** | (a) the act vocabulary; (b) absent binding as "not wired" (RECOMMENDATION) or refuse-all | plan acceptance |
| Q-5 | the `FoundingEstablished` / `ExistenceEstablished` names and `existenceBoundary` (naming only) | plan acceptance (low) |
| **Q-6** | the P1 branch and worktree: the current `election-flow-updated` or a dedicated branch or worktree as for I-4 (RECOMMENDATION: dedicated, so that the fixed commit is reviewable in isolation) | the P1 go |
| R-a | **the legitimacy risk of a wrong boundary**: deferred only, not removed (§3.3) | production |
| R-b | V-4 inferred from code, not executed | none (an observation; P3 tests will show it) |
| R-c | the production authority mechanism, the administrator office, I-6, future-dated changes | production, P4 |

## 8. Proposed lifecycle gates
| Gate | Meaning | Does NOT mean |
|---|---|---|
| **A. Implementation complete** | P1 criteria met within the A-13 file scope | verified, accepted |
| **B. Verification evidence** | the RED run recorded before the code; the GREEN run; the Architecture suite with no new failures beyond the 4 known ones (PBDIGIT-358); evidence redacted | reviewed |
| **C. Developer documentation** | developer guide and index; no administrator instructions (no runtime path) | accepted |
| **D. Fixed commit** | **only if the P1 go explicitly authorises it**, naming the branch or worktree; one commit; no push, no merge, no other change | acceptance |
| **E. Independent review** | a fresh reviewer, commissioned, reviews commit D | acceptance |
| **F. Principal acceptance** | the Principal accepts or rejects on the evidence | push, merge, deployment, production migration |

Historical practice authorises nothing. Each gate's authority comes from the P1 go or from the Principal.

## 9. Final readiness assessment
**NOT YET READY for plan acceptance.** Q-1 … Q-4 (and Q-5) need the Principal.

**After those decisions:**
1. a separate recording task;
2. the A-1 … A-14 amendment (Session A, v3);
3. Principal plan acceptance;
4. **a P1 go naming the branch or worktree and authorising one commit** (Q-6).

No further research round is needed.

## 10. Authority statement
**This document decides nothing.** It records no decision, assigns no decision number, amends no plan and authorises no implementation, commit, push, merge, migration or production use. Every recommendation is Session A's. Only the Principal decides.

**Traceability:**
- **Decisions:** D-148, D-276, D-280, D-336, D-339, D-356, D-369, D-370;
- **Code:** `RecordingAuthorityPort.php`, `GovernanceOrganisationalServiceProvider.php:22`, `EstablishOrganHandler.php:27`, `AttachUnitHandler.php:26`, `FoundingRegistrar.php`, `InterimRootUnitsAsAt.php`, `app/Contexts/Organisation/Application/Published/RootUnitIdentity.php`, `tests/Architecture/baselines/published-language.json`;
- **Documents:** plan v2 (§§6–9, 12–17); final brief; first brief.
