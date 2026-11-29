#!/usr/bin/env python3
"""R2b harness runtime (G-LOG-0110: package v4.1 §5 seam, §3a): enter an ISOLATED rehearsal environment built by
make_env.py and load the REAL S5 tools FROM THAT ENVIRONMENT, with the synthetic data patched in — in this process only,
never in production code.

`enter(env_dir)`:
  1. reads <env>/ENV.json and checks isolation: repo/ is its own git top level, not inside the production checkout and
     not inside the repository that holds this harness (the engineering worktree);
  2. chdir(repo/) and drops GIT_* / PYTHONPATH from os.environ (every S5 script derives CR from the git top level of
     the current directory, p3b_s3_mechanical_prep.py:74-76);
  3. puts <env CR>/scripts first on sys.path and loads the shared common instance (p3b_s5_ops_lib.load_common) from it
     — this module imports NO script of the worktree (refused if one is already loaded);
  4. patches the common instance (the seam of the runners; exactly what the R2a world() replaces, plus the frozen-input
     checks whose files the environment does not hold):
       files_meta, hubs, holdout_sets        <- rehearsal-harness/FILES-META.json, HUBS.json, HOLDOUT-SETS.json
       dio.discovery_resolver                <- dio.SealedContentResolver over rehearsal-harness/RESOLVER.json (the
                                                SAME acquisition as the harness reader's seam line)
       assert_sealed                         <- the synthetic seal: HF of RESOLVER.json = HF of HOLDOUT-SETS.json
       verify_frozen                         <- the protocol v1.7 hash (prompts/ is a branch copy) + the synthetic hubs;
                                                the S5 plan v2.3.2 file is not in the environment (not checked)
       sha256_file (report-header inputs)    02-FILES / hub list / seal -> the hash of their synthetic stand-ins; the
                                                plan -> the frozen PLAN_SHA256 constant (marked in the header parameters
                                                as root EXTERNAL; the report is a rehearsal artifact)
  5. returns a namespace with the env record, the common instance and the loaders (orchestrator, state module).
Nothing here reads a corpus byte, a 02-FILES row or a real hold-out set.
"""
import copy
import importlib.util
import json
import os
import subprocess
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
CR_REL = "docs/knowledgeos/chronological-read"
PRODUCTION = "/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1"
TOOL_MODULES = ("p3b_s5_ops_lib", "p3b_s5_common", "p3b_s5_verify", "p3b_s5_r7_orchestrate", "p3b_s5_r7_universe",
                "p3b_s5_r7_witness", "p3b_s5_quarantine_scan", "p3b_s5_state")


class Refused(Exception):
    pass


def _top(cwd):
    env = {k: v for k, v in os.environ.items() if not k.startswith("GIT_")}
    r = subprocess.run(["git", "rev-parse", "--show-toplevel"], cwd=cwd, capture_output=True, text=True, env=env)
    return os.path.realpath(r.stdout.strip()) if r.returncode == 0 and r.stdout.strip() else None


def _inside(path, base):
    path, base = os.path.realpath(path), os.path.realpath(base)
    return path == base or path.startswith(base + os.sep)


def load_env(env_dir):
    p = os.path.join(os.path.abspath(env_dir), "ENV.json")
    if not os.path.isfile(p):
        raise Refused("not a rehearsal environment (no ENV.json)")
    with open(p, encoding="utf-8") as f:
        env = json.load(f)
    if os.path.realpath(env["target"]) != os.path.realpath(env_dir):
        raise Refused("ENV.json names another target directory")
    return env


def isolation(env):
    """[] or the isolation violations (paths only)."""
    bad = []
    wt = _top(HERE)
    repo = env["repo"]
    if _top(repo) != os.path.realpath(repo):
        bad.append("repo/ is not its own git top level")
    for k in ("target", "repo", "cr", "archive", "scratch", "harness_reader", "harness_dir", "state", "manifest"):
        if _inside(env[k], PRODUCTION):
            bad.append(f"{k} is inside the production checkout")
        if wt and _inside(env[k], wt):
            bad.append(f"{k} is inside the engineering worktree")
        if not _inside(env[k], env["target"]):
            bad.append(f"{k} is outside the environment's target directory")
    if _inside(env["archive"], env["repo"]) or _inside(env["scratch"], env["repo"]):
        bad.append("archive/ or scratch/ is inside the environment repository")
    return bad


def _json(path):
    with open(path, encoding="utf-8") as f:
        return json.load(f)


def enter(env_dir):
    env = load_env(env_dir)
    bad = isolation(env)
    if bad:
        raise Refused(f"isolation: {bad[0]} ({len(bad)} violation(s))")
    loaded = [m for m in TOOL_MODULES if m in sys.modules]
    if loaded:
        raise Refused("an S5 tool module is already loaded in this process (it would not be the environment's)")
    for k in [k for k in os.environ if k.startswith("GIT_") or k == "PYTHONPATH"]:
        os.environ.pop(k)
    os.chdir(env["repo"])
    scripts = os.path.join(env["cr"], "scripts")
    sys.path.insert(0, scripts)
    import p3b_s5_ops_lib as ops
    c = ops.load_common()
    if os.path.realpath(c.CR) != os.path.realpath(env["cr"]) or \
            os.path.realpath(os.path.dirname(ops.__file__)) != os.path.realpath(scripts):
        raise Refused("the loaded common module does not resolve the environment's CR")
    h = env["harness_dir"]
    fm, hubs = _json(os.path.join(h, "FILES-META.json")), _json(os.path.join(h, "HUBS.json"))
    hs = _json(os.path.join(h, "HOLDOUT-SETS.json"))
    sets = (frozenset(hs["H"]), frozenset(hs["HF"]), {s: frozenset(v) for s, v in hs["allowed"].items()})
    rows, sealed = _json(os.path.join(h, "RESOLVER.json"))
    stand_in = {"02-FILES.jsonl": os.path.join(h, "FILES-META.json"), c.HUBS: os.path.join(h, "HUBS.json"),
                "P3B-HOLDOUT-SEAL.json": os.path.join(h, "HOLDOUT-SETS.json")}
    orig_sha256_file = c.sha256_file

    def assert_sealed():
        if sorted(sealed) != sorted(sets[1]):
            raise c.S5Error("rehearsal seal: the resolver's sealed ids ≠ the synthetic hold-out files")
        return True

    def verify_frozen():
        if orig_sha256_file(c.PROTOCOL) != c.PROTOCOL_SHA256:
            raise c.S5Error("frozen protocol v1.7 hash mismatch")
        c.hubs()
        return True

    def sha256_file(path):
        if path in stand_in:
            return orig_sha256_file(stand_in[path])
        if path == c.PLAN:
            return c.PLAN_SHA256
        return orig_sha256_file(path)

    c.files_meta = lambda: copy.deepcopy(fm)
    c.hubs = lambda: copy.deepcopy(hubs)
    c.holdout_sets = lambda: sets
    c.dio.discovery_resolver = lambda *a, **k: c.dio.SealedContentResolver(copy.deepcopy(rows), list(sealed))
    c.assert_sealed = assert_sealed
    c.verify_frozen = verify_frozen
    c.sha256_file = sha256_file

    class NS:
        pass
    ns = NS()
    ns.env, ns.c, ns.ops, ns.scripts = env, c, ops, scripts
    ns.load = lambda name: _load(scripts, name)
    return ns


_MODS = {}


def _load(scripts, name):
    """One instance per tool module (the orchestrator loads its own U/W/V; the runner uses the orchestrator's)."""
    if name not in _MODS:
        s = importlib.util.spec_from_file_location(name, os.path.join(scripts, name + ".py"))
        m = importlib.util.module_from_spec(s)
        sys.modules.setdefault(name, m)
        s.loader.exec_module(m)
        _MODS[name] = m
    return _MODS[name]


def under_env(env, path, key):
    """Refuse a CLI path outside the environment's target directory."""
    if path is not None and not _inside(os.path.abspath(path), env["target"]):
        raise Refused(f"--{key} must be inside the environment's target directory")
    return path
