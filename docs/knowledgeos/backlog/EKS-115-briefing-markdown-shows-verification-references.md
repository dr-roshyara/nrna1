# EKS-115 — The briefing's Markdown output shows the package's verification references (audit RC-C)

- **Raised:** 2026-11-30.
- **Source:** EKS operational effectiveness review (`docs/eks/evaluation/20261130-eks-operational-effectiveness-review.md`, RC-C, CONFIRMED).
- **Principal:** RC-C is the next repair in the accepted sequence; story and plan only.
- **Class:** EKS implementation, Python, TDD. Risk tier **R1**. Plan: `docs/plans/20261130-2200-eks-115-briefing-markdown-verification-references-plan.md`.
- **Status:** **APPROVED (Principal, 2026-11-30); Q-2 deferred; Q-3 note kept. IMPLEMENTED** (RED `5b11fc22e`, GREEN `a7fa9ee82`, guide `579977e1e`); **review ACCEPT WITH CONDITIONS (follow-up records only: EKS-116). FINAL STATUS: ACCEPTED BY THE PRINCIPAL AND CLOSED (2026-11-30).** EKS-116 stays unauthorised backlog.

## Problem (evidence)
- **Upstream: present.**
  - The package declares `test_refs` (Membership pilot draft, l.481: `tests/Architecture/MembershipDecisionCreationTest.php`, `…ElectionBoundaryTest.php`, `…LedgerClockArchitectureTest.php`, `…LedgerIsolationTest.php`, …).
  - The domain parses it (`domain/briefing.py:215, 365`).
  - The JSON result carries it unchanged inside the package record (`Briefing.to_dict` → `"package": _copy(p.fields)`).
- **Delivered Markdown: absent.**
  - `adapters/briefing_output.py` → `render_markdown` renders notices, resolution, critical items, by-reference items, conflicts, gaps and residuals, and **never reads `test_refs`**.
  - `.claude/CLAUDE.md` (EKS-85) instructs agents to request `--format markdown`, so the agent's delivered briefing has no verification references.
- **The contract requires them:** DEC-1 §7.4 item 9, "verification requirements"; its table: "Verification | references to relevant fitness tests and checks".
- **Consequence (audit, n = 1):** the GB-5 plan (l.288) records that the assignment context failed to point to the existing `MembershipLedgerIsolationTest`, which nearly produced a duplicate test.
- **The loss is Markdown-specific.** JSON is complete. It is a delivery-integrity defect, not an architecture defect.

## Scope
1. `render_markdown` shows the package's verification references, faithfully and in package order, under a clearly named section.
2. If a package has none, the section says so rather than disappearing silently.
3. Tests first. The developer guide (eks_briefing 02) is updated.

## Non-goals
- No change to the JSON.
- No change to the domain, knowledge selection, the package, or the task interpretation.
- No invented or inferred references.
- No other briefing capability.
- No EKS-114, LCOM4, worktree or Governance Engineer work.

## Recorded for the Principal (not decided here)
- **Two further fields are JSON-only:** the audit's RC-C also names `authoritative_sources` and `external_dependencies`. This story is scoped to verification references, as commissioned. Whether to render those two as well is **Q-2** of the plan: a decision, not an assumption.
