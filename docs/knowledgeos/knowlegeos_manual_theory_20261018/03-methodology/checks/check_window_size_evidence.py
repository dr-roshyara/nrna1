#!/usr/bin/env python3
"""Check for the GE's window-size evidence note (the Principal's instruction 2026-12-04T08:10:52Z), written before it.
N1 the note exists; states its purpose, method, limits, that it changes no rule, and the route through v1.7 (V17-15).
N2 sources and lines per window: each table row equals the read log (rows logged from 2026-12-03, the v1.6 span).
N3 verifier V1 rows and rows in part: each table row equals the committed baseline note's V1 row (whose own check ties
   it to the verifier report and its sha256).
N4 every statistic the note states (correlations, the fit, the coefficient of variation) is recomputed from the
   note's own table and must match to 2 decimals.
N5 only with --transcripts DIR (the local session-record folder, never committed): each cycle's weighted tokens equal
   the figure recomputed by the baseline check's method (C199's cycle added: 06:40:19Z to 07:54:27Z).
Usage: check_window_size_evidence.py [--transcripts DIR]. Read-only; exit 0 if all pass."""
import csv, pathlib, re, statistics as st, sys
L = pathlib.Path(__file__).resolve().parents[2]
M = L / '03-methodology'
NOTE = M / 'WINDOW-SIZE-EVIDENCE-C194-C200-20261204.md'
BASE = (M / 'BASELINE-COST-QUALITY-C194-C198-20261204.md').read_text(encoding='utf-8')
WIN = {'C194': ['S0685', 'S0686', 'S0687', 'S0688', 'S0691'], 'C195': ['S0692', 'S0693', 'S0695', 'S0696', 'S0703'],
       'C196': ['S0706'], 'C197': ['S0707', 'S0708', 'S0709', 'S0710', 'S0711'],
       'C198': ['S0712', 'S0713', 'S0715', 'S0716', 'S0718'], 'C199': ['S0719', 'S0720'], 'C200': ['S0721', 'S0723']}
fails = []
if not NOTE.exists():
    print(f'N1 FAIL: {NOTE.name} not found'); sys.exit(1)
t = NOTE.read_text(encoding='utf-8')
for need in ('2026-12-04T08:10:52Z', '## Method', '## Limits', 'changes no rule', 'V17-15', 'v1.7'):
    if need not in t: fails.append(f'N1: "{need}" missing')
log = [r for r in csv.DictReader(open(L / 'tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv', encoding='utf-8'),
                                 delimiter='\t') if r['logged_utc'] >= '2026-12-03']
lines = {r['s_id']: int(r['lines']) for r in log}
# table: | Cn | sources | lines | tokens or — | V1 rows or — | V1 in part or — |
tab = {}
for m in re.finditer(r'^\| (C\d{3}) \| (\d+) \| ([\d,]+) \| ([\d.]+ M|—) \| (\d+|—) \| (\d+|—) \|', t, re.M):
    w, n, ln, tok, rows, fip = m.groups()
    tab[w] = (int(n), int(ln.replace(',', '')), None if tok == '—' else float(tok[:-2]),
              None if rows == '—' else int(rows), None if fip == '—' else int(fip))
for w, ss in WIN.items():
    if w not in tab: fails.append(f'N2: no table row for {w}'); continue
    if tab[w][:2] != (len(ss), sum(lines[s] for s in ss)):
        fails.append(f'N2: {w} note {tab[w][:2]} != read log {(len(ss), sum(lines[s] for s in ss))}')
    b = re.search(rf'^\| {w} \| V1 \| (\d+) \| (\d+) \|', BASE, re.M)
    want = (int(b.group(1)), int(b.group(2))) if b else (None, None)
    if tab[w][3:] != want: fails.append(f'N3: {w} V1 note {tab[w][3:]} != baseline {want}')
done = [w for w in WIN if w in tab and tab[w][2] is not None and tab[w][3] is not None]
Ln = [tab[w][1] for w in done]; T = [tab[w][2] for w in done]; S = [tab[w][0] for w in done]
P = [tab[w][4] / tab[w][3] for w in done]; R = [tab[w][3] for w in done]
sl, ic = st.linear_regression(Ln, T)
stats = {'r(tokens, lines)': st.correlation(Ln, T), 'r(tokens, sources)': st.correlation(S, T),
         'r(V1 rows, lines)': st.correlation(Ln, R), 'r(V1 share in part, lines)': st.correlation(Ln, P),
         'cv(tokens)': st.stdev(T) / st.mean(T), 'cv(lines)': st.stdev(Ln) / st.mean(Ln),
         'fit intercept (M)': ic, 'fixed share at mean lines': ic / (ic + sl * st.mean(Ln))}
for k, v in stats.items():
    m = re.search(re.escape(f'`{k} = ') + r'(-?[\d.]+)`', t)
    if not m: fails.append(f'N4: statistic "{k}" not stated as `{k} = x`'); continue
    if abs(float(m.group(1)) - round(v, 2)) > 0.005: fails.append(f'N4: {k} note {m.group(1)} != recomputed {v:.2f}')
if '--transcripts' in sys.argv:
    g = {'__file__': str(M / 'checks/check_cost_quality_baseline.py')}
    exec((M / 'checks/check_cost_quality_baseline.py').read_text().split('fails = []')[0], g)
    root = pathlib.Path(sys.argv[sys.argv.index('--transcripts') + 1])
    for w, a, b in g['CYC'] + [('C199', '2026-12-04T06:40:19', '2026-12-04T07:54:27')]:
        want = g['cycle_tokens'](root, a, b)
        if tab.get(w, (0, 0, None))[2] is None or abs(tab[w][2] - want) > 0.1:
            fails.append(f'N5: {w} tokens note {tab.get(w, (0, 0, None))[2]} != recomputed {want}')
else:
    print('N5 skipped: no --transcripts DIR given')
print('\n'.join(fails) if fails else ('N1-N5 PASS' if '--transcripts' in sys.argv else 'N1-N4 PASS'))
sys.exit(1 if fails else 0)
