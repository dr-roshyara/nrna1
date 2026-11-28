# PBDIGIT-427: S-3 — the Organisation person record, organisation-local member number and contacts

**Status:** NEW (created 2026-11-28 by Session A) · **AUTHORISED for development and test (D-446)** (step 2 of D-442's order) · **Context:** Organisation (owner), with one call to Identity (`IssueReference`) · **Consumers:** S-5 (the import coordinator: corresponds register rows to persons), later S-7 (the newsletter sends to the contact address) · **Minimum journey:** Membership → Newsletter → root Forum (D-423).

## Why
A party joins PublicDigit with its existing member register. Before S-5 can import that register, the Organisation needs a place to hold each person it knows:
- an **organisation-local member number** (D-392), which is never reused as an identity (D-413);
- the **minimum person data** and a **contact address**, which is never the login address (master plan A-7, TC-8).

Without it, S-5 has nothing to correspond register rows to, and the newsletter (S-7) has no address to send to.

## What (to be designed first; plan to follow)
A tactical design plan (EP-01), built on a canonical-discovery inventory of what already exists (Organisation context, PL-13 P1/P2, `IssueReference`, D-392, D-413, D-414), covering:
- the person-record aggregate;
- its value objects and ports;
- the minimum fields;
- the member-number rules;
- the Identity call;
- persistence;
- a test-first list.

~~It must also lay out the ordering options with PL-13 P2~~ — **moot** (inventory): P2 came first (D-424) and S-3 reuses its skeleton, as PL-13 plan :73, :449 foresaw ("whichever comes second reuses the skeleton"). The master plan's :57, :69 wording is stale (to PBDIGIT-424).

## Progress
- [x] **Canonical-discovery inventory** (`docs/publicdigit/architecture/reviews/2026-11-28-pbdigit427-s3-canonical-discovery-inventory.md`): the PL-13 P2 ordering question is **moot** (P2 accepted D-424, merged `c18cdf2e1`; S-3 reuses its Organisation migration folder and provider). `IssueReference(O, E) → R` exists in Identity (no R → E lookup); `founding:registrar` must be adopted (D-433 Q-5); member number per D-392 / D-413 (no format decided); minimum fields only proposed (TC-8). Eight open questions for the plan.
- [x] **Tactical design plan written** (`docs/plans/20261128-1124-s3-organisation-person-record-tactical-design-plan.md`, CANDIDATE, R2): decided rules, implementation choices and nine questions Q-S3-1 … Q-S3-9 with options and recommendations
- [x] **Independent review: APPROVE WITH CHANGES** (`docs/publicdigit/architecture/reviews/2026-11-28-pbdigit427-s3-plan-independent-review.md`); S3P-1 … S3P-14 all accepted → **plan Rev 2** (Q-S3-8 withdrawn as decided by D-414; new Q-S3-10, Q-S3-11; Q-S3-7 split)
- [x] **Plan Rev 2 approved, implementation authorised (D-446)**
- [ ] Implementation test-first in its own worktree → independent review → acceptance → merge → main-tree verification

## Acceptance (when authorised)
Test-first; PostgreSQL tests on the isolated harness, including organisation isolation; architecture guards (Organisation owns the record; no cross-context persistence access; no login address used as contact); an independent review; the Principal's acceptance; a developer guide; administrator instructions only if new runtime setup is introduced.

## Not in scope
S-5 (the import), S-6e, MEM-12, S-7, the Forum; production; any personal data beyond the decided minimum.

**Traceability:** D-392, D-413, D-414, D-423, D-442 · master plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` (A-7, A-8, S-3 :57, GB-3 :69) · roadmap FWJ-S3.
