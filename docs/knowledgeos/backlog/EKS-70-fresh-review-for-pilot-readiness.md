# EKS-70 — Fresh independent review of EKS-58 and EKS-59 for advisory-pilot readiness

**Raised:** 2026-11-27 · **Source:** *Principal DDD Architect review: EKS-58 and EKS-59*, accepted by the Principal on 2026-11-27
**Status:** DONE (2026-11-27) · **ACCEPTANCE: pending (Principal)** · **Class:** verification (read-only)
**Report:** `docs/eks/architecture/brainstorming/20261127-1120-eks-58-59-fresh-review-pilot-readiness.md`
**Verdict (advisory):**
- No CRITICAL findings.
- 2 MAJOR: E59-1, the voting, eligibility and tenancy paths and their tests are under-classified; and E58-1/E59-2, the output wording over-reads.
- Pilot ready after a 4-item minimum correction.
- First probe proposed: PBDIGIT-396 F-2.
**Authorised by:** the Principal, 2026-11-27

## The problem, in business terms

The earlier audit (EKS-66) was written by the same session that wrote the code. Before EKS is used on real PublicDigit work, a **fresh reviewer** should answer a practical question:

> Is what we have **useful and truthful enough** to start a small advisory pilot, and what is the **minimum** that must be fixed first?

**Operating principle (Principal):** *build the smallest useful engineering control, test it in real development, and only expand when evidence justifies expansion.*

## What is asked

A fresh subagent reviews EKS-58 (`bc58c2bb4`) and EKS-59 (`b151b4c24`) **read-only**, verifying the EKS-66 findings independently rather than inheriting them. It classifies each finding CRITICAL / MAJOR / MINOR / OBSERVATION / DEFER and recommends:
- a **minimum correction scope**;
- **one small real development task** for the first pilot.

The reviewer changes nothing and commits nothing. The orchestrating session saves the report verbatim and commits that record.

## Acceptance criteria

- [x] Fresh subagent run, with a brief that does not contain the orchestrator's conclusions beyond the cited audit file
- [x] Report saved verbatim (placement PENDING per EKS-57)
- [x] No code, data, rule, guide, standard or existing backlog item changed by the review (verified: no stray working-tree entries, no leftover worktrees)
- [x] Orchestrator spot-check of the main finding E59-1: confirmed (VoteController R1, VoterEligibilityService R1, CodeControllerTest R0, Membership DTO R2)
- [ ] **Principal decides** the correction scope and the first pilot task (not this story)

## Deliberately not in scope

Narrowing EKS-67/EKS-69, the full 97-chapter verification, observer expansion (EKS-68), and any enforcement.
