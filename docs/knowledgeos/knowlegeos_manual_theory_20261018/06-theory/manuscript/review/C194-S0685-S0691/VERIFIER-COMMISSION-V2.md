# Window C194 (S0685–S0688, S0691): second settlement verifier V2, corrected edits E-25 to E-29 (commission)

*2026-12-03. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force since 2026-12-03T11:46:11Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification** (L116–L120), its second paragraph: "The same text applies to a second verifier of a corrected edit; there is no third." Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify. All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor, reviewer W1, and the first verifier V1, part of whose proposed wording E-25 adopts), and not a reviewer of the scope being settled (reviewer W1). You are a fresh session, not V1. If any of these is not true, say so and stop. **You do not open V1's report** (`VERIFIER-REPORT-V1.md`): you judge the corrected text against its sources and homes, not against V1's view.

## Scope: only these
The change record's rows **E-25, E-26, E-27, E-28 and E-29** (SETTLEMENT.md §2). Edits E-01 to E-24 are outside your scope except as the text a correction replaces.

## Files you may open: only these
1. `06-theory/manuscript/review/C194-S0685-S0691/SETTLEMENT.md` (whole; you judge only rows E-25 to E-29) and `SETTLEMENT-DIFF.txt` in the same folder (the diff after V1 and the change-log row); `CHECK-REPORT-CORRECTIONS.md` in the same folder.
2. **The settled text the corrections changed:** `06-theory/manuscript/chapter_08/08.188-an-ideal-state-as-a-reference-for-comparison-an-infinite-ideal-under-three-readings-and-an-unknown-dimension-kept-from-an-unknown-value.md` (whole); `06-theory/manuscript/chapter_08/08.00-index.md` row 203; `06-theory/THEORY-MAP.md` line 362; `06-theory/manuscript/chapter_08/08.99-change-log.md`, its last row (settlement C194) only; `06-theory/manuscript/chapter_08/TODO.md` row T8-12 (line 22), an R3 location of C1/C2.
3. **Sources**, located only through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives): S0687 (for E-25), S0685 (for E-27 and E-28), and any other source a row E-25 to E-29 cites by line.
4. **Homes** named in those rows, each by its own path: §8.183 (`06-theory/manuscript/chapter_08/08.183-a-knowledge-qualification-framework-and-four-replies-an-ideal-state-that-excludes-error-justification-kept-from-evidence-and-a-closure-over-contradictory-facts.md`), §8.14 (`06-theory/manuscript/chapter_08/08.14-a-historical-claim-is-not-falsified-by-later-acts.md`), the register's CON-0214 row (`06-theory/CONCEPT-REGISTER.tsv`, fixed-string search "CON-0214"), and `03-methodology/RULEBOOK-v1.6.md` §2 step 3 and §2.3a (L105–L111) only. Another home only if a row E-25 to E-29 cites it; find its filename through `08.00-index.md` by fixed-string search.

Never: `VERIFIER-REPORT-V1.md`; `00-access/`; `02-FILES.jsonl`; `STEP1-INVENTORY-W1.md`, the C194 briefs, any other review folder; any corpus file not reached through `CORPUS-ALLOWED.tsv`; git history of any kind. **No globs, no recursive search, no directory listing** over corpus or book folders; every read and search names its file. A file you may not open, you may not search. Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each of E-25 to E-29:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (terms or lines, what you found) whose limit you state. Read each source or home passage **whole** (the paragraph or block, and every other passage of the same source the edit restates). Check that each correction is carried **everywhere** its row says (for E-27/E-28: the C1 bullet, the title, the C1 header, index row 203, map line 362, §1; for E-29: the change-log row), and that no restatement still carries the replaced wording.
- **R3 for the corrections:** read TODO L22, index L203 and map L362 and say whether each agrees with the corrected C1 and C2.
- You judge **fidelity, never the finding**, and never severity. There is no third verifier: say plainly for each row what would make it faithful, if it is not.

## Report
Begin "C194 V2 SETTLEMENT VERIFIER REPORT". Open with your starting context and whether you used any of it.
- **Edits table:** edit · source or home read · judgement · phrase · counter-evidence search · reason.
- **R3:** one line per location.
- **Summary:** counts.
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V2.md` with its sha256.
