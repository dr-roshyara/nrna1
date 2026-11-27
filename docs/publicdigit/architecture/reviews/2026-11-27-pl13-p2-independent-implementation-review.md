# PL-13 P2: independent implementation review (saved verbatim)

| | |
|---|---|
| **Status** | **A REVIEW. It decides nothing, accepts nothing and authorises nothing.** P2 stays: review done, findings open, Principal acceptance pending, merge NOT authorised |
| **Reviewed** | commit `6ac6b07a7` on branch `organisation/pl13-p2-calendar-store` (base `b64cace64`), worktree `../nrna1-pl13-p2`; story PBDIGIT-416 |
| **Reviewer** | a fresh, independent, read-only subagent commissioned by Session A on 2026-11-27, with the worktree and a written brief only, and without Session A's reasoning. It edited no repository file. It ran the unit tests and the PostgreSQL tests only through the isolated harness, with a throwaway probe test kept in its scratchpad |
| **Session A's spot-check** | confirmed: P2-1 (the P2 migration has no TRUNCATE trigger; the Membership `…300900` and Platform `…300500` organisation migrations do); P2-10 (c) (`assertTrue(class_exists(...))` at `OrganisationCalendarTodayTest.php:156`). The other facts were not separately re-verified |

---

# PL-13 P2 independent review: Organisation calendar store (commit 6ac6b07a7, base b64cace64)

## Verdict: ACCEPT WITH CHANGES

There are no blockers. One finding is MAJOR: TRUNCATE is not refused on the append-only tables. It is cheap to fix now, because the migration is not merged and not in the manifest. The other findings are test-strength issues, missing evidence and documentation precision.

## Verified facts (what I ran)
- **Unit tests:** `phpunit … tests/Unit/Contexts/Organisation` gave **OK (84 tests, 251 assertions)**.
- **Architecture tests:** `OrganisationCalendarNoLegacyTimezoneTest`, `OrganisationMigrationSetTest` and `OrganisationCalendarAuthorityAbsenceTest` gave **OK (8 tests, 34 assertions)**.
- **PostgreSQL harness** (pinned postgres:15@sha256:7da5d5…a822, server 15.19, harness record commit 6ac6b07a7): `tests/Feature/Contexts/Organisation/Calendar` gave **OK, 33 tests, 91 assertions, 1 deprecation, exit 0**.
- **My own probe** (a throwaway test file in my scratchpad, run only through the harness, against org A's isolated database):
  - `UPDATE org_calendar_time_zones SET organisation_id = …` is REFUSED (P0001).
  - `UPDATE … SET version = version + 1` directly, with no new setting, is ACCEPTED.
  - A direct `INSERT` of setting seq 2 without a version bump is ACCEPTED, so version and setting count are not linked at the database level.
  - `TRUNCATE org_calendar_time_zone_settings, org_calendar_time_zones CASCADE` is **ACCEPTED**.
  - `TRUNCATE org_calendar_established_existence` is **ACCEPTED**.
  - A head row with no settings is accepted by the database; `find()` then gives `CalendarStoreUnavailable` (fails closed, as intended).
  - An existence row with `supporting_refs = '[1, null]'` is accepted by the database; `find()` then gives `CalendarStoreUnavailable` (fails closed).
- **Evidence:**
  - `sha256sum -c SHA256SUMS`: all OK, 0 failures.
  - `tested-diff-hash.sh b64cace64 6ac6b07a7` gives `57505b637b…71673fea7d`, which matches.
  - The migration's SHA-256 is `717b24fc…c10b56a`, which matches evidence 14.
  - PHP's tzdb is 2026.3, which matches evidence 02.
- **Scope (git diff base..commit):**
  - no changes under `database/`, so `manifest.json` is untouched;
  - no changes under `app/Contexts/Governance` or `app/Contexts/Platform`;
  - no `CalendarAuthority` binding or implementation;
  - nothing from P3b;
  - no `/home/` paths in the committed files.
- **Laravel diagnosis (evidence 05) is correct:**
  - `vendor/…/LostConnectionDetector.php:87` lists `SQLSTATE[25006]: Read only sql transaction: 7` as a lost connection.
  - `Connection::handleQueryException` (l.972–980) retries through `tryAgainIfCausedByLostConnection` only when `transactions == 0`.
- **Callers:** no `app/` code builds `OrganisationCalendarQuery`, so the constructor change only affects tests. The provider test shows it resolves through the container.
- **Status documents** (CONTEXT, DEVELOPMENT-STATUS, plan §13, the guide) all say review and acceptance are pending, merge is not authorised and P3b is not authorised. That matches the facts.

## Judgments on the questions
- **Q2 – the two deviations in plan §13 are justified:**
  - **Two routed adapters:** both P1 ports declare `find(TenantId)` with incompatible return types, so one class cannot implement both. The routing rule is the same in each, matching the Governance and Membership routed adapters.
  - **Writes in a transaction:** this is the right fix for the reconnect-and-retry behaviour. It also gives the atomic head-plus-settings write.
- **Q2 – `find()` retries:** `find()` and the clock read still run outside a transaction, so Laravel can still silently retry them. That is harmless: reads cannot hit 25006, and a retried read or clock reading is idempotent in meaning.
- **Q2 – `save()`:**
  - Concurrent creates end in 23505, mapped to `ConcurrentChange`.
  - Concurrent compare-and-set updates: under READ COMMITTED the second re-checks `version = ?`, updates 0 rows, and gets `ConcurrentChange`.
  - The stored-prefix check is correct.
- **Q1 – the BEFORE INSERT trigger is safe under parallel inserts:** a second insert of the same `(organisation_id, seq)` blocks on the primary-key index and then gets 23505. Any other seq fails the contiguity check. So the strictly-increasing rule (D-379) cannot be bypassed by racing.
- **Q1 – NULLs and first-setting rules:** the CHECKs correctly encode "a reason only after seq 1" and "the first setting takes effect when it is recorded" (D-374), and "effective_from no earlier than recorded" (D-379).
- **Q1 – `down()`:** it refuses, as the Governance precedent does. Acceptable.
- **Q3 – clock and routing:**
  - The clock uses `clock_timestamp()` on the routed connection, which satisfies D-418.
  - On PostgreSQL 14+, `extract(epoch …)` is exact numeric, so `floor(…*1e6)` is exact to the microsecond.
  - `NotTheRoutedOrganisation` propagates and is never turned into `Unavailable`.
  - `today()` reads the time-zone history (and so checks routing) before the clock, which satisfies R2-10.
- **Q4 – published contract:**
  - `ZoneRulesUnusable` is mapped to `Unavailable`.
  - The widened docblock of `CalendarRefusal::Unavailable` is named as a contract change.
- **Q5 – `PhpIanaZoneRules`:** exact match against `ALL_WITH_BC`, floor of negative microseconds (tested at −1 µs), the 1…9999 year guard, and the warning logged through PSR in Infrastructure are all correct. The Application layer does not log.
- **Q6 – wiring:** it follows the Governance provider's development-and-test stance (D-288).

## Findings

**P2-1: MAJOR. TRUNCATE is not refused: an append-only calendar history can be wiped.**
- *Where:* `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_11_27_500100_create_organisation_calendar.php:100-105`.
- *Evidence:*
  - My probe: both TRUNCATE statements were accepted.
  - The migration docblock (l.14-19) and the guide §4 say "never deleted" and "No UPDATE or DELETE".
  - The repository already guards TRUNCATE elsewhere: `app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_16_300900_create_org_membership_push_receipts.php:58` and `database/migrations/organisation/2026_11_16_300500_create_platform_migration_executions.php:43`.
  - (The Governance 400100 precedent also lacks it.)
- *Change:* add `BEFORE TRUNCATE … FOR EACH STATEMENT EXECUTE FUNCTION org_calendar_recorded_once()` on all three tables, plus one schema test per table. Then re-record evidence 14 (the migration hash) and evidence 15 (the tested-code hash). This is possible because the migration is not yet in the manifest.

**P2-2: MINOR. Two schema assertions would still pass if the rule they claim to test were removed.**
- *Where:* `tests/Feature/Contexts/Organisation/Calendar/PostgresCalendarSchemaTest.php:65` and `:53`; the helper is `OrganisationCalendarPostgresTestCase.php:120-134`.
- *Evidence:*
  - **Duplicate seq 1 (l.65):** it is refused by the BEFORE INSERT trigger (P0001) before the primary key is reached. The `(organisation_id, seq)` key, which the concurrency safety relies on, is never exercised. Dropping it would not fail any test.
  - **`DELETE FROM org_calendar_time_zones` (l.53):** it runs after settings are seeded, so the settings foreign key (23503) refuses it even without the no-delete trigger.
  - The helper accepts any SQLSTATE in class 23 or P0001, so neither test shows *which* rule refused.
- *Change:*
  - Assert the expected SQLSTATE or message for each case.
  - Test DELETE on a head-only row (the database accepts one; see the probe).
  - Prove the primary key directly: a catalog check on `pg_constraint`, or an insert with `session_replication_role = replica` in the harness.

**P2-3: MINOR. The database does not tie the version to the settings.**
- *Where:* migration l.30-35, 72-79.
- *Evidence (probe):*
  - a direct version +1 with no setting is accepted;
  - a direct setting insert with no version bump is accepted;
  - a head row with no settings is accepted (`find()` fails closed).
- *Meaning:* I-3's "stale version → ConcurrentChange" is enforced by the repository only.
- *Change:* either add a deferred constraint trigger (at commit, version = number of settings, and at least one setting per head), or say explicitly in the migration docblock and guide §4 that the coupling is enforced by the repository, not the database.

**P2-4: MINOR. The clock planted fault required by plan §7 P2-8 was not run or recorded.**
- *Where:* evidence 09/10 only plant the version-check fault.
- *Evidence:*
  - `PostgresOrganisationCalendarQueryTest::test_the_database_clock_reading_lies_between_two_readings…` cannot detect a `microtime` substitution, because the harness container shares the host kernel clock.
  - The real detector is `tests/Unit/Contexts/Organisation/Calendar/Infrastructure/OrganisationDatabaseClockTest.php:41-52` (a mocked fixed instant from 2001). That is a sound mechanism, but no planted-fault run is recorded.
- *Change:* plant `microtime` in `OrganisationDatabaseClock::now`, record that the unit test fails, restore by hash. Or record the deviation and the chosen mechanism in plan §13.

**P2-5: MINOR. Some PostgreSQL end-to-end rows of plan §7 P2-7 are covered only by unit tests with test doubles.**
- *Where:* `tests/Feature/Contexts/Organisation/Calendar/PostgresOrganisationCalendarQueryTest.php`.
- *Evidence:* these rows exist only with test doubles in the unit tests:
  - a stored zone unknown to the installed tzdb → `Unavailable` with one warning;
  - the store unavailable → `Unavailable` through the query;
  - an unknown zone at the establish step → `UnknownZone` with no warning, using the real `PhpIanaZoneRules`.
- *Change:*
  - Add one PostgreSQL test that inserts a setting row with `zone_id = 'Europe/Atlantis'` directly (the database accepts any non-blank text), using `PhpIanaZoneRules(new SpyLogger)`. Assert `Unavailable` and exactly one warning.
  - Or record the split as a deviation.

**P2-6: MINOR. Every `\Throwable` becomes `CalendarStoreUnavailable` with nothing logged.**
- *Where:*
  - `PostgresOrganisationTimeZoneRepository.php:47, 91-93, 139`;
  - `PostgresEstablishedExistenceRepository.php:46, 70, 102`;
  - `OrganisationDatabaseClock.php:39`.
- *Evidence:* a TypeError or other programming error surfaces as "Unavailable → wait", with the cause only kept in `previous`. The precedent `PostgresGovernanceStore.php:136` does the same, so this is consistent but hides defects.
- *Change:*
  - Catch `QueryException` / `PDOException` for I/O, and domain or value exceptions for the rebuild, and let other errors propagate.
  - Or at least log once at error level in the adapter (Infrastructure) when the cause is not a QueryException or PDOException.

**P2-7: NIT. `find()` reads the head and the settings in two separate statements, not one snapshot.**
- *Where:* `PostgresOrganisationTimeZoneRepository.php:39-51`.
- *Evidence:* under READ COMMITTED, a concurrent commit can give version v with v+1's settings. This is safe for writes, because a later `save(v)` gets `ConcurrentChange`. But it is not the snapshot the result type suggests.
- *Change:* use a single query (a join or `json_agg`) or a REPEATABLE READ read-only transaction.

**P2-8: NIT. The existence wording is stronger than D-378.**
- *Where:* migration l.19 and l.68.
- *Evidence:* the docblock says "never changed or deleted", but D-378 says once-only is an **EP-01 restriction pending a correction procedure, not a permanent invariant**.
- *Change:* cite D-378's wording, for example "until a correction or challenge procedure exists (D-371, D-378)".

**P2-9: NIT. Plan §3 P2 says "the repository also refuses [a non-increasing effective_from] before writing".**
- *Evidence:* the repository does no such check. It relies on the domain's `change()` (which cannot build such an aggregate) and the stored-prefix check. There is no repository-level test.
- *Change:* record in §13 or the guide that the domain enforces this before the repository and the trigger enforces it after.

**P2-10: NIT. Smaller points.**
- **(a)** `OrganisationCalendarQuery` is autowired, not explicitly bound as plan §3 "Bindings" lists. It resolves; mention this in the provider docblock.
- **(b)** `ALL_WITH_BC` accepts fixed-offset IANA zones (`Etc/GMT+2`, `EST`). They are valid IANA ids, but note this next to "offset texts are not zones" (`PhpIanaZoneRules.php:17`).
- **(c)** `tests/Unit/Contexts/Organisation/Calendar/Published/OrganisationCalendarTodayTest.php:156` `assertTrue(class_exists(...))` proves nothing; remove it.
- **(d)** The harness records in evidence 06 and 13 show `commit: b64cace64`, because the run was on the uncommitted worktree. Say explicitly that evidence 15's tested-diff hash is the bridge to the commit.

## Statements stronger than the evidence
- **"A history is never deleted" and "No UPDATE or DELETE"** (migration docblock, guide §4): false for TRUNCATE (P2-1).
- **"I-3 … shown by the named tests"** (plan §11):
  - the duplicate-sequence key and the head no-delete trigger are not shown independently (P2-2);
  - the version/settings coupling is not enforced by the database (P2-3).
- **The clock planted fault** listed in §7 P2-8 is not in the evidence (P2-4).
- Everything else, including the test counts (84 / 33 / 8), the hashes, the tzdb version and "manifest untouched", matches what I reproduced.
