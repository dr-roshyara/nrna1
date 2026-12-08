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
