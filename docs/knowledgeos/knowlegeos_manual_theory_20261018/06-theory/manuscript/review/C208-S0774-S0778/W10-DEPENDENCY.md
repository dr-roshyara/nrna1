# C208 (S0774–S0778): W10 dependency record

*2026-12-06 (UTC). Written before any source of the window was started. Rulebook v1.7; X-7 continues (Principal, 2026-12-05T18:17:21Z, Q3), with a series break recorded at C206 (2026-12-05T20:00:22Z). The consolidation interval for the span after S0754 is 30 (`review/CONSOLIDATION-INTERVAL.tsv`). The Professor: session nrna1-12, the same session as C207, kept across windows until the first settled window after 100 sources read (counted from S0763: 11 before this window, 16 after it), earlier at its own choice with a handover. C207 is settled: `C207-S0768-S0773/SETTLEMENT.md` (head "Status: settled") and the GE's confirmation against HEAD in a clean export (the GE's message, 2026-12-06; the commit `62d842285` taken from the commit's own output, not from git history). No window is in review, so no W9 overlap. The GE for this window: session nrna1-ba; the scope sent before any reading and confirmed by the GE (its own `close_source.py --window … --x7`, WITHIN).*

**What the assessment rests on.** Titles and sizes only, from `CORPUS-ALLOWED.tsv` (rows 1817–1821) and `close_source.py --window S0774,S0775,S0776,S0777,S0778 --x7` (WITHIN: 5 sources, 5,981 lines); none on `EXCLUDED-CORPUS.tsv` (the GE's check; not opened by this Professor); next in order after S0773 by `close_source.py --position` (05:23:38Z; gate 17 of 30).
- S0774 `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-172247_mathematical-review-of-the-knowledgeos-model.md` (988 lines);
- S0775 `…/20260826-172732_the-knowledgeos-knowledge-atom.md` (1,821);
- S0776 `…/20260826-172933_question-4-evidence-and-epistemic-state-transition.md` (1,165);
- S0777 `…/20260826-173048_question-5-comparing-and-challenging-assertions.md` (1,099);
- S0778 `…/20260826-173211_question-5-comparing-and-challenging-assertions-v2.md` (908).

**Window size (§3 under X-7).** Five sources, 5,981 lines; with S0779 (796) 6,777, over the cap (`close_source.py`, exit 1; the GE's rerun the same). The window ends at S0778. One conversation folder, in index order. No added source is planned. **Gate:** 17 of 30 before this window; 22 of 30 after it. S0778's filename marks it as a "-v2" of S0777: a copy or near-copy is possible, to be settled by K9 at the draft and counted once if so.

**Forecast (titles only):** a mathematical review of the KnowledgeOS model (S0774); the KnowledgeOS knowledge atom (S0775); evidence and epistemic state transition (S0776); comparing and challenging assertions, twice (S0777, S0778). Likely to bear on §8.201 (the statement s = (d, v, σ, e, τ), its status, evidence and time; Dimension ≠ Statement ≠ Value), §8.199 C4 (σ, CandidateDimension ≠ KnownDimension), §8.200, §8.192, §8.189 C4 (conflict kept for an act), §8.35 C4 (content conflicts), §5.4 (the operator; "detects, never decides"), the book's states of a determination (§8.14 C3; CON-0214 (b), CON-0156), T8-13, T8-15; the homes for an atom of knowledge and for an assertion to be found through the index and the register when a claim needs them, not forecast here.

| Item | C208 | Reason |
|---|---|---|
| §8.180–§8.194 (consolidated S0685–S0723); §8.195–§8.198 (consolidated S0724–S0754) | **bears on** | the same conversation; cited as settled |
| §8.199 (C205), §8.200 (C206), §8.201 (C207, settled `62d842285`, the GE's confirmation) | **bears on** | the windows directly before; cited as settled, not edited |
| T8-07 to T8-15; T9-15; T5-08 | **may be reached** | input only |
| E9, E10 (§2.8.8; CON-0082, CON-0083, provisional) | **may be reached** | input only; not regraded; E10 cited with its status (carry item 17) |
| The open fork of the semantic interpreter (THEORY-MAP, open forks; annotated at C207) | **may be reached** | input only; the fork not decided |
| C204 §10 point 1 (§8.198 C3 and the product order), with the Principal | **independent of drafting** | §8.198 cited as settled and not edited |
| HANDOVER-S0768 §2 items 1–4, with the Principal | independent | concern C206's records, the check report's CC form and access deviations; CC flags of this window dispositioned flag by flag, the Principal's answer not prejudged |
| C207's open points for the GE (V1's "rule (A)" point; the deviations and tool observations in C207 SETTLEMENT §7) | independent | concern C207's records; none changes a definition, method rule or theory the draft relies on |
| CARRY-TO-S0755-ONWARD items 1–18 | independent of drafting | the next consolidation's; item 14 at every citation of §8.143 C1; item 17 at every citation of E10 |
| The consolidation's S-18 and S-27 | **may be reached** | input only |
| X-6 role extracts | independent | not used in a live window |

**Lessons carried from C207 (V1's fixes):** a line reference checked by `grep -n` before it is written; a home's condition ("under its stated reading", "if") carried with every restatement of it; a home cited by its own objects, not by a paraphrase of them; "only" written only where the source excludes every other case; the change-log row's bounds in STAGE-EVENTS stated for every file; settlement check runs written to a new `--out` file, never to `CHECK-REPORT.md`; the W1 report saved as `REVIEW-REPORT-W1.md`.

**Before this record (for the GE; not ruled on).** `wc -l` was run on the literal paths of S0774–S0781 to size the scope (line counts only, no content); S0779–S0781 are beyond the window.

**Result:** reading may begin (S0774 next).
