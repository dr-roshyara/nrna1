# Read-only critical-path audit, 2026-10-13: transcribed record

> **Provenance.** Two fresh-context, read-only auditor subagents (type `kos-theory-reviewer`; tools Read/Grep/Glob/Bash), launched by the orchestrator at UTC 2026-10-12 ~23:06 (local 2026-10-13 ~01:06) and returning by ~23:10 UTC. Neither created or changed a file. Their boundary forbade `*.jsonl`, brainstorming, reviews, `20-FAMILIES`, `_batch_input*`, `02-FILES` content, corpus, ledgers, seal/hold-out list contents, witness archives and F-Series; neither printed S-ids.
> - **Transcription.** The hand-back reports were not persisted when they arrived. This file reproduces them verbatim from the session transcript, filed under G-LOG-0140 (2026-10-13). Removed: the harness frame and one harness annotation line in report 2. Nothing else edited.
> - **Status.** Audit findings, not decisions. Line numbers refer to the files as they were at the audit (PROD GL before G-LOG-0139; W at `40b0b1f5a`).

---

## Report 1 — "Audit A+E: verdict, H-19, theory validation"

**Short answer.** No document defines the verdict criteria. No documented route currently reaches THEORY-SUPPORTED, because H-19 scoring (S5c) is prohibited. A verdict that does not depend on H-19 is not forbidden anywhere, but it is not defined anywhere either.

Scope: read-only. I opened nothing inside the boundary and printed no S-ids. Line numbers refer to PROD GL or to W-relative paths. Items marked (I) are my inferences; everything else is quoted or cited fact.

**A. Verdict and H-19**

1. **P3B-ESC-0001 ruling.** It is at GL l.848 (G-LOG-0045), not 840-860 generally.
   - Prohibited: "no unseal, no S5c scoring, no use of H-19 predictions and no hold-out material in the production path. Reporting is counts and booleans only."
   - Permitted: "It quarantines H-19/S5c only; it does not block S5 production."
   - What changes it: "S5c requires a separate human decision" (l.848). The invariant is restated at l.861 and l.870, and the not-authorized list is at l.874.
   - Every later entry repeats "H-19 SEALED; S5c PROHIBITED" (e.g. l.1369). G-LOG-0137 and G-LOG-0138 (l.2181 and l.2191) also bar "any H-19 unseal".

2. **H-19 ordering.**
   - The human operating rule (GL l.391): the hold-out "stays invisible until predictions are persisted and the authorized unseal occurs".
   - Order set by ADD §7 (l.165-271):
     - (a) A CORPUS theory candidate with `claim_type = EMPIRICAL-GENERALIZATION` exists. Its TEST-DEFINED plan carrying the prediction is persisted in an earlier run (l.167-168; P3b §13.10a l.1438).
     - (b) Every prediction of the pass is persisted.
     - (c) Unseal (S5c) happens as a human act in GL, and the seal `state` becomes UNSEALED (l.262-264).
     - (d) The hold-out labels get standard S5 processing.
     - (e) Scoring runs by script, against a stratified baseline built from discovery S5 records frozen before the unseal (l.200-202). Holm correction covers every prediction persisted before the unseal (l.252-253).
     - (f) One unseal only, with no changes afterwards (l.268-271).
   - Prerequisites:
     - ADD §2 (l.38-62): discovery-population-only reading, and `population_basis` recorded on every STATUS.
     - ADD §4 (l.127-141): no hold-out records in any agent or prediction-author input.
     - ADD §6 (l.155-163): quarantine. A breach goes to `P3B-ESC`, and "the human then decides whether predictions may still be scored."
     - Scoring minima: at least 5 P-components that have a baseline; every stratum n_s ≥ 10 (l.234-247).
   - Fact (TT §6 l.200): no predictions are persisted yet.

3. **G-LOG-0028** (l.561-616).
   - It is "Informational / non-normative", applicable "Post-S5b only" (l.567-572).
   - It defines no verdicts. A formal synthesis methodology "shall be defined in a separate, versioned charter **after S5b**" (l.596).
   - S5c: using the hold-out before S5c "is prohibited" (l.604-610).

4. **Verdict definitions.**
   - ROBUST THEORY FOUND and NO COHERENT THEORY FOUND are named as the "legitimate outcomes" (OP l.12; also l.273). The ledger has "No coherent theory found is a valid outcome" (l.5). Neither has criteria anywhere.
   - OPEN — INSUFFICIENT EVIDENCE is **not defined** in OP, ARCH, P3b, the ledger or GL. The ledger's "OPEN" exit (status path) and its "insufficient evidence for approximate closure" (l.66, H5 only) are different concepts.
   - ARCH contains none of the three terms.

5. **Route to a verdict.**
   - Fact (P3b §13.9b l.1379-1399):
     - PREDICTIVE needs DISCRIMINATING plus at least one PREDICTION-CONFIRMED and no PREDICTION-FAILED.
     - THEORY-SUPPORTED needs PREDICTIVE plus SUPPORTED-IN-CORPUS.
     - Any `claim_type` other than EMPIRICAL-GENERALIZATION tops out at DISCRIMINATING.
     - "No level, including THEORY-SUPPORTED, means verified or canonical" (l.1397).
   - Fact (§13.9a l.1359-1373): SUPPORTED-IN-CORPUS needs at least N_support independent PRIMARY sources (H-16) and does not need H-19.
   - Fact (TT §9 l.301): verdict criteria are deferred to the post-S5b charter.
   - (I) No document ties the final verdicts to evidence levels. So reaching a verdict without PREDICTIVE is neither prohibited nor defined.
   - (I) NO COHERENT THEORY FOUND plausibly needs no PREDICTIVE. A ROBUST verdict resting on THEORY-SUPPORTED is impossible while S5c is prohibited.
   - (I) Any verdict also needs S5a/S5b, which need S5 production, and S5 is "NOT AUTHORIZED" (l.1338, l.1369).

6. **Alternatives to H-19.**
   - RA-15 D ("INDEPENDENTLY CORROBORATED", ARCH l.306 and l.392-424): Phase 2, "rarely". It fails three tests: same author/programme/day, synthesis of the first source, and shared evidence.
   - Independent reconstruction: agreement between the theory track and S5 is "reproduction … not an independent method and not RA-15 D". D needs different-source independent occurrences (P3b l.922-935) or a confirmed hold-out prediction (TT §9 l.299). Same-model replicates measure reliability, not validity (OP l.189; TT l.336).
   - Internal consistency / formalisation: this shows only that a claim is "coherent as formalised" (TT l.62). It is RA-15 C (THEORY-CONSISTENT).
   - Formal attacks / counterexamples:
     - "No counterexample found is not a proof unless the search was exhaustive" (OP l.174).
     - A STRUCTURAL-ENUMERATION over a finite X is exhaustive. "Absence of contradiction is never confirmation" (P3b §13.10 l.1401-1424; §13.9a).
     - Can establish: REFUTED-IN-CORPUS (l.1366), and refutation via Model 0 (ledger pass 0b).

**E. Theory validation / implementation readiness**

| Item | State |
|---|---|
| Claim types / statuses | DEFINED: P3b §13.6 l.1281, §13.9/9a/9b l.1333-1399, ARCH RA-15 l.392 |
| Assumptions / scope / provenance fields | DEFINED: §13.6 core, `temporal_scope` §14.4c, OP §20 l.209 |
| Competing models / Model 0 | DEFINED: OP §16 l.176-186, §13.10 C, ledger Model 0 (prereg_v2 FROZEN, GL l.2181). Execution on S5 data is AWAITING |
| Falsifiable predictions / decisive tests | DEFINED-AWAITING-EXECUTION: §13.10a l.1426-1441, ADD §7. No TEST-DEFINED plan or prediction exists |
| Counterexample / consistency checks | DEFINED: §13.10 A–D, OP l.174 |
| Proof vs bounded computation vs statistics | DEFINED as separate categories (OP l.91, l.174; §13.10 `completeness`; ledger "∀ is a check over this finite set"). No general proof standard exists |
| Independent reconstruction | DEFINED in concept (RA-15 D); no operational procedure (TT §9) |
| Hold-out evaluation | DEFINED (ADD v1.5) but PROHIBITED (l.848) |
| Robust / incoherent / insufficient criteria | MISSING (deferred to the post-S5b charter) |
| Theory → implementation requirements → acceptance tests | MISSING. ARCH Layer 5 "validated → canonical → specification → implementation" (l.123) is "unreachable from both contexts" (RA-4, l.295). Decision A (A1–A7, package l.263-281) is about architecture adoption, not implementation readiness, and has been "HUMAN-UNDECIDED" since GL l.1286. No readiness gate exists |

**Gap classification**

- **BLOCKING-NOW:**
  - S5 production not authorized.
  - Theory-track protocol unapproved (G-LOG-0138; TT is DRAFT, l.30).
  - Verdict criteria undefined (needed before any verdict claim).
- **BLOCKING-LATER-GATE:**
  - S5c human decision.
  - H-16 N_support.
  - Post-S5b synthesis charter.
  - P5/P6 canonical acts (P3b l.1397, l.2098).
  - Theory-to-implementation traceability and acceptance-test gate.
- **NON-BLOCKING:**
  - Decision A (declared independent of V1.2.1 and the theory track; GL l.1206, l.1271).
  - Defining OPEN — INSUFFICIENT EVIDENCE (I: it fits the charter).

**Human decisions the documents cannot resolve**

1. Whether and when to lift the S5c prohibition. ADD §6 also requires a ruling on whether predictions remain scoreable after the breach.
2. Whether a ROBUST verdict may rest below THEORY-SUPPORTED. If so, which RA-15 statuses are sufficient.
3. The verdict taxonomy, including whether a third outcome is admitted.
4. S5 authorization.
5. Theory-track options (i) or (ii) (TT §6 HUMAN #4), which decide whether track claims can ever reach H-19.
6. Whether an implementation-readiness gate is needed, and who owns it given RA-4.

**Boundary note:** nothing skipped for an unclear access class. TT l.71, ADD §4 and the ledger name `02-FILES`; I read those references, not the contents.

---

## Report 2 — "Audit C+D: run-3/S5 readiness, κ gate"

**Run-3 / S5 readiness and κ-gate audit (read-only; nothing was created or changed)**

Readiness has not been shown. The documents only describe the process. No preflight result is recorded anywhere, and the live state right now would fail the preflight. The κ/agreement measures have no go/no-go threshold that blocks anything.

## C. Run-3 and S5 readiness

**Quiet-period prerequisites (FACT, GL l.1896, l.1898, l.1906):**
- The human stops F-series session `c3901d37…`, every Claude session, IDE, git client and loop on PROD, its worktrees and `s5-rehearsal/`. This includes the repair, reviewer and evaluator sessions.
- The human re-checks that `~/.claude/settings.json` has no `permissions` key (l.1897).
- `--preflight-only` is run until it prints `PREFLIGHT-OK`. Then the real launch, where the human types `QUIET`.

**What the preflight checks (FACT, `r5/launch_rehearsal.sh` l.28–50):**
- **P1:** the sha256 of `FIRST-MESSAGE.txt` equals the sha passed as the argument.
- **P2:** no process named exactly `claude` has its cwd under `~/roshyara/personal/`, under `s5-rehearsal/` or in `/tmp/claude-*-personal-nrna1*`.
- **P3:** no file under `PROD/.git` changed in the last 10 minutes.
- **P4:** the BASE `OB9100-r3` and the project directory for E do not exist, and `claude` is on PATH.
- **P5** runs after `PREFLIGHT-OK`, on the real launch only: the human types `QUIET`. It is an attestation.
- A launch log that already exists means refusal (l.64).

**Evidence of readiness:**
- FACT: GL has no recorded preflight result. G-LOG-0137 and G-LOG-0138 still list run-3 as blocked ("quiet period still blocked", l.2169).
- FACT (observed now): 5 `claude` processes have PROD as cwd (this audit is one of them). 24 files under `PROD/.git` changed in the last 10 minutes. No `OB9100-r3` BASE, no launch log, no `rehearsal/run-3/`.
- INFERENCE: P2 and P3 would print `PREFLIGHT-FAIL` now. Run-3 has not been launched.
- FACT: the package matches the G2 act. Brief `472cb95a…`, first message `57ecf6e1…`, settings `5982e365…` and the bound list `7e827fd6…` all match, and all 52 bound files verify.
- FACT: W HEAD is now `40b0b1f5a`; the review recorded W at `239031c59` (l.1890).
- INFERENCE: the bound files are intact. Whether W's later commits matter is a human call.
- The probe ran on CLI 2.1.293. I did not check the current version.

**Preflight limits (INFERENCE from the source):**
- P2 sees only processes named `claude`. IDEs, other assistants and non-git edits are invisible to it.
- P3 sees only `PROD/.git`.
- P5 is self-attestation. During the run, `gitnew` is the only backstop.
- F7–F11 do not declare these limits.

**Open authorizations (FACT):**
- **Run-3 (Decision C):** DEFERRED (l.1906).
- **G3 (l.1905):**
  - the G-01 allowed mention;
  - the 48 PENDING annex clauses;
  - registering the 3 reader strings;
  - the R1 prompt block in production;
  - adopting the r5 environment for production;
  - separating engineering and F-series checkouts from PROD's `.git`.
- **G4:** counted canary and retire (l.1718); attempt re-registration (TODO item 11).
- **G5:** full S5.
- **S5a/S5b:** I found no separate authorization act for them in GL. They follow H-06-accepted S5 (TODO item 17; O1 in G-LOG-0125).

**TODO vs governing documents (FACT):**
- **Stale header:** the TODO says "current as of 2026-10-01", with current gate "revise the repair package → review → authorization" (TODO l.5, l.10). That contradicts G-LOG-0110…0138, and the TODO's own 2026-10-13 entries.
- **Unchecked items already done:** items 3, 4, 5, 7 and 8 (l.142–147) are unchecked, but GL records G1, G1.5 and G2 acts, and runs 1–2 were executed.
- **Missing entries:** no run-3 or G3 open-item entry. Run-3 appears only inside the ETR-ENG line (l.187).
- **Missing gate:** item 16 lists θ_D/θ_A but leaves out the reference-quality and θ_E gate.

## D. Reconstruction quality / κ gate

**What is compared (FACT):**
- **θ_D:** the S5 object against a blind, independent re-analysis under the same protocol. 231 labels (Exec package §4 l.77; Freeze 2).
- **θ_A:** S5 against a blind human adjudicator, 4 + 10 labels.
- **Reference quality:** two humans double-adjudicate 20 labels.
- **R2:** the hypothesis statistic on S5 against the re-analyses (B1 l.48–52).

**How independence is obtained (FACT):** fresh agents of the same model, `claude-opus-5-5` (plan v2.3 §K l.611–612). Humans are used only for θ_A and the reference-quality check.

**Metric (FACT):**
- θ_D is reported as a Horvitz–Thompson estimate plus an exact hypergeometric upper bound, Bonferroni-split, α = 0.05 (EP-01 l.93).
- κ, exact agreement and PABAK with a design-weighted bootstrap CI exist only in plan v2.3 §K, labelled [PROPOSED], on 97 labels.
- INFERENCE: §K's 97 labels and Freeze 2's 231 are two different designs. Which one is in force is not settled.

**Thresholds and failure responses:**
- **Reference quality:** "agreement ≥ 0.90 on the decision fields" (B1 l.37). If it fails, θ_E = NOT-ESTABLISHED and only θ_A is reported (l.29). The agreement metric itself is not named.
- **R2:** a candidate rated R2-FRAGILE cannot rise above EXPLORATORY (l.51).
- **`METHOD-INSTABILITY`:** fires when a field's κ CI upper bound is below 0.40. It is a flag only, "a convention, not a measurement", and PROPOSED.
- **θ_D:** no acceptance threshold or failure response found. Status: **missing**.

**Source fidelity vs shared agent bias (FACT):** the design does not separate them. A same-model rerun "does not establish … analyst independence; accuracy (a shared model can be identically wrong)" (v2.3 l.628). H1 under D0 is carried as "source/agent unresolved" (G-LOG-0132). The observation-process model (TODO C1) is still open, and `KNOWLEDGEOS-RESEARCH-ARCHITECTURE.md` does not model agent bias.

**Is it a real gate? (FACT):**
- The binding gate is H-06: a human per-batch acceptance requiring the §20 gates, the §21 audit and no open violation (v1.7 l.2094). It contains no agreement criterion.
- θ_D and θ_A run *after* acceptance and need only be "complete before P4" (Exec §4).
- INFERENCE: reconstruction quality gates only the θ_E naming and theory maturity (R2). It never blocks S5 or P4.

## Gaps

- **BLOCKING-NOW:**
  - The quiet period does not hold, so P2/P3 would fail.
  - Decision C (launch) is deferred.
  - ETR-ENG must pause for the quiet period.
- **BLOCKING-LATER-GATE:**
  - The six G3 items; G4; G5.
  - No θ_D threshold or failure response, needed before S5 data if it is to be pre-registered.
  - The metric behind "agreement ≥ 0.90" is unnamed.
  - It is unclear whether §K is in force.
  - No observation-process model (C1) before S5a/S5b.
  - No discrete S5a/S5b gate.
- **NON-BLOCKING:**
  - The TODO is stale.
  - The P2/P3 detection limits are undeclared.
  - W moved from `239031c59` to `40b0b1f5a`.
  - The CLI version was not re-probed.

## Human decisions the documents cannot settle

- When to start the quiet period and launch run-3.
- Whether W's later commits are acceptable.
- The six G3 items, then G4 and G5.
- Whether θ_D needs a pre-registered threshold and failure response.
- The agreement metric for the 0.90 rule.
- Whether §K (κ/PABAK on 97 labels) is in force.
- Naming the human adjudicators.
- Theory-track decisions T-0 and T-1.

## Permitted parallel preparation (INFERENCE from the restrictions)

- **Before the quiet period starts:** drafting work that reads no corpus.
  - G3 decision material;
  - a θ_D threshold and failure-response proposal;
  - frozen adjudication rules;
  - a C1 observation-process draft;
  - the ETR-ENG EP-01 *plan*;
  - theory-track v1.1 fixes.
- **During the quiet period:** nothing in PROD, its worktrees or `s5-rehearsal/`, including this audit session.
- **Never:** corpus reads, H-19 unseal, or changes to O1, G3–G5 or prereg_v2.

## Paths

- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/chronological-read/P3B-GOVERNANCE-LOG.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/S-SERIES-TODO.md`
- Under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read/`:
  - `audit-p3b/rehearsal/r5/launch_rehearsal.sh`
  - `audit-p3b/20260925_0106_s5-plan-v2.3.md`
  - `audit-p3b/20260927_B1-EXPERIMENT-DESIGN-FREEZE-PROPOSAL.md`
  - `audit-p3b/20260928_S5-EXECUTION-PACKAGE-DRAFT.md`
  - `audit-p3b/20260926_EP-01-STATISTICAL-SPECIFICATION.md`
  - `prompts/20260924_2311_p3b-phase1-continuation-protocol-v1.7.md`
