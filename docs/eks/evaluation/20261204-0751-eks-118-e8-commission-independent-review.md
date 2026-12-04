# EKS-118 E-8 — commission for the independent reviewer (authorised 2026-12-04)

| | |
|---|---|
| **Status** | **AUTHORISED** by the Principal, 2026-12-04, answering "how should the E-6 audit be done?": "Authorise E-8 with it" (E-8 authorised now; the Principal Reviewer's E-6 audit checklist becomes E-8's evaluation part; E-7 and E-9 not started). |
| **Basis** | plan `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md` §6 E-8 ("Independent read-only review of the package, the process and the evaluation. One review plus at most one focused re-check"); G-2 condition (2); the Principal Reviewer's Part B audit checklist (relayed 2026-12-04), adopted. |
| **Reviewer** | a new Claude Code session **opened by the Principal**. Not the curator (the EKS session), not Session O-430, not the E-6 evaluator, and not launched by any of them. |
| **Prepared by** | the EKS session (the curator). The reviewer reviews the curator's work too; the curator's records are inputs to check, not conclusions. |

## A. Commission text (paste into a new session)

> **You are the E-8 independent reviewer** of the EKS-118 Organisation curation pilot (PublicDigit repository). You did not curate the package, did not implement PBDIGIT-430 and did not write the E-6 evaluation. You review read-only; the Principal holds every decision. One review; at most one focused re-check later, if the Principal asks.
>
> **Plan and protocol:** `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md` (G-2 act and its conditions, §6 E-1 … E-9, §7 evaluation protocol).
>
> **Reading order (independence):** (1) the plan and §7; (2) primary evidence: the package `docs/knowledge/portal/packages/organisation.yaml` (revision 9), the Organisation decision record `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, and the PBDIGIT-430 evidence on branch `organisation/pbdigit430-iana-zone-known` (read with `git show <branch>:<path>` or the worktree `../nrna1-pbdigit430`, read-only): `docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/` (`00-knowledge-needs-log.md`, `01-briefing.md`, `02-briefing-use.md`, `10`–`15`, `SHA256SUMS`) and `git diff e7249a6a4 organisation/pbdigit430-iana-zone-known`; (3) form your own findings; (4) only then read the records: E-3 `docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md` (with its 2026-12-04 addendum), K-1 dossier `docs/eks/evaluation/20261203-2229-eks-118-k1-authority-evidence-dossier.md`, ARB ruling R-104 in `engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md`, E-5 delivery record `docs/eks/evaluation/20261204-0630-eks-118-e5-delivery-record.md`, E-6 report `docs/eks/evaluation/20261204-eks-118-e6-independent-evaluation.md` (`0a943d8d7`), and the commissions in `docs/eks/evaluation/`. Compare and record every disagreement.
>
> **Part 1 — the package.**
> 1. Every critical extract is verbatim in its source row at `reviewed_at_commit` `ad643b0d2` (spot-check at least 10, chosen by you; the deterministic check is `verify_extracts` in `scripts/knowledgeos/governance/engineering_path/`, which you may run read-only).
> 2. Each item's `authority` text matches what its source row states (D-496 closed K-1: each row governs at the status it states). Check D-102 (provisional working direction) and the ARB-marked rows.
> 3. Status and header say "reviewed; index, not authority; display-only (R-104); not approved". Nothing claims approval or raises authority.
> 4. The 40-row scope is unchanged from the approved scope note (plan §13 Annex A).
>
> **Part 2 — the process.** Check the G-2 conditions (1)–(7) against the commits and records: the needs log before the briefing; E-6 evaluator not the curator; scope not widened; D-370/D-380 outside scope; K-1 handled by D-496 (a Principal decision outside the pilot, recorded by the decision record's owner) and not decided by the pilot itself. Note every deviation, including that the E-6 evaluator was launched by O-430 (disclosed, E-6 §13.7).
>
> **Part 3 — the evaluation (E-6 audit).** Independently check the E-6 report against §7 and the primary evidence:
> 1. Reconcile the needs count: earlier reports said 30 log entries, E-6 counts 29 needs. State which entries were counted and why.
> 2. Verify the 15 out-of-scope and 14 in-scope classifications.
> 3. Verify R = 2, A = 1, P = 4, M = 7 and noise = 23 of 30, need by need and item by item.
> 4. Check the strict and generous recall against §7.
> 5. Review the four uncertain scope calls (#1, #2, #11, #25) and the #24 Partial/Ambiguous call.
> 6. Check the treatment of D-421, D-424, D-471 and D-499 against the E-3 outside-scope rule and list.
> 7. Verify the claimed D-452 influence (item → need → reasoning → test, path:line) and the separate treatment of the 11 verification references.
> 8. Assess the limitation that O-430 launched the evaluator.
>
> **Already decided by the Principal (2026-12-04, E-6 §15; do not re-decide, but report any evidence against them):** counts accepted as reported; the "outside scope" mark extends to D-421, D-424, D-471 and D-499; the E-3 list omission recorded in the E-3 addendum; the D-S2 (a) premise noted at PBDIGIT-430 acceptance; needs-log commit times bind.
>
> **Rules:** do not silently change any classification; distinguish verified facts, disagreements, unresolved matters and recommendations; no causal or general effectiveness claim from this one task; cite path:line and commits.
>
> **Deliverable:** one report `docs/eks/evaluation/20261204-eks-118-e8-independent-review.md`: verdict per part (CONFIRMED / CONFIRMED WITH FINDINGS / NOT CONFIRMED); findings with evidence; disagreements with the curator's and the evaluator's records; matters for the Principal.
>
> **Do not:** change code, tests, the package, decisions, the needs log, the E-6 report or any other record; merge, push or deploy; start E-7 or E-9. Commit only your report.

## B. Notes
1. **Why E-8 carries the E-6 audit:** the plan defines E-8 as the review of "the package, the process and the evaluation". A separate E-6 audit followed by E-8 would review the evaluation twice and break G-2 condition (2) (one review, at most one re-check).
2. **Already resolved before this commission (for the reviewer to verify, not to assume):** the 29-versus-30 count is explained in E-6 §10.2 (entry 21 is a timestamp correction, not a need); the §15 matters were decided by the Principal (`2a25877b5`).
3. **The PBDIGIT-430 integration re-check** is a separate product review (a different fresh session), not part of E-8.
