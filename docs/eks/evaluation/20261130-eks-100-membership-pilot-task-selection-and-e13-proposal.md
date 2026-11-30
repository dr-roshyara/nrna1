# EKS-100 Membership pilot: task selection and the E-13 timing proposal (D1–D5)

| | |
|---|---|
| **Status** | **PROPOSAL, REVISION 2 (2026-11-30). Nothing is authorised, selected or amended.** The operative EKS-100 plan and observation record are unchanged. |
| **Revision 2** | Principal review of rev 1 (2026-11-30): **investigation accepted; PBDIGIT-209 provisionally preferred; implementation NOT authorised.**<br>Bounded correction applied:<br>• E-13 refined (F-1 event timestamps; F-2 independent denominator; F-3 captured briefing evidence; F-4 contribution types) → **§D2a**;<br>• safety boundary and stop conditions → **§D3a**;<br>• approval stages → **§D5**, corrected: under EKS-100 §1, cohort entry *is* the decision-record row that authorises implementation, so the two cannot be separated.<br>Rev 1's D2/D3 text is kept below and superseded where §D2a/§D3a differ. |
| **Commission** | Principal, 2026-11-30: "EKS-100 Membership Capability Pilot: Task Selection and Measurement Amendment Proposal" |
| **Reuses** | EKS-100 (plan `docs/plans/20261128-1102-eks-impact-observation-plan.md`; record `docs/eks/evaluation/20261128-eks-impact-observation.md`) · EKS-108 (B0/MEM-12 pilot) · EKS-110 (its correction) · EKS-87 (controlled design, **not authorised**, not used) |
| **What is measured** | **A.** Does EKS surface the known unknowns: gaps, conflicts, limits, justified refusals? **B.** Does the developer receive relevant, authoritative, actionable knowledge **in time**? EKS asks no questions by design (`domain/briefing.py:3–7`: "no NLP … The task text is carried and returned, never interpreted"), so A is never scored as questioning. |

## D1. Candidate selection

**Filter:** open in `docs/publicdigit/TODO.md`; Membership; small (one session); really unfinished; implementable without new modelling; and **the existing Membership package is relevant**. EKS can deliver nothing outside Membership today (every other context: `MISSING_PACKAGE`).

| Candidate | Unfinished? (evidence) | Small and implementable? | Package relevance | Verdict |
|---|---|---|---|---|
| **PBDIGIT-209** fee payment cannot be recorded (legacy defect) | **Yes.** `app/Services/MembershipPaymentService.php:52–63` still writes `currency`, `payment_reference`; unchanged since `fdcb1e486` (2026-04-17); story: 5/5 and 9/9 tests fail, runtime-confirmed | Yes: one service, one model, one listener (`income_id`); existing failing tests define done | **High; three operative clauses bear on *how* to fix it** (below) | **Recommended** |
| PBDIGIT-267 kernel test gaps TG-1 … TG-5 | Yes (story: OPEN, not authorised) | Yes: tests only, listed mutants | **Low.** Mutation kills on kernel value objects; little operative knowledge needed | Alternative: a low-knowledge *contrast* task (EKS is expected to add little) |
| PBDIGIT-357 voided-record report | Yes | **No.** Needs recipient/channel modelling and a Published-Language contract with ARB acceptance first (story §2) | — | Excluded |
| PBDIGIT-356 death fact versus End | Yes | **No.** Ownership must be modelled first (story §1) | — | Excluded |
| PBDIGIT-385 P-O-2/3/5 | Partly | **No.** Depends on S5/S6 consumers, the calendar, counsel | — | Excluded |
| *"Application status visibility"* (earlier example) | Not a backlog item; Submit/Approve/Reject already exist (`app/Contexts/Membership/Application/Application/UseCases/`) | — | It would be a **new feature in legacy Membership**, which D-331 forbids without a new Principal decision | **Excluded: not invented** |

### Why PBDIGIT-209 tests both dimensions
The package (`docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`) carries the constraints that decide the fix:
- **D-331** (l.454–458):
  - "NEW FEATURE development is frozen in the legacy Membership, Fee and Newsletter screens";
  - "Not allowed without a new Principal decision: new business features …; expanding legacy workflows …";
  - "Not implied: … no change of production behaviour".

  **Is a defect fix allowed?** It is a genuine known unknown.
- **D-289** (l.436): "production migrations stay locked". That bears on adding the missing columns versus changing the code.
- **D-160** (l.293): "No interim adapter over the legacy store."
- **The package's own gap** (l.527): "Legacy Membership code … lies outside code_path app/Contexts/Membership". So a path briefing (`app/Services/…`) is **refused** (`UNRESOLVED_PATH`), and only `--context membership` delivers. That is itself an A-dimension observation.

**Implementation boundary (expected):** the legacy payment path only:
- `MembershipPaymentService`;
- `MembershipPayment`;
- `CreateIncomeForMembershipFee`;
- the routed `MembershipFeeController::pay`;
- their tests.

There is no greenfield change. **Not yet verified:** the table's current migration was not located by a top-level search of `database/migrations/`; this is to be checked at execution.

**Independently verifiable:** yes. The existing failing tests (`tests/Feature/Membership/MembershipFeeControllerPayTest.php`, `tests/Feature/Finance/MembershipPaymentServiceTest.php`) are the acceptance evidence, run only on the **test** database.

## D2. Proposed EKS-100 amendment: E-13 (not operative)
**E-13 Knowledge need log:** one line per critical knowledge need, **written when the need arises**, not reconstructed afterwards. Each line records:

| Field | Values |
|---|---|
| (a) The need | the engineering question in one line, and the decision it blocks |
| (b) Surfaced by EKS? | yes, as a delivered item / yes, as a gap, conflict or refusal / no |
| (c) Answer available in EKS? | yes / partly / no |
| (d) Authoritative source | `file:line@commit` (from the briefing or found by hand) |
| (e) Actionable? | yes / no (and why) |
| (f) **Timing** | T1 before the decision · T2 during it · T3 after it, before implementation completes · T4 only at independent review · T5 never |
| (g) Obtained how | via EKS / by own discovery / from the Principal |

- **Relationship to E-12:**
  - E-12 is a per-task summary (received / needed-unavailable / mechanism / queried / traceable / searched by hand / impact).
  - E-13 is the per-need log underneath it. E-12's answers should be derivable from E-13's lines.
  - E-13 adds only (f) timing and (g) the source of the answer.
- **The recording timestamp is the commit or plan line where the need is written.** Lines written after the fact are marked "reconstructed" and are not counted at T1/T2.

## D2a. E-13, revision 2 (supersedes D2 where they differ; still not operative)
**F-1: event time is a field of its own, separate from the source reference.**
- Each E-13 line carries four times, in UTC ISO-8601 from the system clock (`date -u +%FT%TZ`) at the moment of recording:
  - `t_need`: the need arose;
  - `t_delivered`: the relevant EKS output was produced (from the briefing envelope's `generated_at`; else "none");
  - `t_acted`: the developer first acted on the answer;
  - `t_decision`: the decision point it blocked was reached.
- The **decision point** is named (e.g. "choose: migration vs code fix").
- **The log is append-only.** A line is never edited; a correction is a new line referencing the old one. Lines written after the event carry `reconstructed: yes` and never count as T1 or T2.
- **Timing class is derived, not judged:**
  - T1: `t_delivered` < `t_decision`, and before `t_acted`;
  - T2: delivered at the decision;
  - T3: after `t_decision`, before implementation completes;
  - T4: only at review;
  - T5: never.

**F-2: the reviewer, not the developer, fixes the denominator.**
- The independent reviewer, working from the task, the code and the decisions after the fact, lists the **critical knowledge needs**: those that, if unmet, would produce a defect, a boundary violation or an unauthorised interpretation.
- The reviewer classes each of the developer's lines as critical or non-critical, and adds **missed needs** (critical but never logged).
- **Recall:** critical needs EKS surfaced or answered ÷ all critical needs (logged plus missed).
- **Noise:** delivered briefing items the reviewer judges irrelevant to the task. These are counted, not scored.
- **Limits:** the reviewer's list is itself a judgement made in hindsight. It is recorded with its reasons, and the Principal may amend it.

**F-3: the briefing output is evidence, captured verbatim.**
- For every briefing call, store:
  - the exact invocation (command line);
  - the full output file;
  - the `briefing_id`;
  - the repository `head_commit`;
  - `generated_at`.

  Store them under the task's evidence folder (next to the E-13 log), committed with the task.
- `briefing.jsonl` already records the id, outcome and contained item ids (`briefing_cli.py`, observation v2), **but not the output**, hence the captured file.
- A contribution attributed to EKS must cite the `briefing_id` and the item id or clause in that file.

**F-4: the contribution type is one of five.**

| Type | Meaning |
|---|---|
| **Direct knowledge** | EKS delivered a usable rule, decision or clause (cite the item/clause) |
| **Gap surfacing** | EKS exposed missing or unknown knowledge (cite the gap id) |
| **Conflict surfacing** | EKS exposed conflicting constraints (cite the conflict id, e.g. K-1) |
| **Refusal** | EKS could not resolve, with a reason (cite the refusal reason). It may be correct and valuable, but **is not** an answer |
| **No contribution** | obtained independently, from the Principal, or EKS silent |

**E-13 line format (revision 2):**

```
need | decision point | t_need | t_decision | surfaced? | type (F-4) | briefing_id + item/clause | source file:line@commit | actionable? | t_delivered | t_acted | timing (derived) | obtained how | reconstructed?
```

## D3. Pilot execution outline (if authorised)
1. **Authorisation and cohort entry.** A **decision-record row** authorises PBDIGIT-209. That enters it into the EKS-100 cohort (§1), unlike PBDIGIT-434, which was authorised in its plan.
2. **Planning.** Run `eks:briefing` at planning time with both `--path` and `--context membership`. The plan carries the `Engineering briefing:` line. Open the E-13 log *before* reading code.
3. **Implementation**, tests first, on the test database only. Every new knowledge need is logged when it arises.
4. **Independent read-only review (D5 gate), covering:**
   - correctness against the failing tests;
   - conformity with D-331 and D-289 as the Principal rules;
   - completeness of tests;
   - **each claimed EKS contribution traced to the briefing output and the E-13 line's timestamp**;
   - contributions that were really manual discovery;
   - negative contributions (noise, misleading, late).
5. **Recording.** The EKS-100 row (E-1 … E-12, E-13 if approved). The P-columns are for the Principal only.

## D3a. Safety boundary and stop conditions for PBDIGIT-209 (to be carried into the authorising decision row)
**Allowed:**
- the legacy payment path named in D1 and its tests;
- running tests on the **test database only** (`php artisan test --env=testing` / RefreshDatabase).

**Not allowed:**
- any migration;
- any change to `app/Contexts/Membership` (greenfield);
- any adapter between the ledger and the legacy store (D-160);
- any new feature or workflow in legacy screens (D-331);
- any change to production data or the development database.

**STOP and report to the Principal** (each is logged as an E-13 line at the moment it arises), when:
1. the fix requires deciding whether a defect correction is permitted under D-331 ("no change of production behaviour" versus "fix a runtime failure");
2. the fix requires adding or altering a table or column (D-289: production migrations locked);
3. the only working fix would read or write across the legacy/ledger boundary (D-160);
4. the failing tests cannot be made to pass without changing their intent;
5. scope grows beyond the files in D1.

**The agent never resolves 1–3 by inference.** A stop is expected evidence (a T2 event), not a failure of the pilot. **Recommendation:** no advance ruling, so that what EKS surfaces is observable. The Principal rules at the stop.

## D4. Risks and limitations
- **n = 1, observational, no control arm:** no causal claim (EKS-100's own rule).
- **Order and contamination:** the implementer (an AI agent with this repository's history) may already know D-331/D-289 from earlier sessions. So "EKS delivered it" and "the agent already knew it" are hard to separate. E-13 (g) records it, but cannot prove it.
- **Subjectivity** of "critical" and "actionable": the reviewer re-judges each E-13 line.
- **Selection bias:** PBDIGIT-209 was chosen *because* the package is relevant, so it shows EKS at its best case. PBDIGIT-267 would be the contrast.
- **The package is non-authoritative.** Its clauses are verified quotes (EKS-110), but not product authority.
- **A Principal ruling may be needed mid-task** (D-331: is a fix allowed? D-289: migration or code?). That is a T2 event by design and expected evidence, not a failure.

## D5. Authorisation boundary (revision 2: two stages)
**Correction to the review's sequence:** EKS-100 §1 says a task *enters the cohort when a decision-record row authorises its development and test*. Cohort entry therefore **is** the implementation authorisation; the two cannot be authorised separately.

| Stage | Who | What |
|---|---|---|
| **A: measurement** | Principal | Approve E-13 rev 2 (§D2a) into the EKS-100 plan. Then the EKS session edits plan §2 and the record's column list, as a plan amendment with its own commit. No task is selected by this. |
| **B: pilot** (after A) | Principal | Select PBDIGIT-209 |
| | decision record | **One row**: authorises PBDIGIT-209's implementation **within §D3a** (allowed scope, prohibitions, stop conditions 1–5). That is also its cohort entry. |
| | Principal | No advance ruling on D-331/D-289 (recommended); rule at a stop |
| Acceptance | Principal | after the independent read-only review (D3 step 4, with F-2's denominator) |

PBDIGIT-267 stays a possible later contrast task; it is not part of this pilot.

**Not authorised by this document:**
- implementing anything;
- changing EKS-100's operative plan or record;
- EKS-87;
- new frameworks;
- push or merge.
