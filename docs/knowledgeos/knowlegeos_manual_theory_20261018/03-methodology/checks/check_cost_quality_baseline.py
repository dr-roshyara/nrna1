#!/usr/bin/env python3
"""Check for the GE's cost-and-quality baseline, C194-C198 (the Principal, 2026-12-04: "yes, write the baseline"), written before it.
B1 the note exists and states its purpose (judge the fresh-session practice of 2026-12-04T07:29:14Z), method, limits, and that it changes no rule.
B2 quality: for each verifier report, the phrases below occur in the committed report, its sha256 matches SHA256-VERIFIER-Vn.txt,
   and the note's table row carries the same rows / in-part / not-faithful numbers.
B3 only with --transcripts DIR (the local session-record folder, never committed): each settlement cycle's weighted tokens in the
   note equal the figure recomputed here (weights: input x1, cache writes x1.25, cache reads x0.1, output x5; assumed).
Usage: check_cost_quality_baseline.py [--transcripts DIR]. Read-only; exit 0 if all pass."""
import hashlib, json, pathlib, re, sys
L = pathlib.Path(__file__).resolve().parents[2]
R = L / '06-theory/manuscript/review'
NOTE = L / '03-methodology/BASELINE-COST-QUALITY-C194-C198-20261204.md'
# (window, verifier): (rows, in part, not faithful, [phrases that must occur in the report])
Q = {
 ('C194', 'V1'): (24, 4, 0, ['**Edits (24):**', 'faithful in part: **4**', 'not faithful: **0**']),
 ('C194', 'V2'): (5, 2, 0, ['Faithful: 3 (E-25, E-27, E-28).', 'Faithful in part: 2.', 'Not faithful: 0.']),
 ('C195', 'V1'): (38, 12, 0, ['**Edit rows (38):**', 'faithful in part 12', 'not faithful 0']),
 ('C195', 'V2'): (12, 4, 0, ['**X rows (12,', 'faithful in part 4', 'not faithful 0']),
 ('C196', 'V1'): (49, 15, 0, ['**Edit rows: 49.**', '| Faithful in part | 15 |', '| Not faithful | 0 rows |']),
 ('C196', 'V2'): (19, 4, 0, ['19 rows judged', '**4 faithful in part**', '**0 not faithful**']),
 ('C197', 'V1'): (84, 21, 0, ['**Edit rows:** 84', 'faithful in part 21', 'not faithful 0']),
 ('C197', 'V2'): (33, 7, 0, ['**Rows judged: 33 entries**', 'Faithful in part: 7', 'Not faithful: 0.']),
 ('C198', 'V1'): (63, 16, 0, ['Change-record rows judged: 63', 'Faithful in part: 16', 'Not faithful: 0.']),
 ('C198', 'V2'): (29, 2, 0, ['Rows X-01 to X-29', '2 faithful in part', '0 not faithful']),
 ('C199', 'V1'): (70, 19, 0, ['**Change-record rows:** 70', 'faithful in part 19', 'not faithful 0']),
}
DIRS = {'C194': 'C194-S0685-S0691', 'C195': 'C195-S0692-S0703', 'C196': 'C196-S0706', 'C197': 'C197-S0707-S0711',
        'C198': 'C198-S0712-S0718', 'C199': 'C199-S0719-S0720'}
# settlement cycles: v1.6 in force (11:46:11Z), then each settlement commit (UTC)
CYC = [('C194', '2026-12-03T11:46:11', '2026-12-03T13:52:29'), ('C195', '2026-12-03T13:52:29', '2026-12-03T17:46:35'),
       ('C196', '2026-12-03T17:46:35', '2026-12-03T19:07:38'), ('C197', '2026-12-03T19:07:38', '2026-12-03T22:21:35'),
       ('C198', '2026-12-03T22:21:35', '2026-12-04T06:40:19')]
GLOBS = [('6a6962d0-9416-4862-ab80-df84a8689d9d.jsonl', None), ('6a6962d0-9416-4862-ab80-df84a8689d9d/subagents/*.jsonl', None),
         ('5efbc843-db06-4834-8413-0f6779d15e69/subagents/*.jsonl', r'SETTLEMENT VERIFIER|settlement verifier')]
def cycle_tokens(root, since, until):
    tot = 0.0
    for g, match in GLOBS:
        for f in sorted(root.glob(g)):
            if match and not re.search(match, open(f, encoding='utf-8', errors='replace').read(20000)): continue
            seen = set()
            for line in open(f, encoding='utf-8', errors='replace'):
                if '"usage"' not in line: continue
                try: o = json.loads(line)
                except Exception: continue
                m = o.get('message') or {}; u = m.get('usage'); ts = o.get('timestamp', '')
                if not u or m.get('id') in seen or not (since <= ts < until): continue
                seen.add(m.get('id'))
                tot += (u.get('input_tokens') or 0) + 1.25 * (u.get('cache_creation_input_tokens') or 0) \
                       + 0.1 * (u.get('cache_read_input_tokens') or 0) + 5 * (u.get('output_tokens') or 0)
    return round(tot / 1e6, 1)
fails = []
if not NOTE.exists():
    print(f'B1 FAIL: {NOTE.name} not found'); sys.exit(1)
t = NOTE.read_text(encoding='utf-8')
for need in ('2026-12-04T07:29:14Z', '## Method', '## Limits', 'changes no rule', '## How the comparison is read'):
    if need not in t: fails.append(f'B1: "{need}" missing')
for (w, v), (rows, fip, nf, phrases) in Q.items():
    rep = R / DIRS[w] / f'VERIFIER-REPORT-{v}.md'
    body = rep.read_bytes()
    sha = (R / DIRS[w] / f'SHA256-VERIFIER-{v}.txt')
    if sha.exists() and hashlib.sha256(body).hexdigest() not in sha.read_text():
        fails.append(f'B2: {w} {v} sha256 does not match {sha.name}')
    for p in phrases:
        if p not in body.decode('utf-8'): fails.append(f'B2: {w} {v} report lacks "{p}"')
    row = re.search(rf'^\| {w} \| {v} \| (\d+) \| (\d+) \| (\d+) \|', t, re.M)
    if not row: fails.append(f'B2: no table row "| {w} | {v} |"'); continue
    if tuple(map(int, row.groups())) != (rows, fip, nf): fails.append(f'B2: {w} {v} note {row.groups()} != {(rows, fip, nf)}')
if '--transcripts' in sys.argv:
    root = pathlib.Path(sys.argv[sys.argv.index('--transcripts') + 1])
    for w, a, b in CYC:
        row = re.search(rf'^\| {w} cycle \| [^|]+ \| ([\d.]+) M \|', t, re.M)
        if not row: fails.append(f'B3: no row "| {w} cycle |"'); continue
        want = cycle_tokens(root, a, b)
        if abs(float(row.group(1)) - want) > 0.1: fails.append(f'B3: {w} cycle note {row.group(1)} != recomputed {want}')
else:
    print('B3 skipped: no --transcripts DIR given')
print('\n'.join(fails) if fails else ('B1-B3 PASS' if '--transcripts' in sys.argv else 'B1-B2 PASS')); sys.exit(1 if fails else 0)
