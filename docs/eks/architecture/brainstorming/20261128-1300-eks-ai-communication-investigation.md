# EKS–AI knowledge communication: investigation report (EKS-102)

| Field | Value |
|---|---|
| **Status** | **INVESTIGATION REPORT · NOT A DECISION.** Read-only; nothing was built or changed. Approved scope: Principal Review — EKS-102 Revision 2 (2026-11-28) |
| **Story / plan** | `docs/knowledgeos/backlog/EKS-102-eks-ai-communication-investigation.md` · `docs/plans/20261128-1200-eks-ai-communication-investigation-plan.md` |
| **Prepared by** | Claude Code (Opus 5.5), the EKS session. **Not independent** of EKS |
| **Placement** | EKS proposal convention; `doc-placement` exit 2 (PENDING) |
| **Labels** | **[V]** verified (source given) · **[I]** inference · **[H]** hypothesis · **[R]** recommendation (for the Principal) |
| **Baseline** | HEAD `b43fa9c1c`. Transcript window 2026-11-27T21:43Z (A′ activation) → 2026-11-28 ~11:20Z |

## 1. Answer in one paragraph

**[V]** In real PublicDigit work since activation, the agent made four briefing attempts and wrote one skip:
- two Membership briefings succeeded;
- GB-4 was refused (no Governance package);
- S-3 was refused (the product's context schema has no Organisation);
- the Forum gate was a correct skip.

**[V]** The knowledge that drove the work came from **five discovery subagents** (141 tool calls), the decision record, plans and code.

**[V]** The agent asked the Principal **no** question that a knowledge system could have answered. Every lookup went to subagents.

**[V]** EKS's only query option, the briefing's `--ref`, answers only for the **16 of 444** decisions held in the one package. D-388 (Membership) and D-405 (Governance) are refused.

**[I]** EKS is therefore not the channel through which the agent gets architectural knowledge; subagent search is. This is mainly a **coverage and retrieval** problem. Two parts are not EKS design problems at all: a **routing data** gap (PKS), and a **mandatory step that is usually a dead end**.

**[R]** The evidence justifies two small corrections now and **no new EKS capability yet**. Governed retrieval (option B) is the leading candidate. It should be decided on EKS-100 evidence, with the threshold set in §8.

## 2. Evidence

### 2.1 What happened, from the transcripts [V]
Product session `1956815c` is the only session with product work in the window. Extraction was done by a read-only subagent, with boundaries as approved.

| # | Time (Z) | Task | Briefing | What followed |
|---|---|---|---|---|
| 1 | 11-27 21:46:56 | FWJ-DA Membership gate | **ok** `a367257c…` (16 critical items, K-1, 6 gaps) | the agent grepped the briefing's headings, conflicts and gaps, then wrote the plan 52 s later; **no read of the cited source lines is visible** in between |
| 2 | 11-27 21:54:21 | S-4 tactical design | **ok** `0aa6f90f…` | wrote the plan 55 s later. The plan says D-75, D-162, D-177, D-210 and D-331 were "read at source"; the transcript cannot confirm this, because the briefing's extracts could have served |
| 3 | 11-28 07:17:52 | next-step gate → GB-4 | **refused `MISSING_PACKAGE`** `7b0bfc6f…` | refusal recorded in two plans; **no new briefing when GB-4's paths changed** (07:38, 09:15) |
| 4 | 11-28 10:04 | Forum R1 decision gate | skipped (decision-only; no Deliberation package) | correct under A′ |
| 5 | 11-28 10:09:00 | S-3 (Organisation) | **refused `UNRESOLVED_PATH`** `4a871d5c…` | run while answering the Principal's question "are you getting help from eks?" |

**Discovery subagents (the de facto retrieval channel):**

| Time | Purpose (subagent description) | Tool calls | Decision-record accesses |
|---|---|---|---|
| 21:44 | "Membership dependency facts" | 22 | 6 |
| 21:51 | "S-4 tactical design facts" | 25 | 5 |
| 07:35 | "GB-4 design facts (Governance)" | 24 | 3 |
| 09:57 | "Inventory existing Forum decisions" | 35 | 12 |
| 10:00 | "Inventory S-3 person record basis" | 35 | 6 |

**Questions to the Principal:** 11 in the window. **0** of them were knowledge lookups; all were approvals, ordering or the Principal's own decisions.

**Reminder hook:** fired twice (07:18, 07:39). It was **confirmatory only**: the plans already reported the refusal.

**Classifier:** run 6 times, R2 each time. **An instruction-carried EKS step that gives an answer is used routinely** (compare EKS-76 OG-1, now closed).

### 2.2 The developer's report: located, and incomplete [V]
- **Found:** session `1956815c`, 2026-11-28T10:09:10Z, answering "are you getting help from eks? if yes how?". Excerpt: "Mostly no. EKS has given me no real input this session. Its only use has been the required `Engineering briefing:` line in plans, and every attempt was refused or skipped."
- **The discrepancy:** the same session obtained two ok briefings (S-4). The report counts "two inventory agents"; five ran.
- **[I] Probable cause:** the 09:02 context summary kept the GB-4 refusal but not the S-4 briefings. The transcript cannot prove this.
- **[I] Consequence for method:** an agent's self-report about EKS use is **not reliable evidence**. EKS-100's rule (evidence columns from records, never from self-report) is confirmed.

### 2.3 Capability probes (read-only; scratch observation file) [V]
| Probe | Result |
|---|---|
| `--ref D-388` (Membership; misapplied in the S-4 plan, review finding S4-2) | **refused `UNRESOLVED_REFERENCE`:** "held by no package" |
| `--ref D-405` (Governance; cited in GB-4's review) | refused `UNRESOLVED_REFERENCE` |
| `--context governance` | refused `MISSING_PACKAGE` |
| `--path app/Contexts/Organisation/…` without a package | refused `UNRESOLVED_PATH` |

### 2.4 Structure of the knowledge itself [V]
- **Decision record:** 444 rows (D-1 … D-444), a uniform table form (`| D-n | text | basis |`), and 1 682 references between rows.
  - 78 rows use amend, supersede, replace, withdraw or revoke wording; 26 say DEFERRED.
  - **No status column** (G-2). The record header reads "PROPOSED … Not accepted, not ratified" (K-1).
- **Context schema** (`bounded-contexts.yaml`): 15 folders under `app/Contexts/`. **Identity, Organisation, Platform and ReferenceGeography have no `code_path`**, so they are unroutable whatever the package supply.
- **Packages:** 1 (Membership pilot; 16 decisions; non-authoritative; 16 record commits behind).
- **Reusable parts noticed (not proposed):** `scripts/lib/EngineeringKnowledge/Capabilities/ReferenceIntegrity` already reads markdown table rows behind a port. It is PHP, and EKS development is Python.

## 3. The five-function loop, assessed

| Function | What exists | Works for real work? | Problem class |
|---|---|---|---|
| **1 EKS → AI: delivery** | the briefing (A′; L1), CLAUDE.md, the classifier, edit-time reminders | **Membership only** (1 of 15 context folders; 16 of 444 decisions) | **coverage** |
| **2 AI → EKS: request** | `--ref`, `--context`, `--path`, all limited to package contents; no general decision lookup | no: lookups go to subagents and grep | **retrieval** |
| **3 EKS → AI: resolution** | honest refusals with reason and candidate contexts (fail closed) | partly: they tell the agent EKS does not know, but **not where the knowledge lives** | **communication** |
| **4 AI → EKS: feedback** | none in EKS. Agents write open questions into plans and the PBDIGIT backlog; the Principal records decisions | outside EKS (EKS-76 OG-6 persists) | **communication** (by design, see C-4) |
| **5 governed evolution** | Principal-recorded decision rows; reviews | yes, but outside EKS | — |

## 4. Classification of every observed case [V/I]

| Case | Class | Why |
|---|---|---|
| S-4 briefings | delivery **worked**; application **unverifiable** (L1) | used and cited; source reading not observable |
| D-388 misapplied in S-4 (review S4-2, confirmed D-440 (1)) | **retrieval/coverage** [I] | D-388 is not in the package and not retrievable through EKS. **[H]** A retrieval would not by itself have prevented a misreading |
| GB-4 `MISSING_PACKAGE` | **coverage** | Governance is routable but has no package |
| S-3 `UNRESOLVED_PATH` | **routing: PKS data** | the schema lacks Organisation. Fixing it alone would turn the refusal into `MISSING_PACKAGE`: **more honest, no more knowledge** |
| Forum skip | correct skip | decision-only work |
| Repeated attempts producing nothing | **process cost** | A′ requires an attempt that, for 3 of 4 product contexts touched, can only refuse |

## 5. Why packages exist: the rationale tested (C-6)
**[V]** S2 and DEC-1 introduced packages because the record has no status or supersession column and contains an authority conflict (K-1). Raw text could therefore present an amended or deferred row as governing.

**[V]** The data confirms this risk: 78 rows amend or supersede others, and 26 say DEFERRED. Example: P3b-1 was authorised by D-425 and deferred by D-426.

**[I]** The rationale holds for **curation and criticality**. It does not argue against **lookup**, provided a lookup shows what the record says about the row: the record's header status, the row verbatim with provenance, and the later rows that cite it, with their amend/supersede wording **shown, not interpreted**.

## 6. Alternatives compared (on the evidence)

| Option | Addresses | Evidence for | Evidence against / cost | Verdict [I] |
|---|---|---|---|---|
| **A. More packages** | coverage, for curated critical sets | S-4 used its briefing | one package took revisions 1 … 3.5 and several reviews in a day, and was 16 commits stale within a day. Lookup is still limited to the curated set (the D-388 case). EKS-99 is HELD | **no** as the general answer; possibly later for high-traffic contexts |
| **B. Governed retrieval** (lookup by decision id or text over the designated record, verbatim with provenance, header status and citing rows; never interpreted) | retrieval, resolution | five discovery subagents (141 calls) mostly located decisions; the D-388 case; uniform row structure | a **new EKS capability** (R-37/R-38): **no measured benefit yet**. The agent got its knowledge anyway, with 0 lookup questions to the Principal. Status ambiguity remains for the agent to judge | **leading candidate; not yet justified.** Decide on EKS-100 evidence (§8) |
| **C. Hybrid** (B as the default door, packages as curated views) | all | combines A and B | largest scope | later, only if B proves useful |
| **D. PKS data corrections** (schema: Organisation, Identity, Platform, ReferenceGeography) | routing | the S-3 case; 4 of 15 folders unmapped | product schema change (Knowledge Manager); **no knowledge gained by itself** | **[R] yes:** small, needed under any option |
| **E. Existing mechanisms** (A′ wording; subagent discovery; EKS-100) | process cost, honesty | subagents work; 0 lookup questions; the classifier pattern shows that instructions which give answers are used | A′ forces an attempt that can only refuse in uncovered contexts | **[R] yes:** amend A′ so that a context without a package is recorded as a skip with its reason, without a ritual attempt |

## 7. Answers to the Principal's questions

| Question | Answer |
|---|---|
| What does EKS currently know? | the context schema (11 mapped contexts), the risk rules, the principles, and one package (16 Membership decisions). **Not** the decision record as such |
| What can the AI ask? | "brief me on these paths, this context or these 16 decision ids"; "classify these paths" |
| What can EKS answer? | Membership briefings; risk tiers; honest refusals. Nothing outside the package |
| Where does the AI get knowledge today? | the decision record, plans, baselines, guides and code, **through discovery subagents and grep** |
| What does the communication contract lack? | a lookup of governed records beyond packages; pointers on refusal ("knowledge for X lives in …"); a feedback landing in EKS (deliberately absent: C-4) |
| Smallest justified change? | **D + E** (§6). **No new EKS capability is justified yet** |
| Is a new capability necessary? | **Not shown.** B is plausible but unproven: the agent compensates with subagents at a cost we have not measured against B |

Ten earlier questions (plan §2), briefly:
1. Interaction: CLAUDE.md, 16 hooks, the npm CLIs.
2. Mechanisms beyond the briefing: the classifier (used), knowledge-lint and graph (not used in the window), session bootstrap (not used), role skills (EKS-76: unused).
3. Dynamic query: package-bound only.
4. Decision retrieval without manual search: no.
5. Contextual answers: refusals only.
6. Reporting gaps to EKS: no channel; gaps go to plans and the backlog.
7. Contract: the briefing schema, S2 §2.4, the A′ line, the hook JSON.
8. CLI/API/MCP: CLI only; **no `.mcp.json`**.
9. Trust: retrieval vs proposal vs decision is preserved today, because EKS only retrieves and refuses. Option B must keep it so.
10. Smallest capability: §6.

## 8. Recommendation and the decision threshold [R]
1. **D now:** a PKS schema correction so that every `app/Contexts/*` folder is routable (Knowledge Manager / Principal; a product data change; test-first if the schema has guards). It is honest routing, not knowledge.
2. **E now:** an A′ amendment for a separate Principal decision on the CLAUDE.md text: where no package covers the resolved context, record `Engineering briefing: skipped — no package for <context>` without a refused attempt. This keeps honesty and removes ritual. **The hook and the briefing stay as they are.**
3. **B, conditional:** decide after EKS-100 shows, over its cohort, **either**
   - (a) discovery subagents or manual searches **for decision lookup** in a majority of tasks (E-12 (f)), **or**
   - (b) **at least two** review-confirmed misreadings of decisions **outside** any package (E-8).

   If met, commission a B design (one Python EKS command; verbatim, provenance, header status, citing rows; no interpretation; no authority) as its own story.
4. **Not recommended:** more packages as the general answer; MCP or an API before B is justified; any "stop the agent" control (L3).
5. **EKS-101 next**, as the Principal ordered.

## 9. Limits
- Six product tasks in one session: a small, non-random sample.
- Counts are tool-input approximations; access is not use.
- Whether the agent read sources after an ok briefing is not observable.
- The S-3 plan was outside the window.
- The extraction was done by a subagent; this author checked its key facts against the briefing log and the plans.

## 10. Confirmation
Read-only. No implementation, interface, script, hook, configuration, CLAUDE.md, methodology, package, decision or authority change. Probes wrote only to a scratch observation file outside the repository. No transcript was modified. No personal data is included.

## Traceability
- EKS-102.
- Builds on EKS-76 (`20261127-1610-eks-operational-gap-investigation.md`), EKS-85, EKS-97, EKS-99 (HELD), EKS-100 (`acb3847f3`).
- Evidence: `briefing.jsonl`; plans `20261127-2247`, `20261127-2254`, `20261128-0818`, `20261128-0838`, `20261128-1103`; review S4-2 (`2026-11-27-pbdigit401-s4-independent-implementation-review.md`); transcript session `1956815c` (local, read-only).
