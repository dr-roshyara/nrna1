# 05. S3-1b-2: organ, office and term commands

**Purpose (business).** The registrar can now record an organisation's committees, the units they serve, their offices (including **newsletter editors** and **forum moderators**, which Newsletter S6 and Forum S5 will rely on) and who holds each office, with an end reason where a term ends. Every entry names its basis:
- **recorded from evidence** (minutes, letters, certificates), or
- **a recorded resolution part.**

**Where it fits.** Application layer, `app/Contexts/Governance/Application/Organisational/` (D-297). Every command runs through `RecordingPipeline` (guide 04).

## Commands

| Command → handler | Asks `RecordingAct` | Main rules |
|---|---|---|
| `EstablishOrgan` | `EstablishOrgan` | unused id; units from `UnitsAsAt` **for the establishment day** (G-I7, D-276); units are ids of this organisation |
| `AttachUnit` | `AttachUnit` | the unit is active that day; not attached twice |
| `DetachUnit` | `DetachUnit` | detaching the last unit ends the organ, and **D-145** ends its offices in the same commit |
| `EndOrgan` | `EndOrgan` | **D-145:** offices and their terms end with the organ, in one commit; ended once |
| `CreatePosition` | `CreatePosition` | a known, live organ; unused id; `PositionKindInput::ordinary / newsletterEditor(series, scope unit) / forumModerator(forum)` |
| `StartTenure` | `StartTenure` | **the organ must be active on the start day** (review gap 3); G-I1; never revived (D-24) |
| `EndTenure` | `EndTenure` | the reason is resignation, death, expiry or vacated-by-decision; **D-24:** a vacancy needs a resolution part; **abolition and organ-ended are refused** (`ReasonIsARuleEffect`): they happen only as rule effects (D-66, D-145) |

## Design decisions

| Decision | Source |
|---|---|
| `BasisInput` only offers `registrarRecord(evidence)` and `resolutionPart(resolution, part)`. **A caller cannot claim a rule effect** | D-66, D-145, D-159 |
| A cited resolution part must be **recorded in this organisation** (`UnknownResolution`, `PartNotFound`) **and its competence worked out or asserted** (`CompetenceNotEstablished`; D-300, guide 07). Whether it covers this particular act is S3-1d | GTS §5; D-297; D-300 |
| **D-296 joint committee:** nothing happens automatically. **Only a competent resolution part** can keep the committee for its remaining units (`DetachUnit`) or end it (`EndOrgan`); **evidence alone is refused** (`JointCommitteeNeedsAResolution`; D-301, guide 07). A constitutional provision applies only once AuthorityCheck can evaluate rules (S3-1d). Until then the act is **`Refused`**: nothing is recorded, nothing is pending, and the registrar submits it again once a basis exists (D-306; guide 08). Organisation's `UnitEnded` arrives with S4, and the domain still refuses it for a joint organ (`JointOrganUnitEndUndecided`) | D-296 |
| **No committee-kind uniqueness rule** | D-298 (deferred) |
| `AbolishPosition`, `RecordResignationSubmitted`, `RecordDeath` (GTS §6.3) are **not** in D-297's scope | D-297 |

## How to use

```php
$handler = new StartTenureHandler($organs, $positions, $resolutions, $unitOfWork, $recordingAuthority);
$outcome = $handler->handle(new StartTenure($organisationId, 'chair', 't-1', 'P-1', $fromDay, null,
    BasisInput::resolutionPart('r-12', 'p-2'), $registrarPerson, 'registrar', $todayDay, $idempotencyKey));
// $outcome->kind: Recorded | Replayed | Refused (->violation or ->refusal) | Waiting
```

Days are organisation-local day ordinals supplied by the caller; there is no clock (D-239 calendar).

## Testing

- **RED** 26 errors → **GREEN.** Domain and application: 110 tests, 376 assertions. Guard: 5. Architecture suite: 375, with the 4 known Election failures.
- **Mutation** (domain and application): 563 of 588 killed. The 11 escapes are equivalent:
  - 7 `(string)` casts on values that are non-null by construction;
  - 4 known domain escapes.
- One D-145 `continue` is reported as "not covered" because pcov attributes no executed line to it. Its behaviour (an office after an already-abolished one still ends) is asserted in `CommandBoundaryTest`.

## Pitfalls

- Load, change and commit in **one** command. Never commit an organ's end without its offices: D-145 must not be split.
- Do not pass a rule-effect reason to `EndTenure`. Use `EndOrgan`; abolition comes later.

**Administrator instructions:** none. There is no migration, no configuration, and no route.

**Traceability:** D-24 · D-37 · D-66 · D-145 · D-148 · D-159 · D-276 · D-280 · D-296 · D-297 · D-298 · G-I1 · G-I7 · GTS §6.3 · PBDIGIT-389.
