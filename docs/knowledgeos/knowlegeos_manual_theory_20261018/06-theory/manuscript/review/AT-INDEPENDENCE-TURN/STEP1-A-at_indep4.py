src=open('at_indep.py').read()
exec(src.split("print('states")[0]); exec(src[src.index('def mutations'):src.index("print('mutation steps")])
STEPS=[(r,a,r2) for r in STATES if len(r)<=4 for a,r2 in mutations(r)]
ALL={**MEM,**EXTRA}
ALL['REC']=lambda r,a,r2: a is None or a['id'] in ids(r) or a['id'] in ids(r2)
for p,c in [(['L7'],'PL'),(['L8'],'PL'),(['TMk'],'REC'),(['ORrec'],'law4a'),(['L7','L10s','ORrec','GS','PL','L8','L6e'],'TMk')]:
    n=sum(1 for s in STEPS if all(ALL[q](*s) for q in p) and not ALL[c](*s)); print('+'.join(p),'=>',c,':',n)
# per-member independence summary on the separating models (only that member broken among MEM)
