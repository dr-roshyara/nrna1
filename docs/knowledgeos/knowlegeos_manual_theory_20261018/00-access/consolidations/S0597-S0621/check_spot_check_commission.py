#!/usr/bin/env python3
"""Check of the spot-check commission draft (the GE's six reported faults, 2026-12-02).
Written before the correction (RED first). Exit 0 = all pass."""
import pathlib, re, sys

HERE = pathlib.Path(__file__).resolve().parent
T = (HERE / 'SPOT-CHECK-COMMISSION-DRAFT.md').read_text(encoding='utf-8')
# The commission proper: everything before the corrections table, which quotes the old wording on purpose.
B = T.split('## D. Corrections to the first draft', 1)[0]
fails = []
def check(n, ok):
    print(('PASS ' if ok else 'FAIL ') + n)
    if not ok: fails.append(n)

check('K1 A1 states the trailer evidence and the recommended model',
      'Claude Opus 5.5' in T and 'Sonnet' in T and 'not on record in the files read' not in T)
check('K2 two stages: the list is handed back and saved before the sections are released',
      'Stage 1' in T and 'Stage 2' in T and re.search(r'saves? (it|the list)[^.]*sha256', T) is not None)
check('K3 no reading beyond the reconstruction and the claims', 'The rest of the section only where' not in B)
check('K4 the reviewer does not report its own time', 'Start and end time' not in T)
check('K5 REVIEWER-INSTRUCTIONS: what applies and what does not, stated', 'Applies' in T and 'Does not apply' in T)
check('K6 the GE, not the Professor, saves the reports', 'The Governance Engineer saves' in T)
check('K7 step 1a cited at L88-89; no shortened list of kinds',
      'L88–89' in B and 'L87–89' not in B and 'the rest of that list' not in B)
check('K8 still a draft, not dispatched; A1-A4 for decision', 'Not approved, not dispatched' in T and 'A1–A4' in T)
check('K9 frozen copies checked against the recorded hashes', 'SPOT-CHECK-DRAW.md' in T and 'sha256' in T)
check('K10 corrections recorded', '## D. Corrections to the first draft' in T)

# The Principal's approval of A1-A4 (addendum 2026-12-02T11:01:36Z)
import hashlib, json
LANE = HERE.parents[2]
DEC = (LANE / '03-methodology' / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md').read_text(encoding='utf-8')
check('K11 A1-A4 decisions recorded verbatim', 'spot-check commission A1–A4 approved' in DEC
      and '"Approved: Sonnet, option (b)."' in DEC)
check('K12 commission marks the approval', 'Approved by the Principal' in T)
check('K13 omission kept apart from the reviewer\'s own derivation',
      'not an omission' in B and 'source-supported' in B)
BOOK = HERE / 'SPOT-CHECK' / 'book'
draw = (HERE / 'SPOT-CHECK-DRAW.md').read_text(encoding='utf-8')
want = dict(re.findall(r'\| `chapter_08/(08\.1\d\d)-…` \| \d+ \| `([0-9a-f]{64})` \|', draw))
have = {p.name[:6]: hashlib.sha256(p.read_bytes()).hexdigest() for p in BOOK.glob('08.1*.md')} if BOOK.exists() else {}
check('K14 frozen copies of §8.156, §8.159, §8.161 match the draw record', len(want) == 3 and have == want)

# Dispatch arrangement (addendum on A1's stop condition)
check('K15 the Principal\'s answer on the stop condition recorded verbatim',
      'A1 stop condition: dispatch under (b) with stated limits' in DEC and '"(b) with these limits (Recommended)"' in DEC)
check('K16 commission overrides the agent definition on 00-access copies and saving, only',
      'this commission governs on these two points only' in B.lower())

# Stage 1 record (before stage 2 is released)
S = HERE / 'SPOT-CHECK'
REC = (S / 'STAGE1-RECORD.md').read_text(encoding='utf-8') if (S / 'STAGE1-RECORD.md').exists() else ''
def sha(f): return hashlib.sha256((S / f).read_bytes()).hexdigest() if (S / f).exists() else 'missing'
check('K17 both stage-1 texts saved, each sha256 in the record',
      sha('STAGE1-LIST.md') in REC and sha('STAGE1-PRECEDING-TEXT.md') in REC)
check('K18 access audited from the run record, deviations listed', 'claude-sonnet-5-5' in REC and 'L86' in REC and 'Deviations' in REC)
check('K19 stage 2 not released before the record is committed', 'stage2' not in (S / 'DISPATCH-LOG.tsv').read_text().split('stage1\treturned')[0] if (S / 'DISPATCH-LOG.tsv').exists() else False)

# Stage 2 record (execution step 5)
REC2 = (S / 'STAGE2-RECORD.md').read_text(encoding='utf-8') if (S / 'STAGE2-RECORD.md').exists() else ''
LOG = (S / 'DISPATCH-LOG.tsv').read_text() if (S / 'DISPATCH-LOG.tsv').exists() else ''
check('K20 stage-2 report saved, sha256 in the record', sha('STAGE2-REPORT.md') != 'missing' and sha('STAGE2-REPORT.md') in REC2)
check('K21 stage-2 access audited: the Bash heading listing is a deviation', 'Deviations' in REC2 and 'grep' in REC2 and 'L100' in REC2)
check('K22 severity "low" recorded as outside the instructions\' scale', '"low"' in REC2 and 'critical / high / normal' in REC2)
check('K23 the cases are one reviewer\'s, not verified by the GE', 'not verified by the Governance Engineer' in REC2)
check('K24 dispatch log: stage2 returned, with the report sha256', 'stage2\treturned' in LOG and sha('STAGE2-REPORT.md') in LOG)
check('K25 the report file name differs from §C (REPORT.md); recorded', 'REPORT.md' in REC2 and '§C' in REC2)

check('K26 record counts the reviewer\'s category cells, not only its table headings',
      'C2' in REC2 and 'unsupported' in REC2.split('Correction')[-1] and 'B4, B7' in REC2)
check('K27 every [I] item of the report is listed in the record', all(k in REC2 for k in ['B16', 'C2', 'C3', 'D1']) and 'D1 [I]' in REC2)

print(f'\n{len(fails)} failing' if fails else '\nall passed')
sys.exit(1 if fails else 0)
