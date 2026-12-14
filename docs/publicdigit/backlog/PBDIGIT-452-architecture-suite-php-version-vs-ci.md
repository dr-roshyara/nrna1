# PBDIGIT-452 — The Architecture suite's PHP-pinned guard tests versus the CI PHP version (backlog; NOT PLANNED, NOT AUTHORISED)

**Status:** IN PROGRESS · planning only (D-588 (2)): plan Rev 1.0 written (`7de483131`); the PHP version is deferred and an assessment requested (D-594); no implementation authorised *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

- **Status:** backlog. Created 2026-12-13 by Session A while verifying the PHP version boundary required by D-558 (1). It sits outside C-1a-g's scope, so it is recorded here rather than fixed in the slice. A Principal decision is needed before any planning.
- **Finding** (verified in the repository on 2026-12-13):
  - `composer.json` requires `php: ^8.3` and sets no `config.platform`.
  - `.github/workflows/greenfield-merge-gate.yml` runs `composer merge-gate` on PHP **8.3**. That script includes `phpunit --testsuite=Architecture`.
  - Other workflows use 8.3; `membership-architecture.yml` and `regression-detector.yml` use **8.2**, which is below the composer floor.
  - The development runtime is PHP **8.5.11**.
  - The C-1a guard's ratchet tests are pinned to PHP 8.5.11 by design (C1arR-6; guide 02): L9 (113 hits) and K-P/S_k (12 classes). On another PHP version their "new"/"gone" assertions fail.
- **Consequence:** once `communication/pbdigit446-c1a` is merged, the CI merge gate is expected to fail on PHP 8.3. This is inferred and has not been run. The two workflows on 8.2 contradict the composer floor whatever happens to C-1a.
- **Possible directions (for a plan, not decided):**
  1. Align the CI PHP version with the supported runtime.
  2. Pin the sets per PHP minor version.
  3. Skip the pinned-set assertions outside the pinned version, and run them in a dedicated job.
  4. Raise the composer floor.
- **Blocks:** the merge of C-1a (it needs its own merge decision anyway). It does not block C-1a acceptance for development and test.
- **Owner when planned:** Session A, as platform and test infrastructure.
- **Traceability:** D-558 (1); C1arR-6; C-1 plan §35.14.
