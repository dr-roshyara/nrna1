# Consolidation S0685–S0723, merged stage 2 Part 2: settlement verifier (commission)

*2026-12-04. Rulebook v1.6 §6.5 control 2, as the Principal amended it on 2026-12-04T14:48:21Z: "From now on, one verifier per settlement, running on Sonnet". You are the **only** verifier of this Part: there is **no second verifier**. What you do not accept goes to the Principal with your exact fix. Parts 2 and 3 of the settlement proposal were merged into this one Part (the Principal, 14:35:17Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Commissioned by the Governance Engineer (nrna1-b0), who confirms your access and evidence and does not verify. Check of this commission: `00-access/consolidations/S0685-S0723/check_part2_verifier_commission.py`, written before it (you may not open it). Paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor and readers B, C and E), not a reader or the integration reviewer of this consolidation, and you have verified no other Part. You are a fresh session. If any of this is not true, say so and stop. Disclose your starting context (instruction files, repository state, recent commit subjects, any injected text) and any outcome of this settlement it showed you, and say whether you used it.

## State
The merged Part 2 is on the **working book, uncommitted**. Part 1 is committed (`73b4d0415`). You verify exactly this state. Before anything else, compute the sha256 of each file below and compare; if any differs, say so and stop.

| File | sha256 |
|---|---|
| `06-theory/CONCEPT-REGISTER.tsv` | `842162a89b86c73e9312e8ee1a4aae29e14052d2bcb0ec2c665ee968a8e7848b` |
| `06-theory/THEORY-MAP.md` | `226c1f07d8c6c77e5a6bcda0062ecfb79e4ef4272e22249cf76eeeb5127a437a` |
| `06-theory/manuscript/SUMMARIES/09.SUMMARY.md` | `9499d23207ffada3293ede46c968cc3f52ff8da48cd2232731ce3d28171594b9` |
| `06-theory/manuscript/chapter_09/09.00-index.md` | `c3e1d7444a067aa2cd7b0a06acaad07f8bdf8ea3615c9d63bb3888e25df8642b` |
| `06-theory/manuscript/chapter_09/09.10-required-capabilities.md` | `f0955b27f650e998243860c9ea523eca9020d6b5d36a3f5be521bd01d396af52` |
| `06-theory/manuscript/chapter_09/09.11-kernel-type-from-req.md` | `04b7429c57a90d5b5a8fc401b8d84f5596acc5372dd8d974e3296a0960b26496` |
| `06-theory/manuscript/chapter_09/09.12-evaluator-inputs.md` | `9b65ee252df0bb4b08152fec1313c0d25ea144dc16342d5149050dc88a9092fd` |
| `06-theory/manuscript/chapter_09/09.13-the-evaluator.md` | `7f02368595408c3f7baedc143a02a329bdecfceea8c1d97b9194bc0877d29552` |
| `06-theory/manuscript/chapter_09/09.14-when-pairs-suffice.md` | `5b0549add75f744d6a4744b1efd359f721d495836b4d0a97979fe9c43364251f` |
| `06-theory/manuscript/chapter_09/09.15-the-trust-boundary.md` | `8592804d06079e3d4ebb98f168f8021ccb495a4a054220574f63cfae2ac7f32e` |
| `06-theory/manuscript/chapter_09/09.16-reassessment.md` | `53abb5fa74c2b7eec6d7119d0a06b20bfc5b71a799e5ba1d1459f384648356ac` |
| `06-theory/manuscript/chapter_09/09.17-the-designated-record-and-its-anchors.md` | `89f909c9a4979a76aa9fb69e0c3653833525b52c05ce782b219de9e3e6d008ef` |
| `06-theory/manuscript/chapter_09/09.18-evidence-in-the-record.md` | `6454945958ab3a955675d8ff84f4eee520985f7cb7174a6f4ea1d876d0907e63` |
| `06-theory/manuscript/chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md` | `9e34b99de007d663e2b94032364244b45d3a03ea45f5adecccc359bdc9ff2c02` |
| `06-theory/manuscript/chapter_09/09.20-the-state-space.md` | `3b9200b504fb6e3bc3e62bb744773762c64e0b967fbfb2bf6f72146ada658b07` |
| `06-theory/manuscript/chapter_09/09.21-the-interface-granularity-batching-and-output-forms.md` | `4be286738e2df3928a71a91583567bc290ceb0d4620eb7e5935e0c8b30f2c3e1` |
| `06-theory/manuscript/chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md` | `9f734f67d4d22776e1844b22abbcc9aac68bc31e9e5ac6a9325fb34ec267e931` |
| `06-theory/manuscript/chapter_09/09.23-the-independence-of-a-t.md` | `828d9220b9b21380dae5dfcdd03b1354896ac3bf028ff11dd5f1bb37953b1c1c` |
| `06-theory/manuscript/chapter_09/09.99-change-log.md` | `b150bf48c5f3faa8dbadd1937c30c19a3dc0daa9d923ea7703954e482790aeea` |
| `06-theory/manuscript/chapter_09/TODO.md` | `b8a94771a032a1c4ae4ac48a3951ed302ef504e0f37e29961e9ac38e71d544b1` |
| `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/STAGE2-PART-2.md` | `8cdb0a4bc691839b4811bdeef99d3b7e8c9a7c10598f4dfc233db98ea8df1d8c` |

The frozen copy `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/BOOK-UNDER-REVIEW/` holds the text before stage 2 (paths inside it mirror the lane root). For map L141 (edited in Part 1 and again here), the Part 1 state is in `STAGE2-PART-1.md` §2a.

## Files you may open: only these
1. **Method:** `03-methodology/RULEBOOK-v1.6.md`, `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole).
2. **The change record:** `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/STAGE2-PART-2.md` (whole: §0–§6, §2a, §4a, §4b); and `STAGE2-PART-1.md` §2a only, for map L141 and the items Part 1 routed here.
3. **What the edits answer:** in the same folder, `REPORT-B.md`, `REPORT-C.md`, `REPORT-E.md`, `INTEGRATION-REPORT.md` (its verdicts and reasons on B, C, E and its N-01, N-02), `TRACEABILITY.tsv` (rows T39–T50) and `SETTLEMENT-PROPOSAL.md` (§2, §4, §11, §12).
4. **The role criteria:** `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (that file only, in that folder).
5. **For each edit, its source and its home, whole:** the files of the State table and their before-text in the frozen copy; every book section, register row and TODO row the record's "Read" column names, each by its own path, found through the chapter's index (`06-theory/manuscript/chapter_NN/NN.00-index.md`) by fixed-string search; the sources it names, located **only** through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`.
6. **R3:** the record's §4, §4a and §4b, and each file:line listed, by its own path. You may rerun `tmp/tools/inbound_citations.py` (one claim per argument) and the tools named in the record's §5, from the lane root, writing only to your session scratchpad.

## Never
`00-access/`; git history of any kind; the other readers' reports (`REPORT-A.md`, `REPORT-D.md`, `REPORT-D2.md`, `REPORT-G.md`, `REPORT-H.md`) and the readers' commissions; the Part 1 verifier reports; `QUALIFIER-PART-A.txt`; `DISPATCH-RECORD.md`; any other review folder or file in one, except the one criteria file above; any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular any source in `EXCLUDED-CORPUS.tsv`, except the **cited lines** of an excluded-list source that the Professor checked and the record cites (the Principal's decision 2026-12-04T12:26:51Z, item 3), and those lines only; the span's non-allowed sources S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722. **No globs, no recursive search, no directory listing** over corpus or book folders: every read and search names its file. A file you may not open, you may not search. Edit nothing. No corpus or book text to any outside service. Persons by role, never by name.

## Task
- **Each edit of the record's §1** (rows T39–T49, T50): **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (the terms or lines searched, what you found) whose limit you state. Does it represent the source or home accurately and keep its qualifications, scope, labels, conditions, modals and relationships? Read each passage **whole**. Check every quotation and line number an edit adds or changes. Wording adopted from a reader is judged like any wording.
- **VERIFY-FIRST** (T41, T44, T49: the findings the integration accepted on reader evidence): for each, confirm against the copy, the source and the home that the defect exists before judging the edit; if it does not, say so.
- **§1.5, the R3 sites no reader named** (map L141, C-04, a line committed in Part 1; index L28, C-07; §9.19 L383, E-04): judge them as any edit, and say whether map L141 still carries Part 1's verified text where Part 2 did not change it.
- **The three register rows outside the proposal's §11 list** (CON-0189 for B-12, CON-0193 for C-01, CON-0264 for C-05): judge each edit, and whether its finding names it. Judge every role cell edited against the criteria file.
- **Restatements of each edited claim or concept**: title, .1 items, headers and bodies, .2, .4, .5, .6, index rows, summary lines, map lines, register cells and TODO rows; each carries the same wording, conditions, modals and qualifiers as what it restates, and none still carries replaced wording. Name every one that does not.
- **09.99 L149–L223:** one row per section-text line changed, each "before" the frozen copy's line and each "now reads" the working line, verbatim; and Rulebook v1.6 §6.5 item 1 met.
- **Non-edit dispositions** (record §3 and §6), each **supported** / **not supported**, with the phrase read: the held items B-16 (§9.13, the S0969 references row) and C-10 (§9.17, the rows for S0142, S0183, S0190), held because adding rows would shift cited lines, the same question as T13, which the Principal has not yet decided; T13 (B-17, C-17) not applied; C-15 kept with its reason; the routing of E-12's follow-up to Part 4 (§8.191 L39, L42, L46); the 16 carry lines.
- **R3:** every line of §4a (259), and §4b, **read or disposed of by you** with a reason (Rulebook v1.6 §6.5 (iv)).
- **The rest unchanged:** by diff against the frozen copy, every line changed in the State files is an edit of the record; name any other change. Section files must have no line added or removed.
- You judge **fidelity, never the finding**, and never severity. For anything not faithful, faithful in part or not supported, give the **exact wording** or reason that would settle it, in one round: there is no second verifier, and the Principal decides each such item from your report.

## Report
Begin "S0685–S0723 PART 2 VERIFIER REPORT". Open with your starting context and the State check.
- **Edits table:** edit # · finding · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **VERIFY-FIRST table:** finding · defect exists (yes / no / in part) · evidence.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix.
- **09.99:** judgement, with any row not verbatim.
- **Dispositions table:** item · supported / not supported · phrase · reason.
- **R3:** your disposition.
- **Summary:** counts; the list of items for the Principal, each with its exact fix.
- End with **every file you opened and every search and command you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-PART-2.md` with its sha256.
