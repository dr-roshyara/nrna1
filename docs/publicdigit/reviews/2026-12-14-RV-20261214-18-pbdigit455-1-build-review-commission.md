# Review commission RV-20261214-18: build review of PBDIGIT-455 slice 455-1 (records parser and diagnoses; the status-sync wrapper made visible; records-tooling isolation in both directions) (R2 → full)

**Status: ISSUED, 2026-12-14, at HEAD `772c5c2bc` (the filing commit is the next commit).** Approved by the Principal. The confirmed draft's SHA-256 was `b8fcace2a5ef5fabbace91290f8404c86b8649a189f0934bf82c195eae1ffd53`; the first approved draft was `73e1e1f2…54f8`. Only this status line and the approval block below were filled at filing. Drafted by PDGE under D-650 (4) ("tier R2 with a full independent review, then your acceptance").

```
Principal approval:   APPROVED
Approved by:          Principal
Date:                 2026-12-14
Decision reference:   D-653 (1); amendment confirmed as D-654. Verbatim (AskUserQuestion, PDGE session):
                      "The first records slice (455-1) is built: exactly the six permitted files, failing tests committed before the code this time, all tests passing, and no change to any story's status on the real backlog (I checked scope and evidence). Do you approve the build review request RV-20261214-18 (full independent read-only review; fingerprint 73e1e1f2…54f8) as a review only, so that I file it and you can start the reviewer?" — "Approve (Recommended)";
                      "The builder added the one index row (commit c43855783; only that file, +1 line; I checked). I amended the build review request RV-18 accordingly: the build now ends at c43855783 with 7 files, the index row is listed for the reviewer to check, D-653 is cited, and the register pin is updated to include D-653. Nothing else changed (new fingerprint b8fcace2…fd53). Do you confirm this amended version for filing?" — "Confirm and file (Recommended)"
Approval scope:       RV-20261214-18 review commission only. No acceptance of slice 455-1,
                      no merge, no push.
Issue-time baseline:  captured by PDGE at HEAD 772c5c2bc: all pinned SHA-256 values re-verified against
                      the repository and matched (I3 is the register as of 772c5c2bc; D-654 is added after it).
```

PDGE recorded D-650 … D-652 and checked the build's scope, so **its framing is not independent.** Under **D-632 (6)**, PDGE amends no brief the Principal gives the reviewer.

## 1 · Purpose
This is the independent review of the **built** slice 455-1 (EP-02: did the build implement the approved plan?), before the Principal's acceptance. Plan Rev 4.8 (`3af876e84`) was approved for this slice in D-650 (1). D-651 corrected its test list.

The review answers:
1. **Plan conformance.** Does the build change exactly D-650 (4)'s six files plus the one index row of D-653 (2), each only as the plan's §13 row 455-1 says? Does it carry:
   - **AC-1**: parse and diagnose, with `[duplicate-id]` and `[unreadable-status]` in the §12 format;
   - **AC-9**: the wrapper only; failures visible, exit 1, never 2;
   - **AC-19**: row 12, the tooling does not reach the product;
   - **AC-19b**: row 12b and §13.4, the product does not reference the tooling, with Layer B **wide** (Q-455-17, D-650 (3))?
   Is the test list as corrected by D-651?
2. **Test-first and evidence.**
   - Is the RED `73d1ff8d9` genuine? Its only code is a behavioural stub; the builder reports 9 failing on behaviour and 5 passing as controls.
   - Is the isolation test `78252ab88`, which **passes at the base as a control** because it tests a property that already holds, adequately shown to discriminate by its 11 planted faults, with the §13.4 (5) layer named for each? Is its non-vacuity real?
   - Are the 7 extra planted faults on the parser and the wrapper caught?
3. **No behaviour change outside the slice.**
   - On the real backlog, the class and status of all 309 stories are unchanged, so TODO.md and the DEVELOPMENT-STATUS counts are unchanged.
   - The runtime run with `.claude/scripts/` moved aside: `artisan list` exits 0; GreenfieldCore shows 417 identical results.
   - The Architecture suite differs only by the 7 new tests; the 72 pre-existing errors are identical by name.
4. **The guides (D-621).** Do guide 04 (new) and guide 01 match the code?
5. **The builder's disclosures**, each to be weighed and given a severity:
   - (a) `developer_guide/project_status/00_index.md` was not in the allowlist, although plan §13 says the index gains a row per slice guide; **resolved by D-653 (2): one row added in `c43855783`** (check it).
   - (b) `doc-placement` has no rule for developer guides; D-650 (4)'s paths were kept.
   - (c) the planted faults ran in the build worktree, each reverted by `git checkout`, with the tree checked clean.
   - (d) test runs regenerate the tracked `bootstrap/cache/services.php`, which was restored each time; it is not in the slice.
   - (e) a first isolation-test run died on a PHP fatal error (a helper named `isString()`, a PHPUnit final method); it was renamed before the commit and was not a RED.
   - (f) the tracked `.env` backup files are present in the checkout and were listed by name only, never read (PBDIGIT-460).
   - (g) an observation outside the slice: the class rule reads open words before the first "·", so PBDIGIT-222's "RESOLVED …" line classes as open. The rule is unchanged by 455-1 (E-10 pinned).
6. **What remains** before the Principal's acceptance, and which residuals are to be accepted or ticketed.

## 2 · Classification and reviewer
- **Tier:** R2 → full review (D-650 (4)).
- **Reviewer (D-612 (2)):** an independently assigned, read-only PD-Reviewer that authored no subject. It discloses any participation in earlier rounds.
- **Reporting (D-612 (1)):** to the Principal and PDGE at the same time; PDGE files it byte-exact after a fingerprint check.
- **The reviewer runs nothing.** Claims that rest on runs are judged from the filed outputs and stated as not re-run.

## 3 · Authority
- D-612, D-621, D-650, D-651, D-652, D-653; EP-02.
- **This commission authorises a review only.**

## 4 · Subjects and inputs
| # | Artefact | Commit | SHA-256 |
|---|---|---|---|
| S1 | **The build branch** `platform/pbdigit455-1` (kept, D-652), base `f2a1bb7c0`: `78252ab88` isolation test; `73d1ff8d9` RED (stub); `56d9c0e11` GREEN; `ad1cafd42` guides; **`c43855783` the guide 04 row in `developer_guide/project_status/00_index.md` (D-653 (2))**. PDGE checked: `git diff --name-only f2a1bb7c0 platform/pbdigit455-1` = exactly the six D-650 (4) files plus that index (7); each commit touches only its stated files; the RED's library change is the stub alone | `c43855783` | (commits) |
| S2 | **Guide 04** `developer_guide/project_status/04_records_parser_and_isolation.md` at `ad1cafd42` (blob hash) | `ad1cafd42` | `ff4e8c8d9efc6cd03784bc60b2cddb10d64e6a83f7cadf091b12fa786b4e02b5` |
| I1 | **Plan Rev 4.8 with §29 progress** `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md` (Rev 4.8 itself is `3af876e84`) | `552cee57a` | `446711be09c66d45099f9fd47652b1419357baf1ff5574b94adfe962c5b25d0a` |
| I2 | **Build evidence** `docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-1-build-evidence/SHA256SUMS` (with its README) | `552cee57a` | `a5a7631f1d1dfdc6bceddbb8acf8330927c6f914390d86af433793600def4918` |
| I3 | the decision register (D-650 §11.420 … D-653 §11.423) | `772c5c2bc` | `9275873d9d11eed3ad88a47252b12f3faacffea8153b56a7aeb63bd083f1d34e` |

**PDGE's verification at drafting:**
- The scope and per-commit file lists are as in S1.
- `552cee57a` touches only the evidence folder and the plan.
- I2's SHA256SUMS checks OK.
- Both plan-check runners exit 0.
- **Not run by PDGE:** the PHPUnit suites, the planted faults, the runtime run, the backlog comparison. Their outputs are filed in I2.

## 5 · Rules for the reviewer
- Decide, approve and accept nothing; write nothing.
- Keep apart what the subjects state, what the repository proves, and what the register authorises.
- A check not run is stated as not run.

## 6 · Output
1. checks;
2. sources;
3. the conformance table (each allowlisted file and each AC against the build);
4. the test-first and planted-fault table;
5. findings by severity;
6. answers to §1's items 1–6;
7. referrals;
8. **a verdict:** ACCEPT · ACCEPT WITH FINDINGS · REVISE · NO VERDICT. **A verdict is not an acceptance**; acceptance is the Principal's (EP-02, R-34);
9. a completion declaration.

**Traceability:** PBDIGIT-455 slice 455-1; D-650, D-651, D-652; plan Rev 4.8.
