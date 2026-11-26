# PL-13 EP-01 P1: independent review of commit `4a1d60008`

| | |
|---|---|
| **Subject** | commit `4a1d60008` on branch `organisation/pl-13-p1-calendar` (base `9cfd8d857`), against plan v4.1 (accepted by D-382) and D-369 … D-382 |
| **Reviewer** | a fresh, read-only review agent commissioned by Session A on the Principal's instruction (2026-11-26). **A same-model-family AI reviewer (Claude), not a human or external review** |
| **Status** | review report. **It is not acceptance**; P1 acceptance is the Principal's decision (gate F, D-380) |
| **Saved by** | Session A. The report text is the reviewer's, unchanged in substance |

## 1. Verdict
**ACCEPTABLE WITH NON-BLOCKING FINDINGS.** No blocking or material defect found.

## 2. Findings
| ID | Severity | File | What is wrong | Evidence | Recommendation |
|---|---|---|---|---|---|
| R-1 | MINOR | `app/Contexts/Organisation/Application/Calendar/RecordEstablishedExistenceHandler.php` (the `array_map(static fn (string $ref) …)` calls); `RecordEstablishedExistence.php:30` | `supportingRefs` and `conflictingRefs` are untyped arrays, checked only by docblock. Under `strict_types`, a non-string element (for example an int) throws an uncaught `TypeError` instead of returning `InvalidShape`. `EstablishedExistence::record` does not check at runtime that its elements are `EvidenceRef` either | read; the handler catches only `InvalidCalendarValue` | acceptable for P1 (no runtime caller). In P2/P3, build typed lists at the adapter or FormRequest, or catch `TypeError` and return `InvalidShape` |
| R-2 | MINOR | `tests/Unit/Contexts/Organisation/Calendar/Published/OrganisationCalendarQueryTest.php` (`test_two_organisations_never_see_each_others_calendar`) | **Time-zone isolation:** discriminating (different zones, different dates, a 23:00 UTC instant).<br>**Existence isolation:** weaker; organisation B has no existence record, so the test asserts "not established" rather than a different recorded value | read | seed a different existence for B and assert each organisation gets its own answer |
| R-3 | MINOR | the handler tests | no test combines a denied actor with an invalid shape or an unknown zone, which would prove that authority is checked before validation (plan §5 step 2). An implementation that validated first would still pass. Zero repository calls on denial is tested | read; the production order is correct (clock → authority → shape, zone and repository) | add one test: a denied actor with invalid input → `NotAuthorised` |
| R-4 | OBSERVATION | `app/Contexts/Organisation/Domain/Calendar/OrganisationTimeZone.php` | the plan's `settingAt(...) → TimeZoneSetting \| BeforeCalendar` is implemented as `?TimeZoneSetting`, with null meaning "before the calendar"; the query maps it correctly. **No reconstitution factory exists yet** for rebuilding from storage, which P2 will need | read | none for P1; note for P2 |
| R-5 | OBSERVATION | `docs/publicdigit/organisation/evidence/2026-11-26-pl13-p1/README.md` | Gate B requires the Architecture suite with no new failures beyond the 4 known ones. The 72 database-backed Architecture tests errored in the worktree (no `.env`), so **gate B's suite part is only partially evidenced**. The README states this explicitly, does not overclaim, and gives the `.env` copy route | read `05` (389 tests, 72 errors, 0 failures); the README matches | the Principal should note the partial gate B before acceptance |

## 3. What was verified, and how
**Scope:** every changed file is within the plan §15 boundaries; `RootUnitIdentity.php` is unchanged (`git diff --stat` empty).

**Plan fidelity:** all production files were read.
- **Time zone:**
  - there are two aggregates;
  - the first setting's `effectiveFrom` and `recordedAt` are both the one captured instant;
  - `settingAt` is inclusive at that instant and returns null before it;
  - `change` refuses an empty reason, an `effectiveFrom` earlier than its recording instant, and an `effectiveFrom` not strictly after the last setting;
  - there is no application change command.
- **Established existence:**
  - it requires a basis enum, at least one supporting reference, and a conflict declaration (`none-known` with no references, or `known` with at least one);
  - there is no input for a period, a year or a joining date, and no computed date.
- **Handlers:**
  - each reads the clock once, first; no command carries an instant;
  - authority is asked before any repository access;
  - `Unavailable` is a distinct outcome;
  - `ConcurrentChange` maps to `AlreadyEstablished`, and `AlreadyRecorded` maps to `AlreadyRecorded`.
- **Test doubles:** the repository doubles honour the §4.3 contracts (a version counter, refusal of a second create, refusal of a stale version, no overwrite, failure before mutating when switched to unavailable).
- **Published query:** it returns only `Application/Published` types and exposes no zone, evidence, actor or recording time.
- **Dates:** `CalendarDate` is bounded to years 1–9999.

**Architecture:** Domain, Application/Calendar and Published were searched for Illuminate, Laravel, Carbon, DB, facades, `time`, `microtime`, `DateTime`, `date(` and imports from other contexts. None found; the only standard-library call is `checkdate`. The only `implements CalendarAuthority` is under `tests/`.

**Test double arithmetic:** the floor arithmetic in `FixedOffsetZoneRules` is correct for negative instants.

**Tests:** the plan §13 items #1 … #17 all exist. The key tests discriminate:
- the incrementing clock (a second clock read would make the timestamps differ);
- the 23:30 UTC transition from `Test/Plus00` to `Test/Plus02` (1 March versus 2 March);
- the refusal of an equal effective instant;
- zero repository calls on denial;
- the concurrent-writer doubles, which prove that the port, not `find`, guarantees uniqueness.

**Runs (by the reviewer):**
- the unit tests plus `OrganisationCalendarAuthorityAbsenceTest`: **OK, 65 tests, 201 assertions**;
- `ArchitectureRatchetTest`: **OK, 20 tests, 1280 assertions**.

**Evidence:**
- `sha256sum -c SHA256SUMS` passed for every file;
- the RED counts match the README (55 errors, 1 data-provider error, 1 failure, 1 pass);
- the planted-fault run has 63 tests (the 2 architecture tests excluded), and its line numbers match the committed tests;
- the README's claims are proportionate.

**Guide:** the snippets match the actual API (constructors, outcome cases, query methods). `Europe/Berlin` is an illustrative example only.

**Personal data:** none (`/home/`, `/tmp/claude`, personal names or e-mail domains) in any committed file (grep over all changed files).

**Not verified:**
- the database-backed Architecture tests, and the full unit tree, were not run;
- the order RED-before-GREEN was not re-checked beyond the committed output files.

## 4. Reviewer status
**A same-model-family AI reviewer (Claude). This is not a human or external independent review.**
