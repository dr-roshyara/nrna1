# EKS-118 — CAP-03 Knowledge curation: the Organisation pilot

- **Raised:** 2026-12-01.
- **Source:**
  - EKS-99 Q1 decision document revision 3.1 (`fe6188003`), §15 (the pilot) and §23 (AC-1 … AC-7);
  - the Principal's Group A decisions recorded in EKS-99 (`a307bf5c6`);
  - **D-Q1-8:** "Authorise D-Q1-8 — preparation of the CAP-03 pilot story and plan" (Principal, 2026-12-01).
- **Class:** pilot (knowledge curation; documents and one product-owned knowledge package). Risk tier **R0** for the intended paths (classifier output in the plan).
- **Plan:** `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md`.
- **Status (2026-12-04, latest):** E-4 done (ARB act R-104, display-only); **E-5 executed** (PBDIGIT-430, briefing `4ce54c93…`, exit 0; 3 of 5 criteria met, 2 partly; delivery record `docs/eks/evaluation/20261204-0630-eks-118-e5-delivery-record.md`); **E-6 executed** (`0a943d8d7`): in-scope 14, R 2 · A 1 · P 4 · M 7 (6 outside scope), noise 23 of 30; low recall attributed to the selection rule (G-3). §15 matters decided by the Principal (all as recommended; the E-3 list omission recorded in an E-3 addendum); **E-8 executed** (`a3d9c87fa`; CONFIRMED WITH FINDINGS ×3; E-6 totals reproduced); its matters decided 2026-12-05 (package revision 10, text-only; R-104 note; plan annotations); G-3 read-only diagnosis done; E-7 and E-9 not started.
- **Status (2026-12-03, E-3; superseded by the line above):** **E-3 decisions COMPLETE and APPLIED** (the Principal: "Apply (Recommended)"): 29 critical items decided in 6 batches (18 needed extract changes), the 11 by-reference items reviewed (D-102 promoted to critical; 5 exclusion bases corrected), the 9 outside-scope items dispositioned (7 Missing marked outside scope, 2 adequately handled); package re-pinned to `590d20a75`, 81/81 VERBATIM, 30 of 40 critical, status still `discovery`. **K-1 DECIDED (2026-12-03): each row at its own status** (dossier `docs/eks/evaluation/20261203-2229-eks-118-k1-authority-evidence-dossier.md`); recorded as D-496 by Session A (`ad643b0d2`); package revision 9 APPLIED (K-1 closed; criticality separated from authority; D-102 a working direction; 81/81 VERBATIM). **E-3 DONE, `status: reviewed`; E-4 DONE (ARB ruling R-104, display-only).** **E-5 EXECUTED (2026-12-04):** briefing `4ce54c93…` delivered to Session O-430 after its needs log (record `docs/eks/evaluation/20261204-0630-eks-118-e5-delivery-record.md`). Next decision: E-6 (evaluator not the curator).
- **Status (2026-12-03, E-3, earlier; superseded by the line above):** **E-3 IN PROGRESS: batches 1–4 decided** (batch 3 diff confirmed; batch 4 "Approve all": D-354, D-371, D-372, D-373 extracts corrected, D-369 partial accepted); batch 4 diff saved, 76/76 VERBATIM, awaiting confirmation; 9 critical items (D-374 … D-426), 11 by-reference and 9 outside-scope dispositions remain; 13 of 20 reviewed items needed extract changes. Package unchanged; E-4 … E-9 not authorised; K-1 carried.
  *Superseded:* **E-3 IN PROGRESS: batches 1–3 decided by the Principal** (batch 3, 2026-12-03: "Approve all"; D-103, D-148, D-233, D-280 extracts corrected, D-288 yes, D-420 recorded outside scope, G-1 corrected); batch 3 diff saved, 72/72 VERBATIM, awaiting the Principal's confirmation; 14 critical items, 11 by-reference rows and 9 outside-scope dispositions remain. Package unchanged (`082b0ec9…`); E-4 … E-9 not authorised; K-1 carried. Record: `docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md`.
  *Superseded:* **Status (2026-12-02, E-2):** **E-1 and E-2 DONE; STOPPED before E-3** (the Principal's selection review). Candidate package `docs/knowledge/portal/packages/organisation.yaml` (discovery; 29 of 40 critical; 68/68 verbatim; briefing delivers).
  *Superseded (G-2):* **G-2 PASSED — E-1 and E-2 authorised only; mandatory stop before E-3.** K-1 not decided; scope fixed at 40 rows; no PBDIGIT-430 implementation.
  *Superseded (2026-12-02, final):* PLAN APPROVED (G-1); P3-1 … P3-3 DONE; G-2 presented, not passed.
  *Superseded (2026-12-02, latest):* **PLAN APPROVED (G-1); P3-1 and P3-2 DONE**; P3-3 outstanding.
  *Superseded (2026-12-02, later):* **PLAN APPROVED (G-1 passed)**. Phase 3 prerequisites P3-1 … P3-3 requested (plan §14 Annex B), none done. G-2 not passed; execution and package creation not authorised; K-1 not decided.
  *Superseded (2026-12-02):* **P2-1 … P2-4 ALL RECORDED** (O-2: the Principal; scope note approved as drafted, P2-3; evaluation protocol confirmed). **Gate G-1 (plan approval) awaits the Principal's separate decision.** Execution not authorised; K-1 not decided.
  *Superseded (2026-12-01, late):* **O-2 NAMED (the Principal); scope note DRAFTED** (plan §13 Annex A, 40 decisions selected by code citation), awaiting approval (P2-3). Then gate G-1 (plan approval). Execution not authorised.
  *Superseded:* **PLAN CORRECTED (correction round 1, F-1 … F-6); returned to the Principal for review; NOT APPROVED. On hold: O-2 is OPEN** (Principal: "O-2 open · start Group B").

  | Authority | Status |
  |---|---|
  | Prepare story and plan (D-Q1-8) | authorised and completed |
  | Approve the plan | pending; blocked by gate G-1 (O-2, scope note, evaluation protocol) |
  | Execute the pilot | not authorised; needs G-1 and G-2 (README amendment, Knowledge Manager concurrence, a PublicDigit task story) |
  | Create the Organisation package | not authorised |

  R0 (classifier) is a risk classification only; it confers none of the above.

## Problem (evidence)
- **[V]** A briefing for Organisation code is refused, so no product knowledge reaches Organisation work.
  - Briefing `65779c2fe5044e3e88c51c94df92c9f4`, path `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php`, at commit `a307bf5c6`.
  - Exit 1: `MISSING_PACKAGE` — "no knowledge package for context 'organisation'".
- **[V]** The supply side of the existing capability CAP-03 has never operated (BASELINE-002: "not built"). Audit root cause RC-D.

## Business need
Show, once and bounded, that the adopted CAP-03 operating model (D-Q1-3) can supply reviewed product knowledge for one bounded context. Then judge, on evidence, whether it is worth extending. Content belongs to the product (PKS, R-101). EKS supplies the method and the checks (R-102).

## Acceptance (revision 3.1 §23, unchanged)
AC-1 … AC-7, as written in revision 3.1 §23. They are restated in the plan's checklist.

## Exclusions
- package promotion to `approved`;
- package-level authority;
- contract, lifecycle, OWNERS or software changes;
- migration of the Membership pilot;
- other contexts;
- trigger automation;
- product implementation. The Organisation task comes from a **separate PublicDigit product story**.

## Ownership
| Role | Who |
|---|---|
| Package content | the product (PKS) |
| Responsible person | **O-2: the Principal** (2026-12-01, "O-2: me"). *Superseded:* not yet named |
| Act | ARB / Chief Architect, recorded in the ARB rulings log (D-Q1-6) |
| Method, checks, delivery | EKS |
