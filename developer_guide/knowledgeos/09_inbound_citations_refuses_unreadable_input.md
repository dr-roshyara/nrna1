# 09 — `inbound_citations.py`: refuse what it cannot read

> **An empty result must mean "nothing cites this", never "I did not understand
> the question".**

## Purpose

This guide covers a fix to the manual-theory lane's inbound-citation tool,
`docs/knowledgeos/knowlegeos_manual_theory_20261018/tmp/tools/inbound_citations.py`,
authorised by the Principal's decision of 2026-12-04T06:17:30Z (decision record
`d29e19933`), made tests-first (RED `2648fbd53`, GREEN `2ff36d820`).
It changes no rule; Rulebook v1.6 stays frozen.

## Where it fits

Research-lane tooling, not the KnowledgeOS kernel and not EKS. The Professor runs
it at settlement (the record's §4, "R3") to find every place that cites a claim
the settlement changed, so that no citing place is left stale. Verifiers may rerun
it to check the record's account.

## What was wrong

The tool accepts one target per argument, in one of four forms:

| Form | Example |
|---|---|
| section or claim | `"§8.192"`, `"§8.192 C1"` |
| numbered claim | `"1.14.3-2"` |
| concept ID | `CON-0083` |

A target of any other form, such as the range `"§8.192 C1–C4"`, matched none of
them. The tool then searched with no pattern, printed three empty lists and
exited 0. In window C198 the settlement read that output as "no citations"; the
Professor found the cause at the corrections after the first verifier
(SETTLEMENT §10 X-29) and reran the tool per claim.

## How it works now

Before any listing, every target is checked:

| Input | Result |
|---|---|
| a target of no recognised form (a range, a typo) | refused |
| a claim or numbered claim whose home section file is not found | refused |
| no target at all | refused |
| a mix of readable and unreadable targets | refused as a whole; nothing is listed |

A refusal prints `inbound_citations.py: refused, nothing listed:` and one line per
bad target to stderr, and exits **2**. Readable input behaves exactly as before.

## How to use

```bash
cd docs/knowledgeos/knowlegeos_manual_theory_20261018
python3 -I tmp/tools/inbound_citations.py "§8.192 C1" "§8.192 C2" "§8.192 C3" "§8.192 C4"
```

Give each claim as its own argument. Treat exit 2 as "no result", never as "no
citations".

## Testing

```bash
python3 -I tmp/tools/test_inbound_citations.py <scratch dir>
```

Seven cases on a fixture book written into the scratch directory (the real book
is not read): a cited claim, the range from C198, an unrecognised target, a
missing home section, a concept ID, no target, and a mixed call.
`tmp/tools/test_section_numbers.py`, which also runs the tool, still passes.

## Pitfalls

- **A concept ID has no home section**, so the line that defines it is counted
  as a citation too (test case 5 expects 2 lines, not 1).
- **A section that exists only as a draft** still has a home file, so it is
  accepted; whether the draft's citations count is the settlement's judgement,
  not the tool's.
- The tool lists explicit citations only; a paraphrase without a citation is not
  found (unchanged).

**Traceability:** decision 2026-12-04T06:17:30Z (`d29e19933`); tests `2648fbd53`;
fix `2ff36d820`; C198 SETTLEMENT §10 X-29.
