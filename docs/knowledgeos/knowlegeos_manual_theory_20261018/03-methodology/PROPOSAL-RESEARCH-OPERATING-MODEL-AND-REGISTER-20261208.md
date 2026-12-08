# Proposal: a research operating model at corpus scale, and the Research Analysis and Integration Register (revised)

*Governance Engineer (nrna1-ba), 2026-12-08. Written at the Principal's instruction recorded at 2026-12-08T21:15:43Z; it replaces `PROPOSAL-RESEARCH-ANALYSIS-REGISTER-20261208.md` (`9a327bfbe`). A proposal for the Principal's decision: it is not binding and changes no Rulebook text. Nothing here is implemented, no material is migrated and canonical theory is unchanged. The consolidation hold stands; S0787 stays closed. Corrected at the Principal's instruction recorded at 2026-12-08T21:24:27Z (see "Change and integrity report"). Checks: `03-methodology/checks/check_research_operating_model_proposal.py`, `03-methodology/checks/check_operating_model_corrections.py`. Labels: [V] verified against the files; [I] the GE's reading; [D] a design choice for the Principal.*

## D1 Proposal

### Rationale

The Professor's research results have no addressable home [V]. Findings sit in source-window sections: §8.196's heading alone carries about a dozen ideas in one sentence of some 450 words. The consolidation S0755–S0786 spent 3.50 of 9.81 active hours on reading and analysis (M7.11). That figure is the cost of a consolidation, which changed 109 book files and reviewed about 37. It is **not** a rate for reading sources, and no productivity figure is derived from it here.

**Corpus size** (`03-methodology/CORPUS-INVENTORY-20261208.md`, reproducible) [V]. The full-coverage rule governs the allowed list minus the Principal's exclusions, in index order: 2,353 sources, 706 of them read in full, 1,640 remaining after S0786. The index has 2,779 entries and the allowed list 2,734. A separate collection of about 1,500 is in none of the lane's lists. The pilot will establish a rate.

### Governing principle

**First achieve complete intellectual coverage; then achieve theoretical compression.**
- **Phase 1** reads every permitted source in full, in index order, and records what it contributes.
- **Phase 2** revisits concepts across all their sources and writes concise canonical theory.

No source and no significant alternative is discarded because it does not appear in the final narrative.

### The model in DDD terms [I]

The register has **two aggregates**, because they protect different invariants:

| Aggregate | Invariant it protects | Created when |
|---|---|---|
| **Source record** (one per source) | coverage: the source read in full, in order; its lineage; its reconstruction on its own terms | Phase 1, once per source |
| **Claim entry** (one per assessable claim) | the claim's provenance, its relations to existing knowledge, and its verification scopes | Phase 1, as many as the source contributes |

Two further notions are **not** separate records, so that records do not multiply:
- **Concept**: a tag drawn from the existing `CONCEPT-REGISTER.tsv` (CON-IDs). It groups claims, and Phase 2 retrieves by it.
- **Evidence or derivation**: fields inside a claim entry (source lines, a derivation, a test). Evidence becomes a record only when several claims share it.

An **approach** (one competing line) is a named set of claim entries with its assumptions. It is recorded as a fork, as §5 already does (F-IDs).

**Where this follows the reviewer, and where it differs [I]:**
- The first text asks for one compact record per source; the third asks for one entry per idea. Both are right, for different invariants, hence the two aggregates.
- Comparing ideas is the Professor's intellectual work. Tools retrieve the candidates (`book_search.py`, lexical and `--meaning`); they do not classify.
- Phase 1 still needs some verification. Phase 2 builds on Phase 1's classifications, so a misread source in Phase 1 would carry into the theory unseen. Source fidelity and comparison accuracy are therefore sampled during Phase 1 (see the verification section).

### Atomicity rule

A claim entry is atomic when its source support, each of its relations, and each verification scope can be judged on their own without reference to its other parts. **Split** a candidate entry when two of its parts could receive different verification outcomes, or different relations to the same target. **Do not split** below a proposition: a sentence of explanation is not an entry.

The earlier Knower example fails this rule. It held at least three claims: the Knower as a component; the Knower as a human; and observer and Knower kept apart. D4 splits them.

### Reading workflow (Phase 1, per source)

1. **Read in full, in index order** (Rulebook §3 unchanged). The source record states the lines read against the file's length.
2. **Reconstruct on its own terms** in the source record (§2 step 1a): its concepts, claims, methods, conclusions and limits, and an **Across** line on the other sources in the batch.
3. **Extract claim entries** under the atomicity rule. A restatement is a short entry: a relation of kind *restatement* with its target and a one-line reason (§2 step 3a).
4. **Compare** each claim (see the comparison method) and record relation edges.
5. **Challenge by type** (§2 step 2) for every **substantive** entry: a substantive extension, an alternative approach, a new candidate, a contradiction, or an unresolved or ambiguous claim. Only a **routine restatement** (no difference from its target) carries no challenge. A Phase 1 challenge may end unresolved: the Professor records the strongest objection, what would settle it, and a next action, without deciding the claim's final status. Final verification may wait for Phase 2, but the challenge may not.
6. **Attest and close.** The Professor attests in the source record that its reconstruction covers every part of the source (see below), then closes it (`close_source.py` unchanged).

### Technical and intellectual coverage

- **Technical coverage** means the whole source is accounted for: a source record exists, and the lines read equal the file's length. A tool checks it. **It says nothing about whether the source's ideas were captured.**
- **Intellectual coverage** means the source's significant ideas, arguments, assumptions, methods, evidence, limits and alternatives are understood and represented in claim entries.

**Extraction-completeness safeguard:**

| Part | Rule |
|---|---|
| What the Professor attests | the source record's **part map**: the source divided into its parts (sections, replies or line ranges), each with either the RI-IDs it yields or "no claim", with a reason (for example: a digest of L1–1513, or a copy). A part with neither fails the schema check |
| What the source record contains | the reconstruction; the part map; a list of what the source itself calls its main points, conclusions or open questions, each mapped to an RI-ID or a reason |
| What the verifier checks | reads the source independently and lists its significant ideas **before** opening the entries (a blind inventory, as §2 step 3a.5 uses today). The verifier then matches its list to the entries. An item on its list and not in the entries is an **omission** |
| Mandatory | every source with more than one argument line or with a competing approach in its part map; every source yielding a new candidate or a contradiction |
| Sampled | other sources, by a reproducible random draw per batch (see "Sampling") |
| Recording | an omission is a finding against the source record. The Professor adds the entry, or answers why it is not significant. The finding, the answer and the added RI-ID are kept as revision lines |

**No book prose is written in Phase 1:** no chapter section, no summary, no index edit.

### Batches

- **A batch is a run of consecutive sources in index order**, sized by **lines**, not by file count, so that one session can hold it. The limit is a pilot parameter [D].
- At the end of a batch: the automated checks run; the verification queue receives the batch's mandatory items and its sample; the Principal receives **one short report**. It lists discoveries (new candidates), contradictions, open forks, and only the decisions that are the Principal's.
- **No per-batch settlement and no per-batch book edit.** This removes the commission, verifier and fix round per Part, and the copy maintenance, that the S0755–S0786 consolidation measured (W2, W3, W9, W11).

### Automated checks (tools, never judgement)

| Check | Fails when |
|---|---|
| Schema | an entry lacks a required field or uses a value outside the allowed list (D2) |
| Coverage (technical only) | a source in the batch has no source record; its lines read differ from its length; or a part in its part map has neither RI-IDs nor a reason |
| References | an S-ID or a line range does not exist (`line_ref_check.py`); a quotation does not match (`corpus_quote_check.py`) |
| Relation targets | a relation's target ID (book claim, CON-ID, register entry, F-ID) does not resolve |
| Novelty scope | a *new candidate* relation has no logged search ID (`branch_search.py --log`) |
| Verification records | a scope is marked as checked without a verifier, report, date and outcome |
| Generated views | a view differs from its regeneration (only once views exist, W9) |
| Order | a source is closed before an earlier one in the index |

### Comparison method

1. Search the book and the register with `book_search.py` (lexical and `--meaning`) and the register's own index, by the claim's terms and its CON-IDs.
2. Read the top hits whole (the number is a pilot parameter; v1.7 uses 5).
3. Record **one relation edge per target** where one holds: kind, target ID, and a one-line reason.
4. For a *new candidate*, record the logged corpus search and the outside-literature status: searched, or not searched. *New candidate* always means new relative to the searched corpus, never original in the academic literature.

### Verification

Verification is scoped. Six scopes are recorded separately:
- **SF**, source fidelity;
- **CMP**, comparison accuracy;
- **LOG**, logical or conceptual validity;
- **EMP**, empirical or evidential support;
- **FORM**, formal or mathematical validity;
- **NOV**, the novelty search's scope.

An entry is never "verified" in general; it is verified in a named scope.

| Phase | Mandatory, every item | Sampled |
|---|---|---|
| 1 | contradictions with an existing claim (SF, CMP, LOG); new candidates (SF, CMP, NOV); extraction completeness of the mandatory sources (blind inventory) | routine entries and restatements: SF and CMP on a random sample per batch, its size fixed before the batch [D]. If the sample's failure rate passes a threshold set in advance [D], all routine entries of the batch are checked |
| 2 | every candidate for canonical integration; consequential deductions (LOG, FORM); important changes to an existing claim; every decision that closes a major fork | as Phase 1 for re-read material |

**What a verification judges.** Each verification record names its object: the **source interpretation** (SF); the **comparison** (CMP); the **argument or reasoning** (LOG); the **proof or derivation** (FORM); the **empirical evidence** (EMP); or the **novelty search** (NOV). The status of the **underlying proposition** is a separate field. It changes only by the Professor's revision, with reasons, never as a direct consequence of one scope's outcome.

| Outcome | Meaning | Consequence |
|---|---|---|
| supported within the stated scope | the object holds, within the recorded scope | none; the scope is recorded |
| unsupported by the presented evidence | the evidence given does not carry the claim | the proposition becomes *unsupported*, not false; next action: find evidence, or narrow the claim |
| reasoning or derivation invalid | the conclusion does not follow from the stated premises, or the proof has a gap | the argument or proof is marked invalid; the proposition is *not established by this argument*; it may still hold for another reason |
| contradicted by identified evidence | named evidence conflicts with the claim | the proposition is *contested*: a contradiction edge to the evidence; the Professor revises, narrows or keeps it with reasons |
| inconclusive | the check cannot decide | the open point is recorded, with what would decide it |
| partially verified | some parts hold and others were not checked or did not hold | each part is listed with its own outcome |

A failed SF still rejects **the interpretation**: the entry is corrected against the source, and the claim, as the source makes it, is untouched. Each verification report states what was checked, what was not, and what remains open.

**The verifier's role.** The verifier challenges with reasons. The Professor answers in the entry. The verifier does not write theory.

### Alternatives and contradictions

- An approach records:
  - its claim entries and its assumptions and definitions;
  - its mechanism, and the problem it addresses;
  - its strengths, limits and conditions of application;
  - the point where it parts from its rivals, and the **kind of difference**: factual, definitional, methodological, normative or other.
- A contradiction is a relation edge of kind *contradiction*. It may lie **within a source**, **between sources**, or **between a source and the book**.
- Forks follow Rulebook §5 unchanged.
- The Professor may recommend a resolution, with its reasons and evidence. An unresolved fork stays visible in every generated view.

### Principal boundaries

| The Principal decides | The Professor decides (with stated reasons) | The GE does | Tools do |
|---|---|---|---|
| normative questions (§5); any change to full coverage or to index order; adopting the pilot's parameters; switching authority to the register; the start of migration and of Phase 2; Rulebook changes | relations; definitional and technical choices (§5); proposed locations; requests for verification | workflow; checks and their upkeep; measurement; escalating authority questions | the checks above; generated views |

### Pilot (50 sources, after the trial)

**Which 50 sources [D].** "Representative" selection conflicts with index order and would re-read settled sources. There are two options:
- **(a)** the next 50 permitted sources in index order after the held window. This needs a decision on the hold and on S0787.
- **(b)** 50 settled sources, stratified by length, difficulty and overlap, read anew. This gives a comparison baseline, but repeats reading already done.

The GE recommends (a), with (b)'s comparison taken from the trial.

**Measures:**
- lines read;
- active time per role (Professor, verifier, GE) by the M7.2 rule, derived from timestamps and never per file;
- the number of tool runs;
- source records completed;
- claim entries, by relation kind;
- new candidates;
- contradictions;
- open forks;
- verification items, by scope and outcome;
- corrections after verification;
- sample failure rate;
- the Principal's questions, procedural against substantive.

**Sampling.** All of these are set before the batch and recorded [D]:
- **The sampling unit:** for SF and CMP, a claim entry; for extraction completeness, a source.
- **The selection method:** a seeded random draw. The seed is the batch's first S-ID and the draw is made by script, so it can be reproduced.
- **The size and the failure threshold.**

A failed sample (failures above the threshold) extends the check to every routine item of that kind in the batch. A passed sample **cannot replace a mandatory** check: mandatory items are drawn separately and are never counted in a sample.

**Definitions:**
- A **coverage gap** is a governing source not closed in order, or a part of a source with neither entries nor a reason.
- A **misclassification** is a relation, or a routine/substantive label, that the verifier shows wrong against the cited target or lines.

**Quality criteria, set before the pilot [D]:**
- no coverage gap;
- the SF, CMP and extraction-completeness sample failures below the thresholds set;
- every mandatory item verified in its scopes;
- omissions found in mandatory sources reported, with their kind.

**The Principal's questions** are measured as procedural and substantive, separately. A legitimate governance question is never counted against the pilot. Speed alone is not an acceptance criterion: the pilot passes on quality first, then efficiency.

**Effort.** The corpus total is calculated only from the pilot's measured rate. No figure is given here.

## D2 Register schema

**Source record:**

| Field | Values |
|---|---|
| S-ID, path, index position | from `INCLUDED-CORPUS.tsv` |
| Lines read / length | integers; equal at close |
| Lineage | one voice with S-IDs · shown independent (how) · unknown |
| Reconstruction | prose, on the source's own terms |
| Across | one paragraph on the batch's other sources |
| Claim entries | the list of RI-IDs |
| Closed | the `close_source.py` record |

**Claim entry:**

| Field | Values |
|---|---|
| ID | `RI-<S-ID>-<n>` |
| Claim | one proposition, label Src / Ded / Int / Hyp |
| Own words | the Professor's explanation |
| Sources | S-IDs with line ranges; lineage per §2 step 3a.3 |
| Concepts | CON-IDs |
| Relations | edges: kind (restatement · extension · alternative · contradiction · new candidate) · target ID · reason; zero or more, several kinds allowed |
| Approach | an F-ID, where the claim belongs to a competing line |
| Assessment | challenge by type, where required |
| Verification | records: scope (SF · CMP · LOG · EMP · FORM · NOV) · verifier · report · date · object · outcome (supported within the stated scope · unsupported by the presented evidence · reasoning or derivation invalid · contradicted by identified evidence · inconclusive · partially verified) · what was not checked |
| Proposition status | open · supported (in which scopes) · unsupported · not established by its argument · contested · withdrawn (reason) · rejected (reason, by the Professor's revision) |
| Reading state | understood · needs further reading (what) |
| Next action | integrate (Phase 2) · research further (what) · verify (scopes) · reject (reason) |
| Revisions | append-only: date · change · reason · superseded text kept |

**Approach (fork) record:** F-ID · claim entries · assumptions · mechanism · problem · strengths and limits · conditions · point of parting · kind of difference · status (open · resolved, with its reason · withdrawn by its own line).

## D3 Lifecycle and authority

**A claim's states:** extracted → compared → (queued for verification) → [Phase 2] developed → integrated · kept open · rejected · superseded. Every transition is a revision line; nothing is deleted.

**Answers to the eight authority questions:**

| # | Question | Proposal |
|---|---|---|
| 1 | Authoritative before migration | the book and its settled window sections, as now |
| 2 | After migration | the register is the **authoritative research record** of each migrated claim (provenance, relations, alternatives, verification, history). Canonical theory is the **approved theoretical presentation** of established results, not a second record of them. Window sections become generated views |
| 3 | Migrating without loss | not all at once: a concept is migrated when Phase 2 revisits it. Phase 2 begins only after complete coverage, so migration does too. Its window claims become entries, item by item, with a recorded mapping (section claim → RI-IDs). An unmapped item blocks the switch for that concept |
| 4 | Provenance and history | entries cite S-IDs and lines; the decision record and settlements stay as they are; each migrated entry cites its section and settlement |
| 5 | Tracing generated views | every generated paragraph carries its RI-IDs; a check fails on a paragraph without one |
| 6 | Changes and corrections | append-only revision lines; a superseded interpretation is kept with its reason |
| 7 | Open alternatives in generated theory | rendered as an open fork, both lines shown, never merged |
| 8 | Consistency | regenerate and compare (the "Generated views" check) |

**When the register and a view disagree.**
- **A generated view** that differs from its regeneration is wrong by definition: it is regenerated, and nothing is edited by hand.
- **Canonical theory**, the approved presentation, may be shorter than its entries, but each statement cites its RI-IDs and may not say more than they support. A statement that diverges is a finding:
  - either the theory is corrected to its entries;
  - or the entries are revised through the verification and the Principal's approval that a change to an established claim requires.

  Nothing is reconciled silently.
- Old window sections, settlements, decision records and the migration mapping are kept unchanged as history.
- A concept cannot switch authority while any of its old claims is unmapped.

**For new reading.** From the first pilot batch, if the Principal approves, the register is authoritative for that reading. The book is not edited in Phase 1. A Phase 1 claim therefore never competes with a book claim: it relates to it by an edge.

## D4 Worked examples

**All six examples are illustrative.** The GE recast them from the settled section §8.196 (consolidation S0724–S0754). No original source was read, so they show the layout and the relations, not source fidelity. The trial (D6) tests that.

#### Simple restatement (illustrative)
**RI-S0733-01.** "Statement ≠ Dimension": a statement expresses a dimension (S0733 L183, L225, L237) [Src].
- Relation: restatement of §8.191 C3, and of §8.192 C2 (S0713), one voice. Reason: same distinction, motivated by an example, not derived.
- Verification: SF and CMP sampled.
- Next action: none.

#### Genuine extension (illustrative)
**RI-S0733-02.** The knower is a component of every observation and of the ontology, (N, R_t, S*_t, K_t) (S0733 L76) [Src].
- Relation: extension of §8.49 C2 and §8.51 C4 ("Who knows?" answerable). Reason: it adds the knower to the model's basic things.
- Verification: CMP (mandatory if proposed for integration).

#### Multiple relationships (illustrative)
**RI-S0735-01.** The Knower is the human who needs to understand and act; KnowledgeOS is "an epistemic instrument for the Knower" (S0735 L8, L75) [Src].
- Relation 1: restatement in direction of §8.23 C9 and of Ch. 1's human-authority premise.
- Relation 2: contradiction with RI-S0733-02 read with S0733's observer example, an infrastructure scan, under S0733's identification of Knower and Observer.
- Resolution offered: the two hold together only with observer and Knower kept apart [Ded, under that identification]. That is its own entry, RI-S0735-02, with a mandatory LOG check.

#### Competing approaches (illustrative)
**Fork: what the ideal state is.**
- Line A (S0731): the ideal state is the Knower's perspective on Ω.
- Line B (S0734 L108–110): the ideal state is a property of the observed object.
- Kind of difference: definitional. Status: A withdrawn by its own line (S0734 L74–80). B is in direction with §8.195 C3.
- Both are kept; T8-12 receives both as input.

#### Contradiction (illustrative)
**RI-S0734-01.** S0734 lists six primitives (L1319), omitting the relationship its own §12 calls missing as a first-class primitive [Src].
- Relation: contradiction **within the source**.
- Verification: SF mandatory.
- Next action: research further (does the source's later text resolve it?).

#### Unresolved (illustrative)
**RI-S0733-03.** Gap_t = S*_t − K_t, offered "conceptually" (S0733 L1162–1167) [Src].
- Reading state: needs further work. The difference is defined only componentwise, on the shared components, and for V and R only with a value comparison the source does not give [Ded, under the stated reading].
- Relation: none yet; it feeds T8-12.
- Next action: research further (a definition of the comparison).

## D5 Verification and automation boundary

| Task | Kind | Independent verification | Principal |
|---|---|---|---|
| reading, reconstruction, extraction, relations, challenge, approaches, locations | intellectual (Professor) | per the verification table | no |
| schema, coverage, references, quotes, relation targets, order, generated views | mechanical (tools) | no; the tool's own tests | no |
| a terminology change with an approved mapping | mechanical for default cases; intellectual for the rest (W11) | the rule, and a sample of default cases | approves the mapping |
| process records, measurement, check upkeep | administrative (GE) | no | no |
| normative questions, coverage or order changes, authority switch, migration start, Rulebook | governance | n/a | yes |

## D6 Trial plan

- **Section and sources.** §8.196 (settled 2026-12-05), with its sources S0731 and S0733–S0736 [V].
  - **S0732** is not in the index: it is an ID gap, and no file carries that number (`CORPUS-INVENTORY-20261208.md` §4). In index order, S0731 is followed by S0733, so the set is the complete run that §8.196 covers.
  - The five sources are outside the held window: §8.196 is not among the 109 files of `M7-PER-FILE-EFFORT-S0755-S0786.tsv`.
  - **Representativeness [I]:** one conversation, one lineage, two exact copies (S0736 of S0735's second reply; S0735 repeating its first reply). The set exercises restatement, extension, alternative, contradiction and unresolved claims (D4), and the copy rules. It does not represent independent sources, formal mathematics, or very long files. The pilot must cover those.
- **Blind reading.**
  - A fresh Professor session reads the five sources in full, writes source records and claim entries, and attests its part maps.
  - It writes to a trial file under `06-theory/manuscript/review/`, not the book.
  - Its comparison base is a **frozen copy of the book as it stood before the S0724–S0754 consolidation added §8.196**, prepared by the GE as consolidations already do. The Professor's no-history rule is unchanged.
- **Blindness limits [V, then I].** In the live book, besides §8.196 itself, 11 files cite S0731, S0733–S0736 or §8.196: the theory map, the Ch. 8 index, TODO, summary and change log, and §8.197–§8.201 and §8.204. The frozen copy removes all of them. What it cannot remove:
  - concepts that entered the book in the same consolidation from neighbouring sources;
  - what the instructions of the trial itself reveal.

  The commission names no claim of §8.196. Residual anchoring is reported as a limit, not assumed absent.
- **Verification.** An independent verifier:
  - makes a blind inventory of the five sources;
  - checks extraction completeness against the part maps;
  - checks SF on every entry (the trial is small);
  - checks CMP against the frozen copy;
  - checks LOG on each deduction.
- **Comparison.** The GE compares, item by item, the trial's entries against §8.196's claims, open questions, "What does not hold" and challenges. It records each item as:
  - **information gained**;
  - **information lost**;
  - **clarified**;
  - **misclassified**;
  - **omitted ideas** (in §8.196, not in the entries, nor in the verifier's inventory);
  - **alternative approaches newly recognised**;
  - **verification findings**;
  - **differences the sources cannot resolve**.

  §8.196 stays unchanged.
- **Effort measurement.**
  - The M7.2 rule, per role: Professor, verifier, GE. Each role's time is split into intellectual research, verification, mechanical checks and administration, as far as the records allow; the rest is marked unknown.
  - **What cannot be compared:** the original S0724–S0754 consolidation covered 31 sources and many book files, with activities beyond these five. Its records do not separate the time spent on §8.196's sources. No before-and-after productivity figure is drawn. The trial's figures are reported on their own, with any activity that is genuinely comparable (for example, verifier rounds per section) listed separately.
- **Acceptance criteria [D]:**
  - no item of §8.196 lost without a reason;
  - every misclassification and omission explained;
  - SF, CMP and extraction-completeness findings within the thresholds set before the trial;
  - the six D4 kinds each occurring or shown absent;
  - administrative time reported as a share of the trial's own time.
- **What it does not touch.** §8.196 stays unchanged. The trial changes no canonical theory and no Rulebook text, and it does not resume the held consolidation.

## D7 Decision register

Every entry is a recommendation [I], not a decision. Approving the architecture does not approve its implementation.

**Stage A: before the trial**

| # | Decision | GE recommendation |
|---|---|---|
| A1 | Accept the two-aggregate architecture (source record, claim entry; concept as a tag) in principle | accept |
| A2 | Accept the two-phase strategy, with Phase 2 only after complete coverage | accept |
| A3 | Authorise the §8.196 trial during the hold, as a narrow exception | authorise |
| A4 | Accept the trial's source set, frozen-copy blindness, verification and thresholds | accept, thresholds set by the GE before the trial |

**Stage B: after the trial**

| # | Decision | GE recommendation |
|---|---|---|
| B1 | Does the design pass the trial | on the trial report |
| B2 | Schema or workflow changes | on the trial report |
| B3 | May the register become authoritative for new reading | on the trial report |
| B4 | Commission the 50-source pilot | only after B1, and after C1 and C2 |
| B5 | The pilot's batch size, sampling unit, sizes and thresholds | set by the GE before the pilot, approved by the Principal |

**Stage C: separate governance decisions**

| # | Decision | GE recommendation |
|---|---|---|
| C1 | The disposition of S0755–S0786 | the Principal's call; not decided by the new model |
| C2 | Whether and when S0787 may be opened | the Principal's call |
| C3 | The start of Phase 2. **Phase 2 begins only after** the governing set is read (`CORPUS-INVENTORY-20261208.md`). Any narrow exception is a separate decision of the Principal, with its scope stated | after complete coverage |
| C4 | Migration of existing concepts and claims | in Phase 2, by D3 |
| C5 | Any Rulebook amendment | drafted only after B1–B3 |
| C6 | What "another 1,500 sources" refers to (no lane list holds it; 1,640 governing sources remain after S0786) | the Principal to say |

## Change and integrity report

**What changed in this proposal**, against `9e70f0945`, at the instruction of 2026-12-08T21:24:27Z:
1. Technical and intellectual coverage separated, with an extraction-completeness safeguard: part map, attestation, blind inventory, mandatory and sampled sources, omissions recorded.
2. The verification outcome model: six outcomes on named objects, and a separate proposition status. The rule "a failed LOG, EMP or FORM rejects the claim" was removed.
3. The Phase 1 challenge widened to every substantive entry, with unresolved challenges allowed.
4. The phase boundary: Phase 2 only after complete coverage; the earlier option of starting it concept by concept removed; any exception reserved to the Principal.
5. Authority: the register as the research record and canonical theory as its approved presentation; a rule for disagreements.
6. The trial: S0732 explained; representativeness, frozen-copy blindness and its limits; verification; comparison categories; effort reported without a productivity comparison.
7. Pilot criteria: sampling unit, method, failure rule; mandatory never replaced by a sample; definitions; procedural questions measured, not zero.
8. Decisions split into Stages A, B and C.
9. The corpus size now cited from the inventory. **The GE's earlier statement that the lane's records do not confirm about 2,700 was wrong**: it counted the F-series record instead of the index and the allowed list.

**Numbering.** The instruction's deliverables map onto this package as follows:
- D1 is this document;
- D2 is `CORPUS-INVENTORY-20261208.md` with `checks/corpus_inventory.py`;
- D3 is "Technical and intellectual coverage" and "Verification" above;
- D4 is section D6 here;
- D5 is section D7 here;
- D6 is this report.

**Not changed:** the two aggregates; the atomicity rule; relation edges; the verification scopes; the approach records; D3's eight answers (except rows 2 and 3); the D4 examples, all still illustrative.

**Integrity:** no register was implemented; nothing was migrated; no authority was switched. No canonical theory, Rulebook text or source was changed or opened. No pilot was started. S0787 was not opened, and the hold stands. Checks run: `check_research_operating_model_proposal.py`, `check_operating_model_corrections.py` and `corpus_inventory.py --check`.

## Completion standard

| # | The standard asks | Where answered |
|---|---|---|
| 1 | complete source reading in index order | reading workflow step 1; the technical coverage and order checks; the inventory's governing set |
| 2 | omissions in intellectual extraction detected | the part map, attestation and blind inventory (extraction-completeness safeguard) |
| 3 | ideas and claims independently assessable | claim entries; the atomicity rule |
| 4 | provenance, lineage, alternatives and contradictions preserved | Sources and lineage fields; approach records; contradiction edges; §5 forks |
| 5 | an argument's validity kept apart from a claim's truth | the outcome model on named objects; the separate proposition status |
| 6 | focused verification without needless cycles | mandatory items by scope; seeded samples; no per-batch settlement |
| 7 | the Phase 1 / Phase 2 boundary kept | C3; no book prose in Phase 1; migration in Phase 2 only |
| 8 | one research record with traceable canonical theory | D3, rows 2 and 3, and the disagreement rule |
| 9 | efficiency measured without misleading comparisons | the trial's effort section; the pilot's measures; no productivity figure |
| 10 | governance and implementation with the Principal | D7, Stages A–C; nothing here binding |
