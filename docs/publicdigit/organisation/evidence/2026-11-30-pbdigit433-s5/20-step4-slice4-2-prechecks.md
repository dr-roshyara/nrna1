# 20: Step 4, slice 4.2 — `PreCheckRefusal` and the pure `ImportPreChecks`

## Scope and authority
- **D-476** (the Principal, 2026-12-02): slice 4.2 **only**, test-first, as plan Rev 2.3 §H defines it (record committed in the main tree, `f73a14278`). Builds on slice 4.1 (closed, D-475).
- **Built:**
  - `Domain/Import/PreCheckRefusal`;
  - `Application/Import/ImportPreChecks` (pure: no I/O, no clock, no store, no Governance);
  - unit tests.
- **Not built (not authorised):**
  - `PreCheckResult`, the command and handler, the order *across* stages and the early stop (slice 4.4);
  - migration 500500 and `RunInputs` (slice 4.3);
  - Step 5. No merge, no push.
- **EKS:** no EKS input was received.

## A. Files
| File | Kind |
|---|---|
| `app/Contexts/Organisation/Domain/Import/PreCheckRefusal.php` | new (R2; in G7's list) |
| `app/Contexts/Organisation/Application/Import/ImportPreChecks.php` | new (R2; in G7's list) |
| `tests/Unit/Contexts/Organisation/Import/PreCheckRefusalTest.php` | new test (3 tests) |
| `tests/Unit/Contexts/Organisation/Import/ImportPreChecksTest.php` | new test (29 tests, incl. data sets) |

- No other file was changed.
- No architecture test file was added (the parent §10 list is respected).
- No published-language entry changed: `ImportPreChecks` uses only Organisation types, including Organisation's own published `CalendarRefusal` and `LocalDateAnswer`.

**Hashes (sha256, prefix):** `ImportPreChecks` `aee894084d676669…`; `PreCheckRefusal` `e49437f6343bc3a4…`.

## B. Design as built (plan §C)
- **`PreCheckRefusal`:** nine reasons, with strings and `retryable()` exactly as in the plan's table.
  - Only the reason string is stored, and retryability is derived from it.
  - `run-in-progress` and `package-unknown` are not reasons.
  - Every string fits the run table's reason shape.
- **`ImportPreChecks`:** three stage methods. Each returns `null` (pass) or the first refusal of its own stage.
  1. **`citedPart(CitedPartAnswer, StoredSubmission)`:**
     - `unknown(boundary-not-closed)` → `attestation-unavailable`;
     - `unknown(basis-not-established)` → `attestation-unreadable`;
     - `notFound`, or a found part unequal on any of the six fields → `attestation-mismatch`.
     - **The six fields** are package ↔ P's id, packageFingerprint ↔ fp(P), snapshot ↔ V's id, snapshotFingerprint ↔ fp(V), referenceDate ↔ P's stored reference date, validationVersion ↔ V's version. They are compared by exact string equality: no trim, no case folding.
  2. **`packageAttestations(PackageAttestationsList, AttestedPart $cited)`:**
     - `unknown` → as above;
     - Governance's `conflicting` → `conflicting-attestations`, even if every item compares equal;
     - any listed item differing from the cited part in any of the six fields → `conflicting-attestations`;
     - the cited (resolution, part) not listed (including `none`) → `conflicting-attestations`;
     - identical duplicates pass (Q-G2).
  3. **`dates(LocalDateAnswer $today, CalendarDate $referenceDate, AttestedPart $cited)`:** checked in this order.
     - The calendar first: `Unavailable` → `calendar-unavailable`; `NotEstablished` or `BeforeCalendar` → `no-organisation-today`. `CalendarRefusal` is matched exhaustively, and the `default` arm (unreachable by construction) throws `AttestationAnswerUnexpected`.
     - Then reference date after today → `reference-date-in-future`.
     - Then today before the effective day or before the decision day → `attestation-not-yet-in-effect`.
     - Equality passes.
- **The handler (4.4) supplies `today` and the parsed reference date.** It reads today once; an unparseable stored reference date is `package-integrity` there, before any read.
- **An unlisted reason** (which the port already refuses) → `AttestationAnswerUnexpected`. This is defensive and fails closed.

## C. RED (before any production code)
`php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/<file>`:

| File | Result |
|---|---|
| `PreCheckRefusalTest` | `Tests: 3, Errors: 3`: `Class "…\Domain\Import\PreCheckRefusal" not found` |
| `ImportPreChecksTest` | `Tests: 29, Errors: 29`: `ImportPreChecks` not found (5), `PreCheckRefusal` not found (24) |

## D. GREEN
| File | Result |
|---|---|
| `PreCheckRefusalTest` | `OK (3 tests, 13 assertions)` |
| `ImportPreChecksTest` | `OK (29 tests, 43 assertions)` |

**What is pinned:**
- the nine strings and their retryability (case count 9);
- C-1: a pass, **each of the six fields** unequal, exact equality (a trailing space or different case refuses), `notFound`, both Unknown reasons;
- GB-4: the cited part alone, duplicates and another agreeing part, Governance's Conflicting with equal items, `none`, the cited resolution or part missing, **each of the six fields** differing in another item, both Unknown reasons;
- dates: **the `CalendarRefusal` `cases()` test** (count 3, every case mapped), the effective day itself, reference = decision = effective = today, reference date after today, the day before the effective day, today before the decision day (effective earlier), the order inside the stage (calendar → reference date → effect), and month and year ends.

**D-473 G4 condition:** the `cases()` tests now cover all three enums. `RegisterAttestationOutcome` (3) and `PackageAttestationsOutcome` (4) were covered in slice 4.1; `CalendarRefusal` (3) is covered here.

## E. Planted faults (each planted with a deliberate edit, run, then reverted with an edit; see §G for how restoration was verified)
| # | Fault | Caught by | Result |
|---|---|---|---|
| G1 | C-1: `validationVersion` not compared with the stored snapshot | `…six_fields_unequal…` data set `validationVersion` | `Tests: 29, Failures: 1` |
| G2 | GB-4: only the package fingerprint compared | `…another_listed_part_differing…` data sets package, snapshot, snapshotFingerprint, referenceDate, validationVersion | `Failures: 5` |
| G3 | GB-4: the cited part's absence ignored | `test_gb4_none_or_a_list_without_the_cited_part_refuses` | `Failures: 1` |
| G4 | GB-4: Governance's `conflicting` verdict ignored | `test_gb4_conflicting_refuses_even_when_every_item_would_compare_equal` | `Failures: 1` |
| G5 | dates: off by one (the effective day itself refused) | 3 date tests | `Failures: 3` |
| G6 | dates: the decision day ignored | `…before_the_decision_day…` | `Failures: 1` |
| G7 | dates: `BeforeCalendar` mapped to `calendar-unavailable` | the `CalendarRefusal` `cases()` test | `Failures: 1` |
| G8 | `reference-date-in-future` made not retryable | `test_every_reason_string_and_its_retryability_are_pinned` | `Tests: 3, Failures: 1` |

Plan §G faults that belong to later slices are not planted here: eager reads, a Governance read inside `protect`, the order across stages and the command validated after the lock.

## F. Regression
| Run | Result |
|---|---|
| Organisation unit `… tests/Unit/Contexts/Organisation` | `OK (472 tests, 985 assertions)` (440 + 32): **passed** |
| Ratchet; boundary; caller; day guard; calendar conversion guard | `OK (20, 1370)`, `OK (5, 12)`, `OK (13, 13)`, `OK (10, 36)`, `OK (17, 17)`: **passed** |
| Architecture suite `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | `Tests: 487, Assertions: 2895, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`; **0 failures**; **72 of 72 error blocks carry SQLSTATE[08006]**: they **could not execute** (no database outside the harness) |
| PostgreSQL (harness) | **not run**: slice 4.2 adds no database-facing code |
| Full default suite | **not run** (planned at 4.5) |

## G. Process incident, disclosed
- **The plan:** run the planted faults through a small runner script that backed up the two files and restored them with `cp`.
- **What happened:** the command creating the script and the backups was **denied**. The fault edit for G1, issued in the same step, **had already applied** to `ImportPreChecks.php`. No backup existed.
- **Recovery:** I reverted it at once with a manual edit, restoring the exact line originally written. The test file was GREEN again (`OK (29 tests, 43 assertions)`). The reference hashes in §A were taken then.
- **How the faults then ran:** without the script, as edit → test run → reverse edit. After G1–G4, and after G5–G8, both files were checked against the reference hashes, and both matched.
- **Limitation:** there is no hash from *before* the accidental first application, so that one revert is verified by text and by the tests, not by a pre-fault hash.

## H. Observations
- `ImportPreChecks` is `final readonly` with instance methods and no dependencies, so the handler (4.4) can receive it by construction.
- `AttestationAnswerUnexpected` is now also thrown by Application code, for an unlisted reason or an unmapped calendar refusal. Both are unreachable today, because the port refuses unlisted reasons and the enum is closed.
- Observations carried unchanged: S5S3-13, S5S3-11, S5S3F-4, S5S4-3 … 5, PBDIGIT-439, the assertion-count variance, the repeated id pattern, OBS-S41-IDX, O-1, O-2.

**Slice 4.3 has not started.** Completing 4.2 authorises nothing further (D-476).
