#!/usr/bin/env python3
"""Check for the GE's time-per-stage note, C194-C199 (the Principal, 2026-12-04T06:17:30Z), written before the note.
T1 the note exists and states its decision, method, limits and that it changes no rule.
T2 every settled window C194-C198 has a table row; C199 has a row marked not settled.
T3 every minute figure in the table equals the figure recomputed here from STAGE-EVENTS.tsv and commit times.
T4 the note has a "## Tokens per span" section (the Principal, 2026-12-04) stating its weights as assumed and its source as local.
T5 only with --transcripts DIR (the local session-record folder, never committed): every weighted figure in that section's
   table equals the figure recomputed from the records; without it T5 is skipped and says so.
Usage: check_time_per_stage_note.py [--transcripts DIR]. Read-only. Exit 0 if all pass, 1 otherwise."""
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
# T4-T5: tokens per span
import json, collections
sec = t.split('## Tokens per span', 1)
if len(sec) < 2: fails.append('T4: "## Tokens per span" missing')
else:
    body = sec[1].split('\n## ', 1)[0]
    for need in ('assumed', 'local session records', 'output x5', 'cache writes x1.25', 'cache reads x0.1'):
        if need not in body: fails.append(f'T4: "{need}" missing in Tokens per span')
SPEC = {  # row label -> (session-record globs, since, until)
    'v1.5 Professor session': (['de6a5b46-602e-4732-8085-afc6fb1aa4aa.jsonl'], None, None),
    'v1.5 Professor agents': (['de6a5b46-602e-4732-8085-afc6fb1aa4aa/subagents/*.jsonl'], None, None),
    'v1.6 Professor session': (['6a6962d0-9416-4862-ab80-df84a8689d9d.jsonl'], None, '2026-12-04T07:20:46'),
    'v1.6 Professor agents': (['6a6962d0-9416-4862-ab80-df84a8689d9d/subagents/*.jsonl'], None, '2026-12-04T07:20:46'),
    'v1.6 verifiers V1 and V2': (['5efbc843-db06-4834-8413-0f6779d15e69/subagents/*.jsonl'], '2026-12-03T11:46', '2026-12-04T07:20:46'),
}
MATCH = {'v1.6 verifiers V1 and V2': r'SETTLEMENT VERIFIER|settlement verifier'}  # first user message of the agent
def weighted(globs, since, until, root, match=None):
    tot = 0.0
    for g in globs:
        for f in sorted(root.glob(g)):
            if match:
                head = open(f, encoding='utf-8', errors='replace').read(20000)
                if not re.search(match, head): continue
            seen = set()
            for line in open(f, encoding='utf-8', errors='replace'):
                if '"usage"' not in line: continue
                try: o = json.loads(line)
                except Exception: continue
                m = o.get('message') or {}; u = m.get('usage'); ts = o.get('timestamp', '')
                if not u or m.get('id') in seen or (since and ts < since) or (until and ts >= until): continue
                seen.add(m.get('id'))
                tot += (u.get('input_tokens') or 0) + 1.25 * (u.get('cache_creation_input_tokens') or 0) \
                       + 0.1 * (u.get('cache_read_input_tokens') or 0) + 5 * (u.get('output_tokens') or 0)
    return round(tot / 1e6, 1)
if '--transcripts' in sys.argv:
    root = pathlib.Path(sys.argv[sys.argv.index('--transcripts') + 1])
    for label, (globs, since, until) in SPEC.items():
        row = re.search(rf'^\| {re.escape(label)} \| ([\d.]+) M \|', t, re.M)
        if not row: fails.append(f'T5: no row "{label}"'); continue
        want = weighted(globs, since, until, root, MATCH.get(label))
        if abs(float(row.group(1)) - want) > 0.1: fails.append(f'T5: {label} note {row.group(1)} != recomputed {want}')
else:
    print('T5 skipped: no --transcripts DIR given')
print('\n'.join(fails) if fails else 'T1-T5 PASS' if '--transcripts' in sys.argv else 'T1-T4 PASS'); sys.exit(1 if fails else 0)
