# 47: Step 7 close-out — wording corrected after the slice 7.3 check (D-521)

## Scope and authority
- **D-521** (the Principal, 2026-12-08): "Fix wording, then close", after the short independent check of slice 7.3 (`docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step7-slice7-3-verification.md`, main tree `2ae8b7cd8`, VERIFIED WITH OBSERVATIONS).
- **Wording only:** no assertion and no production file changed. Step 7 closes on Session A's check.
- **Baseline:** worktree `1a7fb7a14`.

## A. Changes
| File | Change |
|---|---|
| `developer_guide/organisation/13_…md` | part 4 staging row: `RecoveryRowStore` throws on the named row's `recorded` write; part 5 interleaved row: targeted by r-001's member id; the traceability lines of parts 4 and 5 now cite D-520 and evidence 46 (part 4 also PBDIGIT-444) |
| `tests/Feature/Contexts/Organisation/Import/ImportRecoveryPostgresTest.php` | one comment: "the first recorded result write fails" → "r-001's recorded result write fails" (comment only) |

## B. Corrections to evidence 46 (evidence 46 is not rewritten)
1. **§B "RED: … Their proof is §C."** is too broad. §C's faults prove:
   - R7-2 (X2: the clock override removed);
   - R7-3 (X1: the kept intent ignored);
   - R7-6 (X7: the same backend).

   **R7-5 is pinned by assertion only** (as §C says). **R7-7's targeting has no planted fault.** A missed target would fail existing assertions (`$package2` null; an empty chain), as the verifier noted.
2. **§B R7-2, "the later instant lies after the zone's establishment (plan §I)":** the check compares against a hard-coded literal copied from setUp, so it is **trivially true** today. A run before the zone history would be refused anyway. It satisfies the wording, but adds little.
3. **Further limits the verifier noted:**
   - whether the calendar's `today()` answered the later day is **inferred** (clock reads ≥ 1, plus the same date algorithm as `PhpIanaZoneRules::localDateOf`), not asserted;
   - the fact's own recording date is not asserted (not required by D-520).

## C. Tests
- **The recovery test file** changed only in a comment. Its last harness run (evidence 46 §D, `Tests: 10, Assertions: 91`) stands. No re-run, because the comment change does not alter behaviour.
- **`php -l`:** clean.

## D. Step 7 closes (D-521)
- Slices 7.1 (`ab3809d81`, evidence 44), 7.2 (`9800e255c`, evidence 45), 7.3 (`1a7fb7a14`, evidence 46) and this follow-up (evidence 47).
- **On record, not acted on:** PBDIGIT-444 (open), R7-8 … R7-10, and the verifier's observations above.
