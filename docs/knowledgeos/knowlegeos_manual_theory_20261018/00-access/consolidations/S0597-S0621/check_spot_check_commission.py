#!/usr/bin/env python3
"""Check of the spot-check commission draft (the GE's six reported faults, 2026-12-02).
Written before the correction (RED first). Exit 0 = all pass."""
import pathlib, re, sys

HERE = pathlib.Path(__file__).resolve().parent
T = (HERE / 'SPOT-CHECK-COMMISSION-DRAFT.md').read_text(encoding='utf-8')
# The commission proper: everything before the corrections table, which quotes the old wording on purpose.
B = T.split('## D. Corrections to the first draft', 1)[0]
fails = []
def check(n, ok):
    print(('PASS ' if ok else 'FAIL ') + n)
    if not ok: fails.append(n)

check('K1 A1 states the trailer evidence and the recommended model',
      'Claude Opus 5.5' in T and 'Sonnet' in T and 'not on record in the files read' not in T)
check('K2 two stages: the list is handed back and saved before the sections are released',
      'Stage 1' in T and 'Stage 2' in T and re.search(r'saves? (it|the list)[^.]*sha256', T) is not None)
check('K3 no reading beyond the reconstruction and the claims', 'The rest of the section only where' not in B)
check('K4 the reviewer does not report its own time', 'Start and end time' not in T)
check('K5 REVIEWER-INSTRUCTIONS: what applies and what does not, stated', 'Applies' in T and 'Does not apply' in T)
check('K6 the GE, not the Professor, saves the reports', 'The Governance Engineer saves' in T)
check('K7 step 1a cited at L88-89; no shortened list of kinds',
      'L88–89' in B and 'L87–89' not in B and 'the rest of that list' not in B)
check('K8 still a draft, not dispatched; A1-A4 for decision', 'Not approved, not dispatched' in T and 'A1–A4' in T)
check('K9 frozen copies checked against the recorded hashes', 'SPOT-CHECK-DRAW.md' in T and 'sha256' in T)
check('K10 corrections recorded', '## D. Corrections to the first draft' in T)

print(f'\n{len(fails)} failing' if fails else '\nall passed')
sys.exit(1 if fails else 0)
