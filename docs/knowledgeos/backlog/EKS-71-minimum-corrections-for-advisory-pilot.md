# EKS-71 — Minimum corrections for advisory-pilot readiness

**Raised:** 2026-11-27 · **Source:** EKS-70 fresh review (§8, items 1–4), accepted by the Principal on 2026-11-27 (*"Principal DDD Architect Review — EKS-70 and the next step"*)
**Status:** **DONE**: reviewed and committed on the Principal's instruction *"commit EKS-71 and add the npm scripts"* (2026-11-27) · **Class:** correction (TDD) · **Authorised by:** the Principal, 2026-11-27, **these four groups only**

> **SCOPE CHANGE (recorded, not silent), 2026-11-27.** During implementation the Principal identified a boundary violation: **EKS is product-independent; PKS owns product knowledge.** By the Principal's instruction *"EKS-71 — Boundary Correction and Completion of Generic Corrections"*, this story now also:
> - moves PublicDigit's risk rules and principle registry out of EKS. First (interim, never committed) they went to `docs/pks/engineering-path/`. Then, by ruling **R-101** (ARB, 2026-11-27: narrow exception to R-37 and R-40/A3), they went to the root Product Knowledge namespace **`pks/engineering-path/`**, together with the PKS README;
> - turns the former EKS real-path tests into PKS **calibration evidence** (data), checked by a new generic EKS command `rules check`;
> - removes EKS's bundled product defaults.
>
> Correction 1 (voting/tenancy calibration) and correction 3 (EKS's own guard, the ineffective rule) were therefore delivered **as PKS data**, not as EKS rules.
**Covers:** the pilot-critical parts of EKS-69 (tier rules) and EKS-67 (CLI wording, resolver tests). The rest of EKS-67/EKS-69 stays in the backlog.

## The problem, in business terms

Before EKS is used on one real PublicDigit change, it must not give **false reassurance**:
- Today, changing the vote-submission controller or the voter-eligibility service counts as an ordinary change (R1).
- Deleting the tests that protect them counts as routine (R0).
- Yet renaming a Membership DTO counts as architectural (R2).

That is like treating the building's fire protection as less serious than its paint. The tool also says things it cannot back up: "covered", "VALID", "change contract REQUIRED" (for a mechanism that does not exist yet).

## The four correction groups

1. **Risk rules: voting, eligibility, tenancy and their protective tests.**
   - Production: legacy vote casting, code handling and results, voter eligibility, voting middleware, and tenant-isolation middleware → **R3**.
   - Tests that protect those behaviours → **R2**, selected by directory and subject, **not** by any filename containing "Vot".
   - Unrelated files are not escalated.
2. **Truthful CLI output.**
   - `validate` → "STRUCTURALLY VALID".
   - `summary` → "home exists" instead of "covered", with the caveat.
   - `classify` R2+ → "plan required (EP-01); change contract not yet available (EKS-60)".
3. **EKS's own rules.** EKS's architecture fitness test → R2. Remove the ineffective rule `scripts/**/tests/**` (always overridden by `scripts/**`).
4. **Resolver tests and the rename example.** Tests for `..` and absolute-path homes, which must fail if the guard is removed. Guide example: `git diff --name-only --no-renames`.

## Acceptance criteria

- [x] RED first for every change (calibration, CLI wording, no-default, boundary guards). Resolver tests were proven by mutation (they pass on correct code by design).
- [x] Previously under-classified voting, eligibility and tenancy paths are now protective; their tests are not routine. This is now PKS calibration: `rules check` gives **67/67**.
- [x] Unrelated paths are not escalated. Pinned as calibration: docs, UI, a membership repository, voter import and invitation, the demo voting path, a voter-dashboard controller, and transaction/outbox "isolation" tests.
- [x] CLI no longer prints "covered", bare "VALID", or "change contract REQUIRED"
- [x] Mutation: 12/12 single-defect mutants killed in an isolated copy, including the two former resolver survivors
- [x] EKS suite **89 passed** (also in a copy outside the repository); `commit_rule` **40 passed**
- [x] Developer guides 01 and 02 corrected in place; new step guide 03; PKS README (developer and administrator instructions)
- [x] No unrelated files changed (see the working-tree list in the session log)
- [x] **Principal review**, then commit (Principal: *"commit EKS-71 and add the npm scripts"*)
- [x] Relocation to `pks/engineering-path/` under ruling **R-101** (ARB, 2026-11-27); validators RED after the move (66/67 calibration, 28 broken homes), then GREEN after the reference fixes
- [x] npm entry points `engineering-path:classify` / `:rules-check` / `:principles` (separate R2 approval by the Principal, 2026-11-27). Before adding, all three failed as missing script; after adding, all exit 0, with argument forwarding and subdirectory use verified. Separate commit.

## Not in scope

EKS-60…65, CI, hooks, blocking, workflow-state, registry redesign, 97-chapter verification, observer expansion, the model over-match (`*Vote*` also catches `Voter*`: the safe direction, deferred), NONE homes, anchors, and source-mapping fixes.
