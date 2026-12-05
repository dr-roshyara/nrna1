#!/usr/bin/env python3
"""GE check of the stage-2 Part 4 verifier commission (consolidation S0724-S0754; Rulebook v1.7 §6.5 item 2: one verifier per
stage-2 Part, on Sonnet, no second verifier), written before it.
Z1 VERIFIER-COMMISSION-PART-4.md exists with its sections: Independence, State, Files you may open, Never, Task, Report; the marker
   "S0724–S0754 PART 4 VERIFIER REPORT"; the authority (2026-12-05T13:39:11Z), the L61 decision (16:57:59Z), Rulebook v1.7 and the
   commits b0edb3e3b, cc6ce1c1b, 5d3a7c074
Z2 the State table names every Part 4 file (the 9 files of the record's §0 and STAGE2-PART-4.md) with the sha256 it has now
Z3 the working tree under 06-theory/ holds no other change than those 10 files (the commission itself excepted)
Z4 the frozen copy equals HEAD for 08.143 and 08.198, and for 08.197 except one line; the State section names 08.197 L20 as a plant
   site, the S-33 plant site §8.193 L54 (not in Part 4's files), and that the index, summary, map and 08.99 before-text is the
   working book's committed state and the record's §2, not the copy; the window notes are not in the copy
Z5 the Never list: 00-access/, git history, the commissions, QUALIFIER-PART-A, PLANTED-GAP-, the answer key, EXCLUDED-CORPUS.tsv,
   S0732, S0742, S0750-S0753, SCOPE's never list, no globs; Independence names readers D, D2, G, H and the integration
Z6 the Task names: E1-E41; VERIFY-FIRST (S-07, S-18); the Professor's wording (E5, E7, E12, E15, E17, E18, E39); L61 and S-26; the
   S-08 removals; S-09 and S-10 as corrections of record, C204 §10 point 1 open; BOOK-OUTLINE L223's deferral; the non-edit
   dispositions incl. S-33 and §8.198 L59; R3; exact wording in one round; fidelity, never the finding
Usage: python3 -I 00-access/consolidations/S0724-S0754/check_part4_verifier_commission.py"""
import hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]; R = L.parents[2]
F = L / '06-theory/manuscript/review/CONSOLIDATION-S0724-S0754'; C = F / 'BOOK-UNDER-REVIEW'
C8 = '06-theory/manuscript/chapter_08/'
S197 = C8 + '08.197-chapter-one-as-an-observation-an-intermediary-and-two-layers-an-ideal-revised-by-the-knower-and-possibility-tests-called-validation.md'
S198 = C8 + '08.198-krishna-and-the-saarathi-role-the-frame-kept-with-the-knower-relevance-kept-from-knowledge-and-zero-applied-to-the-model.md'
S143 = C8 + '08.143-kernel-preserves-regimes-reason-agreed-in-direction-with-a-kernel-that-also-evaluates-a-preservation-substrate-in-part-and-epistemic-attestation-in-form.md'
FILES = [S197, S198, S143, C8 + '08.00-index.md', '06-theory/manuscript/SUMMARIES/08.SUMMARY.md', '06-theory/THEORY-MAP.md', C8 + '08.99-change-log.md',
         '06-theory/manuscript/review/C203-S0737-S0745/WINDOW-NOTES.md', '06-theory/manuscript/review/C204-S0746-S0754/WINDOW-NOTES.md',
         '06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/STAGE2-PART-4.md']
c = F / 'VERIFIER-COMMISSION-PART-4.md'; t = c.read_text(encoding='utf-8') if c.exists() else ''
def sec(name): return (re.search(rf'^## {name}.*?(?=^## |\Z)', t, re.M | re.S) or [''])[0]
sha = lambda b: hashlib.sha256(b).hexdigest()
res = [('Z1 sections, marker, authority', bool(t) and all(sec(s) for s in ('Independence', 'State', 'Files you may open', 'Never', 'Task', 'Report'))
        and 'S0724–S0754 PART 4 VERIFIER REPORT' in t and all(k in t for k in ('2026-12-05T13:39:11Z', '16:57:59Z', 'RULEBOOK-v1.7.md', 'b0edb3e3b', 'cc6ce1c1b', '5d3a7c074')))]
st = sec('State')
res.append(('Z2 state: every Part 4 file with its current sha256', bool(st) and all(f'`{f}`' in st and sha((L / f).read_bytes()) in st for f in FILES)))
out = subprocess.run(['git', 'status', '--porcelain', '--untracked-files=all', '--', '06-theory'], cwd=L, capture_output=True, text=True).stdout.split('\n')
changed = {x[3:] for x in out if x.strip()} - {str(c.relative_to(R))}
res.append(('Z3 no other change under 06-theory/', changed == {str((L / f).relative_to(R)) for f in FILES}))
def head(f): return subprocess.run(['git', 'show', f'HEAD:{(L / f).relative_to(R)}'], cwd=L, capture_output=True).stdout
same = all(sha(head(f)) == sha((C / f).read_bytes()) for f in (S143, S198))
h, k = head(S197).decode().splitlines(), (C / S197).read_text(encoding='utf-8').splitlines()
one = len(h) == len(k) and [i + 1 for i, (a, b) in enumerate(zip(h, k)) if a != b] == [20]
res.append(('Z4 copy = HEAD but 08.197 L20; plant sites and before-text named', same and one and all(x in st for x in ('L20', 'plant site', '§8.193 L54', '§2', 'not the copy', 'WINDOW-NOTES', 'not in the copy'))))
nv = sec('Never')
res.append(('Z5 never list and independence', all(x in nv for x in ('00-access/', 'git history', 'COMMISSION-', 'QUALIFIER-PART-A', 'PLANTED-GAP-',
        'ANSWER-KEY', 'EXCLUDED-CORPUS.tsv', 'S0732', 'S0742', 'S0750', 'S0753', 'SCOPE.md', 'No globs'))
        and all(x in sec('Independence') for x in ('reader D', 'D2', 'G', 'H', 'integration', 'no other Part'))))
tk = sec('Task')
need = ['E1', 'E41', 'VERIFY-FIRST', 'S-07', 'S-18', 'E5,', 'E7,', 'E12,', 'E15,', 'E17,', 'E18', 'E39', 'L61', 'S-26', 'S-08', 'S-09', 'S-10',
        'C204 §10 point 1', 'BOOK-OUTLINE L223', 'non-edit', 'S-33', '§8.198 L59', 'R3', 'one round', 'fidelity, never the finding']
res.append(('Z6 task', all(x in tk for x in need)))
for lab, v in res: print(('PASS ' if v else 'FAIL ') + lab)
sys.exit(0 if all(v for _, v in res) else 1)
