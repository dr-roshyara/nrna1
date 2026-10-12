"""Tests for prereg_v2 (DRAFT joint P1–P3 amendment). Synthetic objects only; no corpus, pilot or S5 data.

Run: python3 -B -m pytest -q docs/knowledgeos/chronological-read/research/test_prereg_v2.py
"""
import hashlib
import importlib.util
import os
import random

import pytest

HERE = os.path.dirname(os.path.abspath(__file__))
_spec = importlib.util.spec_from_file_location("prereg_v2", os.path.join(HERE, "prereg_v2.py"))
V2 = importlib.util.module_from_spec(_spec)
_spec.loader.exec_module(V2)
V1 = V2.V1


# ------------------------------------------------------------------ synthetic fixtures
class StubC:
    """Minimal stand-in for p3b_s5_r7_reconstruction: S-ids map to integer file positions."""

    @staticmethod
    def file_position(sid, meta):
        return meta.get(sid, "UNDATED")

    @staticmethod
    def contradiction_precedence(o, meta):
        return {(s, t): "ESTABLISHED" for s, t in o.get("_contra", [])}


def sid(i):
    return f"S{i:04d}"


def make_objs(n=30, n_contra=0, forward=1.0, seed=1, absence_keys=V2.H5_DIMS, edges=True):
    rng = random.Random(seed)
    meta = {sid(i): i for i in range(1, 400)}
    objs = []
    for i in range(n):
        tl = [{"change_vs_previous": "FIRST"}] + [{"change_vs_previous": rng.choice(["EXTENDS", "NARROWS", "CHANGES"])}
                                                  for _ in range(4)]
        births = {k: sid(rng.randrange(1, 300)) for k in ("lexical", "conceptual", "formal")}
        ab = {d: {"resolution": "FOUND" if rng.random() < 0.4 else "GENUINELY-UNDEFINED-AFTER-CENSUS"}
              for d in absence_keys if rng.random() < 0.7}
        deps = [{"target_label": f"L{(i + 1) % n}"}] if edges else []
        objs.append({"working_label": f"L{i}", "timeline": tl, "births": births, "absences": ab,
                     "dependency_edges": deps, "_contra": []})
    for j in range(n_contra):
        a, b = 10 + 2 * j, 11 + 2 * j
        s, t = (sid(b), sid(a)) if rng.random() < forward else (sid(a), sid(b))   # forward: target earlier than source
        objs[j % n]["_contra"].append((s, t))
    return objs, meta


# ------------------------------------------------------------------ integrity
def test_frozen_v1_hash_and_reuse():
    with open(os.path.join(HERE, "prereg_v1.py"), "rb") as f:
        assert hashlib.sha256(f.read()).hexdigest() == V2.PREREG_V1_SHA
    assert V2.V1.holm is V1.holm and V2.V1.m0_h5 is V1.m0_h5


def test_decided_constants():
    assert V2.ALPHA == 0.05
    assert V2.CONFIRMATORY == ("H1", "H2", "H4") and V2.EXPLORATORY == ("H3", "H5")
    assert (V2.H5_H0, V2.H5_S0, V2.H5_E0) == (0.8, 10, 10)
    assert V2.H2_PI == 0.7 and V2.H2_NRP_LEVEL == pytest.approx(0.05 / 3)
    assert len(V2.H5_DIMS) == 12 and len(set(V2.H5_DIMS)) == 12


# ------------------------------------------------------------------ R3
def test_r3_fixed_family_untestable_enters_with_p1():
    adj = V2.holm_fixed({"H1": 0.001, "H2": None, "H4": 0.02})
    assert set(adj) == {"H1", "H2", "H4"}
    assert adj["H1"] == pytest.approx(0.003)          # 3 × 0.001 (family stays 3, not 2)
    assert adj["H4"] == pytest.approx(0.04)           # 2 × 0.02
    assert adj["H2"] == 1.0


def test_r3_differs_from_r1():
    # R1 (Holm over tested only) would give H4 1 × 0.03 = 0.03 < 0.05 after H1; R3 keeps m = 3
    adj = V2.holm_fixed({"H1": 0.01, "H2": None, "H4": 0.03})
    assert adj["H1"] == pytest.approx(0.03) and adj["H4"] == pytest.approx(0.06)
    r1 = V1.holm({"H1": 0.01, "H4": 0.03})
    assert r1["H4"] == pytest.approx(0.03)


def test_exploratory_never_in_family():
    adj = V2.holm_fixed({"H1": 0.5, "H2": 0.5, "H4": 0.5, "H3": 0.0001, "H5": 0.0001})
    assert set(adj) == {"H1", "H2", "H4"}


# ------------------------------------------------------------------ H2 power and vocabulary
def test_h2_power_matches_family_size_study():
    # FAMILY-SIZE-COST-v1.json: power_exact pi=0.7|a/3 at m = 30 → 0.4452, m = 66 → 0.8547; m_first = m_stable = 58
    assert V2.h2_power(30) == pytest.approx(0.4452, abs=1e-4)
    assert V2.h2_power(66) == pytest.approx(0.8547, abs=1e-4)
    assert V2.h2_power(57) < 0.8 <= V2.h2_power(58)
    assert all(V2.h2_power(m) >= 0.8 for m in range(58, 140))


def test_h2_mmin_other_levels_match_study():
    assert next(m for m in range(1, 200) if V2.h2_power(m, 0.7, 0.05 / 5) >= 0.8) == 66
    assert next(m for m in range(1, 100) if V2.h2_power(m, 0.8, 0.05 / 3) >= 0.8) == 26


@pytest.mark.parametrize("res,p_holm,expected", [
    ({"status": "UNTESTABLE", "dated_relations": 4}, 1.0, "UNT"),
    ({"T": 50, "p": 0.001, "m": 60}, 0.003, "REJ"),
    ({"T": 30, "p": 0.4, "m": 58}, 0.8, "NR-P"),
    ({"T": 30, "p": 0.4, "m": 57}, 0.8, "NR-U"),
    ({"T": 3, "p": 0.6, "m": 5}, 1.0, "NR-U"),
])
def test_h2_outcome(res, p_holm, expected):
    assert V2.h2_outcome(res, p_holm) == expected


def test_h1_h4_nonrejection_reads_open():
    assert V2.outcome("H1", {"p": 0.3}, 0.9) == "NR"
    assert V2.VERDICT["NR"].startswith("OPEN")
    assert V2.outcome("H4", {"p": 0.001}, 0.003) == "REJ"
    assert "source/agent unresolved" in V2.READING["H1"]


# ------------------------------------------------------------------ exploratory H5
def brute_loev(rows, dims, h0, s0, e0):
    n = len(rows)
    k = 0
    for a in dims:
        for b in dims:
            if a == b:
                continue
            na = sum(a in r for r in rows)
            nb = sum(b in r for r in rows)
            v = sum(a in r and b not in r for r in rows)
            E = na * (n - nb) / n
            if na >= s0 and nb < n and E >= max(e0, 1e-9) and v <= (1 - h0) * E + 1e-9:
                k += 1
    return k


def test_loev_matches_definition():
    rng = random.Random(3)
    dims = list("abcdef")
    for _ in range(20):
        rows = [{d for d in dims if rng.random() < rng.choice([0.2, 0.5, 0.9])} for _ in range(rng.randrange(20, 80))]
        assert V2.t_loev(rows, dims) == brute_loev(rows, dims, 0.8, 10, 10)


def test_loev_detects_planted_implication():
    rng = random.Random(4)
    rows = []
    for _ in range(200):
        r = {d for d in "abcd" if rng.random() < 0.3}
        if "a" in r:
            r.add("b")
        rows.append(r)
    assert V2.t_loev(rows, list("abcd")) >= 1


def test_loev_matches_h5_design_study_if_available():
    np = pytest.importorskip("numpy")
    path = os.path.join(HERE, "pass-0d-prereg-amendment-studies", "h5-design-v1", "h5_design_v1.py")
    spec = importlib.util.spec_from_file_location("h5_design_v1", path)
    S = importlib.util.module_from_spec(spec)
    try:
        spec.loader.exec_module(S)
    except SystemExit:
        pytest.skip("study module refuses import")
    rng = random.Random(5)
    D = S.D if hasattr(S, "D") else 10
    for _ in range(5):
        X = np.array([[1 if rng.random() < 0.3 else 0 for _ in range(D)] for _ in range(120)], dtype=np.int8)
        rows = [set(np.flatnonzero(r).tolist()) for r in X]
        st = S.stats(X[None], 120)
        assert int(st["loev_h0.8_s10_e10"][0]) == V2.t_loev(rows, list(range(D)))


def test_h5_combine_valid_p_and_deterministic():
    objs, _ = make_objs(n=40)
    a = V2.h5_exploratory(objs, 49, 7)
    b = V2.h5_exploratory(objs, 49, 7)
    assert a == b
    assert 1 / 50 <= a["p"] <= 1.0 and a["D"] == 12 and a["n_rows"] == 40


def test_h5_unknown_key_is_data_defect():
    objs, _ = make_objs(n=10)
    objs[0]["absences"]["not_a_dimension"] = {"resolution": "FOUND"}
    assert V2.h5_exploratory(objs, 9, 1)["status"] == "DATA-DEFECT"


def test_listed_dimension_absent_from_data_is_inert():
    rows = [{"a"}, {"a", "b"}] * 15
    assert V2.t_loev(rows, ["a", "b"]) == V2.t_loev(rows, ["a", "b", "never_seen"])


# ------------------------------------------------------------------ H3 descriptive
def test_acyclic():
    assert V2.acyclic([("a", "b"), ("b", "c")])
    assert not V2.acyclic([("a", "b"), ("b", "c"), ("c", "a")])
    assert V2.acyclic([])


# ------------------------------------------------------------------ end to end
def test_run_reuses_frozen_raw_p_values():
    objs, meta = make_objs(n=30, n_contra=8, forward=0.9)
    v1 = V1.run(objs, meta, StubC, 99, 11)["results"]
    v2 = V2.run(objs, meta, StubC, 99, 11)
    for h in ("H1", "H2", "H4"):
        assert v2["confirmatory"][h].get("p") == v1[h].get("p")
        assert v2["confirmatory"][h].get("T") == v1[h].get("T")
    assert v2["exploratory"]["H3"].get("p") == v1["H3"].get("p")
    assert v2["confirmatory"]["H2"]["m"] == 8
    assert "p_holm" not in v2["exploratory"]["H3"]


def test_run_untestable_h2_still_in_family():
    objs, meta = make_objs(n=30, n_contra=3)
    out = V2.run(objs, meta, StubC, 49, 2)
    h2 = out["confirmatory"]["H2"]
    assert h2["outcome"] == "UNT" and h2["p_entered"] == 1.0 and h2["p_holm"] == 1.0
    assert out["confirmatory_family"] == ["H1", "H2", "H4"]


def test_run_data_defect_keeps_frozen_raw_p():
    """Guaranteed property: on the same (dirty) input, v2's raw confirmatory p equals frozen v1's. NOT guaranteed:
    equality with a clean input, because v1 draws all nulls from one RNG (disclosed coupling)."""
    objs, meta = make_objs(n=30, n_contra=12, forward=0.6)
    objs[1]["absences"]["unexpected"] = {"resolution": "FOUND"}
    v1 = V1.run(objs, meta, StubC, 99, 3)["results"]
    v2 = V2.run(objs, meta, StubC, 99, 3)
    assert v2["exploratory"]["H5"]["b_combine"]["status"] == "DATA-DEFECT"
    for h in ("H1", "H2", "H4"):
        assert v2["confirmatory"][h].get("p") == v1[h].get("p")
    assert "rng_note" in v2


def test_rng_coupling_is_real_and_disclosed():
    """Documents MAJOR-1 of the review: exploratory H5 data can change H2's raw p under the frozen single stream."""
    changed = 0
    for s in range(10):
        objs, meta = make_objs(n=30, n_contra=12, forward=0.6, seed=s)
        a = V1.run(objs, meta, StubC, 99, s)["results"]["H2"]["p"]
        objs[0]["absences"]["examples"] = {"resolution": "FOUND"} if "examples" not in objs[0]["absences"] or \
            objs[0]["absences"]["examples"]["resolution"] != "FOUND" else {"resolution": "ESCALATED"}
        b = V1.run(objs, meta, StubC, 99, s)["results"]["H2"]["p"]
        changed += a != b
    assert changed >= 1


def test_nrp_reading_emitted():
    assert V2.licensed_reading("H2", "NR-P").startswith("no forward share as large as 0.7")
    assert V2.licensed_reading("H1", "NR") is None
    assert "METHOD-CONSTRAINED" in V2.licensed_reading("H2", "REJ")
    assert "lexical < conceptual" in V2.READING["H4"]
    assert V2.VERDICT["REJ"].startswith("H0 REJECTED")


def test_h2_power_uses_actual_B():
    assert V2.h2_power(58, 0.7, 0.05 / 3, 999) >= 0.8
    assert V2.h2_power(58, 0.7, 0.05 / 3, 99) < 0.8
    assert V2.h2_outcome({"p": 0.4, "m": 58}, 0.8, B=999) == "NR-P"
    assert V2.h2_outcome({"p": 0.4, "m": 58}, 0.8, B=99) == "NR-U"


def test_run_h3_untestable_and_vacuous_acyclic():
    objs, meta = make_objs(n=20, n_contra=6, edges=False)
    out = V2.run(objs, meta, StubC, 49, 4)
    h3 = out["exploratory"]["H3"]
    assert h3["status"] == "UNTESTABLE" and h3["acyclic"].startswith("vacuous")
    assert "H3" not in out["confirmatory"]


def test_minp_matches_study_formula():
    np = pytest.importorskip("numpy")
    path = os.path.join(HERE, "pass-0d-prereg-amendment-studies", "h5-design-v1", "h5_design_v1.py")
    spec = importlib.util.spec_from_file_location("h5_design_v1", path)
    S = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(S)
    rng = random.Random(9)
    for _ in range(50):
        te = [rng.randrange(0, 4) for _ in range(40)]
        tl = [rng.randrange(0, 6) for _ in range(40)]
        pe, pl = S.tail_p(np.array(te)), S.tail_p(np.array(tl))
        m = np.minimum(pe, pl)
        assert V2.minp(te, tl) == pytest.approx(float((m <= m[0]).sum() / len(m)))
        assert V2._tail_p(te) == pytest.approx(list(pe))


def test_h5_combine_null_size():
    """SMOKE TEST ONLY, not evidence of size: under independent FOUND cells the b-combine p should not reject far
    above its level (synthetic, R = 60, B = 99)."""
    rng = random.Random(21)
    dims, R, B, rej = list(V2.H5_DIMS), 60, 99, 0
    for r in range(R):
        rows = [{d for d in dims if rng.random() < 0.35} for _ in range(60)]
        rej += V2.h5_combine(rows, dims, B, random.Random(1000 + r))["p"] <= 0.05
    se = (0.05 * 0.95 / R) ** 0.5
    assert rej / R <= 0.05 + 3 * se
