#!/usr/bin/env python3
"""The GE's check on C200's settled status lines, written before them (practice (1): written only in the settlement commit).
Pattern: check_c199_settled_status.py.
S1 SETTLEMENT head: "Status: settled", V1 (sha256 a770d869…) with 45/22/0, V2 (sha256 ae3b4d66…) with 24/4/0, V2's fixes under the
   standing default 2026-12-04T07:15:22Z (16d68bae1), practice (1) cited "(issued by 2026-12-03T19:04:20Z"; no "awaiting" and no
   "not committed"
S2 §8.194's status line, index row 209, map line 368 and change-log row(s) "C200": settled, naming V1 and V2 and the standing
   default (in the section's status line); none still reads "awaiting" or "not committed"
Usage: python3 -I 03-methodology/checks/check_c200_settled_status.py"""
import pathlib, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C200-S0721-S0723"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
head = next((l for l in st.splitlines() if l.startswith("**Status")), "")
need = ["**Status: settled**", "a770d869", "45 faithful", "22 faithful in part", "ae3b4d66", "24 faithful", "4 faithful in part",
        "0 not faithful", "2026-12-04T07:15:22Z", "(issued by 2026-12-03T19:04:20Z"]
s1 = [n for n in need if n not in head] + [b for b in ("awaiting", "not committed") if b in head]
sf = next(C8.glob("08.194-*.md")).read_text(encoding="utf-8").splitlines()
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
places = {"§8.194 status": next((l for l in sf if l.startswith("Status:")), ""),
          "index 209": first(C8 / "08.00-index.md", "| 8.194 |"), "map 368": first(T / "THEORY-MAP.md", "- **Window C200**"),
          "change log": "\n".join(l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "C200" in l)}
s2 = []
for k, t in places.items():
    if "settled" not in t: s2.append(f"{k}: no 'settled'")
    for b in ("awaiting", "not committed"):
        if b in t: s2.append(f"{k}: still '{b}'")
st194 = places["§8.194 status"]
s2 += [f"§8.194 status: lacks {n}" for n in ("VERIFIER-REPORT-V1.md", "VERIFIER-REPORT-V2.md", "2026-12-04T07:15:22Z") if n not in st194]
R = [("S1", not s1, "SETTLEMENT head", s1), ("S2", not s2, "status lines settled", s2)]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
