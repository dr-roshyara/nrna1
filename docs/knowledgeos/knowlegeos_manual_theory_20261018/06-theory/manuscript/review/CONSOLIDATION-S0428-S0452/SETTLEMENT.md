# Consolidation S0428–S0452: settlement

*2026-11-28. The Professor. Applied to the working book after the Principal approved the settlement proposal (`00-access/consolidations/S0428-S0452/SETTLEMENT-PROPOSAL.md`, `22a6ff380`) with answers 1–7 and execution constraints. Inputs: REPORT-A–E and INTEGRATION-REPORT (sha256 below). The proposal holds the full per-finding table; this file records what was applied, what was not, and the evidence trail.*

**Project-rule influence (D-T1):** none identified. No disposition rests on the project's CLAUDE.md or the methodology freeze. The settlement's scope is bounded by the Principal's approval, not by a project rule.

## 1. The Principal's answers (2026-11-28), as applied

1. **CON-0037 and CON-0067:** both PROVISIONAL (register status, history notes; §3.6 and §3.8 tags).
2. **W8 (decision of 2026-11-11, "as proposed"):** the register gained a `role` column (14th). It is filled for the concepts receiving a verdict at this consolidation, using the reviewers' proposed roles where the integration confirms them (41 rows). It is left blank where the reviewed evidence does not support a role: CON-0001, 0002, 0004, 0005, 0010, 0162, 0184, 0185 (core proposals the integration did not confirm); CON-0003, 0006, 0009, 0039 (INVALID rows with no confirmed role); CON-0056, 0092, 0093. Ch. 2 and Ch. 3 are tagged at this rotation by a role note in `02.00-index.md` and `03.00-index.md` that lists the confirmed roles and the untagged concepts. No role was invented.
3. **K3:** `SUMMARIES/02.SUMMARY.md` and `03.SUMMARY.md` were written, each marked **unchecked** until the chapter's next required verification or rotation.
4. **Concordance:** the 373 unjudged lines go to a follow-up pass at the next consolidation (`review/CARRY-TO-S0453-S0477.md`, item 1). They are neither accepted nor rejected.
5. **Two items not confirmed by the integration** (E's third sense of "not built"/"no counterpart" for BOOK-OUTLINE L55; 09.16 L84 against §9.18.7's "changes no value"): recorded as open in the carry file (items 2 and 3). The manuscript was not edited.
6. **The decision record against WORKING-INSTRUCTIONS-IN-FORCE:** for the Governance Engineer, who reports separately. That check does not hold reading.
7. **Item 3, (ii):** the enforcement question stays open. §9.23.5 item 3's R3 note now reads as interpretation: on reading (b) a forged evidence entry breaks AoT, so the gap closes **among A_T's premises** (the settled derivation). Whether origin or another member should cover evidence entries stays open as an enforcement choice. §9.23.6 has an open bullet. The same qualifier is at §9.23 L83 and L93, §9.22 L58, `09.00-index.md` L33 and THEORY-MAP L479.

## 2. Dispositions

| Set | Disposition |
|---|---|
| Confirmed and modified findings (49 + 9), except those in the next two rows | applied as the integration states them, in the working book (proposal §2–§3) |
| A-06, B-01, E-04, and every integration line restating them | **no change**: the working book's line is correct (the Governance Engineer's guard, recorded in the Professor's record). Checked in the working book on 2026-11-28 |
| B-04 | rejected by the integration; no change |
| B-06 | the reason aligned (TODO T3-05); its status proposal is not confirmed, so the status stays INVALID |
| P3 | no change (the Principal) |
| Duplicates (3) | merged as the integration merged them (A-03 = B; D-08 = E-05; I-05 with E's marks) |

**Status changes (Rulebook v1.4 L119: a support-only fault is PROVISIONAL):** → PROVISIONAL: CON-0011, 0022, 0025, 0029, 0031, 0032, 0034, 0035, 0036, 0037, 0040, 0045, 0051, 0055, 0061, 0062, 0067, 0084. Each has a history note in the register. The tags in Ch. 0, 1, 2, 3 and 5, the TODO rows (R3 notes), THEORY-MAP and BOOK-OUTLINE were changed with them. CON-0012 is shown as PROVISIONAL wherever it still read INVALID (§1.17 L23, THEORY-MAP L93, BOOK-OUTLINE L113; C-05, I-02).

**Other applied changes, by area:**
- **Ch. 2–3:** A-04, A-07, A-08, A-09, A-10; B-02, B-03, B-05, B-07, B-08, B-09, B-10, B-11; I-01, I-06.
- **Ch. 0–1:** C-01, C-06, C-07.
- **Ch. 8:** C-08–C-13, D-02–D-08, D-12, D-13, E-01–E-03, E-05, I-03–I-05. These touch §8.112–§8.120, §8.90, `08.00-index.md`, 08.99 and SUMMARIES/08.
- **Ch. 9:** D-01 (the per-window D-05 dispositions), D-09, D-10.
- **THEORY-MAP:** D-11.

## 3. K5 attribution

Excluding the three findings in the "no change" row, 60 findings were found at this consolidation: 58 confirmed or modified reviewer findings less those three, plus 5 new from the integration. None was also raised at a window review. With C118–C126's 156 window findings, the range's total is 216; 28% were found at the consolidation. (Detail: proposal §4.)

## 4. Checks run before closing (R3, mechanical)

Recorded in the Professor's notes (`00-access/consolidations/S0428-S0452/PROFESSOR-NOTES.md`, settlement section): `mechanical_checks.py` on the changed files and `--reviews`; `register_home_check.py`; `undefined_terms.py` on the changed sections; `inbound_citations.py` (R3) for the changed claims.

## 5. Evidence trail

| Item | Reference |
|---|---|
| Scope and briefs | committed before review (neutral subject); reviewer note corrected `43621ac11` |
| Governance Engineer's confirmation | the frozen copy unchanged against its manifest; D-T2 passed `393b2ba53` |
| Reports A–E | saved `af13d1ced`. sha256: A `a9909c6e84e5d6e95ca5039269d0bb23d1a2964c79c3699a05cb470d50cead57`; B `c460939cb979777b458a3e952486e4d3d9640d4225baa2ffc3292be3ad8cf8cb`; C `764a4fc8af1d1ed94c06d23efd642577f8fa887ec4645d8b2d16c6526148c3c5`; D `c78279a7868637bfb025c2465c7b17fdcd3b39b6ea244a8cbe0df008dc541d23`; E `013e0bc2e3846d05859741d1c48ccc83172c38766f02ae7170377c807c67dcfe` |
| Integration report | saved `687e00912`; sha256 `7110ab4120540239c82ae066fb9b6c4c4a4d5748bb7fed9e9a556d90f2502222` |
| The Principal's item 3 answer | "Item 3: (ii)", 2026-11-28 |
| Settlement proposal | `22a6ff380` (Professor's record) |
| The Principal's approval | 2026-11-28, answers 1–7 with execution constraints |
| This settlement | the commit that adds this file |

The freeze of the reviewed scope (SCOPE.md) is lifted with this settlement. Reading resumes at S0453 under W10.
