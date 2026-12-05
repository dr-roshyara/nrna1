#!/usr/bin/env python3
"""Mark a corpus source as read or consulted (Rulebook v1.3 + Amendment 32a). Enforces, not merely records:

  * full / skim       accepted ONLY for the next ALLOWED source in index order after the reading position;
  * allowed list      --start refuses a source not on CORPUS-ALLOWED.tsv; non-allowed index entries are skipped,
                      never 'next' (the Principal, 2026-10-25, after the S0155 incident; allowed_order.py);
  * excluded          a source on the lane's EXCLUDED-CORPUS.tsv counts as not allowed (the Principal, 2026-12-02);
  * branch-consult    requires --passages; never moves the reading position;
  * reading position  = the furthest full/skim row after the last RESTART marker in the read log;
  * quotes            every "…" [Snnnn Lnn] quote in the manuscript must match the source (meaning-level);
  * concept tags      book tags must equal the register; a concept whose origin is a branch (idea_ids
                      'BRANCH-nn') may not be VALIDATED unless review/BRANCH-nn-*/REVIEW-REPORT.md exists.
  * topic-full        Trial T1: the whole source read for one topic (--topic NAME); never moves the reading position;
  * validity gate     a concept whose origin is a branch or a trial (idea_ids 'BRANCH-nn' / 'T1') may be VALIDATED
                      only if review/<origin>-*/REVIEW-REPORT.md has a table row naming that concept with a
                      VALIDATED (or VALIDATE) verdict cell; a review file merely existing is not enough;
  * effort            every row carries start= and stop= times: start is recorded by --start, stop is the close.
  * consolidation     (Rulebook v1.4 §12) full / skim refused once 25 sources have been read in order since the last
                      settled consolidation or milestone review (consolidation_gate.py); --position shows the count.
                      From S0755 the limit is the Professor's figure for the span, 30-50, recorded in
                      review/CONSOLIDATION-INTERVAL.tsv; none or out of range gives 30 (the Principal, 2026-12-05T18:22:52Z,
                      18:23:43Z; a recorded exception to Rulebook v1.7 §5).
A row is written only if every check passes.

Usage:
  close_source.py --start S0036                      (record the start time; required before closing)
  close_source.py S0031 full|skim "book: where it went" ["note"] [--dry]
  close_source.py S0208 branch-consult "BRANCH-01" ["note"] --passages "L19-30, L210-241" [--dry]
  close_source.py S0412 --depth topic-full --topic F11-execute "book: where it went" ["note"] [--dry]
  close_source.py --position
  close_source.py --status S0113 [S…]               (read state; rows from before the last RESTART count as UNREAD)
  close_source.py --open                            (sources started but not closed; --start also warns)
  close_source.py --window S0724,S0725 [--x7] [--series]  (read-only: the window's count and lines against Rulebook v1.7 §3;
                    standard at most 5 within about 4,000 lines; --x7, only while X-7 runs: at most 8 within about 6,000;
                    --series: up to 10 within the same cap; added sources are not counted here; exit 0 within, 1 over, 2 refused)
  close_source.py --open-branch BRANCH-02 slug      (Amendment 32b: snapshot of the theory map before the branch)
"""
import sys, json, hashlib, csv, re, glob, datetime, pathlib, unicodedata

W = pathlib.Path(__file__).resolve().parents[2]
REPO = W.parents[2]
LOG = W / 'tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv'
INDEX = [r for r in map(json.loads, open(W / '02-FILES.jsonl', encoding='utf-8'))]
ORDER = {r['source_id']: i for i, r in enumerate(INDEX)}
REVIEW = W / '06-theory/manuscript/review'
sys.path.insert(0, str(pathlib.Path(__file__).resolve().parent))   # python3 -I does not add the script's folder
import consolidation_gate
import allowed_order
ALLOWED = allowed_order.load_allowed(W.parent / 'knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv')
# Excluded by the Principal (2026-12-02, decision record addenda 14:21:39Z and 14:31:02Z): on the allowed list but
# never started, never 'next'; the allowed list itself is not edited.
EXCLUDED = allowed_order.load_excluded(W / 'EXCLUDED-CORPUS.tsv')
ALLOWED = ALLOWED - EXCLUDED
# The allowed list's sha256 and disk status per path (the Principal, 2026-11-03, after C107's S0386: a source whose
# listed status is not "match", or whose disk bytes differ from the listed sha256, is flagged at --start and refused
# at closing unless --disk-deviation "<ruling>" names the Principal's ruling on it).
with open(W.parent / 'knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv', encoding='utf-8') as _fh:
    LISTED = {r['path']: (r.get('sha256', ''), r.get('disk', '')) for r in csv.DictReader(_fh, delimiter='\t') if r.get('path')}
PATH = {r['source_id']: r['path'] for r in INDEX}


def reading_position():
    """Index position of the furthest full/skim row after the last RESTART marker (-1 if none)."""
    rows = list(csv.reader(open(LOG, encoding='utf-8'), delimiter='\t'))[1:]
    last_restart = max([i for i, r in enumerate(rows) if r and r[1] == 'RESTART'], default=-1)
    pos = -1
    for r in rows[last_restart + 1:]:
        if len(r) > 5 and r[5] in ('full', 'skim') and r[1] in ORDER:
            pos = max(pos, ORDER[r[1]])
    return pos, rows, last_restart


def counts():
    pos, rows, lr = reading_position()
    after = rows[lr + 1:]
    read = sorted({r[1] for r in after if len(r) > 5 and r[5] in ('full', 'skim')}, key=ORDER.get)
    consulted = sorted({r[1] for r in after if len(r) > 5 and r[5] == 'branch-consult'}, key=ORDER.get)
    return pos, read, consulted, sum(1 for r in after if len(r) > 5 and r[5] == 'scan')


PRE_RULE_BRANCHES = {'BRANCH-01'}   # predate Amendment 32b; no faithful snapshot exists, none is reconstructed


def snapshot_ok(branch):
    """True if the branch has a THEORY-MAP-BEFORE.md whose sha256 matches its recorded fingerprint."""
    if branch in PRE_RULE_BRANCHES:
        return True
    for d in glob.glob(str(W / f'06-theory/manuscript/review/{branch}-*')):
        snap, fp = pathlib.Path(d) / 'THEORY-MAP-BEFORE.md', pathlib.Path(d) / 'THEORY-MAP-BEFORE.sha256'
        if snap.is_file() and fp.is_file():
            return hashlib.sha256(snap.read_bytes()).hexdigest() == fp.read_text().split()[0]
    return False


if sys.argv[1:2] == ['--open-branch']:
    branch, slug = sys.argv[2], sys.argv[3]
    assert re.fullmatch(r'BRANCH-\d{2,}', branch), 'branch id must look like BRANCH-02'
    if glob.glob(str(W / f'06-theory/manuscript/review/{branch}-*/THEORY-MAP-BEFORE.md')) or branch in PRE_RULE_BRANCHES:
        sys.exit(f'REFUSED: {branch} already has a snapshot (or predates the rule)')
    d = W / f'06-theory/manuscript/review/{branch}-{slug}'
    d.mkdir(parents=True, exist_ok=True)
    data = (W / '06-theory/THEORY-MAP.md').read_bytes()
    (d / 'THEORY-MAP-BEFORE.md').write_bytes(data)
    now = datetime.datetime.now(datetime.timezone.utc).strftime('%Y-%m-%dT%H:%M:%SZ')
    (d / 'THEORY-MAP-BEFORE.sha256').write_text(f'{hashlib.sha256(data).hexdigest()}  THEORY-MAP-BEFORE.md  taken {now}\n')
    print(f'{branch} opened: snapshot {d.relative_to(W)}/THEORY-MAP-BEFORE.md sha256 {hashlib.sha256(data).hexdigest()}')
    sys.exit(0)

STARTS = W / 'tmp/corpus-reading/START-TIMES.tsv'


def utcnow():
    return datetime.datetime.now(datetime.timezone.utc).strftime('%Y-%m-%dT%H:%M:%SZ')


if sys.argv[1:] == ['--position']:
    pos, read, consulted, scans = counts()
    nxt, skipped = allowed_order.next_allowed(INDEX, pos, ALLOWED)
    excl = [s for s in skipped if PATH[s] in EXCLUDED]
    other = [s for s in skipped if PATH[s] not in EXCLUDED]
    print(f'reading position: {INDEX[pos]["source_id"] if pos >= 0 else "none"}; next in order: {nxt}'
          + (f' (skipped, not on the allowed list: {", ".join(other)})' if other else '')
          + (f' (skipped, excluded: {", ".join(excl)}; EXCLUDED-CORPUS.tsv)' if excl else ''))
    print(f'read in order (full/skim): {len(read)}; consulted in branches only: {len([c for c in consulted if c not in read])} {consulted}; scans: {scans}')
    _, rows, lr = reading_position()
    due, gate_msg = consolidation_gate.check(rows, lr, REVIEW, ORDER)
    print(f'consolidation gate: {gate_msg}' + ('; DUE: the next full/skim source is refused' if due else ''))
    sys.exit(0)

def read_status(sid):
    """What counts as read: only rows AFTER the last RESTART marker. A row from before the restart is history,
    not a read (Principal, 2026-10-19, after S0113 was miscounted as read in Trial T2)."""
    _, rows, lr = reading_position()
    after = [r for r in rows[lr + 1:] if len(r) > 5 and r[1] == sid]
    before = [r for r in rows[:lr + 1] if len(r) > 5 and r[1] == sid]
    depths = sorted({r[5] for r in after})
    if any(d in ('full', 'skim') for d in depths):
        state = 'read in order'
    elif 'topic-full' in depths:
        state = 'read whole (topic-full; position not moved)'
    elif 'branch-consult' in depths:
        state = 'passages consulted only'
    else:
        state = 'UNREAD' + (' (a row from before the RESTART exists and is ignored)' if before else '')
    return state, depths, len(before)


def open_reads():
    """Sources whose latest --start has no closing row at or after that start time."""
    if not STARTS.exists():
        return []
    latest = {}
    for l in open(STARTS, encoding='utf-8'):
        p = l.rstrip('\n').split('\t')
        if len(p) == 2:
            latest[p[0]] = max(latest.get(p[0], ''), p[1])
    rows = list(csv.reader(open(LOG, encoding='utf-8'), delimiter='\t'))[1:]
    closed = {}
    for r in rows:
        if len(r) > 5 and r[5] in ('full', 'skim', 'topic-full', 'branch-consult'):
            closed[r[1]] = max(closed.get(r[1], ''), r[0])
    return sorted([(s, t) for s, t in latest.items() if closed.get(s, '') < t], key=lambda x: x[1])


if sys.argv[1:2] == ['--start']:
    sid = sys.argv[2]
    assert sid in ORDER, f'unknown source {sid}'
    if PATH[sid] in EXCLUDED:
        sys.exit(f'REFUSED: {sid} ({PATH[sid]}) is EXCLUDED by the Principal (EXCLUDED-CORPUS.tsv); '
                 f'do not open it (no start recorded)')
    if PATH[sid] not in ALLOWED:
        sys.exit(f'REFUSED: {sid} ({PATH[sid]}) is NOT on the allowed list; do not open it (no start recorded)')
    _lsha, _ldisk = LISTED.get(PATH[sid], ('', ''))
    _dsha = hashlib.sha256((REPO / PATH[sid]).read_bytes()).hexdigest()
    if _ldisk != 'match' or (_lsha and _lsha != _dsha):
        print(f'WARNING: {sid} disk status on the allowed list is {_ldisk!r}; listed sha256 {_lsha[:12]}…, on disk {_dsha[:12]}…. '
              f'Stop (d): put it to the Principal before using it; closing needs --disk-deviation "<ruling>"')
    with open(STARTS, 'a', encoding='utf-8') as fh:
        fh.write(f'{sid}\t{utcnow()}\n')
    print(f'{sid} start recorded')
    pending = [o for o in open_reads() if o[0] != sid] if 'open_reads' in globals() else []
    if pending:
        print('WARNING: started but not closed: ' + ', '.join(f'{s} ({t})' for s, t in pending))
    sys.exit(0)

if sys.argv[1:2] == ['--status']:
    for sid in sys.argv[2:]:
        assert sid in ORDER, f'unknown source {sid}'
        state, depths, nbefore = read_status(sid)
        print(f'{sid}: {state}' + (f'  [rows after restart: {", ".join(depths)}]' if depths else ''))
    sys.exit(0)

if sys.argv[1:] == ['--open']:
    o = open_reads()
    print(f'{len(o)} started but not closed' + (':' if o else ''))
    for s, t in o:
        print(f'  {s} started {t}')
    sys.exit(0 if not o else 1)

if sys.argv[1:2] == ['--window']:
    # Rulebook v1.7 §3 (the window) and §13 X-7 (C-05, V17-15; synchronisation 2026-12-04T16:50:09Z). Read-only.
    rest = sys.argv[2:]
    x7, series = '--x7' in rest, '--series' in rest
    lst = [a for a in rest if a not in ('--x7', '--series')]
    if len(lst) != 1 or not re.fullmatch(r'S\d{4}(,S\d{4})*', lst[0]):
        sys.exit(print('close_source --window: give one comma-separated list S0000,S0000,... and only --x7 or --series', file=sys.stderr) or 2)
    sids = lst[0].split(',')
    bad = [s for s in sids if PATH.get(s) not in ALLOWED]
    if bad:
        sys.exit(print(f'close_source --window: refused, not on the allowed list or excluded (not opened): {", ".join(bad)}', file=sys.stderr) or 2)
    REPO = W.parents[2]
    per = [(s, len((REPO / PATH[s]).read_text(encoding='utf-8', errors='replace').splitlines())) for s in sids]
    total = sum(n for _, n in per)
    cap = 6000 if x7 else 4000
    most = 10 if series else (8 if x7 else 5)
    kind = ('X-7 (only while X-7 runs, by its own approval line): ' if x7 else 'standard (§3): ') + \
           (f'a coherent series up to 10 within about {cap:,} lines' if series else f'at most {most} within about {cap:,} lines')
    over = [r for r, o in (('count', len(sids) > most), ('lines', total > cap)) if o]
    print(f'window: {", ".join(f"{s} ({n})" for s, n in per)}')
    print(f'limits: {kind}')
    print(f'{len(sids)} sources, {total} lines: ' + ('WITHIN' if not over else f'OVER ({" and ".join(over)})'))
    print('added sources (at most 3, logged search) are counted separately (§3); "about" is the rulebook\'s word: the cap is applied as stated')
    sys.exit(1 if over else 0)

argv = sys.argv[1:]
dry = '--dry' in argv
opts = {}
for flag in ('--passages', '--depth', '--topic', '--disk-deviation'):
    if flag in argv:
        k = argv.index(flag); opts[flag] = argv[k + 1]; del argv[k:k + 2]
passages, topic = opts.get('--passages'), opts.get('--topic')
args = [a for a in argv if a != '--dry']
if '--depth' in opts:
    sid, depth, rest = args[0], opts['--depth'], args[1:]
else:
    sid, depth, rest = args[0], args[1], args[2:]
book = rest[0]
note = rest[1] if len(rest) > 1 else ''
errors = []
if depth not in ('full', 'skim', 'branch-consult', 'topic-full'):
    errors.append(f'depth must be full, skim, branch-consult or topic-full (scan rows come from branch_search.py --log), got {depth!r}')
if depth == 'topic-full' and not topic:
    errors.append('topic-full requires --topic NAME')
started = [l.split('\t')[1].strip() for l in open(STARTS, encoding='utf-8') if l.split('\t')[0] == sid] if STARTS.exists() else []
if not started:
    errors.append(f'no start time recorded for {sid} (run --start {sid} before reading)')
pos, log_rows, log_restart = reading_position()
if depth in ('full', 'skim'):
    nxt, skipped = allowed_order.next_allowed(INDEX, pos, ALLOWED)    # non-allowed entries are skipped
    if sid != nxt:
        errors.append(f'chronological order: next source is {nxt}, not {sid}')
    due, gate_msg = consolidation_gate.check(log_rows, log_restart, REVIEW, ORDER)
    if due:
        errors.append(f'consolidation due (Rulebook v1.4 §12): {gate_msg}; settle it before the next full/skim source')
if depth == 'branch-consult' and not passages:
    errors.append('branch-consult requires --passages "Lnn-mm, …"')
if depth == 'branch-consult':
    bm = re.match(r'(BRANCH-\d+)', book)
    if not bm:
        errors.append('branch-consult: the third argument must start with the branch id, e.g. "BRANCH-02"')
    elif not snapshot_ok(bm.group(1)):
        errors.append(f'branch-consult: {bm.group(1)} has no valid theory-map snapshot (open it with --open-branch; Amendment 32b)')

row = next(r for r in INDEX if r['source_id'] == sid)
path = row['path']
if path not in ALLOWED:                                              # exact path match (was a substring test)
    errors.append(f'{path} EXCLUDED by the Principal (EXCLUDED-CORPUS.tsv)' if path in EXCLUDED
                  else f'{path} NOT on the allowed list')
    data = b''
else:
    data = (REPO / path).read_bytes()
_lsha, _ldisk = LISTED.get(path, ('', ''))
if data and (_ldisk != 'match' or (_lsha and _lsha != hashlib.sha256(data).hexdigest())) and not opts.get('--disk-deviation'):
    errors.append(f'{path}: allowed-list disk status {_ldisk!r} or sha256 differs from the listed {_lsha[:12]}…; '
                  f'close only with --disk-deviation "<the Principal\'s ruling>"')
sha, nlines = hashlib.sha256(data).hexdigest(), data.count(b'\n') + (1 if data and not data.endswith(b'\n') else 0)  # 2026-10-27: a last line without a newline counts (C31: S0166 L1332, S0168 L1612 were missed)
src_lines = data.decode('utf-8', errors='replace').split('\n')


def norm(s):
    s = unicodedata.normalize('NFKC', s)
    s = re.sub(r'[*_`~]', '', s)
    s = ''.join(ch for ch in s if unicodedata.category(ch)[0] != 'S' or ch in '→←≠⟂⊆⊂≤≥∧∨×·—–-')
    s = s.replace('“', '"').replace('”', '"').replace('’', "'").replace('‘', "'")
    # LaTeX-escaped spaces ("Historical\ decisions") read as spaces, as in corpus_quote_check.py
    s = s.replace('\\', ' ')
    return re.sub(r'\s+', ' ', s).strip().lower()


QUOTE = re.compile(r'"([^"\n]{6,}?)"\s*\[' + sid + r'\s+L(\d+)(?:\s*[–-]\s*L?(\d+))?')
checked, fails = 0, []
for f in sorted(glob.glob(str(W / '06-theory/manuscript/**/*.md'), recursive=True)):
    # reviewers' verbatim hand-backs and planted-gap test copies are not the book's text: kept unedited, not checked
    fp = pathlib.Path(f)
    if fp.name.startswith(('STEP1-INVENTORY', 'REVIEW-REPORT', 'test-')) or 'sections' in fp.parts:
        continue
    for i, line in enumerate(open(f, encoding='utf-8'), 1):
        for m in QUOTE.finditer(line):
            q, a, b = m.group(1), int(m.group(2)), int(m.group(3) or m.group(2))
            window = norm(' '.join(src_lines[max(0, a - 1):b]))
            parts = [norm(p) for p in re.split(r'…|\.\.\.', q) if norm(p)]
            checked += 1
            if not all(p in window for p in parts):
                fails.append(f'{pathlib.Path(f).relative_to(W)}:{i}  "{q[:60]}" [L{a}-{b}]')

reg = list(csv.DictReader(open(W / '06-theory/CONCEPT-REGISTER.tsv', encoding='utf-8'), delimiter='\t'))
st = {r['concept_id']: r['status'].lower() for r in reg}
bad = [(pathlib.Path(f).name, c, s) for f in glob.glob(str(W / '06-theory/manuscript/chapter_0*/*.md'))
       for l in open(f, encoding='utf-8') for c, s in re.findall(r'\[(CON-\d{4}) · (\w+)\]', l) if st.get(c) != s]
def review_validates(origin, cid):
    """True if a REVIEW-REPORT.md of this origin has a table row naming cid with a VALIDATED/VALIDATE verdict cell."""
    for f in glob.glob(str(W / f'06-theory/manuscript/review/{origin}-*/REVIEW-REPORT.md')):
        for line in open(f, encoding='utf-8'):
            if line.lstrip().startswith('|') and cid in line:
                # a verdict cell carries its scope ("VALIDATED (as non-sufficiency only)"): its first word decides
                words = [re.sub(r'[*`_]', '', c).strip().upper().split() for c in line.split('|')]
                if any(w and w[0] in ('VALIDATED', 'VALIDATE') for w in words):
                    return True
    return False


for r in reg:
    b = re.match(r'(BRANCH-\d+|T\d+)\b', r.get('idea_ids', '') or '')
    if b and r['status'] == 'VALIDATED' and not review_validates(b.group(1), r['concept_id']):
        bad.append(('register', r['concept_id'], f'VALIDATED without a VALIDATED verdict in the {b.group(1)} review'))

ok = not errors and not fails and not bad
now = utcnow()
if ok and not dry:
    purpose = {'branch-consult': f'{book}; passages {passages}', 'topic-full': f'topic {topic}; {book}'}.get(depth, book)
    with open(LOG, 'a', encoding='utf-8') as fh:
        fh.write(f'{now}\t{sid}\t{path}\t{sha}\t{nlines}\t{depth}\t{purpose}\tallowed-list PASS; quotes PASS ({checked}); tags PASS; start={started[-1]}; stop={now}; {note}\n')
print(f'{sid} {path}\n sha256 {sha} lines {nlines} depth {depth}\n quotes checked {checked}, failed {len(fails)}\n tag/register problems {bad}')
for e in errors: print(' REFUSED', e)
for x in fails: print(' QUOTE FAIL', x)
print(' READ-LOG: ' + ('dry run, not written' if dry else ('written' if ok else 'NOT written (fix first)')))
