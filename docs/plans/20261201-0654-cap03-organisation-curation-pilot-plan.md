# Plan — EKS-118: CAP-03 Knowledge curation, the Organisation pilot

**Status:** **PREPARED, AWAITING PRINCIPAL APPROVAL.** Authorised to prepare by D-Q1-8 (2026-12-01). **Not authorised to execute.**
**Approval is blocked until O-2 names a person who has agreed to take on the role** (Principal instruction, Group A).
**Story:** `docs/knowledgeos/backlog/EKS-118-cap03-organisation-curation-pilot.md`.
**Governing decisions:** EKS-99 Group A (`a307bf5c6`) — D-Q1-1 … D-Q1-8 and O-3, on revision 3.1 (`fe6188003`).

Engineering briefing: 65779c2fe5044e3e88c51c94df92c9f4 (refusal MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php)

This refusal is the pilot's **baseline**. The pilot's purpose is to change it. EKS contribution record, copied unedited:

> - **Contribution:** refusal `65779c2fe5044e3e88c51c94df92c9f4` at repository commit `a307bf5c6983ebfac4c24240ee6ad068cfd6ee90`
> - **Delivery status:** refusal, reason `MISSING_PACKAGE`: nothing was supplied
> - **Scope:** 1 candidate context(s) named
> - **Sources:** package files `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
>
> This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

*(Observation written to the session scratchpad, not to `briefing.jsonl`: it was a planning probe.)*

## 1. Objective
Run the adopted CAP-03 operating model (D-Q1-3) once, for Organisation. An Organisation briefing must **deliver reviewed, non-approved knowledge instead of refusing**. Then measure, for one real task, what that knowledge was worth.

## 2. Background
- Revision 3.1 §7 – §15 and §23 define this pilot.
- Group A fixed its constraints:
  - P-A … P-E ratified;
  - L-PORTAL;
  - the model adopted;
  - the selection review is pilot-only;
  - triggers (b), (d) and (e) adopted, but **blocked on O-2**;
  - Path A, with the ARB rulings log as the act record;
  - K-1 carried;
  - AI assistance bounded.

## 3. Scope
**In scope:**
- one Organisation package in strict S2 v1 shape at `docs/knowledge/portal/packages/organisation.yaml`;
- its scope note;
- its selection review;
- one display-only act;
- one consumption run on a real Organisation task;
- one evaluation;
- one exercised trigger.

**Out of scope:** everything listed under Exclusions in EKS-118.

## 4. Risk tier
`npm run engineering-path:classify` (2026-12-01) printed **Risk tier: R0** for:
- `docs/knowledge/portal/packages/README.md`;
- `docs/knowledge/portal/packages/organisation.yaml`;
- `engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md`;
- `docs/knowledgeos/backlog/00_index.md`.

R0 requires no plan. **This plan exists because D-Q1-8 requires it.** Reclassify if the paths change.

## 5. Prerequisites (all must hold before execution; none is authorised by this plan)
| # | Prerequisite | Source | Owner | State |
|---|---|---|---|---|
| PR-1 | **O-2: a named person who has agreed** to own the pilot plan, the review process, and triggers (b) and (e) | Group A | Principal | **OPEN; blocks approval** |
| PR-2 | Plan approval | EP-01 | Principal | pending |
| PR-3 | **Portal README amended**, including how a package `status` relates to the governed state machine (rev 3.1 §16 (i), (vi)) | D-Q1-2 | README owner per OWNERS; peer reviewer + ARB / Chief Architect | not started; a separate act |
| PR-4 | Knowledge Manager's concurrence with the pilot selection-review condition | D-Q1-4 | Knowledge Manager | not started |
| PR-5 | A **separately authorised PublicDigit product story** supplying one bounded Organisation task, with an implementer's knowledge-needs log | rev 3.1 §15.1 | PublicDigit lane / Principal | not started |
| PR-6 | Scope note approved: which Organisation decisions are in scope | rev 3.1 §15.2 | the PR-1 person or the Principal | drafted in step T-1 |

## 6. Design decisions (taken from the governing decisions; none new)
- **Package shape: strict S2 v1** (D-Q1-6 A):
  - `owner` = the product, Option A (no steward or named maintainer);
  - no package-level `authority` and no `approval` field;
  - item authority quoted as the source states it.
- **K-1** (D-Q1-7): K-1 goes in `conflicts[]`. `criticality_depends_on` lists the Reading-B critical set (partial M-6, as revision 3.1 §13A states).
- **Status progression:**
  - `draft` → `discovery` → `reviewed`;
  - then the single-quoted convention: `'reviewed; index, not authority; display-only ARB act <ruling id> in engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md; not approved; act not verified by EKS'`.
- **AI role** (O-3): an AI curator may extract evidence, propose the selection, check completeness and draft review material. **A named human performs the selection review, and the ARB / Chief Architect makes the act.**
- **Granularity:** G-1 (per context).

## 7. Task checklist (executed only after approval; test-first where code is touched — none is planned)
- [ ] **T-1** Scope note: Organisation decisions relevant to current work (PR-6), from the product decision record's Organisation rows and accepted Organisation designs. Authority as stated; K-1 noted.
- [ ] **T-2** Candidate package (AI curator allowed). S2 v1 shape at the L-PORTAL path, with `status: draft` then `discovery`; `selection_basis`, gaps, conflicts (K-1) and `criticality_depends_on` (Reading-B set).
- [ ] **T-3** Deterministic checks: the package parses; every critical extract passes the verbatim check (EKS-110); the context resolves.
- [ ] **T-4** Selection review by a named human:
  - per critical item: operative clause present — yes / partial / no, and why;
  - per package: known relevant decisions not included;
  - the evidence opened.

  AI may draft it (O-3). `status: reviewed`. *(AC-2)*
- [ ] **T-5** Display-only act by the ARB / Chief Architect: a row in the ARB rulings log citing the package revision (`knowledge_id`, path, commit), the peer reviewer and the review record. Set the status convention. *(AC-3)*
- [ ] **T-6** Consumption: the Organisation briefing for the PR-5 task **delivers** (exit 0). Its Markdown shows the status text and the K-1 conflict. Copy the contribution record into the task plan. *(AC-4)*
- [ ] **T-7** Evaluation: recall and noise against the implementer's knowledge-needs log, with no causal claim. Recorded in the EKS-100 / pilot-review style. *(AC-5)*
- [ ] **T-8** Exercise trigger (b) or (e) once, owned by the PR-1 person; record the outcome. *(AC-6)*
- [ ] **T-9** Independent read-only review of the package and the evaluation. One review plus at most one focused re-check (proportionate).
- [ ] **T-10** Confirm AC-7 (no contract, lifecycle, authority, OWNERS, renderer, lint, graph, `.claude/CLAUDE.md` or product-code change). Developer guide entry under `developer_guide/eks_briefing/` describing how a curated package was produced. Records: plan, CONTEXT, session log.

## 8. Progress
- 2026-12-01: story and plan prepared. Baseline refusal recorded. Awaiting PR-1 and PR-2.

## 9. Risks
| Risk | Mitigation |
|---|---|
| No responsible person (PR-1) | the plan cannot be approved |
| The README amendment (PR-3) stalls | the pilot cannot place the package; no workaround location |
| No suitable Organisation task (PR-5) | T-6 and T-7 cannot run; the pilot reports "supply demonstrated, value unmeasured" |
| The curator selects wrongly | T-4 human selection review; T-9 independent review |
| The status text is read as approval or authority | the convention's wording; the briefing prints it verbatim |
| K-1 is decided mid-pilot | re-derive the critical set (trigger b) |
| Review overhead exceeds the value | bounded to one review plus one re-check (T-9); record the effort |

## 10. Open questions
- **O-2:** who? (PR-1)
- Which Organisation task, from which PublicDigit story? (PR-5)
- Does the Knowledge Manager concur? (PR-4)

## 11. Next actions
1. **Principal:** name O-2 (a person who has agreed); then approve or return this plan.
2. **On approval:** request PR-3 (the README amendment) and PR-4 (concurrence), and ask the PublicDigit lane for PR-5. Begin with T-1 only.
