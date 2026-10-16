# Scientific verdict criteria for the S-Series programme — v1.8

> # ⛔ PROPOSAL — NOT APPROVED FOR EXECUTION

| | |
|---|---|
| **Kind** | Research proposal (decision package). It defines **when** each programme-level outcome may be stated. It is not a theory, not a protocol change, not an authorization |
| **Authority** | Drafted under G-LOG-0140 (2026-10-13): drafting and independent review only. **Nothing here is in force until a separate human act adopts it** |
| **Version** | v1.8 applies the **B-core** repair to v1.7 (sha256 `b75cd6daed184910…`; round-9 re-review NEEDS-REVISION, MATERIAL NM-1 and NM-2). The Principal authorized option 1 of question Q-1 in `VERDICT-CRITERIA-DESIGN-ASSESSMENT-2026-10-15.md` (sha256 `e584555781eaa5f0…`). B-core repairs by deletion: the whole-set connectedness gate (v1.7 l.68) and the early-computation invalidation (v1.7 l.76) are removed. Besides the deletions, v1.8 adds only derived statements (locality, vacuous disposal), the C-6 code corrections, the C-7 reporting corrections and the round-11 wording corrections (§22.1). **No new procedural mechanism is added.** Unresolved procedural questions are listed in §22.3. v1.7 repairs v1.6 (sha256 `22f58237663133e6…`) after the round-8 focused re-review returned NEEDS-REVISION (1 MATERIAL NF-1, 5 MINOR NF-2…NF-6). v1.6 repairs v1.5 (sha256 `8f0a9d2f7d210465…`) after the round-7 final independent review returned NEEDS-REVISION (2 MATERIAL, 9 MINOR). v1.5 applies the three minor fixes of the round-6 focused verification of v1.4 (sha256 `1a43b205995f5376…`; PASS-WITH-MINOR-FIX, no material finding). v1.4 repaired v1.3 (sha256 `bd4f3d42dc4a9f65…`) after the round-5 re-review returned NEEDS-REVISION (3 MATERIAL, 3 MINOR). v1.3 repaired v1.2 (sha256 `eca0b5500c2ca069…`) after round 4 (4 MATERIAL, 3 MINOR). v1.2 repaired v1.1 (sha256 `ae6c7e15f1d59de0…`) after round 3 (2 MATERIAL, 5 MINOR). v1.1 repaired v1 (sha256 `1839b8387dc7c0b8…`) after round 2 (5 MATERIAL, 6 MINOR). v1 repaired v0 (sha256 `009458e621cc6258…`) after round 1 (9 MATERIAL, 7 MINOR). Record: `VERDICT-CRITERIA-REVIEW.md`. Repair maps: §14 (round 1), §15 (round 2), §16 (round 3), §17 (round 4), §18 (round 5), §19 (round 6), §20 (round 7), §21 (round 8), §22 (B-core, v1.8) |
| **Inputs used** | governing documents only: OP = `prompts/S-SERIES-OPERATING-PROTOCOL.md`; ARCH = `prompts/KNOWLEDGEOS-RESEARCH-ARCHITECTURE.md` v1.2; P3b = `prompts/20260924_2311_p3b-phase1-continuation-protocol-v1.7.md`; ADD = `prompts/20260924_1625_p3b-H19-holdout-addendum-v1.5.md`; B1 = `audit-p3b/20260927_B1-EXPERIMENT-DESIGN-FREEZE-PROPOSAL.md` (Freeze 1); `research/prereg_v2.py` (frozen, G-LOG-0137); LDG = `research/RESEARCH-LEDGER.md`; TT = `audit-p3b/theory-track/THEORY-TRACK-PROTOCOL-v1.md` (DRAFT); GL = PROD `P3B-GOVERNANCE-LOG.md`; AUD = `audit-p3b/verdict-criteria/CRITICAL-PATH-AUDIT-2026-10-13-RECORD.md` |
| **Not used** | corpus content, S5 data or outputs, ledgers, slices, witness archives, hold-out or seal-list contents, `_batch_input*` |
| **Disclosed exposure** | while this task was being prepared, an orchestrator search printed truncated fragments (≤ 260 characters) of 5 S5 batch-input lines: batch ids, field names, alias strings, no S-ids (GL G-LOG-0140, row "Disclosed deviation"). The description is GL's; the fragments have not been re-inspected or re-verified for this proposal. Nothing from them is used here. "Not used" above is a statement about use, not exposure (terms in §3, "S5 data"). Whether the exposure bears on any P-5 deadline is a human ruling (V-12); this proposal does not presume it either way |
| **Frozen artifacts** | unchanged. Where a criterion needs something the frozen design does not give, it is listed as a dependency (§9, §12), not added to the frozen design |

Labels: **FACT** (cited), **DERIVED** (mechanical consequence of cited facts), **PROPOSAL** (new, needs a human act), **HUMAN** (a decision the documents cannot settle).

---

## 1. What is already authorized (FACT)

| Outcome | Status in the governing documents |
|---|---|
| `ROBUST THEORY FOUND` | named as a legitimate outcome (OP §0 l.12; §27 l.273). **No criteria anywhere** (AUD report 1, A.4) |
| `NO COHERENT THEORY FOUND` | same (OP l.12, l.273; LDG l.5). **No criteria** |
| `OPEN — INSUFFICIENT EVIDENCE` | **not defined** in OP, ARCH, P3b, LDG or GL (AUD report 1, A.4). OP l.12 names only the two outcomes above. → **a PROPOSAL** needing an explicit act (V-1) |

**Timing (FACT and reconciliation).** TT §9 (l.301) defers verdict criteria to the post-S5b synthesis charter of G-LOG-0028 (non-normative, GL l.596). G-LOG-0140 (a later human act) authorizes drafting the criteria now, before any S5 data. This proposal defines the decision rule only. The synthesis *method* stays with the charter. If adopted, TT §9's deferral would be superseded for the decision rule (V-6).

Constraining facts:

- **F1.** OP pipeline order (§13 l.151-153): … theory candidate → **independent corroboration** → canonical theory → final verdict. OP §27 (l.272-273) makes the canonical step conditional ("CANONICALIZE (only on sufficient evidence) → CONCLUDE"), and ARCH §7 places canonicalization "later, by governance" (F13). A verdict reached without canonicalization is therefore within OP; this proposal claims no canonical status (§5.7).
- **F2.** P3b §13.9a STATUS ∈ {SUPPORTED-IN-CORPUS, REFUTED-IN-CORPUS, UNDETERMINED-FROM-CORPUS, ROUTED-TO-GOVERNANCE}; "Absence of contradiction is never confirmation"; "'Not found' is never 'false'" (l.1370-1373). For CROSS-OBJECT findings, SUPPORTED-IN-CORPUS "is not available at freeze" (L-1, l.1365).
- **F3.** P3b §13.9b ladder PATTERN-OBSERVED → RECURRENT → DISCRIMINATING → PREDICTIVE → THEORY-SUPPORTED. PREDICTIVE needs a confirmed H-19 prediction. Non-EMPIRICAL-GENERALIZATION claims top out at DISCRIMINATING. "No level … means 'verified' or canonical" (l.1379-1399).
- **F4.** ARCH RA-15: A SOURCE-SUPPORTED, B RECONSTRUCTION-VALID, C THEORY-CONSISTENT, D INDEPENDENTLY CORROBORATED ("Phase 2 — and rarely"), never collapsed; "Repetition NEVER raises maturity" (l.392-424). RA-4: Layer 5 unreachable from both contexts (l.123, l.295).
- **F5.** H-16: N_support = 2 (GL G-LOG-0041 §P, l.797).
- **F6.** B1 §2: R2 is computed "for each pre-registered hypothesis H" (B1 l.48-50). R2-INVARIANT iff the test decision agrees and the 95% CI of the paired effect difference contains 0. R2-FRAGILE "cannot rise above EXPLORATORY". B1 §4: a candidate advances only if it beats Model 0, every listed reconstruction-artifact model and the competing model. B1 §5: "anything not in §3" is exploratory, "never cited as confirmation" (l.82).
- **F7.** prereg_v2 (frozen): confirmatory {H1, H2, H4}, Holm α = 0.05; exploratory {H3, H5}, BH q = 0.05. NR-P exists for H2 only, "licensed only at that effect: 'no forward share as large as 0.7'" (G-LOG-0133). NR, NR-U, UNT and DATA-DEFECT read **OPEN**, and "H1 and H4 non-rejections read OPEN". H1 under D0 licenses only "… source/agent unresolved" (prereg_v2 l.80).
- **F8.** H-19 is sealed: "no unseal, no S5c scoring, no use of H-19 predictions"; "S5c requires a separate human decision" (GL l.848, P3B-ESC-0001, a recorded **seal breach**). After a breach "the human then decides whether predictions may still be scored" (ADD §6 l.162-163). "One unseal, no changes after". A PREDICTION-FAILED "blocks PREDICTIVE … It is never read as REFUTED-IN-CORPUS" (ADD l.268-270). ADD §8: 26 components / 45 labels; ≥ 5 P-components needed; "UNDERPOWERED is never evidence of absence"; "weak by construction"; 96% periphery (L-9); prior exposure (L-11). B1 §6 calls the hold-out "the corroboration set" (B1 l.87).
- **F9.** "Measured" = VERIFIED → §21 AUDITED → H-06 ACCEPTED (OP §21 l.215). "Never interpret reliability as validity" (OP l.190).
- **F10.** Temporal scope (P3b §14.4c, A.10): UNORDERED → "no temporal claim at all". WITHIN-SLICE [t] support and refutation come only from sources dated ≤ t. ACROSS-TIME is a research-time construct. Only 916 files meet the file-level dated-position conditions, so at least 1,863 of 2,779 have no dated position.
- **F11.** Absence-based statements are restricted to non-hub labels (P3b §23 item 3b).
- **F12.** G-LOG-0028 (non-normative): a synthesis methodology charter "after S5b, informed by the empirical results of S5a and S5b" (GL l.596). **G-LOG-0125 (in-force human act, O1):** "Theory recovery follows S5a/S5b (P3b §9D/§9E) and G-LOG-0028 after S5b; no early corpus reads" (GL l.2010). O1 thereby carries G-LOG-0028's "after S5b" timing into a human act; G-LOG-0140 lists O1 as in force.
- **F13.** OP §23 (l.235): a material unresolved scientific interpretation needs a human gate. OP l.191: no rule changes after results except a governed, disclosed re-registration. ARCH §7: canonicalization is "later, by governance".

## 2. Object of the verdict and six layers that are never merged

**P-1 (object, PROPOSAL).** The verdict is a statement **about this corpus's discovery population under this method**: whether a coherent, falsifiable theory is recoverable from it and survives attack. It is never a statement that a theory is true of the knowledge-management domain, of other projects, or of the world (TT l.62-66; OP l.15).

**P-2 (layers, PROPOSAL).** Per core claim, report the highest layer reached in each row. The rows are never summed.

| Layer | Question | Instrument | Never implies |
|---|---|---|---|
| **L-H** historical reconstruction | did the corpus state this, when, with what provenance? | RA-15 A + B; §13.9 OBSERVED; temporal scope (F10) | that the statement is correct |
| **L-C** internal consistency | jointly satisfiable, non-vacuous, falsifiable? | §13.11; OP §14-15; a satisfiability witness | fit to the data |
| **L-E** empirical support in corpus | does the corpus's record exhibit it, beyond Model 0, artifacts and competitors? | prereg Holm REJ + B1 §4; or §13.9a + §13.9b | generalization beyond the checked population |
| **L-R** reproducibility | does it survive a re-reading? | B1 R1/R2 (prereg hypotheses only), θ_D | validity (F9) |
| **L-P** out-of-sample validation | does a prediction persisted before unseal hold on the sealed hold-out? | §13.9b PREDICTIVE via ADD §7 | corroboration from outside the programme (§5.3) |
| **L-J** final judgment | does the human adopt the computed outcome? | governance act (F13) | canonical status (RA-4) |

**Disclosed overlap.** Under V-7 (a), one confirmed prediction is used for both L-R (CA-6 for Kind K) and L-P (CA-9). Such a K claim therefore carries one observation in two rows, and the report must say so. A Kind P claim keeps the two rows separate (R2 and no L-P).

## 3. Definitions (PROPOSAL)

- **Claim kinds.**
  - **Kind P:** a confirmatory prereg_v2 hypothesis (H1, H2, H4).
  - **Kind K:** a P3b CORPUS candidate record at TEST-DEFINED or later, with `claim_type`, `temporal_scope`, population and a persisted `test_plan_sha256` (§13.10a). Its subtypes are K-EG (`claim_type` = EMPIRICAL-GENERALIZATION) and K-other.
  - Exploratory results (H3, H5, BH findings) and CROSS-OBJECT single findings (F2) are **neither** kind and are never core.
- **Theory candidate T:** a registered set of claims that shares one formal object (OP §14: empirical object, domain, codomain, relation, assumptions) and has a stated scope. **No connectedness or size test applies to the candidate as a whole** (v1.8; the v1.7 "isolated regularity" gate is removed, round-9 NM-1). Every candidate in the manifest is evaluated. Connectedness and size are tested only on subsets: through coherence (c)–(d) and through incoherence (c′), below. **Locality (DERIVED):** the disposition of a set depends only on its own claims, the J1 rulings among them, and the checks on its subsets. So a claim or a pair ruling affects only the sets that contain it, and a "not linked" ruling on a claim outside a coherent set cannot remove that set. A candidate whose C\*(T) has fewer than k_min claims has no subset of size ≥ k_min, so it is disposed vacuously under N3 (DERIVED; reported separately, §6.5).
- **Link graph of T (PROPOSAL):** one node per claim; an edge between two claims iff a J1 ruling records that they are linked through T's formal object (they share an element of its domain, codomain, relation or assumptions, OP §14). **One J1 ruling per pair.** Two conflicting rulings on the same pair are escalated (J5) and the pair counts as **unruled** until resolved. A set of claims is *connected* iff its induced subgraph is connected; this is then computed mechanically, so J1 rules on pairs, never on sets. **An unruled pair never benefits either outcome:** it counts as *no edge* when testing coherence (a coherent core needs ruled links), and as an *edge* when testing incoherence (a disposal cannot rest on a missing ruling). **The link graph is frozen at E_close:** every J1 pair ruling is made during the recovery pass and hashed into the manifest; a pair unruled or conflicted at E_close stays unruled for the verdict, and no ruling made after E_close is used. **Blind J1 (PROPOSAL):** J1 rulings are made from the claim statements and T's formal object only, with STATUS, test outcomes, prereg_v2/R2 results and scoring withheld from the ruler; a ruling made unblinded is recorded as such and disclosed in the outcome wording. **Change of meaning, disclosed:** pairwise connectedness is transitive (a chain a–b–c is connected even if a set-level judgement would not have joined {a, b, c}), and where all claims share the same elements of T's formal object the graph is complete and (c′) never fires. These effects work in both directions. (c′) fires less often, which makes disposal, and so NCTF, harder. A set joined only by a chain of pairwise links can also meet coherence (c), which can make ROBUST easier. (v1.7 stated only the first direction; round-9 m-7 and N-f.)
- **S5 data (term of G-LOG-0140; extent HUMAN, V-12).** G-LOG-0140 uses the term in the decider's words ("before any S5 data is accessed") and in its scope limits, where it is listed beside "outputs, ledgers, slices, witness archives". No governing document defines it, and its extent is **not settled here**. Two readings exist: **narrow**, S5 labels and outputs and results derived from them; **broad**, also the S5 batch inputs (the material assembled for the S5 readers). Wherever this proposal says "before any S5 data" (the Kind P deadline in P-5, V-13 (α), N2, §11.10), it means the term as the human rules under V-12; until then those deadlines cannot be applied and carry `CRITERIA`. Three relations to material are kept apart:
  - **exposure:** content displayed to a participant without being sought. One is recorded: G-LOG-0140's disclosed deviation (truncated fragments of 5 batch-input lines, described by GL as batch ids, field names and alias strings; not re-inspected or re-verified here);
  - **access:** the decider's own term ("before any S5 data is accessed"). Whether the orchestrator's search, which read and printed those fragments, counts as access in that sense is **part of V-12**, not settled here. No other opening of S5 material is recorded for this proposal;
  - **use:** relying on material in drafting. None, per GL and the "Not used" row.
- **Registration (PROPOSAL P-5; basis B1 §6 l.87, the hold-out is opened "only after a candidate theory is frozen (statement, formal object, predictions, falsifiers, thresholds, all hashed)", and OP l.191, no choice after results).** T is registered by hashing its claim set, formal-object hash, scope and J1 rulings (link-graph edges) and entering it in the **candidate manifest**. Only candidates in the manifest are evaluated under §5 and §6; elsewhere in this proposal, "registered under P-5" means "in the manifest at E_close". Registrations cannot be withdrawn.
  1. **Closing event E_close (fixed, procedural).** The recorded completion of the approved recovery pass (N1): the pass's pre-declared stopping rule has fired, its complete output is written as the hashed candidate manifest, and the manifest's sha256 is entered in GL as a record (not a decision). **Proof:** the manifest file and its GL record. The time of E_close is set by the stopping rule fixed in the charter before the pass starts, never by when a verdict is computed, when a result becomes visible, or when an operator chooses. **Mechanical procedure (PROPOSAL):** the recovery procedure is deterministic given its recorded inputs; its only human steps are the J1 pair rulings (blind, recorded, J5-audited); any other human step must be enumerated in the charter and recorded per instance. R5 and N6 reproduce the manifest by re-running the procedure on the same inputs with the recorded J1 rulings; a mismatch is `INSTRUMENT` and no candidate set is used until resolved. If the pass ends without its stopping rule firing, or the procedure is altered during the pass, there is no E_close: N1 fails and the outcome is OPEN (`STAGE`), never NCTF.
  2. **Ordering duties.** E_close precedes (i) every §8.1 computation and (ii) every unseal act. A **§8.1 computation** is exactly one of: a per-claim admission boolean of §4; a coherence or incoherence disposition of a set for §5 or §6; C\*(T); an N3–N5 result; the computed outcome. Not §8.1 computations: the outputs of S5, S5a/S5b, prereg_v2, R2 and θ_D (inputs); J1 pair rulings; registration; and checks run inside the mechanical procedure (reproduced under R5/N6). **Early computation (consequence):** a §8.1 computation before E_close is a recorded deviation (§8.3). It does not move E_close and it changes no input. **No J1 ruling is invalidated because of when it was made** (v1.8; v1.7's invalidation rule is removed, round-9 NM-2). The only effect on rulings comes from the existing Blind J1 rule (§3): a J1 ruling made after its ruler saw information that rule withholds is a ruling made unblinded (§3): it is kept, recorded as such and disclosed. An unrecorded early computation, or an undisclosed exposure, cannot be detected; the GL ordering record and R5/N6 are the only evidence. This limit is declared, and the open items it leaves are listed in §22.3 (U-1, U-2). **Unseal before E_close:** breaks B1 l.87. Pass candidates stay in the manifest (they block NCTF as usual), but none of their K-EG claims can meet CA-9: they carry terminal `SCORING-UNAVAILABLE` (reason: unsealed before freeze), so no such candidate can be ROBUST under V-2 (ii) and none is disposed through scoring. The effect is symmetric: OPEN.
  3. **Who must be registered by when.**
     - Candidates containing **Kind P** claims: registered **before any S5 data** (V-12), by a hash entered in GL, and **carried into the manifest by reference, all of them**: a Kind P candidate with a pre-data GL hash that is missing from the manifest still counts as registered (it is evaluated and blocks NCTF as usual), and the carry-over is checked under R5/N6 (a). The manifest cannot add a Kind P candidate. Kind P candidates are not pass output: they are assembled before any data, so N2 (d) does not apply to them. S5a/S5b analysts see the data that determine H2 and H4 before the prereg_v2 outputs exist (round-5 finding 5).
     - Candidates of **K-EG and K-other** claims: registered only as output of the recovery pass, i.e. by E_close. K-EG claims are thereby also registered before the unseal, as B1 l.87 requires. K-other claims, which never have a confirmatory outcome (P-4), are bound by E_close like every other kind.
     - Mixed P+K candidates cannot qualify: their K records exist only after S5b (OP §20). This is declared.
  4. **Candidates discovered during the pass.** Every candidate the pass emits before its stopping rule fires is in the manifest. Stopping is not an operator choice: a pass that ends otherwise has no E_close (item 1). Whether the stopping rule itself is adequate is tested by N2 (d), which runs the exact procedure and stopping rule on planted candidates; a weak stopping rule that recovers too few planted candidates fails N2 (d), so NCTF is unreachable (OPEN `COVERAGE`).
  5. **After E_close.** A candidate assembled or registered after E_close, or by any route other than the recovery pass (Kind P: other than the pre-data GL hash), is `POST-HOC-ASSEMBLED`. It can never satisfy §5.2 R1, it is **reported but blocks nothing** (N3 and N5 range only over manifest candidates), and every such candidate known to the programme at J4 must be listed in the verdict record and in the §5.7 or §6.5 report as "found after the close; not evaluated under these criteria", with any evaluation that nevertheless exists reported beside it. A late candidate known to be coherent is reported against N2 (d) in the NCTF wording (it is evidence about the search's sensitivity). It does not block NCTF, because a post-close blocker is exactly the lever P-5 removes; the human weighs it at J4.
  6. **When the generation procedure is fixed (HUMAN, V-13).** E_close removes operator timing from the close, but the candidate set is still determined by the recovery procedure, its stopping rule and its J1 criteria. The governing documents do not settle when these are fixed:
     - **(α)** fixed and hashed before any S5 data (V-12). With the mechanical-procedure requirement (item 1) and blind J1, nothing in the manifest depends on visible results; an unblinded J1 ruling or an enumerated human step is the declared exception. The pass itself still runs after S5b. Fixing the procedure before the data plausibly **departs from O1** (G-LOG-0125, in force), which carries G-LOG-0028's "after S5b, informed by the empirical results of S5a and S5b" (GL l.596, l.2010); O1 might instead be read as ordering only the recovery run. Which reading holds, and whether to amend O1, is the human's; (α) needs its own recorded act;
     - **(β)** fixed and hashed after S5b, as G-LOG-0028 says, but before the pass starts. Then the procedure, and through it which candidates exist (including K-other candidates that block NCTF, and omissions that ease it), is chosen with S5a/S5b and prereg_v2 results visible. This residual window **cannot be removed** under (β). It is declared, and every outcome under (β) carries in its permitted wording: "the candidate-generation procedure was fixed after in-corpus results were visible". Under (β) the N2 (d) test runs after the charter is fixed and before the pass, on synthetic material only (N2 d).
  7. **The G-LOG-0140 exposure.** It bears on P-5 only through the terms "S5 data" and "accessed" (the Kind P deadline and V-13 (α)). It is handled by V-12, without inspecting the material and without a ruling here.
  The Kind P extension of the deadline goes beyond B1 l.87, which speaks only of the unseal. Its basis is OP l.191 (no choice after results), applied to the assembly of T.
- **Coherent subset:** a set of claims that is (a) jointly satisfiable, by a script-checked witness model or a SAT/SMT certificate; (b) free of any recorded derived contradiction (each recorded with the claim set it is derived from); (c) connected in T's link graph, unruled pairs counting as no edge; and (d) of size ≥ **k_min** (V-3).
- **Core** (of T): any subset of T's claims each of which meets every admission condition applicable to its kind (§4). **Coherent core:** a core that is a coherent subset.
- **Incoherence standard (PROPOSAL, OP l.174).** A set of size ≥ k_min counts as **shown incoherent** only by (a′) a script-checked UNSAT certificate for it or for any of its subsets (unsatisfiability is monotone, so a certificate covers every superset), (b′) a recorded derived contradiction among its claims, or (c′) not being connected in T's link graph with unruled pairs counted as edges.
- **Dispositions.** Every set of size ≥ k_min that a verdict relies on has exactly one disposition:
  - **coherent** (all of (a)–(d));
  - **shown incoherent** ((a′), (b′) or (c′));
  - **undetermined**: everything else. Codes: `UNCHECKED` if a needed check or J1 pair ruling was never attempted; `INSTRUMENT` if a check was attempted without a witness or a certificate (solver timeout, UNKNOWN, resource limit), or if rulings conflict, or if a satisfiability witness for a set conflicts with an UNSAT certificate for it or any of its subsets or with a recorded derived contradiction among its claims (a checker or record defect, escalated; the set is undetermined, not coherent and not shown incoherent, until resolved). With this rule every set has exactly one disposition.
  An undetermined set **never** counts toward R2 (it has no witness) and **never** toward disposal (it is not shown incoherent). A missing, timed-out or inconclusive check is therefore never read as incoherence or as coherence.
- **Test reduction (DERIVED; assumes claims formalized in a monotone logic, as SAT/SMT checking presupposes).** Properties (a) and (b) are downward closed: every subset of a satisfiable, contradiction-free set is satisfiable and contradiction-free. Every connected graph on m ≥ k nodes contains a connected induced subgraph on exactly k nodes (repeatedly remove a leaf of a spanning tree). Hence **a set S has a coherent subset iff some connected k_min-subset of S (unruled pairs as no edge) is coherent; and every subset of S of size ≥ k_min is shown incoherent iff every k_min-subset of S that is connected with unruled pairs counted as edges is shown incoherent by (a′) or (b′).** This is exact for the definitions as written, not an approximation. For the evidence: a coherent set's witness, restricted to a subset, is that subset's witness only after a script re-check, which the reduction requires. Cost: at most C(n, k_min) set checks plus n(n−1)/2 J1 pair rulings for n claims; with k_min = 2, at most n(n−1)/2 of each, instead of up to 2ⁿ subsets.
- **Qualifying negative finding:** a claim-level finding of type (i), (iii), (iv), (v) or (vi) in §6.2 N3. It is recorded on the claim whatever the claim's role in T.
- **Residual completion C\*(T):** T minus every claim carrying a qualifying negative finding. Every other claim is treated as admitted, **including K-other claims**: they cannot be core under V-2 (i)/(ii) (P-4), but they are not refuted. Removing them would let a method limit dispose of a theory, and would make `claim_type`, declared after S5 at TEST-DEFINED, a lever (P3b l.1393-1394). This covers claims pending under any OPEN code, **terminal evidence codes included**, and claims that currently fail a condition without a qualifying finding (e.g. H1 under CA-8 until the C1 model, or R2-FRAGILE). An evidential gap or a method limit never removes a claim; only a qualifying finding does. No recomputation loop is needed: the findings are claim-level, so C\*(T) is computed once.
- **Disposal:** T is disposed iff every subset of C\*(T) of size ≥ k_min is shown incoherent, i.e. C\*(T) has no coherent or undetermined subset (§6.2 N3; tested by the reduction above), and the showing is independently reproduced (N6). **Consequences:**
  - findings on peripheral claims never dispose of T while another coherent subset survives in C\*(T);
  - a claim pending under a terminal code (e.g. `SCORING-UNAVAILABLE` after the one unseal) stays in C\*(T) for ever. Its candidate can then be neither ROBUST nor disposed (unless N3 disposes of it on other grounds, including vacuously when C\*(T) has fewer than k_min claims, §3), and the outcome is OPEN with a terminal code (§11.3);
  - if C\*(T) has fewer than k_min claims, the condition holds vacuously (**vacuous disposal**, DERIVED). It is reported apart from disposals by incoherence showings, with its cause: T itself had fewer than k_min claims, or qualifying findings [list] reduced C\*(T) below k_min (then the disposal is both finding-backed and vacuous) (§6.5). Its effect on the verdict is the same as v1.7's exclusion of a set below k_min: it neither supports ROBUST nor blocks NCTF.
- **Search adequacy:** coverage (census scope, terminal predicate, scope exclusions), power (pre-registered, never post hoc) and **generation sensitivity** (the recovery procedure finds a planted positive, §6.2 N2 d).

## 4. Admission conditions by claim kind (PROPOSAL)

| # | Condition | Kind P: instrument | Kind K: instrument | Gap → reason code |
|---|---|---|---|---|
| CA-1 | **Provenance:** measured data only (F9), discovery population, RA-15 A/B for source-derived elements, `[C]/[S]/[E]` labels (ARCH §2B) | prereg inputs from H-06-accepted labels | P3b record basis | — |
| CA-2 | **Pre-registration** before the data | prereg_v2 frozen (G-LOG-0137) | §13.10a earlier-run plan; no POST-HOC-NARROWED record without independent support | — |
| CA-3 | **Formal, falsifiable, non-vacuous** | frozen statistic and Model 0 (B1 §3); not UNT/VAC | §13.11 formal object; refuting observation named | — |
| CA-4 | **In-corpus support** | Holm **REJ**, licensed reading only (F7) | STATUS = SUPPORTED-IN-CORPUS (§13.9a, N_support = 2) | — |
| CA-5 | **Beyond Model 0, artifacts, competitors** | B1 §4 three-way comparison. For H2, the licensed reading carries the frozen caveat "partly method-constrained … need not be a property of the domain" (prereg_v2 l.26, l.82-83), which the report must keep | evidence level ≥ DISCRIMINATING (§13.9b) plus §13.9a condition 3. B1 §4's artifact models are **not defined** for K records → V-7 (CA-5 part) | K: `CRITERIA` until V-7 |
| CA-6 | **Reproducibility** (B1 l.53: "A theory needs both" R1 and R2) | R1: θ_D reported per decision field and within the V-5 adequacy rule; **and** R2-INVARIANT with the V-8 precision requirement | R1: the same θ_D rule (V-5) for the fields its records rest on; **and** the V-7 (CA-6 part) instrument. Under V-7 (a) the CA-9 prediction serves, with the overlap disclosed in §2 | P: `CRITERIA` until V-5 and V-8; K: `CRITERIA` until V-5 and V-7; θ_D exceeded → `INSTRUMENT` |
| CA-7 | **No unresolved in-scope counterexample** | — (statistical claim; contradictions enter via CA-4) | no REFUTED-IN-CORPUS in scope; contradictions resolved by an audited non-applicability check (§21 item 6) | — |
| CA-8 | **Attributable to the source, not the agent** | the licensed reading must not say "source/agent unresolved". H1 under D0 fails. H2 and H4: met only once the C1 model shows the reading is not an artifact of agent classification, wherever it rests on one (e.g. H4's birth kinds, §11.5) | the same test applied to the record's interpretation | `INSTRUMENT` until an observation-process model (TODO C1) |
| CA-9 | **Out-of-sample** (required for K claims, P-4) | not applicable: predictions sit only in the TEST-DEFINED plans of CORPUS candidates (ADD §7 l.167-168). B1 §6 speaks of the predictions of a frozen candidate theory; under ADD those are its K-EG claims' predictions | K-EG: PREDICTIVE (≥ 1 CONFIRMED, none FAILED, ADD §7 minima, Holm over all persisted predictions). K-other cannot meet it | `SCORING-UNAVAILABLE` while S5c is prohibited or ruled not scoreable; terminal after the one unseal |

**Confirmatory status of Kind K (DERIVED, with one HUMAN point).** B1 §5 calls "anything not in §3" exploratory (F6). §13.9a is a rule check without a family-wise error rate. **PROPOSAL P-4:** a K claim is confirmatory evidence only through PREDICTIVE, because ADD §7's Holm over all persisted predictions is its error control. Without CA-9, K claims are reported at L-E but cannot be core. This applies under every V-2 option except (iii) QUALIFIED. Whether B1 §5 was meant to cover P3b CORPUS records is not settled by the documents (V-7).

**Always excluded from the core (DERIVED):** exploratory results; R2-FRAGILE claims; pilot and development evidence (F9); theory-track outputs (TT §9: reproduction, not RA-15 D; the track issues no verdict); external-theory correspondence (§13.9a condition 6); ML outputs (OP §18).

## 5. `ROBUST THEORY FOUND`

### 5.1 Definition (PROPOSAL)
Some registered theory candidate has a **coherent core** in which every claim meets every admission condition applicable to its kind under the adopted V-2 option, stated over its declared population and temporal scope.

### 5.2 Necessary and sufficient conditions
- **R1:** a candidate T in the candidate manifest under P-5 (E_close recorded), not `POST-HOC-ASSEMBLED`.
- **R2:** a coherent core of size ≥ k_min.
- **R3:** every core claim meets CA-1…CA-8 for its kind.
- **R4:** the out-of-sample requirement of the adopted V-2 option. Under V-2 (i): every K claim in the core is K-EG and meets CA-9; a core of Kind P claims only is admissible, with the §5.7 wording for it. Under V-2 (ii) (recommended): additionally, the core contains ≥ 1 K-EG claim.
- **R5:** a complete verdict record, with the mechanical part reproduced by an independent reviewer (§5.8).
- **R6:** the human adopts the outcome (L-J).

Necessary: each of R1–R6. Sufficient: all of them, and only for the scoped statement of §5.7.

### 5.3 Evidence, provenance and corroboration
- Inputs: measured S5 data, S5a/S5b CORPUS records, prereg_v2 outputs, R2 results, and H-19 scoring output where applicable, all with hashes.
- **P-3 (PROPOSAL; partly HYPOTHESIS).** Within-corpus §9E.3 independence (N_support = 2) is **corpus-internal replication**: required, but not claimed as RA-15 D. Hypothesis, not established: all corpus sources come from one programme, so ARCH's first D-defeating test ("same author / programme / day", l.422) may defeat D for every within-corpus pair. ARCH says D is earned "rarely", not never, so the reading is left to V-4.
- B1 l.87 calls the hold-out "the corroboration set". P-3 reports it as **out-of-sample validation within the same programme** (L-P), carrying the ADD §8 limitations. The two wordings are compatible only if "corroboration" in B1 is read as out-of-sample, not RA-15 D. That reading is recorded here and goes to V-4.

### 5.4 Chronology, formalization, falsification
- Each core claim carries its computed `temporal_scope` (F10). WITHIN-SLICE claims are stated "at [t], the corpus shows …". ACROSS-TIME claims are stated as research-time constructs. An UNORDERED claim may be core only if it makes no temporal assertion.
- Counterexample searches are recorded with their search space and coverage. "No counterexample found is not a proof unless the search was exhaustive" (OP l.174). A universal core claim is stated over the checked finite population (LDG l.9).

### 5.5 Counterexamples, contradictions, vacuity, competitors
- A verified in-scope counterexample removes the claim from the core (CA-7).
- A narrowed restatement is a new POST-HOC-NARROWED record (§13.10a). After the unseal it cannot meet CA-9 (ADD l.268), so as a K claim it can never be core.
- UNT and VAC fail CA-3.
- An undiscriminated surviving competitor makes the distinguishing claims fail CA-4/CA-5. ROBUST may then rest only on a **competitor-invariant core**: claims entailed by every surviving competitor, each pre-registered and admitted on its own.

### 5.6 Missing evidence and uncertainty
- An admission condition that cannot be evaluated counts as **not met**, and the gap is reported under its reason code (§7.2). It is never assumed met.
- Uncertainty reported per core claim: p and Holm level, effect size with CI, the R2 CI, θ_D estimate and bound, the ADD §7 posterior, coverage counts and exclusions (hubs, FIREWALL-BLOCKED, undated, CROSS-OBJECT).

### 5.7 Permitted and prohibited conclusions
- **Permitted (exact form):** "Within the discovery population of this corpus, under method [version], the claims C₁…C_k form a coherent, falsifiable theory candidate that survived the pre-registered attack."
- **If the core contains Kind P claims only, add:** "No out-of-sample test of this theory was possible or performed. Its claims rest on pre-registered confirmatory tests of the corpus's reconstruction under family-wise error control, with the licensed readings [incl. H2's frozen caveat 'partly method-constrained … need not be a property of the domain']."
- **If the core contains K-EG claims, add:** "Its empirical generalizations were confirmed on a small sealed hold-out of the same programme (26 components, mostly periphery; the test is weak by construction; the researchers had prior exposure). The hold-out followed a recorded seal breach, which the human ruled scoreable on [act]."
- **For every core:** state the scope (population, temporal scope, exclusions). **Under V-13 (β), add:** "The candidate-generation procedure was fixed after in-corpus results were visible." **Add,** if any: "Candidates found after the close of registration, not evaluated under these criteria: [list, each with any evaluation that nevertheless exists]." **Add,** if any: "J1 rulings relied on that were made unblinded: [list]."
- **Prohibited:**
  - that the theory is true of the domain or of other organisations;
  - that it is canonical, a specification, or implementation-ready (RA-4; P3b l.1397);
  - "independently corroborated", unless V-4 grants D;
  - any statement beyond the stated scope;
  - for ACROSS-TIME constructs, that they existed historically;
  - that non-core claims of T are supported.

### 5.8 Reproduction
The verdict record (§8.3) gives hashes and per-condition evidence pointers. A reviewer recomputes the mechanical conditions (CA-2, CA-4 rule checks, CA-5, CA-6, CA-9, coherence (a)–(d) on the link graph), checks the registration evidence (the manifest, by re-running the procedure; the Kind P carry-over; its GL record; and that E_close preceded every §8.1 computation and the unseal, or that any deviation is recorded and its consequence applied; P-5), and audits every J1–J3 ruling the verdict relies on (J5). NCTF is held to the same standard (§6.2 N6).

### 5.9 Reachable now?
**No.** DERIVED: CA-1 needs measured S5 data, and S5 is not authorized (G3–G5). Several conditions are open: CA-6 (V-5 for both; V-8 for P, V-7 for K) and CA-8 for H1. For any K claim in a core, CA-9 needs S5c and a scoreability ruling. R1 needs E_close, hence the recovery pass, V-12 and V-13.

### 5.10 Witness: ROBUST is reachable in principle (synthetic, hypothetical; no data)
Take a T with three K-EG claims, all within scope, dated where they make temporal claims, emitted by the recovery pass and entered in the candidate manifest at E_close, before the unseal (a mixed P+K candidate cannot qualify, P-5):
- **c₁ (K-EG):** from H-06-accepted S5 data (CA-1); a persisted, non-POST-HOC-NARROWED test plan (CA-2); a §13.11 formal object with its refuting observation named (CA-3); SUPPORTED-IN-CORPUS (CA-4) with no in-scope REFUTED-IN-CORPUS (CA-7); DISCRIMINATING; attributable to the source under the C1 model (CA-8); a persisted prediction scored PREDICTION-CONFIRMED with none FAILED, after an S5c act and a scoreable ruling, meeting the ADD §7 minima and surviving Holm over all persisted predictions, i.e. PREDICTIVE (CA-9).
- **c₂ (K-EG):** the same as c₁.
- **c₃ (K-EG):** the same as c₁.

Premises in addition:
- **V-7 (a)** is adopted: CA-5 for K is DISCRIMINATING plus §13.9a conditions (3) and (4), as the K analogue of B1 §4; CA-6 for K is the confirmed prediction, with the overlap disclosed;
- θ_D falls within the V-5 rule for the fields the records rest on (CA-6, R1 part);
- {c₁, c₂, c₃} are jointly satisfiable (witness model), carry no recorded derived contradiction, and are connected in T's link graph by ruled edges; k_min ≤ 3.

**Then R1–R4 hold.** R5 (independent reproduction) and R6 (human adoption) are acts, not properties of T.

**The decisions and stages that make this witness possible:** S5 authorization; S5a/S5b completed; the recovery pass under an approved charter and E_close (V-12, V-13); V-5; V-7 (a); the C1 model; S5c with a "scoreable" ruling and at least three scoreable, confirmed predictions (with k_min ≤ 2, two suffice). V-8 is not needed, because the witness contains no Kind P claim.

**Alternative, only under V-2 (i) adopted as a recorded departure:** a core of Kind P claims alone (H2 and H4, registered under P-5 before any S5 data) also serves if k_min ≤ 2, whatever happens to the scoring. It needs the Kind P registration before any S5 data (V-12), V-5 and V-8 (CA-6 for Kind P) with the R2 replicate runs behind them, a J1 ruling that H2 and H4 are linked through one formal object, and CA-8 for both, which needs the C1 model wherever their readings rest on agent classifications (§4 CA-8, §11.5). H2 keeps its method-constrained caveat.

## 6. `NO COHERENT THEORY FOUND`

### 6.1 Definition (PROPOSAL)
An **adequate, completed** search under the approved procedure produced no P-5-registered candidate with a coherent core that meets the conditions applicable to its claims (N5), and every P-5-registered candidate was disposed of: after removing its claims with qualifying negative findings, every remaining subset of size ≥ k_min is shown incoherent (N3), and this is independently reproduced (N6). It reports what this search found. It refutes no unexamined theory.

### 6.2 Necessary and sufficient conditions
- **N1 Completion:** the P3b terminal predicate holds (§23 items 1–4); S5a and S5b are complete; the recovery pass under an approved charter ran over the discovery population.
- **N2 Adequacy.** All four criteria are fixed before S5 data (V-12):
  - (a) coverage at census scope (NEGATIVE-BOUNDED does not count) with the scope exclusions stated (F11, F2);
  - (b) power: a non-rejection is a ground only if it is a pre-registered powered non-rejection;
  - (c) instrument adequacy: a reconstruction-disagreement rule (V-5);
  - (d) **generation sensitivity**: on synthetic material only, the **exact** recovery procedure, stopping rule and J1 criteria used in the pass recover planted coherent candidates at a rate fixed before any S5 data (V-9). The test runs once the procedure is fixed and before the pass: before any S5 data under V-13 (α); after S5b under (β), which is a disclosed exception to "pre-data" for the test run only (the material is synthetic and the required rate was fixed before the data). A test of any other procedure does not satisfy (d).
- **N3 Disposal.** For every candidate T registered under P-5, every subset of the residual completion C\*(T) (§3) of size ≥ k_min is shown incoherent under the §3 incoherence standard: none is coherent and none is undetermined. The showing is exhaustive, through the §3 test reduction (every k_min-subset connected with unruled pairs as edges is shown incoherent by (a′) or (b′)); "no coherent subset found" is not enough (OP l.174). The qualifying claim-level negative findings are:
  - (i) a REFUTED-IN-CORPUS claim within scope. A POST-HOC-NARROWED version is a new record outside T's hashed set. It does not rescue T, and it can enter only a new candidate registered under P-5;
  - (ii) *(set-level, not a claim finding)*: C\*(T) is jointly unsatisfiable and every subset of size ≥ k_min is shown incoherent by (a′)–(c′) of §3, through the test reduction. This is the case N3 tests for directly;
  - (iii) not falsifiable as stated, after a recorded formalization attempt with reviewer concurrence (J3);
  - (iv) **NR-P**, only for a claim asserting an effect ≥ π = 0.7 (G-LOG-0133: the licence is "no forward share as large as 0.7");
  - (v) the claim fails B1 §4 against an artifact model **and** a pre-registered, powered artifact-favouring criterion holds (the N2 b standard). A plain failure to beat the artifact model is `POWER`, not a ground;
  - (vi) **PREDICTION-FAILED** on a K-EG claim, **only if** V-10 fixes, before any S5 data, a power requirement for the scoring test at the pre-registered margin θ. Without it, a FAILED is `POWER`: ADD §7 tests FAILED without power, and ADD §8 calls the test "weak by construction". A qualifying FAILED is a failed out-of-sample prediction, never read or reported as REFUTED-IN-CORPUS (ADD l.270); the claim's STATUS is untouched.
- **Not grounds:**
  - R2-FRAGILE (`INSTRUMENT`);
  - NR, NR-U, UNT, VAC, DATA-DEFECT (`POWER`/`INSTRUMENT`);
  - an unpowered B1 §4 failure or PREDICTION-FAILED (`POWER`);
  - UNDERPOWERED or NOT-SCOREABLE scoring (`SCORING-UNAVAILABLE`; "never evidence of absence", ADD §8);
  - any finding that leaves a coherent or undetermined subset in C\*(T);
  - a missing, timed-out or inconclusive satisfiability check, or a missing or conflicting J1 pair ruling (undetermined, §3: `UNCHECKED` or `INSTRUMENT`).
- **N4 Nothing pending:** no candidate registered under P-5 is undisposed because of a missing stage, evidence, threshold or ruling.
- **N5:** no candidate registered under P-5 has a coherent core that meets §5.2 R3–R4 under the adopted V-2 option.
- **N6 Reproduction (same standard as R5, §5.8):** an independent reviewer reproduces (a) the registration evidence (the manifest by re-running the procedure, the Kind P carry-over, the GL record, the ordering of E_close and any recorded early computation, P-5); (b) for every manifest candidate, C\*(T), every qualifying finding with its evidence, and every incoherence showing (certificate, derived contradiction, link-graph computation); (c) the N1 and N2 adequacy evidence: the terminal-predicate record, census coverage and scope exclusions, the power records behind every non-rejection used as a ground, the application of the V-5 rule, and the V-9 sensitivity result. Every J1 and J3 ruling the disposal relies on is audited (J5).
- Sufficient: N1–N6 plus the verdict record and the human act.

**Mutual exclusivity (DERIVED, by construction).** ROBUST needs some candidate with a qualifying coherent core. Those core claims carry no qualifying negative finding (each finding contradicts CA-3, CA-4, CA-5, CA-7 or CA-9), so they all lie in C\*(T). C\*(T) then has a coherent subset (the core itself). Through the §3 reduction, the core contains a connected k_min-subset (ruled edges, which also count as edges in the incoherence test) whose witness is the core's witness restricted to it, so that subset is not shown incoherent unless a checker is unsound, which R5/N6 reproduction and the `INSTRUMENT` rule for a witness-and-certificate conflict catch. T is not disposed (N3 fails). N5 also fails. A failing peripheral claim (case 15) leaves the core in C\*(T). For Kind P claims, ground (i) cannot fire (they carry no STATUS field, and CA-7 is "—" for them); their findings enter only through (iii), (iv) and (v), each of which contradicts CA-3, CA-4 or CA-5.

### 6.3 Evidence and chronology
- Measured data only.
- A refutation needs a verified PRIMARY in-scope source (§13.9a).
- A WITHIN-SLICE claim is refuted only by sources dated ≤ t. An UNORDERED claim is refuted only by order-independent counterexamples (§14.4c rule 3). A later contradiction of a WITHIN-SLICE claim records change over time, not refutation.

### 6.4 Missing evidence
Any dependence of a disposal on missing evidence fails N4 and gives OPEN. An empty result is NCTF **only** when N2 (a)–(d) hold.

### 6.5 Permitted and prohibited conclusions
- **Permitted (exact form):** "Within the discovery population of this corpus, under method [version], the completed search, shown sensitive to planted candidates at [rate], found no coherent, falsifiable theory candidate that survived the pre-registered attack. Candidates and grounds: [list]. Candidates disposed vacuously, because fewer than k_min claims remain in C\*(T): [list, each with its cause: fewer than k_min claims registered, or the qualifying findings that reduced C\*(T)], reported apart from candidates disposed by incoherence showings. Surviving claims of disposed candidates, i.e. claims with no qualifying negative finding (not a theory): [list]. Scope exclusions: [list]." Add, if any: "Candidates found after the close of registration, not evaluated under these criteria: [list, each with any evaluation that nevertheless exists]." **Always add,** if any: "J1 rulings relied on that were made unblinded: [list]." If a candidate found after the close is reported as coherent, add: "Candidates found after the close of registration and reported as coherent: [list, each with who reported it and on what evidence]. This bears on the sensitivity of the search (N2 d); it was not evaluated under these criteria." **Under V-13 (β), add:** "The candidate-generation procedure was fixed after in-corpus results were visible."
- **Prohibited:**
  - "the corpus contains no theory";
  - "KnowledgeOS is false";
  - "the authors had no theory";
  - any statement about unprocessed, excluded or hold-out material;
  - reading an OPEN-read non-rejection, R2-FRAGILE or UNDERPOWERED as absence;
  - reporting PREDICTION-FAILED as a refutation.

### 6.6 Reachable now?
**No.** DERIVED: N1 needs S5, S5a/S5b, an approved charter and E_close (V-12, V-13); N2 (c) needs V-5; N2 (d) needs V-9.

### 6.7 Witness: NCTF is reachable in principle (synthetic, hypothetical)
- N1 holds; N2 (a)–(d) hold.
- Two candidates are registered:
  - T₁ (k_min ≥ 2): a claim c is REFUTED-IN-CORPUS by a dated PRIMARY source within scope (ground i), so C\*(T₁) = T₁ − {c}. In T₁'s link graph every edge touches c, and every pair in T₁ − {c} has an audited J1 ruling "not linked". So T₁ − {c} has no connected k_min-subset even with unruled pairs as edges (there are none), and every subset is shown incoherent by (c′).
  - T₂: its claims are jointly unsatisfiable, and script-checked UNSAT certificates cover every k_min-subset that is connected with unruled pairs as edges (ground ii, a′).
- The manifest at E_close contains only T₁ and T₂, so N3–N5 hold; N6 holds once a reviewer reproduces the registration evidence, both showings and the N1/N2 adequacy evidence.

(Ground (iv) cannot fire on the frozen H2, which asserts a forward share > ½, not ≥ 0.7 (prereg_v2 l.81-83). It applies only to a separately pre-registered claim asserting an effect ≥ π.)

## 7. `OPEN — INSUFFICIENT EVIDENCE` (PROPOSAL; V-1)

### 7.1 Definition
The outcome whenever neither §5 nor §6 holds. It is the default before evaluation. It is a legitimate result, never a hidden positive or negative.

### 7.2 Reason codes (one or more, each with its resolving evidence; a code marked *terminal* cannot be resolved inside this programme)

| Code | Fires when | Resolving evidence |
|---|---|---|
| `STAGE` | a required stage is unauthorized or unexecuted (S5, S5a/S5b, charter, S5c) | authorization and completion |
| `COVERAGE` | search incomplete (terminal predicate unmet; NEGATIVE-BOUNDED; thread- or subset-scoped); generation sensitivity N2 (d) not shown. A recovery pass that ends without its stopping rule firing has no E_close, so it is `STAGE` (P-5 item 1), not `COVERAGE` | census-scope completion; V-9 result |
| `UNCHECKED` | a set left undetermined because a needed formalization, satisfiability check or J1 pair ruling was never attempted (§3). Distinct from `COVERAGE` (the search) and from `INSTRUMENT` (attempted, no witness or certificate) | the missing formalization or check. The link graph is frozen at E_close (§3), so a J1 pair ruling missing at E_close cannot be supplied later: for that registration the code is *terminal* (DERIVED; open item D-B, §22.3) |
| `SCOPE` | the decisive material is outside a claimable scope: hub labels for absence claims (F11), FIREWALL-BLOCKED dimensions, CROSS-OBJECT single findings (F2, L-1); a theory whose coherent part rests on K-other claims, which cannot be core under V-2 (i)/(ii) (P-4; *terminal*) | none within P3b (L-1); a later protocol |
| `POWER` | decisive test NR, NR-U, UNT or VAC; NR-P against a claim below π; the dated subset too small; an unpowered PREDICTION-FAILED or B1 §4 failure | pre-registered powered data. *Terminal* after the one unseal for a PREDICTION-FAILED under V-10 (a) |
| `INSTRUMENT` | R2-FRAGILE; θ_D rule undecided or exceeded; source/agent unresolved (CA-8); DATA-DEFECT; a satisfiability check attempted without a witness or a certificate (solver timeout, UNKNOWN, resource limit); conflicting J1 pair rulings; a witness and an UNSAT certificate for one set (§3) | R2/θ_D results; the C1 model; a witness or certificate; the J5 resolution; a checker repair |
| `UNDISCRIMINATED` | an undiscriminated surviving competitor, with no qualifying competitor-invariant core | a pre-registered discriminating test |
| `UNCORROBORATED` | a coherent core containing K claims meets CA-1…CA-8 but not CA-9 | PREDICTIVE under an authorized S5c. *Terminal* after the one unseal for cores without a confirmed prediction |
| `SCORING-UNAVAILABLE` | S5c prohibited; the ADD §6 ruling is "not scoreable"; the claim's prediction UNDERPOWERED or NOT-SCOREABLE; an unseal before E_close (P-5 item 2; terminal) | an S5c act and a scoreable ruling. *Terminal* once ruled not scoreable, or after the one unseal. A K claim carrying it stays in C\*(T): its candidate is neither ROBUST nor disposed (unless N3 disposes of it on other grounds, including vacuously when C\*(T) has fewer than k_min claims, §3) (§11.3). Kind P cores are unaffected under V-2 (i) |
| `POST-HOC-ASSEMBLED` | the only qualifying cores belong to candidates registered after E_close, by a route other than the recovery pass, or (Kind P) after any S5 data (P-5); such candidates are reported and block nothing | *terminal* for that candidate; a fresh candidate needs fresh pre-registered claims |
| `UNORDERED` | the decisive content is temporal and rests on undated material | dated evidence |
| `CRITERIA` | a needed rule or threshold is undecided (V-2…V-13; k_min is V-3), including a deadline that cannot be applied until V-12 is ruled | the human act |
| `REPRODUCTION-PENDING` | the computed outcome would be ROBUST (§5.2 R1–R4 hold) or NCTF (N1–N5 hold), but the independent reproduction (R5, §5.8; N6) is not yet complete | the independent reproduction |
| `HUMAN-REJECTED` | the human rejects the computed outcome at J4 | the recorded reasons; resolution only by a disclosed re-evaluation, never by changing the criteria after results |

### 7.3 Term discipline (RA-9)
Bare "OPEN" already has three meanings:
- prereg_v2 hypothesis readings (l.159-161);
- the ledger's status-path exit (LDG l.56);
- this programme outcome.

The programme outcome is always written in full, `OPEN — INSUFFICIENT EVIDENCE`, with its codes. A hypothesis-level OPEN maps to `POWER` (NR, NR-U, UNT) or `INSTRUMENT` (DATA-DEFECT).

### 7.4 Permitted and prohibited conclusions
- **Permitted:** "No verdict can yet be reached. Reasons: [codes]. In-corpus findings so far: [per-claim layers]." **Under V-13 (β), add:** "The candidate-generation procedure was fixed after in-corpus results were visible." Add, if any: "J1 rulings relied on that were made unblinded: [list]."
- **Prohibited:**
  - reading `UNCORROBORATED` as "robust in corpus";
  - reading `POWER`, `COVERAGE`, `UNCHECKED`, `SCOPE`, `SCORING-UNAVAILABLE` or `REPRODUCTION-PENDING` as "no theory";
  - stating the outcome without its codes.

### 7.5 Reachable now?
**Yes, and it is the only reachable outcome now:** `OPEN — INSUFFICIENT EVIDENCE` with codes `STAGE`, `CRITERIA` and `SCORING-UNAVAILABLE`.

## 8. Decision procedure

### 8.1 Order
1. Evaluate the admission conditions per claim (§4), mechanically where possible.
2. Per candidate, compute the core and check coherence.
3. If §5.2 R1–R5 hold for some candidate, the computed outcome is ROBUST.
4. Else, if N1–N6 hold, NCTF.
5. Else OPEN with every applicable code.
6. The human adopts or rejects the computed outcome (J4). On rejection, the outcome is `OPEN — INSUFFICIENT EVIDENCE` with `HUMAN-REJECTED` and the recorded reasons. The criteria are never changed after results (OP l.191).

### 8.2 Human-judgment points (recorded and auditable)
- **J1:** one ruling per pair of claims: linked or not linked through T's formal object (§3 link graph). Set connectedness is computed from these rulings, never ruled directly.
- **J2:** non-applicability checks of contradictions (already audited, §21 item 6).
- **J3:** reviewer concurrence for ground (iii).
- **J4:** final adoption.
- **J5:** independent audit of every J1 and J3 ruling that a verdict relies on: pair rulings (including every "not linked" ruling behind a (c′) showing), candidate admissions, and the resolution of any conflicting rulings (§3, P-5, N6).

### 8.3 Verdict record
- **Per candidate:**
  - id and formal-object hash;
  - claims, each with its kind, `test_plan_sha256` or prereg hash, `claim_type`, `temporal_scope`, STATUS, `evidence_level`, RA-15 A–D, prereg outcome and Holm level;
  - the B1 §4, R2 (with CI and precision) and θ_D results, plus H-19 scoring;
  - per-condition booleans with evidence pointers;
  - the J1 pair rulings (the link graph) and their J5 audits;
  - the core, the coherence witness, the qualifying negative findings, C\*(T), the disposition of every k_min-subset tested under the §3 reduction (witness, certificate, derived contradiction, or not connected), every undetermined set with its code, and the disposal result;
  - the registration record: manifest entry, hash, and (Kind P) the pre-data GL hash.
- **Programme:**
  - the candidate manifest, its sha256 and GL record (E_close), the charter and generation-procedure hashes and when they were fixed (V-13), and any §8.1 computation or unseal recorded before E_close (deviation);
  - candidates found after E_close (`POST-HOC-ASSEMBLED`, not evaluated);
  - the N1/N2 adequacy evidence: terminal-predicate record, coverage and scope exclusions, power records, V-5 rule application, V-9 result;
  - the computed outcome, the codes, the criteria version and sha256, instrument hashes and the J4 act reference.
- A verdict script is **not** implemented (tooling is not authorized). It is a later EP-01 item.

## 9. Thresholds (no new number without a basis)

| Threshold | Value | Basis | Status |
|---|---|---|---|
| α (confirmatory, Holm) | 0.05 | G-LOG-0118; B1 §5 | FACT, frozen |
| q (exploratory, BH) | 0.05 | B1 §5; prereg_v2 | FACT, frozen; never confirmation |
| N_support | 2 | H-16, G-LOG-0041 §P | FACT |
| NR-P (H2) | power ≥ 0.8 at π = 0.7; licence limited to effects ≥ 0.7 | G-LOG-0133 | FACT, frozen |
| R2-INVARIANT | decision agrees and 95% CI contains 0 | B1 §2 | FACT, frozen |
| H-19 scoring minima | ≥ 5 P-components with a baseline; n_s ≥ 10; Holm over persisted predictions | ADD §7 l.223, l.247 | FACT |
| Vacuity guards | as frozen in prereg_v2 | B1 §3 | FACT |
| **k_min** | 2 recommended | definitional: a theory relates claims under a shared formal object; one claim is a regularity | **HUMAN V-3** |
| **R2 precision** (CA-6, Kind P) | **no value proposed** | the "CI contains 0" rule rewards low power. A maximum CI half-width or equivalence margin must come from a pre-data synthetic study of the replicate design | **HUMAN V-8** |
| **θ_D adequacy** (N2 c) | **no value proposed** | needs a pre-data attenuation analysis on synthetic data (like pass 0c) | **HUMAN V-5** |
| **Generation sensitivity** (N2 d) | **no value proposed** | needs a pre-data planted-candidate study on synthetic material | **HUMAN V-9** |
| "agreement ≥ 0.90" (B1 §1 c) | metric unnamed | used for θ_E naming only. Not used here | open elsewhere (AUD report 2) |

## 10. Adversarial test cases

| # | Case | Proposed outcome | Basis |
|---|---|---|---|
| 1 | No theory-bearing material within the permitted scope | Full discovery population with N1 and N2 (a)–(d) met: NCTF (no candidates; the sensitivity check rules out a blind procedure). Partial scope, or today's state: OPEN (`COVERAGE`/`STAGE`). Without N2 (d): OPEN (`COVERAGE`) | N2 d; §6.4 |
| 2 | Coherent as formalized, no independent empirical support | OPEN: `UNCORROBORATED` if CA-1…CA-8 hold; otherwise the code of whichever condition fails | TT non-equivalence 3 |
| 3 | Contradicted by a verified in-scope source | The claim leaves the core (CA-7). ROBUST only if a coherent core of size ≥ k_min remains. It is finding (i); T is disposed only if every subset of C\*(T) of size ≥ k_min is then shown incoherent (§3) and N6 holds. A narrowed version is a new record, never core as a K claim after the unseal | §13.9a; §13.10a; ADD l.268 |
| 4 | Two plausible competing models | OPEN (`UNDISCRIMINATED`), or ROBUST on a pre-registered competitor-invariant core only, with both models reported | §13.9a condition 3; B1 §4 |
| 5 | Depends on undated or unordered material | No temporal claim → OPEN (`UNORDERED`). An order claim on the dated subset needs power there (`POWER` otherwise) | F10 |
| 6 | Evidence cannot distinguish the explanations | OPEN (`UNDISCRIMINATED`). Never NCTF (N4) | N3/N4 |
| 7 | Validation stage unauthorized or unexecuted | OPEN (`STAGE`; `SCORING-UNAVAILABLE` for S5c) | §5.6 |
| 8 | Survives bounded checks, not shown beyond the domain | ROBUST only in the scoped form of §5.7. Wider statements are prohibited | OP l.174; LDG l.9; P-1 |
| 9 | H1 rejects Model 0 under D0 | H1 cannot be a core claim (CA-8). The programme outcome follows from the remaining claims; if H1 was decisive, the code is `INSTRUMENT` | prereg_v2 l.80 |
| 10 | Theory track and S5 agree | L-R evidence only; no condition is raised | TT §9; RA-15 |
| 11 | Many CORPUS candidates; one passes in corpus by chance | P-4: K claims are core only through CA-9, under Holm over all predictions. QUALIFIED loses this control | ADD §7; B1 §5 |
| 12 | PREDICTION-FAILED on a core K-EG claim | Fails CA-9, so that claim is never core. It is finding (vi) only if V-10's pre-data power requirement is met. Otherwise `POWER` (terminal after the unseal), and the claim stays in C\*(T). Never reported as a refutation; STATUS untouched | ADD l.258-270, §8 |
| 13 | The human rejects the computed outcome at J4 | OPEN (`HUMAN-REJECTED`) with reasons | §8.1 step 6 |
| 14 | The ADD §6 ruling is "not scoreable", or no prediction is scoreable after the one unseal | Under V-2 (i), a Kind P core is judged exactly as it would be with scoring; the scoring branch has no effect on it. K claims carry terminal `SCORING-UNAVAILABLE`; their candidates are neither ROBUST nor disposed (unless N3 disposes of them on other grounds, including vacuously when C\*(T) has fewer than k_min claims, §3) → OPEN for them | F8; ADD §8; §11.3 |
| 15 | A qualifying core plus one non-core failing claim | ROBUST. The failing claim is removed, the core stays in C\*(T) as a coherent subset, and neither N3 nor N5 holds | §6.2 exclusivity |
| 16 | The only surviving candidates are prereg hypotheses | Under V-2 (i), ROBUST is possible, if registered under P-5 before any S5 data, if k_min is met by Kind P claims alone: H2 and H4 at most, since H1 fails CA-8; CA-8 for H2/H4 needs the C1 model wherever their readings rest on agent classifications (§4 CA-8; §11.5), and CA-6 needs V-5 and V-8. H2 keeps its frozen caveat "partly method-constrained … need not be a property of the domain" (prereg_v2 l.82-83) in the permitted wording, with "no out-of-sample test". Under V-2 (ii), R4 fails → OPEN (`UNCORROBORATED`) | §4; V-2 |

## 11. Self-attack

1. **G-LOG-0028 and TT §9 timing.** Addressed in §1: decision rule now, method later. V-6 limits later changes (item 9 below).
2. **QUALIFIED is a forking path.** §13.9a has no family-wise error rate. P-4 is the defence, and QUALIFIED drops it.
3. **Symmetry, and the declared residual effects.** Both outcomes need unrun stages and both are reachable in principle (witnesses §5.10, §6.7). Neither V-2 option makes the standard for a core depend on which predictions are persisted. Under (i), a Kind P core is judged without scoring. Under (ii), a Kind P core is never enough. It therefore cannot be steered by choosing which predictions to persist (round-3 B-1). The declared residual effects:
   - (a) Under V-2 (i), without scoring, ROBUST rests on Kind P claims only: H2 and H4 at most, with H2 method-constrained. That is a narrow theory, by the deliberate cost of P-4.
   - (b) Without scoring, candidates containing K-EG claims can be neither ROBUST nor disposed (unless N3 disposes of it on other grounds, including vacuously when C\*(T) has fewer than k_min claims, §3). Their terminal codes keep them in C\*(T). Any such candidate therefore blocks NCTF, and the programme outcome is OPEN with terminal codes. This is symmetric: a K claim neither supports nor refutes a theory without its out-of-sample test.
   - (c) Under V-10 (a), a PREDICTION-FAILED is terminal `POWER` and has the same blocking effect.
   - (d) **Kind P claims can confirm but, with today's frozen instruments, never be disposed of.** Finding (iv) cannot fire on the frozen H2 (it asserts > ½, not ≥ 0.7). H4 has no NR-P (G-LOG-0133). (v) needs a powered artifact-favouring criterion that no frozen instrument contains. So a registered candidate built from H2/H4 claims blocks NCTF unless N3 disposes of it: ground (ii) shows every subset of size ≥ k_min incoherent, or C\*(T) has fewer than k_min claims (vacuous disposal, §3). v1.2's "this is symmetric" was wrong for Kind P. The remedy is V-11: a pre-data, powered disconfirmation criterion for Kind P claims. Under G-LOG-0133 (GL l.2121-2125: H1/H4 non-rejections read OPEN; NR-P for H4 "not decided"; any effect "only through the new pre-registration version, review, freeze and human act"), this requires **a new pre-registration version**, not an interpretation rule outside prereg_v2. Without V-11, NCTF is unreachable while such a candidate is registered (except through ground (ii) or a vacuous disposal), and this is declared, not hidden.
   - (e) K-other claims stay in C\*(T) (§3). A candidate whose coherent part rests on K-other claims can be neither ROBUST (under V-2 (i)/(ii)) nor disposed of, short of a qualifying finding. It blocks NCTF, and the outcome is OPEN with the terminal code `SCOPE` (method limit). v1.3's removal rule is withdrawn. Such a candidate blocks NCTF only if it is in the manifest at E_close (P-5). E_close is set by the charter's stopping rule and must precede every §8.1 computation, so no candidate can be added after a recorded disposal or admission result; an early computation is recorded as a deviation and invalidates no ruling (P-5 item 2); an unrecorded one is a declared limit of detection (§22.3). Under V-13 (α) the candidate set is also independent of in-corpus results. Under V-13 (β) it is not: the procedure that decides which K-other candidates exist is fixed after S5a/S5b results are visible, and this residual is declared (§11.11).
   - (f) **Under the recommended V-2 (ii), with S5c prohibited (GL l.848):** ROBUST is unreachable. NCTF is reachable only if every P-5 candidate is disposed of under N3 (by qualifying findings, incoherence showings or vacuously). With (d) and (e), that is narrow too. The likely outcome while S5c stays prohibited is therefore `OPEN — INSUFFICIENT EVIDENCE`, which is honest about what can and cannot be shown.
4. **RA-15 D in a single-programme corpus.** This is a hypothesis (§5.3), left to V-4.
5. **Circularity of framework-shaped measurement.** For example, the H4 birth kinds are agent classifications in the corpus's own categories. CA-5 and CA-8 address this partly. The residual is `INSTRUMENT` until the C1 model exists.
6. **Coherence decidability.** A coherent but non-formalizable theory fails CA-3 → OPEN, unless J3 establishes ground (iii). This cost is accepted, because the goal is a falsifiable theory.
7. **NCTF is relative to the procedure.** N2 (d) bounds blindness of the exact procedure and stopping rule only for planted candidates like the synthetic ones. The §6.5 wording states the rate.
8. **R2 rewards low power** (v0 §11.8 was wrong). CA-6 now needs a precision requirement (V-8) and the θ_D adequacy rule (V-5). ROBUST and NCTF face the **same** instrument standard. Until both rules exist, CA-6 is `CRITERIA`, and an unreliable or imprecise instrument can neither certify nor refute. The **verification** standard is symmetric too: ROBUST needs independent reproduction (R5, §5.8), and so does NCTF (N6); a disposal needs a positive showing of incoherence for every subset, and a missing witness is never read as incoherence (§3). Both reproductions cover the registration evidence, and N6 also the search-adequacy evidence (N1, N2), which only NCTF relies on.
9. **Rule changes after results.** v0 let the charter "add stricter conditions" after S5a/S5b, which could only work against ROBUST. Now: the charter may add conditions only before any S5 data are seen, or by a disclosed re-registration that a reviewer checks for symmetric effect on both outcomes.
10. **Decision load and timing.** Thirteen human decisions are needed, and **all must be taken before any S5 data are seen** (OP l.191; G-LOG-0140 "before any S5 data"). Both V-2 options are independent of the scoring branch, so the ADD §6 ruling reopens nothing. A decision taken after S5 data is a disclosed re-registration under V-6, never a silent choice. Until V-12 is ruled, "before any S5 data" itself cannot be applied (§3). The studies behind V-5, V-8, V-9, V-10 (b) and V-11 are synthetic and pre-data. Each needs its own act, and V-11 also needs a new pre-registration version.
11. **Residual post-results window (V-13).** E_close removes operator timing from the close of registration (round-8 NF-1). It cannot by itself remove the influence of visible in-corpus results on *which* candidates the procedure generates: K candidates are built from S5a/S5b records whose STATUS is already assigned. Only fixing the procedure before any S5 data (V-13 α) removes that influence; under (β) it remains and is declared in every outcome's wording. Under (α), the mechanical-procedure requirement, blind J1 and R5/N6 re-running the procedure close it, except for declared unblinded rulings and enumerated human steps. Under (β), N2 (d) (run on the exact procedure) bounds only the procedure's blindness to planted candidates, not the choice of procedure, and the J5 audits check rulings, not that choice; neither removes the window. The two directions: an omitted candidate can ease NCTF or hide a ROBUST candidate; an added K-other candidate can block NCTF. Neither direction is excluded under (β).

## 12. Human decisions (one at a time; none taken by this document)

| # | Decision | Options | Recommendation |
|---|---|---|---|
| **V-1** | Adopt the three outcomes, including `OPEN — INSUFFICIENT EVIDENCE` with its codes | adopt / two outcomes only | **adopt**: otherwise incomplete states are forced into outcomes they do not support |
| V-2 | Out-of-sample requirement for ROBUST (before S5 data) | (i) every K claim in a core is K-EG and meets CA-9; a core of Kind P claims only is admissible, with the "no out-of-sample test" wording. **This departs from** OP §27 (FORMALIZE → CORROBORATE → … CONCLUDE), OP §13 / F1 (independent corroboration before the verdict) and B1 l.9 / l.87 (H-19 as the corroboration set). Adopting it would be a recorded departure / (ii) a core must contain ≥ 1 K-EG claim with CA-9. This follows the **order** of those sources (OP §27; B1 l.87). It does not supply *independent* corroboration in OP §13's or RA-15 D's sense, because the hold-out comes from the same programme (§5.3, V-4), and under V-4's recommended reading ("not D") no option can supply that. It makes ROBUST depend on S5c being authorized and scoreable: if it never is, ROBUST is unreachable, and NCTF is reachable only through qualifying findings (§11.3 f) / (iii) QUALIFIED: K claims core without CA-9 | Both (i) and (ii) are independent of the scoring branch and cannot be steered through which predictions are persisted. **(ii)** is recommended because it keeps the **order** of the governing sources (OP §27; B1 l.87), its consequence declared. Under V-4 "not D", neither option supplies OP §13's *independent* corroboration, so both fall short of OP §13 in that respect; (i) departs from the order as well, and is therefore acceptable only by an explicit, recorded departure. Never (iii). This is the central judgement of the package |
| V-3 | k_min | 2 / 1 / other with a basis | 2 |
| V-4 | RA-15 D for within-corpus sources, and the reading of B1's "corroboration set" | not D, out-of-sample only (P-3) / can be D | not D |
| V-5 | θ_D adequacy rule, for **both** ROBUST (CA-6, R1) and NCTF (N2 c) | a pre-data synthetic attenuation analysis by **separate act**, then a rule / no rule (neither ROBUST nor NCTF reachable) | the analysis |
| V-6 | Relation to the charter | additions only before S5 data or by a disclosed, symmetric re-registration / free | the former |
| V-7 | Kind K: B1 §5 coverage, the CA-5 artifact analogue and the CA-6 instrument | (a) P-4 (K is core only through PREDICTIVE); CA-5 for K = DISCRIMINATING plus §13.9a conditions (3) and (4), the pre-registered control comparison standing in for B1 §4's artifact models; CA-6 for K = the confirmed prediction, the hold-out labels being processed afresh under the same contract, with the L-R/L-P overlap disclosed / (b) as (a) for B1 §5 and CA-6, but CA-5 for K needs a pre-data K artifact-model specification (separate act) / (c) a pre-data replicate-run stability rule for CA-6 (separate act, extra runs) | (a), with its limits stated: same model; the control comparison is not a full B1 §4 artifact model; one observation in two rows |
| V-8 | Precision requirement for R2 | a pre-data synthetic study by separate act, then a margin / none (CA-6 unmet for Kind P) | the study |
| V-9 | Generation-sensitivity check for NCTF | the required recovery rate fixed before any S5 data; a planted-candidate study by separate act, on synthetic material, run on the exact procedure, stopping rule and J1 criteria once they are fixed (before any S5 data under V-13 α; after S5b and before the pass under β), including planted sets that are not connected, to test the "not linked" rulings behind (c′), and planted coherent sets that a coarser or finer partition into candidates would split (C-7) / none (NCTF unreachable) | the study |
| V-10 | Is PREDICTION-FAILED a disposal ground (vi)? (before S5 data) | (a) no: a FAILED is `POWER` and the candidate stays undisposed / (b) yes, only with a pre-data power requirement for the ADD §7 test at margin θ (synthetic study, separate act), and only as "failed prediction", never refutation | (a), unless the human commissions (b)'s study. Without power, a FAILED from a test that is "weak by construction" is not evidence of absence |
| V-11 | Pre-data powered disconfirmation criterion for Kind P claims (H2, H4) | a synthetic power study, then a **new pre-registration version** under G-LOG-0133's procedure (version, review, freeze, human act), before any S5 data, fixing which non-rejection or artifact result disposes of an H2/H4 claim / none (declared: NCTF is unreachable while an H2/H4 candidate is registered, §11.3 d) | the study, if Kind P candidates are expected |
| V-12 | Extent of "S5 data" (§3; the human's own term in G-LOG-0140), whether the orchestrator's search that printed the fragments counts as "access" in that act's sense, and the exposure recorded there | (a) narrow: S5 labels, outputs and results derived from them; then the recorded exposure (batch inputs) is not S5 data, and no P-5 deadline has passed through it / (b) broad: S5 batch inputs included; then the drafting orchestrator session has been exposed to S5 data, and the human rules whether that bears on who may register Kind P candidates or fix the V-13 (α) procedure | **none**: this is a ruling on the human's own term. Either way the ruling rests on GL's description of the fragments; no one has re-inspected them, and this proposal does not |
| V-13 | When the candidate-generation procedure, its stopping rule and its J1 criteria are fixed (P-5 item 6); includes how O1 (G-LOG-0125) is read | (α) before any S5 data, with the mechanical-procedure requirement and blind J1: no candidate selection after results except declared unblinded rulings; plausibly departs from O1 (in force), so it needs its own act amending or interpreting O1 / (β) after S5b, as O1 and G-LOG-0028 say, but before the pass starts: a declared residual window in which visible in-corpus results can shape which candidates exist, in both directions (§11.11), stated in every outcome's wording | **No recommendation on the governance question** (O1 is the human's act). Scientific note: only (α) makes the candidate set independent of visible results; its cost is a procedure designed without S5a/S5b results, which may leave more outcomes OPEN (`COVERAGE`, `SCOPE`) |

**Adoption act text:** "Adopt VERDICT-CRITERIA-PROPOSAL v[n] (sha256 …) with [options] as the pre-registered verdict rule of the S-Series programme. It authorizes no stage, read, run, study or unseal." Any study named in V-5, V-8, V-9, V-10 (b) or V-11 needs its own act. V-12 and V-13 are ruled in or before the same act; V-13 (α) also needs an act on O1 (G-LOG-0125).

## 13. What this proposal does not authorize

No corpus read; no S5, S5a/S5b, S5c or run-3; no hold-out access or unseal; no study of V-5, V-8, V-9, V-10 (b) or V-11; no new pre-registration version; no change to ARCH, P3b, ADD, B1, prereg_v1/v2, Freeze 1/2 or the theory-track drafts; no verdict script or other tooling; no canonicalization or implementation-readiness claim (RA-4).

## 14. Repair map (review of v0)

| Finding | Class | Repair |
|---|---|---|
| 1 exclusivity proof invalid | MATERIAL | §3 core-critical; N3 grounds only against core-critical claims or T; N5 added; case 15 (superseded in v1.2, §16) |
| 2 conditions not jointly evaluable | MATERIAL | §4 kind table with gaps → codes; P-4; V-7, V-8; witnesses §5.10 and §6.7 |
| 3 R2-FRAGILE as ground | MATERIAL | removed from grounds → `INSTRUMENT` |
| 4 NR-P over-read | MATERIAL | ground (iv) limited to claims asserting ≥ π |
| 5 R2 rewards low power | MATERIAL | CA-6 precision requirement (V-8); §11.8 |
| 6 NCTF with zero candidates | MATERIAL | N2 (d) generation sensitivity (V-9); case 1 |
| 7 case 12 contradicted ADD | MATERIAL | ground (vi) is "failed prediction", never REFUTED-IN-CORPUS; V-10 alternative |
| 8 STRICT and the breach | MATERIAL | V-2 decided after the ADD §6 ruling (superseded in v1.1 by a pre-data conditional, and in v1.2 by the branch-independent V-2 (i), §16); fallback (b); §5.7 wording carries the breach and ADD §8 limits; `SCORING-UNAVAILABLE` (terminal); case 14 |
| 9 one-directional change after results | MATERIAL | V-6 and §11.9 |
| 10 P-3 labelled DERIVED | MINOR | relabelled HYPOTHESIS/PROPOSAL; B1 l.87 reconciled |
| 11 F10 undated count | MINOR | 916 dated; ≥ 1,863 not |
| 12 missing codes | MINOR | `SCOPE`, `SCORING-UNAVAILABLE`, `HUMAN-REJECTED` |
| 13 case 9 level mix | MINOR | reworded |
| 14 TT §9 not reconciled | MINOR | §1 timing |
| 15 V-5 study authorization | MINOR | separate act stated (V-5, V-8, V-9, §13) |
| 16 R4 a choice | MINOR | folded into V-2 (a)/(b); case 16 (superseded in v1.2, §16) |

## 15. Repair map (round-2 re-review of v1)

| Finding | Class | Repair |
|---|---|---|
| B1 trivially satisfiable core-critical | MATERIAL | §3: optimistic completion; core-critical means "in every coherent core of the completion" (superseded in v1.2, §16) |
| B2 CA-5 for K has no settling option | MATERIAL | V-7 options now cover CA-5 for K: (a) the control-comparison analogue, (b) a K artifact-model spec. The witness (§5.10) states that it assumes V-7 (a) |
| B3 ground (vi) unpowered | MATERIAL | ground (vi) only with V-10's pre-data power requirement, otherwise `POWER`; V-10 recommendation is now (a) "no"; case 12 |
| B4 rule choices after results | MATERIAL | §11.10: all ten decisions before S5 data; V-2 is a pre-registered conditional; V-10 is pre-data (superseded in v1.2, §16) |
| B5 asymmetry after the unseal | MATERIAL | fallback V-2 (b) also applies when no prediction is scoreable after the unseal; `SCORING-UNAVAILABLE` row; case 14; §11.3 declares the residual asymmetry (superseded in v1.2, §16) |
| m1 T₂ misdescribed H2; H2 caveat | MINOR | §6.7: T₂ replaced with a ground (ii) example; note that ground (iv) cannot fire on the frozen H2; H2 caveat added in CA-5, case 16 and §5.10 |
| m2 ground (v) overreads | MINOR | ground (v) needs a powered, pre-registered artifact-favouring criterion; otherwise `POWER` |
| m3 no ground or code for a disconnected or below-k_min set | MINOR | §3: such a set is an isolated regularity, not a candidate (superseded in v1.8: the gate is removed, §22 E1) |
| m4 L-R/L-P double count | MINOR | disclosed in §2, the CA-6 row and V-7 (a) |
| m5 wording in N5 and `UNCORROBORATED` | MINOR | N5 refers to R3–R4 under V-2; `UNCORROBORATED` terminal note |
| m6 witness silent on CA-8 for K | MINOR | §5.10 states that the C1 model is needed |

## 16. Repair map (round-3 re-review of v1.1)

| Finding | Class | Repair |
|---|---|---|
| B-1 V-2 branch steerable; Kind P core depends on unrelated K predictions | MATERIAL | V-2 redesigned. (i), recommended at the time (the recommendation changed to (ii) in v1.3, §17 B-4), is branch-independent: Kind P cores are admissible whatever the scoring; K claims need CA-9. (ii) and (iii) are offered with their consequences. R4, §5.7 wording, §5.10, cases 14 and 16, and §11.3 updated |
| B-2 no freeze of T before outcomes | MATERIAL | P-5 registration deadline (B1 l.87): T hashed before its claims' confirmatory outcomes are seen; otherwise `POST-HOC-ASSEMBLED`, which cannot meet R1. Operational consequence stated |
| B-3 circular core-critical/ground | MINOR | "core-critical" replaced by claim-level qualifying findings and a once-computed residual completion C\*(T). N3 and exclusivity rewritten |
| B-4 incomplete asymmetry; terminal codes | MINOR | §11.3 (b) and (c) declared; `SCORING-UNAVAILABLE` and `POWER` (FAILED) marked terminal; the C\*(T) consequence stated |
| B-5 J1 exclusion route | MINOR | J5 independent audit; V-9 includes not-connected planted sets |
| B-6 leftover text and formatting | MINOR | §2 table restored; §5.7 Kind-P-only wording; R4 forms per V-2 option |
| B-7 CA-9 basis | MINOR | cites ADD §7 l.167-168; notes the B1 §6 wording |

## 17. Repair map (round-4 re-review of v1.2)

| Finding | Class | Repair |
|---|---|---|
| B-1 late registration blocks NCTF | MATERIAL | P-5: POST-HOC-ASSEMBLED candidates are reported but block nothing; N3 and N5 range over P-5-registered candidates only; registrations cannot be withdrawn |
| B-2 Kind P candidates cannot be disposed of | MATERIAL | declared in §11.3 (d); new V-11 (pre-data powered disconfirmation for H2/H4, by separate act); K-other removed from C\*(T) as structurally ineligible (§3, §11.3 e) (K-other removal and the V-11 route superseded in v1.4, §18) |
| B-3 ROBUST lacked R1/θ_D | MATERIAL | CA-6 needs R1 (θ_D within the V-5 rule) and R2 for both kinds; V-5 now governs both outcomes; §11.8 |
| B-4 V-2 options not honest | MATERIAL | V-2 states that both options are branch-independent and that (i) departs from OP §27, F1 and B1 l.9/l.87. Recommendation changed to (ii), with its consequence declared; flagged as the central judgement |
| B-5 operational consequence | MINOR | P-5: "neither schedules nor authorizes"; mixed P+K timing and N2 (d) coverage declared; basis for the P extension (OP l.191) |
| B-6 stale text | MINOR | §6.7 now uses C\*(T₁); §11.10 rewritten; §15 B4 row marked superseded |
| B-7 definition gaps | MINOR | C\*(T) wording covers retained failing claims; ground (i) narrowed-version wording |

## 18. Repair map (round-5 re-review of v1.3)

| Finding | Class | Repair |
|---|---|---|
| 1 K-other removal disposes without evidence | MATERIAL | removal withdrawn; K-other claims stay in C\*(T); §11.3 (e) declares the NCTF blocking and the terminal `SCOPE` code; `SCOPE` row extended |
| 2 N4 and §6.1 not restricted | MATERIAL | both range over P-5-registered candidates |
| 3 V-11 route misstated | MATERIAL | V-11 and §11.3 (d) now require a new pre-registration version under G-LOG-0133 (GL l.2121-2125) |
| 4 V-2 recommendation not carried through | MINOR | R4 relabelled; §11.3 opening, (a) and the new (f) declare the (ii) consequences; "follows those sources" qualified (order only, not independent corroboration) |
| 5 Kind P deadline leaks | MINOR | P-5: candidates with Kind P claims are registered before any S5 data; mixed P+K candidates are declared impossible |
| 6 stale lists | MINOR | §5.9 adds V-5; the study lists in §11.10, the adoption text and §13 include V-10 (b) and V-11 |

## 19. Repair map (round-6 focused verification of v1.4: PASS-WITH-MINOR-FIX)

| Finding | Class | Repair |
|---|---|---|
| B-1 §5.10 witness was a mixed P+K candidate | MINOR | witness now uses three K-EG claims registered before the unseal; dependency list adjusted (V-8 dropped; three confirmed predictions, two if k_min ≤ 2) |
| B-2 old Kind P deadline in §5.10 and case 16 | MINOR | both now read "before any S5 data" |
| B-3 V-2 row pre-empted V-4 | MINOR | "under V-4's recommended reading ('not D') no option can supply that" |

## 20. Repair map (round-7 final independent review of v1.5: NEEDS-REVISION)

| Finding | Class | Repair |
|---|---|---|
| M-1 NCTF disposal had no proof standard and no independent reproduction; a missing witness could be read as incoherence; J1 "not connected" rulings unaudited for NCTF | MATERIAL | §3 incoherence standard (UNSAT certificate, derived contradiction or audited J1 ruling; otherwise undetermined, never incoherent); disposal and N3 require every subset of size ≥ k_min to be shown incoherent; new N6 independent reproduction; §5.8, §8.1 step 4, J5, §8.3, `COVERAGE`/`INSTRUMENT` rows, case 3, §11.8 |
| N-1 K-other candidates had no registration deadline and could be registered after results to block NCTF | MATERIAL | P-5 close of registration for every kind (before any disposal or admission evaluation, and before the unseal), only through the charter procedure; later registrations `POST-HOC-ASSEMBLED`; J5 audits admissions; §11.3 (e); `POST-HOC-ASSEMBLED` row |
| m-1 V-2 recommendation overstated | MINOR | recommendation now rests on the order of the sources and states that neither option meets OP §13's independence under V-4 "not D" |
| m-2 Kind P alternative witness hid dependencies | MINOR | §5.10 alternative lists V-2 (i) departure, V-5, V-8, J1, C1; CA-8 row settles H2/H4; case 16 aligned |
| m-3 §5.10 premises incomplete | MINOR | CA-1…CA-9 premises, coherence (b), θ_D within V-5, S5a/S5b and charter stated; "R1–R4 hold", R5/R6 named as acts |
| m-4 §6.7 T₁ vacuous | MINOR | T₁ rewritten on T₁ − {c} with audited J1 rulings; T₂ with UNSAT certificates; N6 |
| m-5 "S5 data" undefined; exposure not referenced | MINOR | §3 definition (proposed); header "Disclosed exposure" row; new V-12 for the human ruling; decision count twelve |
| m-6 "core" ambiguous | MINOR | "coherent subset" defined for N3; "core" is any admitted subset |
| m-7 F1 vs canonicalization | MINOR | F1 reconciles with OP §27 and ARCH §7 |
| m-8 editorial | MINOR | V-10 before V-11; `CRITERIA` codes; c₁ defined first; §16 historical note |
| N-2 exclusivity for Kind P | MINOR | exclusivity paragraph covers Kind P grounds |

## 21. Repair map (round-8 focused re-review of v1.6: NEEDS-REVISION)

| Finding | Class | Repair |
|---|---|---|
| NF-1 close of registration tied to the first §8.1 computation (could be triggered early or delayed) | MATERIAL | P-5 rewritten: fixed closing event E_close = recorded completion of the recovery pass (stopping rule fixed before the pass; hashed manifest; GL record); "§8.1 computation" defined; E_close must precede every §8.1 computation and every unseal, and an early computation does not move it; Kind P carried into the manifest from a pre-data GL hash; K-EG and K-other only as pass output; late candidates `POST-HOC-ASSEMBLED`, listed as "found after the close, not evaluated". The remaining post-results influence on which candidates are generated is not hidden: new HUMAN decision V-13 ((α) procedure fixed before any S5 data; (β) after S5b per G-LOG-0028, with a declared residual window); §11.3 (e), new §11.11, §5.7 and §6.5 wording, R1, §5.9, §6.6 |
| NF-2 "S5 data" definition narrower than GL usage; unverified "no label or outcome" claim | MINOR (authorization-relevant) | §3 now cites GL's own usage, defines nothing, gives both readings; exposure / access / use separated; deadlines using the term are `CRITERIA` until V-12; V-12 made neutral (no recommendation); header row aligned |
| NF-3 J5 narrower than N6; N6 omitted adequacy evidence | MINOR | J5 covers every J1 and J3 ruling relied on; N6 reproduces registration evidence and N1/N2 adequacy evidence; §5.8 adds the registration check for ROBUST; §8.3 fields added; §11.8 |
| NF-4 incomplete dispositions; conflicting rulings | MINOR | §3 "Dispositions": coherent / shown incoherent / undetermined, the last with `COVERAGE` or `INSTRUMENT`; one J1 ruling per pair, conflicts escalated; witness-plus-certificate conflict → `INSTRUMENT`; undetermined never counts toward R2 or disposal; code rows extended (in v1.8 `COVERAGE` for never-attempted checks became `UNCHECKED`, §22 C6b) |
| NF-5 up to 2ⁿ subset rulings | MINOR | J1 now rules on pairs (link graph); set connectedness computed; §3 "Test reduction": exact equivalence to checking connected k_min-subsets (downward closure of (a)/(b) under a monotone logic; connected-subgraph lemma); cost ≤ C(n, k_min) checks and n(n−1)/2 pair rulings; unruled pairs count against whichever outcome would benefit |
| NF-6 §5.10 ordering; PREDICTIVE not stated | MINOR | premises (V-7 (a), θ_D, coherence) now precede "Then R1–R4 hold"; c₁ states CA-8 and PREDICTIVE (ADD §7 minima, Holm); round-8 nit: Kind P alternative names the R2 replicate runs and the pre-data registration |

**Worker repair of the round-9 challenge (same v1.7 cycle; draft `04c16b81…` → this text):**

| Finding | Class | Repair |
|---|---|---|
| M-A candidate test had no unruled-pair convention | MATERIAL | (candidate test superseded in v1.8, §22 E1) unruled pairs count as edges for the candidate test; an isolated regularity needs ruled "not linked" pairs across the split; link graph frozen at E_close; no post-close rulings used |
| M-B (α) guarantee rested on unstated assumptions | MATERIAL | mechanical-procedure requirement (deterministic; only enumerated, recorded human steps); R5/N6 re-run the procedure and compare the manifest (`INSTRUMENT` on mismatch); blind J1 with declared exceptions; (α) and §11.11 qualified |
| M-C O1 (G-LOG-0125) omitted | MATERIAL | F12, P-5 item 6, V-13 and the adoption text cite O1; (α) "plausibly departs from O1", reading left to the human; V-13 recommendation withdrawn (scientific note only) |
| M-D (β) incompatible with pre-data N2 (d) | MATERIAL | N2 (d): rate fixed pre-data; test on the exact procedure, stopping rule and J1 criteria once fixed, before the pass; under (β) a disclosed exception for the synthetic test run only; V-9 and §11.7/§11.11 aligned |
| m-1 early §8.1 computation without consequence | MINOR | J1 rulings made after it count as unruled unless re-made blind before E_close; detection limit declared; §11.3 (e) corrected (superseded in v1.8, §22 E2) |
| m-2 "§8.1 computation" over-broad | MINOR | exhaustive list; J1 rulings, registration and in-procedure checks excluded |
| m-3 early stop undefined; N2 (a) misapplied | MINOR | no E_close without the stopping rule firing (N1 fails, `STAGE`); stopping-rule adequacy tested by N2 (d) |
| m-4 unseal before E_close contradictory | MINOR | pass candidates stay in the manifest; K-EG claims carry terminal `SCORING-UNAVAILABLE`; symmetric OPEN; code row extended |
| m-5 Kind P carry-over optional; stale N2 (d) sentence | MINOR | carry-over mandatory, omission still counts as registered, checked under R5/N6; stale sentence removed; N2 (d) not applicable to pre-data Kind P candidates |
| m-6 witness vs subset certificate | MINOR | conflict rule extended to subsets and derived contradictions; exactly one disposition |
| m-7 "exact" and change of meaning | MINOR | witness re-check required; pairwise transitivity and possible completeness disclosed, with direction (harder NCTF) |
| m-8 "access: None" a hidden ruling | MINOR | whether the search counts as access is part of V-12 |
| m-9 "not evaluated" wording; late coherent candidate | MINOR | "not evaluated under these criteria"; every known late candidate listed with any evaluation; a known coherent late candidate reported against N2 (d); weighed at J4, does not block |

## 22. Repair map (B-core, v1.8; Q-1 option 1 of the 2026-10-15 design assessment)

### 22.1 Changes (each a deletion or a C-6/C-7 correction; no new procedural mechanism)

| # | v1.7 source | Modification in v1.8 | Rationale | Findings |
|---|---|---|---|---|
| E1 | §3 "Theory candidate T" (l.68) | Whole-set connectedness and size gate deleted; "isolated regularity" removed as a concept; locality stated as DERIVED; vacuous disposal stated as DERIVED | The gate was redundant with coherence (c) and incoherence (c′), and was not local: one peripheral "not linked" ruling could remove a qualifying core (ROBUST→NCTF), or hide an undetermined part (OPEN→NCTF) | NM-1, D-C, M-A; fixtures F1–F4, F12b, F13d, F14a |
| E1a | §3 link graph (l.69) | "and when testing whether a set is a candidate at all" deleted (that test no longer exists) | follows from E1 | M-A |
| E1b | §3 link graph, change-of-meaning sentence (l.69) | Rewritten to state both directions | The sentence named "exclusions", which no longer exist; the rewrite also corrects the one-sided direction | m-7, N-f |
| E1c | §3 Registration (l.74) | "and any exclusion" deleted from the registration hash | follows from E1 | — |
| E1d | §3 Disposal consequences (l.99-101) | Vacuous-disposal bullet added (DERIVED from N3 as written) | makes E1's effect on candidates below k_min explicit; the verdict effect equals v1.7's | C-7 (reporting) |
| E1e | §8.2 J5 (l.309) | "isolated-regularity exclusions" replaced by the "not linked" rulings behind (c′) | follows from E1; J5's coverage of every relied-on ruling is unchanged | N-a (unchanged, still open) |
| E2 | P-5 item 2 "Early computation" (l.76) | Invalidation of later J1 rulings deleted; the early computation stays a recorded deviation; rulings are affected only through the existing Blind J1 rule | The rule keyed an evidence-altering consequence to the clock, a lever in both directions | NM-2, m-1; fixtures F5–F7, F9 |
| E2a | §11.3 (e) (l.374) | "neutralizes the J1 rulings made after it" replaced | follows from E2 | m-1 |
| C6a | §7.2 `COVERAGE` row (l.264) | "early stop of the recovery pass" deleted (it is `STAGE`, P-5 item 1); "never attempted" moved to `UNCHECKED` | one code per event | m-3, N-g; F13b, F13c |
| C6b | §3 Dispositions (l.94); N3 "Not grounds" (l.216); §7.4 (l.288) | `COVERAGE` → `UNCHECKED` for checks or rulings never attempted (l.94, l.216); `UNCHECKED` and `REPRODUCTION-PENDING` added to the §7.4 list (an addition, not a rename) | separates "search incomplete" from "check not attempted" | F13c; P4 |
| C6c | §7.2 new row `UNCHECKED` | code defined; terminal for a J1 ruling missing at E_close, which follows from the existing freeze (DERIVED) | removes the contradiction between the frozen link graph (l.69) and the old resolving entry "the missing … ruling" (l.264), **without** adding a resolution procedure | D-B (contradiction removed; lever still open, §22.3) |
| C6d | §7.2 new row `REPRODUCTION-PENDING` | code for "R1–R4 or N1–N5 hold, reproduction not yet done" | v1.7 had no code for this state | D-E; F20 |
| C7a | §6.5 permitted wording (l.233) | "Surviving isolated regularities" replaced by vacuous disposals (listed separately) and surviving claims of disposed candidates | E1 removed the concept; C-7 requires vacuous disposals to be reported apart | B-5 (reporting part), C-7 |
| C7b | V-9 (l.397) | planted sets now also include coherent sets that a coarser or finer partition into candidates would split | C-7 | B-5 (test part) |
| R11-1 | §3 Disposal consequences (l.101); `SCORING-UNAVAILABLE` row; case 14; §11.3 (b), (d) | size qualifier: "unless N3 disposes of it on other grounds, including vacuously …" | v1.8 made every set below k_min a candidate, so these unqualified statements contradicted N3 and the vacuous-disposal bullet; N3 governs, and the verdict is unchanged | round-11 A1 |
| R11-2 | §3 vacuous-disposal bullet; §6.5 wording | each vacuous disposal is reported with its cause (fewer than k_min registered, or the findings that reduced C\*(T)) | the two classes overlap | round-11 A3 |
| R11-3 | §5.7 and §6.5 exact wordings | slots for unblinded J1 rulings (required by l.69), for late candidates with any evaluation that exists, and for a late candidate known to be coherent (required by l.82) | the exact wordings could not carry disclosures the text requires | round-9 N-h, m-9; round-11 A10 |
| R11-4 | P-5 item 2 (E2 text) | Blind J1 applied at the level of the ruling, as l.69 states it | the first v1.8 draft applied it at the level of the ruler, which l.69 does not say | round-11 A6 |
| R11b | §11.3 (b) first sentence; §7.4 OPEN wording; §11.3 (f); §6.5 late-coherent slot; case 14; §5.7 slot placement | qualifier completed; unblinded-ruling slot for OPEN; (f) names every N3 route; "reported as coherent [by whom, on what evidence]" instead of asserting coherence; agreement; the two "always add" slots, the V-13 (β) sentence and the scope instruction moved out of the K-EG bullet so they apply to every core, and the (β) sentence added to the §7.4 OPEN wording (P-5 item 6 and §11.11 require it in every outcome; round-11c) | round-11b re-review (editorial; reviewer: no further round needed) | A1, fix 4, nits |
| H | header, title, §22; historical rows of §15 (m3), §21 (NF-4, m-1, M-A) | version metadata; this map; open-items register; "superseded in v1.8" annotations | — | round-11 A8 and nits |

**Deliberate deviation from the C-6 wording (declared).** C-6, as posed to the round-10 reviewer (full text in the session transcript; the assessment's §6.3 row condenses it), proposed that "a computation missing a required check is incomplete and yields no computed outcome (it is re-run)". That sentence is a new procedural rule: it governs when a computation counts and that it must be repeated. It also touches the unresolved D-A budget question. v1.8 therefore implements only C-6's code-hygiene content, i.e. one code per event, through the new code `UNCHECKED`, and adds no completeness or re-run rule.

### 22.2 Not changed (stated so that no silent change is possible)

The following are unchanged from v1.7:
- the three outcome definitions (§5.1, §6.1, §7.1);
- coherence (a)–(d), incoherence (a′)–(c′) and the three dispositions;
- the test reduction;
- C\*(T), the qualifying negative findings, disposal and N3;
- mutual exclusivity (§6.2);
- k_min (V-3) and the witness requirements;
- E_close, the registration rules and POST-HOC-ASSEMBLED;
- Blind J1;
- the mechanical-procedure requirement and the manifest re-run;
- every admission condition (§4);
- all thresholds (§9);
- V-1…V-13. The only change to their text is the declared C7b addition to the V-9 option text.

Mutual exclusivity is unchanged in substance. Its proof never used the gate: it uses only that a qualifying core lies in C\*(T) and has a connected k_min-subset with a witness.

### 22.3 Register of unresolved items (declared open; v1.8 does not resolve them)

| ID | Item | Origin | Effect if left open |
|---|---|---|---|
| U-1 | The Blind J1 rule withholds STATUS, test outcomes, prereg_v2/R2 results and scoring. It does not list the output of every §8.1 computation (for example, a coherence disposition), so exposure to such an output is not covered by "unblinded" | v1.8 E2; round-9 M-B, m-1 | a ruler exposed to such an output is not recorded as unblinded |
| U-2 | Undetected early computations or exposures; unblinded rulings are kept, with disclosure only | M-B residual; v1.7 l.69 | a declared detection limit; no outcome consequence |
| D-A | No attempt-completeness or solver-budget rule for the verdict computation | design assessment F11 | OPEN can be forced by starving a check (never a false ROBUST or NCTF) |
| D-B | A J1 ruling missing at E_close is terminal (`UNCHECKED`) | F14b | abstaining on a pair forces OPEN for the sets containing it |
| D-D | Interruption of a single solver run is undefined | F9c | the code of an interrupted check is unclear (`INSTRUMENT` vs `UNCHECKED`) |
| D-F | A conflicting ruling filed on a core pair gives `INSTRUMENT` | F2d | OPEN can be forced by filing a dispute (evidence of a dispute, not a false outcome) |
| N-a | A J5 audit that fails after E_close has no stated effect | round 9b | indeterminate. **Round 11: together with C-4, this is the only open item that can push toward a false ROBUST or NCTF; it needs a Principal decision before adoption (§22.4)** |
| N-b | Pre-data Kind P J1 rulings conflict with "every J1 pair ruling is made during the recovery pass" (l.69) | round 9b; F16 | the admissibility of Kind P links is indeterminate |
| N-c / B-2 | Non-deterministic automated steps: the manifest re-run may never match; selection among invocations | round 9b; F15; design assessment | permanent `INSTRUMENT`, or acceptance by chance |
| C-1 / B-1 / B-7 | When an outcome may be adopted while stages are pending, including Holm-coupled inputs | design assessment | no adoption-timing rule exists; a computed outcome could be adopted before evidence that could overturn it |
| C-4 | Resolution of conflicting rulings and audits is unspecified (repeated audit, "shopping") | design assessment | lever in both directions through repeated re-audit; **with N-a, blocks adoption until decided (§22.4)** |
| B-5 | Candidate granularity is set by the generation procedure | design assessment | inside the declared V-13 window; C-7 adds only reporting and test planting |
| N-d | F12 places a reading of O1 in a FACT row | round 9b | editorial |
| N-e | V-13 omits D-ETR-0 and that (β) fixes the stopping rule after results | round 9b | completeness of the V-13 option text |
| N-h / m-9 | Wording slots for unblinded rulings (§5.7, §6.5, §7.4) and late candidates (§5.7, §6.5) | round 9b; round-11 A10; round-11b | **resolved in v1.8** (R11-3, R11b) |
| nits | l.27 cites GL l.596 for G-LOG-0028's status (l.561); "the effect is symmetric: OPEN" in P-5 item 2 holds only for K-EG; the V-12 options do not separate the access sub-question; the reduction edge case under a checker defect | round 9b | editorial |
| A4 | Whether a J1 ruling that a ruler was asked for and declined counts as "never attempted" (`UNCHECKED`, terminal) or as an attempt without a result (`INSTRUMENT`) | round 11 | the code, and so the terminality that D-B relies on, is undefined |
| A7 | v1.8 does not state that the verdict is a pure function of the frozen structural inputs and the recorded evidential stage outputs (part of the Q-1 option 1 text). The governing constraints for v1.8 did not list it, and stating it would add a normative rule | round 11; assessment F-g | order invariance holds for the text as written (fixture F8), but it is not stated as a requirement |
| A9 | An independent reproduction (R5/N6) that completes and disagrees, other than a manifest mismatch, has no code and no consequence | round 11 | indeterminate (P10) |
| A11 | No explicit precedence when a set meets (a′) and the witness/certificate conflict rule at once | round 11 (pre-existing) | editorial; the conflict rule (`INSTRUMENT`) is the reading that keeps exactly one disposition |
| nit-d | The §11.3 (d) heading says Kind P claims are "never disposed of", but ground (iii) (J3) can remove a Kind P claim | round 11b (pre-existing) | editorial; the verdict is unaffected because the vacuous clause covers a reduced C\*(T) |
| C-6 note | An always-crashing deterministic check | round 10 | covered by the existing text: an attempted check without a witness or certificate is `INSTRUMENT` (§3 Dispositions); no re-run rule exists, so there is no loop |
| V-1…V-13 | every human decision of §12 | §12 | all open; none is taken or narrowed here |

### 22.4 Adoption: what the round-11 review found

- Carrying an item as a declared limitation is defensible only if it is **final**. Settling it after S5 data would be a rule change after results (OP l.191; §11.10). So an adoption act must name every carried item of §22.3 as a final, pre-data limitation.
- **N-a together with C-4** can push toward a *false* ROBUST or NCTF. A "not linked" ruling that failed its audit, or one re-audited until it passed, can still support (c′); a "linked" ruling can do the same for coherence. The Principal must decide, before any S5 data, between:
  - (a) a minimal rule: one binding J5 audit per relied-on ruling, and a failed audit makes the pair unruled in the frozen graph. This is a new mechanism and needs its own authorization;
  - (b) explicit acceptance as a limitation, with mandatory disclosure in the permitted wordings.

  v1.8 makes neither choice.
- N-b needs a ruling before any Kind P registration, but only if V-2 (i) is chosen.
- C-1/B-7 (adoption timing with Holm-coupled inputs) should be accepted or ruled explicitly.
- v1.8 does not claim to be ready for V-1 adoption as a complete rule set.
