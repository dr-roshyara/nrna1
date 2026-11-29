#!/usr/bin/env python3
"""P2 testability study for H2/H3 of the FROZEN Track-B instrument `prereg_v1.py` — EXPLORATORY, synthetic only.

Not a pre-registration amendment. Imports prereg_v1's H2/H3 statistics, Model-0 generators, perm_p and holm UNCHANGED
(sha256 checked at start). Reads no corpus byte, no reconstruction object, no S4/S5 datum.

  Part A  H2: exact power of the FROZEN Monte-Carlo test (B = 999) as a function of m and pi, at alpha/5, /4, /3, /2, /1;
          validated against direct simulation with P.t_h2 / P.m0_h2 / P.perm_p; best-possible bounds (exact binomial,
          UMP randomized) for the falsifier.
  Part B  H3: frozen t_h3 / m0_h3 / perm_p on synthetic DAGs, randomized (null) graphs and DAGs with k planted 2-, 3- or
          4-cycles; vacuity diagnostics P0(T*=0), P0(acyclic) and a degree-only index mu_deg.
  Part C  Verdict-rule options: FWER / power by simulation, including data-dependent testability.

  python3 -B -I p2_testability_v1.py [--quick]          (writes P2-TESTABILITY-v1[.quick].json next to this script)
"""
import functools
import hashlib
import importlib.util
import itertools
import json
import math
import multiprocessing as mp
import os
import random
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
PREREG = ("/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/"
          "chronological-read/research/prereg_v1.py")
PREREG_SHA = "eb6291abfe0653ea0a5dcaee8c0dcaf04ab6d47ecf40b3cb960dda103ac1a1f5"
with open(PREREG, "rb") as _f:
    _sha = hashlib.sha256(_f.read()).hexdigest()
if _sha != PREREG_SHA:
    sys.exit(f"prereg_v1.py sha mismatch: {_sha}")
_spec = importlib.util.spec_from_file_location("prereg_v1", PREREG)
P = importlib.util.module_from_spec(_spec)
_spec.loader.exec_module(P)

SEED = 20261011
B = 999                                     # frozen default of P.run
ALPHA = 0.05                                # assumption (as in SENSITIVITY-v1); prereg_v1.py does not fix alpha
LEVELS = {"a/5": ALPHA / 5, "a/4": ALPHA / 4, "a/3": ALPHA / 3, "a/2": ALPHA / 2, "a/1": ALPHA}


def kmax(a, b=B):
    """perm_p = (1+K)/(b+1) <= a  <=>  K <= kmax."""
    return math.floor(a * (b + 1) - 1 + 1e-9)


KM = [kmax(a) for a in LEVELS.values()]
KM_INDEX = {a: j for j, a in enumerate(LEVELS.values())}


def se(p, n):
    return round(math.sqrt(max(p * (1 - p), 1.0 / n) / n), 4)


# ============================================================== Part A: H2
def binom_pmf(n, k, p):
    if p <= 0:
        return 1.0 if k == 0 else 0.0
    if p >= 1:
        return 1.0 if k == n else 0.0
    return math.exp(math.lgamma(n + 1) - math.lgamma(k + 1) - math.lgamma(n - k + 1) + k * math.log(p) + (n - k) * math.log1p(-p))


@functools.lru_cache(maxsize=None)
def tails(m):
    """tails(m)[t] = P(Bin(m, 1/2) >= t), t = 0..m+1 (exact rationals -> float)."""
    out, acc = [0.0] * (m + 2), 0
    for t in range(m, -1, -1):
        acc += math.comb(m, t)
        out[t] = acc / 2 ** m
    return out


def tail_half(m, t):
    return tails(m)[t] if t <= m else 0.0


@functools.lru_cache(maxsize=None)
def kcdf(m):
    """kcdf(m)[t][j] = P(Bin(B, q(t)) <= KM[j]) for the kmax of each level."""
    res = []
    for t in range(m + 1):
        q, acc, cum, row = tails(m)[t], 0.0, [], []
        for k in range(KM[-1] + 1):
            acc += binom_pmf(B, k, q)
            cum.append(acc)
        res.append([cum[km] if km >= 0 else 0.0 for km in KM])
    return res


def h2_power_frozen(m, pi, a):
    """Exact power of the frozen MC test: T ~ Bin(m, pi); K = #{T* >= T} ~ Bin(B, q(T)), q(t) = P(Bin(m,1/2) >= t)
    (m0_h2 draws rng.random() < 0.5, exactly Bernoulli(1/2)); reject iff K <= kmax(a)."""
    j = KM_INDEX[a]
    rows = kcdf(m)
    return sum(binom_pmf(m, t, pi) * rows[t][j] for t in range(m + 1))


def h2_power_exact_binom(m, pi, a):
    c = next((c for c in range(m + 1) if tail_half(m, c) <= a), None)
    return 0.0 if c is None else sum(binom_pmf(m, x, pi) for x in range(c, m + 1))


def h2_power_ump(m, pi, a):
    """UMP randomized level-a one-sided test (Neyman-Pearson upper bound for any level-a test of pi = 1/2)."""
    c = next(c for c in range(m + 2) if tail_half(m, c) <= a)
    pw = sum(binom_pmf(m, x, pi) for x in range(c, m + 1))
    if c >= 1:
        p0c1 = binom_pmf(m, c - 1, 0.5)
        g = (a - tail_half(m, c)) / p0c1 if p0c1 > 0 else 0.0
        pw += max(0.0, min(1.0, g)) * binom_pmf(m, c - 1, pi)
    return pw


def part_a(quick):
    ms = list(range(1, 401))
    if quick:
        ms = list(range(1, 61)) + [80, 100, 150, 200]
    table = {}
    for pi in (0.5, 0.6, 0.7, 0.8):
        for lv, a in LEVELS.items():
            table[f"pi={pi}|{lv}"] = {m: h2_power_frozen(m, pi, a) for m in ms}
    mins = {}
    for pi in (0.6, 0.7, 0.8):
        for lv, a in LEVELS.items():
            row = table[f"pi={pi}|{lv}"]
            first = next((m for m in ms if row[m] >= 0.8), None)
            stable = next((m for m in ms if all(row[x] >= 0.8 for x in ms if x >= m)), None)
            ump = next((m for m in ms if h2_power_ump(m, pi, a) >= 0.8), None)
            mins[f"pi={pi}|{lv}"] = {"m_first_power>=0.8": first, "m_stable_power>=0.8": stable,
                                     "m_UMP_randomized_bound": ump,
                                     "m_exact_binomial": next((m for m in ms if h2_power_exact_binom(m, pi, a) >= 0.8), None)}
    # smallest m at which a rejection is possible at all (all m relations forward, P(reject) >= 0.5)
    floor = {lv: next(m for m in range(1, 60) if kcdf(m)[m][KM_INDEX[a]] >= 0.5) for lv, a in LEVELS.items()}
    sel = [5, 6, 7, 8, 10, 15, 20, 30, 40, 50, 60, 80, 100, 150, 200]
    compact = {k: {m: round(v[m], 4) for m in sel if m in v} for k, v in table.items()}
    size = {lv: {m: round(h2_power_frozen(m, 0.5, a), 4) for m in (5, 10, 30, 100)} for lv, a in LEVELS.items()}
    return {"power_frozen_exact": compact, "min_m": mins, "m_floor_any_rejection_possible": floor, "size_exact": size}


def h2_validate_job(args):
    m, pi, R, seed = args
    rng = random.Random(seed)
    rej = {lv: 0 for lv in LEVELS}
    for _ in range(R):
        orient = [rng.random() < pi for _ in range(m)]
        t = P.t_h2(orient)
        p = P.perm_p(t, [P.t_h2(P.m0_h2(orient, rng)) for _ in range(B)])
        for lv, a in LEVELS.items():
            rej[lv] += p <= a
    out = {"m": m, "pi": pi, "R": R}
    for lv, a in LEVELS.items():
        r = rej[lv] / R
        out[lv] = {"sim": round(r, 4), "mc_se": se(r, R), "exact": round(h2_power_frozen(m, pi, a), 4)}
    return out


# ============================================================== Part B: H3
def gen_dag(E, V, kind, rng):
    """Random DAG: nodes 0..V-1 in a random topological order; edge (src, tgt) = 'src depends on tgt', tgt earlier."""
    order = list(range(V))
    rng.shuffle(order)
    pos = {v: i for i, v in enumerate(order)}
    pop = list(range(V))
    rng.shuffle(pop)
    w = [1.0 / (r + 1) for r in range(V)]                     # 'skew': Zipf-like popularity of targets
    S = set()
    while len(S) < E:
        if kind == "er":
            a, b = rng.sample(range(V), 2)
        else:
            a = rng.randrange(V)
            b = pop[rng.choices(range(V), w)[0]]
            if a == b:
                continue
        src, tgt = (a, b) if pos[a] > pos[b] else (b, a)
        S.add((src, tgt))
    return sorted(S)


def plant(edges, V, kind, k, rng):
    S = set(edges)
    for _ in range(k):
        if kind == 2:
            a, b = rng.choice(sorted(S))
            S.add((b, a))
        else:
            nodes = rng.sample(range(V), kind)
            for i in range(kind):
                S.add((nodes[i], nodes[(i + 1) % kind]))
    return sorted(S)


def acyclic(edges):
    succ, indeg = {}, {}
    for a, b in edges:
        succ.setdefault(a, []).append(b)
        indeg[b] = indeg.get(b, 0) + 1
        indeg.setdefault(a, indeg.get(a, 0))
    stack = [v for v, d in indeg.items() if d == 0]
    seen = 0
    while stack:
        v = stack.pop()
        seen += 1
        for w in succ.get(v, ()):
            indeg[w] -= 1
            if indeg[w] == 0:
                stack.append(w)
    return seen == len(indeg)


def mu_deg(edges):
    """Degree-only index: lambda = sum_i d+_i d-_i / E; expected # short cycles in a directed configuration model
    mu = lambda^2/2 + lambda^3/3 (asymptotic; an approximation — validated below against simulated P0(T* = 0))."""
    do, di = {}, {}
    for a, b in edges:
        do[a] = do.get(a, 0) + 1
        di[b] = di.get(b, 0) + 1
    lam = sum(do[v] * di.get(v, 0) for v in do) / max(1, len(edges))
    return lam * lam / 2 + lam ** 3 / 3


def frozen_p_h3(edges, rng, stop_k=None):
    """perm_p of the frozen H3 test. T = 0 => every T* >= 0 => p = 1 exactly (no draws needed).
    stop_k: stop once K > stop_k (reject decisions at levels with kmax <= stop_k are unaffected)."""
    t = P.t_h3(edges)
    if t == 0:
        return t, 1.0
    K = 0
    for i in range(B):
        if P.t_h3(P.m0_h3(edges, rng)) >= t:
            K += 1
            if stop_k is not None and K > stop_k:
                return t, None                     # not rejected at any level with kmax <= stop_k
    return t, (1 + K) / (B + 1)


def h3_job(args):
    cell, scen, R, seed, diagB = args
    E, V, kind = cell["E"], cell["V"], cell["gen"]
    rng = random.Random(seed)
    rej = {lv: 0 for lv in LEVELS}
    agg = {"E_obs": 0, "T_obs": 0, "T_pos": 0, "acyclic_obs": 0, "mu_deg": 0.0, "p0_T0": 0.0, "p0_acyclic": 0.0}
    for _ in range(R):
        g = gen_dag(E, V, kind, rng)
        if scen == "null":
            g = sorted(P.m0_h3(g, rng, swaps=100 * E))
        elif scen != "dag":
            ck, k = int(scen[1]), int(scen.split("k")[1])
            g = plant(g, V, ck, k, rng)
        t, p = frozen_p_h3(g, rng, stop_k=kmax(ALPHA))
        agg["E_obs"] += len(g)
        agg["T_obs"] += t
        agg["T_pos"] += t > 0
        agg["acyclic_obs"] += acyclic(g)
        agg["mu_deg"] += mu_deg(g)
        if p is not None:
            for lv, a in LEVELS.items():
                rej[lv] += p <= a
        if scen in ("dag", "null"):                 # vacuity diagnostics (NOT the frozen test): diagB null draws
            draws = [P.m0_h3(g, rng) for _ in range(diagB)]
            agg["p0_T0"] += sum(P.t_h3(d) == 0 for d in draws) / diagB
            agg["p0_acyclic"] += sum(acyclic(d) for d in draws) / diagB
    out = {**cell, "scenario": scen, "R": R}
    for k in agg:
        out[k] = round(agg[k] / R, 4)
    if scen not in ("dag", "null"):
        del out["p0_T0"], out["p0_acyclic"]
    for lv in LEVELS:
        r = rej[lv] / R
        out[f"rej@{lv}"] = round(r, 4)
        out[f"se@{lv}"] = se(r, R)
    return out


def h3_cells(quick):
    Es = (10, 20, 50) if quick else (10, 20, 50, 100, 200)
    cells = []
    for E, d, kind in itertools.product(Es, (1, 2, 4), ("er", "skew")):
        V = max(math.ceil(2 * E / d), math.ceil((1 + math.sqrt(1 + 8 * E)) / 2) + 1)
        cells.append({"E": E, "V": V, "mean_total_degree": round(2 * E / V, 2), "gen": kind})
    return cells


def h3_quirks():
    """Edge cases of the frozen t_h3 (FACT, computed): self-loops and cycles of length >= 4."""
    return {"T(one self-loop)": P.t_h3([(0, 0)]), "T(two self-loops)": P.t_h3([(0, 0), (1, 1)]),
            "T(2-cycle)": P.t_h3([(0, 1), (1, 0)]), "T(3-cycle)": P.t_h3([(0, 1), (1, 2), (2, 0)]),
            "T(4-cycle)": P.t_h3([(0, 1), (1, 2), (2, 3), (3, 0)]),
            "T(5-cycle)": P.t_h3([(i, (i + 1) % 5) for i in range(5)]),
            "p_direction": "upper tail: p = (1 + #{T* >= T})/(B+1); T = 0 gives p = 1 exactly"}


# ============================================================== Part C: verdict rules
def h3_pool_job(args):
    cell, N, seed = args
    rng = random.Random(seed)
    out = []
    for _ in range(N):
        g = sorted(P.m0_h3(gen_dag(cell["E"], cell["V"], cell["gen"], rng), rng, swaps=100 * cell["E"]))
        t, p = frozen_p_h3(g, rng)
        out.append((t, p))
    return out


def mc_p(rng, q):
    """MC p-value of a frozen-style test with exceedance probability q: (1 + Bin(B, q))/(B+1)."""
    return (1 + rng.binomialvariate(B, q)) / (B + 1)


def h2_p(m, pi, rng):
    """Distributionally identical to the frozen H2 test (validated in Part A): T ~ Bin(m, pi), K ~ Bin(B, q(T))."""
    t = rng.binomialvariate(m, pi) if m else 0
    return t, mc_p(rng, tail_half(m, t))


def rules_job(args):
    scen, pool, m_min, m_floor, R, seed = args
    rng = random.Random(seed)
    names = ("R1_holm_tested", "R2_prereg_threshold", "R2b_floor_threshold", "R3_fixed5_p1", "X1_drop_H3_if_T0",
             "X2_test_H2_if_fwd>half")
    falses = scen["false"]
    fw = {n: 0 for n in names}
    rej = {n: {h: 0 for h in ("H1", "H2", "H3", "H4", "H5")} for n in names}
    opn = {n: {"H2": 0, "H3": 0} for n in names}
    for _ in range(R):
        ps = {}
        for h in ("H1", "H4", "H5"):
            ps[h] = mc_p(rng, rng.random() ** 4 if h in falses else rng.random())
        m = rng.binomialvariate(2 * scen["lam"], 0.5)
        t2, p2 = h2_p(m, scen["pi"] if "H2" in falses else 0.5, rng)
        t3, p3 = pool[rng.randrange(len(pool))]
        e3_ok = rng.random() < scen["p_E_ge_10"]           # ancillary: H3 testability independent of its T
        for n in names:
            fam = dict((h, ps[h]) for h in ("H1", "H4", "H5"))
            if n == "R3_fixed5_p1":
                fam["H2"] = p2 if m >= 5 else 1.0
                fam["H3"] = p3 if e3_ok else 1.0
            else:
                inc2 = {"R2_prereg_threshold": m >= m_min, "R2b_floor_threshold": m >= m_floor, "X2_test_H2_if_fwd>half": m >= 5 and t2 > m / 2}.get(n, m >= 5)
                inc3 = e3_ok and not (n == "X1_drop_H3_if_T0" and t3 == 0)
                if inc2:
                    fam["H2"] = p2
                else:
                    opn[n]["H2"] += 1
                if inc3:
                    fam["H3"] = p3
                else:
                    opn[n]["H3"] += 1
            adj = P.holm(fam)
            r = {h for h, v in adj.items() if v <= ALPHA}
            fw[n] += any(h not in falses for h in r)
            for h in r:
                rej[n][h] += 1
    out = {"scenario": scen["name"], "R": R}
    for n in names:
        f = fw[n] / R
        out[n] = {"FWER": round(f, 4), "FWER_se": se(f, R),
                  "reject_rate": {h: round(v / R, 4) for h, v in rej[n].items()},
                  "open_rate": {h: round(v / R, 4) for h, v in opn[n].items()}}
    return out


def x1_stylized_job(args):
    """Sparse-limit model of the frozen H3 test under H0: T in {0, 1}, P0(T = 1) = q, and for T = 1 the frozen
    p = (1 + Bin(B, q))/(B + 1). H1, H4, H5 null MC p-values; H2 untestable (m < 5). Compares R1 (H3 always in the
    family when E >= 10) with X1 (H3 removed as 'VACUOUS' when T = 0, i.e. selection on the statistic)."""
    q, R, seed = args
    rng = random.Random(seed)
    fw = {"R1": 0, "X1": 0}
    h3_rej_given_in_family = [0, 0]
    for _ in range(R):
        ps = {h: mc_p(rng, rng.random()) for h in ("H1", "H4", "H5")}
        t3 = rng.random() < q
        p3 = mc_p(rng, q) if t3 else 1.0
        for n in fw:
            fam = dict(ps)
            if n == "R1" or t3:
                fam["H3"] = p3
            r = [h for h, v in P.holm(fam).items() if v <= ALPHA]
            fw[n] += bool(r)
            if n == "X1" and t3:
                h3_rej_given_in_family[0] += 1
                h3_rej_given_in_family[1] += "H3" in r
    out = {"q=P0(T>0)": q, "R": R}
    for n in fw:
        f = fw[n] / R
        out[f"FWER_{n}"] = round(f, 5)
        out[f"se_{n}"] = se(f, R)
    n_in, n_rej = h3_rej_given_in_family
    out["X1_P(H3 rejected | H3 kept in family)"] = round(n_rej / n_in, 4) if n_in else None
    out["X1_n_kept"] = n_in
    return out


# ============================================================== main
def main(argv):
    quick = "--quick" in argv
    a = part_a(quick)
    m_min = a["min_m"]["pi=0.7|a/5"]["m_stable_power>=0.8"]          # pre-specified in this script before running
    m_floor = a["m_floor_any_rejection_possible"]["a/5"]
    val_pts = [(5, 0.5), (10, 0.5), (30, 0.5), (100, 0.5), (10, 0.8), (30, 0.7), (60, 0.6), (100, 0.7)]
    Rv = 200 if quick else 1000
    cells = h3_cells(quick)
    scens = ("null", "dag", "c2k1", "c2k3", "c3k1", "c3k3", "c4k1")
    jobs_h3 = []
    for i, (c, s) in enumerate(itertools.product(cells, scens)):
        R = 20 if quick else (100 if c["E"] <= 50 else 50)
        jobs_h3.append((c, s, R, SEED + 1000 + i, 99 if quick else 199))
    pool_cells = {"A_er_E20_V10": {"E": 20, "V": 10, "gen": "er"}, "B_er_E50_V50": {"E": 50, "V": 50, "gen": "er"}}
    Np, chunk = (100, 25) if quick else (800, 50)
    pool_jobs = [(c, chunk, SEED + 5000 + 100 * j + i) for j, c in enumerate(pool_cells.values()) for i in range(Np // chunk)]
    with mp.Pool(min(12, os.cpu_count() or 1)) as pool:
        r_val = pool.map_async(h2_validate_job, [(m, pi, Rv, SEED + 10 + i) for i, (m, pi) in enumerate(val_pts)], chunksize=1)
        r_pool = pool.map_async(h3_pool_job, pool_jobs, chunksize=1)
        r_h3 = pool.map_async(h3_job, sorted(jobs_h3, key=lambda j: -j[0]["E"]), chunksize=1)
        val, pools_raw, h3 = r_val.get(), r_pool.get(), r_h3.get()
        pools = {}
        per = Np // chunk
        for j, name in enumerate(pool_cells):
            pools[name] = [x for part in pools_raw[j * per:(j + 1) * per] for x in part]
        Rr = 4000 if quick else 20000
        scen_defs = []
        for pc in pool_cells:
            for lam in (3, 6, 15):
                scen_defs.append({"name": f"global_null|H3pool={pc}|m~Bin(2*{lam},.5)", "false": (), "lam": lam, "m": 0,
                                  "pi": 0.5, "p_E_ge_10": 0.5, "pool": pc})
                scen_defs.append({"name": f"H1H4H5_false|H3pool={pc}|m~Bin(2*{lam},.5)", "false": ("H1", "H4", "H5"),
                                  "lam": lam, "m": 0, "pi": 0.5, "p_E_ge_10": 0.5, "pool": pc})
            scen_defs.append({"name": f"H2_false_pi0.7|H3pool={pc}|m~Bin(60,.5)", "false": ("H2",), "lam": 30, "m": 0,
                              "pi": 0.7, "p_E_ge_10": 0.5, "pool": pc})
        x1 = pool.map(x1_stylized_job, [(q, 50000 if quick else 400000, SEED + 7000 + i)
                                         for i, q in enumerate((0.001, 0.003, 0.005, 0.01, 0.02, 0.05))], chunksize=1)
        rules = pool.map(rules_job, [(s, pools[s["pool"]], m_min, m_floor, Rr, SEED + 9000 + i) for i, s in enumerate(scen_defs)],
                         chunksize=1)
    pool_summary = {}
    for name, pl in pools.items():
        n = len(pl)
        tpos = sum(t > 0 for t, _ in pl) / n
        pool_summary[name] = {"N": n, "P0(T>0)": round(tpos, 4), "P0(T>0)_se": se(tpos, n),
                              **{f"P0(p<={lv})": round(sum(p <= v for _, p in pl) / n, 4) for lv, v in LEVELS.items()}}
    out = {"study": "P2 testability v1 — EXPLORATORY, synthetic only, not a pre-registration amendment",
           "instrument": {"path": PREREG, "sha256": PREREG_SHA, "imported_unchanged": ["t_h2", "m0_h2", "t_h3", "m0_h3", "perm_p", "holm"]},
           "seed": SEED, "B": B, "alpha_assumed": ALPHA, "levels": LEVELS, "quick": quick,
           "H2": {**a, "validation_vs_frozen_simulation": val, "m_min_used_in_R2(pi=0.7,a/5,stable)": m_min},
           "H3": {"quirks": h3_quirks(), "grid": h3, "scenario_key": {
               "null": "DAG randomized by P.m0_h3 with 100*E swaps (H0 graph)", "dag": "random DAG",
               "c2k1": "+1 planted 2-cycle", "c2k3": "+3 2-cycles", "c3k1": "+1 3-cycle", "c3k3": "+3 3-cycles",
               "c4k1": "+1 planted 4-cycle"}},
           "rules": {"h3_null_pools": pool_summary, "simulations": rules, "x1_sparse_limit": x1,
                     "thresholds": {"R2_m_min": m_min, "R2b_m_floor": m_floor}, "assumptions": {
               "H1_H4_H5_null_p": "(1+Bin(999,U))/1000, U~U(0,1): valid MC p", "H1_H4_H5_alt_p": "q = U^4",
               "H2_m": "m ~ Bin(2*lam, 0.5) (mean lam), independent of orientations", "H3_testable": "coin, P = 0.5, independent of T",
               "H3_null_p": "resampled from a pool of frozen-test p-values on synthetic null graphs (pool size N)"}}}
    path = os.path.join(HERE, "P2-TESTABILITY-v1.quick.json" if quick else "P2-TESTABILITY-v1.json")
    with open(path, "w", encoding="utf-8") as f:
        json.dump(out, f, indent=1)
    print(path)


if __name__ == "__main__":
    main(sys.argv[1:])
