# 46. B0: checking that C2 reports attested memberships correctly (GB-5 / MEM-12, Membership side only)

**Story:** PBDIGIT-429 · **Status:** implemented on branch `membership/pbdigit429-b0-c2-attested-evidence`. The independent review (`docs/publicdigit/architecture/reviews/2026-11-29-pbdigit429-b0-independent-review.md`) gave **APPROVE WITH CHANGES**. This guide was corrected for its findings F-1 to F-5. **It awaits the Principal's acceptance.** It is not accepted. · **Plan:** `docs/plans/20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md` (Rev 3, approved by D-450; D-451 lets it run before S-5).

## Purpose
The newsletter (S-7) will send only to members in good standing. Standing reaches a newsletter **only through Organisation**:

- CR-02:37 (ARB, D-161): *"Communication and Deliberation receive standing through Organisation, never from Membership directly"*;
- M-TDD-01 rev 4 :76–77 (D-210).

Membership's whole part is to state its own facts through its published reads: C1 `MembershipCoverageResolved` and C2 `CoverageKnownAt`.

Members first enter the ledger through **S-4 `RecordAttestedMembership`** (guide 45). Before B0, no test read C2 over a membership recorded that way. B0 adds that evidence.

**This step adds tests only. There is no production change.**

**Boundary (B-2):** B0 is evidence for the **Membership-side contribution relevant to A-9 only**. **It does not satisfy A-9.** The consumer side is outside this step:

- Organisation's K-4 `MembersOfScopeAsAt`;
- then Communication.

## Where it fits
| Layer | Element | Role in B0 |
|---|---|---|
| Application (published) | `CoverageKnownAt::byPersonRefs` / `byMembershipIds` | the read under test, unchanged |
| Domain | `ResolvedMember::coverage()`, `inForceIntervals()`; `Admit` | where the facts come from, unchanged |
| Infrastructure | `PostgresMemberRepository`, `LedgerClockCloserBoundary`, the routed adapters, `RegistryRoutedLedgerSource` | the real persistence and the routing gate, unchanged |
| Tests | `tests/Feature/Contexts/Membership/Organisational/AttestedMembershipStandingThroughC2Test.php` | T-1, T-2, T-3, T-7 (new) |
| Tests | `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php` | T-4, T-5 (added; nothing else in the file changed) |
| Tests (architecture) | `tests/Architecture/MembershipLedgerIsolationTest.php` | T-6: run **unchanged** |

## What each test pins
All dates are Membership day ordinals (days since 1970-01-01):

- effective date `e` = 20 000 (2024-10-04);
- term end `u` = 20 365 (2025-10-04);
- reference date 20 005;
- recording date 20 010.

Instants are scripted ledger-clock readings in µs. Rows are recorded through `RecordAttestedMembershipHandler` with `FakeAuthority`, which answers Authorised.

| # | Test | Asserts |
|---|---|---|
| T-1 | `test_t1_an_attested_member_with_a_term_is_stated_with_its_facts_as_known_at_tau` | At τ = 2 000 the item has:<br>• `personRef P1`, `membershipId null`, `seq 1`;<br>• `coverage [[2024-10-04, null)]` (a lapse stays inside coverage);<br>• `inForce [[2024-10-04, 2025-10-04)]`;<br>• `suspended []`.<br>At τ = 50, before the recording instant 100, the item has `seq 0` and nothing in it. |
| T-2 | `test_t2_a_row_with_no_term_recorded_is_covered_but_never_in_force_d390` | `coverage [[2024-10-04, null)]` and **`inForce []`**: "no term recorded" is lapsed (`Admit.php`:10–11; D-390, D-346).<br>**Had it come out in force, B0 would have stopped (plan R-1). It did not.** |
| T-3 | `test_t3_already_recorded_and_held_rows_change_nothing_c2_states_d388_d440` | The identical row gives `membership_already_recorded`; a different term gives `membership_held_different_facts`. Neither reads the clock.<br>C2 afterwards equals C2 before (`assertEquals` on the whole item). |
| T-4 | `test_pbdigit429_t4_attested_memberships_of_two_organisations_never_cross` | Organisations A and B are both routed, with different terms (to 2025-10-04 and 2025-01-12). In each organisation:<br>• its own holder shows its own term;<br>• the other organisation's holder is an empty `seq 0` item;<br>• asking for the other organisation is `CROSS_ORGANISATION`.<br>This holds in both directions. |
| T-5 | `test_pbdigit429_t5_an_organisation_holding_attested_facts_is_refused_when_not_a_routed_ledger` | A with attested facts is answered while it is routed.<br>After `markMigrationFailed` it gets `SOURCE_NOT_LEDGER`.<br>With the registry table renamed, the call raises `QueryException`: never a refusal, never "not a member" (K-5). |
| T-6 | `MembershipLedgerIsolationTest`, unchanged | No code outside `app/Contexts/Membership/`, under `app`, `routes`, `config` or `database`, names a Membership `Organisational` type (C2's included) or an `org_membership*` table. **So no second reader or authority of Membership facts exists today.**<br>It does not scan `tests/`. It cannot see a context re-deriving "in force" from data it obtained legitimately. |
| T-7 | `test_t7_c2_over_attested_memberships_writes_no_fact_and_no_c1_event` | The counts of `org_membership_facts` and of `MembershipCoverageResolved` outbox rows are `[1, 1]` before three C2 calls and `[1, 1]` after them. The three calls are all **non-routed**: τ now, τ before the recording, and an unknown holder. **This is narrower than plan Rev 3 §6** (see "Deviation" below). |

## Why characterisation tests, and how their RED was shown
The code under test already existed, so the tests passed at once. Each one's ability to fail was shown by a **planted fault** in production code. Each fault was applied in the worktree, the test was run, it failed, and the file was restored with `git checkout -- <file>`. **No fault was committed.**

| Fault | Planted in | Caught by |
|---|---|---|
| F-T1: C2 ignores τ (`knownAt(Instant::of(PHP_INT_MAX))`) | `CoverageKnownAt::item` | T-1, "not yet known at τ₀" |
| F-T2: a missing term read as open-ended (`inForceIntervals()` returns `coverage()`) | `ResolvedMember` | T-2 |
| F-T3: `attestedCorrespondence` returns null, so the already-recorded / held check is skipped | `Member` | T-3, at the refusal-reason assertion (`:150`). **No append happened.** The handler fell through to a different refusal, `overlapping_membership_periods`, instead of `membership_already_recorded` (`ev-fault-t3/suite.txt`). The plan's named fault, "a handler that appends on 'already recorded'", was **not exercised**, and the C2-equality assertion (`:154`) was **never shown to fail**. If a real append happened, it would read the ledger clock while `record()` has scripted no reading, so the test would fail through the clock harness, not through the C2 comparison. That is reasoning, not demonstration. |
| F-T4: no organisation check | `CoverageKnownAt::answer` | T-4, at the `CROSS_ORGANISATION` assertion ("B asked while routed to A"). The actual refusal was **`SOURCE_NOT_LEDGER`**, because a second layer, the routed ledger source, refused (`ev-fault-t4/suite.txt`). F-T4 targets the organisation check. It is **not** the plan's named fault ("a repository bound to one fixed connection"). |
| F-T5: every organisation is a ledger (`isLedger` returns true) | `RegistryRoutedLedgerSource` | T-5, "no longer a registry-routed ledger" |
| F-T7: C2 writes a `MembershipCoverageResolved` outbox row | `LedgerClockCloserBoundary::closeOrRead` | T-7, "C2 is read-only" |
| (T-6) | the test's own planted-fault case `test_the_scanner_detects_…` | T-6 |

The evidence folders contain test output only, not the planted diffs. The run `ev-fault-t2` is invalid: the edit had not applied, and it passed. The T-2 fault evidence is `ev-fault-t2b`.

### What each claim rests on (after the independent review, F-1 and F-3)
| Claim | Demonstrated by execution and a planted fault | Supported by code inspection and reasoning only | Not independently demonstrated |
|---|---|---|---|
| T-3: an identical or different row is refused with its own reason | yes (F-T3, caught at the refusal reason) | — | — |
| T-3: such a row changes nothing C2 states | the GREEN run asserts it | a real append would hit the empty scripted readings | **the C2-equality assertion was never shown to fail** |
| T-4: asking for another organisation is refused | partly. The GREEN run asserts `CROSS_ORGANISATION`. With F-T4 the test failed, but the call was still refused by a second layer (`SOURCE_NOT_LEDGER`). | the organisation check comes first in `CoverageKnownAt::answer` (:68–71) | **that the refusal is still `CROSS_ORGANISATION` when the second layer is also absent** |
| T-4: each organisation reads only its own database (own term, other holder empty) | the GREEN run asserts it, with different terms per organisation | a repository bound to the wrong database would show the other term or a non-empty item, and the own-term assertion (`MembershipThroughRoutingTest.php`:654) would fail | **no planted fault** ("a repository bound to one fixed connection" was not planted) |
| T-5: a non-ledger organisation is refused `SOURCE_NOT_LEDGER` | yes (F-T5) | — | — |
| T-5: an unreadable registry raises (never a refusal, never "not a member") | the GREEN run asserts the `QueryException` | a swallowed error would give a refusal or a completed answer, and either reaches `$this->fail` | **no planted fault** |

### Deviation: T-7 is narrower than plan Rev 3 §6 (F-2)
**What the plan says:** plan Rev 3 §6 T-7 counts facts and `MembershipCoverageResolved` outbox rows *"before and after the C2 calls of T-1…T-4"*.

**What T-7 verified:** it is a stand-alone test. Around three **non-routed** C2 calls on the isolated default connection (τ now, τ before the recording, an unknown holder), the fact count and the `MembershipCoverageResolved` outbox count do not change. F-T7 showed that the check can fail.

**What T-7 did not verify:** read-only behaviour of the **routed** C2 path with the production bindings, as used in T-4 and T-5. No before/after count surrounds those calls.

**Status:** this is a verification-scope deviation from the approved plan. It is recorded here for the Principal. It is not repaired in B0: no test was broadened or added. Extending the counts to the routed calls would need a later authorised slice.

## How to run (database isolation is mandatory)
Run the PostgreSQL tests **only** through the throwaway-cluster harness. Never use the default `phpunit.xml`: its bootstrap targets `nrna_test`, and `Tests\TestCase` resets with migrate:fresh.

```bash
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
MEMBERSHIP_PG_EVIDENCE_DIR=<new dir> \
bash scripts/testing/membership-pg.sh --filter 'AttestedMembershipStandingThroughC2Test|pbdigit429'
```

**Why this is isolated** (verified for PBDIGIT-429 before the first run):

- `scripts/testing/membership-pg.sh` starts a podman container:
  - pinned by digest, listening on 127.0.0.1 at a random port, with a random password that is never printed;
  - the only database is `membership_pg_isolated`, with `platform_pg_*` for routing;
  - it refuses a cached configuration or `APP_CONFIG_CACHE`;
  - it records the cluster's `system_identifier`;
  - it exports `MEMBERSHIP_PG_*` itself;
  - it runs `phpunit.membership-pg.xml`, which sets no `DB_*`.
- `tests/bootstrap-membership-pg.php`:26–35 refuses, with exit 1, unless all of these hold:
  - the name is well formed and exactly `membership_pg_isolated`;
  - the credentials come only from `MEMBERSHIP_PG_DB_*`;
  - the configuration is not cached;
  - a raw PDO connection reports the captured `system_identifier` and `current_database()`.

  Only then does it pin every connection (:38).
- `MembershipPostgresTestCase::setUpTraits` (via `MembershipPgIsolatedDatabase::confinedConnections`) removes the unconfined PostgreSQL connections, for example `testing` → `nrna_test`. It checks that every remaining one targets the approved database, and checks the live connection again, all **before** RefreshDatabase runs.
- **The refusal path was observed.** The same configuration without the harness gives:

  ```
  PBDIGIT-324 Membership PostgreSQL guard: REFUSED [missing] MEMBERSHIP_PG_TEST_DB is not set.
  ```

  It exits 1, and no test runs.
- **Note:** `MEMBERSHIP_PG_DB_*`, `_TEST_DB` and `_SYSTEM_ID` are **absent from the shell by design**. The harness creates them for each run. The only input the caller supplies is `MEMBERSHIP_PG_IMAGE`, the digest recorded in earlier Membership evidence.

T-6 and the other static architecture tests do not touch a database (`PHPUnit\Framework\TestCase`):

```bash
vendor/bin/phpunit -c phpunit.xml tests/Architecture/MembershipLedgerIsolationTest.php
```

## Pitfalls
- **Readings are exact.** The handler reads the ledger clock once per append and never on a refusal. C2 reads it once, in the closer. `record()` asserts that every scripted reading was used. A wrong path therefore fails the test; it cannot borrow the next reading.
- **`byPersonRefs` with an unknown holder is an empty item (`seq 0`), not a refusal.** **A refusal is never "not a member"** (K-5).
- **Do not read these tests as an audience.** B0 does not filter by "in force and not suspended" at a date. That is the consumer's job (`StandingRequirement`, D-161), at the organisation-local date of τ, in K-4 and S-7. Neither is part of B0.
- **A future consumer of C2 will collide with `MembershipLedgerIsolationTest`.** The guard forbids C2's PublishedLanguage namespace outside Membership. That is an architecture decision for K-4's plan (plan F-2, R-2). **Do not weaken the guard here.**

## Testing evidence
The run evidence is in `docs/eks/evaluation/20261129-eks-108-pbdigit429-b0-evidence/`, on the main line. Its placement is PENDING, per its README. The independent review is `docs/publicdigit/architecture/reviews/2026-11-29-pbdigit429-b0-independent-review.md` (APPROVE WITH CHANGES).

- the green run (6 tests, 63 assertions; exit 0) and the six planted-fault runs (each exit 1 on the named test; see the fault table above for what each actually exercised);
- T-6 green (2 tests);
- the database-free architecture tests (56 files, `ArchitectureRatchetTest` included) green;
- the Membership and Platform PostgreSQL regression on the isolated cluster: 428 tests, 15 failures. The **identical 15 failures** appear at the base commit `9a04e0cf9` (422 tests), in timing, organisation-entry HTTP, outage and routing tests that B0 does not change. **No new failure.** The six new tests pass.
  - **Assertion counts differ.** The B0 run made 18 285 assertions over 428 tests; the base run made 18 288 over 422. The six new tests add 63, so the older tests made about 66 fewer assertions on the B0 run.
  - **That difference is observed but unexplained.** The repository evidence does not establish its cause. The no-new-failure conclusion rests on the identical failure set, not on the assertion counts.

**Traceability:**
- PBDIGIT-429; plan Rev 3 §6 (T-1…T-7); D-450 (B-1, B-2); D-451;
- CR-02:37 (D-161); M-TDD-01 rev 4 :76–77 (D-210); C1/C2 specification :120, :126–127 (D-162);
- D-388, D-390, D-440 (1), D-441; D-160, D-219 (1); master plan A-9 (MP:35; Membership-side contribution only).
