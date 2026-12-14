# PBDIGIT-455 slice 455-1 build evidence (D-650, D-651)

A separate docs commit, as D-645 (2). Personal and temporary paths are redacted (`<repo>`, `<build-worktree>`, `<scratch>`, `<fixture>`, `~`).

**Build:** branch `platform/pbdigit455-1` (kept, D-652), base `f2a1bb7c0`. The slice changes exactly the six files of D-650 (4).

| Commit | What |
|---|---|
| `78252ab88` | `tests/Architecture/RecordsToolingIsolationTest.php`: AC-19 (row 12) and AC-19b (row 12b, §13.4; Layer B wide, D-650 (3)). The base passes: a **control**, not a RED (§13.4 (5)) |
| `73d1ff8d9` | **RED**: `tests/Unit/Tooling/PublicDigitBacklogParserTest.php` (AC-1; AC-9 wrapper), with a behavioural stub `publicdigit_backlog_diagnostics()` returning nothing. 9 tests fail on behaviour; 5 pass as controls (canonical form, first line wins, no silent drop, E-10, the wrapper's success path) |
| `56d9c0e11` | **GREEN**: `.claude/scripts/lib/publicdigit-backlog.php` (the bulleted and plain-cell forms; the diagnoses) and `.claude/scripts/development-status-sync.sh` (visible failure, exit 1). 21/21 |
| `ad1cafd42` | guides: `developer_guide/project_status/04_records_parser_and_isolation.md` (new) and `01_development_status_automation.md` |

| File | Content |
|---|---|
| `01-…` | the isolation test at `78252ab88` on the base: 7/7, the non-vacuity counts, the Layer-C observation |
| `02-…`, `03-…` | RED and GREEN |
| `04-…`, `pf-isolation/` | PF-16, PF-23, PF-25 … PF-28, PF-34 … PF-37, PF-24: each caught, with file and line. The layer the plan names fires in every case: B for PF-23, -28 and -34; C for PF-26; D for PF-27; A for PF-25, -35 and -36 |
| `05-…`, `pf-parser/` | planted faults on the parser and the wrapper (not required by the plan): the wrapper swallowing, or exiting 2; the bulleted or plain-cell form removed; duplicates or unknown states silenced; any `Status` column read as the field. Each caught |
| `06-…` | `tests/Unit/Tooling/` 70/70 |
| `07-…`, `07b`, `07c` | the Architecture suite, base `f2a1bb7c0` against head `56d9c0e11`, compared by test name: only the 7 new tests differ (new, passing); the 72 errors exist at the base, identical by name |
| `08-…` … `10-…` | the runtime run (§13.4 (6)) in the build worktree with `.claude/scripts/` moved aside (not deleted; moved back after) and no `.env`. `php artisan list` exits 0; GreenfieldCore is identical for all 417 tests; in the Architecture suite only the two AC-19/AC-19b tests fail, by design (F-13 (1)) |
| `11-…`, `11a`, `11b` | the real backlog, base classifier against slice classifier: identical class and status line for all 309 stories; the diagnostics name PBDIGIT-355 and -69 (`[duplicate-id]`) and PBDIGIT-31 and -63 (`[unreadable-status]`), as plan §9 expects |
| `scripts/` | the fault-planting scripts and the JUnit comparison, re-runnable |

**Disclosed:**
- **The test helper name clash again:** a first run of the isolation test died on a PHP fatal error (`isString()` overrides PHPUnit's final method). It was renamed `isStringToken()` before the test was committed. Not a RED; no output kept.
- **The planted faults were applied in the build worktree** (not in a separate scratch worktree) and reverted with `git checkout` after each. The tree was checked clean after every one.
- **Test runs regenerate the tracked `bootstrap/cache/services.php`** in the worktree; it was restored with `git checkout` after each suite run. It is not part of the slice.
- **The `.env.*` files** in the checkout (`.env.back_20260419_0138`, `.env.backup-laravel12`, `.env.example`, `.env.testing.example`) are **tracked** files of the repository. They were listed by name only and not read. There is no `.env`.
- **`developer_guide/project_status/00_index.md` is not in the allowlist,** so guide 04 has no index row yet.
- **`php scripts/doc-placement.php --scope=product-specific --domain=publicdigit`** returns `docs/publicdigit`: it derives from scope alone and has no rule for developer guides. The guide paths are D-650 (4)'s.
- **Observation, not fixed (outside the slice):** a status line that is classified differs from its first state word when an open word appears later in the line, before any `·`. Example: PBDIGIT-222's `RESOLVED …` line reads as open because a later word matches. The class rule is unchanged by 455-1 (E-10 pinned).
