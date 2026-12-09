# 48. MEM-12 M-1: what C2's standing read is proven to do (refusal, isolation, read-only), Membership side only

**Story:** PBDIGIT-445 (slice M-1) · **Status:** implemented test-first on branch `membership/pbdigit445-m1-tests` (worktree `../nrna1-pbdigit445-m1`, base `d1726a8da`), under the Principal's GO for M-1 (2026-12-09). Independent review **ACCEPT WITH CONDITIONS** (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-m1-independent-review.md`); this guide corrected for M1R-1 and M1R-2 in fix-up M-1b; **M-1 accepted for development and test with named limits (D-537)**. **Merged locally into `election-flow-updated` (D-538, fast-forward to `78418c0c0`)**. · **Plans:** MEM-12 `docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md` Rev 2.4 (D-491) §9, §11, §12; in-force members `docs/plans/20261209-0832-in-force-members-k4-root-audience-plan.md` Rev 2.2 (D-536) §7. · **Evidence:** `docs/publicdigit/membership/evidence/2026-12-09-pbdigit445-m1/`.

## Purpose
Newsletter R1 and the root Forum will reach "the organisation's members on a given day" only through Organisation's K-4 (`MembersOfScopeAsAt`, slices K-4a.1/K-4a.2), which in turn asks Membership's published read **C2 `CoverageKnownAt`**. Before K-4 is built on C2, M-1 pins what C2 already guarantees, so K-4 can rely on it:

1. **A refused answer never means "no members"** (K-5). A consumer that reads the items of a refused answer fails loudly.
2. **Each organisation's database answers only for itself** (CLAUDE.md RULE 9; D-111, D-164), and the real routed organisation identity drives C2's cross-organisation check.
3. **An unreadable registry raises**; it is never a refusal and never "not a member".
4. **A C2 read writes nothing** of Membership's facts, memberships, commands or C1 events; the only permitted change is that the ledger's `closed_through` advances to the call's own clock reading.

These four properties evidence A-9's Membership half (MEM-12 §10) **in part**: criterion 1, criterion 3, and the **read-only part** of criterion 4. Criterion 4's "no second authority" (B0 T-6 and the PBDIGIT-398 guard), criterion 2 (cited existing tests) and criterion 5 (guide, review, acceptance) are not evidenced by these tests (M1R-2). **M-1 does not satisfy A-9**: the consumer half is K-4's (D-491: A-9's owner is MEM-12 + K-4).

**This slice adds tests only. There is no production change.** All tests are **characterisation tests** over existing code: they pass on the real code, and their sensitivity is shown by **planted faults** (temporary edits, never committed) that make each one fail at a named assertion.

## Where it fits
| Layer | Element | Role in M-1 |
|---|---|---|
| Application (published) | `CoverageKnownAt::byPersonRefs`, `CoverageKnownAtAnswer`, `CoverageKnownAtRefusal` | the read under test, unchanged |
| Infrastructure | `RoutedWorkingOrganisation`, `RegistryRoutedLedgerSource`, `RoutedLedgerBoundary` (→ `LedgerClockCloser`), `RoutedMemberRepository` | the four production bindings (`MembershipServiceProvider` :115–122), unchanged |
| Tests (unit) | `tests/Unit/Contexts/Membership/Application/Organisational/CoverageKnownAtAnswerTest.php` | **new**: M1-T4 |
| Tests (PostgreSQL, routed) | `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php` | **M1-T8 added at the end of the class**; B0 T-4 and T-5 unchanged, so their line anchors (`:653`, `:660`, `:692`) still hold |

## What each test pins
### M1-T4: a refusal is never "no members"
```php
$answer = CoverageKnownAtAnswer::refused($refusal, $closedThrough);
$this->assertFalse($answer->isComplete());
$this->expectException(\LogicException::class);
$this->expectExceptionMessage('a refusal is never "not a member"');
$answer->items();
```
- The data provider is built from `CoverageKnownAtRefusal::cases()`, with and without `closedThrough`: **six cases today**, and a refusal added later is covered automatically.
- A seventh test states the converse: only a **complete** answer may carry an empty list.

### B0 T-4 and T-5, reused unchanged; M1-T6 is a fault, not a test (option A, D-491)
- **B0 T-4** (`test_pbdigit429_t4_…`) already routes to each organisation, reads its own member (`:653`, `:654`), finds the other's holder empty (`:655`), and asks C2 for the other organisation (`:659`), asserting `CrossOrganisation` (`:660`).
- **B0 T-5** (`test_pbdigit429_t5_…`) renames the registry table and expects a `QueryException`; `:692` is the `fail` reached if C2 answers instead.
- MEM-12 adds no test for these. It requires each to be **shown to fail at its named assertion** under a planted fault (see "Planted faults").

### M1-T8: a routed C2 read writes nothing
`test_m1_t8_a_routed_c2_read_changes_no_membership_fact_and_only_advances_closed_through`:
- **Bindings:** asserts the four production bindings, then resolves C2 from the container. No double.
- **Data:** one attested member per organisation through S-4's handler (`recordAttested`, facts recorded at reading 100). Synthetic.
- **Non-vacuity:** each organisation has ≥ 1 row in `org_membership_facts` and ≥ 1 in `outbox_events` before the calls.
- **The unchanged set** (`M1_T8_UNCHANGED`): `org_memberships`, `org_membership_facts`, `org_membership_commands`, `org_membership_scheduled_resignations`, `org_membership_declaration_commands`, `org_membership_push_receipts`, `org_membership_push_groups`, `org_membership_push_receipt_facts`, `org_membership_held_parts`, `outbox_events`. Each digested as `count(*)` plus `md5(string_agg(t::text, ',' ORDER BY <primary key>))`; the primary key is read from `pg_index`, and a table without one fails the test rather than being skipped.
- **Where:** every digest on **that organisation's own routed connection** (the `Connection` that `routedTo` passes in).
- **Calls**, each with exactly one scripted clock reading, strictly increasing and above the facts' 100:

  | Reading | τ | Holder | Expected item |
  |---|---|---|---|
  | 1 000 | 1 000 ("now") | the member | `seq = 1`, in force `[2024-10-04, own term end)` |
  | 1 100 | 50 (before the facts) | the member | `seq = 0`, empty |
  | 1 200 | 1 200 | `P-UNKNOWN` | `seq = 0`, empty |

- **After each call:** the answer is complete, `closedThroughMicros()` equals the reading (the routed boundary closed on that organisation's database), `closed_through` (read through `InstantMicros::selectExpression`) equals the reading and was NULL or lower before, and **every other column** of the ledger-clock row is unchanged (`to_jsonb(t) - 'closed_through'`).
- **After all calls:** every table of the set has the same count and digest.
- **Validity (MEM-12 R-7):** true only while the closer uses `NoDueScheduledResignations`. Switching the closer to `ScheduledResignationExecutor` makes C2 append facts by design; that change must re-examine this test.

## Planted faults (temporary, never committed)
Each fault ran in **its own temporary detached worktree** (`d1726a8da` plus the two test files, byte-identical to the commit by SHA-256), never in the main tree or the M-1 worktree. Protocol: GREEN → SHA-256 → the edit (diff saved) → RED with the same filter → `git checkout -- <file>` → SHA-256 equal → GREEN.

| Fault | Temporary edit | RED at |
|---|---|---|
| M1-T4 | `CoverageKnownAtAnswer::items()` returns `[]` when refused | the `expectException` of each of the 6 refusal cases (6 failures, 0 errors; the 7th test passes) |
| B0 T-4 | `RoutedMemberRepository::findByHolder` opens organisation A's database when the routed organisation is not A (guarded for A, MEM-12 M23R-1) | `MembershipThroughRoutingTest.php:653`, B iteration only |
| M1-T6 | the organisation check in `CoverageKnownAt::answer` removed | `:660` (C2 returns `SourceNotLedger` instead of `CrossOrganisation`) |
| B0 T-5 | `RegistryRoutedLedgerSource::isLedger` catches the registry error and returns `false` | `:692` |
| M1-T8 | `findByHolder` also runs `UPDATE org_membership_facts SET recorded_at = recorded_at + 1 µs` | the unchanged-digest assertion for `org_membership_facts` (`:786`) |

**Result (evidence README §3):** every fault went RED at exactly its named assertion with 0 errors (M1-T4: 6 failures, one per refusal case; the others: 1 failure each), and each file was restored with an equal SHA-256 and GREEN afterwards. The regression shows no new failures beyond the known pre-existing set (README §2).

**About M1-T8's fault (corrected in M-1b, review M1R-1):** the fault changes the row on every call (`recorded_at + 1 µs`). That is a **robustness choice, not a necessity**. The first draft of this guide claimed the setup's own `findByHolder` call would fire an idempotent fault before the "before" digest and hide it. **That was wrong:** in `DecideAndAppend` the setup's `find()` runs before `create()` and `append()`, on a fresh database, so no fact row exists yet and an `UPDATE` touches nothing. An idempotent write would therefore first land during the first C2 call, after the snapshot, and the digest would catch it. No idempotent fault was run. The same wrong sentence survives in the comment of the saved fault diff (`faults/f5-m1t8/fault.diff.txt`), which is kept unchanged as evidence.

**Known limits of M1-T8 (review M1R-3 … M1R-6; D-537):** the unknown holder's empty item is checked by `seq` and `inForce` only (not `coverage`, `suspended`); `[$item] = $answer->items()` does not assert exactly one item; each organisation's digest brackets only its own calls, so a write by A's reads into B's database is not detected by M1-T8 (B0 T-4 covers read isolation); the R-7 validity condition is documented, not asserted. They do not weaken the evidenced properties above and are recorded for K-4a.2 or a later test slice.

**Why M1-T6 is a separate experiment from B0 T-4:** the two faults are in different files and never combined. Under M1-T6's fault the routing read is untouched, so `:653`–`:656` pass and only `:660` fails; under B0 T-4's fault the organisation check is intact, and the B iteration fails at `:653` before `:660` is reached.

## How to run
```bash
# unit (no database)
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Unit/Contexts/Membership/Application/Organisational/CoverageKnownAtAnswerTest.php

# PostgreSQL: only through the isolated harness (pinned digest; throwaway podman cluster on 127.0.0.1;
# tests/bootstrap-membership-pg.php refuses unless it sees that cluster's system_identifier and membership_pg_isolated)
MEMBERSHIP_PG_EVIDENCE_DIR=<dir> MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh --filter 'test_m1_t8|test_pbdigit429_t4|test_pbdigit429_t5' \
  tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php
```
Never run two harness invocations at once. A run with 0 tests executed is not evidence.

## Extending
- **A new refusal** in `CoverageKnownAtRefusal` is covered by M1-T4 automatically.
- **A new per-organisation Membership table** (MEM-12 R-6) must be added to `M1_T8_UNCHANGED`; otherwise a write to it would go unseen.
- **K-4a** builds on these guarantees and adds the consumer half (belonging, the INV-K inventories, the S4 succession contract). It does not change these tests.

## Pitfalls
- A RED anywhere other than the named assertion (setup, connection, an unexpected exception) **does not evidence the property** (MEM-12 S-6).
- The scripted clock throws on an unexpected reading (`MembershipThroughRoutingTest.php`:113): each C2 call takes exactly one reading.
- The closer silently writes nothing when a reading goes backwards (`LedgerClockCloser.php`:65); M1-T8 asserts `closed_through = reading` after every call, so such a no-op fails instead of passing.
- Never add M1-T8 above the existing B0 tests: the line anchors `:653`, `:660`, `:692` are cited by MEM-12, by this guide and by the evidence.

**Traceability:** PBDIGIT-445 · MEM-12 Rev 2.4 §9 (M1-T4, M1-T6 option A, M1-T8), §10 (A-9 Membership half), §11 (M-1), §12 (paths, R0) · D-491, D-490, D-536 · B0: PBDIGIT-429, guide 46 · K-5; CLAUDE.md RULE 9; D-111, D-164; R-7.
