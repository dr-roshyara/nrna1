# EKS-69 — EKS-59 acceptance conditions: tier rules review and guard-change discipline

**Raised:** 2026-11-27 · **Source:** EKS-66 audit, D-12 and D-13
**Status:** BACKLOG · **needs Principal authorisation** · **Class:** correction + governance

## The problem, in business terms

1. **Tests that guard R3 behaviour are classified R0.** Deleting `tests/Feature/VoteVerifyTest.php` (or any vote/code/result test whose name lacks "Anonymity" or "Tenant") is "routine". **Weakening a guard is as risky as changing the code it guards.**
2. **EKS did not apply its own rule to itself.** The EKS-59 commit widened the architecture guard's allow-list inside a feature commit. EKS's own rules class fitness functions as R2.
3. The tier rules are the implementer's judgment. **No human has reviewed which paths are R2 and R3.**

## What is asked

- Principal review of `data/risk_rules.yaml` (R2/R3 lists).
- RED-first: tests touching R3 subjects (vote, code, result, voter-slug, tenant) are R2 at minimum, pinned by real-path tests.
- A recorded rule (pointer in the developer guide, not a new standard): **guard or fitness-test changes go in their own commit, classified R2.**

## Acceptance criteria

- [ ] Principal has reviewed the tier lists (record the decision).
- [ ] New rule tests are RED first, then GREEN.
- [ ] Developer guide 02 updated.
