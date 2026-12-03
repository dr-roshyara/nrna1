# 12 — S-5 Step 5: attested import execution

**Status (2026-12-03):** plan Rev 1.4.1 approved (D-491; `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md`). **Slice 5.1** (the row store and migration 500600, this first part) implemented test-first under D-491 (evidence 28); independent review ACCEPT WITH CONDITIONS; **accepted with conditions R51-1/R51-2 (D-492)**; the test-only follow-up done (evidence 29) and independently verified; **the recorder-fingerprint reading ratified and slice 5.1 CLOSED (D-493)**. **Slice 5.2** (the recorder adapter, second part of this guide) implemented test-first under D-494 and D-495 (evidence 30); independent review ACCEPT; **slice 5.2 CLOSED (D-497)**. Slices 5.3–5.6 are not authorised. Development and test only (D-288); no production caller (D-455).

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
