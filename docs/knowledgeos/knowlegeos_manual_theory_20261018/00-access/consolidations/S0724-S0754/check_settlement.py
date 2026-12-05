#!/usr/bin/env python3
"""The Governance Engineer's check of the settlement of consolidation S0724-S0754, written before the settlement's records are
written (Parts 1-4 committed: b0edb3e3b, cc6ce1c1b, 5d3a7c074, 5369a271a; SETTLEMENT.md, CARRY-TO-S0755-ONWARD.md, BOOK-OUTLINE
L223, the HANDOVER-S0755 addendum and the CONTEXT entry not yet written). It tests what the Principal's decisions and the approved
proposal (SETTLEMENT-PROPOSAL.md §11, §12; decision 2026-12-05T13:39:11Z) require; it judges no finding and edits nothing.
Read-only: git, file reads. A pass is evidence of strings, never of fidelity.
S1  the Principal's answers quoted verbatim in SETTLEMENT.md, each also standing in the decision record, with their receipt times
    07:39:54Z, 13:39:11Z, 16:11:59Z, 16:57:59Z, 17:32:21Z
S2  Parts 1-4 with their commits and each verifier report's commit (94e0bf851, f20d8f923, 545efabb4, eb62c7c08)
S3  the four stage-2 commits touched only 06-theory/ (no methodology, access, tool or corpus file)
S4  every integration finding ID (S-01-S-37 less S-32, S-02b; R-01-R-31; S-38 not used) named in a stage-2 record or SETTLEMENT.md,
    by its ID or within a stated range (e.g. "R-17–R-26")
S5  the fixed review records unchanged: each file of the folder's SHA256-*.txt matches; C3-TERMS.tsv and SETTLEMENT-PROPOSAL.md
    unchanged since the proposal commit 1e542b339
S6  K11: the four verifiers' figures as the GE measured them from the session records (output 108,327; 99,876; 126,094; 111,532;
    cache read 16,238,163; 11,276,448; 17,602,843; 15,832,972); the readers' harness figures from the dispatch record and their sum
    1,761,627; the integration's 394,677; the Professor's session "not measured"
S7  the planted-gap guard (proposal §4, binding): the four plant lines of the working book at HEAD equal the book at the copy commit
    f7e338ac8 (10.02 L123, 08.193 L54, 08.195 L62, 08.197 L20), and SETTLEMENT.md names S-33 and the guard
S8  S-09 and S-10 as corrections of record, with C204 §10 point 1 open, in SETTLEMENT.md and the carry list
S9  the carry list CARRY-TO-S0755-ONWARD.md: items 1-18 (proposal §11), item 17 E10, item 18 §9.20 L65; N-2 (annotation density,
    carried from Part 3) in SETTLEMENT.md or the carry list
S10 Q3 not presumed: SETTLEMENT.md and the handover addendum name Q3 and S0755; neither says X-1 or X-7 continues or stops, nor that
    Q3 is decided or answered
S11 the checks of proposal §12 recorded: register_home_check, mechanical_checks and corpus_quote_check named in SETTLEMENT.md; the
    development agenda T8-12, T8-13, T8-14 in it
S12 BOOK-OUTLINE L223: starts "| S0700", holds "settled in stage 2, 2026-12-05" and "review/CONSOLIDATION-S0724-S0754/SETTLEMENT.md";
    "**open**" gone from L223; line count unchanged (247)
S13 the HANDOVER-S0755 addendum (a heading "## Addendum" or "## N. Addendum") names SETTLEMENT.md and CARRY-TO-S0755-ONWARD.md
S14 .claude/CONTEXT.md: a heading in its first 20,000 characters naming "consolidation S0724–S0754" and "SETTLED", and S0755
Usage: python3 -I 00-access/consolidations/S0724-S0754/check_settlement.py"""
import hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]; REPO = L.parents[2]
P = 'docs/knowledgeos/knowlegeos_manual_theory_20261018/'
RV = L / '06-theory/manuscript/review/CONSOLIDATION-S0724-S0754'
def t(p): p = pathlib.Path(p); return p.read_text(encoding='utf-8') if p.exists() else ''
def git(*a): return subprocess.run(['git', *a], cwd=REPO, capture_output=True, text=True).stdout
SET = t(RV / 'SETTLEMENT.md'); CAR = t(L / '06-theory/manuscript/review/CARRY-TO-S0755-ONWARD.md'); HO = t(L / '06-theory/HANDOVER-S0755.md')
DR = t(L / '03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md'); CTX = t(REPO / '.claude/CONTEXT.md')
R = []
def ck(c, ok, lab): R.append((c, bool(ok), lab))
Q = ['"Approve as proposed (Recommended)"', '"(i) Corrections of record (Recommended)"', '"Leave as is (Recommended)"',
     '"Add to Part 4 (Recommended)"', '"New row, keep history (Recommended)"', '"Adopt them (Recommended)"']
TM = ('07:39:54Z', '13:39:11Z', '16:11:59Z', '16:57:59Z', '17:32:21Z')
ck('S1', SET and all(q.strip('"') in SET and q in DR for q in Q) and all(k in SET for k in TM), 'the Principal quoted verbatim; times named')
PARTS = ('b0edb3e3b', 'cc6ce1c1b', '5d3a7c074', '5369a271a'); VREP = ('94e0bf851', 'f20d8f923', '545efabb4', 'eb62c7c08')
ck('S2', SET and all(k in SET for k in PARTS + VREP), 'Parts and verifier reports with commits')
names = set(); [names.update(git('show', '--name-only', '--format=', c).split()) for c in PARTS]
ck('S3', names and all(n.startswith(P + '06-theory/') for n in names), 'stage-2 commits only under 06-theory/')
stg = SET + ''.join(t(RV / f'STAGE2-PART-{i}.md') for i in (1, 2, 3, 4))
named = set(re.findall(r'(?<![\w-])([SR]-\d{2}b?)(?!\w)', stg))
for k, a, b in re.findall(r'(?<![\w-])([SR])-(\d{2})\s*[–-]\s*(?:[SR]-)?(\d{2})(?!\w)', stg):
    named.update(f'{k}-{i:02d}' for i in range(int(a), int(b) + 1))
IDS = [f'S-{i:02d}' for i in range(1, 38) if i != 32] + ['S-02b'] + [f'R-{i:02d}' for i in range(1, 32)]
miss = [i for i in IDS if i not in named]
ck('S4', not miss, f'every integration finding named in a record {miss}')
bad = []
for s in RV.glob('SHA256-*.txt'):
    for line in t(s).split('\n'):
        if line.strip():
            h, f = line.split()[:2]
            if hashlib.sha256((RV / f).read_bytes()).hexdigest() != h: bad.append(f)
ck('S5', not bad and git('diff', '--name-only', '1e542b339', 'HEAD', '--', P + '06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/C3-TERMS.tsv',
   P + '06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/SETTLEMENT-PROPOSAL.md').strip() == '', f'fixed review records unchanged {bad}')
K = ('108,327', '99,876', '126,094', '111,532', '16,238,163', '11,276,448', '17,602,843', '15,832,972',
     '250,938', '349,392', '236,755', '300,772', '411,576', '212,194', '1,761,627', '394,677')
ck('S6', SET and all(k in SET for k in K) and 'not measured' in SET, f'K11 figures {[k for k in K if k not in SET]}')
tree = git('ls-tree', '-r', '--name-only', 'HEAD', P + '06-theory/manuscript/chapter_08', P + '06-theory/manuscript/chapter_10').split()
ok7 = True
for pre, n in (('10.02-', 123), ('08.193-', 54), ('08.195-', 62), ('08.197-', 20)):
    f = [x for x in tree if x.rsplit('/', 1)[1].startswith(pre)]
    a = git('show', f'f7e338ac8:{f[0]}').split('\n') if f else []; b = git('show', f'HEAD:{f[0]}').split('\n') if f else []
    ok7 = ok7 and len(a) >= n and len(b) >= n and a[n - 1] == b[n - 1]
ck('S7', ok7 and 'S-33' in SET and 'guard' in SET, 'plant lines unchanged since the copy; guard named')
ck('S8', all('S-09' in x and 'S-10' in x and 'correction' in x and 'C204 §10 point 1' in x for x in (SET, CAR)), 'S-09/S-10 corrections of record; C204 §10 point 1 open')
items = {int(m.group(1)): m.group(0) for m in re.finditer(r'^\| (\d+) \|.*$', CAR, re.M)}
ck('S9', sorted(items) == list(range(1, 19)) and 'E10' in items.get(17, '') and '§9.20 L65' in items.get(18, '') and ('N-2' in SET or 'N-2' in CAR),
   'carry list: 18 items, items 17 and 18; N-2')
ho = (re.findall(r'^## (?:\d+\. )?Addendum.*?(?=^## |\Z)', HO, re.M | re.S) or [''])[-1]
pres = lambda x: re.search(r'X-[17] (now )?(continues|stops|is continued|is stopped)|Q3[^.\n]*(decided|answered)', x)
ck('S10', all(x and 'Q3' in x and 'S0755' in x and not pres(x) for x in (SET, ho)), 'Q3 open; X-1 and X-7 not presumed')
ck('S11', SET and all(k in SET for k in ('register_home_check', 'mechanical_checks', 'corpus_quote_check', 'T8-12', 'T8-13', 'T8-14')), 'checks and agenda recorded')
ol = t(L / '06-theory/manuscript/BOOK-OUTLINE.md').split('\n'); l223 = ol[222] if len(ol) > 222 else ''
pre_n = len(git('show', 'f7e338ac8:' + P + '06-theory/manuscript/BOOK-OUTLINE.md').split('\n'))
ck('S12', l223.startswith('| S0700') and 'settled in stage 2, 2026-12-05' in l223 and 'review/CONSOLIDATION-S0724-S0754/SETTLEMENT.md' in l223
   and '**open**' not in l223 and len(ol) == pre_n, 'BOOK-OUTLINE L223 settled, line count unchanged')
ck('S13', 'SETTLEMENT.md' in ho and 'CARRY-TO-S0755-ONWARD.md' in ho, 'handover addendum names settlement and carry list')
cur = CTX[:20000]
ck('S14', re.search(r'^## .*consolidation S0724–S0754[^\n]*SETTLED.*$', cur, re.M) is not None and 'S0755' in cur, 'CONTEXT entry: settled, S0755')
for c, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + c + ' ' + lab)
sys.exit(0 if all(ok for _, ok, _ in R) else 1)
