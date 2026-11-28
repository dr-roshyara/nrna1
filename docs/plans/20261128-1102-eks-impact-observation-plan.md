# EKS impact observation over ten PublicDigit tasks: plan (EKS-100)

| Field | Value |
|---|---|
| **Status** | **APPROVED WITH REFINEMENTS** (Principal Review — EKS-100, 2026-11-28; §11). *Superseded:* CANDIDATE: awaiting the Principal's review |
| **Story** | `docs/knowledgeos/backlog/EKS-100-eks-impact-observation-ten-publicdigit-tasks.md` |
| **Source** | the Principal's assessment "EKS: Where we stand today …" (2026-11-28), recommendations accepted |
| **Risk tier** | `npm run engineering-path:classify` on the intended paths (the story; the observation document) → **R0**, documentation only. This plan exists because the Principal asked for plan review |
| **Engineering briefing** | see the line below |
| **Baseline** | HEAD `efa39dc81` |

Engineering briefing: skipped — not a product change (documentation and evaluation only; no `app/` path)

## 1. Objective
Find out, from real PublicDigit delivery, whether EKS reduces:
- the Principal's preparation and correction work;
- architectural rework;
- late discoveries.

Use a table, not infrastructure.

## 2. Senior DDD Architect review of the assessment

**Agreement:**
- EKS is more mature as a methodology and governance framework than as an automated platform.
- Its delivery impact is unmeasured.
- Expansion should stop until PublicDigit delivery shows a need.
- EKS stories are not a success measure.

This also matches the freeze already in force (`.claude/CLAUDE.md` "THE METHODOLOGY IS FROZEN"; R-37, R-38).

**Disagreements and corrections (stated first):**

| # | Point | Position |
|---|---|---|
| A-1 | **The LCOM4 gap should not be parked by the freeze** | The freeze admits investment "where a demonstrated gap exists". The Principal has named one repeatedly: LCOM4 exists in three implementations, but no agent receives the measurement. The cheapest next step is a **decision, not code**: the canonical LCOM4 decision **D-S3-4**. EKS-86 (delivery in the briefing) also depends on EKS-84, which is not authorised. **Recommendation:** commission D-S3-4 now as the one exception. Meanwhile, the observation records each time a task needed a measurement it could not get (column E-10) |
| A-2 | **The ten-task design cannot show causation** | It has no control arm, tasks differ in difficulty, the learning curve confounds it, and n = 10. The report will be **descriptive only**. "Is EKS making development faster?" needs the controlled EKS-87. A retrospective baseline (§4.3) gives a weak before/after comparison for the evidence columns only |
| A-3 | **The AI must not measure its own usefulness** | Time saved, interventions and "would I have had to explain this" are the Principal's judgements. The EKS session fills only evidence-sourced columns, never estimates. A Principal column left empty stays empty |
| A-4 | **"Make it mandatory" vs "no more enforcement without evidence"** | The two are reconciled by sequence: this observation produces the evidence that L2 (EKS-62 … 64) would need. Nothing is made mandatory now |
| A-5 | **EKS-99 still needs a Principal act** | The observation does not replace it. Recommendation: decide on the revision-3 review's §6 draft (option (a)), then authorise only the slices a real task needs. Task rows will show whether `MISSING_PACKAGE` actually hurt (E-4) |

## 3. Scope
**In scope:**
- one observation document;
- one baseline section;
- one report after task 10.

**Out of scope:**
- code, hooks, CLAUDE.md, npm scripts, settings;
- new JSONL streams or dashboards;
- changes to how PublicDigit commissions run;
- EKS-87, EKS-99 slices, D-S3-4 (separate acts).

## 4. Design

### 4.1 Which tasks
The **next 10 PublicDigit commissions that reach acceptance**, a decision-record row "ACCEPTED for development and test". Docs-only gates are excluded.
- **Not hand-picked:** they are taken in order, so the sample is not selected after the fact.
- Each row names its story (PBDIGIT-nn) and acceptance row (D-nnn).

### 4.2 Columns

**Evidence columns** (filled by the EKS session; every value carries its source):

| # | Column | Source |
|---|---|---|
| E-1 | Story, context, acceptance row, commit range | decision record; git |
| E-2 | Risk tier recorded in the plan | the plan |
| E-3 | Briefing: id and outcome (prepared / refused + reason / skipped + reason) | plan line; `briefing.jsonl` |
| E-4 | Briefing **refused for lack of a package** (yes/no) | `briefing.jsonl` |
| E-5 | Plan cites briefing items or their sources (count; examples) | plan text |
| E-6 | Plan revisions before approval (count) and why | plan history; git |
| E-7 | Independent review verdict; findings by severity | review record |
| E-8 | Review findings that are **architecture misunderstandings** (contradicting an existing decision or boundary) | review record, classified with the quoted finding |
| E-9 | Review-fix commits; late discoveries (a design change after plan approval) | git; decision rows |
| E-10 | **Needed but unavailable EKS capability** (e.g. LCOM4, a missing package), only when the record shows the need | plan/review text |
| E-11 | Calendar time from plan commit to acceptance row | git timestamps (wall clock; confounded; reported, not interpreted) |

**Principal columns** (only the Principal writes these; never inferred):

| # | Column |
|---|---|
| P-1 | Preparation effort before the agent could start (minutes, rough) |
| P-2 | Interventions: redirect / correct / restart (counts) |
| P-3 | Verification effort (minutes, rough) |
| P-4 | Did the briefing or EKS records tell the agent something you would otherwise have had to explain? (yes / no / n.a.) |
| P-5 | Free note |

### 4.3 Baseline
The same E-columns (excluding E-3 … E-5, which did not exist) for the **last 10 accepted PublicDigit commissions before `a589db3f8`**, taken in order. Evidence only; no Principal columns, because they cannot be reconstructed honestly.

### 4.4 Recording rhythm
- The EKS session adds a row when asked ("record task N"), or in batches.
- The Principal fills the P-columns at acceptance, which should take a few minutes.
- **Nothing is added to any agent's commission or to CLAUDE.md.**

### 4.5 Report (after task 10)
- Medians and counts per column.
- Baseline vs observed for E-6 … E-9 and E-11.
- Examples where the briefing visibly shaped a plan, or failed to.
- E-10 demand list.
- Limitations (A-2, A-3).
- Recommendations for the Principal: invest / hold / stop, per EKS capability, each tied to a row.

## 5. Placement
- `php scripts/doc-placement.php --scope=cross-product --maturity=research` → **exit 2 (PENDING, ADR:OQ-2)**.
- **Proposed:** `docs/eks/evaluation/20261128-eks-impact-observation.md`, beside the existing `docs/eks/` convention. **The Principal confirms or names another location** (open question Q-3).

## 6. Task checklist (after approval)
- [x] T-1 Create the observation document: columns, method, limitations, empty rows 1–10 (`072fdbdf4`).
- [x] T-2 Baseline: the 10 pre-activation entries; E-columns filled with sources; transition rows S-4 and GB-4 with E-12 (2026-11-28).
- [x] T-3 Commit (EKS-100).
- [ ] T-4 … T-13 One row per accepted task (commit per batch).
- [ ] T-14 Report; mark EKS-100 DONE; Principal decision on EKS investments.

## 7. Progress
- 2026-11-28: plan and story written; reviewed.
- 2026-11-28: **approved with refinements (§11).** T-1 in progress.

## 8. Risks
| Risk | Mitigation |
|---|---|
| The table becomes overhead | the stop condition; the P-columns are optional |
| Self-serving interpretation by the AI | evidence-only E-columns; Principal-only P-columns; null results reported |
| Small, non-random sample | stated; no causal claim |
| Baseline tasks differ in kind | reported per task; no adjustment invented |
| Classification of E-8 is judgement | each classification quotes the finding; the Principal can overrule |

## 9. Open questions (Principal)
- **Q-1:** approve the column set as is, or drop or add columns?
- **Q-2:** include the retrospective baseline (§4.3)?
- **Q-3:** the location (§5)?
- **Q-4:** commission D-S3-4 (canonical LCOM4) now, as the one exception to the freeze (A-1)?
- **Q-5:** decide EKS-99 on the revision-3 review's §6 draft now, or hold it until rows show a need (A-5)?

## 10. Next actions
The Principal reviews this plan. On approval: T-1 … T-3.

## Traceability
- EKS-100.
- Related: EKS-87 (controlled evaluation, not authorised); EKS-99 (Q1); EKS-86, EKS-84 (LCOM4 delivery); D-S3-4.
- The Principal's assessment of 2026-11-28.

## 11. Principal decision (2026-11-28, "Principal Review — EKS-100", verbatim in substance)

| Q | Decision |
|---|---|
| **Q-1 Columns** | **Approved**, unchanged in number. **E-8:** each classification records (a) the exact review finding, (b) the specific existing decision, requirement or boundary allegedly contradicted, (c) the evidence reference, (d) confirmed or disputed. **E-10:** records the need, the stage, the missing source or capability, its consequence (delay / intervention / rework / misunderstanding / none), and its kind (EKS / PublicDigit knowledge / implementation). **An E-10 entry is never automatically an EKS backlog item** |
| **Q-2 Baseline** | **Approved:** the last ten qualifying commissions before the activation boundary. Labelled a **historical descriptive baseline**: not a benchmark, no causal comparison |
| **Q-3 Placement** | **Approved:** `docs/eks/evaluation/20261128-eks-impact-observation.md` |
| **Cohort** | A task **enters** when a decision-record entry authorises its development and test. It **stays open** until final acceptance, cancellation or explicit termination. **Difficult, delayed or unsuccessful tasks are never silently excluded** |
| **Q-4 D-S3-4** | **Authorised as a separate, narrowly scoped decision commission** (canonical LCOM4). It is the one bounded exception to the expansion freeze. It does **not** authorise EKS-84, EKS-86, implementation, methodology changes or other EKS expansion |
| **Q-5 EKS-99** | **Held:** no ratification and no implementation pending operational evidence. If a material need emerges earlier, present the evidence and request a separate Principal decision |
| **Scope** | No new scripts, hooks, dashboards, configuration, enforcement or methodology change. Evidence columns sourced; Principal columns never inferred; negative, null and incomplete results reported honestly. **PublicDigit delivery is the objective; EKS supports it** |

**Author's interpretation of the cohort rule (recorded, the Principal may correct it):** in the decision record, entry is a row that says a slice is **AUTHORISED** (or gives an explicit implementation GO), and final acceptance is a row "**ACCEPTED for development and test**".
- Where one row authorises several slices, each slice is a task.
- Where no separate authorising row exists, the entry is recorded as "not a separate row", with the authority the acceptance row cites.
- **Transition tasks:** S-4 (D-439 → D-441) and GB-4 (D-443 → D-444) entered after the activation boundary but before this approval. They are recorded as evidence-only **transition rows**, outside both the ten and the baseline, so that they are not silently excluded.

## 12. Amendment (2026-11-28): communication observations
**Source:** the Principal's communication assessment, accepted: "add a small observation, not a new infrastructure feature, to EKS-100". Wording: EKS-102 plan §3.

- **E-12, Communication.** Sub-items (a) … (g), each yes / no / not available, with its source:
  - (a) relevant knowledge received;
  - (b) needed but unavailable;
  - (c) a query mechanism existed;
  - (d) the agent queried or attempted retrieval through an EKS command (classifier calls are not logged → "not available");
  - (e) the answer was traceable;
  - (f) a manual search **only if the plan or review states it**;
  - (g) impact.
- **P-6 (Principal only):** did the agent come back to you with a question EKS could have answered?
- **Report:** each need is classified as a **knowledge**, **delivery** or **communication** problem, with its evidence.
