#!/usr/bin/env python3
"""Check of TRIAL-8196-DELTA-VERIFICATION-PLAN-R1.md against the instruction recorded 2026-12-08T23:30:01Z (structure and completeness; not the judgement).
Usage: python3 -I 03-methodology/checks/check_trial_8196_delta_plan_r1.py"""
import pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent; L = M.parent
P = M / "TRIAL-8196-DELTA-VERIFICATION-PLAN-R1.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""
F = []
def ok(c, m):
    if not c: F.append(m)
ok(t != "", "E0 R1 exists")
def same(rev, path): return subprocess.run(["git", "diff", "--quiet", rev, "--", path], cwd=L).returncode == 0
ok(same("8e0b3eec7", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN.md"), "E1 prior plan unchanged")
ok(same("dc3360b0d", "06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md"), "E2 entries unchanged")
ok(same("df8d23f07", "03-methodology/TRIAL-8196-REPORT.md"), "E3 report unchanged")
ok(same("63997aa88", "06-theory/manuscript/review/TRIAL-8196/VERIFIER-REPORT.md"), "E4 V-report unchanged")
ok(same("4ab095ee2", "06-theory/manuscript/review/TRIAL-8196/INVENTORY.md"), "E5 inventory unchanged")
for c in ("dc3360b0d", "63997aa88", "4ab095ee2", "df8d23f07", "8e0b3eec7"): ok(c in t, f"E6 baseline {c}")
rows = re.findall(r"^\| (M-\d\d) \|", t, re.M)
ok(len(rows) >= 58 and len(set(rows)) == len(rows), f"E7 master matrix rows unique, >= 58 (found {len(rows)})")
for r in re.findall(r"^\| M-\d\d \|.*$", t, re.M):
    ok(re.search(r"\|\s*(yes[^|]*|no[^|]*)\s*\|\s*$", r), f"E8 inclusion column on {r[:12]}")  # widened after RED: "yes, in part" is a valid, explicit entry
ids = ["RI-S0731-18", "RI-S0731-19", "RI-S0731-20", "RI-S0733-39", "RI-S0733-40", "E062r2", "E014r1", "E049r1", "E050", "E096", "E145",
       "RI-S0731-2r1", "RI-S0731-3r1", "RI-S0733-3r1", "RI-S0734-5r1", "RI-S0734-9r1", "RI-S0734-20r1", "RI-S0734-28r1", "B1r1",
       "E026r1", "E047r1", "E055r1", "E062r1", "E076r1", "E091r1", "E092r1", "E094r1", "E119r1", "E124r1", "R-016", "R-105", "R-106",
       "R-019", "R-025", "CON-0109", "CON-0237", "CON-0241", "CON-0064", "CON-0001", "CON-0086", "CON-0228", "RI-S0733-4"] + [f"E{n}" for n in range(151, 162)]
for i in ids: ok(i in t, f"E9 names {i}")
for i in range(1, 10): ok(re.search(rf"^\| AC{i} \|", t, re.M), f"E10 AC{i} row")
ok("NOT SENT" in t, "E11 commission NOT SENT")
for s in ("R-040", "R-041", "R-047", "none of the", "blocked", "unexpected", "search miss", "limited model variation within the same model family", "sha256"):
    ok(s in t, f"E12 commission/controls contain {s!r}")
for q in range(1, 7): ok(re.search(rf"^\s*>?\s*{q}\. ", t, re.M), f"E13 numbered question {q}")
ok("excluded" in t.lower() and "reason" in t.lower(), "E14 exclusions with reasons")
ok("disagree" in t.lower(), "E15 disagreements stated")
ok("Decisions reserved for the Principal" in t, "E16 decisions list")
ok(not re.search(r"AC\d (is|was) (met|passed|failed)|the trial (is|was) passed|(?<!whether )the trial passed", t, re.I), "E17 no declaration")
for f in F: print("FAIL", f)
print("all checks pass" if not F else f"{len(F)} failing"); sys.exit(1 if F else 0)
