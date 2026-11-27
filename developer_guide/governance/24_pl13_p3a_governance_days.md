# 24 — PL-13 P3a: `GovernanceDays`, the one conversion between a calendar date and a Governance Day

**Status:** implemented and committed in worktree branch `governance/pl13-p3a-governance-days` (2026-11-27).
**Independent review done (ACCEPT WITH CHANGES; findings fixed in `62cf6214e`) · ACCEPTED for development and test (D-422) · **MERGED** into `election-flow-updated` (`3ef8b165b`) and verified in the main tree (evidence `17`).** Story PBDIGIT-416, gate GB-3.

## 1. Purpose
- **Governance records acts on organisation-local days, stored as a day ordinal** (`Domain\Organisational\Day`, D-294).
- **Until now nothing could turn a real calendar date into that ordinal**, and D-356 forbids informal conversions.
- **P3a supplies the one conversion**, so that later slices can reuse it instead of each inventing its own:
  - Organisation's "today" and the existence start (P3b);
  - Membership's attested memberships (S-4);
  - the newsletter (S-7).

**Business rule (D-412):** day 0 = 1 January of year 1. Days are never negative. 1970-01-01 is day 719 162.

## 2. What it does and does not do
**It does:**
- `dayOf(year, month, day)` → the Governance Day ordinal;
- `dateOf(ordinal)` → `[year, month, day]`;
- it covers the proleptic Gregorian calendar, years 1 … 9999 (D-375): days 0 … 3 652 058;
- it refuses invalid or unsupported input with `InvalidArgumentException`, and never "rolls over" (31 April is refused, not 1 May).

**It does not:**
- know a clock, a time zone, an organisation or "today". Those are P2 and P3b, **not authorised**;
- create a `Day` object. It returns the plain integer; consumers call `Day::of(...)`;
- persist or wire anything.

## 3. Files
| File | Role |
|---|---|
| `app/Contexts/Governance/Application/Organisational/PublishedLanguage/GovernanceDays.php` | the conversion (final class, static methods, private constructor) |
| `tests/Unit/Contexts/Governance/Application/Organisational/PublishedLanguage/GovernanceDaysTest.php` | the contract tests (27 tests), with PHP's own date arithmetic as an **independent oracle in the test only** |
| `tests/Architecture/GovernanceDayConversionGuardTest.php` | invariant I-2: no second conversion in `app/` (10 tests after the review follow-up, including the self-tests and the stale-exemption check) |
| `docs/publicdigit/governance/evidence/2026-11-27-pl13-p3a/` | RED / GREEN / planted-fault / regression evidence |

## 4. Placement and dependencies (D-415)
- **Location:** Governance **Application / PublishedLanguage**, not Infrastructure. Other contexts may import Governance's published language, but never its Infrastructure (A-3).
- **No imports at all:** no Laravel, no `DateTime*`, no `calendar` extension.
- **`GovernanceOrganisationalPurityTest`** scans this folder and stays green; it forbids `DateTime`, `date(`, `time(` and `now(` in Governance Application code.
- **The Governance Domain is untouched.**

## 5. How it works
- **The method:** the well-known *days-from-civil* integer method, counted from **0000-03-01**. Starting the year in March puts every leap day at the end of its year, so the leap rule needs no special case.
- **A 400-year era** has exactly 146 097 days.
- **The offset:** 0001-01-01 is 306 days after 0000-03-01, which is the private constant `MARCH_FIRST_OF_YEAR_ZERO_TO_DAY_ZERO`.
- **`dateOf`** runs the same method in reverse.
- **Validation happens before any arithmetic:**
  - year 1 … 9999;
  - month 1 … 12;
  - day 1 … days-in-month, with the leap rule: divisible by 4, except centuries, except multiples of 400.

## 6. How to use it
```php
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Governance\Domain\Organisational\Day;

$day = Day::of(GovernanceDays::dayOf(2026, 1, 15));   // a Governance Day
[$y, $m, $d] = GovernanceDays::dateOf($day->ordinal()); // back to the calendar date
```
**Rules for consumers:**
- **Never compute the offset yourself.** Not 719 162, not "days since 1970 plus something".
- **Membership's dates** (`TimePoint`, days since 1970, EP-Q6 = T1) reach a Governance Day by going to the calendar date (Membership's own `DateOrdinal`) and then calling `GovernanceDays::dayOf`. That is S-4's plan, not this slice.

## 7. The guard (invariant I-2)
`GovernanceDayConversionGuardTest` reads every `app/**/*.php` file as **PHP tokens**. Comments are ignored, so documentation may mention the number.

**`GovernanceDays` itself is scanned too** (review P3a-1). It needs neither the offset nor the calendar extension, because its arithmetic counts from 0000-03-01 (D-415).

**The guard fails if it finds:**
- **the offset 719162 in any spelling** (review P3a-3):
  - an integer with or without separators (`719_162`, `-719_162`);
  - another base (`0xAF93A`, `0o2574472`, `02574472`, `0b10101111100100111010`);
  - a float (`719162.0`, `7.19162e5`);
  - the number standing alone in a string or heredoc (`(int) "719162"`);
- **a call to a calendar-extension conversion** (review P3a-3, P3a-4): `gregoriantojd`, `juliantojd`, `jewishtojd`, `frenchtojd`, `unixtojd`, `jdtogregorian`, `jdtojulian`, `jdtojewish`, `jdtofrench`, `jdtounix`, `cal_to_jd`, `cal_from_jd`, in any case, plain or qualified.
  - A method call (`$o->unixtojd()`, `Foo::unixtojd()`), a definition, or a merely similar name (`jdtoken`) is not flagged.

**Exemptions, with reasons:** only Membership's `Application/Organisational/Ports/StorableValidTime.php`. Its `FIRST = -719_162` is Membership's storage bound in its own 1970-based representation (EP-Q6 = T1), not a Governance Day.
- **`DateOrdinal` is not exempted** (review P3a-2), although plan I-2 names it. It contains nothing the guard forbids, so it is scanned like every other file. An exemption is a permission, so dropping an unneeded one makes the guard stricter.
- **Exemption health checks:** the canonical file and every exempted file must exist, **and every exempted file must still contain something the guard forbids**. A stale exemption fails the build; the planted check in evidence `12` proves this.
- **Self-tests:** fixtures prove that each forbidden form is detected, and that comments, look-alike numbers (7191620, 71916, 719163), methods, definitions and similar names are not.
- **Blind spots (left to review):**
  - an offset computed at runtime (719161 + 1) or assembled from string pieces;
  - the number inside a longer word, or inside an interpolated string next to a variable;
  - a conversion done with date-object arithmetic;
  - reflection, `eval`, `call_user_func` with a built name, or any other dynamically built function name.

## 8. Running the tests (unit; no database)
```bash
# the P3a contract tests
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Unit/Contexts/Governance/Application/Organisational/PublishedLanguage/GovernanceDaysTest.php

# the guard and its self-test, plus the purity test
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Architecture/GovernanceDayConversionGuardTest.php tests/Architecture/GovernanceOrganisationalPurityTest.php

# the Governance new-model regression
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Unit/Contexts/Governance/Application/Organisational tests/Unit/Contexts/Governance/Domain \
  tests/Unit/Contexts/Governance/Infrastructure/Organisational

# the full Architecture suite (in the main tree with its test database; a worktree has no .env)
php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture
```

## 9. Test results (evidence `docs/publicdigit/governance/evidence/2026-11-27-pl13-p3a/`)
| Step | Result |
|---|---|
| **Baseline** (`00a`, `00b`) | Governance new-model unit: 594 OK.<br>Architecture in the worktree: 391 tests, 72 errors, **all** database-connection errors (a worktree has no `.env`). The main-tree baseline is the 4 known PBDIGIT-358 failures |
| **RED** (`01`) | 32 tests: 14 errors and 15 failures, because `GovernanceDays` did not exist.<br>**The guard also found** `-719_162` in Membership's `StorableValidTime`. The allowlist had named it under the wrong directory |
| **Correction before GREEN** (`02`) | allowlist path corrected (same reason); only "the canonical file does not exist" remained RED |
| **GREEN** (`03`) | 37 tests (conversion, guard, purity), 11 479 assertions, OK |
| **Planted fault** (`04`) | offset 306 → 305 (every day +1): **13 of 27 conversion tests fail** |
| **Restoration** (`05`) | the file hashes equal the pre-fault hashes; GREEN again |
| **Regression** (`06`) | Governance new-model unit: 621 OK (594 + 27) |
| **Architecture after** (`07`) | 396 tests (391 + the 5 guard tests); **the same 72 database-connection errors as the baseline, the identical set**; no new failure |
| **Independent review** | ACCEPT WITH CHANGES, no blocker or major (`docs/publicdigit/architecture/reviews/2026-11-27-pl13-p3a-independent-implementation-review.md`).<br>It also checked all 3 652 059 days against PHP's calendar, with 0 mismatches |
| **Review follow-up RED** (`10`) | the new self-tests (string, float and other-base offsets; all calendar conversions; no false positives) and the two structural checks fail |
| **Review follow-up GREEN** (`11`) | the guard: 10 tests OK |
| **Planted stale exemption** (`12`) | `DateOrdinal` put back on the allowlist → the stale-exemption check fails |
| **Restored and regression** (`13`) | the P3a set: 42 tests OK; Governance new-model unit: 621 OK; **production code unchanged since `5cf82b87e`** |
| **Architecture** (`14`) | 401 tests; the same 72 database-connection errors as the baseline, the identical set; guard failures: 0 |
| **Hash after the commit** (`15`, P3a-6) | `tested-diff-hash-committed.sh 4c1044dd7 5cf82b87e` reproduces `f0a640d4…021932` |
| **Commands and labels** (`16`, P3a-7) | the exact commands behind `03` and `06`, and `07`'s label corrected |

## 10. Pitfalls
- **Do not return or accept negative days**, and do not "extend" the range silently. Years outside 1 … 9999 are refused on purpose (D-375).
- **Do not add `DateTime` to `GovernanceDays` "for safety".** The purity test forbids it, and the oracle belongs in tests only.
- **Do not add a convenience method elsewhere** (for example on `Day`) that recomputes dates. Call `GovernanceDays`.

## 11. Out of scope (each needs its own go)
- **P2:** the Organisation calendar store, IANA zone rules, the database clock, Organisation's published `today()`.
- **P3b:** Governance's `OrganisationDays` port and the two-phase `UnitsAsAt` (D-420).
- **Not authorised:** migrations, provider wiring, `CalendarAuthority` (D-376, D-416), the manifest (PBDIGIT-414).

**Traceability:** D-294 · D-356 · D-375 · D-412 · D-415 · D-420 · D-421 (plan Rev 2.3 accepted) · plan `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md` §3 P3a, §5 I-1/I-2, §7 P3a · PBDIGIT-416.
