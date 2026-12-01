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

## 4. Return to the Principal (end of window)
At the end of the window, summarise:
- the O-1 findings;
- the PublicDigit downstream findings;
- any operational failures, with evidence;
- the status of EKS-120 (follow-up, not authorised);
- a recommendation on whether the bounded multilingual-support audit (PHP/Python mechanisms) is justified. One data point is already recorded: on commit `3793e1bad` the test-presence hook reported "production files changed: 0 · test files changed: 0" for a `.claude/scripts` change with a Python test file.

The audit is not started without a separate Principal decision.
