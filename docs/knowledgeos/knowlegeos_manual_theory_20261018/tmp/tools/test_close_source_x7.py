#!/usr/bin/env python3
"""Test for close_source.py --window (Rulebook v1.7 §3, the window, and §13 X-7, C-05, V17-15; synchronisation decision
2026-12-04T16:50:09Z, target S10). Written before the tool.

Usage: test_close_source_x7.py <scratch dir>

close_source.py --window S…,S… [--x7] [--series] is read-only: it counts the window's sources and their lines (each source's
file reached through CORPUS-ALLOWED.tsv; lines = str.splitlines() of the file) and reports against the limits of §3:
  standard: at most 5 sources within about 4,000 lines; with --series (a coherent series of short documents) up to 10 within
            the same 4,000;
  --x7 (only while X-7 runs, by its own approval line): at most 8 within about 6,000 lines; with --series up to 10 within 6,000.
Output names the limits applied, the count and the total, and WITHIN or OVER (with the reason: count, lines or both).
Exit 0 within, 1 over, 2 for a refused list (malformed, a source not on the allowed list or excluded: never opened).
The added sources (at most 3, logged search) are not counted here: §3 counts them separately.
Cases:
 (1) standard, 2 small sources: WITHIN, limits "at most 5" and "about 4,000", exit 0; total as the test counts it
 (2) standard, 6 small sources: OVER (count), exit 1
 (3) --x7, the same 6: WITHIN, limits "at most 8" and "about 6,000"
 (4) --x7, 9 small sources: OVER (count); (5) --x7 --series, the same 9: WITHIN (up to 10)
 (6) --series, 11 small sources: OVER (count)
 (7) standard, one source of 4,566 lines (S2415): OVER (lines); (8) --x7, the same: WITHIN
 (9) --x7, one source of 7,189 lines (S2783): OVER (lines)
 (10) a source not on the allowed list (S0689): refused, exit 2; (11) a malformed list: refused, exit 2
 (12) read-only: the read log is byte-identical before and after
"""
import hashlib, pathlib, subprocess, sys, csv

if len(sys.argv) != 2 or sys.argv[1] in ('-h', '--help'):
    print(__doc__); sys.exit(0)
W = pathlib.Path(__file__).resolve().parents[2]; REPO = W.parents[2]
TOOL = W / 'tmp/tools/close_source.py'
LOG = W / 'tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv'
PATHS = {r['source_id']: r['path'] for r in csv.DictReader(open(W.parent / 'knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv',
                                                                 encoding='utf-8'), delimiter='\t')}
def lines(sids): return sum(len((REPO / PATHS[s]).read_text(encoding='utf-8', errors='replace').splitlines()) for s in sids)
def run(*a): return subprocess.run(['python3', '-I', str(TOOL), '--window', *a], cwd=W, capture_output=True, text=True)
S = [f'S{i:04d}' for i in range(1, 12)]
before = hashlib.sha256(LOG.read_bytes()).hexdigest()
fails = []
def case(lab, p, code, *must):
    out = p.stdout + p.stderr
    if p.returncode != code: fails.append(f'{lab}: exit {p.returncode}, expected {code}: {out.strip()[:200]!r}')
    for m in must:
        if m not in out: fails.append(f'{lab}: output lacks {m!r}')
p = run(','.join(S[:2])); case('(1) standard 2', p, 0, 'WITHIN', 'at most 5', 'about 4,000', f'{lines(S[:2])} lines')
case('(2) standard 6', run(','.join(S[:6])), 1, 'OVER', 'count')
case('(3) x7 6', run(','.join(S[:6]), '--x7'), 0, 'WITHIN', 'at most 8', 'about 6,000', 'X-7')
case('(4) x7 9', run(','.join(S[:9]), '--x7'), 1, 'OVER', 'count')
case('(5) x7 series 9', run(','.join(S[:9]), '--x7', '--series'), 0, 'WITHIN', 'up to 10')
case('(6) series 11', run(','.join(S[:11]), '--series'), 1, 'OVER', 'count')
case('(7) standard S2415', run('S2415'), 1, 'OVER', 'lines', f'{lines(["S2415"])} lines')
case('(8) x7 S2415', run('S2415', '--x7'), 0, 'WITHIN')
case('(9) x7 S2783', run('S2783', '--x7'), 1, 'OVER', 'lines')
case('(10) not allowed', run('S0001,S0689'), 2, 'S0689')
case('(11) malformed', run('S0001;S0002'), 2)
if hashlib.sha256(LOG.read_bytes()).hexdigest() != before: fails.append('(12) the read log changed')
for f in fails: print('FAIL', f)
print('all 12 cases pass' if not fails else f'{len(fails)} failure(s)')
sys.exit(1 if fails else 0)
