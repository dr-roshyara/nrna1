# P-O-4 evidence: full mutation run, Membership Organisational Domain and Application (2026-11-18)

| | |
|---|---|
| Tool | Infection 0.29.14, pcov coverage, 8 threads; a scratch-only configuration (the repository's `infection.json5` is unchanged) |
| Source mutated | `app/Contexts/Membership/Domain/Organisational`, `app/Contexts/Membership/Application/Organisational` |
| Tests | database-free Membership Organisational unit tests: 628 tests, 662,802 assertions (coverage run OK) |
| Excluded | Infrastructure (PostgreSQL-only); the PostgreSQL tests (races, C1 outbox, real 200 cap) |
| Run 1 | per-mutant timeout 60 s: **incomplete** (647 skipped). `run1-summary.txt` |
| **Run 2** | timeout 400 s, 762 s wall time: **complete**. `run2-summary.txt`, `run2-console-tail.txt` |

**Run 2:**

| Result | Count |
|---|---|
| Mutants | 1,958 |
| Killed | 1,683 |
| Escaped | 206 |
| Not covered | 66 |
| Errored | 3 |
| Timed out | 0 |
| Skipped | 0 |

- MSI 86 %, mutation code coverage 96 %, covered-code MSI 89 %.
- `run2-escaped-and-uncovered.md` lists all 275 non-killed mutants (file, line, mutator).
- The full `infection.json` (52 MB) is **not committed**. Re-create it with the configuration files here.

Paths are written as `<repo>` and `<scratch>`. Secret sweep: no match.
