#!/usr/bin/env python3
"""H5 design study v1 (pre-registration item P1) -- EXPLORATORY, synthetic only, not a pre-registration amendment.

Question: the frozen H5 statistic (# EXACT implications a=>b, support >= 3, curveball Model 0; prereg_v1.py) has power
-> 0 at S5 scale for any violation rate eps > 0. Compare (a) keeping it, with (b) approximate-implication statistics under
the SAME curveball Model 0:
  (b-i)  conf_excl(eps0, s0): # ordered pairs a!=b with n_a >= s0 and violations v_ab = n_a - n_ab <= eps0 * n_a,
         consequents b with marginal prevalence p_b >= 1 - 2*eps0 EXCLUDED (near-ceiling guard).
         conf_naive(eps0, s0) is the same without the guard; it is computed only to SHOW the floor problem.
  (b-ii) loev(h0, s0, e0): # ordered pairs a!=b with n_a >= s0, E[v_ab] >= e0 (and > 0) and Loevinger
         H_ab = 1 - v_ab / E[v_ab] >= h0, E[v_ab] = n_a (n - n_b) / n (violations expected from the margins).
         H = 1 exact, H = 0 at independence. e0 = minimum expected violations: "the margins left room to see
         violations" (guards near-floor antecedents AND near-ceiling consequents at once). e0 = 0 is the unguarded form.
  minp(exact, X): joint permutation min-p of the frozen exact statistic and candidate X (one test, family stays 5).
Every exclusion / eligibility rule depends only on column sums, which the curveball preserves, so it is identical in
every null draw and each permutation test stays exact (up to the frozen sampler's own mixing).

Model 0: the curveball kernel of prereg_v1.m0_h5 (same pair choice, same uniform k-subset split, 5n steps from the
observed matrix), vectorised over B chains with numpy. It is the SAME Markov kernel, not draw-identical; the script
checks it against prereg_v1.m0_h5 (two-sample KS on three statistics) and checks the exact statistic against
prereg_v1.implications on every observed matrix and one null draw per replicate. prereg_v1.py is imported unchanged.

PRE-STATED BEFORE THE FULL RUN (design-stage rules, synthetic data only):
  Eligibility (size): rejection rate <= alpha + 2*MC-SE at alpha = 0.05 and alpha/6 in EVERY null cell.
  Selection score: min power at alpha/6 over {BASE, RARE, CEIL} x k = 1 x eps in {0.5, 1, 2 %}, n = 1975.
  Falsifier ("no approximate statistic is worth adopting"): F1 no variant is eligible, OR F2 no eligible variant
  reaches power >= 0.80 at alpha/6 in BASE, k = 1, eps = 2 %, n = 1975, OR F3 the selected variant's rejection rate
  under the no-implication association alternative (LATENT, delta = 0.15) is >= its (positive) selection score (it
  would then test dependence in general, not closure). [F3's "positive" clause added after the quick run, which
  showed the degenerate 0 >= 0 case; the e0 guard of (b-ii) was also added after the quick run -- both disclosed.]
  python3 -B -I h5_design_v1.py [--quick]          (writes H5-DESIGN-v1[.quick].json next to this script)
"""
import os
os.environ.setdefault("OMP_NUM_THREADS", "1")
os.environ.setdefault("OPENBLAS_NUM_THREADS", "1")
os.environ.setdefault("MKL_NUM_THREADS", "1")
import hashlib            # noqa: E402
import importlib.util     # noqa: E402
import itertools          # noqa: E402
import json               # noqa: E402
import math               # noqa: E402
import multiprocessing as mp  # noqa: E402
import random             # noqa: E402
import re                 # noqa: E402
import sys                # noqa: E402
import time               # noqa: E402

import numpy as np        # noqa: E402

HERE = os.path.dirname(os.path.abspath(__file__))
PREREG = ("/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/"
          "chronological-read/research/prereg_v1.py")
_spec = importlib.util.spec_from_file_location("prereg_v1", PREREG)
P = importlib.util.module_from_spec(_spec)
_spec.loader.exec_module(P)

SEED = 20261010
D = 10
DIMS = list(range(D))
ALPHAS = (0.05, 0.01, 0.05 / 6)          # unadjusted; Holm worst case m = 5; Holm worst case m = 6
EPS0 = (0.01, 0.02, 0.05, 0.10)
S0 = (3, 10, 30)
H0 = (0.5, 0.7, 0.8, 0.9)
E0 = (0, 5, 10)
# prevalence profiles (assumptions). "near-ceiling" = prevalence >= 0.9 (the ledger's "floor" dimension, present in
# almost every label); "near-floor" = prevalence <= 0.05 (rare antecedent, small support).
PROFILES = {
    "BASE": ((0.95, 0.55, 0.5, 0.45, 0.4, 0.35, 0.3, 0.25, 0.2, 0.15), ((5, 2), (7, 3), (8, 4), (9, 1))),  # = sensitivity_v1
    "RARE": ((0.95, 0.55, 0.5, 0.45, 0.4, 0.35, 0.3, 0.05, 0.03, 0.02), ((7, 2), (8, 3), (9, 4), (6, 1))),
    "CEIL": ((0.95, 0.90, 0.5, 0.45, 0.4, 0.35, 0.3, 0.25, 0.2, 0.15), ((5, 0), (7, 1), (8, 0), (9, 1))),
}


# ------------------------------------------------------------------ data
def gen(n, profile, k, eps, rng, rasch=0.0, latent=0.0):
    p, plants = PROFILES[profile]
    p = np.array(p)
    if rasch:                                    # row heterogeneity; conditional on margins still uniform (Model 0 true)
        lg = np.log(p / (1 - p))[None, :] + rng.normal(0, rasch, (n, 1))
        pr = 1 / (1 + np.exp(-lg))
    elif latent:                                 # 2 latent classes: association WITHOUT implication (Model 0 false)
        z = rng.random((n, 1)) < 0.5
        shift = np.r_[0.0, np.full(D - 1, latent)]
        pr = np.clip(np.where(z, p + shift, p - shift), 0.01, 0.99)
    else:
        pr = np.broadcast_to(p, (n, D))
    X = rng.random((n, D)) < pr
    for a, b in plants[:k]:
        has = X[:, a].copy()
        viol = rng.random(n) < eps
        X[has & ~viol, b] = True
        X[has & viol, b] = False
    return X


def curveball_chains(X0, B, rng, steps=None):
    """B independent chains of the prereg_v1.m0_h5 kernel, each started from X0, 5n steps (frozen default)."""
    n = X0.shape[0]
    X = np.repeat(X0[None], B, 0)
    ar = np.arange(B)
    for _ in range(steps or 5 * n):
        i = rng.integers(0, n, B)
        j = rng.integers(0, n - 1, B)
        j += j >= i                               # uniform distinct pair
        ri, rj = X[ar, i], X[ar, j]
        com, diff = ri & rj, ri ^ rj
        k = (ri & ~rj).sum(1)                     # row i keeps its size
        keys = rng.random((B, D))
        keys[~diff] = 2.0
        thr = np.sort(keys, 1)[ar, np.maximum(k - 1, 0)]
        sel = diff & (keys <= thr[:, None]) & (k > 0)[:, None]   # uniform k-subset of the pool -> row i
        X[ar, i] = com | sel
        X[ar, j] = com | (diff & ~sel)
    return X


# ------------------------------------------------------------------ statistics (all from co-occurrence counts)
def stat_names():
    names = ["exact_s3"]
    names += [f"conf_naive_e{e}_s{s}" for e in EPS0 for s in S0]
    names += [f"conf_excl_e{e}_s{s}" for e in EPS0 for s in S0]
    names += [f"loev_h{h}_s{s}_e{e0}" for h in H0 for s in S0 for e0 in E0]
    return names


NAMES = stat_names()
CANDS = [x for x in NAMES if x.startswith(("conf_excl", "loev"))]


def stats(Xs, n):
    """Xs: (M, n, D) bool. Returns {name: (M,) int counts}."""
    M = Xs.shape[0]
    C = np.empty((M, D, D), np.int64)
    for c0 in range(0, M, 128):
        Xf = Xs[c0:c0 + 128].astype(np.float32)
        C[c0:c0 + 128] = np.rint(np.matmul(Xf.transpose(0, 2, 1), Xf)).astype(np.int64)
    na = np.diagonal(C, 0, 1, 2)[0]
    assert (np.diagonal(C, 0, 1, 2) == na).all(), "column sums not preserved"
    off = ~np.eye(D, dtype=bool)
    v = na[None, :, None] - C                     # v[m, a, b] = n_a - n_ab
    NA = np.broadcast_to(na[:, None], (D, D)).astype(float)
    NB = np.broadcast_to(na[None, :], (D, D)).astype(float)
    out = {"exact_s3": ((v == 0) & (off & (NA >= 3))).sum((1, 2))}
    for e in EPS0:
        thr = np.floor(e * NA + 1e-9)
        keep = NB / n < 1 - 2 * e
        for s in S0:
            elig = off & (NA >= s)
            q = v <= thr
            out[f"conf_naive_e{e}_s{s}"] = (q & elig).sum((1, 2))
            out[f"conf_excl_e{e}_s{s}"] = (q & (elig & keep)).sum((1, 2))
    E = NA * (n - NB) / n
    for h in H0:
        thr = (1 - h) * E + 1e-9
        for s in S0:
            for e0 in E0:
                elig = off & (NA >= s) & (NB < n) & (E >= max(e0, 1e-9))
                out[f"loev_h{h}_s{s}_e{e0}"] = ((v <= thr) & elig).sum((1, 2))
    return out


def tail_p(t):
    """p_j = #{t >= t_j} / M for every j (obs included): the permutation p of each matrix against all M."""
    st = np.sort(t)
    return (len(t) - np.searchsorted(st, t, "left")) / len(t)


def one_rep(cell, rep):
    rng = np.random.default_rng(np.random.SeedSequence([SEED, cell["id"], rep]))
    X0 = gen(cell["n"], cell["profile"], cell["k"], cell["eps"], rng, cell.get("rasch", 0.0), cell.get("latent", 0.0))
    Xn = curveball_chains(X0, cell["B"], rng)
    S = stats(np.concatenate([X0[None], Xn]), cell["n"])
    # frozen cross-check: exact statistic == len(prereg_v1.implications) on the observed matrix and one null draw
    mism = 0
    for idx, M in ((0, X0), (1, Xn[0])):
        rows = [set(np.flatnonzero(r).tolist()) for r in M]
        mism += len(P.implications(rows, DIMS)) != int(S["exact_s3"][idx])
    res = {"rep": rep, "T": {}, "p": {}, "null_mean": {}, "mism": mism}
    pe = tail_p(S["exact_s3"])
    for name, t in S.items():
        res["T"][name] = int(t[0])
        res["p"][name] = float(P.perm_p(t[0], t[1:]))      # frozen p formula (1 + #{T* >= T}) / (B + 1)
        res["null_mean"][name] = float(t[1:].mean())
        if name in CANDS:
            m = np.minimum(pe, tail_p(t))
            res["p"]["minp_exact+" + name] = float((m <= m[0]).sum() / len(m))
    res["ceil_pairs_naive_e0.05_s3"] = int(S["conf_naive_e0.05_s3"][0] - S["conf_excl_e0.05_s3"][0])
    res["ceil_pairs_naive_e0.1_s3"] = int(S["conf_naive_e0.1_s3"][0] - S["conf_excl_e0.1_s3"][0])
    return res


def job(args):
    cell, reps = args
    return cell["id"], [one_rep(cell, r) for r in reps]


# ------------------------------------------------------------------ grid
def grid(quick):
    cells = []

    def add(kind, n, profile, k, eps, R, B, **kw):
        cells.append({"id": len(cells), "kind": kind, "n": n, "profile": profile, "k": k, "eps": eps, "R": R, "B": B, **kw})
    if quick:
        Rs, Bs, Rp, Bp = 40, 199, 16, 99
        epss, ks = (0.0, 0.01, 0.05), (1, 4)
    else:
        Rs, Bs, Rp, Bp = 500, 999, 100, 499
        epss, ks = (0.0, 0.005, 0.01, 0.02, 0.05), (1, 2, 4)
    for prof in PROFILES:
        add("size", 1975, prof, 0, 0.0, Rs, Bs)
    add("size", 1975, "BASE", 0, 0.0, max(Rs * 3 // 5, 16), Bs, rasch=1.0)
    for prof, k, eps in itertools.product(PROFILES, ks, epss):
        add("power", 1975, prof, k, eps, Rp, Bp)
    for n in ((500,) if quick else (500, 5000)):
        for eps in ((0.01,) if quick else (0.0, 0.005, 0.02, 0.05)):
            add("ntrend", n, "BASE", 1, eps, Rp, Bp)
    for dl in ((0.15,) if quick else (0.05, 0.15)):
        add("specificity", 1975, "BASE", 0, 0.0, Rp, Bp, latent=dl)
    return cells


# ------------------------------------------------------------------ checks and aggregation
def ks2(a, b):
    a, b = np.sort(a), np.sort(b)
    xs = np.concatenate([a, b])
    d = np.abs(np.searchsorted(a, xs, "right") / len(a) - np.searchsorted(b, xs, "right") / len(b)).max()
    ne = len(a) * len(b) / (len(a) + len(b))
    lam = (math.sqrt(ne) + 0.12 + 0.11 / math.sqrt(ne)) * d
    p = 2 * sum((-1) ** (j - 1) * math.exp(-2 * j * j * lam * lam) for j in range(1, 101))
    return float(d), (1.0 if d == 0 else float(min(1.0, max(0.0, p))))     # asymptotic; conservative for discrete statistics


def kernel_check(quick):
    rng = np.random.default_rng(np.random.SeedSequence([SEED, 999999]))
    X0 = gen(1975, "BASE", 1, 0.02, rng)
    nf = 40 if quick else 300
    prng = random.Random(SEED)
    rows = [set(np.flatnonzero(r).tolist()) for r in X0]
    froz = []
    for _ in range(nf):
        R = P.m0_h5(rows, prng)
        M = np.zeros((1975, D), bool)
        for i, r in enumerate(R):
            M[i, list(r)] = True
        froz.append(M)
    Sf = stats(np.array(froz), 1975)
    Sv = stats(curveball_chains(X0, 999 if not quick else 199, rng), 1975)
    out = {"frozen_draws": nf, "vectorised_draws": int(len(Sv["exact_s3"]))}
    for name in ("conf_naive_e0.05_s3", "conf_excl_e0.02_s3", "loev_h0.5_s3_e0"):
        d, p = ks2(Sf[name], Sv[name])
        out[name] = {"mean_frozen": float(Sf[name].mean()), "mean_vec": float(Sv[name].mean()),
                     "sd_frozen": float(Sf[name].std()), "sd_vec": float(Sv[name].std()), "ks_D": d, "ks_p": p}
    return out


def agg(cell, reps):
    R = len(reps)
    o = {k: v for k, v in cell.items()}
    o["R"] = R
    o["stats"] = {}
    for name in reps[0]["p"]:
        ps = np.array([r["p"][name] for r in reps])
        s = {}
        for a in ALPHAS:
            pw = float((ps <= a + 1e-12).mean())
            s[f"rej@{a:.5g}"] = round(pw, 4)
            s[f"se@{a:.5g}"] = round(math.sqrt(pw * (1 - pw) / R), 4) if 0 < pw < 1 else round(3 / R, 4)
        if name in reps[0]["T"]:
            s["mean_T_obs"] = round(float(np.mean([r["T"][name] for r in reps])), 3)
            s["mean_T_null"] = round(float(np.mean([r["null_mean"][name] for r in reps])), 3)
        o["stats"][name] = s
    o["se_note"] = "se = sqrt(pw(1-pw)/R); at pw in {0,1} the rule-of-three bound 3/R is given instead"
    o["ceil_pairs_naive_e0.05_s3_mean"] = round(float(np.mean([r["ceil_pairs_naive_e0.05_s3"] for r in reps])), 3)
    o["ceil_pairs_naive_e0.1_s3_mean"] = round(float(np.mean([r["ceil_pairs_naive_e0.1_s3"] for r in reps])), 3)
    o["exact_crosscheck_mismatches"] = int(sum(r["mism"] for r in reps))
    return o


def select(cells):
    nulls = [c for c in cells if c["kind"] == "size"]
    a6 = f"rej@{ALPHAS[2]:.5g}"
    sc = [c for c in cells if c["kind"] == "power" and c["k"] == 1 and c["eps"] in (0.005, 0.01, 0.02)]
    base2 = [c for c in cells if c["kind"] == "power" and c["profile"] == "BASE" and c["k"] == 1 and c["eps"] == 0.02]
    spec = [c for c in cells if c["kind"] == "specificity" and c.get("latent") == 0.15]
    table = []
    for name in CANDS + ["exact_s3"] + ["minp_exact+" + x for x in CANDS]:
        elig = all(c["stats"][name][f"rej@{a:.5g}"] <= a + 2 * max(c["stats"][name][f"se@{a:.5g}"], math.sqrt(a * (1 - a) / c["R"]))
                   for c in nulls for a in (0.05, ALPHAS[2]))
        score = min((c["stats"][name][a6] for c in sc), default=None)
        table.append({"stat": name, "eligible": elig, "score_min_power@a/6": score,
                      "BASE_k1_eps2%@a/6": base2[0]["stats"][name][a6] if base2 else None,
                      "LATENT0.15@a/6": spec[0]["stats"][name][a6] if spec else None})
    best = {}
    for fam in ("conf_excl", "loev", "minp_exact+conf_excl", "minp_exact+loev"):
        cand = [t for t in table if t["stat"].startswith(fam) and t["eligible"] and t["score_min_power@a/6"] is not None]
        cand.sort(key=lambda t: (-t["score_min_power@a/6"], -int(re.search(r"_s(\d+)", t["stat"]).group(1)),
                                 -int((re.search(r"_e(\d+)$", t["stat"]) or re.search("()", "")).group(1) or 0)))
        best[fam] = cand[:3]
    elig = [t for t in table if t["eligible"] and t["stat"] != "exact_s3" and not t["stat"].startswith("minp")]
    top = max(elig, key=lambda t: t["score_min_power@a/6"] or 0, default=None)
    fals = {"F1_no_eligible_variant": not elig,
            "F2_no_eligible_variant_power>=0.80_BASE_k1_eps2%": not any((t["BASE_k1_eps2%@a/6"] or 0) >= 0.8 for t in elig),
            "F3_selected_variant_rejects_association_as_often_as_score":
                None if top is None or top["LATENT0.15@a/6"] is None else
                (top["score_min_power@a/6"] > 0 and top["LATENT0.15@a/6"] >= top["score_min_power@a/6"]),
            "selected": top}
    fals["falsified"] = bool(fals["F1_no_eligible_variant"] or fals["F2_no_eligible_variant_power>=0.80_BASE_k1_eps2%"]
                             or fals["F3_selected_variant_rejects_association_as_often_as_score"])
    return table, best, fals


def h2_power(m, pi, alpha):          # exact one-sided sign test; an APPROXIMATION of the frozen Monte-Carlo H2 test
    tail0 = lambda c: sum(math.comb(m, x) for x in range(c, m + 1)) / 2 ** m
    c = next(c for c in range(m + 2) if c > m or tail0(c) <= alpha)
    return sum(math.comb(m, x) * pi ** x * (1 - pi) ** (m - x) for x in range(c, m + 1)) if c <= m else 0.0


def main(argv):
    quick = "--quick" in argv
    t0 = time.time()
    with open(PREREG, "rb") as f:
        prereg_sha = hashlib.sha256(f.read()).hexdigest()
    kc = kernel_check(quick)
    cells = grid(quick)
    jobs = []
    for c in cells:
        step = max(1, c["R"] // 10) if c["n"] <= 1975 else 5
        for r0 in range(0, c["R"], step):
            jobs.append((c, list(range(r0, min(c["R"], r0 + step)))))
    jobs.sort(key=lambda j: -len(j[1]) * j[0]["n"] * j[0]["B"])
    reps = {c["id"]: [] for c in cells}
    ctx = mp.get_context("fork")
    with ctx.Pool(min(12, os.cpu_count() or 1)) as pool:
        for cid, rs in pool.imap_unordered(job, jobs):
            reps[cid].extend(rs)
    out_cells = [agg(c, sorted(reps[c["id"]], key=lambda r: r["rep"])) for c in cells]
    table, best, fals = select(out_cells)
    holm = {"m5_thresholds": [round(0.05 / (5 - i), 5) for i in range(5)],
            "m6_thresholds": [round(0.05 / (6 - i), 5) for i in range(6)],
            "H2_sign_test_power_approx": [{"m": m, "pi": pi, "a/5": round(h2_power(m, pi, 0.01), 3),
                                           "a/6": round(h2_power(m, pi, 0.05 / 6), 3)}
                                          for m in (30, 100) for pi in (0.6, 0.7)]}
    out = {"status": "EXPLORATORY - authority: generated - synthetic only - not a pre-registration amendment",
           "instrument": PREREG, "instrument_sha256": prereg_sha, "seed": SEED, "quick": quick,
           "D": D, "profiles": PROFILES, "EPS0": EPS0, "S0": S0, "H0": H0, "alphas": ALPHAS,
           "model0": "vectorised prereg_v1.m0_h5 kernel (5n steps per chain from the observed matrix)",
           "kernel_check_vs_frozen_m0_h5": kc, "cells": out_cells, "selection_table": table,
           "best_per_family": best, "falsifier": fals, "holm": holm,
           "total_exact_crosscheck_mismatches": int(sum(c["exact_crosscheck_mismatches"] for c in out_cells))}
    path = os.path.join(HERE, "H5-DESIGN-v1.quick.json" if quick else "H5-DESIGN-v1.json")
    with open(path, "w", encoding="utf-8") as f:
        json.dump(out, f, indent=1, sort_keys=False)
    print(path, round(time.time() - t0, 1), "s; mismatches", out["total_exact_crosscheck_mismatches"])


if __name__ == "__main__":
    main(sys.argv[1:])
