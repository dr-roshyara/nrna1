# Consolidation S0685–S0723, stage 2 Part 1: second settlement verifier (commission)

*2026-12-04. Rulebook v1.6 §6.5 control 2: "A corrected edit is checked once more by a second verifier meeting the same principle; if the second verifier does not find it faithful, the edit is withdrawn from the settlement or put to the Principal; there is no third verifier." A revised non-edit disposition is judged by the second verifier in the same way. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Commissioned by the Governance Engineer (nrna1-b0), who confirms your access and evidence and does not verify. Check of this commission: `00-access/consolidations/S0685-S0723/check_part1_verifier2_commission.py`, written before it (you may not open it). Paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor, reader A, and the first verifier, whose exact fixes the Professor applied), not a reader or the integration reviewer of this consolidation, and not the first verifier of Part 1. You are a fresh session. If any of this is not true, say so and stop. Disclose your starting context (instruction files, repository state, recent commit subjects, any injected text) and any outcome of this settlement it showed you, and say whether you used it.

## State
Part 1 revision 1 is on the **working book, uncommitted**. You verify exactly this state. Before anything else, compute the sha256 of each file below and compare; if any differs, say so and stop.

| File | sha256 |
|---|---|
| `06-theory/CONCEPT-REGISTER.tsv` | `f6ea31c06a07dfc60ff84213072c61f03e45b14fc2eab1a66cfa58d7c85c71dc` |
| `06-theory/THEORY-MAP.md` | `3241b8411f8de0609b857114638ae5f0a293ecd4464c683665c9774b64140ef7` |
| `06-theory/manuscript/SUMMARIES/09.SUMMARY.md` | `f8c075e5bbc7d0015a582b6ba142a4f9be2e79f62bdc1a355ce60d0835e58b05` |
| `06-theory/manuscript/chapter_09/09.00-index.md` | `1d3d9ceccd89a61dfc96b4a16f7b16b74e9f58efdd11f557014391f7719c5b63` |
| `06-theory/manuscript/chapter_09/09.01-kernel-scaffold.md` | `8930541688ef95fe1c9879e6dd4a9a080cb5d3f68ee099767c6a42013de655fb` |
| `06-theory/manuscript/chapter_09/09.04-invariants-that-cannot-fail.md` | `2da233e85da96916053d55a36d0fe64a919c5957a8bd58b57e35af4a8210e635` |
| `06-theory/manuscript/chapter_09/09.05-a-recorded-rule-must-reach-the-actor.md` | `8d66df89760de30c21b1b642fa74deeaa86a97fc640ce11c0758337eea823262` |
| `06-theory/manuscript/chapter_09/09.06-boundary-test-authority-recording.md` | `c252f75512ae7c94a46745af1dd5dd8c2ff83f23e06ea69254dab31095783fb6` |
| `06-theory/manuscript/chapter_09/09.07-boundary-test-the-evaluator.md` | `7f6276ca47b65b7549565f23761c172d20c8febb75bc6bbf006d439602d5754a` |
| `06-theory/manuscript/chapter_09/09.08-is-history-a-primitive.md` | `2ef03acb200b74a209022ec93ef7e7f71cccc6562094942f6aef67890f821ded` |
| `06-theory/manuscript/chapter_09/09.09-is-trust-a-primitive.md` | `296ea568ef1affb1880c37e06a06f93bcd59b7d90c7e23cb61ff3e7fad415ebc` |
| `06-theory/manuscript/chapter_09/09.99-change-log.md` | `9a1d2547e5794d17f866c3ac1932c1603371ddf1e6a1de4dc967956fcda86d1c` |
| `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/STAGE2-PART-1.md` | `840254ec6b983a1d49aa4d04494f71875fd7ccdcb2dd94b8afff4446bd1abb0a` |

The frozen copy `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/BOOK-UNDER-REVIEW/` holds the text before any Part 1 edit (paths inside it mirror the lane root).

## Files you may open: only these
1. **Method:** `03-methodology/RULEBOOK-v1.6.md`, `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole).
2. **The change record:** `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/STAGE2-PART-1.md` (whole; the revision note, §1.4 #45–#58, §2a, §3, §4, §4a).
3. **What the corrections answer:** in the same folder, `VERIFIER-REPORT-PART-1.md` (the first verifier's report: its judgements and exact fixes), `REPORT-A.md`, `TRACEABILITY.tsv` (rows T34–T38, T50, T51) and `SETTLEMENT-PROPOSAL.md` (§11 Part 1).
4. **The role criteria:** `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (that file only, in that folder; the first verifier was not given it).
5. **For each edit, its source and its home, whole:** the 13 files of the State table, and their before-text in the frozen copy; every book section, register row and TODO row the record's "Read" column names, each by its own path, found through the chapter's index (`06-theory/manuscript/chapter_NN/NN.00-index.md`) by fixed-string search; the sources it names, located **only** through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`.
6. **R3:** the record's §4 and §4a (327 lines) and each file:line listed, by its own path. You may rerun `tmp/tools/inbound_citations.py` (one claim per argument) and the tools named in the record's §5, writing only to your session scratchpad.

## Never
`00-access/`; git history of any kind; the other readers' reports (`REPORT-B.md`, `REPORT-C.md`, `REPORT-D.md`, `REPORT-D2.md`, `REPORT-E.md`, `REPORT-G.md`, `REPORT-H.md`) and the readers' commissions; `INTEGRATION-REPORT.md`; `QUALIFIER-PART-A.txt`; `DISPATCH-RECORD.md`; any other review folder or file in one, except the one criteria file above; any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular any source in `EXCLUDED-CORPUS.tsv`, except the **cited lines** of an excluded-list source that the Professor checked and the record cites (the Principal's decision 2026-12-04T12:26:51Z, item 3), and those lines only; the span's non-allowed sources S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722. **No globs, no recursive search, no directory listing** over corpus or book folders: every read and search names its file. A file you may not open, you may not search. Edit nothing. No corpus or book text to any outside service. Persons by role, never by name.

## Task
Your scope is the **corrected and new edits and the revised dispositions only**; the first verifier's faithful judgements are not reopened, except #39–#41 (below), which it judged without the role criteria.
- **Each of #45–#58:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search whose limit you state. #45, #46, #47 correct the first verifier's #7, #25, #30; #48–#57 apply its §3 restatement fixes; #58 adds the 09.99 rows L125–L148. Judge each against its **source and home**, not against the first verifier's wording: an adopted fix is judged like any wording.
- **09.99:** does the revised L124 with L125–L148 now meet Rulebook v1.6 §6.5 item 1 ("Before and after are kept in the chapter's change log (§4) where the edited text has an open one")? Is each row's "before" the frozen copy's line and each "now reads" the working line, verbatim? Say **meets** / **does not meet**.
- **The revised R3 rows 50, 51, 65, 66, 69, 178, 179 and 209**, and the 12 new lines at 09.99: **supported** / **not supported**, each read by you.
- **#5's origin, corrected:** does the record now state the origin correctly?
- **Routing (revised non-edit dispositions):** §9.11 L27 and L43 to Part 2; map L396, map L161, BOOK-OUTLINE L169 and map L379 carried; the CON-0173 term cell not edited: **supported** / **not supported**, with the phrase read.
- **#39, #40, #41 (the role edits of CON-0269, CON-0270, CON-0117):** judge them against `ROLE-CLASSIFICATION-PROPOSAL.md`, which the first verifier could not open: **faithful** / **faithful in part** / **not faithful**.
- **The rest unchanged:** confirm, by diff against the frozen copy, that every line changed now is either a line of the first verifier's 44 edits or one of the new lines the revision note names, and that the 41 edits the first verifier found faithful still carry the text it quoted. Name any other change.
- You judge **fidelity, never the finding**, and never severity. For anything not faithful, faithful in part or not supported, give the **exact wording** or reason that would settle it. There is no third verifier: what you do not accept goes to the Principal, with your reason.

## Report
Begin "S0685–S0723 PART 1 VERIFIER-2 REPORT". Open with your starting context and the State check.
- **Edits table:** edit # · what it corrects · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **09.99:** judgement, with any row whose before or after is not verbatim.
- **R3 and routing table:** item · supported / not supported · phrase · reason.
- **#39–#41** against the criteria.
- **Unchanged rest:** result of the diff.
- **Summary:** counts; the items, if any, that go to the Principal.
- End with **every file you opened and every search and command you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-PART-1-V2.md` with its sha256.
