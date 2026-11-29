# C144 (S0508): settlement

*2026-11-29. The Professor. Inputs: REVIEW-REPORT.md (W, step 2; sha256 `eb540c66…a6a4`, SHA256-REVIEW.txt) and STEP1-INVENTORY.md (sha256 `0c96b63f…e3e7`). Result: §8.138 v2 (settled; title restated, filename kept). **The second O-2 trial window.***

**Project-rule influence (D-T1):** none. No finding was accepted or declined on the project's CLAUDE.md or the methodology freeze.

**Corrections of the Professor's own records:**
- STEP8's "queries that change the state: none" was false (W-09).
- Its counts and home list were incomplete (W-24).
- Both are corrected in an appended section of STEP8; the original lines are kept.

## Dispositions

Every cited home was read before a finding was accepted.

| W-nn | Sev | Disposition |
|---|---|---|
| W-01 | high | **Accepted.** §8.135 C1 checked ("defeat by strength has none", citing §8.39 C2). L6 is restated as agreed in direction only, with the source's regime-relative strength in the qualification; the home that did not say this (§8.126 C2) is replaced. |
| W-02 | high | **Accepted.** §8.137 ledger L3 checked. C1's immutability now holds for identity and D's fields only. |
| W-03 | normal | **Accepted.** §9.18 L55–60 checked (the class depends on the purpose and the rule version g). L1 and plain language 1 restated. |
| W-04 | normal | **Accepted.** (b) has five contexts plus a Projection context; the drift in the number of contexts is recorded; L2929 is attributed to (d). The title text changes ("a federation of contexts"); the filename is kept. |
| W-05 | normal | **Accepted.** The value mapping is restated, read evidentially, as §8.135 C1; input to G7 and F13. |
| W-06 | normal | **Accepted.** L5 restricted to polarity; the conflict half moved to C3's plurality (F24). |
| W-07 | normal | **Accepted.** Row L13. |
| W-08 | normal | **Accepted.** §9.18 L91 (O2: an evidence entry "changes no authority") checked. "Establish authority" is a divergence; "indicate absence" is input to T9-15. |
| W-09 | normal | **Accepted.** A question that creates state is a divergence, as at §8.126 C1. |
| W-10, W-11 | normal (role) | **Accepted.** supporting/viewpoint. |
| W-12 | normal (role) | **Accepted.** The table is tagged application; the examples and the facts-and-hypotheses list are tagged record. |
| W-13 | normal | **Accepted.** CON-0260 checked (a projection defined by regeneration); it replaces §8.17 C5 in L2 and the homonym line, and the source's "probably" is carried. |
| W-14 | normal | **Accepted.** §5.4 C2 added to L7's qualification. |
| W-15 | normal | **Accepted.** |
| W-16 | normal | **Accepted.** The header is restated; L1196 is mapped to the declared producer; F22 is mapped in C3. |
| W-17 | normal | **Accepted.** |
| W-18 | normal | **Accepted.** Four homonym lines. |
| W-19 | normal | **Accepted.** |
| W-20 | normal | **Accepted.** Rows L14 and L15 and two §8.138.4 lines added. §8.123 C2 ("the aggregate correction") and §8.95 C1 headings checked, and CON-0221's meaning checked; each row is agreed in direction only. |
| W-21 | normal | **Accepted.** |
| W-22 | normal | **Accepted.** |
| W-23 | normal | **Accepted.** §10.2 L54 and L170 checked. |
| W-24 | normal | **Accepted.** STEP8 corrected. |

## For the Governance Engineer's O-2 evaluation (facts only; the classification is the GE's)

- **Ledger rows at the brief:** 11 (L1–L8, L10–L12; L9 had been moved to prose in rework). Rows with a finding: L1 (W-03), L2 (W-13), L5 (W-06), L6 (W-01), L7 (W-14), L12 (W-15).
- **W-01 is a high finding in a ledger row,** which W classes as "qualification lost" (L6). W also found that the row's home (§8.126 C2) did not say what the row claimed.
- **Possible rejection condition:** O-2 §5 rejects the trial if "in two or more windows, a high finding of the kind 'qualification lost' or 'omission' in a ledger row" occurs.
  - **C144:** W-01 (L6), as stated above.
  - **C143:** W-01 was a high prose finding that also made L5's qualification route a decided rule to an open question; W counted that among the qualifier findings ("L5 through W-01").
  - **Whether C143's case is of that kind, and so whether the condition is met, is for the GE to decide.** I report it now, before C145's review. The trial continues under the approved design unless the Principal or the GE decides otherwise.
- **No critical finding,** so the O-2 §5 stop at once does not apply.
- **W-06 notes an inconsistency across windows:** C143 kept §8.137 L4 as a row with F24 in its qualification, while C144 moved its F24 half to prose. C145 applies the C144 reading (conflict between claims in prose).
- **The inventory mapping (O-2 §3):** of 24 items plus lineage, 9 matched (two in part), 12 differed and 3 had no place (items 2, 22, 24).
- **After settlement:** the ledger has 14 rows (L1–L8, L10–L15).

## R3 (inbound citations, after the changes)

`inbound_citations.py "§8.138 C1" "§8.138 C2" "§8.138 C3"`: claim-level citing lines only in §8.139 (C145, a draft written during this review): its home row and C1 cite §8.138 C1 (a stored assessment is not the kernel's answer) and C2 (questions have no kind beyond Req's queries). Both points still hold; C2 adds a divergence for state-changing questions. The draft's "(draft)" marks are updated in C145's rework (W9).

## Changes (for C145's step 9)

- **§8.138 v2:**
  - title (W-04);
  - header (W-05, W-08, W-16);
  - tensions (W-04, W-17, W-19, lineage);
  - homonyms (W-13, W-18);
  - plain language 1 and 3 (W-03, W-04);
  - C1: role (W-10), the stored state (W-22), the value mapping (W-05), assessments (W-02, W-19, W-23);
  - C2: questions (W-09), the evidence relation (W-06, W-08);
  - C3: role (W-11), the federation (W-04, W-16, W-23), conformance (W-15), plurality (W-21), translation (W-20);
  - ledger L1, L2, L5, L6, L7, L8, L12, plus new rows L13–L15;
  - §8.138.4 (W-12, W-20).
- 08.00 index row 8.138; 08.99 row; THEORY-MAP window line C144 and the position line.
- **Lessons for C145's rework:**
  - check every ledger home for the exact phrase (W-01, W-13);
  - carry the source's qualifiers and hedges (W-01, W-13);
  - conflict between claims goes to prose (W-06);
  - questions that create state (W-09);
  - restrictions already settled elsewhere carry over (W-02);
  - supporting/viewpoint for restating mappings (W-10, W-11).

## K5

Window C144: 24 findings (2 high), all at the window review.
