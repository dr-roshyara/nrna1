# EKS-118 — Principal Reviewer review of the value-validation decision pack, with the draft PKS curation commission (verbatim)

Relayed by the Principal on 2026-12-09 with "If you agree follow it". The draft PKS commission inside it is **not issued**: it applies only after the Principal explicitly selects the pilot task and authorises curation (decision record §11).

---


## **Principal review: EKS-118 value-validation decision pack**

**My conclusion: the pack is useful and the central diagnosis is persuasive. EKS has not yet demonstrated that it improves PublicDigit delivery. The evidence supports pausing EKS feature development and testing its value only through one properly governed, real-task pilot.**

I agree with the pack's correction of the earlier usage figures. In particular, it separates the four real Organisation development briefings from three implementation test runs, and corrects the number of plans recording a delivered briefing to eight.&#x20;

Eingefügter Text(20261209-054916).txt



### **1. What the evidence establishes**

The most important evidence is not the briefing count. It is the S-5 Steps 6–8 plan's explicit statement that the briefing supplied 30 critical Organisation items, but none was a decision for those steps; the governing records supplied every design answer. That is a concrete example of a briefing being delivered without contributing relevant decision knowledge.&#x20;

Eingefügter Text(20261209-054916).txt



The evidence supports these conclusions:

- **PKS package coverage is the immediate bottleneck.** EKS cannot deliver decisions that the package does not contain.
- **The current briefing mechanism is not shown to influence implementation.** Eight plans recorded briefings, but the pack does not demonstrate that those briefings determined design choices.
- **The Slice 1–2 work improved traceability and diagnostic assurance**, not demonstrated product delivery. Pinned sources and execution identity help establish what produced a briefing; they do not establish that the briefing was useful.
- **The Membership package is not ready to support a pilot as authoritative knowledge.** Its 13 briefings came from a non-authoritative draft.&#x20;

  Eingefügter Text(20261209-054916).txt



One qualification matters: `agent_use: "not observed"` means the log cannot establish whether the agent consumed the briefing. It does not prove that the agent never read it. Likewise, the one explicit S-5 example is strong evidence of irrelevance for that task, but it does not prove that every briefing was useless.

I would therefore phrase the finding as **"EKS has not demonstrated material contribution to PublicDigit development"**, rather than the absolute claim "EKS is not helping at all."

### **2. My assessment of the proposed decisions**

| Decision                    | My recommendation                                                           | Reason                                                                      |
| --------------------------- | --------------------------------------------------------------------------- | --------------------------------------------------------------------------- |
| Slice 2                     | Accept as a diagnostic foundation, with recorded limitations                | Its value is traceability and honest reporting, not proven delivery impact. |
| Pause G-3                   | Accept                                                                      | More selection engineering cannot solve missing package content.            |
| Slice 3                     | Do not authorise                                                            | No demonstrated need or value justifies expanding the implementation.       |
| Pilot                       | Approve the design in principle, not execution yet                          | A real task and an authoritative package are prerequisites.                 |
| PKS curation                | Authorise only after selecting the task and defining its bounded source set | PKS must own content and authority; EKS must not manufacture decisions.     |
| Scorecard                   | Approve with refinements below                                              | One task can establish feasibility, not causal effectiveness.               |
| Record the pack and reviews | Approve recording after factual and placement checks                        | Preserve the decision trail, including limitations and review independence. |

The Slice 2 acceptance must remain narrow. It must not be interpreted as approval of all G-3 work, a claim of execution reproducibility, or validation of package-drift detection. The unreadable-directory limitation and the package-drift semantic limitation must remain visible. In particular, `drifted` must not be treated as evidence that the package's substantive knowledge changed.&#x20;

Eingefügter Text(20261209-054916).txt



### **3. Which task should be piloted?**

The pack correctly identifies a sequencing issue: **S-5 Step 9 is the next Organisation task in the reported Session A sequence; MEM-12 follows S-5.** It also reports that Step 9 is not yet authorised.&#x20;

Eingefügter Text(20261209-054916).txt



My recommendation is:

1. Do not select MEM-12 merely because Membership was previously preferred. Its package is not authoritative, and it is not the next task in the reported sequence.
2. Treat S-5 Step 9 as the leading pilot candidate, subject to verification of the current Session A state and a separate Principal GO for that PublicDigit task.
3. Before the pilot, have PKS prepare a task-bounded package from the governing S-5 records. An independent reviewer must verify it against those records.
4. If Step 9 is no longer the next eligible task, stop and return to the Principal. Do not silently substitute MEM-12 or invent a synthetic pilot task.

**Important boundary:** the EKS pilot must not become a reason to delay or alter PublicDigit's authorised delivery sequence. PublicDigit task authority and EKS evaluation authority are separate.

### **4. Improve the pilot before authorising it**

The three proposed criteria are a good starting point, but I would add two safeguards:

- **Baseline:** preserve the task's existing governing plan and decisions as the comparison baseline. Do not credit the briefing for decisions already settled by those records.
- **Attribution:** record separately whether a useful decision was already in the governing task records, was newly surfaced by the package, or was not available at all. Otherwise, a package may appear useful simply because it repeats what the implementation team already knew.

The one-task pilot should report:

- what the package added beyond the task's existing plan and governing records;
- which specific package items actually informed decisions;
- what required knowledge was missing;
- whether any delivered knowledge was wrong, stale, irrelevant or unused;
- independent review findings attributable to missing, misread or unapplied knowledge;
- human preparation and review effort.

One successful task would show that the workflow can be useful under those conditions. It would **not** prove that EKS generally improves productivity, reduces rework, or scales across contexts. A failed task would be a reason to inspect the cause before deciding whether the problem is PKS content, delivery, agent consumption or implementation.

## **Who should act now?**

**You, as Principal Product Owner and Human ARB Chief, should act first.** Neither the EKS implementer nor Session A should decide whether EKS continues, whether the pilot runs, or which task is selected.

My recommended direction is:

- Accept Slice 2 as a diagnostic foundation, subject to the stated limitations.
- Pause G-3 development. No Slice 3.
- Keep Session A's PublicDigit work independent and governed by its existing authority.
- Make S-5 Step 9 the provisional pilot candidate, not an authorised task.
- If you want to test EKS value, authorise the bounded PKS curation step separately. Do not authorise EKS implementation work as part of that step.

## **Prompt instructions for the next step**

The following is the commission I recommend sending to the PKS curator **after you explicitly select the pilot and authorise curation**. It is deliberately not a commission to EKS to build more features.

# Commission — Prepare a task-bounded PKS knowledge package for the EKS value pilot

**From:** Principal Product Owner / Human ARB Chief\
**To:** PKS Curator\
**Purpose:** Prepare the authoritative task-specific knowledge package required for one controlled EKS value-validation pilot.

## 1. Preconditions

Do not begin until the Principal has explicitly confirmed:

- the selected pilot task;
- that the task is eligible and has the required PublicDigit authority;
- the PKS curation commission;
- the permitted source records and repository write boundary.

The provisional candidate is **PublicDigit S-5 Step 9 (Organisation)**. Its current authorisation status must be verified against the latest authoritative Session A records. This commission does not grant GO for Step 9 or any implementation.

If S-5 Step 9 is no longer the next eligible task, stop and report the evidence. Do not substitute MEM-12 or another task without a new Principal decision.

## 2. Scope

Curate only the knowledge required by the selected task.

For S-5 Step 9, identify the task's approved plan, its governing decision records and the accepted ADRs it actually cites. Verify the exact relevant decision rows and their current authority status. Do not assume that a numerical range of decision IDs is automatically in scope.

Include:

- applicable accepted decisions;
- binding rules and constraints;
- relevant accepted architectural decisions;
- explicit dependencies and prerequisites;
- supersession relationships;
- unresolved gaps and conflicts.

Exclude:

- discovery notes and brainstorming;
- proposals not accepted by the relevant authority;
- draft recommendations;
- decisions outside the task's bounded context;
- any material whose authority cannot be established.

## 3. Authority and provenance

For every included item, preserve:

- canonical source path;
- exact source identity and version;
- decision or record identifier;
- current authority status;
- applicable scope;
- superseding decision, where applicable.

Never upgrade a proposal, draft or discovery note into an accepted decision.

Never infer task authority from package inclusion. The task's own GO and conditions remain authoritative.

## 4. Gaps and conflicts

Do not fill gaps by interpretation or invention.

Record:

- missing governing knowledge;
- contradictory records;
- ambiguous authority;
- unresolved dependencies;
- superseded decisions that might otherwise mislead the implementer.

Escalate material conflicts to the Principal rather than resolving them yourself.

## 5. Independent review

Prepare the package for a separate reviewer who did not curate it.

The reviewer must verify:

- completeness against the task's cited governing sources;
- accuracy of each extracted decision and constraint;
- authority status and supersession;
- provenance and source identity;
- correct treatment of gaps and conflicts;
- absence of unauthorised or out-of-scope material.

The reviewer must report findings independently. The curator must not write the review commission or determine the review verdict.

## 6. Deliverables

Prepare:

1. the proposed task-bounded PKS package;
2. a source-to-package coverage matrix;
3. a list of excluded and unresolved material with reasons;
4. an authority and provenance report;
5. a review-ready verification checklist.

Do not modify the existing Organisation or Membership packages unless separately authorised.

Do not implement EKS features, change G-3, add ranking, create attestations, alter schemas, or modify PublicDigit application code.

Do not commit, push, merge or deploy.

## 7. Stop condition

Return the proposed package and evidence to the Principal.

**STOP.** The package is not approved for use until the independent review is complete and the Principal explicitly approves it for the pilot. The pilot itself requires its own explicit authorisation.

## **Final recommendation**

I would not close EKS permanently today. I would **freeze its development and make it earn continuation through one real, properly controlled PublicDigit task**. If the package cannot supply relevant knowledge, or the briefing still contributes nothing, stop investing in EKS delivery and redirect the effort to PublicDigit.

The immediate decision is yours: whether to run that one pilot or park EKS. Neither decision should alter Session A's independent PublicDigit authority.&#x20;
