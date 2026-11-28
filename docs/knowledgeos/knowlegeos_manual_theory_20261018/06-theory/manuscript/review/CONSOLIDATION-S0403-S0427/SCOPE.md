# Consolidation S0403–S0427: scope (fixed before the reviewers start)

*2026-11-27. Due after S0427 (Rulebook v1.4 §12): the range S0403–S0427 holds 23 allowed sources (S0414 and S0422 are not on the allowed list). Windows C112–C117. **No planted-gap test at this consolidation** (Rulebook v1.4: every second consolidation; the next, S0428–S0452, is prepared under K1). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; where it differs from the Principal's decision record, the record wins.*

**The object** is the frozen copy `BOOK-UNDER-REVIEW/`, and only it. Line numbers below are those of the copy.

## 2.1 Sections in scope (in the copy)
- **Rotated, in full: Ch. 0 and Ch. 1** (the third cycle: those reviewed longest ago first; last reviewed in full at the consolidation S0253–S0277): `chapter_00/` all files, `chapter_01/` all files including `01.99-change-log.md` and `TODO.md`.
- **Written in C112–C117:** `chapter_08/08.106-…` to `chapter_08/08.111-…`, in full; their rows in `chapter_08/08.00-index.md` (L121–126); the change-log rows `chapter_08/08.99-change-log.md` L145–156.
- **The Principal's decisions of 2026-11-27, as applied:**
  - `chapter_09/09.22-…` the passages that record them: L18 (item 4), L60 (result), L106 (class K), L118 and L122 (rows 7 and 10a), L160–170 (§9.22.6: Req's call identity; deliverable 1; T9-03);
  - `chapter_09/09.00-index.md` row 9.22 (L32); `chapter_09/09.99-change-log.md` L108–109; `chapter_09/TODO.md` T9-03 (L13);
  - `06-theory/RESEARCH-PURPOSE.md`: deliverable 1's restatement (L35–36) and the minimality test (L46). *(At settlement, I-06: the restatement is at L37.)*
  - The question for each: does it record the decision as made, and nothing beyond it?
- **THEORY-MAP:** the window lines C112–C117 (L280–285), the reading position (L460), the turn-2 line (L468), and the notes on the open warrant display fork (L476–482). *(At settlement, I-06: L476–479 are other forks, L480 is a heading; the warrant-fork notes are L481–482.)*
- **Chapter summary** (K3): `SUMMARIES/08.SUMMARY.md` block 5 (§8.106–§8.111), written for this consolidation: does each statement restate a settled section, without adding a result? *Unchecked, listed by name:* blocks 1–3 (not yet written), `SUMMARIES/09.SUMMARY.md`, `SUMMARIES/10.SUMMARY.md` (chapters not in scope), `SUMMARIES/THEMES.md` (updated at settlement, K4). There is no summary of Ch. 0 or Ch. 1 yet: say so if one is due.
- **SEQ order** of Ch. 0 and Ch. 1: does each follow a reading order in which nothing is used before it is introduced?

## 2.2 Repair of C115 W-01 (the Principal's ruling, 2026-11-27, binding)
*"Settle C115 with the fix in §8.109, correct §8.110 before its brief, finish C116–C117, and repair the settled lines at the S0403–S0427 consolidation, with a note on each. The consolidation reviewers rebuild the list of affected lines themselves from the working book, not from W's list alone, and report any line W's list missed."*
- **The finding:** the book defines "the identity link" as **I11, the actor–holder link** (§9.12 L29). Settled Chapter 8 text since about §8.89 is reported to read it as **meaning-identity of items**, among others in §8.104 C3's class "moved to an unrecorded input".
- **The task (reviewers C and D, independently, on the copy):** rebuild from the whole copy the list of every line that uses "identity link", or an equivalent phrase (for example "meaning-identity", "the identity input", "the link"), and classify each: **actor–holder sense (correct)** · **meaning-identity sense (misread)** · **ambiguous**. Search every chapter, the index rows, `THEORY-MAP.md`, `CONCEPT-REGISTER.tsv` and the summaries. For each misread line propose the correction (with the class "not built" where meaning-identity is the subject). Then compare your list with **W's list**, which is given here, and report lines W missed and lines W listed that you judge correct:
  > W's list (C115 REVIEW-REPORT, W-01): §8.89 L41, L65; §8.91 L109; §8.93 L91, L93; §8.94 L70, L72; §8.96 L91; §8.101 L54; §8.103 L33, L56; §8.104 L26, L64 (C3's three-class title); §8.108 L38, L46; index L119, L124; THEORY-MAP L278. Used correctly (actor–holder): §8.77 L60, L123; §8.89 L39; §8.91 L38. *(W's line numbers are of the working book on 2026-11-27 before C115's settlement; the copy may differ by a few lines.)*
- **Also for D:** CON-0236's wording ("unambiguous form fixes an act's force", §8.17 C7): does it need restricting to the form of a governance act in its channel (C115 W-05)? And §8.14 C2's "non-constitutive" read as "non-generalized" since §8.105 C3 (C117 appendix): is that an error, and where?

## 2.3 Concepts
- **Concepts homed in Ch. 0 and Ch. 1** (the copy's register, `book_location` in `chapter_00`/`chapter_01` or §0.x/§1.x): a verdict for each (kept / restated / status change proposed), with the evidence. **Role (W8):** propose a role for each, for the register's role column, which is filled when a concept is next reviewed.
- Concepts **cited** in §8.106–§8.111 are checked for correct use only.
- No concept is homed in §8.106–§8.111.

## 2.4 Coverage basis (by name)
- `review/C112-S0403-S0405/STEP1-INVENTORY.md`; `review/C113-S0406-S0409/STEP1-INVENTORY.md`; `review/C114-S0410-S0415/STEP1-INVENTORY.md`; `review/C115-S0416-S0420/STEP1-INVENTORY.md`; `review/C116-S0421-S0425/STEP1-INVENTORY.md`; `review/C117-S0426-S0427/STEP1-INVENTORY.md`.
- Nothing else from the review folders (apart from the role criteria, REVIEWER-NOTE item 9). For Ch. 0 and Ch. 1 no window inventory applies.

## 2.5 Sources
- In index order, all on the allowed list: S0403–S0427 (not S0414, S0422). S0423 is a Word file: read it, if needed, by extracting the text of `word/document.xml` with `python3 -I` and `zipfile` in your scratch directory (it is the same text as S0421). Others only from `CORPUS-ALLOWED.tsv` (`/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`).
- Ch. 0 and Ch. 1 cite earlier sources: open only those on the allowed list.
- Outside books the sources cite are not opened; their authors are not reproduced.
- **Never:** S0155, S0156, S0157, S0161, S0170, S0174, S0233, S0249; S2444 (needs a ruling); `docs/knowledge_tranfer/*`; `docs/knowledgeos/chronological-read/*`; sealed, hold-out or quarantine files.

## 2.6 Budget
- About 60 minutes of review per reviewer. Out-of-scope observations are one line each. What cannot be covered is reported, not skimmed.

## 2.7 Coverage plan

| Section(s) | Read in full by |
|---|---|
| Ch. 0 (all, about 470 lines); Ch. 1 `01.00`–`01.12` (about 820 lines); concepts homed there; SEQ order of Ch. 0 | reviewer A |
| Ch. 1 `01.13`–`01.17`, `01.99`, `TODO.md` (about 1,230 lines); concepts homed there; SEQ order of Ch. 1 | reviewer B |
| Ch. 8 `08.106`–`08.108` and index rows L121–123; change-log rows `08.99` L145–150; **the W-01 list, rebuilt** (§2.2) | reviewer C |
| Ch. 8 `08.109`–`08.111` and index rows L124–126; change-log rows `08.99` L151–156; the 2026-11-27 decision passages (§2.1); THEORY-MAP L280–285, L460, L468, L476–482; `SUMMARIES/08.SUMMARY.md` block 5; **the W-01 list, rebuilt** (§2.2); CON-0236 and §8.14 C2 (§2.2) | reviewer D |
| Verification and integration of A–D, including the comparison of C's and D's W-01 lists | the integration reviewer |

## 2.8 Measures (window size W3 and role classification W8, re-checked here by the Principal's decision of 2026-11-11)
For every finding in §8.106–§8.111, reviewers C and D record: the **window** (C112–C117); the **source** (S-ID) or "none"; whether the text is **settlement text** (marked "(Restated at review: …)", "(Added at review …)", "(restated at review, W-nn)", or an R3 note) or **draft text**; and the **role** of the item (core · application · supporting · record of the estate, as tagged), and whether the tag is right. The Professor compiles, at settlement, per window against C106–C111: findings per source, findings per 1,000 lines, findings in settlement text, and findings on one-line items against claims.
