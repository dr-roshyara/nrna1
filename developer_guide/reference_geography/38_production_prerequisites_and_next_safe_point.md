# 38: Production prerequisites and the next safe implementation point (2026-11-16)

**What this is:** what stands between the built Reference Geography and production, and where a developer may safely work next. The assessment: `docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-production-readiness.md`. Nothing here is new design.

## The four blockers, and where each one lives in the code

| Prerequisite | Where it plugs in | Rule for the developer |
|---|---|---|
| **P-1** Platform Owner (PBDIGIT-360) | the port `Application/Ports/PlatformOwnerAuthority.php`; today bound to `Infrastructure/UnestablishedPlatformOwnerAuthority` (refuses everyone) in `ReferenceGeographyServiceProvider` | **replace only the binding**, with a Platform adapter, after the Principal decides. Never return true from a stub, a config default or a legacy role |
| **P-2** migration approval (PBDIGIT-359) | nowhere yet; belongs to Platform / operations, outside every context | do **not** run any migration marked "not in production before the migration-approval control" on a persistent database |
| **P-3** source data | the importer `Application/ImportEvidencedDataset` (guide 33); evidence under `docs/publicdigit/reference-geography/evidence/2026-11-14-pbdigit346-g8*/` | import only sources the Principal has accepted, with their terms recorded; never secondary copies |
| **P-4** C3 | `GeographyReadModel::publicationsSince` (guide 23) | the first consumer stores its last position **in the same transaction** as its review signals, and proves it with a crash test |

> **Update 2026-11-16 (later):** P-2 is no longer "nowhere": the migration-approval control is **implemented** (PBDIGIT-359; guide `developer_guide/platform/14_…`) and **awaits the Principal's acceptance**. Until then the administrator rule below stands.

## The next safe implementation point

- **Nothing in Reference Geography's domain or application layer needs to change.**
- **The next code, when authorised,** is either:
  - the P-2 guard (Platform infrastructure; PBDIGIT-359), or
  - the P-1 adapter (Platform; PBDIGIT-360).
- **Both start with a failing test:**
  - P-2: an unlisted migration is refused in production;
  - P-1: an unrecorded person is refused.

## How to check the baseline before any change

```
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/ReferenceGeography   # 315 tests on 2026-11-16
php -d memory_limit=-1 vendor/bin/phpunit tests/Feature/Contexts/ReferenceGeography/ProductionWiringTest.php                              # 3 tests: the Platform Owner boundary is closed
```

## For administrators

**No action, and no new configuration.** One standing rule: **do not run `php artisan migrate` against a production database** while PBDIGIT-359 is open. The migrations' release-gate comments are not yet technically enforced.

**Traceability:** PBDIGIT-346 · PBDIGIT-359 · PBDIGIT-360 · readiness assessment 2026-11-16.
