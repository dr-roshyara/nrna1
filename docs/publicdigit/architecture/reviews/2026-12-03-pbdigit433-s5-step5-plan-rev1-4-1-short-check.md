# Short check: PBDIGIT-433 S-5 Step 5 plan Rev 1.4.1 (`779e0559f`)

**Verdict: ACCEPT.** Rev 1.4.1 fixes both findings from the Rev 1.4 short check. The diff (`git diff 8d3621564 779e0559f`) changes 15 lines and deletes 11. The changes are in the header, the revision history, the §G F11-6 bullet, the §H edited-file list, Progress, Next actions, §O F12-2 and §P F13-1/F13-2. None of them is substantive beyond F14-1 and F14-2. From a consistency standpoint, the plan is ready for the Principal's approval. Two OBSERVATION-level wording points follow (F15-1, F15-2). Neither blocks approval.

| Finding | Status | Evidence |
|---|---|---|
| F14-1 (§G F11-6 executor-test bullet) | **ADDRESSED** | Line 455 now tests the outcome of the one `end(failed, own-store-failure)` attempt case by case: **success** → the original propagates; **lost CAS** → the original propagates; **`ImportLockLost`** → a new `ImportLockLost` under the lock-loss rule (§C.2 item 6); **any other exception** → `ImportRunEndFailed`. A lost CAS on the final end itself → `ended: false`. This agrees with §C.2 lines 186–201, §E line 410 and §F lines 425 and 435. |
| F14-2 (§H edited-accepted-files list) | **ADDRESSED** | Line 557 now separates "the helpers at :14, :62, :93" from "the closure return types inside two test bodies at :159 and :233, F14-2". This agrees with §B lines 116–120, §C.5 line 265, §G line 469, the §H 5.4 row at line 549 and §M S5R-1 at line 692. §O F12-2 (line 735) and §P F13-1/F13-2 (lines 749–750) carry the updated locations. |

**Scope of the diff (check 2).** Unchanged by the diff:
- the lock-loss mechanism (§C.2 item 6, line 194);
- the exception vocabulary (`ImportLockLost`, `ImportRunEndFailed`);
- the reason values;
- the D-489 and D-490 entries;
- the slice sequence 5.1–5.6;
- the risk tier.

The only non-finding edits are revision and status bookkeeping: the header, the revision-history entries for Rev 1.4, the Rev 1.4 short check and Rev 1.4.1, the Progress checkboxes, and Next action 1.

**Grep for leftover wording (check 3).**
- **`ImportRunEndFailed`:** every one of the 13 occurrences either excludes a lost lock or follows an explicit `ImportLockLost` branch (lines 192, 194, 201, 410, 425, 435, 455, 459, 460, 548, 553, 633, 662). The rows at line 696 (§M S5R-5), line 739 (§O F12-6) and line 749 (§P F13-1) are traceability rows. Line 749 quotes the old defect ("older text still sent a lost lock into `ImportRunEndFailed`") as history, which is acceptable.
- **:159 and :233:** nothing calls them helpers. Lines 119–120 say "not a helper". Lines 109, 265, 469, 549, 557 and 692 all say "closure return types inside … test bodies". Line 186 heads the §B list "The helper and type-hint edits", and that list includes :159 and :233. Each entry is individually labelled "not a helper", so this is acceptable.

**Implementation and commit scope (check 4).** Nothing authorises implementation:
- line 3: "Nothing in this plan is authorised for implementation";
- line 542: "Approval of this plan authorises no slice";
- Progress: "Slices 5.1–5.6: **NOT authorised**".

`git show --stat 779e0559f` lists only `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md`. The other files in the `8d3621564..779e0559f` range belong to other commits.

## Findings
- **F15-1 (OBSERVATION, text).** The revision-history entry at line 35 says "F14-1 and F14-2 only (§P updated)". The commit also edited §G, the §H list and §O F12-2. The line could read "§G, §H, §O, §P". This does not affect substance.
- **F15-2 (OBSERVATION, text, older wording that the diff did not change).** Line 187 refers to "the lost-lock rule above" for a lost lock during the final `end(completed)`, meaning no further transition and propagate. Lines 191, 194, 200, 410, 455 and 460 use "the lock-loss rule" for the `end(failed)` rule. The two names are close enough to confuse a reader. Optionally rename one at the next text revision. Approval does not depend on it.

## Limitations
- This is a short check of F14-1 and F14-2 and the diff only.
- I did not re-verify the line numbers in the test files at `674c1e241` (`../nrna1-s5`), or the content of other sections beyond the greps above.
- I ran no tests or scripts.

## Confirmation
I changed no file, made no git writes, ran no tests or scripts, and did not read `.env`. I used only reads, grep and `git show/diff`.
