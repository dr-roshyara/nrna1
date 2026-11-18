# G1-4: migration-by-migration readiness review of the production baseline (2026-11-18)

> **Methodology superseded (2026-11-18, the Principal's scope decision Option B):** this review's date-based split (42 / 225) is replaced by the architecture-based classification in `2026-11-18-g1-4-architecture-based-migration-readiness-review.md`. The text below is kept unchanged as historical evidence; the decisions it records (D-288) are unchanged.

**For:** the Human Arb Chief. **By:** Claude (Session A). **Under:** D-288 (G1-4 Option B). **This review approves nothing.** A classification is an evidence finding, **never a production approval**; only the Human Arb Chief signs (D-251, D-254).

**State reviewed:**
- branch `election-flow-updated`, HEAD `63ec3184e`;
- manifest `database/migration-approvals/manifest.json`, **unchanged since its draft**: SHA-256 `a50a49247da2774171b099d64be35d8bd6c2d45b8f83dc56f1e5ff784151b44f`, re-computed 2026-11-18;
- **no signature file exists**;
- `php artisan platform:migrations:check` → `[MA-SIGNATURE] no valid public verification key is deployed (MIGRATION_APPROVAL_PUBLIC_KEY)`, the expected refusal.

**Method:**
- each migration file was opened and its header read: owner story, decisions, release gate;
- the owning backlog item's status was read;
- the decision record was searched for any production authorisation.

**Session A has no production access, by design. Nothing about any production database is verified here.**

## 1. Summary

| | Count |
|---|---|
| Manifest entries | **267** (central **254**, organisation set **13**) |
| "New model" as counted in the brief = file date in November 2026 | **42** (central 29, organisation set 13) **verified** |
| Remaining ("legacy" by date) | **225**, all central |
| **READY FOR PRINCIPAL REVIEW** | **11** |
| **REVIEW REQUIRED** | **15** |
| **BLOCKED** | **16** |
| **UNVERIFIED** | **0** |

**Explicit production acceptance found for any of the 42: none.**
- Every owning story says, in its own words, "development and test only", "not before the migration-approval control exists" or "until the Principal approves its rollout".
- That is expected: production was locked until a control existed. **It means every signature would be a first production approval.**

## 2. Findings that matter before any signature

1. **The 42 / 225 split is a date boundary, not an architecture boundary.** Several "legacy" entries belong to the new model or to newer contexts:
   - `2026_10_09_100000_create_org_membership_tables`: the new Membership ledger. **Every Membership migration in the 42 depends on it.**
   - July–August 2026: Adjudication, Contestation and Election determination migrations in context folders.

   These are listed in §4, not reviewed row by row here. **Recommendation:** treat the boundary as "new model" = the context-owned ledgers, not the month.
2. **Database engine: NOT VERIFIED.**
   - Every new-model migration says "PostgreSQL only".
   - Two legacy migrations are named `…mysql_compat` (`2026_05_19_215036`, `2026_05_20_085627`).
   - If any production database is MySQL, the new-model migrations cannot run there.
   - **The Human Arb Chief must confirm each production database's engine.**
3. **`2026_11_14_310000` refuses to run if the Platform registry already has entries.** It stops and names them, changing nothing. Its production outcome depends on production state: NOT VERIFIED.
4. **`2026_11_16_400000` needs the PostgreSQL extension `pg_trgm`.** It is trusted, so the database owner may create it (PostgreSQL 13+). This is an administrator prerequisite.
5. **The draft's approval fields are placeholders, not an approval.** Every entry says `"by": "Human Arb Chief", "at": "2026-11-18"`, written by the draft command. Under D-288 nothing is approved. **Redraft with the real date when you sign.**
6. **Organisation-set migrations run only through provisioning.** They never run through the central `migrate`. No operational organisation database exists (D-235, D-236), and per-organisation go-live is blocked by **PBDIGIT-351** (restore drills, a go-live blocker).

## 3. The 42 new-model migrations

**Columns:**
- Ctx: owning context.
- Story: the backlog item named in the file header, with its status.
- Evidence: the story's evidence folder, its guide, or both.
- Prod: explicit production acceptance (**none found** for any row).

### 3.1 READY FOR PRINCIPAL REVIEW (11): the owning story is accepted, and nothing known blocks the schema

| # | Migration | Ctx | Purpose | Story (status) | Decisions | Evidence | Prod | Dependencies | Concern |
|---|---|---|---|---|---|---|---|---|---|
| 1 | `2026_11_02_180000_normalise_org_membership_commands` | Membership | command rows keep only (org, membership, seq); FK to the fact; copied columns dropped | PBDIGIT-264 (ACCEPTED with residual risks, 2026-11-03; "release gate stays open") | F-4b; plan 20261102-1750 | review `2026-11-02-pbdigit264-part2-independent-review-and-acceptance.md` | none | `2026_10_09_100000` | `up()` aborts on any inconsistent copied value: production data state NOT VERIFIED |
| 2 | `2026_11_03_120000_extend_org_membership_facts_for_corrections` | Membership | five fact kinds; `target_fact_id`; correction columns | PBDIGIT-329 (ACCEPTED, 2026-11-03) | D-COR-4, COR-4 Q-1/Q-4/Q-5 | plan 20261103-0440 | none | #1 | `down()` refuses while correction rows exist (by design) |
| 3 | `2026_11_12_130000_create_org_membership_ledger_clocks_table` | Membership | one ledger clock per organisation (D-209) | PBDIGIT-343 (ACCEPTED with qualifications, 2026-11-12) | D-209 | plan 20261112-1251 | none | #2 | backfills from facts (idempotent) |
| 4 | `2026_11_15_340000_add_renew_to_org_membership_facts` | Membership | fact kind `renew` | PBDIGIT-354 (ACCEPTED WITH CONDITIONS, D-287) | D-163, D-177 | `docs/publicdigit/membership/evidence/2026-11-15-pbdigit354-s2-1/`; guide 25 | none | #2 | executors / producer not wired (PBDIGIT-385 P-O-3) |
| 5 | `2026_11_15_350000_add_suspend_restore_to_org_membership_facts` | Membership | kinds `suspend`, `restore` | PBDIGIT-354 (D-287) | D-163, D-177 | `…-s2-2/`; guide 26 | none | #4 | as #4 |
| 6 | `2026_11_15_360000_create_org_membership_scheduled_resignations` | Membership | scheduled resignations outside the ledger | PBDIGIT-354 (D-287) | D-201, D-204 | guide 30 | none | #2 | executor waits for the Organisation calendar (D-239) |
| 7 | `2026_11_16_370000_add_correct_value_unlimited_to_org_membership_facts` | Membership | a Correct of a Renew may be open-ended | PBDIGIT-354 (D-287) | D-237, D-242 | `…-s2-5b/`; guide 35 | none | #4 | — |
| 8 | `2026_11_16_390000_create_org_membership_push_receipts` | Membership | outcomes of pushed Governance parts; one final outcome per part | PBDIGIT-354 (D-287) | D-248, D-257 | guide 37 | none | #2 | no Governance producer before S3 |
| 9 | `2026_11_16_410000_hold_future_governance_parts` | Membership | held future exclusions; `held` / `cancelled` | PBDIGIT-354 (D-287) | D-246, D-259, D-270 … D-272 | guides 40, 41 | none | #8 | as #6 and #8 |
| 10 | `2026_11_17_420000_add_grouped_renewal_receipts` | Membership | group marker; receipt–fact pairs | PBDIGIT-354 (D-287) | D-177 C-3, D-273 | guide 42 | none | #8, #9 | 200-member cap is in code (D-287) |
| 11 | `2026_11_16_380000_create_platform_migration_executions` | Platform | execution record of the approval control (append-only) | PBDIGIT-359 (control ACCEPTED, D-288) | D-255 | `docs/publicdigit/platform/evidence/2026-11-16-pbdigit359/`, `…/2026-11-18-pbdigit359-reverify/` | none | — | part of the baseline itself |

### 3.2 REVIEW REQUIRED (15): evidence exists; the owning story or its production condition is not closed

| # | Migration | Ctx | Purpose | Story (status) | Decisions | Evidence | Prod | Dependencies | Concern |
|---|---|---|---|---|---|---|---|---|---|
| 12 | `2026_11_13_100000_create_identity_minimal_persons_and_context_refs` | Identity | minimal Person; context person references (immutable) | PBDIGIT-346 G-0 (done; story IN PROGRESS) | D-225, D-226 | `docs/publicdigit/reference-geography/evidence/2026-11-13-pbdigit346-g0/`; guide identity/01 | none | — | file's own gate: "until the Principal approves its rollout" |
| 13 | `2026_11_13_120000_create_refgeo_publication_stream` | Reference Geography | knowledge stream, roster, sequence (insert-only, triggers) | PBDIGIT-346 G-4a (G-4 accepted with conditions; story IN PROGRESS) | D-226 | `…/reference-geography/evidence/` (G-4) | none | — | publication needs P-1, P-3 |
| 14 | `2026_11_13_130000_create_refgeo_revisions` | Reference Geography | Revision aggregate | PBDIGIT-346 G-4d | D-226, D-228 | as #13 | none | #13 | as #13 |
| 15 | `2026_11_13_140000_freeze_refgeo_claims_with_before_images` | Reference Geography | before-image on every frozen claim | PBDIGIT-346 G-4e | D-226 | as #13 | none | #13 | as #13 |
| 16 | `2026_11_13_150000_close_published_refgeo_revisions` | Reference Geography | a published revision is closed | PBDIGIT-346 G-4f | D-228 | as #13 | none | #14 | as #13 |
| 17 | `2026_11_13_180000_create_refgeo_candidates` | Reference Geography | candidate places | PBDIGIT-346 G-6a | D-31, D-225 | G-6 evidence | none | #14 | as #13 |
| 18 | `2026_11_13_181000_one_candidate_per_proposed_revision` | Reference Geography | unique index | PBDIGIT-346 G-6a | — | as #17 | none | #17 | — |
| 19 | `2026_11_13_190000_create_refgeo_objections` | Reference Geography | objections | PBDIGIT-346 G-6b | D-84 | G-6 evidence | none | #13, #14 | — |
| 20 | `2026_11_14_100000_add_refgeo_governance_notices` | Reference Geography | D-90 notices in the stream | PBDIGIT-346 G-6c-1 (design accepted 2026-11-14) | D-90 | G-6c evidence | none | #13 | — |
| 21 | `2026_11_14_110000_refgeo_findings_resolved_once` | Reference Geography | one resolution per finding | PBDIGIT-346 G-6c-1 audit | D-90 | as #20 | none | #20 | stops if a finding is both confirmed and closed (production data: NOT VERIFIED) |
| 22 | `2026_11_16_400000_add_refgeo_claims_slot_key_trigram_index` | Reference Geography | trigram index for G-M2 queries | PBDIGIT-369 (implemented; **not Principal-accepted**) | D-264 | `…/evidence/2026-11-16-pbdigit369-g-m2/` | none | #13 | needs `pg_trgm` (administrator) |
| 23 | `2026_11_13_170000_create_platform_served_organisations` | Platform | registry of served organisations; one database per organisation | PBDIGIT-345 (ACCEPTED D-235; "not production-ready") | D-193, D-222 | PBDIGIT-345 evidence | none | — | per-organisation go-live blocked by PBDIGIT-351 |
| 24 | `2026_11_14_310000_add_founding_application_to_platform_served_organisations` | Platform | founding evidence per registry entry | PBDIGIT-345 (D-235) | D-148, D-174, D-185 | as #23 | none | #23 | **stops if the registry has entries** (production state NOT VERIFIED) |
| 25 | `2026_11_14_320000_create_organisation_jobs_table` | Platform | the `organisation` queue table | PBDIGIT-345 (D-235) | E-2, Q-2, Q-6 | as #23 | none | — | as #23 |
| 26 | `2026_11_15_330000_create_platform_technical_operations` | Platform | record of operator-channel operations | PBDIGIT-345 (D-235) | D-193 | as #23 | none | — | as #23 |

### 3.3 BLOCKED (16): a known decision or blocker prevents approval now

| # | Migration | Ctx | Purpose | Story (status) | Blocker |
|---|---|---|---|---|---|
| 27 | `2026_11_15_610000_create_identity_issued_references` | Identity | organisation PersonRef (I-1) | PBDIGIT-349 (IN PROGRESS) | **D-244: I-1 … I-3 authorised for development and test only**; I-3 implemented, **not accepted** |
| 28 | `2026_11_15_620000_create_identity_claims_and_bindings` | Identity | claims, bindings, consumed authority requests (I-2) | PBDIGIT-349 | as #27 |
| 29 | `2026_11_15_630000_identity_redemption_and_claim_cleanup_safety` | Identity | **corrects #28's schema**; redemption failures (I-3) | PBDIGIT-349 | as #27; **must ship with #28, never without it** |
| 30 | `organisation/2026_11_14_300000_create_organisation_identity` | Organisation set (Platform) | the database's one organisation | PBDIGIT-345 (D-235) | PBDIGIT-351 go-live blocker; no operational organisation (D-235, D-236) |
| 31 | `…/OrganisationMigrations/2026_11_14_300100_create_org_membership_ledger` | Organisation set (Membership) | ledger at the central shape (parity-tested) | PBDIGIT-345 | as #30 |
| 32 | `…/OrganisationMigrations/2026_11_14_300200_create_ledger_clock_on_organisation_identity` | Organisation set (Membership) | clock row on binding | PBDIGIT-345 | as #30 |
| 33 | `…/OrganisationMigrations/2026_11_14_300300_create_ledger_readiness_function` | Organisation set (Membership) | readiness function | PBDIGIT-345 | as #30 |
| 34 | `organisation/2026_11_14_300400_create_outbox_events` | Organisation set (Platform) | outbox in the organisation's database | PBDIGIT-345 | as #30 |
| 35 | `…/OrganisationMigrations/2026_11_15_300500_add_renew_to_org_membership_facts` | Organisation set (Membership) | parity of #4 | PBDIGIT-354 (D-287) | as #30 |
| 36 | `…/OrganisationMigrations/2026_11_15_300600_add_suspend_restore_to_org_membership_facts` | Organisation set (Membership) | parity of #5 | PBDIGIT-354 | as #30 |
| 37 | `…/OrganisationMigrations/2026_11_15_300700_create_org_membership_scheduled_resignations` | Organisation set (Membership) | parity of #6 | PBDIGIT-354 | as #30 |
| 38 | `organisation/2026_11_16_300500_create_platform_migration_executions` | Organisation set (Platform) | parity of #11 | PBDIGIT-359 (D-288) | as #30 |
| 39 | `…/OrganisationMigrations/2026_11_16_300800_add_correct_value_unlimited_to_org_membership_facts` | Organisation set (Membership) | parity of #7 | PBDIGIT-354 | as #30 |
| 40 | `…/OrganisationMigrations/2026_11_16_300900_create_org_membership_push_receipts` | Organisation set (Membership) | parity of #8 | PBDIGIT-354 | as #30 |
| 41 | `…/OrganisationMigrations/2026_11_16_301000_hold_future_governance_parts` | Organisation set (Membership) | parity of #9 | PBDIGIT-354 | as #30 |
| 42 | `…/OrganisationMigrations/2026_11_17_301100_add_grouped_renewal_receipts` | Organisation set (Membership) | parity of #10 | PBDIGIT-354 | as #30 |

`…/OrganisationMigrations/` = `app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/`; `organisation/` = `database/migrations/organisation/`. Parity between the two sets is proven by `OrganisationMigrationsTest` (reported in the owning stories; not re-run for this review).

## 4. The 225 legacy migrations

- **What the manifest includes:** all 225, as central entries, each with its SHA-256 and the placeholder approval.
- **Ownership:** derived for every row in the appendix, by context folder where one exists (25 rows), otherwise **heuristically from the file name** (198 rows). Two names could not be attributed (`create_priority1_tables`, `add_community_attestation_proof_type`).

  | Owner (heuristic) | Count |
  |---|---|
  | Election | 109 |
  | Membership (legacy) | 40 |
  | Organisation / tenancy | 19 |
  | Membership (context folder `…/Migrations/Tenant`) | 13 |
  | Identity / users | 11 |
  | Platform / infrastructure | 7 |
  | Geography (context folder) | 4 |
  | Adjudication (context folder) | 4 |
  | Finance (legacy) | 3 |
  | Newsletter / communication | 3 |
  | Governance (legacy) | 3 |
  | Geography (legacy) | 2 |
  | Governance (context folder) | 2 |
  | NOT VERIFIED | 2 |
  | Election (context folder) | 1 |
  | Contestation (context folder) | 1 |
  | Membership new model (`2026_10_09_100000`) | 1 |

- **Repository evidence:** the files and their hashes. Backlog traceability for legacy migrations largely predates the backlog: **NOT VERIFIED** per row.
- **Cannot be verified without production access:**
  - which of them are already applied on each production database;
  - in which batches;
  - whether any production database was migrated from a different file version (a hash mismatch would mean the deployed schema came from an earlier edit);
  - the database engine.
- **Evidence the Human Arb Chief needs before signing.** For each production database:
  1. the engine and version;
  2. `SELECT migration, batch FROM migrations ORDER BY id` (central), and the same for any organisation database;
  3. a comparison of that list with the manifest: applied, pending, unknown;
  4. a confirmation that applied migrations were not edited since (by file history: `git log --follow -- <file>`).

  Signing an already-applied migration only recognises it; **signing a pending legacy migration approves running it.**

## 5. What this review does not do

- It signs nothing, generates no key, marks no database, and runs no migration.
- It changes no migration file and no manifest entry.
- It removes or postpones nothing.

Excluding a migration requires a decision on that migration's file (the design requires full coverage).

## 6. Decisions this review prepares (for the Human Arb Chief; not asked here)

1. **Scope of the first signature.** Sign only when §3.2 / §3.3 are resolved, or decide how to treat migrations that are not ready (postpone their files, or accept them as inert schema). This is a decision on the design's full-coverage rule; it is not prepared further here.
2. **Production-state evidence** (§4) from whoever operates production.
3. **Identity I-1 … I-3** production authorisation (D-244 limits them to development and test).

**Traceability:** D-251 … D-256 · D-288 · D-235 · D-244 · D-287 · PBDIGIT-264, 329, 343, 345, 346, 349, 351, 354, 359, 369 · brief `2026-11-18-g1-4-migration-baseline-review-brief.md`.

## Appendix A: the 225 legacy entries (owner by context folder or by name heuristic; production state NOT VERIFIED for every row)

| Migration | Scope | Directory | Owner | Purpose (from the file name) |
|---|---|---|---|---|
| `2022_10_02_113256_create_income_table` | central | `database/migrations` | Finance (legacy, by name) | create income table |
| `2025_01_01_000001_create_countries_table` | central | `app/Contexts/Geography/Infrastructure/Database/Migrations/Landlord` | Geography (context folder) | create countries table |
| `2025_01_01_000002_create_geo_administrative_units_table` | central | `app/Contexts/Geography/Infrastructure/Database/Migrations/Landlord` | Geography (context folder) | create geo administrative units table |
| `2026_01_14_000003_extend_level_range_add_continents` | central | `app/Contexts/Geography/Infrastructure/Database/Migrations/Landlord` | Geography (context folder) | extend level range add continents |
| `2026_01_16_000002_create_committees_table` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | create committees table |
| `2026_01_16_000003_create_committee_assignments_table` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | create committee assignments table |
| `2026_01_16_000004_create_role_hierarchy_table` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | create role hierarchy table |
| `2026_01_16_000005_create_role_localizations_table` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | create role localizations table |
| `2026_01_16_000006_create_committee_role_mappings_table` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | create committee role mappings table |
| `2026_03_05_000001_create_uuid_organisations_table` | central | `database/migrations` | Organisation / tenancy (by name) | create uuid organisations table |
| `2026_03_05_000002_create_uuid_users_table` | central | `database/migrations` | Identity / users (by name) | create uuid users table |
| `2026_03_05_000003_create_user_organisation_roles_table` | central | `database/migrations` | Organisation / tenancy (by name) | create user organisation roles table |
| `2026_03_05_000004_create_uuid_elections_table` | central | `database/migrations` | Election (by name) | create uuid elections table |
| `2026_03_05_000005_create_uuid_posts_table` | central | `database/migrations` | Election (by name) | create uuid posts table |
| `2026_03_05_000006_create_uuid_candidacies_table` | central | `database/migrations` | Election (by name) | create uuid candidacies table |
| `2026_03_05_000007_create_uuid_codes_table` | central | `database/migrations` | Election (by name) | create uuid codes table |
| `2026_03_05_000008_create_uuid_voter_registrations_table` | central | `database/migrations` | Election (by name) | create uuid voter registrations table |
| `2026_03_05_000009_create_uuid_voter_slugs_table` | central | `database/migrations` | Election (by name) | create uuid voter slugs table |
| `2026_03_05_000010_create_uuid_voter_slug_steps_table` | central | `database/migrations` | Election (by name) | create uuid voter slug steps table |
| `2026_03_05_000011_create_uuid_votes_table` | central | `database/migrations` | Election (by name) | create uuid votes table |
| `2026_03_05_000012_create_uuid_results_table` | central | `database/migrations` | Election (by name) | create uuid results table |
| `2026_03_05_000013_create_uuid_demo_tables` | central | `database/migrations` | Election (by name) | create uuid demo tables |
| `2026_03_05_000014_create_standard_laravel_tables` | central | `database/migrations` | Platform / infrastructure (by name) | create standard laravel tables |
| `2026_03_05_000015_create_spatie_permission_tables` | central | `database/migrations` | Identity / users (by name) | create spatie permission tables |
| `2026_03_06_111241_update_demo_votes_add_receipt_hash_and_participation_proof` | central | `database/migrations` | Election (by name) | update demo votes add receipt hash and participation proof |
| `2026_03_06_113127_update_votes_add_verification_columns` | central | `database/migrations` | Election (by name) | update votes add verification columns |
| `2026_03_06_add_position_order_to_demo_posts` | central | `database/migrations` | Election (by name) | add position order to demo posts |
| `2026_03_07_000001_create_priority1_tables` | central | `database/migrations` | NOT VERIFIED | create priority1 tables |
| `2026_03_07_145528_create_organisation_users_table` | central | `database/migrations` | Organisation / tenancy (by name) | create organisation users table |
| `2026_03_07_145529_create_members_table` | central | `database/migrations` | Membership (legacy, by name) | create members table |
| `2026_03_07_145529_create_voters_table` | central | `database/migrations` | Election (by name) | create voters table |
| `2026_03_07_145530_add_voter_id_to_codes_and_voter_slugs` | central | `database/migrations` | Election (by name) | add voter id to codes and voter slugs |
| `2026_03_07_152934_add_voting_step_columns_to_voter_slugs` | central | `database/migrations` | Election (by name) | add voting step columns to voter slugs |
| `2026_03_07_203926_refactor_demo_codes_semantic_naming` | central | `database/migrations` | Election (by name) | refactor demo codes semantic naming |
| `2026_03_07_221941_add_election_id_to_voter_slug_steps` | central | `database/migrations` | Election (by name) | add election id to voter slug steps |
| `2026_03_07_224500_add_missing_voting_state_columns_to_demo_codes` | central | `database/migrations` | Election (by name) | add missing voting state columns to demo codes |
| `2026_03_07_234510_add_voting_code_to_demo_codes` | central | `database/migrations` | Election (by name) | add voting code to demo codes |
| `2026_03_07_add_organisation_isolation_to_priority1_models` | central | `database/migrations` | Organisation / tenancy (by name) | add organisation isolation to priority1 models |
| `2026_03_08_000431_add_device_fingerprint_to_demo_codes` | central | `database/migrations` | Election (by name) | add device fingerprint to demo codes |
| `2026_03_08_000527_add_voting_time_in_minutes_to_demo_codes` | central | `database/migrations` | Election (by name) | add voting time in minutes to demo codes |
| `2026_03_08_000756_remove_voting_time_min_from_demo_codes` | central | `database/migrations` | Election (by name) | remove voting time min from demo codes |
| `2026_03_08_001030_add_voting_time_in_minutes_to_voter_slugs` | central | `database/migrations` | Election (by name) | add voting time in minutes to voter slugs |
| `2026_03_08_001100_remove_voting_time_min_from_voter_slugs` | central | `database/migrations` | Election (by name) | remove voting time min from voter slugs |
| `2026_03_08_001200_add_voting_step_columns_to_demo_voter_slugs` | central | `database/migrations` | Election (by name) | add voting step columns to demo voter slugs |
| `2026_03_08_001300_add_anonymity_and_fraud_detection_to_demo_votes` | central | `database/migrations` | Election (by name) | add anonymity and fraud detection to demo votes |
| `2026_03_08_080218_add_expired_status_to_voter_slugs` | central | `database/migrations` | Election (by name) | add expired status to voter slugs |
| `2026_03_08_104633_add_session_name_and_voting_slug_to_demo_codes` | central | `database/migrations` | Election (by name) | add session name and voting slug to demo codes |
| `2026_03_08_104658_add_session_name_and_voting_slug_to_codes` | central | `database/migrations` | Election (by name) | add session name and voting slug to codes |
| `2026_03_08_113000_add_step_data_to_voter_slug_steps` | central | `database/migrations` | Election (by name) | add step data to voter slug steps |
| `2026_03_08_140000_add_missing_columns_to_demo_candidacies` | central | `database/migrations` | Election (by name) | add missing columns to demo candidacies |
| `2026_03_08_141742_add_client_ip_to_codes_table` | central | `database/migrations` | Election (by name) | add client ip to codes table |
| `2026_03_08_163734_create_demo_results_table` | central | `database/migrations` | Election (by name) | create demo results table |
| `2026_03_08_164029_add_receipt_hash_to_results_tables` | central | `database/migrations` | Election (by name) | add receipt hash to results tables |
| `2026_03_08_171418_align_demo_votes_with_votes_table` | central | `database/migrations` | Election (by name) | align demo votes with votes table |
| `2026_03_08_192306_extend_candidate_columns_to_text` | central | `database/migrations` | Election (by name) | extend candidate columns to text |
| `2026_03_08_232312_fix_demo_codes_unique_key_include_user_id` | central | `database/migrations` | Election (by name) | fix demo codes unique key include user id |
| `2026_03_09_000000_add_election_id_to_demo_voter_slug_steps` | central | `database/migrations` | Election (by name) | add election id to demo voter slug steps |
| `2026_03_10_000000_fix_demo_votes_candidate_columns_size` | central | `database/migrations` | Election (by name) | fix demo votes candidate columns size |
| `2026_03_10_000001_add_step_data_to_demo_voter_slug_steps` | central | `database/migrations` | Election (by name) | add step data to demo voter slug steps |
| `2026_03_10_000002_add_id_to_demo_voter_slug_steps` | central | `database/migrations` | Election (by name) | add id to demo voter slug steps |
| `2026_03_11_000000_add_no_vote_to_results_tables` | central | `database/migrations` | Election (by name) | add no vote to results tables |
| `2026_03_16_155012_create_member_import_jobs_table` | central | `database/migrations` | Membership (legacy, by name) | create member import jobs table |
| `2026_03_17_213211_add_composite_unique_to_elections_table` | central | `database/migrations` | Election (by name) | add composite unique to elections table |
| `2026_03_17_213212_create_election_memberships_table` | central | `database/migrations` | Election (by name) | create election memberships table |
| `2026_03_17_220000_add_expires_at_index_to_election_memberships_table` | central | `database/migrations` | Election (by name) | add expires at index to election memberships table |
| `2026_03_19_214205_create_election_officers_table` | central | `database/migrations` | Election (by name) | create election officers table |
| `2026_03_20_205442_add_results_published_to_elections_table` | central | `database/migrations` | Election (by name) | add results published to elections table |
| `2026_03_20_205443_convert_legacy_commission_roles_to_officers` | central | `database/migrations` | Identity / users (by name) | convert legacy commission roles to officers |
| `2026_03_21_235637_add_onboarded_at_to_users_table` | central | `database/migrations` | Identity / users (by name) | add onboarded at to users table |
| `2026_03_22_000001_add_voted_fields_to_election_memberships` | central | `database/migrations` | Election (by name) | add voted fields to election memberships |
| `2026_03_22_213421_add_suspension_proposal_columns_to_election_memberships` | central | `database/migrations` | Election (by name) | add suspension proposal columns to election memberships |
| `2026_03_23_170035_add_demo_code_columns_to_codes_table` | central | `database/migrations` | Election (by name) | add demo code columns to codes table |
| `2026_03_23_202745_add_images_to_candidacies_table` | central | `database/migrations` | Election (by name) | add images to candidacies table |
| `2026_03_24_205317_create_candidacy_applications_table` | central | `database/migrations` | Election (by name) | create candidacy applications table |
| `2026_03_24_224518_add_photo_to_candidacy_applications_table` | central | `database/migrations` | Election (by name) | add photo to candidacy applications table |
| `2026_03_25_000001_add_candidacy_id_to_candidacy_applications_table` | central | `database/migrations` | Election (by name) | add candidacy id to candidacy applications table |
| `2026_03_25_210316_make_code1_nullable_in_codes_table` | central | `database/migrations` | Election (by name) | make code1 nullable in codes table |
| `2026_03_27_190121_add_no_vote_option_to_votes_table` | central | `database/migrations` | Election (by name) | add no vote option to votes table |
| `2026_03_28_185033_add_logo_to_organisations_table` | central | `database/migrations` | Organisation / tenancy (by name) | add logo to organisations table |
| `2026_04_02_000001_create_organisation_invitations_table` | central | `database/migrations` | Membership (legacy, by name) | create organisation invitations table |
| `2026_04_03_155706_create_membership_types_table` | central | `database/migrations` | Membership (legacy, by name) | create membership types table |
| `2026_04_03_155707_create_membership_fees_table` | central | `database/migrations` | Membership (legacy, by name) | create membership fees table |
| `2026_04_03_155708_create_membership_renewals_table` | central | `database/migrations` | Membership (legacy, by name) | create membership renewals table |
| `2026_04_03_155709_add_ended_fields_to_members_table` | central | `database/migrations` | Membership (legacy, by name) | add ended fields to members table |
| `2026_04_03_155710_create_membership_applications_table` | central | `database/migrations` | Membership (legacy, by name) | create membership applications table |
| `2026_04_03_155711_add_ended_status_to_members_table` | central | `database/migrations` | Membership (legacy, by name) | add ended status to members table |
| `2026_04_04_113506_add_membership_dashboard_indexes` | central | `database/migrations` | Membership (legacy, by name) | add membership dashboard indexes |
| `2026_04_05_000001_add_fees_status_to_members_table` | central | `database/migrations` | Membership (legacy, by name) | add fees status to members table |
| `2026_04_05_000002_add_grants_voting_rights_to_membership_types_table` | central | `database/migrations` | Election (by name) | add grants voting rights to membership types table |
| `2026_04_05_000003_create_organisation_participants_table` | central | `database/migrations` | Membership (legacy, by name) | create organisation participants table |
| `2026_04_05_000004_add_membership_type_id_to_members_table` | central | `database/migrations` | Membership (legacy, by name) | add membership type id to members table |
| `2026_04_06_000001_add_firstname_lastname_to_users_table` | central | `database/migrations` | Identity / users (by name) | add firstname lastname to users table |
| `2026_04_06_082448_add_participant_fields_to_organisation_invitations_table` | central | `database/migrations` | Membership (legacy, by name) | add participant fields to organisation invitations table |
| `2026_04_06_090741_create_organisation_newsletters_table` | central | `database/migrations` | Organisation / tenancy (by name) | create organisation newsletters table |
| `2026_04_06_090742_create_newsletter_recipients_table` | central | `database/migrations` | Newsletter / communication (by name) | create newsletter recipients table |
| `2026_04_06_090744_create_newsletter_audit_logs_table` | central | `database/migrations` | Platform / infrastructure (by name) | create newsletter audit logs table |
| `2026_04_06_090745_add_newsletter_fields_to_members_table` | central | `database/migrations` | Membership (legacy, by name) | add newsletter fields to members table |
| `2026_04_06_100000_create_newsletter_attachments_table` | central | `database/migrations` | Newsletter / communication (by name) | create newsletter attachments table |
| `2026_04_06_200001_add_education_profession_to_users_table` | central | `database/migrations` | Identity / users (by name) | add education profession to users table |
| `2026_04_06_200002_make_public_fields_nullable_on_membership_applications` | central | `database/migrations` | Membership (legacy, by name) | make public fields nullable on membership applications |
| `2026_04_07_000001_create_public_demo_sessions_table` | central | `database/migrations` | Election (by name) | create public demo sessions table |
| `2026_04_08_000001_add_vote_completed_at_to_voter_slugs` | central | `database/migrations` | Election (by name) | add vote completed at to voter slugs |
| `2026_04_11_000001_create_contributions_tables` | central | `database/migrations` | Membership (legacy, by name) | create contributions tables |
| `2026_04_11_000002_add_community_attestation_proof_type` | central | `database/migrations` | NOT VERIFIED | add community attestation proof type |
| `2026_04_12_000001_add_election_settings_columns` | central | `database/migrations` | Election (by name) | add election settings columns |
| `2026_04_12_000002_add_remaining_settings_to_elections` | central | `database/migrations` | Election (by name) | add remaining settings to elections |
| `2026_04_12_000003_create_voter_verifications_table` | central | `database/migrations` | Election (by name) | create voter verifications table |
| `2026_04_12_000004_add_voter_verification_mode_to_elections` | central | `database/migrations` | Election (by name) | add voter verification mode to elections |
| `2026_04_13_000000_make_vote_hash_nullable` | central | `database/migrations` | Election (by name) | make vote hash nullable |
| `2026_04_15_120000_add_uses_full_membership_to_organisations` | central | `database/migrations` | Membership (legacy, by name) | add uses full membership to organisations |
| `2026_04_15_140049_backfill_active_members_fees_status_to_exempt` | central | `database/migrations` | Membership (legacy, by name) | backfill active members fees status to exempt |
| `2026_04_15_204144_create_voter_invitations_table` | central | `database/migrations` | Election (by name) | create voter invitations table |
| `2026_04_16_063404_add_index_to_organisation_users_table` | central | `database/migrations` | Organisation / tenancy (by name) | add index to organisation users table |
| `2026_04_17_000001_add_organisation_fields_to_incomes_table` | central | `database/migrations` | Organisation / tenancy (by name) | add organisation fields to incomes table |
| `2026_04_18_add_newsletter_columns_to_users` | central | `database/migrations` | Identity / users (by name) | add newsletter columns to users |
| `2026_04_19_000000_add_audience_to_organisation_newsletters` | central | `database/migrations` | Organisation / tenancy (by name) | add audience to organisation newsletters |
| `2026_04_19_000000_add_status_to_demo_voter_slugs` | central | `database/migrations` | Election (by name) | add status to demo voter slugs |
| `2026_04_19_000001_convert_all_enums_to_varchar_for_postgresql` | central | `database/migrations` | Election (by name) | convert all enums to varchar for postgresql |
| `2026_04_19_000001_drop_legacy_demo_codes_columns` | central | `database/migrations` | Election (by name) | drop legacy demo codes columns |
| `2026_04_19_000001_update_newsletter_recipients_for_segmentation` | central | `database/migrations` | Newsletter / communication (by name) | update newsletter recipients for segmentation |
| `2026_04_19_000002_fix_demo_voter_slug_steps_id_column` | central | `database/migrations` | Election (by name) | fix demo voter slug steps id column |
| `2026_04_20_180659_add_integrity_columns_to_votes` | central | `database/migrations` | Election (by name) | add integrity columns to votes |
| `2026_04_20_214903_add_results_published_at_to_elections_table` | central | `database/migrations` | Election (by name) | add results published at to elections table |
| `2026_04_20_214908_create_receipt_codes_table` | central | `database/migrations` | Election (by name) | create receipt codes table |
| `2026_04_21_181032_add_election_state_machine_to_elections_table` | central | `database/migrations` | Election (by name) | add election state machine to elections table |
| `2026_04_21_185000_add_rejection_reason_to_candidacies_table` | central | `database/migrations` | Election (by name) | add rejection reason to candidacies table |
| `2026_04_22_000001_create_election_state_transitions_table` | central | `database/migrations` | Election (by name) | create election state transitions table |
| `2026_04_22_000002_create_election_audit_logs_table` | central | `database/migrations` | Election (by name) | create election audit logs table |
| `2026_04_22_000003_add_locking_columns_to_elections_table` | central | `database/migrations` | Election (by name) | add locking columns to elections table |
| `2026_04_25_000001_add_business_condition_columns_to_elections` | central | `database/migrations` | Election (by name) | add business condition columns to elections |
| `2026_04_26_004809_add_state_column_to_elections_table` | central | `database/migrations` | Election (by name) | add state column to elections table |
| `2026_04_26_012325_add_approval_fields_to_elections_table` | central | `database/migrations` | Election (by name) | add approval fields to elections table |
| `2026_04_26_add_committee_role_to_election_memberships` | central | `database/migrations` | Election (by name) | add committee role to election memberships |
| `2026_04_27_200451_add_expected_voter_count_to_elections_table` | central | `database/migrations` | Election (by name) | add expected voter count to elections table |
| `2026_04_27_215422_add_is_super_admin_to_users_table` | central | `database/migrations` | Identity / users (by name) | add is super admin to users table |
| `2026_04_27_220725_replace_is_super_admin_with_platform_role` | central | `database/migrations` | Identity / users (by name) | replace is super admin with platform role |
| `2026_04_29_182744_add_is_committee_member_to_users_table` | central | `database/migrations` | Membership (legacy, by name) | add is committee member to users table |
| `2026_04_29_190020_add_voting_time_columns_to_demo_voter_slugs_table` | central | `database/migrations` | Election (by name) | add voting time columns to demo voter slugs table |
| `2026_05_01_add_default_language_to_organisations` | central | `database/migrations` | Organisation / tenancy (by name) | add default language to organisations |
| `2026_05_03_000001_create_membership_payments_table` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | create membership payments table |
| `2026_05_03_140057_add_personal_info_to_members_table` | central | `database/migrations` | Membership (legacy, by name) | add personal info to members table |
| `2026_05_04_000001_add_geographic_scope_to_organisations` | central | `database/migrations` | Organisation / tenancy (by name) | add geographic scope to organisations |
| `2026_05_04_000001_create_outbox_events_table` | central | `database/migrations` | Platform / infrastructure (by name) | create outbox events table |
| `2026_05_04_000002_add_unique_transaction_reference_constraint` | central | `database/migrations` | Finance (legacy, by name) | add unique transaction reference constraint |
| `2026_05_04_000003_add_amount_currency_to_membership_fees` | central | `database/migrations` | Membership (legacy, by name) | add amount currency to membership fees |
| `2026_05_04_add_metadata_to_incomes_table` | central | `database/migrations` | Finance (legacy, by name) | add metadata to incomes table |
| `2026_05_05_000001_add_slug_to_committees_table` | central | `database/migrations` | Election (by name) | add slug to committees table |
| `2026_05_05_000002_add_geographic_levels_to_organisations` | central | `database/migrations` | Organisation / tenancy (by name) | add geographic levels to organisations |
| `2026_05_06_000001_create_committee_structures_tables` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | create committee structures tables |
| `2026_05_06_000001_create_regions_tables` | central | `database/migrations` | Geography (legacy, by name) | create regions tables |
| `2026_05_06_000002_add_geo_columns_to_committees` | central | `database/migrations` | Membership (legacy, by name) | add geo columns to committees |
| `2026_05_06_000003_add_unique_active_structure_constraint` | central | `database/migrations` | Organisation / tenancy (by name) | add unique active structure constraint |
| `2026_05_07_000000_add_parent_structure_id_column` | central | `database/migrations/landlord` | Organisation / tenancy (by name) | add parent structure id column |
| `2026_05_07_000001_add_governance_snapshot_columns_to_committees` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | add governance snapshot columns to committees |
| `2026_05_07_000001_add_governance_status_to_organisations` | central | `database/migrations` | Organisation / tenancy (by name) | add governance status to organisations |
| `2026_05_07_000001_add_snapshot_columns_to_committees` | central | `database/migrations` | Membership (legacy, by name) | add snapshot columns to committees |
| `2026_05_07_000001_enforce_governance_epoch_integrity` | central | `database/migrations/landlord` | Governance (legacy, by name) | enforce governance epoch integrity |
| `2026_05_07_000002_add_activation_metadata_to_committee_structures` | central | `database/migrations` | Membership (legacy, by name) | add activation metadata to committee structures |
| `2026_05_07_000002_refine_governance_snapshot_semantics` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | refine governance snapshot semantics |
| `2026_05_07_000003_add_code_to_committee_structure_levels` | central | `database/migrations` | Membership (legacy, by name) | add code to committee structure levels |
| `2026_05_07_000004_make_level_column_nullable` | central | `database/migrations` | Organisation / tenancy (by name) | make level column nullable |
| `2026_05_08_000001_create_governance_decisions_table` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | create governance decisions table |
| `2026_05_10_000001_create_committee_governance_projections_table` | central | `database/migrations` | Membership (legacy, by name) | create committee governance projections table |
| `2026_05_10_000002_create_processed_events_table` | central | `database/migrations` | Platform / infrastructure (by name) | create processed events table |
| `2026_05_10_000003_add_governance_snapshot_fields_to_projections` | central | `database/migrations` | Governance (legacy, by name) | add governance snapshot fields to projections |
| `2026_05_10_000004_create_projection_rebuild_runs_table` | central | `app/Contexts/Governance/Infrastructure/Database/Migrations/Landlord` | Governance (context folder) | create projection rebuild runs table |
| `2026_05_10_000005_add_projection_freshness_metadata` | central | `app/Contexts/Governance/Infrastructure/Database/Migrations/Landlord` | Governance (context folder) | add projection freshness metadata |
| `2026_05_10_000010_create_governance_level_definitions_table` | central | `database/migrations` | Organisation / tenancy (by name) | create governance level definitions table |
| `2026_05_10_000011_add_election_type_and_status_to_voter_registrations` | central | `database/migrations` | Election (by name) | add election type and status to voter registrations |
| `2026_05_11_000001_add_version_to_geo_administrative_units` | central | `app/Contexts/Geography/Infrastructure/Database/Migrations/Landlord` | Geography (context folder) | add version to geo administrative units |
| `2026_05_11_213435_fix_election_officers_unique_constraint` | central | `database/migrations` | Election (by name) | fix election officers unique constraint |
| `2026_05_12_000001_create_constitutional_committees_table` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | create constitutional committees table |
| `2026_05_13_000001_add_geo_unit_id_to_committees` | central | `database/migrations` | Membership (legacy, by name) | add geo unit id to committees |
| `2026_05_13_000001_add_residence_geo_unit_id_to_members` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | add residence geo unit id to members |
| `2026_05_13_000003_add_canonical_geo_id_to_committees` | central | `database/migrations` | Membership (legacy, by name) | add canonical geo id to committees |
| `2026_05_13_134247_make_geo_administrative_units_country_code_nullable` | central | `database/migrations` | Geography (legacy, by name) | make geo administrative units country code nullable |
| `2026_05_13_134529_add_organisation_id_to_geo_administrative_units` | central | `database/migrations` | Organisation / tenancy (by name) | add organisation id to geo administrative units |
| `2026_05_13_143004_add_governance_columns_to_committees` | central | `database/migrations` | Membership (legacy, by name) | add governance columns to committees |
| `2026_05_13_143633_make_committees_type_nullable` | central | `database/migrations` | Membership (legacy, by name) | make committees type nullable |
| `2026_05_14_000001_add_residence_geo_unit_id_to_users` | central | `database/migrations` | Identity / users (by name) | add residence geo unit id to users |
| `2026_05_14_000001_create_committee_associations_table` | central | `database/migrations` | Membership (legacy, by name) | create committee associations table |
| `2026_05_14_000001_create_committee_membership_applications_table` | central | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant` | Membership (context folder) | create committee membership applications table |
| `2026_05_14_000002_add_lineage_id_to_committee_associations` | central | `database/migrations` | Membership (legacy, by name) | add lineage id to committee associations |
| `2026_05_16_000000_add_fee_state_to_members_table` | central | `database/migrations` | Membership (legacy, by name) | add fee state to members table |
| `2026_05_16_000000_create_committee_member_projection_table` | central | `database/migrations` | Membership (legacy, by name) | create committee member projection table |
| `2026_05_16_000000_make_organisation_user_id_nullable_in_members` | central | `database/migrations` | Membership (legacy, by name) | make organisation user id nullable in members |
| `2026_05_16_000001_change_committee_id_to_string_in_projection` | central | `database/migrations` | Membership (legacy, by name) | change committee id to string in projection |
| `2026_05_16_000002_add_member_denormalization_to_projection` | central | `database/migrations` | Membership (legacy, by name) | add member denormalization to projection |
| `2026_05_16_000003_add_role_to_committee_member_projection` | central | `database/migrations` | Membership (legacy, by name) | add role to committee member projection |
| `2026_05_16_201226_create_member_directories_table` | central | `database/migrations` | Membership (legacy, by name) | create member directories table |
| `2026_05_19_000001_harden_election_memberships_for_election_only_mode` | central | `database/migrations` | Election (by name) | harden election memberships for election only mode |
| `2026_05_19_211617_add_timezone_to_organisations` | central | `database/migrations` | Organisation / tenancy (by name) | add timezone to organisations |
| `2026_05_19_211659_add_timezone_to_elections` | central | `database/migrations` | Election (by name) | add timezone to elections |
| `2026_05_19_215036_fix_election_memberships_unique_index_mysql_compat` | central | `database/migrations` | Election (by name) | fix election memberships unique index mysql compat |
| `2026_05_20_000001_create_dead_letter_queue_table` | central | `database/migrations` | Platform / infrastructure (by name) | create dead letter queue table |
| `2026_05_20_085627_fix_election_memberships_unique_index_mysql_compat` | central | `database/migrations` | Election (by name) | fix election memberships unique index mysql compat |
| `2026_05_22_000000_add_setup_started_at_to_elections_table` | central | `database/migrations` | Election (by name) | add setup started at to elections table |
| `2026_05_22_000001_add_archived_at_to_elections_table` | central | `database/migrations` | Election (by name) | add archived at to elections table |
| `2026_05_22_000002_add_suspension_fields_to_elections_table` | central | `database/migrations` | Election (by name) | add suspension fields to elections table |
| `2026_05_22_000003_add_suspension_governance_metadata_to_elections_table` | central | `database/migrations` | Election (by name) | add suspension governance metadata to elections table |
| `2026_05_25_000000_add_voter_source_strategy_to_elections` | central | `database/migrations` | Election (by name) | add voter source strategy to elections |
| `2026_05_26_000000_add_constitutional_security_strategy_to_elections` | central | `database/migrations` | Election (by name) | add constitutional security strategy to elections |
| `2026_05_26_000001_create_election_security_events_table` | central | `database/migrations` | Election (by name) | create election security events table |
| `2026_05_26_000002_add_security_articles_snapshot_to_elections` | central | `database/migrations` | Election (by name) | add security articles snapshot to elections |
| `2026_05_27_120000_add_trust_columns_to_elections` | central | `database/migrations` | Election (by name) | add trust columns to elections |
| `2026_05_27_120001_ensure_election_security_events_schema` | central | `database/migrations` | Election (by name) | ensure election security events schema |
| `2026_05_27_120002_add_evaluation_summary_to_election_security_events` | central | `database/migrations` | Election (by name) | add evaluation summary to election security events |
| `2026_05_28_000000_create_constitutional_divergence_tables` | central | `database/migrations` | Governance (legacy, by name) | create constitutional divergence tables |
| `2026_05_30_215300_add_missing_columns_to_demo_codes_table` | central | `database/migrations` | Election (by name) | add missing columns to demo codes table |
| `2026_06_27_000001_create_determinations_table` | central | `app/Contexts/Adjudication/Infrastructure/Database/Migrations/Tenant` | Adjudication (context folder) | create determinations table |
| `2026_07_06_000001_create_inbox_events_table` | central | `database/migrations` | Platform / infrastructure (by name) | create inbox events table |
| `2026_07_08_000001_add_contested_outcome_to_determinations` | central | `app/Contexts/Adjudication/Infrastructure/Database/Migrations/Tenant` | Adjudication (context folder) | add contested outcome to determinations |
| `2026_07_08_000002_create_election_applied_determinations_table` | central | `app/Contexts/Election/Infrastructure/Database/Migrations/Tenant` | Election (context folder) | create election applied determinations table |
| `2026_07_09_000001_create_challenges_table` | central | `app/Contexts/Contestation/Infrastructure/Database/Migrations/Tenant` | Contestation (context folder) | create challenges table |
| `2026_07_10_000001_add_provenance_to_outbox_events` | central | `database/migrations` | Platform / infrastructure (by name) | add provenance to outbox events |
| `2026_07_30_000001_create_adjudication_processes_table` | central | `app/Contexts/Adjudication/Infrastructure/Database/Migrations/Tenant` | Adjudication (context folder) | create adjudication processes table |
| `2026_08_03_000001_add_issuance_context_to_adjudication_processes_table` | central | `app/Contexts/Adjudication/Infrastructure/Database/Migrations/Tenant` | Adjudication (context folder) | add issuance context to adjudication processes table |
| `2026_09_14_081219_add_last_login_at_to_users_table` | central | `database/migrations` | Identity / users (by name) | add last login at to users table |
| `2026_10_04_000001_add_voter_admission_policy_to_elections_table` | central | `database/migrations` | Election (by name) | add voter admission policy to elections table |
| `2026_10_04_000002_add_admission_evidence_fields_to_voter_verifications_table` | central | `database/migrations` | Election (by name) | add admission evidence fields to voter verifications table |
| `2026_10_06_000001_create_voter_ip_verifications_table` | central | `database/migrations` | Election (by name) | create voter ip verifications table |
| `2026_10_06_000002_add_ip_verification_enabled_to_elections` | central | `database/migrations` | Election (by name) | add ip verification enabled to elections |
| `2026_10_06_000003_add_ip_binding_enabled_to_elections` | central | `database/migrations` | Election (by name) | add ip binding enabled to elections |
| `2026_10_09_100000_create_org_membership_tables` | central | `database/migrations` | Membership (new model, by name) | create org membership tables |
| `2026_10_12_000001_replace_voter_slugs_pair_unique_with_active_partial_index` | central | `database/migrations` | Election (by name) | replace voter slugs pair unique with active partial index |
