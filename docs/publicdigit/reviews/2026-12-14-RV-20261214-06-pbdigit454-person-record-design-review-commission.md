# Review commission RV-20261214-06 : the PBDIGIT-454 applicant person-record design

**Status: APPROVED by the Principal, 2026-12-14.** The Principal's words: *"I approve all three independent design-review commissions: 1. MEM-07 revised membership application design. 2. PL-13 Organisation calendar design. 3. PBDIGIT-454 Organisation person-record design."*
**Conditions, as the Principal stated them:** reviews 1 and 3 run in parallel; review 2 proceeds independently; every reviewer reports directly to the Principal; reviewers stay independent and read-only; **no implementation or Build Authorisation is granted by this approval.** Saved and issued by PDGE on that instruction. **The Principal starts the reviewer directly.** This is review 3; it runs in parallel with review 1 (RV-20261214-03).

- **Subject:** `docs/publicdigit/organisation/2026-12-14-pbdigit454-applicant-person-record-design.md`, SHA-256 `feefa4abf08dd0fa7e6c1468bd29ac6e0543f978a5b327c515f2f7af98f0d8eb`, commit `6a1526d54`. Author: PD-Architect. Authority: D-597 (design only).
- **Risk tier:** R2, so a full review (D-585). It touches Identity, Organisation and the MEM-07 entry point.
- **Reviewer:** PD-Reviewer, started by the Principal. It reports to the Principal directly and is read-only.
- **Artefacts:** the subject's §9 list. The register at HEAD: D-210, D-562, D-583, D-589, D-597; the Identity decisions behind "bindings only by redemption" and IssueClaim / RedeemClaim (D-196, D-200, D-244, D-327, D-365); Q-S3-9 (a). MEM-07 Rev 2.3 (`fcf8caa2c`), for R-M1 only. Code read only: IssueReference, RecordPerson, RedeemClaim, IssueClaim, OrganisationBindings, ActingRef.
- **Questions:**
  - The author's 10 challenge points (§9).
  - **(a) The central claim:** can a newcomer without an officer-issued claim really hold no organisation reference, so that MEM-07's applicant cannot exist? Verify this against the code.
  - **(b)** Is "after admission" rightly excluded? Would re-keying be a second admission route (D-589)?
  - **(c)** Does option A's new self-link operation stay narrow, linking only to the reference issued in the same registration? Is the amendment of Identity's rule stated honestly?
  - **(d)** Is option B fairly assessed against D-562?
  - **(e)** Do Membership and Organisation keep their boundaries (D-210)?
  - **(f)** Are Q-P0 … Q-P5 and R-M1 complete and neutral?
  - **(g)** Over-claims.
  - **(h) The Principal's condition:** assess option A (self-registration and controlled self-linking) against the existing decision that anyone may apply (D-562). **The reviewer must not change the officer-only linking rule;** that change needs the Principal's explicit decision (Q-P1). Contact verification, the retention of people never admitted, and duplicate registrations (Q-P3 … Q-P5) must stay visible, not be assumed.
- **Exclusions:**
  - any slice plan or code;
  - MEM-07 apart from R-M1;
  - the calendar design.
- **Output:**
  - an activation check and a commission check;
  - the sources with fingerprints;
  - findings by severity;
  - referrals to the Principal;
  - a verdict from ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT;
  - a completion declaration.
