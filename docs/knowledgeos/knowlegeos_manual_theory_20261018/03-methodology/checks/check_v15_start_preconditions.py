#!/usr/bin/env python3
"""Start gate for the Professor's S0597 span under Rulebook v1.5 (the Governance Engineer, 2026-12-01).
Written before approval and synchronisation (TDD): it must FAIL until the Principal's approval act is recorded and
the records are synchronised, and PASS only then. It never starts anything; it reports the blocking conditions.
Run from the lane root: python3 -I 03-methodology/checks/check_v15_start_preconditions.py"""
import csv, re, sys, pathlib

LANE = pathlib.Path(__file__).resolve().parents[2]
M = LANE / '03-methodology'
REC = (M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md').read_text()
fails = []
def gate(name, ok, why=''):
    print(('PASS ' if ok else 'BLOCK ') + name + ('' if ok else f' — {why}'))
    if not ok: fails.append(name)

# P1 the final correction report and the Principal's approval act
gate('P1a final correction report present', (M / 'RULEBOOK-v1.5-FINAL-CORRECTION-REPORT.md').exists())
appr = re.search(r'^## Addendum (\S+Z): Rulebook v1\.5 approved', REC, re.M)
gate('P1b approval act recorded in the decision record', bool(appr), 'no addendum "Rulebook v1.5 approved"')
# P2 the approved text exists, marked APPROVED
v15 = M / 'RULEBOOK-v1.5.md'
gate('P2 approved text RULEBOOK-v1.5.md present and marked APPROVED',
     v15.exists() and re.search(r'\| Status \| \*\*APPROVED\*\*', v15.read_text() if v15.exists() else ''), 'no approved text')
# P3 traceability synchronised: no element left "proposed by v1.5"
rows = list(csv.DictReader((M / 'RULEBOOK-v1.5-TRACEABILITY.tsv').open(), delimiter='\t'))
keep = set()
if appr:
    entry = REC[appr.start():].split('\n## Addendum')[0]
    m = re.search(r'Still proposed: ([^\n.]+)', entry)
    if m: keep = {x.strip() for x in m.group(1).split(',')}
left = [r['id'] for r in rows if r['status_in_v15'] == 'proposed by v1.5' and r['id'] not in keep]
gate('P3 matrix synchronised (no element still "proposed by v1.5")', not left, f'{len(left)} rows still proposed')
# P4 reviewer instructions amended
ri = (M / 'REVIEWER-INSTRUCTIONS.md').read_text()
need = ['§2 step 1a', 'home misapplied', 'Part B', 'unhomed', 'second blind inventory']
gate('P4 REVIEWER-INSTRUCTIONS.md carries amendments A1–A5', all(k in ri for k in need), ', '.join(k for k in need if k not in ri))
# P5/P6 the index retired; v1.4 not current
ix = (M / 'WORKING-INSTRUCTIONS-IN-FORCE.md').read_text()
gate('P5 the index of working instructions marked superseded by v1.5', 'superseded by Rulebook v1.5' in ix, 'index still current')
gate('P6 v1.4 no longer shown as in force', '| Rulebook | v1.4 in force' not in ix, 'index still says v1.4 in force')
# P7 S0597 authorised separately
gate('P7 S0597 authorisation recorded', bool(re.search(r'^## Addendum \S+Z: .*S0597 authorised', REC, re.M)), 'no S0597 authorisation addendum')
# P8 experiments: each active only by its own line
for x in ('X-1', 'X-2', 'X-3'):
    dec = re.search(rf'^## Addendum \S+Z: .*{x} (approved|not approved)', REC, re.M)
    gate(f'P8 {x} explicitly decided (approved or not)', bool(dec), f'no decision line for {x}')
print(f'\n{len(fails)} blocking — do not start the Professor' if fails else '\nall preconditions met')
sys.exit(1 if fails else 0)
