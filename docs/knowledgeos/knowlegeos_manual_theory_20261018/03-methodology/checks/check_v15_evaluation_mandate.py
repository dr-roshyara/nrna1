#!/usr/bin/env python3
"""Structure of the v1.5 methodology-evaluation mandate plan (the Governance Engineer, 2026-12-02).
Written before the plan (TDD, RED first). The plan evaluates v1.5; it changes no rule, drafts no v1.6
text, does not start R-INT-01 and does not touch the running span. It reuses existing evidence and
keeps one capability model and one gap register."""
import re, sys, pathlib
M = pathlib.Path(__file__).resolve().parents[1]
PLAN = M / 'V15-METHODOLOGY-EVALUATION-PLAN.md'
DEC = M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md'
REG = M / 'RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md'
RINT = M / 'PROPOSAL-R-INT-01-INTELLIGENCE-FIRST-RECONSTRUCTION.md'
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)

INSTR = ('"Work as Senior DDD architect and eks engineer. analyse what chatgpt wrote and follow prompt '
         'instructions and suggestions if you agree.I follow the writing. implementation is always tdd first '
         'approach.  if you dont agree,  then write your disagreements"')
d = DEC.read_text()
check('M1 decision addendum with the instruction verbatim',
      'v1.5 methodology-evaluation mandate' in d and INSTR in d.split('v1.5 methodology-evaluation mandate', 1)[-1])

check('M2 plan exists', PLAN.exists())
if not PLAN.exists():
    print(f'\n{len(fails)} failing'); sys.exit(1)
t = PLAN.read_text()

for n, phrase in [('no change to v1.5', 'v1.5 unchanged'), ('no v1.6 text', 'no v1.6 rule text'),
                  ('R-INT-01 not started', 'R-INT-01 not started'), ('running span untouched', 'running span untouched')]:
    check(f'M3 constraint stated: {n}', phrase in t)

for x in 'ABCDEFG':
    check(f'M4 deliverable {x} has a row with phase and inputs', bool(re.search(rf'^\| {x} \|[^\n]*\| P[123] \|', t, re.M)))

check('M5 disagreements section before the work', '## 1. Disagreements' in t and t.index('## 1. Disagreements') < t.index('## 4.'))
check('M6 one capability model: mapped to R-INT-01 §1b', 'R-INT-01 §1b' in t and all(
      k in t for k in ['Discovery', 'Understanding', 'Connection', 'Analysis and derivation', 'Integration', 'Self-correction']))
check('M7 one gap register: E and F act on the v1.6 register', 'RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md' in t and 'not a second register' in t)
check('M8 reuse map names the existing evidence', all(k in t for k in
      ['X-2 case analysis', 'X-3 evaluation', 'MEASUREMENT-PLAN-S0597-S0621.md', 'EXTRACTION-ASSESSMENT-PLAN-S0597-S0621.md', 'SPOT-CHECK']))
check('M9 classification vocabulary of the mandate §7', all(k in t for k in
      ['methodology weakness', 'missing intellectual capability', 'verification weakness', 'review weakness',
       'tool limitation', 'infrastructure limitation', 'measurement limitation', 'governance or coordination']))
check('M10 evidence grades', all(k in t for k in ['demonstrated', 'probable', 'hypothetical']))
check('M11 the C169 figure corrected (clock time, not extraction)', 'C169' in t and 'not extraction time' in t)
check('M12 labels used', all(re.search(rf'\[{l}\]', t) for l in 'VIUP'))
check('M13 progress table', '## 6. Progress' in t)
check('M14 no rule-text section', not re.search(r'^#+ .*(Rule text|Proposed wording|Draft text)', t, re.M | re.I))

check('M15 register revision line points to the plan', 'V15-METHODOLOGY-EVALUATION-PLAN.md' in REG.read_text())
check('M16 R-INT-01 records that it consumes the mandate\'s assessments', 'V15-METHODOLOGY-EVALUATION-PLAN.md' in RINT.read_text())

print(f'\n{len(fails)} failing' if fails else '\nall passed')
sys.exit(1 if fails else 0)
