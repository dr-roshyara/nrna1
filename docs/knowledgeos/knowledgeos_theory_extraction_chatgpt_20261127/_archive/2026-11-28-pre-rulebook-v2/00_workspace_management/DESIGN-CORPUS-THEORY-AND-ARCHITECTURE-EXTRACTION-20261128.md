# Corpus theory and architecture extraction: review and design (2026-11-28)

| Field | Value |
|---|---|
| Status | **APPROVED AS A TRIAL (2026-11-28).** The Principal (verbatim): "approved as written", for the decision line in §D5. That decides Q-A (independent of `MT/`), Q-B (allow-listed corpus files to ChatGPT, under the §D5 conditions; the Principal confirms the data controls), Q-C (Parts B–D as a trial), Q-E (the product is KnowledgeOS; results are proposals to the implementation track) and Q-F (no wider grant). Implemented: `tools/` (two tools and a shared schema, 14 tests) and BATCH001–004 (`02_reading_analyses/corpus/PILOT-RUNBOOK.md`). The prompt is now v0.3 |
| The Principal's words (2026-11-28, verbatim) | "Analyse the second review above and reveiw as Senior DDD Architect." · "Our main aim is to read the knowledge os corpus and extract the theory systematically." · "I accept the recommendations written in the document." · "follow the prompt instructions if you agree. if you disagree, write your disagreements first." · "Focus on how we can extract the intellectual theory and the architecture from the doucuments" |
| Roles asked of Claude Code | Senior DDD Architect (review); prompt engineering; Clean and Hexagonal architecture; implementation engineer |
| Labels | **[V]** checked in the repository · **[I]** interpretation · **[P]** proposal · **[D]** the Principal's decision |
| Companion | `PROMPT-CORPUS-EXTRACTION-v0.1.md` (this folder): the ready-to-use ChatGPT prompt for Part B, tier 1 |

---

# Part A — Review of the adviser's comprehensive analysis

## A0. Verdict

**[I] The adviser's review is accurate about the workspace as it was designed:** for close reading of one or two outside sources at a time. I agree with nearly all of it (A1).

**[D] The Principal's stated aim changes the problem:** "read the knowledge os corpus and extract the theory systematically". Every document in this workspace, the adviser's review included, was designed for a different problem.

**[I] The adviser's closing advice, "stop designing the workspace and start using it", is right for a book. It is wrong for the corpus without one design step.** That step is Part B. Disagreements come first (A2), as the Principal asked.

## A1. What I agree with, and apply

| # | Adviser recommendation (accepted by the Principal) | Applied |
|---|---|---|
| 1 | Keep the structure: folders, the core of five, the A–E cycle, the five derivation classes, the separate status dimensions, the strategic DDD separation, the roles, selective synthesis, no automatic manuscripts | kept unchanged. In Part B they become **tier 2** (close reading) |
| 2 | **Model C** for source storage: store a source file only when permitted and appropriate | applied to outside sources. Corpus files are already in the repository, so Part B stores a **pointer** (path + sha256 from the allowed list), never a copy |
| 3 | Keep `DSC` (intellectual discussion) and `DS` (discovery session) distinct | kept |
| 4 | `reading_index.md` is an index of sources read; `workspace_status.md` is a snapshot | kept. Part B adds a machine-checkable coverage ledger for the corpus, because an index of 2,734 rows is not readable by hand |
| 5 | The provenance header is metadata and must not crowd out the analysis | kept |
| 6 | One independent review after the first one or two readings, not after every reading | kept. Part B places it after the pilot (B7) |
| 7 | ChatGPT must challenge, not confirm. Each reading names the strongest counterargument, possible misreadings (the author's and its own), alternatives, what would change the conclusion, and what is unknown | built into the prompt as mandatory fields (B5) |
| 8 | AI confirmation bias is the highest risk | agreed. Part B adds a **mechanical** guard: every extracted item must carry a verbatim quote, which Claude Code checks against the source lines (B4) |
| 9 | The first reading is a trial, not adoption of a permanent method | recorded as the Principal's decision |

## A2. Disagreements and corrections (written first)

**A2.1 The method was designed for one or two books. The corpus is 2,734 files.**
- [V] The corpus frame is `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`:
  - **2,734 rows, 1,697,488 lines in all**, 0 files missing on disk (counted 2026-11-28);
  - by folder: `phase_measure_theory` 820 · `verification` 472 · `mathematical_ideas_that_can_be_implemented` 372 · `reviews/synthesis` 305 · `brainstorming/kernel` 157 · `reviews/kernel` 111 · smaller folders 497.
- [I] At "1–2 files per cycle" with full discussion, the corpus needs **more than 1,300 cycles**. The full A–E protocol cannot be the method for every file.
- [P] **Two tiers** (B2):
  - tier 1, a lean systematic extraction of **every** file;
  - tier 2, the full close-reading protocol for the files tier 1 shows are worth it.

**A2.2 The workspace's boundary condition 1 ("no corpus files") is superseded. That makes this a second corpus-theory lane, and the relation to the first must be decided.**
- [V] The manual-theory lane (`MT/`) reads the same corpus in index order under Rulebook v1.4. Its reading position is S0453: 416 sources read in order plus 36 out of order (`MT/03-methodology/PROPOSAL-RESEARCH-AND-EXTRACTION-STRATEGY-20261128.md` §1).
- [I] Two theories of the same corpus, with no stated relation, give two answers to "what does the corpus say?". ES-005.4 ("one rule → one home") warns against exactly this.
- [P] **Recommended relation: independent replication, not a competing authority.**
  - `MT/` stays the governed lane.
  - This workspace reconstructs **independently**, without reading `MT/`'s book, register or summaries.
  - The two are **compared at fixed checkpoints** by a third party, never merged silently (B6).
  - [V] This gives the programme what the decision record calls its largest scientific gap: **external validation** (`MT/03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md`, addendum 2026-11-28T10:29:20Z, GE qualification 2).
- **The Principal decides the relation** (B9, Q-A). The alternative, consuming `MT/`'s results to go faster, is possible but destroys the independence.

**A2.3 Corpus text to ChatGPT needs the Principal's explicit decision.**
- [V] The standing rule recorded in the lane is "no book or corpus text to outside services" (`MT/…/PRINCIPAL-DECISION-RECORD-RULES-20261018.md` L1026, L1376).
- [I] The folder's name and the accepted roles strongly suggest the Principal intends ChatGPT to read the corpus. But a standing rule is not lifted by inference.
- [P] **One line from the Principal is enough** (B9, Q-B). Until then no corpus text goes to ChatGPT. This is the only item that blocks the pilot.

**A2.4 The pre-interpreted metadata must stay out of ChatGPT's input.**
- [V] `MT/02-FILES.jsonl` carries, for each file, an AI-written `summary`, a `contribution_assessment` and `objects_touched`.
- [I] Feeding these to the reader would plant someone else's interpretation before the reconstruction, which the adviser itself warns against ("reconstruct before critique").
- [P] **Only neutral fields may be used, and only by Claude Code for batching:** `source_id`, `path`, `sha256`, `best_historical_date`, `provenance`.
  - [V] `provenance` marks 739 files as `SECONDARY-SYNTHESIS`. That is useful to know, because those files restate earlier material.

**A2.5 "No further infrastructure" holds for a book, not for 1.7 million lines.**
- [I] At this scale, two things cannot be done by hand:
  - checking that quotations are real;
  - showing coverage.

  Without them, the confirmation-bias risk the adviser ranks highest cannot be controlled.
- [P] **Exactly two small tools:** a batch builder and a verifier (B4). No database, agent, dashboard or pipeline engine. They are built only after the Principal approves Part B.

---

# Part B — Extraction design

## B1. What "the theory" and "the architecture" are, as extraction targets

The corpus is **research material, not truth**. A large part is AI-written brainstorming. Extraction records **what the corpus says**, with where it says it. Whether what it says holds is a separate, later question, kept in the evidential-status dimension.

Two target models are extracted **separately**, because they answer different questions:

| Target | Question | Elements extracted |
|---|---|---|
| **Theory model** | what does the corpus claim knowledge, validity, ownership and trust *are*, and what follows? | concepts and definitions · claims · law or invariant candidates · derivations (premises → conclusion) · open forks · contradictions |
| **Architecture model** | what system does the corpus propose to build, and how is it divided? | capabilities · bounded contexts and the relations between them · aggregates, entities, value objects · domain events · ports and adapters · layers · invariants enforced · architecture decisions (with their alternatives) |

**The same separation as theory and discovery applies here.** An architecture element found in the corpus is a **proposal the corpus makes** (`stance: author_proposes`). It is not a design decision of this workspace, and it never becomes a PublicDigit or KnowledgeOS decision from here (README discovery boundary, rule 5).

## B2. Two tiers

| | Tier 1 — systematic extraction | Tier 2 — close reading |
|---|---|---|
| Scope | **every** file on the allowed list | files selected from tier 1's signals |
| Unit | a **batch** of whole files, about 3,500 lines | one file or one tight family |
| Method | the extraction prompt (`PROMPT-CORPUS-EXTRACTION-v0.1.md`): structured items, each with a verbatim quote and a line range | the full protocol: core of five, A–E, discussion with the Principal |
| Output | one batch file of extraction items (JSONL inside Markdown), verified | a reading analysis `RA…`, discussions `DSC…`, derivations `DER…` |
| Status | items are Proposed; evidential status `unexamined` | as in the protocol |

**Selection signals for tier 2,** read off tier 1:
- many new concepts in one file;
- a contradiction with an earlier item;
- an architecture decision with stated alternatives;
- a derivation with explicit premises;
- a file that later files repeatedly restate.

## B3. Order and batching

- [P] **Index order (`S0001` → `S2734`), in whole files,** with a batch closed at about 3,500 lines; a file longer than that gets a batch of its own. Siblings from one conversation are not split across batches. Why index order:
  - it is the order `MT/` reads in, so checkpoints compare like with like (B6);
  - it lets the reader see a concept develop over time.
- [I] **Scale:** 1,697,488 lines ÷ 3,500 ≈ **485 batches.** The rate per day is unknown until the pilot measures it (B7). Any date estimate before then would be a guess.
- **[D] The extraction list is `CORPUS-ALLOWED.tsv`.**
  - The Principal (2026-11-28, verbatim): "…/corpus-access/CORPUS-ALLOWED.tsv is the correct file".
  - Copied byte-identical to `00_workspace_management/CORPUS-ALLOWED.tsv` (sha256 `1f8e76380b1796ad5ab5f843a5829558b9f9753cd580f7a3409051caaebfc5c1`, the value `MT/00-access/ACCESS-RECORD.md` pins).
- [V] **Not used: `ALLOWED-priority-2026-10-17.tsv`.** It was offered first, then corrected by the Principal; the copy was removed. Of its 1,492 rows:
  - 1,349 are on `CORPUS-ALLOWED.tsv`;
  - 123 are byte-identical copies of listed files under other paths;
  - **20 are not in the registry at all.**

  Its filter (`discovery_filter.py`) has recorded fail-open defects (`corpus-access/PROPOSED-FILTER-PATCH-20261017.md`, F-9 and F-10). So the priority list cannot exclude sealed material reliably.
- [V] **Drift: 3 listed files no longer match their listed sha256 on disk:**
  - S0386: `MT/` uses it as on disk, per working instruction W5;
  - S0389;
  - **S2444: `MT/` W5 says it "needs a ruling before it is opened"**.

  [P] `build_batch.py` refuses any file whose disk sha256 differs from the list and reports it. Such a file waits for the Principal's ruling.
- Sealed lists, the 33 hold-out files and the 45 hold-out concepts are **excluded automatically**, because the allowed list already excludes them. This is the same safeguard `MT/` uses (`MT/00-access/ACCESS-RECORD.md`).

## B4. The architecture of the extraction (Clean and Hexagonal)

The method is described as a small hexagon. **Today every adapter is manual.** This shows where tools may later plug in without changing the method.

```
                ┌──────────────────────── Domain (pure, no tools) ────────────────────────┐
                │  ExtractionItem { id, source_id, lines, quote, kind, statement, stance, │
 CorpusSource ─►│                   relations[], evidential_status, record_status }       │
 (allowed list, │  invariants:  no item without a verbatim quote and a line range         │
  read-only)    │               every file in a batch yields ≥ 1 item (a negative counts) │
                │               corpus stance is never upgraded to evidential support      │
                └───────▲───────────────────────────────▲────────────────────────▲───────┘
                        │ Application (workflows)        │                        │
           Map: batch → items      Verify: quotes, coverage      Reduce: family → synthesis
                        │                                │                        │
              Reader port                       Verifier port              RecordStore port
       ┌────────────────┴───────┐        ┌───────────────┴──────┐   ┌─────────────┴──────────┐
       │ adapter now: ChatGPT,  │        │ adapter: verify tool │   │ adapter: Markdown +     │
       │ via Principal upload   │        │ (Claude Code)        │   │ JSONL in this folder    │
       │ later (if decided):    │        └──────────────────────┘   └────────────────────────┘
       │ an API adapter         │
       └────────────────────────┘
```

| Layer | Content | Where |
|---|---|---|
| **Domain** | the record types and the three invariants above. No tool, no model, no file format | `README.md` and the prompt's schema |
| **Application** | four workflows: **Map** (batch → items) · **Verify** (quotations, coverage) · **Reduce** (family syntheses, then the theory and architecture models) · **Compare** (against `MT/` at checkpoints) | this design |
| **Ports** | `CorpusSource` (allowed list, read-only) · `Reader` · `Verifier` · `RecordStore` | this design |
| **Adapters** | **now:** ChatGPT through the Principal's upload; two Claude Code tools; Markdown and JSONL files. **Later, only if the Principal decides:** an API adapter for the reader. The domain and workflows do not change | B4 tools below |

**The two tools (proposed; built only after approval).** Each is a small Python script in `00_workspace_management/tools/`, with its own test.
1. **`build_batch.py`** writes `batches/BATCHnnn.md`. For each file it emits:
   - a header `=== S0001 · path · sha256 ===`;
   - every line numbered, `L0001| …`.

   It reads only the allowed list and the files themselves, refuses any file not on the list, and records the batch in `extraction_ledger.jsonl`.
2. **`verify_batch.py`** checks ChatGPT's returned items against the batch:
   - the quotation occurs **verbatim within the cited lines**;
   - the `source_id` belongs to the batch;
   - every file in the batch has at least one item;
   - the JSON is valid against the schema.

   It reports failures and **never repairs them**. A failing item goes back to the reader, or to the Principal.

Why exactly these two: the batch builder makes line-cited quotations *possible*, and the verifier makes them *trustworthy*. Everything else stays manual until the pilot shows otherwise.

## B5. The extraction prompt

`PROMPT-CORPUS-EXTRACTION-v0.1.md` holds the full prompt. It encodes:
- the **two target models** (B1), with item kinds for each;
- **reconstruct before critique:** items state what the corpus says, in its own terms. The reader's own view goes only into a separate, labelled `reader_note`;
- **no outside knowledge** used to fill gaps in the corpus;
- **the quote invariant:** at most 25 words, verbatim, with a line range;
- **negative items:** a file with no theory or architecture content still gets one item saying so, and why;
- **restatement:** an item that repeats an earlier one carries a `restates` relation, which matters for the 739 secondary syntheses;
- **the adviser's anti-bias fields** (A1 #7), once per batch, in a closing challenge block: the strongest counter-reading, possible misreadings, and what is unknown.

## B6. Synthesis and comparison

- **Reduce, level 1, per folder family:** after each family, or about every 25 batches, a synthesis is written in `05_intellectual_synthesis/thematic_synthesis/`. It covers:
  - concepts and how their definitions changed;
  - candidate laws;
  - contradictions and forks;
  - architecture elements and the relations between them.

  Every statement cites item IDs.
- **Reduce, level 2, the two models:** `05_intellectual_synthesis/theory_model.md` and `05_intellectual_synthesis/architecture_model.md`.
  - Only what the Principal accepts moves into `06_theory_development/`.
  - **Strategic DDD discovery (`08`)** may later use the architecture model as a *source influence*, never as evidence.
- **Compare (checkpoints):** at the pilot's end, then at agreed points, a reviewer that operated neither lane compares this workspace's model with `MT/`'s settled text for the same index range. It reports:
  - agreements;
  - divergences, each with both lanes' citations;
  - items only one lane found.

  **Nothing is merged.** What happens next is up to the Principal, and `MT/`'s own rules govern anything that enters `MT/`.

## B7. Pilot first (no commitment to 485 batches)

1. Build the two tools, with tests.
2. Build **BATCH001–003** (S0001 onward, about 10,500 lines).
3. The Principal gives each batch and the prompt to ChatGPT, then pastes the reply back to Claude Code.
4. Claude Code verifies and saves the items. It reports the quotation pass rate, coverage, and the item counts by kind.
5. **The pilot is measured on:**
   - minutes per batch (the Principal's and ChatGPT's);
   - the verification failure rate;
   - items per 1,000 lines;
   - the share of negative items;
   - the number of tier-2 candidates.
6. **The independent review the adviser recommended** (A1 #6) runs here: a fresh reviewer that operated neither lane compares BATCH001–003's items with `MT/`'s settled sections for S0001 onward (B6).
7. The Principal decides whether to continue, adjust the prompt (v0.2), change the batch size, or stop.

## B8. What changes in the workspace documents, on approval

- **README:**
  - boundary condition 1 replaced by the corpus-access rules (allowed list only, as an exclusion list; neutral metadata only; independence from `MT/`);
  - a new "Corpus extraction" section with the tiers and the hexagon;
  - IDs: extraction items `X-S0001-01` (the corpus `source_id` is shared, because it is the same source; one ID, not two) and batches `BATCH001`.
- **Protocol:** a scope line saying tier 1 follows the extraction prompt, and the close-reading protocol is tier 2.
- **Folders, on first use:**
  - `02_reading_analyses/corpus/` (batch item files);
  - `00_workspace_management/tools/`;
  - `batches/` (generated, and **not committed**: the content is already in the repository).
- `extraction_ledger.jsonl`: one row per batch with its files, line count, status and verification result.

## B9. Decisions for the Principal

| # | Question | Recommendation | Blocks |
|---|---|---|---|
| **Q-A** | Relation to `MT/`: **independent replication** (no `MT/` book, register or summaries in the input; compared at checkpoints) or **consume `MT/`'s results** | independent replication | design |
| **Q-B** | **May corpus text (allowed-list files) go to ChatGPT?** The standing lane rule says no unless the Principal decides | the Principal's call; nothing is sent until then | **pilot** |
| **Q-C** | Approve Part B: two tiers, index order, about 3,500-line batches, the two tools, and the pilot of three batches | approve | build |
| Q-D | Model choice for the reader: ChatGPT as the folder name implies, or a second reader for comparison later | ChatGPT for the pilot | — |

**Copy-ready, if the Principal adopts the recommendations:**
> "Corpus extraction in this workspace: independent replication of `MT/`, compared at checkpoints, never merged. Allowed-list corpus files may go to ChatGPT for this purpose; sealed and hold-out material stays excluded, and `MT/`'s book, register and file summaries are not given to it. Approve the two-tier design, index order, batches of about 3,500 lines, the two tools, and a pilot of BATCH001–003. After the pilot I decide whether to continue."

---

# Part C — Revision after the problem-driven reframing (2026-11-28)

*Basis: `REVIEW-OF-PROBLEM-DRIVEN-REFRAMING-SENIOR-DDD-ARCHITECT-20261128.md`. Part C amends Parts A and B where they differ. The prompt is now `PROMPT-CORPUS-EXTRACTION-v0.2.md`; v0.1 is superseded.*

**C1. The corpus is discovery evidence for a product, not "a book".** Tier-1 extraction is stages 1 and 2 of the problem-driven cycle (problem, then strategic DDD discovery), done on the evidence that exists. Outside literature keeps the trigger rule: it is read only when a discovery question needs it.

**C2. Three target models; the problem model comes first** (it amends B1):

| Model | Items |
|---|---|
| **Problem** | problem · actor · need · current situation · constraint · goal · success criterion · requirement · assumption |
| Theory | as in B1 |
| Architecture | as in B1 |

Every item carries `product_relevance`: problem · boundary · capability · decision · none.

**C3. Stopping rule** (it amends B3). From the pilot on, `extraction_ledger.jsonl` records the number of **new** items per batch for each model. An item is new when it has no `restates` relation. When the rate stays below a threshold the Principal sets after the pilot, for a run of batches the Principal also sets, tier 1 switches from reading every file to a stratified sample. The Principal decides the switch.

**C4. Exit into the product** (it amends B6). Reduce level 2 produces, in this order:
1. a problem statement with its evidence;
2. candidate capabilities and bounded contexts;
3. candidate requirements;
4. open questions that need outside theory.

For KnowledgeOS, these go to the existing implementation track (`docs/knowledgeos/IMPLEMENTATION-TRACK-STATE.md`) **as proposals**. No second codebase starts here.

**C5. New decisions:**

| # | Question | Recommendation |
|---|---|---|
| **Q-E** | Which product? (a) KnowledgeOS, whose results feed the existing implementation track; (b) another product the Principal names | (a), as the folder and the corpus imply. The Principal confirms |
| Q-F | Implementation beyond this folder needs a grant naming where code goes. Until then only the two extraction tools are built, here | no grant needed yet |

**Still blocking the pilot:** Q-B (corpus text to ChatGPT). Q-A, Q-C and Q-E decide its design.

---

# Part D — The adviser's endorsement: refinements, pilot selection and quality gates (2026-11-28)

*Input: the adviser's (ChatGPT's) Senior DDD Architect assessment of the reframing review, pasted by the Principal **without words of the Principal's own**. Under the working agreement, adviser text is never the Principal's decision. **So Q-A, Q-B, Q-C and Q-E remain open** until the Principal decides them in their own words (D5).*

**D1. Agreed and applied (no decision needed):**
1. **`product_relevance` is a classification, never a filter.** An item marked `none` is kept and may become relevant later. (It already was kept; now stated.)
2. **Novelty is more than new items.** The ledger measures, per batch and per model:
   - new items;
   - **contradictions**;
   - **refinements**;
   - **new relations**;
   - **changes to existing items**.
3. **Low novelty triggers an investigation, never a stop.** A drop in novelty can come from:
   - repetitive material;
   - missed extraction;
   - a poorly chosen batch;
   - an inadequate model;
   - genuine saturation.

   Saturation is concluded only when the other causes have been checked. This amends C3: Pilot → Measure → Assess → Decide. No threshold is set before the pilot.
4. **The destination is one reconstruction, not thousands of records:**
   - *I. Problem*;
   - *II. Theory*;
   - *III. Architecture*, with **evolution** as a heading in each, because the corpus is chronological;
   - *IV. Synthesis*: contradictions, gaps, candidate requirements and capabilities, and proposals to the implementation track.

   This is the structure of Reduce level 2 (it amends C4).
5. **The Q-B conditions the adviser lists** go into the copy-ready line (D5):
   - allow-listed files only;
   - nothing sealed, held out or quarantined, and nothing from `MT/00-access/`;
   - batches only, no bulk transfer;
   - provenance on everything;
   - no automatic decisions;
   - no onward sharing.

**D2. Where I add to or correct the adviser:**
1. **A verbatim quote does not prove a faithful statement.** The verifier (B4) proves the quotation exists in the cited lines. It cannot prove that the `statement` paraphrases it correctly, or that the `stance` is right (for example "asserts" where the document only "reports"). Those are the likeliest errors of an outside reader. **Gate G4 adds a sampled fidelity check** (D4).
2. **A pilot inside `MT/`'s settled range is comparable but not representative.**
   - [V] S0001–S0452 (439 files) covers reviews, brainstorming, kernel, architecture and governance.
   - [V] But it contains almost none of the bulk that follows: `phase_measure_theory` (820), `verification` (472), `mathematical_ideas…` (372).
   - [P] **The pilot therefore has four batches:** three inside the settled range, which are comparable with `MT/`, and one from the bulk, for representativeness only (D3).
3. **Outside-service data handling.** Corpus text sent to ChatGPT may be retained by the service under the account's data settings. [P] An added condition: **before the first batch, the Principal confirms the ChatGPT account's data controls** (for example, that content is not used for model training). This is the Principal's own check; Claude Code cannot see it.
4. **"Move from design into the pilot, not another review": agreed.** This Part D is the last design step. What remains is the Principal's decision.

**D3. Pilot selection** (it replaces B7 step 2):

| Batch | Draw from | Lines (approx.) | Purpose |
|---|---|---|---|
| BATCH001 | the first whole files in index order from S0001 (mixed types) | 3,500 | comparable with `MT/`; tests chronological reading from the start |
| BATCH002 | consecutive `reviews/` files within S0001–S0452 | 3,500 | comparable; tests critique-heavy material (stance errors) |
| BATCH003 | consecutive `architecture/` and `brainstorming/kernel/` files within S0001–S0452 | 3,500 | comparable; tests architecture extraction |
| BATCH004 | consecutive `brainstorming/phase_measure_theory/` files, the first after S0452 | 3,500 | representative of the bulk; **not** comparable with `MT/` |

- The selection is mechanical (first whole files by `source_id` in each stratum), so nobody chooses "good" files.
- Drifted files (S0386, S0389, S2444) are skipped and reported.

**D4. Quality gates for each pilot batch:**

| Gate | Check | By | Proposed pass level |
|---|---|---|---|
| G1 | quotation verbatim within the cited lines | `verify_batch.py` | ≥ 95 % of items; failures go back to the reader |
| G2 | every file has at least one item | `verify_batch.py` | 100 % |
| G3 | schema valid (fields, kinds, `product_relevance` list, IDs) | `verify_batch.py` | 100 % |
| G4 | **fidelity**: for a random sample of 10 items per batch, are `statement` and `stance` faithful to the source? | a fresh Claude Code session reading only the batch and the items, or the Principal | ≥ 9 of 10 |
| G5 | **recall**: concepts and decisions that `MT/`'s settled text records for the same sources but the extraction missed (batches 1–3 only) | the independent comparison reviewer (B6) | reported; no threshold in the pilot |
| G6 | novelty profile (D1.2) | the ledger | reported; it informs the stopping rule |

**Whether to continue,** with v0.3 of the prompt, a different batch size, or stopping, is the Principal's decision on G1–G6.

**D5. The decision, copy-ready.** It needs the Principal's own words, for example "approved as written":
> "Q-A: independent of `MT/`, compared later, never merged. Q-B: allow-listed corpus files may be given to ChatGPT for this extraction, in batches only, with provenance, nothing sealed, held out, quarantined or from `MT/00-access/`, no onward sharing, no automatic decisions; I confirm my ChatGPT data controls first. Q-C: the design (Parts B–D) approved as a trial. Q-E: the product is KnowledgeOS; results are proposals to the existing implementation track. Q-F: no wider grant. Build the two tools and BATCH001–004."

## References

### Primary sources
- `00_workspace_management/CORPUS-ALLOWED.tsv` (2,734 rows; sha256 `1f8e7638…c5c1`). The copy of `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`
- `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/ALLOWED-priority-2026-10-17.tsv` and `PROPOSED-FILTER-PATCH-20261017.md` (examined; the list was not used, §B3)

### Related documents
- `docs/knowledgeos/knowlegeos_manual_theory_20261018/00-access/ACCESS-RECORD.md` · `…/03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md` (L1026, L1376, 10:29:20Z) · `…/03-methodology/PROPOSAL-RESEARCH-AND-EXTRACTION-STRATEGY-20261128.md` §1 · `…/02-FILES.jsonl` (neutral fields only, §A2.4)
- `docs/knowledgeos/IMPLEMENTATION-TRACK-STATE.md` · `engineering/governance/ES-005-Repository.md`

### Workspace records
- `00_workspace_management/PROMPT-CORPUS-EXTRACTION-v0.3.md` (current; v0.1 and v0.2 superseded) · `00_workspace_management/tools/`
- `02_reading_analyses/corpus/PILOT-RUNBOOK.md` · `02_reading_analyses/corpus/extraction_ledger.jsonl`
- `00_workspace_management/REVIEW-OF-PROBLEM-DRIVEN-REFRAMING-SENIOR-DDD-ARCHITECT-20261128.md`
