#!/usr/bin/env python3
"""Family-size cost study (Holm first step alpha/k, k = 3..7) for H1, H2, H4 of the FROZEN `prereg_v1.py`.
EXPLORATORY · authority: generated · synthetic only · not a pre-registration amendment.

Imports prereg_v1.py UNCHANGED via importlib (sha256 asserted at start and end) and SENSITIVITY-v1's generators
(sensitivity_v1.py, which itself loads the same prereg_v1.py) unchanged. Reads no corpus byte and no S4/S5 datum.

  H2  exact power of the frozen Monte-Carlo sign test (B = 999), same computation as P2-TESTABILITY-v1 Part A
      (T ~ Bin(m, pi); K = #{T* >= T} ~ Bin(B, q(T)); reject iff (1+K)/(B+1) <= a); m_min for power >= 0.8;
      spot validation by direct simulation with P.t_h2 / P.m0_h2 / P.perm_p.
  H1  frozen t_h1 / m0_h1 / perm_p on sensitivity_v1.gen_h1 populations (stickiness rho), B = 999.
  H4  frozen t_h4 / m0_h4 / perm_p on sensitivity_v1.gen_h4 populations (order effect delta, resolution s), B = 999.
      For H1/H4 every replicate yields one K, decided at all levels at once (paired comparison across levels).
      Permutation draws stop once K exceeds kmax(alpha/3): the decision at every level >= alpha/3 strictness is then
      fixed, so the reported rejections equal those of the full B = 999 test on the same draws.
  Baseline reproduction: SENSITIVITY-v1 cells re-run with sensitivity_v1.cell and the original job seeds (B = 199).

  python3 -B -I family_size_cost_v1.py [--quick]     (writes FAMILY-SIZE-COST-v1[.quick].json next to this script)
"""
import functools
import hashlib
import importlib.util
import json
import math
import multiprocessing as mp
import os
import random
import sys
import time

HERE = os.path.dirname(os.path.abspath(__file__))
RES = "/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read/research"
PREREG = os.path.join(RES, "prereg_v1.py")
SENS = os.path.join(RES, "sensitivity_v1.py")
PREREG_SHA = "eb6291abfe0653ea0a5dcaee8c0dcaf04ab6d47ecf40b3cb960dda103ac1a1f5"


def sha(path):
    with open(path, "rb") as f:
        return hashlib.sha256(f.read()).hexdigest()


if sha(PREREG) != PREREG_SHA:
    sys.exit("prereg_v1.py sha mismatch at start")
_spec = importlib.util.spec_from_file_location("sensitivity_v1", SENS)
S = importlib.util.module_from_spec(_spec)
_spec.loader.exec_module(S)            # loads prereg_v1.py (same path, unchanged) as S.P
P = S.P
assert os.path.samefile(P.__spec__.origin, PREREG)

SEED = 20261012
B = 999                                 # frozen default of P.run
ALPHA = 0.05                            # ASSUMED (not fixed by prereg_v1.py or any frozen document)
KS = (3, 4, 5, 6, 7)
LEVELS = {f"a/{k}": ALPHA / k for k in KS}


def kmax(a, b=B):
    """perm_p = (1+K)/(b+1) <= a  <=>  K <= kmax."""
    return math.floor(a * (b + 1) - 1 + 1e-9)


KM = {lv: kmax(a) for lv, a in LEVELS.items()}
KSTOP = max(KM.values())


def se(p, n):
    return round(math.sqrt(max(p * (1 - p), 1.0 / n) / n), 4)


# ============================================================== H2 (exact, as P2-TESTABILITY-v1 Part A)
def binom_pmf(n, k, p):
    if p <= 0:
        return 1.0 if k == 0 else 0.0
    if p >= 1:
        return 1.0 if k == n else 0.0
    return math.exp(math.lgamma(n + 1) - math.lgamma(k + 1) - math.lgamma(n - k + 1) + k * math.log(p) + (n - k) * math.log1p(-p))


@functools.lru_cache(maxsize=None)
def tails(m):
    out, acc = [0.0] * (m + 2), 0
    for t in range(m, -1, -1):
        acc += math.comb(m, t)
        out[t] = acc / 2 ** m
    return out


@functools.lru_cache(maxsize=None)
def kcdf(m):
    """kcdf(m)[t][lv] = P(Bin(B, q(t)) <= KM[lv])."""
    res = []
    for t in range(m + 1):
        q, acc, cum = tails(m)[t], 0.0, []
        for k in range(KSTOP + 1):
            acc += binom_pmf(B, k, q)
            cum.append(acc)
        res.append({lv: (cum[km] if km >= 0 else 0.0) for lv, km in KM.items()})
    return res


def h2_power(m, pi, lv):
    rows = kcdf(m)
    return sum(binom_pmf(m, t, pi) * rows[t][lv] for t in range(m + 1))


def h2_part(quick):
    mmax = 120 if quick else 520
    ms = range(1, mmax + 1)
    mins = {}
    for pi in (0.6, 0.7, 0.8):
        for lv in LEVELS:
            row = {m: h2_power(m, pi, lv) for m in ms}
            first = next((m for m in ms if row[m] >= 0.8), None)
            stable = next((m for m in ms if all(row[x] >= 0.8 for x in ms if x >= m)), None)
            mins[f"pi={pi}|{lv}"] = {"m_first": first, "m_stable": stable}
    power = {f"pi={pi}|{lv}": {m: round(h2_power(m, pi, lv), 4) for m in (30, 66, 100, 262)}
             for pi in (0.5, 0.6, 0.7, 0.8) for lv in LEVELS}
    floor = {lv: next(m for m in range(1, 60) if kcdf(m)[m][lv] >= 0.5) for lv in LEVELS}
    return {"m_min_power_0.8": mins, "power_exact": power, "m_floor_any_rejection_possible": floor}


def h2_validate(args):
    m, pi, R, seed = args
    rng = random.Random(seed)
    rej = {lv: 0 for lv in LEVELS}
    for _ in range(R):
        orient = [rng.random() < pi for _ in range(m)]
        t = P.t_h2(orient)
        p = P.perm_p(t, [P.t_h2(P.m0_h2(orient, rng)) for _ in range(B)])
        for lv, a in LEVELS.items():
            rej[lv] += p <= a
    return {"m": m, "pi": pi, "R": R,
            **{lv: {"sim": round(rej[lv] / R, 4), "mc_se": se(rej[lv] / R, R), "exact": round(h2_power(m, pi, lv), 4)}
               for lv in LEVELS}}


# ============================================================== H1 / H4 (frozen statistic and null, B = 999)
def k_count(t, null_draw):
    """Exceedance count K = #{T* >= T} over B draws, stopping once K > KSTOP (decisions then fixed at all levels)."""
    k = 0
    for i in range(B):
        if null_draw() >= t:
            k += 1
            if k > KSTOP:
                return k, i + 1
    return k, B


def chunk(args):
    name, params, r, seed = args
    rng = random.Random(seed)
    ks, draws = [], 0
    for _ in range(r):
        if name == "H1":
            x = S.gen_h1(params["n"], params["rho"], rng)
            k, d = k_count(P.t_h1(x), lambda: P.t_h1(P.m0_h1(x, rng)))
        else:
            x = S.gen_h4(params["n"], params["delta"], params["res"], rng)
            k, d = k_count(P.t_h4(x), lambda: P.t_h4(P.m0_h4(x, rng)))
        ks.append(k)
        draws += d
    return name, tuple(sorted(params.items())), ks, draws


def summarize(name, params, ks):
    R = len(ks)
    out = {"test": name, **dict(params), "R": R, "B": B}
    for lv in LEVELS:
        pw = sum(k <= KM[lv] for k in ks) / R
        out[lv] = {"power": round(pw, 4), "mc_se": se(pw, R)}
    for lv in ("a/6", "a/7"):           # paired loss vs a/5 (nested rejection regions)
        d = sum(KM[lv] < k <= KM["a/5"] for k in ks) / R
        out[f"loss_a/5->{lv}"] = {"d": round(d, 4), "mc_se": round(math.sqrt(d * (1 - d) / R), 4) if d else se(0, R)}
    return out


def mde(cells, key, lv):
    """Smallest effect with power >= 0.8 by linear interpolation; SE by the delta method from the bracketing cells."""
    cs = sorted(cells, key=lambda c: c[key])
    for lo, hi in zip(cs, cs[1:]):
        p0, p1 = lo[lv]["power"], hi[lv]["power"]
        if p0 < 0.8 <= p1:
            x0, x1 = lo[key], hi[key]
            w = (0.8 - p0) / (p1 - p0)
            slope = (p1 - p0) / (x1 - x0)
            s = math.sqrt(((1 - w) * lo[lv]["mc_se"]) ** 2 + (w * hi[lv]["mc_se"]) ** 2) / slope
            return {"mde": round(x0 + w * (x1 - x0), 4), "approx_se": round(s, 4), "bracket": [x0, x1]}
    if cs and cs[0][lv]["power"] >= 0.8:
        return {"mde": f"<= {cs[0][key]}"}
    return {"mde": f"> {cs[-1][key]}"}


def grid(quick):
    R = 30 if quick else 100
    h1 = {200: (0.0, 0.05, 0.1, 0.125, 0.15, 0.2), 1975: (0.0, 0.01, 0.02, 0.03, 0.04, 0.05)}
    h4 = [(50, r, (0.0, 0.1, 0.15, 0.2, 0.25, 0.3)) for r in (0.1, 1.0, 5.0)]
    h4 += [(200, r, (0.0, 0.06, 0.09, 0.12, 0.15, 0.2)) for r in (0.1, 1.0, 5.0)]
    h4 += [(1000, 1.0, (0.0, 0.03, 0.045, 0.06, 0.075))]
    if quick:
        h1 = {200: (0.0, 0.1, 0.2), 1975: (0.0, 0.02, 0.04)}
        h4 = [(50, 1.0, (0.0, 0.15, 0.25)), (200, 1.0, (0.0, 0.09, 0.15))]
    cells = [("H1", {"n": n, "rho": rho}) for n, rhos in h1.items() for rho in rhos]
    cells += [("H4", {"n": n, "res": res, "delta": d}) for n, res, ds in h4 for d in ds]
    jobs, CH = [], 10
    for i, (name, params) in enumerate(cells):
        for j in range(R // CH):
            jobs.append((name, params, CH, SEED + 1000 * i + j))
    return jobs


def base_cell(job):
    return S.cell(job)


def baseline_jobs(quick):
    """SENSITIVITY-v1 cells re-run with the original seeds (job index into sensitivity_v1.grid(False))."""
    want = [("H1", 1975, 0.02), ("H1", 1975, 0.05), ("H1", 200, 0.1), ("H4", 50, 0.25)]
    if quick:
        want = [("H4", 50, 0.25)]
    out = []
    for job in S.grid(False):
        name, p = job[0], job[1]
        key = p.get("rho") if name == "H1" else p.get("delta")
        if (name, p["n"], key) in [(w[0], w[1], w[2]) for w in want] and not p.get("hetero"):
            out.append(job)
    return out


def main(argv):
    quick = "--quick" in argv
    t0 = time.time()
    h2 = h2_part(quick)
    val_pts = [(66, 0.7), (28, 0.8)] if not quick else [(28, 0.8)]
    jobs = grid(quick)
    bjobs = baseline_jobs(quick)
    with mp.Pool(min(12, os.cpu_count() or 1)) as pool:
        h2v = pool.map(h2_validate, [(m, pi, 300 if quick else 1500, SEED + 7 + i) for i, (m, pi) in enumerate(val_pts)])
        base = pool.map(base_cell, bjobs, chunksize=1)
        parts = pool.map(chunk, sorted(jobs, key=lambda j: -j[1]["n"]), chunksize=1)
    acc, draws = {}, 0
    for name, params, ks, d in parts:
        acc.setdefault((name, params), []).extend(ks)
        draws += d
    cells = [summarize(name, params, ks) for (name, params), ks in sorted(acc.items())]
    mdes = {}
    for name, key, groups in (("H1", "rho", ("n",)), ("H4", "delta", ("n", "res"))):
        gs = sorted({tuple(c[g] for g in groups) for c in cells if c["test"] == name})
        for g in gs:
            cs = [c for c in cells if c["test"] == name and tuple(c[x] for x in groups) == g]
            mdes[f"{name}|" + ",".join(f"{a}={b}" for a, b in zip(groups, g))] = {lv: mde(cs, key, lv) for lv in LEVELS}
    if sha(PREREG) != PREREG_SHA:
        sys.exit("prereg_v1.py sha mismatch at end")
    out = {"study": "FAMILY-SIZE-COST-v1", "status": "EXPLORATORY · authority: generated · synthetic only · not a pre-registration amendment",
           "instrument": {"prereg_v1.py": PREREG_SHA, "sensitivity_v1.py": sha(SENS)},
           "seed": SEED, "B": B, "alpha_assumed": ALPHA, "levels": LEVELS, "kmax": KM, "quick": quick,
           "H2": {**h2, "validation_direct_sim": h2v},
           "H1_H4_cells": cells, "min_detectable_effect_power_0.8": mdes,
           "baseline_reproduction_SENSITIVITY_v1": base,
           "permutation_draws_total": draws, "runtime_s": round(time.time() - t0, 1)}
    path = os.path.join(HERE, "FAMILY-SIZE-COST-v1.quick.json" if quick else "FAMILY-SIZE-COST-v1.json")
    with open(path, "w", encoding="utf-8") as f:
        json.dump(out, f, indent=1)
    print(path, out["runtime_s"])


if __name__ == "__main__":
    main(sys.argv[1:])
