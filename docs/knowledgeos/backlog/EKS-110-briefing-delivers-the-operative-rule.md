# EKS-110 — The briefing delivers the operative rule, with per-clause provenance

- **Raised:** 2026-11-30.
- **Source:** EKS-108 evidence and the Principal's "start A" direction (2026-11-29/30): fix briefing extraction first.
- **Class:** EKS implementation, Python, TDD. Risk tier **R1** (classifier). Plan: `docs/plans/20261130-1000-eks-110-briefing-operative-rule-plan.md`.
- **Status:** **FINAL STATUS: ACCEPTED BY PRINCIPAL — 2026-11-30. CLOSED.**
  - Principal: "EKS-110: ACCEPT … Do not reopen EKS-110. Do not implement EKS-111."
  - Not merged or pushed.
- **History:** implemented; reviewed ACCEPT WITH CONDITIONS; correction round 1; focused review ACCEPT.
  - Plan approved 2026-11-30.
  - Commits: RED `9fe6438aa` · GREEN `3f6b5d7a2` · content `231e6f579` · guide `990148a67`.
  - Independent review: `docs/eks/evaluation/20261130-eks-110-independent-review.md`, with findings F-1 … F-8.
  - Correction round 1 (authorised by the Principal, 2026-11-30): F-1 … F-4, F-7 and F-8 closed. Focused re-review: **ACCEPT** (`docs/eks/evaluation/20261130-eks-110-correction-round-1-focused-review.md`). N-1 and N-2 are non-blocking and recorded as backlog item **EKS-111** (not authorised).
  - **Awaiting the Principal's final acceptance.**

## Problem (evidence)
- **The failure.** In EKS-108 the briefing selected the right decision, **D-210**, but delivered only its build-gate clauses (3) and (6). The rule that decided the task — *"Communication and Deliberation never read Membership: they receive standing through Organisation"* — lives in the accepted text D-210 accepts (M-TDD-01 rev 4 :76–77) and in CR-02:37 (ACCEPTED, D-161). It was never delivered, and the implementer had to rediscover it with about 10 tool calls.
- **Root cause [V].**
  - Each package item has **one provenance**: the decision row.
  - A `Clause` is only `text` + `label`, with no source of its own (`domain/briefing.py:152`).
  - So the package **cannot carry, cite or verify** a clause from the accepted text a decision points to.
  - The package author therefore quoted the row's own gate clauses (`…membership-pilot-package-draft.md:362–368`).

## Business need
An agent working on a Membership task must receive the **operative rule** with its exact source and status. A decision header alone is not enough.

## Scope
1. Each extract clause may carry its **own provenance** (file, line, commit). When absent, it defaults to the item's provenance (backward compatible).
2. A **deterministic verbatim check:** each clause's text must appear at its cited line at its cited commit. The check runs in the package loader or a `verify` mode, and fails closed on a mismatch.
3. Markdown and JSON output show **per-clause provenance** (`path:line@commit`).
4. **Package content (the draft, non-authoritative):** D-210's item carries the operative direction rule from the accepted text, within the clause limit (see Q-2).
5. Tests first; a developer guide; architecture tests stay green.

## Non-goals
- No change to the context map (that is improvement B), delivery (C) or LCOM4 (D).
- No new packages and no other contexts.
- No interpretation of decisions (the "records, never decides" rule).
- No hook or `settings.json` change.
- No PublicDigit code.
