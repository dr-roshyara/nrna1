# C132, the window commission: step 2 (review)

*2026-11-28. Window reviewer W (Opus), after your step-1 inventory was saved with its sha256 (`SHA256-STEP1.txt`). Rulebook v1.4; `03-methodology/REVIEWER-INSTRUCTIONS.md` (transition review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md` (where it differs from the Principal's decision record, the record wins). Re-read your saved inventory first (`STEP1-INVENTORY.md` in this folder).*

## The object
- `06-theory/manuscript/chapter_08/08.126-a-typed-epistemic-state-vector-against-a-record-that-stores-no-state-governance-kept-non-probabilistic-agreed-and-models-as-entities-with-no-kind.md` (new, draft; reworked after C131's settlement, before your step 1) and its row in `chapter_08/08.00-index.md`.
- `STEP8-AND-CHECKS.md` and `STAGE-TIMES.md` in this folder.
- Changed theory since the last window review: the C131 settlement, whose result is §8.125 v2 (you may read it). A later draft, §8.127, is not under review here; do not review it.

## The role classification (W8; applied since C112)
Each claim carries one role: **core theory** (removal: deleting it would take a premise from, or change, a settled result), **application** (object: true only of one named product, estate component or design candidate), **supporting device** (replacement: it could be dropped or swapped with no core claim changing; a lens, viewpoint, notation or example), **record of the estate** (fidelity: true just when it reports the estate correctly). Criteria in that order; a claim with parts of different roles is split. Supporting devices and records of the estate that map to an existing settled result are one line each, with their home (§8.126.3). **A wrong role tag counts as a finding.**

## Questions
1. The REVIEWER-INSTRUCTIONS checks for a transition review: each claim and each one-line item against the cited source and book lines; labels; homes; R2; the quote check by hand; R3 for any correction.
2. Completeness against your inventory: what did §8.126 leave out, and is any omission a loss of theory? Weigh in particular your step-1 points on: the state tuple changing three times; the symbol homonyms; governance called Boolean with real-valued thresholds; Wisdom's two placements; the core lists; the source's defects; the trivial case (O6); the model registry's placement (O4); the "select only when sufficient evidence exists" rule.
3. **Role tags:** is each role right by the criteria, including the splits?
4. C1: no single score against §8.119 C2 and §8.87 C4; the stored state against §9.20 Th1/Th3 and §8.125 C1; the fold against §8.95 C5, §8.125 C2 and T10-11; the pipelines without an act.
5. C2: governance against Q1's {T, F, U} (§9.13 R2), Q3, G8 and §9.1 C6; contradiction against §8.35 C4; decisions against §8.120 C1 and §8.40 C3.
6. C3: models against §8.112 C2 and §8.106 C2; applicability against §8.112 C1 and §8.118 C1 (b); identifiability against §8.119 C3; the provenance edges against §9.18 L111, I-7, §9.10 L95/L105 and §8.88 C2 (iii). Does the source accept or decide anything without an act, in every pipeline?
7. §8.126.3 and lineage: one voice; homonyms; scope of every claim; coverage. Whether anything depends on, or contradicts, the item 3 answer or AoT's reading.

## Access (binding)
- **Allowed:** this brief, your saved inventory, `STEP8-AND-CHECKS.md`, `STAGE-TIMES.md`; `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (the role criteria, approved as W8); the working book (the top-level files in `06-theory/manuscript/chapter_*/`, never a `review/` subfolder); `06-theory/manuscript/SUMMARIES/THEMES.md`; `06-theory/CONCEPT-REGISTER.tsv`, `06-theory/THEORY-MAP.md`, `06-theory/manuscript/BOOK-OUTLINE.md`, `06-theory/RESEARCH-PURPOSE.md`; W's tools (`tmp/tools/`, run on a scratch copy only); the window sources S0465; and, for checking only, S0464 (on the allowed list; check each path there first).
- **No git history:** do not run `git log`, `git show`, `git diff`, `git blame` or any other command that reads earlier versions of a file or lists a commit's files. Read each allowed file as it is on disk.
- **No globs (the Principal, 2026-11-03):** every search, listing, read or copy names its files one by one, by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders.
- **The allowed list (the Principal, 2026-11-03)** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.
- **A file you may not open, you may not search either.** Restrict every search to the files above; do not search `06-theory/manuscript/` recursively (it holds review folders).
- **Copy list (the Principal, 2026-11-02):** to run a tool on a scratch copy, copy only the files in `COPY-LIST-STEP2.txt` in this folder, each by its own path (for example `while read f; do mkdir -p "$SCR/$(dirname "$f")"; cp "$f" "$SCR/$f"; done < docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C132-S0465/COPY-LIST-STEP2.txt`, run from the repository root). No directory copy: no `cp -r`, `rsync`, or glob of `06-theory/` or `manuscript/`. Copy nothing else; if a tool needs a file not on the list, do not run it, and record that. **Run `undefined_terms.py` only with `--no-corpus`; it has no `--help` flag, so do not probe it.**
- **Never:** any other review folder or file in one (except the role proposal named above); `00-access/`; `02-FILES.jsonl`; any other file under `03-methodology/`; S0155, S0156, S0157, S0161, S0170, S0174, S0233, S0249, S2444; `docs/knowledge_tranfer/*`; `.env*`, `_batch_input*`, sealed, hold-out or quarantine files, `docs/knowledgeos/chronological-read/*`; application code. If a file is refused or not allowed, record it and continue.
- Scratch files: `c132-w-*.txt`, in your scratch directory. Edit nothing. No corpus text to any outside service. Do not reproduce any private person's name; the outside-authors rule (persons by role; eponymous terms and bibliographic citations unchanged; paths unchanged).

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Report
Begin "C132 REVIEW REPORT". Findings table (W-nn · severity · R/N · claim · evidence · correction · R3 lines), where R/N marks whether the finding concerns a restatement item (R) or new theory (N); give the R and N counts after the table, and the count of role-tag findings. A verdict per claim (C1–C3; §8.126.3 by source); coverage; at most 10 lines of summary. End with every file opened and every command and search run.
