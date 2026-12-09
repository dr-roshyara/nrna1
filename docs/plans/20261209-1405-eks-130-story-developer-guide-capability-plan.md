# Plan: EKS-130 — EKS capability "developer guide after each story", driven by PKS

**Created:** 2026-12-09 14:05 · **Status:** **APPROVED** by the Principal, 2026-12-09 ("approve the plan, yes to all four recommendations"); G-3 decision record §15. Slices need their own GO; none given yet.
**Identifier:** EKS-130 (rechecked free 2026-12-09).

Engineering briefing: skipped — the intended paths are scripts, `pks/` and docs, which lie under no bounded context (EKS-85 item 1)

## 1. Objective

Test one EKS capability **inside** the engineering loop, with a measurable outcome. After a story is accepted:
- EKS reads PKS (the product's conventions) and the story's commits;
- it asks an AI agent, through a generated brief, to write the developer guide for the code the story added;
- it checks the result.

The capability succeeds only if the guide it produces is **at least as accurate and complete as the guide written by hand**, with less human correction.

## 2. Background

- **The Principal's direction (2026-12-09):** "nrna1 is a product … EKS is also inside this product. We check one capability of EKS after completion of each story. EKS asks AI through PKS to write a developer guide about the code written." Then: guides "can also stay in [developer_guide] as it is now".
- **Why this capability:**
  - EKS-127 (briefing) and EKS-128 (classifier) showed no demonstrated contribution, partly because their output was not consumed by any step of the loop.
  - A developer guide is a required output of every step (`.claude/CLAUDE.md`, "Developer Guide — Definition of Done"), so this output is consumed.
  - It is also R-102's role in a concrete form: EKS supports the development and maintenance of PKS.
- **Canonical discovery:**
  - `developer_guide/` holds 141 entries. Organisation's guides `00_index.md` … `13_s5_steps6_8_guards_recovery_faults.md` were written by hand by Session A.
  - The Stop hook `.claude/scripts/dev-guide-reminder.sh` already maps code areas to guide areas. It **hard-codes product knowledge** in an alias map (e.g. `shared → audit_system`, `referencegeography → reference_geography`). That knowledge belongs in PKS.
  - The engine at `scripts/knowledgeos/governance/engineering_path/` (hexagonal: `domain/`, `application/`, `adapters/`) already reads PKS inputs through `--rules`. Its test `tests/test_architecture.py:81-88` enforces R-101: no product name or product path in the engine.
  - No existing capability generates or checks a guide.

## 3. Scope

**In scope:**
1. **PKS conventions file** (product-owned): the area mapping (path pattern → guide area, including the hook's aliases), the required guide sections from the Definition of Done, the naming rule (`00_index.md`, `NN_<step>.md`), and the invariants the guide must honour (anonymity: no voter↔vote linkage in examples).
2. **EKS engine, two generic commands** (product-independent, R-101):
   - `guide brief --rules <pks conventions> --range <base>..<head> [--story <id>]`: lists the production files changed in the range, grouped by guide area, and writes a brief for the AI. The brief names the target path, the required sections, the grounding rule ("cite only code at `<head>`") and the invariants.
   - `guide check --rules <pks conventions> --range <base>..<head> <guide.md>`: a deterministic check of four things:
     - (a) every required section is present;
     - (b) every repository path the guide cites exists at `<head>`;
     - (c) coverage, i.e. which changed production files the guide mentions;
     - (d) a Traceability line naming the story.
   - Exit codes follow the engine's existing convention.
3. **npm entry points** in `package.json`, product-owned like the existing `engineering-path:*` scripts.
4. **Pilot and measurement** (slice 3).

**Out of scope:**
- Changing the Definition-of-Done rule, the Stop hook or Session A's way of working.
- EKS calling an AI API directly: no keys, no network, no cost.
- Moving existing guides.
- Any hook that runs automatically.
- MEM-12.

## 4. Design decisions (proposed)

| # | Decision | Reason |
|---|---|---|
| DD-1 | **Guides stay in `developer_guide/<area>/`** (Principal, 2026-12-09) | One home for guides; no conflict with the Definition of Done |
| DD-2 | **EKS does not call the AI. It writes a brief that an agent executes, then checks the result** | Keeps EKS deterministic, testable and free of credentials; the agent is any Claude or Codex session |
| DD-3 | **Product knowledge in PKS, mechanism in EKS** (R-101 §3, R-102) | The engine gets the mapping through `--rules`; the architecture test keeps it product-free |
| DD-4 | **Pilot output is not written into `developer_guide/` while Session A also writes guides.** Pilot guides are kept as evidence under `docs/eks/evaluation/` | Avoids two guides for one step, and gives a clean comparison against Session A's hand-written guide |
| DD-5 | **Triggered by hand** by the EKS session after a story's acceptance decision, not by a hook | Does not interrupt Session A; automation only after a demonstrated result |
| DD-6 | The hook's alias map is **copied** into PKS for the pilot; the hook keeps its own copy until the Principal decides | A known, temporary duplication. Making the hook read PKS is a separate backlog item, so the hook is not changed now |

## 5. Risk tier

`npm run engineering-path:classify` (2026-12-09 14:05) over the intended paths printed **Risk tier: R2 (plan required (EP-01))**:

- R2 `package.json`
- R1 `pks/developer_guide/conventions.yaml` (default; no rule matched)
- R1 `scripts/knowledgeos/governance/engineering_path/{domain,application}/dev_guide.py`, `adapters/cli.py`, `tests/test_dev_guide.py`
- R0 `pks/developer_guide/README.md`

The conventions path depends on Q-2; the classifier is re-run if it changes.

## 6. Slices (each needs its own GO)

| Slice | Content | Done when |
|---|---|---|
| **S1 PKS conventions** | conventions file + README; the alias map copied from the hook; the sections copied from the Definition of Done | file validates; README states ownership (PKS) and the temporary duplication (DD-6) |
| **S2 Engine** | test-first (RED, then GREEN): domain (area mapping, section check, path grounding, coverage), application, CLI, npm scripts; architecture test extended to the new modules | all engine tests pass; R-101 test passes; `guide check` on Session A's guide 13 for S-5 runs and reports |
| **S3 Pilot** | Retroactive on **S-5 (PBDIGIT-433)**, Steps 6–8: (1) `guide brief` over the story's range; (2) an **independent subagent** writes the guide from the brief only; (3) `guide check` on both its guide and Session A's guide 13; (4) a **second independent reviewer**, not told which guide is which, compares them against the code; (5) report. Live use on the next accepted story only after the Principal assesses S3 | report recorded; the Principal assesses |

## 7. Measures (fixed before S3)

| Measure | Evidence |
|---|---|
| Grounding | share of cited paths and symbols that exist at the story's head commit (`guide check` b) |
| Coverage | share of the story's changed production files the guide covers (`guide check` c) |
| Accuracy | errors per guide found by the blind reviewer (wrong behaviour, wrong API, invented code) |
| Completeness | required sections present (`guide check` a) and the reviewer's judgement of omissions |
| Correction effort | human edits needed before the guide is acceptable |

**Outcome:** reported as **demonstrated** (the EKS guide is equal or better on accuracy and coverage with less correction), **not demonstrated**, or **inconclusive**. The volume of text is not a measure.

## 8. Risks

- **The guide is fluent but wrong.** Grounding checks paths, not meaning; only the blind reviewer catches wrong behaviour. Mitigation: the accuracy measure.
- **The retroactive pilot is biased.** The subagent could read guide 13. Mitigation: its brief forbids reading `developer_guide/organisation/13_*`, and it is disclosed as a limit.
- **The conventions duplicate the hook (DD-6).** It is temporary and recorded.
- **One story is a small sample.** Two or more stories are needed before any adoption decision.

## 9. Open questions for the Principal

- **Q-1, freeze and G-3:** this is EKS implementation. The methodology freeze exception (G-3 §14) covers only Phase 0, and G-3 is paused. Approving this plan would be a second, narrow exception for EKS-130 S1–S3 only. Confirm.
- **Q-2, where the PKS conventions live:**
  - R-101 permits only `pks/engineering-path/` and its three files.
  - A new `pks/developer_guide/` (or a fourth file in `pks/engineering-path/`) needs your act as Human ARB Chief, extending R-101 narrowly.
  - Recommended: `pks/developer_guide/conventions.yaml` + `README.md`.
- **Q-3, Phase 0 (EKS-129):** keep it commissioned in parallel, or put it on hold while this runs? Recommended: on hold.
- **Q-4, the pilot story:** S-5 Steps 6–8 (guide 13 as the baseline), as proposed?

## 9a. Answers (the Principal, 2026-12-09)

- **Q-1:** yes. A narrow methodology-freeze and G-3 exception for EKS-130 S1–S3 only.
- **Q-2:** yes. `pks/developer_guide/conventions.yaml` + `README.md`, by ARB ruling **R-105** (`engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md`).
- **Q-3:** yes. EKS-129 Phase 0 is ON HOLD while EKS-130 runs.
- **Q-4:** yes. The pilot story is S-5 Steps 6–8, with guide 13 as the baseline.

## 10. Progress

- [x] Plan drafted; risk tier classified
- [x] Principal approval (EP-01) and answers to Q-1 … Q-4 (2026-12-09)
- [x] **S1 done** (GO: the Principal, 2026-12-09, "lets implement this first step as first capability of pks->eks architecture; we test it. If it works correctly then we can remove instructions from other places"). `pks/developer_guide/conventions.yaml` + `README.md`. Validated: parses; the alias map equals the hook's; every alias target folder exists; Organisation step files match the naming pattern. Classifier: R1 (conventions, default: no rule covers `pks/developer_guide/`, a coverage observation; the rules file is not changed here) and R0 (README).
- [ ] S2 · [ ] S3 · [ ] Principal assessment
- **Recorded intent, not a decision:** if S3 shows the capability works, the Principal may remove the guide instructions from their other places (CLAUDE.md DoD rule, the hook's alias map, ES-004 checklist) in favour of PKS. A separate decision after S3.

## 11. Next actions

The Principal approves, amends or rejects this plan. No implementation before approval.

## Traceability

The Principal's direction of 2026-12-09 · R-101, R-102 · `.claude/CLAUDE.md` Definition of Done · EKS-127, EKS-128 (G-3 §§12–13) · EKS-129 (G-3 §14).
