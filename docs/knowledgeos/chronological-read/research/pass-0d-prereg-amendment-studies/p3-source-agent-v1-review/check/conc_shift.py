# Reviewer check: excess-statistic control test under a control marginal shift toward a MORE concentrated marginal.
import sys, numpy as np
sys.path.insert(0, sys.argv[1]); import p3_source_agent_v1 as S
PI_CON = np.array([0.80, 0.04, 0.04, 0.04, 0.04, 0.04])
def run(shift_pi, R=40, n=1975, ra=0.2, m=0.15, seed=7):
    rng = np.random.default_rng(seed); rej = {0.2: 0, 0.5: 0}
    for _ in range(R):
        z, mask = S.gen_source(rng, n, 0.0, 2, 6)
        y1, _ = S.gen_agent(rng, z, ra, m)
        zc = z.copy()
        for i in range(n):
            L = int(mask[i].sum()); zc[i, :L] = zc[i, rng.permutation(L)]
        if shift_pi is not None:
            zc = np.where(rng.random(zc.shape) < 0.3, rng.choice(6, size=zc.shape, p=shift_pi), zc)
        yc, _ = S.gen_agent(rng, zc, ra, m)
        e1 = np.array([S.excess(s) for s in S.to_seqs(y1, mask)]); ec = np.array([S.excess(s) for s in S.to_seqs(yc, mask)])
        for f in rej:
            k = int(round(f * n)); rej[f] += S.signflip_p(e1[:k] - ec[:k], 999, rng) <= 0.05
    return {f: v / R for f, v in rej.items()}
print("no shift", run(None)); print("concentrated shift", run(PI_CON)); print("revision-heavy (PI_REV)", run(S.PI_REV))
