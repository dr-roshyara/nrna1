# PBDIGIT-420: GB-1 — Governance's filed documents (the `FiledDocuments` adapter and its development/test binding)

**Status:** NEW (created 2026-11-27 by Session A) · `NEEDS_TACTICAL_DESIGN` · **Planning authorised (D-429 (3)); code NOT authorised.** · **Context:** Governance · **Kind:** story (first working journey, gate GB-1; needed by S-6c of PBDIGIT-419)

## Business need
A party's founding rests on two documents: its **statutes**, and the **decision of its competent body naming the registrar** (D-148).
- Governance must be able to check that these are **on file in the organisation's own records** before it accepts the founding registrar.
- Today that check exists only in tests, so no founding can be recorded in development or test.

## Rules to protect
- **The organisation's records stay in its own database** (D-101).
- **Filed means it exists. It creates no authority** (D-148).
- **No external I/O inside the decision lock** (D-340).
- **Append-only:** a filed document is never changed or deleted.

## Plan
`docs/plans/20261127-1900-gb1-governance-filed-documents-plan.md` (candidate). Open questions Q-G1 … Q-G3.

## Done when
- RED → GREEN in a worktree;
- an independent review, the Principal's acceptance, the merge, and main-tree verification;
- guide `governance/25`.

## Progress
- [x] Discovery; plan Rev 1 written
- [x] Plan approved; go (**D-431**, 2026-11-27): G-1 … G-3 as recommended; G-4 requires verifying the D-288 production lock
- [ ] Implemented → accepted → merged

**Traceability:** D-101, D-148, D-288, D-340, D-398, D-411, D-429 · PBDIGIT-419.
