> Independent, read-only review by a fresh agent, commissioned by the Principal on 2026-12-02; returned as text and saved by Session A without changes below this note. The reviewer wrote no file. It accepts and authorises nothing.

# Independent review: PBDIGIT-433, S-5 Step 4, Slice 4.1

**Verdict: ACCEPT WITH CONDITIONS.** No BLOCKER and no MAJOR; seven MINOR findings. The production code is correct as far as I could verify. The conditions concern one test gap, evidence accuracy and records.

## 1. Scope and reviewed commit
- Reviewed `4ebb12341` against its parent `404eb2dcd` on `organisation/s5-thin-import-coordinator` (worktree HEAD = `4ebb12341`). VERIFIED.
- The commit changes 18 files: 6 new production files, 1 edited provider, 1 baseline, 6 test files, 2 guide files, 2 evidence files. VERIFIED.
  - Every new production type is in G7 or in parent §10 (`AttestationReads`, `GovernanceAttestationReads`).
  - Nothing from 4.2–4.5 or Step 5 is present, and no Governance, Membership, Identity, route, config or migration file changed.
- The foreign commit `e97f3612d` is in the history, and its `.claude/scripts` content is unchanged since. VERIFIED.
- Main-tree follow-up `afec47702` touched only the plan's Progress line, `CONTEXT-publicdigit` and the session log. VERIFIED.

## 2. Files and contracts inspected
- **Plan and decisions:** plan Rev 2.3 (§A–C, E–L; §D in part, as it is slice 4.3; long §G lines partly cut off in my display); D-473, D-457, D-460; parent plan §6.6, §8, §10.
- **Slice:** all production files, all tests, evidence 18, SHA256SUMS, guide 11.
- **Governance:** `RegisterAttestationLookup`, `RegisterPackageAttestations`, the published answer, outcome and item types, `GovernanceDays`, `KnowledgeBoundaryQuery`, `KnowledgeBoundary`, `KnowledgeState`, `AttestationCitationReader`, `PackageAttestationReader`, `RegisterAttestation`, `Resolution::record` (opening guards), `PostgresGovernanceKnowledge`.
- **Test infrastructure:** `GovernancePostgresTestCase`, `ImportPostgresTestCase`, the ratchet and its scanner.

## 3. Findings

**F41-1 (MINOR): GB-4 item fields are mostly unpinned.**
- `GovernanceAttestationReads.php:102-107` maps ten values by position, eight of them strings.
- Through GB-4, no test asserts `partRef`, `package`, `snapshotFingerprint`, `referenceDate` or `validationVersion`.
  - Unit `test_gb4_items_keep_their_order_fields_and_converted_days` (`GovernanceAttestationReadsMappingTest.php:130-141`) checks only `resolutionRef`, `packageFingerprint` and the days, despite its name.
  - The PostgreSQL tests (`GovernanceAttestationReadsPostgresTest.php:162-184`) add only `snapshot`.
- Swapping `referenceDate` with `validationVersion` in the GB-4 mapping would therefore pass every test (by reasoning; not planted). Slice 4.2's Q-S5-10 (a) comparison relies on these fields.
- The code is correct by inspection. C-1 is fully pinned.

**F41-2 (MINOR): evidence 18 §G is inaccurate.**
- It says "all 14 PostgreSQL tests passed through it" (C-1 confirmation). Only 12 of 14 seed anything.
- `test_the_port_is_bound_to_the_governance_adapter` (`:99-102`) and the malformed-citation test (`:147-151`) never call `seedAttestation`.

**F41-3 (MINOR): a planned test was not done as planned.**
- Plan §G ("PostgreSQL, adapter", day round trip) includes "the ordinal-range ends". They were tested only in unit tests.
- Evidence §C says "Not exercised on PostgreSQL", but does not call it a plan deviation. It is absent from §H and from the plan's Progress line.
- The lower end also meets a fixture limit: the organ is established at day 10 (`AttestationReadsPostgresTestCase.php:80`) and `Resolution::record` requires an organ active on the decision date. The upper end looks seedable through the helper directly (NOT VERIFIED).

**F41-4 (MINOR): G6 wording versus an unconfirmed direct write.**
- `damagedCopyOf` (`GovernanceAttestationReadsPostgresTest.php:83-90`) inserts raw SQL into `gov_resolutions`. `whileTheBoundaryIsBusy` (`:67-81`) locks `gov_decision_log_heads`.
- Neither goes through the G6 helper, and the damaged row cannot be confirmed as Found through C-1. "Every seed is confirmed" is true only for `seedAttestation`.
- Both techniques exist in Governance's own tests (`PostgresPackageAttestationsTest.php:129,145`) and stay in `tests/`. Evidence §C names them, but §G and §H do not treat them as an extension of the G6 disclosure.

**F41-5 (MINOR): an undisclosed file outside parent §10's list.**
- §10 names `OrganisationImportCallerTest.php` and `OrganisationImportBoundaryTest.php` and makes any other path a stop condition.
- The commit adds `OrganisationImportAttestationReadsBoundaryTest.php`, which is in neither §10 nor G7 (the plan's 4.1 row says only "tests"). It is test-only and harmless, but not disclosed.

**F41-6 (MINOR): no test for "no S-5 caller outside Organisation".**
- Plan §G (Architecture) lists it, and evidence §F claims "No production caller".
- No such test exists: `OrganisationImportCallerTest` is absent and the new boundary test scans only `app/Contexts/Organisation`. The absence is not disclosed.
- Grep confirms the claim is true today. §G does not assign this test to a slice, so it may be owed later.

**F41-7 (MINOR): stale records.**
- Plan §I and §L list the story, DEVELOPMENT-STATUS, roadmap and TODO view.
- The story status still reads "Step 4 not yet authorised" (`docs/publicdigit/backlog/PBDIGIT-433-s5-thin-organisation-import-coordinator.md:3`). In DEVELOPMENT-STATUS a search finds D-473/D-474 only in the next-free number (`:58`), and the Step 4 line carries no approval or 4.1 note (`:144`).
- Plan row 4.5 also lists "records", so deferring them is defensible. The story's "not yet authorised" is wrong now, and it is the same kind of stale record as D-469 C1.

**Observations (non-blocking)**
- **O1: boundary-test blind spots beyond the disclosed "names built in strings".**
  - Checked by running the regexes on sample strings: group use evades the C-1/GB-4 and Domain|Infrastructure checks; `use App\Contexts\{Governance\…}` also evades the Domain/Application check.
  - The ratchet's `use` pattern misses group use too. It does catch a namespace alias.
  - Raw SQL on `gov_*` tables in Organisation is not scanned by this test.
- **O2: broad exception assertions.** The transaction test catches `\LogicException` (which includes `\InvalidArgumentException`). The malformed-citation test pins no message.
- **O3: untested propagation.** A malformed GB-4 package id and store failures are claimed to propagate in docblocks but not tested. By inspection there is no `catch` in the adapter.
- **O4: order tests.** All fixtures ascend by `resolutionRef` as well as by day, so an adapter re-sorting by reference would pass. None does.
- **O5: dropped C-1 fields.** `closedThrough`, `organRef`, `sittingRef`, competence, rule and policy fields are dropped. Plan §C defines `AttestedPart` exactly this way, so it conforms; Step 5 should be aware.
- **O6: exception type.** An out-of-range day and a malformed citation both arrive as `\InvalidArgumentException`. Plan §F treats both as propagating, so there is no consequence today.

## 4. Commands executed (in the worktree unless stated)

| Run | Result |
|---|---|
| Three new unit files | OK 2/5, 4/13, 8/50 (tests/assertions). PASSED |
| Organisation unit | OK (439 tests, 917 assertions). PASSED |
| Ratchet | OK (20 tests, 1370 assertions). PASSED |
| Boundary, GovernanceDay, CalendarConversion, AuthorityBinding | 5/12, 10/36, 17/17, 6/16 = 38/81, as claimed. PASSED |
| Architecture suite | 474 tests, 2882 assertions, 0 failures, 72 errors, 1 skipped. All 72 error blocks contain SQLSTATE[08006]: COULD NOT EXECUTE, not passed |
| Harness, adapter file | exit 0; 14 tests, 76 assertions, 1 deprecation; server 15.19. PASSED |
| Harness, Organisation directory | exit 0; 158 tests, 559 assertions, 1 deprecation. PASSED |
| `sha256sum -c` on SHA256SUMS; the 8 file-hash prefixes | all match |
| `architecture-ratchet.json`, parent vs commit | identical hash |

- The Architecture run overlapped in time with the Organisation harness run. Both gave exactly the claimed counts.
- **Coverage type:** mapping, exceptions, routing and transactions are behavioural. The boundary, ratchet and binding-line checks are structural.

## 5. Disclosed deviations
1. **`none/consistent/conflicting` instead of `read(outcome, list)`:** acceptable with a plan clarification (already in the plan's Progress line). It carries the same outcomes, keeps the Governance enum out of the port and refuses empty lists.
2. **`public static` mapping methods:** acceptable implementation detail. They are pure and sit on an Infrastructure class behind the bound port; grep found no other file in `app`, `routes` or `config` naming that class besides the provider.
3. **Two unreachable `default` arms:** acceptable implementation detail, required by plan §C and G4 and correctly not claimed as tested.
4. **Found-without-field guard:** acceptable implementation detail. `RegisterAttestationAnswer::found()` requires every mapped field, so it is unreachable and fails closed.
5. **`history-not-kept` fails closed:** acceptable implementation detail. VERIFIED from code: only `asKnownAt` produces it, while C-1 and GB-4 call only `asKnownNow` (Closed or NotClosed). The only reasons they can return on Unknown are the two listed.

**Undisclosed or under-disclosed:**
- F41-3, F41-4, F41-5, F41-6: acceptable with clarification.
- F41-1: a test defect. Correction is recommended before acceptance, or at latest before 4.2 starts.

## 6. DDD assessment
- **Ownership:** Organisation owns the port and its answers. Domain and Application import nothing of Governance. VERIFIED by grep and test.
- **Isolation:** C-1 and GB-4 types appear only in the adapter, and all are published language. The ratchet adds exactly seven entries, each a real type used by the adapter; ceilings 219/286 are unchanged.
- **ACL meaning:** preserved. C-1's three and GB-4's four outcomes are mapped one to one. Governance's Conflicting verdict is carried, not recomputed. Order is kept and values are passed through unmodified.
- **Days:** converted through `GovernanceDays` only; decision and effective days are not swapped.
- **Exceptions:** nothing is caught, so Governance's refusals propagate.
- **Responsibility:** no pre-check or business decision is made, and the adapter takes over no Governance responsibility. The `found is not authority` caveat is kept.
- **G4:** the `cases()` tests iterate and pin 3 and 4, so the condition is met for C-1 and GB-4. `CalendarRefusal` is correctly left to 4.2.
- **G6:** the helper matches `GovernancePostgresTestCase::seedAttestation` step by step with a fixed worked-out evaluation, uses only the two named doubles and confirms each helper seed through real C-1. It does not bypass the adapter under test, and nothing test-only is in production.

## 7. Limitations (NOT VERIFIED)
- RED ran before production code: there is one commit and no RED logs. The counts are plausible from the tests.
- Planted faults F1–F7, their restoration from byte copies and the `cmp` check: no mutation was run. By reasoning, each claimed catch and count is consistent with the tests.
- The 72 database-backed Architecture tests and the full default suite: did not execute / not run (the plan puts the full suite at 4.5).
- The "425/144/469 before" baselines: consistent by arithmetic, not rerun.
- The deprecation's source and the authors' `git checkout` of `services.php`: not checked.

## 8. Recommendation: ACCEPT WITH CONDITIONS
- **C1 (F41-1):** assert all ten mapped values of a GB-4 item with mutually distinct inputs. A planted swap of `referenceDate` and `validationVersion` in the GB-4 mapping must turn it RED.
- **C2 (F41-2, -3, -4, -5, -6):** a dated evidence correction stating:
  - 12 of 14 tests seed;
  - the range ends are not on PostgreSQL, a deviation from plan §G;
  - the raw-SQL damaged row and head lock sit beside the G6 helper;
  - the new architecture test is a path outside §10;
  - the "no S-5 caller" test is absent, with the slice that owes it.
- **C3 (F41-7):** correct the story's Step 4 status, and either update the other §L records or record their deferral to 4.5.

**Decisions left to the Principal:**
1. Accept slice 4.1 or not, and whether C1–C3 must close before acceptance or before 4.2.
2. Accept unit-only range-end coverage, or require it on PostgreSQL.
3. Accept the new architecture test path outside §10/G7.
4. Confirm that G6 covers the damaged-row insert and the head lock.
5. Assign the "no S-5 caller outside Organisation" test to a slice.
6. Confirm deviation 1 as a plan clarification.
7. Whether to authorise slice 4.2 (not implied by this review).

## Inputs and git status
- **EKS:** no EKS briefing and no EKS hook message reached me. The project instructions loaded into my context contain the standing EKS-77/85/117 rules; they apply to planning a product change, so I did not act on them. My tool runs printed no hook output.
- **Worktree before:** clean. **After:** only `M bootstrap/cache/services.php` (18 insertions, 14 deletions), rewritten by test runs and left as is. HEAD is unchanged.
- **Main tree:** dirty before (47 lines). It changed during the review only under `docs/knowledgeos/…`, and commits `304615835` and `86ec861a3` appeared; their subjects name that lane. I made neither the changes nor the commits.
- I made no edit, no git write and no fix, and planted no fault. Temporary output is only in the assigned scratchpad directory. This review accepts nothing formally and authorises nothing.
