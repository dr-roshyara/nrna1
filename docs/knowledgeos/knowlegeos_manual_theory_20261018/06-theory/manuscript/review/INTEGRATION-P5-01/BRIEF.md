# P5 integration, unit 01: the section map of §8.12–§8.187 and the Part II primitive table

*2026-12-03. The Professor. Rulebook v1.6 in force since 2026-12-03T11:46:11Z. **Header corrected at the Principal's request** (acceptance `445017206`): it first read "Rulebook v1.5 in force; v1.6 not yet activated", which was wrong when this brief was written.*

## Authority

- The Principal, 2026-12-03: "P5 is authorised to run now, before activation." (P5 as in `06-theory/RESEARCH-STRATEGY-PROPOSAL-20261203.md` §4, corrected `88c4094b6`.)
- The Principal's answers, 2026-12-03: the first unit is **"Map, then Part II"**: (1) map §8.12–§8.187 to the Parts of TARGET-TOC; (2) write Part II's missing primitive table. Review: **one blind reviewer + the GE**.
- Q7 (2026-12-03T10:47:44Z): reading held until v1.6's activation; the hold ended with the activation at 11:46:11Z *(corrected; this line first read "Q7 … stands: reading holds")*. **P5 opens no corpus source**, moves no reading position, and changes no rule.

## What it produces (in this folder)

1. **`SECTION-MAP.tsv`** — columns `section · file · parts · basis`. One row for each of the 175 section files §8.12–§8.187 (§8.99 does not exist: 08.99 is the change log). `parts` is a comma list from I, II, III, IV, V, VI, A, B (TARGET-TOC; Ch. 8 is split across III and V by DB-4, other parts where a section's claims belong there). `basis` names what the mapping rests on: the section's claim headers or its index row (08.00), never a source.
2. **`PRIMITIVES.tsv`** — columns `primitive · bearer · book_locations · concept_ids · register_status · independence · state · notes`. One row per candidate primitive of BOOK-OUTLINE §1 (the "candidates added by the corpus" row gives two rows, Visibility and Standing), plus any candidate the map finds in §8.12–§8.187, each such addition named in notes with its § location. `register_status` copies the register's status for each concept ID, in the same order. `independence` states the independence model (TARGET-TOC Part II: "an independence model or a 'not tested' mark") or "not tested". `state` ∈ holds · provisional · mostly refuted · missing, as BOOK-OUTLINE's marks.
3. **`PART-II.md`** — the integration text: one short subsection per primitive, stating only what the book and the register already settle, each sentence citing a § line or a concept ID, with the open forks named. Missing items (the F13 attribute signature; the glossary of qualified terms, M10) are listed as missing, not written.
4. **`STAGE-RECORD.md`** — what was done, deviations, and anything the writer could not decide.

## Acceptance checks (written first)

`tmp/tools/p5_integration_check.py`, with `tmp/tools/test_p5_integration_check.py` (19 tests). Before the work: **RED** (both artefacts missing). The unit is not complete until it exits 0. The checks:
- the map covers exactly the 175 sections, with the right file names, valid parts and a basis for each;
- every BOOK-OUTLINE §1 candidate has a row; every row has a bearer (or "open" with its fork), an independence entry, and at least one § location that resolves to a section file;
- every concept ID exists, and its status is copied exactly from the register;
- **no upgrade:** "holds" needs at least one VALIDATED concept; a row with no concept ID can only be "missing" or "provisional"; a listed INVALID concept must be said so in notes.

**Judgement items, for the blind reviewer** (not mechanical): each mapping's fit; each bearer; each independence model; that PART-II.md states nothing stronger than its citations; that no theory claim is written from a scan or from an unread source; that open forks stay open.

## Rules

- Inputs: the register, THEORY-MAP, BOOK-OUTLINE, TARGET-TOC, RESEARCH-PURPOSE, the chapter files and indexes. **No corpus file.** Not `00-access/`, not the decision record, not BOOK-UNDER-REVIEW, not `review/` folders' sealed or plant material.
- **Nothing in the book is edited** at this unit: no section, index, map, register or outline line changes. Proposed changes to those go in STAGE-RECORD as proposals.
- Own files staged by name; commit subjects end "(no story applies)".

## Then

Blind review (one reviewer, with a written commission listing the files it may open), its report saved verbatim with its sha256; the Professor verifies each finding and settles it in this folder; the GE checks the acceptance checks and the record. Stop after that, for the Principal.
