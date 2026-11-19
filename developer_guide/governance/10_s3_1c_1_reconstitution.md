# 10. S3-1c step 1: rebuilding Governance aggregates from stored facts (D-332)

**Purpose (business).** A party's governance record must survive restarts unchanged: a committee established on 1 October must load on 19 November exactly as it was recorded, even if rules or Organisation's unit list have changed since. Replaying the original commands would re-judge history with today's rules and data. **D-332** therefore restores each aggregate from its stored facts, without re-running business rules.

**Where it fits.** Domain layer, `App\Contexts\Governance\Domain\Organisational` (pure PHP, no Laravel). Only the persistence decoder (`app/Contexts/Governance/Infrastructure/Organisational/GovernanceRecordDecoder.php`, built in step 2) may call the rebuild methods. This is a narrow amendment to the accepted S3-1a domain (D-295), authorised by D-332 / D-335.

## Key files
| File | Role |
|---|---|
| `Organ.php` | `reconstitute(id, organisation, establishedOn, list<StoredAttachment>, ?endedOn)`; `establishedOn()`, `storedAttachments()` |
| `Position.php` | `reconstitute(id, organ, organisation, kind, exclusive, createdOn, list<StoredTenure>, ?abolishedOn)`; `isExclusive()`, `createdOn()`, `abolishedOn()`, `storedTenures()` |
| `Resolution.php` | `reconstitute(id, organisation, decider, sitting, decisionDate, procedureEvidence, recorder, recordingAuthority, list<Part>)` |
| `FoundingRegistrar.php` | `reconstitute(organisation, office, holder, from, statutesRef, namingDecisionRef)` |
| `StoredAttachment.php`, `StoredTenure.php` | the stored periods (value objects; `StoredTenure` keeps the planned `until` and the recorded `endedOn` apart) |
| `InconsistentStoredRecord.php` | a stored history no sequence of acts could have produced (a corrupt store, not a refusal) |
| `tests/Unit/Contexts/Governance/Domain/Organisational/ReconstitutionTest.php` | round trips, invariants after a rebuild, inconsistent histories |
| `tests/Architecture/GovernanceReconstitutionGuardTest.php` | only the decoder may call `reconstitute` |

## How it works

**Snapshot and rebuild are a pair.** The encoder reads `storedAttachments()` / `storedTenures()` and the accessors; the decoder calls `reconstitute` with the same facts. The test round trip is `reconstitute(snapshot(original))` behaving exactly like `original` on every day.

**Structural checks only.** A rebuild refuses (`InconsistentStoredRecord`, with `aggregate` and `reason`):

| Aggregate | Refused stored history |
|---|---|
| Organ | no attachment (G-I7); a unit of another organisation; an attachment before establishment; an empty period; overlapping periods of one unit (B-1); an attachment after the end; ended before establishment |
| Position | a unit scope of another organisation; abolished before creation; a tenure before creation; an empty tenure; a duplicate tenure id; two holders of an exclusive office (G-I1); a tenure open after abolition |
| Resolution | no part; a duplicate part id; an asserted part naming another sitting or recorder |
| FoundingRegistrar | missing statutes or naming decision |

**Not re-checked (history, D-332):** Organisation's `UnitsAsAt` answer on the original day; whether the organ was active on a resolution's decision date; competence; authority. Those were decided when the fact was recorded.

**No events.** A rebuilt aggregate's `releaseEvents()` is empty; every later act on it raises events and obeys the invariants as usual (e.g. B-1 overlap, round 7, G-I1).

```php
$organ = Organ::reconstitute($id, $organisation, $establishedOn, [
    new StoredAttachment($root, Day::of(10), null),
    new StoredAttachment($ward, Day::of(20), Day::of(30)),
], null);
```

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Domain/Organisational/ReconstitutionTest.php
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Architecture/GovernanceReconstitutionGuardTest.php
```
Evidence (2026-11-19): RED 12 errors (methods and value objects missing) → GREEN; then reason assertions, boundary and numeric-id tests added from the mutation run (they passed at once: they kill mutants, they are not a RED). Governance domain + application 183 OK at step end; Architecture suite 395 (only the 4 known Election failures, PBDIGIT-358). **TDD deviation, recorded:** the guard was green on its first run (no caller exists yet); its ability to fail is shown by its six planted cases.

## Pitfalls
- Never call `reconstitute` outside the decoder; to create a new fact, use the command (`establish`, `create`, `record`, `recordFromEvidence`).
- Keep `storedTenures()` keys as strings: PHP turns `'1'` into `1` as an array key (there is a test).
- An `InconsistentStoredRecord` is an infrastructure failure (HTTP 500 in an adapter), never a user-facing refusal.

**Traceability:** D-332, D-335, D-295, G-I1, G-I7, B-1 (guide 09), round 7 · plan `docs/plans/20261119-0252-…` §4 item 9, §5 task 1 · PBDIGIT-389.
