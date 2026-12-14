# PBDIGIT-456 plan Rev 2.0 check (RV-20261214-15: R15-01 per D-640 (1), R15-02, R15-03 (a), R15-04; D-640 (3), (4) (a))
import sys
b = open('__REPO__/docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md', encoding='utf-8').read()
L = b.split('\n'); f = []
def need(c, m):
    if not c: f.append(m)
def sec(h, nxt):
    return b[b.index(h):b.index(nxt)] if h in b and nxt in b else ''
def row(prefix):
    r = [l for l in L if l.startswith(prefix)]
    return r[0] if len(r) == 1 else ''
need('**Rev 2.0**' in L[2], 'status not Rev 2.0')
r4 = row('| 4 |')
b_part = r4[r4.find('(b)'):r4.find('(c)')] if '(b)' in r4 and '(c)' in r4 else ''
need('only if the old path is absent' in b_part and 'both files' in b_part and 'D-640 (1)' in b_part, "R15-01: 4 (b)'s refusal path does not use the absent-only rule")
need('move the file back,' not in r4, 'R15-01: unconditional move-back still in 4 (b)')
t13 = row('| **T13')
need('(viii)' in t13 and '4 (a)' in t13 and '4 (b)' in t13, 'R15-01: no T13 sub-case for a commit in the 4 (a)-(b) window')
need('PF-14' in b and 'unconditional' in row('| **PF-14'), 'R15-01: no planted fault PF-14 (unconditional mv)')
s6 = sec('## 6 ·', '## 7 ·')
need('commit -a' in s6 and 'deletion' in s6, 'R15-01: commit -a deletion variant not among the risks')
# R15-02
need('**The allowlist, defined once' in sec('## 4 ·', '## 5 ·'), 'R15-02 (a): allowlist not defined once')
r3b = row('| 3b |')
need('index entry' in r3b and 'working file' in r3b, "R15-02 (a): 3b's handling of the old path not stated")
need('rollback succeeds' in r4 and 'rollback is refused' in r4, 'R15-02 (b): continuation after a 4 (c) refusal undefined')
# R15-03 (a)
s15 = sec('## 15 ·', '## 16 ·')
setnow = [l for l in s15.split('\n') if l.startswith('- **The set now:**')]
need(setnow and 'rev19_check.py' in setnow[0] and 'rev20_check.py' in setnow[0] and '`rev18_check.py` → `[]`' not in setnow[0], "R15-03 (a): §15 'The set now' stale")
need('the d627 PF-7 assertion pinned as by-design' not in b, 'R15-03 (a): §18 still says d627 PF-7 pinned')
need('PDGE routes Rev 1.8' not in b, "R15-03 (a): §8 item 1 still 'Rev 1.8'")
tr = sec('**Traceability:**', '## 9 ·')
need('D-636' in tr and 'D-640' in tr and 'RV-20261214-14' in tr and 'RV-20261214-15' in tr and 'Rev 12' in tr and 'e1c385d91' in tr, 'R15-03 (a): traceability stale')
# R15-04
need('case F' in r4 and 'T13' in r4, "R15-04: step 4's evidence claim not limited to cases shown")
need('constructed' in b, 'R15-04: case E not described as constructed')
# D-640 (4) (a): Q5 items in §8 item 3
s8 = sec('## 8 ·', '## 9 ·')
for k, m in [('pre-commit', 'pre-commit hook skipped'), ('this clone', 'clone-local ignore'), ('4 (b) and 4 (c)', 'window between 4 (b) and 4 (c)'),
             ('rollback', 'bounded rollback / refused rollback'), ('single-process', 'single-process evidence'), ('interim rule', 'reach of the interim rule')]:
    need(k in s8, f'D-640 (4) (a): §8 risk list lacks: {m}')
# D-640 (3)
need('D-640 (3)' in s6 and 'unreliable' in s6, 'D-640 (3): interim rule not listed as unreliable in §6')
need('rev20_check.py' in s15, 'rev20 check not in the set')
need('stage explicit paths' in b and 'No hook or `.gitignore` change' in b, 'interim rule / no-change statement lost')
print('\n'.join(f) or 'ALL GREEN'); print(len(f), 'failing'); sys.exit(1 if f else 0)
