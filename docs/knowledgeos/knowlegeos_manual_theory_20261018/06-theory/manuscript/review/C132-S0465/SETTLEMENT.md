# C132 (S0465): settlement

*2026-11-28. The Professor. Inputs: REVIEW-REPORT.md (W, step 2; sha256 `1ba226b9…1a6c`, SHA256-REVIEW.txt) and STEP1-INVENTORY.md (sha256 `a2fa4f08…f6`). Result: §8.126 v2 (settled).*

**Project-rule influence (D-T1):** none identified. No finding was accepted or declined on the project's CLAUDE.md or the methodology freeze.

**Correction of the Professor's own record (W-01):** STEP8-AND-CHECKS.md stated that "the vacuous case is noted in §8.126.3 (non-numeric rules)". The draft did not contain that note; the statement was false. The note is now in C1 and §8.126.3. The STEP8 file is left as it was written (history); this settlement corrects it.

**Limit reported by W:** `mechanical_checks.py` did not run on W's copy (argument form). The Professor's run on the working book is recorded below.

## Dispositions

| W-nn | Sev | Disposition |
|---|---|---|
| W-01 | high | **Accepted.** Vacuity added; the STEP8 record is corrected above. |
| W-02 | high | **Accepted.** Checked against §9.13 L255 (Q3: T found, F not found, U; "not found is not unauthorized"). Authorization maps in form to Q3 and the guards; the rest of Γ is decision policy. |
| W-03 | high | **Accepted.** Every pipeline is listed; L1894's agreement with A1 and the L1132/L1894 tension are recorded; Retired is homed at §8.40 C5. |
| W-04 | high | **Accepted.** Checked against §8.120 C1 L56–57: values enter as acts' content. "Altogether" is dropped. |
| W-05–W-08 | normal | Accepted: the source's tensions; homonyms; scope of determinism; the {0,1} answer narrowed. |
| W-09 | normal | Accepted: queries that change the state, a divergence. |
| W-10 | normal | Accepted: the fold is trivial, with its proof steps stated. |
| W-11–W-13 | normal | Accepted: partial identifiability; the edges by kind; §8.118 C1. |
| W-14, W-15 | normal | Accepted (roles). |
| W-16–W-23 | normal | Accepted: a re-homing; scope; source defects; the voice count; three agreements; "observed truth"; the §9.13 home; the "feasible set" gloss. |

## R3 (inbound citations, after the changes)
- §8.126 C1 is cited by §8.127 (draft, C133), whose header was reworked to the settled state. A line on queries was added to its C1, and C132's lessons were checked (W9).
- The index row and the map line are restated.

## Checks
- `mechanical_checks.py --files 08.126 08.127` (working book): 206 resolved, 0 unresolved; dups 0.
- `inbound_citations.py` for §8.126 C1–C3: 18 citing lines, all in §8.127 (reworked).

## Lessons for the next windows
- **Never record a check as done before doing it** (W-01). The step-8 record states only what the text contains.
- "Outside D" claims about authority: check Q3 (§9.13 L255) and the guards first.
- §8.120 C1: values enter as the content of authorised acts. Never write "values are outside the record altogether".
- For any state-evolution function, check whether a query is among its inputs.
