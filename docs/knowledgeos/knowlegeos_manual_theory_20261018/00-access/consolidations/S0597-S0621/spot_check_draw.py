#!/usr/bin/env python3
"""Spot-check draw, EXTRACTION-ASSESSMENT-PLAN-S0597-S0621.md §2a, with the
Principal's allocation decision of 2026-12-02T09:27:47Z.

Procedure (fixed before the first run):
1. Population: the in-order sources S0597-S0621 from the read log as committed
   at the settlement commit (rows with depth "full" and purpose "book: ...";
   branch-consult rows excluded).
2. Kind by path: estate record if the path lies under reviews/, classification/
   or synthesis/, or is a census or extraction record; otherwise analysis.
3. rng = random.Random(20261202). First call: rng.choice(["analysis", "estate"])
   names the kind that gets two; the other gets one.
4. Length rule (at least one source over 500 lines): if no estate record is over
   500 lines and the analysis kind gets one, only analyses over 500 lines are
   eligible in that kind.
5. Within each kind, eligible sources ordered by S-ID; rng.sample(eligible, n),
   analysis first, then estate.
"""
import json
import random
import subprocess
import sys

SEED = 20261202
READ_LOG_COMMIT = "cf8d2853a"
READ_LOG = "docs/knowledgeos/knowlegeos_manual_theory_20261018/tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv"
FIRST, LAST = 597, 621


def kind_of(path: str) -> str:
    if any(t in path for t in ("/reviews/", "/classification/", "/synthesis/")):
        return "estate"
    name = path.rsplit("/", 1)[-1].lower()
    if "census" in name or "extraction" in name:
        return "estate"
    return "analysis"


def population():
    text = subprocess.run(["git", "show", f"{READ_LOG_COMMIT}:{READ_LOG}"],
                          capture_output=True, text=True, check=True).stdout
    rows = {}
    for line in text.splitlines()[1:]:
        f = line.split("\t")
        if len(f) < 7:
            continue
        s_id, path, lines, depth, purpose = f[1], f[2], f[4], f[5], f[6]
        if not s_id.startswith("S") or not s_id[1:].isdigit():
            continue
        n = int(s_id[1:])
        if FIRST <= n <= LAST and depth == "full" and purpose.startswith("book:"):
            if s_id in rows:
                raise SystemExit(f"duplicate in-order row for {s_id}")
            rows[s_id] = {"s_id": s_id, "path": path, "lines": int(lines),
                          "kind": kind_of(path), "section": purpose}
    return [rows[k] for k in sorted(rows)]


def draw():
    pop = population()
    rng = random.Random(SEED)
    two = rng.choice(["analysis", "estate"])
    n = {"analysis": 1, "estate": 1}
    n[two] = 2
    strata = {k: [p for p in pop if p["kind"] == k] for k in ("analysis", "estate")}
    eligible = {k: list(v) for k, v in strata.items()}
    length_restricted = False
    if not any(p["lines"] > 500 for p in strata["estate"]) and n["analysis"] == 1:
        eligible["analysis"] = [p for p in strata["analysis"] if p["lines"] > 500]
        length_restricted = True
    sample = []
    for k in ("analysis", "estate"):
        ids = [p["s_id"] for p in sorted(eligible[k], key=lambda p: p["s_id"])]
        sample += rng.sample(ids, n[k])
    return {
        "seed": SEED,
        "read_log_commit": READ_LOG_COMMIT,
        "kind_with_two": two,
        "counts": n,
        "length_restricted_analysis": length_restricted,
        "eligible": {k: [p["s_id"] for p in v] for k, v in eligible.items()},
        "population": pop,
        "sample": sample,
    }


if __name__ == "__main__":
    result = draw()
    if "--json" in sys.argv:
        print(json.dumps(result, sort_keys=True))
    else:
        print(json.dumps(result, sort_keys=True, indent=1))
