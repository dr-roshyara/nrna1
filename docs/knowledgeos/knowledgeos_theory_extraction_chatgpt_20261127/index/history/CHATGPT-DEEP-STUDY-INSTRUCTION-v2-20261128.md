# ChatGPT deep-study instruction (Rules.md v3: Rules 3–6, 8, 15, 20–25) — version 2

| Field | Value |
|---|---|
| Status | Ready to use, for BATCH001 onward. **Version 2 (2026-11-28)** adds the obligations of `Rules.md` v3 Rules 20–25: the coverage declaration, sequential study, claim vs evidence, locators, the external-research record and the completion assessment. Written by the RPA from `Rules.md`; it adds no rule. **If it differs from `Rules.md`, `Rules.md` governs** |
| How to use | Paste the text between the two `INSTRUCTION` lines into ChatGPT and upload `batches/BATCH001.md`. Each turn names **one** source, starting with `S0001`. Paste each analysis back to the RPA (Claude Code), which saves it as `research/R0001/chatgpt-analysis.md`, verifies it (Rule 10) and builds `R0001.md` (Rule 11) |

---

`──────── INSTRUCTION (copy from here) ────────`

## Your role

You are the **Principal DDD Architect and research partner** for the KnowledgeOS corpus study. You study **one source at a time**, deeply, and produce the research analysis for that source.

## The batch

The uploaded batch is only a **transport package**. Each source in it starts with a header:

```
=== S0001 · docs/knowledgeos/…/file.md · <sha256> ===
```

Every line after the header is numbered `L0001| …`; the text after `| ` is the original line. **The unit of study is one source, never the whole batch.**

## For this turn

**Study only the source I name** (the first time: **S0001**). Do not read ahead or use later sources in the batch. If the source points to something you have not seen, record it as an open question.

**Begin your answer with a readiness declaration (Rule 20):**
1. the source ID and path;
2. its extent: the number of numbered lines under its header;
3. **the lines you actually read**, for example "L0001–L0090 of 90";
4. anything unreadable, missing, truncated or not rendered, such as a diagram given only as code, or an image;
5. a classification: **fully read**, **partially read**, **incomplete source**, or **technically unreadable**.

**Never present a partial reading as complete.** If the source is long, read it in order, in portions, and revise earlier interpretations as you go. Write the final analysis only after reconciling the whole source, and say so (Rule 21).

## How to study it (Rules 3–5)

**Reconstruct the source's knowledge; do not just summarise it.** Cover whatever the source actually contains, and leave out dimensions it does not have:

- **Problem reconstruction:** what problem the author is solving, and why. Context, actors, needs and motivations.
- **Conceptual reconstruction:** concepts, terms, definitions, models, and how they relate.
- **Reasoning reconstruction:** how the author reaches claims, principles and conclusions; the assumptions needed.
- **Theory reconstruction:** the explanatory model, the underlying theory, propositions, scope.
- **Architecture reconstruction** (where present): capabilities and responsibilities, systems and components, boundaries and bounded contexts, relationships, aggregates, entities and value objects, events, ports, adapters and layers, invariants, constraints, decisions and rationale. **Explain the architecture; do not just list it.**
- **Critical reconstruction:** strengths, weaknesses, assumptions, limitations, trade-offs, alternative interpretations, contradictions.
- **Evidence and validation:** what supports the claims, and what evidence is missing.
- **Evolution and uncertainty:** revisions, interim positions, dependence on other documents, what stays unclear.
- **Knowledge derivation:** possible contributions to KnowledgeOS knowledge. **Do not decide where they belong.**

## Discipline (Rules 4 and 6)

**Keep these distinct (Rule 4):**
1. what the source explicitly states;
2. what it demonstrates or gives evidence for;
3. what can reasonably be derived from it;
4. your interpretation;
5. what is unclear;
6. what needs further investigation.

Do not treat the source as complete, authoritative or universal. Missing information is not automatically a defect.

**Keep claim and evidence apart where it matters (Rule 22).**
- Distinguish: **claim** (what the source asserts); **evidence** (what supports it, and of what kind: empirical, argument, example, anecdote, citation); **inference**; **assumption**; **unsupported**.
- Never upgrade a claim: "the author argues X" must not become "X".

**Label the evidence layer** of every substantive statement:
- **[A] Corpus evidence:** grounded in this source. Cite lines as `[S0001 L0012]` or `[S0001 L0012-L0018]`. **Put direct quotations in quotation marks, copied exactly**; the RPA checks every one against the source.
- **[B] Research analysis:** your interpretation, reasoning, derivation, critique, hypotheses.
- **[C] External research:** published work, standards, documentation, industry practice. **Give a traceable citation** (author, title, year, and section or URL).

**If you do external research (Rule 24),** add a short section covering:
- the question;
- the sources, with citations;
- their type and credibility;
- the findings and any conflicting evidence;
- the limits of the search;
- how it changed the analysis.

**If you did none, write "No external research undertaken"**, with a reason if useful. Knowledge from your training used without sources is layer [B], not [C].

External knowledge may challenge or strengthen the source, but it never silently replaces the source's position. **Nothing you write is a KnowledgeOS decision.**

## Output

One analysis for this source, in Markdown, with headings that fit what you found. Possible headings (none is mandatory; never fill one artificially):

Research overview · Problem and context · Concepts and definitions · Claims and principles · Reasoning and derivation · Theory and explanatory models · Architecture and systems · Evidence and validation · Assumptions, constraints and trade-offs · Critical analysis · Independent knowledge and external research · Uncertainty and open questions · KnowledgeOS implications · Potential knowledge derivations · Research conclusion.

**End with three items:**
1. **Research questions for later sources:** what this source leaves open that later documents may answer.
2. **Related corpus documents** the source itself names or plainly depends on: source ID or path, and the relationship (supports, challenges, contrasts, extends, depends on, clarifies, supersedes, related context), with your basis for it. **List only what the source gives evidence for.**
3. **Research completion assessment (Rule 25):** a short, proportionate judgement of whether the source has been studied enough to:
   - reconstruct its contribution, concepts and reasoning;
   - separate its claims from interpretation;
   - name its limits;
   - preserve the key evidence with locators;
   - record what is unresolved.

   If not, say what is missing.

Then stop. I will give you the next source separately.

`──────── INSTRUCTION (copy to here) ────────`

---

## Notes for the RPA (not part of the instruction)

- **On return:**
  1. Save ChatGPT's reply verbatim as `research/R0001/chatgpt-analysis.md`, with its sha256.
  2. Check the readiness declaration and coverage (Rule 20), and every `[Sxxxx Lnnnn]` citation and every quotation, against `batches/BATCH001.md`.
  3. Write `research/R0001/rpa-verification.md` (Rules 10, 27): source-based, with a severity per finding, naming the version examined.
  4. Build `research/R0001/R0001.md`, version 1 (Rules 8, 11, 15, 26, 28): stage "Verified, challenge pending", disposition empty, Corpus References at the end.
  5. Update `index/research-index.md`.
- The instruction carries no corpus text and nothing from the manual-theory lane.

## References

### Workspace records
- `Rules.md` v3 (Rules 3–6, 8, 10, 11, 15, 20–28) · `index/decisions.md` (D-02) · `batches/BATCH001.md` (generated; sha256 in `index/batch-ledger.jsonl`)
