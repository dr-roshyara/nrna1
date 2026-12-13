# Communication — developer guide index

The Communication bounded context (newsletter series, issues, send snapshots, deliveries, opt-outs). Decisions: `docs/publicdigit/adr/ADR_20261210_1200_Communication_Context_And_Newsletter_R1_Boundaries.md` (D-548); plan `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 2.4.1; story PBDIGIT-446.

| # | Guide | Slice | Status |
|---|---|---|---|
| 01 | [The boundary guard and the context skeleton](01_c0_boundary_guard.md) | C-0, C-0b | written with the slice; updated by the fix-up; corrected in C-1a (mechanism superseded; Q-C1-4, C0b2R-3, C0b2R-4) |
| 02 | [The name-resolving Communication guard](02_c1a_name_resolving_guard.md) | C-1a, C-1a-r, C-1a-f | written with the slice (plan `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md` Rev 2.4.11; D-551; GO-1, D-552); updated with the revision C-1a-r (Rev 2.4.14 §34; D-554); updated with the follow-up C-1a-f (Rev 2.4.16 §35/§35.12; D-555, D-556): F10 (k)/(k′), I1 and I2 narrowed, L-a closed, L-b/L-c, P1/P2 permanent — implemented; updated with the follow-up C-1a-g (Rev 2.4.20 §35.13 – §35.16; D-557 … D-560): F10 (k″) F1–F4, L-a closed for the stated forms and positions, L-d/L-e — implemented, independent review pending |

Later slices (C-1b domain, C-2 series/draft/send, C-3 delivery, C-4 opt-out, C-5 end to end) add one guide each when they receive their GO.
