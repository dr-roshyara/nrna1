# EKS-63 — Hold change-contract lifecycle in the existing workflow-state engine

**Raised:** 2026-11-27 · **Source:** review X-4 · OQ-4
**Status:** BLOCKED: needs a KOS-AI-ORCH-001 boundary amendment · **Class:** architecture (reuse of an existing engine)

## The problem, in business terms

A contract's status (proposed → approved → authorised → completed) is today only a *declared* value in a document. A real lifecycle needs an append-only history that cannot be silently rewritten. That engine already exists (`.claude/scripts/workflow-state.php`), but its approved boundary says *"Increment 2 is not authorized: no lock, no lease, no hook, no enforcement."*

## What is asked

1. The boundary owner decides whether `change-contract` may be registered as a workflow and read by a gate.
2. If yes: a Python adapter calls the PHP engine (never a rewrite; ES-005.4), plus contract tests.

## Acceptance criteria

- [ ] Boundary amendment decided by its owner.
- [ ] Then: an adapter story with RED tests for legal and refused transitions, where APPROVED ≠ AUTHORISED.
