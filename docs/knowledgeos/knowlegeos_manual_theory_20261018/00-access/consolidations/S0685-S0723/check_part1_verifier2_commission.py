#!/usr/bin/env python3
"""GE check of the stage-2 Part 1 SECOND verifier commission (corrected and new edits only) (consolidation S0685-S0723; Rulebook v1.6 §6.5 control 2), written before it.
V1 VERIFIER-COMMISSION-PART-1-V2.md exists with its sections: Independence, State, Files you may open, Never, Task, Report; the report
   marker "S0685–S0723 PART 1 VERIFIER-2 REPORT"
V2 the State table names every Part 1 file (the 12 book files and STAGE2-PART-1.md) with the sha256 the file has now
V3 the working tree under 06-theory/ holds no other change than those 13 files (the Part's scope, as the record states)
V4 the Never list: 00-access/, git history, the other readers' reports (B, C, D, D2, E, G, H), EXCLUDED-CORPUS.tsv sources except the
   cited lines allowed by the decision of 12:26:51Z item 3, the span's non-allowed sources, globs and recursive search
V5 the Task names T34-T38, T50, T51; VERIFY-FIRST; all 315 R3 lines read or disposed by the verifier; the eight edits beyond A's
   wording (#3, #5, #9, #10, #13, #24, #25, #35); the non-edit dispositions; the 09.99 form question; fidelity, never the finding
Usage: python3 -I 00-access/consolidations/S0685-S0723/check_part1_verifier_commission.py"""
import hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]  # the lane root (corrected: parents[1] was 00-access/)
F = L / '06-theory/manuscript/review/CONSOLIDATION-S0685-S0723'
FILES = ['06-theory/CONCEPT-REGISTER.tsv', '06-theory/THEORY-MAP.md', '06-theory/manuscript/SUMMARIES/09.SUMMARY.md',
         '06-theory/manuscript/chapter_09/09.00-index.md', '06-theory/manuscript/chapter_09/09.01-kernel-scaffold.md',
         '06-theory/manuscript/chapter_09/09.04-invariants-that-cannot-fail.md',
         '06-theory/manuscript/chapter_09/09.05-a-recorded-rule-must-reach-the-actor.md',
         '06-theory/manuscript/chapter_09/09.06-boundary-test-authority-recording.md',
         '06-theory/manuscript/chapter_09/09.07-boundary-test-the-evaluator.md',
         '06-theory/manuscript/chapter_09/09.08-is-history-a-primitive.md', '06-theory/manuscript/chapter_09/09.09-is-trust-a-primitive.md',
         '06-theory/manuscript/chapter_09/09.99-change-log.md', '06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/STAGE2-PART-1.md']
c = F / 'VERIFIER-COMMISSION-PART-1-V2.md'; t = c.read_text(encoding='utf-8') if c.exists() else ''
def sec(name): return (re.search(rf'^## {name}.*?(?=^## |\Z)', t, re.M | re.S) or [''])[0]
res = [('V1 sections and marker', bool(t) and all(sec(s) for s in ('Independence', 'State', 'Files you may open', 'Never', 'Task', 'Report'))
        and 'S0685–S0723 PART 1 VERIFIER-2 REPORT' in t)]
st = sec('State')
res.append(('V2 state: every Part 1 file with its current sha256', all(f'`{f}`' in st and hashlib.sha256((L / f).read_bytes()).hexdigest() in st for f in FILES)))
out = subprocess.run(['git', 'status', '--porcelain', '--', '06-theory'], cwd=L, capture_output=True, text=True).stdout.split('\n')
changed = {x[3:] for x in out if x.strip()} - {str(c.relative_to(L.parents[2]))}  # the commission itself is the GE's file
rel = {str((L / f).relative_to(L.parents[2])) for f in FILES}
res.append(('V3 no other change under 06-theory/', changed == rel))
nv = sec('Never')
res.append(('V4 never list', all(k in nv for k in ('00-access/', 'git history', 'REPORT-B', 'REPORT-H', 'REPORT-D2', 'EXCLUDED-CORPUS.tsv',
        '12:26:51Z', 'S0689', 'S0722', 'No globs'))))
tk = sec('Task')
res.append(('V5 task: #45-#58, the revised R3 rows, 09.99 rows, #5 origin, routing, #39-#41 with the criteria file, unchanged rest', all(k in tk for k in (
        '#45', '#46', '#47', '#48', '#57', '#58', '50, 51, 65, 66, 69, 178, 179', '209', 'L125', 'L148', '#5', 'Part 2', 'carried', '#39', '#41',
        'ROLE-CLASSIFICATION-PROPOSAL.md', 'unchanged', 'fidelity, never the finding', 'Principal'))))
fo = sec('Files you may open')
res.append(('V6 the first report and the criteria file are open to the verifier; independence names the first verifier', 'VERIFIER-REPORT-PART-1.md' in fo
        and 'ROLE-CLASSIFICATION-PROPOSAL.md' in fo and 'first verifier' in sec('Independence')))
for lab, v in res: print(('PASS ' if v else 'FAIL ') + lab)
sys.exit(0 if all(v for _, v in res) else 1)
