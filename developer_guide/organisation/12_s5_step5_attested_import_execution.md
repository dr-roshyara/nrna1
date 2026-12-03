# 12 — S-5 Step 5: attested import execution

**Status (2026-12-03):** plan Rev 1.4.1 approved (D-491; `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md`). **Slice 5.1** (the row store and migration 500600, this first part) implemented test-first under D-491 (evidence 28); independent review ACCEPT WITH CONDITIONS; **accepted with conditions R51-1/R51-2 (D-492)**; the test-only follow-up done (evidence 29) and independently verified; **the recorder-fingerprint reading ratified and slice 5.1 CLOSED (D-493)**. Slice 5.2 not authorised. Slices 5.2–5.6 are not authorised. Development and test only (D-288); no production caller (D-455).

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
