# EKS-118 E-5 — commission for Session O-430 (PBDIGIT-430) and the Session A handover

| | |
|---|---|
| **Authority** | the Principal, 2026-12-03: "authorise E-5"; O-430 run in a new session the Principal opens ("You open a new session"); PBDIGIT-430 implementation authorised for development and test only ("Yes, dev and test only"). |
| **Prepared by** | the EKS session (curator). This file is for the record; Session O-430 receives the commission text below by paste and must **not** open this file. |

## A. Handover for Session A (the decision record's owner): paste this

> The Principal, 2026-12-03, on EKS-118 E-5: PBDIGIT-430 implementation is authorised for **development and test only**: the test-first fix of `PhpIanaZoneRules::isKnown` (accept only identifiers `\DateTimeZone` constructs), in its own worktree, by Session O-430, under D-471's conditions 1–3 and 6. No merge, push, deployment or production use; acceptance and merge remain separate acts. Briefing consumption is authorised for this task as EKS-118 E-5 (ARB ruling R-104). This lifts D-471 condition 5 only for this implementation and this briefing. Please record it as the next decision row (D-499 at 2026-12-04; D-497 and D-498 are taken) and update the PBDIGIT-430 story status.

## B. Commission for Session O-430: paste this into a new Claude Code session

> **You are Session O-430**, the implementer of story **PBDIGIT-430** in the PublicDigit repository (Laravel 11, Organisation bounded context). You also take part in an experiment (EKS-118 E-5) that measures whether the engineering knowledge you are given later helps you. Its value depends on the order below. Follow it exactly.
>
> **Authority:** the Principal, 2026-12-03, recorded as **D-499** (with its 2026-12-04 annotation) in the Organisation decision record: implementation of PBDIGIT-430 for development and test only; one Organisation briefing for this task, after your needs log is committed. Not authorised: merge, push, deployment, production, any change outside this story's scope.
>
> **Step 0 — do not look at the briefing material yet.** Until Step 1 is committed, do **not** open `docs/knowledge/portal/packages/organisation.yaml`, anything under `docs/eks/`, `docs/knowledgeos/backlog/EKS-118*` or `docs/plans/*cap03*`, and do not run `npm run eks:briefing`. Everything else (the story, the code, tests, the Organisation decision record, ADRs, developer guides) you may read as you normally would. If the project instructions tell you to obtain an Engineering briefing before planning, the briefing comes at Step 2 for this task; record `Engineering briefing: deferred to E-5 Step 2 (needs log first)` in your plan.
>
> **Step 1 — knowledge-needs log, first.** Read the story `docs/publicdigit/backlog/PBDIGIT-430-iana-zone-rules-iskown-accepts-non-zone-tzdb-entries.md` and the code it names. Then create `docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/00-knowledge-needs-log.md` and **commit it before Step 2**. It is append-only from then on. Each entry is one line in a table: number · UTC timestamp · the question you need answered (product rules, decisions, constraints, boundaries, conventions, tests that bind this change) · how it was answered (a source path and line, "own search", or "open") · **before/after briefing**. **This experiment is not blind; say what you knew.** At the top of the log, before any need, record: (a) everything from your initial session context (hook-injected text, CONTEXT or MEMORY excerpts) that names EKS-118, the Organisation package, its decisions or this task; (b) the repository files you read before the briefing; (c) your assumptions and prior knowledge. Mark each need `task` (identified from the story and code), `context` (already known from the initial context) or `prior` (assumption). Log needs as they arise during the whole task, not only now. Never edit an earlier entry; correct by a new entry.
>
> **Step 2 — the briefing.** After the log commit, run:
> `npm run eks:briefing -- --package docs/knowledge/portal/packages/organisation.yaml --path app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php --task "PBDIGIT-430: isKnown must accept only zone ids that \DateTimeZone constructs" --format markdown`
> Save its full output unchanged as `01-briefing.md` in the same folder, with the exit code and the briefing id. If it refuses, save the refusal, stop, and report.
>
> **Step 3 — the work.** Plan (EP-01-Light is enough for this size; record the risk tier with `npm run engineering-path:classify -- <paths>`), then implement **test-first**: RED (a failing test showing `leapseconds` and `tzdata.zi` are accepted as known), GREEN (the smallest fix), then the Organisation calendar tests and the Architecture suite. Work in your own worktree on a branch `organisation/pbdigit430-iana-zone-known`. Commit per step; no merge, no push. Keep logging needs (marked "after briefing").
>
> **Step 4 — use record.** In `02-briefing-use.md`, one row per briefing item you used, as a chain: item id → the engineering question it answered (log entry number) → the reasoning or decision it changed → its consequence in a test, design or code line (path:line or commit). Do not force items into the task: list the items you read and did not need, and why. Also: anything the briefing got wrong or left out; how the authority shown for an item affected how you treated it; which of your needs the briefing answered that you had already answered before it (say so; it must not be credited twice).
>
> **Step 5 — finish.** Developer guide `developer_guide/organisation/06_pbdigit430_iana_zone_known.md` plus its index row; the story's status; evidence of the RED and GREEN runs in the evidence folder. Report: commits, test results, the three evidence files. You do **not** evaluate the briefing's quality overall: that is E-6, by someone else.

## B2. Experiment controls (Principal Reviewer, 2026-12-04; adopted)
E-5 evidence is kept in four dimensions, evaluated separately; a successful fix is not evidence that the package helped.
- **A Retrieval:** package path, revision 9, sha256, source commit, context resolved, exit code, briefing id and observation (EKS records from O-430's `01-briefing.md` and `engineering/verification/observations/briefing.jsonl`).
- **B Selection and coverage:** needs (log) matched against delivered items; missing/partial; outside-scope needs marked as such (E-3 dispositions). Needs marked `context` or `prior` are not credited to the briefing.
- **C Comprehension and application:** the Step 4 chains; unused items and why.
- **D Engineering outcome:** RED/GREEN evidence, regression, the story's acceptance ("accept only ids `\DateTimeZone` constructs"), compliance with D-471 and the new implementation row.
E-6 (separate authorisation, not the curator) evaluates A–C and reviews D; it does not accept O-430's self-assessment.

## C. What the EKS session does next
Nothing until O-430 reports. Then: record delivery facts (package revision 9, sha256, briefing id and observation, exit code) for E-5; E-6 needs a separate authorisation and an evaluator other than the curator.

## D. Known limitation
Session-start hooks inject `.claude/CONTEXT.md` excerpts, which name EKS-118 and some package facts. O-430's log records what it saw (Step 1); E-6 must weigh it.
