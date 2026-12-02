#!/usr/bin/env python3
"""Check of the v1.6 follow-up review commission and, with --reports, its saved reports (decision addendum
2026-12-02T21:06:50Z §4). Written before the commission. Exit 0 = all pass."""
import hashlib, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parents[1]
C = M / 'RULEBOOK-v1.6-FOLLOW-UP-REVIEW-COMMISSION.md'
t = C.read_text(encoding='utf-8') if C.exists() else ''
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)
MAJ = ['L-%d' % i for i in (1, 2, 3, 4, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15)] + ['T-%d' % i for i in (1, 2, 3, 4, 8, 9, 10, 12, 14, 16, 17, 18)]
check('F1 commission exists; cites the decision; follow-up review only', C.exists() and '2026-12-02T21:06:50Z' in t and 'review only' in t.lower())
copy = re.findall(r'^- `(/[^`]+)`', t, re.M)
check('F2 copy list: absolute paths, all exist', len(copy) >= 10 and all(pathlib.Path(p.split('#')[0]).exists() for p in copy),
      [p for p in copy if not pathlib.Path(p.split('#')[0]).exists()])
need = ['RULEBOOK-v1.6-DRAFT.md', 'RULEBOOK-v1.6-TRACEABILITY.tsv', 'RULEBOOK-v1.6-CORRECTION-REPORT.md', 'RULEBOOK-v1.6-REVIEW-RESPONSE-MATRIX.md',
        'RULEBOOK-v1.6-REVIEW-LANE.md', 'RULEBOOK-v1.6-REVIEW-THEORY.md', 'RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md', 'RULEBOOK-v1.5.md',
        'RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md', 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md#L1883-L2194']
check('F3 package holds the corrected draft, matrix, correction report, response matrix, both original reports, open issues, '
      'v1.5, the proposed amendments and the v1.6 decision lines', all(any(p.endswith(n) for p in copy) for n in need),
      [n for n in need if not any(p.endswith(n) for p in copy)])
check('F4 focused mandate: the corrected provisions and the closure of every major finding, each named', '## Mandate' in t
      and all(re.search(rf'\b{m}\b', t) for m in MAJ), [m for m in MAJ if not re.search(rf'\b{m}\b', t)])
check('F5 adversarial; verdict per major finding closed / partly / not closed; new defects introduced by the corrections',
      all(k in t for k in ['adversarial', 'closed / partly closed / not closed', 'introduced by the corrections']))
check('F6 models disclosed: Opus and Sonnet, one family; not independent model judgement', all(k in t for k in ['Opus', 'Sonnet', 'one model family', 'not independent model judgement']))
check('F7 originals immutable; follow-up reports separate records', 'immutable' in t and 'RULEBOOK-v1.6-FOLLOW-UP-REVIEW-LANE.md' in t and 'RULEBOOK-v1.6-FOLLOW-UP-REVIEW-THEORY.md' in t)
check('F8 restrictions: no edits, blind to each other, no Principal decisions, access limits', all(k in t for k in ['must not edit', 'each other', 'Principal decision', 'git history', 'glob']))
if '--reports' in sys.argv:
    for n in ('LANE', 'THEORY'):
        R = M / f'RULEBOOK-v1.6-FOLLOW-UP-REVIEW-{n}.md'; H = M / f'SHA256-RULEBOOK-v1.6-FOLLOW-UP-REVIEW-{n}.txt'
        check(f'F9 {n} follow-up report saved; sha256 recorded and matching', R.exists() and H.exists()
              and hashlib.sha256(R.read_bytes()).hexdigest() in H.read_text())
    ok = all(hashlib.sha256((M / f'RULEBOOK-v1.6-REVIEW-{n}.md').read_bytes()).hexdigest() in (M / f'SHA256-RULEBOOK-v1.6-REVIEW-{n}.txt').read_text() for n in ('LANE', 'THEORY'))
    check('F10 the original reports unchanged', ok)
    # pinned to the review period (6cdeec3f3 .. 433ea7047, where the reports were saved); the second correction
    # round (decision 2026-12-02T21:33:47Z) changes the draft afterwards, as authorised
    r = subprocess.run(['git', 'diff', '--quiet', '6cdeec3f3', '433ea7047', '--', 'RULEBOOK-v1.6-DRAFT.md', 'RULEBOOK-v1.6-TRACEABILITY.tsv'], cwd=M)
    check('F11 the corrected draft and matrix unchanged during the follow-up review (6cdeec3f3 to 433ea7047)', r.returncode == 0)
print(f'\n{len(fails)} failing' if fails else '\nall checks pass'); sys.exit(1 if fails else 0)
