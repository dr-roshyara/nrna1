# Evidence: PBDIGIT-389 Governance S3-1c (2026-11-19)

**Status:** S3-1c implemented and tested for development and test (D-335); **not reviewed, not accepted.** Produced by Session A in this session; nothing here repeats an earlier session's figures.
**Environment:** throwaway PostgreSQL 15 cluster (`scripts/testing/membership-pg.sh`, image pinned by digest), real organisation databases `platform_pg_org_a` / `_b`. The development database and `.env` were never touched.

| File | Shows |
|---|---|
| `01-step1-red.txt` | rebuild factories missing (12 errors) |
| `02a-step2-red-harness.txt` | harness log of the step 2 RED (store missing, 9 errors) |
| `03a-step3-red-behavioural.txt` | **F-1 real:** an outdated write accepted; **4 holders of one exclusive office**; 4 committees with one id; two crashes |
| `03b-step3-green.txt` | Governance PostgreSQL after step 3 (15 OK) |
| `04a`, `04b` | DecisionLog RED (tables, closer missing) → GREEN (28) |
| `05a`, `05b` | relay RED (rows set aside, unregistered) → GREEN (35) |
| `07a-full-isolated-cluster.txt` | every PostgreSQL suite: **664 tests, 19,618 assertions, OK** |
| `07b-deptrac.txt` | 0 violations |
| `07c-phpstan-greenfield-scope.txt` | 28 errors, all in Election/Adjudication (not touched; Governance is outside this scope) |
| `07d-phpstan-governance-level-max.txt` | Governance at level max, outside any gate: findings mostly "mixed" in the new row decoder (reported, not gated) |
| `07e-mutation-summary.txt` | Governance Domain + Application: 818 mutants, 790 killed |
| `07f-verify-sh-tail.txt` | `scripts/verify.sh`: all gates passed |

`SHA256SUMS` covers every file here except itself and the README.
