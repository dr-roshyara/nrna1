# Governance (new model): developer guide

The new Governance model (D-277) lives in `app/Contexts/Governance/{Domain,Application,Infrastructure}/Organisational/`. It sits beside the **frozen legacy** committee, authority and approval code; the legacy code is documented in `developer_guide/governance_context/` and must not be extended. No imports cross between the two (guard: `tests/Architecture/GovernanceOrganisationalPurityTest.php`).

| # | Guide | Step |
|---|---|---|
| 01 | [S3-1a-1: value objects and the Organ aggregate](01_s3_1a_1_organ.md) | 2026-11-18, D-294 |
| 02 | [S3-1a-2: Position and Tenure](02_s3_1a_2_position_and_tenure.md) | 2026-11-18, D-294 |
| 03 | [S3-1a-3: Resolution, Part, CompetenceEvaluation, Correction](03_s3_1a_3_resolution_and_competence.md) | 2026-11-18, D-294 |
| 04 | [S3-1b-1: ports, recording pipeline, founding registrar](04_s3_1b_1_ports_pipeline_and_founding_registrar.md) | 2026-11-18, D-297 |
| 05 | [S3-1b-2: organ, office and term commands](05_s3_1b_2_organ_position_tenure_commands.md) | 2026-11-18, D-296, D-297 |
| 06 | [S3-1b-3: RecordResolution and ResolutionRecorded](06_s3_1b_3_record_resolution.md) | 2026-11-18, D-297 |
| 07 | [S3-1b correction: competent basis; joint committees only by resolution](07_s3_1b_fix_competent_basis_and_joint_committees.md) | 2026-11-18, D-300 … D-302 |
| 08 | [S3-1b correction: no end, detachment or abolition before recorded facts](08_s3_1b_fix_temporal_integrity.md) | 2026-11-18, D-304 … D-306 |
| 09 | [S3-1b correction B-1: one attachment period per unit at a time](09_s3_1b_fix_one_attachment_period_per_unit.md) | 2026-11-19, independent review B-1, Principal Option A |
| 10 | [S3-1c step 1: rebuilding aggregates from stored facts](10_s3_1c_1_reconstitution.md) | 2026-11-19, D-332, D-335 |
| 11 | [S3-1c step 2: the PostgreSQL store and the one-transaction command](11_s3_1c_2_postgres_store_and_command_transaction.md) | 2026-11-19, D-333 (1), D-335 |
| 12 | [S3-1c step 3: concurrency, database uniqueness and the routed store](12_s3_1c_3_concurrency_uniqueness_and_routing.md) | 2026-11-19, F-1, D-335 |
| 13 | [S3-1c step 4: the DecisionLog and governanceClosedThrough](13_s3_1c_4_decision_log_and_closed_through.md) | 2026-11-19, D-216 (1), D-335 |
| 14 | [S3-1c step 5: the outbox, the relay and idempotent receivers](14_s3_1c_5_outbox_relay_and_idempotent_receivers.md) | 2026-11-19, D-333, D-335 |
| 15 | [S3-1c step 6: the interim root-unit UnitsAsAt, and the N-1 tests](15_s3_1c_6_interim_root_unit_and_n1_tests.md) | 2026-11-19, D-276, D-280, D-335 |
| 16 | [S3-1c F-01: the decision transaction (A2) and no late office or term (Option A)](16_s3_1c_f01_decision_transaction_and_late_recording.md) | 2026-11-20, D-337 |
| 17 | [S3-1d-1: the knowledge boundary every Governance query reads](17_s3_1d_1_knowledge_boundary_for_queries.md) | 2026-11-23, D-216 A-01, D-357 |
| 18 | [S3-1d-2: AuthorityCheck for the newsletter editor and the forum moderator](18_s3_1d_2_authority_check_for_functional_offices.md) | 2026-11-23, D-358, D-359 |
| 20 | [S3-1d-4: ParticipationRuleAsAt (K-7), the platform default (D-161)](20_s3_1d_4_participation_rule_as_at.md) | 2026-11-26; **accepted for development and test (D-368)**; GQ-3 per D-366 |
| 21 | [First working journey S-1: the founding registrar's recording authority (G-1)](21_fwj_s1_founding_registrar_recording_authority.md) | 2026-11-26, D-393; **accepted for development and test and merged (D-395, `8eb3aab7b`)**; not bound |
| 22 | [First working journey S-2a-1: recording a register-package attestation (G-4)](22_fwj_s2a_1_register_package_attestation.md) | 2026-11-26, D-400; **accepted for development and test and merged (D-402, `18da41b08`)**; character set D-401; no migration, not bound |
| 23 | [First working journey S-2a-2: the G-4 read side (attestation lookup and `record-attested-membership` authority)](23_fwj_s2a_2_g4_read_side.md) | 2026-11-27, plan rev 6 accepted and implementation go (**D-409**), D-403 … D-408; implemented on branch `governance/fwj-s2a-2-g4-read-side`; independent implementation review ACCEPTABLE WITH NON-BLOCKING FINDINGS, **IR-1 … IR-6 remediated**; **accepted for development and test and merged (D-410, `7d029ebaf`)**; no migration, no new binding |
| 24 | [PL-13 P3a: `GovernanceDays`, the one conversion between a calendar date and a Governance Day](24_pl13_p3a_governance_days.md) | 2026-11-27, D-412, D-415; plan Rev 2.3 accepted (**D-421**), P3a go; implemented on branch `governance/pl13-p3a-governance-days`; independent review ACCEPT WITH CHANGES, findings fixed (`62cf6214e`); **accepted for development and test (D-422)**; **merged (`3ef8b165b`) and verified in the main tree**; no migration, no binding |
| 25 | [GB-1: the filed founding documents and the recording-authority binding](25_gb1_filed_founding_documents.md) | 2026-11-27, D-148, D-340, D-431; independent review ACCEPT WITH CHANGES, followed up (`26c0f717a`); **accepted for development and test (D-432)**; **merged (`ff7adc131`) and verified in the main tree**; production locked by D-288 (verified) |
| 26 | [GB-4: the by-package read of register attestations, and C-2's conflict refusal](26_gb4_by_package_conflict_read.md) | 2026-11-28, D-397, D-403, D-443; implemented on branch `governance/gb4-by-package-conflict-read`; independent review ACCEPT WITH CHANGES, **GB4-1 … GB4-11 followed up test-first**; **accepted for development and test (D-444)**; **merged (`990143a44`) and verified in the main tree**; no migration |
| 27 | [G-1b: the Newsletter participation entry, and K-7's explicit verdict (D-368 F5/F6)](27_g1b_newsletter_participation_rule.md) | 2026-12-11, PBDIGIT-447 (G-1b), plan Rev 2.8 (D-551); **GO-3 (D-552); implemented test-first on branch `governance/pbdigit447-g1b`; awaiting independent review and acceptance; not merged** |

**Plan:** `docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md` (approved D-278).
**Status:** S3-1a **accepted** (D-295). S3-1b **implemented**, corrected under D-300 … D-302, D-304 … D-306 and B-1 (2026-11-19), and **accepted for development and test (D-328, 2026-11-19; B-1 closed after independent re-review)**. **S3-1c (guides 10 … 15) implemented and tested 2026-11-19 (D-335); awaiting independent review and Principal acceptance.** S3-1c … S3-1e are **not authorised**.
