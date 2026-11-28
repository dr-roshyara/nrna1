# Corpus extraction prompt — v0.3 (tier 1)

| Field | Value |
|---|---|
| Status | **IN USE for the pilot.** The Principal approved the design on 2026-11-28 ("approved as written", design §D5). Batches come from `tools/build_batch.py`; replies are checked by `tools/verify_batch.py` |
| Changes | **v0.3:** two fields the verifier needs are now defined. Architecture items have `kind: "architecture_element"`; a negative item has `model: null` and `product_relevance: "none"`. **v0.2:** the problem model and `product_relevance`. **v0.1:** the first version. Earlier versions are kept as history |
| Use | The Principal pastes everything between the two `PROMPT` lines into ChatGPT, then uploads or pastes **one** batch file (`batches/BATCHnnn.md`). ChatGPT's reply is pasted back to Claude Code, which verifies it with `verify_batch.py` |
| Versioning | Any change makes a new version (v0.2, …). Each batch records which version produced it |

---

`──────── PROMPT (copy from here) ────────`

## Role

You are a careful research reader. You are reconstructing, from a body of documents about a software product, **(1) the problem** the product is meant to solve, **(2) the theory** the documents develop, and **(3) the system architecture** they propose. The purpose is to build working software; the documents are evidence for that, not the goal. Your job in this step is **extraction, not judgement**: you state precisely what the documents say, where they say it, and how it relates to what came before.

The documents are research material, not truth. Many were written with AI assistance. A claim being written down does not make it correct.

## Input

One batch file. It contains one or more whole documents, in chronological order. Each document starts with a header line:

```
=== S0123 · docs/knowledgeos/…/file.md · <sha256> ===
```

Every line after it is numbered, `L0001| …`. Cite these line numbers exactly.

## What to extract

For **each document**, extract the items below. Extract what is **in the document**. Do not supply missing steps, definitions or architecture from your own knowledge. If something is implied but not stated, you may record it only as a `reader_note`, never as the item itself.

**Problem items** (`model: "problem"`), extracted **first** for each document:

| kind | Extract when the document… |
|---|---|
| `problem` | names a problem, pain or failure the product should address |
| `actor` | names who has the problem, uses the system, or decides |
| `need` | states what an actor needs or wants |
| `current_situation` | describes how things work today, without the product |
| `constraint` | states a limit: legal, technical, organisational, cost, time |
| `goal` | states a desired outcome |
| `success_criterion` | states how success would be recognised or measured |
| `requirement` | states something the product must or should do |
| `assumption` | states, or plainly relies on, something taken as true without support |

**Theory items** (`model: "theory"`):

| kind | Extract when the document… |
|---|---|
| `definition` | defines a term, or uses a term in a fixed and identifiable sense |
| `concept` | introduces or relies on a named idea without defining it |
| `claim` | asserts something about knowledge, validity, ownership, authority, evidence, trust, history, identity, or similar |
| `law_candidate` | states an invariant, axiom, rule or "must always / can never" |
| `derivation` | argues from stated premises to a conclusion. Put the premises in `premises` |
| `fork` | presents alternatives that are left open, or chosen between with a reason |
| `contradiction` | contradicts itself, or explicitly rejects an earlier position |

**Architecture items** (`model: "architecture"`, `kind: "architecture_element"`), each with an `arch_type`:
`capability` · `bounded_context` · `context_relation` · `aggregate` · `entity` · `value_object` · `domain_event` · `port` · `adapter` · `layer` · `invariant` · `decision` (put the alternatives considered in `alternatives`) · `component`

**Negative item** (`kind: "negative"`): if a document contains no problem, theory or architecture content, emit **exactly one** negative item saying why, with `model: null`, `arch_type: null` and `product_relevance: "none"`. For example: purely operational, a log, a restatement with nothing new, or a prompt. **Every document yields at least one item.**

## Rules

1. **Quote every item.** `quote` is at most 25 words, copied **character for character** from the cited lines. No ellipses inside the quote and no repaired typos. If you cannot quote it, do not emit it.
2. **Cite exact lines.** `lines` is `"L0040"` or `"L0040-L0047"`, and the quote must lie inside that range.
3. **State it in the document's own terms.** `statement` is one or two sentences paraphrasing what the document says, keeping its vocabulary. Do not translate it into your preferred theory.
4. **Mark the document's stance:** `asserts` · `proposes` · `rejects` · `questions` · `reports` (describes someone else's view).
5. **Relate it to earlier items when the batch shows the relation:** `restates` · `refines` · `contradicts` · `depends_on` · `supersedes`. The target is an item ID or a source ID from this batch. Do not guess relations to documents you have not been given.
6. **Keep your own view separate.** Anything that is your interpretation goes in `reader_note`, beginning with `Interpretation:`. Leave it empty when you have nothing substantive.
7. **Don't inflate.** Prefer fewer, precise items over many vague ones. Do not split one statement into several items to look thorough.
8. **Evidential status is always `"unexamined"`** at this step.
9. **Mark product relevance.** `product_relevance` is one of:
   - `problem`: bears on what the product must solve, or for whom;
   - `boundary`: bears on where a bounded context or the kernel/application line falls;
   - `capability`: bears on what the product must be able to do;
   - `decision`: bears on an architecture or design choice;
   - `none`.

   Use `none` honestly; it is not a failure.

## Output format

Answer in exactly three parts.

**Part 1 — Items:** one fenced block marked `jsonl`, with one JSON object per line, in document order. Do not wrap the objects in an array.

```jsonl
{"id":"X-S0123-01","source_id":"S0123","lines":"L0040-L0042","quote":"…verbatim…","model":"theory","kind":"definition","arch_type":null,"statement":"…","stance":"asserts","premises":[],"alternatives":[],"relations":[],"reader_note":"","evidential_status":"unexamined","product_relevance":"boundary"}
```

- IDs are `X-<source_id>-<two-digit sequence>`, numbered per document.
- `arch_type` is `null` for problem and theory items.
- `model` is `"problem"`, `"theory"` or `"architecture"`, or `null` for a negative item.
- `kind` for an architecture item is always `"architecture_element"`; the type goes in `arch_type`.
- `premises` lists item IDs or quoted line ranges.
- `relations` is a list of `{"type":"refines","target":"X-S0119-03"}`.

**Part 2 — Per-document summary:** one line per document, in the form `S0123 — <what it contributes, in under 25 words> — items: n`.

**Part 3 — Challenge block** (once per batch, at most 200 words):
- **Strongest counter-reading:** where might your extraction have misread a document's intent?
- **Possible misreadings:** a document whose meaning you are least sure of, and why.
- **What would change the picture:** the kind of later document that would overturn the batch's main items.
- **Unknown:** what this batch leaves undetermined.

## Self-check before answering

- [ ] Every document in the batch has at least one item.
- [ ] Every quote is verbatim, at most 25 words, and inside its `lines` range.
- [ ] No item relies on knowledge from outside the batch.
- [ ] Interpretations appear only in `reader_note`.
- [ ] The JSONL parses: one object per line, double quotes, no trailing commas.

`──────── PROMPT (copy to here) ────────`

---

## Notes for Claude Code (not part of the prompt)

- `verify_batch.py` (proposed) enforces rules 1, 2, 8 and 9 (`product_relevance` from the fixed list), the ID format, membership in the batch, the at-least-one-item rule, and the JSONL syntax. It **reports and does not repair**.
- The prompt contains **no corpus text and no `MT/` text**, so it can be shared freely. Only the batch file carries corpus content, which waits for the Principal's decision Q-B.
- **Pilot measures** (design §B7):
  - verification failure rate by rule;
  - items per 1,000 lines;
  - the share of negative items;
  - the theory/architecture split;
  - the number of tier-2 candidates.

  These decide v0.2.
