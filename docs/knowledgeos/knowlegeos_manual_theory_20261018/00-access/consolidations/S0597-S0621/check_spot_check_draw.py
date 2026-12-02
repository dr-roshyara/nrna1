#!/usr/bin/env python3
"""Check of the spot-check draw (EXTRACTION-ASSESSMENT-PLAN-S0597-S0621.md §2a).

Written before the draw script and its record (RED first). Exit 0 = all pass.
"""
import json
import pathlib
import subprocess
import sys

HERE = pathlib.Path(__file__).resolve().parent
LANE = HERE.parents[2]
SCRIPT = HERE / "spot_check_draw.py"
RECORD = HERE / "SPOT-CHECK-DRAW.md"
DECISIONS = LANE / "03-methodology" / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md"
PLAN = LANE / "03-methodology" / "EXTRACTION-ASSESSMENT-PLAN-S0597-S0621.md"

results = []


def check(name, ok, detail=""):
    results.append((name, bool(ok), detail))


def run_draw():
    out = subprocess.run([sys.executable, "-I", str(SCRIPT), "--json"],
                         capture_output=True, text=True)
    if out.returncode != 0:
        raise RuntimeError(out.stderr.strip()[:300])
    return json.loads(out.stdout)


check("S1 record exists", RECORD.exists())
check("S2 draw script exists", SCRIPT.exists())

draw = None
if SCRIPT.exists():
    try:
        draw = run_draw()
        again = run_draw()
        check("S3 draw is deterministic", draw == again)
    except Exception as e:  # noqa: BLE001
        check("S3 draw runs", False, str(e))

if draw:
    pop = draw["population"]
    ids = [p["s_id"] for p in pop]
    expected = [f"S{n:04d}" for n in range(597, 622)]
    check("S4 population is S0597-S0621, 25 in-order sources", ids == expected, f"{len(ids)}")
    kinds = [p["kind"] for p in pop]
    check("S5 every source classed", all(k in ("estate", "analysis") for k in kinds))
    check("S6 analyses are adviser replies (brainstorming/phase_*)",
          all("/brainstorming/phase_" in p["path"] for p in pop if p["kind"] == "analysis"))
    check("S7 estate records are reviews/, classification/, synthesis/, census or extraction",
          all(any(t in p["path"] for t in ("/reviews/", "/classification/", "/synthesis/", "census", "EXTRACTION"))
              for p in pop if p["kind"] == "estate"))
    sample = draw["sample"]
    by_id = {p["s_id"]: p for p in pop}
    sk = sorted(by_id[s]["kind"] for s in sample)
    check("S8 sample has 3 sources, two of one kind and one of the other",
          len(set(sample)) == 3 and sk in (["analysis", "analysis", "estate"], ["analysis", "estate", "estate"]))
    check("S9 at least one sampled source is over 500 lines",
          any(by_id[s]["lines"] > 500 for s in sample))
    check("S10 seed is 20261202", draw["seed"] == 20261202)
    if RECORD.exists():
        text = RECORD.read_text(encoding="utf-8")
        check("S11 record names every sampled source", all(s in text for s in sample))
        check("S12 record carries the seed and the read-log commit",
              "20261202" in text and draw["read_log_commit"] in text)
        check("S13 record carries the script's output verbatim",
              json.dumps(draw, sort_keys=True) in text)

dec = DECISIONS.read_text(encoding="utf-8")
check("S14 the Principal's allocation decision is recorded",
      "Addendum 2026-12-02T09:27:47Z: spot-check allocation" in dec and '"Seed picks it (Recommended)"' in dec)
plan = PLAN.read_text(encoding="utf-8")
check("S15 §2a interpretation recorded as a revision of the plan",
      "2026-12-02T09:27:47Z" in plan and "allocation" in plan)

for name, ok, detail in results:
    print(("PASS " if ok else "FAIL ") + name + (f" ({detail})" if detail else ""))
fails = sum(1 for _, ok, _ in results if not ok)
print(f"{len(results) - fails}/{len(results)} passed")
sys.exit(1 if fails else 0)
