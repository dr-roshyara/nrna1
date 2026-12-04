"""Generate a window's reviewer briefs and copy list from the current window (the Principal, 2026-11-30:
"derive window-specific numbers from the current window"). Read-only except the files it writes.

Every window-specific value is derived, never carried over from an earlier brief:
  * window number and folder        from --window and --sources (folder C<n>-<first>-<last>);
  * source paths                    from CORPUS-ALLOWED.tsv (source_id -> path);
  * line counts                     by counting lines on disk (wc -l semantics, plus a final line without newline);
  * scratch-file prefix             c<n>-w;
  * section file, its number        from --section (chapter_NN/NN.MMM-*.md, exactly one match);
  * claim range and subsections     from the section's "**Cn." claim headings and "## NN.MMM.k" headings;
  * the homes each claim cites      from the claim's own text (§ references, CON-, T-, F-, D- ids);
  * the previous window             the highest-numbered review folder C<m>-… with m < n; step 2 is refused while it
                                    has no committed SETTLEMENT.md (W9, Rulebook v1.7 §3: the next brief only after
                                    the current window settles; settled means committed);
  * the changed theory (§2 step 9)  every SETTLEMENT.md, of an earlier window or of a consolidation, whose adding commit
                                    (git) is later than the previous step-2 brief (STAGE-EVENTS.tsv) or this window's
                                    first draft event, whichever is earlier (decision record 2026-12-03T17:56:42Z);
                                    the W9 recheck is asked for when a listed settlement was committed after the draft;
                                    if the records give no such time, the latest committed settlement; for a window
                                    briefed again after it settled, nothing committed after its own settlement counts;
  * the gate position               from `close_source.py --position` (read-only);
  * the copy list                   every top-level file of each chapter_* folder (never review/), the map files,
                                    THEMES.md, the allowed list, and tmp/tools/ files except run outputs, built from
                                    the current book at each run (never copied from an earlier window).

The briefs follow Rulebook v1.7 (`03-methodology/RULEBOOK-v1.7.md`) and the synchronised REVIEWER-INSTRUCTIONS.md
(S1–S11; decision record 2026-12-03T11:33:15Z, changes W-1 to W-3): the extraction list of §2 step 1a, unhomed entries
(§2 step 1b), changed theory in full (§2 step 9; a listing, not the verification, which is the settlement verifier's,
§6.5), Part B with the hand review of summary lines and the checklist with perspective claims (§6.4), found under and
the §10 class per finding (first fixed for v1.5 on 2026-12-02 on the Principal's direction; `test_window_briefs.py` reads these requirements from the rulebook).

Usage:
  window_briefs.py --window C157 --sources S0571,S0572 --section 08.151 [--step 1|2|all] [--reviewer W1]
                   [--extra-questions FILE] [--out-dir DIR] [--review-dir DIR]
--step 1 writes BRIEF-<reviewer>-STEP1.md only (step 1 does not need the section); --step 2 or all needs the section.
--reviewer: W (default; files BRIEF-W-STEP1.md, STEP1-INVENTORY.md, SHA256-STEP1.txt) or W1, W2, … (files
  BRIEF-W1-STEP1.md, STEP1-INVENTORY-W1.md, SHA256-STEP1-W1.txt), as the window's reviewers are named.
--extra-questions: a hand-written file whose lines are appended to step 2's questions, marked as hand-written.
--out-dir defaults to 06-theory/manuscript/review/<folder>/ (created if missing).
--review-dir: where the window folders are read (default 06-theory/manuscript/review/; for tests).
Prints, for each written file, its path and the derived values, so a reader can check them."""
import argparse, datetime, pathlib, re, subprocess, sys
sys.path.insert(0, str(pathlib.Path(__file__).resolve().parent))   # python3 -I does not add the script's folder
import allowed_order

W = pathlib.Path(__file__).resolve().parents[2]          # the lane root
REPO = W.parents[2]                                       # the repository root
WREL = W.relative_to(REPO).as_posix()
ALLOWED = REPO / 'docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv'
MS = W / '06-theory/manuscript'
REVIEW = MS / 'review'
NEVER_STEP1 = 'S0155, S0156, S0157, S0161, S0170 or S0174'
NEVER_STEP2 = 'S0155, S0156, S0157, S0161, S0170, S0174, S0233, S0249, S2444'
NUMWORD = {1: 'one', 2: 'two', 3: 'three', 4: 'four', 5: 'five', 6: 'six', 7: 'seven', 8: 'eight', 9: 'nine', 10: 'ten'}


def die(msg):
    sys.exit(f'window_briefs.py: {msg}')


def allowed_paths():
    out = {}
    for line in ALLOWED.read_text().splitlines()[1:]:
        f = line.split('\t')
        if len(f) >= 3:
            out[f[1]] = f[2]
    return out


def count_lines(p):
    data = p.read_bytes()
    n = data.count(b'\n')
    return n + (1 if data and not data.endswith(b'\n') else 0)


def section_file(sec):
    m = re.fullmatch(r'(\d\d)\.(\d+)', sec)
    if not m:
        die(f'--section must look like 08.151, not {sec!r}')
    hits = sorted((MS / f'chapter_{m.group(1)}').glob(f'{sec}-*.md'))
    if len(hits) != 1:
        die(f'--section {sec}: expected one file, found {len(hits)}')
    return hits[0]


HOME = re.compile(r'§\d+\.\d+(?:\.\d+)?(?:\s*\([ivx]+\))?(?:\s+(?:C\d+(?:[–-]C?\d+)?|Th\d+|L\d+(?:[–-]\d+)?|[QR]\d+))?'
                  r'|CON-\d{4}|\bT\d+-\d+\b|\bF\d+a?\b|\bD-\d+\b|\bTh\d+\b')


def claims(text):
    """[(label, heading text, homes in order of first mention)] for each **Cn. claim."""
    out, cur = [], None
    for line in text.splitlines():
        m = re.match(r'\*\*(C\d+)\.\s*(.*)', line)
        if m:
            cur = [m.group(1), m.group(2), []]
            out.append(cur)
            continue
        if line.startswith('## '):
            cur = None
        if cur is not None:
            for h in HOME.findall(line):
                h = re.sub(r'\s+', ' ', h).strip()
                if h not in cur[2]:
                    cur[2].append(h)
    return out


def windows_before(n, review):
    """[(m, folder)] of every window folder C<m>-… with m < n, in window order."""
    out = []
    for d in review.iterdir():
        m = re.fullmatch(r'C(\d+)-S\d{4}(?:-S\d{4})?', d.name)
        if m and d.is_dir() and int(m.group(1)) < n:
            out.append((int(m.group(1)), d))
    return sorted(out)


def previous_window(n, review):
    ws = windows_before(n, review)
    return ws[-1] if ws else None


def stage_times(folder, stage):
    """UTC stamps of a window's STAGE-EVENTS.tsv rows of one stage ('draft', 'settle'), in file order."""
    f = folder / 'STAGE-EVENTS.tsv'
    if not f.is_file():
        return []
    out = []
    for line in f.read_text().splitlines()[1:]:
        p = line.split('\t')
        if len(p) >= 3 and p[0] == stage and re.fullmatch(r'\d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ', p[-1].strip()):
            out.append(p[-1].strip())
    return out


def settled_at(folder):
    """UTC time of the commit that added folder/SETTLEMENT.md (a settlement is settled when committed, not when the file
    appears on disk); None if it is not committed or the folder is outside the repository."""
    if not (folder / 'SETTLEMENT.md').is_file():
        return None
    return _settlement_commits(folder.resolve().parent).get(folder.name)


_COMMITS = {}


def _settlement_commits(review):
    """{folder name: earliest UTC time of a commit adding <folder>/SETTLEMENT.md} for one review folder, from one git
    query (cached); empty if the folder is outside a repository."""
    if review not in _COMMITS:
        r = subprocess.run(['git', '-C', str(review), 'log', '--diff-filter=A', '--format=@%cI', '--relative',
                            '--name-only', '--', '*/SETTLEMENT.md'], capture_output=True, text=True)
        out, t = {}, None
        for line in (r.stdout.splitlines() if r.returncode == 0 else []):
            line = line.strip()
            if line.startswith('@'):
                t = datetime.datetime.fromisoformat(line[1:]).astimezone(datetime.timezone.utc)
            elif line.count('/') == 1 and line.endswith('/SETTLEMENT.md') and t:
                k = line.split('/')[0]
                out[k] = min(out.get(k, t), t)
        _COMMITS[review] = {k: v.strftime('%Y-%m-%dT%H:%M:%SZ') for k, v in out.items()}
    return _COMMITS[review]


def settlements_before(n, review):
    """[(label, dir, utc)] of every committed settlement of an earlier window (C<m>-…, m < n) or of a consolidation
    (CONSOLIDATION-…), in commit order."""
    out = [(f'C{m}', d, settled_at(d)) for m, d in windows_before(n, review)]
    for d in review.iterdir():
        c = re.fullmatch(r'CONSOLIDATION-(S\d{4})-(S\d{4})', d.name)
        if c and d.is_dir():
            out.append((f'consolidation {c.group(1)}–{c.group(2)}', d, settled_at(d)))
    return sorted((x for x in out if x[2]), key=lambda x: x[2])


def previous_brief_time(n, review):
    """UTC time of the latest step-2 brief written for an earlier window (STAGE-EVENTS.tsv rows of stage step2 or
    brief2 whose event says the brief was written), or None."""
    best = None
    for _, d in windows_before(n, review):
        f = d / 'STAGE-EVENTS.tsv'
        if not f.is_file():
            continue
        for line in f.read_text().splitlines()[1:]:
            p = line.split('\t')
            t = p[-1].strip() if p else ''
            if (len(p) >= 3 and p[0] in ('step2', 'brief2') and re.search(r'brief.*written', p[1])
                    and re.fullmatch(r'\d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ', t)):
                best = max(best or t, t)
    return best


def changed_settlements(n, review, folder):
    """The settlements of §2 step 9 (decision record 2026-12-03T17:56:42Z): every settlement, window or consolidation,
    committed since the previous step-2 brief, and every one committed after this window's first draft (W9 overlap).
    If the records give neither time, or nothing was committed since, the latest committed settlement.
    [(label, dir, utc)], in commit order."""
    drafts = stage_times(review / folder, 'draft')
    marks = [t for t in (previous_brief_time(n, review), drafts[0] if drafts else None) if t]
    settled = settlements_before(n, review)
    own = settled_at(review / folder)          # a window briefed again after it settled: nothing committed after it counts
    if own:
        settled = [x for x in settled if x[2] < own]
    if marks:
        since = [x for x in settled if x[2] > min(marks)]
        if since:
            return since
    return settled[-1:]


def gate_line():
    try:
        r = subprocess.run([sys.executable, '-I', str(W / 'tmp/tools/close_source.py'), '--position'],
                           cwd=W, capture_output=True, text=True, timeout=60)
        lines = [l.replace('consolidation gate: ', '') for l in r.stdout.splitlines() if l.startswith('consolidation gate:')]
        return lines[0].strip() if lines else (r.stdout.strip().splitlines() or ['(no position output)'])[-1]
    except Exception as e:                                 # the brief still states that the value is missing
        return f'(close_source.py --position failed: {e})'


def copy_list(sources_paths):
    rel = lambda p: p.relative_to(REPO).as_posix()
    out = [f'{WREL}/06-theory/CONCEPT-REGISTER.tsv', f'{WREL}/06-theory/THEORY-MAP.md',
           f'{WREL}/06-theory/manuscript/BOOK-OUTLINE.md', f'{WREL}/06-theory/RESEARCH-PURPOSE.md']
    for t in sorted((W / 'tmp/tools').iterdir()):
        if t.is_file() and t.suffix in ('.py', '.tsv', '.txt') and '-run-' not in t.name:
            out.append(rel(t))
    for ch in sorted(MS.glob('chapter_*')):
        out += [rel(f) for f in sorted(ch.iterdir()) if f.is_file()]
    out += [f'{WREL}/06-theory/manuscript/SUMMARIES/THEMES.md', rel(ALLOWED)]
    return out                                             # sources are read in place, not copied


STEP1 = """# {win}, the window commission{rvt}: step 1 (blind inventory)

*{date} (UTC). Window reviewer W (Opus). Rulebook v1.7 (`03-methodology/RULEBOOK-v1.7.md`, in force from its activation; the earlier rulebooks and the working-instructions index are history). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (transition review; synchronised with v1.7, S1–S11). Where either differs from the Principal's decision record, the record wins. W = `{wrel}/`.*

Write the blind inventory (REVIEWER-INSTRUCTIONS "Step 1") of the sources below, in index order, each read whole to its last line, each from its own file (read long files in consecutive parts; some files have no final newline). For each source, write a **ranked** list of its theory, most important first, one line each, with its line reference: concepts and definitions; claims and results; distinctions; assumptions; logical and mathematical relations; exceptions and counterexamples; contradictions with other sources; changes over time; open questions; domain rules, invariants and boundaries. Length: about 10–15 lines per source, plus at most one short cross-source table. Mark your own judgements [I]. For each source, also give **your depth judgement**: full, or skim. Under Rulebook v1.7 §3, skim only a purely operational source: a diagram, a log, a listing, a form. The extraction list of Rulebook v1.7 §2 step 1a is the reference for what a source's knowledge includes; the length limit stays. Hand back and stop.

| S-ID | Path (repository-relative) | Lines |
|---|---|---|
{rows}

All are on `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`.

## Rules for the inventory (the Principal)
- Keep what a source says, what it reports, and your own judgements ([I]) apart.
- A finding is not resolved because code or tests pass.

## Access (binding)
- **Allowed:** `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/RULEBOOK-v1.7.md`, this brief, and the sources above. **Nothing else**: not the book, the register, the map, the review folders, or any other corpus file, including files the sources cite, and not the web addresses a source lists. The inventory is blind.
- **A file you may not open, you may not search either** (no grep, listing or pattern over it). This applies to every path not listed as allowed.
- **No git history:** do not run `git log`, `git show`, `git diff`, `git blame` or any other command that reads earlier versions of a file or lists a commit's files. Read each allowed file as it is on disk.
- **No globs (the Principal, 2026-11-03):** every search, listing, read or copy names its files one by one, by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders.
- **The allowed list (the Principal, 2026-11-03)** is `{allowed}`. Locate sources only through it.
- **Copy list (the Principal, 2026-11-02):** you may copy to your scratch directory only the sources listed above, each by its own path. No directory copy (no `cp -r`, `rsync` or glob). Copy nothing else.
- **Rulebook (the Principal, 2026-12-04):** `03-methodology/RULEBOOK-v1.7.md` is in force from its activation and may be read.
- **Never open** {never1}, and do not rely on anything a source says about them; mark such items "(access)". Never `.env*`, `_batch_input*`, sealed, hold-out or quarantine files, or `docs/knowledgeos/chronological-read/*`. No searches or listings of `docs/knowledgeos/`, except a targeted check of the {nword} source path{plural} above against the allowed list (one fixed-string grep per path).
- If a file is refused or not allowed, do not inspect it another way. Record it and continue.
- If you write a scratch file, name it `{scr}-<name>.txt`.
- No corpus text to any outside service. Edit nothing. Do not reproduce any private person's name. **The outside-authors rule:** persons named as people in prose are referred to by role; eponymous technical terms and bibliographic citations stay unchanged; paths and filenames are quoted unchanged.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Hand-back
Begin "{win}{rvs} STEP 1: BLIND INVENTORY". A file may hold more than one reply; say where each begins. Per source: the ranked, numbered items with line numbers; [I] for your own judgements. Then at most one short cross-source table, and a lineage note. End with every file you opened, and the commands you ran.
"""

STEP2 = """# {win}, the window commission{rvt}: step 2 (review)

*{date} (UTC). Window reviewer W (Opus), the same reviewer as step 1, after your step-1 inventory was saved with its sha256 (`{shafile}`). Rulebook v1.7 (`03-methodology/RULEBOOK-v1.7.md`, in force); `03-methodology/REVIEWER-INSTRUCTIONS.md` (transition review; synchronised with v1.7, S1–S11). Where either differs from the Principal's decision record, the record wins. Re-read your saved inventory first (`{invfile}` in this folder). Generated by `tmp/tools/window_briefs.py` after the previous window settled (W9); the copy list in this folder was built from the current book.*

## The object
- `06-theory/manuscript/{secrel}` ({status}) and its rows in `chapter_{ch}/{ch}.00-index.md`, `chapter_{ch}/{ch}.99-change-log.md` (where it has one yet) and `THEORY-MAP.md` (window {win}; gate at generation: {gate}).
- **The window form under Rulebook v1.7:** reconstruction first ({sec}.2, per source, closing with Across; §2 step 1a, whose extraction list is the reference), then mapping; unhomed contributions recorded in the reconstruction and in Ch. {chn}'s `TODO.md` (§2 step 1b); administration in `WINDOW-NOTES.md` (§4); checks in one generated `CHECK-REPORT.md` (§2 step 8: R1, R2, quote check, mechanical checks, qualifier check Part A, the line check L (`line_ref_check.py`, V17-10) and the copies check CC (`claim_copies_check.py`, V17-08, advisory; Part B stays authoritative), each separate); stage boundaries in `STAGE-EVENTS.tsv`, including the draft event before step 1 (§3).
- `W10-DEPENDENCY.md` (made before the window), `WINDOW-NOTES.md`, `CHECK-REPORT.md` and `STAGE-EVENTS.tsv` in this folder. Check every claim they make against the text. Check the W10 record: does any item it lists as independent in fact constrain the draft, and is any open question or fork the draft reaches missing from it?
- **Changed theory since the draft (Rulebook v1.7 §2 step 9), in full:** {changed}
- Quotations are in the house form (quotation with a line reference in parentheses) or the Rulebook's anchor form `"…" [Snnnn Lx]`; check each against the single source file it cites.

## The role classification (W8; applied since C112)
Each claim carries one role: **core theory** (removal: deleting it would take a premise from, or change, a settled result), **application** (object: true only of one named product, estate component or design candidate), **supporting device** (replacement: it could be dropped or swapped with no core claim changing; a lens, viewpoint, notation or example), **record of the estate** (fidelity: true just when it reports the estate correctly). Criteria in that order; a claim with parts of different roles is split. Supporting devices and records of the estate that map to an existing settled result are one line each, with their home (§8.140.4). Research plans are records (§8.128.3; C138 W-17). **A wrong role tag counts as a finding.**

## Questions
1. The REVIEWER-INSTRUCTIONS checks for a transition review: each claim and each one-line item against the cited source and book lines; labels; homes (does each home say what is claimed for it, in its own words?); the quote check; R3 for any correction. **R2:** judge every candidate R2 lists for §{sec}, one by one. **Validity** (REVIEWER-INSTRUCTIONS "Step 3"): attack every new or changed concept, definition and derived result. **The challenge records** (Rulebook v1.7 §2 step 2: counterexample, boundary, rival, falsifier): judge each as adequate or inadequate with the reason (refutation adequacy; for a derivation, with a proof-step table, or "not assessed"). **A reference to a claim that does not exist** is checked against your inventory and the sources before it is treated as an index error: content missing, or pointer stale?
2. Completeness against your inventory (REVIEWER-INSTRUCTIONS "Step 2"): mark each inventory point **COVERED**, **MISSING**, **DISTORTED**, **CONTRADICTED**, **OPEN** or **JUSTIFIABLY EXCLUDED**; what did §{sec} leave out, and is any omission a loss of theory? Classify every finding as theory defect, theory omission or source defect; name any new topic or fork the theory map lacks. Check each restatement call against your inventory (Rulebook v1.7 §2 step 3a, item 5): an item your inventory shows as different, recorded as a restatement, is a finding. Is {sec}.2's reconstruction faithful to each source on its own terms, free of book homes, and does it record the sources' own tensions and close with Across? Is every unhomed contribution recorded (§2 step 1b)?
3. **Role tags:** is each role right by the criteria (rule (A)), one tag per object?
{claimqs}
{nq}. Lineage, standing and administration: is each statement of lineage within its evidence (the book's form "not shown independent; a presumption of shared lineage" unless more is shown)? Is an adviser's reply given the standing of an argument, never of an act (THEORY-MAP L7; §1.6)? WINDOW-NOTES.md's facts, including the gate and the read; project-rule influence (D-T1; K10). Whether anything depends on, or contradicts, an open question the draft names.
{nqb}. **Qualifier check, Part B (Rulebook v1.7 §6.4).** For every claim of §{sec} whose header carries a restrictive qualifier, quote every body sentence that states an agreement, an existence, a decision or a scope, and mark each *inside the qualifier* or *outside*; "outside" is a finding. Check the index row and theory-map line of the section by hand **before** reading the Part A flags (CHECK-REPORT.md, section QC); then dispose of each flag (confirmed or false alarm, with the reason) and record which hand-found drops the tool also found. Part B also covers, by hand, the **chapter-summary and block-summary lines** that restate a qualified claim of §{sec}; your judgement is authoritative and the tool's flags advisory. Record the lines you checked. Put the table in your report, claim by claim.
{nqc}. **The checklist of recurring defects (Rulebook v1.7 §6.4):** an existing settled home missed or its qualification dropped; **home misapplied or source narrowed** (§2 step 3); lineage stated beyond its evidence; an extraction item of §2 step 1a missing from the reconstruction; an unhomed contribution (§2 step 1b) not recorded in Ch. {chn}'s `TODO.md`; **a perspective claim**: a result described as "verified" or "proved" by the Professor's own perspective or checks, rather than offered as a claim for review, is a finding. Give each finding also its **class** by the Rulebook §10 class codes (missed home, home misapplied or source narrowed, dropped qualifier, overstated lineage, other), and its **found under** (the duty or check under which you found it).
{extra}
## Access (binding)
- **Allowed:** this brief, your saved inventory, `W10-DEPENDENCY.md`, `WINDOW-NOTES.md`, `CHECK-REPORT.md`, `STAGE-EVENTS.tsv`; `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/RULEBOOK-v1.7.md`; the settlement files named under "Changed theory" ({setlist}); `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (the role criteria, approved as W8); the working book (the top-level files in `06-theory/manuscript/chapter_*/`, never a `review/` subfolder); `06-theory/manuscript/SUMMARIES/THEMES.md`; `06-theory/CONCEPT-REGISTER.tsv`, `06-theory/THEORY-MAP.md`, `06-theory/manuscript/BOOK-OUTLINE.md`, `06-theory/RESEARCH-PURPOSE.md`; W's tools (`tmp/tools/`, run on a scratch copy only); the window sources {srclist}, each read whole from its own file; and, at the lines §{sec} or a named settlement row cites, the earlier sources they name, each located through the allowed list.
- **No git history:** do not run `git log`, `git show`, `git diff`, `git blame` or any other command that reads earlier versions of a file or lists a commit's files. Read each allowed file as it is on disk.
- **No globs (the Principal, 2026-11-03):** every search, listing, read or copy names its files one by one, by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders.
- **The allowed list (the Principal, 2026-11-03)** is `{allowed}`. Locate sources only through it.
- **A file you may not open, you may not search either.** Restrict every search to the files above; do not search `06-theory/manuscript/` recursively (it holds review folders).
- **Copy list (the Principal, 2026-11-02):** to run a tool on a scratch copy, copy only the files in `COPY-LIST-STEP2.txt` in this folder, each by its own path (for example `while read f; do mkdir -p "$SCR/$(dirname "$f")"; cp "$f" "$SCR/$f"; done < {wrel}/06-theory/manuscript/review/{folder}/COPY-LIST-STEP2.txt`, run from the repository root). No directory copy: no `cp -r`, `rsync`, or glob of `06-theory/` or `manuscript/`. Copy nothing else; if a tool needs a file not on the list, do not run it, and record that. **Run `undefined_terms.py` only with `--no-corpus`; it has no `--help` flag, so do not probe it.**
- **Never:** any other review folder or file in one (except the role proposal and the settlements named above); `00-access/`; `02-FILES.jsonl`; any other file under `03-methodology/`; {never2}; `docs/knowledge_tranfer/*`; `.env*`, `_batch_input*`, sealed, hold-out or quarantine files, `docs/knowledgeos/chronological-read/*`; the web addresses a source lists; application code. If a file is refused or not allowed, record it and continue.
- Scratch files: `{scr}-*.txt`, in your scratch directory. Edit nothing. No corpus text to any outside service. Do not reproduce any private person's name; the outside-authors rule (persons by role; eponymous terms and bibliographic citations unchanged; paths unchanged).

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Report
Begin "{win}{rvs} REVIEW REPORT". In the six parts of REVIEWER-INSTRUCTIONS "Report": **Assessment** (3 lines); **Findings table**; **Concept verdicts**; **Coverage**; **Next steps for the theory**; **Limits**; at most about 1,200 words before the appendix. Findings table ({rvid}-nn · severity (critical / high / normal) · found under · class (Rulebook §10 class codes) · type (theory defect / theory omission / source defect) · R/N · claim · evidence · correction · R3 lines), where R/N marks whether the finding concerns a restatement item (R) or new theory (N); give the R and N counts after the table, and the count of role-tag findings. Concept verdicts: VALIDATED, INVALID or PROVISIONAL, with a one-line reason and scope, for each new or changed concept; and a verdict per claim ({crange}; §{sec}.3 by source). Deliver the report once, through the hand-back. End with every file opened and every command and search run.
"""


def main():
    ap = argparse.ArgumentParser(add_help=True)
    ap.add_argument('--window', required=True)
    ap.add_argument('--sources', required=True)
    ap.add_argument('--section')
    ap.add_argument('--step', default='all', choices=['1', '2', 'all'])
    ap.add_argument('--extra-questions')
    ap.add_argument('--out-dir')
    ap.add_argument('--review-dir')
    ap.add_argument('--reviewer', default='W')
    ap.add_argument('--date', default=datetime.datetime.now(datetime.timezone.utc).strftime('%Y-%m-%d'))
    a = ap.parse_args()
    if not re.fullmatch(r'W\d*', a.reviewer):
        die('--reviewer must be W, W1, W2, …')
    review = pathlib.Path(a.review_dir) if a.review_dir else REVIEW
    rvid = a.reviewer                                      # file and finding-ID stem: W or W1, W2, …
    sfx = '' if rvid == 'W' else f'-{rvid}'                # STEP1-INVENTORY{sfx}.md, SHA256-STEP1{sfx}.txt
    rvt = '' if rvid == 'W' else f' {rvid}'                # title: "the window commission W1"
    rvs = rvt                                              # headers: "C168 W1 STEP 1", "C168 W1 REVIEW REPORT"

    m = re.fullmatch(r'C(\d+)', a.window)
    if not m:
        die('--window must look like C157')
    n = int(m.group(1))
    win = f'C{n}'
    sids = [s.strip() for s in a.sources.split(',') if s.strip()]
    paths = allowed_paths()
    excluded = allowed_order.load_excluded(W / 'EXCLUDED-CORPUS.tsv')   # the Principal, 2026-12-02
    excl = [s for s in sids if s in paths and paths[s] in excluded]
    if excl:
        die(f'EXCLUDED by the Principal (EXCLUDED-CORPUS.tsv): {", ".join(excl)}')
    missing = [s for s in sids if s not in paths]
    if missing:
        die(f'not on the allowed list: {", ".join(missing)}')
    folder = f'{win}-{sids[0]}' + (f'-{sids[-1]}' if len(sids) > 1 else '')
    out = pathlib.Path(a.out_dir) if a.out_dir else REVIEW / folder
    out.mkdir(parents=True, exist_ok=True)
    scr = f'c{n}-{rvid.lower()}'
    allowed_abs = str(ALLOWED)
    derived = {'window': win, 'folder': folder, 'scratch prefix': scr}

    if a.step in ('1', 'all'):
        rows = []
        for s in sids:
            p = REPO / paths[s]
            if not p.is_file():
                die(f'{s}: {paths[s]} not on disk')
            rows.append(f'| {s} | `{paths[s]}` | {count_lines(p):,} |')
        k = len(sids)
        txt = STEP1.format(win=win, date=a.date, wrel=WREL, rows='\n'.join(rows), allowed=allowed_abs,
                           never1=NEVER_STEP1, nword=NUMWORD.get(k, str(k)), plural='' if k == 1 else 's', scr=scr,
                           rvt=rvt, rvs=rvs)
        (out / f'BRIEF-{rvid}-STEP1.md').write_text(txt)
        print(f'wrote {out / f"BRIEF-{rvid}-STEP1.md"}')
        for r in rows:
            print('  ', r)

    if a.step in ('2', 'all'):
        if not a.section:
            die('--section is required for step 2')
        sf = section_file(a.section)
        ch = a.section[:2]
        text = sf.read_text()
        cl = claims(text)
        if not cl:
            die(f'{sf.name}: no "**Cn." claim headings found')
        crange = cl[0][0] if len(cl) == 1 else f'{cl[0][0]}–{cl[-1][0]}'
        status = re.search(r'Status:\s*\*\*(\w+)\*\*', text)
        status = status.group(1) if status else 'status not stated'
        sec = a.section.lstrip('0')
        prev = previous_window(n, review)
        if prev and not settled_at(prev[1]):
            die(f'W9 (Rulebook v1.7 §3): C{prev[0]} is in review (no committed SETTLEMENT.md); the next step-2 brief '
                f'is written only after it settles')
        sets = changed_settlements(n, review, folder)
        setpaths = [f'`06-theory/manuscript/review/{d.name}/SETTLEMENT.md`' for _, d, _ in sets]
        drafts = stage_times(review / folder, 'draft')
        if sets:
            secs = []
            for lb, d, _ in sets:
                mm = re.search(r'§(\d+\.\d+)', (d / 'SETTLEMENT.md').read_text())
                secs.append(f'§{mm.group(1)} ({lb})' if mm else lb)
            label = 'settlement' if len(sets) == 1 else 'settlements'
            changed = (f'the {label} of {", ".join(lb for lb, _, _ in sets)}: {", ".join(setpaths)} (those files '
                       f'only; {", ".join(secs)} as settled are in the working book). Read each in full.')
            if (len(sets) > 1 or (prev and sets[-1][0] != f'C{prev[0]}')
                    or (drafts and any(t > drafts[0] for _, _, t in sets))):
                changed += (f' §{sec} was drafted before these settled (W9): check whether each citation of the sections '
                            f'they settled still holds against the settled text, and whether any settled change bears on '
                            f'§{sec}\'s verdicts.')
        else:
            changed = 'no earlier settlement found.'
        claimqs, q = [], 4
        for lab, head, homes in cl:
            hs = '; '.join(homes) if homes else 'no home cited'
            claimqs.append(f'{q}. {lab}: each mapping against the home it cites ({hs}).')
            q += 1
        extra = ''
        if a.extra_questions:
            lines = [l for l in pathlib.Path(a.extra_questions).read_text().splitlines() if l.strip()]
            extra = ''.join(f'{q + 3 + i}. *(hand-written)* {l}\n' for i, l in enumerate(lines))
        srcs = ', '.join(sids[:-1]) + (' and ' if len(sids) > 1 else '') + sids[-1]
        txt = STEP2.format(win=win, date=a.date, secrel=sf.relative_to(MS).as_posix(), status=status, ch=ch,
                           chn=str(int(ch)), gate=gate_line(), sec=sec, changed=changed,
                           setlist=', '.join(setpaths) if setpaths else 'none',
                           claimqs='\n'.join(claimqs), nq=q, nqb=q + 1, nqc=q + 2, extra=extra, srclist=srcs,
                           allowed=allowed_abs, wrel=WREL, folder=folder, never2=NEVER_STEP2, scr=scr, crange=crange,
                           rvt=rvt, rvs=rvs, rvid=rvid, shafile=f'SHA256-STEP1{sfx}.txt',
                           invfile=f'STEP1-INVENTORY{sfx}.md')
        (out / f'BRIEF-{rvid}-STEP2.md').write_text(txt)
        cl_paths = copy_list([paths[s] for s in sids])
        (out / 'COPY-LIST-STEP2.txt').write_text('\n'.join(cl_paths) + '\n')
        derived.update({'section': sf.name, 'claims': crange, 'previous window': f'C{prev[0]}' if prev else None,
                        'changed theory': ', '.join(f'{lb} ({t})' for lb, _, t in sets) or None,
                        'copy list': f'{len(cl_paths)} files'})
        print(f'wrote {out / f"BRIEF-{rvid}-STEP2.md"} and {out / "COPY-LIST-STEP2.txt"}')
    for k, v in derived.items():
        print(f'  {k}: {v}')


if __name__ == '__main__':
    main()
