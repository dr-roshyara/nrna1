# PBDIGIT-454: a person admitted by application has no Organisation person record, so the newsletter cannot reach them (backlog; PROPOSED; NOT AUTHORISED)

**Status:** AUTHORISED · design only (D-597); design committed (`6a1526d54`), review RV-20261214-06 running; no implementation authorised. **Wider finding of the design:** a newcomer needs an Organisation person record and a linked reference BEFORE applying (MEM-07 T0), not only to receive the newsletter *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

- **Opened** as a proposed backlog item by PDGE on the Principal's instruction (2026-12-14: *"yes, open both work items"*). **Not authorised:** no plan, design or build.
- **The four questions (D-593):**
  1. **Minimum-capability step advanced:** step 1 → step 2 of D-423, Membership → Newsletter. A member gained by application must be able to receive the newsletter.
  2. **Authorising decision:** none yet. This item only records the gap. Planning needs the Principal's instruction.
  3. **Dependency it satisfies:** Newsletter R1 end to end (C-5), for members admitted through MEM-07 (PBDIGIT-402).
  4. **Evidence of completion:** a test showing that a person admitted through the MEM-07 path appears in K-4 `MembersOfScopeAsAt` for the root unit, with a contact the delivery can use, without Membership reading Organisation or Communication reading Membership.
- **Finding (DEP-J1).** Raised by PDGE as an observation, verified by PD-Architect in MEM-07 part 1 Revision 2.3 (`fcf8caa2c`):
  - K-4's audience keys are the references carried by Organisation's person records (`app/Contexts/Organisation/Application/Published/MembersOfScopeAsAt.php`, docblock item 3).
  - The S-3 person-record handlers have no actor-facing caller except S-5, the import (`app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php:59-60`).
  - **So an applicant admitted by self-service has no evident Organisation person record or contact,** and is unreachable by K-4 and by delivery.
- **Owner:** **Organisation** (person records, contacts, K-4). Membership and Communication must not cross their boundaries to fix it (D-210 §4; baseline :165).
- **Not decided here:**
  - what creates the person record: the applicant, an Organisation step after admission, or a reaction to the admission;
  - where the contact comes from;
  - whether it belongs with MEM-09 (initial placement), ORG-04 or a new slice.
  These need PD-Architect's design and the Principal's rulings.
- **Must not start** before the Principal instructs planning. It must not alter MEM-07's accepted rulings (D-589 … D-592).
- **Traceability:** D-423; D-568 (MEM-07 before Newsletter R1); D-589; PBDIGIT-402; PBDIGIT-445 (K-4); PBDIGIT-446 (Newsletter R1); MEM-07 Rev 2.3 DEP-J1.
