#!/usr/bin/env python3
"""Check of the v1.6 review commission (decision addendum 2026-12-02T20:47:37Z). Written before the commission.
After the reviews: also the saved reports (verbatim, sha256) and the GE response matrix (positions kept, nothing applied).
Run with --reports to include the post-review checks. Exit 0 = all pass."""
import hashlib, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parents[1]; LANE = M.parent; REPO = LANE.parents[2]
C = M / 'RULEBOOK-v1.6-REVIEW-COMMISSION.md'
t = C.read_text(encoding='utf-8') if C.exists() else ''
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)
check('C1 commission exists, cites the authorising decision, review only', C.exists() and '2026-12-02T20:47:37Z' in t
      and 'review only' in t.lower() and 'not authorise' in t)
copy = re.findall(r'^- `(/[^`]+)`', t, re.M)
check('C2 one copy list, absolute paths, every file exists', len(copy) >= 8 and all(pathlib.Path(p.split('#')[0]).exists() for p in copy),
      [p for p in copy if not pathlib.Path(p.split('#')[0]).exists()])
need = ['RULEBOOK-v1.6-DRAFT.md', 'RULEBOOK-v1.6-TRACEABILITY.tsv', 'RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md', 'RULEBOOK-v1.5.md',
        'PRINCIPAL-DECISION-RECORD-RULES-20261018.md', 'RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md']
check('C3 the package holds the draft, matrix, open issues, v1.5, the decision lines and the register',
      all(any(p.endswith(n) or n in p for p in copy) for n in need), [n for n in need if not any(n in p for p in copy)])
mat = (M / 'RULEBOOK-v1.6-TRACEABILITY.tsv').read_text(encoding='utf-8')
ev = set(re.findall(r'`(00-access/[^`]+\.md)`', mat))
check('C4 every 00-access evidence file the matrix cites is named in the copy list', all(any(e in p for p in copy) for e in ev),
      [e for e in ev if not any(e in p for p in copy)])
check('C5 both reviewers receive the same package (one list, stated)', 'same package' in t and t.count('## Copy list') == 1)
check('C6 mandate items 1–10', all(re.search(rf'^{i}\. ', t.split('## Mandate', 1)[-1], re.M) for i in range(1, 11)) and '## Mandate' in t)
check('C7 open issues: §1 questions 1–7 and §3 limitations 1–7 named for explicit assessment',
      '§1' in t and '§3' in t and 'all fourteen' in t)
check('C8 severity scale critical / major / minor / recommendation', all(k in t for k in ['critical', 'major', 'minor', 'recommendation']))
check('C9 restrictions: no edits, no contact with each other or the Professor, no Principal decisions, no experiments authorised; '
      'access limits (no git history, no corpus or book text, no globs)',
      all(k in t for k in ['must not edit', 'each other', 'Professor', 'Principal decision', 'experiment', 'git history', 'corpus', 'glob']))
check('C10 RQ-07: the ten responsibilities not invented; limitation recorded', 'ten' in t and 'not invent' in t)
check('C11 deliverables: severity, exact location, evidence and reasoning, contradictions or omissions, correction, '
      'disagreements and limitations; starting-context disclosure', all(k in t for k in
      ['severity', 'location', 'evidence', 'contradiction', 'correction', 'limitation', 'starting context']))
check('C12 models stated from the definitions; independence of judgement not claimed', 'opus' in t and 'not claimed' in t)
if '--reports' in sys.argv:
    for name in ('LANE', 'THEORY'):
        R = M / f'RULEBOOK-v1.6-REVIEW-{name}.md'; H = M / f'SHA256-RULEBOOK-v1.6-REVIEW-{name}.txt'
        ok = R.exists() and H.exists() and hashlib.sha256(R.read_bytes()).hexdigest() in H.read_text()
        check(f'C13 {name} report saved, sha256 recorded and matching', ok)
    X = M / 'RULEBOOK-v1.6-REVIEW-RESPONSE-MATRIX.md'
    x = X.read_text(encoding='utf-8') if X.exists() else ''
    ids = set()
    for name in ('LANE', 'THEORY'):
        R = M / f'RULEBOOK-v1.6-REVIEW-{name}.md'
        if R.exists(): ids |= {f'{name[0]}-{i}' for i in re.findall(r'^\| ?([A-Z]{0,3}-?\d+) ?\|', R.read_text(encoding='utf-8'), re.M)}
    check('C14 response matrix exists; every finding of both reports has a row', X.exists() and ids != set()
          and all(i in x for i in ids), sorted(i for i in ids if i not in x)[:10])
    check('C15 matrix keeps each reviewer\'s position; agreement marked; GE proposal separate; nothing applied',
          all(k in x for k in ['Reviewer position', 'Agreement', 'GE proposal', 'not applied']))
    r = subprocess.run(['git', 'diff', '--quiet', '1875542cf', '954c80874', '--', 'RULEBOOK-v1.6-DRAFT.md', 'RULEBOOK-v1.6-TRACEABILITY.tsv'], cwd=M)
    check('C16 draft and matrix unchanged from the commission (1875542cf) to the response matrix (954c80874); the correction round '
          '(addendum 2026-12-02T21:06:50Z) changes them afterwards', r.returncode == 0)
print(f'\n{len(fails)} failing' if fails else '\nall checks pass'); sys.exit(1 if fails else 0)
