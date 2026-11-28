import pickle,sys,itertools
names,masks,ex=pickle.load(open(sys.argv[1],'rb'))
ix={n:i for i,n in enumerate(names)}
M=list(masks)
def implied(sigma,l):
    for m in M:
        if all(m[ix[s]] for s in sigma) and not m[ix[l]]: return False
    return True
for l in names:
    others=[n for n in names if n!=l]
    ind = not implied(others,l)
    mins=[]
    for k in range(1,4):
        for sg in itertools.combinations(others,k):
            if any(set(m)<=set(sg) for m in mins): continue
            if implied(sg,l): mins.append(sg)
    print(l,'INDEP of all others' if ind else 'DERIVED from all others', 'minimal premises(<=3):',mins[:8])
