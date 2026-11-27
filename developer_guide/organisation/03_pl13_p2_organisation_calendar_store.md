# 03 — PL-13 P2: the organisation calendar store, real zone rules, the database clock and `today()`

**Status:** implemented on branch `organisation/pl13-p2-calendar-store` (2026-11-27). The independent review was ACCEPT WITH CHANGES, and findings P2-1 … P2-10 were fixed (self-verified). **ACCEPTED for development and test (D-424) and MERGED (`c18cdf2e1`)**, then verified in the main tree (evidence `25`). Story PBDIGIT-416, gate GB-3. P3b-1 in progress (D-425); P3b-2 deferred.

## 1. Purpose
- **P1 gave the calendar a domain and application core with no runtime path.** It covered an organisation's time-zone history, its established existence (D-369, D-371), and a published query.
- **P2 makes it real:**
  - persisted in the organisation's **own** database;
  - local dates from the **real IANA rules**;
  - "now" from the **organisation database's clock** (D-418);
  - the published query gains **`today()`**.
- **Who needs it:**
  - P3b: Governance's "today" and the existence boundary in `UnitsAsAt`, D-420;
  - later, Membership (S-4) and the newsletter (S-7).
- **Nobody can record calendar facts outside tests yet.** `CalendarAuthority` stays unbound (D-376, D-416); the recording authority is planned with S-6.

## 2. What it does and does not do
**It does:**
- Two PostgreSQL repositories, behind the unchanged P1 ports.
- Two routed wrappers, which reach the routed organisation's database only.
- `PhpIanaZoneRules` and `OrganisationDatabaseClock`.
- One organisation-database migration.
- `OrganisationServiceProvider`.
- The published `today()`.
- The P1 changes the plan names: clock failures inside the handlers' failure handling, `ZoneRulesUnusable`, and the docblocks.

**It does not:**
- record anything in production;
- touch `manifest.json`;
- bind `CalendarAuthority`;
- build P3b (`OrganisationDays`, the two-phase `UnitsAsAt`), a time-zone change command (D-377), or correction of existence (D-378).

## 3. Files
| File | Role |
|---|---|
| `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_11_27_500100_create_organisation_calendar.php` | three tables, append-only triggers, `organisation_identity` foreign keys; `down()` refuses |
| `…/Infrastructure/Calendar/PostgresOrganisationTimeZoneRepository.php` | the history with version compare-and-set; rebuilt by replaying `establish` and `change` |
| `…/Infrastructure/Calendar/PostgresEstablishedExistenceRepository.php` | at most once (primary key); rebuilt through `EstablishedExistence::record` |
| `…/Infrastructure/Calendar/RoutedOrganisationTimeZoneRepository.php`, `RoutedEstablishedExistenceRepository.php` | the ports in production: routed organisation only, asked on every call |
| `…/Infrastructure/Calendar/PhpIanaZoneRules.php` | IANA rules from PHP's tzdb; `ZoneRulesUnusable` with one operator warning |
| `…/Infrastructure/Calendar/OrganisationDatabaseClock.php` | `clock_timestamp()` on the routed connection (D-418) |
| `…/Infrastructure/OrganisationServiceProvider.php` | the bindings; registered in `config/app.php` |
| `…/Application/Calendar/Ports/ZoneRulesUnusable.php` | the named failure of `ZoneRules::localDateOf` (R2-3) |
| `…/Application/Published/OrganisationCalendarQuery.php` | `today()` added; `ZoneRulesUnusable` → `Unavailable`; the clock is a constructor argument |
| `…/Application/Calendar/{EstablishTimeZoneHandler, RecordEstablishedExistenceHandler}.php` | a clock failure → `Unavailable`, nothing written |
| `config/organisation_routing.php` | the Organisation migration path added to `migration_paths` |
| tests: `tests/Unit/Contexts/Organisation/Calendar/{Infrastructure,Published,Application}/…`, `tests/Feature/Contexts/Organisation/Calendar/…`, `tests/Architecture/OrganisationCalendarNoLegacyTimezoneTest.php` | §8 |

**The adapter is now split in two** (a deviation from the plan, forced by the code). The plan named one `RoutedOrganisationCalendarStore`, but both P1 ports declare `find(TenantId)` with different return types, so one class cannot implement both. There are two routed adapters with the same rule.

## 4. The tables (in each organisation's own database)
- **`org_calendar_time_zones`:** `organisation_id` (PK, FK `organisation_identity`) and `version`.
  - The version only moves forward, by exactly one (trigger).
  - A row is never deleted or truncated.
- **`org_calendar_time_zone_settings`:** `(organisation_id, seq)` PK; `zone_id`, `effective_from_us`, `reason`, `recorded_by`, `recorded_at_us`.
  - **No UPDATE, DELETE or TRUNCATE** (row triggers, plus statement-level TRUNCATE triggers; review P2-1).
  - Numbered 1, 2, 3 … without gaps (trigger), and unique (the primary key, which also makes parallel inserts safe).
  - Each setting takes effect strictly after the previous one (trigger). The domain's `change()` already refuses it before the repository is reached; the trigger refuses it again for a direct SQL write (review P2-9).
  - The first takes effect when recorded and has no reason; a later one has a reason and takes effect no earlier than it is recorded (checks).
- **`org_calendar_established_existence`:** `organisation_id` PK (at most once, D-378); `established_on` date (years 1 … 9999); `basis` (two values); `supporting_refs` jsonb (at least one); `conflicting_refs` jsonb; `recorded_by`; `recorded_at_us`. **No UPDATE, DELETE or TRUNCATE.**
  - **This is an EP-01 restriction, not a permanent invariant:** it holds **until a correction or challenge procedure exists** (D-378, D-371; review P2-8).
- **Not enforced by the database** (review P2-3): that the version equals the number of settings, and that a history has at least one setting.
  - The repository keeps them in step in one transaction.
  - `find()` fails closed on a history it cannot rebuild.
  - A direct SQL write that bypasses the repository can still bump the version alone.
- **Instants** are microseconds since 1970 (`bigint`), the domain's `Instant`.

## 5. How the adapters behave (plan §6 A)
| Situation | Outcome |
|---|---|
| connection or query failure (`QueryException`, `PDOException`) | `CalendarStoreUnavailable`; a write runs in one transaction, so nothing partial stays |
| any other exception (a programming error, a misconfiguration) | **propagates**; never disguised as an outage (review P2-6) |
| create when a history exists; a stale version; a stored history that differs from the one saved | `ConcurrentChange`; nothing written |
| a second existence | `AlreadyRecorded`; never overwritten |
| a stored row the domain rules or types reject (e.g. references `[1, null]`, a history with no setting) | `CalendarStoreUnavailable` (fail closed; never repaired) |
| reading a history | one statement, so one snapshot of the version and its settings (review P2-7) |
| organisation ≠ the routed one, or no routed operation | `NotTheRoutedOrganisation` propagates (Platform's published exception) |
| the zone is not in the installed tzdb, or the local year is outside 1 … 9999 | `ZoneRulesUnusable` → the query answers `Unavailable`; one `warning` log, `organisation.calendar.zone_rules_unusable`, with the zone id and the tzdb version |
| the database clock cannot be read | `CalendarStoreUnavailable` → `Unavailable` (query) or `CalendarCommandOutcome::Unavailable` (commands) |

**A Laravel behaviour to know (evidence `05`).**
- **Outside a transaction,** Laravel treats some refusals (SQLSTATE 25006, read-only) as a lost connection and **silently reconnects and retries the statement on a new session**.
- **Both writes therefore run inside a transaction,** where Laravel never does this, so an operational refusal is reported honestly.
- **Keep it that way** when you add writes.

## 6. `today()`
- **Order:** it reads the time-zone history first, through the routed repository, so a non-routed organisation fails before any clock read. Then it reads `OrganisationClock::now()` **once**, then answers like `localDateAt`.
- **Answers:**
  - no zone → `NotEstablished`;
  - a clock reading before the first setting → `BeforeCalendar`;
  - store, clock or zone rules unusable → `Unavailable`;
  - **never a default zone, never UTC.**
- **`CalendarRefusal::Unavailable`** now also covers "the stored zone or date is not usable with the installed rules". This is a named change to the published contract: one value, not a new dimension, because every consumer waits either way.

## 7. Wiring
```php
// app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php (registered in config/app.php)
OrganisationTimeZoneRepository::class => RoutedOrganisationTimeZoneRepository::class
EstablishedExistenceRepository::class => RoutedEstablishedExistenceRepository::class
ZoneRules::class                      => PhpIanaZoneRules::class          // Psr\Log\LoggerInterface injected
OrganisationClock::class              => OrganisationDatabaseClock::class // RoutedOrganisation + RoutedOrganisationConnection (Platform, published)
// OrganisationCalendarQuery resolves from these. CalendarAuthority: NOT bound (D-376, D-416).
```
- **Platform's published infrastructure contracts** (`RoutedOrganisation`, `RoutedOrganisationConnection`, `NotTheRoutedOrganisation`) are imported **only in Organisation Infrastructure**, as Governance does.
- **Development and test only** (D-288).

## 8. Tests and commands
**Unit tests (no database):**
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation
```
**The legacy-timezone guard:**
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Architecture/OrganisationCalendarNoLegacyTimezoneTest.php
```
**PostgreSQL, ONLY in the isolated harness** (throwaway Podman cluster, image pinned by digest; never a development database):
```bash
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation/Calendar
```
**The full Architecture suite** (main tree; a worktree has no `.env`):
```bash
php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture
```

## 9. Test results (evidence `docs/publicdigit/organisation/evidence/2026-11-27-pl13-p2/`)
| Step | Result |
|---|---|
| **Baseline** (`00a`–`00c`) | Organisation unit 63 OK<br>worktree Architecture 401 tests, 72 database-connection errors, 0 failures<br>the harness runs: PostgreSQL 15.19, 14 Governance tests OK |
| **Step 1 RED / GREEN** (`01`, `02`) | 20 of 21 new unit tests RED for the expected reasons; one checks existing P1 behaviour and passed at once<br>GREEN: Organisation unit **84 OK**; tzdb 2026.3 |
| **Step 2 RED** (`03`) | 25 errors and 1 failure: the classes were missing. Two schema tests had passed only because the tables were missing, **so the refusal helper was tightened before GREEN** (`04`) |
| **Step 2 GREEN** (`04`–`06`) | first run 28 of 29. **The finding:** Laravel's silent reconnect-and-retry outside a transaction. Fixed in the adapter (`05`). Then 29 OK |
| **Step 3** (`07`, `08`) | the provider tests RED, then GREEN: the P2 PostgreSQL set **32 OK**<br>the legacy-timezone guard corrected before GREEN (case-sensitive; `->timeZone` is the domain property) |
| **Planted fault** (`09`, `10`) | version check disabled → the stale-version test fails; restored by hash; GREEN |
| **Regression** (`11`–`13`) | Organisation unit 84 OK; Governance new-model unit 621 OK<br>Architecture 403, the same 72 errors as the baseline, with no new failure, after one fix: `OrganisationMigrationSetTest` read `extract(year FROM …)` as a table reference, so the migration's CHECK was rewritten without `FROM`<br>PostgreSQL: P2 + Governance **110 OK**; Membership **256 OK** |
| **Manifest** (`14`) | the proposed entry (path, SHA-256) only; `manifest.json` unchanged |
| **Tested code** (`15`) | `57505b63…673fea7d` for `6ac6b07a7` (pre-commit recipe; reproduced after the commit with `tested-diff-hash.sh b64cace64 6ac6b07a7`) |
| **Independent review** | ACCEPT WITH CHANGES; 1 major finding (P2-1, TRUNCATE) and 9 minor or nit (`docs/publicdigit/architecture/reviews/2026-11-27-pl13-p2-independent-implementation-review.md`) |
| **Review follow-up RED** (`17`) | TRUNCATE accepted (P2-1); 3 programming-error tests failed (P2-6).<br>**Passed at once (coverage, P2-5):** the stored unknown zone, the unreachable store through the query, the two fail-closed rebuilds, and the unknown zone at the establish step |
| **Review follow-up GREEN** (`18`) | unit 88 OK; PostgreSQL 40 OK.<br>**Two test corrections are recorded there.** The primary-key test's row now uses valid first-setting data. The unreachable store is now a *configured* connection: the narrowed catch showed that the old test had passed through a configuration error |
| **Clock planted fault** (`19`, `20`, P2-4) | the server's clock (`microtime`) substituted → the clock unit test fails; restored by hash |
| **Regression** (`21`) | Governance unit 621 OK; Architecture identical to the baseline; PostgreSQL: P2 + Governance **117 OK**, Membership **256 OK** |
| **Risk tier** (`22`) | the follow-up's paths are R1 (EP-01-Light), inside the accepted plan |
| **Manifest after the review** (`23`) | the proposed entry re-recorded (migration SHA-256 `40d663c4…2805021`); `manifest.json` unchanged |

**How the evidence ties to a commit (review P2-10 d):**
- A harness record shows the commit **checked out** when it ran (for example `b64cace64` in `06` and `13`), because the slice was still uncommitted then.
- **The bridge to the committed code is the tested-code hash.** Recompute it with `tested-diff-hash.sh <base> <commit>` and compare.

## 10. Pitfalls
- **Keep writes in a transaction** (§5).
- **Catch only database and domain errors in adapters** (review P2-6). Never `\Throwable`: it turns bugs and misconfigurations into "unavailable, wait".
- **Never read `organisations.timezone`** (D-239; the guard covers Organisation and Governance's Organisational Infrastructure).
- **Never default a zone, and never use the application server's clock** (D-418).
- **Do not log from Application code.** Operator warnings belong to the adapter that knows the cause (`PhpIanaZoneRules`).
- **Do not add the migration to `manifest.json` from this slice.** That is PBDIGIT-414's job, and the signature is the Human Arb Chief's.

## 11. Out of scope (each needs its own go)
- P3b (`OrganisationDays`, the two-phase `UnitsAsAt`, D-420);
- the calendar-recording authority (D-416, with S-6);
- S-3 (it will add its own migrations to the same path, and its own bindings to the same provider);
- PBDIGIT-414 (the manifest);
- production.

**Traceability:** D-233, D-239, D-254, D-288, D-339, D-369 … D-382, D-412, D-415 … D-422 · plan `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md` §3 P2, §5, §6 A, §7 P2, §8 · PBDIGIT-414, PBDIGIT-416.
