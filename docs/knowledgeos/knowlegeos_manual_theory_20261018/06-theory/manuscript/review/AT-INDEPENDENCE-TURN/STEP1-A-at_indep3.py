src=open('at_indep.py').read()
base=src.split("print('states")[0]
base=base.replace("ACTS={'root','grant','adopt','use','removal'}","ACTS={'root','grant','adopt','use','removal','annul'}")
base=base.replace("ALPHA=[R0,G1,G2,A1,U1,U2,V1,RM('m1','a1'),RM('m2','u1'),RM('m3','v1')]",
 "N1=E('n1','annul',cites=['r0'],target='a1')\nALPHA=[R0,G1,A1,V1,RM('m1','a1'),N1]")
base=base.replace("r2=tomb(r,a['target'],a['id'])+[a] if a['kind']=='removal' and a['target'] in ids(r) else (None if a['kind']=='removal' else r+[a])",
 "r2=tomb(r,a['target'],a['id'])+[a] if a['kind']=='removal' and a['target'] in ids(r) else r+[a]")
exec(base)
ALL={**MEM,**EXTRA}
def rec(r,a,r2): return a is None or a['id'] in ids(r) or a['id'] in ids(r2)
ALL['REC']=rec
STATES=reach(6)
print('states',len(STATES))
# step: carried act a targets e; e tombstoned using an earlier (pre-emptive) removal already in rho
def m_late(r):
    out=[]
    for a in ALPHA:
        if a['id'] in ids(r) or a.get('target') is None or a['kind']=='removal': continue
        t=a['target']
        rs=[x['id'] for x in r if x['kind']=='removal' and x['target']==t]
        if t in ids(r) and rs and byid(r)[t]['content'] is not None:
            r2=tomb(r,t,rs[0])+[a]
            if inD(r2): out.append((a,r2))
    return out
steps=[(r,a,r2) for r in STATES for a,r2 in m_late(r)]
print('late-tombstone steps',len(steps),'broken:',{k:sum(1 for s in steps if not f(*s)) for k,f in ALL.items() if any(not f(*s) for s in steps)})
if steps: r,a,r2=steps[0]; print(' e.g.',ids(r),'--',a['id'],'->',ids(r2),[e['content'] for e in r2])
