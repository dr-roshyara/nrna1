# PBDIGIT-349 I-4: independent review (acting reference R-1 and Identity bindings)

**Date:** 2026-11-26 · **Reviewer:** a fresh, read-only AI subagent of the same model family (Claude), commissioned by Session A on the Principal's instruction; it did not write the code. **Not a human or external review, not a security assessment (PI-17b open), not Principal acceptance.** · **Branch:** `identity/pbdigit-349-i4`, `e7611ef0a..c8e50741b` · **Verdict:** **READY WITH NON-BLOCKING NOTES** · **Acceptance:** not given; acceptance and merge are the Principal's decisions.

**Placement:** saved under `docs/publicdigit/architecture/reviews/` (where the I-TDD-02 design and the earlier S3-1d-2 reviews are), not the new folder `docs/publicdigit/identity/reviews/` named in the instruction; Session A stated this disagreement before the review.

The report below is the reviewer's text, verbatim. It contains no personal paths.

---

## 1. Executive summary

I reviewed branch `identity/pbdigit-349-i4` from base `e7611ef0a` to HEAD `c8e50741b` (10 commits). I read the code, the tests and the evidence myself. I re-ran every count that was reported, except the full unit-tree comparison.

**Result:** no BLOCKER and no MAJOR finding. The change does what D-363 and D-364 ask for:
- **One binding rule.** `BindingResolution` is the only rule: 0 references → NotBound, 1 → Bound(R), 2 or more → Ambiguous, unreadable → Unavailable. R-1, the claim-port adapter, the Platform adapter and `MyOrganisations` all use it, and no caller adds its own rule.
- **R-1 reads only.** It goes session → active account → canonical Person → the rule. It never mints and never takes an identity from the caller.
- **The claim operations are unchanged.** They still need Governance `manage-claims` evidence.
- **The merged-Person read is correct.** It is read only, fails closed and uses the same bound as `PostgresAccountDirectory::survivorOf`. I checked the bound both by reasoning and against the boundary tests at 15 and 16 hops.
- **The Platform boundary is narrow.** The ratchet and inventory changes are narrow and consistent.
- **Scope held.** No migration, schema, Membership, Governance, Organisation, Forum, Newsletter, UI or config change.

The findings are MINOR or OBSERVATION. They concern how far the guard and the evidence reach, test gaps, stale placeholder comments, a production behaviour note for the merge decision, and one tracked cache file.

**Recommendation: READY WITH NON-BLOCKING NOTES.**

## 2. Scope and baseline

- **Commits:** `97e61771e` … `c8e50741b` on `identity/pbdigit-349-i4`, base `e7611ef0a`. 41 files, +4675/−21.
- **Authority:**
  - D-348 approved the plan.
  - D-363 corrected it:
    - (1) R-1 answers `SessionActorRefs`, and the evidence check stays mandatory;
    - (2) merged-Person bindings: 0/1/2+/unreadable, existing 16-hop bound, no new schema;
    - (3) the account-based `isBound` uses the same rule;
    - (4) the adapter lives in Platform Infrastructure;
    - (5) own branch.
  - D-364 authorised development and test only. It does not authorise production, migration or configuration (D-244 (4); D-327 C-1 … C-3 stay open).
  - D-363 and D-364 were read from `election-flow-updated`, commit `05e1de3cf`.
- **Design:** I-TDD-02 §7 (R-1), §18 (merges), PI-4.
- **Plan:** `docs/plans/20261118-2036-identity-i4-acting-reference-and-identity-bindings-plan.md`, §3, §4 (DD-1 … DD-9), §4a, §5.

## 3. Method and evidence inspected

Everything was done read-only in the I-4 worktree. Scratch output went to the session scratchpad only.

| Command | Result |
|---|---|
| `git log`, `git diff --stat e7611ef0a..HEAD`, diffs of the providers, ports, boundary test, ratchet, baseline, inventory and `OrdinaryClaimsTest` | read in full |
| `git diff --stat e7611ef0a..HEAD -- database config routes resources app/Contexts/{Membership,Governance,Organisation,Newsletter,Forum}` | empty (no scope leak) |
| `grep -rln 'Contexts\\Platform' app/Contexts/Identity` | empty (no Identity → Platform dependency) |
| grep for `Illuminate`, `app(`, `config(`, `now(` in the new Application files | empty |
| `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Identity tests/Unit/Contexts/Platform` | **OK (215 tests, 541 assertions)** |
| `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture --filter 'PlatformIdentityBoundaryTest\|ArchitectureRatchetTest\|IdentityActingRefGuardTest'` | **OK (25 tests, 1418 assertions, 5 PHPUnit deprecations)** |
| `membership-pg.sh tests/Feature/Contexts/Identity` (pinned postgres:15 image) | **OK (61 tests, 188 assertions, 1 deprecation)** |
| `membership-pg.sh tests/Feature/Contexts/Platform` | **OK (138 tests, 795 assertions, 1 deprecation)** |
| `membership-pg.sh tests/Architecture/EventRegistryCompletenessTest.php` (one of the 72 not run by the author) | **OK (2 tests, 23 assertions)** |
| `membership-pg.sh tests/Architecture/Phase_C25_SovereigntyLeakagePreventionTest.php` | 5 tests, 1 failure: `no_new_denial_reason_hardcoding` on `app/Http/Controllers/CodeController.php`. Pre-existing: neither that file nor the test changed on the branch (`git diff --quiet` confirmed) |
| `sha256sum -c SHA256SUMS` in the evidence folder | all 10 entries OK |
| Read `07-full-architecture-suite-in-worktree.txt` | 387 tests; 72 errors, all `SQLSTATE[08006] … no password supplied`; 0 "Failed asserting" lines |
| Read `08-unit-tree-comparison.txt` | read; **not re-run** by me |

I did not read any `.env` file. One accidental `ls` of the shared tree's `.env` path was blocked by a deny rule; nothing was read.

## 4. Requirement-by-requirement assessment

| Requirement | Status | Evidence |
|---|---|---|
| One binding rule 0/1/2+/unreadable (D-363 (2)) | Met | `BindingResolution.php:22-35`; `BindingResolutionTest` (4 tests) |
| R-1 chain, reads only, never mints (DD-1, DD-2) | Met | `ActingRef.php:29-45`; `ActingRefTest::test_r1_has_no_minting_port_and_no_caller_supplied_identity` |
| Only O's R (DD-3, PI-4) | Met | SQL `WHERE organisation_id = ?`; PG test `test_a_binding_from_a_real_redemption_is_found_and_only_os` |
| No cache (DD-4) | Met | No state is kept; every call queries |
| Unavailable refuses, no fallback (DD-5) | Met | `R1SessionActorRefs.php:30-32`, `IdentityBindingsAdapter.php:44-46`, `MyOrganisations.php:46-48` |
| Ambiguous is refused, never reduced to one (DD-6) | Met | `match` default → Ambiguous; PG test with a three-Person chain |
| Inactive account (DD-7) | Met | `activePersonOf` returns null → `AccountNotActive` / `false` / empty list |
| `isBound` semantics (DD-8, C-2) | Met | `IdentityBindingsAdapter.php:33-49`; adapter unit tests |
| No audit per read (DD-9) | Met | No write in the path (guard and source) |
| R-1 answers `SessionActorRefs`; evidence stays mandatory (D-363 (1)) | Met | §10 |
| Merged predecessors, 16-hop bound, no schema (D-363 (2)) | Met | §8 |
| Adapter in Platform Infrastructure (D-363 (4)) | Met | §9 |
| T-1 and T-15 with real bindings (plan §3) | Met, as a subset | §13; "revoked after selection" is not repeatable, because no unbinding exists (documented) |
| `MyOrganisations`, ids only, no picker | Met | §11 |
| No migration, no consumer change | Met | §2 scope diff is empty |

## 5. D-363 compliance

- **(1)** `IdentityServiceProvider` now binds `SessionActorRefs` → `R1SessionActorRefs`. There is one R-1 (`ActingRef`). `IssueClaim`, `ReplaceClaim`, `RevokeClaim` and `AuthorityEvidenceCheck` are byte-for-byte unchanged (`git diff --stat` on them is empty).
- **(2)** Implemented in `PostgresOrganisationBindings` over the existing `identity_persons.merged_into` column, with a 16-hop constant equal to `PostgresAccountDirectory::MAX_MERGE_HOPS`. No table or merge writer was added. The binding immutability trigger was not touched.
- **(3)** `IdentityBindingsAdapter::isBound` takes the given account, resolves it through `AccountDirectory`, then applies `BindingResolution`.
- **(4)** The adapter is `app/Contexts/Platform/Infrastructure/IdentityBindingsAdapter.php`.
- **(5)** The work is on its own branch, unmerged.

D-364 is respected, with one note: the container wiring change takes effect in every environment once the branch is merged. See finding OBS-4; this is within the plan, which names "Wiring both providers" as step 6.

## 6. R-1

`ActingRef::for(TenantId)`:
1. Asks `CurrentAccount` for the session's account. Null → `NotSignedIn`.
2. Asks `AccountDirectory::activePersonOf`. An `IdentityUnavailable` here is answered `Unavailable`. Null → `AccountNotActive`.
3. Asks `BindingResolution::forPerson`.

Checked properties:
- **No caller-supplied identity:** the only parameter is O.
- **No e-mail:** no e-mail in the path; the guard checks this.
- **No minting:** there is no port for `ContextPersonRefs` or `IssuedReferences`.
- **No fallback:** Unavailable carries no reference.
- **No cache:** no state is kept.

The known side effect is acknowledged (N-1): `activePersonOf` lazily creates a Person record (D-226). It creates no reference and no binding.

`ActingRefAnswer` keeps `refusal` and `binding` exclusive, and `ref()` throws unless Bound. Sound. **No finding.**

## 7. Binding resolution

`BindingResolution` is the single rule. All four consumers use it, and none counts references itself:
- `ActingRef`;
- `R1SessionActorRefs`, through `ActingRef`;
- `IdentityBindingsAdapter`;
- `MyOrganisations`.

`MyOrganisations` calls `organisationsOf` only to list candidate organisations, then applies the rule to each one. `BindingAnswer::of(Bound)` throws, so a Bound answer without a reference cannot be built. **No finding.**

## 8. PostgreSQL and merged Persons (priority area)

The code is `PostgresOrganisationBindings.php:71-99`. It first checks that the input Person exists and is canonical (`merged_into IS NULL`); otherwise it throws `IdentityUnavailable`. Then a recursive CTE walks backwards: the anchor is the Person at depth 0, and each step adds the Persons whose `merged_into` points into the chain, at depth + 1, while `c.depth < 16`. In PHP, any row with depth ≥ 16 throws.

**Completeness.** `merged_into` points at exactly one target, so the predecessors form a tree rooted at the survivor. Every Person whose forward chain reaches the survivor is found at its true distance d. Each node appears once, so `UNION ALL` produces no duplicates. The `array_unique` call is redundant but harmless.

**Consistency with the forward bound.** `survivorOf` accepts a Person at distance d only if d ≤ 15: loop iterations 0 … 15 read d + 1 rows, and distance 16 throws.
- The CTE produces depth 16 rows whenever a predecessor at distance ≥ 16 exists, because recursion stops only after it emits depth 16.
- Every distance ≥ 16 therefore causes `Unavailable`, and distances ≤ 15 are returned.
- The two walks agree exactly. The tests `test_a_merge_chain_within_the_bound_is_read` (15 hops) and `test_the_backward_bound_matches_the_forward_walk_at_16_hops` (16 hops) prove both edges.

**No partial result.** The whole row set is read before the depth check, and the check throws instead of truncating. A caller never gets a silent partial list.

**Cyclic or malformed data.**
- `CHECK (merged_into <> id)` prevents self-loops.
- A longer cycle cannot contain the survivor, which has `merged_into` NULL, so the backward walk from the survivor can never enter one.
- Even malformed data stays bounded by `depth < 16`.
- Cycles not connected to the survivor do not matter here; the forward walk already refuses them.

**Unknown or merged input Person.** Both give `IdentityUnavailable`; the PG test `test_a_person_that_is_itself_merged_is_refused_not_answered_partly` covers the merged case. This path cannot be reached from the callers, because `activePersonOf` always returns the survivor. Failing closed is the right choice.

**Organisation restriction.** `refsOf` filters `organisation_id = ?`. See OBS-6 for a defence-in-depth note.

**Ambiguous.** `refsOf` returns every row (each primary key is one reference). Ambiguous is never reduced to one reference. The PG test with three references covers this.

**`organisationsOf` versus `refsOf`.** Both use the same predecessor set and the same table. `organisationsOf` returns the organisations with at least one binding, and `refsOf` returns that organisation's references, so the two are consistent.

**Database errors.** Every query is wrapped, and a `QueryException` becomes `IdentityUnavailable`. Laravel wraps PDO errors raised during execution, including lazy connection, in `QueryException`. An error is never read as "no bindings". See MIN-3 on test coverage.

**Parameters.**
- Every value is bound.
- The UUID array literal is built only from `uuid`-typed column values (hex and hyphens), so there is no array-literal or SQL-injection risk.
- An empty set would yield `{}`, meaning NotBound. That can only happen if the Person row disappears between two statements (OBS-5).

**Read only and no new feature.** The path runs SELECTs only. It adds no schema and no merge feature.

**Concurrency.** The self-check, the CTE and the bindings SELECT are three statements outside one snapshot. Nothing writes `merged_into` today (P-I3 deferred), and bindings are immutable, so there is no real risk (OBS-5).

**Verdict: no defect.**

## 9. Platform boundary

`IdentityBindingsAdapter` is in Platform Infrastructure. It imports exactly `BindingResolution`, `BindingState`, `IdentityUnavailable`, `Ports\AccountDirectory` and `Domain\AccountId`, and touches no table.

How it answers:

| Case | Answer |
|---|---|
| Malformed account id (`InvalidArgumentException`) | `BindingsUnavailable`, as in `IdentityContactAccounts` |
| Identity unavailable while resolving the account | `BindingsUnavailable` |
| Unknown or inactive account | `false` |
| NotBound | `false` |
| Ambiguous | `false` |
| Unavailable bindings | `BindingsUnavailable`, which the select controller and middleware turn into 503 with the selection kept |

The boundary and ratchet changes are narrow:
- `PlatformIdentityBoundaryTest` adds `BINDINGS_ALLOWED`, the exact five FQCNs; the test compares exact sets.
- The ratchet baseline gains five entries, each `count: 1`, class "legitimate (consumer-owned port)", decision D-363.
- `BASELINE_CEILING` goes 201 → 206 (+5) and `OCCURRENCE_CEILING` 268 → 273 (+5), with history comments.
- The inventory A-3 row goes 87 → 92 entries (+5) and 57 → 58 files (+1).
- `ArchitectureRatchetTest` fails if the inventory and the baseline differ, and it passed.

There is no circular dependency: Identity does not reference Platform.

One design note, not a defect: Platform now depends on a concrete Identity Application service (`BindingResolution`) rather than a published query port. This is what D-363 (3) prescribes ("the same Identity rule"), and it is recorded as a deviation.

## 10. Claim operations and authority

- **The real successor.** `R1SessionActorRefs` maps: Bound → R; NotBound, Ambiguous, not signed in and inactive → null (refused as `NotActing`); Unavailable → `IdentityUnavailable`. This keeps the port contract and replaces `NoActingRefYet`, which always threw.
- **Evidence stays mandatory.** All three operations call `AuthorityEvidenceCheck::refusal(...)` before the store, and that code did not change. Evidence cannot be absent: `IssueClaimCommand::$evidence` is a non-nullable `AuthorityEvidence`, and the same holds for the other commands. The other-organisation, other-actor, other-act, other-subject, not-authorised, wrong-date and stale branches are covered by the unchanged `ClaimRulesTest`. `R1SessionActorRefsTest` adds an end-to-end check with the real R-1 for "not authorised" and "another actor's answer" on all three operations (nothing written), plus "valid evidence reaches the store" and "unbound → `NotActing` before evidence".
- **Changed I-2 test.** `test_production_refuses_until_r1_exists` became `test_production_refuses_a_session_holding_no_r_in_the_organisation` in `OrdinaryClaimsTest`. With nobody signed in, production now answers `NotActing` and issues nothing (the claim count is unchanged). This is the honest successor of the old test, it is recorded as a deviation in plan §9, and it does not weaken the authority check.
- **Nothing unrelated was redesigned.**

## 11. MyOrganisations

- **Input:** the session only; `forSession()` has no parameters (a reflection test checks this).
- **Edge cases:** signed out or inactive → empty list; unavailable → throws (never an empty guess); Ambiguous → excluded; only Bound is listed.
- **No picker:** there is no consumer and no Platform port, and no UI was added.
- **Separate reads.** Bindings cannot be updated or deleted: the trigger `identity_bindings_immutable` fires BEFORE UPDATE OR DELETE. So an organisation returned by `organisationsOf` still has at least one binding when `refsOf` runs. The only possible change between the two reads is a new binding, which could move that organisation to Ambiguous (correctly excluded), or a new organisation, which would simply be missed as if the read happened slightly earlier. `merged_into` has no writer.

**No real correctness risk and no transaction needed.** The cost is N+1 queries, with the predecessor walk repeated per organisation. That is acceptable at current scale (OBS-7).

## 12. Architecture guard (`IdentityActingRefGuardTest`)

It checks four properties on the comment-stripped source of 11 listed files:
- no `e-?mail`;
- no `ContextPersonRefs`, `refFor`, `IssuedReferences` or `ActingContextRef`;
- no SQL write keyword and no `->insert/update/delete/statement/unprepared(`;
- no `Cache`, `cache(` or `remember(`;
- no `Illuminate\` in the Application files.

It follows the house pattern (token-stripped source, as in `PlatformIdentityBoundaryTest`).

**Limits (MIN-1):**
- The path is a hard-coded list. A new class added to the R-1 path is not scanned, and the guard does not check that the list is complete.
- It does not follow dependencies. `AccountDirectory` writes (lazy Person creation) outside the scanned set, which is accepted under N-1.
- The cache check does not detect memoisation in static properties.
- The Laravel check does not detect global helpers (`app()`, `config()`, `now()`); the ratchet's A-1 and A-2 rules partly cover this.
- The case-insensitive keyword regex can produce false positives (for example a variable named `$update`). That errs on the strict side.

**Mutation experiments.** The README says two faults were planted and caught by three guard tests, then reverted, and that checksums matched afterwards. **No output of the failing runs was kept.** The evidence therefore establishes only that the two files match the committed versions. It does not independently show that the guards failed on the mutants. Reading the regexes, both mutants (an `$emailFallback` identifier; a `Cache` import) would match, so the claim is plausible.

## 13. Test and evidence reconciliation

| Reported | Re-run by me | Match |
|---|---|---|
| Unit Identity + Platform: 215 | 215 OK, 541 assertions | yes |
| Identity PostgreSQL: 61 | 61 OK, 188 assertions | yes (assertions match the evidence file) |
| Platform PostgreSQL: 138 | 138 OK, 795 assertions | yes |
| Architecture guards: 25 | 25 OK, 1418 assertions | yes |

**T-1 and T-15 with real bindings** (`OrganisationEntryRealBindingsTest`):
- Bindings come only from the real I-3 `RedeemClaim`, with no `IdentityBindings` double. A test asserts that production wiring resolves to `IdentityBindingsAdapter` and `R1SessionActorRefs`.
- T-1 covers select A, select B, and the route-carried id switch (refused, selection cleared).
- T-15 covers: an unbound account refused; a non-bound organisation refused; another account presenting the same session refused; a forged value refused.
- Compared with `OrganisationEntryHttpTest`, it omits:
  - the body/header/legacy-header switch variants, which do not depend on the bindings implementation;
  - the connection-release assertions;
  - "binding revoked after selection" (no unbinding exists; documented).
- **MIN-2:** the `select(self::C)` case at line 216 does not isolate the binding refusal. C is both unbound and not operational, and because `isBound` runs before routing the refusal does come from NotBound, but the test cannot tell the two reasons apart. The real adapter's `BindingsUnavailable` → 503 path is covered only at unit level.

**Unit-tree comparison (`08-…`), not re-run.** On the branch, tests go 5694 → 5719 (+25, which matches I-4's new unit and guard tests), errors stay 1205 → 1205, and failures go 19 → 14. The five failures present only in the shared tree are environment-dependent (`DatabaseFreeBootTest`, `PreProviderHookTest`, `TrustPolicyAttestationEvidenceTest`) and plausibly come from that tree's `.env`. "Nothing fails only in the worktree" is consistent with the counts, but I did not verify it independently.

**RED evidence.** Steps 4 and 6 have kept RED outputs (`01`, `02`). For steps 1, 2, 3, 5 and 7, RED is recorded only in the commit messages (OBS-2).

## 14. Unrun tests and verification limitations

The author's 72 unrun database-backed Architecture tests are in `ElectionCapabilityArchitectureTest`, `ElectionControllerArchitectureTest`, `ElectionStateMachineConsistencyTest`, `Election/ElectionLifecycleStateConsistencyTest`, `Election/TenantContextIsolationTest`, `GovernanceRuntime/*` (ConstitutionalBoundary, Convergence, OverlaySemantics, TOCTOU, VoterSource/VoterStrategy*), `EventRegistryCompletenessTest` and `Phase_C25_SovereigntyLeakagePreventionTest`.

Relevance to I-4:
- None of them scans `app/Contexts/Identity` or `app/Contexts/Platform`.
- I-4 changed nothing in Election, GovernanceRuntime, `app/Http` or Shared.
- The only one that touches anything I-4 edited is `EventRegistryCompletenessTest`: it boots the app and checks the hydrators registered in `IdentityServiceProvider::boot`. **I ran it through the isolated harness: 2/2 OK.**
- I also ran `Phase_C25` through the harness: 1 pre-existing failure on an unchanged file (`CodeController.php`), unrelated to I-4.

**Classification: documented limitation, non-blocking.** The Principal may still run the full suite in the shared environment before merge.

My own limitations:
- I did not re-run the full unit tree, the remaining 65 database-backed Architecture tests, or the mutation experiments.
- The harness database is not the project's own test database configuration.

## 15. Findings by severity

**BLOCKER:** none. **MAJOR:** none.

**MIN-1 (MINOR): the guard's reach is limited to a hand-kept file list.**
- **Where:** `tests/Architecture/IdentityActingRefGuardTest.php:21-33, 68-70`.
- **Criterion:** plan §5 item 8; DD-1, DD-2, DD-4.
- **Explanation:** new R-1 path classes are not covered automatically. Static memoisation and framework helpers are not detected. Transitive dependencies are not checked.
- **Recommendation:** in a later slice, derive the path from a namespace or an `@r1-path` marker, or assert that the list covers every class `ActingRef` and `BindingResolution` reference. Optionally also flag `static` properties and global helpers.
- **Blocks acceptance:** no.

**MIN-2 (MINOR): T-15 "not bound" with an organisation that is also not operational.**
- **Where:** `tests/Feature/Contexts/Platform/OrganisationEntryRealBindingsTest.php:215-216`.
- **Criterion:** PBDIGIT-345 T-15.
- **Explanation:** the assertion passes for either reason. NotBound is in fact checked first, but the test cannot show that. The first half of the same test (an unbound account against operational A) does isolate the case, so coverage exists.
- **Recommendation:** use an operational organisation the account is not bound to, or assert the logged reason.
- **Blocks acceptance:** no.

**MIN-3 (MINOR): database-error → `IdentityUnavailable` is not proven on PostgreSQL for the new reader.**
- **Where:** `PostgresOrganisationBindings.php:43-45, 58-60, 87-89`; `PostgresOrganisationBindingsTest`.
- **Criterion:** the port contract "@throws IdentityUnavailable"; DD-5.
- **Explanation:** the catch blocks exist and are correct by reading, but no test forces a `QueryException`, for example a missing table or a closed connection. Unit tests cover only the downstream mapping.
- **Recommendation:** add one PG test that drops access, for example by revoking a grant or using a broken connection, and expects `IdentityUnavailable`.
- **Blocks acceptance:** no.

**OBS-1: the mutation-experiment evidence is the author's statement only.**
- **Where:** evidence `README.md`, "Guard mutants".
- **Explanation:** no failing output was kept, so the checksums prove reversion, not detection.
- **Recommendation:** keep the failing console output for future mutation claims.
- **Blocks acceptance:** no.

**OBS-2: RED for steps 1, 2, 3, 5 and 7 is recorded only in commit messages.**
- **Criterion:** TDD evidence discipline.
- **Recommendation:** keep the RED outputs as evidence files in future steps.
- **Blocks acceptance:** no.

**OBS-3: the replaced placeholders remain as unbound classes with stale comments.**
- **Where:** `app/Contexts/Identity/Infrastructure/NoActingRefYet.php`, `app/Contexts/Platform/Infrastructure/NoIdentityBindingsYet.php`.
- **Explanation:** both docblocks still say "the PRODUCTION answer … until …". `EntryAdaptersTest` still tests `NoIdentityBindingsYet`.
- **Recommendation:** delete them or re-comment them in a later authorised slice.
- **Blocks acceptance:** no.

**OBS-4: wiring takes effect wherever the branch is merged; production safety rests on the release gate of the Identity migrations.**
- **Where:** `IdentityServiceProvider.php:53-55`, `PlatformServiceProvider.php:98`.
- **Criterion:** D-364, D-244 (4).
- **Explanation:** in an environment without the Identity tables, `POST /platform/organisations/select` for a non-legacy organisation id now fails as `QueryException` → `BindingsUnavailable` → **503**, where `NoIdentityBindingsYet` used to give **403**. Both fail closed, and claim operations still refuse. This is inside the approved plan (step 6), not a violation.
- **Recommendation:** the Principal should note this behaviour change in the merge decision.
- **Blocks acceptance:** no.

**OBS-5: the reader's three statements are not one snapshot.**
- **Where:** `PostgresOrganisationBindings.php:71-99, 37-41`.
- **Explanation:** this would matter only if a merge writer existed, and today none does (P-I3 deferred).
- **Recommendation:** when the merge feature is designed, run the walk and the bindings read in one statement or one REPEATABLE READ snapshot.
- **Blocks acceptance:** no.

**OBS-6: PI-4 relies on the single writer's invariant, not on a joint foreign key.**
- **Explanation:** `identity_bindings.organisation_id` is not tied to `identity_issued_references.organisation_id` for the same `person_ref`. The writer path (I-2 issuance uses `references->find(O, …)`, I-3 redemption) keeps them equal.
- **Recommendation:** optionally join to `identity_issued_references` in `refsOf` for defence in depth. No action is needed for I-4.
- **Blocks acceptance:** no.

**OBS-7: `MyOrganisations` repeats the predecessor walk for each organisation (N+1).**
- **Explanation:** correctness is unaffected.
- **Recommendation:** revisit when a picker consumes it.
- **Blocks acceptance:** no.

**OBS-8: a tracked generated file is modified in the worktree.**
- **Where:** `bootstrap/cache/services.php`.
- **Explanation:** it shows as modified (16+/14−) after the app-booting test runs. I cannot tell whether my runs or earlier runs changed it, and under the read-only rules I did not restore it. It is not part of any commit.
- **Recommendation:** the author should discard it before merge (`git checkout -- bootstrap/cache/services.php`). Separately, consider untracking it.
- **Blocks acceptance:** no.

**OBS-9: on `IdentityBindingsAdapter.php:44-46` the cause is lost.**
- **Explanation:** `BindingResolution` swallows the `IdentityUnavailable`, so the `BindingsUnavailable` thrown there has no previous exception. Logging records only the exception kind anyway.
- **Blocks acceptance:** no.

**NO FINDING (verified):**
- the BindingResolution semantics;
- the R-1 chain (no minting, no e-mail, no caller identity, no fallback, no cache);
- the claim-evidence check staying mandatory;
- the recursive SQL (completeness, bound consistency, no partial result, cycle safety, Ambiguous kept);
- the Platform adapter's location and contract;
- the boundary, ratchet and inventory consistency;
- the `MyOrganisations` semantics and the safety of its separate reads;
- scope discipline (no migration, schema or merge feature; no Membership, Governance, Organisation, Forum or Newsletter change; no UI or config);
- layering (framework-free Application, ports owned by Identity Application, no cross-context table access, no cycle).

## 16. Recommendation

**READY WITH NON-BLOCKING NOTES**

Before or at merge: discard `bootstrap/cache/services.php` (OBS-8), and note the production behaviour change (OBS-4). MIN-1 … MIN-3 can follow as a later authorised test-hardening slice, recorded as a backlog item rather than added to this commission.

## 17. Statement

This is an independent technical review by an AI agent of the same model family (Claude) as the author session. It is not a human or external review, and not a security assessment (PI-17b stays open under D-327 C-3). It is not Principal acceptance. Acceptance and merge remain separate decisions for the Principal.
