# PBDIGIT-369: Reference Geography G-M2 backend read routes (search, publication history, approval status)

**Status:** APPROVED 2026-11-16 (D-263 contract, D-264 G-Q1 A, D-265 Q-F6 A); implementation AUTHORISED test-first; **IMPLEMENTED and TESTED 2026-11-16** (G-M2-a `333dc509f`; G-M2-b routes; guide 38; Session B handover `.claude/20261116-session-a-to-session-b-g-m2-read-contract-handover.md`; evidence `docs/publicdigit/reference-geography/evidence/2026-11-16-pbdigit369-g-m2/`). **DONE (implementation scope).** Not Principal-accepted; production still gated by P-1, P-3, PBDIGIT-359. **Context:** Reference Geography (read side; web adapter) · **Consumer:** PBDIGIT-365 (Session B)
**Contract:** `docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-g-m2-read-contract-proposal.md`

## Scope when authorised (strict TDD, isolated cluster)

- **G-M2-1** search over `lookup`;
- **G-M2-2** publication history over `publicationsSince`;
- **G-M2-3** publication detail with D-90 approval status;
- **G-M2-4** the place page's publications. **Only with G-Q1 A** (`publicationsConcerning`, a read-only contract extension).

**GET only, `auth`, Inertia props from published types only. No write, no person data, no domain change.**

## Not in scope

Any write UI; steward or publication actions (P-1); production data (P-3); the date picker (frontend only, Q-F7).

**Traceability:** G-5 (D-226 §3), D-79, D-83, D-90, M1 (PBDIGIT-355), PBDIGIT-365, PBDIGIT-346.
