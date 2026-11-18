# Governance S3-1b (application layer): acceptance review

| | |
|---|---|
| **Date** | 2026-11-18 |
| **Subject** | PBDIGIT-389 step **S3-1b**: commits `304fe9512` (S3-1b-1), `c067ccc12` (S3-1b-2), `22a763645` (S3-1b-3), fixes `ec7230777` (D-300, D-301) and `2965ea623` (D-304 … D-306) |
| **⚠ Independence** | **SELF-REVIEW.** Session A implemented S3-1b and wrote this review. It is an AI repository review, **not an independent and not an external review.** An independent review needs a different reviewer (Session B, a fresh reviewer, or a human). |
| **Authority** | D-297 (S3-1b go), D-300 … D-306; S3-1a accepted (D-295) |
| **Finding** | **`READY_FOR_PRINCIPAL_ACCEPTANCE`** for the application layer, with the residuals in §4. No blocking finding. |
| **Not decided here** | Acceptance. Only the Principal accepts S3-1b. Register row GOV-02 stays `TESTED_AWAITING_REVIEW`. |

## 1. What S3-1b is, in business terms

The commands through which an organisation records who its committees are, which offices they have, who holds them, and the resolutions that justify it, including how the very first registrar is established from the founding documents (D-148). Every command first asks whether the person recording it may record it; it does not yet store anything durably (that is S3-1c) and does not yet answer "may this person act?" for other contexts (that is S3-1d).

## 2. Tests re-run today

| Command | Result |
|---|---|
| `phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational` (S3-1b) | **80 tests, 353 assertions, OK** |
| same, `tests/Unit/Contexts/Governance/Domain/Organisational` (S3-1a) | **70 tests, 247 assertions, OK** |
| `tests/Architecture/GovernanceOrganisationalPurityTest.php` | **5 tests OK** |
| `tests/Architecture/GovernanceDomainPurityTest.php` | **27 tests OK** |
| `tests/Unit/Contexts/Governance` as a whole without the project configuration | 13 errors, all in the legacy `GeoUnitQueryFilterTest` / `GovernanceGeoUnitResponseTest`: the database-safety guard refuses to boot Laravel outside `APP_ENV=testing`. **With the project configuration: 13 tests pass.** Environment refusal, not S3-1b. |

## 3. Requirement → implementation → test

| Requirement | Implementation | Test evidence | Finding |
|---|---|---|---|
| Registrar bootstrap only from filed founding evidence and statutes; one per organisation (D-148) | `BootstrapFoundingRegistrarHandler` | `BootstrapFoundingRegistrarTest` (7: filed evidence, statutes required, only one, replay, another organisation's documents do not count, fingerprint) | met |
| No authority by default; `Refused` records nothing; **`Undetermined` waits and records nothing** | `RecordingPipeline` + `RecordingAuthorityPort` | `a_refused_recording_authority_records_nothing`, `an_undetermined_recording_authority_waits_and_records_nothing`, `a_recording_command_without_an_authority_port_is_a_programming_error` | met |
| Idempotency: same key + same command = replay; same key + other command = refused; refusals are not remembered | `IdempotencyKey`, fingerprint | `the_same_key_…` (2), `an_application_refusal_records_nothing_and_a_retry_is_evaluated_again`, `a_refused_backdated_command_is_not_remembered_…`, fingerprint tests in each command test | met |
| Tenant isolation | keys and lookups per organisation | `keys_are_scoped_per_organisation`, `another_organisations_documents_do_not_count`, `every_command_refuses_a_resolution_unknown_in_this_organisation_…`, `the_tenure_double_ignores_ids_of_another_organisation` | met (at the port level; database isolation is S3-1c) |
| One commit per command, domain rule violations named | pipeline: decide, then commit once | `an_authorised_command_is_committed_once_with_its_events_and_the_authority_evidence`, `a_domain_rule_violation_is_a_refusal_naming_the_rule_and_records_nothing` | met |
| D-145 (ending a committee ends its offices) applied in one act; reasons are rule effects, never caller claims | `EndOrganHandler`, `OrganEndEffect` | `d66_and_d145_reasons_are_rule_effects_never_claimed_by_a_caller`, `d145_skips_an_office_already_abolished_…` | met |
| A term needs a live committee and a basis; exclusive office has one holder; ended term never revived; vacancy needs a decision (D-24) | `StartTenureHandler`, `EndTenureHandler` | `gap3_a_term_cannot_start_after_its_organ_ended`, `g_i1_…`, `d24_…` (2) | met (backlog gap "term after committee ended" **closed**) |
| `ResolutionRecorded` emitted (D-157 GTS §6.3) | `RecordResolutionHandler` | `a_resolution_is_recorded_with_its_asserted_evidence_and_announced` | met (backlog gap **closed**) |
| D-300: only worked-out or asserted competence is a basis | `BasisResolver` | `CompetentBasisTest` d300 × 4, `an_empty_resolution_part_cannot_be_recorded_…` | met |
| D-301: a joint committee changes only by a competent resolution | `JointCommitteeBasis` | `CompetentBasisTest` d301 × 5 | met |
| D-304 … D-306: no backdated end, detachment or abolition before later recorded facts | domain `Violation::LaterFactRecorded` | `BackdatedActsTest` (6) | met |
| Laravel-free application layer; no legacy import either way | — | purity guards (§2) | met |
| Each step RED → GREEN with a guide | guides `developer_guide/governance/04` … `08` | recorded per step in PBDIGIT-389 | met (as recorded by the implementing session) |

## 4. Findings

| # | Finding | Class |
|---|---|---|
| F-1 | **Concurrency and transactions are not exercised:** S3-1b runs against in-memory doubles. Two simultaneous commands on one committee are serialised only once S3-1c provides the store and its locking. | **Accepted residual risk** (belongs to S3-1c's acceptance criteria) |
| F-2 | **Events are produced but not delivered:** no outbox yet; Audit as sole consumer starts with S3-1c. | Accepted residual risk (S3-1c) |
| F-3 | **Mutation score 594 of 621** (S3-1a + S3-1b): 27 survivors, not individually triaged in the record. | Non-blocking; triage recommended before S3-1d builds on it |
| F-4 | **A joint committee attached to several units, when one unit ends,** fails closed (`JointOrganUnitEndUndecided`). | **Requires Principal decision** (already listed as open in PBDIGIT-389; safe until decided) |
| F-5 | **The "kind" / own-joint rule** stays unenforced (deferred by the Principal). | Accepted (Principal deferral) |
| F-6 | **This review is a self-review.** | Disclosed; the Principal may still commission an independent one |

## 5. Recommendation

**Accept S3-1b (application layer, development and test).** F-1 and F-2 become acceptance criteria of S3-1c (store-level serialisation test with two concurrent commands on one committee; outbox written in the same transaction). F-3 triage before or inside S3-1d. F-4 waits for a separate decision when it matters (it does not block S3-1c).

## Traceability
D-145, D-148, D-157, D-24, D-295, D-297, D-300 … D-306 · PBDIGIT-389 · guides `developer_guide/governance/04_…` … `08_…`.
