#!/usr/bin/env python3
"""Section quote check: every double-quoted string of one section, matched against the window's sources.

Promoted from the Professor's scratch checks (qcheck198.py, qcheck199.py; the Principal, 2026-12-04: "start with the
tooling"). Unlike corpus_quote_check.py, it needs no [Snnnn Lx] anchor after the quote: each quoted string is looked
for anywhere in the named sources, after normalisation (markup, escapes, curly quotes, blockquote marks and
whitespace removed). Read-only; prints counts and the UNMATCHED strings only (no source text).

An unmatched string is a CANDIDATE, not a finding: formulas, quotations of the book, ellipses and capture spans
between two quotations are expected classes; the user disposes of each.

Usage: python3 -I section_quote_check.py --section 08.193 --sources S0719,S0720 [--root LANE]
--root names the lane root (the folder holding 02-FILES.jsonl and 06-theory/), default this tool's lane; for tests.
Source paths are resolved from 02-FILES.jsonl by the tool (the user does not open it).
Exit: 0 always when it runs (unmatched strings are candidates); 2 on bad arguments or an unknown source.
"""
import json, pathlib, re, sys

if '-h' in sys.argv[1:] or '--help' in sys.argv[1:]:
    print(__doc__); sys.exit(0)
W = pathlib.Path(__file__).resolve().parents[2]
a = sys.argv[1:]
opt = {k: a[a.index(k) + 1] for k in ('--section', '--sources', '--root') if k in a and a.index(k) + 1 < len(a)}
if '--section' not in opt or '--sources' not in opt or not re.fullmatch(r'\d{2}\.\d+', opt['--section']):
    print('usage: --section NN.NNN --sources S0001,S0002  (section with its leading zero, sources comma-separated)')
    sys.exit(2)
srcs = [s.strip() for s in opt['--sources'].split(',') if s.strip()]
if any(not re.fullmatch(r'S\d{4}', s) for s in srcs):
    print('bad --sources (expected S0001,S0002 with commas):', opt['--sources']); sys.exit(2)
W = pathlib.Path(opt['--root']).resolve() if '--root' in opt else W
R = W.parents[2]  # corpus paths in 02-FILES.jsonl are relative to the repository root (an absolute path stands as is)
root = W / '06-theory/manuscript'
ch = opt['--section'].split('.')[0]
files = sorted((root / f'chapter_{ch}').glob(opt['--section'] + '-*.md'))
if len(files) != 1:
    print('section file not found uniquely:', opt['--section'], [f.name for f in files]); sys.exit(2)
paths = {o['source_id']: o['path'] for o in (json.loads(l) for l in open(W / '02-FILES.jsonl', encoding='utf-8'))}
missing = [s for s in srcs if s not in paths]
if missing:
    print('unknown source id(s):', ','.join(missing)); sys.exit(2)


def norm(t):
    t = (t.replace('**', '').replace('\\"', '"').replace('\\', '').replace('$', '')
          .replace('“', '"').replace('”', '"').replace('’', "'").replace('> ', ''))
    return re.sub(r'\s+', ' ', t).strip()


full = {s: norm(' '.join((R / paths[s]).read_text(encoding='utf-8').splitlines())) for s in srcs}
sec = files[0].read_text(encoding='utf-8')
qs = re.findall(r'(?<!\\)"((?:[^"\n\\]|\\.){6,400}?)(?<!\\)"', sec)
miss = sorted({q for q in qs if not any(norm(q) in full[s] for s in srcs)})
print(f'section {opt["--section"]} ({files[0].name[:60]}…); sources {",".join(srcs)}')
print(f'{len(qs)} quoted strings; {len(miss)} distinct not matched (candidates):')
for m in miss:
    print(' -', m[:150])
