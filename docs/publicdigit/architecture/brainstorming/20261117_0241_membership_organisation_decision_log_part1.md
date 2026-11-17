I have consolidated our discussion into a **PublicDigit Membership and Organisation Experience — Business Decision & Rule Log**.

I have separated agreed business rules from recommendations and questions that still need clarification. This is important so Session A and Session B do not accidentally implement assumptions as approved decisions.

# PublicDigit

## Membership and Organisation Experience

### Business Decision & Rule Log

**Date:** 17 November 2026\
**Status:** Agreed business direction — detailed implementation contracts pending\
**Scope:** Membership, organisational placement, committee responsibilities, hierarchical visibility and member experience.

---

## 1. Purpose

PublicDigit must provide a complete organisation-management and membership platform.

A person should be able to apply for membership, become an approved member, receive a digital membership card, belong to an organisational unit, participate in relevant forums and view the organisation's structure and committees.

The platform must support organisations with different organisational hierarchies and different membership procedures.

## 2. Public Membership Application

**Rule MBR-001 — Public application**

Every organisation must be able to offer a public membership application facility.

A person can access the organisation's membership application page and apply for membership.

**Rule MBR-002 — Application draft**

Applicants must be able to prepare and save an application as a draft before submitting it.

**Rule MBR-003 — Application tracking**

Applicants should be able to track their application progress through their PublicDigit account.

**Rule MBR-004 — Application outcome**

An application can ultimately be approved or rejected by the appropriately authorised body.

Rejected applications do not result in membership card issuance.

## 3. Membership Application Process

**Rule MBR-005 — Standard membership process**

PublicDigit must provide a standard membership workflow containing these business activities:

1. Application.
2. Draft/completeness verification.
3. Recommendation.
4. Formal approval or rejection.
5. Digital membership card issuance following approval and membership effectiveness.

The exact ordering of the verification and recommendation activities must be confirmed before implementation because both orderings were discussed.

**Rule MBR-006 — Distributed responsibility**

Membership applications must not depend on a single central committee or a single processing location.

Different authorised committees may perform different workflow responsibilities.

**Rule MBR-007 — Governance authority**

A committee may perform a workflow responsibility only when it has the appropriate authority under the organisation's governance rules.

Selecting a committee in workflow settings does not itself grant that committee authority.

**Rule MBR-008 — Application confidentiality**

Internal verification records, confidential evidence and committee deliberations must only be accessible to authorised users.

Applicants can see appropriate progress information without receiving unrestricted access to internal committee records.

## 4. Membership Process Configuration

**Rule MBR-009 — Standard workflow**

PublicDigit provides the standard membership workflow.

**Rule MBR-010 — Organisation-specific extensions**

The organisation's authorised central authority, represented by its Central Committee in the agreed example, can extend the standard workflow.

It can:

- Add additional process steps.
- Define the order of additional steps.
- Assign a responsible authorised committee to each step.
- Select committees from the organisation's available organisational structure.
- Publish and activate the configured process.

**Rule MBR-011 — Responsibility configuration**

The organisation must have a dedicated Membership Process Settings page.

Example configuration:

| Process                   | Responsible body       |
| ------------------------- | ---------------------- |
| Application               | Applicant              |
| Completeness verification | Ward Committee         |
| Recommendation            | Municipality Committee |
| Final approval            | District Committee     |
| Digital card issuance     | PublicDigit            |

This is an example, not a universal workflow.

**Rule MBR-012 — Workflow history**

Workflow configuration changes should be recorded and auditable.

Existing applications should retain their original workflow version unless an authorised migration policy explicitly provides otherwise.

## 5. Default Recommendation Authority

**Rule MBR-013 — Lowest available authority**

The default recommendation authority is the lowest available organisational unit with an appropriately authorised committee.

Examples:

| Available structure                                  | Recommendation responsibility   |
| ---------------------------------------------------- | ------------------------------- |
| Ward committee exists                                | Ward Committee                  |
| No ward committee, municipality committee exists     | Municipality Committee          |
| No municipality committee, district committee exists | District Committee              |
| Only root-level committee exists                     | Root-level authorised committee |

**Rule MBR-014 — No authorised committee**

If no appropriate authorised committee exists, the application must remain pending for an authorised recommendation authority.

PublicDigit must not invent authority or automatically approve an application.

The organisation's explicit workflow configuration and this default routing behaviour must be reconciled in the final routing rules.

## 6. Membership Register and Organisational Home

**Rule MBR-015 — Central membership register**

Every approved member must appear in the organisation's central membership register.

**Rule MBR-016 — Organisation-specific membership**

A person's membership belongs to the respective organisation. Membership in one organisation must not automatically create membership in another.

**Rule MBR-017 — Lowest organisational home**

The applicant must be asked to select their desired lowest relevant organisational unit during the membership application.

The intended organisational home is the lowest relevant unit in the organisation's actual hierarchy.

**Rule MBR-018 — Hierarchical membership visibility**

A member must appear in:

- The member list of their lowest assigned organisational unit.
- The member lists or hierarchical views of all upper organisational units.

These are views of the same authoritative membership record, not duplicate membership records.

**Rule MBR-019 — Authorised visibility**

Member lists must only be visible to authorised bodies and users.

An ordinary member must not automatically receive access to the organisation's complete membership register.

**Rule MBR-020 — Geography does not establish membership placement**

A person's residential address or geographical location does not automatically establish organisational membership or unit placement.

Reference Geography and organisational placement remain separate concepts.

## 7. Change of Organisational Home

**Rule MBR-021 — Placement change application**

A member who wants to change their organisational home must submit a placement-change application.

The member cannot independently change their official organisational placement.

**Rule MBR-022 — Authorised approval**

An authorised committee must approve the requested change.

**Rule MBR-023 — Authority based on source and destination**

The responsible authority depends on the organisational relationship between the current and requested destination units.

Example:

A member moves from District A to District B.

If a Zonal Committee has authority over both District A and District B, that Zonal Committee may approve the transfer.

**Rule MBR-024 — Rejected transfer**

If the change is rejected, the existing organisational home remains unchanged.

The exact effective-date, pending-transfer and historical-record rules require further specification.

## 8. Organisational Structure and Committees

**Rule MBR-025 — Organisation owns its hierarchy**

Organisation owns and maintains its organisational units and hierarchy.

**Rule MBR-026 — Governance owns committees and authority**

Governance owns committees, offices, appointments, mandates and formal authority.

**Rule MBR-027 — Member visibility follows organisational setup**

A member can explore the organisation's structure and relevant committees according to their organisational relationships and applicable visibility rules.

The organisational setup determines the relevant hierarchy; access permissions determine what information can actually be viewed.

**Rule MBR-028 — Committee directory**

Members should be able to see relevant committee members and office holders, subject to privacy and visibility rules.

## 9. Forums and Participation

**Rule MBR-029 — Unit-level forum**

Every organisational unit should have its own discussion forum or platform space.

**Rule MBR-030 — Hierarchical forum participation**

All members belonging to a unit and its subordinate units can participate in that unit's forum, subject to applicable access rules.

Example:

- Ward members can participate in their Ward Forum.
- Municipality members, including subordinate Ward members, can participate in the Municipality Forum.
- District members, including subordinate-unit members, can participate in the District Forum.
- The same principle applies to higher organisational levels.

**Rule MBR-031 — Multiple forums**

A member can participate in multiple forums through their organisational home and the organisational hierarchy above it.

**Rule MBR-032 — Formal decisions**

Discussion and deliberation in a forum do not themselves constitute formal Governance decisions.

Formal decisions remain under Governance authority.

## 10. Member Experience

**Rule MBR-033 — Personal membership overview**

A member should have access to a personal membership area containing:

- Membership status.
- Digital membership card.
- Membership reference.
- Membership history.
- Current organisational home.
- Application and placement-change status.

**Rule MBR-034 — My Organisation**

A member should be able to see their organisation's structure and relevant organisational relationships.

**Rule MBR-035 — My Committees**

A member should be able to see relevant committees, committee members and office holders.

**Rule MBR-036 — My Forums**

A member should be able to access the forums in which they are entitled to participate.

**Rule MBR-037 — Member information**

Members should be able to view and maintain permitted personal information and communication preferences.

## 11. Digital Membership Card

**Rule MBR-038 — Card issuance**

A digital membership card is issued after formal approval and membership becoming effective.

**Rule MBR-039 — Card is evidence, not authority**

The card provides evidence of membership. It does not create membership independently.

**Rule MBR-040 — Authoritative status**

Card validity must reflect the authoritative membership record.

## 12. Context Responsibilities

| Context                   | Business responsibility                                  |
| ------------------------- | -------------------------------------------------------- |
| Identity                  | Person registration and login                            |
| Membership                | Application lifecycle, admission and membership register |
| Governance                | Committee authority, mandates and formal decisions       |
| Organisation              | Organisational hierarchy, units and member placement     |
| Reference Geography       | Official geographical information                        |
| Forum                     | Discussions and deliberative participation               |
| Newsletter / Publications | Official communications and publications                 |
| Digital Card capability   | Membership card presentation and verification            |

These responsibilities must remain separate even when the frontend presents information together.

---

## 13. Open Questions — Not Yet Approved

The following points must be clarified before the relevant implementation contracts are finalised.

1. **Workflow ordering:** Is completeness verification always before recommendation, or can the organisation configure either ordering?
2. **Initial placement:** Does the applicant's selected lowest unit become the home automatically after approval, or must a separate authority confirm placement?
3. **Routing precedence:** If the Central Committee configures a specific recommendation committee, does that override the automatic lowest-available-authority rule?
4. **Workflow changes:** What happens to applications already in progress when the organisation changes its workflow?
5. **Transfer history:** How are old and new organisational homes recorded, and when does a transfer become effective?
6. **Missing destination unit:** What happens if the applicant wants to belong to a unit that has not yet been established?
7. **Forum access:** How are temporary suspension, membership termination and other access restrictions reflected in forum participation?
8. **Visibility:** Which committee and member information is public, organisation-wide or restricted?

## 14. Implementation Boundary

This document records business direction. It does not, by itself, authorise implementation or change existing ratified architecture decisions.

Implementation must respect:

- Membership's ownership of membership lifecycle.
- Governance's ownership of authority and formal decisions.
- Organisation's ownership of organisational hierarchy and placement.
- Reference Geography's ownership of official geography.
- Organisation-specific data isolation.
- Authorised access to member information.

**Final business principle:**

PublicDigit provides a standard membership framework that organisations can configure according to their authorised governance rules. Every member has one authoritative membership record per organisation, an organisational home, and access to the appropriate hierarchical organisational spaces, committees and forums.

## **My recommendation**

Treat this as a **business discovery and decision log**, not yet as a ratified technical architecture document.

The next step should be to resolve the eight open questions, then have Session A and Session B use the approved rules as their shared business baseline.