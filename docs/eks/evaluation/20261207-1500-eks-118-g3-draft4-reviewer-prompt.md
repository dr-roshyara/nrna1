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

## Part C — the Principal Reviewer's addendum (relayed by the Principal 2026-12-07, after the review was launched; verbatim)

**Curator's notes on Part C (facts to verify, not changes to it):**
1. Part C says "The Principal has opened this session". For this review that is not so: the reviewer is a subagent launched by the curator at the Principal's direction (header). The header governs that fact.
2. Part C §2.A cites "§5(6)" for the one-paired-outcome rule. In the decision record at `a8b89af7b` that rule is §5 **point 5**; point 6 concerns the "Not authorised" scope.
3. Part C §2.D's report rule matches the header: the reviewer commits nothing; the curator records the returned report verbatim.

# Additional instructions for the independent G-3 Draft 4 review

You are reviewing G-3 Design Commission Draft 4. The Principal has opened this session specifically for an independent review.

Follow the existing G-3 reviewer prompt in full. This addendum supplies additional facts and questions that must be independently verified. These are not conclusions or instructions to accept the curator's position.

## 1. Verify the exact artefact

Review:

`docs/eks/architecture/brainstorming/20261207_1529_chatgpt_review.md`

Expected SHA-256:

`811608ee589990fb4013d3ac281b94a986d8fa4e13a16a7a4bf127e79320fd92`

Verify the hash before reviewing. If it differs, stop and report the discrepancy.

## 2. Additional governing and repository facts to verify

Read the governing G-3 Principal decision record at commit:

`a8b89af7b`

Pay particular attention to §5 and its clarifications.

Independently verify these additional observations from the EKS curator:

### A. DQ-5: measurement design and the one-outcome constraint

The commission asks to distinguish package-scope effects from briefing-selection effects.

The Principal's §5(6) decision establishes one paired directional outcome per eligible task for the prospective sign test.

Assess whether the commission's proposed separation of the two effects:

- can be achieved descriptively without introducing additional inferential outcomes;
- would require two paired outcomes per task;
- would change the pre-authorised measurement design;
- or can be specified without contradicting the Principal's decision.

Do not silently reinterpret the one-outcome requirement. Identify the smallest correction needed, if any.

### B. DQ-6: six-task measurement feasibility

The Principal selected a sign-test threshold from six eligible tasks.

The current Membership delivery sequence and D-442 reportedly place the next relevant work after S-5, with MEM-12 as the only near-term Membership task.

Check whether the commission assumes that six eligible tasks will be available too soon or whether its measurement plan can legitimately remain descriptive until the required sample exists.

Do not manufacture tasks merely to reach six observations.

Do not weaken the pre-specified sign-test requirements.

### C. Existing task and product sequencing

Verify the relevant task references, including D-411 and D-442, against their current governing records.

Determine whether the Membership package pilot can be designed independently of the current delivery sequence without implying that curation, review, promotion or implementation is already authorised.

Keep the root-level product priority and existing delivery constraints intact.

### D. Reviewer independence and report handling

The EKS curator has already disclosed that it authored the research finding underlying the EFEF proposal.

For this G-3 review, assess the commission independently and do not rely on the curator's conclusions.

The original review instructions are read-only. Do not modify the commission, repository, session logs, package, plans, tickets or decisions.

Do not commit a report unless the Principal separately authorises a report-writing location and commit.

## 3. Required review questions

In addition to the original review criteria, answer:

1. Does Draft 4 preserve the one-paired-outcome-per-task constraint?
2. Can package-scope and briefing-selection effects be distinguished without changing that constraint?
3. Is the six-task sign-test requirement realistic given the current task sequence?
4. Does the Membership pilot remain a separate, gated validation activity?
5. Are all G-3 decisions and §5 clarifications represented correctly?
6. Does the commission avoid granting authority through its design language?
7. Are the proposed deliverables proportionate to the actual research question?
8. Are any facts or references stale at the inspected repository revision?

## 4. Review rules

- Read the source documents and repository evidence yourself.
- Separate [F] facts, [I] interpretations, [H] hypotheses, [R] recommendations and [Q] open questions.
- Do not implement or begin the G-3 design.
- Do not change the commission.
- Do not change any decision, task, package or plan.
- Do not create branches or worktrees.
- Do not merge, push or deploy.
- Do not treat a recommendation as Principal approval.

## 5. Final response

Return:

1. Verdict: ACCEPT / ACCEPT WITH CONDITIONS / RETURN FOR REVISION.
2. Findings ranked by severity.
3. Specific evidence and references.
4. Analysis of DQ-5 and DQ-6.
5. Exact minimal corrections required, if any.
6. Remaining questions requiring Principal authority.
7. Explicit confirmation that no repository or project artefacts were modified.

Stop after delivering the review. The Principal decides whether Draft 4 is revised or authorised.
