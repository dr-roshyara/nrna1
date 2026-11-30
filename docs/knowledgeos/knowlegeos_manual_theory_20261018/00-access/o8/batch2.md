# O-8 cross-check — batch 2: S0098, S0186, S0187, S0191

Read-only comparison of BOOK (manual-theory manuscript, chapter folders only) and ALT (`knowledgeos_theory_extraction_chatgpt_20261127/research/R<nnnn>/`), checked against the source. ROOT = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1`. Abbreviations: **R** = ALT Claude record `R<nnnn>.md`; **G** = ALT ChatGPT analysis `S<nnnn>-chatgpt.md`; **GR** = ALT `R<nnnn>-chatgpt-review.md`. "Not checkable" = the ALT claim rests on a file outside CORPUS-ALLOWED.tsv (workflow engine, `docs/knowledge_tranfer/…`, code, plans), which this study may not open.

Status key: BOTH / ALT-ONLY / BOOK-ONLY. Source check: SUP (supported) / PARTLY / NOT SUP / MISREAD / NC (not checkable). Qualifier: SAME / ALT STR / BOOK STR / DIFF SCOPE. Relevance (ALT-ONLY only): REL / NOT / UNCL.

---

## S0098

- **Path:** `docs/knowledgeos/brainstorming/20260819-104748-ai-engineering-lifecycle-five-responsibilities-governance.md` — 492 lines.
- **Read:** source L1–492 (full); R0098.md L1–139 (full); S0098-chatgpt.md L1–750 (full; blank lines and inline mermaid CSS skipped); BOOK §8.11 `08.11-identity-across-a-continuation.md` L1–110 (full, the window section); §8.61 L50–57 (the citing lines with context); RESEARCH-PURPOSE.md (first ~80 lines). No R0098-chatgpt-review.md exists. No companion files read (ALT's dependency `.claude/scripts/workflow-state.php` is not on the allowed list).

| # | Idea | ALT loc | BOOK loc | Status | Source check | Qualifier | Relevance |
|---|---|---|---|---|---|---|---|
| 1 | Role model ("who may act") vs workflow state machine ("what happens and in what order") | R L22–24, law 1 L42; G L13–16 | §8.11 C8 L73 (verbatim) | BOTH | SUP L3 | **ALT STR**: R "two models that must not be merged"; G "Roles cannot be inferred from lifecycle states". Source says only "an important distinction" (L3). BOOK SAME. | — |
| 2 | Five operational responsibilities | R §2; G §2 | §8.11 C8 L74 | BOTH | SUP L1, L92 | SAME | — |
| 3 | Governance operations (REGISTER, GRANT, HANDOFF routing, START authorization, ACCEPT, COMPLETE, CANCEL, SUPERSEDE); Governance does not design or code | R L30; G §2.1 | §8.11 C8 L78 (only as a defect: ACCEPT and START authorization put under Governance, against S0097's human-act requirement) | BOTH | SUP L96–111 | **BOOK STR** (minor): source says "START authorization **where applicable**" (L104); BOOK drops the qualifier. | — |
| 4 | Architecture works through a model sequence; "Architecture proposes. It does not accept its own work." | R L31, law 2; G §2.2 | — | ALT-ONLY | SUP L117–143 | — | REL (no self-acceptance; authority) |
| 5 | Implementation only after architectural authorization; "cannot quietly redesign the architecture" | R L32, law 3; G §2.3 | — | ALT-ONLY | SUP L149, L167 | — | REL (authority precondition) |
| 6 | Verification re-derives and falsifies but "does not supply the replacement architecture"; the separation "emerged … from the BC-7 work" | R L33, law 4; G §2.4 | — (BOOK has the same rule from S0097 L67 at §8.11 C6, not from S0098) | ALT-ONLY | SUP L171–199 | — | REL (verifier/producer separation) |
| 7 | Governance Communication: cross-cutting "coordination capability", not another role | R L34, law 7; G §2.5 | §8.11 C8 L74 | BOTH | SUP L203–227 | **BOOK STR**: BOOK "not a role"; source "should not become another **architecture** role" (L227) and calls it a "responsibility" (L205). **ALT STR** too: R law 7 "Communication is coordination, **not authority**… decides nothing" is not in the source (interpretation, unmarked as such in the law list). G SAME. | — |
| 8 | The mechanical state machine (CREATED → REGISTERED → HANDOFF → START → ACTIVE …; terminal COMPLETE/CANCEL/SUPERSEDED) mixes states with transitions/outcomes | R §6, §7.1; G §3.1 L324 | §8.11 C8 L78 | BOTH | SUP L233–266 (HANDOFF L242, START L245 listed as states) | SAME finding, different evidence: BOOK checks against S0097 (corpus); R against the workflow engine (NC). | — |
| 9 | Not every item follows every state; example path CREATED → STARTED → ACTIVE → COMPLETE | R law 6, §6 row 3; G §3.2 | — | ALT-ONLY | SUP L268–286. R's "this path cannot occur" rests on the engine (NC); but STARTED is indeed absent from the source's own list L236–266 (internal inconsistency, SUP). | — | REL (lifecycle primitive) |
| 10 | "A deliverable being produced is not the same thing as its lifecycle being closed." | R law 5; G §3.3 | §8.11 C8 L73 (supports §5.7 C1) | BOTH | SUP L290 | SAME | — |
| 11 | Four-layer model (Authority → Governance → Workflow → Architecture/Implementation → Verification → Human acceptance) with Knowledge/Evidence and Communication/Context cross-cutting | R law 8; G §4 | — | ALT-ONLY | SUP L294–328 | — | REL (authority layering; evidence cross-cutting) |
| 12 | Human (PO/ARB) acceptance above the AI roles; two acceptance points | R L36, §7.3; G §4.6 | — | ALT-ONLY | SUP L69–70, L88–89 | — | REL (acceptance as authority act) |
| 13 | Gap 1: "Role identity / provenance — Who really executed an action?" | R §5.1; G §5.1 | §8.11 C8 L77 | BOTH | SUP L337–338 | SAME | — |
| 14 | Gap 2: knowledge evidence provenance — "How is every measurement reproducible?" | R §5.2; G §5.2 | — | ALT-ONLY | SUP L340–341 | — | REL (evidence provenance) |
| 15a | Gap 3: who owns next-actor / handoff information | R §5.3, §7.5; G §5.3 | — | ALT-ONLY | SUP L343–344 | — | UNCL (ownership of coordination data; borderline) |
| 15b | Gaps 4–5: ADR-AIP-04 capability discovery; BC-7 implementation architecture | R §5.4–5; G §5.4–5 | — | ALT-ONLY | SUP L346–351 | — | NOT (programme items) |
| 16 | Lifecycle "strong operationally but not yet fully closed as a platform model"; the gaps "are future work, not defects in the current lifecycle" | G §5 L492 (states L354); R §10.3 (denies the source says it) | — | ALT-ONLY | SUP L332, **L354 verbatim** — G is right; R §10.3 is a MISREAD | — | UNCL (a status qualifier on the gaps) |
| 17 | Strategic master sequence and recorded next actor (Python Stage-2 verifier; do not register/START again) | R §5 end; G §6–7 | — | ALT-ONLY | SUP L358–403 | — | NOT (dated operational state) |
| 18 | The advisor cannot watch the terminal; the operator brings results; it will not pretend to monitor | G §8.2 | §8.11 C8 L75 (+ Int: knowledge passes between AI systems through the operator, outside every record) | BOTH | SUP L405–490 (L407, L416, L484) | SAME | — |
| 19 | Advisor's self-role "ARB Chief / Principal DDD Architect" and its coordination duties | G §8.1 | §8.11 L8 | BOTH | SUP L419–425 | SAME (G adds the per-step output contract L457, NOT relevant) | — |
| 20 | Advisor counts five responsibilities on the day the PO/ARB adopted six roles (S0093) | — | §8.11 C8 L74 | BOOK-ONLY | PARTLY: "five" SUP L1; the S0093 side is outside this source | — | — |
| 21 | File-name time 10:47:48 used to place S0098 before the refusal; later shown to be the mtime of a 2026-08-22 rename | — | §8.11 C8 L77 + R3 note; §8.61 L54–55 | BOOK-ONLY | provenance meta, not source content; the correction is recorded in BOOK | — | — |
| 22 | "AI executes. Governance authorizes. Architecture proposes. Verification challenges. Humans accept." | G L10 ("Central thesis"); R L38 (labelled ChatGPT's compression) | — | ALT-ONLY | PARTLY: only "Architecture proposes" is verbatim (L141); the rest is synthesis | — | UNCL (synthesis, not a source claim) |
| 23 | Engine comparison: REGISTERED is an event; FAILED and CONTINUATION missing; STOPPED sticky; a separate grants record S0098 misses | R §6 table | — | ALT-ONLY | NC (engine not on allowed list) | — | REL |
| 24 | No route named for a needed architecture change ("loud" redesign) | R §7.4; G §2.3 | — | ALT-ONLY | SUP as an absence (L167, nothing after) | — | UNCL |
| 25 | The lifecycle diagram's architecture lane and the Architecture list give different sequences | R §7.2; G §2.2 | — | ALT-ONLY | SUP (L28–38 vs L121–139) | — | NOT (internal presentation inconsistency) |

**Counts S0098:** BOTH 9 · ALT-ONLY 15 (relevant 8 / not 3 / unclear 4) · BOOK-ONLY 2.
**Qualifier mismatches:** ALT STRONGER 2 (#1, #7) · BOOK STRONGER 2 (#3 minor, #7) · DIFF SCOPE 0 (#8 same finding, different evidence base).
**Errors:** ALT 2 — (a) R0098 §10.3 says S0098 "neither calls them future work nor rules out defects"; S0098 L354 says exactly "These are future work, not defects in the current lifecycle" (misreading; ChatGPT was right). (b) G presents its own compression as the source's "Central thesis" (L10) without marking it as synthesis (minor). BOOK 0 outstanding (the C8 timestamp inference was corrected in-book by the R3 note / §8.61).

**What each does better.** ALT is far more complete on the role model itself: no self-acceptance, no silent redesign, verification-does-not-repair, human acceptance, the evidence-provenance gap — none of which BOOK draws from S0098 (BOOK takes several of them from S0097 instead). ChatGPT reads the source faithfully, including L354, which the Claude record then gets wrong. BOOK is selective but places S0098 precisely: it ties the advisor's identity-gap remark to the window's actual identity failure, records the advisor's channel (through the operator) as outside the record, and checks the state-machine defect against a corpus record, not a non-corpus file. BOOK is slightly stronger than the source on two qualifiers ("where applicable", "architecture role").

---

## S0186

- **Path:** `docs/knowledgeos/architecture/20260821_2032_EKS Current Architecture Baseline.md` — 933 lines.
- **Read:** source L1–933 (full; long lines L14, 18, 22, 24, 49, 53, 309, 923, 931 re-read uncut); R0186.md L1–153 (full); R0186-chatgpt-review.md L1–199 (full); S0186-chatgpt.md L1–466 (full); BOOK §8.27 `08.27-eligibility-…md` L1–103 (full, the window section); §8.28 L1–132 (full; S0186 cited at L7, L53, L62, L131); `chapter_00/TODO.md` L28. Companion files named by ALT (`docs/knowledge_tranfer/…`, workflow engine) were **not** opened (path barred / not on allowed list).

| # | Idea | ALT loc | BOOK loc | Status | Source check | Qualifier | Relevance |
|---|---|---|---|---|---|---|---|
| 1 | Evidence rule: implementation and executable behaviour outrank prose; conflicting sources stay conflicting | R L19, §2, laws 1–2; G §1 | §8.27 C6 L73 (W-06) | BOTH | SUP L6, L26 | SAME (R's 4-level order is marked interpretation) | — |
| 2 | Thesis: Git-backed, governance-first engineering knowledge system; YAML/Markdown durable; conceptual model ahead of executable software | R §3; G §3 | §8.27 C6 (in part) | BOTH | SUP L14, L22, L923, L931 | SAME | — |
| 3 | "the system historically called **PKS / EKS**" → one system or two? | — | §8.28 C1 L53; TODO T0-03b | BOOK-ONLY | SUP L14 | — | — |
| 4 | Status vocabulary: CURRENT / IMPLEMENTED-BUT-IMPLICIT / PARTIAL / BOUNDARY CANDIDATE / CONFLICTED / PROPOSED / FUTURE | R §2 table; G §3 | — | ALT-ONLY | SUP L109–129, L772–798 | — | REL (classing claims as current vs proposed) |
| 5 | Scripts are a capability inventory, not services or boundaries | R law 3–4; G §4.2, §7.4 | — | ALT-ONLY | SUP L131, L669–686 | — | REL (boundary evidence) |
| 6 | AI-process identity is not independently attested; self-declared | R §6 row 7; G §4.3 | §8.28 C2 L62 (S0186 L175 as earlier home) | BOTH | SUP L175–177 | SAME | — |
| 7 | Ubiquitous-language table; "vocabulary is ahead of executable architectural boundaries" | R §3.3; G §4.4 | — | ALT-ONLY | SUP L181–208 | — | REL (definitions of evidence, decision, authority) |
| 8 | Decision = "authorized commitment", distinct from observation, recommendation, proposal; the target analysis's recommendation is not evidence they are separate runtime entities | G §5.1 | — | ALT-ONLY | SUP L243–255 | — | REL |
| 9 | Work-item / workflow JSON record as the one implemented boundary | R §3 item 4; G §5.2 | §8.28 L7 (cites L309, lineage only) | BOTH | SUP L301–309; note the source's own tension: "clearly implemented" (L303) vs "BOUNDARY CANDIDATE / IMPLEMENTED-BUT-IMPLICIT" (L309) — noticed by neither | **ALT STR**: R "One aggregate is real" drops the candidate qualifier (L309). G and BOOK SAME. | — |
| 10 | Four bounded-context candidates; "four" or "seven contexts" are proposals | R §3.3; G §5.3 | — | ALT-ONLY | SUP L323–379 | — | UNCL (product architecture; the general point is in #22) |
| 11 | Governed work-item lifecycle; engine "explicitly enforces predecessor, handoff, and human-start conditions" | R §6 row 6 (too strong: refusal, not prevention); G §6.1 | — | ALT-ONLY | SUP L385–421 (claim); R's correction NC | — | REL (authority / lifecycle) |
| 12 | Governance objects (grant, work item, session, mutation owner, handoff, human START, review, acceptance); "governance is ahead of software" | R §3.2; G §6.2–6.3 | — | ALT-ONLY | SUP L557–595, L804–816 | — | REL |
| 13 | "The repository is the system of record: YAML + Markdown under Git", said to be from provisionally certified PKS material | R §6 row 1 (sentence found in no source; misattributed); G §7.1 (accepted) | §8.27 C6 L73 (recorded "in meaning"; citations stripped, "whether it quotes an act cannot be read") | BOTH | SUP that S0186 says it (L431–435); R's misattribution finding NC (dependency path barred) | SAME as stated; different depth (R checked the dependency; BOOK refrains) | — |
| 14 | PostgreSQL as system of record is proposed/conflicted; "the database decision is deferred" | R §6 row 3 ("rejected for now" per v3.1, NC); G §7.1 | §8.27 C6 L73 | BOTH | SUP L443–455 | SAME | — |
| 15 | Graph/search/vector as "potentially rebuildable projections rather than independent semantic authority"; not shown to exist | R L51; G §7.1 | §8.27 C6 L75 | BOTH | SUP L471–482 | SAME ("potentially" kept) | — |
| 16 | Integration file/process based; not a continuously running server | R §3.1; G §7.2–7.3 | — | ALT-ONLY | SUP L486–531 | — | NOT (runtime detail) |
| 17 | AI processes as controlled actors, but no "AI Agent Bounded Context"; Business Translator not current | G §4.3 | — | ALT-ONLY | SUP L535–553 | — | NOT |
| 18 | "Artifact existence ≠ Authority"; "Record existence ≠ Authority establishment" | R law 5, §6 row 9; G §8.1 | §8.27 C5 L70 | BOTH | SUP L617–631 | SAME | — |
| 19 | Observation → Evidence → Assessment → Verdict → Decision as what "the system distinguishes" | R §6 row 10, §7.4 (S0186's own composition, no source); G §5.1 (reproduced as source position) | — | ALT-ONLY | SUP that S0186 asserts it uncited (L603–615, L820–829); R's "in neither dependency" NC | — | REL (evidence → decision chain) |
| 20 | Two state systems: document lifecycle = convention by type; workflow state = executable | R §3.6; G §8.2 | — | ALT-ONLY | SUP L639–665 | — | REL (lifecycle primitive) |
| 21 | Clean dependency direction, evidenced "from the actual running PHP scripts"; not generalized | R §6 row 11 (unverified); G §8.3 | — | ALT-ONLY | SUP L690–702 | — | UNCL |
| 22 | No authoritative current C4; target diagrams are not evidence of runtime boundaries | R §2 L43, law 3; G §10 | — | ALT-ONLY | SUP L706–730 | — | REL (proposal is not evidence) |
| 23 | Architecture generations G0–G3 and the v3 reconciliation; later reverse the certified G1 | R §5; G §9 | §8.27 L88 (recorded for T0-03) | BOTH | SUP L734–768 | SAME | — |
| 24 | Process coordination weak: several AI processes "can see different repository states" (EKS-07) | R §3.8; G §11 | §8.27 C6 L74 (with rival explanations; not shown here) | BOTH | SUP L874–878 | SAME | — |
| 25 | PKS "not software" vs PHP/Laravel/PostgreSQL documents — left unresolved | R §6 row 2; G (implicit) | §8.27 C6 L76 | BOTH | SUP L24–26 | SAME | — |
| 26 | Citation markers stripped (sentences end in a bare space) | R L11 ("20 sentences", §6) | §8.27 C6 L73 ("its citations are stripped") | BOTH | SUP: exactly 20 lines end in a trailing space (grep) | SAME | — |
| 27 | S0186 breaks its own evidence rule: its system of record rests on prose / an unverifiable quotation | R §6 "commits the error it warns against" | §8.27 C6 L73 (W-06: rule L6 vs prose L433) | BOTH | SUP (L6 vs L433) | DIFF SCOPE: R adds misattribution (NC); BOOK only the prose-vs-rule tension | — |
| 28 | "Current" has no snapshot; HIGH/MEDIUM grades self-assessed without criterion | R §7.5–6; G §11.2 | — | ALT-ONLY | SUP (no commit or inspection date; L63–67 grades without criterion) | — | REL (time-indexing / grounding of a claim) |
| 29 | Author not named | — | §8.27 L11 | BOOK-ONLY | SUP L1–6 | — | — |

**Counts S0186:** BOTH 13 · ALT-ONLY 14 (relevant 10 / not 2 / unclear 2) · BOOK-ONLY 2.
**Qualifier mismatches:** ALT STRONGER 1 (#9) · BOOK STRONGER 0 · DIFF SCOPE 1 (#27).
**Errors:** ALT 2 — (a) R0186 §3 item 4 "One aggregate is real" overstates L309's "BOUNDARY CANDIDATE". (b) R0186-chatgpt-review misattributes the source's claims to ChatGPT itself: it says the Observation→…→Decision chain "was my composition" and the engine-"enforces" wording "my wording" (L53, L62–70); both are S0186's (L419, L603–615). G's "Source fidelity: high" while not noticing the stripped citations is a judgement weakness, not an error of fact. BOOK 0.
**Not extracted by either:** "Architecture is self-observing" — records what was observed / inferred / proposed / implemented / by which process (L837–848), relevant to provenance; and the L303 vs L309 tension.

**What each does better.** ALT is the fuller extraction: the status vocabulary, the decision definition, the evidence chain, the two state systems and the C4/diagram rule are all theory-relevant and absent from BOOK. The Claude record also does real dependency checking that BOOK cannot do under its access rules (the misattributed quotation, "deferred" vs "rejected for now"), but those findings rest on files outside this study's reach. BOOK is narrower and more careful in a few places: it records the system-of-record sentence only "in meaning", flags that the stripped citations make its standing unreadable, names rival explanations for EKS-07, and picks up the "PKS / EKS" one-system question that ALT misses.

---

## S0187

- **Path:** `docs/knowledgeos/brainstorming/20260821-2032-how-to-change-eks-into-knowledgeos-kernel.md` — 844 lines.
- **Read:** source L1–844 (full); R0187.md L1–134 (full); R0187-chatgpt-review.md L1–165 (full); S0187-chatgpt.md L1–677 (full); BOOK §8.28 L1–132 (full, the window section); citing lines §8.31 L99, ch.10 `10.04-context-map.md` L41, L108, §8.132 L3 (similarity note only), §8.30 L9, TODO T0-03b. Companion S0186 already read above (on allowed list).

| # | Idea | ALT loc | BOOK loc | Status | Source check | Qualifier | Relevance |
|---|---|---|---|---|---|---|---|
| 1 | Do not rebuild EKS inside the kernel; the kernel is not "the current EKS code moved into a kernel package"; find which capabilities are kernel-worthy | R §1 L21; G §2 | — | ALT-ONLY | SUP L1, L50–54 | — | REL (kernel boundary) |
| 2 | YES/PARTIAL/NO kernel-candidate table | R §5 (re-graded against the engine), §6.2 "opinion"; G §3 | §8.28 C1 L55; TODO T0-03b (listed, explicitly not assessed: needs a theory turn) | BOTH | SUP L81–103 | SAME (BOOK lists; ALT assesses — R's grades NC) | — |
| 3 | Extract governance primitives, not the EKS governance vocabulary wholesale; EKS and PKS each use kernel governance | G §4.1; R §5 rows 1–4 | — | ALT-ONLY | SUP L109–168 (L130) | — | REL |
| 4 | GovernedWork (identity, lifecycle, authority, ownership, session, transition, evidence references) instead of WorkItem | G §4.2; R §5 row 1 | §8.28 C1 L55; TODO | BOTH | SUP L172–219 ("perhaps", "investigate") | SAME | — |
| 5 | "The kernel owns the **mechanism**, not the domain meaning." | R §2 L25, law 2 | §8.28 C1 L37; §8.31 L99; ch.10 L41, L108 | BOTH | SUP L221 | SAME | — |
| 6 | Authority mechanics in the kernel; it should not decide "Which architecture is correct?" | R L34; G §4.3 | §8.28 C1 L37 | BOTH | SUP L225–283 | SAME (source L225 "probably deeper than EKS" not restated by either) | — |
| 7 | "Remarkably strong evidence chain" Observation→…→Decision, "potentially the core of the KnowledgeOS kernel"; kernel owns generic evidence mechanics | R §5 row 9, §6.1 (unsupported, inherited from S0186); G §4.4 | — | ALT-ONLY | SUP L287–345 | — | REL (evidence primitive) |
| 8 | Verification protocol in the kernel; checks stay in domains | R L34; G §4.5 | — | ALT-ONLY | SUP L349–395 | — | REL (kernel/application boundary) |
| 9 | Repository as adapter behind a Knowledge Port; no immediate PostgreSQL migration | R law 4, §6.5; G §5 | §8.28 L7 cites L433 only as lineage (S0187 reads S0186) | ALT-ONLY (for the idea) | SUP L399–433 | — | REL (storage outside kernel) |
| 10 | Hypothesized kernel inventory incl. Policy/Invariants, Event/Notification, Composition; "still a proposed kernel model" | R §5 grade C, §6.4; G §6 | — | ALT-ONLY | SUP L437–476 | — | REL |
| 11 | EKS becomes "the first major domain implementation running on KnowledgeOS kernel primitives" | R §1; G §7 | — | ALT-ONLY | SUP L480–508 | — | REL |
| 12 | Keep-out list (YAML schema, ADR format, Claude configuration, agent prompts, engineering rules …) | R §5 / §6.3 (Claude config vs engine location) | — | ALT-ONLY | SUP L512–553 (L527) | — | REL |
| 13 | Preserve the governance loop as an operating pattern; generic "Governed Work Loop" (Authorize → … → Commit); the robot sits above the kernel | R law 5; G §4.1 | — | ALT-ONLY | SUP L557–617 | — | REL (lifecycle; applications above kernel) |
| 14 | Integration map (extract / generalize / split / keep in EKS) | G (implicit) | — | ALT-ONLY | SUP L621–644 | — | NOT (detail) |
| 15 | The kernel "should **probably** grow out of the existing EKS governance/evidence mechanisms, rather than be invented independently" | R law 1 "Extract, do not invent"; G §11 | §8.28 C1 L51 ("would grow … out of the existing EKS", L671 in meaning) | BOTH | SUP L671 | **ALT STR**: R drops "probably". BOOK SAME (conditional "would"). | — |
| 16 | Kernel "closer to" "a deterministic runtime for governed knowledge state, authority, evidence, lifecycle and provenance"; not a DB, API, plugin system, AI runtime, graph | R L36; G §13 | §8.28 C1 L55 (kernel definition L685 listed, not assessed) | BOTH | SUP L673–687 | **ALT STR** (minor): R presents it as "the kernel's identity" and drops "closer to" (L683). | — |
| 17 | Do not freeze: no kernel bounded contexts until a Kernel Extraction Analysis | R law 6 | — | ALT-ONLY | SUP L691–730 | — | UNCL |
| 18 | Six kernel criteria | R §3; G §8 | §8.28 C1 L38–45 | BOTH | SUP L732–756 | **ALT STR**: R "A candidate belongs in the kernel **only if**" all six; source: "test every 'generic' candidate against" (L732), no necessity/sufficiency stated. BOOK and G SAME ("given"; "not a binary scoring"). | — |
| 19 | Dependency direction: kernel ← EKS, PKS, never kernel → EKS | R law 3; G §7, §8.5 | §8.28 C1 L46 | BOTH | SUP L758–792 | SAME | — |
| 20 | PKS criterion is untested; no PKS requirement cited | R §6.6; G §9 row 9 | §8.28 C1 L50 | BOTH | SUP as absence (no PKS evidence anywhere in L1–844) | SAME | — |
| 21 | S0187 reads S0186 and builds on it | R L11 | §8.28 L7 (L178 ↔ S0186 L309; L433 ↔ S0186 L443–455) | BOTH | SUP L1, L5, L178, L433 | SAME | — |
| 22 | Criterion 1 presupposes EKS and PKS are two independent domains, while S0186 speaks of "PKS / EKS" | — | §8.28 C1 L53 (W-03) | BOOK-ONLY | SUP (L736 vs S0186 L14) | — | — |
| 23 | Criteria applied element by element do not decide a sufficient kernel (a litmus test is not a placement) | — | §8.28 C1 L54 | BOOK-ONLY | BOOK interpretation; consistent with the source (L732 gives no aggregation rule) | — | — |
| 24 | Conclusion: EKS as the first and strongest source; run an Extraction & Conformance Analysis; "smallest stable kernel" question | G §14–16 | — | ALT-ONLY | SUP L796–844 | — | UNCL (minimality question vs a next-step recommendation) |
| 25 | Citation markers stripped (e.g. L105, L303) | R L11 | — | ALT-ONLY | PARTLY: 9 lines end in a trailing space (L5, 75, 105, 126, 178, 351, 405, 433, 695); **L303 is an empty line**, not a bare-space ending | — | UNCL (provenance meta) |
| 26 | Kernel material lives in the Claude folder although S0187 keeps "Claude configuration" out | R §5, §6.3 | — | ALT-ONLY | SUP for L527; engine location NC | — | REL (ownership vs location) |
| 27 | Persistence port drawn before persistence invariants are stated | R §6.5; G §5.1 | — | ALT-ONLY | SUP as absence (L414–431, no storage guarantees) | — | UNCL |
| 28 | "Renaming is not extraction" | R law 7; G §10 | — | ALT-ONLY | PARTLY: closest source text is L130 ("extract the governance primitives, not the EKS governance vocabulary wholesale"); R cites L52 | — | REL |

**Counts S0187:** BOTH 10 · ALT-ONLY 16 (relevant 11 / not 1 / unclear 4) · BOOK-ONLY 2.
**Qualifier mismatches:** ALT STRONGER 3 (#15, #16, #18) · BOOK STRONGER 0.
**Errors:** ALT 2 — (a) R0187 L11 gives L303 as an example of a stripped citation marker; L303 is empty (minor locator). (b) R0187-chatgpt-review "withdraws" as "my previous analysis" claims that were S0187's and that ChatGPT's own study had already rejected (e.g. "Evidence chain is potentially the core KnowledgeOS kernel", GR L110; G §4.4 had corrected it), so the review blurs source and analyst. BOOK 0 found.

**What each does better.** ALT gives a full map of S0187's proposal: what goes in the kernel, what stays out, verification as a protocol, storage as an adapter, the "renaming is not extraction" test, and an evidence grading of the candidates (which rests on the non-corpus engine). BOOK deliberately leaves the candidates unassessed until a theory turn. It keeps the qualifiers exact ("would", "given"), finds the hidden premise of criterion 1 (that PKS and EKS are two systems), and links criterion 6 to its own direction law. Where ALT strengthens the source ("only if", "Extract, do not invent", "the kernel's identity"), BOOK does not.

---

## S0191

- **Path:** `docs/knowledgeos/brainstorming/20260821-2108-how-to-integrate-current-eks-into-knowledgeos-kernel.md` — 671 lines.
- **Read:** source L1–671 (full); R0191.md L1–123 (full); R0191-chatgpt-review.md L1–114 (full); S0191-chatgpt.md L1–169 (full); BOOK §8.28 L1–132 (full); §8.30 L9; TODO T0-03b. **Companion:** S0189 (`docs/knowledgeos/brainstorming/20260801-1231-eks-current-architecture-baseline.md`, on CORPUS-ALLOWED) — only L768–772 and L920–924 opened, to check two quotations. **Not read:** `R0191/KnowledgeOS_Principal_DDD_Working_Context.md` (not one of the three ALT file types named in the commission) and `diagrams/`.

| # | Idea | ALT loc | BOOK loc | Status | Source check | Qualifier | Relevance |
|---|---|---|---|---|---|---|---|
| 1 | S0191 revises its previous assessment (S0187) because of the "older baseline" (S0189) | R L11, §1 | §8.28 L6, L9 | BOTH | SUP L1–3 | SAME | — |
| 2 | The observation pipeline (ObservationTrigger → ChangeSet → ObservationRuntime → Collectors → … → Presentation) is "already implemented across multiple triggers and adapters" | R §5 (code: implemented; Trigger only a name; learning loop used once) — NC; G §3 ("source-reported") | §8.28.3 L116 (S0191 L9 claim vs S0189 qualifying terminal feedback only) | BOTH | SUP that S0191 says it (L5–9) | DIFF SCOPE: both qualify the claim; BOOK against the companion text, R against code and outputs (NC) | — |
| 3 | Reframe the starting question: the relationship between the EKS runtime, AIP, PKS and the proposed kernel | R §1; G §1 (calls it "foundational") | — | ALT-ONLY | SUP L11–21 | — | UNCL (method framing) |
| 4 | EKS = three subsystems; central loop activity → evidence → observation → assessment/recommendation → human decision → outcome → effectiveness evidence → knowledge | G §2 | — | ALT-ONLY | SUP L25–87 | — | REL (evidence → knowledge loop) |
| 5 | S0191 itself has the evidence/observation step in two orders (evidence before observation at L66–70; observation … evidence → knowledge at L606–613) | — (G §2 merges them as "Evidence/Observation") | §8.28 C5 L84–88 (S0191 reproduces both orders; order not settled) | BOOK-ONLY | SUP L66–70 vs L606–613 | — | — |
| 6 | Kernel not designed independently; "the existing EKS is evidence for the kernel design" | R §2 (in part) | — | ALT-ONLY | SUP L91–117 | — | REL |
| 7 | Observation protocol / ChangeSet / ObservationRuntime as kernel candidates; capability separated from adapters; ChangeSet separates detection from execution | R law 4, §5 row 3 ("exists; strength unproven", NC); G §3 | §8.28 C1 L55; TODO (listed, not assessed) | BOTH | SUP L121–236 (L210 "very strong abstraction") | SAME (both keep it a candidate) | — |
| 8 | "Measurement is not recommendation"; Metric → Observation → Rule → Recommendation; rule port in the kernel, engineering rules in EKS | R law 3; G §4 ("Rule must be semantically disambiguated") | §8.28 C5 L83; §8.28.3 L115 ("Rule" homonym carried into the rule port) | BOTH | SUP L240–300; quote checked in S0189 L772 | SAME (both flag the ambiguity of "Rule") | — |
| 9 | Recommendation → Decision → Outcome → Assessment → Evidence chain is a candidate, but "we cannot yet conclude that all five belong in the kernel" | R §5 row 4 (NC); G §5 | §8.28 C1 L51 (quotes L354) | BOTH | SUP L304–356 | SAME | — |
| 10 | AIP as a distinct but related system, eight named components, possibly a consumer of the kernel | R §7.2; G §6 | — | ALT-ONLY | SUP L360–400 | — | NOT (product topology) |
| 11 | `.claude` should not become the kernel; "Agent infrastructure consumes knowledge; it does not own the authoritative knowledge model" | R law 5, §5 row 6 (repository contradicts, NC); G §7 (reframed as an authority/ownership question) | — | ALT-ONLY | SUP L404–432; quote checked in S0189 L922 | — | REL (who owns authoritative knowledge; location ≠ authority) |
| 12 | PKS must be studied before the kernel is defined; "What do EKS and PKS already have in common, independent of their domain semantics?" | R law 1, §7.5; G §8 | §8.28 C1 L50, L53 (the test presupposes two independent domains) | BOTH | SUP L436–467 | **ALT STR**: R law 1 "a mechanism found only in EKS is EKS's" — the source says only that this is "probably the best empirical way" (L467). BOOK SAME. | — |
| 13 | Stop EP-01 (bounded-context validation); order: governance → ecosystem study → convergence → extraction → candidate → bounded-context validation | R L28, law 6; G §9 | — | ALT-ONLY | SUP L471–525 | — | UNCL (sequencing) |
| 14 | Four maps and a convergence matrix | R §2; G §10, §13 (all "Evidence needed"); R §5 (must record use) | §8.28 C8 L105 (routed to T0-03; PKS column "?" except Knowledge ✓) | BOTH | SUP L529–582; BOOK's inconsistency is real (PKS ✓ at L565 while Map B "still needs to be reconstructed", L552) | DIFF SCOPE: BOOK finds the internal inconsistency; ALT replaces or extends the matrix | — |
| 15 | Three loops (observation, knowledge, governance) may be "three different architectural dimensions of KnowledgeOS" | R §4 (hypothesis); G §11 | — | ALT-ONLY | SUP L586–632 | — | REL (governance loop: proposal → activation criterion → evidence → decision) |
| 16 | Revised conclusion: "Do not extract the kernel from EKS alone"; reconstruct each independently and run a convergence analysis | R §2; G §1, §14 | §8.28 C1 L51 | BOTH | SUP L636–644 | SAME (R §1's "renamed as general" framing is marked as its reading) | — |
| 17 | "we must not prematurely promote any of those into kernel boundaries" | G §12 | §8.28 C1 L51 (quoted) | BOTH | SUP L657 | SAME | — |
| 18 | The older baseline keeps current apart from proposed, with unknowns kept as UNKNOWN | G §14 | — | ALT-ONLY | SUP L659 | — | UNCL |
| 19 | Foundational question: the smallest stable, technology-neutral kernel that can host EKS and PKS without absorbing their domain architecture | R L26; G §16 | — | ALT-ONLY | SUP L667–669 | — | REL (minimality) |
| 20 | Citation markers stripped (e.g. L9, L306) | R L11 | — | ALT-ONLY | SUP (9 trailing-space lines incl. L9, L306) | — | UNCL |
| 21 | "EP-01" names two things (S0191's bounded-context step vs the project's plan-approval process) | R §7.1 | — | ALT-ONLY | PARTLY: S0191 sense SUP L475; the other sense NC | — | UNCL (homonym) |
| 22 | An EP-01 plan for the convergence study was approved ten minutes later | R §6 | — | ALT-ONLY | NC (plan not on allowed list); not source content | — | NOT (external event) |
| 23 | "Implemented is not operating": evidence dimensions (exists, ran, how often, effective, governed, reused) | R §5 interp., §8.4; GR §2.3, §4 | — | ALT-ONLY | NOT in the source (ALT's own finding from non-corpus outputs, NC); labelled as interpretation | — | REL (grades of evidence) |

**Counts S0191:** BOTH 9 · ALT-ONLY 13 (relevant 6 / not 2 / unclear 5) · BOOK-ONLY 1.
**Qualifier mismatches:** ALT STRONGER 1 (#12) · BOOK STRONGER 0 · DIFF SCOPE 2 (#2, #14).
**Errors:** ALT 3 — (a) R0191 says the ChatGPT file "holds two versions of its study … after a bare `#`, with download instructions" and was "167 lines". The file read has one version, ending at a bare `#` (L169), and no download instructions. (b) R0191's source table says the ChatGPT review was "read in full, 204 lines" and "states it was given R0188 material, not R0191.md". The file read is 114 lines and contains no such statement. (a) and (b) may reflect a different file version: UNCLEAR, but as written they do not match the files on disk. (c) GR §6 L105 "Accept: S0191's essential-dependency failure" attributes ChatGPT's failure to study S0189 to the source (minor). Also minor: G L13 calls the L19 question "foundational", though the source's foundational question is L669; G §2 merges "Evidence/Observation" and so hides the order discrepancy BOOK found. BOOK 0. BOOK L105's "'?' throughout, yet … ticks PKS for Knowledge" is awkwardly worded but correct in substance.

**What each does better.** ALT extracts S0191's theory-relevant positions that BOOK leaves out: the `.claude` / authoritative-ownership principle, the three loops (with the governance loop), "existing EKS is evidence for the kernel" and the minimality question. The Claude record also tries to test the claims against code and outputs ("implemented is not operating"), which is a useful method idea but cannot be checked here. BOOK reads S0191 against its companion S0189 and against itself. It finds two internal defects ALT misses: the two orders of evidence and observation, and the PKS ✓ in an unreconstructed column. It also traces the "Rule" homonym into the rule port and notes the PKS-test premise. BOOK does not strengthen any qualifier; ALT strengthens one.

---

## Overall summary (S0098, S0186, S0187, S0191)

| Source | BOTH | ALT-ONLY (rel / not / uncl) | BOOK-ONLY | ALT STR | BOOK STR | DIFF SCOPE | Errors ALT | Errors BOOK |
|---|---|---|---|---|---|---|---|---|
| S0098 | 9 | 15 (8 / 3 / 4) | 2 | 2 | 2 | 0 | 2 | 0 |
| S0186 | 13 | 14 (10 / 2 / 2) | 2 | 1 | 0 | 1 | 2 | 0 |
| S0187 | 10 | 16 (11 / 1 / 4) | 2 | 3 | 0 | 0 | 2 | 0 |
| S0191 | 9 | 13 (6 / 2 / 5) | 1 | 1 | 0 | 2 | 3 | 0 |
| **Total** | **41** | **58 (35 / 8 / 15)** | **7** | **7** | **2** | **3** | **9** | **0** |

- **Coverage.** ALT extracts much more per source. Thirty-five ALT-only ideas are theory-relevant (authority, evidence, lifecycle, kernel boundary) and absent from BOOK. The largest gaps: S0098's role laws (no self-acceptance, verification does not repair, human acceptance, the evidence-provenance gap); S0186's status vocabulary, decision definition and evidence chain; S0187's in/out kernel lists; S0191's `.claude` ownership principle and its loops. BOOK is selective by design, and some of these ideas reach the book from other sources (for example the verification rule via S0097), but for these four sources it under-extracts.
- **Precision.** BOOK keeps the source's qualifiers better. ALT strengthens the source 7 times, almost all in the Claude records' "laws" ("must not be merged", "only if", "Extract, do not invent", "a mechanism found only in EKS is EKS's", "one aggregate is real"). BOOK strengthens twice, both minor (S0098: "where applicable", "architecture role").
- **Internal defects in the sources.** BOOK finds defects ALT misses: S0191's two evidence/observation orders, the PKS ✓ in an unreconstructed column, criterion 1's two-systems premise, and S0186's "PKS / EKS". ALT finds defects BOOK misses: the STARTED state absent from S0098's own list, and S0186's uncited evidence chain. Both find the stripped citations and S0186's prose-vs-rule tension.
- **Evidence base.** Many of ALT's strongest corrections (the workflow engine, the misattributed PKS quotation, observation-runtime use counts, the EP-01 plan) rest on files outside CORPUS-ALLOWED.tsv and could not be checked here.
- **Errors.** ALT 9. Most notable: R0098 misreads S0098 L354 and wrongly corrects ChatGPT. Both ChatGPT reviews (R0186, R0187) take the source's claims as their own. R0191's description of the ChatGPT and review files does not match the files on disk. BOOK 0 outstanding (the one prior error, the S0098 timestamp inference, is corrected in-book).

---

## Files opened

1. `ROOT/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (grep for four IDs, then for S0189)
2. `ROOT/docs/knowledgeos/brainstorming/20260819-104748-ai-engineering-lifecycle-five-responsibilities-governance.md` (S0098, full)
3. `ROOT/docs/knowledgeos/architecture/20260821_2032_EKS Current Architecture Baseline.md` (S0186, full)
4. `ROOT/docs/knowledgeos/brainstorming/20260821-2032-how-to-change-eks-into-knowledgeos-kernel.md` (S0187, full)
5. `ROOT/docs/knowledgeos/brainstorming/20260821-2108-how-to-integrate-current-eks-into-knowledgeos-kernel.md` (S0191, full)
6. `ROOT/docs/knowledgeos/brainstorming/20260801-1231-eks-current-architecture-baseline.md` (S0189 companion; L768–772, L920–924 only)
7. ALT R0098: `R0098.md`, `S0098-chatgpt.md`
8. ALT R0186: `R0186.md`, `S0186-chatgpt.md`, `R0186-chatgpt-review.md`
9. ALT R0187: `R0187.md`, `S0187-chatgpt.md`, `R0187-chatgpt-review.md`
10. ALT R0191: `R0191.md`, `S0191-chatgpt.md`, `R0191-chatgpt-review.md` (directory listed; `KnowledgeOS_Principal_DDD_Working_Context.md` and `diagrams/` not opened)
11. BOOK: `chapter_08/08.11-identity-across-a-continuation.md` (full); `08.27-eligibility-…md` (full); `08.28-the-kernel-is-a-mechanism-…md` (full); `08.61-confirmation-by-construction-…md` L50–57; `08.31-…md` L99, `08.132-…md` L3, `chapter_10/10.04-context-map.md` L41, L108 (context lines only); `chapter_00/TODO.md` L28; `06-theory/RESEARCH-PURPOSE.md` (first ~80 lines)

## Commands run (all read-only)

1. `grep -E` on CORPUS-ALLOWED.tsv for S0098/S0186/S0187/S0191; `ls -la` of the four ALT R folders; `grep -rn "<id>" <manuscript>/chapter_*` for each ID (cut to 300 chars).
2. `wc -l` on the four sources, all ALT files, §8.11/§8.27/§8.28.
3. `cat -n` (with blank-line filters and `cut`) of each source, ALT file and BOOK section; `sed -n` for specific line ranges.
4. `grep -c ' $'` / `grep -n ' $'` on S0186, S0187, S0191 (trailing-space lines); `sed -n … | cat -A` on S0187 L244–246, L302–304, L582–584.
5. `python3 -I -c` to print context around "S0187" in §8.132, §8.31 and 10.04 (after a ugrep complexity error on an equivalent `grep -o`).
6. `grep -P` on CORPUS-ALLOWED.tsv for S0189; `wc -l` and `sed -n` on S0189 L768–772, L920–924.
7. `mkdir -p` of the scratchpad `o8/` folder; this file written with the Write tool.

No git commands, no web access, no files modified in the repository. No review/, 00-access/, chronological-read/ or sealed/holdout/quarantine/P3B/_batch_input/knowledge_tranfer path was opened.
