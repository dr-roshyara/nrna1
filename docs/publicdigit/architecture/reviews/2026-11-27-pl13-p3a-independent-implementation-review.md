# PL-13 P3a: independent implementation review (saved verbatim)

| | |
|---|---|
| **Status** | **A REVIEW. It decides nothing, accepts nothing and authorises nothing.** P3a stays: review done, Principal acceptance pending, merge NOT authorised |
| **Reviewed** | commit `5cf82b87e` on branch `governance/pl13-p3a-governance-days` (base `4c1044dd7`), worktree `../nrna1-pl13-p3a`; story PBDIGIT-416 |
| **Reviewer** | a fresh, independent, read-only subagent commissioned by Session A on 2026-11-27, with the worktree and a written brief only, and without Session A's reasoning. It edited nothing; it ran one-off `php -r` checks and the database-free unit tests |
| **Session A's spot-check** | confirmed: P3a-5 (plan §1 line 6 still says no slice is started; DEVELOPMENT-STATUS lines 147–148 hold two superseded unchecked boxes); P3a-3 (`(int) "719162"` produces 0 guard violations). The other facts were not separately re-verified |
| **Placement** | saved under `docs/publicdigit/architecture/reviews/`, not in the evidence folder, so that the committed evidence `SHA256SUMS` stays valid |

---

# PL-13 P3a review: `GovernanceDays` (commit 5cf82b87e, base 4c1044dd7)

**Verdict: ACCEPT WITH CHANGES.** I found no blocker and no major finding. The conversion is correct for every day in 0001-01-01 … 9999-12-31. The findings below are minor or nit: three are guard-coverage gaps and the rest are documentation and evidence fixes. They can be fixed before merge or in a small follow-up.

## Verified facts (what I ran)

**Correctness, checked exhaustively.** A one-off `php -r` script (nothing saved in the repo) walked every day from 0001-01-01 to 9999-12-31 with `DateTimeImmutable` (UTC, +P1D). For each day it checked `dayOf(y,m,d) === i` and `dateOf(i) === [y,m,d]`.
- 0 mismatches over all 3 652 059 days. The oracle's last date was 9999-12-31, so `LAST_DAY = 3652058` is right.
- `dayOf(1970,1,1) = 719162` and `dayOf(1,1,1) = 0`, both asserted by the tests and covered by the sweep.

**Validation, checked against `checkdate`.** I tested years 1, 4, 100, 200, 300, 400, 1582, 1700, 1800, 1900, 2000, 2023, 2024, 2100, 2400, 9996 and 9999, with months 0–13 and days 0–32: 0 mismatches. No date is normalised.

**Range refusals.** `dateOf(-1)`, `dateOf(3652059)`, `dateOf(PHP_INT_MAX)` and `dateOf(PHP_INT_MIN)` are refused. So are `dayOf(0,1,1)`, `dayOf(10000,1,1)` and `dayOf(PHP_INT_MAX,1,1)`. All throw `InvalidArgumentException`.

**Tests (no configuration file, no database):**

| Run | Result |
|---|---|
| `GovernanceDaysTest` | OK, 27 tests, 11 460 assertions |
| `GovernanceDayConversionGuardTest` | OK, 5 tests, 13 assertions |
| `GovernanceOrganisationalPurityTest` | OK, 5 tests |
| Governance Application/Organisational | OK, 192 tests |
| Governance Domain | OK, 386 tests |
| Governance Infrastructure/Organisational | OK, 43 tests |

The three Governance suites total 621 tests, which matches `06`.

**Scope.**
- The only `app/` file changed is `GovernanceDays.php`. The Governance Domain is untouched.
- No migrations, providers, manifest, `bootstrap/` or ratchet baseline changes.
- The purity test does scan `Application/Organisational/**`, so `DateTime` is excluded from `GovernanceDays`.
- `Day::of()` and `Day::ordinal()` exist, so the guide's §6 example is real code.

**Evidence.**
- `sha256sum -c SHA256SUMS`: all 12 files OK.
- I rebuilt the tested-diff stream from the committed blobs (`git show 5cf82b87e:<file>` for the 3 added files, sorted, with `=== path` headers). It gives `f0a640d4…021932`, the same hash as `08`.
- The numbers agree across files: GREEN `37/11479` is 32 P3a tests plus the 5 purity tests; the restored run is 32/11473; the planted fault fails 13 of 27 tests, including plan items 1, 2 and 5.

**Guard probes** (calling `violations()` directly):

| Input | Flagged? |
|---|---|
| `GREGORIANTOJD(...)` (uppercase) | yes |
| `Foo\gregoriantojd(...)` (qualified name) | yes |
| `use function gregoriantojd as g` | yes |
| `$o->jdtoken()` | yes (a false positive) |
| `"719162"` inside a string or heredoc | no |
| `719162.0`, `0xAF93A` | no |
| `cal_from_jd`, `unixtojd` | no |
| `DateOrdinal.php` | 0 violations |
| `GovernanceDays.php` | 0 violations |

**Personal paths.** None in the committed files; the evidence redacts them as `<worktree>`. The worktree still has an uncommitted `bootstrap/cache/services.php` change. It was not committed and is not part of the slice.

## Judgments
- **Plan §7 P3a items 1–8 are all met.** There are additional consecutive-day tests and boundary windows around 1900, 2000, 2100, 2400 and 9999.
- **The oracle is independent of the production code** (PHP date arithmetic, used in the tests only), and it is used both ways.
- **The faults you named would be caught:**
  - a wrong 100/400 leap rule, by the 1900-02-29 refusal and the 1899-12 … 1900-03 window;
  - an off-by-one at month ends, by the oracle cases and the consecutive-day tests;
  - wrong era handling, by the 2399/2400 window and the stride-997 sweep;
  - day 3652059, by its own test.
- **The RED-phase allowlist correction (`02`) was legitimate.** The plan names `StorableValidTime` without a path. The fix was made before any production code existed, the reason is unchanged, and the re-run shows only the expected "canonical file missing" failure.
- **D-415 placement is honoured.** The code is pure integer arithmetic and does not use the calendar extension.

## Findings

**P3a-1 · MINOR · `tests/Architecture/GovernanceDayConversionGuardTest.php:63`: the canonical file is exempt, so calendar-extension use in `GovernanceDays` itself is not enforced**
- D-415 and plan §3 P3a require "no `calendar` extension" in `GovernanceDays`. The purity test's `FORBIDDEN` patterns do not cover `gregoriantojd` or `jdto*`, and the guard skips the canonical file.
- `GovernanceDays.php` has 0 violations today, so the exemption is not needed.
- **Fix:** scan the canonical file too (drop it from the skip). Or add an explicit assertion that `violations(GovernanceDays.php) === []`.

**P3a-2 · MINOR · `tests/Architecture/GovernanceDayConversionGuardTest.php:27-30,74-80`: the allowlist covers more than it needs, and the "stale" check only checks that files exist**
- `DateOrdinal.php` contains no forbidden token, yet it is allowlisted. A Governance-Day offset added there later would go undetected.
- The plan does prescribe the allowlist, but its intent is "no stale exemption".
- **Fix:** also assert that every allowlisted file still produces at least one violation. Or drop `DateOrdinal` from the guard and note in the plan or a decision that it needs no exemption today.

**P3a-3 · MINOR · `tests/Architecture/GovernanceDayConversionGuardTest.php:19-21,40-47` and guide §7: the stated blind spots are incomplete**
- The offset is missed when written as a string literal (`(int) "719162"`, heredoc), a float (`719162.0`) or hex/octal.
- `cal_from_jd`, `unixtojd`, `juliantojd` and the other `*tojd` functions are not detected. That is outside the plan's list, but they are the same kind of conversion.
- **Fix:** either detect `T_CONSTANT_ENCAPSED_STRING`, `T_ENCAPSED_AND_WHITESPACE` and `T_DNUMBER` whose normalised value is 719162, and widen the names to `cal_from_jd` and `/tojd$/`, or list these forms as blind spots in the test and the guide.

**P3a-4 · NIT · `tests/Architecture/GovernanceDayConversionGuardTest.php:45`: `str_starts_with($name, 'jdto')` catches unrelated identifiers**
- For example, a method `jdtoken()` or a constant `JDTOOL` is flagged. This is harmless today.
- **Fix:** match the real function set (`jdtogregorian|jdtojulian|jdtojewish|jdtofrench|jdtounix|jdtomonthname`…), or skip identifiers preceded by `->`, `::` or `function`.

**P3a-5 · MINOR · plan `docs/plans/20261127-1139-…-plan.md` §1 Status (line 6): this line is now stale**
- It still says "No slice (P3a, P2, P3b) is authorised, started or accepted". The new §13 entry records the P3a go and the implementation.
- Nearby in `docs/publicdigit/DEVELOPMENT-STATUS.md` (about lines 147–148), two unchecked boxes now contradict the checked lines above them: "Principal accepts or rejects the plan" and "Separate go per slice". These were already there before this commit.
- **Fix:** update §1 to "P3a: go given, implemented, review pending; P2 and P3b not authorised", and tick or remove the two superseded boxes.

**P3a-6 · NIT · `docs/publicdigit/governance/evidence/2026-11-27-pl13-p3a/tested-diff-hash.sh:3` and `08`: the hash recipe works only before the commit**
- After the commit there are no untracked files, so running the script gives a different hash. Reproduction is possible, and I did it, but the script does not say how.
- **Fix:** add a post-commit recipe to the evidence, for example: for each file in `git diff --name-only --diff-filter=A 4c1044dd7 5cf82b87e -- app tests | LC_ALL=en_US.UTF-8 sort`, write `=== $f` and then `git show 5cf82b87e:$f`, and pipe the whole stream to `sha256sum`. This requires that the tracked diff is empty, which `08` records.

**P3a-7 · NIT · evidence `03-green.txt`, `06-…`, `07-…`: missing commands and an unclear label**
- `03` and `06` do not record the command or paths that were run; for `03` you can only tell from the counts that the 37 tests include the purity test.
- In `07`, "New P3a guard in the suite: 0" does not say what is being counted.
- **Fix:** put the exact command at the top of each file, and relabel the `07` line, for example "P3a guard failures: 0".

## Statements stronger than the evidence
- None material. The guide, commit message, status files and backlog all say "review/acceptance pending; merge NOT authorised; P2/P3b NOT authorised". None claims acceptance.
- The only overreach is P3a-3: the guide's blind-spot list implies that the token scan covers more than it does.
