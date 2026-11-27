# Plan — EKS Development Path Enforcement and Architectural Governance Evolution

| Field | Value |
|---|---|
| **Type** | Engineering plan (EP-01) · **rev 2** |
| **Status** | Increments 1–3 **AUTHORISED (advisory only)** by the Principal, 2026-11-27 · Increment 4 **NOT AUTHORISED** |
| **Author** | AI (senior DDD architect / requirements engineer). `authority: generated`; never authoritative without human review. |
| **Sources** | [`20261127_0921_architecture_rules.md`](20261127_0921_architecture_rules.md) (97 lessons) · [`20261127_0920_how_to_implement_architeture_rules_as_standard.md`](20261127_0920_how_to_implement_architeture_rules_as_standard.md) (AEH proposal) |
| **Review** | [`20261127-0934-eks-mandatory-path-plan-independent-review.md`](20261127-0934-eks-mandatory-path-plan-independent-review.md) (EKS-57). **Its disagreements X-1…X-6 are binding on this rev.** |
| **Backlog** | `docs/knowledgeos/backlog/EKS-57` … `EKS-65` |
| **Placement** | **PENDING** (`doc-placement.php` exit 2, cross-product research). Kept here on the Principal's instruction; escalated. |

---

## 1. Objective

Make the EKS engineering path **mandatory and proportionate** for every change to PublicDigit. **Do not build a second governance system.** Existing EKS capabilities stay authoritative. New tooling **reports** first (pilot) and **blocks** only after trust, governance and evidence prerequisites are met.

## 2. Two problems, kept apart

| | Problem A: architectural **reasoning** | Problem B: development **governance** |
|---|---|---|
| Question | Do developers and agents make good architectural decisions? | Does every change follow the required path within its authorised scope? |
| Nature | Judgment | Mostly deterministic |
| Delivered as | Principle registry (guidance) · `engineering-path` skill · EP-02 review dimensions | Classifier · contract validator · scope reconciliation · CI / git checks |
| **Claim boundary** | **Never claims enforcement.** | **Proves record-format and file-scope facts only. Never proves good design, honest authorship or genuine approval.** |

## 3. Background (verified)

See review §2. In short:
- The standards, the process (EP-01/02/03), the Operating Loop and a state machine already exist.
- Of 15 Claude hook entries, 2 block.
- Husky git hooks are active, and pre-push is a hard gate.
- CI runs on GitHub Actions.
- A hexagonal Python precedent exists: `commit_rule`.
- Governance constraints: the methodology freeze, "ZERO new hooks", and the `workflow-state.php` Increment 2 boundary.

## 4. Scope and non-scope (this run)

**In scope (advisory):** EKS-58 principle registry · EKS-59 classifier · EKS-60 contract and file-scope reconciliation · EKS-61 pilot (CLI `check`/`report`, CI warn-only, skill, guides).

**Out of scope:**
- Any blocking behaviour.
- Any new Claude Code hook.
- Any change to `workflow-state.php` or to ES/EP text.
- Reviewer agents.
- Trust design.

These are EKS-62…65, or deferred until there is evidence.

## 5. Design decisions

| # | Decision | Ref |
|---|---|---|
| DD-1 | Python package `scripts/knowledgeos/governance/engineering_path/`, structured hexagonally: `domain/` (pure, no I/O) · `application/` (use cases) · `adapters/` (yaml, git, cli) · `tests/`. Copies the `commit_rule` layout. | Review X-6, Python condition |
| DD-2 | PHP EKS tools are consumed through adapters and never rewritten. This run consumes none. | ES-005.4 · X-4 |
| DD-3 | The **change contract is a workflow artifact**: YAML front-matter on the EP-01 plan. It is linked to commits with the trailer `Change-Contract: <path>`. | Review §2 |
| DD-4 | **Four scope dimensions** are declared in the contract: `files` · `functional` · `domain` · `operational`. **Only `files` is reconciled by machine.** The others must be present (structure) and are reviewed by humans. | Principal review §4.1 |
| DD-5 | Rationale is validated for **presence and structure** (drivers ≥ 1, decision refs, alternatives ≥ 2 or `constrained_by`). **Quality is not validated.** | Principal review §4.2 |
| DD-6 | The contract `status` is a *declared* value. Approval and authorisation fields are reported as **"declared, unverified"** until EKS-62 is decided. **There is no transition engine (X-4).** | Review §6 |
| DD-7 | Risk tier = the highest tier matched by **config-driven path rules**. A declared tier may be higher than the derived one. A lower tier needs `downgrade_reason`. | rev 1 §5.2 |
| DD-8 | Enforcement points, in order of trust: **CI** (all contributors) → **git pre-push** (admin opt-in) → **Claude skill** (procedure). The hook count is an implementation decision. | X-5 |
| DD-9 | Opt-in enforcement switch `EKS_PATH_ENFORCE=1` exists in code but **defaults to off**. Turning it on in shared config is EKS-64 (blocked). | `commit_rule` precedent |
| DD-10 | Metrics: only deterministic ones (tier distribution per commit; contract coverage of R2/R3 commits; scope deviations). Everything else is UNKNOWN. | X-3 |
| DD-11 | The 97 lessons live **once**, in `data/principles.yaml`. This plan points to it and does not copy it. | ES-005.4 |

## 6. Risk tiers (summary; the rules live in `data/risk_rules.yaml`)

| Tier | Meaning | Contract |
|---|---|---|
| R0 | docs, non-architecture tests | no |
| R1 | local production change (`app/**`, `resources/**`, `scripts/**`, `.claude/scripts/**`) | no (EP-01-Light) |
| R2 | domain layers, contexts' domain/application, ports/contracts, migrations, routes, config, **architecture tests** | **yes** |
| R3 | votes/results/codes/voter-slug models, tenant isolation, auth/policies, CI workflows, deployment | **yes** + human approver (verification: EKS-62) |

## 7. Requirements and traceability

| REQ | Problem | Principle(s) | Requirement | Acceptance (test) | Story |
|---|---|---|---|---|---|
| REQ-01 | A | all | The registry holds exactly 97 canonical rows: one primary class, optional secondary references, an EKS home, and a rationale. NONE rows carry the NONE statement. | `test_principles.py` | EKS-58 |
| REQ-02 | A | all | The registry validator rejects duplicates, gaps, unknown classes, empty homes, and NONE rows without the statement. | `test_principles.py` | EKS-58 |
| REQ-03 | B | #67 #35 | Changed paths are classified into R0–R3 by config rules; highest tier wins; reasons are reported per path. | `test_classification.py` | EKS-59 |
| REQ-04 | B | #67 | The task class has 8 values and is a declared contract field. | `test_contract.py` | EKS-59/60 |
| REQ-05 | B | #52 #22 | Contract validator: required fields; rationale structure; tier ≥ derived tier unless `downgrade_reason`. | `test_contract.py` | EKS-60 |
| REQ-06 | B | #35 | File-scope reconciliation: diff ⊆ allowed, diff ∩ prohibited = ∅, with out-of-scope paths listed. | `test_scope.py` | EKS-60 |
| REQ-07 | B | #79 | Approval and authorisation are reported as *declared, unverified*; output never says "authorised". | `test_check_change.py` | EKS-60/61 |
| REQ-08 | B | #35 #52 | `check` over a git range: tier → contract required? → found via trailer? → valid? → in scope? It gives an advisory verdict and exits 0 unless `EKS_PATH_ENFORCE=1`. | `test_check_change.py`, `test_cli.py` | EKS-61 |
| REQ-09 | B | #10 | `report` gives, per commit in a range: tier and contract coverage, as JSON. No scores. | `test_report.py` | EKS-61 |
| REQ-10 | B | #20 | A CI workflow runs `check` on PRs and pushes, warn-only (`continue-on-error`). | workflow file + `act`-free YAML test | EKS-61 |
| REQ-11 | A | #30 #53 | The `engineering-path` skill gives the procedure (classify → contract → check) with pointers only. | review | EKS-61 |

## 8. Metrics (pilot)

| Metric | Source | Status |
|---|---|---|
| Tier distribution per commit | `report` | implemented (EKS-61) |
| R2/R3 contract coverage | `report` (trailer present) | implemented |
| Scope deviation count | `check` over contracted ranges | implemented |
| First-pass acceptance, review time, AI correction rate, clarification count | no record exists | **UNKNOWN**; needs a recording mechanism (backlog, not this run) |

**Pilot exit (for the EKS-64 decision):**
- ≥ 10 R2/R3 changes observed with contracts.
- False "contract required" rate < 5 % on human review of the sample.
- Zero cases of the output stating authorisation.

## 9. Increments and progress

| Inc | Story | Status |
|---|---|---|
| 0 | EKS-57 review + rev 2 + backlog | ✅ DONE 2026-11-27 |
| 1 | EKS-58 principle registry | ✅ DONE 2026-11-27 (30 tests) |
| 2 | EKS-59 classifier ✅ DONE 2026-11-27 · EKS-60 contract/scope ⬜ | ◐ |
| 3 | EKS-61 warn-only pilot | ⬜ |
| 4 | EKS-64 blocking | ⛔ BLOCKED (EKS-62, EKS-63, D-2, pilot evidence) |
| — | EKS-62 trust · EKS-63 workflow-state · EKS-65 standards text | ⛔ BLOCKED (Principal / ARB) |

## 10. Risks

| Risk | Mitigation |
|---|---|
| The pilot is ignored because it is advisory | CI annotation on every PR; `report` gives the baseline the EKS-64 decision needs |
| Path rules mis-tier changes | Rules are config; human raise or downgrade with a reason; false-rate measured |
| Output read as authorisation | Fixed wording "declared, unverified"; covered by a test (REQ-07) |
| A second governance home creeps in | Skill and guides hold pointers; registry homes must resolve to existing files |
| Python missing on a developer machine | The CLI is needed only for CI and opt-in pre-push; admin guide lists the install |

## 11. Open questions

**OQ-3/EKS-62** trust channel · **OQ-4/EKS-63** workflow-state boundary · **OQ-5** placement root for `docs/eks/` (PENDING) · **OQ-7** move this plan to `docs/plans/`?

## 12. Traceability

- Rev 1 (2026-11-27 09:24, never committed) is superseded by this rev 2. Its claims and their verdicts are recorded in the review, §3.
- Rev 1's 97-lesson table moved to `scripts/knowledgeos/governance/engineering_path/data/principles.yaml` (EKS-58), with review §5 reclassifications applied.
