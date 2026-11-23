# Brief for counsel: legal basis for PublicDigit member newsletters (U-3 / COM-03)

| | |
|---|---|
| **Status** | **Prepared for the Principal to send to counsel.** Not sent by Session A; no counsel has been contacted by this document. Contains **questions only, no legal conclusions.** |
| **Date** | 2026-11-23 |
| **Decision** | D-353 (commission the review now); development may proceed, **production sending blocked** until counsel's answer is recorded and the Principal authorises sending |
| **Open since** | D-151 [LQ] (2026-11-10), D-158 (newsletter design accepted subject to counsel), COM-03 / U-3 (register), D-310 (legacy newsletter sending frozen) |

## 1. The situation (facts)
- **PublicDigit** is a software platform used by political parties and other membership organisations. Each organisation has its own separate database.
- **What would be sent:** Newsletter Release 1 lets an organisation send news and announcements by e-mail to its own members (D-351).
- **Who sends:** only a person the organisation's competent body has formally designated as editor for that newsletter series (D-58, D-352).
- **Who receives** (D-161, D-168, D-213):
  - members whose membership is **in force and not suspended**, unless the organisation's written rules say otherwise;
  - later releases also reach other persons a series' creating decision names (D-57, D-58, D-213 (2)). Outside subscribers come later still, as a separate capability (D-57).
- **Opting out:** members may opt out of any series, per series, and re-subscribe (D-151). Formal notices (for example convocations) are not newsletters and are not affected. Editors see how many opted out, never who.
- **What is stored:** the recipient list frozen at the moment of sending, and delivery records (sent, delivered, bounced, failed).
- **Membership data** shows that a person is a member of a **political party**.
- **Where:** the platform is operated from Germany; the organisations and members are mainly in Germany and the EU. *(Please correct if other jurisdictions apply.)*
- **The legacy newsletter** (subscriber lists with consent history) exists, and its sending is frozen (D-310).

## 2. Questions for counsel
1. **Legal basis:** on which basis may a political party send newsletters to its own members by e-mail? Does the answer differ for ordinary news, political content and formal notices?
2. **Special-category data:** party membership may reveal political opinions. What follows for processing the recipient list, the audience snapshot and the delivery records, and for each party (the controller) and PublicDigit (the processor)?
3. **Consent versus membership relationship:** is consent required, or does membership suffice? If consent is needed, what form, proof and withdrawal are required? Is per-series opt-out (D-151) sufficient, or is a global opt-out also required?
4. **Electronic-marketing rules (e.g. UWG § 7, ePrivacy):** do they apply to member newsletters of a party? To formal notices?
5. **Recipients beyond members:** later releases reach non-members in named capacities, and outside subscribers come later. What changes for them?
6. **Legacy subscriber lists:** may existing consents from the legacy newsletter be carried over, or must they be collected again?
7. **Retention:** how long may audience snapshots, delivery records and opt-out records be kept? What evidence must be kept to prove lawful sending?
8. **Roles and contracts:** what must the data-processing agreement between each party and the platform operator cover for newsletters? This includes email delivery providers (sub-processors) and transfers outside the EU.
9. **Information duties:** what must each newsletter and the sign-up and membership processes tell members?
10. **Restrictions on Release 1:** is anything in the planned audience or sending process (section 1) not permitted, or permitted only with conditions?

## 3. What the answer will be used for
- Recorded in the register (COM-03) and the decision record. It sets the conditions under which the Principal may authorise production sending.
- Possibly design changes to Release 1 (for example a global opt-out, consent records, retention limits) **before** sending is enabled.

## 4. Not asked here
Legal questions on elections, voting or the Forum (separate). Anything about the legacy newsletter beyond question 6.

## 5. One architectural question for the Principal (not for counsel)
**Where does the e-mail address that newsletters use come from?** The Principal answered "Identity owns it" (2026-11-23). The existing decisions say otherwise:
- **D-102:** Identity verifies only the **login address**; contact addresses stay in the organisation's own person profile.
- **D-179:** "nothing else is ever sent" to the login address except account-security notices.
- **D-113:** members who never registered have no login address.

**Decided 2026-11-23 (D-354):** the delivery address is the contact address in the organisation's own member profile (D-101), read by the Newsletter through Organisation's published interface; Identity's login address is not used. *(For counsel: the controller of that address is each party; see question 8.)*

**Traceability:** D-57, D-58, D-151, D-158, D-161, D-168, D-213, D-310, D-351, D-352, D-353; register COM-03.
