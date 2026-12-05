# Consolidation S0724–S0754, stage 2 Part 4: settlement verifier (commission)

*2026-12-05. Rulebook v1.7 §6.5 item 2 (`03-methodology/RULEBOOK-v1.7.md`, in force): a consolidation settlement has one verifier for each stage-2 Part, on Sonnet, and no second verifier. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Authority: the Principal's decision 2026-12-05T13:39:11Z (Q1: the settlement proposal approved as proposed, its §12 one verifier per Part; Q2: S-09 and S-10 as corrections of record), and the decision 2026-12-05T16:57:59Z (§8.197 L61, S-26's reassessment, added to Part 4 as one more site). Parts 1, 2 and 3 are committed (`b0edb3e3b`, `cc6ce1c1b`, `5d3a7c074`). Commissioned by the Governance Engineer (nrna1-bf), who confirms your access and evidence and does not verify. The check of this commission is `00-access/consolidations/S0724-S0754/check_part4_verifier_commission.py`, written before it (you may not open it). All paths are relative to `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `/`; use the full path in every command.*

## Independence
You are not the editor (the Professor), and not the author of any wording you verify: the Professor; reader D, reader D2, reader G and reader H, whose findings and wording Part 4 settles; the integration reviewer. You are not a reader or the integration reviewer of this consolidation, and you have verified no other Part. You are a fresh session. If any of this is not true, say so and stop. Disclose your starting context (instruction files, repository state, recent commit subjects, any injected text) and any outcome of this consolidation it showed you, and say whether you used it.

## State
Part 4 is on the **working book, uncommitted**. You verify exactly this state. Before anything else, compute the sha256 of each file below and compare; if any differs, say so and stop.

| File | sha256 |
|---|---|
| `06-theory/manuscript/chapter_08/08.197-chapter-one-as-an-observation-an-intermediary-and-two-layers-an-ideal-revised-by-the-knower-and-possibility-tests-called-validation.md` | `a46188f1ca3e812df42c7d72844ae5c610377aedd05bc594b56efab8c173e6ce` |
| `06-theory/manuscript/chapter_08/08.198-krishna-and-the-saarathi-role-the-frame-kept-with-the-knower-relevance-kept-from-knowledge-and-zero-applied-to-the-model.md` | `24fd36ebb5d5388f4091f308bd592c959486b1bc785cc947d480e7532e98d91c` |
| `06-theory/manuscript/chapter_08/08.143-kernel-preserves-regimes-reason-agreed-in-direction-with-a-kernel-that-also-evaluates-a-preservation-substrate-in-part-and-epistemic-attestation-in-form.md` | `b0340fcd12a54dcebff03c87a3fc649f1cdd0ecbfe60acaa96ed5c58e47c1273` |
| `06-theory/manuscript/chapter_08/08.00-index.md` | `1894db9a5c97f2b3590be32444bf933aa3b5c1da3c3e9a469cf6d62fd9254994` |
| `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` | `e855725be37aec8acb5c060cc66b5f8b18423ee9cca5b0f4a7b62cc38c5511c6` |
| `06-theory/THEORY-MAP.md` | `af5dd03bc3e3c425e0f7a1f5aa14b3748905b6807837c6899d49c77028f88a09` |
| `06-theory/manuscript/chapter_08/08.99-change-log.md` | `a4d8de370d84bc44698784f4b5af7a87ebf0f5609b9b57c95a6c39ca36070623` |
| `06-theory/manuscript/review/C203-S0737-S0745/WINDOW-NOTES.md` | `8b972d032152e7484454dacb7663b47cf6aea3fc58d20468429331ae402833ea` |
| `06-theory/manuscript/review/C204-S0746-S0754/WINDOW-NOTES.md` | `5fd492f2a4984e8c3e8b28bd676f42d86d6c85b0d89dbc543873c85444cffe4b` |
| `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-4.md` | `72938940c0547b50b00ed2d998538d9c80ad4dbada954a5076b35638f61fdc30` |

**Where the before-text is.** The frozen copy is `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/BOOK-UNDER-REVIEW/` (paths inside it mirror the lane root).
- **08.198 and 08.143:** the copy holds the before-text.
- **08.197:** the copy holds the before-text, with **one exception**. **L20** of the copy differs from the before-text. It is a plant site of this consolidation's planted-gap test, settled at stage 1. Part 4 does not edit L20, and at that line the working book holds the before-text. Do not judge the copy's L20.
- **The S-33 plant site, §8.193 L54,** is not in Part 4's files. Its no-change disposition (record §3) is judged as any other non-edit disposition, against the working book.
- **08.00-index, 08.SUMMARY, THEORY-MAP and 08.99:** Parts 1–3 changed other lines of these files, so the copy predates them. The before-text is **the working book's committed state, not the copy**. Use:
  - the record's **§2**, which gives the before and after of every edited copy line verbatim;
  - 08.99 L1–L454, which are unchanged.
  The copy is still the before-text for any line Parts 1–3 did not touch.
- **The two WINDOW-NOTES files are not in the copy.** Part 4 appended one bullet to each (record §0 and §2); the rest of each file is its before-text.

## Files you may open: only these
1. **Method:** `03-methodology/RULEBOOK-v1.7.md` and `03-methodology/REVIEWER-INSTRUCTIONS.md`, whole.
2. **The change record:** `06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-4.md`, whole (§0–§7).
3. **What the edits answer**, in the same folder:
   - `REPORT-D.md`, `REPORT-D2.md`, `REPORT-G.md`, `REPORT-H.md`, whole;
   - `INTEGRATION-REPORT.md`: §1 (the S- rows), §2, §3 (R3, including its row on §8.197 L61), §9, §10 and §16 (open points of the span's settlements);
   - `SETTLEMENT-PROPOSAL.md`: §2, §3, §4, §5, §6, §8 (Part 4), §12 and §13 (Q2);
   - `STAGE2-PART-3.md`, only its §3 bullet on §8.197 L61 and its §8.3 (P-1), for what Part 3 settled at §8.196 C2, the claim L61 cites.
4. **For each edit, its source passage and its home, whole:**
   - the 10 files of the State table, and the before-text named above;
   - `06-theory/manuscript/BOOK-OUTLINE.md`, rows L222 and L223 (the deferral);
   - the two window folders' `WINDOW-NOTES.md` only;
   - every book section, register row and TODO row named in the record's "Read" column or cited by an edit (for example §5.4, §8.142, §8.143, §8.188, §8.192, §8.193, §8.195, §8.196, and Ch. 1 §1.14), each opened by its own full path, found through the chapter's index (`06-theory/manuscript/chapter_NN/NN.00-index.md`) by fixed-string search;
   - `06-theory/CONCEPT-REGISTER.tsv`, for the rows an edit names;
   - the sources the record names (among them S0730, S0734, S0737–S0741, S0743, S0745–S0749, S0754), located **only** through `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives; a source without a row you may not open). Read each passage whole, and every other passage of the same source that an edit restates.
5. **R3 and tools.** You may run these, writing only to your session scratchpad:
   - `tmp/tools/inbound_citations.py` (the record's targets "§8.197 C1" … "§8.198 C3", one per argument);
   - `tmp/tools/line_ref_check.py`, `tmp/tools/mechanical_checks.py` and `tmp/tools/register_home_check.py`.
   You may also open each file:line those tools list, by its own path. Do not run `corpus_quote_check.py` (it reads a file on the Never list).

## Never
- `00-access/`.
- No git history of any kind (no `git` command at all).
- `REPORT-A.md`, `REPORT-B.md` and the SHA256 files of all reports.
- The readers' and the integration's commissions (`COMMISSION-*.md`, `INTEGRATION-COMMISSION.md`), every `VERIFIER-COMMISSION-PART-*.md` other than this one, and every `VERIFIER-REPORT-PART-*.md`.
- `STAGE2-PART-1.md` and `STAGE2-PART-2.md`, and `STAGE2-PART-3.md` beyond the parts named above.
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
- **Each edit E1 to E41 of the record's §1** (span findings at §8.197, §8.198, their rows, and S-34 at index L203 and S-35 at §8.143 L49): judge it **faithful**, **faithful in part** or **not faithful**.
  - Quote the phrase you read.
  - Search for counter-evidence and record the terms or lines searched, what you found, and the limit of the search.
  - Does the edit represent the source or home accurately, and keep its qualifications, scope, labels, conditions, modals and relationships? Read each passage **whole**.
  - Check every quotation and every line number an edit adds or changes against its line (`line_ref_check.py` may help; its pass is evidence of strings, not of fidelity).
- **VERIFY-FIRST** (record §1.2): S-07 at index 213 and summary 420; S-18 at §8.197 L105 and L91. For each, confirm against the before-text, the source and the home that the defect named exists, before you judge the edit's fidelity.
- **The edits whose wording is the Professor's** (record §1.1): E5, E7, E12, E15, E17, E18 and E39. Judge them as any edit, and name what the Professor added. In particular:
  - **S-18's conclusion** "ill-typed or trivially empty as written" (E7, E17, E18): does it state what follows from the premises under each reading, without choosing a universe the home does not choose?
  - **§8.197 L61, S-26's reassessment** (E15; added by the decision of 16:57:59Z): does the new description of S0734's S*_t agree with §8.196 C2 as Part 3 settled it, and does the pairing "in form only" still stand on the sources?
  - **S-37 recorded in the C1 header only** (E5), and **S-28 adapted at L58** (E12).
- **The S-08 removals** (E2–E4, E6, E16, E19, E20, E22, E23): does each removal leave the section's claims, labels and pointers intact, and does each moved text stand **verbatim** in the window notes?
- **S-09 and S-10** (08.99 L483, L484): are they corrections of record as Q2 (i) decided, with a new row naming each fault, the old rows L394 and L395 kept unchanged as history, and S-10 correcting the record only? C204 §10 point 1, whether §8.198 C3 should state the product-order result, **stays open**: say whether any edit touches its substance.
- **The 08.99 rows** (L455–L484) and **the record's §2**: each before and after matches the line it records, and the summary row matches the record.
- **Every restatement of each edited claim or concept:** the copies the record edits, and any other title, .1 item, header, body, .5, .6, index row, summary line, map line or TODO row that restates an edited claim. Each must carry the same wording, conditions, modals and qualifiers as what it restates, and none may still carry replaced wording. Name every one that does not.
- **The non-edit dispositions of the record's §3 and §1.1**:
  - the S-33 plant-site no-change (§8.193 L54);
  - §8.198 L59;
  - §8.143 C1's claim lines and §8.148 L47, carried;
  - **BOOK-OUTLINE L223**, not changed in Part 4 but deferred to settlement, although proposal §8 lists it in Part 4's rows.
  Judge each **supported** or **not supported**, with the phrase read.
- **R3:** every entry the tool lists for the record's seven claim targets, each **read or disposed of by you**, with a reason (Rulebook v1.7 §6.5 item 2 (iv)); say whether the record's dispositions in §4 hold, reading the lines they rest on.
- **Exact wording, in one round.** You judge **fidelity, never the finding**, and never severity.
  - For any edit not faithful or faithful in part, give the **exact wording** that would make it faithful, so that it can be applied in one round.
  - For any disposition not supported, give the exact wording or reason that would settle it.

## Report
Begin "S0724–S0754 PART 4 VERIFIER REPORT". Open with your starting context and the State check. Then:
- **Edits table:** edit · finding · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **VERIFY-FIRST table:** item · defect exists (yes / no / in part) · evidence.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix.
- **Dispositions table:** item · supported / not supported · phrase · reason (with S-09, S-10 and BOOK-OUTLINE L223).
- **R3:** your disposition of every entry.
- **Summary:** counts.

End with **every file you opened and every search and command you ran**. Deliver the report once, as text. The Governance Engineer saves it verbatim as `VERIFIER-REPORT-PART-4.md`, with its sha256.
