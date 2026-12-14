# PBDIGIT-459: make the C-1a guard tests N17 and L8 independent of machine settings (backlog)

**Status:** PROPOSED · prepared by PDGE on the Principal's decision D-610 (3), 2026-12-14; not authorised.

| Field | Value |
|---|---|
| Origin | PD-Architect's D-608 (3) confirmation of the PBDIGIT-452 plan, recommendation B-2 (`docs/publicdigit/reviews/2026-12-14-D608-3-pd-architect-confirmation-pbdigit452-plan-rev1-2.md`, `cfa0e7b0a`) |
| Bounded context | Communication (the C-1a dependency-scan guard, D-555 … D-561) |
| Owner when authorised | PD-Implementation-Engineer, in the Communication lane |
| Business objective | The Newsletter's architecture guard gives the same answer on every machine, so a red result always means a real violation |
| Q1 · Minimum-capability step (D-423) | Newsletter Release 1 (supporting: the guard protects it) |
| Q2 · Authorising decision | D-610 (3) authorises preparing this item, not the work |
| Q3 · Dependency it satisfies | removes the need for PBDIGIT-452's containment settings (`pcre.jit=0` on one step, the `de_DE.UTF-8` locale) |
| Q4 · Evidence of completion | N17 and L8 pass, or fail with an explicit environment message, with JIT on and without the locale; PBDIGIT-452's containment can then be removed in a later slice |

**Note:** PBDIGIT-452 contains the problem without fixing it; the C-1a guard is frozen in that slice. This item is the fix. The order relative to PBDIGIT-452 is the Principal's to set.

**Traceability:** D-608 (3), D-610 (3); PBDIGIT-452; C-1a (D-561).
