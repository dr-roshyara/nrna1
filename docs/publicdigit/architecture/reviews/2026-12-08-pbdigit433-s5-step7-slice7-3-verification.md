# PBDIGIT-433 S-5 slice 7.3 (Step 7 review conditions): short independent verification (D-520 (5))

- **Commissioned by:** Session A, 2026-12-08.
- **Verifier:** an independent, read-only subagent that did not write the slice.
- **Object:** commit `1a7fb7a14`; baseline `9800e255c`; evidence 46.
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: VERIFIED WITH OBSERVATIONS
Slice 7.3 does what D-520 (2) authorised and stays inside that scope. The observations concern wording and the strength of some proofs; none is a blocker.

## Scope and checks
- **Files:** the two test files, guide 13, the index, evidence 46, `SHA256SUMS`. No `app/` change; the executor's hash is the same at both commits.
- **No assertion weakened.** The only removed assertion line keeps the same check: its message changed, and the first-day proof moved to the new sent-intent assertion. The narrowed fault triggers hit the same row as before in these packages, and a miss would fail existing assertions.
- **Ran:**
  - `php -l` clean;
  - the test-file hashes match evidence 46 §A;
  - `sha256sum -c SHA256SUMS` 46/46 OK;
  - the worktree is clean, with `services.php` unmodified.
- **Not run:** PostgreSQL, Docker, artisan.

## Per condition
- **R7-2: met.**
  - The clock double is bound only for run 2 (after run 1), and the handler and calendar query are resolved fresh, so `reads` counts run 2 only.
  - The sent-intent assertion is independent of the stored-row self-comparison and pins exactly one send.
  - The "another organisation day" computation is the same algorithm as `PhpIanaZoneRules::localDateOf`.
  - **Weak:** the zone-bound check compares against a hard-coded literal and is trivially true today (a run before the zone history would refuse anyway).
  - **Not asserted:** that `today()` answered the later day (inferred from reads ≥ 1); the fact's recording date (suggested by the review, not required by D-520).
  - **The sent intent is the kept intent:** it catches a fresh later-day send, but not "built fresh, then `freeze` returned the kept one". X1 is killed only by window c's counter.
- **R7-3: met.** `CountingRowStore` is in the executor's path (`instance()`, constructor injection, per-call resolution); `freezes === 0` cannot pass for a wrong reason here (X1's "1 is identical to 0" shows the counter is resolved).
- **R7-5: met.** One kept intent is asserted after the failing run. No fault was planted, and this is disclosed.
- **R7-6: met.** The two connections' `pg_backend_pid()` differ, checked on the very connection `lockOnSecondBackend()` wraps. Not traced: whether the handler's routed connection is the same named connection as `db(A)`.
- **R7-7: met.**
  - `InterleaveRecorder`'s member-id targeting equals the executor's `memberIdIfNew`.
  - `RecoveryRowStore` is targeted at `r-001`.
  - The order dependence of `RecoveryRecorder` and `RecoveryReferences` is disclosed honestly.
- **R7-1: met in the test docblock and guide part 4.**
  - The method name still says "exceptions"; acceptable with the docblock's limit.
  - PBDIGIT-444 is faithful and marked "by reading only, not run". One detail (the `external()` path) is partly the backlog author's own reading, filed under "as the reviewer read them"; the code supports it.
- **R7-4: met.** The guide now says the same R is asserted and `issued` is by reading. Evidence 46 records evidence 44's overclaim; evidence 44 itself is unchanged.

## Faults (by reading; not re-run)
X1, X2 and X7 would trip the stated assertions for the stated reasons. The X7 slip is honestly disclosed: `race` matches no test name, `another_backend` does, and the void attempt is not counted. The before-hashes match; the mutated hashes cannot be verified.

## Overclaims and stale wording
1. **Evidence 46 §B:** "Their proof is §C". §C proves R7-2 (X2), R7-3 (X1) and R7-6 (X7) only; R7-5 is assertion-only; R7-7 has no fault.
2. **Guide part 4, staging table:** still "the first `recorded` result write" (now targeted at a named row).
3. **Guide part 5, interleaved row:** still "on package 1's **first** S-4 call (r-001)" (now targeted by member id).
4. **Guide traceability lines for parts 4 and 5:** they do not cite D-520 or evidence 46.
5. **The test comment at recovery line 411:** still "the first recorded result write fails".
6. **The R7-2 zone-bound check:** described as "inside the zone history (plan §I)", but it is a check against a literal that is trivially true.
7. **Not re-run:**
   - the PostgreSQL counts;
   - `suite.exit`;
   - the kill messages;
   - "survived before slice 7.3";
   - the author's `services.php` restore.

## Matters for the Principal
- **The later day is observed, but less strongly than the review recommended:** the fact's date is not asserted, and `today()`'s answer is inferred.
- **No fault proves R7-5 or R7-7;** both are disclosed or bounded.
- **The personal-data method name still says "exceptions";** only the docblock narrows it.
- **The stale guide rows (items 2–5)** are small wording corrections; they do not block closing Step 7.
