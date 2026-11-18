# 06. S3-1b-3: RecordResolution and ResolutionRecorded

**Purpose (business).** The registrar records a committee's decision: its sitting, the minutes evidence, and each part with **why the committee was competent**. An appointment, a new office or the end of a term can then cite that part as its basis. **Recording is not deciding** (D-148), and the platform does not judge whether the competence was sufficient: AuthorityCheck answers that in S3-1d.

## Key files

| File | Role |
|---|---|
| `RecordResolution.php`, `RecordResolutionHandler.php` | the command (`RecordingAct::RecordResolution`) |
| `PartInput.php` | part id, `PartType` value, content, effective day, evaluation |
| `EvaluationInput.php` | `workedOut(grant, version, conditions)`, `asserted(provision, documentVersion, fingerprint, unit)`, `gapDeclared(...)`, `contradiction(...)` |
| `Domain/Organisational/ResolutionRecorded.php`, `Resolution::recordedEvent()` | the event (GTS §6.3): resolution, organisation, organ, date, sitting, parts, recorder, recording office |

## Rules

| Rule | Behaviour | Source |
|---|---|---|
| asserted = four elements | the citation comes from the input; **the sitting, recorder and recording office are this resolution's own** (they cannot disagree); the unit must be one the organ serves on the decision date (`AttachmentNotCovering`) | GTS §3 |
| "in a rules document on file" | the asserted citation's document version must be filed for this organisation (`DocumentNotFiled`, detail = version) | GTS §3; D-97 |
| D-12 | the deciding organ is known in this organisation and active on the decision date | D-12 |
| GD-1 / GC-5 | recorded once (`IdAlreadyUsed`); never changed; corrections are GC-7 (domain, guide 03) | Governance completion §3 |
| GC-8 | every kind keeps its rule reference and version | §7 |

```php
$handler->handle(new RecordResolution($org, 'r-12', 'central-committee', 'sitting-7', $day, 'evidence:minutes-7', $day,
    ['evidence:minutes-7'], [new PartInput('p-1', 'appoint', ['position' => 'chair', 'person' => 'P-1'], $effectiveDay,
        EvaluationInput::asserted('art. 12', 'statutes-v3', 'sha256:…', $rootUnitId))], $registrar, 'registrar', $today, $key));
// later: StartTenure(..., BasisInput::resolutionPart('r-12', 'p-1'), ...)
```

## Not in S3-1b

- `PartApplied` / `PartInapplicable`;
- the DecisionLog and its order (S3-1c);
- whether an evaluation covers a particular act (S3-1d). *A gap-declared or contradiction part is recorded, but it is never accepted as a basis (D-300, guide 07).*
- filing rules documents (`FileRulesDocument`).

## Testing

- **RED** 10 errors + 1 failure → **GREEN.** Domain and application: 121 tests, 421 assertions. Guard: 5. Architecture suite: 375, with the 4 known Election failures.
- **Mutation, the whole of S3-1a and S3-1b:** 594 of 621 killed. The 15 escapes are 12 `(string)` casts on values that are non-null by construction, plus the 3 known domain equivalents. The 12 not covered are identifier accessors for later steps, and one pcov `continue` artefact (its behaviour is asserted).

**Administrator instructions:** none. There is no migration, no configuration, and no route.

**Traceability:** D-12 · D-97 · D-148 · D-157 GTS §3, §6.3 · D-297 · GD-1 · GC-5 · GC-8 · PBDIGIT-389.
