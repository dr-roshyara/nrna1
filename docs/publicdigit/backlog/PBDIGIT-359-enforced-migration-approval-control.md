# PBDIGIT-359: an enforced migration-approval control (P-2)

**Status (2026-11-18, D-288):** **control ACCEPTED; production baseline NOT signed; production migrations LOCKED.** The story stays **OPEN** for the baseline signature (D-254), which is the Principal's later act.
- *History:* OPEN (created 2026-11-16) · **design APPROVED 2026-11-16 (D-251 … D-256)** (`docs/publicdigit/architecture/reviews/2026-11-16-platform-migration-approval-control-design.md`; guide `developer_guide/platform/14_…`); implementation AUTHORISED test-first; OPEN until Principal acceptance · **Context:** Platform / operations · **Kind:** missing control (accepted requirement)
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

## Progress

| Step | What | Status |
|---|---|---|
| decisions | D-251 … D-256; design approved | recorded 2026-11-16 (`1b85ea696`) |
| P2-a | policy, manifest, gate; signature (sodium Ed25519); classifier | implemented, tested, committed 2026-11-16 (`1457bbaf3`) |
| P2-b + P2-d | `ApprovedMigrator`, `GuardedMigrateCommand`, `GuardedWipeCommand`, wiring, execution records (D-255) central + organisation, `OrganisationMigrations` approves first; operator commands (keygen, manifest draft, sign, check); guide 14; administrator notes | implemented, tested, committed 2026-11-16 (one commit: they share the provider); evidence `docs/publicdigit/platform/evidence/2026-11-16-pbdigit359/` |
| re-verification | fresh test run before acceptance (Principal review, 2026-11-18) | **done 2026-11-18:** unit 65, wiring 9, PostgreSQL 17, all OK; evidence `docs/publicdigit/platform/evidence/2026-11-18-pbdigit359-reverify/` |
| baseline draft | unsigned `database/migration-approvals/manifest.json`, 267 entries (SHA-256 `a50a4924…b44f`) | **drafted 2026-11-18 by Session A (G1-4 preparation; unsigned)**; review brief `docs/publicdigit/platform/reviews/2026-11-18-g1-4-migration-baseline-review-brief.md` |
| acceptance | the Principal accepts the control | **ACCEPTED 2026-11-18 (D-288, G1-4 Option B)** (was: open) |
| migration-by-migration review | the 42 new-model migrations; production-state needs for the 225 legacy ones | **done 2026-11-18:** `docs/publicdigit/platform/reviews/2026-11-18-g1-4-new-model-migration-readiness-review.md`; READY FOR PRINCIPAL REVIEW 11 · REVIEW REQUIRED 15 · BLOCKED 16 · UNVERIFIED 0 |
| architecture-based review | all 267 entries classified by ownership; code of the 60 class A / D / E entries and flagged legacy entries read | **done 2026-11-18:** `docs/publicdigit/platform/reviews/2026-11-18-g1-4-architecture-based-migration-readiness-review.md` (+ appendix inventory). Classes A 41 · B 207 · C 0 · D 14 · E 5; readiness READY 12 · REVIEW REQUIRED 200 · BLOCKED 16 · UNVERIFIED 39. **Findings F-1 (fee-waiver backfill) and F-2 (`false` table) need Principal decisions** |
| environment reconciliation | Election production vs new contexts vs development (D-289) | **done 2026-11-18:** `docs/publicdigit/platform/reviews/2026-11-18-g1-4-migration-environment-reconciliation.md`. One central database for all central migrations (0 of 267 name a connection). Q-C: class L 109 |
| production-state evidence | engine; applied migrations; `members` row count | **NOT VERIFIED**; narrowed to three read-only queries (reconciliation §5) |
| baseline (D-254) | the Human Arb Chief drafts, reviews and **signs** the manifest | **NOT DONE: postponed by D-288**; awaiting a further Principal decision |
| production marking and migrations | D-253 markers; guarded `migrate` | **NOT AUTHORISED** |

**Not production-authorised.** No production database has been migrated, marked or configured.

**Traceability:** G-4 acceptance condition · PBDIGIT-346 · PBDIGIT-354 (Membership migrations 340000 … 370000) · PBDIGIT-352.
