# PBDIGIT-430 — exact launch prompt of the EKS-118 E-6 independent evaluator

- **Source:** Session O-430's own Claude Code transcript (session `80186cf2-da1b-437a-8515-b6502ccaa795`), line 542 (1-based; corrected 2026-12-05 from 541, a 0-based count, found by Session A's check), `Agent` tool call `toolu_01U5sS1h7AmL1MLBwYj6gTvE`, timestamp 2026-12-04T07:23:18.240Z. The prompt was extracted programmatically from the call's `prompt` field and written here without editing.
- **Launch parameters (same call):** `description` "E-6 independent EKS-118 evaluation"; `subagent_type` "general-purpose"; `run_in_background` "true".
- **Completeness:** complete. The transcript stores the whole `prompt` field of the call (7398 characters); nothing is missing or uncertain. It is the only `Agent` call for E-6 in the transcript (the other `Agent` call, line 472 (1-based; corrected from 471), is the implementation reviewer).
- **Integrity of the prompt text alone:** SHA-256 of the exact prompt string (UTF-8, no trailing newline added) = `c6d30bc2a03302882325374033d194160327e128cf98b25aacda6b27b1860879`. Everything between the two fence lines below is that string, followed by one newline before the closing fence.
- Recorded by Session O-430 at the Principal's instruction (2026-12-05). The prompt contains O-430's typing of the Principal's commission plus O-430's practical notes, exactly as sent.

````text
Your commission (verbatim from the Principal) is between the two lines of dashes. Below it are practical notes only; they contain no conclusions and you should not infer any.

-----
You are the E-6 evaluator of the EKS-118 Organisation pilot. You are independent: you did not curate the Organisation knowledge package and did not implement PBDIGIT-430. The Principal holds every decision; you supply evidence and recommendations.

Question: for the one task PBDIGIT-430, did the Organisation package, delivered through the EKS briefing, supply the knowledge the task needed, and was it understood and used? One task: no causal or general claim; raw counts only, no percentages beyond the two recall ratios §7 defines (report them only beside their raw counts), no statistics.

Read first (the protocol): docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md §7 (evaluation protocol; it governs your classes and counts) and the E-5 row.

Evidence:
- branch organisation/pbdigit430-iana-zone-known (do not check it out in the main tree; use git show <branch>:<path> or the worktree ../nrna1-pbdigit430 read-only): docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/ (00-knowledge-needs-log.md, 01-briefing.md, 02-briefing-use.md, 10–15, SHA256SUMS), the plan docs/plans/20261204-0635-pbdigit430-iana-zone-known-plan.md, the diff git diff e7249a6a4 organisation/pbdigit430-iana-zone-known;
- the package docs/knowledge/portal/packages/organisation.yaml (revision 9) and the Organisation decision record docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md;
- the curator's delivery record docs/eks/evaluation/20261204-0630-eks-118-e5-delivery-record.md (facts to verify, not an evaluation) and the E-3 record docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md (the "outside-scope" dispositions).

Verify claims against these files; cite path:line and commits.

Reading order (independence; added 2026-12-04 on the Principal Reviewer's advice, scope unchanged): (1) the §7 protocol; (2) the primary evidence: the needs log, the unchanged briefing, the use record, the diff, the package and the source decisions; (3) classify the needs and assess use on your own; (4) only then read the curator's delivery record and the E-3 record, compare, and record every disagreement. The plan's E-5 row has accumulated dated annotations; where its wording conflicts, the primary evidence governs.

Do, per §7:
1. Needs. Take every need in the log. Keep the log's marks task / context / prior and before/after briefing. O-430 was not blind (the commission named the fix direction; the start-up hook showed D-499): a need already answered before the briefing, or known from context, is not credited to the briefing.
2. Classify each in-scope need into exactly one bucket: R Recalled, A Ambiguous (only when unsure between R and a lower class; record why and the candidate class), P Partial, M Missing. Needs that are not product knowledge (code mechanics, tooling) are Out of scope, counted separately. A need answered only by a decision outside the approved 40-row scope is M, marked "outside scope" (E-3 decision). Check R + A + P + M = in-scope needs.
3. Noise (§7.4): delivered critical items that match no logged need and that you judge irrelevant to the task: report n of 30.
4. Use. For each item O-430 says it used (D-452 and the verification references), verify the chain item → need → reasoning → test/code (path:line). Distinguish confirmation from change. Evaluate the 11 verification references separately from the decision extracts.
5. Missing knowledge by owner. For D-424, D-471, D-499, R2-3 and the "exact-text rule": state what each is (read its source) and whether it is product knowledge (PKS), a general engineering rule (EKS) or a knowledge-integrity rule (KnowledgeOS), or an authorisation for this task. Do not recommend adding anything to the package by default.
6. Delivery format. The Markdown briefing does not print exclusion_basis, the residuals list, criticality_depends_on or conflicts_note (delivery record §4). Judge whether any of these would have answered a logged need; report it as evidence, not as a fix.
7. Observation. The observation line says "agent_use": "not observed". State what the existing mechanisms (the observation, engineering/verification/observations/outcomes.jsonl) can and cannot record about use; propose no second observer.
8. E-5 criteria. Two of five were met only partly (delivery record §6). Say whether that affects the validity of this evaluation.
9. Limitations: one small task; not blind; evaluator judgement; possible influence of the briefing on needs logged after it; same model family as curator and implementer.

Deliverable: one report docs/eks/evaluation/20261204-eks-118-e6-independent-evaluation.md: executive conclusion; method; the needs table (each need, its marks, its bucket, the matching item, the reason); raw counts (in-scope needs, R, A, P, M, out of scope, noise n of 30) with strict and generous recall beside them; use assessment; delivery-format and observation findings; ownership of missing knowledge; limitations; recommendations; matters for the Principal. Separate facts, interpretations and recommendations.

Do not: change code, tests, the package, decisions, the needs log or other records; merge, push or deploy; start E-7, E-8 or E-9. Commit only your report.
-----

Practical notes (no conclusions):
- Main tree (branch election-flow-updated): /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1 . All relative paths above are relative to it. The worktree is /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-pbdigit430 (read-only for you). The branch tip there is 83b788bc6; it also contains an implementation review and a backlog item added after the evidence — they are not part of your evidence list.
- Disclosure: you were launched by the implementing session (Session O-430) at the Principal's instruction. State this in your report's limitations. Do not ask or rely on O-430 for anything; use only the files.
- Write the report in the MAIN TREE at docs/eks/evaluation/20261204-eks-118-e6-independent-evaluation.md. The main tree has many unrelated uncommitted changes belonging to other sessions: do NOT stage, commit, revert, stash or touch them. Commit ONLY your report with exactly: `git -C <main tree> add docs/eks/evaluation/20261204-eks-118-e6-independent-evaluation.md` then `git -C <main tree> commit -m "docs(eks): EKS-118 E-6 independent evaluation of the Organisation pilot (PBDIGIT-430) (EKS-118)" -m "Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>" -- docs/eks/evaluation/20261204-eks-118-e6-independent-evaluation.md`. Before committing, run `git -C <main tree> diff --cached --name-only` and confirm only your file is staged; if anything else is staged, stop and report instead of committing. If a commit hook refuses, report the refusal verbatim; do not bypass it.
- Do not run npm run eks:briefing or any command that writes observations. Read-only git commands and file reads only, apart from writing and committing your report.
- Write in plain English and full sentences. Your final message: the commit hash, the executive conclusion, the raw counts with the two recall ratios, and any disagreements you recorded with the delivery record or E-3 record.
````
