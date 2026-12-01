#!/usr/bin/env python3
"""Test for qualifier_check.py on a synthetic book (no corpus, no real book file is read).

Usage: test_qualifier_check.py <scratch dir>     (writes a tiny book under <scratch dir>, runs the tool on it)
Section numbers appear in both forms the book uses (index "| 8.1 |", citations "§8.01" and "§8.1").
Cases: (1) the C-04 pattern: a header "[Ded, with an Int step]" restated without "Int step" in the index row and
the map line (R flags expected); (2) a header qualifier "in form for items" absent from the closing verdict (H);
(3) a restatement that keeps the qualifier (no flag for it); (4) a claim-level citation elsewhere without the
qualifier and without topical overlap (C); (5) a header with no restrictive qualifier (not listed)."""
import pathlib, subprocess, sys

if len(sys.argv) != 2 or sys.argv[1] in ('-h', '--help'):
    print(__doc__); sys.exit(0)
R = pathlib.Path(sys.argv[1]) / 'qc-test-root'
M = R / '06-theory' / 'manuscript'
(M / 'chapter_08').mkdir(parents=True, exist_ok=True)
(M / 'SUMMARIES').mkdir(parents=True, exist_ok=True)
(M / 'chapter_08' / '08.01-sample.md').write_text('\n'.join([
    '# 8.1 Sample', '', '## 8.1.3 Claims', '',
    '**C1. Producers\' entries kept side by side, agreed in form for items [Ded, with an Int step]; the evaluator ordering acts by time (Src; Int).**',
    '- *Entries.* Entries stay side by side under the contested class. *Agreed.*', '',
    '**C2. A ledger with no qualifier at all (Src).**', '- *Ledger.* Nothing. *A record.*', '']), encoding='utf-8')
(M / 'chapter_08' / '08.02-other.md').write_text('\n'.join([
    '# 8.2 Other', '', '- As §8.01 C1 says, the weather is fine.', '']), encoding='utf-8')
(M / 'chapter_08' / '08.00-index.md').write_text(
    '| 8.1 | `08.01-sample.md` | producers\' entries kept side by side, agreed in form for items [Ded] |\n', encoding='utf-8')
(R / '06-theory' / 'THEORY-MAP.md').write_text(
    '- **Window X** (§8.1): producers\' entries kept side by side, agreed for items [Ded].\n'
    '- **Window Y** (§8.01): producers\' entries kept side by side, agreed in form for items [Ded, with an Int step].\n',
    encoding='utf-8')
(M / 'SUMMARIES' / '08.SUMMARY.md').write_text('- **§8.01** a sample.\n', encoding='utf-8')
tool = pathlib.Path(__file__).resolve().parent / 'qualifier_check.py'
out = subprocess.run(['python3', '-I', str(tool), '--root', str(R), '--section', '08.01'],
                     capture_output=True, text=True).stdout
rows = [l for l in out.split('\n') if l.startswith('| ') and not l.startswith('| Kind') and not l.startswith('|---')]
def has(kind, key, where):
    return any(r.startswith(f'| {kind} ') and f'| {key} |' in r and where in r for r in rows)
checks = [
    ('C-04 index row lacks "Int step"', has('R', 'Int step', '08.00-index.md:1')),
    ('C-04 map line X lacks "Int step"', has('R', 'Int step', 'THEORY-MAP.md:1')),
    ('map line X lacks "in form"', has('R', 'in form', 'THEORY-MAP.md:1')),
    ('map line Y keeps every key (no flag)', not any('THEORY-MAP.md:2' in r for r in rows)),
    ('header "in form" absent from the closing verdict', has('H', 'in form', 'header')),
    ('citation in 08.02 without qualifier and overlap', has('C', 'in form, Int step, for items', '08.02')),
    ('C2 (no qualifier) not listed', 'C2' not in out.split('Qualified claims:')[1].split('.')[0]),
]
bad = [n for n, ok in checks if not ok]
for n, ok in checks:
    print(('PASS ' if ok else 'FAIL ') + n)
if bad:
    print(out); sys.exit(1)
print('all passed')
