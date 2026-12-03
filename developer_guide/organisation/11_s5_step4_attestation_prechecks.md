# 11 — S-5 Step 4: attestation reads and pre-checks

**Status (2026-12-03):** plan Rev 2.3 approved (D-473). **Slice 4.1** (attestation reads) **closed (D-475)**. **Slice 4.2** (the pure pre-checks, second part of this guide) implemented test-first (D-476; evidence 20), accepted with conditions (D-477), conditions corrected (evidence 21), **closed (D-478)**. **Slice 4.3** (the run's inputs, third part of this guide) implemented test-first under D-479 and D-478's controls F1–F3 (evidence 22), remediated (evidence 23), **closed (D-481)**. **Slice 4.4** (the command and handler, fourth part) implemented test-first under D-482 (evidence 24), accepted with conditions (D-483), conditions F-1/F-2 met (evidence 25) and independently verified, **closed (D-484)**. **Slice 4.5** (the Step 4 close-out, last part) done under D-485 (evidence 26). **Step 4 as a whole: independent review ACCEPT WITH CONDITIONS; accepted with condition M-1 (D-486)**, a records correction (evidence 27); **M-1 closed, Step 4 accepted and closed (D-487)**. Drafting the Step 5 plan is authorised (D-488, plan only: `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md`, CANDIDATE); Step 5 implementation and production use are not authorised. Development and test only (D-288); no production caller (D-455).

## Purpose
Before an attested register package is executed, the import must know what Governance recorded about it: the **one cited part** (C-1) and **every attestation of the package** (GB-4). Slice 4.1 gives Organisation its own port for those two questions and one adapter that answers it from Governance's **published** reads. It decides nothing: comparing the answers with the stored package is slice 4.2, and **found is not authority** (C-2 is Step 5's).

## Where it fits
| Layer | Type | Role |
|---|---|---|
| Domain | `Domain/Import/AttestedPart` | one attested part, in Organisation language |
| Application (Ports) | `Application/Import/Ports/AttestationReads` | the port |
| | `CitedPartAnswer`, `PackageAttestationsList` | its answers |
| | `AttestationAnswerUnexpected` | fail-closed exception |
| Infrastructure | `Infrastructure/Import/GovernanceAttestationReads` | the anti-corruption adapter over C-1 and GB-4 |
| | `OrganisationServiceProvider` | `AttestationReads` → `GovernanceAttestationReads` |

## Design decisions
- **Published language only (D-457 Q-S5-13 (i), D-473 G1):** the adapter uses `RegisterAttestationLookup`, `RegisterPackageAttestations`, their answers, outcomes and `PackageAttestation` — seven entries in `tests/Architecture/baselines/published-language.json` — plus the already published `GovernanceDays`. Organisation Domain and Application import nothing of Governance (D-376).
- **The citation is two plain strings** — the types of the published C-1 contract (D-460 (c) as read by the Principal, D-473). Organisation never imports Governance's `ResolutionId` / `PartId`.
- **Values are carried byte for byte.** No trim, no normalisation; Governance's order is kept; Governance's own `Conflicting` verdict is carried, not recomputed.
- **Days:** Governance day ordinals become `CalendarDate`s through `GovernanceDays::dateOf` only (D-356, D-412).
- **Fail closed (S4P-7, D-473 G4):** only `boundary-not-closed` and `basis-not-established` become `unknown`; anything else → `AttestationAnswerUnexpected`. Every current outcome case is matched; the `default` arm is unreachable by construction and stays as a safeguard.
- **Nothing is caught:** `NotTheRoutedOrganisation`, Governance's open-transaction `\LogicException`, a malformed citation's `\InvalidArgumentException` and an out-of-range day propagate unchanged.

## How it works
```php
// Infrastructure/Import/GovernanceAttestationReads.php
public function part(TenantId $organisation, string $resolutionRef, string $partRef): CitedPartAnswer
{
    return self::citedPartAnswer($this->lookup->find($organisation, $resolutionRef, $partRef));
}

public static function citedPartAnswer(RegisterAttestationAnswer $answer): CitedPartAnswer
{
    return match ($answer->outcome) {
        RegisterAttestationOutcome::Found => CitedPartAnswer::found(self::foundPart($answer)),
        RegisterAttestationOutcome::NotFound => CitedPartAnswer::notFound(),
        RegisterAttestationOutcome::Unknown => CitedPartAnswer::unknown(self::listedReason($answer->reason, 'C-1')),
        default => throw new AttestationAnswerUnexpected(/* … */),
    };
}
```
`ofPackage` does the same for GB-4: `None` → `PackageAttestationsList::none()`, `Consistent` / `Conflicting` → the list of `AttestedPart`s in Governance's order, `Unknown` → `unknown(reason)`.

## How to use it
```php
$reads = app(AttestationReads::class);            // the routed organisation's context must be bound
$answer = $reads->part($organisation, 'res-a', 'p-att');
if ($answer->isFound()) {
    $answer->part->packageFingerprint;            // compare in the pre-checks (slice 4.2), never here
}
```
**Ask outside any transaction and for the routed organisation.** Both reads close Governance's knowledge boundary (their only write). In Step 4 they run in `underLock`'s body, outside `protect` (plan §C).

## Testing
- **Unit:** `AttestedPartTest`, `AttestationReadsAnswersTest`, `GovernanceAttestationReadsMappingTest` — the `cases()` exhaustiveness tests pin `RegisterAttestationOutcome` at 3 and `PackageAttestationsOutcome` at 4 cases, using Governance's own published factories. A new Governance case turns them RED until its mapping is reviewed.
- **PostgreSQL (harness):** `GovernanceAttestationReadsPostgresTest` reaches every outcome on real Governance (busy boundary → `boundary-not-closed`; a damaged row → `basis-not-established`), routing isolation and the open-transaction refusal.
- **G6 fixture:** `AttestationReadsPostgresTestCase` seeds attestations exactly as `GovernancePostgresTestCase::seedAttestation` does, with only `InMemoryUnitsAsAt` and `StubRecordingAuthority`, and confirms every seed through the real C-1. Test-only; revisited at Step 5.
- **GB-4 field pinning (review F41-1, D-474):** `test_gb4_every_one_of_the_ten_item_values_is_carried_to_its_own_field` gives all ten values distinct inputs and asserts each one; a swap of any two (proved with `referenceDate` ↔ `validationVersion`) turns it RED. Give new mapping tests distinct values too: identical inputs hide swaps.
- **Architecture:** the ratchet (+7, ceilings 219/286 unchanged); `OrganisationImportBoundaryTest` (Governance only through the adapter; Domain/Application Governance-free; the binding); `OrganisationImportCallerTest` (no file in `app/`, `routes/` or `config/` outside Organisation names an S-5 import type, group `use` included). Both file names are the ones parent plan §10 lists.
- **Range ends** (ordinal 0 and 3 652 058, and −1 / 3 652 059 refused) are covered by unit tests only, an accepted deviation from plan §G (D-474).

## Pitfalls
- Do not add a reason to the listed set to make an answer pass; an unlisted reason is a stop, not a mapping gap.
- Do not catch Governance's exceptions in the adapter (planted fault F7 shows the tests that would fail).
- Do not compute days by hand: `GovernanceDayConversionGuardTest` forbids the offset in `app/`.
- Do not call the reads inside `protect` or any transaction.

## Slice 4.2: the pure pre-checks (`PreCheckRefusal`, `ImportPreChecks`)

### Purpose
Decide whether the evidence agrees with the stored package and whether the dates allow the import **now**, without reading anything. The handler (slice 4.4) reads one input at a time and calls the stages in order; each stage returns `null` (pass) or the first refusal of its own stage.

| Layer | Type | Role |
|---|---|---|
| Domain | `Domain/Import/PreCheckRefusal` | the nine reasons; `retryable()` derived, never stored |
| Application | `Application/Import/ImportPreChecks` | three pure stages: `citedPart`, `packageAttestations`, `dates` |

### Design decisions
- **The six attested fields** (D-397, Q-S5-10 (a)) are compared by exact string equality with the stored submission: package ↔ P's id, packageFingerprint ↔ fp(P), snapshot ↔ V's id, snapshotFingerprint ↔ fp(V), referenceDate ↔ P's stored reference date, validationVersion ↔ V's version.
- **Governance's own `conflicting` verdict always refuses**, even when every item compares equal (S4P-7); identical duplicates pass (Q-G2); the cited (resolution, part) must be listed.
- **Dates, in this order:** calendar refusal → reference date after today → today before the effective day or before the decision day. Equality passes. `CalendarRefusal` is matched exhaustively; its `default` arm is unreachable by construction and fails closed.
- **Not here:** reading `today` (the handler reads it once, for the date checks only), parsing the reference date (the handler; unparseable → `package-integrity`), the order across stages, recording the run.

### How it works
```php
// Application/Import/ImportPreChecks.php
public function packageAttestations(PackageAttestationsList $list, AttestedPart $cited): ?PreCheckRefusal
{
    if ($list->isUnknown()) {
        return self::unknown($list->reason);
    }
    if ($list->isConflicting()) {
        return PreCheckRefusal::ConflictingAttestations;
    }
    $listed = false;
    foreach ($list->attestations as $attestation) {
        if (self::sixFields($attestation) !== self::sixFields($cited)) {
            return PreCheckRefusal::ConflictingAttestations;
        }
        $listed = $listed || ($attestation->resolutionRef === $cited->resolutionRef && $attestation->partRef === $cited->partRef);
    }

    return $listed ? null : PreCheckRefusal::ConflictingAttestations;
}
```

### How to use it (an illustration; slice 4.4 built the real handler)
An illustration of the call sequence only (corrected by review R42-1, D-477). The real, tested coordinator is `ExecuteAttestedImportHandler`, described in the slice 4.4 part below; call that, not this sequence:
```php
// $organisation: TenantId; $importStore: ImportStore; $reads: AttestationReads; $calendar: OrganisationCalendarQuery
$stored = $importStore->find($organisation, $package);              // null → package-unknown (handler, 4.4)
$referenceDate = IsoDate::parse($stored->package->referenceDate);  // null → package-integrity, BEFORE any read (4.4)

$checks = new ImportPreChecks();
$answer = $reads->part($organisation, $resolutionRef, $partRef);    // C-1
$refusal = $checks->citedPart($answer, $stored);
if ($refusal === null) {
    $cited = $answer->part;                                         // R42-5: GB-4 checks THIS part — the one C-1 verified
    $refusal = $checks->packageAttestations($reads->ofPackage($organisation, $stored->package->id), $cited);   // GB-4, only now
}
if ($refusal === null) {
    $refusal = $checks->dates($calendar->today($organisation), $referenceDate, $cited);                        // today, read once
}
```
- **Early stop:** a later input is read only when the earlier stage passed.
- **R42-5 invariant:** the part given to `packageAttestations` and `dates` must be `$answer->part` from the C-1 read; the handler never reconstructs or substitutes it (slice 4.4 pins this with a test).
- The real handler also runs this inside `underLock` and records a refused run inside `protect` (slices 4.3/4.4).

### Testing
- `PreCheckRefusalTest`: the nine strings and their retryability pinned (count 9).
- `ImportPreChecksTest`: every table row; **each of the six fields** in C-1 and in GB-4 items (data providers); exact equality; boundaries; the order inside the date stage; the **`CalendarRefusal` `cases()` test** (count 3), which completes D-473 G4's condition.
- Planted faults G1–G8 (evidence 20).

### Pitfalls
- Never compare a subset of the six fields, or trim or normalise them — in C-1 or in GB-4 (both have exact-equality tests; GB-4's added by R42-2).
- Never let a `consistent` list override Governance's `conflicting` verdict, or the reverse.
- Keep the order inside `dates` (calendar → reference date → effect): the test pins it.

## Slice 4.3: the run's inputs (`RunInputs`, migration 500500)

### Purpose
Every run now records **who imported** (the importer, an opaque `ActorId`) and **which attested part it cites** (resolutionRef, partRef), as D-460 (c) required. A refused pre-check (slice 4.4) can thereby be recorded with its evidence. Runs opened before 500500 keep NULL inputs and are still recovered.

| Layer | Type / file | Role |
|---|---|---|
| Application (Ports) | `Application/Import/Ports/RunInputs` | the three inputs; the ONE PHP home of the run-input rule |
| Application | `ImportRunLifecycle::open(…, RunInputs)` | passes them into `protect` |
| Ports / Infrastructure | `ImportRunStore::open(…, RunInputs)`; `RoutedImportRunStore`; `PostgresImportRunStore` | writes them with the run |
| Database | `2026_12_02_500500_add_run_inputs_to_organisation_import_runs` | three columns, the never-NULL CHECK, the trigger's INSERT and UPDATE rules |

### Design decisions (plan §C, §D; D-473 G2a/G2b)
- **One rule, two dialects.**
  - PHP: `preg_match('/[^ \t\n\x0B\f\r]/u', $v) === 1 && !str_contains($v, "\0")`.
  - SQL: `~ '[^ \t\n\v\f\r]'` in a **standard string** inside a nowdoc.
  - It has to be `\x0B` in PHP (PCRE's `\v` is vertical whitespace) and **never an E-string** in SQL (there `\v` is the letter v).
- **The never-NULL CHECK** admits exactly two shapes: all three NULL (legacy rows), or all three present and non-blank. It can never evaluate to NULL.
- **The trigger:**
  - INSERT checks the state first, then requires the three inputs (P0001 "a new run names its importer and cited part").
  - UPDATE adds the inputs to the identity rule with the exact comparison `(NEW.x IS NULL) <> (OLD.x IS NULL) OR NEW.x <> OLD.x`, so NULL never becomes `''` and a value never becomes NULL, while NULL → NULL passes.
- **Exceptions (readiness F4):** `RunInputs` refuses with `\InvalidArgumentException` ("A run's {field} must not be empty or consist only of ASCII whitespace, must be valid UTF-8, and must not contain NUL.", R43-2). The importer is also an `ActorId`, whose own rule `empty(trim($value))` refuses first (`\DomainException`): `''`, the whitespace-only values, `"\0"` — **and `"0"`**, because PHP's `empty("0")` is true (review O-1; `ActorId`'s rule, not the run-input rule). Of the matrix values, only `"\f"`, `"\xFF"` and `"a\0b"` reach `RunInputs` as an importer.
- **Not readable back** through the port (S4R-12): `runs()` is unchanged.
- **S5S3F-6:** `open` reads its `RETURNING` on the write connection (`useReadPdo: false`). This was GREEN at once: inside `protect` Laravel already used it.

### How it works
```php
// Infrastructure/Import/PostgresImportRunStore.php
return $this->write(fn (): string => (string) $this->db->selectOne(
    "INSERT INTO org_import_runs (organisation_id, package, state, reason, ended_at, importer, resolution_ref, part_ref)
     VALUES (?, ?, ?, ?, CASE WHEN ? = 'running' THEN NULL ELSE clock_timestamp() END, ?, ?, ?) RETURNING run_id",
    [$organisation->value(), $package, $state->value, $reason, $state->value,
        $inputs->importer->value(), $inputs->resolutionRef, $inputs->partRef],
    useReadPdo: false,
)->run_id);
```

### How to use it
```php
$inputs = new RunInputs(ActorId::fromString($importer), $resolutionRef, $partRef);   // \InvalidArgumentException / \DomainException
$lifecycle->underLock($organisation, $package, fn (ImportLease $lease) =>
    $lifecycle->open($lease, RunState::Refused, PreCheckRefusal::AttestationMismatch->value, $inputs));
```

### Testing (D-478 controls F1–F3)
- **[PHP]:** `RunInputsTest`, the matrix for the rule, both citation fields, and the layer that refuses each importer value.
- **PostgreSQL:** `PostgresImportRunInputsTest`.
  - **[CHECK] cases (F2):** each case runs in its own explicit transaction with `SET LOCAL session_replication_role = replica` and exactly one bound INSERT. An accepted row is read back before the rollback, nothing runs after a refused statement, and `rollBack()` sits in `finally`. Never `$db->transaction(closure)`.
  - **Trigger INSERT cases:** P0001 plus the message, and they **prove the trigger fires before the CHECK**.
  - **UPDATE identity cases (F1):** each change rides on a valid running → interrupted transition and pins "identity never changes".
  - Also: legacy recovery, and the lifecycle writing the inputs.
- **Step 3 tests:** the 21 `open` call sites gain `RunInputs`, and the raw INSERT gains the columns; codes and messages are unchanged.

### Pitfalls
- Never write the CHECK's class in an E-string, a PHP heredoc or a double-quoted string.
- An identity test that changes only an input on a running row is refused by the **transition** rule too. Pair it with a valid transition and pin the message.
- Inside a transaction, a caught database error leaves it aborted. Roll back explicitly; never commit through `transaction()`.
- No input-length limit exists (F11, recorded only).

## Slice 4.4: the command and handler (`ExecuteAttestedImport`, `ExecuteAttestedImportHandler`, `PreCheckResult`)

### Purpose
One Step 4 attempt, end to end: a validated command, the session lock, the stored package, the three pre-check stages and the outcome. The handler is **thin**: the rules stay in `ImportPreChecks` (4.2), the reads in `AttestationReads` (4.1), the lock and run history in `ImportRunLifecycle` (Step 3, 4.3).

| Layer | Type | Role |
|---|---|---|
| Domain | `RegisterPackage::isPackageId` | the existing package-id rule, exposed (same constant) |
| Application | `ExecuteAttestedImport` | the command; validates itself, so a malformed one never exists |
| Application | `ExecuteAttestedImportHandler` | the coordinator |
| Application | `PreCheckResult` | `run-in-progress` · `package-unknown` · `refused(reason, run)` · `pre-checks-passed(attested, today)` |

### Design decisions (plan §C, §E, §F; D-482)
- **Before any lock:** the package id passes `RegisterPackage::isPackageId`, and the citation and importer value pass `RunInputs`. Otherwise you get `\InvalidArgumentException` and the command is never built. A **well-formed** but never-submitted id is valid; the lock path answers `package-unknown`, unrecorded (G5).
- **Order, with an early stop:**
  1. `underLock` (stale runs marked);
  2. `find`;
  3. the parsed reference date;
  4. C-1;
  5. GB-4;
  6. `today` (read **once**);
  7. dates.

  Each input is read only after the earlier stage passed.
- **What is recorded:**
  - a refusal → `ImportRunLifecycle::open(Refused, reason, command->inputs)` inside `protect`;
  - an integrity failure **from `find` only**, or an unparseable stored reference date → `package-integrity`, recorded before any Governance read;
  - `package-unknown` and `run-in-progress` → nothing;
  - a pass → **no run** (G3).
- **R42-5:** `packageAttestations` and `dates` receive exactly `$answer->part` from the C-1 read. `pre-checks-passed` carries that very instance, and Step 5 continues from it.
- **Failures propagate**, including a rejected run write, which is never turned into `package-integrity`. `underLock` always releases the lock. There is no automatic retry.

### How it works
```php
// Application/Import/ExecuteAttestedImportHandler.php (abridged)
$answer = $this->reads->part($command->organisation, $command->inputs->resolutionRef, $command->inputs->partRef);
$refusal = $this->checks->citedPart($answer, $stored);
if ($refusal !== null) {
    return $this->refuse($lease, $command, $refusal);
}
// R42-5: from here on, the part C-1 returned — never rebuilt, re-read or taken from the GB-4 list
$cited = $answer->part ?? throw new AttestationAnswerUnexpected('C-1 passed without a part (unreachable).');

$refusal = $this->checks->packageAttestations($this->reads->ofPackage($command->organisation, $command->package), $cited);
```

### How to use it
```php
$organisation = TenantId::fromString('0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60');   // the routed organisation (synthetic id)
$result = app(ExecuteAttestedImportHandler::class)->handle(
    new ExecuteAttestedImport($organisation, 'synthetic-pilot-2026-11', 'res-a', 'p-att', ActorId::fromString('importer-1')));
if ($result->isRefused()) {
    $result->refusal;       // PreCheckRefusal; $result->retryable() is derived from it
} elseif ($result->isPassed()) {
    $result->attested;      // the C-1 AttestedPart; Step 5 (not built) continues from here
}
```
Ask for the routed organisation, outside any transaction. There is no production caller (D-455).

### Testing
- **Unit:**
  - `ExecuteAttestedImportTest`: malformed ids, including `"pkg\n"`; agreement with `submit`; the run-input values.
  - `ExecuteAttestedImportHandlerTest`, using fakes plus the real lifecycle, pre-checks and calendar query: every outcome, order and early stop, `today` once, every propagating exception with the lock released, reads outside `protect`, and **R42-5 for both hand-offs**.
- **PostgreSQL:** `ExecuteAttestedImportPostgresTest`, over the G6 fixture: a pass with no run row; mismatch; non-existent citation; conflict; not yet in effect; no time zone; tampered package; unknown package; concurrent attempt; stale run; and (review F-1, D-483) a busy knowledge boundary → `attestation-unavailable`, an unreadable cited attestation → `attestation-unreadable`, a future reference date → `reference-date-in-future`.
- **Planted faults K1–K10** (evidence 24).

### Pitfalls
- Never validate the command after `underLock`; a malformed command must never acquire.
- Never catch `ImportStoreIntegrityFailure` beyond `find`; a run-store failure must propagate as it is.
- Never pass anything but `$answer->part` to stages 2 and 3, and never read `today` twice.

### Closure handover (D-484, 2026-12-03)
**Slice 4.4 is closed.** D-483's conditions F-1 and F-2 are closed, and O-6 and O-7 are done.

**Key files**
- **Production:** `app/Contexts/Organisation/Application/Import/ExecuteAttestedImport.php`, `ExecuteAttestedImportHandler.php` and `PreCheckResult.php`, plus `Domain/Import/RegisterPackage.php` (`isPackageId`). All are unchanged since `930cfc2d2`.
- **Tests:** `tests/Unit/Contexts/Organisation/Import/ExecuteAttestedImportTest.php`, `ExecuteAttestedImportHandlerTest.php` and `tests/Feature/Contexts/Organisation/Import/ExecuteAttestedImportPostgresTest.php`.
- **Evidence:** 24 (implementation and faults K1–K10) and 25 (F-1, F-2) in `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/`.
- **Review and verification reports:** `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-4-independent-review.md` and `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step4-slice4-4-remediation-verification.md`.

**Wiring** (no new binding in 4.4): the handler's constructor takes `ImportRunLifecycle`, `ImportStore`, `AttestationReads`, `OrganisationCalendarQuery` and `ImportPreChecks`. `OrganisationServiceProvider` binds the ports:
- `ImportStore` → `RoutedImportStore`;
- `ImportLock` → `PostgresSessionImportLock`;
- `ImportRunStore` → `RoutedImportRunStore`;
- `AttestationReads` → `GovernanceAttestationReads`, over Governance's published C-1 and GB-4.

`OrganisationCalendarQuery` is autowired.

**Tests the independent verifier executed** (commit `3a86e4116`):

| Command | Result |
|---|---|
| `MEMBERSHIP_PG_EVIDENCE_DIR=<dir> MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation/Import/ExecuteAttestedImportPostgresTest.php` | 13 tests, 90 assertions, passed (PostgreSQL 15.19) |
| the same harness with `tests/Feature/Contexts/Organisation` | 198 tests, 757 assertions, passed |
| `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/ExecuteAttestedImportHandlerTest.php` | 19 tests, 103 assertions, passed |

**Executed results versus fault evidence**
- **Executed by the verifier:** the three runs above.
- **Historical:** the planted faults K1–K10 were run once by Session A (evidence 24 §E; exact changes in evidence 25 §B). The verifier checked them by reasoning and replanted none.
- **Inference only (OBS-1):** for K2 only the handler test was run. The command test's 7 expected failures were never executed.

**Not authorised at D-484:** slice 4.5 (the Step 4 close-out: full default suite, records consolidation, the Step 4 review), Step 5, production migration and production import. *(Slice 4.5 was later authorised by D-485; see the Step 4 close-out below. Everything else stays unauthorised.)*

## Step 4 close-out (slice 4.5, D-485)
**What Step 4 delivers:** from a submitted package to `pre-checks-passed` or a recorded refusal, under the lock, inside Organisation. **What it does not deliver:** execution (Step 5). A pass still imports nothing. Full audit: evidence 26.

**Step 4 at a glance**
| Concern | Where | Slice |
|---|---|---|
| What Governance recorded (C-1 and GB-4) | `AttestationReads` → `GovernanceAttestationReads` (translating adapter over Governance's published language) | 4.1 |
| The rules | `ImportPreChecks` (pure), `PreCheckRefusal` (nine reasons, retryability derived) | 4.2 |
| A refused attempt's inputs | `RunInputs`, migration 500500 | 4.3 |
| One attempt, end to end | `ExecuteAttestedImport` → `ExecuteAttestedImportHandler` → `PreCheckResult` | 4.4 |

**Re-running the Step 4 regression** (the slice 4.5 commands; results in evidence 26 §C):
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation   # 569 / 1225
php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture   # 0 failures; 72 × 08006 = not run, never "passed"
MEMBERSHIP_PG_EVIDENCE_DIR=<dir> MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation   # 198 / 757
MEMBERSHIP_PG_EVIDENCE_DIR=<dir> MEMBERSHIP_PG_IMAGE=<same> bash scripts/testing/membership-pg.sh   # full default: 815, the 15 baseline failures by name
```
**Compare failures by name, not by count.** Diff the sorted failure names against evidence 12 §8. Anything outside that list is a new failure. The default suite does not contain `tests/Feature/Contexts/Organisation` or any unit test: run those separately.

**For Step 5 (observations to pick up, evidence 26 §G):**
- O-2: the handler drops `LockedRun::$release`; consider it for the report;
- the G6 fixture is decided again at Step 5;
- the hand-off on a pass is `PreCheckResult::$attested` and `$today` under the same lock (plan §C, G3).

**Traceability:** PBDIGIT-433 · plan `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` Rev 2.3 §C, §D, §E, §F, §G, §H 4.1–4.5, §I · D-485 (slice 4.5), D-486, D-487 (Step 4 accepted and closed), D-488 (Step 5 plan drafting) · D-473 (G1, G2a, G2b, G3, G4, G5, G6, G7), D-474, D-475 (slice 4.1), D-476, D-477, D-478 (slice 4.2; 4.3 readiness and controls), D-479, D-480, D-481 (slice 4.3), D-482, D-483, D-484 (slice 4.4), D-457 Q-S5-13 (i), D-460 (c), D-376, D-356, D-397, D-412 · evidence 18–27.
