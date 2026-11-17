# **PublicDigit — Principal DDD Architecture Review**

## **Recommended target architecture for Membership, Organisation, Governance, Geography and Forums**

Business direction accepted

Architecture proposal — not yet ratified

My recommendation is to build PublicDigit around one central principle:

**A person becomes a member of an organisation through Membership, belongs to an organisational unit through Organisation, and receives authority and representation through Governance.**

These are three different business facts. They must work together, but must not be owned by the same context.

I would make some important corrections to Parts I and II before implementation.

# **1. The actual bounded-context architecture**

This is the architecture I recommend.

**Identity Context**

Person registration, authentication and PersonRef

Context 1

**Membership**

Applications, verification, recommendation, admission, membership lifecycle and membership register.

Context 2

**Organisation**

Organisational units, hierarchy, member placement, transfers and placement history.

**Governance Context**

Committees, mandates, offices, authority, recommendation authority and formal decisions.

**Reference Geography**

Official geographical reference data.

**Forum**

Unit-level discussions and participation.

**Newsletter / Publications**

Official communication.

**Audit**

Accountability and audit history.

Digital membership card is initially a Membership capability, not a separate bounded context.

The important change is that **Organisation owns placement, not Membership**.

## **2. Responsibility of each context**

| Context             | Owns                                          | Must not own                                   |
| ------------------- | --------------------------------------------- | ---------------------------------------------- |
| Identity            | Person identity and login                     | Membership and committee authority             |
| Membership          | Applications, admission and membership status | Organisational placement                       |
| Organisation        | Units, hierarchy and member placement         | Admission and committee mandates               |
| Governance          | Committees, authority and formal decisions    | Membership ledger and organisational structure |
| Reference Geography | Official geographical units and publications  | Organisation-specific placement                |
| Forum               | Discussions and participation                 | Formal governance decisions                    |
| Audit               | Audit records                                 | Business decisions                             |

This follows the established ownership boundaries of Organisation and Governance, particularly D-142 and D-144, and the admission-authority requirement in D-149.&#x20;

# **3. The complete membership journey**

This is the target business process I recommend.

## **Membership application and admission**

1. **Public application**

   Applicant registers or logs in and selects the organisation and desired organisational unit.
2. **Draft**

   Applicant completes and saves the application.
3. **Submission**

   Application is formally submitted and receives its workflow version.
4. **Completeness verification**

   Responsible authorised committee checks information and evidence.
5. **Recommendation**

   Authorised committee recommends an outcome.
6. **Formal approval or rejection**

   Governance-authorised body records its decision.
7. **Membership activation**

   Membership establishes the authoritative membership record and effective date.
8. **Automatic organisational placement**

   Organisation assigns the member to the selected unit.
9. **Digital card**

   The member receives the digital membership card after membership becomes effective.

**Important architecture distinction:** Membership admission and Organisation placement are separate facts, even though PublicDigit coordinates them as one user journey.

If placement cannot be completed, the system should retain a visible pending-completion state and retry safely. It must not create duplicate membership or placement records.

# **4. Membership workflow configuration**

I recommend that the workflow definition belongs to the Membership bounded context.

The Central Committee controls its configuration, but Governance controls whether the selected committees are authorised.

### **Standard workflow**

**Standard stages**

Fixed order

1

**Submission**

Applicant

2

**Completeness verification**

Configured authorised committee

3

**Recommendation**

Configured authorised committee

4

**Formal decision**

Configured authorised body

5

**Membership activation and card**

Membership / PublicDigit

Additional organisation-specific steps can be inserted without changing the order of the essential stages.

### **Recommended domain model**

Membership should contain:

- `MembershipWorkflowDefinition`
- `MembershipWorkflowVersion`
- `MembershipApplication`
- `ApplicationStep`
- `Membership`
- `MembershipAdmission`

A published workflow version should be immutable.

Each application stores the workflow version under which it was submitted.

For example:

| Application     | Workflow version |
| --------------- | ---------------- |
| Application 001 | Version 1        |
| Application 002 | Version 1        |
| Application 003 | Version 2        |

Changing the organisation's settings does not change applications 001 and 002.

### **Responsibility resolution**

When a committee is assigned to a workflow step, Membership must verify its authority through Governance.

If the responsible committee for the selected unit does not exist, Governance resolves the temporary higher-level authority.

The configured workflow and the authority fallback must work together; neither can independently grant authority.

# **5. Organisation architecture — the most important part**

Organisation must own the entire organisational hierarchy and placement lifecycle.

I recommend the following model.

**Organisation hierarchy**

**Central Unit**

**District A**

**District B**

Each unit can have subordinate units

**Municipality / Ward Units**

Each unit exists independently of whether its own committee has already been established.

### **Recommended aggregates**

| Aggregate                | Responsibility                     |
| ------------------------ | ---------------------------------- |
| `Organisation`           | Organisation identity and settings |
| `OrganisationalUnit`     | Unit identity and hierarchy        |
| `UnitPlacement`          | Current person-to-unit assignment  |
| `PlacementChangeRequest` | Requested organisational transfer  |
| `PlacementHistory`       | Historical placement periods       |

The exact aggregate boundaries should be tested against the existing code before adoption. In particular, `PlacementHistory` may be an append-only record managed by the placement aggregate rather than a separate aggregate.

### **Placement invariants**

I recommend these rules:

1. A person can have only one effective organisational home per organisation at a time.
2. A person must be a member of the organisation before being placed as a member.
3. A placement must reference an existing organisational unit.
4. An authorised transfer closes the old placement and establishes the new placement.
5. Historical placements are never overwritten.
6. Placement changes become effective on their approved effective date.

This is how we avoid Membership becoming responsible for organisational structure.

# **6. Governance architecture — committee authority**

This is where we should model your higher-committee responsibility rule.

Governance must distinguish:

- Permanent committee authority.
- Temporary acting responsibility.
- Formal appointment and mandate.
- Authority to perform a particular membership workflow step.
- Authority to approve a transfer.

### **Example: Ward Committee does not exist**

**Municipality Committee**

Acting responsibility

**Ward 5 organisational unit**

Ward 5 exists, but its committee has not yet been established.

**Ward 5 responsibilities handled by Municipality Committee**

When Ward 5 Committee is established, Governance records the transfer of responsibility.

If it is subsequently dissolved, the acting responsibility returns to the next higher committee.

### **Recommended Governance aggregates**

- `Committee`
- `CommitteeMandate`
- `OfficeAppointment`
- `GovernanceDecision`
- `ActingResponsibility`

`ActingResponsibility` is my proposed model, not an already ratified aggregate.

It should identify the affected unit, responsible committee, authority scope and effective period.

**Important:** The hierarchy identifies the potential higher committee. Governance establishes and validates its actual authority. We should not assume that geographical or organisational proximity alone grants unrestricted authority.

# **7. Transfer architecture**

A member moves from District A to District B.

This should be an Organisation process, not a Membership admission process.

**Current placement**\
District A → Municipality A → Ward 5

**Placement-change application**

Member requests District B → Municipality B → Ward 8.

**Governance authority validation**

Zonal Committee has authority over both source and destination.

**Approved transfer**

Organisation closes the old placement and creates the new placement on the effective date.

The history becomes:

| Placement          | Status     |
| ------------------ | ---------- |
| Ward 5, District A | Historical |
| Ward 8, District B | Current    |

The system preserves both the decision date and effective date.

If the approving authority does not cover both units, the request must be routed to an authority that does. If none can be established, it remains pending rather than being approved by an assumed authority.

# **8. Cross-context communication**

I recommend a **modular monolith with explicit bounded-context boundaries**, rather than independent microservices.

The contexts can share the same application deployment, but they must not directly manipulate one another's tables or aggregates.

This is especially important for PublicDigit's established integration principle: contexts evaluate authoritative information through defined contracts rather than maintaining competing copies of another context's facts. Audit remains the sole event consumer under the established architecture rules.

### **Recommended interactions**

| Request                                    | Responsible context | Authority consulted         |
| ------------------------------------------ | ------------------- | --------------------------- |
| Is this person a registered user?          | Identity            | Identity                    |
| Is this person a member?                   | Membership          | Membership                  |
| Is this committee authorised?              | Governance          | Governance                  |
| Does this organisational unit exist?       | Organisation        | Organisation                |
| Is this the member's current home?         | Organisation        | Organisation                |
| Is membership active?                      | Membership          | Membership                  |
| Can this member participate in this forum? | Forum               | Membership and Organisation |
| Can this member transfer?                  | Organisation        | Governance                  |

### **Admission coordination**

I recommend a durable **Membership Admission Process Manager**.

Its responsibility is to coordinate the complete admission journey without taking ownership of the facts belonging to other contexts.

For example:

1. Membership receives the formal admission decision.
2. Membership establishes the membership record and effective date.
3. The process manager requests placement from Organisation.
4. Organisation verifies the unit and membership eligibility through the appropriate contracts.
5. Organisation records the placement.
6. Membership completes card issuance.
7. Audit records the relevant business actions.

The process manager must support retries, duplicate commands and recovery after failures.

Do not solve this by allowing Membership to insert records directly into Organisation's database.

### **Transfer coordination**

The Organisation context manages the placement-change request.

Governance validates and records the formal decision.

Organisation then executes the placement change on its effective date.

Forum access follows the resulting authoritative placement.

This is a coordinated business process, not one giant transaction spanning every context.

# **9. Forum and member-directory architecture**

We need two distinct hierarchical visibility models.

They are related, but they are not identical.

### **A. Member directory**

An ordinary member can see:

- Members of their own unit.
- Members of subordinate units.

An authorised committee can see members of its own unit and subordinate units according to its authority.

For example, a District Committee can view the members of its district, including its municipalities and wards.

A Ward member does not automatically receive the entire district member directory merely because the district is above their ward.

### **B. Forum participation**

Each organisational unit has its own forum.

The rule is:

**All active members whose home unit is a particular unit or one of its descendants may participate in that unit's forum.**

**Member's home: Ward 5**

- Ward 5 Forum
- Municipality Forum
- District Forum
- Province Forum
- Central Organisation Forum

The member does not automatically get access to sibling wards' or unrelated units' forums.

When a transfer becomes effective, the member's forum permissions are recalculated from the new organisational home.

Forum contributions and historical discussions remain preserved.

# **10. Digital membership card architecture**

I would initially keep the digital card inside Membership.

It is not a separate source of membership authority.

**PublicDigit Digital Membership Card**

Illustrative

## **MEMBERSHIP CARD**

Organisation name

**Member's name**

Membership reference

**ORG-2026-000123**

Home unit

**Ward 5**

Membership status

Active

Illustrative card only. Actual card fields and verification design require separate specification.

The card must always reflect the authoritative membership record.

If membership ends, the card record remains available in the member's personal history, but it must no longer present the membership as active.

# **11. Recommended UX architecture**

The frontend should be organised around four user experiences, not around backend context names.

| User experience        | Main capabilities                                                             |
| ---------------------- | ----------------------------------------------------------------------------- |
| Public applicant       | Public application, draft, submission and tracking                            |
| Central administration | Dashboard, workflow settings, organisation and governance oversight           |
| Committee workbench    | Assigned applications, verification, recommendations and decisions            |
| Member portal          | My Membership, My Organisation, My Committees, My Forums and member directory |

### **Recommended first-level navigation**

**PublicDigit Organisation Portal**

Dashboard

Membership

Organisation Structure

Committees

Forums

Publications

Events & Calendar

Notifications

Administration & Settings

The actual menu must be filtered by the user's role, authority and organisational relationships.

For example, an ordinary member should not see the Central Committee's membership workflow configuration.

# **12. Recommended aggregate and application-service design**

These are my proposed tactical DDD building blocks. They are not yet approved implementation specifications.

| Bounded context | Aggregate / component               | Responsibility                               |
| --------------- | ----------------------------------- | -------------------------------------------- |
| Membership      | `MembershipApplication`             | Application and workflow progression         |
| Membership      | `MembershipWorkflowDefinition`      | Organisation-specific workflow versions      |
| Membership      | `Membership`                        | Authoritative membership lifecycle           |
| Membership      | `MembershipAdmissionProcessManager` | Coordinates admission and placement          |
| Organisation    | `OrganisationalUnit`                | Unit identity and hierarchy                  |
| Organisation    | `UnitPlacement`                     | Current member placement                     |
| Organisation    | `PlacementChangeRequest`            | Member's transfer request                    |
| Organisation    | Placement history                   | Previous and current placement periods       |
| Governance      | `Committee`                         | Committee identity and lifecycle             |
| Governance      | `CommitteeMandate`                  | Formal authority and scope                   |
| Governance      | `GovernanceDecision`                | Authoritative decisions                      |
| Governance      | `ActingResponsibility`              | Temporary higher-level responsibility        |
| Forum           | `UnitForum`                         | Forum associated with an organisational unit |

Two important design choices:

- Do not put thousands of members inside an `OrganisationalUnit` aggregate. Unit membership should be maintained separately.
- Do not allow Membership, Organisation and Governance to share aggregates or write directly into one another's persistence tables.

The current-member list, hierarchical directory and committee dashboards should be read experiences built from the authoritative information of these contexts, with access checks applied.

# **13. Architectural invariants**

I recommend making these invariants explicit in the architecture documentation.

| ID   | Invariant                                                                     |
| ---- | ----------------------------------------------------------------------------- |
| A-01 | One authoritative membership record per person and organisation.              |
| A-02 | One effective organisational home per active member per organisation.         |
| A-03 | Membership admission does not itself own organisational placement.            |
| A-04 | An organisational unit may exist without its own committee.                   |
| A-05 | An absent unit committee is covered by the next higher authorised committee.  |
| A-06 | Committee authority cannot be invented by workflow configuration.             |
| A-07 | Previous organisational placements are never overwritten.                     |
| A-08 | Placement transfers require an authorised decision.                           |
| A-09 | Forum access follows effective organisational placement.                      |
| A-10 | Ended membership cannot retain active member participation rights.            |
| A-11 | Historical records remain available according to retention and privacy rules. |
| A-12 | All member information is organisation-isolated and access-controlled.        |
| A-13 | Workflow changes do not automatically migrate existing applications.          |
| A-14 | Digital cards cannot independently establish membership.                      |

# **14. Corrections to the decision log**

I recommend the following changes to the existing Parts I and II.

| Subject                | Principal DDD correction                                                      |
| ---------------------- | ----------------------------------------------------------------------------- |
| Draft and submission   | Draft is pre-submission; verification begins after submission.                |
| Workflow sequence      | Submission → completeness verification → recommendation → approval/rejection. |
| Initial placement      | Membership initiates the process; Organisation records the placement.         |
| Placement changes      | Organisation owns the transfer request and placement history.                 |
| Admission authority    | Governance records the formal decision; Membership applies it.                |
| Committee absence      | Governance records or resolves acting responsibility.                         |
| Workflow configuration | Membership owns the workflow definition; Governance validates authority.      |
| Member visibility      | Separate ordinary member directory from authorised administrative register.   |
| Forum access           | Derived from current membership status and effective placement.               |
| Digital card           | Initially a Membership capability, not a new bounded context.                 |

## **15. What remains to be specified?**

The eight business questions are resolved. I would not reopen them.

However, the following technical and operational details still need specification:

1. How an application is amended after submission.
2. How the system handles a missing or dissolved committee during an application already in progress.
3. How an acting committee's temporary authority is recorded and ended.
4. How pending transfers, effective dates and concurrent transfer requests are handled.
5. How membership activation and organisational placement recover from partial failures.
6. Which personal information is visible in the ordinary member directory.
7. How membership card verification works externally.
8. How workflow configuration is authorised, published and audited.

These are design questions, not reasons to change the business decisions already made.

# **16. My final Principal DDD recommendation**

# **Recommended target architecture**

**One modular platform, independent business contexts, explicit authority and one coherent user experience.**

- Membership controls who is a member.
- Organisation controls where the member belongs.
- Governance controls who has authority.
- Reference Geography provides official geographical information.
- Forum controls where members deliberate.
- Audit preserves accountability.

I would implement this in the following order:

1. **First — Complete Membership**

   Finish the existing Membership lifecycle and application architecture. Do not introduce a second membership model.
2. **Second — Organisation placement**

   Define unit hierarchy, initial placement, placement history and transfers.
3. **Third — Governance integration**

   Connect committee mandates, acting responsibilities and formal admission/transfer decisions.
4. **Fourth — Frontend integration**

   Build the public application, committee workbench, administrator portal and member portal against actual contracts.
5. **Fifth — Forum integration**

   Implement hierarchical forum access based on active membership and effective organisational placement.
6. **Sixth — Complete member experience**

   Add directory, committee views, digital card, notifications and publications.

## **17. What I would do next**

I recommend producing one authoritative document:

**PublicDigit — Principal DDD Architecture & Business Rules Baseline, Revision 1**

It should contain:

- Corrected Part I and Part II.
- The target bounded-context architecture above.
- Context ownership and integration contracts.
- Membership admission and placement processes.
- Governance authority and acting responsibility.
- Transfer and historical-record rules.
- Forum and member-directory access rules.
- Architectural invariants.
- Outstanding design questions.
- Implementation boundaries for Session A and Session B.

My recommendation is to make this the common reference for both sessions. Session A should first check it against the existing backend and ratified architecture; Session B should use it to design the complete navigation and user journeys. Neither should independently reinterpret the business rules.

**Principal conclusion:** PublicDigit should not be designed as a membership application with some committee screens added to it. It should be designed as an organisation-governance platform in which membership, organisational belonging and authority are distinct but coordinated business capabilities.