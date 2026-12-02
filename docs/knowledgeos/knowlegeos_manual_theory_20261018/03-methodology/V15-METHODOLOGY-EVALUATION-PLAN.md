# Evaluation of Rulebook v1.5 as a knowledge-reconstruction methodology: mandate plan

| Field | Value |
|---|---|
| Status | **Plan of the Governance Engineer, 2026-12-02**, on the Principal's mandate (decision record, addendum 2026-12-02T10:46:18Z; the adviser's text "Principal Mandate: Research and Evaluation of Rulebook v1.5 …", summarised there). Phase 1 may start; phases 2 and 3 wait for the evidence named in §4 |
| Question | Does v1.5 give the Professor an adequate method to discover, understand, connect, analyse and derive, and integrate the defensible knowledge of a source, and to correct itself? Where not: what is missing, on what evidence, and what change would help |
| Constraints | **v1.5 unchanged** and in force · **no v1.6 rule text** · **R-INT-01 not started** · **running span untouched** (S0622–S0646, X-1 second span: no question, request or brief goes to the Professor) · no new mandatory procedure · X-2 and X-3 not duplicated · speed and finding counts are not quality · completeness is not shown by compliance · facts, interpretations, hypotheses, recommendations and unknowns kept apart |
| Labels | [V] checked · [I] interpretation · [U] not established · [P] proposed |
| Check | `checks/check_v15_evaluation_mandate.py` (written first) |

## 1. Disagreements with the mandate, and how they are applied

1. **It overlaps R-INT-01 §1b.** R-INT-01's deliverables include a capability assessment, an evidence assessment of the existing tests and a gap analysis. Done here from documents and existing records, they are the same work. **Applied:** this mandate produces them; R-INT-01, if started, consumes them and keeps only its experimental part (a note added to R-INT-01 §2a). Nothing is done twice (ES-005.4).
2. **One capability model, not a second.** R-INT-01 §1b has four dimensions (Discovery, Understanding, Connection, Integration). The mandate adds **Analysis and derivation** and **Self-correction**. [I] Analysis and derivation is a new dimension: the Professor's own Ded and Int work on reconstructed knowledge, which Understanding (the author's reasoning) does not cover. Self-correction is not a sixth dimension of the same kind. It is a cycle that applies to each of the others, so the matrix gives it its own column across them. **Applied:** one model, extended, recorded in §2.
3. **One gap register, not a second.** Deliverable E is **not a second register**. It ranks the rows of `RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md` and proposes new rows there, under that register's update rule. Deliverable F is the set of revisions proposed for it.
4. **The C169 figure.** The mandate's "nine minutes for extraction" restates the GE's own figure wrongly. It was clock time from the start of reading to the draft commit (reading, reconstruction, drafting and checks), **not extraction time**. [V] The reading stamps record order, not duration (C167 and C168 window notes). Deliverable D uses the measurement plan's stages only.
5. **Method and model capability cannot be separated on this evidence.** [V] All 30 Chapter 8 commits since C162 carry one model's co-author trailer (Claude Opus 5.5). [I] The trailer is self-reported, so the sections were probably drafted by one model, and the reviewers come from one or two model families. A miss can therefore be a gap in the rule or a limit of the model applying it. **Applied:** "missing intellectual capability" is graded *hypothetical* unless a case shows both that the rule is absent and that the miss follows from that absence. Separating the two needs a comparison across methods or models, which is R-INT-01's or X-4's work, not this mandate's.
6. **Controlled experiments by source type** (short and dense, long and plain, complex relations) cannot run inside the reading lane: §3 reads in index order. Any such experiment runs on settled sources and a frozen copy outside the reading position, as R-INT-01 §1c requires. This mandate only proposes it (Deliverable G).
7. **"Maximum defensible knowledge"** (the mandate's final question) cannot be shown: completeness is OQ-1, open, and the mandate's own constraint 9 says so. **Applied:** the answer is "adequate / partly adequate / not adequate for …", supported by lower bounds and named cases, never a claim of maximum.
8. **Sequencing.** Deliverables C and D rest on the handover's tasks 1–4 (spot-check, X-2 case analysis, workload and X-1, X-3 evaluation), none of them done yet. **Applied:** only phase 1 (documentary) now, as the adviser advises. The spot-check stays first: its report is evidence for C.

Everything else in the mandate is agreed and planned below.

## 2. One capability model (R-INT-01 §1b, extended)

| Dimension | Source of the definition | Assessed through |
|---|---|---|
| Discovery | R-INT-01 §1b; mandate §4 D1 | omissions (X-3 classes, spot-check "omitted", coverage MISSING rows, P4) |
| Understanding | R-INT-01 §1b; mandate §4 D2 | mechanism misread, argument fragmented, distorted or narrowed (X-3, spot-check, reviews) |
| Connection | R-INT-01 §1b (RQ-14); mandate §4 D3 | relationship missed (X-3), relationships lost (spot-check), Across paragraphs |
| Analysis and derivation | mandate §4 D4 (added) | derivation overlooked (X-3), unsupported Ded or Int (reviews, spot-check), refutation adequacy |
| Integration | R-INT-01 §1b (RQ-08); mandate §4 D5 | home misapplied, contribution not integrated (X-3), unhomed entries, settlement defects (X-2) |
| Self-correction (across the five) | mandate §8 | self-found defects (for example C166's S0619 anchors), errata, R3 corrections, the seven-step cycle of mandate §8 |

For each cell, Deliverable B records how far v1.5 supports it: **explicit rule** (with section), **enabled but not structured**, **verified** (which instrument), **unverified**, or **absent**, each with its evidence. No numerical scores.

## 3. Reuse map: existing evidence each deliverable consumes

| Evidence | Owner / record | Consumed by |
|---|---|---|
| Rulebook v1.5 (whole), `REVIEWER-INSTRUCTIONS.md`, `RULEBOOK-v1.5-TRACEABILITY.tsv`, the operating basis (register §0) | the rulebook | A, B |
| Extraction plan §2b (four levels per kind), §3 (execution, verification and normative gaps) | `EXTRACTION-ASSESSMENT-PLAN-S0597-S0621.md` | B, C, E |
| Spot-check of S0601, S0613, S0620 | `00-access/consolidations/S0597-S0621/SPOT-CHECK-*` (pending) | C (Discovery, Understanding, Connection) |
| X-2 case analysis (8 defects, 11 candidates, failure mechanisms) | handover §3 item 2 (pending) | C (B: what the method detects), E (RQ-01) |
| X-3 evaluation (21 distinct misses, classes) | handover §3 item 4 (pending) | C (A: kinds and causes) |
| Workload and X-1, both spans; stage times | `MEASUREMENT-PLAN-S0597-S0621.md`; STAGE-EVENTS (handover §3 item 3, pending) | D |
| Planted gaps (P1–P4), check 20 agreement, GE audits | `PLANTED-GAP-RESULT.md`, `GE-AUDIT-FINDINGS-ANALYSIS.md`, `GE-RECONCILIATION.md` | C (B, D) |
| Window findings and settlements, C162–C168 (and the running span's settled windows, read only, not queried) | window `SETTLEMENT.md`, `WINDOW-FINDINGS-ANALYSIS.md` | C (C: drafting ahead of settlement; D: reviewer dependence) |
| Register RQ-01–RQ-14 | `RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md` | E, F |

The running span's records are read only after their windows settle, and nothing is asked of the Professor.

## 4. Deliverables and phases

| Deliverable | Content | Inputs (§3) | Phase |
|---|---|---|---|
| A | v1.5 methodology assessment: explicit methodology per area of the mandate §3A, each with its governing section; implicit intellectual work (mandate §3B) and whether v1.5 enables, structures, verifies or leaves it to judgement | rulebook, reviewer instructions, traceability | P1 |
| B | Capability matrix (§2): documentary column in P1; evidence column after C | A; then C | P1 |
| C | Evidence and defect analysis: missed knowledge and its mechanisms; what the method, the reviewers, or neither detected; drafting ahead of settlement (demonstrated, administrative or potential); reviewer dependence; validity and confounders (the clarification of 2026-12-02 not credited without evidence) | spot-check, X-2, X-3, plants, audits, settlements | P2 |
| D | Throughput and quality: the nine quantities of mandate §5 kept apart; what the records measure (clock, stage boundaries, tokens) and what they cannot (active reading, knowledge per unit); whether "defensible knowledge reconstructed per unit of effort, subject to independently verified quality" is defensible now, and if not, the evidence it needs | measurement plan, STAGE-EVENTS, X-1 | P2 |
| E | Gap ranking over the v1.6 register: each gap with its rule or absence, case, capability, consequence, grade (demonstrated / probable / hypothetical), class (§5) and remedy route | A–D | P3 |
| F | Recommendations for the register: each marked mandatory requirement, optional technique, verification or evaluation requirement, reviewer instructions, tooling, experimental hypothesis, or rejected | E | P3 |
| G | Principal decision package: the decisions, options, evidence and consequences; proposed experiments (§1 item 6) for approval only | E, F | P3 |

**Completion conditions.** P1: A and B's documentary column written, each claim traced to a section. P2: C and D written once the spot-check report, the X-2 case analysis, the workload figures and the X-3 evaluation exist (or the Principal decides to proceed without one, recorded). P3: E–G, then the register revisions proposed, applied only under its update rule. All deliverables go in one report, `V15-METHODOLOGY-EVALUATION.md`, one section per deliverable.

## 5. Classes and grades (fixed before the evidence)

- **Class of a finding (mandate §7):** methodology weakness · missing intellectual capability · verification weakness · review weakness · tool limitation · infrastructure limitation · measurement limitation · governance or coordination issue. Each gets an owner (Principal, GE, Professor, tool maintainer) and a remedy route. A tool defect (for example the Edit tool trimming trailing tabs; `close_source.py`'s counts) is not a reconstruction weakness.
- **Grade:** *demonstrated* (a concrete case in the records) · *probable* (several indications, no decisive case) · *hypothetical* (reasoned, no case). These match the register's standings and R-INT-01 §1c's evidence grades. No grade rises without its evidence.
- **Gap kind** as in the extraction plan §3: execution, verification, normative.
- [P] **Self-correction** is assessed against the mandate's seven-step cycle. Each step is marked present in v1.5 (section), present in practice (case), or absent. No new step is recommended without the problem it solves.

## 6. Progress

| Phase | State | Note |
|---|---|---|
| P1 documentary (A, B documentary) | not started | may start; after the spot-check commission's correction, which comes first |
| P2 evidence (C, D) | waiting | handover §3 items 1–4 |
| P3 synthesis (E, F, G) | waiting | P2 |

## 7. What this cannot establish

Completeness of any reconstruction (OQ-1) · that a weakness lies in the method rather than the model (§1 item 5) · generalisation beyond the source kinds read · reviewer correctness (agreement is not truth; reviewers are judged by plants and by the source) · any effect of the clarification of 2026-12-02 before X-1's second span is measured.

## Revisions

| Date | Change | Reason |
|---|---|---|
| 2026-12-02 | Opened | The Principal's mandate (addendum 2026-12-02T10:46:18Z) |
