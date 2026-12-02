# KnowledgeOS corpus study workspace

**The method is `Rules.md`** (KnowledgeOS Corpus Study Rulebook, **version 3.5, Rules 1–31**, in force since 2026-11-28; `index/decisions.md` D-02 to D-10). Protocol A (S → R) is Rules 1–13 and 17–30; Protocol B (R → K) is Rules 14 and 31. This README only maps the workspace. Where they differ, `Rules.md` governs.

**Governing principle:** Source preservation → Deep research → Independent verification → Adversarial review → Refined knowledge development.

## Roles (Rule 9)

| Role | Who | Does |
|---|---|---|
| Principal | the user | direction, corpus selection, approval, acceptance, rejection, KnowledgeOS decisions |
| Researcher and research reviewer | ChatGPT | deep study of one source at a time; challenge reports |
| Research Persistence Agent (RPA) | Claude Code CLI | batches, persistence, independent verification, revision, traceability |

## Series

| Series | Meaning | Example |
|---|---|---|
| S | original corpus source, unchanged (Rule 2). IDs are identifiers, not an order; the study order is the allowed list's (Rule 19) | `S0042` |
| R | deep research record of one source, sharing its number (Rules 7, 31.8) | `R0042` (of `S0042`) |
| RX | cross-source research record (D-02; the RPA's proposal) | `RX0001` |
| K | refined knowledge domain, numbered after the R record that founded it (Rules 14, 31.8) | `K0042`, `K0042.01` |

## Layout

```
Rules.md                           the rulebook (in force)
README.md                          this map
prompts/
  CHATGPT-DEEP-STUDY-INSTRUCTION.md   ChatGPT's study of one source, version 4.0 (Rules.md v3.9)
  CHATGPT-RECORD-REVIEW-INSTRUCTION.md ChatGPT's review of the RPA's record, version 1.0 (Rule 26.7)
batches/
  CORPUS-ALLOWED.tsv               THE SOURCE OF IDs AND FILE NAMES (2,734 sources, chronological; sha256 1f8e7638…c5c1). Committed
research/
  R0001/                           one folder per research record (Rule 11)
    chatgpt-analysis.md            A — ChatGPT's analysis, verbatim
    rpa-verification.md            B — the RPA's independent verification
    R0001.md                       C + D — the consolidated record, with source and provenance
    challenge-01.md, revision-01.md   review rounds (Rules 12–13, 29)
    history/                       superseded versions (Rule 28.4)
    handover.md                    only when work is interrupted (Rule 30)
  cross-source/RX0001/             analysis spanning several sources
knowledge/                         the K-series, created only when justified (Rule 14.5)
index/
  source-ledger.jsonl              one row per issued source
  research-index.md                one row per research record
  decisions.md                     the Principal's decisions, verbatim
  rulebook-v3-gap-disposition.md   how version 3 answered the 25 gaps
  rulebook-v3.1-review-disposition.md   how version 3.1 answered the review of v3
  history/                         earlier rulebook versions
tools/                             next_source.py: issues the next source (file to upload, line to type), with tests
brainstorming/                     input notes from the Principal (for example update_rules.md)
_archive/                          the pre-rulebook workspace (history only)
```

## The cycle (Rule 16)

S source → ChatGPT deep research → R record → RPA independent verification → Principal-led adversarial review → RPA evaluation and revision → Principal review and direction → K knowledge development.

**Verification is not acceptance. Acceptance is not a KnowledgeOS decision. Knowledge development is not ratification.**

## Boundaries

- **Write boundary:** only this folder (the Principal, 2026-11-28). It is enforced for the RPA's session by a write guard.
- **Corpus access:**
  - only sources on `batches/CORPUS-ALLOWED.tsv` whose disk sha256 matches (drifted sources wait for a ruling);
  - **one source at a time, in the list's order** ("we must follow the source"), starting with S0042;
  - nothing sealed, held out or quarantined;
  - corpus text goes to ChatGPT only as **the original file, one source at a time**, with its identification line;
  - the manual-theory lane (`docs/knowledgeos/knowlegeos_manual_theory_20261018/`) is not an input.

## References

### Workspace records
- `Rules.md` · `index/decisions.md` · `index/research-index.md` · `index/source-ledger.jsonl` · `prompts/CHATGPT-DEEP-STUDY-INSTRUCTION.md` · `prompts/CHATGPT-RECORD-REVIEW-INSTRUCTION.md` · `tools/check_rules.py` · `tools/next_source.py`

### Related documents
- `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (the S-Series lane's file, which the Principal copied to `batches/CORPUS-ALLOWED.tsv`; identical)
