# EKS-108: the manual Engineering Assignment Context experiment (plan, revision 2)

| Field | Value |
|---|---|
| **Status** | **APPROVED, revision 2** (the Principal, 2026-11-29: "Principal DDD Architect Review — EKS-108 Report"; "I follow the writing").<br>• **Q-3:** approved with Y-1 … Y-7.<br>• **Q-4:** evidence first. The EKS-104 case study is narrow, written by an independent author, and placed in the **evaluation after the experiment** (not T-0). Phase B is deferred.<br>• **Q-1:** option A (inside the EKS-100 cohort; the EAC is recorded in E-12).<br>• **Q-2:** candidates below; **the Principal chooses.** No infrastructure is authorised. |
| **Story** | `docs/knowledgeos/backlog/EKS-108-eks-publicdigit-engineering-assistance-model.md` |
| **Supersedes** | Revision 1 of this plan (`1c53bc0b4`): an assistance-model design. It is re-scoped to the experiment on the Principal's review of the gap analysis (2026-11-29). |
| **Risk tier** | **R0** for EKS-108's own work (documents only). The PublicDigit task used in the experiment carries **its own** story, plan and tier. |

Engineering briefing: skipped — not a product change (an EKS experiment design and a hand-written context document; no production code)

## 1. Direction (the Principal, 2026-11-29)
- **The gap analysis** (`docs/eks/architecture/brainstorming/20261127-1350-eks-vision-to-implementation-gap-analysis.md`) is accepted as the basis for the next architectural direction. It is **not** ratified as an architecture.
- **Working vision:** PKS knows the product; EKS knows how to engineer; AI agents use both; the Principal keeps architectural authority.
- **Next experiment:** a **manual, one-page Engineering Assignment Context (EAC)** for one real, bounded PublicDigit task. It is handed to a **fresh** implementing session and measured lightly. The Principal then reviews and decides.
- **Not authorised:** the Python context assembler, a registry, semantic search, a workflow engine, new enforcement hooks, EKS restructuring.

## 2. Senior DDD Architect review: agreements and disagreements

**Agreed:**
- intelligence before infrastructure;
- the EAC as an experiment, not a mandated document;
- the assembler explicitly not authorised;
- the session-injection problem kept separate;
- a fresh implementing session;
- a simple evidence table.

All of this is consistent with EKS-103's finding that delivery, not knowledge, is the gap (RC-1).

**Disagreements and refinements:**

| # | Point | Position |
|---|---|---|
| Y-1 | **"A separate, bounded work item"** | EKS-108, raised the same day and not yet approved, has the same direction. **It is re-scoped instead of duplicated.** The broader assistance-model design (revision 1 §2) is deferred until the experiment's evidence justifies it. |
| Y-2 | **EKS-100 cohort** | The EAC task is a PublicDigit task after D-444, so it falls inside EKS-100's cohort rule. Handing it an EAC changes what the agent receives. **This plan does not decide the conflict.**<br>• **Option A:** enter it as a cohort task, with the EAC recorded in E-12 (received / mechanism). This needs no amendment to EKS-100.<br>• **Option B:** exclude and mark it.<br>• **Option C:** wait until the cohort closes.<br>The Principal decides (Q-1). |
| Y-3 | **The comparison baseline is weak** | "Pilots 1 and 2" are two different, earlier tasks, so the comparison is illustrative, not controlled. The report must say so, and must not claim causality (the EKS-100 / EKS-87 line). EKS-100's retrospective baseline rows can be cited as extra context, not as a control. |
| Y-4 | **Two label systems** | The EAC's DECLARED / OBSERVED / EVALUATED / INFERRED / UNKNOWN follows the PKS vocabulary for **product facts**. The project's [V]/[I]/[H]/[R]/[P]/[D] stay for **engineering claims**. Each label system keeps one meaning. The EAC also gives each declaration's **source status verbatim** (for example, the decision record is "PROPOSED … not ratified"). An INFERRED item is never turned into DECLARED. |
| Y-5 | **The cost of the EAC itself** | If writing the EAC needs heavy discovery, the cost only moves from the implementing session to the EAC author. **EAC preparation effort is measured** as a metric (the Principal's criterion 6: "whether assembling it manually is too costly"). |
| Y-6 | **Author bias** | The EKS session writing the EAC has absorbed much context. Mitigations:<br>• the EAC cites sources, never memory;<br>• the implementing session is fresh, and the brief tells it to verify, not trust;<br>• **knowledge omissions** are recorded when the implementer finds a needed source the EAC missed. |
| Y-7 | **The session-injection measurement** | The analysis says 912 KB; EKS-103 measured about 983 KB later. It is the same problem (EKS-103 RC-1). It stays separate and does not block the experiment. |

## 3. The experiment
**E-1 Task selection.**
- One real, bounded PublicDigit task with its own approved story and plan.
- The gap analysis named "S-6 once DB-4 and the I-6 go exist, or the next D-411 slice".
- The Principal chooses (Q-2). The EKS session may list candidates from the roadmap and backlog if asked.

**E-2 Writing the EAC.** One page, in seven sections:
1. task and business outcome;
2. product architecture context (PKS: owning context, accepted decisions with status verbatim, invariants; sources cited, not copied);
3. current implementation evidence;
4. engineering guidance (EKS: only what is relevant);
5. architectural reasoning (options, the simplest adequate approach, risks);
6. scope and authority (exclusions, Principal decisions, stop conditions);
7. verification and evidence.

Labels follow Y-4. Preparation effort is recorded (Y-5).

**E-3 Delivery.** The EAC text goes **into the commission** of a fresh implementing session. Not a path alone: this is the channel EKS-104 showed works. The implementing session follows that task's own EP-01 plan as usual. EKS-108 does not alter the product workflow.

**E-4 Measurement.** One evidence table per task:

| # | Metric |
|---|---|
| 1 | Discovery effort |
| 2 | Architecture issues found before implementation |
| 3 | Principal round-trips |
| 4 | Plan revisions |
| 5 | Unnecessary rediscovery |
| 6 | Knowledge omissions |
| 7 | Implementation rework |
| 8 | The agent's usefulness assessment |
| 9 | EAC preparation effort |

Sources: the plan history, the review records, commit counts, the implementer's report and the Principal's judgement. **No new observation tooling.**

**E-5 Report.** The table, the comparison with its limitations (Y-3), and what was learned. **No claim of causality.** Then the Principal reviews and decides whether any EKS increment is justified.

## 3a. Q-2 task candidates (read-only examination, 2026-11-29)
**Source:** `docs/publicdigit/implementation-roadmap.md` §L (Phase 1, the first working journey). The master plan wins where it differs. Status as recorded there [V]; the latest decision row is D-448.

**Criteria (the Principal's):** real value; one bounded slice; architecture relevance; existing evidence; an observable outcome; manageable risk. Also needed: **not yet started**, so that the EAC can precede the implementer's discovery.

| # | Candidate | Roadmap state [V] | Fit | Note |
|---|---|---|---|---|
| **C-1** | **GB-5 / MEM-12: Membership read contract** (member and administrator reads of S2 facts) | `NEEDS_TACTICAL_DESIGN`; consumer request PBDIGIT-365; MEM-12 carries a record correction (M-S1 "never authorised") | **High architecture relevance.** This is the contract through which other contexts (Newsletter, Forum, the frontend) read membership authority, the Principal's own example. Knowledge is scattered (P-14, ID-05/D-365, the consumer requirements, the correction), which is **exactly what an EAC should help with**. | The dependency audit (D-438) challenges later gates "when planned", so whether S-5 needs GB-5 may itself be part of the task. It needs its own planning authorisation. |
| **C-2** | **S-2b: G-5 standing determination** (Governance) | `PLANNED_NOT_AUTHORISED`; a prerequisite of S-5 (termless rows) | **Bounded, with one main decision anchor (D-390).** Lower risk and a smaller EAC. | Less scattered knowledge, so the EAC's benefit may be less visible. It needs its own go. |
| C-3 | F1: root-level Forum | `NEEDS_TACTICAL_DESIGN`; D-445: posting plus the moderation minimum in **one slice**; topics open (Q-D4) | Architecture-relevant | **Not recommended:** too large and not yet bounded (an open question remains) |

**Excluded:**
- S-5 and S-7: `BLOCKED_BY_DEPENDENCY`.
- S-6c-2b and S-6e: deferred, or need a decision (Q-1 of D-416).
- S-3, S-4, GB-1, GB-4: already accepted.

**Engineering recommendation [R]:**
- **C-1** as the experiment task: it tests the EAC where knowledge retrieval matters most.
- **C-2** if the Principal prefers a smaller, lower-risk first run.
- Either way, the product task needs its own authorisation (its plan and go). EKS-108 authorises only the EAC and the measurement.

## 4. Deliverables of EKS-108
1. This plan (revision 2), once approved.
2. The EAC for the chosen task, committed under EKS documentation and placed via `doc-placement.php`.
3. The evidence table and the experiment report.
4. An independent read-only review of the report, recorded verbatim.
5. Story, CONTEXT and session-log updates.
6. A commit per step; stop at the Principal.

## 5. Task checklist (after approval and Q-1, Q-2)
- [ ] T-1 Write the EAC for the chosen task; record preparation effort; commit.
- [ ] T-2 The Principal (or the task's commissioning session) launches the fresh implementing session with the EAC in its commission. **EKS-108 does not implement the product task.**
- [ ] T-3 Collect the evidence table when the task reaches its review.
- [ ] T-4 Report; independent review; commit; stop.

## 6. Risks
| Risk | Mitigation |
|---|---|
| The EAC becomes a document factory | One task, one page; abandoned or changed if it does not help (the Principal's §6.B) |
| Contaminating EKS-100 | Q-1 |
| Over-reading n = 1 | Y-3: illustrative only |
| EAC errors steering the implementer wrongly | Sources are cited, and the implementer verifies them; omissions and errors are recorded as findings |

## 7. Open questions (Principal)
- **Q-1:** EKS-100: option A, B or C (Y-2)?
- **Q-2:** which task?
- **Q-3:** approve this revision with Y-1 … Y-7?
- **Q-4: sequencing conflict between two Principal texts of 2026-11-29.**
  - "EKS-104 closure — confirmed as the new baseline" proposes:
    - Phase A: assess EKS, with EKS-104 as the case study;
    - Phase B: design the EKS–PublicDigit boundary;
    - Phase C: a pilot on the Membership → Newsletter → Forum journey;
    - Phase D;
    - all as a new, separate investigation item.
  - The gap-analysis review ("intelligence before infrastructure") puts the manual EAC experiment on one task first, and defers architecture work until there is evidence.
  - **Engineering recommendation [R]:**
    - **Keep the EAC experiment first,** as this revision does.
    - **Add Phase A as a small retrospective case study inside EKS-108 (T-0),** written by an **independent reviewer**. The EKS session implemented EKS-104, so its own assessment would be a self-assessment.
    - **Defer Phase B** until the EAC evidence exists.
    - **Keep the pilot to one task** (Y-1 / X-5); the whole journey is too large to learn from.
    - **Open no new item** (ES-005.4: one direction, one item).
  - The Principal decides which text governs.

## Traceability
- The gap analysis of 2026-11-27.
- The Principal's review of it (2026-11-29).
- Revision 1 (`1c53bc0b4`).
- EKS-100, EKS-103 (RC-1), EKS-104 (delivery via commission text).
- R-101; ES-005.4.
