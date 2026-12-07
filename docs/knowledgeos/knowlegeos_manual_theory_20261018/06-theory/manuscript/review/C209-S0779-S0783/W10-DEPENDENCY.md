# C209 (S0779–S0783): W10 dependency record

*2026-12-06 (UTC). Written before any source of the window was started. Rulebook v1.7; X-7 continues (Principal, 2026-12-05T18:17:21Z, Q3), with a series break recorded at C206 (2026-12-05T20:00:22Z). The consolidation interval for the span after S0754 is 30 (`review/CONSOLIDATION-INTERVAL.tsv`). The Professor: session nrna1-12, the same session as C207 and C208, kept across windows until the first settled window after 100 sources read (counted from S0763: 16 before this window, 21 after it), earlier at its own choice with a handover. C208 is settled: `C208-S0774-S0778/SETTLEMENT.md` (head "Status: settled") and the GE's confirmation against HEAD in a clean export (the GE's message, 2026-12-06; the commit `699cfb8a5` taken from the commit's own output, not from git history). No window is in review, so no W9 overlap. The GE for this window: session nrna1-ba; the scope sent before any reading and confirmed by the GE (its own `close_source.py --window … --x7`, WITHIN, exit 0).*

**What the assessment rests on.** Titles and sizes only, from `CORPUS-ALLOWED.tsv` (rows 1822–1826) and `close_source.py --window S0779,S0780,S0781,S0782,S0783 --x7` (WITHIN: 5 sources, 3,998 lines); none on `EXCLUDED-CORPUS.tsv` (the GE's check; not opened by this Professor); next in order after S0778 by `close_source.py --position` (09:53:10Z; gate 22 of 30).
- S0779 `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-173337_review-comparison-should-compare-propositions-first.md` (796 lines);
- S0780 `…/20260826-173318_question-4a-what-exactly-is-an-epistemic-state.md` (479);
- S0781 `…/20260826-173435_question-5-updating-and-preserving-assertions.md` (1,291);
- S0782 `…/20260826-173537_review-an-update-does-not-necessarily-create-a-new-assertion.md` (737);
- S0783 `…/20260826-173853_question-6-what-is-a-knowledge-state.md` (695 by the tool; `wc -l` 694, no final newline).

**Window size (§3 under X-7).** Five sources, 3,998 lines; with S0784 (2,142) 6,140, over the cap (`close_source.py`, exit 1; the GE's rerun the same). The window ends at S0783. One conversation folder, in index order. No added source is planned. **Gate:** 22 of 30 before this window; 27 of 30 after it; the consolidation interval is close. **Order:** S0780's filename stamp (173318) is earlier than S0779's (173337); the index order is kept (the GE noted it). S0780's title repeats S0778's second part ("Question 4A — What exactly is an Epistemic State?", S0778 L430): a copy or near-copy is possible, to be settled by K9 and `diff` at the draft and counted once if so.

**Forecast (titles only):** a review holding that comparison should compare propositions first (S0779); Question 4A, the epistemic state (S0780); Question 5, updating and preserving assertions (S0781); a review holding that an update does not necessarily create a new assertion (S0782); Question 6, what a knowledge state is (S0783). Likely to bear on §8.202 (comparison, the epistemic state's components, K_t = 𝓔_t(𝓐_t), stored state), §8.201 (s = (d, v, σ, e, τ)), §8.199 C4, §8.200 C2 (the order on knowledge states), §8.134 C1 (the fold; stored state a divergence), §8.125 C1, §8.137 C2, §8.136 C2, §8.189 (C1 coverage, C4 conflict kept for an act), the book's supersession and preservation (homes to be found through the index and the register when a claim needs them, not forecast here), T8-15, T8-16.

| Item | C209 | Reason |
|---|---|---|
| §8.180–§8.194 (consolidated S0685–S0723); §8.195–§8.198 (consolidated S0724–S0754) | **bears on** | the same conversation; cited as settled |
| §8.199 (C205), §8.200 (C206), §8.201 (C207), §8.202 (C208, settled `699cfb8a5`, the GE's confirmation) | **bears on** | the windows directly before; cited as settled, not edited |
| T8-07 to T8-16; T9-15; T5-08; §10.2 G7 | **may be reached** | input only |
| E9, E10 (§2.8.8; CON-0082, CON-0083, provisional) | **may be reached** | input only; not regraded; E10 cited with its status (carry item 17) |
| The open fork of the semantic interpreter (THEORY-MAP, open forks) | **may be reached** | input only; the fork not decided |
| C204 §10 point 1 (§8.198 C3 and the product order), with the Principal | **independent of drafting** | §8.198 cited as settled and not edited |
| HANDOVER-S0768 §2 items 1–4, with the Principal | independent | concern C206's records, the check report's CC form and access deviations; CC flags of this window dispositioned flag by flag, the Principal's answer not prejudged |
| C208's open points for the GE (the deviations in C208 SETTLEMENT §7, V1's own included; V1's three observations without a fix) | independent | concern C208's records; T8-15's wording (V1's observation) is the consolidation's |
| The GE's extension of the X-7 check's session list to C205 onward | independent | a check for the consolidation's measurement sheet; changes no rule the draft relies on |
| CARRY-TO-S0755-ONWARD items 1–18 | independent of drafting | the next consolidation's; item 14 at every citation of §8.143 C1; item 17 at every citation of E10 |
| The consolidation's S-18 and S-27 | **may be reached** | input only |
| X-6 role extracts | independent | not used in a live window |

**Lessons carried from C208 (W1's and V1's findings, the GE's scope check):** a home's condition carried at the header, title, index and map, not only in the body ("only if it confers standing"; "for counting content, with no counterpart within D"); a home cited for what it holds, not for an adjacent idea (the route of knowing against confidence; candidates of dimensions against candidates of propositions); "the line records" where the line, not the book, holds a thing; a body sentence under an "in direction" header written "in direction", never as identity; every line reference checked by `grep -n` or `sed -n` before it is written, a check-run note included; a before-copy of every file before its first settlement edit, TODO and the change log included; status lines before verification in the form "drafted; reviewed W1; settlement edits applied, awaiting verifier V1", with no "settled" and with working practice (1) cited with its time; section filenames only from the index; settlement check runs to a new `--out`; the W1 report saved as `REVIEW-REPORT-W1.md`.

**Before this record (for the GE; not ruled on).** `wc -l` was run on the literal paths of S0779–S0784 to size the scope (line counts only, no content), and `CORPUS-ALLOWED.tsv` rows 1822–1830 read by row number for paths; S0784 is beyond the window. The GE recorded both, no ruling.

**Result:** reading may begin (S0779 next).
