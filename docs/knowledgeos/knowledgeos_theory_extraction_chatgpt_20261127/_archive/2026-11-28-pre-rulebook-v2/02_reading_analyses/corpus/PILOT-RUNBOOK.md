# Tier-1 extraction pilot: BATCH001–BATCH004 runbook

| Field | Value |
|---|---|
| Status | **Ready to run.** Batches are built and ledgered; no batch has been sent to ChatGPT yet |
| Authority | The Principal (verbatim, 2026-11-28): **"approved as written"**, for design §D5, which ends "Build the two tools and BATCH001–004". The same line states "I confirm my ChatGPT data controls first": **that confirmation is the Principal's own act**, and Claude Code cannot see it |
| Prompt | `00_workspace_management/PROMPT-CORPUS-EXTRACTION-v0.3.md` |
| Ledger | `extraction_ledger.jsonl` (this folder): one row per batch, with its files, sha256 values, lines, prompt version and pack sha256 |

## The four batches (design §D3)

| Batch | Files | Lines | Draw | Comparable with `MT/`? | Pack sha256 |
|---|---|---|---|---|---|
| BATCH001 | 24 files, S0001–S0024 | 3,414 | index order from S0001 | yes | `fbb23d54…` |
| BATCH002 | 27 files, S0047–S0074 (`reviews/`; S0066 is not in `reviews/`) | 3,245 | `reviews/`, within S0001–S0452 | yes | `bf43be89…` |
| BATCH003 | 15 files, S0081–S0176 (`architecture/`; no `brainstorming/kernel/` file fell within the budget) | 3,436 | `architecture/` + `brainstorming/kernel/`, within S0001–S0452 | yes | `45d1df73…` |
| BATCH004 | 2 files: S0613 (278), S0620 (1,776) | 2,054 | the first `phase_measure_theory/` files after S0452 | **no** (representative only) | `535a6746…` |

**Notes:**
- 68 files in all, none in two batches, none skipped for drift.
- **BATCH003 includes S0083–S0086, which RA001 already read closely.** That gives a direct comparison of tier-1 extraction against RA001's close reading on the same files. It is useful evidence for the pilot evaluation, not a duplicate.
- **BATCH003 has no `brainstorming/kernel/` file.** In index order, the `architecture/` files filled the 3,500-line budget first. If kernel material is wanted in the pilot, a later batch can draw it.
- Batch files are under `../../batches/`. They are generated and not committed.

## Steps, per batch

1. The Principal pastes the prompt (between its two `PROMPT` lines) into ChatGPT and uploads `batches/BATCHnnn.md`. **One batch per conversation turn.**
2. The Principal pastes ChatGPT's whole reply back to Claude Code.
3. Claude Code saves the reply verbatim as `02_reading_analyses/corpus/BATCHnnn-reply.md`, with its sha256 recorded, and runs:
   ```
   python3 -I 00_workspace_management/tools/verify_batch.py batches/BATCHnnn.md 02_reading_analyses/corpus/BATCHnnn-reply.md --report 02_reading_analyses/corpus/BATCHnnn-verification.json
   ```
4. Claude Code reports gates G1–G3 and the G6 profile. **Failures go back to the reader or to the Principal; nothing is repaired silently.** The ledger row's status is updated to `replied` or `verified`.
5. Minutes per batch (the Principal's and ChatGPT's) are noted, as design §B7 asks.

**After all four:**
- **G4:** a fidelity sample of 10 items per batch, read by a fresh reviewer.
- **G5:** recall against `MT/`'s settled text, batches 1–3, by an independent reviewer.
- The Principal then decides: continue, prompt v0.4, a new batch size, or stop.

## References

### Workspace records
- `00_workspace_management/DESIGN-CORPUS-THEORY-AND-ARCHITECTURE-EXTRACTION-20261128.md` (§B3, §B4, §B7, §D3, §D4, §D5)
- `00_workspace_management/PROMPT-CORPUS-EXTRACTION-v0.3.md`
- `00_workspace_management/tools/build_batch.py` · `00_workspace_management/tools/verify_batch.py` · `00_workspace_management/tools/extraction_schema.py` · `00_workspace_management/tools/tests/test_tools.py`
- `02_reading_analyses/corpus/extraction_ledger.jsonl`
- RA001 · `02_reading_analyses/RA001-knowledgeos-architecture-reconstruction-and-critical-analysis.md` (overlaps BATCH003 on S0083–S0086)
- `00_workspace_management/CORPUS-ALLOWED.tsv` (sha256 `1f8e7638…c5c1`)
