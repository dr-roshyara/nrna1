# PBDIGIT-444: an S-3 person-record integrity failure carries the SQL bindings (name, e-mail) in its exception chain

**Status:** OPEN (not scheduled) · created 2026-12-08 by Session A at the Principal's decision (D-520) · **Context:** Organisation (S-3 People; reached by the S-5 import) · **Found by:** the independent review of S-5 Step 7, finding R7-1 (`docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step7-independent-review.md`), **by reading only, not run** · **outside S-5's scope** (no S-3 production change is authorised there).

## Observation (facts, as the reviewer read them; not verified at runtime)
- `PostgresPersonRecordRepository.php:120-121` (Organisation Infrastructure, S-3) puts the Laravel `QueryException` behind `PersonRecordIntegrityFailure` as its previous exception.
- **Laravel's `QueryException` message includes the SQL and its bound values:**
  - on INSERT, the person's name and contact e-mail;
  - on UPDATE, the e-mail.
- `ReferenceCompletion` lets the integrity failure propagate (its doc comment, lines 17-18).
- **The S-5 executor's `external()`** classifies it as non-transient and fails the run with `unexpected-exception`, rethrowing the **original** chain to the caller.
- **The reviewer's trigger case:** Identity returns an R that another record already holds (`ref_unique`). This is an integrity case.
- **Consequence:** anything that logs or reports the exception chain could carry the person's name and e-mail address.

## Why it matters
- Parent S-5 plan §8 item 7 and the Steps 6–8 plan §C.2 item 13 require no name or e-mail in exceptions.
- The S-5 personal-data test (`ImportRecoveryPostgresTest`) proves the **logs** and **report** legs only. Its exception leg examined only a staged exception (R7-1).

## Question for a decision (not yet raised)
1. Should S-3 wrap integrity failures **without** the `QueryException` as their previous exception (keeping only the SQLSTATE and the constraint name)?
2. Or should the import's caller boundary (a future production entry point; none exists under D-455) redact exception chains before logging?
3. Should a test stage a real production `QueryException` from a person write and assert the chain is free of personal data? Against today's code it would likely fail.

## Not in scope
- S-5 Steps 6–8: their personal-data claim is narrowed to what is proven (D-520).
- No change to the S-3 code is authorised by this item.
