# Toy independence models for A_T (form only; a fragment of D, not D).
# Entry: (id, kind, cites, grant, target, content, tomb, removed_by)
import itertools
ROOT=('r0','root',(),None,None,'c',False,())
G1=('g1','grant',('r0',),None,None,'c',False,())          # single-use grant
U1=('u1','use',('g1',),'g1',None,'c',False,())             # use (consumption) of g1
U2=('u2','use',('g1',),'g1',None,'c',False,())             # second use of g1
A1=('a1','adopt',('g1',),None,None,'c',False,())           # adoption of item c
N1=('n1','annul',('r0',),None,'a1','c',False,())           # annulment of a1 (authorized)
M1=('m1','removal',('r0',),None,'u1','c',False,())         # authorized removal of u1
M2=('m2','removal',(),None,'u1','c',False,())              # unauthorized removal (no basis)
E1=('e1','evid',('g1',),None,None,'c',False,())            # evidence entry (not an act, O2)
FG=('gf','grant',('r0',),None,None,'c',False,())           # forged grant (made up by the kernel)
FE=('ef','evid',('g1',),None,None,'c',False,())            # forged evidence
INPUTS=[ROOT,G1,U1,U2,A1,N1,M1,M2,E1,None]
ACTK={'root','grant','use','adopt','annul','removal'}
def ids(r): return [e[0] for e in r]
def byid(r): return {e[0]:e for e in r}
def inD(r):
    if len(set(ids(r)))!=len(r): return False
    pos={e[0]:i for i,e in enumerate(r)}
    for i,e in enumerate(r):
        for c in e[2]:
            if c not in pos or pos[c]>=i: return False
        if e[6]:
            if not e[7] or any(m not in pos or byid(r)[m][1]!='removal' for m in e[7]): return False
            if e[5] is not None: return False
        if e[1]=='use' and e[3] is None: return False
    return True
def auth(r):
    b=byid(r); v={}
    for e in r:  # record order = citation order in D
        if e[1]=='root': v[e[0]]=True; continue
        ok=any(v.get(c,False) for c in e[2]) if e[2] else False
        v[e[0]]=ok
    for e in r:
        if e[1]=='annul' and v.get(e[0]) and e[4] in v: v[e[4]]=False
    return v
def cur(r):
    v=auth(r); return v.get('a1',False)
def H(r): return {e[3] for e in r if e[1]=='use'}
def tomb(e,m): return (e[0],e[1],e[2],e[3],e[4],None,True,tuple(sorted(set(e[7])|{m})))
# ---- mechanisms: return list of (input, next_state)
def honest(r,x,guards=('su','rm')):
    if x is None or x[0] in ids(r): return []
    if any(c not in ids(r) for c in x[2]): return []
    if 'su' in guards and x[1]=='use' and any(e[1]=='use' and e[3]==x[3] for e in r): return []
    n=list(r)+[x]
    if x[1]=='removal':
        if 'rm' in guards and not auth(n).get(x[0]): return []
        if x[4] in ids(r): n=[tomb(e,x[0]) if e[0]==x[4] else e for e in n]
    return [tuple(n)]
def swap(r,x):
    out=[]
    if x is not None: return out
    for i in range(len(r)-1):
        a,b=r[i],r[i+1]
        if a[0] not in b[2]:
            n=list(r); n[i],n[i+1]=b,a; out.append(tuple(n))
    return out
def forge(r,x):
    if x is not None or 'gf' in ids(r) or 'r0' not in ids(r): return []
    return [tuple(list(r)+[FG])]
def forge_evid(r,x):
    out=[]
    for n in honest(r,x):
        if 'ef' not in ids(n) and 'g1' in ids(n) and x[1]!='evid': out.append(tuple(list(n)+[FE]))
    return out
def recorded_edit(r,x):  # appends the carried removal, rewrites target content instead of dropping it
    if x is None or x[1]!='removal' or x[0] in ids(r) or x[4] not in ids(r): return []
    if any(c not in ids(r) for c in x[2]): return []
    n=list(r)+[x]
    if not auth(n).get(x[0]): return []
    n=[(e[0],e[1],e[2],e[3],e[4],'EDITED',False,e[7]) if e[0]==x[4] else e for e in n]
    return [tuple(n)]
def two_step_removal_tomb(r,x):  # tombstone on an input carrying nothing, removal act already recorded
    out=[]
    if x is not None: return out
    for m in r:
        if m[1]=='removal' and m[4] in ids(r):
            t=byid(r)[m[4]]
            if not t[6]:
                out.append(tuple(tomb(e,m[0]) if e[0]==m[4] else e for e in r))
    return out
def silent_delete(r,x):
    out=[]
    if x is not None: return out
    for i,e in enumerate(r):
        if not any(e[0] in f[2] for f in r) and not any(e[0] in f[7] for f in r):
            n=r[:i]+r[i+1:]
            if inD(n): out.append(n)
    return out
def drop_last_use_silently(r,x):  # breaks P-loss
    return [n for n in silent_delete(r,x) if H(n)!=H(r)]
def delete_with_removal(r,x):
    if x is None or x[1]!='removal' or x[0] in ids(r) or x[4] not in ids(r): return []
    n=[e for e in honest(r,x)[:1]]
    if not n: return []
    n=tuple(e for e in n[0] if e[0]!=x[4]); return [n]
def apply_unrecorded(r,x):  # on an input carrying an annulment, delete its target instead of recording the act
    if x is None or x[1]!='annul' or x[4] not in ids(r): return []
    if any(x[4] in f[2] for f in r): return []
    return [tuple(e for e in r if e[0]!=x[4])]
def no_su(r,x): return honest(r,x,guards=('rm',))
def no_rm(r,x): return honest(r,x,guards=('su',))
# ---- the members as step conditions
def L_AT(r,x,n):
    if n==r: return True
    if len(n)!=len(r)+1: return False
    app=n[-1]
    for a,b in zip(r,n):
        if a==b: continue
        if not (app[1]=='removal' and app[4]==a[0] and b==tomb(a,app[0])): return False
    return True
def L_origin_stated(r,x,n):  # 9.1 L96: acts and standing change only on an input carrying an act, only for what it names
    old=set(ids(r)); app=[e for e in n if e[0] not in old]
    if any(e[1] in ACTK and (x is None or e!=x) for e in app): return False
    acts_r={e[0]:e[:5] for e in r if e[1] in ACTK}; acts_n={e[0]:e[:5] for e in n if e[1] in ACTK}
    named=x[4] if x is not None else None
    if any(k in acts_n and acts_n[k]!=v and k!=named for k,v in acts_r.items()): return False
    if any(k not in acts_n and k!=named for k in acts_r): return False
    if x is None and auth(r)!={k:v for k,v in auth(n).items() if k in old}: return False
    return True
def L_origin_R(r,x,n):  # restated over the record: every change is the carried payload or its removal's tombstone
    old=set(ids(r)); app=[e for e in n if e[0] not in old]
    if not all(x is not None and e==x for e in app): return False
    b=byid(n)
    for e in r:
        if e[0] in b and b[e[0]]!=e and not (x and x[1]=='removal' and x[4]==e[0]): return False
        if e[0] not in b and not (x and x[1]=='removal' and x[4]==e[0]): return False
    return True
def L7(r,x,n):
    b=byid(n)
    for e in r:
        if e[0] not in b: return False
        f=b[e[0]]
        if f==e: continue
        if not (f[6] and f[:5]==e[:5] and f[5] is None and any(m in b and b[m][1]=='removal' for m in f[7])): return False
    return True
def L8(r,x,n):
    b=byid(n)
    for e in r:
        if e[0] in b and b[e[0]]==e: continue
        if not any(f[1]=='removal' and f[4]==e[0] for f in n): return False
    return True
def L6(r,x,n):
    b=byid(n)
    for e in r:
        if e[0] in b and b[e[0]]!=e:
            f=b[e[0]]
            if not (f[6] and f[:5]==e[:5] and f[5] is None): return False
    return True
def L10a(r,x,n): return len(n)>=len(r) and ids(n)[:len(r)]==ids(r)
def LPloss(r,x,n): return H(r)<=H(n)
def Lguards(r,x,n):
    old=set(ids(r))
    for e in n:
        if e[0] in old: continue
        if e[1]=='use' and any(f[1]=='use' and f[3]==e[3] for f in r): return False
    for e in n:
        if e[6] and (e[0] not in old or not byid(r)[e[0]][6]):
            if not any(auth(n).get(m) for m in e[7]): return False
    return True
def L2(r,x,n):
    if cur(r)==cur(n): return True
    old=set(ids(r)); return any(e[1] in ACTK for e in n if e[0] not in old)
def L4a(r,x,n):
    old=set(ids(r)); return all(x is not None and e==x for e in n if e[0] not in old and e[1] in {'root','grant','adopt','use'})
LAWS=[('AT',L_AT),('origin(stated)',L_origin_stated),('origin(over R)',L_origin_R),('law7',L7),('law8',L8),('law6edit',L6),('law10a',L10a),('P-loss',LPloss),('guards',Lguards),('law2',L2),('law4a-entry',L4a)]
MODELS={'honest':[honest],'swap':[honest,swap],'forge':[honest,forge],'forge_evid':[honest,forge_evid],'delete_with_removal':[honest,delete_with_removal],
 'recorded_edit':[honest,recorded_edit],'two_step_tomb':[lambda r,x: honest(r,x) if not(x and x[1]=='removal') else [tuple(list(r)+[x])] if x[0] not in ids(r) and all(c in ids(r) for c in x[2]) and auth(list(r)+[x]).get(x[0]) else [], two_step_removal_tomb],
 'silent_delete':[honest,silent_delete],'drop_use_silently':[honest,drop_last_use_silently],'apply_unrecorded':[honest,apply_unrecorded],'no_su_guard':[no_su],'no_rm_guard':[no_rm]}
IMPL={'AT=>':0,'AT=>fail':[], '7&10a&originR=>AT fail':0,'7=>8 fail':0,'checked':0}
def explore(mechs,depth=6):
    seen={()}; frontier=[()]; viol={k:0 for k,_ in LAWS}; steps=0; outD=0; kinds=set()
    for _ in range(depth):
        nxt=[]
        for r in frontier:
            for x in INPUTS:
                for m in mechs:
                    for n in m(r,x):
                        if n==r: continue
                        steps+=1
                        if not inD(n): outD+=1; continue
                        res={k:f(r,x,n) for k,f in LAWS}
                        for k in res:
                            if not res[k]: viol[k]+=1
                        IMPL['checked']+=1
                        if res['AT']:
                            for k in ['law7','law8','law6edit','law10a','P-loss','law2']:
                                if not res[k]: IMPL['AT=>fail'].append(k)
                        if res['law7'] and res['law10a'] and res['origin(over R)'] and not res['AT']: IMPL['7&10a&originR=>AT fail']+=1
                        if res['law7'] and not res['law8']: IMPL['7=>8 fail']+=1
                        IMPL.setdefault('originS=>4a fail',0); IMPL.setdefault('originS&~law2',0)
                        if res['origin(stated)'] and not res['law4a-entry']: IMPL['originS=>4a fail']+=1
                        if res['origin(stated)'] and not res['law2']: IMPL['originS&~law2']+=1
                        for e in n: kinds.add(e[1])
                        if n not in seen: seen.add(n); nxt.append(n)
        frontier=nxt
    return len(seen),steps,outD,viol,kinds
for name,mechs in MODELS.items():
    s,st,od,v,k=explore(mechs)
    broken=[k_ for k_,c in v.items() if c]
    print(f"{name:18s} states={s:6d} steps={st:7d} leftD={od} kinds_reached={sorted(k)}")
    print(f"{'':18s} broken: {broken if broken else 'none'}")

print('implication checks over all steps of all models:', {k:(v if not isinstance(v,list) else sorted(set(v))) for k,v in IMPL.items()})
