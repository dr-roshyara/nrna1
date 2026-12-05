# Consolidation S0724–S0754, stage 2 Part 2: settlement verifier (commission)

*2026-12-05. Rulebook v1.7 §6.5 item 2 (`03-methodology/RULEBOOK-v1.7.md`, in force): a consolidation settlement has one verifier for each stage-2 Part, on Sonnet, and no second verifier. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Authority: the Principal's decision 2026-12-05T13:39:11Z (Q1: the settlement proposal approved as proposed, its §12 one verifier per Part). Part 1 is committed (`b0edb3e3b`). Commissioned by the Governance Engineer (nrna1-bf), who confirms your access and evidence and does not verify. The check of this commission is `00-access/consolidations/S0724-S0754/check_part2_verifier_commission.py`, written before it (you may not open it). All paths are relative to `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `/`; use the full path in every command.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor; reader B; reader A for A-03 and A-04; the integration reviewer; Part 1's verifier, for the wording of its fixes that Part 2 reuses), not a reader or the integration reviewer of this consolidation, and you have verified no other Part. You are a fresh session. If any of this is not true, say so and stop. Disclose your starting context (instruction files, repository state, recent commit subjects, any injected text) and any outcome of this consolidation it showed you, and say whether you used it.

## State
Part 2 is on the **working book, uncommitted**. You verify exactly this state. Before anything else, compute the sha256 of each file below and compare; if any differs, say so and stop.

| File | sha256 |
|---|---|
| `06-theory/THEORY-MAP.md` | `e9c5b9f11cc7103c440b61b42753cacad3bd5ebab464899bbacd1d69fe9621bd` |
| `06-theory/manuscript/SUMMARIES/10.SUMMARY.md` | `8006ff031d5f03e0e4aab47aba357a221b3844aab3093356285be1702fa70e57` |
| `06-theory/manuscript/chapter_10/10.00-index.md` | `740bbbe68d9d08af7cd774c025362c0c8ee75d9343910ae3d4a32dedcb2669ff` |
| `06-theory/manuscript/chapter_10/10.04-context-map.md` | `a4abf86873239cb9ba3ccdfcdca059728b220e87f9ee9840f6ed58405d21991b` |
| `06-theory/manuscript/chapter_10/10.05-published-language.md` | `c1ca091738927bedf1fc83dcd64b8be6534116649e9f231bf5a09ca9217cd8d1` |
| `06-theory/manuscript/chapter_10/10.99-change-log.md` | `da5456fa99877b19978e1af24d80084d73b61eefae541a07bc596ee23f34dae3` |
| `06-theory/manuscript/chapter_10/TODO.md` | `3631b710021db084687e8dc485d221a35f6967b3aae99a5d9a068bf40812ce59` |
| `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-2.md` | `ff4735692fff95f383f461c8b2b216a279c75f732d22e1292854f385c8f4c37d` |

**Where the before-text is:**
- For `10.04-context-map.md`, `10.05-published-language.md` and `10.SUMMARY.md`: the frozen copy `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/BOOK-UNDER-REVIEW/` (paths inside it mirror the lane root). These three files were not changed by Part 1, so the copy holds their before-text.
- For `10.00-index.md`, `TODO.md`, `THEORY-MAP.md` and `10.99-change-log.md`: the before-text is **Part 1's committed state, not the copy**. Part 1 changed these files. Use:
  - the record's §2, which gives the before and after of every index, summary, map and TODO line verbatim;
  - 10.99 L1–L80 (Part 1's rows and the earlier history, unchanged);
  - `STAGE2-PART-1.md` (Part 1's committed change record, with its §8) for what Part 1 put on those lines.
  The copy shows the state before Part 1 on these four files.

## Files you may open: only these
1. **Method:** `03-methodology/RULEBOOK-v1.7.md` and `03-methodology/REVIEWER-INSTRUCTIONS.md`, whole.
2. **The change record:** `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-2.md`, whole (§0–§7).
3. **What the edits answer**, in the same folder:
   - `REPORT-B.md` (reader B), whole;
   - `REPORT-A.md`, only its rows A-03 and A-04 and the lines that discuss them;
   - `INTEGRATION-REPORT.md`: §1 (the rows R-13 to R-31, and R-03, R-04 and R-27), §3 (R3) and §6 (rotated chapter);
   - `SETTLEMENT-PROPOSAL.md`: §2, §3, §4, §6, §8 (Part 2) and §12;
   - `STAGE2-PART-1.md`, whole (the source of the A-04, A-03 and V6 wording that Part 2 reuses, and its §8.3 items 4 and 8, which route items to Part 2);
   - `VERIFIER-REPORT-PART-1.md`: only the row for edit #15 and its §3 items 5–9 (the wording Part 2 reuses). You do not judge Part 1.
4. **For each edit, its source passage and its home, whole:**
   - the 8 files of the State table, and the before-text named above;
   - every book section, register row and TODO row named in the record's "Read" column or cited by an edit (for example §9.7, §9.16, §9.17, §9.18, §10.1–§10.3), each opened by its own full path, found through the chapter's index (`06-theory/manuscript/chapter_NN/NN.00-index.md`) by fixed-string search;
   - `06-theory/CONCEPT-REGISTER.tsv`, for the rows an edit names (CON-0173, CON-0188, CON-0261 among them);
   - the sources the record names (S0028, S0034, S0036, S0039, S0066), located **only** through `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives). Read each passage whole, and every other passage of the same source that an edit restates.
5. **R3 and tools.** You may run these, writing only to your session scratchpad:
   - `tmp/tools/inbound_citations.py` (targets "§10.4", "§10.5", CON-0261, CON-0188, CON-0173, one per argument);
   - `tmp/tools/line_ref_check.py`, `tmp/tools/mechanical_checks.py` and `tmp/tools/register_home_check.py`.
   You may also open each file:line those tools list, by its own path. Do not run `corpus_quote_check.py` (it reads a file on the Never list).

## Never
- `00-access/`.
- No git history of any kind (no `git` command at all).
- The other readers' reports `REPORT-D.md`, `REPORT-D2.md`, `REPORT-G.md`, `REPORT-H.md`, and their SHA256 files.
- The readers' and the integration's commissions (`COMMISSION-*.md`, `INTEGRATION-COMMISSION.md`), and `VERIFIER-COMMISSION-PART-1.md`.
- `QUALIFIER-PART-A.txt`.
- Every `PLANTED-GAP-` file, the answer key (`PLANTED-GAP-ANSWER-KEY.md`) and the copy manifest among them.
- `SCOPE.md`, `REVIEWER-NOTE.md`, `C3-TERMS.tsv`, and any other review folder.
- `02-FILES.jsonl`.
- Any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular any source listed in `EXCLUDED-CORPUS.tsv`.
- The span's non-allowed sources S0732 and S0742, and the excluded S0750, S0751, S0752 and S0753.
- Every source on SCOPE.md's never list: S0155, S0156, S0157, S0161, S0170, S0174, S0233, S0249, S0414, S0422, S0434, S0447, S0458, S0461, S0478, S0487, S0489, S0491, S0531–S0533, S0537–S0551, S0584, S0631, S0681, S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722, S0713's second file and S2444.
- **No globs, no recursive search, no directory listing** over corpus or book folders. No `cd` followed by a relative path, and no shell variable that holds a path or part of one: every read and search names its file by its full path. A file you may not open, you may not search.
- Edit nothing.
- No corpus or book text to any outside service.
- Persons by role, never by name.

## Task
- **Each edit E1 to E51 of the record's §1** (findings R-13 to R-31, with A-04 and A-03 restatements): judge it **faithful**, **faithful in part** or **not faithful**.
  - Quote the phrase you read.
  - Search for counter-evidence and record the terms or lines searched, what you found, and the limit of the search.
  - Does the edit represent the source or home accurately, and keep its qualifications, scope, labels, conditions, modals and relationships? Read each passage **whole**.
  - Check every quotation and every line number an edit adds or changes against its line (`line_ref_check.py` may help; its pass is evidence of strings, not of fidelity).
- **VERIFY-FIRST.** The integration accepted 13 findings on reader B's evidence only: B-05 to B-13, B-15 (R-17 to R-26), B-14 (R-28), B-18 and B-19 (R-31).
  - For each, confirm against the before-text, the source and the home that the defect B names exists, before you judge the edit's fidelity. If it does not exist, say so: the edit then has no ground, whatever its wording.
- **The edits whose wording is not B's as written** (the record's §1.1): E2, E3, E4, E5, E8, E11, E14, E15, E17, E18, E20, E24, E38, E39, E41, E44, E51. Judge them as any edit, and name what the Professor added or reused.
  - E11 and E14 reuse Part 1's corrected R-27 wording (V6). Judge it against §9.16 and §9.19 as they bear on §10.4, not by Part 1's verdict.
  - The A-04 insertions found by R3 (E2, E4, E5, E8, E15, E17, E18, E20, E24): for each, is the line a restatement of candidate 2's admission, and does the insertion carry the home's qualifiers (§10.3 L319–320)?
- **The annotations that keep the old text** (B-03: E27–E31, E35, E36; B-07: E12, E13, E16; B-17: E37): does each annotation state the correction so that a reader of the line cannot take the old text as current?
- **The 10.99 rows** (L81–L113) and **the record's §2**: each before and after matches the line it records, and the Part 2 summary row matches the record.
- **Every restatement of each edited claim or concept:** the copies the record edits, and any other title, .1 item, header, body, .5, .6, index row, summary line, map line or register cell in Part 2's files that restates an edited claim. Each must carry the same wording, conditions, modals and qualifiers as what it restates, and none may still carry replaced wording. Name every one that does not.
- **The non-edit dispositions of the record's §3**: B-17's index part (rejected), B-19's L552 part (done in Part 1), B-03's delete alternative (not taken), the carried items (chapter_09/TODO.md L29; §9.00 L17 and §9.06 L255, CON-0173 without its premise), the planted-gap guard ("no plant site in Part 2's files"), and #17's observation. Judge each **supported** or **not supported**, with the phrase read.
- **R3:**
  - all 238 entries, each **read or disposed of by you**, with a reason (Rulebook v1.7 §6.5 item 2 (iv));
  - the record read R3 by excerpt and says so; say whether its group dispositions hold, reading the lines they rest on.
- **Exact wording, in one round.** You judge **fidelity, never the finding**, and never severity.
  - For any edit not faithful or faithful in part, give the **exact wording** that would make it faithful, so that it can be applied in one round.
  - For any disposition not supported, give the exact wording or reason that would settle it.

## Report
Begin "S0724–S0754 PART 2 VERIFIER REPORT". Open with your starting context and the State check. Then:
- **Edits table:** edit · finding · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **VERIFY-FIRST table:** finding · defect exists (yes / no / in part) · evidence.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix.
- **Dispositions table:** item · supported / not supported · phrase · reason.
- **R3:** your disposition of the 238 entries.
- **Summary:** counts.

End with **every file you opened and every search and command you ran**. Deliver the report once, as text. The Governance Engineer saves it verbatim as `VERIFIER-REPORT-PART-2.md`, with its sha256.
