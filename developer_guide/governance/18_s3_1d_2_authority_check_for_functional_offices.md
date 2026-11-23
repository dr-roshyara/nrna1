# 18. S3-1d-2: AuthorityCheck for the newsletter editor (root unit)

**Purpose (business).** Before an issue of a party newsletter goes out, Governance answers: *does this person hold the editor office for this series and this unit today, appointed in a way the party's own record can show?* A designated editor is authorised; a software administrator without that office is not (D-58, D-352). When Governance cannot be sure, it answers "unknown", never a false yes or no.

**Scope (D-360, 2026-11-23).** Newsletter editor authority only; release 1 asks about the organisation's **root unit**. **Forum moderator authority is deferred to the Forum phase**: it was in the first implementation (`90bc00b43`, kept unchanged in history) and was removed from the deliverable by a separate correction.

## Two parts
| Part | What | Why |
|---|---|---|
| **A. The basis of every term is stored** (D-358) | `gov_tenures` gets `basis_kind`, `basis_reference`, `basis_resolution_id`, `basis_part_id`; `Position` and `StoredTenure` keep the `Basis` | the answer must cite its decision (thin slice §6.2, D-202), and D-357's fail-closed rule needs the basis |
| **B. AuthorityCheck** | `FunctionalOfficeAuthorityCheck::check(organisation, actor, act, day)` | `FunctionalAct::sendNewsletter(series, unit)` |

## Where it fits
| Layer | File | Role |
|---|---|---|
| Domain | `Domain/Organisational/Basis.php` | keeps a resolution part's `ResolutionId` and `PartId` as typed ids (never parsed from "res/part"); `reference()` |
| Domain | `Domain/Organisational/EditorDesignation.php`, `Resolution.php` (recording rule), `Violation::EditorDesignationIncomplete` | D-361: what a designate-editor part designates |
| Domain | `Domain/Organisational/StoredTenure.php`, `Position.php` | the term record carries `?Basis`; **`Position::termHeldBy(PersonRef, Day)`** gives the actor's own term in force on the day (same rule as `holdersAt`) |
| Application | `Application/Organisational/FunctionalAct.php` | `sendNewsletter(series, unit)`; `isCoveredBy(PositionKind)`: an editor office of the same series **and the same unit** (F1) |
| Application (port) | `…/Ports/FunctionalOffices.php` | `officesFor(organisation, act)`: read only, a pre-selection by series |
| Application | `…/FunctionalOfficeAuthorityCheck.php` | the check (below). **The rules live in this Application service, not in a Domain service** (the plan said "domain service"; corrected, review F4). They use the Domain's own rules (`termHeldBy`, `Organ::isActiveAt`, `CompetenceEvaluation::isAuthorising`) |
| Published Language | `…/PublishedLanguage/AuthorityAnswer.php`, `AuthorityVerdict.php` | `Authorised` / `NotAuthorised` / `Unknown`, with explanation |
| Infrastructure | `…/Database/OrganisationMigrations/2026_11_23_400400_add_governance_tenure_basis.php` | the four columns and a consistency CHECK (forward-only) |
| Infrastructure | `PostgresGovernanceStore.php` (writes the basis with the term, never changes it; `officesFor` on `kind->>'kind'` and `seriesRef`), `GovernanceRecordDecoder.php` (`tenureBasis`), `RoutedGovernanceStore.php` (delegates) | |
| Wiring | `GovernanceOrganisationalServiceProvider.php` | `FunctionalOffices` → the scoped `RoutedGovernanceStore`; the check itself is autowired |

## How the answer is decided
```
boundary = asKnownNow(organisation)        not closed → Unknown(boundary-not-closed)   (GQ-1; S3-1d-1)
for each editor office of exactly this series AND unit:                              (F1)
    term = office.termHeldBy(actor, day)          none → skip
    organ active on day?                          no   → skip      (D-145)
    basis:
      registrar record      → Authorised, competence "recorded-from-evidence", citation = the evidence (D-148)
      resolution part       → found? no → Unknown(basis-not-established)
                              a designate-editor part?  no → NotAuthorised(part-does-not-designate-an-editor)   (F2)
                              in effect on day (inclusive)? no → NotAuthorised(part-not-yet-in-effect)          (F2)
                              names person, series, unit?  none (recorded before D-361) → Unknown(basis-not-established)
                              names THIS holder, series, unit? no → NotAuthorised(part-designates-another-appointment)  (D-361)
                              competence worked out / asserted → Authorised, citation "rule (version)",
                                resolution and part refs (D-300, D-202); gap / contradiction → NotAuthorised
      none, or a rule effect → Unknown(basis-not-established)   (D-357, D-358)
nothing authorises → Unknown if any term's basis could not be established, else NotAuthorised(no-valid-term)
```
- **D-361: a designate-editor part names its person, series and unit** as defined fields (`EditorDesignation::PERSON`, `SERIES`, `UNIT`; the unit is meant to be a unit id of the organisation, but at recording only "present and not blank" is checked, so a wrong unit is found only when AuthorityCheck answers NotAuthorised; PBDIGIT-411). `Resolution::record` refuses one without them (`editor_designation_incomplete`); `EditorDesignation::fromPart($part)->designates($holder, $officeKind)` is what AuthorityCheck compares. Parts recorded before the rule keep working as records (reconstitution never re-checks) but answer Unknown.
- **Not general action-type matching:** the F2 type check is the specific approved appointment-evidence check. D-300 option B stays undecided.
- **No software role is ever consulted.**

## Knowledge and timing (review F6)
The boundary is closed and read **before** the offices and resolutions are read. The answer's `closedThrough` is therefore the boundary the question was asked at, **not a strict upper bound**: the data read can include recordings committed after the close. This is consistent with D-357 (current knowledge only) and never turns incomplete knowledge into an answer. A single snapshot read is not implemented.

## Using it (consumers, later)
```php
$root = UnitRef::of($organisation->value(), RootUnitIdentity::rootUnitId($organisation));   // Organisation's published root unit (D-280)
$answer = $app->make(FunctionalOfficeAuthorityCheck::class)
    ->check($organisation, PersonRef::fromString($actorRef), FunctionalAct::sendNewsletter('bulletin', $root), $day);
if ($answer->verdict === AuthorityVerdict::Authorised) { /* store $answer as the act's basis, then send */ }
// Unknown: wait and retry later; record no "not authorised" (D-167)
```
The actor's `PersonRef` comes from Identity (I-4) and the `Day` from the organisation calendar (D-356). Neither exists yet, so **no consumer is wired**.

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational/FunctionalOfficeAuthorityCheckTest.php
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php --filter 'd358|term_held_by' tests/Unit/Contexts/Governance/Domain/Organisational/PositionTest.php
export MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822
bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational/PostgresTenureBasisTest.php
bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational/PostgresFunctionalOfficeAuthorityTest.php
php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture --filter 'GovernanceOrganisationalPurity|GovernanceReconstitutionGuard'
```
- **Unit (16):**
  - the designated root-unit editor is authorised, and the answer explains itself;
  - no term, outside the term, ended committee, gap competence;
  - no stored basis, unknown resolution, missing part, rule-effect basis;
  - recorded from evidence, another series;
  - **F1:** an editor of another unit;
  - **Forum:** a moderator office never authorises, and there is no `moderate` act;
  - **F2:** a part that is not designate-editor, and a part not yet in effect (the effective day counts);
  - beyond the boundary.
- **Domain:** basis kept and rebuilt, registrar basis, `termHeldBy` (PositionTest, 3); D-361 recording rule and `EditorDesignation` (ResolutionTest, 3).
- **D-361 (unit):** a part naming another person, series or unit → NotAuthorised; a part without the fields → Unknown; an act naming another organisation's unit → NotAuthorised.
- **PostgreSQL:** basis (4); authority (7: resolution citation, evidence, another person or series, pre-migration term, busy boundary, another organisation, a district editor refused for the root unit, a part naming another person).
- **Mutants**, each caught and reverted: the original M1–M3 of `90bc00b43` (competence, committee active, missing basis; evidence `2026-11-23-s3-1d-2/`); with D-361, dropping the designation comparison (unit test) and dropping the Application's unit re-check (only the PostgreSQL district test catches it, as the correction review said).
- **Architecture guards for Governance:** `GovernanceOrganisationalPurityTest` and `GovernanceReconstitutionGuardTest`. **deptrac does not analyse Governance** (its paths cover Contestation, Adjudication, Election and Shared only), so a deptrac result says nothing here (review F5).

## Administrator instructions
- **Development and test:** a new organisation migration (`2026_11_23_400400_add_governance_tenure_basis`). It reaches organisation databases through the existing organisation migration set, the same path as the S3-1c migrations.
- **Terms recorded before it have no stored basis and answer `Unknown`.** Recording a second term for the same person in the same office does not help: the first matching term is judged. **End the old term, then record a new one with its basis** (review F3).
- **Production: not authorised** (D-288). When it is, the migration needs its manifest approval like the rest of the Governance organisation set.

## Pitfalls
- Don't treat `Unknown` as "no": the consumer waits and records nothing negative.
- Don't add a software role or "admin" shortcut: D-58 and D-352.
- Don't assume a series name identifies its unit: pass the unit (F1).
- Don't parse a resolution reference from `Basis::reference()`; use `resolutionId()` and `partId()`.
- Don't call the check inside a decision transaction: its boundary read refuses (S3-1d-1).
- The recording path for TERMS (`BasisResolver` at StartTenure) does not yet apply the F2/D-361 checks: PBDIGIT-410. (The recording path for RESOLUTIONS does: a designate-editor part without person, series and unit is refused.)
- When recording a designate-editor part, state `person`, `series` and `unit` (the unit id), or the resolution is refused.

**Traceability:** plan `docs/plans/20261123-0904-…` §3 item 2 · D-58, D-145, D-148, D-202, D-300, D-352, D-357, D-358, D-359, **D-360, D-361** · thin slice §6.2 · reviews `2026-11-23-s3-1d-2-independent-review.md`, `…-correction-independent-review.md`, `…-d361-supplementary-independent-review.md` · PBDIGIT-389, PBDIGIT-410, PBDIGIT-411 · original commit `90bc00b43`.
