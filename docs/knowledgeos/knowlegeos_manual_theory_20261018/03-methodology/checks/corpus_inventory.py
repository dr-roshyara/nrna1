#!/usr/bin/env python3
"""GE corpus inventory (the Principal's instruction recorded at 2026-12-08T21:24:27Z, §3). Mechanical, read-only: it reads the lane's
index and lists and prints every figure of CORPUS-INVENTORY-20261208.md as `name = value`; with --check it compares them with the report.
Sources: 02-FILES.jsonl (the index: order and S-IDs); ../knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv (the allowed list,
which close_source.py loads); EXCLUDED-CORPUS.tsv (subtracted from the allowed list by close_source.py); INCLUDED-CORPUS.tsv (a record of
the F-series, changes no tool); tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv (the read log). The reading position is the held
window's last source, S0786 (S0787 closed). Read = a read-log row with depth "full" for that S-ID (any time, in or out of order).
Reconciliation (2026-12-08T21:38:28Z): the allowed list and the index are also compared by S-ID, because close_source.py matches by path.
Usage: python3 -I 03-methodology/checks/corpus_inventory.py [--check]"""
import collections, csv, json, pathlib, re, sys
W = pathlib.Path(__file__).resolve().parents[2]
rd = lambda p: list(csv.DictReader(open(p, encoding='utf-8'), delimiter='\t'))
idx = [json.loads(l) for l in open(W / '02-FILES.jsonl', encoding='utf-8') if l.strip()]
al = rd(W.parent / 'knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv')
al2 = W.parent / 'knowledgeos_theory_extraction_chatgpt_20261127/batches/CORPUS-ALLOWED.tsv'
ex = rd(W / 'EXCLUDED-CORPUS.tsv'); inc = rd(W / 'INCLUDED-CORPUS.tsv'); log = rd(W / 'tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv')
P = {r['source_id']: r['path'] for r in idx}; order = [r['source_id'] for r in idx]
alp = {r['path'] for r in al}; exp = {r['path'] for r in ex}
allowed = [s for s in order if P[s] in alp]; eff = [s for s in allowed if P[s] not in exp]
full = {r['s_id'] for r in log if r['depth'] == 'full'}; anyread = {r['s_id'] for r in log}
pos = order.index('S0786')
before = [s for s in eff if order.index(s) <= pos]; after = [s for s in eff if order.index(s) > pos]
v = collections.OrderedDict()
v['index rows'] = len(idx); v['index distinct S-IDs'] = len(set(order)); v['index first'] = order[0]; v['index last'] = max(order)
v['index status CONTENT'] = sum(r['status'] == 'CONTENT' for r in idx); v['index status FIREWALL-LIMITED'] = sum(r['status'] == 'FIREWALL-LIMITED' for r in idx)
v['allowed rows'] = len(al); v['allowed distinct paths'] = len(alp); v['allowed distinct S-IDs'] = len({r['source_id'] for r in al})
v['allowed disk not match'] = sum(r['disk'] != 'match' for r in al)
v['allowed second copy identical'] = int(al2.read_bytes() == (W.parent / 'knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv').read_bytes())
v['allowed paths not in index'] = len(alp - set(P.values())); v['index paths not allowed'] = len(set(P.values()) - alp)
v['excluded rows'] = len(ex); v['excluded distinct'] = len(exp); v['excluded also allowed'] = len(exp & alp)
v['governing set (allowed minus excluded, in index)'] = len(eff)
v['governing read full'] = sum(s in full for s in eff); v['governing read other depth only'] = sum(s in anyread and s not in full for s in eff)
v['governing up to S0786'] = len(before); v['governing up to S0786 not read full'] = sum(s not in full for s in before)
v['governing after S0786'] = len(after); v['governing after S0786 read full (out of order)'] = sum(s in full for s in after)
v['governing after S0786 remaining'] = sum(s not in full for s in after)
v['included rows'] = len(inc); v['included distinct F-IDs'] = len({r['F_id'] for r in inc})
v['included S-series sources'] = sum(r['relation'] == 'S-series source' for r in inc); v['included identical copies'] = sum(r['relation'] != 'S-series source' for r in inc)
v['included S-IDs in governing set'] = len({r['S_id'] for r in inc if r['relation'] == 'S-series source'} & set(eff))
# reconciliation by S-ID (instruction 2026-12-08T21:38:28Z, §4): the allowed list and the index share S-IDs; paths can differ
aid = {r['source_id']: r['path'] for r in al}; exid = {r['source_id'] for r in ex}
renamed = sorted(s for s, q in aid.items() if s in P and P[s] != q)
v['allowed S-IDs in index'] = len(set(aid) & set(order)); v['allowed S-IDs with another index path'] = len(renamed)
v['allowed S-IDs with another index path, list'] = ' '.join(renamed)
v['allowed renamed: index path exists on disk'] = sum((W.parents[2] / P[s]).exists() for s in renamed)
v['allowed renamed: allowed path exists on disk'] = sum((W.parents[2] / aid[s]).exists() for s in renamed)
v['excluded S-IDs on allowed list'] = len(exid & set(aid)); v['excluded S-IDs in index'] = len(exid & set(order))
v['rule set by S-ID (allowed minus excluded)'] = len(set(aid) - exid)
v['rule set by S-ID, read full'] = len((set(aid) - exid) & full)
v['rule set by S-ID after S0786'] = sum(order.index(s) > pos for s in set(aid) - exid if s in order)
v['skim-only up to S0786, list'] = ' '.join(s for s in before if s not in full)
v['read-log rows'] = len(log); v['read-log distinct S-IDs'] = len(anyread); v['read-log S-IDs not in index'] = len(anyread - set(order))
R = W / '03-methodology/CORPUS-INVENTORY-20261208.md'
if '--check' in sys.argv:
    t = R.read_text(encoding='utf-8'); bad = [k for k, x in v.items() if f'`{k} = {x}`' not in t]
    print('PASS every figure matches' if not bad else f'FAIL {bad}'); sys.exit(1 if bad else 0)
for k, x in v.items(): print(f'`{k} = {x}`')
