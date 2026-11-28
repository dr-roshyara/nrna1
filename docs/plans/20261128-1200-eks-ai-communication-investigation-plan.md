# EKS ↔ AI communication: investigation plan (EKS-102)

| Field | Value |
|---|---|
| **Status** | **CANDIDATE: awaiting the Principal's review** |
| **Story** | `docs/knowledgeos/backlog/EKS-102-eks-ai-communication-investigation.md` |
| **Risk tier** | read-only investigation and documents → R0 |
| **Baseline** | HEAD `f76f7e99f` |

Engineering briefing: skipped — not a product change (a read-only EKS investigation)

## 1. Senior DDD Architect review of the assessment

**Agreement:**
- "Knowledge without communication is passive knowledge" is consistent with the evidence already on record. EKS-76's root cause is "none is connected to the moment an agent decides". OG-6 is "no feedback loop in use".
- The split into **knowledge, delivery and communication problems** is the right diagnostic. They need different remedies.
- **Investigate before building** fits the freeze (R-37/R-38).

**Disagreements and cautions (stated first):**

| # | Point | Position |
|---|---|---|
| C-1 | **Part of this was investigated on 2026-11-27 (EKS-76)** | The investigation **starts from EKS-76's evidence** and re-measures only what changed since: A′, the briefing CLI and the reminder hook, all activated after EKS-76. It does not repeat the 39-transcript study |
| C-2 | **"EKS stops the agent where authority is missing" and "conflict → stop the activity" are L3 enforcement** | Not authorised (EKS-62 … 64 blocked). The investigation may describe them as targets, never recommend them as the next step |
| C-3 | **"Decision warnings: a proposed implementation contradicts an accepted decision" needs semantic judgement** | A deterministic EKS can **retrieve** decisions with provenance; it cannot **adjudicate** whether code contradicts them without becoming a de facto authority (the EKS-99 PD-1 principle). The investigation must keep **retrieval, proposal and decision** apart (the Principal's question 9) |
| C-4 | **The feedback channel must not write authority** | AI-reported discoveries enter as evidence or `generated` (EKP §7), never as changed decisions. Existing landing places to check first: backlog items, observation streams, the decision record (Principal-recorded) |
| C-5 | **Some EKS-100 communication observations are not observable from the repository** | Whether the agent "searched manually" or "tried to ask EKS" lives in session transcripts, not in git. §3 makes them a source-limited column and a Principal column, never AI inference |

## 2. The questions (the Principal's ten), with the evidence planned for each

| # | Question | Evidence |
|---|---|---|
| 1 | How does Claude Code interact with EKS today? | the `.claude/settings.json` hooks (16 entries; listed at baseline); both CLAUDE.md files; `package.json` EKS scripts; skills and agents under `.claude/` |
| 2 | Mechanisms beyond the briefing? | the classifier CLI; the principles registry; knowledge-lint/graph; session bootstrap; observation streams; role skills; the workflow engine (EKS-76 §2 as baseline) |
| 3 | Can the agent query EKS dynamically during a commission? | the CLIs' input/output contracts. Is any query-shaped command available (by decision id, by context, by path)? |
| 4 | Can it retrieve authoritative decisions without searching manually? | the briefing's `--ref` and `--context`; their coverage (packages); measured on the plans since activation |
| 5 | Can EKS answer contextual questions? | the same; refusal reasons as answers (`MISSING_PACKAGE`, `UNRESOLVED_PATH` …) |
| 6 | Can the AI report missing knowledge or uncertainty to EKS? | where such reports land today: backlog items, plans' open questions, `outcomes.jsonl`, decision-record rows; counts since 2026-11-01 |
| 7 | Is there a defined communication contract? | the briefing JSON schema `eks.briefing.observation/v2`; the S2 consumer contract §2.4; the A′ plan line; the hook JSON |
| 8 | CLI / API / MCP available or partial? | `.mcp.json` (**absent at baseline**); CLIs; hook outputs |
| 9 | Trust boundaries: retrieval vs proposal vs authorised decision? | the S2 §2.4 consumer contract; the EKP lifecycle; the EKS-99 PD-1/PD-10 analysis; L1/L2/L3 |
| 10 | The smallest missing capability that would improve an actual PublicDigit commission? | derived from 1–9 **and** from transcript evidence of real commissions since activation: when agents needed knowledge, where they looked, and what they missed |

**Transcript evidence:** the user's local Claude Code session transcripts for this project, read-only, as EKS-76 did. Only counts and short, non-personal excerpts of engineering content are quoted. No personal data appears in the report.

## 3. Amendment to EKS-100 (the Principal's §4: "add a small observation, not infrastructure")

Two columns are added, both within the approved rules (sourced or Principal-only):

| # | Column | Source | Note |
|---|---|---|---|
| **E-12** | **Communication**, recorded per sub-item as yes / no / not available, each with its source:<br>(a) relevant EKS knowledge received (from E-3/E-5);<br>(b) knowledge needed but unavailable (from E-10);<br>(c) a query mechanism existed for the need (from the EKS-102 inventory);<br>(d) the agent queried or attempted retrieval through an EKS command (from `briefing.jsonl` and the plan; **classifier calls are not logged → "not available"**);<br>(e) the answer was traceable to sources (from the briefing's provenance);<br>(f) the agent searched the records by hand instead (**only if the plan or review states it; otherwise "not available"**);<br>(g) unresolved communication caused interruption, rework or escalation (from E-9/E-10) | evidence | no inference: a missing source is "not available" |
| **P-6** | Principal: did the agent come back to you with a question EKS could have answered? (yes / no; note) | the Principal | never filled by the AI |

**Diagnostic use in the EKS-100 report:** each E-10/E-12 need is classified as a **knowledge**, **delivery** or **communication** problem, with the evidence that supports the classification.

## 4. Deliverables and method
1. **Investigation report:** `docs/eks/architecture/brainstorming/20261128-HHMM-eks-ai-communication-investigation.md`. Placement follows the EKS proposal convention; `doc-placement` exit 2. Contents:
   - an inventory table, mechanism × the five loop functions (delivery / request / resolution / feedback / governed evolution), each cell evidence-labelled;
   - answers to Q-1 … Q-10;
   - gaps classified as knowledge / delivery / communication;
   - the smallest justified change (or "none"), with its R-37 evidence and what it is **not**;
   - limits.
2. **Independent read-only review**, recorded verbatim.
3. **Read-only throughout:** no hook, settings, CLI or script change. `git status` is checked after every probe.

## 5. Task checklist (after approval)
- [x] T-0 Amend EKS-100 (§3): plan §11 and the observation document's column table; commit (done with this plan).
- [ ] T-1 Inventory (Q-1, Q-2, Q-7, Q-8); commit with the report draft.
- [ ] T-2 Capability probes (Q-3 … Q-6, Q-9): run the existing CLIs read-only against real questions taken from recent plans.
- [ ] T-3 Transcript evidence since activation (Q-10).
- [ ] T-4 Report; commit.
- [ ] T-5 Independent review, recorded verbatim; commit; stop.

## 6. Risks
| Risk | Mitigation |
|---|---|
| Re-doing EKS-76 | start from its tables; re-measure only what changed |
| Recommending a new interface out of enthusiasm | R-37: name the commission it would have improved, with evidence; "none" is an acceptable answer |
| Personal data in transcript excerpts | counts and engineering excerpts only; no names or e-mails |
| Probes writing observation records | the briefing CLI appends to its observation file: probes use a scratch `--observations` path outside the repository |

## 7. Open questions (Principal)
- ~~Q-1~~ **Applied:** the EKS-100 amendment (E-12, P-6) follows the recommendation the Principal accepted ("add a small observation … to EKS-100"), committed with this plan. The Principal may still adjust the wording.
- **Q-2:** approve read-only use of local session transcripts as evidence (as in EKS-76)?
- **Q-3:** order of work. EKS-101 (LCOM4 decision) and EKS-102 are both awaiting plan review. Proposed: EKS-101 first (a decision the Principal has already authorised and the named gap), then EKS-102.

## 8. Next actions
The Principal reviews this plan (and EKS-101's). On approval: T-0 … T-5.

## Traceability
- EKS-102.
- Builds on EKS-76 (`20261127-1610-eks-operational-gap-investigation.md`), EKS-01, EKS-85, EKS-97, EKS-99, EKS-100.
- The Principal's assessment of 2026-11-28 (communication).
