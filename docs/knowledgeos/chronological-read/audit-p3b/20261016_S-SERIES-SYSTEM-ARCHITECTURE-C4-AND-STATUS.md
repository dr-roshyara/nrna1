# S-Series research system: status, remaining work, C4/DDD architecture and implementation proposal (2026-10-16)

> # ⛔ ANALYSIS AND PROPOSAL — NOT APPROVED, AUTHORIZES NOTHING

| | |
|---|---|
| **Kind** | Status analysis, remaining-work list, an architecture *description* (C4 + DDD) of the S-Series research system, and an implementation **proposal** for one of its unbuilt parts (the verdict engine). It is not a theory, not a protocol change, not an EP-01 plan approval |
| **Requested by** | the human, 2026-10-16: "analyse first how far we are now and write the rest of the todos … define the whole architecture of the knowledgeos architecture. C4 modelle might be important … suggest the implementation part in detail" |
| **Governing** | ARCH = `prompts/KNOWLEDGEOS-RESEARCH-ARCHITECTURE.md` v1.2 (FROZEN). This document **consumes** ARCH and does not restate or change it (ARCH §9, ACL-3). Where it proposes something new, it is labelled **PROPOSAL** |
| **Inputs read** | ARCH v1.2 (full); PROD governance log entry titles G-LOG-0100…0140 and the bodies of 0117, 0138, 0139, 0140; `.claude/S-SERIES-TODO.md`; `.claude/CONTEXT.md` (S-Series block); R7 design-repair record (module list); theory-track protocol v1 (outline); verdict-criteria v1.7/v1.8 and the 2026-10-15 design assessment; script **file names** under `chronological-read/scripts/`. **Not read:** corpus, S5 data or outputs, batch inputs, ledgers (including `research/RESEARCH-LEDGER.md`), witness archives, hold-out or seal-list contents, F-Series material |

Labels: **FACT** (cited), **DERIVED**, **PROPOSAL**, **HUMAN** (a decision the documents cannot settle).

---

## 0. Which "KnowledgeOS architecture"? Two different things

| | (A) **The S-Series research system** | (B) **The KnowledgeOS product / theory architecture** |
|---|---|---|
| What it is | the machinery that reconstructs evidence from the corpus, recovers and attacks a theory, and computes a verdict | the architecture of a system that would *implement* a validated KnowledgeOS theory |
| Status | partly frozen (ARCH v1.2, R7, Freeze 1/2, prereg_v2), partly unbuilt | **does not exist and cannot be designed yet**. The theory is "unknown: neither supported nor disproved" (TODO l.39); 0 of 1,975 S5 labels are measured (TODO l.38) |
| Rule | ARCH §1–§8 | ARCH §3 and RA-4: Layer 5 ("validated → canonical → specification → implementation") **is unreachable from both research contexts** and requires a governance act. TODO "Final": the "implementation architecture [is] derived from the validated theory" |

**Consequence (DERIVED).** Designing (B) now would be construction before evidence, which is the error class ARCH §4 and ACL-3 exist to prevent. It would also pre-empt the verdict, whose possible outcomes include NO COHERENT THEORY FOUND. This document therefore:
- gives the full C4/DDD architecture of **(A)** (§3–§5);
- for (B), fixes only the **derivation method** by which a product architecture will be obtained if, and only if, a ROBUST verdict is adopted and canonicalized (§7);
- notes that a separate F-Series lane runs its own architecture work (CONTEXT.md). This session does not read it (standing S-Series-only rule). How the two lanes relate is a human question (§8, H-A3).

---

## 1. Where we are (status analysis, 2026-10-16)

### 1.1 Component states (no percentages; ARCH RA-12 forbids a static notion of progress)

| Component | State | Evidence |
|---|---|---|
| Discovery P1, P2, P3a | DONE | TODO l.33 |
| Research architecture | FROZEN v1.2 | ARCH header |
| Measurement design | FROZEN (Freeze 1 G-LOG-0094; Freeze 2 G-LOG-0103) | GL |
| Pre-registration | prereg_v2 FROZEN (G-LOG-0137); confirmatory {H1, H2, H4}, Holm α = 0.05 | GL |
| Execution machinery R7 | implemented, accepted (G-LOG-0092), production-activated (G-LOG-0102), v2.8.1 | GL, TODO |
| S5 canary | FAILED 11/11 (measurement-contract defect; 0 labels). The machinery held | TODO l.133-137 |
| Canary repair | package v4.1 fork H approved (G-LOG-0110); adjudication table (G-LOG-0111); rehearsal run-1 FAILED (G-LOG-0113); run-2 FAILED before dispatch (G-LOG-0116); **run-3 approved at G2 (G-LOG-0117), execution DEFERRED**; quiet period and PREFLIGHT-OK pending | GL |
| Accepted S5 measurements | **0 of 1,975 labels** | TODO l.38 |
| Theory track | protocol DRAFT v1 (G-LOG-0139); T-0/T-1 pending; O1 in force | GL |
| ETR engineering | authorized in principle (D-ETR-0, G-LOG-0125); no EP-01 plan yet | TODO l.188 |
| Verdict criteria | v1.8 (B-core, sha `469fddca…`) PASS-WITH-MINOR-FIX after a full adversarial review, all fixes applied; NM-1 and NM-2 cured; **not yet adoptable**: the N-a/C-4 decision and the naming of the carried limitations are pending | REVIEW record round 11 |
| H-19 hold-out | SEALED; seal breach recorded (P3B-ESC-0001); S5c PROHIBITED | GL l.848 |
| Theory | **unknown** | — |

### 1.2 Distance to the goal (DERIVED)

All the **governance and design** prerequisites for collecting evidence are frozen or nearly so. **No scientific evidence exists yet.** Every step that produces evidence lies ahead:
- the rehearsal (run-3);
- G3–G5;
- the counted canary;
- S5 (396 batches);
- S5a/S5b;
- the P3b terminal reconstruction;
- the recovery pass;
- the hypothesis tests;
- formalization;
- the attack;
- the H-19 ruling;
- the verdict.

The scientific design is now front-loaded: the verdict criteria and V-1…V-13 must be settled **before any S5 data** (OP l.191; G-LOG-0140), so they sit **on the critical path ahead of S5 authorization**. They do not block run-3, which is non-counting and synthetic.

The present outcome is fixed: the only reachable outcome is `OPEN — INSUFFICIENT EVIDENCE`, with codes `STAGE`, `CRITERIA` and `SCORING-UNAVAILABLE` (v1.7 §7.5).

### 1.3 Discrepancies found

- `.claude/S-SERIES-TODO.md` header says "current as of 2026-10-01", and its 2026-10-01 critical path still shows items 3–9 open although G-LOG-0110…0117 discharged or reshaped them. §2 below is the replacement list. Per ARCH RA-12, it is a view **recomputed from state**, not an authority.

---

## 2. Remaining work (recomputed from the governance state; 👤 = human gate)

Ordered by dependency. Lanes can run in parallel only where stated. **Nothing here is authorized by this list.**

### Lane M — measurement (the evidence floor)
- [ ] M1 👤 run-3 launch conditions: quiet period (every Claude/IDE/git session on PROD and its worktrees stopped, F-Series included), `PREFLIGHT-OK` (G-LOG-0117)
- [ ] M2 run-3 (non-counting rehearsal OB9100-r3) → independent evaluation → evidence commit
- [ ] M3 👤 G3: G-01 allowed mention; the 48 PENDING annex clauses; registration of the three reader strings; the R1 prompt block; adoption of the r5 environment for production; separating engineering and F-Series checkouts from PROD's `.git`
- [ ] M4 👤 contract text sha + code commit → production rebind (old critical path item 10)
- [ ] M5 👤 disclosed attempt re-registration + counted canary (OB0012 attempt 3, OB0114 attempt 2) → evaluate (items 11–12)
- [ ] M6 👤 authorize full S5 (needs M5 **and** Lane V adopted, see below)
- [ ] M7 S5: 396 batches / 1,975 labels → per batch VERIFIED → §21 AUDITED → H-06 ACCEPTED
- [ ] M8 EP-01 statistical analysis (θ_D, θ_A, E-3); pre-registered probability audit before the P4 hand-off

### Lane V — verdict criteria (must finish before any S5 data)
- [x] V-a v1.8 (B-core) drafted, fully reviewed (PASS-WITH-MINOR-FIX, fixes applied), 2026-10-16
- [ ] V-a2 👤 N-a/C-4: (a) a minimal binding-audit rule (its own authorization) or (b) acceptance with mandatory disclosure, before any S5 data
- [ ] V-b 👤 decide what to do with the open procedural items of v1.8 §22.3 (D-A, D-B, N-c/B-2, C-1, C-4, …): carry as declared limitations, or commission a separate procedural-integrity design (see §6)
- [ ] V-c 👤 V-12 (extent of "S5 data", whether the search counted as "access"), V-13 ((α)/(β), O1 reading)
- [ ] V-d 👤 V-1 (adopt the three outcomes), then V-2…V-11, one at a time
- [ ] V-e 👤 studies by separate acts: V-5 (θ_D adequacy), V-8 (R2 precision), V-9 (generation sensitivity), V-10 (b), V-11 (a new prereg version)
- [ ] V-f 👤 the adoption act for the criteria (version + sha)

### Lane T — theory track and early theory recovery (optional route; O1 in force)
- [ ] T-a 👤 T-0 (adopt the protocol, carve-out form) and T-1 route (a act / b P3b amendment / c keep O1)
- [ ] T-b if a route is chosen: protocol v1.1 (notes A–E), then T-5…T-7
- [ ] T-c ETR-ENG: EP-01 plan → 👤 approval → tooling outside PROD's `.git` (paused during the run-3 quiet period)

### Lane R — reconstruction and recovery (after S5 data)
- [ ] R1 S5a/S5b passes; 66 hubs ESCALATED; H-02 handling; P3b terminal predicate (§23) → reconciliation → P4 hand-off
- [ ] R2 Research dataset G = (V, E, τ, ρ, p) + observation-process model (C1)
- [ ] R3 Track B pass 1: confirmatory H1, H2, H4 (Holm); exploratory H3, H5 (BH)
- [ ] R4 👤 the recovery charter (after S5b, per O1/G-LOG-0028, or as V-13 rules), then the recovery pass → **E_close** (hashed candidate manifest + GL record)
- [ ] R5 Formalization (simplest adequate structure) + counterexample search + competing models incl. Model 0
- [ ] R6 Verdict computation under the adopted criteria → independent reproduction (R5/N6)

### Lane H — hold-out and verdict
- [ ] H1 👤 the ADD §6 ruling after the seal breach (scoreable or not); S5c only by a separate act
- [ ] H2 if authorized: S5c scoring against the FROZEN candidates (one unseal, no changes after)
- [ ] H3 👤 J4: adopt or reject the computed outcome → the final readable report (ROBUST / NCTF / OPEN with codes)
- [ ] H4 👤 only after a ROBUST verdict: canonicalization act (Layer 5) → theory specification → product architecture (§7)

### Lane G — governance and hygiene (no research dependency)
- [ ] G1 hash-chain the governance log (backlog, TODO l.130)
- [ ] G2 👤 R-5: clean up the 5 misrouted READ-LOG files in the ansible repo
- [ ] G3 👤 push decision for local commits (nothing pushed)
- [ ] G4 refresh the TODO header and its 2026-10-01 critical path (state view only)
- [ ] G5 RI-1 stays DEFERRED; reopen only on its G-LOG-0089 conditions

---

## 3. C4 model of the S-Series research system (description of the existing system + the unbuilt parts, marked)

### 3.1 Level 1 — System context

```mermaid
C4Context
title S-Series research system — system context
Person(owner, "Human project owner (Principal)", "Sole decider: every gate, freeze, unseal, adoption (J4)")
System(rs, "S-Series research system", "Reconstructs evidence, recovers and attacks a theory, computes a verdict")
System_Ext(corpus, "Corpus (Layer 1)", "Immutable source; nobody owns it (ARCH §3, RA-1)")
System_Ext(holdout, "H-19 hold-out", "Sealed corroboration set; seal breach recorded; S5c prohibited")
System_Ext(llm, "Model runtime (Claude Code harness)", "Orchestrator, worker, reader and reviewer sessions; harness transcript = execution witness (Model D, ADR-R7-01)")
System_Ext(git, "Git repositories", "PROD (knowelegeos-modelling) and worktree W (s-series/s5-r7-v29-repair); nothing pushed")
System_Ext(flane, "F-Series lane", "Concurrent research lane; separate; quiet-period conflicts (G-LOG-0116)")
Rel(owner, rs, "Governance acts, gates, rulings", "governance log")
Rel(rs, corpus, "Reads only through the seal-aware, default-deny reader", "I(run)")
Rel(rs, holdout, "No access until a separate act (one unseal)")
Rel(rs, llm, "Dispatches agents; witness = harness transcript")
Rel(rs, git, "Commits records; frozen artifacts by sha256")
Rel(flane, git, "Shares PROD .git (risk)")
```

### 3.2 Level 2 — Containers

```mermaid
C4Container
title S-Series research system — containers
Person(owner, "Principal")
System_Boundary(rs, "S-Series research system") {
  ContainerDb(gl, "Governance log", "Markdown, append-only (no hash chain yet)", "Human acts G-LOG-nnnn; the control plane (RA-16)")
  ContainerDb(protocols, "Protocols and contracts", "Markdown, frozen by sha256", "OP, ARCH v1.2, P3b v1.7, ADD v1.5, R7 addenda, B1, EP-01, prereg_v2")
  Container(reader, "Content resolver / reader", "Python p3b_read_source.py", "Seal-aware, default-deny reads within I(run); READ-LOG")
  Container(s5, "S5 execution engine (R7)", "Python p3b_s5_r7_*.py", "Plans, dispatch, witness, evidence, reconstruction, stats, verify; layered verdict BATCH-PASS")
  ContainerDb(state, "Production state and ledgers", "JSON/JSONL", "Batch states, plans, ledgers (not read by this document)")
  ContainerDb(archive, "Witness archive", "Files outside the repository", "Harness transcripts per run")
  Container(rehearsal, "Rehearsal environment", "Isolated BASE + scripts", "Non-counting synthetic runs OB9100-rN")
  Container(analysis, "Statistical analysis", "Python research/prereg_v2.py + tests", "Model 0, Holm/BH, NR-P; R1/R2")
  Container(recon, "Reconciliation (S5a/S5b, P3b terminal)", "UNBUILT / protocol only", "Object-level reconstruction; the Reconstruction Package (Published Language)")
  Container(recovery, "Theory recovery workspace", "UNBUILT; theory track DRAFT", "Recovery pass; candidate manifest; formalization; attack")
  Container(verdict, "Verdict engine", "UNBUILT; PROPOSAL §6", "Pure function: frozen manifest + evidence → outcome + codes")
  Container(seal, "H-19 seal guard", "Python p3b_s5_h19_guard.py", "Keeps hold-out material out of every run")
  ContainerDb(rstate, "Research state", "CONTEXT.md, S-SERIES-TODO.md, session logs", "Execution position (RA-11); a view, never a rule")
}
Rel(owner, gl, "Records acts")
Rel(s5, gl, "Reads before every unit (RA-16)")
Rel(s5, reader, "All corpus reads")
Rel(reader, seal, "Seal check")
Rel(s5, state, "Writes batch results")
Rel(s5, archive, "Witness per run")
Rel(recon, state, "Reads measured labels (AM-2)")
Rel(recon, recovery, "Reconstruction Package (ACL, ARCH §4)")
Rel(analysis, recovery, "Confirmatory outcomes (Kind P)")
Rel(recovery, verdict, "Candidate manifest at E_close")
Rel(verdict, owner, "Computed outcome for J4")
```

### 3.3 Level 3 — Components

**(a) S5 execution engine (FACT, existing; R7 design-repair record DR-13 and the module list).**

| Component | Script | Responsibility |
|---|---|---|
| Neutral decoder | (B0, S5-agnostic) | byte-exact decoding |
| Universe | `p3b_s5_r7_universe.py` | `RunInputManifest` I(run), closed categories, hash-bound at dispatch |
| Witness | `p3b_s5_r7_witness.py` | the harness transcript as the execution witness; W1–W8 |
| Evidence | `p3b_s5_r7_evidence.py` | what bytes were observed |
| Reconstruction | `p3b_s5_r7_reconstruction.py` | S1–S3, summary relations, precedence (a strict partial order on A.10-dated points) |
| Stats | `p3b_s5_r7_stats.py` | estimators; REJECT vs NOT-ESTIMABLE |
| Verify (composer) | `p3b_s5_r7_verify.py` | layered verdict BATCH-PASS := U ∧ W ∧ E ∧ R (strong Kleene); STATISTICS-VALID := S |
| Orchestrate / activate / state | `p3b_s5_r7_orchestrate.py`, `…_activate.py`, `p3b_s5_state.py` | dispatch, activation, state transitions |

**(b) Verdict engine (PROPOSAL; unbuilt).** See §6 for the domain model. Components:
- Manifest store: candidates, J1 rulings, E_close record;
- Evidence snapshot: hashed stage outputs;
- Admission evaluator: CA-1…CA-9 per claim kind;
- Coherence service: SAT/SMT port plus the k_min reduction;
- Residual and disposal: C\*(T), N3;
- Outcome function;
- Reproduction (R5/N6);
- Report renderer: permitted and prohibited wordings.

### 3.4 Level 4

Not drawn for existing code; the guides in `developer_guide/knowledgeos/s5_r7/` cover it. For the proposed verdict engine, §6.4 gives the type signatures.

---

## 4. DDD view (strategic): consuming ARCH, not redefining it

**Bounded contexts (FACT, ARCH §1–§2).** There are exactly two:
- **Historical Reconstruction & Evidence** (Phase 1: 1A evidence reconstruction, 1B Theory Discovery Index);
- **Theory Recovery, Construction & Validation** (Phase 2: 2A recovery, 2B constructive completion, 2C attack).

ARCH §8B explicitly **rejects** a separate validation context.

**Where the new parts sit (DERIVED from ARCH, not new contexts):**

| Part | Context | Reason |
|---|---|---|
| S5 engine (R7) | Phase 1 (1A) | measures what the corpus states; its own five-plus-one "R7 contexts" are internal modules of 1A (term note below) |
| Reconciliation, Reconstruction Package | Phase 1 → ACL → Phase 2 | ARCH §4: the Published Language |
| Recovery pass, candidate manifest, formalization | Phase 2 (2A/2B) | ARCH §2B |
| Verdict computation (coherence, disposal, outcome) | **Phase 2 (2C)**, as a module, not a context | ARCH §2B: validation is 2C; the outcome is 2C's output to governance |
| J4 adoption, unseal, canonicalization | **Control plane (governance)**, outside both contexts | ARCH §8B RA-16; §3 Layer 5 |
| H-19 scoring | Phase 2 activity, gated by governance | ADD; GL l.848 |

**Context map (DERIVED from ARCH §4–§5, §8B):**

```
Corpus ──(conformist, immutable)──▶ Phase 1 ──[ACL + Published Language:
   Reconstruction Package]──▶ Phase 2 ──[Published Language: verdict record]──▶ Governance (J4)
      ▲                                    │
      └────── correction REQUEST (never a write, RA-5) ─┘
Governance ──(control plane, READ before every unit, RA-16)──▶ Phase 1, Phase 2
Shared kernel: identifiers + provenance links only (RA-8)
```

**Term note (RA-9, DERIVED).** "Bounded context" is used at two scales in the record: ARCH's two contexts, and R7's "five bounded contexts" (DR-13), which are modules inside Phase 1A. This document calls the R7 units **R7 modules** to avoid the collision.

**Ubiquitous language of the verdict module** (from v1.8 §3):
- claim (Kind P / K-EG / K-other);
- candidate T;
- candidate manifest;
- E_close;
- link graph (J1 pair rulings: linked / not linked / unruled);
- coherent / shown incoherent / undetermined;
- k_min;
- residual completion C\*(T);
- qualifying negative finding;
- disposal (finding-backed / vacuous);
- outcome (ROBUST / NCTF / OPEN + reason codes);
- J1–J5.

---

## 5. Mathematical and logical core of the verdict (DERIVED from v1.8 §3, §6; a formal restatement, not a new rule)

**5.1 Objects.**
- Let M = {T₁, …, T_m} be the manifest frozen at E_close. Each T ⊆ 𝒞 is a finite claim set.
- For each T, the pair data are λ_T : {{x, y} ⊆ T} → {L, X, ⊥} (linked, not linked, unruled or conflicting).
- Define two graphs on T:
  - G⁺_T has the edges λ = L (the *strict* graph, used for coherence);
  - G°_T has the edges λ ∈ {L, ⊥} (the *optimistic* graph, used for incoherence).
- Then G⁺_T ⊆ G°_T.

**5.2 Three-valued dispositions.** For S ⊆ T with |S| ≥ k:
- coh(S) ⟺ a script-checked witness w ⊨ ⋀S, no recorded derived contradiction in S, and S is connected in G⁺_T;
- inc(S) ⟺ an UNSAT certificate for some S′ ⊆ S, or a derived contradiction in S, or S is not connected in G°_T;
- disp(S) = ⊤ (coherent) if coh(S); ⊥ (shown incoherent) if inc(S); ? (undetermined, coded) otherwise.

**Lemma 1 (per-set exclusivity).** With sound checkers, coh(S) ∧ inc(S) is impossible.
*Proof.*
- A witness for S restricts to a witness for every S′ ⊆ S, which no UNSAT certificate can exist for.
- A derived contradiction in S excludes a witness.
- S connected in G⁺ implies S connected in G°, because G⁺ ⊆ G°. ∎

**Lemma 2 (reduction; v1.8 §3).** Assume (a) and (b) are downward closed (monotone logic). Then:
- S contains a coherent subset ⟺ some connected (in G⁺) k-subset of S is coherent;
- every subset of size ≥ k is ⊥ ⟺ every k-subset connected in G° is ⊥ by (a′) or (b′).

*Proof sketch.*
- A connected graph on m ≥ k vertices has a connected induced k-vertex subgraph: delete leaves of a spanning tree.
- Satisfiability and freedom from contradiction pass to subsets; UNSAT passes to supersets. ∎

**Lemma 3 (locality; v1.8 E1).** disp(S) depends only on λ restricted to S × S and on checker results for subsets of S.

*Corollary.* A ruling on a pair {x, y} ⊄ S cannot change disp(S). That is NM-1's cure, stated as a theorem rather than a rule.

**5.3 The outcome as a strong-Kleene evaluation.**
- D(T) = ⋀_{S ⊆ C\*(T), |S| = k, S connected in G°} [disp(S) = ⊥], evaluated in strong Kleene logic, gives "T disposed": ⊤, ⊥ or ?.
- ROBUST holds if ⋁_T [∃ core S ⊆ adm(T) with coh(S) ∧ R-conditions] is ⊤.
- NCTF holds if adequacy ∧ ⋀_T D(T) is ⊤.
- Otherwise OPEN, with the codes of the ?-valued leaves.

**Theorem (information monotonicity; DERIVED from the strong-Kleene connectives).**
- Order the truth values by information: ? ⊑ ⊤ and ? ⊑ ⊥.
- Strong-Kleene ∧, ∨ and ¬ are monotone in ⊑.
- So refining any ? leaf to ⊤ or ⊥ (adding correct evidence) can turn OPEN into ROBUST or NCTF, but can **never flip a determined outcome**.

*Reading.* Both v1.7 material defects were **violations of information monotonicity**:
- NM-1: a refinement ⊥→X at a peripheral pair flipped a determined ROBUST, because the whole-set gate was not a Kleene-monotone function of the leaves.
- NM-2: a clock event changed leaf values, which is not information at all.

**PROPOSAL (design principle for every future rule):** *a rule is admissible only if the outcome remains a strong-Kleene-monotone function of evidence leaves, and only evidence events (never clock, recording or operator events) change leaves.*
- This is a mechanically testable property (§6.5), and a single test for the class of defects that recurred in rounds 5–10.
- Its limit is the coupled inputs found in the C-1 review. Holm admission (CA-4 for Kind P, CA-9) is not monotone per claim, so a Holm family must be treated as **one** leaf.

**5.4 Statistical notes (FACT and DERIVED; no new thresholds).**
- Holm step-down couples the claims of one family. Any adoption or invariance argument must treat {H1, H2, H4}, and the persisted H-19 predictions, as joint inputs (design assessment, C-1 review).
- N2 (d) generation sensitivity is a binomial claim about a recovery rate. Its required rate and design are V-9 (separate act). The evidence form is an exact one-sided lower confidence bound on the recovery rate over planted candidates.
  - Example of the arithmetic, not a proposal: with all n plants recovered, the exact 95% lower bound exceeds r₀ only if n > ln 0.05 / ln r₀.
  - The value of r₀ is the Principal's.
- R2 "CI contains 0" rewards low power, hence V-8. θ_D adequacy is V-5. Both are pre-data synthetic studies by separate acts.

---

## 6. Implementation proposal: the verdict engine (PROPOSAL; nothing authorized)

**Authorization status (FACT).**
- G-LOG-0140 authorizes documents only, with no tooling.
- D-ETR-0 (G-LOG-0125) authorizes ETR engineering only through an EP-01 plan and human approval, outside PROD's `.git`, and paused during the run-3 quiet period.
- The verdict engine therefore needs:
  1. adopted criteria (V-1…V-13);
  2. an EP-01 plan;
  3. a human act.

This section is the technical input to that plan.

### 6.1 Placement and technology
- A separate checkout outside PROD's `.git` (G-LOG-0138 constraint; TODO l.188).
- Python 3, matching the existing scripts, with a pure-functional core of frozen dataclasses and no I/O in the domain layer.
- A SAT/SMT backend behind a port (e.g. PySAT or Z3), with version and seed pinned.
- Hexagonal layout:

```
verdict/
  domain/         # pure: types, graph, kleene, reduction, outcome  (no I/O, no clock)
    types.py      # Claim, Candidate, Manifest, PairRuling, Disposition, Outcome, Code
    graph.py      # strict/optimistic graphs, connectivity, connected k-subset enumeration
    kleene.py     # K3 = {T, F, U}; and/or/not; information order
    reduction.py  # Lemma 2 enumerator (ESU-style connected-subgraph enumeration)
    residual.py   # C*(T) from claim-level findings
    outcome.py    # compute_outcome(manifest, evidence, criteria) -> Verdict
  ports/          # SatPort, RecordStore (interfaces only)
  adapters/       # pysat/z3 adapter; JSON records; sha256; append-only ledger
  application/    # compute, reproduce (R5/N6), render report
  tests/          # property tests + the F1–F20 fixtures as executable acceptance tests
```

### 6.2 Aggregates and invariants (tactical DDD)

| Aggregate | Root | Invariants | Events |
|---|---|---|---|
| **CandidateManifest** | manifest id | append-only until E_close; frozen after; hash over the canonical serialization; Kind P entries carried from their pre-data GL hash | `CandidateRegistered`, `ManifestClosed(E_close)` |
| **LinkGraph** (per candidate) | candidate id | one ruling per pair; conflict ⇒ ⊥ (unruled); frozen at E_close; blind / unblinded flag recorded | `PairRuled`, `RulingConflicted`, `RulingAudited` |
| **EvidenceSnapshot** | snapshot hash | contains only hashed stage outputs; immutable | `StageOutputRecorded` |
| **VerdictRecord** | record id | outcome = f(manifest, link graphs, snapshot, criteria hash); reproduction status; codes | `OutcomeComputed`, `OutcomeReproduced`, `OutcomeAdopted/Rejected` (governance) |

**Value objects:**
- `Disposition = Coherent(witness) | Incoherent(cert | contradiction | disconnected) | Undetermined(code)`;
- `ReasonCode`;
- `K3`.

**Domain services:**
- `CoherenceService` (via `SatPort`);
- `Reduction`;
- `ResidualCompletion`;
- `OutcomeFunction`.

### 6.3 Core algorithm (sketch)

```python
def compute_outcome(m: Manifest, ev: EvidenceSnapshot, c: Criteria, sat: SatPort) -> Verdict:
    per_t = []
    for t in m.candidates:                                  # canonical order; result order-independent
        adm = {x for x in t.claims if admitted(x, ev, c)}   # CA-1..CA-9 per kind (Holm families as one leaf)
        residual = {x for x in t.claims if not qualifying_finding(x, ev)}   # C*(T)
        cores = [s for s in connected_k_subsets(t, strict=True, within=adm, k=c.k_min)
                 if disposition(s, t, sat) is COHERENT]
        # K3.T if shown incoherent, K3.F if coherent, K3.U if undetermined (coded)
        disposed = kleene_all(as_incoherence_k3(disposition(s, t, sat))
                              for s in connected_k_subsets(t, strict=False, within=residual, k=c.k_min))
        # vacuous: no k-subset in C*(T) -> kleene_all(()) is K3.T (vacuous disposal, reported apart)
        per_t.append((t, cores, disposed))
    if any(cores and r_conditions(cores, c, ev) for _, cores, _ in per_t):
        return Verdict.ROBUST if ev.reproduced else Verdict.OPEN(codes={"REPRODUCTION-PENDING"})
    if adequacy(ev, c) is K3.T and all(d is K3.T for *_, d in per_t):
        return Verdict.NCTF if ev.reproduced else Verdict.OPEN(codes={"REPRODUCTION-PENDING"})
    return Verdict.OPEN(codes=collect_codes(per_t, ev, c))
```

- Enumeration of connected k-subsets uses ESU (Wernicke 2006): each connected induced k-subgraph is visited once, with output-sensitive cost.
- For k = 2 the k-subsets are exactly the edges.
- Worst case C(n, k) checks (v1.8 §3).

### 6.4 Records and integrity
- **Canonical JSON plus sha256** for the manifest, the link graph and the snapshot. The verdict record carries all three hashes and the criteria sha.
- **Hash chain** for the governance log and for the judgment ledger: entryₙ.prev = sha256(entryₙ₋₁). This is already a backlog item (TODO l.130) and closes the "writable log, no hash chain" trust gap (R6 re-audit).
- Commit-before-reveal for judgment inputs is **not** proposed here. It belongs to the open procedural items (C-2/B-2) that the Principal has not commissioned.

### 6.5 Verification (TDD; RED first)
1. **Property tests** (e.g. Hypothesis), on random small manifests (n ≤ 10):
   - Lemma 1: never both coherent and incoherent;
   - Lemma 2: the reduction equals brute force over all subsets;
   - Lemma 3, locality: rulings outside S never change disp(S);
   - information monotonicity: refining random ? leaves never flips a determined outcome;
   - order invariance: permuting candidates, claims and records gives an identical verdict;
   - exclusivity: never ROBUST ∧ NCTF.
2. **Acceptance fixtures F1–F20** (design assessment §5) as executable tests, expected outcomes as stated there.
3. **Mutation (RED proof).** Re-insert v1.7's whole-set gate and early-computation wipe as mutants. The F1–F7 tests and the monotonicity property must fail against them, so the suite demonstrably detects the defect class.
4. Independent review of the slice; developer guide per the repository Definition of Done.

### 6.6 Slices (each needs its own act; none authorized)

| Slice | Content | Gate before it |
|---|---|---|
| VE-0 | freeze the formal spec (§5) against the adopted criteria version | 👤 criteria adoption (V-1…V-13) |
| VE-1 | domain types, K3, graphs, reduction + property tests | 👤 EP-01 plan approval |
| VE-2 | SAT port + adapter (pinned), coherence service | VE-1 accepted |
| VE-3 | residual, disposal, outcome function + F1–F20 + mutants | VE-2 |
| VE-4 | records: canonical JSON, sha256, hash chain | VE-3 |
| VE-5 | reproduction (R5/N6) + report renderer with the exact permitted wordings | VE-4 |
| VE-6 | read-only adapters to prereg_v2 outputs and P3b records | 👤 only after S5 data exist and the stage is authorized |

---

## 7. (B) The KnowledgeOS product architecture: derivation method only (PROPOSAL)

No product C4 model is given, for the reasons in §0. The method that would produce one, **after** a ROBUST verdict and a canonicalization act:

| Step | Input | Output | Rule |
|---|---|---|---|
| P-1 | adopted ROBUST core (claims C₁…C_k, formal object, scope) | the theory specification | only core claims become normative; non-core claims are labelled as such |
| P-2 | specification | the ubiquitous language | every term traced to a claim or an `[E]` label; RA-9 term check against the corpus |
| P-3 | the specification's formal object (domain, codomain, relation, assumptions) | candidate bounded contexts | a context needs its own language, invariants and lifecycle (ARCH §2's three tests) |
| P-4 | contexts | context map and C4 L1–L2 | every relationship traced to a relation in the formal object |
| P-5 | invariants of the theory | aggregates and tests | each invariant becomes an executable test before any code (repository TDD rule) |
| P-6 | the whole | SPECIFIED → REPRESENTED → ENFORCED → INVOKED → EFFECTIVE (ARCH §4.2d) | each layer is evidenced separately; none is assumed from the previous |

If the verdict is NCTF or OPEN, this programme yields **no** product architecture. The report states what was and was not found.

---

## 8. Decisions for the human (one at a time; the first is already in progress)

| # | Question |
|---|---|
| Q-1 (decided: option 1, B-core) | the v1.8 review result (see the review record, round 11) |
| H-A1 | whether to commission a **procedural-integrity design** for the open items of v1.8 §22.3, as its own task, or to carry them as declared limitations into V-1 |
| H-A2 | whether §6's verdict engine may enter an EP-01 plan **after** criteria adoption (no build now) |
| H-A3 | how the F-Series architecture lane relates to the S-Series (this session does not read it) |
| H-A4 | whether to adopt the information-monotonicity principle (§5.3) as a review test for future criteria changes (a review practice, not a criterion) |
