# PBDIGIT-455 plan Rev 4.7 check (RV-20261214-15 S3: R15-03 (b); D-640 (4) (b))
import sys
b = open('__REPO__/docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md', encoding='utf-8').read()
L = b.split('\n'); f = []
def need(c, m):
    if not c: f.append(m)
def sec(h, nxt):
    return b[b.index(h):b.index(nxt)] if h in b and nxt in b else ''
need('**Rev 4.7**' in L[2], 'status not Rev 4.7')
s18 = sec('## 18 ·', '## 19 ·')
need('PDGE routes Rev 4.5' not in s18, "R15-03 (b): §18 item 1 still 'Rev 4.5'")
need('Protocol Rev 12 is not yet issued' not in b, "R15-03 (b): §26 still says Rev 12 not issued")
need('e1c385d91' in b and 'Rev 12' in s18, 'protocol Rev 12 not cited in traceability')
rd = sec('### 13.0', '### 13.1')
need("Principal's acceptance of PBDIGIT-456" in rd and 'D-640 (4)' in rd and 'Build Authorisation' in rd, "D-640 (4) (b): 455-1's BA does not wait for the Principal's acceptance of 456")
need('da3f76ca6' in L[12] and 'Rev 2.0' in L[12], '456 plan reference not Rev 2.0')
need('RV-20261214-15' in s18 and 'D-640' in s18, 'RV-15 / D-640 not in traceability')
need('## 27 ·' in b, '§27 dispositions missing')
print('\n'.join(f) or 'ALL GREEN'); print(len(f), 'failing'); sys.exit(1 if f else 0)
