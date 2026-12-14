# PBDIGIT-455 plan Rev 4.5 check (RV-20261214-13 S2: R13-02 per D-632 (2), R13-06, R13-07, R13-08 per D-632 (3); D-633)
import sys
b = open('__REPO__/docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md', encoding='utf-8').read()
L = b.split('\n'); f = []
def need(c, m):
    if not c: f.append(m)
def sec(h, nxt):
    return b[b.index(h):b.index(nxt)] if h in b and nxt in b else ''
need('**Rev 4.5**' in L[2], 'status not Rev 4.5')
s66 = sec('### 6.6', '## 7 ·')
integ = [l for l in s66.split('\n') if l.startswith('- **Integrity of the act')]
need(integ and 'draft was taken from' in integ[0] and 'D-632 (2)' in integ[0], 'R13-02: source commit not defined as the draft commit')
need(integ and 'committed file at that commit hashes' not in integ[0], 'R13-02: the unsatisfiable check is still stated')
need(integ and 'filed' in integ[0] and 'SHA-256' in integ[0] and 'exists' in integ[0], 'R13-02: the check (commit exists, filed bytes = SHA-256) not stated')
r11d = [l for l in L if l.startswith('| 11d |')]
need(r11d and "(k′)" in r11d[0] and 'act, then file' in r11d[0], 'R13-02: no fixture for the real order (act, then file)')
pre = [l for l in s66.split('\n') if l.startswith('- **Before the act exists:**')]
need(pre and 'D-632 (3)' in pre[0] and 'never counted as done' in pre[0], 'R13-08: pre-baseline views may count a qualified DONE')
need(r11d and '(l)' in r11d[0] and 'pre-baseline' in r11d[0], 'R13-08: no pre-baseline fixture (l)')
need('PF-43' in b and 'PF-44' in b, 'planted faults PF-43/PF-44 missing')
ac27 = [l for l in L if l.startswith('- **AC-27**')]
need(ac27 and 'D-632 (2)' in ac27[0] and 'D-632 (3)' in ac27[0], 'AC-27 not updated for D-632 (2), (3)')
s65 = sec('### 6.5', '### 6.6')
g18 = [l for l in s65.split('\n') if l.startswith('**Anything else (G-18):**')]
need(g18 and 'awaiting merge' in g18[0] and 'Rev 11' in g18[0], 'R13-06: G-18 not aligned with protocol Rev 11 (awaiting merge)')
# R13-07
need('AC-11 … AC-24' not in L[11], 'R13-07: line 12 AC range stale')
need('aa1a7d7e8' not in L[12] and 'de007d78a' in L[12], 'R13-07: line 13 456 plan ref stale')
need('Rev 10 to come' not in b and 'Rev 10 to align S1' not in b, "R13-07: 'Rev 10 to come' still present")
need('RV-20261214-07, revised' not in b, "R13-07: 'RV-20261214-07, revised' still present")
s18 = sec('## 18 ·', '## 19 ·')
need('Q-455-15 … Q-455-18' not in s18, 'R13-07: §18 still asks for ruled Q-455-15/18')
dec = [l for l in s18.split('\n') if l.startswith('- **Decisions:**')]
need(dec and all(x in dec[0] for x in ['D-621', 'D-623', 'D-624', 'D-632', 'D-633']), 'R13-07: decisions omit D-621/D-623/D-624/D-632/D-633')
need(sum(1 for l in s18.split('\n') if l.startswith('- **Protocol:')) == 1, "R13-07: 'Protocol' listed twice in traceability")
need('7eb506faf' in s18, 'protocol Rev 11 not in traceability')
need('aa1a7d7e8' not in s18.split('**Stories:**')[-1][:200] and 'Rev 1.8' in s18, '456 plan revision in Stories stale')
# D-633: 455-1 build readiness
need('## 25 ·' in b, '§25 dispositions missing')
rd = sec('### 13.0', '### 13.1') if '### 13.0' in b else ''
need('455-1' in rd and 'needs' in rd and 'does not need' in rd and 'D-633' in rd, 'D-633: 455-1 build readiness not explicit')
need('R13-01' in rd and 'R13-02' in rd and 'baseline act' in rd, '455-1 readiness does not say R13-01/R13-02/the baseline act do not gate it')
need('Q-455-17' in rd and 'D-617 (3)' in rd and ('guide 04' in rd.lower() or '04_records' in rd), '455-1 needs list incomplete (Q-455-17, D-617 (3), guide 04)')
print('\n'.join(f) or 'ALL GREEN'); print(len(f), 'failing'); sys.exit(1 if f else 0)
