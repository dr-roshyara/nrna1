# 56: the regression failing sets, test by test, and the reading order of evidence 53–55

## Why
After D-529, the principal review (ChatGPT, 2026-12-09) asked for two things:
- the test-by-test failing sets behind evidence 53 §E and evidence 55 (R8-3) must stay available as evidence, not only as counts;
- evidence 54 (the readiness matrix) must never be read without evidence 55, which corrects it.

This is records only: no test, production or decision changed.

## A. Reading order (binding for Step 9)
1. **Evidence 53:** the slice 8.3 close-out. **Its §E full-suite claim is corrected by evidence 55 §B (R8-1).**
2. **Evidence 54:** the Step 9 readiness matrix. **Read it only together with evidence 55 §B (R8-6, R8-1, R8-2)**, which corrects its header HEAD, the stale "uncommitted" wording, the D3 note, row R1's deviation, the numbering, and closes U21/F15.
3. **Evidence 55:** the Step 8 review conditions; Step 8 closes (D-529).
4. **This file.**

## B. The failing sets (each file: sorted `Class::method` names, as PHPUnit prints them)
Directory `56-regression-failing-sets/`:

| Suite | Baseline file | Now file | Lines | sha256 of both (equal = identical sets) |
|---|---|---|---|---|
| Unit Membership (`--no-configuration`) | `membership-branchpoint.txt` (at `331270ee6`) | `membership-now.txt` (at `1ba88c425`) | 69 / 69 | `5c6c7a7e0cfaeb2b1b3c205409c584875c11a2c2b8e22ea97c88d36e2f291cc7` |
| Unit Governance (`--no-configuration`) | `governance-branchpoint.txt` (at `331270ee6`) | `governance-now.txt` | 13 / 13 | `501eb93e3a1c323a8579309c3e17e0ae0278fb931662d91af16954eac7e3654a` |
| Architecture (`--testsuite Architecture`) | `architecture-branchpoint.txt` (at `331270ee6`) | `architecture-now.txt` | 72 / 72 | `e72a257a4312764d735cd21555b5762c8e0190ba69c7385305e75a185528be3b` |
| Full isolated PostgreSQL suite (`phpunit.membership-pg.xml`; **no Organisation directory**) | `fullpg-baseline-pbdigit429-b0.txt` (from `docs/publicdigit/membership/evidence/2026-11-30-pbdigit429-b0-main-tree/suite.txt`) | `fullpg-now.txt` | 15 / 15 | `1063e62a4465c26006989e1099e0d74a0f5210a981e51a7eacae3eca20b6412a` |

**Equal hashes mean the two sorted name lists are byte-identical.**

**Not in this file:** the run outputs themselves (`suite.txt` and the phpunit console logs). They are kept only in the session scratch area and are not durable.

## C. Still unexplained
R8-4: 20202 against 20206 assertions in the full suite. The cause is not established (evidence 55). It must not be described as resolved.
