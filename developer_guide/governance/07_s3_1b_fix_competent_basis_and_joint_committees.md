# 07. S3-1b correction: a competent basis, and joint committees only by resolution

**Purpose (business).** A recorded decision must not be used to justify an organisational change unless it actually established the deciding body's competence. A committee that serves several units must not be changed on a registrar's evidence alone. The Principal decided both on 2026-11-18, after the S3-1b verification found that the code accepted either:
- **D-300 (F-1 A):** only a *worked-out* or *asserted* competence evaluation can be a basis.
- **D-301 (F-2 B):** a joint committee is detached or ended only on a competent resolution part.

The correction itself is authorised by D-302.

**Where it fits.** Application layer, `app/Contexts/Governance/Application/Organisational/`. No domain change, no new business concept.

## Rules

| Rule | Where | Refusal | Source |
|---|---|---|---|
| A cited resolution part's competence must be **worked out or asserted**. A declared gap or a contradiction never authorises | `BasisResolver::resolve`, which **every** command uses | `CompetenceNotEstablished` | D-300 |
| A "missing" or "unrecognised" evaluation cannot exist: `Part::of` requires a `CompetenceEvaluation`, and `CompetenceKind` is a closed set of four | the type system (tested by reflection) | — | D-300 |
| A **joint** committee (more than one unit **on the day of the act**) is detached or ended only on a **resolution part**; evidence alone is refused. The part must then pass D-300 | `JointCommitteeBasis::refusal`, called by `DetachUnitHandler` and `EndOrganHandler` before the basis is resolved | `JointCommitteeNeedsAResolution` | D-301, D-296 |
| A committee with **one** unit may still be recorded from evidence (e.g. the last congress minutes) | — | — | D-148, D-159 |
| An empty resolution part cannot be recorded, so it can never be a basis | `Part::of` (domain; tested directly in `ResolutionTest::test_a_part_states_what_was_decided`, and through `RecordResolution` in `CompetentBasisTest`) | `InvalidArgumentException` | D-302 |

**Evidence versus authority.** "Recorded from evidence" says *that something happened*, with a document anyone can challenge (D-148, D-159). It does not establish that the organisation's constitution or a competent body decided it. For a joint committee D-296 requires that decision, so evidence may accompany the record but never replaces the resolution.

**Still open, on purpose:**
- **Action-type matching** ("this part decides exactly this act") is not decided (D-300 option B).
- **Whether the deciding organ was competent for this act**, and the constitutional route of D-296, belong to AuthorityCheck (S3-1d).

Until S3-1d, the constitutional route is not available. Without a resolution part, the command returns **`Refused`**: nothing is recorded and nothing is pending. That fulfils D-296's "the action waits" (D-306; guide 08).

## Behaviour on refusal

- Every refusal happens before anything is committed: the unit of work receives nothing.
- The committee keeps its units and stays active; no office or term changes. The tests assert the commit count and the state.

## Testing

- **RED:** the three new-rule tests first failed on the missing refusal reasons. Once those two values existed (and before any logic changed), they failed again, this time on behaviour: the act was still recorded.
- The other 7 tests pinned behaviour that was already correct (the accepted paths, a missing resolution or part, the empty part).
- **GREEN:** `tests/Unit/Contexts/Governance/Application/Organisational/CompetentBasisTest.php`, 10 tests.
- Domain and application together: 131 tests, 505 assertions. Guard: 5. Architecture suite: 375, with the 4 known Election failures.
- **Mutation:** 605 of 631 killed. **The new code has no escaped and no uncovered mutants;** the empty-part guard is now covered.
- The three review probes (evidence detaches a joint committee; evidence ends it; another organ's gap-declared part ends it) are all refused now.

## Pitfalls

- Do not let a caller work around D-301 by detaching a joint committee's units one by one on evidence. The check runs on every detach while the committee still has more than one unit.
- **Backdating** the act to a day when the committee had one unit was a way around this rule (review finding B1). D-304 closes it in the domain: an end or detachment before a recorded unit change is refused (guide 08).
- When adding a command that takes a resolution basis, use `BasisResolver`. Never build `Basis::resolutionPart` directly.

**Administrator instructions:** none. There is no migration, no configuration, and no route.

**Traceability:** D-148 · D-159 · D-296 · D-300 · D-301 · D-302 · GTS §3 · PBDIGIT-389.
