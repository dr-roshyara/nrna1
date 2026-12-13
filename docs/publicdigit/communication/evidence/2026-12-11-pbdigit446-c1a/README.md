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

## §REV. The revision C-1a-r (`revision/`, HEAD `8700caeff` + uncommitted)
**Authority:** D-554 (3) GO; plan Rev 2.4.14 §34 (34.1–34.7) as amended by §34.8 (R2412-1 … 8) and §34.9 (R2413-1 … 4);
Q-C1-14 … Q-C1-18 all (a). Delegated implementer; nothing committed, staged or stashed. PHP 8.5.11 NTS (`revision/regression/php-v.txt`,
`php-m.txt`). Files changed (`revision/c1a-r.diff`, `c1a-r.diffstat`): the scan, the scan test, guide 02 and its `00_index.md`
row — nothing else. Edits to `tests/` were made with the editor tools only (no scripts). Runner: `revision/run.sh`.

**Assertion changes** (`revision/assertion-changes.md`, written before the first scan change): none inverted, none remapped,
none removed; one **declared relaxation** — a bool/float key next to a string item is normalised and classified by F11 (3)
instead of failing closed as F7 (R2413-2, CE-18); constant-expression keys stay F7.

**One RED, then GREEN, per behaviour, in the order of R2412-8** (scan test; every RED failure is an assertion "not detected …", 0 errors):

| # | behaviour | RED (`revision/<n>/red.txt`) | GREEN (`green.txt`) |
|---|---|---|---|
| 1 | F10 (d) ancestry walk | 645 tests, 3 failures (CE-13 `RecursiveArrayIterator` ×3) | OK 645 |
| 2 | `Fiber` in F10 (d) | 647, 2 (CE-13 `new \Fiber`, typed `\Fiber`) | OK 647 |
| 3 | F10 (j) `__invoke`, `call`, `bind`, `bindTo`, `uasort`, `uksort` | 664, 15 (CE-13 calls and callable references) | OK 664 |
| 4 | C1aR-3 with R2412-4 (a)–(e) | 683, 17 (CE-14: 11 class-part shapes, 3 refused names in plain args, 3 method-part) | OK 683 |
| 5 | C1aR2-1, key normalisation | 700, 14 (CE-15 ×10, CE-18 bool/float ×3, the PHP-semantics test); CE-18 constant-expression keys passed (kept F7) | OK 700 |
| 6 | SPL `unserialize` (R2412-1) | 710, 10 (CE-16) | OK 710 |
| 7 | F10 (h′) (R2412-2) | 715, 4 (CE-17) | OK 715 |
| 8 | L9 (R2412-3, R2413-1/3) | passes against the working scan (coverage came from 1–7; `l9-written-against-current-scan.txt`); against the `8700caeff` scan copy: **1 failure, 0 errors**, naming 72 uncovered hits (`red-against-8700caeff-scan.txt`) | OK 716 (no scan change) |

Controls added (all pass): declaring `__invoke`/`call`; `array_map(fn ($x) => $x, $xs)`; `new \IteratorIterator($it)` and with
`Issue::class`; `[parent::class, …]`, `[static::class, …]`; plain-argument data (`['Date', 'now']`, `[$this->repo, 'find']`,
`'Str::upper'`); spreads/data without a class-like item; internal classes without a refused ancestor. F-P8 unchanged and passing.

**Planted faults** (`revision/faults/`, scratch copies loaded before the autoloader; `make-faults.py`, per fault `mutation.diff`,
`output.txt`; harness: `repositoryRoot()` only): F0 control OK 716 · F1 drop the ancestry walk → 5 failures (CE-13 ×3, CE-16
`SplQueue`, `SplStack`) · F2 drop `bindTo` from F10 (j) → 2 · F3 restore `[$var, 'm']` → 3 (CE-14 `[$c, …]`, `[$obj, …]` ×2) ·
F4 drop the key normalisation → 7 (CE-15 ×3, CE-18 ×3, the semantics test) · F5 drop the coverage entry `fiber` → 3, incl. **L9:
"not detected: L9 hits not covered …: Fiber::__construct (i)"**. All caught.

**Regression:** boundary test standalone **OK (73)**, scan test standalone **OK (716)** (`revision/regression/`). Architecture suite
(`revision/architecture.{txt,xml}`, `bootstrap/cache/services.php` restored): 1347 tests, 72 errors, 1 skipped; **by name vs
`baseline/architecture.xml`** (`revision/by-name-comparison.txt`): 0 missing, 0 status changes, 716 new tests all pass, the 72
errors identical by name and all `fe_sendauth`; vs the C-1a final run (`review-fixes/architecture.xml`): 75 new, all pass, 0 changes.

**Deviations** (`revision/deviations.md`): P1 a null-key literal removed from the new semantics test after a PHP 8.5 deprecation;
P2 L9 has no RED against the working scan (evidence as above); P3 L9's coverage is computed by running the scan on probes;
interpretations I1–I6 ((e) in plain arguments, "alias-like", spread contents, `null` in F10 (h′), `mixed`/untyped in L9 (ii),
`'self::m'` strings); residual limit L-a (`parent::__construct` of an `IteratorIterator` subclass). Engineering supplies
evidence; acceptance of C-1a as a whole is the Principal's (D-553 (3)) after an independent review.

### §REV-R. Independent review of C-1a-r (`330fe0499`, `6c568ffaf`): ACCEPT WITH CONDITIONS
No bypass of a rule the rulings intend to close was found except C1arR-1. The reviewer verified: scan 716 / boundary 73 OK; `SHA256SUMS` 164 OK; `revision/c1a-r.diff` identical to `330fe0499`; files within §34.7; every RED assertion-only with 0 errors; faults F1–F5 caught; by-name regression 0 missing / 0 changes.
| Finding | Action (Session A) |
|---|---|
| **C1arR-1 (condition)** F10 (h′) subclass routes (`parent::__construct`, a named subclass inheriting the constructor, an anonymous subclass) — wider than L-a; guide overclaimed "closed" | **Guide corrected** (L-a widened to all three forms; "closed" restricted to `new \IteratorIterator(…)`). **Code not changed** — closing it is outside the Rev 2.4.14 GO wording: **for the Principal** (close by refusing such subclasses, or accept L-a) |
| **C1arR-2 (condition)** interpretation I1 refuses ordinary data (`implode(' ', [$this->first, 'von Neumann'])`); the guide said F11 (6) unchanged | **Guide corrected** (the statement and a pitfall with the workaround, verified: `revision/review/guide-workaround-probe.txt` — inline refused, local variable allowed). **I1 stands or is narrowed: for the Principal** |
| **C1arR-3 (condition)** L9's RED out of sequence (P2) | Disclosed in `revision/deviations.md` P2; **for the Principal to record as a permanent process deviation, with P1** (a test literal removed after GREEN; first run not kept) — O-1 precedent, D-554 (1) |
| C1arR-4 (nit) I2 alias-like rule broad | Guide pitfall added (verified workaround); listed for the Principal with I1 |
| C1arR-5 (nit) nested array literals not checked | Stated in the limit wording |
| C1arR-6 (nit) L9 pinned to PHP 8.5.11 | Guide states the Architecture suite must run on PHP 8.5.x (a ratchet; re-pin only in a reviewed change) |

## §F. The follow-up C-1a-f (`followup/`, base `163d1779b` + uncommitted, then committed)
**Authority:** D-556 (2) GO; C-1 plan Rev 2.4.16 §35 as amended by §35.12 (R2415-1 … 9); D-555 (1)–(4); Q-C1-19 (a).
Delegated implementer. PHP 8.5.11 NTS (`followup/baseline/php-v.txt`, `php-m.txt`); base and clean status recorded first
(`followup/baseline/head.txt`). Files changed (`followup/c1a-f.diff`, `c1a-f.diffstat`): the scan, the scan test, guide 02
and its `00_index.md` row — nothing else. Edits to `tests/` with the editor tools only. Runner: `followup/run.sh`
(records the command, full output and exit status, restores `bootstrap/cache/services.php`, replaces personal paths by
`<worktree>`/`<scratch>`/`<home>`; in JUnit XML by `{worktree}`/`{home}` so the XML stays well-formed).
**Assertion changes:** none — the scan test gained 156 lines and lost none; no existing assertion was changed, inverted or
removed (the reviewer of Rev 2.4.15 had confirmed no negative test depended on the old I1/I2 breadth).

**Baseline** (`followup/baseline/`): scan OK 716; boundary OK 73; Architecture suite 1347 tests, 72 errors (all
`fe_sendauth`, no `.env` in the worktree — environmental, **not green**), 1 skipped; identical by name to `revision/architecture.xml`.

**One RED, then GREEN, per behaviour, in the order B1 → B1b → B2 → B3** (filtered scan test; every RED is assertion
failures "not detected …" or `assertSame([], …)`, **0 errors**):

| # | behaviour | RED (`followup/<dir>/red.txt`) | GREEN (`green.txt`) | full scan after |
|---|---|---|---|---|
| B1 | F10 (k), `b1-f10k/` | 12 tests, **8 failures**: K-1 … K-6, K-9, K-P (KC-1 … KC-4 pass) | OK 12 | OK 728 |
| B1b | F10 (k′), `b1b-f10k-prime/` | 6 tests, **2 failures**: K-7, K-8 (K′C-1 … K′C-4 pass) | OK 6 | OK 734 |
| B2 | I1 narrowed, `b2-i1/` | 8 tests, **3 failures**: I1-1, I1-2, I1-8 (pins I1-3 … I1-7 pass) | OK 8 | OK 742 |
| B3 | I2 narrowed, `b3-i2/` | 13 tests, **6 failures**: I2-1, I2-2, I2-6, I2-7, I2-8, **I2-12** (pins I2-3 … I2-5, I2-6P, I2-9 … I2-11 pass) | OK 13 | OK 755 |

Filters: `'/K-[0-9P]|KC-|K_P/'`, `'/K-[78]|K′C-/'`, `'/I1-[0-9]/'`, `'/I2-[0-9]|I2_6|I2_12/'`. The base scan's own verdict on
every row: `followup/base-verdicts.txt` (a scratch copy of `163d1779b`'s scan; `base-verdicts.php`, `rows.php`).
The F11 (6) sentinel "C1aR-3 control: plain-argument data keeps F11 (6)" (`['Date', 'now']`) stayed green throughout.

**Planted faults** (`followup/faults/`, scratch copies of the final scan loaded before the autoloader; `make-faults.py`,
per fault `mutation.diff`, `output.txt`; harness: `repositoryRoot()` only; the real file was never edited):

| fault | caught by |
|---|---|
| F0 control | — (OK 755) |
| FK-1 F10 (k) checks only the direct `IteratorIterator` | K-4, K-6, K-P (3) |
| FK-2 anonymous classes skipped | K-3 (1) |
| FK-3 drop F10 (k′) | K-7, K-8 (2) |
| FI-1 drop the `::` check in plain arguments | I1-3, I1-4, I1-5, I1-8, CE-14 `[$this, 'parent::m']` as a plain argument (5) |
| FA-1 drop the `installed.json` alias source | I2-5 (1) |
| FA-2 drop the `findFile()` source | I2-6, I2-6P (2) |
| FA-3 drop the `config/app.php` source | I2-10 (1) |
| FA-4 drop `Facade::defaultAliases()` | I2-11 (1) |

**Regression** (`followup/regression/`, on the final files): scan test **OK (755)**, boundary test **OK (73)**; Architecture
suite 1386 tests, 72 errors, 1 skipped. **By name** (`by-name-comparison.txt`) vs `followup/baseline/architecture.xml` and vs
`revision/architecture.xml`: **0 missing, 0 status changes, 39 new tests, all pass**; the 72 errors identical by name and all
`fe_sendauth` (baseline, not green).

**Deviations and interpretations** (`followup/deviations.md`): DV-1 I2-12 is a RED, not a pin (recorded, not relabelled);
DV-2 REDs after B1 ran against the working scan in sequence (base verdicts recorded separately); DV-3 faults and regression
re-run after a comment-only docblock fix (outputs are the re-runs); interpretations I-1 … I-7 (incl. I-6: an unreadable
`installed.json` fails closed — not in the plan's rows, no RED).

**P1/P2 (D-555 (4)) — permanent process deviations of C-1a-r**, in the wording of plan §35.9: **P1** "After the passing run
of behaviour 5, a test literal with a `null` key was removed from an eval test; the output of the first passing run was not
retained. The later passing run is the evidence." **P2** "Behaviour 8 (L9) produced no RED against the working scan, because
the earlier behaviours had already covered its hits. Its RED evidence is a run against a scratch copy of the base scan
`8700caeff` (72 uncovered hits) and the planted fault F5. It is not claimed that all eight behaviours had an individual RED
against the working implementation." Engineering supplies evidence; acceptance of C-1a as a whole is the Principal's after a
fresh independent review (D-555 (5), D-556 (2)).

### §F-R. Fresh independent review of C-1a-f (`34ab47b24`, `17760b5f6`): ACCEPT WITH CONDITIONS
| Finding | Disposition |
|---|---|
| **C1afR-1 (condition)** `parent::`/`self::`/`static::__construct($i, $c)` inside a Domain trait, closure or arrow function scans clean (the scope is bound at runtime), yet autoloads `$c` when bound to an `IteratorIterator` subclass; guide 02 and I-1 claimed the variant closed | **Claims corrected** (guide 02 F10 (k′) and L-a; `followup/deviations.md` I-1). Code: **open for the Principal** — (a) fail closed on `parent|self|static::__construct(…)` inside traits/closures/arrow functions (a small follow-up with its own GO) or (b) record as a limit. Probes: `followup/review/scan-probe.*`, `followup/review/runtime-probe.txt`, `rt2.php`, `rt3.php` |
| C1afR-2 (note) `config/app.php` fail-closed is lazy (I-5) | disclosed; reported only when a Domain call-argument array consults the predicate |
| C1afR-3 (note) unreadable `installed.json` branch has no test (I-6) | disclosed; a row in a later authorised slice, or accept |
| C1afR-4 (note) DV-3 replaced the first fault/regression outputs after a comment-only change | disclosed (same kind as P1); the reviewer's re-runs reproduce the results |
| C1afR-5 (note) DV-1, DV-2, I-2 … I-7 | acceptable; DV-2 substantiated by the reviewer's base run (`followup/review/base-run.txt`: 19 failures, 0 errors, exactly the RED rows) |

The reviewer re-ran the scan test (755) and the boundary test (73), verified SHA256SUMS (238/238) and the scope, and found no personal paths.

## §G. The follow-up C-1a-g (`followup-g/`, base `825ad2dba`; code commit `36d56f126`)
**Authority:** D-560 GO; C-1 plan Rev 2.4.20 §35.13 – §35.16 (§35.16 supersedes); D-557, D-558, D-559. Delegated
implementer. PHP 8.5.11 NTS, nikic/php-parser v5.9.0 (`followup-g/baseline/php-v.txt`, `php-m.txt`); base and clean status
recorded first (`followup-g/baseline/head.txt`). Files changed (`followup-g/c1a-g.diff`, `c1a-g.diffstat`): the scan, the
scan test, guide 02 and the status column of its `00_index.md` row — nothing else. Edits to `tests/` with the editor tools
only. Runner: `followup-g/run.sh` (as `followup/run.sh`; `W`/`S` from the environment; personal paths replaced by
`<worktree>`/`<scratch>`/`<home>`, in JUnit XML by `{worktree}`/`{home}`).
**Assertion changes:** none — the scan test gained 486 lines and lost none.

**Baseline** (`followup-g/baseline/`): scan OK 755; boundary OK 73; Architecture suite 1386 tests, 72 errors (all
`fe_sendauth`, no `.env` in the worktree — environmental, **not green**), 1 skipped — as the plan's §35.13.1.

**Rows** (`followup-g/rows.php`, generated from the test's providers by `dump-rows.php`): K-10 … K-36 (27) and controls
K″C-1 … K″C-12, K″C-14 (13; K″C-13 dropped, §35.16.7). `php -l`: 40/40 (`rows-lint.txt`). On the base scan (scratch copy of
`825ad2dba`, `base-verdicts.txt`): **all 40 rows give 0 findings**; the controls pass on the base (`controls-base.txt`, OK 13).
After: every K-row reports exactly its one F10 (k″) message, every control 0 findings (`final-verdicts.txt`).

**One RED, then GREEN, per behaviour, in the order B4a → B4b → B4c → B4d** (filtered scan test; every RED is assertion
failures `assertSame`, **0 errors**, exit status 1):

| # | behaviour | RED (`followup-g/<dir>/red.txt`) | GREEN (`green.txt`) | full scan after |
|---|---|---|---|---|
| B4a | positions + F1, `b4a-positions-f1/` | 11 tests, **11 failures**: K-10 … K-19, K-28 | OK 11 | 795, 16 failures (B4b … B4d rows) |
| B4b | F2 everywhere, `b4b-f2/` | 6 tests, **6 failures**: K-20, K-21, K-27, K-29, K-30, K-32 | OK 6 | 795, 10 failures (B4c, B4d rows) |
| B4c | F3, `b4c-f3/` | 4 tests, **4 failures**: K-22, K-23, K-24, K-35 | OK 4 | 795, 6 failures (B4d rows) |
| B4d | F4 everywhere, `b4d-f4/` | 6 tests, **6 failures**: K-25, K-26, K-31, K-33, K-34, K-36 | OK 6 | **OK 795** |

Filters: `'/test_F10_k_double_prime_refuses.*"K-(1[0-9]|28) /'`, `'…"K-(2[017]|29|30|32) /'`, `'…"K-(2[234]|35) /'`,
`'…"K-(2[56]|31|33|34|36) /'`.

**Planted faults** (`followup-g/faults/`, scratch copies of the final scan loaded before the autoloader; `make-faults.py`,
per fault `mutation.diff`, `output.txt`; `summary.txt`: expected vs caught; every fault: failures only, 0 errors):

| fault | caught by |
|---|---|
| F0 control | — (OK 795) |
| FK-4 trait branch removed | K-10, K-11, K-12, K-18, K-19, K-20, K-22, K-25, K-27, K-28, K-35 (11) |
| FK-5 closure/arrow branch removed | K-13 … K-17, K-21, K-23, K-24, K-26 (9) |
| FK-6a any enclosing closure instead of the nearest | K″C-2 (1) |
| FK-6b owner from the outermost class-like | K″C-8, K″C-14 (2) |
| FK-7 `PropertyHook` not pushed | K-19 (no finding), K-28 (`inside a trait method`) (2) |
| FK-8 F3 removed | K-22, K-23, K-24, K-35 (4) |
| FK-9 F2 removed | K-20, K-21, K-27, K-29, K-30, K-32 (6) |
| FK-10 F4 removed | K-25, K-26, K-31, K-33, K-34 + K-36 (6) |
| FK-11 F2/F4 limited to runtime-bound positions | K-29 … K-34 + K-36 (7) |
| FK-12 push after the parameters | K-35 (1) |

**Regression** (`followup-g/regression/`, on the final files): scan test **OK (795)**, boundary test **OK (73)**;
Architecture suite 1426 tests, 72 errors, 1 skipped. **By name** (`by-name-comparison.txt`) vs
`followup-g/baseline/architecture.xml`: **0 missing, 0 status changes, 40 new tests (all in
`CommunicationDependencyScanTest`), all pass**; the 72 errors identical by name and all `fe_sendauth` (baseline, not green).

**Deviations and interpretations** (`followup-g/deviations.md`): DV-g1 the REDs after B4a ran against the working scan in
sequence (base verdicts recorded separately); DV-g2 FK-10/FK-11 also catch K-36 (added after their lists); DV-g3 FK-4/FK-5
row lists derived from "the trait rows"/"the closure and arrow rows"; interpretations I-g1 … I-g8 (row sources written from
the plan's descriptions except the fixed K-28 and K″C-7; the stack; `Function_`; layers; F4's computed key; test form;
K″C-13; a cosmetic padding).

Guide 02 states F10 (k″) (forms F1–F4, the four positions, `in the Domain`), the controls, the residuals and workarounds,
**L-a CLOSED only for the stated forms and positions**, L-d and L-e precisely, and PBDIGIT-452. Engineering supplies
evidence; the fresh independent review and the Principal's decision on C-1a as a whole follow (AC-g7, D-560).

## §G-R — fresh implementation review of C-1a-g and its disposition

- **Review verdict:** ACCEPT WITH CONDITIONS (independent reviewer, 2026-12-13).
- **What the reviewer reproduced:**
  - the base REDs: 27 failures, 0 errors, the 13 controls passing;
  - faults FK-6b, FK-7, FK-9 and FK-11, rebuilt from their descriptions;
  - the Architecture suite by name: 1426 tests, 72 environmental errors (identical), 40 new tests, 0 missing.

| Finding | Severity | Disposition |
|---|---|---|
| C1agR-1: a by-reference or spread first item in a `'__construct'` callable array is not refused outside callable positions | condition | **Limit L-f** (Principal, D-561). Guide 02 is corrected: the F4 claim now requires a plain first item, and L-f is stated. Confirmed by Session A's probe `followup-g/review/lf-probe.txt` |
| C1agR-2: the intermediate scan states are not snapshotted | note | Accepted: AC-g2 is met in substance (the base REDs were confirmed independently; the failure counts fall 16 → 10 → 6 → 0) |
| C1agR-3: DV-g1 … DV-g4 and I-g1 … I-g8 | note | Accepted |
| C1agR-4: the slice column of `00_index.md` does not name C-1a-g | note | Not changed: the allowlist permits the status column only |
