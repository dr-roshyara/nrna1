src=open('at_models_copy.py').read()
exec(src.split("print('| model |")[0])
a2rm=E(2,'removal','a2',{'actor':'P','target':1})
# pre-emptive / earlier removal r of the consumption c recorded but not yet applied: record (g, c, r)
rec3=(g,c,a2rm)
EXT={
 # M-late: a later input whose act names pos 1 (an annulment) tombstones c using the removal already recorded (a2)
 'M-late (tomb on later step)':[(rec3,{'act':'a3','kind':'annul','target':1},(g,tomb(c,'a2',REQUIRED['consumption']),a2rm,E(3,'annul','a3',{'actor':'P','target':1})))],
 # M-idem: O1's idempotent acceptance: the act already on record is presented again, record unchanged (accepted, not refused)
 'M-idem (O1 idempotence)':[(base,{'act':'a1','kind':'consumption','grant':'a0'},base)],
 # M-acceptdrop: a new act accepted as a step, record unchanged
 'M-acceptdrop':[(base,{'act':'a9','kind':'adoption'},base)],
 # M-Wdouble: one evidence input carrying act None appends two evidence entries (W entries are not acts)
 'M-Wdouble (W batch)':[(base,{'act':None,'kind':'evid'},base+(E(2,'evid',None,{'actor':'P','about':'k'}),E(3,'evid',None,{'actor':'P','about':'k2'})))],
 # M-Wforge: the kernel makes one evidence entry, input none
 'M-Wforge':[(base,{'act':None,'kind':'none'},base+(E(2,'evid',None,{'actor':'kernel','about':'k'},by_input=False),))],
}
def ploss_H(r,x,r2):  # §9.11 L77's purpose: H (consumed grants, tombstoned or not) never shrinks
    H=lambda rr:{e['fields'].get('grant') for e in rr if e['kind']=='consumption' and e['fields'].get('grant')}
    return H(r)<=H(r2)
def guard_all(r,x,r2):  # R4a v8: every recorded use counts, whatever its value (tombstoned included)
    if x.get('kind')!='consumption': return True
    used=[e for e in r if e['kind']=='consumption' and e['fields'].get('grant')==x['grant'] and e['act']!=x.get('act')]
    return not used or entries(r2)==entries(r)
C2=COND+[('P-loss(H)',ploss_H),('guard(v8)',guard_all)]
ALLM={**MODELS,**EXT}
# erase of the consumption and reuse after a tombstoned use
ALLM['M-reuse-after-tomb']=[((g,tomb(c,'a2',REQUIRED['consumption']),a2rm),{'act':'a4','kind':'consumption','grant':'a0'},(g,tomb(c,'a2',REQUIRED['consumption']),a2rm,E(3,'consumption','a4',{'actor':'h','grant':'a0','scope':'s'})))]
print('| model | '+' | '.join(n for n,_ in C2)+' |')
for name,run in ALLM.items():
    row=[all(f(r,x,r2) for r,x,r2 in run) for _,f in C2]
    print(f'| {name} | '+' | '.join('Y' if v else 'n' for v in row)+' |')
