# Research strategy after S0684: a proposal for the Governance Engineer's check

*2026-12-03. The Professor. **Corrected the same day after the Governance Engineer's check (G6: readable and unread counts, K12 measured once, the allowed list's path; G4: deterministic acceptance stated as a hypothesis; G1 noted at P2).** Written at the Principal's request ("write it up as a strategy proposal for the GE"). **A proposal only.** It decides nothing, changes no rule, opens no source and starts no work. Rulebook v1.5 stays in force until v1.6 is activated; the Principal's Q7 (2026-12-03T10:47:44Z: reading holds until v1.6 is approved, synchronised and activated) stands. This proposal does not reopen v1.6. Where it differs from the decision record, the Rulebook or `RESEARCH-PURPOSE.md`, those win. The Professor has not read the text of v1.6; nothing here assumes its content.*

## 1. The aim, as the Principal states it

> Claude reads the corpus files and understands the research topics: how to quantify knowledge from a provided document, and develop software that can extract the knowledge at a given point of time from given documents or AI information, giving the sources it got the information from. KnowledgeOS should extract knowledge like AI, but in a deterministic way. The theory of how to extract knowledge is in these documents. *(the Principal, 2026-12-03, paraphrased; the deliverables of record are `RESEARCH-PURPOSE.md` §"What the book must deliver")*

Three things are kept apart in what follows: the **research method** (how the corpus is read and claims are checked), the **research result** (the theory: primitives, laws, kernel/application boundary, open forks, the kernel's type and existence) and the **software** (derived from the result, never defining it).

## 2. Evidence: where the programme stands

| Item | Value | Source |
|---|---|---|
| Registered corpus | about 4,000 files | the Principal |
| On the allowed list | **2,734** | `knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (outside the lane) |
| Excluded by the Principal (2026-12-02), all on the allowed list | **368** (11 at or before S0684, 357 after) | `EXCLUDED-CORPUS.tsv` |
| Readable (allowed, not excluded) | **2,366** | difference |
| Read in order | **633** (position S0684), about **27%** of the readable | `close_source.py --position` |
| Unread readable | **1,733** (2,090 allowed after S0684, less 357 excluded) | counted by ID, files not opened |
| Register | 278 concepts: 73 VALIDATED, 136 PROVISIONAL, 69 INVALID | `CONCEPT-REGISTER.tsv` |
| Book | Ch. 0–6, 8–10 (Ch. 7 retired); §8.1–§8.187; target structure Parts I–VI with App. A–B | `manuscript/TARGET-TOC.md` |
| Recent pace | from the settlement of S0503's consolidation (handover 2026-11-30) to the settlement of S0651–S0684 (2026-12-03): about 180 index positions, four consolidations | the handovers |
| New concepts, span S0651–S0684 | none: "no new concept" in every window C186–C193 | proposed commission §2.2; window records |
| Window citation checks (X-2) | 0 defects caught at the windows of S0597–S0621, S0622–S0647 and S0651–S0684 (this span: 0 caught, 15 missed, 11 no row) | the three SETTLEMENT records |
| Qualifier tool (K12) | 345 of 351 unique flags false alarms (98.3%); the plant P3 flagged and dismissed | **this consolidation only** (one measurement, not three) |
| Planted-gap test | blind 3 of 4 | `PLANTED-GAP-RESULT.md` |
| Paired blind readers | D/D2 and E/E2 read the same sections; their findings overlap in part and differ in part | integration §2; STAGE2-PART-3 §5 |
| Consolidation effort, S0651–S0684 | 9 reviewers, an integration, a planted-gap test, 156 findings in 77 rows, three stage-2 writers | SETTLEMENT §1, §7 |

## 3. Assessment: can the current programme reach the aim?

**It can produce a faithful reconstruction of what the corpus says.** Claims are anchored to source lines; status is kept honest (source, inference, hypothesis, refuted); reviews find real defects (three highs at this consolidation, all genuine). The process is itself a manual instance of what KnowledgeOS is meant to do: anchored claims are provenance, the register is a knowledge state, a consolidation is a governed change.

**Run as it is now, it will not reach the whole aim, for four reasons:**

1. **Order, not topic.** Sources are read in index order, which is not topical. Chapter 8 has grown into 187 sections, each a reply to the sources of one window: a commentary. The integration into the target structure (Parts I–VI) lags behind it.
2. **Overhead with measured low yield in places.** X-2 has caught no defect at three consolidations; K12's flags were 98% false alarms at this consolidation (one measurement). Each consolidation costs far more than the span's reading.
3. **A saturation signal, not yet measured.** No window of S0651–S0684 homed a new concept. That is not evidence that the theory is complete; it is evidence that reading every allowed source in full and in order may no longer be the best use of effort. The rate has not been measured across spans.
4. **The software is not on the path.** Nothing in the programme tests whether extraction can be deterministic, or builds anything from the theory.

**On "like AI, but deterministic"** (a research question, not an established property): the paired blind readers are a first measurement. Two AI readers with the same inputs did not produce the same interpretation. Deterministic *generation* of meaning is therefore doubtful. **Hypothesis, for the theory to test (not the aim itself):** deterministic *acceptance* may be attainable: inputs fixed (documents, versions, time boundary); the AI proposes claims, each with a source anchor; deterministic checks decide what enters the knowledge state (the quotation exists at the cited line, the claim cites its home, qualifiers are kept, the status does not exceed the evidence); every result names its sources; the same inputs and the same accepted claims give the same state. The lane's tools (`corpus_quote_check.py`, `register_home_check.py`, `qualifier_check.py`) are partial, hand-run versions of such checks. Whether the corpus supports this reading is for the theory to establish; it may not.

Kept apart throughout: reproducibility is not correctness; agreement is not source fidelity; coverage is not completeness; evidence strength is not truth.

## 4. Proposals

Each proposal names its evidence, its acceptance checks (written and run **before** the work, so that they fail first: test-first applied to research artefacts), and who decides. None is started by this document.

### P1. Finish v1.6 as gated (no change)
Approval, synchronisation, activation and the S0651 coding test proceed as the Principal decided. Nothing here is a reason to reopen or delay v1.6.
*Decides:* the Principal (unchanged).

### P2. A one-time corpus map before S0685 (new)
*(The GE's check, G1: a scan for topic labels **is** reading under v1.5 and has no rule behind it; it would expose content before predictions and blind first readings. The lowest-exposure form is a script-built map from metadata only, without topic labels; whether even that is reading is the Principal's decision.)*
Originally proposed: a **scan**, not a reading: for each unread allowed source, its title, date, a topic label from a fixed vocabulary taken from TARGET-TOC and the map's forks, and near-copy detection on extracted text (S0683 was a copy of S0682 and S0680; `source_similarity.py` compares compressed containers for .docx/.odt and must not be used as is, HANDOVER-S0685 §4). Output: `CORPUS-MAP.tsv` (one row per source) and a list of copy clusters.
- *Evidence:* index order is not topical; copies exist; the span added no new concept.
- *Acceptance checks, written first:* every row's source is on `CORPUS-ALLOWED.tsv`; no row for a file in `EXCLUDED-CORPUS.tsv` or a sealed or hold-out set; the row count equals the unread allowed count; every topic label is in the fixed vocabulary; each copy cluster names the text-level measure that grouped it; no theory claim is written from a scan.
- *Open question:* whether a scan of an unread source counts as "reading" under the reading rules (the lane already records "scans" separately, 80 to date). **For the GE and the Principal.**
- *Decides:* the Principal (commission); the GE checks the access rules.

### P3. Read by research question, with a saturation measure (new)
Each span targets one open question (from TARGET-TOC Parts II–IV, App. A's forks and the deliverables of `RESEARCH-PURPOSE.md`), choosing its sources from the corpus map: core sources read in full, peripheral sources skimmed, copies counted once. After each span, record the span's yield: new concepts, new laws, new contradictions, changed statuses. A topic closes when its yield stays at zero for an agreed number of spans; the closure is recorded with its residual risk, not as completeness.
- *Evidence:* §3 items 1 and 3.
- *Acceptance checks, written first:* every span names its question and its source list before reading; the yield is computed from the register and the claim headers, not estimated; the "no source after the position" rule is restated for out-of-order reading (Q2's ruling held "reading order only").
- *Risk:* reading out of order changes what "position" and the consolidation gate mean; `close_source.py` and `consolidation_gate.py` assume index order.
- *Decides:* the Principal; the GE assesses the tools' changes; if this changes the reading rules, it is a v1.7 matter, not v1.6.

### P4. Proportional review, on the measured evidence (for the GE to propose)
Keep the blind second reader for claims that enter the kernel core (Parts II–IV); lighten or drop controls whose measured yield is zero (X-2) or whose false-alarm rate is extreme (K12), or redesign them. This is the GE's evaluation (carry items 2 and 3), not the Professor's.
- *Evidence:* §2 rows X-2 and K12; ES-006 (method changes on repeated evidence; three consolidations is repeated).
- *Decides:* the GE proposes; the Principal decides.

### P5. An integration track (new cadence)
Every few spans, write the settled results into the target structure (Parts II–IV: primitives, laws, kernel type, existence, required capabilities, boundary), so the book grows as theory and not as commentary. The integration reads the register and the book; it opens no source.
- *Acceptance checks, written first:* every integrated statement cites a register ID or a § line that exists; no statement carries a status above the register's; every PROVISIONAL or INVALID concept it touches is marked as such; the existence question (deliverable 5) stays open unless the book shows otherwise.
- *Decides:* the Principal (commission and cadence); reviewed like a consolidation.

### P6. A prototype track (separate engineering commission)
A small deterministic-acceptance pipeline, built test-first from the VALIDATED core only, tested on the corpus against the book's own anchored claims. It measures, as separate numbers: input determinism (pinned documents and time boundary), processing determinism (versioned rules and models), semantic reproducibility (agreement between independent proposers), source fidelity (anchors that hold), and coverage. The prototype tests the theory and never defines it; a failure is a research result.
- *Evidence:* §3 on determinism; the lane's existing check tools.
- *Acceptance checks, written first:* the same inputs and accepted claims give a byte-identical state; every accepted claim resolves to a source line that contains it; a claim without an anchor is refused; a proposed claim stronger than its source's qualifier is refused.
- *Boundary:* product code, outside the theory lane; the engineering process applies (EP-01 plan, risk tier, TDD). No corpus text leaves the repository.
- *Decides:* the Principal (a separate commission).

## 5. Not proposed

No new methodology, no change to v1.5 or v1.6, no reading of sealed, hold-out or excluded sources, no start of the S0685 span, no change to the book's structure beyond what TARGET-TOC already proposes, no promise of "the whole theory". The theory may conclude that a proposed concept, chapter, capability, or the kernel itself is not justified by the evidence.

## 6. Questions for the Governance Engineer's check

| # | Question |
|---|---|
| G1 | Is a scan of an unread source for a corpus map (P2) "reading" under the current rules? If yes, what authority does P2 need? |
| G2 | Can P3's question-driven spans be expressed within v1.6, or do they need a later version? Which tools assume index order? |
| G3 | Does the X-2 and K12 evidence (three consolidations) meet ES-006's threshold for a proposal under P4? |
| G4 | Is "deterministic acceptance" (§3) a fair reading of the Principal's aim, or does it narrow it? |
| G5 | Are the acceptance checks of P2, P3, P5 and P6 sufficient as first-failing checks, and which are mechanical? |
| G6 | Are any of the evidence rows in §2 inaccurate or incomplete? |

## 7. Order, if approved

1. v1.6: approval, synchronisation, activation; the coding test (P1).
2. The GE's check of this proposal; the Principal's decisions.
3. P2 (corpus map), if commissioned, before S0685.
4. The first span under v1.6, question-driven if P3 is approved, in a fresh Professor session from HANDOVER-S0685.md and CARRY-TO-S0685-ONWARD.md.
5. P5 after a set number of spans; P6 in parallel, as its own commission.
