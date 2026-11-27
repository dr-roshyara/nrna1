# EKS-59 — Change risk tier and task classification (config-driven)

**Raised:** 2026-11-27 · **Source:** plan rev 2 REQ-03/04 · DD-7
**Status:** DONE (2026-11-27) · **Class:** engineering capability (advisory, Problem B)
**Authorised by:** the Principal, 2026-11-27 (advisory increments, strict TDD)

## The problem, in business terms

The process already says "non-trivial work needs a plan" (EP-01). But nothing records *how risky* a change is, so the same heavy process is either applied to everything or skipped. A change to vote anonymity and a typo fix currently look the same to the tooling.

## What is asked

- Risk tiers **R0 < R1 < R2 < R3** derived from **path rules in config** (`data/risk_rules.yaml`), never hard-coded.
- **Highest tier wins** across all changed paths. Each path reports the rule that matched it.
- **Task class** vocabulary (8 values): exploration · domain-discovery · architecture · change-impact · implementation · refactoring · defect · operations.
- Pure domain logic with no I/O. A YAML adapter loads the rules.

## Acceptance criteria

- [x] RED tests first: glob semantics (`**`, `*`, exact); highest-wins; unmatched path → default tier; empty change set → R0; reasons per path; invalid config rejected (`tests/test_classification.py`, `tests/test_cli_classify.py`).
- [x] GREEN: real rules cover the PublicDigit paths listed in plan rev 2 §6 (20 real paths pinned).
- [x] CLI `classify <paths…>` prints the tier and reasons (`--json` available).
- [x] Developer guide step written: `developer_guide/engineering_path/02_risk_tier_classification.md`.

## Evidence

85 tests pass. Registry row #32 moved from planned to covered.

## Claim boundary

A path rule proves **where** a change happened, not **what** it does (functional scope). A human may raise a tier at any time.
