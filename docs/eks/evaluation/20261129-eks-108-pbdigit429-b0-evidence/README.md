# PBDIGIT-429 B0 run evidence (copied for durability)

- **Produced by:** the EKS-108 implementing session on 2026-11-29, in worktree `nrna1-pbdigit429`, branch `membership/pbdigit429-b0-c2-attested-evidence` (commits `68ffd42f4`, `a7c75a1eb`, `7e3827e18`; base `9a04e0cf9`).
- **Copied by:** the EKS session, unchanged, from the volatile session scratchpad. Each `ev-*` folder keeps its own `SHA256SUMS`.
- **Secrets:** scanned before copying; none found (no credential values were ever printed).

| Folder | Content |
|---|---|
| `ev-green1` | the green run of T-1 … T-5 and T-7 |
| `ev-fault-t1`, `t2b`, `t3`, `t4`, `t5`, `t7` | the planted-fault runs; each fails on its named test (exit 1) |
| `ev-fault-t2` | **INVALID run, kept for honesty:** the planted edit did not apply, so the test passed. Superseded by `ev-fault-t2b`. |
| `ev-regression`, `ev-baseline` | the isolated Membership and Platform PostgreSQL suites on B0 (428 tests, 15 failures) and on the base (422 tests, 15 failures). The 15 are identical. |
| `t6.txt` | `MembershipLedgerIsolationTest`, run unchanged |
| `arch-dbfree.txt`, `arch-dbfree.list` | the 56 database-free architecture test files: 0 failing |

- **Placement:** PENDING (doc-placement is unruled for this). The PublicDigit lane may move or copy this folder to `docs/publicdigit/membership/evidence/`.
