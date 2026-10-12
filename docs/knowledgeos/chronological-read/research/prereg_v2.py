#!/usr/bin/env python3
"""Pre-registered analysis instrument v2: the joint P1–P3 amendment of prereg_v1 (G-LOG-0118–0134).

DRAFT, NOT FROZEN. The human's freeze act (X-6, G-LOG-0134) is required before any S5 data is analysed with it.

prereg_v1.py is imported **unchanged** (its sha256 is checked at import), so every frozen statistic, null model and
permutation p-value is computed by the frozen code with the frozen seed. v2 changes only what the human decided:

  Confirmatory family {H1, H2, H4}, fixed (P2-7: G-LOG-0126 H5, G-LOG-0130 H3 moved to exploratory; G-LOG-0131 H2 kept).
    Holm over the fixed family at α = 0.05 (X-1, G-LOG-0118). Rule R3 (P2-1, G-LOG-0128): an UNTESTABLE hypothesis
    enters Holm with p = 1 and reads OPEN.
  H1  frozen statistic and null. D0 (P3-1, G-LOG-0132): REJ licenses only "serial dependence present; source/agent
      unresolved"; non-rejection reads OPEN ("unresolved", never "agent artefact").
  H2  frozen sign test, reworded to the forward-share claim (P2-6, G-LOG-0131): "contradictions run forward in A.10
      time more often than chance". Outcome vocabulary (P2-3, G-LOG-0133), H2 only, π = 0.7:
        REJ   p_holm ≤ α
        NR-P  not REJ and power ≥ 0.8 at π = 0.7 at level α/3 (exact power of the frozen Monte-Carlo test at the B
              actually used; = m ≥ 58 at B = 999). Reading: "no forward share as large as 0.7" (type-II rate ≤ 0.2;
              assumes independent orientations, as Model 0 does)
        NR-U  not REJ, power < 0.8                       → OPEN
        UNT   < 5 dated relations (frozen guard)          → OPEN
      DERIVED (drafter): VAC is not assigned to H2 (package l.123 defines VAC for H3 only). PENDING-HUMAN.
      PENDING-HUMAN: NR-P is evaluated at α/3 (conservative: H2's applying level is never below α/3; at the realized
      step the minimum m would be 52 at α/2 or 42 at α).
      v1 declares H2 PARTLY METHOD-CONSTRAINED (the contract orders contradicted_by by timeline predecessor); the
      licensed reading carries that caveat. PENDING-HUMAN: whether H2's "acyclic" half (moved out of the claim,
      G-LOG-0131) is reported descriptively; v2 does not report it.
  H4  frozen statistic and null, one-sided in the pre-registered order lexical < conceptual < formal < operational
      < governance; non-rejection reads OPEN.

  Exploratory family {H3, H5} (never confirmatory). PENDING-HUMAN: "BH or descriptive" was decided, not the q;
  v2 reports raw p-values and a BH selection at q = 0.05 as a provisional default.
  H3  frozen p (reported; exact validity of its chain is unproven, G-LOG-0129 m2) + descriptive "acyclic yes/no"
      over the internal edges ("vacuous" at 0 edges). PENDING-HUMAN: P2-5.
  H5  frozen exact count (v1) plus the decided exploratory specification (G-LOG-0119–0124): either-or claim,
      statistic (b-combine) = joint permutation min-p of exact (support ≥ 3) and loev(h₀ = 0.8, s₀ = 10, e₀ = 10),
      B = 999, Model 0 = the frozen curveball m0_h5, over an explicit dimension list.
      PENDING-HUMAN: D and the exact dimension list (12-name list VERIFIED by review, approval pending); rows = all
      objects, as in v1 (the s5-plan claim scope is non-hub; review of protocol v0, point 8). A rejection never
      identifies which disjunct, and is never evidence of a coherent theory. An absence key outside the list makes
      the b-combine result a DATA-DEFECT; that verdict does not alter the confirmatory computation.

  Frozen RNG coupling (FACT, disclosed): prereg_v1.run draws every null from ONE random stream in the order H1, H3,
  H4, H5, H2, so the H3 and H5 data (exploratory) change which draws H2's null receives. Each p-value stays
  individually valid; the exact confirmatory p for H2 is nevertheless a function of exploratory data. v2 keeps the
  frozen procedure. PENDING-HUMAN: accept this coupling, or decide separate streams (a change to the frozen
  procedure).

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
BH_Q = 0.05
H2_PI = 0.7                                   # P2-3, G-LOG-0133
H2_POWER = 0.8
H2_NRP_LEVEL = ALPHA / len(CONFIRMATORY)      # PENDING-HUMAN: α/3 vs realized Holm step
H5_H0, H5_S0, H5_E0 = 0.8, 10, 10             # G-LOG-0120, 0124, 0121
H5_DIMS = ("purpose_rationale", "informal_meaning", "formal_definition", "type_signature", "invariants",
           "dependencies", "assumptions", "semantics", "examples", "warnings", "experiments", "open_questions")
H5_SEED_OFFSET = 5                            # the exploratory H5 stream never touches the confirmatory RNG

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


def h5_exploratory(objs, B, seed, dims=H5_DIMS):
    keys = {k for o in objs for k in (o.get("absences") or {})}
    extra = sorted(keys - set(dims))
    if extra:
        return {"status": "DATA-DEFECT", "absence_keys_outside_list": len(extra)}
    rows = [{k for k, a in (o.get("absences") or {}).items() if isinstance(a, dict) and a.get("resolution") == "FOUND"}
            for o in objs]
    out = h5_combine(rows, list(dims), B, random.Random(seed + H5_SEED_OFFSET))
    out["n_rows"], out["D"] = len(rows), len(dims)
    return out


# ------------------------------------------------------------------ exploratory H3 (descriptive)
def acyclic(edges):
    succ, nodes = {}, set()
    for a, b in edges:
        succ.setdefault(a, set()).add(b)
        nodes |= {a, b}
    state = {}

    def dfs(u):
        state[u] = 1
        for w in succ.get(u, ()):
            if state.get(w) == 1 or (w not in state and not dfs(w)):
                return False
        state[u] = 2
        return True

    sys.setrecursionlimit(max(1000, 10 * len(nodes) + 100))
    return all(dfs(u) for u in sorted(nodes) if u not in state)


# ------------------------------------------------------------------ run
def run(objs, meta, C, B=999, seed=20260927):
    """v1.run computes every frozen statistic and raw permutation p (same objects, B and seed); v2 applies the
    decided family, multiplicity rule and readings. v1's own p_holm (Holm over tested H1..H5) is discarded."""
    raw = V1.run(objs, meta, C, B, seed)["results"]
    for r in raw.values():
        r.pop("p_holm", None)
    if "p" in raw["H2"]:
        raw["H2"]["m"] = _h2_m(objs, meta, C)
    ps = {h: raw[h].get("p") for h in CONFIRMATORY}
    adj = holm_fixed(ps)
    conf = {}
    for h in CONFIRMATORY:
        o = outcome(h, raw[h], adj[h], ALPHA, B)
        conf[h] = {**raw[h], "p_entered": ps[h] if ps[h] is not None else 1.0, "p_holm": adj[h],
                   "outcome": o, "verdict": VERDICT[o], "licensed_reading": licensed_reading(h, o)}
    labels = {o["working_label"] for o in objs}
    edges = sorted({(o["working_label"], e["target_label"]) for o in objs for e in o.get("dependency_edges") or []
                    if isinstance(e, dict) and e.get("target_label") in labels})
    expl = {"H3": {**raw["H3"], "acyclic": ("vacuous (0 internal edges)" if not edges else acyclic(edges)),
                   "internal_edges": len(edges), "note": "exact validity of the H3 null chain is unproven"},
            "H5": {"v1_exact": raw["H5"], "b_combine": h5_exploratory(objs, B, seed)}}
    eps = {"H3": raw["H3"].get("p"), "H5": expl["H5"]["b_combine"].get("p")}
    tested = {h: p for h, p in eps.items() if p is not None}
    expl["BH_q0.05_selected"] = sorted(V1.bh(tested, BH_Q)) if tested else []
    return {"instrument": "prereg_v2 (DRAFT, not frozen)", "B": B, "seed": seed, "alpha": ALPHA,
            "confirmatory_family": list(CONFIRMATORY), "confirmatory": conf,
            "rng_note": "frozen v1 single RNG stream (H1, H3, H4, H5, H2): exploratory data change H2's null draws",
            "exploratory_note": "descriptive/BH (q = 0.05 provisional) only; never a confirmatory claim; never "
                                "evidence of a coherent theory",
            "exploratory": expl}


def _h2_m(objs, meta, C):
    """Number of dated relations, extracted exactly as prereg_v1.run does for H2."""
    m = 0
    for o in objs:
        for (s, tgt), _ in C.contradiction_precedence(o, meta).items():
            a, b = C.file_position(tgt, meta), C.file_position(s, meta)
            if "UNDATED" not in (a, b) and a != b:
                m += 1
    return m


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
