# Workspace status

*Current state of the workspace. It is overwritten as things change; git keeps the history.*

**Updated:** 2026-11-28, by Claude Code, after the design approval and the pilot build.

## State

| Item | State |
|---|---|
| Workspace | **Set up** 2026-11-28: `README.md`, `READING_PROTOCOL.md`, `reading_index.md`, `WORKSPACE-BUNDLE-20261128.md` (a snapshot, already out of date), this file, and `00_workspace_management/` |
| **Main aim** | **The Principal: read the KnowledgeOS corpus and extract the theory systematically.** Frame: problem-driven software development; the corpus is discovery evidence for KnowledgeOS. **Design approved as a trial** (2026-11-28); prompt **v0.3** |
| Corpus extraction | **Pilot ready.** BATCH001–004 built (68 files, 12,149 lines, prompt v0.3); none sent to ChatGPT yet. Runbook: `02_reading_analyses/corpus/PILOT-RUNBOOK.md`. Close reading: RA001 (Confirmed as a pilot record). RA002 is prepared, not run |
| Extraction list | **`00_workspace_management/CORPUS-ALLOWED.tsv`** (the Principal: "CORPUS-ALLOWED.tsv is the correct file"). 2,734 files, 1,697,488 lines, sha256 `1f8e7638…c5c1`. Three files have drifted on disk (S0386, S0389, S2444); they wait for a ruling (design §B3). The priority list was copied first, then removed on the Principal's correction |
| Strategic DDD discovery | **Added to the proposal** 2026-11-28 (README, "Strategic DDD discovery"). No folder created yet |
| Protocol, roles, discovery rules | **Adopted as a trial** (the Principal accepted the adviser's recommendations, 2026-11-28) |
| Sources read here | none |
| Reading analyses | RA001 (`02_reading_analyses/RA001-knowledgeos-architecture-reconstruction-and-critical-analysis.md`): **Confirmed as a pilot record**; content not accepted. RA002 prepared: pack and prompt ready, not run |
| Discussions recorded | none |
| Derivations accepted | none |
| Synthesis | none |
| Theory established | none |
| Discovery cases | none |
| Strategic artifacts | none |
| Manuscripts | none |
| Committed to git | **no.** Committing writes outside this folder, so it waits for the Principal's go-ahead |

## Rulebook (`Rules.md`) — the working method from here on ("we have to work from start")

- **Version 2, revised** (the Principal, 2026-11-28: "read and update accordingly"):
  - S-series: sources;
  - R-series: one deep research record per source, `S0001` → `R0001`;
  - K-series: refined topic knowledge, `K0001`, `K0001.01`.
- **Status as the rulebook states it:** "pending your formal approval".
- **Version 1** is kept at `00_workspace_management/history/Rules-v1-20261128-superseded.md`.
- **Consequence:** the tier-1 item method (prompt v0.3, JSONL items, BATCH001–004 at about 3,500 lines) does not fit Rules 1, 3 and 7. The workspace is to be rebuilt under the rulebook once the questions below are answered.

**RPA questions on version 2 (none changes the text; each needs the Principal):**
1. **Approval:** is `Rules.md` v2 in force for this workspace?
2. **Numbering:** the heading says "Rules 1–14", but the text has Rules 1–16. Should the heading read "Rules 1–16"?
3. **Work across sources:** `S0001` → `R0001` makes every R record one-to-one with a source. Earlier work such as RA001 (four diagrams) and RA002 (guide against diagrams) spans several sources. Where does such work go: into each source's R record, into K documents only, or into a separate cross-source record (v1 had `cross-document-analysis/`)?
4. **Folder layout:** v2 drops v1's structure. RPA proposes one folder per R record holding the four Rule 11 artefacts:
   - `research/R0001/chatgpt-analysis.md` (A);
   - `research/R0001/rpa-verification.md` (B);
   - `research/R0001/R0001.md` (C, the consolidated record);
   - `research/R0001/challenge-01.md` and `revision-01.md`;
   - provenance (D) inside `R0001.md`.

   Plus `batches/`, `knowledge/` (the K-series) and `index/`.
5. **Old contents:** move them into an archive folder (recommended) or delete them?
6. **Batch files in git:** commit them, or keep them uncommitted (recommended, because they copy corpus text already in the repository)?
7. **Metadata per Rule 2:** the allowed list gives ID, path, sha256 and a timestamp only. Author and title are often unknown, and many files are AI-written. Should missing metadata be recorded as "not available"?

## Write guard (technical enforcement of the write boundary)

- **The Principal (verbatim), 2026-11-28:** "ok then you are only allowed to write within the folder …/knowledgeos_theory_extraction_chatgpt_20261127. have you set it ?", then "yes, set up the session-scoped hook".
- **Installed** with two writes outside this folder, approved for this purpose:
  - `.claude/scripts/session-write-guard.py`;
  - a `PreToolUse` entry in `.claude/settings.local.json` (matcher `Write|Edit|NotebookEdit|Bash`). The file's existing 37 permissions and `plansDirectory` are unchanged.
- **Scope:** only session `bb20ca64-cebe-4a09-9169-55ebe2df4b23`. Other sessions are not affected.
- **What it blocks:**
  - Write, Edit and NotebookEdit outside this folder;
  - Bash redirections, file-writing commands and repository-changing git commands (`git add` and `git commit` included) that target anything outside it.
- **What it can't see:** files written from inside an interpreter (`python -c`, `php -r`). The recorded rule still covers those.
- **Tests:**
  - 29 of 29 simulated cases pass;
  - live probe: an outside `rm` was blocked in this session.
- **To lift it** (for example, to allow commits): remove the hook entry in `.claude/settings.local.json`. Only the Principal, or another session, can do that, because the guard blocks this session from editing it.

## The Principal's words on record

- 2026-11-28: **"approved as written"**, for design §D5. It decides Q-A, Q-B (with the conditions; the Principal confirms their ChatGPT data controls), Q-C, Q-E and Q-F. **Done:** prompt v0.3 (two undefined fields fixed); `00_workspace_management/tools/` (`build_batch.py`, `verify_batch.py`, `extraction_schema.py`; 14 tests passing); BATCH001–004 built and ledgered (`02_reading_analyses/corpus/PILOT-RUNBOOK.md`).

- 2026-11-28: "You are governence engineer for this task"
- 2026-11-28: "your working folder is : /home/…/nrna1/docs/knowledgeos/knowlegeos_theory_manual_extraction_20261127"
- 2026-11-28: "You can only write inside this folder and make subfolders also"
- 2026-11-28: "udpate the proposal first", with the adviser's strategic DDD discovery extension. **This authorises updating the proposal. It does not adopt it.**
- 2026-11-28: "I renamed the main folder as knowledgeos_theory_extraction_chatgpt_20261127 . please update your working folder". The working folder and write boundary are now `docs/knowledgeos/knowledgeos_theory_extraction_chatgpt_20261127/`. The earlier quotations keep the old name as said.
- 2026-11-28: "I accept the recommendations written in the document", with ChatGPT's References convention. **Adopted:** every Markdown document ends with `## References`, using exact filenames and IDs. Applied with corrections (`00_workspace_management/REVIEW-OF-REFERENCES-CONVENTION-20261128.md` R1–R5): corpus files are cited by ID, path and sha256; RA001 is not rewritten but renamed to a unique ID-prefixed filename; the rule covers Markdown documents only and applies on create or update; references name who examined each source.
- 2026-11-28: "I accept the recommendations written in the document", with ChatGPT's review of RA001. This decides RA001 §J.2.
- 2026-11-28: "I have uploaded to chatgpt the first two files form the corpus. You read them agian and document as described by chatgpt." With it, the same instruction text as before ("I accept the recommendations written in the document … follow the prompt instructions if you agree …"). The content of S0083–S0086 reached ChatGPT, and S0066 is cited. **This act covers these files; Q-B in general and the data-controls check stay open.** Answered by RA001.
- 2026-11-28 (third review, problem-driven reframing): the same instruction text, repeated verbatim, with the adviser's "the goal is to develop a software product". Answered in `00_workspace_management/REVIEW-OF-PROBLEM-DRIVEN-REFRAMING-SENIOR-DDD-ARCHITECT-20261128.md`, design Part C, and `PROMPT-CORPUS-EXTRACTION-v0.2.md`.
- 2026-11-28 (second review): "Analyse the second review above and reveiw as Senior DDD Architect . Our main aim is to read the knowledge os corpus and extract the theory systematically. … I accept the recommendations written in the document . So follow the prompt instructions if you agree. if you disagree, write your disagreements first. Focus on how we can extract the intellectual theory and the architecture from the doucuments". Answered in `00_workspace_management/DESIGN-CORPUS-THEORY-AND-ARCHITECTURE-EXTRACTION-20261128.md` and `PROMPT-CORPUS-EXTRACTION-v0.1.md`.
- 2026-11-28 (first review): "Analyse the second review above and reveiw as Senior DDD Architect", with the adviser's workspace verification ("APPROVED FOR THE TRIAL — FROM MY REVIEW"; the adviser's own words, **not an adoption**).

## Assessments (in `00_workspace_management/`)

- `ASSESSMENT-OF-ASSISTED-INTELLECTUAL-READING-VERIFICATION-20261128.md`: the adviser's protocol verification, with disagreements D1–D4.
- `ASSESSMENT-OF-DIVISION-OF-RESPONSIBILITIES-20261128.md`: the adviser's roles proposal, with disagreements D1–D4.
- `ASSESSMENT-OF-DDD-STRATEGIC-DISCOVERY-EXTENSION-20261128.md`: the adviser's discovery extension, with disagreements D1–D3.
- `REVIEW-OF-WORKSPACE-VERIFICATION-SENIOR-DDD-ARCHITECT-20261128.md`: the adviser's workspace verification, reviewed as Senior DDD Architect, with D1–D6. Applied:
  - the status model split into separate dimensions (kind of statement, evidential status, record status, kind of traceability link);
  - governance outcome held by pointer;
  - lane labels marked boundary-only;
  - a proportionality test for the provenance header.
- `DESIGN-CORPUS-THEORY-AND-ARCHITECTURE-EXTRACTION-20261128.md`: the corpus extraction design (Parts A–C).
- `REVIEW-OF-PROBLEM-DRIVEN-REFRAMING-SENIOR-DDD-ARCHITECT-20261128.md`: the problem-driven reframing, with D1–D5. Applied: the corpus is discovery evidence; a problem model comes first; `product_relevance`; a stopping rule; the exit to the existing KnowledgeOS implementation track.
- `PROMPT-CORPUS-EXTRACTION-v0.2.md` is current. v0.1 is superseded and kept as history.
- `PROMPT-RA002-CROSS-SOURCE-ARCHITECTURE-DEVELOPER-GUIDE-v0.1.md`: ready; its output is to end with References.
- `REVIEW-OF-REFERENCES-CONVENTION-20261128.md`: the References convention, with R1–R5.

## Where the setup departs from the adviser's tasks (pasted 2026-11-28)

1. **Folders are created on first use, not in advance,** including `08_ddd_strategic_discovery/README.md`. Git does not track empty folders. The adviser's own §5 says files should "emerge when actual work requires them", and the same holds for folders. The layout is documented in `README.md`.
2. **One home per kind of thing.**
   - Derivations and propositions: `04` holds everything unaccepted, and `06` holds only what the Principal has accepted, linked back by ID. In the adviser's layout they appeared in both.
   - Discovery: a case holds its drafts, `strategic_artifacts/` only accepted artifacts, and `discovery_synthesis/` only what spans cases. In the adviser's layout, domain classification appeared both in the case and in `strategic_artifacts/`.
3. **IDs changed so they cannot be confused with the lane's.** `S001` → `SRC001`, `R001` → `RA001`, `D001` → `DSC001`, `CON001` → `CPT001`; new are `DS001`, `CASE001`, `SA001` and `TR001`. The lane uses `S0001`, `CON-0001`, `D-nn` and `R3`. This is a technical choice, marked for the Principal's review.
4. **The protocol carries the amendments** from the first two assessments: the core of five, the provenance header, the checks before saving, and the boundary. They are marked ▲ in `READING_PROTOCOL.md`. It also states that discovery is a separate activity.
5. **The boundary names the manual-theory lane** and product governance, not only the S-Series and F-Series.
6. **Discovery rules added beyond the adviser's text:**
   - point to governed records, never copy them (ES-005.4);
   - "validated finding" = a supported hypothesis in a Confirmed record; acceptance never sets evidential status (revised after the architect review);
   - a validated finding about a governed domain is still a proposal there;
   - `discovery_methodology/` holds working notes, not a competing methodology;
   - no personal data.

## Open for the Principal

1. ~~Adopt the protocol, roles and discovery rules for the trial.~~ **Answered 2026-11-28:** "I accept the recommendations written in the document". The adviser's comprehensive analysis recommended keeping the workspace as it is and treating the first reading as a trial. **Adopted as a trial.**
2. ~~Which sources.~~ **Answered 2026-11-28:** "Our main aim is to read the knowledge os corpus and extract the theory systematically." Its consequences are in `00_workspace_management/DESIGN-CORPUS-THEORY-AND-ARCHITECTURE-EXTRACTION-20261128.md`, which raises **Q-A** (relation to `MT/`), **Q-B** (corpus text to ChatGPT; **blocks the pilot**) and **Q-C** (approve the design).
3. ~~Source storage.~~ **Answered 2026-11-28** by accepting the adviser's **Model C**: store a source only when permitted and appropriate. Corpus files are already in the repository, so only a pointer is stored (path + sha256).
4. **Methodology freeze:** does `.claude/CLAUDE.md`'s freeze apply to this personal workspace, including `discovery_methodology/`?
5. **Domain evidence to ChatGPT:** which PublicDigit or KnowledgeOS material may a discovery case give to ChatGPT? Personal data never.
6. **Which domains first:** products governed here, or outside domains?
7. **Commit:** may the workspace be committed?
8. **Q-E, which product:** (a) KnowledgeOS, with results going to the existing implementation track as proposals; or (b) another product. Recommended: (a). See design Part C5.
9. **Q-F, implementation grant:** writing software beyond this folder needs a grant naming where the code goes. Not needed yet.

**Before the corpus pilot:** Q-B (corpus text to ChatGPT) blocks it. Q-A, Q-C and Q-E decide its design. The other questions do not block it.

**After the trial readings:** the protocol's evaluation goes to a reviewer that did not operate the method, then to the Principal (architect review D5).

## Next

**Decided 2026-11-28** ("I accept the recommendations written in the document"; RA001 §J.2):
- RA001's documentation fidelity accepted, and RA001 selected as a close-reading pilot source;
- its propositions not accepted;
- the derivation method calibrated (`READING_PROTOCOL.md` §5: a written chain, or it is treated as a hypothesis; scope is mandatory; analogies are never premises).

**Next: RA002.** The Principal pastes `00_workspace_management/PROMPT-RA002-CROSS-SOURCE-ARCHITECTURE-DEVELOPER-GUIDE-v0.1.md` into ChatGPT, with `batches/PACK-RA002-S0066-S0083-S0086.md`. Then Claude Code verifies and saves RA002. Later: the F1–F7 investigation. **Open item:** no independent reader has yet compared RA001 with its sources (RA001 §J.1); this falls to the post-trial reviewer.

**The tier-1 pilot (decided: "approved as written", 2026-11-28):** run BATCH001–004 one at a time, following `02_reading_analyses/corpus/PILOT-RUNBOOK.md`:
1. the Principal gives ChatGPT the prompt v0.3 and one batch file;
2. ChatGPT's reply comes back to Claude Code;
3. Claude Code saves it verbatim, runs `verify_batch.py`, and reports G1–G3 and G6.

After the four batches: G4 (fidelity sample), G5 (recall against `MT/`), then the Principal's decision. **Before the first batch, the Principal's own check: the ChatGPT data controls.**

## References

### Workspace records
- `README.md` · `READING_PROTOCOL.md` · `reading_index.md`
- RA001 · `02_reading_analyses/RA001-knowledgeos-architecture-reconstruction-and-critical-analysis.md`
- `00_workspace_management/DESIGN-CORPUS-THEORY-AND-ARCHITECTURE-EXTRACTION-20261128.md` · `00_workspace_management/PROMPT-CORPUS-EXTRACTION-v0.2.md` · `00_workspace_management/PROMPT-RA002-CROSS-SOURCE-ARCHITECTURE-DEVELOPER-GUIDE-v0.1.md`
- the assessments and reviews in `00_workspace_management/` (listed above under "Assessments")
- `00_workspace_management/CORPUS-ALLOWED.tsv`
