import itertools, sys
from itertools import combinations, permutations
IDS=[1,2,3]
STRICT = True
def tmpl(i):
    out=[]
    for v in (0,1):
        for c in ('p','q'):
            out.append(('D',i,v,c,False,frozenset()))
    for v in (0,1):
        for rb in range(1,8):
            s=frozenset(j for j in IDS if rb>>(j-1)&1)
            out.append(('D',i,v,None,True,s))
    for r in IDS: out.append(('R',i,r,None,False,frozenset()))
    for g in IDS: out.append(('U',i,g,None,False,frozenset()))
    for g in IDS+([None] if not STRICT else []):
        for rb in range(1,8):
            s=frozenset(j for j in IDS if rb>>(j-1)&1)
            out.append(('U',i,g,None,True,s))
    return out
T={i:tmpl(i) for i in IDS+[4]}
def valid(rec):
    ids=[e[1] for e in rec]
    if len(set(ids))!=len(ids): return False
    R={e[1]:e[2] for e in rec if e[0]=='R'}
    for e in rec:
        k,i,a,b,tomb,rb=e
        if tomb:
            if not rb: return False
            for r in rb:
                if R.get(r)!=i: return False
            if k=='D' and b is not None: return False
        else:
            if rb: return False
            if k=='D' and b is None: return False
    return True
def gen_states(maxlen):
    S=[()]
    for L in range(1,maxlen+1):
        for ids in permutations(IDS,L):
            for es in itertools.product(*[T[i] for i in ids]):
                if valid(es): S.append(es)
    return S
def tomb_of(e):
    return e[4] and True
def mk_tomb(e,rb):
    k,i,a,b,t,_=e
    return (k,i,a,None,True,frozenset(rb))
def neighbors(rec):
    out=set()
    n=len(rec)
    present=set(e[1] for e in rec)
    free=[i for i in IDS+[4] if i not in present]
    # append 1 or 2 new
    for i in free:
        for e in T[i]:
            out.add(rec+(e,))
    for i,j in permutations(free,2):
        for e in T[i]:
            for f in T[j]:
                if len(rec)<=2: out.add(rec+(e,f))
    # insert in middle
    for p in range(n):
        for i in free:
            for e in T[i]:
                out.add(rec[:p]+(e,)+rec[p:])
    # tombstone/edit/replace entry at position p by any template of same id
    for p in range(n):
        for e in T[rec[p][1]]:
            out.add(rec[:p]+(e,)+rec[p+1:])
        # tombstone with appended removal act
        e0=rec[p]
        if not e0[4] and e0[0] in 'DU':
            for i in free:
                r=('R',i,e0[1],None,False,frozenset())
                out.add(rec[:p]+(mk_tomb(e0,{i}),)+rec[p+1:]+(r,))
    # excise
    for p in range(n):
        out.add(rec[:p]+rec[p+1:])
        for i in free:
            out.add(rec[:p]+rec[p+1:]+(('R',i,rec[p][1],None,False,frozenset()),))
    # reorder
    for p,q in combinations(range(n),2):
        l=list(rec); l[p],l[q]=l[q],l[p]; out.add(tuple(l))
    # excise + append copy of content with new id
    for p in range(n):
        e0=rec[p]
        if e0[0]=='D' and not e0[4]:
            for i in free:
                c=('D',i,e0[2],e0[3],False,frozenset())
                out.add(rec[:p]+rec[p+1:]+(c,))
                for j in free:
                    if j!=i:
                        r=('R',j,e0[1],None,False,frozenset())
                        out.add(rec[:p]+rec[p+1:]+(c,r))
    out.discard(rec)
    return [o for o in out if valid(o)]
def H(rec):
    return set(e[2] for e in rec if e[0]=='U' and e[2] is not None)
def standing(rec):
    return frozenset((e[1],e[2]) for e in rec if e[0]=='D' and e[2]==1)
def byid(rec): return {e[1]:e for e in rec}
def is_tomb_of(new,old):
    return new[4] and new[0]==old[0] and new[1]==old[1] and new[2]==old[2] and not old[4] and new[3] is None
def laws(r,x,r2):
    b1=byid(r); b2=byid(r2)
    res={}
    # strong 10a prefix
    res['P10']= len(r2)>=len(r) and all(r2[i][1]==r[i][1] for i in range(len(r)))
    # weak 10a: survivors' positions do not decrease
    pos1={e[1]:i for i,e in enumerate(r)}; pos2={e[1]:i for i,e in enumerate(r2)}
    res['P10w']= all(pos2[i]>=pos1[i] for i in pos1 if i in pos2)
    # edit ban
    ok=True
    for i,e in b1.items():
        if i in b2 and b2[i]!=e and not is_tomb_of(b2[i],e): ok=False
        if i in b2 and e[4] and b2[i]!=e: ok=False
    res['P6']=ok
    # AOT: append (suffix) or tombstone in place, removal acts recorded
    res['AOT']= res['P10'] and res['P6']
    # removal only by recorded act
    ok=True
    R2={e[1]:e[2] for e in r2 if e[0]=='R'}
    for i,e in b1.items():
        if i not in b2:
            if i not in R2.values(): ok=False
    res['P7']=ok
    # 8e: content never lost without recorded act
    ok=True
    for i,e in b1.items():
        if e[0]=='D' and e[3] is not None:
            if i in b2:
                f=b2[i]
                if f[3]==e[3]: continue
                if f[4] and f[5]: continue   # tombstone w/ recorded removal
                ok=False
            else:
                if i not in R2.values(): ok=False
    res['P8e']=ok
    # 8s: content retained somewhere live, or removal recorded
    live2=set(e[3] for e in r2 if e[0]=='D' and e[3] is not None)
    ok=True
    for i,e in b1.items():
        if e[0]=='D' and e[3] is not None:
            if e[3] in live2: continue
            if i in b2 and b2[i][4] and b2[i][5]: continue
            if i not in b2 and i in R2.values(): continue
            ok=False
    res['P8s']=ok
    res['Ploss']= H(r)<=H(r2)
    new=[e for e in r2 if e[1] not in b1]
    newids={e[1] for e in new}
    tomb_ids={i for i,e in b1.items() if i in b2 and b2[i]!=e}
    if r2==r: res['Orig']=True; res['4aE']=True
    else:
        xi=None if x is None else x[1]
        res['4aE']= newids<= ({xi} if xi else set())
        tok = True
        if tomb_ids:
            tok = x is not None and x[0]=='R' and tomb_ids<={x[2]}
        res['Orig']= x is not None and res['4aE'] and tok
    res['L2']= (standing(r)==standing(r2)) or len(new)>=1
    # guard: no second use of a grant
    newU=[e[2] for e in new if e[0]=='U']
    res['G9b']= all(g not in H(r) for g in newU) and len(newU)==len(set(newU))
    return res
def xs(r,r2):
    b1={e[1] for e in r}
    cand=[None]
    for e in r2:
        if e[1] not in b1: cand.append(e)
    return cand
if __name__=='__main__':
    S=gen_states(2)
    print('valid states',len(S),file=sys.stderr)
    masks={}
    names=None
    ex={}
    for r in S:
        for r2 in neighbors(r):
            for x in xs(r,r2):
                l=laws(r,x,r2)
                if names is None: names=sorted(l)
                m=tuple(l[n] for n in names)
                masks[m]=masks.get(m,0)+1
                if m not in ex: ex[m]=(r,x,r2)
    print(names)
    print('distinct masks',len(masks))
    import pickle
    pickle.dump((names,masks,ex),open(sys.argv[2] if len(sys.argv)>2 else 'out.pkl','wb'))
