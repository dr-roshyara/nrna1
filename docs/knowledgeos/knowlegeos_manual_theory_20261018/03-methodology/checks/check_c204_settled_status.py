#!/usr/bin/env python3
"""The GE's check on C204's settled status lines, written before them (practice (1): written only in the settlement commit).
Pattern: check_c203_settled_status.py, under Rulebook v1.7 (one verifier, on Sonnet; no V2).
S1 SETTLEMENT head: "Status: settled", V1 (sha256 c4475394…) with 17 faithful / 7 faithful in part / 0 not faithful, V1's
   fixes applied in its exact wording, the GE's string check (check_c204_v1_fixes.py), practice (1) cited
   "(issued by 2026-12-03T19:04:20Z"; no "awaiting" and no "not committed"
S2 §8.198's status line, index row 213, map line 372 and change-log row(s) "C204": settled; none still reads "awaiting" or
   "not committed"; the section's status line names VERIFIER-REPORT-V1.md
S3 the GE's string check of V1's fixes still passes
S4 SETTLEMENT §7 records V1's own deviations (V1's report, "Your own deviations": paths built from a shell variable, one
   refused and one run; `cd` before tools) beside W1's glob that ran
S5 SETTLEMENT records V1's M-3 alternative B (not applied; only fix A, V1's exact fix) as an open point
Usage: python3 -I 03-methodology/checks/check_c204_settled_status.py"""
import pathlib, subprocess, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C204-S0746-S0754"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
head = next((l for l in st.splitlines() if l.startswith("**Status")), "")
need = ["**Status: settled**", "c4475394", "17 faithful", "7 faithful in part", "0 not faithful",
        "check_c204_v1_fixes.py", "(issued by 2026-12-03T19:04:20Z"]
s1 = [n for n in need if n not in head] + [b for b in ("awaiting", "not committed") if b in head]
S = C8 / "08.198-krishna-and-the-saarathi-role-the-frame-kept-with-the-knower-relevance-kept-from-knowledge-and-zero-applied-to-the-model.md"
sf = S.read_text(encoding="utf-8").splitlines()
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
places = {"§8.198 status": next((l for l in sf if l.startswith("Status:")), ""),
          "index 213": first(C8 / "08.00-index.md", "| 8.198 |"), "map 372": first(T / "THEORY-MAP.md", "- **Window C204**"),
          "change log": "\n".join(l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "C204" in l)}
s2 = []
for k, t in places.items():
    if "settled" not in t: s2.append(f"{k}: no 'settled'")
    for b in ("awaiting", "not committed"):
        if b in t: s2.append(f"{k}: still '{b}'")
s2 += [f"§8.198 status: lacks {n}" for n in ("VERIFIER-REPORT-V1.md",) if n not in places["§8.198 status"]]
s3 = subprocess.run(["python3", "-I", str(L / "03-methodology/checks/check_c204_v1_fixes.py")], capture_output=True).returncode == 0
s7 = st.split("## 7.", 1)[1].split("\n## ", 1)[0] if "## 7." in st else ""
v = s7.split("V1", 1)[1] if "V1" in s7 else ""
s4 = "shell variable" in v and "cd" in v and "glob" in s7
s5 = "alternative B" in st
R = [("S1", not s1, "SETTLEMENT head", s1), ("S2", not s2, "status lines settled", s2), ("S3", s3, "V1 fix strings still pass", []),
     ("S4", s4, "§7 records V1's own deviations", []), ("S5", s5, "M-3 alternative B recorded", [])]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
