# PBDIGIT-453 — `composer merge-gate` calls a Deptrac binary that no longer exists (backlog; PROPOSED; NOT AUTHORISED)

**Status:** PROPOSED · not authorised (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

- **Status:** proposed backlog item. Discovered 2026-12-14 by Session A (PD-Implementation-Engineer) while planning PBDIGIT-452 under D-588 (2). It is outside PBDIGIT-452's scope (the PHP version), so it is recorded here and not fixed there.
- **Finding** (verified in the repository, 2026-12-14):
  - `composer.json` `scripts.merge-gate` runs `@php vendor/qossmic/deptrac-shim/deptrac analyse --no-progress`.
  - Commit `982d5742c` (2026-10-16, "replace abandoned qossmic/deptrac-shim with deptrac/deptrac 4.7") removed that package. `vendor/qossmic/` does not exist; `vendor/bin/deptrac` exists.
- **Consequence (inferred, not run in CI):** `composer merge-gate` stops at its Deptrac step on every PHP version. Even after PBDIGIT-452 is fixed, the CI merge gate cannot pass until this is fixed.
- **Likely remedy (for a plan, not decided):** change the merge-gate entry to `vendor/bin/deptrac` (or `vendor/deptrac/deptrac/deptrac`).
  - This changes a gate **internal**; the `composer merge-gate` command contract (ARB R3) does not change.
  - Risk tier: `composer.json` is R2.
- **Relation to PBDIGIT-452:** independent, but both must be done before any branch can be merged through a green CI gate. The Principal may choose to fold it into the PBDIGIT-452 slice by one explicit decision.
- **Owner when planned:** PD-Implementation-Engineer.
- **Traceability:** D-588 (2); `docs/plans/20261214-0801-pbdigit452-ci-php-version-alignment-plan.md` §9.
