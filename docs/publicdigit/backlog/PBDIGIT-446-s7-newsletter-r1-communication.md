# PBDIGIT-446: S-7 Newsletter R1 — the Communication context's first capability

- **Status:** PLAN APPROVED (D-548). **C-0 authorised** (the Principal's instruction, 2026-12-10, recorded in D-548). Every later slice needs its own GO.
- **Epic:** PBDIGIT-406 ("Newsletter S6", the tracker's S-7).
- **Plan:** `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 2.4.1. **ADR:** `docs/publicdigit/adr/ADR_20261210_1200_Communication_Context_And_Newsletter_R1_Boundaries.md`.
- **Owner:** Session A.

## Business
An organisation's designated editor sends an issue of a root-level newsletter series to the members in good standing; recipients come from authoritative standing at one τ; every delivery is traced; a failure is never reported as success. Synthetic pilot only; no real sending.

## Slices
| Slice | Content | GO |
|---|---|---|
| C-0 | the Communication boundary guard (first test) and the context skeleton | **given (D-548)** |
| C-1 | the domain | not given |
| (G-1) | Governance prerequisite (PBDIGIT-447, proposed): primitive published K-5/K-7 entries, the authority answer(s) for series operations, D-368 F5/F6 | not given (its own story) |
| (O-1) | Organisation prerequisite: an additive published `OrganisationCalendarQuery::now()` | not given (its own story) |
| C-2 | series, draft, send (after G-1 and O-1) | not given |
| C-3 | delivery (R3-equivalent; after the Q-4 and Q-15 amendments, D-548) | not given |
| C-4 | opt-out, with the advisory lock and the race test | not given |
| C-5 | end to end, close-out | not given |

## Blocks production
PBDIGIT-444; counsel (D-158, D-353); the provider's idempotency (D-210 (4)); PBDIGIT-398 (per-symbol allowance).
