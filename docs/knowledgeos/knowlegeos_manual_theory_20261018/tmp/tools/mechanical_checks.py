#!/usr/bin/env python3
"""Step-8 mechanical checks added by working instruction K7 (C4, the Principal 2026-11-28). Read-only.

Usage: mechanical_checks.py [--root DIR] [--files F1 F2 …] [--reviews]
  refs      every "§N.M", "§N.M.K", "§N.M Cn" and "§N.M Lnnn" reference in the given files (default: every chapter file)
            resolves: the section file exists; a subsection heading "N.M.K" exists in it; a claim heading "**Cn." exists
            in it; line nnn is within its length. Unresolved references are listed, each with its kind, for a person to
            give a reason. Other address forms (R2, K1, Th3, G6, Q1, 1.14.4-12) are counted, not checked.
  dups      no two section files share a section number; no subsection heading number occurs twice in the book.
  reviews   (with --reviews) every window review folder (review/C<n>-…) with a REVIEW-REPORT*.md has a SETTLEMENT.md,
            and every finding ID in the report table (W-nn, F-nn) appears in the settlement.
Exit 0 always; the output is a list to read, not a verdict.
"""
import pathlib, re, sys
if '-h' in sys.argv[1:] or '--help' in sys.argv[1:]:
    print(__doc__); sys.exit(0)  # K8 (the Principal, 2026-11-30): --help prints usage and runs nothing

a = sys.argv[1:]
root = pathlib.Path(a[a.index('--root') + 1]) if '--root' in a else pathlib.Path(__file__).resolve().parents[2]
M = root / '06-theory' / 'manuscript'
chap = sorted(M.glob('chapter_*/*.md'))
SEC = {}
for p in chap:
    m = re.match(r'(\d\d)\.(\d{2,3})-', p.name)
    if m:
        SEC.setdefault(f'{int(m.group(1))}.{int(m.group(2))}', []).append(p)
text = {p: p.read_text(encoding='utf-8').split('\n') for p in chap}
heads, claims = {}, {}
for p in chap:
    for i, l in enumerate(text[p], 1):
        m = re.match(r'#+\s+(\d+\.\d+(?:\.\d+)+)\b', l)
        if m:
            heads.setdefault(m.group(1), []).append(f'{p.name}:{i}')
        m = re.match(r'\*\*(C\d+)\.', l)
        if m:
            claims.setdefault(p, set()).add(m.group(1))

files = [pathlib.Path(x) for x in a[a.index('--files') + 1:] if not x.startswith('--')] if '--files' in a else chap
if '--files' in a:
    stop = [i for i, x in enumerate(a) if x.startswith('--') and i > a.index('--files')]
    files = [pathlib.Path(x) for x in a[a.index('--files') + 1:(stop[0] if stop else None)]]

REF = re.compile(r'§(\d+)\.(\d+)((?:\.\d+)*)(?:,?\s+(C\d+|L\d+))?')
bad, ok, other = [], 0, 0
for f in files:
    for i, l in enumerate(f.read_text(encoding='utf-8').split('\n'), 1):
        for m in REF.finditer(l):
            sec = f'{int(m.group(1))}.{int(m.group(2))}'
            if sec not in SEC:
                bad.append((f.name, i, m.group(0), 'no section file')); continue
            if m.group(3):
                sub = sec + m.group(3)
                if sub not in heads:
                    bad.append((f.name, i, m.group(0), 'no subsection heading')); continue
            tail = m.group(4)
            if tail and tail.startswith('C'):
                if not any(tail in claims.get(p, set()) for p in SEC[sec]):
                    bad.append((f.name, i, m.group(0), 'no claim heading')); continue
            elif tail and tail.startswith('L'):
                n = int(tail[1:])
                if not any(n <= len(text[p]) for p in SEC[sec]):
                    bad.append((f.name, i, m.group(0), 'line beyond the file')); continue
            ok += 1
        other += len(re.findall(r'\b(?:R\d+|K\d+|Th\d+|G\d+|Q\d)\b', l))
print(f'== refs: {len(files)} files; resolved {ok}; unresolved {len(bad)}; other address forms counted, not checked: {other}')
for b in bad:
    print(f'   {b[0]}:{b[1]}  {b[2]}  [{b[3]}]  reason: ____')

print('== dups')
d1 = {k: v for k, v in SEC.items() if len(v) > 1}
d2 = {k: v for k, v in heads.items() if len(v) > 1}
print(f'   section numbers shared by files: {len(d1)}' + ''.join(f'\n     {k}: {[p.name for p in v]}' for k, v in d1.items()))
print(f'   subsection numbers occurring twice: {len(d2)}' + ''.join(f'\n     {k}: {v}' for k, v in d2.items()))

if '--reviews' in a:
    print('== reviews')
    n = 0
    for d in sorted((M / 'review').glob('C[0-9]*-*'), key=lambda p: int(re.match(r'C(\d+)', p.name).group(1))):
        reps = sorted(d.glob('REVIEW-REPORT*.md'))
        if not reps:
            continue
        n += 1
        st = d / 'SETTLEMENT.md'
        if not st.exists():
            print(f'   {d.name}: no SETTLEMENT.md'); continue
        s = st.read_text(encoding='utf-8')
        for m in re.finditer(r'\b([WF])-(\d+)\s*[–-]\s*(?:[WF]-)?(\d+)\b', s):  # ranges such as "W-11 – W-20"
            s += ' ' + ' '.join(f'{m.group(1)}-{k:02d}' for k in range(int(m.group(2)), int(m.group(3)) + 1))
        for r in reps:
            ids = sorted(set(re.findall(r'^\|\s*((?:W|F)-\d+)\b', r.read_text(encoding='utf-8'), re.M)))
            miss = [x for x in ids if not re.search(r'(?<![\w-])' + re.escape(x) + r'(?!\d)', s)]
            if miss:
                print(f'   {d.name}/{r.name}: {len(ids)} findings, no disposition found for {", ".join(miss)}')
    print(f'   window folders with a report checked: {n}')
