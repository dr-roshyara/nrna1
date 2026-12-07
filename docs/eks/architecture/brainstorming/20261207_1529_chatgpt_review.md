# **Principal review — EKS-118 G-3**

Governing decisions confirmed

Commission revision required

**My conclusion: G-3 should proceed to an independently reviewed design commission, not implementation.**

The E-8 report and the G-3 diagnosis provide a sound basis for the work, but they also reveal why the commission must be precise.

E-8 confirmed the Organisation pilot's reported totals while identifying limitations in the evaluation process: the curator framed several commissions, classification rules were introduced in a commission rather than the protocol, and independence was not complete. E-8 therefore recommended that future evaluation protocols contain the classification rules and that someone other than the curator write evaluator and reviewer commissions.&#x20;

Eingefügter Text(20261207-134339).txt



The G-3 diagnosis identifies two different problems that must not be conflated:

1. **PKS package scope:** which knowledge enters the package.
2. **EKS briefing selection:** how package knowledge is presented for a particular task.

The Principal's decisions now settle the direction for both. In particular, Q1 does **not** authorise dropping critical items. It requires task-ranked delivery, with ID-only visibility for other critical items. Q2 separates durable product knowledge from task-specific authority. Q3 makes the canonical path the author's reference and the repository/path/commit the tool-resolved identity. Q4 selects a separate Membership validation pilot, without authorising its curation or promotion.

The 7 December clarifications in the decision record are controlling. They must be carried into the commission rather than treated as optional suggestions.

## **1. Principal architectural assessment**

| Area                                 | Assessment                                  | Consequence for G-3                                                |
| ------------------------------------ | ------------------------------------------- | ------------------------------------------------------------------ |
| Two-stage selection                  | Correct distinction                         | Design PKS scope and EKS selection separately                      |
| Task-ranked briefing                 | Correct direction                           | Rank critical items; do not silently omit any                      |
| Three knowledge/authority categories | Strong ownership boundary                   | Do not put task permission into PKS                                |
| Path-based identity                  | Correct, with technical precision           | Tool resolves repository + path + commit                           |
| Membership validation                | Appropriate prospective validation          | Design only; separate authority needed for package work            |
| Measurement                          | Improved and statistically more disciplined | Task is the unit; six eligible tasks before sign-test calculation  |
| Independence                         | E-8 finding addressed                       | ChatGPT drafts; fresh session reviews; curator supplies facts only |

**The most important architectural principle:** EKS may prioritise and structure knowledge delivery, but it must not alter the authority or status of the underlying knowledge. A ranking is not an authority decision. An accepted plan decision is not task permission. A missing reference is not permission to substitute another source.

There are three design risks the commission must explicitly prevent:

- **Semantic narrowing disguised as ranking:** a critical item must not become invisible merely because it is considered irrelevant to the task.
- **Authority leakage:** task-specific permissions and conditions must not become durable PKS knowledge.
- **Post-hoc measurement:** neither relevance classifications nor the success criterion may be adjusted after observing the new tasks' results.

## **2. Revised commission — Draft 4**

I have revised the commission around the controlling decision record, including its 7 December clarifications. This is a new clean draft rather than a claim that the earlier draft has already been accepted.

Draft — not yet authorised

# EKS-118 G-3 — Design Commission (Draft 4)

**Status:** Draft for independent review. Not authorised for execution.\
**Authority required:** Separate authorisation by the Principal after independent review.\
**Governing decision record:** `docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md`, latest governing version at commit `a8b89af7b`.\
**Supporting evidence:**

- `docs/eks/evaluation/20261204-0809-eks-118-g3-selection-diagnosis.md`
- `docs/eks/evaluation/20261204-eks-118-e8-independent-review.md`
- E-8 review commit `a3d9c87fa`

The Principal's decision record, including §5 clarifications, governs wherever this commission or its supporting documents differ.

## 1. Purpose

Design the next version of the EKS-118 knowledge-delivery process, addressing the two distinct stages identified in the G-3 diagnosis:

1. PKS package scope: which product knowledge belongs in the package.
2. EKS task-conditioned briefing: how package contents are selected, ranked and presented for a particular task.

The design must preserve the separation between durable product knowledge and task-specific execution authority.

The objective is a deterministic, auditable and testable knowledge-delivery contract. This commission requests a design and implementation proposal only. It does not authorise implementation.

## 2. Governing decisions

The following decisions are binding design inputs:

### G3-Q1 — Task-ranked, nothing dropped

Design deterministic task-conditioned ranking.

- Task-relevant critical items receive priority and full-content delivery.
- Every other critical item remains visible by ID.
- No critical item may be excluded.
- Every package item receives exactly one explicit disposition in the briefing output:
  - `full content` — task-relevant content delivered;
  - `ID only` — item remains visible by ID;
  - `selected reference` — a selected, resolvable reference is presented;
  - `excluded with recorded reason` — permitted only where the item is noncritical; never for a critical item.
- No item may silently disappear.

The ADR must define relevance determination without free-text interpretation, deterministic ranking, tie-breaking, and the treatment of by-reference items, verification references, and unresolved, conflicting or unavailable items.

Do not implement or test a changed DEC-1 contract before an accepted ADR.

### G3-Q2 — Three categories

Preserve these categories and their ownership:

1. Context knowledge belongs in the PKS package.
2. Durable accepted plan decisions belong in the PKS package.
3. Task authority — permission, scope and conditions — travels with the task and never enters the package as task authority.

An accepted plan decision may be authoritative product knowledge, but its presence in a package never grants permission to execute a task.

The design must define how the briefing reports:

- missing task authority;
- conflicting authority;
- expired or superseded authority;
- authority whose conditions are not satisfied;
- multiple or unresolvable authority sources.

The briefing must never infer execution permission from package membership.

### G3-Q3 — Path cited; hash pinned by tool

Authors and records cite the canonical repository path, not a manually written hash or descriptive revision label.

The briefing tool resolves and records:

- repository identity;
- canonical path;
- Git commit identifying the repository state.

A Git blob hash may additionally be recorded for content verification. It is not interchangeable with the commit identity.

The tool must not substitute a working-tree version for the pinned repository version.

Missing paths, unresolvable commits, uncommitted changes and ambiguous repository identity must be reported explicitly. Revision labels such as "Rev 2.3" are descriptive metadata, not identifiers.

### G3-Q4 — Reviewed Membership package

The first prospective validation context is a separate Membership package pilot with its own plan.

The design may specify the required stages:

- package curation;
- independent selection review;
- separate authority act;
- new Membership validation tasks;
- a needs log created before each task's briefing.

Candidate tasks must be drawn from Session A's authorised Membership journey, including the relevant work associated with D-411 and D-442. The Principal chooses the tasks.

PBDIGIT-430 remains the baseline reference. It is not a prospective validation task and must not be retrospectively replayed.

Selecting Membership as the validation context does not authorise package curation, review or promotion. This commission may design the validation and identify candidate tasks only.

### Authorship and independence

The Principal Reviewer drafts this commission. A fresh session opened by the Principal independently reviews it before execution.

The EKS curator may supply factual information when requested. The curator must not write or revise the independent reviewer's commission.

### Measurement

The protocol must be fixed before the first prospective validation task.

For every task, record:

- raw R/A/P/M counts;
- noise;
- relevant items lost;
- provenance and evidence supporting classifications;
- the package and briefing versions used.

The task is the unit of analysis. Do not treat individual needs or package items as independent observations.

Before six eligible tasks exist, report descriptive results only and make no claim of improvement.

From six eligible tasks, the pre-specified task-level sign test may be calculated. The protocol must define in advance:

- R/A/P/M meanings;
- baseline and comparison;
- one paired directional outcome per task;
- treatment of ties and missing observations;
- one- or two-sided test;
- significance threshold;
- task eligibility and exclusion rules.

Report the number of eligible tasks, ties, direction and exact p-value. Crossing the six-task threshold does not itself establish improvement or justify generalisation beyond the observed tasks.

## 3. Design questions

The design session must resolve the following questions or record them as open decisions requiring the Principal.

### DQ-1 — PKS package scope

Define an auditable inclusion rule for:

- context knowledge;
- durable accepted plan decisions;
- supporting evidence and verification references;
- unresolved, superseded or conflicting decisions.

Distinguish package knowledge from task authority. Define how a plan decision is linked to its canonical plan source.

Do not change any existing package.

### DQ-2 — EKS task-conditioned selection and ranking

Design the deterministic selection and ranking contract.

It must explain:

- what structured task inputs are used;
- how relevance is determined without free-text interpretation;
- how critical items are ranked;
- how ties are broken deterministically;
- how every critical item remains visible by ID;
- how every package item receives exactly one disposition;
- how by-reference and verification items are handled;
- how missing, conflicting, unavailable or unresolvable items are reported.

The design must not silently convert an unresolved relevance decision into exclusion.

### DQ-3 — Authority transport and validation

Specify how task authority is supplied, resolved and checked independently of PKS package content.

Define fail-visible behaviour for missing, conflicting, expired, superseded or unmet authority conditions.

Do not create or alter any task authority.

### DQ-4 — Repository and plan identity

Specify the canonical path convention and the briefing tool's resolution procedure.

Define the recorded repository/path/commit identity and optional blob verification. Define failure behaviour. Do not accept descriptive revision labels as identity.

### DQ-5 — Measurement protocol

Design a prospective, task-level evaluation that separates the effects of:

- PKS package scope;
- EKS briefing selection and ranking.

The protocol must avoid conflating the two stages or attributing a result to one stage when the evidence only supports a combined result.

Specify the paired task-level outcome, R/A/P/M classification rules, noise and lost-item measures, tie handling, eligibility rules, sign-test direction and threshold.

All classification rules must reside in the protocol, not be introduced later through an evaluator commission.

The protocol must require independent relevance labelling by someone who did not design the selection rule.

### DQ-6 — Membership validation readiness

Identify candidate new Membership tasks from Session A's authorised journey, including relevant work associated with D-411 and D-442.

For each candidate, state:

- the task's purpose and bounded scope;
- its source plan or authorised work item;
- the likely package knowledge needed;
- the authority source that would govern execution;
- the needs-log requirement;
- any dependency or readiness gap.

Do not select the final tasks on the Principal's behalf. Present candidates for the Principal's selection.

Do not curate, review, promote or modify a Membership package.

### DQ-7 — Implementation proposal

Provide a bounded implementation proposal only after the ADR and design are complete.

Identify:

- affected components and interfaces;
- data and identity contracts;
- migration or compatibility concerns;
- failure modes;
- test strategy;
- observability and audit requirements;
- dependencies and sequencing.

No code, tests, package changes or DEC-1 changes are authorised by this commission.

### DQ-8 — Open decisions and risks

Maintain a register of unresolved questions, assumptions, risks and required authority acts.

Clearly distinguish:

- settled Principal decisions;
- design recommendations;
- technical choices within the design;
- matters requiring a new Principal decision.

Do not silently reinterpret a governing decision.

## 4. Required deliverables

Produce the following eight deliverables:

1. **ADR** — proposed briefing-contract change to DEC-1, including deterministic ranking, dispositions and failure behaviour.
2. **PKS scope proposal** — inclusion and exclusion rules for context knowledge and durable accepted plan decisions, with task authority excluded.
3. **EKS selection design** — structured inputs, deterministic ranking, item dispositions and output contract.
4. **Measurement protocol** — prospective task-level protocol, classifications, paired outcome and sign-test specification.
5. **Membership validation readiness** — candidate tasks from D-411/D-442 and their readiness; Principal retains task selection.
6. **Implementation proposal** — bounded technical approach, dependencies and test strategy, without implementation.
7. **Design report** — rationale, alternatives, trade-offs, limitations and recommendations.
8. **Open-decision register** — all matters requiring further Principal direction or authority.

Each deliverable must identify its evidence, assumptions, dependencies and status. Recommendations must not be presented as decisions.

## 5. Working method and constraints

- Work read-only during diagnosis and design.
- Use the governing decision record at the specified commit as the controlling authority.
- Verify supporting repository facts against the actual files and commits where repository access is available.
- Preserve the distinction between facts, interpretations, hypotheses and recommendations.
- Do not use PBDIGIT-430 as prospective validation evidence or reopen EKS-73.
- Do not change DEC-1 before an accepted ADR.
- Do not modify any PKS package.
- Do not curate, review or promote the Membership package.
- Do not begin E-7 or E-9.
- Do not begin EKS-122 S4–S6 or EKS-123.
- Do not merge, push or deploy PBDIGIT-430.
- Do not implement code, tests, migrations or configuration changes.
- Do not create or change task authority.
- Do not expand the assignment beyond G-3 without Principal approval.

## 6. Repository write boundary

The design session may commit its own G-3 deliverables only under:

`docs/eks/architecture/g3/`

No other repository path may be modified or committed.

Do not modify existing decision records, plans, packages, code, tests, DEC-1 or unrelated documentation.

If a necessary correction to an existing source is discovered, record it as a finding and request separate authority. Do not apply it.

## 7. Completion and handover

At completion, provide:

- the eight deliverables;
- a traceability matrix mapping each governing decision to its design treatment;
- a list of unresolved questions requiring Principal decisions;
- a statement of all files created or changed and their commit;
- confirmation that no implementation, package, authority or DEC-1 change was made;
- a concise recommendation on whether the design is ready for Principal review.

The design session must stop after handover. Implementation requires a separate Principal decision and authorisation.

**End of Draft 4 — no execution authority is conferred by this draft.**

## **3. Prompt for the fresh independent reviewer**

This is the next action. Do **not** send Draft 4 directly to the design session yet. First ask a genuinely fresh session, opened by the Principal, to review the commission.

You are acting as the independent Principal-level reviewer of the proposed EKS-118 G-3 Design Commission, Draft 4.

Your task is to review the commission for fidelity to the Principal's decisions, architectural coherence, research governance, completeness and authority boundaries.

## 1. Controlling sources

Read these sources before forming your verdict:

1. `docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md` — governing decision record, specifically §1 and §5, at commit `a8b89af7b`.
2. `docs/eks/evaluation/20261204-0809-eks-118-g3-selection-diagnosis.md` — original diagnosis and two-stage problem analysis.
3. `docs/eks/evaluation/20261204-eks-118-e8-independent-review.md` — independent review, findings, limitations and recommendations.

Read the complete Draft 4 commission supplied with this request.

The Principal's decision record, including the clarifications in §5, is authoritative. Where Draft 4 or an earlier document differs, the decision record governs.

## 2. Review questions

### A. Decision fidelity

Verify individually that Draft 4 faithfully implements:

- G3-Q1: "Task-ranked, nothing dropped".
- G3-Q2: "Three categories".
- G3-Q3: "Path cited; hash pinned by tool".
- G3-Q4: "Reviewed Membership package".
- Authorship: "ChatGPT drafts, fresh session reviews".
- Measurement: "Descriptive now; sign test from 6 tasks".

Check all six clarifications in the decision record §5. Do not accept a paraphrase that weakens or changes their meaning.

### B. Q1 — deterministic briefing contract

Check that:

- task-relevant critical items receive full-content delivery and priority;
- every other critical item remains visible by ID;
- no critical item is excluded;
- every package item receives exactly one explicit disposition;
- ranking and tie-breaking are deterministic;
- relevance does not depend on free-text interpretation;
- by-reference items, verification references, and unresolved, conflicting or unavailable items have defined treatment.

Identify any ambiguity that could permit a critical item to disappear or be silently downgraded.

### C. Q2 — PKS and task-authority separation

Verify that context knowledge and durable accepted plan decisions belong in PKS, while task authority remains with the task.

Check that the commission prevents a package entry or accepted plan decision from being interpreted as permission to execute.

Examine missing, conflicting, expired, superseded and unmet authority conditions.

### D. Q3 — identity and provenance

Verify the distinction between:

- author reference: canonical repository path;
- resolved identity: repository + path + Git commit;
- optional content verification: Git blob hash;
- descriptive revision labels: metadata only.

Check that the tool cannot silently substitute a working-tree version and that resolution failures are visible.

### E. Q4 — Membership validation

Verify that:

- the Membership pilot is separate;
- its own curation, selection review and authority act are recognised as future required gates;
- this commission does not authorise those activities;
- candidate tasks come from Session A's journey, including relevant D-411/D-442 work;
- the Principal chooses the final tasks;
- every new task has a needs log before its briefing;
- PBDIGIT-430 remains a baseline reference, not a prospective task;
- EKS-73 is not reopened and no retrospective replay occurs.

### F. Measurement and statistical validity

Check that the commission:

- treats tasks, not individual needs or items, as the unit;
- requires descriptive reporting before six eligible tasks;
- permits the sign test only from six eligible tasks;
- specifies the paired directional outcome;
- fixes R/A/P/M definitions, baseline, comparison, tie handling, missing observations, task eligibility, test direction and significance threshold before the first task;
- reports n, ties, direction and exact p-value;
- does not claim that six tasks automatically prove improvement;
- separates package-scope effects from briefing-selection effects;
- prevents classification rules from being introduced retrospectively by an evaluator commission.

Identify any statistical choice that still requires explicit Principal approval.

### G. E-8 independence findings

Check that Draft 4 implements E-8's recommendations:

- evaluation rules belong in the protocol, not the commission;
- evaluator/reviewer commissions are not authored by the curator;
- independence limitations are disclosed;
- factual inputs from the curator are distinguished from independent judgement.

Do not claim that use of a fresh session alone guarantees statistical or institutional independence.

### H. Scope, authority and repository boundaries

Verify that the commission does not authorise:

- implementation or tests;
- a DEC-1 change before an accepted ADR;
- package changes or Membership package curation, review or promotion;
- E-7 or E-9;
- EKS-122 S4–S6 or EKS-123;
- reopening EKS-73 or retrospective replay;
- PBDIGIT-430 merge, push or deployment.

Verify that the only permitted commit location for the later design session is:

`docs/eks/architecture/g3/`

The commission must not permit unrelated file changes.

## 3. Review method

- Work read-only.
- Verify repository facts against the actual source files and commits where access permits.
- Do not implement, edit or commit anything.
- Do not rewrite the Principal's decisions.
- Do not introduce new decisions or expand the scope.
- Distinguish source facts, interpretations, recommendations and unresolved questions.
- Do not assume that a technically attractive solution has already been authorised.

For every finding, identify the relevant commission section and the governing source or decision.

## 4. Required review output

Produce a review report containing:

1. Overall verdict: ACCEPT, ACCEPT WITH CONDITIONS, or RETURN FOR REVISION.
2. Decision-fidelity matrix covering all six decisions and all six §5 clarifications.
3. Architectural review of the two-stage PKS/EKS design.
4. Statistical and measurement review.
5. E-8 independence and governance review.
6. Authority and repository-boundary review.
7. Specific defects, ambiguities or omissions, ranked by severity.
8. Exact minimal corrections required, if any.
9. Explicit confirmation of whether Draft 4 is ready for the Principal's authorisation decision.

Do not execute the commission. Do not begin G-3 design. Do not write to the repository.

Your final responsibility is to tell the Principal whether Draft 4 faithfully translates the governing decisions into a safe, bounded design commission.

## **4. What happens after the independent review?**

1. **Fresh reviewer — now**

   Reviews Draft 4 against the governing decision record and reports any defects. No repository changes.
2. **Principal — authorisation decision**

   Reviews Draft 4 and the independent review. If corrections are required, I revise the commission. The Principal then separately authorises execution.
3. **G-3 design session — only after authorisation**

   Produces the eight design deliverables and commits only under `docs/eks/architecture/g3/`.
4. **Principal — design acceptance**

   Reviews the ADR and other deliverables. Implementation remains a separate decision and requires separate authorisation.

## **5. One architectural point I want to emphasise**

The design must not confuse **ranking** with **selection by exclusion**.

The intended output is not simply a shorter briefing. It is a structured briefing in which the implementer receives the most relevant critical knowledge in full, can still see every other critical rule by ID, and can inspect the disposition of every package item. This preserves the safety objective while reducing the attention burden.

The other important point is measurement: the Organisation pilot is evidence from one task, not proof that the proposed method works generally. E-8 explicitly warns against general or causal claims from that single task.&#x20;

Eingefügter Text(20261207-134339).txt



**My recommendation:** Send Draft 4 to the fresh independent reviewer now. Do not start the G-3 design session until the reviewer has returned a satisfactory verdict and you have separately authorised the commission.