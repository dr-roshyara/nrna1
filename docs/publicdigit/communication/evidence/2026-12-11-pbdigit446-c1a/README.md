# Evidence — PBDIGIT-446 C-1a: the name-resolving Communication guard (2026-12-11)

**Authority:** GO-1 (D-552) for C-1a only; plan `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md`
Rev 2.4.11 (§5, §6, §7, §10, §11 A1–A7, Appendices A/B); D-551 (Q-C1-10 (i), Q-C1-11 (a), Q-C1-12 (a), Q-C1-13 (b)).
**Worktree / branch:** `<c1a-worktree>` on `communication/pbdigit446-c1a`, base `e7eff1caee050b19d5210465cb30dd817d86d736`.
All runs are on the base plus **uncommitted** changes. The implementer (a delegated agent) committed nothing; Session A verified the result and committed it unchanged as `eb6980f99` (code) and `b785caa3c` (evidence) — the committed content is the content that was run (C1aR-7). The review follow-up is §R at the end. Environment: `env/`
(`php -v` = PHP 8.5.11 NTS; `php -m`; `locale -a` incl. `de_DE.utf8`, `de_DE.iso88591`; HEAD; the risk classifier: **R2**).
No `.env` exists in the worktree and none was read or created; no database; `bootstrap/cache/services.php` restored after each
suite run that booted Laravel.

## Scope (files changed — plan §10, C-1a rows only)
- new `tests/Architecture/Support/CommunicationDependencyScan.php` — the scan;
- new `tests/Architecture/CommunicationDependencyScanTest.php` — the matrix (632 tests);
- modified `tests/Architecture/CommunicationBoundaryTest.php` — tree test on the scan, `CONSUMER_ALLOWLIST = []`,
  `GOVERNANCE_ADMISSION = null`, C-0's 67 planted cases kept as regression; C-0's regex helpers and `is_dir` check removed;
- new `developer_guide/communication/02_c1a_name_resolving_guard.md`; modified `01_c0_boundary_guard.md` (Q-C1-4, C0b2R-3,
  C0b2R-4 corrections; mechanism marked superseded) and `00_index.md`;
- modified `app/Contexts/Communication/README.md` — the pointer to where the lists live; "consumes" marked as intended.
Not touched: `published-language.json`, `MembershipSourceScan`, any other context, config, routes, database. No
`app/Contexts/Communication/Domain/**` (C-1b).

## Sequence and results
| step | evidence | result |
|---|---|---|
| 0 baseline (before any edit) | `baseline/` | Architecture suite: 631 tests, 72 errors (all `fe_sendauth: no password supplied`; no `.env` by design), 1 skipped; exit 2 |
| 1 RED-0 | `red0/` | 583 matrix negatives through C-0: 203 escape; all 10 §6 sources escape |
| 2 RED | `red/README.md`, `red/red-*.{txt,xml,tsv}` | 632 tests, **595 failures, 0 errors**: 592 "not detected" (each asserting its rule), 3 L-tests on the stub's empty data; 37 vacuous/environmental passes |
| 3 GREEN | `green/` | **OK (632 tests, 1376 assertions)**; no test changed between RED and GREEN |
| 4 boundary test | `red/assertion-changes.md`, `red/boundary-red-*`, `green/boundary-green-*` | classification written first; RED with the stub: 73 tests, 70 failures; GREEN: **OK (73 tests)** |
| 5a planted faults, real tree | `faults/tree/` | Domain, Application, Infrastructure, `.md`, `.sql` faults each flagged; two control files allowed; files deleted; `git status` identical before/after |
| 5b mutants of the scan | `faults/mutants/` | control OK; M1 lower-casing (209 failures), M2 F7 (15), M3 admit `%g` (2), M4 inventory precedence (1, N10), M5 PCRE as no-match (1, N17), M6 prefix without separator (1, F-N17) — all caught |
| 6 regression | `regression/` | Architecture suite: 1263 tests, 72 errors, 1 skipped; **by name vs baseline: 0 missing, 0 status changes, 632 new tests all pass** (`by-name-comparison.txt`); the 72 errors are exactly those of `docs/publicdigit/organisation/evidence/2026-12-09-pbdigit445-k4a3/arch/arch-failing.txt` (`vs-k4a3-reference.txt`); `BoundedContextMapCompletenessTest` 7/7 pass (context map); standalone runs of both test files OK; `npm run knowledge-lint` OK (37 documents) |

## The 67 planted cases (A3)
All 67 still flagged — every one **remapped** to the scan's rule name (rule 3: 35, rule 4: 8, rule 5: 1, §5.4 table/ledger
rules: 23), scanned unchanged at `app/Contexts/Communication/Infrastructure/Planted.php`; table: `red/assertion-changes.md`
and `red/planted-mapping.tsv`. Of the other 16 assertions: 4 **inverted** on purpose (C1P2-4: `MembersOfScopeAsAt` ×2,
`PersonContactQuery`, `FunctionalAct` — not allowlisted, not in `published-language.json`), 4 remapped, 8 kept.

## Acceptance criteria (plan §11) — evidence, not acceptance
A1 matrix: `green/`; A2 the §6 named tests exist and pass (`test_whitespace_around_group_separator_is_resolved`,
`test_comment_inside_use`, `test_lower_case_namespace_import`, `test_namespace_import_detected_without_filesystem`,
`test_alias_of_allowlisted_published_class_is_allowed`, `test_shared_alias_allowed`, `test_pcre_error_fails_closed`,
`test_unparseable_file_fails_closed`, `test_unqualified_name_in_legacy_namespace`, `test_other_legacy_roots_denied`); C0b2R-6's
residue (runtime-built names) is documented in guide 02; A3 above; A4 `faults/tree/`; A5 N16/N17/N27; A6 `regression/`; A7 the
guides (for the reviewer). Engineering supplies evidence and does not accept its own work.

## Deviations
`deviations.md` — plan tensions (P9's argument-less `\sprintf()`, the (a)/(f) overlap, N33's non-existent function, RED-0's
N19–N21), interpretations of open cases (all fail closed), the F9 / Laravel-helper observation for C-1b, and process notes.

Paths are redacted: `<c1a-worktree>`, `<scratch>`, `<home>` (in XML `{c1a-worktree}`, `{scratch}`, `{home}`). `SHA256SUMS`
covers every file in this folder.

## §R. Independent review (REVISE) and follow-up (`review-fixes/`, HEAD `b785caa3c` + uncommitted)
| Finding | Action |
|---|---|
| **C1aR-1 (blocker)** keyed callable arrays (`[1 => 'createFromFormat', 0 => 'DateTimeImmutable']`) bypassed F11 (3) / F10 (b)(f) | **Fixed test-first.** Five negative cases added (reversed, ordered, decimal-string keys; a vendor class; a computed key → F7). `callableItems()` reads keys 0 and 1 in PHP's index order; `staticCallable()` uses it too |
| C1aR-2 (condition) internal APIs invoking a received callable (`Fiber`, `RecursiveArrayIterator::uasort/uksort`, `Closure::__invoke/call/bind`) | **Not changed in code** — closing it amends F10 (d) (a plan change): **returned to the Principal**. Guide 02's overclaim ("F7 refuses every computed call") corrected; the routes listed as open limits |
| C1aR-3 (condition) runtime class names in callables (`[$c, 'find']` with concatenated `$c`; facade aliases `'Date::now'`, `['DB', 'select']`) | **Not changed in code** — the plan admits these (F11 `[$var, 'm']`, F11 (6)): **Principal decision**. Recorded as limits in guide 02 |
| **C1aR-4 (condition)** PHP outside the three layers got permissive rules | **Fixed test-first, fail closed:** rule 0 "PHP file outside Domain, Application and Infrastructure" (two negative cases). Deviation 12 annotated as superseded; **recorded for the Principal** as the resolution of an open case |
| C1aR-5 (nit) refused method name missed when the class part looks like data | **Fixed test-first** (two negative cases): `refusedMethodReference()` runs before the F11 (6) data return |
| C1aR-6 (nit) L8 restore assertion depended on the starting locale | The test compares with the output captured before the switch (a test-only change; passes) |
| C1aR-7 (nit) README wording on commits | Corrected (line 6) |

**RED** (`review-fixes/red.txt`): 641 tests, **9 failures** — exactly the nine new cases, each "not detected". **GREEN:** scan test OK (641), boundary test OK (73). **Architecture by name** (`review-fixes/architecture.xml` vs `baseline/architecture.xml`): 631 → 1272; 0 missing, 0 status changes, no new non-pass (the same 72 environmental errors).

**Focused re-check of `9892e0a48`: ACCEPT WITH CONDITIONS** (the conditions are C1aR-2 and C1aR-3, with the Principal). C1aR-1, -4, -5 verified fixed (incl. hex/octal/binary/`"0"` keys and `array(...)`; float, bool and constant-expression keys fail closed as F7). New nit **C1aR2-1** (3-item overwritten key, spread item, interpolated method name treated as data outside callable positions) — **recorded as a limit in guide 02 with C1aR-2/3 for the Principal; no code change.**
