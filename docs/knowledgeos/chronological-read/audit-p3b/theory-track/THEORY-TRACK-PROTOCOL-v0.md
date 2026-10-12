# Theory-track protocol — DRAFT v0 (bounded chronological theory recovery over the discovery population)

## 0. Status and provenance

| Field | Value |
|---|---|
| Status | **DRAFT v0. It decides and authorizes nothing.** Written under G-LOG-0138 ("draft the bounded theory-track protocol and submit it to independent review"). No corpus content, data file, ledger, hold-out list, S5 output or F-Series material was read to write it |
| Still in force | D-ETR-1 = O1 (G-LOG-0125) and OMQ-14 = per-label (G-LOG-0017), until the human approves a reviewed version of this protocol by a separate act (GL l.2189) |
| Frozen and unchanged by this draft | prereg_v2 (G-LOG-0137, GL l.2171-2180); the H-19 addendum v1.5 and seal HS-3d32dd44d162 (G-LOG-0016/0018); P3b v1.7; Architecture v1.2; `p3b_read_source.py`; every production ledger |
| Labels | **FACT** = cited text · **DERIVED** = follows mechanically from cited facts · **INFERENCE** = the drafter's judgement · **OPEN** = no governing document settles it |
| Abbreviations | GL = PROD `P3B-GOVERNANCE-LOG.md` · P3b = `prompts/20260924_2311_p3b-phase1-continuation-protocol-v1.7.md` · ADD = `prompts/20260924_1625_p3b-H19-holdout-addendum-v1.5.md` · ARCH = `prompts/KNOWLEDGEOS-RESEARCH-ARCHITECTURE.md` (frozen v1.2) · OP = `prompts/S-SERIES-OPERATING-PROTOCOL.md` · ETR = `audit-p3b/etr-decision/TRACK-A-AUTHORIZATION-PACKAGE-v3.md` · RCK = its `TRACK-A-PACKAGE-v3-RECHECK.md` · LDG = `research/RESEARCH-LEDGER.md` · S5P = `audit-p3b/20260925_0106_s5-plan-v2.3.md` · RDR = `scripts/p3b_read_source.py` · "track" = this theory track. All paths except GL are relative to `docs/knowledgeos/chronological-read/` in W |

## 1. Question and scientific objective

**Question.** Within one bounded, mechanically chosen chronological thread of the discovery population: which candidate laws, invariants, distinctions and transition rules does the material state? How did they change over dated time? Which of them survive formalisation and attack?

**Objective (INFERENCE).** Find early whether the corpus states theory content that can be formalised and attacked, and build candidates that S5a/S5b (P3b §9E, l.757-935) can later test independently. The track is the "Corpus → Reconstruction" step of G-LOG-0028 (GL l.576-594), started early on a bounded scope. It is not the post-S5b synthesis charter. Under G-LOG-0028 (GL l.596) that charter still comes after S5b.

**What the track can establish (DERIVED from ARCH l.392-426 and P3b §13.9a l.1359-1377):**
- that a source says a claim, as a verbatim quotation (RA-15 status A, SOURCE-SUPPORTED);
- that the extraction is faithful in context, through an independent reviewer check (RA-15 status B);
- that a claim is internally consistent with the other surviving claims of the thread, or is not (RA-15 status C);
- that a claim is **refuted within the thread**: REFUTED-IN-CORPUS through a verified PRIMARY counterexample inside its temporal scope (P3b l.1366);
- that a formalised claim is unsatisfiable, vacuous or entailed **relative to its formalisation**.

**What it cannot establish:**
- RA-15 status D (INDEPENDENTLY CORROBORATED). One thread shares authors, programme and sources, which are the three tests that defeat D (ARCH l.418-424).
- §13.9a SUPPORTED-IN-CORPUS. That needs N_support independent PRIMARY sources (H-16), B and D at discovery-population scope over the full A.4 term lists, and a DIFFERENTIATED control comparison (P3b l.1365). The track has no controls, so condition (4) cannot be met (DERIVED).
- Any §13.9b evidence level above PATTERN-OBSERVED (P3b l.1383-1389).
- Any verdict (§9).

**Two non-equivalences, binding on every output:**
- A recovered **stated** theory is not a validated theory.
- A corpus claim is a claim **about what the authors proposed**, not a domain law. The corpus is brainstorming material, not truth (OP l.15; LDG l.5).
- A consistent formalisation shows only that the authors' proposal is coherent **as formalised**.

## 2. Scope and population

1. **Population: the discovery population only (FACT, GL l.391; ADD §1 l.28-36).** The census is 2,767 rows. The hold-out is 33 files and 45 labels (GL l.388). The discovery files are 2,734 (GL l.417). The hold-out stays sealed and invisible. No step of the track names, lists, counts or reads hold-out material.
2. **Content access.** CONTENT bytes come **only** through `p3b_discovery_io.discovery_resolver()`, which refuses HF files while SEALED (FACT, GL l.419; RDR l.2-3, l.130). Agents never receive `02-FILES.jsonl`, `03-CONTRIBUTIONS.jsonl`, `_derived.json` or any S3/S3b output. These still hold hold-out records in clear text (FACT, ADD §4 l.137-141). A script builds the thread manifest from frozen artifacts and applies the seal filter. Agents receive the manifest only.
3. **Thread definition (mechanical, pre-registered).** A thread is a set of discovery files fixed by a predicate over frozen-artifact fields. It follows the §13.10a rule for X (P3b l.1447-1457): no hand list, no regex on identifiers, at most one id-valued atom. The human chooses the thread family (**OPEN**):
   - (T-a) the CONTENT sources linked to one discovery P2a group. Groups do not cross the split (ADD §4 l.129).
   - (T-b) the dated discovery files in one calendar window.

   Selection within the family is a seeded draw among threads that meet the size bounds of §8, or a declared purposive predicate on frozen fields (for example the most rows with a non-empty `type_signature`). The rule is fixed before any read. **Never** choose a thread by looking at its content (INFERENCE: chronology-selection bias, §11). In the pilot, exclude threads that contain a Tier-X label. Tier-X findings cannot reach SUPPORTED-IN-CORPUS before H-02 (P3b l.816-817).
4. **Chronology (FACT, P3b A.10 l.2950-2970; §14.2 l.1540-1555; §14.4c l.1604-1612).**
   - A source has a **dated position** only if `best_historical_date_basis = EXPLICIT`, `order_evidence ≠ SOURCE_ID` and `mtime_block` does not match `^BULK-`, **and** the reader records `date_applies_to_file: CONFIRMED` after reading the whole file.
   - Position is the calendar day. Never use `source_id` order or MTIME.
   - Measured over 2,779 files: 916 meet the file-level conditions, and 1,612 have MTIME dates only (P3b l.1608-1611). **Most files cannot be ordered** (DERIVED).
   - The dated files are read in ascending position. Ties and BULK blocks are UNORDERED (§14.2 rule 4).
   - Undated thread files are read after the dated sequence, as an **UNORDERED annex**. Their claims carry position UNORDERED and can never support or refute an order-dependent claim. Whether to read the annex at all is **OPEN** (§10, item 6).
5. **Reading-scope deviation (exact statement for the human).** Under G-LOG-0017 (GL l.403) and P3b §9B (l.646-649), OMQ-14 = **per-label**: a label's rows in historical order, plus whole-file reading of the sources that carry a birth, a change of definition, type or meaning, or a contradiction. The track instead reads **whole every discovery source in a pre-registered thread manifest, in A.10 dated order, whether or not the source carries such an event for any label.**
   - This is a deviation from G-LOG-0017 **for the track only, and only for the threads named in an approved manifest**. S4, S5, S5a and S5b keep OMQ-14 = per-label unchanged.
   - It is not OMQ-14 option 3, the corpus-wide sequential re-read (P3b l.2153). It does not regenerate or rewrite P1, P2 or P3a (D-04, P3b l.2181). It is not a P1 restart, because no P1/P2 artifact is produced or changed.
   - Whether the deviation needs a P3b amendment (route O3a, ETR l.53, l.71) or only the act of §10 is **OPEN**. G-LOG-0138 says only "a separate act" (GL l.2189).
6. **Out of scope:** hold-out material; S5 outputs, ledgers, slices and witness archives (OP l.226); `P3B-DISCOVERY-SEARCH.jsonl` and every other `*.jsonl` data file (GL l.2040); F-Series and F-lane material (P3b §13.12 rule 4, l.1524); external-theory comparison as evidence (P3b l.1520).

## 3. Reading method

**Claim extraction, not historical narrative.** The reader works through the manifest in order. For each source it records only the items below. No summaries, no story of the programme.

| Per source | Content |
|---|---|
| `source_ref` | the S-id, internal to track records only, plus the content sha256 from the reader header (RDR l.13) |
| `position` | dated position (day), UNORDERED-BLOCK or UNDATED, with `date_basis` and `date_applies_to_file` ∈ {CONFIRMED, NOT-CONFIRMED, NOT-ASSESSED} (P3b l.1559-1563) |
| `whole_file_read` | proven by every page 1..N logged with its page hash (the RDR l.18-21 pattern) |
| `claims[]` | one entry per theory-bearing statement, see below |
| `reviewed_marker` | always present. A source with no theory-bearing content gets **only** `reviewed: NO-THEORETICAL-CONTENT`, with no paraphrase (the "observation may remain an observation" principle, P3b l.1347-1350) |

| Per claim | Content |
|---|---|
| `statement` | the claim in the source's own terms. New terms follow RA-9 (ARCH l.186-201): search first, then rename or qualify |
| `anchor` | a verbatim quote plus page number, page sha256 and character offsets. A claim without a verbatim anchor is not recorded |
| `claim_form` | DEFINITION · DISTINCTION · INVARIANT · TRANSITION-RULE · GENERALISATION · ORDER/STRUCTURE · CONJECTURE (aligned with the §13.3 topics INVARIANT-CANDIDATE, TRANSITION-RULE-CANDIDATE and MATHEMATICAL-STRUCTURE, l.1231-1233) |
| `modality` | how the source asserts it: asserted · proposed · questioned · rejected |
| `change_vs_previous` | against earlier thread claims on the same concept: the closed §14.3 vocabulary (FIRST, RESTATES, EXTENDS, NARROWS, CHANGES-DEFINITION, CHANGES-TYPE, CHANGES-TERM, CONTRADICTS, RETRACTS, NOT-COMPARABLE; P3b l.1566-1568). It is descriptive only |
| `corrections` / `contradictions` | links to the earlier claim ids affected, with the quote that does it. **Never** rewrite an earlier record (RA-2, RA-5; P3b §9B items 5-7, l.640-644) |
| `hindsight_flag` | set when a reading depends on a later source (P3b topic HINDSIGHT-RISK, l.1239) |

Reading is separate from interpretation. Formalisation (§5) starts only after the extraction record of the batch is persisted, hashed and reviewed (§8). This mirrors the persisted-before-tested ordering of P3b §13.10a (l.1438-1441).

## 4. Claim register (an extension of §13.6, never a second schema)

**Rule (FACT, ETR l.45; GL l.2012).** The track register uses the P3b §13.6 core (P3b l.1283-1288) and existing kinds: OBSERVATION, HYPOTHESIS and STRUCTURE-CANDIDATE (§13.2 l.1193-1216). It adds **one profile**, `TRACK`. No new record kind and no second schema. D-ETR-0 authorized building this extension as engineering only (GL l.2009). Its instance lives outside production, under the track's run root (§7). It is never appended to `P3B-RESEARCH-REGISTER.jsonl`.

| Field | Source |
|---|---|
| `rs_id`, `kind`, `topics[]`, `lens`, `statement`, `epistemic_class`, `supporting_evidence[]`, `historical_anchor`, `research_time`, `run_id`, `contract_sha256`, `model_id`, `origin`, `derived_from_records[]`, `lifecycle_stage`, `author_role` | §13.6 core (unchanged) |
| `falsification_condition`, `validation_question`, `competing_hypotheses[]` (**always including a null/Model 0 reading**, OP §16 l.176-186), `contradicting_evidence[]` with its search record, `temporal_scope` (A.10, computed) | §13.6 HYPOTHESIS/STRUCTURE-CANDIDATE profile (l.1299) |
| §13.11 formal fields (`relation_source`, RC-7b property status, weakest-structure name, `competing_structures[]`) | §13.11 (l.1467-1508) |
| **TRACK profile adds:** `thread_id` + manifest sha256 · `definitions[]` · `assumptions[]` · `scope` (what the claim quantifies over, as stated) · `entities[]`, `relations[]`, `states[]`, `transitions[]` (each with `relation_source`) · `artefact_risk` (the LDG l.20-23 questions: could the reading method, chronology selection, authoring session or the corpus's own framing alone produce this?) · `prediction` (falsifiable, stated before attack) · `decisive_test` (§5) · `ra15` = {A, B, C, D}, each ∈ {ESTABLISHED, NOT-ESTABLISHED, FAILED}, D fixed at NOT-ESTABLISHED inside the track · `version` and `change_log[]` (each version preserved; narrowing per §13.10a creates a **new** record flagged POST-HOC-NARROWED, l.1462-1465) | new |

**Statuses (RA-15, ARCH l.392-401).** The four statuses are separate fields and are never collapsed into one. The P3b `lifecycle_stage` (§13.9, l.1335-1345) and the §13.9a STATUS are kept as they are.
- A track record's STATUS ∈ {REFUTED-IN-CORPUS, UNDETERMINED-FROM-CORPUS, ROUTED-TO-GOVERNANCE}. SUPPORTED-IN-CORPUS is unattainable in the track (§1, DERIVED).
- A STATUS earned while sealed carries `population_basis: DISCOVERY-POPULATION (HS-3d32dd44d162)` (ADD §2 l.50-54).
- **OPEN:**
  - the `scale` value for a thread claim. OBJECT, CROSS-OBJECT and CORPUS are label scales, and CORPUS requires S5a content (P3b l.803-811). A new value needs §26 change control;
  - the `origin` value. Today it is P3B | EXTERNAL-LANE only (l.1287);
  - the `rs_id` namespace;
  - how the LDG status path (l.56) relates to RA-15. LDG is a third status vocabulary.

## 5. Formalisation and attack ladder

The simplest adequate mathematics comes first (OP §14 l.157-164): sets → functions → relations → graphs/orders → transition systems. Algebraic or lattice structure only where the stated or verified properties require it (weakest-structure rule, P3b l.1485-1488). No decorative mathematics.

| Step | Method | Result type |
|---|---|---|
| L0 | Write the claim as a formula over named sorts. Every symbol maps to a quoted corpus term, or is marked RESEARCHER-CONSTRUCTED (P3b l.1473-1478) | formal object, or NOT-FORMALISABLE (recorded, not forced) |
| L1 | Vacuity: is the antecedent satisfiable, and is the domain non-empty in the thread? (LDG l.22) | VACUOUS / NON-VACUOUS |
| L2 | Finite enumeration and bounded model checking. Enumerate every structure up to the stated size bound; for transition rules, check reachability of forbidden states | VERIFIED-ON-ALL-ENUMERATED-INSTANCES (n), or a counter-model, **bounded only** |
| L3 | SAT/SMT over the conjunction of the thread's surviving claims: joint satisfiability, entailment, independence | UNSAT core (inconsistency) / model / entailed / independent, **relative to the formalisation** |
| L4 | Graph and order checks: cycles in claimed orders, antisymmetry, transitivity, closure. Ties and UNORDERED points are reported separately (LDG l.17) | property status per RC-7b (l.1480-1483) |
| L5 | Cross-claim consistency over time: does a later claim CONTRADICT or RETRACT an earlier one inside its A.10 temporal scope? | a contradiction record with both anchors |
| L6 | Corpus counterexample: a quoted PRIMARY thread source inside the claim's temporal scope, checked against the claim **as stated** | REFUTED-IN-CORPUS (P3b l.1366) |

- **Proof vs bounded check vs statistics.**
  - An L3 UNSAT result proves only that the formalised premises are inconsistent.
  - L2 "no counterexample" is a proof only over the enumerated finite domain. Its coverage is recorded (OP §15 l.174).
  - **The track makes no statistical claims.** Thread counts are descriptive, small-n and selected (LDG l.23). Any statistical test belongs to a separately pre-registered instrument (OP §17 l.191).
- **Counterexample.** Either (i) a model that satisfies the stated premises and violates the claim (logical), or (ii) a verified quotation as in L6 (empirical). A logical counter-model alone never sets REFUTED-IN-CORPUS. It shows that the claim does not follow from the premises.
- **Narrowing, splitting and rejection.**
  - A claim that fails is never edited. A narrower claim is a new record, POST-HOC-NARROWED, citing every excluded counterexample (P3b l.1462-1465).
  - A claim that conflates two concepts is split into new records, with topic HIDDEN-DISTINCTION (l.1227).
  - A claim refuted with no defensible narrowing stays REFUTED and is kept.
  - "Not found" is never "false" (P3b l.1372).
- **Pre-registration inside the track.** The `decisive_test` and the formalisation of each claim are persisted and hashed in an earlier run than the attack run (the P3b l.1438-1441 analog).

## 6. Independence and contamination firewall

**Channels (FACT, ETR §3 l.29-38), and their state now:**

| # | Channel | State | Rule |
|---|---|---|---|
| 1 | P1–P3 pre-registration amendments | **Closed for the frozen content** (DERIVED): prereg_v2 is frozen, and any change needs a new version, independent review and a human act before S5 data (GL l.2179) | No session or reviewer that has seen track output authors or reviews any later prereg version |
| 2 | H-19 THRESHOLD predictions | open; no prediction persisted (GL l.389). **D-ETR-4 is infeasible as worded** (DERIVED): predictions must sit in TEST-DEFINED plans of CORPUS theory candidates (ADD §7 l.167-168), and CORPUS records need S5a findings (P3b l.803-811), so no prediction can be persisted before a track read | routing rule below |
| 3 | G3 contract text and the 48 PENDING S5 clauses (GL l.1905) | open | track-exposed sessions never draft or review them |
| 4 | S5 error audit θ_E and the H-06 acceptance reviewers | open | the same |
| 5 | S5 batch agents and their inputs (INFERENCE, new) | open | track output never enters an S5 agent input, contract or slice. Otherwise S5 is no longer independent corroboration, and the H-19 baseline and outcome fields could be steered (ADD §7 l.200-220) |
| 6 | S5a/S5b pass plan: H-15 vocabulary, generator mapping, H-17 controls (INFERENCE, new) | open | track-exposed sessions do not author or review the pass plan. The human decides it before reading track results, or records that they did not |

**Session and role separation.**
- Track workers, track reviewers and the track orchestrator are separate sessions from every S5, G3, audit, pass-plan and prediction session.
- An exposed session stays exposed for its lifetime.
- The human decides channels 3, 4 and 6 before reading track results, or records in GL that they did not (ETR l.38).
- Track output is stored only under the track run root. A script asserts that no track `rs_id` or `thread_id` occurs in any S5 agent input (the quarantine pattern of ADD §6, l.157-163).
- Track sessions read no S5 output (OP l.226).

**Route to H-19 without breaking ADD §7.**
1. A track claim never becomes a prediction directly.
2. A prediction may originate from a track claim only through a CORPUS theory candidate of S5b, persisted in an earlier run (ADD l.167-168; P3b l.1438-1441), with `derived_from_records[]` citing the track record so the origin is declared.
3. P and O stay within the frozen-field and O-allowlist rules (ADD l.170-187). The baseline is computed only by script from discovery S5 records frozen before the unseal (ADD l.200-202), which track output never touched (channel 5).
4. No author of a prediction sees hold-out material (ADD l.139-141).
5. Every prediction enters the single Holm family over all predictions persisted before the unseal (ADD l.252-253). Track-originated predictions therefore cost power for every other prediction (INFERENCE, §11).

**OPEN:** whether S5b may consume track records at all. Option (i): S5b never sees them, and they are compared only after S5b is frozen. Option (ii): they enter as a SELF-DERIVED-type input that may propose tests and is never counted as an occurrence (P3b l.838, l.931). That needs a new §9E.1 row under change control (l.840).

**Current H-19 state (FACT, GL l.848).** P3B-ESC-0001 ruling A: no unseal, no S5c scoring, no use of H-19 predictions. "S5c requires a separate human decision."

## 7. Tooling

1. **Separate reader (FACT, ETR l.46; GL l.2009).** The shared `p3b_read_source.py` accepts only per-label S4/S5/PX run ids with a mandatory `--label` (RDR l.118-122). It logs to `ledger-p3b-r2/` or `pilot-s5-decomp/` (RDR l.97-103). So it cannot serve thread reading without modification, and modifying it would change an instrument that G3 still has to bind (ETR l.46). The track needs its own reader:
   - its own run-id pattern (proposed `TT####-…`, **OPEN**);
   - `--thread` with a hash-bound manifest and default-deny for S-ids outside the manifest (the R7 plan-check pattern, RDR l.38-43);
   - content only through `discovery_resolver()`, imported unchanged;
   - deterministic paging with page hashes;
   - a READ-LOG under the track run root only;
   - synthetic tests, including a refusal test for a synthetic sealed id.
2. **Witness (OPEN).** Under Model D (G-LOG-0085 HD-2, GL l.1402), agent-authored READ-LOGs are not trusted, and the harness transcript is the execution witness. Whether the track needs a harness witness, or accepts the reader log as its record, is undecided.
3. **Checkout.** All track tooling and run output stay outside PROD's `.git`. W does **not** qualify (GL l.2013). No such checkout exists yet; separating checkouts is an open G3 item (GL l.1905). How a checkout outside `.git` reaches the corpus bytes and the seal file is **OPEN**.
4. **Quiet period.** All track sessions stop while the G-LOG-0117 F5 quiet period is in force (GL l.1896; GL l.2013).
5. **Prerequisite.** The D-ETR-0 engineering plan (EP-01) needs human approval before implementation (GL l.2013). The tooling then gets an independent review before any authorized read. G-LOG-0138 does not authorize tooling implementation (GL l.2191).

## 8. Worker/reviewer cycle, acceptance, stop rules, budget, pilot

**Cycle per claim batch (OP §6-7, l.72-97):**
1. MANIFEST: script, seal filter, hash. Recorded before any read.
2. EXTRACT: worker reads in order and persists the §3 records.
3. EXTRACTION REVIEW: an independent reviewer re-reads every anchored page, checks quote fidelity and context (RA-15 B), and checks that every no-content source is a genuine NO-THEORETICAL-CONTENT case on a seeded sample. The sample share is **OPEN**.
4. FORMALISE: persist L0 and `decisive_test`.
5. ATTACK in a later run (L1-L6).
6. ATTACK REVIEW: logic, mathematics and statistics lenses.
7. STATE SYNC.

Verdicts: PASS / PASS-WITH-MINOR-FIX / NEEDS-REVISION / REJECT. A material finding is repaired before the cycle advances (OP l.96-97).

**Acceptance of a batch:**
- every record carries a verbatim anchor on a logged page;
- every claim reaches `lifecycle_stage` ≥ ANALYSED with a null/Model 0 competitor, or is recorded as an OBSERVATION;
- every attack records method, coverage and termination bound (P3b l.1413-1420);
- 0 seal, firewall or scope events;
- the reviewer verdict is PASS or PASS-WITH-MINOR-FIX.

Engineering supplies the evidence. Acceptance is the human's.

**Stop rules. Stop at once, preserve everything, report counts and booleans only:**
- (a) any refusal by the seal, or any hold-out name or id in any track input or output: a **seal breach** (ADD §6 l.161-163);
- (b) track output found in a channel 1-6 context;
- (c) a read outside the manifest, a read of a forbidden file class (§2.6), or a write outside the track run root;
- (d) the quiet period begins;
- (e) a frozen-artifact hash mismatch (P3b l.2038).

No retry without a new act (OP §24 l.248-255).

**Budget (OPEN, INFERENCE defaults for the human to set):** one thread; 10-40 dated files; total content ≤ a byte cap to be fixed from manifest sizes; at most two extraction replicates; at most one attack round per claim before review.

**Smallest pilot (INFERENCE).** One thread, extracted **twice** by two independent fresh-context workers. The replicate measures extraction stability, given the run-to-run instability S4 showed (GL l.602).

Pre-stated criteria, fixed before the first read:

| Kind | Criterion |
|---|---|
| **Method success** (all required) | (1) 0 stop events; (2) anchor fidelity ≥ 95% of claims verified by the reviewer; (3) claim-set agreement between the two replicates ≥ a threshold the human fixes (**OPEN**, for example 0.6 Jaccard on matched claims); (4) every formalisable claim reaches L1-L4 with recorded coverage |
| **Method failure** | any stop event, or anchor fidelity < 95%, or agreement below the threshold. The track then halts, and §10's later acts are not sought |
| **Scientific outcome** (reported, never a success criterion) | count of claims per RA-15 state and per STATUS; count VACUOUS / INCONSISTENT / REFUTED / UNDETERMINED. "No theory-bearing content in this thread" is a legitimate result, and it is not evidence about the corpus |

## 9. Relation to S5, S5a, S5b and to the verdict

- **S5 stays the measurement programme.** The track changes nothing in S5, the prereg_v2 hypotheses or S5a/S5b. Per channel 5, S5 never sees track output.
- **The kind of corroboration S5 gives (DERIVED).** S5 reads the same discovery sources. Agreement between track and S5 is therefore **method-independent reproduction, not RA-15 D**, which fails on "shared underlying evidence" (ARCH l.424). D needs different-source independent occurrences (P3b §9E.3, l.922-935) or a confirmed hold-out prediction (§13.9b, l.1388).
- **Disagreements.** A track claim and an S5/S5a/S5b record that disagree are both kept. The disagreement is a new research record linking both, with the competing explanations: extraction error, scope difference, label-vs-thread unit difference, or a genuine corpus contradiction. Neither side is corrected silently (RA-5).
- **Verdict.** No verdict is issued from the track.
  - OP l.12 names only two outcomes, ROBUST THEORY FOUND and NO COHERENT THEORY FOUND. "OPEN — INSUFFICIENT EVIDENCE" appears in no governing document read for this draft (**OPEN**: its adoption and definition).
  - A ROBUST verdict would at least require candidates at THEORY-SUPPORTED (P3b l.1389). That requires PREDICTIVE, so H-19 scoring after the one authorized unseal (ADD l.264-270). S5c is currently prohibited (GL l.848).
  - The verdict criteria themselves are undefined (**OPEN**). G-LOG-0028 defers the synthesis charter to after S5b (GL l.596).

## 10. Decisions for the human (act text options) and what stays unauthorized

The sequence: this draft → independent review → repair → re-review → the acts below, each separate.

1. **T-0 Adopt the protocol (no reads).** "Adopt THEORY-TRACK-PROTOCOL v[n] (sha …) as the governing protocol of a bounded theory track. D-ETR-1 = O1 and OMQ-14 stay in force for every other activity. No corpus read is authorized by this act."
2. **T-1 Route (choose one):**
   - **(a)** "The track deviates from OMQ-14 (G-LOG-0017) for its pre-registered thread manifests only, by this act, without a P3b amendment."
   - **(b)** "The deviation needs a P3b amendment (O3a, ETR l.71) with its own review and act."
   - **(c)** "Keep O1; no track reads." (= option A of G-LOG-0138)
3. **T-2 Firewall (D-ETR-2 as a condition):** "Confirm §6, channels 1-6 and the session separation, as a condition of any track read. Channels 3, 4 and 6 are decided before the human reads track results, or the non-decision is recorded."
4. **T-3 Scope of 2C (D-ETR-3):**
   - **(a)** "Extraction plus L0-L6 attack";
   - **(b)** "extraction only (L0 formalisation recorded, no attack)."
5. **T-4 H-19 route:** "D-ETR-4 is recorded as infeasible (§6). Track claims may reach H-19 only through S5b CORPUS candidates under ADD §7." Choose option (i) or (ii) of §6.
6. **T-5 Pilot parameters:** thread family (T-a / T-b), selection rule and seed, size bounds, byte cap, annex yes/no, replicate agreement threshold, review sample share.
7. **T-6 Tooling:** approval of the D-ETR-0 EP-01 plan, which includes the track reader, the location of the out-of-`.git` checkout and the witness decision (§7.2-7.3).
8. **T-7 Pilot read (only after T-0 to T-6 and a verified tooling review):** "Authorize one pilot read of manifest [sha …] under this protocol, up to the §8 pilot report. No second thread; no use of results in channels 1-6."

**Not authorized, by this draft or by any act above unless it says so:**
- corpus reads beyond T-7;
- any hold-out access or H-19 unseal; S5c;
- changes to prereg_v2, P3b, ADD, ARCH, `p3b_read_source.py` or production ledgers;
- run-3 outside G-LOG-0117; G3, G4 and G5;
- canonicalization (RA-4, ARCH l.295).

## 11. Risks and limitations

| Risk | Mitigation, or the residual |
|---|---|
| **Agent-reconstruction validity.** Extraction is an agent judgement; S4 showed run-to-run instability (GL l.602) | replicate extraction, anchor verification. Residual: two agents of one model share biases, so agreement is reliability, not validity (OP l.190) |
| **Selection by chronology** | Most files are undated (P3b l.1608-1611), so the dated thread is a non-random subset, and transition claims rest on few dated points. Residual: the claims are thread-scoped only (ACL-4, ARCH l.171) |
| **Thread selection bias** | the mechanical, pre-registered rule; no content inspection before selection |
| **Confirmation bias** | the null/Model 0 competitor is mandatory; the decisive test is persisted before the attack; the reviewer tries to falsify (OP §7) |
| **Circularity with the authors' framing.** Reading in the corpus's own terms can reproduce its self-description as "theory" | RA-9 term discipline; `artefact_risk`; the §1 non-equivalences; external correspondence is never evidence (P3b l.1520-1529) |
| **Multiplicity of claims** | the track makes no statistical claims. Each H-19 prediction from the track dilutes the shared Holm family (ADD l.252) |
| **Method artefacts and vacuity** (LDG l.20-23) | L1 vacuity checks; "could the method alone produce this?" in every record |
| **Contamination of S5 corroboration** | channels 5 and 6; the quarantine-style scan |
| **Prior exposure.** The researchers and P1-P3a have seen the corpus (ADD L-11, l.286-287) | stated, not corrected |
| **Conceptual overlap with the hold-out.** Hold-out terms occur in discovery files (ADD l.288-289) | the seal hides labels and files, not words. Stated |

## OPEN points (consolidated)

1. Thread family (T-a group or T-b window), selection rule and seed (§2.3).
2. Whether the undated annex is read (§2.4).
3. Route for the OMQ-14 deviation: this act alone, or a P3b amendment (O3a) (§2.5).
4. The `scale` value for thread claims (§4).
5. The `origin` value for track records (§4).
6. The `rs_id` namespace and run-id pattern (§4, §7.1).
7. How the LDG status path relates to RA-15 and §13.9a (§4).
8. Whether S5b may consume track records: option (i) or (ii) (§6).
9. Witness model for track reads under Model D (§7.2).
10. Location of the out-of-`.git` checkout and its access to corpus bytes and the seal (§7.3).
11. The review sample share for NO-THEORETICAL-CONTENT markers (§8).
12. The replicate agreement metric and threshold (§8).
13. Budget figures and the byte cap (§8).
14. Adoption and definition of the verdict "OPEN — INSUFFICIENT EVIDENCE" (§9).
15. Verdict criteria in general (§9).
16. The cap on track-originated H-19 predictions (§6, §11).
17. S5c status after P3B-ESC-0001 (§6, §9).
