# PBDIGIT-414: Governance's organisation migrations are missing from the migration-approval manifest

**Status:** PROPOSED · recorded only; not authorised (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-27 by Session A) · `PLANNED_NOT_AUTHORISED` · **Recorded only; not authorised.** Doing it needs its own go. · **Context:** Platform (migration approval, PBDIGIT-359) and Governance (organisation migrations) · **Kind:** gap (pre-existing)
**Found by:** the independent review of the PL-13 P2/P3 candidate plan (finding F-5), verified by Session A. **Parent:** PL-13 P2/P3 plan Rev 2 §8, which keeps this outside its scope.

## Finding (fact, verified 2026-11-27 at `f02e37ebd`)
- **The manifest:** `database/migration-approvals/manifest.json` is an unsigned draft with 267 entries and no signature file (D-288 (B)).
- **The organisation migration paths** in `config/organisation_routing.php`:
  - `database/migrations/organisation`: 3 files, all listed;
  - Membership `OrganisationMigrations`: 10 files, all listed;
  - **Governance `OrganisationMigrations`: 4 files, none listed:**
    - `2026_11_19_400100_create_governance_organisational_record.php`;
    - `2026_11_19_400200_add_governance_aggregate_versions.php`;
    - `2026_11_19_400300_create_governance_decision_log.php`;
    - `2026_11_23_400400_add_governance_tenure_basis.php`.
- **No effect today:** the gate is skipped in `local` and `testing` (`UNPROTECTED_ENVIRONMENTS`), and production migrations are locked (D-288). **The gap blocks any future protected-database run of Governance's organisation migrations.**

## Scope (when authorised)
1. Add unsigned draft entries for the four files (`php artisan platform:migrations:manifest`).
2. Include them in the D-288 (A) migration-by-migration readiness review.
3. **Signing is the Human Arb Chief's alone** (D-254, D-288). Session A never signs.

**Traceability:** D-251 … D-256, D-288 · PBDIGIT-359 · PL-13 P2/P3 plan Rev 2 §8 · review F-5 (`docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-candidate-plan-independent-review.md`).
