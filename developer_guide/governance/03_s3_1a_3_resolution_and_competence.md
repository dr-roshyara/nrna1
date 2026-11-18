# 03. S3-1a-3: Resolution, Part, CompetenceEvaluation and Correction

**Purpose (business).** An organisation's decisions are what make appointments, new offices and designations valid. A **Resolution** records a committee's decision once, with its parts. **Each part says why the committee was competent**:
- **worked out**, from a structured grant;
- **asserted**, from the cited statute article, the sitting, the recorder and the committee's unit. This is the normal case while statutes are not machine-readable;
- **gap declared** or **contradiction**, which are diagnostics and never authorise.

Members can see and challenge this evidence. A wrongly typed record is **corrected**, never edited, and never changes what was decided.

**Where it fits.** Domain layer, pure PHP. The log position (DecisionLog, GD-11, GD-12) and storage are S3-1c; AuthorityCheck is S3-1d.

## Key files

| File | Role |
|---|---|
| `Resolution.php` | `record(...)` (validates); accessors; `part()`; `correct()` returns a `Correction` |
| `Part.php`, `PartType.php` | what was decided (create office, appoint, end term, designate editor or moderator), its effective date, its evaluation |
| `CompetenceEvaluation.php`, `CompetenceKind.php` | the four kinds; `ruleRef()`, `policyVersion()` for every kind (GC-8); `isAuthorising()` |
| `RuleCitation.php` | provision + rules-document version + fingerprint (D-97) |
| `SittingRef.php` | sitting (or method, D-33) + date + minutes evidence (D-60) |
| `Correction.php`, `CorrectionId.php` | a record correction; `evaluationAlongside(part)` |

## Rules

| Rule | Behaviour | Source |
|---|---|---|
| GD-1 / GC-5 | `Resolution`, `Part`, `CompetenceEvaluation`, `RuleCitation`, `SittingRef`, `Correction` are `final readonly`; no update or delete method (tested by reflection) | Governance completion §3.2 |
| ≥ 1 part, unique ids | `ResolutionNeedsAPart`, `DuplicatePart` | — |
| isolation | the organ must belong to the Resolution's organisation (`OtherOrganisation`); **fixed 2026-11-18 after review finding 1** | D-222 |
| D-12 | the decider must be the given organ, **active on the decision date** (`WrongOrgan`, `OrganNotActive`) | D-12 |
| asserted = 4 elements | citation (provision, version, fingerprint), sitting, recorder and recording authority, unit attachment. **Each must be present; the sitting and recorder must be the Resolution's own; the unit must be an attachment of the organ on the decision date** | GTS §3 |
| GC-8 | rule reference and policy version are kept for **every** kind | Governance completion §7 |
| GC-7 | `correct()` can only change the sitting record and part citations, with evidence. A re-cited part gets a **new evaluation of the same kind alongside**; the original is unchanged | Governance completion §3.3 |

```php
$evaluation = CompetenceEvaluation::asserted(RuleCitation::of('art. 12', 'statutes-v3', 'sha256:…'), $sitting, $registrar, $registrarOffice, $rootUnit);
$resolution = Resolution::record($id, $organisation, $organ->id(), $sitting, $decisionDay, ['evidence:minutes'], $registrar, $registrarOffice,
    [Part::of(PartId::fromString('p-1'), PartType::Appoint, ['position' => 'chair', 'person' => 'P1'], $effectiveDay, $evaluation)], $organ);
```

## Testing

- **RED:** 12 errors → **GREEN.**
- **Mutation check (domain only):** 378 of 406 killed at first; tests were added for blank elements, sitting date and evidence, and numeric part ids. **Final: 389 of 406 killed (96 %).** The 4 escapes are equivalent: a repeated guard, a key cast, and two null-safe calls on fields always present for "asserted".
- Domain total: **50 tests, 192 assertions.** Architecture: 374, with the 4 known failures.

## Pitfalls

- Do not "re-run" an evaluation after a correction. Corrections add an evaluation **alongside** (GD-1).
- "Not established" is not a part's evaluation: a part with no evaluation cannot be recorded.
- "Asserted" is accepted by consumers in release 1, recorded with its kind (GTS §3 policy). Refusing "not established" is AuthorityCheck's job (S3-1d).

**Administrator instructions:** none.

**Traceability:** D-12 · D-33 · D-60 · D-65 · D-70 · D-97 · D-148 · D-157 GTS §3, §6.1 · Governance completion §3, GC-5, GC-7, GC-8 · D-294 · PBDIGIT-389.
