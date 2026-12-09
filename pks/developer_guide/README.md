# PKS: PublicDigit's developer-guide conventions

**Date:** 2026-12-09 · **Ruling:** R-105 (`engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md`), a narrow extension of R-101 · **Plan:** `docs/plans/20261209-1405-eks-130-story-developer-guide-capability-plan.md` (EKS-130, slice S1)
**Classification:** Product Knowledge, machine-readable and product-owned · **Status:** PILOT. Nothing here blocks work, and nothing here replaces the existing rule yet.

## What this is

The first capability of the PKS → EKS architecture:
- **after a story, EKS asks an AI agent, through PKS, to write the developer guide for the code the story added;**
- **then EKS checks the guide.**

| Part | Owner | Where |
|---|---|---|
| The conventions: which code belongs to which guide area, which sections a guide needs, naming, invariants | **PKS** (this folder) | `conventions.yaml` |
| The mechanism: `guide brief` (the brief for the AI) and `guide check` (sections, grounding, coverage, traceability) | **EKS**, product-independent | `scripts/knowledgeos/governance/engineering_path/` (slice S2, not built yet) |
| The guides themselves | the product | `developer_guide/<area>/` (unchanged, R-105 §3) |

**Dependency direction: PKS → EKS.** The engine receives `conventions.yaml` through `--rules` and names no product (R-101 §3, R-102).

## Where the content comes from

Copied, not invented:
- the required sections, naming and invariants from `.claude/CLAUDE.md`, "Developer Guide — Definition of Done";
- the area mapping from `.claude/scripts/dev-guide-reminder.sh`;
- the heading variants from existing guides (e.g. `developer_guide/organisation/12_*`, `13_*`).

## Known, temporary duplications (EKS-130 plan DD-6)

- **The area mapping** also lives in the Stop hook `.claude/scripts/dev-guide-reminder.sh`.
- **The rule** also lives in `.claude/CLAUDE.md` and ES-004.
- **Why both remain:** they are the current, working instruction. Removing them is a later decision for the Principal, **only if the pilot (S3) shows the capability works**. Until then, change both places together.

## Status of the capability

- [x] S1: conventions (this folder)
- [ ] S2: engine `guide brief` / `guide check`, test-first
- [ ] S3: blind pilot on S-5 Steps 6–8 against the hand-written guide 13; the Principal assesses
