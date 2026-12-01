#!/usr/bin/env python3
"""Consistency of the v1.5 decision package with the candidate's statuses (the Governance Engineer, 2026-12-01).
Written before the package correction (TDD). Run from the lane root."""
import re, sys, pathlib
M = pathlib.Path(__file__).resolve().parents[1]
pkg = (M / 'RULEBOOK-v1.5-DECISION-PACKAGE.md').read_text()
rep = (M / 'RULEBOOK-v1.5-FINAL-CORRECTION-REPORT.md').read_text()
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)
lineA = pkg.split('**Line A')[1].split('**Line B')[0]
check('D1 Line A does not adopt element 15 (custody, D-T2)', 'elements 1–14 and 16–18' in lineA and '1–18' not in lineA, 'Line A adopts 1–18')
lineB = pkg.split('**Line B')[1].split('**Line C')[0]
check('D2 Line B keeps custody and D-T2 proposed', 'remain proposed' in lineB and 'adopted **as recorded practice**' not in lineB)
check('D3 score-before-stage-2 is a separate decision line', re.search(r'[Ss]core before stage 2.*approve', pkg) is not None)
row15 = [l for l in rep.split('\n') if l.startswith('| 15 |')]
check('D4 report §4 row 15 does not recommend adoption', bool(row15) and 'keep proposed' in row15[0], row15[0][:120] if row15 else 'no row')
print(f'\n{len(fails)} failing' if fails else '\nall checks pass'); sys.exit(1 if fails else 0)
