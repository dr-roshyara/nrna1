# 02. S3-1a-2: Position and Tenure

**Purpose (business).** Organs act through people in **offices**: chair, secretary, committee member, and the functional offices **newsletter editor** and **forum moderator**. This step records which offices exist and **who actually holds each one on any date**. That answer is what AuthorityCheck (S3-1d) will evaluate. **Holding an office is not yet authority:** competence comes from the rules and resolutions (S3-1a-3, S3-1d).

**Where it fits.** Domain layer, pure PHP: `app/Contexts/Governance/Domain/Organisational/`.

## Key files

| File | Role |
|---|---|
| `Position.php` | the aggregate with its tenures: create, `startTenure`, `endTenure`, `abolish`, `organEnded`; `holdersAt`, `isAbolishedAt` |
| `PositionKind.php` | `ordinary(title)` · `newsletterEditor(seriesRef, unitScope)` · `forumModerator(forumRef)` |
| `TenureEndReason.php` | resignation · death · expiry · vacated-by-decision · abolition · organ-ended. **"Membership ended" is deliberately absent** (D-24) |
| `PositionId`, `TenureId` | identifiers |
| `PositionCreated`, `PositionAbolished`, `TenureStarted`, `TenureEnded` | events |

## Rules

| Rule | Behaviour | Source |
|---|---|---|
| office in a live organ | `create` needs an organ active on the creation date | GTS §6.1 |
| isolation | an editor's unit scope belongs to the organ's organisation (`OtherOrganisation`); **fixed 2026-11-18 after review finding 2** | D-222 |
| **G-I1** | an exclusive office: no overlapping tenures; adjacent terms are fine | GTS §6.1 |
| Basis | every tenure start and end carries a `Basis` (by type) | GTS §6.1 |
| no empty tenure | `until` and the end are after `from`; never before the office | — |
| **D-24** | `VacatedByDecision` needs a Resolution-part basis; **an ended tenure is never revived** (no reopen path) | D-24 |
| **D-37** | death ends a tenure; *when* is the rules' matter, carried by the Basis | D-37 |
| **D-66** | `abolish`: open tenures end on its date with `rule-effect:D-66`; ended tenures are untouched | D-66 |
| **D-145** | `organEnded`: the office and its open tenures end on the organ's end date, `rule-effect:D-145` | D-145 |
| early end | ending before a fixed `until` shortens the term; the seat is free from that day | — |

```php
$chair = Position::create(PositionId::fromString('chair'), PositionKind::ordinary('Chair'), true, $day, $basis, $organ);
$chair->startTenure(TenureId::fromString('t-1'), PersonRef::fromString('P1'), $day, $appointment, null);
$chair->holdersAt($someDay);   // [PersonRef] — the actual holder (G-I4 input)
```

## Testing

- **RED:** 12 errors (classes absent) → **GREEN.**
- **Mutation check (scratch Infection, domain only):** 257 of 308 killed at first. Missing tests were added for:
  - detach after end;
  - closing tenures on the organ's end;
  - an end after expiry and an early end;
  - abolition twice and before creation;
  - a wrong organ;
  - case-insensitive organisation;
  - the exception message.

  Two redundant code paths were removed.
- **Final:** 282 of 295 killed. 1 escaped is equivalent: the guard in `unitEnded` is repeated by `detach`. 12 not covered are identifier accessors for later steps.
- Domain tests: 35 tests, 110 assertions.
- Architecture: 374, with the 4 known failures.

## Pitfalls

- Never end a tenure because a membership ended: Governance decides vacancies (D-24).
- "One holder" applies to **exclusive** offices only; committee seats are usually non-exclusive.
- Policies that override D-66 or D-145 (the rules may say otherwise) belong to the application layer, which then calls `endTenure` with its own basis.

**Administrator instructions:** none.

**Traceability:** D-24 · D-37 · D-66 · D-145 · D-157 GTS §4, §6.1 · D-294 · PBDIGIT-389.
