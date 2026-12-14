# PBDIGIT-446: S-7 Newsletter R1 — the Communication context's first capability

**Status:** IN PROGRESS · plan approved (D-548); C-0 closed and merged (D-549, D-550); C-1a accepted (D-561), not merged; C-1b design committed (`7de483131`), review not commissioned *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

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
| C-1 | **plan Rev 2.4.2 PROPOSED** (architecture and scope accepted by the Principal subject to two clarifications, applied in Rev 2.4.2; `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md`; C-1a guard, C-1b domain; each its own GO; **C-1a scope frozen**). **First RED: the guard on tokenizer-resolved names (C0b2R-1 … 5, D-549), with an explicit allowlist of published contracts (C0R-6 in full) and an exact class inventory (D-549 addendum); defined name resolution (namespaces, groups, aliases, FQNs, comments/whitespace, case, malformed imports, built-ins) failing closed when unresolvable**; then the domain | not given |
| (G-1) | Governance prerequisite, **story PBDIGIT-447**, plan proposal `docs/plans/20261210-1830-pbdigit447-g1-governance-newsletter-authority-and-participation-plan.md` | not given (its own story) |
| (O-1) | Organisation prerequisite, **story PBDIGIT-448**, plan proposal `docs/plans/20261210-1830-pbdigit448-o1-organisation-published-now-plan.md` | not given (its own story) |
| C-2 | series, draft, send (after G-1 and O-1) | not given |
| C-3 | delivery (R3-equivalent; after the Q-4 and Q-15 amendments, D-548) | not given |
| C-4 | opt-out, with the advisory lock and the race test | not given |
| C-5 | end to end, close-out | not given |

## Minimum Newsletter R1 capability: traceability (the Principal's direction, 2026-12-10)
**The objective is the smallest complete, testable root-level member newsletter journey — not a generic communication platform.** Every slice states which journey step it enables. **Architectural foundations (C-0, C-1) are not business capability and complete no step on their own.** Exclusions: no segmentation (geography, committee, office), no scheduling or campaigns, no generic permission engine, no production sending (Q-14).

| # | Journey step | Owning context | Required contract | Implementation slice | Evidence | Status |
|---|---|---|---|---|---|---|
| 1 | An authorised editor creates and manages a basic root-level newsletter (series, issue) | Communication (operational series and issues); Governance (who may) | G-1's authority answer(s) for establishing, drafting and sending (Q-13 (b)); K-5 `sendNewsletter` | C-1b (Series, Issue — no closing, Q-C1-7), C-2 (use cases) | — | **blocked** — G-1 not yet planned and approved; C-1 plan not yet approved |
| 2 | The audience comes from the authoritative member list at one τ | Organisation (K-4); time: Organisation (O-1) | K-4 `MembersOfScopeAsAt` (exists, PBDIGIT-445, D-546; not yet A-3-listed); O-1 `now()` (not yet existing) | O-1, C-2 | K-4: PBDIGIT-445 evidence (provider side only) | **blocked** — O-1 not yet planned and approved; consumer side not built |
| 3 | Governance authority and participation answers (K-5 editor; K-7 in force and not suspended) | Governance | G-1: primitive published entries for K-5 and K-7; D-368 F5/F6 resolved | G-1, C-2 | — | **blocked** — G-1 |
| 4 | Contact information from Organisation's published contract | Organisation | `PersonContactQuery` (exists; not yet A-3-listed) | C-3 | — | **incomplete** — not built on the consumer side |
| 5 | The editor sees the draft before sending (not a separate approval workflow) | Communication | — | C-1b (`Issue` draft), C-2 | — | **incomplete** |
| 6 | The audience snapshot is frozen; opt-outs respected | Communication | K-4, K-7 (via 2, 3) | C-1b (`SendSnapshot`, opt-outs), C-2 (send), C-4 (opt-out command, race test) | — | **incomplete** |
| 7 | The contact is read at delivery time | Communication (delivery); Organisation (contact) | `PersonContactQuery` | C-3 | — | **incomplete** |
| 8 | Delivery outcomes recorded truthfully, including uncertainty (`outcome-unknown`) | Communication | the mail port (Communication-owned) | C-1b (state machine D-7 … D-18), C-3 (store, CAS, PostgreSQL) | — | **incomplete** |
| 9 | Development and test only; no real sending | Communication | — | C-0 (guard, merged `d3c5c0671`), C-3 (`.test` adapter, refusing default), Q-14 (no entry point) | C-0 evidence (boundary only) | **incomplete** — the guard exists; the delivery restriction is C-3 |

**Critical path:** G-1 and O-1 (other contexts, their own stories and GOs) → C-2. C-1 runs in parallel and must not delay them.

## Blocks production
PBDIGIT-444; counsel (D-158, D-353); the provider's idempotency (D-210 (4)); PBDIGIT-398 (per-symbol allowance).
