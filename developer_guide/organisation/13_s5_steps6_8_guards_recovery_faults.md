# 13 — S-5 Steps 6–8: guards, recovery, faults

The plan is `docs/plans/20261208-0707-s5-steps6-8-guards-recovery-faults-plan.md` (Rev 2.1, approved D-513). This guide grows one part per slice.

# Part 1 — slice 6.1: the guards

## Purpose
S-5 has no production entry point yet (D-455), and its import speaks only Organisation's language. Slice 6.1 turns the parent plan's §6.6 tripwires into executable architecture tests. A future change that adds an entry point, imports another context or touches another context's tables then fails a test, not a review.

## Where it fits
| File | Guard |
|---|---|
| `tests/Architecture/OrganisationImportCallerTest.php` | **G-INT:** inside Organisation, nothing outside `Application/Import/` names the import commands, handlers, run lifecycle or report (no provider exemption) |
| `tests/Architecture/OrganisationImportBoundaryTest.php` | **G-CTX:** Organisation Domain and Application name no `App\` type outside Organisation except `TenantId` and `ActorId` (group `use` resolved)<br>**G-PR:** the executor never names `PersonReferences`<br>**G-SQL:** the import's Infrastructure SQL names only `org_import_*` tables, the lock adapter's catalogs and its own CTEs |

The older checks stay:
- no S-5 name outside Organisation;
- the recorder's one consumer;
- Governance only through C-1/GB-4;
- the executor naming no Identity, Membership or Governance type.

## Design decisions
- **Scanners, not reflection.** The tests read source files, strip comments with `token_get_all`, and match names. That is fast, needs no autoloading, and sees code that is never executed.
- **Every scanner has its own self-test** (a data provider of samples it must and must not flag), so a scanner that silently matches nothing is caught. G-SQL also asserts that it finds the import's own tables in the real files.
- **G-SQL reads string literals only, and upper-case keywords only.** SQL in this code base is written in upper case, while exception messages ("cannot be read from the store") are lower case. `DO UPDATE SET` and `FOR UPDATE NOWAIT` are not tables.
- **CTEs count per file,** because `PostgresSessionImportLock` declares `WITH k AS` in one constant and uses `FROM k` in other literals.

## How to use and extend
- **A deliberate entry point** (a route, command or job), once the Principal decides one, is added by name to G-INT and to the existing outside-Organisation check, with the decision reference.
- **A new system catalog** read by the lock adapter is added to `SQL_CATALOGS` with a reason. **A new table** must be `org_import_*`; any other table belongs to another owner and is reached through its port.
- **A new shared value object** used by Organisation Domain or Application is added to `SHARED_ALLOWED`, only with a decision.

## Testing
- `php -d memory_limit=-1 vendor/bin/phpunit tests/Architecture/OrganisationImportCallerTest.php` → 23 tests.
- `php -d memory_limit=-1 vendor/bin/phpunit tests/Architecture/OrganisationImportBoundaryTest.php` → 29 tests.
- **The guards pass at once** on today's code (declared). Each is proven by a planted fault on a temporary worktree (evidence 40 §D), including the parent's three Boundary faults.

## Pitfalls
- **A planted architecture fault needs a real file.** The tests read the repository tree. Plant on a temporary `git worktree` (copy `vendor/` with `cp -a --reflink=auto`, never a symlink), never on the working tree.
- **The scanners do not see** names built in strings, reflection or container ids, or SQL built from variables. Say so in any new guard's docblock.

## Traceability (part 1)
Plan Rev 2.1 §C.1 items 1–4, §D 6.1; parent plan §6.6, §8 (Boundary faults); D-455; D-513; D-514; evidence 40; PBDIGIT-433.

# Part 2 — slice 6.2: a lost lock is recognised anywhere in the exception chain (R53-7)

## Purpose
**The lock-loss rule:** after a lost lock, no further state transition is attempted, because the run no longer owns its package.
- `own()`, `external()` and `finish()` already apply it by classifying the **whole exception chain** (`FailureClassifier::classify`).
- `execute()`'s outer catch matched `ImportLockLost` **by type** only. So a lost lock wrapped in another exception, e.g. by a driver, reached the generic catch, which attempted `end(failed, unexpected-exception)` without the lock.
- Slice 6.2 makes the outer catch classify by the chain too.

## Where it fits
`app/Contexts/Organisation/Application/Import/ImportRowExecutor.php`, `execute()`, the generic `catch (\Throwable $e)`.

## How it works
```php
} catch (\Throwable $e) {
    // R53-7 (D-515): a lost lock anywhere in the chain (as own(), external() and finish() classify) → no end
    if ($e === $handled || $this->classifier->classify($e) === FailureClass::LockLost) {
        throw $e;
    }
    $fail(RunFailureReason::UnexpectedException, $e);
}
```
- **The exception propagates unchanged:** the caller sees exactly what was thrown.
- **The typed `catch (ImportLockLost $e)` above it stays.** `SqlStateFailureClassifier` looks for `ImportLockLost` anywhere in the chain first, so the two agree.

## Testing
`test_a_wrapped_lost_lock_propagates_unchanged_and_attempts_no_end_r53_7`:
- **Set-up:** the S-4 double throws `new \RuntimeException('…', 0, new ImportLockLost(…))`.
- **Asserts:** the same instance propagates, and `ends === []`.
- **RED** on the old code: one `end(failed, unexpected-exception)`.

## Pitfalls
- **Classify, never `instanceof`, wherever the lock-loss rule applies.** A new catch in the executor must use `FailureClassifier`, or a wrapped lost lock will slip through it.

## Traceability (part 2)
Plan Rev 2.1 §C.1 item 5, §D 6.2; J-1 (D-513); D-515; R53-7 (the 5.3 review); evidence 39 §B; evidence 41; PBDIGIT-433.

# Part 3 — slice 6.3: hardening the guards (D-516)

## Purpose
The Step 6 review found shapes of foreign reference that the slice 6.1 scanners did not see:
- `use App\{…}`;
- a lower-case `app\`;
- comma joins, `USING`, lower-case SQL and quoted names;
- a CTE named like a table.

None was in the code, but each would have let a later change through. Slice 6.3 closes them, test-first.

## What changed (in `OrganisationImportBoundaryTest.php`)
- **G-CTX:** a one-segment group prefix (`use App\{…}`) is resolved, and names are compared case-insensitively, because PHP class names are.
- **G-SQL:**
  - **keywords:** `USING` is added, and SQL is read in any case. A lower-case keyword counts only before a name with `_` or `.`, so prose in exception messages is not SQL;
  - **lists and names:** comma `FROM` lists and quoted names are read;
  - **aliases:** an alias is never an SQL keyword;
  - **CTEs:** a name with `_` or `.` is never a CTE, so no `org_*` or `gov_*` table can be shadowed. A CTE named like a table **without** `_` (`users`) still shadows it in the same file; this is disclosed, not closed (D-517).
- **A per-file non-vacuity test** pins the exact relations each SQL-bearing import file names. Heredoc and interpolated reading is pinned by two samples (D-517).
- **It is a text heuristic, not an SQL parser (D-517).** The test docblock lists everything it does not see: lower-case SQL on tables without `_`, `TRUNCATE a, b`, a comma item after `JOIN … ON`, escaped quotes, concatenation, constants, the query builder, Eloquent. None of these forms is in the import today.

## Pitfalls
- **A wider SQL pattern can swallow the next keyword.** The first alias pattern read `Join` as the preceding table's alias and hid the joined table. Always add a sample for `FROM t JOIN x` and `FROM t, x` when you touch the pattern.
- **Disclose what a scanner does not see.** The docblock lists the remaining limits (concatenation, constants, query-builder `from`/`join`, `COPY`, `FROM (`, Eloquent, other directories).

## Testing
`php -d memory_limit=-1 vendor/bin/phpunit tests/Architecture/OrganisationImportBoundaryTest.php` → 47 tests. Every review survivor (M3, M4, M6–M9) is replayed and killed (evidence 42 §C).

## Traceability (part 3)
The Step 6 review R6-1, R6-2, R6-3, R6-5; D-516; evidence 42; PBDIGIT-433.

# Part 4 — slice 7.1: recovery, refusals and C2 on PostgreSQL

## Purpose
The unit tests prove the executor's recovery logic with doubles. Slice 7.1 proves it on PostgreSQL, through the **production wiring**: the container-resolved handler, the real S-3 and Identity, the real recorder over the routed S-4 with the real C-2, and the routed stores. That covers:
- each crash window a–d;
- a refusal through the whole import;
- a run-failing refusal;
- C2's answer for the imported memberships;
- the absence of personal data.

## Where it fits
`tests/Feature/Contexts/Organisation/Import/ImportRecoveryPostgresTest.php` (10 tests; the isolated harness only).

## How the faults are staged (no production seam)
Each fault is a **one-shot, test-only override** of a port, bound with `$this->app->instance(Port::class, $override)`. It wraps the real adapter resolved before the override, fires once, then delegates unchanged. `tearDown` forgets every override.

| Override | Port | Staging |
|---|---|---|
| `RecoveryReferences` | `PersonReferences` | window a: throw before asking Identity; window b: let Identity issue R, then throw |
| `RecoveryRecorder::appendThenThrow` | `AttestedMembershipRecorder` | window c: the real S-4 appends, then the call throws |
| `RecoveryRecorder::around` | `AttestedMembershipRecorder` | the authority-boundary refusal: hold `gov_decision_log_heads FOR UPDATE` on a second connection around the one S-4 call |
| `RecoveryRowStore` | `ImportRowStore` | window d: the first `recorded` result write **of the named row** (`r-001` by default) throws (inside `protect`, so nothing commits) |
| `FixedOrganisationClock` | `OrganisationClock` | a later day: the organisation's clock one day ahead (the database clock is not moved) |

**A staged transient error carries SQLSTATE 08006**, so the classifier lets the row wait.

## What each test proves
| Test | Proves |
|---|---|
| window a | E recorded without R; the re-run issues R: one E, one membership |
| window b | Identity's R not saved by S-3; the re-run gets **the same** R (asserted). By reading, S-3 answers `issued`, because Identity is idempotent on (O, E); this is not asserted (D-520 R7-4) |
| window c | S-4 appended; the re-run resends the **kept** intent and **freezes no new one** (`CountingRowStore`, D-520 R7-3); S-4 returns the original append: one membership, one fact |
| window c, later day | **observed** (D-520 R7-2): run 2 reads the fixed clock (one day later, inside the zone history), and the intent it sends to S-4 carries the **first** day (S5P-1); one intent, one fact |
| window d | the run fails `own-store-failure`; the intent is **kept** without a result (D-520 R7-5); the re-run records the row: one membership, fact and result |
| authority boundary | `waiting(authority-boundary)`, the intent released with its result; the re-run records |
| idempotency conflict | a different command under the S-5 key fails the run `idempotency-key-conflict`; the intent is kept, there is no result, the report says `outcome-unknown` |
| C2 | r-001 in force through 2027-01-14; r-002 in force only through 2025-12-31; r-003 covered, never in force (D-390) |
| R5X-7 | `DELETE` on `org_person_records` is refused by its trigger ("a person record is never deleted (S-3)"), so a kept-intent row cannot lose its person. A **second** protection exists: the foreign key from `org_member_numbers`, since every Importable row has a member number. The test asserts the trigger's own message so it can tell them apart (evidence 44 §D) |
| personal data | no name or e-mail in the **logs** or the **report** of a waiting and a failing run. The exception leg sees only the staged exception, so it does **not** prove that production exception text is clean: an S-3 integrity failure chains a `QueryException` carrying the bindings (D-520 R7-1; PBDIGIT-444, open) |

## Pitfalls
- **C2 through the container answers `source-not-ledger` in this harness** (no central registry is seeded). The test builds C2 as its precedent `AttestedMembershipStandingThroughC2Test` does, with that precedent's test-only stubs.
- **A helper must not be called `count()` or `run()`;** both are PHPUnit final methods. I repeated this mistake once more here; the helper is now `rowsIn()`.
- **Keep the later-day package to one Importable row that already has a kept intent.** A fresh intent on a later day would reach Membership's ledger clock, which this plan does not verify.

## Traceability (part 4)
Plan Rev 2.1 §C.2 items 1–9 and 13, technique notes; D-518; D-520; evidence 44, 46; PBDIGIT-433; PBDIGIT-444 (open).

# Part 5 — slice 7.2: concurrency and isolation on PostgreSQL

## Purpose
Slice 7.2 proves on PostgreSQL that:
- two runs cannot import one package at once;
- one member number ends with exactly one person when two packages compete for it, interleaved or in sequence;
- an import of one organisation leaves another organisation's database untouched.

## Where it fits
`tests/Feature/Contexts/Organisation/Import/ImportConcurrencyIsolationPostgresTest.php` (4 tests; the isolated harness only).

## How it works
| Test | Staging | Proves |
|---|---|---|
| the race | a **second backend** on A's database (its `pg_backend_pid()` asserted different, D-520 R7-6) acquires the package's session lock (`PostgresSessionImportLock` over a second connection, as `PostgresImportRunLockTest::lockTwo`) | the handler on the first backend answers `run-in-progress` and records nothing (no run, intent or person); after the release, a run completes |
| interleaved | `InterleaveRecorder`, a one-shot `instance()` override: on package 1's S-4 call **for r-001** (targeted by r-001's member id, D-520 R7-7) it runs package 2's whole import, then sends package 1's intent. It disarms itself first, so package 2's own S-4 calls pass through | package 2 takes M-6000; package 1's r-002 then reaches S-3, which refuses it (`member-number-held-by-another-record`) → `changed-since-attestation`. Re-validation ran once, before. One holder of the number |
| sequential | none: both packages attested, then run one after the other | package 2 is refused at re-validation (`number-already-held`), **before** S-3; no person is recorded for it; one holder |
| isolation | B first gets its own organ, zone, package and a completed import, so its tables are not empty; then A imports a package with the same member number | every base table of B's database, compared by row count and a digest of its rows, is unchanged; the same number in A and B does not clash |

## Pitfalls
- **The interleaving override must be one-shot and disarm before it calls out.** It is resolved by package 2's handler too, and would otherwise recurse.
- **Seed B before comparing.** An isolation check over empty tables proves little.
- **The race needs a second backend.** A nested attempt in the same session is refused too: Step 3's `test_the_same_session_cannot_acquire_a_lock_it_already_holds`, and the existing same-session case in `ExecuteAttestedImportPostgresTest`. But only another backend shows the cross-process race.

## Traceability (part 5)
Plan Rev 2.1 §C.2 items 10–12; J-8 (D-513); D-519; D-520; evidence 45, 46; PBDIGIT-433.

# Part 6 — slice 8.1: the executor's unit gaps (D-522)

## Purpose
Close five gaps in `ImportRowExecutorTest` that reviews found: behaviour the executor already had, but no test would have caught a fault in. Test-only; no production file changed.

## Where it fits
Application layer, `App\Contexts\Organisation\Application\Import\ImportRowExecutor`, exercised with S-3 real over the People doubles and every port faked (`tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php`).

## What each test pins
| Finding | Test | Rule |
|---|---|---|
| R5X-1 | `…once_only_lock_loss_on_the_final_end…_r5x_1` | the store throws `ImportLockLost` ONCE on the final `end`: exactly one `end` call, and that very instance propagates. The older test loses the lock on every protect of the lifecycle, that is, on every `end` (D-523 R81-4), so a second `end` would also be refused and stay invisible; it is kept, not replaced |
| R5X-2 | `…kept_intents_read_failure…`, `…holdings_read_failure…`, `…freeze_failure…even_when_transient…` | each own-store step fails the run `own-store-failure`, propagates the original, and sends nothing to S-4 (S-3 not checked) |
| R53-5 | `…kept_intent_governs_a_re_run_citing_another_part_and_naming_another_importer…`, `…citing_only_another_part…`, `…naming_only_another_importer…` (8.1b, R81-3) | the re-run sends the kept intent (the same object, `res-a`, `p-att`, `importer-1`) and builds no fresh one, whether the part, the importer, or both differ |
| R5X-6 | `…table_failure_whose_end_throws_loses_the_table_reason_pinned…` | **a pinned known limitation (J-5 (a))**: the end that threw carried the table reason (`ExecRunStore::$attempts`, 8.1b, R81-1); after it, the table reason is recorded nowhere: the run says `own-store-failure`, the first end's exception propagates, the intent is kept for the re-run |
| R6-4 | `…transient_exception_reaching_the_outer_catch…unexpected_exception…` | a transient failure of `newIntent`'s `fingerprintOf` (no kept intent yet) fails the run `unexpected-exception`; only a lost lock skips the end |
| R81-2 (8.1b) | `…transient_exception_at_the_pre_send_fingerprint_check…` | with a kept intent, the **pre-send** `fingerprintOf` throws first: `unexpected-exception`, never `integrity` and never a wait; nothing is sent. The throwing call is identified by its input, the kept intent's stored fingerprint (`ExecRecorder::$fingerprinted`, D-524), not by `redundantFreezes`, which a wrongly built new intent would not move (its `fingerprintOf` throws before any `freeze`) |

## The double switches added
- `ExecRowStore::$failKeptIntents`, `ExecRowStore::$failFreeze` (thrown inside `protect`, after the write check), `ExecHoldings::$failOf`.
- `ExecRecorder::$sent`: every intent sent, with its row.
- `ExecRunStore::$attempts` (8.1b): every **attempted** end, including those that throw. `$ends` keeps only the successful ones.

## Pitfalls
- **"First writer wins" hides a fresh intent.** In the double, `freeze` returns the kept intent, so the *sent* intent is the same even if the executor wrongly builds a fresh one. The discriminating assertion is `redundantFreezes === 0`.
- **A lock loss that repeats on every attempt cannot count attempts.** Use the run store's once-only `throwOnEnd` for R5X-1.
- **R5X-6 pins a limitation, not a requirement.** If option (b′) is ever chosen, this test changes with that decision.
- **One combined test cannot prove "or".** A fault that rebuilds only when exactly one of part and importer differs passes the combined R53-5 test; the two single-case tests catch it (evidence 49).
- **An end double that records only successes cannot show what a failing end carried.** Assert `attempts`, not just `ends`.

## Testing
`php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php`. Each new test is proven by a planted fault on a scratch copy of the executor (evidence 48 and 49; the mutant texts are in evidence 49 §D).

## Traceability (part 6)
Plan Rev 2.1 §C.3 items 1 and 3; J-5 (a) (D-513); D-516 (3) (R6-4); D-522; D-523 (8.1b); evidence 48, 49; PBDIGIT-433.

# Part 7 — slice 8.2: a CHECK-safe `changed-since-attestation` reason (R5X-5, D-525)

## Purpose
When re-validation refuses a row that the attested snapshot declared Importable, the executor writes a final `changed-since-attestation` result carrying the validation reason. Four reasons (`invalid-shape:startDate`, `:termEnd`, `:name`, `:contactEmail`) violate the results CHECK `org_import_row_results_reason` (`^[a-z][a-z0-9_-]{0,63}$`, migration 500600). On PostgreSQL that write would be refused, and the run would fail `own-store-failure` instead of recording the row. This slice maps the reason before it is stored.

## Where it fits
Application layer: `App\Contexts\Organisation\Application\Import\ImportRowExecutor`, at its only `changed-since-attestation` write (step 1, re-validation).

## Design decisions
- **J-4 (a) (D-513), plan Rev 2.1 §C.3 item 2:** one pure function, `ImportRowExecutor::storableReason(?string): ?string`.
- **The rule:** `:` → `-`; each capital → `-` plus its lower case; `null` stays `null`; a CHECK-safe reason passes unchanged.
- **Not in `RegisterValidation`:** the validation reason is part of fp(V) (`ImportFingerprints`). Changing it there would change every snapshot fingerprint. The snapshot keeps the raw reason; only the stored row result carries the mapped one.

| Validation reason | Stored reason |
|---|---|
| `invalid-shape:startDate` | `invalid-shape-start-date` |
| `invalid-shape:termEnd` | `invalid-shape-term-end` |
| `invalid-shape:name` | `invalid-shape-name` |
| `invalid-shape:contactEmail` | `invalid-shape-contact-email` |

## How it works
```php
$this->write($lease, fn (): int => $this->rows->appendResult($o, $p, $row, $run, RowResult::ChangedSinceAttestation,
    self::storableReason($now[$row]?->reason), null, null), $fail);
```

## Testing
- **The double enforces the CHECK:** `ExecRowStore::REASON_CHECK` refuses any stored reason that PostgreSQL would refuse. Every existing test still passes under it, so no other reason the executor writes violates the CHECK in these tests.
- **`test_a_shape_refusal_on_re_validation_is_stored_with_a_check_safe_reason_r5x_5`:** four data sets. The snapshot says Importable; re-validation refuses. The run completes, and the row stores the mapped reason. It was RED before the fix: the double refused the raw reason.
- **`test_every_validation_reason_is_check_safe_once_mapped_r5x_5`:**
  - the guard reads `RegisterValidation`'s `$refuse('…')`/`$hold('…')` literals and pins the set of 11, so a new reason is noticed;
  - it asserts each is CHECK-safe once mapped, the plan's table, `null`, and the unchanged rule on samples from the CHECK's whole alphabet.

## Pitfalls
- **Two spellings of the same refusal (D-526 R82-1).** `ImportReport` puts the snapshot's `validationReason` (raw, part of fp(V): `invalid-shape:startDate`) beside the stored result's `reason` (mapped: `invalid-shape-start-date`). A reader or a translation of the report must handle both. A single vocabulary would touch the report or fp(V); that is not decided.
- **The mapping is CHECK-safe only for the pinned reasons (R82-5).** For arbitrary strings it is neither total nor injective (`Foo` → `-foo`; `a:b`, `aB` and `a-b` all → `a-b`). A new validation reason must be added to the pinned set and checked.
- **The guard reads source literals, and now counts them (R82-4).** Every `$refuse(`/`$hold(` call must carry a single-quoted literal, and every other `RowOutcome::of(` must pass `null`; otherwise the guard fails, instead of silently missing a reason.
- **Test the rule, not just today's inputs.** No validation reason contains `_`, so "CHECK-safe passes unchanged" needed its own samples (fault F82-6, evidence 51). Likewise "each capital" needed multi-capital samples (R82-2: faults R1 and R2, evidence 52).
- **A PHP copy of a PostgreSQL regex needs `D`** (R82-3). Without it, `$` also matches before a trailing newline, which PostgreSQL's `~` refuses.
- **The unit proof runs on the double's copy of the CHECK.** The real constraint is exercised only when a PostgreSQL test writes such a row (evidence 51 §E). That test is part of slice 8.3 (D-526 (3)).

## Traceability (part 7)
Plan Rev 2.1 §C.3 item 2; J-4 (a) (D-513); D-525; D-526 (8.2b); evidence 51, 52; PBDIGIT-433.

# Part 8 — slice 8.3: the Step 8 close-out (D-527, D-528)

## Purpose
Close Step 8:
- plant every parent §8 fault that had no planting record, and Step 7's own faults;
- write one mapped reason through the real results CHECK on PostgreSQL (R82-6);
- run the regression across five contexts;
- map the parent §6.6 and §8 to their proofs (the Step 9 readiness matrix, evidence 54; **read it only together with evidence 55, which corrects it; reading order in evidence 56**).

No production file changed.

**Not in the full isolated suite (D-529 R8-1):** `phpunit.membership-pg.xml` lists only `Membership/Organisational`, `Platform`, `Identity`, `ReferenceGeography` and `Governance/Organisational`. Organisation's PostgreSQL tests run only when the directory is named explicitly: `bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation`.

## What was added
| Where | What |
|---|---|
| `ImportRecoveryPostgresTest::test_a_shape_refusal_at_re_validation_is_stored_through_the_real_check_with_the_mapped_reason_r82_6` | A coherent snapshot declaring an invalid-shape row Importable (`ImportStore::save` checks coherence, not validation) is executed end to end. The row is stored `changed-since-attestation` / `invalid-shape-start-date` through `org_import_row_results_reason`, and the run completes |
| `RecordPersonHandlerTest::test_a_replay_with_another_contact_leaves_the_stored_contact_unchanged` (D-528; 8.3b, D-529 R8-2) | A replay with another contact (same key; same import origin; a first record WITH and WITHOUT a contact) answers `already-recorded`, and leaves the contact, its source and the version unchanged. It kills F83-P1, which survived every Organisation test before, and R8-F4 ("write it only if none is stored") |

## How the faults were planted
- **Unit:** scratch copies of the production class, loaded first through a scratch bootstrap (`<?php $l = require '<worktree>/vendor/autoload.php'; require '<scratch>/<Class>.php';`). The scratch file name must equal the class name.
- **PostgreSQL:** ONE temporary worktree (`git worktree add --detach`, `cp -a --reflink=auto vendor`). The faults are applied one at a time and restored by hash, and the worktree is removed afterwards.
- **Never run two harness invocations at once;** they share the throwaway cluster's resources.
- **Every run reports a test count above zero.** A filter that matches nothing is not evidence (the X7 slip, evidence 46).

## Pitfalls
- **A shape refusal cannot newly appear at re-validation through the submission handler.** It validates with the same pure rules (only holdings change between submission and execution). R5X-5 is reachable through the store port, or through a validation change under the same version; the R82-6 staging uses the store port.
- **Most validation reasons are holdings-independent.** Of the 11, only `number-already-held` can change between snapshot and execution through holdings.
- **Regression baselines must be comparable.**
  - The `main` merge-base is too old for Governance: its unit directory had 323 tests there, against 809 now.
  - Compare against the S-5 branch point from `election-flow-updated` instead.
  - Its 13 Governance unit errors are the PBDIGIT-283 environment guard under `--no-configuration`, identical at the branch point.

## Testing
See evidence 53 §C–§E for every command, count and hash.

## Traceability (part 8)
Plan Rev 2.1 §C.3 items 4–7; D-526 (3) (R82-6); D-527; D-528; D-529 (8.3b); evidence 53, 54, 55, 56; PBDIGIT-433.

# Part 9 — known limits recorded at Step 9 (D-530 review; evidence 57)

## Purpose
These are the limits the Step 9 independent review found or confirmed, which a developer extending S-5 must know about. None is a defect in development and test; several are gates before any production use.

## The limits
- **External calls are not lock-proven (S9-4).** `ImportLock::protect` proves the lock only around own-store writes, and before the next external call after a transient error. If the session is lost silently during an S-3 or S-4 call (a lost session is silent to Laravel, `ImportLockSessionPremiseTest`), those external writes can still happen. Only the next protected write raises `ImportLockLost`. **Safety rests on idempotency:** the S-3 recording key, the S-4 idempotency key, and first-writer-wins intents. Do not add an external call that is not idempotent.
- **Exception chains carry personal data (S9-1, S9-2; PBDIGIT-444).**
  - A `QueryException` interpolates its bindings into its message. Wherever S-3 or S-5 wraps one as `previous`, the chain carries names and e-mails:
    - `PostgresPersonRecordRepository.php:120-121` (demonstrated: the e-mail);
    - `RecordPersonHandler.php:78`;
    - `PostgresImportStore::save`.
  - **Attach no logger, exception reporter or HTTP entry point to S-5 until PBDIGIT-444 is resolved.**
- **No `.test`-only guard on test data (S9-3).** Parent plan §6.5 promised one, and it does not exist. Keep every e-mail in S-5 tests on a `.test` domain by hand.
- **A stricter People rule can block a package (S9-5, R8-9).** A row with a kept intent skips re-validation but still calls `RecordPerson`, which checks shape before its replay lookup. Tightening `PersonName`, `ContactEmail` or `MemberNumber` under an unchanged `organisation-import/v1` can make every later run fail `integrity`.
- **No actor authorisation (S9-6).** `ExecuteAttestedImportHandler` takes the importer as an opaque `ActorId` (D-387). An entry point needs an authorisation design first.
- **The lock premise is a deployment precondition.** It needs a direct or session-pooled connection, never transaction pooling.
- **Synthetic data only.** Names and e-mails in a stored package cannot be erased (triggers), so real data needs the retention/erasure decision first.

## Traceability (part 9)
D-530; the Step 9 review (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit433-s5-step9-independent-review.md`); evidence 57; PBDIGIT-444; PBDIGIT-433.
