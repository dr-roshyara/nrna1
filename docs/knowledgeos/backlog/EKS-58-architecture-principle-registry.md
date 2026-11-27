# EKS-58 — Architecture principle registry: the 97 lessons, mapped once to EKS controls

**Raised:** 2026-11-27 · **Source:** plan rev 2 REQ-01/02 · review §5
**Status:** DONE (2026-11-27) · **Class:** engineering capability (advisory, Problem A)
**Authorised by:** the Principal, 2026-11-27 (advisory increments, strict TDD)

## The problem, in business terms

The 97 architecture lessons exist only as a chat-style document. Nobody can tell which lessons EKS already controls, which ones are deliberately left to judgment, and which ones have no home. Without one canonical register, every session reinterprets the book on its own.

## What is asked

A **single canonical registry** (`data/principles.yaml`) plus a **deterministic validator** (Python, TDD):

- exactly 97 rows (ids 1…97, no gaps, no duplicates);
- one **primary class** per row: `INV | GATE | HEUR | REV | NONE`;
- zero or more **secondary** classes;
- a non-empty **EKS home** (existing rule id or file) and a **rationale** per row;
- the NONE meaning (*"not assigned a formal enforcement mechanism in the current EKS control model; remains part of architectural practice and professional judgment"*) is **stated once** at registry level (`class_definitions.NONE`) and validated. Each NONE row gives its own rationale. *(Refined during implementation: repeating the sentence 12 times would violate ES-005.4.)*;
- review §5 reclassifications applied (#11 → HEUR, #20 → GATE, #71 → GATE, #88 → HEUR), so the totals are **INV 7 · GATE 31 · HEUR 20 · REV 27 · NONE 12**.

## Acceptance criteria

- [x] RED tests first: valid registry; missing id; duplicate id; unknown class; empty home; non-canonical NONE definition; count ≠ 97 (`tests/test_principles.py`, `tests/test_cli_principles.py`).
- [x] GREEN: the real registry validates and every home resolves; the CLI `principles validate` exits 0.
- [x] Class totals printed by `principles summary` match the numbers above. Coverage: covered 34 · planned 51 · none 12.
- [x] Developer guide step written: `developer_guide/engineering_path/01_principle_registry.md`.
- [x] Layering guard `tests/test_architecture.py` (domain pure; application → domain only), mutation-checked.

## Evidence

`python3 -m pytest scripts/knowledgeos/governance/engineering_path/tests -q` gives **30 passed**. Neighbouring `commit_rule` suite: 40 passed (no regression).

## Claim boundary

The registry is **guidance and traceability**. A row says where a lesson is *handled*. It does not prove that the lesson is *followed*.
