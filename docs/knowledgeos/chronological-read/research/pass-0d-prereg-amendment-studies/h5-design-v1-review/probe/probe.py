# Reviewer probe: construct-validity alternatives + independent kernel check. Imports the COPY of the study script.
import sys, os, random, numpy as np, multiprocessing as mp
sys.path.insert(0, "/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s-research/h5-design-v1-review")
import h5_design_v1 as S
D=S.D; n=1975
p=np.array(S.PROFILES["BASE"][0])
NM=["exact_s3","loev_h0.7_s10_e10","loev_h0.8_s10_e10"]
def gen(kind, rng):
    if kind=="weakrule":      # a (p .15) -> b with only 80 % confidence (20 % violations), b otherwise rare
        X=rng.random((n,D))<p; a,b=9,8
        X[:,b]=np.where(X[:,a], rng.random(n)<0.80, rng.random(n)<0.05); return X
    if kind=="twofactor":     # two independent latent traits, dims 1-4 vs 5-9 (association, no planted rule)
        z=rng.normal(0,3,(n,2)); lg=np.log(p/(1-p))[None,:].repeat(n,0)
        lg[:,1:5]+=z[:,[0]]; lg[:,5:]+=z[:,[1]]
        return rng.random((n,D))<1/(1+np.exp(-lg))
    if kind=="rasch3":        # unidimensional Rasch, sigma 3: Model 0 TRUE
        lg=np.log(p/(1-p))[None,:]+rng.normal(0,3,(n,1)); return rng.random((n,D))<1/(1+np.exp(-lg))
def rep(args):
    kind,r=args; rng=np.random.default_rng([7,hash(kind)%1000,r])
    X0=gen(kind,rng); Xn=S.curveball_chains(X0,199,rng); T=S.stats(np.concatenate([X0[None],Xn]),n)
    C=X0.T.astype(int)@X0.astype(int); na=np.diag(C); v=na[:,None]-C; E=na[:,None]*(n-na[None,:])/n
    H=np.where(E>0,1-v/np.maximum(E,1e-9),np.nan); np.fill_diagonal(H,np.nan)
    return kind,{k:(int(T[k][0]),float(S.P.perm_p(T[k][0],T[k][1:]))) for k in NM},float(np.nanmax(H))
if __name__=="__main__":
    jobs=[(k,r) for k in ("weakrule","twofactor","rasch3") for r in range(60)]
    with mp.get_context("fork").Pool(12) as pool: out=pool.map(rep,jobs)
    for k in ("weakrule","twofactor","rasch3"):
        o=[x for x in out if x[0]==k]
        print(k,"maxH mean %.2f"%np.mean([x[2] for x in o]),{m:("Tobs %.2f"%np.mean([x[1][m][0] for x in o]),"rej.05 %.2f"%np.mean([x[1][m][1]<=0.05 for x in o]),"rej.01 %.2f"%np.mean([x[1][m][1]<=0.01 for x in o])) for m in NM})
    # independent kernel check: small n, many draws, compare mean co-occurrence matrices
    rng=np.random.default_rng(11); X0=S.gen(200,"BASE",1,0.02,rng); rows=[set(np.flatnonzero(r).tolist()) for r in X0]
    pr=random.Random(5); F=[]
    for _ in range(3000):
        R=S.P.m0_h5(rows,pr); M=np.zeros((200,D),int)
        for i,r in enumerate(R): M[i,list(r)]=1
        F.append(M.T@M)
    F=np.array(F); V=S.curveball_chains(X0,3000,rng).astype(int); V=np.einsum('mni,mnj->mij',V,V)
    iu=np.triu_indices(D,1); z=(F.mean(0)-V.mean(0))[iu]/np.sqrt((F.var(0)+V.var(0))[iu]/3000)
    print("kernel: max|z| over 45 co-occurrence means %.2f; mean|z| %.2f; sd ratio range %.3f-%.3f"%(np.abs(z).max(),np.abs(z).mean(),(F.std(0)/V.std(0))[iu].min(),(F.std(0)/V.std(0))[iu].max()))
