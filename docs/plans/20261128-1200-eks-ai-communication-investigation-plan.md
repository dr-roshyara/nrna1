# EKS ↔ AI communication: investigation plan (EKS-102)

| Field | Value |
|---|---|
| **Status** | **APPROVED** (Principal Review — EKS-102 Revision 2, 2026-11-28; §9). *Superseded:* CANDIDATE, REVISION 2. Revision 2 (2026-11-28) re-scopes to the Principal's "EKS–AI Knowledge Communication Investigation", with the PublicDigit developer's experience as primary evidence (§0) |
| **Story** | `docs/knowledgeos/backlog/EKS-102-eks-ai-communication-investigation.md` |
| **Risk tier** | read-only investigation and documents → R0 |
| **Baseline** | HEAD `f76f7e99f` |

Engineering briefing: skipped — not a product change (a read-only EKS investigation)

## 0. Revision 2: the developer's evidence and the refined question

**The refined objective (the Principal, accepted):** determine whether the current package-dependent briefing is sufficient for real PublicDigit development, or whether EKS lacks an effective, governed knowledge interaction and retrieval capability. **Investigation only.**

**Primary evidence, verified at HEAD `1daac8caa`** (`briefing.jsonl` and the plans' `Engineering briefing:` lines):

| When (UTC) | Work | Outcome | Precise cause [VERIFIED] |
|---|---|---|---|
| 11-27 21:46, 21:54 | S-4 (Membership) gate and design | **briefing** (pilot) | the only context with a package |
| 11-28 07:17 | GB-4 (Governance), cited by two plans | **refused `MISSING_PACKAGE`** | `app/Contexts/Governance` **is** in the schema, but no package covers it |
| 11-28 (plan 1103) | Forum R1 decision gate (Deliberation) | **skipped** | decision-only work: a **correct skip under A′**, not a failure. "No package covers Deliberation" is also stated |
| 11-28 10:09 | S-3 (Organisation) | **refused `UNRESOLVED_PATH`** | **not a package problem:** the product schema `docs/knowledge/schema/bounded-contexts.yaml` has **no context for `app/Contexts/Organisation`**. 15 folders exist under `app/Contexts/`; **Identity, Organisation, Platform and ReferenceGeography** have no `code_path` |

**Diagnosis [INFERRED]:** of four product attempts since activation, two delivered (Membership only) and two were dead ends. The two dead ends have **different causes**:
- a **knowledge-coverage** gap (no Governance package);
- a **routing** gap in the product's own context schema (Organisation unmapped).

The second is a **PKS input gap**, not an EKS design flaw. That distinction is exactly what this investigation must make for every case.

**The developer's written report** (the Principal's source) is **not in the repository**. The investigation asks the Principal for its text, or locates it read-only in the session transcripts (Q-2).

**Additional disagreements and cautions:**

| # | Point | Position |
|---|---|---|
| C-6 | **"Why a package, when the knowledge exists in the repository?" has a recorded answer** | S2/DEC-1 introduced packages because the decision record is a **484 KB log with no structured status or supersession** (G-2), with an unresolved authority conflict (K-1). A raw retrieval would hand agents proposed, superseded or provisional rows without telling them apart. The investigation must test that reason against the evidence; it must not assume packages are unnecessary, nor that they are required |
| C-7 | **Not every refusal is the same failure** | Each case is classified as: knowledge coverage / routing (product schema) / retrieval / communication / correct skip. The Organisation case suggests some fixes are **product data (PKS)**, not EKS architecture |
| C-8 | **A mandatory step that is usually a dead end costs trust** | A′ makes the attempt mandatory at L1. If most product contexts refuse, agents learn to treat it as ritual. The investigation reports this cost. **Any change to A′ is a separate Principal decision** |
| C-9 | **Do not answer missing packages with more packages** (the Principal) | Agreed. The options compared include (a) packages per context, (b) governed retrieval over the existing records with provenance and status caveats, (c) a hybrid where packages are curated views and retrieval is the default door, (d) product-schema fixes only. Each is judged on the real cases |

**Revised questions** (in addition to Q-1 … Q-10 in §2):
- **Q-11:** for each observed case, which knowledge did the developer actually use, where did it come from, and could EKS have served it with provenance?
- **Q-12:** is package-dependent delivery a **deliberate requirement** (S2, DEC-1, EKS-80), and what risk does it control?
- **Q-13:** what is the **minimum communication contract** that would have turned GB-4 and S-3 into useful answers without weakening authority and provenance?
- **Q-14:** which gaps are **PKS data** (schema, packages) and which are **EKS capability**?

**Constraints (the Principal):**
- no implementation, methodology change, hook or configuration change;
- no package creation and no EKS-99 expansion;
- no architecture decision without Principal approval;
- repository evidence plus the developer's actual experience.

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

## 7. Open questions: resolved by the Principal (2026-11-28)
- **Q-1 (EKS-100 amendment):** applied at `1daac8caa` (E-12, P-6: EKS-100 plan §12; observation document §2). Remains approved; **no further expansion of EKS-100.**
- **Q-2 (transcripts):** **approved, read-only**, limited to EKS–AI communication evidence. Engineering counts and short relevant excerpts only. No unrelated personal or conversation content. Transcripts are not modified, and their content is not used to change authority, methodology or decisions.
- **Q-3 (order):** **EKS-102 first, then EKS-101. Not in parallel.** (This supersedes the earlier proposals "EKS-101 first" and "or both in parallel".)
- **Q-4 (developer's report):** locate it in the approved transcripts. **If it cannot be verified, mark it unavailable; never reconstruct it.**

## 8. Next actions
T-1 … T-5, then stop for the Principal's decision. EKS-101 follows afterwards.

## 9. Principal decision (2026-11-28, Principal Review — EKS-102 Revision 2: APPROVED)

**Scope:** a read-only investigation. Start from EKS-76 and the real PublicDigit cases. Distinguish coverage, delivery, routing, retrieval and communication problems. Examine the package model's rationale.

**Alternatives to compare, not predetermined:**
- **A:** more packages;
- **B:** governed retrieval;
- **C:** hybrid;
- **D:** PKS data corrections;
- **E:** better use of existing mechanisms.

**Questions to answer:**
- what EKS knows;
- what the AI can ask;
- what EKS can answer;
- where the AI receives knowledge today;
- what the communication contract lacks;
- the smallest justified change.

**"No new capability is needed" is a legitimate conclusion.**

**Not authorised:**
- implementation;
- a new CLI, API, MCP interface, script, hook or dashboard;
- configuration or CLAUDE.md changes;
- methodology changes, package creation, EKS-99 expansion;
- changes to decisions or authority, architecture ratification.

**Deliverables:**
- the report, separating verified facts, inferences, hypotheses and recommendations;
- an independent read-only review;
- documentation updates;
- **stop** at the Principal.

## Traceability
- EKS-102.
- Builds on EKS-76 (`20261127-1610-eks-operational-gap-investigation.md`), EKS-01, EKS-85, EKS-97, EKS-99, EKS-100.
- The Principal's assessment of 2026-11-28 (communication).
