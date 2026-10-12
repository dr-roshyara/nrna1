# Theory-track protocol — DRAFT v1 (bounded chronological theory recovery over the discovery population)

## Change log v0 → v1

v1 answers the independent review of v0 (PASS WITH REQUIRED CORRECTIONS). v0 (sha256 `c430993931c376fb…`) is the reviewed version and stays unchanged.

| # | Review item | Change | Section(s) |
|---|---|---|---|
| 1 | The O1 act text (GL l.2010) covers this activity, so "O1 stays in force for every other activity" was contradictory | The track is named **O3c**, a new option alongside the ETR options. T-0 now carries act text that carves O3c out of D-ETR-1 = O1 for the named manifest. The G-LOG-0125 "Not chosen" record and "D-ETR-2..4 apply to O3 only" are noted | §0, §2.5, §10 T-0 |
| 2 | Dropping O3a's §9E.1/§9E.2 controls was silent | Stated explicitly as a deviation from O3a | §1, §2.5, §10 T-1 |
| 3 | The H-19 route needs S5b to cite track records, which channel 5 and option (i) forbid | The route is conditional on option (ii). Under (i), no track-originated prediction exists. T-4 reworded | §6, §10 T-4 |
| 4 | Reading order depended on a reading result | Order is fixed in the manifest from file-level conditions only. A failed date confirmation later re-labels the file UNORDERED; it is never re-sequenced | §2.4 |
| 5 | Proposals are not refutable claims | L6 and REFUTED-IN-CORPUS apply only to DESCRIPTIVE/EMPIRICAL assertions. Contradictions of proposals stay §14.3 change records. The PRIMARY class comes from the frozen `provenance` field | §3, §4, §5 |
| 6 | The pilot could not decide anything | Added a pre-registered decision rule, a blind mechanical claim-matching procedure, and the anchor-fidelity denominator | §8 |
| 7 | Reviewer reads (OP l.226) | T-7 names and authorizes every read: both worker replicates and each reviewer | §8, §10 T-7 |
| 8 | D-ETR-4 wording; exposure to hold-out terms | Reworded. Hold-out-term overlap handling is added as a human choice | §2.3, §6, §10 T-5 |
| s1 | "method-independent reproduction" | Now "different reading unit, same model; not an independent method" | §9 |
| s2 | G-LOG-0138's premise "S5 kept as independent corroboration" | Flagged as unattainable (reproduction only) | §1, §10 T-0 |
| s3 | L2 size bounds | Pre-registered, with a recorded reason | §5 |
| s4 | Checking the formalisation | Independent re-formalisation for claims at L3 or beyond. The share of RESEARCHER-CONSTRUCTED symbols is always reported | §5 |
| s5 | §2.1 wording | Now: no agent or session sees hold-out material; only the seal filter lists it | §2.1 |
| s6 | "Two non-equivalences" listed three | Fixed | §1 |
| m | Minimality | Model 0 competitor and `lifecycle_stage` ≥ ANALYSED are required only from L2 onward. The structural fields may be deferred under T-3(b) | §4, §8 |
| O | v0 OPEN points | #4–#7, #11, #14, #15 and #17 closed with citations. The rest stay human decisions. New points added | §OPEN |

## 0. Status and provenance

| Field | Value |
|---|---|
| Status | **DRAFT v1. It decides and authorizes nothing.** Written under G-LOG-0138 (GL l.2182-2191). No corpus content, data file, ledger, hold-out list, S5 output or F-Series material was read to write it |
| In force now | D-ETR-1 = O1. Its act text is: "Theory recovery follows S5a/S5b (P3b §9D/§9E) and G-LOG-0028 after S5b; **no early corpus reads**" (GL l.2010). It also holds OMQ-14 = per-label (GL l.403). Both stay in force until a separate act (GL l.2189) |
| Relation to the ETR options (FACT) | G-LOG-0125: "Not chosen: O3a, O3b (early reads; would reverse OMQ-14, G-LOG-0017), O4. D-ETR-2 to D-ETR-4 do not apply (O3 only)" (GL l.2011). This track is an early read, so it falls under O1's "no early corpus reads". It is therefore named **O3c**, a new option: bounded early reads by a track separate from P3b, with no controls (§2.5). Choosing O3c makes the D-ETR-2..4 analogs applicable again (§10 T-2 to T-4) |
| Frozen and unchanged | prereg_v2 (GL l.2171-2180); ADD v1.5 and seal HS-3d32dd44d162 (GL l.387-391, G-LOG-0018); P3b v1.7; ARCH v1.2; `p3b_read_source.py`; every production ledger |
| Labels | **FACT** = cited text · **DERIVED** = follows mechanically from cited facts · **INFERENCE** = drafter's judgement · **OPEN/HUMAN** = for the human to decide |
| Abbreviations | GL = PROD `P3B-GOVERNANCE-LOG.md` · P3b = `prompts/20260924_2311_p3b-phase1-continuation-protocol-v1.7.md` · ADD = `prompts/20260924_1625_p3b-H19-holdout-addendum-v1.5.md` · ARCH = `prompts/KNOWLEDGEOS-RESEARCH-ARCHITECTURE.md` · OP = `prompts/S-SERIES-OPERATING-PROTOCOL.md` · ETR = `audit-p3b/etr-decision/TRACK-A-AUTHORIZATION-PACKAGE-v3.md` · LDG = `research/RESEARCH-LEDGER.md` · RDR = `scripts/p3b_read_source.py`. All paths except GL are relative to `docs/knowledgeos/chronological-read/` in W |

## 1. Question and scientific objective

**Question.** Within one bounded, mechanically chosen chronological thread of the discovery population: which candidate laws, invariants, distinctions and transition rules does the material state? How did they change over dated time? Which of them survive formalisation and attack?

**Objective (INFERENCE).** Decide early, with a pre-stated test (§8, pilot decision rule), whether the corpus states theory content that can be formalised and attacked well enough to justify continuing before S5a/S5b. The track is the "Corpus → Reconstruction" layer of G-LOG-0028 (GL l.576-594), started early on a bounded scope. The synthesis charter still comes after S5b (GL l.596).

**What the track can establish (DERIVED from ARCH l.392-426; P3b l.1359-1377):**
- RA-15 status A: the source says it, as a verbatim quote.
- RA-15 status B: the extraction is faithful in context, through an independent reviewer.
- RA-15 status C: consistency, or inconsistency, with the other surviving thread claims.
- REFUTED-IN-CORPUS, for DESCRIPTIVE/EMPIRICAL assertions only (§5).
- Unsatisfiability, vacuity or entailment **relative to a formalisation**.

**What it cannot establish:**
- RA-15 status D. One thread fails the same-programme, synthesis and shared-evidence tests (ARCH l.418-424).
- SUPPORTED-IN-CORPUS. That needs N_support independent PRIMARY sources and a DIFFERENTIATED control comparison (P3b l.1365).
- **Discovery or recurrence claims.** The track runs no §9E.1 generators and no §9E.2 matched, blinded controls. This is an explicit deviation from O3a, which required them (ETR l.53); see §2.5.
- Any §13.9b level above PATTERN-OBSERVED (P3b l.1383-1389).
- Any verdict (§9).

**G-LOG-0138's premise "S5 kept as independent corroboration" (GL l.2187) cannot be met (DERIVED, §9).** S5 reads the same discovery sources with the same model family. It gives **reproduction** under a different reading unit, not independent corroboration in the RA-15 sense (ARCH l.424).

**Three non-equivalences, binding on every output:**
1. A recovered **stated** theory is not a validated theory.
2. A corpus claim is a claim about what the authors proposed, not a domain law. The corpus is brainstorming material (OP l.15; LDG l.5).
3. A consistent formalisation shows only that the proposal is coherent **as formalised**.

## 2. Scope and population

1. **Discovery population only** (GL l.391; ADD §1 l.28-36).
   - The census is 2,767 rows. The discovery files are 2,734 (GL l.417).
   - **No agent and no session sees hold-out material.** Only the seal filter, a script reading the seal lists, enumerates it (ADD §5 l.152). Track outputs never name, list or count hold-out items. The one exception is the count-only option of §2.3, which is a script output.
2. **Content access.**
   - CONTENT bytes come only through `p3b_discovery_io.discovery_resolver()` (GL l.419; RDR l.2-3, l.130).
   - Agents never receive `02-FILES.jsonl`, `03-CONTRIBUTIONS.jsonl`, `_derived.json` or any S3/S3b output, because these hold hold-out records in clear text (ADD l.137-141).
   - Only `status = CONTENT` files enter a manifest. The 12 FIREWALL-LIMITED files are never read (P3b l.226, l.244-245).
   - A script builds the manifest from frozen artifacts behind the seal filter. Agents receive the manifest only.
3. **Thread definition (mechanical, pre-registered).**
   - A thread is a predicate over frozen-artifact fields, under the §13.10a X rules: no hand list, no identifier regex, at most one id-valued atom (P3b l.1447-1457).
   - The family is **HUMAN #1**: (T-a) the CONTENT sources of one discovery P2a group, which does not cross the split (ADD l.129); or (T-b) the dated discovery files of one calendar window.
   - Selection is a seeded draw among size-eligible threads, or a declared frozen-field predicate. It is fixed before any read and never made by inspecting content.
   - The pilot excludes threads with a Tier-X label (P3b l.816-817).
   - **Hold-out-term overlap (HUMAN #13; FACT, ADD l.288-289).** Hold-out A.4 terms occur in 124 discovery files. Reading whole files raises exposure to them compared with per-label reading (INFERENCE). Options for the manifest script, which uses the seal lists and names nothing:
     - (x) exclude such files from the thread;
     - (c) include them and report only the count;
     - (r) include them, with the residual stated.

     Option (x) adds a selection bias, which is then stated.
4. **Chronology (P3b A.10 l.2950-2970; §14.2 l.1540-1555; §14.4c l.1604-1612).**
   - **The order is fixed in the manifest before any read, from file-level conditions only.** "Dated file" means `best_historical_date_basis = EXPLICIT`, `order_evidence ≠ SOURCE_ID`, and `mtime_block` not matching `^BULK-`.
   - Dated files are read in ascending date. Ties are in ascending manifest index; this convention is not evidence, and tied files are UNORDERED with respect to each other.
   - The other files follow as the **UNORDERED annex** (HUMAN #2: read or not).
   - A dated position also requires `date_applies_to_file: CONFIRMED` (P3b l.1604-1608). A dated file that fails this check after reading is **re-labelled UNORDERED, never re-sequenced**. Its claims cannot support or refute order-dependent claims.
   - Of 2,779 files, 916 meet the file-level conditions and 1,612 are MTIME-only (P3b l.1608-1611).
5. **Deviations, stated exactly for the human.**
   - **(a) OMQ-14.** OMQ-14 = per-label: a label's rows in order, plus whole-file reading of birth, change and contradiction sources (GL l.403; P3b l.646-649). The track reads **whole every source of a pre-registered thread manifest, in manifest order**. This applies to the track only and to the named manifests only; S4, S5, S5a and S5b are unchanged. It is not the corpus-wide re-read (P3b l.2153). It does not regenerate P1, P2 or P3a (D-04, P3b l.2181).
   - **(b) O1.** The track is an early corpus read, which O1 excludes (GL l.2010). It needs the carve-out in T-0.
   - **(c) O3a.** O3a was "a bounded one-thread pilot … §9E.1/§9E.2 controls applied; the firewall of §3", reached through a P3b amendment (ETR l.53, l.71). O3c keeps the bound, the discovery-only scope, the reviewed manifest and the firewall. It **drops the §9E.1 generator register and the §9E.2 controls**. In exchange, it makes no DISCOVERY, recurrence or SUPPORTED claim (§1).
   - **Route (HUMAN #3, decided with T-0/T-1).** This act alone, or a P3b amendment. The documents favour an amendment: ETR names it for O3a (l.71), and P3b change control is §26.
6. **Out of scope:**
   - hold-out material;
   - S5 outputs, ledgers, slices and witness archives (OP l.226);
   - every `*.jsonl` data file other than through the manifest script (GL l.2040);
   - F-Series and F-lane material (P3b l.1524);
   - external theory as evidence (P3b l.1520).

## 3. Reading method

Claim extraction, not narrative. Per source, the worker records only the following.

| Per source | Content |
|---|---|
| `source_ref` | S-id (track-internal) and the content sha256 (RDR l.13) |
| `manifest_index`, `position` | position is a date, UNORDERED or UNDATED, with `date_basis` and `date_applies_to_file` (P3b l.1559-1563) |
| `provenance_class` | copied **by script** from the frozen `02-FILES.jsonl` field `provenance` ∈ {PRIMARY, SECONDARY-SYNTHESIS, PROVENANCE-UNRESOLVED} (P3b l.227, l.244-249). Never set by an agent |
| `whole_file_read` | every page 1..N logged with its page hash (RDR l.18-21 pattern) |
| `claims[]` | see below |
| `reviewed_marker` | always present. A source with no content gets only `NO-THEORETICAL-CONTENT` (P3b l.1347-1350) |

| Per claim | Content |
|---|---|
| `statement` | in the source's terms. New terms follow RA-9 (ARCH l.186-201) |
| `anchor` | a verbatim quote with page number, page sha256 and char offsets. No anchor, no claim |
| `claim_form` | DEFINITION · DISTINCTION · INVARIANT · TRANSITION-RULE · GENERALISATION · ORDER/STRUCTURE · CONJECTURE (cf. P3b l.1231-1233) |
| `assertion_type` | **DESCRIPTIVE/EMPIRICAL** (asserts something about what is or was the case) · **NORMATIVE/DESIGN** (proposes or prescribes how the system should be) · **DEFINITIONAL**. Assigned by the worker; checked by the reviewer |
| `modality` | asserted · proposed · questioned · rejected |
| `change_vs_previous` | the closed §14.3 vocabulary, descriptive only (P3b l.1566-1568) |
| `corrections` / `contradictions` | links with quotes. Never rewrites (RA-2, RA-5; P3b l.640-644) |
| `hindsight_flag` | set when a reading depends on a later source (P3b l.1239) |

Formalisation (§5) starts only after the batch's extraction is persisted, hashed and reviewed (P3b l.1438-1441 analog).

## 4. Claim register (extension of §13.6, never a second schema)

**Rule (ETR l.45; GL l.2012).** Use the §13.6 core (P3b l.1283-1288) and the existing kinds OBSERVATION, HYPOTHESIS and STRUCTURE-CANDIDATE (l.1193-1216). Add **one profile, `TRACK`**. The instance lives under the track run root only and is never appended to `P3B-RESEARCH-REGISTER.jsonl`.

| Field | Source |
|---|---|
| §13.6 core fields | unchanged |
| `falsification_condition`, `validation_question`, `competing_hypotheses[]`, `contradicting_evidence[]` with its search record, `temporal_scope` (A.10, computed) | §13.6 profile (l.1299). **`competing_hypotheses[]` includes a null/Model 0 reading (OP l.176-186) for every claim that reaches L2 or beyond** |
| §13.11 formal fields | l.1467-1508 |
| **TRACK profile** | `thread_id` + manifest sha256 · `assertion_type` · `definitions[]` · `assumptions[]` · `scope` · `entities[]`/`relations[]`/`states[]`/`transitions[]` (with `relation_source`; **may be deferred under T-3(b)**) · `artefact_risk` (LDG l.20-23) · `prediction` · `decisive_test` · `ra15` = {A, B, C, D}, each ∈ {ESTABLISHED, NOT-ESTABLISHED, FAILED}, with D fixed at NOT-ESTABLISHED · `rc_share` (§5) · `version` and `change_log[]`. Narrowing creates a new POST-HOC-NARROWED record (l.1462-1465) |

**Resolved engineering details of the TRACK profile** (closing v0 OPEN #4–#6). They fall within the D-ETR-0 authorization of "an RA-15-compatible extension of the §13.6 register schema" (GL l.2009). They apply only inside the track instance and change no production enum.
- `scale` = `THREAD`.
- `origin` = `THEORY-TRACK`.
- `rs_id` = `TT-RS-#####`.
- Run ids follow `TT####-…` (§7).

A track record reaches the production register only through §26 change control (route (ii), §6).

**Statuses.**
- RA-15 A–D are separate fields (ARCH l.392-401). `lifecycle_stage` (P3b l.1335-1345) and the §13.9a STATUS are kept as they are.
- STATUS ∈ {REFUTED-IN-CORPUS (DESCRIPTIVE/EMPIRICAL only), UNDETERMINED-FROM-CORPUS, ROUTED-TO-GOVERNANCE}. A NORMATIVE/DESIGN or DEFINITIONAL claim is never REFUTED-IN-CORPUS.
- Every STATUS carries `population_basis: DISCOVERY-POPULATION (HS-3d32dd44d162)` (ADD l.50-54).
- **The LDG status path (v0 OPEN #7) is closed.** LDG is "authority: generated · a research instrument, not a governance record" (LDG l.3). RA-15 and §13.9a govern.

## 5. Formalisation and attack ladder

Simplest adequate mathematics first (OP l.157-164). The weakest-structure rule applies (P3b l.1485-1488).

| Step | Method | Applies to | Result |
|---|---|---|---|
| L0 | Formula over named sorts. Each symbol is mapped to a quoted term or marked RESEARCHER-CONSTRUCTED (P3b l.1473-1478) | all | formal object, or NOT-FORMALISABLE |
| L1 | Vacuity: is the antecedent satisfiable, and is the domain non-empty in the thread? (LDG l.22) | all formalised | VACUOUS / NON-VACUOUS |
| L2 | Exhaustive finite enumeration and bounded model checking up to a **pre-registered size bound n** | all formalised | VERIFIED-ON-ALL-ENUMERATED-INSTANCES (n), or a counter-model; bounded only |
| L3 | SAT/SMT over the conjunction of surviving claims: consistency, entailment, independence | all formalised | UNSAT core / model / entailed / independent, relative to the formalisation |
| L4 | Order and graph checks (cycles, antisymmetry, transitivity, closure). Ties and UNORDERED reported apart (LDG l.17) | ORDER/STRUCTURE, TRANSITION-RULE | RC-7b status (P3b l.1480-1483) |
| L5 | Change over time inside the A.10 scope | all | a CONTRADICTS/RETRACTS **§14.3 change record**. For NORMATIVE/DESIGN and DEFINITIONAL claims this is the only outcome: a later proposal contradicting an earlier one is a change of proposal, not a refutation |
| L6 | Corpus counterexample: a quoted source with `provenance_class = PRIMARY` (frozen field, §3) inside the temporal scope, checked against the claim as stated | **DESCRIPTIVE/EMPIRICAL only** | REFUTED-IN-CORPUS (P3b l.1366) |

**L2 bound.**
- n is fixed in the persisted plan before the attack run.
- n is at least the largest instance size stated in the thread's sources, and at least 3 for binary relations and transition systems (the smallest size at which transitivity and cycle counterexamples can occur).
- n is capped by an enumeration budget. The reason for the chosen n and the coverage are recorded (OP l.174).

**Checking the formalisation.**
- Every formalised claim reports `rc_share`, the share of its symbols that are RESEARCHER-CONSTRUCTED.
- Every claim that reaches L3 or beyond is formalised again, independently, by a fresh session from the extraction record alone, blind to the first formalisation.
- The two formalisations are compared for logical equivalence by SMT. Non-equivalence is recorded, and both versions are attacked.

**Proof vs bounded check vs statistics.**
- UNSAT proves only that the formalised premises are inconsistent.
- L2 is a proof only over its enumerated domain.
- **The track makes no statistical claims** (LDG l.23; OP l.191).

**Counterexample.**
- (i) A logical counter-model shows non-entailment, never REFUTED-IN-CORPUS.
- (ii) An L6 quotation.

**Narrowing, splitting, rejection.**
- A narrower claim is a new record (P3b l.1462-1465).
- A conflated claim is split (HIDDEN-DISTINCTION, l.1227).
- A refuted claim is kept.
- "Not found" is never "false" (l.1372).

Formalisation and `decisive_test` are persisted in an earlier run than the attack (P3b l.1438-1441 analog).

## 6. Independence and contamination firewall

| # | Channel (ETR l.29-38; 5 and 6 added, INFERENCE) | State | Rule |
|---|---|---|---|
| 1 | Pre-registration amendments | closed for the frozen content: changes need a new version, review and act (GL l.2179) | no track-exposed session authors or reviews a later prereg version |
| 2 | H-19 THRESHOLD predictions (none persisted, GL l.389) | **Infeasible before S5a** (DERIVED): predictions must sit in TEST-DEFINED plans of CORPUS candidates (ADD l.167-168), and CORPUS records need S5a findings (P3b l.803-811). **Channel 2 cannot be closed by timing, only by session separation** | the route below |
| 3 | G3 contract text and the 48 PENDING clauses (GL l.1905) | open | exposed sessions never draft or review them |
| 4 | S5 error audit θ_E and H-06 reviewers | open | the same |
| 5 | S5 batch agents, inputs, contracts and slices | open | track output never enters them. A script scans S5 agent inputs for `TT-RS-`/`thread_id` (ADD l.157-163 pattern) |
| 6 | S5a/S5b pass plan (H-15 vocabulary, generator mapping, H-17) | open | exposed sessions do not author or review it. The human decides it before reading track results, or records that they did not |

**Separation rules.**
- Track sessions (workers, reviewers, matcher, orchestrator) are distinct from every S5, G3, audit, pass-plan and prediction session. Exposure lasts for a session's lifetime.
- The human decides channels 3, 4 and 6 first, or records the non-decision (ETR l.38).
- Track sessions read no S5 output (OP l.226).

**S5b's relation to track records (HUMAN #4).**
- **(i)** S5b never sees track records. They are compared only after S5b is frozen.
- **(ii)** Track records enter S5b as a SELF-DERIVED-type input. They may propose tests and are never counted as an occurrence (P3b l.838, l.931). This needs a new §9E.1 row under change control (l.840).

**Route to H-19, conditional on option (ii) only.**
1. A track claim reaches a prediction only through an S5b CORPUS theory candidate, persisted in an earlier run (ADD l.167-168; P3b l.1438-1441), whose `derived_from_records[]` cites the `TT-RS` record.
2. P and O follow the frozen-field and O-allowlist rules (ADD l.170-187). The baseline comes by script from discovery S5 records (ADD l.200-202), which channel 5 keeps free of track output.
3. No prediction author sees hold-out material (ADD l.139-141).
4. All predictions share one Holm family (ADD l.252-253). A cap on track-originated predictions is HUMAN #10.

**Under option (i), no track-originated prediction exists.** S5b candidates are then written without access to track records, and any later resemblance between the two is a reproduction finding (§9), not a prediction route.

**H-19 state (FACT, GL l.848).** P3B-ESC-0001 ruling A: no unseal, no S5c, no use of H-19 predictions. "S5c requires a separate human decision." This closes v0 OPEN #17.

## 7. Tooling

1. **Separate reader (ETR l.46; GL l.2009).** The shared reader requires per-label S4/S5/PX run ids and `--label` (RDR l.118-122) and logs to production or pilot roots (RDR l.97-103). The track reader has:
   - run ids `TT####-W1`, `TT####-W2` (workers), `TT####-R` (reviewers), `TT####-F` (re-formaliser, reads no corpus);
   - `--thread` with a hash-bound manifest, and default-deny outside it (RDR l.38-43 pattern);
   - content only through `discovery_resolver()`, imported unchanged;
   - deterministic paging with page hashes;
   - a READ-LOG under the track run root;
   - synthetic tests, including a refusal test on a synthetic sealed id.
2. **Witness (HUMAN #5).** The documents point to Model D: the harness transcript is the authoritative execution witness, and agent-authored READ-LOGs are not trusted (G-LOG-0085 HD-2, GL l.1402). The options are a harness witness, or the reader log with that limitation stated.
3. **Checkout (HUMAN #6).** All track tooling and output stay outside PROD's `.git`. W does not qualify (GL l.2013). Separating checkouts is an open G3 item (GL l.1905). Corpus and seal access from such a checkout is still to be designed.
4. **Quiet period.** All track sessions stop during the G-LOG-0117 F5 quiet period (GL l.1896, l.2013).
5. **Prerequisite.** The D-ETR-0 EP-01 plan needs human approval, then implementation, then an independent tooling review, before any read (GL l.2013). G-LOG-0138 does not authorize tooling (GL l.2191).

## 8. Worker/reviewer cycle, acceptance, stop rules, budget, pilot

**Cycle (OP l.72-97):**
1. MANIFEST, built by script and recorded in GL with its sha.
2. EXTRACT, by W1 and W2 independently.
3. MATCH, by script (below).
4. EXTRACTION REVIEW. The reviewer reads the anchored pages of both replicates. It also reads a seeded sample of NO-THEORETICAL-CONTENT sources: **10%, minimum 5**, the P3b audit share (GL l.402; `audit_floor = max(5, floor(0.1 × N))`, GL l.850). This closes v0 OPEN #11.
5. FORMALISE, persisted.
6. RE-FORMALISE, for L3+ claims.
7. ATTACK, in a later run.
8. ATTACK REVIEW.
9. STATE SYNC.

Reviewer verdicts are PASS / PASS-WITH-MINOR-FIX / NEEDS-REVISION / REJECT.

**Acceptance of a batch:**
- every claim has an anchor on a logged page;
- every claim that reaches L2+ has `lifecycle_stage` ≥ ANALYSED and a Model 0 competitor; the others may stay OBSERVATION (P3b l.1347-1350);
- every attack records method, coverage and bound (P3b l.1413-1420);
- 0 stop events;
- the reviewer verdict is PASS or PASS-WITH-MINOR-FIX.

Acceptance is the human's.

**Stop rules.** Stop, preserve everything, and report counts and booleans only, on:
- (a) a seal refusal, or a hold-out name or id in any track input or output (ADD l.161-163);
- (b) track output in a channel 1–6 context;
- (c) a read outside the manifest or of a forbidden class, or a write outside the run root;
- (d) the start of a quiet period;
- (e) a frozen-hash mismatch (P3b l.2038).

No retry without a new act (OP l.248-255).

**Budget (HUMAN #7):**
- one thread of 10–40 files in the dated part;
- a byte cap set from the manifest sizes;
- two worker replicates;
- one attack round per claim before review.

**Pilot measurements, pre-registered, mechanical:**
- **Anchor fidelity** = (claims whose quote is a byte-exact substring of the logged page at its offsets) / (**all claim records of both replicates**). Checked by script.
- **Context fidelity** (RA-15 B) is the reviewer's judgement. It is reported separately with the same denominator.
- **Blind claim matching** is done by script, with no agent judgement:
  - two claims, one from each replicate, *match* iff they cite the same source, their anchor character spans overlap by at least 50% of the shorter span, and their `claim_form` is equal;
  - matching is greedy by descending overlap, one-to-one, with ties broken by manifest index and offset;
  - **Jaccard** = matched / (|W1| + |W2| − matched).
- **Formalisable yield** = the number of distinct matched claims that reach L1 NON-VACUOUS and pass L2 with a recorded bound.

**Pilot decision rule (pre-registered; the values are HUMAN #8, with INFERENCE defaults):**

| Outcome | Next step |
|---|---|
| any stop event; or anchor fidelity < 0.95; or Jaccard < J₀ (default 0.6) | **method failure → stop the track; return to O1.** A new protocol version is needed for any retry |
| method passes; formalisable yield < Y₀ (default 3) | **stop the track; return to O1.** Recorded as "this thread yields too little for early recovery", not as evidence about the corpus |
| method passes; yield ≥ Y₀ | the orchestrator may **propose** a second-thread act (a new manifest). Nothing proceeds automatically |
| method passes; any L3 inconsistency or L6 refutation among matched claims | as the row above, with the finding reported first. A refutation is not by itself a reason to stop |

## 9. Relation to S5, S5a, S5b and to the verdict

- S5, prereg_v2, S5a and S5b are unchanged. Under channel 5, S5 never sees track output.
- **What agreement with S5 means (DERIVED).** S5 reads the same sources with the same model family under a different reading unit (label rather than thread). Agreement is **reproduction under a different reading unit with the same model, not an independent method and not RA-15 D** (ARCH l.418-424). D requires different-source independent occurrences (P3b l.922-935) or a confirmed hold-out prediction (l.1388).
- **Disagreements.** Both records are kept. A linking research record lists the competing explanations: extraction error, scope, unit difference, or a genuine contradiction. Nothing is corrected silently (RA-5).
- **Verdict.** The track issues no verdict, so v0 OPEN #14 is deleted. Verdict criteria are deferred to the post-S5b synthesis charter (G-LOG-0028, GL l.596), which closes v0 OPEN #15. THEORY-SUPPORTED needs PREDICTIVE (P3b l.1388-1389), and S5c is prohibited until a separate human decision (GL l.848).

## 10. Decisions for the human (act texts) and what stays unauthorized

Sequence: v1 → independent re-review → repair → the acts below, each separate.

1. **T-0 Adopt the protocol and set the O1 carve-out (no reads).**
   - Act text: "Adopt THEORY-TRACK-PROTOCOL v[n] (sha …). Record option **O3c** (a bounded early-read theory track separate from P3b, without §9E.1/§9E.2 controls) beside the ETR options. D-ETR-1 = O1 remains the main path. Its clause 'no early corpus reads' does not apply to reads authorized under T-7 for manifest [sha …] only. OMQ-14 stays per-label for all P3b work. The premise 'S5 kept as independent corroboration' (G-LOG-0138) is recorded as reproduction only (§9). No read is authorized by this act."
   - Alternative form (HUMAN #9): replace D-ETR-1 with "O1 + O3c (bounded)".
2. **T-1 Route (HUMAN #3).**
   - **(a)** "O3c deviates from OMQ-14 and from O3a's §9E.1/§9E.2 controls by this act, for its manifests only."
   - **(b)** "Draft a P3b amendment carrying the O3c deviations (OMQ-14 scope; no controls), with its own review and act."
   - **(c)** "Keep O1; no track."
3. **T-2 Firewall (D-ETR-2 analog).** "Confirm §6, channels 1–6, as a condition of any read. Channels 3, 4 and 6 are decided first, or the non-decision is recorded."
4. **T-3 Scope of 2C (D-ETR-3 analog).**
   - **(a)** extraction plus L0–L6;
   - **(b)** extraction plus L0 only, with the structural TRACK fields deferred.
5. **T-4 H-19 (D-ETR-4 analog).** "D-ETR-4 is infeasible before S5a; channel 2 is controlled by session separation only." Then choose:
   - **(i)** "No track-originated prediction exists"; or
   - **(ii)** "Track records may enter S5b as a SELF-DERIVED-type input under a §9E.1 change-control row; predictions only through S5b CORPUS candidates under ADD §7."
6. **T-5 Pilot parameters.** Thread family, selection rule and seed (#1); annex (#2); hold-out-term overlap (x)/(c)/(r) (#13); budget (#7); decision-rule values J₀ and Y₀ (#8); prediction cap (#10).
7. **T-6 Tooling.** Approve the D-ETR-0 EP-01 plan, including the checkout (#6) and the witness (#5).
8. **T-7 Pilot reads (after T-0 to T-6 and a verified tooling review).** "Authorize, for manifest [sha …] under this protocol only:
   - (1) whole-file reads of every manifest source by worker sessions TT####-W1 and TT####-W2;
   - (2) reads by reviewer session TT####-R of the pages carrying anchors from either replicate, plus the §8 seeded sample of no-content sources, in whole;
   - (3) no corpus read by the matcher, the re-formaliser or the orchestrator.

   Valid up to the §8 pilot report. No second thread. No use of results in channels 1–6." This act is required under OP l.226 for reviewer reads (HUMAN #11).

**Not authorized:** reads beyond T-7; hold-out access; H-19 unseal; S5c; changes to prereg_v2, P3b, ADD, ARCH, `p3b_read_source.py` or the ledgers; run-3 outside G-LOG-0117; G3–G5; canonicalization (RA-4, ARCH l.295).

## 11. Risks and limitations

| Risk | Mitigation, or the residual |
|---|---|
| Agent-reconstruction validity (S4 instability, GL l.602) | two replicates, mechanical anchor checks and matching. Residual: same model, so agreement is reliability, not validity (OP l.190) |
| Selection by chronology | Most files are undated (P3b l.1608-1611). Claims are thread-scoped (ACL-4, ARCH l.171) |
| Thread selection bias | a mechanical, pre-registered rule; option (x) adds its own bias |
| Confirmation bias | a Model 0 competitor from L2; persisted tests; an adversarial reviewer (OP §7) |
| Circularity with the authors' framing | RA-9; `assertion_type`; `artefact_risk`; the three non-equivalences; external correspondence is never evidence (P3b l.1520-1529) |
| Formalisation as interpretation | `rc_share`; blind re-formalisation from L3 |
| Multiplicity | no statistical claims; a shared Holm family under (ii) (ADD l.252) |
| Method artefacts, vacuity (LDG l.20-23) | L1; `artefact_risk` |
| Weak "corroboration" from S5 | stated as reproduction only (§9) |
| Exposure to hold-out terms | §2.3 options; the words are not sealed (ADD l.288-289) |
| Prior exposure (ADD L-11, l.286-287) | stated |
| Controls dropped against O3a | no DISCOVERY or recurrence claims (§1, §2.5) |

## OPEN points

**Closed in v1 (with citation):**
- v0 #4–#6 (`scale`, `origin`, `rs_id` and run ids): engineering details of the TRACK profile under D-ETR-0 (GL l.2009); §4.
- v0 #7: LDG is not a governance record (LDG l.3); RA-15 and §13.9a govern.
- v0 #11: 10%, minimum 5 (GL l.402, l.850).
- v0 #14: deleted; the track issues no verdict.
- v0 #15: deferred to the post-S5b charter (GL l.596).
- v0 #17: S5c needs a separate human decision (GL l.848).
- The source of the PRIMARY class: the frozen `provenance` field (P3b l.227).

**HUMAN decisions remaining:**
1. Thread family, selection rule and seed (§2.3).
2. Whether the undated annex is read (§2.4).
3. Route: this act alone, or a P3b amendment (§2.5, T-1). The documents favour an amendment (ETR l.71).
4. S5b option (i) or (ii) (§6, T-4).
5. Witness model: Model D, HD-2, GL l.1402 (§7).
6. Out-of-`.git` checkout and corpus/seal access (§7).
7. Budget and byte cap (§8).
8. Pilot decision-rule values J₀ and Y₀ (§8).
9. Form of the O1 supersession: carve-out or replacement (T-0).
10. Cap on track-originated predictions (§6).
11. Authorization of reviewer reads (T-7; OP l.226).
12. Who assigns `assertion_type`: worker plus reviewer check (as drafted), or reviewer only (§3).
13. Handling of hold-out-term overlap: (x), (c) or (r) (§2.3).
