# Review commission RV-20261214-14: narrow re-check of the RV-20261214-13 corrections (protocol Rev 11, PBDIGIT-455 Rev 4.5, PBDIGIT-456 Rev 1.8) (R3, narrow)

**Status: ISSUED, 2026-12-14, at HEAD `683103158` (the filing commit is the next commit).** Approved by the Principal. The approved draft's SHA-256 was `185627f2c4549d30a3aff5f88ae19b54dbca2b74baa0df252f1c6857bfe5b023`; only this status line and the approval block below were filled at filing. Drafted by PDGE under D-634 ("Narrow, all three").

```
Principal approval:   APPROVED
Approved by:          Principal
Date:                 2026-12-14
Decision reference:   D-635; the Principal's answer in the PDGE session (AskUserQuestion, verbatim):
                      "Do you approve the narrow re-check request RV-20261214-14 (rules Rev 11, records plan Rev 4.5, save-hook plan Rev 1.8; closure of the 12 RV-13 findings, the new file-move mechanism, and 455-1's build-readiness; three separate verdicts; fingerprint 185627f2…e023) as a review only, so that I file it and you can start the reviewer?" — "Approve (Recommended)"
Approval scope:       RV-20261214-14 review commission only. No protocol adoption, no plan acceptance,
                      no risk acceptance, no Build Authorisation, no baseline act.
Issue-time baseline:  captured by PDGE at HEAD 683103158: all pinned SHA-256 values re-verified against
                      the repository and matched (I5 is the register as of 683103158; D-635 is added after it).
```

**PDGE authored S1** (protocol Rev 11) and recorded D-632 … D-634, so its framing is not independent. **The reviewer checks PDGE's work with the same rigour as the plans.** **No brief amendment:** under D-632 (6), PDGE will not amend any brief the Principal gives the reviewer.

## 1 · Purpose and scope (narrow)
RV-20261214-13 (report `42c0f450b`) returned ACCEPT WITH FINDINGS on all three subjects: R13-01 … R13-05 MODERATE, R13-06 … R13-12 MINOR. The Principal ruled its referrals in **D-632** and set the order in **D-633**: the `main` merge follows the acceptance of PBDIGIT-456 and slice 455-1.

This narrow re-check examines **only**:
1. whether each finding R13-01 … R13-12 is closed in the subject it concerns;
2. whether D-632 (1)–(8) is applied faithfully, neither narrowed nor widened;
3. **whether the corrections introduce a new problem**, with explicit attention to S3's new file-move mechanism (question 3);
4. whether S2's new §13.0 states slice 455-1's build-readiness accurately (D-633).

Anything that RV-07, RV-10, RV-12 or RV-13 found sound is not reopened unless a correction affects it.

## 2 · Classification and reviewer
- **Tier:** R3, at narrow depth (D-634).
- **Reviewer (D-612 (2)):** an independently assigned, read-only PD-Reviewer that authored no subject. It discloses any participation in RV-07, RV-10, RV-12 or RV-13.
- **Reporting (D-612 (1)):** to the Principal and PDGE at the same time. PDGE files it byte-exact after a fingerprint check.
- **Sampling clause (D-617 (4)):** sample D-632 … D-634. For each row, distinguish:
  - the verbatim question and answer;
  - PDGE's effect wording;
  - any machine `Effect: ` line;
  - whether the effect is authorised by the Principal's words.

  Check in particular **D-632 (7a)–(7e)**, PDGE's corrections of its own wordings.

## 3 · Authority
- D-612, D-617 (4), D-623, D-624, D-627 (2), D-632, D-633, D-634.
- **This commission authorises a review only.**

## 4 · Subjects and inputs
| # | Artefact | Commit | SHA-256 |
|---|---|---|---|
| S1 | **Protocol Rev 11** `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev11.md` (Rev 10 `fce976f9c` preserved; the diff is the subject) | `7eb506faf` | `57a8e55e2c7be55bee57e7ea16d7e55db6c0f92922c901c74833d31d195e6b62` |
| S2 | **PBDIGIT-455 plan Rev 4.5** `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md` (diff from Rev 4.4 `2197f40c9`) | `1584ea5bb` | `cb9e677c07dad55a14a5a12b3220bcb706570a2e0cf05089ad15426f1dd43db5` |
| S3 | **PBDIGIT-456 plan Rev 1.8** `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md` (diff from Rev 1.7 `81fd56643`) | `de007d78a` | `2072f6d6583d6871c5aa5d05d5f174f7c672b20db1dbac620671f410b8e2ae34` |
| I1 | RV-20261214-13 report | `42c0f450b` | `e0607787398ee5f8f294467473887ef3989069ad7ccb409ceeee73c4a8f11372` |
| I2 | 456 plan checks `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/SHA256SUMS` | `de007d78a` | `b7718e278c4c736900c9a5f37b5f8f68c4c12b5553000a2ea525753a548665c6` |
| I3 | 456 plan evidence `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/SHA256SUMS` (append-measure, git-rm-refusal, c2-guard, f4-f5-accounting) | `de007d78a` | `a078577d286f0341688a0d107be0faa61d601da7de23402b4a6d4d02ab0f592f` |
| I4 | 455 plan checks `docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-plan-checks/SHA256SUMS` | `72e17c691` | `623766f90b42f0ca6ac0735eb350b78051c4763bcf5f6f9334ee8d4113818af9` |
| I5 | the decision register (D-632 §11.402, D-633 §11.403, D-634 §11.404) | `683103158` | `0f194ad12cc49a6e6d8ae104b68c21b0cc982167c1ee93105ab9c3857b1f19c5` |

**PDGE's verification at drafting:** all three SHA256SUMS check clean. PDGE ran both runners (`python3 -I run-plan-checks.py <repo root>`), and both exit 0:
- 456: rv12 2/2, d627 3/3, rev17 1/1, rev18 0/0 expected;
- 455: rv12 2/2, d623 0/0, rev45 0/0.

The reviewer is read-only and may not be able to run them. It states what it ran and what it did not.

## 5 · Questions
1. **Closure table.** For each of R13-01 … R13-12: CLOSED, PARTIALLY CLOSED, OPEN or SUPERSEDED in each subject it concerns, with line evidence. A finding settled in the register (R13-10, R13-11 by D-632 (6)–(7)) is checked there.
   **Where each finding should now be closed** (as the subjects claim; the reviewer verifies, and corrects this map if it is wrong):

   | Finding | Subject | Claimed correction |
   |---|---|---|
   | R13-01 | S1 | D-632 (1): in-flight state from cited rows; the mapping applies only to stories not in flight (§3.4e, §1g) |
   | R13-02 | S2, S1 wording | D-632 (2): source commit = the draft's commit; the filed bytes are checked; fixture (k′); PF-43 |
   | R13-03 | S3 | append-only after step 4; T13 (iv); PF-9 |
   | R13-04 | S3 | D-632 (4): private index, `commit-tree`, compare-and-swap `update-ref`, ignore before the copy; T14; PF-10, PF-11 |
   | R13-05 | S3, I2, I4 | fail-closed runners; `runner_selftest.py` |
   | R13-06 | S1 (S2 cites it) | G-18 trigger aligned: "awaiting merge" as a standing state |
   | R13-07 | S1, S2, S3, the 456 story | staleness lists cleaned; story notes under D-632 (8) |
   | R13-08 | S2 | D-632 (3): before the baseline, a qualified DONE is never counted as done (455-5; fixture (l); PF-44) |
   | R13-09 | S3, I3 | measurement and git-rm evidence filed; F-4/F-5 explained; macOS stated as not measured |
   | R13-10 | register | D-632 (7a)–(7e) |
   | R13-11 | register | D-632 (6) |
   | R13-12 | `.claude/CLAUDE.md` | D-632 (5): the temporary explicit-path rule |

2. **Rulings applied faithfully.** D-632 (1)–(5) and (8) in S1, S2, S3, the PBDIGIT-456 story and `.claude/CLAUDE.md`; D-633 in S2 §13.0.
3. **S3's new file-move mechanism (R13-03, R13-04, D-632 (4)).** S3 now builds C2 from a private index (`GIT_INDEX_FILE`) via `commit-tree`, and publishes it with a compare-and-swap `git update-ref <branch> C2 H1`. The ignore goes into `.git/info/exclude` before the copy. After step 4 the new path is append-only, and the old file is removed only after a multiset check.
   - Does this close R13-03 and R13-04 (a)–(c)?
   - Does it open a new risk? Consider at least: `commit-tree` runs no hooks; the index or working tree being out of step with the moved branch after `update-ref`; another worktree on the same branch; the recovery path ("correct forward, never rewrite").
   - Is anything claimed beyond the evidence in I3?
4. **The runners (R13-05).** Both runners verify `SHA256SUMS` first and require exit 0/1, an empty stderr and a matching "N failing" line.
   - Is a crash, a missing count or a changed check now caught?
   - Six by-design failures are now pinned across the old checks. Is each correctly caused, and is no assertion weakened?
   - Does R12-11's intent survive, asserted elsewhere (rev18)?
5. **455-1 build-readiness (D-633; S2 §13.0).** Is the list of what 455-1 needs, and does not need, accurate and complete against the protocol and the earlier verdicts?
6. **What remains** before each of the four separate acts: the protocol's adoption, plan acceptance, risk acceptance (S3 §8 lists the risks), and Build Authorisation for 456 and 455-1.

## 6 · Rules for the reviewer
- **Decide, approve and authorise nothing; write nothing.**
- Keep apart what the subjects state, what the repository proves, and what the register authorises.
- A check not run is stated as not run. An absence of evidence is never a positive finding.

## 7 · Output
1. checks;
2. sources;
3. the closure table;
4. new findings by severity;
5. answers to questions 1–6;
6. the sampling result;
7. referrals;
8. **a verdict per subject:** ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT. **A verdict is not a Build Authorisation.**
9. a completion declaration.

**Traceability:** PBDIGIT-455, PBDIGIT-456; RV-20261214-13; D-632 … D-634.
