# EKS-74 — LCOM4 measurement availability (computed on commit, but not stored or delivered)

**Raised:** 2026-11-27 · **Source:** the Principal's observation *"I have implemented LCOM4, but it is not usable. The system does not provide the measurement"*, traced in the EKS/PKS validation review · **Class:** observation-pipeline defect (candidate)
**Status:** **DEFERRED** by the Principal DDD Architect's review (2026-11-27): not authorised until `EKS-73`'s evidence is reviewed

## Finding (verified)

- `git-hooks/post-commit` runs `scripts/observations/observe.php --source=commit`; `ObservationRuntime` computes LCOM4 for changed `app/*.php`.
- The result is **not persisted** on that path: only the manual `lcom4-observer.php` writes `engineering/verification/observations/lcom4.jsonl` (2 rows, both 2026-08-03).
- It is **printed only when a recommendation fires** (rule R1: LCOM4 > 20).
- The edit-time trigger (`.claude/scripts/claude-code-trigger.sh`) exits 0 without `additionalContext`, so nothing reaches the agent.

## Framing (the Principal's Gaps 1 and 10)

This is **measurement availability**, not an EKS instruction capability. A metric is an input to engineering reasoning, not guidance. Do not make the agent act on LCOM4 thresholds.

## Open questions before any fix (the Principal's Gap 2)

1. Do `scripts/observations/Lcom4Collector.php` and `scripts/lib/EngineeringKnowledge/Capabilities/Cohesion/Domain/Lcom4.php` compute the same metric, with comparable output?
2. Do they have different purposes (a legacy collector vs a domain capability)? Which owns the measurement's lifecycle?
3. Is the missing persistence intended (recommendation-only by design) or a gap?
4. What does the dashboard consume, and from where?
5. What is the meaning of the threshold 20 in PublicDigit's code?

## Acceptance (only if authorised later)

Answers to 1–5 first (read-only); then RED tests for whatever is decided. No implementation choice or deletion before that.
