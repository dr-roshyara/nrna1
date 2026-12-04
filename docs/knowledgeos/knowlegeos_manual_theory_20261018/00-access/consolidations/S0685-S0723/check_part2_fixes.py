#!/usr/bin/env python3
"""GE string check of the expected wording of the merged Part 2's batch (the Principal's decision 2026-12-04T15:33:04Z; Rulebook v1.6
§6.5 item 1 (c)), written before the fixes. Expected wording: VERIFIER-REPORT-PART-2.md (sha256 08dc0337...) §1, §3, §1.4 #78.
Evidence of strings, never of fidelity. Each test names the file and the string that must be present (and, where given, the old
string that must be gone). #12 passes on either the verifier's gloss or a cited K? passage with index L41 brought into line.
Note (added after the batch, before the go): test #78 first compared raw text. The register is CSV-quoted TSV (quoted cells,
inner quotes doubled), so the verifier's raw-text fix would have left an unmatched quote; the Professor kept the CSV form, whose
parsed cells read exactly the verifier's text. The test now parses the cells as the register's tools do. This change was made after
the fix was applied; it is the GE's correction of the GE's own test, recorded in the session log.
Usage: python3 -I 00-access/consolidations/S0685-S0723/check_part2_fixes.py"""
import hashlib, pathlib, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]; C9 = L / '06-theory/manuscript/chapter_09'
def r(p): return (L / p).read_text(encoding='utf-8')
def sec(n): return next(C9.glob(f'09.{n}-*.md')).read_text(encoding='utf-8')
REP = L / '06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/VERIFIER-REPORT-PART-2.md'
reg = r('06-theory/CONCEPT-REGISTER.tsv'); idx = r('06-theory/manuscript/chapter_09/09.00-index.md'); todo = r('06-theory/manuscript/chapter_09/TODO.md')
import csv
_rows = list(csv.reader((L / '06-theory/CONCEPT-REGISTER.tsv').open(encoding='utf-8'), delimiter='\t'))
rowlens = {len(x) for x in _rows}
cells = {x[0]: next((c for c in x if 'status unchanged' in c and ('expressible' in c or 'coinciding' in c)), '') for x in _rows if x and x[0] in ('CON-0189', 'CON-0190')}
s10, s11, s13, s17, s19, s22, s23 = (sec(n) for n in ('10', '11', '13', '17', '19', '22', '23'))
T = [
 ('#2 θ(u) at §9.10 L186', ', θ(u) fixed by a stated meta-evaluator or root for policy items (F31)' in s10.split('\n')[185]),
 ('#4 turn 7 pointers replaced', '§9.16 R1 has no per-item placement row (§9.19 L42)' in s10 and 'turn 7 placed no item' not in s10 and 'turn 7 placed none' not in s10),
 ('#4 §9.13 L327', 'evaluation for other questions stays delegable (§9.16 L329)' in s13 and 'evaluation at a cut is delegable' not in s13),
 ('#12 §9.11 L7 gloss (or cited K? passage)', "here in §9.1 C6's sense, an instance of the type, to which the laws apply (index L41)" in s11
     or ('K?' in idx.split('\n')[40] and 'K?' in s11.split('\n')[6])),
 ('#16 index L25 note', 'since answered for the P-field and P-axiom senses by deliverable 1 (ii)' in idx and 'R7 survives as the P-concept test only' in idx),
 ('#72 CON-0193 follow_up', 'P-concept test' in [x for x in reg.split('\n') if x.startswith('CON-0193\t')][0]),
 ('#30/#3 S0164 wording', "S0164 lists E1–E10 under the same names" in s19 + s13 + s10 + s11 + r('06-theory/manuscript/chapter_09/09.12-evaluator-inputs.md')
     + r('06-theory/manuscript/chapter_09/09.18-evidence-in-the-record.md') and 'which S0164 carries' not in s19),
 ('#40 §9.23 L62', 'the independence results (the models) given a Req-meeting system over D, not shown (L41)' in s23),
 ('§3 TODO L11', 'not placed by turn 7 (§9.19 L42)' in todo and 'kernel membership per item in turn 7' not in todo),
 ('§3 §9.10 L165', 'turn 7 has no per-item row, §9.19 L42' in s10),
 ('§3 §9.22 L18', 'under EF, given a Req-meeting system over D (not shown, L52)' in s22),
 ('§3 §9.22 L104', 'not forced (L-mono, given a Req-meeting system over D, not shown, L52)' in s22),
 ('§3 §9.19 L226, L318', 'by kind (T4, for s₀ without kind i)' in s19 and 'and s₀ without kind i' in s19.split('\n')[317]),
 ('§3 §9.17 L64', '(CON-0261, validated; PROVISIONAL when labelled at the C31 review)' in s17),
 ('#78 stray quotes (cells parsed as CSV: the register is CSV-quoted TSV; corrected after the batch, see the note below)',
     cells.get('CON-0189', '').endswith('the sense of "expressible" (B-12); status unchanged')
     and cells.get('CON-0190', '').endswith('"coinciding" scoped to the per-carrier rule examined (B-01); status unchanged')
     and rowlens == {14}),
 ('report unchanged', hashlib.sha256(REP.read_bytes()).hexdigest().startswith('08dc033783fc1155')),
]
for lab, v in T: print(('PASS ' if v else 'FAIL ') + lab)
sys.exit(0 if all(v for _, v in T) else 1)
