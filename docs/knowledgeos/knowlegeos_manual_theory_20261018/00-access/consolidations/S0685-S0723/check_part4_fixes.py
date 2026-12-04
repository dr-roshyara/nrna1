#!/usr/bin/env python3
"""GE string check of the expected wording of Part 4's batch (the Principal's decision 2026-12-04T16:17:56Z, record 892b2731e;
Rulebook v1.6 §6.5 item 1 (c)), written before the fixes. Expected wording: VERIFIER-REPORT-PART-4.md (sha256 12344458...) §1, §5,
§6, §8, §10 items 1-9; item 8 by option (b), the Professor's wording "(CON-0098, provisional)". Evidence of strings, never of
fidelity. Line numbers are those of the verified state (line counts unchanged; TODO 25). The register is read as CSV-quoted TSV.
Usage: python3 -I 00-access/consolidations/S0685-S0723/check_part4_fixes.py"""
import csv, hashlib, pathlib, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]; T6 = L / '06-theory'; M = T6 / 'manuscript'
def r(p): return (T6 / p).read_text(encoding='utf-8')
def s8(n): return next((M / 'chapter_08').glob(f'08.{n}-*.md')).read_text(encoding='utf-8')
def ln(t, n): return t.split('\n')[n - 1]
s188, s189, s190, s192, s193 = (s8(n) for n in ('188', '189', '190', '192', '193'))
idx = r('manuscript/chapter_08/08.00-index.md'); summ = r('manuscript/SUMMARIES/08.SUMMARY.md'); mp = r('THEORY-MAP.md')
g504 = r('manuscript/chapter_05/05.04-gap-operator.md')
rec = r('manuscript/review/CONSOLIDATION-S0685-S0723/STAGE2-PART-4.md')
w195 = r('manuscript/review/C195-S0692-S0703/WINDOW-NOTES.md'); w196 = r('manuscript/review/C196-S0706/WINDOW-NOTES.md')
reg = {x[0]: x for x in csv.reader((T6 / 'CONCEPT-REGISTER.tsv').open(encoding='utf-8'), delimiter='\t') if x}
REP = M / 'review/CONSOLIDATION-S0685-S0723/VERIFIER-REPORT-PART-4.md'
I07 = 'the inclusion K ⊆ I, under all true information, unable to express an error, a sound extraction assumed, and, under all logically possible information, unable to tell knowledge from error [Ded]'
I25N, I25O = '(§9.19.8 L386; T9-03, T9-04)', '(T9-04; §9.19.8 L386)'
c195 = w195.split('Consolidation S0685–S0723, stage 2 Part 4')[-1]; c196 = w196.split('Consolidation S0685–S0723, stage 2 Part 4')[-1]
T = [
 ('1 I-07 summary L402, map L362', I07 in ln(summ, 402) and I07 in ln(mp, 362)),
 ('2 I-13 §8.193 L22', "little of S0720's text occurs in S0719, and little of S0719's in S0706 (measured in the window's administration)" in ln(s193, 22)
     and "little of either's text occurs in the other or in S0706" not in s193),
 ('3 I-13 §8.192 L66 (and L60: no ranking "least")', "repeat it much less or not at all (measured in the window's administration)" in ln(s192, 66)
     and 'least' not in ln(s192, 66) and 'Rules 2 and 3 least' not in ln(s192, 60)),
 ('4a I-19 [Int] at §8.189 L27, L28, §8.190 L50, L55, index L205', all('(§8.194 C1) [Int]' in x for x in (ln(s189, 27), ln(s189, 28), ln(s190, 50), ln(s190, 55), ln(idx, 205)))),
 ('4b I-19 [Int] at 05.04 L97', 'not shown a further kind of nothing [Int]' in ln(g504, 97)),
 ('4c I-19 §8.188 L60', 'its citations found faithful, four in part for their line spans (§8.194 C1)' in ln(s188, 60) and 'found as cited' not in ln(s188, 60)),
 ('5a I-21 map L552 decisions scoped to the six duplicates', "S0689, S0690, S0701, S0702, S0714 and S0722 exact duplicates, counted once, by the Principal's decisions 2026-12-04T07:36:55Z and 07:39:38Z" in ln(mp, 552)),
 ('5b I-21 record row lists map L363', any(x.startswith('| I-21') and 'L363' in x for x in rec.split('\n'))),
 ('6 I-25 T9-03 added at the six sites, old form gone', (s189 + idx + mp).count(I25N) >= 6 and I25O not in s189 + idx + mp),
 ('7a C196 annotation', 'I-13 (L27: the similarity figure, already recorded at L7 of this file)' in c196),
 ('7b C195 annotation: the findings list (before "Administration moved") names L23 and L28; corrected before the fix, the first form passed vacuously',
     'L23' in c195.split('Administration moved')[0] and 'L28' in c195.split('Administration moved')[0]),
 ('8 §8.189 L27 option (b); register status; record reason names the basis cell', '(CON-0098, provisional)' in ln(s189, 27) and '(CON-0098, not yet reviewed)' not in s189
     and reg['CON-0098'][7].strip().upper() == 'PROVISIONAL' and any('CON-0098' in x and 'basis' in x for x in rec.split('\n'))),
 ('9 §4a TODO L22, L23 relabelled', 'edited at Part 4 (I-09)' in rec and 'new row T8-13 (I-28–I-32); restates no corrected wording' in rec),
 ('register parses, 14 fields', {len(x) for x in reg.values()} == {14}),
 ('report unchanged', hashlib.sha256(REP.read_bytes()).hexdigest().startswith('12344458374bec19')),
]
for lab, v in T: print(('PASS ' if v else 'FAIL ') + lab)
sys.exit(0 if all(v for _, v in T) else 1)
