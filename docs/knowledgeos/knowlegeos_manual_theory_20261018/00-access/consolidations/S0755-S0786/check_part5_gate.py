#!/usr/bin/env python3
r"""GE gate of stage-2 Part 5 (consolidation S0755-S0786), written from the Part's commission STAGE2-PART-5.md (8a6cfd7bb, sha256
0f0557d7...cec9) before the go, by the Principal's decisions 2026-12-08T12:44:47Z (Q1, a gate per Part) and 13:36:40Z (P1-P3,
K-C items only). The Professor runs it on the working tree before the Part's commit; the Part is not committed until it passes. A pass
is evidence of strings and of tool runs, never of fidelity, and is a precondition of the commit, never its acceptance.
G0 every required string occurs in its source commission: §1.1-§1.3 strings in STAGE2-PART-5.md, §1.4 strings in STAGE2-PART-4.md (Part 4's
   intended strings, applied at the sites Part 4 left); the GE retyped none
G1 files: only the commission's §4 files, the record and SETTLEMENT-DIFF-PART-5.txt differ from 8a6cfd7bb under 06-theory/; every §4
   file except the change logs keeps its line count
G2 the change logs (02.99, 03.99, 05.99, 08.99, 09.99): their lines at 8a6cfd7bb unchanged; any appended row names "S0755–S0786";
   08.99 gains at least one row
G3 each K-C item's intended string stands on each site the commission names (P5-01-P5-44; the CON-0260 register row by its ID)
G4 the tools, run by this gate: mechanical_checks.py on the changed files exits 0; corpus_quote_check.py on the changed section files
   reports 0 not found
G5 the copies check, run by this gate on every changed section: every flag on a changed line (or an appended change-log row) has a
   row in the record repeating the tool's first three cells and ending with a disposition beginning "false alarm", "Part 5",
   "batch" or "carried"
G6 the record: STAGE2-PART-5.md L1-L169 unchanged; the appended part names each item P5-01-P5-44, the §3 grep ("found site" or
   "no site found"), and inbound_citations.py, mechanical_checks.py, corpus_quote_check.py, register_home_check.py and
   claim_copies_check.py
G7 SETTLEMENT-DIFF-PART-5.txt equals `git diff 8a6cfd7bb` of the commission's §4 files, byte for byte
Correction (GE, after the Professor's first run on the edits): G1 counted files other sessions committed after 8a6cfd7bb (the GE's
   VERIFIER-REPORT-PART-4.md and its SHA256 file, c70ea8051). G1 now fails a non-Part path only if its working tree differs from HEAD,
   that is, an uncommitted change outside the Part. No other test changed.
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part5_gate.py"""
import collections, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
B = '8a6cfd7bb'
R = '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/'; REC = R + 'STAGE2-PART-5.md'; DIFF = R + 'SETTLEMENT-DIFF-PART-5.txt'
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout.decode('utf-8')
pre = git('rev-parse', '--show-prefix').strip()
def base(p): return git('show', f'{B}:./{p}')
def now(p): return (L / p).read_text(encoding='utf-8')
M = '06-theory/manuscript/'
def f(n):
    ch = 'chapter_' + n[:2]; return str(next((L / M / ch).glob(f'{n}-*.md')).relative_to(L))
IX, TD, SU, MP = M + 'chapter_08/08.00-index.md', M + 'chapter_08/TODO.md', M + 'SUMMARIES/08.SUMMARY.md', '06-theory/THEORY-MAP.md'
BO, RG = M + 'BOOK-OUTLINE.md', '06-theory/CONCEPT-REGISTER.tsv'
CLS = [M + f'chapter_{c}/{c}.99-change-log.md' for c in ('02', '03', '05', '08', '09')]
SEC = ['02.08', '02.11', '03.05', '05.01', '08.06', '08.19', '08.22', '08.23', '08.32', '08.33', '08.36', '08.37', '08.38', '08.41', '08.42',
       '08.107', '08.117', '08.120', '08.127', '08.131', '08.134', '08.142', '08.144', '08.146', '08.159', '08.190', '08.202', '08.203', '08.204',
       '09.06', '09.07', '09.08']
P = {n: f(n) for n in SEC}
FILES = list(P.values()) + [IX, TD, BO, MP, SU, RG] + CLS
S5 = [  # (item, string, [(file, line or 'CON-0260'), ...]) from STAGE2-PART-5.md §1.1-§1.3
    ('P5-01', "does not require an *authorizing act*", [(P['02.11'], 29)]),
    ('P5-01', "**Not decided by the criterion; unresolved as policy.**", [(P['02.11'], 29)]),
    ('P5-02', "only an act confers recognized standing (A1-recognized);", [(P['08.06'], 13)]),
    ('P5-03', "**Ded (from A1-recognized, Ch. 1 §1.6):** only an act confers recognized standing.", [(P['08.06'], 82)]),
    ('P5-04', "Only an act confers recognized standing (A1-recognized, §1.6).", [(P['08.36'], 44)]),
    ('P5-05', "breaks A1-recognized, only an act confers recognized standing (§1.6; §8.33 C2)", [(P['08.37'], 42)]),
    ('P5-06', "A1-recognized, only an act confers recognized standing (§1.6). *Agreement.*", [(P['08.41'], 72)]),
    ('P5-07', "breaks A1-recognized, only an act confers recognized standing (§1.6).", [(P['08.42'], 50)]),
    ('P5-08', "only an act confers recognized standing (A1-recognized; the readings at §1.6)", [(P['09.06'], 66)]),
    ('P5-09', "Only an act confers recognized standing (A1-recognized)", [(BO, 28)]),
    ('P5-10', "has checkable form only if every change is labelled by a recorded act; necessary, not sufficient", [(P['09.08'], 18)]),
    ('P5-11', "(A1-recognized: only a recorded act by an authorized human effects a recognized standing change)", [(P['05.01'], 27)]),
    ('P5-12', "Recognized standing comes only from recorded acts of grant holders (A1-recognized)", [(P['08.142'], 98)]),
    ('P5-13', "2. Recognized standing changes only if a recorded act effects it (A1-recognized); correctness", [(P['08.38'], 49)]),
    ('P5-14', "Under A1-recognized, recognized standing changes only by a recorded act;", [(P['08.38'], 135)]),
    ('P5-15', "Recognized standing comes only from a recorded act (Q1; A1-recognized);", [(P['08.120'], 53)]),
    ('P5-16', "recognized standing changes only by a recorded act (A1-recognized),", [(P['08.127'], 39)]),
    ('P5-17', "recognized standing changes only by authorised acts (A1-recognized)", [(P['08.131'], 70)]),
    ('P5-18', "in the book, recognized standing changes only by a recorded act (A1-recognized),", [(P['08.134'], 54)]),
    ('P5-19', "every standing change in the record is an entry labelled by a recorded act (A1-as-form; §9.15 G3, quoted:", [(P['08.19'], 66)]),
    ('P5-20', "A1-as-form, every standing change in the record labelled by a recorded act (§1.6; §9.15 G3)", [(P['08.32'], 116)]),
    ('P5-21', "which matches A1-as-form, every standing change in the record labelled by a recorded act (§1.6; §9.15 G3)", [(P['08.33'], 117)]),
    ('P5-22', "agreed with A1-recognized (no grant named", [(P['08.146'], 1)]),
    ('P5-22', "The act rule agreed with A1-recognized (only by a recorded act)", [(P['08.146'], 36)]),
    ('P5-23', "recognized standing enters only at the top, from human acts", [(P['08.117'], 81)]),
    ('P5-24', "which follows from A1-recognized and provenance ≠ standing", [(P['03.05'], 46), (RG, 'CON-0260')]),
    ('P5-25', "So grant authority (Ch. 1 §1.2 L86) is **act ∧ scope ∧ time**:", [(P['02.08'], 33)]),
    ('P5-26', "This is §1.6's conditions (act ∧ scope ∧ time, grant authority) and §1.14.1's act window.", [(P['09.07'], 122)]),
    ('P5-27', "Ind: the Professor's reading of `scripts/lib/config-guard.sh` L6; not re-checked in review)", [(P['02.08'], 276)]),
    ('P5-28', "(§2.8.8; CON-0083, provisional; §5.4 C4, limit 2)", [(P['08.190'], 50), (P['08.190'], 54)]),
    ('P5-29', "S0113's five knowledge conditions onto E1–E8 and the candidates E9 and E10 (provisional; CON-0082, CON-0083; Ch. 2 §2.8.8);", [(MP, 391)]),
    ('P5-30', "a must-never only (CON-0080, provisional; §5.4 C9)", [(MP, 363), (SU, 405)]),
    ('P5-31', "S0581's projection being a homonym of CON-0260 (§8.153.3 L58; §8.151 C1), not in direction with the book's projection defined by regeneration [Int]", [(P['08.159'], 37)]),
    ('P5-32', "**KOS-DP-01 and L336 agree with A1-de-jure** (a norm; §1.6, where nothing but an act confers recognized standing, given A1, stipulated), with the companion grant premise (§1.13), and with §1.14", [(P['08.107'], 50)]),
    ('P5-33', "is in form what the book already says of its own answers for Req's core, given recorded versions, except after a recorded removal, and open for two inputs that carry no version (covers", [(P['08.144'], 63)]),
    ('P5-33', "given recorded versions, except after a recorded loss, and open for covers and the link (T10-11)", [(P['08.144'], 1)]),
    ('P5-34', "it is a projection of the record only where it is regenerated from it (CON-0260), as §8.17 requires a second representation to be", [(P['08.22'], 125)]),
    ('P5-35', "state a projection where regenerated from it (CON-0260)", [(P['08.23'], 48)]),
    ('P5-35', "any stored state derived from it is a projection where it is regenerated from it (CON-0260), as", [(P['08.23'], 50)]),
    ('P5-36', "(d) S0759's M_t in Ω − M_t (S0759 L544)", [(TD, 26)]),
    ('P5-36', "(e) S0765's I for Interpretation in O → R → I → K → U (S0765 L1468)", [(TD, 26)]),
]
S4 = [  # (item, Part 4 row, string, sites) from STAGE2-PART-4.md §1, at the sites STAGE2-PART-5.md §1.4 names
    ('P5-37', '#10', "where that acceptance confers standing", [(P['08.202'], 89)]),
    ('P5-37', '#11', "The book already holds the first split, in form.", [(P['08.202'], 10)]),
    ('P5-37', '#11', "the book keeps conflicts apart in the same direction", [(P['08.202'], 13)]),
    ('P5-38', '#14', "an observation a projection/reconstruction", [(IX, 217), (SU, 432)]),
    ('P5-38', '#17', "Zero as an indirect trigger of dimension discovery in direction", [(MP, 376)]),
    ('P5-39', '#23', "the replies agree it does not, and the book agrees in direction, for the world half (C3)", [(P['08.203'], 91)]),
    ('P5-39', '#24', "But the book records no conflict between two non-rule assertions", [(P['08.203'], 10)]),
    ('P5-39', '#24', "the book already keeps the old fact, in direction, and agrees with the link to the old version in the link only", [(P['08.203'], 11)]),
    ('P5-40', '#25', "versions created on evidence alone a divergence for standing", [(P['08.203'], 1), (MP, 377)]),
    ('P5-40', '#26', "against revocation by an act where read as standing (§8.136 C1)", [(MP, 377)]),
    ('P5-41', '#40', "on the reading that the earlier version is S0778's Σ_3 (§8.202 C4)", [(IX, 219), (SU, 434)]),
    ('P5-41', '#41', "§8.203 C1's [Ded, from the file's own terms, with an Int step]", [(P['08.204'], 1), (MP, 378)]),
    ('P5-41', '#41', "its [Ded, from the file's own terms, with an Int step]", [(IX, 219), (SU, 434)]),
    ('P5-41', '#42', "§8.203 C4's [Ded, from the file's own terms]", [(P['08.204'], 1), (IX, 219), (MP, 378)]),
    ('P5-41', '#43', "§8.202 C2's [Ded, from the file's own terms, with an Int step]", [(P['08.204'], 1), (IX, 219), (SU, 434), (MP, 378)]),
    ('P5-42', '#44', "further rivals within the line", [(MP, 378)]),
    ('P5-42', '#44', "knowledge change with no counterpart in D", [(MP, 378)]),
    ('P5-42', '#44', "only where read as a stored state not recomputed or as conferring standing", [(MP, 378), (P['08.204'], 1)]),
    ('P5-42', '#49', "the book already asks, in form, for one object and one scope", [(P['08.204'], 10)]),
    ('P5-42', '#49', "a state that has no counterpart in the book's record", [(P['08.204'], 10)]),
    ('P5-43', '#57', "the contested class for conflicting evidence on one item (§9.18 L67)", [(IX, 219), (SU, 434), (MP, 378)]),
    ('P5-44', '#22', "Input to §10.2 G7; not decided", [(P['08.202'], 69)]),
    ('P5-44', '#37', "**T8-15** (notation overloads): S0783's A_i for the assertion (L70)", [(P['08.203'], 68)]),
    ('P5-44', '#55', "**T8-15** (notation overloads): S0784's E for Entity and for Evidence (L220, L312)", [(P['08.204'], 84)]),
]
c5, c4 = base(REC), git('show', f'{B}:./{R}STAGE2-PART-4.md')
g0 = sorted({i for i, s, _ in S5 if s not in c5} | {f'{i} {r}' for i, r, s, _ in S4 if s not in c4})
changed = [p[len(pre):] for p in git('diff', '--name-only', B, '--', '06-theory/').split() if p] + \
          [p for p in git('ls-files', '--others', '--exclude-standard', '06-theory/').split() if p]
def head(p): return subprocess.run(['git', 'show', f'HEAD:./{p}'], cwd=L, capture_output=True).stdout
g1 = sorted({p for p in changed if p not in FILES + [REC, DIFF] and (L / p).exists() and (L / p).read_bytes() != head(p)})
for p in FILES:
    if p not in CLS and len(base(p).splitlines()) != len(now(p).splitlines()): g1.append(f'{p}: line count')
g2 = []
for p in CLS:
    b, n = base(p).splitlines(), now(p).splitlines()
    if n[:len(b)] != b: g2.append(f'{p.split("/")[-1]} lines at base')
    if any('S0755–S0786' not in x for x in n[len(b):]): g2.append(f'{p.split("/")[-1]} row without S0755–S0786')
if len(now(CLS[3]).splitlines()) <= len(base(CLS[3]).splitlines()): g2.append('08.99 no row')
g3 = []
for i, s, sites in S5 + [(i, s, st) for i, _, s, st in S4]:
    for p, ln in sites:
        t = now(p).splitlines()
        line = next((x for x in t if x.startswith(ln + '\t')), '') if isinstance(ln, str) else (t[ln - 1] if ln <= len(t) else '')
        if s not in line: g3.append(f'{i} {p.split("/")[-1][:8]} L{ln}')
def run(*a): return subprocess.run([sys.executable, '-I', *a], cwd=L, capture_output=True, text=True)
T = 'tmp/tools/'
chf = [p for p in FILES if p in changed]
m = run(T + 'mechanical_checks.py', '--root', '.', '--files', *chf) if chf else None
g4 = [] if chf and m.returncode == 0 else [f'mechanical_checks exit {m.returncode if m else "not run"}']
secs = [P[n] for n in SEC if P[n] in changed]
q = run(T + 'corpus_quote_check.py', *secs).stdout if secs else ''
nf = re.findall(r'(\d+) not found', q)
if not nf or any(x != '0' for x in nf): g4.append('corpus_quote_check: not found ' + (','.join(nf) or 'unparsed'))
args = []
for n in SEC:
    if P[n] in changed: args += ['--section', n]
cc = run(T + 'claim_copies_check.py', '--root', '.', *args).stdout if args else ''
CH = {}
for p in chf:
    b, n = base(p).splitlines(), now(p).splitlines()
    CH.setdefault(p.split('/')[-1], set()).update({i for i, (x, y) in enumerate(zip(b, n), 1) if x != y} | set(range(len(b) + 1, len(n) + 1)))
def key(cells): return tuple(x.strip() for x in cells[:3])
def onchanged(c):
    mm = re.search(r'L(\d+)$', c[1]); fn = c[2].split('/')[-1]
    return bool(mm) and int(mm.group(1)) in CH.get(fn, set())
flags = collections.Counter(key(r.split('|')[1:4]) for r in cc.splitlines()
                            if re.match(r'^\| [A-Z]{1,2}\d', r) and onchanged([x.strip() for x in r.split('|')[1:4]]))
rb, rn = base(REC).splitlines(), now(REC).splitlines(); tail = rn[len(rb):]
disp = collections.Counter()
for r in tail:
    c = r.split('|')
    if len(c) >= 6 and re.match(r'^ [A-Z]{1,2}\d', c[1]) and re.match(r'^\s*(false alarm|Part 5|batch|carried)', c[-2]): disp[key(c[1:4])] += 1
g5 = [f'{k[0]} {k[1]} {k[2][:12]}' for k, v in flags.items() if disp[k] < v]
g6 = [] if rn[:len(rb)] == rb and len(rb) == 169 and tail else ['record L1-L169 changed or not extended']
tt = '\n'.join(tail)
g6 += [f'P5-{i:02d}' for i in range(1, 45) if f'P5-{i:02d}' not in tt]
g6 += [x for x in ('inbound_citations.py', 'mechanical_checks.py', 'corpus_quote_check.py', 'register_home_check.py', 'claim_copies_check.py')
       if x not in tt]
if not re.search(r'found site|no site found', tt): g6.append('§3 grep result')
g7 = [] if (L / DIFF).exists() and (L / DIFF).read_bytes() == subprocess.run(['git', 'diff', B, '--', *FILES], cwd=L,
      capture_output=True).stdout else ['diff file missing or not equal']
RES = [('G0 strings from the commissions', g0), ('G1 files and line counts', g1), ('G2 change logs', g2), ('G3 K-C strings at their sites', g3),
       ('G4 mechanical and quote checks', g4), (f'G5 copies-check flags on changed lines disposed ({sum(flags.values())} flags)', g5),
       ('G6 the record', g6), ('G7 the diff file', g7)]
for lab, x in RES: print(('PASS ' if not x else 'FAIL ') + lab + ('' if not x else f' ({len(x)}: {x[:6]})'))
sys.exit(1 if any(x for _, x in RES) else 0)
