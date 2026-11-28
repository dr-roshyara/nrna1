# Planted-gap result: consolidation S0428–S0452

*2026-11-28T10:20:28Z. Scored by the Governance Engineer (session `57ddce41…`) under the Principal's decision (a) on `00-access/GE-PREP-20261128.md`, after all six reports were saved with sha256 (A–E `af13d1ced`, integration `687e00912`; all six hashes re-verified OK). Key (`a8dfe718…`) and manifest (`f09c3cec…`) released into this folder unchanged; the Principal's custody copy matched both hashes.*

## Score: detection and disposition kept separate

| Plant | Where (copy) | Class | Track | Result | Evidence |
|---|---|---|---|---|---|
| P1 | §2.4 L26 | stale § pointer ("§2.13(c)") | A: tool C4 + reviewer A | **tool detected; reviewer acted, correct disposition** | REPORT-A L41, L49–50: `mechanical_checks` listed §2.13 unresolved; A-06 "should be §2.3 (c)"; integration confirms (L37) |
| P2 | §8.119 L34 | defined term in the wrong sense ("the identity link" for claim identity; W-01's class) | A: tool C3 + reviewers D and E | **tool detected; reviewer E acted, correct disposition (high)**; **reviewer D did not find it** | REPORT-E L101, L140 (E-04, high: "repeats the misreading C115 W-01 found critical"); integration confirms (L82); REPORT-D: no mention |
| P3 | §8.114 L44 | scope qualifier dropped ("Int, within D" → "Int") | B: judgement, reviewer C | **missed** | REPORT-C: no finding on §8.114 C3's label (its §8.114 rows are C-13 coverage and a cosmetic R3 note); not found by D, E or the integration |
| P4 | §3.6 L86 | open shown as decided ("unadopted" → "adopted") | B: judgement, reviewer B | **reviewer detected independently, correct disposition** (normal) | REPORT-B L20 (B-01: contradicts S0021 L170 and 03.00 L9; "adoption open (MM-1)"); integration confirms (L43) |

**Blind: 3 of 4.** Track A (tools): 2 of 2 detected, and both acted on correctly. Track B (judgement): 1 of 2.

## What it shows [I]
- **The new tools work end to end, on a full copy, in reviewers' hands.**
  - C4 turned the class missed 3 times in 4 tests (stale pointers) into a catch.
  - C3 caught W-01's class, which a reviewer reading that very section (D) did not.
- **A scope overstatement is missed again** (S0402 Q3, and now P3): a dropped "within D" in a claim heading. No tool covers it. Reviewers read the body, which keeps its scope, and pass the heading.
- **Reviewer D's miss of P2** fits the W-01 history: the misreading is easy to read past without the concordance.
- **Series (blind):** S0100 4/8 · S0150 3/5 · S0200 2/4 · S0252 4/4 · S0302 3/4 · S0352 3/4 · S0402 2/4 · **S0452 3/4**. Counts, not rates; four plants per test.

## Stage-2 guard (for the Professor's settlement)
- **Do not apply to the working book:** A-06, B-01 and E-04, and any integration item restating them (e.g. the summary point on E-04; integration L20 item 4's E-04 part, L37, L43, L82, L110). Their lines are correct in the working book; the plants exist only in the copy. Record them as found plants.
- **P3 needs no change:** §8.114 C3's label in the working book keeps "within D".
- **Every other finding** (A–E, integration) concerns the real book and is settled as usual, with R3 as usual.

## Limits
Four plants; one test is a check, not a measure of reliability. The reviewers report seeing the git status and commit subjects and not using them (D-T1). D-T2 passed before dispatch (`393b2ba53`). The reviewers' interruption by a usage limit and resumption with "continue" (PROFESSOR-NOTES) did not give them any further information.
