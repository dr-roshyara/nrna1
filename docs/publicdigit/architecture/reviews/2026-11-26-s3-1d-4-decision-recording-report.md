# S3-1d-4: decision recording and status reconciliation (report)

**Date:** 2026-11-26 · **Author:** Session A · **Authority:** the Principal adopted PD-1 … PD-4 of the decision brief (`2026-11-26-s3-1d-4-gq3-principal-decision-brief.md`) ("I accept the recommendations written in the document") and authorised a narrow documentation action · **Kind:** documentation only; no code, tests, CI or migrations.

## 1. Decisions recorded
In the decision register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, §11.200. Next free: **D-369**.

| # | Decision | Limits recorded |
|---|---|---|
| D-366 (PD-1) | **GQ-3 reconciled with D-357 (option M):** every Governance query uses the one per-organisation `governanceClosedThrough`, close then read | A contract reconciliation, not a new proof; identical values across calls not required and not proven. The shared-head refusal is the evidence; the "non-decreasing" assertion is not (F3). **GQ-3's T-1 part open** (S3-1d-3) |
| D-367 (PD-2) | **Newsletter R1 temporal contract:** the editor's AuthorityCheck is re-checked at send time and stored; K-4 and K-7 apply at the send's one τ; the snapshot records the answers and basis | **S3-2 must not make written rules recordable until K-7 can meet the send's τ.** No shared-τ API, combined query, cache or rule history authorised |
| D-368 (PD-3, PD-4) | **The S3-1d-4 go recorded; S3-1d-4 accepted for development and test** (commit `3659a0785`) | F5, F6 before the first consumer; F2, F3, F7 later; F9, F10 observations. Not production, not Newsletter readiness, not S3-1d-3, T-1 or S3-2, no further implementation |

## 2. Records corrected
| File | Change |
|---|---|
| the decision register | D-366 … D-368 added |
| `docs/plans/20261123-0904-…-plan.md` | the 2026-11-23 history line (139) got a pointer; a new progress entry (the go, review, D-366 … D-368; §6 read under D-366) |
| `.claude/CONTEXT-publicdigit.md` | a new current entry; a pointer on the old history line 22 |
| `docs/publicdigit/DEVELOPMENT-STATUS.md` | the Governance row (§C), roadmap step 1 (§E), decision item 1 (§G), a change-log entry |
| `developer_guide/governance/20_…` and `00_index.md` | status lines only |

**History lines were annotated, not rewritten.**

## 3. Not changed (outside the authorised scope)
- **Still stating S3-1d-4 as open:**
  - `docs/publicdigit/backlog/PBDIGIT-389-…` (status line: "S3-1d-3, S3-1d-4, S3-1e not authorised");
  - roadmap row **GOV-04** ("Remaining: … S3-1d-4").

  One-line updates each, pending the Principal's approval.
- **F7's content half** (the unreachable `history-not-kept` mention in guide 20 and in `ParticipationRuleAnswer.php`), F2 (docblocks, incl. S3-1d-1) and F3 (a test label): for the later follow-up.

## 4. Verification
- `git diff --stat`: 6 files, +35 / −11.
- No personal paths.
- No code or test changes by this action.
- Other sessions' files untouched (`tests/Architecture/MembershipDecisionCreationTest.php` and others).

**Traceability:** D-73, D-161, D-168, D-210, D-216, D-357, D-359, D-366 … D-368 · review `2026-11-26-s3-1d-4-independent-review.md` · brief `2026-11-26-s3-1d-4-gq3-principal-decision-brief.md` · PBDIGIT-389.
