# 17: Step 3 acceptance, condition C1: records and corrections (D-469)

## Scope and authority
- **D-469** (the Principal, 2026-12-02): **S-5 Step 3 accepted as a whole**, with Steps 3.0 and 3.1 named explicitly (C2). C1 is fixed now, documentation only.
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-01-pbdigit433-s5-step3-close-out-independent-review.md` (`573cab39c`).
- **No production code, test or migration changed. No test run was needed** (documentation only).
- **Not authorised:** Step 4; merge; push.
- **EKS:** no EKS input was received.

## Correction to evidence 16 §H (S5S35-1; evidence 16 is not rewritten)
**What §H claimed:** the status records were "verified consistent".

**What was wrong:** four status records had stale text that §H missed. All were written before the close-out, and all are now corrected in the main tree:
1. **`docs/publicdigit/DEVELOPMENT-STATUS.md`** §D, S-5 row: the "next" column still listed "→ Step 3.4 … → 3.4 → 3.5". The row now states Step 3 accepted (D-469) and Step 4 (plan first) only with authorisation.
2. **`docs/publicdigit/implementation-roadmap.md`** FWJ-S5 row: it said "then 3.4 → 3.5" and "Step 3.3 review next". Now: Step 3 as a whole accepted (D-469); Step 4 only with authorisation.
3. **`docs/publicdigit/backlog/PBDIGIT-433-…md`** Step 3.2 progress line: it said "awaiting the Principal's Step 3.2 review". Now: accepted (D-460).
4. **`docs/plans/20261201-2042-s5-step3-4-organisation-number-holdings-plan.md`** progress: "[ ] The Principal confirms C1" is now ticked (D-467), and Step 3 is accepted (D-469).

**Also recorded:** the parent plan §15 and the story's Step 3.5 line now record D-469.

## C2 (S5S35-2)
**Before D-469, no decision named Steps 3.0 (`48dd1dbb0`) or 3.1 (`25d15283e`),** and Steps 3.0–3.2 had no independent code review. Guide 08's dated current-status line and evidence 16 §B called them "accepted". **That was an overstatement until D-469;** D-469 now accepts them explicitly. The close-out review read the Step 3.1 handler, the Step 3.2 store and migration 500300 in full and found no defect.

## Observation register: additions (S5S35-3) to evidence 16 §G
| Item | Status |
|---|---|
| **S5S3-11** (the first Step 3.3 review): the session-loss-after-proof test pins the write's classification loosely (Fatal or Transient) | Open observation; optional (not in D-462) |
| **S5S3F-4** (the follow-up review): the ownership proof requires an exclusive lock but not specifically a *session-level* one. Session-level holds only because the proof is the first statement after BEGIN. | Open observation |
| **S5S3F-6** (the follow-up review): `PostgresImportRunStore::open` reads its `INSERT … RETURNING` result through `selectOne` with the default read connection. Harmless today: inside a transaction Laravel uses the write connection. | Open observation |

These are in addition to evidence 16 §G: S5S3-13, S5S4-3 … S5S4-5, PBDIGIT-439, the 15 baseline failures, the assertion-count variance and the unconnected architecture tests. None of them is a condition.

## Other observations of the close-out review
- **S5S35-4:** the close-out's full-suite log was in the session scratchpad, which is not persisted.
  - **What it showed:** the run's sorted failure names were diffed against evidence 12 §8 with an **empty diff** (none added, none gone), and 0 errors.
  - **Since then:** the independent review reproduced the result in its own run.
  - **Practice from here:** future evidence quotes the failure list or the diff output directly.
- **S5S35-5:** `.claude/CONTEXT-publicdigit.md` had no S-5 state ("Next free: D-432"). A dated S-5 update entry is now at its top (main tree).
- **S5S35-6:** the `ImportRunLifecycle` hash had never been recorded. It is now: **`be5b519b3bffa48e…`** at `3a8d6aa11` / `b925d53c8`. Its last change was the docblock in `1b8601344`.

## Files changed by this C1 fix
- **Worktree:** this evidence and `SHA256SUMS`.
- **Main tree:** the four records above, the parent plan §15, `.claude/CONTEXT-publicdigit.md`, the TODO view (generated), and the decision row D-469.
