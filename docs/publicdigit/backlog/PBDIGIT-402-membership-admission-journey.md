# PBDIGIT-402: membership admission journey for new members (MEM-07)

**Status:** IN PROGRESS · MEM-07 design: part 1 Rev 2.3 committed (`fcf8caa2c`), re-review RV-20261214-03 running; rulings D-562 … D-575, D-582 … D-584, D-587, D-589 … D-592; no implementation authorised *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-21 by Session C; revised 2026-11-21 under **Option A**, review IR-P-03) · `NEEDS_BUSINESS_DECISION` · **Context:** Membership (steps) + Governance (authority) · **D-266 phase:** **S2**. Admission needs Governance's authority answer (S3-1e) and Identity I-4. **It does not need Organisation S4.** Official placement is a separate, later Organisation fact (PBDIGIT-403 S4-e) · **Not authorised.**

> **Option A applied:**
> - the admission registers the member whether or not official placement can be established;
> - the unit the applicant selected, and the admission names ([PA] "admission names the unit"), is kept as **unconfirmed placement information** until Organisation establishes placement;
> - the lifecycle (in force, suspended, lapsed) never depends on placement.

## Business problem
A new person cannot apply to join an organisation in the new model. The application journey (draft, submit, completeness, decision) is not designed. Register MEM-07 is `NEEDS_BUSINESS_DECISION`.

## Expected outcome
1. A signed-in person (I-4) applies and selects a working unit, which may differ from their address ([PA] 2026-11-21).
2. A designated admitting body decides; the admission names the unit ([PA] "admission names the unit").
3. The member is placed per the accepted rules; nothing is admitted without authority (D-149).

## Accepted constraints
- D-2 (the application is outside the Member aggregate);
- D-149 (nobody admits until designated);
- D-163 (explicit term);
- D-172 (placement only where the designation includes it);
- D-207 (an application creates no belonging);
- D-210 §6 (admission → placement message);
- D-80 (address never decides the unit).

## Principal decisions needed first (do not infer)
1. **A-1, B-1, B-2:** procedure ownership; returning, amending or withdrawing an application; optional steps.
2. **Placement authority:** does every admitting body automatically get the power to place, or only when the organisation grants it (the C-2 designation template)?
3. **When nobody may place:** is the selected unit kept (G-3), or does the member go to the top unit? This needs **Q-207** clarified first.

## Dependencies
- **Design and implementation:**
  - I-4 (PBDIGIT-349);
  - S3-1e (PBDIGIT-389, `AuthorityCheckPort` wired to Governance);
  - MEM-12 (read contracts) for the applicant's own view.
- **Integration only (later, not a prerequisite for admission):** PBDIGIT-403 S4-e receives the unconfirmed placement information through the explicit contract (OQ-401-3 / Q-207) and establishes official placement.
- **The accepted mechanism (D-210 §6, D-172):** where the admitting body's designation includes placement, `place-member` is answered in the same request. Organisation records the belonging from the admission act **once S4 exists**. Until then, the member belongs by the labelled platform default (D-114, D-172) [V record :884, :1143].

## Exclusions
Payment, the membership card (MEM-10), notifications.

## Acceptance criteria (proposed)
- A submitted application creates no membership and no belonging.
- With no designated admitting body, the application waits (`Undetermined`) and nothing is recorded.
- The admission records `Admit` with its term and decision provenance, emits C1, and sends the admission message naming the selected unit.
- The member's placement follows the answers to decisions 2 and 3.
- **Option A:**
  - admission succeeds without any Organisation call; the named unit is kept as unconfirmed information;
  - no read contract shows it as the member's unit;
  - the membership lifecycle never depends on it.
- **Open:** OQ-401-1, OQ-401-2, OQ-401-4 and OQ-401-5 apply here too (status without official placement; verification; an invalid unit; participation).

## Four different "units" (IR-P-04; do not conflate)

| Term | What it is | Owner | Becomes official placement? |
|---|---|---|---|
| **applicant-selected unit** | the unit the applicant chose (may differ from the address, [PA]) | Membership (the application, D-2) | no |
| **unit named in the admission act** | the unit the admitting body names ([PA] "admission names the unit") | Membership (the admission's decision provenance) | **only if** the admitting body's designation includes placement (D-172): then `place-member` is a placement act, which Organisation records when S4 exists (D-210 §6). **Otherwise it is supplied information only** |
| **supplied placement information** | what Membership hands to Organisation through the approved contract (Decision 2) | Membership keeps the original; Organisation decides what happens to it | no; Organisation decides |
| **official placement** | Organisation's belonging by an authorised act | Organisation | yes |

- Governance AuthorityCheck is unchanged: `Undetermined` or unavailable is never approval (D-149, D-167, D-238).
- **Decision 3:** until an authorised placement act, the member belongs to the root unit by the labelled default (D-114, D-172).

## Tests
- Domain (application states); application (authority doubles: authorised, not authorised, undetermined, unavailable).
- PostgreSQL; contract test for the admission message once its schema exists (G-1, G-2).

## Definition of done
As PBDIGIT-401.

## Priority
**High**, but after PBDIGIT-401 for the first customers. Their members arrive by import; new joiners come later.

## Traceability
Register MEM-07, MEM-08, MEM-09; audit AG-4, AG-8; revision 5 review R5-9, R5-10.
