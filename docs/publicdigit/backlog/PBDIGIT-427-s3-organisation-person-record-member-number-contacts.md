# PBDIGIT-427: S-3 — the Organisation person record, organisation-local member number and contacts

**Status:** ✅ **DONE — accepted for development and test (D-448), merged `509256d3b`, main-tree verified (2026-11-28)** · created 2026-11-28 by Session A · authorised D-446 (step 2 of D-442's order) · **Context:** Organisation (owner), with one call to Identity (`IssueReference`) · **Consumers:** S-5 (the import coordinator: corresponds register rows to persons), later S-7 (the newsletter sends to the contact address) · **Minimum journey:** Membership → Newsletter → root Forum (D-423).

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
- [x] **Implemented test-first** on branch `organisation/s3-person-record` (`4357ed255`, `b7d2efb76`, `c325faef5`; tested-code hash `88359cb4…` = committed): Domain + Application (unit 46, RED first), migration 500200 + routed store + Identity adapter + wiring (PostgreSQL 19, RED first), guards (caller tripwire over app/ and routes/, boundary 6), ratchet +3 (219 / 286, D-446). Planted faults F1–F9 caught (F1, F3, F4 only on PostgreSQL). Regression: Organisation/Identity/Platform unit clean, Governance unit 13 legacy, Architecture no failures (72 × 08006), PostgreSQL 701 with only PBDIGIT-421's 17. Guide `developer_guide/organisation/04_s3_person_record_member_number_contact.md`; evidence `docs/publicdigit/organisation/evidence/2026-11-28-pbdigit427-s3/`.
- [x] **Independent implementation review: ACCEPT WITH CHANGES** (`docs/publicdigit/architecture/reviews/2026-11-28-pbdigit427-s3-independent-implementation-review.md`): S3I-1 (major: constraint mapping steerable by payload text), S3I-2 (major: the registrar's reserved recording key usable by callers), S3I-3 … S3I-7 minor / nit, S3I-8 an open question for the Principal (a member number on the registrar's record), S3I-9 observation. Disposition awaits the Principal.
- [x] **Findings followed up test-first (D-447)** — branch commit `a91736398`, tested-code hash `c2604d3e…` = committed: S3I-1 (server constraint name, exact; RED on PostgreSQL first), S3I-2 (reserved registrar key; adoption conflict fails closed; RED first), S3I-3 (retry once, then concurrent-change; RED first), S3I-4 (pending replay; added outcomes disclosed), S3I-5 (exact-file tripwire; gap shown with a probe), S3I-6 (missing tests added; 'staged race'), S3I-7; D-447 (1) pinned (the registrar's record may take a number once). Unit 57, PostgreSQL 22, faults F10–F11 caught; regression PostgreSQL 704 with only PBDIGIT-421's 17, Architecture no failures. Evidence 08–12.
- [x] **Accepted (D-448)** → **merged** `509256d3b` (`--no-ff` of `a91736398`) → **main-tree verified** (evidence 13: code = tested hash `c2604d3e…`; unit Organisation/Identity/Platform clean, Governance 13 legacy; Architecture only PBDIGIT-358's 4; PostgreSQL 704 with only PBDIGIT-421's 17). Branch and worktree kept until removal is authorised. *(Note: this story's and the session log's review-follow-up edits were swept into another session's commit `8a9f38dee`; content correct, attribution disclosed in `6d69c124c`.)*

## Acceptance (when authorised)
Test-first; PostgreSQL tests on the isolated harness, including organisation isolation; architecture guards (Organisation owns the record; no cross-context persistence access; no login address used as contact); an independent review; the Principal's acceptance; a developer guide; administrator instructions only if new runtime setup is introduced.

## Not in scope
S-5 (the import), S-6e, MEM-12, S-7, the Forum; production; any personal data beyond the decided minimum.

**Traceability:** D-392, D-413, D-414, D-423, D-442 · master plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` (A-7, A-8, S-3 :57, GB-3 :69) · roadmap FWJ-S3.
