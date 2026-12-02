#!/usr/bin/env python3
"""Workload measurement, phase A (MEASUREMENT-PLAN-S0597-S0621.md, fixed before measuring).
Reads from the session records ONLY: each entry's timestamp, its message id and usage, and its record
type/subtype (to count compactions). No message text, no tool input. Prints JSON."""
import json, glob, os, re, sys, datetime as dt, pathlib
LANE = pathlib.Path(__file__).resolve().parents[3]
REV = LANE / '06-theory' / 'manuscript' / 'review'
PROJ = pathlib.Path.home() / '.claude/projects/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1'
MAIN = {'v1.4+pilot (C157-C161)': 'b0d250d8-687', 'v1.5 (C162-C168)': '71a8c7a9-1fb'}
WIN = {'v1.4+pilot (C157-C161)': range(157, 162), 'v1.5 (C162-C168)': range(162, 169)}
TOL = 180  # seconds between a dispatch event and the reviewer record's first entry
def T(s): return dt.datetime.fromisoformat(s.replace('Z', '+00:00'))
def load(f):
    ents = []
    with open(f, errors='ignore') as h:
        for line in h:
            try: d = json.loads(line)
            except Exception: continue
            ts = d.get('timestamp')
            if not ts: continue
            m = d.get('message') if isinstance(d.get('message'), dict) else {}
            ents.append({'t': T(ts), 'id': m.get('id'), 'u': m.get('usage'),
                         'compact': d.get('type') == 'system' and d.get('subtype') == 'compact_boundary'})
    return sorted(ents, key=lambda e: e['t'])
def minutes(ents): return len({e['t'].replace(second=0, microsecond=0) for e in ents})
def tokens(ents):
    last = {}
    for e in ents:
        if e['u'] and e['id']: last[e['id']] = e['u']
    k = {'uncached input': 0, 'cache creation': 0, 'cache read': 0, 'output': 0}
    for u in last.values():
        k['uncached input'] += u.get('input_tokens', 0) or 0; k['cache creation'] += u.get('cache_creation_input_tokens', 0) or 0
        k['cache read'] += u.get('cache_read_input_tokens', 0) or 0; k['output'] += u.get('output_tokens', 0) or 0
    k['messages'] = len(last); return k
def events(n):
    d = next(REV.glob(f'C{n}-*'))
    rows = [l.split('\t') for l in (d / 'STAGE-EVENTS.tsv').read_text().splitlines()[1:] if l.count('\t') >= 2]
    return d.name, [(r[0], r[1], T(r[2].strip())) for r in rows]
out = {}
for span, pre in MAIN.items():
    f = next(p for p in PROJ.glob(pre + '*.jsonl')); sub = PROJ / f.stem / 'subagents'
    wins = {n: events(n) for n in WIN[span]}
    allev = [e for _, (nm, ev) in wins.items() for e in ev if e[0] != 'settle-cons']  # consolidation annotations are not window work
    a, b = min(e[2] for e in allev), max(e[2] for e in allev)
    M = load(f); inside = [e for e in M if a <= e['t'] <= b]; outside = [e for e in M if not (a <= e['t'] <= b)]
    disp = sorted([(e[2], nm, 'step1' if e[0].startswith('step1') else 'step2') for n, (nm, ev) in wins.items() for e in ev
                   if e[0] in ('step1', 'step1B', 'step2') and ('dispatch' in e[1].lower() or 'commission' in e[1].lower())])
    revs, unmatched = {}, []
    for sf in sorted(sub.glob('*.jsonl')) if sub.exists() else []:
        E = load(sf)
        if not E: continue
        # one record -> the dispatch nearest its first entry (within TOL); split only at a later dispatch of the SAME window
        near = [d for d in disp if abs((E[0]['t'] - d[0]).total_seconds()) <= TOL]
        if not near:
            unmatched.append({'first': E[0]['t'].isoformat(), 'last': E[-1]['t'].isoformat(), 'minutes': minutes(E), 'tokens': tokens(E)}); continue
        d0 = min(near, key=lambda d: abs((E[0]['t'] - d[0]).total_seconds()))
        later = [d for d in disp if d[1] == d0[1] and d[0] > d0[0] and E[0]['t'] <= d[0] <= E[-1]['t']
                 and any(abs((e['t'] - d[0]).total_seconds()) <= TOL for e in E)]
        ds = [d0] + later
        for i, d in enumerate(ds):
            lo = d[0].timestamp() - TOL if i == 0 else d[0].timestamp(); hi = ds[i + 1][0].timestamp() if i + 1 < len(ds) else 9e18
            part = [e for e in E if lo <= e['t'].timestamp() < hi]
            key = (d[1], d[2]); r = revs.setdefault(key, {'minutes': 0, 'tokens': None, 'records': 0})
            r['minutes'] += minutes(part); r['records'] += 1
            tk = tokens(part); r['tokens'] = tk if r['tokens'] is None else {k: r['tokens'][k] + tk[k] for k in tk}
    checks = {nm: sum(1 for e in ev if e[0] == 'check') for n, (nm, ev) in wins.items()}
    out[span] = {'main_record': f.name, 'interval': [a.isoformat(), b.isoformat()],
                 'wall_minutes': round((b - a).total_seconds() / 60),
                 'main_active_minutes': minutes(inside), 'main_tokens': tokens(inside),
                 'main_compactions': sum(e['compact'] for e in inside),
                 'main_outside_interval': {'active_minutes': minutes(outside), 'tokens': tokens(outside)},
                 'reviewers': {f'{k[0]}|{k[1]}': v for k, v in sorted(revs.items())},
                 'reviewer_records_unmatched': unmatched, 'check_runs': checks}
print(json.dumps(out, indent=1, default=str))
