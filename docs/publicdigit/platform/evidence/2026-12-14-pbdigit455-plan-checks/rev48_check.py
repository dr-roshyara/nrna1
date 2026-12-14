# PBDIGIT-455 plan Rev 4.8 check (RV-20261214-16 R16-03 (S2); D-643 (2)).
# Stale-line assertions are scoped to the WHOLE FILE (R16-03's suggestion), except where a section is named.
import re, sys
b = open('__REPO__/docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md', encoding='utf-8').read()
L = b.split('\n'); f = []
def need(c, m):
    if not c: f.append(m)
def sec(h, nxt):
    return b[b.index(h):b.index(nxt)] if h in b and nxt in b else ''
need('**Rev 4.8**' in L[2], 'status not Rev 4.8')
need(L[5].startswith('- **Follows protocol Revision 13**') and '3c1d537d3' in L[5], 'R16-03: header names a protocol revision other than 13')
need('PDGE routes Rev 4.5' not in b, "R16-03: 'PDGE routes Rev 4.5' still in the file")
need('PDGE verifies' in L[6] and 'D-643 (2)' in L[6], 'R16-03: routing line not current (PDGE verifies under D-643 (2))')
cur = [l for l in L if re.search(r'Rev(ision)? 1[0-2]\b[^|]{0,40}\(?(DRAFT, [^)]*)?current', l) or re.search(r'Rev 1[0-2] `[0-9a-f]{9}`\*\* \(current', l)]
need(not cur, 'R16-03: an older protocol revision is still called current: ' + ' / '.join(x[:60] for x in cur))
s14 = sec('## 14 ·', '## 15 ·'); s16 = sec('## 16 ·', '## 17 ·'); s18 = sec('## 18 ·', '## 19 ·')
need('protocol **Rev 13**' in s14 and 'Protocol **Rev 13**' in s16, 'R16-03: §14 / §16 still name protocol Rev 11 as the model')
need('**Rev 13 `3c1d537d3`** (current' in s18, 'R16-03: §18 traceability does not name Rev 13 current')
need('RV-20261214-16' in s14 and 'RV-20261214-16' in s18 and 'D-643' in s18, 'RV-16 / D-643 not in §14 and traceability')
need('f9fead4c6' in L[12] and 'Rev 2.1' in L[12], '456 plan reference (line 13) not Rev 2.1')
need('plan Rev 2.1 `f9fead4c6`' in s16 and 'plan Rev 2.1, `f9fead4c6`' in s18, '456 plan reference (§16, Stories) not Rev 2.1')
need('da3f76ca6' not in b[:b.index('## 19 ·')] if '## 19 ·' in b else False, '456 Rev 2.0 reference left before the dispositions')
need('## 28 ·' in b, '§28 dispositions missing')
need("Principal's acceptance of PBDIGIT-456" in sec('### 13.0', '### 13.1'), "D-640 (4) (b) ordering lost")
print('\n'.join(f) or 'ALL GREEN'); print(len(f), 'failing'); sys.exit(1 if f else 0)
