# Governance Engineer session handover after C199's settlement (2026-12-04)

*Per the Principal's decision 2026-12-04T07:29:14Z (`d5b8dff37`): a fresh session per settled window, handover first. Written by the GE session that ends here; the next GE session reads this first.*

## Role and standing rules (pointers, not restatements)
- **The GE** prepares, checks, commissions, recommends and records; it never authors book theory and never verifies. The Professor owns the research. The user is the Principal; decisions are asked via a question and recorded **verbatim with the real UTC time** (from the session transcript, the tool result containing "have been answered") in `03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md`, each with a check written and committed **before** the record (RED, then GREEN).
- Labels [V]/[I]/[U]; business language; copy-ready texts as blockquotes; every reply ends "EKS: no help in this step."; "next step / who acts" answered with a table; disagreements stated before acting.
- Commits: `docs(knowledgeos): … (no story applies)` plus the Co-Authored-By trailer; stage only own files by name; in shared files (session log, index, map) stage only own lines (`git hash-object -w` + `git update-index --cacheinfo`). Never `rm -rf`, never rewrite history, no automated replace on book text. Nothing from the corpus or book to any outside service.
- **Direct line** (07:15:22Z, `16d68bae1`): the GE messages the Professor's session directly for routine items; decisions go to the Principal; each message sent is logged with its time in `.claude/sessions/YYYY-MM-DD.md`.
- **Standing default** (07:15:22Z): after V2, if nothing is not faithful, V2 gives exact wording for every in-part row, and the Professor accepts it, the Professor applies it; the GE string-checks first (check written before the fixes); then the commit. Anything else goes to the Principal.
- **Rulebook v1.6** in force and frozen; the v1.7 candidates (V17-01 to V17-16) wait for the S0723 consolidation (`03-methodology/RULEBOOK-v1.7-CANDIDATES.md`).

## Window pipeline (per window, the GE's steps)
Settlement handed over → `checks/check_settlement_scope.py <folder> <section> <findings>` → V1 commission (`VERIFIER-COMMISSION-V1.md`, pattern: C199's `c55d85100`) → V1 runs as a background `kos-lane-reviewer` agent → save its SubagentHandback message verbatim as `VERIFIER-REPORT-V1.md` + `SHA256-VERIFIER-V1.txt` (subject carries no outcome) → send to the Professor → corrections → GE string check (pattern `checks/check_c199_v1_corrections.py`) → V2 commission (pattern `a783d9cb0`) → save V2 → GE string check written before the fixes (pattern `checks/check_c199_v2_strings.py`) → settled-status check written before the lines (pattern `checks/check_c199_settled_status.py`) → the Professor commits.

## State at handover
- **C199 settled** `8a8842408` (V1 `32699c082`: 51/19/0; V2 `242ecc301`: 29/4/0; standing default). The Professor's handover: `review/SESSION-HANDOVER-PROFESSOR-20261204-C199.md` (`559bcf313`), with C200's recheck items 1–7. The Professor's old session (nrna1-f0) has stopped; its fresh session will send its name.
- **C200** (S0721, S0723; S0722 an exact duplicate of S0721, counted once): drafted, not committed; next for the Professor: W9 recheck against the settled §8.193, then step 1. Its settlement is the GE's next scope check (section 8.194).
- **After C200:** the S0723 consolidation (gate 25 of 25), with the v1.7 agenda (V17-08 one home per claim; cost levers V17-12 to V17-15), the derivation-chain turn and the evidence notes below.
- **Evidence notes for S0723:** `03-methodology/ANALYSIS-TIME-PER-STAGE-C194-C199-20261204.md` (time and tokens per span; check `check_time_per_stage_note.py --transcripts <local folder>`); `03-methodology/BASELINE-COST-QUALITY-C194-C198-20261204.md` (the baseline to judge fresh sessions: compare from the C200 cycle on; check `check_cost_quality_baseline.py --transcripts <local folder>`). The local session-record folder is never committed.

## Decisions of 2026-12-04 (all in the decision record)
06:17:30Z citation tool refuses unreadable input; time note · 06:30:44Z C198 option A · 07:15:22Z direct line; standing default · 07:29:14Z fresh sessions; cost levers on S0723 · 07:36:55Z S0689, S0690, S0701, S0702, S0714 counted once, S0705 excluded from reading, excluded lists not banned (the Professor may check, recording source, lines, reason in WINDOW-NOTES) · 07:39:38Z S0722 counted once · 07:48:44Z tooling instruction recorded; tests for the three new tools before use (done: `29993fffd`, 20 cases; run `python3 -I tmp/tools/test_lane_cost_tools.py <scratch dir>`).

## Open items for the GE
1. **List files** (`INCLUDED-CORPUS.tsv`, `EXCLUDED-CORPUS.tsv`, `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`) do not yet reflect 07:36:55Z and 07:39:38Z; change them test-first after checking which tools read them (`close_source.py`, `corpus_filter.py`, window checks). Not urgent: the duplicates are not read.
2. **V17-16** (`window_checks.py --sources` silent accept): a test-first fix needs the Principal's authorisation; offer it.
3. **Cost comparison** from the C200 cycle on against the baseline (three windows); report to the Principal on a warning.
4. **A6** (high/normal severity boundary) still open for the Principal.

## Files to read first
This file · `.claude/CONTEXT.md` (lane's CURRENT entry) · `.claude/sessions/2026-12-04.md` (GE lines) · the decision record's addenda of 2026-12-04 · `03-methodology/RULEBOOK-v1.7-CANDIDATES.md` · the Professor's handover `review/SESSION-HANDOVER-PROFESSOR-20261204-C199.md`.
