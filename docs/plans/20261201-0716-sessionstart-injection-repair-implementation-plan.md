# Plan — EKS-119: SessionStart injection repair (implementation plan)

**Status:** **ACCEPTED (2026-12-01); O-1 observation running.** *Earlier:* **APPROVED by the Principal (2026-12-01): "EKS-119 plan approved · margin ≥ 25% accepted".** Execution authorised per §7 steps 3–9. Step 10 (independent review), step 11 (acceptance) and step 12 (O-1) follow as written.
**Story:** `docs/knowledgeos/backlog/EKS-119-sessionstart-injection-index-and-pointers.md`.
**Design basis:** design note **revision 2**, `docs/knowledgeos/brainstorming/20261201-0715-sessionstart-injection-index-and-pointers-design-note.md` (commit `6a0cf0e0f`). Accepted as the basis.

**Principal decisions (2026-12-01):**
- **Q-1 APPROVE:** A1 + A2 design direction.
- **Q-2 DEFER:** D-1 and D-2 (marker and `Plan:` line conventions).
- **Q-3:** implementation-**plan preparation only**.
- **Q-4 NOT NOW:** archiving.

Engineering briefing: skipped — not a product change. The paths are platform tooling (`.claude/scripts/`) under no bounded context in `docs/knowledge/schema/bounded-contexts.yaml`. The briefing accepts production-code paths of one bounded context only (EKS-85 rule 1), so it would refuse these paths.

## 1. Objective
Repair the existing SessionStart injection (AST-002) so that every session receives, inside the measured in-context limit:
- an index;
- the current entries;
- pointers to the full files;
- an explicitly declared plan, or "none declared";
- today's session log.

The source files must stay unchanged.

## 2. Scope and boundaries (A)
**In implementation scope:**
- `.claude/scripts/inject-context.sh`;
- one new test file, `.claude/scripts/tests/test_inject_context.py`, following the existing pytest convention for `.claude/scripts` (`test_db_safety_check.py`, EKS-104);
- its fixtures, created inside the tests (temporary directories);
- ~~a developer guide entry~~ **DEFERRED by the Principal (2026-12-01, Q-4 of the execution commission).** This is a deliberate, Principal-authorised deviation from the `.claude/CLAUDE.md` Definition-of-Done rule (a guide per implementation step). It is recorded as a follow-up for after acceptance, not silently skipped.

**Out of scope, unchanged:**
- `MEMORY.md`, `CONTEXT.md`, `CONTEXT-publicdigit.md`, plans and session logs;
- `.claude/settings.json` hook wiring and settings;
- `.claude/CLAUDE.md`;
- other hooks, including `context-router.py`, whose output is passed through as today;
- content relocation, deletion or archiving;
- CAP-01 redesign;
- new capabilities or agents.

D-1 and D-2 stay deferred: no `Plan:` line is added and no marker is standardised.

**Registry:** AST-002's registry record (EKS-109 RD-2) is not updated by this plan. It needs its own act.

## 3. Risk classification (B)
`npm run --silent engineering-path:classify -- .claude/scripts/inject-context.sh .claude/scripts/tests/test_inject_context.py` (2026-12-01):

```
Risk tier: R1 (EP-01-Light)
  R1  .claude/scripts/inject-context.sh  ← local production or tooling change  [.claude/scripts/**]
  R1  .claude/scripts/tests/test_inject_context.py  ← local production or tooling change  [.claude/scripts/**]
```

- R1 would allow EP-01-Light. **This full plan exists because the Principal commissioned it.**
- R1 confers no approval and no readiness.
- Reclassify if the paths change. The developer guide path (`developer_guide/**`) is documentation.

## 4. Requirements traced to the design (revision 2)
| # | Requirement | Design § | Test |
|---|---|---|---|
| R-1 | Bounded output: index, pointers, current context | §4 | T-1, T-2 |
| R-2 | Budget from measurement M-1 and M-2; 16 KB is only provisional until then | §4 (C-1), §8 group 1 | M-1, M-2; T-1 |
| R-3 | CURRENT markers: absent, single, duplicated, malformed, oversized, superseded | §4.1 | T-3a … T-3f |
| R-4 | Only an explicit `Plan:` declaration counts | §4.2 (1) | T-4a, T-4b |
| R-5 | Supported plan paths: `docs/plans/`, `.claude/plans/` (repository-relative) | §4.2 (2) | T-4b, T-4c, T-4e |
| R-6 | Safe reporting for missing, unreadable or unsupported declared plans | §4.2 (4) | T-4d, T-4e |
| R-7 | No inference from prose, mtime or ordering | §4.2 (6) | T-4f, T-4g |
| R-8 | Per-part failure isolation | §4.3 | T-6a … T-6e |
| R-9 | Pointers always kept | §4, §4.3 | T-2, T-6 |
| R-10 | No content substitution across sources | §4.3 | T-6 |
| R-11 | Budget enforcement (parts, then total; pointers last to go) | §4 | T-1, T-2 |
| R-12 | Exit 0 where specified | §4.3 | T-6, T-7 |
| R-13 | Worktree execution | §8 group 8 | T-8 |
| R-14 | Source files preserved | §8 group 6 | T-5 |
| R-15 | O-1 observation, separate from acceptance | §8 group 9 | O-1 |

## 5. Measurement M-1 and M-2 (E; not done; first execution step after approval)
- **M-1. Procedure:**
  - **Where:** in a **separate, throwaway worktree or copy**, never in the shared main checkout's committed hook.
  - **How:** temporarily wire a padded test command at SessionStart that prints about 4, 8, 16 and 32 KB of marked filler (a numbered line per KB).
  - **One fresh session per size.**
  - **Record per size:**
    - whether the full text is in context (the session can quote the last numbered line);
    - whether "Output too large" or a preview appears;
    - the client and version shown.
- **M-2.** Repeat the size nearest the boundary once. Then:
  - set **budget = the largest size fully delivered in every run, minus a safety margin of at least 25%**;
  - record the measured sizes, the chosen budget and the margin in this plan (§10 Progress) and in the design note's record;
  - the 16 KB assumption is then replaced.
- **Clean-up:** the temporary wiring is removed. Nothing from M-1 is committed except the recorded results.
- **Limits:** one client and version; the result may differ elsewhere (design note §10 risk).

### M-1 / M-2 results (2026-12-01; step 3 done, step 4 recorded)
**Method.** One fresh headless session per run (`claude -p`, Claude Code **2.1.333**, model haiku, all tools disallowed). Each ran in an isolated scratch directory outside the repository, whose only `.claude/settings.json` wired a SessionStart filler hook ending in a unique marker line. A run counts as **delivered** if the session quoted the marker exactly; as **truncated** if it reported "too large … saved to a file … 2KB preview".

| Run | Output bytes | Result |
|---|---|---|
| 4 KB | 3,100 | delivered |
| 8 KB | 7,196 | delivered |
| 16 KB | 15,390 | **truncated** (2 KB preview) |
| 32 KB | 31,774 | **truncated** (2 KB preview) |
| 8 KB, repeat (M-2) | 7,196 | delivered |
| 10 KB (refinement, M-2) | 9,245 | delivered |
| 12 KB (refinement, M-2) | 11,293 | **truncated** (2 KB preview) |
| 10 KB, repeat (M-2) | 9,245 | delivered |

- **Boundary:** between **9,245 bytes (delivered 2 of 2)** and **11,293 bytes (truncated)**. The provisional 16 KB budget would have failed.
- **Budget:** the largest size delivered every time is 9,245 bytes; minus at least 25% = at most 6,933 bytes. **Budget set to 6,900 bytes** (margin 25.4%).
- **Clean-up:** the temporary `settings.json` files were removed. The shared checkout's `.claude/settings.json` and `inject-context.sh` were unchanged (`git diff --quiet`).
- **Limits:**
  - headless mode, one client version and one model;
  - interactive clients or later versions may differ.

  The budget stays an overridable variable (`INJECT_CONTEXT_BUDGET`).
- **Design consequence:** the revision 2 part budgets (about 16 KB in total) **shrink in proportion** (design §4, C-1), with pointers kept first.

## 6. Test-first implementation (D)
- **RED:** write `test_inject_context.py` first.
  - Each test runs the real script, copied into a temporary repository-like directory with **fixture** `MEMORY.md`, `CONTEXT.md`, `CONTEXT-publicdigit.md`, plan and session-log files.
  - **Never the live `.claude/` files**, except T-1b, which reads the repository read-only.
  - The budget is passed in as a value (an environment variable read by the script, default = the measured budget), so tests do not hard-code it.
- **Confirm RED:** the new tests fail against the current script. Record the failing list.
- **GREEN:** change only `inject-context.sh` until all pass. No other production file.
- **Regression:** `python3 -m pytest .claude/scripts/tests -q` must pass; the EKS-104 tests are unchanged.

| Test | Checks |
|---|---|
| T-1a, T-1b | total output ≤ budget on fixtures (a) and on the live repository, read-only (b) |
| T-2 | each part within its budget; every source path present as a pointer |
| T-3a … T-3f | marker cases (§4.1): absent → "no CURRENT marker found"; single → printed; duplicated → both headings plus a warning; malformed → not a marker; oversized → truncated plus a line pointer; superseded → not printed as current |
| T-4a … T-4g | plan: none → "none declared"; `docs/plans/x.md`; `.claude/plans/y.md`; declared but missing → reported, not substituted; unsupported path → reported; a prose mention of an old plan → not selected; the newest-mtime plan → not selected |
| T-5 | the fixture source files are byte-identical after a run |
| T-6a … T-6e | each part unavailable in turn (MEMORY, CONTEXT, CONTEXT-publicdigit, plan, session log; plus a router failure): one reason line, other parts intact, pointers kept, no oversize, exit 0 |
| T-7 | early whole-script failure (e.g. an unreadable working directory): exit 0, no partial oversized output |
| T-8 | run from a `git worktree` of a fixture repository: paths resolve to that work tree |

## 7. Sequence and gates (F)
Only step 1 is authorised.
1. Plan preparation: **this document** (done).
2. **Principal plan approval.**
3. M-1 and M-2 measurement (§5).
4. Record the safe budget and margin.
5. Write the fixture-based tests (RED).
6. Confirm RED.
7. Implement only `inject-context.sh`.
8. Confirm GREEN and regression.
9. Verify preservation and scope: the `git diff --stat` file list is checked against §2.
10. Independent read-only review: one review plus at most one focused re-check.
11. Principal acceptance.
12. O-1 observation for one week, recorded separately. Then the developer guide and records are finalised.

## 8. Evidence to return after implementation (G)
- the output size before (1,007,948 bytes on 2026-12-01) and after, on the live repository;
- the M-1 and M-2 results, the chosen budget and its margin;
- the test list with RED and GREEN results, plus the regression run;
- T-5 source-preservation evidence, and `git diff --exit-code` on the live source files;
- T-4 plan-resolution results; what the live session now shows for the plan ("none declared" while D-2 is deferred);
- T-3 marker results, plus the live output's CURRENT sections;
- T-6 and T-7 failure-path results; T-8 worktree result;
- the implementation diff (one script plus one test file plus the guide);
- the independent review, verbatim;
- **limitations:** the budget comes from one client and version; O-1 is an observation, **not** a measurement of effectiveness.

## 9. Risks
| Risk | Mitigation |
|---|---|
| The measured limit varies | the margin of at least 25%; the budget is an overridable variable |
| The bash script becomes complex | keep the parsing simple (`awk`/`sed` on `## ` headings); tests pin each case. Rewriting the hook in another language is **not** in scope |
| The live output loses something a lane relies on | pointers to every file; T-1b plus a manual look at the live output before review |
| "none declared" confuses sessions | the line says how to declare a plan; D-2 is deferred, not refused |
| Temporary M-1 wiring leaks into the shared checkout | run M-1 only in a throwaway worktree; verify `git status` clean afterwards |

## 10. Progress
- 2026-12-01: plan prepared (step 1).
- 2026-12-01: **approved** (step 2); margin ≥ 25% accepted. Execution commission: scope correction (the guide deferred); D-1 and D-2 still deferred.
- 2026-12-01: steps 3–4 done: M-1/M-2 measured, budget 6,900 B (see §5 results).
- 2026-12-01: steps 5–6 done: `test_inject_context.py`, 29 tests. **RED against the old script: 24 failed, 5 passed.** The 5 that passed are T-4b and T-4c (the old script already read a `Plan:` line), T-5 (it never wrote files), T-7 (no output with no tools), and T-8 (it already resolved relative to itself).
- 2026-12-01: steps 7–8 done: `inject-context.sh` rewritten in place (bash + awk; old blob `d8cae249c`). **GREEN: 29 passed. Regression: `python3 -m pytest .claude/scripts/tests` 130 passed** (the EKS-104 tests unchanged).
- 2026-12-01: step 9 done:
  - live output **5,537 B** (before: 1,007,948 B), within the 6,900 B budget;
  - "active plan: none declared" (D-2 deferred);
  - `git diff --quiet` on `MEMORY.md`, `CONTEXT.md`, `CONTEXT-publicdigit.md`, `settings.json` and `CLAUDE.md`: unchanged;
  - working changes limited to the script, the new test file and this plan.
- **Known limitation:** fixed part shares leave about 1.3 KB of the budget unused. A long CURRENT section (e.g. CONTEXT.md line 27) is truncated with a line pointer. That is tunable later; not tuned further here.
- 2026-12-01: step 10 done: independent review **ACCEPT WITH CHANGES** (no blocking; 4 major, 5 minor), recorded verbatim in `docs/eks/evaluation/20261201-eks-119-implementation-independent-review.md` (`f753f585a`).
- 2026-12-01: **correction cycle (the one allowed)**:

  | Finding | Correction |
  |---|---|
  | 1 (major) | T-3e now asserts the exact line-pointer string, and the note uses the design §4.1 format "`truncated: <n> of <m> bytes; read <path> from line <l>`" |
  | 2 (major) | Without `awk`, the script prints the pointer block with builtins ("index unavailable: awk not found"). `dirname` is replaced by parameter expansion; stderr is suppressed. T-7 now asserts the pointers, exit 0 and no writes outside the repository |
  | 3 (major) | The parse-error branch is now real (`out=$(index_of …) \|\| reason`). The router reports "python3 not found", and "no timeout tool; not run" instead of risking a hang. New tests: router timeout (exit 124), router without python3, router without timeout, parse error, the reason-line format |
  | 4 (major) | Plan path: `\r` stripped; the whole rest of the line is kept, and whitespace reported as unsupported; symlinks rejected. New tests: `..`, first line wins, CRLF, whitespace, symlink |
  | 5 (minor) | Heading cut is UTF-8 safe (`utf8cut`). New test: an emoji / CJK / accented fixture, decoded strictly |
  | 6 (minor) | The pointer block is always printed in full, even above a tiny budget. The rest is capped to what remains. New test: budget 300 |
  | 8 (minor) | T-3c asserts the duplicate line directly after the second heading; T-3g puts a real CURRENT next to a superseded one; T-2d checks each part ≤ 40% of the budget; T-5 also covers the plan and the session log |
  | 7 (minor) | **Recorded deviations from design revision 2** (not aligned in this cycle): (a) headings are listed in file order and capped, not "latest 10", and without last-modified dates; (b) duplicates are detected by identical marker text, so two lanes that both write "(CURRENT for this lane)" would be flagged as duplicates. That is a limitation until D-1 (a marker convention) is decided |
  | 9 (minor, optional) | Not done. About 1.3 KB of the budget stays unused (the plan share is idle while the plan is "none declared"). A later tuning candidate |

  **Verification:**
  - the corrected tests: **42 passed**;
  - **against the previous script (`3793e1bad`): 9 failed** (T-2c, T-3e, T-3h, T-4e4, T-4e5, T-4e6, both router-tool tests, T-7), so the new tests detect the reviewed defects;
  - the others are coverage for behaviour that was already correct. The parse-error test does not tell the versions apart, because its fake `awk` also fails the old pipeline's last stage;
  - regression: **143 passed**;
  - live output: **5,536 B**, valid UTF-8;
  - context files, `settings.json` and `CLAUDE.md` unchanged.
- 2026-12-01: **focused re-check: ACCEPT WITH CHANGES**, "ready for the Principal's acceptance" (`docs/eks/evaluation/20261201-eks-119-correction-focused-recheck.md`, sha256 `8ae0c811eb49…`). It confirmed 143 passed, 5,536 B valid UTF-8, the RED claim (9 failed / 33 passed on `3793e1bad`), and the scope.
- **Known limitations, recorded and not corrected** (the one correction cycle is used; a follow-up needs a new authorisation):
  - **N-1 (minor):** a symlinked *directory* on the plan path (`docs/plans/sub → outside`, or `docs/plans` itself) passes the symlink check, which tests only the last part of the path. Risk is low: the path is declared by the repository, and the script only reads. Fix candidate: `realpath` under the repository root.
  - **N-2 (minor):** `test_t6_parse_error_isolated` does not tell the old and new versions apart. Fix candidate: a fake `awk` that fails only on `index_of`'s program.
  - **N-3 (cosmetic):** `utf8cut` can drop one complete final character; the output is always valid.
  - Also carried: deviations 7(a) and 7(b), and the unused budget (row 9).
- 2026-12-01: **step 11 done: ACCEPTED by the Principal**; the correction cycle is closed; N-1 and N-2 → EKS-120 (prepared only); N-3 and the deviations stay recorded.
- Step 12 (O-1) **authorised and started**: `docs/eks/evaluation/20261201-eks-119-o1-observation-record.md`. The developer guide stays deferred.

## 11. Open questions
- none at approval.
