# 12. S3-1c step 3: concurrency, database uniqueness and the routed store

**Purpose (business).** Two officers recording at the same moment must never produce two chairs of one committee, two founding registrars, two committees with one id, or a committee change that silently erases another. Before this step that was possible: the first real-database race test recorded **four** holders of one exclusive office. Now the database decides, and the losing officer gets a clear "changed meanwhile, try again" answer instead of an error or a wrong record.

**Where it fits.**
- Infrastructure: `PostgresGovernanceStore` (version compare-and-set, unique violations translated), `RoutedGovernanceStore`, `GovernanceOrganisationalServiceProvider`.
- Application: the port exception `Ports\ConcurrentChange`, the refusal `ApplicationRefusal::ConcurrentChange` (`concurrent_change`), and the pipeline turns one into the other.
- Organisation migration `2026_11_19_400200_add_governance_aggregate_versions`.

## How it works
| Risk | Protection | Where |
|---|---|---|
| lost update (a write based on an outdated load) | `UPDATE … SET …, version = version + 1 WHERE … AND version = <version read>`; 0 rows → `ConcurrentChange` | `PostgresGovernanceStore::claim` |
| two holders of an exclusive office | every appointment changes the office, so the office's version serialises appointments | the same compare-and-set on `gov_positions` |
| one id twice (committee, office, resolution) | a new record is a plain `INSERT`; the primary key refuses the second | unique violation (SQLSTATE 23505) → `ConcurrentChange` |
| two founding registrars | `gov_founding_registrars` PK = organisation_id | same |
| one request key twice | `gov_recordings` PK (organisation_id, idempotency_key) | same; a retry then **replays** |

```php
// RecordingPipeline (application): a lost race is a clean refusal; nothing was recorded
try {
    $this->unitOfWork->commit($organisation, $key, $fingerprint, $result, $evidence);
} catch (ConcurrentChange) {
    return GovernanceOutcome::refused(ApplicationRefusal::ConcurrentChange);
}
```

**Versions live in the store, not the domain.**
- `PostgresGovernanceStore` remembers each loaded committee or office in a `WeakMap<object, int>`, which leaks nothing and can't confuse two objects. The aggregates carry no persistence field.
- That only works if **all ports of one command are one store object**. `GovernanceOrganisationalServiceProvider` binds `RoutedGovernanceStore` as `scoped`: one per request or queued job, reset between them.
- Within that scope it keeps one `PostgresGovernanceStore` per organisation.

**Routed only.** `RoutedGovernanceStore` asks Platform's published `RoutedOrganisationConnection` on **every call**. Another organisation, or no routed operation, raises `NotTheRoutedOrganisation` before anything is read or written.

**Kept apart from legacy code (D-277).** The wiring has its own provider (registered in `config/app.php`). The legacy `GovernanceServiceProvider` must never import the new model, and `GovernanceOrganisationalPurityTest` caught a first attempt to put it there.

## Testing (throwaway cluster)
```bash
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational/RecordingPipelineTest.php
```
- `PostgresGovernanceConcurrencyTest` uses **real forked processes** (`pcntl_fork`), each with its own connection, released together at a barrier. It also has one interleaved lost-update case.
- `RoutedGovernanceStoreTest`: the production container wiring, routing refusals, and a version read through one port and checked when another port commits.

Evidence (2026-11-19):
- **RED 1:** the refusal reason was missing (not behavioural).
- **RED 2,** with only the reason and the exception added: 5 of 6 failed for real:
  - an outdated write was accepted;
  - **4 holders of one exclusive office**;
  - 4 "recorded" committees with one id;
  - a founding-registrar race and a same-key race crashed with database errors.
- **GREEN:** 6 of 6. Repeated in 3 separate runs, all green.
- **Routed:** RED 4 errors (ports not wired) → GREEN.
- **Totals:** Governance PostgreSQL 19 pass; Governance unit 189 pass; Architecture 395 with only the 4 known Election failures.

## Superseded in part (2026-11-20, F-01, D-337)
The version check above protects only what a command **writes**. The independent review (F-01) showed that a command that only **reads** a committee could decide on outdated state. Since Amendment 1 every command decides **and** commits in one transaction under the organisation's DecisionLog head lock (`GovernanceUnitOfWork::decide`); the version check and unique keys stay as defence in depth. See guide `16`.

## Pitfalls
- **Never** bind the store as a singleton (versions would leak across requests) or as a plain `bind` per port (the version would be lost between ports).
- Detect unique violations by SQLSTATE (`errorInfo[0] === '23505'`), not by message text.
- Treat `concurrent_change` as a "retry" answer for the user, not an error. A retry with the same key replays if the first attempt won.

**Traceability:** independent review F-1 · D-335 · D-277, D-233 · plan `docs/plans/20261119-0252-…` §4 item 4, implementation notes, §5 tasks 5 and 8 · PBDIGIT-389.
