# RV-20261214-17: build review of PBDIGIT-456 (R3), report by PD-Reviewer (AST-023)

**Verdict: ACCEPT WITH FINDINGS.** There is no BLOCKER and no CRITICAL. Four findings are MODERATE and five are MINOR.

The worst MODERATE is F-01. When the move script is restarted after a crash during its recovery step R, it can finish and report "done" while some log lines sit in a leftover file in `local/` instead of the stream. R never ran in the real move, so nothing was affected.

What I could check directly in the working tree after the move supports a lossless move. A verdict is an opinion. It accepts nothing; acceptance is the Principal's (EP-02, R-34).

---

## 1 · Checks (independence, activation, commission)

**Independence.**
- I am a new agent with no author context. That is stated by the launching session and is self-reported; I cannot verify it.
- I authored no subject and took part in no earlier round (RV-01 … RV-16) or in the plan.
- The launching session's own participation (D-612 (2)) is as disclosed in the launch message.
- I am read-only by tool restriction (Read, Grep, Glob). That is a fact.
- I have no shell, so **every hash below is source-declared**. I ran no test, planted fault or script (commission §2).
- This document does not prove independence.

**Activation: ACTIVATED.**
- `.claude/platform/registry.yaml` shows AST-022 and AST-023 at `adoption: verify`, with `entry_approved: 2026-12-13`.
- The Role Activation Act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md` was issued by the Principal on 2026-12-13, scope "Stage 1 — independent review".
- Its RB-17 condition is annotated as satisfied.
- I found no recorded hash for the agent file to compare.

**Commission: valid.**
- File: `docs/publicdigit/reviews/2026-12-14-RV-20261214-17-pbdigit456-build-review-commission.md`, SHA-256 `0b6d350e…08241` (source-declared).
- Status ISSUED, approved by the Principal under D-647. D-647 is present at §11.417 of the working-tree register (verified).
- Drafted by PDGE, not by the author of the build (Session A). PDGE's framing is disclosed in the commission as not independent.
- Scope used unchanged.

**Launch correction noted.** The range `8fb968dc8..b2ed7b66b` has six commits. That matches commission S2 (source-declared).

## 2 · Sources (register)

| # | Source | Version / hash | Status | Inspected |
|---|---|---|---|---|
| S1 | C2 `a7e806b40` | commit; name-status source-declared | published slice | The 13 paths were read in the working tree at HEAD `2dfd3e971`. That they equal `a7e806b40` is source-declared. I could not read the diffs. |
| S2 | build branch `8fb968dc8..b2ed7b66b` (6 commits) | source-declared | build history | Only through I2 and plan §22; no git |
| S3 | guide 12 | `24cb151b…fd26e` (source-declared) | deliverable (D-621) | read in full |
| I1 | plan Rev 2.2 with §22 | `8335cfef…a68f6` (source-declared) | ACCEPTED as Rev 2.1 (D-644 (2)); Rev 2.2 under D-645 | read in full |
| I2 | build evidence `SHA256SUMS` + README | `920cf052…07043` (source-declared; `sha256sum -c` was run by the launching session, not by me) | evidence | read: README, SUMS, 01, 02, 04, 05, 06, 07, 08/09 (summary lines), 10, 11, 12.sh/.out, pf-runs/PF-5 |
| I3 | register D-644 … D-646 | `1b9f18b5…90fd7`, pinned copy in scratchpad (source-declared) | accepted decisions | read §11.414–§11.416 |
| — | the mandate `docs/publicdigit/roles/pd-reviewer.md`, the activation act, the registry | — | governing | read |
| — | the live local stream `engineering/verification/observations/local/test-presence.jsonl` and `.git/info/exclude` | working tree, at review time | observation | inspected read-only |

Every statement below is labelled **verified** (read by me in a file), **source-declared**, **inferred** or **unverified**.

## 3 · Conformance table

### Plan Rev 2.2 §4 rows against C2

All file contents were read in the working tree. That they equal C2 is source-declared.

| §4 row | Result |
|---|---|
| old path removed from the index, no stream content committed | **Verified by reading:** `12-post-move-verify.out` shows "(i) the old path is deleted in C2" PASS and "(iv) untracked" PASS. **Verified:** the old path is absent from the working tree (Glob). |
| the working file moved, never deleted | **Verified:** the local stream exists. Lines 1–2,870 are the commit-once (prefix identity source-declared via 12.out). Lines 2,871–2,923 are 53 interim lines with distinct `commit` ids, ending with H1 `2628228d7`. Line 2,924 is C2's step-7 line. Lines 2,925–2,926 are the hook's lines for `ac156579b` and `2dfd3e971`. |
| `.gitignore` | **Verified:** `/engineering/verification/observations/local/` at line 47, beside `briefing.jsonl`, with a one-line reason. |
| observer | **Verified, conforms:** it writes `local/`; `commit` is taken from the range's right end; mkdir and write results are checked; it prints the exact failure text and exits 1; "observation appended" is printed only on success. It also adds exit 2 when `rev-parse` fails, which is within "commit naming / failure visibility" (D-644 (3)). |
| wrapper (hook body) | **Verified, conforms:** stdout passes through; stderr is captured; on failure it prints `post-commit observation FAILED (exit n): <last stderr line>`; it still exits 0. `observe.php`'s `2>/dev/null` is unchanged, as an out-of-scope residual. |
| `dashboard-renderer.php` | **Verified:** line 53 reads `/local/test-presence.jsonl`. |
| `recommendation-observer.php` | **Verified:** line 49 reads the new path; the `evidence_refs` label at line 55 is unchanged. "Line 49 only" is **unverified**, because I have no diff. |
| move script | Substantive conformance, with deviations (see the §3 step table below and F-01, F-09). Its default allowlist is exactly the 13 §4 paths (**verified**). |
| test | present; 31 tests (see table 4) |
| guide 12 and the 00_index row | **Verified** (see §6 item 6) |
| guide updates 02, 04, frontend/01, eks_briefing/02:194 | **Verified:** each names `local/test-presence.jsonl`. `knowledgeos/01` is untouched, consistent with F-6. |

**Not in scope, and untouched as far as I can see:** `.husky/post-commit` (described as unchanged; not diffed).

### Plan §3 steps against `move-test-presence-stream.sh` (read in full)

| Step | Result |
|---|---|
| 1 | Conforms: the symbolic HEAD, the branch checked out nowhere else, no merge/rebase/cherry-pick/revert in progress, both exclude entries, `check-ignore`, H1, B, and the merge-base check. Precondition failures exit 4 and the merge-base check exits 3. Adding the exclude entries before H1 is harmless. |
| 2 | Conforms: a private `GIT_INDEX_FILE`, `read-tree H1`, the allowlist taken from B, `--force-remove` of the old path (equivalent to `rm --cached`), `write-tree`, `commit-tree -p H1`. *Minor:* there is no `pipefail` on the `ls-tree | update-index` pipe. It is guarded indirectly by step 1's "every path is in B" check and by step 6 (i). |
| 3 | Conforms. It records SHA-256 and **size** where the plan says line count; that is immaterial. Copy with `cp`; byte check and commit-once prefix check; on a mismatch, `rm -f` the copy and go back to step 1. |
| 3b | Conforms, including the check of the old path's index entry. |
| 4 (a)–(c) | Conforms: move aside; compare-and-swap `update-ref`. On refusal, the aside file goes back only if the old path is absent, by `ln`; otherwise R runs. Then `rm -f` the copy and retry. Step (c) uses `read-tree -m -u H1 C2`, with a compare-and-swap rollback. If the rollback is refused, the script stops, keeps every file and prints the forward-correction diagnostic. |
| R | Mostly conforms. R1 uses `ln`+`rm` rather than an atomic rename; the effect is equivalent and I found no way it loses data. The journal also records Rn's size, as disclosed; that is a sound extension. R3 checks byte-exactly, R5 puts back with `ln` (bounded at 3 tries), and R6 handles late writes. **Deviations:** the resume after an interruption is incomplete (F-01), and the journal's hash and size are read separately (F-09). |
| 5 | Conforms: both prefix checks, an append-only per-line append, the multiset check (aside ⊆ new) with `awk`, the prefix re-check, the well-formedness check (exact key order) on lines past the copy, then `rm -f` of the aside file. |
| 6 (i)–(v) | Conforms. (i) also checks that C2's allowlist content equals B. |
| 7 | Conforms: the observer runs over `H1..C2`; exactly one matching line; the old-path exclude entry is removed. **Verified:** `.git/info/exclude` now holds only the `local/` entry. |
| Injection points | **Verified inert by reading:** `inject()` returns at once unless `PB456_TEST_INJECTION=1`. That the real run had neither variable set is **unverified**; injection points print nothing. |

## 4 · Test-first and planted-fault table

This table comes from the filed outputs. I re-ran nothing.

| Item | Evidence | Assessment |
|---|---|---|
| Hook RED `74dbed4f6` | `02`: 8 failing, 6 passing | **Genuine behavioural RED:** T1 shows `M …/test-presence.jsonl`; T3 the path is not ignored; T4 shows "observation appended" and exit 0; T6 the dashboard reads the old path; T8 git refuses because an untracked old path would be overwritten; T15 the wrong commit id. T2 is RED because it now checks the new path (the plan foresees this). |
| First RED, invalid | `01`, kept for disclosure | See F-08. The README's reason does not match the filed output. |
| Hook GREEN `acab41401` | README only (14/14) | Source-declared; there is no separate output file for this GREEN besides `03`, which I did not read in full. |
| Move RED `c57b4a768` against a no-op stub | `05`: 17 failing, 3 warnings | Mostly behavioural ("old path still exists", "compare-and-swap not refused", exit 0 ≠ 3). **But** T13 (iii) and T15-step-7 fail inside a git helper because no C2 commit exists, and the three warnings are not explained. See F-03. |
| GREEN at B | `06`: 31/31, 857 assertions | Source-declared run; consistent with the test file I read. |
| Regression | `08` 56/56 `tests/Unit/Tooling`; `09` 34/34 | Source-declared runs. |
| Probe commit | `10` | **Does not show** the claimed `git status` before and after. See F-04. |

**Planted faults at B (`07`)**, against plan §5:

| PF | Plan: caught by | At B: caught by | Result |
|---|---|---|---|
| PF-1 | T1, T3 | T1, T3 and 19 others | ✓ |
| PF-2 | T4 | T4 | ✓ |
| PF-3 | T7 | T7 and others | ✓ |
| PF-4 | T5 stays green | 0 failing | ✓ by design |
| PF-5 | **T8 and T10**, not T9 | T8 (and T1, T2, T4) | **T10 does not fail**, which is undisclosed (F-05) |
| PF-6 | T4 | T4 ×2 | ✓ |
| PF-7 | T11, by loss | T11 and 10 others | caught by step 5's own prefix guard stopping the move, as disclosed |
| PF-8 | T13 (ii), (iv) | T11, T13 (i)(iv), (ii) | ✓ |
| PF-9 | T13 (iv) | T11, T13 (i)(iv) | ✓ |
| PF-10 | T13 (iii) | T13 (iii) | ✓; on the timing see F-06 |
| PF-11 | T14 | T14 | ✓ |
| PF-12 | T13 (vi) | T13 (vi), (vii) | ✓ |
| PF-13 | T15 | T15 | ✓ |
| PF-14 | T13 (viii) | T13 (viii), (viii-b), (viii-c) ×2 | ✓ |
| PF-15 | T13 (viii-b) | T13 (viii-b) | ✓ |
| PF-16 | T13 (viii-c), by duplicate | T13 (viii-c) ×2 | caught by R3's byte check stopping the move, as disclosed |
| PF-17 | T13 (viii-b) | T13 (viii-b) | ✓ |

**Verified by reading the test code:** each mutation asserts that its target text exists (`mutateFile`), so no planted fault can silently be a no-op.

## 5 · Findings by severity

**F-01 · MODERATE: recovery R's restart after a crash does not match §3 row R; lines can end up in a leftover file while the move reports "done".**
- **Defect.**
  - (a) A crash between R1 (`ln` O→Rn, `rm` O) and R2 (journal write) leaves `R-n.jsonl` and no journal. On restart, `recover()` sees no journal and finds O absent, so it goes straight to R5. It puts A back without merging Rn. The move then completes with exit 0 and "done", and Rn's lines are outside the stream.
  - (b) A crash after R5, before or during R6, leaves A absent and only `.merged` files. The restart check (`move-test-presence-stream.sh:203`) needs a journal, an unmerged `R-*.jsonl`, or A present, so R6 is not re-run and late bytes stay in `.merged`.
  - The plan's own restart rule ("continue at the first of R4–R6 not yet done") does not cover a crash before R2. So this is partly a plan gap carried into the script.
- **Evidence:** `scripts/observations/move-test-presence-stream.sh:121-162` and `:203-207`. T13 (viii-c) tests only a crash after R3 and one mid-R3 (`PostCommitHookTest.php:492-500`).
- **Impact:** nothing is deleted. But the "fail-closed" claim does not hold on these paths, and there was no real-world effect:
  - R never ran in the real move (`11-move-run.txt`: attempt 1, no R messages);
  - no `R-*` files or journal exist now (Glob, verified);
  - the script refuses to run again once the move is done (line 210).
- **Required outcome:** the Principal decides whether to accept this as a residual of a one-time script that has already completed, or to open a ticket. Guide 12's pitfall text should be made accurate.
- **Author:** Session A. **Closure:** the decision is recorded. **Decision owner:** the Principal.

**F-03 · MODERATE: disclosure D-646 (a). The move script was drafted before its tests, and the move RED used a no-op stub.**
- **Defect:** tests-first was not followed for the move script. The RED shows only that the tests need the script to do *something*. Two of the 17 failures are git-helper errors, not behavioural assertions, and 3 warnings are unexplained. So the README's "17 failing on behaviour" overstates the case.
- **Evidence:** D-646 provenance; `05-red-move-c57b4a768.txt:68-76, 163-176`.
- **Mitigation:**
  - 10 planted faults on the move (PF-7 … PF-17), each caught at B, show that the tests tell correct behaviour from faulty behaviour, which is what a genuine RED is meant to show;
  - the plan specified the steps in detail before any code existed.
- **Impact:** a deviation from the house test-first rule, partly offset by the planted faults.
- **Required outcome:** the Principal explicitly accepts the deviation or does not. I do not recommend rework.
- **Owner:** the Principal.

**F-04 · MODERATE: the regression probe evidence does not support the README's claim.**
- **Defect:** the README says `10-probe-commit-real-hooks.txt` shows "`git status` empty before and after". The file holds only the design-system pre-commit gate output. There is no `git status`, no observer output and no commit id.
- **Impact:** plan §5's regression item ("one real commit in a throw-away worktree, `git status` unchanged") is not shown by filed evidence. **Partial compensation, verified:** the main-tree commits `ac156579b` and `2dfd3e971` each added a line to the *local* stream (lines 2,925–2,926), so the hook writes the new path. PDGE's "`git status` shows no test-presence entry" remains source-declared.
- **Required outcome:** file the missing output, or the Principal accepts PDGE's observation as the substitute.
- **Author:** Session A.

**F-02 · MINOR: disclosure D-646 (b), R6 can duplicate a late line.**
- Confirmed by reading R6 (lines 108-120): a crash between the append and the `.meta` update makes a *later* R6 append the same bytes again. That is a duplicate, never a loss.
- **Correction to the disclosure and to guide 12's pitfall:** the duplicate needs a later run of R. A plain restart does not re-run R6 (see F-01 (b)). The more likely result of such a crash is that the late bytes stay unmerged in `.merged`.
- Impact is nil for the completed move. The only reader counts lines, so a duplicate would add one.
- **Required outcome:** guide 12's text corrected, or the item accepted as a residual.

**F-05 · MINOR: PF-5 is not caught by T10, which plan Rev 2.2 §5 states and nobody disclosed.** §5's PF-5 row says "T8 RED; T10 RED; not T9". `07` and `pf-runs/PF-5.txt` show T10 passing; the PF-5 fault does not reach the move fixture. The README and guide 12 mention only T9. **Required outcome:** correct the plan statement or record the disclosure.

**F-06 · MINOR: T13 (iii)'s timing differs from §5.** §5 says the foreign `git commit -a` happens "during steps 1–4". The test injects it at `STEP4C_AFTER`, after step 4 (`PostCommitHookTest.php:397`). PF-10 is still caught. The 1–4 window, including the accepted "`commit -a` records the log's deletion" risk (D-644 (4)), is not exercised. The disclosed test corrections name T13 (iv)'s timing, not (iii)'s. **Required outcome:** disclose it, or the Principal accepts.

**F-07 · MINOR: `12-post-move-verify.sh` checks less than its label says.**
- It checks that the old path is untracked but not that it is **absent**, and it omits (iii).
- It cannot re-check that the 53 interim lines were fully carried over, because the aside file was removed and S1 was not filed.
- **Verified by me instead:**
  - the old path is absent (Glob);
  - the 53 interim lines carry distinct commit ids ending at H1;
  - the count at `e1c385d91` (31 lines after the 2,870) matches plan F-4's accounting.
- That every main-tree commit is represented is **unverified**; I have no git log.
- **Required outcome:** extend the re-check, or record these limits.

**F-08 · MINOR: the disclosed test corrections are not in the filed evidence.**
- The corrections (T13 (iv)'s timing, assertion order, the PF-10 and PF-12 mutations, each claimed non-weakening) appear only in the commission, not in I2.
- No text of the tests before correction is filed, so whether they were weakened is **NOT VERIFIABLE** from the filed sources.
- The README says the first RED (`01`) was invalid because "a test helper collided with a PHPUnit final method". `01`'s output shows tests running normally. Its visible difference from `02` is that T15's two tests read the stream path without `OBS_DIR`, a test-design change.
- **Required outcome:** file a before/after record of each correction, or the Principal accepts them as declared.

**F-09 · MINOR: R2's journal reads Rn's hash and size separately.** `$(sha "$rn") $(size "$rn")` at line 145 makes two reads. A late write between them makes the hash and size disagree. R3 then stops, and every restart truncates and redoes R3 against the same bad journal, so the script stops permanently and needs manual correction. That is fail-closed (no loss) but it cannot recover by itself. Impact is nil for the completed move. **Required outcome:** accept as a residual, or open a ticket.

## 6 · Answers to commission §1

1. **Plan conformance.** Yes, C2 changes the 13 §4 files plus the old path's deletion. The file list is source-declared; the content at every §4 site is verified in the working tree. The move script implements steps 1–7 and 3b as written, and R substantively, except for the restart after a crash (F-01) and the journal reads (F-09). The injection points are inert unless set (verified by reading).
2. **Test-first and evidence.** The hook RED is genuine and behavioural. The move RED is a stub RED (F-03). GREEN is 31/31 (source-declared run). Every planted fault is caught: PF-4 stays green by design; PF-7 and PF-16 are caught by guards; PF-5 is not caught by T10 (F-05). The evidence is mostly complete and honest, with gaps in F-04, F-07 and F-08.
3. **Data safety in the real move.** The script exited 0 on attempt 1 without R, so by the code every byte, multiset and after-the-fact check passed. Verified at review time:
   - the old path is absent;
   - there are no leftover aside, journal or R files;
   - the local stream holds 2,870 + 53 + 1 lines, plus 2 later hook lines;
   - exactly one line names C2;
   - the old-path exclude entry is removed.
   Source-declared: the 2,870-line prefix is byte-identical and there are no duplicates (12.out, PDGE). I found nothing that contradicts a lossless move.
4. **Disclosures.** (a) is **MODERATE** (F-03). (b) is **MINOR** (F-02), and the disclosure slightly misdescribes when the duplicate happens.
5. **Other disclosures.**
   - "PF-5 by T8, not T9" is accurate, but T10 is also not as planned (F-05).
   - "PF-7 and PF-16 by guards" is accurate and acceptable: the guard is the defence, though the faults then do not show the loss scenario itself.
   - Recording Rn's size in the journal is sound and needed (see F-09 on its timing).
   - The test corrections are NOT VERIFIABLE (F-08).
   - The first RED was invalid and is filed, but its stated reason is not shown (F-08).
6. **Guide 12.** It matches the committed code: the observer and hook snippets are verbatim, the step table matches the script, and the key files, decisions, T12 procedure and tests table are correct. The path updates in 02, 04, frontend/01 and eks_briefing/02 are correct. One inaccuracy: the R6 pitfall (F-02).
7. **What remains.**
   - The Principal's dispositions on F-01 … F-09.
   - The Principal's acceptance, with `Guide:` set to guide 12.
   - Residuals to accept or ticket: the restart gaps in recovery R (F-01, F-02, F-09); `observe.php`'s hidden stderr; risks measured on Linux only (already accepted, D-644 (4)); other worktrees and clones following T12's procedure.
   - Retiring the interim rule in `.claude/CLAUDE.md` is for its owner; 455-1 waits for the acceptance (plan §22).

## 7 · Referrals (to the Principal)

- R-1: decide F-01, F-02 and F-09: accept them as residuals of a one-time script or open a ticket.
- R-2: accept or reject the test-first deviation (F-03).
- R-3: decide whether the evidence gaps (F-04, F-07, F-08) must be filed before acceptance.
- R-4: plan statement corrections for F-05 and F-06 (Session A / PDGE).
- R-5: the retirement of the interim rule (its owner).

## 8 · Verdict

**ACCEPT WITH FINDINGS.** There is no BLOCKER or CRITICAL, and the MODERATE findings fit this verdict under mandate §2. **This is not an acceptance.**

Under the mandate's §8 headings:
- **architecture assessment:** largely not applicable; this is tooling, with no domain boundaries;
- **requirements:** covered by the conformance tables;
- **TDD:** table 4;
- **known gap:** the PD-Implementation-Engineer role is at `verify` (plan header). I checked the work against the commission and the accepted plan.

## 9 · Completion declaration

- **Read:** the files listed in §2, the move script, the observer, the hook body, the two readers at the cited lines, `.gitignore`, the test file in full, guide 12, the four guide sites, and the live local stream and `.git/info/exclude` (read-only).
- **Ran:** nothing; no test, no planted fault, no script, no git.
- **Wrote:** nothing. No side effects.
- **Not verified:** any hash; the C2 and B diffs and commit contents; the build-branch history; `03` in full; PHPUnit's warnings; the absence of injection variables in the real run; that every main-tree commit is represented in the stream.

I stop here.
