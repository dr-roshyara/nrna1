# Membership S2 acceptance package (PBDIGIT-354), 2026-11-17

**Prepared by:** Claude (Session A). **For:** the Human Arb Chief (decision G1-1 in `2026-11-17-publicdigit-principal-decision-brief-r1.md`). Independent review: GPT-6.

**Principal decision (2026-11-18, D-287): ACCEPTED WITH CONDITIONS** for the defined implementation scope.
1. MI-15f is aligned with D-270 (§7 V-1).
2. The 200-member cap is accepted for release 1 (§7 V-2).
3. P-O-1 … P-O-5 stay open as tracked follow-up obligations (§6; PBDIGIT-385). They are not blockers.

**Not production-ready; no production migration authorised.**

*History:* "This package does not declare S2 accepted. S2 is implementation complete; acceptance is the Principal's decision." (2026-11-17, before D-287.)

**Code state:** branch `election-flow-updated`. S2-6c-2 and this package are committed together on the Principal's instruction "commit at the end of each step" (see §8).

## 1. Completed scope (plan `docs/plans/20261115-0510-release-1-build-slice-s2-membership-lifecycle-plan.md`, approved D-236)

| Step | Business capability | Guides | Commits |
|---|---|---|---|
| S2-1 | renew a membership; the admission-term rule | 25 | `b67f0e6bc`, `fcf0e859e` |
| S2-2 | suspend and restore a member's rights | 26 | `358e66b59`, `114aa6710` |
| S2-3 | resign now; record a death; authority contract | 27, 28 | `42afaab73`, `cc731ec8d` |
| S2-4 | scheduled resignation (D-205's first exception) | 29–33 | `d85fa0abe`, `0904e6e43`, `7aa09fd23`, `0b25d6643`, `84e13998c` |
| S2-5 | correct and void recorded facts, with authority | 34–36 | `747a2ad4e`, `fcf0e859e`, `9442f686c` |
| S2-6a | apply Governance's exclusions and annulments (push), with outcomes | 37, 38 | `94f1fd024`, `90356d580`, `c3ce3053d` |
| D-262 | annulment target `{personRef, factRef}` | 38 | `f06308575` |
| S2-6b | hold a future exclusion; cancel it; execute it on its date (D-205's second exception) | 40, 41 | `1693ef0ab`, `292947c0e` |
| S2-6c | renewal groups all or nothing; annulling a group as a whole | 42 | `4459a9e87`; **S2-6c-2 uncommitted** |

## 1a. Statuses, kept separate (review of 2026-11-17)

| Capability | Implemented | Tested with evidence | Independently reviewed | Principal-accepted | Production-authorised |
|---|---|---|---|---|---|
| S2-1 … S2-5 | yes | yes (evidence folders 2026-11-15 / 16) | no | **no** | **no** |
| S2-6a, D-262 | yes | yes | no | **no** | **no** |
| S2-6b (held exclusions) | yes | yes, including real-concurrency races | no | **no** | **no** (executor needs the Organisation calendar, D-239) |
| S2-6c (groups, D-273) | yes | yes, including races and mutants | no | **no** | **no** |

## 1b. Source files (S2-6, the push side; S2-1 … S2-5 in guides 25 … 36)

| Layer | Files |
|---|---|
| Domain | `app/Contexts/Membership/Domain/Organisational/Member.php` (`decideRenew`, `decideAnnul`, `decideScheduledResignationEnd`, `decideHeldExclusionEnd`) |
| Application | `…/Application/Organisational/Push/`: `ApplyPushedPart`, `PushedPart`, `PushedRenewalItem`, `PushedGroup`, `HeldPart`, `FactRef`, `PushOutcome`, `PushOutcomeStatus`, `PushReceipt`, `PushedPartAuthority`; `…/Ports/`: `GroupAppendPort`, `GroupAppendResult`, `GroupMarker`, `GroupMemberAppend`, `HeldPartStorePort`, `PushReceiptStorePort` |
| Infrastructure | `…/Infrastructure/Organisational/`: `PostgresGroupAppend`, `RoutedGroupAppend`, `PostgresHeldPartStore`, `RoutedHeldPartStore`, `HeldExclusionExecutor`, `ClosingStepExecutions`, `PostgresPushReceiptStore`, `PostgresMemberRepository` (`appendWithinGroup`, `appendWithinClose`); `…/Adapters/Governance/GovernanceMembershipPartPayload` (anti-corruption layer) |
| Migrations | central `2026_11_16_390000`, `410000`, `2026_11_17_420000`; organisation set `300900`, `301000`, `301100` (parity) |

## 1c. Ledger invariants and transactional guarantees (as implemented)

- **Append-only ledger**; corrections and annulments are new facts (contract §3, D-206).
- **One transaction per act:** the organisation's clock row first (H-2), then version compare-and-set, record-time checks (D-240) and C1 outbox.
- **A group is one transaction across records** (D-177 C-3): all or none, marker first (M-8).
- **One final outcome per part,** enforced by a partial unique index. It is the compare-and-swap between the held-exclusion executor and a cancelling annulment (D-259, D-272).
- **Temporal rules:**
  - effective date not after decision date, except **exactly two** exceptions (D-205, D-270);
  - future exclusions held (D-246); future annulments and renewals refused (D-271, D-274).
- **Idempotency:** the part's receipt and fingerprint, command keys `pushed-part:<partId>[#n]`, fact ids `gov:<partId>[#n]`, and the group marker.
- **Failure and retry:**
  - technical failures throw and record nothing (the relay retries);
  - concurrency conflicts re-decide, bounded;
  - a crash before commit leaves nothing (tested).
- **Organisation isolation:** routed per-organisation connections; organisation-scoped keys and markers (tested).
- **Events:** **only the per-record C1 event**. **D-275: no group-level event**; outcomes are queried per part (D-248). Tested: `test_d275_a_group_and_its_annulment_emit_no_group_level_event`.

## 1d. Security considerations

- **No HTTP entry point** reaches the push use case; the Governance relay is its only caller (no producer before S3).
- **Authority:** a pushed part's authority is Governance's own evaluation, carried as evidence (D-257); an unknown competence kind is never applicable.
- **PBDIGIT-371 S-1** (owner/admin check on committee-application review) **protects the LEGACY committee-application workflow** (`ReviewMembershipApplicationRequest`, legacy committee code frozen under D-144). **It is not, and must not become, the Governance authority model:** new Governance authority comes from office, appointment, tenure and designation (D-144, D-157, D-167).

## 2. Decisions and designs implemented

- **Plan and kernel:** D-236 (plan); D-163, D-177 (Renew / Suspend / Restore design), D-201, D-203 … D-206, D-209, D-210, D-216, D-223.
- **Scheduled resignation and corrections:** D-237 … D-245 (scheduled resignation, calendar, D-240 precedence, corrections Q-6 … Q-9).
- **Push contract and outcomes:** D-246 … D-249, D-257 … D-262 (push contract and outcomes, fingerprint, D-262 target).
- **Held parts and groups:** D-270 … D-275.
  - **D-270 amends D-205:** exactly two exceptions.
  - D-271: no future annulment.
  - D-272: `cancelled`.
  - D-273: group annulment.
  - D-274: no future renewal.
  - D-275: no group event.

## 3. Acceptance criteria (as written in PBDIGIT-354) against evidence

| Criterion | Evidence | State |
|---|---|---|
| **MI-1, MI-15a … c, MI-15f** | `ScheduledResignationTest` (`test_mi1_mi15f_…`, `test_mi15a/b/c_…`); `HeldExclusionTest` (the second exception and the D-205 regression) | tests present and passing (see deviation **V-1**) |
| **MI-2** | `PostgresScheduledResignationRaceTest` (3, real concurrency) | present, passing |
| **MI-3, MI-4, MI-10, MI-15e, LC-4** | `PostgresScheduledResignationExecutionTest` (`test_mi3…`, `test_mi4…`, `test_mi10_lc4_…`) | present, passing |
| **MI-15d** (withdrawal before the date wins; after it refused) | `ScheduledResignationTest` / `ScheduleAndWithdrawResignationTest` (`WithdrawalAfterEffectiveDate`) and the MI-2 races | **covered without the label** (located by search) |
| **D-177 §12 proof properties** | located by search: `PostgresRenewTest`, `PostgresSuspendRestoreTest`, `CoverageAndStandingIntervalsTest`, `C1PropertyTest`, `C2PropertyTest`, `AuthorityContractTest`, `RenewTest`, `SuspendRestoreTest`, `PostgresGroupedRenewal*` | **mapped by file, not verified row by row** (obligation **P-O-1**); the last row (consumers compute `InForceUnrestricted`) **cannot be proved before Deliberation / Communication exist** (**P-O-2**) |
| legacy suites no worse than the baseline | 27 legacy domain errors **proven pre-existing** (baseline run at `292947c0e~1`); 12 Organisation feature tests and the expired-invitation test: **pre-existing, not proven by a baseline run** | partly proven |
| Domain and Application free of Laravel | architecture guards (Slice 1a / 1b, ledger isolation) green | met |
| a guide per step | guides 25 … 42 | met |
| **the Principal accepts** | D-287 (2026-11-18) | **accepted with conditions** (was: open, G1-1) |

## 4. Test evidence (latest runs, 2026-11-17)

| Suite | Command | Result |
|---|---|---|
| full isolated PostgreSQL cluster | `MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5…a822 bash scripts/testing/membership-pg.sh` | **OK, 627** (+2 characterisation tests since: D-275, D-273 isolation; `PostgresGroupedRenewalTest` 11 OK) |
| database-free set | `phpunit -c <copy of s26a-db-free.xml>` | **OK, 1250** |
| architecture | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | 369; **4 failures = the known Election ones (PBDIGIT-358)** |
| S2-6c-2 unit | `phpunit … tests/Unit/Contexts/Membership/Application/Organisational/Push …/Adapters/Governance` | RED 3 → **GREEN 77** |

**Evidence folders:** `docs/publicdigit/membership/evidence/2026-11-1[5-7]-pbdigit354-*`, each sealed with SHA256SUMS.

**RED discipline (stated honestly):**
- Several PostgreSQL and race tests were written after the code. For S2-6b-2, S2-6c-1 and S2-6c-2 they are validated by killed mutants instead (M1, M2, M3 and the S2-6b-2 M1).
- **No full mutation run exists.**

## 5. Outstanding defects and known failures

| Item | State |
|---|---|
| 4 Election architecture failures | PBDIGIT-358, unchanged |
| 27 legacy Membership domain errors (Committee / Fee / Member) | proven pre-existing; not S2 code |
| 12 Organisation feature tests | **baseline UNKNOWN**: they do not reach the changed code (inspection), but no clean comparison exists; not to be called pre-existing |
| `test_expired_invitation_cannot_be_accepted` | failing **before** the PBDIGIT-371 change (observed in its RED run) |
| post-commit R2 false positive; guide reminder on `app/**/*.md` | PBDIGIT-379 |
| guide 38 and story PBDIGIT-355 numbered twice | PBDIGIT-374 |

## 6. Proof obligations still outstanding

**After D-287 (2026-11-18):** all five stay **OPEN**. They are tracked in PBDIGIT-385, are not blockers to the acceptance, and are not completed by it. Each is addressed in its own scope and with its own dependencies.

- **P-O-1:** map D-177 §12 row by row to named tests (today only by file).
- **P-O-2:** the `InForceUnrestricted` consumer property, with Deliberation (S5) / Communication (S6).
- **P-O-3:** **not production-wired, by design:**
  - the held-exclusion executor and the scheduled-resignation executor wait for the Organisation calendar (D-239; guard G3);
  - no Governance producer exists before S3;
  - every S2 migration needs PBDIGIT-359's signed approval (itself awaiting your acceptance).
- **P-O-4:** a full mutation run (only targeted mutants so far).
- **P-O-5:** U-3 legal questions (retention; resignation effective time) remain open for launch.

## 7. Deviations for Principal review

- **V-1:** MI-15f reads "the exception applies to no other fact". **D-270 made it two exceptions.** The tests prove the two named exceptions and the D-205 rule for every other fact, but MI-15f's wording predates D-270 and should be read as "no fact other than the two".
  - **Resolved by D-287 (2026-11-18):** MI-15f reads *"no fact other than the two exceptions of D-270 takes effect after its decision date"*:
    - (a) the executed scheduled resignation;
    - (b) the executed held Governance exclusion (D-246).

    D-270 is unchanged; no new exception.
- **V-2: the group size bound is 200 items** (measured: 0.98 s; 500 items took 3.9 s). This is a technical setting with a business effect: an indivisible renewal of more than 200 members must be split by the committee. Ungrouped renewals are unlimited.
  - **Accepted by D-287 (2026-11-18) as a release-1 business constraint.**
    - The rule: a group renewal with all-or-none semantics holds at most 200 members; a larger group is divided into separate groups; ungrouped renewals have no cap.
    - Implementation (`ApplyPushedPart::MAX_GROUP_SIZE = 200`) and measurement unchanged.
- **V-3:** S2-6c-2's commit is **pending authorisation** (§8).

## 8. Git commands (executed 2026-11-17 on the Principal's "commit at the end of each step"; the commit hash is in the session log)

```bash
git add app/Contexts/Membership/Application/Organisational/Push/ApplyPushedPart.php \
  tests/Unit/Contexts/Membership/Application/Organisational/Push/ApplyPushedPartTest.php \
  tests/Feature/Contexts/Membership/Organisational/PostgresGroupedRenewalTest.php \
  tests/Feature/Contexts/Membership/Organisational/PostgresGroupedRenewalRaceTest.php \
  developer_guide/membership/42_s2_6c_grouped_renewals_and_atomic_annulment.md \
  docs/publicdigit/membership/evidence/2026-11-17-pbdigit354-s2-6c2 \
  docs/publicdigit/membership/reviews/2026-11-17-membership-s2-acceptance-package.md \
  docs/publicdigit/backlog/PBDIGIT-354-membership-lifecycle-s2.md \
  .claude/CONTEXT-publicdigit.md .claude/sessions/2026-11-17.md
git diff --cached --check
git commit -m "feat(membership): S2-6c-2 annulling a grouped renewal sets aside every renewal or none (D-273); S2 acceptance package (PBDIGIT-354)"
```
