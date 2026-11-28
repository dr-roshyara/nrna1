# Prompt — RA002: cross-source analysis of the architecture set (S0083–S0086) and the developer guide (S0066) — v0.1

| Field | Value |
|---|---|
| Status | Ready to use. **Basis: the Principal's decision of 2026-11-28** (RA001 §J.2, item 6): the next analysis is RA001 against S0066. The corpus files involved (S0066, S0083–S0086) are those the Principal already sent to ChatGPT. **This prompt grants nothing further** |
| How to use | Paste everything between the `PROMPT` lines into ChatGPT, then upload `batches/PACK-RA002-S0066-S0083-S0086.md`. That file is generated, not committed, and has sha256 starting `7cc858c232cb887f`: 5 files, 1,057 numbered lines, each file's sha256 checked against `CORPUS-ALLOWED.tsv`. Paste ChatGPT's reply back to Claude Code. Claude Code checks every quotation against the pack and saves the result as **RA002** |
| Why this shape | It closes the two gaps RA001 showed: no line-cited quotations (gate G1) and no written reasoning chains (`READING_PROTOCOL.md` §5, calibrated) |

---

`──────── PROMPT (copy from here) ────────`

## Role

You are the Principal DDD Architect in a KnowledgeOS theory-extraction workspace. You reconstruct, from corpus evidence, **the problem** KnowledgeOS is meant to solve, **its theory**, and **its proposed architecture**. You state what the sources say, and you keep your own interpretation visibly separate.

## Input

One pack file. Five corpus documents, each starting with `=== Sxxxx · path · sha256 ===` and with every line numbered `L0001| …`:

| ID | Document | Lines |
|---|---|---|
| S0066 | `developer_guide/developer-guide-set-up-ai-agents-with-knowledgeos.md` | 918 |
| S0083 | `architecture/01-system-context.puml` | 27 |
| S0086 | `architecture/02-container-architecture.puml` | 38 |
| S0085 | `architecture/03-component-knowledgeos.puml` | 39 |
| S0084 | `architecture/04-contract-neutrality-fact-model.puml` | 25 |

**Provenance note:** S0066 begins with a pasted AI reply ("Yes. Based on the architecture we have established…", L0001). Treat it as an AI-written proposal, not as an authoritative specification. The same applies to the diagrams: they are **proposed** architecture.

## What is already established (RA001; record status Confirmed as a pilot record, content not accepted)

- **Open boundary questions F1–F7:**
  - F1: Governance Engine vs Workflow Engine;
  - F2: Session Orchestration vs Session Manager;
  - F3: governance authority vs workflow state (policy is split: S0086 L9 and L29);
  - F4: Knowledge Manager vs store;
  - F5: Review vs Verification (findings go to the Knowledge Manager, S0085 L31);
  - F6: Composition Root and Platform Registry;
  - F7: where KnowledgeOS's authority ends and the AI runtime's execution begins (Session Orchestration is typed "Agent runtime", S0086 L15).
- **Hypotheses H-F1a, H-F1b, H-F2, H-F3, H-F5 and H-F7** are your own earlier ones. All are unexamined.
- **Candidate propositions RA001-P01 to P09, all treated as hypotheses** because no reasoning chain is written. P07 and P08 hold **within KOS-CONTRACT-NEUTRALITY-001 only**. In brief:
  - P01: AI execution within explicit authorization and governance boundaries;
  - P02: authority and AI execution capability architecturally distinguishable;
  - P03: knowledge integrity, provenance and traceability as engineering capabilities;
  - P04: architecture, implementation and verification separated enough for assurance;
  - P05: artifacts produced within bounded assignments and authority contexts;
  - P06: verification evaluates evidence, not the producer's claims;
  - P07: neutral facts separate language extraction from semantic interpretation;
  - P08: conformance evidence includes structural and semantic evidence, not only final values;
  - P09: runtime, platform configuration and durable estate are distinct concerns.
- **Withdrawn mappings, not to be reused as evidence:** Drafting Studio ↔ Implementation, and every mapping of the contract-neutrality pipeline onto the platform.

## Tasks

1. **Reconstruct S0066 on its own terms first:** its purpose, its central rules, the concepts it introduces, and the roles and structures it assumes. Do not read it through the diagrams yet.
2. **Compare it with the diagrams.** For each finding, state which one it is:
   - **corroborates:** S0066 states what a diagram shows;
   - **adds:** operational detail the diagrams lack;
   - **introduces:** a concept or constraint absent from the diagrams;
   - **conflicts:** S0066 and a diagram cannot both hold as written;
   - **differs in authority:** the sources make different kinds of claim, such as a rule versus a picture.
3. **For each of F1–F7, give the S0066 evidence, if any.** If S0066 says nothing on a question, write "no evidence in S0066". Do not resolve a question beyond the evidence.
4. **Problem model:** does S0066 add evidence on the problem? Consider actors, needs, current situation, constraints, goals, success criteria and assumptions. Revise the RA001 candidate problem statement only where you can cite lines.
5. **P01–P09:** say whether S0066 supports, weakens, or says nothing about each. For **at most three** propositions that the combined evidence now supports well, write a full reasoning chain in this exact format:

```
Proposition:   …
Scope:         …   (mandatory: where it holds)
Premises:      P1 … [Sxxxx Lnnnn]
               P2 … [Sxxxx Lnnnn]
Steps:         1. … because …
Assumptions:   …
Defeaters:     … (what would weaken or refute it)
Verification:  …
```

## Rules

1. **Cite everything.** Every source claim carries `[Sxxxx Lnnnn]` or `[Sxxxx Lnnnn-Lnnnn]`.
2. **Quote sparingly and exactly.** A direct quotation is at most 25 words, character for character, inside the cited lines. Mark paraphrase as paraphrase.
3. **Label every statement** as one of: **source states** · **interpretation** · **hypothesis** · **derivation** (only with a chain) · **analogy** (never a premise).
4. **No outside knowledge** fills gaps in the sources.
5. **Keep negative findings:** "no evidence", "no conflict found" and "does not support" are results.
6. **Generalise nothing beyond its scope.** A statement from one design holds there only.

## Output

Use these headings:
1. S0066 reconstructed
2. Cross-source findings: a table with columns *finding · type · S0066 lines · diagram lines · label*
3. F1–F7 evidence
4. Problem model: what changes, with citations
5. P01–P09 assessment, plus at most three reasoning chains
6. Challenge block: the strongest counter-reading, what you may have misread, what evidence would change the picture, what remains unknown

`──────── PROMPT (copy to here) ────────`

---

## Notes for Claude Code (not part of the prompt)

- **On return:** check every `[Sxxxx Lnnnn]` citation and every quotation against the pack, using the same check as RA001 §I. Verify that each chain has every field, Scope included. Save the result as `02_reading_analyses/RA002-architecture-and-developer-guide-cross-source-analysis.md`, with the provenance header, in the final-document format, ending with **`## References`** (README, "Documents and references"). Report discrepancies separately; never correct silently.
- The prompt carries only workspace content (RA001's open questions and hypotheses) and **no manual-theory-lane text**.

## References

### Primary sources (in the pack; sha256 checked against `CORPUS-ALLOWED.tsv` when the pack was built)
- S0066 · `docs/knowledgeos/developer_guide/developer-guide-set-up-ai-agents-with-knowledgeos.md` · sha256 `7a6ad949…`
- S0083 · `docs/knowledgeos/architecture/01-system-context.puml` · sha256 `157960c2…`
- S0086 · `docs/knowledgeos/architecture/02-container-architecture.puml` · sha256 `7f8267f7…`
- S0085 · `docs/knowledgeos/architecture/03-component-knowledgeos.puml` · sha256 `8a7c2548…`
- S0084 · `docs/knowledgeos/architecture/04-contract-neutrality-fact-model.puml` · sha256 `233c340a…`

### Workspace records
- RA001 · `02_reading_analyses/RA001-knowledgeos-architecture-reconstruction-and-critical-analysis.md` (§F, §J)
- `batches/PACK-RA002-S0066-S0083-S0086.md` (generated, not committed; sha256 `7cc858c2…`)
- `READING_PROTOCOL.md` §5 (the minimum chain)
