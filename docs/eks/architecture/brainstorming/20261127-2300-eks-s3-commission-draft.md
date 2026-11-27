# EKS S3: draft commission (Engineering Briefing: operational knowledge delivery, test-first)

| Field | Value |
|---|---|
| **Kind** | **DRAFT COMMISSION for Principal review. Authorises nothing.** S3 implementation has NOT started |
| **Prepared under** | the Principal's commission "EKS-80: Principal acceptance of S2 and S3 commissioning preparation" (2026-11-27), Part II |
| **Relation to DEC-1 §14** | DEC-1 §14 says "No S3 stories, plans or artefacts exist before" S3 is authorised. This draft exists because the Principal's later commission explicitly asks for it. It is **not** an S3 story or plan; **no S3 story is created** until S3 is authorised |
| **Basis** | DEC-1 (approved; §7, §10–§12, §14); S1 baseline (`20261127-2100-eks-s1-measurement-baseline.md`); S2 accepted with conditions at `0f3d8ff48` (contract v1 rev 3.5; Membership pilot rev 3.5, non-authoritative) |
| **Repository state** | `election-flow-updated` @ `0f3d8ff48`. No fetch |
| **Placement** | `docs/eks/architecture/brainstorming/`, like the S0–S2 reports. Placement **PENDING** (`doc-placement.php` not run for this class) |
| **Labels** | [VERIFIED] · [SOURCE-DECLARED] · [INFERRED] · [UNKNOWN] · [CONFLICT] |

## 1. Problem statement

S1 established, and S2 did not change, the following:
- **No automated knowledge delivery.** There is no evidence of an operational automated Engineering Briefing delivering governing knowledge to the agent during planning (S1 :5, :43).
- **No consistent risk-tier classification.** There is no evidence yet that EKS-77 established consistent pre-planning risk-tier classification (S1 :79). The classifier exists (`npm run engineering-path:classify`, tiers R0–R3); calling it is voluntary.
- **Context delivery is not established.** Session start produces about 991 KB of context, of which about 2 KB is delivered (S1 :140).
- **Measurements exist but are not delivered.** LCOM4 is the example, and the evidence is [VERIFIED]:
  - LCOM4 has three implementations: `scripts/lib/EngineeringKnowledge/Capabilities/Cohesion/Domain/Lcom4.php`, `scripts/observations/Lcom4Collector.php` and `scripts/observations/lcom4_collector.py`. This violates SC-2 (S1 §8).
  - `engineering/verification/observations/lcom4.jsonl` holds 2 observations, last committed `d61bf5e84` (2026-08-04).
  - No hook (`.claude/settings.json`), Husky script, CI workflow or package script runs a collector.
  - **The measurement exists. Nothing produces it at the moment it is needed or delivers it to the agent.**

**S3's goal:** a tested, operational mechanism that delivers the applicable governing knowledge, process, measurements and constraints to an engineering agent **at planning time**, together with an evaluation of whether it improves planning and implementation. Per DEC-1 §7.1, it is **"judged by agent behaviour and outcome, never by a command succeeding."**

## 2. Disagreements and refinements (stated first, for the Principal)

1. **Two different "measurements" are mixed in S3-C.** They belong to different responsibilities and must be separate slices:
   - **(a) measurement as delivered knowledge:** fitness evidence about the code in scope, such as LCOM4, placed *in* the briefing. This is a product capability of EKS.
   - **(b) evaluation of EKS:** whether the briefing improves plans. This is an experiment *about* EKS.

   Mixing them would let a working LCOM4 number be read as evidence that EKS is effective.
2. **LCOM4 sequencing.** DEC-1 §14 puts "evidence/LCOM4 integration" **after** S3, "separately controlled". Two things favour bringing it in:
   - the Principal's standing goal names LCOM4 as the motivating gap;
   - the commission asks for it to be evaluated.

   This draft therefore proposes it as an **optional final S3 slice (S3.5)**, which needs the Principal's explicit inclusion. LCOM4 also needs a **consolidation decision first**: three implementations, SC-2, and DEC-1 §11 ("Duplicate implementations: investigate and consolidate"; "No migration is authorised (LCOM4 included)").
3. **"Mandatory" has a defined, limited meaning.**
   - **L1:** the agent obtains and applies a briefing at planning. This is an instruction, part of S3 per DEC-1 §10, and requires changing `.claude/CLAUDE.md`, which needs explicit authorisation within S3.
   - **L2:** advisory checks. These are candidate properties and **not authorised**.
   - **L3:** blocking is **not authorised**.

   S3 can make the briefing *required by instruction and visible when skipped*. It cannot make it *enforced* without a further decision.
4. **Python** is the Principal's standing instruction and DEC-1 §11 ("New EKS development: Python by default"). It is a **constraint**, not an open evaluation. What S3 evaluates is where it integrates. The existing Python package `scripts/knowledgeos/governance/engineering_path/` (domain / application / adapters, guard tests, CLI) is the reference structure to reuse [VERIFIED].

## 3. Prerequisites (before any S3 slice starts)

| ID | Prerequisite | Why |
|---|---|---|
| P-1 | **Separate Principal authorisation of S3** (this draft, approved or amended) | DEC-1 §14 |
| P-2 | **K-1**: a Principal decision on how the decision record's authority is read, **or** an S3 evaluation design that runs both readings | the pilot's critical set depends on K-1 |
| P-3 | **Build-gate status check** (read-only) of A1–A3, MI-1 … MI-14 and LC-1 … LC-6 against plans **and** test runs. A plan's declaration alone is not completion (pilot G-6) | affects D-162, D-177 and D-210 criticality (F-1) |
| P-4 | **Package for the briefing:** the Membership pilot is **non-authoritative**. S3 may use it as a **test fixture and evaluation instance**, never as the product's authoritative package. Q1 (location of real packages) stays open. A Principal statement is needed that S3 runs on the pilot as fixture | the S2 disposition |
| P-5 | **If S3.5 is included:** the LCOM4 consolidation decision (which implementation is canonical; the others retained or retired) | SC-2; DEC-1 §11 |

## 4. Answers to the commission's questions (proposal)

### S3-A: Operational knowledge delivery

| Question | Proposed answer |
|---|---|
| Minimal mechanism | A deterministic Python **briefing use case**: `scope request → scope resolution → package read → briefing`. It has no NLP, no search and no new registry (DEC-1 §7.2) |
| Entry point | **CLI adapter** first, e.g. `npm run eks:briefing -- --context membership --path app/Contexts/Membership/... --ref D-160`, plus a JSON output. Agent integration only in S3.4 |
| Package selection | Context keys, or paths resolved through `docs/knowledge/schema/bounded-contexts.yaml` `code_path`, or decision references (contract v1 §2.2). The task text is carried and returned, never interpreted |
| Applicable decisions | The package's decision list only. **Critical items:** verbatim extracts with references. **Others:** by reference, with "absent from the extract ≠ inapplicable" (contract §2.4) |
| Exclusions, residuals, conflicts | Listed in the output as their own sections. Conflicts carry DEC-1 §7.5 type 5 ("stop and escalate") |
| Fail closed | Scope unresolved, contexts and paths contradicting, a reference unresolved, or the package missing → **no briefing**. A refusal naming the ambiguity and the candidate contexts, with a non-zero exit (contract §2.2) |
| Ambiguity | The agent or the Principal resolves it and re-requests. The agent must not proceed on a guessed scope; the refusal is recorded as a gap in the plan |

### S3-B: Risk classification

| Question | Proposed answer |
|---|---|
| How assigned | The briefing calls the **existing** classifier (`engineering_path`) on the resolved paths and includes the tier and its required process (R0–R3, `pks/engineering-path/`). No new classifier |
| What determines it | The classifier's existing rules over the paths. No change |
| Verification | Tests on the integration (paths → tier passes through unchanged). The tier's correctness remains the classifier's calibration (74/74 cases, EKS-75 era) |
| Incorrect classification | Reported by the agent or the Principal as a calibration case. The classifier is not changed inside S3 |
| Influence on delivery | The tier selects the **process** section (EP-01 Light or full plan; R3 = Principal approval). It does **not** change which knowledge is delivered |

### S3-C1: Measurement as delivered knowledge (optional S3.5)

- For the resolved paths, run the **one canonical LCOM4 implementation** (after P-5) on demand.
- Include per-class values in the briefing, with: the commit; the contract version (`scripts/observations/examples/lcom4/expected.json`); "no ratified threshold", where none exists (a gap, type 3).
- Record each run as an observation (the existing `lcom4.jsonl` format).
- **Not claimed:** that the values improve design. That belongs to S3-C2.

### S3-C2: Evaluation of EKS (an experiment, separate from delivery)

Per DEC-1 §12, with the S2 controls.
- **Progression:**
  1. the PBDIGIT-415 replay with the briefing instead of a card;
  2. a real Membership task;
  3. a second real task (not Membership);
  4. evaluation against S1.
- **Comparison arms:** with the briefing, and without it (baseline). Repeated runs per arm, because EKS-73 showed run-to-run variance. A blind evaluator.
- **Outcome measures** (DEC-1 MS-1 … MS-4, pilot criteria 1–8):
  - plan correctness;
  - constraint compliance;
  - omission of governing knowledge;
  - misinterpretation;
  - late discovery of constraints;
  - rework;
  - Principal corrections by type;
  - verification as evidence;
  - reproducibility.
- **Not outcome measures:** token count, package size, citation count, context size. These are proxies only (F-2).
- **Controls carried from S2** (EKS-80 acceptance):
  - **F-1:** both critical sets, as-is (16) and status-known (12, hypothetical);
  - **G-7:** pre-selected population;
  - **K-1:** both readings, or the decided one;
  - **residuals R-1 … R-9** (non-exhaustive; verify the list at S3 start);
  - **D-160:** whether the extract is sufficient;
  - **D-331:** interpretation and application;
  - **D-162 and D-177:** how "by this act" is read;
  - source reading versus extract consumption;
  - coverage versus similarity;
  - excluded decisions still applying;
  - the pilot's non-authoritative status and limitations.

### S3-D: Technical constraints (how each is met)

- **Python and test-first:**
  - RED tests are committed as strict `xfail` (the EKS-75 pattern), then GREEN.
  - Domain and application code stay free of I/O, with guard tests as in `engineering_path`.
- **Minimal integration:** a CLI first; agent integration in its own slice, with a disable switch.
- **Reuse:**
  - `bounded-contexts.yaml`;
  - the package-manifest form;
  - the classifier;
  - the observation format.
- **No new registry; deterministic and inspectable:** the same input at the same commit gives the same output, and the output names its sources and commit.
- **Observability:** every briefing request writes one JSONL observation line (request, resolution, refusal or briefing ID, commit). This is the evidence for MS-1 and MS-2.
- **Documentation per slice:** a developer guide `developer_guide/eks_briefing/NN_*.md`, and administrator instructions wherever a hook, setting or npm script changes.
- **Safe failure:** fail closed. A tool error never produces a partial briefing presented as complete.

## 5. Proposed slices (each one story, one commit, one review; authorised one at a time)

| Slice | Problem | Boundary | Acceptance (summary) | Tests | Rollback / disable |
|---|---|---|---|---|---|
| **S3.0** prerequisites | P-2, P-3 open | read-only evidence; no code | build-gate status table with evidence; K-1 decided or the dual-reading design approved | — | — |
| **S3.1** briefing core | no deterministic briefing exists | Python domain and application only: scope resolution, package read, briefing model, fail-closed refusals; the pilot as **fixture** | all §2.2 refusal cases; critical extracts verbatim with references; by-reference items, residuals, conflicts and gaps present; same input gives the same output | unit (RED→GREEN), architecture guards (no I/O in domain) | not wired; nothing reads it |
| **S3.2** CLI and observation | the agent cannot call it | CLI adapter, JSON and Markdown output, JSONL observation | exit codes; refusal output; one observation per call | adapter tests | remove the npm script |
| **S3.3** risk tier and process | tier not part of planning | the briefing includes the classifier tier and required process | tier equals the classifier for the same paths | integration tests | flag off |
| **S3.4** agent integration (L1) | the agent does not obtain a briefing | **L1 instruction text** in `.claude/CLAUDE.md` (needs explicit authorisation at this slice), optionally a non-blocking reminder hook (administrator notes) | the instruction names the input; a skipped briefing is visible in the plan | hook script test; a dry run | revert the instruction; `EKS_BRIEFING_HOOK=off` |
| **S3.5** LCOM4 in the briefing (**optional**; needs P-5) | the measurement is not delivered | the canonical LCOM4 run on the resolved paths; values with commit and contract; observation written | values equal the canonical implementation on the fixture classes; "no threshold" gap shown | parity tests against `expected.json` | flag off |
| **S3.6** evaluation | effect unknown | the experiment per S3-C2; documents only | report with arms, repeats, blind evaluation, the controls above; no success claimed in advance | — | — |

**Failure conditions that stop S3 and return it to the Principal:**
- the briefing cannot resolve Membership scope from paths without guessing;
- extracts cannot be delivered verbatim with references;
- S3.6 shows no difference between arms, or shows harm (more misreadings);
- a prerequisite cannot be met.

## 6. Decisions requested from the Principal

1. Approve, amend or reject this draft as the S3 commission.
2. P-2: decide K-1, or approve the dual-reading evaluation.
3. P-4: confirm that the pilot may be used as a non-authoritative fixture.
4. Include S3.5 (LCOM4) in S3, or keep it "later" per DEC-1 §14. If included, decide P-5 (the canonical implementation).
5. Authorise S3.4's L1 instruction change when that slice is reached, not now.

## 7. Statement

**S3 implementation has NOT started.** No Python code, hook, CLI, classifier, registry, L1 change or package change has been made. No S3 story exists. No push, fetch or pull.
