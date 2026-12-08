#!/usr/bin/env python3
r"""GE gate of stage-2 Part 4 (consolidation S0755-S0786), written from the Part's commission STAGE2-PART-4.md (4954766d5, sha256
ac72dade...493b) before the go, by the Principal's decision 2026-12-08T12:44:47Z (Q1). The Professor runs it on the working tree before
the Part's commit; the Part is not committed until it passes. A pass is evidence of strings and of tool runs, never of fidelity, and is
a precondition of the commit, never its acceptance (the verifier judges fidelity).
G0 every required string below occurs in the commission itself (the GE retyped none)
G1 files: only the commission's §4 files, the record and SETTLEMENT-DIFF-PART-4.txt differ from 4954766d5 under 06-theory/; the
   sections, the index, the map and the summary keep their line counts
G2 growing files: 08.99-change-log.md L1-L507 unchanged, rows appended, each naming "S0755–S0786"; TODO.md L1-L26 unchanged, L27
   (T8-16) carries "§8.202 C2", and the appended lines carry "T8-17" and "T8-18"; each WINDOW-NOTES.md keeps its lines and gains an
   appended note naming "S0755–S0786"
G3 the copies carry the new wording: each row's intended string at each site the commission names (title, claim lines, index, map,
   summary), on that line
G4 the tools, run by this gate: mechanical_checks.py on the changed files exits 0; corpus_quote_check.py on §8.202-§8.204 reports 0 not
   found
G5 the copies check, run by this gate on §8.202-§8.204: every flag it raises (claim, site, file) has a row in the record that repeats
   the tool's first three cells and ends with a disposition cell beginning "false alarm", "Part 5" or "carried"
G6 the record: STAGE2-PART-4.md L1-L241 unchanged; the appended part names every row #1-#63 as "#n", and names inbound_citations.py,
   mechanical_checks.py, corpus_quote_check.py, register_home_check.py and claim_copies_check.py
G7 SETTLEMENT-DIFF-PART-4.txt equals `git diff 4954766d5` of the commission's §4 files, byte for byte
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part4_gate.py"""
import collections, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
B = '4954766d5'
R = '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/'; REC = R + 'STAGE2-PART-4.md'; DIFF = R + 'SETTLEMENT-DIFF-PART-4.txt'
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout.decode('utf-8')
pre = git('rev-parse', '--show-prefix').strip()
def base(p): return git('show', f'{B}:./{p}')
def now(p): return (L / p).read_text(encoding='utf-8')
C8 = '06-theory/manuscript/chapter_08/'
def sec(n): return next(str(p.relative_to(L)) for p in (L / C8).glob(f'08.{n}-*.md'))
S2, S3, S4 = sec(202), sec(203), sec(204)
IX, CL, TD = C8 + '08.00-index.md', C8 + '08.99-change-log.md', C8 + 'TODO.md'
SU, MP = '06-theory/manuscript/SUMMARIES/08.SUMMARY.md', '06-theory/THEORY-MAP.md'
WN = ['06-theory/manuscript/review/C208-S0774-S0778/WINDOW-NOTES.md', '06-theory/manuscript/review/C209-S0779-S0783/WINDOW-NOTES.md',
      '06-theory/manuscript/review/C210-S0784-S0786/WINDOW-NOTES.md']
FILES = [S2, S3, S4, IX, CL, TD, SU, MP] + WN
SITES = [  # (commission row, string, [(file, line), ...])
    (1, "[Ded, from the file's own terms, with an Int step]", [(S2, 38)]),
    (2, "−0.5 ≤ S ≤ −0.2", [(S2, 48)]),
    (3, "a diagram of eight labels", [(S2, 51)]),
    (12, '"Mathematically sound and complete." for its Core Architecture (L562)', [(S2, 30)]),
    (13, "a projection/reconstruction O = Π_{P,A,C,τ}(Ω) (L800–808)", [(S2, 30)]),
    (14, "an observation a projection/reconstruction", [(IX, 217), (SU, 432)]),
    (15, "logical, normative, emotional and decision conflict kept apart", [(S2, 1), (IX, 217), (SU, 432), (MP, 376)]),
    (16, "not well-formed as written", [(MP, 376)]),
    (17, "Zero as an indirect trigger of dimension discovery in direction", [(MP, 376)]),
    (25, "versions created on evidence alone a divergence for standing", [(S3, 1), (MP, 377), (IX, 218)]),
    (26, "against revocation by an act where read as standing (§8.136 C1)", [(MP, 377)]),
    (26, "reported or stored", [(MP, 377)]),
    (27, '"never destroys epistemic history" agreed in form', [(MP, 377)]),
    (40, "on the reading that the earlier version is S0778's Σ_3 (§8.202 C4)", [(IX, 219), (SU, 434)]),
    (41, "§8.203 C1's [Ded, from the file's own terms, with an Int step]", [(S4, 1), (S4, 69), (S4, 73), (S4, 94), (MP, 378)]),
    (41, "its [Ded, from the file's own terms, with an Int step]", [(IX, 219), (SU, 434)]),
    (42, "§8.203 C4's [Ded, from the file's own terms]", [(S4, 1), (S4, 38), (S4, 41), (S4, 60), (S4, 64), (IX, 219), (MP, 378)]),
    (43, "§8.202 C2's [Ded, from the file's own terms, with an Int step]", [(S4, 1), (S4, 48), (S4, 50), (IX, 219), (SU, 434), (MP, 378)]),
    (44, "further rivals within the line", [(MP, 378)]),
    (44, "knowledge change with no counterpart in D", [(MP, 378)]),
    (44, "only where read as a stored state not recomputed or as conferring standing", [(MP, 378), (S4, 1)]),
    (47, "L1860", [(S4, 21), (S4, 23), (S4, 60), (S4, 65)]),
    (54, "Knowledge ≠ Relevance ≠ Priority (L902) restates S0763 and Guidance ≠ Decision (L908) is in direction with it (§8.200 C1).", [(S4, 30)]),
    (54, "Knowledge ≠ Relevance ≠ Priority (L902), and Guidance ≠ Decision (L908) in direction (§8.200 C1)", [(S4, 28)]),
    (57, "the contested class for conflicting evidence on one item (§9.18 L67)", [(IX, 219), (SU, 434), (MP, 378)]),
    (58, "*Forward uses in §8.199–§8.204 (consolidation S0755–S0786, D F17 = E2-13):*", [(IX, 220)]),
]
com = base(REC)
g0 = sorted({str(r) for r, s, _ in SITES if s not in com})
changed = [p[len(pre):] for p in git('diff', '--name-only', B, '--', '06-theory/').split() if p] + \
          [p for p in git('ls-files', '--others', '--exclude-standard', '06-theory/').split() if p]
g1 = sorted({p for p in changed if p not in FILES + [REC, DIFF]})
for p in (S2, S3, S4, IX, SU, MP):
    if len(base(p).splitlines()) != len(now(p).splitlines()): g1.append(f'{p}: line count')
g2 = []
b, n = base(CL).splitlines(), now(CL).splitlines()
if len(b) != 507 or n[:507] != b: g2.append('change log L1-L507')
if not n[507:] or any('S0755–S0786' not in x for x in n[507:]): g2.append('change-log rows')
b, n = base(TD).splitlines(), now(TD).splitlines()
if len(b) != 27 or n[:26] != b[:26]: g2.append('TODO L1-L26')
if len(n) < 27 or '§8.202 C2' not in n[26]: g2.append('TODO L27')
if not all(x in '\n'.join(n[27:]) for x in ('T8-17', 'T8-18')): g2.append('TODO new rows')
for p in WN:
    b, n = base(p).splitlines(), now(p).splitlines()
    if n[:len(b)] != b or 'S0755–S0786' not in '\n'.join(n[len(b):]): g2.append(p.split('/')[-2])
g3 = []
for r, s, sites in SITES:
    for p, i in sites:
        t = now(p).splitlines()
        if i > len(t) or s not in t[i - 1]: g3.append(f'#{r} {p.split("/")[-1][:6]} L{i}')
def run(*a): return subprocess.run([sys.executable, '-I', *a], cwd=L, capture_output=True, text=True)
T = 'tmp/tools/'
m = run(T + 'mechanical_checks.py', '--root', '.', '--files', *[p for p in FILES if p in changed])
g4 = [] if m.returncode == 0 else [f'mechanical_checks exit {m.returncode}']
q = run(T + 'corpus_quote_check.py', S2, S3, S4).stdout
nf = re.findall(r'(\d+) not found', q)
if not nf or any(x != '0' for x in nf): g4.append('corpus_quote_check: not found ' + (','.join(nf) or 'unparsed'))
cc = run(T + 'claim_copies_check.py', '--root', '.', '--section', '08.202', '--section', '08.203', '--section', '08.204').stdout
def key(cells): return tuple(c.strip() for c in cells[:3])
flags = collections.Counter(key(r.split('|')[1:4]) for r in cc.splitlines() if re.match(r'^\| [A-Z]{1,2}\d', r))
rb, rn = base(REC).splitlines(), now(REC).splitlines(); tail = rn[len(rb):]
disp = collections.Counter()
for r in tail:
    c = r.split('|')
    if len(c) >= 6 and re.match(r'^ [A-Z]{1,2}\d', c[1]) and re.match(r'^\s*(false alarm|Part 5|carried)', c[-2]): disp[key(c[1:4])] += 1
g5 = [f'{k[0]} {k[1]} {k[2][:12]}' for k, v in flags.items() if disp[k] < v]
g6 = [] if rn[:len(rb)] == rb and len(rb) == 241 and tail else ['record L1-L241 changed or not extended']
tt = '\n'.join(tail)
g6 += [f'#{i}' for i in range(1, 64) if not re.search(rf'#{i}\b', tt)]
g6 += [x for x in ('inbound_citations.py', 'mechanical_checks.py', 'corpus_quote_check.py', 'register_home_check.py',
                   'claim_copies_check.py') if x not in tt]
g7 = [] if (L / DIFF).exists() and (L / DIFF).read_bytes() == subprocess.run(['git', 'diff', B, '--', *FILES], cwd=L,
      capture_output=True).stdout else ['diff file missing or not equal']
RES = [('G0 strings from the commission', g0), ('G1 files and line counts', g1), ('G2 growing files', g2), ('G3 copies carry the wording', g3),
       ('G4 mechanical and quote checks', g4), (f'G5 copies-check flags disposed ({sum(flags.values())} flags)', g5),
       ('G6 the record', g6), ('G7 the diff file', g7)]
for lab, x in RES: print(('PASS ' if not x else 'FAIL ') + lab + ('' if not x else f' ({len(x)}: {x[:6]})'))
sys.exit(1 if any(x for _, x in RES) else 0)
