#!/usr/bin/env python3
"""Pre-registered analysis instrument v2: the joint P1–P3 amendment of prereg_v1 (G-LOG-0118–0135).

DRAFT, NOT FROZEN. The human's freeze act (X-6, G-LOG-0134) is required before any S5 data is analysed with it.

prereg_v1.py is imported **unchanged** (sha256 checked at import). v2 reuses its frozen statistics, null models,
perm_p, holm and bh, and re-implements only the per-hypothesis data extraction (copied from prereg_v1.run, tested to
give identical statistics). Changes, all decided by the human:

  Separate random streams (G-LOG-0135 #7). Each analysis draws its nulls from its own deterministic stream
  random.Random("<seed>:<name>"); exploratory data cannot shift confirmatory draws. Consequence (FACT): p-values are
  not bit-identical to v1's single-stream sequence (H1, H3, H4, H5, H2); each test's null and p formula are unchanged,
  so each p stays individually valid.

  Confirmatory family {H1, H2, H4}, fixed (P2-7: G-LOG-0126, 0130, 0131). Holm over the fixed family at α = 0.05
  (G-LOG-0118). R3 (G-LOG-0128): an UNTESTABLE hypothesis enters Holm with p = 1 and reads OPEN; untestability is
  decided from that hypothesis's own data only (H2: < 5 dated relations, the frozen guard).
  H1  frozen statistic and null. D0 (G-LOG-0132): REJ licenses only "serial dependence present; source/agent
      unresolved"; non-rejection reads OPEN.
  H2  frozen sign test, confirmatory claim = forward share only (G-LOG-0131). Vocabulary (G-LOG-0133, 0135):
        REJ   p_holm ≤ α
        NR-P  not REJ and power ≥ 0.8 at π = 0.7 at the fixed level α/3 (exact power of the frozen Monte-Carlo
              test at the B used; = m ≥ 58 at B = 999). Reading: "no forward share as large as 0.7"
        NR-U  not REJ, power < 0.8 → OPEN
        UNT   < 5 dated relations → OPEN.  VAC is not used for H2 (G-LOG-0135 #2).
      v1 declares H2 PARTLY METHOD-CONSTRAINED; the licensed reading carries that caveat.
      Descriptive, NOT confirmatory (G-LOG-0135 #8): "acyclic yes/no" of the directed graph of ALL contradiction
      pairs (source → target) returned by the reconstruction, dated or not (scope stated by the drafter).
  H4  frozen statistic and null, one-sided in the order lexical < conceptual < formal < operational < governance.
  H1, H4: no minimum-data guard (as in v1). With no data, T = 0 and every null draw is 0, so p = 1 and the outcome
      is "NR" (OPEN), equivalent in reading to UNT.

  Exploratory family {H3, H5}: raw p-values plus BH at q = 0.05 (G-LOG-0135 #4); never a confirmatory claim.
      The BH family is fixed at {H3, H5}: a member without a p (UNTESTABLE / DATA-DEFECT / ERROR) enters with p = 1,
      as R3 does for the confirmatory family (L1 = B, G-LOG-0136). An exploratory error never aborts the run; it is
      reported as status ERROR.
  H3  frozen statistic and null + descriptive "acyclic yes/no" over internal edges, "vacuous" at 0 edges
      (G-LOG-0135 #3). Exact validity of the H3 null chain is unproven (G-LOG-0129 m2).
  H5  either-or claim, statistic (b-combine) = joint permutation min-p of exact (support ≥ 3) and loev(h₀ = 0.8,
      s₀ = 10, e₀ = 10), B draws of the frozen curveball m0_h5, over the 12 approved dimensions (G-LOG-0119–0124,
      0135 #5), rows = non-hub objects only (G-LOG-0135 #6: object field `hub` is False). A row whose `hub` is not a
      bool, or an absence key outside the list, makes H5 a DATA-DEFECT. A rejection never identifies which
      disjunct and is never evidence of a coherent theory.

Run: cd scripts/tests && PYTHONPATH=.:.. python3 -B ../../research/prereg_v2.py [B] [seed]
"""
import functools
import hashlib
import importlib.util
import itertools
import json
import math
import os
import random
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
PREREG_V1 = os.path.join(HERE, "prereg_v1.py")
PREREG_V1_SHA = "eb6291abfe0653ea0a5dcaee8c0dcaf04ab6d47ecf40b3cb960dda103ac1a1f5"

with open(PREREG_V1, "rb") as _f:
    if hashlib.sha256(_f.read()).hexdigest() != PREREG_V1_SHA:
        raise ImportError("prereg_v1.py sha256 mismatch: the frozen instrument changed")
_spec = importlib.util.spec_from_file_location("prereg_v1", PREREG_V1)
V1 = importlib.util.module_from_spec(_spec)
_spec.loader.exec_module(V1)

ALPHA = 0.05                                  # X-1, G-LOG-0118
CONFIRMATORY = ("H1", "H2", "H4")             # fixed family, R3 (G-LOG-0128); P2-7 (G-LOG-0126, 0130, 0131)
EXPLORATORY = ("H3", "H5")
BH_Q = 0.05                                   # G-LOG-0135 #4
H2_PI = 0.7                                   # P2-3, G-LOG-0133
H2_POWER = 0.8
H2_NRP_LEVEL = ALPHA / len(CONFIRMATORY)      # α/3, fixed in advance (G-LOG-0135 #1)
H5_H0, H5_S0, H5_E0 = 0.8, 10, 10             # G-LOG-0120, 0124, 0121
H5_DIMS = ("purpose_rationale", "informal_meaning", "formal_definition", "type_signature", "invariants",
           "dependencies", "assumptions", "semantics", "examples", "warnings", "experiments", "open_questions")

READING = {
    "H1": "serial dependence of change classes present beyond Model 0; source/agent unresolved (D0)",
    "H2": "dated contradictions run forward in A.10 time more often than chance (forward share > 1/2 beyond Model 0; "
          "at a forward share of about 0.6 roughly 40 % still run backward). PARTLY METHOD-CONSTRAINED: the contract "
          "orders contradicted_by by timeline predecessor, so this need not be a property of the domain",
    "H4": "birth kinds ordered in time in the order lexical < conceptual < formal < operational < governance beyond "
          "Model 0 (ties contribute 0 and are reported)",
}
READING_NRP_H2 = ("no forward share as large as 0.7 (power ≥ 0.8 at π = 0.7, level α/3; type-II error ≤ 0.2; "
                  "assumes independent orientations, as Model 0 does)")


# ------------------------------------------------------------------ confirmatory decision rules
def holm_fixed(ps, family=CONFIRMATORY):
    """R3: Holm over the FIXED family; a member without a p-value (UNTESTABLE) enters with p = 1."""
    full = {h: (ps[h] if ps.get(h) is not None else 1.0) for h in family}
    return V1.holm(full)


@functools.lru_cache(maxsize=None)
def _tails(m):
    out, acc = [0.0] * (m + 2), 0
    for t in range(m, -1, -1):
        acc += math.comb(m, t)
        out[t] = acc / 2 ** m
    return out


def _binom_pmf(n, k, p):
    if p <= 0:
        return 1.0 if k == 0 else 0.0
    if p >= 1:
        return 1.0 if k == n else 0.0
    return math.exp(math.lgamma(n + 1) - math.lgamma(k + 1) - math.lgamma(n - k + 1)
                    + k * math.log(p) + (n - k) * math.log1p(-p))


@functools.lru_cache(maxsize=None)
def h2_power(m, pi=H2_PI, level=H2_NRP_LEVEL, B=999):
    """Exact power of the frozen Monte-Carlo H2 test (B null draws, p = (1+K)/(B+1)) at forward share π.

    Same computation as family-size-cost-v1 (h2_power): reject iff K ≤ kmax, K ~ Bin(B, P(T* ≥ t)) given T = t.
    """
    kmax = math.floor(level * (B + 1) - 1 + 1e-9)
    if kmax < 0:
        return 0.0
    tails = _tails(m)
    power = 0.0
    for t in range(m + 1):
        q = tails[t]
        cdf = sum(_binom_pmf(B, k, q) for k in range(kmax + 1))
        power += _binom_pmf(m, t, pi) * cdf
    return power


def h2_outcome(h2, p_holm, alpha=ALPHA, B=999):
    """P2-3 vocabulary for H2 (G-LOG-0133). Power is computed for the B actually used by the test."""
    if "p" not in h2:
        return "UNT"
    if p_holm <= alpha:
        return "REJ"
    return "NR-P" if h2_power(h2["m"], H2_PI, H2_NRP_LEVEL, B) >= H2_POWER else "NR-U"


def outcome(h, res_h, p_holm, alpha=ALPHA, B=999):
    if h == "H2":
        return h2_outcome(res_h, p_holm, alpha, B)
    if "p" not in res_h:
        return "UNT"
    return "REJ" if p_holm <= alpha else "NR"


def licensed_reading(h, o):
    if o == "REJ":
        return READING[h]
    if h == "H2" and o == "NR-P":
        return READING_NRP_H2
    return None


VERDICT = {"REJ": "H0 REJECTED (the hypothesis's licensed reading applies)", "NR-P": "H0 NOT REJECTED, powered at π = 0.7",
           "NR-U": "OPEN (not rejected, underpowered)", "NR": "OPEN (not rejected)",
           "UNT": "OPEN (untestable; entered Holm with p = 1)", "DATA-DEFECT": "OPEN (data defect)"}


def bh_fixed(ps, family=EXPLORATORY, q=BH_Q):
    """L1 = B (G-LOG-0136): BH over the FIXED exploratory family; a member without a p enters with p = 1."""
    return sorted(V1.bh({h: (ps.get(h) if ps.get(h) is not None else 1.0) for h in family}, q))


# ------------------------------------------------------------------ exploratory H5 (b-combine)
def _counts(rows, dims):
    n = len(rows)
    na = {d: sum(1 for r in rows if d in r) for d in dims}
    v = {(a, b): sum(1 for r in rows if a in r and b not in r) for a, b in itertools.permutations(dims, 2)}
    return n, na, v


def t_loev(rows, dims, h0=H5_H0, s0=H5_S0, e0=H5_E0):
    """# ordered pairs a≠b with n_a ≥ s₀, n_b < n, E = n_a(n − n_b)/n ≥ e₀ and v_ab ≤ (1 − h₀)E (H5-DESIGN-v1 loev)."""
    n, na, v = _counts(rows, dims)
    if n == 0:
        return 0
    k = 0
    for a, b in itertools.permutations(dims, 2):
        E = na[a] * (n - na[b]) / n
        if na[a] >= s0 and na[b] < n and E >= max(e0, 1e-9) and v[(a, b)] <= (1 - h0) * E + 1e-9:
            k += 1
    return k


def _tail_p(ts):
    """p_j = #{t ≥ t_j} / M for every j, observed included (h5_design_v1.tail_p)."""
    M = len(ts)
    return [sum(1 for x in ts if x >= t) / M for t in ts]


def minp(te, tl):
    """Index 0 = observed. min-p over the same draws, observed included (h5_design_v1 l.177-186)."""
    pe, pl = _tail_p(te), _tail_p(tl)
    mins = [min(a, b) for a, b in zip(pe, pl)]
    return sum(1 for x in mins if x <= mins[0]) / len(mins)


def h5_combine(rows, dims, B, rng):
    """Joint permutation min-p of exact and loev over the same B curveball draws."""
    mats = [rows] + [V1.m0_h5(rows, rng) for _ in range(B)]
    te = [len(V1.implications(m, dims)) for m in mats]
    tl = [t_loev(m, dims) for m in mats]
    return {"T_exact": te[0], "T_loev": tl[0], "p_exact": V1.perm_p(te[0], te[1:]),
            "p_loev": V1.perm_p(tl[0], tl[1:]), "p": minp(te, tl)}


def stream(seed, name):
    """Deterministic, independent stream per analysis (G-LOG-0135 #7); str seeds are hashed with SHA-512 by random."""
    return random.Random(f"{seed}:{name}")


def h5_rows(objs, dims=H5_DIMS):
    """Non-hub rows only (G-LOG-0135 #6). Returns (rows, defect) where defect is None or a reason string."""
    if any(not isinstance(o.get("hub"), bool) for o in objs):
        return None, "hub field missing or not a bool"
    keep = [o for o in objs if o["hub"] is False]
    keys = {k for o in keep for k in (o.get("absences") or {})}
    if keys - set(dims):
        return None, f"{len(keys - set(dims))} absence key(s) outside the approved list"
    rows = [{k for k, a in (o.get("absences") or {}).items() if isinstance(a, dict) and a.get("resolution") == "FOUND"}
            for o in keep]
    return rows, None


def h5_exploratory(objs, B, seed, dims=H5_DIMS):
    rows, defect = h5_rows(objs, dims)
    if defect:
        return {"status": "DATA-DEFECT", "reason": defect}
    out = h5_combine(rows, list(dims), B, stream(seed, "H5"))
    out["n_rows_nonhub"], out["n_hub_excluded"], out["D"] = len(rows), len(objs) - len(rows), len(dims)
    return out


# ------------------------------------------------------------------ exploratory H3 (descriptive)
def acyclic(edges):
    """True iff the directed graph has no cycle (Kahn's algorithm; iterative, no recursion limit change)."""
    succ, indeg = {}, {}
    for a, b in set(edges):
        succ.setdefault(a, set()).add(b)
        indeg.setdefault(a, 0)
        indeg[b] = indeg.get(b, 0) + 1
    queue = [u for u, d in indeg.items() if d == 0]
    seen = 0
    while queue:
        u = queue.pop()
        seen += 1
        for w in succ.get(u, ()):
            indeg[w] -= 1
            if indeg[w] == 0:
                queue.append(w)
    return seen == len(indeg)


def h3_exploratory(objs, B, seed):
    edges = h3_edges(objs)
    rng = stream(seed, "H3")
    h3 = ({"status": "UNTESTABLE", "internal_edges": len(edges)} if len(edges) < 10 else
          {"T": V1.t_h3(edges), "p": V1.perm_p(V1.t_h3(edges), [V1.t_h3(V1.m0_h3(edges, rng)) for _ in range(B)])})
    h3.update({"acyclic": "vacuous (0 internal edges)" if not edges else acyclic(edges), "internal_edges": len(edges),
               "note": "exact validity of the H3 null chain is unproven"})
    return h3


# ------------------------------------------------------------------ extraction (copied from prereg_v1.run)
def h1_seqs(objs):
    return [[p.get("change_vs_previous") for p in o.get("timeline") or []] for o in objs
            if len(o.get("timeline") or []) >= 3]


def h3_edges(objs):
    labels = {o["working_label"] for o in objs}
    return sorted({(o["working_label"], e["target_label"]) for o in objs for e in o.get("dependency_edges") or []
                   if isinstance(e, dict) and e.get("target_label") in labels})


def h4_dated(objs, meta, C):
    dated, ties = [], 0
    for o in objs:
        d = {}
        for k, v in (o.get("births") or {}).items():
            ds = [C.file_position(s, meta) for s in V1.SID.findall(str(v))]
            ds = [x for x in ds if x != "UNDATED"]
            if ds:
                d[k] = min(ds)
        if len(d) >= 2:
            dated.append(d)
            ties += sum(1 for a, b in itertools.combinations(d.values(), 2) if a == b)
    return dated, ties


def h2_relations(objs, meta, C):
    """Returns (orient, all_pairs): orientations of dated relations (as v1) and every (source, target) pair."""
    orient, pairs = [], []
    for o in objs:
        for (s, tgt), _ in C.contradiction_precedence(o, meta).items():
            pairs.append((s, tgt))
            a, b = C.file_position(tgt, meta), C.file_position(s, meta)
            if "UNDATED" not in (a, b) and a != b:
                orient.append(a < b)
    return orient, pairs


# ------------------------------------------------------------------ run
def run(objs, meta, C, B=999, seed=20260927):
    raw = {}
    seqs = h1_seqs(objs)
    rng = stream(seed, "H1")
    t = V1.t_h1(seqs)
    raw["H1"] = {"T": t, "p": V1.perm_p(t, [V1.t_h1(V1.m0_h1(seqs, rng)) for _ in range(B)]), "n_objects": len(seqs)}

    orient, pairs = h2_relations(objs, meta, C)
    rng = stream(seed, "H2")
    raw["H2"] = ({"status": "UNTESTABLE", "dated_relations": len(orient)} if len(orient) < 5 else
                 {"T": V1.t_h2(orient), "m": len(orient),
                  "p": V1.perm_p(V1.t_h2(orient), [V1.t_h2(V1.m0_h2(orient, rng)) for _ in range(B)])})

    dated, ties = h4_dated(objs, meta, C)
    rng = stream(seed, "H4")
    t = V1.t_h4(dated)
    raw["H4"] = {"T": t, "p": V1.perm_p(t, [V1.t_h4(V1.m0_h4(dated, rng)) for _ in range(B)]),
                 "n_objects": len(dated), "tied_pairs": ties}

    ps = {h: raw[h].get("p") for h in CONFIRMATORY}
    adj = holm_fixed(ps)
    conf = {}
    for h in CONFIRMATORY:
        o = outcome(h, raw[h], adj[h], ALPHA, B)
        conf[h] = {**raw[h], "p_entered": ps[h] if ps[h] is not None else 1.0, "p_holm": adj[h],
                   "outcome": o, "verdict": VERDICT[o], "licensed_reading": licensed_reading(h, o)}
    conf["H2"]["descriptive_acyclic_NOT_CONFIRMATORY"] = (
        "vacuous (no contradiction relations)" if not pairs else acyclic(pairs))

    try:
        h3 = h3_exploratory(objs, B, seed)
    except Exception as exc:            # an exploratory failure never aborts the confirmatory result (review L3)
        h3 = {"status": "ERROR", "error": type(exc).__name__}
    try:
        h5 = h5_exploratory(objs, B, seed)
    except Exception as exc:            # an exploratory failure never aborts the confirmatory result (review L3)
        h5 = {"status": "ERROR", "error": type(exc).__name__}
    expl = {"H3": h3, "H5": h5}
    expl["BH_q0.05_selected"] = bh_fixed({h: expl[h].get("p") for h in EXPLORATORY})
    return {"instrument": "prereg_v2 (DRAFT, not frozen)", "B": B, "seed": seed, "alpha": ALPHA,
            "confirmatory_family": list(CONFIRMATORY), "confirmatory": conf,
            "rng_note": "separate deterministic streams per analysis; p-values not bit-identical to v1's sequence",
            "exploratory_note": "raw p + BH at q = 0.05; exploratory only; never a confirmatory claim; never "
                                "evidence of a coherent theory",
            "exploratory": expl}


if __name__ == "__main__":
    TESTS = os.path.join(os.path.dirname(HERE), "scripts", "tests")
    sys.path[:0] = [TESTS, os.path.dirname(TESTS)]
    import test_p3b_s5_verify as T          # noqa: E402  (committed pilot objects; smoke test only, EXPLORATORY)
    import p3b_s5_r7_reconstruction as C    # noqa: E402
    B = int(sys.argv[1]) if len(sys.argv) > 1 else 999
    seed = int(sys.argv[2]) if len(sys.argv) > 2 else 20260927
    objs = [o for pb in ("PB02", "PB03", "PB04", "PB05") for o in T.nonhub_ctx(pb)["objs"]]
    print(json.dumps({"material": "20 committed rev3 S4 pilot objects — EXPLORATORY smoke test, not confirmatory",
                      **run(objs, C.c.files_meta(), C, B, seed)}, indent=1, default=str))
