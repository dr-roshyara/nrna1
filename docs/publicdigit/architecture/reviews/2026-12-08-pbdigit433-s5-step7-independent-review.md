# PBDIGIT-433 S-5 Step 7 (slices 7.1 and 7.2): independent review

- **Commissioned by:** Session A, under plan Rev 2.1 J-6 (D-513), 2026-12-08.
- **Reviewer:** an independent, read-only subagent that did not write the slices.
- **Object:** worktree `313b2f6fb..9800e255c`; slice 7.1 `ab3809d81` (evidence 44); slice 7.2 `9800e255c` (evidence 45).
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: ACCEPT WITH CONDITIONS
- **No BLOCKER.** The scope is clean, and every staged window lands where the evidence says.
- **Two MAJOR and several MINOR findings:** they concern tests that prove less than the plan, the evidence or the guide states.

## Facts checked
- **Scope:** 7 files: the 2 tests, guide 13, the index, evidence 44 and 45, `SHA256SUMS`. Nothing under `app/`, `database/`, `routes/` or `config/`; the overrides are in the test files only.
- **Hashes:** `sha256sum -c SHA256SUMS` 45/45 OK. The test-file hashes match the evidence; the fault "before" hashes match the current files.
- **`php -l`:** both clean. **Organisation unit:** `OK (710, 4272)`. **`services.php`:** unchanged; the worktree is clean.
- **Not re-run by the reviewer:** every PostgreSQL result (10/84, 4/39, 244/1065, 248/1104) and every planted-fault result.

## Findings
| Id | Severity | Finding | Proposed condition |
|---|---|---|---|
| R7-1 | MAJOR | **The personal-data test's exception leg cannot fail** (`ImportRecoveryPostgresTest.php:389-403`, `:503`).<br>• The failing run's chain is only the test's own `RuntimeException`; the waiting run's `PDOException` is swallowed by `external()`. No production exception text is examined, though plan §C.2 item 13 requires "the whole chain … including `QueryException` SQL bindings".<br>• **Production observation (by reading, not run):** `PostgresPersonRecordRepository.php:120-121` puts the `QueryException` behind `PersonRecordIntegrityFailure` as its previous exception. Laravel's message includes the bound values (name and e-mail on INSERT; e-mail on UPDATE). `ReferenceCompletion` lets it propagate, and the executor rethrows it. It is reachable when Identity returns an R another record holds (`ref_unique`). | Stage a failing run whose chain carries a real production `QueryException` from a person write (a test-only `PersonRecordRepository` override), **or** narrow evidence 44 and guide 13 to the logs leg (F71-8) and the report leg. Record the `PersonRecordIntegrityFailure` chain as a backlog item. |
| R7-2 | MAJOR | **The later-day test does not show the later day was used** (`:213-230`). By reading, the override is in effect (`OrganisationClock` bound with `bind`; read in `OrganisationCalendarQuery::today()`; passed to the executor). But `:228` compares the stored `recording_date` with itself; `freeze` is `DO NOTHING` and an intent is never updated. Removing the `instance(OrganisationClock…)` line leaves the test green. Every fault that kills it also kills window c. The plan also requires the original date in the **fact** and the instant "inside the zone history, asserted in the test"; neither is asserted. | `FixedOrganisationClock` counts its reads (≥ 1 in run 2); assert the fact's recording date and the zone-history bound. Or correct the wording. |
| R7-3 | MINOR | **"The kept intent governs" is not separately proven** (`:208`; `ImportRowExecutor.php:308-313`): if the executor always built a fresh intent, `freeze` (first writer wins) would still return the kept one. | Disclose, or assert that no new build or freeze happens for a kept row. |
| R7-4 | MINOR (overclaim) | **Window b's "S-3 `issued`" is not asserted** (evidence 44 §C, guide 13; the test `:186-188` asserts the same R and `recorded`). The code would give `Issued`. | Reword, or observe it. |
| R7-5 | MINOR | **Window d does not assert that the intent is kept after the failing run** (`:246-248`). If it were released, the re-run's same-day fresh intent would replay `Appended`, and the test would still pass. | Assert one kept intent. |
| R7-6 | MINOR | **The race does not prove a second backend** (7.2 `:135-155`): `acquire` also refuses a lock the same session holds (`HELD_HERE`), so `run-in-progress` follows even on one backend. | Assert the two connections' `pg_backend_pid()` differ. |
| R7-7 | MINOR | **The decorators are one-shot but not tied to a named row** (C678-7 says "for a named row and call"). The outcome is the same for one-row packages; the end-to-end personal-data run depends on row order. | Filter on the row id, or disclose. |
| R7-8 | OBSERVATION | The boundary holder has no statement timeout (plan §I lists one); the `_holder` connection is not purged (harmless). | — |
| R7-9 | OBSERVATION | The interleaved test's "one holder" cannot fail (the `org_member_numbers` primary key enforces it). Nothing asserts that no person was written for `pkg-one` r-002. The database-level race (the unique-violation mapping, `RecordPersonHandler.php:72-74`) is not exercised. | — |
| R7-10 | OBSERVATION | R5X-7 tests DELETE only; the TRUNCATE trigger is not exercised. The FK protects only records with a member number. | — |
| R7-11 | OBSERVATION | Evidence 44 line 36 prints the synthetic name and e-mail strings, while item 13 says "no synthetic name or e-mail in … the evidence". There is a precedent in evidence 02. | The Principal decides whether this is acceptable. |

## Coverage
| Item | Assessment |
|---|---|
| C.2-1 window a | covered (the throw comes after S-3's commit) |
| C.2-2 window b | covered; `issued` not asserted (R7-4) |
| C.2-3 window c | covered (S-4 commits before the throw); the same-id check is weak (R7-3) |
| C.2-4 later day | **weak** (R7-2) |
| C.2-5 window d | covered (the throw is inside `protect`); the kept intent not asserted (R7-5) |
| C.2-6 authority boundary | covered (only `authority_undetermined` / `boundary-not-closed` maps to `authority-boundary`) |
| C.2-7 idempotency conflict | covered (the same key, a different fingerprint, report `OutcomeUnknown`) |
| C.2-8 C2 | covered (as its precedent, with the real clock reader instead of a scripted one; stubs disclosed; intervals per D-390) |
| C.2-9 R5X-7 | covered (R7-10) |
| C.2-10 race | covered (R7-6) |
| C.2-11 interleaved / sequential | covered; single, deterministic outcomes |
| C.2-12 isolation | covered (a sound digest; B seeded) |
| C.2-13 personal data | logs leg sound (F71-8); report leg covered; **exception leg cannot fail** (R7-1) |
| Parent §8-1 … §8-7 | §8-1: J-7 (a), fixture limit (not Step 7). §8-2: covered (earlier step), Domain seeding per J-7 (a). §8-3: covered in earlier steps, not re-examined. §8-4: covered (7.2). §8-5: the later day is weak (R7-2). §8-6: covered (7.2). §8-7: partial (R7-1, R7-11) |

## Planted faults (judged by reading; not re-run)
- **Meaningful:** F71-2 and F71-4 … F71-8; F72-1 … F72-3.
- **Incidental:** F71-1 and F71-3 kill the personal-data test only by an uncaught exception or the non-empty-chain check.
- **Test-side:** F72-4, disclosed as such.
- **F71-7's correction is sound:** the trigger is `BEFORE DELETE`, so its message comes before the FK check.

**Additional faults expected to survive:**

| # | Fault | Why it survives |
|---|---|---|
| X1 | `ImportRowExecutor.php:308` `if ($kept !== null)` → `if (false)` | `freeze` returns the kept intent |
| X2 | remove the `instance(OrganisationClock…)` line | the later-day assertions do not depend on the day |
| X3 | drop `org_person_records_no_truncate` | only DELETE is tested |
| X4 | drop the `MemberNumberTaken` mapping (`RecordPersonHandler.php:72-74`) | the look-up refuses first |
| X5 | put `$row->name` into a fatal-path message | no such path runs in the personal-data test |
| X6 | release the kept intent on an own-store failure | window d's re-run replays `Appended` |
| X7 | the second connection resolves to the same session | `HELD_HERE` still refuses |

Caught after all:
- a report that hides `outcome-unknown`;
- a lock released early.

## Overclaims
- **Evidence 44:**
  - "no name or e-mail in the exception chain": true, but the chain is only the test's own exception;
  - window b "S-3 answers `issued`": not asserted;
  - the later day "still sends the intent frozen with the first day": neither the next day nor the send is observed;
  - F71-1 and F71-3 "killed … personal data": incidental.
- **Evidence 45:** the race's "its own backend": not asserted.

## For the Principal
1. **R7-1:** a real-production-exception test, or narrowed wording plus a backlog item. The `PersonRecordIntegrityFailure` observation is outside this story; a `PBDIGIT` backlog item is recommended.
2. **R7-2:** a small test-only fix.
3. **R7-3 … R7-7:** wording corrections or one-line assertions in a test-only follow-up.
4. **R7-11:** decide.
5. **Every PostgreSQL and planted-fault result** rests on the implementer's harness runs.
