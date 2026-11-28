# EKS–AI knowledge communication: investigation report (EKS-102)

| Field | Value |
|---|---|
| **Status** | **INVESTIGATION REPORT · REVISION 2.2 · reviewer verdict ACCEPT (second and final closure reviews); **EKS-102 CLOSED by the Principal, 2026-11-28** ("Authorise the CF-1 amendment, then close EKS-102") · NOT A DECISION.** Read-only; nothing was built or changed |
| **Revision history** | **2.2** (2026-11-28): second-closure-review nits CM-12 (status, structure count, E-4 wording) and CM-13 (attribution source). **2.1** (2026-11-28): closure-review fixes CL-6, CL-7, CL-11 (and the CL-10 wording), under the commission "EKS-102 Closure and Election Mapping Revision" (`20261128-1600-eks-102-closure-review.md`). **2** (2026-11-28): corrected against the independent review CR-1 … CR-17 (`20261128-1400-eks-102-independent-review.md`), under the Principal's commission "EKS-102 Closure and PKS Context-Map Proposal" (ACCEPT WITH CHANGES). **1:** `38b4f658b`, readable at that commit |
| **Principal disposition** | EKS-102 ACCEPT WITH CHANGES. The diagnosis is accepted subject to these corrections. No capability, no A′ change, no retrieval commission. Context-map correction: **proposal only** (`20261128-1500-pks-context-map-correction-proposal.md`) |
| **Prepared by** | Claude Code (Opus 5.5), the EKS session. **Not independent** of EKS |
| **Placement** | EKS proposal convention; `doc-placement` exit 2 (PENDING) |
| **Labels** | **[V]** verified (source given) · **[I]** inference · **[H]** hypothesis · **[P]** Principal judgement (stated by, or reserved for, the Principal; never established by the AI) · **[R]** recommendation |
| **Baseline** | HEAD `b43fa9c1c` (revision 1 measurements); revision-2 recounts at the same commit. Transcript window: 2026-11-27T21:43Z → 2026-11-28 ~10:20Z (CR-13: revision 1 said "~11:20Z", which is local time) |
| **Clocks (CR-16)** | Briefing times are the `generated_at` values in `briefing.jsonl`. The transcript tool-call times are about 1 s earlier |

## 0. Corrections in revision 2 (CR traceability)

| CR | Correction | § |
|---|---|---|
| CR-1 | **Five** unmapped `app/Contexts` folders, not four: **Election** too. Its taxonomy goes to the proposal | 2.4, 6 |
| CR-2, CR-3 | D-388 and D-405 were **cited** by the S-4 plan and misapplied. Reclassified as **interpretation/application** (D-388 also **authority/conflict** with D-439 T-4). **Not** used as retrieval evidence | 4, 6 |
| CR-4 | The governed-retrieval threshold is **removed**, with no replacement invented | 8 |
| CR-5 | The A′ change ("E") is **withdrawn**. The refusal mechanism and EKS-100 evidence stay intact | 6, 8 |
| CR-6 | Process cost restated: **one** required dead-end attempt (GB-4). S-3 was a probe during Q&A on a non-existent path | 2.1, 4 |
| CR-7 | "No question a knowledge system could have answered" relabelled **[P]**: for the Principal to judge | 2.1, 7 |
| CR-8 | Cross-row references: **about 1 120** (1 130 by the author's count, about 1 117 by the reviewer's; own id and PD-/GD-/TDD- substrings excluded), not 1 682 | 2.4 |
| CR-9 | The package lag is **19** commits and rows at `b43fa9c1c` (D-425 → D-444), not 16 | 2.4 |
| CR-10 | 444 numbered rows **plus 4 suffixed** (D-1a, D-1b, D-1c, D-84a). The table form is **not uniform**. "DEFERRED": 5 upper-case, 26 in any case | 2.4 |
| CR-11 | "78 rows amend/supersede" is a **wording count** **[I]**; S2 records a false positive from such scans. No harm was observed | 5 |
| CR-12 | Developer's report: only "every attempt was refused or skipped" is shown wrong. "Two inventory agents" matches the two described as inventories | 2.2 |
| CR-13 | Window end corrected | header |
| CR-14 | D is a **context-map decision**, not a data change, and is **not** needed for B | 6 |
| CR-15 | A's cost was a first-time cost. *(Its second half, "the D-388 omission is also a curation gap", is withdrawn under CL-6)* | 6 |
| CL-6, CL-7, CL-11 (closure review) | Revision 2.1: the curation claim withdrawn; [V]/[I]/[H] separated in §1; the taxonomy attribution corrected and "delivery/communication" replaced by category 2 | 1, 3, 4, 6 |
| CR-16 | Clock stated | header |
| CR-17 | "Instructions that give answers are used" relabelled [I]. The mandated briefing was invoked every time it was required | 2.1 |

## 1. Answer in one paragraph

**[V]** In product work since activation:
- the briefing was **delivered twice** (Membership, S-4);
- it was **refused once as a required step** (GB-4: no Governance package);
- it was **skipped once correctly** (Forum decision gate);
- it was **probed once during Q&A** (S-3, a non-existent Organisation path: the schema has no Organisation context).

**[V]** The agent's knowledge accesses went through **five discovery subagents** (141 tool calls), the decision record, plans and code. **[I]** These sources, rather than EKS, supplied the knowledge the work relied on. **[V]** EKS's only query option, `--ref`, answers only for the **16 of 444** decisions held in the one package.

**[I]** EKS is therefore **not the agent's primary knowledge channel**.

**[V]** The two errors the S-4 review confirmed (S4-1 D-405, S4-2 D-388) concerned decisions the plan **had cited**. **[I]** They are therefore **interpretation/application** failures (D-388 also authority/conflict). **[H]** No retrieval mechanism would by itself have prevented them.

**[R]** No new EKS capability. Keep A′ and EKS-100 unchanged. Prepare a **context-map correction proposal** (separate document; not applied). Governed retrieval stays a candidate **without** a threshold.

## 2. Evidence

### 2.1 What happened, from the transcripts [V unless marked]
Product session `1956815c` is the only session with product work in the window. Extraction was done by a read-only subagent, within the approved boundaries. Transcript facts are not independently re-verifiable by the reviewer; they are consistent with `briefing.jsonl`, the plans and the commits.

| # | Time (Z, `generated_at`) | Task | Briefing | Notes |
|---|---|---|---|---|
| 1 | 11-27 21:46:57 | FWJ-DA Membership gate | **ok** `a367257c…` | plan written 52 s later; no read of the cited source lines visible in between |
| 2 | 11-27 21:54:22 | S-4 tactical design | **ok** `0aa6f90f…` | the plan says five critical items were "read at source"; **not observable** (the extracts could have served) |
| 3 | 11-28 07:17:53 | next-step gate → GB-4 | **refused `MISSING_PACKAGE`** `7b0bfc6f…`: **the only required attempt that was a dead end** | the same id was reused in two plans; no new briefing when GB-4's paths changed |
| 4 | 11-28 10:04 | Forum R1 decision gate | skipped (decision-only): **correct under A′** | — |
| 5 | 11-28 10:09:01 | S-3 (Organisation) | **refused `UNRESOLVED_PATH`** `4a871d5c…`: **a probe during Q&A**, on `app/Contexts/Organisation/Application/PersonRecord.php`, **which does not exist**. The S-3 plan is outside the window | the refusal is still informative: the schema has no Organisation context (§2.4) |

**Discovery subagents:** five (22 + 25 + 24 + 35 + 35 = 141 calls). Described as "Membership dependency facts", "S-4 tactical design facts", "GB-4 design facts (Governance)", "Inventory existing Forum decisions" and "Inventory S-3 person record basis".

**Questions to the Principal:** 11 in the window. The extractor classified **none** as a knowledge lookup. **[P] Whether any could have been answered by a knowledge system is the Principal's judgement** (EKS-100 P-6), not a verified fact (CR-7).

**Reminder hook:** fired twice (07:18, 07:39). It was confirmatory: the plans already reported the refusal.

**Classifier:** run 6 times (R2). **[I]** Instruction-carried EKS steps are used. The mandated briefing was also invoked every time it was required (CR-17).

### 2.2 The developer's report [V]
- **Located:** session `1956815c`, 2026-11-28T10:09:10Z, in answer to "are you getting help from eks?". Excerpt: "Mostly no. EKS has given me no real input this session. Its only use has been the required `Engineering briefing:` line in plans, and every attempt was refused or skipped."
- **Shown wrong:** "every attempt was refused or skipped". The same session obtained two ok briefings (S-4) before a 09:02 context summary, which kept the GB-4 refusal but not the S-4 briefings **[I]**.
- **Not wrong (CR-12):** "the two read-only inventory agents" matches the two subagents described as inventories.
- **[I]** An agent's self-report about EKS use is not reliable evidence on its own. This confirms EKS-100's rule.

### 2.3 Capability probes (scratch observation file only) [V; reproduced by the reviewer]
| Probe | Result |
|---|---|
| `--ref D-388` / `--ref D-405` | refused `UNRESOLVED_REFERENCE`: "held by no package" (`domain/briefing.py:204` matches item ids only) |
| `--ref D-160` (in the package) | briefing |
| `--context governance` | refused `MISSING_PACKAGE` |
| Organisation, Identity, Election paths | refused `UNRESOLVED_PATH` |

### 2.4 Structure of the knowledge [V at `b43fa9c1c`]
- **Decision record:** 444 numbered rows (D-1 … D-444) **plus 4 suffixed** (D-1a, D-1b, D-1c, D-84a).
  - **The table form is not uniform:** §1 has 4 columns, and the third column's header varies (Capacity / date, Source, Provenance).
  - **About 1 120 cross-row references** (CR-8).
  - **No status column** (G-2). The header reads "PROPOSED … Not accepted, not ratified" (K-1).
- **Context schema** `docs/knowledge/schema/bounded-contexts.yaml`: unchanged since `faa8d61e2` (**2026-06-27**).
  - **15 folders** under `app/Contexts/`; **10** are mapped, and an 11th key maps the root `app/Domain/Election`.
  - **Five are unmapped:** **Identity, Organisation, Platform, ReferenceGeography, Election**. All five were created **after** the schema (Election 2026-07-08; the others 2026-11-12 … 11-19).
  - "Election" has **six** related structures (`app/Application/Election`, `app/Models/Election`, `app/Domain/Election`, `app/Contexts/Election`, `app/Contexts/Elections`, `app/Domain/Voting`). Analysed in the proposal, revision 3.
- **Packages:** 1 (Membership pilot; 16 decisions; non-authoritative; **19** record commits and rows behind at `b43fa9c1c`).
- **Reusable parts noticed (not proposed):** `scripts/lib/EngineeringKnowledge/Capabilities/ReferenceIntegrity` reads markdown table rows behind a port (PHP).

## 3. The five-function loop

| Function | What exists | Works for real work? | Main failure category (§4 taxonomy) |
|---|---|---|---|
| 1 EKS → AI: delivery | briefing (A′), CLAUDE.md, classifier, reminders | Membership only | **2 delivery** (coverage of packages); **6 routing** (unmapped contexts) |
| 2 AI → EKS: request | `--ref` / `--context` / `--path`, package-bound | no: lookups go to subagents | **3 retrieval** (beyond packages). *Not shown to have caused an error in the window* |
| 3 EKS → AI: resolution | honest refusals with candidate contexts | partly: no pointer to where knowledge lives | **2 delivery** (the refusal delivers no pointer to the knowledge) |
| 4 AI → EKS: feedback | none in EKS; plans, backlog and decision rows instead | outside EKS (EKS-76 OG-6) | by design (C-4) |
| 5 governed evolution | Principal-recorded rows; reviews | yes, outside EKS | — |

## 4. Failure taxonomy and the observed cases

**The seven categories.** **[P] Attributed to the Principal's text** (the Principal's messages in this session, 2026-11-28; not stored in the repository, CM-13): the Principal's review of EKS-102 ("Five distinct knowledge-system failure modes") named 1 … 5; the Principal's commission "EKS-102 Closure and PKS Context-Map Proposal" §3 ("Refine the diagnosis") listed all seven:
1. knowledge absence;
2. knowledge delivery failure;
3. retrieval failure;
4. interpretation or application failure;
5. authority / status / conflict ambiguity;
6. routing or context-map data failure;
7. correctly skipped or not applicable.

**They are not interchangeable.** Retrieval does not fix category 4. More packages do not fix category 5. A context-map correction does not supply category 1.

| Case | Category | Evidence |
|---|---|---|
| S-4 briefings | **delivered**; application **unverifiable** at L1 | plans cite the briefing; source reading not observable |
| **S4-2 (D-388)** | **4 application** + **5 conflict** (D-439 T-4 vs D-388) | the S-4 plan cites and paraphrases D-388 (l.22, 36, 45); the review places the tension between D-439 and D-388; corrected by D-440 (1) |
| **S4-1 (D-405)** | **4 application** | the S-4 plan cites D-405 (l.22, 38); "Consumers (S-4) carry the reason unchanged" was not implemented; corrected by D-440 (3), D-441 |
| GB-4 `MISSING_PACKAGE` | **2 delivery** (no package) | the plan cited the decisions it used, by hand; no error attributed to the refusal |
| S-3 `UNRESOLVED_PATH` | **6 routing** (probe) | the schema lacks Organisation; the probe path does not exist |
| Forum skip | **7 correct skip** | decision-only |
| Retrieval beyond packages | **3 retrieval**, as capability absence; **no observed harm** | subagents compensated; **[P]** the effort cost is for the Principal to weigh |

**[I] Key lesson:** the only errors observed in the window (S4-1, S4-2) are **interpretation/application** errors on cited decisions. They were caught by the independent review, not prevented at planning. No observed error is attributable to missing retrieval.

## 5. Why packages exist: the rationale tested (C-6)
- **[V]** S2 and DEC-1 introduced packages because the record has no status column, supersession is prose only, and K-1 is unresolved.
- **[I]** The record shows the **precondition** for misreading status: 78 rows have amend/supersede wording (a wording count; S2 records a false positive from such scans), and 26 mention "deferred" in any case. **No case of an agent misled by an amended or deferred row was observed in the window** (CR-11).
- **[I]** The rationale supports curation and criticality. A lookup that shows status and citing rows would not contradict it.
- **Caveats:**
  - citing rows are not superseding rows;
  - the observed errors happened while the agent had the decision in hand.

## 6. Alternatives compared

| Option | Addresses (taxonomy) | Evidence for | Evidence against / cost | Assessment [I] |
|---|---|---|---|---|
| **A. More packages** | 2 delivery (curated sets) | S-4 used its briefing. *(Revision 1's "the D-388 omission is also a curation gap" is withdrawn (CL-6): the plan cited D-388, so a package would not have prevented that error)* | the first package's many revisions were a **first-time** cost (CR-15). Lookup stays limited to the curated set. Freshness decays (19 rows behind). EKS-99 HELD | not now; possibly for high-traffic contexts later |
| **B. Governed retrieval** | 3 retrieval | five discovery subagents (141 calls) located decisions | **no observed error attributable to missing retrieval** (§4). It does not address category 4 or 5. A new capability (R-37/R-38) | **a candidate only.** No evidence-based threshold exists (CR-4). Any future proposal must keep provenance, the record's own status caveats, verbatim text, citing/superseding traceability, retrieval ≠ interpretation, proposal ≠ decision |
| **C. Hybrid** | 2 + 3 | — | the largest scope | not now |
| **D. Context-map correction** | 6 routing | five unmapped folders; S-3 probe | **a context-map decision, not a data patch** (CR-14): Election's six related structures (proposal rev 3), owners, knowledge-lint vocabulary. **Not needed for B.** Applying it **during EKS-100** turns `UNRESOLVED_PATH` into `MISSING_PACKAGE` for those contexts, which **flips the EKS-100 E-4 value** ("refused for lack of a package": no → yes) for tasks such as S-3 | **proposal only** (separate document); **apply only after EKS-100 closes** |
| **E. Existing mechanisms** | — | subagents work; instruction-carried steps are used | ~~amend A′ to skip uncovered contexts~~ **withdrawn (CR-5):** it would erase the refusal record that EKS-100 E-4 and the EKS-99 hold depend on, and drop A′ step 3's guard | **keep A′ and EKS-100 unchanged** |

## 7. Answers to the Principal's questions

| Question | Answer |
|---|---|
| What does EKS know? | the context schema (10 `app/Contexts` folders plus `app/Domain/Election`), the risk rules, the principles, one package (16 Membership decisions) |
| What can the AI ask? | briefings by path, context or package-held decision id; risk tiers |
| What can EKS answer? | Membership briefings; tiers; honest refusals |
| Where does the AI get knowledge? | the record, plans, baselines, guides and code, through discovery subagents and grep |
| What does the contract lack? | lookup beyond packages; pointers on refusal; an EKS feedback landing (absent by design) |
| Smallest justified change? | **none to EKS now.** A context-map correction **proposal** (PKS) |
| Is a new capability necessary? | **not shown** |
| Did the agent ask what EKS could have answered? | **[P]** for the Principal (P-6) |

## 8. Recommendations [R]
1. **No new EKS capability.** No MCP, API, retrieval engine or new packages.
2. **A′ and EKS-100 unchanged** while the observation runs (CR-5). Reconsider A′ at EKS-100's close, keeping step 3's guard.
3. **Context-map correction: proposal only**, `docs/eks/architecture/brainstorming/20261128-1500-pks-context-map-correction-proposal.md`. Not applied.
4. **Governed retrieval:** a candidate without a threshold (CR-4). *The following is a constraint on any future threshold, **not** a threshold (CL-10):* any future threshold must use EKS-100's approved columns and count only retrieval failures (decisions the plan did **not** cite), not application failures.
5. **Treat the failure taxonomy (§4) as a standing lesson.** A remedy must name which category it addresses.
6. **EKS-101 next**, after the Principal closes EKS-102.

## 9. Limits
- Six product tasks in one session; small and non-random.
- Counts approximate access, not use.
- Source reading after an ok briefing is not observable.
- The transcript extraction was by a subagent; the reviewer had no transcript access.

## 10. Confirmation
Read-only. No implementation, interface, script, hook, configuration, CLAUDE.md, methodology, package, schema, decision or authority change. Probes wrote only to scratch observation files. No transcript was modified. No personal data is included.

## Traceability
- EKS-102.
- Review: `20261128-1400-eks-102-independent-review.md`.
- Proposal: `20261128-1500-pks-context-map-correction-proposal.md`.
- Builds on EKS-76, EKS-85, EKS-97, EKS-99 (HELD), EKS-100.
- Evidence: `briefing.jsonl`; plans `20261127-2247`, `20261127-2254`, `20261128-0818`, `20261128-0838`, `20261128-1103`; S-4 review S4-1, S4-2; transcript `1956815c` (local, read-only).
