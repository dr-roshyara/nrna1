# EKS-118 G-3 — Draft 5: Design Commission

**Date:** 2026-12-07\
**Author:** Principal Reviewer (ChatGPT)\
**Status:** Draft for Principal review and decision\
**Supersedes:** Draft 4 as the proposed commission text only. Draft 4 remains the preserved baseline and is not modified.\
**Governing decision record:** `docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md`\
**Draft 4 baseline:** `d420ba36e` — SHA-256 `811608ee589990fb4013d3ac281b94a986d8fa4e13a16a7a4bf127e79320fd92`

> **Authority warning:** This document is a proposed design commission. It is not an implementation authorisation, a package-curation authorisation, a change to DEC-1, a change to the Session A charter, or permission to write, commit, push, merge or deploy. Those matters remain subject to the Principal's explicit decisions and any separate required authority acts.

---

## 1. Purpose

G-3 investigates and designs a more effective, deterministic, task-conditioned knowledge-selection and briefing mechanism for EKS-118.

The investigation is motivated by the E-6 evaluation of the Organisation package and briefing:

- The package contained 30 critical items.
- The E-6 needs log recorded 29 needs, of which 14 were in scope and 15 were out of scope.
- Strict recall was 2/14 (14.3%); generous recall was 3/14 (21.4%).
- The evaluation identified substantial noise in the delivered critical items.
- E-8 independently reproduced the E-6 aggregate counts and confirmed the package's 40 decision rows, 81/81 verbatim extracts and 40/40 authority texts, while identifying limitations in the independence arrangements.

These findings justify investigating the selection mechanism. They do not, by themselves, establish that a different selection rule will improve outcomes.

G-3 must therefore produce a testable design, not a claim of demonstrated improvement.

The intended chain is:

**PKS knowledge → EKS task-conditioned selection and briefing → engineering task → recorded knowledge use and needs → independent evaluation.**

The purpose is to determine whether EKS can deliver task-relevant knowledge more effectively while preserving the authority, provenance and visibility of all critical knowledge.

## 2. Current evidence and boundaries

### 2.1 What the existing evidence establishes

The G-3 selection diagnosis distinguishes two different operations:

1. **PKS package scope:** which accepted or otherwise appropriately classified knowledge items belong in a product knowledge package.
2. **EKS briefing selection:** which items from that package should be foregrounded for a particular engineering task.

These operations must not be conflated.

The current briefing implementation has the following observed behaviour:

- `--path` selects the package context; it does not select individual knowledge items.
- `--refs` is checked and echoed but does not narrow the delivered package.
- `--task` is not read by the current implementation.
- The briefing therefore returns the whole package.

Consequently, the noise observed in E-6 is consistent with the existing whole-package delivery contract. It is not, on the evidence available, proof of a defect in an implemented task-ranking algorithm: no such task-conditioned ranking behaviour has yet been established.

The diagnosis also found limitations in the current task-reference approach:

- Task files cite plan references and other documents.
- One-hop text matching can recover some relevant rows.
- Duplicate revision labels and unresolved plan identifiers create ambiguity.
- Task authority can reside in the task and its governing decisions rather than in a package row.
- A rule in a plan may not be represented in the corresponding decision row.
- Expanding references by textual neighbourhood can add irrelevant items and still miss relevant ones.

These findings are diagnostic evidence, not authorisation to change the current contract.

### 2.2 What the evidence does not establish

The evidence does not establish:

- that task-conditioned ranking will improve recall or reduce noise;
- that a particular ranking algorithm is superior;
- that a package should be expanded or reduced;
- that criticality should be reclassified by EKS;
- that task authority can be inferred from package membership;
- that the Organisation pilot can be retrospectively re-run as a valid prospective comparison;
- that six eligible engineering tasks will necessarily produce six usable, untied statistical observations;
- or that the results will generalise to other products or bounded contexts.

G-3 must preserve these distinctions in every report and recommendation.

## 3. Governing architecture and authority model

G-3 must preserve three distinct knowledge and authority categories.

### 3.1 Context knowledge

Product knowledge that describes the product's domain, accepted rules, decisions, architecture and constraints belongs in the relevant PKS package, subject to that package's own inclusion and status rules.

A package is a knowledge-delivery source. Its contents do not automatically become implementation permission.

### 3.2 Durable accepted plan decisions

A durable decision made through an authorised product or architecture process may be represented in PKS when it is product knowledge and is properly classified and sourced.

Its presence in a package does not independently grant authority to perform work.

The original decision, its status, its scope and its conditions remain authoritative. A briefing must not convert a plan statement or package entry into a new authority act.

### 3.3 Task authority

Task authority includes permission, scope, conditions, sequencing, exclusions and implementation gates.

It travels with the task and its governing authority records. It must not be inferred from the presence, ranking or selection of a PKS item.

In particular:

- A package item cannot authorise an implementation task.
- A task briefing cannot enlarge an existing authority act.
- A plan decision included in a package does not independently authorise work.
- A ranking score cannot override a decision's status or conditions.
- Missing or ambiguous task authority must be reported as missing or ambiguous; it must not be inferred.

The briefing must make the distinction visible to its recipient.

### 3.4 Criticality

Criticality is determined by the package's authorised classification and governance.

EKS may rank critical items for task relevance, but it may not reclassify them, silently demote them, exclude them or make their visibility dependent on a relevance score.

**No critical item may be dropped from the briefing.**

A critical item that is not selected for foreground presentation must remain visible by its stable identifier, with enough information for the recipient to recognise that it exists and retrieve it.

## 4. Proposed G-3 design constraints

The following constraints govern the proposed design. They are not implementation instructions.

### 4.1 Task-conditioned ranking, with nothing dropped

The proposed direction is deterministic task-conditioned ranking:

- Task-relevant critical items are presented first.
- Other critical items remain listed by identifier.
- The ranking must be explainable through recorded references and deterministic rules.
- The mechanism must not use free-text model interpretation as an undisclosed authority or selection step.
- A ranking must not hide a critical item merely because the task description is incomplete or ambiguous.

The ranking is a presentation and prioritisation mechanism, not a change to package scope or authority.

The design must specify how it handles:

- exact task references;
- canonical paths;
- plan and decision references;
- unresolved references;
- duplicate or ambiguous labels;
- missing source material;
- conflicting source versions;
- and items for which no defensible relevance relationship can be established.

Where a relationship cannot be established reliably, the mechanism must disclose the uncertainty rather than invent a match.

### 4.2 Deterministic provenance

Authors and task owners cite canonical repository paths. They do not manually supply Git hashes as the identity of a source.

The briefing mechanism resolves and records the source identity:

**repository + canonical path + Git commit**

An optional Git blob hash may be recorded for content verification.

Revision labels are descriptive metadata, not source identity.

The mechanism must:

- resolve a cited path to a specific committed version;
- record the resolved repository, path and commit;
- preserve the provenance of each delivered item;
- avoid silently substituting the current working tree for the pinned committed version;
- report an absent path, unresolvable commit, uncommitted change or ambiguous reference;
- and never silently resolve ambiguity by choosing a convenient candidate.

A source reference that cannot be resolved must remain an explicit gap in the briefing.

### 4.3 No retrospective tuning

The selection and ranking rule must be frozen at a recorded commit before the first prospective validation task.

The package version, selection-rule version, task definition and evaluation protocol must be identifiable for each task.

If any of these change after validation begins:

- the change must be recorded;
- the new version must have its own identity;
- the change must not be applied retrospectively to earlier task results;
- and the resulting observations must be treated as a new version or series where necessary.

No tuning may be performed after observing a task's outcome and then represented as if the revised rule had been used prospectively.

### 4.4 No free-text authority inference

The system may use deterministic references and documented relationships to identify candidate knowledge.

It must not infer task permission, approval, scope or implementation authority from semantic similarity, ranking, package inclusion or model-generated interpretation.

A model may assist with analysis, but the design must make clear which outputs are deterministic, which are advisory and which require human authority.

### 4.5 Package ownership

PKS owns package content, scope, status, classification and provenance.

EKS owns the task-conditioned selection and briefing mechanism.

The task and its governing authority records own task permission and conditions.

The Principal retains the authority to approve changes to the product's knowledge, architecture, process and implementation permissions.

## 5. Required design work

If separately authorised, G-3 design work should produce the following bounded deliverables.

### 5.1 Current-state contract

Document the current briefing behaviour from code and tests, including:

- the actual semantics of `--path`;
- the actual semantics of `--refs`;
- whether and how `--task` is consumed;
- the exact scope of the returned package content;
- and the relevant output fields and provenance.

Distinguish observed implementation behaviour from intended or proposed behaviour.

### 5.2 Candidate selection design

Specify a deterministic, task-conditioned ranking design that obeys Section 4.

The design must describe:

- the inputs and their authoritative sources;
- the resolution of task references;
- the relationship between tasks, plans, decisions and package items;
- ranking criteria and tie handling;
- how relevance is evidenced;
- how ambiguity and missing information are represented;
- how all critical items remain visible;
- and how task authority is displayed separately from knowledge selection.

Do not propose a new package scope or change the current package as part of this design.

### 5.3 Briefing output contract

Specify the proposed briefing output sufficiently for independent review.

At minimum, the design must make it possible to distinguish:

1. foregrounded critical items;
2. other critical items retained by identifier;
3. non-critical items, where applicable under the package's own classification;
4. source and version provenance;
5. unresolved references and gaps;
6. task authority and its source;
7. the selection-rule version used.

The design must not imply that a displayed item has been approved for implementation merely because it appears in the briefing.

### 5.4 Failure and ambiguity behaviour

Specify explicit outcomes for:

- missing task files;
- missing or invalid package references;
- uncommitted source changes;
- unavailable pinned commits;
- duplicate revision labels;
- unresolved plan identifiers;
- ambiguous decision references;
- missing task authority;
- and inconsistent or conflicting source records.

A safe, visible failure is preferable to a plausible but unverified substitution.

### 5.5 Validation protocol

Design a prospective validation protocol before any validation task is run.

The protocol must predefine:

- eligible tasks;
- package and selection-rule versions;
- how task needs are recorded;
- the definitions of R, A, P and M;
- the definition of noise;
- the definition of a lost or omitted need;
- how package-scope and briefing-selection effects are reported;
- the paired task-level outcome, if a statistical test is authorised;
- the treatment of ties and missing observations;
- the statistical test and its direction;
- the significance threshold, if applicable;
- exclusions and their justification;
- and the reporting format.

The protocol must not be changed after seeing outcomes merely to obtain a favourable result.

### 5.6 Explicit preservation of prior authority

The phrase **"not authorised by this record"** limits what this G-3 commission authorises. It does not cancel, amend or reinterpret any earlier authority act.

Earlier decisions retain their own scope, status and conditions unless changed by a separate authorised decision.

This includes, without limitation, the existing E-5 and PBDIGIT-430 authority records and the governing Session A decisions.

## 6. Measurement and statistical discipline

### 6.1 Descriptive reporting comes first

Before the required number of eligible prospective tasks has been observed, report results descriptively.

For every task, record the raw counts:

- R;
- A;
- P;
- M;
- noise;
- needs not recovered;
- critical items foregrounded;
- critical items retained only by identifier;
- unresolved references;
- and provenance or authority gaps.

The report must retain the task-level observations. Aggregate percentages alone are insufficient.

### 6.2 Keep package-scope and selection effects distinct

The needs log must support a descriptive comparison of:

1. what was absent from or outside the PKS package scope; and
2. what was present in the package but not appropriately foregrounded by the briefing selection.

These are different failure modes.

The report must not attribute a package-scope omission to the briefing selector, or attribute a briefing-selection failure to missing package knowledge.

The same needs log should be used for both descriptive views so that the comparison does not rely on different retrospective classifications.

### 6.3 One pre-specified paired directional outcome

If a statistical test is approved, the validation protocol must define one paired directional outcome per eligible task.

The test must operate on task-level outcomes, not on individual knowledge items treated as independent observations.

The design must specify:

- what constitutes a positive direction;
- what constitutes a negative direction;
- what constitutes a tie;
- how missing or unusable observations are handled;
- whether the test is one-sided or two-sided;
- the significance threshold;
- and the exact calculation and reporting procedure.

A second statistical test or a second inferential outcome requires a separate Principal decision. It must not be added merely because the first result is inconclusive.

### 6.4 Six-task threshold is not a delivery target

The current Principal decision direction is descriptive measurement initially, with a possible task-level sign test from six tasks.

This does not mean that six tasks must be manufactured, split or redefined to reach a threshold.

The number six is a minimum threshold question for the proposed inferential approach, not a product delivery goal.

The statistical recommendation that six **untied** observations are needed for a two-sided exact sign test at the 0.05 level to be capable of reaching significance remains a recommendation, not an accepted Principal decision.

For clarity:

- Six eligible tasks do not necessarily yield six usable untied observations.
- Ties must be reported, not silently discarded or reclassified.
- Six untied observations all in one direction yield a two-sided exact sign-test p-value of 0.03125.
- Five untied observations all in one direction yield a two-sided exact sign-test p-value of 0.0625.
- Six untied observations with one observation in the opposite direction yield a two-sided exact sign-test p-value of 0.21875.

These calculations explain the threshold issue; they do not decide the test parameters.

The final protocol must state whether the test is appropriate for the actual task population and whether the resulting sample can support the intended claim.

### 6.5 No premature generalisation

Even a statistically significant result from the proposed small validation series would support only a conclusion bounded by:

- the observed tasks;
- the package versions;
- the selection-rule version;
- the task population;
- and the evaluation protocol.

It would not establish universal effectiveness across EKS, all PKS packages or all products.

## 7. Prospective validation population and Membership feasibility

### 7.1 Organisation pilot remains the baseline

The Organisation E-5/E-6/E-8 work is a completed baseline and diagnostic source.

It must not be retrospectively replayed under a newly designed G-3 rule and presented as prospective validation.

The Organisation results remain useful for identifying failure modes and designing the next experiment.

### 7.2 Separate Membership package pilot

The proposed next validation candidate is a separately governed Membership package pilot.

It must have its own:

- package curation;
- source and provenance verification;
- selection review;
- authority act;
- briefing and delivery record;
- evaluation commission;
- and needs logs for prospective tasks.

The Organisation package cannot simply be relabelled as a Membership package.

Choosing Membership as a candidate does not itself authorise Membership package curation, review, promotion or implementation.

### 7.3 Membership task availability must reflect the actual delivery sequence

The feasibility analysis must use the current Session A decision record and actual authorised work, not an outdated session summary.

The corrected current state is:

- S-5 Step 5 slice 5.3 is closed.
- D-504 records the Principal's GO for **S-5 Step 5 slice 5.4 only**, test-first, under plan Rev 1.4.1 §§C.1, C.5, G and H 5.4.
- D-504 settled the two plan gaps G-1 and G-2.
- D-505 is the next free decision number.
- Slices 5.5–5.9 remain unauthorised.
- MEM-12 M-1 remains unauthorised; the D-491 gate requiring completion and acceptance of S-5 Steps 5–9 remains unchanged.

The feasibility analysis must therefore distinguish work that is closed, work that is authorised but not yet completed, and work that remains unauthorised.

It must not count future unauthorised work as an available validation task.

### 7.4 No artificial task multiplication

A single engineering task must not be split into several nominal tasks merely to increase the statistical sample.

Task eligibility must be based on genuine, independently defined engineering work with:

- a distinct task purpose;
- an identifiable authority record;
- a defined scope;
- a separately recorded needs log;
- and a briefing generated under the frozen package and selection-rule versions.

The design must consider whether the actual Membership journey can realistically supply enough eligible tasks in a reasonable period.

It must report the likely sequence and constraints rather than promise a sample size that the delivery plan cannot support.

### 7.5 Cross-context tasks

Tasks from other bounded contexts must not be included automatically to increase the sample.

A task from another context may be considered only if the Principal explicitly approves that population and the task has its own properly reviewed package, authority, needs log and comparable protocol.

The design must explain the consequences of combining contexts, including differences in task types, package maturity, authority structures and knowledge characteristics.

A mixed-context sample must not be presented as a homogeneous Membership validation series.

## 8. Independence and evaluation safeguards

### 8.1 Roles

The proposed role separation is:

- **Principal:** owns decisions, approvals, authority and commission of independent work.
- **Principal Reviewer (ChatGPT):** drafts the G-3 design commission and may prepare design material when separately authorised.
- **Curator:** supplies repository facts when requested, records Principal-approved text verbatim, and performs factual checks within the authorised scope.
- **Independent reviewer:** reviews the relevant work under a commission opened by the Principal.
- **Implementation agent:** does not determine the authority, scope or acceptance of its own work.

The Curator must not write or rewrite the commission, decide its open questions, or author the independent evaluator's or reviewer's commission.

### 8.2 Independence limitations must be disclosed

E-8 had disclosed limitations:

- the curator wrote the commission;
- the reviewer knew E-6 aggregate totals from the plan;
- the reviewer belonged to the same model family;
- and Annex A was not committed before the records were read.

These limitations do not automatically invalidate E-8, but they must remain visible in any account of its independence.

A fresh session or a different context is not, by itself, institutional independence.

For future independent labelling and review:

- the Principal should open the session or preserve the launch commission;
- the curator should not author the commission;
- classification rules should be written in the protocol, not improvised in the commission;
- the reviewer should receive the evidence and criteria needed to reproduce the result;
- and any prior knowledge of outcomes or aggregate totals must be disclosed.

### 8.3 Curator factual check is not independent review

The curator's recording and factual-check task for Draft 5 is an interested-party verification.

It may confirm that the saved text matches the approved text and that specified repository facts are accurate.

It must not be described as independent review, approval or acceptance of the commission.

## 9. Repository placement, records and write boundaries

### 9.1 Placement remains unresolved

The existing report location `docs/eks/evaluation/` was selected by the curator. No Principal act has yet confirmed it as the permanent location.

The repository placement mechanism does not currently provide an EKS domain for the relevant cross-product research placement. The placement question remains pending under ADR:OQ-2.

The commission must not silently treat the existing directory as an approved permanent EKS location.

### 9.2 Proposed record separation

Subject to Principal approval of placement, G-3 records should distinguish:

- the governing Principal decision record;
- the design commission;
- the design output;
- the independent review commission and report;
- the validation protocol;
- task-level needs and evaluation records;
- and the final evaluation report.

A report must not be treated as a governing decision merely because it is committed.

### 9.3 Write boundaries

The existence of a directory or a prior commit does not grant general write authority.

Any future write permission must be bounded by:

- the exact authorised deliverable;
- the exact approved location;
- the permitted files;
- the permitted commit operation;
- and any restrictions on push, merge or deployment.

Administrative session-log or project-state updates may be made only where actual repository rules require them and only within their narrow administrative purpose.

No broad write permission or push authority is implied.

## 10. Required outputs before implementation is considered

If G-3 design work is separately authorised, the resulting design package should contain:

1. **Current-state briefing contract:** evidence from code and tests.
2. **Selection design:** deterministic task-conditioned ranking, including ambiguity and failure behaviour.
3. **Output contract:** critical-item visibility, provenance, authority separation and version identity.
4. **Validation protocol:** frozen definitions, eligible tasks, measures and statistical approach.
5. **Membership feasibility assessment:** realistic task sequence, including the corrected D-504 state and the D-491 MEM-12 gate.
6. **Independence plan:** roles, commissions, blinding or prior-knowledge disclosures, and reproducibility.
7. **Repository and write-boundary proposal:** placement, record types and exact proposed write permissions.
8. **Risk and limitation register:** unresolved assumptions, threats to validity and known evidence limitations.
9. **Principal decision requests:** all matters that remain for the Principal, with no implied defaults.

The design output must identify what is established, what is inferred, what remains a hypothesis and what requires a Principal decision.

## 11. Explicit exclusions

This commission does not authorise:

- implementation or code changes;
- changes to `briefing.py` or its tests;
- changes to DEC-1 or its §7.2 contract;
- changes to package content, scope, classification or status;
- Membership package curation, selection review or promotion;
- E-7 or E-9;
- retrospective replay of PBDIGIT-430 or the Organisation pilot;
- reopening EKS-73;
- PBDIGIT-122 S4–S6 or EKS-123;
- amendment of the Session A charter;
- changes to task authority or implementation scope;
- PBDIGIT-430 push, deployment or other production activity;
- changes to architecture ratchets, baselines, tests or engineering rules;
- EFEF or other architecture-metrics work;
- or any new EKS capability outside the expressly approved G-3 design scope.

The G-3 design must not be used as a route to obtain authority for any excluded work.

## 12. Principal questions requiring explicit decisions

The following questions remain open. This draft does not answer them on the Principal's behalf.

### Q-1 — Design executor

Who is authorised to execute the G-3 design work after the commission is accepted?

The decision must distinguish drafting, design execution, repository fact verification, independent review and implementation. The authorship arrangement already recorded—ChatGPT drafts and a fresh session reviews—must not be silently expanded into implementation authority.

### Q-2 — Statistical parameters and ties

Which statistical approach and parameters should govern the prospective validation?

The decision must address:

- whether an exact sign test is appropriate;
- one-sided or two-sided testing;
- the significance threshold;
- the paired directional outcome;
- ties;
- missing or unusable observations;
- the minimum eligible task count;
- and the distinction between eligible tasks and usable untied observations.

The recommendation of six untied observations for a two-sided exact sign test at alpha 0.05 remains a recommendation until explicitly accepted.

### Q-3 — Task granularity and eligible contexts

What qualifies as an eligible independent task, and which contexts may contribute?

The decision must address:

- the genuine task boundary;
- whether the initial series is Membership-only;
- whether another context may contribute;
- whether mixed-context results may be combined;
- and the conditions required for comparability.

No task may be split artificially to meet a sample threshold.

### Q-4 — Session A charter

Should the Session A charter be amended to permit any G-3-related interaction?

The current charter excludes KnowledgeOS, EKS and methodology work and states that other prompts are not acted upon.

This commission does not amend that charter. Any change must be separately considered and explicitly approved. Until then, Session A remains governed by its existing charter and product scope.

### Q-5 — Write rights, placement and push

Where should G-3 deliverables be stored, and what exact repository operations may be authorised?

The decision must resolve:

- the permanent location of G-3 records;
- whether the current `docs/eks/evaluation/` location is confirmed or provisional;
- any required repository placement or architecture decision;
- the exact files and operations permitted;
- whether commits are authorised;
- and whether push is expressly prohibited or separately considered.

A decision to permit a local commit must not be interpreted as permission to push.

### Q-6 — Focused independent re-review

Should Draft 5 and the revised commission receive a focused independent re-review before G-3 design execution?

If approved, the Principal should commission the reviewer, preserve the commission, provide the governing evidence and require explicit treatment of the prior Draft 4 review limitations.

### Q-7 — Existing report locations

Does the Principal confirm the existing `docs/eks/evaluation/` location for the already committed E-6, E-8 and related review reports, or should a different location be established?

The fact that these reports are already committed is not evidence that their location has been formally approved.

## 13. Additional design questions (DQ-8)

The following questions should be resolved in the design discussion. They do not replace Q-1 to Q-7 and do not independently authorise work.

### DQ-8.1 — A second statistical test

Should the validation use only one pre-specified inferential test, with all other comparisons remaining descriptive?

The current recommendation is one paired task-level directional outcome and one authorised statistical test. Any second inferential test should require a separate Principal decision.

### DQ-8.2 — Realistic Membership sample availability

Can the Membership delivery sequence realistically produce six usable untied task-level observations within a reasonable period?

The answer must be based on actual authorised and completed work, not a target sample count.

D-504 authorises slice 5.4 only. Slices 5.5–5.9 and MEM-12 M-1 remain gated. The feasibility analysis must account for this sequence and must not count unauthorised work as available.

### DQ-8.3 — Cross-context eligibility

Should the initial validation population remain Membership-only, or may other contexts be considered under explicit Principal approval?

If other contexts are considered, the design must explain how separate packages, task authorities, task needs and differences in context affect comparability.

### DQ-8.4 — Unresolved placement and write boundary

What is the approved repository location and write boundary for G-3 design and evaluation records?

The answer must resolve the pending placement issue without assuming that the curator-selected directory has already received Principal approval.

## 14. Decision and execution sequence

The proposed controlled sequence is:

1. The Principal reviews this Draft 5 and decides whether it is approved for recording.
2. The curator records the Principal-approved text word for word, without drafting, rewriting or editorial changes.
3. The curator checks the recorded file against the approved text and performs the expressly requested factual check.
4. The curator returns a factual-check matrix labelled **"Curator factual check — interested-party verification; not independent review or approval."**
5. The Principal resolves Q-1 to Q-7 and the DQ-8 questions, or explicitly identifies which remain open.
6. If the Principal requires it, a fresh independent reviewer performs the focused re-review under a Principal-issued commission.
7. The Principal decides whether the commission and design scope are accepted and whether G-3 design execution is separately authorised.
8. Only after that explicit authority act may the authorised design work begin.
9. Any later implementation, package change, DEC-1 change or validation execution requires its own applicable authority and gates.

No step in this sequence is automatic.

## 15. Acceptance criteria for the commission

Before G-3 design execution is authorised, the Principal should be satisfied that:

- the current-state diagnosis is supported by repository evidence;
- package scope, briefing selection and task authority remain separate;
- critical items cannot be silently dropped;
- source identity and provenance are deterministic;
- the validation protocol prevents retrospective tuning;
- task-level measurement and statistical treatment are explicit;
- the Membership feasibility assessment reflects D-504 and the unchanged D-491 gate;
- the independence arrangements disclose known limitations;
- repository placement and write boundaries are resolved;
- and all open Principal decisions are explicit.

A commission that meets these criteria is permission to conduct only the design work expressly authorised by the Principal. It is not permission to implement the design.

---

**End of Draft 5**
