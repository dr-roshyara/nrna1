# PBDIGIT-388 evidence: mutation re-run after the 11 test-only items (2026-11-18, D-292)

**Same scope and configuration as P-O-4 run 2** (`../2026-11-18-pbdigit385-p-o-4-mutation/`).
- Source: Membership Organisational Domain and Application.
- Tests: the database-free unit tests.
- Timeout 400 s, 8 threads, pcov coverage regenerated after the test changes (643 tests OK).
- Only the log file names differ.

| | Run 2 (before PBDIGIT-388) | **Run 3 (after)** |
|---|---|---|
| Mutants | 1,958 | 1,958 |
| Killed | 1,683 | **1,695** |
| Escaped | 206 | **197** |
| Not covered | 66 | **63** |
| Errored | 3 | 3 |
| Timed out / skipped | 0 / 0 | 0 / 0 |
| MSI / code coverage / covered-code MSI | 86 % / 96 % / 89 % | 86 % / 96 % / 89 % (rounded) |
| Wall time | 762 s | 962 s |

**Targeted mutants:** all killed except two `TrueValue` mutants (ApplyPushedPart lines 161 and 206, `$seen[...] = true` → `false`). These are **equivalent**: the map is read only with `isset()`, which is true for `false` as well.

**Details:** `run2-vs-run3.md`.
- The totals move by 12 (escaped −9, not covered −3).
- **10 of them are matched one by one** (file, line, mutator and diff).
- The other 2 differ only in their diff text between the runs, so they are not claimed individually.
- **0 mutants are newly escaped, not covered or errored.**

Paths are written as `<repo>` and `<scratch>`. The full JSON files are not committed (≈ 52 MB each).
