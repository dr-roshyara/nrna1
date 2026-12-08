# 12 — S-5 Step 5: attested import execution

**Status (2026-12-03):** plan Rev 1.4.1 approved (D-491; `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md`). **Slice 5.1** (the row store and migration 500600, this first part) implemented test-first under D-491 (evidence 28); independent review ACCEPT WITH CONDITIONS; **accepted with conditions R51-1/R51-2 (D-492)**; the test-only follow-up done (evidence 29) and independently verified; **the recorder-fingerprint reading ratified and slice 5.1 CLOSED (D-493)**. **Slice 5.2** (the recorder adapter, second part of this guide) implemented test-first under D-494 and D-495 (evidence 30); independent review ACCEPT; **slice 5.2 CLOSED (D-497)**. **Slice 5.3** (the executor, third part) implemented test-first under D-500 and D-498 (evidence 31); review ACCEPT WITH CONDITIONS; **accepted with conditions C1–C3 (D-501)**; follow-up done (evidence 32), awaiting its verification. Slices 5.4–5.6 are not authorised. Development and test only (D-288); no production caller (D-455).

## Purpose
Step 5 executes the Importable rows of an attested package by recording each one through S-4. Every row is executed **write-ahead**: the full S-4 command is frozen as an **intent** before it is sent, resent verbatim until S-4 answers, and every answer is kept as an append-only **row result**. Slice 5.1 builds that memory: two tables in the organisation's own database and the port that reads and writes them. It calls nothing outside Organisation and decides no business rule.

## Where it fits
| Layer | Type | Role |
|---|---|---|
| Domain | `Domain/Import/RowIntent` | the frozen S-4 command, in Organisation's language (plan §C.3) |
| | `RowResult`, `RowWaitingReason`, `RunFailureReason` | the closed reason sets (§C.7): final, waiting, run failure |
| Application (Ports) | `Application/Import/Ports/ImportRowStore` | the port |
| | `StoredRowIntent`, `RowResultRecord` | its answers (a disclosed S5G-7 extension, the Principal 2026-12-03) |
| Infrastructure | `Infrastructure/Import/PostgresImportRowStore` | the PostgreSQL adapter |
| | `RoutedImportRowStore` | the routed organisation's connection only |
| | `Database/OrganisationMigrations/2026_12_04_500600_create_organisation_import_rows.php` | the two tables |
| | `OrganisationServiceProvider` | `ImportRowStore` → `RoutedImportRowStore` |

## Design decisions
- **First writer wins (parent §6.2):** at most one *kept* intent per (organisation, package, row), enforced by a partial unique index; `freeze` returns whichever intent is kept.
- **Only an S-4 refusal releases an intent (§C.3);** no exception ever does. `releaseWithResult` writes the release and its result in **one** protected transaction (S5R-7) and refuses to run outside one.
- **Append-only results;** a row's latest result is its highest `seq` (§D).
- **Every write inside `ImportLock::protect`** — the store never opens a transaction; S-3, Identity and S-4 are never called inside one (§D "Writes").
- **The database enforces the rules, not only the code** (S5R-7): keys, composite FKs (a result can cite only its own row's intent), CHECKs and triggers, each pinned by SQLSTATE and name.
- **`RowIntent` holds plain strings for `memberIdIfNew` and `factId` (R51-10, D-492):** §C.3 says they come from `ImportIdentifiers`, an Application type; the Domain cannot depend on it, so the executor (slice 5.3) passes its string values.
- **Recorder fingerprint (ratified by D-493 as the reading of §D):** S-4's own fingerprint has the form `<label>:<64 hex>`; only the two citation fingerprints are `sha256:`.

## How it works
```php
// the executor (slice 5.3) will do, inside protect:
$kept = $rows->freeze($organisation, $package, $row, $run, $intent);    // first writer wins
// … S-4 is called OUTSIDE protect with $kept->intent …
$rows->appendResult($organisation, $package, $row, $run, RowResult::Recorded, null, $entry, $kept->intentId);
// or, on an S-4 refusal (release + result, both or neither):
$released = $rows->releaseWithResult($organisation, $package, $row, $run, $kept->intentId,
    RowWaitingReason::AuthorityDate, 'part-not-yet-in-effect', null);   // false: the intent was no longer kept
```

```sql
-- freeze (PostgresImportRowStore)
INSERT INTO org_import_row_intents (…) VALUES (…)
ON CONFLICT (organisation_id, package, row_id) WHERE released_at IS NULL DO NOTHING;   -- then re-read

-- appendResult: seq per row, in the same statement
INSERT INTO org_import_row_results (…, seq, …)
SELECT …, coalesce(max(r.seq), 0) + 1, … FROM org_import_row_results r
 WHERE r.organisation_id = ? AND r.package = ? AND r.row_id = ? RETURNING seq;
```

The intent trigger allows exactly one change — `released_at` from null to a value:
```sql
kept := NEW;
kept.released_at := OLD.released_at;
IF OLD.released_at IS NOT NULL OR NEW.released_at IS NULL OR kept <> OLD THEN
  RAISE EXCEPTION 'org_import_row_intents: an intent is never changed, only released once';
END IF;
```

## How to use and extend
- Resolve `ImportRowStore` from the container; call writes only inside `ImportLock::protect($lease, fn () => …)`.
- `latestResults` (for the report, slice 5.5) gives each row's latest `RowResultRecord`, with `isFinal()` and the cited `StoredRowIntent` (released or kept, or null).
- `keptIntents` gives the rows whose outcome is still unknown (an intent sent, no answer kept).
- A new reason value is a change to a closed set: the `cases()` test, the migration CHECK and the plan's §C.7 change together (a new migration — 500600 is forward-only).

## Testing
- Unit: `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/RowIntentTest.php tests/Unit/Contexts/Organisation/Import/RowReasonSetsTest.php`.
- PostgreSQL (isolated harness only, never the development database): `MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation/Import/PostgresImportRowStoreTest.php`.
- Database cases use their own transaction and roll back (`assertRefused`/`assertAccepted`), so one refused statement never affects the next.

## Pitfalls
- **A plain TRUNCATE of `org_import_runs` or `org_import_package_rows` is now refused by the FK guard (0A000) before their triggers;** tests that pin the trigger's P0001 use `TRUNCATE … CASCADE` (evidence 28 §E).
- **`OrganisationMigrationSetTest` reads SQL keywords followed by a word as table references** — `IS DISTINCT FROM OLD` reads as table `old`. Word trigger texts and comments without "FROM <word>".
- **`OrganisationCalendarConversionGuardTest` matches `date(` in any Organisation code, string literals included** — write "calendar day; fail closed", not "date (fail closed)".
- **`DISTINCT ON` must match the leading `ORDER BY`** — including its `COLLATE`.
- **A trigger rule is proven only by a case it alone decides** (R51-1): the "only `released_at`, once" rule is pinned by releases made *together with* another change (incl. NULL ↔ value), with planted faults F5/F6 (evidence 29).
- **Never name a test helper `run()`** — it overrides PHPUnit's final `TestCase::run()`.
- **No personal data** in `reason` or results: `reason` is a format-checked machine string; the person reference in an intent is the opaque reference S-3 issued.

## Traceability
Plan Rev 1.4.1 §C.3, §C.7, §D, §G, §H (slice 5.1); D-489 (S5G-5, S5G-7, S5G-8, S5G-9); D-491; the Principal's two decisions of 2026-12-03 (record types; CASCADE); evidence 28; PBDIGIT-433.

---

# Part 2 — slice 5.2: the recorder adapter over Membership's S-4

## Purpose
The executor (slice 5.3) sends each frozen intent to Membership's S-4 command `RecordAttestedMembership`, which records the row as a membership **fact**. Membership owns that fact; Organisation only sends. Slice 5.2 gives Organisation its own port for that call and the one adapter that answers it, translating S-4's outcome into Organisation's language. It decides nothing: mapping the answer (recorded, waiting, refused, failed) is slice 5.3's.

## Where it fits
| Layer | Type | Role |
|---|---|---|
| Application (Ports) | `Application/Import/Ports/AttestedMembershipRecorder` | the port: `fingerprintOf(TenantId, RowIntent)`, `record(TenantId, RowIntent)` |
| | `RecorderAnswer` | appended, or refused with S-4's own strings |
| Infrastructure | `Infrastructure/Import/MembershipAttestedMembershipRecorder` | the anti-corruption adapter over S-4 |
| | `OrganisationServiceProvider` | `AttestedMembershipRecorder` → `MembershipAttestedMembershipRecorder` |
| Tests (architecture) | `baselines/published-language.json` | +5 S-4 types (S5G-1) |
| | `MembershipAttestedRecordingCallerTest` | the adapter is S-4's one authorised caller |
| | `MembershipLedgerIsolationTest` | the adapter file admitted (D-495) |

## Design decisions
- **Published language only (S5G-1):** `RecordAttestedMembership`, `RecordAttestedMembershipHandler`, `CommandOutcome`, `ApplicationRefusal`, `AttestedCitation`, and the already published `GovernanceDays`. `RefusalReason` and `ApplicationRefusal` are read only as `->value`.
- **The fingerprint includes the organisation (D-494 (1)):** S-4's `fingerprint()` hashes every command field including `tenantId` and excluding the idempotency key. The adapter returns exactly S-4's `fingerprint()` of the command it builds, never a fingerprint of its own.
- **Days:** `GovernanceDays::dayOf(date) − GovernanceDays::dayOf(1970, 1, 1)` (D-412): the one conversion, with no literal offset.
- **The handler is resolved from the container at each call,** so S-4 runs on the routed organisation's ledger with Governance's real C-2 (Membership's own contextual binding). **Never inside a transaction; nothing caught.**
- **The R5 guard (D-495):** `MembershipLedgerIsolationTest` keeps Election-only eligibility away from the ledger. It admits this one file as the Organisation → Membership write path, until PBDIGIT-398's per-symbol allowance replaces the exemption.

## How it works
```php
// Infrastructure/Import/MembershipAttestedMembershipRecorder.php
public function record(TenantId $organisation, RowIntent $intent): RecorderAnswer
{
    $command = $this->command($organisation, $intent);

    return self::answerFrom($this->container->make(RecordAttestedMembershipHandler::class)->handle($command));
}

public static function answerFrom(CommandOutcome $outcome): RecorderAnswer
{
    if ($outcome->isAppended()) {
        return RecorderAnswer::appended();
    }
    $domain = $outcome->domainRefusal();
    if ($domain !== null) {
        return RecorderAnswer::refusedByDomain($domain->value);
    }
    $application = $outcome->applicationRefusal()
        ?? throw new \LogicException('S-4 answered neither appended nor refused (fail closed).');

    return RecorderAnswer::refused($application->value, $outcome->authorityReason());
}
```

## How to use and extend (slice 5.3)
- At c0, freeze `recorderFingerprint = fingerprintOf(O, intent)`. Before every send, assert that `fingerprintOf(O, intent)` still equals it; a mismatch fails the run with `failed (integrity)` (§C.2 c).
- Call `record` **outside** `ImportLock::protect` and outside any transaction. Classify every exception with the `FailureClassifier`.
- Map `RecorderAnswer` by the parent §6.2 tables; an unlisted string fails the run. The S-4 strings come in two forms:
  - `snake_case` for S-4's refusals (`membership_already_recorded`, `not_authorised`);
  - `kebab-case` for Governance's authority reasons (`part-not-yet-in-effect`, `boundary-not-closed`).

## Testing
- Unit: `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/MembershipAttestedMembershipRecorderTest.php`. It covers the command, four day cases, S-4 fingerprint parity, and the exhaustive translation (49 domain and 9 application refusals, each count pinned).
- PostgreSQL (isolated harness only): `MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation/Import/MembershipAttestedMembershipRecorderPostgresTest.php`. It covers append, original append on resend, already recorded, key conflict, authority refusal, and propagation.

## Pitfalls
- **A new `RefusalReason` or `ApplicationRefusal` case fails the count pin on purpose.** Look at it, then update the count and the 5.3 mapping tables together.
- **Any class outside Membership that names `Membership\…\Organisational` fails R5.** Only this adapter is admitted (D-495). Do not add a second file; extend through PBDIGIT-398's mechanism.
- **Do not wrap `record` in a transaction.** Governance refuses to run inside one, and the PostgreSQL test pins that refusal.
- **Never count enum cases with `grep "case "`**: comment lines match too. Use `count(Enum::cases())`.

## Traceability (part 2)
Plan Rev 1.4.1 §C.4, §G "Adapter", §H (slice 5.2); D-457 Q-S5-13 (i); D-489 S5G-1, S5G-4; D-494; D-495; evidence 30; PBDIGIT-433.

---

# Part 3 — slice 5.3: the import row executor

## Purpose
The executor is where an attested register becomes members. For each Importable row of the snapshot it:
1. records the person in Organisation (S-3);
2. obtains the Identity reference if missing (through S-3);
3. freezes the write-ahead intent;
4. sends it to Membership's S-4;
5. records the answer.

It decides nothing about authority. Membership decides the fact, and Governance (inside S-4) decides the authority. It maps every answer by the parent §6.2 tables, and fails the run on anything it does not know.

## Where it fits
| Layer | Type | Role |
|---|---|---|
| Application | `Application/Import/ImportRowExecutor` | re-validation, steps a–d, the tables, release, exceptions, the run's end |
| | `ImportRunEndFailed` | a failure whose recording failed too (both kept) |
| Tests (architecture) | `OrganisationPersonRecordCallerTest` | the executor may name only `RecordPersonHandler` and `IssuePersonReferenceHandler` |
| | `OrganisationImportCallerTest` | S5G-6: the executor is the recorder port's only consumer |
| | `OrganisationImportBoundaryTest` | the executor names no Identity, Membership or Governance type |

## Design decisions
- **The tables are data** (`STEP_A`, `STEP_B`, `S4_DOMAIN`, `S4_APPLICATION`), literal and count-pinned (R52-4). `decision()` turns any unlisted string into `fail:unlisted-answer` (S5V-6).
- **Release only with a row result (D-498 (1)).** A `final:` or `wait:` S-4 refusal releases the intent together with its result in one `protect`. A `fail:` refusal keeps the intent: the row reads `outcome-unknown` until a re-run resends it. No exception ever releases.
- **The intent is built OUTSIDE the protected write (C1, R53-1).** A refusal while building it (a `RowIntent` value, the recorder's `fingerprintOf`) is the executor's own code → `unexpected-exception`, never `own-store-failure`. Only the `freeze` itself runs inside `protect`.
- **`personDecision()` (D-501 extraction)** holds the person-answer contract checks (no E, no R → integrity), so they are testable although the real S-3 never produces such answers.
- **The fingerprint (D-498 (2), R52-6).** It is computed from a provisional intent (`PROVISIONAL_FINGERPRINT`), because S-4 leaves that field out of its fingerprint. It is asserted before every send.
- **A kept intent governs** (S5V-3), and its row is never reclassified (S5R-3).
- **Own-store failures always fail the run;** only external calls can make a row wait (S5R-6). After an external transient error, the lock is proven again before the next external call.
- **The lost-lock rule:** no transition after a lost lock. If recording a failure loses the lock, a new `ImportLockLost` carries the original.

## How it works
```php
// Application/Import/ImportRowExecutor.php — one row, steps a → d (abridged)
$a = $this->external(fn () => $this->recordPerson->handle(new RecordPerson($o, $ids->personRecordingKey(), $name, …, $p, $id)), …);
$decision = self::decision(self::STEP_A, $a->outcome->value);          // continue | issue-reference | final:… | wait:… | fail:…
// … b: IssuePersonReference(E) when R is null …
$intent = $kept ?? $this->write($lease, fn () => $this->rows->freeze($o, $p, $id, $run, $this->newIntent(…)), $fail);
if ($this->recorder->fingerprintOf($o, $intent->intent) !== $intent->intent->recorderFingerprint) {
    return RunFailureReason::Integrity;
}
$answer = $this->external(fn () => $this->recorder->record($o, $intent->intent), …);
```

## How to use and extend (slice 5.4)
- The handover (`ExecuteAttestedImportHandler`) calls `execute($lease, $run, $stored, $cited, $importer, $today)` after `open(Running)`. It passes the pre-check's `today` and the C-1 `AttestedPart` instance (S5G-2 (c), R42-5), then wraps the returned `{state, ended}` into `ImportExecutionResult`.
- **A new S-3 or S-4 answer** is added to its table and to the literal pin in the test, together with the parent table entry. Never only in code.

## Testing
- `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php`: 69 tests (49 methods + 20 seeds). S-3 is real, over the People doubles; every port is faked. The fakes refuse a write outside `protect` (R51-5). It includes 20 seeded property-based state-machine runs (D-498 (3)).
- **To make an exception escape S-3** (not an S-3 answer), set `$this->s3People = new ExecThrowingPeople($this->people, $error)`: its first `findByRecordingKey` throws `$error` once (M9b, D-503).

## Pitfalls
- **Never call S-3, Identity or S-4 inside `protect`,** and never write an own-store row outside it.
- **Do not catch exceptions around the recorder or S-3 yourself:** the executor's `external()` classifies them. A swallowed exception would look like an answer.
- **`assertSame` on an associative array compares key order too.** Sort before comparing when order is not the invariant.
- **A test double can guarantee an invariant by itself** (R53-3): "one kept intent" and "one append" are enforced by `ExecRowStore` and `ExecRecorder`, not proven about the executor. Prove the executor's own behaviour instead, e.g. "never freezes over a kept intent", and make every fault family actually occur. A port without a removal method guarantees "append-only" by itself too (evidence 33 §D).
- **A mutant has sibling sites.** M9 ("a step-a/b wait carries no intent") has four sites. The step-a S-3 answer and the step-a transient error are killed. The two step-b sites cannot run while an intent is kept, because a record's R is set once and never cleared, so they are disclosed as unreachable rather than tested (evidence 33 §C).
- **The test helper must not be named `run()`** (PHPUnit's final method). I repeated this mistake from slice 5.1.

## Traceability (part 3)
Plan Rev 1.4.1 §C.2, §C.7, §G, §H (slice 5.3); parent §6.2; D-489 S5G-2, S5G-6; D-497 (4); D-498; D-500; D-501; D-503 (slice 5.3 CLOSED); evidence 31, 32, 33; PBDIGIT-433.

# Part 4 — slice 5.4: the handover and the result

## Purpose
Slice 5.4 makes S-5 a working import end to end, without the report. One `ExecuteAttestedImport` call now runs these steps, all inside one lock:
1. the Step 4 pre-checks;
2. after a pass, it opens a `running` run;
3. the executor of part 3 runs that run and ends it.

The call returns `ImportExecutionResult`.

## Where it fits
| Layer | Type | Role |
|---|---|---|
| Application | `Application/Import/ExecuteAttestedImportHandler` | pre-checks → `open(Running)` → `ImportRowExecutor::execute`, in one `underLock` closure |
| | `Application/Import/ImportExecutionResult` (new) | the call's result: the Step 4 outcomes, or `executed(run, state, ended)`; plus `interrupted` and `release` |
| | `Application/Import/PreCheckResult` | internal to the handler now; a pass also carries the `StoredSubmission` that `find` read |
| Infrastructure | `OrganisationServiceProvider` | **unchanged**: the container autowires the executor from the existing bindings |

## Design decisions
- **G3 is superseded for Step 5 (D-489 Q-A).** A pass opens ONE `running` run through `protect` before any row. A lost lock at `open` propagates, and nothing executes.
- **The same lock body (§C.1).** The pass is not returned and re-entered: `preCheckThenExecute` continues in the same closure. The stored package comes from the pass (`pre.stored`), with no second `find` (S5R-9).
- **One `today` (S5G-2).** The executor gets the pass's `today`; the handler reads no second one.
- **The release is information, in the call result only (S5G-3).** It is never persisted, never in the report, and never changes the run state.
- **No counts (D-504 G-1).** `executed` carries `run`, `state` and `ended` only. The counts per state and per waiting reason come from slice 5.5's report alone.
- **The handler test uses the real executor (D-504 G-2).** `ImportRowExecutor` is `final`, so the test builds it over fake ports (`Step5RowStore`, `Step5Recorder`, `Step5NoHoldings`) and the People doubles.

## How it works
```php
public function handle(ExecuteAttestedImport $command): ImportExecutionResult
{
    $locked = $this->lifecycle->underLock($command->organisation, $command->package,
        fn (ImportLease $lease): ImportExecutionResult => $this->preCheckThenExecute($lease, $command));
    if (!$locked->acquired) {
        return ImportExecutionResult::runInProgress();
    }

    return $locked->value->withLock($locked->interrupted, $locked->release);
}

private function preCheckThenExecute(ImportLease $lease, ExecuteAttestedImport $command): ImportExecutionResult
{
    $pre = $this->preCheck($lease, $command);
    if (!$pre->isPassed()) {
        return ImportExecutionResult::fromPreCheck($pre);
    }
    // … stored, attested and today taken from the pass …
    $run = $this->lifecycle->open($lease, RunState::Running, null, $command->inputs);
    $ended = $this->executor->execute($lease, $run, $stored, $attested, $command->inputs->importer, $today);

    return ImportExecutionResult::executed($run, $ended['state'], $ended['ended']);
}
```

## How to use and extend (slice 5.5)
- **Read the result by outcome:**
  - `isRunInProgress()`, `isPackageUnknown()` and `isRefused()` (with `refusal`, `run` and `retryable()`) are the Step 4 outcomes, unchanged;
  - `isExecuted()` comes with `run`, `state` and `ended`.
  - `ended === false` means the run was no longer `running` when the executor tried to end it. Never assume it ended.
- **Slice 5.5's report** reads the row store, never `ImportExecutionResult`. Do not add counts to the result (D-504 G-1).

## Testing
- **Unit:** `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/ExecuteAttestedImportHandlerTest.php`, 27 tests.
  - Three Step 4 tests reach a pass: two are rewritten (§C.1), and the stale-runs test's body is unchanged.
  - The new tests cover:
    - a lost lock at `open`;
    - the release and `interrupted`, on an executed and on a refused result (D-505 C3);
    - the pass's `today` on two different clock days (D-505 C2) and the C-1 citation as the executor uses them;
    - a lost end compare-and-set → `ended: false` (D-505 C1);
    - the run id `open` returned is the one executed and ended (R54-5);
    - a waiting row.
  - The fakes keep one shared write log, so "the run is opened before any row, and ended last" is one assertion.
- **PostgreSQL**, isolated harness only: `MEMBERSHIP_PG_EVIDENCE_DIR=<dir> MEMBERSHIP_PG_IMAGE=<pinned image> bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation/Import/ExecuteAttestedImportPostgresTest.php`, 15 tests.
  - **End to end:** an attested package with Importable, already-lapsed, projected-lapsed, Held and Refused rows records E, R, one membership and the contact for exactly the Importable rows. A re-run changes nothing.
  - **The waiting path:** with Identity unavailable, the run ends `completed-with-waiting` (`reference-pending`). A re-run, with the production binding back, completes it.

## Pitfalls
- **To make Identity unavailable on PostgreSQL,** bind `PersonReferences` to an instance (`$this->app->instance(...)`). Give the production binding back with `forgetInstance`. The handler is resolved afresh on each call, so the next call sees the change.
- **`PreCheckResult` is internal now.** A test that type-hints it for `handle()`'s value gets a `TypeError` under `strict_types`.
- **A type change hides a test's own RED.** Against the pre-slice code, every PostgreSQL test fails on the return type first, so the two new tests' own assertions were not seen failing (evidence 34 §C).
- **A fixture that always gives the same answer hides a fault.** A constant run id, one fixed clock day and an end compare-and-set that always wins each let a mutant survive (R54-1, R54-2, R54-5). Make the double's answer configurable, and test a second value.

## Traceability (part 4)
Plan Rev 1.4.1 §B, §C.1, §C.5, §G, §H 5.4; D-489 Q-A, S5G-2, S5G-3, S5G-7; D-504 (G-1, G-2); D-505; D-506 (slice 5.4 CLOSED); evidence 34, 35; PBDIGIT-433.

# Part 5 — slice 5.5: the cumulative report

## Purpose
`ImportReport` answers "what has this package's import done so far?" from the stored records alone. For every row of the attested snapshot V it gives:
- the validation outcome;
- for each Importable row, one of four report states, the latest result, the run that produced it, E, and the part and importer its fact cites.

It also gives counts per state, per final result and per waiting reason, and every run with its state.

## Where it fits
| Layer | Type | Role |
|---|---|---|
| Application | `Application/Import/ImportReport` | the query: `of(organisation, package): ?PackageImportReport`; reads `ImportStore`, `ImportRowStore`, `ImportRunStore`; no lock, no write |
| | `PackageImportReport`, `ImportReportRow`, `ImportReportRun`, `ReportRowState` | its answer types (not published) |
| Infrastructure | — | nothing new: the container autowires the report from the routed stores |

## Design decisions
- **Four states, in precedence order (S5R-4, F11-2).** `ImportReport::importableRow` evaluates them in this order:
  1. `outcome-unknown`: a kept intent that the latest result does not reference;
  2. `final`;
  3. `waiting`;
  4. `not-yet-attempted`.

  `outcome-unknown` comes first because a kept intent newer than the latest result may already have been sent.
- **The citation comes through the result's `intent_id` (S5R-4).** Released intents are included, so a refusal still shows what it cited. For `outcome-unknown` the citation is the kept intent's. A result with no intent shows none.
- **The O-4 wording is for refused runs only (D-507 R-1).** A run refused `conflicting-attestations` at the pre-check carries the note "the cited part is absent from the package's attestation list, or the package's attestations disagree". A run that failed mid-run with that reason keeps its plain reason. No new reason code.
- **No submitted package means no report (D-507 R-2):** `of()` returns null.
- **No personal data (parent §8 item 7):** row ids, outcomes, E and references only. Never the name or the contact.
- **Not in the report:** the lock release (S5G-3) and run-level citation (S4R-12).

## How it works
```php
// 1. outcome-unknown: a kept intent the latest result does not reference (S5R-4; F12-1)
if ($kept !== null && $latest?->intent?->intentId !== $kept->intentId) {
    return self::row($id, $kind, $validationReason, ReportRowState::OutcomeUnknown, null, null, $latest, $kept);
}
if ($latest === null) {
    return self::row($id, $kind, $validationReason, ReportRowState::NotYetAttempted, null, null, null, null);
}
$state = $latest->result instanceof RowResult ? ReportRowState::Final : ReportRowState::Waiting;

return self::row($id, $kind, $validationReason, $state, $latest->result->value, $latest->reason, $latest, $latest->intent);
```

## How to use and extend
- `app(ImportReport::class)->of($organisation, $package)`. It is read-only and takes no lock.
- **It is consistent when no run of the package is in progress (D-508, R55-6).** Its reads are separate statements that share no snapshot. A report taken while a run shows `running` may mix two moments; for example, a row may show `not-yet-attempted` between its outcome-unknown and final states. A snapshot fix is PBDIGIT-443, not scheduled.
- **`outcome-unknown` means "re-run required".** Never present it as recorded or as not recorded.
- **A new state** must be added to `ReportRowState` (the counts include every case) and placed explicitly in the precedence order.

## Testing
- **Unit:** `tests/Unit/Contexts/Organisation/Import/ImportReportTest.php`, 15 tests. They cover:
  - each state;
  - the overlap case (a waiting result of a released intent and a newer kept intent);
  - the F12-1 case (a later step-a/b result without an intent);
  - a refusal with a released intent;
  - `changed-since-attestation`;
  - counts, including an outcome-unknown row (D-508);
  - the O-4 wording for `conflicting-attestations` refused runs only, and not for another refusal reason (D-508);
  - an outcome-unknown row's `result` and `reason` are null (D-508);
  - no name or e-mail, with all four states present (D-508);
  - no lock, and no write (the row store is sealed).
- **PostgreSQL**, isolated harness: `tests/Feature/Contexts/Organisation/Import/ImportReportPostgresTest.php`, 3 tests.
  - After the end-to-end import, the report matches the tables row by row.
  - `not-yet-attempted` → `waiting` (Identity unavailable) → `outcome-unknown` for an intent frozen through the store. Its citation is compared with `org_import_row_intents` (D-508).
  - A package never submitted has no report.

## Pitfalls
- **Cite through the result, not the row.** A row's kept intent can be newer than its latest result. Citing the kept intent for a final result shows the wrong part (planted fault R1, evidence 36).
- **Compare intent ids, not presence.** "Has a kept intent and a latest result" is not enough for `final`/`waiting`. The latest result must reference that very intent (fault R2).

## Traceability (part 5)
Plan Rev 1.4.1 §C.6, §G "Report", §H 5.5; S5R-4; F11-2; F12-1; S4R-12; D-486 O-4; D-507 (R-1, R-2); D-508; D-509 (slice 5.5 CLOSED); evidence 36, 37; PBDIGIT-433; PBDIGIT-443 (snapshot consistency, open).

# Part 6 — slice 5.6: Step 5 close-out (summary)

## What Step 5 delivers (on the branch only; nothing merged)
`ExecuteAttestedImportHandler` takes an attested register package from pre-checks to recorded memberships in one lock, and `ImportReport` reads back what happened. The pieces, by slice:

| Slice | Delivers | Closed by |
|---|---|---|
| 5.1 | the row store: write-ahead intents (first writer wins, released only together with a row result) and append-only results; migration 500600 | D-493 |
| 5.2 | the recorder adapter over Membership's S-4 (`AttestedMembershipRecorder`) | D-497 |
| 5.3 | the import row executor: re-validation, steps a–d, the mapping tables, the exception and lock-loss rules | D-503 |
| 5.4 | the handover: a pass opens one `running` run in the same lock and executes it; `ImportExecutionResult` | D-506 |
| 5.5 | the cumulative report: four row states in precedence, the citation through the result's intent, no personal data | D-509 |

## Reading order for a newcomer
Parts 1 → 5 above, then evidence 38 (the close-out: regression by name and the fault audit across the step).

## Known limits carried forward
- **PBDIGIT-443:** the report is consistent only when no run is in progress.
- **D-501 to D-509 observations on record**, among them:
  - M5 (an identical rebuilt attested part cannot be told apart);
  - M9c/M9d (unreachable step-b sites);
  - `PreCheckResult`'s dead members (R54-7).
- **The 15 pre-existing failures of the full isolated PostgreSQL suite** (PBDIGIT-432) are outside S-5.
- **Step 5 implies nothing about Steps 6–9,** S-5's acceptance, merge or production use.

## Traceability (part 6)
Plan Rev 1.4.1 §H 5.6, §I; D-510; D-511 (Step 5 ACCEPTED AND CLOSED); evidence 38, 39 (the carry-overs for Steps 6–8 are listed in evidence 39 §B); PBDIGIT-433.
