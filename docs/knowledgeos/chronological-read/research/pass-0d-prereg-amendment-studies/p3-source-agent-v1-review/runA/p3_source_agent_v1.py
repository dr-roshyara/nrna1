#!/usr/bin/env python3
"""P3 source-versus-agent separability for H1 of the FROZEN Track-B instrument `prereg_v1.py` — EXPLORATORY.

Synthetic only. Not a pre-registration amendment. Imports prereg_v1 UNCHANGED (sha256 checked at start) and uses its
t_h1 / m0_h1 / perm_p for the frozen H1 test. Reads no corpus byte, no reconstruction object, no S4/S5 datum.

Generative model (per object o, tail positions j = 0..L-1 after FIRST; classes k = 0..5, marginal PI):
  (S) source   z_0 ~ PI;  z_j = z_{j-1} w.p. rho_S, else a fresh draw from PI                      (sticky Markov chain)
  (A) agent    per independent run r:  j = 0: y_0 = z_0 w.p. 1-m, else a draw from PI (misclassification)
               j >= 1: y_j = y_{j-1} w.p. rho_A (repetition habit), else (z_j w.p. 1-m, else a draw from PI)
  Marginal of every y_j is PI; with m = 0, (rho_S, 0) and (0, rho_A) give IDENTICAL single-run laws (unidentifiable).

Tests of H0: rho_S = 0 (rho_A, m free):
  R  replicate design   fraction f of objects reconstructed by a 2nd independent agent run. Statistic: likelihood ratio
                        of the (S)+(A) hidden-Markov model (exact forward algorithm over z), rho_S = 0 vs rho_S >= 0;
                        p from the boundary chi-bar-square 0.5*chi2_0 + 0.5*chi2_1. f = 0 is design (iii): the same
                        LRT on single runs only (zero extra runs).
  C  agent-only control fraction f of objects re-reconstructed with source order destroyed (tail of z permuted).
                        Per object e = t_h1([seq]) - E_M0[t_h1 | multiset] (frozen statistic minus its exact
                        within-object-permutation mean, sum c_k(c_k-1)/L); D_o = e(main) - e(control); one-sided
                        sign-flip permutation test on sum D_o (exact under H0 when the agent kernel and marginal are the
                        same in both arms). Secondary: raw t_h1 difference (exact only if marginals are equal).
  F  frozen H1          P.t_h1 / P.m0_h1 / P.perm_p on the main reconstruction (B permutations).

  python3 -B -I p3_source_agent_v1.py [--quick]   (writes P3-SOURCE-AGENT-v1[.quick].json next to this script)
"""
import hashlib
import importlib.util
import itertools
import json
import math
import multiprocessing as mp
import os
import random
import sys
import time

for _v in ("OMP_NUM_THREADS", "OPENBLAS_NUM_THREADS", "MKL_NUM_THREADS"):   # one BLAS thread per pool worker
    os.environ[_v] = "1"
import numpy as np  # noqa: E402
from scipy.optimize import minimize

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
ALPHAS = (0.05, 0.01)
FS = (0.0, 0.05, 0.1, 0.2, 0.5)
# pilot-informed marginal, identical to sensitivity_v1.H1_P (an assumption): EXTENDS, REFINES, CHANGES-SCOPE, NARROWS,
# CONTRADICTS, GENERALIZES
PI = np.array([0.47, 0.15, 0.12, 0.10, 0.08, 0.08])
K = len(PI)
PI_REV = np.array([0.20, 0.10, 0.20, 0.20, 0.20, 0.10])    # revision-heavy marginal for the control-shift artefact
LENGTHS = {"std": (2, 6), "long": (6, 10)}                   # tail transitions after FIRST (std = sensitivity_v1)
S5_LABELS, S5_BATCHES = 1975, 394
FIRST = -1


# ------------------------------------------------------------------ generation
def gen_source(rng, n, rho_s, lo, hi):
    L = rng.integers(lo, hi + 1, size=n)
    M = hi
    z = np.empty((n, M), dtype=np.int64)
    z[:, 0] = rng.choice(K, size=n, p=PI)
    for j in range(1, M):
        fresh = rng.choice(K, size=n, p=PI)
        z[:, j] = np.where(rng.random(n) < rho_s, z[:, j - 1], fresh)
    mask = np.arange(M)[None, :] < L[:, None]
    return z, mask


def gen_agent(rng, z, rho_a, m, first_bias=0.0, rho_a_run=None, shared=None, kappa=0.0, pi=PI):
    """One agent run. rho_a_run: per-object rate array (heterogeneous runs). shared/kappa: common random numbers with
    another run at each position w.p. kappa (correlated agent habits). Returns (y, uniforms used)."""
    n, M = z.shape
    U = {"c": rng.random((n, M)), "m": rng.random((n, M)), "d": rng.choice(K, size=(n, M), p=pi),
         "b": rng.random((n, M))}
    if shared is not None and kappa > 0:
        take = rng.random((n, M)) < kappa
        for key in U:
            U[key] = np.where(take, shared[key], U[key])
    ra = rho_a if rho_a_run is None else rho_a_run[:, None]
    y = np.empty_like(z)
    y[:, 0] = np.where(U["m"][:, 0] < m, U["d"][:, 0], z[:, 0])
    if first_bias > 0:
        y[:, 0] = np.where(U["b"][:, 0] < first_bias, 0, y[:, 0])
    for j in range(1, M):
        fresh = np.where(U["m"][:, j] < m, U["d"][:, j], z[:, j])
        rc = ra if np.isscalar(ra) else ra[:, 0]
        y[:, j] = np.where(U["c"][:, j] < rc, y[:, j - 1], fresh)
    return y, U


def to_seqs(y, mask):
    return [[FIRST] + y[i, mask[i]].tolist() for i in range(len(y))]


# ------------------------------------------------------------------ HMM likelihood (exact forward over z)
class HMMData:
    def __init__(self, Y, mask, pi):
        # Y: (N, r, M) reported tails, mask (N, M). Identical (Y, mask) rows are collapsed with integer weights.
        N, r, M = Y.shape
        key = np.where(mask[:, None, :], Y, -1).reshape(N, r * M)
        key, idx, w = np.unique(key, axis=0, return_index=True, return_counts=True)
        Y, mask = Y[idx], mask[idx]
        self.w = w.astype(float)
        self.mask = mask
        self.N, self.r, self.M = Y.shape
        self.oh = (Y[..., None] == np.arange(K)).astype(float)       # (N, r, M, K)
        self.piy = pi[Y][..., None]                                     # (N, r, M, 1)
        eq = np.zeros(Y.shape, dtype=float)
        eq[:, :, 1:] = (Y[:, :, 1:] == Y[:, :, :-1])
        self.eq = eq[..., None]
        self.pos0 = (np.arange(M) == 0)[None, None, :, None]
        self.pi = pi


def loglik(theta, D):
    rs, ra, m = theta
    if D.N == 0:
        return 0.0
    base = m * D.piy + (1 - m) * D.oh                                   # (N, r, M, K)
    base = np.where(D.pos0, base, ra * D.eq + (1 - ra) * base)
    E = base.prod(axis=1)                                               # (N, M, K)
    a = D.pi[None, :] * E[:, 0]
    c = a.sum(1)
    ll = np.log(c)
    alpha = a / c[:, None]
    for j in range(1, D.M):
        mj = D.mask[:, j]
        a = (rs * alpha + (1 - rs) * D.pi[None, :]) * E[:, j]           # alpha is normalised: sum = 1
        c = np.where(mj, a.sum(1), 1.0)
        ll = ll + np.log(c)
        alpha = np.where(mj[:, None], a / c[:, None], alpha)
    return float(ll @ D.w)


BOUNDS3 = [(0.0, 0.99), (0.0, 0.99), (1e-4, 0.99)]                      # m >= 1e-4 keeps every emission positive


def lrt(datas):
    def nll3(x):
        return -sum(loglik(tuple(x), d) for d in datas)
    def nll2(x):
        return -sum(loglik((0.0, x[0], x[1]), d) for d in datas)
    r0 = None
    for s in ((0.1, 0.1), (0.3, 0.3)):
        r = minimize(nll2, np.array(s), method="L-BFGS-B", bounds=BOUNDS3[1:])
        if r0 is None or r.fun < r0.fun:
            r0 = r
    l0, ra0, m0 = -r0.fun, r0.x[0], r0.x[1]
    best = None
    for s in ((1e-3, ra0, m0), (0.1, ra0 / 2, m0)):                   # from the null optimum, and a rho_S-heavy start
        r = minimize(nll3, np.array(s), method="L-BFGS-B", bounds=BOUNDS3)
        if best is None or r.fun < best.fun:
            best = r
    l1, th1 = max(-best.fun, l0), tuple(best.x)
    lr = max(0.0, 2 * (l1 - l0))
    p = 1.0 if lr <= 1e-9 else 0.5 * math.erfc(math.sqrt(lr / 2))
    return p, lr, th1


# ------------------------------------------------------------------ control test (frozen t_h1 based)
def excess(seq):
    tail = seq[1:]
    L = len(tail)
    c = {}
    for x in tail:
        c[x] = c.get(x, 0) + 1
    return P.t_h1([seq]) - sum(v * (v - 1) for v in c.values()) / L


def signflip_p(D, B, nrng):
    D = np.asarray(D, dtype=float)
    S = D.sum()
    if len(D) == 0:
        return 1.0
    signs = nrng.choice((-1.0, 1.0), size=(B, len(D)))
    null = (signs * D[None, :]).sum(1)
    return P.perm_p(S - 1e-9, null.tolist())


# ------------------------------------------------------------------ one cell
def cell(args):
    params, R, Bf, Bc, seed = args
    nrng = np.random.default_rng(seed)
    prng = random.Random(seed)
    n, rs, ra, m = params["n"], params["rho_S"], params["rho_A"], params["m"]
    lo, hi = LENGTHS[params.get("length", "std")]
    fb, kappa = params.get("first_bias", 0.0), params.get("kappa", 0.0)
    het = params.get("hetero_conc")
    ctrl_shift, ctrl_ra = params.get("ctrl_shift", 0.0), params.get("ctrl_rho_A_mult", 1.0)
    pf = {"F": []}
    pr = {f: [] for f in FS}
    pc = {f: [] for f in FS if f > 0}
    pcraw = {f: [] for f in FS if f > 0}
    est = []
    t0 = time.time()
    for _ in range(R):
        z, mask = gen_source(nrng, n, rs, lo, hi)
        run_rate = (lambda: nrng.beta(ra * het, (1 - ra) * het, size=n)) if het else (lambda: None)
        y1, U1 = gen_agent(nrng, z, ra, m, fb, run_rate())
        y2, _ = gen_agent(nrng, z, ra, m, fb, run_rate(), shared=U1, kappa=kappa)
        # control arm: source order destroyed (tail of z permuted within object); optional artefacts
        zc = z.copy()
        for i in range(n):
            Li = int(mask[i].sum())
            zc[i, :Li] = zc[i, nrng.permutation(Li)]
        if ctrl_shift > 0:
            redraw = nrng.random(zc.shape) < ctrl_shift
            zc = np.where(redraw, nrng.choice(K, size=zc.shape, p=PI_REV), zc)
        yc, _ = gen_agent(nrng, zc, min(0.99, ra * ctrl_ra), m, fb, run_rate())
        # frozen H1 on main reconstruction
        seqs1 = to_seqs(y1, mask)
        t = P.t_h1(seqs1)
        pf["F"].append(P.perm_p(t, [P.t_h1(P.m0_h1(seqs1, prng)) for _ in range(Bf)]))
        # empirical marginal from all main-run tails (plug-in)
        cnt = np.bincount(y1[mask], minlength=K).astype(float)
        pi_hat = cnt / cnt.sum()
        seqsc = to_seqs(yc, mask)
        e1 = np.array([excess(s) for s in seqs1])
        ec = np.array([excess(s) for s in seqsc])
        r1 = np.array([P.t_h1([s]) for s in seqs1], dtype=float)
        rc_ = np.array([P.t_h1([s]) for s in seqsc], dtype=float)
        for f in FS:
            k = int(round(f * n))
            dat = []
            if k < n:
                dat.append(HMMData(y1[k:, None, :], mask[k:], pi_hat))
            if k > 0:
                dat.append(HMMData(np.stack([y1[:k], y2[:k]], axis=1), mask[:k], pi_hat))
            p, lr, th = lrt(dat)
            pr[f].append(p)
            if f == 0.5:
                est.append(th)
            if f > 0:
                pc[f].append(signflip_p(e1[:k] - ec[:k], Bc, nrng))
                pcraw[f].append(signflip_p(r1[:k] - rc_[:k], Bc, nrng))
    def rates(ps):
        out = {}
        for a in ALPHAS:
            pw = sum(p <= a for p in ps) / len(ps)
            out[f"{a}"] = [round(pw, 3), round(math.sqrt(max(pw * (1 - pw), 1.0 / len(ps)) / len(ps)), 3)]
        return out
    res = {**params, "R": R, "B_frozen": Bf, "B_signflip": Bc, "secs": round(time.time() - t0, 1),
           "frozen_H1": rates(pf["F"]),
           "replicate_LRT": {str(f): rates(pr[f]) for f in FS},
           "control_excess": {str(f): rates(pc[f]) for f in pc},
           "control_raw_t_h1": {str(f): rates(pcraw[f]) for f in pcraw}}
    e = np.array(est)
    res["est_f0.5_mean"] = {"rho_S": round(float(e[:, 0].mean()), 3), "rho_A": round(float(e[:, 1].mean()), 3),
                            "m": round(float(e[:, 2].mean()), 3)}
    return res


def grid(quick):
    jobs = []
    Rbig, Rsmall = (6, 10) if quick else (50, 80)      # budget-bound (45-min brief)
    for n, rs, ra, m in itertools.product((1975, 200), (0.0, 0.05, 0.1, 0.2), (0.0, 0.1, 0.2), (0.0, 0.15, 0.3)):
        jobs.append(({"n": n, "rho_S": rs, "rho_A": ra, "m": m, "length": "std", "kind": "core"},
                     Rbig if n == 1975 else Rsmall))
    for rs in (0.0, 0.05, 0.1):
        jobs.append(({"n": 1975, "rho_S": rs, "rho_A": 0.2, "m": 0.15, "length": "long", "kind": "length"}, Rbig))
    base = {"n": 1975, "m": 0.15, "length": "std", "kind": "misspec"}
    for extra in ({"rho_S": 0.0, "rho_A": 0.2, "hetero_conc": 2.0}, {"rho_S": 0.1, "rho_A": 0.2, "hetero_conc": 2.0},
                  {"rho_S": 0.0, "rho_A": 0.1, "first_bias": 0.5}, {"rho_S": 0.1, "rho_A": 0.1, "first_bias": 0.5},
                  {"rho_S": 0.0, "rho_A": 0.2, "kappa": 0.5}, {"rho_S": 0.0, "rho_A": 0.2, "kappa": 1.0},
                  {"rho_S": 0.0, "rho_A": 0.2, "ctrl_shift": 0.3}, {"rho_S": 0.0, "rho_A": 0.2, "ctrl_rho_A_mult": 0.5},
                  {"rho_S": 0.0, "rho_A": 0.2, "ctrl_rho_A_mult": 1.5}, {"rho_S": 0.1, "rho_A": 0.2, "ctrl_shift": 0.3}):
        jobs.append(({**base, **extra}, Rbig))
    jobs.sort(key=lambda j: -j[0]["n"])                              # big cells first for load balance
    return [(p, R, 99, 999, SEED + i) for i, (p, R) in enumerate(jobs)]   # frozen B = 99 (budget; frozen = 999)


def main(argv):
    quick = "--quick" in argv
    jobs = grid(quick)
    t0 = time.time()
    with mp.Pool(min(12, os.cpu_count() or 1)) as pool:
        cells = pool.map(cell, jobs, chunksize=1)
    out = {"study": "P3 source-versus-agent separability for H1 (EXPLORATORY, synthetic only, authority: generated)",
           "instrument": PREREG, "instrument_sha256": PREREG_SHA, "seed": SEED, "quick": quick,
           "wall_secs": round(time.time() - t0, 1),
           "assumptions": {"PI": PI.tolist(), "PI_REV_control_shift": PI_REV.tolist(), "lengths": LENGTHS,
                           "fs": FS, "alphas": ALPHAS, "s5_labels": S5_LABELS, "s5_batches": S5_BATCHES,
                           "n_means": "objects with >= 3-point timelines (upper bound: all S5 labels)",
                           "replicate_p": "chi-bar-square 0.5 chi2_0 + 0.5 chi2_1 (asymptotic; size checked by sim)",
                           "pi_plugin": "empirical tail marginal of main runs, held fixed in the HMM"},
           "rate_format": "[rejection rate, Monte-Carlo SE] per alpha",
           "cells": cells}
    path = os.path.join(HERE, "P3-SOURCE-AGENT-v1.quick.json" if quick else "P3-SOURCE-AGENT-v1.json")
    with open(path, "w", encoding="utf-8") as f:
        json.dump(out, f, indent=1)
    print(path, out["wall_secs"])


if __name__ == "__main__":
    main(sys.argv[1:])
