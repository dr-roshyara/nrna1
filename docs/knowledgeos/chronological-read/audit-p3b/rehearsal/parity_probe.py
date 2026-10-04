#!/usr/bin/env python3
"""R2b resolver-seam PARITY probe, part (ii) (G-LOG-0110: package v4.1 §5 three-part parity).

  python3 -B parity_probe.py <env> CASES.json     (CASES: [[run, label, step, page, S####], ...])

In an isolated rehearsal environment (cwd = its repo/, so both readers resolve its CR), every case is executed IN THIS
PROCESS through three resolver code paths of the reader's own `main_paged` (page / binary / trailer / READ-LOG logic):
  A  PRODUCTION reader (scripts/p3b_read_source.py, the branch copy), its `dio.discovery_resolver` serving the
     production class `SealedContentResolver` (PRESERVED-AUDIT-COPY read + sha256 check) over the synthetic store;
  B  HARNESS reader (scripts/p3b_read_source_rehearsal.py) unmodified — its seam line builds the same class itself;
  C  PRODUCTION reader with a plain dict resolver (the R2a world() resolver shape: rows + read_many from memory).
Prints JSON: per case and path {rc, stdout, stderr, log}: `log` = the READ-LOG line the call appended, without the
per-call fields utc / invocation_id / stdout (kind); stdout with the reader-generated invocation id replaced by <inv>.
Writes only the environment's READ-LOG files. Synthetic ids only.
"""
import contextlib
import importlib.util
import io
import json
import os
import re
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)
import harness_runtime as HR                        # noqa: E402

INV = re.compile(r" inv [0-9a-f]{16} ===")
VOLATILE = ("utc", "invocation_id", "stdout")


def _load(path, name):
    s = importlib.util.spec_from_file_location(name, path)
    m = importlib.util.module_from_spec(s)
    s.loader.exec_module(m)
    return m


class DictResolver:
    """The R2a world() resolver shape: bytes from memory, rows for the content sha256."""

    def __init__(self, rows, store):
        self.rows = {r["source_id"]: r for r in rows}
        self.store = store

    def read_many(self, sids):
        return {s: self.store[s] for s in sids}


def call(mod, cr, argv):
    run = argv[argv.index("--run") + 1]
    lp = os.path.join(cr, "ledger-p3b-r2", run, "READ-LOG.jsonl")
    n0 = os.path.getsize(lp) if os.path.isfile(lp) else 0
    out, err = io.StringIO(), io.StringIO()
    old = sys.argv
    sys.argv = ["p3b_read_source.py"] + argv
    try:
        with contextlib.redirect_stdout(out), contextlib.redirect_stderr(err):
            rc = mod.main()
    finally:
        sys.argv = old
    log = None
    if os.path.isfile(lp) and os.path.getsize(lp) > n0:
        with open(lp, "rb") as f:
            f.seek(n0)
            new = [json.loads(l) for l in f.read().decode("utf-8").split("\n") if l.strip()]
        log = [{k: v for k, v in r.items() if k not in VOLATILE} for r in new]
    return {"rc": rc, "stdout": INV.sub(" inv <inv> ===", out.getvalue()), "stderr": err.getvalue(), "log": log}


def main(argv=None):
    argv = list(sys.argv[1:] if argv is None else argv)
    env = HR.load_env(argv[0])
    bad = HR.isolation(env)
    if bad:
        print(f"REFUSED: isolation: {bad[0]}", file=sys.stderr)
        return 2
    with open(argv[1], encoding="utf-8") as f:
        cases = json.load(f)
    for k in [k for k in os.environ if k.startswith("GIT_")]:
        os.environ.pop(k)
    os.chdir(env["repo"])
    cr = env["cr"]
    with open(os.path.join(env["harness_dir"], "RESOLVER.json"), encoding="utf-8") as f:
        rows, sealed = json.load(f)
    store = {}
    for r in rows:
        with open(os.path.join(env["repo"], r["blob_spec"]), "rb") as f:
            store[r["source_id"]] = f.read()
    A = _load(env["branch_reader"], "p3b_read_source_A")
    B = _load(env["harness_reader"], "p3b_read_source_rehearsal_B")
    C = _load(env["branch_reader"], "p3b_read_source_C")
    A.dio.discovery_resolver = lambda *a, **k: A.dio.SealedContentResolver(rows, sealed)   # production class
    C.dio.discovery_resolver = lambda *a, **k: DictResolver(rows, store)                    # R2a world() shape
    if os.path.realpath(A.dio.s3.CR) != os.path.realpath(cr) or os.path.realpath(B.dio.s3.CR) != os.path.realpath(cr):
        print("REFUSED: a reader does not resolve the environment's CR", file=sys.stderr)
        return 2
    out = []
    for run, lab, step, page, sid in cases:
        a = ["--run", run, "--batch", env["batch"], "--label", lab, "--step", str(step), "--mode", "bytes",
             "--page", str(page), sid]
        out.append({"case": [run, lab, step, page, sid], "A": call(A, cr, a), "B": call(B, cr, a), "C": call(C, cr, a)})
    print(json.dumps(out, ensure_ascii=False, sort_keys=True))
    return 0


if __name__ == "__main__":
    sys.exit(main())
