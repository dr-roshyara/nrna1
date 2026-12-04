#!/usr/bin/env python3
"""Check for the GE's time-per-stage note, C194-C199 (the Principal, 2026-12-04T06:17:30Z), written before the note.
T1 the note exists and states its decision, method, limits and that it changes no rule.
T2 every settled window C194-C198 has a table row; C199 has a row marked not settled.
T3 every minute figure in the table equals the figure recomputed here from STAGE-EVENTS.tsv and commit times.
Read-only. Exit 0 if all pass, 1 otherwise."""
import subprocess, datetime as dt, re, pathlib, sys
L = pathlib.Path(__file__).resolve().parents[2]
R = L / '06-theory/manuscript/review'
NOTE = L / '03-methodology/ANALYSIS-TIME-PER-STAGE-C194-C199-20261204.md'
W = ['C194-S0685-S0691', 'C195-S0692-S0703', 'C196-S0706', 'C197-S0707-S0711', 'C198-S0712-S0718', 'C199-S0719-S0720']
def gt(p):
    o = subprocess.run(['git', 'log', '--diff-filter=A', '--format=%cI', '--', str(p)], capture_output=True, text=True, cwd=L).stdout.split()
    return dt.datetime.fromisoformat(o[-1]).astimezone(dt.timezone.utc) if o else None
def ev(d, pat):
    hits = []
    for l in open(R / d / 'STAGE-EVENTS.tsv', encoding='utf-8'):
        r = l.rstrip('\n').split('\t')
        if len(r) >= 3 and re.search(pat, r[0] + ' ' + r[1]) and re.match(r'\d{4}-', r[-1]):
            hits.append(dt.datetime.fromisoformat(r[-1].replace('Z', '+00:00')))
    return min(hits) if hits else None
def stamps(d):
    return [ev(d, r'^w10'), ev(d, r'^draft'), ev(d, r'^(brief1|step1)'), ev(d, r'^(review|step2) .*(received|saved)'),
            ev(d, r'^(settle|handoff)'), gt(R / d / 'VERIFIER-COMMISSION-V1.md'), gt(R / d / 'VERIFIER-REPORT-V1.md'),
            gt(R / d / 'VERIFIER-COMMISSION-V2.md'), gt(R / d / 'VERIFIER-REPORT-V2.md'), gt(R / d / 'SETTLEMENT.md')]
def minutes(d):
    s = stamps(d)
    out = [round((b - a).total_seconds() / 60) if a and b else None for a, b in zip(s, s[1:])]
    out.append(round((s[-1] - s[0]).total_seconds() / 60) if s[0] and s[-1] else None)
    return out
fails = []
if not NOTE.exists():
    print(f'T1 FAIL: {NOTE.name} not found'); sys.exit(1)
t = NOTE.read_text(encoding='utf-8')
for need in ('2026-12-04T06:17:30Z', '## Method', '## Limits', 'changes no rule'):
    if need not in t: fails.append(f'T1: "{need}" missing')
for d in W:
    w = d.split('-')[0]
    row = re.search(rf'^\| {w} \|(.*)\|\s*$', t, re.M)
    if not row: fails.append(f'T2: no row for {w}'); continue
    cells = [c.strip() for c in row.group(1).split('|')]
    if w == 'C199':
        if 'not settled' not in row.group(0): fails.append('T2: C199 row not marked "not settled"')
        continue
    want = minutes(d)
    got = [int(c) if re.fullmatch(r'-?\d+', c) else None for c in cells[:len(want)]]
    if got != want: fails.append(f'T3: {w} table {got} != recomputed {want}')
print('\n'.join(fails) if fails else 'T1-T3 PASS'); sys.exit(1 if fails else 0)
