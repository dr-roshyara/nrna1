#!/usr/bin/env python3
"""Restatement search and qualifier carry check for one section's settlement (run BEFORE the fidelity verifier).

Promoted from the Professor's hand searches (the Principal, 2026-12-04: "start with the tooling"). It looks in every
place that restates the section: the section file, its row in NN.00-index.md, every THEORY-MAP.md line naming it,
every change-log row naming it, and any --also file (the window's SETTLEMENT.md, W10-DEPENDENCY.md, WINDOW-NOTES.md).

Two checks, both read-only; flags are CANDIDATES, not findings:
  --phrase TEXT        (repeatable) a wording the settlement replaced: every remaining occurrence is listed.
  --carry ANCHOR=QUAL  (repeatable) wherever ANCHOR occurs, the same segment (text between top-level ';' of the
                       line; a ';' inside (…) or […] does not split)
                       must also contain QUAL, else flag. Several QUALs: ANCHOR=QUAL1|QUAL2 (any one suffices).
                       Example: --carry "value only for=ratio of counts" --carry "E10's licence=within §5.4 C4"
                       Make QUAL specific: any occurrence in the segment satisfies it, even in another clause.
  --file F             a file of such lines ("phrase: …" or "carry: ANCHOR=QUAL"), one per line, # comments.

Usage: python3 -I restatement_search.py --section 08.193 [--phrase …] [--carry …] [--file F] [--also PATH …] [--root LANE]
--root names the lane root (the folder holding 06-theory/), default this tool's lane; for tests.
Exit: 0 nothing flagged · 1 something flagged · 2 bad arguments.
"""
import pathlib, re, sys

if '-h' in sys.argv[1:] or '--help' in sys.argv[1:] or len(sys.argv) == 1:
    print(__doc__); sys.exit(0)
W = pathlib.Path(__file__).resolve().parents[2]
a = sys.argv[1:]
section, phrases, carries, also = None, [], [], []
i = 0
while i < len(a):
    k = a[i]; v = a[i + 1] if i + 1 < len(a) else None
    if v is None: print('missing value for', k); sys.exit(2)
    if k == '--section': section = v
    elif k == '--phrase': phrases.append(v)
    elif k == '--carry': carries.append(v)
    elif k == '--also': also.append(pathlib.Path(v))
    elif k == '--root': W = pathlib.Path(v).resolve()
    elif k == '--file':
        for line in pathlib.Path(v).read_text(encoding='utf-8').splitlines():
            line = line.strip()
            if not line or line.startswith('#'): continue
            kind, _, val = line.partition(':')
            (phrases if kind.strip() == 'phrase' else carries if kind.strip() == 'carry' else []).append(val.strip())
    else: print('unknown option', k); sys.exit(2)
    i += 2
T = W / '06-theory'
if not section or not re.fullmatch(r'\d{2}\.\d+', section):
    print('--section NN.NNN required (with its leading zero, e.g. 08.193)'); sys.exit(2)
carry = []
for c in carries:
    if '=' not in c: print('bad --carry (ANCHOR=QUAL):', c); sys.exit(2)
    anc, q = c.split('=', 1); carry.append((anc, [x for x in q.split('|') if x]))
ch = section.split('.')[0]
num = section.lstrip('0')                     # "8.193"
book = T / 'manuscript' / f'chapter_{ch}'
sec = sorted(book.glob(section + '-*.md'))
if len(sec) != 1: print('section file not found uniquely:', section); sys.exit(2)

# (label, path, line filter or None)
places = [('section', sec[0], None),
          ('index', book / f'{ch}.00-index.md', lambda l: l.startswith(f'| {num} |')),
          ('map', T / 'THEORY-MAP.md', lambda l: f'§{num},' in l or f'§{num})' in l or f'§{num};' in l),
          ('change-log', book / f'{ch}.99-change-log.md', lambda l: f'**§{num}**' in l)]
places += [(p.name, p, None) for p in also]

def segments(line):
    """Split at top-level ';' only: a ';' inside (…) or […] belongs to a citation, not a segment boundary."""
    out, depth, cur = [], 0, []
    for c in line:
        depth += c in '([' ; depth -= c in ')]' and depth > 0
        if c == ';' and depth == 0: out.append(''.join(cur)); cur = []
        else: cur.append(c)
    return out + [''.join(cur)]


flags = 0
for label, path, keep in places:
    if not path.exists(): print(f'## {label}: {path} not found'); flags += 1; continue
    lines = path.read_text(encoding='utf-8').split('\n')
    sel = [(n, l) for n, l in enumerate(lines, 1) if keep is None or keep(l)]
    out = []
    for p in phrases:
        for n, l in sel:
            c = l.count(p)
            if c: out.append(f'  PHRASE "{p}" ×{c} at L{n}')
    for anc, quals in carry:
        for n, l in sel:
            for seg in segments(l):
                if anc in seg and not any(q in seg for q in quals):
                    j = seg.find(anc)
                    out.append(f'  CARRY  "{anc}" without "{"|".join(quals)}" at L{n}: …{seg[max(0, j - 80):j + len(anc) + 80].strip()}…')
    print(f'## {label} ({path.name}; {len(sel)} line(s) in scope): {len(out)} flag(s)')
    for o in out: print(o)
    flags += len(out)
print(f'total flags: {flags} (candidates; dispose of each)')
sys.exit(1 if flags else 0)
