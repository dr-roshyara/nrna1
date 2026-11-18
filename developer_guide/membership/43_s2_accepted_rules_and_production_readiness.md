# 43. Membership S2 is accepted, but not production-ready: what the acceptance means for developers (D-287)

**Purpose:** explain what the Principal accepted on 2026-11-18 (D-287), and what it does *not* allow. No code changed in this step.

**Where it fits:** Membership, organisation database. Covers the S2 lifecycle (guides 25–42).

## The accepted rules

| Rule | Where it is enforced | Proof |
|---|---|---|
| A fact never takes effect after its decision date, **except exactly two** (D-205 as amended by D-270; MI-15f as aligned by D-287): (a) the executed scheduled resignation; (b) the executed held Governance exclusion | `Member::decideScheduledResignationEnd`, `Member::decideHeldExclusionEnd`; every other `decide*` refuses | `ScheduledResignationTest` (`test_mi1_mi15f_…`), `HeldExclusionTest` (`test_d270_…`, `test_d205_every_ordinary_end_still_refuses_…`) |
| An all-or-none group renewal holds **at most 200 members** in release 1. A larger group must be split. **Ungrouped renewals have no cap.** | `ApplyPushedPart::MAX_GROUP_SIZE = 200` | **`PostgresGroupSizeBoundTest`: the REAL constant.** 201 are refused as `group-too-large` and write nothing (no renewal fact, no group marker, one `inapplicable` outcome); 200 are applied in one transaction (1.273 s, 2026-11-18). Also `ApplyPushedPartTest` (unit level, injected bound of 1). *Corrected 2026-11-18: this row first said only the injected bound was tested; that was wrong.* |

**Do not:**
- add a third exception without a new Principal decision;
- change `MAX_GROUP_SIZE` without a new Principal decision. The 0.98 s measurement for 200 members is in guide 42.

## Accepted is not production-ready

D-287 recognises the implementation. It **does not**:
- authorise a production migration (PBDIGIT-359 and the baseline signature G1-4 are separate);
- wire the executors (they wait for the Organisation calendar, D-239);
- give a Governance producer (S3).

The open proof obligations P-O-1 … P-O-5 are tracked in **PBDIGIT-385**. Do not mark them done as a side effect of other work.

## Testing

Re-run on 2026-11-18 (no code change):
- `ScheduledResignationTest`: 21 OK;
- `HeldExclusionTest`: 7 OK;
- `ApplyPushedPartTest`: 46 OK.

**Proof work after acceptance (2026-11-18):**
- **Rule-to-test map (P-O-1):** `docs/publicdigit/membership/reviews/2026-11-18-p-o-1-d177-section12-traceability.md`. 13 of 18 sub-rows proven; three small test gaps are named there.
- **Full mutation run (P-O-4):** findings in the same document §4. Covered:
  - the Domain and Application layers of `…/Organisational/`;
  - the database-free unit tests.

  PostgreSQL-only proofs, such as the real 200 cap and the races, are not in that run.

**How to run the mutation testing yourself.** The scratch configuration is described in the traceability §4.
1. Generate coverage with pcov:

   ```bash
   php -d pcov.enabled=1 vendor/bin/phpunit -c <cfg> --coverage-xml=<dir>/coverage-xml --log-junit=<dir>/junit.xml
   ```

2. Run Infection on that coverage:

   ```bash
   php vendor/infection/infection/bin/infection --configuration=<cfg>.json5 --coverage=<dir> --skip-initial-tests --threads=8
   ```

**Use a timeout of 400 s:** the exhaustive and property tests that cover `Member` and `Resolution` take more than 60 s.

**Result on 2026-11-18:** run 2 complete in 762 s; MSI 86 %. The configuration files and results are in `docs/publicdigit/membership/evidence/2026-11-18-pbdigit385-p-o-4-mutation/`. The gaps it found are in PBDIGIT-388.

## PBDIGIT-388: tests for implemented rules (2026-11-18, D-292)

Test-only. **No production code changed.** Each test was first shown **RED against a deliberate mutant** of the line it protects (reverted at once; `git diff -- app/` empty afterwards), then GREEN on the unchanged code.

| # | Rule | Test | Mutant that made it RED |
|---|---|---|---|
| T-1 | a renewal group naming one person twice is refused; nothing written | `ApplyPushedPartTest::test_pbdigit388_t1_…` | duplicate check disabled |
| T-2 | an annulment naming one record twice is refused (`target-n:duplicate-record`) | `ApplyPushedPartTest::test_pbdigit388_t2_…` (the duplicate is planted behind the receipt port) | duplicate check disabled |
| T-3 | a group of exactly the bound is applied (unit level) | `ApplyPushedPartTest::test_pbdigit388_t3_…` | `>` → `>=` |
| T-4 | a stored log out of seq order, or with decreasing `recordedAt`, is refused | `MemberLogValidationTest::test_pbdigit388_t4_…` (×2) | constructor check loop emptied |
| T-5 | a stored Correct of a Suspend is refused (D-241) | `MemberLogValidationTest::test_pbdigit388_t5_…` | `instanceof Suspend` → `false` |
| T-6 | the kernel refuses infinite effective or decision dates itself | `KernelFiniteDatesTest` (4 methods × 2 dates) | guard body disabled |
| T-7 | adjacency holds both ways, and is false with a gap | `IntervalAlgebraTest::test_adjacent_intervals_are_disjoint_not_overlapping` | each `||` operand negated (two mutants) |
| T-8 | a failing authority check surfaces and records nothing | `AuthorityContractTest::test_pbdigit388_t8_…` | failure caught and turned into `NotAuthorised` |
| T-9 | `evaluatedFor` (a date) and `checkedAt` (an instant) stay distinct | `AuthorityContractTest::test_the_basis_is_recorded_on_the_fact` | `checkedAt` set from `evaluatedFor` |
| T-10 | `Payment` is forbidden vocabulary in Membership | `MembershipSlice1aBoundaryTest::test_pbdigit388_t10_…` | the pattern before `Payment` was added |
| T-11 | traceable names | rename to `test_row20_…`; `test_d177_3_…` moved to `MembershipCommandHandlersTest` | — (assertions unchanged) |

**Mutation re-run (run 3), same scope:**
- 1,695 killed (was 1,683), 197 escaped (was 206), 63 not covered (was 66), 0 newly escaped.
- All targeted mutants are killed except 2 equivalent `TrueValue` mutants on `isset()`-only maps.
- Evidence: `docs/publicdigit/membership/evidence/2026-11-18-pbdigit388-mutation-rerun/`.

**Scope limits that stay:**
- P-O-4 covers Domain and Application with the database-free tests; the PostgreSQL proofs are separate obligations.
- 5c (attested import) is kernel-only until an import use case exists.
- 12c is P-O-2 (forum and newsletter consumers).

**Pitfall found while writing T-8:** PHPUnit's own `fail()` throws an exception that extends `RuntimeException`. A `try { …; $this->fail(); } catch (\RuntimeException)` therefore swallows the failure. Capture the exception into a variable and assert after the `try`.

**How to run:**

```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php --filter pbdigit388 tests/Unit/Contexts/Membership
```

That runs the 7 tests named `pbdigit388`, which cover T-1 … T-5 and T-8. T-6, T-7 and T-9 live in tests with other names:

```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Membership/Domain/Organisational/KernelFiniteDatesTest.php
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php --filter 'test_adjacent_intervals_are_disjoint_not_overlapping|test_the_basis_is_recorded_on_the_fact' tests/Unit/Contexts/Membership
```

T-10 is an architecture test: `tests/Architecture/MembershipSlice1aBoundaryTest.php`.

## Pitfalls

- Reading MI-15f's original text ("the exception applies to no other fact") literally. Since D-270 there are two exceptions.
- Treating "accepted" as "deployable".

**Administrator instructions:** none. D-287 authorises no deployment or configuration.

**Traceability:** D-287 · D-270 · D-205 · D-246 · D-273 · PBDIGIT-354 · PBDIGIT-385 · acceptance package `docs/publicdigit/membership/reviews/2026-11-17-membership-s2-acceptance-package.md`.
