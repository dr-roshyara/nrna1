# Governance S3-1d: AuthorityCheck, office coverage (T-1) and the participation rule (K-7) — EP-01 plan

| | |
|---|---|
| **Status** | **APPROVED by the Principal 2026-11-23** ("approve the plan"); open questions answered (D-355 … D-357). **Go given for S3-1d-1 only** (2026-11-23); S3-1d-2 … 4 each need their own go. |
| **Story** | PBDIGIT-389 (Governance S3-1), slice S3-1d; register GOV-04 |
| **Order** | D-351 step 1 (S3-1d ∥ Identity I-4), amending D-266 |
| **Preconditions met** | S3-1a (D-295), S3-1b (D-328), S3-1c (D-340), PBDIGIT-399 accepted; K-7 placed in S3-1d (D-347); D-58 kept (D-352) |
| **Parent plan** | `docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md` §5 (S3-1d line) |

## 1. Objective (business)
Give the other contexts **Governance's answer to "who may act"**, from the party's own recorded offices and decisions, never from software roles:
- **Newsletter:** "may this person send this series' issue now?" A designated editor yes, anyone else no (D-58, D-60, D-352).
- **Forum:** "may this person moderate this forum?" and "is this forum covered by a moderator?" Uncovered means read-only (D-150).
- **Forum and Newsletter:** "which participation rule applies?" The platform default is that members in good standing post and receive newsletters (D-161, D-168, K-7, D-347).
- **Later (S3-1e):** Membership's admission and other acts (D-149, D-238), **once Q-S3D-1 is decided**.

**The rule this protects:** no authority by default (D-167, D-291). An answer from incomplete knowledge is never a "no" (G-Q1 (d)).

## 2. Background (verified 2026-11-23)
- **The accepted contracts:**
  - **AuthorityCheck** (Governance thin slice §6.2, D-157): `AuthorityCheck(organisation, actor PersonRef, act kind, scope, at d, as known at τ)` → `Authorised(tenureRef, competence kind, citation, decisionRef) | NotAuthorised(reason) | Unknown(reason)`.
  - **OfficeCoverageAsAt (T-1)** (release-1 blueprint rev 4 §4, D-216): Covered / NotCovered / Refused; no holder identities.
  - **K-7** (D-210 §4): the written rule, else "platform default (D-161)"; no answer means refused.
  - **One knowledge boundary** for all three (G-Q1 / A-01): close, then read. Beyond the boundary, AuthorityCheck answers `Unknown(BOUNDARY_NOT_CLOSED)`, T-1 answers `Refused`, K-7 is refused.
  - **Proofs to deliver:** T1-3 … T1-7, GQ-1 … GQ-3 (blueprint §8).
- **What exists in code:**
  - `PositionKind::newsletterEditor(seriesRef, unitScope)` and `forumModerator(forumRef)` (`Domain/Organisational/PositionKind.php:27,32`).
  - Tenures with a Basis; the organ-end rule (D-145, D-337).
  - Resolution parts `designate-editor` and `designate-moderator` (`PartType.php`).
  - Competence evaluation per part: only *worked out* or *asserted* authorises (D-300).
  - `GovernanceDecisionLogCloser::closeOrRead()` returns the committed boundary in epoch microseconds (S3-1c; "consumers close, then read; they are not built here").
  - The decision transaction (D-337, D-350).
- **Consumers' ports:** Membership `AuthorityCheckPort::check(TenantId, AuthorityRequest): AuthorityDecision` (D-238). Its acts are Membership act kinds, `at` is a `TimePoint`, and it has no production binding yet (`InterimRoleAuthority` is unbound, blueprint G-3).
- **Storage fact:** committees, offices and terms are stored as **current state** (an end is written into the row). Only `gov_recordings` (and the DecisionLog) carry a recording time. There is **no per-fact "known since"** (see Q-S3D-2).
- **Not in the model:** annulling or voiding a Governance basis. That comes from Contestation and Adjudication, which are not built (see Q-S3D-4).

## 3. Scope
**In (each its own slice, strict TDD, its own guide, evidence and commit):**
1. **S3-1d-1: knowledge boundary for queries.** A query port `GovernanceKnowledge` (Application) that **closes, then reads** through `GovernanceDecisionLogCloser`, and returns the boundary with the read. All three queries use it (GQ-3).
2. **S3-1d-2: AuthorityCheck for functional offices.** *[Superseded in part by D-360 and D-361: newsletter editor only, act `send-newsletter(series, unit)`; moderation deferred to the Forum phase; a designate-editor part must name the person, series and unit and be in effect on the day. Original text kept below.]* Act kinds `send-newsletter(series)` and `moderate(forum)`. Authorised when the actor holds, on day d, a valid term in that office:
   - in term on d;
   - basis worked out or asserted (D-300);
   - organ not ended (D-145);
   - the scope matches: the series and unit, or the forum.
3. **S3-1d-3: OfficeCoverageAsAt (T-1) for moderators.** Direct coverage only (see Q-S3D-5). Valid terms without holder identities. Overlap is covered while any one term runs (D-171).
4. **S3-1d-4: ParticipationRuleAsAt (K-7).** Answers "platform default (D-161)" (members in force and not suspended) while no written rule can be recorded (S3-2), on the same boundary.
5. **Architecture:** a Published Language for the three answers; Domain free of Laravel; deptrac and guard tests; no consumer changed.

**Not in scope:**
- **Blocked by Q-S3D-1:** AuthorityCheck for Membership acts (`admit-member`, `decide-application`, …).
- **S3-1e:** wiring Membership's port.
- **The Newsletter and Forum contexts.**
- **Recording written participation rules** (S3-2).
- **Not built yet:** containing-forum coverage (Q-S3D-5), the organisation calendar PL-13 (Q-S3D-3), and annulment or voiding (Q-S3D-4).
- **Infrastructure:** any migration (unless Q-S3D-2 = B), any HTTP, any production use.

## 4. Design decisions ([AD] accepted · [P] proposed here)
| # | Decision | Basis |
|---|---|---|
| S1 | The three queries are **application services in Governance**, answering in Governance's Published Language (`PublishedLanguage/AuthorityAnswer`, `CoverageAnswer`, `ParticipationRuleAnswer`). Consumers adapt them in their own Infrastructure (as Membership's `AuthorityCheckPort`) | [AD] D-157 §6.2, D-216; [P] names |
| S2 | **Pure domain evaluation:** a domain service (e.g. `FunctionalOfficeAuthority`) decides from the rebuilt `Position`/`Organ`/`Resolution` aggregates and `Day d`. No clock, no database, no Laravel | [AD] layer rules; [P] name |
| S3 | **Close, then read; one boundary per query call, returned in the answer.** Beyond it, Unknown / Refused / refused (G-Q1 (c)). Never NotAuthorised, NotCovered or "no rule" from incomplete knowledge | [AD] G-Q1, A-01 |
| S4 | Queries do **not** take the decision lock (they read). A close that finds the head busy (NOWAIT) uses the stored boundary (A-01, T1-5 (i)) | [AD] A-01; S3-1c closer |
| S5 | **Never a holder identity in T-1**; AuthorityCheck reveals only the actor's own term reference | [AD] A-02, PI-4 |
| S6 | *(D-360: `send-newsletter(series, unit)`)* `send-newsletter(series)` is decided by the **actor's** AuthorityCheck. T-1 is not used for editors | [AD] blueprint §4 "editor: not needed" |
| S7 | Answers carry the competence kind and evidence (citation, decision ref) so the consumer stores them as its act's basis | [AD] thin slice §6.2, D-202 |
| S8 | K-7 answers the **platform default** with its label while no written rule can exist; organisation-specific rules arrive with S3-2 | [AD] D-168, D-347 |

## 5. Task checklist (strict TDD; RED shown before code; each slice its own commit after approval)
- [x] **S3-1d-1: done 2026-11-23** (RED → GREEN; guide `17`; evidence `docs/publicdigit/governance/evidence/2026-11-23-s3-1d-1/`):
  - RED unit: `GovernanceKnowledge` contract with a double.
  - RED PostgreSQL: close-then-read returns the committed boundary; a busy head (NOWAIT) uses the stored boundary (T1-5 (i)); a clock regression does not advance (T1-5 (ii)).
  - GREEN: Infrastructure adapter over `GovernanceDecisionLogCloser`.
  - Guide `developer_guide/governance/17_…`.
- [x] **S3-1d-2: done 2026-11-23** (D-358 basis stored + AuthorityCheck; guide `18`; evidence `docs/publicdigit/governance/evidence/2026-11-23-s3-1d-2/`):
  - RED unit (pure domain): editor in term → Authorised (asserted); no term → NotAuthorised; term ended yesterday → NotAuthorised (thin slice scenario 5, G-I4); organ ended → NotAuthorised (D-145); basis gap or contradiction → NotAuthorised (D-300); wrong series or scope → NotAuthorised; moderator likewise.
  - RED: τ beyond the boundary → `Unknown(BOUNDARY_NOT_CLOSED)` (GQ-1).
  - GREEN: domain service, application service, Published Language. *[As built: the rules live in the Application service using Domain rules; no Domain service (review F4). Moderator cases removed by D-360.]*
  - PostgreSQL: the real store.
  - Guide `18_…`.
- [ ] **S3-1d-3:**
  - RED: T1-3 (overlap); T1-5 (iii) (concurrent recording → never a false NotCovered; forked race, as the F-01 tests); T1-7 (no holder identity; containing-forum coverage not applied while no rule can say so); boundary → Refused.
  - GREEN; guide `19_…`.
- [ ] **S3-1d-4:**
  - RED: K-7 answers "platform default (D-161)" within the boundary; refused beyond it (GQ-2); **GQ-3**: T-1, AuthorityCheck and K-7 at one τ read one boundary.
  - GREEN; guide `20_…`.
- [ ] **Architecture:**
  - guard: the Domain has no framework imports; the Published Language contains no Governance internals;
  - deptrac;
  - Governance unit, Governance PostgreSQL, Architecture (state the 4 known failures);
  - mutation on the new Domain and Application code;
  - an independent review.
- [ ] **Records:** PBDIGIT-389, register GOV-04 (via Session C's row owner), status; evidence folder.

## 6. Acceptance criteria
- AuthorityCheck (functional offices), T-1 and K-7 answer as specified, with RED → GREEN evidence for every property listed in §5.
- T1-3, T1-5, T1-7, GQ-1, GQ-2 and GQ-3 are proven on PostgreSQL.
- T1-4 and T1-6 handled per Q-S3D-4.
- No consumer changed; no migration (unless Q-S3D-2 = B); deptrac 0; no new Architecture failure.
- **Administrator instructions:** none expected (no migration, no setting). If Q-S3D-2 = B, a migration is added and administrator steps follow.

## 7. Risks
- **Historical τ (Q-S3D-2):** if consumers ask about an earlier τ, current-state storage cannot answer truthfully. The plan refuses rather than guess.
- **Contention:** every query closes the boundary on the head row. NOWAIT keeps queries from blocking recordings, but heavy query load may delay boundary advances. Measure in the PostgreSQL tests.
- **Calendar (Q-S3D-3):** "today" as a `Day` needs PL-13, now needed before S4 under D-351.

## 8. Open questions for the Principal (asked one at a time; none answered here)
- **Q-S3D-1 (admission and other Membership acts):** how does an individual office holder get competence for an act kind ("the district secretary may admit")? D-300 forbids action-type matching unless option B is decided.
  - **A:** each such act is decided by an organ's resolution part (collective), and AuthorityCheck answers from that part's competence. This works now under D-300.
  - **B:** recorded grants per office and act kind. This decides D-300 option B and needs the rule catalogue (PBDIGIT-395, D-338).
  - *Leaning (not decided): A for release 1, B with the catalogue.* Blocks S3-1e, not S3-1d-1 … 4.
- **Q-S3D-2 (as known at τ):**
  - **A:** answer only for τ = the query moment (close, then read the current state); refuse an earlier τ with a reason.
  - **B:** add per-fact recording times (a migration) so earlier τ can be answered.
  - *Leaning: A for release 1; consumers store the answers they act on (thin slice §6.4).*
- **Q-S3D-3 (organisation calendar):** under D-351, S3-1e and Newsletter R1 come before S4, but the Governance `Day` ↔ calendar mapping (PL-13) was deferred to S4 (D-336). Bring PL-13 forward as a small Organisation capability, or define an interim? *Affects consumers, not S3-1d itself.*
- **Q-S3D-4 (annulled or voided bases, T1-4 and T1-6):** no annulment exists until Contestation and Adjudication. Prove them later with that capability, or add a contract test now that fails closed on an unknown basis state?
- **Q-S3D-5 (containing-forum coverage, ARB-1 (3)):** release 1 cannot record the rule that would allow it. Proceed with direct coverage only, without waiting for the ARB?
- **Q-S3D-6 (branch):** implement on `election-flow-updated`, as S3-1a … c?

## 8a. Principal answers (2026-11-23)
| Question | Answer | Effect on this plan |
|---|---|---|
| Q-S3D-1 | **A** (D-355): admissions are decided by an organ's resolution part; AuthorityCheck answers from its competence. Delegation to an officer is later (GOV-07) | S3-1e adds an "admit member" part kind; not in S3-1d-1 … 4 |
| Q-S3D-2 | **A** (D-357): τ = the query moment only; an earlier τ is refused with a reason | S3-1d-1 … 4: answers carry the boundary read now; RED tests for the refusal of an earlier τ; **no migration** |
| Q-S3D-3 | **Bring forward the minimum calendar** (D-356) | a separate small Organisation plan (PL-13) before S3-1e and Newsletter R1; S3-1d answers for a given `Day` |
| Q-S3D-4 | **Fail-closed test** (D-357) | S3-1d-2 and S3-1d-3 add: a basis whose validity cannot be established never gives `Authorised` / `Covered`. T1-4, T1-6 later |
| Q-S3D-5 | **Direct coverage only** (D-357) | S3-1d-3: no containing-forum path; T1-7 asserts it |
| Q-S3D-6 | `election-flow-updated` (D-357) | verified at each step |

## 9. Progress
- 2026-11-23: plan written (Session A). Nothing implemented.
- 2026-11-23: open questions answered (D-355 … D-357). Plan approved; go for S3-1d-1.
- 2026-11-23: **S3-1d-1 implemented and tested** (unit 8, PostgreSQL 7; Governance unit 235, Governance PostgreSQL 54, Architecture 4 known, deptrac 0); **accepted (D-359)**.
- 2026-11-23: **S3-1d-2 implemented and tested** (basis stored per D-358, migration `400400`; AuthorityCheck; commit `90bc00b43`). Independent review: **NOT_READY** (F1 unit scope, F2 part linkage).
- 2026-11-23: **D-360 correction** (separate change; `90bc00b43` unchanged): S3-1d-2 is **newsletter editor only** (forum moderator deferred to the Forum phase); the act names the unit (F1); a resolution part must be designate-editor and in effect on the day (F2). RED 4 of 16 → GREEN; Governance unit 254, PostgreSQL 64, Governance guards 13, Architecture 4 known. The rules live in the Application service, not a Domain service (review F4: this plan's §4 S2 / §5 wording was not followed). deptrac does not analyse Governance (review F5). **Open:** whether a part names this person, series and unit (Principal question, D-360). Not accepted. S3-1d-3 (forum coverage) is **not authorised**; whether it follows the Forum deferral is for the Principal (D-360 defers only moderator authority out of S3-1d-2; correction review note 9).
- 2026-11-23: **D-361** (a designate-editor part names its person, series and unit; checked at recording; compared by AuthorityCheck; parts without them → Unknown). Implemented test-first in the same correction.
- 2026-11-23: correction committed `71e31b1e6`; supplementary D-361 review READY WITH NON-BLOCKING NOTES (`a9b7d3555`; follow-up PBDIGIT-411). **D-362: S3-1d-2 ACCEPTED for development and test.** Not production. S3-1d-3, S3-1d-4 not authorised. *(S3-1d-4: authorised and accepted on 2026-11-26, see the next entry.)*
- 2026-11-26: **S3-1d-4 go** (Principal; recorded in D-368 (1)). Implemented and tested, commit `3659a0785`; guide `20`; evidence `docs/publicdigit/governance/evidence/2026-11-26-s3-1d-4/`. Independent review: PRINCIPAL DECISION REQUIRED. **D-366:** GQ-3 = one per-organisation boundary mechanism (reconciled with D-357); identical values not required; **GQ-3's T-1 part open.** **D-367:** the Newsletter R1 temporal contract; S3-2 constrained. **D-368: S3-1d-4 ACCEPTED for development and test**: F5 and F6 before the first consumer; F2, F3, F7 in a later follow-up. **§6 "GQ-3 proven on PostgreSQL" is read under D-366.** S3-1d-3 not authorised.

## 10. Next actions
1. ~~Answer Q-S3D-1 … 6~~ done (D-355 … D-357).
2. ~~Final approval~~ given 2026-11-23. ~~S3-1d-1~~ done (`9945aed07`; independent review `S3_1D_1_READY_WITH_NON_BLOCKING_NOTES`).
3. **Before S3-1d-2:** the Principal's decision on how a term's basis is stored and explained (readiness finding, 2026-11-23), then the go for S3-1d-2.
4. In parallel and separately: an EP-01 plan for the minimum organisation calendar (D-356).

**Traceability:** D-58, D-60, D-145, D-150, D-157 (thin slice §3, §6), D-161, D-167, D-168, D-171, D-202, D-210 §4, D-216 (blueprint rev 4 §4, §8), D-238, D-291, D-300, D-336, D-337, D-338, D-347, D-350, D-351, D-352; ARB-1; PBDIGIT-389, PBDIGIT-395.
