#!/usr/bin/env python3
"""Check of TRIAL-8196-DELTA-VERIFICATION-PLAN-R2.md against the instruction recorded 2026-12-08T23:40:04Z (structure and completeness; not the judgement).
Usage: python3 -I 03-methodology/checks/check_trial_8196_delta_plan_r2.py"""
import pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent; L = M.parent
P = M / "TRIAL-8196-DELTA-VERIFICATION-PLAN-R2.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""
F = []
def ok(c, m):
    if not c: F.append(m)
ok(t != "", "G0 R2 exists")
def same(rev, path): return subprocess.run(["git", "diff", "--quiet", rev, "--", path], cwd=L).returncode == 0
for rev, path in (("214a452f8", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R1.md"), ("8e0b3eec7", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN.md"),
                  ("dc3360b0d", "06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md"), ("df8d23f07", "03-methodology/TRIAL-8196-REPORT.md"),
                  ("63997aa88", "06-theory/manuscript/review/TRIAL-8196/VERIFIER-REPORT.md"), ("4ab095ee2", "06-theory/manuscript/review/TRIAL-8196/INVENTORY.md")):
    ok(same(rev, path), f"G1 unchanged: {path}")
rows = re.findall(r"^\| (M-\d\d) \|", t, re.M)
ok(rows == [f"M-{i:02d}" for i in range(1, 60)], f"G2 rows M-01..M-59 in order ({len(rows)})")
m54 = (re.search(r"^\| M-54 \|.*$", t, re.M) or [""])[0]
ac7 = (re.search(r"^\| AC7 \|.*$", t, re.M) or [""])[0]
ok("AC7" in m54 and ac7.split("|")[2].strip().lower().startswith("yes"), "G3 M-54 and the AC7 row agree")
ok("M-54" in ac7, "G3b AC7 row names M-54")
ok(re.search(r"^## .*[Cc]oncept-tag protocol", t, re.M), "G4 dedicated concept-tag protocol section")
for o in ("supported assignment", "unsupported assignment", "justified removal", "unjustified removal", "inconsistent application", "inconclusive evidence"):
    ok(t.count(o) >= 2, f"G5 tag outcome {o!r} in protocol and commission")
for s in ("new to this trial register", "new relative to the frozen book", "new relative to the examined source set", "beyond the KnowledgeOS corpus", "universal"):
    ok(s in t, f"G6 novelty distinction {s!r}")
ok(re.search(r"^## .*M-01.*M-05", t, re.M), "G7 M-01–M-05 comparison scope section")
for s in ("must not claim to have independently established", "remains unresolved", "no wider access"):
    ok(s in t, f"G8 M-57 limitation {s!r}")
ok("NOT SENT" in t and "Opus" in t and "limited model variation within the same model family" in t, "G9 NOT SENT, Opus, model wording")
ok(re.search(r"^## .*[Cc]orrection log", t, re.M), "G10 correction log")
for s in ("R-040", "R-041", "R-047", "search miss", "blocked", "sha256", "none of these fits"): ok(s in t, f"G11 retained {s!r}")
ok("disagree" in t.lower(), "G12 disagreements stated")
ok(not re.search(r"AC\d (is|was) (met|passed|failed)|the trial (is|was) passed|(?<!whether )the trial passed", t, re.I), "G13 no declaration")
for f in F: print("FAIL", f)
print("all checks pass" if not F else f"{len(F)} failing"); sys.exit(1 if F else 0)
