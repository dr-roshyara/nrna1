# Independent re-review: Governance S3-1c F-01 follow-ups F-R1, F-R2, F-R4, F-R6, F-R7 (PBDIGIT-389)

> **Record note (Session A, 2026-11-21).**
> - **Reviewer:** a fresh Claude subagent (same model family as the implementer; not a human or external review), commissioned by Session A under D-339 ("Option 3 + re-review"). It was told to be read-only, not to run PostgreSQL scripts or migrations, and that acceptance is the Principal's.
> - **Original text:** sections 1 to 5 below are the reviewer's report **verbatim**, recovered from the session's subagent hand-back on 2026-11-21.
> - **Only change:** in "Relevant files" the reviewer's absolute machine paths are replaced by repository-relative paths (marked `[path redacted]`). Nothing else is edited, added or removed.
> - **Addenda A–D after the report are NOT the reviewer's:** they are Session A's evidence reconciliation and the Principal's decisions, kept separate.
> - **Subject:** the uncommitted working tree on 2026-11-21, later committed unchanged as `cad0a001c` (plus evidence file `22-deptrac.txt`, added after the review).

---

**Verdict: F01_FOLLOWUPS_CLOSED_WITH_NON_BLOCKING_NOTES**

This was a read-only review. I modified, staged and committed nothing, and ran no PostgreSQL scripts or migrations. Acceptance is the Principal's decision.

Scope note: the working-tree diff holds the whole F-01 correction (`decide()`, `RecordingPipeline` inside the lock, the `before-writes` seam, D-337). I judged only the follow-ups (F-R1, F-R2, F-R4, F-R6, F-R7) and the docs that describe them.

## Facts

**Unit test run** (`php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php <path>`):

| Suite | Result |
|---|---|
| `tests/Unit/Contexts/Governance/Domain/Organisational` | OK, 107 tests, 371 assertions |
| `tests/Unit/Contexts/Governance/Application/Organisational` | OK, 96 tests, 425 assertions |
| `tests/Unit/Contexts/Governance/Infrastructure/Organisational` | OK, 24 tests, 51 assertions |
| `InterimRootUnitsAsAtTest` | OK, 10 tests, 17 assertions (5 contract, 3 `f_r4`, 2 identity tests) |

**Evidence folder:** `sha256sum -c SHA256SUMS` passes for all 21 files. A grep for `/home/`, user names, passwords, `PGPASSWORD`, `secret` and the mail domain found nothing. Paths are redacted to `<repo>`. File 14 contains a throwaway-cluster host and port (`127.0.0.1:35043`) and test database names. These are not secrets.

## Answers to the questions

**Q1. Correct and minimal?**
- **F-R1, correct.** `Position.php:46-54`: OrganNotActive is checked, then OtherOrganisation, then `requireNoRecordedEnd()`. `test_f_r1_…` (`PositionTest.php:269-278`) fails if the D-337 line goes back above the OtherOrganisation check. The term path (`StartTenureHandler.php:58-62`) calls it after `startTenure`, so PositionAbolished keeps precedence. The `Organ.php:110-116` docblock matches the code.
- **F-R2, correct.** `PostgresGovernanceStore.php:105-111`: when `transactionLevel() > 0` it throws `LogicException` before `beginTransaction`. Nothing else changes.
- **F-R6, test only.** The code is unchanged (`SET TRANSACTION ISOLATION LEVEL READ COMMITTED`, line 115, still the first statement after BEGIN).
- **F-R7, test only.** `RaceTest:211` asserts `['refused','position_abolished']`.
- **F-R4, correct.** `InterimRootUnitsAsAt.php:40` compares `current()?->value()` with the asked id; `null` is refused. Membership is untouched: `git diff --stat app/Contexts/Membership app/Contexts/Platform` is empty, and `RegistryRoutedLedgerSource.php:25` still calls `isRegistryRouted`.
- **Behaviour beyond the decisions:** only the one D-339 accepts. If the registry stops routing an organisation during an operation, or cannot answer, the interim `UnitsAsAt` no longer refuses or fails closed. It answers until the next request or job attempt.

**Q2. F-R4 contract and coverage.**
- **The new contract subject is a legitimate model.** `InterimRootUnitsAsAtTest.php:51-60` builds one adapter per question, routed to the organisation asked. That matches production, where one operation is routed to one organisation. `UnitsAsAtContractTestCase.php` is unchanged, so Organisation S4's adapter still faces the full contract.
- **Weakness, offset elsewhere:** under this subject, asked and routed organisation are always the same. An adapter that answered for `current()` instead of `$organisation` would still pass the contract. Isolation is covered instead by `test_f_r4_another_organisation_than_the_routed_one_is_refused_without_a_registry_read` (`:81-85`) and `test_f_r4_outside_any_routed_operation_nothing_is_answered` (`:75-79`).
- **Removing `test_an_organisation_that_is_not_the_routed_one_is_refused` lost no coverage.** The new `:81-85` test is the same scenario, and stricter: its double throws if the registry is asked. The old double could not express "current, but not routable", so no such case existed to lose.
- **Exact (case-sensitive) comparison is consistent.** `ContainerRoutedOrganisation.php:37` (`isRegistryRouted`) and `:52` (`connectionFor`) compare exactly too, and `TenantId` (`Shared/Domain/ValueObjects/TenantId.php`) does not normalise. No test pins the case behaviour (finding 4).
- **No production path accepts an unroutable organisation.** `OrganisationContext` is bound only in two places, each after a registry resolution:
  - `OrganisationEntry.php:51-65`, through `enter` and `establish`;
  - `EstablishOrganisationContext.php:39-48`, through `ResolutionService::resolve`.
- **I/O to another context inside the lock:** the authority question stays outside (`RecordingPipeline.php:41-49`). The `UnitsAsAt` call is now in-process; `RootUnitIdentity` is a pure uuid5. `connectionFor` reads only the container. One latent site remains: `FiledDocuments::isFiled` is called inside `$decide` (`RecordResolutionHandler.php:61`, `BootstrapFoundingRegistrarHandler.php:41`). It has no production binding yet (`GovernanceOrganisationalServiceProvider.php:22`). Guide 16 line 26 records the constraint (finding 2).

**Q3. F-R2 callers.**
- In `app/`, the only `decide()` caller is `RecordingPipeline.php:53`; `RoutedGovernanceStore.php:79-82` delegates. No other context invokes the Governance handlers.
- No Governance PG test wraps tests in a transaction: the F-R2 test itself asserts the base level is 0, then 1.
- The guard follows `GovernanceDecisionLogCloser.php:36` and `PostgresMemberRepository.php:170`. No legitimate caller breaks.
- The test leaves the caller in control: it asserts `transactionLevel() === 1` after the refusal, the caller rolls back in `finally`, and a top-level `decide` then works and leaves level 0 (`RaceTest:240-255`).

**Q4. Do the tests detect removal?** Judged from the test code:
- **F-R6 (a):** without the SET line, `SHOW transaction_isolation` inside `decide` returns `repeatable read` (`:258-271`). Detected.
- **F-R6 (b):** without it, the waiting second command gets a 40001 error on `FOR UPDATE`, which `assertSerialised` rejects (`:152`). Evidence file 14 shows exactly this. Detected.
- **F-R7:** reordering the term path gives `organ_ended`, which fails `:211`. Detected. T3 does not detect removing D-337 from the term path, since `startTenure` refuses first. That case is covered by `LateRecordingAfterOrganEndTest::test_br_a3` (line 92).
- **F-R2:** without the guard, `decide` becomes a savepoint and returns, so `$this->fail` fires. That is an `AssertionFailedError`, not a `LogicException`, so it is not swallowed. Detected (evidence file 12 RED). The catch is broad (finding 3).

**Q5. Docs.**
- `GovernanceUnitOfWork.php:21-35` matches the code.
- `Organ.php:110-116` matches the code.
- The `InterimRootUnitsAsAt.php:21-24` docblock matches the code.
- Guide 16, lines 9, 22, 26, 34 and 90-96, matches the code. "RED 9 of 11" matches evidence file 17 (7 errors and 2 failures). "`commit()` outside `decide()` is used only by tests" is true in `app/`.
- The evidence README rows match the files. One gap: file 18 records 11 tests; the README says there are now 10, but no committed evidence file shows the final 10-test run (finding 5).

**Q6. Defects or weakened tests:** no test was weakened. One regression risk was found (finding 1).

## Findings

**1. Non-blocking: a stale transaction counter after a failed COMMIT now blocks later decisions on that connection.**
- Where: `PostgresGovernanceStore.php:113-131` (manual `beginTransaction`, `commit`, `rollBack`) combined with the F-R2 guard at `:109`.
- Evidence: Laravel's manual `commit()` (`vendor/.../ManagesTransactions.php:203-213`) lowers `$this->transactions` only after `PDO::commit()` succeeds. Only the `transaction()` helper resets the counter on failure (`handleCommitTransactionException`, `:232-234`). If COMMIT throws (for example a lost connection or a commit-time error), `transactionLevel()` stays at 1. The scoped store keeps the same connection for the rest of the request or job, so every later `decide()` fails with `LogicException` instead of a clear infrastructure error. Before F-R2 this would have been a savepoint mismatch instead.
- Recommendation (for the Principal): in a later authorized slice, handle a commit failure the way `transaction()` does (reset the counter or roll back, then rethrow), and add a test. Likelihood is low, and the rule fails closed.

**2. Observation: `FiledDocuments` is the remaining port called inside the decision lock.**
- Where: `RecordResolutionHandler.php:61`, `BootstrapFoundingRegistrarHandler.php:41`.
- Evidence: no production adapter exists. Guide 16 line 26 and the `GovernanceUnitOfWork` docblock state that it must do no I/O inside the lock.
- Recommendation: make this an explicit acceptance criterion of the slice that binds the adapter.

**3. Observation: the F-R2 test catches any `LogicException`.**
- Where: `RaceTest:247`.
- Evidence: the nested guard (`:105-107`) also throws `LogicException`. In this test `deciding` is null, so only the F-R2 guard can fire.
- Recommendation (optional): assert the message so the test stays specific.

**4. Observation: no test pins the case-sensitive id comparison.**
- Where: `InterimRootUnitsAsAt.php:40`.
- Evidence: the contract subject routes exactly to `$organisation->value()`, so the uppercase constant `A` always matches. The old double lowercased its ids. Production compares exactly, so the code is consistent.
- Recommendation (optional): add a test where routed and asked ids differ only in case, if the Principal wants that pinned.

**5. Non-blocking (evidence completeness): no evidence file shows the final `InterimRootUnitsAsAtTest` run.**
- Where: `docs/publicdigit/governance/evidence/2026-11-20-pbdigit389-f01/README.md`, row 18.
- Evidence: file 18 shows 11 tests. The file now holds 10, after the old refusal test was removed in favour of `test_f_r4_another_organisation_than_the_routed_one_is_refused_without_a_registry_read`. My run of the 10 passes.
- Recommendation: add the final run to the evidence, or note in the README that the 10-test state was checked by this review.

## Conclusions
F-R1, F-R2, F-R4, F-R6 and F-R7 are implemented as decided and minimally. I found no change beyond the decisions, apart from the D-339 consequence the decision itself accepts. The new contract subject is a legitimate model and does not weaken isolation, because the explicit refusal tests cover the asked-versus-routed case. Removing the older refusal test lost no coverage. No production path accepts an organisation the registry did not route at entry. Finding 1 is a narrow robustness risk the F-R2 guard introduces; it fails closed and does not block closing the follow-ups.

## Relevant files
- `app/Contexts/Governance/Infrastructure/Organisational/PostgresGovernanceStore.php` [path redacted]
- `app/Contexts/Governance/Infrastructure/Organisational/InterimRootUnitsAsAt.php` [path redacted]
- `app/Contexts/Governance/Domain/Organisational/Position.php` [path redacted]
- `tests/Feature/Contexts/Governance/Organisational/PostgresDecisionTransactionRaceTest.php` [path redacted]
- `tests/Unit/Contexts/Governance/Infrastructure/Organisational/InterimRootUnitsAsAtTest.php` [path redacted]
- `docs/publicdigit/governance/evidence/2026-11-20-pbdigit389-f01/README.md` [path redacted]

---

## Addendum A (Session A, not the reviewer): who ran which test
| Result | Implementing session | Reviewer re-ran | Recorded evidence |
|---|---|---|---|
| Adapter `InterimRootUnitsAsAtTest`: 10 OK | yes (2026-11-21) | **yes** | file 21 |
| Governance unit: 227 OK | yes (2026-11-21) | **yes** (107 + 96 + 24) | — |
| Governance PostgreSQL: 45 OK | yes, isolated throwaway cluster (2026-11-21) | **no** | files 15, 19 |
| Architecture: 395, 4 failures (below) | yes (2026-11-21) | **no** | files 16, 20 |
| deptrac: 0 violations | yes (2026-11-21) | **no** | file 22 (added after this review) |

## Addendum B (Session A, not the reviewer): the four Architecture failures
All four are **pre-existing and unrelated** to the files F-01 changed. Each appears in committed evidence from before S3-1c and F-01: `docs/publicdigit/election/evidence/2026-10-14-pbdigit283-r6-positive/stage-3-architecture.txt` and `docs/publicdigit/membership/evidence/2026-11-17-pbdigit383-s13-identity/07-architecture.txt`.

| Test | Area |
|---|---|
| `Tests\Architecture\Election\ElectionLifecycleStateConsistencyTest::test_lifecycle_engine_computes_voting_active_state_when_voting_window_is_open` | Election |
| `Tests\Architecture\ElectionStateMachineConsistencyTest::test_engine_uses_election_clock_service_for_voting_window` | Election |
| `Tests\Architecture\GovernanceRuntime\ConstitutionalBoundaryTest::test_code_creation_is_preparatory_allowed_during_setup` | legacy GovernanceRuntime (HTTP voting-code flow); **not** an Election test and **not** the new Governance model |
| `Tests\Architecture\Phase_C25_SovereigntyLeakagePreventionTest::no_new_denial_reason_hardcoding` | Election controller (`'not eligible'` hard-coded) |

Session A's earlier reports called all four "known Election failures"; that label was wrong for the third, and has been corrected here. One attempted re-run on an exported HEAD copy was **discarded as invalid**: it loaded classes from the working tree through a shared autoloader.

## Addendum C: Principal decisions (D-340, 2026-11-21)
1. S3-1c **accepted for development and test only**: not production readiness, not migration or deployment approval, not S3-1d or S3-1e.
2. Finding 1 → follow-up **PBDIGIT-399**. Reading the code found that Membership uses Laravel's `transaction()` helper (which resets the counter), so Membership is probably not exposed; to be confirmed by test.
3. This review preserved as a repository document.
4. Commit 1 only: `cad0a001c`.

## Addendum D: standing acceptance conditions
- A future production `FiledDocuments` adapter does **no external I/O inside the Governance decision lock** (finding 2).
- Findings 3 and 4 are optional test strengthening, not scheduled.
