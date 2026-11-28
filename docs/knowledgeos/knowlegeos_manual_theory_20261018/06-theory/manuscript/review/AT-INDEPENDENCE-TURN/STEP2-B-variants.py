import sys, io, contextlib
sys.path.insert(0,'.')
with contextlib.redirect_stdout(io.StringIO()):
    import at_models_copy as m
E=m.E; base=m.base; g,c=base
def row(name, r,x,r2):
    print(name, {n:f(r,x,r2) for n,f in m.COND})
# (b) idempotent re-presentation of an already recorded act: rho'=rho
row('idempotent (O1) rho2=rho', base, {'act':'a1','kind':'consumption','grant':'a0'}, base)
# (d) evidence entry: input carries no act (act None)
row('evidence entry, act none', base, {'act':None,'kind':'evid'}, base+(E(2,'evid',None,{'actor':'P','about':'k'}),))
# (c) M-renumber with the act naming the moved entries
row('M-renumber named target', base, {'act':'a2','kind':'reorder','target':0}, ({**c,'pos':0},{**g,'pos':1},E(2,'reorder','a2',{'actor':'P'})))
# later tombstone: removal entry already recorded, tombstone in a separate step (no new entry)
rem=E(2,'removal','a2',{'actor':'P','target':1})
pre=(g,c,rem)
post=(g,m.tomb(c,'a2',m.REQUIRED['consumption']),rem)
row('later tombstone, no new entry', pre, {'act':'a2','kind':'removal','target':1}, post)
# guard vs tombstoned use: consumption after removal of earlier one
tc=m.tomb(c,'a2',m.REQUIRED['consumption'])
st=(g,tc,rem)
row('2nd use after tombstoned 1st (guard ignores tomb)', st, {'act':'a3','kind':'consumption','grant':'a0'}, st+(E(3,'consumption','a3',{'actor':'h','grant':'a0','scope':'s'}),))
