# Evaluation of Rulebook v1.5 as a knowledge-reconstruction methodology: mandate plan

| Field | Value |
|---|---|
| Status | **Plan of the Governance Engineer, 2026-12-02; accepted by the Principal (addendum 2026-12-02T10:54:46Z)**, on the Principal's mandate (decision record, addendum 2026-12-02T10:46:18Z; the adviser's text "Principal Mandate: Research and Evaluation of Rulebook v1.5 …", summarised there). Phase 1 may start; phases 2 and 3 wait for the evidence named in §4 |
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

**On the administrative-efficiency addition (mandate §14; addendum 2026-12-02T10:48:50Z):**

9. **The question is already asked.** `MEASUREMENT-PLAN-S0597-S0621.md` §2 classes every stage as intellectual, verification or procedural, and its §3 item 3 asks for avoidable overhead. Register **RQ-11** ("procedural work may be displacing intellectual research", test only) is the same requirement. **Applied:** H consumes the stage classes and the workload figures. The register carries H's results under RQ-11, with no new row. The five value classes (§5a) are a second axis, per requirement, not a second taxonomy of stages.
10. **The AI / machine / human split is a performer axis, not a new direction.** [I] It says who should do a piece of work: AI intellectual work, machine work or human governance. It is orthogonal to the capability model (§2), which says what the work achieves, so it is kept apart from it. The Principal decided direction A; this split is the adviser's refinement of it. It is recorded as the hypothesis H tests under RQ-11, not as a decided v1.6 direction.
11. **"Automate deterministic checks" has a measured cost in this lane.** [V] The qualifier tool's Part A produced 59 false alarms in 63 dispositions (RQ-10). The quote check misses house-form quotes (C166 window notes). `close_source.py` miscounts branch-only sources. The Edit tool trims trailing tabs in TSVs. Disposing of false alarms spends AI tokens. **Applied:** every automation proposal states the tool's **measured error rate** (or "not measured") and the cost of disposing of its output.
12. **The governance records are in scope too, not only the Professor's method.** [V] The decision record is 267 KB, `.claude/CONTEXT.md` 645 KB and `MEMORY.md` 237 KB. The session-start hook injects only a truncated preview of them. **Applied:** H also assesses the GE's and the lane's governance records (handovers, CONTEXT entries, session logs, the decision record's form), under the same five classes.
13. **Costs may be estimated only.** Tokens per stage need the sessions' usage fields. [U] The GE's access to the Professor's transcripts is not yet shown (measurement plan, sources). **Applied:** every cost is labelled measured or estimated, with its method. Where neither exists, the field says "not measured".

Everything else in the mandate and its §14 is agreed and planned below. In particular, there is **no simplification of the running method**: every simplification is a recommendation to the Principal.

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
| H | Administrative efficiency assessment (mandate §14): inventory of administrative requirements in v1.5, the reviewer instructions, the tools and the governance records, each with its origin (`RULEBOOK-v1.5-TRACEABILITY.tsv`), value class and performer (§5a) in P1; costs from the measurement plan's stage figures in P2; simplifications with the eight fields in P3, feeding E, F and G | rulebook, traceability, reviewer instructions, tool records, governance records; measurement plan, STAGE-EVENTS | P1 |

**Completion conditions.** P1: A and B's documentary column written, each claim traced to a section. P2: C and D written once the spot-check report, the X-2 case analysis, the workload figures and the X-3 evaluation exist (or the Principal decides to proceed without one, recorded). P3: E–G, then the register revisions proposed, applied only under its update rule. All deliverables go in one report, `V15-METHODOLOGY-EVALUATION.md`, one section per deliverable.

## 5. Classes and grades (fixed before the evidence)

- **Class of a finding (mandate §7):** methodology weakness · missing intellectual capability · verification weakness · review weakness · tool limitation · infrastructure limitation · measurement limitation · governance or coordination issue. Each gets an owner (Principal, GE, Professor, tool maintainer) and a remedy route. A tool defect (for example the Edit tool trimming trailing tabs; `close_source.py`'s counts) is not a reconstruction weakness.
- **Grade:** *demonstrated* (a concrete case in the records) · *probable* (several indications, no decisive case) · *hypothetical* (reasoned, no case). These match the register's standings and R-INT-01 §1c's evidence grades. No grade rises without its evidence.
- **Gap kind** as in the extraction plan §3: execution, verification, normative.
- [P] **Self-correction** is assessed against the mandate's seven-step cycle. Each step is marked present in v1.5 (section), present in practice (case), or absent. No new step is recommended without the problem it solves.

## 5a. Administrative efficiency (Deliverable H; fixed before the evidence)

- **Value class of each administrative requirement:** **essential control** (protects quality, provenance, verification or governance) · **useful administration** (of value, could be simplified) · **redundant administration** (duplicates an existing control or record) · **automatable administration** (deterministic work a tool can do) · **unnecessary overhead** (no demonstrated value). The protection a requirement gives is established first, from its origin in the traceability file and the failure it was introduced against. Token cost alone never justifies removal.
- **Performer axis** (§1 item 10, a hypothesis under RQ-11): **AI intellectual work** (understanding, discovery, reasoning, analysis, integration) · **machine work** (formats, references, counts, missing fields, generated reports) · **human governance** (method changes, important disputes, Principal decisions). Each requirement is marked with the performer that does it now and the one that should.
- **Eight fields per proposed simplification:** existing requirement · current cost (measured or estimated, with the method) · purpose and protection · proposed simplification · expected benefit · risk introduced · safeguards retained · route (v1.6 rule change, reviewer instructions, tooling, or documentation).
- **Safeguards never traded:** source fidelity · provenance · qualifiers and uncertainty · important evidence · independent verification where justified · correction history · decision traceability · the Principal's authority.
- **Ordering:** proposals that lower overhead and keep or improve quality come first; a shorter procedure that weakens a safeguard is reported as a trade-off, never as a saving.
- **One home.** Administrative efficiency is assessed in H only: A points to H for each requirement's value class and does not repeat it, and E ranks H's results under RQ-11.
- **System level** (addendum 2026-12-02T10:54:46Z). The unit of assessment is the whole research system:
  - the Professor's procedures;
  - the GE's governance procedures;
  - the Principal's coordination (relays, decisions asked for);
  - the repository records;
  - the tools and verification infrastructure;
  - session context and handovers (what reaches a session, what is repeated, what must be rebuilt).

  Each simplification states its **cost displacement**: the change for each role. A saving for one role that moves the cost to another is reported as a move, not a gain.
- **Net benefit of an automation** = manual effort avoided − execution cost − error-correction cost. This is a conceptual model, **not a measured metric**, until its terms are measured. The change in **detection quality** (defects missed or newly caught) is reported beside it, never netted into it.
- **Units.** Tokens, minutes, verification effort and human attention are reported per role, each in its own unit. There is **no single figure** unless the Principal sets a conversion. The Principal's coordination is not recorded, so its figures are proxies, labelled estimated.

## 5b. Cause of a failure (addendum 2026-12-02T10:54:46Z; fixed before the evidence)

Every failure case gets a cause, one or more of:
1. **the method does not support** the capability → a **normative gap** (extraction plan §3);
2. **the model did not execute** what the method supports → an **execution gap**;
3. **the tool or infrastructure prevented** it → a tool or infrastructure limitation (§5);
4. **the evidence is insufficient** to tell → a **verification gap**, or the cause left open.

Causes may combine; the record names the primary one and any contributing ones. **One case does not establish** a general deficiency of the method: that needs repeated cases or a demonstrated mechanism, and is graded accordingly (§5). [I] On this evidence, most cases are expected to stay at cause 4 between causes 1 and 2 (§1 item 5).

**Phase 1 boundary.** Every finding of phase 1 (A, B's documentary column, H's inventory) is labelled **documentary, provisional**. It states what the text of v1.5 requires or enables, never how the research performed, until phases 2 and 3 bring the evidence.

## 6. Progress

| Phase | State | Note |
|---|---|---|
| P1 documentary (A, B documentary, H inventory) | done, documentary, provisional | `V15-METHODOLOGY-EVALUATION.md` A, B, H |
| P2 evidence (C, D) | in progress | C1 spot-check entered and verified by the GE; C2 X-2 case analysis entered; workload and X-1 (D), X-3 to come (handover §3 items 3–4) |
| P3 synthesis (E, F, G) | waiting | P2 |

## 7. What this cannot establish

Completeness of any reconstruction (OQ-1) · that a weakness lies in the method rather than the model (§1 item 5) · generalisation beyond the source kinds read · reviewer correctness (agreement is not truth; reviewers are judged by plants and by the source) · any effect of the clarification of 2026-12-02 before X-1's second span is measured.

## Revisions

| Date | Change | Reason |
|---|---|---|
| 2026-12-02 | Opened | The Principal's mandate (addendum 2026-12-02T10:46:18Z) |
| 2026-12-02 | Administrative efficiency added: §1 items 9–13, Deliverable H, §5a | The Principal's addition (addendum 2026-12-02T10:48:50Z) |
| 2026-12-02 | Plan accepted; §5a one home, system level, net benefit and units; §5b cause of a failure and the phase 1 boundary | The Principal's acceptance with clarifications (addendum 2026-12-02T10:54:46Z) |
| 2026-12-02 | §6 progress: P1 done; P2 in progress | Status only; no change to the plan's content |
| 2026-12-02 | §6 progress: C1 verified, C2 entered | Status only |
