import pickle,itertools
names,masks,ex=pickle.load(open('strict.pkl','rb'))
ix={n:i for i,n in enumerate(names)}
M=list(masks)
def witness(sigma,l):
    for m in M:
        if all(m[ix[s]] for s in sigma) and not m[ix[l]]: return ex[m]
    return None
def show(sig,l):
    w=witness(sig,l)
    print(l,'vs',sig,'->','DERIVED' if w is None else 'INDEP; witness step:'+str(w))
show(['AOT','P6','P7','P8e','Ploss','P10','P10w','P8s','G9b','L2'],'4aE')   # no Orig
show(['AOT','P6','P7','P8e','Ploss','P10','P10w','P8s','G9b','4aE'],'L2')   # no Orig
show(['4aE'],'L2'); show(['L2'],'4aE')
show(['P6','P7','P8e','Ploss','P8s','G9b','L2','Orig','4aE','P10w'],'P10')   # all but AOT,P10
show(['P10','P6','P8e','Ploss','P8s','G9b','L2','Orig','4aE','P10w'],'P7')   # all but AOT,P7 -> 
show(['P10w','P6','P8e','Ploss','P8s','G9b','L2','Orig','4aE'],'P7')
show(['P10w','P6','P7','Ploss','P8s','G9b','L2','Orig','4aE'],'P8e')
show(['P10w','P6','P8e','Ploss','P8s','G9b','L2','4aE','P7'],'P10')
show(['P10w','P7','P8e','Ploss','P8s','G9b','L2','4aE'],'P6')
show(['P10','P7','P8e','Ploss','P8s','G9b','L2','4aE','P6'],'AOT')
show(['P7','P8e','P8s','P10w','G9b','L2','Ploss','4aE'],'P10')
show(['P6','P10w','P8s','G9b','L2','Ploss','4aE'],'P7')
show(['P6','P10w','P7','G9b','L2','Ploss','4aE'],'P8s')
show(['P6','P10w','P7','P8s','L2','Ploss','4aE'],'G9b')
show(['P6','P7','P8e','P10w','G9b','L2','4aE'],'Ploss')
show(['P6','P7','P8e','P8s'],'P10w')
for k in [m for m in M]: pass
