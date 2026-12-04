#!/usr/bin/env python3
"""The GE's check on C201's settled status lines, written before them (practice (1): written only in the settlement commit).
Pattern: check_c200_settled_status.py, under Rulebook v1.7 (one verifier, on Sonnet; no V2).
S1 SETTLEMENT head: "Status: settled", V1 (sha256 83f5ec1c…) with 46 faithful / 4 faithful in part / 0 not faithful, its 13
   corrections X-01–X-13 applied in V1's exact wording, the GE's string check (check_c201_v1_fixes.py), practice (1) cited
   "(issued by 2026-12-03T19:04:20Z"; no "awaiting" and no "not committed"
S2 §8.195's status line, index row 210, map line 369 and change-log row(s) "C201": settled; none still reads "awaiting" or
   "not committed"; the section's status line names VERIFIER-REPORT-V1.md and X-01–X-13
S3 the GE's string check of V1's fixes still passes
Usage: python3 -I 03-methodology/checks/check_c201_settled_status.py"""
import pathlib, subprocess, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C201-S0724-S0730"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
head = next((l for l in st.splitlines() if l.startswith("**Status")), "")
need = ["**Status: settled**", "83f5ec1c", "46 faithful", "4 faithful in part", "0 not faithful", "X-01", "X-13",
        "check_c201_v1_fixes.py", "(issued by 2026-12-03T19:04:20Z"]
s1 = [n for n in need if n not in head] + [b for b in ("awaiting", "not committed") if b in head]
sf = next(C8.glob("08.195-*.md")).read_text(encoding="utf-8").splitlines()
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
places = {"§8.195 status": next((l for l in sf if l.startswith("Status:")), ""),
          "index 210": first(C8 / "08.00-index.md", "| 8.195 |"), "map 369": first(T / "THEORY-MAP.md", "- **Window C201**"),
          "change log": "\n".join(l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "C201" in l)}
s2 = []
for k, t in places.items():
    if "settled" not in t: s2.append(f"{k}: no 'settled'")
    for b in ("awaiting", "not committed"):
        if b in t: s2.append(f"{k}: still '{b}'")
s2 += [f"§8.195 status: lacks {n}" for n in ("VERIFIER-REPORT-V1.md", "X-01", "X-13") if n not in places["§8.195 status"]]
s3 = subprocess.run(["python3", "-I", str(L / "03-methodology/checks/check_c201_v1_fixes.py")], capture_output=True).returncode == 0
R = [("S1", not s1, "SETTLEMENT head", s1), ("S2", not s2, "status lines settled", s2), ("S3", s3, "V1 fix strings still pass", [])]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
