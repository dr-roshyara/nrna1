# EKS-118 G-3 — Principal Reviewer's reviews of Drafts 5.1–5.8 (original texts, recorded verbatim)
| | |
|---|---|
| **What this is** | The **original** review texts written by the Principal Reviewer (ChatGPT) for G-3 Drafts 5.1 to 5.8, as the Principal relayed (pasted) them into the EKS session on 2026-12-07/08. **Not** curator summaries. Each text is reproduced byte for byte between its BEGIN and END marker lines; its SHA-256 is computed over exactly those bytes (UTF-8, excluding the marker lines and the single newline after BEGIN / before END). |
| **Source** | the EKS session's conversation transcript (the Principal's messages). Extracted mechanically from the paste blocks; nothing edited. Artefacts of the pasting (for example "Eingefügter Text …" attachment names, `&#x20;` entities) are part of the original texts and are kept. |
| **Not included** | the Principal's own instruction lines surrounding each paste ("What to do now …", "If you agree follow it"), recorded instead in the session logs; the reviews of Draft 5.9 and later (outside this recording's authorisation). The Draft 5.5 review was pasted twice (20:15 and 20:24 UTC, byte-identical); it appears once. |
| **Why recorded** | the Q-6 review commission lists these reviews as its materials; without them its references point to a temporary scratchpad. Recording authorised by the Principal on 2026-12-08 ("Issue + original reviews (Recommended)"). |
| **Curator-written condensed records** | the scratchpad files `principal-review-of-draft5x.md` used to brief the author were curator-written condensations ("substance verbatim"); they are **not** recorded and are not equivalent to these texts. |

## Index
| Review of | Relayed (UTC) | SHA-256 of the original text |
|---|---|---|
| Draft 5.1 | 2026-12-07T16:51:59 | `75db91d79c08dbcdc0eaebe276eab8f7f2b642f1d8f3e9711ee091caef9f5477` |
| Draft 5.2 | 2026-12-07T17:15:49 | `5e6859e3bdcbf79306171116c47ab4d73014d7dfe0deae89a78cffe62e518066` |
| Draft 5.3 | 2026-12-08T13:54:55 | `4538eb9931df869d7c66c42ff90ccad41ae2d196a67e44164b2ccbb90a1fb850` |
| Draft 5.4 | 2026-12-08T14:11:16 | `cda89a11421442745ae8c8efdaa6dc76fdced1deeec932f15db5780b00ec33ac` |
| Draft 5.5 | 2026-12-08T20:24:25 | `35cd1a0b2f2a68f8cecde17afc6945b94426b4e0a61b1b0f9310ddb36f090b32` |
| Draft 5.6 | 2026-12-08T20:50:53 | `9f802025734d216148abefab11cd6f8c2d9777cc86cdd19c9e607d5513a10a14` |
| Draft 5.7 | 2026-12-08T21:10:06 | `3030b4642b4225e0e8ddc4dc66541bc88f5351fc897959b0e4bebe622f821977` |
| Draft 5.8 | 2026-12-08T21:25:42 | `7b0c6bd90e10218d0ae48eaa9f5ae84b3a5ec5053f3f6ba4d287f65a9cf3a876` |

---

## Review of Draft 5.1 (relayed 2026-12-07T16:51:59 UTC)

<!-- BEGIN ORIGINAL TEXT Draft 5.1 sha256=75db91d79c08dbcdc0eaebe276eab8f7f2b642f1d8f3e9711ee091caef9f5477 -->
# **Principal DDD Architect Review — EKS-118 G-3 Draft 5.1**



RETURN FOR REVISION

Not approved for recording



I have reviewed both attachments:

1. `draft51.md` — the proposed Draft 5.1 Design Commission.
2. `full-report.md` — the complete draft together with its C-1–C-16 traceability matrix, decision-fidelity matrix, open-question register and change summary.

The second document is useful supporting material, but it is not an independent review of Draft 5.1. Its matrices and change summary were produced as part of the same drafting exercise. They should be treated as the author's self-assessment, not as independent evidence that every correction is closed.&#x20;

Eingefügter Text(20261207-164659).txt

Eingefügter Text (2)(20261207-164712).txt



**My conclusion:** Draft 5.1 is a substantial improvement over Draft 5. It now captures most of the Principal's decisions, makes the authority boundaries much clearer and corrects important factual errors. I would not, however, approve it for recording yet. There are several remaining inconsistencies that affect the meaning of the proposed briefing contract, the integrity of the validation design and the repository authority sequence.

These are targeted corrections, not a reason to discard the draft or redesign G-3 from the beginning.

## **1. What Draft 5.1 gets right**

### **1.1 The PKS–EKS boundary is much clearer**

The separation between:

- PKS package scope;
- EKS task-conditioned briefing selection;
- task-specific authority;

is now explicit.

This is the right architectural direction. It prevents EKS from becoming an authority over product knowledge or implementation permissions. The statement that package inclusion never grants task permission is particularly important.

The treatment of durable accepted plan decisions as possible PKS knowledge, while keeping task authority outside the package, is also consistent with the separation of product knowledge and execution authority.

### **1.2 The four dispositions improve the briefing contract**

The requirement that every package item receive exactly one disposition is a meaningful improvement:

1. Full content.
2. ID only.
3. Selected reference.
4. Excluded with a recorded reason.

The prohibition on excluding critical items, and the requirement to preserve their visibility, give the proposed design a much stronger completeness property.

The clarification that `selected reference` is not the existing `by_reference_items` is also necessary.

### **1.3 Authority is not delegated to the briefing mechanism**

Sections 5.1–5.3 correctly state that EKS:

- does not grant or deny permission;
- does not become an execution gate;
- does not infer permission from package inclusion;
- reports unresolved or ambiguous authority;
- reports prose conditions as unevaluated where they cannot be evaluated deterministically.

This preserves the distinction between an engineering knowledge-delivery mechanism and a governance authority mechanism.

### **1.4 The validation safeguards are substantially stronger**

The draft now requires:

- frozen PKS and EKS rules;
- a protocol accepted by the Principal at a recorded commit;
- one primary paired inferential outcome;
- separation of package-scope and selection effects;
- needs logs before briefing;
- no artificial task splitting;
- no retrospective admission of tasks to reach six.

This is a sound improvement over a loosely defined experiment.

### **1.5 The Membership sequence is more carefully represented**

The distinction between closed, authorised-but-not-completed and unauthorised work is essential.

In particular, the draft correctly records the state it verified at `e00aca8db`: slice 5.4 closed, slice 5.5 authorised but not completed, and later work still gated. It also avoids treating the whole Membership → Newsletter → Forum journey as authorised.&#x20;

Eingefügter Text(20261207-164659).txt



**Overall:** the architecture and governance direction is sound. The remaining issues concern precision, consistency and operational semantics.

## **2. Required corrections before approval**

### **C-1. Resolve the meaning of&#x20;**`--path`

Blocking

There is a direct semantic inconsistency between Sections 3.1 and 7.

Section 3.1 says:

> `--path` selects the package context; it does not select items.

Section 7 then introduces:

> Intended or changed paths (`--path`)

and says these paths are supplied from the approved plan's file list.

These are two different meanings:

- package path: identifies the PKS package or package context;
- task paths: identify files relevant to the engineering task.

They must not be represented by the same input without an explicit contract.

**Required change:** distinguish the inputs in the commission and require the ADR to specify their exact semantics.

For example:

| Input                | Meaning                                                 |
| -------------------- | ------------------------------------------------------- |
| Package reference    | Identifies the PKS package to be briefed                |
| Task target paths    | Identifies approved, planned paths relevant to the task |
| Actual changed paths | Records what was actually changed after the task        |
| Decision references  | Identifies governing decisions and plan references      |
| Task identity        | Identifies the task and its approved plan               |

Do not silently redefine the existing `--path` argument. If a new CLI field is required, the ADR must name and define it.

Also distinguish **planned paths** from **actual changed paths**. Actual changed paths are generally known after implementation and must not be used to select the briefing that was delivered before implementation.

### **C-2. Separate selection inputs from authority and measurement inputs**

Blocking

Section 7 begins with:

> Relevance may be determined only from structured inputs.

But its table includes:

- task authority records;
- needs logs;
- PKS package provenance;
- resolution commit;
- package-scope rule;
- EKS selection rule.

These inputs do not all serve the same purpose.

In particular, task authority records are included in the input table, while Section 5 says task authority travels with the task and never in the package. The draft does not explicitly state whether those authority records may influence the ranking of knowledge items.

The needs log presents a related problem: it is intended to provide an uncontaminated evaluation reference, not to guide the selector before the briefing.

**Required change:** classify inputs by purpose.

| Input category             | Permitted purpose                             |
| -------------------------- | --------------------------------------------- |
| Selection inputs           | Determine deterministic relevance and ranking |
| Authority-reporting inputs | Report the task's authority status and source |
| Measurement inputs         | Score delivered and counterfactual briefings  |
| Provenance inputs          | Identify the exact source and rule versions   |

Add explicit prohibitions:

- Task authority is not package knowledge and must not be interpreted as permission by the selector.
- Authority records are used for authority reporting, not implicitly treated as knowledge-selection criteria.
- The pre-briefing needs log is used for evaluation, not as a selector input.
- The selector cannot use post-task actual changes to reconstruct or improve the briefing retrospectively.

If the Principal intends task authority to influence relevance ranking, that requires an explicit design rationale and a clear separation from permission evaluation.

### **C-3. Resolve the mixed-record contradiction**

Blocking

Section 5.1 states that task authority never enters the package.

Section 5.2 then says that if a mixed record already sits in a package, the briefing gives it a disposition under Section 4 and marks it as unresolved.

This is not sufficiently precise.

A mixed record may contain both durable product knowledge and task authority. If EKS delivers its full content, the task-authority content is still being delivered as part of the package, even though the briefing says that it grants no permission.

The draft correctly prohibits EKS from splitting or rewriting such records. It must now specify the safe interim treatment.

**Required change:**

- PKS remains responsible for resolving and separating the mixed record through its own governed process.
- EKS does not split, rewrite or partially extract it.
- Until resolution, EKS must identify it as an unresolved mixed record.
- Its task-authority content must not be treated as package knowledge or as a selection criterion.
- The briefing must preserve critical-item visibility without accidentally delivering the mixed record's authority content as ordinary package knowledge.

The ADR must define a deterministic interim disposition for unresolved mixed records. An ID-only representation may be appropriate, but the draft must not silently decide this if it conflicts with the existing critical-item visibility requirements.

### **C-4. Make the&#x20;**`criticality_depends_on`**&#x20;fallback operationally complete**

Blocking

Section 4.3 correctly states that:

- criticality belongs to PKS;
- EKS reads the PKS value unchanged;
- conditional or unresolved criticality is treated as critical;
- EKS cannot reclassify criticality.

However, the draft also states that `criticality_depends_on` is a package-level field and that the ADR must map it to the affected items.

It then says that where mapping cannot be made deterministically, the affected items are treated as critical.

The problem is that, if the mapping is unknown, the affected items themselves may not be identifiable.

**Required change:** define the fail-safe case.

The ADR must specify a conservative superset of potentially affected items. If no deterministic superset can be established, the design must not silently classify any potentially affected item as non-critical or eligible for exclusion.

This is a fail-safe handling rule, not an EKS reclassification of PKS knowledge.

### **C-5. Correct the validation-arm versioning language**

Blocking

Section 9.3 says:

> Every other arm is counterfactual and scored offline against the same needs log, at the same resolution commit, under the same frozen rule versions.

This wording is ambiguous and potentially contradictory.

If the purpose is to compare the current whole-package briefing with a proposed task-conditioned selector, the arms cannot necessarily use the same selection-rule version. They are different rules.

What must remain constant is the comparison basis:

- the same task;
- the same needs log;
- the same package version;
- the same source snapshot;
- the same measurement definitions;
- the same relevant execution environment.

Each arm must use its own explicitly identified, frozen rule version.

**Required change:** state that every arm has an immutable rule identity, and that the compared arms differ only in the pre-specified mechanism being evaluated. The protocol must identify the delivered arm and the counterfactual arms.

Also distinguish:

- the pre-briefing needs log, which is the common evaluation reference;
- needs discovered after the briefing, which may have been prompted by the delivered briefing.

Those two categories must not be mixed into one ground-truth measurement set.

### **C-6. Strengthen the reproducibility contract**

Blocking

Section 6.3 proposes one resolution commit per briefing, captured by the tool. This is a good starting point.

However, the draft claims that a re-run at the same commit with the same inputs and rule versions reproduces the output.

That claim needs more precise provenance.

A Git commit identifying source documents is not, by itself, a complete identity for the execution that generated the briefing.

The design must also account for:

- the briefing tool's own code version;
- the repository identity, not only the path and commit;
- the package schema/version;
- relevant dependency and runtime versions;
- configuration affecting selection or rendering;
- deterministic tie-breaking and ordering.

Otherwise, the same source commit and rule version could produce different outputs after a tool or dependency change.

**Required change:** the ADR must define the complete reproducibility identity. At minimum, the briefing record should identify the source repository and commit, tool implementation version, package and rule versions, and relevant configuration.

There is also an operational question concerning dirty worktrees. Section 6.4 says uncommitted changes are reported, but does not say whether a briefing can still be generated from the older committed snapshot.

The ADR must distinguish a reproducible briefing based on the committed snapshot from a briefing that claims to reflect the current working tree. It must define the consequences of dirty cited inputs without turning EKS into an authority gate.

### **C-7. Resolve the recording-authority contradiction**

Blocking

This is an important governance inconsistency.

Section 13.2 says:

> Until the Principal decides Q-5, the design writes no repository file.

Section 16, step 2, says:

> The curator records the approved text verbatim.

But Q-5 is still awaiting the Principal's decision and includes the exact write boundary, repository obligations, administrative exceptions, branch and commit rules.

Recording Draft 5.1 is itself a repository write. The draft cannot simultaneously prohibit repository writes pending Q-5 and assume that the curator records the document before Q-5 is resolved.

**Required change:** make the sequence explicit.

Either:

1. The Principal separately authorises the narrow act of recording Draft 5.1, specifying the exact path and permitted operation, without granting broader G-3 write authority; or
2. Q-5 is resolved before the recording step.

The approval of the document's wording must not silently be interpreted as permission to stage, commit or push it.

The distinction between recording, staging, committing and pushing must remain explicit.

### **C-8. Separate authoring and reviewing roles more carefully**

The header says the fresh subagent is acting in the Principal Reviewer's role for this draft, while the draft itself is the output of that subagent's authorship.

This is potentially confusing because the governing authorship decision also preserves a fresh-session review step.

The authoring authority may be valid, and its limitations are disclosed. But authorship is not review.

**Required change:** describe the fresh subagent as the commissioned Draft 5.1 author, not as the independent reviewer. Preserve the separate review step and disclose that a fresh context or a different session does not, by itself, establish institutional independence.

The full-report's traceability and decision-fidelity matrices must likewise remain labelled as author self-assessment until independently checked.

## **3. Additional improvements I recommend**

These are important design clarifications, but they do not require changing the Principal's selected options.

### **3.1 Make input provenance more explicit**

Section 7 is a good start. The next design should give each input:

- a stable identifier;
- its owner;
- its authoritative source;
- its version identity;
- its purpose;
- its timing;
- its failure behaviour.

This will make it easier to distinguish missing knowledge from missing task authority, and missing source data from selector failure.

### **3.2 Do not overstate what six tasks demonstrate**

The arithmetic in Section 9.7 is correct for the stated exact sign-test examples.

But six tasks are only the minimum at which a two-sided 5% sign test can reach that threshold when all six untied observations point in the same direction. It does not mean that six tasks provide generally adequate statistical power.

The draft already says that the results cannot be generalised beyond the observed tasks. I recommend retaining that qualification prominently in the eventual protocol and report.

### **3.3 Keep the Membership feasibility assessment realistic**

The draft correctly records that MEM-12 M-1 remains gated until S-5 Steps 5–9 are completed and accepted.

Therefore, the design must not assume that six Membership validation tasks will become available quickly. The feasibility assessment should identify actual candidate tasks, their authority states and the dependencies that must be satisfied.

If the realistic sample is unavailable, the correct outcome is descriptive evidence and an explicit limitation—not artificially broadening the sample or splitting work into nominally independent tasks.

### **3.4 Clarify the acceptance matrix**

The full-report matrix uses labels such as "Closed in text; OPEN for the Principal."

That is understandable, but it risks conflating two different things:

- whether the commission text adequately addresses a review correction;
- whether the Principal has made the decision that the correction requires.

I recommend three explicit states:

1. **Textually addressed** — the commission contains the required rule or safeguard.
2. **Principal decision outstanding** — the required choice or authority act has not occurred.
3. **Not addressed / requires revision** — the commission still has a substantive defect.

This would make the traceability matrix more useful to future reviewers.

## **4. Review of the full-report document**

The second attachment is useful as a supporting dossier. It gives the reader:

- the full proposed commission;
- the C-1–C-16 traceability matrix;
- the decision-fidelity matrix;
- the open-question register;
- the change summary.

However, it should not be treated as proof that Draft 5.1 has passed independent review.

My specific concern is the self-assessment that marks several corrections "Closed" even where the text still has the issues described above. For example, C-1, C-2, C-6 and C-11 need the additional precision identified in this review.

I recommend retaining the report, but updating its matrix after Draft 5.2 is prepared. It should not be used to claim that all C-1–C-16 requirements have been independently satisfied.&#x20;

Eingefügter Text (2)(20261207-164712).txt



## **5. Final decision**

## **RETURN FOR REVISION — Draft 5.2 required**

Draft 5.1 is not approved for recording in its current form.

The required revisions are limited to the identified defects. The six Principal decisions, their clarifications, the ownership boundaries and the open-question register must be preserved.

**No new Principal decision is made by this review.**

The eight required corrections are:

| Ref. | Required correction                                                            |
| ---- | ------------------------------------------------------------------------------ |
| C-1  | Separate package path, task target paths and actual changed paths              |
| C-2  | Separate selector inputs, authority-reporting inputs and measurement inputs    |
| C-3  | Resolve the interim treatment of mixed records                                 |
| C-4  | Define the conservative fallback for unmappable conditional criticality        |
| C-5  | Correct the validation-arm rule-version comparison                             |
| C-6  | Complete the reproducibility identity and dirty-worktree behaviour             |
| C-7  | Resolve the conflict between Q-5 write restrictions and the recording sequence |
| C-8  | Separate the commissioned author from the independent reviewer                 |

**What must not change in Draft 5.2:**

- "Task-ranked, nothing dropped".
- "Three categories".
- "Path cited; hash pinned by tool".
- "Reviewed Membership package".
- The selected measurement direction.
- The separation of PKS, EKS and task authority.
- The prohibition on implementation, code and tests before the required ADR acceptance.
- The separate Principal authority acts.
- The open status of Q-1 to Q-7 and DQ-8.

No implementation, test, package curation, DEC-1 change, Session A charter amendment or repository write authority is granted by this review.

## **6. Recommended next step**

Have the Draft 5.1 author prepare **Draft 5.2**, applying only the eight required corrections. The author should also update the traceability matrix to distinguish textual completion from outstanding Principal decisions.

Then submit Draft 5.2 for a focused review. The reviewer should inspect the actual revised sections, not merely accept the author's updated matrix.

**My architectural judgement:** G-3 is worth continuing. The central PKS → EKS → task → evidence → evaluation model is sound. We should now be particularly careful not to introduce ambiguity in the selection inputs, authority boundaries or experimental comparison. Those are the parts that determine whether the eventual EKS mechanism is trustworthy and whether its results can be defended.
<!-- END ORIGINAL TEXT Draft 5.1 -->

---

## Review of Draft 5.2 (relayed 2026-12-07T17:15:49 UTC)

<!-- BEGIN ORIGINAL TEXT Draft 5.2 sha256=5e6859e3bdcbf79306171116c47ab4d73014d7dfe0deae89a78cffe62e518066 -->
# **Principal DDD Architect review — G-3 Draft 5.2**



RETURN FOR REVISION

**Verdict: Draft 5.2 is not yet approved for recording. A focused Draft 5.3 is required.**



I have read the complete `draft52.md` and the accompanying `full-report.md`, including the revised sections and the author's matrices. The matrices are useful navigation and traceability aids, but—as correctly disclosed—they are self-assessments, not independent evidence of correctness.&#x20;

Eingefügter Text(20261207-171307).txt

Eingefügter Text (2)(20261207-171320).txt



This is a substantial improvement over Draft 5.1. The commission now has a much clearer separation of package scope, task-conditioned selection, task authority, measurement and provenance. The author has also preserved the Principal's selected options and open decisions. I do **not** recommend another broad rewrite.

I found three remaining points that should be corrected before recording.

## **Required changes**

### **C-1 — Separate current&#x20;**`--path`**&#x20;semantics from the proposed planned-path input**

**Relevant sections:** §3.1, §7.2 IN-04, §7.3.

The correction to the CLI description is now right:

- `--package` identifies the package file.
- `--path` accepts repository paths used to resolve the bounded context.
- `--path` does not itself select knowledge items.
- `--ref` is the correct flag name.
- Actual changed paths are distinguished from planned paths.

However, IN-04 still combines two concepts:

1. The **current CLI input** `--path`, whose established purpose is bounded-context resolution.
2. The **proposed planned target paths**, sourced from an approved plan and potentially used for item relevance under a future ADR.

The current implementation accepting a path does not, by itself, establish that the path was copied from an approved plan. That is a proposed provenance rule, not a fact about the current CLI.

**Required correction:** Make the distinction explicit in the input register. If the design intends to use the same path values for both purposes, state that as a proposed contract and specify how their provenance is established. If item relevance needs a distinct input, identify it as a new field for the ADR.

Do not imply that the current `--path` implementation already enforces approved-plan provenance.

### **C-6 — Close the dirty-tool reproducibility gap**

**Relevant sections:** §6.4 and §6.5.

The execution identity is much stronger now. It correctly recognises that a source commit alone does not identify the runtime, dependencies, configuration or an uncommitted tool tree.

There is, however, one remaining ambiguity:

- The tool reads source content from the pinned Git commit.
- The tool itself may nevertheless be executing from an uncommitted working-tree version.
- The draft requires the tool's dirty state to be reported, but does not state clearly whether a briefing produced by that dirty tool may be described as reproducible.

Recording only that the tool was dirty does not reproduce the exact code that executed.

**Required correction:** State explicitly that a briefing produced by a dirty or otherwise unidentified tool implementation cannot be claimed as reproducible from the pinned commit alone. The ADR may decide whether to reject such a run for validation, capture and identify the exact executed tool state, or permit a non-reproducible diagnostic run. The commission should not decide that technical choice prematurely.

This does not require the commission to prescribe a particular runtime or dependency-locking solution. Those remain ADR decisions.

### **C-5 — Make the scope of the validation arms explicit**

**Relevant sections:** §9.3 and §9.5.

The revised validation design correctly says that each arm has its own immutable rule identity, while the task, needs log, package version, source snapshot, measurement definitions and relevant environment are held constant.

One distinction needs to be made explicit: **the arms in §9.3 are EKS briefing-selection arms**, not package-scope variants.

That matters because §9.5 separately discusses package-scope effects and possible S1-a/S1-b variants. A package-scope variant would not hold the package version constant. The current text can be read as applying the same held-constant rule to both kinds of comparison.

**Required correction:** State that §9.3's arms compare EKS selection mechanisms against the same package version. Package-scope effects remain the separate descriptive analysis in §9.5. Any hypothetical package variant is not an executable validation arm unless separately authorised by PKS.

This preserves the intended separation of the two effects and avoids an ambiguity in the measurement design.

## **Assessment of the eight corrections**

| Correction                               | My assessment                                                                                                                                             |
| ---------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------- |
| C-1 — `--path` and input distinctions    | **Partially addressed.** Correct CLI facts; IN-04 needs the distinction above.                                                                            |
| C-2 — Input purposes and prohibited uses | Addressed.                                                                                                                                                |
| C-3 — Mixed records                      | Addressed. PKS owns resolution; EKS does not split or rewrite records; critical visibility is retained.                                                   |
| C-4 — `criticality_depends_on`           | Addressed. The conservative-superset and unbounded-condition fallback are appropriate.                                                                    |
| C-5 — Validation arms                    | **Partially addressed.** The held-constant design is sound; clarify that the arms are selection arms.                                                     |
| C-6 — Reproducibility                    | **Partially addressed.** The execution identity is well specified as an ADR requirement; dirty tool execution needs an explicit reproducibility boundary. |
| C-7 — Recording and Q-5                  | Addressed. Recording requires its own narrow, explicit act; wording approval does not grant write or commit authority.                                    |
| C-8 — Author versus reviewer             | Addressed. The author is no longer presented as the Principal Reviewer; self-assessment and independence limitations are disclosed.                       |

## **The four recommendations**

All four are addressed in substance:

1. **Input provenance:** IN-01 to IN-16 give stable identifiers, ownership, source, version, purpose, timing and failure behaviour. The C-1 clarification is still needed.
2. **Statistical restraint:** §9.7 correctly explains that six is only the minimum at which the specified exact two-sided sign test could reach significance, not an adequate-power sample size.
3. **Membership feasibility:** §10.3–§10.6 distinguish actual authority from future possibilities, prohibit artificial task splitting and avoid promising six tasks. The text correctly records D-510 and the D-491 gate as facts at the cited repository state.
4. **Three-state matrices:** the author now distinguishes textually addressed, Principal decision outstanding, and not addressed/requires revision. This is the right approach.

## **What I would preserve unchanged**

I recommend that Draft 5.3 retain the following without reopening them:

- The six selected Principal decisions and their clarifications.
- The separation of PKS package scope, EKS selection and task authority.
- The ADR-first rule: no revised-contract test or code before ADR acceptance.
- The four dispositions and the requirement that no critical item be excluded.
- The mixed-record treatment and the return-to-Principal safeguard.
- The source-identity principle: authors cite canonical paths; the tool pins the commit.
- The separation of pre-briefing and post-briefing needs.
- The prohibition on retrospective replay and post-hoc tuning.
- The realistic Membership feasibility limitation.
- Q-1 to Q-7 and DQ-8 remaining open.
- The separate authority acts for recording, design execution, ADR acceptance, protocol acceptance, adoption and implementation.

The commission must continue to be a design commission, not an implementation authorisation.

## **Instruction for the author**

Return Draft 5.2 to the same author for a narrowly scoped Draft 5.3. Ask the author to:

1. Correct the three points above.
2. Update the C-1–C-8 traceability matrix with the actual textual changes and the appropriate three-state classifications.
3. Preserve the existing decisions, exclusions and open questions.
4. Label all matrices as author self-assessments.
5. Return the complete draft and full report for review.

No additional design work, ADR drafting, implementation, repository recording or authority decision is implied by this review.

## **Overall progress**

The commission is now close to being recordable. The remaining issues are precision in the input contract and two boundaries in the reproducibility and measurement design—not a failure of the overall architecture.

**Current G-3 sequence remains:**

1. Draft 5.3 and focused review.
2. Principal approval of wording.
3. A separate recording act naming the exact path and permitted operations.
4. Principal decisions on Q-1 to Q-7 and DQ-8.
5. Separate acceptance of the commission and authorisation of design execution.
6. ADR first, then the validation protocol and Membership package pilot under their own gates.

**I am not authorising recording and am not selecting a repository path at this stage.** Q-5 and Q-7 remain open, and approving wording would not resolve them.
<!-- END ORIGINAL TEXT Draft 5.2 -->

---

## Review of Draft 5.3 (relayed 2026-12-08T13:54:55 UTC)

<!-- BEGIN ORIGINAL TEXT Draft 5.3 sha256=4538eb9931df869d7c66c42ff90ccad41ae2d196a67e44164b2ccbb90a1fb850 -->
Principal DDD Architect review — EKS-118 G-3 Draft 5.3

RETURN FOR REVISION
 Draft 5.3 is not yet approved for recording. Draft 5.4 is required.
Draft 5.3 is a substantial improvement. The three corrections requested after Draft 5.2 have been incorporated in the right places, and the overall architecture and authority boundaries are now much clearer. I do not recommend another broad rewrite.

However, my review found three remaining issues in the input and authority contracts that should be resolved before the commission is recorded. There is also one smaller clarity improvement.

The review covers the complete Draft 5.3 and the accompanying full report. The full report repeats the draft and adds traceability, decision-fidelity, open-question and change-summary matrices. Those matrices are explicitly the author's self-assessment, not independent evidence that the requirements have been met. 
Eingefügter Text(20261208-134249).txt
 Eingefügter Text (2)(20261208-134305).txt

1. Assessment of the three corrections requested for Draft 5.3
Previous correction    My assessment
C-1 — --path versus planned target paths    Addressed
C-6 — dirty or unidentified tool reproducibility    Addressed
C-5 — validation-arm scope    Addressed

C-1: The distinction between current --path behaviour and proposed planned target paths is now explicit. IN-04a correctly describes the existing bounded-context resolution contract; IN-04b describes a future proposed relevance input. The draft no longer claims that current --path enforces approved-plan provenance.

C-6: The distinction between a pinned source snapshot and the actual tool implementation is now correctly made. In particular, a dirty or unidentified tool cannot claim reproducibility from the source commit alone. The ADR is allowed to decide how such runs are handled without this commission prematurely prescribing dependency locking.

C-5: The validation arms are correctly restricted to EKS briefing-selection mechanisms using the same package version. Package-scope variants are not treated as executable validation arms without separate PKS authority.

These three corrections can be retained.
2. Required corrections for Draft 5.4
C-1 — IN-10 is incorrectly described as actual changed paths
Location: §7.3, especially the bullet beginning "Post-task actual changes".

The input register defines:
- IN-10 = post-briefing needs.
- IN-11 = actual changed paths.
But §7.3 currently says:
Post-task actual changes (IN-10, IN-11) ...

That is incorrect terminology and an important distinction in this measurement design.

Post-briefing needs and actual changed paths are different kinds of evidence:
- Post-briefing needs may be knowledge needs discovered through exposure to the briefing. They belong to measurement and are governed by §9.4.
- Actual changed paths are implementation evidence obtained after the task. They must not be used to reconstruct or tune the briefing that preceded implementation.
Required change: Correct §7.3 so that it separately identifies IN-10 and IN-11, preserving their different meanings and measurement roles.

It must remain explicit that neither is a selector input and neither may be used to retrospectively reconstruct or tune a briefing.
C-2 — Unproven planned target paths must not influence selection
Location: §7.1, §7.2 IN-04b and §7.3.

The draft correctly says that IN-04b must originate from the approved plan and that the ADR must define how that provenance is established.

But its failure behaviour currently says that a path not found in the plan's file list, or whose provenance cannot be established, is reported as unsourced.

That is not quite enough.

If an operator supplies a path that cannot be verified against the approved plan, the design must not leave open the possibility that the path is nevertheless used as a relevance signal.

This matters because the proposed selection mechanism is supposed to be deterministic and based on structured, governed inputs—not operator-selected paths that happen to look relevant.

Required change:
- An IN-04b path whose approved-plan provenance cannot be established must not be used as a planned-target-path relevance input.
- It must be reported as unsourced or invalid, with the reason.
- It may still be supplied as an IN-04a path for the existing bounded-context resolution purpose, if it satisfies that contract. That does not grant it relevance-selection status.
- The ADR must preserve this distinction if it chooses a dual use of the same path values.
Do not change the existing CLI contract in this draft. This is a clarification of the proposed future contract.
C-3 — Mixed records without a PKS marker remain an unresolved handling case
Location: §5.2, especially the four EKS handling rules.

The draft has correctly established that:
- PKS owns package scope.
- EKS cannot split, rewrite or partially extract a mixed record.
- EKS must not treat task authority as package knowledge.
- A critical mixed record must remain visible by identifier.
- PKS must resolve the defect through a governed act.
However, §5.2 also says that mixed-record identification depends on a structured marker supplied by PKS. Where no marker exists, EKS reports that mixed-record status is not determinable and does not guess.

That is a sound rule against EKS inventing classifications. But the draft does not fully specify the consequence of this case:

If the marker is absent, how does the briefing avoid treating potentially mixed authority content as ordinary package knowledge?

EKS cannot identify the authority content without the marker. It also cannot assume that every unmarked item is safe.

Required change:

Make the distinction explicit between:
1. a record positively identified by a PKS marker as mixed and unresolved; and
2. a record whose mixed-record status cannot be determined because the marker is absent.
For the second case, EKS must report the classification gap and return it to PKS for resolution. The ADR must define a deterministic interim treatment that does not silently claim the record is clean or infer its authority content.

Do not invent a new EKS classification or let EKS resolve the package defect. If the required treatment conflicts with critical-item visibility or the Principal's selected decisions, it must return to the Principal.

This is a design gap, not a reason to redesign the three-category authority model.
3. Additional clarity recommendation
Primary purpose versus secondary provenance
Location: §7.1 and §7.2.

§7.1 says every input has exactly one primary purpose, while allowing an input to be recorded for provenance as well. That distinction is good.

However, the register has entries such as:
- IN-01: S (candidate set), P
- IN-06: P, A
- IN-15: P (and S for the delivered arm)
The register does not consistently distinguish the primary purpose from a secondary recording/provenance role.

I recommend that Draft 5.4 label the table's purpose information explicitly as primary purpose and secondary recording purpose, or otherwise state the distinction unambiguously.

This is a clarity recommendation, not a reason to reopen the purpose classification itself.
4. What must remain unchanged
The next revision must be narrowly scoped. Preserve:
- The six selected Principal decisions and their clarifications.
- The separation of PKS package scope, EKS briefing selection and task authority.
- The ADR-first requirement before revised-contract tests or code.
- Four dispositions for every package item.
- No exclusion of critical items.
- PKS ownership of criticality and the criticality_depends_on fail-safe.
- The mixed-record ownership and return-to-Principal safeguards.
- The source identity and tool-pinned commit proposal.
- The distinction between pre-briefing and post-briefing needs.
- The one-package-version EKS selection-arm comparison.
- No retrospective replay, post-hoc tuning or artificial task splitting.
- The realistic Membership feasibility limitation.
- Q-1 to Q-7 and DQ-8 remaining open.
- Separate authority for recording, design execution, ADR acceptance, protocol acceptance, adoption and implementation.
The current Membership sequence must also remain as stated: D-510 authorises slice 5.6 only; it does not authorise S-5 Steps 6–9 or MEM-12 M-1. The draft's own start-of-design re-verification requirement remains necessary because these facts can change.
5. Overall architecture assessment
The central design separation is now sound:
PKS — authoritative product knowledge

Owns package content, scope, classification and durable accepted product decisions.


EKS — deterministic task-conditioned selection

Selects and ranks package knowledge under a governed contract, preserves critical-item visibility and reports authority gaps without granting or denying permission.


Engineering task and measurement

Executes under its own authority, records needs before and after briefing separately, and evaluates the result under a pre-accepted protocol.


Principal authority remains outside the selector.

The design does not transfer product, package, task or implementation authority to EKS.

This is the right architectural direction. It avoids turning the knowledge-selection mechanism into an authority engine, and it keeps the PKS/EKS boundary meaningful.

The measurement design is also appropriately cautious: six tasks are only the minimum at which the specified exact two-sided sign test could reach the 5% threshold, not evidence of adequate statistical power. The current Membership sequence does not provide six available tasks. The design must be willing to remain descriptive rather than manufacture a sample.

My conclusion: Draft 5.3 is close to recordable, but the three corrections above should be made first. I do not see a need to reopen the wider commission.

6. Prompt instructions for the EKS engineer — Draft 5.4
The following is the instruction I recommend sending to the same commissioned author through the EKS curator.
EKS-118 G-3 — Commission to prepare Draft 5.4
You are the commissioned author of Drafts 5.1, 5.2 and 5.3. You are being asked to prepare Draft 5.4 in response to the Principal DDD Architect's focused review of Draft 5.3.
1. Authoritative inputs
Use:
1. The complete Draft 5.3 file.
2. Its accompanying full report.
3. The Principal DDD Architect's review of Draft 5.3, including the three required corrections and one clarity recommendation.
The Principal's existing decision record and all previously selected options remain authoritative. Do not reinterpret or replace them.
2. Required changes
Make only the following focused changes.
C-1 — Correct the IN-10 / IN-11 distinction
Location: §7.3.
- IN-10 means post-briefing needs.
- IN-11 means actual changed paths.
- Do not call both of them actual changed paths.
- Keep both outside the selector.
- Make clear that post-briefing needs remain measurement evidence under §9.4, while actual changed paths are post-implementation evidence.
- Neither may be used to reconstruct, tune or retrospectively improve the briefing delivered for the task or any arm scored for that task.
C-2 — Define the failure behaviour for unproven IN-04b paths
Locations: §7.1, §7.2 IN-04b and §7.3, as needed.
- A planned target path whose approved-plan provenance cannot be established must not be used as an item-relevance or ranking input.
- Report it as unsourced or invalid, with the reason.
- Preserve the existing IN-04a contract: a path may still be used for bounded-context resolution if it satisfies the current CLI contract.
- Such use does not make it an approved planned target path or grant it relevance-selection status.
- The ADR may choose a dual use of path values or a distinct new field, but must preserve the provenance requirement and failure behaviour.
- Do not redefine the current CLI or implement the proposed behaviour.
C-3 — Close the unmarked mixed-record handling gap
Location: §5.2.

Distinguish:
1. a record positively identified as mixed by a structured PKS marker; and
2. a record whose mixed-record status cannot be determined because the marker is absent.
For the second case:
- EKS must report the classification gap.
- EKS must not guess or invent a classification.
- The gap must be returned to PKS for governed resolution.
- The ADR must define a deterministic interim treatment. It must not silently treat an unmarked record as proven clean or infer authority content.
- Preserve critical-item visibility and the existing return-to-Principal rule.
- If the required treatment conflicts with a selected Principal decision, stop the affected design work and return the conflict to the Principal.
Do not give EKS authority to classify, split, rewrite or resolve PKS records.
3. Clarity recommendation
Clarify §7.1 and §7.2 so the input register distinguishes:
- one primary purpose for each input; and
- any secondary recording or provenance purpose.
Do not change the underlying purpose model or use this clarification to introduce additional selector inputs.
4. Preserve all existing decisions and boundaries
Do not change:
- the six selected Principal decisions and their clarifications;
- the PKS / EKS / task-authority separation;
- ADR first, before any revised-contract test or code;
- the four dispositions and the prohibition on excluding critical items;
- PKS ownership of criticality;
- the source-identity model and tool-pinned commit proposal;
- the validation-arm scope and held-constant conditions;
- the separation of pre-briefing and post-briefing needs;
- the one-primary-inferential-outcome rule;
- the six-task statistical caveat;
- the Membership feasibility limitation and Session A boundary;
- the current D-510 state and its authority limits;
- Q-1 to Q-7 and DQ-8 as open Principal decisions;
- the separate authority acts for recording, design execution, ADR acceptance, protocol acceptance, adoption and implementation.
Do not settle any open Principal question.
5. No expanded authority
This commission authorises only preparation of Draft 5.4 for review.

It does not authorise:
- recording or saving Draft 5.4 into the repository;
- staging, committing or pushing;
- G-3 design execution;
- ADR drafting or acceptance;
- code, tests or implementation;
- package curation or package changes;
- DEC-1 changes;
- Session A charter amendments;
- validation tasks or retrospective replay.
Return the complete draft and its full report for Principal DDD Architect review. Do not assume approval.
6. Required handback
Return:
1. The complete Draft 5.4.
2. The complete full report.
3. An updated C-1–C-8 and recommendations traceability matrix, explicitly labelled as author self-assessment.
4. A change summary identifying the exact sections and paragraphs changed.
5. Confirmation that no Principal decision, authority boundary or exclusion was changed.
6. A list of any unresolved ambiguity you could not safely resolve without a Principal decision.
Do not claim independent review or acceptance of your own work.




7. Process and next gate
- Draft 5.4 returns to me for focused review.
- If it passes, I will issue a separate recording instruction. This review does not authorise recording, staging or committing, and does not select a repository path.
- Only after the wording is accepted and the recording act is separately authorised should the curator save it verbatim and perform the factual check.
- Q-1 to Q-7 and DQ-8 remain for the Principal.
- G-3 design execution remains unauthorised. If later authorised, the ADR is the first design deliverable.
- Session A continues independently with slice 5.6 under D-510. EFEF, PBDIGIT-441 and PBDIGIT-442 remain parked.
Scratchpad note: I have completed the review using the two uploaded copies. Since the files are in a temporary scratchpad and Draft 5.3 is dated 7 December, retain a durable copy of the reviewed draft and report before any reboot or cleanup. No repository action has been taken or authorised here.
<!-- END ORIGINAL TEXT Draft 5.3 -->

---

## Review of Draft 5.4 (relayed 2026-12-08T14:11:16 UTC)

<!-- BEGIN ORIGINAL TEXT Draft 5.4 sha256=cda89a11421442745ae8c8efdaa6dc76fdced1deeec932f15db5780b00ec33ac -->
I reviewed Draft 5.4 against the previous review, the full draft and the author's report.

## **1. Review verdict**



RETURN FOR REVISION

**Draft 5.4 is not yet approved for recording.**



The author has addressed all three corrections from the Draft 5.3 review and the input-purpose clarification. The draft is substantially improved. I found **one remaining substantive gap** in §5.2.

### **Corrections confirmed**

| Previous finding                                       | Assessment                                                                                                                                                                 |
| ------------------------------------------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| C-1 — IN-10 and IN-11 were conflated                   | **Addressed.** Post-briefing needs are measurement evidence; actual changed paths are post-implementation evidence. Neither can select or retrospectively tune a briefing. |
| C-2 — unproven IN-04b paths could influence ranking    | **Addressed.** They cannot be used for relevance or ranking without approved-plan provenance. Their existing IN-04a context-resolution use remains distinct.               |
| C-3 — unmarked mixed records had no explicit treatment | **Partially addressed.** The classification gap is recognised, but the restrictions on using the record itself are not complete.                                           |
| Primary versus secondary input purposes                | **Addressed.** The register now distinguishes one primary purpose from secondary provenance recording.                                                                     |

The changes are present in the draft's §§5.2 and 7.1–7.3.&#x20;

Eingefügter Text (2)(20261208-140320).txt



## **2. Required correction for Draft 5.5**

**C-1 — §5.2, Case 2: unmarked record whose mixed status cannot be determined.**

The draft now correctly says that EKS must:

- report the classification gap;
- neither guess nor treat the record as proven clean;
- return the gap to PKS;
- not infer authority content from the record's text;
- preserve critical-item visibility.

However, it does not explicitly prohibit using the unmarked record as package knowledge or as a relevance/ranking input while its classification remains unresolved.

That is important because §4.2 allows several dispositions, including full content and selected reference. The phrase that the record keeps the disposition required by §4 does not, by itself, prevent an unresolved record from being delivered as ordinary knowledge.

**Proposed exact addition to Case 2, after its existing numbered list:**

**Restriction pending PKS classification.** Until PKS supplies a governed classification, EKS must not treat the record or its content as established package knowledge, and must not use it as a relevance or ranking input. EKS must not deliver its text as ordinary package knowledge while its status remains undetermined. The record's identifier and classification-gap flag remain visible; a critical record remains visible at least by identifier and is never excluded. The ADR defines the deterministic interim disposition. If adequate visibility of a task-relevant critical record cannot be preserved without delivering potentially authority-bearing content, the affected work stops and returns to the Principal.

This does not transfer classification authority to EKS. PKS still owns resolution. It also preserves the existing return-to-Principal rule.

The ADR can then specify the operational disposition without silently assuming that an unmarked record is clean.

## **3. Minor editorial and factual points**

These do not require another full revision, but should be corrected or noted:

1. **Date in the header:** Draft 5.4 says `2026-12-07`, although the revision was prepared on 2026-12-08. Update the date.
2. **Repository snapshot in §13.1:** the branch and worktree figures are explicitly stated as facts at `e5752ae83`. That is acceptable as a historical snapshot, but the design must not treat the figures as current. Recheck them before any repository operation.
3. **Membership sequence:** the update to D-519 is correctly reflected in the draft's stated snapshot. D-520 is the next free decision number according to the supplied report. This must be reverified when design work actually begins.

## **4. What remains sound**

I would preserve the rest of Draft 5.4 without broad rewriting:

- The six Principal decisions and their clarifications.
- The separation of PKS package scope, EKS selection and task authority.
- ADR acceptance before tests or code.
- Four dispositions and the prohibition on excluding critical items.
- PKS ownership of criticality and the `criticality_depends_on` fail-safe.
- Tool-pinned source identity and the execution-identity requirements.
- The separation of pre-briefing needs, post-briefing needs and actual changed paths.
- Same-package-version EKS selection arms and descriptive package-scope analysis.
- The statistical caveat: six is only a minimum threshold, not adequate power.
- No retrospective replay, artificial task splitting or post-hoc tuning.
- The Membership feasibility and Session A boundaries.
- All open questions Q-1–Q-7 and DQ-8.
- Separate approval, recording, design authorisation, ADR acceptance and implementation authority.

The full report's matrices are useful as the author's self-assessment, but they are not independent review evidence.

## **5. Who should act now?**

**The same commissioned author should prepare Draft 5.5.** The Principal's instruction to continue with the same author for Draft 5.4 is clear; this next revision should remain with that author.

The commission should be narrow:

- Correct the Case 2 gap in §5.2.
- Correct the header date.
- Preserve all other accepted corrections, decisions, exclusions and open questions.
- Return the complete Draft 5.5 and full report.
- Do not record, stage, commit, push, implement or begin design execution.

After I review Draft 5.5, you can decide whether to approve its wording. If approved, you must still issue a separate recording instruction specifying the repository path and permitted operations. **No recording or design execution is authorised by this review.**

## **6. Your copy command**

There is a shell detail worth correcting. In your command you used:

```
\~/eks-g3-drafts
```

The backslash prevents shell tilde expansion. Use `$HOME` instead.

Also, no output from `cp` normally means it did not print a message; it does not prove that the copy succeeded. The earlier transcript records a permission denial from the shared project settings, so verify the result rather than assuming success.

Use these checks in the terminal:

```
D='/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/790b3451-7d53-44a8-9523-d84b8a3d8255/scratchpad'
K="$HOME/eks-g3-drafts"

printf 'Destination: %s\n' "$K"
ls -ld "$K" "$D/draft54"
find "$K" -maxdepth 3 -type f -name '*.md' -print 2>/dev/null
```

If the destination exists and the files are listed, the copy is present. If not, and the permission system blocks the copy again, use a destination permitted by your project settings. Do not try to bypass that restriction.

**My recommendation:** do not spend another revision reopening the whole commission. Draft 5.4 is close. Resolve the one remaining mixed-record ambiguity, then conduct the final focused review.
<!-- END ORIGINAL TEXT Draft 5.4 -->

---

## Review of Draft 5.5 (relayed 2026-12-08T20:24:25 UTC)

<!-- BEGIN ORIGINAL TEXT Draft 5.5 sha256=35cd1a0b2f2a68f8cecde17afc6945b94426b4e0a61b1b0f9310ddb36f090b32 -->
# **Principal review — EKS-118 G-3 Draft 5.5**

RETURN FOR REVISION

Draft 5.5 · 8 December 2026

**My assessment: the EKS engineer has addressed the main defect I identified in Draft 5.4. However, Draft 5.5 is not yet ready for recording.** I found two substantive consistency problems and one important measurement-design ambiguity that should be corrected before you approve the commission.

I reviewed the complete Draft 5.5, its full author report and the reported change summary. The author's self-assessment is useful evidence of what they intended to change, but it is not an independent review.&#x20;

Eingefügter Text(20261208-200950).txt

Eingefügter Text (2)(20261208-201003).txt



## **1. What the engineer did well**

### **A. The previous critical correction is properly addressed**

The new paragraph in §5.2, Case 2, is the right correction.

An unmarked record whose mixed-record status is unknown must not be:

- treated as established PKS knowledge;
- used as a relevance or ranking input;
- delivered as ordinary package knowledge.

Its identifier and classification-gap flag remain visible. If a task-relevant critical record cannot be shown safely, the affected work stops and returns to the Principal.

The corresponding change in §4.2 also removes the old wording that could have allowed the record to receive unrestricted full-content treatment. This is a genuine improvement, not merely a wording change.&#x20;

Eingefügter Text(20261208-200950).txt



### **B. The other previous corrections are preserved**

The draft now clearly distinguishes:

- current `--path` behaviour from proposed planned-target-path behaviour;
- post-briefing needs (IN-10) from actual changed paths (IN-11);
- primary input purpose from secondary provenance recording;
- package scope from task-conditioned briefing selection;
- source commit identity from the complete execution identity.

It also correctly states that a dirty or unidentified tool implementation cannot be called reproducible merely because the source commit is pinned.

### **C. The authority boundaries are strong**

The draft repeatedly preserves the distinction between:

1. PKS authority over package content and scope;
2. EKS authority over briefing selection;
3. task authority over permission and execution conditions;
4. the Principal's authority over approval and implementation.

It also correctly keeps the ADR ahead of tests and code. Recording the commission, accepting the ADR, adopting the design and authorising implementation are separate acts.

**This is important progress.** The document is now much more disciplined about preventing a knowledge-selection mechanism from accidentally becoming an authority or permission mechanism.

## **2. Remaining corrections**

### **C-1 — Case 1 mixed records are not protected as completely as Case 2**

This is the most important remaining issue.

In §5.2, Case 1, the draft says a positively identified mixed record:

- is not treated as package knowledge in respect of its authority content;
- is not used as a selection or ranking criterion;
- remains visible by identifier;
- does not have its authority content delivered as ordinary package knowledge.

But there is a gap.

The draft defines a mixed record as one record containing both durable product knowledge and task authority. It also says EKS cannot split, rewrite or partially extract it.

Consequently, **how can EKS deliver the non-authority part of that record without partially extracting it?**

The draft does not explicitly prohibit delivery of the entire mixed record's text. Nor does it explicitly apply the same restriction against text delivery that it now applies to unmarked records in Case 2.

This creates an asymmetry:

| Situation                        | Current protection                                             |
| -------------------------------- | -------------------------------------------------------------- |
| Marker identifies mixed record   | Authority content must not be delivered as ordinary knowledge  |
| Marker is absent; status unknown | Entire record text must not be delivered as ordinary knowledge |

The positively identified mixed record should not receive weaker protection than the unclassified record.

**Required correction:** explicitly state that, until PKS resolves a positively identified mixed record, EKS must not deliver the record's text as ordinary package knowledge or use it for ranking. Keep its identifier and mixed-record flag visible. The ADR may define the deterministic interim disposition, subject to the Principal's return rule.

The existing Case 1 candidate of "ID only, flagged" is a sensible starting point, but it should not be left as an optional possibility that permits full-text delivery.

### **C-2 — The input-purpose model contradicts the IN-06 register entry**

§7.1 says:

> Every input has exactly one primary purpose, and may in addition carry a secondary recording (provenance) purpose.

That is a clear and useful rule.

But IN-06 says:

> primary P (identity of the task record); also feeds A (locating the task's authority); not a selection input.

This gives IN-06 two purposes: provenance and authority reporting.

The stated model permits a secondary provenance purpose, not a secondary authority-reporting purpose. Therefore, the register does not conform to its own purpose rules.

This matters because the purpose register is supposed to prevent inputs from quietly crossing boundaries.

**Required correction:** either:

- revise the purpose model to permit explicitly declared secondary purposes, with restrictions on which combinations are valid; or
- separate the task identity/provenance input from the authority-reporting lookup input.

I favour the second approach. It is easier to audit and preserves the strict separation between provenance and authority reporting.

The engineer should also check the other rows against the revised rule rather than fixing IN-06 in isolation.

### **C-3 — The validation protocol needs one explicitly identified primary comparison**

§9.2 requires one primary paired directional outcome per task. §9.3 permits a delivered arm and counterfactual arms, potentially more than one.

The problem is that the draft does not explicitly require the protocol to identify **which single arm-to-arm comparison produces the primary outcome**.

For example, suppose the validation design has:

- the current whole-package briefing as baseline;
- a task-ranked briefing as the proposed mechanism;
- a second task-ranked variant.

Which comparison supplies the one sign-test outcome for each task?

Without a pre-specified primary contrast, the evaluator could select the most favourable comparison after observing results. That would undermine the stated protection against post-hoc tuning and multiple testing.

**Required correction:** require the protocol to name one primary paired contrast before the first validation task, including its baseline arm, comparison arm and directional outcome. Other arm comparisons may be descriptive unless the Principal separately authorises another inferential test.

This does not decide the statistical parameters reserved for Q-2. It simply makes the existing one-primary-outcome rule operational.

## **3. Other matters that should remain open**

These are not reasons to expand the next draft, but they must remain visible.

| Matter                                        | My assessment                                                                                                |
| --------------------------------------------- | ------------------------------------------------------------------------------------------------------------ |
| Selected reference for an unclassified record | Correctly unresolved; ADR must define whether a reference could expose potentially authority-bearing content |
| `--path` dual use or new field                | Correctly left to the ADR                                                                                    |
| Dirty tool implementation                     | Correctly left to the ADR, with validation eligibility fixed in the protocol                                 |
| Six tasks and statistical power               | Correctly described as a minimum threshold, not adequate power                                               |
| Membership feasibility                        | Sensibly acknowledges that only one currently identified Membership candidate is gated behind S-5            |
| Session A                                     | Correctly preserves its existing charter boundary                                                            |
| Repository write authority                    | Correctly not assumed                                                                                        |
| Q-1 to Q-7 and DQ-8                           | Correctly remain Principal decisions                                                                         |

One further observation: the author report is transparent about authorship and independence. The same commissioned author prepared Drafts 5.1–5.5, and its matrices are self-assessments. That is acceptable for drafting under your direction, but it does not replace the review step.

## **4. Recommended next step**

Send Draft 5.5 back to the **same author** for a narrowly scoped Draft 5.6. Do not restart the commission or reopen the decisions already settled.

# Commission: EKS-118 G-3 Draft 5.6

Prepare Draft 5.6 from Draft 5.5. The Principal Reviewer has identified three remaining corrections.

The task is a focused revision, not a redesign.

## Required corrections

### C-1 — Strengthen the handling of positively identified mixed records (§5.2, Case 1)

A positively identified mixed record contains both durable product knowledge and task authority.

The current draft prohibits delivering its authority content as ordinary package knowledge, but does not sufficiently prohibit delivery of the complete record. EKS is also prohibited from splitting, rewriting or partially extracting the record.

Add an explicit restriction that, until PKS resolves the record through a governed act:

- EKS must not treat the record or its content as established package knowledge.
- EKS must not use it as a relevance or ranking input.
- EKS must not deliver its text as ordinary package knowledge.
- Its identifier and unresolved-mixed-record flag remain visible.
- A critical record remains visible at least by identifier and is never excluded.
- The ADR defines its deterministic interim disposition.
- If the required visibility cannot be preserved without exposing potentially authority-bearing content, the affected work stops and returns to the Principal.

Preserve PKS's exclusive classification authority. Do not introduce splitting, partial extraction or EKS classification.

Check that §4.2, §5.2 and the ADR requirements are mutually consistent.

### C-2 — Resolve the input-purpose inconsistency (§7.1 and §7.2)

§7.1 permits exactly one primary purpose and an optional secondary provenance-recording purpose.

IN-06 currently has primary purpose P but also feeds authority reporting (A). This does not conform to the stated model.

Prefer separating task identity/provenance from the authority-reporting lookup input. Alternatively, propose a revised purpose model that explicitly governs secondary purposes and their permitted combinations.

Do not silently broaden the purpose model. Explain the consequences and preserve the separation between provenance, authority reporting and selection.

Check all IN-01 to IN-16 entries against the resulting rule.

### C-3 — Specify the primary validation contrast (§9.2, §9.3 and §9.6)

The draft requires one primary paired directional outcome per task but permits multiple briefing-selection arms.

Require the validation protocol to identify, before the first validation task:

- the single primary baseline arm;
- the single primary comparison arm;
- the paired directional outcome calculated for that comparison.

Other arm comparisons remain descriptive unless the Principal separately authorises another inferential test.

Do not decide Q-2's open statistical parameters, sidedness, threshold or tie treatment.

## Preservation requirements

Preserve unchanged unless a correction above requires a precise consequential edit:

- all selected Principal decisions and clarifications;
- the separation of PKS package scope, EKS selection and task authority;
- the ADR-first requirement;
- the four dispositions and no-critical-exclusion rule;
- the criticality and `criticality_depends_on` safeguards;
- source identity and execution reproducibility requirements;
- IN-04a / IN-04b distinction;
- IN-10 / IN-11 distinction;
- validation freeze and no-retrospective-tuning requirements;
- Membership and Session A boundaries;
- independence safeguards;
- repository and write boundaries;
- Q-1 to Q-7 and DQ-8 as open decisions.

Do not resolve any Principal question by implication.

## Deliverables and restrictions

1. Produce the complete standalone Draft 5.6.
2. Produce a full report with:
   - exact changes from Draft 5.5;
   - a correction traceability matrix for C-1 to C-3;
   - consistency checks across affected sections;
   - any remaining ambiguities or conflicts;
   - an explicit statement of what was not changed.
3. Identify the author and disclose that the report's matrices are self-assessments, not independent review.
4. Keep both outputs in the authorised scratchpad location.

**No repository recording, staging, commit, push, ADR drafting, implementation, tests, package curation or validation execution is authorised by this commission.**

Return Draft 5.6 for Principal Reviewer review. Do not claim approval or acceptance.

## **5. Decision and progress**

My recommendation is:

- **Draft 5.5:** not approved for recording yet.
- **Draft 5.6:** same author, three focused corrections.
- **Independent review:** remains a separate decision under Q-6.
- **Recording:** no authority yet; wait for wording approval and your separate recording instruction.
- **Design execution:** not authorised. Q-1 to Q-7 and DQ-8 remain open.
- **ADR:** remains the first design deliverable, after the commission is approved and design execution is separately authorised.

The important achievement is that we are no longer redesigning the whole commission in every round. We have reduced the remaining work to three specific consistency issues. That is real progress, but we should not sacrifice the authority and evidence boundaries merely to finish the document quickly.
<!-- END ORIGINAL TEXT Draft 5.5 -->

---

## Review of Draft 5.6 (relayed 2026-12-08T20:50:53 UTC)

<!-- BEGIN ORIGINAL TEXT Draft 5.6 sha256=9f802025734d216148abefab11cd6f8c2d9777cc86cdd19c9e607d5513a10a14 -->
Principal review — EKS-118 G-3 Draft 5.6
RETURN FOR REVISION
Draft 5.6 · 8 December 2026

I have read the complete Draft 5.6 and the author's full report, including the input register, validation protocol, traceability matrix and remaining ambiguities.

The engineer has correctly addressed all three corrections from my Draft 5.5 review. This is a substantial improvement. However, I found two additional issues that I would resolve before recording the commission. One concerns mixed-record references; the other concerns the statistical validity of the six-task sign-test threshold.

The author's report is transparent about its limitations: it is a self-assessment by the same commissioned author, not an independent review. 
Eingefügter Text(20261208-202930).txt
 Eingefügter Text (2)(20261208-203002).txt

1. Assessment of the three requested corrections
Correction    My assessment    Finding
C-1 — Mixed records    Addressed    Both positively identified mixed records and unclassified records now receive equivalent restrictions.
C-2 — Input purposes    Addressed    IN-06 is separated from authority lookup; IN-07a and IN-07b have distinct roles.
C-3 — Primary contrast    Addressed    The protocol must predefine one baseline arm, one comparison arm and one paired directional outcome.

C-1: Mixed records
The new §5.2 restriction is correct. The important improvement is that EKS cannot deliver the supposedly safe part of a mixed record by extracting it. PKS must resolve the record.

The engineer also correctly extended the restriction into §4.2. This prevents the four-disposition model from accidentally overriding the mixed-record restriction.
C-2: Input purposes
The new purpose model is considerably clearer:
- one primary purpose per input;
- provenance may be recorded as a secondary purpose;
- inputs serving different purposes must be separated.
The distinction between IN-07a (authority lookup) and IN-07b (authority content reported) is sensible.

The new field required for IN-07a is also a reasonable consequence of keeping authority reporting separate from --ref selection.

One detail must remain explicit in the ADR: if the same D-row identifier appears in IN-05 and IN-07a, the two channels must not be merged. Authority-reporting content must never become selector input merely because both channels refer to the same decision row.
C-3: Primary contrast
This is correctly addressed in §§9.2, 9.3 and 9.6.

The protocol now has to identify one primary pair before the first task. Other comparisons remain descriptive unless separately authorised.

The engineer appropriately leaves the relationship between the delivered arm and the primary pair open for the protocol.

2. Two additional issues
C-4 — A selected reference must not bypass the mixed-record restriction
Required correction
This is the most important remaining issue in §5.2.

The draft prohibits delivery of the text of mixed records as ordinary package knowledge. But it still leaves open whether a selected reference can be used for such a record.

Consider this example:
- A decision row contains durable product knowledge and task authority.
- PKS marks it as mixed.
- EKS does not deliver its text.
- EKS delivers a selected reference containing a repository path or clickable link to the original decision row.
The text has not technically been delivered inside the briefing, but the recipient may still be able to retrieve the entire mixed record.

That could defeat the restriction in practice.

The ADR should not be free to define a selected reference in a way that bypasses the mixed-record protection.

Required principle:

Until PKS resolves the mixed record, the safe default is an opaque identifier and classification flag only. A selected reference must not expose the underlying text, provide a retrieval path that bypasses the restriction, or otherwise make potentially authority-bearing content accessible through the briefing.

If the system cannot preserve critical-item visibility without exposing that content, the affected work must stop and return to the Principal.

This applies to both Case 1 and Case 2.
C-5 — The six-task sign test needs an independence safeguard
Required correction
This is a statistical issue that the draft has not yet addressed explicitly.

Section 9.7 correctly calculates:
- six untied observations in one direction: two-sided \(p=0.03125\);
- five in one direction: \(p=0.0625\);
- six with one opposite observation: \(p=0.21875\).
The arithmetic is correct for the stated exact sign-test assumptions.

However, six genuine engineering tasks are not automatically six statistically independent observations.

For example:
- two tasks may be dependent steps of the same workstream;
- two tasks may use the same underlying implementation and share the same source of errors;
- tasks may be repeated evaluations of substantially the same work;
- several tasks may be clustered within one context or organisational process.
The prohibition against artificially splitting tasks is good, but it does not by itself establish statistical independence.

The protocol must therefore assess task-level dependence before treating six task outcomes as six independent signs.

Required addition to §9.2:
- define the independence assumptions for the task-level paired outcomes;
- identify related tasks, shared workstreams and other potential clustering;
- distinguish genuine independent task observations from repeated or dependent observations;
- do not claim that six correlated or dependent tasks satisfy the six-independent-observation threshold;
- if independence cannot be justified, report the evidence descriptively or return the statistical method to the Principal for a separate decision.
This does not change the selected measurement decision. It protects the validity of any statistical conclusion drawn from it.

3. Two points to preserve for the design and protocol
These are not additional blockers to the next draft, but the future design must handle them explicitly.

A. The delivered arm and primary contrast

The draft correctly says the protocol must state how the delivered arm relates to the primary pair.

My recommendation is that, if the purpose of the inferential claim is to evaluate the mechanism actually delivered to engineers, the delivered arm should be included in the primary contrast. If it is not included, the report must make clear that the primary inference compares counterfactual arms rather than evaluating the actual delivered mechanism.

B. Same decision-row identifiers in different input channels

IN-05 and IN-07a may contain the same D-row identifiers. That is not automatically wrong. However, the ADR must preserve their distinct types and purposes. A reference used for authority reporting must not silently become a relevance criterion.

4. Overall assessment
Area    Assessment
Principal decisions and authority boundaries    Preserved
PKS / EKS / task authority separation    Strong
Mixed-record handling    Strong, subject to reference restriction
Input-purpose model    Correctly improved
Source identity and reproducibility    Preserved
Validation-arm design    Improved
Statistical validity    Needs independence safeguard
Membership feasibility    Realistic and appropriately constrained
Repository and write boundaries    Preserved
Authorship and independence disclosure    Transparent

My conclusion: Draft 5.6 is the strongest version so far. The three previous corrections are genuinely addressed. I do not recommend reopening the rest of the document.

I recommend one focused Draft 5.7 from the same author, addressing C-4 and C-5 only.
5. Commission for Draft 5.7
EKS-118 G-3 — Focused revision commission for Draft 5.7
Prepare Draft 5.7 from Draft 5.6.

The Principal Reviewer has confirmed that all three previous corrections (C-1, C-2 and C-3) are addressed. Do not reopen them or redesign the commission.

Two additional safeguards are required.
C-4 — Selected references must not bypass mixed-record restrictions
Review §§4.2, 4.4, 5.2 and §12.

For both positively identified mixed records and records whose mixed status remains undetermined:
- An interim disposition must not expose potentially authority-bearing text.
- A selected reference must not provide a retrieval path, link or other mechanism that bypasses the restriction.
- The safe default pending PKS resolution is an opaque identifier and classification flag only.
- The ADR may define the technical representation, but it must preserve this restriction.
- If critical-item visibility cannot be preserved without exposing potentially authority-bearing content, the affected work stops and returns to the Principal.
Do not remove the four-disposition model. Do not give EKS authority to classify, split, rewrite or resolve PKS records.
C-5 — Statistical independence of task-level observations
Review §§9.2, 9.3, 9.6 and 9.7.

The six-task sign-test arithmetic assumes independent task-level paired outcomes. Genuine engineering tasks are not automatically statistically independent.

Require the validation protocol to:
1. state the independence assumptions for task-level paired outcomes;
2. identify potential dependencies, shared workstreams, repeated tasks and clustering;
3. distinguish genuine independent observations from dependent or repeated observations;
4. prevent correlated tasks from being counted automatically as independent observations toward the six-task threshold;
5. require descriptive reporting or a return to the Principal if the assumptions for the proposed inferential test cannot be justified.
Do not change the Principal's selected measurement decision or decide Q-2's open parameters.
Preservation requirements
Preserve unchanged unless strictly necessary for these two corrections:
- all selected Principal decisions and clarifications;
- the corrections already accepted in Draft 5.6;
- the separation of PKS, EKS and task authority;
- the input-purpose model and IN-01 to IN-16 register;
- the ADR-first requirement;
- the four dispositions and criticality safeguards;
- source identity and execution reproducibility;
- the single primary contrast and one primary outcome;
- Membership feasibility and Session A boundaries;
- independence safeguards;
- repository and write boundaries;
- Q-1 to Q-7 and DQ-8 as open decisions.
Do not resolve Principal decisions by implication.
Deliverables
1. Complete standalone Draft 5.7.
2. Full report containing:
   - exact changes from Draft 5.6;
   - C-4 and C-5 traceability;
   - consistency checks across affected sections;
   - remaining ambiguities;
   - explicit confirmation of what was not changed.
Disclose that author matrices are self-assessments, not independent review.

No repository recording, staging, commit, push, ADR drafting, implementation, tests, package curation or validation execution is authorised.

Return Draft 5.7 for Principal Reviewer review.




6. Current status and next action
- Drafts 5.1–5.5: earlier review rounds completed; none of those drafts is approved for recording.
- Draft 5.6: three requested corrections addressed; two further safeguards required.
- Draft 5.7: requested above; no authority to record or execute it.
- Q-1 to Q-7 and DQ-8: remain Principal decisions.
- ADR: not yet authorised; it remains the first design deliverable after commission approval and separate design authorisation.
- Membership package pilot: not authorised.
- Session A S-5 Step 7: continues independently under its existing authority.
- EFEF, PBDIGIT-441 and PBDIGIT-442: remain parked.
My recommendation is to spend one more focused round on these two safeguards rather than record a commission that leaves a potential information-exposure route and an unresolved statistical-independence assumption.
<!-- END ORIGINAL TEXT Draft 5.6 -->

---

## Review of Draft 5.7 (relayed 2026-12-08T21:10:06 UTC)

<!-- BEGIN ORIGINAL TEXT Draft 5.7 sha256=3030b4642b4225e0e8ddc4dc66541bc88f5351fc897959b0e4bebe622f821977 -->
# **Principal review — EKS-118 G-3 Draft 5.7**

**Initial assessment:** Draft 5.7 appears to address both outstanding corrections from Draft 5.6:

- **C-4:** It now prevents a mixed or unresolved record from being exposed through a selected reference. The briefing is restricted to an opaque ID and classification flag.
- **C-5:** It requires the validation protocol to assess task-level independence and prevents correlated or repeated tasks from automatically counting toward the six-observation threshold.

There is, however, an important decision that the draft deliberately leaves to you: whether the C-4 restriction governs only what the briefing itself delivers and points to, or whether the possibility of repository lookup means the affected work must stop. That is an authority and policy interpretation, not merely a wording issue.

I will assess the full draft, the author's report and the actual Draft 5.6→5.7 diff before giving the final verdict and next-step commission.

## **1. Review findings**



One narrow revision recommended

C-5 addressed



| Area                                        | Assessment              | Reviewer finding                                                                                            |
| ------------------------------------------- | ----------------------- | ----------------------------------------------------------------------------------------------------------- |
| C-1 to C-3, inherited from Draft 5.6        | Preserved               | No regression identified in the changed material.                                                           |
| C-4 — mixed records and selected references | Substantially addressed | The safe default and the restriction on selected references are now explicit. One wording conflict remains. |
| C-5 — independence of task observations     | Addressed               | The protocol must justify independence; correlated tasks cannot automatically count toward six.             |
| Authority boundaries                        | Preserved               | PKS retains classification authority; EKS does not grant permission or change package scope.                |
| ADR-first sequence                          | Preserved               | No test or code before ADR acceptance.                                                                      |
| Repository and recording boundaries         | Preserved               | Draft approval does not grant recording or implementation rights.                                           |

### **C-4 — I agree with the curator's substantive interpretation**

The distinction is important:

- **Briefing responsibility:** EKS controls what its briefing includes and which references it supplies.
- **Repository access:** EKS does not control whether someone with repository access can search for an identifier and find its source record.

The ID must remain visible because of G3-Q1. A bare ID and classification flag are therefore a reasonable safe default. The briefing should not add a link, path, locator, excerpt or other direct route to the potentially authority-bearing content.

I agree with the curator's interpretation. It is the more coherent boundary between knowledge delivery and repository access control.

However, Draft 5.7 still says:

> A selected reference must not provide a retrieval path, link or other mechanism that bypasses the restrictions above.

It then explains that the identifier remains resolvable in the repository. Those statements can be reconciled, but the meaning of *retrieval path* needs to be defined explicitly. An identifier can itself be used as a search key.

**My required clarification:** distinguish a *briefing-supplied retrieval locator* from a *bare identifier that a repository user can independently search*. The restriction applies to the former, not the latter. The current text acknowledges this interpretation as pending your confirmation, so it must not be presented as an already settled Principal decision.&#x20;

Eingefügter Text(20261208-205728).txt



### **C-5 — accepted**

This is a good and important improvement.

The draft correctly distinguishes:

- six eligible engineering tasks;
- six untied observations;
- six observations that can legitimately be treated as independent.

The protocol must identify repeated tasks, shared workstreams and clustering. It must not manufacture a sample size by splitting tasks or treating correlated work as independent. If independence cannot be justified, the evidence remains descriptive or the matter returns to you.

There is also a significant practical consequence: the current candidate work is concentrated in one delivery workstream, and the Membership context currently has at most one candidate task in the stated sequence. The document correctly identifies that the six-observation threshold may not be attainable under the current sequence. It does not promise a statistical result.&#x20;

Eingefügter Text(20261208-205728).txt



My recommendation is to preserve this safeguard exactly. Do not relax independence requirements merely to reach six.

## **2. Two additional points for the next revision**

These are clarification checks, not reasons to reopen the settled design.

**A. Primary comparison and delivered arm**

The draft leaves open whether the delivered arm belongs in the primary inferential comparison. The author's report correctly identifies the consequence: if the primary comparison uses two counterfactual arms, the report must not imply that it measures the effectiveness of the mechanism actually delivered.

Keep this as an explicit protocol decision. Do not let the author settle it now.

**B. IN-05 and IN-07a**

The same decision-row identifier may appear in both the package-selection reference channel and the task-authority channel. The ADR must preserve their distinct purposes and data types. Sharing an identifier must never turn authority-reporting content into a selector input.

The author's report correctly records both points as unresolved design matters.&#x20;

Eingefügter Text (2)(20261208-205800).txt



## **3. Recommended next action**

I recommend the following sequence:

1. **Principal decision:** confirm the curator's interpretation of C-4: EKS restricts what the briefing delivers and points to, but does not attempt to control repository search or access.
2. Ask the same author for a narrowly scoped Draft 5.8, clarifying the terminology and checking consistency across §§4.2, 4.4, 5.2 and 12.
3. Review Draft 5.8. Do not reopen C-1 to C-5 unless a genuine regression is found.
4. Decide Q-6: whether to commission a focused independent review of the revised sections.
5. Only after wording approval, issue a separate recording instruction naming the exact repository path and permitted operations.
6. Resolve Q-1 to Q-7 and DQ-8, then separately authorise G-3 design execution. The ADR remains the first design deliverable.

**Do not authorise G-3 design execution yet.** The commission is not itself design authority.

## **4. Copy-ready instructions for the next author**

The following is the recommended Draft 5.8 commission, contingent on your confirming the C-4 interpretation.

# EKS-118 G-3 — Commission for Draft 5.8

## Role

Act as the commissioned author of Drafts 5.1–5.7. You are the author, not the Principal Reviewer and not an independent reviewer.

The Principal Reviewer has reviewed Draft 5.7. The Principal's C-4 policy decision is:

**[Insert the Principal's explicit decision on the curator's interpretation of "retrieval path". Do not infer or assume this decision.]**

Do not begin the revision until this decision is supplied.

## 1. Scope

Prepare Draft 5.8 as a narrowly scoped clarification of Draft 5.7.

The only intended change is to make the C-4 interpretation precise and internally consistent.

Preserve:

- All accepted corrections C-1 through C-5.
- The distinction between PKS package scope, EKS briefing selection and task authority.
- PKS's exclusive authority to classify, resolve, split or correct mixed records.
- The requirement that critical items remain visible by identifier.
- The four output dispositions.
- The restriction against delivering potentially authority-bearing content as ordinary package knowledge.
- The safe default for unresolved mixed or undetermined records.
- The independence safeguards in §9.
- The single primary inferential outcome and the open Q-2 statistical parameters.
- The ADR-first requirement.
- All existing repository, authorship, recording and implementation boundaries.
- All open questions Q-1–Q-7 and DQ-8.

Do not reopen previously accepted decisions.

## 2. C-4 wording clarification

If the Principal confirms the curator's interpretation, distinguish explicitly between:

1. A briefing-supplied retrieval locator, such as a hyperlink, repository path, URI, direct locator or excerpt that exposes potentially authority-bearing content.
2. A bare opaque identifier and classification flag, which remain visible and may independently be searched by someone who already has repository access.

The restriction applies to the first category. The second remains permitted for critical-item visibility.

State explicitly:

- The briefing provides only the opaque identifier and classification flag.
- It provides no additional link, path, locator or excerpt to the unresolved record.
- It states that the record is unresolved, is not established package knowledge and grants no permission.
- The identifier may remain independently searchable by users with repository access.
- EKS is not an access-control mechanism.
- This does not grant EKS authority to classify, split, rewrite or resolve PKS records.
- If the Principal's decision is different, apply that decision instead and do not silently retain the curator's interpretation.

Remove ambiguous wording that could be read as prohibiting the bare identifier itself while simultaneously requiring its visibility.

Check §§4.2, 4.4, 5.2, 12 and 17 for consistency.

## 3. C-5 preservation

Do not weaken the independence safeguards.

Confirm that:

- correlated, repeated or dependent tasks do not automatically count toward six;
- independence assumptions must be justified before inferential testing;
- the one-workstream situation is disclosed;
- descriptive reporting remains the outcome if independence cannot be justified;
- Q-2 and Q-3 remain open;
- no artificial task splitting or retrospective admission is allowed.

Do not invent a statistical method to overcome the current sample limitation.

## 4. Protocol and ADR matters to preserve as open

Retain the following as unresolved matters for the future protocol and ADR:

- Whether the delivered arm is one of the two primary inferential arms. If not, the report must clearly describe the comparison as counterfactual.
- Whether IN-05 and IN-07a carry the same decision-row identifiers. If they do, their channel types and purposes must remain separate. Authority-reporting content must never become selector input merely because identifiers coincide.

Do not decide these matters in Draft 5.8.

## 5. Required outputs

Provide:

1. Complete Draft 5.8.
2. A concise Draft 5.7 → Draft 5.8 change report.
3. A traceability matrix for the C-4 clarification.
4. A cross-section consistency check.
5. A list of unresolved Principal decisions.
6. A statement of all unchanged decisions and boundaries.

Clearly distinguish author self-assessment from independent review.

## 6. Strict prohibitions

Do not:

- Record or edit repository files.
- Stage or commit.
- Push.
- Draft or accept the ADR.
- Change DEC-1.
- Implement code or tests.
- Curate or modify any PKS package.
- Execute validation tasks.
- Decide Q-1–Q-7 or DQ-8.
- Claim approval, acceptance or implementation authority.

Return the complete Draft 5.8 and report for Principal Reviewer review.

**End of commission.**

## **5. Current status and remaining work**

**Draft 5.7**

Not yet approved

C-1 to C-3

Preserved

C-4

Principal confirmation / wording

C-5

Addressed

Recording and commit

Not authorised

G-3 design execution

Not authorised

The author's report says Draft 5.7 was not recorded, staged or committed, and nothing was pushed. I have reviewed that statement as reported; I have not independently inspected the repository.&#x20;

Eingefügter Text (2)(20261208-205800).txt



**One decision from you is needed now:** do you confirm the curator's C-4 interpretation—that the bare ID remains visible and independently searchable, while the briefing itself supplies no direct retrieval locator to the unresolved record?
<!-- END ORIGINAL TEXT Draft 5.7 -->

---

## Review of Draft 5.8 (relayed 2026-12-08T21:25:42 UTC)

<!-- BEGIN ORIGINAL TEXT Draft 5.8 sha256=7b0c6bd90e10218d0ae48eaa9f5ae84b3a5ec5053f3f6ba4d287f65a9cf3a876 -->
Principal DDD Architect review — EKS-118 G-3 Draft 5.8
Return for one factual correction
I read all four attachments individually and in sequence:
Attachment    Material    Review
1. Eingefügter Text(20261208-211906).txt    Complete Draft 5.8, 821 lines    Reviewed
2. Eingefügter Text (2)(20261208-211921).txt    Author's full report, 922 lines    Reviewed
3. Eingefügter Text (3)(20261208-211936).txt    Draft 5.7 → 5.8 diff, 91 lines    Reviewed
4. Eingefügter Text (4)(10).txt    Principal decision and EKS session handoff    Reviewed

My overall conclusion is positive: Draft 5.8 resolves the substantive C-4 ambiguity. However, one factual statement about where the Principal's decision was recorded must be corrected before I recommend wording approval.
1. Review of attachment 1 — Draft 5.8
C-4: accepted in substance
The most important improvement is the explicit distinction between two things:
- Briefing-supplied retrieval locator: a hyperlink, repository path, URI, direct locator or excerpt exposing potentially authority-bearing content. This is prohibited.
- Bare opaque identifier and classification flag: remains visible and may be independently searched by someone who already has repository access.
The draft now states that no disposition, including a selected reference, may carry a briefing-supplied retrieval locator. It also explicitly states that EKS is not an access-control mechanism. 
Eingefügter Text(20261208-211906).txt

This is architecturally sound.

It preserves three important boundaries:
1. PKS retains exclusive authority to classify and resolve mixed records.
2. EKS does not expose potentially authority-bearing content through its briefing.
3. Critical-item visibility is maintained without pretending that EKS controls repository permissions.
The same principle is reflected in §§4.2, 4.4, 5.2, 12 and 17. I found no remaining use of the old ambiguous expression "retrieval path" in the draft.
C-5: preserved correctly
The statistical independence safeguards remain intact:
- Six eligible tasks do not automatically mean six independent observations.
- Shared workstreams, repeated tasks and clustering must be assessed.
- Correlated tasks cannot automatically count toward six.
- If independence cannot be justified, the result remains descriptive or returns to the Principal.
This is especially important because the currently sequenced candidate work is concentrated in one workstream. The draft does not manufacture statistical independence to reach a threshold. 
Eingefügter Text(20261208-211906).txt
 Eingefügter Text(20261208-211906).txt

Other architecture safeguards
I found the following important safeguards preserved:
- ADR acceptance before tests or code.
- Four dispositions, with no critical item excluded.
- PKS-owned criticality and its conditional-criticality fail-safe.
- Separation of package knowledge, briefing selection and task authority.
- Separate input purposes and prohibited uses.
- Pinned source identity and execution reproducibility.
- Pre-briefing and post-briefing needs remain separate.
- One primary inferential outcome.
- Membership package work remains separately gated.
- No repository write, implementation, recording or push authority is implied.
I regard these as important design controls, not merely documentation details.
2. Review of attachment 2 — Author's full report
The report correctly identifies itself as an author self-assessment, not an independent review.

Its change matrix accurately describes the C-4 clarification, and its cross-section check covers the important locations. The diff supports the claim that the substantive change is narrow. 
Eingefügter Text (2)(20261208-211921).txt

However, the report repeats the factual issue identified below. It therefore needs to be updated alongside the draft, not left as a record that contradicts the corrected draft.

One additional observation: the report identifies an overloaded use of the word baseline:
- §9.3 uses "primary baseline arm" for the statistical comparison.
- §10.1 uses "Organisation baseline" for the historical PBDIGIT-430 work.
This is not a substantive defect, because the contexts differ, but it is worth keeping in mind when drafting the validation protocol. I recommend using distinct terminology there, rather than introducing another substantive revision now.
3. Review of attachment 3 — Draft 5.7 to 5.8 diff
The diff confirms that the author did not silently redesign the commission.

The substantive changes are confined to:
- The C-4 terminology and safe-default explanation.
- The statement of the Principal's decision.
- Consequential references in §§4.2, 4.4, 12 and 17.
- Draft identity, predecessor and acceptance references.
C-5 and the earlier C-1 to C-3 safeguards have not been substantively changed. 
Eingefügter Text (3)(20261208-211936).txt

This is good change discipline. The next revision should be equally narrow.
4. Review of attachment 4 — Principal decision and handoff
This attachment reveals the one issue preventing approval.

It records:
- The Principal confirmed the C-4 interpretation: "Confirm curator reading".
- The decision was recorded in the EKS session log.
- The log identifies the session file .claude/sessions/2026-12-08.md and commit 25c1127a8.
- The decision had not yet been incorporated into the G-3 design decision record. 
  Eingefügter Text (4)(10).txt
But Draft 5.8 currently says:
not yet recorded in the repository

That statement is too broad and factually inaccurate in light of the handoff.

The correct distinction is:
- Recorded in the session log: according to the handoff, at commit 25c1127a8.
- Not yet incorporated into the G-3 Principal decision record: this is the outstanding formal design-record action.
This correction is needed in the draft and in the full report. It does not change the Principal's C-4 decision.

The handoff also says Draft 5.8 has not been recorded, staged or committed and nothing has been pushed. I have treated that as a reported status, not as independently verified repository state. 
Eingefügter Text (4)(10).txt


5. Required correction — Draft 5.9
Required before wording approval
I recommend returning Draft 5.8 to the same author for one factual correction. Do not reopen C-4, C-5 or the earlier accepted architecture decisions.

The author should correct the status in:
- Draft header / authorship history.
- §5.2 Principal decision block.
- Full report's change matrix.
- Full report's C-4 traceability matrix.
- Full report's unresolved-decision section.
The replacement wording should distinguish the session-log record from the G-3 decision record. The handoff supplies the session-log path and commit, but the author should verify those details against the repository before repeating them as verified facts.
Copy-ready commission
EKS-118 G-3 — Commission for Draft 5.9
Role
Act as the commissioned author of Drafts 5.1–5.9.

You are the author, not the Principal Reviewer and not an independent reviewer of your own work.

Prepare Draft 5.9 as a narrowly scoped factual correction to Draft 5.8.
1. Required correction: C-4 decision-record status
The Principal's decision of 2026-12-08 was:

"Confirm curator reading".

The handoff supplied for this review states that the decision was recorded in:

.claude/sessions/2026-12-08.md

at commit:

25c1127a8

The same handoff distinguishes this session-log entry from incorporation into the G-3 design decision record.

Draft 5.8 currently says that the decision was "not yet recorded in the repository". That statement is too broad.

Verify the supplied session-log path and commit against the repository if repository access is available.

Correct the distinction everywhere it appears:
1. The decision was recorded in the EKS session log, at the verified path and commit.
2. Its incorporation into the G-3 Principal decision record remains outstanding.
3. Do not describe the decision as unrecorded in the repository if the session-log record exists.
4. Do not imply that recording Draft 5.9 automatically amends the governing G-3 decision record.
5. Do not change or reinterpret the Principal's actual C-4 decision.
If the path or commit cannot be verified, disclose that limitation and do not present it as independently verified.
2. Locations to update
Update the complete Draft 5.9:
- Header and authorship history.
- §5.2, Principal decision block.
- Any other location in the draft making the same recording-status claim.
Update the full author report:
- Changes from Draft 5.8 to Draft 5.9.
- C-4 traceability matrix.
- Cross-section consistency check.
- Unresolved Principal decisions.
- Recording-status statement.
Ensure the draft and report agree.
3. Preserve without alteration
Do not reopen or change:
- The Principal's C-4 decision, "Confirm curator reading".
- The distinction between briefing-supplied retrieval locators and bare opaque identifiers.
- The rule that no briefing-supplied retrieval locator is delivered for mixed or undetermined records.
- The requirement to retain the bare identifier and classification flag.
- The disclosure that repository users with access can independently search for the identifier.
- PKS's exclusive classification and resolution authority.
- C-1 through C-5.
- The statistical independence safeguards.
- The primary comparison and one-outcome constraints.
- The separation of PKS package scope, EKS selection and task authority.
- ADR-first and all other authority boundaries.
- Q-1 through Q-7 and DQ-8.
- All repository, recording, staging, commit and push prohibitions.
Do not change the "baseline" terminology in this revision. Record the possible ambiguity as a non-blocking editorial observation for the Principal Reviewer.
4. Required outputs
Return:
1. Complete Draft 5.9.
2. Complete updated author report.
3. Exact Draft 5.8 → Draft 5.9 diff.
4. A factual traceability table showing the session-log record and the G-3 decision-record status separately.
5. A cross-section consistency check.
6. A list of unchanged decisions and boundaries.
Identify all repository facts as either verified or reported from the supplied handoff.
5. Strict prohibitions
Do not:
- Record or edit repository files.
- Stage or commit.
- Push.
- Amend the governing Principal decision record.
- Draft or accept the ADR.
- Change DEC-1.
- Implement code or tests.
- Curate or modify any PKS package.
- Execute validation tasks.
- Decide Q-1–Q-7 or DQ-8.
- Claim approval, acceptance or implementation authority.
Return Draft 5.9 and its report for Principal Reviewer review.

End of commission.




6. What should happen after Draft 5.9?
My recommendation is to use the next step for a focused independent review, not another broad rewrite.
Recommended sequence
1. Same author prepares Draft 5.9
   
   Correct the decision-record status and update the report. No repository recording.
2. Principal Reviewer checks Draft 5.9
   
   Verify the factual correction and ensure the C-4 wording has not regressed.
3. Principal decides Q-6
   
   I recommend YES: commission a focused independent review of the revised C-4 sections and a regression check of C-1 to C-5. The reviewer must not be the author or curator.
4. Wording approval
   
   Only after the review findings are resolved should you approve the commission wording.
5. Separate recording instruction
   
   Specify the exact path and permitted operations. No push unless separately authorised.
6. Resolve Q-1–Q-7 and DQ-8
   
   Only after these decisions and a separate G-3 execution authorisation may design work begin. The ADR comes first.

7. Final status
Item    Status
C-1 to C-3    Preserved
C-4    Substantively resolved
C-5    Preserved
Decision-record wording    Correction required
Draft 5.8 wording approval    Pending
Q-6 independent review    Principal decision pending
Recording / commit / push    Not authorised
G-3 design execution    Not authorised

My verdict: Draft 5.8 is architecturally sound in its C-4 correction. I am returning it only because its decision-record status is inaccurate. Draft 5.9 should be the final factual correction before the focused independent review—not another opportunity to reopen settled architecture decisions.
<!-- END ORIGINAL TEXT Draft 5.8 -->

*Traceability:* EKS-118, G-3. Recorded verbatim; no review text changed.
