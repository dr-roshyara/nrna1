import sys; sys.path.insert(0,".")
import indep, itertools
from indep import *
S=gen_states(2)
steps=0; viol1=None
import collections
cnt=collections.Counter()
rows=[]
for r in S:
    for r2 in neighbors(r):
        for x in xs(r,r2):
            l=laws(r,x,r2)
            new=[e for e in r2 if e[1] not in {f[1] for f in r}]
            l['AOT1']= l['AOT'] and len(new)<=1
            steps+=1
            rows.append(tuple(sorted(l.items())))
print('valid states',len(S),'steps (rho,x,rho2)',steps)
M={}
for row in rows: M[tuple(v for k,v in row)]=1
names=[k for k,v in rows[0]]
ix={n:i for i,n in enumerate(names)}
def impl(sig,l):
    return not any(all(m[ix[s]] for s in sig) and not m[ix[l]] for m in M)
print('AOT1 from AOT+Orig:',impl(['AOT','Orig'],'AOT1'),' AOT1 from AOT alone:',impl(['AOT'],'AOT1'))
print('AOT1 from all others except Orig:',impl([n for n in names if n not in('AOT1','Orig')],'AOT1'))
