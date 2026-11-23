# 18. S3-1d-2: AuthorityCheck for the newsletter editor and the forum moderator

**Purpose (business).** Before an issue of a party newsletter goes out, or a forum post is moderated, Governance answers: *does this person hold that office today, appointed in a way the party's own record can show?* A designated editor of the series is authorised; a software administrator without that office is not (D-58, D-352). When Governance cannot be sure, it answers "unknown", never a false yes or no.

## Two parts
| Part | What | Why |
|---|---|---|
| **A. The basis of every term is stored** (D-358) | `gov_tenures` gets `basis_kind`, `basis_reference`, `basis_resolution_id`, `basis_part_id`; `Position` and `StoredTenure` keep the `Basis` | the answer must cite its decision (thin slice §6.2, D-202), and D-357's fail-closed rule needs the basis |
| **B. AuthorityCheck** | `FunctionalOfficeAuthorityCheck::check(organisation, actor, act, day)` | `send-newsletter(series)`, `moderate(forum)` |

## Where it fits
| Layer | File | Role |
|---|---|---|
| Domain | `Domain/Organisational/Basis.php` | keeps a resolution part's `ResolutionId` and `PartId` as typed ids (never parsed from "res/part"); `reference()` |
| Domain | `Domain/Organisational/StoredTenure.php`, `Position.php` | the term record carries `?Basis`; **`Position::termHeldBy(PersonRef, Day)`**: the actor's own term in force on the day |
| Application | `Application/Organisational/FunctionalAct.php` | `sendNewsletter(series)`, `moderate(forum)`; `isCoveredBy(PositionKind)`: exactly that kind and scope |
| Application (port) | `…/Ports/FunctionalOffices.php` | `officesFor(organisation, act)`: read only |
| Application | `…/FunctionalOfficeAuthorityCheck.php` | the check (below) |
| Published Language | `…/PublishedLanguage/AuthorityAnswer.php`, `AuthorityVerdict.php` | `Authorised` / `NotAuthorised` / `Unknown`, with explanation |
| Infrastructure | `…/Database/OrganisationMigrations/2026_11_23_400400_add_governance_tenure_basis.php` | the four columns and a consistency CHECK (forward-only) |
| Infrastructure | `PostgresGovernanceStore.php` (writes the basis with the term; `officesFor` on `kind->>'kind'` and the scope key), `GovernanceRecordDecoder.php` (`tenureBasis`), `RoutedGovernanceStore.php` (delegates) | |
| Wiring | `GovernanceOrganisationalServiceProvider.php` | `FunctionalOffices` → the scoped `RoutedGovernanceStore`; the check itself is autowired |

## How the answer is decided
```
boundary = asKnownNow(organisation)        not closed → Unknown(boundary-not-closed)   (GQ-1; S3-1d-1)
for each office of exactly this act's kind and scope:            (moderators: direct coverage only, D-357)
    term = office.termHeldBy(actor, day)          none → skip
    organ active on day?                          no   → skip      (D-145)
    basis:
      registrar record      → Authorised, competence "recorded-from-evidence", citation = the evidence (D-148)
      resolution part       → found and its competence worked out / asserted → Authorised, citation "rule (version)",
                                resolution and part refs (D-300, D-202)
                              found but a gap / contradiction → NotAuthorised(competence-not-established)
      none, unknown resolution or part, rule effect → Unknown(basis-not-established)   (D-357, D-358)
nothing authorises → Unknown if any term's basis could not be established, else NotAuthorised(no-valid-term)
```
- **Not applied:** whether the part's *type* matches the office ("action-type matching"). That is D-300 option B, not decided.
- **No software role is ever consulted.**

## Using it (consumers, later)
```php
$answer = $app->make(FunctionalOfficeAuthorityCheck::class)
    ->check($organisation, PersonRef::fromString($actorRef), FunctionalAct::sendNewsletter('bulletin'), $day);
if ($answer->verdict === AuthorityVerdict::Authorised) { /* store $answer as the act's basis, then send */ }
// Unknown: wait and retry later; record no "not authorised" (D-167)
```
The actor's `PersonRef` comes from Identity (I-4); the `Day` from the organisation calendar (D-356). Neither exists yet, so **no consumer is wired in this slice**.

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational/FunctionalOfficeAuthorityCheckTest.php
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php --filter 'd358|term_held_by' tests/Unit/Contexts/Governance/Domain/Organisational/PositionTest.php
export MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822
bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational/PostgresTenureBasisTest.php
bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational/PostgresFunctionalOfficeAuthorityTest.php
```
- **Unit (12):** the designated editor is authorised, and the answer explains itself; no term, outside the term, ended committee, gap competence, no stored basis, unknown resolution, rule-effect basis, recorded from evidence, another series, moderator direct coverage only, beyond the boundary.
- **Domain (3):** the basis is kept and rebuilt; a registrar basis has no resolution; `termHeldBy`.
- **PostgreSQL:**
  - basis (4): round-trip including ids containing "/"; registrar; a pre-migration term rebuilds without a basis; the CHECK refuses inconsistent rows;
  - authority (5): resolution citation; evidence; another person or series refused; pre-migration term Unknown; busy boundary Unknown; another organisation refused.
- **Mutants**, each caught and reverted: drop the competence check (D-300), drop the committee-active check (D-145), let a missing basis authorise (D-357).

## Administrator instructions
- **Development and test:** a new organisation migration (`2026_11_23_400400_add_governance_tenure_basis`). It reaches organisation databases through the existing organisation migration set, the same path as the S3-1c migrations. **Terms recorded before it have no stored basis and answer `Unknown` until they are recorded again.**
- **Production: not authorised** (D-288). When it is, this migration needs its manifest approval like the rest of the Governance organisation set.

## Pitfalls
- Don't treat `Unknown` as "no". The consumer waits and records nothing negative.
- Don't add a software role or "admin" shortcut: D-58 and D-352.
- Don't parse a resolution reference from `Basis::reference()`; use `resolutionId()` and `partId()`.
- Don't call the check inside a decision transaction: its boundary read refuses (S3-1d-1).

**Traceability:** plan `docs/plans/20261123-0904-…` §3 item 2 · D-58, D-145, D-148, D-150, D-202, D-300, D-352, D-357, D-358, D-359 · thin slice §6.2 · PBDIGIT-389.
