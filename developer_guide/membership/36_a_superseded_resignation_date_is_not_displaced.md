# 36: A superseded scheduled resignation's date is not displaced by a correction (D-245; S2-5 Q-9), PBDIGIT-354

**Decision:** **D-245** (Q-9 Option A, 2026-11-16). Builds on D-240 (guide 33), MI-3 (guides 31–32) and the correction use cases (guides 34–35).
**Plan:** `docs/plans/20261115-0510-release-1-build-slice-s2-membership-lifecycle-plan.md` §7f (the decision paper).
**Evidence:** `docs/publicdigit/membership/evidence/2026-11-16-pbdigit354-s2-5-q9/`.

## Business purpose

1. A member declared "I resign from **3 November**".
2. Before that date, an ending effective **29 October** was recorded.
3. On 3 November the declaration was superseded: the membership had already ended.
4. Later the 29 October ending turns out to be wrong.

**Correcting it to 3 November or later is refused.** Such a correction would make the person a member, with rights, after the date they themselves declared.

**The right record is made with two existing acts, each with authority and evidence:**
1. **Void** the wrong ending (it never reflected reality); the membership period is open again.
2. **Record the resignation effective 3 November** (resign now with the declared date, backdated under D-5(b)), citing the member's declaration.

The membership then ends on the member's own date. The superseded declaration stays in the history, unchanged ("superseded is final").

## The rule and where it lives

| | Refused by a `scheduled` declaration of the period | Refused by a `superseded` one |
|---|---|---|
| a **new End** effective on / after its date | yes (D-240) | **no** (this is the remedy) |
| a **Correct** moving the period's end onto / after its date | yes (D-240) | **yes (D-245)**: `superseded_scheduled_resignation_takes_effect_first` |
| either, strictly before the date | no | no |

- **Domain:**
  - `ScheduledResignation::refusesCorrectedEndOn(TimePoint)` (for a Correct);
  - `refusesCompetingEndOn(TimePoint)` (for a new End, unchanged).
- **Enforcement:** `PostgresMemberRepository::pendingScheduledResignationRefusal()`.
  - It is the same single point, under the same locks as D-240: the organisation's clock row (the confirming step that supersedes takes it too), then the membership row.
  - It asks the declaration the question that matches the fact: a Correct, or a new End.
- **No migration, no link column.** A superseded declaration of the period means the period ended before its date, so the judgement is by period and date.

## Testing

```
vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Membership/Domain/Organisational/ScheduledResignationTest.php
MEMBERSHIP_PG_IMAGE=… MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh --testsuite MembershipPostgres --filter 'PostgresCorrectAndVoidTest|PostgresScheduledResignationRaceTest'
```

- **Domain:** `test_d245_a_corrected_end_is_refused_by_a_pending_or_superseded_declaration`.
- **PostgreSQL:** `test_d245_after_supersession_…`, the whole plan §7f sequence, including the remedy recording exactly one End on 3 November.
- **Real concurrent processes:**
  - a correction waiting on the clock row while the confirming step supersedes is refused;
  - 8 free rounds: the correction never lands.

## Pitfalls

- **Don't extend D-245 to new Ends.** Mutant G4 shows that would block the remedy.
- **"On or after", not "after"** (mutant G2): a correction to exactly the declared date is refused too.

**Traceability:** PBDIGIT-354 S2-5 · D-245 · D-240 · D-201 · D-5(b) · MI-3 · M-TDD-01 §5.2.
