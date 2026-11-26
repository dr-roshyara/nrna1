# Architecture Baseline v1.0 candidate: enforcement inventory (supporting evidence)

| | |
|---|---|
| **Cross-reference (2026-11-26)** | Now supporting evidence for the accepted *PublicDigit Architecture Reference* (`docs/publicdigit/architecture/publicdigit-architecture-reference-candidate.md`, §18) and the conformance review (`…/reviews/2026-11-26-architecture-conformance-and-traceability-review.md`, §18–§19). The candidate named in the next row is archived at `docs/publicdigit/architecture/archive/2026-11-26-publicdigit-architecture-baseline-v1.0-candidate-superseded.md`. Read "ENFORCED" here as "configured to run" (reference §18). Findings unchanged. |
| **Status** | Supporting evidence for `docs/publicdigit/architecture/publicdigit-architecture-baseline-v1.0-candidate.md` §19. **Decides nothing; not accepted.** The candidate governs; this file only holds detail. |
| **Date / author** | 2026-11-26 · Claude (Opus 5.5), Session C, from a read-only inventory by a same-model-family sub-agent, with key paths re-checked (deptrac paths, test count, ratchet classes) |
| **Limits** | **No test was run.** "ENFORCED" means "a check exists and is wired as stated"; it does not mean the check passes today. |

## 1. Where checks run

| Workflow | Triggers | Runs |
|---|---|---|
| `architecture-ratchet.yml` | any PR, **any push**, manual | `ArchitectureRatchetTest` only (no configuration, no DB) |
| `greenfield-merge-gate.yml` | any PR; push to `main`, `postgressql`; manual | `composer merge-gate`, then each of: the whole `tests/Architecture` suite (postgres:15 service available); Deptrac; PHPStan (`phpstan-greenfield.neon`, level max, Contestation, Adjudication, Election); `--testsuite=GreenfieldCore` |
| `greenfield-quality-tier.yml` | weekly, manual | GreenfieldCore coverage plus Infection (non-blocking) |
| `membership-architecture.yml` | push to `main`, `postgressql`, `phase-*`; PR to those | grep gates (no `DB::table` in Membership or Elections Application; no GeoPathChain in controllers; no member-scoped routes; duplicate eligibility as a warning) plus `tests/Unit/Constitutional/Membership`; **2 × `|| true`** |
| `regression-detector.yml` | push to `main`, `postgressql`; daily | same greps plus constitutional tests; **3 × `|| true`** |
| `frontend-quality.yml` | push and PR to `main`, `postgressql` | quality ratchet, `design-check --strict`, build |
| `role-permission-verification.yml` | any PR; push to `main`; manual | migrate, seed, `check_roles --strict` (ephemeral DB) |
| `knowledge-lint.yml` | `docs/knowledge` paths | knowledge lint |

**Not run by any workflow:**
- `phpunit.membership-pg.xml` (the Membership/Organisational, Platform, Identity, ReferenceGeography and Governance/Organisational PostgreSQL suites);
- `phpunit-pgsql.xml`;
- `phpunit.pbdigit274.xml`;
- the `Unit` and `Feature` suites outside GreenfieldCore;
- `composer test` (with `scripts/enforce-tenantid.sh`).

**Local hooks:**
- `.husky/pre-push` runs `scripts/verify.sh`: design and role checks, plus frontend purity and structure warnings. It can be bypassed with `--no-verify`, and it skips if `jq` is missing.
- `.husky/pre-commit` always exits 0.

## 2. `tests/Architecture` (56 files: 54 tests and 2 support files), by rule family

| Family | Tests (examples) | Scope | DB |
|---|---|---|---|
| layer purity | `GreenfieldCoreArchitectureTest`, `GovernanceDomainPurityTest`, `GovernanceOrganisationalPurityTest`, `GovernanceApiPurityTest`, `PlatformDomainPurityTest`, `ReferenceGeographyDomainPurityTest`, `MembershipSemanticKernelPurityTest`, `CommitteeDomainPurityTest` (may mark incomplete), `VoterAdmissionDomainPurityTest`, `VocabularyProhibitionTest` (may skip), `GeographyArchitectureTest` | per context | no |
| boundaries | `ArchitectureRatchetTest` (A-1 … A-6, all of `app/` and `routes/`), `PlatformIdentityBoundaryTest`, `IdentityG0ArchitectureTest`, `IdentityActingRefGuardTest`, `IdentityVerificationArchitectureTest`, `BulkIdentityVerificationArchitectureTest`, `ReferenceGeographyPublishedContractTest`, `ReferenceGeographyNoBypassTest`, `MembershipElectionBoundaryTest`, `MembershipLedgerIsolationTest`, `MembershipPlatformBoundaryTest`, `MembershipSlice1aBoundaryTest`, `MembershipSlice1bPersistenceBoundaryTest`, `NoReachIntoAuditOrGeoTest` | pairs as named | no |
| single writer / single decision point | `IdentityBindingSingleWriterTest`, `MembershipDecisionCreationTest`, `GovernanceReconstitutionGuardTest`, `VotingEntitlementSinglePointTest`, `GovernanceRuntime/ConvergenceTest`, `VoterSourceStrategyCallerEnforcementTest`, `DurationPolicyOwnershipTest` (Contestation, Adjudication, Election, Shared), `MembershipLedgerClockArchitectureTest`, `ClientIpHasOneSourceTest` | as named | no |
| tenancy and isolation | `TenantIdEnforcementTest` (Membership), `OrganisationRoutingDefaultConnectionTest`, `OrganisationMigrationSetTest`, `OrganisationProvisioningProcessTest`, `OrganisationQueueArchitectureTest`, `OrganisationEntryPathsTest`; `Election/TenantContextIsolationTest` (DB) | Platform, Membership, Election | mostly no |
| anonymity | `GreenfieldCoreArchitectureTest::test_at_q7_001_no_voter_vote_linkage` (tokens `user_id`, `voter_id`, `voting_code` …; greenfield and messaging only); `NoRawVoterSlugInLogsTest` | greenfield; logs | no |
| outbox and messaging | `EventRegistryCompletenessTest` (boots Laravel), `InboxMessagingArchitectureTest`, `Messaging/CorrelationIdMintingTest` | Shared | boot |
| test safety | `DatabaseResetIsGuardedTest`, `LaravelBootIsGuardedTest`, `VoterSlugParentHardDeleteScanTest` | tests | no |
| runtime and constitutional | `GovernanceRuntime/{ConstitutionalBoundary, OverlaySemantics, TOCTOU, VoterStrategyConvergence}`, `Election/ElectionLifecycleStateConsistencyTest` (DB); `ElectionControllerArchitectureTest`, `ElectionCapabilityArchitectureTest`, `ElectionStateMachineConsistencyTest`, `ConstitutionalAssertionsTest`, `Phase_C25_SovereigntyLeakagePreventionTest`, `MembershipScheduledResignationWiringTest`, `MembershipStorableValidTimeCoverageTest` | legacy and election | some DB |

## 3. Deptrac and PHPStan

- **`deptrac.yaml`** analyses only `app/Contexts/{Contestation, Adjudication, Election, Shared}` (lines 43–47).
  - Each of the three contexts has a Domain, an Application and an Infrastructure layer.
  - Domain may depend on nothing; Application on its own Domain and Shared; Infrastructure on its own layers and Shared.
  - Cross-context isolation between the three follows by omission.
  - **Not covered:** Identity, Platform, Membership, Governance, Reference Geography, Organisation, and the legacy modules.
- **PHPStan:** only `phpstan-greenfield.neon` (level max; Contestation, Adjudication, Election); no custom rules.

## 4. Ratchet (`tests/Architecture/baselines/architecture-ratchet.json`)

- Ceilings: `BASELINE_CEILING = 206` entries and `OCCURRENCE_CEILING = 273` occurrences.
- Rules:
  - **A-1:** Domain is framework-free;
  - **A-2:** Application has no facades, Eloquent or `App\Models`;
  - **A-3:** no cross-context imports except Shared and the published language (`published-language.json`, 14 types);
  - **A-4:** delivery code does not import Infrastructure or write ports, writes no raw SQL and names no ledger tables;
  - **A-5:** no `tenant` connection;
  - **A-6:** Shared is a closed list (`shared-contents.json`, 31 entries).

| Family | Entries | Occurrences | Main locations | Classes |
|---|---|---|---|---|
| A-3 | 92 | 92 | Governance 47, Membership 28, Platform 9, Committee 3, Geography 3, ReferenceGeography 2 | misplaced ownership 49; genuine (legacy) 17; legitimate (consumer-owned port) 11; leakage 5; artefact (dangling) 5; unclear ownership 3; published language (approved) 2 |
| A-2 | 67 | 130 | Membership 33, Geography 19, Elections 10, Governance 3, Election 2 | genuine 36; legacy 18; minor 11; placement 1; artefact 1 |
| A-4 | 22 | 22 | — | acceptable exception 8; genuine 6; placement 5; minor 3 |
| A-1 | 21 | 21 | Membership 11, Geography 9, Elections 1 | genuine 12; legacy 9 |
| A-5 | 4 | 8 | — | genuine 2; legacy 2 |

**Declared blind spots:** class names inside strings; Eloquent writes such as `$m->save()`. **The ratchet proves "no new violation", not purity.**

## 5. Documented rules with no mechanical check found

- `.claude/CLAUDE.md`:
  - Rule 3 (route-model binding only on GET);
  - Rule 4 (DTOs, not arrays, into Application);
  - Rule 6 (value objects);
  - Rule 8 (exceptions per layer);
  - Rule 9 (repositories only for aggregates);
  - Rule 10 (final Domain classes: Platform and Committee only).
- Legacy tenancy scoping (`BelongsToTenant`, `organisation_id` foreign keys).
- Domain-event versus Eloquent-event separation.
- `enforce-tenantid.sh` and `docs:placement:verify`: they exist, but nothing runs them.

## 6. Inferences (not verified)

- A-1 and A-2 are text scans of `use` and `::`, so the guarantee is "no new imports", not semantic purity.
- `membership-architecture.yml` partly duplicates A-2 and A-4.
- The behavioural tenancy and isolation guarantees for Identity, Platform and Membership currently rest on local runs.
