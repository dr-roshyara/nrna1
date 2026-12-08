#!/usr/bin/env python3
"""GE generator of the per-file effort table for consolidation S0755-S0786 (the Principal's request after 2026-12-08T20:29:54Z), from git
and, with --transcripts DIR, the lane's session records (never committed). Writes M7-PER-FILE-EFFORT-S0755-S0786.tsv; with --check it
recomputes and compares instead. One row per book file (06-theory outside review/) changed between the consolidation's first commit and the
hold (2026-12-07T15:52:20Z to 2026-12-08T19:53:11Z). Columns: path; kind (copy/record: index, change log, summary, map, outline, register,
TODO, METHOD-VERSIONS; else claim section); lines now; commits; lines added; phases (by commit time: review, integration, proposal,
part 1-6); edit calls (Edit/Write naming the file); read calls (Read naming the file); shell mentions (Bash commands naming the file);
active time: "unknown" always. A file's active time is not recorded: sessions work on many files at once, and the Professor edits
mostly through shell scripts. Counts of calls are lower bounds (a shell command may read or edit a file without naming its path).
Usage: python3 -I 03-methodology/checks/m7_per_file_effort_s0755_s0786.py --transcripts DIR [--check]"""
import json, pathlib, re, sys, collections, subprocess
from datetime import datetime, timezone
L = pathlib.Path(__file__).resolve().parents[2]; REPO = L.parents[2]; P = 'docs/knowledgeos/knowlegeos_manual_theory_20261018/'
OUT = L / '03-methodology/M7-PER-FILE-EFFORT-S0755-S0786.tsv'
def ts(s): return datetime.fromisoformat(s.replace('Z', '+00:00')).astimezone(timezone.utc)
A, B = ts('2026-12-07T15:52:20Z'), ts('2026-12-08T19:53:11Z')
PH = [('review', 'e307b3ab1'), ('integration', '212898fba'), ('proposal', '940783f25'), ('part 1', '669e2fc43'), ('part 2', '9a51e4a49'),
      ('part 3', 'a38c216d8'), ('part 4', '4954766d5'), ('part 5', '8a6cfd7bb'), ('part 6', '006a98284'), ('end', 'bfd9c3da7')]
def git(*a): return subprocess.run(['git', *a], cwd=REPO, capture_output=True, text=True).stdout
pt = [(n, ts(git('log', '-1', '--format=%cI', h).strip())) for n, h in PH]
def phase(t): return next((pt[i][0] for i in range(len(pt) - 1) if pt[i][1] <= t < pt[i + 1][1]), '')
def key(p):
    m = re.search(r'06-theory/(.*)', p or '')
    return None if not m or '/review/' in m.group(1) else m.group(1)
def kind(k): return 'copy/record' if re.search(r'(\.00-index|\.99-change-log|SUMMARY|THEORY-MAP|BOOK-OUTLINE|CONCEPT-REGISTER|TODO|METHOD-VERSIONS)', k) else 'claim section'
com, add, phs = collections.Counter(), collections.Counter(), collections.defaultdict(set)
for blk in git('log', '--format=@@%cI', '--numstat', '--since=2026-12-07T15:00:00Z', '--until=2026-12-08T20:00:00Z', '--', P + '06-theory').split('@@')[1:]:
    head, *ls = blk.strip().splitlines(); t = ts(head)
    if not A <= t <= B: continue
    for l in ls:
        if l.count('\t') == 2:
            a, d, p = l.split('\t'); k = key(p)
            if k: com[k] += 1; add[k] += int(a) if a.isdigit() else 0; phs[k].add(phase(t))
reads, edits, bash = collections.Counter(), collections.Counter(), collections.Counter()
root = pathlib.Path(sys.argv[sys.argv.index('--transcripts') + 1])
PROF = ['98919b3e', '7a34d6e9', 'fd784931', 'd4cf1f4e', '695245ca', 'dd52a9cb', '535741d4', '8c6c85b1']
fs = [f for s in PROF + ['c865d76e'] for f in list(root.glob(s + '*.jsonl')) + list(root.glob(s + '*/subagents/*.jsonl'))]
for f in fs:
    for l in open(f, encoding='utf-8'):
        if '"tool_use"' not in l: continue
        try: j = json.loads(l)
        except Exception: continue
        if j.get('type') != 'assistant' or not A <= ts(j['timestamp']) <= B: continue
        for x in (j.get('message') or {}).get('content') or []:
            if not isinstance(x, dict) or x.get('type') != 'tool_use': continue
            i, n = x.get('input', {}), x.get('name')
            if n == 'Read' and key(i.get('file_path')): reads[key(i['file_path'])] += 1
            elif n in ('Edit', 'Write') and key(i.get('file_path')): edits[key(i['file_path'])] += 1
            elif n == 'Bash':
                for k in {key(p) for p in re.findall(r'06-theory/[^\s\'"`;|)]+', i.get('command', ''))} - {None}: bash[k] += 1
order = [n for n, _ in pt[:-1]]
rows = ['path\tkind\tlines now\tcommits\tlines added\tphases\tedit calls\tread calls\tshell mentions\tactive time']
for k in sorted(com, key=lambda k: (kind(k), -com[k], k)):
    f = L / '06-theory' / k; n = len(f.read_text(encoding='utf-8').splitlines()) if f.is_file() else 0
    rows.append('\t'.join(map(str, (k, kind(k), n, com[k], add[k], ', '.join(p for p in order if p in phs[k]), edits[k], reads[k], bash[k], 'unknown'))))
text = '\n'.join(rows) + '\n'
if '--check' in sys.argv:
    ok = OUT.read_text(encoding='utf-8') == text; print('PASS table equals recomputation' if ok else 'FAIL table differs'); sys.exit(0 if ok else 1)
OUT.write_text(text, encoding='utf-8'); print(f'{len(rows) - 1} rows written')
