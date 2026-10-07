#!/usr/bin/env python3
"""Sensitivity (power / calibration) of the FROZEN Track-B instrument `prereg_v1.py` at S5 scale — EXPLORATORY.

Question: if S5 delivers ~1,975 labels, can the pre-registered H1–H5 tests detect structure of a given strength, and
do they stay calibrated under plausible artefacts? Without this, a null result at S5 cannot be read as "no structure"
(it could be "insufficient power"). The study imports prereg_v1's statistics and Model-0 generators UNCHANGED and runs
them on fully SYNTHETIC populations. It reads no corpus byte, no reconstruction object and no S5 datum, and it changes
no frozen parameter. Every population parameter below is an ASSUMPTION (pilot-informed or varied over a grid).

  H1  serial stickiness rho (P[class_t = class_{t-1}] boosted)     null + heterogeneity artefact (per-object Dirichlet)
  H4  birth order effect delta on latent dates, discretised at resolution s (ties)          null at each resolution
  H5  k planted implications a=>b, each violated per row with probability eps; one near-universal "floor" dimension
  H2  exact binomial power of the one-sided sign test (analytic)
  H3  testability only (prereg: UNTESTABLE below 10 internal edges)

Power is the fraction of R replicates with permutation p <= alpha, for alpha = 0.05 (unadjusted) and alpha/5 = 0.01
(the Holm worst case for the 5-test family). B permutations per test (B < 999 to fit the budget: the p-value grid is
then 1/(B+1); power estimates carry Monte-Carlo error ~ sqrt(p(1-p)/R), reported).
  python3 -B research/sensitivity_v1.py [--quick]      (writes research/SENSITIVITY-v1.json; deterministic seeds)
"""
import importlib.util
import itertools
import json
import math
import multiprocessing as mp
import os
import random
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
_spec = importlib.util.spec_from_file_location("prereg_v1", os.path.join(HERE, "prereg_v1.py"))
P = importlib.util.module_from_spec(_spec)
_spec.loader.exec_module(P)

SEED = 20261007
ALPHAS = (0.05, 0.01)
# pilot-informed class frequencies for positions >= 2 (ledger pass 0: EXTENDS ~47 %, revisions rare) — an assumption
H1_CLASSES = ("EXTENDS", "REFINES", "CHANGES-SCOPE", "NARROWS", "CONTRADICTS", "GENERALIZES")
H1_P = (0.47, 0.15, 0.12, 0.10, 0.08, 0.08)


def draw(rng, items, weights):
    return rng.choices(items, weights)[0]


# ------------------------------------------------------------------ H1
def gen_h1(n, rho, rng, hetero=False):
    seqs = []
    for _ in range(n):
        w = H1_P
        if hetero:                                          # artefact: each object/agent has its own propensities
            g = [rng.gammavariate(0.5, 1.0) for _ in H1_P]
            w = [x / sum(g) for x in g]
        L = rng.randint(2, 6)                               # transitions after FIRST (pilot mean ~3.65)
        s = ["FIRST", draw(rng, H1_CLASSES, w)]
        for _ in range(L - 1):
            s.append(s[-1] if rng.random() < rho else draw(rng, H1_CLASSES, w))
        seqs.append(s)
    return seqs


def test_h1(seqs, B, rng):
    t = P.t_h1(seqs)
    return P.perm_p(t, [P.t_h1(P.m0_h1(seqs, rng)) for _ in range(B)])


# ------------------------------------------------------------------ H4
def gen_h4(n, delta, res, rng):
    out = []
    for _ in range(n):
        m = rng.randint(2, 5)
        kinds = sorted(rng.sample(range(5), m))
        base = rng.uniform(0, 50)
        d = {}
        for k in kinds:
            latent = base + delta * k + rng.gauss(0, 1)
            d[P.KIND_ORDER[k]] = int(latent // res)         # file-position resolution: coarse -> ties
        out.append(d)
    return out


def test_h4(dated, B, rng):
    t = P.t_h4(dated)
    return P.perm_p(t, [P.t_h4(P.m0_h4(dated, rng)) for _ in range(B)])


# ------------------------------------------------------------------ H5
H5_DIMS = list(range(10))
H5_P = (0.95, 0.55, 0.5, 0.45, 0.4, 0.35, 0.3, 0.25, 0.2, 0.15)    # dim 0 = near-universal "floor" (pilot artefact)
H5_PLANT = ((5, 2), (7, 3), (8, 4), (9, 1))                          # a => b, a rarer than b


def gen_h5(n, k, eps, rng):
    rows = []
    for _ in range(n):
        r = {d for d, p in zip(H5_DIMS, H5_P) if rng.random() < p}
        for a, b in H5_PLANT[:k]:
            if a in r:
                if rng.random() >= eps:
                    r.add(b)
                else:
                    r.discard(b)                            # a violating row
        rows.append(r)
    return rows


def test_h5(rows, B, rng):
    t = len(P.implications(rows, H5_DIMS))
    return P.perm_p(t, [len(P.implications(P.m0_h5(rows, rng), H5_DIMS)) for _ in range(B)]), t


# ------------------------------------------------------------------ cells
def cell(args):
    name, params, R, B, seed = args
    rng = random.Random(seed)
    ps, ts = [], []
    for _ in range(R):
        if name == "H1":
            ps.append(test_h1(gen_h1(params["n"], params["rho"], rng, params.get("hetero", False)), B, rng))
        elif name == "H4":
            ps.append(test_h4(gen_h4(params["n"], params["delta"], params["res"], rng), B, rng))
        elif name == "H5":
            p, t = test_h5(gen_h5(params["n"], params["k"], params["eps"], rng), B, rng)
            ps.append(p)
            ts.append(t)
    out = {"test": name, **params, "R": R, "B": B}
    for a in ALPHAS:
        pw = sum(p <= a for p in ps) / R
        out[f"reject@{a}"] = round(pw, 3)
        out[f"mc_se@{a}"] = round(math.sqrt(max(pw * (1 - pw), 1 / R) / R), 3)
    if ts:
        out["mean_T"] = round(sum(ts) / len(ts), 2)
    return out


def h2_power(m, pi, alpha):
    """Exact one-sided sign test: reject iff #forward >= c, c the smallest with P0(X >= c) <= alpha."""
    tail0 = lambda c: sum(math.comb(m, x) for x in range(c, m + 1)) / 2 ** m
    c = next(c for c in range(m + 2) if c > m or tail0(c) <= alpha)
    return sum(math.comb(m, x) * pi ** x * (1 - pi) ** (m - x) for x in range(c, m + 1)) if c <= m else 0.0


def grid(quick):
    ns = (200, 1975) if quick else (200, 500, 1975)
    R1, R5 = (20, 10) if quick else (100, 40)
    jobs = []
    for n, rho in itertools.product(ns, (0.0, 0.02, 0.05, 0.1, 0.2)):
        jobs.append(("H1", {"n": n, "rho": rho}, R1, 199))
    for n in ns:
        jobs.append(("H1", {"n": n, "rho": 0.0, "hetero": True}, R1, 199))
    for n, delta, res in itertools.product((50, 200, 1000), (0.0, 0.25, 0.5, 1.0), (0.1, 1.0, 5.0)):
        jobs.append(("H4", {"n": n, "delta": delta, "res": res}, R1, 199))
    for n, k, eps in itertools.product(ns, (0, 1, 4), (0.0, 0.005, 0.02)):
        if k == 0 and eps > 0:
            continue
        jobs.append(("H5", {"n": n, "k": k, "eps": eps}, R5, 99))
    return [(name, p, R, B, SEED + i) for i, (name, p, R, B) in enumerate(jobs)]


def main(argv):
    quick = "--quick" in argv
    jobs = grid(quick)
    with mp.Pool(min(12, os.cpu_count() or 1)) as pool:
        cells = pool.map(cell, jobs, chunksize=1)
    h2 = [{"test": "H2", "m": m, "pi": pi, **{f"power@{a}": round(h2_power(m, pi, a), 3) for a in ALPHAS}}
          for m in (10, 30, 100, 300) for pi in (0.5, 0.6, 0.7, 0.8)]
    out = {"instrument": "research/prereg_v1.py (unchanged)", "seed": SEED, "quick": quick,
           "status": "EXPLORATORY — synthetic populations; every parameter an assumption",
           "assumptions": {"H1_classes": H1_CLASSES, "H1_p": H1_P, "H1_transitions_per_object": "uniform 2..6",
                           "H4_kinds_per_object": "uniform 2..5", "H4_latent_noise_sd": 1.0,
                           "H5_dim_p": H5_P, "H5_planted": H5_PLANT, "H5_support_min": 3},
           "H3": "prereg: UNTESTABLE when < 10 internal label edges (pilot: 0); power not simulated",
           "cells": cells + h2}
    path = os.path.join(HERE, "SENSITIVITY-v1.json" if not quick else "SENSITIVITY-v1.quick.json")
    with open(path, "w", encoding="utf-8") as f:
        json.dump(out, f, indent=1)
    print(path)


if __name__ == "__main__":
    main(sys.argv[1:])
