# 09. S3-1b correction B-1: one attachment period per unit at a time

**Purpose (business).** A committee belongs to one or more organisational units, and when its last unit is detached it ends, and with it its offices (round 7, D-145). The independent review of S3-1b (2026-11-19) found that the same unit could be recorded **twice for the same time**: listed twice when the committee was established, or attached again with an earlier date overlapping a recorded period. The committee then looked "joint" (two attachments). Detaching its only real unit was recorded, but the committee did not end and its chair stayed in office. A backdated attachment could also override a recorded detachment.

The Principal authorised a narrow corrective amendment to the accepted S3-1a domain (D-295) for this defect only ("Option A", 2026-11-19). The wider questions about backdating (Q-1 … Q-4 of the independent review) are **not** decided here.

**Where it fits.** Domain layer, `App\Contexts\Governance\Domain\Organisational\Organ`: an invariant of the record, so every caller is protected. No handler changed. The refusals reach callers through the existing pipeline as `GovernanceOutcome::refusedByRule(...)`, which records nothing.

## Key files
| File | Change |
|---|---|
| `app/Contexts/Governance/Domain/Organisational/Organ.php` | `establish` refuses a unit listed twice; `attach` refuses a period overlapping a recorded one of the same unit; invariant B-1 in the class docblock |
| `app/Contexts/Governance/Domain/Organisational/Violation.php` | `DuplicateUnit` (`duplicate_unit`), `AttachmentPeriodOverlaps` (`attachment_period_overlaps`) |
| `tests/Unit/Contexts/Governance/Domain/Organisational/OrganTest.php` | five `test_b1*` tests |
| `tests/Unit/Contexts/Governance/Application/Organisational/OverlappingAttachmentsTest.php` | the reviewer's probes P1a, P1b and P4, kept through the real handlers |

## How it works

```php
// Organ::establish: a unit may appear only once (UnitRef::equals, case-insensitive ids)
foreach ($units as $i => $unit) {
    $organ->requireAttachable($unit, $from, $active);
    foreach (array_slice($units, 0, $i) as $earlier) {
        if ($earlier->equals($unit)) {
            throw new GovernanceRuleViolation(Violation::DuplicateUnit);
        }
    }
}

// Organ::attach: the new period [on, open) overlaps a recorded period of the same unit
// unless that period ended on or before `on`
foreach ($this->attachments as $a) {
    if ($a['unit']->equals($unit) && ($a['until'] === null || $on->isBefore($a['until']))) {
        throw new GovernanceRuleViolation(Violation::AttachmentPeriodOverlaps);
    }
}
```

The existing `AlreadyAttached` check runs first and is unchanged: attaching a unit on a day it is attached still answers `already_attached`. The overlap check covers the rest, namely a period that starts *before* a recorded period of the same unit.

| Situation | Answer |
|---|---|
| `[ROOT, ROOT]` at establishment | refused, `duplicate_unit`; nothing recorded |
| unit attached 20, detached 30; attach again from 15 | refused, `attachment_period_overlaps`; history unchanged |
| unit attached 20, detached 30; attach again from 30 (or later) | recorded: periods that touch on a day do not overlap |
| a unit with **no** recorded period, attached with an earlier date | unchanged (still recorded): this is Q-1's territory, not B-1 |
| one-unit committee, only unit detached on a competent resolution | committee ends that day; D-145 ends its office |

**A consequence worth knowing:** an attachment always runs open-ended from its date, so attaching a unit *before* an already recorded period of that same unit always overlaps it. That follows from the overlap invariant. It is not a general ban on backdated attachments (Q-1, undecided).

**Atomic:** both checks run before anything is changed: no attachment is added and no event is raised for a refused act.

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php --filter b1 tests/Unit/Contexts/Governance/Domain/Organisational/OrganTest.php
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational/OverlappingAttachmentsTest.php
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Domain/Organisational tests/Unit/Contexts/Governance/Application/Organisational
```
Evidence (2026-11-19):
- **RED 1:** the new tests errored on the missing `Violation` cases (expected).
- **RED 2:** with the cases present, **5 failed** because nothing refused the duplicate or the overlap. The other 4 passed on the old code by design (they protect behaviour that must not change).
- **GREEN:** domain 75 tests, application 84 tests, both purity guards.
- **Mutation:** 676 mutants, 650 killed, 15 escaped, 11 not covered. The survivor set is identical to the one the independent review triaged; every new mutant from this change is killed.

One test expectation of mine was wrong during RED (day 29 still lies in the first period 20–30). It was corrected in the test, not the code.

## Pitfalls
- Compare units with `UnitRef::equals`, never with `===` on objects or raw strings.
- Do not "repair" an overlap by shortening or merging periods: refused acts change nothing, and recorded facts are never rewritten (D-304).
- Q-1 … Q-4 (independent review §10) stay open. Do not encode an answer to them in `Organ`.

**Traceability:** independent review `docs/publicdigit/architecture/reviews/2026-11-19-governance-s3-1b-independent-review.md` (B-1) · Principal authorisation, Option A, 2026-11-19 · round 7, D-145, D-295, D-301, D-304 · PBDIGIT-389.
