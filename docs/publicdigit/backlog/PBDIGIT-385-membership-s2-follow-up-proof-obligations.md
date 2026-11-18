# PBDIGIT-385: Membership S2 follow-up proof obligations P-O-1 … P-O-5

**Status:** OPEN (created 2026-11-18 under D-287) · not authorised as a whole; each obligation follows its own scope and dependencies · **Context:** Membership · **Kind:** tracked proof obligations (not blockers to S2 acceptance)
**Origin:** Membership S2 acceptance package §6 (`docs/publicdigit/membership/reviews/2026-11-17-membership-s2-acceptance-package.md`). D-287 accepted S2 with conditions and kept these open.

## Obligations (all OPEN)

| ID | Obligation | Depends on | State |
|---|---|---|---|
| P-O-1 | Map D-177 §12 row by row to named tests (today mapped by file only) | nothing; documentation and test naming | **mapping DONE; 17 of 18 sub-rows proven after PBDIGIT-388 (2026-11-18). Remaining: 5c kernel-only (no import use case in S2; carried into any future import story) and 12c (= P-O-2). Closing P-O-1 is the Principal's acceptance.** *History:* open: mapping DONE 2026-11-18; proof NOT complete. `docs/publicdigit/membership/reviews/2026-11-18-p-o-1-d177-section12-traceability.md`: 13 of 18 sub-rows proven; gaps 10b (a missing authority answer), 10c (`evaluatedFor` ≠ `checkedAt`), 12b (`Payment` absent from the boundary guard); two renames; 5c kernel-only |
| P-O-2 | Prove the `InForceUnrestricted` consumer property | Deliberation (S5) / Communication (S6) consumers | open |
| P-O-3 | Production wiring, which is not done by design: (1) the held-exclusion and scheduled-resignation executors need the Organisation calendar (D-239, guard G3); (2) the Governance push producer comes with S3; (3) every S2 migration needs PBDIGIT-359's signed approval | Organisation S4; Governance S3; G1-4 | open |
| P-O-4 | A full mutation run (only targeted mutants so far) | nothing | **DONE: ACCEPTED 2026-11-18 (D-292) for its declared scope**; the PostgreSQL proofs stay separate obligations. Scope: Domain and Application, database-free tests. 1,958 mutants · 1,683 killed · 206 escaped · 66 not covered · 3 errored · 0 skipped · MSI 86 %. Evidence `docs/publicdigit/membership/evidence/2026-11-18-pbdigit385-p-o-4-mutation/`. The missing tests it found are in **PBDIGIT-388** |
| P-O-5 | U-3 legal questions for launch: retention; resignation effective time | counsel | open |

## Acceptance

Each row is closed separately, with its own evidence recorded here. **None is closed by the acceptance of S2 (D-287).**

**Traceability:** D-287 · PBDIGIT-354 · D-177 §12 · D-239 · PBDIGIT-359 · U-3.
