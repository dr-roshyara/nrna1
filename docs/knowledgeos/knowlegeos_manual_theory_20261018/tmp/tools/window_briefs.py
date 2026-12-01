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
  * the previous window             the highest-numbered review folder C<m>-… with m < n, and whether it has a
                                    SETTLEMENT.md (settled) or not (in review);
  * the gate position               from `close_source.py --position` (read-only);
  * the copy list                   every top-level file of each chapter_* folder (never review/), the map files,
                                    THEMES.md, the allowed list, and tmp/tools/ files except run outputs.

Usage:
  window_briefs.py --window C157 --sources S0571,S0572 --section 08.151 [--step 1|2|all]
                   [--extra-questions FILE] [--out-dir DIR]
--step 1 writes BRIEF-W-STEP1.md only (step 1 does not need the section); --step 2 or all needs the section.
--extra-questions: a hand-written file whose lines are appended to step 2's questions, marked as hand-written.
--out-dir defaults to 06-theory/manuscript/review/<folder>/ (created if missing).
Prints, for each written file, its path and the derived values, so a reader can check them."""
import argparse, datetime, pathlib, re, subprocess, sys

W = pathlib.Path(__file__).resolve().parents[2]          # the lane root
REPO = W.parents[2]                                       # the repository root
WREL = W.relative_to(REPO).as_posix()
ALLOWED = REPO / 'docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv'
MS = W / '06-theory/manuscript'
REVIEW = MS / 'review'
PILOT_FIRST = 152                                          # first efficiency-pilot window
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


def previous_window(n):
    best = None
    for d in REVIEW.iterdir():
        m = re.fullmatch(r'C(\d+)-S\d{4}(?:-S\d{4})?', d.name)
        if m and d.is_dir() and int(m.group(1)) < n and (best is None or int(m.group(1)) > best[0]):
            best = (int(m.group(1)), d)
    return best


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


STEP1 = """# {win}, the window commission: step 1 (blind inventory)

*{date}. Window reviewer W (Opus). Rulebook v1.4. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (transition review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md` (where it differs from the Principal's decision record, the record wins). W = `{wrel}/`.*

Write the blind inventory (REVIEWER-INSTRUCTIONS "Step 1") of the sources below, in index order, each read whole to its last line (read long files in consecutive parts; some files have no final newline). For each source, also give **your depth judgement**: full, or skim. Under v1.4 §3, skim only a purely operational source: a diagram, a log, a listing. Hand back and stop.

| S-ID | Path (repository-relative) | Lines |
|---|---|---|
{rows}

All are on `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`.

## Rules for the inventory (the Principal)
- Keep what a source says, what it reports, and your own judgements ([I]) apart.
- A finding is not resolved because code or tests pass.

## Access (binding)
- **Allowed:** `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`, this brief, and the sources above. **Nothing else**: not the book, the register, the map, the review folders, or any other corpus file, including files the sources cite, and not the web addresses a source lists. The inventory is blind.
- **A file you may not open, you may not search either** (no grep, listing or pattern over it). This applies to every path not listed as allowed.
- **No git history:** do not run `git log`, `git show`, `git diff`, `git blame` or any other command that reads earlier versions of a file or lists a commit's files. Read each allowed file as it is on disk.
- **No globs (the Principal, 2026-11-03):** every search, listing, read or copy names its files one by one, by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders.
- **The allowed list (the Principal, 2026-11-03)** is `{allowed}`. Locate sources only through it.
- **Copy list (the Principal, 2026-11-02):** you may copy to your scratch directory only the sources listed above, each by its own path. No directory copy (no `cp -r`, `rsync` or glob). Copy nothing else.
- **Working instructions in force (the Principal, 2026-11-03):** `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md` is the index of the working instructions in force under Rulebook v1.4; it may be read. Where it differs from the Principal's decision record, the record wins.
- **Never open** {never1}, and do not rely on anything a source says about them; mark such items "(access)". Never `.env*`, `_batch_input*`, sealed, hold-out or quarantine files, or `docs/knowledgeos/chronological-read/*`. No searches or listings of `docs/knowledgeos/`, except a targeted check of the {nword} source path{plural} above against the allowed list.
- If a file is refused or not allowed, do not inspect it another way. Record it and continue.
- If you write a scratch file, name it `{scr}-<name>.txt`.
- No corpus text to any outside service. Edit nothing. Do not reproduce any private person's name. **The outside-authors rule:** persons named as people in prose are referred to by role; eponymous technical terms and bibliographic citations stay unchanged; paths and filenames are quoted unchanged.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Hand-back
Begin "{win} STEP 1: BLIND INVENTORY". A file may hold more than one reply; say where each begins. Per source: numbered items with line numbers; distinctions, rules, claims, contradictions, changes over time, open questions; [I] for your own judgements. Then a cross-source table and a lineage note. End with every file you opened, and the commands you ran.
"""

STEP2 = """# {win}, the window commission: step 2 (review)

*{date}. Window reviewer W (Opus), after your step-1 inventory was saved with its sha256 (`SHA256-STEP1.txt`). Rulebook v1.4; `03-methodology/REVIEWER-INSTRUCTIONS.md` (transition review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md` (where it differs from the Principal's decision record, the record wins). Re-read your saved inventory first (`STEP1-INVENTORY.md` in this folder).*

## The object
- `06-theory/manuscript/{secrel}` ({status}) and its rows in `chapter_{ch}/{ch}.00-index.md`, `chapter_{ch}/{ch}.99-change-log.md` and `THEORY-MAP.md` (window {win}; gate at generation: {gate}).
- **An efficiency-pilot window**{pilotform}: reconstruction first ({sec}.2), then mapping; administration in `WINDOW-NOTES.md`; checks in one generated `CHECK-REPORT.md` (R1, R2, quote check, mechanical checks, qualifier check QC, read-log tag check, each separate); stage boundaries in `STAGE-EVENTS.tsv`. Check each as you would the old form.
- `W10-DEPENDENCY.md` (made before the window), `WINDOW-NOTES.md`, `CHECK-REPORT.md` and `STAGE-EVENTS.tsv` in this folder. Check every claim they make against the text. Check the W10 record: does any item it lists as independent in fact constrain the draft, and is any open question or fork the draft reaches missing from it?
- Changed theory since the last window review: {changed}
- Quotations are in the Rulebook's anchor form `"…" [Snnnn Lx]`.

## The role classification (W8; applied since C112)
Each claim carries one role: **core theory** (removal: deleting it would take a premise from, or change, a settled result), **application** (object: true only of one named product, estate component or design candidate), **supporting device** (replacement: it could be dropped or swapped with no core claim changing; a lens, viewpoint, notation or example), **record of the estate** (fidelity: true just when it reports the estate correctly). Criteria in that order; a claim with parts of different roles is split. Supporting devices and records of the estate that map to an existing settled result are one line each, with their home (§8.140.4). Research plans are records (§8.128.3; C138 W-17). **A wrong role tag counts as a finding.**

## Questions
1. The REVIEWER-INSTRUCTIONS checks for a transition review: each claim and each one-line item against the cited source and book lines; labels; homes (does each home say what is claimed for it, in its own words?); R2; the quote check; R3 for any correction.
2. Completeness against your inventory: what did §{sec} leave out, and is any omission a loss of theory? Is {sec}.2's reconstruction faithful to each source on its own terms, and free of book homes?
3. **Role tags:** is each role right by the criteria (rule (A)), one tag per object?
{claimqs}
{nq}. Lineage and administration: the sources' line and tensions; WINDOW-NOTES.md's facts, including the gate; the pilot line; project-rule influence (D-T1). Whether anything depends on, or contradicts, item 3 (ii), T9-26 or D-05.
{nqb}. **Qualifier check, Part B (K12; the Principal, 2026-12-01, D-4 option (a)).** For every claim of §{sec} whose header carries a restrictive qualifier (CHECK-REPORT.md, section QC, lists them with the tool's candidate flags), quote every body sentence that states an agreement, an existence, a decision or a scope, and mark each *inside the qualifier* or *outside*; "outside" is a finding. Put the table in your report, claim by claim, and dispose of each QC flag (confirmed or not, with the reason).
{extra}
## Access (binding)
- **Allowed:** this brief, your saved inventory, `W10-DEPENDENCY.md`, `WINDOW-NOTES.md`, `CHECK-REPORT.md`, `STAGE-EVENTS.tsv`, `STAGE-TIMES.md`; `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (the role criteria, approved as W8); the working book (the top-level files in `06-theory/manuscript/chapter_*/`, never a `review/` subfolder); `06-theory/manuscript/SUMMARIES/THEMES.md`; `06-theory/CONCEPT-REGISTER.tsv`, `06-theory/THEORY-MAP.md`, `06-theory/manuscript/BOOK-OUTLINE.md`, `06-theory/RESEARCH-PURPOSE.md`; W's tools (`tmp/tools/`, run on a scratch copy only); the window sources {srclist}.
- **No git history:** do not run `git log`, `git show`, `git diff`, `git blame` or any other command that reads earlier versions of a file or lists a commit's files. Read each allowed file as it is on disk.
- **No globs (the Principal, 2026-11-03):** every search, listing, read or copy names its files one by one, by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders.
- **The allowed list (the Principal, 2026-11-03)** is `{allowed}`. Locate sources only through it.
- **A file you may not open, you may not search either.** Restrict every search to the files above; do not search `06-theory/manuscript/` recursively (it holds review folders).
- **Copy list (the Principal, 2026-11-02):** to run a tool on a scratch copy, copy only the files in `COPY-LIST-STEP2.txt` in this folder, each by its own path (for example `while read f; do mkdir -p "$SCR/$(dirname "$f")"; cp "$f" "$SCR/$f"; done < {wrel}/06-theory/manuscript/review/{folder}/COPY-LIST-STEP2.txt`, run from the repository root). No directory copy: no `cp -r`, `rsync`, or glob of `06-theory/` or `manuscript/`. Copy nothing else; if a tool needs a file not on the list, do not run it, and record that. **Run `undefined_terms.py` only with `--no-corpus`; it has no `--help` flag, so do not probe it.**
- **Never:** any other review folder or file in one (except the role proposal named above); `00-access/`; `02-FILES.jsonl`; any other file under `03-methodology/`; {never2}; `docs/knowledge_tranfer/*`; `.env*`, `_batch_input*`, sealed, hold-out or quarantine files, `docs/knowledgeos/chronological-read/*`; the web addresses a source lists; application code. If a file is refused or not allowed, record it and continue.
- Scratch files: `{scr}-*.txt`, in your scratch directory. Edit nothing. No corpus text to any outside service. Do not reproduce any private person's name; the outside-authors rule (persons by role; eponymous terms and bibliographic citations unchanged; paths unchanged).

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Report
Begin "{win} REVIEW REPORT". Findings table (W-nn · severity · R/N · claim · evidence · correction · R3 lines), where R/N marks whether the finding concerns a restatement item (R) or new theory (N); give the R and N counts after the table, and the count of role-tag findings. A verdict per claim ({crange}; §{sec}.3 by source); coverage; at most 10 lines of summary. End with every file opened and every command and search run.
"""


def main():
    ap = argparse.ArgumentParser(add_help=True)
    ap.add_argument('--window', required=True)
    ap.add_argument('--sources', required=True)
    ap.add_argument('--section')
    ap.add_argument('--step', default='all', choices=['1', '2', 'all'])
    ap.add_argument('--extra-questions')
    ap.add_argument('--out-dir')
    ap.add_argument('--date', default=datetime.datetime.now(datetime.timezone.utc).strftime('%Y-%m-%d'))
    a = ap.parse_args()

    m = re.fullmatch(r'C(\d+)', a.window)
    if not m:
        die('--window must look like C157')
    n = int(m.group(1))
    win = f'C{n}'
    sids = [s.strip() for s in a.sources.split(',') if s.strip()]
    paths = allowed_paths()
    missing = [s for s in sids if s not in paths]
    if missing:
        die(f'not on the allowed list: {", ".join(missing)}')
    folder = f'{win}-{sids[0]}' + (f'-{sids[-1]}' if len(sids) > 1 else '')
    out = pathlib.Path(a.out_dir) if a.out_dir else REVIEW / folder
    out.mkdir(parents=True, exist_ok=True)
    scr = f'c{n}-w'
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
                           never1=NEVER_STEP1, nword=NUMWORD.get(k, str(k)), plural='' if k == 1 else 's', scr=scr)
        (out / 'BRIEF-W-STEP1.md').write_text(txt)
        print(f'wrote {out / "BRIEF-W-STEP1.md"}')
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
        prev = previous_window(n)
        if prev:
            pn, pdir = prev
            psec = None
            for s in (pdir / 'SETTLEMENT.md', pdir / 'WINDOW-NOTES.md', pdir / 'BRIEF-W-STEP2.md'):
                if s.is_file():
                    mm = re.search(r'§(\d+\.\d+)', s.read_text())
                    if mm:
                        psec = mm.group(1)
                        break
            if (pdir / 'SETTLEMENT.md').is_file():
                changed = f'the settlement of C{pn} ({"§" + psec + " " if psec else ""}settled, in the working book).'
            else:
                changed = f'none settled since C{pn}, which is in review ({"§" + psec + ", " if psec else ""}cited only as a draft).'
        else:
            changed = 'no earlier window folder found.'
        if 'W9' in text.split('\n## ')[0]:
            changed += f' §{a.section.lstrip("0")} was drafted during the previous window\'s review (W9).'
        pilotform = f', in the same form as C{PILOT_FIRST}–C{n - 1}' if n - 1 >= PILOT_FIRST else ''
        claimqs, q = [], 4
        for lab, head, homes in cl:
            hs = '; '.join(homes) if homes else 'no home cited'
            claimqs.append(f'{q}. {lab}: each mapping against the home it cites ({hs}).')
            q += 1
        extra = ''
        if a.extra_questions:
            lines = [l for l in pathlib.Path(a.extra_questions).read_text().splitlines() if l.strip()]
            extra = ''.join(f'{q + 1 + i}. *(hand-written)* {l}\n' for i, l in enumerate(lines))
        srcs = ', '.join(sids[:-1]) + (' and ' if len(sids) > 1 else '') + sids[-1]
        txt = STEP2.format(win=win, date=a.date, secrel=sf.relative_to(MS).as_posix(), status=status, ch=ch,
                           gate=gate_line(), pilotform=pilotform, sec=a.section.lstrip('0'), changed=changed,
                           claimqs='\n'.join(claimqs), nq=q, nqb=q + 1, extra=extra, srclist=srcs, allowed=allowed_abs,
                           wrel=WREL, folder=folder, never2=NEVER_STEP2, scr=scr, crange=crange)
        (out / 'BRIEF-W-STEP2.md').write_text(txt)
        cl_paths = copy_list([paths[s] for s in sids])
        (out / 'COPY-LIST-STEP2.txt').write_text('\n'.join(cl_paths) + '\n')
        derived.update({'section': sf.name, 'claims': crange, 'previous window': f'C{prev[0]}' if prev else None,
                        'changed': changed, 'copy list': f'{len(cl_paths)} files'})
        print(f'wrote {out / "BRIEF-W-STEP2.md"} and {out / "COPY-LIST-STEP2.txt"}')
    for k, v in derived.items():
        print(f'  {k}: {v}')


if __name__ == '__main__':
    main()
