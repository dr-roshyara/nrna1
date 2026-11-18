# 01. S3-1a-1: value objects and the Organ aggregate

**Purpose (business).** An organisation acts through its **organs**: its committees. Before anyone can ask "who may decide this?", PublicDigit must know which committees exist, since when, and which of the organisation's units each one serves. This step records exactly that. **It grants no authority:** authority comes later, from offices, tenures and resolutions (S3-1a-2, S3-1a-3) and AuthorityCheck (S3-1d).

**Where it fits.** The domain layer, pure PHP: `app/Contexts/Governance/Domain/Organisational/`. No Laravel, no database, no clock. Only the shared `TenantId` is imported.

## Key files

| File | Role |
|---|---|
| `Organ.php` | the aggregate: establish, attach, detach, end, unit ended; `isActiveAt`, `attachmentsAt` |
| `UnitRef.php` | Organisation's unit reference (organisation UUID + unit UUID). **Stored and compared, never derived** (D-280) |
| `ActiveUnits.php` | the answer of Organisation's `UnitsAsAt` for one organisation and one date, **passed in by the application layer** (D-276) |
| `Basis.php`, `BasisKind.php` | why a fact holds: a Resolution part, a rule effect (e.g. D-145), or a registrar record from evidence (D-148) |
| `Day.php` | an organisation-local date as an ordinal (no clock in the domain) |
| `OrganId`, `ResolutionId`, `PartId`, `PersonRef` | opaque, non-empty identifiers |
| `Violation.php`, `GovernanceRuleViolation.php` | the broken invariant, named; nothing changes when thrown |
| `OrganEstablished`, `OrganAttachmentChanged`, `OrganEnded` | domain events (`releaseEvents()`) |

## Rules (with decisions)

| Rule | Behaviour | Source |
|---|---|---|
| G-I7 | establish and attach need **≥ 1 unit**, each **active on the act's date** in the `ActiveUnits` answer | D-157 GTS §6.1 |
| answer matches the act | the `ActiveUnits` answer must be for the same organisation and date, otherwise `ActiveUnitsMismatch` | D-276 |
| isolation | a unit of another organisation is refused (`OtherOrganisation`) | D-222 |
| last unit | detaching the last unit **ends** the organ the same day | round 7 |
| D-145 | `unitEnded` on the organ's **only** unit ends it, with basis `rule-effect:D-145` | D-145 |
| joint organ | D-145 does not say what happens when one of **several** units ends: **fails closed** (`JointOrganUnitEndUndecided`); nothing changes. **Open question for the Principal** | plan §8 |
| no authority from hierarchy | no method derives competence from units or levels | D-167, D-291 |

## How to use it (from the coming application layer, S3-1b)

```php
$active = ActiveUnits::asAt($organisation, $day, ...$unitsAsAt->unitsOn($organisation, $day)); // S3-1b asks the port
$organ  = Organ::establish(OrganId::fromString('central-committee'), $organisation, [$rootUnit], $day,
    Basis::registrarRecord('evidence:founding-minutes'), $active);
$organ->releaseEvents(); // [OrganEstablished]
```

Until Organisation S4 exists, `UnitsAsAt` answers only the root unit (D-276). Its id is `UUID v5(PublicDigit namespace, organisation id)` (D-280), computed by Organisation's interim adapter, **not here**.

## Testing

```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Domain/Organisational
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Architecture/GovernanceOrganisationalPurityTest.php
```

- **RED first:** 17 errors (classes absent); the purity guard failed 1 of 4 (no domain yet).
- **GREEN:** 17 tests and 4 guard tests.
- **Strengthened in S3-1a-2** after a mutation check: detach and unit-end guards, case-insensitive organisation, the joint-organ NotAttached case, and the exception message.
- **Architecture suite:** 374, with only the 4 known Election failures (PBDIGIT-358).

## Pitfalls

- Do not put the `UnitsAsAt` call inside the aggregate. The domain receives its answer; it never asks.
- Do not derive a `UnitRef` from an organisation id in Governance (D-280).
- "One active own organ per unit and kind" (round 7) spans several organs, so it is checked by the application layer against the repository (S3-1b), not by one aggregate.

**Administrator instructions:** none (no migration, no configuration).

**Traceability:** D-157 · D-167 · D-276 · D-277 · D-278 · D-280 · D-291 · D-294 · D-145 · D-148 · round 7 (2026-11-10).
