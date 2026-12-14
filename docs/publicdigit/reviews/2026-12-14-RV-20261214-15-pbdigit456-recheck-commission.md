# Review commission RV-20261214-15: short re-check of the RV-20261214-14 corrections, focused on PBDIGIT-456 Rev 1.9 (R3, narrow)

**Status: ISSUED, 2026-12-14, at HEAD `3d7925fa9` (the filing commit is the next commit).** Approved by the Principal. The approved draft's SHA-256 was `67a1746b31cd4643a1adbeba8e23a5b9b58a757b90b61d5603163fe7758a2c19`; only this status line and the approval block below were filled at filing. Drafted by PDGE under D-637 ("Short re-check, save-hook only").

```
Principal approval:   APPROVED
Approved by:          Principal
Date:                 2026-12-14
Decision reference:   D-638; the Principal's answer in the PDGE session (AskUserQuestion, verbatim):
                      "Do you approve the short re-check request RV-20261214-15 (focused on the save-hook plan Rev 1.9 and its changed file move; rules Rev 12 and records Rev 4.6 only for their one-line fixes; three separate verdicts; fingerprint 67a1746b…2c19) as a review only, so that I file it and you can start the reviewer?" — "Approve (Recommended)"
Approval scope:       RV-20261214-15 review commission only. No protocol adoption, no plan acceptance,
                      no risk acceptance, no Build Authorisation.
Issue-time baseline:  captured by PDGE at HEAD 3d7925fa9: all pinned SHA-256 values re-verified against
                      the repository and matched (I5 is the register as of 3d7925fa9; D-638 is added after it).
```

**PDGE authored S2** (protocol Rev 12) and recorded D-636 and D-637, so its framing is not independent. Under **D-632 (6)**, PDGE amends no brief the Principal gives the reviewer.

## 1 · Purpose and scope
RV-20261214-14 (report `1cfb14642`) returned ACCEPT WITH FINDINGS on all three subjects. Two MODERATE findings concerned PBDIGIT-456's new file move: **R14-01** (other sessions' uncommitted work could be discarded) and **R14-02** (T11 contradicted the procedure, and C2's observation was lost). The Principal ruled in **D-636**:
- (1) check first, and stop if dirty;
- (2) record C2's line another way;
- (3) PBDIGIT-456 is built and accepted before 455-1;
- (4) D-632 (7a) is relabelled;
- (5) the interim rule is sent to running sessions.

**The move mechanism has changed twice in a row** (Rev 1.8, then Rev 1.9), so this re-check is **focused on S1, PBDIGIT-456 Rev 1.9**:
1. whether R14-01 … R14-06 are closed in S1;
2. **whether the Rev 1.9 move opens a new risk.** The move now uses step 3b's verify-or-stop and `git read-tree -m -u H1 C2` in place of reset and checkout. The old file is moved aside first, the branch is published by a compare-and-swap `git update-ref`, and C2's line is written by `observer H1..C2` in step 7;
3. what remains before the Principal's acceptance of S1, its risk acceptance and its Build Authorisation.

S2 (protocol Rev 12) and S3 (455 Rev 4.6) are included **only for their RV-14 corrections**: R14-07 in both, and R14-05 (b) and R14-08 in S3. They are not re-reviewed otherwise.

## 2 · Classification and reviewer
- **Tier:** R3, narrow (D-637).
- **Reviewer (D-612 (2)):** an independently assigned, read-only PD-Reviewer that authored no subject. It discloses any participation in RV-07, RV-10, RV-12, RV-13 or RV-14.
- **Reporting (D-612 (1)):** to the Principal and PDGE at the same time. PDGE files it byte-exact after a fingerprint check.
- **Sampling clause (D-617 (4)):** sample D-636 and D-637, including the correction row **D-636 (4a)**, with the four distinctions used before (the verbatim question and answer, PDGE's effect, any machine `Effect: ` line, and whether the effect is authorised).

## 3 · Authority
- D-612, D-617 (4), D-632 (6), D-633, D-636, D-637.
- **This commission authorises a review only.**

## 4 · Subjects and inputs
| # | Artefact | Commit | SHA-256 |
|---|---|---|---|
| S1 | **PBDIGIT-456 plan Rev 1.9** `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md` (diff from Rev 1.8 `de007d78a`) | `004b212c2` | `757ccb3ffaa33566e42c73e05efa039fef624dc94af89dd585e0f9baf2e7ba20` |
| S2 | **Protocol Rev 12** `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev12.md` (the G-18 row only) | `e1c385d91` | `989abd5dbb53baef45a5c0b2d46f1677ac803dbd2fd524d99748ffed3429b512` |
| S3 | **PBDIGIT-455 plan Rev 4.6** `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md` (§6.5, §13.0, §14, §16 only) | `542d45123` | `ea24bd0470dd33058a4844f74fcc2ff4d0d61254dcb2032476676b60509f8219` |
| I1 | RV-20261214-14 report | `1cfb14642` | `f8c062434e2b7cf0df91b17b00603dc31b0525777e27cd05e4e871353d36ab8f` |
| I2 | 456 plan checks `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/SHA256SUMS` | `004b212c2` | `8cb21e43c208c6e25e1e67d32da51870edcf5a32550d323ffa0b1f6bac4b170b` |
| I3 | 456 plan evidence `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/SHA256SUMS` (including c2-publish-guard, commit-only-refusal) | `004b212c2` | `c5a0565b42d7d241f3c6ef74f651a3d549cab9f3c24bda1efcd37c0e523df63d` |
| I4 | 455 plan checks `docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-plan-checks/SHA256SUMS` | `542d45123` | `6011ecbf7ec7353feda2556df1fce1e0575c489faadcb0d8841f075a6fbfd1d6` |
| I5 | the decision register (D-636 §11.406, D-637 §11.407) | `3d7925fa9` | `42f6e1775b13cdfd99c394d12d24dc9c84b6c47d2c67701d4ae5ce6104d41329` |

**PDGE's verification at drafting:**
- All three SHA256SUMS check clean.
- PDGE ran both runners, and both exit 0:
  - 456: rv12 2/2, d627 3/3, rev17 1/1, rev18 1/1, rev19 0/0;
  - 455: rv12 2/2, d623 0/0, rev45 3/3, rev46 0/0.
- Session A reports S2 and S3 §6.5 consistent.

**PDGE discloses a known wording point in S2:** the G-18 row still carries Revision 5's sentence "The way out is the Principal's T-11p decision", ahead of the Revision 12 narrowing. It is kept as history, but it is not marked "narrowed by Revision 12", so a reader could misread it. PDGE proposes to mark it at the next revision. The reviewer judges whether that suffices.

## 5 · Questions
1. **Closure.** In S1: R14-01 (step 3b and `read-tree`), R14-02 (step 7; T11), R14-03 (step 1 preconditions; step 3's continuation), R14-04 (the ignore claim limited to this clone), R14-05 (a) (staleness) and R14-06 (F-4 shown; claims filed); R14-07 in S2 and S3; R14-05 (b) and R14-08 in S3: CLOSED, PARTIALLY CLOSED or OPEN, with line evidence. R14-09 is checked in the register (D-636 (4a)).
2. **D-636 faithful.** Are (1), (2) and (3) applied in S1 and S3, neither narrowed nor widened?
3. **The Rev 1.9 move.** Does step 3b plus `read-tree -m -u` close R14-01? Does the move open a new risk? Consider at least:
   - the moved-aside file and its return path;
   - a hook re-creating the old path;
   - the ref rollback by compare-and-swap;
   - `observer H1..C2` and the change to the observer's `commit` field;
   - whether c2-publish-guard's cases A–E support the claims made.
   Is anything claimed beyond I3?
4. **Check sets.** Are the newly pinned failures (rev18's status in 456; rev45's three in 455) correctly caused, with no assertion weakened? Is the d627 PF-7 handling (a quoted, superseded note) sound, or is it a word-match workaround?
5. **What remains** before the Principal's acceptance of S1, the risk acceptance (S1 §8) and the Build Authorisation for PBDIGIT-456. Then, separately, what remains for 455-1, which follows 456 under D-636 (3).

## 6 · Rules for the reviewer
- **Decide, approve and authorise nothing; write nothing.**
- Keep apart what the subjects state, what the repository proves, and what the register authorises.
- A check not run is stated as not run.

## 7 · Output
1. checks;
2. sources;
3. the closure table;
4. new findings by severity;
5. answers to questions 1–5;
6. the sampling result;
7. referrals;
8. **a verdict per subject:** ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT. **A verdict is not a Build Authorisation.**
9. a completion declaration.

**Traceability:** PBDIGIT-455, PBDIGIT-456; RV-20261214-14; D-636, D-637.
