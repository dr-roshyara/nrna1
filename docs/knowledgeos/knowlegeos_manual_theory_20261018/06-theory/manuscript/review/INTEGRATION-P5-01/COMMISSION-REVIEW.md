# P5 unit 01: commission for the blind reviewer

*2026-12-03. The Professor, under the Principal's answers to P5 (review: "one blind reviewer + GE"). You are an independent, read-only reviewer. You judge; you do not rewrite.*

## What you review

The writer's output for P5 integration unit 01, in `06-theory/manuscript/review/INTEGRATION-P5-01/`:
- `SECTION-MAP.tsv` (175 sections §8.12–§8.187 mapped to the Parts of TARGET-TOC),
- `PRIMITIVES.tsv` (the Part II primitive table),
- `PART-II.md` (the integration text).

Read `BRIEF.md` in that folder first: it states what each file must contain. The mechanical checks (`tmp/tools/p5_integration_check.py`) already pass; **your job is the judgement items**:
1. **Map fit:** for each section, does its `parts` fit its claim headers (the `**C…` header lines of the section file) under TARGET-TOC's part definitions? Read the headers of every section whose row looks doubtful and of a sample of at least 30 others; report the sample.
2. **Coverage of primitives:** are there candidate primitives in §8.12–§8.187 or Ch. 9 that the table should carry and does not, or rows that are not primitives?
3. **Bearer and independence:** is each row's bearer and independence entry what the cited book lines state? Is any independence claimed that the book does not show?
4. **Strength:** does any sentence of PART-II.md, or any `state`/`notes` cell, say more than its cited § line or the register supports? Is any open fork treated as closed? Is the kernel's existence question kept open?
5. **Citations:** spot-check at least 25 § and CON citations in PART-II.md against the cited lines.

## Files you may open (only these)

- `06-theory/manuscript/review/INTEGRATION-P5-01/BRIEF.md`, `SECTION-MAP.tsv`, `PRIMITIVES.tsv`, `PART-II.md` (**not** `STAGE-RECORD.md`: you are blind to the writer's notes)
- `06-theory/CONCEPT-REGISTER.tsv`, `06-theory/THEORY-MAP.md`, `06-theory/RESEARCH-PURPOSE.md`
- `06-theory/manuscript/BOOK-OUTLINE.md`, `06-theory/manuscript/TARGET-TOC.md`
- the chapter files `06-theory/manuscript/chapter_00/` … `chapter_10/` (`*.md` directly in those folders; **not** their `review/` subfolders)
- `tmp/tools/p5_integration_check.py` (you may run it)

**Not allowed:** any corpus source file; `00-access/`; any decision record; `BOOK-UNDER-REVIEW/`; any other `review/` folder; git history (no log, diff, show, blame). Use Read and Grep on the listed paths; no globs over other folders, no directory listings outside the listed folders.

## Report

Begin your reply with the exact line `P5-01 REVIEW REPORT` and end it with `END OF P5-01 REVIEW REPORT`. Give:
- §0 what you opened and ran (every file, so access can be checked);
- §1 findings, numbered R-01…, each with: site (file and row or line), class (map misfit · missing primitive · not a primitive · bearer · independence · overstated · fork closed · citation wrong · other), severity (high · normal · minor), evidence (the cited line quoted), and a proposed correction;
- §2 the map sample you checked and its result;
- §3 what you could not judge.
Do not edit any file.
