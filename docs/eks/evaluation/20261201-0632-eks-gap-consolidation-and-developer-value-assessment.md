# EKS gap consolidation and developer-value assessment (Product → PKS → EKS → KnowledgeOS)

| | |
|---|---|
| **Status** | **INVESTIGATION REPORT, returned to the Principal.** It decides nothing, authorises nothing and changes no other file. It has not been independently reviewed; none was commissioned. |
| **Commission** | "Principal DDD Architect Commission — EKS Architecture Gap Consolidation and Missing Strategic DDD / Technical Design Plan" with the "Principal Mandate — Developer Value, Engineering Quality and EKS Worthiness" (2026-12-01). Applied **as bounded by the author's stated disagreements (§0)** |
| **Placement** | `php scripts/doc-placement.php --scope=cross-product --maturity=research` → **PENDING** (exit 2, ref ADR:OQ-2). Recorded as PENDING. The file follows the established EKS audit practice (`docs/eks/evaluation/`), which is not a registered root |
| **Labels** | [V] verified in this investigation · [D] documented in a repository record, not re-verified · [I] interpretation · [H] hypothesis · [U] unknown |

## 0. How the commission was applied (disagreements stated first)
1. **No fresh repository-wide audit.** Most of what the commission asks already exists as accepted or recorded baselines:
   - the system anatomy and registry reconciliation (**EKS-109 Round 1**, accepted as baseline P-109-1; RD-1 … RD-10, Q-R2-1 … Q-R2-6);
   - the functionability diagnosis (**EKS-103**, Gate 1 acted);
   - the operational effectiveness audit (2026-11-30, RC-A … RC-I);
   - the vision-to-implementation gap analysis (2026-11-27);
   - EKS-99 Q1 (revision 3.1).

   A new audit would duplicate them (ES-005.4). In particular, it would carry out **EKS-109 Round 2, which the Principal explicitly did not authorise** (P-109-1). This report therefore **consolidates and reconciles** those baselines, verifies only where a claim matters, and applies the value lens.
2. **The developer-value mandate is applied to this work too.** Six deliverables become **one report**, with the register in §5. A separate living register file is a Principal option (§9 P-7), not something created here.
3. **KnowledgeOS** is covered only through the accepted records outside the barred manual-theory lane:
   - BASELINE-002 and BASELINE-003;
   - ADR-AIP-01/03;
   - R-35;
   - EKS-109.

   The methodology freeze excludes KnowledgeOS proposals. KnowledgeOS gaps are reported, never redesigned.
4. **"EKS as a senior architect" is assessed within DEC-1.** EKS is deterministic and never interprets task text (DEC-1 §7.2). The architectural *reasoning* is done by the AI agent and by humans, with EKS supplying knowledge and checks. Assessing EKS mechanisms as if they should reason would reopen DEC-1, which is excluded.
5. **Developer-value evidence is thin, and the report says so.** There is one evaluated pilot (PBDIGIT-209), one developer disclosure (S-5) and plan-citation counts. EKS-100 (impact observation) has recorded **0 of 10** tasks. Every worthiness judgement below carries that confidence.

## 1. Executive Principal assessment
**Is further EKS development justified by its expected practical value to the developer?** **Selectively, yes. Broadly, no.**
- **Value demonstrated [D]:**
  - the risk-tier gate, cited in 14 of 20 plans and feeding the R3 Principal gate;
  - the DB-safety guard, which blocks live destructive commands (EKS-104) and protects the "sacred" development database;
  - governance recall in one case (D-331, PBDIGIT-209);
  - visibility since EKS-117.
- **Everything else is unproven or not operating.** That covers:
  - the briefing outside Membership;
  - LCOM4 delivery;
  - the edit-time reminders;
  - the principles registry, `commit_rule`, the learning loop and Cohesion C (RC-F);
  - consumption measurement (RC-I).

  Building more on top of these would be architecture for its own sake.

**The largest value item is not an EKS item at all [V].**
- The SessionStart injection meant to ground every session (CAP-01, BC-6, a platform capability) produced **985.5 KB in this session**. The harness cut it to a **2 KB preview**.
- Its inputs alone are about 995 KB: `.claude/MEMORY.md` 237 KB, `.claude/CONTEXT.md` 634 KB, `.claude/CONTEXT-publicdigit.md` 124 KB.
- The 2026-11-27 vision analysis recorded the same failure at 912 KB, with a fix ("inject a short index and pointers, not whole files"). **No backlog item exists, and it has grown.**
- It hits **every session, every day**, and silently removes the grounding that MEMORY and CONTEXT are meant to give.

**What should EKS focus on?**
1. Help the developer **at plan time** with what is already proven (the risk tier, governance recall), and make it reach the developer reliably: in worktrees (RC-E) and with the right context (RC-D).
2. **Prove value before building more**: run EKS-100 and the EKS-108 experiment.
3. **Retire or park what no one consumes** (RC-F).
4. Keep governance proportionate. The EKS-99 Q1 decision document needed four revisions and four reviews, which is a real cost [I] (GR-25).

**What is the smallest valuable roadmap?** See §8: six steps, two of them decisions only.

## 2. Method, sources and limits
- **Sources:**
  - the baselines in §0.1;
  - the BASELINE-002 capability map (`docs/knowledgeos/reviews/2026-08-17-KOS-ARCH-BASELINE-002-capability-map-v2.md`);
  - the ARB rulings log (R-101, R-102);
  - DEC-1;
  - the S2 contract;
  - the EKS backlog index (`docs/knowledgeos/backlog/00_index.md`);
  - the EKS code (`scripts/knowledgeos/governance/engineering_path/`);
  - `_meta/OWNERS`, `_meta/lifecycle.md`;
  - this session's SessionStart output.
- **Verified here [V]:**
  - the capability map rows;
  - EKS-109's status and its RD and Q-R2 lists;
  - the audit's RC table and effectiveness table;
  - the backlog statuses;
  - the file sizes;
  - the SessionStart truncation;
  - the absence of a backlog item for it;
  - the absence of any EKS mechanism in the capability map.
- **Not re-verified [D]:**
  - the counts inside those baselines (for example 28 classifier activations and the 14 of 20 plans);
  - PBDIGIT-209's recall and noise figures.
- **Limits:**
  - no new runs, no developer interviews, no outcome data;
  - the KnowledgeOS theory lane was not opened;
  - PublicDigit product architecture is out of scope except where it supplies PKS.

## 3. Current accepted state, by level
| Level | State | Evidence |
|---|---|---|
| **Strategic DDD** | **Largely established.** EKS is product-independent and PKS is product-owned (R-101). EKS supports PKS under human authority (R-102). DEC-1 defines the briefing. The KnowledgeOS capability map (CAP-01 … CAP-14) and bounded contexts BC-1 … BC-7 are accepted | [V][A] |
| **Strategic gap** | **EKS has no place in the accepted capability model.** The capability map (2026-08-17) predates the EKS engineering-path mechanisms and names none of them (0 matches for briefing or classifier). EKS-109 O-2: "EKS's relation to the accepted capability model is unrecorded". Q-R2-1, "is EKS part of the Engineering Platform, or a project-side tool?", is open | [V] |
| **Tactical design** | **Partly established.** DEC-1, the S2 contract, the refusal model, the K-1 conflict handling. The supply side (CAP-03) is pending EKS-99 Q1 | [V][D] |
| **Technical design** | **Established for what is built:** ports and adapters; 409 passing tests at the last run [D]; explicit refusal reasons; the per-clause verbatim check. **Missing:** worktree-aware adapters (RC-E); a local gate trigger (RC-G; AST-010 planned 2026-07-08 and never built, RD-4); consumption records (RC-I) | [V][D] |
| **Implementation** | built and tested: classifier, briefing, verbatim check, contribution record, DB-safety guard. Built but not operating: RC-F. Delivery broken: LCOM4 (RC-B) | [D] (audit §4) |
| **Verification** | strong unit and mutation testing for the EKS code. **No verification of outcome**: EKS-100 is at 0 of 10 | [D] |
| **Operational effectiveness** | see §1. The audit: "no evidence that the accepted architecture … cannot deliver its intended behaviour". The failures are delivery, supply and observability | [D] |
| **Governance** | **Heavy and working** for decisions (commissions, reviews, acts). **Thin** for ownership: 12 of 14 OWNERS domain rows are unassigned. Registry discipline lapsed after 2026-08-24 (EKS-109 O-4; RD-1, RD-2) | [V] |

## 4. Developer-value (worthiness) assessment of existing mechanisms
Disposition vocabulary as commissioned: keep · repair · improve · simplify · integrate · experiment · defer · retire · reject.

| Mechanism | Developer problem it solves | Evidence of value | Friction / cost | Disposition [R] |
|---|---|---|---|---|
| Risk classifier + tier in plans (EKS-77) | knowing when a plan or Principal gate is needed | **demonstrated** [D]: 14 of 20 plans cite the tier; R3 gate | low (one command) | **Keep.** Repair EKS-114 (symlink) only if it recurs: one review finding, no field occurrence [D] |
| DB-safety guard (EKS-104) | destroying the development database | **demonstrated** (live block) | near zero | **Keep. Repair EKS-106** (coverage gaps): a high-severity problem, cheap to fix |
| Briefing (DEC-1) | finding the decisions that govern a change | **one case** (D-331); 13 of 16 items noise; refused for 14 of 15 contexts | one command per context; noise to read | **Experiment** through the EKS-99 pilot (supply), not more engine work |
| Contribution record (EKS-117) | knowing what EKS contributed | in use (the S-5 developer disclosure, 2026-12-01) | none | **Keep** |
| Verbatim check (EKS-110) | delivering the operative clause | prevented a class of error (D-210) | none at use | **Keep.** EKS-111 only on recurrence |
| Briefing reminder hook (EKS-85) | forgetting the briefing | unverified ("whether it changed any plan") | low | **Defer.** Judge after EKS-100 |
| Markdown fidelity (EKS-116) | garbled output | hygiene; no field report [D] | — | **Defer** to the next briefing change |
| LCOM4 chain | cohesion drift | calculation only; delivery ineffective (RC-B) | high noise (4 of 2,071 classes pass R1) | **Defer** until EKS-101 decides. **Do not** repair delivery first |
| Edit-time reminders | — | "0 mentions after delivery"; dead in worktrees | interrupts | **Simplify or retire**, after RC-E is understood |
| Principles registry, `commit_rule`, learning loop, Cohesion C, structural lint (RC-F) | — | **none**: no consumer or trigger; `commit_rule` matches 0 of 200 commits | maintenance carrying cost | **Retire or park** (a decision per mechanism; §9 P-4) |
| Test-presence observation (pre-commit) | missing tests | advisory; missed 37 of 40 worktree commits (EKS-103 C-2) [D] | prints on every commit | **Repair via RC-E or retire** |
| Independent review by subagents | unchecked agent work | **demonstrated**: it caught real errors in every EKS-99 round and in EKS-110/113/115/117 | high per round | **Keep. Simplify** (GR-25) |
| SessionStart injection (CAP-01, platform) | session grounding | **currently broken** (985.5 KB → 2 KB) | it costs every session its context | **Repair first.** Platform-owned, not EKS (§9 P-1) |

## 5. Consolidated gap register
- **Ids:** no repository-wide gap-id convention exists. **GR-nn** is proposed as an index only; each row keeps its **source ids**, which stay authoritative.
- **Columns:**
  - **Lvl:** S strategic · T tactical · Te technical · Im implementation · Ve verification · Op operational · Go governance.
  - **Layer:** EKS · PKS · Platform (KnowledgeOS / CAP owner) · Product.

| GR | Source ids | Gap | Lvl | Layer | Ev | Status | Resolution path | Authority | Closure evidence | Value |
|---|---|---|---|---|---|---|---|---|---|---|
| GR-01 | RC-D; EKS-99; CAP-03 | knowledge supply not operating | T/Op | PKS + EKS | V | **pending decision** (rev 3.1) | decision → pilot | Principal | pilot AC-1 … AC-7 | high |
| GR-02 | D-331, D-210 | selection incompleteness | T | PKS | V | inside GR-01 (selection review) | via GR-01 | Principal | pilot AC-2 | high |
| GR-03 | audit §3a; DEC-1 §7.2 | briefing noise; the task text is ignored by design | T | EKS + PKS | D | open; granularity deferred (G-1 pilot) | evidence → contract decision | Principal | pilot noise figure | medium |
| GR-04 | OWNERS | 12 of 14 domain owners unassigned | Go | PKS | V | open | governance act (ID-9) | Principal / Knowledge Manager | rows filled | medium (blocks triggers) |
| GR-05 | K-1 | authority of the product decision record unresolved | Go | Product / PKS | V | open; carried | product decision | Principal | decision row | medium |
| GR-06 | RC-B; EKS-101 | LCOM4 delivery ineffective | Te/Op | EKS | V | decision in progress | decision, then repair | Principal | EKS-101 decided | low until decided |
| GR-07 | RC-E | adapters bound to the main checkout; worktrees missed | Te | EKS (+ platform hooks) | V | open; no story | design → implement | Principal | hooks and tests fire in a worktree | **high** (product work runs in worktrees) |
| GR-08 | RC-F | five mechanisms without a consumer | Im | EKS | V | open | **disposition** (retire / park / connect) | Principal | a disposition per mechanism | medium (carrying cost) |
| GR-09 | RC-G; RD-4 (AST-010) | gates run only on push | Te/Op | EKS / workflow | V | open | decision (local gate?) → design | Principal | gate runs before handover | medium |
| GR-10 | RC-I; EKS-100 | no consumption records; impact unmeasured (0 of 10) | Ve/Op | EKS | V | EKS-100 authorised, not progressing | **run EKS-100** before instrumenting | Principal | 10 rows recorded | **high** (all value claims depend on it) |
| GR-11 | audit §5 channel 2 | does CLAUDE.md text count as EKS delivery? | S/Op | EKS | D | open decision | decision | Principal | decision row | low effort, unblocks GR-10 |
| GR-12 | EKS-114 | classifier symlink inconsistency | Im | EKS | D | backlog | repair on recurrence | Principal | — | low |
| GR-13 | EKS-116 | Markdown code-span fidelity | Im | EKS | D | backlog | with the next briefing change | Principal | — | low |
| GR-14 | EKS-111 | verbatim-check id hardening | Im | EKS | D | backlog | on recurrence | Principal | — | low |
| GR-15 | EKS-95, EKS-96, EKS-98 | display shape, reminder wording, guide rollback | Im | EKS | D | planned/deferred, not authorised | leave | — | — | low |
| GR-16 | EKS-106, EKS-107 | DB-safety coverage gaps; testing-DB policy conflict | Im/Go | EKS + project | D | open | repair (106); policy decision (107) | Principal | tests pin the cases | **high** severity, low cost |
| GR-17 | EKS-109 RD-1 … RD-10 | the platform registry is stale; 9 hook commands unregistered | Go | Platform | V | baseline accepted; Round 2 not authorised | decide Round 2 scope | Principal / ARB | — | low for developers [I] |
| GR-18 | EKS-109 O-2, Q-R2-1 | **EKS is absent from the accepted capability model** | **S** | EKS / Platform | V | open | **bounded strategic decision** (SD-1) | Principal / ARB | an act mapping EKS | medium (clarity; it prevents duplication) |
| GR-19 | ADR-C3, Q-R2-3 | does registry-first bind hook wiring? | Go | Platform | D | open since 2026-08-17 | decision | ARB | — | low |
| GR-20 | ADR-C7, Q-R2-4, O-3 | home of CAP-11 (adversarial review); the subagent review practice is unmapped | S | Platform | D | open | defer | ARB | — | low |
| GR-21 | OB-3 | CAP-05 ownership ambiguity | Go | Platform | D | open, carried | defer | ARB | — | low |
| GR-22 | audit §5G | Governance Engineer scope | S | EKS | D | **new scope**, not a deficiency | defer | Principal | — | unproven |
| GR-23 | **SessionStart injection** (vision analysis §2, §5.1) | context injection about 985 KB, truncated to 2 KB; **no backlog item** | Te/Op | **Platform (CAP-01, BC-6)** + repository files | **V** | **unrecorded** | backlog item → small fix (index and pointers) | Principal | the injected size fits the harness limit and keeps its content | **highest** (every session) |
| GR-24 | EKS-108 | the engineering-assistance experiment, waiting at the Principal's task choice | Op | EKS | D | in progress, stalled | continue | Principal | EAC outcome recorded | high (it tests the "companion" vision) |
| GR-25 | EKS-99 rounds [I] | governance cost: a decision document needed 4 revisions and 4 reviews | Go | EKS process | I | observation | proportionate review rule (a decision) | Principal | — | medium |
| GR-26 | Principal review 2026-12-01 (architecture-style question) | is "Hexagonal + Clean + DDD" the right default, or is a lighter, complexity-earned style better? | S/T | **Product (PublicDigit)** | V | **an accepted product baseline exists:** the Hexagonal DDD baseline (Principal review 2026-11-13) and the architecture reference (ACCEPTED 2026-11-26, P-3 … P-6). `.claude/CLAUDE.md` already prescribes pragmatism ("Use Laravel for what Laravel is good at"; the "When to Apply Full Clean Architecture" table) | **not an EKS investigation** (R-101: product architecture is product-owned). Route to the PublicDigit lane only if there is evidence of friction. Evidence sources: the deviation inventory, the conformance review, deptrac, fitness tests | Principal (product) | a product decision, if reopened | unproven; reopening an accepted baseline needs friction evidence |
| — | RC-A → EKS-113; RC-C → EKS-115; RC-H → EKS-117; D-210 → EKS-110; context map → PBDIGIT-434; DB-safety stdin → EKS-104 | **resolved** | — | — | D | closed | — | — | accepted | — |

**Not gaps (excluded on purpose):** areas simply not investigated; KnowledgeOS theory questions; PublicDigit product architecture.

## 6. Strategic DDD: is more discovery needed?
**Complete and not to be reopened [A]:**
- EKS purpose and product independence;
- the EKS–PKS boundary (R-101, R-102);
- DEC-1;
- the BC-1 … BC-7 context set and the CAP-01 … CAP-14 map;
- the knowledge lifecycle and authority values;
- the S2 contract.

**Missing Strategic DDD discovery plan (justified items only):**

| SD | Question | Why it is unresolved | Constraints | Deliverable | Authority | Recommendation |
|---|---|---|---|---|---|---|
| **SD-1** | Where does EKS sit in the accepted capability model: which CAPs (or which new id, CAP-15 being next free) do the classifier, the briefing and the guard realise; and is EKS platform or project-side (Q-R2-1)? | The map predates EKS; EKS-109 O-2 | Capability Identity Invariant (one id, one owner); R-101; DEC-1; no reopening of BC-1 … BC-7 | one mapping act proposal (one page) | Principal / ARB | **Discover, bounded.** It is mostly a mapping decision, not discovery |
| SD-2 | Governance Engineer mandate (GR-22) | new scope; the mandate sits in the barred lane | the freeze | — | Principal | **Defer** until there is evidence of need |
| SD-3 | CAP-11 home (GR-20) | ADR-C7 open | — | — | ARB | **Defer**; there is no developer impact |

**Not to be discovered:** knowledge supply (EKS-99 has it), measurement (EKS-100 has it), local gates (a bounded design decision, not strategic).

## 7. Missing tactical and technical design plan (justified items only; none authorised)
| TD | Gap | Design question | Exclusions | Artefact | Authority | Recommendation |
|---|---|---|---|---|---|---|
| **TD-1** | GR-23 | how to make the SessionStart injection fit the harness limit (an index plus pointers; per-lane routing) without losing what MEMORY and CONTEXT must convey | no content deletion; no CAP-01 redesign | a short design note, then a backlog story | Principal (platform owner) | **Do first** |
| **TD-2** | GR-07 | how hooks and git adapters resolve the work tree they run in | no new hook types | design + RED test list | Principal | **Do** (high reach) |
| TD-3 | GR-09 | should gates run at handover or locally, and how (AST-010 was planned)? | no CI redesign | decision note | Principal | after TD-2 |
| TD-4 | GR-10 | what record of consumption is worth keeping | **only after** EKS-100 shows what must be measured; channel 2 decided | — | Principal | **wait** |
| — | GR-06 | LCOM4 delivery | — | — | — | waits for EKS-101 |
| — | GR-08 | RC-F mechanisms | no design: a disposition decision | — | — | §9 P-4 |

## 8. Recommended work sequence (value-based; nothing here is authorised)
1. **Decide EKS-99 Q1** (revision 3.1). Existing work; decision only.
2. **Create a backlog item for GR-23 and do TD-1.** It has the widest reach and is cheap. Platform-owned; it needs the Principal's go.
3. **Run what measures value:** EKS-100 (authorised, at 0 of 10) and the EKS-108 task choice. Decide channel 2 (GR-11), because it decides what EKS-100 counts.
4. **Repair the reach of what works:** TD-2 (worktrees, RC-E), then EKS-106 (DB-safety coverage).
5. **Dispose of what no one uses:** a retire / park / connect decision per RC-F mechanism (GR-08).
6. **Then, on evidence:** the EKS-99 pilot; SD-1 (mapping EKS into the capability model); TD-3; EKS-101 → LCOM4.

**Deferred:** SD-2, SD-3, GR-12 … GR-15, GR-17, GR-19 … GR-21.
**Not to be undertaken now:** new EKS capabilities, agents or instrumentation; a broad strategic round; EKS-109 Round 2 as a whole.

## 9. Principal decision briefing
**Established:** the strategy, the EKS–PKS boundary, the briefing engine, the risk tier, the DB guard and visibility.
**Missing:** supply (GR-01), reach in worktrees (GR-07), outcome evidence (GR-10), EKS's place in the capability model (GR-18), and working session grounding (GR-23).

**Decisions requested (each separable):**
- **P-1:** authorise a backlog item and a design note for GR-23 / TD-1, the SessionStart injection. It is platform-owned; this report only recommends.
- **P-2:** decide EKS-99 Q1.
- **P-3:** restart EKS-100 and pick the EKS-108 task; decide channel 2.
- **P-4:** for each RC-F mechanism, decide whether to retire, park or connect it.
- **P-5:** authorise TD-2 (worktree reach), then EKS-106.
- **P-6:** SD-1, a one-page proposal for mapping EKS into the capability model: authorise or defer.
- **P-7:** keep this register inside this report, or create a living register file (placement is PENDING, so that needs a placement ruling).
- **P-8:** set a proportionate review rule for documents (GR-25). For example: one independent review, plus one focused re-check only on new major findings.

**Do not reopen:** DEC-1, R-101, R-102, S2, the lifecycle, BC-1 … BC-7.

**Risk of proceeding without this:**
- every session continues without its intended grounding (GR-23);
- EKS investment continues without any outcome evidence (GR-10);
- unused mechanisms keep costing maintenance (GR-08).

## 10. Confirmation
- **Created:** this report only. No other file was created or modified. Commit: see the git log.
- **Not done:** no implementation, discovery, design, registry, hook, settings, backlog or `.claude/CLAUDE.md` change, and no KnowledgeOS lane access.
- **Not reviewed independently:** the [D] counts are taken from their baselines.
