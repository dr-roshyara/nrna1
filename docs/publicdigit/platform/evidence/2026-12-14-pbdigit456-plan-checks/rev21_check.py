# PBDIGIT-456 plan Rev 2.1 check (RV-20261214-16: R16-01 per D-643 (1) fail-closed, R16-02, R16-03 (S1), O-1, O-2).
# Stale-line assertions are scoped to the WHOLE FILE (RV-16 R16-03's suggestion) unless a section is named.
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
need('**Rev 2.1**' in L[2], 'status not Rev 2.1')
s3 = sec('## 3 ·', '## 4 ·')
rr = row('| R |')
need(rr and 'D-643 (1)' in rr, 'R16-01: recovery (R) not a step of its own under D-643 (1)')
need('`ln`' in rr and 'never overwrites' in rr and 'mv` over' not in rr.replace('never `mv` over', ''), 'R16-01: R does not put the aside file back by a non-overwriting link')
need('A[0:S0]' in rr and 'A[S0:]' in rr and '⊎' in rr, "R16-01: 'verify both multisets' not defined (aside after = aside before ⊎ re-created)")
need('journal' in rr and 'resume' in rr.lower() and 'truncate' in rr and 'S0' in rr, 'R16-01: resume after interruption not defined')
need('late' in rr and 'R6' in rr, 'R16-01: in-flight late write not handled')
need('regardless of the commit hold' in rr or 'whether or not the commit hold is kept' in rr, 'R16-01: R still relies on the commit hold')
need('then move it back' not in b and 'move the aside file back, verify the old file begins' not in b, "R16-01: Rev 2.0's overwriting 'move back' still in the plan")
s5 = sec('## 5 ·', '## 6 ·')
t13 = row('| **T13')
need('(viii-b)' in t13 and 'during R' in t13, 'R16-01: no T13 (viii) variant with a second commit during R')
need('PF-15' in s5 and 'PF-16' in s5 and 'PF-17' in s5, 'R16-01: planted faults PF-15..PF-17 (overwrite, blind resume, missed late write) missing')
s8 = sec('## 8 ·', '## 9 ·')
need('does not depend on it' not in s8 or 'since Rev 2.1' in s8, "R16-01: §8's 'does not depend on the hold' not corrected")
need('r-recovery' in b, 'R16-01: recovery evidence not filed/cited')
# R16-02
r4 = row('| 4 |')
need('re-created old-path file' in r4 and "X's line" in r4, 'R16-02: refused-rollback state omits the re-created old-path file')
need('<allowlist> <old path>' in r4 and 'git diff C2 X' in r4, 'R16-02: diagnostic omits the old path')
need('between (b) and (c)' in r4 and 'case E' in r4, "R16-02: case E's reason incomplete")
# R16-03 (S1), whole file
need('RV-20261214-15' in L[13] and 'RV-20261214-16' in L[13], 'R16-03: review-depth line omits RV-15/RV-16')
tr = sec('**Traceability:**', '## 9 ·')
need('**Rev 13 `3c1d537d3`**' in tr and 'Rev 12 `e1c385d91`** (DRAFT, sha256 `989abd5d…`; current' not in b, 'R16-03: protocol Rev 13 not current in traceability')
need(sum(1 for l in tr.split('\n') if l.startswith('- **Reviews')) == 1, "R16-03: 'Reviews:' listed more than once")
# O-1, O-2
need('Row 2' in sec('## 4 ·', '## 5 ·') and 'not a C2 path' in sec('## 4 ·', '## 5 ·'), 'O-1: row 2 not excluded explicitly')
need('did not receive it' not in sec('## 6 ·', '## 7 ·') or 'most likely' in sec('## 6 ·', '## 7 ·'), 'O-2: cause stated as fact')
need('rev21_check.py' in sec('## 15 ·', '## 16 ·'), 'rev21 check not in the set')
need('stage explicit paths' in b and 'No hook or `.gitignore` change' in b, 'interim rule / no-change statement lost')
print('\n'.join(f) or 'ALL GREEN'); print(len(f), 'failing'); sys.exit(1 if f else 0)
