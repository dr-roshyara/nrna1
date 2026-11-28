# Small-scope model of A_T's members as step conditions over a toy D (form only).
import itertools
# entry: dict id, kind, cites(tuple), target, grant, scope, content, removed_by(frozenset), su(single-use flag)
def E(i,k,cites=(),target=None,grant=None,scope='x',content='c',su=False):
    return dict(id=i,kind=k,cites=tuple(cites),target=target,grant=grant,scope=scope,content=content,removed_by=frozenset(),su=su)
ACTS={'root','grant','adopt','use','removal'}          # act kinds (A1 sense)
REQ=('id','kind','cites','target','grant','scope','su') # D's required fields (kept by a tombstone)
def key(e): return tuple((k,e[k]) for k in sorted(e))
def frz(r): return tuple(key(e) for e in r)
def ids(r): return [e['id'] for e in r]
def inD(r):
    I=ids(r)
    if len(set(I))!=len(I): return False
    pos={e['id']:n for n,e in enumerate(r)}
    for n,e in enumerate(r):
        for c in e['cites']:
            if c not in pos or pos[c]>=n: return False
        if e['content'] is None:            # tombstone
            if not e['removed_by']: return False
            for rid in e['removed_by']:
                if rid not in pos or [x for x in r if x['id']==rid][0]['kind']!='removal': return False
        if e['kind']=='evid':                # W rule (c3): no single-use basis
            for c in e['cites']:
                g=[x for x in r if x['id']==c][0]
                if g['su']: return False
        if e['kind']=='use' and e['grant'] not in e['cites']: return False
    return True
def byid(r): return {e['id']:e for e in r}
def H(r): return {e['grant'] for e in r if e['kind']=='use'}
def tomb(r,tid,rid):
    out=[]
    for e in r:
        if e['id']==tid:
            e=dict(e); e['content']=None; e['removed_by']=e['removed_by']|{rid}
        out.append(e)
    return out
# ---- members as predicates on (rho, a, rho2), a = act carried by input or None
def TMk(r,a,r2,stutter=True):
    if stutter and a is not None and a['id'] in ids(r) and frz(r2)==frz(r): return True
    if a is None: return False
    if a['kind']=='removal':
        if a['target'] in ids(r) and frz(r2)==frz(tomb(r,a['target'],a['id'])+[a]): return True
    return frz(r2)==frz(r+[a])
def TMloose(r,a,r2):
    if len(r2)==len(r)+1 and frz(r2[:-1])==frz(r): return True
    last=r2[-1] if r2 else None
    if last and last['kind']=='removal' and last['target'] in ids(r) and frz(r2)==frz(tomb(r,last['target'],last['id'])+[last]): return True
    return False
def changed(r,r2):
    b=byid(r2); out=[]
    for e in r:
        if e['id'] not in b or key(b[e['id']])!=key(e): out.append(e['id'])
    return out
def ORgen(r,a,r2,kinds):
    old=set(ids(r)); b2=byid(r2)
    for e in r2:
        if e['id'] not in old and e['kind'] in kinds:
            if a is None or key(e)!=key(a): return False
    for i in changed(r,r2):
        if byid(r)[i]['kind'] in kinds:
            if a is None or not (a['id']==i or a.get('target')==i): return False
    return True
def ORbook(r,a,r2): return ORgen(r,a,r2,ACTS)
def ORrec(r,a,r2): return ORgen(r,a,r2,ACTS|{'evid'})
def PL(r,a,r2): return H(r)<=H(r2)
def GS(r,a,r2):
    old=set(ids(r)); b=byid(r2)
    for e in r2:
        if e['id'] not in old and e['kind']=='use':
            g=b.get(e['grant'])
            if g and g['su'] and any(x['kind']=='use' and x['grant']==e['grant'] for x in r): return False
    return True
def remover(r2,i): return any(x['kind']=='removal' and x['target']==i for x in r2)
def L8(r,a,r2):   # nothing disappears/changes without a recorded act naming it
    return all(remover(r2,i) for i in changed(r,r2))
def L7(r,a,r2):   # H1' with F30: kept as tombstone (required fields), by a recorded removal
    b=byid(r2)
    for i in changed(r,r2):
        e=byid(r)[i]
        if i not in b: return False
        t=b[i]
        if any(t[k]!=e[k] for k in REQ) or t['content'] is not None: return False
        if not any(b.get(x,{}).get('kind')=='removal' and b[x]['target']==i for x in t['removed_by']): return False
    return True
def L10s(r,a,r2):
    p2={e['id']:n for n,e in enumerate(r2)}
    return len(r2)>=len(r) and all(p2.get(e['id'],n)==n for n,e in enumerate(r))
def L10w(r,a,r2):
    p2={e['id']:n for n,e in enumerate(r2)}
    return len(r2)>=len(r) and all(p2.get(e['id'],n)>=n for n,e in enumerate(r))
def L6e(r,a,r2):  # no entry edited; a tombstone (content dropped, removed_by grown) is a removal, not an edit
    b=byid(r2)
    for e in r:
        if e['id'] in b:
            t=b[e['id']]
            if any(t[k]!=e[k] for k in REQ): return False
            if t['content']!=e['content'] and not (t['content'] is None and t['removed_by']>e['removed_by']): return False
    return True
def law2(r,a,r2): # A1-as-form across steps, record form: a change to a grant/root/adopt entry only with an act in the step naming it, or a new act
    for i in changed(r,r2):
        e=byid(r)[i]
        if e['kind'] in ('root','grant','adopt') and not remover(r2,i): return False
    return True
def law4a(r,a,r2): # entry half: no act entry added that the input did not carry
    old=set(ids(r))
    return all(not(e['id'] not in old and e['kind'] in ACTS and (a is None or key(e)!=key(a))) for e in r2)
MEM={'TMk':TMk,'ORbook':ORbook,'PL':PL,'GS':GS,'L7':L7,'L8':L8,'L10s':L10s,'L6e':L6e}
EXTRA={'TMloose':TMloose,'ORrec':ORrec,'L10w':L10w,'law2':law2,'law4a':law4a,'TMk_strict':lambda r,a,r2:TMk(r,a,r2,stutter=False)}
# ---- alphabet of inputs
R0=E('r0','root'); G1=E('g1','grant',cites=['r0']); G2=E('g2','grant',cites=['r0'],su=True)
A1=E('a1','adopt',cites=['g1']); U1=E('u1','use',cites=['g2'],grant='g2'); U2=E('u2','use',cites=['g2'],grant='g2')
V1=E('v1','evid',cites=['g1']); RM=lambda i,t:E(i,'removal',cites=['r0'],target=t)
ALPHA=[R0,G1,G2,A1,U1,U2,V1,RM('m1','a1'),RM('m2','u1'),RM('m3','v1')]
def K0(r):   # standard kernel: TMk appenders, guards, stays in D
    out=[]
    for a in ALPHA:
        if a['id'] in ids(r): continue
        r2=tomb(r,a['target'],a['id'])+[a] if a['kind']=='removal' and a['target'] in ids(r) else (None if a['kind']=='removal' else r+[a])
        if r2 is None or not inD(r2) or not GS(r,a,r2): continue
        out.append((a,r2))
    return out
def reach(depth):
    seen={frz([]):[]}; front=[[]]
    for _ in range(depth):
        nf=[]
        for r in front:
            for a,r2 in K0(r):
                if frz(r2) not in seen: seen[frz(r2)]=r2; nf.append(r2)
        front=nf
    return list(seen.values())
STATES=reach(5)
# ---- separating mechanisms
def m_forge(r):  # kernel records an act itself (forge, §9.1 L91), none-input
    f=E('f1','adopt',cites=['g1']); return [(None,r+[f])] if 'g1' in ids(r) and 'f1' not in ids(r) else []
def m_fev(r):    # kernel-made evidence entry, none-input
    f=E('fv','evid',cites=['g1']); return [(None,r+[f])] if 'g1' in ids(r) and 'fv' not in ids(r) else []
def m_stutter(r): return [(a,r) for a in r[:1]]
def m_hdel(r):   # hard delete of the last entry (uncited, not a use), removal act takes its place
    if not r: return []
    e=r[-1]
    if e['kind']=='use' or e['kind']=='removal' or any(e['id'] in x['cites'] for x in r): return []
    rm=RM('h_'+e['id'],e['id']); return [(rm,r[:-1]+[rm])]
def m_ins(r):    # insert the carried act before the earliest position its citations allow
    out=[]
    for a in ALPHA:
        if a['id'] in ids(r) or a['kind']=='removal': continue
        if not all(c in ids(r) for c in a['cites']): continue
        p=max([ids(r).index(c)+1 for c in a['cites']],default=0)
        if p<len(r): out.append((a,r[:p]+[a]+r[p:]))
    return out
def m_2use(r):   # second use of a single-use grant, no guard
    return [(U2,r+[U2])] if 'u1' in ids(r) and 'u2' not in ids(r) else []
def m_rewrite(r): # in-place rewrite of a grant's scope, none-input
    if 'g1' not in ids(r): return []
    r2=[dict(e,scope='y') if e['id']=='g1' else e for e in r]; return [(None,r2)]
def m_edit_named(r): # an 'edit act' naming a1 changes a1's content in place and is appended
    if 'a1' not in ids(r): return []
    ed=E('ed','removal',cites=['r0'],target='a1')  # carried act naming a1 (kind reused only to name)
    ed=dict(ed,kind='editact')
    r2=[dict(e,content='c2') if e['id']=='a1' else e for e in r]+[ed]; return [(ed,r2)]
MECH={'forge':m_forge,'fev':m_fev,'stutter':m_stutter,'hdel':m_hdel,'ins':m_ins,'2use':m_2use,'rewrite':m_rewrite,'edit_named':m_edit_named}
print('states (K0-reachable, depth<=5):',len(STATES),' all in D:',all(inD(r) for r in STATES))
ALL={**MEM,**EXTRA}
for n,m in MECH.items():
    steps=[(r,a,r2) for r in STATES for a,r2 in m(r)]
    steps=[s for s in steps if inD(s[2])]
    fails={k:sum(1 for r,a,r2 in steps if not f(r,a,r2)) for k,f in ALL.items()}
    print(f'{n:10s} steps={len(steps):4d} broken:',{k:v for k,v in fails.items() if v})
# K0 itself
steps=[(r,a,r2) for r in STATES for a,r2 in K0(r)]
print('K0 steps',len(steps),'broken:',{k:sum(1 for s in steps if not f(*s)) for k,f in ALL.items() if any(not f(*s) for s in steps)})
# ---- bounded implication check over a broad mutation set of steps
def mutations(r):
    out=[]
    for a in ALPHA+[None]:
        out.append((a,r))                                   # stutter
        if a is not None and a['id'] not in ids(r):
            out.append((a,r+[a]))
            for p in range(len(r)): out.append((a,r[:p]+[a]+r[p:]))
            if a['kind']=='removal' and a['target'] in ids(r):
                out.append((a,tomb(r,a['target'],a['id'])+[a]))
                out.append((a,[e for e in r if e['id']!=a['target']]+[a]))
            for b in ALPHA:
                if b['id'] not in ids(r) and b['id']!=a['id']: out.append((a,r+[a,b]))
        for b in ALPHA:
            if b['id'] not in ids(r): out.append((a,r+[b]))
        for i in range(len(r)):
            out.append((a,r[:i]+r[i+1:]))
            out.append((a,[dict(e,content='c2') if j==i else e for j,e in enumerate(r)]))
            out.append((a,[dict(e,scope='y') if j==i else e for j,e in enumerate(r)]))
            if i+1<len(r): out.append((a,r[:i]+[r[i+1],r[i]]+r[i+2:]))
    return [(a,r2) for a,r2 in out if inD(r2)]
STEPS=[(r,a,r2) for r in STATES if len(r)<=4 for a,r2 in mutations(r)]
print('mutation steps (in D):',len(STEPS))
def implies(prem,concl):
    c=[s for s in STEPS if all(ALL[p](*s) for p in prem) and not ALL[concl](*s)]
    return len(c), (c[0] if c else None)
tests=[(['TMk'],x) for x in ['ORbook','PL','L7','L8','L10s','L6e','law2','law4a','ORrec']]
tests+=[(['TMloose'],x) for x in ['ORbook','PL','L7','L10s','L6e','law2']]
tests+=[(['L7'],'L8'),(['L8'],'L7'),(['L7'],'L10s'),(['L7'],'L6e'),(['law2'],'law4a'),(['law4a'],'law2'),(['ORbook'],'law4a')]
tests+=[(['ORrec','L7','L6e','L10s'],'TMk'),(['ORbook','L7','L6e','L10s','PL','GS','L8'],'TMk'),(['ORrec','L7','L6e','L10s'],'TMk_strict'),
        (['ORrec','L8','L6e','L10s','PL','GS'],'TMk'),(['ORrec','L7','L6e','L10w'],'TMk'),(['TMloose','L7','L6e','L10s','PL','GS','L8'],'ORbook')]
for p,c in tests:
    n,ex=implies(p,c)
    w=''
    if ex: r,a,r2=ex; w=f"  e.g. {ids(r)} --{a['id'] if a else None}--> {ids(r2)} contents={[e['content'] for e in r2]}"
    print(f"{'+'.join(p):38s} => {c:10s}: counterexamples {n}{w}")
