# PBDIGIT-397: bring the new Governance model under the PHPStan gate

**Status:** PROPOSED · not authorised (its own status: NEW) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-19; first filed as PBDIGIT-396 by mistake, a number Session B already used, renumbered to 397) · **Context:** Governance (engineering quality) · **Kind:** tooling / test quality · **Not authorised.**
**Found by:** S3-1c verification (PBDIGIT-389, D-335), evidence `docs/publicdigit/governance/evidence/2026-11-19-pbdigit389-s3-1c/07d-…`.

## Why
`phpstan-greenfield.neon` (the merge-gate PHPStan) does not include `app/Contexts/Governance/*/Organisational` or `app/Contexts/Organisation`. Run at its level (max) on them, PHPStan reports about 164 findings: about 155 in the new S3-1c infrastructure (mostly "property on mixed" while decoding database rows and JSON in `GovernanceRecordDecoder` and `PostgresGovernanceStore`), 8 in the S3-1b command DTOs, 1 in `ActiveUnits`. No test fails; the behaviour is covered by the PostgreSQL suites. It is type-precision debt, not a known defect.

## Scope (proposal)
- Typed row shapes (or narrow asserts) in the decoder and store; array-shape docblocks on the command DTOs.
- Then add the paths to `phpstan-greenfield.neon` so the gate keeps them clean.

## Traceability
PBDIGIT-389 · D-335 · S3-1c plan `docs/plans/20261119-0252-…` progress (verification).
