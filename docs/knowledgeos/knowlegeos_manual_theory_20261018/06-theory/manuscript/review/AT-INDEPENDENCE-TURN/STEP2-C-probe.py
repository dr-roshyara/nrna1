import sys
src=open(sys.argv[1]).read().split("print('| model |")[0]
ns={}; exec(src,ns)
E,base,g,c,rm,tomb,REQ=ns['E'],ns['base'],ns['g'],ns['c'],ns['rm'],ns['tomb'],ns['REQUIRED']
H=lambda r:{e['fields'].get('grant') for e in r if e['kind']=='consumption'}
erase=ns['MODELS']['M-erase (7 vs 8)'][0]
print('M-erase: H before',H(erase[0]),'H after',H(erase[2]),'ploss() says',ns['ploss'](*erase))
# P1: consume, tombstone the consumption (BASE step), then a second consumption of the same grant: does the guard refuse?
r1=ns['MODELS']['BASE (all members)'][0][2]
x={'act':'a3','kind':'consumption','grant':'a0'}
r2=r1+(E(3,'consumption','a3',{'actor':'h','grant':'a0','scope':'s'}),)
print('reuse after tombstone: guard',ns['guard_single_use'](r1,x,r2),'AoT',ns['aot'](r1,x,r2),'origin',ns['origin'](r1,x,r2),'ploss',ns['ploss'](r1,x,r2))
# P2: idempotent re-presentation of the removal act tombstones later (two-step tombstone)
r_app=base+(E(2,'removal','a2',{'actor':'P','target':1}),)          # removal appended, target not yet tombstoned
r_t=(g,tomb(c,'a2',REQ['consumption']),r_app[2])
x2=rm(1,'a2')
print('later tombstone on re-presented removal:',{n:f(r_app,x2,r_t) for n,f in ns['COND']})
# P3: law 7 => law 6 in the encoding, and the draft's L7 wording
print('law7 code counts an in-place field change as removal: see L74')
# P4: M-double with an evidence entry instead of a second grant (non-act), origin and AoT
x3={'act':'a2','kind':'adoption'}
r3=base+(E(2,'adoption','a2',{'actor':'h','item':'k','scope':'s','validity':'v'}),E(3,'evid','a2',{'actor':'h','about':'k'}))
print('act + kernel-added evid (labelled with the input act):',{n:f(base,x3,r3) for n,f in ns['COND']})
r4=base+(E(2,'adoption','a2',{'actor':'h','item':'k','scope':'s','validity':'v'}),E(3,'evid',None,{'actor':'kernel','about':'k'},by_input=False))
print('act + kernel-made evid (no act):',{n:f(base,x3,r4) for n,f in ns['COND']})
