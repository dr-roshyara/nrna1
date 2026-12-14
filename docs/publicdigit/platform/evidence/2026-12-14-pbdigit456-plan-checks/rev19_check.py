# PBDIGIT-456 plan Rev 1.9 check (RV-20261214-14: R14-01 per D-636 (1), R14-02 per D-636 (2), R14-03, R14-04, R14-05 (a), R14-06)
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
need('**Rev 1.9**' in L[2], 'status not Rev 1.9')
s3 = sec('## 3 ·', '## 4 ·')
# R14-01 / D-636 (1)
r3b = row('| 3b |')
need(r3b and 'D-636 (1)' in r3b and 'staged' in r3b and 'uncommitted' in r3b and 'untracked' in r3b and 'overwrite nothing' in r3b, 'R14-01: no verify-or-stop dirty check before step 4')
r4 = row('| 4 |')
need(r4 and 'read-tree -m -u' in r4 and 'git checkout C2 --' not in r4 and 'git reset -q --' not in r4, 'R14-01: step 4 still overwrites with reset/checkout')
need(r4 and 'back to H1' in r4 and 'both files' in r4, 'R14-01: no restore on refusal at step 4')
s5 = sec('## 5 ·', '## 6 ·')
t13 = row('| **T13')
need(t13 and '(v)' in t13 and '(vi)' in t13 and 'uncommitted edit' in t13, 'R14-01: no fixture planting an uncommitted edit on an allowlist path')
s6 = sec('## 6 ·', '## 7 ·')
need('R14-01' in s6 and 'uncommitted' in s6, 'R14-01: not listed in §6 risks')
# R14-02 / D-636 (2)
r7 = row('| 7 |')
need(r7 and 'D-636 (2)' in r7 and 'H1..C2' in r7, "R14-02: no explicit step writing C2's observation line")
t11 = row('| **T11')
need(t11 and 'one line for C2' not in t11 and 'multiset' in t11 and 'prefix' in t11 and 'step 7' in t11, 'R14-02: T11 not aligned with Rev 1.8/1.9')
need('R14-02' in s6, 'R14-02: not listed in §6 risks')
s8 = sec('## 8 ·', '## 9 ·')
need("C2's observation" in s8, "R14-02: C2's observation not in §8's risk list")
need('PF-13' in s5 and 'T15' in s5, 'R14-02: no test/fault for the commit field of C2 line')
# R14-03
r1 = row('| 1 |')
need(r1 and 'symbolic-ref' in r1 and 'checked out' in r1 and ('MERGE_HEAD' in r1 or 'in progress' in r1), 'R14-03: step 1 preconditions missing')
r3 = row('| 3 |')
need(r3 and 'return to step 1' in r3 and 'nothing writes the new path' in r3, "R14-03: step 3's continuation undefined")
# R14-04
aft = sec('**Afterwards:**', '## 4 ·')
need('this clone' in aft and 'F-10 (A)' in b[b.find('R14-04'):] if 'R14-04' in b else False, 'R14-04: ignore claim not limited to this clone (with reason)')
# R14-05 (a)
need('C2 removes the old path with **`git rm -f`**' not in b, '§4 row 1 still says git rm -f')
need('byte-checked before `git rm -f`' not in s6, '§6 still says git rm -f')
need('The index-only form is not used (R12-11)' not in s6, '§6 still rejects the index-only form')
pf7 = row('| **PF-7')
need(pf7 and 'steps 1 and 4 swapped' not in pf7 and 'step 5' in pf7, 'PF-7 still describes the Rev 1.6 steps')
need('RV-20261214-13' in L[13] and 'RV-20261214-14' in L[13], 'review-depth line omits RV-13/RV-14')
s15 = sec('## 15 ·', '## 16 ·')
need('PF-7' in s15 and 'd627' in s15 and 'rev19_check.py' in s15, 'R14-05: d627 PF-7 tension not handled in §15')
# R14-06
f4 = row('| F-4 |')
need(f4 and 'reflog' in f4, "R14-06: F-4's split not shown")
need('commit-only-refusal' in b and 'c2-publish-guard' in b, 'R14-06: --only claim / guard evidence not filed')
need('2026-12-14T14:37Z' in b, 'R14-06: dated re-run not cited')
need('stage explicit paths' in b and 'No hook or `.gitignore` change' in b, 'interim rule / no-change statement lost')
print('\n'.join(f) or 'ALL GREEN'); print(len(f), 'failing'); sys.exit(1 if f else 0)
