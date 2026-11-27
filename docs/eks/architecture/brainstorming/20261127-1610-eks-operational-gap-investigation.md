# EKS operational-gap investigation: what actually runs during real engineering work

| Field | Value |
|---|---|
| **Kind** | Read-only investigation and gap register. **It decides nothing and fixes nothing.** |
| **Commission** | The Principal DDD Architect's redirection (2026-11-27): *"continue the EKS operational-gap investigation, using EKS-75 as one documented finding, without fixing anything yet. The objective should be EKS functionality, not EKS activity."* Story `EKS-76` |
| **Author** | Claude Code (Opus 5.5); it wrote much of EKS, so it is not independent |
| **Placement** | PENDING (as for this folder) |
| **Labels** | **[V]** verified in this investigation · **[R]** from earlier reports today · **[I]** inference |

## 0. Disagreements stated first

1. **EKS-75 is already fixed** (`58c5502cd`, on the previous Stage 2 authorisation). The redirection was written without knowing that. I recommend **keeping** the fix: it is small, test-first, verified, and removes a fail-open risk. Here it is a **"found and corrected"** finding.
2. **No repetition of today's investigations.** Capability inventory, role models and context delivery were covered in:
   - `…-1350-eks-vision-to-implementation-gap-analysis.md`;
   - `…-1425-eks-operating-architecture-and-role-model-investigation.md`;
   - `…-1450-eks-engineering-operating-architecture-synthesis.md`.

   This report adds the missing piece: **execution evidence**, i.e. what actually ran in real sessions.
3. **The "five roles" premise is still unconfirmed** (open question Q1 of the 14:25 report). The repository holds three role models, none for product work. I assess the roles that exist.

## 1. Method: execution evidence, not documents

- **Transcripts:** I parsed the **39 Claude Code session transcripts** active since 2026-11-01 for this repository. I counted tool calls that **executed** EKS mechanisms and hook messages that **reached the agent**, using each hook's own message text, not text that also appears in `CLAUDE.md`.
- **Repository:** I checked:
  - the operating instructions (`CLAUDE.md`, `.claude/CLAUDE.md`);
  - the 8 EP-01 plans dated 2026-11-20 or later;
  - the observation records.

*Limits:* the window covers only this repository and these sessions. The classifier has existed only since EKS-59 (today), so "never used" for it covers hours, not weeks. Its absence from the instructions (G-1) is what shows the problem is structural.

## 2. Execution reality

| Mechanism | Exists | Executed / delivered in real sessions (since 2026-11-01) **[V]** | Used in product work? |
|---|---|---|---|
| `CLAUDE.md` + `.claude/CLAUDE.md` | yes | loaded in every session | **yes**: the main carrier of EKS method |
| DDD-principles edit hook (`additionalContext`) | yes | **50 deliveries in 3 sessions** | yes, at edit time, once per day globally |
| Discipline-gate edit hook | yes | **62 deliveries in 4 sessions** | yes, at edit time, once per day globally |
| SessionStart injection | yes | 936 KB produced; **about 2 KB arrives** (38 of 39 sessions show the truncation) | effectively no |
| Risk classifier (`classify`) | yes (EKS-59) | 43 runs: **41 in this EKS session** (pilots, tests); **2 in another session, both classifier calibration** | **no product invocation outside the two pilots** |
| Risk tier recorded in an EP-01 plan | — | **2 of 8 recent plans, both mine (the pilots)**; none of the product session's plans | **no** |
| Role skills (`/role-*`) | 4 | **2 invocations in 39 sessions** | no (KnowledgeOS lane) |
| Workflow engine (`workflow-state.php` etc.) | 5 scripts | **0 executions in product work since 2026-11-01**; the only run is my own probe today; manual use for KnowledgeOS ended 2026-09-27 **[V, 14:50 report]** | no |
| LCOM4 / observation pipeline | yes | runs on commit; LCOM4 not stored; `outcomes.jsonl` 1 row **[R]** | no effect on decisions |
| Test-presence observer | yes | runs on every commit | reports "test files changed: 0" for Python tests under `scripts/` (seen twice today) **[V]** |

## 3. Agent experience: what the agent actually receives

1. **At session start:** `CLAUDE.md` (the process, layer rules, DDD rules) plus a 2 KB fragment of `MEMORY.md`. **No product knowledge for the task.**
2. **While planning:** nothing from EKS arrives unprompted. **No instruction tells the agent to classify the change, and no tier vocabulary is defined in the operating instructions** (`grep` of both `CLAUDE.md` files: no mention of the engineering path, `classify`, or R0–R3 **[V]**).
3. **While editing:** two pointer reminders (DDD principles; discipline order), the first time a matching file is edited that **day** (shared by all sessions).
4. **After committing:** observer output the agent does not act on, and no measurement.
5. **Product grounding:** the agent rediscovers it. EKS-73 showed that when it is delivered, the governing decision appears (3/3 vs 0/3), but **no mechanism delivers it in practice [R]**.

## 4. Gap register (evidence-backed only)

| ID | Gap | Evidence | Impact | Class | Priority |
|---|---|---|---|---|---|
| **OG-1** | **The engineering path is not in the agent's operating instructions.** The classifier, the tiers and the "classify before planning" step are mentioned nowhere in `CLAUDE.md` / `.claude/CLAUDE.md`. | §2, §3 **[V]** | **"Mandatory" has no carrier.** Product sessions never invoke it; no product plan records a tier. Every other EKS-59/71/72/75 investment is unused in product work. | integration / workflow | **1** |
| **OG-2** | **Product knowledge is not delivered for the task.** The injection is truncated; no per-context entry point exists. | §2 **[V]**; EKS-73 **[R]** | Rediscovery; governing decisions missed (PBDIGIT-415 history) | delivery | 2 |
| **OG-3** | **EKS knowledge arrives at edit time, not plan time**, and once per day across all sessions. | hook code; §2 **[V]** | Guidance after the design is formed; concurrent sessions miss reminders | timing / integration | 3 |
| **OG-4** | **Roles and the workflow engine do not operate in product work.** | §2 **[V]**; 14:25 report | Role vocabulary overstates operational control | operating model (decision) | 4 (decision, not build) |
| **OG-5** | **Measurements do not reach decisions** (LCOM4 not stored or delivered). | **[R]** EKS-74 | The Principal's LCOM4 complaint stands | delivery | 5 |
| **OG-6** | **No feedback loop in use**: 1 outcome and 1 assessment recorded; pilot lessons fed back by hand. | **[R]** | EKS does not learn from work | learning | 6 |
| **OG-7** | The test-presence observer misses Python tests under `scripts/`. | two commits today **[V]** | False "no tests" signals; noise | correctness | 7 |
| **OG-8** | ~~The classifier fails open on absolute paths.~~ **Found and corrected** (EKS-75, `58c5502cd`). | **[V]** | Was: understated risk for the usual agent input | correctness | done |

## 5. Root cause (one sentence)

**EKS components exist and several are correct, but apart from `CLAUDE.md` and two edit-time hooks, none is connected to the moment an agent decides how to do a product change.** The classifier, the tiers, product grounding, measurements and roles all depend on someone remembering to use them, and the operating instructions do not tell anyone to.

## 6. Corrective actions, in sequence (no new infrastructure; each needs its own go)

| # | Action | Gap | Size | Decision needed |
|---|---|---|---|---|
| 1 | **Wire the existing classifier into the operating instructions:** one pointer line in `.claude/CLAUDE.md` under EP-01/EP-03 ("before planning a change: `npm run engineering-path:classify -- <intended paths>`; record the tier in the plan; R2+ needs an EP-01 plan; R3 needs human approval"), plus a **Risk tier** line in the plan template. This is **level 1 of "mandatory"**: the agent is told. | OG-1 | documentation only | **yes:** `.claude/CLAUDE.md` is under the methodology freeze; this is an exposed deficiency, so the Principal decides |
| 2 | **Make the edit-time reminders per session** instead of per day (marker keyed by session id). | OG-3 | small, test-first | yes |
| 3 | **Replace the 936 KB injection with a short pointer page** (what to read first, where decisions live). | OG-2 | small | yes |
| 4 | **Level 2 of "mandatory", only after 1–3 show use:** an advisory Python check at commit time that warns when a commit changes `app/**` and no plan names its tier. It uses the existing classifier; it does not block. | OG-1 | small, test-first, Python | yes, later |
| 5 | EKS-74 (LCOM4 availability), then the observer fix (OG-7), on evidence of need. | OG-5, OG-7 | small each | yes, later |
| — | Roles / workflow engine: **decision only** (Q1–Q2 of the 14:25 report). Do not connect them to product work without evidence. | OG-4 | — | yes |

**Why this order:** OG-1 is the cheapest change with the largest effect. Without it, every other correction improves a mechanism nobody uses.

## 7. What this does not establish

- That wiring the classifier into the instructions will make agents use it well; that needs observation after action 1.
- Anything about other repositories or model families.

## 8. Next step (the Principal's decision)

**Approve corrective action 1** (one pointer line in `.claude/CLAUDE.md`, and a Risk tier line in the EP-01 plan template), as a documentation-only change under an explicit exception to the methodology freeze. Then observe the next two product changes: was the classifier run, and was the tier recorded and respected?

## Traceability

Transcripts: 39 sessions since 2026-11-01 (parsed read-only; counts in §2). Operating instructions: `CLAUDE.md`, `.claude/CLAUDE.md`. Plans: `docs/plans/2026112*.md` (8). Hook scripts: `.claude/scripts/ddd-principles-reminder.sh`, `discipline-gate-reminder.sh`. Earlier reports: 13:50, 14:25, 14:50, EKS-73 runs. Fix: `58c5502cd` (EKS-75).
