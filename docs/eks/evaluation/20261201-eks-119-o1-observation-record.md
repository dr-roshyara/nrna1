# EKS-119 O-1 — one-week observation record (SessionStart injection), with PublicDigit downstream observation

| | |
|---|---|
| **Status** | **OPEN: observation window 2026-12-01 to 2026-12-08.** Authorised by the Principal DDD Architect Act "EKS-119 Acceptance and Post-Repair Observation" (2026-12-01), phases 3 and 4 |
| **What this is** | a **record of operational observations**. It is **not** an acceptance test suite, **not** proof of EKS effectiveness, and **not** part of the EKS-119 acceptance evidence (that lives in the plan and the two reviews) |
| **Who adds rows** | any session (EKS, PublicDigit, KnowledgeOS lanes) or the Principal: one row per observed session start or downstream event. Rows are **appended**; existing rows are never edited |
| **Limits** | a single session sees only its own start. Coverage depends on sessions adding rows. The PublicDigit observation relies on that lane's committed artefacts and on what the Principal relays. No instrumentation is added |

## 1. What to record (O-1, phase 3)
For each session start, record what is observable:

| Column | How to observe |
|---|---|
| Date and lane | the session's own lane |
| Hook output size | `bash .claude/scripts/inject-context.sh \| wc -c` (≤ 6,900 expected) |
| Delivered in full? | did the session start show the "AUTO-INJECTED … index and pointers" block, or an "Output too large … preview" message? |
| CURRENT sections useful? | did the session find its lane's current state without opening `CONTEXT*.md`? (yes / partly / no, plus one line) |
| Plan | what the "active plan" line said ("none declared" is expected while D-2 is deferred) |
| Manual rehydration | did the session have to read large files to recover the state? Which ones? |
| Failures or surprises | any "unavailable" line, truncation, error, or confusing output |
| Friction | one line, or "none" |

## 2. PublicDigit downstream observation (phase 4)
**Sources, in order (evidence, not impressions):**
1. new plans under `docs/plans/` written by PublicDigit sessions: do they cite the current state and the right decisions without prompting?
2. the PublicDigit session logs (`.claude/sessions/`) and `.claude/CONTEXT-publicdigit.md` updates;
3. their implementation and verification evidence (test runs, reviews);
4. what the Principal relays from that session (quoted).

**Questions per observation:**
- did the session receive and use the injected context?
- did it retrieve the relevant architecture decisions?
- did it recognise the active work and constraints?
- did it stay in scope?
- did it produce reliable evidence?
- did it need less manual rehydration than before?

**Known structural point (not a defect of EKS-119):** `.claude/CONTEXT-publicdigit.md` has **no `(CURRENT …)` marker**. A PublicDigit session therefore gets that file's headings and a pointer, but no current-state section, until D-1 (the marker convention) is decided. Observe whether that matters in practice.

## 3. Observations (append below; newest last)
| # | Date | Lane / source | Size (B) | Delivered in full | CURRENT useful | Plan line | Manual rehydration | Failures / surprises | Friction | Observer |
|---|---|---|---|---|---|---|---|---|---|---|
| 0 | 2026-12-01 | EKS (day 0, after acceptance) | 5,536 | not observable here: this session started before the repair; the measured budget gives 9,245 B delivered, 11,293 B truncated | the EKS and KnowledgeOS-lane CURRENT sections appear, each truncated with a line pointer | "none declared" | n/a (baseline) | none | none | EKS session |
| 1 | 2026-12-01 | **PublicDigit** (committed artefact `0a06d1027`, plan `docs/plans/20261201-2042-s5-step3-4-organisation-number-holdings-plan.md`, committed 20:43 +0100) | not observable from the artefact | **not observable**: the session's start time, and so whether it started before or after the repair (`3793e1bad`), is not recorded | not observable | not stated | not observable | **Observed in the artefact:** the plan carries an `Engineering briefing:` line (EKS-85) and copies the EKS contribution record unedited (EKS-117). Briefing `5ddae63e…` was **refused `MISSING_PACKAGE`** for an Organisation path. That is an independent second refusal for Organisation, and evidence bearing on EKS-118. Nothing here can be attributed to the injection repair | not stated | EKS session (from the repository artefact) |

### Clarification of the measurement categories (appended 2026-12-01; row 0 left unchanged)
Per the Principal's "EKS-119 Observation Continuation" mandate §2. The figures in row 0 belong to **different categories** and are not interchangeable:

| Figure | Category | Method and conditions |
|---|---|---|
| **5,536 B** | **script output size** of the repaired hook | `bash .claude/scripts/inject-context.sh \| wc -c`, run in the main checkout on 2026-12-01, against the live context files at that time. It changes as those files change |
| **9,245 B delivered** / **11,293 B truncated** | **harness delivery threshold**, measured once before implementation (plan §5, M-1/M-2) | fresh headless `claude -p` sessions (Claude Code 2.1.333, haiku, tools disallowed), each in a scratch directory with a **synthetic filler** hook (not this script). "Delivered" = the session quoted the last marker line; "truncated" = the session reported a 2 KB preview. 9,245 B was delivered in 2 of 2 runs; 11,293 B was truncated in 1 of 1 |
| **6,900 B** | the **configured budget** derived from the threshold | 9,245 B minus at least 25% (accepted by the Principal) |

**What is not established:**
- **No session has yet been observed receiving the repaired hook's output** (actual delivery of the 5,536 B in a real session start). This session started before the repair.
- Delivery is therefore **inferred** from 5,536 < 9,245 under the measured conditions; it is not observed.
- Interactive sessions, other client versions and other models were not measured.
- Rows with a real session start after `3793e1bad` are needed to close this gap.

**Coverage note.** At the end of the window, conclusions must state the number of rows and their sources. Unobserved sessions are not counted as successes. Relayed statements are marked as relayed.

## 4. Return to the Principal (end of window)
At the end of the window, summarise:
- the O-1 findings;
- the PublicDigit downstream findings;
- any operational failures, with evidence;
- the status of EKS-120 (follow-up, not authorised);
- a recommendation on whether the bounded multilingual-support audit (PHP/Python mechanisms) is justified. One data point is already recorded: on commit `3793e1bad` the test-presence hook reported "production files changed: 0 · test files changed: 0" for a `.claude/scripts` change with a Python test file.

The audit is not started without a separate Principal decision.

### Observation 2 (appended 2026-12-01): the repair has not reached the worktrees
- **Observed [V]:** on 2026-12-01, `git rev-parse <worktree>:HEAD:.claude/scripts/inject-context.sh` compared with the repaired blob.
  - **Only the main checkout (`election-flow-updated`) carries the repaired script.**
  - All 7 worktrees carry the **old** script: `nrna1-gb4`, `nrna1-pbdigit429`, `nrna1-s3`, `nrna1-s5`, `nrna1-s5-g1`, `nrna1-s6e`, `.claude/worktrees/kos-v11-ddd`.
- **Inferred [I], not yet observed:** the hook is wired as `bash "$CLAUDE_PROJECT_DIR"/.claude/scripts/inject-context.sh` (`.claude/settings.json` l.70). A session started inside a worktree therefore runs **that worktree's** script and settings. Product sessions working in worktrees (e.g. `nrna1-s5`) would still receive the old 1 MB output, truncated to a 2 KB preview, until their branch takes in `election-flow-updated` (merge or rebase).
- **Consequence for O-1:** a PublicDigit row says something about the repair **only if** the session started in a checkout that carries the repaired script. Record the checkout or worktree in every row.
- **Not acted on:** merging or rebasing product branches is the PublicDigit lane's act; push is not authorised. Related to audit root cause RC-E (mechanisms bound to the main checkout). Recorded for the Principal.
- **Repair timing:** `3793e1bad` was committed at 07:26 +0100 on 2026-12-01. Row 1's PublicDigit plan was committed at 20:43 the same day, from an unknown checkout.

### Row 2 (appended 2026-12-01): first observed delivery of the repaired hook. **Relayed evidence**
| # | Date | Lane / source | Size (B) | Delivered in full | CURRENT useful | Plan line | Manual rehydration | Failures / surprises | Friction | Observer |
|---|---|---|---|---|---|---|---|---|---|---|
| 2 | 2026-12-01 | KnowledgeOS manual-theory lane (the Professor's session, S0571–S0596). **Relayed** by the Principal, quoting that session's own report | not stated | **yes (relayed):** the session quotes the block header "index and pointers (budget 6900 B; EKS-119)" and lists its parts (headings and pointers for MEMORY.md, CONTEXT.md, CONTEXT-publicdigit.md, today's session log, the context router). That header exists only in the repaired script, so the session started in a checkout carrying it (only the main checkout does, observation 2) [I] | **low for this lane:** "I did not rely on it; I went straight to HANDOVER-S0571.md and the Rulebook, as your instruction said" | not stated | the lane rehydrates from its own handover by instruction; not attributable to the injection | none reported | none reported. Stated benefit: "Its one practical effect was knowing today's session log existed, which I appended to later" | Principal (relayed from the Professor's session) |

**Reading [I]:**
- The repaired hook **was delivered in full** to a real session, with no "Output too large" preview reported. That closes, for one session in the main checkout, the "delivery is only inferred" gap noted in the clarification above.
- Its **usefulness depends on the lane.** A lane with its own handover and an instruction to start from it gains little from the CURRENT sections, beyond the pointer to today's session log. This is one observation, not a pattern.
- **Recorded for coverage:** the Professor's session committed to report EKS contact at the end of every task ("EKS help: none / what and whether used"), which supplies further rows.

### Row 3 (appended 2026-12-01). **Relayed evidence**
| # | Date | Lane / source | Size (B) | Delivered in full | CURRENT useful | Plan line | Manual rehydration | Failures / surprises | Friction | Observer |
|---|---|---|---|---|---|---|---|---|---|---|
| 3 | 2026-12-01 | A long-running session (the Principal's relay; the lane is not named in the quote) | about 1 MB (old hook) | **no:** "My session's start-up context was loaded on 30 November at 18:52, before the EKS-119 repair … So I received the old, broken version: about 1 MB of output that Claude Code cut down to a 2 KB preview" | n/a (old hook) | n/a | not stated | none new | none stated; "I'll benefit only when I start a new session" | Principal (relayed) |

**Reading [I]:**
- The injection runs **once, at session start**. A session started before the repair keeps the broken context for its whole life. Long-running sessions benefit only after a restart.
- This is a second reach limit next to the worktrees (observation 2). It is not a defect of the repair.
- The same session reports, without using it, that the script "now produces about 5.5 KB" and that the Professor's fresh session got the repaired version, which is consistent with row 2.

### Observation 3 (appended 2026-12-01): worktree propagation done (Principal Option B, "EKS-119 Worktree Propagation")
- **Method:** in each worktree, `git checkout eccfbb8aa -- .claude/scripts/inject-context.sh .claude/scripts/tests/test_inject_context.py`; blobs checked equal to the accepted ones (`ad9f20ca…`, `504a790c…`); tests and live output run **before** committing; a commit limited to those two paths. No merge, rebase, reset or cherry-pick. No other file, hook or setting touched.
- **Pre-state [V]:** no in-progress git operation or index lock anywhere; nothing staged; no Claude process had its working directory in a worktree. Six worktrees had exactly the pre-repair script (`d8cae249`, the parent version of `3793e1bad`); `kos-v11-ddd` had an older one (`7ff93e9e`). Pre-existing local changes (`bootstrap/cache/services.php` in gb4 and s3; a deleted `yes.md` in kos-v11-ddd) were left as they were.

| Worktree | Branch | Commit | Tests | Live output (≤ 6,900 B) | Status |
|---|---|---|---|---|---|
| nrna1-gb4 | governance/gb4-by-package-conflict-read | `791669867` | 42 passed | 4,690 B, valid UTF-8 | synchronised |
| nrna1-pbdigit429 | membership/pbdigit429-b0-c2-attested-evidence | `dfad60c36` | 42 passed | 4,746 B | synchronised |
| nrna1-s3 | organisation/s3-person-record | `3143cd460` | 42 passed | 4,710 B | synchronised |
| nrna1-s5 | organisation/s5-thin-import-coordinator | `e97f3612d` | 42 passed | 4,731 B | synchronised |
| nrna1-s5-g1 | s-series/s5-r7-v29-repair | `14c48a97f` | 42 passed | 4,350 B | synchronised |
| nrna1-s6e | organisation/s6e-calendar-recording-authority | `2e419ccf8` | 42 passed | 4,746 B | synchronised |
| .claude/worktrees/kos-v11-ddd | kos-v11-ddd-refinement (dormant since 2026-08-29; KnowledgeOS, not PublicDigit) | `fd329239b` | 42 passed | 1,894 B | synchronised; see below |

- **kos-v11-ddd output [V]:** `CONTEXT-publicdigit.md: unavailable (missing …)` and `active plan: declared plan path not supported (contains whitespace): .claude/plans/WP-6-temporal-machinery.md (WP-5 CLOSED)`. Both are the accepted behaviour (failure isolation; no plan inferred from prose). Its `context-router.py` is absent, so the router part prints nothing. Recorded, not changed.
- **Not established:** no session has yet started in a worktree after propagation; delivery there is inferred from the sizes (< 9,245 B), not observed. Live sizes change as each branch's context files change.
- **Remaining risks:** the commits are local only (push not authorised); a later merge of `election-flow-updated` into these branches meets identical content; new worktrees created from older commits would again carry the old hook (RC-E, unchanged).

### Row 4 (appended 2026-12-01): a research-lane session (`bb20ca64…`). **Relayed, then checked against its transcript [V]**
| # | Date | Lane / source | Size (B) | Delivered in full | CURRENT useful | Plan line | Manual rehydration | Failures / surprises | Friction | Observer |
|---|---|---|---|---|---|---|---|---|---|---|
| 4 | 2026-12-01 | KnowledgeOS theory-extraction research (ChatGPT corpus, R/S0217), main checkout. Relayed by the Principal; hook events read from the session's transcript | 1,001.3 KB at startup (2026-11-28 11:00Z); 1,010.7 KB at compaction (2026-11-28 22:04Z) — **both the old hook**, before the repair | **no** (truncated; the transcript records "Output too large" both times) | n/a (old hook) | n/a | "I worked from the summary and the workspace files" | none new | none stated | Principal (relayed) + EKS session (transcript check) |

**Reading [V]/[I]:**
- **Correction to the row 3 reading (row 3 left unchanged).** Row 3 said a long-running session "benefits only after a restart". That is too strong. The SessionStart hook also runs on **compaction** (`SessionStart:compact`, seen in this row's transcript) and on **resume**. This EKS session received the repaired output on its own compaction and resume on 2026-12-01 [V]. So a long-running session picks up the repair at its **next compaction, resume or restart**. Row 4's session has had no compaction since 2026-11-28 22:04Z, which is why it still carries the old context.
- **EKS support reported by the session (relayed):** the test-presence observer after every commit (about 20 commits), "correct, but there's nothing to observe in research-only commits"; the design-system gate, correctly silent; no briefing ("skipped — not a product change", per CLAUDE.md); no hook reminders. Its own summary: "EKS has observed my commits, but hasn't guided any decision in this research work, and by its design it shouldn't."
- **For the end-of-window report:** for a research lane, EKS's contribution is observation only, as designed. The test-presence observer adds about one line of noise per research commit. This is one observation, not a pattern.
