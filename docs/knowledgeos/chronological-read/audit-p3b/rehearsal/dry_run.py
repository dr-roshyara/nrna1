#!/usr/bin/env python3
"""R2b END-TO-END DRY RUN (no agents) in an isolated rehearsal environment (G-LOG-0110: package v4.1 §5; §3a).

  python3 -B dry_run.py <env> [--model-id ID]

Drives the whole R7 batch lifecycle of the synthetic batch OB9100 through the REAL tools of the environment (each step a
separate process: run_assemble.py / run_verify.py / precheck_v29.py), with the R2a IDEAL agent outputs standing in for
the agents:
  1. precheck_v29 (P-22) against the fresh environment (before anything is prepared or dispatched);
  2. prepare (with --model-id): SLICE-VIEWs, the reading runs' I(run), the dispatch prompts (emitted under scratch/);
  3. per planned reading run (R2a order): a synthetic harness transcript (r7_harness_fixture format) whose dispatch prompt
     is the EMITTED prompt; the agent Reads its SLICE and SLICE-VIEW, makes the ideal reader calls — each one EXECUTED:
     the exact command of the prompt's grammar runs the HARNESS READER in the environment (cwd = repo/), whose stdout is
     the tool result and which appends its own READ-LOG —, Writes the ideal outputs (rehearsal_batch.run_outputs) and
     hands back;
  4. per DECOMPOSED label: the UNITS-VALIDATED marker, archive, freeze-units (the SYNTHESIS I(run)), then the synthesis
     agent (Reads SLICE, SLICE-VIEW, UNIT-RECORDS; Writes);
  5. assemble inside the ASSEMBLED marker and `assemble --check` inside FINAL-VALIDATED (the marker output is the tool's
     stdout), archive, freeze-final, provenance (harness-written R7-PROVENANCE.jsonl), verify.
Prints a JSON summary (counts, exit codes, the verify result, predicates, failures, `evaluated`). Synthetic ids only.
Writes only inside the environment's target directory.
"""
import argparse
import hashlib
import json
import os
import shlex
import subprocess
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
CR = os.path.dirname(os.path.dirname(HERE))
sys.path.insert(0, HERE)
sys.path.insert(0, os.path.join(CR, "scripts"))
sys.path.insert(0, os.path.join(CR, "scripts", "tests"))
import harness_runtime as HR                        # noqa: E402  (load_env / isolation only: imports no S5 tool)
import p3b_s5_eng_guard as guard                    # noqa: E402

PY = sys.executable


class Failed(Exception):
    pass


def _env():
    return {k: v for k, v in os.environ.items() if not k.startswith("GIT_") and k != "PYTHONPATH"}


def _run(argv, cwd, steps, name, ok=(0,)):
    p = subprocess.run(argv, cwd=cwd, capture_output=True, text=True, env=_env(), timeout=900)
    steps.append({"step": name, "exit": p.returncode})
    if p.returncode not in ok:
        raise Failed(f"{name}: exit {p.returncode}: {(p.stderr or p.stdout).strip()[-400:]}")
    return p.stdout


def _put(path, text):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "wb") as f:
        f.write(text if isinstance(text, bytes) else text.encode("utf-8"))


def _sha(path):
    with open(path, "rb") as f:
        return hashlib.sha256(f.read()).hexdigest()


def run(env_dir, model_id=None):
    ok, why = guard.check()
    if not ok:
        raise Failed(why)
    env = HR.load_env(env_dir)
    bad = HR.isolation(env)
    if bad:
        raise Failed(f"isolation: {bad[0]}")
    import rehearsal_batch as RB                    # the R2a generator: the ideal outputs and reads (pure data)
    import r7_harness_fixture as hf                 # the harness transcript format (test helper)
    U = RB.U
    model_id = model_id or RB.MODEL_ID
    st = RB.build_state()
    B, repo, ecr = env["batch"], env["repo"], env["cr"]
    with open(env["manifest"], encoding="utf-8") as f:
        entry = json.loads(f.read().split("\n")[1])
    if entry.get("slice_sha256") != {lab: U.sha(U.canon(st["slices"][lab])) for lab in st["labels"]}:
        raise Failed("the environment's slices are not the generator's (rebuild the environment)")
    ra = [PY, "-B", os.path.join(HERE, "run_assemble.py"), env["target"]]
    steps = []
    pre = json.loads(_run([PY, "-B", os.path.join(HERE, "precheck_v29.py"), env["target"], "--model-id", model_id], CR,
                          steps, "precheck_v29", ok=(0, 1)))
    _run(ra + ["prepare", B, "--model-id", model_id], CR, steps, "prepare")
    plan = st["plan"]
    owners = U.run_owner(plan)
    outs = RB.run_outputs(st)
    sess = env["session"]
    sdir = os.path.join(sess, "main")
    items, t = [], 100.0
    counts = {"reader_calls": 0, "reader_refused": 0, "input_reads": 0, "writes": 0, "agents": 0}

    def manifests():
        with open(os.path.join(ecr, U.LEDGER, f"{B}-R7", "INPUT-MANIFESTS.json"), encoding="utf-8") as f:
            return json.load(f)

    def prompt(run):
        with open(os.path.join(env["emit"], B, f"{run}.prompt.txt"), encoding="utf-8") as f:
            return f.read()

    def run_agent(run, lab, role, start, m):
        calls = []
        for e in m["entries"]:
            if e["category"] in ("SLICE", "SLICE-VIEW") or (role == "SYNTHESIS" and e["category"] == "UNIT-RECORDS"):
                with open(os.path.join(ecr, e["path"]), encoding="utf-8") as f:
                    calls.append(hf.read(os.path.join(ecr, e["path"]), hf.cat_n(f.read())))
                counts["input_reads"] += 1
        for s, k, step in st["reads"].get(run, []):
            cmd = (f"python3 -B {env['harness_reader']} --run {run} --batch {B} --label {lab} --step {step} "
                   f"--mode bytes --page {k} {s}")
            p = subprocess.run(shlex.split(cmd), cwd=repo, capture_output=True, text=True, env=_env(), timeout=300)
            counts["reader_calls"] += 1
            counts["reader_refused"] += p.returncode != 0
            calls.append(hf.bash(cmd, p.stdout if p.returncode == 0 else (p.stderr or p.stdout), exit_code=p.returncode))
        for rel, text in sorted((outs.get(run) or {}).items()):
            _put(os.path.join(ecr, rel), text)
            calls.append(hf.write(os.path.join(ecr, rel), text))
            counts["writes"] += 1
        calls.append(hf.handback("done"))
        aid = "a" + hashlib.sha256(run.encode()).hexdigest()[:16]
        did = "toolu_" + hashlib.sha256(("d" + run).encode()).hexdigest()[:20]
        p_text = prompt(run)
        items.append(hf.main_dispatch(did, p_text, start))
        hf.write_agent(sdir, aid, did, calls, prompt=p_text, start=start + 1)
        end = hf.agent_last_t(calls, start + 1)
        items.append(hf.main_notification(aid, did, len(calls), t=end + 0.5))
        counts["agents"] += 1
        return end

    def flush_and_archive():
        items.sort(key=lambda it: it["t"])
        hf.write_main(sess, items)
        _run(ra + ["archive", B, "--session", os.path.join(sess, "main.jsonl")], CR, steps, "archive")

    order = sorted((0 if d["role"] in ("UNIT", "SINGLE") else 1, lab, run, d["role"])
                   for lab, L in plan["labels"].items() for run, d in L["runs"].items())
    ms = manifests()
    for _, lab, run, role in [x for x in order if x[0] == 0]:
        t = run_agent(run, lab, role, t, ms[run]) + 2
    for _, lab, run, role in [x for x in order if x[0] == 1]:
        units = sorted(u for u, d in plan["labels"][lab]["runs"].items() if d["role"] == "UNIT")
        uprint = "".join(f"{_sha(os.path.join(ecr, U.LEDGER, u, 'file-reading-records.jsonl'))}  "
                         f"{U.LEDGER}/{u}/file-reading-records.jsonl\n" for u in units)
        items.append(hf.main_marker(f": S5-ORCH UNITS-VALIDATED batch={B} label={lab}; sha256sum ...", uprint, t))
        flush_and_archive()
        _run(ra + ["freeze-units", B, lab], CR, steps, f"freeze-units {lab}")
        t = run_agent(run, lab, role, t + 3, manifests()[run]) + 2
    asm = ra + ["assemble", B, "--date", RB.ANALYSIS_DATE, "--model-id", model_id]
    printed = _run(asm, CR, steps, "assemble")
    items.append(hf.main_marker(f": S5-ORCH ASSEMBLED batch={B}; python3 -B run_assemble.py <env> assemble {B}",
                                printed, t))
    checked = _run(asm + ["--check"], CR, steps, "assemble --check")
    items.append(hf.main_marker(f": S5-ORCH FINAL-VALIDATED batch={B}; python3 -B run_assemble.py <env> assemble {B} "
                                f"--check", checked, t + 2))
    flush_and_archive()
    _run(ra + ["freeze-final", B], CR, steps, "freeze-final")
    _run(ra + ["provenance", B], CR, steps, "provenance")
    out = os.path.join(env["scratch"], f"S5-VERIFY-{B}-R7.json")
    _run([PY, "-B", os.path.join(HERE, "run_verify.py"), env["target"], B, "--out", out], CR, steps, "verify", ok=(0, 1))
    with open(out, encoding="utf-8") as f:
        rep = json.load(f)
    body = rep["body"]
    return {"batch": B, "steps": steps, "precheck": {"result": pre.get("result"), "failed": pre.get("failed")},
            "counts": counts, "report": out, "report_script": rep["header"].get("script_name"),
            "result": body["result"], "predicates": body.get("predicates"), "gates": body.get("gates"),
            "failures": body["failures"], "evaluated": body.get("evaluated"),
            "assembly": printed.strip().split("\n")[-1]}


def main(argv=None):
    ap = argparse.ArgumentParser(description=__doc__.splitlines()[0])
    ap.add_argument("env")
    ap.add_argument("--model-id", default=None)
    a = ap.parse_args(argv)
    try:
        s = run(a.env, a.model_id)
    except (Failed, HR.Refused) as e:
        print(f"DRY-RUN FAILED: {e}", file=sys.stderr)
        return 2
    print(json.dumps(s, indent=1, sort_keys=True, ensure_ascii=False))
    return 0 if s["result"] == "BATCH-PASS" else 1


if __name__ == "__main__":
    sys.exit(main())
