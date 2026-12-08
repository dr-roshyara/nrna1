#!/usr/bin/env python3
"""Check of TRIAL-8196-DELTA-VERIFICATION-PLAN.md against the instruction recorded 2026-12-08T23:18:07Z (structure and completeness only; not the judgement).
Usage: python3 -I 03-methodology/checks/check_trial_8196_delta_plan.py"""
import pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
P = M / "TRIAL-8196-DELTA-VERIFICATION-PLAN.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""
F = []
def ok(c, m):
    if not c: F.append(m)
ok(t != "", "D0 plan exists")
for h in ("## 1.", "## 2.", "## 3.", "## 4.", "## 5.", "## 6.", "## 7."):
    ok(h in t, f"D1 section {h}")
for l in ("[V]", "[I]", "[U]", "[R]"): ok(l in t, f"D2 label {l}")
ids = ["RI-S0731-18", "RI-S0731-19", "RI-S0731-20", "RI-S0733-39", "RI-S0733-40", "B1r1", "E062r2", "E014r1", "E049r1", "E050", "E096", "E145",
       "RI-S0731-2r1", "RI-S0731-3r1", "RI-S0733-3r1", "RI-S0734-5r1", "RI-S0734-9r1", "RI-S0734-20r1", "RI-S0734-28r1",
       "E026r1", "E047r1", "E055r1", "E062r1", "E076r1", "E091r1", "E092r1", "E094r1", "E119r1", "E124r1", "R-105", "R-106", "R-016", "R-019", "R-025"]
ids += [f"E{n}" for n in range(151, 162)]
for i in ids: ok(i in t, f"D3 change list names {i}")
for s in ("L352", "RI-S0733-37", "R-012", "R-016", "V-02", "three places", "twice"): ok(s in t, f"D4 V-02 bundle cites {s}")
for s in ("REVIEWER-INSTRUCTIONS.md", "Stage 1", "Stage 2"): ok(s in t, f"D5 instruction assessment {s}")
ok("NOT SENT" in t, "D6 commission marked NOT SENT")
for a in ("AC2", "AC3", "AC4", "AC5", "AC6"): ok(re.search(rf"\|\s*{a}\s*\|", t), f"D7 criterion row {a}")
ok("disagree" in t.lower(), "D8 disagreements with the reviewer stated")
ok("The Principal decides" in t, "D9 decisions left to the Principal")
ok(not re.search(r"AC5 (is|was) (met|failed)|the trial (is|was) passed|(?<!whether )the trial passed", t, re.I), "D10 no AC5 or pass declaration")
r = subprocess.run(["git", "diff", "--quiet", "dc3360b0d", "--", "06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md"], cwd=M.parent)
ok(r.returncode == 0, "D11 trial entries unchanged since the final state")
r = subprocess.run(["git", "diff", "--quiet", "df8d23f07", "--", "03-methodology/TRIAL-8196-REPORT.md"], cwd=M.parent)
ok(r.returncode == 0, "D12 report unchanged")
for f in F: print("FAIL", f)
print("all checks pass" if not F else f"{len(F)} failing"); sys.exit(1 if F else 0)
