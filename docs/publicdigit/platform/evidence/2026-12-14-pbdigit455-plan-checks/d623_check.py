import sys
R='__REPO__/docs/plans/'
a=open(R+'20261214-0926-pbdigit455-automatic-delivery-records-plan.md',encoding='utf-8').read()
b6=a[a.index('### 6.6 The status baseline'):a.index('## 7 · Derivation')]
L=a.split('\n'); row=lambda k:[l for l in L if l.startswith('| '+k+' |')][0]
f=[]
def need(c,m):
    if not c: f.append(m)
# D-623 (1)
need('in flight when its mapped state' not in b6,'(1) in-flight still defined by mapped status')
need('a cited register row authorised it' in b6 and 'no later recorded effect ended it' in b6,'(1) D-623 definition missing')
need('evidence only' in b6 and 'PBDIGIT-456' in b6,'(1) status line as evidence / 456 not named')
need('(i)' in row('11d') and 'PBDIGIT-456' in row('11d'),'(1) 456-shaped fixture missing in 11d')
# D-623 (2)
need('needs attention' in b6 and '`--check`' in b6 and 'never counted as done' in b6,'(2) needs-attention rule missing in 6.6')
need('Principal-stated' in b6 and 'never infers' in b6,'(2) Principal-stated stage rule missing')
need('needs attention' in row('11d'),'(2) fixture missing')
need('qualifier taken from the baseline entry' not in b6 or 'Principal-stated' in b6,'(2) old inferred-qualifier wording')
# D-623 (3)
g=[l for l in L if l.startswith('- **`Guide:`')][0]
need('every review depth' in g and 'PD-Reviewer' in g,'(3) guide adequacy at every depth missing in 6.3')
need('every review depth' in [l for l in L if l.startswith('- **AC-30**')][0],'(3) AC-30')
# D-623 (4)
need('source commit' in b6 and 'SHA-256' in b6 and '[baseline-mismatch]' in b6,'(4) baseline commit+hash missing')
need('[baseline-mismatch]' in row('11d'),'(4) fixture missing')
need('PF-41' in a and 'PF-42' in a,'planted faults for D-623 missing')
need('D-623' in a[a.index('## 24'):],'§24 lacks D-623')
print('\n'.join(f) or 'ALL GREEN'); print(len(f),'failing'); sys.exit(1 if f else 0)
