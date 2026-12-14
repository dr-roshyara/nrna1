# Review commission RV-20261214-05 : the PL-13 minimum organisation calendar design

**Status: APPROVED by the Principal, 2026-12-14.** The Principal's words: *"I approve all three independent design-review commissions: 1. MEM-07 revised membership application design. 2. PL-13 Organisation calendar design. 3. PBDIGIT-454 Organisation person-record design."*
**Conditions, as the Principal stated them:** reviews 1 and 3 run in parallel; review 2 proceeds independently; every reviewer reports directly to the Principal; reviewers stay independent and read-only; **no implementation or Build Authorisation is granted by this approval.** Saved and issued by PDGE on that instruction. **The Principal starts the reviewer directly.** This is review 2; it proceeds independently.

- **Subject:** `docs/publicdigit/organisation/2026-12-14-pl13-minimum-organisation-calendar-design.md`, SHA-256 `567ff0b31e06df9bcfeb29903a8a1e8163672e7f77b37685e28c822c26cbb3ea`, commit `2d8b3e13a`. Author: PD-Architect. Authority: D-595 (design only).
- **Risk tier:** R2, so a full review (D-585).
- **Reviewer:** PD-Reviewer, started by the Principal in its own session. It reports to the Principal directly and is read-only.
- **Artefacts:** the subject's §8 list, as named by the author. The register at HEAD: D-239, D-356, D-369, D-374, D-377, D-379, D-412, D-418, D-424, D-452, D-454, D-502, D-589 … D-597. Code read only.
- **Questions:**
  - The author's 11 challenge points (§8).
  - **(a)** Does any statement invent an authority, rule or concept not grounded in the register?
  - **(b) The clock question (review point 4):** are Membership's ledger clock and D-418's organisation clock the same database clock? If not, is Q-CAL-3 option A wrong?
  - **(c)** Is P3b (PBDIGIT-418) rightly argued not to be needed for S3-1e?
  - **(d)** Is DEP-C1 accurate: no entry point establishes a time zone outside tests?
  - **(e)** Is CAL-2 (the decision date is the organisation's today, never caller-supplied) consistent with D-590 and with the existing `AdmitMember.decisionDate`?
  - **(f)** Are Q-CAL-1 … 4 complete and neutrally framed?
  - **(g)** Over-claims.
- **Exclusions:**
  - S3-1e's design (not started);
  - the person-record design;
  - any slice plan or code.
- **Output:**
  - an activation check and a commission check;
  - the sources with fingerprints;
  - findings by severity;
  - referrals to the Principal;
  - a verdict from ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT;
  - a completion declaration.
