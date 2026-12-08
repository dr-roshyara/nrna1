S0755–S0786 PART 6 VERIFIER REPORT

**Starting context.** Fresh session; I am not the editor, an author of any verified wording, a reader or integration reviewer, or the verifier of another Part. Independence is process independence. Repository instruction files were auto-loaded; none was used to judge any row. Date 2026-12-08.

**State check.** One `sha256sum` command named all 39 files by full literal path. Every hash matches the commission's table (including `SETTLEMENT-DIFF-PART-6.txt` 132e0a9a… and `STAGE2-PART-6.md` 14f954a8…). Nothing differs.

**Verified facts.**
- Every diff hunk is a one-line "-"/"+" pair in the 34 files, plus one appended row in each of the three change logs. Line counts are kept.
- The record's counts are right: 43 recognized, 2 de jure, 1 as-form, 1 A-07, 3 non-edits; 47 edits.
- Every "was" annotation gives the old words exactly. Layout-only exceptions: P6-07 and P6-49 have nested asterisks inside the italic annotation, and P6-24 and P6-18 split a sentence with the annotation.
- Rulebook v1.7 contains no "entry 52a" (`grep -F '52a'` returned nothing).

## Sites table

Counter-evidence search "S" applies to every row. I read the line with the hunk's neighbouring lines and the claim header, for dropped qualifiers (only, in form, in direction, in part, for X, conditionally, modals) and further A1 uses in the claim. I found none dropped by the edit. The search is not exhaustive.

Reading test (§1.6 L13–21; §9.12 L59): a violable or norm-against-norm line takes de jure; a property of the record's form takes as-form; who may change recognized standing takes recognized.

| Row | Reading named | Home read | Judgement | Phrase | Reason / fix |
|---|---|---|---|---|---|
| P6-01 | de jure | §1.6; §9.12 L59; §5.5 C3 whole | faithful | "under A1-de-jure, standing ought to come only from an act … cannot violate A1-de-jure" | Violation language, so de jure. "ought" matches L59; "only" kept. |
| P6-02 | de jure | §5.7 C5 whole | faithful | "A1-de-jure says only an act ought to confer standing; it requires no reason." | A1 set against a stewardship norm ("states it as a norm about practice"). |
| P6-03 | non-edit | `08.00-index.md` L120; §8.105 C2; STAGE2-PART-1 L220 | supported | "defeat by evidence not in D, only acts change standing (C2)" | A copy of C2, which is scoped to D and cites §9.13.2. |
| P6-04 | recognized | §1.6; §8.04 C4 | faithful | "under A1-recognized (Ch. 1), only an act confers recognized standing." | The book's rule applied to "is X architecture?". |
| P6-05 | non-edit | §8.105 C2 L37–45 | supported | "in D only acts change standing." | Its own homes are §9.13.2 and §9.18.6 (c2). See choice 2. |
| P6-06 | recognized | §8.106.1 | faithful | "recognized standing changes only at recorded acts (A1-recognized);" | A .1 copy; "only" kept. It states the same proposition as L96 under another reading (see choice 2). |
| P6-07 | as-form | §1.6 L18; §9.12 L59, L64; §8.106.3 | faithful | "in D every standing change is labelled by a recorded act (A1-as-form)." | "for D" fits as-form; the wording is L18's. The line sits in §8.106.3, not a claim body. |
| P6-08 | recognized | §8.116 C1 | faithful | "In D, recognized standing comes only from an authorized recorded act (Q1; §1.2; A1-recognized)," | Qualifiers kept. |
| P6-09 | recognized | §8.117 C2 whole; §1.14 L362 | faithful | "recognized standing enters only from human acts (A1-recognized)." | A .1 copy; matches C2 L81 and §1.14 L362. |
| P6-10 | recognized | §8.117 C2 | faithful | "recognized standing comes only from a recorded act (A1-recognized)." | Next sentence unchanged. |
| P6-11 | recognized | §8.119 C1 | faithful | "Recognized standing comes only from a recorded act (Q1; §1.2; A1-recognized)." | Agreement on discovery. |
| P6-12 | recognized | §8.119 C1 | faithful | "recognized standing comes only from an authorised act (A1-recognized);" | Divergence kept. |
| P6-13 | recognized | §8.120 C1 | faithful | "recognized standing comes only from an authorised act (A1-recognized; Q1; §1.6);" | Citations kept. |
| P6-14 | recognized | §8.121 C1 | faithful | as P6-13 | As P6-13. |
| P6-15 | recognized | §8.121 C1 | faithful | "recognized standing comes only from an authorised act (Q1; A1-recognized)." | "agreement, one voice" kept. |
| P6-16 | recognized | §8.122 C2 | faithful | "recognized standing comes only from acts (Q1; A1-recognized)." | Qualifiers kept. |
| P6-17 | recognized | §8.123 C2 | faithful | "recognized standing comes only from an authorised, recorded act (A1-recognized)," | A .1 copy; divergence kept. |
| P6-18 | recognized | §8.123 C2 | faithful | "(Q1; A1-recognized;" | The "was" is exact. |
| P6-19 | recognized | §8.124 C1 | faithful | "(Q1; A1-recognized)," | "agreement by name only" kept. |
| P6-20 | recognized | §8.125 C1 | faithful | "(A1-recognized; Q1)." | Divergence. |
| P6-21 | recognized | §8.126 C1 | faithful | "(A1-recognized; Q1)." | The later "agrees with A1" is bare (see candidates). |
| P6-22 | recognized | §8.127 C1 | faithful | "(Q1; A1-recognized);" | Agreement kept. |
| P6-23 | recognized | §8.127 C2 | faithful | "it diverges: recognized standing comes only from an authorised act" | The condition kept. |
| P6-24 | recognized | §8.128 C3 | faithful | "(A1-recognized), and a verdict" | The annotation splits the sentence (layout only). |
| P6-25 | recognized | §8.128 C2 | faithful | "(A1-recognized)." | Qualifiers kept. |
| P6-26 | recognized | §8.129 C3 | faithful | "it diverges: recognized standing comes only from an authorised act" | The condition kept. |
| P6-27 | recognized | §8.129 C1 | faithful | "In sense (b), recognized standing comes only…" | The sense (b) restriction kept. |
| P6-28 | recognized | §8.130 front matter; C1 header | faithful | "(A1-recognized), and evidence confers none" | The line is front matter. "none" now reads as no recognized standing, matching §8.06 C6. |
| P6-29 | recognized | §8.130 C2 | faithful | "in sense (b) recognized standing comes only from an act" | Sense (b) kept. |
| P6-30 | recognized | §8.141 C3 whole | faithful | "Recognized standing comes only from a recorded act under a grant (A1-recognized; §9.10 Q1):" | The grant condition kept. |
| P6-31 | recognized | §8.142 C1, L98 | faithful | "recognized standing comes only from recorded acts (A1-recognized)." | Matches the corrected L98. |
| P6-32 | recognized | §8.143 C1 | faithful | as P6-31 | As P6-31. |
| P6-33 | recognized | §8.143 C2; §8.142 L98 | faithful | "Recognized standing comes only from recorded acts of grant holders (A1-recognized);" | Qualifiers kept. |
| P6-34 | recognized | §8.146 C1, C2 | faithful | "(§8.120 C1; A1-recognized);" | Matches C1's header. |
| P6-35 | recognized | §8.159 C1 | faithful | "recognized standing comes only from an act (A1-recognized, §1.6)." | An adviser's "settled" against the book's rule. |
| P6-36 | recognized | §8.161 C2 | faithful | as P6-35 | As P6-35. |
| P6-37 | recognized | §8.161 C3 | faithful | as P6-35 | As P6-35. |
| P6-38 | recognized | §8.162 C1 | faithful | as P6-35 | As P6-35. |
| P6-39 | recognized | §8.162 C2 | faithful | as P6-35 | As P6-35. |
| P6-40 | recognized (record); de jure needed | §1.6 L16, L21; §8.24 C1 whole | faithful in part | "That breaks the rule that recognized standing comes only from recorded acts (A1-recognized; ARCH-INV-1)." | "breaks the rule" is violation language, and the rule is an invariant. By the record's own ground for P6-01 it needs de jure. See F1. |
| P6-41 | recognized | §8.36 C1 whole | faithful | "(A1-recognized)." | A .1 copy; matches C1 L44. |
| P6-42 | recognized | §8.40 C3 whole | faithful | "Only an act confers recognized standing (A1-recognized)." | A derivation (Ded). |
| P6-43 | recognized (record); de jure needed | §8.43 C3 whole; §8.42 C2 | faithful in part | "it breaks A1-recognized (only an act confers recognized standing)" | A1 is set beside S0241's Art 3.2 ("SHALL") and "breaks" is violation language. See F2. Part 5's identical wording is not judged here. |
| P6-44 | recognized | §8.48 C5 | faithful | "(Int, from A1-recognized)." | Qualifiers kept. |
| P6-45 | recognized (record); de jure needed | §8.56 .1 item 4, C4 | faithful in part | "(which breaks the rule that only an act confers recognized standing, A1-recognized)" | Same ground as P6-40. See F3. |
| P6-46 | recognized (record); de jure needed | §8.56 C4; §8.37 L42 | faithful in part | "breaks A1-recognized, only an act confers recognized standing;" | Same ground. See F4. |
| P6-47 | recognized | §9.07 L96–108; §9.12 L59 | faithful | "A1-recognized (only an act confers recognized standing) \| yes \| CE reads acts; it performs none *(…)*" | It still reads as a three-cell table row and the annotation holds no pipe. The section asks about "violating the invariants", so de jure or as-form are arguable; the cell's reason fits recognized and is not contradicted. |
| P6-48 | A-07 wording | §1.2 L53; §9.08 L18, L73–75 | faithful | "has checkable form only if … labelled by a recorded act", §1.2 L53, necessary, not sufficient | A substring of §1.2 L53; `line_ref_check.py` gave no flag at L75. |
| P6-49 | recognized | §9.09 L57; §8.06 L82 | faithful | "*Ded (from A1-recognized):* only an act confers recognized standing (§1.6)…" | Matches §8.06 C6 L82. |
| P6-50 | non-edit | §9.12 L59; §1.6 L19 | supported | "(standing changes only by acts that occurred)" | The definition of A1-as-fact itself; a false hit. |

## The two choices

**(1) De jure verbs ("ought to come", "ought to confer"): faithful.** §9.12 L59 and §1.6 L16 use "ought". P6-01 still says "choose the reading that cannot violate the norm". P6-02 still compares two norms and keeps "only" and "requires no reason".

**(2) P6-03 and P6-05 non-edit against P6-07 as-form: not consistent on the record's stated ground.**
- The non-edits are supported on their own: Part 1 judged them, and the lines cite §9.13.2.
- P6-07's old words are the same kind of statement; the line cites §9.13.2 and says "for D".
- The record's distinction, "set against a source's view of change", applies equally to §8.105 L43 ("In S0399 evidence defeats; in D only acts change standing").
- P6-06 and P6-07 also give one proposition two readings inside §8.106 (recognized at L20, as-form at L96).
- P6-07 itself is faithful. The unequal treatment is for the Principal. Either apply as-form to P6-05 and index L120 (optional F5 and F6), or withdraw P6-07.

## Record deviations (§6.3)

- **Item 1 (P6-47 annotation in the last cell):** stated as it is and checked at §9.07 L104. The Intended string stands whole, and `09.99-change-log.md` L231 records it.
- **Item 2 (before-copies loop):** I cannot verify it from my files. It has no bearing on fidelity.
- **Item 3 (inbound citations not read line by line):** stated honestly, but its conclusion ("no citing line can come to disagree") is asserted, not shown.

## Dispositions (record §6.5)

`claim_copies_check.py` was rerun on the 34 sections: 1006 flags, as the record says. 12 flags are on `08.99-change-log.md` L519; the other two are `.1` L42 of §8.117 and `.1` L39 of §8.123.

| Item | Supported? | Phrase | Reason |
|---|---|---|---|
| 12 "false alarm" rows, 08.99 L519 | Supported in outcome; the cited rule is not | "A1-recognized ("only an act confers recognized standing"), except §8.106 L96 (P6-07), A1-as-form…" | "entry 52a" is not in Rulebook v1.7, and §4 L159 exempts only a change log's "before" text. The "after" cell is a copy under §4, but by hand it restates only A1's reading, carrying "only", and no flagged claim. The lacked qualifiers therefore do not apply. Corrected reason: F8. |
| 8.117 `.1` L42 (C2, "in part"), carried | Supported | "recognized standing enters only from human acts (A1-recognized)" | The "-" line has no "in part", so it was absent before Part 6. "in part" belongs to C2's trust-calibration clause, which the line does not restate. |
| 8.123 `.1` L39 (C1), carried | Supported | "recognized standing comes only from an authorised, recorded act (A1-recognized)" | The "-" line has neither qualifier. By hand, the line restates C2's divergence, not C1. |

## R3

- **P6-01:** §5.5 C3 has 11 claim-citing lines and 61 section-only lines (`05.06` L31; `09.10` L144, L228, L251; `09.11` L11, L68; `09.19` L40, L56, L75, L428; `BOOK-OUTLINE` L181). Those I read from the listing cite the must-do half, not the A1 sentence. Unaffected.
- **P6-02:** §5.7 C5 has 0 claim-citing lines and 33 section-only lines. A keyword search of the listing found nothing about C5. Unaffected.
- **P6-07:** the line is in §8.106.3, not a claim body. I ran the tool on §8.106 C1 (44 claim-citing lines) and §8.104 C2 (45). A keyword search found only §8.106 L96 itself and §8.177 L36, which does not restate the A1 wording.
- **P6-48:** the line is in the lead paragraph of §9.8.5, before M1. No claim holds it and the tool refuses a non-claim, so no run was possible.
- **Result:** I name no line outside the Part that restates the changed wording and has no disposition. This is limited to the keyword search above; I did not read the §8.106 C1 and §8.104 C2 listings line by line.

## Search (record §1) and gate (record §6.6)

- **Search:** the record states its patterns (eight phrases, case ignored), exclusions (review folders, the frozen copy, change logs, Ch. 1, Part 5's lines, hits whose window names a reading) and result (50 sites).
- **Gate:** §6.6 says the gate passed G0–G7 on the working tree before the commit, and that the commit id and gate output at HEAD are in the report to the GE. I cannot see the gate (it lives under `00-access/`) or the commit, so I cannot confirm the pass. What I can see is consistent: the hashes match, the diff is a pure one-for-one replacement, and each change log gained one row.

## Promotion candidates

These are lines outside the 50 sites that name A1 without a reading. I met them in diff context and greps; the list is not exhaustive.
- §8.120 L56
- §8.126 L61 (a second "agrees with A1" in the P6-21 line)
- §8.127 L74
- §8.128 L83 and L102
- §8.130 L91 and L95
- §8.48 L77
- §8.42 L72 and L77
- §8.43 L63
- §8.142 L96
- §8.146 L37, L38 and L39
- headers: §8.141 C3, §8.146 C2, §8.36 C1, §8.40 C3 and §8.43 C3 ("Ded against A1")

## Exact fixes

F1–F4 apply the record's own ground for P6-01: violation language needs de jure. If the Principal holds that "breaks A1-recognized" stands (as Part 5 treated §8.37 L42 and §8.42 L50), the four stand instead and P6-01's ground should be revisited. The fix strings add no line reference or quotation. F1–F6 old strings each occur on one line.

- **F1.** `06-theory/manuscript/chapter_08/08.24-a-role-is-read-from-the-record-and-a-store-change-is-not-a-provider-swap.md` (L45)
  - Old: `That breaks the rule that recognized standing comes only from recorded acts (A1-recognized; ARCH-INV-1).`
  - New: `That breaks the rule that standing ought to come only from recorded acts (A1-de-jure; ARCH-INV-1).`
- **F2.** `06-theory/manuscript/chapter_08/08.43-an-amendment-that-may-only-strengthen-and-a-gate-that-admits-without-a-recorded-act.md` (L62)
  - Old: `it breaks A1-recognized (only an act confers recognized standing)`
  - New: `it breaks A1-de-jure (only an act ought to confer standing)`
- **F3.** `06-theory/manuscript/chapter_08/08.56-a-normal-form-that-would-decide-identity-and-a-character-document-that-mirrors-the-records.md` (L27)
  - Old: `(which breaks the rule that only an act confers recognized standing, A1-recognized)`
  - New: `(which breaks the rule that only an act ought to confer standing, A1-de-jure)`
- **F4.** the same file as F3 (L62)
  - Old: `breaks A1-recognized, only an act confers recognized standing;`
  - New: `breaks A1-de-jure, only an act ought to confer standing;`
- **F5 (optional, choice 2).** `06-theory/manuscript/chapter_08/08.105-three-book-extractions-as-review-lenses-and-a-restart-that-separates-participation-from-identity.md` (L43)
  - Old: `In S0399 evidence defeats; in D only acts change standing.`
  - New: `In S0399 evidence defeats; in D every standing change is labelled by a recorded act (A1-as-form).`
- **F6 (optional, choice 2).** `06-theory/manuscript/chapter_08/08.00-index.md` (L120)
  - Old: `defeat by evidence not in D, only acts change standing (C2)`
  - New: `defeat by evidence not in D, in D every standing change is labelled by a recorded act (C2; A1-as-form)`
- **F7 (optional, layout).** P6-07 (§8.106 L96) and P6-49 (§9.09 L57): drop the inner asterisks inside the quoted "was" words. For P6-07, `was "*disagree for D on change*: standing changes only at recorded acts."` becomes `was "disagree for D on change: standing changes only at recorded acts."` P6-49 is analogous.
- **F8 (reason correction, `STAGE2-PART-6.md` §6.5, the 12 change-log rows).** Each line is made unique by its Claim and Lacks cells.
  - Old: `a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a)`
  - New: `the row's "after" cell restates only A1's reading ("only an act confers recognized standing") and no flagged claim, so no claim qualifier applies (Rulebook §4: a copy that restates no claim carries none)`

## Summary

- Rows judged: 50. Edits: 47, of which 43 faithful, 4 faithful in part (P6-40, P6-43, P6-45, P6-46) and 0 not faithful. Non-edits: 3, all supported.
- Dispositions: 14, all supported; for the 12 change-log rows only the cited rule is not supported (reason correction F8). 0 not supported.
- Choice (1): faithful. Choice (2): not consistent on the record's stated ground, with optional F5 and F6.

## Reading statement

| Item | What I read |
|---|---|
| Rulebook §4 | L151–171, whole, including L159. |
| Rulebook §6.5 | L179–210, whole. |
| `REVIEWER-INSTRUCTIONS.md`, Settlement verification | L117–203, whole. |
| `STAGE2-PART-6.md` | Whole. |
| `SETTLEMENT-DIFF-PART-6.txt` | Whole (574 lines, in pages). |
| `01.06-nothing-but-an-act-confers.md` | Whole. |
| `09.12-evaluator-inputs.md` | L55–64. |
| `09.13-the-evaluator.md` | L22–51 only. §9.13.2 continues beyond that, so I did not read all of it. |
| `01.02-authority-is-two-things-provenance.md` | L50–55. |
| `01.14-state-is-not-authority-roles.md` | L358–366. |
| `STAGE2-PART-1.md` | L218–221. |
| Each row's own line | All 50, in the diff. |
| Row claims read whole | §5.5 C3, §5.7 C5, §8.117 C2, §8.123 C1, §8.40 C3, §8.43 C3, §8.24 C1, §8.36 C1, §8.141 C3, §8.146 C1. |
| Row claims read in part | §8.105 C2 (L38–45); §8.04 C4, §8.106.3 and the other remaining row claims: diff hunk (about 3 lines either side) plus the numbered header by `grep`, not the full body. |
| Homes read whole | §8.06 L80–83, §8.142 L96–99, §8.36 C1, §8.37 L38–45, §9.08 L10–21. |
| Homes read in part | §8.42 (C2 header and "A1" lines by `grep`), §8.125, §8.127 L73, §8.129 L73, §8.120 L54, §8.159 L29 (hunk only), `08.00-index.md` L118–121 plus `grep -F` for filenames. |
| Change-log rows | `05.99-change-log.md` L41–42, `08.99-change-log.md` L518–519, `09.99-change-log.md` L230–231, each whole. |
| Tools | `claim_copies_check.py` run; `inbound_citations.py` run on four claims; `line_ref_check.py` run on `09.08` only. |

I did not read every listed claim body whole, so I do not write the closing phrase.

## Own deviations

- Opened outside the State table's files, for homes the commission names: `08.105-…`, `08.06-…`, `08.37-…`, `08.42-…`, `08.142-…`, `08.00-index.md`.
- One `sed` expression stripped a path prefix from a result listing; it built no file path.
- Every command named files by full literal path. No `cd`, loop, shell variable or glob.
- No git command. Nothing edited.

## Files opened and commands run

**Read tool:**
- The commission, `STAGE2-PART-6.md`, `SETTLEMENT-DIFF-PART-6.txt` (in pages)
- `RULEBOOK-v1.7.md` L151–212, `REVIEWER-INSTRUCTIONS.md` L117–203
- `01.06-…`, `09.12-…` L55–64, `09.13-…` L22–51, `01.02-…` L50–55, `01.14-…` L358–366, `STAGE2-PART-1.md` L218–221
- `08.00-index.md` L118–121
- `08.105-…` L38–45
- `08.06-…` L80–83
- `08.142-…` L96–99
- `08.146-…` L34–43
- `08.36-…` L38–52
- `09.08-…` L10–21
- `08.37-…` L38–45
- `08.117-…` L69–91
- `08.123-…` L42–64
- `08.40-…` L59–70
- `08.43-…` L58–71
- `08.24-…` L43–49
- `09.07-…` L96–109
- `08.141-…` L113–124
- `05.99-change-log.md` L41–42, `08.99-change-log.md` L518–519, `09.99-change-log.md` L230–231

**Bash:**
- `sha256sum` on the 39 files.
- `grep` for headers, `grep -F 'Settlement verification'`, `grep -F '52a'` (no hit).
- `grep -F '9.13.2'` on `09.13-the-evaluator.md`.
- `grep -F` on `08.00-index.md` for filenames.
- Claim-header greps on the 34 book files and §8.105.
- A `grep -o 'P6-nn: was'` check over the 34 files, with truncated output.
- `grep -c -F` uniqueness checks on the fix strings.
- `grep` for "A1" in `08.106`, `08.42` and `09.07`.
- Three tool `--help` runs.
- `claim_copies_check.py` over the 34 sections, written to `/tmp/claude-1891886374/s/725670629544/scratchpad/copies.md`.
- `inbound_citations.py` on "§5.5 C3", "§5.7 C5", "§8.106 C1" and "§8.104 C2", written to `/tmp/claude-1891886374/s/725670629544/scratchpad/r3.md`.
- `line_ref_check.py` on `09.08`, written to `/tmp/claude-1891886374/s/725670629544/scratchpad/lr.md`.
- `sed`, `awk`, `grep`, `wc` and `head` on the scratchpad files.
