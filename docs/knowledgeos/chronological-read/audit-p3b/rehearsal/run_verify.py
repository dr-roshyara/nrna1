#!/usr/bin/env python3
"""R2b harness runner — the REAL verifier CLI of an isolated rehearsal environment: the orchestrator's `verify B`
(p3b_s5_r7_orchestrate.main -> p3b_s5_verify.main, contract revision 7), loaded FROM the environment, with the synthetic
resolver / hold-out sets / 02-FILES rows / hub list patched in by harness_runtime (this process only; never in
production code). G-LOG-0110: package v4.1 §5, §3a.

  python3 -B run_verify.py <env> B [--out FILE] [--archive DIR]

Defaults: --archive <archive>, --out <scratch>/S5-VERIFY-<B>-R7.json (both must lie inside the environment's target
directory). Output and exit code are the verifier's (0 = BATCH-PASS, 1 = a non-passing result, 2 = REFUSED).
"""
import os
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)
import harness_runtime as HR                        # noqa: E402


def main(argv=None):
    argv = list(sys.argv[1:] if argv is None else argv)
    if len(argv) < 2:
        print(__doc__.split("\n\n")[1], file=sys.stderr)
        return 2
    env_dir, batch, rest = argv[0], argv[1], argv[2:]
    try:
        env = HR.load_env(env_dir)
        opts = {}
        i = 0
        while i < len(rest):
            if rest[i] in ("--out", "--archive") and i + 1 < len(rest):
                opts[rest[i][2:]] = rest[i + 1]
                i += 2
            else:
                raise HR.Refused(f"unknown argument {rest[i]!r}")
        out = HR.under_env(env, opts.get("out") or os.path.join(env["scratch"], f"S5-VERIFY-{batch}-R7.json"), "out")
        arch = HR.under_env(env, opts.get("archive") or env["archive"], "archive")
        ns = HR.enter(env_dir)
        O = ns.load("p3b_s5_r7_orchestrate")
        return O.main(["verify", batch, "--archive", arch, "--out", os.path.abspath(out)])
    except HR.Refused as e:
        print(f"REFUSED: {e}", file=sys.stderr)
        return 2


if __name__ == "__main__":
    sys.exit(main())
