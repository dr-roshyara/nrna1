# EKS-118 G-3 ADR Draft 1 — Principal Reviewer review (verbatim)

| | |
|---|---|
| **Text** | the Principal Reviewer's (ChatGPT's) single authorised review of ADR Draft 1 (sha256 `6861ba3a02656f60f2cb089922e9da8e462e210d758ceabe5a2135d140e8d0e3`), relayed by the Principal on 2026-12-08; recorded verbatim below. Its "Consolidated correction commission" (Part V) is the commission for the one correction; the Principal's answers to RP-1…RP-4 and B-1 are in the G-3 decision record §8 and govern where they differ from the review's recommendations. |
| **Curator facts supplied with it** | B-9: at HEAD the repository holds exactly one knowledge package file, `docs/knowledge/portal/packages/organisation.yaml`; no package file carries a mixed-record marker (the Membership pilot package is a non-authoritative draft in `docs/eks/architecture/brainstorming/`). |
| **Recorded under** | the standing recording permission (decision record §7.4). |

---


Principal Reviewer report — EKS-118 G-3 ADR Draft 1
I have reviewed both attachments individually:
1. EKS-118 G-3 ADR Draft 1 — the proposed task-ranked briefing contract, 616 lines.
2. The ADR launch and execution report — the Principal's decisions, commission, authoring process, repository checks and handoff.
My overall verdict:
ADR Draft 1
Return for revision

The architecture is substantial and several parts are well designed. However, there are material contradictions with accepted Principal decisions, unresolved authority questions and technical defects in provenance and reproducibility. It is not ready for acceptance.

Authoring process
Followed with disclosures

The fresh subagent authored the ADR, the curator supplied repository context, and no repository write was made by the author. The bounded review process is correctly recorded.

This is my substantive review as the designated Principal Reviewer. It should count as the one review authorised by the Principal, not as the beginning of another review cycle.

Part I — Review of attachment 1: the ADR
1. Context and current-state diagnosis
Assessment: ACCEPT WITH CLARIFICATIONS.

The ADR makes an important distinction between the current implementation and the intended future contract.

It correctly identifies that:
- --package reads the package from the working tree.
- head_commit is obtained separately and after briefing preparation.
- --task is carried through, not interpreted.
- --path resolves a bounded context; it does not select package items.
- The current by_reference output actually delivers all non-critical items in full.
These distinctions matter because an architecture decision must describe the real system, not an idealised interpretation of its code. The correction that DEC-1 §7.2 is a responsibility boundary rather than a literal whole-package delivery instruction is also appropriate. 
Eingefügter Text(20261208-224848).txt
 Eingefügter Text(20261208-224848).txt

One factual-scope correction is required.

The ADR says that the Organisation package is the only package reviewed, but later generalises that no package at HEAD carries the new mixed-record marker.

The first statement does not prove the second. The author must either verify the complete relevant package population or restrict the claim to the Organisation package examined. This matters because RP-1 depends on the number of packages affected. 
Eingefügter Text(20261208-224848).txt
 Eingefügter Text(20261208-224848).txt

2. Proposed architecture decisions D-1 to D-10
Decision    Principal Reviewer assessment
D-1: pinned source snapshot    Accept in principle
D-2: four dispositions    Accept in principle
D-3: structured relevance    Revise provenance
D-4: deterministic ranking    Accept in principle
D-5: criticality fail-safe    Accept in principle
D-6: restricted records    Correct C-4 violation
D-7: N-3 disclosure    Resolve locator consistency
D-8: authority separation    Clarify stop semantics
D-9: execution identity    Correct reproducibility model
D-10: failure behaviour    Accept in principle

D-1 — One pinned source snapshot
This is a sound architectural direction.

Reading the package, schema, plan and target files from a single Git commit is much stronger than reading mutable working-tree files and subsequently attaching a commit hash to the output.

It creates a consistent source snapshot and makes the briefing reproducible at the source-content level.

However, there is a separate defect in the proposed repository identity, discussed under D-9. Pinning the commit is good; claiming that the root-commit list uniquely identifies the repository is not.
D-2 — Four dispositions
The four dispositions are a good domain model:
- FULL_CONTENT
- ID_ONLY
- SELECTED_REFERENCE
- EXCLUDED
The disposition ledger also gives the design a useful invariant: every package item must be accounted for exactly once.

The important benefit is that the design separates visibility from content delivery. That is appropriate for the G-3 objective.

The table's treatment of effectively critical and undetermined items is conservative. I support that principle. 
Eingefügter Text(20261208-224848).txt

One terminology issue remains: non-critical items can receive SELECTED_REFERENCE even when no relevance signal matched. The ADR should explain that this is a retained reference disposition, not evidence that the item was selected as task-relevant.
D-3 — Deterministic relevance
This is the most important part of the proposed selection architecture.

The three signals are:
1. Exact decision-reference matching.
2. PKS-declared item path scope.
3. Exact identifier occurrence in a provenance-checked planned target file.
The design correctly prohibits using task prose, task authority, needs logs and actual changed paths as selection inputs.

This is consistent with the accepted boundary between EKS and PKS and avoids introducing semantic search, embeddings or graph traversal through the back door. 
Eingefügter Text(20261208-224848).txt

However, the provenance rules do not yet establish what the ADR claims they establish.
Blocking finding B-1 — An occurrence in a plan is not proof of an approved target
The ADR says a target path is sourced if it appears as a Markdown code span anywhere in the plan blob.

That does not establish that the path is an approved target in the plan.

It might occur in:
- an example;
- an obsolete or superseded section;
- a rejected alternative;
- an exclusion list;
- a historical description;
- a discussion of possible future work.
The same problem applies to decision references: a reference appearing somewhere in a plan is not necessarily an approved task reference.

The ADR needs a deterministic, structured provenance rule that establishes:
- which plan section or structured field defines approved targets;
- which plan status and authority make the plan applicable;
- how superseded, rejected and historical paths are excluded;
- how approved references are distinguished from incidental mentions.
If the plan format cannot establish these facts deterministically, the input must remain unsourced.

Do not solve this by interpreting arbitrary prose. Use a governed structured plan representation or an explicitly defined machine-readable section.
Blocking finding B-2 — Token-boundary defect
R3 uses this boundary definition:

[A-Za-z0-9_-]

But the ADR allows item IDs containing dots:

[A-Za-z][A-Za-z0-9._-]{0,63}

Consequently, an identifier containing a dot can be incorrectly matched as a prefix of a longer identifier.

The token boundary must be consistent with the permitted identifier grammar. Add tests for identifiers such as ABC.1 occurring alongside ABC.10.

This is a straightforward correctness defect, not a new Principal policy decision.
D-4 — Deterministic ranking
The proposed ordering is understandable:
1. Disposition section.
2. Best matching signal.
3. Original package position.
Using package position as the final tie-breaker is appropriate. It avoids unstable lexical sorting of identifiers.

I accept the design principle. The implementation must later demonstrate that every ordering operation uses the same canonical ordering key.
D-5 — Criticality fail-safe
I support the conservative treatment of criticality_depends_on.

The design recognises that a free-text condition cannot establish a deterministic affected-item set. It therefore treats all items as effectively critical when the affected set cannot be bounded.

That is safer than silently excluding an item because a free-text dependency was not understood.

The Organisation package's existing free-text conditions mean that no item can be excluded under the proposed rule. The ADR identifies this consequence honestly. 
Eingefügter Text(20261208-224848).txt

The ADR must keep the distinction between:
- package-declared criticality;
- effective criticality used for disposition;
- relevance;
- authority.
EKS must not rewrite PKS criticality.
D-6 — Restricted records and C-4
Blocking finding B-3
This section has a direct internal contradiction.

C-4 requires the briefing to show only:
- the bare opaque identifier;
- the classification flag.
The ADR says this explicitly in §4.5.2. But the disposition ledger later includes:
- rank;
- section;
- disposition;
- flag.
That is more than the two fields authorised by the Principal. The acceptance criterion AC-10 also does not prohibit these extra fields. 
Eingefügter Text(20261208-224848).txt
 Eingefügter Text(20261208-224848).txt
 Eingefügter Text(20261208-224848).txt

Required correction:

Every representation of a restricted record must preserve the same C-4 rule. The ledger, JSON, Markdown, refusal messages, authority channel and reports to PKS must not introduce additional record-specific metadata.

A general section heading may explain the classification category, but the individual restricted entry must contain only the permitted identifier and flag.

The tests must enforce this as a positive allowlist, not merely scan for forbidden source paths and extracts.
D-7 — N-3 disclosure
The exact disclosure and its placement are a positive contribution.

The ADR correctly places the disclosure in the briefing itself, not merely in a commission or technical document. 
Eingefügter Text(20261208-224848).txt

However, its wording must be read together with RP-2.

The disclosure says the briefing supplies no link, path or excerpt for restricted records. But the ADR permits paths to clean records even when those records share a source file with restricted records.

That raises the question whether the shared file path itself is a retrieval locator to the restricted record.

The ADR cannot resolve this through a narrow definition without the Principal deciding the boundary.
D-8 — Separate authority channel
Principal clarification required
The separation is conceptually correct:
- package knowledge is owned by PKS;
- task authority comes from the task's own authority record;
- the selector cannot consume authority inputs;
- authority presence does not itself grant permission.
The isolation rule is particularly good: changing --authority must not change the package channel. 
Eingefügter Text(20261208-224848).txt

But the ADR says both:
- a restricted authority statement returns the affected work to the Principal;
- no authority-channel state gates anything, and the briefing exit code does not depend on that state.
Those statements need operational precision.

The tool does not have to become an authorisation engine. However, a task cannot be described as safe to proceed when its required authority statement is withheld.

The ADR should distinguish:
1. EKS does not grant or deny authority.
2. EKS reports that authority could not be safely established.
3. The task's operational response is to pause and return to the Principal, if that is the Principal's decision.
RP-4 asks the right question. It must not be decided by the author.
D-9 — Execution identity and reproducibility
Blocking finding B-4
This is an important architectural idea, but the proposed identity model is incomplete.
Repository identity
The ADR defines repository identity as the sorted list of root commits reachable from the resolution commit.

That is not a unique repository identity.

Two forks or clones can share the same root commit history while being different repositories. Shallow history, grafts and repository replacement configurations can also affect the result.

The ADR must not claim that this method uniquely identifies a repository.

It needs a stable, governed repository identity, or it must explicitly weaken the claim to a history fingerprint with known limitations.
Runtime and dependencies
The proposed identity records Python, PyYAML and Git versions. It does not adequately identify the complete execution environment.

A reproducibility claim must account for the actual dependencies and configuration that can affect the result, including the dependency lock or equivalent environment identity.

The assumption that no code outside the tool directory runs does not eliminate dependencies outside that directory.

Required correction: distinguish source-snapshot reproducibility from execution reproducibility. The latter must not be claimed unless the actual tool, dependency and runtime inputs are identified.

The ADR may retain NOT_REPRODUCIBLE as the safe default.
D-10 — Failure behaviour
The fail-closed approach is sound.

The ADR correctly avoids silently resolving ambiguous paths, missing sources, unavailable commits and unsourced inputs. It also preserves existing refusal behaviour where possible.

I accept the principle, subject to the corrections above.

Part II — Four decisions that belong to the Principal
The author has correctly returned four questions rather than making policy decisions on your behalf. They are not editorial matters.
RP-1 — C-4 and the current briefing contract
Principal decision required
The ADR reports that no mixed-record marker was found in the Organisation package inspected. Under the proposed rule, absent or unrecognised markers mean restricted status.

The consequence is potentially severe: every item in that package would be shown only by ID and classification flag.

The two questions are:
- Does C-4 apply immediately to the existing briefing contract, or is it to be implemented through the new G-3 contract?
- If it applies immediately, what is the safe operating arrangement until the tool can comply?
My recommendation: do not create an exception to C-4 merely to preserve the old output. If the existing briefing cannot enforce C-4, its output should not be treated as compliant for affected records. The transition must be explicit, not silently assumed.

Also, verify the full package population before claiming that every existing package is affected.
RP-2 — Shared source-file locator
Principal decision required
Suppose one decision-record file contains both clean and restricted records.

Can the briefing give a path to the clean record if that path also leads to the restricted record?

My recommendation: use the stricter interpretation. If a file contains a restricted record, do not provide that file as a briefing-supplied locator while the restriction applies. Otherwise the locator can bypass the intended record-level protection.

The cost is that some clean references and authority sources may not be directly linked. That is a real trade-off, but it is safer than an ambiguous C-4 boundary.
RP-3 — Package-level prose
Principal decision required
The ADR carries package-level fields such as criticality_depends_on, gaps, conflicts and residuals unchanged.

But those fields may describe restricted records. EKS cannot reliably detect such descriptions without interpreting prose, which the accepted DEC-1 boundary prohibits.

There is a genuine conflict between preserving package fields unchanged and ensuring that restricted content cannot leak through them.

My recommendation: PKS must own a governed guarantee that package-level fields do not reproduce restricted-record content. Until that guarantee exists, the ADR should specify a fail-safe treatment for potentially affected free-text fields. It must not rely on an unverified assumption that the fields are safe.

The precise treatment of criticality_depends_on must preserve the accepted criticality rules or return to the Principal.
RP-4 — Withheld authority
Principal decision required
If an authority statement cannot safely be separated from a restricted record, should the task pause and return to the Principal?

My recommendation: YES.

This is consistent with the N-4 principle: EKS cannot decompose PKS records, cannot expose restricted content and cannot pretend that the required authority has been established.

The tool need not grant or deny permission. It should report an explicit unresolved authority condition and require the task to pause pending the Principal's decision.

Part III — Review of attachment 2: execution and handoff report
Assessment: ACCEPT WITH CLARIFICATIONS.

The report establishes that the Principal selected:
- a fresh subagent to author the ADR;
- ChatGPT as the single outside reviewer;
- at most one consolidated correction;
- text-only authoring;
- standing recording permission for the curator to record accepted texts in the specified interim locations;
- no push and no merge;
- deferral of Q-2, Q-3, Q-4 and DQ-8 to later stages.
These decisions are recorded in §7 of the G-3 Principal decision record. 
Eingefügter Text (2)(20261208-224915).txt

The report also correctly distinguishes the fresh author's work from the curator's role. The author writes the ADR in a temporary scratchpad; the curator checks its completeness and factual references but does not conduct the substantive design review. 
Eingefügter Text (2)(20261208-224915).txt

What I accept
1. Authorship separation: followed and disclosed.
2. Review separation: ChatGPT is neither author nor curator.
3. Write boundary: author did not write repository files.
4. Repository fact check: the curator reports checking key code claims.
5. Bounded correction: the process limits the author to one consolidated correction.
6. No automatic downstream authority: acceptance of the ADR will not authorise implementation.
One important process correction
The report says that the curator can check the completeness of the ADR and the factual accuracy of code citations, while ChatGPT reviews the design.

That is a reasonable division of labour, but the curator's factual spot-check is not an independent review. It should be recorded as a factual preflight, not as evidence that the ADR has passed an independent technical review.

The authoring and review independence limitations are adequately disclosed. The same model family was used by the author and curator; ChatGPT provides the different model-family review. This is a useful separation, but it should not be described as institutional independence. 
Eingefügter Text (2)(20261208-224915).txt
 Eingefügter Text (2)(20261208-224915).txt

Current process state
1. ADR Draft 1 — completed
   Done
   The draft is ready for its designated review.
2. ChatGPT review — now completed
   Done
   This report is the bounded review. No second reviewer is required.
3. Principal answers RP-1 to RP-4
   Next action
   These questions cannot be answered by the ADR author.
4. One consolidated author correction
   
   Only after the Principal's answers and the technical findings have been supplied.
5. Principal ADR acceptance
   
   The final decision remains yours.
The launch report says the ADR author has finished and the next step is the designated review. That review is now complete. 
Eingefügter Text (2)(20261208-224915).txt


Part IV — Consolidated findings register
These are the matters that must be resolved before I can recommend acceptance.
ID    Finding    Classification    Required action
B-1    Plan occurrence does not prove approved target provenance    Blocking technical    Correct structured provenance contract
B-2    Identifier token boundary inconsistent with ID grammar    Blocking technical    Correct matcher and tests
B-3    Restricted ledger exposes extra per-record metadata    Blocking decision compliance    Enforce C-4 allowlist
B-4    Repository identity and runtime reproducibility incomplete    Blocking technical    Correct identity model
B-5    Shared-file paths may expose restricted records    Principal policy    RP-2
B-6    Package-level prose may leak restricted content    Principal policy    RP-3
B-7    Withheld authority lacks settled operational stop semantics    Principal policy    RP-4
B-8    Current briefing contract and C-4 transition unresolved    Principal policy    RP-1
B-9    Scope of claim that all packages lack markers is unproven    Factual    Verify or narrow claim
B-10    R3 may over-rank identifiers found in target files    Validation risk    Preserve as hypothesis; measure later

B-10 is not a reason to reject the ADR by itself. The proposed signal is deterministic, but its usefulness and noise must be measured in the later validation programme. The ADR must not claim it improves recall or reduces noise before evidence exists.

Part V — Instructions for the next step
The next step should not be another independent review. It should be one consolidated correction by the original ADR author, after the Principal has resolved RP-1 to RP-4.

The following is the instruction I recommend giving the curator and author.
EKS-118 G-3 ADR Draft 1 — Consolidated correction commission
Issued by: Principal Reviewer
Role: Principal DDD Architect and AI Engineering Reviewer
Governing source: ADR Draft 1, SHA-256 6861ba3a…e0e3 (verify the complete hash from the original artifact before acting)
Review status: RETURN FOR ONE CONSOLIDATED REVISION
Review limit: One correction only. No new drafting cycle.
1. Governing authority
The Principal Reviewer has completed the one review authorised by the Principal.

The author must preserve:
- G3-Q1 through G3-Q4;
- the accepted clarifications in decision record §5;
- C-4, Q-6 and N-3 in §6;
- the consolidated ADR-stage decision in §7;
- the ADR launch commission;
- all existing authority boundaries.
The author must not reopen settled decisions or infer new Principal authority.

The Principal's answers to RP-1 through RP-4 will be supplied separately. Until supplied, do not decide those matters.
2. Required technical corrections
B-1 — Plan provenance
Replace the current rule that treats any occurrence of a Markdown code span or reference anywhere in a plan as proof of approval.

Define a deterministic provenance contract that distinguishes:
- an approved target path;
- an approved decision reference;
- a historical or superseded reference;
- an example or incidental mention;
- a rejected or excluded target;
- an unresolved plan.
The contract must establish the plan's applicable authority/status and the exact structured location from which each accepted input is obtained.

Do not infer approval from mere file existence or string occurrence.

If a deterministic approved-plan structure cannot be established, the input remains unsourced and cannot influence relevance or ranking.

Do not introduce NLP or free-text semantic interpretation.
B-2 — Identifier matching
Make the R3 token-boundary definition consistent with the permitted package identifier grammar.

In particular, test identifiers containing dots and prefix collisions such as ABC.1 and ABC.10.

A shorter identifier must not match inside a longer identifier.
B-3 — C-4 output compliance
The restricted-record output must contain only:
- the bare opaque identifier;
- the classification flag.
Apply this invariant to every representation:
- JSON;
- Markdown;
- the disposition ledger;
- PKS reports;
- authority-channel output;
- refusal messages;
- observations, where applicable.
Remove any additional per-record fields, including rank, section and disposition, unless the Principal explicitly authorises them.

A general section heading may describe a category, but it must not add record-specific information.

Strengthen AC-10 into a positive allowlist test. The test must prove that only the permitted fields appear, not merely that selected forbidden strings are absent.
B-4 — Reproducibility and execution identity
Correct the repository-identity claim.

A sorted list of root commits is not a unique repository identity. Do not present it as one.

Define a stable repository identity or explicitly describe the value as a limited history fingerprint.

Separate:
1. source-snapshot identity;
2. tool implementation identity;
3. dependency identity;
4. runtime identity;
5. configuration identity.
Identify all dependencies that can affect execution, not only Python, PyYAML and Git.

Do not claim REPRODUCIBLE when a material execution input is missing or unidentified.

Retain NOT_REPRODUCIBLE as the safe default.
B-9 — Package population fact
The ADR currently says the Organisation package is the only package reviewed but makes a broader statement about all packages at HEAD.

Verify the relevant package population or narrow the factual claim to the Organisation package inspected.

Do not generalise from one inspected package.
3. Principal decisions required before correction
Do not decide the following on the Principal's behalf:
- RP-1: whether C-4 applies to the current briefing contract and the transition until implementation.
- RP-2: whether a path to a shared file containing a restricted record is itself a prohibited locator.
- RP-3: how package-level prose and other fields are treated when they may describe restricted records.
- RP-4: whether withheld authority requires the affected task to pause and return to the Principal.
Once the Principal supplies answers, incorporate them exactly. If an answer changes another accepted decision, identify the conflict and stop rather than reconciling it silently.
4. Preserve the accepted architecture
Do not change:
- the four dispositions;
- the no-critical-exclusion rule;
- the distinction between package knowledge and task authority;
- the PKS ownership of classification and separation;
- the prohibition on semantic search, embeddings and graph traversal;
- the single pinned source snapshot principle;
- N-3 disclosure in every briefing that shows restricted identifiers;
- the prohibition on inferring permission from package presence;
- the separation of actual changed paths and planned target paths;
- the requirement for deterministic ordering and failure behaviour.
Any proposed change to these principles must be returned to the Principal.
5. Validation and claims
Do not claim that the proposed selection mechanism improves recall, reduces noise or improves implementation correctness.

These are hypotheses for the later validation protocol.

Keep descriptive evidence distinct from inferential evidence.

Do not decide Q-2, Q-3, Q-4 or DQ-8 in the ADR correction. Their deferral remains in force.
6. Bounded correction process
Produce one complete corrected ADR, not a series of patches.

Include:
1. the full revised ADR;
2. a concise Draft 1-to-revised-draft change register;
3. a finding-by-finding response to B-1 through B-10;
4. a traceability check against all accepted Principal decisions;
5. a list of unresolved questions;
6. a verification statement identifying the source commit and exact draft SHA-256.
Do not write to the repository. Work in the authorised scratchpad only.

Do not create a new reviewer commission. ChatGPT will verify the one consolidated correction against its original review.

If a material finding cannot be corrected without a new Principal decision, stop and identify it. Do not start a second drafting cycle.
7. Explicit exclusions
This commission does not authorise:
- code or test implementation;
- changes to briefing.py;
- changes to DEC-1;
- PKS package modification;
- Membership package curation or promotion;
- validation execution or retrospective replay;
- Session A charter changes;
- staging, committing, pushing or merging.
After the corrected ADR and its change register are complete, stop and return the artifacts for the bounded verification and Principal decision.





Part VI — What I recommend you decide now
The technical findings above should be corrected by the author. The four policy questions should be decided by you.

My recommendations are:
Question    My recommendation    Reason
RP-1    C-4 applies as a rule; old tool output is not treated as compliant where it cannot enforce C-4    Avoid a hidden transition exception
RP-2    Strict: no path to a file containing a restricted record    Prevent indirect locator leakage
RP-3    Require PKS-governed guarantees; suppress potentially exposing free-text fields until safe    Preserve PKS ownership without allowing content leakage
RP-4    Yes, pause and return to the Principal    Missing safe authority cannot be treated as permission to proceed

These are recommendations, not decisions. In particular, RP-3 requires care because the earlier decision requires criticality_depends_on to be preserved unchanged. The final ADR must reconcile that requirement through your authority, not by quietly changing it.
Final status
G-3 progress
Principal decisions and launch commission
Recorded

ADR Draft 1
Completed

Bounded ChatGPT review
Completed

RP-1 to RP-4
Awaiting Principal

One consolidated correction
Not started

ADR acceptance
Not authorised yet

Implementation
Not authorised


My conclusion: Draft 1 is a serious architectural proposal, not a failed effort. It has established a useful deterministic selection model and a clear separation between PKS knowledge and EKS task briefing. But C-4 must be enforced exactly, provenance must mean actual approval rather than textual occurrence, and reproducibility must be technically defensible.

The next action is yours: decide RP-1 to RP-4. After that, the original author gets one consolidated correction, I verify that correction, and the ADR returns to you for acceptance. No further nine-draft cycle.
