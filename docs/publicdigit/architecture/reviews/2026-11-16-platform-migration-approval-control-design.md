# Platform: the enforced migration-approval control (PBDIGIT-359, P-2) — design for approval (2026-11-16)

| | |
|---|---|
| **Status** | **PROPOSED, for the Principal's approval.** Design only. No code, no migration, no configuration change. |
| **Author** | Claude (Session A). Not an independent review. |
| **Code state** | `election-flow-updated` at `9ffc6a21d` (verified 2026-11-16; includes Session B's PBDIGIT-355 commits, not touched) |
| **Framework inspected** | Laravel **12.72.0** (`vendor/laravel/framework/src/Illuminate/Database/Migrations/Migrator.php`, `Console/Migrations/MigrateCommand.php`, `MigrationServiceProvider.php`, `Support/Facades/DB.php`) |
| **Option** | **A: an approval manifest plus a fail-closed guard** (working recommendation accepted by the Principal for design; the design itself still needs approval) |

## 1. Executive summary

- **Production may run a migration only if:**
  - the exact file is in a **signed approval manifest**;
  - its bytes match the approved **SHA-256**;
  - the approval reference is present.
- **One guard covers every route.** It sits **in Laravel's migrator itself**, the single object every migrate route uses (central `migrate`, `--path`, `--database`, the legacy module installer's `Artisan::call('migrate')`, and organisation provisioning).
- **The whole pending set is checked before the first migration runs.** One unapproved file refuses all of them, so nothing runs half-way.
- **Rollback, reset, refresh, fresh and wipe are prohibited in production,** using Laravel's own `DB::prohibitDestructiveCommands()`.
- **Loading a schema dump is refused in production,** because it would create tables without any migration file.
- **The manifest is signed with the Principal's key** (Ed25519, PHP's built-in sodium).
  - **Why:** in this repository, AI sessions commit too. A manifest that anyone with write access could edit would not prove the Principal's approval, and the directive says a Git commit alone is not proof.
- **Out of the guard's reach** (stated, not claimed):
  - SQL typed by a database superuser;
  - a modified copy of the application code on the server.

  These need the infrastructure measures in §19.

## 2. Business problem

PublicDigit holds election, membership and geography records. A schema change applied without approval can lose or reshape those records, and for a party that can mean a disputed register or a disputed vote.

Today the only protection is comments in migration files ("not in production before the migration-approval control"). **Nothing stops `php artisan migrate --force` on a production server.**

## 3. Accepted requirements

| Source | Requirement |
|---|---|
| G-4 acceptance condition (2026-11-13) | "No production database migration until an explicit, technically enforced migration-approval control is established." |
| PBDIGIT-359 | Option A; covers central and organisation provisioning; refusal leaves the schema unchanged |
| Directive 2026-11-16 §3 | the five-point business rule; fail closed; development and test workflows unchanged |
| PBDIGIT-345 / tactical design §3.5 | organisation migrations run only on the organisation's own connection (`OrganisationMigrations::guard`), never central |
| ISO-9 / D-233 | no cross-organisation access; organisation data stays in organisation databases |

## 4. Scope and exclusions

- **In scope:** every migration executed **through the application** against a database classified as protected (§13):
  - forward (`up`), backward (`down`) and schema-dump loading;
  - all **11 registered migration paths**, about **258 files** on 2026-11-16:
    - `database/migrations` (222), `…/landlord` (2), `…/organisation` (2);
    - Membership `OrganisationMigrations` (7) and `Migrations/Tenant` (13);
    - Geography `Landlord` (4);
    - Adjudication (4), Contestation (1), Governance (2) and Election (1) `Tenant` / `Landlord`;
  - **any path given with `--path` / `--realpath`.**

  The guard checks **the files the migrator is about to run, wherever they come from**, so a hand-kept list of "restricted" files is not needed and cannot drift.
- **Out of scope:**
  - SQL outside the migrator: application code, `psql`;
  - `PgDumpRestoreDrill` (restores into a scratch database that is never routed);
  - CI test databases;
  - the content review of a migration (that is the approval act itself);
  - P-1 (the Platform Owner; PBDIGIT-360).

## 5. Threat model and bypass analysis

| # | Threat | Business impact | Protection | Proving test (§16) |
|---|---|---|---|---|
| T1 | manual `php artisan migrate --force` on production | unapproved schema change | `ApprovedMigrator::runPending` checks the set first | M-01, M-09 |
| T2 | `--path` / `--realpath` to an arbitrary file | as T1 | the check works on the resolved files, not on known paths | M-13 |
| T3 | `--database=<other connection>` | as T1, on another database | classification per **target connection** (§13) | M-11, M-16 |
| T4 | deploy automation runs migrate | as T1 | same migrator; the pipeline cannot pass without the manifest | M-14 |
| T5 | organisation provisioning, or a later rollout, migrates an organisation database | unapproved change in a member register | `OrganisationMigrations::apply` calls `$migrator->run` on the **same** guarded singleton | M-10, M-11 |
| T6 | a migration modified after approval | approved name, different effect | SHA-256 of the exact bytes | M-02 |
| T7 | a migration renamed after approval | approval carried to a new identity | identity = Laravel's migration name; a new name is unlisted | M-07 |
| T8 | the manifest edited without approval (by a person or an AI session) | self-approval | **detached Ed25519 signature**; the public key comes from deployment, **not the repository** | M-17 |
| T9 | rollback / reset / refresh / fresh / wipe | data destroyed | `DB::prohibitDestructiveCommands(true)` when protected; `ApprovedMigrator::rollback` / `reset` refuse when protected | M-18 |
| T10 | schema-dump load (`migrate` on an empty database with `database/schema/*` or `--schema-path`) | tables created without migration files | a `CommandStarting` listener refuses `migrate` with `--schema-path`, or when a dump exists for the target, on a protected database; plus an architecture test that no dump is committed | M-19 |
| T11 | a production environment misclassified as development (`APP_ENV=local` by mistake) | guard switched off | **two independent signals:** environment **or** a database-level marker (§13); either one protects | M-16 |
| T12 | a direct `new Migrator(...)`, or `app(Migrator::class)` (today **not aliased** to the `migrator` singleton, so it autowires an unguarded instance) | guard bypassed in code | alias `Migrator::class` → `migrator`; architecture test: no `new Migrator` outside the provider; the resolved instance is the guarded one | M-20 |
| T13 | the guard's provider is not loaded, or throws while building | fail-open | the production-wiring test asserts that the bound migrator is `ApprovedMigrator`; any exception while checking = refusal | M-12, M-20 |
| T14 | `--pretend` | none (no schema change) | allowed without approval (Q-M-6) | M-21 |
| T15 | a superuser runs SQL in `psql` | as T1 | **outside the application.** Infrastructure: a migration role separate from the runtime role, no superuser for the application (§19) | not provable in-app |
| T16 | someone edits the guard's code on the server | as T1 | **outside the application.** Deploy from signed builds only (§19) | not provable in-app |

## 6. Manifest design

**File:** `database/migration-approvals/manifest.json`, with its detached signature `manifest.json.sig` beside it. Both are owned by Platform and live in the repository. **One manifest covers all databases;** the `scope` field says where an entry may run.

```json
{
  "format": 1,
  "entries": [
    {
      "migration": "2026_11_15_340000_add_renew_to_org_membership_facts",
      "path": "database/migrations/2026_11_15_340000_add_renew_to_org_membership_facts.php",
      "scope": "central",
      "sha256": "<64 lowercase hex>",
      "approval": { "ref": "PBDIGIT-354 S2-2; D-236", "by": "Human Arb Chief", "at": "2026-12-01" }
    }
  ]
}
```

| Field | Mandatory | Why |
|---|---|---|
| `migration` | yes | Laravel's identity (the `migrations` table's `migration` column = file name without `.php`) |
| `sha256` | yes | binds the approval to exact content (T6) |
| `scope` | yes | `central` or `organisation`. An organisation-set file is refused on a central connection and vice versa, as an extra check beside `OrganisationMigrations::guard` |
| `approval.ref` | yes | the decision or story authorising it |
| `approval.by` | yes | the approving authority (Q-M-1; today only the Principal) |
| `approval.at` | yes | when |
| `path` | no (informational) | helps review; **not** used for matching, since Laravel identifies by name |
| execution constraints | **not in format 1** | none is required by an accepted text; adding one later is a format change |

**Manifest validation, before any check (any failure refuses everything):**
- valid JSON;
- `format` = 1;
- every mandatory field present;
- `sha256` is 64 lowercase hex characters;
- `scope` is a known value;
- **no duplicate `migration`;**
- **the signature verifies.**

**Entries whose file no longer exists:** reported as a warning in the output, not a refusal. They can't run, and an old approval of a deleted file is harmless. A **pending** migration with no entry is the refusal case.

## 7. Checksum rules

- **SHA-256 of the exact file bytes** (`hash_file('sha256', $realPath)`). **No normalisation:** no line-ending conversion, trimming or encoding change.
  - A CRLF checkout of an LF-approved file is **refused**. That is fail-closed and correct: different bytes are a different file.
  - Implementation adds `.gitattributes`: `*.php text eol=lf` for the migration paths, so checkouts are stable.
- **Rename:** a new name is a new identity, so it is unlisted and refused (T7).
- **Changed after approval:** a hash mismatch refuses. The same name never keeps an approval.
- **Missing file** (the migrator found a name but the file is unreadable): refuses.
- **Malformed checksum in the manifest:** the manifest is invalid, so everything is refused.

## 8. Approval authority and evidence

- **Authority:** the **Human Arb Chief** is the sole decision authority (all directives). **Who may approve a migration is a Principal decision (Q-M-1);** this design does not invent a second approver. When P-1 (PBDIGIT-360) is decided, the Platform Owner *may* be made an approver. That is a separate decision.
- **Evidence of approval** (Q-M-2, recommended B):
  - **A. Repository only:** the manifest entry plus a commit. **Rejected as sole proof:** AI sessions commit to this repository; a commit proves a write, not the Principal's approval.
  - **B. Signed manifest (recommended):**
    - the Principal signs the manifest bytes with an **Ed25519 private key that only the Principal holds** (a small offline command, `php artisan platform:migrations:sign`, run on the Principal's machine, implemented later);
    - the guard verifies with the **public key from the deployment environment** (`MIGRATION_APPROVAL_PUBLIC_KEY`, or a file path outside the repository);
    - a missing key, a missing signature or a failed verification **refuses everything**.
  - **C. Signed Git commits or tags:** needs Git on the server and key-trust configuration; heavier for no gain over B.
- **Repository evidence vs runtime evidence:**
  - **Approval** = the manifest entry and signature.
  - **Execution** = §15.

## 9. Guard architecture (Hexagonal placement)

**Owner: Platform (operations).** No Geography or Membership code changes, and no business rule moves into them.

| Layer | Element | Responsibility |
|---|---|---|
| Application (pure PHP, no Laravel) | `MigrationApprovalPolicy::verdict(list<PendingMigration>, ApprovalManifest, Scope): Verdict` | the rule: every pending migration listed, hash equal, scope equal; returns **all** violations (not the first) |
| Application | value objects `PendingMigration(name, sha256)`, `ApprovalManifest` (validated entries), `Verdict(approved \| refused, list<Violation>)` | small, immutable; **no aggregate, no events** (nothing has a lifecycle) |
| Ports | `ApprovalManifestSource::load(): ApprovalManifest` (reads **and verifies the signature**); `ProtectedDatabaseClassifier::isProtected(Connection): bool` | test seams |
| Infrastructure | `SignedJsonManifestSource` (sodium `crypto_sign_verify_detached`); `EnvironmentAndMarkerClassifier` (§13); **`ApprovedMigrator extends Migrator`**; `MigrationApprovalServiceProvider` | the Laravel integration |

**Why a migrator subclass, not an event listener:**
- `MigrationsStarted` carries only the direction and options, **not the file list** (`Migrator.php:203`);
- it is dispatched through `$this->events?->dispatch()` (`:832`): **no dispatcher, no listener, no guard (fail-open).**

The subclass checks the actual `$migrations` array **before** `parent::runPending`.

## 10. Laravel integration points

1. **`ApprovedMigrator::runPending(array $migrations, array $options)`** (`up`):
   - if the target is protected and not `pretend`: hash every file, verify the whole set, and **refuse before `parent::runPending`**;
   - if allowed, call the parent; afterwards write the execution evidence (§15).
2. **`rollback()` / `reset()`:** refuse when the target is protected (the second layer behind the command prohibition).
3. **Provider:**
   - `extend('migrator', …)` returns an `ApprovedMigrator` with the same repository, resolver, filesystem and events;
   - `alias('migrator', Migrator::class)` (T12);
   - `DB::prohibitDestructiveCommands($protectedEnvironment)`;
   - a `CommandStarting` listener for the schema-dump route (T10).
4. **The target connection** is the migrator's current connection: `--database`, `usingConnection()` in `OrganisationMigrations`, or the default. It is resolved via `resolveConnection($this->connection)` at check time.

## 11. Central database

`php artisan migrate --force` → `MigrateCommand` → the `migrator` singleton (`ApprovedMigrator`) → `runPending(all pending files across the 11 paths)`.
- **Protected:** every one must be in the manifest with scope `central`.
- **One violation:** nothing runs, and the output lists every violation.

## 12. Organisation provisioning

- **When:** in `DedicatedProvisioningProcess` → `OrganisationMigrations::apply($context)` → `migrator->usingConnection(<organisation connection>, run(paths))` → `ApprovedMigrator::runPending`. The guard runs **inside** the existing `OrganisationMigrations::guard` (which already refuses the central connection). Order: organisation guard, then approval guard, then run.
- **Target identification:** the connection is the organisation's own derived connection; the classifier asks **that** database for its marker (§13).
- **Manifest entries:** the same manifest; entries with scope `organisation`.
- **A new database:** it has no `migrations` table yet, so every organisation-set file is pending. All must be approved, or **provisioning fails before the first migration**, and the organisation stays **unroutable** (`provisioning` / the existing `ProvisioningFailed` path; no new state).
- **A batch of organisations** (later rollouts; `platform:fan-out`): each organisation's run is checked separately against its own pending set and its own marker. **Approval is per migration content, not per organisation,** so it cannot be "confused" between organisations. No organisation's state is read from another organisation's database.
- **No central business data:** the guard reads the manifest (central code) and the target database's marker and `migrations` table only.

## 13. Environment classification

**A target database is protected if either signal says so:**
1. **the environment:** `app()->environment()` is **not** `local` or `testing` (production, staging and anything else are protected). `config/app.php` defaults `env` to `production` when `APP_ENV` is unset, so **unset means protected**;
2. **the database marker:** PostgreSQL per-database setting `publicdigit.migration_approval = 'required'`, read on the **target** connection with `SELECT current_setting('publicdigit.migration_approval', true)`.
   - **Set once by the administrator:** `ALTER DATABASE <name> SET publicdigit.migration_approval = 'required'`.
   - **For organisation databases, set by provisioning when the platform runs protected** (Q-M-3).
   - It needs no table and no migration.

**Why two signals:**
- a production database reached from a host misconfigured as `local` stays protected (T11);
- a developer's local database is unaffected.

**Development and tests:**
- unchanged: `local` / `testing` with no marker means not protected;
- PHPUnit (`APP_ENV=testing`), the isolated harnesses and CI keep `migrate:fresh` on their own test databases.

**A classifier error** (e.g. the marker query fails) counts as **protected** (fail closed).

## 14. Failure behaviour

**Every refusal happens before `parent::runPending` / `rollback`, so the schema is untouched.** The command exits non-zero. The output names the database (connection name and database name, **never credentials**) and lists every violation.

| Case | Refusal code | Operator message (example) |
|---|---|---|
| not in the manifest | `MA-UNLISTED` | `Refused: 2026_12_01_000000_x is not in the approval manifest. Ask the Principal to approve it (PBDIGIT-359 guide).` |
| hash differs | `MA-CHANGED` | `Refused: …_x changed after approval (expected 3f2a…, found 9c41…).` |
| approval field missing | `MA-NO-APPROVAL` | `Refused: manifest entry …_x has no approval.ref.` |
| manifest invalid / unreadable / duplicate | `MA-MANIFEST` | `Refused: the approval manifest is invalid (line 12: duplicate …_x). Nothing was run.` |
| signature or key missing / wrong | `MA-SIGNATURE` | `Refused: the approval manifest's signature does not verify against the deployed public key.` |
| file unreadable | `MA-FILE` | `Refused: cannot read …_x.php.` |
| wrong scope | `MA-SCOPE` | `Refused: …_x is approved for organisation databases, not central.` |
| unsupported connection (not pgsql) on a protected target | `MA-CONNECTION` | `Refused: migrations on protected databases run on PostgreSQL connections only.` |
| destructive command | Laravel's own prohibition | `This command is prohibited from running in this environment.` |
| schema-dump load | `MA-SCHEMA-DUMP` | `Refused: loading a schema dump is not allowed on a protected database.` |
| guard exception | `MA-GUARD` | `Refused: the approval check failed (<class>). Nothing was run.` |

**Provisioning:** a refusal is a `ProvisioningFailed` with the code. The organisation stays unroutable; a repeat is idempotent.

**Bypass attempts:** every route goes through the same singleton or the same command prohibition (§5). Routes outside the application are named in §19.

## 15. Auditability

| Question | Answered by |
|---|---|
| which migration was approved, which content, by whom, when, under what authority | the manifest entry (`migration`, `sha256`, `approval.*`) and its signature, in Git history |
| was the executed migration still the approved content | **execution record**: written after each migration on a protected database |

**Execution record (Q-M-5, recommended A):**
- **A:** a table `platform_migration_executions` **in each target database**: migration name, sha256 at run, manifest digest, approval ref, executed_at, the process's OS user. Organisation records stay in the organisation's database; nothing is centralised.
  - Its own migration must be approved (bootstrapping: it is the first entry of the baseline).
  - **Honest limit:** Laravel logs the `migrations` row after the migration's transaction commits (`runUp`). The execution record is written at the same point, not atomically with the DDL. A crash in between leaves an applied migration without its record; the `migrations` table and the hash check on the next run show this.
- **B:** a structured log line only. Simpler, but not queryable per database and lost with log rotation.

## 16. Testing strategy (implementation is test-first; design only here)

**Layers:**
- **Unit:** pure policy and value objects; no Laravel.
- **Feature:** the Laravel container and commands with fakes for the classifier and key.
- **PostgreSQL:** the isolated harness `scripts/testing/membership-pg.sh` pattern: a real database, the real marker and a real organisation connection.

| # | Given | When | Then | Database afterwards | Layer |
|---|---|---|---|---|---|
| M-01 | protected central database; one pending migration not in the manifest | `migrate --force` | exit ≠ 0, `MA-UNLISTED` | **no new table; `migrations` unchanged** | PostgreSQL |
| M-02 | protected; pending file listed, one byte changed | migrate | `MA-CHANGED` | unchanged | Unit (policy) + PostgreSQL |
| M-03 | protected; listed, hash equal, signature valid | migrate | runs; execution record written | table exists; `migrations` + execution row | PostgreSQL |
| M-04 | entry without `approval.ref` | migrate | `MA-NO-APPROVAL` (manifest invalid) | unchanged | Unit + Feature |
| M-05 | manifest malformed / duplicate / bad hex | migrate | `MA-MANIFEST` | unchanged | Unit |
| M-06 | listed migration whose file is unreadable | migrate | `MA-FILE` | unchanged | Feature |
| M-07 | an approved file renamed (new timestamp) | migrate | `MA-UNLISTED` | unchanged | Unit + PostgreSQL |
| M-08 | `APP_ENV=testing`, no marker | migrate / `migrate:fresh` | runs as today | as today | Feature (existing suites stay green) |
| M-09 | protected; **three** pending, the **third** unlisted | migrate | refused | **the first two NOT applied** | PostgreSQL |
| M-10 | protected provisioning; an organisation-set file unlisted | provision | `ProvisioningFailed(MA-UNLISTED)` | the organisation database has no tables from the set; registry state unroutable | PostgreSQL (Platform harness) |
| M-11 | two organisations; one marked, one not; organisation-scope entry | apply to each | the marked one is checked against **its** pending set; the scope must be `organisation`; a central-scope entry is refused there | each database as expected; no cross-read | PostgreSQL |
| M-12 | the classifier throws | migrate | `MA-GUARD` | unchanged | Feature |
| M-13 | protected; `--path=/tmp/x` / `--realpath` to an unlisted file | migrate | `MA-UNLISTED` | unchanged | Feature + PostgreSQL |
| M-14 | `Artisan::call('migrate', ['--force' => true])` (the route deploy and the legacy installer use) | call | refused like M-01 | unchanged | Feature |
| M-15 | a test migration recording that its `up()` ran | refused run | `up()` **never called** (the guard is before, not during) | marker table absent | Feature |
| M-16 | `APP_ENV=local` **but** the target carries the marker | migrate | refused (T11) | unchanged | PostgreSQL |
| M-17 | manifest edited after signing / no signature / wrong key | migrate | `MA-SIGNATURE` | unchanged | Unit (sodium) |
| M-18 | protected; `migrate:rollback`, `reset`, `refresh`, `fresh`, `db:wipe` | each | prohibited | unchanged | Feature |
| M-19 | protected empty database; a schema dump present or `--schema-path` | migrate | `MA-SCHEMA-DUMP` | unchanged | Feature + PostgreSQL |
| M-20 | the container | resolve `migrator` and `Migrator::class` | both are the same `ApprovedMigrator`; architecture test: no `new Migrator` in `app/` outside the provider | — | Feature + Architecture |
| M-21 | protected; `migrate --pretend` with an unlisted file | pretend | SQL shown, nothing run (Q-M-6) | unchanged | Feature |

**Mutation checks:** remove each guard condition (unlisted, hash, signature, scope, marker, environment, "check all before any"); every mutant must be killed.

## 17. Rollout and operations

1. **Baseline approval act (Q-M-4):**
   - the Principal approves the **current** set. Every file, about 258, is hashed into the first manifest and signed.
   - **On a production database that already ran some, only pending ones are checked.** For a new production database all are pending, so the baseline must cover all.
2. **Deploy:** set the public key in the environment; set the marker on every production database (central and each organisation's).
3. **Per new migration:**
   1. the developer adds it and opens a story;
   2. Session A (or a developer) prepares the manifest entry **unsigned**;
   3. the Principal reviews the migration, then signs;
   4. it is deployed.
4. **Never** sign a manifest whose migrations you have not reviewed.

## 18. Recovery and rollback

- **A refused run changes nothing,** so there is nothing to recover.
- **A failed migration after approval:** as today, its own transaction rolls back (PostgreSQL DDL is transactional; `withinTransaction`). It stays pending; a corrected file is a **new hash and needs a new approval**.
- **Schema rollback in production** is prohibited by design. A correction is a **new forward migration**, approved like any other (consistent with the insert-only, forward-only ledgers).
- **Key loss:** the Principal generates a new key pair, re-signs the manifest, and the administrator deploys the new public key.
- **Key compromise:** do the same immediately, and review Git history for unsigned manifest edits.

## 19. Security limits (outside the application; infrastructure, stated separately)

| Limit | Required measure (administrator / infrastructure) |
|---|---|
| `psql` as superuser or as the schema owner | **two roles:** the runtime role has no DDL rights (no `CREATE` on the schema, not owner); migrations run with a separate migration role whose credentials are used only by the migrate process. No superuser for the application |
| modified application code on the server | deploy from CI-built artefacts only; no editing on the server |
| the public key replaced on the server | the key is managed outside the repository by the administrator; changing it is a recorded operational act |

**The guard cannot be stronger than these. This design does not claim otherwise.**

## 20. Principal decisions

| # | Question | Options | Consequences / security | Recommendation | Approval needed |
|---|---|---|---|---|---|
| **Q-M-1** | who may approve a migration | **A** only the Human Arb Chief · **B** also the Platform Owner once P-1 is decided | A matches today's sole authority; B ties into PBDIGIT-360 | **A now**; revisit with P-1 | "Q-M-1 A" |
| **Q-M-2** | what proves approval | **A** commit only · **B** Ed25519-signed manifest, public key deployed outside the repository · **C** signed Git tags | A: any writer, including an AI session, can self-approve. B: only the key holder. C: heavier | **B** | "Q-M-2 B"; the Principal generates and keeps the private key |
| **Q-M-3** | how a database is classified protected | **A** environment only · **B** environment **or** database marker · **C** marker only | A fails open on a misconfigured `APP_ENV`. C fails open on a forgotten marker. B needs both to fail | **B**; provisioning sets the marker on organisation databases when the platform is protected | "Q-M-3 B" |
| **Q-M-4** | the baseline | **A** one signed baseline of all present files, after review · **B** approve only the release-gated ones and leave older files unlisted | B leaves older files unprotected on a new production database | **A**, reviewed per context in one act | "Q-M-4 A" and a review date |
| **Q-M-5** | execution evidence | **A** a table in each target database · **B** a structured log only | A is queryable per database and stays with its data; needs its own (approved) migration | **A** | "Q-M-5 A" |
| **Q-M-6** | `--pretend` on a protected database | **A** allowed without approval (no schema change) · **B** refused | A helps reviewing a migration's SQL | **A** | "Q-M-6 A" |

**Not decided here; no decision number assigned.** Once the Principal decides, the answers are recorded from the next free number (D-251).

## 21. Acceptance criteria for the implementation (PBDIGIT-359)

1. M-01 … M-21 pass; the mutation checks are all killed.
2. The existing suites stay green with unchanged counts: the database-free set, the Membership and Platform PostgreSQL suites, and the Geography unit suite. The 4 known Election architecture failures (PBDIGIT-358) are unchanged, not fixed and not counted as passes.
3. The production-wiring test proves the bound migrator is the guarded one.
4. Developer guide and administrator notes are updated; evidence is sealed per the evidence convention.
5. **The control is accepted by the Principal before any production migration** (G-4).

**Verdict: READY FOR PRINCIPAL DESIGN APPROVAL** (subject to Q-M-1 … Q-M-6).

## 22. Implementation record and deviations (2026-11-16, after approval D-251 … D-256)

**The approved properties are unchanged. Three mechanisms differ from §§9–10, each stronger for the same property:**

| Design text | Implemented | Why |
|---|---|---|
| §9/§10: a `CommandStarting` listener refuses schema-dump loads | **`GuardedMigrateCommand`** (bound in place of `migrate`) refuses them, and also runs the **early check** before Laravel creates the `migrations` table | Laravel emits `CommandStarting` only when the console kernel reroutes Symfony's events, which it skips while running unit tests (`Kernel::__construct`, `runningUnitTests()`). A listener would be a guard that can be absent. A bound command subclass cannot |
| §5 T9: destructive commands via `prohibitDestructiveCommands` + `ApprovedMigrator::rollback/reset` | the same, **plus `GuardedWipeCommand`** (bound in place of `db:wipe`) | `db:wipe`, and `migrate:fresh` through it, drop tables without the migrator. The prohibition alone covers protected *environments* but not a *marked* database reached from `local` |
| §12: the guard runs inside `OrganisationMigrations` | `OrganisationMigrations` now takes an **`ApprovedMigrator`** and approves the set **before** creating the organisation's history table | a refusal leaves the organisation database with no table at all |

**Additions** (inside the approved design's intent):
- **`MA-PRETEND`:** `--pretend` on a protected database without a history table is refused, because Laravel would create the table. This proves "pretend changes nothing" (D-256).
- **`MA-EVIDENCE`:** a protected run is refused unless `platform_migration_executions` exists or the run creates it. Records made before the table exists are written as soon as it does. This makes D-255 hold from the first run.
- **The architecture checker** `OrganisationMigrationSetTest` adds `on` to its SQL-keyword ignore list, for "BEFORE TRUNCATE ON t". `ON` is reserved and never an unquoted table name, and the table is still seen by the `ON t FOR EACH` pattern. **No detection is lost.**
- **`.gitattributes`:** migrations `eol=lf`; the manifest and signature `-text` (§7). All migration files were already LF in the index.

**Operator commands** (§17): `platform:migrations:keygen`, `:manifest` (unsigned draft), `:sign`, `:check`. Secret keys are accepted only as absolute paths outside the repository.

**Review point for the Principal** (proof obligation: "the marker cannot be removed through an ordinary application migration"):
- A migration that resets the marker must itself be approved (listed and signed), and `ALTER DATABASE` needs the database owner.
- **Recommended:** the migration role (§19) is not the database owner. Then no application migration can remove the marker at all.
- No content scanner was added: one is trivially evaded and adds no real protection.

**Correction to §5 T12 (found by mutation P19):** "`Migrator::class` is today not aliased" was **wrong**.
- **The fact:** Laravel 12 binds it: `MigrationServiceProvider::registerMigrator`, `$this->app->bind(Migrator::class, fn ($app) => $app['migrator'])`. My earlier search covered only `Application.php`.
- **What changed:** the redundant alias was removed. The property (one guarded instance for both names) is unchanged and proved by `MigrationApprovalWiringTest`.
- **P19** is recorded as an equivalent mutant.
