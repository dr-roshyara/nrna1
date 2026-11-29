#!/usr/bin/env python3
"""R2b harness runner — the REAL orchestrator CLI (p3b_s5_r7_orchestrate.main) of an isolated rehearsal environment,
with the synthetic resolver / hold-out sets / 02-FILES rows / hub list patched in by harness_runtime (in this process
only; never in production code). G-LOG-0110: package v4.1 §5, §3a.

  python3 -B run_assemble.py <env> prepare B --model-id ID [--emit DIR] [--dispatch-cwd DIR] [--state FILE]
  python3 -B run_assemble.py <env> archive B --session SESSION.jsonl [--archive DIR]
  python3 -B run_assemble.py <env> freeze-units B L [--archive DIR]
  python3 -B run_assemble.py <env> assemble B --date YYYY-MM-DD --model-id ID [--check]
  python3 -B run_assemble.py <env> freeze-final B [--archive DIR]
  python3 -B run_assemble.py <env> coverage B [--archive DIR]
  python3 -B run_assemble.py <env> provenance B [--archive DIR]     HARNESS-ONLY (see below)

Defaults are the environment's own: --emit <scratch>/emit, --dispatch-cwd <repo>, --state <CR>/P3B-STATE.json,
--archive <archive>. Every path option must lie inside the environment's target directory (else REFUSED, exit 2).
The orchestrator's stdout/stderr and exit code are passed through unchanged (the ASSEMBLED / FINAL-VALIDATED marker
output is exactly `assemble`'s stdout).

`provenance` is NOT an orchestrator command: no production tool in the branch writes
ledger-p3b-r2/<B>-R7/R7-PROVENANCE.jsonl. The harness writes it as the R2a test does — the witness's harness-derived
stage values (W.witness(...)["stages"], via the orchestrator's own _witness) as {label, stage, t} lines — so the
verifier's W5 declared-stage comparison has its input. Written once (an existing different file: REFUSED).
"""
import json
import os
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)
import harness_runtime as HR                        # noqa: E402

PATH_OPTS = ("--emit", "--dispatch-cwd", "--state", "--archive", "--session", "--out", "--root", "--staging")
COMMANDS = ("prepare", "archive", "freeze-units", "assemble", "freeze-final", "coverage", "provenance")


def _opt(argv, name):
    return argv[argv.index(name) + 1] if name in argv and argv.index(name) + 1 < len(argv) else None


def with_defaults(env, argv):
    """The orchestrator argv with the environment's defaults added; refuses paths outside the target directory."""
    cmd = argv[0]
    out = list(argv)
    if cmd == "prepare":
        for k, v in (("--emit", env["emit"]), ("--dispatch-cwd", env["repo"]), ("--state", env["state"])):
            if k not in out:
                out += [k, v]
    elif cmd != "assemble" and "--archive" not in out:
        out += ["--archive", env["archive"]]
    if "--root" in out:
        raise HR.Refused("--root is fixed to the environment's CR")
    for k in PATH_OPTS:
        HR.under_env(env, _opt(out, k), k[2:])
    return out


def provenance(ns, batch, archive):
    O = ns.load("p3b_s5_r7_orchestrate")
    root = ns.env["cr"]
    try:
        ctx = O._context(batch, root)
        wres, _, _ = O._witness(batch, root, ctx, archive, None)
    except O.Refused as e:
        raise HR.Refused(str(e))
    prov = []
    for lab, sv in sorted(wres["stages"].items()):
        for k, val in sorted(sv.items()):
            if val is not None:
                prov.append({"label": lab, "stage": k, "t": val["t_result"] if isinstance(val, dict) else val})
    data = "".join(json.dumps(x, sort_keys=True) + "\n" for x in prov).encode("utf-8")
    p = os.path.join(ctx["adir"], "R7-PROVENANCE.jsonl")
    if os.path.isfile(p):
        with open(p, "rb") as f:
            if f.read() != data:
                raise HR.Refused("R7-PROVENANCE.jsonl exists and differs (written once)")
    else:
        os.makedirs(os.path.dirname(p), exist_ok=True)
        with open(p, "wb") as f:
            f.write(data)
    print(f"S5-HARNESS provenance {batch}: stages={len(prov)} witness_failures={len(wres['failures'])}")
    return 0


def main(argv=None):
    argv = list(sys.argv[1:] if argv is None else argv)
    if len(argv) < 3 or argv[1] not in COMMANDS:
        print(__doc__.split("\n\n")[1], file=sys.stderr)
        return 2
    try:
        env = HR.load_env(argv[0])
        oargv = with_defaults(env, argv[1:])
        ns = HR.enter(argv[0])
        if oargv[0] == "provenance":
            return provenance(ns, oargv[1], _opt(oargv, "--archive"))
        O = ns.load("p3b_s5_r7_orchestrate")
        return O.main(oargv)
    except HR.Refused as e:
        print(f"REFUSED: {e}", file=sys.stderr)
        return 2


if __name__ == "__main__":
    sys.exit(main())
