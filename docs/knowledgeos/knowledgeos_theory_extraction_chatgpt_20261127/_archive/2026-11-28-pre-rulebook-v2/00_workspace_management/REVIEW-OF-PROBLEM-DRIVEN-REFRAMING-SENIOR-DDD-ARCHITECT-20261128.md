# Senior DDD Architect review of the adviser's "problem-driven software development" reframing (2026-11-28)

| Field | Value |
|---|---|
| Status | **Review by Claude Code as Senior DDD Architect.** It decides nothing. The agreed parts are applied (§4) and the disagreements are written first (§2), as the Principal asked |
| The Principal's words (2026-11-28, verbatim) | "Analyse the second review above and reveiw as Senior DDD Architect . Our main aim is to read the knowledge os corpus and extract the theory systematically. … I accept the recommendations written in the document . So follow the prompt instructions if you agree. if you disagree, write your disagreements first. Focus on how we can extract the intellectual theory and the architecture from the doucuments" |
| Input | The adviser's text (ChatGPT; advisory), not saved. Its thesis: "The goal is not to build a research project. The goal is to develop a software product." Its cycle: problem → strategic DDD discovery → theory (only when a question triggers it) → solution design → software → operational product. Its diagram arrived as unreadable style code; this review rests on its prose |
| Labels | **[V]** checked in the repository · **[I]** interpretation · **[P]** proposal · **[D]** the Principal's decision |

## 0. Verdict

**[I] The adviser's direction is right, and I accept it as the frame:** software that solves a real problem is the measure; documents are means.

**[I] But taken literally it contradicts the Principal's stated aim in the same message,** and it misplaces the corpus. **The conflict dissolves once the corpus is placed correctly.** The KnowledgeOS corpus is not "the book" the adviser warns against starting from. It is the **primary discovery evidence for the KnowledgeOS product**: the recorded thinking about the problem, the needs, the concepts and the proposed architecture. Extracting it systematically *is* stages 1 and 2 of the adviser's cycle, done on the evidence that exists. Part §3 applies this.

## 1. What I agree with (applied)

| # | Adviser point | Applied as |
|---|---|---|
| 1 | Success is a working software product that solves a real problem; documents are supporting outputs | README objective (§4) |
| 2 | Start from the problem: who has it, what happens today, why it is insufficient, the value, the constraints, known versus assumed | a **problem model** becomes the **first** extraction target (§3) |
| 3 | Outside theory and literature are used when a discovery question triggers them, and only as deep as needed | kept for **outside** sources. It does not apply to the corpus (§2 D1) |
| 4 | The cycle is iterative: discovery, theory and design revisit each other | already in the README; unchanged |
| 5 | "Documentation must not become bigger than the software problem" | a **stopping rule** for tier 1 (§3, item 3) |
| 6 | No redesign of the workspace | none. Two additions only, both in the extraction design |

## 2. Disagreements (written first)

**D1. The adviser's "problem first, not the book" and the Principal's "read the corpus systematically" conflict only if the corpus is treated as a book.**
- [D] Same message: the aim is to "read the knowledge os corpus and extract the theory systematically", **and** the Principal accepts the document, which says "We should not start by asking: Which book should we read? … What theory should we develop?".
- [V] The corpus is not outside literature. 2,734 files of the project's own brainstorming, architecture proposals, reviews and research on KnowledgeOS (`00_workspace_management/CORPUS-ALLOWED.tsv`).
- [I] So for the KnowledgeOS product, the corpus is the **record of the problem and of the solution ideas**: the material the adviser's stage 1 ("what problem?") and stage 2 ("strategic DDD discovery") need. Reading it systematically is not starting from theory. It is starting from the evidence.
- [P] **Resolution:**
  - the corpus extraction is reframed as **discovery evidence extraction** for a named product (D2);
  - outside literature keeps the adviser's rule ("triggered by a discovery question").

**D2. "Identify our first real software problem" needs the Principal to name the product. The obvious candidate already has a governed implementation track.**
- [I] The adviser leaves the product unnamed. The folder, the corpus and the Principal's aim all point to **KnowledgeOS**.
- [V] KnowledgeOS already has a governed implementation track:
  - `docs/knowledgeos/IMPLEMENTATION-TRACK-STATE.md`, led by the Principal;
  - a Lead DDD Architect;
  - an Implementation Engineer, "inactive until the stage-1 decision";
  - inputs from the manual-theory lane, including its strategic design, Ch. 10.
- [I] If this workspace "builds software" for KnowledgeOS, it would be a **second implementation** of a product that already has a governed one. ES-005.4 ("one rule → one home") applies to products too.
- [P] **The Principal decides (Q-E):**
  - (a) KnowledgeOS. This workspace's models then feed the **existing** implementation track as an independent input, and no second codebase starts here;
  - (b) a different product, named by the Principal.

**D3. The roles table gives Claude Code "implement software". The current grant does not cover that.**
- [V] The Principal's grant: "You can only write inside this folder and make subfolders also".
- [I] Software for a real product does not belong under `docs/knowledgeos/…`. PublicDigit code lives under `app/`, and KnowledgeOS's track has its own governance.
- [P] Implementation beyond this folder needs a **separate, explicit grant** naming where the code goes. Until then, Claude Code builds only the two small extraction tools, inside this folder (design §B4).

**D4. A full tier-1 pass over 1.7 million lines needs a stopping rule, or it contradicts "read only as deeply as necessary".**
- [I] The adviser's warning is fair against the design as written (about 485 batches with no exit).
- [V] The manual-theory lane's concept register has stayed at 265 entries for about 250 sources (`MT/03-methodology/PROPOSAL-RESEARCH-AND-EXTRACTION-STRATEGY-20261128.md` §1). That suggests **saturation** in parts of the corpus.
- [P] **A measured stopping rule** is added to the design (§3). The rate of *new* problem, theory and architecture items per batch is tracked. When it stays below a threshold the Principal sets after the pilot, tier 1 changes from reading everything to sampling, and the Principal decides.

**D5. Minor point: the request repeats "Analyse the second review … as Senior DDD Architect", and the adviser says "we do not need another architecture review of the workspace".**
- [I] I agree for the workspace. This review therefore changes the **extraction design** only, and leaves the workspace structure alone.

## 3. How the extraction changes (design v2)

1. **Three target models instead of two. The problem model comes first:**

   | Model | Question | Items |
   |---|---|---|
   | **Problem** (new) | what problem does the corpus say KnowledgeOS solves, and for whom? | problem · actor · need · current situation · constraint · goal · success criterion · requirement · assumption |
   | Theory | what does the corpus claim knowledge, validity, ownership and trust are? | as before |
   | Architecture | what system does the corpus propose? | as before |

2. **Every item gets a `product_relevance` line:** which product question it bears on (problem, boundary, capability, decision, or none). An item with `none` is still kept, but synthesis starts from the relevant ones.
3. **Stopping rule (D4).** The per-batch rate of new items by model is measured from the pilot on. Below a threshold the Principal sets, tier 1 switches to sampling.
4. **Exit into the product:** the reduce step produces, in order:
   - a **problem statement** with its evidence;
   - **candidate capabilities and bounded contexts**;
   - **candidate requirements**;
   - **open questions** that need outside theory (only these trigger tier-2 reading of outside sources).

   For KnowledgeOS, these are handed to the existing implementation track as proposals (D2), never as decisions.

## 4. What was changed

| Change | File |
|---|---|
| Objective line: problem-driven; software is the measure | `README.md` |
| Problem model added; `product_relevance`; stopping rule; product exit | `DESIGN-CORPUS-THEORY-AND-ARCHITECTURE-EXTRACTION-20261128.md` (new Part C) |
| Prompt: the problem model's item kinds and `product_relevance` | `PROMPT-CORPUS-EXTRACTION-v0.1.md` → **v0.2** (still PROPOSED) |
| New decisions Q-E (product) and Q-F (implementation grant) | `workspace_status.md` |

**Unchanged:** the workspace structure, the two tiers, the hexagon, the two tools, the pilot. **Still blocking:** Q-B (corpus text to ChatGPT).

## 5. Copy-ready, if the Principal adopts it

> "The product is [KnowledgeOS / name]. The corpus is its discovery evidence: extract the problem model first, then the theory and architecture models, each item marked for product relevance. Outside literature only when a discovery question triggers it. Tier 1 stops reading everything when the new-item rate falls below the threshold I set after the pilot. For KnowledgeOS, the results go to the existing implementation track as proposals; no second codebase starts here."
