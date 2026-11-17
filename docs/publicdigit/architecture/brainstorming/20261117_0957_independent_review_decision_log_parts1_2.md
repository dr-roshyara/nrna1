Independent Principal DDD Review
PublicDigit Membership and Organisation Experience — Parts I and II
Business direction largely sound
Corrections required

I have reviewed both parts against the decisions we have made and the established PublicDigit architecture.

My overall assessment is positive. We now have a much clearer picture of how an organisation operates, how a person becomes a member, how committees exercise authority and how members participate in the organisational hierarchy.

However, I would not yet give Parts I and II an unconditional architecture approval. There are several important inconsistencies to correct before Session A and Session B use them as implementation instructions.
1. Executive assessment
Area	Assessment
Public membership application	Sound
Configurable membership workflow	Sound with clarification
Automatic organisational placement	Sound
Temporary higher-committee responsibility	Needs Governance modelling
Membership transfer	Context ownership correction
Placement history	Sound
Hierarchical member visibility	Access rules need clarification
Hierarchical forum participation	Sound
Workflow versioning	Sound with exception handling
Digital membership card	Ownership not settled

My verdict: the business model is coherent, but some rules currently cross bounded-context responsibilities.

2. Critical findings
Finding 1 — Membership placement belongs to Organisation
Architecture correction required
This is the most important correction.

Part I and Part II sometimes assign organisational placement to Membership.

For example:
- MBR-021: Membership placement-change application.
- MBR-043: Applicant selects organisational home.
- MBR-052: Placement history.
- Part II context table: Membership owns placement-change requests.
However, our established DDD architecture says:
- Membership owns membership lifecycle and membership records.
- Organisation owns organisational structure and person-to-unit belonging.
- Governance owns committees, offices, mandates and formal authority.
This is consistent with the established Organisation and Governance ownership decisions, particularly D-142 and D-144.

My recommendation:

Separate the two business processes.
Membership process
1. Application
2. Verification
3. Recommendation
4. Admission decision
5. Membership becomes effective

Organisation process
1. Receive approved placement instruction.
2. Assign member to selected organisational unit.
3. Maintain current organisational placement.
4. Process subsequent transfer requests.
5. Preserve placement history.

Governance supplies the necessary authority and formal decisions.

This preserves the distinction between being a member and belonging to an organisational unit.
Finding 2 — The application workflow must distinguish draft from submission
Wording correction required
Part I and Part II use Draft and completeness verification somewhat interchangeably.

These are different business concepts.

I recommend:
Status	Meaning
Draft	Applicant is preparing the application
Submitted	Application has been formally submitted
Completeness verification	Committee checks information
Recommendation	Committee recommends an outcome
Formal approval	Authorised body decides
Rejected	Application is rejected
Approved	Admission is approved
Membership effective	Membership begins
Card issued	Digital evidence becomes available

The agreed essential sequence starts after submission.

Draft is a pre-submission state, not an additional committee-processing stage.

The correct essential sequence is:

Application submission → Completeness verification → Recommendation → Approval/rejection → Membership effectiveness → Digital card.
Finding 3 — Temporary higher-level committee responsibility must be formal authority
Governance modelling required
Your decision is clear:

A unit may exist without a committee. Its next higher-level committee assumes responsibility until the corresponding committee is established.

This is a good business rule.

But the system must not infer formal authority merely because one committee is higher in the hierarchy.

For example:
- Ward 5 exists.
- Ward 5 Committee has not been established.
- Municipality Committee temporarily assumes responsibility.
- Ward 5 Committee is later established.
- Responsibility transfers to Ward 5 Committee.
I recommend that Governance records this as a formal acting responsibility or mandate.

The record should identify:
- The affected organisational unit.
- The responsible higher-level committee.
- The reason for temporary responsibility.
- The beginning of the responsibility period.
- The end of the responsibility period.
- The committee that subsequently assumes responsibility.
This also handles committee dissolution.

Important: The organisational unit must remain intact. Only its responsible authority changes.
Finding 4 — Member directory visibility has one contradiction
Access rule correction required
Part I MBR-019 says member lists are visible only to authorised bodies.

But Q8 establishes that ordinary members can see other members within their own unit and subordinate units.

These statements can coexist, but we need two distinct types of views.
View	Who can access?
Full administrative membership register	Authorised committees and administrators
Restricted member directory	Ordinary members within their own unit and descendants
Organisation-wide complete register	Specifically authorised users only
Personal membership information	The member concerned

The ordinary member directory must expose only permitted information.

For example, seeing another member's name does not automatically grant access to their address, contact details, application evidence or membership decisions.

I recommend replacing MBR-019 with this distinction.
Finding 5 — Workflow versioning needs one exception
Clarification required
Q4 is a good decision:

Existing applications retain their original workflow version when the Central Committee publishes a new workflow.

However, consider this situation:
- An application is using Workflow Version 1.
- Its assigned Ward Committee is dissolved.
- The Municipality Committee assumes the Ward Committee's responsibilities.
What happens?

My recommendation:

Preserve the original workflow version, but allow the formally authorised replacement committee to execute the affected responsibility.

This is not a workflow migration.

It is a change in the authority currently exercising an existing responsibility.

That distinction is important for auditability.

3. Additional architectural recommendations
These are recommendations, not new decisions already approved by you.
A. Digital membership card
Do not introduce a separate Digital Card bounded context yet.

The card is evidence derived from the authoritative Membership record.

Membership must remain the source of truth for:
- Membership identity.
- Membership status.
- Effective date.
- Membership ending.
- Validity.
A card must never independently create or extend membership.

We can decide later whether card issuance and external verification justify a separate technical component.
B. Membership workflow configuration
The Central Committee configures the process, but configuration does not grant authority.

We should maintain two separate concepts:
1. Workflow configuration: which step is assigned to which committee.
2. Governance authority: whether that committee is legally or organisationally authorised to perform that step.
Membership executes the configured process.

Governance validates authority.

The precise ownership of the persisted workflow configuration still needs tactical design.
C. Transfer history
The decision to preserve placement history is correct.

I recommend recording two different dates:
- Decision date: when the transfer was authorised.
- Effective date: when the new placement becomes active.
These dates may be different.

Never overwrite the old placement.
D. Forum participation
Your forum model is coherent.

A member's effective organisational home determines the hierarchical forums available to them.

For a member assigned to Ward 5:
- Ward 5 Forum.
- Municipality Forum.
- District Forum.
- Province Forum.
- Central Forum.
On an effective transfer, forum access changes accordingly.

Historical contributions must remain preserved even when access changes.

This is consistent with Forum owning deliberative participation, while formal decisions remain with Governance.

4. Recommended corrected context model
Identity

Person registration and authentication.

Membership

Application, admission, membership ledger and lifecycle.


Organisation

Units, hierarchy, placement and placement history.



Governance

Committees, mandates, offices, authority and formal decisions.

Reference Geography

Official geographical information.


Forum

Discussion and deliberation.



Newsletter and Publications

Official communication and publication.

Digital membership card is currently treated as a capability derived from Membership, not an independently approved bounded context.

The frontend should present these as one connected organisation experience.

The backend should preserve their independent ownership.

5. Required corrections to Parts I and II
I recommend the following changes before we call the documents the final business baseline.
Rule references	Required action
MBR-005, MBR-041	Make draft a pre-submission state and fix the essential sequence
MBR-013, MBR-014	Reconcile automatic routing with configured workflow and higher-level fallback
MBR-018, MBR-019, MBR-061	Resolve member directory visibility
MBR-021, MBR-043–045	Separate Membership application from Organisation placement
MBR-046–049	Record temporary committee responsibility through Governance authority
MBR-050–051	Preserve workflow versions, with authority substitution where necessary
MBR-052–054	Make Organisation responsible for placement history
MBR-055–060	Clarify effective-date access transitions
MBR-038–040	Keep card validity dependent on Membership

6. Final Principal DDD verdict
Approved in principle
The business model is coherent and suitable for further design.

However, the two documents need the corrections identified above before they become the authoritative implementation baseline.

No new backend implementation should be authorised solely on the basis of the current draft.

7. My recommended next step
I suggest we do not ask Session A or Session B to change anything yet.

First, I would produce a Part III — Principal Review Corrections and Consolidation, which:
1. Corrects the conflicting rules.
2. Preserves all eight decisions you approved.
3. Aligns context ownership with ratified DDD decisions.
4. Separates established decisions from technical recommendations.
5. Creates one consolidated, unambiguous business baseline.
Then we can give exactly the same approved document to both sessions.

That will prevent the backend and frontend from developing two different interpretations of PublicDigit.