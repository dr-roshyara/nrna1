#!/usr/bin/env python3
"""R2b P-22: the v2.9 PRE-CHECK of an isolated rehearsal environment (G-LOG-0110; package v4.1 §5; §3a). Read-only:
it writes nothing (the historical canary_precheck_v28.py is not edited and not used).

  python3 -B precheck_v29.py <env> --model-id ID [--batch OB9100]

Loads the environment's REAL tools through harness_runtime (synthetic data patched in, this process only) and checks:
  isolation      repo/ is its own git top level; no environment path inside the production checkout or the engineering
                 worktree; archive/ and scratch/ inside the target and outside repo/; r7_reader_abs = the harness reader
                 inside the environment's CR; r7_archive = the environment's archive/; the orchestrator's own reader
                 resolution (dispatch_root_check, the branch reader) AND the same probe on the HARNESS reader, started from
                 repo/, both resolve the environment's CR and find the batch activated
  tool hashes    every scripts/*.py of the environment = the branch file at ENV.json branch_commit (sha256 recorded at
                 build); the scripts/ and prompts/ trees of the activation commit = the branch's trees; the tool files
                 are unmodified in the work tree (git status) except the declared harness additions
  seam           the harness reader differs from the branch reader exactly at the declared seam lines
  addendum       U.ADDENDUM_SHA256 is the v2.9 sha; the environment's addendum bytes hash to it; the manifest header is
                 bound to it (U.revision_violations = []); the rev3 contract bytes = the slices' contract_sha256
  annex guard    O.annex_guard(CR) is None (P-23)
  model id       --model-id ∈ V.MODEL_IDS (G15 row 6)
  batch state    P3B-STATE.json chain verified; the batch PREPARED at <B>-R7, revision 7, attempt 1; the state bound to
                 the manifest sha256; O.may_start_attempt(B) when no run output exists yet (else reported, not required)
Prints a JSON report (paths, hashes, counts, booleans; synthetic ids only); exit 0 iff every check holds, 1 otherwise,
2 refused.
"""
import argparse
import json
import os
import subprocess
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)
import harness_runtime as HR                        # noqa: E402

V29_ADDENDUM_SHA256 = "7eba03857e07bdfee67ddb73848202e3bc97e652f21e22987a324c21250b6ffa"   # v2.9 (C4, G-LOG-0111)
HARNESS_ADDITIONS = ("scripts/p3b_read_source_rehearsal.py",)


def _sha(path):
    import hashlib
    with open(path, "rb") as f:
        return hashlib.sha256(f.read()).hexdigest()


def _git(cwd, *a):
    env = {k: v for k, v in os.environ.items() if not k.startswith("GIT_")}
    return subprocess.run(["git", *a], cwd=cwd, capture_output=True, text=True, env=env).stdout.strip()


def seam_diff(branch_path, harness_path):
    """[(line, branch_line_is_original, harness_line_is_replacement)] of every differing line (1-based), or None when
    the line counts differ."""
    with open(branch_path, encoding="utf-8") as f:
        a = f.read().split("\n")
    with open(harness_path, encoding="utf-8") as f:
        b = f.read().split("\n")
    if len(a) != len(b):
        return None
    return [i + 1 for i, (x, y) in enumerate(zip(a, b)) if x != y]


def precheck(env_dir, model_id, batch=None):
    ns = HR.enter(env_dir)
    env, c = ns.env, ns.c
    O = ns.load("p3b_s5_r7_orchestrate")
    U, V = O.U, O.V
    stm = ns.load("p3b_s5_state")
    B = batch or env["batch"]
    cr = env["cr"]
    out, checks = {"batch": B, "env": env["target"]}, {}
    # ---------------------------------------------------------------- isolation
    mhdr, entry, _ = V.load_manifest_entry(cr, B)
    iso = HR.isolation(env)
    checks["isolation.paths"] = iso == []
    checks["isolation.reader_abs_is_harness_reader"] = os.path.realpath(mhdr.get("r7_reader_abs") or "") == \
        os.path.realpath(env["harness_reader"]) and HR._inside(env["harness_reader"], cr)
    checks["isolation.r7_archive_is_env_archive"] = os.path.realpath(mhdr.get("r7_archive") or "") == \
        os.path.realpath(env["archive"])
    ok, why = O.dispatch_root_check(B, root=cr, cwd=env["repo"])
    checks["isolation.dispatch_root_check_branch_reader"] = ok
    hcr, hact, hwhy = O.reader_resolution(B, cwd=env["repo"], reader=env["harness_reader"])
    checks["isolation.harness_reader_resolves_env_cr_activated"] = hwhy is None and hact and \
        os.path.realpath(hcr or "") == os.path.realpath(cr)
    out["isolation_violations"] = iso
    # ---------------------------------------------------------------- tool hashes
    scripts = os.path.join(cr, "scripts")
    now = {n: _sha(os.path.join(scripts, n)) for n in sorted(os.listdir(scripts))
           if n.endswith(".py") and os.path.isfile(os.path.join(scripts, n)) and f"scripts/{n}" not in HARNESS_ADDITIONS}
    checks["tools.sha256_equal_branch"] = now == env["tool_sha256"]
    out["tools_checked"] = len(now)
    out["tools_differing"] = sorted(n for n in set(now) | set(env["tool_sha256"]) if now.get(n) != env["tool_sha256"].get(n))
    trees = {d: _git(env["repo"], "rev-parse", f"{env['activation_commit']}:{HR.CR_REL}/{d}") for d in ("scripts", "prompts")}
    checks["tools.activation_trees_equal_branch"] = trees == env["branch_trees"]
    dirty = [l for l in _git(env["repo"], "status", "--porcelain", "--", f"{HR.CR_REL}/scripts", f"{HR.CR_REL}/prompts").split("\n")
             if l.strip() and "__pycache__" not in l]
    checks["tools.worktree_unmodified"] = dirty == []
    checks["tools.activation_commit_exists"] = _git(env["repo"], "cat-file", "-t", mhdr.get("r7_activation_commit") or "-") == "commit"
    out["tool_sha256_frozen"] = {n: now.get(n) for n in ("p3b_s5_r7_orchestrate.py", "p3b_s5_r7_witness.py",
                                                          "p3b_s5_r7_verify.py", "p3b_s5_verify.py", "p3b_read_source.py",
                                                          "p3b_s5_r7_universe.py", "p3b_s5_state.py", "p3b_s5_common.py")}
    # ---------------------------------------------------------------- seam
    d = seam_diff(env["branch_reader"], env["harness_reader"])
    checks["seam.diff_exactly_at_declared_lines"] = d == env["seam_lines"]
    out["seam_diff_lines"] = d
    # ---------------------------------------------------------------- addendum / annex / model id
    checks["addendum.constant_is_v29"] = U.ADDENDUM_SHA256 == V29_ADDENDUM_SHA256
    checks["addendum.bytes_hash_to_v29"] = U.fsha(os.path.join(cr, U.ADDENDUM_PATH)) == V29_ADDENDUM_SHA256
    checks["addendum.manifest_bound"] = U.revision_violations(mhdr) == [] and \
        (mhdr.get("contract") or {}).get("sha256") == V29_ADDENDUM_SHA256
    checks["addendum.rev3_contract_bound"] = U.fsha(os.path.join(cr, U.REV3_CONTRACT_PATH)) == entry.get("contract_sha256")
    checks["annex_guard"] = O.annex_guard(cr) is None
    checks["model_id"] = model_id in V.MODEL_IDS
    # ---------------------------------------------------------------- batch state
    try:
        st = stm.load(env["state"])
        b = st["batches"][B]
        checks["state.chain"] = True
        checks["state.prepared_at_r7"] = (b["state"], b["run_id"], b.get("revision"), stm.current_attempt(st, B)) == \
            ("PREPARED", f"{B}-R7", 7, 1)
        checks["state.bound_to_manifest"] = st["manifest_sha256"] == _sha(env["manifest"])
    except (stm.StateError, KeyError, OSError, ValueError):
        checks["state.chain"] = checks["state.prepared_at_r7"] = checks["state.bound_to_manifest"] = False
    started = os.path.isdir(os.path.join(cr, U.LEDGER)) and any(
        n == f"{B}-R7" or n.startswith(f"{B}-R7-") for n in os.listdir(os.path.join(cr, U.LEDGER)))
    msa = O.may_start_attempt(B, root=cr, archive_root=env["archive"])
    out["may_start_attempt"] = msa[0]
    if not started:
        checks["state.may_start_attempt"] = msa[0]
    out["checks"] = checks
    out["failed"] = sorted(k for k, v in checks.items() if not v)
    out["result"] = "PASS" if not out["failed"] else "FAIL"
    txt = json.dumps(out, sort_keys=True)
    if any(c.quarantine_hits(txt)):
        raise HR.Refused("the report failed the quarantine scan (synthetic sets); nothing printed")
    return out


def main(argv=None):
    ap = argparse.ArgumentParser(description=__doc__.splitlines()[0])
    ap.add_argument("env")
    ap.add_argument("--model-id", required=True)
    ap.add_argument("--batch", default=None)
    a = ap.parse_args(argv)
    try:
        r = precheck(a.env, a.model_id, a.batch)
    except HR.Refused as e:
        print(f"REFUSED: {e}", file=sys.stderr)
        return 2
    print(json.dumps(r, indent=1, sort_keys=True))
    return 0 if r["result"] == "PASS" else 1


if __name__ == "__main__":
    sys.exit(main())
