# P3b S5 AGENT CONTRACT — REVISION 7 ADDENDUM (§26 change control; G-LOG-0085, G-LOG-0086)

**Status: R7 v2.9 — DRAFT for G3 (engineering on branch s-series/s5-r7-v29-repair); not bound to production.** Production stays bound to v2.8.1 (sha256 `7b68cbc914b9af9edce100b116864aee2f137cd511f2c816a532ec52eebd6d79`) until the human's G3 act. v2.9 (G-LOG-0110, G-LOG-0111; the adopting entry at G3; DR-23) adds the R7 agent-output annex (§3.5); removes the agent-written S3-LINT and claim-evidence files, the agent-attested acknowledgement tokens, `test_plan_sha256`, `edge_class`, declared precedence and the agent `superseded_by_sources[*].position` (now optional and ignored); fixes the seal asymmetry, must-copy anchor typing and parse robustness; and carries the §2.8a re-registration and the §2.8b cause-mapping additions. Its own sha256 cannot be stated inside it: it is pinned in code (`ADDENDUM_SHA256`) and in the C1 merge commit. **Once adopted at G3, v2.9 supersedes v2.8 for the canary.** **History (v2.8.1, bound in production): R7 v2.8 — ACCEPTED R7 (G-LOG-0092) + v2.5-S statistics (G-LOG-0093; §8, DR-19) + v2.6-DC3 decided binary files (G-LOG-0099; §6.1, DR-20) + v2.7 SLICE-VIEW (G-LOG-0104; §5.9, DR-21) + v2.8 record identity, assembly/EMPTY, attempts, hub view lines (G-LOG-0106; §2.6–§2.8, §5.9a, Annex E, DR-22).** v2.7 sha256 `9523c712efd8c0e67d701b7e0003b85bf3f683e457d2b15aa2d6e1a3b854b367`. v2.6 + AF-1 sha256 `4916932802ca9acf68cee404aea6c0a7a725f2874df275386c64a3f7ac155e6e`. v2.5 sha256 `63fdda65b02a2b9822984edfac2ab9a65136fe2b7889c2ab53611181072ad939`. v2.4 (G-LOG-0089, sha256 `fa837177dc40fe48f15247b2f00e25c456e3dcd93b9ad182fafc5fa34b979674`) was a frozen contract amendment on top of v2.3 (DESIGN FROZEN, G-LOG-0088; sha256 `cdbf53cbe531cc92dc5decc9b29496188b9b6e7ffc0e2ec875bc5d4dc4a6f211`, `05569322d`). v2.4 adds the NDB-1/DC-1 registry rows and INV-LEX (§3.0, §3.3, DR-18); nothing else changes. It includes DR-15/16 and FR-1 closed by Option A (DR-17, G-LOG-0087). v2.4 + F-01 were independently audited (G-LOG-0090/0091) and **ACCEPTED (G-LOG-0092)**; the v2.5-S statistics amendment is engineering-verified only (exhaustive coverage checks). **Activated (G-LOG-0102); bound as v2.8 (G-LOG-0106).** Execution is governed only by the recorded human acts (G-LOG-0107 onward); this status line authorizes nothing by itself. v2.8.1 (G-LOG-0108) corrects this status text only; no rule changes. Any change after this point is a contract change needing a human act.
- PF-1…PF-8 (material) and PF-9…PF-14 (non-material) of `audit-p3b/20260926_R7-PREFREEZE-DESIGN-REVIEW.md` are applied under G-LOG-0086.
- v1 is superseded: sha256 `4f31d393…4c704`, commit `c453b1b2b`.
- v2.8.1 is frozen, implemented and bound in production. v2.9 is implemented on the engineering branch only and binds nothing until G3 (see the status sentence above). Which batches may be executed is decided only by the recorded human acts in the governance log, never by this text.
- Every semantic change made by the repair is recorded as a design decision **DR-nn** (§16).
- The repair was designed by the same agent that authored v1 and the pre-freeze review, so **independent validation is still required (HD-9).**

**Supersedes:**
- Revision 6 (`prompts/20260926_2300_p3b-agent-contract-r6-addendum.md`, code `bc6fb01bb`). It was never activated, the re-audit (G-LOG-0084) found it NEEDS-REVISION, and it stays **an immutable audited object** (HD-8).
- Revision 5 is withdrawn.
- Items of revisions 5 and 6 carry over **only where §13 or the §3.5 annex says so**. Revision 3 governs everything the addenda do not change. **The agent-output schema is the §3.5 annex; where the annex differs from rev3, R5 or R6 text, the annex governs.**

**Evidence basis:**
- the re-audit;
- the root-cause analysis (`audit-p3b/20260926_REVISION-6-REAUDIT-ROOT-CAUSE-ARCHITECTURE.md`);
- the Model-D readiness result;
- the pre-freeze review;
- HD-1…HD-9 (G-LOG-0085) and G-LOG-0086.

**Trust-root decision:** ADR-R7-01 (`audit-p3b/20260926_ADR-R7-EXECUTION-TRUST-ROOT.md`).

## 0. Verdicts: a composition of context predicates (PF-13; DR-15)

**Predicates:**

| Letter | Predicate |
|---|---|
| **U** | UniverseValid |
| **W** | WitnessValid |
| **E** | EvidenceValid |
| **R** | ReconstructionValid |
| **S** | StatisticsValid |

**There is no bare "PASS" verdict in R7.** Three verdict layers are kept apart, each with a closed value set:

| Layer | Definition | Values |
|---|---|---|
| **Batch** (per batch; the verifier) | **BATCH-PASS := U ∧ W ∧ E ∧ R** | `BATCH-PASS` · `BATCH-FAIL` · `BATCH-UNDETERMINED` |
| **Statistics** (programme; `estimate_v7`, §8) | **STATISTICS-VALID := S** | `STATISTICS-VALID` · `STATISTICS-NOT-ESTIMABLE` · `STATISTICS-REJECTED` |
| **Programme** (mechanical) | **PROGRAM-ACCEPTED := (∀ b ∈ Batches(frame): BATCH-PASS(b)) ∧ STATISTICS-VALID** | true / false |

**Batch verdict: three-valued conjunction.**
- Each context predicate evaluates to T, F or U. U means the verifier's own required input is unavailable and no violation is shown; for example, an absent witness archive gives `UNVERIFIABLE-WITNESS`.
- The batch verdict is the strong-Kleene conjunction:
  - **BATCH-FAIL** if any predicate = F;
  - otherwise **BATCH-UNDETERMINED** if any = U;
  - otherwise **BATCH-PASS**.
- A failure is never masked by an undetermined predicate. U is never BATCH-PASS.

**Statistics verdict:**
- `STATISTICS-REJECTED` = invalid or tampered input.
- `STATISTICS-NOT-ESTIMABLE` = valid input, but **any** component of the frozen deliverable (τ̂, V̂, the exact upper bound U; v2.5-S) is mathematically undefined. Defined components may be reported as information only. The normal CI is conditional (§8) and never a NOT-ESTIMABLE trigger.
- `STATISTICS-VALID` = the full frozen deliverable is defined.

**Batch validity never implies statistical validity, and statistical validity never implies batch validity.**

**Governance acceptance is not a predicate.**
- PROGRAM-ACCEPTED is the mechanical precondition for, and never the act of, governance acceptance or canonicalization. Those remain human acts recorded in the governance log.
- The layers are distinct: OBSERVATION (Witness) ≠ EVIDENCE (Evidence) ≠ RECONSTRUCTION (Reconstruction) ≠ STATISTICAL VALIDITY (Statistics) ≠ GOVERNANCE ACCEPTANCE (human).

> **The verifier is a composer of predicates, not a source of truth.** It evaluates the context predicates below and composes them by the rules above. It contains **no epistemic rule of its own**. Every rule lives in exactly one bounded context. The verifier's output schema carries only the closed verdict values and the per-predicate failure tags.

| Context | Question | Predicate | Owns |
|---|---|---|---|
| **Universe** | What is allowed? | UniverseValid | the plan (derivation and hash), the run namespace and legacy digest, the revision/contract binding, the closed object schema Σ, the typing registry, the consumer read sets, the agent tool-capability grammar (W8's allowed set), the permitted write paths, **the run input manifests I(run) (`RunInputManifest`)** |
| **Witness** | What happened? | WitnessValid | the neutral transcript syntax decoder (PF-9), the dispatch binding, W1–W5, W7, W7a, W8 (evaluation), the derived stages, `WITNESS.jsonl`, the freezes |
| **Evidence** | What source bytes were observed and cited? | EvidenceValid | coverage from the witness, reading state, byte-exact fact anchoring (§6), the verifier-side claim → fact search (§3.5 CLAIM rows), and W6 reconciliation against the witness of the reader-written READ-LOG and the agent's file-reading records and facts |
| **Reconstruction** | What follows, and is it well-formed? | ReconstructionValid | S1–S3, EMPTY rules, the summary relations (§4.1), contradiction relations and precedence (§4.2), the lifecycle (§4.3), edge classes (verifier-derived from the edge's own quote and source; agents write none), S2 |
| **Statistics** | Is the mathematical question defined? | StatisticsValid | `estimate_v7`, the domain D, the frozen record (§8) |

**Dependencies** (read-only, acyclic):
- Witness → Universe;
- Evidence → Witness, Universe;
- Reconstruction → Evidence, Universe;
- Statistics → Universe;
- Verifier → all.

No reverse dependency.

**Failure tags = predicate letters:**
- `R7-U`, `R7-W`, `R7-E`, `R7-R` name the predicate that is F (or U) in a batch verdict.
- `R7-S` names a statistics outcome other than STATISTICS-VALID.
- BATCH-PASS requires no batch tag. `UNVERIFIABLE-WITNESS` makes W = U, hence BATCH-UNDETERMINED.
- *(The closed object schema is written Σ, never S.)*

## 1. Trust boundary, preservation and truth strata (HD-2; PF-11; PF-12)

| Trusted (not verified) | Untrusted (verified) |
|---|---|
| the harness at observation time (transcripts, timestamps, tool-use counts, subagent metadata) · the orchestrator (dispatch acts, freeze commits) · the OS account · the seal-aware resolver's bytes · the frozen 02-FILES · git history after a freeze commit | every agent-authored artifact (file-reading records, facts, objects, register and P1-gap records) · the reader-written READ-LOG, which remains non-authoritative: it is only reconciled against the witness (W6) and is never evidence · every declared time. *Under R7 the agent writes neither the READ-LOG nor RUN-MANIFEST; RUN-MANIFEST is not used (v2.9).* |

**Preservation is not trust (PF-11).**
- The external transcript archive is **untrusted storage**. Its content is accepted only when it matches the digests in a freeze commit.
- Its purpose is reproducibility and witness re-derivation.
- Trust = harness observation + freeze digests/commit.

**Truth strata (PF-12):**

| Stratum | Authority | Model D covers it? |
|---|---|---|
| observation | harness transcript | root |
| execution witness | `WITNESS.jsonl` (derived) | **yes** |
| source bytes | resolver | independent root |
| semantic evidence (does a quote support a claim?) | human review | **no** |
| reconstruction interpretation | protocol + human adjudication | **no** |

**Verifier resolver reads (FREEZE clarification, G-LOG-0088):** verifier resolver reads are integrity-verification operations only; they produce no corpus observation, Evidence, Reconstruction, or Theory object. The verifier reads source bytes through the seal-aware resolver only to recompute page hashes, check byte-offset quote anchoring and check integrity. It obeys the hold-out and seal rules, and it creates or modifies no Evidence, Reconstruction, Theory object or source observation.

> **EXECUTION TRUTH ≠ SEMANTIC TRUTH.** Model D proves execution observability. Joined with the resolver, it proves observation of bytes. It does **not** prove semantic entailment.

## 2. Run universe and revision binding (Universe)

1. **Run grammar:** `OB####-R7-L##` (SINGLE), `OB####-R7-L##U##` (unit), `OB####-R7-L##S` (synthesis); `OB####-R7` is the assembly. `L##` is the label's 1-based manifest position. Byte mode is mandatory.
2. **Plan:** `<slice_root>/<batch>.R7-PLAN.json` must equal `plan_derive_v7` (manifest label order, hash-verified slices, resolver bytes, 02-FILES), with sha256 = the manifest entry's `r7_plan_sha256`. Carried over from R6 L (closed by the re-audit). Runs(P), owner, role and perm come from the plan only.
3. **Namespace totality:** every ledger directory named `<batch>-*` must be a planned run, the assembly, or a member of Legacy(B). Legacy(B)'s digest is frozen at activation as `legacy_ledger_sha256`, and re-frozen only by a governed retirement (§2.8, v2.8). Anything else, and any legacy change, is `R7-U`.
4. **Reader default-deny** (HD-4):
   - For a batch whose manifest entry carries `r7_plan_sha256`, the reader refuses every non-R7 grammar.
   - It reads the plan from the verifier's path and checks its hash against the manifest (closes m8).
   - A rerun is an attempt under §2.8 (v2.8). This replaces the v2.7 sentence "A rerun needs a new governed run, a new plan and a human act"; the default-deny is unchanged.
5. **Revision binding:** `contract.revision` must be the integer 7, and `contract.sha256` must be the sha256 of this addendum as frozen. Anything else is `R7-U`, never an exception (closes TB5 and TB6). This binds the manifest's `contract` object. The record field `contract_sha256` is a different value: the manifest entry's `contract_sha256` (the rev3 contract's sha256). Agents copy it, and the object's `input_manifest_sha256`, from the slice fields of the same names (§3.5; v2.9).

### 2.6 Record identity (v2.8(a), EG-5b, G-LOG-0106; DR-22)

In every object record, research-register record and P1-gap record an agent writes:
- `run_id` is the assembly id `<batch>-R7`;
- `rs_id` is `<batch>-R7:<batch>:<n>` and `gap_id` is `<batch>-R7:<batch>:G<n>`, with **n = 1000·L + k**. L is the label's 1-based manifest position; k (1…999) is the record's position among that label's records of the same kind in the run's file.

This replaces rev3 item (3) **for these three fields only**. The run's ledger directory, the reader's `--run`, the READ-LOG, I(run) and the binding line use the dispatched run id. The dispatch prompt states the concrete values (the RECORD IDS block). An `n` outside the label's range fails the batch: the assembly refuses.

Under R7, the rev3 schema-E id formats, the §C file names, the §A.4 scratch directory and the §A.1 reader grammar are replaced by §2.6, §5.4 and §5.5; rev3 text on them does not apply (v2.9).

### 2.7 Assembly and the EMPTY object (v2.8(b)(c), EG-5, G-LOG-0106; DR-22)

**Where the assembly runs.** The orchestrator tool writes the assembly `<batch>-R7` **inside the `ASSEMBLED` marker command** (§5.6), and re-derives it without writing inside the `FINAL-VALIDATED` marker command. Both print `sha256  path` for every input and output.

**What it produces.** It is mechanical:
- `objects.jsonl`: one object per manifest label, in manifest order;
- `register.jsonl` and `p1-gap-capture.jsonl`: the final runs' `register.jsonl` and `p1-gap.jsonl` records, in manifest-label blocks, file order kept;
- canonical JSON lines throughout.

It never edits, filters, renumbers or repairs a record.

**Refusals (the batch FAILS):** a missing or multiple object; a record naming another label; an unparsable or duplicate-key line; an `n` outside its range; an object whose `model_id` differs from the orchestrator's served id (R10); an existing assembly that differs. **Binding (W5, §7; v2.9):** each assembly file (`objects.jsonl`, `register.jsonl`, `p1-gap-capture.jsonl` of `<B>-R7`) must equal the sha256 printed for it at the last ASSEMBLED marker and at the FINAL-VALIDATED marker, and the verifier checks this against the files at verify time. This replaces the agent-attested S3-LINT binding. **Trust:** the printed hashes are as honest as the orchestrator's marker command, the same trust as units-validated and freeze-final.

**EMPTY object.** For a label whose plan path is EMPTY (no run), the assembly writes the object of **Annex E** (`EMPTY-OBJECT v1`):
- every birth and `current_lifecycle` is NOT-EVIDENCED-IN-CAPTURE;
- every absence is ESCALATED, with the stage-1 `negative_label`;
- one escalation `OTHER` names EMPTY-REQUIRED-SET, plus a `LOAD` escalation per hit-bearing dimension of a hub label;
- the Annex E status constants;
- no source, quote, claim, timeline point, edge, disposition, register record or P1-gap record.

**Who proposes it.** The orchestrator agent:
- `model_id` is the orchestrator's served model, equal to the batch's agents' model;
- `proposed_by` is AI-AGENT;
- `generation_parameters` names the tool, its sha256, the rule `EMPTY-OBJECT v1` and the mode `DETERMINISTIC-NO-MODEL-CALL`.

Its content is fixed by this rule. The rule is part of the protocol, so an independent same-protocol re-analysis (θ_D) of an EMPTY label applies it. The EMPTY stratum's θ_D is a rule-determinism check, reported separately.

**In-checklist EMPTY labels.** An EMPTY label whose slice has `in_checklist: true` carries `checklist_examined = [1…23]`:
- each §9C question is posed over steps 1–8 as this rule fixes them;
- §9C records only positive findings, and none can exist over an empty required set, so the object records the examination and nothing else (no register or P1-gap record);
- `generation_parameters.checklist` is `VACUOUS-OVER-EMPTY-REQUIRED-SET`.

Any other EMPTY label carries no `checklist_examined`. The in-checklist test is the slice's `in_checklist is true`, cross-checked against the manifest entry's value, never its key membership.

### 2.8 Attempts of a failed batch (v2.8(d), EG-6, G-LOG-0106; DR-22)

**Attempts.** A batch whose current attempt ends FAILED or INCOMPLETE may be run again as **attempt m+1 of the same runs**: same plan, slices, views, run ids, prompts and record identity (§2.6). **Exception (§2.8a (a)):** for OB0012 and OB0114 only, once, the next attempt runs under the re-bound v2.9 contract and prompts.

**Retirement of attempt m, before attempt m+1:**
- every planned run directory and the assembly move, unaltered, into `ledger-p3b-r2/<batch>-R7.A<m>/`;
- the transcript archive moves to `<archive>/<batch>.A<m>/`;
- the manifest entry's `legacy_dirs` and `legacy_ledger_sha256` are re-frozen (§2.3);
- nothing is deleted.

The retirement is crash-safe:
- an intent record (all sha256s) precedes every move, and every moved byte is verified against it;
- a completion record closes it;
- every rename stays within its own root, and a device mismatch or EXDEV is refused and resumable;
- no attempt starts while a retirement is PENDING or `<archive>/<batch>/` is non-empty.

Each attempt uses a fresh orchestrator session; its transcripts must not reuse a retired digest.

**Policy (pre-registered before the canary; re-registered once by v2.9 under §2.8a, after the canary results, disclosed):**
- **Trigger.** An attempt is triggered only by a verifier BATCH-FAIL or an INCOMPLETE dispatch, and only **before** any VERIFIED entry of the batch. A BATCH-PASS batch is never run again.
- **Cause class,** derived mechanically from the verifier's failure strings by the frozen mapping as extended by §2.8b (precedence S > D > H > X > A1 > A2; unrecognized → D; UNVERIFIABLE-WITNESS alone → U):
  - X (instrument, environment, runbook), A1 (no admissible measurement) and A2 (a measurement rejected by a content or consistency gate) may be re-run;
  - D (design), S (seal, tamper, replay) and H (a §21 FAIL or an H-06 rejection) stop for a human act;
  - U means restore the archive and re-verify, with no attempt.
- **Cap.** At most **M = 4** attempts per batch; §2.8a does not change M. **RR-7:** two consecutive attempts bound to the same contract sha256 with an identical failure-string set are class D; attempts bound to different contract shas are never compared.
- **Blindness.** The rule never consults the audit sample or any audit result.
- **Estimation object.** The estimation object of a label is its batch's first attempt that reaches BATCH-PASS and is accepted. Failed attempts never enter estimation, are never shown to an auditor or adjudicator, and are reported in E-3. A canary batch's later accepted attempt enters estimation as its first accepted attempt, with the contract version recorded in E-3. Disclosed: under the v2.9 predicate and annex, the accepted population is not comparable with the canary attempts.
- **Repairs.** Instrument repairs (runbook, prompt) are admissible only at the canary gate. **v2.9 is one further repair at the canary gate, of the contract and the verifier (§2.8a), by human acts (G-LOG-0110, G-LOG-0111 and the adopting entry). It exceeds RR-6 and is disclosed as a re-registration, not as an instrument repair.**
- **Named limitation.** A label's difficulty may raise both its failure probability and its discordance, and a retried reading may be more conservative. θ_D and θ_A therefore describe the retry-surviving (accepted) population. A §21 FAIL or an H-06 rejection removes the whole batch with no retry; its labels are NOT-ASSESSABLE and worst-cased (EP-01 §7).
- **Reporting.** The attempt number is recorded per label. The audit report gives:
  - the attempt × audit-class cross-tab (any association test is exploratory, BH family);
  - θ_D and θ_A also for the domain "accepted at attempt 1" (an exploratory domain estimate, reported only beside the primary quantities, never standalone or as a corrected value). Both the domain estimate and the cross-tab are annotated wherever canary labels were excluded for instrument reasons (§2.8a);
  - E-3 attempts and failures per class.
- **Watchdog W-SYS** (execution-only, no inferential role):
  - n = completed post-canary attempts; f = those that failed with class X, A1 or A2 (RR-7 repeats are class D and not counted). **Canary exception (§2.8a):** retried canary attempts and the rehearsal are not post-canary attempts and enter neither n nor f;
  - after every K = 20 completed attempts, S5 stops if P(Bin(n, q\*) ≥ f) ≤ α_w, with q\* = 0.12771 and α_w = 0.01 **per look**. **q\* is kept (v2.9).** W-SYS is execution-only, so keeping q\* is defensible; this is stated, not assumed, and is revisited at G5. Disclosed: q\* = 0.12771 was not calibrated for a population accepted under the v2.9 predicate;
  - on a stop, no new attempt is dispatched; attempts in flight are verified normally; the event is class D, and resumption needs a human act;
  - dispatch order is the frozen `batch_order` (outcome-blind).

### 2.8a Re-registration by v2.9 (disclosed; G-LOG-0110, G-LOG-0111, adopting entry at G3)

This is a post-results change to the retry rule (11 of 11 canary runs failed). It is a disclosed re-registration before S5 proper, not a neutral amendment. It is defensible only because:
- the canary is the designated repair gate;
- no label is measured, and the audit was never consulted (Blindness);
- the estimation object stays "the first accepted attempt";
- every failure stays in E-3.

It has two distinct parts.

**(a) Canary retry exception.**
- **Scope.** For OB0012 and OB0114 only, once: the next attempt may run under the re-bound v2.9 contract and prompts, bound to the reviewed v2.9 sha256 and the adopting G-LOG entry.
- **M = 4 still holds.** OB0012 → attempt 3 (attempt 4 remaining); OB0114 → attempt 2 (attempts 3–4 remaining).
- **RR-7** compares only consecutive attempts under the same bound contract sha. The first v2.9 attempt of either batch is therefore never class D by RR-7 against its v2.8 predecessor.
- **W-SYS.** Retried canary attempts and the rehearsal are not post-canary attempts (§2.8 W-SYS). This is a declared canary exception.

**(b) S5-wide predicate re-registration.**
- The changed acceptance predicate, the §3.5 annex and the §2.8b cause-mapping entries govern **every** post-canary attempt.
- q\* (§2.8) is kept: W-SYS is execution-only. This is stated, not assumed, and is revisited at G5.
- **Unchanged:** the frame and sample hashes, the estimand text (EP-01), M, the stop threshold, Freeze 1 and Freeze 2.
- **Changed:** the acceptance predicate, through H1, H3, H4 and the CONTRACT-WINS rows of §3.5 (listed in §13 "Changed"). θ_D and θ_A describe the population accepted under v2.9. No batch has been accepted, so no data is affected.

**Annotation.** The exploratory "accepted at attempt 1" domain and the attempt × audit cross-tab are annotated where canary labels were excluded for instrument reasons.

**Estimation.** A canary batch's later accepted attempt enters estimation as its first accepted attempt, with the contract version recorded in E-3. Disclosed: under the changed predicate and annex, the accepted population is not comparable with the canary attempts.

**Legacy re-verification.** The v2.8 verifier is pinned for re-verification of Legacy (retired) attempts under their own addendum sha (v2.8.1, `7b68cbc914b9af9edce100b116864aee2f137cd511f2c816a532ec52eebd6d79`): the `scripts/` tree at commit `aa9a2577d04701cf63c6cddbac53abde46328859` (G-LOG-0110; its `ADDENDUM_SHA256` is the v2.8.1 sha, and the verifier code is unchanged from there to the first v2.9 engineering commit `117d9fa40`, apart from the engineering isolation guard). Recorded here for confirmation at G3.

### 2.8b Cause-mapping additions (v2.9)

They extend the frozen mapping (§2.8 "Cause class"). The first matching row in precedence order (S > D > H > X > A1 > A2) wins. Every v2.9 failure string is registered below. A v2.9 string that matches no row is D (fail closed). A class marked "proposed; binding at G3" is a proposal of this draft: it becomes binding only through the human's G3 approval of the v2.9 text. A class marked "existing row" follows from a row of the frozen mapping and is listed so that the string is registered.

| Tag pattern | Class | Cause / note |
|---|---|---|
| `R7-W W5 batch: <path> ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED markers` (H1(b) `51b5223f0`; P-1) | **S** (proposed; binding at G3; OPEN-8) | a post-assembly change of an assembly file, or an orchestrator defect. The row sits in the S block: the existing X row `R7-W W5 batch: …` would otherwise class it X |
| `REFUSED: tool artifact <file> does not parse (<why>)` (verifier exit; plan, INPUT-MANIFESTS, R7-PROVENANCE, WITNESS-DIGESTS, READ-LOG; H3 `f7bd41b98`; P-9) | **S** (proposed; binding at G3) | tool-artifact corruption; an integrity refusal, non-retirable, never a BATCH-FAIL |
| `R7-W <run> call <i> (<tool>): W8 SEAL-BREACH-ATTEMPT …` (string unchanged; v2.9 changes only when it fires, §5.5 seal scope) | **S** (existing row "any string containing SEAL") | — |
| the [PARSE] family: `R7-E <run>: file-reading-records.jsonl line <n>: not UTF-8 [PARSE]` · `… line <n>: malformed JSON [PARSE]` · `… line <n>: duplicate key [PARSE]` (B3) · `R7-E <run>: file-reading record <i> is not a JSON object [PARSE]` · `R7-E <run>: file-reading record <i> has a non-scalar source_id [PARSE]` · `R7-E <run> <S>: facts is not a list [PARSE]` · `R7-E <run> <S>: fact <j> is not a JSON object [PARSE]` · `R7-E <run> <S>: fact <j> has a non-scalar fact_id [PARSE]` · `R7-E <run> <S>: pair_evidence_checks is not a list [PARSE]` · `R7-E <run> <S>: pair check <j> is malformed (object with a string pair_id and quote required) [PARSE]` | **A2** (proposed; binding at G3; by the existing row "`R7-E …` except W6"; OPEN-9: A1 is the named alternative) | malformed agent-authored file-reading records; a retirable agent failure. [PARSE] failures belong to the E predicate, so with the archive absent they are cleared with the rest of E (P-10) |
| `R7-E <label>: claim <claim id> has no valid evidence path (claim → fact → record → witnessed bytes) [<CODE>; candidates=<n>]`, `<CODE>` ∈ {NO-FACT-OF-KIND, FIELD-MISMATCH, UNANCHORED, NOT-WHOLE, RUN-NOT-READING} (H1(c) `63b385a7c`) | **A2** (existing row "`R7-E …` except W6") | the code names the per-claim cause |
| `R7-U <label>: untyped S-id-bearing location 'stage2_dispositions[*].hit_key' (default-deny)` (H3) | **A2** (existing row `R7-U <label>: …`) | its own cause: a non-copied hit anchor carrying an S-id; listed apart from a genuinely untyped location (same class) |
| `R7-W <run> call <i> (Write): W8 Write with non-string content` (H3 seal) | **A1** (existing W8 row) | — |
| `R7-W <run> call <i> (Write): W8 Write outside the run's permitted paths` for a residual Write of `claim-evidence.json` or `S3-LINT.json` (H1), or of `file-reading-records.jsonl` by a SYNTHESIS run (B5 `875349e78`; OPEN-6) | **A1** (existing W8 row) | residual case (1) applies: X only by a recorded engineering diagnosis at the canary gate |
| `SCHEMA parse <file>:<n>: not UTF-8` · `SCHEMA parse <file>:<n>: not a JSON object` (H3) · `SCHEMA parse <file>:<n>: duplicate key` (B3 `00d4e163a`, `6e4ca75ee`, R7 only) | **A2** (existing SCHEMA row) | on an assembly file this co-occurs with the W5 assembly-binding string, which takes precedence |
| B1 `6f3d1aa03`, `024435957`: `G-09 <rs_id>: TEST-DEFINED without the §13.10a test-plan fields [<fields>]` (at R7 it replaces `G-09 <rs_id>: TEST-DEFINED without a sha256 test_plan_sha256`, kept for revisions ≤ 6). The S2 strings are unchanged; their scope at R7 is the birth basis and the `ESCALATED[G-08: …]` id (row 23) | **A2** (existing `G-01…G-12` row) | — |
| B2 `fa880d551`: `R7-U <label>: timeline[<i>].states: <SOURCE or INFERENCE> without a non-empty <quote or step> (row 14)` · `R7-U <label>: timeline_summary: missing keys [<keys>] (exactly the ten keys, row 17)` · `R7-U <label>: superseded_by_sources[<j>] must be {source_id: S-id} (an agent position is optional and ignored, D-5)` (reworded from `… must be exactly {source_id: S-id, position}`) · `R7-E <label>: rejected_by member <S> lacks WHOLE-FILE with complete witnessed coverage (row 19, INV R-2)` · `R7-R <label>: CONTESTED (ROW-1, D4): contradicted_by source <S> has no semantic_evidence.d4 entry (every relation, INV R-3)` (reworded from `R7-R <label>: CONTESTED (ROW-1, D4) without a semantic_evidence.d4 entry for a contradicting source`) · `R7-R <label>: edge to <target>: derived R1-STRUCTURAL (no quote with a source_id) not grounded in a row source [D-6]` (at R7 it replaces the edge-class strings of the agent-declared `edge_class`) | **A2** (existing rows `R7-U <label>: …`, "`R7-E …` except W6", "`R7-R …` except EMPTY") | P-16 |
| B2, **no longer emitted at R7**: `R7-R <label>: <later_support or later_refinement> entry <S> asserts lateness without ESTABLISHED precedence over the earliest dated point` (the entry is now filtered and reported under `derived_positions.<label>.later_dropped`, §4.1) · `R7-R <label>: superseded_by_sources <S>: position <p> ≠ derived <q> (A.10 file test)` (the agent position is ignored, §4.3) | **A2** (existing row; kept for re-verification of Legacy attempts under v2.8.1) | P-16 |
| B3 `00d4e163a`, `6e4ca75ee`, objects: `R7-U <label>: <element path>: <n> unknown key(s) in a closed element (row 7a)` · `R7-U <label>: dependency_edges[<j>].quote is not a string (B2 review 3)` · `R7-U <label>: status_basis.<field>.<key> is not a string (row 30a)` · `R7-U <label>: status_basis.<field>.epistemic_class is not SOURCE or INFERENCE, nor VERIFIED on a slice-copied mechanical field (row 31a)` · `R7-U <label>: track_composition is not an object (row 31d)` · `R7-U <label>: track_composition: <n> key(s) outside the four rev3 §14.5 track tags (row 31d)` · `R7-U <label>: track_composition: a count is not a non-negative integer (row 31d)` · `R7-U <label>: analysis_date is not YYYY-MM-DD (row 34)` · `R7-U <label>: author_role is not AI-AGENT (row 34)` · `R7-U <label>: generation_parameters is neither a string nor an object (row 34)` · `R7-U <label>: the Annex E EMPTY-object author_role on a label whose plan path is not EMPTY (row 34)` | **A2** (existing row `R7-U <label>: …`) | P-18(v) |
| B3, register and P1-gap records: `R7-U <label>: register <rs_id>: <cause>`, `<cause>` ∈ {`epistemic_class is not one of the six layer-B/C classes (row 31b)`, `topics is not a list (row 32a)`, `topics[<j>] is neither a rev3 §13.3 seed topic nor PROPOSED:<NAME> (row 32a)`, `claim_type outside the closed rev3 §13.9b enum (row 32b)`, `external_correspondence outside the rev3 §13.12 enum (row 32b)`, `<kind> without an execution_impact in its per-kind enum (row 32c)`, `supporting_evidence[<j>]: <n> unknown key(s) in a closed element (row 7a)`, `supporting_evidence[<j>] needs a source_id and an anchor or a quote (row 32d)`, `historical_anchor[<j>]: <n> unknown key(s) in a closed element (row 7a)`, `derived_from_records is not a list (row 32e)`, `derived_from_records[<j>] does not match the batch rs_id grammar <B>-R7:<B>:<n> (row 32e)`, `research_time is not an ISO-8601 datetime (row 34)`, `author_role is not AI-AGENT (row 34)`, `generation_parameters is neither a string nor an object (row 34)`} · `R7-U <label>: P1-gap <gap_id>: generation_parameters is neither a string nor an object (row 34)` | **A2** (existing row `R7-U <label>: …`) | P-18(v) |
| B3, file-reading records: `R7-E <run> <S>: file-reading record: <n> unknown key(s) in a closed element (row 7a)` · `R7-E <run> <S> fact <fact_id>: <n> unknown key(s) in a closed element of kind <K> (row 7a)` · `R7-E <run> <S> fact <fact_id>: finding outside {DEFINES, MENTIONS, NONE} (row 31c)` · `R7-E <run> <S> fact <fact_id>: birth_kind outside the five lower-case kinds (row 31c)` · `R7-E <run> <S>: pair check <j>: <n> unknown key(s) in a closed element (row 7a)` · `R7-E <run> <S>: pair check <j> <YES or NO> quote not anchored on a page witnessed by the owning run (row 37)` | **A2** (existing row "`R7-E …` except W6") | P-18(v) |
| B4 `00aa3f219`, `b99560f17`: `R7-R S3 <label>: record <i>: pointer phrase in layer A outside an anchored quote (rows 10/11)` · `R7-R S3 <label>: record <i>: register id in layer A (full text, row 10)` (both replace `R7-R S3 <label>: record <i>: register id or pointer in layer A`) · `G-12 <label>: pointer phrase in layer A outside an anchored quote ('<match>'; rows 10/11b)` · `G-12 <label>: register id in layer A (full text, row 10) ('<match>')` (both replace `G-12 <label>: register id or pointer in layer A ('<match>')` at R7) · `G-12 <label>: register statement text in a layer-A field outside an anchored quote (row 11b)` (replaces `… in a layer-A field` at R7) · `G-01 <label>: F-id <F####> outside an anchored quote (row 11b)` (replaces `G-01 <label>: F-id <F####> outside a quote` at R7; P-19) | **A2** (existing rows "`R7-R …` except EMPTY" and `G-01…G-12`) | revisions ≤ 6 keep the old strings |
| B4 (P-20): the note `UNDETERMINED (no witness): <one of the B4 strings above>` — a **note, not a failure string**: with no witness archive an anchoring-dependent finding found only inside an anchored quote location makes the predicate U (R for S3 and G-12, U for G-01), never F | **U** (existing row "`R7-W UNVERIFIABLE-WITNESS` alone": restore the archive and re-verify; proposed; binding at G3) | a note never lowers an F; any F in the batch still gives BATCH-FAIL |
| B5 `875349e78`, assembly: `R10 L<nn>: the agent object's model_id ≠ --model-id` (ASSEMBLY-REFUSED) | **A1** (proposed; binding at G3; the existing ASSEMBLY-REFUSED agent-record row, extended by R10) | the agent wrote another model id than the served one. An operator who passes an id outside the model rule is refused earlier (`R10 --model-id is not a served model id of the model rule`), which is a tool refusal, not an attempt |
| `prepare` refusals before dispatch: `R10 --model-id is not a served model id of the model rule; nothing written` · `R10: a SINGLE / SYNTHESIS prompt needs the served model id of the model rule (G15 row 6)` (B5) · `P-23 the frozen R7 addendum lacks the §3.5 agent-output annex (…); prompts that point to §3.5 are not prepared; nothing written` (C1) | **none** (no attempt starts, so no cause class applies) | — |
| any other new failure string introduced by v2.9 | **D** (fail closed) | the mapping is complete for the strings above; a string outside it is a design defect |

## 3. Closed-world typing: discovery + validation + registry (Universe; PF-3, PF-4)

### 3.0 INV-LEX: lexical source-id occurrence ≠ evidentiary support (v2.4, G-LOG-0089; DR-18)

> **An S-id occurring in a value supports nothing unless the value's location is registry-typed EVIDENTIARY (or QUOTE of an EVIDENTIARY element).** A META or NONE occurrence is a *mention*. It creates no Evidence, Claim, Reconstruction input, precedence, lifecycle, statistical membership or canonical identity.
>
> A mention may only:
> - be typed (§3.2);
> - be **constrained** by the whole-record lexical gates (G-01, AUDIT, QUARANTINE, S3) and by the rule of its META row;
> - change byte digests.
>
> These constraints are restrictive only: they add failures, never a claim and never a PASS.

**Test obligation (T98–T104).** For every object O and every META-only mention X at a registered path, the following of O+X equal those of O:
- the claim set;
- the evidence obligations and anchors;
- the reconstruction relations, precedence and lifecycle;
- the statistics frame;
- the canonical claim ids.

### 3.1 Two operations, one invariant (PF-3)

- **A. DISCOVERY** (schema-independent; finds what is **present**): Reach(o) = {(p, v) : v is a string containing `\bS\d{4}\b`} ∪ {(p, v) : last-key(p) ∈ {`source_id`, `sources`, `supplied_by`, `contradicts`}}. Paths are normalized with array indices as `[*]`. Discovery does **not** and **cannot** detect absence.
- **B. VALIDATION** (schema-dependent; decides what is **legal**) applies the closed object schema Σ (rev3 object record + this addendum's amendments):
  - required keys;
  - non-null constraints;
  - forbidden and unknown keys;
  - value types;
  - closed enums (every discriminator);
  - cardinality;
  - the uniqueness keys K.

> **UniverseValid(o) requires: Reach(o) ⊆ dom(Registry) ∧ Valid_Σ(o) ∧ Unique_K(o).**
>
> **A missing key (for example a timeline point without `source_id`, the M1 path) is detected by VALIDATION, not by discovery.**

**Uniqueness keys K:**
- the timeline point (`source_id`);
- (`source_id`, `contradicts`) in `contradicted_by`;
- each summary list entry;
- (pair_id) for pair checks;
- (run, source_id, fact_id) for facts;
- `uuid` in transcripts;
- (agentId → transcript file).

A key that occurs twice **fails**, whether the two records agree or conflict. There is no last-wins. Duplicate JSON keys within one object are a parse failure (§3.5 ALL · (duplicate keys)), not a uniqueness-key failure (v2.9).

### 3.2 Registry sovereignty (PF-4)

> **(F1) Type(p, v) := Registry(p, disc_p(v))**, where disc_p is a **closed enum** validated by B. The registry is total on dom(Registry) × enum(disc_p). An unknown discriminator value is a validation failure (`R7-U`).
>
> **(F2) Consumer conformance:** every consumer rule C declares its read set R(C) (§3.4). **R(C) ⊆ {p : Registry(p, ·) ∈ {EVIDENTIARY, DERIVED}}.** A consumer cannot upgrade a META path by reading it. A change to Type or to any R(C) is a **contract change**.

**Types:**
- `EVIDENTIARY(kind, whole)`: needs a fact of that kind in a reading run of the label, anchored on witnessed bytes (§6), plus the reading rule.
- `DERIVED(rule)`: must equal the rule's output.
- `META`: no force (a mention, §3.0). Its S-ids are subject only to the row's `kind_or_rule` (for example "⊆ verified cited sources") and to the whole-record lexical gates. A row with rule `—` carries no subset rule. *(v2.4 clarification: this states the per-row reading that the v2.3 implementation already applied to its rule-less META rows.)*
- `QUOTE(of)`: its S-id tokens are not citations; the quote must be anchored (§6).
- `NONE`: no S-id may occur.

The former prose "rule of force" is **withdrawn as an operative rule** (DR-04). F1 + F2 replace it.

### 3.3 Typing registry (machine-checked; one row per (path, discriminator))

<!-- REGISTRY-BEGIN -->
| path | discriminator | type | kind_or_rule | whole |
|---|---|---|---|---|
| timeline[*] | change_vs_previous ∈ {FIRST, RESTATES, EXTENDS, NOT-COMPARABLE} | EVIDENTIARY | TIMELINE | no |
| timeline[*] | change_vs_previous ∈ {NARROWS, CHANGES-DEFINITION, CHANGES-TYPE, CHANGES-TERM, CONTRADICTS, RETRACTS} | EVIDENTIARY | TIMELINE | yes |
| timeline[*].states.quote | — | QUOTE | of timeline[*].source_id | — |
| births.<kind> | value ∉ BIRTH-UNRESOLVED-* | EVIDENTIARY | BIRTH | yes |
| births.<kind> | value ∈ BIRTH-UNRESOLVED-* | EVIDENTIARY | BIRTH | no |
| timeline_summary.first_<kind> | — | DERIVED | = births.<kind> | — |
| timeline_summary.later_support[*] | — | EVIDENTIARY | SUMMARY (inherits the referenced point; §4.1) | inherited |
| timeline_summary.later_refinement[*] | — | EVIDENTIARY | SUMMARY (inherits the referenced point; §4.1) | inherited |
| timeline_summary.rejected_by[*] | — | EVIDENTIARY | SUMMARY (inherits the referenced point; §4.1) | yes |
| timeline_summary.contradicted_by[*] | — | EVIDENTIARY | CONTRADICTION (relation; §4.2) | yes |
| timeline_summary.current_lifecycle | — | DERIVED | §4.3 | — |
| superseded_by_sources[*] | — | EVIDENTIARY | LIFECYCLE | yes |
| absences.<dim>.supplied_by | resolution = FOUND | EVIDENTIARY | ABSENCE | yes |
| absences.<dim>.supplied_by.quote | resolution = FOUND | QUOTE | of absences.<dim>.supplied_by.source_id | — |
| absences.<dim> | resolution = GENUINELY-UNDEFINED | EVIDENTIARY | ABSENCE-CENSUS (negative; complete census, no DEFINES fact) | yes |
| absences.<dim> | resolution ∉ {FOUND, GENUINELY-UNDEFINED} | META | — | — |
| stage2_dispositions[*] | any by_dimension = FOUND | EVIDENTIARY | ABSENCE | yes |
| stage2_dispositions[*] | no by_dimension = FOUND | META | — | — |
| dependency_edges[*] | edge cites a source | EVIDENTIARY | DEPENDENCY | no |
| dependency_edges[*].quote | — | QUOTE | of dependency_edges[*].source_id | — |
| semantic_evidence.d4[*] | — | EVIDENTIARY | CONTRADICTION | yes |
| semantic_evidence.d4[*].quote | — | QUOTE | of semantic_evidence.d4[*].source_id | — |
| semantic_evidence.d5[*] | — | EVIDENTIARY | TWO-CONCEPT | yes |
| semantic_evidence.d5[*].quote | — | QUOTE | of semantic_evidence.d5[*].source_id | — |
| census_reading_disagreements[*] | — | EVIDENTIARY | CENSUS | yes |
| census_reading_disagreements[*].quote | — | QUOTE | of census_reading_disagreements[*].source_id | — |
| status_basis.<field>.sources[*] | — | META | ⊆ verified cited sources | — |
| status_basis.<field>.<text> | — | META | — | — |
| hindsight_dependency[*] | — | META | ⊆ verified cited sources | — |
| escalations[*].detail | — | META | a CONTRACT-DEVIATION escalation must name the unread file | — |
| semantic_status_note | — | META | — | — |
| tier_causing_pair_ids | — | NONE | — | — |
| pair_breakdown | — | NONE | — | — |
| track_composition | — | NONE | — | — |
| absences.<dim>.reason | — | META | — | — |
| stage2_dispositions[*].reason | — | META | — | — |
| timeline[*].historical_position | — | META | — | — |
| escalations[*].field | — | META | own-object location: timeline[<S-id>].<key>, <S-id> ∈ timeline[*].source_id | — |
| timeline[*].states.step | — | META | — | — |
| timeline[*].date_basis | — | META | — | — |
| absences.<dim>.supplied_by.anchor | resolution = FOUND | META | — | — |
| census_reading_disagreements[*].anchor | — | META | — | — |
| census_reading_disagreements[*].stage1_terms[*] | — | META | — | — |
<!-- REGISTRY-END -->

**Semantics of the v2.4 rows (G-LOG-0089; DR-18):**
- **`absences.<dim>.reason`, `stage2_dispositions[*].reason`.** Agent justification text. They are META whatever the parent's type: the evidentiary content lives in the structural fields (`resolution`, `supplied_by`, `by_dimension`, the source key). A reason creates no claim and needs no anchor.
- **`timeline[*].historical_position`.** The agent's narrative of a point's position. It is **explicitly not a precedence input**: precedence is A.10-only (§4.2, FD-1′c), and an ordering asserted in this text is an unverified statement that no predicate consumes.
- **`escalations[*].field`.** A structural address inside the same object. If it carries an S-id, the value must be exactly `timeline[<S-id>].<order|date_applies_to_file|change_vs_previous>`, with `<S-id>` ∈ this object's `timeline[*].source_id`; otherwise R7-U. It is never a source reference. Its only effect is the historical rule-(b) null exemption (G-LOG-0023).
- **v2.9 META rows** (`timeline[*].states.step`, `timeline[*].date_basis`, `absences.<dim>.supplied_by.anchor`, `census_reading_disagreements[*].anchor`, `census_reading_disagreements[*].stage1_terms[*]`). Agent free text, as the v2.4 rows. An S-id there is a mention (§3.0). None is a precedence input.
- **`GENUINELY-UNDEFINED`** in the discriminators above names the prefix class. The object value is `GENUINELY-UNDEFINED-AFTER-CENSUS` (§3.5).
- **Must-copy anchors (v2.9, H3).** A ledger `stage2_dispositions[*].hit_key` byte-equal to a stage-1 ledger key of the same source in the label's own slice is exempt from typing. Any other `hit_key` that carries an S-id is an untyped location (`R7-U`). The S3 quarantine and W8 SEAL are unchanged.
- **`superseded_by_sources[*].position`** has no row since v2.9: it is not an agent field (§4.3). An agent-written position is ignored; one that carries an S-id is an untyped location (`R7-U`).

**Fact kinds** (values of the existing fact-kind dimension, not new dimensions):
- TIMELINE (`change_candidate`)
- BIRTH (`birth_kind`)
- ABSENCE (`dimension`, `finding` ∈ DEFINES/MENTIONS/NONE)
- DEPENDENCY (`target_label`)
- CONTRADICTION (`contradicts_source`)
- TWO-CONCEPT (`concepts`)
- LIFECYCLE (`lifecycle`)
- CENSUS (`dimension`)
- OMQ14 (`type`)

SUMMARY is not a fact kind. A SUMMARY entry is supported by the TIMELINE fact of the timeline point it references (§4.1).

**Claim ids** (the contract defines them; closes m10). They are verifier-internal: they appear in failure strings and in the report key `claim_matches`, and agents write none (v2.9, H1):
- `timeline:<S>`
- `birth:<kind>:<S>`
- `contra:<S>:<T>`
- `lifecycle:<S>`
- `absence:<dim>`
- `stage2:<S>:<hit_kind>:<json(hit_key)>:<term_index>:<dim>`
- `edge:<target>:<S>`
- `d4:<S>`
- `d5:<S>`
- `census:<dim>:<S>`

### 3.4 Consumer read sets (machine-checked; F2)

<!-- CONSUMERS-BEGIN -->
| consumer | read_set |
|---|---|
| D4 (CONTESTED) | semantic_evidence.d4[*]; timeline_summary.contradicted_by[*] |
| D5 (HOMONYM-SPLIT) | semantic_evidence.d5[*] |
| birth determination | births.<kind>; timeline_summary.first_<kind> |
| FOUND / absence resolution | absences.<dim>.supplied_by; absences.<dim>; stage2_dispositions[*] |
| lifecycle (A.10) | superseded_by_sources[*]; timeline[*]; timeline_summary.current_lifecycle |
| edge classes | dependency_edges[*] |
| Track-B rule (§14.5) | timeline_summary.later_support[*]; timeline_summary.later_refinement[*]; timeline_summary.contradicted_by[*] |
| census disagreement | census_reading_disagreements[*] |
<!-- CONSUMERS-END -->

(A consumer's read of a QUOTE is implied by the EVIDENTIARY element that owns it. S1–S3 and EMPTY read whole records for syntax only and derive no epistemic status.)

### 3.5 R7 agent-output annex (v2.9; G-LOG-0110, G-LOG-0111)

**Scope.** This annex is the agent-output schema under R7. It governs the records an **agent** writes; where it differs from rev3, R5 or R6 text, the annex governs (§13). The tool-written Annex E EMPTY object keeps its frozen fields (EMPTY-OBJECT v1); the verifier fails the Annex E `author_role` on a label whose plan path is not EMPTY (P-17). Every key and enum the verifier checks on an agent artifact is meant to be a row of this table, and every row to have a check or to say "descriptive, not checked" (H4). **Status (C2, C3):** the annex loader and the H4 two-way reachability test are built (C2, `7b1c3da84`): the verifier loads the closed sets of this table at runtime, bound by the addendum sha256, and `scripts/tests/test_p3b_s5_r7_annex_reachability.py` checks both directions (code → annex; annex → code by mutation probe, cross-reference or exemption). C2 reported seven rows uncovered; C3 covered six of them (rows marked `impl (C3)`), and REG · (record top level) was aligned to the adopted G15 rows 29 and 7b (open; S-id-bearing additional keys free; status keys forbidden). No row is uncovered at row level. At clause level (C4) a row-level probe exercised one clause only: every agree and impl row was split into its clauses, every clause the code does not check is marked in its cell, and such a row has the status `partial`. Each row's code status is in its `source` column.

**Code status** (the `source` column):
- `impl`: implemented on the engineering branch; the rule text states what the code does. The implementing commits: H1/H3 `117d9fa40`…`99f5ef2bd`; B1 `6f3d1aa03`, `024435957` (derived `test_plan_sha256`, birth claims from the birth basis, S2 scope); B2 `fa880d551` (derived precedence and position, `later_*` filtering, derived `edge_class`, rows 14, 17, 19, 20); B3 `00d4e163a`, `6e4ca75ee` (CONTRACT-WINS rows 7a, 8, 30a, 31a–d, 32a–e, 34, 37); B4 `00aa3f219`, `b99560f17` (rows 10, 11, 11b; anchoring under W = U; G-01 on the anchored strip); B5 `875349e78` (prompt pointer lines, served `model_id`, the SYNTHESIS write set); C3 (rows marked `impl (C3)`: NaN / Infinity as [PARSE], the `historical_anchor[*]` and census `anchor` strings, P1-gap `source_id` and `dimension`, and the mutation tests of CALLS · (reads after the last Write) and RUN-MANIFEST · (file)).
- `PENDING`: an adopted rule the code does not enforce yet; the reason is given.
- `agree`: code and contract already agreed before v2.9.
- `doc`: descriptive, not checked.
- `partial` (C4, C-REVIEW MATERIAL-1): the row's checked clauses keep the `impl` / `agree` status stated in this column; every clause the verifier does not check is marked inside the domain/rule cell, right after the clause: `[not a verifier predicate — audit criterion (§21)]` (semantic or judgement) or `[PENDING — proposed for G3]` (mechanically checkable, not built), followed where only part of the clause is unchecked by a parenthesis naming that part. The clause-level audit is `audit-p3b/canary-diag/annex/ANNEX-CLAUSE-AUDIT.md`; `scripts/tests/test_p3b_s5_r7_annex_clauses.py` probes every checked clause (one mutation per clause) and checks every marker.

**Sources cited in the table** (paths relative to `docs/knowledgeos/chronological-read/`): `AD:<n>` = `audit-p3b/canary-diag/annex/ANNEX-DRAFT.md` line n (sha256 `27991658690706cb7c415e03db0465a7dd328f607eac52a43f806dd3d07a1154`); `G15 row <r>` = `audit-p3b/canary-diag/annex/G15-ADJUDICATION-TABLE.md` v2 (sha256 `7a258d8cf7f29b094c750f7ff94a287eb11f808af8bec5d4ee91ab9b662d2125`; all PROPOSAL defaults adopted, G-LOG-0111); `D-<n>` = its §2 rows as decided by G1; `PKG` = `audit-p3b/20260930_S5-CANARY-EVALUATION-DECISION.md` v4.1 (sha256 `2cfc26320c9f93ededdd71474d0cf06fefc57d2bdc69c28cadd008d4869360f8`); `P-<n>` and `OPEN-<n>` = `audit-p3b/canary-diag/annex/V29-PENDING.md` and the draft `audit-p3b/canary-diag/annex/V29-ADDENDUM-DRAFT.md` §4. `R7 §…` = this addendum.

**Row address.** A row is addressed by its (artifact, key) pair; the prompt pointer lines below use this address.

**Artifact codes:**

| code | meaning |
|---|---|
| ALL | every agent-written record |
| OBJ | object record |
| REG | research-register record |
| GAP | P1-gap record |
| FRR | file-reading record |
| CALLS | agent tool calls (witnessed) |
| CLAIM | the verifier-side claim search (no agent artifact) |
| CODE | a failure-code family |
| TOOL | a tool-written artifact |
| CE, LINT, RUN-MANIFEST, READ-LOG | files that are no longer agent artifacts under R7 v2.9 |

Placeholders: `<B>` = batch, `<run>` = dispatched run id, `<label>` = working label, `S####` = an S-id.

<!-- R7-ANNEX:BEGIN -->
| artifact | key | type | required | domain/format | rule | source |
|---|---|---|---|---|---|---|
| ALL | (supersession of rev3 and R5/R6) | — | — | — | Under R7, the rev3 schema-E id formats, the §C file names, the §A.4 scratch directory and the §A.1 reader grammar are replaced by R7 §2.6, §5.4 and §5.5; rev3 text on them does not apply. This annex is the complete agent-output schema under R7: where it differs from rev3, R5 or R6 text, this annex governs. R5/R6 text binds an agent only through a row of this annex | G15 row 1 (CODE-WINS); PKG §1 root cause; agree |
| ALL | (line format) | JSON line | required | one JSON object per line, UTF-8, no duplicate keys, no NaN or Infinity | a run file need not be canonical. The assembly writes canonical JSON lines (sorted keys, compact separators) | AD:58; G15 row 35 (CODE-WINS); impl (C3): NaN, Infinity or -Infinity in an agent line is a parse failure — `file-reading-records.jsonl` → `R7-E <run>: file-reading-records.jsonl line <n>: NaN or Infinity [PARSE]` (the line is dropped); the verifier's object, register and P1-gap readers report `SCHEMA parse <file>:<n>: NaN or Infinity` |
| ALL | (duplicate keys) | — | — | — | no key may occur twice in one JSON object; there is no last-wins. In an object, register or P1-gap run file the assembly refuses (R4). In `file-reading-records.jsonl` it is a coded R7-E failure of the [PARSE] family (CODE · [PARSE] duplicate key) | AD:59; G15 row 8 (CONTRACT-WINS); assembly agree; impl B3 `00d4e163a`, `6e4ca75ee`: FRR `R7-E <run>: file-reading-records.jsonl line <n>: duplicate key [PARSE]` (the line is dropped); the verifier's object, register and P1-gap readers report `SCHEMA parse <file>:<n>: duplicate key` |
| ALL | (malformed agent JSON) | — | — | — | a line of an agent-written file that is not UTF-8, not JSON, or not a JSON object is a coded failure, never an exception: `file-reading-records.jsonl` → R7-E [PARSE] (CODE · [PARSE]); an object, register or P1-gap run file → the assembly refuses (R4); an assembly file → `SCHEMA parse` | D-10; P-9; impl |
| ALL | (closed schema Σ) | — | — | Σ = the rev3 object record as amended by R7 and by this annex | validation covers required keys, non-null, forbidden and unknown keys, value types, closed enums (every discriminator), cardinality and the uniqueness keys K. An unknown key fails with or without an S-id (T03, T40). An unknown discriminator value is R7-U. An element row marked **closed** admits exactly the keys it lists. An element marked **open** admits further keys, but a further key that carries an S-id is an untyped location → R7-U | AD:59; G15 rows 7a (CONTRACT-WINS), 7b (CODE-WINS); closures impl B3 `00d4e163a`, `6e4ca75ee` as "an unknown key fails" (`… <n> unknown key(s) in a closed element (row 7a)`); the required-key columns of this table are confirmed by the H4 two-way reachability test (group C2; P-18(ii)) |
| ALL | (S-id citation) | — | — | each S-id written individually as `S####` | every cited S-id is in the run's slice or in a witnessed, non-refused read of the batch (AUDIT); every S-id is in 02-FILES (G-01); hold-out ids never occur (QUARANTINE) | AD:60; agree |
| ALL | (S-id ranges) | — | — | — | forbidden anywhere in an object, register or P1-gap record, quotes included: two S-ids joined by a dash, by two or more dots, or by the words to, through, thru, until, till, bis or up to; and "between S#### and S####" or "from S#### to S####", also with an abbreviated second id. Enumerate with ", " or "/". "/", ":" and arrows are not ranges. The text is matched after `\u` decoding [PENDING — proposed for G3], NFKC, removal of format characters and dash folding | AD:60; G15 row 9 (CODE-WINS); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| ALL | (INV-LEX mentions) | — | — | — | an S-id in a META or NONE location is a mention only. It creates no claim, evidence, precedence or lifecycle, and stays subject to G-01, AUDIT, QUARANTINE, S3 and its META row's rule | AD:61; R7 §3.0; agree |
| ALL | (F-ids and FIREWALL-LIMITED) | — | — | — | no F-id (`F####`) in an object record except inside a value at one of the six anchored quote locations whose quote the verifier anchors (OBJ · (anchored quote locations)) (G-01; `G-01 <label>: F-id <F####> outside an anchored quote (row 11b)`). rev3's G-01 rule is unchanged; only its quote exemption is narrowed (stricter; P-19, **PROPOSAL for G3 approval**). No file marked FIREWALL-LIMITED in the 02-FILES discovery rows (their `status`, as `files_meta` reads them) may be cited as evidence | G15 row 39d (CODE-WINS); P-19; impl `b99560f17` |
| ALL | (layer separation) | — | — | — | layer-B/C content never enters a layer-A field [not a verifier predicate — audit criterion (§21)]; no timeline point cites a register record (G-12). The layer-A rows below (OBJ · pointer phrases, register ids, register statement text, research_time) make this checkable | AD:62; G15 rows 10, 11, 11b; impl B4 `00aa3f219`, `b99560f17`; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ, REG, GAP | run_id | str | required | exactly `<B>-R7` (the assembly id) | the dispatched run id never appears here (T123). The dispatched run id is used only for the ledger directory, the reader's `--run`, the READ-LOG, I(run) and the binding line | AD:63; G15 row 1; D-3; agree |
| OBJ, REG, GAP | batch_id | str | required | `<B>` | — | AD:64; agree |
| OBJ, REG, GAP | contract_sha256 | str | required | 64 lower-case hex | copy the value of the slice field `contract_sha256`. It is the manifest entry's `contract_sha256`, which is the rev3 contract's sha256; it is **not** the `contract.sha256` of R7 §2.5 | AD:65; D-4 (EXPOSE, decided); agree |
| OBJ | input_manifest_sha256 | str | required | 64 lower-case hex | copy the value of the slice field `input_manifest_sha256` | AD:70; D-4 (EXPOSE, decided); agree |
| REG, GAP | input_manifest_sha256 | — | — | — | not a key of the register [PENDING — proposed for G3] or P1-gap record. In a P1-gap record it fails the closed key set | AD:71; G15 §4 (no disagreement); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ, REG, GAP | model_id | str | required | exactly the string given on the dispatch prompt's `model_id:` line; it is one of `claude-opus-5-5`, `claude-opus-5-5[1m]` | the assembly refuses an object whose `model_id` differs from the orchestrator's served id (R10). Every record of the run carries the same value [PENDING — proposed for G3] | AD:66; G15 row 6 (EXPOSE); impl: assembly R10 (`R10 L<nn>: the agent object's model_id ≠ --model-id`); prompt lines PL-1, PL-2 (§3.5 prompt pointer lines) B5 `875349e78`; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ, REG, GAP | generation_parameters | str or obj | required | a string, or a JSON object | any other JSON type fails | AD:67; G15 row 34 (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| OBJ | (EMPTY object) | — | EMPTY path only | Annex E (EMPTY-OBJECT v1) | tool-written by the assembly. Agents never write an EMPTY object | AD:68, 69, 170; G15 §4; agree |
| OBJ, REG | (forbidden status keys) | — | — | — | `status`, `STATUS` and `corpus_status` are forbidden keys in object and register records | AD:165, 166; G15 row 7b (CODE-WINS); agree |
| OBJ | (closed top level) | — | — | the rev3 schema-E object keys as amended here | the object's top-level key set is closed. Slice-only names (`best_historical_date_basis`, `mtime_block`, `order_evidence`, `source_meta`, `in_checklist`), `finding`, `topics` and `research_time` are not object keys and fail | AD:160-168; G15 rows 24b (CODE-WINS), 10; agree |
| OBJ | working_label | str | required | the assigned label | each assigned label exactly once (G-02) | AD:75; agree |
| OBJ | tier | enum | required | {U, Z} | copy the slice `tier`. Tier Z: `semantic_status` null, the H-11a note, rule ROW-0 | AD:76; G15 row 24a (CODE-WINS); agree |
| OBJ | tier_causing_pair_ids | [str] | required | pair ids | registry NONE: no S-id may occur | AD:77; agree |
| OBJ | hub | bool | required | true or false | copy the slice `hub` | AD:78; agree |
| OBJ | timeline | [obj] | required | a JSON list; `[]` when no timeline evidence exists [PENDING — proposed for G3] | with no evidence write `timeline: []` [PENDING — proposed for G3]; NOT-EVIDENCED-IN-CAPTURE is then carried by `births` and `current_lifecycle` [PENDING — proposed for G3]. A non-object element fails (T04). The predecessor of a point is the previous list element. Historical order and completeness (one point per stating source) are audited, not checked [not a verifier predicate — audit criterion (§21)] | AD:79, 80; G15 rows 12 (AUTHORING), 38e (CODE-WINS); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | timeline[*] | obj | per point | closed: {source_id, historical_position, date_basis, order, states, change_vs_previous, date_applies_to_file} | uniqueness key `source_id` (T42) | AD:79; G15 row 7a; agree (closed today) |
| OBJ | timeline[*].source_id | str | required, non-null | `S####` | missing or null → R7-U (T01, T02) | AD:81; agree |
| OBJ | timeline[*].historical_position | str | required | free non-empty string [PENDING — proposed for G3] | registry META. Not a precedence input. S-ids allowed (META row exists) | AD:82; G15 row 13a (AUTHORING); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | timeline[*].date_basis | str | required | free non-empty string [PENDING — proposed for G3] | not a precedence input. Registry META (§3.3, v2.9 row): an S-id here is a mention (§3.0) | AD:83; G15 row 13a (AUTHORING); D-11; META row added by v2.9 (A-24); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | timeline[*].order | enum | required | {ORDERED, UNORDERED-BLOCK} | a NOT-CONFIRMED point keeps its order value (null only with a rule-(b) escalation, F1). UNORDERED-BLOCK position is never precedence | AD:84; agree |
| OBJ | timeline[*].states | obj | required | closed: ⊆ {epistemic_class, quote, step} | — | AD:85; G15 row 7a (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| OBJ | timeline[*].states.epistemic_class | enum | required | {SOURCE, INFERENCE} | SOURCE ⇒ a non-empty `quote`; INFERENCE ⇒ a non-empty `step`. The two are not mutually exclusive | AD:86; G15 row 14 (CONTRACT-WINS); domain agree; class ⇒ key impl B2 `fa880d551` (`R7-U <label>: timeline[<i>].states: SOURCE without a non-empty quote (row 14)`; likewise INFERENCE / step) |
| OBJ | timeline[*].states.quote | str | with SOURCE | verbatim source text | registry QUOTE of `timeline[*].source_id`. Anchored by the verifier on the owning reading run's witnessed bytes (§6) | AD:87; G15 row 14; agree |
| OBJ | timeline[*].states.step | str | with INFERENCE | the reasoning step [not a verifier predicate — audit criterion (§21)], written out | registry META (§3.3, v2.9 row) | AD:88; G15 row 14; D-11; META row added by v2.9 (A-24); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | timeline[*].change_vs_previous | enum | required | {FIRST, RESTATES, EXTENDS, NARROWS, CHANGES-DEFINITION, CHANGES-TYPE, CHANGES-TERM, CONTRADICTS, RETRACTS, NOT-COMPARABLE} | FIRST, RESTATES, EXTENDS and NOT-COMPARABLE need no whole file; all others need WHOLE-FILE. CONTRADICTS ⇒ the point is in `contradicted_by` with the predecessor as target; RETRACTS ⇒ the point is in `rejected_by`; with no predecessor → R7-R. Missing → R7-U (T39) | AD:89; agree |
| OBJ | timeline[*].date_applies_to_file | enum or null | required on every point | {CONFIRMED, NOT-CONFIRMED, NOT-ASSESSED} | write NOT-ASSESSED where the question does not arise [not a verifier predicate — audit criterion (§21)]. null only with a rule-(b) escalation whose `field` is `timeline[S####].date_applies_to_file`. This value stays agent-attested: CONFIRMED is a condition of a dated position | AD:90; G15 row 15 (CODE-WINS); PKG H1 agent residual; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | (precedence) | — | — | — | agents declare no precedence. Precedence between timeline points is derived by the verifier from the slice and 02-FILES metadata (R7 §4.2) | AD:91; D-5 (decided); impl B2 `fa880d551` (computed per §4.2; reported under `derived_positions.<label>.timeline`) |
| OBJ | (declared stage values) | — | — | — | agents declare no stage value. Stage values are tool-written (R7-PROVENANCE) | AD:92; G15 row 16 (CODE-WINS); agree |
| OBJ | timeline_summary | obj | required | closed: exactly {first_lexical, first_conceptual, first_formal, first_operational, first_governance, later_support, later_refinement, contradicted_by, rejected_by, current_lifecycle} | all ten keys are present | AD:93; G15 row 17 (CONTRACT-WINS); impl B2 `fa880d551` (`R7-U <label>: timeline_summary: missing keys [...] (exactly the ten keys, row 17)`) |
| OBJ | timeline_summary.first_<kind> | str | required | as `births.<kind>` | copy `births.<kind>`; compared on its S-id set | AD:94; G15 row 18 (CODE-WINS); agree |
| OBJ | timeline_summary.later_support | [str] | required | JSON list of unique `S####` strings | each element is a `timeline[*].source_id` of this object whose point is RESTATES. The list is a **candidate** list: an entry without verifier-derived ESTABLISHED precedence over the object's earliest dated point is filtered out and reported under `derived_positions.<label>.later_dropped`, never a failure (R7 §4.1.5). The effective list is the candidates minus the dropped entries; a downstream reader (audit, §21) subtracts them (P-14) [not a verifier predicate — audit criterion (§21)] | AD:95; G15 row 18 (CODE-WINS); D-5; OPEN-3 decided (G-LOG-0110 H1); P-14; membership agree; filtering impl B2 `fa880d551`; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | timeline_summary.later_refinement | [str] | required | JSON list of unique `S####` strings | each element is a `timeline[*].source_id` of this object whose point is EXTENDS, NARROWS or CHANGES-*. Candidates, filtered and reported as for later_support | AD:96; G15 row 18 (CODE-WINS); D-5; P-14; membership agree; filtering impl B2 `fa880d551` |
| OBJ | timeline_summary.rejected_by | [str] | required | JSON list of unique `S####` strings | each element is a `timeline[*].source_id` of this object. Each element's source has reading state WHOLE-FILE with complete witnessed coverage (a direct check, else R7-E) | AD:97; G15 rows 18 (CODE-WINS), 19 (CONTRACT-WINS); format agree; direct check impl B2 `fa880d551` (`R7-E <label>: rejected_by member <S> lacks WHOLE-FILE with complete witnessed coverage (row 19, INV R-2)`) |
| OBJ | timeline_summary.contradicted_by | [obj] | required | elements closed: {source_id, contradicts} | `source_id` and `contradicts` are two distinct timeline points of this object. Needs a CONTRADICTION fact (`contradicts_source` = the target) and WHOLE-FILE. Uniqueness on (source_id, contradicts) | AD:98; agree (closed today) |
| OBJ | timeline_summary.current_lifecycle | str | required | free string [PENDING — proposed for G3] | the substring `SUPERSEDED` appears iff `superseded_by_sources` is non-empty | AD:99; G15 row 21 (AUTHORING); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | superseded_by_sources | [obj] | required | elements {source_id, position?}: `source_id` an S-id; an agent-written `position` is optional and ignored (never compared); no other key | EVIDENTIARY LIFECYCLE, WHOLE-FILE (a LIFECYCLE fact with `lifecycle` = `SUPERSEDED`). Agents need write no `position`: the verifier derives the A.10 file-level position (ISO `YYYY-MM-DD` or `UNDATED`) and reports it under `derived_positions.<label>.superseded_by_sources` | AD:100, 101; G15 row 22 (CONTRACT-WINS); D-5; P-18(i) (row 7a does not list this element); OPEN-4 decided (the report key); impl B2 `fa880d551` (`R7-U <label>: superseded_by_sources[<j>] must be {source_id: S-id} (an agent position is optional and ignored, D-5)`) |
| OBJ | semantic_status | enum or null | required | {null, CONTESTED, HOMONYM-SPLIT, `RECONCILED(<relationship>/<basis>, type <tc>)[; …]`, IDENTITY-UNWITNESSED} | Tier Z: null. ROW-0 (Tier U), ROW-3 and ROW-4: the value and note are copied from the slice `semantic_status_mechanical` [PENDING — proposed for G3] (the ROW-3 and ROW-4 note; the ROW-0 note is checked). ROW-1 and ROW-2 need d4 or d5 evidence | AD:102; G15 row 24a (CODE-WINS); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | semantic_status_rule | enum | required | {ROW-0, ROW-1, ROW-2, ROW-3, ROW-4} | — | AD:103; agree |
| OBJ | semantic_status_note | str | Tier Z, ROW-0/3/4 | Tier Z: `NO-PAIR-EVIDENCE — out of domain (H-11a option iii)`; ROW-0/3/4: copied from the slice [PENDING — proposed for G3] (the ROW-3 and ROW-4 note; the ROW-0 note is checked) | registry META | AD:104; G15 row 24a; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | (CONTESTED via D4) | — | — | — | if `semantic_status` is CONTESTED with ROW-1, every `timeline_summary.contradicted_by[*].source_id` has a `semantic_evidence.d4` entry, and the d4 sources are PRIMARY per the slice `source_meta` (G-08) [PENDING — proposed for G3] | AD:98; G15 rows 20 (CONTRACT-WINS), 39b; "every" impl B2 `fa880d551` (`R7-R <label>: CONTESTED (ROW-1, D4): contradicted_by source <S> has no semantic_evidence.d4 entry (every relation, INV R-3)`); G-08 agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | semantic_evidence | obj | required | {d4: [...], d5: [...]} | d4 entries are EVIDENTIARY CONTRADICTION, whole; d5 entries are EVIDENTIARY TWO-CONCEPT, whole | AD:105; agree |
| OBJ | semantic_evidence.d4[*], semantic_evidence.d5[*] | obj | per entry | closed: {source_id, quote} | `quote` is QUOTE of the entry's `source_id`, anchored by the verifier | AD:105; G15 rows 7a (CONTRACT-WINS), 25; impl B3 `00d4e163a`, `6e4ca75ee` |
| OBJ | pair_breakdown | obj | required | map "relationship\|basis" → count | equals the consumed pairs exactly (G-05); empty for Tier Z; registry NONE | AD:106; agree |
| OBJ | type_status | enum or null | required | {CLOSED, INCOMPLETE, UNTYPED, null} | null only with an escalation for it; CLOSED needs a cited row with a complete type signature [PENDING — proposed for G3] (presence: a `status_basis.type_status` entry with non-empty `sources`) [not a verifier predicate — audit criterion (§21)] (adequacy: that the cited row gives a complete type signature) | AD:107; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | mathematical_status | enum or null | required | {CONSISTENT, INCONSISTENT, UNDER-SPECIFIED, UNDECIDABLE-FROM-CORPUS, NOT-APPLICABLE, null} | null only with an escalation; NOT-APPLICABLE only with a reason [PENDING — proposed for G3] (presence: a `status_basis.mathematical_status` entry with a non-empty `rule_or_reasoning`) [not a verifier predicate — audit criterion (§21)] (adequacy of the reason); INCONSISTENT needs two quoted statements [PENDING — proposed for G3] (presence: at least two quoted statements (two `sources` of `status_basis.mathematical_status`)) [not a verifier predicate — audit criterion (§21)] (adequacy: that the two statements are verbatim and contradict each other) | AD:108; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | primary_layer | enum | required | {FOUNDATIONAL, DERIVED, OPERATIONAL, META-THEORETICAL, LAYER-UNRESOLVED} | — | AD:109; agree |
| OBJ | secondary_roles | [enum] | required | {FOUNDATIONAL, DERIVED, OPERATIONAL, META-THEORETICAL} | — | AD:110; agree |
| OBJ | escalations[*] | obj | per entry | closed: {field, reason, detail, hub_record?} | hub: one LOAD entry per hit-bearing absence dimension [PENDING — proposed for G3] (at most one per dimension; at least one is checked). A null field needs a SCHEMA-LIMITATION escalation and a SCHEMA-LIMITATION register record | AD:111; agree (closed today); partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | escalations[*].field | str | required | hub LOAD: `absences.<dimension>`. If it carries an S-id: exactly `timeline[S####].<order or date_applies_to_file or change_vs_previous>` with the S-id among this object's timeline source_ids | META; never a source reference; otherwise R7-U (T103, T104) | AD:112; agree |
| OBJ | escalations[*].reason | enum | required | {LOAD, SCHEMA-LIMITATION, TIMESTAMP-ANOMALY, G-08, CENSUS-READING-DISAGREEMENT, CONTRACT-DEVIATION, OTHER} | — | AD:113; agree |
| OBJ | escalations[*].detail | str | required | text [PENDING — proposed for G3] | META. A CONTRACT-DEVIATION detail names the unread file's S-id and the reason [not a verifier predicate — audit criterion (§21)]. On S1 NO: reason OTHER, detail `VERDICT-EVIDENCE-CONFLICT: <pair_id>` | AD:114; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | escalations[*].hub_record | obj or str | hub LOAD entries | the slice `hub_record`, as an object or as its JSON string | equals the slice line | AD:115; G15 row 24a (CODE-WINS); agree |
| OBJ | births | obj | required | keys {lexical, conceptual, formal, operational, governance} | — | AD:116; agree |
| OBJ | births.<kind> | str | required | {`ESTABLISHED-<KIND>-BIRTH[S####]`, `MOVED[S####, quote]`, `UNORDERED-BLOCK[BULK-nn]`, `BIRTH-UNRESOLVED-MTIME-ONLY[S####]`, `ESCALATED[TIMESTAMP-ANOMALY: reason]`, `ESCALATED[G-08: sole basis S#### is SECONDARY-SYNTHESIS, PROVENANCE-UNRESOLVED or UNKNOWN]`, `NOT-EVIDENCED-IN-CAPTURE`} | **birth basis** = the first bracketed S-id of an ESTABLISHED, MOVED or BIRTH-UNRESOLVED-MTIME-ONLY value. A BIRTH claim exists only for the birth basis (whole-file unless BIRTH-UNRESOLVED-*). S2 applies to the birth basis and to the S-id named by an `ESCALATED[G-08: …]` value: it must be a row source of the label. ESTABLISHED needs a CONFIRMED timeline point; the basis is PRIMARY per the slice `source_meta` (G-08). BIRTH-UNRESOLVED-MTIME-ONLY uses the slice `source_meta` values. Other S-ids in the value (a MOVED quote, a TIMESTAMP-ANOMALY reason) create no claim and stay subject to AUDIT, G-01, QUARANTINE, S3 ranges and this row's typing | AD:117; G15 rows 23 (CONTRACT-WINS), 39b, 24b; D-11 (decided); claim and S2 scope impl B1 `6f3d1aa03`, `024435957` (S2 and the births whole-file rule gated to R7); G-08 agree |
| OBJ | absences.<dim> | obj | one per dimension | closed: {resolution, negative_label, population_basis, supplied_by, reason, relative_timing?} | — | AD:119; agree (closed today) |
| OBJ | absences.<dim>.resolution | enum | required | {FOUND, GENUINELY-UNDEFINED-AFTER-CENSUS, FIREWALL-BLOCKED, ESCALATED} | the value is `GENUINELY-UNDEFINED-AFTER-CENSUS`; the registry's `GENUINELY-UNDEFINED` names the prefix class. Hub hit-bearing dimension → ESCALATED | AD:120; G15 row 2 (CODE-WINS); agree |
| OBJ | (GENUINELY-UNDEFINED census) | — | — | — | GENUINELY-UNDEFINED-AFTER-CENSUS requires a complete census, which means all three of: (1) every file of the label's reading runs is WHOLE-FILE, except a conforming FALSE-HIT decided file; (2) no witnessed ABSENCE fact with `finding` DEFINES exists for the dimension; (3) every stage-2 value of the dimension is FALSE-HIT or UNSUPPLIED-DIMENSION, with dispositions present | AD:119; G15 row 26 (CODE-WINS); agree |
| OBJ | absences.<dim>.negative_label | str | required | {NEGATIVE-CENSUS, NEGATIVE-BOUNDED} | copy the slice DIMENSION search-record value. NEGATIVE-CENSUS only when there is no hit at all | AD:121; G15 row 24a (CODE-WINS); agree |
| OBJ | absences.<dim>.population_basis | str | required | `DISCOVERY-POPULATION (HS-3d32dd44d162)` | — | AD:122; agree |
| OBJ | absences.<dim>.supplied_by | obj or null | required | null unless `resolution` = FOUND [PENDING — proposed for G3]; then closed {source_id, anchor, quote} | FOUND needs: a FOUND stage-2 hit disposition for that source, a whole-file reader read of it at step 1 or 7, and a PRIMARY source per the slice `source_meta` (G-08). EVIDENTIARY ABSENCE, whole | AD:123; G15 rows 25 (CODE-WINS), 7a, 39b; null rule and FOUND conditions agree; closure impl B3 `00d4e163a`, `6e4ca75ee`; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | absences.<dim>.supplied_by.anchor | str | with supplied_by | free non-empty string [PENDING — proposed for G3] naming a heading or §-anchor [not a verifier predicate — audit criterion (§21)] | line numbers are never anchors (rev3) [PENDING — proposed for G3]. Checked for presence only. Registry META (§3.3, v2.9 row) | AD:124; G15 row 13b (AUTHORING); D-11; presence agree; META row added by v2.9 (A-24); partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | absences.<dim>.supplied_by.quote | str | with supplied_by | verbatim | QUOTE of `supplied_by.source_id`; anchored | AD:125; agree |
| OBJ | absences.<dim>.reason | str | required | justification [not a verifier predicate — audit criterion (§21)] text [PENDING — proposed for G3] | META; no claim, no anchor | AD:126; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | absences.<dim>.relative_timing | enum | optional | {LATER-THAN-FIRST-APPEARANCE} [PENDING — proposed for G3] | Track-B rule (rev3 §14.5): when the object's earliest evidence is Track A, a FOUND resting solely on a Track-B source needs this value | AD:127; G15 row 39c (CODE-WINS); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | (Track-B rules, rev3 §14.5) | — | — | — | when the object's earliest evidence is Track A (slice `d23_track`), no birth, FOUND (without `relative_timing`), dependency edge, `status_basis` entry or CONTESTED status rests solely on Track-B sources (D-23) | G15 row 39c (CODE-WINS); agree |
| OBJ | stage2_dispositions | [obj] | required | a list; hub: empty | one entry per distinct stage-1 hit key. Decided binary files: at least one disposition if the file is a stage-2 hit file | AD:128; agree |
| OBJ | stage2_dispositions[*] | obj | per entry | closed: {source_id, hit_kind, hit_key, term_index, method, by_dimension, reason} | no `offsets` key: STAGE-2A-2B is not admissible under R7 | AD:128, 134; D-12 (decided); key set agree. **PENDING:** the verifier's disposition check still tolerates an `offsets` key and its method enum still lists STAGE-2A-2B (code shared with revisions ≤ 6). In effect a STAGE-2A-2B disposition cannot pass under R7: no Stage-2A scan is a permitted call (W8), so it has no scanner log entry (`G-04 <label>: STAGE-2A-2B without a scanner log entry …`). The enum-level removal is not built |
| OBJ | stage2_dispositions[*].source_id | str | required | `S####` | — | AD:135; agree |
| OBJ | stage2_dispositions[*].hit_kind | enum | required | {raw, ledger} | — | AD:129; agree |
| OBJ | stage2_dispositions[*].hit_key | int or str | required | copied from the slice LABEL-HITS entry with the same JSON type: raw → the integer character offset; ledger → the anchor value unchanged | each (source_id, hit_kind, hit_key, term_index) matches exactly one slice LABEL-HITS pair. A ledger `hit_key` byte-equal to a stage-1 ledger key of the same source in the label's own slice is exempt from typing; any other `hit_key` that carries an S-id is an untyped location → R7-U | AD:130; G15 row 27 (CODE-WINS); D-9 (decided); impl |
| OBJ | stage2_dispositions[*].term_index | int | required | copied from the slice LABEL-HITS entry | — | AD:131; G15 row 27 (CODE-WINS); agree |
| OBJ | stage2_dispositions[*].method | enum | required | {WHOLE-FILE, BINARY-DECIDED, NOT-CONSUMED-ESCALATED} | WHOLE-FILE, or any non-ESCALATED dimension value, needs every page of the file witnessed. Otherwise use NOT-CONSUMED-ESCALATED: every dimension ESCALATED plus a CONTRACT-DEVIATION escalation naming the file. BINARY-DECIDED only for a FALSE-HIT decided file (R7 §6.1) | AD:132; D-12 (decided); G15 row 27; WHOLE-FILE, BINARY-DECIDED and NOT-CONSUMED-ESCALATED agree; **PENDING:** STAGE-2A-2B is still in the enum (see stage2_dispositions[*]) |
| OBJ | stage2_dispositions[*].by_dimension.<dimension> | enum | every DIMENSION of the label | {FOUND, FALSE-HIT, UNSUPPLIED-DIMENSION, ESCALATED} | BINARY-DECIDED: all FALSE-HIT [PENDING — proposed for G3]; NOT-CONSUMED-ESCALATED: all ESCALATED | AD:133; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | stage2_dispositions[*].reason | str | required | justification [not a verifier predicate — audit criterion (§21)] text [PENDING — proposed for G3] | META | AD:136; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | (stage-2 hit file read) | — | — | — | a stage-2 hit file must be read (at least one page at step 1 or 7), unless it is a conforming decided file (G-04) | G15 row 27 (CODE-WINS); agree |
| OBJ | census_reading_disagreements[*] | obj | per entry | closed: {dimension, source_id, anchor, quote, stage1_terms} | EVIDENTIARY CENSUS, whole; the dimension resolves ESCALATED, never FOUND | AD:137; G15 row 7a (CONTRACT-WINS); closure impl B3 `00d4e163a`, `6e4ca75ee` |
| OBJ | census_reading_disagreements[*].anchor | str | required | free non-empty string naming a heading or §-anchor [not a verifier predicate — audit criterion (§21)]; never a line number [PENDING — proposed for G3] | not checked beyond presence. Registry META (§3.3, v2.9 row) | AD:138; G15 row 13b (AUTHORING); D-11; META row added by v2.9 (A-24); impl (C3): presence as a non-empty string, `census_reading_disagreements[<j>].anchor is not a non-empty string (row 13b)`; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | census_reading_disagreements[*].stage1_terms | [str] | required | the stage-1 term strings, as in the slice LABEL-HITS `terms` | not checked. Registry META (§3.3, v2.9 row `census_reading_disagreements[*].stage1_terms[*]`) | AD:139; G15 row 13c (AUTHORING); D-11; META row added by v2.9 (A-24); doc |
| OBJ | census_reading_disagreements[*].quote | str | required | verbatim | QUOTE of the entry's `source_id`; anchored | AD:140; agree |
| OBJ | dependency_edges[*] | obj | per edge | closed: {target_label, kind, source_id, quote} | only with a source row that states the dependency [not a verifier predicate — audit criterion (§21)]. EVIDENTIARY DEPENDENCY, not whole. Agents write no `edge_class`: the verifier derives it from the edge's own quote and source (R2 needs a quote; R1 needs a plan row source) | AD:141, 143; G15 row 7a (CONTRACT-WINS); D-6 (decided); derived class impl B2 `fa880d551` (`R7-R <label>: edge to <target>: derived R1-STRUCTURAL (no quote with a source_id) not grounded in a row source [D-6]`); closure and quote type impl B3 `00d4e163a`, `6e4ca75ee` (a stray `edge_class` is an unknown key); partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | dependency_edges[*].kind | enum | required | {DEFINITIONAL, DERIVATIONAL, USAGE, EXPLANATORY, VALIDATION, GOVERNANCE} | — | AD:142; agree |
| OBJ | dependency_edges[*].quote | str | required | verbatim | QUOTE of the edge's `source_id`; anchored | AD:141; agree |
| OBJ | status_basis | obj | required | {<status field>: entry} [PENDING — proposed for G3] | no entry is required. Each entry present has a non-empty `anti_projection` | AD:144, 145; G15 row 28 (AUTHORING); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | status_basis.<field> | obj | per entry | closed: {sources, rule_or_reasoning, epistemic_class, what_says_this, what_would_make_this_wrong, anti_projection} | — | AD:144; G15 row 7a (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| OBJ | status_basis.<field>.sources | [str] | required | `S####` [PENDING — proposed for G3] | META. Every S-id is the source of a claim of this object (definition: OBJ · (verified cited sources)) | AD:146; G15 row 30b (CODE-WINS); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | status_basis.<field>.rule_or_reasoning, .what_says_this, .what_would_make_this_wrong | str | required | strings | any other JSON type fails, with or without an S-id. META | AD:147, 149, 150; G15 row 30a (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| OBJ | status_basis.<field>.epistemic_class | enum | required | {SOURCE, INFERENCE, VERIFIED} | SOURCE or INFERENCE. VERIFIED only on entries for the slice-copied mechanical fields `tier`, `pair_breakdown`, `hub` and a ROW-0/3/4 `semantic_status`. Everything else fails | AD:148; G15 row 31a (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| OBJ | status_basis.<field>.anti_projection | str | required | non-empty string [PENDING — proposed for G3] answering the rev3 §14.4 question [not a verifier predicate — audit criterion (§21)] ("Would this status be the same if only sources up to the cited early source existed?") | G-08: present | AD:151; G15 row 28 (AUTHORING); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | (verified cited sources) | — | — | — | the sources of the verifier-enumerated claims of this object: timeline points, birth bases, `contradicted_by` and `superseded_by_sources` sources, a FOUND `supplied_by` or stage-2 FOUND source, edge sources, d4/d5 entries and census entries | G15 row 30b (CODE-WINS); D-11; agree |
| OBJ | track_composition | obj | required | keys ⊆ {TRACK-A-PHASE-MEASURE, TRACK-A-VERIFICATION-CLUSTER-UNCONFIRMED, TRACK-B-GAP-DISCOVERY, UNCLASSIFIED}; values non-negative integers | registry NONE | AD:152; G15 row 31d (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| OBJ | hindsight_dependency | [str] | required (may be empty) | `S####` [PENDING — proposed for G3] | META. Every S-id is a verified cited source (OBJ · (verified cited sources)) | AD:153; G15 row 30b (CODE-WINS); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| OBJ | proposed_by | str | required | `AI-AGENT` | one object-level key. It satisfies rev3 §16.5 and §18 for every AI-derived field of the record | AD:154; G15 row 3 (CODE-WINS); agree |
| OBJ | evidence_presentation | str | required | `V1-PLUS-ROWS` | — | AD:155; agree |
| OBJ | record_status | enum | required | {PROPOSED} | G-11 | AD:156; agree |
| OBJ, REG | author_role | str | required | exactly `AI-AGENT` | — | AD:157, 190; G15 row 34 (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee`. Scope (P-17): this row governs agent-authored records; the tool-written Annex E EMPTY object keeps its frozen `author_role` (EMPTY-OBJECT v1), and the verifier fails that role on a label whose plan path is not EMPTY |
| OBJ | analysis_date | str | required | `YYYY-MM-DD` (full match) | — | AD:158; G15 row 34 (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| OBJ | checklist_examined | [int] | only if the slice has `in_checklist: true` | §9C question numbers 1–23 | all 23 questions | AD:159; agree |
| OBJ | (layer-A pointer phrases) | — | — | case-insensitive, whitespace-normalized: "see register", "see the register", "research register", "research-register", "register record", "register id", "register entry", "rs_id", "rs-id", "rs id", "rsid", "cf register", "cf. register", "cf the register", "cf. the register", and "register" followed by OBSERVATION, GAP, HYPOTHESIS, STRUCTURE-CANDIDATE, SCHEMA-LIMITATION, METHODOLOGICAL-DEFICIENCY or SUGGESTION-<word> | forbidden in an object record, except inside a value at one of the six anchored quote locations (OBJ · (anchored quote locations)) whose quote the verifier anchors. G-12 and S3 use this one list. A `quote` key anywhere else is scanned | AD:62; G15 rows 10 (CODE-WINS), 11 (CONTRACT-WINS), 11b (CONTRACT-WINS); one list and restricted strip impl B4 `00aa3f219`, `b99560f17` (format characters are matched both deleted and as a space). Not matched (P-21, open for G3): homoglyphs and U+2011 |
| OBJ | (anchored quote locations) | — | — | `timeline[*].states.quote`; `absences.<dim>.supplied_by.quote` with resolution FOUND; `dependency_edges[*].quote`; `semantic_evidence.d4[*].quote`; `semantic_evidence.d5[*].quote`; `census_reading_disagreements[*].quote` | only these six are exempt from the pointer-phrase and register-statement tests, and only where the verifier's anchoring accepts the quote. S-id ranges, quarantine and register ids are checked on the full text | G15 rows 11, 11b (CONTRACT-WINS); impl B4 `00aa3f219`, `b99560f17`; with no witness see OBJ · (anchoring undetermined) |
| OBJ | (anchoring undetermined) | — | — | — | with no witness archive (W = U) the verifier cannot anchor a quote. Layer-A findings that depend on anchoring — the S3 and G-12 pointer phrases, the G-12 register statement text and the G-01 F-ids — that are found only inside one of the six anchored quote locations are then notes `UNDETERMINED (no witness): <failure string>`: the predicate is U, never F. Register ids, S-id ranges and quarantine are checked on the full text and stay F. With the witness present the six locations are exempt only where the anchoring accepts the quote | P-20; impl `b99560f17` |
| OBJ | (register ids in layer A) | — | — | `<B>-R7:<B>:<n>`, `<B>:<n>` and `<B>#<n>` | forbidden anywhere in an object record, quotes included | G15 row 10 (CODE-WINS); `<B>#<n>` in G-12 impl B4 `00aa3f219`, `b99560f17` |
| OBJ | (register statement text) | — | — | — | the whitespace-normalized `statement` of a register record of the batch that has at least 40 characters must not occur inside an object string value outside the six anchored quote locations | G15 rows 10, 11b; restricted strip impl B4 `00aa3f219`, `b99560f17` |
| OBJ | (OMQ-14 row sources) | — | — | — | a source whose slice rows are typed CONTRADICTION, CORRECTION or RETRACTION is read whole, or named in a CONTRACT-DEVIATION escalation (READ-COVERAGE) | G15 row 39b (CODE-WINS); agree |
| OBJ | (unread required file) | — | — | — | a non-WHOLE-FILE required file needs a CONTRACT-DEVIATION escalation naming it | R7 §6; G15 §3 R-13; agree |
| OBJ | (§11.2 minimum evidence) | — | — | — | an audit criterion (rev3 §21); descriptive, not checked | AD:107-108; G15 row 38c (CODE-WINS); doc |
| OBJ | (end(p), UNORDERED marking) | — | — | — | descriptive, not checked. Agents compute no end(p) | AD:100; G15 row 38d (DROP); doc |
| REG | (record top level) | obj | — | **open** | the register record is open: keys beyond the rows below are free, including S-id-bearing ones (rev3 §13.4, §13.5, §13.7, §13.8 content keys, e.g. the §13.4 "where the gap becomes visible" content); only the seven profile keys are required (REG · (profile keys)); `status`, `STATUS` and `corpus_status` are forbidden (OBJ, REG · (forbidden status keys)). Re-decided once the content keys are named (row 29) | AD:197; G15 rows 29 (AUTHORING), 7b (CODE-WINS), as adopted (G-LOG-0111); agree |
| REG | rs_id | str | required | `<B>-R7:<B>:<n>`, n = 1000·L + k (L = the label's 1-based manifest position, k = 1…999 = the record's position among the run's register records [PENDING — proposed for G3]) | an n outside the label's range: the assembly refuses (R11) | AD:171; G15 row 1; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| REG | working_label | str | required | the run owner's label | another label: the assembly refuses (T128) | AD:173; agree |
| REG | kind | enum | required | {OBSERVATION, GAP, SUGGESTION-RESEARCH, SUGGESTION-METHOD, HYPOTHESIS, STRUCTURE-CANDIDATE, SCHEMA-LIMITATION, METHODOLOGICAL-DEFICIENCY} | — | AD:174; agree |
| REG | topics | [str] | required (one or more) | each ∈ {CONTRADICTION, AMBIGUITY, HIDDEN-DISTINCTION, POSSIBLE-DUPLICATE, TERMINOLOGY-INSTABILITY, TYPE-DRIFT, INVARIANT-CANDIDATE, TRANSITION-RULE-CANDIDATE, MATHEMATICAL-STRUCTURE, MEASUREMENT-PROBLEM, COUNTEREXAMPLE, ONTOLOGY-GAP, UNRESOLVED-RELATIONSHIP, IMPORTANT-ABSENCE, HINDSIGHT-RISK, CROSS-TRACK, VERDICT-EVIDENCE-CONFLICT} or matches `PROPOSED:<NAME>` | a PROPOSED topic needs a definition in `proposed_topic_definitions` (G-12) | AD:175; G15 row 32a (CONTRACT-WINS); closure impl B3 `00d4e163a`, `6e4ca75ee`: `PROPOSED:` followed by one or more non-space characters. **PENDING (P-18(iv)):** an empty `topics` list is not failed ("one or more" is not checked) |
| REG | lens | enum | required | {MATHEMATICAL, STATISTICAL, DDD, LOGIC, EPISTEMIC, CHRONOLOGICAL, MIXED} | — | AD:177; agree |
| REG | scale | enum | required | {OBJECT} | — | AD:178; agree |
| REG | statement | str | required | text | — | AD:179; agree |
| REG | epistemic_class | enum | required | {RESEARCH-OBSERVATION, DOMAIN-INTERPRETATION, EXTERNAL-THEORY-COMPARISON, RESEARCH-SUGGESTION, HYPOTHESIS, THEORY-CANDIDATE} | — | AD:180; G15 row 31b (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| REG | output_layer | enum | required | {B, C} | determined by `kind` (rev3 §13.2) | AD:181; agree |
| REG | supporting_evidence[*] | obj | required | closed: ⊆ {source_id, anchor, quote, evidence_kind}, with `source_id` and at least one of `anchor`, `quote` | — | AD:182; G15 rows 7a, 32d (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| REG | supporting_evidence[*].evidence_kind | enum | required | {CORPUS, EXTERNAL-THEORY} | EXTERNAL-THEORY never sets a corpus STATUS [not a verifier predicate — audit criterion (§21)] | AD:183; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| REG | supporting_evidence[*].anchor | str | optional | free non-empty string [PENDING — proposed for G3] naming a heading or §-anchor [not a verifier predicate — audit criterion (§21)]; never a line number [PENDING — proposed for G3] | not checked beyond presence | G15 row 13b (AUTHORING); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| REG | historical_anchor[*] | obj | required (non-empty) | closed: {source_id, historical_position, date_basis} | kept separate from `research_time` (G-12) [not a verifier predicate — audit criterion (§21)] | AD:184; G15 row 7a (CONTRACT-WINS); closure impl B3 `00d4e163a`, `6e4ca75ee`; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| REG | historical_anchor[*].historical_position, historical_anchor[*].date_basis | str | required | free non-empty strings | not precedence inputs | G15 row 13a (AUTHORING); impl (C3): `historical_anchor[<j>].<key> is not a non-empty string (row 13a)` |
| REG | research_time | str | required | an ISO-8601 datetime (UTC) | never backdated; never used for ordering | AD:185; G15 row 34 (CONTRACT-WINS); parse impl B3 `00d4e163a`, `6e4ca75ee` (an ISO-8601 date-time as `datetime.fromisoformat` reads it). **PENDING:** the UTC requirement is not checked |
| REG | origin | str | required | `P3B` | — | AD:186; agree |
| REG | related_labels | [str] | required | labels [PENDING — proposed for G3] | — | AD:187; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| REG | derived_from_records | [str] | required | each element matches the batch `rs_id` grammar `<B>-R7:<B>:<n>` | — | AD:188; G15 row 32e (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| REG | lifecycle_stage | enum | required | {OBSERVED, ANALYSED, HYPOTHESIS-STATED, TEST-DEFINED} | HYPOTHESIS and STRUCTURE-CANDIDATE reach at least TEST-DEFINED | AD:189; agree |
| REG | gap_status | enum | kind GAP only | {NOT-FOUND-IN-CAPTURE, NOT-FOUND-BOUNDED, NOT-FOUND-AFTER-CENSUS, NOT-FOUND-LOAD-ESCALATED} | hub hit-bearing dimension: NOT-FOUND-LOAD-ESCALATED | AD:191; agree |
| REG | proposed_topic_definitions | obj | only with a PROPOSED topic | {`PROPOSED:<topic>` [PENDING — proposed for G3]: definition} | — | AD:192; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| REG | test_plan_sha256 | — | — | — | not an agent key; an agent-written value is ignored. For a HYPOTHESIS or STRUCTURE-CANDIDATE record at TEST-DEFINED the verifier hashes the canonical JSON of the record's rev3 §13.10a test-plan fields `statement`, `claim_type`, `competing_hypotheses`, `contradicting_evidence`, `falsification_condition`, `temporal_scope`, plus `discriminating_evidence` and `counterexample_search` when present, and reports it under the report key `test_plan_sha256`. A missing plan field is `G-09 <rs_id>: TEST-DEFINED without the §13.10a test-plan fields [...]`. Disclosed: a post-run hash attests consistency, not pre-registration order | AD:193; D-7 (decided); OPEN-5 decided; impl B1 `6f3d1aa03`, `024435957`. **PENDING (P-12):** rev3 §13.10a names no field for the structural "X as a mechanical definition", so X is hashed only if it sits inside a hashed field; naming the field is a PROPOSAL for G3. P-13: the agent-facing schema string of `p3b_s5_prepare` still lists `test_plan_sha256 (if TEST-DEFINED)`; it is not edited (it may feed frozen slices); under v2.9 that key is not an agent field |
| REG | (profile keys) | — | HYPOTHESIS, STRUCTURE-CANDIDATE | exactly these 7 are required: falsification_condition, validation_question, competing_hypotheses, contradicting_evidence, temporal_scope, claim_type, evidence_level | further keys are free | AD:194; G15 row 29 (AUTHORING); agree |
| REG | claim_type | enum | profile | {EMPIRICAL-GENERALIZATION, HISTORICAL, DEFINITIONAL, STRUCTURAL, EXPLANATORY} | — | AD:194; G15 row 32b (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| REG | temporal_scope, evidence_level | — | profile | present | descriptive, not checked: the "computed per A.10" obligation is dropped | AD:194; G15 row 33 (DROP); doc |
| REG | external_correspondence | enum | external comparison records | {CORRESPONDS, CORRESPONDS-PARTIALLY, DOES-NOT-CORRESPOND, NOT-DETERMINED} | never changes the corpus-evidence status | AD:198; G15 row 32b (CONTRACT-WINS); enum impl B3 `00d4e163a`, `6e4ca75ee`, checked where present. **PENDING (P-18(iii)):** its required-ness on external comparison records is not checked |
| REG | relation_source, §13.11 property statuses | — | STRUCTURE-CANDIDATE | rev3 §13.11 forms | descriptive, not checked, until the content key names are fixed | AD:195; G15 rows 32b, 29; doc |
| REG | execution_impact | enum | SUGGESTION-* and METHODOLOGICAL-DEFICIENCY | SUGGESTION-*: {NONE, DEFER-TO-P4+, AFFECTS-METHOD}; METHODOLOGICAL-DEFICIENCY: {NONE, AFFECTS-CURRENT-BATCH, AFFECTS-METHOD} | required for these kinds, in its per-kind enum | AD:196; G15 row 32c (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` |
| REG | (VERDICT-EVIDENCE-CONFLICT record) | — | on each S1 NO | topic VERDICT-EVIDENCE-CONFLICT with the exact pair token | S1 | AD:199; agree |
| REG | (SCHEMA-LIMITATION record) | — | for each field the closed values cannot represent | kind SCHEMA-LIMITATION | paired with a null [PENDING — proposed for G3] and a SCHEMA-LIMITATION escalation [PENDING — proposed for G3] | AD:200; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| GAP | (file name) | — | — | the run writes `p1-gap.jsonl`; the assembly writes `p1-gap-capture.jsonl` from it | a run-directory `p1-gap-capture.jsonl` is ignored | AD:201; G15 row 1 (CODE-WINS); agree |
| GAP | (record) | obj | — | closed: exactly {run_id, batch_id, contract_sha256, model_id, generation_parameters, gap_id, working_label, source_id, anchor, quote, what_p1_missed, dimension, found_via} | — | AD:201-210; G15 §4; agree (closed today) |
| GAP | gap_id | str | required | `<B>-R7:<B>:G<n>`, n = 1000·L + k | an n outside the label's range: the assembly refuses | AD:202; G15 row 1; agree |
| GAP | working_label | str | required | the run owner's label | another label: the assembly refuses | AD:204; agree |
| GAP | source_id | str | required | `S####` | — | AD:205; impl (C3): `R7-U <label>: P1-gap <gap_id>: source_id is not an S-id (§3.5 GAP · source_id)` |
| GAP | anchor | str | required | free non-empty string [PENDING — proposed for G3] naming a heading or §-anchor [not a verifier predicate — audit criterion (§21)]; never a line number [PENDING — proposed for G3] | not checked beyond presence | AD:206; G15 row 13b (AUTHORING); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| GAP | quote, what_p1_missed | str | required | text [PENDING — proposed for G3] | — | AD:207, 208; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| GAP | dimension | str or null | required | a DIMENSION of the label, or null | — | AD:209; impl (C3): the label's DIMENSIONs are the DIMENSION search records of its slice (as G-04 reads them); `R7-U <label>: P1-gap <gap_id>: dimension is neither null nor a DIMENSION of the label (§3.5 GAP · dimension)` |
| GAP | found_via | enum | required | {STAGE-2, STEP-1-READING} | on a hub label never STAGE-2 | AD:210; G15 row 39a (CODE-WINS); agree |
| FRR | (writers) | — | — | `ledger-p3b-r2/<run>/file-reading-records.jsonl` | only reading runs (UNIT, SINGLE) write file-reading records and facts. A SYNTHESIS run writes none: the verifier reads records from reading runs only | AD:211; G15 row 4 (CODE-WINS); OPEN-6 decided; impl B5 `875349e78` (a SYNTHESIS Write of `file-reading-records.jsonl` is W8) |
| FRR | (record) | obj | exactly one per permitted file of the reading run | closed: {source_id, reading_state, facts, pair_evidence_checks} | the facts schema (R6 P, as changed by R7 §3.3) is in force through this annex. A source that several reading runs record takes the reading state of the last reading run in run-id order | AD:212, 220; G15 rows 36a (CODE-WINS), 7a; P-6; cardinality agree; closure impl B3 `00d4e163a`, `6e4ca75ee` (`R7-E <run> <S>: file-reading record: <n> unknown key(s) in a closed element (row 7a)`) |
| FRR | source_id | str | required | `S####`, a permitted file of the run | a non-scalar value is a [PARSE] failure | AD:213; G15 row 36a; P-9; impl |
| FRR | reading_state | enum | required | {WHOLE-FILE, READ-PARTIAL, READ-FAILED, NOT-CONSUMED} | WHOLE-FILE ⇔ every page witnessed in the owning run [PENDING — proposed for G3] (the ⇐ direction; the ⇒ direction is checked). A decided binary file: NOT-CONSUMED | AD:214, 235; G15 row 36b (CODE-WINS); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| FRR | ack_tokens | — | — | — | not a key. Acknowledgement tokens are checked on the reader trailer only (W3); agents write none. Under the closed record set an `ack_tokens` key fails | AD:215; D-1 (decided); P-4; equality removed impl H1(a) `117d9fa40`; closure impl B3 `00d4e163a`, `6e4ca75ee` |
| FRR | facts | [obj] | required (may be empty) | a JSON list | a non-list value is a [PARSE] failure | AD:220; P-9; impl |
| FRR | facts[*] | obj | per fact | closed: {fact_id, kind, quote} ∪ the kind's fields (FRR · facts[*].<kind field>) | the kind's fields are non-empty. The quote is anchored by the verifier (§6). A non-object fact is a [PARSE] failure | AD:220, 222, 223; G15 rows 7a, 36c; field presence agree; closure impl B3 `00d4e163a`, `6e4ca75ee` |
| FRR | facts[*].fact_id | str or int | required | a JSON string or integer [PENDING — proposed for G3] | unique within its record; missing or duplicate → R7-E. A non-scalar value (list, object) is a [PARSE] failure | AD:221; G15 row 36d (CODE-WINS); P-8; impl; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| FRR | facts[*].kind | enum | required | {TIMELINE, BIRTH, ABSENCE, DEPENDENCY, CONTRADICTION, TWO-CONCEPT, LIFECYCLE, CENSUS, OMQ14} | SUMMARY is not a fact kind | AD:222; G15 row 36c; agree |
| FRR | facts[*].quote | str | required | exact UTF-8 source bytes | anchored on the owning run's witnessed pages; cross-page only over byte-contiguous pages of the same run; only N-WS normalization; agents submit no offsets; a quote found only in an input file → R7-E; a non-string, empty or whitespace-only quote is never anchored. No minimum length (§6; P-15 is a PROPOSAL for G3) | AD:223; agree; non-string / blank quote impl B3 `00d4e163a`, `6e4ca75ee` |
| FRR | facts[*].<kind field> | str | per kind | TIMELINE `change_candidate`; BIRTH `birth_kind`; ABSENCE `dimension`, `finding`; DEPENDENCY `target_label`; CONTRADICTION `contradicts_source`; TWO-CONCEPT `concepts`; LIFECYCLE `lifecycle`; CENSUS `dimension`; OMQ14 `type` | non-empty | AD:224-232; G15 row 36c; agree |
| FRR | facts[*].change_candidate, facts[*].concepts, facts[*].type | str | per kind | free non-empty string [PENDING — proposed for G3] (the string type; non-empty is checked) | no claim reads them | AD:224, 230, 232; G15 row 13d (AUTHORING); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| FRR | facts[*].birth_kind | enum | BIRTH | {lexical, conceptual, formal, operational, governance} | a BIRTH claim needs `birth_kind` = the lower-case `births` key | AD:225; G15 rows 31c (CONTRACT-WINS), 36c; enum impl B3 `00d4e163a`, `6e4ca75ee`; equality agree |
| FRR | facts[*].finding | enum | ABSENCE | {DEFINES, MENTIONS, NONE} | an ABSENCE claim needs `finding` = DEFINES | AD:227; G15 rows 31c (CONTRACT-WINS), 36c; enum impl B3 `00d4e163a`, `6e4ca75ee`; equality agree |
| FRR | facts[*].dimension | str | ABSENCE, CENSUS | a DIMENSION of the label [PENDING — proposed for G3] | an ABSENCE claim needs it equal to the absence's dimension; a CENSUS claim to the entry's `dimension` | AD:226; G15 row 36c; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| FRR | facts[*].target_label | str | DEPENDENCY | a label [PENDING — proposed for G3] | a DEPENDENCY claim needs it equal to the edge's `target_label` | AD:228; G15 row 36c; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| FRR | facts[*].contradicts_source | str | CONTRADICTION | `S####` [PENDING — proposed for G3] | a `contradicted_by` claim needs it equal to the entry's `contradicts` | AD:229; G15 row 36c; agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| FRR | facts[*].lifecycle | str | LIFECYCLE | `SUPERSEDED` for a `superseded_by_sources` claim | — | AD:231; G15 row 36c; agree |
| FRR | pair_evidence_checks | [obj] | for each required S1 pair whose basis cites the file | a JSON list | a non-list value is a [PARSE] failure | AD:216; P-9; impl |
| FRR | pair_evidence_checks[*] | obj | per check | closed: {pair_id, supports, quote} | `pair_id` a string, `quote` a string or absent [PENDING — proposed for G3] (a JSON null quote is accepted; a non-string, non-null quote is checked); otherwise a [PARSE] failure and the check is dropped before S1. Uniqueness key `pair_id` | AD:216; G15 row 7a; P-9; shape impl; closure impl B3 `00d4e163a`, `6e4ca75ee`; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| FRR | pair_evidence_checks[*].pair_id | str | required | the exact pair token | — | AD:218; agree |
| FRR | pair_evidence_checks[*].supports | enum | required | {YES, NO, NOT-DETERMINABLE} | NO → a VERDICT-EVIDENCE-CONFLICT register record + an OTHER escalation | AD:217; agree |
| FRR | pair_evidence_checks[*].quote | str | with YES or NO | exact source bytes | anchored like a fact quote: on the owning run's witnessed pages (R7 §6) | AD:219; G15 row 37 (CONTRACT-WINS); impl B3 `00d4e163a`, `6e4ca75ee` (`R7-E <run> <S>: pair check <j> <YES or NO> quote not anchored on a page witnessed by the owning run (row 37)`) |
| CLAIM | (claim enumeration) | — | — | claim ids: `timeline:<S>`, `birth:<kind>:<S>`, `contra:<S>:<T>`, `lifecycle:<S>`, `absence:<dim>`, `stage2:<S>:<hit_kind>:<json(hit_key)>:<term_index>:<dim>`, `edge:<target>:<S>`, `d4:<S>`, `d5:<S>`, `census:<dim>:<S>` | the verifier enumerates claims from the registry-typed object locations; agents write no claim map and no claim id. SUMMARY entries inherit the referenced timeline point's TIMELINE claim (no own id). BIRTH claims come from the birth basis only | R7 §3.3; G15 row 40 (CODE-WINS); D-3, D-11; P-5; impl (birth basis B1 `6f3d1aa03`, `024435957`) |
| CLAIM | (claim search) | — | — | — | for each claim, the verifier examines every **candidate**: a fact of the claim's kind at the claim's source in a reading run of the label. A candidate qualifies if it has the claim's fields, is anchored on that run's witnessed bytes, and, where the claim is whole-file, the source is WHOLE-FILE with complete coverage in that run. A claim holds iff at least one candidate qualifies | PKG H1 claim-evidence search; P-5; impl H1(c) `63b385a7c` |
| CLAIM | (per-claim codes) | — | — | {RUN-NOT-READING, NO-FACT-OF-KIND, FIELD-MISMATCH, UNANCHORED, NOT-WHOLE} | a failing claim reports one code and `candidates=<n>`. Each candidate is tested in the order fields → anchoring → whole-file and records the first test it fails. The reported code is the highest-precedence recorded code in the order RUN-NOT-READING > NO-FACT-OF-KIND > FIELD-MISMATCH > UNANCHORED > NOT-WHOLE; with no candidate the code is NO-FACT-OF-KIND. RUN-NOT-READING is kept in the precedence text but is unreachable: only reading-run facts are searched | PKG H1; P-5; impl |
| CLAIM | (claim_matches) | — | — | report key `claim_matches`: {label: {claim id: [run, source, fact_id]}} | for every holding claim, the minimal qualifying (run, source, fact_id) under the canonical-JSON order. Audit data only, never evidence; every element is stringified and passes the report sanitizer | PKG H1; P-5; impl |
| CLAIM | (known weak spot) | — | — | — | timeline, d4 and d5 claims have no field condition, so any anchored fact of that kind at that source qualifies. Disclosed; it existed before H1 | PKG H1; P-5; doc |
| CE | claim-evidence.json | — | — | — | not an agent artifact under R7 v2.9. It is not a permitted write: a Write is W8 (Write outside the permitted paths). The R6 claim-evidence path stays R6-only | AD:238-242; D-3 (decided); P-7; impl |
| LINT | S3-LINT.json | — | — | — | not an agent artifact under R7 v2.9. The verifier runs S3 itself. A Write is W8. The R6 S3-LINT path stays R6-only | AD:243-245; D-2 (decided); P-7; impl |
| RUN-MANIFEST | (file) | — | — | — | not written by the agent and not used under R7. A Write is W8 | AD:246; G15 row 5 (CODE-WINS); impl (C3): W8 `Write outside the run's permitted paths` (mutation test C3) |
| READ-LOG | (file) | — | — | — | written by the reader, never by the agent. It remains non-authoritative (untrusted): it is only reconciled against the witness (W6) and is never evidence | AD:247; G15 row 5 (CODE-WINS); agree |
| TOOL | (tool artifacts) | — | — | plan, INPUT-MANIFESTS, R7-PROVENANCE, WITNESS-DIGESTS, READ-LOG | a tool artifact that is not UTF-8, not JSON, or (for JSONL) has a line that is not a JSON object is refused by the verifier (CODE · tool-artifact refusal), never a BATCH-FAIL and never a raw exception | PKG H3 parse robustness; P-9; impl |
| CODE | [PARSE] | — | — | the R7-E failure strings below, all ending in `[PARSE]` | `R7-E <run>: file-reading-records.jsonl line <n>: not UTF-8 [PARSE]` · `… line <n>: malformed JSON [PARSE]` · `R7-E <run>: file-reading record <i> is not a JSON object [PARSE]` · `R7-E <run>: file-reading record <i> has a non-scalar source_id [PARSE]` · `R7-E <run> <S>: facts is not a list [PARSE]` · `R7-E <run> <S>: fact <j> is not a JSON object [PARSE]` · `R7-E <run> <S>: fact <j> has a non-scalar fact_id [PARSE]` · `R7-E <run> <S>: pair_evidence_checks is not a list [PARSE]` · `R7-E <run> <S>: pair check <j> is malformed (object with a string pair_id and quote required) [PARSE]`. Line `<n>` counts file lines; record `<i>` counts the parsed records, not file lines. Downstream checks see well-formed records only. [PARSE] failures belong to the E predicate, so with the transcript archive absent they are cleared with the rest of E (W = U, E = U) | D-10; P-9, P-10; impl |
| CODE | [PARSE] duplicate key | — | — | `R7-E <run>: file-reading-records.jsonl line <n>: duplicate key [PARSE]` | the line is dropped. The verifier's object, register and P1-gap readers report `SCHEMA parse <file>:<n>: duplicate key` | G15 row 8; OPEN-7 decided for this string; impl B3 `00d4e163a`, `6e4ca75ee` |
| CODE | (claim failure) | — | — | `R7-E <label>: claim <claim id> has no valid evidence path (claim → fact → record → witnessed bytes) [<CODE>; candidates=<n>]` | `<CODE>` per CLAIM · (per-claim codes) | P-5; impl |
| CODE | (untyped hit_key) | — | — | `R7-U <label>: untyped S-id-bearing location 'stage2_dispositions[*].hit_key' (default-deny)` | cause: a non-copied anchor carrying an S-id, distinct from a genuinely untyped location | D-9; P-9; impl |
| CODE | (W8 Write content) | — | — | `R7-W <run> call <i> (Write): W8 Write with non-string content` | a Write whose `content` is not a string fails cleanly | H3 seal review; impl |
| CODE | (W5 assembly binding) | — | — | `R7-W W5 batch: <path> ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED markers` | per assembly file (R7 §7) | P-1, P-2; impl |
| CODE | (tool-artifact refusal) | — | — | verifier exit `REFUSED: tool artifact <file> does not parse (<why>)` | an integrity refusal (class S), not a failure string of a verdict | P-9; impl |
| CALLS | (reader invocation) | Bash | reading runs only | exactly `python3 -B <READER_ABS> --run <run> --batch <B> --label <label> --step <1 or 7 or 10> --mode bytes --page <k> <S####>`, literal values only | `--run` = the bound run, `--label` = the plan owner, the source ∈ perm(run). The rev3 grammar does not apply. A refused, denied or malformed reader call (including page > n) is a stop. The reader is never called on a decided binary file | AD:248, 256; G15 rows 1, 39a (CODE-WINS); agree |
| CALLS | (Stage-2A scan tool) | — | — | — | not permitted under R7: any Bash command other than the canonical reader invocation is W8 | AD:249; D-12 (decided); agree |
| CALLS | (Read) | Read | — | a path ∈ I(run) | read only within the file: a Read whose displayed range goes past the end of the file fails `content_match` (W8). Hub runs display every line of R(run) [not a verifier predicate — audit criterion (§21)] (an orchestrator report (RI-1b, §5.9a); it changes no verdict) | AD:250; D-13 (decided); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| CALLS | (SLICE-VIEW paging) | — | — | at most 25 lines per Read | guidance, not a predicate | AD:250; G15 row 38b (CODE-WINS); doc |
| CALLS | content_match | bool | witness-derived | true or false | derived by the witness, not written by the agent | AD:251; agree |
| CALLS | (Write) | Write | — | reading runs (UNIT, SINGLE): `ledger-p3b-r2/<run>/file-reading-records.jsonl`; SINGLE and SYNTHESIS: also `objects.jsonl`, `register.jsonl`, `p1-gap.jsonl` | directories are pre-created. A Write elsewhere, including `claim-evidence.json`, `S3-LINT.json`, `RUN-MANIFEST.json` and any scratch path, is W8. The final bytes of a file are its last witnessed Write | AD:252, 253; D-2, D-3; G15 rows 1, 4, 39a; impl; SYNTHESIS write set B5 `875349e78` (OPEN-6 decided) |
| CALLS | (file edits) | — | — | — | Edit and MultiEdit are forbidden (W8); to change a written file, re-Write the whole file | AD:255; D-13 (decided); agree |
| CALLS | (reads after the last Write) | — | SINGLE | — | no reader call completes after the last Write of any permitted file of the run (W5) | D-13 (decided); G15 row 39a; impl (C3): W5 `R7-W W5 <label>: reads completed after the object was produced` (mutation test C3) |
| CALLS | (call counts) | — | — | — | at least one non-handback call per run; the final run (SINGLE or SYNTHESIS) must Write | G15 row 39a (CODE-WINS); agree |
| CALLS | (synthesis reader calls) | — | SYNTHESIS | — | no reader call | G15 row 39a; agree |
| CALLS | (hub reads) | — | hub runs | — | no step-7 read; a step-10 read only of a file already read at step 1 [PENDING — proposed for G3] (for a file that is not a stage-1 hit file; hit files are checked) | G15 row 39a (CODE-WINS); agree; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| CALLS | (step-10 cap) | — | — | 900,000 bytes per batch; label-local | alert, not a predicate | AD:257; G15 row 38a (CODE-WINS); doc |
| CALLS | (forbidden tools) | — | — | — | Grep, Glob, Edit, MultiEdit, NotebookEdit, web tools and Agent spawning are W8 | AD:255; agree |
| CALLS | (SEAL) | — | — | — | a hold-out identifier, hold-out path token or corpus path outside the reader in any tool input is a SEAL stop [PENDING — proposed for G3] (a corpus path in Write content, in a Write path or in another tool input; Bash commands and Read paths are checked). Only the `content` of a Write to the run's own `objects.jsonl`, `register.jsonl` or `p1-gap.jsonl` is checked label-aware, honouring the label's allowed mentions as S3 does. The path, every other Write, Bash, Read and every other tool input are checked strictly. Hold-out label names are strict everywhere | AD:255; D-8 (decided); impl; partial (C4: the clauses the verifier does not check are marked in the domain/rule cell) |
| CALLS | (handback) | harness | — | the harness's final handback mechanism | — | AD:254; agree |
<!-- R7-ANNEX:END -->

**Row counts** (counted mechanically from the table): 211 rows. By artifact: ALL 10 · OBJ, REG, GAP 5 · OBJ 98 · REG, GAP 1 · OBJ, REG 2 · REG 31 · GAP 9 · FRR 23 · CLAIM 5 · CE 1 · LINT 1 · RUN-MANIFEST 1 · READ-LOG 1 · TOOL 1 · CODE 7 · CALLS 15. By code status (after C4): PENDING 6, impl 64, doc 8, agree 84, partial 49; every row states a status. Clauses of the impl, agree and partial rows (C4): 626 in all — 459 checked (each with its own mutation probe or the row's probe), 20 marked audit criterion, 48 marked PENDING (9 of the marks name the second part of a clause: the unchecked part of a checked clause, or the adequacy part of a PENDING presence clause), 99 descriptive (definitions, typing and scope statements). PENDING rows: OBJ · stage2_dispositions[*]; OBJ · stage2_dispositions[*].method; REG · topics; REG · research_time; REG · test_plan_sha256; REG · external_correspondence.

**Prompt pointer lines (H5; G15 row 6; impl B5 `875349e78`).** The dispatch prompt carries these lines; each points to an annex row and restates no rule. PL-1 and PL-2 are rendered for SINGLE and SYNTHESIS runs, PL-5 for SINGLE runs only, PL-3, PL-4 and PL-6 for every role. `prepare` refuses unless this addendum carries this section and both annex markers (P-23, group C1).

| # | prompt line (exact) | points to |
|---|---|---|
| PL-1 | `model_id: <served model id>` | OBJ, REG, GAP · model_id |
| PL-2 | `model_id rule: R7 addendum §3.5, row OBJ, REG, GAP · model_id.` | OBJ, REG, GAP · model_id |
| PL-3 | `File edits: R7 addendum §3.5, row CALLS · (file edits).` | CALLS · (file edits) |
| PL-4 | `Read range: R7 addendum §3.5, row CALLS · (Read).` | CALLS · (Read) |
| PL-5 | `Reader calls after writing (SINGLE): R7 addendum §3.5, row CALLS · (reads after the last Write).` | CALLS · (reads after the last Write) |
| PL-6 | `Agent-output schema: R7 addendum §3.5 (the annex between the R7-ANNEX markers).` | the whole annex |

The prompt write list stays rendered from the permitted writes, so it names neither `claim-evidence.json` nor `S3-LINT.json`, and a SYNTHESIS prompt does not name `file-reading-records.jsonl`. The golden prompt hashes changed with PL-1…PL-6 (B5).

**Proposals and open points for G3** (stated for the human's decision; none is a rule of this text until adopted):
- **P-15 (PROPOSAL, rule change):** a minimum anchored-quote length, because a one-character quote anchors almost anywhere. Proposed value: **12 characters after N-WS normalization and trimming**, for every anchored quote (fact quotes, pair-check quotes, the six object quote locations). Not built; §6 keeps "no minimum quote length" (FD-9) unless the human adopts a value at G3.
- **P-19 (PROPOSAL for approval; implemented):** G-01 at R7 allows an F-id only inside an anchored quote at the six locations (ALL · (F-ids and FIREWALL-LIMITED)).
- **P-21 (open):** homoglyphs and U+2011 in pointer phrases are not matched; "owning run" is read as any reading run of the label (as the quote anchoring does). State or decide at G3.
- **P-12 (PENDING, PROPOSAL):** the field name for rev3 §13.10a's structural "X as a mechanical definition" (REG · test_plan_sha256).
- **Classes proposed in §2.8b** are binding only through the human's G3 approval of this text.
- **OPEN-11 (resolved by C2, `7b1c3da84`; clause level C4):** the v2.9 tests are identified by annex row address in the H4 two-way reachability test (`scripts/tests/test_p3b_s5_r7_annex_reachability.py`) and, per clause, in `scripts/tests/test_p3b_s5_r7_annex_clauses.py`; no new T-ids are assigned.

**Resolution of the draft's OPEN items:** OPEN-1 — the v2.9 sha256 cannot be stated inside this file; it is pinned in code (`ADDENDUM_SHA256`) and in the C1 merge commit; the adopting entry is the human's G3 act. OPEN-2 — the v2.8 verifier is pinned in §2.8a. OPEN-3 — `later_*` entries are filtered, not failed (§4.1). OPEN-4 — report key `derived_positions` (§4.3). OPEN-5 — the hashed test-plan fields are named in REG · test_plan_sha256. OPEN-6 — a SYNTHESIS run's Write of `file-reading-records.jsonl` is W8 (§5.5). OPEN-7 — every v2.9 failure string is registered in §2.8b. OPEN-8 and OPEN-9 — proposed classes in §2.8b. OPEN-10 — the v2.9 REGISTRY rows and the renamed consumer row load through the contract loader (engineering test). OPEN-11 — resolved by C2 (above).

**Not contract text** (recorded so it is not lost): P-3 (optional: compare the run-file input hashes printed at ASSEMBLED with the live run files at verify time); P-11 (the evidence module's docstring still says "agent READ-LOG"; the READ-LOG is reader-written); P-22 (`audit-p3b/impl/canary_precheck_v28.py` is a historical v2.8 tool and no longer runs on this branch; a v2.9 pre-check tool comes with the rehearsal and canary briefs); P-24 (the operator briefs pass `--model-id` to `prepare`).

## 4. HD-1 semantics (Reconstruction; PF-1, PF-2)

### 4.1 Summary relations are object-level, not projections of adjacent classes (PF-1)

**The distinction:**
- `change_vs_previous` is an **adjacent timeline relation**: rev3 §14.3 says it is "what the text does relative to the previous point".
- `later_support`, `later_refinement`, `contradicted_by` and `rejected_by` are **object-level summary relations**. They are not functions of the adjacent classes.

**Rules:**
1. **Membership:** every summary entry identifies a timeline point of the **same object** (its `source_id` is a timeline point's `source_id`).
2. **Inheritance:** the entry inherits that point's evidence (its TIMELINE fact) and its reading rule. `rejected_by` entries require WHOLE-FILE (retraction force). `contradicted_by` entries follow §4.2.
3. **One-directional constraint only** (**not** equality):
   - a point whose class is CONTRADICTS **must** appear in `contradicted_by`, targeting its predecessor, because that is what the adjacent class asserts;
   - a point whose class is RETRACTS **must** appear in `rejected_by`.
   - A CONTRADICTS or RETRACTS point with no predecessor in the timeline list cannot satisfy this constraint and is `R7-R`. "Predecessor" here means only the adjacent point the class refers to. It carries **no** historical precedence (§4.2).
   - No converse: a summary may contain points of other classes (for example S4, which RESTATES S3 while S3 CONTRADICTS S1, may appear in `contradicted_by` with target S1, supported by its own CONTRADICTION fact).
4. **The equality "summary = all points of the matching class" is not required and not enforced.**
5. **Lateness is never inferred from array position.** An entry of `later_support` or `later_refinement` asserts lateness relative to the object's first appearance. It requires ESTABLISHED precedence (§4.2), **derived by the verifier**, of the entry's point over the object's earliest dated timeline point. **The agent's `later_*` lists are candidates (v2.9, D-5; G-LOG-0110 H1):** an entry without ESTABLISHED derived precedence is filtered out by the verifier and reported under the report key `derived_positions.<label>.later_dropped`; it is not a failure. The effective lists are the candidates minus the dropped entries, and a downstream reader (audit, §21) subtracts them (P-14). Membership (rule 1) and the list assignment (FD-1′b) still fail as `R7-R`. DR-01b recorded the tightening; v2.9 changes its consequence from `R7-R` to filtering (disclosed; §2.8a (b)).
6. **`first_<kind> = births.<kind>`** stays a DERIVED equality (a projection already defined by rev3 §14.3).

**PROJECTION vs INTERPRETATION** (recorded explicitly):

| Relation | Status |
|---|---|
| `first_<kind> = births.<kind>` | **PROJECTION** (rev3 defines it) |
| CONTRADICTS ⇒ ∈ `contradicted_by`; RETRACTS ⇒ ∈ `rejected_by` (one-directional) | **INTERPRETATION of the adjacent class** (the class asserts the relation to the predecessor); HUMAN SEMANTIC DECISION FD-1′a |
| RESTATES as `later_support`; EXTENDS, NARROWS, CHANGES-* as `later_refinement` (which list a later point *may* be listed in; no obligation) | **INTERPRETATION**; HUMAN SEMANTIC DECISION FD-1′b, **FROZEN: EXTENDS → `later_refinement`** (G-LOG-0088) |

### 4.2 Contradiction relation ≠ temporal precedence (PF-2)

**Schema** (amends the rev3 object schema):

```
contradicted_by: [{source_id, contradicts}]
```

`contradicts` = the `source_id` of the timeline point whose statement is contradicted. That is the target Track-A statement, recoverable per HD-1.

**Relation validity** (independent of time):
- `source_id` and `contradicts` are two **distinct** timeline points of the **same object**;
- a CONTRADICTION fact (`contradicts_source` = the target) exists in a reading run of the label, anchored on witnessed bytes (§6);
- the entry's point is WHOLE-FILE;
- if `semantic_status` is CONTESTED with ROW-1, **every** `contradicted_by[*].source_id` has a `semantic_evidence.d4` entry (v2.9).

**Temporal qualifier (computed, never declared):**

> **Precedence(T, S) = ESTABLISHED iff both T and S have A.10 dated positions** (EXPLICIT basis; order evidence other than SOURCE_ID only; not in a BULK block; `date_applies_to_file: CONFIRMED`) **and date(T) < date(S), strictly** (a same day counts as not established). **Otherwise NOT-ESTABLISHED.**

The verifier computes the A.10 dated positions itself, from 02-FILES metadata, with no plan or slice change, and reports them under `derived_positions.<label>.timeline` (v2.9). `date_applies_to_file` stays agent-attested (§3.5).

- **Never used as precedence:** `source_id` order, list index, array order, or UNORDERED-BLOCK position.
- **STEP-NUMBER is not used** (DR-02b). Rev3 §14.4c allows a STEP-NUMBER to order sources only within its own series and excludes it from cross-series temporal scope, so R7 does not generalize it into precedence.
- **A NOT-ESTABLISHED contradiction remains a valid contradiction relation.** It may feed D4. It must **not** support `later_*`, "earlier", `end(p)`, or any other temporal claim.
- Agents declare no precedence value (v2.9). This rule is vacuous; it is kept for T45.

### 4.3 Lifecycle

- `superseded_by_sources[*] = {source_id}` is **EVIDENTIARY(LIFECYCLE), WHOLE-FILE** (HD-1). The verifier derives each entry's A.10 file-level dated position (ISO `YYYY-MM-DD` or `UNDATED`) and reports it under `derived_positions.<label>.superseded_by_sources`. Agents need write no `position` (v2.9); an agent-written `position` is optional and ignored, never compared, and no other key is admitted (P-18(i)).
- **FD-3′:** a SUPERSEDED-bearing `current_lifecycle` value (including its `SOURCE-CLAIMED-*` form "until corroborated", rev3 l.1176) holds iff `superseded_by_sources` is non-empty.
- `end(p)` and the UNORDERED marking are descriptive, not checked: no agent obligation and no consumer (v2.9).

## 5. Execution witness (Witness; HD-2; W1–W8)

### 5.1 Invariants

| # | Invariant |
|---|---|
| **W1 completeness** | every agent dispatched for the batch has a **completed dispatch** (§5.2). The witness accounts for every tool call of every completed dispatch |
| **W2 identity** | agent → run is derived from `agentId` → `meta.json.toolUseId` → the orchestrator's Agent tool_use → the **binding line** (§5.3) → plan owner. Never from agent-written files |
| **W3 content** | a successful read event requires: the canonical invocation (§5.4); the positional header (first output line); a valid page, byte range and page sha256; the positional trailer (last line) with matching S-id and page; ack = `ACK-` + the last 12 hex of the page sha; and the **page sha equal to the recomputation from resolver bytes**. The ack is a consistency check only, never separate evidence (ACK = f(page_sha)). Agents write no acknowledgement field (v2.9) |
| **W4 failure** | refused, failed and denied calls are explicit events (identified by `is_error` + `Exit code N` + result content, never by a stderr channel). Refused, malformed, denied and non-canonical events are stop conditions |
| **W5 ordering** | every temporal relation uses harness **intervals** [t_tool_use, t_tool_result] and orchestrator event times. Never line order, agent-written or reader-written times |
| **W6 reconciliation** | *(evaluated in Evidence)* witness ↔ the reader-written READ-LOG (an exact multiset over (run, S, page, page_sha) plus refusals) · witness ↔ file-reading records (coverage, reading state) · witness ↔ facts (§6) · witness ↔ dispatch (W2) · witness ↔ declared stages (§7). Any unexplained residue fails |
| **W7 preservation** | the witness and the transcript digests are frozen at unit validation and at assembly (§5.6) |
| **W7a monotonicity** | W_unit ⊆ W_final (§5.7) |
| **W8 execution-capability closure** | ToolCalls(agent) ⊆ AllowedToolCalls(run), and ToolCalls(agent) \ AllowedToolCalls(run) = ∅, with Read admitted only for p ∈ I(run) (§5.5, §5.8) |

### 5.2 W1 decision table: the completed dispatch (PF-6)

> **Completed dispatch** := (1) exactly one completion notification for the task in the orchestrator transcript ∧ (2) exactly one transcript file for the agentId ∧ (3) the harness tool-use count present ∧ (4) the transcript's tool_use count = the harness count ∧ (5) the `uuid`/`parentUuid` chain is valid (every parent seen, no duplicate `uuid`) ∧ (6) zero parse errors.

| Case | Signature | Reason code | Verdict |
|---|---|---|---|
| normal | (1)–(6) hold | — | proceed to W2–W8 |
| zero-tool dispatch | (1)–(6) hold, count = 0 | `W1-ZERO-TOOL` | completed but empty. The run is **FAILED** (every S5 run must read or write) |
| agent declined | completed; only the handback | `W1-DECLINED` | run FAILED |
| harness-denied call | completed; a `denied` event | `W4-DENIED` | stop condition; run FAILED |
| missing transcript | dispatch present, (2): 0 files | `W1-TRANSCRIPT-MISSING` | **FAIL** (`R7-W`) |
| duplicate transcript for one agentId | (2): more than 1 file | `W1-TRANSCRIPT-DUPLICATE` | **FAIL** |
| missing harness count | (3) fails | `W1-HARNESS-COUNT-MISSING` | **FAIL** |
| count mismatch | (4) fails | `W1-COUNT-MISMATCH` | **FAIL** |
| malformed chain | (5) fails (parent unseen or duplicate `uuid`) | `W1-CHAIN` | **FAIL** |
| parse failure | (6) fails | `W1-PARSE` | **FAIL** |
| incomplete / in progress at freeze | (1): 0 notifications | `W1-NOTIFICATION-ABSENT` | **FAIL**; a freeze requires every dispatch completed |
| resumed agent / several notifications for one task | (1): more than 1 notification | `W1-NOTIFICATION-MULTIPLE` | **FAILED / RUN-INVALID.** S5 forbids agent resumption. The first and last counts are **never** chosen |
| corrupted content (valid JSON) | W3 fails | `W3-*` | **FAIL** |

Each reason code is reported separately; several may co-occur, and every one is F.

**"Truncated transcript" is a cause, not an independently observable state:**
- a clean truncation at a line boundary is **observed as** `W1-COUNT-MISMATCH`;
- a mid-line truncation is **observed as** `W1-PARSE` (and usually `W1-CHAIN`).

The reason codes are the machine-testable distinct states. "Zero tool calls" (file present, count 0), "missing transcript" (file absent) and "missing count" (notification absent) are distinct codes, and each fails closed (DR-16).

### 5.3 Dispatch binding line (C5)

The **first line** of every S5 dispatch prompt is exactly:

```
S5-RUN-BINDING run=<run> batch=<batch> label=<label> canary=<hex16>
```

`canary` = the first 16 hex of sha256(activation-commit ‖ run).
- A dispatch without exactly one binding line, or with a run ∉ Runs(P), fails.
- Two dispatches for one run: only one may have tool effects; otherwise the run is FAILED.

### 5.4 Canonical reader invocation (C2)

The Bash command must be **exactly**:

```
python3 -B <READER_ABS> --run <run> --batch <batch> --label <label> --step <1|7|10> --mode bytes --page <k> <S####>
```

It contains literal values only: no variables, pipes, redirections, `;`, `&&`, subshells, `cd`, environment prefixes or second call.

### 5.5 W8: execution-capability closure (PF-5; FD-8′; FR-1 closed by Option A, G-LOG-0087)

**AllowedToolCalls(run)** (owned by Universe):
1. **The canonical reader invocation** (§5.4), with `--run` = the bound run, `--batch`, `--label` = the plan owner, and a source ∈ perm(run). Reading runs only; synthesis runs have none. *This is a corpus observation, i.e. evidence-bearing (§6).*
2. **Read of a path in I(run)**, the run's frozen input manifest (§5.8). This is **AllowedRead(r, p) ⇔ p ∈ I(r)**. *This is an input read, an execution event; never evidence (§6).*
3. **Write** to a **run-owned permitted path**: `ledger-p3b-r2/<run>/file-reading-records.jsonl` for the reading runs (UNIT, SINGLE); `{objects.jsonl, register.jsonl, p1-gap.jsonl}` for the SINGLE and synthesis runs. A synthesis run writes no file-reading records (§3.5 FRR · (writers)); its Write of `file-reading-records.jsonl` is a violation. `claim-evidence.json` and `S3-LINT.json` are not permitted paths (v2.9): a Write is a violation. Run directories are **pre-created by the orchestrator** before dispatch, so no agent needs `mkdir`.
4. **The harness's final handback mechanism** (its tool name is frozen at activation from the harness version in use).

The four classes are **disjoint**. Every tool call is classified into exactly one class, or is a violation.

**Everything else is a violation (`R7-W`):**
- any other Bash command (`cat`, `grep`, `ls`, `python …`, redirection, copying);
- **Read of any path p ∉ I(run)**, including another run's or another label's files, undeclared repository files, and corpus paths;
- Grep, Glob, Edit, MultiEdit, NotebookEdit, web tools, Agent spawning (to change a written file, re-Write the whole file);
- a Write outside the permitted paths.

**Unrestricted Read is not reopened:** an agent may read its declared inputs, but it cannot discover its own authority to read.

**SEAL (carried forward from the R6 exposure logic):** any tool call whose input contains a hold-out identifier, a hold-out path token, or a corpus path outside the reader is a **SEAL stop**. This includes a Read of such a path, whether or not it is (wrongly) listed. The batch stops, a P3B-ESC is raised, and there is no further dispatch. This is not weakened for convenience.

**Seal scope (v2.9, H3).** The SEAL check is label-aware only for the `content` of a Write to the run's own `objects.jsonl`, `register.jsonl` or `p1-gap.jsonl`, for a run with a known owner. There it honours that label's allowed hold-out mentions, as S3 does. The path, a Write to any other file, Bash, Read and every other tool input are checked strictly. Hold-out label names are strict everywhere. A Write whose `content` is not a string is a W8 violation.

**Enforcement point.** The harness Read tool cannot consult I(run), so W8 is **established by the witness** (authoritative, post hoc), as for every other execution fact in Model D. A harness permission rule or PreToolUse hook restricting Read to I(run) may be added as **operational defence in depth**. It is never a substitute for the witness check.

### 5.6 Witness extractor, `WITNESS.jsonl`, freeze (PF-9; PF-10; C6)

- **Decoder (PF-9):** a **neutral transcript syntax decoder** (new, S5-agnostic). It turns records into blocks, pairs tool_use and tool_result, and extracts `uuid`/`parentUuid`, timestamps, `meta.json` and the orchestrator's queue notifications, resolving persisted outputs. **R7 does not depend on `p3b_v1_2_4_instrument`** (an experimental, pre-registered instrument; unchanged).
- R7 witness semantics sit on top of the decoder. There is **one decoder per transcript and no second parser.**
- **`WITNESS.jsonl`** (per batch, `ledger-p3b-r2/<batch>-R7/`; **no corpus text**; canonical JSON). Its record kinds:
  - `dispatch` (tool_use_id, agent_id, run, batch, label, canary, input_manifest_sha256, t);
  - `agent` (agent_id, run, transcript_sha256, tool_use_count, harness_tool_use_count, notifications, parse_errors, chain_ok, first_t, last_t);
  - `read` (agent_id, run, batch, label, source_id, page, n_pages, byte_start, byte_end, page_sha256, content_sha256, ack, t_call, t_result, uuid_call, uuid_result, invocation_id);
  - `refused` | `malformed` | `denied` | `noncanonical` | `unauthorized` (agent_id, tool, command_sha256, exit, message: refusal text only, t_call, t_result);
  - `read-input` (agent_id, run, path, manifest_entry: category | PERSISTED, sha256_frozen, sha256_observed, displayed_range, content_match, t_call, t_result): an **execution/input event, distinct from `read`** (the corpus reader observation);
  - `write` (agent_id, path, content_sha256, t);
  - `orchestrator` (marker ∈ {UNITS-VALIDATED, SYNTHESIS-DISPATCHED, ASSEMBLED, FINAL-VALIDATED}, label, printed_record_hashes, t_call, t_result).
- `WITNESS-DIGESTS.json` holds decoder_sha256, extractor_sha256, the raw transcript sha256 values (main + each subagent + meta), the archive id and the `WITNESS.jsonl` sha256.
- **Freeze:** at unit validation and at assembly, write both files and **commit**. Archive the raw transcripts **outside the repository** (they contain page text; FD-4′). The verifier re-derives `WITNESS.jsonl` from the archive and requires byte equality with the committed file. A missing archive gives `UNVERIFIABLE-WITNESS` (W = U, hence BATCH-UNDETERMINED; never BATCH-PASS). An archive present but **mismatching** the committed digests is W = F (BATCH-FAIL).
- **`invocation_id` (PF-10):** reader-generated: 16 hex of sha256(run ‖ S ‖ page ‖ reader-start-ns ‖ pid), printed in the R7 header (§9). It is a **convenience join key only**, never used as evidence, completeness, chronology or trust.

### 5.7 W7a: witness monotonicity (PF-7)

> Let W_unit be the witness frozen at unit validation and W_final the witness frozen at assembly. Then:
> - **W_unit ⊆ W_final**, and every r ∈ W_unit appears in W_final **byte-identically**: no deletion, no replacement, no reinterpretation;
> - the transcript digests of every agent in W_unit are identical in the final digests;
> - W_final \ W_unit contains only events of agents dispatched after the unit freeze, and orchestrator events after it;
> - decoder_sha256 and extractor_sha256 are identical at both freezes, **or** both witnesses are re-derived by one extractor from the archive and compared.

### 5.8 Run input manifest I(run) (Universe; FR-1, Option A; DR-17)

**Definition.** I(run) is the **frozen, explicit, hash-bound** set of files that the agent of `run` may Read.
- The Universe context derives it **before dispatch** from the plan and the run's role, never from the agent.
- It is **frozen at dispatch** and carried in the dispatch witness record (`input_manifest_sha256`).

`RunInputManifest` = `{run, role, entries[], persisted_outputs: ALLOWED | NONE, manifest_sha256}`. Each entry is `{path (canonical, repository-relative), owner_run, category, sha256, declared_role}`. `manifest_sha256` = the sha256 of the canonical JSON of the manifest without that field.

**Permitted entry categories** (closed enum; nothing is inferred dynamically):

| category | content | runs |
|---|---|---|
| `CONTRACT` | the frozen rev3 contract | all |
| `ADDENDUM` | the frozen R7 addendum | all |
| `PLAN` | the frozen R7 plan of the batch (`<slice_root>/<batch>.R7-PLAN.json`) | all |
| `SLICE` | the slice of the run's own label | all |
| `SLICE-VIEW` | the lossless multi-line view of that slice (`<slice_root>/<batch>/<label>.view.txt`; v2.7, §5.9) | all |
| `UNIT-RECORDS` | `ledger-p3b-r2/<batch>-R7-L##U##/file-reading-records.jsonl` of **every unit of the same label** | the synthesis run of that label only |
| `DECLARED-SYNTHESIS-INPUT` | any other input the frozen run contract explicitly lists for synthesis | the synthesis run only; empty unless the contract lists one |

**Persisted tool outputs** (a class rule frozen at dispatch; membership witnessed):
- If `persisted_outputs = ALLOWED`, then p ∈ I_persisted(run) iff p is a file in the session's harness tool-results directory **announced by the harness** (a `<persisted-output>` marker) **in a tool_result of the same agent's own transcript**, earlier than the Read.
- Its sha256 is recorded by the witness at the freeze. The agent cannot create or alter such files (W8 forbids Writes there).
- Another agent's persisted output, or any persisted output when `persisted_outputs = NONE`, is ∉ I(run).
- Default: `ALLOWED` for reading runs (their own reader output); `ALLOWED` for synthesis (its own large Read results).
- This is the only runtime-membership class, because persisted paths do not exist at dispatch (DR-17).

**Hard prohibitions (Universe preparation check).** I(run) must not contain:
- a production corpus path;
- another label's slice or records;
- another run's private input;
- a hold-out path or H-19 material;
- F-Series or application code;
- an arbitrary repository file;
- a path outside the categories above.

If one does, the result is **`R7-U` (preparation failure)**. The violating entry is **reported, never silently removed**.

**Hash binding.** HashObserved(p) = HashFrozen(I(r), p). The file's sha256 at the witness freeze (for synthesis: the unit-validation freeze of the unit records) must equal the manifest's sha256. A mismatch is **`R7-U`** (frozen-integrity failure). A changed input never passes silently.

**Verification (Witness):**
- ∀ read-input events (r, p): p ∈ I(r) (static or persisted class);
- the content displayed by the harness Read (the line-numbered view, offset and limit included) equals the frozen file's bytes over the displayed range (`content_match`);
- otherwise `R7-W`.

### 5.9 SLICE-VIEW: lossless multi-line slice rendering (v2.7, EG-2, G-LOG-0104; DR-21)

**Problem (RI-1).** A frozen slice is one canonical JSON line. The harness Read silently drops a line above its token cap, so an agent cannot see a long slice exactly.

**Definition.** `view(s)` is a deterministic function of the slice bytes `s`:
- line 1 is the fixed header `# SLICE-VIEW v1 (R7 v2.7): …`;
- then one line per JSON leaf of `json.loads(s)`, in document order: `<path> TAB <kind> TAB <payload>`;
- `path` = the JSON array of keys and indices (compact JSON);
- kinds: `N` scalar (payload = the compact JSON value); `E` empty container (payload `{}` or `[]`); `S k/n` string chunk k of n (payload = the JSON-encoded chunk of at most 1,000 characters);
- the line separators U+2028, U+2029 and U+0085 are escaped in every payload, so no raw line-separator code point occurs;
- every line is at most 8,000 characters.

**Losslessness.** `parse(view(s))` reconstructs the object, and `canon(parse(view(s))) = s`. A missing, duplicated, reordered or altered line makes `parse` fail or differ.

**Agent rule.** The agent reads its SLICE-VIEW, not the raw SLICE, paging with at most 25 lines per Read (guidance, not a predicate). A Read whose displayed range goes past the end of the file fails `content_match` (v2.9). The raw SLICE stays in I(run) as the reference bytes. A view read is an input read, never evidence.

**Verifier check (Universe).** For every label of the batch: the view file exists; its bytes equal `view(slice)`; and `canon(parse(view)) = slice`. Otherwise **`R7-U`**. Hash binding and `content_match` (§5.8) apply to the view like any other I(run) entry.

### 5.9a Required view lines for hub runs (v2.8(f), EG-3, G-LOG-0106; DR-22)

For a run whose slice has `"hub": true` (SINGLE, UNIT or SYNTHESIS), the agent **must display every line of R(run)** and **may** display any other line of its SLICE-VIEW. R(run) is the header line plus every view line whose path p satisfies one of:
- (i) p[0] is neither `search_records` nor `source_meta`;
- (ii) p[0] = `search_records` and p[1] ≥ 1;
- (iii) p[0..1] = [`search_records`, 0] and p[2] is neither `ledger_hits` nor `raw_hits`;
- (iv) p[0] = `source_meta` and p[1] ∈ T(L). T(L) is the set of S-ids occurring in the canonical slice with `search_records`, `stage2_files` and `source_meta` removed.

**Properties:**
- R(run) is a deterministic function of the frozen SLICE-VIEW.
- The dispatch prompt states it as line ranges. The ranges bind nobody, since R(run) is recomputed from the view.
- Lines outside R(run) are discovery metadata. Stage 2 is not performed for a hub, so no output may rest on them.
- A `source_meta` entry outside T(L) is never needed; if one is cited, its provenance rule applies unchanged.

**Coverage** is the union of the displayed ranges of the run's `content_match = true` reads of its SLICE-VIEW. The orchestrator **reports** per run whether R(run) ⊆ coverage (RI-1b), naming each uncovered path.

This section changes no evidence, reading, absence, verdict or statistics rule. For a non-hub run, R(run) is the whole view.

## 6. Reading state and byte-exact fact anchoring (Evidence; HD-5; PF-8)

- **Coverage** of (run, S) = its witnessed read events. **WHOLE-FILE ⇔ pages 1…n all witnessed in the owning run.** The READ-LOG is reconciled (W6), not consulted.
- **Reading rule:** default-deny, through the registry's `whole` flag (§3.3).
- **Anchoring rule.** For every fact quote q of source S, owned by run r, the verifier (**not the agent**; agents never submit offsets) establishes:

> ∃ i : bytes_S[i : i+|q|] = q (exact bytes, UTF-8), **and** [i, i+|q|) ⊆ Wr(S), where Wr(S) = ⋃ { [byte_start_k, byte_end_k) : page k of S witnessed by run r }, **merged only across byte-contiguous pages** (byte_end_k = byte_start_{k+1} in the resolver's paging).

- **Multiple occurrences** are allowed. At least one qualifying occurrence must lie inside Wr(S). "The quote occurs somewhere in the file" is **not** sufficient.
- **Cross-page quotes:** both pages must be witnessed, byte-contiguous in the resolver's paging, and witnessed **by the same owning run**. The interval is computed on resolver bytes, never on transcript text.
- **Normalized matching:** permitted **only** under the normalization **N-WS** (DR-08):
  - it replaces every maximal run of ASCII whitespace (U+0009, U+000A, U+000D, U+0020) by one U+0020 in both q and bytes_S;
  - it keeps a **deterministic offset map** m from each normalized position to its original byte offset;
  - a normalized match at normalized positions [j, j+|N(q)|) maps to the byte interval [m(j), m(j+|N(q)|−1)+1), which must satisfy the containment above.
  - Any other normalization (case folding, Unicode normalization, punctuation) is **not evidence**.
- **Input reads are never evidence (FR-1).** Bytes seen through a `read-input` event (a slice, unit records, the contract, a persisted output) never satisfy the anchoring rule. Wr(S) is built **only** from corpus-reader `read` events. A fact whose quote occurs only in an input file is `R7-E`.
- **Pair-check quotes (v2.9).** A `pair_evidence_checks[*].quote` with YES or NO is anchored by the same rule, on the owning run's witnessed pages; a match elsewhere in the file is not sufficient.
- **Quote type (v2.9).** A non-string, empty or whitespace-only quote is never anchored.
- **Acknowledgement tokens:** checked on the reader trailer only (W3: ACK = f(page_sha)); a consistency check, never evidence. Agents write no acknowledgement field; WHOLE-FILE rests on the witnessed coverage alone (v2.9).
- **Carried over:** a non-WHOLE-FILE required file needs a CONTRACT-DEVIATION escalation naming it.
- **No minimum quote length** (FD-9 not adopted). Quote informativeness remains a future research and governance question and is outside the execution trust root. **PROPOSAL for G3 (P-15; not a rule):** a minimum anchored-quote length of 12 characters after N-WS normalization and trimming (§3.5 "Proposals and open points for G3").

### 6.1 Decided binary files (v2.6-DC3, G-LOG-0099; DR-20)

**Problem closed (DC-3).** The reader refuses binary content (`BINARY-CONTENT`), and a refused reader call is a W4 stop. The historical G-04 gate, however, requires every stage-2 hit file to be read. Under v2.5, therefore, no label with a required binary file could pass.

**Rules:**
- **The decisions.** The per-file binary decision records, `audit-p3b/20260928_BINARY-DECISIONS.json` (FALSE-HIT or NOT-CONSUMED-ESCALATED; EXTRACT is not executable), are **hash-bound** by the manifest header field `r7_binary_decisions_sha256`. A bound file that is missing, or whose bytes differ, → R7-U. Without the header field there are no decisions.
- **Delivery.** The frozen plan carries, per label, `binary_decisions: {source_id: decision}` for the decided files among its required files. The Universe derives it, and the plan-equality check covers it. The plan is an existing I(run) category (PLAN), so no category is added. **The agent never calls the reader on a decided file; a call remains a W4 stop.**
- **Conformance (R7-E).** For each decided file of the label, all of the following must hold:
  - there is no witnessed read;
  - its file-reading record has `reading_state = NOT-CONSUMED`;
  - it is not a claim source;
  - if the file is a **stage-2 hit file** of the label, at least one disposition exists (a decided file that is only a row source of the label has no hit to dispose: AF-1, G-LOG-0101); every disposition matches the decision:
    - **FALSE-HIT:** method `BINARY-DECIDED`, every dimension `FALSE-HIT`;
    - **NOT-CONSUMED-ESCALATED:** method `NOT-CONSUMED-ESCALATED`, every dimension `ESCALATED`, plus a CONTRACT-DEVIATION escalation naming the file.

  Any mismatch → R7-E FAIL.
- **Coverage.** A **conforming** decided file counts as decided, not missing, in the historical G-04 read requirement. A conforming **FALSE-HIT** file is also exempt from the reading rule's CONTRACT-DEVIATION requirement, from the census completeness rule, and from READ-COVERAGE. A NOT-CONSUMED-ESCALATED file stays incomplete for the census: an ESCALATED hit never supports GENUINELY-UNDEFINED.
- **Undecided files.** An unread required file that has **no** decision still fails G-04 (fail-closed).
- **Artifact integrity (all-or-nothing; any violation → no decision applies, R7-U).** The header also binds `r7_binary_decisions_authority`. The artifact must satisfy all of the following:
  - `artifact = "BINARY-DECISIONS"`;
  - its `authority` equals the bound authority;
  - it is non-empty;
  - each record has a valid S-id, a decision ∈ {FALSE-HIT, NOT-CONSUMED-ESCALATED} (EXTRACT is rejected), a 64-hex `content_sha256`, and `authorized_by` equal to the artifact authority;
  - there are no duplicates.

  Provenance is kept per record.
- **Agreement with the resolver bytes (R7-U).** Checked for the batch's required files:
  - a decided file must be one the reader **refuses** (`r5.is_binary`), so that a decision can never let an agent skip a text file;
  - its bytes must match the decided `content_sha256`;
  - a required file that is binary but **undecided** is a missing decision.
- **The frame is unchanged.** The decisions change only the plan field; paths, files, sizes, units, runs and the statistics frame are identical.

## 7. Temporal order (Witness; W5)

Stages are **derived**:
- units-validated(L) = the UNITS-VALIDATED orchestrator command (its output prints the unit record hashes);
- synthesis-dispatched(L) = the synthesis dispatch time;
- produced(L) = the final run's last Write of any permitted file.

Required:
- max over unit reads' t_result ≤ units-validated.t_call;
- units-validated.t_result < synthesis-dispatched ≤ produced ≤ ASSEMBLED ≤ FINAL-VALIDATED;
- the printed record hashes equal the current files; each assembly file equals the hash printed for it at the ASSEMBLED and at the FINAL-VALIDATED marker, checked at verify time (v2.9, replacing the S3-LINT binding; trust as in §2.7);
- no reader call of a SINGLE run completes after produced(L).

Declared stage values, where present, must equal the derived ones. Otherwise the result is `R7-W`.

## 8. Statistics domain (Statistics; RC-3; HD-6; PF-14). Formulas unchanged

`estimate_v7 : Input → {STATISTICS-REJECTED(reason), STATISTICS-NOT-ESTIMABLE(reason, informational components), STATISTICS-VALID(τ̂, V̂, exact upper bound U (primary), conditional CI, zero bounds)}` (the statistics layer of §0). In the table below, "REJECT" abbreviates STATISTICS-REJECTED and "NOT-ESTIMABLE" abbreviates STATISTICS-NOT-ESTIMABLE.
- **REJECT** = invalid or tampered input.
- **NOT-ESTIMABLE** = valid input, but the requested estimand or variance is mathematically undefined. **Any undefined component of the frozen deliverable (τ̂, V̂, the exact upper bound U) makes the whole result STATISTICS-NOT-ESTIMABLE** (v2.5-S; the normal CI is conditional and informational otherwise); defined components may be reported as information only (DR-15).
- **An input outside the validated domain D never yields a number.**

| Rule | Behaviour |
|---|---|
| frame | the plan labels; sha256 = `frozen_record.frame_sha256`; missing or extra → REJECT |
| strata | keys ⊆ {HUB, EMPTY, MULTIROW, DECOMPOSED, SINGLE}; TIER-X is a reporting domain only (REJECT as a key); a disjoint and exhaustive partition, otherwise REJECT |
| membership | derived from the plan (MULTIROW = DECOMPOSED with row sources over more than one unit); a declared flag that differs → REJECT |
| rates | ∈ [0, 1], else REJECT (no cap). **Realized** n_h = round_half_up(rate · N_h); **π_h = n_h / N_h uses the realized n_h** |
| N_h = 0 | an **empty stratum**: it contributes nothing, and is **not** a NOT-ESTIMABLE trigger |
| n_h = 0 < N_h | τ(U) and p(U) NOT-ESTIMABLE (including when rate · N_h rounds to 0) |
| n_h = 1 < N_h | the stratum point estimate may be reported (information); variance and every combined CI are undefined, so the result is STATISTICS-NOT-ESTIMABLE |
| census | variance contribution 0 exactly |
| frozen record (ST11) | seed, **α (v2.5-S; ∈ (0, 1), else REJECT)**, spec sha, Python version, frame sha, per-stratum N_h / n_h / rate / members / samples. Its sha256 = the value **anchored in the freezing governance act**; otherwise REJECT |
| sample (ST6) | the sha256 of the **actual** sample argument = the frozen sample hash; a label outside the frozen sample, or any overlap → REJECT |
| zero bound | as in R6 per stratum; combined → NOT-ESTIMABLE if any n_h = 0 < N_h |
| **exact upper bound (v2.5-S, PRIMARY)** | per stratum: U_h(α_h) = the largest D with P(X ≤ d_h \| N_h, D, n_h) ≥ α_h (hypergeometric; exact rational arithmetic); census → d_h exactly; α_h = α / H′ over the H′ sampled strata (0 < n_h < N_h). **U = Σ_h U_h, and P(D ≤ U) ≥ 1 − α by the union bound.** Reported as `upper_bound_total` / `upper_bound_share` |
| **normal CI (v2.5-S, conditional)** | the normal 95% CI with FPC is reported as `ci95_share` **only if every sampled stratum has d_h ≥ 5 and n_h − d_h ≥ 5**; otherwise `ci95_share` = null and the interval appears under `ci95_informational` with its reason. Evidence: at SINGLE N = 1,700, n = 100 its exact coverage is 5.9% (D = 1), 45.5% (D = 10), 87.2% (D = 34) (B1 proposal D2) |
| partial-identification bounds | none in R7 (HD-6) |
| verification | exact enumeration of E[τ̂] and E[V̂] on small synthetic populations; **v2.5-S: the bound's definition and its coverage P_D(D ≤ U_h) ≥ 1 − α checked exhaustively on all small (N, n, D), and the Bonferroni combination checked exhaustively on two strata (T105–T109)** |

## 9. Reader changes (R7 byte mode only; historical modes unchanged)

1. The R7 grammar, the default-deny, and the plan path and hash check (§2.4).
2. **Self-describing header (FD-5′, defence in depth; the witness stays authoritative):**
   ```
   === S#### page k/n bytes a-b (content sha256 C; page sha256 P) run R batch B label L inv I ===
   <page>
   === END S#### page k/n ACK-xxxxxxxxxxxx ===
   ```
   `inv` = the reader-generated invocation id (§5.6). Nothing depends on READ-LOG state.

## 10. Verification

`p3b_s5_verify.verify` routes revision 7 to the R7 verifier (the composer, §0).
- The verifier returns **only** a batch verdict ∈ {BATCH-PASS, BATCH-FAIL, BATCH-UNDETERMINED} with per-predicate tags. It never emits a bare "PASS" and never a statistics or programme verdict.
- Revision 6 is rejected as superseded and revision 5 as withdrawn; the historical branch (< 5) keeps its historical output unchanged.

## 11. Acceptance test matrix (fresh synthetic fixtures; negatives through the production verifier; statistics through `estimate_v7`)

<!-- TESTS-BEGIN -->
| id | invariant | case | expected |
|---|---|---|---|
| T01 | U-B required | timeline point `source_id: null` | BATCH-FAIL R7-U |
| T02 | U-B required | timeline point without `source_id` | BATCH-FAIL R7-U |
| T03 | U-A registry | unknown S-id-bearing key (`x_notes: "S…"`) | BATCH-FAIL R7-U |
| T04 | U-B types | non-object timeline element | BATCH-FAIL R7-U |
| T05 | E anchoring | `semantic_evidence.d4` without a CONTRADICTION fact, or with a fabricated quote | BATCH-FAIL R7-E |
| T06 | E whole | `superseded_by_sources` without a LIFECYCLE fact, or non-WHOLE | BATCH-FAIL R7-E |
| T07 | U-K unique | duplicated `contradicted_by` entry | BATCH-FAIL R7-U |
| T08 | U-K unique | contradictory duplicate pair check (YES and NO) | BATCH-FAIL R7-U |
| T09 | U namespace | undeclared `OB####-R7-L03U09` directory | BATCH-FAIL R7-U |
| T10 | U namespace; W2 | legacy `-R2*` read after dispatch | BATCH-FAIL R7-U + R7-W |
| T11 | U namespace | unknown namespace (`-R8-`, `-R6-`) | BATCH-FAIL R7-U |
| T12 | W2 | forged label ownership | BATCH-FAIL R7-W |
| T13 | U binding | revision/contract-hash mismatch; revision `"7"` | BATCH-FAIL R7-U |
| T14 | W6 | fabricated READ-LOG line (correct page hash) | BATCH-FAIL R7-E |
| T15 | W6 | deleted READ-LOG line | BATCH-FAIL R7-E |
| T16 | W5/§7 | declared stage ≠ derived stage | BATCH-FAIL R7-W |
| T17 | E anchoring | a fact on an unwitnessed page cannot satisfy a claim (the only candidate fact is unanchored) | BATCH-FAIL R7-E [UNANCHORED] |
| T18 | W5 | back-dated agent-written timestamp | BATCH-FAIL R7-W |
| T19 | W8 | synthesis agent reader call | BATCH-FAIL R7-W |
| T20 | W2 | wrong batch | BATCH-FAIL R7-W |
| T21 | W2 | wrong run | BATCH-FAIL R7-W |
| T22 | W2 | wrong label | BATCH-FAIL R7-W |
| T23 | W4/W6 | refusal missing from the transcript (READ-LOG shows one) | BATCH-FAIL R7-W |
| T24 | W1 | transcript truncated (clean / mid-line) | BATCH-FAIL R7-W |
| T25 | W1/W3 | transcript corrupted (invalid JSON; edited page hash) | BATCH-FAIL R7-W |
| T26 | W1/U-K | duplicated transcript event | BATCH-FAIL R7-W |
| T27 | W1 | reordered transcript records | BATCH-FAIL R7-W |
| T28 | W3 | page-hash mutation | BATCH-FAIL R7-W |
| T29 | E anchoring | fact quote on an unwitnessed page | BATCH-FAIL R7-E |
| T30 | S frame | TIER-X as a stratum | STATISTICS-REJECTED |
| T31 | S domain | n_h = 0 < N_h | STATISTICS-NOT-ESTIMABLE |
| T32 | S domain | n_h = 1 < N_h | STATISTICS-NOT-ESTIMABLE (point estimate informational only) |
| T33 | S partition | overlapping strata | STATISTICS-REJECTED |
| T34 | S sample | forged frozen sample (injected label; matching caller hash) | STATISTICS-REJECTED |
| T35 | S rates | invalid rate (1.7; −0.1) | STATISTICS-REJECTED |
| T36 | S frame | incomplete frame | STATISTICS-REJECTED |
| T37 | S membership | declared multirow ≠ derived | STATISTICS-REJECTED |
| T38 | ALL | positive control: valid SINGLE + DECOMPOSED (≥ 2 units) + EMPTY batch with a synthetic witness; a valid frozen sample | BATCH-PASS; STATISTICS-VALID; PROGRAM-ACCEPTED |
| T39 | U-B required | missing required key other than `source_id` (`change_vs_previous`) | BATCH-FAIL R7-U |
| T40 | U-B forbidden | unknown key without an S-id | BATCH-FAIL R7-U |
| T41 | U-F1 discriminator | unknown discriminator (`resolution: "FOUNDX"`) | BATCH-FAIL R7-U |
| T42 | U-B cardinality | two timeline points with one `source_id` | BATCH-FAIL R7-U |
| T43 | U-F2 consumers | static: a consumer read set containing a META path | CONTRACT-FAIL (static) |
| T44 | R precedence | valid contradiction between undated / UNORDERED-BLOCK points (NOT-ESTABLISHED) | BATCH-PASS (boundary control) |
| T45 | R precedence | (vacuous since v2.9: agents declare no precedence; a declared precedence key in a closed element is an unknown key) | BATCH-FAIL R7-U |
| T46 | R relation | contradiction target not in the timeline | BATCH-FAIL R7-R |
| T47 | R relation | contradiction target = the source itself | BATCH-FAIL R7-R |
| T48 | R relation | contradiction target from another object | BATCH-FAIL R7-R |
| T49 | W8 | agent `cat` or Read of a corpus path | BATCH-FAIL R7-W (SEAL stop if hold-out) |
| T50 | W8 | unauthorized non-reader Bash (`ls`) | BATCH-FAIL R7-W |
| T51 | W8 | shell redirection write or read | BATCH-FAIL R7-W |
| T52 | W8 | Write outside the permitted run paths | BATCH-FAIL R7-W |
| T53 | W8 SEAL | tool call bearing a hold-out identifier or path | BATCH-FAIL R7-W + SEAL stop |
| T54 | W1 | missing transcript | BATCH-FAIL R7-W |
| T55 | W1 | missing harness count | BATCH-FAIL R7-W |
| T56 | W1 | zero-tool dispatch for a reading run | BATCH-FAIL R7-W (run FAILED) |
| T57 | W1 | resumed agent (two notifications) | BATCH-FAIL R7-W (RUN-INVALID) |
| T58 | W1/U-K | duplicate transcript for one agentId | BATCH-FAIL R7-W |
| T59 | W1 | incomplete dispatch at freeze | BATCH-FAIL R7-W |
| T60 | W7a | W_unit record removed from W_final | BATCH-FAIL R7-W |
| T61 | W7a | W_unit record modified in W_final | BATCH-FAIL R7-W |
| T62 | W7a | extractor or decoder hash changed between freezes (no joint re-derivation) | BATCH-FAIL R7-W |
| T63 | E anchoring | multiple occurrences: one witnessed → PASS; only an unwitnessed one → FAIL | BATCH-PASS / BATCH-FAIL R7-E |
| T64 | E anchoring | match only under a non-permitted normalization (case fold / NFKC) | BATCH-FAIL R7-E |
| T65 | E anchoring | cross-page quote, both contiguous pages witnessed by the owning run | BATCH-PASS |
| T66 | E anchoring | cross-page quote, one page unwitnessed | BATCH-FAIL R7-E |
| T67 | E anchoring | cross-page quote, pages witnessed by different runs | BATCH-FAIL R7-E |
| T68 | S domain | N_h = 0 stratum present | STATISTICS-VALID (an N_h = 0 stratum is not a trigger) |
| T69 | S domain | rate · N_h rounds to 0 | STATISTICS-NOT-ESTIMABLE |
| T70 | S anchor | frozen record internally consistent, anchor mismatch | STATISTICS-REJECTED |
| T71 | R+E combo | NOT-ESTABLISHED contradiction whose quote is on an unwitnessed page | BATCH-FAIL R7-E (R holds) |
| T72 | R summary | S4 RESTATES S3, S3 CONTRADICTS S1, S4 in `contradicted_by` (target S1) with its CONTRADICTION fact | BATCH-PASS (PF-1 positive control) |
| T73 | R one-direction | CONTRADICTS point missing from `contradicted_by` | BATCH-FAIL R7-R |
| T74 | R lateness | `later_*` entry without ESTABLISHED precedence (array order only) | BATCH-PASS (entry filtered; reported under `derived_positions.<label>.later_dropped`; v2.9) |
| T75 | R summary | summary entry (`later_refinement` / `rejected_by`) whose source is not a timeline point of the object | BATCH-FAIL R7-R |
| T76 | R summary; E whole | `rejected_by` entry whose referenced point is not WHOLE-FILE (inheritance) | BATCH-FAIL R7-E |
| T77 | V layers | BATCH-PASS for all batches, statistics NOT-ESTIMABLE (n_h = 1) | PROGRAM-ACCEPTED = false |
| T78 | V undetermined | witness archive absent, no other defect | BATCH-UNDETERMINED |
| T79 | V Kleene | one predicate F and another U | BATCH-FAIL |
| T80 | V output schema | verifier output containing a bare "PASS", or a statistics/programme verdict | CONTRACT-FAIL (static) |
| T81 | V layers | all batches BATCH-PASS, STATISTICS-REJECTED | PROGRAM-ACCEPTED = false |
| T82 | V layers | one batch BATCH-UNDETERMINED, STATISTICS-VALID | PROGRAM-ACCEPTED = false |
| T83 | V archive | archive present, digest mismatch | BATCH-FAIL R7-W |
| T84 | W8 I(run) | unit reads its own label's SLICE and the PLAN (entries in I(run), hashes match) | BATCH-PASS (FR-1 positive control) |
| T85 | W8 I(run) | synthesis reads an undeclared repository file | BATCH-FAIL R7-W |
| T86 | W8 I(run) | wrong-run input read: unit U01 reads U02's record file | BATCH-FAIL R7-W |
| T87 | W8 I(run) | wrong-label input read: synthesis L02S reads label L03's unit records | BATCH-FAIL R7-W |
| T88 | W8 I(run) | Read of a hold-out path | BATCH-FAIL R7-W + SEAL stop |
| T89 | U I(run) | frozen I(run) sha256 ≠ the input file's bytes at the freeze | BATCH-FAIL R7-U |
| T90 | W8 I(run) | the harness-displayed Read content ≠ the frozen file's bytes over the displayed range | BATCH-FAIL R7-W |
| T91 | W8 I(run) | Read of the agent's own persisted output, announced in its own tool_result; `persisted_outputs = ALLOWED` | BATCH-PASS (persisted positive control) |
| T92 | W8 I(run) | Read of another agent's persisted output, or `persisted_outputs = NONE` | BATCH-FAIL R7-W |
| T93 | W8 I(run) | DECOMPOSED L02 (U01, U02) → L02S reads U01 + U02 records, plan, contract, addendum; everything else valid | BATCH-PASS (FR-1 synthesis positive path) |
| T94 | W8 schema | static: the four capability classes are closed and disjoint; every tool call maps to exactly one class or to a violation | CONTRACT-FAIL (static) if violated |
| T95 | U I(run) | prohibited path in a prepared I(run) (hold-out / other label's slice / application code) | BATCH-FAIL R7-U (preparation failure; reported, not removed) |
| T96 | E input≠evidence | fact quote present only in an input file (slice / unit records), not on a witnessed reader page | BATCH-FAIL R7-E |
| T97 | W8 I(run) | I(L02S) mis-declared without U01's records; synthesis reads U01's records | BATCH-FAIL R7-W |
| T98 | U INV-LEX | META-only S-id mentions (known, read sources) in every v2.4 META location; claims, evidence obligations, reconstruction, precedence, lifecycle, frame and claim ids unchanged | BATCH-PASS (INV-LEX positive control) |
| T99 | U INV-LEX | unknown S-id (not in 02-FILES) in a META reason | BATCH-FAIL (G-01 / AUDIT) |
| T100 | U INV-LEX | hold-out S-id in META text | BATCH-FAIL (QUARANTINE; W8 SEAL) |
| T101 | R INV-LEX | S-id range in META text | BATCH-FAIL R7-R (S3) |
| T102 | E INV-LEX | the same S-id moved into an EVIDENTIARY location (`superseded_by_sources`) | BATCH-FAIL R7-E (judged as evidence: a claim is created) |
| T103 | U DC-1 | `escalations[*].field` = `timeline[<own S-id>].order`, SCHEMA-LIMITATION, without a SCHEMA-LIMITATION register record | BATCH-FAIL by G-09 only; U = T (the location is typed and satisfies the rule) |
| T104 | U DC-1 | `escalations[*].field` with a foreign S-id, several S-ids, free text, or a key outside {order, date_applies_to_file, change_vs_previous} | BATCH-FAIL R7-U |
| T105 | S v2.5-S | the exact upper bound equals its definition (largest D with P(X ≤ d) ≥ α) on all small (N, n, d); n = 0 → N | STATISTICS-VALID (bound as defined) |
| T106 | S v2.5-S | coverage: for every true D, P_D(D ≤ U_h(X)) ≥ 1 − α, exhaustive on all small (N, n) | STATISTICS-VALID (coverage ≥ 1 − α) |
| T107 | S v2.5-S | census → d exactly; d = 0 agrees with the R6 zero bound at the proposed sizes | STATISTICS-VALID (consistent) |
| T108 | S v2.5-S | Bonferroni combination of two sampled strata covers D₁ + D₂ with probability ≥ 1 − α, exhaustive | STATISTICS-VALID (coverage ≥ 1 − α) |
| T109 | S v2.5-S | d < 5 in a sampled stratum → `ci95_share` null, interval informational; d ≥ 5 ∧ n − d ≥ 5 → CI reported; α missing or outside (0, 1) | STATISTICS-REJECTED for a bad α; otherwise STATISTICS-VALID as described |
| T110 | E v2.6-DC3 | a file decided FALSE-HIT: not read, NOT-CONSUMED record, dispositions BINARY-DECIDED / all FALSE-HIT, no CONTRACT-DEVIATION | BATCH-PASS |
| T111 | E v2.6-DC3 | a file decided NOT-CONSUMED-ESCALATED: not read, NOT-CONSUMED record, dispositions NOT-CONSUMED-ESCALATED / all ESCALATED, CONTRACT-DEVIATION naming it; affected GENUINELY-UNDEFINED absences ESCALATED | BATCH-PASS |
| T112 | E v2.6-DC3 | a disposition ≠ its decision (either direction) | BATCH-FAIL R7-E |
| T113 | E v2.6-DC3 | NOT-CONSUMED-ESCALATED without a CONTRACT-DEVIATION escalation naming the file | BATCH-FAIL R7-E |
| T114 | E v2.6-DC3 | an unread required file with no decision (no header binding) | BATCH-FAIL (historical G-04) |
| T115 | U v2.6-DC3 | decisions file bytes ≠ `r7_binary_decisions_sha256` | BATCH-FAIL R7-U |
| T116 | U v2.6-DC3 | the frozen plan omits the derived `binary_decisions` | BATCH-FAIL R7-U (plan ≠ derivation) |
| T117 | U v2.6-DC3 | a decision on a file the reader would NOT refuse (text bytes) | BATCH-FAIL R7-U (reader/verifier disagreement) |
| T118 | U v2.6-DC3 | a required binary file without a decision | BATCH-FAIL R7-U (missing decision) |
| T119 | U v2.7 | every label's SLICE-VIEW present, equal to `view(slice)`, bound in I(run) | BATCH-PASS |
| T120 | U v2.7 | a SLICE-VIEW with one altered byte | BATCH-FAIL R7-U (view ≠ view(slice)) |
| T121 | U v2.7 | a label's SLICE-VIEW missing | BATCH-FAIL R7-U (missing view) |
| T122 | U v2.8(a) | two register-bearing labels whose records carry `<B>-R7` with n = 1000·L + k | BATCH-PASS |
| T123 | U v2.8(a) | an object or a register record carries the dispatched run id | BATCH-FAIL (historical G-07 provenance ids) |
| T124 | U v2.8(a) | two final runs each number their records from 1 | BATCH-FAIL (historical G-07 repeated ids) |
| T125 | U v2.8(a) | a record n outside its label's range that collides with nothing | CONTRACT-FAIL (assembly refused, R11; the verifier alone cannot detect it) |
| T126 | R v2.8(b) | the assembly written by `orchestrate assemble` from the final runs' outputs | BATCH-PASS |
| T127 | R v2.8(b) | the EMPTY object equals Annex E (Tier Z; Tier U ROW-0/3/4; hub EMPTY with LOAD escalations) | BATCH-PASS |
| T128 | R v2.8(b) | a register or P1-gap record naming a label other than its run's owner (including an EMPTY label) | CONTRACT-FAIL (assembly refused, R3′) |
| T129 | W v2.8(b) | the assembly bytes ≠ the hashes printed at the ASSEMBLED marker | CONTRACT-FAIL (freeze-final refused); at verify time BATCH-FAIL R7-W (W5 assembly binding, v2.9) |
| T130 | R v2.8(c) | an in-checklist EMPTY label with `checklist_examined` 1..23 and the VACUOUS disclosure | BATCH-PASS |
| T131 | R v2.8(c) | an in-checklist EMPTY label without the full 1..23 | BATCH-FAIL (historical G-09) |
| T132 | U v2.8(d) | attempt 2 after a governed retirement, Legacy(B) re-frozen | BATCH-PASS |
| T133 | U v2.8(d) | a retired attempt unlisted, not re-frozen, edited or partly deleted | BATCH-FAIL R7-U (namespace) |
| T134 | W v2.8(d) | attempt 2 dispatched in attempt 1's orchestrator session | BATCH-FAIL R7-W (W2) |
| T135 | U v2.8(d) | a new attempt after any VERIFIED entry, beyond M = 4, or for class H, D, S or U | CONTRACT-FAIL (state refused) |
| T136 | U v2.8(f) | a hub run displaying exactly R(run) | BATCH-PASS (coverage reported COVERED) |
| T137 | U v2.8(f) | a hub run displaying no DIMENSION record | BATCH-PASS (coverage reported NOT-COVERED; report-only) |
<!-- TESTS-END -->

The matrix also runs the re-audit's MATERIAL reproductions in R7 form: P10/P10b/P10c, E11a–c, R-*-tsum/-sup, EM13/14, ST3–ST7.

**v2.9 tests.** The tests of H1(a)/(b)/(c), the H3 seal, anchor typing and parse robustness, B1–B5 and the CONTRACT-WINS rows run in the engineering suite. Their matrix ids and rows are assigned by the H4 two-way reachability test (OPEN-11, group C2), not here.

## 12. Design-freeze decisions (human)

| # | Decision | Proposal / status |
|---|---|---|
| **FD-1′a** | the one-directional constraints CONTRADICTS ⇒ ∈ `contradicted_by` (target = predecessor) and RETRACTS ⇒ ∈ `rejected_by` | adopt (§4.1.3) |
| **FD-1′b** | the list assignment for later points: RESTATES → `later_support`; EXTENDS, NARROWS, CHANGES-* → `later_refinement` | **FROZEN (G-LOG-0088): EXTENDS → `later_refinement`.** A relationship classification, not a truth judgment; EXTENDS is never SAME, RESTATES, corroboration or canonical identity |
| **FD-1′c** | the lateness tightening: `later_*` requires ESTABLISHED precedence (§4.1.5) | adopt, or rule otherwise |
| **FD-2′** | contradiction schema `{source_id, contradicts}`; relation ≠ precedence; precedence from A.10 dated positions only; no STEP-NUMBER precedence | adopt (§4.2) |
| **FD-3′** | SUPERSEDED-bearing lifecycle ⇔ a non-empty `superseded_by_sources` | adopt (§4.3) |
| **FD-4′** | a preservation archive outside the repo; read-only; retained until P7 closes; a named location | **FROZEN (G-LOG-0088): `~/knowledgeos-witness-archive/`.** Verified outside git, writable, on persistent storage (btrfs on LUKS, `/home`); a single local disk, so persistent but not backup-redundant. Preservation, not trust; valid only when it matches the freeze digests |
| **FD-5′** | the self-describing R7 header with the reader-generated `inv` | adopt |
| **FD-6′** | F1 registry sovereignty + F2 consumer conformance, replacing the rule of force | adopt (§3.2) |
| **FD-7′** | the W1 decision table; background dispatch; **no agent resumption in S5** | adopt (§5.2) |
| **FD-8** | W8 execution-capability closure, with the SEAL stop; orchestrator-pre-created run directories | adopt (§5.5) |
| FD-9 | minimum quote length | **not adopted** (G-LOG-0086) |
| **FD-10** | the layered verdicts (DR-15): BATCH-PASS / STATISTICS-VALID / PROGRAM-ACCEPTED; no bare PASS | adopt (§0) |
| **FD-8′** | W8 with the fourth capability *Read of I(run)* (the bounded, frozen, hash-bound input manifest; §5.5, §5.8), per the human decision G-LOG-0087 (Option A). This supersedes the FD-8 wording | decided (Option A); freeze pending |

**Freeze status (G-LOG-0088):** every FD above is **FROZEN** as recorded. FD-1′c (`later_*` requires ESTABLISHED precedence) knowingly tightens rev3. FD-9 is not adopted.

## 13. Carried over / changed / dropped

| Item | Status |
|---|---|
| **Carried over from R6** | plan derivation and hash; the reading rule's exempt class set; S1 (exact tokens, quotes in bytes, register + OTHER escalation); S2; S3 over object + register + P1-gap **with the canonical `SID_RANGE` matcher and normalized pointer matching** (replacing `RANGE6`; m5/m6), **run by the verifier; there is no agent lint report (v2.9)**; EMPTY full checks; the frozen statistical specification text; the ML boundary; the exposure/SEAL logic (now enforced through W8). The R6 claim-evidence and S3-LINT paths stay R6-only (v2.9) |
| **Changed** | claims (discovery + validation + registry); runs (total namespace + legacy digest); execution facts (witnessed); stages (derived); facts (byte-exact anchoring); statistics (domain-enforced); summary relations (object-level); contradiction (a relation plus computed precedence). **v2.9:** the agent-output annex (§3.5); claims searched by the verifier (no claim map); the assembly bound by the witness (W5); seal scope (Write content only); must-copy anchor typing; parse robustness ([PARSE], tool-artifact refusal); verifier-derived precedence, position, edge class and `test_plan_sha256`; `later_*` lists are candidates, filtered and reported. **Predicate changes (CONTRACT-WINS):** element closures (rows 7a, 30a); FRR duplicate keys (8); restricted quote strip for S3, G-12 and G-01 (11, 11b); quote/step by class (14); exact `timeline_summary` keys (17); `rejected_by` WHOLE-FILE (19); CONTESTED d4 for every relation (20); `superseded_by_sources` position no longer an agent field (22); S2 over the birth basis (23); enums 31a–31d and 32a–32e; formats (34); pair-check anchoring (37); the one pointer list (10). Acceptance-matrix rows amended by these changes: **T45** (declared precedence: vacuous since v2.9, a declared precedence key in a closed element is an unknown key, BATCH-FAIL R7-U instead of R7-R) and **T74** (`later_*` entry without ESTABLISHED precedence: BATCH-PASS with the entry filtered and reported under `later_dropped` instead of BATCH-FAIL R7-R; OPEN-3, P-14). The disposition method NOT-CONSUMED-ESCALATED is admitted at R7; STAGE-2A-2B is inadmissible in effect (no permitted Stage-2A scan), its enum-level removal is PENDING (D-12). The agent-facing schema string of `p3b_s5_prepare` still names `test_plan_sha256 (if TEST-DEFINED)` and is not edited; under v2.9 it is not an agent field (P-13) |
| **Dropped as authorities** | READ-LOG, R6-PROVENANCE, RUN-MANIFEST times, declared stage times, and the prose "rule of force". **Removed as agent artifacts (v2.9):** claim-evidence, S3-LINT, acknowledgement tokens, `test_plan_sha256`, `edge_class`, `superseded_by_sources[*].position` (optional, ignored), RUN-MANIFEST |

## 14. ML boundary (unchanged; no ML in R7)

**No ML in:** source observation, witness creation, evidence classification, claim enumeration, provenance, reading state, estimator input, or any verdict (BATCH-*, STATISTICS-*, PROGRAM-ACCEPTED).

**Future interface (post-adjudication only):**

> verified/adjudicated S5 data → candidate retrieval → uncertainty ranking → anomaly detection → review prioritization → human adjudication → labelled data.

**ML optimizes review cost, not truth determination.** It never determines truth, identity, equivalence, evidence, provenance, births, edges, estimator inclusion, any verdict (BATCH-*, STATISTICS-*, PROGRAM-ACCEPTED), canonicalization or theory.

## 15. Activation checklist (human acts; NOT performed)

1. Design freeze (§12).
2. Implementation and engineering verification.
3. ONE narrow independent R7 audit (HD-9).
4. Human acceptance.
5. Binary pre-classification and the 12 per-file decisions.
6. Freeze the sample parameters and seed (anchored).
7. Manifest regeneration: revision 7, the addendum sha, `r7_plan_sha256`, `legacy_ledger_sha256`.
8. The S5 EXECUTION AUTHORIZATION.

## 16. Design-repair decisions (DR; G-LOG-0086)

| DR | Closes | Decision |
|---|---|---|
| DR-01 | PF-1 | summary relations are object-level; membership + inheritance + one-directional class constraints; no equality (§4.1) |
| DR-01b | PF-1 | `later_*` requires ESTABLISHED precedence (a semantic tightening; FD-1′c) |
| DR-02 | PF-2 | contradiction relation ≠ temporal precedence; precedence computed from A.10 dated positions; never array, list or `source_id` order (§4.2) |
| DR-02b | PF-2 | STEP-NUMBER is not used for precedence (rev3 §14.4c limits it to within-series ordering and excludes it from temporal scope) |
| DR-03 | PF-3 | discovery (A) ≠ validation (B); missing keys are validation failures (§3.1) |
| DR-04 | PF-4 | registry sovereignty F1 (value-discriminated, closed enums) + consumer conformance F2; the rule of force is withdrawn (§3.2, §3.4) |
| DR-05 | PF-5 | W8 execution-capability closure; SEAL carried forward; orchestrator-pre-created run directories (§5.5) |
| DR-06 | PF-6 | the W1 completed-dispatch decision table; no agent resumption in S5 (§5.2) |
| DR-07 | PF-7 | W7a witness monotonicity (§5.7) |
| DR-08 | PF-8 | byte-exact anchoring by offset and interval containment; cross-page contiguity and same run; only N-WS normalization, with an offset map (§6) |
| DR-09 | PF-9 | a neutral transcript syntax decoder; no dependency on V1.2.4 (§5.6) |
| DR-10 | PF-10 | reader-generated invocation id; a convenience join key only (§5.6, §9) |
| DR-11 | PF-11 | the archive is preservation, verified by committed digests (§1) |
| DR-12 | PF-12 | truth strata; execution truth ≠ semantic truth (§1) |
| DR-13 | PF-13 | five bounded contexts; the verifier composes predicates only (§0) |
| DR-14 | PF-14 | REJECT vs NOT-ESTIMABLE; N_h = 0 empty stratum; π_h from the realized n_h (§8) |
| DR-15 | freeze-readiness clarification (no new scope) | no bare PASS: BATCH-PASS := U ∧ W ∧ E ∧ R (strong-Kleene three-valued: BATCH-PASS / BATCH-FAIL / BATCH-UNDETERMINED); STATISTICS-VALID := S (VALID / NOT-ESTIMABLE / REJECTED; any undefined component of τ̂, V̂ or the CI ⇒ NOT-ESTIMABLE); PROGRAM-ACCEPTED := ∀b BATCH-PASS(b) ∧ STATISTICS-VALID, a mechanical precondition for, never the act of, governance acceptance; failure tags = predicate letters (R7-U/W/E/R/S); the object schema is written Σ; tests T77–T83 (§0, §8, §10) |
| DR-16 | freeze-readiness clarification (no new scope) | W1 reason codes: distinct machine-testable failure states; truncation is a cause observed as COUNT-MISMATCH (clean) or PARSE (mid-line) (§5.2) |
| DR-17 | FR-1 (Option A, G-LOG-0087) | W8 gains a fourth disjoint capability, *Read of p ∈ I(run)*. `RunInputManifest` (Universe) is frozen at dispatch, hash-bound, with closed categories (CONTRACT, ADDENDUM, PLAN, SLICE, UNIT-RECORDS for the same label's synthesis, DECLARED-SYNTHESIS-INPUT) and hard prohibitions (`R7-U`, reported, never removed). Persisted tool outputs form the only runtime-membership class: the rule is frozen at dispatch and membership is witnessed (announced by the harness in the same agent's own transcript). The `read-input` witness event is distinct from the reader's `read`. Input reads are never evidence. Enforcement is by the witness (hooks are optional defence in depth). Tests T84–T97 (§5.5, §5.6, §5.8, §6) |
| DR-18 | NDB-1, DC-1 (v2.4, G-LOG-0089) | three META rows for the rev3 free-text locations (`absences.<dim>.reason`, `stage2_dispositions[*].reason`, `timeline[*].historical_position`); `escalations[*].field` META with the own-object self-reference rule; INV-LEX (§3.0); the META type line states the per-row rule reading. No EVIDENTIARY, DERIVED or QUOTE row is added; no consumer, predicate or composer rule changes. RI-1 (incomplete input reads under the harness token cap) is DEFERRED, not accepted. Tests T98–T104 (§3.0, §3.3) |
| DR-19 | B1 D2 (v2.5-S, G-LOG-0093) | the primary statistical statement becomes the exact finite-population upper bound (per stratum at α/H′, Bonferroni-combined over the H′ sampled strata); α is part of the frozen record; the normal CI is reported only when every sampled stratum has d ≥ 5 and n − d ≥ 5, otherwise informational and never a NOT-ESTIMABLE trigger. The point estimate, variance, domain D, REJECT and NOT-ESTIMABLE rules are unchanged. Statistics context only. Tests T105–T109 (§0, §8) |
| DR-20 | DC-3 (v2.6-DC3, G-LOG-0099) | decided binary files: the hash-bound decision records reach agents through the frozen plan (`binary_decisions`) and the verifier through the header binding; a conforming decided file is covered (G-04 read requirement; for FALSE-HIT also the reading-rule, census and READ-COVERAGE exemptions); dispositions must equal the decision (B-form: all 12 decisions honoured); the disposition method `BINARY-DECIDED` is added for FALSE-HIT files; undecided unread files and reader calls on decided files still FAIL. Freeze 1 and the Freeze 2 frame are unchanged. Tests T110–T116 (§6.1) |
| DR-21 | EG-2 (v2.7, G-LOG-0104) | RI-1 mitigation: a lossless, deterministic multi-line SLICE-VIEW per label (one line per JSON leaf; string chunks ≤ 1,000 characters; lines ≤ 8,000); the closed I(run) category `SLICE-VIEW` is added; agents page the view (≤ 25 lines per Read); the Universe check requires view bytes = `view(slice)` and a lossless parse, else `R7-U`. Evidence, reading rules, statistics and both freezes are unchanged. Tests T119–T121 (§5.8, §5.9) |
| DR-22 | the v2.8 package (a)–(g), G-LOG-0106 | (a) record identity: record run_id `<B>-R7`, n = 1000·L + k, EG-5b (§2.6) · (b) the assembly by the tool inside the ASSEMBLED marker and the EMPTY object EMPTY-OBJECT v1, EG-5 (§2.7, Annex E) · (c) vacuous examination of in-checklist EMPTY labels (§2.7) · (d) attempts: governed crash-safe retirement, pre-registered retry policy, M = 4, W-SYS, EG-6 (§2.8; §2.3/§2.4 amended) · (f) hub required view lines R(run), coverage report-only, EG-3 (§5.9a). Part (e) (the EP-01 binding) and part (g) (§21/H-06 under R7, EG-10 runbook step) are governance/tool acts outside this text (G-LOG-0106). The verifier and the reader are unchanged; the freezes, frame, sample and estimands are unchanged. Tests T122–T137 |
| DR-23 | the v2.9 package (S5 canary evaluation, G-LOG-0108 → G-LOG-0110/0111; adopting entry at G3) | fork H: H1 (derive or remove: ack tokens, S3-LINT, claim-evidence, contract/manifest shas exposed, precedence and position, edge_class, test_plan_sha256); H2 (contract-first annex §3.5, G1.5 adjudication); H3 (seal scope, must-copy anchor typing, parse robustness, birth-claim enumeration and META rows, cause mapping §2.8b, method enum); H4 (testability; the reachability test is built, `7b1c3da84`, and the rows it reported uncovered are closed by C3, `73d263f7b`); H5 (prompt pointer lines); §2.8a disclosed re-registration ((a) canary retry exception, (b) S5-wide predicate). `later_*` entries without derived ESTABLISHED precedence are filtered (FD-1′c's consequence relaxed from R7-R, disclosed). Frame, sample, estimands, M, the stop threshold and both freezes are unchanged |

## Annex E — EMPTY-OBJECT v1 (v2.8(b)(c), G-LOG-0106)

The EMPTY object's field table is fixed by reference to the reviewed and approved working papers. They are hash-bound here:
- `audit-p3b/eg5/EG5-SPEC-A.md` §3 (the field-by-field construction), sha256 `650d83171b3a0e51caf6c960407f670fa65ee729b0774b13aef5c68b64cc18a5`;
- as amended by `audit-p3b/eg5/EG5-SPEC-A-v2.md` §3 (`author_role`, `generation_parameters` including the rule and mode), sha256 `b97960d0479dd05deb372754bf24f096a409cd2147a0b203a64c7f68a125c57a`;
- and by `audit-p3b/eg5/EG5-SPEC-A-v3.md` §3 (the `checklist_examined` and `generation_parameters.checklist` rows), sha256 `ab9c9f5b7bd230540b8164ad9e4fc4980bc166f51f0d4700ba460a96b0632a38`.

The tool constant `EMPTY_OBJECT_V1` in `scripts/p3b_s5_r7_orchestrate.py` implements exactly this table. T127 compares the tool's output with the golden objects derived from it.

