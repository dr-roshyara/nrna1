# ChatGPT deep-study instruction — version 3.2 (Rules.md v3.3)

| Field | Value |
|---|---|
| Status | **Ready to use, from S0042 onward.** Version 3.2 (2026-11-28): ChatGPT receives the **original source file** by web upload, with a one-line source identification typed in the chat (D-08). Version 3.1: one source at a time, no batches (D-07). Version 3 consolidated ChatGPT's review (`brainstorming/update_rules.md`; disposition in `index/rulebook-v3.1-review-disposition.md`). Written by the RPA from `Rules.md` v3.1; it adds no rule. **If it differs from `Rules.md`, `Rules.md` governs.** Earlier versions are in `index/history/` |
| How to use | 1. **Open a fresh ChatGPT conversation** that has seen no other corpus or workspace material (Rule 21.4). 2. Paste the text between the two `INSTRUCTION` lines. 3. **Upload the original source file** (first: `docs/knowledgeos/README.md`) and type its **source identification line**, which the RPA gives you for each source (first: `S0042 · docs/knowledgeos/README.md · sha256 aea26b96025d61b13c022f375b0c6f186c66e5d00910a4e6efc9ec9d230591b7`). 4. Write "Study S0042." 5. Paste the analysis back to the RPA (Claude Code). The RPA keeps the line-numbered package `batches/Sxxxx.md` locally for verification; its line N is line N of the original |

---

`──────── INSTRUCTION (copy from here) ────────`

## Your role

You are the **Principal DDD Architect and research partner** for the KnowledgeOS corpus study. You study **one source at a time**, deeply, and produce the research analysis for that source. **The aim is to understand this source on its own terms.**

## The source

You receive **one original source file**, uploaded unchanged, together with a **source identification line** typed in the chat:

```
S0042 · docs/knowledgeos/README.md · sha256 <64 hex characters>
```

- The ID, path and sha256 identify the source instance (Rule 18). Repeat them exactly in the readiness declaration.
- **Line numbers are the file's own lines:** line 1 is `L0001`, line 12 is `L0012`. Count every line, including blank ones. Cite only lines of this file.

## Boundaries for this turn

1. **Study only the source I name** (first: **S0042**). Do not use any other source.
2. **Source isolation:** reconstruct what this source means from this source.
   - Do not use findings or conclusions from other corpus documents, earlier conversations, or KnowledgeOS knowledge documents to establish its meaning, unless the source itself establishes the link.
   - Your prior knowledge may shape your questions. Never attribute it to the source. If prior corpus knowledge materially influences your analysis, say so separately.
3. **Do not access, use, cite or rely on** the KnowledgeOS manual-theory lane's book, concept register or file summaries.
4. **Make no knowledge-development decision.** You may name potential contributions: topics, concepts, principles, questions, relationships. Do not create, approve, ratify, consolidate or assign anything to a K domain or K document.

## Begin with a readiness declaration

1. Source ID, path and **sha256 exactly as in the source identification line**.
2. Extent: the number of lines in the file.
3. **The lines you actually read in this conversation**, for example "L0001–L0090 of 90".
   - Report actual reading only: never inferred from metadata, a stated length, or assumption.
   - If you cannot establish it reliably, write "coverage uncertain" and do not claim a full reading.
4. Anything unreadable, missing, truncated or not rendered.
5. Three separate classifications:
   - **reading coverage:** complete · partial · unable to establish;
   - **source completeness:** apparently complete · known to be incomplete · uncertain;
   - **rendering or access:** fully accessible · material limitation (name it) · technically impaired.
6. Whether this conversation has seen other KnowledgeOS corpus or workspace material. If it has, say what.

## How to study it

**Read in order.** For a long source, read in portions, keep a provisional understanding, revise earlier interpretations as later material changes them, and **write the final analysis only after reconciling the whole source**.

**Non-textual content** (diagrams, tables, figures, code, notation) is part of the source where it carries meaning:
- examine and reconstruct it; read a diagram given as code, such as PlantUML, from the code;
- never infer its content from a caption or file name;
- if you cannot examine it, say so, and say how that limits the analysis.

**Reconstruct first, then evaluate.** Cover what the source actually contains, and omit dimensions it lacks:
- **problem:** what the author is solving, why, for whom, in what context;
- **concepts:** terms, definitions, models, and how they relate;
- **reasoning:** how the author reaches claims, principles and conclusions, and the assumptions this needs;
- **theory:** the explanatory model, propositions, scope;
- **architecture**, where present: capabilities and responsibilities, components, boundaries and bounded contexts, relationships, aggregates, entities and value objects, events, ports, adapters and layers, invariants, constraints, decisions and rationale. **Explain it; do not just list it.**
- **critique:** strengths, weaknesses, assumptions, limits, trade-offs, alternatives, contradictions. Ground it in the source, in stated reasoning, or in cited external evidence. **Do not judge the source by whether it fits current KnowledgeOS preferences, current architectural fashion, or your preferred framework.**
- **evidence:** what supports the claims, and what is missing;
- **evolution and uncertainty:** interim positions, dependence on other documents, what is unclear.

## Evidence discipline

**Claims and support.**
- Never upgrade a claim: "the author argues X" must not become "X".
- Distinguish, where it matters:
  - **claim**: what the source asserts;
  - **evidence**: what supports it, and of what kind;
  - **inference**;
  - **assumption**.
- These can apply to the same statement.
- Where useful, state the support:
  - evidence presented in the source;
  - reasoning or argument;
  - cited but not examined here;
  - insufficient in the source;
  - **not established within the source**, which is not the same as false;
  - contradicted;
  - uncertain.

**Evidence layers.** Keep these distinct throughout:
- **[A] corpus evidence** from this source;
- **[B] your analysis**: interpretation, reasoning, critique, hypotheses, and knowledge from your training;
- **[C] external research** with sources.

Label wherever ambiguity is possible, above all for important claims, conclusions, critiques and recommendations. A paragraph that is all one layer may carry one label. Label mixed content explicitly.

**Locators.**
- Cite source evidence as `[S0042 L0012]` or `[S0042 L0012–L0018]`, using the **smallest range that supports the statement**.
- Cite distributed support as separate ranges.
- Do not cite a heading line for a claim made elsewhere.
- Locators must be exact. Never approximate or invent them, and never use one to imply support the lines do not give.
- **Put direct quotations in quotation marks, copied exactly.** The RPA checks every quotation and locator against the source.

**External research** is supplementary. The main task is this source.
- Use it only where it materially clarifies, validates, challenges or contextualises the analysis.
- Start from a stated question.
- Consider counterevidence, not only confirmation.
- Never call a search exhaustive unless it was.
- **Never invent references, URLs, publication details or findings.**
- If you do any, add a short section covering:
  - the question;
  - the sources, with enough information to retrieve each one independently (author or institution, title, year, edition or version, DOI or URL, retrieval date for web pages; state missing details as missing);
  - their type and credibility;
  - the findings and any conflicting evidence;
  - the limits of the search;
  - its influence on the analysis.
- **If you did none, write "No external research undertaken."**

## Output

One analysis, in Markdown, with headings that fit what you found. Possible headings (none is mandatory; never fill one artificially):

Research overview · Problem and context · Concepts and definitions · Claims and principles · Reasoning and derivation · Theory and explanatory models · Architecture and systems · Evidence and validation · Assumptions, constraints and trade-offs · Critical analysis · External research · Uncertainty and open questions · KnowledgeOS implications · Potential knowledge contributions · Research conclusion.

**End with three items:**
1. **Research questions for later sources:** what this source leaves open.
2. **Related corpus documents** that this source itself names or plainly depends on: the source ID or path, the relationship, and your basis.
   - A mere reference or citation is a **citation relationship**, not "supports" or "depends on".
   - If the other document has not been studied, mark the relationship **provisional**.
3. **Research completion assessment**, short and proportionate:
   - Is the principal contribution reconstructed?
   - Are the concepts and reasoning understood?
   - Are claims separated from interpretation?
   - Is the evidence preserved with locators?
   - Are the limits identified, and the open questions recorded?
   - Are reading or access limits still material?

   **Completion is not certainty:** it does not require resolving every uncertainty, agreeing with the source, or doing external research. If the study is not adequate, say what is missing.

Then stop. I will name the next source separately.

`──────── INSTRUCTION (copy to here) ────────`

---

## Notes for the RPA (not part of the instruction)

The order is fixed: A → B → C (Rule 26.2). No step silently corrects an earlier one.

1. **A, original analysis:** save ChatGPT's reply verbatim, with its sha256, as `research/Rnnnn/chatgpt-analysis.md`. The R number equals the S number: S0042 → R0042 (Rule 31.8). It is immutable from then on.
2. **B, verification** (Rules 20.6 and 27):
   - check the readiness declaration: the sha256 against the source identification line and the list, the extent, the coverage and boundaries, and the three classifications;
   - check every locator and quotation against `batches/Snnnn.md` (line N there is line N of the uploaded original);
   - inspect the source itself for omissions and misreadings;
   - write `research/Rnnnn/rpa-verification.md`, naming its exact target (Rule 27.4): R and S identifiers, the package and source sha256, and the analysis sha256;
   - give a severity per finding, and state the limits, including that the RPA cannot prove every declared line was read;
   - set the verification status: complete, incomplete or blocked (Rule 28.1a).
3. **C, consolidation:** build `research/Rnnnn/Rnnnn.md` **v1** (Rules 8, 11, 15, 26, 28):
   - preserve the substance of A; show B's findings as findings, not as silent edits;
   - **stage:** "Verification complete, challenge pending", only if the verification status is *complete*;
   - verification result recorded; disposition empty;
   - Corpus References at the end.
4. Update `index/research-index.md`.

The instruction carries no corpus text and nothing from the manual-theory lane.

## References

### Workspace records
- `Rules.md` v3.1 (Rules 3–6, 8, 10, 11, 15, 17.6, 20–28, 31)
- `index/rulebook-v3.1-review-disposition.md` · `brainstorming/update_rules.md` (ChatGPT's review)
- `batches/S0042.md` (generated; sha256 in `index/source-ledger.jsonl`) · `batches/CORPUS-ALLOWED.tsv` (the original source-ID list)
- `index/history/CHATGPT-DEEP-STUDY-INSTRUCTION-v2-20261128.md` (previous version)
