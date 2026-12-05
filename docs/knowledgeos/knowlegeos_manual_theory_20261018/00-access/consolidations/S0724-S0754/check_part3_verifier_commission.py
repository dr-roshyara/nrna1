#!/usr/bin/env python3
"""GE check of the stage-2 Part 3 verifier commission (consolidation S0724-S0754; Rulebook v1.7 §6.5 item 2: one verifier per
stage-2 Part, on Sonnet, no second verifier), written before it.
Q1 VERIFIER-COMMISSION-PART-3.md exists with its sections: Independence, State, Files you may open, Never, Task, Report; the marker
   "S0724–S0754 PART 3 VERIFIER REPORT"; the authority (2026-12-05T13:39:11Z), Rulebook v1.7 and the commits b0edb3e3b, cc6ce1c1b
Q2 the State table names every Part 3 file (the 9 files of the record's §0 and STAGE2-PART-3.md) with the sha256 it has now
Q3 the working tree under 06-theory/ holds no other change than those 10 files (the commission itself excepted)
Q4 the frozen copy equals HEAD for 08.196, 08.00, 08.SUMMARY, 08.99 and chapter_08/TODO.md, and for 08.195 except one line; the State
   section names 08.195 L62 as a plant site settled by no change, the map (copy predates Parts 1-2; L369 untouched by them), and the
   window notes (not in the copy; one bullet appended)
Q5 the Never list: 00-access/, git history, the commissions, QUALIFIER-PART-A, PLANTED-GAP-, the answer key, EXCLUDED-CORPUS.tsv,
   S0732, S0742, S0750-S0753, SCOPE's never list, no globs; Independence names the readers D, D2, G, H and the integration
Q6 the Task names: E1-E59; VERIFY-FIRST incl. the C202 coverage row and T8-15; the Professor's wording (E5, E29, E30, E34, E42, E43,
   E47) and the S-08 removals; S-02 (high); the integration line corrections; the record §2 before/after question with §6.5 item 1;
   the non-edit dispositions incl. §8.196 L81; R3 for the seven claim targets; exact wording in one round; fidelity, never the finding
Usage: python3 -I 00-access/consolidations/S0724-S0754/check_part3_verifier_commission.py"""
import hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]; R = L.parents[2]
F = L / '06-theory/manuscript/review/CONSOLIDATION-S0724-S0754'; C = F / 'BOOK-UNDER-REVIEW'
C8 = '06-theory/manuscript/chapter_08/'
S195 = C8 + '08.195-lord-as-omega-withdrawn-within-the-line-omega-untyped-a-third-incompleteness-reduced-and-the-ideal-state-split-from-its-knowledge.md'
S196 = C8 + '08.196-the-knower-added-a-human-knower-and-an-instrument-an-ideal-state-of-the-observer-withdrawn-and-four-zero-boundaries.md'
SAME = [S196, C8 + '08.00-index.md', '06-theory/manuscript/SUMMARIES/08.SUMMARY.md', C8 + '08.99-change-log.md', C8 + 'TODO.md']
FILES = [S195] + SAME + ['06-theory/THEORY-MAP.md', '06-theory/manuscript/review/C201-S0724-S0730/WINDOW-NOTES.md',
         '06-theory/manuscript/review/C202-S0731-S0736/WINDOW-NOTES.md', '06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-3.md']
c = F / 'VERIFIER-COMMISSION-PART-3.md'; t = c.read_text(encoding='utf-8') if c.exists() else ''
def sec(name): return (re.search(rf'^## {name}.*?(?=^## |\Z)', t, re.M | re.S) or [''])[0]
sha = lambda b: hashlib.sha256(b).hexdigest()
res = [('Q1 sections, marker, authority', bool(t) and all(sec(s) for s in ('Independence', 'State', 'Files you may open', 'Never', 'Task', 'Report'))
        and 'S0724–S0754 PART 3 VERIFIER REPORT' in t and '2026-12-05T13:39:11Z' in t and 'RULEBOOK-v1.7.md' in t and 'b0edb3e3b' in t and 'cc6ce1c1b' in t)]
st = sec('State')
res.append(('Q2 state: every Part 3 file with its current sha256', bool(st) and all(f'`{f}`' in st and sha((L / f).read_bytes()) in st for f in FILES)))
out = subprocess.run(['git', 'status', '--porcelain', '--untracked-files=all', '--', '06-theory'], cwd=L, capture_output=True, text=True).stdout.split('\n')
changed = {x[3:] for x in out if x.strip()} - {str(c.relative_to(R))}
res.append(('Q3 no other change under 06-theory/', changed == {str((L / f).relative_to(R)) for f in FILES}))
def head(f): return subprocess.run(['git', 'show', f'HEAD:{(L / f).relative_to(R)}'], cwd=L, capture_output=True).stdout
same = all(sha(head(f)) == sha((C / f).read_bytes()) for f in SAME)
h195, c195 = head(S195).decode().splitlines(), (C / S195).read_text(encoding='utf-8').splitlines()
one = len(h195) == len(c195) and [i + 1 for i, (a, b) in enumerate(zip(h195, c195)) if a != b] == [62]
res.append(('Q4 copy = HEAD but 08.195 L62; plant site, map and window notes named', same and one and 'L62' in st and 'plant site' in st
            and 'L369' in st and 'WINDOW-NOTES' in st and 'not in the copy' in st))
nv = sec('Never')
res.append(('Q5 never list and independence', all(k in nv for k in ('00-access/', 'git history', 'COMMISSION-', 'QUALIFIER-PART-A', 'PLANTED-GAP-',
        'ANSWER-KEY', 'EXCLUDED-CORPUS.tsv', 'S0732', 'S0742', 'S0750', 'S0753', 'SCOPE.md', 'No globs'))
        and all(k in sec('Independence') for k in ('reader D', 'D2', 'G', 'H', 'integration', 'no other Part'))))
tk = sec('Task')
need = ['E1', 'E59', 'VERIFY-FIRST', 'C202', 'T8-15', 'E5,', 'E29,', 'E30,', 'E34,', 'E42,', 'E43', 'E47', 'S-08', 'S-02', 'high', 'L1197',
        '§2', '§6.5 item 1', 'non-edit', '§8.196 L81', 'R3', 'one round', 'fidelity, never the finding']
res.append(('Q6 task', all(k in tk for k in need)))
for lab, v in res: print(('PASS ' if v else 'FAIL ') + lab)
sys.exit(0 if all(v for _, v in res) else 1)
