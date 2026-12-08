# Proposal: a Research Analysis and Integration Register, and the Professor's responsibilities

*Superseded by `PROPOSAL-RESEARCH-OPERATING-MODEL-AND-REGISTER-20261208.md` (the Principal's instruction of 2026-12-08T21:15:43Z); kept as history.*

*Governance Engineer (nrna1-ba), 2026-12-08, at the Principal's instruction recorded at 2026-12-08T21:09:49Z. A proposal for the Principal's decision: it is not binding and changes no Rulebook text. The consolidation hold stands; S0787 stays closed. Check: `03-methodology/checks/check_research_register_proposal.py`. Labels: [V] verified against the files; [I] the GE's reading.*

## 1. What already exists, and what is missing [V, then I]

Most of the research duties in the instruction already stand in Rulebook v1.7 [V]:
- reconstruct the source on its own terms (§2 step 1a);
- challenge each claim by its type, and develop it (§2 step 2);
- compare with the book and mark each hit *same / extends / different* (§2 step 3);
- state each new idea as *established, adapted, extended, contradicted or possibly new*, where "not finding prior work does not prove novelty" (§2 step 4.4);
- keep competing approaches as separate lines, without merging them (§5).

What is missing is a home for that work [I]:
- **The unit is the source window, not the idea.** The findings are packed into one window section per batch of sources. §8.196's heading alone carries about a dozen ideas in one sentence of some 450 words. An idea cannot be addressed, cited, verified or tracked on its own.
- **Relation and status are mixed.** Whether an idea is new, an extension or an alternative is written into prose, next to whether it holds, with no separate field for either.
- **Effort goes elsewhere.** In S0755–S0786, research and analysis took 3.50 of 9.81 active hours (M7.11). The relabelling of one term reached 73 book files outside the reviewed scope (W11).

**One condition from DDD [I].** The register must not become a third copy beside the window section and the book's summaries; that would break "one fact, one home" (P2). The register entry is the idea's **one home**, and its aggregate: it holds the idea, its relation to the book and its status. The window section's claims, the summaries and the indexes become views of it, which W9 would generate. Until W9 exists, a register entry replaces a claim in the window section; it is not written in addition to one.

## 2. Register structure

One entry per idea, not per source. Entry ID: `RI-<source>-<n>`. One file per chapter: `06-theory/register/RI-chNN.md` (a proposed path; placement to be resolved).

| Field | Content | Rulebook home today |
|---|---|---|
| Source reference | S-ID, lines, and the lineage: one voice or shown independent | §2 step 3a.3, §2 step 5 |
| Idea or claim | one sentence, with a label: Src / Ded / Int / Hyp | §2, labels |
| Own words | the Professor's explanation: purpose, assumptions, mechanism | §2 step 1a |
| Existing KnowledgeOS references | book homes found by search, each marked same / extends / different | §2 step 3 |
| Relation to existing knowledge | one value: **restatement · extension · alternative · contradiction · new candidate** | §2 steps 3–4 |
| Novelty scope | relative to the corpus searched (logged search); outside literature: searched / not searched | §2 step 4 |
| Alternative approaches | each line named, with the premise where they part (factual / definitional / normative) | §5 |
| Contradictions and assumptions | with existing homes and inside the source itself | §2 step 2 |
| Logical and evidential assessment | the challenge by type: counterexample, boundary, rival, falsifier | §2 step 2 |
| Verification status | one value: **unverified · verified (by whom, which report) · rejected** | §6 |
| Recommended location | an existing home, a new section, or open material (TODO, a fork, a development candidate) | §2 steps 1b, 7 |
| Next action | integrate · research further (what) · verify · reject, and its owner | §2 steps 2, 7 |

Relation and verification status are two separate fields because they vary independently [I]: an extension can be unverified, and a contradiction can be verified. The instruction's five states mix them ("unverified" stands among the relations). "Not yet sufficiently understood" is a third thing, a reading state. It is recorded as a next action ("research further"), not as a relation.

## 3. Illustrative entry

Taken from the settled section §8.196 (consolidation S0724–S0754, settled 2026-12-05; not touched by the held consolidation). The GE recast it from the settled text: it adds no research and reads no source, and it does not go into the book. The Professor would write real entries.

**RI-S0733-01: the Knower**

| Field | Content |
|---|---|
| Source reference | S0733 (C1; L76, L927–951), with S0734 (C2) and S0735 (C3; L8, L75); one conversation with C194–C201, not shown independent: **one voice** |
| Idea or claim | The model gains a fourth element beside reality, the ideal state and knowledge: the Knower, who knows, from where and by what means, (N, R_t, S*_t, K_t) [Src] |
| Own words | Every observation is someone's observation, so the knower is part of the observation and one of the model's basic things. S0734 splits the role into observer, source, interpreter and decider; S0735 makes the Knower the human who must understand and act, with KnowledgeOS as "an epistemic instrument for the Knower" |
| Existing KnowledgeOS references | "Who knows?" §8.49 C2 and §8.51 C4: **extends**; human authority as a root premise of Ch. 1, §8.117 C2, §8.23 C9: **same direction** |
| Relation to existing knowledge | **extension**: the requirement that "who knows" be answerable is already in the book; the source makes the knower a component of every observation and of the ontology |
| Novelty scope | relative to the corpus: a refinement within the line, not new. Outside literature: not searched in the settled section |
| Alternative approaches | (A) Knower = observer (S0733 L76); (B) Knower = a human who understands and decides (S0735); (C) four separate roles (S0734). A definitional fork: §5 keeps each meaning under its own ID |
| Contradictions and assumptions | A and B clash: S0733's own observer example is an infrastructure scan, which cannot be a human Knower. Both hold only with observer and Knower kept apart [Ded, under S0733's identification], a separation S0733 itself makes (L927–951) |
| Logical and evidential assessment | The extension is coherent. Its support is one voice. The A–B clash is resolved by separation, a deduction under a stated reading, not shown in the sources |
| Verification status | **verified** as recorded in §8.196 by the consolidation S0724–S0754 (settled 2026-12-05) |
| Recommended location | the existing homes §8.49 C2 and §8.51 C4 extended; the observer–source split as input to G7 (§8.51 C5); the choice among A, B and C as an open definitional fork. The Professor decides |
| Next action | the Professor: decide whether the A/B/C split becomes a fork ID; no further reading needed. Verifier: check the separation deduction only |

What the entry shows, against the current section [I]:
- one idea per entry, addressable as RI-S0733-01;
- relation and status as two separate fields;
- the three approaches kept apart;
- the verifier's work narrowed to one deduction.

The same content currently sits in §8.196's heading and in three claims (C1–C3), its open questions and "What does not hold".

## 4. The Professor's responsibilities

| Kind | Responsibility |
|---|---|
| Keep | reading sources in full; reconstruction; challenges by type and development; the corpus prior-work search; fork decisions on definitional and technical choices; the restatement comparison of §2 step 3a. That comparison is intellectual work: it decides whether a repetition adds anything. It is not a check of wording. |
| Keep | writing register entries as the one home of each idea, and proposing integration into the book |
| Move | to tools: updating indexes, summaries, theory map and outline (W9 generates them from the register); mechanical checks R1, R2, quotes and line references (run by a gate, W4); book-wide terminology changes (a scripted pass, W11) |
| Move | to the GE or to tools: stage events, change logs and administrative reports per step (W6) |
| Stop | committing each small edit through a full commission–verifier–fix round. A conceptual change is verified as a register entry; a mechanical change is checked mechanically. |
| Stop | rewriting book text so that two approaches look consistent; §5 already forbids merging, and the register makes the fork visible |

**The verifier [I].** The verifier checks entries, not files:
- source fidelity, against the cited lines;
- the relation claimed, against the cited homes;
- the novelty scope, against the logged search;
- the alternatives, the contradictions, and the deduction behind the status.

It checks entries by risk: every new candidate, contradiction and deduction; a sample of restatements.

## 5. What this needs before it can be used

1. The Principal's decision on this proposal.
2. A Rulebook amendment to v1.7 §2 steps 3–7 and §6 (the register as the one home; the window section as a view), presented separately for approval.
3. A placement ruling for the register's path (`php scripts/doc-placement.php`).
4. Either a trial on one settled section, re-expressed as register entries and compared, or a start at the next window after the hold ends. The GE recommends the trial [I].
