# Consolidation S0724–S0754, stage 2 Part 3: settlement verifier (commission)

*2026-12-05. Rulebook v1.7 §6.5 item 2 (`03-methodology/RULEBOOK-v1.7.md`, in force): a consolidation settlement has one verifier for each stage-2 Part, on Sonnet, and no second verifier. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Authority: the Principal's decision 2026-12-05T13:39:11Z (Q1: the settlement proposal approved as proposed, its §12 one verifier per Part). Parts 1 and 2 are committed (`b0edb3e3b`, `cc6ce1c1b`). Commissioned by the Governance Engineer (nrna1-bf), who confirms your access and evidence and does not verify. The check of this commission is `00-access/consolidations/S0724-S0754/check_part3_verifier_commission.py`, written before it (you may not open it). All paths are relative to `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `/`; use the full path in every command.*

## Independence
You are not the editor (the Professor), and not the author of any wording you verify: the Professor; reader D, reader D2, reader G and reader H, whose findings and wording Part 3 settles; the integration reviewer. You are not a reader or the integration reviewer of this consolidation, and you have verified no other Part. You are a fresh session. If any of this is not true, say so and stop. Disclose your starting context (instruction files, repository state, recent commit subjects, any injected text) and any outcome of this consolidation it showed you, and say whether you used it.

## State
Part 3 is on the **working book, uncommitted**. You verify exactly this state. Before anything else, compute the sha256 of each file below and compare; if any differs, say so and stop.

| File | sha256 |
|---|---|
| `06-theory/manuscript/chapter_08/08.195-lord-as-omega-withdrawn-within-the-line-omega-untyped-a-third-incompleteness-reduced-and-the-ideal-state-split-from-its-knowledge.md` | `bf05afc031413e6ca9b436795c1a0ba6126f8ebd2f68bb2f9f4d3b7dda44e950` |
| `06-theory/manuscript/chapter_08/08.196-the-knower-added-a-human-knower-and-an-instrument-an-ideal-state-of-the-observer-withdrawn-and-four-zero-boundaries.md` | `b0c74872adf5d04f05eb5f67ccfd78cf71a4a123afb7ffc98daaef3e2e42d5f2` |
| `06-theory/manuscript/chapter_08/08.00-index.md` | `3303fad833e5404326e6c51ed58d50124c7eb772f5b22f72019629733eaa06bb` |
| `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` | `2e0d271f96ea297898d5ccfaff707408ebbeed82735cb80e34026b261854c398` |
| `06-theory/manuscript/chapter_08/08.99-change-log.md` | `69d6ec8e230e8034b14976bf4380fa41d38fc8fe3ec933663ffe3c01d51517f0` |
| `06-theory/manuscript/chapter_08/TODO.md` | `daa6a90f513a6c17a3820d8f14c8cf09fe83472960d53ac427b3a062616b1291` |
| `06-theory/THEORY-MAP.md` | `ec5f10fa4a8202a528413beadf0be4115398f7618c965f9273995e59d991ea39` |
| `06-theory/manuscript/review/C201-S0724-S0730/WINDOW-NOTES.md` | `6b33393790471022c0897ed26a80742e54444db36d26365cf1c26c6a86b9247e` |
| `06-theory/manuscript/review/C202-S0731-S0736/WINDOW-NOTES.md` | `466397c1a1d1872e09f40721cfa3216cd0053264e693013d1858cfcade1d910e` |
| `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-3.md` | `8f202476142c27368b5b839c3496d042fc1541d6c624a4a355a6c49ad550ffcd` |

**Where the before-text is.** The frozen copy is `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/BOOK-UNDER-REVIEW/` (paths inside it mirror the lane root).
- **The copy holds the before-text** for 08.196, 08.00-index, 08.SUMMARY, 08.99 (its L1–L395) and chapter_08/TODO.md (its L1–L25).
- **08.195:** the copy holds the before-text, with **one exception**. **L62** of the copy differs from the before-text. It is a plant site of this consolidation's planted-gap test, settled by **no change** (record §3). At that line, the working book holds the before-text. Do not judge the copy's L62; judge the record's no-change disposition of it as any other non-edit disposition.
- **THEORY-MAP:** the copy predates Parts 1 and 2, which changed other map lines. L369 was untouched by them, so the copy's L369 is its before-text.
- **The two WINDOW-NOTES files are not in the copy.** Part 3 appended one bullet to each (record §0 and §2.5); the rest of each file is its before-text.

## Files you may open: only these
1. **Method:** `03-methodology/RULEBOOK-v1.7.md` and `03-methodology/REVIEWER-INSTRUCTIONS.md`, whole.
2. **The change record:** `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-3.md`, whole (§0–§7).
3. **What the edits answer**, in the same folder:
   - `REPORT-D.md`, `REPORT-D2.md`, `REPORT-G.md`, `REPORT-H.md`, whole (the findings and the wording Part 3 uses);
   - `INTEGRATION-REPORT.md`: §1 (the S- rows), §2 (paired reviews, §8.195–§8.198), §3 (R3), §9 and §10 (coverage dispositions);
   - `SETTLEMENT-PROPOSAL.md`: §2, §3, §4, §5, §6, §8 (Part 3) and §12.
4. **For each edit, its source passage and its home, whole:**
   - the 10 files of the State table, and the before-text named above;
   - `06-theory/manuscript/review/C202-S0731-S0736/STEP1-INVENTORY-W1.md` (the coverage row) and, for the S-08 moves, the two window folders' `WINDOW-NOTES.md` only;
   - every book section, register row and TODO row named in the record's "Read" column or cited by an edit (for example §8.142, §8.151, §8.193, §8.197, §8.198), each opened by its own full path, found through the chapter's index (`06-theory/manuscript/chapter_NN/NN.00-index.md`) by fixed-string search;
   - `06-theory/CONCEPT-REGISTER.tsv`, for the rows an edit names;
   - the sources the record names (S0724, S0726, S0729, S0731, S0733, S0734, S0735), located **only** through `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives). Read each passage whole, and every other passage of the same source that an edit restates.
5. **R3 and tools.** You may run these, writing only to your session scratchpad:
   - `tmp/tools/inbound_citations.py` (the record's seven targets "§8.195 C1" … "§8.196 C3", one per argument);
   - `tmp/tools/line_ref_check.py`, `tmp/tools/mechanical_checks.py` and `tmp/tools/register_home_check.py`.
   You may also open each file:line those tools list, by its own path. Do not run `corpus_quote_check.py` (it reads a file on the Never list).

## Never
- `00-access/`.
- No git history of any kind (no `git` command at all).
- `REPORT-A.md`, `REPORT-B.md` and the SHA256 files of all reports.
- The readers' and the integration's commissions (`COMMISSION-*.md`, `INTEGRATION-COMMISSION.md`), every `VERIFIER-COMMISSION-PART-*.md` other than this one, and every `VERIFIER-REPORT-PART-*.md`.
- `STAGE2-PART-1.md` and `STAGE2-PART-2.md`.
- `QUALIFIER-PART-A.txt`.
- Every `PLANTED-GAP-` file, the answer key (`PLANTED-GAP-ANSWER-KEY.md`) and the copy manifest among them.
- `SCOPE.md`, `REVIEWER-NOTE.md`, `C3-TERMS.tsv`, and every other file in any review folder, except those named above.
- `02-FILES.jsonl`.
- Any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular any source listed in `EXCLUDED-CORPUS.tsv`.
- The span's non-allowed sources S0732 and S0742, and the excluded S0750, S0751, S0752 and S0753.
- Every source on SCOPE.md's never list: S0155, S0156, S0157, S0161, S0170, S0174, S0233, S0249, S0414, S0422, S0434, S0447, S0458, S0461, S0478, S0487, S0489, S0491, S0531–S0533, S0537–S0551, S0584, S0631, S0681, S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722, S0713's second file and S2444.
- **No globs, no recursive search, no directory listing** over corpus, book or review folders. No `cd` followed by a relative path, and no shell variable that holds a path or part of one: every read and search names its file by its full path. A file you may not open, you may not search.
- Edit nothing.
- No corpus or book text to any outside service.
- Persons by role, never by name.

## Task
- **Each edit E1 to E59 of the record's §1** (span findings S-01 to S-31 as the record lists them, at §8.195, §8.196 and their rows): judge it **faithful**, **faithful in part** or **not faithful**.
  - Quote the phrase you read.
  - Search for counter-evidence and record the terms or lines searched, what you found, and the limit of the search.
  - Does the edit represent the source or home accurately, and keep its qualifications, scope, labels, conditions, modals and relationships? Read each passage **whole**.
  - Check every quotation and every line number an edit adds or changes against its line (`line_ref_check.py` may help; its pass is evidence of strings, not of fidelity). The record corrects three of the integration's line numbers (§8.196 .1 items at L11 and L12; S0734 L1197, not L1194): check each.
- **S-02 (high), with S-02b** (E21, §8.195 L71): judge it with particular care against the reading the integration confirmed and §8.196 L60.
- **VERIFY-FIRST** (record §1.2): S-04 at index 210 and summary 417; S-17's "Q1–Q11"; 08.196:60 for S-02; and **the C202 coverage row** (proposal §5 item 2). For each, confirm against the before-text, the source and the home that the defect named exists, before you judge the edit's fidelity. For the coverage row, judge whether §8.196 C1 does rely on the item, as the record says, and whether the new row **T8-15** states that reliance faithfully.
- **The edits whose wording is the Professor's** (record §1.1): E5, E29, E30, E34, E42, E43 and E47, and the T8-15 row. Judge them as any edit, and name what the Professor added. The record asks in particular about S-14's reading of S0733, S-26's adaptation at L49, S-21's L9 wording, and S-31 without reader H's tail.
- **The S-08 removals** (E10–E12, E22, E24, E25, E27, E35, E36, E41, E46, E49, E52, E55): does each removal leave the section's claims, labels and pointers intact, and does each moved text stand **verbatim** in the window notes?
- **The record's §2** gives the index, summary, map, TODO and window-note lines **after** the edits, but not their before-text. Rulebook v1.7 §6.5 item 1 says: "Before and after are kept in the chapter's change log (§4) where the edited text has an open one; for a closed change log, the map, the index, summaries, the register and TODO rows, the change record itself holds them." Say **meets** or **does not meet**, with the rule's words, and if it does not, give the exact before-text that the record would need (taken from the copy).
- **The 08.99 rows** (L396–L439): each before and after matches the line it records, and the summary row matches the record.
- **Every restatement of each edited claim or concept:** the copies the record edits, and any other title, .1 item, header, body, .5, .6, index row, summary line, map line or TODO row that restates an edited claim (index 211, summary 418 and map 370 among them, which the record says need no change). Each must carry the same wording, conditions, modals and qualifiers as what it restates, and none may still carry replaced wording. Name every one that does not.
- **The non-edit dispositions of the record's §3**: the plant-site no-change at §8.195 L62, §8.196 L81 (.4, T8-12), §8.196 L34 and L60, §8.197 L61 routed to Part 4, and the C202 JE row. Judge each **supported** or **not supported**, with the phrase read.
- **R3:** every entry the tool lists for the record's seven claim targets, each **read or disposed of by you**, with a reason (Rulebook v1.7 §6.5 item 2 (iv)); say whether the record's dispositions in §4 hold, reading the lines they rest on.
- **Exact wording, in one round.** You judge **fidelity, never the finding**, and never severity.
  - For any edit not faithful or faithful in part, give the **exact wording** that would make it faithful, so that it can be applied in one round.
  - For any disposition not supported, give the exact wording or reason that would settle it.

## Report
Begin "S0724–S0754 PART 3 VERIFIER REPORT". Open with your starting context and the State check. Then:
- **Edits table:** edit · finding · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **VERIFY-FIRST table:** item · defect exists (yes / no / in part) · evidence.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix.
- **Dispositions table:** item · supported / not supported · phrase · reason (with the §2 question).
- **R3:** your disposition of every entry.
- **Summary:** counts.

End with **every file you opened and every search and command you ran**. Deliver the report once, as text. The Governance Engineer saves it verbatim as `VERIFIER-REPORT-PART-3.md`, with its sha256.
