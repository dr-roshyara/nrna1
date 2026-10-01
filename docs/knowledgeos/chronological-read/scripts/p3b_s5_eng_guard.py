#!/usr/bin/env python3
"""G1 §3a(1) engineering isolation guard (G-LOG-0110).

The S5 scripts derive CR from the git top level of the current directory (p3b_s3_mechanical_prep.py:74-76), and --root
does not change that; the reader appends its log under that CR's ledger-p3b-r2/. Engineering under G1 therefore runs
only in a git worktree or clone whose top level is NOT the production checkout. This guard is run before every
engineering command and refuses (exit 1) when the top level is the production checkout or cannot be determined
(fail-closed). Symlinks are resolved on both sides.
  python3 -B scripts/p3b_s5_eng_guard.py && <command>
"""
import argparse
import os
import subprocess
import sys

PRODUCTION = "/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1"


def toplevel(cwd):
    r = subprocess.run(["git", "rev-parse", "--show-toplevel"], cwd=cwd, capture_output=True, text=True)
    return os.path.realpath(r.stdout.strip()) if r.returncode == 0 and r.stdout.strip() else None


def check(cwd=None, production=PRODUCTION):
    """(ok, reason). ok only when cwd's git top level is determinable and differs from the production checkout."""
    top = toplevel(cwd or os.getcwd())
    if top is None:
        return False, "git top level cannot be determined (fail-closed)"
    if top == os.path.realpath(production):
        return False, f"git top level is the production checkout ({top}); use the isolated worktree"
    return True, f"isolated: git top level {top}"


def main(argv=None):
    ap = argparse.ArgumentParser(description=__doc__.splitlines()[0])
    ap.add_argument("--production", default=PRODUCTION)
    a = ap.parse_args(argv)
    ok, why = check(production=a.production)
    print(("OK " if ok else "REFUSED ") + why, file=sys.stderr)
    return 0 if ok else 1


if __name__ == "__main__":
    sys.exit(main())
