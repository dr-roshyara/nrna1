# EKS-118 G-3 Draft 5.1 — authoring commission (recorded)

| | |
|---|---|
| **Commission text** | written by the Principal Reviewer (ChatGPT), relayed by the Principal 2026-12-07; recorded verbatim below. |
| **Author of Draft 5.1** | **changed by the Principal, 2026-12-07:** "Fresh subagent authors" — a fresh subagent with no curator conversation context, **launched by the EKS session (the curator) at the Principal's direction**, follows this commission and returns the text; it writes no repository file. This changes the G-3 Authorship decision ("ChatGPT drafts") for Draft 5.1 only. The commission's sentence "Act as the Principal Reviewer" is read as assigning that role to the subagent. |
| **Disclosed limits** | the launcher is the curator; same model family as the curator, the implementer and earlier reviewers; a fresh context is not institutional independence. |
| **Next** | the Principal reviews the returned Draft 5.1 before any recording; recording then follows the curator prompt (verbatim + interested-party factual check). |

---

# EKS-118 G-3 — Commission to author Draft 5.1

## Role

Act as the Principal Reviewer, senior DDD architect and architecture-governance reviewer for EKS-118.

You are the author of Draft 5.1. The curator is not the author. The curator supplies repository facts when requested and later records the Principal-approved text verbatim.

## Authoritative inputs

Use these as the governing inputs:

1. Principal decision record:
   `docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md`, commit `a8b89af7b`.
2. Governing Draft 4 independent review:
   `docs/eks/evaluation/20261207-eks-118-g3-draft4-independent-review.md`, commit `eff392878`.
3. Draft 5 as recorded:
   `docs/eks/architecture/brainstorming/20261207_1618_g3_design_commission_draft5.md`, commit `530abed52`, SHA-256 `2d6df0c304b0627c8645200e122e3965537a02d30332fc1edaae29b54c9484f7`.
4. Curator factual check:
   `docs/eks/evaluation/20261207-1618-eks-118-g3-draft5-curator-factual-check.md`, commit `c1b04f247`.
5. Curator fact pack:
   `docs/eks/evaluation/20261207-1530-eks-118-g3-draft5-curator-fact-pack.md`, including correction commit `97fdd941a`.
6. The current Session A charter, current Membership decision records and the D-504 correction.

The Principal's selected options and clarifications govern. The independent review identifies defects to correct; it does not authorise changing the selected options.

## Task

Write the complete revised commission as **EKS-118 G-3 Draft 5.1**.

Apply every applicable C-1 through C-16 correction. Do not merely provide a list of changes. Produce the entire standalone commission.

Retain a traceability matrix mapping every correction C-1 through C-16 to the exact Draft 5.1 section that closes it. Mark any item that cannot be closed from available evidence as OPEN, with the precise evidence or Principal decision required.

## Mandatory corrections

### 1. G3-Q1: ADR first and four dispositions

State explicitly:

- An ADR must be accepted before any test or code relating to the revised briefing contract.
- The ADR is the first required design deliverable.
- Every package item receives exactly one output disposition:
  1. full content;
  2. ID only;
  3. selected reference;
  4. excluded with a recorded reason.
- No critical item may be excluded.
- Criticality is a PKS property read unchanged by EKS.
- Preserve `criticality_depends_on` unchanged.
- Conditional or unresolved criticality is treated as critical.
- EKS cannot reclassify criticality, status or authority.
- The ADR defines deterministic relevance, tie-breaking and all four dispositions.
- The ADR resolves by-reference terminology, selected references, verification references, and unresolved, conflicting or unavailable items.
- Do not confuse the proposed “selected reference” disposition with the current code's `by_reference_items` meaning.

Deliverable 2, concerning package scope, must be labelled a proposal to the PKS owner, not an EKS decision.

### 2. G3-Q2: three categories and mixed rows

Preserve:

1. context knowledge belongs in PKS;
2. durable accepted plan decisions may belong in PKS as product knowledge;
3. task authority travels with the task and never in the package.

Do not weaken “never in the package” with wording such as “never in the package as task authority”.

Address rows that combine plan acceptance and task authority. EKS must not relabel or split such rows. Refer unresolved mixed records to the PKS owner for properly governed separation. Until resolved, report the issue; do not silently include the mixed authority record as package knowledge.

State that package inclusion never grants task permission.

### 3. G3-Q3: source identity

Use the exact wording:

“Code and records cite the canonical repository path.”

Distinguish:

- author reference: canonical repository path;
- resolved identity: repository + path + Git commit;
- optional content verification: Git blob hash at that commit;
- revision labels: metadata only.

Specify which commit the tool pins and why. This must be an explicit, deterministic design decision, not an assumed `HEAD` or working-tree fallback.

The tool must not substitute uncommitted working-tree content. Missing paths, unresolved commits, uncommitted changes and ambiguous references must be reported.

### 4. Rule and protocol freeze

Freeze both:

- the PKS package-scope rule/version supplied by the PKS owner; and
- the EKS selection/ranking rule/version.

Record their identities at committed versions before the first validation task. A later change starts a new validation series. EKS does not acquire authority to change PKS scope.

The complete validation protocol must be fixed by the Principal's acceptance at a recorded commit before the first validation task.

### 5. Measurement

Preserve “Descriptive now; sign test from 6 tasks”.

The protocol must predefine R/A/P/M, noise, baseline and comparison, task eligibility and granularity, one primary paired directional outcome per task, ties, missing observations, sidedness, threshold and exclusions.

Separate package-scope and briefing-selection effects descriptively using the same needs log.

There must be exactly one primary paired inferential outcome per task. State which arm is delivered and how counterfactual arms are scored offline. Do not introduce a second inferential test without a new Principal decision.

Do not create a counterfactual package variant if doing so would require unauthorised PKS curation.

Distinguish six eligible tasks from six usable untied observations. No artificial splitting or retrospective admission of tasks. Report n, ties, direction and exact p-value. No claim beyond the observed tasks.

### 6. Structured inputs and needs logs

For every structured input, specify:

- who supplies it;
- its authoritative source;
- its canonical path and resolved version;
- when it is supplied;
- and how missing or conflicting input is reported.

Do not forecast item-level knowledge needs before the needs log. Replace any such forecast with knowledge categories in scope.

The needs log must be created before the briefing and must not be contaminated by the package contents or the selector's recommendations. Specify the proposed responsible role, leaving any unresolved appointment to the Principal.

### 7. Membership pilot and Session A

State that the Membership package pilot is a separate, gated activity. It requires its own curation, source/provenance verification, selection review, authority act, briefing/delivery record, evaluation commission and needs logs.

All required stages are future gates, each requiring its own authority. The design may specify them; this commission does not authorise them.

Commissions for labellers, evaluators and reviewers must not be written by the curator. Apply E-8 R2 and R4 safeguards. The Principal opens the relevant session or preserves the launch commission. Disclose limitations; a fresh context alone is not institutional independence.

For every candidate task, identify who would keep the needs log and run the briefing. Session A's current charter excludes EKS and methodology work. Any use of Session A for these activities requires a separate Principal-approved charter amendment. This commission grants none.

### 8. Membership decision sequence

Cite and correctly relate:

- D-411: Rev 4 master Phase 1 plan; each slice needs its own plan and GO.
- D-423: amends D-411; minimum target Membership → Newsletter → root-level knowledge-sharing Forum; no implementation authority.
- D-442: sequence GB-4 → S-3 → S-6e → S-5 → MEM-12 → S-7; separate gates remain.
- D-491: MEM-12 M-1 is not authorised until S-5 Steps 5–9 are completed and accepted.
- D-504: S-5 Step 5 slice 5.4 only is authorised, test-first; D-505 is next free.
- Slices 5.5–5.9 and MEM-12 M-1 remain unauthorised.

Do not describe the whole journey as authorised. Distinguish closed, authorised-but-not-completed and unauthorised work.

### 9. Authority reporting

EKS reports missing, ambiguous, conflicting, expired, superseded or unmet task authority. It never grants or denies permission and never becomes an execution gate.

Prose conditions that cannot be evaluated deterministically are reported as unevaluated, with their source. Do not claim that EKS has validated or satisfied them.

### 10. Repository boundaries and adoption

Address the exact write boundary, existing repository obligations, administrative exceptions, branch, commit, push and merge.

Do not assume the current branch is safe or clean. Do not overwrite or stage unrelated work. Push remains prohibited unless separately and explicitly authorised.

The EKS placement question remains subject to ADR:OQ-2 and Principal decision Q-5. Do not invent or silently adopt a permanent G-3 directory.

The Principal must separately decide whether to adopt the resulting G-3 design. Completion of a design report does not adopt it.

### 11. Return-to-Principal rule

Add an explicit stop-and-return rule:

If any finding, proposed interpretation or design choice would change a selected Principal option, its clarification, an authority boundary or an existing decision, stop the affected work and return the question to the Principal. Do not choose an alternative or proceed on an implied interpretation.

### 12. Earlier authority acts and factual correction

Preserve the clarification that “not authorised by this record” does not cancel or reinterpret earlier authority acts.

Correct the typo `PBDIGIT-122 S4–S6` to `EKS-122 S4–S6`.

Cite Draft 5 as the predecessor by its actual committed path and commit. The later Principal approval record must cite Draft 5.1 by its own committed path and commit; do not invent a future commit hash.

## Open questions

Keep Q-1 through Q-7 and DQ-8 unresolved and visibly labelled **AWAITING PRINCIPAL DECISION**.

Do not answer them by implication. In particular:

- do not appoint the design executor;
- do not decide statistical sidedness, threshold or tie treatment;
- do not expand the task population;
- do not amend Session A's charter;
- do not approve repository placement, write rights or push;
- do not decide whether a focused independent re-review is required;
- do not confirm report locations.

## Output requirements

Produce:

1. Complete Draft 5.1 commission.
2. C-1–C-16 traceability matrix.
3. Decision-fidelity matrix for the six selected decisions and six clarifications.
4. Open-question register Q-1–Q-7 and DQ-8, each marked AWAITING PRINCIPAL DECISION.
5. A short change summary distinguishing textual corrections from matters that remain open.

## Prohibitions

- Do not implement code or tests.
- Do not change DEC-1.
- Do not curate, review or promote the Membership package.
- Do not modify the Principal decision record.
- Do not author independent-review commissions.
- Do not claim independent acceptance.
- Do not create new authority.
- Do not write, commit, push or modify repository files as part of this drafting task.

Return the complete Draft 5.1 text for Principal review. The curator's later role is verbatim recording and interested-party factual checking only.
