# Frozen copy for consolidation S0622–S0647: build and verification record

| Field | Value |
|---|---|
| Built | 2026-12-02T15:13:25Z, by the Governance Engineer |
| Authority | the Principal's prompt opening the consolidation, item 2 (sent, addendum 2026-12-02T15:05:32Z): not a planted-gap consolidation; the copy equals the working book; built and verified file by file by the Governance Engineer (Rulebook v1.5 §12, last bullet) |
| Freeze point | commit `4293ca241` (the Professor's preparation: briefs, summary block 13, rotation row, counts line) |
| Location | `06-theory/manuscript/review/CONSOLIDATION-S0622-S0647/BOOK-UNDER-REVIEW/` |
| Files | **323** |
| Manifest sha256 | `3e2671bea7e3b7469bc5391da456ac4a4348cf44f720fe4e0b6239ea146c113e` (sha256 of the sorted lines "<file sha256>  <path>") |
| Check | `check_frozen_copy.py` (F1–F5; sha256 `a19df55244a12785f8eddef884792bdc2c49a8aa0323a1cb455bd1fb65b2f80d`), written before the copy |

## What the copy holds (the rule of the S0571–S0596 and S0597–S0621 copies)

- `06-theory/` top files, without the handovers: CONCEPT-REGISTER.tsv, EXTERNAL-SOURCES.md, PRINCIPAL-TESTIMONY.md, RESEARCH-PURPOSE.md, THEORY-MAP.md;
- the manuscript's top files: BASELINE-REVISIONS.md, BOOK-OUTLINE.md, CHAPTER-PLAN.md, TARGET-TOC.md, TODO-TRIAGE-S0100.md;
- every file of each `chapter_*` folder, never its `review/` subfolder; every file of `SUMMARIES/`;
- the four book tools: `tmp/tools/book_search.py`, `book_synonyms.tsv`, `qualifier_check.py`, `term_concordance.py`.

The previous copy held 306 files; the 17 more are §8.163–§8.179.

## How it was built and verified

- Each file written from the freeze commit's own blob (`git show 4293ca241:<path>`), not from the working tree.
- Verified file by file: every file byte-identical to its blob at `4293ca241`; none missing, none extra; no `00-access` path and no handover in the copy (F2–F4).
- No plant, no edit: this is not a test consolidation.
