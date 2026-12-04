# C201, the window commission W1: step 1 (blind inventory)

*2026-12-04 (UTC). Window reviewer W (Opus). Rulebook v1.7 (`03-methodology/RULEBOOK-v1.7.md`, in force from its activation; the earlier rulebooks and the working-instructions index are history). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (transition review; synchronised with v1.7, S1–S11). Where either differs from the Principal's decision record, the record wins. W = `docs/knowledgeos/knowlegeos_manual_theory_20261018/`.*

Write the blind inventory (REVIEWER-INSTRUCTIONS "Step 1") of the sources below, in index order, each read whole to its last line, each from its own file (read long files in consecutive parts; some files have no final newline). For each source, write a **ranked** list of its theory, most important first, one line each, with its line reference: concepts and definitions; claims and results; distinctions; assumptions; logical and mathematical relations; exceptions and counterexamples; contradictions with other sources; changes over time; open questions; domain rules, invariants and boundaries. Length: about 10–15 lines per source, plus at most one short cross-source table. Mark your own judgements [I]. For each source, also give **your depth judgement**: full, or skim. Under Rulebook v1.7 §3, skim only a purely operational source: a diagram, a log, a listing, a form. The extraction list of Rulebook v1.7 §2 step 1a is the reference for what a source's knowledge includes; the length limit stays. Hand back and stop.

| S-ID | Path (repository-relative) | Lines |
|---|---|---|
| S0724 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-114050_ganapati-atharvashirsha-reading.md` | 1,211 |
| S0725 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-114101_lord-lens-infinite-knowledge-space-and-knowledge-as-element.md` | 483 |
| S0726 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-114249_lord-lens-infinite-knowledge-space-revised-and-deepened.md` | 462 |
| S0727 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-114611_research-synthesis-universe-according-to-the-vedas-lord-and-zero-lens.md` | 411 |
| S0728 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-114948_ganapati-atharvashirsha-synthesis-review.md` | 869 |
| S0729 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-115757_research-synthesis-24-undefined-questions-path-forward.md` | 706 |
| S0730 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-115711_what-exactly-is-the-ideal-state.md` | 1,214 |

All are on `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`.

## Rules for the inventory (the Principal)
- Keep what a source says, what it reports, and your own judgements ([I]) apart.
- A finding is not resolved because code or tests pass.

## Access (binding)
- **Allowed:** `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/RULEBOOK-v1.7.md`, this brief, and the sources above. **Nothing else**: not the book, the register, the map, the review folders, or any other corpus file, including files the sources cite, and not the web addresses a source lists. The inventory is blind.
- **A file you may not open, you may not search either** (no grep, listing or pattern over it). This applies to every path not listed as allowed.
- **No git history:** do not run `git log`, `git show`, `git diff`, `git blame` or any other command that reads earlier versions of a file or lists a commit's files. Read each allowed file as it is on disk.
- **No globs (the Principal, 2026-11-03):** every search, listing, read or copy names its files one by one, by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders.
- **The allowed list (the Principal, 2026-11-03)** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.
- **Copy list (the Principal, 2026-11-02):** you may copy to your scratch directory only the sources listed above, each by its own path. No directory copy (no `cp -r`, `rsync` or glob). Copy nothing else.
- **Rulebook (the Principal, 2026-12-04):** `03-methodology/RULEBOOK-v1.7.md` is in force from its activation and may be read.
- **Never open** S0155, S0156, S0157, S0161, S0170 or S0174, and do not rely on anything a source says about them; mark such items "(access)". Never `.env*`, `_batch_input*`, sealed, hold-out or quarantine files, or `docs/knowledgeos/chronological-read/*`. No searches or listings of `docs/knowledgeos/`, except a targeted check of the seven source paths above against the allowed list (one fixed-string grep per path).
- If a file is refused or not allowed, do not inspect it another way. Record it and continue.
- If you write a scratch file, name it `c201-w1-<name>.txt`.
- No corpus text to any outside service. Edit nothing. Do not reproduce any private person's name. **The outside-authors rule:** persons named as people in prose are referred to by role; eponymous technical terms and bibliographic citations stay unchanged; paths and filenames are quoted unchanged.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Duty from the Principal's decision of 2026-12-04T18:03:40Z (added by the Professor at the GE's direction)
The Principal accepted a git-history deviation by the author of this window (three `git log` calls, recorded in the window's records) on one condition: "the reviewer confirms §8.195 relies on nothing from git." You carry that duty. This step is blind, so you may not open §8.195 now. **In this step:** note in your hand-back that you received the duty. Like the rule above, it bars you from using git history yourself. **In step 2,** where §8.195 is open to you, confirm with evidence that §8.195 relies on nothing from git: no commit subject, commit time, file history or earlier version supports any claim, reference or quotation in it. Cite the lines you checked. This does not loosen any access rule above.

## Hand-back
Begin "C201 W1 STEP 1: BLIND INVENTORY". A file may hold more than one reply; say where each begins. Per source: the ranked, numbered items with line numbers; [I] for your own judgements. Then at most one short cross-source table, and a lineage note. End with every file you opened, and the commands you ran.
