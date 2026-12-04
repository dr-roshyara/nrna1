#!/usr/bin/env python3
"""The GE's check on C202's settled status lines, written before them (practice (1): written only in the settlement commit).
Pattern: check_c201_settled_status.py, under Rulebook v1.7 (one verifier, on Sonnet; no V2).
S1 SETTLEMENT head: "Status: settled", V1 (sha256 c0558a97…) with 37 faithful / 13 faithful in part / 0 not faithful, its
   fixes named by V1's own labels F-1 … F-10 applied in V1's exact wording, the GE's string check (check_c202_v1_fixes.py),
   practice (1) cited "(issued by 2026-12-03T19:04:20Z"; no "awaiting" and no "not committed"
S2 §8.196's status line, index row 211, map line 370 and change-log row(s) "C202": settled; none still reads "awaiting" or
   "not committed"; the section's status line names VERIFIER-REPORT-V1.md, F-1 and F-10
S3 the GE's string check of V1's fixes still passes
S4 SETTLEMENT §7 records V1's own glob reads beside the Professor's (V1's report, "My own deviations")
Usage: python3 -I 03-methodology/checks/check_c202_settled_status.py"""
import pathlib, subprocess, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C202-S0731-S0736"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
head = next((l for l in st.splitlines() if l.startswith("**Status")), "")
need = ["**Status: settled**", "c0558a97", "37 faithful", "13 faithful in part", "0 not faithful", "F-1", "F-10",
        "check_c202_v1_fixes.py", "(issued by 2026-12-03T19:04:20Z"]
s1 = [n for n in need if n not in head] + [b for b in ("awaiting", "not committed") if b in head]
sf = next(C8.glob("08.196-*.md")).read_text(encoding="utf-8").splitlines()
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
places = {"§8.196 status": next((l for l in sf if l.startswith("Status:")), ""),
          "index 211": first(C8 / "08.00-index.md", "| 8.196 |"), "map 370": first(T / "THEORY-MAP.md", "- **Window C202**"),
          "change log": "\n".join(l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "C202" in l)}
s2 = []
for k, t in places.items():
    if "settled" not in t: s2.append(f"{k}: no 'settled'")
    for b in ("awaiting", "not committed"):
        if b in t: s2.append(f"{k}: still '{b}'")
s2 += [f"§8.196 status: lacks {n}" for n in ("VERIFIER-REPORT-V1.md", "F-1", "F-10") if n not in places["§8.196 status"]]
s3 = subprocess.run(["python3", "-I", str(L / "03-methodology/checks/check_c202_v1_fixes.py")], capture_output=True).returncode == 0
s7 = st.split("## 7.", 1)[1].split("\n## ", 1)[0] if "## 7." in st else ""
s4 = "V1" in s7 and "glob" in s7.split("V1", 1)[1]
R = [("S1", not s1, "SETTLEMENT head", s1), ("S2", not s2, "status lines settled", s2), ("S3", s3, "V1 fix strings still pass", []),
     ("S4", s4, "§7 records V1's glob reads", [])]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
