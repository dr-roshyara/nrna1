#!/usr/bin/env python3
"""GE check of the stage-2 Part 2 verifier commission (consolidation S0724-S0754; Rulebook v1.7 §6.5 item 2: one verifier per
stage-2 Part, on Sonnet, no second verifier), written before it.
P1 VERIFIER-COMMISSION-PART-2.md exists with its sections: Independence, State, Files you may open, Never, Task, Report; the marker
   "S0724–S0754 PART 2 VERIFIER REPORT"; the authority (2026-12-05T13:39:11Z), Rulebook v1.7 and Part 1's commit b0edb3e3b named
P2 the State table names every Part 2 file (the 7 book files of the record's §0 and STAGE2-PART-2.md) with the sha256 it has now
P3 the working tree under 06-theory/ holds no other change than those 8 files (the commission itself excepted)
P4 10.04, 10.05 and 10.SUMMARY: frozen copy = HEAD (the copy holds their before-text); the State section says that for 10.00,
   TODO, THEORY-MAP and 10.99 the before-text is Part 1's committed state, not the copy, and points to STAGE2-PART-1.md and §2
P5 the Never list: 00-access/, git history, REPORT-D/D2/G/H, the commissions, QUALIFIER-PART-A, PLANTED-GAP-, the answer key,
   EXCLUDED-CORPUS.tsv, S0732, S0742, S0750-S0753, SCOPE's never list, no globs, and that the verifier has verified no other Part
P6 the Task names: E1-E51; VERIFY-FIRST (13); the edits not B's as written (E2, E3, E4, E5, E8, E11, E14, E15, E17, E18, E20, E24,
   E38, E39, E41, E44, E51); the annotations kept with old text; the non-edit dispositions incl. the carried §9.00 L17, §9.06 L255
   and chapter_09/TODO L29; R3's 238 entries; exact wording in one round; fidelity, never the finding
Usage: python3 -I 00-access/consolidations/S0724-S0754/check_part2_verifier_commission.py"""
import hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]; R = L.parents[2]
F = L / '06-theory/manuscript/review/CONSOLIDATION-S0724-S0754'; C = F / 'BOOK-UNDER-REVIEW'
BOOK = ['06-theory/THEORY-MAP.md', '06-theory/manuscript/SUMMARIES/10.SUMMARY.md', '06-theory/manuscript/chapter_10/10.00-index.md',
        '06-theory/manuscript/chapter_10/10.04-context-map.md', '06-theory/manuscript/chapter_10/10.05-published-language.md',
        '06-theory/manuscript/chapter_10/10.99-change-log.md', '06-theory/manuscript/chapter_10/TODO.md']
FILES = BOOK + ['06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-2.md']
c = F / 'VERIFIER-COMMISSION-PART-2.md'; t = c.read_text(encoding='utf-8') if c.exists() else ''
def sec(name): return (re.search(rf'^## {name}.*?(?=^## |\Z)', t, re.M | re.S) or [''])[0]
sha = lambda b: hashlib.sha256(b).hexdigest()
res = [('P1 sections, marker, authority', bool(t) and all(sec(s) for s in ('Independence', 'State', 'Files you may open', 'Never', 'Task', 'Report'))
        and 'S0724–S0754 PART 2 VERIFIER REPORT' in t and '2026-12-05T13:39:11Z' in t and 'RULEBOOK-v1.7.md' in t and 'b0edb3e3b' in t)]
st = sec('State')
res.append(('P2 state: every Part 2 file with its current sha256', bool(st) and all(f'`{f}`' in st and sha((L / f).read_bytes()) in st for f in FILES)))
out = subprocess.run(['git', 'status', '--porcelain', '--untracked-files=all', '--', '06-theory'], cwd=L, capture_output=True, text=True).stdout.split('\n')
changed = {x[3:] for x in out if x.strip()} - {str(c.relative_to(R))}
res.append(('P3 no other change under 06-theory/', changed == {str((L / f).relative_to(R)) for f in FILES}))
def head(f): return subprocess.run(['git', 'show', f'HEAD:{(L / f).relative_to(R)}'], cwd=L, capture_output=True).stdout
same = all(sha(head(f)) == sha((C / f).read_bytes()) for f in BOOK[1:2] + BOOK[3:5])
res.append(('P4 copy = HEAD for 10.04, 10.05, 10.SUMMARY; Part 1 state named', same and 'STAGE2-PART-1.md' in st and '§2' in st and 'Part 1' in st))
nv = sec('Never')
res.append(('P5 never list', all(k in nv for k in ('00-access/', 'git history', 'REPORT-D.md', 'REPORT-D2.md', 'REPORT-G.md', 'REPORT-H.md', 'COMMISSION-',
        'QUALIFIER-PART-A', 'PLANTED-GAP-', 'ANSWER-KEY', 'EXCLUDED-CORPUS.tsv', 'S0732', 'S0742', 'S0750', 'S0753', 'SCOPE.md', 'No globs'))
        and 'no other Part' in sec('Independence')))
tk = sec('Task')
need = ['E1', 'E51', 'VERIFY-FIRST', '13'] + [f'E{n},' for n in (2, 3, 4, 5, 8, 11, 14, 15, 17, 18, 20, 24, 38, 39, 41, 44)] + \
       ['E51', 'annotation', 'non-edit', '§9.00 L17', '§9.06 L255', 'chapter_09/TODO.md L29', '238', 'one round', 'fidelity, never the finding']
res.append(('P6 task', all(k in tk for k in need)))
for lab, v in res: print(('PASS ' if v else 'FAIL ') + lab)
sys.exit(0 if all(v for _, v in res) else 1)
