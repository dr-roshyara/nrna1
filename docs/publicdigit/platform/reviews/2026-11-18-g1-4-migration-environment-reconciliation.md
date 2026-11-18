# G1-4: migration environment reconciliation: Election production, new contexts, development (2026-11-18)

**For:** the Human Arb Chief. **By:** Claude (Session A). **Under:** D-288, D-289.
**Builds on:** `2026-11-18-g1-4-architecture-based-migration-readiness-review.md` (classification, technical review) and its appendix inventory. This document adds **where each migration runs and what is known about its production execution.**

> **Repository and documentation only.** No migration file, manifest entry, key or signature was changed. The baseline stays unsigned; production migrations stay locked (D-288).

## 1. In plain language

- **Election is live in production; Membership is still in development** (your statement, D-289).
- **However, the new contexts' migrations and the old Membership migrations are not in a separate database.**
  - In this repository, every central migration (Election, legacy Membership, Reference Geography, Identity, the new Membership ledger) runs on **one central database**, through one `php artisan migrate`.
  - No migration names its own connection: verified, 0 of 267.
- **So "Membership is in development" tells us the feature is not used in production. It does not tell us whether its tables were created in the production database.**
  - They were created if production was migrated from this repository after the migration's date.
  - Nothing technically stopped that before 2026-11-16, when the control was built.
- **This answers the architect's question from the repository.** The Election production system and the legacy Membership tables use **the same database**, if production is deployed from this repository's migration paths.
- **What this means for F-1 (fee waiver).** The migration updates the legacy `members` table.
  - With no Membership data in production, the table is **empty**, and the update changes **0 rows**, whether it has already run or runs later.
  - **The risk exists only if member rows are in `members` when it runs.** That could happen through a data import before deployment, or in a non-production database holding real data.
- **F-2 (`false` table)** creates an empty table on the central database, the Election production database.

## 2. The three environments

| Environment | What it is | Migrations | Production execution |
|---|---|---|---|
| **E1: Election production** (live; its history must be respected) | the central production database | **218** central migrations not in E2 (see §3) | **NOT VERIFIED** |
| **E2: new PublicDigit contexts** (not in production) | the same central database (36), and the organisation-database set (13) | **49** | E2 central: functionality not in production; **schema execution NOT VERIFIED** (shared database). E2-org: **not run** (no operational organisation database, D-235, D-236) |
| **E3: development and testing** | local and isolated PostgreSQL harnesses | all 267 | verified by tests (2026-11-18 runs) |

## 3. Groups (all 267; the full list is in §6)

| Group | Class (Q-C applied) | Count | Production execution status |
|---|---|---|---|
| E1-election: live Election product | **L** | **109** | NOT VERIFIED; respect its history |
| E1-foundation: accounts, organisations, roles and permissions used by Election | B | 24 | NOT VERIFIED; respect its history |
| E1-legacy-feature: legacy Membership, committees, governance projections, finance, newsletter, legacy geography | B | 74 | feature not in production (D-289); **schema execution NOT VERIFIED** |
| E1-shared: messaging and framework infrastructure | D | 6 | NOT VERIFIED |
| E1-unknown: owner unresolved | E | 5 | NOT VERIFIED |
| E2: new contexts, central database (Membership ledger 11, Reference Geography 10, Identity 4, Adjudication 4, Contestation 1, Election determinations 1, Platform 5) | A 31 / D 5 | 36 | functionality not in production; schema execution NOT VERIFIED |
| E2-org: organisation-database set | A 10 / D 3 | 13 | not run |

**Note on the E2 count:** the 41 class A total = 31 central + 10 organisation-set rows.

**Reconciliation:**
- by group, 109 + 24 + 74 + 6 + 5 + 36 + 13 = **267**;
- by class after Q-C, L 109 + B 98 + D 14 + E 5 + A 41 = **267**.

**Q-C applied (D-289):**
- 109 rows move from B to **L**;
- B now holds **98** retired-legacy and foundation rows.

Group assignment was by the tables each migration touches, with five rows assigned by reading them:
- `2026_03_20_205443` → L;
- `2026_04_15_140049` → legacy feature (`members`);
- `2026_04_19_000001_convert_all_enums…` → L (it alters Election tables, legacy Membership tables and contributions);
- `2026_05_06_000003` → legacy feature;
- `2026_05_07_000001_enforce_governance_epoch_integrity` → legacy feature.

## 4. F-1 and F-2 after D-289

| Item | Database | Effect if the table is empty | Effect with data | Status |
|---|---|---|---|---|
| **F-1** `2026_04_15_140049` (PBDIGIT-386) | central (shared with Election) | **none** (0 rows updated) | waives every active member's unpaid fee, irreversibly | option A: production state first. **A one-query check answers it** (§5) |
| **F-2** `2026_05_19_215036` (PBDIGIT-387) | central (the Election production database) | creates an empty table `false` | same | option A: production state first; then no-op (if pending) or a forward removal (if applied) |

**Engineering observation (not a decision).** Membership is in development, so there are no member rows. That makes **neutralising F-1 now low-risk and cheap**: no production data depends on it.
- Editing a migration that has **already run** in production only changes its recorded hash. The guard checks *pending* migrations; this is to be confirmed when that change is designed.
- **That is a separate, authorised, test-first change.** It is not done here.

## 5. Production evidence: now much smaller

Session A asks only for what the repository cannot establish. Three read-only facts from the production central database:

1. **Engine and version** (`SELECT version();`). Every new-context migration is PostgreSQL-only, and `config/database.php` falls back to `mysql` when `DB_CONNECTION` is unset.
2. **The applied migrations:** `SELECT migration, batch FROM migrations ORDER BY id;`.
3. **Whether `members` holds rows:** `SELECT count(*) FROM members;` (a number only; no personal data). This settles F-1's risk.

No Membership production records are requested: D-289 says there are none. No organisation databases exist.

## 6. Full environment list (267 rows)

The class column applies Q-C (**L** = live Election product). The technical review of each row is in the appendix inventory of the architecture-based review.

| Manifest entry | Scope | Class (after Q-C: L = live Election product) | Environment group | Production execution status |
|---|---|---|---|---|
| `2022_10_02_113256_create_income_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2025_01_01_000001_create_countries_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2025_01_01_000002_create_geo_administrative_units_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_01_14_000003_extend_level_range_add_continents` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_01_16_000002_create_committees_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_01_16_000003_create_committee_assignments_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_01_16_000004_create_role_hierarchy_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_01_16_000005_create_role_localizations_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_01_16_000006_create_committee_role_mappings_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_03_05_000001_create_uuid_organisations_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_03_05_000002_create_uuid_users_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_03_05_000003_create_user_organisation_roles_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_03_05_000004_create_uuid_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_05_000005_create_uuid_posts_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_05_000006_create_uuid_candidacies_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_05_000007_create_uuid_codes_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_05_000008_create_uuid_voter_registrations_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_05_000009_create_uuid_voter_slugs_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_05_000010_create_uuid_voter_slug_steps_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_05_000011_create_uuid_votes_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_05_000012_create_uuid_results_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_05_000013_create_uuid_demo_tables` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_05_000014_create_standard_laravel_tables` | central | D | E1-shared: platform infrastructure on the central database | NOT VERIFIED |
| `2026_03_05_000015_create_spatie_permission_tables` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_03_06_111241_update_demo_votes_add_receipt_hash_and_participation_proof` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_06_113127_update_votes_add_verification_columns` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_06_add_position_order_to_demo_posts` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_07_000001_create_priority1_tables` | central | E | E1-unknown: central database, owner unresolved | NOT VERIFIED |
| `2026_03_07_145528_create_organisation_users_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_03_07_145529_create_members_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_03_07_145529_create_voters_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_07_145530_add_voter_id_to_codes_and_voter_slugs` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_07_152934_add_voting_step_columns_to_voter_slugs` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_07_203926_refactor_demo_codes_semantic_naming` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_07_221941_add_election_id_to_voter_slug_steps` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_07_224500_add_missing_voting_state_columns_to_demo_codes` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_07_234510_add_voting_code_to_demo_codes` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_07_add_organisation_isolation_to_priority1_models` | central | E | E1-unknown: central database, owner unresolved | NOT VERIFIED |
| `2026_03_08_000431_add_device_fingerprint_to_demo_codes` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_000527_add_voting_time_in_minutes_to_demo_codes` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_000756_remove_voting_time_min_from_demo_codes` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_001030_add_voting_time_in_minutes_to_voter_slugs` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_001100_remove_voting_time_min_from_voter_slugs` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_001200_add_voting_step_columns_to_demo_voter_slugs` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_001300_add_anonymity_and_fraud_detection_to_demo_votes` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_080218_add_expired_status_to_voter_slugs` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_104633_add_session_name_and_voting_slug_to_demo_codes` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_104658_add_session_name_and_voting_slug_to_codes` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_113000_add_step_data_to_voter_slug_steps` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_140000_add_missing_columns_to_demo_candidacies` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_141742_add_client_ip_to_codes_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_163734_create_demo_results_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_164029_add_receipt_hash_to_results_tables` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_171418_align_demo_votes_with_votes_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_192306_extend_candidate_columns_to_text` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_08_232312_fix_demo_codes_unique_key_include_user_id` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_09_000000_add_election_id_to_demo_voter_slug_steps` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_10_000000_fix_demo_votes_candidate_columns_size` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_10_000001_add_step_data_to_demo_voter_slug_steps` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_10_000002_add_id_to_demo_voter_slug_steps` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_11_000000_add_no_vote_to_results_tables` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_16_155012_create_member_import_jobs_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_03_17_213211_add_composite_unique_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_17_213212_create_election_memberships_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_17_220000_add_expires_at_index_to_election_memberships_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_19_214205_create_election_officers_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_20_205442_add_results_published_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_20_205443_convert_legacy_commission_roles_to_officers` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_21_235637_add_onboarded_at_to_users_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_03_22_000001_add_voted_fields_to_election_memberships` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_22_213421_add_suspension_proposal_columns_to_election_memberships` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_23_170035_add_demo_code_columns_to_codes_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_23_202745_add_images_to_candidacies_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_24_205317_create_candidacy_applications_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_24_224518_add_photo_to_candidacy_applications_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_25_000001_add_candidacy_id_to_candidacy_applications_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_25_210316_make_code1_nullable_in_codes_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_27_190121_add_no_vote_option_to_votes_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_03_28_185033_add_logo_to_organisations_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_04_02_000001_create_organisation_invitations_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_04_03_155706_create_membership_types_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_03_155707_create_membership_fees_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_03_155708_create_membership_renewals_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_03_155709_add_ended_fields_to_members_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_03_155710_create_membership_applications_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_03_155711_add_ended_status_to_members_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_04_113506_add_membership_dashboard_indexes` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_05_000001_add_fees_status_to_members_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_05_000002_add_grants_voting_rights_to_membership_types_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_05_000003_create_organisation_participants_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_04_05_000004_add_membership_type_id_to_members_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_06_000001_add_firstname_lastname_to_users_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_04_06_082448_add_participant_fields_to_organisation_invitations_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_04_06_090741_create_organisation_newsletters_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_06_090742_create_newsletter_recipients_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_06_090744_create_newsletter_audit_logs_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_06_090745_add_newsletter_fields_to_members_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_06_100000_create_newsletter_attachments_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_06_200001_add_education_profession_to_users_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_04_06_200002_make_public_fields_nullable_on_membership_applications` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_07_000001_create_public_demo_sessions_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_08_000001_add_vote_completed_at_to_voter_slugs` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_11_000001_create_contributions_tables` | central | E | E1-unknown: central database, owner unresolved | NOT VERIFIED |
| `2026_04_11_000002_add_community_attestation_proof_type` | central | E | E1-unknown: central database, owner unresolved | NOT VERIFIED |
| `2026_04_12_000001_add_election_settings_columns` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_12_000002_add_remaining_settings_to_elections` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_12_000003_create_voter_verifications_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_12_000004_add_voter_verification_mode_to_elections` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_13_000000_make_vote_hash_nullable` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_15_120000_add_uses_full_membership_to_organisations` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_04_15_140049_backfill_active_members_fees_status_to_exempt` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_15_204144_create_voter_invitations_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_16_063404_add_index_to_organisation_users_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_17_000001_add_organisation_fields_to_incomes_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_18_add_newsletter_columns_to_users` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_04_19_000000_add_audience_to_organisation_newsletters` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_19_000000_add_status_to_demo_voter_slugs` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_19_000001_convert_all_enums_to_varchar_for_postgresql` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_19_000001_drop_legacy_demo_codes_columns` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_19_000001_update_newsletter_recipients_for_segmentation` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_04_19_000002_fix_demo_voter_slug_steps_id_column` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_20_180659_add_integrity_columns_to_votes` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_20_214903_add_results_published_at_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_20_214908_create_receipt_codes_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_21_181032_add_election_state_machine_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_21_185000_add_rejection_reason_to_candidacies_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_22_000001_create_election_state_transitions_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_22_000002_create_election_audit_logs_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_22_000003_add_locking_columns_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_25_000001_add_business_condition_columns_to_elections` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_26_004809_add_state_column_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_26_012325_add_approval_fields_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_26_add_committee_role_to_election_memberships` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_27_200451_add_expected_voter_count_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_04_27_215422_add_is_super_admin_to_users_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_04_27_220725_replace_is_super_admin_with_platform_role` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_04_29_182744_add_is_committee_member_to_users_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_04_29_190020_add_voting_time_columns_to_demo_voter_slugs_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_01_add_default_language_to_organisations` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_05_03_000001_create_membership_payments_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_03_140057_add_personal_info_to_members_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_04_000001_add_geographic_scope_to_organisations` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_05_04_000001_create_outbox_events_table` | central | D | E1-shared: platform infrastructure on the central database | NOT VERIFIED |
| `2026_05_04_000002_add_unique_transaction_reference_constraint` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_04_000003_add_amount_currency_to_membership_fees` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_04_add_metadata_to_incomes_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_05_000001_add_slug_to_committees_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_05_000002_add_geographic_levels_to_organisations` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_05_06_000001_create_committee_structures_tables` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_06_000001_create_regions_tables` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_06_000002_add_geo_columns_to_committees` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_06_000003_add_unique_active_structure_constraint` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_07_000000_add_parent_structure_id_column` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_07_000001_add_governance_snapshot_columns_to_committees` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_07_000001_add_governance_status_to_organisations` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_05_07_000001_add_snapshot_columns_to_committees` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_07_000001_enforce_governance_epoch_integrity` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_07_000002_add_activation_metadata_to_committee_structures` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_07_000002_refine_governance_snapshot_semantics` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_07_000003_add_code_to_committee_structure_levels` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_07_000004_make_level_column_nullable` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_08_000001_create_governance_decisions_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_10_000001_create_committee_governance_projections_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_10_000002_create_processed_events_table` | central | D | E1-shared: platform infrastructure on the central database | NOT VERIFIED |
| `2026_05_10_000003_add_governance_snapshot_fields_to_projections` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_10_000004_create_projection_rebuild_runs_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_10_000005_add_projection_freshness_metadata` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_10_000010_create_governance_level_definitions_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_10_000011_add_election_type_and_status_to_voter_registrations` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_11_000001_add_version_to_geo_administrative_units` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_11_213435_fix_election_officers_unique_constraint` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_12_000001_create_constitutional_committees_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_13_000001_add_geo_unit_id_to_committees` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_13_000001_add_residence_geo_unit_id_to_members` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_13_000003_add_canonical_geo_id_to_committees` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_13_134247_make_geo_administrative_units_country_code_nullable` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_13_134529_add_organisation_id_to_geo_administrative_units` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_13_143004_add_governance_columns_to_committees` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_13_143633_make_committees_type_nullable` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_14_000001_add_residence_geo_unit_id_to_users` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_05_14_000001_create_committee_associations_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_14_000001_create_committee_membership_applications_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_14_000002_add_lineage_id_to_committee_associations` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_16_000000_add_fee_state_to_members_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_16_000000_create_committee_member_projection_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_16_000000_make_organisation_user_id_nullable_in_members` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_16_000001_change_committee_id_to_string_in_projection` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_16_000002_add_member_denormalization_to_projection` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_16_000003_add_role_to_committee_member_projection` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_16_201226_create_member_directories_table` | central | B | E1-legacy-feature: legacy Membership / committee / governance / finance / newsletter / geography, same central database | feature not in production (Principal: Membership is in development); schema execution NOT VERIFIED |
| `2026_05_19_000001_harden_election_memberships_for_election_only_mode` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_19_211617_add_timezone_to_organisations` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_05_19_211659_add_timezone_to_elections` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_19_215036_fix_election_memberships_unique_index_mysql_compat` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_20_000001_create_dead_letter_queue_table` | central | D | E1-shared: platform infrastructure on the central database | NOT VERIFIED |
| `2026_05_20_085627_fix_election_memberships_unique_index_mysql_compat` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_22_000000_add_setup_started_at_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_22_000001_add_archived_at_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_22_000002_add_suspension_fields_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_22_000003_add_suspension_governance_metadata_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_25_000000_add_voter_source_strategy_to_elections` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_26_000000_add_constitutional_security_strategy_to_elections` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_26_000001_create_election_security_events_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_26_000002_add_security_articles_snapshot_to_elections` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_27_120000_add_trust_columns_to_elections` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_27_120001_ensure_election_security_events_schema` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_27_120002_add_evaluation_summary_to_election_security_events` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_05_28_000000_create_constitutional_divergence_tables` | central | E | E1-unknown: central database, owner unresolved | NOT VERIFIED |
| `2026_05_30_215300_add_missing_columns_to_demo_codes_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_06_27_000001_create_determinations_table` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_07_06_000001_create_inbox_events_table` | central | D | E1-shared: platform infrastructure on the central database | NOT VERIFIED |
| `2026_07_08_000001_add_contested_outcome_to_determinations` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_07_08_000002_create_election_applied_determinations_table` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_07_09_000001_create_challenges_table` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_07_10_000001_add_provenance_to_outbox_events` | central | D | E1-shared: platform infrastructure on the central database | NOT VERIFIED |
| `2026_07_30_000001_create_adjudication_processes_table` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_08_03_000001_add_issuance_context_to_adjudication_processes_table` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_09_14_081219_add_last_login_at_to_users_table` | central | B | E1-foundation: shared legacy foundation (accounts, organisations, roles) used by Election | NOT VERIFIED (respect the production history) |
| `2026_10_04_000001_add_voter_admission_policy_to_elections_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_10_04_000002_add_admission_evidence_fields_to_voter_verifications_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_10_06_000001_create_voter_ip_verifications_table` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_10_06_000002_add_ip_verification_enabled_to_elections` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_10_06_000003_add_ip_binding_enabled_to_elections` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_10_09_100000_create_org_membership_tables` | central | A | E2: new PublicDigit context, central database | functionality not in production (Principal: Membership is in development); schema execution on the shared central database NOT VERIFIED |
| `2026_10_12_000001_replace_voter_slugs_pair_unique_with_active_partial_index` | central | L | E1-election: live Election product | NOT VERIFIED (respect the production history) |
| `2026_11_02_180000_normalise_org_membership_commands` | central | A | E2: new PublicDigit context, central database | functionality not in production (Principal: Membership is in development); schema execution on the shared central database NOT VERIFIED |
| `2026_11_03_120000_extend_org_membership_facts_for_corrections` | central | A | E2: new PublicDigit context, central database | functionality not in production (Principal: Membership is in development); schema execution on the shared central database NOT VERIFIED |
| `2026_11_12_130000_create_org_membership_ledger_clocks_table` | central | A | E2: new PublicDigit context, central database | functionality not in production (Principal: Membership is in development); schema execution on the shared central database NOT VERIFIED |
| `2026_11_13_100000_create_identity_minimal_persons_and_context_refs` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_13_120000_create_refgeo_publication_stream` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_13_130000_create_refgeo_revisions` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_13_140000_freeze_refgeo_claims_with_before_images` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_13_150000_close_published_refgeo_revisions` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_13_170000_create_platform_served_organisations` | central | D | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_13_180000_create_refgeo_candidates` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_13_181000_one_candidate_per_proposed_revision` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_13_190000_create_refgeo_objections` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_14_100000_add_refgeo_governance_notices` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_14_110000_refgeo_findings_resolved_once` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_14_300000_create_organisation_identity` | organisation | D | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_14_300100_create_org_membership_ledger` | organisation | A | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_14_300200_create_ledger_clock_on_organisation_identity` | organisation | A | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_14_300300_create_ledger_readiness_function` | organisation | A | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_14_300400_create_outbox_events` | organisation | D | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_14_310000_add_founding_application_to_platform_served_organisations` | central | D | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_14_320000_create_organisation_jobs_table` | central | D | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_15_300500_add_renew_to_org_membership_facts` | organisation | A | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_15_300600_add_suspend_restore_to_org_membership_facts` | organisation | A | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_15_300700_create_org_membership_scheduled_resignations` | organisation | A | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_15_330000_create_platform_technical_operations` | central | D | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_15_340000_add_renew_to_org_membership_facts` | central | A | E2: new PublicDigit context, central database | functionality not in production (Principal: Membership is in development); schema execution on the shared central database NOT VERIFIED |
| `2026_11_15_350000_add_suspend_restore_to_org_membership_facts` | central | A | E2: new PublicDigit context, central database | functionality not in production (Principal: Membership is in development); schema execution on the shared central database NOT VERIFIED |
| `2026_11_15_360000_create_org_membership_scheduled_resignations` | central | A | E2: new PublicDigit context, central database | functionality not in production (Principal: Membership is in development); schema execution on the shared central database NOT VERIFIED |
| `2026_11_15_610000_create_identity_issued_references` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_15_620000_create_identity_claims_and_bindings` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_15_630000_identity_redemption_and_claim_cleanup_safety` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_16_300500_create_platform_migration_executions` | organisation | D | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_16_300800_add_correct_value_unlimited_to_org_membership_facts` | organisation | A | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_16_300900_create_org_membership_push_receipts` | organisation | A | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_16_301000_hold_future_governance_parts` | organisation | A | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_16_370000_add_correct_value_unlimited_to_org_membership_facts` | central | A | E2: new PublicDigit context, central database | functionality not in production (Principal: Membership is in development); schema execution on the shared central database NOT VERIFIED |
| `2026_11_16_380000_create_platform_migration_executions` | central | D | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_16_390000_create_org_membership_push_receipts` | central | A | E2: new PublicDigit context, central database | functionality not in production (Principal: Membership is in development); schema execution on the shared central database NOT VERIFIED |
| `2026_11_16_400000_add_refgeo_claims_slot_key_trigram_index` | central | A | E2: new PublicDigit context, central database | functionality not in production (file gate: development / test only); schema execution on the shared central database NOT VERIFIED |
| `2026_11_16_410000_hold_future_governance_parts` | central | A | E2: new PublicDigit context, central database | functionality not in production (Principal: Membership is in development); schema execution on the shared central database NOT VERIFIED |
| `2026_11_17_301100_add_grouped_renewal_receipts` | organisation | A | E2-org: new context, organisation-database set (provisioning only; never on the central database) | NOT RUN in production: no operational organisation database exists (D-235, D-236) |
| `2026_11_17_420000_add_grouped_renewal_receipts` | central | A | E2: new PublicDigit context, central database | functionality not in production (Principal: Membership is in development); schema execution on the shared central database NOT VERIFIED |

**Traceability:** D-235 · D-236 · D-288 · D-289 · PBDIGIT-359 · PBDIGIT-386 · PBDIGIT-387 · the architecture-based review and its appendix.
