#!/usr/bin/env python3
"""Line-reference check (Rulebook v1.7 §2 step 8 and §6.5 (a); V17-10, V17-13). Read-only: prints one Markdown table.

Usage: line_ref_check.py [--repo DIR] [--allowed TSV] [--root DIR] FILE [FILE …]

For every line reference in the files given (a section, a settlement, a verifier's wording):
  - a source reference "S0716 L341", "S0721 L449–466", "S0001 L1, L3" (comma lists and en-dash or hyphen spans), resolved through
    the allowed list (source_id → path, relative to --repo); a source not on the list is flagged NOT-ALLOWED and never opened;
  - a book reference "§8.188 L12" (a section of the book under --root, chapter file NN.MM-…md).
Flags (candidates, not findings; a flag is corrected or explained before the review, Rulebook v1.7 §2 step 8):
  RANGE        a cited line beyond the end of the file;
  BLANK        every cited line is blank;
  MARKUP       every cited line is blank or markup only ("$$", a fence, "---", a table rule, "\\boxed{", a lone brace or bracket,
               a bare heading mark, "\\begin{…}", "\\end{…}");
  QUOTE        the quotation standing before the reference in the same clause (between quotation marks) is not in the cited
               lines; the line of the file that holds it is named ("found at L…"), or "not found in the file".
Limits: lexical only. The quotation is matched after lower-casing and removing emphasis marks, punctuation and extra spaces; a
quotation with "…" is matched fragment by fragment. A reference with no quotation is checked for range, blank and markup only;
whether the line supports a paraphrase is the verifier's judgement, never this tool's. A pass is a precondition, never acceptance.
Exit status: 1 if any flag is raised, 0 otherwise.
"""
import csv, pathlib, re, sys

a = sys.argv[1:]
if not a or a[0] in ('-h', '--help'):
    print(__doc__); sys.exit(0)
LANE = pathlib.Path(__file__).resolve().parents[2]
def opt(name, default):
    if name in a:
        i = a.index(name); v = a[i + 1]; del a[i:i + 2]; return pathlib.Path(v)
    return default
REPO = opt('--repo', LANE.parents[2])
ALLOWED = opt('--allowed', REPO / 'docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv')
ROOT = opt('--root', LANE)
files = [pathlib.Path(x) for x in a]
allowed = {r['source_id']: r['path'] for r in csv.DictReader(open(ALLOWED, encoding='utf-8'), delimiter='\t')}

SPAN = r'L\d+(?:\s*[–-]\s*\d+)?'
REF = re.compile(rf'(S\d{{4}}|§\d+\.\d+)\s+({SPAN}(?:\s*,\s*{SPAN})*)')
QUOTE = re.compile(r'"([^"]{3,})"|“([^”]{3,})”')
MARKUP = re.compile(r'^(\$\$|```.*|~~~.*|-{3,}|\*{3,}|_{3,}|\\boxed\{|\\begin\{[^}]*\}|\\end\{[^}]*\}|[{}\[\]()]+|\|?[\s:|-]+\|?|#+)$')
cache = {}

def lines_of(ref):
    """Return (label, lines) for a reference head, or (flag, None)."""
    if ref.startswith('S'):
        if ref not in allowed: return 'NOT-ALLOWED', None
        p = REPO / allowed[ref]
    else:
        ch, sec = ref[1:].split('.')
        d = ROOT / '06-theory' / 'manuscript' / f'chapter_{int(ch):02d}'
        stem = f'{int(ch):02d}.{int(sec):02d}-' if len(sec) < 3 else f'{int(ch):02d}.{sec}-'
        hits = sorted(d.glob(stem + '*.md')) if d.exists() else []
        if not hits: return 'RANGE', None
        p = hits[0]
    if p not in cache: cache[p] = p.read_text(encoding='utf-8').split('\n')
    return str(p), cache[p]

def norm(s):
    s = s.lower().replace('**', '').replace('*', '').replace('`', '')
    s = re.sub(r'[^\w\s≠∅≤≥→⇒]', ' ', s)
    return ' '.join(s.split())

def spans(text):
    for part in re.split(r'\s*,\s*', text):
        m = re.match(r'L(\d+)(?:\s*[–-]\s*(\d+))?', part.strip())
        if m:
            lo = int(m.group(1)); hi = int(m.group(2) or lo)
            yield part.strip(), lo, max(lo, hi)

rows = []
for f in files:
    for n, line in enumerate(f.read_text(encoding='utf-8').split('\n'), 1):
        for m in REF.finditer(line):
            head = m.group(1)
            clause_start = max(line.rfind(';', 0, m.start()), line.rfind('|', 0, m.start())) + 1
            qs = [q[0] or q[1] for q in QUOTE.findall(line[clause_start:m.start()])]
            quote = qs[-1] if qs else None
            label, body = lines_of(head)
            where = f'{f.name}:{n}'
            if body is None:
                rows.append((label, where, head, 'not on the allowed list; not opened' if label == 'NOT-ALLOWED' else 'section file not found'))
                continue
            for txt, lo, hi in spans(m.group(2)):
                ref = f'{head} {txt}'
                if hi > len(body) or lo < 1:
                    rows.append(('RANGE', where, ref, f'the file has {len(body)} lines')); continue
                cited = body[lo - 1:hi]
                if all(not c.strip() for c in cited):
                    rows.append(('BLANK', where, ref, 'blank')); continue
                if all((not c.strip()) or MARKUP.match(c.strip()) for c in cited):
                    rows.append(('MARKUP', where, ref, 'markup only: ' + ' / '.join(c.strip()[:20] for c in cited if c.strip()))); continue
                if quote:
                    frags = [norm(x) for x in re.split(r'…|\.\.\.', quote) if norm(x)]
                    span_n = norm(' '.join(cited))
                    if not all(fr in span_n for fr in frags):
                        occ = [i for i, c in enumerate(body, 1) if all(fr in norm(c) for fr in frags)]
                        at = min(occ, key=lambda i: abs(i - lo)) if occ else None  # the occurrence nearest the cited line
                        also = [f'L{i}' for i in occ if i != at][:3]
                        rows.append(('QUOTE', where, ref, f'"{quote[:50]}" not in the cited lines; ' + (f'found at L{at}' + (f' (also {", ".join(also)})' if also else '') if at else 'not found in the file')))

print(f'# Line-reference check\n\n*{len(files)} file(s); {len(rows)} flag(s). Flags are candidates, not findings.*\n')
if rows:
    print('| Kind | Where | Reference | Detail |\n|---|---|---|---|')
    for k, w, r, d in rows: print(f'| {k} | {w} | {r} | {d} |')
sys.exit(1 if rows else 0)
