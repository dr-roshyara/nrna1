# C161, the window commission: step 1 (blind inventory), commission W2 of two

*2026-12-01. Window reviewer W (Opus). Rulebook v1.4. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (transition review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md` (where it differs from the Principal's decision record, the record wins). W = `docs/knowledgeos/knowlegeos_manual_theory_20261018/`.*

Write the blind inventory (REVIEWER-INSTRUCTIONS "Step 1") of the sources below, in index order, each read whole to its last line (read long files in consecutive parts; some files have no final newline). For each source, also give **your depth judgement**: full, or skim. Under v1.4 §3, skim only a purely operational source: a diagram, a log, a listing. Hand back and stop.

| S-ID | Path (repository-relative) | Lines |
|---|---|---|
| S0592 | `docs/knowledgeos/reviews/kernel/session2/S2-F006-knowledge-boundaries-unclear-is-the-buried-headline.md` | 49 |
| S0593 | `docs/knowledgeos/reviews/kernel/session1/S1-F003-kernel-member-candidates-diverge.md` | 133 |
| S0594 | `docs/knowledgeos/reviews/kernel/session1/S1-F004-no-established-kernel-category-determinism-challenged.md` | 124 |
| S0595 | `docs/knowledgeos/reviews/kernel/session2/S2-F001-evidence-class-inflation-report-is-not-persistence.md` | 71 |
| S0596 | `docs/knowledgeos/reviews/kernel/session2/S2-F007-ab-divergence-may-be-an-ill-typed-comparison.md` | 72 |

All are on `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`.

## Rules for the inventory (the Principal)
- Keep what a source says, what it reports, and your own judgements ([I]) apart.
- A finding is not resolved because code or tests pass.

## Access (binding)
- **Allowed:** `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`, this brief, and the sources above. **Nothing else**: not the book, the register, the map, the review folders, or any other corpus file, including files the sources cite, and not the web addresses a source lists. The inventory is blind.
- **A file you may not open, you may not search either** (no grep, listing or pattern over it). This applies to every path not listed as allowed.
- **No git history:** do not run `git log`, `git show`, `git diff`, `git blame` or any other command that reads earlier versions of a file or lists a commit's files. Read each allowed file as it is on disk.
- **No globs (the Principal, 2026-11-03):** every search, listing, read or copy names its files one by one, by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders.
- **The allowed list (the Principal, 2026-11-03)** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.
- **Copy list (the Principal, 2026-11-02):** you may copy to your scratch directory only the sources listed above, each by its own path. No directory copy (no `cp -r`, `rsync` or glob). Copy nothing else.
- **Working instructions in force (the Principal, 2026-11-03):** `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md` is the index of the working instructions in force under Rulebook v1.4; it may be read. Where it differs from the Principal's decision record, the record wins.
- **Never open** S0155, S0156, S0157, S0161, S0170 or S0174, and do not rely on anything a source says about them; mark such items "(access)". Never `.env*`, `_batch_input*`, sealed, hold-out or quarantine files, or `docs/knowledgeos/chronological-read/*`. No searches or listings of `docs/knowledgeos/`, except a targeted check of the five source paths above against the allowed list.
- If a file is refused or not allowed, do not inspect it another way. Record it and continue.
- If you write a scratch file, name it `c161-w2-<name>.txt`.
- No corpus text to any outside service. Edit nothing. Do not reproduce any private person's name. **The outside-authors rule:** persons named as people in prose are referred to by role; eponymous technical terms and bibliographic citations stay unchanged; paths and filenames are quoted unchanged.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Hand-back
Begin "C161 W2 STEP 1: BLIND INVENTORY". A file may hold more than one reply; say where each begins. Per source: numbered items with line numbers; distinctions, rules, claims, contradictions, changes over time, open questions; [I] for your own judgements. Then a cross-source table and a lineage note. End with every file you opened, and the commands you ran.

## Split (W3; Rulebook v1.4 §3)
This window holds ten short review findings in index order; the review is split into two commissions. This is commission W2. The other half (S0587–S0591) is a separate commission: do not open those files. The findings cite each other and earlier corpus documents by path; open none of them.
