import sys; sys.path.insert(0,'.')
exec(open('at_indep.py').read().split("print('states")[0])
import collections
src=open('at_indep.py').read()
exec(src[src.index('def mutations'):src.index("print('mutation steps")])
STEPS=[(r,a,r2) for r in STATES if len(r)<=4 for a,r2 in mutations(r)]
ALL={**MEM,**EXTRA}
def cls(r,a,r2):
    if frz(r2)==frz(r): return 'unchanged(act present)' if a and a['id'] in ids(r) else ('unchanged(none-input)' if a is None else 'unchanged(new act dropped)')
    new=[e for e in r2 if e['id'] not in ids(r)]
    if changed(r,r2): return 'changes existing'
    if len(new)==1 and a is not None and key(new[0])==key(a): return 'appends a (other)'
    if len(new)==1 and new[0]['kind']=='evid': return 'appends non-act entry not carried'
    if len(new)==2: return 'two new entries: '+'/'.join(e['kind'] for e in new)
    return 'other: '+str([e['id'] for e in new])+' a='+str(a and a['id'])
for prem in (['ORrec','L7','L6e','L10s'],['ORbook','L7','L6e','L10s','PL','GS','L8']):
    c=collections.Counter(cls(*s) for s in STEPS if all(ALL[p](*s) for p in prem) and not TMk(*s))
    print('+'.join(prem),'=> TMk fails in:',dict(c))
# premise: acceptance of a new act records it (O1's observable consequence as a step condition)
def rec(r,a,r2): return a is None or a['id'] in ids(r) or a['id'] in ids(r2)
def one(r,a,r2): return len([e for e in r2 if e['id'] not in ids(r)])<=1
ALL['REC']=rec; ALL['ONE']=one
for prem in (['ORrec','L7','L6e','L10s','REC'],['ORrec','L7','L6e','L10s','REC','ONE']):
    c=collections.Counter(cls(*s) for s in STEPS if all(ALL[p](*s) for p in prem) and not TMk(*s))
    print('+'.join(prem),'=> TMk fails in:',dict(c))
