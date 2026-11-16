# PBDIGIT-359: an enforced migration-approval control (P-2)

**Status:** OPEN (created 2026-11-16) · **design APPROVED 2026-11-16 (D-251 … D-256)** (`docs/publicdigit/architecture/reviews/2026-11-16-platform-migration-approval-control-design.md`; guide `developer_guide/platform/14_…`); implementation AUTHORISED test-first; OPEN until Principal acceptance · **Context:** Platform / operations · **Kind:** missing control (accepted requirement)
**Found by:** the Reference Geography production-readiness assessment (`docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-production-readiness.md` §3 P-2).

## Requirement (accepted)

G-4 acceptance condition (2026-11-13): "No production database migration until an explicit, technically enforced migration-approval control is established." Thirteen migration files name this control as their release gate in a comment, among them Reference Geography and Membership S2. Others carry differently worded gates (e.g. "runs only on test databases until the Principal approves its rollout").

## Finding

**Nothing enforces it.** No guard, no manifest, no deploy gate (CI runs tests only). A manual production `php artisan migrate` would run every pending migration.

## Business impact

**Blocks production for Geography and Membership** (and every later migration). Until it exists, the release gate is a convention only.

## Options (for the Principal; detail in the assessment §3 P-2)

- **A (recommended):** an approval manifest (migration, SHA-256, approval reference) committed in the repository, plus a fail-closed guard. In production the guard refuses unlisted or altered pending migrations, on the central and the organisation provisioning paths.
- **B:** a deploy-pipeline gate only (a manual migrate bypasses it).
- **C:** a procedural sign-off (does not meet "technically enforced").

## Scope when authorised (test first)

Design for approval first. Then, RED → GREEN:
- an unlisted migration is refused;
- an altered migration is refused;
- a listed migration runs;
- non-production environments are unaffected;
- organisation provisioning is covered;
- the refusal leaves the schema unchanged.

Related: PBDIGIT-352 (`SchemaState::Migrating`).

**Traceability:** G-4 acceptance condition · PBDIGIT-346 · PBDIGIT-354 (Membership migrations 340000 … 370000) · PBDIGIT-352.
