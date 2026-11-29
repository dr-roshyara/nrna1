# Research index

*One row per research record (Rules 7, 11, 28, 30). Rows are added only when a record exists. **Stage** and **Principal disposition** are separate fields (Rule 28). Verification is not acceptance.*

| R record | Source | List position | Version | Stage (Rule 28.1) | Verification status / result (Rule 28.1a) | Principal disposition (Rule 28.2) | Open challenges | Next action |
|---|---|---|---|---|---|---|---|---|
| [R0042](../research/R0042/R0042.md) | S0042 · `docs/knowledgeos/README.md` | 1 | v2 | **Verification complete, challenge pending** | complete / main issue: dependency gap | — | none yet | **the Principal** sends `research/R0042/R0042.md` to ChatGPT for adversarial review (Rule 12) |
| [R0066](../research/R0066/R0066.md) | S0066 · `docs/knowledgeos/developer_guide/developer-guide-set-up-ai-agents-with-knowledgeos.md` | 2 | v1 | **written**: merged with ChatGPT's analysis; dependencies read | ChatGPT verification review received | — (none recorded) | none recorded | the Principal records a disposition |
| [R0081](../research/R0081/R0081.md) | S0081 · `docs/knowledgeos/architecture/README.md`; **covers S0083, S0086, S0085, S0084** (positions 4–7) | 3 | v2 | **closed** (D-14): merged, verified; diagrams optimised and rendered | — | — | none | v2 hypotheses go to a separate architecture review |
| [R0098](../research/R0098/R0098.md) | S0098 · `docs/knowledgeos/brainstorming/20260819-104748-ai-engineering-lifecycle-five-responsibilities-governance.md` | 8 | v1 | **closed** (D-16): merged with ChatGPT's analysis; state machine checked against `.claude/scripts/workflow-state.php`; diagram rendered | ChatGPT review: accepted as a research record, no reopening | accepted as research record (D-16) | none | none; the theory candidate *authority is recorded, never inferred* is to be tested against later sources |
| [R0186](../research/R0186/R0186.md) | S0186 · `docs/knowledgeos/architecture/20260821_2032_EKS Current Architecture Baseline.md` | 9 | v1.1 | **reviewed** (Rule 26.7): merged with ChatGPT's analysis; dependencies checked (a system-of-record quotation found in no source, attributed to certified material); diagram rendered; updated on ChatGPT's review | ChatGPT review: accept as research record, no reopening | — | none | commit, then the next source |
| [R0187](../research/R0187/R0187.md) | S0187 · `docs/knowledgeos/brainstorming/20260821-2032-how-to-change-eks-into-knowledgeos-kernel.md` | 10 | v1.1 | **reviewed** (Rule 26.7): kernel candidates graded against `.claude/scripts/workflow-state.php`; inherited evidence-chain claim found unsupported; diagram rendered; updated on ChatGPT's review (grade A ≠ extraction-ready; transition log ≠ event-sourcing contract; PKS must need the mechanism independently) | ChatGPT review: R0187 accepted as architectural correction | — | none | commit, then the next source |
| [R0188](../research/R0188/R0188.md) | S0188 · `docs/knowledgeos/brainstorming/20260821-2033-what-eks-is-today.md` | 11 | v1.1 | **reviewed** (Rule 26.7): measurements traced to the Authority Model (2026-08-16); live records measured 2026-11-29 (22 work items, 144 grants; invariant holds; temporal gap unchanged; governance records excluded from Git); updated on ChatGPT's review | ChatGPT review: accept as strong research record | — | none | commit, then the next source; two backlog candidates (record preservation; grant validity semantics) await the Principal |
| [R0191](../research/R0191/R0191.md) | S0191 · `docs/knowledgeos/brainstorming/20260821-2108-how-to-integrate-current-eks-into-knowledgeos-kernel.md` | 12 | v1.1 | **reviewed** (Rule 26.7): dependency S0189 read in part; observation runtime checked (implemented; learning loop limited operational evidence; test presence operationally established); updated on ChatGPT's review | ChatGPT review: accept criticisms, retain direction — **but it reviewed the RPA's chat summary, not R0191.md** (it was given R0188 material) | — | none | the Principal decides whether to re-run the review on R0191.md; then commit and next |
| [R0200](../research/R0200/R0200.md) | S0200 · `docs/knowledgeos/brainstorming/20260821-2325-complex-numbers-in-knowledgeos-modeling-tool.md` | 13 | v1.1 | **reviewed** (Rule 26.7): no complex operation used; modulus collapses the separated dimensions (structurally); authority is a recorded act, not a degree (R0188); R-CONFLICT cited as support but incompatible | ChatGPT review (of R0200.md itself): accept as research record, all findings accepted | — | none | commit, then the next source |
| [R0203](../research/R0203/R0203.md) | S0203 · `docs/knowledgeos/brainstorming/_misc/20260821-2353-deepseek-investigation-eks-pks-aip-current-architecture.md` | 14 | v1.1 | **reviewed** (Rule 26.7): dependency S0201 read in part; semantic non-collapse principle; evidence is internal consistency within one lineage, not independent convergence; DeepSeek authorship unverified | ChatGPT review: accepted as material correction (its restated hash is still wrong) | — | none | commit, then the next source |
| [R0205](../research/R0205/R0205.md) | S0205 · `docs/knowledgeos/brainstorming/20260822-0021-mathematical-models-for-knowledgeos-where-mathematics-belongs.md` | 15 | v1.1 | **reviewed** (Rule 26.7): transition system verified in the engine; resolver outcomes ordered by information (resembles, but is not, Belnap's logic); Hartley measures candidate-set size, not knowledge gain; topology claims reduced to graph properties; sheaf condition kept for declared overlaps | ChatGPT review (of R0205.md): accepted as material correction, with two qualifications adopted | — | none | commit, then the next source |

**The first cycle (D-05, D-06): S0042 → R0042 → K0042.** R0042 v1 exists (2026-11-28).

## Issued sources (Rule 19.4; `tools/next_source.py`)

| Source | List position | Lines | Original file | Issued |
|---|---|---|---|---|
| S0042 | 1 | 19 | `docs/knowledgeos/README.md` (sha256 `aea26b96…`) | 2026-11-28; studied: R0042 v1 |

*No copies of sources are made (D-09). Batches and packages are archived in `_archive/`.*

## References

### Workspace records
- R0042 · `research/R0042/R0042.md` (RPA) · `research/R0042/S0042-chatgpt.md` (ChatGPT)
- `index/source-ledger.jsonl` · `batches/CORPUS-ALLOWED.tsv` (the source of IDs and file names; sha256 `1f8e7638…c5c1`) · `Rules.md` · `tools/next_source.py`
