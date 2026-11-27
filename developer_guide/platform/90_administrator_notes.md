# 90: Administrator notes: Platform routing (PBDIGIT-345)

**A living page, updated per task.**

## Task 2: the Platform registry (2026-11-13)

| Question | Answer |
|---|---|
| New database migration? | **Yes, one, on the CENTRAL database:** `database/migrations/2026_11_13_170000_create_platform_served_organisations.php` creates the empty table `platform_served_organisations` |
| Data migrated? | **No.** The table starts empty. **Legacy organisations are never copied in** (L-2: legacy cutover is out of scope) |
| New configuration or secret? | **No.** The registry stores a credential *reference* (e.g. `secret-store:…`), never a password. Where those references resolve is task 3 |
| Provider | `App\Contexts\Platform\Infrastructure\Providers\PlatformServiceProvider` is registered in `config/app.php` |
| User-visible change? | **None.** Nothing in HTTP, jobs or the legacy tenant path uses the registry yet |

**Deploying it:**
1. **Development:** the normal `php artisan migrate` creates the empty table. **Never `migrate:fresh` or `migrate:refresh` on a development database** (project rule).
2. **Production: don't run it before PBDIGIT-345 is accepted by the Principal.** The story ships as one routing capability; an empty table alone gives nothing. When it is accepted, run the normal migration and take a backup first.
3. **Rollback:** the migration's `down()` drops the table. It holds no data until organisations are founded (task 5).

**The G-4 production restrictions (Reference Geography) are unrelated to this table, and still apply.**

## Task 3: organisation database connections (2026-11-13)

**Nothing routes to an organisation until an administrator configures its cluster and its database login.** This is deliberate: fail closed.

| What | Where | Example |
|---|---|---|
| **Clusters** (host, port, SSL) | environment variable `ORGANISATION_DB_CLUSTERS` (JSON), read by `config/organisation_routing.php` | `ORGANISATION_DB_CLUSTERS='{"cluster-1":{"host":"db.internal","port":5432,"sslmode":"require"}}'` |
| **One login per organisation** | **real** environment variables (process or container secrets), named by the locator's reference `env:NAME` | reference `env:ORG_0B9E7A52_DB` → `ORG_0B9E7A52_DB_USERNAME`, `ORG_0B9E7A52_DB_PASSWORD` |

**Rules:**
1. **Use a separate PostgreSQL role per organisation,** with rights on that organisation's database only. A wrong locator then fails instead of reading another organisation.
2. **Put logins in real environment variables or the secret store, not only in `.env`.** With `php artisan config:cache`, values that exist only in `.env` are invisible to the application, and the organisation would be refused.
3. **After changing `ORGANISATION_DB_CLUSTERS`, re-run `php artisan config:cache`** (it's read through configuration).
4. **Never point two organisations' locators at one database.** The registry refuses it (unique index), and the roles above make it fail as well.
5. **Nothing to do in production before PBDIGIT-345 is accepted.** No organisation is in the registry yet (founding is task 5).

## Task 4 (2026-11-14)

**No administrator action.** The organisation migration set (`config/organisation_routing.php` → `migration_paths`) is run only by provisioning (task 5, not built yet) and by tests. **Do not run it by hand** against any production database.

## Task 5a (2026-11-14)

**A new central migration:** `database/migrations/2026_11_14_310000_add_founding_application_to_platform_served_organisations.php` (founding evidence, registrar and initial contacts, all required). **Not for production before the migration-approval control.** If it stops because entries already exist, do not fill the columns by hand: report the entries.

## Task 5b (2026-11-14)

- **Organisation migration set:** a new **organisation** migration, `app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_14_300200_create_ledger_clock_on_organisation_identity.php` (a trigger). It reaches organisation databases only through provisioning, never `php artisan migrate`.
- **Command `platform:prepare-organisation-database {organisation}`:** the dedicated provisioning process, started by founding step 3.
  - **Do not run it by hand, and never from a web request.**
  - It needs, in the real process environment: `ORGANISATION_DB_CLUSTERS`, and for each cluster's login reference `env:NAME` the variables `NAME_USERNAME` and `NAME_PASSWORD`.
  - It writes nothing to the registry.
- **If founding step 3 reports "bound to another organisation":** the locator points at a database that already belongs to another organisation. Do not change `organisation_identity` (it is immutable). Correct the locator decision instead.

## Task 5c (2026-11-14)

- **Organisation migration set:** a new **organisation** migration, `app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_14_300300_create_ledger_readiness_function.php` (a read-only function). It reaches organisation databases only through provisioning.
- **No production founding yet.** Founding has no entry point until task 6 (HTTP E-1). Do not call `FoundOrganisation` from tinker or scripts in production.
- **If step 5 is refused with "missing: …":**
  - the named facts are read from the organisation's own database;
  - "ledger schema" usually means the organisation set was extended after step 3: repeat step 3 first (only while the organisation is still provisioning);
  - "a platform contact with an active account": one of the founding application's contacts must activate their account. Contacts are never edited by hand.

## Task 6 (2026-11-14)

- **No migration and no new environment variable.** One new route, `POST /platform/organisations/select`, loaded by `PlatformServiceProvider`.
- **Route cache:** after deploying, rebuild it (`php artisan route:cache`) or clear it (`php artisan route:clear`). A stale cache hides new routes.
  - **On the development machine, `bootstrap/cache/routes-v7.php` dates from 19 October 2026 and is stale.** It still names `SocialController`, which no route file uses any more, and `php artisan route:list` fails on it.
  - Clearing it is the developer's call (`php artisan route:clear`). The isolated test harness ignores it.
- **Update 2026-11-26 (PBDIGIT-349 I-4, D-365; development and test only):** Platform now asks Identity's real bindings (`IdentityBindingsAdapter`). An account that redeemed its organisation's claim code can enter that registry organisation; everyone else is still refused.
  - **No administrator action:** no migration, no setting. **Production is not authorised** (D-244 (4); D-327 C-1 … C-3; PI-17b open).
  - **Where the Identity tables are missing**, selecting a registry organisation now answers **503** (`BindingsUnavailable`) instead of 403. Both refuse entry (review OBS-4, accepted by D-365).
  - Never "fix" a refusal by pointing the check at the legacy user-organisation tables (D-160).
  - *History:* before I-4, no registry organisation was reachable over HTTP (`NoIdentityBindingsYet` refused everyone).

## Task 7: the organisation queue (2026-11-14)

**Development and test only for now.** No production organisation exists, and the production migration-approval control is still required.

1. **Central migration** `database/migrations/2026_11_14_320000_create_organisation_jobs_table.php` (table `organisation_jobs`). `failed_jobs` already exists.
2. **`config/queue.php` has a new connection, `organisation`.** The default `QUEUE_CONNECTION` must stay `sync`: do not change it, or every legacy job would stop running inline.
3. **Optional environment variables:**
   - `ORGANISATION_QUEUE_DB_CONNECTION`: the central database connection name for `organisation_jobs`; empty means the default (central) connection;
   - `ORGANISATION_QUEUE_RETRY_AFTER`: seconds, default 90.
4. **A dedicated worker:** `php artisan queue:work organisation` under a process supervisor (e.g. one `systemd` service or `supervisor` program). It needs **the same real environment as provisioning:** `ORGANISATION_DB_CLUSTERS` and each cluster's `<NAME>_USERNAME`/`<NAME>_PASSWORD`.
5. **After every deploy:** `php artisan queue:restart`. Workers keep old code in memory until they restart.
6. **Failures:** `php artisan queue:failed` lists them (connection `organisation`); `php artisan queue:retry <id>` re-runs one. **A retry resolves the organisation again**, so it stays refused while the organisation is not routable.

## Task 8: fan-out (2026-11-14)

**No migration and no new environment variable.** One new command: `php artisan platform:fan-out <operation>`.

- **No operation is configured yet** (`organisation_routing.fan_out` is empty), so nothing is scheduled. Each periodic operation arrives with its owning context's slice, together with its line in `routes/console.php`:

  ```php
  Schedule::command('platform:fan-out <operation>')->…->withoutOverlapping();
  ```

  `withoutOverlapping` keeps one run of an operation at a time. A second run would dispatch again: the jobs are idempotent, but a duplicate is still avoidable work.
- **The scheduler needs `php artisan schedule:run` every minute** (cron or `schedule:work`), as usual. **The jobs need the `organisation` worker** from task 7.
- **Exit code 1 means an operation was unknown or refused, or a dispatch failed.** Organisations that aren't operational are listed as skipped; that is normal and exits 0.

## Task 9a (2026-11-14)

**A new ORGANISATION migration:** `database/migrations/organisation/2026_11_14_300400_create_outbox_events.php`. It reaches organisation databases only through provisioning (founding step 3). The central database is not changed.

## Task 9b: the per-organisation relay (2026-11-14)

**No new migration in 9b (9a added the organisation outbox) and no new environment variable.**

1. **Schedule the relay** when registry organisations exist, in `routes/console.php`:

   ```php
   Schedule::command('platform:fan-out outbox.relay')->everyMinute()->withoutOverlapping();
   ```

   - It is not scheduled yet: no registry organisation exists, and the central tables must be migrated first.
   - It needs the `organisation` queue worker (task 7) and `schedule:run`.
2. **Keep `outbox:process` scheduled as it is:** it is the **central** relay for central events.
3. **Dead-lettered organisation events stay in that organisation's `outbox_events` with `status = 'failed'`.**
   - An ISO-9 mismatch is logged at **critical** as `outbox.iso9.organisation_mismatch`: alert on it, because it means a row of another organisation was found in this database.
   - Do not re-drive such a row; investigate it.

## Task 11: the operator channel (2026-11-15)

**Development and test only for now.**

1. **Central migration** `database/migrations/2026_11_15_330000_create_platform_technical_operations.php` (the record of every operator-channel operation). Not for production before the migration-approval control.
2. **Repairing a failed organisation migration:**

   ```
   php artisan platform:operate <organisation-id> migration-repair --operator="ops:<your name>"
   ```

   - Run it **on the application server**, with the same environment as provisioning (`ORGANISATION_DB_CLUSTERS`, cluster logins). It starts the dedicated provisioning process itself.
   - **Outcomes:** `succeeded`; `failed: repair-failed`; `failed: readiness-not-restored`; `refused: …`. Each one is in `platform_technical_operations`, and succeeded and failed repairs are also reported in the organisation's own outbox.
   - **It never changes an organisation's status and never reads business content.** If the readiness is not restored, investigate; do not edit the registry by hand.
3. **There is no command to read an organisation's business data.** Requests for it are refused (`case-grant-required`): content access is not offered in release 1 (D-219 (3)).

## Task 12: outages, backups and restore (2026-11-15)

**Development and test only for now.** No production organisation exists yet; production backups also need the migration-approval control and an agreed backup schedule.

### Outages (T-11, T-18)
- **During an outage**, requests answer **503** and keep the person's selection, and organisation jobs are **released for a retry**. Nothing is served from another database.
- **Recovery needs no action in PublicDigit:** once PostgreSQL is reachable again, routing resumes on fresh connections.
- **Workers:** a long-running `queue:work` survives an outage. Make sure organisation jobs keep `$tries` > 1, so an outage does not fail them.
- **Do not** mark anything operational or edit the registry by hand after an outage.

### The PostgreSQL client tools must match the server's major version
- **`pg_dump` and `pg_restore` must be the same major version as the cluster** (15 here). A newer `pg_dump` writes settings an older server rejects; this was seen in testing as `unrecognized configuration parameter "transaction_timeout"`.
- If the application server's tools differ, run them through the cluster's own (for example in its container), and set:

  ```
  ORGANISATION_RESTORE_DRILL_TOOL_PREFIX=podman,exec,-i,-e,PGPASSWORD,<container>
  ORGANISATION_RESTORE_DRILL_TOOL_HOST=127.0.0.1
  ORGANISATION_RESTORE_DRILL_TOOL_PORT=5432
  ```

- `ORGANISATION_RESTORE_DRILL_DIR` (default `storage/app/restore-drill`) must exist and hold one full organisation backup. The drill deletes its file afterwards.

**⚠ Do not run `restore-drill` or the in-place recovery on production data before PBDIGIT-351** (task 13 D-166 review). Their temporary copies are unencrypted and are not expired if the process is killed, and the in-place restore is manual. M-6 requires encrypted, expiring copies and automated restores.

### The restore drill (proves a backup restores; changes nothing)
```
php artisan platform:operate <organisation-id> restore-drill --operator="ops:<your name>"
```
- **What it does:**
  1. backs the organisation's database up;
  2. restores it into a temporary `scratch_restore_<random>` database, which **no registry entry points to, so it is never routable**;
  3. checks the identity row and the readiness facts on that copy;
  4. drops the copy and deletes the backup.
- **Outcomes:** `succeeded`; `failed: restore-not-verified` (the restored copy is not a complete database of this organisation); `failed: restore-failed` (the dump or restore itself failed); `refused: …`. Each is recorded in `platform_technical_operations` and reported to the organisation.
- **Suggestion:** run it regularly for every organisation, but **no schedule is set**. The schedule is an operational decision for the Principal.
- **Leftovers:** if a `scratch_restore_*` database ever remains (for example, the process was killed), drop it. It is never routable, but it holds a copy of the organisation's data.

### Recovering an organisation from a backup, in place (D-234)
The organisation's database name (its locator) **never changes**: restore **into the same database**.

1. **Keep a copy of the damaged database first**, if it must be investigated: an in-place restore overwrites it.
2. **Take the organisation out of routing:**

   ```
   php artisan platform:operate <organisation-id> take-out-for-restore --operator="ops:<your name>"
   ```

   Requests and jobs for it are now refused. Its status does not change.
3. **Restore the backup into its own database**, with the server-version tools:

   ```
   pg_restore --clean --if-exists --no-owner --exit-on-error -h <host> -p <port> -U <login> -d <the organisation's database> <backup.dump>
   ```

4. **Return it to routing only through repair:**

   ```
   php artisan platform:operate <organisation-id> migration-repair --operator="ops:<your name>"
   ```

   - This re-applies any missing migrations, then checks that the database is bound to **this** organisation and that the readiness facts hold.
   - **`failed: repair-failed`** after a restore usually means **the wrong backup**: a database bound to another organisation is refused. The organisation stays out of routing. Restore the right backup and repeat step 4.

Never mark an organisation operational or change `schema_state` by hand.

## Membership lifecycle S2-1: the `renew` fact kind (2026-11-15, PBDIGIT-354)

**Development and test only. Do not run these on a persistent or production database:** no operational organisation exists, and production migrations wait for the migration-approval control.

1. **Two migrations, always together (parity rule):**
   - central: `database/migrations/2026_11_15_340000_add_renew_to_org_membership_facts.php` (taken by `php artisan migrate`);
   - organisation set: `app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_15_300500_add_renew_to_org_membership_facts.php` (**never** taken by `php artisan migrate`).
2. **A new organisation database** gets the organisation migration when it is provisioned. Nothing to do.
3. **An existing test organisation database** now lacks one migration, so its readiness check reports the schema as not current. Bring it up to date through the operator channel:

   ```
   php artisan platform:operate <organisation-id> migration-repair --operator="ops:<your name>"
   ```

   - This works only when the organisation's schema state is `migration-failed`.
   - **There is no command yet that migrates an organisation that is in service** (PBDIGIT-352). For a test organisation, re-provision it or use a fresh database.
4. **Code and migration go together:** the code that records a renewal needs the new columns.
5. **Rolling back** (`down()`) is refused while any renewal row exists, so no history is destroyed.
6. **Renewals cannot be recorded in production yet, by design:** no authority check is wired until Governance (S3).

## Membership lifecycle S2-2: the `suspend` and `restore` fact kinds (2026-11-15, PBDIGIT-354)

**Development and test only**, exactly as for S2-1 (the section above).
1. **Two migrations, always together (parity rule):**
   - central: `database/migrations/2026_11_15_350000_add_suspend_restore_to_org_membership_facts.php`;
   - organisation set: `app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_15_300600_add_suspend_restore_to_org_membership_facts.php`.
2. **Order:** after the S2-1 migrations (`340000` central, `300500` organisation). The migrator orders them by name.
3. **Existing test organisation databases** need them too: re-provision, or use `platform:operate <organisation> migration-repair` while their schema state is `migration-failed` (S2-1 notes).
4. **Rolling back** is refused while any suspend or restore row exists.
5. **Suspensions cannot be recorded in production yet, by design:** no authority check is wired until Governance (S3).

## Membership lifecycle S2-4b: scheduled resignation declarations (2026-11-15, PBDIGIT-354)

**Development and test only**, exactly as for S2-1. No persistent or production database.
1. **Two migrations, always together (parity rule):**
   - central: `database/migrations/2026_11_15_360000_create_org_membership_scheduled_resignations.php`;
   - organisation set: `app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_15_300700_create_org_membership_scheduled_resignations.php`.
2. **What they add:** two new tables, `org_membership_scheduled_resignations` (the declarations) and `org_membership_declaration_commands` (their idempotency keys), plus one trigger function, `org_membership_scheduled_resignation_guard()`. **No existing table changes.**
3. **Order:** after the S2-2 migrations (`350000` central, `300600` organisation).
4. **Existing test organisation databases** need them too: re-provision, or use `platform:operate <organisation> migration-repair` while their schema state is `migration-failed` (S2-1 notes).
5. **The database refuses deleting or rewriting a declaration, by design.** It keeps the history of declarations, withdrawals and executions. Do not try to "clean up" a declaration by hand. A mistaken record is corrected by a recorded act, never by deleting rows.
6. **Rolling back** (`down()`) is refused while any declaration exists.
7. **`migrate:fresh` on a test database is safe:** the trigger function is `CREATE OR REPLACE`. (It wasn't in the first draft, and the legacy suite caught the collision.) Never run `migrate:fresh` on the development database.
8. **Nobody can schedule a resignation in production yet, by design:** no authority check is wired until Governance (S3). **Scheduled resignations are not executed anywhere yet:** execution comes in S2-4c and needs the organisation calendar from Organisation (S4, D-239).

## Membership lifecycle S2-4c: executing scheduled resignations (2026-11-15, PBDIGIT-354)

**Nothing to do: no migration, no configuration.**
- **In production, the confirming step still executes nothing** (`NoDueScheduledResignations`). That's intended (D-239): the organisation's calendar comes from Organisation (S4), and no scheduled resignation can be recorded before Governance (S3).
- **Do not set or invent a time zone for this** (no config value, no UTC default, not the legacy `organisations.timezone` column). D-239 forbids it.
- **When it is switched on later**, a failed execution holds the organisation's membership answers ("boundary not closed") until it is fixed. Watch for the log entry `membership.ledger_clock.scheduled_execution_failed`.

## Membership lifecycle S2-4d: routing of scheduled resignations (2026-11-15, PBDIGIT-354)

**Nothing to do: no migration, no configuration.**
- `ScheduledResignationStorePort` is now bound to the routed store, **but production cannot build it**: it needs the organisation calendar, which nothing provides until Organisation (S4). That's intended (D-239).
- **When S4 delivers the calendar, three things change together, in one authorised release** (guide 32):
  - the calendar binding;
  - the confirming step's executor;
  - the wiring guard.

  Never bind the calendar alone.

## Membership lifecycle S2-4d-Q5: a pending scheduled resignation takes effect first (2026-11-16, PBDIGIT-354, D-240)

**Nothing to run: no migration, no configuration.** What operators and support staff will see:
- **The refusal.** While a member's scheduled resignation is pending, any other ending of that membership effective on or after its date is refused with `scheduled_resignation_takes_effect_first`: resign now, an ending because of death, or an exclusion.
  - The resignation is then recorded on the member's own date by the confirming step.
  - **Do not try to work around it** (for example by withdrawing the declaration on the member's behalf, or by entering an earlier date). Withdrawal is the member's act, under authority.
- **A person's death is a different record from a membership ending.** The refusal is about the membership ending only. Recording the death as a fact about the person is a separate matter: no such operation exists yet (PBDIGIT-356).
- In production none of this is active yet (no calendar until Organisation S4, no authority until Governance S3).

## Membership lifecycle S2-5: corrections (2026-11-16, PBDIGIT-354)

**Development and test only**, exactly as for S2-1. No persistent or production database.
1. **Two migrations, always together (parity rule):**
   - central: `database/migrations/2026_11_16_370000_add_correct_value_unlimited_to_org_membership_facts.php`;
   - organisation set: `app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_16_300800_add_correct_value_unlimited_to_org_membership_facts.php`.
2. **What they add:** one column, `org_membership_facts.correct_value_unlimited` (boolean, default false), and one CHECK. Existing rows get `false`, so no data changes.
3. **Order:** after the S2-4b migrations (`360000` central, `300700` organisation).
4. **Existing test organisation databases** need them too: re-provision, or use `platform:operate <organisation> migration-repair` while their schema state is `migration-failed` (S2-1 notes).
5. **Rolling back** is refused while any open-ended correction exists.
6. **How a wrong record is fixed** (for support staff), always by an officer with recording authority and evidence:
   - a wrong date on an admission, an ending, a renewal's end or a restore: **Correct** it;
   - a record that never happened, a renewal with a wrong start, or a wrong suspension: **Void** it and record it again.
   - **Never edit or delete rows by hand.** The ledger is append-only by design.
   - **If a correction is refused with `superseded_scheduled_resignation_takes_effect_first` (D-245):** the member had declared a resignation date, and the wrong ending is being moved onto or past it. **Void the wrong ending, then record the resignation effective on the declared date**, citing the member's declaration as evidence (guide 36).
7. **Not usable in production yet, by design:** no authority check is wired until Governance (S3).

## PBDIGIT-359: the migration-approval control (2026-11-16; D-251 … D-256)

**Status:** implemented, **not yet accepted by the Principal.** Until it is accepted, **do not run `migrate` against any production database.** Nothing below has been done on any server; these are the steps for when the Principal authorises them.

### 1. The key pair (the Human Arb Chief only, once)

- **Make the pair**, on the Human Arb Chief's own machine:

  ```bash
  php artisan platform:migrations:keygen --out=/absolute/path/outside/the/repository/migration-approval.key
  ```

- **Where the secret key lives:** the file is written mode 0600, never inside the repository, never over an existing file. **Keep it offline; never put it on a server, in Git, in a log, in a ticket or in a chat.**
- **Deploy the public key:** the command prints `MIGRATION_APPROVAL_PUBLIC_KEY=…`. Set it in each server's environment, outside the repository.
- **Without it,** every migration on a protected database is refused (`MA-SIGNATURE`).

### 2. The baseline (D-254, the Human Arb Chief's approval act, once)

1. **Draft the manifest:**

   ```bash
   php artisan platform:migrations:manifest --ref="D-254 baseline" --by="Human Arb Chief" --at=<YYYY-MM-DD>
   ```

   This writes `database/migration-approvals/manifest.json`, **unsigned**, covering every migration file of both sets (about 260).
2. **Review it.** Signing approves every entry.
3. **Sign it:**

   ```bash
   php artisan platform:migrations:sign --key=<secret key file>
   ```

   This writes `manifest.json.sig`.
4. **Commit both files.**
5. **Check before deploying:** `php artisan platform:migrations:check` verifies the signature with the deployed public key and that every migration file is covered. It touches no database.

### 3. Mark the protected databases (D-253)

- **Which:** each production database, the central one and each organisation's own.
- **How:** run as the database owner (a superuser is not needed):

  ```sql
  ALTER DATABASE <name> SET publicdigit.migration_approval = 'required';
  ```

- **When it takes effect:** for new connections.
- **Production already counts as protected** when `APP_ENV` is anything but `local` or `testing`. The marker is a second, independent signal, for a server mistakenly set to `local`.
- **Removing a marker** is the same kind of act as an unapproved migration. Don't do it without the Principal's decision.

### 4. Each later migration

The developer adds the migration and a draft entry (`platform:migrations:manifest --ref=<story> --by="Human Arb Chief" --at=<date>`). The Human Arb Chief reviews and signs. Deploy, then run `platform:migrations:check`, then `migrate`.

### 5. What a refusal looks like, and what to do

`Migration approval refused on connection '<name>' (database '<db>'). Nothing was run.` is followed by one line per problem:

| Code | Meaning | Action |
|---|---|---|
| `MA-UNLISTED` | the file is not in the manifest | draft the entry; the Principal reviews and signs |
| `MA-CHANGED` | the file differs from the approved bytes | find out why; re-approve or restore the approved file |
| `MA-SCOPE` | approved for the other kind of database | the entry's scope is wrong: re-draft |
| `MA-SIGNATURE` | missing or wrong signature, or no public key deployed | deploy the key; re-sign if the manifest was edited |
| `MA-MANIFEST` | the manifest is invalid | regenerate the draft |
| `MA-EVIDENCE` | the database lacks `platform_migration_executions` | include its migration in the run |
| `MA-DESTRUCTIVE` | rollback / reset / refresh / fresh / wipe on a protected database | not allowed: correct forward with a new approved migration |
| `MA-SCHEMA-DUMP` | a schema dump would be loaded | not allowed on protected databases |
| `MA-PRETEND` | `--pretend` would create the history table | run on a database with its history, or drop `--pretend` |
| `MA-CONNECTION` | not PostgreSQL | protected databases are PostgreSQL only |
| `MA-GUARD` | the check itself failed | investigate; nothing was run |

**After a refusal there is nothing to recover:** nothing changed. A provisioning refusal leaves the organisation unroutable; provision again after approval.

### 6. Execution evidence (D-255)

**What is recorded:** every migration run on a protected database leaves a row in `platform_migration_executions` in **that** database:
- the migration;
- the hash of the file that ran;
- the manifest digest;
- the approval reference;
- the OS user;
- the time.

The table is append-only. Read it with `SELECT * FROM platform_migration_executions ORDER BY id;`.

### 7. Key rotation and loss

**New pair:** the Principal makes a new pair, re-signs the current manifest, and the administrator replaces `MIGRATION_APPROVAL_PUBLIC_KEY`.

**If the secret key may be compromised,** in addition:
- do the same immediately;
- review the Git history of `database/migration-approvals/`;
- check each database's execution records.

### 8. What the application cannot enforce: set this up separately

- **Database roles:**
  - the application's runtime role has **no** DDL rights (not the schema owner, no `CREATE`);
  - migrations run with a separate role, used only by the migrate process;
  - no superuser for the application.
- **Deployment:** from CI-built artefacts only; no code edited on servers.
- **The public key** is set by the administrator. Changing it is a recorded operational act.

## Membership S2-6a: push receipts (2026-11-16, PBDIGIT-354)

**Development and test only.** The migrations are under the migration-approval control (PBDIGIT-359).
1. **Two migrations, always together (parity rule):**
   - central: `database/migrations/2026_11_16_390000_create_org_membership_push_receipts.php`;
   - organisation set: `app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_16_300900_create_org_membership_push_receipts.php`.
2. **What they add:** `org_membership_push_receipts`, append-only (triggers), one final outcome per pushed part.
3. **Existing test organisation databases:** re-provision, or `platform:operate <organisation> migration-repair`.
4. **Operations:**
   - `membership.push.outcome` log lines record each part's outcome;
   - a pushed-part outbox row in `failed` was unidentifiable, or deferred (future parts and renewals until S2-6b / c). Investigate it; never edit receipts.
5. **No producer exists before Governance S3:** in production nothing arrives.

## Founding step 6, the founding records (2026-11-27, PBDIGIT-419 S-6c-1; development and test only)
**Full instructions:** `16_founding_step_6_founding_records.md` § "Administrator instructions".

- **Settings:**
  - `PLATFORM_SYNTHETIC_PILOTS` (allow-list, empty by default);
  - `IDENTITY_BOOTSTRAP_CLAIMS_ENABLED`;
  - `PLATFORM_DEV_REGISTRAR_CODE_DELIVERY`;
  - `PLATFORM_DEV_REGISTRAR_CODE_DIRECTORY` (default `storage/app/private/dev-registrar-codes`, git-ignored).
- **Central migration:** `2026_11_27_650000_create_platform_founding_step_log` (forward-only; production locked, D-288).
- **Refused in production by four independent locks.** Never configure them there.
- **The registrar's code** is written owner-only to `<directory>/<organisation uuid>.txt` (organisation and code only, no address). Never commit or share it. The directory must belong to the user running the process.
- **One run per organisation at a time:** a second run is refused with "Another founding run for this organisation is in progress"; wait, then repeat.
- **Without the delivery switched on,** step 6 stops before any code is requested; switch it on and repeat.
