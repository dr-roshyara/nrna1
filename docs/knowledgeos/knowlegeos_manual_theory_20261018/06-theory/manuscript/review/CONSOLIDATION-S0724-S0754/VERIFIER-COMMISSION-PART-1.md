# Consolidation S0724–S0754, stage 2 Part 1: settlement verifier (commission)

*2026-12-05. Rulebook v1.7 §6.5 item 2 (`03-methodology/RULEBOOK-v1.7.md`, in force): a consolidation settlement has one verifier for each stage-2 Part, on Sonnet, and no second verifier. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Authority: the Principal's decision 2026-12-05T13:39:11Z (Q1: the settlement proposal approved as proposed, its §12 one verifier per Part). Commissioned by the Governance Engineer (nrna1-bf), who confirms your access and evidence and does not verify. The check of this commission is `00-access/consolidations/S0724-S0754/check_part1_verifier_commission.py`, written before it (you may not open it). All paths are relative to `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `/`; use the full path in every command.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor, reader A, reader B for B-19 and B-20, the integration reviewer), not a reader or the integration reviewer of this consolidation, and you have verified no other Part. You are a fresh session. If any of this is not true, say so and stop. Disclose your starting context (instruction files, repository state, recent commit subjects, any injected text) and any outcome of this consolidation it showed you, and say whether you used it.

## State
Part 1 is on the **working book, uncommitted**. You verify exactly this state. Before anything else, compute the sha256 of each file below and compare; if any differs, say so and stop.

| File | sha256 |
|---|---|
| `06-theory/THEORY-MAP.md` | `3707130ad0601e3e9e24167849f56112124a1bd8d83dda39495b60b2f1d43370` |
| `06-theory/manuscript/chapter_00/00.09-questions-the-corpus-chapters-must.md` | `7edb6842f30f69c0716f1f37386ff0313ad63c240a327f74784e5207a0bff004` |
| `06-theory/manuscript/chapter_10/10.00-index.md` | `dfd514b74e71d756fcf56a6c53ace41f9c8af10acad69f25e29532782c4009eb` |
| `06-theory/manuscript/chapter_10/10.01-subdomains.md` | `172c6c3b7af95a5e8fa6e087727a97f9db096c83fbae649e44fc406541437027` |
| `06-theory/manuscript/chapter_10/10.02-bounded-contexts.md` | `c8a4593b9200a5088509a14bc98187d359873f4e25511ae21266b4f29a4a88b1` |
| `06-theory/manuscript/chapter_10/10.03-ownership-of-invariants.md` | `e4064050a02f33848336b868da9909e10a9b0b010f50a11b76c3ea49f160323e` |
| `06-theory/manuscript/chapter_10/10.99-change-log.md` | `a342e4c2a5d0cdb3cc6617c31e34ab1e23e15cda5c062cfe98c8247319945849` |
| `06-theory/manuscript/chapter_10/TODO.md` | `d8bc40d3cc9ce157ac68588a1b708031ad92745f079a2a8cc8c461e8248c8a56` |
| `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-1.md` | `c152865ed3c6ef70ea3ba8fb7bfdffdeec5ddc461576c343ee2231d3d397963e` |

The frozen copy `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/BOOK-UNDER-REVIEW/` holds the text before the edits (paths inside it mirror the lane root), with **one exception**: in `10.02-bounded-contexts.md`, **L123** of the copy differs from the before-text. It is a plant site of this consolidation's planted-gap test, settled by **no change** (record §3). At that line the working book holds the before-text ("show both values (§0.1);"). Do not judge the copy's L123; judge the record's no-change disposition of it as any other non-edit disposition.

## Files you may open: only these
1. **Method:** `03-methodology/RULEBOOK-v1.7.md` and `03-methodology/REVIEWER-INSTRUCTIONS.md`, whole.
2. **The change record:** `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-1.md`, whole (§0–§7).
3. **What the edits answer**, in the same folder:
   - `REPORT-A.md` (reader A), whole;
   - `REPORT-B.md`, only its rows B-19 and B-20 and the lines that discuss them;
   - `INTEGRATION-REPORT.md`: §1 (the rows on R-01 to R-12, R-27, B-19 and B-20), §3 (R3) and §6 (rotated chapter);
   - `SETTLEMENT-PROPOSAL.md`: §2, §3, §4, §6, §8 (Part 1) and §12.
4. **For each edit, its source passage and its home, whole:**
   - the 9 files of the State table, and the before-text of the 8 book files in the frozen copy;
   - every book section, register row and TODO row named in the record's "Read" column or cited by an edit (for example §9.6, §9.10, §9.18, §9.19, §10.4, §10.5), each opened by its own full path, found through the chapter's index (`06-theory/manuscript/chapter_NN/NN.00-index.md`) by fixed-string search;
   - `06-theory/CONCEPT-REGISTER.tsv`, for the rows an edit names;
   - the sources the record names (S0033, S0162, S0175, S0178), located **only** through `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives). Read each passage whole, and every other passage of the same source that an edit restates.
5. **R3 and tools.** You may run these, writing only to your session scratchpad:
   - `tmp/tools/inbound_citations.py` (targets "§10.1", "§10.2", "§10.3", one per argument);
   - `tmp/tools/line_ref_check.py`, `tmp/tools/mechanical_checks.py`, `tmp/tools/register_home_check.py` and `tmp/tools/corpus_quote_check.py`.
   You may also open each file:line those tools list, by its own path.

## Never
- `00-access/`.
- No git history of any kind (no `git` command at all).
- The other readers' reports `REPORT-D.md`, `REPORT-D2.md`, `REPORT-G.md`, `REPORT-H.md`, and their SHA256 files.
- The readers' and the integration's commissions (`COMMISSION-*.md`, `INTEGRATION-COMMISSION.md`).
- `QUALIFIER-PART-A.txt`.
- Every `PLANTED-GAP-` file, the answer key (`PLANTED-GAP-ANSWER-KEY.md`) and the copy manifest among them.
- `SCOPE.md`, `REVIEWER-NOTE.md`, `C3-TERMS.tsv`, and any other review folder.
- `02-FILES.jsonl`.
- Any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular any source listed in `EXCLUDED-CORPUS.tsv`.
- The span's non-allowed sources S0732 and S0742, and the excluded S0750, S0751, S0752 and S0753.
- Every source on SCOPE.md's never list: S0155, S0156, S0157, S0161, S0170, S0174, S0233, S0249, S0414, S0422, S0434, S0447, S0458, S0461, S0478, S0487, S0489, S0491, S0531–S0533, S0537–S0551, S0584, S0631, S0681, S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722, S0713's second file and S2444.
- **No globs, no recursive search, no directory listing** over corpus or book folders. No `cd` followed by a relative path, and no shell variable that holds a path: every read and search names its file by its full path. A file you may not open, you may not search.
- Edit nothing.
- No corpus or book text to any outside service.
- Persons by role, never by name.

## Task
- **Each edit #1 to #33 of the record's §1** (findings R-01 to R-12, R-27, with B-19 and B-20): judge it **faithful**, **faithful in part** or **not faithful**.
  - Quote the phrase you read.
  - Search for counter-evidence and record the terms or lines searched, what you found, and the limit of the search.
  - Does the edit represent the source or home accurately, and keep its qualifications, scope, labels, conditions, modals and relationships? Read each passage **whole**.
  - Check every quotation and every line number an edit adds or changes against its line (`line_ref_check.py` may help; its pass is evidence of strings, not of fidelity).
- **VERIFY-FIRST.** The integration accepted R-05, R-06, R-08, R-10 and R-09's four other anchors on reader A's evidence only.
  - For each, confirm against the copy, the source and the home that the defect A names exists, before you judge the edit's fidelity. If it does not exist, say so: the edit then has no ground, whatever its wording.
  - Judge the record's one **not confirmed** verdict (R-09 anchor 3, "§9.10 L179", no change) by reading §9.10 L179 and its paragraph whole.
- **The edits whose wording is not A's as written:** #1, #2, #3, #9, #10, #15, #16, #18, #19, #22, #27 and #30 (the record's Origin column). Judge them as any edit, and name what the Professor or the integration added.
- **#17:** its Read column says "§10.2 L147 per A, not re-read". Rulebook v1.7 §6.5 item 1 makes "read before citing" a rule. Read the home the wording relies on and judge the wording against it.
- **The 10.99 rows** (L32–L56): each before and after matches the edit it records, and the Part 1 summary row matches the record.
- **Every restatement of each edited claim or concept:**
  - the copies in the record's §1.2 (#25 to #33), and any other title, .1 item, header, body, .5, .6, index row, summary line, map line or register cell that restates an edited claim;
  - each must carry the same wording, conditions, modals and qualifiers as what it restates, and none may still carry replaced wording;
  - name every one that does not.
- **The non-edit dispositions of the record's §3** (the plant-site no-change at 10.02 L123, R-09 anchor 3, R-02's contradiction part, A-12's §10.1 L54 ceiling, B-19's L553 part routed to Part 2, the carried observations, 10.02 L140, CON-0089 and CON-0242): judge each **supported** or **not supported**, with the phrase read.
- **R3:**
  - all 287 inbound lines, each **read or disposed of by you**, with a reason (Rulebook v1.7 §6.5 item 2 (iv));
  - in particular §8.86 L35, carried as outside this consolidation's scope, and THEORY-MAP L551 ("stays true");
  - the record disposed of "the remaining lines" by a filter, not each read whole: say whether that disposition holds, reading the lines it rests on.
- **Exact wording, in one round.** You judge **fidelity, never the finding**, and never severity.
  - For any edit not faithful or faithful in part, give the **exact wording** that would make it faithful, so that it can be applied in one round.
  - For any disposition not supported, give the exact wording or reason that would settle it.

## Report
Begin "S0724–S0754 PART 1 VERIFIER REPORT". Open with your starting context and the State check. Then:
- **Edits table:** edit # · finding · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **VERIFY-FIRST table:** finding · defect exists (yes / no / in part) · evidence.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix.
- **Dispositions table:** item · supported / not supported · phrase · reason.
- **R3:** your disposition of the 287 lines.
- **Summary:** counts.

End with **every file you opened and every search and command you ran**. Deliver the report once, as text. The Governance Engineer saves it verbatim as `VERIFIER-REPORT-PART-1.md`, with its sha256.
