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

## Pitfalls

- Reading MI-15f's original text ("the exception applies to no other fact") literally. Since D-270 there are two exceptions.
- Treating "accepted" as "deployable".

**Administrator instructions:** none. D-287 authorises no deployment or configuration.

**Traceability:** D-287 · D-270 · D-205 · D-246 · D-273 · PBDIGIT-354 · PBDIGIT-385 · acceptance package `docs/publicdigit/membership/reviews/2026-11-17-membership-s2-acceptance-package.md`.
