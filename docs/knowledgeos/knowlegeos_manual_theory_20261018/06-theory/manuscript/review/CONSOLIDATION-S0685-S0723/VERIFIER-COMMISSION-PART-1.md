# Consolidation S0685–S0723, stage 2 Part 1: settlement verifier (commission)

*2026-12-04. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force): a consolidation settlement has one verifier for each stage-2 Part. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Authority: the Principal's decision 2026-12-04T13:49:20Z (Q1: four Parts, one verifier each). Commissioned by the Governance Engineer (nrna1-b0), who confirms your access and evidence and does not verify. Check of this commission: `00-access/consolidations/S0685-S0723/check_part1_verifier_commission.py`, written before it (you may not open it). All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor and reader A), not a reader or the integration reviewer of this consolidation, and you have verified no other Part. You are a fresh session. If any of this is not true, say so and stop. Disclose your starting context (instruction files, repository state, recent commit subjects, any injected text) and any outcome of this settlement it showed you, and say whether you used it.

## State
Part 1 is on the **working book, uncommitted**. You verify exactly this state. Before anything else, compute the sha256 of each file below and compare; if any differs, say so and stop.

| File | sha256 |
|---|---|
| `06-theory/CONCEPT-REGISTER.tsv` | `a6c88ef325277c218fd0847fbc5eab7615cbecee729a8b83fe8c2501ca7c5010` |
| `06-theory/THEORY-MAP.md` | `df926fe4fcc4c2c3fa586d586b2cbd8030a425b533e8cccec55aedb24d976926` |
| `06-theory/manuscript/SUMMARIES/09.SUMMARY.md` | `f8c075e5bbc7d0015a582b6ba142a4f9be2e79f62bdc1a355ce60d0835e58b05` |
| `06-theory/manuscript/chapter_09/09.00-index.md` | `64a4980c011a8a4992c265e18646432e1b1db6f463c0d21cd6b451e2a8b1e853` |
| `06-theory/manuscript/chapter_09/09.01-kernel-scaffold.md` | `2ca3dbeaf3ce236097aaa89d424c212ee9a88c9e3f6b26965e7cdf9e2acf37b1` |
| `06-theory/manuscript/chapter_09/09.04-invariants-that-cannot-fail.md` | `2da233e85da96916053d55a36d0fe64a919c5957a8bd58b57e35af4a8210e635` |
| `06-theory/manuscript/chapter_09/09.05-a-recorded-rule-must-reach-the-actor.md` | `8d66df89760de30c21b1b642fa74deeaa86a97fc640ce11c0758337eea823262` |
| `06-theory/manuscript/chapter_09/09.06-boundary-test-authority-recording.md` | `4d4456c4f6f69068c26a631afb84394a1bc2d8741fa0e49ab10166417a4fe69a` |
| `06-theory/manuscript/chapter_09/09.07-boundary-test-the-evaluator.md` | `418f79e70e377a380d9f6576357d8b7b74d8e8fc32d2667bc96682614b1e7d91` |
| `06-theory/manuscript/chapter_09/09.08-is-history-a-primitive.md` | `57a8bee654a393b33a2ef395ec4c90b598a894f88e86297be047b76382e0bbac` |
| `06-theory/manuscript/chapter_09/09.09-is-trust-a-primitive.md` | `a4bf918bf2c42463f3a30c9dd3e34a69e72450fb603fabf87bb68da6e2f04602` |
| `06-theory/manuscript/chapter_09/09.99-change-log.md` | `08a840de8a846a25f4f82deaa778957bba2422a3ac216eec976de198bc4bd123` |
| `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/STAGE2-PART-1.md` | `92405e6ce3d7795b65f323e1ec184084e471b1c65007d27528e37a4b73599afe` |

The frozen copy `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/BOOK-UNDER-REVIEW/` holds the text before the edits (paths inside it mirror the lane root).

## Files you may open: only these
1. **Method:** `03-methodology/RULEBOOK-v1.6.md`, `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole).
2. **The change record:** `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/STAGE2-PART-1.md` (whole: §0–§6, §2a, §4a).
3. **What the edits answer:** in the same folder, `REPORT-A.md` (reader A), `INTEGRATION-REPORT.md` (its verdicts and reasons on A's findings), `TRACEABILITY.tsv` (rows T34–T38, T50, T51) and `SETTLEMENT-PROPOSAL.md` (§2, §4, §11 Part 1, §12).
4. **For each edit, its source passage and its home, whole:** the 13 files of the State table, and their before-text in the frozen copy; every book section, register row and TODO row named in the record's "Read" column, each by its own path, found through the chapter's index (`06-theory/manuscript/chapter_NN/NN.00-index.md`) by fixed-string search; the sources it names, located **only** through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives).
5. **R3:** the record's §4 and §4a (315 lines) and each file:line listed, by its own path. You may rerun `tmp/tools/inbound_citations.py` (one claim per argument) and the tools named in the record's §5, writing only to your session scratchpad.

## Never
`00-access/`; git history of any kind; the other readers' reports (`REPORT-B.md`, `REPORT-C.md`, `REPORT-D.md`, `REPORT-D2.md`, `REPORT-E.md`, `REPORT-G.md`, `REPORT-H.md`) and the readers' commissions; `QUALIFIER-PART-A.txt`; `DISPATCH-RECORD.md`; any other review folder; any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular any source in `EXCLUDED-CORPUS.tsv`, except the **cited lines** of an excluded-list source that the Professor checked and the record cites (the Principal's decision 2026-12-04T12:26:51Z, item 3), and those lines only; the span's non-allowed sources S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722. **No globs, no recursive search, no directory listing** over corpus or book folders: every read and search names its file. A file you may not open, you may not search. Edit nothing. No corpus or book text to any outside service. Persons by role, never by name.

## Task
- **Each edit of the record's §1 (#1 onward)**, for the rows T34 (A-01, high), T35 (A-02, high), T36 (A-07, A-08, A-09, A-10, A-14), T37, T38, T50 and T51: **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (the terms or lines searched, what you found) whose limit you state. Does it represent the source or home accurately and keep its qualifications, scope, labels, conditions, modals and relationships? Read each passage **whole**. Check every quotation and every line number an edit adds or changes, against its line.
- **VERIFY-FIRST:** T37 (A-03, A-04, A-05, A-06, A-11, A-12, A-13, A-15, A-16, A-18, A-19) and T38 (A-17 (a), (b)) were accepted by the integration on reader A's evidence only. For each, confirm against the copy, the source and the home that the defect A names exists before judging the edit's fidelity; if it does not, say so: the edit then has no ground, whatever its wording.
- **The eight edits whose wording goes beyond A's** (record §6): #3, #5, #9, #10, #13, #24, #25, #35. Judge them as any edit, and name what the Professor added.
- **Every restatement of each edited claim or concept:** the title, .1 items, headers and bodies, .2, .4, .5, .6, index rows, summary lines, map lines, register cells and the 09.99 row: each carries the same wording, conditions, modals and qualifiers as what it restates, and none still carries replaced wording. Name every one that does not.
- **The non-edit dispositions** (record §3, including A-17c CARRIED, the two deferrals to Part 3, A-11's anchor, register L143, map L379, map L141, the index line shift): **supported** / **not supported**, with the phrase read.
- **T50 and T51:** reader A's verdicts are recorded as A gave them; CON-0183 and CON-0270 stay PROVISIONAL with A's VALIDATED recorded (decision 13:49:20Z, Q3).
- **The 09.99 form question** (record §3, last row): does a change-log row that points to the change record for before and after meet Rulebook v1.6 §6.5 item 1 ("Before and after are kept in the chapter's change log (§4) where the edited text has an open one")? Say **meets** / **does not meet**, with the rule's words.
- **R3:** all 315 lines, each **read or disposed of by you** with a reason (Rulebook v1.6 §6.5 (iv)). The record checked 161 lines of §9.1 C6 by pattern, not whole: say whether that disposition holds, reading the lines it rests on.
- You judge **fidelity, never the finding**, and never severity. For any edit not faithful or faithful in part, give the **exact wording** that would make it faithful, so that it can be applied in one round.

## Report
Begin "S0685–S0723 PART 1 VERIFIER REPORT". Open with your starting context and the State check.
- **Edits table:** edit # · finding · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **VERIFY-FIRST table:** finding · defect exists (yes / no / in part) · evidence.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix.
- **Dispositions table:** item · supported / not supported · phrase · reason (with T50, T51 and the 09.99 question).
- **R3:** your disposition of the 315 lines.
- **Summary:** counts.
- End with **every file you opened and every search and command you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-PART-1.md` with its sha256.
