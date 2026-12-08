# Consolidation S0755–S0786, stage 2 Part 4: settlement verifier (commission)

*2026-12-08. Rulebook v1.7 §6.5 item 2 (`03-methodology/RULEBOOK-v1.7.md`, in force): one verifier for each stage-2 Part, on Sonnet, and no second verifier. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Authority: the Principal's decisions 2026-12-08T05:58:31Z (the settlement proposal approved, its Part 4), 12:44:47Z (Q3: your list is narrowed to each edit's source, home and finding, and you state that you read everything listed), 13:33:23Z ("Concepts first" for Part 4) and 13:36:40Z (P3: the verifier judges conceptual (K-C) rows only).*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professors, readers D, E, E2, G, H and S, the integration reviewer, the window reviewers and verifiers of C208–C210), not the verifier of Parts 1–3, not a reader or the integration reviewer of this consolidation, and you have verified no other Part or window. You are a fresh session. Independence here is process independence.

## State
Part 4 is **committed** (`c4e15b53a`), before its verifier, after the GE's gate passed (the record's §6). You verify exactly this state. Before anything else, compute the sha256 of each file below and compare; if any differs, say so and stop.

| File | sha256 |
|---|---|
| `06-theory/manuscript/chapter_08/08.202-a-knowledge-atom-an-assertion-truth-kept-from-truth-assessment-evidence-relative-to-a-proposition-and-an-epistemic-state-in-several-components.md` | `123fb34d176c5dcf91112f993b2cd8531b4cfe87b735d4260762473a4cfcc759` |
| `06-theory/manuscript/chapter_08/08.203-proposition-equality-kept-from-assertion-equality-conflict-not-contradiction-update-not-overwrite-and-a-knowledge-state-that-contains-its-own-history.md` | `cb8ab873704d3f39e23a0657b50d52753f7d0d831b1d9b8781ff27fb5b6f3467` |
| `06-theory/manuscript/chapter_08/08.204-knowledge-a-typed-model-not-a-ladder-a-knowledge-state-relative-to-its-knower-a-type-system-that-uses-inclusion-for-components-and-coherence-kept-from-conflict-freedom.md` | `c1b3a40e61824d958d96e7d26b3c30f99b4f316a54fc84e1b0c9e857610a3471` |
| `06-theory/manuscript/chapter_08/08.99-change-log.md` | `f18426f5b6a4749ad9b224dbb1921e5bca5b1d8292bc6ccd6daa08f93e9a5768` |
| `06-theory/manuscript/chapter_08/TODO.md` | `84bbd032ed5f891cafce2ead1aca9a814bd8c4095f6a6a0ea0feffa8a4f243da` |
| `06-theory/manuscript/review/C208-S0774-S0778/WINDOW-NOTES.md` | `296a5d2b123d4aa70b79bdd53449b64b21fd81ab2d6fe5b67191faf1f33d7c91` |
| `06-theory/manuscript/review/C209-S0779-S0783/WINDOW-NOTES.md` | `0f6ee453896b7c3c170663fcc4733cd08a47f4410481076fc5f93a6b4b1e7de2` |
| `06-theory/manuscript/review/C210-S0784-S0786/WINDOW-NOTES.md` | `2a6323b84a5e638a5a1a713615c9e0bb2f3479c1d2b9fd3a85c4087f75b54c92` |
| `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/SETTLEMENT-DIFF-PART-4.txt` | `fcd7bdd8caaf183c04d1b3015814d98d2539c847fdb6fdb3b509b34142f0b16c` |
| `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/STAGE2-PART-4.md` | `bfc69ef2b6742bcded3edb1ecc042d2ec0ddaed7605a38c3cb843fe8be5cc3af` |

For the before-text use `SETTLEMENT-DIFF-PART-4.txt`, whose "-" lines are the text before Part 4. *GE's evidence, not for you to re-derive: the diff file equals `git diff` of the Part's 11 files from the commission `4954766d5`, and STAGE2-PART-4.md L1–241 are the commission unchanged.* **Scope (concepts first):** only the conceptual rows are applied and judged. The copy and form rows (#10, #11, #14–#17, #20–#29 except those named below, #35–#37, #40, #44, #47, #49, #51–#53, #55, #57, #58, #62, #63, and the title, index, map and summary sites of #32 and #41–#43) are batched for a later script-checked pass: they are **not judged** by you, and the index, map and summary are unchanged by this Part.

## Files you may open: only these, and you must read all of them
1. **Method:** `03-methodology/RULEBOOK-v1.7.md` at §4 and §6.5 and L150–211; `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**.
2. **The change record:** `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/STAGE2-PART-4.md`, whole (§0–§6), and `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/SETTLEMENT-DIFF-PART-4.txt`, whole.
3. **The findings, at their entries only:** `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/REPORT-E.md` (E-01–E-17 as row #-list below names them), `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/REPORT-E2.md` (its E-01–E-13, which the integration numbers E2-01–E2-13), `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/REPORT-G.md` (G-02, G-03, G-05, G-06), `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/REPORT-S.md` (F2, F2b), `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/REPORT-H.md` (08.202:33), `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/REPORT-D.md` (F7 only), `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-3.md` (F4 only), and `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/INTEGRATION-REPORT.md` at the rows for these findings and INT-02–INT-05 (§2a, §6 combined wordings, §11 for INT-05).
4. **For each row, its sources and homes, whole at the passages named:** the sources the commission's §2 and §5 name, and those the record's §6.3 says were also opened (S0778 L764–776; S0779 L177; S0783 L481–496; S0784 L678–684, L1624), located **only** through `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`; the homes each row cites (among them §8.129 C1, §8.136 C2, §8.137 C2, §8.151 C1, §8.189 C4, §8.195 C2, §8.199 C4, §8.200 C1, C2 and C4, §8.201 C2 and C3, §8.202 C2 and C4, §8.203 C1, C3 and C4; §9.18 L67 in `06-theory/manuscript/chapter_09/`), each opened by its own full path, its filename found through `06-theory/manuscript/chapter_08/08.00-index.md` by fixed-string search (`grep -F`); `06-theory/manuscript/chapter_08/TODO.md` (T8-14–T8-18).
5. **The window records:** the three `WINDOW-NOTES.md` of the State table and `06-theory/manuscript/chapter_08/08.99-change-log.md` L508–L512.
6. **Tools**, each by its full path, writing only to your session scratchpad: `tmp/tools/line_ref_check.py`, `tmp/tools/corpus_quote_check.py`, `tmp/tools/claim_copies_check.py`, `tmp/tools/inbound_citations.py` (with `--root` the lane root, `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018`) and `tmp/tools/mechanical_checks.py`. You may open each file:line those tools list.

## Never
- `00-access/`.
- no `git` command of any kind (no log, show, diff, blame, archive or commit listing).
- The other readers' reports: `REPORT-A.md`, `REPORT-B.md`, `REPORT-D2.md`, and their SHA256 files; of `REPORT-D.md`, anything but its F7 entry.
- The readers' and the integration's commissions (`COMMISSION-*.md`, `INTEGRATION-COMMISSION.md`), `SCOPE.md`, `REVIEWER-NOTE.md`, `C3-TERMS.tsv`, `QUALIFIER-PART-A.txt`, `DISPATCH-RECORD-PROFESSOR.md`, `READER-USAGE-PROFESSOR.tsv`, and any `HANDOVER-*.md`.
- Any other review folder or file in one, except the C208, C209 and C210 `WINDOW-NOTES.md` named above, and `VERIFIER-REPORT-PART-3.md` at its F4 only. No other file of Parts 1–3.
- `02-FILES.jsonl`; the decision record.
- Any corpus file not reached through `CORPUS-ALLOWED.tsv`, any source listed in `EXCLUDED-CORPUS.tsv` at the lane root, and any `…-duplicate.md` copy.
- These sources: S0155, S0156, S0157, S0161, S0170, S0174, S0233, S0249, S0414, S0422, S0434, S0447, S0458, S0461, S0478, S0487, S0489, S0491, S0531–S0533, S0537–S0551, S0584, S0631, S0681, S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722, S0713's second file, S0732, S0742, S0756, S0762 and S2444.
- **No glob, no recursive search, no directory listing** over corpus or book folders, even where a glob would match only allowed files. **Find filenames by fixed-string search (`grep -F`), never by a regex.** No `cd`; no path, value or command output held in or built from a shell variable or loop variable; **no loops, even empty ones**. A file you may not open, you may not search.
- Edit nothing.
- No corpus or book text to any outside service.
- Persons by role, never by name.

## Task
- **Each conceptual (K-C) row** of the record's §6.1: judge it **faithful**, **faithful in part** or **not faithful**. The rows: #1 (E2-01, **high**), #2 (E-04 = E2-02(b)), #3 (E2-02(a)), #4 (E2-03, the dropped clause), #5 (E2-04), #6 (E-06 C2 = E2-05), #7 (E-06 C4), #8 (E2-06), #9 (INT-03, S0777), #12 (E-03), #13 (E-05 = H = S F2, F2b), #18 (E-17), #19 (INT-02), #30 (E-06 §8.203 C3), #31 (E-06 §8.203 C4), #32 (G-06, at the claim sites L29 and L34 only), #33 (INT-04), #34 (INT-03, S0783), #38 (E-01, **high**), #39 (E-02 as modified), #41 (E-07 = G-03, claim sites L69, L73, L94 only), #42 (G-02, claim sites only), #43 (E2-01 copies, claim sites L48, L50 only), #45 (E-11), #46 (E-12), #48 (E2-11(a)), #50 (G-05), #54 (D F7 and F4), #56 (E2-08), #59 (T8-17), #60 (T8-18), #61 (T8-16).
  - Quote the phrase you read. Search for counter-evidence and record the terms or lines searched, what you found, and the limit of the search.
  - Does the edit represent the source or home accurately, and keep its qualifications, scope, labels, conditions, modals and relationships? Read each passage **whole**.
  - Check every quotation and every line number an edit adds or changes against its line.
  - Name what the Professor or the integration added wherever the wording is not the reader's as written.
- **The two highs.** E2-01 (#1): does "[Ded, from the file's own terms, with an Int step]" with the named reading of "is" (L832) and the tuple reading (L642, L1454) state the source's position exactly? E-01 (#38): is the normative conflict "derived from compatible assertions (L1592, L1618)" with "no counterpart in D" exactly what S0784 and the cited homes support, and is the other "contested class" item rightly kept (§2's non-edit)?
- **VERIFY-FIRST.** For each row the integration accepted "on report", confirm against the before-text, the source and the home that the defect exists, before judging the edit.
- **The Professor's deviations (record §6.3)** and the appended body groups (#6, #7, #30, #31; the Principal's decision 12:48:40Z puts them at the end of the claim's last body bullet): say whether each group reads as a body sentence of its claim and whether each §6.3 item is stated as it is. You judge the record, not acceptance.
- **The flag dispositions (record §6.6):** the 37 copies-check flags on changed lines, 33 on change-log rows L508–L512 and 4 on §8.202 .6 L87, all "false alarm". Rerun `claim_copies_check.py` on 08.202–08.204 and say whether each disposition is **supported**.
- **Restatements inside the sections** (title excepted, which is batched): the .1, .5 and .6 items and the claim headers and bodies that restate an edited K-C claim. Name any that still carries replaced wording. Any copy in the index, map or summary that now reads as a stronger agreement than its corrected claim: list it as a **batch candidate for promotion to K-C** (the decision of 13:36:40Z, P1); do not fix it.
- **The batch rows are not judged** (see State): copy and form rows, and the title, index, map and summary sites of #32 and #41–#43.
- **The window records:** the three WINDOW-NOTES notes and `08.99-change-log.md` rows L508–L512 match the edits they record; nothing earlier in those files changed.
- **R3:** run `inbound_citations.py` on §8.202, §8.203 and §8.204 and on the claims changed; name any line outside the Part that restates a corrected K-C wording and has no disposition.
- **The gate and the commit:** the record says the Part was committed after the GE's gate passed, before the verifier. Say only whether the record states this as your files show it.
- **Read everything listed.** You must read everything listed, and you state, in the reading statement, what you read of each listed item. If you do not read an item, the report is not accepted.
- **Exact wording, in one round.** You judge **fidelity, never the finding**, and never severity. For any row not faithful or faithful in part, give the exact wording that would make it faithful, as an old string (copied from the file as it now stands, long enough to occur once in that file) and a new string, labelled F1, F2, …, with its file. Mark any optional fix as optional. Edits must stay within one line. Write each fix in the form **Fn.** `path` (Lnn), then "- Old: `…`" and "- New: `…`" on their own lines.

## Report
Begin "S0755–S0786 PART 4 VERIFIER REPORT". Open with your starting context and the State check. Then:
- **Edits table:** edit # · finding · source or home read · judgement · phrase · counter-evidence search · reason / exact fix. Write each row's number alone in its first cell (for example "#7").
- **VERIFY-FIRST table:** finding · defect exists (yes / no / in part) · evidence.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix; then the places outside §8.202–§8.204.
- **Dispositions table:** item · supported / not supported · phrase · reason (including the record's own account and the commit order).
- **R3:** your disposition.
- **Exact fixes:** F1, F2, … each with its file, old string and new string.
- **Summary:** counts (edits judged; faithful; faithful in part; not faithful; dispositions not supported).
- **Reading statement:** for each file and passage listed under "Files you may open", say read whole, read in part (which lines), or not read. If any listed item is not read, the report is not accepted (the Principal's decision 12:44:47Z).
- **Your own deviations:** any command that did not name each file by its full path written out literally, or any file opened outside the list; "none" if none.

End with **every file you opened and every search and command you ran**. Deliver the report once, as text. The Governance Engineer saves it verbatim as `VERIFIER-REPORT-PART-4.md`, with its sha256.
