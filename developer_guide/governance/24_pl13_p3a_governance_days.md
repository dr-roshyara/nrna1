# 24 — PL-13 P3a: `GovernanceDays`, the one conversion between a calendar date and a Governance Day

**Status:** implemented and committed in worktree branch `governance/pl13-p3a-governance-days` (2026-11-27).
**Independent review pending · Principal acceptance pending · merge NOT authorised.** Story PBDIGIT-416, gate GB-3.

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
| `tests/Architecture/GovernanceDayConversionGuardTest.php` | invariant I-2: no second conversion in `app/` (5 tests, including the self-test) |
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
`GovernanceDayConversionGuardTest` reads every `app/**/*.php` file as **PHP tokens**. Comments are ignored, so documentation may mention the number. It fails if, outside `GovernanceDays`, it finds:
- the integer `719162` in any spelling (`719_162`, `-719_162`);
- a call to `gregoriantojd`, `cal_to_jd` or any `jdto…` function, plain or fully qualified.

**Allowlist, with reasons:** Membership's `Infrastructure/Organisational/DateOrdinal.php` and `Application/Organisational/Ports/StorableValidTime.php`. They hold Membership's 1970-based representation (`StorableValidTime::FIRST = -719_162` is Membership's storage bound), not a Governance Day.
- **Allowlist health check:** the guard also checks that the canonical file and every allowlisted file exist, so the guard cannot go stale silently.
- **Self-tests:** fixtures prove the guard detects each forbidden form, and ignores comments and look-alike numbers (7191620, 71916).
- **Blind spots (left to review):** an offset computed at runtime (719161 + 1), a conversion done with date-object arithmetic, reflection, `eval`, or dynamically built function names.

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

## 10. Pitfalls
- **Do not return or accept negative days**, and do not "extend" the range silently. Years outside 1 … 9999 are refused on purpose (D-375).
- **Do not add `DateTime` to `GovernanceDays` "for safety".** The purity test forbids it, and the oracle belongs in tests only.
- **Do not add a convenience method elsewhere** (for example on `Day`) that recomputes dates. Call `GovernanceDays`.

## 11. Out of scope (each needs its own go)
- **P2:** the Organisation calendar store, IANA zone rules, the database clock, Organisation's published `today()`.
- **P3b:** Governance's `OrganisationDays` port and the two-phase `UnitsAsAt` (D-420).
- **Not authorised:** migrations, provider wiring, `CalendarAuthority` (D-376, D-416), the manifest (PBDIGIT-414).

**Traceability:** D-294 · D-356 · D-375 · D-412 · D-415 · D-420 · D-421 (plan Rev 2.3 accepted) · plan `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md` §3 P3a, §5 I-1/I-2, §7 P3a · PBDIGIT-416.
