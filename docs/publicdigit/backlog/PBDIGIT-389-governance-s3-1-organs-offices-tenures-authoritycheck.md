# PBDIGIT-389: Governance S3-1: organs, offices, appointments, tenure and AuthorityCheck by the actual office holder

**Status:** IN PROGRESS (created 2026-11-18). **Latest (2026-11-23): S3-1d-1 ACCEPTED (D-359); S3-1d-2 ACCEPTED for development and test (D-362); S3-1d-3, S3-1d-4, S3-1e not authorised; follow-ups PBDIGIT-410, PBDIGIT-411 not authorised.** **Earlier (2026-11-21): S3-1b ACCEPTED (D-328); S3-1c ACCEPTED for development and test (D-340); S3-1d, S3-1e not authorised; the story stays IN PROGRESS.** Older notes follow. **S3-1a DONE and ACCEPTED 2026-11-18 (D-295).** **S3-1b DONE 2026-11-18 (D-297), awaiting Principal review; acceptance review prepared 2026-11-18 (SELF-REVIEW by the implementing session, not independent): `architecture/reviews/2026-11-18-governance-s3-1b-acceptance-review.md`, finding READY_FOR_PRINCIPAL_ACCEPTANCE.** **Independent review 2026-11-19 (fresh Claude subagent, same model family; not human/external): NOT_READY_FOR_PRINCIPAL_ACCEPTANCE: blocking B-1 (overlapping attachments of one unit; detaching the last unit then neither ends the committee nor its offices), reproduced by Session A. `architecture/reviews/2026-11-19-governance-s3-1b-independent-review.md`. Correction authorised by the Principal (Option A, 2026-11-19) and **implemented and tested 2026-11-19** (guide `09`; corrective amendment to the accepted S3-1a `Organ`); ****independent re-review 2026-11-19 (second fresh subagent): B-1_CLOSED_WITH_NON_BLOCKING_NOTES** (`architecture/reviews/2026-11-19-governance-s3-1b-b1-independent-re-review.md`); **S3-1b ACCEPTED for development and test, 2026-11-19 (D-328); B-1 CLOSED.** Carried forward: N-1 (two tests), F-1 / F-2 (S3-1c criteria), 25 mutation survivors (before S3-1d), Q-1 … Q-4 (undecided), kind rule (D-298, deferred).** S3-1c … S3-1e need their own go. Story stays IN PROGRESS until S3-1 is complete · **Context:** Governance (new model, `…/Organisational/`, D-277) · **Kind:** implementation story for an approved plan
**Plan:** `docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md` (approved D-278; root unit D-276, D-280).

## Steps

| Step | Scope (plan §5) | Status |
|---|---|---|
| S3-1a-1 | value objects; Organ (G-I7, D-145, round 7) | **done 2026-11-18** (guide `developer_guide/governance/01`) |
| S3-1a-2 | Position and Tenure (G-I1, Basis required, D-24, D-37, D-66, D-145 functional offices; holder at a date for G-I4) | **done 2026-11-18** (guide `02`; domain mutation check 282 of 295 killed) |
| S3-1a-3 | Resolution, Part, CompetenceEvaluation (GD-1; asserted needs four elements; GC-5, GC-7, GC-8) | **done 2026-11-18** (guide `03`; domain mutation 389 of 406 killed, 4 equivalent) |
| S3-1a fix | review findings 1 and 2: an organ of another organisation in `Resolution::record`; an editor scope of another organisation in `Position::create` | **done 2026-11-18**, test-first (RED 2 → GREEN); domain 53 tests; mutation 398 of 415 killed |
| S3-1b-1 | ports (incl. `UnitsAsAt` and its contract), recording pipeline (idempotency, recording authority asked, one commit), founding registrar (D-148) | **done 2026-11-18** (guide `04`) |
| S3-1b-2 | organ, position and tenure commands; D-145 applied; tenure needs an active organ; D-296 respected | **done 2026-11-18** (guide `05`) |
| S3-1b-3 | `RecordResolution`, `ResolutionRecorded` | **done 2026-11-18** (guide `06`). **S3-1b complete; awaiting Principal review.** Mutation (S3-1a + S3-1b): 594 of 621 killed |
| S3-1b fix | review findings F-1 (D-300) and F-2 (D-301); empty-part regression test; guides (D-302) | **done 2026-11-18** (guide `07`); **S3-1b awaiting acceptance** |
| S3-1b temporal fix | D-304 (refuse backdated end, detach or abolition before later recorded facts), D-305, D-306 (Refused wording) | **done 2026-11-18** (guide `08`); **S3-1b awaiting acceptance** |
| S3-1b fix B-1 | independent review B-1: one attachment period per unit (duplicate at establishment; overlapping period) | **implemented and tested 2026-11-19** (guide `09`); independent re-review: closed; **CLOSED (D-328)** |
| S3-1c | persistence, DecisionLog, event relay; plan `docs/plans/20261119-0252-…` revision 2; design decided **D-332** (rebuild factories), **D-333** (relay delivery; Audit = PBDIGIT-391) | **ACCEPTED FOR DEVELOPMENT AND TEST 2026-11-21 (D-340; commit `cad0a001c`; independent re-review `docs/publicdigit/architecture/reviews/2026-11-21-governance-s3-1c-f01-follow-ups-independent-re-review.md`). Not production readiness; S3-1d, S3-1e not authorised; follow-up PBDIGIT-399.** History: **Independent review 2026-11-19: FAIL** (F-01 MAJOR: cross-aggregate write skew, reproduced; `architecture/reviews/2026-11-19-governance-s3-1c-independent-review.md`); **F-01 correction implemented and tested 2026-11-20 (D-337: A2 decision transaction + Option A; guide `16`; evidence `docs/publicdigit/governance/evidence/2026-11-20-pbdigit389-f01/`); uncommitted; independent re-review pending; not accepted.** Evidence `docs/publicdigit/governance/evidence/2026-11-19-pbdigit389-s3-1c/`. Step 1 rebuild factories (D-332) done (guide `10`); step 2 PostgreSQL store, one-transaction commit done (guide `11`); step 3 concurrency, database uniqueness, routed store done (guide `12`; F-1 closed on evidence: the RED recorded 4 holders of one exclusive office); step 4 DecisionLog and governanceClosedThrough done (guide `13`); step 5 relay delivery to a registered receiver, idempotent by eventId, cases 1–8 (guide `14`; F-2 closed as defined by D-333, not delivery to Audit); step 6 interim root-unit UnitsAsAt and the N-1 tests done (guide `15`; refusing days before registration deferred to Organisation S4 by **D-336**, PL-13) |
| S3-1d … S3-1e | AuthorityCheck, Membership wiring; **S3-1d plan PROPOSED 2026-11-23** (`docs/plans/20261123-0904-governance-s3-1d-authority-check-office-coverage-participation-rule-plan.md`; **approved 2026-11-23**; **S3-1d-1 (knowledge boundary) implemented and tested 2026-11-23**, guide `governance/17`; S3-1d-2 … 4 need their go); **S3-1d also builds K-7 `ParticipationRuleAsAt`** (default rule D-161/D-168, refused beyond `governanceClosedThrough`; P-2, **D-347**) | S3-1d-1: **accepted (D-359)**; S3-1d-2: **implemented and tested 2026-11-23** (basis stored per D-358; AuthorityCheck; guide `governance/18`); review NOT_READY; **D-360 correction** (newsletter editor only, unit checked, part type and date checked) reviewed READY WITH NON-BLOCKING NOTES; **D-361** (part names person, series, unit) implemented and tested in the same correction (`71e31b1e6`); supplementary review READY WITH NON-BLOCKING NOTES (`a9b7d3555`); **S3-1d-2 ACCEPTED for development and test, 2026-11-23 (D-362)**, not production; follow-ups PBDIGIT-410, PBDIGIT-411 (not authorised); S3-1d-3, 4 and S3-1e not authorised |

## Open questions found while building (for the Principal; nothing decided)

- **Joint committee, unit ends:** D-145 decides the committee of *one* unit. For a committee attached to several units when one ends, the domain **fails closed** (`JointOrganUnitEndUndecided`) until decided.

## Gaps for S3-1b's acceptance criteria (review 2026-11-18; not S3-1a defects)

- ~~A term must not start after its committee ended~~ **closed** (`gap3_a_term_cannot_start_after_its_organ_ended`).
- ~~Emit `ResolutionRecorded` (D-157 GTS §6.3)~~ **closed** (`a_resolution_is_recorded_with_its_asserted_evidence_and_announced`).
- The "kind" / own-joint rule (round 7, a proposal) needs a Principal decision before it is enforced.

## Acceptance

- Each step: RED → GREEN, with a guide.
- Architecture guard `GovernanceOrganisationalPurityTest` green.
- No legacy import in either direction.
- The Principal accepts.

**Traceability:** D-157 · D-167 · D-216 · D-269 · D-276 · D-277 · D-278 · D-280 · D-291 · D-294.
