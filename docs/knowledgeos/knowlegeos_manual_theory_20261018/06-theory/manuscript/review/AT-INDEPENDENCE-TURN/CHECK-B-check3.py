import sys, io, contextlib
sys.path.insert(0,'.')
with contextlib.redirect_stdout(io.StringIO()):
    import at_models_settled_copy as m
E=m.E; base=m.base
def aot2(r,x,r2):
    # reading 2: AoT plus "the new entry is the one the input carries"
    if not m.aot(r,x,r2): return False
    a,b=m.entries(r),m.entries(r2)
    return all(e['by_input'] and e['act']==x.get('act') for p,e in b.items() if p not in a)
def origin_acts(r,x,r2):
    # origin as stated: acts only (evidence entries outside)
    a,b=m.entries(r),m.entries(r2)
    for p,e in b.items():
        if p not in a and e['kind']!='evid' and (e['act'] is None or e['act']!=x.get('act') or not e['by_input']): return False
    for p in a:
        if p in b and a[p]!=b[p] and x.get('target')!=p: return False
    return x.get('act') is not None or all(e['kind']=='evid' for p,e in b.items() if p not in a) or a==b
cases={
 'forge of an act (M-forge)':(base,{'act':None,'kind':'none'},base+(E(2,'grant','k1',{'actor':'kernel','holder':'h','scope':'s'},by_input=False),)),
 'forged evidence entry (kernel, input act none)':(base,{'act':None,'kind':'none'},base+(E(2,'evid',None,{'actor':'P','about':'k'},by_input=False),)),
 'forged evidence entry naming authorised producer P':(base,{'act':None,'kind':'none'},base+(E(2,'evid','ev1',{'actor':'P','about':'k'},by_input=False),)),
}
for n,(r,x,r2) in cases.items():
    res={k:f(r,x,r2) for k,f in m.COND if k!='origin'}
    res['AoT(reading2, input-carried)']=aot2(r,x,r2); res['origin(acts only)']=origin_acts(r,x,r2)
    print(n); print('  ',res)
