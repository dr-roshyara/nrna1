# Consolidation S0597–S0621: verification of the window brief generator (the Professor)

*2026-12-02. For the Governance Engineer's check of the material. Instruction (the Principal): "Correct window_briefs.py to produce fully v1.5-compliant step-1 and step-2 briefs. TDD: failing tests first, then the correction, then passing tests. Verify the output against RULEBOOK-v1.5.md and the amended REVIEWER-INSTRUCTIONS.md. Do not change the method to suit the tool." No rule, instruction or experiment was changed; the brief asks for every duty the two documents state, and drops none.*

## Files, as verified

| File | sha256 |
|---|---|
| `tmp/tools/window_briefs.py` | `85e35a05f798d5b3427dd2ba96dc1ebfc23cdc2e5945d8cbddaf766528ebc9af` |
| `tmp/tools/test_window_briefs.py` | `1fdf94a2a557627d969fd2c7bfa67cceffb307dbd61212edfa4055e0dbab4e24` |
| `03-methodology/RULEBOOK-v1.5.md` | `bbd03c001a6edef47d610c6eb2d3e0b9390628d3213818f62e205dc390a96982` |
| `03-methodology/REVIEWER-INSTRUCTIONS.md` | `a071f65b4e32aaf069cec311389fdc2f2f3de457d3e42fa8bd2ac2913a34378a` |

## Two rounds

1. **First round (committed in `54a6cf207`).** The v1.4 wording was replaced. The round also added:
   - W9 (no step-2 brief while the previous window is unsettled);
   - §2 step 9 (every settlement since the draft, in full);
   - X-2;
   - reconstruction, Across and unhomed entries;
   - Part B in its order;
   - the checklist and the §10 classes;
   - per-reviewer file names.

   The test was rewritten first. **Its failing run was not kept in any record**, so the first round's RED is reported, not shown.
2. **Second round (this commit), test first, RED and GREEN recorded.** I checked the generated C168 briefs against the two documents item by item and found duties still missing. Eleven groups of checks were added to the test. Each requirement is read from the rulebook or the instructions, and the test fails if either document no longer states it.
   - **RED:** 36 failures (the run in full below).
   - **Correction:** in the step-1 text and hand-back, and in step-2 questions 1 and 2 and the report section.
   - **GREEN:** "test_window_briefs: all checks passed".

## Requirement → brief (C168, reviewer W1, generated 2026-12-02)

| Requirement | Where it is stated | In the brief |
|---|---|---|
| Ranked list, most important first, one line each with line reference | RI Step 1 | step 1, intro |
| The ten inventory categories | RI Step 1 | step 1, intro (all ten, read by the test from RI) |
| About 10–15 lines per source; at most one short cross-source table; [I] | RI Step 1 | step 1, intro and hand-back |
| §2 step 1a extraction list as reference; length limit stays | RI Step 1 (A1); RB §2 step 1a | step 1 |
| Skim only purely operational sources (a diagram, a log, a listing, a form) | RB §3 | step 1 |
| Draft event before step 1 (K8) | RB §3 | step 2, object |
| W9: next brief only after the current window settles | RB §3 | the tool refuses step 2 (test case 2) |
| Previous settlements' changes in full | RB §2 step 9; §6.1 | step 2, "Changed theory … in full" (C164–C167 for C168) |
| X-2 rows checked by the next window | RB §13 X-2 | step 2, object |
| Reconstruction per source, Across, unhomed in TODO.md | RB §2 step 1a, 1b; §4 | step 2, object and question 2 |
| Six completeness marks | RI Step 2 | step 2, question 2 |
| Finding type: theory defect / omission / source defect | RI Step 2; RI Report | step 2, question 2 and findings table |
| New topic or fork | RI Step 2 | step 2, question 2 |
| Restatement calls checked against the inventory | RB §2 step 3a item 5 | step 2, question 2 |
| Checklist of recurring defects (five items) | RB §6.4; RI Step 2 (A3) | step 2, checklist question |
| §10 classes on findings | RB §10 | step 2, checklist question and table |
| Part B: quote body sentences; index row and map line by hand **before** the flags; dispose of flags; record hand-found drops the tool also found | RB §6.4; RI Step 2 (A2) | step 2, Part B question |
| Validity attack (Step 3) | RI Step 3 | step 2, question 1 |
| Challenge records judged; refutation adequacy, proof-step table | RB §2 step 2; §6.1; RI Step 3 | step 2, question 1 |
| R2: every candidate, one by one | RI Step 3 | step 2, question 1 |
| A reference to a claim that does not exist | RI Step 3 | step 2, question 1 |
| R3 for corrections; quote check | RI Step 3; RB §2 step 8 | step 2, question 1 |
| Role tags (W8) | RB §4 | step 2, role section and question 3 |
| Concept verdicts VALIDATED / INVALID / PROVISIONAL | RI Verdicts | step 2, report |
| Severity critical / high / normal | RI Working rules | step 2, findings table |
| Report in six parts, about 1,200 words before the appendix | RI Report | step 2, report |
| Deliver once through the hand-back | RI Working rules | step 2, report |
| Starting-context disclosure | RB §6.3; D-T1 | both briefs |
| Access: no git history, no globs, allowed list, 00-access closed, sealed files | RB §7 | both briefs |

**Not carried into the brief, by design.** The Professor's own duties stay with the Professor: R1, the settlement, the measures and the records. The second blind inventory is used only when a commission orders it (RI Step 1). The tool cannot know that case, so a commission that needs it adds it by hand.

## RED (second round, before the correction)

```
test_window_briefs: FAILED
  - step 1: the inventory is not asked for as a ranked list
  - step 1: the length (about 10–15 lines per source) missing
  - step 1: the cross-source table limit missing
  - step 1: inventory category missing: 'concepts and definitions'
  - step 1: inventory category missing: 'claims and results'
  - step 1: inventory category missing: 'assumptions'
  - step 1: inventory category missing: 'logical and mathematical relations'
  - step 1: inventory category missing: 'exceptions and counterexamples'
  - step 1: inventory category missing: 'contradictions with other sources'
  - step 1: inventory category missing: 'domain rules, invariants and boundaries'
  - step 2: completeness mark missing: COVERED
  - step 2: completeness mark missing: MISSING
  - step 2: completeness mark missing: DISTORTED
  - step 2: completeness mark missing: CONTRADICTED
  - step 2: completeness mark missing: OPEN
  - step 2: completeness mark missing: JUSTIFIABLY EXCLUDED
  - step 2: finding type missing: 'theory defect'
  - step 2: finding type missing: 'theory omission'
  - step 2: finding type missing: 'source defect'
  - step 2: restatement calls not checked against the inventory (§2 step 3a item 5)
  - step 2: falsification and challenge records (§6.1) not asked for
  - step 2: refutation adequacy not asked for
  - step 2: R2 not judged candidate by candidate
  - step 2: references to missing claims not asked for
  - step 2: new topics and forks not asked for
  - step 2: concept verdict missing: VALIDATED
  - step 2: concept verdict missing: INVALID
  - step 2: concept verdict missing: PROVISIONAL
  - step 2: severity scale lacks critical
  - step 2: report part missing: 'Assessment'
  - step 2: report part missing: 'Concept verdicts'
  - step 2: report part missing: 'Coverage:'
  - step 2: report part missing: 'Next steps for the theory'
  - step 2: report part missing: 'Limits:'
  - step 2: report length missing
  - step 2: delivery once through the hand-back missing
```

Two lines of this run, "Coverage:" and "Limits:", reflect a parsing slip in the test: it kept the colon. The test was corrected to strip it before the GREEN run. Both parts are named in the corrected brief.

## GREEN

`python3 -I tmp/tools/test_window_briefs.py <scratch>` → `test_window_briefs: all checks passed`.

## Limits

- The test checks that each duty is **named** in the brief. It does not check that a reviewer can carry the duty out, nor how the brief reads as a whole. The Governance Engineer's G-check is the reading.
- The test reads its requirements from the documents by fixed patterns. A rewording of either document makes the test stop with "the test needs updating"; the test does not pass silently.
- The header still names the reviewer "W (Opus)" by fixed text. Which model a reviewer runs on is set at dispatch, and that is not verified here (Rulebook v1.5 §6.2 says the same).
