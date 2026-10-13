# Scientific verdict criteria for the S-Series programme — v0

> # ⛔ PROPOSAL — NOT APPROVED FOR EXECUTION

| | |
|---|---|
| **Kind** | Research proposal (decision package). It defines **when** each programme-level outcome may be stated. It is not a theory, not a protocol change, not an authorization |
| **Authority** | Drafted under G-LOG-0140 (2026-10-13): drafting and independent review only. **Nothing here is in force until a separate human act adopts it** |
| **Inputs used** | governing documents only: OP = `prompts/S-SERIES-OPERATING-PROTOCOL.md`; ARCH = `prompts/KNOWLEDGEOS-RESEARCH-ARCHITECTURE.md` v1.2; P3b = `prompts/20260924_2311_p3b-phase1-continuation-protocol-v1.7.md`; ADD = `prompts/20260924_1625_p3b-H19-holdout-addendum-v1.5.md`; B1 = `audit-p3b/20260927_B1-EXPERIMENT-DESIGN-FREEZE-PROPOSAL.md` (Freeze 1); `research/prereg_v2.py` (frozen, G-LOG-0137); `research/RESEARCH-LEDGER.md`; TT = `audit-p3b/theory-track/THEORY-TRACK-PROTOCOL-v1.md` (DRAFT); GL = PROD `P3B-GOVERNANCE-LOG.md`; AUD = `audit-p3b/verdict-criteria/CRITICAL-PATH-AUDIT-2026-10-13-RECORD.md` |
| **Not used** | corpus content, S5 data or outputs, ledgers, slices, witness archives, hold-out or seal-list contents, `_batch_input*` |
| **Frozen artifacts** | unchanged. Where a criterion needs something the frozen design does not give, it is listed as a dependency (§9, §12), not added to the frozen design |

Labels used below: **FACT** (cited), **DERIVED** (mechanical consequence of cited facts), **PROPOSAL** (new, needs a human act), **HUMAN** (a decision the documents cannot settle).

---

## 1. What is already authorized (FACT)

| Outcome | Status in the governing documents |
|---|---|
| `ROBUST THEORY FOUND` | named as a legitimate outcome (OP §0 l.12; §27 l.273: "CONCLUDE (robust theory, or no coherent theory)"). **No criteria anywhere** (AUD report 1, A.4) |
| `NO COHERENT THEORY FOUND` | same (OP l.12, l.273); the ledger: "'No coherent theory found' is a valid outcome" (LDG l.5). **No criteria** |
| `OPEN — INSUFFICIENT EVIDENCE` | **not defined** in OP, ARCH, P3b, the ledger or GL (AUD report 1, A.4). OP l.12 names only the two outcomes above. → **This third outcome is a PROPOSAL** and needs an explicit act (decision V-1) |

Related facts that constrain any criterion:

- **F1.** OP pipeline order (§13 l.151-153): … surviving invariants → theory candidate → **independent corroboration** → canonical theory → final verdict.
- **F2.** P3b §13.9a STATUS ∈ {SUPPORTED-IN-CORPUS, REFUTED-IN-CORPUS, UNDETERMINED-FROM-CORPUS, ROUTED-TO-GOVERNANCE}; "Absence of contradiction is never confirmation"; "'Not found' is never 'false'" (l.1371-1373).
- **F3.** P3b §13.9b evidence ladder PATTERN-OBSERVED → RECURRENT → DISCRIMINATING → PREDICTIVE → THEORY-SUPPORTED; PREDICTIVE needs a confirmed H-19 prediction; non-EMPIRICAL-GENERALIZATION claims top out at DISCRIMINATING; "No level, including THEORY-SUPPORTED, means 'verified' or canonical" (l.1379-1399).
- **F4.** ARCH RA-15: four statuses A SOURCE-SUPPORTED, B RECONSTRUCTION-VALID, C THEORY-CONSISTENT, D INDEPENDENTLY CORROBORATED, never collapsed; "Repetition NEVER raises maturity" (l.392-424). RA-4: Layer 5 (canonical → specification → implementation) is unreachable from both research contexts (l.123, l.295).
- **F5.** H-16: N_support = 2 (GL G-LOG-0041 §P, l.797).
- **F6.** B1 §2: R2-INVARIANT iff the test decision agrees and the 95% label-cluster bootstrap CI of the paired effect difference contains 0; an R2-FRAGILE candidate "cannot rise above EXPLORATORY". B1 §4: a candidate advances only if it beats Model 0, every reconstruction-artifact model and the competing model.
- **F7.** prereg_v2 (frozen): confirmatory {H1, H2, H4}, Holm at α = 0.05 (R3); exploratory {H3, H5}, BH q = 0.05, "never cited as confirmation" (B1 §5). Outcome readings: REJ; NR-P (H2 only, π = 0.7, G-LOG-0133); NR-U / NR / UNT / DATA-DEFECT read **OPEN**; "H1 and H4 non-rejections read OPEN" (G-LOG-0133). H1 under D0 licenses only "serial dependence … present beyond Model 0; source/agent unresolved" (prereg_v2 l.80).
- **F8.** H-19 is sealed; "no unseal, no S5c scoring, no use of H-19 predictions"; "S5c requires a separate human decision" (GL l.848, P3B-ESC-0001). ADD §6: after a breach "the human then decides whether predictions may still be scored". ADD l.268: "One unseal, no changes after".
- **F9.** "Measured" = VERIFIED → §21 AUDITED → H-06 ACCEPTED; pilot and development evidence are never measured data (OP §21 l.215). "Never interpret reliability as validity" (OP l.190).
- **F10.** Temporal scope (P3b §14.4c, A.10): UNORDERED → "no temporal claim at all"; WITHIN-SLICE [t] support and refutation only from sources dated ≤ t; ACROSS-TIME is a research-time construct, never attributed to a historical point. Most files are undated (1,612 of 2,779 MTIME-only, P3b §14.4c).
- **F11.** Absence-based statements are restricted to non-hub labels (P3b §23 item 3b).
- **F12.** G-LOG-0028 (non-normative): a formal synthesis methodology "shall be defined in a separate, versioned charter after S5b".
- **F13.** OP §23: a "material unresolved scientific interpretation" needs a human gate. ARCH §7: "Final canonicalization … later, by governance".

## 2. The object of the verdict, and six layers that must not be merged

**PROPOSAL P-1 (object).** The programme verdict is a statement **about this corpus's discovery population under this method**: whether a coherent, falsifiable theory is recoverable from it and survives attack. It is **never** a statement that a theory is true of the knowledge-management domain, of other projects, or of the world. (Basis: TT non-equivalences 1–3, TT l.62-66; OP l.15 "Nothing in the material is truth".)

**PROPOSAL P-2 (layers).** Every verdict report carries, per core claim, the highest layer reached in each column. The layers are reported separately and never summed.

| Layer | Question | Established by (existing instrument) | What it never implies |
|---|---|---|---|
| **L-H** historical reconstruction | did the corpus state this, when, with what provenance? | RA-15 A + B; §13.9 OBSERVED; temporal scope (F10) | that the statement is correct |
| **L-C** internal consistency | is the formalised claim set jointly satisfiable, non-vacuous, falsifiable? | §13.11 formal standard; OP §14-15; a recorded satisfiability witness | that the theory fits the data |
| **L-E** empirical support in corpus | does the corpus's own record exhibit it, beyond Model 0, artifacts and competitors? | §13.9a SUPPORTED-IN-CORPUS; §13.9b DISCRIMINATING; prereg_v2 REJ; B1 §4; R2-INVARIANT | that it generalises beyond the checked population |
| **L-R** reproducibility | does the structure survive an independent re-reading? | B1 R1/R2, θ_D | validity (F9: reliability ≠ validity) |
| **L-P** predictive validation | does a prediction persisted before unseal hold on unseen, source-disjoint material? | §13.9b PREDICTIVE via ADD §7 | external corroboration (the hold-out is the same programme, §5.4) |
| **L-J** final scientific judgment | does the human adopt the computed verdict? | a governance act (F13) | canonical status (RA-4; separate act) |

## 3. Definitions (PROPOSAL)

- **Claim.** A record at TEST-DEFINED or later (P3b §13.9) with `claim_type`, `temporal_scope`, population and a persisted test plan (`test_plan_sha256`, §13.10a), or a prereg_v2 confirmatory hypothesis.
- **Theory candidate T.** A registered set of claims with (i) one shared formal object (OP §14 questions answered: empirical object, domain, codomain, relation, assumptions) and (ii) a stated scope. A list of unrelated generalizations is not a theory candidate.
- **Core claim.** A claim of T that meets every admission condition CA-1…CA-9 (§4). The verdict rests on core claims only. Other claims of T are reported with their layers but carry no weight.
- **Coherent core.** The core claims of T, provided (a) they are jointly satisfiable (a script-checked witness model, or a SAT/SMT certificate where the claims are finite-domain propositions); (b) no derived contradiction is recorded; (c) they are connected through T's formal object; and (d) there are at least **k_min** of them (§9, HUMAN V-3; recommended 2).
- **Search adequacy.** Whether the search that failed to find something could have found it: coverage (census scope, terminal predicate, hub scope) **and** power (pre-registered, never post hoc).

## 4. Claim-level admission conditions (PROPOSAL; each maps to an existing instrument)

A claim is a **core claim** only if all of the following hold.

| # | Condition | Existing source |
|---|---|---|
| CA-1 | **Provenance.** Every evidence item is measured data (F9) from the discovery population; RA-15 A and B recorded for every source-derived element; constructed elements labelled `[C]/[S]/[E]` (ARCH §2B) | OP §21; ARCH RA-15, §2B; ADD §2 |
| CA-2 | **Pre-registration.** The test plan was persisted in an earlier run than the test (§13.10a); `claim_type` frozen with it; no POST-HOC-NARROWED record without independent support | P3b §13.10a |
| CA-3 | **Formalization and falsifiability.** A formal object meeting §13.11; the test plan names an observation that would refute it; non-vacuous (≥ N_support independent instantiations, which CA-4 already requires) | P3b §13.11, §13.10; OP §14 |
| CA-4 | **In-corpus status.** STATUS = SUPPORTED-IN-CORPUS (all six §13.9a conditions, N_support = 2, census-scope B and D, discrimination against each listed competitor, DIFFERENTIATED control) | P3b §13.9a; F5 |
| CA-5 | **Beyond Model 0, artifacts and competitors.** For prereg hypotheses: confirmatory outcome REJ under Holm, with the licensed reading only. For CORPUS candidates: evidence level ≥ DISCRIMINATING. In both cases B1 §4's three-way comparison passed | prereg_v2; P3b §13.9b; B1 §4 |
| CA-6 | **Structural invariance.** R2-INVARIANT | B1 §2 |
| CA-7 | **No unresolved counterexample.** No REFUTED-IN-CORPUS item within the claim's temporal scope; every contradiction resolved by an audited non-applicability check | P3b §13.9a (2), §21 item 6; §14.4c |
| CA-8 | **Attributable to the source.** The licensed reading attributes the structure to the corpus, not to the reconstruction agent. A reading carrying "source/agent unresolved" (H1 under D0) fails CA-8 until an observation-process model (TODO C1) resolves it | prereg_v2 l.80; G-LOG-0132 |
| CA-9 | **Predictive validation** (only under option V-2 = STRICT): for each EMPIRICAL-GENERALIZATION core claim, PREDICTIVE (≥ 1 PREDICTION-CONFIRMED, none PREDICTION-FAILED, ADD §7 scoring minima and Holm over all persisted predictions) | P3b §13.9b; ADD §7 |

**Excluded from the core in every case (DERIVED from FACT):** exploratory results (H3, H5, BH-family findings; B1 §5 "never cited as confirmation"); R2-FRAGILE candidates (B1 §2); pilot and development evidence (F9); theory-track outputs (TT §9: agreement with S5 is reproduction, not RA-15 D; the track issues no verdict); external-theory correspondence (§13.9a condition 6; §13.12); ML outputs (OP §18).

## 5. `ROBUST THEORY FOUND`

### 5.1 Operational definition (PROPOSAL)
At least one theory candidate has a **coherent core** (§3) whose every claim meets CA-1…CA-9, under the option chosen at V-2, stated over its declared population and temporal scope.

### 5.2 Necessary and sufficient conditions
- **Necessary:** R1 a registered theory candidate T; R2 a coherent core of ≥ k_min claims; R3 every core claim meets CA-1…CA-8; R4 under STRICT, every EMPIRICAL-GENERALIZATION core claim meets CA-9, and the core contains at least one such claim; R5 the verdict record (§8.3) is complete and a reviewer reproduces the mechanical part; R6 the human adopts it (L-J).
- **Sufficient:** R1–R6 together. DERIVED: they are sufficient only for the **scoped** statement of §5.7, never for any prohibited conclusion.

### 5.3 Required evidence, provenance and corroboration
- Evidence: measured S5 data (H-06 accepted), S5a/S5b CORPUS records, prereg_v2 outputs, R2 results, and (STRICT) H-19 scoring output. All with hashes.
- **Corroboration level (PROPOSAL P-3).** Within-corpus independence under §9E.3 (N_support = 2 independent PRIMARY occurrences) is **corpus-internal replication**. It is required (CA-4) but is **not** RA-15 D. DERIVED: every corpus source belongs to one programme, and RA-15's first test defeats D when "the second source is the first one's neighbour" (ARCH l.422). Whether any within-corpus source can earn D is not settled by ARCH → HUMAN V-4. Under STRICT, the corroboration required for ROBUST is out-of-sample prediction (L-P), reported under that name and never as "independently corroborated".

### 5.4 Chronology, temporal scope, formalization, falsification
- Every core claim carries its computed `temporal_scope` (F10). WITHIN-SLICE claims are stated "at [t], the corpus shows …"; ACROSS-TIME claims are stated as research-time constructs; an UNORDERED claim may be a core claim **only** if its content makes no temporal assertion.
- Formalization per CA-3; falsification per CA-2/CA-3 (a persisted refuting observation); counterexample search recorded with its search space and coverage. "No counterexample found is not a proof unless the search was exhaustive over the relevant finite domain" (OP l.174). A universally quantified core claim is stated over the checked finite population.

### 5.5 Counterexamples, contradictions, vacuity, competing models
- A verified in-scope counterexample to a core claim removes it from the core (CA-7). If the core then falls below k_min or loses coherence, ROBUST is not met.
- A narrowed restatement is a new POST-HOC-NARROWED record (§13.10a). DERIVED: under STRICT it cannot reach CA-9 after the unseal, because ADD l.268 forbids changes and a second unseal. It stays at best in OPEN (reason UNCORROBORATED).
- Vacuity: a claim with no instantiation, or a test with an UNT/VAC outcome, fails CA-3/CA-5.
- Competing models: if a surviving competitor is not discriminated, the claims that distinguish T from it fail CA-4 (condition 3). ROBUST may then rest only on claims entailed by **every** surviving competitor (a competitor-invariant core), and only if those claims were themselves pre-registered and meet CA-1…CA-9. Extracting such a core after the results creates new records (CA-2).

### 5.6 Missing evidence and uncertainty
- Any CA condition that cannot be evaluated (stage not run, data inaccessible, threshold undecided) is **not met**. It is never assumed met.
- Uncertainty is reported per core claim: test p-value and Holm level, effect size with CI, R2 CI, θ_D estimate and bound, scoring posterior (ADD §7), coverage counts and exclusions (hubs, FIREWALL-BLOCKED, undated).

### 5.7 Permitted and prohibited conclusions
- **Permitted (exact form):** "Within the discovery population of this corpus, under method [version], the claims C₁…C_k form a coherent, falsifiable theory candidate that survived the pre-registered attack [and, STRICT: was predictively validated on the sealed, source-disjoint hold-out of the same programme]. Scope: [population, temporal scope, hub exclusions]."
- **Prohibited:** that the theory is true of the domain or of other organisations; that it is canonical, a specification, or implementation-ready (RA-4; P3b l.1397); that it is "independently corroborated" unless V-4 grants D; that it covers material outside its scope; that it holds at historical points for ACROSS-TIME constructs; that non-core claims of T are supported.

### 5.8 Reproduction by a reviewer
The verdict record (§8.3) lists each core claim with its hashes and each CA result. A reviewer recomputes CA-2, CA-4 (rule check), CA-5, CA-6, CA-9 and coherence (a) mechanically from persisted records, and audits the recorded human judgments (J1, J2 in §8.2).

### 5.9 Reachable now?
**No.** DERIVED: CA-1 needs measured S5 data, and S5 production is not authorized (G3–G5, AUD report 2). Under STRICT, CA-9 needs S5c, which is prohibited (F8), plus the ADD §6 ruling on scoreability after the breach.

## 6. `NO COHERENT THEORY FOUND`

### 6.1 Operational definition (PROPOSAL)
An **adequate, completed** search under the approved procedure produced no theory candidate with a coherent core, and **every** registered candidate was disposed of by a recorded negative ground (6.2 N3). It is a statement about what this search found. It is not a refutation of every possible theory.

### 6.2 Necessary and sufficient conditions
- **N1 Completion.** The P3b terminal predicate holds (P3b §23 items 1–4); S5a and S5b are complete; the theory-recovery pass under an approved post-S5b charter (F12) ran to completion over the discovery population.
- **N2 Adequacy.** (a) Coverage: census-scope searches performed (NEGATIVE-BOUNDED does not count, §13.10a); claim scope respects hub exclusions (F11). (b) Power: every non-rejection used as a negative ground is a pre-registered powered non-rejection (today only H2's NR-P, G-LOG-0133); NR, NR-U, UNT, VAC and DATA-DEFECT read OPEN (F7) and are **not** negative grounds. (c) Instrument: reconstruction disagreement is shown not to make the tests inadequate, under a rule fixed before S5 data (§9 row θ_D, HUMAN V-5).
- **N3 Disposal.** Each registered candidate has at least one recorded negative ground: (i) a core-critical claim REFUTED-IN-CORPUS within scope with no surviving narrowed version; (ii) jointly unsatisfiable with no coherent sub-core of ≥ k_min claims; (iii) not falsifiable as stated after a recorded formalization attempt with reviewer concurrence; (iv) a powered non-rejection against Model 0 (N2 b); (v) R2-FRAGILE; (vi) fails B1 §4 against an artifact model by a pre-registered criterion.
- **N4 Nothing pending.** No candidate is left undisposed because of a missing stage, evidence or threshold.
- **Sufficient:** N1–N4 plus the verdict record and a human act.

**Mutual exclusivity (DERIVED).** ROBUST needs a candidate with a coherent core meeting CA-1…CA-9; N3 needs every candidate disposed of on a negative ground. No negative ground applies to a coherent core whose claims meet CA-4, CA-5, CA-6 and CA-7, because each ground (i)-(vi) contradicts one of these, so the two outcomes cannot both hold. Ground (iii) is the exception to check: it applies only to non-formalizable claims, which fail CA-3 anyway.

### 6.3 Evidence, corroboration, chronology
Evidence and provenance as in §5.3 (measured data only). No corroboration level is required for a negative ground; a refutation needs a verified PRIMARY in-scope source (§13.9a). Temporal: a WITHIN-SLICE claim is refuted only by sources dated ≤ t; an UNORDERED claim only by order-independent counterexamples (§14.4c rule 3). A later contradiction of a WITHIN-SLICE claim records change over time, not refutation.

### 6.4 Missing or insufficient evidence
Any candidate whose disposal depends on missing evidence makes N4 fail → OPEN. **Absence of a found theory is NCTF only when N2 adequacy holds**; otherwise it is OPEN (reason COVERAGE, POWER or INSTRUMENT).

### 6.5 Permitted and prohibited conclusions
- **Permitted (exact form):** "Within the discovery population of this corpus, under method [version], the completed search found no coherent, falsifiable theory candidate that survived the pre-registered attack. Candidates and their negative grounds: [list]. Surviving isolated regularities (not a theory): [list]."
- **Prohibited:** "the corpus contains no theory"; "KnowledgeOS is false / has no valid theory"; "the authors had no theory"; any statement about unprocessed, hub-excluded, FIREWALL-BLOCKED or hold-out material; treating an OPEN-read non-rejection as evidence of absence.

### 6.6 Reachable now?
**No.** DERIVED: N1 needs S5, S5a/S5b and an approved charter, none authorized or existing. N2 (c) needs V-5.

## 7. `OPEN — INSUFFICIENT EVIDENCE` (PROPOSAL; not adopted, V-1)

### 7.1 Definition
The outcome whenever neither §5 nor §6 holds. It is the **default** before evaluation. It is a legitimate, informative result, not a failure, and never a hidden positive or negative.

### 7.2 Mandatory reason codes (one or more; each lists the evidence that would resolve it)

| Code | Fires when | Resolving evidence |
|---|---|---|
| `STAGE` | a required stage is not authorized or not executed (S5, S5a/S5b, charter, S5c) | the stage's authorization and completion |
| `COVERAGE` | the search is incomplete: terminal predicate not met; NEGATIVE-BOUNDED; scope limited to a thread or a subset | completion at census scope |
| `POWER` | a decisive test is NR, NR-U, UNT, VAC or DATA-DEFECT; the dated subset is too small for an order claim | pre-registered powered data |
| `INSTRUMENT` | reconstruction adequacy not established (θ_D rule undecided or exceeded; R2 not computed); source/agent unresolved (CA-8) | θ_D/R2 results; an observation-process model |
| `UNDISCRIMINATED` | a surviving competitor is not discriminated and no competitor-invariant core qualifies | a pre-registered discriminating test |
| `UNCORROBORATED` | a coherent core meets CA-1…CA-8 but not CA-9 (STRICT) | PREDICTIVE under an authorized S5c |
| `UNORDERED` | the decisive content is temporal and rests on undated material | dated evidence |
| `CRITERIA` | a rule or threshold the decision needs is undecided (V-2…V-5, k_min) | the human act |

### 7.3 Term discipline (RA-9)
Bare "OPEN" already means three things: prereg_v2 hypothesis readings ("OPEN (not rejected)", prereg_v2 l.159-161), the ledger's status-path exit (LDG l.56), and this programme outcome. The programme outcome is always written in full, `OPEN — INSUFFICIENT EVIDENCE`, with its reason codes. A hypothesis-level OPEN maps to reason code `POWER` (NR, NR-U, UNT) or `INSTRUMENT` (DATA-DEFECT).

### 7.4 Permitted and prohibited conclusions
- **Permitted:** "No verdict can yet be reached. Reasons: [codes]. In-corpus findings so far: [per-claim layers]."
- **Prohibited:** reading `UNCORROBORATED` as "robust in corpus"; reading `POWER` or `COVERAGE` as "no theory"; stating any outcome without its reason codes.

### 7.5 Reachable now?
**Yes, and it is the only reachable outcome now:** `OPEN — INSUFFICIENT EVIDENCE` (STAGE, CRITERIA). DERIVED from §5.9 and §6.6.

## 8. Decision procedure

### 8.1 Order
1. Evaluate CA-1…CA-9 per claim, mechanically where possible.
2. Per candidate, compute the core and check coherence.
3. If some candidate meets §5.2 R1–R5, the computed outcome is ROBUST.
4. Otherwise, if N1–N4 hold, NCTF.
5. Otherwise OPEN with every applicable reason code.
6. A human act adopts or rejects the computed outcome (L-J). A rejection is recorded with reasons. The outcome is never altered silently, and the criteria are never changed after results (OP l.191).

### 8.2 Human-judgment points (explicit, recorded, auditable)
- **J1:** connectedness of a core through T's formal object, where it is not machine-checkable.
- **J2:** non-applicability checks of contradictions (already audited, §21 item 6).
- **J3:** reviewer concurrence for negative ground (iii).
- **J4:** final adoption.

### 8.3 Verdict record (fields)
Per candidate: id, formal object hash, claims with `test_plan_sha256`, `claim_type`, `temporal_scope`, STATUS, `evidence_level`, RA-15 A–D, prereg outcome and Holm level, B1 §4 results, R2 result and CI, θ_D estimate and bound, H-19 scoring output (if any), CA-1…CA-9 booleans with evidence pointers, core, coherence witness, negative grounds. Programme level: computed outcome, reason codes, criteria version and sha256, instrument hashes, the human act reference. A verdict script is **not** implemented here (tooling is not authorized). Its specification is a later EP-01 item.

## 9. Thresholds (no new number without a basis)

| Threshold | Value | Basis | Status |
|---|---|---|---|
| α (confirmatory, Holm) | 0.05 | G-LOG-0118; B1 §5 | FACT, frozen |
| q (exploratory, BH) | 0.05 | B1 §5; prereg_v2 | FACT, frozen; never confirmation |
| N_support | 2 | H-16, G-LOG-0041 §P | FACT |
| NR-P (H2 only) | power ≥ 0.8 at π = 0.7 | G-LOG-0133 | FACT, frozen |
| R2-INVARIANT | decision agrees and 95% CI contains 0 | B1 §2 | FACT, frozen |
| H-19 scoring minima | ≥ 5 P-components with a baseline; n_s ≥ 10; Holm over persisted predictions | ADD §7 l.223, l.247 | FACT |
| Vacuity guards | as frozen in prereg_v2 | B1 §3; prereg_v2 | FACT |
| **k_min** | 2 (recommended) | definitional: a theory relates claims under a shared formal object; one claim is a regularity, not a theory | **PROPOSAL, HUMAN V-3** |
| **θ_D adequacy for NCTF (N2 c)** | **no value proposed** | a value needs a pre-data attenuation analysis (how much reconstruction disagreement erases the confirmatory effects), analogous to pass 0c, on synthetic data only. Choosing a number now would be arbitrary | **UNRESOLVED, HUMAN V-5** |
| "agreement ≥ 0.90" (B1 §1 c) | metric unnamed | affects θ_E naming only. These criteria do not use θ_E | not used; open elsewhere (AUD report 2) |

## 10. Adversarial test cases

| # | Case | Proposed verdict | Why |
|---|---|---|---|
| 1 | No theory-bearing material within the permitted scope | **If** the scope is the full discovery population and N1–N2 hold: NCTF (candidates: none; grounds: N3 vacuously satisfied). **If** the scope is partial (a thread, a pilot, or today's nothing-read state): OPEN (COVERAGE or STAGE) | a partial scope cannot support a population statement. N2 adequacy separates "found none" from "could not have found any" |
| 2 | Coherent as formalised, no independent empirical support | OPEN (UNCORROBORATED if CA-1…CA-8 hold; otherwise POWER, COVERAGE or INSTRUMENT, whichever CA fails) | coherence is L-C only (TT non-equivalence 3) |
| 3 | Contradicted by a verified source within its temporal scope | the claim leaves the core (CA-7). ROBUST only if a coherent core of ≥ k_min remains. A narrowed restatement is a new record: under STRICT it stays OPEN (UNCORROBORATED) after the unseal. If every candidate falls this way and N1–N2 hold: NCTF | §13.9a REFUTED; §13.10a narrowing; ADD l.268 |
| 4 | Two plausible competing models explain the surviving observations | OPEN (UNDISCRIMINATED), unless a pre-registered competitor-invariant core meets the ROBUST conditions, in which case ROBUST for that core only, with both models reported | §13.9a condition 3; B1 §4 |
| 5 | The result depends on undated or unordered material | temporal content: no temporal claim (§14.4c), so OPEN (UNORDERED). A claim restated without temporal content is a new record. An order claim may rest on the dated subset only, and needs power there (else POWER) | F10 |
| 6 | Evidence insufficient to distinguish competing explanations | OPEN (UNDISCRIMINATED). Never NCTF, because the candidate is not disposed of (N4) | N3/N4 |
| 7 | Required validation stage not authorized or executed | OPEN (STAGE). The outcome of an unrun stage is never inferred | §5.6, §6.4 |
| 8 | Survives bounded checks, not shown beyond the checked domain | ROBUST is possible **only** in the scoped form of §5.7. Any statement beyond the population is prohibited; the universal form stays outside the programme's reach | OP l.174; LDG "∀ is a check over this finite set"; P-1 |
| 9 | H1 rejects Model 0 under D0 | the H1 claim fails CA-8 → OPEN (INSTRUMENT) for that claim | prereg_v2 l.80 |
| 10 | The theory track and S5 agree on a claim | reliability evidence (L-R) only, raising no CA condition | TT §9; RA-15 "Repetition never raises maturity" |
| 11 | Many CORPUS candidates; one passes in corpus by chance | under STRICT, CA-9 applies Holm over all persisted predictions (ADD §7), which controls the chance pass. Under QUALIFIED, nothing controls it (§11 item 2) | ADD §7 |
| 12 | H-19 scoring yields PREDICTION-FAILED for a core claim | the claim fails CA-9 (none failed is required). If the remaining core < k_min: OPEN or, if every candidate is disposed and N1–N2 hold, NCTF. A failed prediction is a negative ground of type (i) only if the scoring rule makes it a verified counterexample; otherwise it counts as failure of CA-9 | P3b §13.9b |

## 11. Self-attack: ambiguities and contradictions found

1. **Timing vs G-LOG-0028 (F12).** The note defers a synthesis *methodology* to a post-S5b charter. These criteria define the *decision rule*, not the method. Fixing them before data follows OP l.191 (no rule changes after results). PROPOSAL: the adoption act states that the charter may add stricter conditions and may not relax these. (V-6)
2. **The QUALIFIED alternative risks a forking path.** If ROBUST were allowed without CA-9, a positive verdict could rest on many in-corpus candidates with no family-wise control across candidates, since §13.9a is a rule check, not a test with an error rate. This is the main reason for recommending STRICT.
3. **STRICT makes ROBUST depend on a prohibited stage.** That does not predetermine the result: ROBUST is unreachable *now*, not in principle. NCTF is unreachable now as well (§6.6). Both outcomes are symmetric in needing unrun stages; OPEN is the honest current state.
4. **RA-15 D in a single-programme corpus.** If "same programme" defeats D for every within-corpus pair, D is unattainable from this corpus and the hold-out, which comes from the same programme. P-3 therefore names L-P "out-of-sample validation" and never "independent corroboration". V-4.
5. **Circularity of framework-shaped measurements.** Claims tested on agent classifications that use the corpus's own categories (e.g. the H4 birth kinds) can reproduce the framework rather than the source. CA-5 (artifact models) and CA-8 address this only partly; the residual is reported under INSTRUMENT until an observation-process model (TODO C1) exists.
6. **Coherence decidability.** Claims that are coherent but not formalizable fail CA-3. This yields OPEN, not NCTF, unless the recorded formalization attempt and the reviewer's concurrence (J3) establish ground (iii). The cost is that a valid but informal theory cannot be found ROBUST. That cost is accepted, because the goal is a falsifiable theory.
7. **NCTF depends on the recovery procedure.** "Not found" is relative to the candidates the approved procedure generates. The NCTF wording (§6.5) carries this. A missed theory is a known limitation, not a hidden assumption.
8. **The θ_D gap.** Because no adequacy rule exists, NCTF is blocked on V-5. ROBUST is not blocked by it, since R2 handles reproducibility at the claim level. This asymmetry is intended: an unreliable instrument can hide a theory, but cannot certify one that passes R2.

## 12. Human decisions (one at a time; none taken by this document)

| # | Decision | Options | Recommendation |
|---|---|---|---|
| **V-1** | Adopt the three-outcome taxonomy with `OPEN — INSUFFICIENT EVIDENCE` and its reason codes | adopt / two outcomes only | **adopt**: without it, every incomplete state would be forced into one of two outcomes it does not support |
| V-2 | Corroboration for ROBUST | **STRICT** (CA-9 PREDICTIVE required) / QUALIFIED (ROBUST-IN-CORPUS without CA-9) | STRICT (§11 items 2–3) |
| V-3 | k_min | 2 / 1 / other with stated basis | 2 |
| V-4 | Reading of RA-15 D for within-corpus sources | within-corpus §9E.3 independence ≠ D (P-3) / it can be D | ≠ D |
| V-5 | NCTF adequacy rule for θ_D | commission a pre-data synthetic attenuation analysis, then fix the rule before S5 data / no rule (NCTF then unreachable) | commission the analysis |
| V-6 | Relation to the post-S5b charter | the charter may add, not relax / the charter may replace | add, not relax |

**Adoption act text (for V-1…V-6 together or separately):** "Adopt VERDICT-CRITERIA-PROPOSAL v[n] (sha256 …) with V-2 = …, V-3 = …, V-4 = …, V-5 = …, V-6 = …, as the pre-registered verdict rule of the S-Series programme. It authorizes no stage, read, run or unseal."

## 13. What this proposal does not authorize

No corpus read; no S5, S5a/S5b, S5c or run-3; no hold-out access or unseal; no change to ARCH, P3b, ADD, B1, prereg_v1/v2, Freeze 1/2 or the theory-track drafts; no verdict script or other tooling; no canonicalization or implementation-readiness claim (RA-4). Adopting it would fix decision rules only.
