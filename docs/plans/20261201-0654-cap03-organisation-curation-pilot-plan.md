# Plan — EKS-118: CAP-03 Knowledge curation, the Organisation pilot

**Story:** `docs/knowledgeos/backlog/EKS-118-cap03-organisation-curation-pilot.md`.
**Governing decisions:** EKS-99 Group A (`a307bf5c6`, O-2 recorded `527da2218`) on revision 3.1 (`fe6188003`).
**Revision:** corrected by "EKS-118 … Plan Correction Round 1" (2026-12-01), findings F-1 … F-6 (§12). Earlier text: commit `2eb927959`.

## 0. Authority status (F-3, F-5)
| Authority | Status |
|---|---|
| Prepare story and plan (D-Q1-8) | **authorised and completed** (Principal, 2026-12-01) |
| Approve this plan | **pending; blocked** by gate G-1 (§5): O-2 is OPEN |
| Execute the pilot (any task E-1 … E-9) | **not authorised**; needs G-1 and G-2 |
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
| P2-1 | **O-2: a named person who has agreed** to own the pilot plan, the review process, and triggers (b) and (e) | Principal | **OPEN** |
| P2-2 | **Scope note drafted** as a planning annex to this plan: which Organisation decisions are in scope, with authority as stated and K-1 noted. A planning activity, prepared when the Principal asks for it (AI drafting allowed, O-3). It produces no package | the O-2 person or the Principal | not started |
| P2-3 | **Scope note approved** | the O-2 person or the Principal | not started |
| P2-4 | **Evaluation protocol (§7) confirmed** | Principal | **DONE**: confirmed 2026-12-01 |

**Gate G-1 — plan approval.** The Principal approves this plan only when P2-1 … P2-4 are recorded.

**Phase 3 — Execution prerequisites (each a separate act; recorded here when done):**

| # | Prerequisite | Source | Owner | State |
|---|---|---|---|---|
| P3-1 | **Portal README amended**, including how a package `status` relates to the governed state machine (rev 3.1 §16 (i), (vi)) | D-Q1-2 | README owner per OWNERS; peer reviewer + ARB / Chief Architect | not started |
| P3-2 | Knowledge Manager's concurrence with the selection-review condition | D-Q1-4 | Knowledge Manager | not started |
| P3-3 | A **separately authorised PublicDigit product story** naming one bounded Organisation task. Its implementer keeps a knowledge-needs log per §7.1 | rev 3.1 §15.1 | PublicDigit lane / Principal | not started |

**Gate G-2 — execution start.** G-1 passed **and** P3-1 … P3-3 recorded. The Principal records G-2. Only then does E-1 begin.

**Phase 4 — Execution:** E-1 … E-9 (§6).

## 6. Execution tasks (only after G-2)
- [ ] **E-1** Candidate package from the approved scope note (AI curator allowed):
  - S2 v1 shape at the L-PORTAL path;
  - `status: draft` → `discovery`;
  - `selection_basis`, gaps, conflicts (K-1) and `criticality_depends_on` (Reading-B set).
- [ ] **E-2** Deterministic checks: the package parses; every critical extract passes the verbatim check (EKS-110); the context resolves.
- [ ] **E-3** Selection review by a named human:
  - per critical item: operative clause present — yes / partial / no, and why;
  - per package: known relevant decisions not included;
  - the evidence opened.

  AI may draft it (O-3). Then `status: reviewed`. *(AC-2)*
- [ ] **E-4** Display-only act by the ARB / Chief Architect: a row in the ARB rulings log citing the package revision (`knowledge_id`, path, commit), the peer reviewer and the review record. Set the status convention. *(AC-3)*
- [ ] **E-5** Consumption: the P3-3 task's Organisation briefing **delivers** (exit 0). Its Markdown shows the status text and the K-1 conflict. Copy the contribution record into the task plan. *(AC-4)*
- [ ] **E-6** Evaluation per §7. *(AC-5)*
- [ ] **E-7** Exercise trigger (b) or (e) once, owned by the O-2 person; record the outcome. *(AC-6)*
- [ ] **E-8** Independent read-only review of the package, the process and the evaluation. One review plus at most one focused re-check.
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

**§7 status:** F-1, F-2, F-3, F-5 and F-6 were accepted as resolved by the Principal (2026-12-01). §7 item 5 was clarified per the Principal's instruction. **§7 was confirmed by the Principal (P2-4, 2026-12-01):** "§7 confirmed (P2-4). … The comparison with the earlier PBDIGIT-209 reporting convention is also acceptable as a derived comparison, not a new metric."

## 8. Progress
- 2026-12-01: Phase 1 done (story and plan; baseline refusal recorded).
- 2026-12-01: correction round 1 applied (F-1 … F-6); F-1, F-2, F-3, F-5 and F-6 accepted; §7 item 5 clarified (recall definitions).
- 2026-12-01: P2-4 done (§7 confirmed by the Principal).
- P2-1 … P2-3 not done. **O-2 is open.** The plan is not approved.

## 9. Risks
| Risk | Mitigation |
|---|---|
| O-2 stays open | gate G-1 cannot pass |
| The README amendment (P3-1) stalls | G-2 cannot pass; there is no workaround location |
| No suitable Organisation task (P3-3) | G-2 cannot pass. The pilot is not run on a synthetic task |
| The curator selects wrongly | E-3 human selection review; E-8 independent review |
| The status text is read as approval or authority | the convention's wording; the briefing prints it verbatim |
| K-1 is decided mid-pilot | re-derive the critical set (trigger b) |
| Logged needs are shaped by the package | before/after marking (§7.1); stated as a limitation |
| Review overhead exceeds the value | one review plus one re-check; effort recorded (§7.6) |

## 10. Open questions
- **O-2:** who? (P2-1)
- Which Organisation task, from which PublicDigit story? (P3-3)
- Does the Knowledge Manager concur? (P3-2)

## 11. Next actions
1. **Principal:** review this corrected plan (it is not approved).
2. **Principal:** name O-2 when a person has agreed; then ask for the scope note draft (P2-2).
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
