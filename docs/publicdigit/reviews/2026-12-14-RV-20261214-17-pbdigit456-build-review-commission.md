# Review commission RV-20261214-17: build review of PBDIGIT-456 (the post-commit test-presence stream moved to a never-tracked local path) (R3)

**Status: ISSUED, 2026-12-14, at HEAD `ac156579b` (the filing commit is the next commit).** Approved by the Principal. The approved draft's SHA-256 was `3efe3ca604879c4b3b0cab2f60219f64fde7fbd5064efb4cfd01281d815e71de`; only this status line and the approval block below were filled at filing. Drafted by PDGE under D-644 (5) ("then an independent review of the build and your acceptance").

```
Principal approval:   APPROVED
Approved by:          Principal
Date:                 2026-12-14
Decision reference:   D-647; the Principal's answer in the PDGE session (AskUserQuestion, verbatim):
                      "Do you approve the build-review request RV-20261214-17 (independent read-only review of the finished save-hook fix: does the built code match the accepted plan, are the tests genuinely test-first, was the real move lossless, and how serious are the builder's disclosures such as the script drafted before its tests; fingerprint 3efe3ca6…71de) as a review only, so that I file it and you can start the reviewer?" — "Approve (Recommended)"
Approval scope:       RV-20261214-17 review commission only. No acceptance of PBDIGIT-456,
                      no Build Authorisation for 455-1, no push, no merge.
Issue-time baseline:  captured by PDGE at HEAD ac156579b: all pinned SHA-256 values re-verified against
                      the repository and matched (I3 is the register as of 2628228d7; D-647 is added after it).
```

PDGE recorded D-644 … D-646, verified the plan Rev 2.2 and the move (C2), and relayed the commit hold. **Its framing is therefore not independent.** Under **D-632 (6)**, PDGE amends no brief the Principal gives the reviewer.

## 1 · Purpose
This is the independent review of the **built** slice (EP-02: did the build implement the approved plan?), before the Principal's acceptance. The plan was reviewed in six rounds (RV-20261214-07 … -16) and accepted as Rev 2.1 (D-644 (2)). Rev 2.2 (`3385c45ec`) extended §4 under D-645.

The review answers:
1. **Plan conformance.** Does C2 change exactly Rev 2.2 §4's files, each only as §4 says (the observer, the wrapper, the two readers, the `.gitignore` line, the move script, the test, the guides)? Does the move script implement §3 steps 1–7, 3b and R **as written**, with test-only injection points that are inert unless set?
2. **Test-first and evidence.** Are the RED commits genuine behavioural failures? Do the GREEN commits pass? Is each planted fault PF-1 … PF-17 caught as §5 states, or as disclosed? Is the evidence complete, reproducible and honest?
3. **Data safety in the real move.** No observation line lost or duplicated; the old path untracked and absent; nothing else changed (check `12-post-move-verify.sh` and the move output).
4. **The disclosures referred by the Principal (D-646)**, each to be weighed and given a severity:
   - (a) the move script was **drafted before its tests**; the RED `c57b4a768` used a no-op stub;
   - (b) **R6** can **duplicate** a late line if a crash falls between its append and its `.meta` update; it never loses one.
5. **The builder's other disclosures:**
   - PF-5 is caught by T8, not T9;
   - PF-7 and PF-16 are caught by the script's own guards stopping the move, rather than by a loss or a duplicate;
   - the R **journal** also records Rn's size;
   - test corrections were made before GREEN (T13 (iv)'s timing, the order of assertions, PF-10 and PF-12's mutations), each claimed non-weakening;
   - the first RED was invalid and was replaced before commit.
6. **The developer guide (D-621).** Does guide 12 (`Guide:` of the acceptance) match the committed code? Are the path updates correct?
7. **What remains** before the Principal's acceptance, and the residuals to be accepted or ticketed.

## 2 · Classification and reviewer
- **Tier:** R3 (D-644 (5)).
- **Reviewer (D-612 (2)):** an independently assigned, read-only PD-Reviewer that authored no subject. It discloses any participation in earlier rounds.
- **Reporting (D-612 (1)):** to the Principal and PDGE at the same time; PDGE files it byte-exact after a fingerprint check.
- **The reviewer runs nothing.** Where a claim depends on running a test, a planted fault or a script, the reviewer reads the filed output and states that it was not re-run.

## 3 · Authority
- D-612, D-621, D-644, D-645, D-646; EP-02.
- **This commission authorises a review only.**

## 4 · Subjects and inputs
| # | Artefact | Commit | SHA-256 |
|---|---|---|---|
| S1 | **C2**: the slice as published on `election-flow-updated` (`git show a7e806b40`; parent `2628228d7`) | `a7e806b40` | (commit) |
| S2 | **The build branch** `platform/pbdigit456-hook`, base `8fb968dc8`: `74dbed4f6` RED → `acab41401` GREEN; `1c8c79348` guides; `c57b4a768` RED (stub) → `a56dfbd14` GREEN; B = `b2ed7b66b` (C2 equals B on the 13 paths; PDGE checked this) | `b2ed7b66b` | (commits) |
| S3 | **Guide 12** `developer_guide/engineering_observations/12_test_presence_local_stream.md` | `a7e806b40` | `24cb151b1586fa6b6281f8665b196504f0ab8e8d88f3147badeee6f68b6fd26e` |
| I1 | **Plan Rev 2.2 with §22 progress** `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md` (Rev 2.2 itself is `3385c45ec`) | `ac156579b` | `8335cfef95b95aead4ab10905d66bc5765b88f8be210937068676e2ee40a68f6` |
| I2 | **Build evidence** `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-build-evidence/SHA256SUMS` (with its README) | `ac156579b` | `920cf0522e17b6ebba94cd9ca94cb90aef264fda365c57d251e01049d0907043` |
| I3 | the decision register (D-644 §11.414 … D-646 §11.416) | `2628228d7` | `1b9f18b50104c6c25d6f35f47a34f73ca7feb1df0c481adf3bb197e240690fd7` |

**PDGE's verification at drafting:**
- C2's file list is the 13 §4 files plus the old path's deletion.
- The old path is untracked and absent.
- `local/test-presence.jsonl`:
  - its first 2,870 lines are byte-identical to `7823b93ac`;
  - it has 0 duplicates;
  - exactly 1 line names C2.
- I2's SHA256SUMS checks OK.
- PDGE ran `12-post-move-verify.sh`, which passes.
- The plan runner exits 0.
- After C2, `git status` shows no test-presence entry; the docs commit `ac156579b` left nothing modified.

**Not run by PDGE:** the PHPUnit suites and the planted faults. Their outputs are filed in I2.

## 5 · Rules for the reviewer
- Decide, approve and accept nothing; write nothing.
- Keep apart what the subjects state, what the repository proves, and what the register authorises.
- A check not run is stated as not run.

## 6 · Output
1. checks;
2. sources;
3. the conformance table (each §4 row and each §3 step against C2);
4. the test-first and planted-fault table;
5. findings by severity;
6. answers to §1's items 1–7;
7. referrals;
8. **a verdict:** ACCEPT · ACCEPT WITH FINDINGS · REVISE · NO VERDICT. **A verdict is not an acceptance**; acceptance is the Principal's (EP-02, R-34);
9. a completion declaration.

**Traceability:** PBDIGIT-456; D-644, D-645, D-646; RV-20261214-16.
