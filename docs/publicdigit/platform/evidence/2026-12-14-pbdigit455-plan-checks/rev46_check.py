# PBDIGIT-455 plan Rev 4.6 check (RV-20261214-14 S2: R14-05 (b), R14-07, R14-08 (a)-(c) per D-636 (3))
import sys
b = open('__REPO__/docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md', encoding='utf-8').read()
L = b.split('\n'); f = []
def need(c, m):
    if not c: f.append(m)
def sec(h, nxt):
    return b[b.index(h):b.index(nxt)] if h in b and nxt in b else ''
need('**Rev 4.6**' in L[2], 'status not Rev 4.6')
rd = sec('### 13.0', '### 13.1')
need('risk acceptance' in rd, 'R14-08 (a): risk acceptance missing from 455-1 readiness')
need('01_development_status_automation.md' in rd, 'R14-08 (b): guide 01 missing from 455-1 readiness')
need('D-636 (3)' in rd and 'built and accepted' in rd and 'PBDIGIT-456' in rd, 'D-636 (3): order 456 first not stated')
need('independent' not in rd, "R14-08 (c): '455-1 and 456 independent' still claimed")
need('old-path' in rd and 'T12' in rd and "C2" in rd, 'R14-08 (c): reason for the base requirement not stated')
need("PBDIGIT-456's acceptance" not in rd.split('does not need')[-1], "R14-08 (c): 'does not need 456 acceptance' still listed")
g18 = [l for l in sec('### 6.5', '### 6.6').split('\n') if l.startswith('**Anything else (G-18):**')]
need(g18 and 'The way out of every G-18 stop' not in g18[0], 'R14-07: every G-18 stop still exits only by T-11p')
need(g18 and 'T-11' in g18[0] and 'awaiting merge' in g18[0] and 'ends with' in g18[0] and 'only for' in g18[0], 'R14-07: awaiting-merge exit by T-11 not stated')
# R14-05 (b)
need("Rev 9 `490e3c0e4` reviewed in RV-20261214-12) + the PBDIGIT-456 plan" not in b, 'R14-05 (b): §14 stage row Rev 9 wording stale')
need('fce976f9c' in b, 'R14-05 (b): protocol Rev 10 missing')
q16 = [l for l in L if l.startswith('| Q-455-16 |')]
need(q16 and 'mirrored in protocol Rev 9' not in q16[0] and 'Rev 11' in q16[0], 'R14-05 (b): Q-455-16 still cites Rev 9')
s18 = sec('## 18 ·', '## 19 ·')
need(sum(1 for l in s18.split('\n') if l.startswith('- **Reviews')) == 1, "R14-05 (b): 'Reviews:' listed more than once")
need('RV-20261214-14' in s18 and 'D-636' in s18, 'RV-14 / D-636 not in traceability')
need('004b212c2' in L[12] and 'Rev 1.9' in L[12], '456 plan reference not Rev 1.9')
need('## 26 ·' in b, '§26 dispositions missing')
print('\n'.join(f) or 'ALL GREEN'); print(len(f), 'failing'); sys.exit(1 if f else 0)
