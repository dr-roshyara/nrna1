#!/usr/bin/env python3
"""Check for the GE's response matrix to the v1.7 reviews L and T, written before it.
M1 the matrix cites both reports with their sha256 (1f939d2b..., c5d20dee...) and decides nothing
M2 every finding L-1..L-23 and T-1..T-23 has exactly one row, with a disposition from: accept · accept in part · to the Principal ·
   no change; "accept in part" and "no change" rows give a reason
M3 a "Questions for the Principal" section lists every row marked "to the Principal"
Usage: python3 -I 03-methodology/checks/check_v17_response_matrix.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent; P = M / "RULEBOOK-v1.7-REVIEW-RESPONSE-MATRIX.md"
if not P.exists():
    print("M1 FAIL: matrix not found"); sys.exit(1)
t = P.read_text(encoding="utf-8")
m1 = [s for s in ("1f939d2b", "c5d20dee", "decides nothing") if s not in t]
rows = {}
for l in t.splitlines():
    m = re.match(r"^\| ([LT]-\d+) \|", l)
    if m: rows.setdefault(m.group(1), []).append(l)
DISP = ("accept in part", "to the Principal", "no change", "accept")
m2 = []
for k in [f"L-{i}" for i in range(1, 24)] + [f"T-{i}" for i in range(1, 24)]:
    r = rows.get(k, [])
    if len(r) != 1: m2.append(f"{k}: {len(r)} rows"); continue
    d = next((x for x in DISP if f"**{x}**" in r[0]), None)
    if not d: m2.append(f"{k}: no disposition")
    elif d in ("accept in part", "no change") and "reason" not in r[0].lower(): m2.append(f"{k}: no reason")
q = (re.search(r"^## Questions for the Principal.*?(?=^## |\Z)", t, re.M | re.S) or [""])[0]
m3 = [k for k, r in rows.items() if "**to the Principal**" in r[0] and k not in q] + ([] if q else ["section missing"])
R = [("M1", m1, "reports cited"), ("M2", m2, "every finding disposed once"), ("M3", m3, "questions listed")]
for c, dd, l in R: print(("PASS " if not dd else "FAIL ") + c + " " + l + ("" if not dd else f" ({dd})"))
f = [c for c, dd, _ in R if dd]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
