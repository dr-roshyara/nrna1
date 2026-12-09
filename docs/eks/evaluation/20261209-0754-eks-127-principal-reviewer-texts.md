# EKS-127 — Principal Reviewer texts (verbatim)

Recorded under EKS-127, the Principal's decision of 2026-12-09 (G-3 decision record §12), as a G-3 record at the Q-7 interim location (§7). Verbatim, not rewritten; sha256 of the text below: `9788bff0bd9f85ad7a2992acf4801377f0e6954f393acb7a99e9c65f37f69c10`. Six texts relayed by the Principal on 2026-12-09, in order: (1) forensic commission, (2) the Communication First amendment, (3) analysis of the forensic report with the reverse-test commission, (4) analysis of the reverse test with the independent-review commission, (5) the note "Partially — but not as a complete …", (6) the decision-execution prompt. The IDs "EKS-119" and "EKS-124" in them were already taken; the Principal confirmed EKS-127.

---

## Text 1

# **Principal Reviewer assessment: Why is EKS not supporting PublicDigit?**

**This new evidence changes the emphasis of my earlier assessment. I would no longer investigate PKS package coverage alone. We now have a second, potentially more fundamental problem: EKS is not demonstrably connected to the actual engineering work performed by Session A.**

My current assessment is that there are at least two distinct failure areas:

1. **Knowledge architecture and content:** EKS may not have the right knowledge, at the right level of granularity, for the task being implemented.
2. **Communication and operational integration:** even when EKS prepares a briefing, there is no demonstrated mechanism ensuring that the implementing agent receives, understands, applies and reports the relevant knowledge during implementation.

These failures can coexist. Improving the package will not solve a broken communication path. Improving communication will not make missing or irrelevant knowledge useful.

The new report gives us evidence to investigate both.&#x20;

Eingefügter Text(20261209-061213).txt



## **1. The most important new evidence**

Session A's answers are particularly important because they come from the people doing the actual PublicDigit engineering.

The Step 9 independent reviewer explicitly reported that it did not use EKS. It based its conclusions on code, plans, decision records, evidence files and its own tests. Session A also confirmed that EKS was primarily a planning-stage cross-check, not a source of design decisions.&#x20;

Eingefügter Text(20261209-061213).txt



Consider what this means:

| Engineering stage     | What we know about EKS                                                                 |
| --------------------- | -------------------------------------------------------------------------------------- |
| Task planning         | EKS briefing sometimes recorded in the plan.                                           |
| Design decisions      | No demonstrated case where EKS supplied a decisive new answer.                         |
| Slice implementation  | No fresh EKS briefing for the individual slices reported.                              |
| Independent review    | The Step 9 reviewer explicitly did not use EKS.                                        |
| Test and verification | Session A relied on its own tests and governing records.                               |
| Feedback to EKS       | No demonstrated systematic feedback from agent consumption or implementation outcomes. |

This is a serious architectural observation.

**EKS currently appears to operate beside the engineering workflow rather than as an integrated part of it.**

The briefing may be produced, but production of a briefing is not the same as communication with an AI engineering agent.

## **2. Is the EKS architecture wrong?**

I would not declare the whole architecture wrong. Its conceptual separation is still defensible:

- PKS owns product-specific decisions and knowledge.
- EKS owns reusable engineering knowledge, packaging, routing and delivery mechanisms.
- The engineering agent consumes applicable knowledge and performs the work.
- The Principal retains decision authority.

However, we have not demonstrated that this conceptual architecture works operationally.

I see five architectural questions that need investigation.

### **A. Is the knowledge model too coarse?**

The Organisation package contains general Organisation decisions. But the S-5 task needed decisions specific to its own steps.

A context-level package can be complete in its own terms and still be inadequate for a particular engineering task.

We need to establish whether EKS needs to distinguish:

- bounded-context knowledge;
- task-specific governing decisions;
- implementation constraints;
- cross-context dependencies;
- reusable engineering principles;
- task authority and execution permissions.

The distinction matters because a task may need knowledge from multiple contexts, while the task itself still has only one authoritative plan and one permission boundary.

### **B. Is the briefing architecture wrong?**

The reported behaviour suggests a static, whole-package briefing rather than a genuinely task-aware knowledge delivery mechanism.

The current G-3 work was intended to improve task-conditioned selection, but it was paused. We should not assume that ranking alone would solve the problem.

We need to ask whether the fundamental interaction is wrong:

- Is the agent expected to request knowledge?
- Does EKS push knowledge into the agent's context?
- Is the agent given a package only once during planning?
- Can the agent retrieve a missing decision during implementation?
- Can it distinguish authoritative decisions from explanatory material?
- Can it identify a conflict and ask for clarification?

These are architectural contract questions, not merely CLI implementation questions.

### **C. Is EKS disconnected from the actual engineering lifecycle?**

This is my strongest hypothesis.

The reported workflow is approximately:

**PublicDigit task and plan**

**EKS briefing generated**

**Briefing copied into plan**

**Actual implementation and review**

EKS consumption and feedback not demonstrated

The missing part is the operational connection between the briefing and the agent's actual decisions.

A successful EKS architecture should not merely produce a document. It should make relevant knowledge available at the moment it is needed, preserve authority and provenance, and enable the agent to explain which knowledge it applied.

### **D. Is the communication contract incomplete?**

We need to distinguish four events:

1. EKS prepared knowledge.
2. The agent received knowledge.
3. The agent understood and applied knowledge.
4. The resulting implementation was consistent with that knowledge.

The current evidence mostly measures the first event and occasionally records the second. It does not reliably measure the third or fourth.

The `agent_use: "not observed"` field is not a communication protocol. It is an absence of observation.

### **E. Is there a missing feedback loop?**

EKS should potentially learn from implementation outcomes:

- Which knowledge was useful?
- Which knowledge was missing?
- Which knowledge was misleading?
- Which decisions were already known to the agent?
- Which architectural conflicts were detected?
- Which review findings could have been prevented?

Without this feedback, EKS cannot systematically improve its knowledge delivery.

These are hypotheses to test, not findings already established.

## **3. My preliminary root-cause model**

Principal Reviewer assessment — hypotheses requiring forensic verification

| Potential cause                                | Current assessment                       |
| ---------------------------------------------- | ---------------------------------------- |
| PKS content incomplete for task                | Strong evidence                          |
| Context-level packaging too coarse             | Plausible                                |
| Task-to-knowledge routing inadequate           | Plausible; not yet fully tested          |
| Agent communication/integration missing        | Strong concern                           |
| Knowledge consumption not observable           | Confirmed limitation of current evidence |
| Feedback from implementation to EKS missing    | Strong concern                           |
| Overall PKS/EKS separation concept invalid     | Not established                          |
| G-3 implementation alone can solve the problem | Not established; unlikely                |

**My provisional conclusion:** the most likely problem is not simply that EKS has bad architecture. It is that the current architecture and implementation do not yet provide a complete, verified knowledge-delivery lifecycle between PKS, EKS and the engineering agent.

We must investigate this before designing another EKS feature.

## **4. Commission to the EKS session: forensic architecture and communication investigation**

I recommend sending the following prompt to the EKS session. This is a new investigation, not authorisation to resume G-3 or implement a solution.

# EKS-119 — Forensic investigation: Why is EKS not supporting PublicDigit engineering?

**From:** Principal Product Owner / Human ARB Chief\
**To:** EKS session\
**Role:** Principal DDD Architect, senior AI engineer, software architecture researcher and independent technical investigator\
**Priority:** High\
**Mode:** Read-only investigation. No implementation authority.

## 1. Central research question

We have developed EKS with the intention that it should support AI-assisted PublicDigit engineering.

However, the evidence from Session A and its independent reviewer shows that EKS has not demonstrated material contribution to actual PublicDigit development.

The engineering agent reports that:

- it sometimes receives an EKS briefing during planning;
- the briefing has not supplied decisive design knowledge;
- implementation and independent review rely on PublicDigit's own plans, decision records, source code and tests;
- it did not use EKS in its latest independent review;
- EKS has not been part of the actual slice-by-slice engineering work.

**Find out WHY.**

Do not assume the problem is merely missing PKS content.

Investigate whether:

1. the conceptual EKS/PKS architecture is incorrect or incomplete;
2. the knowledge model and package structure are inadequate;
3. the task-to-knowledge routing mechanism is inadequate;
4. the communication contract between EKS and the AI engineering agent is missing or incorrect;
5. EKS is not integrated into the actual engineering lifecycle;
6. the agent cannot reliably consume, query, apply and report EKS knowledge;
7. the feedback loop between engineering outcomes and EKS is missing;
8. or several of these problems interact.

Your job is to establish the root causes with repository and workflow evidence.

## 2. Governing constraints

The following boundaries are mandatory:

- G-3 is paused.
- Slice 2 is accepted only as a diagnostic foundation.
- No Slice 3.
- No ranking implementation.
- No attestation or classification implementation.
- No package curation or modification.
- No PKS schema or package contract changes.
- No PublicDigit application changes.
- No Session A charter changes.
- No changes to EKS architecture, ADRs, plans, instructions or tools.
- No commits, pushes, merges or deployments.

Do not revive previously rejected or deferred implementation proposals.

You may inspect code, ADRs, documentation, instructions, package examples, briefing outputs, plans, task records and relevant logs. Do not modify them.

Return recommendations to the Principal. The Principal alone decides whether any design or implementation work is authorised.

## 3. Reconstruct the intended architecture

Read the governing EKS and PKS architecture documents, accepted ADRs, decisions, engineering instructions and relevant implementation.

Establish the intended responsibilities and contracts of:

- PKS;
- EKS;
- the knowledge package;
- task and plan;
- briefing generator;
- AI engineering agent;
- agent working context;
- implementation and testing;
- independent review;
- feedback and knowledge evolution;
- Principal authority.

Produce an architecture diagram and a written explanation.

For every component and interface, state:

1. What it is responsible for.
2. What information it receives.
3. What information it produces.
4. Who consumes that information.
5. How authority and provenance are preserved.
6. How success or failure is observed.
7. Whether the intended contract is implemented, partially implemented, or absent.

Identify differences between the accepted architecture and actual implementation.

Do not treat an architectural proposal as an implemented capability.

## 4. Reconstruct the actual engineering communication path

Trace real PublicDigit tasks from beginning to end.

At minimum inspect the S-5 parent plan, Steps 6–8 and Step 9 records, the reported EKS briefings, Session A's reports and the independent review.

Trace these stages separately:

A. Task creation and task authority.

B. Plan preparation.

C. Identification of the bounded context and relevant knowledge.

D. EKS invocation and briefing generation.

E. Delivery of the briefing to the engineering agent.

F. Agent understanding and use of the briefing.

G. Design decisions.

H. Implementation and tests.

I. Independent review.

J. Feedback to EKS and PKS.

For each stage identify:

- the actual actor;
- the actual input;
- the actual output;
- the relevant repository artifact;
- whether the next stage receives the output;
- whether the transition is automated, manual or absent;
- what evidence proves the transition occurred.

Do not infer that a briefing was consumed merely because it was copied into a plan or made available in a repository.

## 5. Investigate the communication architecture

Treat this as a central research question, not a minor implementation detail.

Investigate the following possible communication models without implementing them:

### Model A — Document delivery

EKS prepares a knowledge briefing and the agent receives it as part of the task plan.

### Model B — Context injection

EKS prepares relevant knowledge and it is deliberately inserted into the agent's working context before engineering begins.

### Model C — On-demand knowledge retrieval

The agent can request authoritative knowledge from EKS when a question or uncertainty arises during implementation.

### Model D — Continuous task-aware assistance

EKS supports the agent across planning, design, implementation, testing and review, while preserving task authority and recording knowledge use.

For each model assess:

- suitability for PublicDigit;
- architectural complexity;
- reliability;
- context-window and information-noise implications;
- authority and provenance risks;
- latency and operational cost;
- ability to detect missing knowledge;
- ability to observe actual consumption;
- ability to support independent verification.

Do not assume the most sophisticated model is best. Identify the minimum viable communication contract that could provide measurable value.

Determine whether the present system implements any of these models fully.

## 6. Investigate the knowledge architecture

Establish whether the current context-level package model is adequate for real engineering tasks.

Investigate the distinction between:

- bounded-context knowledge;
- task-specific decisions;
- accepted product rules;
- cross-context dependencies;
- reusable engineering knowledge;
- implementation constraints;
- task authority and permissions;
- unresolved questions and conflicts.

Determine whether a task needs knowledge from more than one bounded context.

Determine whether the current package and briefing architecture can express that need without confusing ownership or authority.

Investigate whether a task-specific knowledge view is needed, or whether the existing package architecture can provide it with a better delivery contract.

Do not modify PKS or EKS schemas.

## 7. Investigate the agent-consumption problem

Determine what an AI engineering agent actually needs to consume EKS knowledge reliably.

Consider:

- explicit knowledge references;
- machine-readable and human-readable representations;
- authority labels;
- source and version identity;
- applicability conditions;
- conflicts and supersession;
- required acknowledgement;
- recording which items influenced a decision;
- requesting missing knowledge;
- refusal when authoritative knowledge is absent;
- recording when the agent deliberately does not use a supplied item.

Distinguish between:

1. knowledge available to the agent;
2. knowledge visible in its working context;
3. knowledge understood by the agent;
4. knowledge applied to a design or implementation decision;
5. knowledge verified in the final outcome.

Identify which of these can currently be observed and how.

Do not claim that a log entry proves cognitive consumption. Design an evidence model that makes the limits of observation explicit.

## 8. Separate the root causes

Classify every finding under one or more of these categories:

- **A — Architecture:** incorrect or incomplete conceptual boundaries, components or contracts.
- **K — Knowledge:** missing, incorrect, stale or poorly structured knowledge.
- **R — Routing:** failure to identify the knowledge applicable to a task.
- **C — Communication:** failure to deliver knowledge to the agent at the right time and in a usable form.
- **I — Integration:** failure to connect EKS to the real engineering workflow.
- **O — Observability:** inability to establish what the agent received and used.
- **F — Feedback:** inability to learn from implementation and review outcomes.
- **G — Governance:** authority, permission or approval ambiguity.

For each finding provide:

- evidence;
- classification;
- severity;
- causal explanation;
- competing explanations;
- confidence;
- what evidence would falsify the finding.

Do not use the same symptom as proof of multiple independent root causes without explaining the causal relationship.

## 9. Compare intended and actual engineering workflows

Create two diagrams:

1. Intended EKS-supported PublicDigit engineering workflow.
2. Actual observed PublicDigit engineering workflow.

Identify every missing or weak interface between them.

The diagrams must make clear where knowledge is created, selected, delivered, consumed, applied, verified and fed back.

Identify the earliest point at which the current workflow fails to provide a demonstrated EKS contribution.

## 10. Recommend a target architecture, but do not implement it

Provide a conceptual target architecture that answers:

- What should PKS provide?
- What should EKS do?
- How should EKS communicate with an AI engineering agent?
- How should the agent retrieve knowledge during implementation?
- How should authority be preserved?
- How should knowledge use be recorded?
- How should missing knowledge be reported?
- How should review findings feed back into the knowledge system?

Compare at least two realistic alternatives.

State explicitly which existing architecture decisions should remain unchanged, which require reconsideration, and which questions remain unresolved.

Do not issue an ADR or modify an existing ADR. Any proposed architecture change must be presented to the Principal as a recommendation with evidence.

## 11. Define a validation experiment

Design a minimal experiment capable of distinguishing:

- a PKS content problem;
- an EKS selection problem;
- a communication problem;
- an agent-consumption problem;
- an implementation problem.

Use a real PublicDigit task only if it becomes independently authorised and eligible.

Do not delay or alter Session A's work for the experiment.

Define:

- baseline;
- controlled inputs;
- what the agent receives;
- what the agent must report;
- evidence of actual knowledge application;
- independent review;
- outcome measures;
- failure criteria;
- attribution rules.

A successful briefing alone is not a success criterion.

One task may demonstrate feasibility but cannot establish general causal effectiveness.

## 12. Required deliverables

Produce:

1. Executive diagnosis.
2. Intended architecture reconstruction.
3. Actual workflow reconstruction.
4. Architecture and communication diagrams.
5. Root-cause register with evidence.
6. PKS/EKS/agent responsibility and interface analysis.
7. Comparison of alternative communication architectures.
8. Proposed target architecture.
9. Minimal validation experiment.
10. Prioritised recommendations.
11. Questions requiring Principal decisions.

For every conclusion label it as:

- verified fact;
- reported fact;
- interpretation;
- hypothesis;
- recommendation;
- unresolved question.

Cite exact repository paths, ADR sections, decision IDs, plan sections, code symbols and test evidence.

Explicitly disclose where evidence is unavailable.

## 13. Independent reasoning requirement

Do not defend EKS merely because you helped design or implement it.

Do not assume that the current architecture is correct.

Do not assume that adding more features will solve the problem.

Do not assume PKS is the only bottleneck.

Do not confuse a successful technical briefing with useful engineering communication.

Consider whether EKS is currently solving the wrong problem, communicating at the wrong time, using the wrong interface, or operating outside the actual agent workflow.

Challenge your own conclusions and identify alternative explanations.

## 14. Stop condition

Return the complete investigation and recommendations to the Principal.

Do not implement any recommendation.

Do not restart G-3.

Do not modify PublicDigit or Session A.

**STOP and await the Principal's architectural decision.**

## **5. What I want the investigation to establish**

There is one distinction I want the EKS session to take especially seriously:

**EKS is not successful merely because an agent can access a knowledge package. It is successful only if the architecture enables the agent to obtain the right authoritative knowledge, at the right time, apply it correctly, and expose enough evidence for independent verification.**

I would not yet approve a new EKS communication mechanism, a new package format, or another G-3 slice. First we need the forensic diagnosis.

The question is no longer simply whether EKS has enough knowledge. It is whether **PKS → EKS → AI engineering agent → PublicDigit implementation → verification → knowledge feedback** is a functioning architecture at all.

---

## Text 2

Absolutely. I agree, and I would make this a **fundamental architectural principle of EKS**.

We should not begin by testing whether EKS improves PublicDigit engineering. We must first establish that EKS can communicate reliably with an AI engineering agent.

Even a simple **Hello World test** must prove the communication contract before we introduce complex knowledge packages, DDD decisions or implementation tasks.

## **1. The correct development sequence**

1. **Communication foundation**

   EKS sends a message to the engineering agent; the agent receives it, acknowledges it and returns a response.

   First prerequisite
2. **Knowledge exchange**

   EKS sends a small, identifiable knowledge item. The agent demonstrates that it can read and report its content accurately.
3. **Authority and provenance**

   The agent identifies the source, version, authority and applicability of the knowledge.
4. **Knowledge application**

   The agent uses a supplied instruction to solve a simple controlled engineering problem.
5. **PublicDigit pilot**

   Only after the preceding stages pass do we test a real, authorised PublicDigit task.

## **2. What the Hello World test must prove**

I would define the minimum communication contract as follows:

| Step          | Required proof                                                        |
| ------------- | --------------------------------------------------------------------- |
| 1. Send       | EKS sends a unique message ID and payload.                            |
| 2. Receive    | Agent confirms receipt of that exact message ID.                      |
| 3. Understand | Agent accurately repeats a known test value.                          |
| 4. Respond    | Agent sends a structured response to EKS.                             |
| 5. Correlate  | EKS associates the response with the original message.                |
| 6. Verify     | Independent test confirms that the exchange is complete and accurate. |

A successful process exit or a generated briefing file is not sufficient. We need evidence of an actual round trip.

## **3. My important architectural distinction**

We must not confuse three different interfaces:

- **Repository communication:** EKS writes a document that an agent could read.
- **Agent-context communication:** the document is actually made available to the running agent.
- **Agent interaction:** the agent acknowledges, processes and responds to the message.

These are three different capabilities. Our present evidence does not establish that the complete chain exists.

## **4. Revised instruction to the EKS session**

I would send this as an immediate clarification to the EKS-119 commission.

# EKS-119 Amendment — Communication First Principle

**Principal architectural direction**

Before investigating whether EKS improves PublicDigit engineering, establish whether EKS can communicate reliably with an AI engineering agent.

This is a prerequisite, not an optional part of the investigation.

## 1. Fundamental principle

No knowledge architecture, package-selection mechanism, DDD integration or PublicDigit pilot can demonstrate value unless EKS can reliably communicate with the AI engineering agent that performs the work.

Communication must be proven first.

Even a minimal Hello World exchange must work before more complex capabilities are evaluated.

## 2. Investigate the actual communication mechanism

Establish exactly how EKS communicates with an AI agent.

Determine:

- whether EKS can send a message to an active agent;
- whether the agent actually receives it;
- whether the agent can acknowledge receipt;
- whether the agent can process the payload;
- whether the agent can respond through a defined interface;
- whether the response can be correlated with the original message;
- whether the exchange can be independently verified.

Identify the actual software components, interfaces, commands, protocols, files, hooks or orchestration mechanisms involved.

Do not assume that writing a Markdown briefing file constitutes communication.

Do not assume that an agent reading repository instructions constitutes an EKS-initiated communication exchange.

## 3. Define a minimum Hello World communication contract

Design a minimal protocol with:

1. Unique message identifier.
2. Sender identity.
3. Recipient or agent-session identity.
4. Message type.
5. Payload.
6. Correlation identifier.
7. Receipt acknowledgement.
8. Agent response.
9. Exchange outcome.

Define how failures, timeouts, duplicate messages and incomplete exchanges are represented.

The protocol must not confer product decision authority.

## 4. Establish the communication test

Design a read-only or isolated test that proves the following round trip:

EKS → AI engineering agent → EKS.

The agent must:

- receive the exact test message;
- identify its message ID;
- accurately report a known test value;
- return a correlated response.

An independent verifier must establish that the exchange occurred and that the response matches the expected contract.

A simulated response, manually copied response or pre-written output must not count as a successful live communication test.

If the current environment cannot support a live test, explain exactly which capability is missing and what evidence would be required.

## 5. Separate the capabilities

Evaluate these independently:

A. Message transport.

B. Agent/session discovery and addressing.

C. Payload delivery.

D. Acknowledgement and response.

E. Correlation and observability.

F. Knowledge interpretation and application.

G. Authority and provenance.

Do not treat success in one capability as proof of the others.

## 6. Investigation order

Use this order:

1. Reconstruct the existing EKS-to-agent communication mechanism.
2. Identify missing or broken interfaces.
3. Define the minimum Hello World contract.
4. Identify how it could be tested in the current environment.
5. Report whether a live round trip is technically possible.
6. Only then investigate knowledge delivery and PublicDigit integration.

## 7. Authority boundary

This amendment authorises investigation and test design only.

It does NOT authorise:

- implementation of a communication protocol;
- modification of EKS architecture or ADRs;
- modification of PKS packages;
- G-3 resumption;
- PublicDigit application changes;
- changes to Session A;
- commits, pushes, merges or deployments.

Return the findings, proposed protocol and test plan to the Principal.

**STOP. Await explicit implementation authority.**

## **5. My recommendation**

I would make this the first EKS milestone:



Milestone 1

**EKS ↔ AI Agent: verified Hello World communication**



Only after that succeeds should we test whether the agent can consume authoritative PKS knowledge.

This gives us a clean diagnostic sequence:

**Can EKS communicate? → Can the agent understand? → Can it apply knowledge? → Does that improve PublicDigit engineering?**

If the first answer is no, developing more knowledge-selection features is premature.

---

## Text 3

# **Principal Reviewer analysis — EKS agent-path forensic report**

**This is the most important architectural finding in the EKS investigation so far.** The report has identified a specific structural problem: EKS participates at the planning gate, but it is not integrated into the subsequent engineering lifecycle.

I agree with the investigator's correction to my earlier Communication First interpretation. The evidence does not justify saying that forward communication is broken. It shows that the agent can pull a briefing from EKS and receive it in its working context. What is missing is systematic integration into engineering work and a return path for acknowledgement, knowledge-use evidence and feedback.&#x20;

Eingefügter Text(20261209-062708).txt



## **1. What the report establishes**

## **Actual EKS integration**

**Planning**

EKS briefing can be requested and received

**Design and implementation**

No demonstrated EKS integration

**Testing and independent review**

No demonstrated EKS integration

**Feedback to EKS / PKS**

No return interface

The report's figures are significant:

- 34 of 40 plans carried a briefing line.
- Only eight recorded a delivered briefing.
- The 177 S-5 slice commits did not pass through EKS.
- Tests and independent reviews did not use EKS as part of their reported workflow.
- The observation log records preparation, not agent acknowledgement or knowledge application.&#x20;

  Eingefügter Text(20261209-062708).txt



This means we have two different failures, not one:

| Failure                        | What it means                                                                 | Evidence |
| ------------------------------ | ----------------------------------------------------------------------------- | -------- |
| Knowledge failure              | A delivered briefing did not contain the decisions required by S-5 Steps 6–8. | Strong   |
| Integration failure            | The engineering workflow does not invoke EKS beyond planning.                 | Strong   |
| Feedback/observability failure | EKS cannot establish what the agent used or learned from implementation.      | Strong   |

## **2. My assessment of the six root causes**

**RC-1 — Missing task decisions in the package:** Strongly supported for Steps 6–8. The package's 30 critical items did not supply the decisions that the task needed.

**RC-2 — EKS only at planning:** Strongly supported. The rule and hook are planning-oriented. EKS does not participate in the reported slice implementation, testing or review workflow.

**RC-3 — Wrong knowledge granularity:** A serious architectural hypothesis. The package is organised around a bounded context, while engineering work is organised around a task and its governing decisions. These may not be the same knowledge boundary.

**RC-4 — No return path:** Confirmed as a missing capability in the inspected implementation. The plan contains free-text contribution records, but there is no machine-correlated acknowledgement or feedback event.

**RC-5 — Routing limitation:** Supported by the reported path-resolution refusals. However, a refusal is not automatically a defect: if no authorised package exists, refusing may be correct.

**RC-6 — EKS duplicates what Session A already knows:** This is the most consequential hypothesis, but it is not yet proven. Session A may already have a better task-specific knowledge view through its plan, decision register and reviews. If so, EKS's current context-level briefing adds little or nothing.

The investigator correctly avoids treating RC-1 and RC-3 as independent evidence: one may be the symptom and the other its architectural cause.&#x20;

Eingefügter Text(20261209-062708).txt



## **3. My most important architectural conclusion**

I would preserve the conceptual PKS/EKS separation for now. I would, however, challenge the **current EKS delivery model**.

The present model appears to be:

- PKS stores context-level authoritative knowledge.
- EKS generates a context-level briefing.
- The agent requests that briefing while preparing a plan.
- The agent then uses its task plan and governing records to carry out the work independently.

The critical question is whether EKS adds anything beyond the task's own authoritative records.

The report's T1 proposal is therefore interesting: generate the task briefing from the plan's cited governing decisions, with the context package supplying additional dependencies. This may be more useful than ranking a coarse package.

But T1 is a hypothesis, not a decision. We should not redesign the architecture before the reverse test.

## **4. What should happen next?**



My recommendation

**Run the read-only reverse test first.**



I would not authorise the `eks:ack` implementation yet.

Why?

- The forward pull and delivery path already has evidence.
- An acknowledgement command would improve observability, but would not fix missing knowledge.
- It would not make EKS participate in slice implementation.
- It would not establish whether the task's own plan is already a better knowledge source.
- It would create implementation work before we know whether the underlying product architecture provides incremental value.

The reverse test can resolve the most important uncertainty without changing code or delaying Session A.

## **5. Prompt for the next EKS session**

I recommend a narrowly scoped investigation: **EKS-118 reverse knowledge-coverage test — RC-1 and RC-6**. The report says EKS-119 is already allocated to the SessionStart hook repair, so the session must check the decision register and obtain a genuinely unused identifier rather than inventing one.

# Principal Commission — Reverse Knowledge-Coverage Test for EKS and PublicDigit

**Investigation:** Reverse test of RC-1 and RC-6\
**Identifier:** To be assigned after checking the authoritative EKS decision and investigation registers. EKS-119 is already allocated; do not reuse it or invent a conflicting ID.\
**Mode:** Strictly read-only\
**Purpose:** Determine whether EKS supplied relevant task knowledge to S-5 Steps 6–8, and whether the task's own governing plan and citations already constituted a more complete knowledge briefing.

## 1. Research questions

Answer two questions with repository evidence.

**RQ-1 — RC-1: Package coverage**

Did the Organisation package contain any of the authoritative decisions actually cited by the S-5 Steps 6–8 plan?

If not, establish exactly which decisions were absent and whether the package could nevertheless have supplied relevant supporting knowledge.

**RQ-2 — RC-6: Incremental EKS value**

Would the S-5 Steps 6–8 plan, together with its cited governing records, have supplied the engineering agent with all the authoritative task knowledge required for that work?

Would the EKS briefing have added any relevant knowledge beyond those records?

Do not assume the answer is yes merely because the plan cites decisions. Verify the actual content, applicability and authority of those sources.

## 2. Freeze the evidence

Identify and record the exact versions of:

- `docs/plans/20261208-0707-s5-steps6-8-guards-recovery-faults-plan.md`;
- `docs/knowledge/portal/packages/organisation.yaml`;
- the briefing record and output for the relevant Steps 6–8 briefing;
- the governing Organisation decision register;
- every ADR, plan, rule or other source cited by the Steps 6–8 plan.

Record repository commit identities and relevant source paths.

Use the source versions actually resolved by the original briefing wherever possible. Do not silently substitute current HEAD for historical inputs.

If an original input cannot be recovered, state that limitation and do not claim an exact historical comparison.

## 3. Test RC-1: Package coverage

Extract every decision identifier explicitly cited by the Steps 6–8 plan.

Compare these identifiers against:

- Organisation package entries;
- by-reference entries;
- supersession and authority metadata;
- the actual original briefing output.

Produce a row-by-row matrix:

| Plan-cited decision | In Organisation package? | In delivered briefing? | Authority status | Relevance to task |
| ------------------- | ------------------------ | ---------------------- | ---------------- | ----------------- |

Do not rely only on string matching. Verify decision identity, source and current authority.

Distinguish:

- absent from package;
- present in package but not delivered;
- delivered but irrelevant;
- present by reference;
- superseded or non-authoritative;
- supporting knowledge that is relevant but does not decide the task question.

Determine whether the package contains any knowledge that materially contributes to a Steps 6–8 design or implementation decision.

## 4. Test RC-6: Plan as task-specific knowledge view

Reconstruct the actual design and implementation questions that Steps 6–8 had to answer.

For each question, identify:

- the governing plan statement;
- the decision or rule cited;
- the exact authoritative source;
- the relevant constraints and dependencies;
- whether the cited material actually resolves the question;
- whether further knowledge is required.

Produce a task-question coverage matrix.

Do not assume that a plan citation is sufficient merely because it exists. Read the cited source and verify its substantive applicability.

Check for:

- missing decisions;
- uncited but applicable constraints;
- cross-context dependencies;
- unresolved conflicts;
- superseded decisions;
- implementation-specific rules;
- authority conditions that must remain attached to the task.

Then compare three knowledge sets:

**A.** The task plan and its cited governing records.

**B.** The Organisation package and the briefing actually delivered.

**C.** The union of A and B, with duplicates identified.

Establish what B adds beyond A, what A contains that B lacks, and what neither contains.

## 5. Determine the actual incremental value

Classify every relevant knowledge item as:

1. Already available through the task plan and cited records.
2. Added by the EKS package.
3. Missing from both.
4. Conflicting or superseded.
5. Irrelevant to the task.

Answer:

- Did EKS add a relevant decision?
- Did EKS add a relevant constraint?
- Did EKS expose a dependency the plan had missed?
- Did EKS identify a gap that the task records did not identify?
- Did EKS introduce noise or duplicate existing knowledge?
- Would the engineering agent have made a different or better decision because of EKS?

Do not equate duplication with value.

Do not equate absence from the package with absence from the engineering team's knowledge.

## 6. Test the competing architectural explanations

Assess the following alternatives:

**H1 — PKS package coverage failure:** The context package is missing task-relevant decisions.

**H2 — Knowledge granularity failure:** Context-level packages are not the right primary delivery unit for task-specific engineering.

**H3 — Plan-as-knowledge-view hypothesis:** The task's plan and cited governing records already provide a better task-specific knowledge view.

**H4 — EKS integration failure:** EKS is useful in principle, but the workflow invokes it only at planning time.

**H5 — No incremental EKS value for disciplined Session A work:** Session A's governance and decision records already perform the relevant knowledge function.

For each hypothesis state:

- evidence supporting it;
- evidence against it;
- confidence;
- what additional evidence is needed;
- what observation would falsify it.

Do not generalise the S-5 result to every PublicDigit context or every engineering agent.

## 7. Evaluate the design alternatives

Assess, but do not implement:

**T1 — Plan-derived briefing:** Generate a task briefing from the task's own cited authoritative decisions, supplemented by relevant context-package dependencies.

**T2 — Context-package briefing:** Retain the current context-level package and improve its task relevance.

**T3 — Direct use of task governing records:** For disciplined tasks, use the existing plan and cited records without an EKS briefing.

**T4 — Hybrid approach:** EKS identifies cross-context dependencies, missing knowledge and conflicts while the task plan remains the primary task-specific knowledge view.

Compare usefulness, duplication, provenance, authority, noise, maintenance cost and implementation complexity.

Recommend whether EKS should support Session A, operate only where task records are incomplete, or be parked for this product.

Do not make an architecture decision.

## 8. Independence and review

The investigator is an interested party because it curated and implemented EKS slices 1–2.

Preserve raw evidence and make the analysis reproducible.

Do not present self-review as independent validation.

Prepare the evidence matrices so that a fresh reviewer can independently verify the findings. Disclose model-family and commissioning limitations.

## 9. Required deliverables

Produce:

1. Executive conclusion.
2. Frozen evidence manifest with repository identities.
3. RC-1 package-coverage matrix.
4. RC-6 task-question coverage matrix.
5. A/B/C knowledge-set comparison.
6. Incremental-value analysis.
7. Hypothesis register.
8. T1–T4 architecture comparison.
9. Root-cause conclusion with confidence and limitations.
10. Principal decisions required.

Every conclusion must be labelled verified fact, reported fact, interpretation, hypothesis or recommendation.

Cite exact repository paths, line ranges, decision identifiers and source versions.

## 10. Strict boundaries and stop condition

This is a read-only test.

No code, tests, package, plan, ADR, instructions, hook, schema or PublicDigit changes.

No `eks:ack` implementation.

No G-3 resumption.

No PKS curation.

No Session A changes.

No commits, pushes, merges or deployments.

Return the evidence and recommendation to the Principal and STOP.

The purpose is to determine whether EKS adds real knowledge value beyond the existing PublicDigit task records, not to defend the current EKS design.

## **6. What decisions should follow the test?**

I would use the results to make one of three architectural decisions:

| Test result                                                        | Principal's likely direction                                  |
| ------------------------------------------------------------------ | ------------------------------------------------------------- |
| Plan already contains all required knowledge; EKS adds nothing     | Park EKS for disciplined PublicDigit tasks.                   |
| Plan contains task decisions but misses cross-context dependencies | Investigate the hybrid T4 architecture.                       |
| Plan itself has important knowledge gaps and EKS could fill them   | Investigate task-derived briefings and improved PKS coverage. |

Only after deciding that EKS has a useful role should we authorise a return-path acknowledgement experiment.

**My central recommendation:** do not spend engineering effort making EKS communicate more frequently until we know what additional knowledge it should communicate. First establish its incremental value. Then design the communication mechanism around that value.

That is the distinction between building a technically functioning EKS tool and building an Engineering Knowledge System that genuinely improves PublicDigit engineering.

---

## Text 4

# **Principal Reviewer analysis — EKS reverse knowledge-coverage test**

**My assessment: this is a substantial architectural finding. The investigation has moved beyond the general observation that EKS is not used during implementation. It has identified a specific mismatch between how EKS constructs knowledge packages and where the knowledge for an in-flight engineering task actually resides.**

I agree with the recommendation to investigate this finding independently before changing EKS architecture or instructions.

## **1. What the reverse test establishes**

Strongly supported for S-5 Steps 6–8

The central results are:

| Test                                                | Result                                    |
| --------------------------------------------------- | ----------------------------------------- |
| Decisions cited in the task plan                    | 12                                        |
| Those decisions present in the Organisation package | 0                                         |
| Decisions in the package                            | 40                                        |
| Package decisions selected from                     | Existing Organisation code on main branch |
| Relevant additional briefing item                   | D-288                                     |
| Additional decisive decision supplied by EKS        | 0                                         |
| Briefing items judged unrelated to the task         | 20 of 30                                  |

The report identifies the underlying mechanism: the Organisation package was constructed from decisions cited by existing Organisation code on the main branch. The S-5 implementation existed on a separate worktree branch. Consequently, the package's selection method could not discover the decisions governing that in-flight task.&#x20;

Eingefügter Text(20261209-063434).txt



This is more than an isolated omission by a curator. It is a mismatch between:

- the **knowledge discovery boundary** — existing code on a particular branch;
- the **engineering work boundary** — a task being implemented, potentially before its code exists on the main branch;
- the **authority boundary** — decisions governing the task, regardless of where its implementation code resides.

That is a real architectural weakness in the current selection approach.

## **2. Important distinction: the package was not necessarily badly curated**

I want to distinguish two possible diagnoses:

1. The curator failed to include decisions that should have been included under the package's existing rules.
2. The package's selection rule itself cannot discover the decisions needed by an in-flight task.

The report supports the second explanation.

If a package is constructed by looking backwards from existing code, it is naturally biased toward knowledge already represented in that code. It cannot reliably serve as the complete knowledge view for work that has not yet been implemented or merged.

Calling EKS more frequently would not solve this. The same selection rule would reproduce the same omissions.

## **3. RC-6 is supported, but not fully proven**

The report's comparison is persuasive:

- Nine delivered decisions were already available through the parent S-5 plan.
- D-288 provided relevant supporting knowledge, but the task's own authority, D-512, already excluded production migration.
- The other 20 items were judged unrelated.
- The task's design questions were answered from the plan, cited decisions, evidence and reviews.&#x20;

  Eingefügter Text(20261209-063434).txt



However, there is an important limitation.

The report explicitly says it did not establish whether the task plan and its citations were complete, or whether any knowledge was missing from both the plan and the EKS package. It also did not trace every independent-review finding back to a knowledge cause.

Therefore:

- **Established:** EKS added no decisive knowledge to this particular task.
- **Supported:** the task plan and governing records were the effective knowledge view.
- **Not established:** the task's own knowledge view was complete.
- **Not established:** EKS has no incremental value in other PublicDigit contexts.

That distinction must remain in the final decision record.

## **4. My architectural interpretation**

The most important result is that EKS currently discovers knowledge from the wrong direction for in-flight work.

**Current selection approach**

Existing code on main branch

Decisions cited by that code

Context-level package

**Actual engineering knowledge path**

Authorised task and plan

Task decisions, evidence, dependencies and reviews

Implementation on an active worktree branch

The two paths are not aligned.

My interpretation is that EKS should not assume that existing code is the authoritative discovery mechanism for task knowledge. The task plan and its governing records may be a more appropriate starting point.

However, we should not jump directly to T1 or T4. First we need independent confirmation that the report's classifications and completeness claims are sound.

## **5. Principal Reviewer verdict**

| Finding                                                                          | Verdict                                               |
| -------------------------------------------------------------------------------- | ----------------------------------------------------- |
| RC-1: package lacks the 12 cited task decisions                                  | Confirmed by the reported comparison                  |
| H2: context package selection is structurally inadequate for this in-flight task | Strongly supported                                    |
| H3: task plan is the effective knowledge view                                    | Supported, completeness not independently established |
| H4: EKS is only integrated at planning                                           | Established by the previous workflow investigation    |
| H5: EKS adds no decisive value to disciplined Session A work                     | Supported for this one task only                      |
| T3: use task records directly for Session A                                      | Recommended provisionally                             |
| T4: cross-context dependency and supersession checking                           | Worth retaining as an unproven future hypothesis      |

Eingefügter Text(20261209-063434).txt

**My recommendation is to commission a fresh independent review of the reverse test, not to change EKS yet.**

## **6. Prompt instructions for the next step**

The next step should be an independent forensic review of the reverse test. The reviewer must not simply agree with the EKS curator. It must reproduce the evidence, challenge the classifications and determine whether the task's own knowledge view was actually complete.

I suggest provisionally using **EKS-124**, because the report's register search found it unused. The Principal should confirm the identifier before recording the commission.

# EKS-124 — Independent review of the reverse knowledge-coverage test

**From:** Principal Reviewer / Human ARB Chief\
**To:** Fresh independent reviewer\
**Role:** Principal DDD Architect, software architecture reviewer, knowledge-systems researcher and AI engineering reviewer\
**Review subject:** EKS reverse knowledge-coverage test — S-5 Steps 6–8\
**Mode:** Strictly read-only\
**Purpose:** Independently verify RC-1, RC-6 and the proposed architectural conclusions.

## 1. Commission

You are reviewing a report written by the EKS curator, who also created the Organisation package and implemented EKS G-3 Slices 1–2.

The report concludes:

- 0 of 12 decisions cited by the S-5 Steps 6–8 plan were in the Organisation package.
- The Organisation package was selected from decisions cited by existing Organisation code on the main branch.
- The S-5 implementation was on a separate worktree branch.
- The task's own plan and governing records answered its design questions.
- EKS added no decisive knowledge.
- The current EKS knowledge-selection model is structurally inadequate for in-flight tasks.

These conclusions are significant but not yet independently validated.

Your responsibility is to challenge and verify them, not to defend or improve EKS.

## 2. Independence

Use a fresh review context.

Do not rely solely on the curator's report, summaries or conclusions.

Inspect the original repository evidence and independently reproduce the relevant comparisons.

Disclose:

- your model family;
- whether you share the implementer's model family;
- whether you share any prior review context;
- any limitations affecting independence.

A fresh session is not automatically institutional independence.

## 3. Verify RC-1: The 0/12 result

Reconstruct the original comparison using the exact frozen source identities:

- Plan first committed: `4c57542c0`
- Organisation package resolution commit: `b4e6c73de`
- Original briefing ID: `ff4529f06f4544918696dab4e96e3b6b`

Verify:

- the 12 plan-cited decision IDs;
- the package's 40 decisions;
- the package's selection rule;
- the package's source and resolution commit;
- whether any plan-cited decisions occur in the package;
- whether any appear by reference;
- authority and supersession status;
- whether the comparison correctly excludes the copied briefing block in the plan.

Reproduce the 0/12 result independently.

Inspect the relevant Git tree to verify whether the Organisation import code existed at the package's source commit and briefing commit.

Establish whether the separate S-5 worktree branch materially explains the missing decisions.

Do not rely on a filename or branch description alone.

## 4. Verify RC-6: Was the plan's knowledge view sufficient?

Independently reconstruct the design questions C.1–C.3 and J-1 to J-6.

For each question:

1. Identify the question the task needed to answer.
2. Locate the exact plan statement.
3. Inspect the cited decision, evidence, review or governing record.
4. Verify authority and applicability.
5. Establish whether the source actually answers the question.
6. Identify any additional knowledge needed.
7. Compare that answer with the delivered EKS briefing.

Do not treat the existence of a citation as proof that the underlying knowledge is complete.

## 5. Investigate missing knowledge in both sources

This is a mandatory extension of the original reverse test.

The original report did not establish whether any necessary knowledge was missing from both the task plan and the Organisation package.

Inspect the Steps 6–8 independent-review findings, including conditional acceptance findings.

For every material finding, determine whether it arose from:

- missing knowledge in the task plan;
- missing knowledge in the Organisation package;
- a misunderstanding of existing knowledge;
- an implementation defect;
- a test or verification limitation;
- an authority or scope issue;
- an unrelated issue.

Determine whether the plan's knowledge view was genuinely sufficient, or merely sufficient for the design questions explicitly listed in the plan.

Do not invent a missing-knowledge finding. Require documentary evidence.

## 6. Reassess the relevance classifications

Independently review the classification of:

- nine briefing items already represented in the parent plan;
- D-288 as relevant supporting knowledge;
- twenty items as unrelated;
- the four package-level gaps as irrelevant to the task.

For every disputed classification, explain the substantive relationship to the task.

Do not accept the curator's relevance judgements without verification.

## 7. Evaluate the structural architecture finding

Assess whether the following conclusion is valid:

"A knowledge package selected from decisions cited by existing main-branch code cannot reliably provide decisions for an in-flight task whose implementation is still on another branch."

Consider alternative explanations and exceptions.

In particular investigate:

- whether a task plan could be an authoritative discovery source;
- whether task decisions can be referenced without copying them into a package;
- whether cross-context knowledge could be discovered separately;
- whether the package's current schema can support another discovery source;
- whether this is a limitation of the selection rule rather than the whole PKS/EKS architecture.

Do not assume that task-derived packages are automatically the correct solution.

## 8. Challenge the architectural alternatives

Assess:

**T3 — Direct use of task governing records.**

Can Session A safely use its own plan and cited authoritative records without an EKS briefing?

What capabilities would be lost?

**T4 — Hybrid EKS checker.**

Could EKS add value by detecting:

- missing cross-context dependencies;
- superseded decisions;
- conflicting authority;
- missing source references;
- incomplete task knowledge views?

What evidence is required before such a capability would justify implementation?

Also explain whether T1 or T2 would solve the actual problem or simply reproduce the existing briefing in another format.

## 9. Required conclusions

Give separate verdicts for:

- RC-1: package coverage.
- H2: knowledge granularity and selection boundary.
- H3: task plan as knowledge view.
- H5: no incremental value for disciplined Session A work.
- Completeness of the task's own knowledge view.
- T3 suitability.
- T4 potential value.

For each verdict provide confidence, supporting evidence, counter-evidence and falsification conditions.

Clearly distinguish:

- verified fact;
- interpretation;
- hypothesis;
- recommendation;
- unresolved question.

Do not generalise beyond the inspected task without evidence.

## 10. Required deliverables

1. Independent executive review.
2. Reproduced 0/12 comparison.
3. Independent task-question coverage matrix.
4. Review-finding-to-knowledge traceability matrix.
5. Reassessment of all relevance classifications.
6. Structural architecture assessment.
7. T1–T4 comparison.
8. Final root-cause register.
9. Recommended Principal decisions.

Cite exact repository paths, commit identities, decision IDs, plan sections and review findings.

## 11. Restrictions

Strictly read-only.

No code or tests changed.

No package, plan, ADR, schema or instruction changes.

No EKS-85 changes.

No G-3 resumption.

No `eks:ack`.

No PublicDigit or Session A changes.

No commits, pushes, merges or deployments.

Do not record the report in the repository unless separately authorised.

## 12. Stop condition

Return the independent review to the Principal.

Do not implement T3, T4 or any other recommendation.

**STOP and await the Principal's decision.**

## **7. What I would decide after the independent review**

I would use the result to make a bounded decision:

- If the review confirms that Session A's task records are sufficient, stop requiring EKS briefings for that workflow.
- Preserve PKS/EKS as an architectural concept without assuming every product task needs an EKS briefing.
- Retain T4 as a research hypothesis, not a development commitment.
- Only authorise T4 if a real task demonstrates a cross-context or supersession problem that the existing governance process missed.

One important governance point: changing EKS-85 is a Principal decision. The independent reviewer must not modify the instruction or Session A's workflow.

**My overall recommendation: validate the reverse test independently, then decide whether EKS should be removed from Session A's mandatory planning path. Do not spend more engineering effort on EKS until it demonstrates a distinct capability that PublicDigit's existing task governance does not already provide.**

---

## Text 5

**Partially — but not as a complete, continuous knowledge flow.**

Based on the EKS forensic reports, the actual architecture is:

**PKS**

Product-specific knowledge and decisions

Package supplied to EKS

**EKS**

Reads package, resolves sources and prepares briefing

Agent pulls briefing

**AI engineering agent**

Receives briefing during planning

No systematic return path

**PKS / EKS feedback**

Not implemented as a correlated feedback process

### **What is actually happening?**

1. **PKS → EKS:** Yes. EKS receives product knowledge through its knowledge packages.
2. **EKS → AI:** Yes. The agent invokes the EKS CLI and receives the briefing in its tool output.
3. **AI → EKS:** No systematic acknowledgement or knowledge-use feedback mechanism.
4. **AI → PKS:** No demonstrated automatic feedback mechanism.
5. **During implementation:** Session A works primarily from its task plan, decisions, evidence and reviews, not through EKS.

The S-5 reverse test also found that the Organisation package contained none of the 12 decisions cited by the Steps 6–8 plan.&#x20;

Eingefügter Text(20261209-063434).txt

&#x20;The forensic report confirms that EKS is currently a pull-based CLI, not an active service communicating continuously with the agent.&#x20;

Eingefügter Text(20261209-062708).txt



### **The architectural distinction**

We should distinguish:

- **PKS → EKS:** knowledge ingestion and packaging.
- **EKS → AI:** knowledge delivery.
- **AI → EKS → PKS:** feedback, corrections, gaps and knowledge evolution.

The first two exist in limited form. The third is missing.

**My conclusion:** AI does pass through PKS and EKS at the planning stage, but the complete PKS → EKS → AI → EKS → PKS lifecycle does not exist.

That is an important architectural gap to investigate before expanding EKS.

---

## Text 6

**Yes. I recommend confirming all three decisions, with one important boundary: suspend the mandatory EKS briefing for Session A, not EKS as a whole.**

The independent review provides a sufficiently strong basis for this operational decision, provided we preserve its limitations.

## **1. My assessment**



Recommended

**Decision 1 — Confirm EKS-124**



The investigation has been completed and the independent reviewer reproduced the central result: **0 of 12 task decisions appeared in the Organisation package**.

The reviewer also corrected the original causal explanation:

- The code-citation selection rule excluded 6 of the 12 decisions.
- Seven decisions postdated the package's pinned review commit.
- Branch topology contributed to the problem for 6 decisions.

These causes overlap; they must not be added together. The register actually contained all 12 decisions. The problem was the package's selection rule and currency, not an inability of the package format to hold task decisions.&#x20;

Eingefügter Text (2)(20261209-064847).txt





Recommended

**Decision 2 — Accept and record the corrected findings**



I agree with the independent review's corrections. In particular:

- Do not claim that EKS delivered no relevant knowledge. It delivered three on-point items: D-103, D-418 and D-374.
- Do not claim those items would necessarily have prevented the errors. Their counterfactual effect is unknown.
- The task's governing records contained the necessary decision knowledge, but the original plan text misapplied or omitted some of it.
- Independent plan review caught the errors. That is the demonstrated protection mechanism.
- The reviewer's corrected relevance assessment is 11 overlapping items, 7 additional relevant items and 13 unrelated items.&#x20;

  Eingefügter Text (2)(20261209-064847).txt

  Eingefügter Text (2)(20261209-064847).txt



One qualification must remain visible: this was a fresh-context review, but not institutional independence. The reviewer belonged to the same Claude model family as the curator and was launched by the curator. It also did not cover Step 9.&#x20;

Eingefügter Text (2)(20261209-064847).txt





Recommended

**Decision 3 — Drop mandatory EKS briefing for Session A**



I agree, conditionally.

The independent reviewer found T3 suitable for disciplined Session A decision knowledge, **provided mandatory independent plan review remains in force**. It also identified the loss of two potential benefits: cross-context prompts and pinned verbatim provenance.&#x20;

Eingefügter Text (2)(20261209-064847).txt



I recommend:

1. Suspend mandatory EKS briefing for Session A.
2. Keep independent plan review mandatory.
3. Keep all existing PublicDigit authority, test, implementation and acceptance gates unchanged.
4. Do not remove EKS, its CLI, its packages or its architecture.
5. Keep T4 as a research hypothesis, not an authorised implementation.
6. Do not implement `eks:ack`, T1 or T2.

This is an evidence-based operational suspension, not a conclusion that EKS has no future value.

## **2. Prompt for the next step**

The next actor should be the EKS curator/engineering session. It should record your decisions, update EKS-85 within the authorised boundary, and report the resulting evidence. It must not change Session A's implementation work.

# Principal Decision Execution — EKS-124 acceptance and Session A briefing suspension

**Authority:** Principal Product Owner / Human ARB Chief\
**Scope:** EKS-124 investigation, its corrected findings, and the EKS-85 instruction applicable to PublicDigit Session A.\
**Mode:** Controlled recording and narrowly scoped governance update. No implementation work.

## 1. Principal decisions

The Principal confirms the following decisions:

### D1 — Confirm investigation identifier

Confirm **EKS-124** as the identifier for the independent review of the reverse knowledge-coverage test for S-5 Steps 6–8.

Before recording, verify that EKS-124 is available and does not conflict with another allocated identifier. If a conflict exists, stop and report it.

### D2 — Accept and record the corrected findings

Accept the independent review's reproduced findings and corrections, subject to its disclosed limitations.

The accepted record must preserve the following distinctions:

1. The 0/12 result is reproduced: none of the 12 plan-cited decisions was present in the Organisation package.
2. The causal attribution is corrected:
   - the code-citation selection rule excluded 6/12;
   - 7/12 postdated the package pin;
   - branch topology contributed to 6/12.\
     These causes overlap and must not be summed.
3. The decision register contained all 12 decisions. Do not claim that the package format could not hold in-flight task decisions.
4. The task's governing records contained the necessary decision-level knowledge, but the original plan text misapplied or omitted some of it.
5. The plan required two independent review rounds: five MAJOR findings in the Rev 1 review and another MAJOR finding in the Rev 2 check.
6. The briefing contained three on-point items, D-103, D-418 and D-374, that were not applied. Their counterfactual effect is unknown.
7. Correct the relevance assessment:
   - B ∩ A: 10 critical items plus 1 by-reference item;
   - B-only relevant: 7 items (3 on point, 4 supporting);
   - unrelated: 13 items;
   - D-288: marginal, not supporting;
   - G-3 and G-4: relevant.
8. Correct the production-migration attribution: the relevant task-side sources are D-491 and D-454 → D-288, not D-512.
9. Distinguish missing decision knowledge from code-level facts, implementation defects and verification limitations.
10. Do not accept the original H5 statement that the briefing had no incremental value as a general conclusion. The narrower evidence-based conclusion is that its content was not observed to be used and no outcome is traceable to it.

Preserve the complete original curator report and independent review. Do not silently rewrite either report. Record the corrections in a separate Principal decision/acceptance record, with references to both source reports.

### D3 — Suspend mandatory EKS briefing for Session A

Authorise a narrowly scoped amendment to EKS-85:

**For PublicDigit Session A, the mandatory EKS briefing requirement is suspended.**

Session A may work directly from its authoritative task plans, decision records, evidence and reviews.

The replacement instruction must require the task plan to record:

`Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-124 / [Principal decision ID])`

Do not invent the Principal decision ID. Identify the next available ID from the authoritative decision register and present it for recording under the applicable governance rules.

The following requirements remain mandatory and unchanged:

- Independent review of every task plan before implementation.
- Existing Principal GO requirements.
- Test-first implementation and slice-specific authorisation.
- Existing independent slice reviews and acceptance requirements.
- Existing authority, scope, production and deployment restrictions.
- Session A's existing delivery target and sequence.

This suspension applies only to Session A. It does not amend EKS-85 for other projects, contexts, agents or future pilots.

### D4 — Preserve EKS research boundaries

Record these dispositions:

- T1, plan-derived briefing: not pursued.
- T2, broader/fresher context package: not pursued.
- T3, direct use of task governing records: accepted for disciplined Session A work, conditional on mandatory independent plan review.
- T4, hybrid cross-context/dependency/supersession checker: research hypothesis only; no design or implementation authority.
- `eks:ack`: not authorised.
- G-3 implementation and further expansion: remain paused unless separately authorised.

T4 may be reconsidered only after a blind retrospective replay of at least three completed tasks, preferably across more than one context. The evidence must show at least one finding that T4 catches which the existing independent review missed or caught only later. Measure false positives and demonstrate that T4 is not merely duplicating independent review.

Do not claim that EKS is permanently abandoned or that it has no value outside the tested Session A work.

## 2. Recording procedure

Before writing:

1. Inspect the current repository HEAD and worktree state.
2. Verify EKS-124 availability and identify the applicable next Principal decision ID.
3. Run the required document-placement procedure:\
   `php scripts/doc-placement.php`
4. Resolve the appropriate location for the EKS-124 report and Principal decision record. Do not assume `docs/eks/evaluation/` is approved until placement has been checked.
5. Preserve the source reports unchanged. Record the accepted findings and corrections separately.
6. Inspect the current EKS-85 text and prepare the smallest possible amendment, scoped exclusively to Session A.
7. Show the proposed file list, placement results, exact EKS-85 diff and decision record to the Principal before committing if any repository rule or placement outcome remains unresolved.

## 3. Commit and repository boundaries

After the placement and scope checks succeed:

- Record the original curator report and independent review without altering their substantive content.
- Record the accepted findings and corrected attribution.
- Record the Principal decision and the narrow EKS-85 amendment.
- Update CONTEXT and the EKS session log consistently.
- Commit the authorised recording changes locally.
- Do not push, merge, deploy or alter another branch.
- Do not modify PublicDigit application code, tests, task plans, packages, ADRs or Session A implementation artefacts.
- Do not run the Session A test harness.
- Do not launch another research or implementation workstream.

If the placement tool, repository policy or existing governance records reveal a conflict, stop before committing and report it.

## 4. Session A handover

Provide Session A with the exact amended EKS-85 instruction and the confirmed Principal decision ID.

Session A must:

- stop invoking the mandatory EKS briefing for its tasks;
- record the explicit skipped-briefing statement in future applicable plans;
- continue mandatory independent plan review;
- continue all existing task-specific authorisation and implementation gates;
- make no other procedural or implementation change as part of this handover.

Do not interrupt an already-running review or test process.

## 5. Final report to the Principal

Return:

1. Confirmed EKS-124 identifier.
2. Confirmed Principal decision ID.
3. Accepted findings and corrections.
4. Exact document-placement result.
5. Files created or changed.
6. Exact EKS-85 amendment.
7. Commit hash and confirmation that no push occurred.
8. Confirmation that Session A's independent plan review remains mandatory.
9. Any unresolved items, including Step 9 coverage, the `--path` missing-source warning question and D-499 package drift.

**STOP after this controlled recording and handover. Do not resume G-3 development or implement T4 without separate Principal authorisation.**

## **3. One final governance caution**

The EKS-124 reviewer did not examine the Step 9 review or every evidence file. It also identified two separate matters that should remain open: handling briefing paths that do not exist at the pinned source tree, and the package's D-499 drift. Neither should be silently treated as resolved by accepting EKS-124.&#x20;

Eingefügter Text (2)(20261209-064847).txt



**My recommendation is to proceed with all three decisions using the prompt above.** The most important safeguard is that Session A continues to require independent plan review. That safeguard must not be weakened when the EKS briefing is suspended.