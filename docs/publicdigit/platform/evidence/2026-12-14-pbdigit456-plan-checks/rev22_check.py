# PBDIGIT-456 plan Rev 2.2 check (D-645 (1)-(5)): only §4's list, F-6, §5's PF-5/T9 statement (+ the D-645 (4) test),
# the dispositions' stated scope; §3's procedure unchanged (checked byte-for-byte against Rev 2.1, f9fead4c6).
import subprocess, sys
REPO = '__REPO__'; P = 'docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md'
b = open(REPO + '/' + P, encoding='utf-8').read()
old = subprocess.run(['git', '-C', REPO, 'show', 'f9fead4c6:' + P], capture_output=True, text=True).stdout
L = b.split('\n'); f = []
def need(c, m):
    if not c: f.append(m)
def sec(t, h, nxt):
    return t[t.index(h):t.index(nxt, t.index(h))] if h in t and nxt in t[t.index(h):] else ''
def row(prefix):
    r = [l for l in L if l.startswith(prefix)]
    return r[0] if len(r) == 1 else ''
need('**Rev 2.2**' in L[2], 'status not Rev 2.2')
need(old != '' and sec(b, '## 3 ·', '## 4 ·') == sec(old, '## 3 ·', '## 4 ·'), '§3 changed (D-645 (3): no change to the procedure)')
s4 = sec(b, '## 4 ·', '## 5 ·')
ms = row('| `scripts/observations/move-test-presence-stream.sh`')
need(ms and 'D-645 (1)' in ms and 'injection' in ms and 'C2' in ms and 'unchanged' in ms, 'D-645 (1): move script row missing or incomplete')
ro = row('| `scripts/observations/recommendation-observer.php`')
need(ro and 'D-645 (4)' in ro and 'line 49' in ro and 'evidence_refs' in ro, 'D-645 (4): recommendation-observer row missing or incomplete')
eb = row('| `developer_guide/eks_briefing/02_cli_and_observation.md`')
need(eb and 'line 194' in eb and 'D-645 (5)' in eb, 'D-645 (5): eks_briefing/02 row missing')
f6 = row('| F-6 |')
need('recommendation-observer.php:49' in f6 and 'does not read this stream' not in f6 and 'D-645' in f6, 'F-6 not corrected')
t9 = row('| **T9')
need('PF-5' not in t9.replace('does **not** catch PF-5', ''), 'T9 row still claims PF-5')
pf5 = row('| **PF-5')
need('T9' not in pf5.replace('not T9', '') and 'T8 RED' in pf5, 'PF-5 row still names T9 as catching it')
t16 = row('| **T16')
need('recommendation' in t16 and 'RED' in t16 and 'D-645 (4)' in t16, 'D-645 (4): T16 (the fact at the new path) missing')
need('## 21 ·' in b and 'D-645' in sec(b, '## 21 ·', '\n*Planning only') if '## 21 ·' in b else False, '§21 dispositions missing')
need('D-645' in row('- **Decisions:**'), 'D-645 not in traceability')
print('\n'.join(f) or 'ALL GREEN'); print(len(f), 'failing'); sys.exit(1 if f else 0)
