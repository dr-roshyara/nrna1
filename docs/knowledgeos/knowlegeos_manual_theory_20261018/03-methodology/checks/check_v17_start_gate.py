#!/usr/bin/env python3
"""Start gate of Rulebook v1.7 (synchronisation target S13; the Principal's decisions 2026-12-04T16:50:09Z and 17:10:54Z).
Run before the first source of S0724 is started. Read-only. Every gate must pass; until then reading holds (Q5, 13:49:20Z).
G1 the consolidation S0685-S0723 is settled: SETTLEMENT.md committed (20f32a948) and BOOK-OUTLINE's S0675 row reads settled
G2 synchronisation complete: checks/check_v17_sync_targets.py passes (S1-S14)
G3 synchronisation confirmed in the decision record: an addendum "v1.7 synchronisation confirmed"
G4 the A6 test reported: RULEBOOK-v1.7-A6-TEST.md exists, names the five S0651 disagreements and two coders, and states a result
   (an activation condition of A6, decided 2026-12-04T11:43:59Z)
G5 v1.7 activated by the Principal: a decision-record addendum whose heading names v1.7's activation and S0724
G6 RULEBOOK-v1.7.md's Status row says it is in force (activated), and RULEBOOK-v1.6.md's says superseded
G7 the reading position is S0723 with S0724 next, and no source started since the settlement (2026-12-04) is open; older open
   reads are listed as a note (S0155, started 2026-10-24, found when the gate was first run: a record anomaly, carried)
Usage: python3 -I 03-methodology/checks/check_v17_start_gate.py [--scratch DIR]"""
import pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent; L = M.parent
SCR = sys.argv[sys.argv.index('--scratch') + 1] if '--scratch' in sys.argv else '/tmp'
def t(p): p = pathlib.Path(p); return p.read_text(encoding='utf-8') if p.exists() else ''
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True, text=True)
def py(*a): return subprocess.run(['python3', '-I', *a], cwd=L, capture_output=True, text=True)
DR = t(M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md')
heads = re.findall(r'^## Addendum .*$', DR, re.M)
R = []
def ck(c, ok, lab): R.append((c, bool(ok), lab))
rel = 'docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/SETTLEMENT.md'
ol = t(L / '06-theory/manuscript/BOOK-OUTLINE.md').split('\n')
ck('G1', git('cat-file', '-e', f'HEAD:{rel}').returncode == 0 and len(ol) > 221 and 'settled in stage 2, 2026-12-04' in ol[221], 'consolidation S0685-S0723 settled')
ck('G2', py('03-methodology/checks/check_v17_sync_targets.py', '--scratch', SCR).returncode == 0, 'synchronisation targets S1-S14 pass')
ck('G3', any('v1.7 synchronisation confirmed' in h for h in heads), 'synchronisation confirmed in the decision record')
a6 = t(M / 'RULEBOOK-v1.7-A6-TEST.md')
ck('G4', a6 and 'S0651' in a6 and 'five' in a6 and 'coder 1' in a6.lower() and 'coder 2' in a6.lower() and re.search(r'^## Result', a6, re.M), 'A6 test reported')
ck('G5', any(re.search(r'v1\.7.*activat|activat.*v1\.7', h) and 'S0724' in h for h in heads), 'v1.7 activated by the Principal, at S0724')
st7 = next((x for x in t(M / 'RULEBOOK-v1.7.md').split('\n') if x.startswith('| Status')), '')
st6 = next((x for x in t(M / 'RULEBOOK-v1.6.md').split('\n') if x.startswith('| Status')), '')
ck('G6', re.search(r'IN FORCE|ACTIVATED', st7) and 'SUPERSEDED' in st6.upper(), 'v1.7 in force; v1.6 superseded')
pos = py('tmp/tools/close_source.py', '--position').stdout
opn = re.findall(r'^\s+(S\d{4}) started (\S+)', py('tmp/tools/close_source.py', '--open').stdout, re.M)
new_open = [s for s, ts in opn if ts >= '2026-12-04']   # since the S0685-S0723 settlement
old_open = [f'{s} ({ts})' for s, ts in opn if ts < '2026-12-04']
ck('G7', 'reading position: S0723; next in order: S0724' in pos and not new_open,
   'reading position S0723, S0724 next, nothing open since the settlement' + (f'; note, older open reads (not blocking): {", ".join(old_open)}' if old_open else ''))
for c, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + c + ' ' + lab)
f = [c for c, ok, _ in R if not ok]; print('\nstart gate OPEN: S0724 may start' if not f else f'\nstart gate CLOSED: {", ".join(f)}'); sys.exit(1 if f else 0)
