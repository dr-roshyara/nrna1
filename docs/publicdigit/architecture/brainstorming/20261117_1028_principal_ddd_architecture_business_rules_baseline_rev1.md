Excellent. The Finance scope and implementation sequence are now agreed:

- **Long-term scope:** Finance manages the organisation's complete financial domain.
- **First implementation:** Membership fees and payments.
- **Later capabilities:** Donations and contributions, expenses and budgets, financial statements and reporting.

We will now consolidate the PublicDigit architecture and business requirements into a single baseline.

I will treat this as **Revision 1 — Draft for Principal DDD Review**, not as an already ratified architecture. Existing accepted decisions remain authoritative; new proposals and unresolved questions will be clearly identified.

# PublicDigit

## Principal DDD Architecture & Business Rules Baseline

### Revision 1 — Draft for Principal Review

**Date:** 17 November 2026\
**Status:** Draft — Consolidation and review required\
**Purpose:** Establish a coherent business and architectural baseline for PublicDigit before further implementation.

---

# 1. Executive Summary

PublicDigit is a constitutional, geography-based organisational governance platform.

It enables organisations to manage:

- People and organisational identity.
- Membership applications and membership lifecycle.
- Organisational units and member placement.
- Committees, offices, mandates and formal authority.
- Reference geography.
- Forums and deliberative participation.
- Newsletters and official publications.
- Organisational finances.
- Auditability and accountability.

The platform must provide members with a coherent experience while preserving independent business ownership inside the backend.

The central architectural principle is:

**One coherent user experience, multiple clearly separated bounded contexts, and explicit contracts between them.**

PublicDigit will initially use a modular monolith rather than independently deployed microservices.

# 2. Architecture Principles

The following principles govern the design.

1. Each bounded context owns its domain rules, authoritative records and persistence.
2. No context directly manipulates another context's database tables or aggregates.
3. Cross-context collaboration occurs through explicit application contracts, ports and authorised read models.
4. Membership, organisational placement, committee authority and financial status are separate business concepts.
5. Organisational hierarchy does not automatically confer formal authority.
6. Access is evaluated using current membership, organisational placement, authority and effective dates.
7. Historical records and decisions must remain auditable.
8. Formal decisions belong to Governance, not discussion forums.
9. Financial facts belong to Finance, not Membership.
10. The system must support idempotent operations, reliable retries and transactional integrity where required.

# 3. Bounded Context Landscape

| Bounded Context         | Primary responsibility                                            |
| ----------------------- | ----------------------------------------------------------------- |
| Identity                | Person registration, authentication and PersonRef                 |
| Membership              | Applications, admission and authoritative membership lifecycle    |
| Organisation            | Organisational units, hierarchy, placement and placement history  |
| Governance              | Committees, offices, mandates, appointments and formal decisions  |
| Reference Geography     | Official geographical reference data                              |
| Forum                   | Discussions, messages and participation                           |
| Newsletter/Publications | Official communications, publications and audience management     |
| Finance                 | Financial assessments, payments, balances and reporting           |
| Audit                   | Audit records and the authorised event-consumption responsibility |

## 3.1 Identity

Identity owns:

- Canonical Person.
- Authentication and registration.
- Organisation-specific PersonRef.
- Identity verification and authentication-related records.

Identity does not own membership, committee authority, voting eligibility, forum participation or financial rights.

Organisation-local personal information remains with the appropriate organisational context.

The accepted XD-3 identity architecture remains applicable. The Google sign-in takeover issue remains a security blocker requiring resolution.

## 3.2 Membership

Membership owns:

- Public membership applications.
- Application drafts and submissions.
- Completeness verification.
- Recommendation and admission workflow.
- Approval and rejection.
- Authoritative membership records.
- Membership status and lifecycle.
- Membership history.
- Digital membership card as a Membership capability.

Membership admission workflow definitions and versions belong to Membership. Central Committee may configure the organisation's workflow but cannot change its essential sequence.

Membership must not own Finance payment facts or Organisation placement records.

## 3.3 Organisation

Organisation owns:

- Organisational units.
- Organisational hierarchy.
- Root organisational unit.
- Member-to-unit placement.
- Placement-change requests.
- Current placement.
- Complete placement history.
- Organisation-local person profiles.

Organisational structure and member placement are distinct from official Reference Geography.

A member's residential address must not automatically determine organisational placement.

## 3.4 Governance

Governance owns:

- Committees.
- Offices and positions.
- Appointments and terms.
- Mandates.
- Formal decisions.
- Authority and delegation.
- Acting responsibility.
- Authorised responsibility for organisational functions.

A committee's authority must be established through a formal mandate, not merely inferred from its position in the hierarchy.

Where an organisational unit exists without its own committee, a higher-level committee may assume responsibility through formally established Governance acting responsibility.

The proposed ActingResponsibility model requires detailed tactical design and approval.

## 3.5 Reference Geography

Reference Geography owns official reference geography and its publication lifecycle.

Existing accepted decisions remain applicable:

- Geography is distinct from Organisation.
- Streets are address components, not official Reference Geography units.
- Organisations may define their own organisational areas.
- Address information does not automatically create organisational placement.
- Issuer competence and mandate are assessed at the instrument's issue or adoption date.
- Disputes do not automatically invalidate geographical claims.

The existing Geography production prerequisites remain separate from the Member Experience work.

## 3.6 Forum

Forum owns:

- Forums associated with organisational units.
- Discussions and topics.
- Messages and replies.
- Discussion participation.
- Following discussions.
- Forum moderation and relevant participation rules.

Formal organisational decisions remain owned by Governance.

Forum participation is evaluated against active membership and effective organisational placement.

## 3.7 Newsletter/Publications

Newsletter/Publications owns:

- Official publications.
- Newsletters.
- Communication audiences.
- Consent and opt-out preferences.
- Publication history and approval information.

The previously accepted G-M2, G-Q1 and Q-F6 decisions remain applicable.

## 3.8 Finance — New bounded context

Finance is a separate bounded context.

Its long-term responsibility is the complete organisational financial domain.

Its initial implementation scope is membership fees and payments.

Future capabilities include:

1. Donations and contributions.
2. Expenses and budgets.
3. Financial statements and reporting.

Finance owns authoritative financial facts, including:

- Fee assessments.
- Payment records.
- Outstanding balances.
- Receipts.
- Waivers and exemptions.
- Authorised financial adjustments.
- Financial periods.
- Financial reporting.

Finance must provide explicit read contracts for other contexts.

Membership may display a member's financial position but must not create or maintain an independent payment ledger.

The detailed Finance domain model, aggregate boundaries, fee policies and financial authority rules remain to be designed.

## 3.9 Audit

Audit remains the sole domain-event consumer under the existing BR-5 architecture rule.

Do not introduce unrestricted domain-event subscribers for notifications, financial reporting or other integrations without a separately approved architecture change.

# 4. Membership Business Process

## 4.1 Membership application

The agreed essential sequence is:

1. Application submission.
2. Completeness verification.
3. Recommendation.
4. Approval or rejection.
5. Membership becomes effective.
6. Digital membership card issuance.

Drafting and saving an application occurs before submission. It is not an internal committee processing stage.

Central Committee may configure organisation-specific workflow steps and responsible committees, but cannot reorder the essential stages.

## 4.2 Workflow versioning

- An application retains the workflow version active when it was submitted.
- Newly published workflow versions apply to new applications.
- Existing applications are not automatically migrated.
- If the assigned committee is dissolved or absent, an authorised higher-level acting authority may assume responsibility.
- If no authorised authority exists, the application remains pending.
- No invented authority or automatic approval is permitted.

Selecting a committee in workflow settings does not grant it authority. Governance must validate authority.

## 4.3 Membership placement

During application, the applicant selects the desired lowest relevant organisational unit.

After formal approval and membership effectiveness, the member is automatically assigned to the selected unit, provided that the unit exists and applicable policy permits it.

A subsequent placement change requires a separate request and authorised review.

The placement operation belongs to Organisation.

Admission coordination should use a durable Membership Admission Process Manager. Once membership becomes effective, it requests Organisation to establish placement.

If placement fails, the system must preserve the effective membership record and maintain a recoverable pending-completion state. Retries must be safe and idempotent.

## 4.4 Membership history

The system must preserve:

- Previous and current organisational units.
- Placement start and end dates.
- Authorising decisions.
- Decision dates.
- Effective dates.
- Relevant transfer history.

A rejected transfer leaves the current placement unchanged.

Decision date and effective date are separate concepts.

## 4.5 Former members

When membership ends:

- Active participation is withdrawn.
- Member-directory access is withdrawn.
- Member-only forum participation is withdrawn.
- Personal membership history remains available in read-only form.
- Historical forum contributions are preserved.
- Digital membership card is no longer active.

# 5. Organisational Structure and Committees

Each organisational unit can exist independently of its own committee.

When its committee has not yet been established, or is dissolved, a higher-level committee may assume responsibility.

This must be represented as formal Governance authority, not as an automatic assumption based solely on hierarchy.

Organisation maintains the unit structure and placement.

Governance determines which committee is authorised to perform a function.

The central membership register contains one authoritative membership record. Unit and upper-level member lists are hierarchical views, not duplicated membership records.

# 6. Member Experience

The member should not need to understand PublicDigit's bounded contexts.

The interface should present one coherent organisational experience.

## 6.1 Main navigation

The proposed eight main member pages are:

1. Dashboard.
2. My Membership.
3. My Organisation.
4. Committees and Representatives.
5. My Forums.
6. News and Events.
7. Notifications.
8. My Profile and Settings.

Additional detail pages and workflows may bring the overall experience to approximately 12–16 pages.

This is a proposed navigation structure, not a commitment to implement every page immediately.

## 6.2 Dashboard

The dashboard should answer:

- Is my membership active?
- Where do I belong?
- Which committees represent me?
- What is happening in my forums?
- Are there financial dues?
- What needs my attention?

It should display:

- Membership status and digital card.
- Current organisational unit and hierarchy.
- Relevant committees and representatives.
- Forum activity and unread messages.
- Announcements and events.
- Financial due and paid status.
- Notifications and outstanding actions.

## 6.3 My Membership

Members should be able to view:

- Membership card.
- Current membership status.
- Application history.
- Membership history.
- Placement history.
- Transfer request status.
- Membership fees and payment status.

## 6.4 My Organisation

Members should see their own organisational unit and upper hierarchical units.

The member directory must follow the agreed access scope:

- Ordinary members can view members of their own unit and subordinate units.
- They cannot browse the entire organisation-wide register by default.
- Personal information is restricted.
- Authorised committee members can access information within their permitted scope.

## 6.5 Committees and Representatives

Members should be able to discover relevant committees, office holders, representatives and terms.

Visibility must respect organisational scope and Governance authority.

## 6.6 My Forums

Every organisational unit has its own forum.

A member can participate in:

- Their own unit's forum.
- All upper hierarchical unit forums.

A member cannot access sibling or unrelated unit forums by default.

For example, a member belonging to Ward 5 may access Ward 5, Municipality, District, Province and Central Organisation forums.

Active members of a unit and its subordinate units can participate in that unit's forum.

Forum access changes on the effective date of an approved organisational transfer.

Historical contributions remain preserved.

## 6.7 Notifications

The agreed default is:

**Notify members about every new message in every forum they can access.**

Notification channels may include:

- In-app notifications.
- Email.
- Browser or mobile push notifications, where enabled.

Additional per-forum preferences may be provided.

Notifications should support:

- Organisation and forum identification.
- Discussion title.
- Sender.
- Message preview.
- Timestamp.
- Direct link to the discussion.
- Read/unread status.

Safeguards include:

- No notification to the author of their own message.
- Duplicate delivery protection.
- Access revalidation when a notification is opened.
- Respect for membership termination and effective transfers.
- Reliable delivery without slowing message submission.

The notification integration must use an explicit application contract or port. It must not introduce an unrestricted domain-event subscriber that violates the Audit event-consumption rule.

# 7. Finance and Member Financial Experience

## 7.1 Member financial view

Each member should be able to see their own:

- Total fees assessed.
- Amount paid.
- Outstanding amount.
- Payment history.
- Payment dates and references.
- Receipts.
- Waivers or exemptions.
- Relevant payment instructions.

The information must come from Finance's authoritative records.

## 7.2 Authorised financial administration

Authorised administrators and committee or finance personnel should have access to financial reporting within their approved scope.

The financial overview should include:

- Total fees assessed or raised.
- Total collected.
- Total outstanding.
- Fully paid members.
- Partially paid members.
- Unpaid members.
- Exempt or waived assessments.
- Member-level payment history.
- Reports by organisational unit.
- Reports by financial period.
- Exportable reports, where authorised.

Being a committee member does not automatically grant access to financial records.

Governance authority and applicable financial permissions must be checked.

## 7.3 Finance implementation sequence

The agreed direction is:

**Phase 1 — Membership fees and payments**

Establish fee assessment, payment recording, receipts, outstanding balances and member financial views.

**Phase 2 — Donations and contributions**

Introduce donations, contributions and related financial records.

**Phase 3 — Expenses and budgets**

Introduce expenditure management, budget allocation and controls.

**Phase 4 — Financial statements and reporting**

Introduce broader financial statements and organisational financial reporting.

Finance should be designed for the broader financial domain from the beginning, but implemented incrementally.

# 8. Access Control and Security

Access must be based on the combination of:

- Authenticated identity.
- Organisation membership.
- Membership status.
- Effective organisational placement.
- Governance authority.
- Resource ownership.
- Organisational scope.
- Privacy rules.
- Relevant effective dates.

## 8.1 Access categories

| User category               | Access                                                                            |
| --------------------------- | --------------------------------------------------------------------------------- |
| Public visitor              | Public organisational information and public publications/forums                  |
| Active member               | Own membership, eligible directory, relevant forums and own financial information |
| Former member               | Read-only personal history and historical records                                 |
| Authorised committee member | Committee responsibilities and permitted organisational scope                     |
| Authorised finance person   | Financial operations and reports within approved scope                            |
| Organisation administrator  | Administrative functions according to formally granted authority                  |

These are business access categories, not a substitute for detailed permissions and policy design.

## 8.2 Financial access

A member may view their own financial records.

A financial administrator may view member-level and aggregate financial information only within authorised scope.

The system must distinguish between:

- Viewing financial information.
- Assessing fees.
- Recording payments.
- Issuing receipts.
- Approving waivers.
- Making financial adjustments.
- Exporting financial reports.

These operations may require different permissions.

# 9. Cross-Context Contracts

The architecture must establish explicit contracts for the following relationships.

| Provider                | Consumer                            | Required information or operation                            |
| ----------------------- | ----------------------------------- | ------------------------------------------------------------ |
| Identity                | Membership                          | Canonical PersonRef                                          |
| Membership              | Organisation                        | Request initial placement after effective admission          |
| Organisation            | Membership                          | Current placement and placement status                       |
| Governance              | Membership                          | Authorised admission decisions and mandates                  |
| Governance              | Organisation                        | Authority for placement decisions and acting responsibility  |
| Organisation            | Forum                               | Organisational hierarchy and effective placement information |
| Membership              | Forum                               | Active membership eligibility                                |
| Finance                 | Membership                          | Member financial status and relevant fee information         |
| Finance                 | Authorised administration           | Financial summaries and permitted member-level information   |
| Organisation            | Finance                             | Organisational reporting scope                               |
| Governance              | Finance                             | Financial operation and viewing authority                    |
| Forum                   | Notification application capability | Explicit notification request/contract                       |
| Newsletter/Publications | Member experience                   | Publication history and communication information            |
| Domain contexts         | Audit                               | Existing authorised audit/event integration                  |

These are target relationships. They do not mean that all contracts or integrations currently exist.

Each contract requires a defined owner, schema, failure behaviour, versioning policy, security model and test strategy.

# 10. Technical Architecture Direction

The accepted implementation direction is a modular monolith.

The architecture should have:

- Independently owned domain modules.
- Explicit application-layer boundaries.
- Explicit cross-context contracts.
- Separate persistence ownership.
- Versioned API contracts where applicable.
- Transactional guarantees inside the relevant context.
- Durable process managers for multi-context workflows.
- Idempotent integration and retry mechanisms.
- Auditable business operations.

Do not introduce microservices merely to represent bounded contexts.

The frontend should provide one coherent member and administrator experience while respecting backend context ownership.

Existing frontend direction remains Vue 3, TypeScript, Tailwind 4 and Inertia for the current PublicDigit implementation.

# 11. Implementation Governance

Implementation must respect the following controls.

1. No new frontend feature screen before its backend contract exists, as required by P-14.
2. No direct cross-context table writes.
3. No unapproved changes to ratified business decisions.
4. No production workflow based on mock data presented as authoritative.
5. No production wiring before the required contracts and readiness gates are approved.
6. Every implementation work package must have explicit scope and acceptance criteria.
7. Testing must establish genuine RED before implementation when TDD is claimed.
8. Test results must distinguish new failures, established baseline failures and unverified assumptions.
9. Developer Guide updates are required at the end of implementation work.
10. No push, merge or production authorisation without the required approval.

# 12. Existing Decisions and Governance Status

The following existing decisions remain authoritative and must not be silently replaced by this draft:

- D-142: Organisation owns organisational structure and person-to-unit belonging.
- D-144: Governance owns committees, positions, appointments and terms.
- D-149: Admission decisions require an authorised body.
- D-196: Identity invitation claim grants no membership.
- D-101 and D-102: Organisation-local profile owns address; address is not Identity data.
- D-79 and D-80: Address and geography do not automatically create organisational placement.
- D-114 and D-147: Placement is an individual organisational act.
- D-205, D-246 and D-259 through D-273: Existing approved lifecycle, effective-date and annulment rules remain applicable.
- D-266: Existing bounded-context implementation sequence remains the working baseline, with the specific D-269 permission for Governance S3-1 to proceed in parallel with Membership S2.
- D-267: Geography design gate is closed; production prerequisites remain.
- D-173: Strategic DDD model accepted.
- XD-3: Identity architecture accepted.
- Membership Architecture: Ratified on 8 October 2026.
- P-14: No new feature screens before backend contracts exist.
- BR-5: Audit remains the sole domain-event consumer.

This document consolidates those decisions with the newly agreed Member Experience and Finance direction. It does not supersede their original decision records.

# 13. Open Decisions Requiring Further Work

The following matters are not yet fully specified or ratified.

## Finance

1. Can membership fees be centrally defined with authorised organisational variations?
2. Which body approves fee schedules?
3. Can fees differ by membership category or organisational level?
4. What are the fee periods, due dates and grace periods?
5. How are partial payments and arrears handled?
6. What are the rules for waivers, exemptions and refunds?
7. Which financial roles can assess fees, record payments and approve adjustments?
8. Which payment methods and integrations are required?
9. What financial reports and exports are mandatory?

## Membership and Organisation

1. Detailed admission process-manager contract.
2. Failure and recovery behaviour for initial placement.
3. Detailed placement-change authorisation and execution contracts.
4. Full administrative directory permissions.

## Governance

1. Tactical design for ActingResponsibility.
2. Detailed committee authority and delegation rules.
3. Financial authority and approval matrix.

## Forum and Notifications

1. Detailed Forum-to-notification contract.
2. Notification delivery and retry model.
3. Moderation and retention rules.
4. Per-forum preference behaviour beyond the agreed default.

## Member Experience

1. Final navigation and screen hierarchy.
2. Detailed member dashboard data contract.
3. Responsive and accessibility requirements.
4. Administrator and finance dashboards.
5. Member-facing financial information and receipt presentation.

# 14. Recommended Work Sequence

**Step 1 — Principal review of this baseline**

Check context boundaries, business rules, contradictions and omissions.

**Step 2 — Finance strategic and tactical discovery**

Define the Finance domain model and its relationship with Membership, Organisation and Governance.

**Step 3 — Consolidate and approve cross-context contracts**

Define authoritative read and command interfaces.

**Step 4 — Prepare bounded implementation work packages**

Separate backend and frontend tasks, acceptance criteria and dependencies.

**Step 5 — Implement in approved slices**

Start with the already established Membership and Governance work. Add Finance membership-fee capabilities when the necessary domain and integration contracts are approved.

**Step 6 — Independent review and acceptance**

Require evidence-based review before implementation acceptance and production authorisation.

---

# 15. Principal DDD Review Checklist

The Principal Reviewer should assess:

- Are all bounded-context ownership boundaries correct?
- Are any responsibilities duplicated?
- Are cross-context interactions explicit and safe?
- Does Finance have a sufficiently broad domain boundary?
- Are membership admission and organisational placement properly separated?
- Is committee authority distinct from organisational hierarchy?
- Does the Member Experience reflect the agreed business rules?
- Are forum and notification permissions consistent with current placement?
- Are financial permissions sufficiently restricted?
- Are auditability, retries, idempotency and effective dates addressed?
- Are open decisions clearly separated from accepted rules?
- Is the proposed implementation sequence consistent with existing approvals?

**Final status: DRAFT — NOT YET RATIFIED.**

No new implementation or production authorisation is granted by this document alone.

## **What happens next?**

I recommend a Principal DDD review of this baseline before producing detailed Finance tactical design.

The first review should concentrate on three risks:

1. Whether Finance has the correct ownership boundary.
2. Whether Membership, Organisation and Governance responsibilities are properly separated.
3. Whether the new financial and member-facing requirements conflict with existing accepted decisions.

Once the baseline passes that review, we can freeze Revision 1 and prepare the Finance discovery work package.