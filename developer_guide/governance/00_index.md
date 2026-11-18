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

**Plan:** `docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md` (approved D-278).
**Authorised so far:** S3-1a only (D-294). S3-1b … S3-1e need their own go.
