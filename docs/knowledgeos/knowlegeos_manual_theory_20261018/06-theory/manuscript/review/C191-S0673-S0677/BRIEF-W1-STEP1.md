# C191, the window commission: step 1 (blind inventory)

*2026-12-02 (UTC). Window reviewer W (Opus). Rulebook v1.5 (`03-methodology/RULEBOOK-v1.5.md`, in force since 2026-12-01; the earlier rulebook and the working-instructions index are history). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (transition review; amended with v1.5, A1–A5). Where either differs from the Principal's decision record, the record wins. W = `docs/knowledgeos/knowlegeos_manual_theory_20261018/`.*

Write the blind inventory (REVIEWER-INSTRUCTIONS "Step 1") of the sources below, in index order, each read whole to its last line, each from its own file (read long files in consecutive parts; some files have no final newline). For each source, write a **ranked** list of its theory, most important first, one line each, with its line reference: concepts and definitions; claims and results; distinctions; assumptions; logical and mathematical relations; exceptions and counterexamples; contradictions with other sources; changes over time; open questions; domain rules, invariants and boundaries. Length: about 10–15 lines per source, plus at most one short cross-source table. Mark your own judgements [I]. For each source, also give **your depth judgement**: full, or skim. Under Rulebook v1.5 §3, skim only a purely operational source: a diagram, a log, a listing, a form. The extraction list of Rulebook v1.5 §2 step 1a is the reference for what a source's knowledge includes; the length limit stays. Hand back and stop.

| S-ID | Path (repository-relative) | Lines |
|---|---|---|
| S0673 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260825-234727_better-formulation-of-the-position.md` | 359 |
| S0674 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260825-235105_important-correction-to-the-framework.md` | 533 |
| S0675 | `docs/knowledgeos/brainstorming/KnowledgeOS_Knowledge_Modeling_Knowledge_Transfer_Phase1_Measure_Theory.docx` | binary; a Word file |
| S0676 | `docs/knowledgeos/brainstorming/KnowledgeOS_Knowledge_Modeling_Knowledge_Transfer_Phase1_Measure_Theory.odt` | binary; an OpenDocument file |
| S0677 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260825-235754_conditional-evidence-problem-research-synthesis.md` | 531 |

**S0675 is a Word file and S0676 an OpenDocument file:** read each by copying it to your scratch directory (its own path) and extracting its text with a short `python3 -I` script using `zipfile` and ElementTree, paragraph by paragraph (S0675: the `w:t` runs of each `w:p` in `word/document.xml`; S0676: the text of each `text:p` and `text:h` in `content.xml`); read the extracted text whole, cite paragraph numbers as P, and say how you extracted it. If the two texts are the same, say how you compared them, and inventory the text once.

All are on `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`.

## Rules for the inventory (the Principal)
- Keep what a source says, what it reports, and your own judgements ([I]) apart.
- A finding is not resolved because code or tests pass.

## Access (binding)
- **Allowed:** `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/RULEBOOK-v1.5.md`, this brief, and the sources above. **Nothing else**: not the book, the register, the map, the review folders, or any other corpus file, including files the sources cite, and not the web addresses a source lists. The inventory is blind.
- **A file you may not open, you may not search either** (no grep, listing or pattern over it). This applies to every path not listed as allowed.
- **No git history:** do not run `git log`, `git show`, `git diff`, `git blame` or any other command that reads earlier versions of a file or lists a commit's files. Read each allowed file as it is on disk.
- **No globs (the Principal, 2026-11-03):** every search, listing, read or copy names its files one by one, by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders.
- **The allowed list (the Principal, 2026-11-03)** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.
- **Copy list (the Principal, 2026-11-02):** you may copy to your scratch directory only the sources listed above, each by its own path. No directory copy (no `cp -r`, `rsync` or glob). Copy nothing else. Extracted text of S0675 and S0676 may be written to your scratch directory as `c191-w-S0675.txt` and `c191-w-S0676.txt`.
- **Rulebook (the Principal, 2026-12-01):** `03-methodology/RULEBOOK-v1.5.md` is in force and may be read.
- **Never open** S0155, S0156, S0157, S0161, S0170 or S0174, and do not rely on anything a source says about them; mark such items "(access)". Never `.env*`, `_batch_input*`, sealed, hold-out or quarantine files, or `docs/knowledgeos/chronological-read/*`. No searches or listings of `docs/knowledgeos/`, except a targeted check of the five source paths above against the allowed list (one fixed-string grep per path).
- If a file is refused or not allowed, do not inspect it another way. Record it and continue.
- If you write a scratch file, name it `c191-w-<name>.txt`.
- No corpus text to any outside service. Edit nothing. Do not reproduce any private person's name. **The outside-authors rule:** persons named as people in prose are referred to by role; eponymous technical terms and bibliographic citations stay unchanged; paths and filenames are quoted unchanged.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Hand-back
Begin "C191 STEP 1: BLIND INVENTORY". A file may hold more than one reply; say where each begins. Per source: the ranked, numbered items with line numbers; [I] for your own judgements. Then at most one short cross-source table, and a lineage note. End with every file you opened, and the commands you ran.
