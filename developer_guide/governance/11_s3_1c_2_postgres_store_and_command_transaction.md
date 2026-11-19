# 11. S3-1c step 2: the PostgreSQL store and the one-transaction command

**Purpose (business).** A recorded committee, office, term, resolution or founding registrar must be durable and must never be half-recorded: either the whole act is on file, with the request key that proves it was recorded once, the authority evidence that allowed it and the events that announce it, or nothing is.

**Where it fits.** Infrastructure, `App\Contexts\Governance\Infrastructure\Organisational`, behind the S3-1b ports (`OrganRepository`, `PositionRepository`, `ResolutionRepository`, `FoundingRegistrarRepository`, `GovernanceUnitOfWork`). Each organisation's **own database**: there is no central copy (D-160, D-233). The application and domain layers did not change.

## Key files
| File | Role |
|---|---|
| `Database/OrganisationMigrations/2026_11_19_400100_create_governance_organisational_record.php` | the tables; forward-only; registered in `config/organisation_routing.php` `migration_paths` |
| `Organisational/PostgresGovernanceStore.php` | the five ports on one connection; `commit` = one transaction |
| `Organisational/GovernanceRecordDecoder.php` | rows → aggregates through `reconstitute` (D-332; the only allowed caller) and the JSON encoders |
| `Organisational/GovernanceEventOutbox.php` | an event → an `outbox_events` row on the given connection |
| `tests/Feature/Contexts/Governance/Organisational/GovernancePostgresTestCase.php` | two real organisation databases on the throwaway cluster |
| `tests/Feature/Contexts/Governance/Organisational/PostgresGovernanceStoreTest.php` | round trips, atomicity, replay, outbox, organisation boundary |

## Tables (organisation database)
| Table | Holds | Notes |
|---|---|---|
| `gov_organs` | committee, `established_on`, `ended_on` | PK (organisation_id, id) |
| `gov_organ_attachments` | one row per attachment period (`seq`) | unit must be this organisation's; `until_day > from_day` |
| `gov_positions` | office, `kind` (jsonb), `exclusive`, `created_on`, `abolished_on` | FK to its organ |
| `gov_tenures` | one row per term (`seq`), planned `until_day`, recorded `ended_on` | unique tenure id per office |
| `gov_resolutions` | the whole resolution, parts as jsonb | **recorded once** (trigger refuses UPDATE/DELETE) |
| `gov_founding_registrars` | one per organisation (PK = organisation_id) | recorded once |
| `gov_recordings` | idempotency key, fingerprint, recording evidence, `recorded_at` | recorded once; evidence NULL for the bootstrap (D-148) |

Every row's `organisation_id` references `organisation_identity`, this database's one organisation: another organisation's record **cannot** be written (the test commits A's committee through B's database and the database refuses).

## The transaction
```php
$this->db->transaction(function () use (...) {
    // 1. aggregates (organs + attachments, positions + tenures, resolutions, founding registrar)
    // 2. gov_recordings: key, fingerprint, evidence
    // 3. one outbox_events row per released event (GovernanceEventOutbox::write, same connection)
});
```
A failure at any point rolls back all three (`test_a_failure_after_any_write_leaves_nothing_recorded`, injected after each stage through the `$afterWrite` test seam; production passes `null`). A replay (same key, same fingerprint) is recognised by the pipeline through `recall` and writes nothing.

**Not yet in step 2 (later steps, by design):** version checks and the mapping of concurrent conflicts (step 3: today's upserts would let a concurrent writer overwrite); the DecisionLog order and `governanceClosedThrough` (step 4); relay hydrators and the receiver (step 5); the routed adapter and container wiring (step 3).

## Testing (throwaway cluster only; never the development database)
```bash
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational
```
Outside that script the Governance PostgreSQL tests skip. Suite `GovernancePostgres` in `phpunit.membership-pg.xml`.
Evidence (2026-11-19): RED 9 errors (store missing) → GREEN 9 tests, 55 assertions; Platform + Governance PostgreSQL 143 OK; Architecture 395 (4 known).

## Administrator notes
- **Development/test:** nothing to do; the throwaway cluster migrates its organisation databases itself.
- **Production: not authorised** (D-288, PL-06). When it is, the migration needs your approval entry in `database/migration-approvals/manifest.json`, applied per organisation by provisioning (`OrganisationMigrations`), never by the central `migrate`.

## Pitfalls
- Write Governance rows only through `commit`; never insert into `gov_*` elsewhere.
- Events go through the given connection, never the shared `OutboxWriter` (that one writes centrally).

**Traceability:** D-332, D-333 (1), D-335, D-148, D-160, D-233 · plan `docs/plans/20261119-0252-…` §4 items 1–3, §5 tasks 2–4 · PBDIGIT-389.
