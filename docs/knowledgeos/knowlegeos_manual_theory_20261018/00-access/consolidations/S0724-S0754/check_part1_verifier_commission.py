#!/usr/bin/env python3
"""GE check of the stage-2 Part 1 verifier commission (consolidation S0724-S0754; Rulebook v1.7 §6.5 item 2: one verifier per
stage-2 Part, on Sonnet, no second verifier), written before it.
V1 VERIFIER-COMMISSION-PART-1.md exists with its sections: Independence, State, Files you may open, Never, Task, Report; the report
   marker "S0724–S0754 PART 1 VERIFIER REPORT"; the authority (decision 2026-12-05T13:39:11Z) and Rulebook v1.7 named
V2 the State table names every Part 1 file (the 8 book files of the record's §0 and STAGE2-PART-1.md) with the sha256 it has now
V3 the working tree under 06-theory/ holds no other change than those 9 files (the commission itself excepted)
V4 the frozen copy equals HEAD for the 8 book files except 10.02, and the State section names 10.02 L123 as the one line where the
   copy differs from the before-text (a plant site, settled by no change)
V5 the Never list: 00-access/, git history, the other reports (D, D2, G, H), the readers' commissions, QUALIFIER-PART-A, PLANTED-GAP-,
   the answer key, EXCLUDED-CORPUS.tsv, the span's non-allowed sources (S0732, S0742, S0750-S0753) and SCOPE's never list, no globs
V6 the Task names: edits #1-#33; VERIFY-FIRST (R-05, R-06, R-08, R-10, R-09 anchors, anchor 3 not confirmed); the edits whose wording
   is not A's as written (#1, #2, #3, #9, #10, #15, #16, #18, #19, #22, #27, #30); #17's "not re-read"; the 10.99 rows; the non-edit
   dispositions incl. §8.86 L35 and map L551; R3's 287 lines; exact wording in one round; fidelity, never the finding
Usage: python3 -I 00-access/consolidations/S0724-S0754/check_part1_verifier_commission.py"""
import hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]; R = L.parents[2]
F = L / '06-theory/manuscript/review/CONSOLIDATION-S0724-S0754'; C = F / 'BOOK-UNDER-REVIEW'
BOOK = ['06-theory/THEORY-MAP.md', '06-theory/manuscript/chapter_00/00.09-questions-the-corpus-chapters-must.md',
        '06-theory/manuscript/chapter_10/10.00-index.md', '06-theory/manuscript/chapter_10/10.01-subdomains.md',
        '06-theory/manuscript/chapter_10/10.02-bounded-contexts.md', '06-theory/manuscript/chapter_10/10.03-ownership-of-invariants.md',
        '06-theory/manuscript/chapter_10/10.99-change-log.md', '06-theory/manuscript/chapter_10/TODO.md']
FILES = BOOK + ['06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-1.md']
c = F / 'VERIFIER-COMMISSION-PART-1.md'; t = c.read_text(encoding='utf-8') if c.exists() else ''
def sec(name): return (re.search(rf'^## {name}.*?(?=^## |\Z)', t, re.M | re.S) or [''])[0]
sha = lambda b: hashlib.sha256(b).hexdigest()
res = [('V1 sections, marker, authority', bool(t) and all(sec(s) for s in ('Independence', 'State', 'Files you may open', 'Never', 'Task', 'Report'))
        and 'S0724–S0754 PART 1 VERIFIER REPORT' in t and '2026-12-05T13:39:11Z' in t and 'RULEBOOK-v1.7.md' in t)]
st = sec('State')
res.append(('V2 state: every Part 1 file with its current sha256', bool(st) and all(f'`{f}`' in st and sha((L / f).read_bytes()) in st for f in FILES)))
out = subprocess.run(['git', 'status', '--porcelain', '--untracked-files=all', '--', '06-theory'], cwd=L, capture_output=True, text=True).stdout.split('\n')
changed = {x[3:] for x in out if x.strip()} - {str(c.relative_to(R))}
res.append(('V3 no other change under 06-theory/', changed == {str((L / f).relative_to(R)) for f in FILES}))
def head(f): return subprocess.run(['git', 'show', f'HEAD:{(L / f).relative_to(R)}'], cwd=L, capture_output=True).stdout
diff = [f for f in BOOK if sha(head(f)) != sha((C / f).read_bytes())]
res.append(('V4 copy = HEAD except 10.02; L123 named', diff == ['06-theory/manuscript/chapter_10/10.02-bounded-contexts.md'] and 'L123' in st and 'plant site' in st))
nv = sec('Never')
res.append(('V5 never list', all(k in nv for k in ('00-access/', 'git history', 'REPORT-D.md', 'REPORT-D2.md', 'REPORT-G.md', 'REPORT-H.md', 'COMMISSION-',
        'QUALIFIER-PART-A', 'PLANTED-GAP-', 'ANSWER-KEY', 'EXCLUDED-CORPUS.tsv', 'S0732', 'S0742', 'S0750', 'S0753', 'SCOPE.md', 'No globs'))))
tk = sec('Task')
res.append(('V6 task', all(k in tk for k in ('#1', '#33', 'VERIFY-FIRST', 'R-05', 'R-06', 'R-08', 'R-10', 'anchor 3', '#2,', '#3,', '#9,', '#10,', '#15,',
        '#16,', '#18,', '#19,', '#22,', '#27', '#30', '#17', 'not re-read', '10.99', 'non-edit', '§8.86 L35', 'L551', '287', 'one round', 'fidelity, never the finding'))))
for lab, v in res: print(('PASS ' if v else 'FAIL ') + lab)
sys.exit(0 if all(v for _, v in res) else 1)
