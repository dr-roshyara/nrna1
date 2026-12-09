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

## Update 2026-12-09: demonstrated at S-5 Step 9, and the scope extended (D-530 review S9-1, S9-2; evidence 57)
- **Demonstrated** by the Step 9 reviewer's probe, in the isolated harness on the real path. Source and output are in S-5 evidence 57 (`57-step9-conditions/pbdigit444-probe-*`); Session A did not re-run it.
  - **Staging:** a test-only Identity override returning an R that is already held.
  - **Chain:** `PersonRecordIntegrityFailure → UniqueConstraintViolationException → PDOException`.
  - **Personal data:** the chain contains the person's **e-mail** (not the name), through the UPDATE path in `ReferenceCompletion`.
  - The run ends `failed / unexpected-exception`, and the original chain is rethrown out of `ExecuteAttestedImportHandler::handle`.
- **The same mechanism, found by reading (S9-2; not run):**
  - `RecordPersonHandler.php:78`: an unexplained `PersonRecordConflict` re-thrown; the INSERT path carries name and e-mail.
  - **S-5's own** `PostgresImportStore::save`: a database error during the row INSERTs (e.g. a lost connection) is wrapped in `ImportStoreUnavailable` or `ImportStoreIntegrityFailure` with the `QueryException` as previous. It is reachable by any database failure during submission.
- **The exposure boundary today:**
  - no `app/`, `routes/` or `config/` caller (D-455);
  - S-5 logs nothing;
  - the report stores enum strings only;
  - no column stores exception text.

  The current controls **constrain** the exposure; they do not **prevent** it. **Not a breach** (synthetic data, no entry point).
- **Gate (an S-5 acceptance limit):** no production entry point, logger or exception reporter may be attached to S-5 or S-3 before this item is resolved.
- **Still not authorised:** any code change. The questions above are unchanged and now also cover `PostgresImportStore::save`.
