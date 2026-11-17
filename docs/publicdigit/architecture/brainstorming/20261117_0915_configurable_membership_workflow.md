Agreed. This is the better long-term design for PublicDigit.

**PublicDigit provides a standard membership workflow. The organisation's Central Committee can extend and configure that workflow according to its constitution and governance rules.**

## **1. Two levels of process configuration**

Platform standard

**PublicDigit standard membership process**

1. Application
2. Draft verification
3. Recommendation
4. Approval or rejection
5. Digital membership card issuance

Organisation configuration

**Central Committee can customise**

- Add additional steps.
- Assign a responsible committee to each step.
- Select authorised committees from the organisation hierarchy.
- Define the order of steps.
- Activate and publish the workflow.

## **2. Example: Extended membership process**

An organisation might configure:

| Step | Process               | Responsible            |
| ---- | --------------------- | ---------------------- |
| 1    | Application           | Applicant              |
| 2    | Completeness check    | Ward Committee         |
| 3    | Local verification    | Ward Committee         |
| 4    | Recommendation        | Municipality Committee |
| 5    | Additional review     | Province Committee     |
| 6    | Final approval        | District Committee     |
| 7    | Digital card issuance | PublicDigit            |

This is only an example. Another organisation may use fewer or more steps.

## **3. What should the settings page offer?**

**Membership Workflow Builder**

STANDARD WORKFLOW

Enabled

01

**Application**



Standard



Responsible: Applicant

02

**Completeness check**



Responsible: Ward Committee

03

**Recommendation**



Responsible: Municipality Committee

04

**Approval**



Responsible: District Committee

05

**Digital card**



Standard



Responsible: Automatic

**Add process step**

Add an organisation-specific step

## **4. Four rules I recommend**

1. Standard steps cannot be accidentally removed if they are essential to the membership lifecycle.
2. Additional steps must have a responsible authorised committee.
3. Workflow changes are versioned and audited.
4. Applications already in progress retain their original workflow version unless an authorised migration is explicitly performed.

The system must also distinguish recommendation, verification and formal approval. A committee cannot gain authority simply because an administrator selects it.

## **5. Architectural direction**

- **Governance:** defines and validates committee authority.
- **Organisation:** provides organisational units and hierarchy.
- **Membership:** executes the configured application workflow.
- **PublicDigit platform:** provides the standard workflow and configuration experience.

My recommendation is to call this capability **Organisation Membership Workflow Configuration**.

**One important principle: PublicDigit standardises the framework; each organisation controls its authorised membership procedure.**

Excellent. We are now defining the complete **Organisation Owner, Administrator and Member Experience** of PublicDigit.

We have already agreed on three important capabilities. I would add the following to complete the business picture.

# **1. What we have agreed so far**

Agreed business direction

| Capability              | Agreed behaviour                                                                                 |
| ----------------------- | ------------------------------------------------------------------------------------------------ |
| Membership application  | Public application → Draft → Recommendation → Verification → Approval / Rejection → Digital card |
| Process settings        | Central Committee configures responsibilities and can add organisation-specific steps            |
| Membership association  | Member has a lowest organisational home unit                                                     |
| Hierarchical visibility | Member appears in the lists of the home unit and all its upper hierarchical units                |
| Access control          | Member lists are visible only to authorised bodies                                               |
| Member experience       | Member can see personal forums, organisation structure and committee members                     |

# **2. What else does an organisation need?**

I recommend eight additional capabilities.

**1. My Membership**

- My membership card.
- Current membership status.
- My membership history.
- My organisational home unit.
- My applications and decisions.

[Bettermode Reviews 2026: Details, Pricing, & Features | G2](https://images.openai.com/static-rsc-4/WnSQv42Pb1E6EM8v9sqXKpWYtfwDPbTrFqyaAronkR49B8tT2fnKuW2S71Aomo8bFoe9iKW-elpgmv-K712KLcHgRMKjw-Y338BBLa45te2m1NHYdjV4_3du4oPzP6wtwhA1VqWYgeesktPUbJQydbehGuzmB1w5uq4JtWpVrh4?purpose=inline)

**2. My Forums**

- Participate in authorised forums.
- View discussions and announcements.
- Submit proposals.
- Follow discussions and decisions.

Formal decisions remain with Governance.

[Holi | Organization Dashboard by Jordan Berndt on Dribbble](https://images.openai.com/static-rsc-4/1Eyjf_F8BFQkDSlkyzGv4nu2VQUJ7b4mOfcmDFMCXhpuPawvYGAT16BYLGXySeEwnbSJeImZDWCx0_oW60jzNAAtBG3grMMb4mvSaDv0vrOGA1WpGuvw8W34i-ry844cWOInCVBrfpLn3MRs6LZdRzkTa8SeUbE71W4_nbm-39U?purpose=inline)

**3. My Organisation**

- View organisational hierarchy.
- Explore units and committees.
- Identify responsible authorities.
- See where my home unit belongs.

[Employee Directories, Profiles, + Blocks — Knowledge Architecture](https://images.openai.com/static-rsc-4/9zneU6mmw8YeVopAfR27Z9F-9ZgwXawXXNcGU_uIg_mCwxwn3SJtzF_jhjWjehXU3Ofq7I1tIX94GiY4qzFh5zyWFBd9VPWFvY26KrcfwnDYMsn3iS0R0g19tpwjp7hfI4vwBUlMeivKhLVrGoq2EpAE5-XobPkc2yxXvHLPfc4?purpose=inline)

**4. Committees and Representatives**

- View committee members.
- See office holders.
- View appointment periods.
- Understand committee responsibilities.

Confidential information remains restricted.

[Newsletter and Email Writing Service |Digital Marketing StudioGenix](https://images.openai.com/static-rsc-4/xwFr29QjfE7DdpPuZRZ2Sm2bCLzV-SePKoBGsaW0C14DF8dOaGXXaxjIodkAuWmi3VfDsu7WYiC2I_vxtexFs25iagIUPrhAQWZZN0VHJCMfvErDSQgFIRiz4hzZ4CywIo7ADGuwkK7fYjd8R-AkC4DB2z_3WM8-LlZp8_8lJcg?purpose=inline)

**5. News and Publications**

- Organisation announcements.
- Newsletters.
- Official publications.
- Important organisational notices.

[Covision CMS - Agenda for Event Planning Platform by Ryse Digital Agency on Dribbble](https://images.openai.com/static-rsc-4/WZQzDh8NvzFXmoBY4JBpYL9aSkF834Y63PABFKwZiXHS3hs9ZLz6Qh3w2apt82KfaYHxz3e5IJwif-wzXn5sT2yus0Q6w5Fgx17j_1FKFO-flstaQgksTU49XSV7CvU0cqfw_v2_0i7-_sNWcHsCz9MrOQoj0qgOdqxom1E9Rdc?purpose=inline)

**6. Events and Calendar**

- Meetings.
- Conferences.
- Elections.
- Events relevant to the member's unit and organisation.

[TruLern | Complete White-Label LMS | Build Your Learning Platform](https://images.openai.com/static-rsc-4/4Fpd32DW_-RquJXHxHNXV09q0fVqX7TzyYkOao0YcmE1s1U1WlYkLmFrWtJxIPDhBz_DoiTYrffa2dNVeSsxWtbBv2yW1_YfluAX6D4mv5kOg2S5JSOjmi2Yu7oil94lXHKvd_VkFbSNn6BnH0czJ3v-qRwKeEPKADJNVYTcSzE?purpose=inline)

**7. Notifications and Tasks**

- Application status changes.
- Meeting invitations.
- New announcements.
- Forum activity.
- Decisions requiring the member's attention.

[Quick Start Guide - AGU (American Geophysical Union)](https://images.openai.com/static-rsc-4/no_p3XFEHIGGuL1mkDgTFLNL7dBZtM-0EzgoZatbmK2hlccCJNHhyXI-9M90i6pOhZhFnKaPg9wHzZwHkFmvyfbJ2NlU4qJKoK7YnQ3kw5pnQ5k9R6RxL3N8aXyh1lIEv1KGkDKmEijqUstQGVyfjUErTXDXA-VgXP5iLypxK-E?purpose=inline)

**8. Personal Settings**

- Contact details.
- Address information.
- Communication preferences.
- Privacy and consent.
- Account security.

# **3. Three different user experiences**

We should not show everybody the same dashboard.

**Organisation Owner / Central Committee**

Strategic control

- Organisation-wide overview.
- Membership process configuration.
- Governance and authority.
- Organisational structure.
- Committee management.
- Publications and communication.

  **Unit / Committee Administrator**

  Operational management
- Applications assigned to the committee.
- Members within authorised hierarchy.
- Recommendation and verification tasks.
- Meetings and committee work.
- Unit-level information.

  **Ordinary Member**

  Personal experience
- My membership and card.
- My organisational home.
- My forums.
- My committees and representatives.
- News, publications and events.
- Notifications.

# **4. The most important UX principle**

**One organisation, one membership register, different authorised views.**

For example, a member belongs to Ward 5.

- Ward Committee sees its Ward 5 members.
- Municipality Committee sees its municipality members, including Ward 5.
- District Committee sees its district members.
- Central Committee sees all organisation members.
- The ordinary member sees their own membership information, not the private membership register.

The same information should not be copied into separate membership databases for every level.

# **5. My proposed complete first-level navigation**

**PublicDigit — Organisation Portal**

**Dashboard**

**Membership**

**Organisation Structure**

**Committees**

**Forums**

**News & Publications**

**Events & Calendar**

**Notifications**

**Administration & Settings**

This is the navigation concept, not a commitment to build every section immediately.

# **6. Three business questions to settle next**

I suggest we discuss these one at a time.

**Question 1 — Member placement**

Can a member change their organisational home unit when they move from one municipality or ward to another? Should this require approval by the responsible authority?

**Question 2 — Committee visibility**

Should an ordinary member be able to see all committees in their organisation, or only committees in their own unit and its upper hierarchy?

**Question 3 — Member participation**

Should every member be able to participate in organisation-wide forums, or should some forums be restricted to particular units, committees or membership categories?

My recommendation is to settle these business rules before Session B designs the complete navigation and before Session A creates additional backend contracts.