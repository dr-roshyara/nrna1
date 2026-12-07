# EKS-118 G-3 Draft 4 — prompt for the independent reviewer

| | |
|---|---|
| **Status** | Prompt only. Draft 4 is NOT AUTHORISED; this prompt authorises a read-only review, nothing else. |
| **Part A author** | the Principal Reviewer (ChatGPT), copied verbatim from `docs/eks/architecture/brainstorming/20261207_1529_chatgpt_review.md` §3 (lines 358–509; file sha256 `811608ee589990fb4013d3ac281b94a986d8fa4e13a16a7a4bf127e79320fd92`). |
| **Part B author** | the EKS session (the curator): facts and observations only, labelled as such. |
| **Launch** | **Deviation, disclosed:** the G-3 decision record (Authorship) says "a fresh session opened by the Principal reviews it". On 2026-12-07 the Principal directed the EKS session to "ask a subagent to follow the prompts". The reviewer is therefore a fresh subagent **launched by the curator at the Principal's direction**; it shares no conversation context with the curator but is not institutionally independent of it (cf. E-8 on O-430 launching the E-6 evaluator). |
| **Output** | Per Part A, the reviewer does not write to the repository. It returns its report as text; the EKS session records it verbatim (with sha256) in `docs/eks/evaluation/20261207-eks-118-g3-draft4-independent-review.md`. |

## Part A — reviewer prompt (verbatim)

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


## Part B — additional inputs (curator facts and observations; verify, do not assume)

- **Draft 4** is the "Draft 4" section of `docs/eks/architecture/brainstorming/20261207_1529_chatgpt_review.md` (untracked). Check its sha256 first: `811608ee589990fb4013d3ac281b94a986d8fa4e13a16a7a4bf127e79320fd92`. If it differs, stop and report.
- **DQ-5** asks to separate package-scope effects from briefing-selection effects; the decision record §5(5) fixes **one** paired outcome per task. Separation needs two outcomes, so two tests. Check whether this conflicts with the record.
- **DQ-6:** D-442's order is S-5 → MEM-12 → S-7; the only near-term Membership task is MEM-12, so six eligible Membership tasks may be far off.
- **Launch:** you were launched by the curator at the Principal's direction (see the header). Assess what this does and does not do to independence (review question G).
- **Report:** return the full report as your final message; do not create, edit or commit any file.
