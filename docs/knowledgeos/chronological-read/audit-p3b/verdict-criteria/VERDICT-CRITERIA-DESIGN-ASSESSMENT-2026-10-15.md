# Verdict criteria: design reassessment after repeated material review failures (2026-10-15)

> # ⛔ ASSESSMENT ONLY — NOT A PROPOSAL VERSION, NOT APPROVED FOR EXECUTION

| | |
|---|---|
| **Kind** | Design assessment (decision memo). It is not a new version of the verdict criteria and changes no rule. `VERDICT-CRITERIA-PROPOSAL-v1.7.md` stays **PROPOSAL — NOT APPROVED FOR EXECUTION** and **NEEDS-REVISION** |
| **Authority** | G-LOG-0140 (drafting, independent review, repair and re-review of the verdict-criteria proposal; documents only). Commissioned by the human's pasted task "S-Series — Reassess Verdict-Criteria Design After Repeated Material Review Failures" (2026-10-15) |
| **Subject** | v1.7, sha256 `b75cd6daed184910868dc4626be0a8207c1ce8cb39f57e7992e0f9a5529a2ae5` (W `a71d3e8da`); review record `VERDICT-CRITERIA-REVIEW.md` rounds 8–9 (sha256 `4adc3c00…9abbf9a51` before this task) |
| **Result** | Recommendation (§8) and one human question (§9). No v1.8 was drafted: the analysis did not establish a direction that survived review without new material defects (§6) |

Labels: **FACT** (cited by line of v1.7 unless stated), **DERIVED**, **PROPOSAL**, **HUMAN**.

---

## 1. Starting state (verified 2026-10-15 by the orchestrator)

- W (`nrna1-s5-g1`, branch `s-series/s5-r7-v29-repair`): HEAD `a71d3e8dadc6c14cf464816ffbf39c87a45720e5`, working tree clean. v1.6 `22f58237…1e9c`, v1.7-draft1 `04c16b81…63ea`, v1.7 `b75cd6da…2ae5` — all match the record.
- PROD: last S-Series commit `fddc9bb1e`; governance log last changed in `11dc5cf8c` (G-LOG-0140, l.2206-2218), unchanged since.
- **Discrepancies reported:** (1) the commissioning report's abbreviated hashes match the full hashes; no discrepancy. (2) `.claude/S-SERIES-TODO.md` l.165 still pointed to v1.5 and "Next: V-1", and its header says "current as of 2026-10-01": stale; corrected in the state sync of this task (pointer only). (3) `.claude/sessions/2026-10-15.md` already held another session's (PublicDigit) entries; this task appends, it does not rewrite.

## 2. Roles and independence

| Role | Who | Inputs | Output |
|---|---|---|---|
| Architect/drafter | a fresh-context general-purpose subagent, not involved in earlier rounds | v1.7 (full), REVIEW l.576-651 | root causes, options, Approach B, comparison, traceability (§3–§5) |
| Adversarial reviewer | a fresh-context `kos-theory-reviewer`, not involved in earlier rounds | v1.7 (full), REVIEW l.576-651 | phase 1: goal properties and fixture suite, built **before** it saw the drafter's work, v1.7 run against it; phase 2: the unchanged suite run against Approach B; phase 3: check of the orchestrator's conditions |
| Orchestrator | this session (it drafted v0–v1.7) | everything above, plus a check of cited v1.7 lines | reconciliation, conditions C-1…C-8, this memo |

**Independence limit (declared):** drafter, reviewer and orchestrator are the same model; the orchestrator wrote both prompts. The drafter's design did not shape the reviewer's fixtures (phase 1 ran in parallel, without access to it). The reports are condensed below "in substance": every finding, severity and verdict is kept; the full texts exist only in the session transcript.

## 3. Root causes

**NM-1 (DERIVED; drafter, confirmed by the reviewer and the orchestrator against l.68).**
- l.68 applies a whole-set predicate (the full claim set connected) as a **gate** before evaluation; a failing set is removed from the domain ("isolated regularity … never a disposal obligation").
- ROBUST is an existential and NCTF a universal over that domain (l.203, l.218), so every removal hurts ROBUST and helps NCTF, and an empty domain gives NCTF vacuously.
- Whole-set connectedness is not monotone: one peripheral "not linked" ruling changes the status of every subset, the core included.
- The gate is **redundant**: coherence already requires subset-level connectedness (l.88 (c)) and incoherence already has (c′) (l.90).
- The reviewer showed NM-1 is wider than recorded in round 9b: it also turns **OPEN into NCTF** (an undetermined part behind a ruled split blocks nothing; fixture F4), and makes two qualifying cores yield NCTF (F3).

**NM-2 (DERIVED; l.76).** An evidence-altering consequence (later J1 rulings become unruled) is attached to a procedural event (a recorded early §8.1 computation) that anyone can trigger, independently of what any ruler saw. It is keyed on clock time, not exposure, and is inconsistent with l.69, where a ruler who did see results keeps their ruling with disclosure.

**Why repairs kept introducing defects (DERIVED; drafter, accepted by the orchestrator).**

| # | Property of the design | Effect |
|---|---|---|
| F-a | judgment can shape the domain the verdict quantifies over | every exclusion route is a lever toward NCTF |
| F-b | procedural events may change verdict **inputs**, not only be reported | every event rule is a timing lever |
| F-c | three-valued pair data (linked / not linked / unruled) gets a different convention in each test (l.68, l.88, l.90) | every new test needs a convention; a mismatch is a lever |
| F-d | human rulings are made after results are visible | blinding, audit, conflict and invalidation rules, each with exceptions |
| F-e | repair by addition | the interaction surface grows faster than the text |
| F-f | focused re-reviews of local patches | text-local, effect-global changes are checked locally |
| F-g | nothing requires the verdict to be a pure function of frozen inputs | timing dependencies can be added unnoticed |

**Orchestrator's observation (DERIVED from rounds 7–10).** The defects since round 8 cluster in the **procedural-integrity layer** (who registers, rules, computes, audits or adopts what, and when). The **logical core** — dispositions, the test reduction (l.96), C\*(T), disposal and exclusivity (l.222) — has not drawn a material finding since round 8, and every reviewer since has confirmed exclusivity. Additive rules in the procedural layer have produced new material defects in four consecutive rounds (v1.6 NF-1; v1.7 NM-2; Approach B B-1…B-3; this memo's C-1, C-2, C-4).

## 4. Design options

### 4.1 NM-1 (candidate construction and linkage)

| Option | Formal semantics | Enumeration, termination, cost | Reproducibility | Effect on meaning / verdict |
|---|---|---|---|---|
| (i) each connected component a candidate | components of size ≥ k_min (unruled pairs as edges) become derived candidates; smaller ones are isolated regularities | finite; adds derived objects whose identity depends on rulings | deterministic given rulings | verdict-equivalent to (ii-drop) (a coherent set lies inside one ruled component; disposal checks only connected k_min-subsets); keeps one non-local effect: a ruling can split a component and change candidate identity and reporting |
| (ii-A) an explicit subset rule (e.g. maximal cliques) | — | adds a concept | deterministic | no gain over (ii-drop) |
| **(ii-drop) delete the gate** | every registered T is evaluated; connectedness is tested only at subset level inside (c)/(c′) | unchanged: ≤ C(n, k_min) checks (l.96) | deterministic | k_min, the definition of a qualifying core, witness requirements and exclusivity unchanged; "isolated regularity" removed as a concept; \|C\*(T)\| < k_min gives a vacuous disposal |
| (iii) a ruling affects only its own relationship | the locality property | — | — | this is what (ii-drop) delivers, not a separate mechanism |

**Locality lemma (DERIVED, drafter; not contested by the reviewer).** Without the gate, the disposition of a set S depends only on S's claims, the pair data inside S and the witnesses/certificates for subsets of S. A "not linked" ruling never removes a coherent set; a "linked" ruling never creates an incoherence showing; a set connected on ruled edges is connected on optimistic edges, so (c) and (c′) never both hold.

**Conclusion.** (ii-drop) is preferred. The reviewer's suite confirms it cures NM-1 in both linkage modes (§5, F1–F4, F12b, F13d, F14a).

### 4.2 NM-2 (timing and pair rulings)

| Option | Event | Evidence | Later information | Failure / lever |
|---|---|---|---|---|
| **(a) no computation-triggered invalidation** | an early §8.1 computation is recorded and disclosed, nothing else | GL ordering record | not applicable | every §8.1 computation is a deterministic function of inputs already visible to anyone with access (V-13 declares that window); contamination of a ruler is handled per ruling by blind-or-disclosed. No timing lever |
| **(b) immutable cutoff E_close** | firing of the pre-fixed stopping rule (already v1.7 l.75) | the manifest and its GL record | structural inputs after E_close are reported, not used | the only remaining lever is abandoning the pass (→ OPEN `STAGE`), already present and recorded |
| (c) OPEN when integrity cannot be established | a recorded ordering violation or a reproduction mismatch | GL; N6 re-run | — | for **ordering events** it is a lever (anyone who computes and records forces OPEN; not recording is undetectable). Acceptable only for involuntary reproduction mismatch (→ `INSTRUMENT`) |
| (rejected) invalidate rulings of rulers who saw the early result | — | — | — | the task forbids it without independent justification; it would add a second, exposure-keyed rule beside the existing blind-or-disclosed rule (l.69) |

**Conclusion.** (a) + (b), with (c) only for reproduction mismatch. The reviewer's suite confirms NM-2 is cured (F5–F7, F9a).

### 4.3 NM-1 × NM-2 together

Under v1.7 the defects compound (F6: one evidence set gives ROBUST, NCTF or OPEN depending on when an irrelevant computation was timestamped). With (ii-drop) + (a)/(b): no fixture in the suite yields a false ROBUST or a false NCTF in either linkage mode (§5). The remaining paths (unblinded rulings, candidate granularity, abandoning the pass, selective re-invocation) either force only OPEN or lie inside the declared V-13 window, except the procedural defects of §6.

## 5. Hypothetical fixture suite (reviewer, phase 1; logic only, no programme data)

**Goal properties.** P1 locality · P2 timing invariance · P3 order and replay invariance · P4 distinct states (incomplete search ≠ inconclusive computation ≠ no qualifying candidate) · P5 no forcing of any outcome, OPEN included, except by admissible evidence · P6 exclusivity · P7 symmetry of missing evidence · P8 determinacy · P9 resolvability or declared terminality · P10 defined failure consequences · P11 post-close neutrality · P12 monotone honesty (a truthful ruling never produces an outcome that abstaining would avoid).

**Notation.** Q = meets every admission condition; N = carries a qualifying negative finding; U = pending/unavailable. L / X / ? / ! = linked / not linked / unruled / conflicting. E = close of registration; C = a recorded verdict-type computation; k_min = 2 unless stated. "Adequacy" (search complete, sensitivity shown, reproduction done) is assumed where NCTF is expected.

| F | Input facts (abbreviated) | Expected candidate set → outcome, code | Why invariant | v1.7 | B (L-J1) | B (L-mech) |
|---|---|---|---|---|---|---|
| F1 | T = {a,b,c,d}; a,b,c Q, pairwise L, witness; d Q, X to a,b,c (before E); only candidate | T → ROBUST on {a,b,c}; d reported | the core's status uses none of d's data | **FAIL** (NCTF; NM-1, l.68) | PASS | PASS |
| F2 | as F1 but d–a "!"; variants: unresolved / resolved X before E / resolved after E / a second contrary ruling filed | ROBUST in every variant | rulings outside the core are irrelevant | FAIL in (b),(c): timing of the resolution flips ROBUST/NCTF | PASS (a conflict *on a core pair* still gives OPEN `INSTRUMENT`) | PASS |
| F3 | T = A ∪ B, two internally linked satisfiable Q pairs, all crossing pairs X | ROBUST | each core is local | **FAIL** (NCTF) | PASS | PASS |
| F4 | T = A ∪ {d}; A internally L but its check timed out (or terminal unavailable evidence); d X to A | OPEN, `INSTRUMENT` / `SCORING-UNAVAILABLE` | missing evidence must block NCTF | **FAIL** (NCTF: OPEN→NCTF via NM-1) | PASS | PASS |
| F5 | T = {a,b,c} Q, satisfiable; unrelated recorded C at t1; a–b, b–c L at t2 > t1 by unexposed rulers | ROBUST | C carries no information to the rulers | **FAIL** (OPEN; NM-2, l.76) | PASS | PASS |
| F6 | F1's evidence; core L at t0, C at t1, d's X at t2 | ROBUST | as F1 | **FAIL** (ROBUST / NCTF / OPEN by timestamp) | PASS | PASS |
| F7 | T = {c,e,f}; c N; all links touch c; e–f X at t2 after C at t1 | NCTF (mirrors v1.7 §6.7) | as F5 | **FAIL** (OPEN) | PASS | PASS (if e,f share no non-generic symbol) |
| F8 | same admissible evidence, two execution orders after E | same outcome | pure function | PASS | PASS | PASS |
| F9 | (a) computed a year late with later rulings; (b) two runs, one witness, one timeout; (c) computation started before E and aborted | as if computed once on the frozen inputs | timing irrelevant | (a) PASS, (b) PASS (ambiguous), (c) FAIL (undefined) | (a) PASS; (b) FAIL by letter (witness outside the canonical run not used; declared cost); (c) PASS for computations, solver-run interruption undefined | same as L-J1 |
| F10 | T = {a,b} L, Q; check times out or a's evidence terminally unavailable | OPEN, `INSTRUMENT` / `SCORING-UNAVAILABLE` | missing evidence is neutral | PASS | PASS | PASS |
| F11 | a truly satisfiable subset starved of budget or never attempted | outcome independent of budget allocation | uniform pre-declared budget | **FAIL** (OPEN forced; new D-A) | PASS if the budget unit is deterministic | same |
| F12 | (a) T′ assembled after E; (b) T′ re-assembles F1's lost core | (a) reported, blocks nothing; (b) ROBUST already from T | post-close neutrality | (a) PASS, (b) FAIL (inherits NM-1) | PASS | PASS |
| F13 | (a) adequate search, no candidates; (b) pass ends without stopping rule; (c) search complete, a check never attempted; (d) only split sets emitted | (a) NCTF; (b) OPEN, one "incomplete search" code; (c) a code distinct from (b); (d) not NCTF | distinct states | (a) PASS; (b) FAIL (`STAGE` and `COVERAGE`, l.75 vs l.264); (c) FAIL (same code as incomplete search); (d) FAIL (NM-1) | (a),(d) PASS; (b),(c) FAIL (text carried over) | same |
| F14 | (a) on F1, X truthfully vs left unruled; (b) k_min = 3, core {a,b,c}, a–c X, ruler abstains on b–c | (a) ROBUST either way; (b) OPEN with a resolving path the abstainer does not control, or declared terminal | P12, P9 | (a) FAIL; (b) FAIL (l.69 freeze vs l.264 resolving path; new D-B) | (a) PASS; (b) FAIL | (a) PASS; (b) PASS by letter, analogous FAIL (unformalized claim) |
| F15 | a recovery step with unrecorded randomness; the re-run emits different candidates | the recorded run decides, verified by replay; or a defined code | P3, P10 | FAIL (N-c: permanent OPEN or acceptance by chance) | PASS (new lever B-2) | PASS (B-2) |
| F16 | candidate hashed pre-data with its pair rulings | determinate admissibility | P8 | FAIL (N-b: l.69 vs l.74/l.78) | FAIL | PASS if H2/H4 are formalized pre-data |
| F17 | coherent qualifying core plus an N claim; a second candidate fully disposed | ROBUST, never also NCTF | P6 | PASS | PASS | PASS |
| F18 | an X ruling relied on fails its audit after E | defined, symmetric consequence | P10 | FAIL (N-a) | FAIL (B4 "never invalidated") | n/a (PASS) |
| F19 | b's reproducibility rule undecided | OPEN, `CRITERIA` | P7 | PASS | PASS | PASS |
| F20 | everything for ROBUST except R5 not yet done | OPEN with a dedicated code | P4 | FAIL (no code; new D-E) | FAIL | FAIL |

**New defects of v1.7 found by the suite (not in rounds 8–9):** D-A (no attempt-completeness or budget rule: OPEN can be forced; MATERIAL against P5, safe direction only), D-B (abstention silently terminal: l.69 vs l.264), D-C (NM-1's OPEN→NCTF direction), D-D ("interrupted computation" undefined), D-E (no code for pending reproduction), D-F (conflicting-ruling lever; INFERENCE). Confirmed from round 9b: N-a, N-b, N-c, N-g. Exclusivity holds (F17).

## 6. Approach B and what its review found

### 6.1 Approach B (drafter; PROPOSAL, condensed)

Assumptions: claims formalizable in a monotone logic (as l.96); checkers sound and reproduced; V-1…V-13 unchanged and the human's.

- **B1** registration unit = hashed claim set + formal object + scope emitted by the pass; Kind P hashed in GL pre-data and carried in; the manifest at E_close is the complete domain, nothing evaluated is removed; post-close = `POST-HOC-ASSEMBLED`, reported, blocks nothing.
- **B2** E_close as v1.7; all **structural** inputs frozen at E_close; no E_close → OPEN `STAGE`.
- **B3** **evidential** inputs are hashed stage outputs; ROBUST/NCTF adoptable only on a "final snapshot".
- **B4** link graph by HUMAN choice **H-B1**: *L-mech* (linked iff the persisted formalizations share a non-generic element of T's formal object) or *L-J1* (v1.7's blind pair rulings, frozen, never invalidated).
- **B5** dispositions and the l.96 reduction kept. **B6** disposal without any candidate-level gate; vacuous disposal if \|C\*(T)\| < k_min.
- **B7** fixed solver, version, seed, budget; one canonical run per required set. **B8** non-deterministic steps: first recorded invocation counts; reproduction by replay.
- **B9** verdict = pure function of (manifest, frozen structural inputs, final evidence snapshot, criteria hash). **B10** early computation: disclosure only. **B11** remaining judgment inputs J3, J4, J1 (L-J1 only), J5.
- Removes: isolated regularity; the candidate gate; early-computation invalidation; ordering as a verdict input; under L-mech also J1, blind J1, unruled/conflict conventions. Adds: final snapshot, replay, fixed budget, H-B1.

### 6.2 Review of B (reviewer, phase 2): yes-with-conditions

- **Cures** NM-1 and NM-2 and D-A, D-C in both modes; every remaining fixture failure is in the OPEN direction or a determinacy failure; **no false ROBUST or NCTF** in the suite. Tally: L-mech fails F9b, F13b, F13c, F20 (by letter); L-J1 also fails F14b, F16, F18.
- **B-1 MATERIAL:** the final-snapshot rule makes adoption of ROBUST and NCTF wait on S5c (prohibited but not terminal): a regression of the round-3 B-1 fix (Kind-P-only cores under V-2 (i), non-scoring NCTF) and a hidden human gate.
- **B-2 MATERIAL:** "first recorded invocation counts" lets an operator run a step privately and record the run they like; for structural steps this steers toward ROBUST or NCTF, not only OPEN.
- **B-3 MATERIAL (L-mech):** judgment moves into formalizations and the vocabulary / generic-symbol list, which are neither blind nor audited nor listed as human inputs; the generic-symbol list is a two-way lever; an unformalized claim reproduces D-B.
- **B-4 MINOR** budget unit not deterministic; **B-5 MINOR** granularity and vacuous disposal not reported separately; **B-6 MINOR** (MATERIAL under V-2 (i) with V-13 (β)) Kind P links fixed after data under L-mech; **B-7 MINOR** "OPEN any time" — report or adoption?; **B-8 MINOR** stale v1.7 text if carried over (l.233, l.264, l.299, l.222).
- Neither linkage mode dominates: H-B1 is a real human decision.

### 6.3 Orchestrator's conditions C-1…C-8 and their review (reviewer, phase 3): yes-with-changes

| Condition (orchestrator) | Target | Reviewer's finding |
|---|---|---|
| C-1 adoption by invariance: adopt an outcome only if it holds under every admissible completion of pending stages, computed by two extreme evaluations; interim OPEN never final; stage list fixed in the criteria | B-1, B-7 | closes B-7 and the S5c gate for monotone inputs. **MATERIAL:** the monotonicity premise is false for coupled inputs (Holm families in CA-4 for Kind P and CA-9, l.111, l.116; competitor sets, §5.5; cross-record CA-7): the worst case for one claim is an intermediate p-value of another, so two evaluations can adopt ROBUST before evidence that could overturn it. MINOR: N1/N2 adequacy and reproduction inputs not covered; S5c and the stage list are human decisions that must be declared |
| C-2 two classes: deterministic steps re-run exactly; everything else is a committed, blind, audited judgment input | B-2, N-c, B-3 | **MATERIAL:** committing requests does not say which committed invocation binds; N committed runs, pick one. **MATERIAL (L-mech):** blind formalization conflicts with the frozen, already persisted P3b formal objects (l.13, l.66): either accept unblinded ones (B-3 stays) or create a second formalization with no rule for which counts — a hidden decision. MINOR: no audit standard for formalizations |
| C-3 deterministic budget unit, canonical order, interrupted run re-executed | B-4, F9c | works. MINOR: when the budget is fixed (under β, after hardness is predictable; OPEN-only lever) |
| C-4 all judgment inputs and their audits complete before E_close; resolution by a different ruler/auditor | D-B, F14b, F18, N-a | closes them. **MATERIAL:** auditor/ruler shopping (re-audit until it passes, both directions). MINOR: emission while waiting; "audit all" cost |
| C-5 pre-data Kind P judgment inputs in the GL hash | F16, N-b, B-6 | works; MINOR: implies a separate pre-data vocabulary for Kind P; inherits V-12 |
| C-6 code hygiene; new `REPRODUCTION-PENDING`; ROBUST iff R1–R5 | F13b/c, F20, D-E, B-8 | works; MINOR: an always-crashing deterministic check must get `INSTRUMENT`, not loop |
| C-7 vacuous disposals listed separately; N2 (d) plants partition-split sets | B-5 | works |
| C-8 vocabulary and generic-symbol list as judgment inputs, both directions declared | B-3 | discloses, does not remove; MINOR: under (β) the vocabulary is unblinded by construction and must be called so |

**Reading.** The subtractive part of B (delete the gate, delete the invalidation, verdict as a pure function of frozen inputs) survived two independent test passes. Every **additive** procedural rule — B's own (B3, B8, L-mech) and the orchestrator's (C-1, C-2, C-4) — drew a new MATERIAL finding. This is the fourth consecutive round with that pattern. Following the commissioning task ("Do not create a new normative proposal version until the design analysis establishes a defensible direction"), no v1.8 was drafted.

## 7. Comparison of approaches

| | **A: narrow repair of v1.7** | **B: simplified design (full, with C-1…C-8)** | **B-core: subtractive repair only** (orchestrator's synthesis) | **C: stop, v1.7 stays NEEDS-REVISION** |
|---|---|---|---|---|
| What it is | patch NM-1 (components as candidates) and NM-2 (exposure-keyed invalidation or OPEN) plus partial/minor items | B1–B11 plus conditions | delete the l.68 gate and the l.76 invalidation; state the verdict as a pure function of the structural inputs frozen at E_close (v1.7 l.69, l.75) and the recorded, hashed evidential stage outputs, with no adoption-timing rule added; fix the code hygiene (C-6) and the reporting (C-7); **leave every other procedural-integrity issue as a declared open item** with its identifier | no drafting |
| Logical defensibility | the component fix is verdict-equivalent to deletion but keeps non-local effects; the reviewer's NM-2 fix (invalidate exposed rulers' rulings) is excluded by the task | high for the core; procedural layer has three open MATERIAL findings (C-1, C-2, C-4) | high for what it contains; claims nothing about the open procedural items | — |
| Timing manipulation | NM-2 replaced, not removed, if done by addition | lowest in principle; B-2/C-2 invocation selection open | timing levers of NM-1/NM-2 removed; invocation selection, audit shopping and adoption timing stay declared open | v1.7's levers remain on paper; nothing is computable before S5 |
| Completeness | N-a…N-h, D-A…D-F open unless patched | covers most; three MATERIAL open | incomplete **by declaration**: the open list is explicit | incomplete |
| Complexity | unchanged or higher | about the same as v1.7 once conditions are added | lower than v1.7 | — |
| Reproducibility | N-c deadlock stays | replay + deterministic checks, binding-invocation rule open | v1.7's "re-run must match" kept (deadlock declared, N-c open) | — |
| Repair-induced defect risk | high (history: every additive round) | high for the additive part (shown this round) | lowest of the drafting options: deletions only, each already tested by two passes | none now |
| Open human decisions | V-1…V-13 | V-1…V-13, H-B1, stage list / S5c gate | V-1…V-13 (H-B1 only if L-mech is ever proposed; not needed for B-core, which keeps L-J1) | V-1…V-13, plus how to proceed later |

## 8. Recommendation (orchestrator; PROPOSAL, not a decision)

**B-core**, followed by a **full** fresh independent review (not a focused one, F-f), and with the procedural-integrity layer treated as a **separate, explicitly scoped design problem** rather than patched into the criteria text.

Reasons:
1. The two MATERIAL v1.7 defects are cured by deletion alone; the deletions were tested by an independently built suite in two passes, and the cure produced no false ROBUST or NCTF there.
2. Every additive rule tried this round drew a MATERIAL finding. Continuing to add rules in the same text is, on the evidence of four rounds, the main source of defects.
3. The open procedural issues (which invocation binds, audit shopping, when an outcome may be adopted, blind formalization against frozen records) are questions about how the recovery pass and its records are run. They are better settled together with the recovery charter and any later tooling (each needing its own act) than by more criteria wording.
4. Nothing is computable before S5. Waiting costs nothing scientifically today; the binding deadline is "before any S5 data" (V-12).

**Review status of B-core (declared).** B-core is the orchestrator's synthesis after phase 3. Its parts were tested (the two deletions in phases 1–2 in both linkage modes; C-6 and C-7 in phase 3), but the package as a whole has **not** been reviewed, and the orchestrator drafted every earlier failing repair. The full review in option (1) is therefore a condition, not a formality.

**What B-core would and would not achieve.** It would remove NM-1 and NM-2 and the D-C, F13 and F20 defects. It would **not** make the criteria ready for V-1 adoption as a complete rule set: the open procedural items (§10) would remain declared, and the full review would have to judge whether declaring them is acceptable. **This memo does not claim V-1 is ready.**

C is a defensible alternative if the human prefers not to spend another cycle now. A, done by addition, is not recommended.

## 9. The decision that needs the human

**Q-1 (HUMAN; one decision).** Which approach, if any, is authorized next?
- **(1) B-core:** draft v1.8 by deletion only (remove the l.68 gate and the l.76 invalidation; verdict as a pure function of the frozen structural inputs and the recorded evidential stage outputs; C-6 and C-7), listing every remaining procedural item as declared-open with its identifier; then one **full** fresh independent review. No new procedural rules.
- **(2) Full B:** a further drafting cycle on C-1, C-2 and C-4 (and H-B1), with a full review — the recent rounds suggest a high risk of new material defects.
- **(3) Narrow A:** patch v1.7 (not recommended).
- **(4) C:** stop; v1.7 stays NEEDS-REVISION; resume later, e.g. together with the recovery charter.

Not asked now (one decision at a time), but reserved: V-1…V-13; H-B1 (only if L-mech is ever pursued); the stage list and the S5c gate (C-1); whether a separate procedural-integrity design item is opened, and under which act.

## 10. Traceability of findings

| ID | Origin | Status after this assessment | Under B-core |
|---|---|---|---|
| NM-1 | round 9b, MATERIAL | confirmed, wider (D-C) | resolved by deletion (F1–F4, F12b, F13d, F14a) |
| NM-2 | round 9b, MATERIAL | confirmed | resolved by deletion (F5–F7) |
| M-A | 9a, partial | moot without the gate (locality) | resolved |
| M-B | 9a, partial | unblinded rulings: disclosed; non-deterministic steps: open | partly; non-deterministic steps declared open (B-2/C-2) |
| m-1 | 9a, partial | early computation: disclosure only | resolved |
| m-3 | 9a, partial | stale `COVERAGE` row (= N-g, F13b) | resolved (C-6) |
| m-7 | 9a, partial | both directions of the change of meaning to be declared (= N-f) | resolved if the text states both |
| m-9 | 9a, partial | wording slots for late candidates (= N-h) | resolved (wording) |
| N-a | 9b, minor | failed post-close audit (F18) | open (C-4 has a MATERIAL finding) |
| N-b | 9b, minor | pre-data Kind P rulings (F16) | resolvable by C-5 (reviewed: works) |
| N-c | 9b, minor | non-deterministic steps (F15) | open (B-2, C-2) |
| N-d | 9b, minor | O1 reading in a FACT row (F12) | editorial, open |
| N-e | 9b, minor | V-13 omits D-ETR-0 and the stopping rule after results | drafting fix; ruling stays V-13 |
| N-f | 9b, minor | direction one-sided | as m-7 |
| N-g | 9b, minor | stale `COVERAGE` row | as m-3 |
| N-h | 9b, minor | wording slots | as m-9 |
| nits (4) | 9b | l.27 cites l.596 not l.561; reduction under checker defect; "symmetric: OPEN" only for K-EG; V-12 options do not separate the access sub-question | editorial; the V-12 split is a drafting change, the ruling stays V-12 |
| D-A | this suite | no budget/attempt rule | resolvable by C-3 (reviewed: works; MINOR on timing) |
| D-B | this suite | abstention silently terminal | open (C-4 MATERIAL) |
| D-C | this suite | NM-1 OPEN→NCTF | resolved with NM-1 |
| D-D | this suite | interrupted computation | resolved for computations; solver runs via C-3 |
| D-E | this suite | no code for pending reproduction | resolvable by C-6 (reviewed: works) |
| D-F | this suite | conflicting-ruling lever | rescue direction removed; OPEN direction remains (dispute is evidence) |
| B-1…B-8 | Approach B review | — | not incurred by B-core, which does not adopt B3, B8 or L-mech; B-5 handled by C-7; B-8 by C-6 |
| C-1, C-2, C-4 | conditions review, MATERIAL | open | not adopted; recorded as open design questions of the procedural layer |

## 11. Files inspected and changed

**Inspected (orchestrator):** PROD `.claude/CONTEXT.md` (S-Series block), `.claude/S-SERIES-TODO.md` (header and verdict-criteria lines), `.claude/sessions/2026-10-15.md` (headings), PROD `P3B-GOVERNANCE-LOG.md` l.2206-2218 (G-LOG-0140); W `VERDICT-CRITERIA-PROPOSAL-v1.7.md` (full), `VERDICT-CRITERIA-REVIEW.md` (headings, l.576-651); sha256 of every file in W `verdict-criteria/`. **Inspected (subagents):** v1.7 (full) and REVIEW l.576-651 only; neither opened the governance log or any source document.

**Changed (this task):** W — this memo (new) and `VERDICT-CRITERIA-REVIEW.md` (round 10 pointer appended); PROD — `.claude/CONTEXT.md`, `.claude/S-SERIES-TODO.md` (verdict-criteria pointer), `.claude/sessions/2026-10-15.md` (appended). Hashes and commits are in the review record's round 10 entry and the session log.

## 12. Not accessed, executed, changed or authorized

- Not read or searched: corpus content, S5 data or outputs, batch inputs, ledgers, discovery-population records, candidate or witness archives, hold-out or seal-list contents, `*.jsonl`, brainstorming, reviews, 20-FAMILIES, 02-FILES. The G-LOG-0140 search was not repeated; the exposed fragments were not investigated.
- Not executed: Run-3, S5, S5a/S5b/S5c or any run; no synthetic study or empirical analysis (the fixtures are logic examples, not a study, and validate no theory); H-19 not accessed, unsealed or scored.
- Not changed: prereg_v1, prereg_v2, their frozen tests, Freeze 1/2, O1, the governance log, v1.7 or any earlier proposal version.
- Not decided: V-1…V-13 (V-12 and V-13 included), H-B1, Q-1. No verdict criterion adopted; no scientific verdict claimed; no governance act created. Nothing pushed.
