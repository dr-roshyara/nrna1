# EKS-100 Membership pilot: task selection and the E-13 timing proposal (D1–D5)

| | |
|---|---|
| **Status** | **PROPOSAL. Read-only investigation. Nothing is authorised, selected or amended.** The operative EKS-100 plan and observation record are unchanged. |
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

## D4. Risks and limitations
- **n = 1, observational, no control arm:** no causal claim (EKS-100's own rule).
- **Order and contamination:** the implementer (an AI agent with this repository's history) may already know D-331/D-289 from earlier sessions. So "EKS delivered it" and "the agent already knew it" are hard to separate. E-13 (g) records it, but cannot prove it.
- **Subjectivity** of "critical" and "actionable": the reviewer re-judges each E-13 line.
- **Selection bias:** PBDIGIT-209 was chosen *because* the package is relevant, so it shows EKS at its best case. PBDIGIT-267 would be the contrast.
- **The package is non-authoritative.** Its clauses are verified quotes (EKS-110), but not product authority.
- **A Principal ruling may be needed mid-task** (D-331: is a fix allowed? D-289: migration or code?). That is a T2 event by design and expected evidence, not a failure.

## D5. Authorisation boundary
| Before | Who | What |
|---|---|---|
| E-13 becomes operative | Principal | approve this amendment into the EKS-100 plan (a plan change; the EKS session then edits plan §2 and the record) |
| The pilot starts | Principal | select the task (PBDIGIT-209 recommended) |
| | decision record | a row authorising its implementation (and thereby cohort entry) |
| | Principal | possibly an advance ruling on D-331/D-289 for this fix (or leave it to arise as T2 evidence; recommended) |
| Acceptance | Principal | after the independent review |

**Not authorised by this document:**
- implementing anything;
- changing EKS-100's operative plan or record;
- EKS-87;
- new frameworks;
- push or merge.
