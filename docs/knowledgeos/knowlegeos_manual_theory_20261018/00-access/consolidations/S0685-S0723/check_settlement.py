#!/usr/bin/env python3
"""The Governance Engineer's check of the settlement of consolidation S0685-S0723, written before the settlement's records are
written into the book's files (the Professor's drafts SETTLEMENT.md and CARRY-TO-S0724-ONWARD.md exist uncommitted; BOOK-OUTLINE
L222, the HANDOVER-S0724 addendum and the CONTEXT entry do not yet). It tests what the Principal's decisions require; it judges
no finding and edits nothing. Read-only: git, file reads.
S1  the Principal's words quoted verbatim, each also standing in the decision record: 13:49:20Z (Q1-Q5), 15:33:04Z (three lines),
    16:17:56Z; the merge (14:35:17Z) and the one-verifier rule (14:48:21Z) named
S2  Parts 1, 2, 4 with their commits (73b4d0415, 4f1223e6b, 4d87879f7) and each verifier report's commit
S3  the stage-2 commits touched only 06-theory/ (no methodology, access, tool or corpus file)
S4  every TRACEABILITY row (T01-T52) named in a stage-2 record or SETTLEMENT.md, by its row ID or by all its finding IDs
S5  the fixed review records unchanged: each file of the folder's SHA256-*.txt matches; TRACEABILITY and C3-TERMS unchanged since
    the proposal commit b56a144ce
S6  K11: the verifier figures as the GE recorded them (97,998; 249,766; 431,970; 317,940; 1,097,674); the readers' sum and the
    total add up; the compaction caveat; the Professor's session not measured
S7  §3: both verifiers' access disclosures recorded (Part 2, Part 4 directory listing)
S8  T13 under option (c) with 15:33:04Z, in the settlement and in the carry list
S9  the carry list: 16 items; item 6 T8-13; item 8 holds C43, 05.04 L199, CON-0080, Ch. 10 L306/L311, BOOK-OUTLINE L175; item 15 T13
S10 Q5 not read as activation: the settlement and the handover addendum say reading resumes at S0724 under v1.7 once synchronised
    and activated; neither says v1.7 is in force
S11 BOOK-OUTLINE L222: "settled in stage 2, 2026-12-04" and the settlement's path; "**opened** 2026-12-04" gone from L222; line count
    unchanged
S12 the HANDOVER-S0724 addendum names SETTLEMENT.md and CARRY-TO-S0724-ONWARD.md
S13 .claude/CONTEXT.md: an entry for this lane naming "consolidation S0685–S0723 … SETTLED" (the C200 entry's "SPAN … C200 SETTLED" does not count) and S0724 pending v1.7
Note (added after the handover addendum was written): S10 and S12 first found the addendum only under a heading beginning
"## Addendum"; the handover numbers its sections, and the addendum is "## 8. Addendum: …". The pattern now allows a section number.
The GE's correction of the GE's own test, made after the text was written; recorded in the session log.
Usage: python3 -I 00-access/consolidations/S0685-S0723/check_settlement.py"""
import csv, hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]; REPO = L.parents[2]
RV = L / '06-theory/manuscript/review/CONSOLIDATION-S0685-S0723'
def t(p): p = pathlib.Path(p); return p.read_text(encoding='utf-8') if p.exists() else ''
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True, text=True).stdout
SET = t(RV / 'SETTLEMENT.md'); CAR = t(L / '06-theory/manuscript/review/CARRY-TO-S0724-ONWARD.md'); HO = t(L / '06-theory/HANDOVER-S0724.md')
DR = t(L / '03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md'); CTX = t(REPO / '.claude/CONTEXT.md')
R = []
def ck(c, ok, lab): R.append((c, bool(ok), lab))
Q = ["Q1 yes. Q2 option (ii). Q3 keep PROVISIONAL for CON-0183 and CON-0270, recording A's verdicts. Q4 mark [Int], keep PROVISIONAL. Q5 X-1 continues; reading resumes at S0724 under v1.7, once it is synchronised and activated.",
     "Part 2: apply all of the verifier's exact fixes (its §8, items 1–10) in one batch; the two Ch. 10 lines are carried; for #12 the Professor may instead cite a supporting passage.",
     "Part 4 may start now on its own files; map and register edits wait until Part 2 commits; commits stay in sequence.",
     "T13 (Ch. 9 and Part 4), and the held B-16 and C-10: option (c), carried unapplied, with the reason that the moves would shift cited lines.",
     "Part 4: apply the verifier's exact fixes, items 1–9, in one batch; item 8 by option (b); item 10 record-only."]
ck('S1', all(q in SET and q in DR for q in Q) and all(k in SET for k in ('13:49:20Z', '15:33:04Z', '16:17:56Z', '14:35:17Z', '14:48:21Z')), 'the Principal quoted verbatim; decisions named')
ck('S2', all(k in SET for k in ('73b4d0415', '4f1223e6b', '4d87879f7', 'a547dc555', '0c4fb54a5', 'fd5375681', 'd010b8089')), 'Parts and verifier reports with commits')
names = set(); [names.update(git('show', '--name-only', '--format=', c).split()) for c in ('73b4d0415', '4f1223e6b', '4d87879f7')]
ck('S3', names and all(n.startswith('docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/') for n in names), 'stage-2 commits only under 06-theory/')
stg = SET + ''.join(t(RV / f'STAGE2-PART-{i}.md') for i in (1, 2, 4))
rows = [r['row'] for r in csv.DictReader(open(RV / 'TRACEABILITY.tsv', encoding='utf-8'), delimiter='\t')]
FID = re.compile(r'\b(?:I-\d+|[ABCE]-\d+|D2-\d+|G-\d+|D F\d+|F-H\d+)\b')
trs = list(csv.DictReader(open(RV / 'TRACEABILITY.tsv', encoding='utf-8'), delimiter='\t'))
miss4 = [r['row'] for r in trs if not re.search(rf"\b{r['row']}\b", stg) and not (FID.findall(r['findings']) and all(f in stg for f in FID.findall(r['findings'])))]
ck('S4', len(trs) == 52 and not miss4, f'every TRACEABILITY row named in a record, by row or by all its finding IDs (S0651-S84 form) {miss4}')
bad = []
for s in RV.glob('SHA256-*.txt'):
    for line in t(s).split('\n'):
        if line.strip():
            h, f = line.split()[:2]
            if hashlib.sha256((RV / f).read_bytes()).hexdigest() != h: bad.append(f)
ck('S5', not bad and git('diff', '--name-only', 'b56a144ce', 'HEAD', '--', str(RV / 'TRACEABILITY.tsv'), str(RV / 'C3-TERMS.tsv')).strip() == '', f'fixed review records unchanged {bad}')
s7 = (re.search(r'^## 7\..*?(?=^## 8\.)', SET, re.M | re.S) or [''])[0]
nums = lambda labels: [int(re.search(rf'\| {re.escape(l)} \|[^|]*\| \**([\d,]+)', s7).group(1).replace(',', '')) for l in labels]
try:
    rd = nums([f'Reader {x}' for x in ('A', 'B', 'C', 'D', 'D2', 'E', 'G', 'H')]); vf = nums(['Verifier Part 1, first', 'Verifier Part 1, second', 'Verifier Part 2 (merged)', 'Verifier Part 4'])
    it = nums(['Integration'])[0]
    ok6 = vf == [97998, 249766, 431970, 317940] and '2,354,299' in s7 and sum(rd) == 2354299 and sum(vf) == 1097674 and '3,536,746' in s7 \
        and sum(rd) + it + sum(vf) == 3536746 and 'compaction' in s7 and 'not measured' in s7
except Exception: ok6 = False
ck('S6', ok6, 'K11 figures add up; verifier figures as recorded; caveats')
s3 = (re.search(r'^## 3\..*?(?=^## 4\.)', SET, re.M | re.S) or [''])[0]
ck('S7', 'Part 2 verifier' in s3 and 'Part 4 verifier' in s3 and 'listed directories' in s3, 'both verifiers\' access disclosures in §3')
ck('S8', all('option (c)' in x and '15:33:04Z' in x for x in (SET, CAR)), 'T13 option (c) in settlement and carry list')
items = {int(m.group(1)): m.group(0) for m in re.finditer(r'^\| (\d+) \|.*$', CAR, re.M)}
ck('S9', sorted(items) == list(range(1, 17)) and 'T8-13' in items[6] and all(k in items[8] for k in ('C43', '05.04 L199', 'CON-0080', 'L306', 'L311', 'BOOK-OUTLINE L175'))
   and 'T13' in items[15], 'carry list: 16 items, items 6, 8, 15')
ho = (re.findall(r'^## (?:\d+\. )?Addendum.*?(?=^## |\Z)', HO, re.M | re.S) or [''])[-1]
act = lambda x: re.search(r'v1\.7 (is )?(now )?in force|v1\.7 (is )?activated', x)
ck('S10', all('S0724' in x and 'v1.7' in x and 'synchronised' in x and 'activated' in x and not act(x) for x in (SET, ho)), 'Q5 as decided; v1.7 not said to be in force')
ol = t(L / '06-theory/manuscript/BOOK-OUTLINE.md').split('\n'); l222 = ol[221] if len(ol) > 221 else ''
pre = git('show', 'HEAD:docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/BOOK-OUTLINE.md').split('\n')
ck('S11', 'settled in stage 2, 2026-12-04' in l222 and 'review/CONSOLIDATION-S0685-S0723/SETTLEMENT.md' in l222 and '**opened** 2026-12-04' not in l222 and len(ol) == len(pre)
   and l222.startswith('| S0675'), 'BOOK-OUTLINE L222 settled, line count unchanged')
ck('S12', 'SETTLEMENT.md' in ho and 'CARRY-TO-S0724-ONWARD.md' in ho, 'handover addendum names settlement and carry list')
cur = CTX[:20000]
ck('S13', re.search(r'^## .*consolidation S0685–S0723[^\n]*SETTLED.*$', cur, re.M) is not None and 'S0724' in cur, 'CONTEXT entry: settled, S0724 pending')
for c, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + c + ' ' + lab)
sys.exit(0 if all(ok for _, ok, _ in R) else 1)
