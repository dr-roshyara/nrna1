#!/usr/bin/env python3
"""GE check of the A6 test commission (the activation condition of A6, decided 2026-12-04T11:43:59Z Q1: "Test it against all
five S0651 disagreements before activation"; start gate G4), written before the commission and the item file.
A1 a6-test-s0651/ITEMS-A6.tsv holds exactly items 22, 46, 69, 105, 136, each row byte-identical to its row in
   coding-test-s0651/ITEMS.tsv (sha256 77be68c9..., committed 433efc381)
A2 a6-test-s0651/COMMISSION-A6.md: sections Who you are, What you code, What you may read, What you must not open, How to code,
   What you hand back; C1 on opus, C2 on sonnet, fresh and blind; fields location and severity only; reasons
A3 may read: REVIEWER-INSTRUCTIONS.md Severity (with A6 as synchronised, d94df1ea7) and RULEBOOK-v1.7.md §10 location codes;
   ITEMS-A6.tsv
A4 must not open: coding-test-s0651/ (every earlier code, sheet, report), A6-DECISION-BRIEF-20261204.md, the decision record,
   the v1.7 response matrix, 00-access/, git history, the other coder's output
A5 the commission does not say the items were disagreements or give any earlier code (the words "disagree", "normal" as a
   code given, "high" as a code given do not appear outside the code list)
Usage: python3 -I 03-methodology/checks/check_a6_test_commission.py"""
import hashlib, pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent; D = M / 'a6-test-s0651'
def t(p): p = pathlib.Path(p); return p.read_text(encoding='utf-8') if p.exists() else ''
old = t(M / 'coding-test-s0651/ITEMS.tsv'); new = t(D / 'ITEMS-A6.tsv')
orow = {l.split('\t')[0]: l for l in old.split('\n')[1:] if l}
nrow = [l for l in new.split('\n')[1:] if l]
R = []
def ck(c, ok, lab): R.append((c, bool(ok), lab))
ck('A1', hashlib.sha256((M / 'coding-test-s0651/ITEMS.tsv').read_bytes()).hexdigest().startswith('77be68c9') and new.split('\n')[0] == old.split('\n')[0]
   and [l.split('\t')[0] for l in nrow] == ['22', '46', '69', '105', '136'] and all(orow[l.split('\t')[0]] == l for l in nrow), 'five items verbatim')
c = t(D / 'COMMISSION-A6.md')
def sec(h): return (re.search(rf'^## \d+\. {h}.*?(?=^## |\Z)', c, re.M | re.S) or [''])[0]
ck('A2', all(sec(h) for h in ('Who you are', 'What you code', 'What you may read', 'What you must not open', 'How to code', 'What you hand back'))
   and 'opus' in c and 'sonnet' in c and 'blind' in c and '`location`' in c and '`severity`' in c and 'reason' in c, 'commission sections, coders, fields')
ck('A3', all(k in sec('What you may read') for k in ('REVIEWER-INSTRUCTIONS.md', 'Severity', 'RULEBOOK-v1.7.md', '§10', 'ITEMS-A6.tsv')), 'may read')
ck('A4', all(k in sec('What you must not open') for k in ('coding-test-s0651/', 'A6-DECISION-BRIEF', 'decision record', 'RESPONSE-MATRIX', '00-access/', 'git history', 'other coder')), 'must not open')
ck('A5', c and 'disagree' not in c.lower() and not re.search(r'(coded|graded|given)\s+(as\s+)?(high|normal)', c), 'no hint of the earlier codes')
for x, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + x + ' ' + lab)
sys.exit(0 if all(ok for _, ok, _ in R) else 1)
