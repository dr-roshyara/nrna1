# Review commission RV-20261214-16: tiny re-check of the RV-20261214-15 corrections (PBDIGIT-456 Rev 2.0 step 4 (b); small fixes) (R3, tiny)

**Status: ISSUED, 2026-12-14, at HEAD `168d461ae` (the filing commit is the next commit).** Approved by the Principal. The approved draft's SHA-256 was `0cb49483ec897ad71aff24510f57021c8b3f11bab3155eab1badbca542c34138`; only this status line and the approval block below were filled at filing. Drafted by PDGE under D-640 (2) ("Tiny re-check of that step").

```
Principal approval:   APPROVED
Approved by:          Principal
Date:                 2026-12-14
Decision reference:   D-641; the Principal's answer in the PDGE session (AskUserQuestion, verbatim):
                      "Do you approve the tiny re-check request RV-20261214-16 (only the corrected step 4 (b) of the save-hook plan Rev 2.0, its new test, and the small fixes in the records plan Rev 4.7 and rules Rev 13; three separate verdicts; fingerprint 0cb49483…4138) as a review only, so that I file it and you can start the reviewer?" — "Approve (Recommended)"
Approval scope:       RV-20261214-16 review commission only. No protocol adoption, no plan acceptance,
                      no risk acceptance, no Build Authorisation.
Issue-time baseline:  captured by PDGE at HEAD 168d461ae: all pinned SHA-256 values re-verified against
                      the repository and matched (I5 is the register as of dfade5a72; D-641 is added after it).
```

**PDGE authored S3** (protocol Rev 13) and recorded D-640, so its framing is not independent. Under **D-632 (6)**, PDGE amends no brief the Principal gives the reviewer.

## 1 · Purpose and scope (tiny)
RV-20261214-15 (report `3d98f1fd2`) found one MODERATE defect, **R15-01**: in 456's step 4 (b), a refused publish moved the aside file back over a re-created old path and lost a line. It also found four MINOR ones, R15-02 … R15-05. The Principal ruled in **D-640**:
- (1) fix R15-01 first;
- (2) a tiny re-check of that step;
- (3) the interim rule counts as unreliable until the Principal's delivery test is recorded;
- (4) (a) the reviewer's Q5 items join 456's risk list; (b) 455-1's Build Authorisation waits for the Principal's **acceptance** of 456.

This re-check examines **only**:
1. **R15-01 in S1:** 4 (b)'s refusal now follows 4 (c)'s rule (move back only if the old path is absent; otherwise stop and keep both), with the recovery (R) under the commit hold, the fixture **T13 (viii)**, the planted fault **PF-14**, and evidence cases G, G′ and F. Is it closed, and does the recovery itself lose or duplicate anything?
2. **R15-02 … R15-04** in S1; R15-03 (b) in S2; **O-3** in S3 (protocol Rev 13: the Revision 5 G-18 sentence marked as narrowed in place).
3. **D-640 (3) and D-640 (4)** applied faithfully: S1 §6 and §8 item 3; S2 §13.0 item 4.
4. **What remains** before the Principal's acceptance of S1, its risk acceptance and its Build Authorisation.

Nothing else is reopened.

## 2 · Classification and reviewer
- **Tier:** R3, tiny (D-640 (2)).
- **Reviewer (D-612 (2)):** an independently assigned, read-only PD-Reviewer that authored no subject. It discloses any participation in earlier rounds.
- **Reporting (D-612 (1)):** to the Principal and PDGE at the same time; PDGE files it byte-exact after a fingerprint check.
- **Sampling (D-617 (4)):** D-640 (1)–(4) only.

## 3 · Authority
- D-612, D-617 (4), D-632 (6), D-640.
- **This commission authorises a review only.**

## 4 · Subjects and inputs
| # | Artefact | Commit | SHA-256 |
|---|---|---|---|
| S1 | **PBDIGIT-456 plan Rev 2.0** `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md` (diff from Rev 1.9 `004b212c2`) | `da3f76ca6` | `f92d05ba1c582aec8b625ffe8575965fb2d09572afe3da7fc17e2d2e214d0a4e` |
| S2 | **PBDIGIT-455 plan Rev 4.7** `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md` (diff from Rev 4.6 `542d45123`) | `168d461ae` | `07be67fa845a7ae2eb3e2727cd5754333376e15b116becb446d5744bfc9ff9de` |
| S3 | **Protocol Rev 13** `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev13.md` (the G-18 row and §1i only) | `3c1d537d3` | `cb840eb696915d4f14400cd1edd9bec1d46d165b7c88f6ac23744e1cb06dec49` |
| I1 | RV-20261214-15 report | `3d98f1fd2` | `f79e768d68815266b3d43da2421ba34e7414f1ce62c6dc008e0579b252d64abd` |
| I2 | 456 plan checks `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/SHA256SUMS` | `da3f76ca6` | `c23e0836d0fde09b5352199a0e5e9f05ad0dabac7ec9e5cd048ef2a8e5b66f8c` |
| I3 | 456 plan evidence `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/SHA256SUMS` (cases A–G, G′) | `da3f76ca6` | `24e88cfe7712350a3442413cfb2071e124d0ce0d2be2cd4d8ff01a8e0be18bc0` |
| I4 | 455 plan checks `docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-plan-checks/SHA256SUMS` | `168d461ae` | `5c741a8e7ae17ec7ea9a6d03b4992fdb1a4fdfb42dbac9a9b5e2b057d384f144` |
| I5 | the decision register (D-640 §11.410) | `dfade5a72` | `94ca0cff35825f54aa74e0e2d94028dc1ccb7f849f975911173506a52b0526e6` |

**PDGE's verification at drafting:**
- All three SHA256SUMS check clean, and nothing was committed outside plans or evidence.
- PDGE ran both runners, and both exit 0:
  - 456: rv12 2, d627 3, rev17 1, rev18 1, rev19 1, rev20 0;
  - 455: rv12 2, d623 0, rev45 3, rev46 2, rev47 0.
  All of these failures are expected by name.
- **Disclosed by Session A:** one rev20 failure during GREEN was a wording mismatch; the plan's line was restored, and the check was not changed.
- **D-640 (3)'s delivery test** is the Principal's to run. It is not recorded yet.

## 5 · Questions
1. **Closure.** R15-01 … R15-04 in S1 (R15-03 (a)); R15-03 (b) in S2; O-3 in S3; R15-05 in the register (D-640 (3)). Give each: CLOSED, PARTIALLY CLOSED or OPEN, with line evidence.
2. **R15-01's recovery (R).** Does it keep every line exactly once (multisets, prefix), and does it fail closed? Is case E correctly described as constructed?
3. **D-640 faithful** (as §1, item 3).
4. **What remains** (as §1, item 4). Then, separately for 455-1, after the acceptance of 456.

## 6 · Rules for the reviewer
- Decide, approve and authorise nothing; write nothing.
- Keep apart what the subjects state, what the repository proves, and what the register authorises.
- A check not run is stated as not run.

## 7 · Output
1. checks;
2. sources;
3. the closure table;
4. new findings by severity;
5. answers to questions 1–4;
6. the sampling result;
7. referrals;
8. **a verdict per subject:** ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT. **A verdict is not a Build Authorisation.**
9. a completion declaration.

**Traceability:** PBDIGIT-455, PBDIGIT-456; RV-20261214-15; D-640.
