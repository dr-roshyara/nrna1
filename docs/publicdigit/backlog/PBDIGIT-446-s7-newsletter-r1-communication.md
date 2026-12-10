# PBDIGIT-446: S-7 Newsletter R1 — the Communication context's first capability

- **Status:** PLAN APPROVED (D-548). **C-0 CLOSED (D-549)** on branch `communication/pbdigit446-c0` (`0d0cf39f6`, `626f64b77`, `21876577d`), **merged locally into `election-flow-updated` as `d3c5c0671` (D-550; no push)**. Every later slice needs its own GO.
- **Epic:** PBDIGIT-406 ("Newsletter S6", the tracker's S-7).
- **Plan:** `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 2.4.1. **ADR:** `docs/publicdigit/adr/ADR_20261210_1200_Communication_Context_And_Newsletter_R1_Boundaries.md`.
- **Owner:** Session A.

## Business
An organisation's designated editor sends an issue of a root-level newsletter series to the members in good standing; recipients come from authoritative standing at one τ; every delivery is traced; a failure is never reported as success. Synthetic pilot only; no real sending.

## Slices
| Slice | Content | GO |
|---|---|---|
| C-0 | the Communication boundary guard (first test) and the context skeleton; fix-up C-0b | **given (D-548); CLOSED (D-549)** |
| C-1 | **plan Rev 1 PROPOSED: `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md` (C-1a guard, C-1b domain; each its own GO)**. **First RED: the guard on tokenizer-resolved names (C0b2R-1 … 5, D-549), with an explicit allowlist of published contracts (C0R-6 in full) and an exact class inventory (D-549 addendum); defined name resolution (namespaces, groups, aliases, FQNs, comments/whitespace, case, malformed imports, built-ins) failing closed when unresolvable**; then the domain | not given |
| (G-1) | Governance prerequisite (PBDIGIT-447, proposed): primitive published K-5/K-7 entries, the authority answer(s) for series operations, D-368 F5/F6 | not given (its own story) |
| (O-1) | Organisation prerequisite: an additive published `OrganisationCalendarQuery::now()` | not given (its own story) |
| C-2 | series, draft, send (after G-1 and O-1) | not given |
| C-3 | delivery (R3-equivalent; after the Q-4 and Q-15 amendments, D-548) | not given |
| C-4 | opt-out, with the advisory lock and the race test | not given |
| C-5 | end to end, close-out | not given |

## Blocks production
PBDIGIT-444; counsel (D-158, D-353); the provider's idempotency (D-210 (4)); PBDIGIT-398 (per-symbol allowance).
