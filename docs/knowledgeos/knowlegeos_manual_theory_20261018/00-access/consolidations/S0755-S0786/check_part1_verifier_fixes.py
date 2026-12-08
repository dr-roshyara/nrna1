#!/usr/bin/env python3
r"""GE string check of the stage-2 Part 1 verifier fixes (consolidation S0755-S0786; Rulebook v1.7 §6.5 item 1 (c)), written before any
fix is applied, from the verifier's report VERIFIER-REPORT-PART-1.md (sha256 243b301f...4a05, 0bff144c9; the old and new strings are
parsed from it, never retyped) and the Principal's decision 2026-12-08T06:53:52Z. Base: the Part's commit 469817c7c. A pass is
evidence of strings only, never of fidelity, and is a precondition of the fix commit, never its acceptance.
W1 the required fixes F1, F2 and F3 (F3: CON-0016 core with F3's wording, the decision's Q2): in each file the new string occurs
   exactly once and the old string no longer stands outside it
W2 the optional fixes inside Part 1's files, F4 (THEORY-MAP L31) and F9 (register CON-0025): each either applied as W1 or untouched
   (its old string once); the record says which
W3 the fixes outside Part 1's files are not applied here: the files of F5 (Part 2's ground) and F6-F8, F10-F12 (Part 5, the decision's
   Q3) equal 469817c7c
W4 no other line changed: every file of Part 1 has the line count it had at 469817c7c (01.99 and the record excepted), and every line
   other than the fix sites (00.02 L51; 01.09 L25; THEORY-MAP L31; register CON-0016 and CON-0025) is unchanged
W5 01.99-change-log.md: its 68 lines at 469817c7c unchanged; rows appended, each naming "S0755–S0786"; the appended rows carry F1's
   and F2's new strings (table pipes read as "\|" or "|")
W6 STAGE2-PART-1.md: its 260 lines at 469817c7c unchanged except L59 and L197, which no longer read "recorded in SETTLEMENT.md" as done
   and read "to be recorded" (the Professor's own correction, disclosed 2026-12-08); an appended section names the report's sha256
   prefix 243b301f, the decision 2026-12-08T06:53:52Z, and each of F1-F12 with "applied" or "not applied"
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part1_verifier_fixes.py"""
import pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
F = '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/'
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout
pre = git('rev-parse', '--show-prefix').decode().strip()
def base(p): return git('show', f'469817c7c:./{p}').decode('utf-8')
def now(p): return (L / p).read_text(encoding='utf-8')
rep = now(F + 'VERIFIER-REPORT-PART-1.md')
FX = {m.group(1): (m.group(2), m.group(3), m.group(4)) for m in
      re.finditer(r"\*\*(F\d+) — `([^`]+)`[^\n]*\n- Old: `(.*)`\n- New: `(.*)`\n", rep)}
fails = []
if len(FX) != 12: fails.append(f'report parse: {len(FX)} fixes, not 12')
def applied(f):
    p, o, n = FX[f]; t = now(p); return t.count(n) == 1 and t.count(o) == n.count(o)
def untouched(f):
    p, o, n = FX[f]; t = now(p); return t.count(o) == 1 and t.count(n) == 0
w1 = [f for f in ('F1', 'F2', 'F3') if f in FX and not applied(f)]
w2 = [f for f in ('F4', 'F9') if f in FX and not (applied(f) or untouched(f))]
w3 = sorted({FX[f][0] for f in ('F5', 'F6', 'F7', 'F8', 'F10', 'F11', 'F12') if f in FX and now(FX[f][0]) != base(FX[f][0])})
PART = [p[len(pre):] for p in git('show', '--name-only', '--format=', '469817c7c').decode().split()] + ['06-theory/THEORY-MAP.md']
SITES = {'06-theory/manuscript/chapter_00/00.02-what-knowledgeos-names.md': {51}, '06-theory/manuscript/chapter_01/01.09-how-a-principle-becomes-real.md': {25},
         '06-theory/THEORY-MAP.md': {31}, '06-theory/CONCEPT-REGISTER.tsv': {17, 26}}
CL = '06-theory/manuscript/chapter_01/01.99-change-log.md'; REC = F + 'STAGE2-PART-1.md'
w4 = []
for p in PART:
    if p in (CL, REC) or p.endswith(('VERIFIER-REPORT-PART-1.md', 'SETTLEMENT-DIFF-PART-1.txt')):
        if p.endswith('SETTLEMENT-DIFF-PART-1.txt') and now(p) != base(p): w4.append(p)
        continue
    b, n = base(p).splitlines(), now(p).splitlines()
    if len(b) != len(n): w4.append(f'{p}: line count'); continue
    s = SITES.get(p, set())
    if any(x != y for i, (x, y) in enumerate(zip(b, n), 1) if i not in s): w4.append(p)
b, n = base(CL).splitlines(), now(CL).splitlines(); app = n[len(b):]; apptxt = '\n'.join(app).replace('\\|', '|')
w5 = [] if n[:len(b)] == b and len(b) == 68 else ['the first 68 lines changed']
if not app: w5.append('no row appended')
if any('S0755–S0786' not in a for a in app): w5.append('a row without S0755–S0786')
w5 += [f for f in ('F1', 'F2') if f in FX and FX[f][2] not in apptxt]
b, n = base(REC).splitlines(), now(REC).splitlines()
w6 = [] if len(b) == 260 and len(n) > 260 else ['record not extended']
w6 += [f'L{i}' for i, (x, y) in enumerate(zip(b, n), 1) if i not in (59, 197) and x != y]
for i in (59, 197):
    if i <= len(n) and ('to be recorded' not in n[i - 1] or re.search(r'(are |; |\| )recorded in SETTLEMENT\.md', n[i - 1])): w6.append(f'L{i} wording')
tail = '\n'.join(n[260:])
w6 += [x for x in ('243b301f', '2026-12-08T06:53:52Z') if x not in tail]
w6 += [f for f in FX if not re.search(rf'\b{f}\b[^\n]*\b(not applied|applied)\b', tail)]
R = [('W1 required fixes F1-F3 applied', w1), ('W2 optional F4, F9 applied or untouched', w2), ('W3 files outside Part 1 unchanged', w3),
     ('W4 no other line changed', w4), ('W5 01.99 rows', w5), ('W6 the record', w6)]
for lab, x in R: print(('PASS ' if not x else 'FAIL ') + lab + ('' if not x else f' ({x[:6]})'))
for x in fails: print('FAIL ' + x)
sys.exit(1 if fails or any(x for _, x in R) else 0)
