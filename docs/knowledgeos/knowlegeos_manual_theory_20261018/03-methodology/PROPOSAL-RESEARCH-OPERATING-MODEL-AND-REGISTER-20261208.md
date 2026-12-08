# Proposal: a research operating model at corpus scale, and the Research Analysis and Integration Register (revised)

*Governance Engineer (nrna1-ba), 2026-12-08. Written at the Principal's instruction recorded at 2026-12-08T21:15:43Z; it replaces `PROPOSAL-RESEARCH-ANALYSIS-REGISTER-20261208.md` (`9a327bfbe`). A proposal for the Principal's decision: it is not binding and changes no Rulebook text. Nothing here is implemented, no material is migrated and canonical theory is unchanged. The consolidation hold stands; S0787 stays closed. Check: `03-methodology/checks/check_research_operating_model_proposal.py`. Labels: [V] verified against the files; [I] the GE's reading; [D] a design choice for the Principal.*

## D1 Proposal

### Rationale

The Professor's research results have no addressable home [V]. Findings sit in source-window sections: §8.196's heading alone carries about a dozen ideas in one sentence of some 450 words. The consolidation S0755–S0786 spent 3.50 of 9.81 active hours on reading and analysis (M7.11). That figure is the cost of a consolidation, which changed 109 book files and reviewed about 37. It is **not** a rate for reading sources, and no productivity figure is derived from it here.

**Corpus size.** The lane's own records do not confirm the corpus size of about 2,700 sources plus 1,500 [V]. `INCLUDED-CORPUS.tsv` has 516 rows, and S-IDs reach at least S0855 (the last row) and S2444 (Rulebook §2 step 6). The pilot will establish a rate; the corpus size needs its own count.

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
5. **Challenge by type** only where the claim is a candidate for integration or a contradiction (§2 step 2). Routine restatements carry no challenge.
6. **Close the source** (`close_source.py` unchanged).

**No book prose is written in Phase 1:** no chapter section, no summary, no index edit.

### Batches

- **A batch is a run of consecutive sources in index order**, sized by **lines**, not by file count, so that one session can hold it. The limit is a pilot parameter [D].
- At the end of a batch: the automated checks run; the verification queue receives the batch's mandatory items and its sample; the Principal receives **one short report**. It lists discoveries (new candidates), contradictions, open forks, and only the decisions that are the Principal's.
- **No per-batch settlement and no per-batch book edit.** This removes the commission, verifier and fix round per Part, and the copy maintenance, that the S0755–S0786 consolidation measured (W2, W3, W9, W11).

### Automated checks (tools, never judgement)

| Check | Fails when |
|---|---|
| Schema | an entry lacks a required field or uses a value outside the allowed list (D2) |
| Coverage | a source in the batch has no source record, or its lines read differ from its length |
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
| 1 | contradictions with an existing claim (SF, CMP, LOG); new candidates (SF, CMP, NOV) | routine entries and restatements: SF and CMP on a random sample per batch, its size fixed before the batch [D]. If the sample's failure rate passes a threshold set in advance [D], all routine entries of the batch are checked |
| 2 | every candidate for canonical integration; consequential deductions (LOG, FORM); important changes to an existing claim; every decision that closes a major fork | as Phase 1 for re-read material |

**Outcomes and their meaning:**
- A failed SF rejects **the interpretation**.
- A failed LOG, EMP or FORM rejects **the claim**.
- Each verification report states what was checked, what was not, and what remains open.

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

**Quality criteria, set before the pilot [D]:**
- no coverage gap;
- the SF and CMP sample failure rate below the threshold set;
- every mandatory item verified in its scopes;
- zero procedural questions to the Principal.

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
| Verification | records: scope (SF · CMP · LOG · EMP · FORM · NOV) · verifier · report · date · outcome (holds · fails · partly) · what was not checked |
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
| 2 | After migration | the register, for each claim migrated; the book's canonical theory for established results; window sections become generated views |
| 3 | Migrating without loss | not all at once: a concept is migrated when Phase 2 revisits it. Its window claims become entries, item by item, with a recorded mapping (section claim → RI-IDs). An unmapped item blocks the switch for that concept |
| 4 | Provenance and history | entries cite S-IDs and lines; the decision record and settlements stay as they are; each migrated entry cites its section and settlement |
| 5 | Tracing generated views | every generated paragraph carries its RI-IDs; a check fails on a paragraph without one |
| 6 | Changes and corrections | append-only revision lines; a superseded interpretation is kept with its reason |
| 7 | Open alternatives in generated theory | rendered as an open fork, both lines shown, never merged |
| 8 | Consistency | regenerate and compare (the "Generated views" check) |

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

- **Section and sources.** §8.196 (settled 2026-12-05), with its sources S0731 and S0733–S0736. All five are outside the held window [V]: §8.196 is not among the 109 files of `M7-PER-FILE-EFFORT-S0755-S0786.tsv`.
- **Blind reading.** A fresh Professor session reads the five sources in full and writes source records and claim entries. It writes to a trial file under `06-theory/manuscript/review/`, not the book. **§8.196 is excluded from its searches until its entries are written**, so that the comparison is not anchored on the settled text.
- **Verification.** A verifier applies D1's rules.
- **Comparison.** The GE compares, item by item, the entries against §8.196's claims, open questions and "What does not hold". It records each item as **gained, lost, clarified or misclassified**.
- **Measurement.** Active time per role by the M7.2 rule; entries, relations and verification items by scope; the effort against the original consolidation's records for that window, where they allow it.
- **Acceptance criteria [D]:**
  - no item of §8.196 lost without a reason;
  - every misclassification explained;
  - SF and CMP failures below the threshold;
  - the six D4 kinds each occurring or shown absent;
  - lower administrative time than the window's original consolidation, measured by the same rule.
- **What it does not touch.** §8.196 stays unchanged. The trial changes no canonical theory and no Rulebook text.

## D7 Decision register

| # | Decision for the Principal | GE recommendation [I] |
|---|---|---|
| 1 | Accept the two-aggregate model (source record, claim entry), with concept as a tag | accept |
| 2 | Accept the two phases, with no book prose in Phase 1 | accept |
| 3 | Authorise the trial on §8.196 (it reads settled sources during the hold) | authorise |
| 4 | The pilot's sources: (a) the next 50 in order, which needs the hold and S0787 decided; or (b) 50 settled sources | (a), after the trial |
| 5 | The pilot's parameters: batch size in lines, top-k, sample size, failure threshold | set by the GE before the pilot; approved by the Principal |
| 6 | Whether the register becomes authoritative for new reading from the pilot on | decide after the trial |
| 7 | When Phase 2 starts, and the migration rule of D3 | after Phase 1, or by concept when needed |
| 8 | A Rulebook amendment to v1.7 (§2 steps 3–9, §6, settlement) to carry this | drafted only after 3–6 are decided |
| 9 | What happens to the held window S0755–S0786: settle under v1.7, or re-read under the new model | the Principal's call |
| 10 | A count of the corpus (the 2,700 plus 1,500 figure is not in the lane's records) | commission it; it is mechanical |

## Completion standard

| # | The standard asks | Where answered |
|---|---|---|
| 1 | complete corpus coverage | reading workflow step 1; coverage and order checks |
| 2 | each significant idea addressable | claim entries; the atomicity rule |
| 3 | novelty kept apart from truth and verification | the relation edges and the verification scopes are separate fields; the NOV scope |
| 4 | alternatives and contradictions preserved | approach records; contradiction edges; §5 forks |
| 5 | every finding traced to its sources | the Sources field; the references check |
| 6 | Phase 2 supported | retrieval by CON-ID and RI-ID; D3 migration by concept |
| 7 | less duplicate writing and mechanical work | no book prose in Phase 1; generated views; tools for checks |
| 8 | independent verification of consequential claims | mandatory items by scope |
| 9 | one home, history kept | D3; append-only revisions |
| 10 | Rulebook and theory decisions with the Principal | D7; nothing here binding |
