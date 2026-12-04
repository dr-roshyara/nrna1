# EKS-118 E-6 — commission for the independent evaluator (authorised 2026-12-04)

| | |
|---|---|
| **Status** | **AUTHORISED** by the Principal, 2026-12-04: "Authorise E-6". |
| **Basis** | the Principal Reviewer's E-6 commission (relayed 2026-12-04), adapted by the EKS session (the curator) to the plan's confirmed evaluation protocol: `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md` §7 (confirmed by the Principal, P2-4). Where the two differ, §7 governs; differences are listed in §B. |
| **Evaluator** | a new Claude Code session opened by the Principal. Not the curator (the EKS session), not Session O-430 (the implementer). |

## A. Commission text (paste into a new session)

> **You are the E-6 evaluator** of the EKS-118 Organisation pilot. You are independent: you did not curate the Organisation knowledge package and did not implement PBDIGIT-430. The Principal holds every decision; you supply evidence and recommendations.
>
> **Question:** for the one task PBDIGIT-430, did the Organisation package, delivered through the EKS briefing, supply the knowledge the task needed, and was it understood and used? One task: no causal or general claim; raw counts only, no percentages beyond the two recall ratios §7 defines (report them only beside their raw counts), no statistics.
>
> **Read first (the protocol):** `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md` §7 (evaluation protocol; it governs your classes and counts) and the E-5 row.
>
> **Evidence:**
> - branch `organisation/pbdigit430-iana-zone-known` (do not check it out in the main tree; use `git show <branch>:<path>` or the worktree `../nrna1-pbdigit430` read-only): `docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/` (`00-knowledge-needs-log.md`, `01-briefing.md`, `02-briefing-use.md`, `10`–`15`, `SHA256SUMS`), the plan `docs/plans/20261204-0635-pbdigit430-iana-zone-known-plan.md`, the diff `git diff e7249a6a4 organisation/pbdigit430-iana-zone-known`;
> - the package `docs/knowledge/portal/packages/organisation.yaml` (revision 9) and the Organisation decision record `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`;
> - the curator's delivery record `docs/eks/evaluation/20261204-0630-eks-118-e5-delivery-record.md` (facts to verify, not an evaluation) and the E-3 record `docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md` (the "outside-scope" dispositions).
> Verify claims against these files; cite path:line and commits.
>
> **Reading order (independence; added 2026-12-04 on the Principal Reviewer's advice, scope unchanged):** (1) the §7 protocol; (2) the primary evidence: the needs log, the unchanged briefing, the use record, the diff, the package and the source decisions; (3) classify the needs and assess use **on your own**; (4) only then read the curator's delivery record and the E-3 record, compare, and record every disagreement. The plan's E-5 row has accumulated dated annotations; where its wording conflicts, the primary evidence governs.
>
> **Do, per §7:**
> 1. **Needs.** Take every need in the log. Keep the log's marks `task` / `context` / `prior` and before/after briefing. O-430 was **not blind** (the commission named the fix direction; the start-up hook showed D-499): a need already answered before the briefing, or known from context, is not credited to the briefing.
> 2. **Classify each in-scope need into exactly one bucket**: **R** Recalled, **A** Ambiguous (only when unsure between R and a lower class; record why and the candidate class), **P** Partial, **M** Missing. Needs that are not product knowledge (code mechanics, tooling) are **Out of scope**, counted separately. A need answered only by a decision outside the approved 40-row scope is **M, marked "outside scope"** (E-3 decision). Check `R + A + P + M` = in-scope needs.
> 3. **Noise** (§7.4): delivered critical items that match no logged need **and** that you judge irrelevant to the task: report *n of 30*.
> 4. **Use.** For each item O-430 says it used (D-452 and the verification references), verify the chain item → need → reasoning → test/code (path:line). Distinguish confirmation from change. Evaluate the 11 verification references separately from the decision extracts.
> 5. **Missing knowledge by owner.** For D-424, D-471, D-499, R2-3 and the "exact-text rule": state what each is (read its source) and whether it is product knowledge (PKS), a general engineering rule (EKS) or a knowledge-integrity rule (KnowledgeOS), or an authorisation for this task. Do not recommend adding anything to the package by default.
> 6. **Delivery format.** The Markdown briefing does not print `exclusion_basis`, the `residuals` list, `criticality_depends_on` or `conflicts_note` (delivery record §4). Judge whether any of these would have answered a logged need; report it as evidence, not as a fix.
> 7. **Observation.** The observation line says `"agent_use": "not observed"`. State what the existing mechanisms (the observation, `engineering/verification/observations/outcomes.jsonl`) can and cannot record about use; propose no second observer.
> 8. **E-5 criteria.** Two of five were met only partly (delivery record §6). Say whether that affects the validity of this evaluation.
> 9. **Limitations:** one small task; not blind; evaluator judgement; possible influence of the briefing on needs logged after it; same model family as curator and implementer.
>
> **Deliverable:** one report `docs/eks/evaluation/20261204-eks-118-e6-independent-evaluation.md`: executive conclusion; method; the needs table (each need, its marks, its bucket, the matching item, the reason); raw counts (in-scope needs, R, A, P, M, out of scope, noise n of 30) with strict and generous recall beside them; use assessment; delivery-format and observation findings; ownership of missing knowledge; limitations; recommendations; matters for the Principal. Separate facts, interpretations and recommendations.
>
> **Do not:** change code, tests, the package, decisions, the needs log or other records; merge, push or deploy; start E-7, E-8 or E-9. Commit only your report.

## B. Differences from the Principal Reviewer's text (and why)
1. **Classes:** the Reviewer's per-need classes were Recalled / Partial / Missing / Noise. §7 (confirmed, P2-4) has R / A / P / M per need, "Out of scope" separately, and **noise per delivered critical item**, not per need. Kept §7.
2. **Recall figures:** the Reviewer said raw counts only; §7 defines strict and generous recall shown beside raw counts. Kept §7, with the counts always beside them.
3. **`agent_use: "not observed"`** is not a mismatch: the observer records preparation and delivery only, and the briefing's contribution record says it "is not evidence that it was read, understood, followed, implemented or effective". The question is what the existing outcome mechanism can add, which item 7 asks.
4. **The PBDIGIT-430 technical review** (diff, tests, PHP runtime assumption) is a separate product review, not part of E-6.
