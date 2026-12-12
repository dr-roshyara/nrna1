# O-1 evidence (PBDIGIT-448; plan Rev 1.5.2; D-551, D-552 GO-2)

- **Authority:** D-552, the Principal's GO-2 (O-1 only; no change to `today()`, `localDateAt()` or the publication list).
- **Branch / worktree:** `organisation/pbdigit448-o1`, worktree `../nrna1-pbdigit448-o1`, base **`e7eff1cae`** (`base-commit.txt`; the D-552 records commit). Code commit **`b9d7223c3`**; this evidence follows as a paired docs commit. The main tree was never used for a run.
- **Synthetic data only.** No `.env` read. PostgreSQL only through `scripts/testing/membership-pg.sh` (image `postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822`; throwaway cluster; identity gate). `bootstrap/cache/services.php` restored after every run.
- **Redaction:** absolute paths → `<o1-worktree>`, `<scratch>`, `<main-tree>`, `<home>`, `<tmp>` in text files; **in the JUnit XML files the tokens are `{o1-worktree}` etc., so the XML stays well-formed** (O-1 review O1R-2). The harness's inner `SHA256SUMS` predate the redaction; the root `SHA256SUMS` covers every file except itself.

## 1. Scope (`git diff e7eff1cae..b9d7223c3`)
| Kind | Files |
|---|---|
| Production (R2) | `Application/Published/OrganisationCalendarQuery.php` (`now()`; docblock), `Application/Published/OrganisationNowAnswer.php` (new), `Application/Published/CalendarRefusal.php` (docblock only) |
| Tests | `tests/Unit/Contexts/Organisation/Calendar/Published/OrganisationCalendarNowTest.php` (new, 11 tests); `tests/Feature/Contexts/Organisation/Calendar/PostgresOrganisationCalendarQueryTest.php` (+2 cases) |
| Records | guide 15 + index; **plan progress (§12 only; plans are living documents)**; `PBDIGIT-448` status |

Not changed: `published-language.json` (Q-O1-2 (b)), any Communication or Governance file, any other Organisation file. Classifier at the GO paths: **R2** (three Application files), R0 (tests).

## 2. Baseline (`baseline/`, at `e7eff1cae`)
| Run | Result |
|---|---|
| Organisation unit (`tests/Unit/Contexts/Organisation`) | OK, 769 tests |
| PostgreSQL, `tests/Feature/Contexts/Organisation/Calendar` (harness) | OK, 43 tests (1 pre-existing deprecation) |
| Architecture suite | 631 tests, **72 errors, all `fe_sendauth: no password supplied`** (database-backed tests without a development database in the worktree — environmental, by design) |

## 3. TDD sequence
| Step | Result |
|---|---|
| **Pre-RED** (`pre-red/`): the 11 unit tests run before any production code | 11 **errors** (class/method missing). Recorded, **not counted** as a behavioural RED (D-552 requires a behavioural RED; a missing class or method is not one) |
| **Step 0 scaffold** (`red/step0.diff`, `scaffold/`): declarations only — `now()` returning a placeholder, `OrganisationNowAnswer` with placeholder bodies; no read, no condition | — |
| **RED, unit** (`red/run.txt`) | **11 tests, 11 failures, 0 errors** — every failure on a behaviour assertion (e.g. `null is identical to 541832767000000`; `expected NotTheRoutedOrganisation`; `0 is identical to 1`; the API set) |
| **RED, PostgreSQL** O-T7, O-T7b (`red/pg/`) — written after the unit GREEN, run against the **scaffold copies loaded before the autoloader** (`scaffold/bootstrap.php`; worktree files unchanged, `scaffold/worktree-before.sha256`) | **2 tests, 2 failures** (`null is equal to … or greater`; `exception NotTheRoutedOrganisation is thrown` not met) |
| **GREEN, unit** (`green/now-unit.txt`) | OK, 11 tests, 48 assertions |
| **GREEN, PostgreSQL** (`green/pg/`) | OK, **45** tests (43 + O-T7, O-T7b), 1 pre-existing deprecation |
| **Regression** | Organisation unit **780** = 769 + 11, all OK (`green/org-unit-final.txt`); Architecture suite **identical by test name** to the baseline (631; the same 72 environmental errors; no new non-pass, none missing; `baseline/architecture.xml` vs `green/architecture.xml`); O-T11 — `today()`, `localDateAt()`, `establishedExistence()` tests unchanged and green |

**Coverage of the plan's tests:** O-T1 (far-from-real-time fake clock), O-T2 (history-side and clock-side `NotTheRoutedOrganisation` propagate; no clock read before the history), O-T3, O-T4 (no zone → `NotEstablished`, clock not read), O-T5, O-T6 (A zone, B none; no clock read for B), O-T7 (wiring only), O-T7b, O-T9 (exact API, no Domain type, no zone), O-T10's `now()` half, §4a X-8 (zone not yet in effect: `now()` answers; `localDateAt` → `BeforeCalendar`). O-T8 not applicable (Q-O1-2 (b)).

## 4. Planted faults (`faults/`; scratch copies loaded before the autoloader; the worktree file unchanged, `faults/query-before.sha256` OK)
| Fault | Caught by |
|---|---|
| F1 read the clock before the history | 4 failures (history-side not-routed; unreadable history; no zone; tenant isolation) |
| F2 swallow a clock-side `NotTheRoutedOrganisation` as `Unavailable` | the clock-side propagation test |
| F3 read the application clock (`microtime`) | 5 failures (O-T1, O-T5, O-T6, O-T10, X-8) |
| F4 swallow a history-side `NotTheRoutedOrganisation` | the history-side propagation test |

## 5. Deviations and notes
- **Step 0:** the O-1 plan has no declared Step 0. Its execution rule (no production code before the test was run and its failure recorded) is met by the pre-RED; the declaration-only scaffold was added so that the counted RED is a behavioural assertion failure (D-552). Recorded here for the reviewer.
- **O-T7/O-T7b** were written after the unit GREEN; their RED is shown against the scaffold, as above.
- The PostgreSQL GREEN **and the planted faults F1–F4** ran before the two docblock-only edits; `faults/query-before.sha256` is therefore the pre-docblock file. `git diff` between that version and the committed one is docblock-only (the comment block of the class); the final unit and Architecture runs ran after the edits (O1R-1).
- **TDD cadence (O1R-3), a deviation for the Principal's acceptance:** plan §6 says "one behaviour at a time"; the 11 unit tests were written and run RED together, then made GREEN in one minimal step (the behaviours share one ten-line method). Each test still fails on its own behavioural assertion.
- **Not applied (O1R-7, a nit):** a guard in `OrganisationNowAnswer::refused()` against `BeforeCalendar` would be a production change outside this fix-up; the class docblock already states that `now()` never answers `BeforeCalendar`.

## 6. Independent review
Read-only review of `e7eff1cae..30e5f169f`: **ACCEPT WITH CONDITIONS** (O1R-1 … O1R-7; contract, scope, TDD, faults, regression and evidence integrity verified; no code change required). O1R-1 … O1R-6 applied in this fix-up (O-1b); O1R-7 not applied (above).

## 7. Per-test RED evidence for the Principal (D-553 (2), 2026-12-12; `per-test-red/`)
**Asked:** that each behavioural test went RED genuinely before implementation; whether running the failing tests as one batch hid which behaviour failed; that Step 0 added no behaviour. **Production code unchanged** (D-553: not changed merely to eliminate the deviation).

**Method.** At HEAD `206d9e988` (`per-test-red/head.txt`), each of the 11 unit tests of `OrganisationCalendarNowTest` was run **on its own** (`--filter '/::<test>$/'`) against the **recorded Step 0 copies** (`scaffold/OrganisationNowAnswer.php`, `scaffold/OrganisationCalendarQuery.php`), loaded before the autoloader (`per-test-red/bootstrap.php`). The worktree files were checksummed before and after (`per-test-red/worktree-before.sha256`: unchanged; `git status` clean).

**Step 0 introduced no behaviour that a test could pass on.**
- `scaffold/OrganisationCalendarQuery.php` differs from base `e7eff1cae` by exactly one method: `now()` returning `OrganisationNowAnswer::at(0)` — no read, no condition (the same hunk as `red/step0.diff`).
- `scaffold/OrganisationNowAnswer.php` is the declared API with constant bodies (`isRefused()` false, `epochMicros()` and `refusal()` null), no state.
- **No test passed against it:** 11 of 11 fail, alone or together.

**Each test is RED on its own** (`per-test-red/per-test.tsv`): every run is `Tests: 1, Failures: 1`, **0 errors**, exit 1, failing on its own behavioural assertion (e.g. "Failed asserting that null is identical to 541832767000000"; "expected NotTheRoutedOrganisation, got an instant"; "the history is read first"; "the clock was read").

**The batch hid nothing** (`per-test-red/batch-vs-single.tsv`): the 11 failing names in the batch RED (`red/run.txt`, 11 failures, 0 errors) are the same 11 names, and **each test's first failure reason is identical alone and in the batch (11/11 `True`)** — no test failed in the batch because of another test, and none was masked.

**What the batch cadence does cost (stated, not hidden).** GREEN was one step for all 11 behaviours, so the record cannot attribute each production line to the single test that demanded it, and it does not show the intermediate "one test green, the rest red" states that one-behaviour-at-a-time TDD produces. The planted faults (§4: F1–F4, each caught) give the reverse evidence — removing each behaviour turns its tests RED. **The deviation stands as recorded; it is not rewritten as compliance.**
