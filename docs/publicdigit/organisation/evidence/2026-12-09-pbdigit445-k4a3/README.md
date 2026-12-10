# K-4a.3 evidence: the PBDIGIT-445 close-out regression (plan Rev 2.2 §7 K-4a.3; D-545)

- **Authority:** D-545, the Principal's GO for K-4a.3 ("K-4a.3 close-out").
- **What K-4a.3 is:** records and verification only — guide 14's close-out, this evidence, the five-context regression, the records. **No production or test code changes.**
- **Compared:** the merged state **`dac48a384`** (`election-flow-updated` after M-1, K-4a.1 and K-4a.2; D-538, D-541, D-544) against the pre-PBDIGIT-445 baseline **`d1726a8da`**. Both in temporary detached worktrees (`<regression-worktree>`, `<baseline-worktree>`); the main tree was not used for any run.
- **Synthetic data only.** PostgreSQL only through `scripts/testing/membership-pg.sh` (pinned image; throwaway cluster; identity gate). Paths redacted; the harness's inner `SHA256SUMS` predate the redaction; the root `SHA256SUMS` covers every file except itself and those.

## 0. Baselines and provenance (added by D-546, K43R-3, K43R-4)
- **Re-run at `d1726a8da`:** only the five **unit** baselines. **Reused from evidence 58** (S-5 merge, `b27fb50c8`): the Architecture and full-harness failing lists (byte-identical copies) and the Organisation PostgreSQL count (249). Valid because the code between `b27fb50c8` and `d1726a8da` is identical (`git diff --stat b27fb50c8 d1726a8da -- app tests database config routes phpunit*.xml scripts/testing composer.lock` is empty). The full harness went **815 → 816** (+1, M1-T8).
- **Provenance gaps (as K42R-6):** the unit outputs record no commit (the worktrees were detached at `d1726a8da` and `dac48a384`; the README is the record); the Organisation PostgreSQL run's arguments are not recorded (`tests/Feature/Contexts/Organisation` was named; inferred from 249 + 7 = 256).
- **The regression worktree** `nrna1-k4a3-regression` remains for the Principal's cleanup decision (K43R-7).

## 1. The five-context unit regression (`unit/`; `--no-configuration`)
| Context | Baseline `d1726a8da` | Now `dac48a384` | Failing names |
|---|---|---|---|
| Organisation | OK, 731 tests | **OK, 769** (+38: K-4a.1 13, K-4a.2 25) | — |
| Membership | 921 tests, 69 errors (legacy) | 928 (+7: M-1), 69 errors | **identical** |
| Governance | 809 tests, 13 errors | 809, 13 errors | **identical** |
| Identity | OK, 41 | OK, 41 | — |
| Platform | OK, 202 | OK, 202 | — |

## 2. PostgreSQL (`pg/`; both runs' `run.txt` name `dac48a384`)
| Run | Result | Compared with |
|---|---|---|
| Organisation directory (named explicitly) | **OK, 256 tests**, exit 0 | 249 at the baseline (evidence 58) + 7 (K-4a.1 4, K-4a.2 3) |
| Full harness (`phpunit.membership-pg.xml`; no Organisation directory) | 816 tests, 15 failures, 0 errors | failing names **identical** to the baseline (`baseline/base-fullpg-failing.txt`, = evidence 58, PBDIGIT-432) |

## 3. Architecture (`arch/`)
558 tests (548 + 3 K-4a.1 + 7 INV-K), 72 errors (08006), 1 skipped — failing names **identical** to the baseline (`baseline/base-arch-failing.txt`, = evidence 58).

## 4. Conclusion
**No new failures beyond the known pre-existing set, in any of the five contexts.** The suites are not green: the named pre-existing failures (Membership 69, Governance 13, the full harness's 15, Architecture's 72 × 08006) remain, unchanged. Assertion totals are reported in the outputs and not used as proof (R8-4). Each PostgreSQL run reports one deprecation, as the baseline does.

**Traceability:** PBDIGIT-445 · plan Rev 2.2 §7 K-4a.3 · D-545 · evidence of M-1 (`docs/publicdigit/membership/evidence/2026-12-09-pbdigit445-m1/`), K-4a.1, K-4a.2 · guide `developer_guide/organisation/14_k4a_root_members_of_scope.md` part 3.
