# PBDIGIT-435: context-map completeness test, possible hardening (deferred from PBDIGIT-434 review F-5)

**Status:** `OPEN — recorded only, not authorised` · created 2026-11-30 by the EKS session · **Context:** product knowledge registry (`docs/knowledge/schema/bounded-contexts.yaml`) and its architecture test · **Source:** `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit434-independent-implementation-review.md`, finding 5 (note). The Principal deferred it: "no implementation now".

## Why
The PBDIGIT-434 completeness test enforces the plan's invariant D-2. The review found two edges **outside** D-2. Neither is a defect of PBDIGIT-434.

## What (candidates, not decided)
1. **Two keys mapping the same `code_path`.** It is not detected: the later key overwrites the earlier in the test's `$mapped` index.
2. **Non-normal `code_path`** (e.g. `./app/Contexts/X`). It is not normalised. The folder is then reported as unmapped, so the test **fails safe**. A rule could refuse non-normal paths explicitly, as the EKS parser does.

## Not in scope
- Anything else in the schema.
- `app/Domain/*` (Q-8).
- Election (ARB §3.7).
