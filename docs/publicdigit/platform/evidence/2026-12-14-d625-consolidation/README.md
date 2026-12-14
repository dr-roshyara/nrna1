# D-625 / D-626: local merges of C-1a, G-1b and O-1 into `election-flow-updated` (evidence)

- **Authority:** D-625 (1)–(3) (the Principal's merge decision; conflict resolution only, no new behaviour; PublicDigit scope only); D-626 (1) (go, in the order of the integration register `706feb213` §3). Verified by PDGE in register §3a (`a67a29ae4`).
- **Performed by:** PD-Implementation-Engineer (Session A), 2026-12-14. **No push; `main` untouched** (`e698cfdbb` = `origin/main`). No branch deleted.
- **Method (register §3):** each `--no-ff` merge made in a temporary detached worktree; suites run there; the main tree's branch advanced only by `git merge --ff-only`, guarded on HEAD. The main tree was never used for a run.
- **Redaction:** absolute paths are replaced by `<d625-worktree>`, `<scratch>`, `<tmp>`, `<main-tree>`, `<home>` in text files, and by `{…}` tokens in JUnit XML (so the XML stays well-formed).

## 1. Result

`election-flow-updated`: `7823b93ac` → **`e17fb29bd`** (fast-forward).

| # | Merge | Parents (first + second) | Decision | Files | Conflicts |
|---|---|---|---|---|---|
| 1 | `b9d0d4b941e17e0e8731d307824f584f95bd5cc2` C-1a | `7823b93ac` + **`d75dbe391`** | D-561 | 338 of 338 (`m1-files.txt` = `c1a-own.txt`) | none |
| 2 | `84f3b3800a5c0a96d9a8ee22931b16c86157a961` G-1b | `b9d0d4b94` + **`49d6ca4d1`** | D-553 | 83 of 83 | `docs/publicdigit/backlog/PBDIGIT-447-…md` |
| 3 | `e17fb29bdc874ac9cfc60faa7105a94d301aec77` O-1 | `84f3b3800` + **`c0ed33a18`** | D-554 | 78 of 78 | `docs/publicdigit/backlog/PBDIGIT-448-…md` |

"Files" = files the merge changes against its first parent; every one lies in the slice's own diff from `e7eff1cae` (0 outside).

**The two conflicts, resolved identically.** Since the common base `e7eff1cae`, the target had only **added** PDGE's normalised `**Status:**` line and a blank line above the story's text; the branch had only **rewritten** the story's `- **Status:** PLAN PROPOSED …` bullet. Resolution: the target's line, unchanged (D-598 (4)), then the branch's bullet. The result equals the branch file plus the target's two lines, and differs from the target only by the branch's bullet. No `app/` or test conflict; no code touched by resolution. *Not changed (D-624 (4)):* the kept status lines still read "not merged (waits for PBDIGIT-452)".

**Why two runs.** The merges were first made and fully tested on base `1371d1c4d` (`fced211ac`, `d64b98076`, `536798bb0`; `base.txt`). Two commits from other sessions then landed (`045f629ac` ADR-AIP-LOG; `7823b93ac` test-presence observations), so the fast-forward was refused. The merges were redone on `7823b93ac` (`base2.txt`) with identical resolutions and messages. Each redone tree equals its tested predecessor's tree plus exactly those two files, none of which overlaps the 499 merged files (`all-merged-files.txt`). The full suites were then rerun on `e17fb29bd` (`final-redo/`).

## 2. Tests

Commands (worktree; PHP 8.5.11; `vendor/` from `composer install --no-scripts` — no slice changes composer files):
- `php -d memory_limit=2G vendor/bin/phpunit --testsuite Unit --do-not-cache-result --log-junit Unit.xml` (the first baseline attempt with the 128 MB default died at 41%: `baseline/Unit-128M-fatal-tail.txt`; environmental);
- the same with `--testsuite Architecture`;
- `MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 bash scripts/testing/membership-pg.sh --testsuite GovernancePostgres` and `… tests/Feature/Contexts/Organisation` (throwaway cluster);
- **Communication has no PostgreSQL tests** (no `tests/Feature/Contexts/Communication`);
- **the regression set:** a by-test-name JUnit comparison (missing · status changes · new non-pass) against the previous run and the baseline (`*.byname*.txt`).

| Run | Unit | Architecture | GovernancePostgres | Organisation PostgreSQL |
|---|---|---|---|---|
| `baseline/` `1371d1c4d` | 6764 (1208 errors, 14 failures, 12 skipped — pre-existing) | 688 (72 errors `fe_sendauth: no password supplied`, 1 skipped) | 105 OK | 256 OK |
| `after-c1a/` | 6764, no change | 1483: +795 new, all pass | 105 | 256 |
| `after-g1b/` | 6775: +11 | 1486: +3 | 108: +3 | 256 |
| `after-o1/` | 6786: +11 | 1486 | 108 | 258: +2 |
| `final-redo/` `e17fb29bd` | 6786 | 1486 | 108 | 258 |

**At every step: 0 missing, 0 status changes, 0 new non-pass.** `final-redo` is identical by name to `after-o1`. The new tests match each slice's own evidence (G-1b: Unit +11, Architecture +3, GovernancePostgres +3; O-1: Unit +11, Organisation PostgreSQL +2).

## 3. Files

- Per run: console summaries (`*-tail.txt`, `*.txt`), exit codes, Architecture and PostgreSQL JUnit XML, the harness's `run.txt` / `suite.exit` / `suite-tail.txt`, and the by-name reports.
- **Unit JUnit is not committed in full** (6 MB per run): `Unit-status.tsv.gz` is derived from it (one line per test: name, status) and is what the by-name reports compare. **`raw-manifest.sha256`** records the SHA-256 of every full raw file, kept outside the repository.
- `SHA256SUMS` covers every file in this folder except itself.

## 4. Main tree

The 100 uncommitted entries of other sessions were byte-identical in `git status --porcelain` before and after the fast-forward; none overlaps the merged files (`dirty-overlap.txt`, empty). Nothing staged.

**Traceability:** D-553, D-554, D-561, D-598 (4), D-624 (4), D-625, D-626; integration register `706feb213` §3, §3a `a67a29ae4`; inventory `eaeab436d`; precedents D-532, D-550.
