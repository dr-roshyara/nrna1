# Review commission RV-20261214-03: MEM-07 part 1 (structure), Revision 2.3 (re-review)

**Status: APPROVED by the Principal, 2026-12-14.** The Principal's words: *"I approve all three independent design-review commissions: 1. MEM-07 revised membership application design. 2. PL-13 Organisation calendar design. 3. PBDIGIT-454 Organisation person-record design."*
**Conditions, as the Principal stated them:** reviews 1 and 3 run in parallel; review 2 proceeds independently; every reviewer reports directly to the Principal; reviewers stay independent and read-only; **no implementation or Build Authorisation is granted by this approval.** Saved and issued by PDGE on that instruction. **The Principal starts the reviewer directly.**

**Drafted by:** PDGE. Rule A: PDGE drafts; the Principal approves and issues.
**Pre-conditions:**
- Revision 2.3 is committed as `fcf8caa2c` by its author, PD-Architect, by explicit path.
- The RV-20261214-01 report is filed (`76e54b474`).

## 1 · Reviewer, independence, reporting
- **The reviewer:** PD-Reviewer, started by the Principal as its own fresh top-level session. It may be the RV-20261214-01 reviewer or a new one; the Principal chooses. If it is the same reviewer, it must declare that.
- **Reporting:** directly to the Principal, unchanged. Read-only: no repair, no design change, no decision.
- **Risk tier:** design review of a Membership aggregate, so a full review (R2, D-585).
- **Note, pending P-1 of RV-20261214-02:** whether a reviewer working as a subagent of its own skill session counts as PD-Reviewer under D-579 F-5 is not yet ruled. The reviewer declares how it runs.

## 2 · Subject and authorship
- **Subject:** `docs/publicdigit/membership/2026-12-14-mem07-tactical-design-structure-rev2-3.md`.
- **Author:** PD-Architect.
- **Drafter:** this commission was drafted by PDGE, who relayed the rulings and the findings verbatim to the author. Treat PDGE's framing as non-independent. The reviewer may add questions of its own.

## 3 · Artefacts (SHA-256 of the file content at HEAD `fcf8caa2c`)
| Path | SHA-256 | State |
|---|---|---|
| `docs/publicdigit/membership/2026-12-14-mem07-tactical-design-structure-rev2-3.md` | `4416ff4e8719611baa79511b8f49b2cad3722cc121b4aa23e8efaf5a2d503ab8` | committed `fcf8caa2c` (the subject) |
| `docs/publicdigit/membership/2026-12-14-mem07-tactical-design-structure-rev2-2.md` | `6d02c64e8eae26ac77a97728cf97b4b06af98f99d02ff302552e05455c6b9a3a` | committed `2820a79c2` (the base) |
| `docs/publicdigit/reviews/2026-12-14-RV-20261214-01-report.md` | `d6a3b862fe378fefb7fa0d1ff3c8589a50071834284a0226ce120ddf58145f91` | committed `76e54b474` (filed by PD-Architect from the reviewer session's original; no header by the reviewer's requirement; the byte check against the Principal's copy is reported by the reviewer session) |
| `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` | `b29678e4df6321723a9bc41346484f8821ab576daea765ffa851db43cc884c83` | committed. Read §11.359, §11.360, §11.363, §11.364, §11.366, plus D-149, D-163, D-167, D-205 |
| `docs/publicdigit/architecture/reviews/2026-11-03-organisation-membership-constitutional-authority-discovery-preparation.md` | `77d5b76236c7f9510b250f2d8ff965e060f5d6ee2625e1cccc9bbcbadf41f020` | committed. D-1, D-2 and D-5(b) at :290-301 |
| `docs/publicdigit/backlog/PBDIGIT-402-membership-admission-journey.md` | `f6674144b5380f6169d4cefbc559433e68400d63a6337bcf13e09a2d12f2d3c6` | committed |

**Code, read only** (no hash; the working tree at HEAD):
- `app/Contexts/Membership/Application/Organisational/{AdmitMemberHandler,AdmitMember,RecordAttestedMembership,DecideAndAppend}.php`
- `Domain/Organisational/{Member,AuthorityEvidence,AuthorityBasis}.php`
- `Application/Organisational/Ports/{AuthorityCheckPort,AuthorityRequest}.php`
- `Infrastructure/Adapters/Governance/GovernanceAttestedMembershipAuthority.php`
- `Infrastructure/Providers/MembershipServiceProvider.php:134-147`
- `Infrastructure/Organisational/InterimRoleAuthority.php`
- `app/Contexts/Organisation/Application/Published/MembersOfScopeAsAt.php`
- `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php:40-60`

### 3a · Added on the Principal's condition: the person-record prerequisite
| `docs/publicdigit/organisation/2026-12-14-pbdigit454-applicant-person-record-design.md` | `feefa4abf08dd0fa7e6c1468bd29ac6e0543f978a5b327c515f2f7af98f0d8eb` | committed `6a1526d54`. Read for its central finding and its referral R-M1 only; it is reviewed separately, in RV-20261214-06 |

The finding: a newcomer has no organisation reference unless an officer-issued claim is redeemed, so MEM-07's applicant (D-562) cannot exist without an Organisation person record created and linked **before** the application. **Rev 2.3 predates this finding. The reviewer must not review it as though an application could start without such a record.**

## 4 · Scope and exclusions
- **In scope:** Revision 2.3 as a whole, and its conformance with D-589 … D-593 and with the RV-20261214-01 findings F-01 … F-11.
- **Excluded:**
  - implementation, slice plans and tests (D-581);
  - decisions 4–8, except to check that nothing in them is quietly settled;
  - the C-1b design;
  - the role review;
  - PBDIGIT-452.
- **The reviewer does not choose:** the D-591 closing option, Q-R1, R-5, or Q-R6. It assesses only whether they are presented completely and neutrally, with the record's evidence.

## 5 · Questions
1. **Closure:** is each of F-01 … F-11 closed, partly closed, or open, with evidence?
2. **D-589:** does the design derive the path from D-1, D-2 and D-163; reuse the existing admit act; preserve the declaration, the authorised decision and the term; and create no second write path? Does "option A, the decision performed through the Admit" keep the decision with Governance (D-566 as clarified)?
3. **D-590:** is the effective date the decision date everywhere (T7, the invariants, the acceptance criteria, the examples), with no scheduling?
4. **D-591:** does the proposal cover all five points, and is **nothing settled**? Do D-582's seven states still stand in the design's operative text?
5. **D-592:** is INV-7 withdrawn everywhere and placed among the decision-8 inputs?
6. **F-04:** is the transition table now complete (T0, the edit and amend commands, the triggers, the "not Authorised" paths)?
7. **F-05 and F-06:** is the authority evidence correctly reused, and is the dropped `office` safe? Are the statements about the existing adapter and the S3-1e dependency true against the code?
8. **Q-R6 (the unit reference):** is it consistent with B-1 ("Membership never reads Organisation") and D-584, and are the options presented fairly?
9. **Q-R1:** is it reworded correctly under D-589?
10. **DEP-J1:** is the claim about the journey accurate against the code? The claim: an applicant admitted by self-service has no Organisation person record, so K-4 and the newsletter cannot reach them.
11. **D-593:** do the four answers in §00 hold?
12. **Over-claims:** does any statement exceed its evidence?
13. **New defects** introduced by Revision 2.3.
14. The author's 14 challenge points, at the reviewer's judgement.
15. **The person-record prerequisite (the Principal's condition):**
    - (a) Does the application require an existing Organisation person record?
    - (b) Is the record created before submission?
    - (c) Is the relationship between the person and the record established safely?
    - (d) Are the Membership and Organisation boundaries preserved?
    - (e) Does the design reflect D-562 ("any person … may apply")?
    - Assess the consequences of the finding for T0, R-X1 and R-X2 and the acceptance criteria. **Do not approve option A and do not change any business rule;** refer what needs a ruling.

## 6 · Required output
- An activation check.
- A commission check.
- A source register with fingerprints (computed, or "source-declared").
- Findings by severity, each with evidence and an impact.
- The closure table for F-01 … F-11.
- Decision referrals, to the Principal only.
- A verdict from the house set: ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT.
- A fingerprint statement.
- A completion declaration.
