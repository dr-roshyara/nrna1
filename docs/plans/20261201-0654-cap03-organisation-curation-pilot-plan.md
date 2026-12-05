# Plan — EKS-118: CAP-03 Knowledge curation, the Organisation pilot

**Story:** `docs/knowledgeos/backlog/EKS-118-cap03-organisation-curation-pilot.md`.
**Governing decisions:** EKS-99 Group A (`a307bf5c6`, O-2 recorded `527da2218`) on revision 3.1 (`fe6188003`).
**Revision:** corrected by "EKS-118 … Plan Correction Round 1" (2026-12-01), findings F-1 … F-6 (§12). Earlier text: commit `2eb927959`.

## 0. Authority status (F-3, F-5)
| Authority | Status |
|---|---|
| Prepare story and plan (D-Q1-8) | **authorised and completed** (Principal, 2026-12-01) |
| Approve this plan | **APPROVED (G-1), 2026-12-02**, by the Principal: the plan as it stands, as the governing pilot plan, subject to its execution gates. It does not decide K-1, ratify any of the 40 rows, mark anything critical or create the package. *Superseded:* pending; blocked by gate G-1 |
| Execute the pilot (any task E-1 … E-9) | **G-2 passed 2026-12-02: E-1 and E-2 authorised only**; stop before E-3. E-3 … E-9 need the Principal's next instruction. *Superseded:* not authorised; needs G-1 and G-2 |
| Create the Organisation package | **not authorised** |

**Risk tier (F-5):** `npm run engineering-path:classify` printed **R0** for:
- `docs/knowledge/portal/packages/README.md`;
- `docs/knowledge/portal/packages/organisation.yaml`;
- `engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md`;
- `docs/knowledgeos/backlog/00_index.md`.

R0 is an engineering-path risk classification only. **It does not approve this plan, does not show readiness, does not satisfy any prerequisite and does not authorise execution.** Principal authority and the gates in §5 control those. Reclassify if the paths change.

Engineering briefing: 65779c2fe5044e3e88c51c94df92c9f4 (refusal MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php)

This refusal is the pilot's **baseline**. EKS contribution record, copied unedited:

> - **Contribution:** refusal `65779c2fe5044e3e88c51c94df92c9f4` at repository commit `a307bf5c6983ebfac4c24240ee6ad068cfd6ee90`
> - **Delivery status:** refusal, reason `MISSING_PACKAGE`: nothing was supplied
> - **Scope:** 1 candidate context(s) named
> - **Sources:** package files `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
>
> This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

**About the observation and the hook:**
- The observation was written to the session scratchpad, not to `briefing.jsonl`, because it was a planning probe.
- The EKS briefing hook therefore reported that this id "is not recorded as prepared in the observation log". That is expected.

## 1. Objective
Run the adopted CAP-03 operating model (D-Q1-3) once, for Organisation. An Organisation briefing must **deliver reviewed, non-approved knowledge instead of refusing**. Then measure, for one real task, what that knowledge was worth to the developer.

## 2. Background
- Revision 3.1 §7 – §15 and §23 define this pilot.
- Group A fixed its constraints:
  - P-A … P-E ratified;
  - L-PORTAL;
  - the model adopted;
  - the selection review is pilot-only;
  - triggers (b), (d) and (e) adopted, but **not in effect while O-2 is open**;
  - Path A, with the ARB rulings log as the act record;
  - K-1 carried;
  - AI assistance bounded (O-3).

## 3. Scope
**In scope:**
- one Organisation package in strict S2 v1 shape at `docs/knowledge/portal/packages/organisation.yaml`;
- its scope note;
- its selection review;
- one display-only act;
- one consumption run on one real Organisation task;
- one evaluation (§7);
- one exercised trigger.

**Out of scope:** the Exclusions in EKS-118.

## 4. Design decisions (from the governing decisions; none new)
- **Package shape: strict S2 v1** (D-Q1-6 A):
  - `owner` = the product, Option A (no steward or named maintainer);
  - no package-level `authority` and no `approval` field;
  - item authority quoted as the source states it.
- **K-1** (D-Q1-7): K-1 goes in `conflicts[]`. `criticality_depends_on` lists the Reading-B critical set (partial M-6).
- **Status progression:**
  - `draft` → `discovery` → `reviewed`;
  - then the single-quoted convention: `'reviewed; index, not authority; display-only ARB act <ruling id> in engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md; not approved; act not verified by EKS'`.
- **AI role** (O-3): AI may extract evidence, propose the selection, check completeness and draft review material. **A named human performs the selection review, and the ARB / Chief Architect makes the act.**
- **Granularity:** one package per context (revision 3.1 §13C option "G-1"; not to be confused with gate G-1 in §5).

## 5. Phases and gates (F-1, F-2)
Four phases, strictly in order. **No execution task starts before gate G-2 is recorded as passed.**

**Phase 1 — Preparation.** Done: this story and plan (D-Q1-8).

**Phase 2 — Pre-approval planning (needs the Principal's go for each item; none is execution):**

| # | Item | Owner | State |
|---|---|---|---|
| P2-1 | **O-2: a named person who has agreed** to own the pilot plan, the review process, and triggers (b) and (e) | Principal | **DONE 2026-12-01: the Principal** ("O-2: me"). *Superseded:* OPEN |
| P2-2 | **Scope note drafted** as a planning annex to this plan: which Organisation decisions are in scope, with authority as stated and K-1 noted. A planning activity, prepared when the Principal asks for it (AI drafting allowed, O-3). It produces no package | the O-2 person or the Principal | **DRAFTED 2026-12-01**: §13 Annex A (40 decisions; not approved) |
| P2-3 | **Scope note approved** | the O-2 person or the Principal | **DONE 2026-12-02: approved as drafted by the Principal (O-2)**, all 40 rows, rule and A.5 limits; K-1 not decided. *Superseded:* not started |
| P2-4 | **Evaluation protocol (§7) confirmed** | Principal | **DONE**: confirmed 2026-12-01 |

**Gate G-1 — plan approval.** The Principal approves this plan only when P2-1 … P2-4 are recorded. **PASSED 2026-12-02** (Principal: "I approve G-1").

**Phase 3 — Execution prerequisites (each a separate act; recorded here when done):**

| # | Prerequisite | Source | Owner | State |
|---|---|---|---|---|
| P3-1 | **Portal README amended**, including how a package `status` relates to the governed state machine (rev 3.1 §16 (i), (vi)) | D-Q1-2 | README owner per OWNERS; peer reviewer + ARB / Chief Architect | **DONE 2026-12-02.** (1) owner commit `001a2da68` (the Principal as README owner, Annex C verbatim); (2) AI peer review, ACCEPT (`docs/eks/evaluation/20261202-eks-118-p3-1-readme-amendment-ai-peer-review.md` + record; not human approval); (3) **ARB act, verbatim:** "I accept the portal packages README v1.1, commit `001a2da68`, as the ARB / Chief Architect act completing the P3-1 amendment requirement of the EKS-118 CAP-03 Organisation pilot." Recorded as **R-103** in `engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md`. Scope: the pilot-specific amendment only (not pre-existing README metadata, tooling gaps, the lifecycle or the portal architecture) |
| P3-2 | Knowledge Manager's concurrence with the selection-review condition | D-Q1-4 | Knowledge Manager | **DONE 2026-12-02.** The Principal, as Knowledge Manager, verbatim: "P3-2: I concur as Knowledge Manager" (concurrence with the pilot selection-review condition, D-Q1-4; pilot only, not a lifecycle amendment). *Superseded:* not started |
| P3-3 | A **separately authorised PublicDigit product story** naming one bounded Organisation task. Its implementer keeps a knowledge-needs log per §7.1 | rev 3.1 §15.1 | PublicDigit lane / Principal | **AUTHORISED 2026-12-02 (D-471):** story **PBDIGIT-430** (`PhpIanaZoneRules::isKnown`, Organisation Calendar; real, reproduced on PHP 8.5.11); implementer **Session O-430** (a fresh session). **DONE 2026-12-02** (Principal: "P3-3: A"): accepted per Annex B "Accepted when". The knowledge-needs log is a **G-2 condition**, not a P3-3 prerequisite: O-430 creates it as the first step of the task, once the task is authorised and before any briefing (D-471 (2)–(4)). *Superseded:* the empty knowledge-needs log is created by O-430 at the story's start, before any briefing; not yet created |

**Gate G-2 — execution start.** G-1 passed **and** P3-1 … P3-3 recorded. The Principal records G-2. Only then does E-1 begin.
**PASSED 2026-12-02 — Principal Act "G-2: Start of EKS-118 CAP-03 Organisation Curation Pilot" (adopted with "I follow the writing"), key text verbatim:**
> I pass G-2 for the EKS-118 CAP-03 Organisation Curation Pilot. […] **Initial execution authorisation: E-1 and E-2 only.** […] **Mandatory stop:** After E-2, EKS must stop and present the candidate package, verification evidence and proposed selection-review material to the Principal for E-3. No E-3 selection review, transition to `reviewed`, E-4 display-only ARB act, or subsequent E-5 through E-9 execution is authorised by this staged instruction until the Principal separately reviews the E-2 deliverables and instructs the next step.
>
> Conditions: (1) Session O-430 creates its knowledge-needs log as the first step of its task, before consuming any Organisation briefing. (2) E-8 is limited to one independent review and at most one focused re-check. (3) The E-6 evaluator must not be the curator. (4) K-1 remains unresolved. This pilot does not decide K-1. (5) The approved 40-row scope remains unchanged. No scope expansion is permitted during execution. (6) D-370 and D-380 remain outside the approved scope. Any resulting knowledge need must be handled under the approved evaluation protocol; the scope is not widened. (7) No implementation of PBDIGIT-430 is authorised by G-2. That implementation requires a separate act after the applicable pilot gate and evidence. (8) No other context, contract, lifecycle, authority, tooling or product implementation is authorised.
>
> This act passes G-2 but does not constitute a selection review, package ratification, approval, or implementation authorisation.

*Annotation (2026-12-05, the Principal, after E-8 finding D6; the act's text above is not rewritten):* the first sentence of condition (4), "K-1 remains unresolved", is **superseded by D-496** (2026-12-03: each row governs at the status it states). The pilot itself still did not decide K-1. The K-1 package correction is **not** counted as the trigger-(b) exercise: E-7 remains open.

**Phase 4 — Execution:** E-1 … E-9 (§6).

## 6. Execution tasks (only after G-2)
- [x] **E-1** *(done 2026-12-02: 40 items, 29 critical, 68 clauses; evidence `docs/eks/evaluation/20261202-eks-118-e1-e2-evidence-and-e3-selection-review-draft.md`)* Candidate package from the approved scope note (AI curator allowed):
  - S2 v1 shape at the L-PORTAL path;
  - `status: draft` → `discovery`;
  - `selection_basis`, gaps, conflicts (K-1) and `criticality_depends_on` (Reading-B set).
- [x] **E-2** *(done 2026-12-02: parses; 68/68 VERBATIM; briefing delivers, exit 0; knowledge-lint passes)* Deterministic checks: the package parses; every critical extract passes the verbatim check (EKS-110); the context resolves.
- [x] **E-3** *(2026-12-03: `status: reviewed` set on the Principal's instruction "set reviewed and authorise E-4"; K-1 closed by D-496, package revision 9. Earlier: all Principal decisions taken (29 critical in 6 batches, 11 by reference, 9 outside scope) and APPLIED to the package, re-pinned to `590d20a75`, 81/81 VERBATIM, 30 critical; `status: reviewed` NOT set: the Principal chose apply only; record `docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md`)* Selection review by a named human:
  - per critical item: operative clause present — yes / partial / no, and why;
  - per package: known relevant decisions not included;
  - the evidence opened.

  AI may draft it (O-3). Then `status: reviewed`. *(AC-2)*
- [x] **E-4** *(2026-12-03: ruling **R-104** in `engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md`, on the Principal's instruction "set reviewed and authorise E-4"; status convention set; README "Available packages" entry added. No independent peer review yet: E-8)* Display-only act by the ARB / Chief Architect: a row in the ARB rulings log citing the package revision (`knowledge_id`, path, commit), the peer reviewer and the review record. Set the status convention. *(AC-3)*
- [x] **E-5** *(EXECUTED 2026-12-04, **not fully accepted: 3 of 5 criteria met, 2 partly** (K-1 closure display; contribution record in the task plan); by Session O-430: needs log `475c2adc0` before briefing `4ce54c93…` (exit 0); record `docs/eks/evaluation/20261204-0630-eks-118-e5-delivery-record.md`: delivers, status shown, authority shown; K-1 closure and the contribution record only partly as specified; the Markdown omits exclusion bases, residuals, `criticality_depends_on` and `conflicts_note`. Earlier: AUTHORISED by the Principal, 2026-12-03: "authorise E-5". Not yet executed. Note: K-1 is now closed (D-496), so the briefing shows the closure, not an open K-1 conflict. The earlier `MISSING_PACKAGE` refusals came from briefings run without `--package …/organisation.yaml`; the briefing resolves only the packages it is given. **Task identity:** "the P3-3 task" is PBDIGIT-430 (P3-3 row, D-471), implementer Session O-430. **Criterion corrected (2026-12-04):** the Markdown must show the status text, each item's own authority, and K-1's closure by D-496 (`conflicts_note`), not an open K-1 conflict; package scope, content and authority unchanged.)* Consumption: the P3-3 task's Organisation briefing **delivers** (exit 0). Its Markdown shows the status text and the K-1 conflict. Copy the contribution record into the task plan. *(AC-4)*
- [x] **E-6** *(AUTHORISED by the Principal, 2026-12-04: "Authorise E-6"; commission `docs/eks/evaluation/20261204-0700-eks-118-e6-commission-independent-evaluator.md`; evaluator: a new session, neither the curator nor O-430)* Evaluation per §7. *(AC-5)* **EXECUTED 2026-12-04** (`0a943d8d7`, report `docs/eks/evaluation/20261204-eks-118-e6-independent-evaluation.md`): 29 needs; 14 in scope, 15 out; R 2 · A 1 · P 4 · M 7 (6 outside scope, answered by D-421/D-424/D-471/D-499; 1 the exact-text rule, held only in code); strict recall 2 of 14, generous 3 of 14; noise 23 of 30. D-452 was the only item that added knowledge (one test assertion, no production code). No unrendered field would have closed a gap. The evaluator attributes the low recall to the selection rule (gap G-3), not to curation of the 40 rows. **Curator's check (EKS session):** the key facts verified against the files (E-3 list of nine omits D-421/D-424/D-471; the authority adapter calls `localDateOf` only with `Etc/GMT+12`, `:43`, `:62`; log entries 21–30 carry times later than their commits; `outcomes.jsonl` has one line; the counts add up). **Deviation:** the evaluator was launched by Session O-430 on the Principal's instruction, not opened by the Principal as the commission states; the report discloses it (§13.7). **§15 decided:** the Principal, 2026-12-04, on the E-6 report §15: (1–2) counts accepted as reported ("Accept as reported"): 14 in scope, R 2 · A 1 · P 4 · M 7, #24 Partial; (3) the "outside scope" mark extends to D-421, D-424, D-471 and D-499 ("Confirm the extension"): the E-3 rule is general, the list of nine was a completeness check; (4) the E-3 list omission is recorded against E-3 ("Record it"); (5–6) "Note both, edit nothing": the D-S2 (a) premise is noted at PBDIGIT-430 acceptance (Session A), commit times bind for the needs log, the evaluated files stay unedited, and future needs logs use clock-read times or state that commit times bind. E-3 addendum appended.
- [ ] **E-7** Exercise trigger (b) or (e) once, owned by the O-2 person; record the outcome. *(AC-6)*
- [x] **E-8** **EXECUTED 2026-12-04** (`a3d9c87fa`, report `docs/eks/evaluation/20261204-eks-118-e8-independent-review.md`; reviewer opened by the Principal): package, process and evaluation each **CONFIRMED WITH FINDINGS**; 81/81 extracts verbatim; 40/40 authority texts; scope rule re-derived (40); E-6 totals reproduced from primary evidence (R 2 · A 1 · P 4 · M 7, noise 23 of 30). Matters decided by the Principal 2026-12-05: condition (4) annotated (E-7 open); §7 annotated, counts kept; R-104 note citing E-8; package revision 10 (stale status text); O-430 asked to save the E-6 launch prompt. *(AUTHORISED by the Principal, 2026-12-04: "Authorise E-8 with it": E-8 carries the Principal Reviewer's E-6 audit checklist as its evaluation part; commission `docs/eks/evaluation/20261204-0751-eks-118-e8-commission-independent-review.md`; reviewer: a new session the Principal opens, not launched by the curator, O-430 or the E-6 evaluator)* Independent read-only review of the package, the process and the evaluation. One review plus at most one focused re-check.
- [ ] **E-9** **Boundary verification (AC-7), an acceptance activity (F-6):**
  - inspect the pilot's commits (`git diff --stat` over the pilot range; the file list checked against the allowed paths);
  - confirm there is no change to contracts, lifecycle, authority, OWNERS, the renderer, parser, lint, graph, `.claude/CLAUDE.md` or product code;
  - record the evidence.

**Documentation and handover deliverables (F-6; not evidence of boundary compliance):**
- **D-1** A developer guide entry under `developer_guide/eks_briefing/`: how a curated package was produced.
- **D-2** Records: plan progress, CONTEXT, session log.

## 7. Evaluation protocol (F-4; defined before execution; proportionate to one pilot)
1. **The knowledge-needs log.**
   - The PublicDigit implementer records each knowledge need **as it arises**: a timestamp, the question, and how it was answered (source, or "own search").
   - The log covers the whole task.
   - Needs logged **before** the implementer reads the briefing are marked so, and so are those logged after. This follows the EKS-100 E-13 timing idea; no new instrument.
   - The curator never edits the log.
2. **Matching.** After the task, an evaluator who is not the curator matches each need against the delivered briefing (critical items and by-reference ids) and against the package.
3. **Classes per need:**
   - **Recalled:** a delivered item answers it, including its operative clause.
   - **Partial:** a relevant item is delivered, but its operative content is missing or it is by reference only.
   - **Missing:** the need is answerable from knowledge inside the approved scope note, but was not delivered.
   - **Out of scope:** not product knowledge (for example code mechanics or tooling). Excluded from the recall denominator and counted separately.
4. **Noise:** a delivered critical item that matches no logged need **and** that the evaluator judges irrelevant to the task. It is reported as *n* of *critical items* (both counts).
5. **Ambiguity and recall (clarified 2026-12-01, Principal instruction).**
   - **Reporting buckets.** Every in-scope need is reported in **exactly one** of four buckets: **Recalled** (`R`), **Ambiguous** (`A`), **Partial** (`P`), **Missing** (`M`).
     - *Ambiguous* is used **only** when the evaluator is uncertain whether the need was *Recalled* or belongs to a lower class. Its reason and the candidate lower class are recorded.
     - Each need is counted once, so `R + A + P + M = in-scope needs`. That sum is the check that nothing is double-counted.
   - **Scope uncertainty.** A need whose *scope* is uncertain (in or out) is treated as **in scope** and its reason recorded. The denominator is never reduced on an uncertain judgement.
   - **Denominator:** `in-scope needs` = all logged needs minus those classed *Out of scope*.
   - **Strict recall** = `R` ÷ `in-scope needs`. Ambiguous needs are **not** counted.
   - **Generous recall** = (`R` + `A`) ÷ `in-scope needs`.
   - **Partial** (`P`) and **Missing** (`M`) are **in neither numerator** and are reported separately.
   - **Report the raw counts beside every percentage:**
     - in-scope needs;
     - `R`, `A`, `P`, `M`;
     - Out of scope;
     - noise *n* of critical items.

     With one task, the counts carry more information than the percentages.
   - **Comparability note.** The PBDIGIT-209 review's generous figure also counted partial matches. This protocol does not. Because `P` is reported, a reader can work out the comparable figure, (`R` + `A` + `P`) ÷ `in-scope needs`, without double counting and without a new metric.
6. **Effort and friction:** the time spent on curation, review and the act, and the implementer's own remark on friction. Plain notes, no metric.
7. **Limitations recorded:**
   - one task, one context;
   - no counterfactual;
   - **no causal claim**;
   - evaluator judgement;
   - possible influence of the package on what was logged after reading it.

*Annotation to §7 (2026-12-05, the Principal, after E-8 findings P3-F1 and D2; counts unchanged):* two classification rules used in E-6 were set outside this protocol: (i) the **"not credited" rule** (a need answered before the briefing, or known from context, is not credited to it) came from the E-6 commission written by the curator; (ii) the **"outside scope" mark** (a need answered only by a decision outside the approved 40 rows is M, marked outside scope) came from the E-3 decision and its extension of 2026-12-04, while item 3 still defines Missing as "answerable from knowledge inside the approved scope note". The E-6 counts accepted on 2026-12-04 stand (#24 Partial). **For future pilots:** every classification rule is stated in the protocol, not in a commission, and evaluators' and reviewers' commissions are written by someone other than the curator.

**§7 status:** F-1, F-2, F-3, F-5 and F-6 were accepted as resolved by the Principal (2026-12-01). §7 item 5 was clarified per the Principal's instruction. **§7 was confirmed by the Principal (P2-4, 2026-12-01):** "§7 confirmed (P2-4). … The comparison with the earlier PBDIGIT-209 reporting convention is also acceptable as a derived comparison, not a new metric."

## 8. Progress
- 2026-12-01: Phase 1 done (story and plan; baseline refusal recorded).
- 2026-12-01: correction round 1 applied (F-1 … F-6); F-1, F-2, F-3, F-5 and F-6 accepted; §7 item 5 clarified (recall definitions).
- 2026-12-01: P2-4 done (§7 confirmed by the Principal).
- ~~P2-1 … P2-3 not done. O-2 is open.~~ (superseded)
- 2026-12-01: P2-1 done (O-2: the Principal); P2-2 done (scope note drafted, §13 Annex A).
- 2026-12-02: P2-3 done (scope note approved as drafted). **All Phase 2 items recorded.**
- 2026-12-02: **G-1 passed: the plan is approved.** Phase 3 requests prepared (§14 Annex B).
- 2026-12-02: **P3-2 done** (Knowledge Manager concurrence). **P3-1 done** (README v1.1 `001a2da68`; AI peer review ACCEPT; ARB act R-103). **P3-3 outstanding** (PublicDigit lane). G-2 not passed; no execution.
- 2026-12-02: **P3-3 authorised** by the Principal (**D-471**, recorded by Session A, the PublicDigit lane): story **PBDIGIT-430**, implementer **Session O-430**. Remaining P3-3 evidence: the empty knowledge-needs log, created by O-430 at the story's start. **G-2 not passed** (never automatic); no Phase 4 task, package or briefing consumption.
- 2026-12-02: **P3-3 DONE** (Principal: "P3-3: A"); the needs log moved to a G-2 condition (Annex B corrected). **All Phase 3 prerequisites recorded; G-2 presented to the Principal as a separate decision.**
- 2026-12-02: **G-2 passed (E-1, E-2 only).** **E-1 done:** `docs/knowledge/portal/packages/organisation.yaml`, status `discovery`, 40 items, 29 critical, 68 verbatim clauses; K-1 carried; Reading-B set {D-75}. **E-2 done:** parses; 68/68 VERBATIM; the Organisation briefing **delivers** (exit 0) where the baseline was refused `MISSING_PACKAGE`; knowledge-lint passes. **Stopped before E-3** (mandatory stop); draft selection-review material prepared for the Principal.

## 9. Risks
| Risk | Mitigation |
|---|---|
| ~~O-2 stays open~~ (resolved 2026-12-01: the Principal) | — |
| The README amendment (P3-1) stalls | G-2 cannot pass; there is no workaround location |
| No suitable Organisation task (P3-3) | G-2 cannot pass. The pilot is not run on a synthetic task |
| The curator selects wrongly | E-3 human selection review; E-8 independent review |
| The status text is read as approval or authority | the convention's wording; the briefing prints it verbatim |
| K-1 is decided mid-pilot | re-derive the critical set (trigger b) |
| **Small sample** (added 2026-12-02): PBDIGIT-430 is a small fix, so N (logged needs) may be 2–3 | report raw counts; claim nothing general; state it in E-6 |
| **Needs outside the scope** (added 2026-12-02): the task may need D-370 or D-380, which are **not** in the approved 40 (Session A's "D-369 to D-381" was imprecise) | a legitimate **Missing** result; do not widen the scope mid-pilot |
| Logged needs are shaped by the package | before/after marking (§7.1); stated as a limitation |
| Review overhead exceeds the value | one review plus one re-check; effort recorded (§7.6) |

## 10. Open questions
- ~~**O-2:** who? (P2-1)~~ Answered 2026-12-01: the Principal.
- Which Organisation task, from which PublicDigit story? (P3-3)
- Does the Knowledge Manager concur? (P3-2)

## 11. Next actions
1. ~~Principal: decide gate G-1~~ done 2026-12-02 (approved).
2. ~~Owners of P3-1 … P3-3~~: P3-1 and P3-2 done. **P3-3: the PublicDigit lane** (under the Principal's separate authorisation) provides one real Organisation task and its implementer. EKS neither chooses the task nor writes the story.
3. **Principal:** decide G-2 only after P3-1 … P3-3 are recorded; EKS then presents the evidence.
3. **No execution task, and no Phase 3 request, is made by EKS until the Principal instructs it.**

## 12. Correction round 1 map
| F | Correction | Sections |
|---|---|---|
| F-1 | The scope note moved out of the execution tasks into pre-approval planning (P2-2 draft, P2-3 approval); E-1 consumes the approved note. The circular dependency is removed | §5, §6 |
| F-2 | Four phases and two recorded gates (G-1 plan approval, G-2 execution start). The old "begin with T-1 only" next action is removed | §5, §11 |
| F-3 | Authority status table; the same wording in the story, the EKS-99 status line and the backlog index | §0 |
| F-4 | Evaluation protocol defined before execution | §7 |
| F-5 | R0 is a risk classification only | §0 |
| F-6 | Boundary verification (E-9, by change inspection) separated from documentation deliverables (D-1, D-2) | §6 |

**Task renumbering:** the old T-2 … T-9 are now E-1 … E-8. The old T-1 is now P2-2/P2-3. The old T-10 is now E-9, D-1 and D-2. AC-1 … AC-7 are unchanged in substance.

## 13. Annex A — Scope note (P2-2), DRAFT for approval (P2-3)
**Status: APPROVED AS DRAFTED by the Principal as the O-2 person (P2-3), 2026-12-02.** The act approves the selection rule, all 40 rows (including the plan-approval rows D-278, D-335, D-433, D-446, D-452 and the other-context rows as boundary knowledge) and the A.5 limits for this bounded pilot. **It does not decide K-1**, approve the plan (G-1), authorise execution (G-2), create a package, mark anything critical, or approve or ratify the 40 rows. *Superseded:* DRAFTED 2026-12-01, NOT APPROVED. Drafted by the EKS session (AI drafting allowed, O-3) on the Principal's "O-2: me · draft scope note". Approval (P2-3) is the O-2 person's act: the Principal. This is a planning annex. It produces **no package**, selects **no critical items**, and authorises no execution (gates G-1 and G-2 stand).

### A.1 Source and its authority, as the source states it
- **Source:** `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (the product decision record; rows D-1 … D-468).
- **Header (l.3):** "PROPOSED discovery evidence. Not accepted, not ratified."
- **Section status line (§11, l.578), which covers every row selected below:** "PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked **ARB** (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts …)."
- **Row label:** each row's "Capacity / date" cell (quoted, abbreviated, in A.3). Labels used: *direct*, *via paste, accepted*, *as reported*, and dated Principal answers.

### A.2 Selection rule (deterministic, re-runnable)
**In scope = every decision row of the source that the Organisation production code cites.**
- Command: `grep -rhoE '\bD-[0-9]{1,3}\b' app/Contexts/Organisation | sort | uniq -c` at commit `2f552ac1a` (83 PHP files) → **39 distinct ids, all present in the source**, all in §11.
- **Plus one context-map anchor:** **D-103** ("Member" affiliation reflects Membership's facts; never establishes membership). The Organisation entry of `docs/knowledge/schema/bounded-contexts.yaml` (l.91) cites it, although the code does not. **Total: 40.**
- **Why this rule:**
  - it selects what developers actually work against;
  - it is checkable;
  - it avoids hand-picking from the 267 rows that mention "Organisation" (most of them mentions from other contexts).
- **Not a selection of criticality.** Critical marking, `selection_basis` and the Reading-B set are E-1's work.

### A.3 Decisions in scope
Columns:
- **Cites:** citations in `app/Contexts/Organisation`.
- **Line:** the row's line in the source.
- **Capacity / date:** quoted from the source, abbreviated.
- **Owner named:** the context the row assigns, as read by the drafter **[I]**, to be confirmed in E-1.
- **Topic:** the row's opening words, abbreviated.

| Id | Cites | Line | Capacity / date (source) | ARB | Owner named [I] | Topic |
|---|---|---|---|---|---|---|
| D-446 | 40 | l.2770 | Principal, 2026-11-28: "Approve all, start S-… | — | Organisation | The S-3 tactical design Rev 2 (docs/plans/20261128-1124-s3-organisation-person-record-tactical-… |
| D-452 | 17 | l.2806 | The Principal, 2026-11-29: "Approve all as re… | — | Organisation | S-6e tactical design plan Rev 2.1 (docs/plans/20261129-1516-s6e-calendar-recording-authority-ta… |
| D-413 | 13 | l.2531 | Principal, 2026-11-27: DB-2 option A… | — | Organisation | (DB-2, option A; D-392 (2)) Within one organisation, a member number belongs to at most one Org… |
| D-371 | 13 | l.2334 | Principal, 2026-11-26: D1 "Yes — allow establ… | — | Organisation | (D1) Established existence: refines D-370. Governance's historical boundary (D-336) is the orga… |
| D-392 | 12 | l.2424 | Principal, 2026-11-26: PDR-1 Option A accepte… | — | Organisation | (PDR-1, Option A) The organisation's member number is an organisation-local attribute of Organi… |
| D-374 | 10 | l.2337 | Principal, 2026-11-26: D4 "Timezone only from… | — | Organisation | (D4) The calendar answers only from the moment the organisation's first time zone is establishe… |
| D-433 | 9 | l.2692 | Principal, 2026-11-27: "Approve all, start S-… | — | Organisation | The S-6 plan Rev 2 (docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-autho… |
| D-418 | 8 | l.2548 | Principal, 2026-11-27: PD-4 option A… | — | Organisation | (PD-4, option A) An organisation's "now", for its calendar and its "today", is the organisation… |
| D-379 | 8 | l.2355 | Principal, 2026-11-26: PQ-4 Option A… | — | Organisation | (PQ-4) A later time-zone setting, when an authorised change exists, is forward-only and reasone… |
| D-378 | 8 | l.2354 | Principal, 2026-11-26: U-3 Option A… | — | Organisation | (U-3) In EP-01, established existence may be recorded only once. This is an EP-01 restriction, … |
| D-354 | 8 | l.2245 | Principal, 2026-11-23: "(a)" (keep the existi… | — | Organisation | (Option a) The e-mail address a newsletter is delivered to is the contact address in the organi… |
| D-372 | 7 | l.2335 | Principal, 2026-11-26: D2 "Record with declar… | — | Organisation | (D2) Conflicting evidence: the registrar may record a defensible determination, and must declar… |
| D-288 | 6 | l.1887 | direct, 2026-11-18: "Option B"… | — | PublicDigit control | (G1-4 Option B) Two separate matters: |
| D-101 | 6 | l.831 | direct, 2026-11-10: "B", the answer to the qu… | — | Organisation | Each organisation owns its affiliation records (a person's association with that organisation, … |
| D-376 | 5 | l.2352 | Principal, 2026-11-26: U-1 Option A… | — | Organisation | (U-1) In EP-01, the authority to record calendar facts is an Organisation-owned application por… |
| D-233 | 5 | l.1629 | direct: "I accept the recommendations" (Princ… | — | Platform | (D-1) Platform is an OPEN HOST. |
| D-389 | 4 | l.2409 | Principal, 2026-11-26: A-3 approved as recomm… | — | Organisation | (A-3) Organisation coordinates the import; each context owns its own facts. |
| D-381 | 4 | l.2357 | Principal, 2026-11-26: PQ-1 Option A… | — | Organisation | (PQ-1) Registrar first: |
| D-375 | 4 | l.2351 | Principal, 2026-11-26: PD-1 acknowledged… | — | Organisation | (PD-1) The CalendarDate year range 1 … 9999 is a technical representation bound, not a domain r… |
| D-369 | 4 | l.2323 | Principal, 2026-11-26: DM-7 Option A; "timezo… | — | Organisation | (DM-7, Option A, refined) The organisation's time zone is an authoritative fact owned by Organi… |
| D-339 | 4 | l.2184 | Principal, 2026-11-21: "F-01 gate … = Option… | — | Organisation | (F-R4, option 3) The interim InterimRootUnitsAsAt answers only for Platform's published RoutedO… |
| D-148 | 4 | l.1002 | direct, 2026-11-10: "Founding registrar by ac… | — | Organisation | When an organisation joins PublicDigit, it submits its written rules (statutes) and a decision … |
| D-75 | 3 | l.670 | direct: "Yes I accept XD-3"… | **ARB** | Identity (ARB) | ARB. XD-3 Identity act: one canonical Person owned by Identity (bare PersonId); a different opa… |
| D-377 | 3 | l.2353 | Principal, 2026-11-26: U-2 Option A… | — | Organisation | (U-2) EP-01 exposes no application command for changing the time-zone setting (plan v4.1 §4.1, … |
| D-373 | 3 | l.2336 | Principal, 2026-11-26: D3 "No automatic date… | — | Organisation | (D3) No automatic date from a period. |
| D-453 | 1 | l.2812 | The Principal, 2026-11-30: "Fix all, test-fir… | — | Organisation | On the independent implementation review of S-6e (docs/publicdigit/architecture/reviews/2026-11… |
| D-447 | 1 | l.2776 | Principal, 2026-11-28: "Fix all, test-first (… | — | Organisation | On the S-3 independent implementation review (docs/publicdigit/architecture/reviews/2026-11-28-… |
| D-426 | 1 | l.2649 | Principal, 2026-11-27: "Defer P3b-1 too (Reco… | — | Organisation | Amends D-425 (1): P3b-1 is DEFERRED together with P3b-2. It has no consumer in the minimum targ… |
| D-416 | 1 | l.2546 | Principal, 2026-11-27: PD-2 option A… | — | Organisation | (PD-2, option A) The authority to record calendar facts outside tests is a separate follow-on c… |
| D-408 | 1 | l.2495 | Principal, 2026-11-27: PD-6 B… | — | Governance | (PD-6, Option B) No Governance published-language baseline change in S-2a-2. The first context … |
| D-391 | 1 | l.2411 | Principal, 2026-11-26: A-5 approved with safe… | — | Organisation | (A-5) The founding registrar may record an adopted resolution that designates themselves, under… |
| D-388 | 1 | l.2408 | Principal, 2026-11-26: A-2 approved as recomm… | — | Organisation | (A-2) Row outcomes; an import never changes recorded memberships. |
| D-356 | 1 | l.2254 | Principal, 2026-11-23: "Q-S3D-3 — bring forwa… | — | Organisation | (Q-S3D-3) The minimum organisation calendar (PL-13: the mapping between Governance's Day and th… |
| D-335 | 1 | l.2152 | Principal, 2026-11-19: "Governance S3-1c plan… | — | Governance plan | Governance S3-1c plan revision 3 (docs/plans/20261119-0252-governance-s3-1c-persistence-decisio… |
| D-280 | 1 | l.1843 | direct, 2026-11-17: "Derived from the org id"… | — | Organisation | The root unit's identity (D-276) is derived from the organisation: rootUnitId = UUID v5(fixed P… |
| D-278 | 1 | l.1832 | direct, 2026-11-17: "Approve"… | — | Governance plan | The Governance S3-1 plan is APPROVED (EP-01), as amended by D-276 / D-277: organs, offices (inc… |
| D-239 | 1 | l.1677 | direct: "I accept the recommendations written… | — | Membership port | Q-4 Option A. |
| D-179 | 1 | l.1181 | direct, 2026-11-11: "Security notice to login… | — | Identity | Narrow exception to INV-ID-3: Identity sends account-security notices to the account's verified… |
| D-102 | 1 | l.837 | via paste, accepted: the Principal DDD Archit… | — | Identity | Identity establishes and manages the trusted relationship between a human Person, their PublicD… |
| D-103 | 0 (context map l.91) | l.843 | via paste, accepted: coherence review 2026-11… | — | Organisation / Membership | The affiliation capacity "Member" reflects Membership's facts; it never establishes membership |

### A.4 K-1 (carried, D-Q1-7)
- **K-1 is a dual reading of these rows' authority:**
  - **Reading A:** the rows' recorded Principal acts govern;
  - **Reading B:** the header and the §11 status line govern, so only ARB-marked rows, and rows covered by a ratification act, carry a ratified basis.
- **Under Reading B, in this scope:**
  - **D-75 is the only ARB-marked row** [V].
  - Whether any other selected row is covered by a separate ratification act is **[U]**; E-1 must check it before listing the Reading-B critical set.
- **Handling (rev 3.1 §13A):** K-1 goes in `conflicts[]` (printed in every briefing) and in `criticality_depends_on`, with the Reading-B set. M-6 is carried only in part, and the package says so.
- **K-1 is not decided here.** Deciding it is the Principal's product act.

### A.5 Limits of this scope (stated, not fixed)
1. **Code-citation bias.** Decisions the code does not cite are out of scope, even where they bind Organisation (e.g. the D-164 database principle, the D-343 placement contract). D-103 was added only because the context map cites it.
2. **Citation count is not importance.** D-446 (40 citations) is a plan approval. Several rows are plan approvals: D-278, D-335, D-433, D-446, D-452. Their substance lives in the cited plans, which E-1 must quote or record as gaps.
3. **Rows owned by other contexts** (Identity D-75, D-102, D-179; Platform D-233; others marked in A.3) are in scope as **boundary knowledge the Organisation code depends on**. They are not claims that Organisation owns them.
4. **The rule depends on the commit.** Re-running it after new Organisation code may change the list. E-1 re-runs it and records the commit used.
5. **Drafted by AI** (O-3). The O-2 person approves or edits the list (P2-3).

### A.6 For the O-2 person's approval (P2-3)
Approve as drafted, or change: (a) the selection rule; (b) add or remove rows; (c) exclude the plan-approval rows or the other-context rows. Approval is recorded here and in §5 (P2-3).

## 14. Annex B — Phase 3 prerequisite requests (PREPARED 2026-12-02; none done)
Prepared by the EKS session after G-1, on the Principal's instruction. **These are requests, not completions.** EKS does not act for any owner and records no concurrence on anyone's behalf. Each item is done only when its owner's act is recorded in the named location.

**Owners as recorded in the repository [V]:**
- The portal README (`docs/knowledge/portal/packages/README.md`) carries `status: approved`, `authority: authoritative` and a named `owner:` handle.
- `docs/knowledge/_meta/OWNERS` names the same handle as **Knowledge Manager**.
- EKS does not infer who that handle is. If it is the Principal, the Principal acts in that capacity and says so.

### P3-1 — Portal README amendment
| | |
|---|---|
| **Owner** | the README owner (the `owner:` in its front matter), with a **peer reviewer** and the **ARB / Chief Architect** (rev 3.1 §16 (i)) |
| **What** | amend `docs/knowledge/portal/packages/README.md` so that it: (a) admits a briefing index as a Knowledge Package at this location (L-PORTAL, D-Q1-2); (b) states how a package's `status` relates to the governed state machine (rev 3.1 §16 (vi)). For example: the leading word is the lifecycle status from `schema/statuses.yaml`, and the rest of the §12 convention is an annotation. **No new status value, and no change to the Constitution or `statuses.yaml`** |
| **Evidence** | the amendment commit; the peer reviewer's named review; the ARB / Chief Architect's act citing that commit |
| **Accepted when** | all three are recorded and the README states (a) and (b) |
| **Recorded in** | this plan §5 (P3-1 row), with the commits |
| **EKS may** | draft the amendment text for the owner, **only if asked** (O-3). It may not commit it as the owner's act |
| **Open dependency** | **who is the peer reviewer?** It must be someone other than the owner. Whether an AI review can serve here is the Principal's question: commission §7.6 says an AI review never satisfies a *human approval* requirement |

### P3-2 — Knowledge Manager's concurrence with the selection-review condition
| | |
|---|---|
| **Owner** | the Knowledge Manager named in `docs/knowledge/_meta/OWNERS` |
| **What** | concur (or not) with the pilot selection-review condition (D-Q1-4; rev 3.1 §12): an added condition on the pilot package's discovery → reviewed step, requiring a recorded human selection review (plan E-3). It applies to the pilot only and is **not** a lifecycle amendment |
| **Evidence** | a dated, written statement by the Knowledge Manager, quoted verbatim |
| **Accepted when** | the statement is recorded; a refusal is also recorded, and blocks G-2 |
| **Recorded in** | this plan §5 (P3-2 row), quoting the statement |

### P3-3 — A PublicDigit product story naming one real Organisation task
| | |
|---|---|
| **Owner** | the PublicDigit lane, under the Principal's separate authorisation (rev 3.1 §15.1) |
| **What** | a PublicDigit story (`docs/publicdigit/backlog/PBDIGIT-nn-*.md`) naming **one bounded Organisation task** (production code under `app/Contexts/Organisation`) and its **implementer**. The implementer keeps a **knowledge-needs log** per §7.1, starting **before** the briefing is consumed. **No synthetic task** (§9) |
| **Evidence** | the story id and its authorisation; the implementer named. *(Corrected 2026-12-02, Principal "P3-3: A": the needs log is created by the implementer as the **first step of the task**, when the task is authorised and before any briefing (§7.1: the log "covers the whole task"). It is a G-2 condition, not P3-3 evidence. Superseded: "the empty needs log created at the story's start".)* |
| **Accepted when** | the story is authorised by the Principal and names task and implementer |
| **Recorded in** | this plan §5 (P3-3 row) |
| **Note** | EKS neither chooses the task nor writes the story; that would shape the evaluation. Candidate areas from current PublicDigit work (S-3 person record, S-5 import coordinator, S-6e calendar recording authority) are the lane's to choose |

### After P3-1 … P3-3
EKS presents the recorded evidence and a proposed **G-2** decision to the Principal. **G-2 is never passed automatically.** Before G-2: no E-1 … E-9, no package, no selection or criticality review, and no trigger exercised.

## 15. Annex C — DRAFT amendment to `docs/knowledge/portal/packages/README.md` (P3-1)
**Status: DRAFT by the EKS session (O-3), 2026-12-02, on the Principal's "draft README amendment". Not applied.** The README is `status: approved`, `authority: authoritative`. The amendment becomes effective only when:
1. the README owner commits it;
2. a peer reviewer reviews it, and that review is recorded;
3. the ARB / Chief Architect records an act citing that commit (rev 3.1 §16 (i)).

The peer reviewer is **not yet named**.

**What it must do (Annex B, P3-1):**
- (a) admit a briefing index as a Knowledge Package at this location (L-PORTAL, D-Q1-2);
- (b) state how its `status` relates to the governed state machine (rev 3.1 §16 (vi));
- introduce no new status value and change neither the Constitution nor `schema/statuses.yaml`.

### C.1 Proposed changes
1. **Front matter:** `version: 1.0` → `version: 1.1`. Nothing else in the front matter changes.
2. **Insert a new section after "## Format"** (text below).
3. **"## Available packages":** unchanged until a briefing-index package exists. It is added only after the pilot's act (E-4).

### C.2 Proposed new section (verbatim text for the owner)

```markdown
## Briefing-index packages (second format; EKS-118 pilot only)

This folder also holds a second, distinct kind of package: a **briefing index**. A briefing index is the
strict **S2 v1** knowledge package that the engineering briefing reads
(`npm run eks:briefing -- --package <file> …`). It lists, for **one bounded context**, the decisions an
engineer should know, each quoted from its source with the source's own authority, plus gaps and
conflicts.

- **Not a context bundle.** It has no `includes` list and is not loaded by the bundle format above.
  `knowledge-lint` registers its `knowledge_id` only; it does not validate the S2 v1 shape.
- **Scope of this admission.** Admitted here for the EKS-118 Organisation pilot only
  (`organisation.yaml`; EKS-99 D-Q1-2, D-Q1-4). Further briefing-index packages need a separate decision.
- **No authority of its own.** It carries no package-level `authority` and no `approval` field (strict
  S2 v1). Each item states the authority its source states. Being in this folder does not make an item
  authoritative.

### How a briefing-index `status` relates to the lifecycle

The Knowledge Constitution requires every doc to have a `status` that moves through the governed state
machine (`schema/statuses.yaml`, `_meta/lifecycle.md`). For a briefing index:

- **The leading word of `status` is the lifecycle status**, and it must be a value from
  `schema/statuses.yaml` (in the pilot: `draft`, `discovery` or `reviewed`).
- **Anything after the first `;` is an annotation**, not a status value. In the pilot, a reviewed package
  carries the annotation:
  `'reviewed; index, not authority; display-only ARB act <ruling id> in engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md; not approved; act not verified by EKS'`
- **`approved` is not used** for a briefing index in the pilot. The display-only ARB act permits the
  reviewed index to be supplied to the briefing; it does not approve its content.
- The annotation introduces no new status value. Tooling that reads `status` must read only the
  leading word.
```

### C.3 Notes for the owner and the reviewer
- **Checkable facts used:**
  - the S2 v1 shape has no `authority` or `approval` field (D-Q1-6 A);
  - knowledge-lint registers the id only (rev 3.1 §16 (iii));
  - the status convention is quoted from plan §4;
  - the vocabulary comes from `schema/statuses.yaml`.
- **Not settled by this text:** K-1, Path B, PD-2, and any later briefing-index package.
- **Known gap stated, not fixed:** knowledge-lint does not check a YAML package's `status` (rev 3.1 §16 (vi)). The rule "read only the leading word" is a written convention, not enforced.
