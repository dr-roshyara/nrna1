# Theory-recovery execution blueprint (2026-10-17)

> # ⛔ PLANNING DOCUMENT — DECIDES, AUTHORIZES AND CHANGES NOTHING

**Status and basis.**
- Session A, under O1. No corpus, discovery, hold-out, ledger or seal content was read.
- It **consumes** the governed workflow; it is not a second one (ES-005.4). Every stage below cites its governing text.
- Where none exists, the stage is marked **GAP** and attributed to its owner.
- Labels: **[F]** verified fact, **[I]** interpretation, **[R]** recommendation, **[U]** unresolved.
- Source map: a read-only worker with file:line evidence (P3b v1.7; OP; B1 Freeze 1; ADD v1.5; v1.8 proposal; theory-track v1 draft; GL).

**Verified state, 2026-10-17 [F].**
- 0 of 1,975 labels measured (GL l.1695). No H-06 record exists.
- The four Principal decisions in `20261017_PRINCIPAL-DECISION-SHEET-V12-G0.md` (sha `6aadaeae…`) are undecided; GL is unchanged at 2,231 lines.
- W HEAD is `7ba2b33a2`. The packet (`bdc4e3ae…`), the sheet, the readiness report and the H4 addendum are uncommitted.

## 0. The one architectural finding that matters most

- **[F] The pipeline is fully governed up to S5b. From synthesis to verdict it is a proposal or undefined.**
  - S5 → S5a → S5b, their schemas and their statistics are adopted (P3b §9D/§9E, §13; G-LOG-0041 §P).
  - The **recovery charter** (how candidate theories are built from S5b records) **does not exist**. G-LOG-0028 defers it to "after S5b". The freeze act has contents (B1 l.87) but no procedure. The verdict rules (v1.8) are unadopted.
- **[I] This is the largest scientific risk.**
  - Theory *construction* is the step with the most researcher freedom: which records to combine, when to stop, how to formalise.
  - If its procedure is fixed only after S5b results are visible, the choice can follow the results. That is the "residual post-results window" (v1.8 V-13).
- **[R] Recommendation for later Principal decisions.** Decide V-13. If (α), the procedure is fixed before any S5 data, then authorize **drafting** the recovery charter (documents only).
  - **[U] Unresolved: does this need an act on O1?**
    - O1's act text (G-LOG-0125, D-ETR-1) carries over "G-LOG-0028 after S5b".
    - v1.8 says (α) "plausibly departs from O1" (P-5 item 6) and that "V-13 (α) also needs an act on O1" (l.407). It withdrew its own V-13 recommendation for this reason (M-C, l.526).
    - So (α) needs **two** acts: V-13 = (α) and an O1 act. Drafting reads no corpus, but that does not settle the O1 question.
  - This is not one of the four current decisions.

## A. Theory construction: the workflow mapped onto the governed stages

| # | Step | Governing text [F] | What makes it scientific | Status |
|---|---|---|---|---|
| A1 | **Observe** (S5): per-label reading → objects and register records | P3b §13.6; H-06 acceptance | Only H-06-accepted records count as measured (AM-2, GL l.1695) | adopted; not authorized (G3–G5) |
| A2 | **Cross-object candidates** (S5a step 1): generators over the hashed pass snapshot | P3b §9E l.757–822; H-15/H-17 (K=64, k∈{2,3}, cluster permutation, BH) | Mechanical and blind: the analyst sees `unit_key`, not the labels | adopted; S-1 decision pending |
| A3 | **Blinded findings** (S5a step 2) and **CORPUS hypotheses** (S5b) | §9E steps 2–3; §13.2 l.1214–1216 | Each hypothesis carries `falsification_condition`, `competing_hypotheses[]`, `contradicting_evidence[]` (§13.6 profile, l.1299) | adopted |
| A4 | **Generate competing candidate theories** from S5b records | **GAP: recovery charter** (G-LOG-0028; v1.8 N1, P-5, V-13) | [R] The charter must require, for every explained phenomenon, ≥ 2 rival candidates **plus** the artefact/null explanation (Model 0; B1 §4 three-way comparison). A candidate = claim set + formal object + scope | undefined |
| A5 | **Formalise**: precise propositions, formal object, weakest adequate structure | OP §14; P3b §13.11 (RC-7b/7c); v1.8 J1 link graph | A claim without a decidable truth condition is not admitted | adopted (§13.11); J1 proposed |
| A6 | **Predict**: TEST-DEFINED plans, hashed in an earlier run | P3b §13.10a l.1426–1465 | Narrowing after the fact creates a POST-HOC-NARROWED record; predictions exist only for `claim_type = EMPIRICAL-GENERALIZATION` (ADD §7) | adopted |
| A7 | **Attack**: counterexample searches A–D, with population, method, completeness and termination bound | OP §15–§16; P3b §13.10/§13.10a; v1.8 N3 (i)–(vi) | The search plan is registered before it is run; failed searches are reported | adopted (N-items proposed) |
| A8 | **Separate inspiration from test** | B1 l.87; OP §13 | The S5b records that *inspired* a candidate reach at most DISCRIMINATING. PREDICTIVE needs scored hold-out predictions (§13.9b l.1388–1389) | adopted |
| A9 | **Record every disposition**: retained, revised (new version), rejected, unresolved | §13.9a statuses; v1.8 manifest | Registrations cannot be withdrawn (v1.8 P-5) | partly adopted |
| A10 | **Freeze**: statement, formal object, predictions, falsifiers, thresholds, all hashed | B1 l.87 | **GAP: no freeze procedure or act form** | contents frozen; procedure undefined |
| A11 | **Corroborate**: single unseal, blind scoring | ADD §7; GL l.848 | Only if G-0.1 → L2 → L3 → L4 | prohibited today |
| A12 | **Verdict** | v1.8 §5–§8 | ROBUST / NO COHERENT / OPEN, with reason codes | proposal; D3 and the V-items pending |

**[I] Guard against pattern-as-theory.**
- A recurring pattern is at most RECURRENT; an explanation must be DISCRIMINATING against its rivals and the null (§13.9b).
- A plausible narrative with no decidable prediction stays HYPOTHESIS.
- "NO COHERENT THEORY FOUND" and "OPEN" are legitimate outcomes (OP §0).

## B. Mathematical and statistical methods (what each can and cannot answer)

| Method | Already governed? [F] | Answers | Cannot answer / main threat |
|---|---|---|---|
| Permutation tests H1, H2, H4 vs Model 0; Holm α = 0.05 | frozen (prereg_v2) | whether the reconstructed corpus shows ordering, forward-revision or birth patterns beyond the null | Whether the pattern is a property of the domain rather than of the reading protocol (H2: Kind P note Q3; CA-8 needs the C1 model) |
| S5a cell test (cluster permutation, BH) | frozen (H-17) | which cross-object co-occurrences exceed matched controls | Causation; dependence beyond the cluster structure |
| Monte Carlo precision (B) | D2 pending | how precisely each p-value is estimated: SE ≈ √(p(1−p)/B) | Validity (that comes from the design). Power is mainly design-driven, but B sets the smallest attainable p, 1/(B+1), which matters under Holm, and discreteness makes power non-monotone in m (D2 table) |
| θ_D / θ_A / θ_E reliability; R2 replicate runs | defined (B1 §1); θ_D has no threshold (V-5) | measurement error of the AI reader (the "observer") | Validity of what is measured; the C1 observer model is missing |
| Formal logic: coherence by witness or SAT certificate; link graph | proposed (v1.8 §3) | whether a claim set is jointly satisfiable and connected | Truth: a coherent theory can be false |
| Counterexample search with a termination bound | adopted (§13.10a) | refutation within a declared population | Completeness beyond that population |
| Hold-out scoring (Jeffreys beta-binomial MC, seed 20260924; Holm) | adopted, prohibited (ADD §7) | out-of-sample confirmation within the programme | Independent replication; representativeness (periphery, L-9) |

**Threats to name in every analysis [I]:**
- **dependence:** one programme, one author, AI-written sources (RA-15 D defeaters, ARCH l.418–424);
- **missingness:** only 916 of 2,779 files carry dated positions (v1.8 F10; a **file-level** count). How many accepted objects have dated timelines is unknown until S5, and the selection mechanism is unknown [U];
- **selection:** S5 covers the Tier U/Z subset; the hold-out is the periphery;
- **multiplicity and researcher degrees of freedom:** handled by E_close plus the hashed manifest only if the charter fixes the procedure before data;
- **base rates:** every rate is compared against Model 0 and the artefact model, never read alone;
- **sensitivity:** generation sensitivity (V-9) and alternative specifications reported, not chosen;
- **stopping:** a pre-declared stopping rule for the recovery pass (P-5).

**No numerical estimate is given here** [R]: none can be honestly computed before authorized observations exist.

## C. Machine learning (permitted only after adjudicated S5 data; candidate generation only)

**Rule [F].**
- No ML before adjudicated S5 data (B1 l.97; OP l.194).
- Afterwards, only retrieval, clustering, anomaly detection, embeddings, prioritisation and similarity, always against lexical/TF-IDF, graph and frequency baselines (baselines: B1 l.97; permitted uses: OP l.195).
- ML never decides status, verdict, weight, truth, provenance or acceptance (B1 l.97; OP l.196).
- Exploratory results are excluded from the core (v1.8 l.121). v1.8 does not mention ML explicitly, so this is applied to ML outputs by inference [I].

| Technique [R] | Purpose | Inputs (authorized when) | Assumptions and biases | Independent check | Use |
|---|---|---|---|---|---|
| Embedding clustering of accepted register statements | propose concept groupings for A4 | accepted S5 records (after the first H-06 acceptance) | the embedding model's own semantic bias; AI-written text clusters by style | beats the TF-IDF clustering baseline; groupings must survive S5a cell tests | exploratory |
| Community detection on `dependency_edges` | structure candidates (modules, bounded contexts) | accepted objects' edges | dependence on the reader's edge extraction (θ_D) | compare with the degree-preserving null (curveball, as frozen) | exploratory |
| Change-point / sequence models on dated timelines | maturation-stage candidates (process theory T_P-like) | dated `timeline[*]` of accepted objects | dated subset unknown until S5; the protocol imposes historical order (F1/F3) | must beat H2's frozen Model 0 and the B1 §4 artefact models. Beating them is necessary, not sufficient, while the C1 observer model is missing. Never confirmatory (H2–H4 are the frozen tests) | exploratory |
| Contradiction (NLI) ranking | prioritise counterexample searches (A7) | accepted claim pairs | false positives on paraphrase; model trained on other domains | every flagged pair is adjudicated in a registered A–D search | exploratory |
| LLM-proposed relations between claims | candidate links for J1 | accepted records only | the same model family as the reader: shared errors | J1 rulings are blind and human/recorded; never auto-accepted | exploratory |

**Leakage controls [R].**
- No H-19, seal-list or quarantine material in any vocabulary, embedding fit, feature, tuning or candidate selection before the authorized evaluation (B1 l.87).
- Embeddings and models are fitted only on accepted discovery-population records.
- Model id, version, seed and baselines are recorded with each output.
- A positive ML signal is a *candidate observation*. It enters the theory only through the governed lifecycle (A3–A9).

**[I] The AI reader is itself an ML system.**
- θ_D, θ_A, θ_E and the R2 runs are its validation.
- The missing C1 observer model is the main unaddressed ML-validity gap: without it, CA-8 stays `INSTRUMENT` (v1.8 l.116).

## D. DDD and research architecture: responsibilities and transitions

**Context map [F + I].** OP §19 already defines the contexts (Evidence, Reconstruction, …) and its checks against template-driven aggregates. The grouping below is a **reading aid mapped onto OP §19, not a second context map**. Where they differ, OP §19 governs.

**Reading aid [I].**
- **Governance:** Principal, GL.
- **Measurement:** S5 readers, ledgers, H-06.
- **Analysis:** S5a/S5b.
- **Theory:** recovery pass, candidate manifest, formal objects, link graph.
- **Adversarial Review:** attack, audits, J1–J5.
- **Corroboration:** H-19 seal, unseal, scoring.
- **Verdict.**

Each context consumes the previous one's published records by hash. None writes another's records.

**Aggregates and events [I].**
- **Aggregates:** `CandidateTheory` (id, version, claim set, formal-object hash, scope, manifest entry); `Claim` (the §13.6 register record); `HoldOut` (seal state, one-shot).
- **Domain events:** `BatchAccepted`, `PassSnapshotTaken`, `CandidateRegistered`, `EcloseRecorded`, `TheoryFrozen`, `HoldOutUnsealed`, `PredictionsScored`, `VerdictRecorded`.

| Transition | Preconditions | Owner | Inputs | Output artifact | Proof it happened | Control type |
|---|---|---|---|---|---|---|
| T1 authorize S5 | the four decisions; D2; KP; D3; V-items; run-3; G3 → canary | Principal | packet, sheet | GL entry | GL entry | human |
| T2 S5 batch → BatchAccepted | T1; R7 trust root | readers / Principal (H-06) | batch inputs | ledger, acceptance record | `S5-ACCEPTANCE.jsonl` + witness | technical (R7) + human |
| T3 PassSnapshotTaken → S5a/S5b | all batches decided; S-1, A-1/A-2, R-3 | script, blinded analyst | snapshot | CROSS/CORPUS records | snapshot hash; G-13 | technical + researcher |
| T4 CandidateRegistered … EcloseRecorded | **recovery charter (GAP)**; V-13 | recovery procedure; blind J1 rulers | S5b records | candidate manifest | manifest sha in GL | researcher + human (J1) |
| T5 attack, revise | T4 | researcher, independent reviewer | manifest | §13.10a searches, dispositions | test-plan hashes from an earlier run | researcher |
| T6 TheoryFrozen | T5 | Principal act | candidate | frozen hash | GL entry (**GAP: act form**) | human |
| T7 HoldOutUnsealed | T6; G-0.1 = (A); L2 controls built; V-12b | Principal (L3) | — | seal state UNSEALED | GL entry + one-shot guard (**missing**, C5) | human + technical (**missing**) |
| T8 PredictionsScored | T7; L4 act | blind, corpus-naive scorer | frozen predictions | `P3B-PREDICTION-SCORES.jsonl` | scorer output hash (**no scorer yet**, C3) | technical (**missing**) |
| T9 VerdictRecorded | T8, or the NCTF/OPEN route; adopted verdict rules | Principal (J4) | all of the above | verdict record (§8.3) | independent reproduction (R5/N6) | human |

**[I] State-machine property.** The transitions form a strictly ordered chain with one-shot steps T7 and T8. Under G-0.2 = V-2 (ii), reachability of ROBUST requires T6 → T7 → T8 to be possible, i.e. G-0.1 = (A) and the L2 controls. The V-2 (i) Kind-P route (v1.8 l.191) needs no unsealing, but has its own gaps (C1, V-5, V-8, J1). Today, T4, T6, T7 and T8 each lack a governing procedure or tool, so ROBUST is not yet *operationally* reachable, whatever the rules say.

## E. Evidence traceability: the minimal candidate record (reusing existing fields)

| Field | Existing home [F] | Gap |
|---|---|---|
| candidate id, version (new version on revision, never overwrite) | v1.8 manifest (proposal) | needs the charter |
| exact propositions, claim kinds | §13.6 `statement`, `claim_type` (§13.9b) | — |
| predictions with thresholds | TEST-DEFINED plan + `test_plan_sha256` (§13.10a) | — |
| evidence references and provenance | `supporting_evidence[]`, `historical_anchor`, `derived_from_records[]` | — |
| assumptions, rivals, contradicting evidence | HYPOTHESIS profile (l.1299) | — |
| method and version | `run_id`, `contract_sha256`, `model_id` | ML model/seed/baseline fields (TRACK profile draft only) |
| counterexample searches and outcomes | `counterexample_search` (§13.10a) | — |
| limitations, open questions | **none** | add in the charter (as an extension, not a new schema) |
| decision rationale and authorization refs | GL entry ids | link field in the manifest (proposal) |
| exploratory vs confirmatory flag | `evidence_level`; ML outputs never core | explicit flag recommended |

## F. Critical-path todo list (dependencies from the records; no dates, no percentages)

| # | Item | Prerequisite | Deliverable | Acceptance | Blocker | Owner |
|---|---|---|---|---|---|---|
| 1 | V-12, G-0.1, V-12b, G-0.2 | — | four GL entries | each recorded separately | your decision | Principal |
| 2 | D2 (+ RQ-1); seed draw act | 1 (V-12) | GL entries | B, seed, single run fixed before data | decision | Principal |
| 3 | KP-1…KP-4 | 1 (G-0.2, V-12, V-12b) | GL entry (+ hash if registered) | before data | decision | Principal |
| 4 | D3; V-5, V-8, V-13, other V-items; verdict-rule adoption | 1 | GL entries | before data | decisions; V-studies | Principal |
| 5 | **Recovery charter draft** (only if V-13 = α) | V-12; V-13 = (α); **an act on O1** (G-LOG-0125 carries G-LOG-0028 "after S5b") | charter document, reviewed | fixed before any S5 data | three Principal acts | Principal → researcher |
| 5b | Generation-sensitivity test (v1.8 N2 (d), V-9) | 5; before the recovery pass | sensitivity report | as the charter specifies | V-9 | researcher |
| 6 | Run-3 rehearsal | G2 approved (G-LOG-0117); **execution (Decision C) DEFERRED** until the quiet-period conditions hold and the preflight prints `PREFLIGHT-OK` (GL l.1906) | evaluated rehearsal | brief r5 §5 | quiet period; your preflight | Principal |
| 7 | G3 → counted canary → S5 authorization | 2–4, 6 | GL entries | gates passed | decisions | Principal |
| 8 | R-3; S-1; A-1/A-2; m-1/m-2 | before S5a | tests, plans, fixes | each per its act | authorizations | Principal → researcher |
| 9 | G-0.1 L2 controls (registry, transcript audit, freeze → GL hash, unseal guard, scorer) | 1 (G-0.1 = A) | EP-01 plan, then tooling | reviewed and tested | authorizations | Principal → researcher |
| 10 | **S5**: chronological reading of 1,975 labels; H-06 per batch | 7 | accepted batches | AM-2 measured | production | readers / Principal |
| 11 | S5a → S5b | 10, 8 | CROSS/CORPUS records | G-13 | — | script / analyst |
| 12 | recovery pass → E_close; attack; freeze | 11, 5 | manifest; frozen candidates | P-5; B1 l.87 | charter | researcher / Principal |
| 13 | unseal (L3) → scoring (L4) | 12, 9 | scores | ADD §7 | acts | Principal / scorer |
| 14 | verdict | 13 or the NCTF/OPEN route | verdict record | independent reproduction | adopted rules | Principal |

**Parallel without crossing a safety boundary [I]:**
- items 2–4 can be taken together after 1;
- 5 and 9 (documents and plans) can run alongside 7, but **not during run-3 (6)**. Every Claude session on PROD and its worktrees must be stopped during run-3 (G-LOG-0117 F5); run-2 failed for exactly this reason (G-LOG-0116), and G-LOG-0125 halts D-ETR-0 work in the quiet period;
- 8 alongside 10.

**Never in parallel:** anything after 10 with any pre-data decision.

## G. Risk register

| Risk | Kind | Status | Consequence | Mitigation (owner) |
|---|---|---|---|---|
| The exposed reviewer session is unidentified (GL l.808–810) | evidence exposure | open | the C1 bar cannot be verified | recover the id from the orchestrator's transcript (L2; Principal) |
| Four of five scoring safeguards are not enforceable | policy ≠ tooling | open | G-0.1 (A) remains paper-only until L2 | L2 plan (item 9) |
| No per-session read log for general sessions; hooks are Write/Edit only | policy ≠ tooling | open | V-12b is auditable only by manual transcript review | registry + transcript audit (item 9) |
| **No recovery charter; the post-results window (V-13)** | methodology | open | theory construction could follow the results | item 5 |
| The C1 observer model is missing | validity | open | CA-8 `INSTRUMENT`; process patterns may be protocol artefacts (H2 Q3) | design study (Principal act) |
| Professor's corpus exposure (G-LOG-0141, incl. 20-FAMILIES) | evidence exposure | by design | barred roles; contamination through outputs | V-12b; never read the Professor's notes in drafting roles |
| G-LOG-0140 fragment print (batch-input fields) | evidence exposure | recorded | relevant only under V-12 (c) | V-12 ruling |
| Same-model-family reviews only | review independence | standing | shared blind spots | D5 outside review |
| Stale worktree governance log (to G-LOG-0110) | record integrity | known | misreading state | D1: PROD log authoritative |
| Hold-out is the periphery, from the same programme | generalisation | inherent | the positive verdict is limited in scope | mandatory wording (G-0.2) |

## H. Review record

**Independent review (same model family, so scrutiny rather than proof): PASS WITH CORRECTIONS.** All findings are applied.
- **M1:** the O1 act is needed for V-13 (α), not only a change to G-LOG-0028.
- **M2:** no parallel sessions during run-3 (F5).
- **M3:** charter prerequisites; the generation-sensitivity test; run-3 Decision C is DEFERRED.
- **Minor:** OP §19 governs the context map; citation corrections; missingness unit; B and power; the baseline is Model 0 plus the artefact models; the V-2 (i) caveat.

19 citations were spot-checked and all hold.
