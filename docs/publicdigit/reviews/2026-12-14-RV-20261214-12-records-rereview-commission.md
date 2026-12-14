# Review commission RV-20261214-12: re-review of the records process after RV-20261214-10 (protocol Rev 9, PBDIGIT-455 Rev 4.3, PBDIGIT-456 Rev 1.4) (R3)

**Status: ISSUED, 2026-12-14, at HEAD `28ad67f82`.** Approved by the Principal (separately). The approved draft's SHA-256 was `915d4b8893bf389f3059d9ab6ec1ec9b7e1c3bb18673551d6ba0e16732b3da3b`; only this status line and the approval block below were filled at filing. Drafted by PDGE under D-615 (the automation process first).

```
Principal approval:   APPROVED
Approved by:          Principal
Date:                 2026-12-14
Decision reference:   the Principal's answer in the PDGE session (AskUserQuestion, verbatim):
                      "Approval 2 of 2. Do you approve the records automation review request RV-20261214-12 (rules version 9, PBDIGIT-455 Rev 4.3, PBDIGIT-456 Rev 1.4, three separate verdicts; fingerprint 915d4b88…da3b) as a review only, so that I file it and the reviewer can start?" — "Approve (Recommended)"
                      Conditions: the Principal's instructions of 2026-12-14 ("Principal instructions — RV-11 and
                      RV-12 review commissioning"), as pasted in the PDGE session.
Approval scope:       RV-20261214-12 review commission only. No protocol adoption, no plan acceptance,
                      no risk acceptance, no Build Authorisation, no baseline act.
Issue-time baseline:  captured by PDGE at HEAD f3a6f212f: all 7 SHA-256 values re-verified against
                      the repository and matched. Re-checked again at issue.
```

**Drafted by PDGE (Rule A). PDGE authored S1** (protocol Rev 6 and Rev 7) **and the N-15 story annotations**, and recorded D-617 … D-619, so its framing is not independent. RV-10 N-07 found that PDGE's effect wordings went beyond the Principal's answers. **The reviewer checks PDGE's work with the same rigour as the plans.**

## 1 · Purpose
RV-20261214-10 returned **ACCEPT WITH FINDINGS** on all three subjects (N-01 MAJOR; N-02 … N-16).

What has happened since:
- The Principal ruled D-617 (1)–(4), D-618 (1)–(4) and D-619 (1)–(3); N-07 was settled by new rows.
- PDGE wrote protocol Rev 6 (`9771385a7`) and Rev 7 (`9f5a3f29c`). Rev 7 aligns names and forms with the 455 plan Rev 4.2, and maps a qualified DONE to `unmapped`.
- Session A revised the 455 plan to Rev 4.2 (`00a6a325b`) and the 456 plan to Rev 1.3 (`b753bcf2d`).
- The Principal ruled D-621 (a developer guide before slice acceptance). PDGE wrote protocol Rev 8 (`4870e78db`) and Rev 9 (`490e3c0e4`). Session A revised the plans to 455 Rev 4.3 (`419a4ee68`) and 456 Rev 1.4 (`33a813511`).

This review checks **only**:
1. whether each RV-10 finding N-01 … N-16 is **closed**, against its own closure check;
2. whether D-617 … D-619 are applied faithfully in all three subjects, without widening;
3. **whether S1 and S2 now agree** (the grammar, transitions T-2u, T-8r and T-11p, G-4 and G-18, the baseline mapping, and the identical sampling text);
4. anything new since the RV-10 subjects.

The reviewer does not re-open what RV-07 or RV-10 found sound, unless a change affects it.

## 2 · Classification and reviewer
- **Tier:** R3.
- **Reviewer (D-612 (2)):** an independently assigned PD-Reviewer, a fresh read-only pd-reviewer subagent that did not author any subject. It **discloses** any participation in RV-07 or RV-10.
- **Reporting (D-612 (1)):** to the Principal and PDGE at the same time; PDGE files it byte-exact after a fingerprint check and does not alter, filter or reinterpret it.
- **Sampling clause (D-617 (4); required):** PD-Reviewer samples recent decision-register rows and blocker records, and reports what it sampled and what it found. For each sampled row it distinguishes four things:
  1. the Principal's verbatim question and answer;
  2. PDGE's effect wording (the prose `*Effect:*` text);
  3. any machine-readable effect representation (a line beginning `Effect: `). There is none yet. Rev 9 §1e (headed "Revision 7: alignment…", carried unchanged into Rev 9) states why, and the reviewer says whether that is accurate. **PDGE discloses:** that statement names D-608 … D-620, but **D-621 was recorded afterwards**, also with a prose effect only. The reviewer says whether the statement must be extended to D-621, and whether D-621's prose-only effect is safe;
  4. **whether the effect is genuinely authorised by the Principal's words.** A machine can check that fields and links exist; only a reviewer can judge this.

## 3 · Authority
- D-598 … D-605, D-611 … D-615, D-617 … D-619.
- **This commission authorises a review only.**

## 4 · Subjects and inputs
**Re-pinned (D-621):** S2 and S3 are Session A's D-621 revisions. S1 Rev 9 aligns T-10's `Guide:` check with S2 §6.3, and adopts Session A's proposal that `Guide:` names a file, not a directory.

| # | Artefact | Commit | SHA-256 |
|---|---|---|---|
| S1 | **Protocol Rev 9** `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev9.md` (Revs 6 `9771385a7`, 7 `9f5a3f29c` and 8 `4870e78db` preserved; their diffs are part of the subject) | `490e3c0e4` | `b1bf3d1361b8c645aab0a6765366d789d2fd9fba8090ae90a7119dbedd4b69c1` |
| S2 | **PBDIGIT-455 plan Rev 4.3** `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md` | `419a4ee68` | `260bd467b49d841b474f9139f95d102509961e60f967390c4cad9febf0d88139` |
| S3 | **PBDIGIT-456 plan Rev 1.4** `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md` | `33a813511` | `6b0721470506401ae9563fa6633f4737d2dbc62c86af04f8a9ee2ccbc1d0553b` |
| I1 | RV-20261214-10 report | `afd82e60a` | `db95f463821a8a36b955e9907387a5339102d441ea91978241589bf0e3aed37b` |
| I2 | the decision register (D-617 … D-619 at §11.387 – §11.389; D-621 at §11.391) | `8395a80c9` | `10b898ca1d6a881a677d879b025843dc62d2e50eb31d9387d2c5fc0ae3326434` |
| I3 | `PBDIGIT-455` story (N-15 annotations) | `9771385a7` | `4aca11f6e2784234564178ad804c72843b51c6bd41272102453f02c853357c33` |
| I4 | `PBDIGIT-456` story (N-15 annotations) | `9771385a7` | `ddd2143a873d41c56f797e1e8d492ffed4cf14551a9ea43149b0cbffe53ee52e` |

## 5 · Questions
1. **Closure table.** N-01 … N-16: CLOSED, PARTIALLY CLOSED or OPEN in each subject they concern, with line evidence.
2. **Rulings applied faithfully.** D-617 (1)–(4), D-618 (1)–(4) and D-619 (1)–(3) and **D-621 (1)–(2)** (developer guide before slice acceptance; register §11.391), neither narrowed nor widened.
   - **D-618 (3)** (correct PDGE's four effect wordings by new rows) is applied in the register, not in the subjects: by D-619 (1)–(3) and D-617 (3). Check that those register rows settle all four N-07 points, that no earlier row was edited, and that no subject relies on an unconfirmed wording.
3. **S1 ↔ S2 agreement.** List every remaining difference in grammar, transitions, stop conditions, the baseline mapping or the sampling text.
   - **This explicitly includes T-10 and the `Guide:` contract.** Compare Rev 9 T-10, the S2 §6.3 text and its row 11i, and S3's guide deliverable. In S3, check that the guide is named by `Guide:` and committed before acceptance.
   - Establish what `Guide:` means at the accepted commit:
     - a directory cannot satisfy it;
     - a guide that appears only after acceptance cannot repair a missing guide retrospectively;
     - the guide's adequacy remains a human judgement (PD-Reviewer and the Principal).
   - **The file-not-directory rule is PDGE's proposal (taken from Session A), not a Principal ruling.** Check that it stays within D-621 and is not presented as a ruling.
4. **Rev 7's substantive change.** A qualified DONE maps to `unmapped` (reason `qualified-done`). Is it sound, and is it within the rulings?
4a. **`unmapped` stays visible.** Is `unmapped` handled safely throughout: the classifier, the project views (TODO, DEVELOPMENT-STATUS), the transition model and both plans? It must never become a state in which work disappears from reporting.
4b. **Merge versus acceptance.** Do the rules keep four facts apart: code accepted (per slice), code merged, whole work item completed, and whole work item accepted by the Principal? A merge is evidence that accepted code reached the target. It is never acceptance.
5. **Rev 7's stated consequence.** "D-608 … D-620 move no status by machine; the baseline act carries the state." Is that accurate and safe? In particular, confirm each of these:
   - no historical decision is applied twice;
   - no old status is silently overwritten;
   - the baseline act records the state explicitly;
   - later decisions change state only through permitted transitions;
   - the automation never infers a status from the existence of a decision alone.
6. **N-15.** Are the story annotations additions only, with no status line rewritten (D-598 (3), (4))?
7. **Build-readiness.** What else would each of these need? They are four separate acts: the protocol's adoption, plan acceptance, risk acceptance, and Build Authorisation for 455-1 and 456.
7a. **D-621 adds a precondition only.** Confirm that D-621 adds a precondition to the Principal's acceptance decision and creates no transition of its own. The order must stay as follows:
   1. the implementing role completes the slice and writes its guide;
   2. PD-Reviewer examines both;
   3. the Principal decides;
   4. the record captures that decision with its evidence.

   A guide's presence never automatically accepts a slice or changes any status.
8. **The baseline act is a separate gate.** Report **what evidence and approvals** the future baseline act requires, and whether the subjects make it reproducible. A positive verdict on S1 is not approval of the baseline.
   - The principal reviewer suggested a minimum content for that act: work-item identity, status, stage and slice, supporting evidence, blockers, baseline date and repository reference, and the Principal's approval.
   - **This list is advice, not a ruling** (D-617 (1) is the ruling). Use it as a reference for reproducibility, and report any gap as a referral, not as a requirement.

## 6 · Rules for the reviewer
- **This review and the PBDIGIT-452 review (RV-20261214-11) are separate workstreams.** Neither is a prerequisite of the other unless a recorded decision makes it one.
- **Decide, approve and authorise nothing; write nothing.**
- A finding on PDGE's own text is reported like any other.
- **Keep three kinds of evidence apart:** what the subjects state, what the repository proves, and what the register authorises. A plan statement is not proof.

## 7 · Output
As RV-20261214-10:
1. checks;
2. sources;
3. the closure table;
4. new findings by severity;
5. answers to questions 1–8 (with 4a, 4b and 7a);
6. the sampling result;
7. referrals;
8. **a verdict per subject:** ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT. **A verdict is not a Build Authorisation.**
9. a completion declaration.

**Traceability:** PBDIGIT-455, PBDIGIT-456; RV-20261214-07, RV-20261214-10; D-611 … D-619.

## Revision note (2026-12-14, before approval)
On the principal reviewer's advice (pasted by the Principal), PDGE made these changes:
- **12-A:** D-618 (3) is accounted for.
- **12-B:** the sampling now distinguishes four things.
- **12-C:** the status consequences of D-608 … D-620 are tested.
- **12-D:** the baseline act is a separate gate, and the suggested minimum is marked as advice.
- **Added from the same advice:** `unmapped` visibility (4a) and merge versus acceptance (4b).

**Unchanged:** all sixteen findings, the three subjects and the three verdicts.

**Revision note 2 (D-621):** S1 is now Rev 8, D-621 is added to question 2, and S2 and S3 are held for re-pinning.

**Revision note 3:** re-pinned to protocol Rev 9, 455 Rev 4.3 and 456 Rev 1.4. The register was re-hashed after D-621. The hold is lifted.

**Revision note 4 (principal reviewer's second review):**
- the stale reference now points to Rev 9 §1e, with the D-621 disclosure;
- T-10 and `Guide:` are compared across all three subjects;
- the file-not-directory rule is marked as PDGE's proposal;
- D-621 adds a precondition and no automatic acceptance (7a);
- the three-way evidence distinction is added.

The scope, the sixteen findings and the three verdicts are unchanged.
