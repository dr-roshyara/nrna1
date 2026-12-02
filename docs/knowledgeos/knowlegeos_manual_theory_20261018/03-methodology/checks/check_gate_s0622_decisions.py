#!/usr/bin/env python3
"""The Principal's decisions at the S0622-S0647 consolidation gate (addendum 2026-12-02T13:01:12Z).
Written before the records (RED first). Tests presence, labels and limits; not correctness."""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parents[1]
LANE = M.parent
DEC = (M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md').read_text(encoding='utf-8')
PLAN = (M / 'MEASUREMENT-PLAN-S0597-S0621.md').read_text(encoding='utf-8')
PKG = LANE / '00-access/consolidations/S0597-S0621/SPOT-CHECK/FINDINGS-PACKAGE-FOR-S0622-S0647.md'
NOTE = M / 'PROVENANCE-NOTE-f73a14278.md'
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)
H = 'decisions at the S0622–S0647 consolidation gate'
seg = DEC.split(H, 1)[-1] if H in DEC else ''
check('G1 the five decisions recorded verbatim', all(s in seg for s in [
    '1. **Phase B measurement: YES**', '2. **X-2: KEEP UNCHANGED**', '3. **Spot-check findings:**',
    '4. **Commit f73a14278:**', '5. **Consolidation S0622–S0647: AUTHORISED**',
    'Do not communicate with the Professor until I have reviewed and authorised the findings package.']))
check('G2 phase B fixed in the measurement plan before measuring: tool name and file_path only, sessions named',
      '## 4. Phase B' in PLAN and 'tool name' in PLAN and 'file_path' in PLAN and 'no other argument' in PLAN
      and 'no tool output' in PLAN and '52b12e1f' in PLAN and 'classification unchanged' in PLAN)
check('G3 phase B yield and the Bash limit stated', 'Bash' in PLAN and 'name only' in PLAN)
p = PKG.read_text(encoding='utf-8') if PKG.exists() else ''
check('G4 package: B5, B7, C1, C4 as substantiated findings with evidence', all(re.search(rf'^### {k}\b', p, re.M) for k in ['B5', 'B7', 'C1', 'C4']) and p.count('cause 2, established for this case') >= 4)
check('G5 package: B4 separate, probable, not an established finding', re.search(r'^## .*B4.*probable', p, re.M) is not None and 'not an established finding' in p)
check('G6 package: [I] and unresolved cases held back, named', all(k in p for k in ['B16', 'C2', 'C3', 'D1', 'D2', 'B9']) and 'held back' in p)
check('G7 package not sent; for the Principal\'s review', 'not sent to the Professor' in p and 'Principal\'s review' in p)
n = NOTE.read_text(encoding='utf-8') if NOTE.exists() else ''
check('G8 correction note: commit, subject, three files, provenance, no rewrite, mechanism a hypothesis',
      'f73a14278' in n and 'D-476' in n and n.count('C183-S0644/') == 3 and 'no history rewrite' in n
      and 'hypothesis' in n and 'does not represent' in n)
check('G9 X-2: traceability, not semantic verification, stated in the decision record and C2',
      'not evidence that the resulting text is correct' in seg)
print(f'\n{len(fails)} failing' if fails else '\nall passed')
sys.exit(1 if fails else 0)
