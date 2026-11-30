# 07a — Positive database-isolation gate (D-452; plan Rev 2.1 §7.4, S6EV-8) — verified BEFORE the first PostgreSQL run

**Harness:** `scripts/testing/membership-pg.sh` with the pinned image
`docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822`.

**What makes the target positively isolated (read in the code, not assumed from a name or a variable):**
1. The harness starts a NEW throwaway podman container for each run, publishing PostgreSQL on **127.0.0.1 only**, on a
   random host port, with a random password held only in the process environment (`membership-pg.sh` header, the
   `-p 127.0.0.1::5432` publish and the `PG_HOST != 127.0.0.1 → REFUSED` check). The container is removed on exit.
2. It captures the cluster's `system_identifier` (`SELECT system_identifier FROM pg_control_system()`) and exports it
   as `MEMBERSHIP_PG_SYSTEM_ID`; it creates the fixed databases `platform_pg_central`, `platform_pg_org_a/b/c` inside
   that same throwaway cluster.
3. `MembershipPostgresTestCase::setUpTraits()` (every test here extends it) calls
   `MembershipPgIsolatedDatabase::confinedConnections(...)` with the test's OWN connection's `current_database()` and
   `system_identifier`; the run refuses unless they match the harness's database and identifier. The PHPUnit
   bootstrap `tests/bootstrap-membership-pg.php` applies the same check.
4. The development database is never addressed: the DB host/port/user/password the tests use are the harness's
   exports, not `.env` (which was not read).

**Recorded for each run (run.txt):** the commit, the image digest, the server version and the `system_identifier`.
- 07b (green): system_identifier as in `07b-e2e-green/run.txt`.
- 07c (RED, binding removed): system_identifier as in `07c-e2e-red-binding-removed/run.txt` (a different throwaway cluster).

**Skipped ≠ pass:** both runs report `Tests: 5` with **no skipped test** (the end-to-end class skips only outside an
isolated run, `PlatformPgIsolatedDatabases::isIsolatedRun`).

**Run 1 (not kept as evidence of behaviour):** the first harness run surfaced two TEST-SET-UP faults — the inspection
connection was purged by the routed operation's release (same connection name per organisation), and plan §7.4 case
(4) tried to DELETE a filed document, which Governance's `gov_recorded_once` trigger refuses by design. The inspection
was rewritten to open/release its own connection; case (4) is NOT built in PostgreSQL (it would need disabling an
invariant trigger) and stays covered by the unit tests and planted fault 6. **Disclosed deviation from plan §7.4.**

## Correction (S6EI-4, D-453)
The reason given above for not building plan §7.4 case (4) was **wrong**: the state "registrar recorded, a document not filed" does NOT need disabling an invariant. `gov_founding_registrars` has no foreign key to `gov_filed_documents`, and the `gov_recorded_once` triggers block only UPDATE / DELETE / TRUNCATE — so the state is reachable by INSERT. What is true is that S-6c-1's real path never produces it. Case (4) is now built (`test_with_the_naming_decision_not_filed_…`, evidence 09c), with a positive control, and is RED under planted fault 6 on PostgreSQL (09d).
