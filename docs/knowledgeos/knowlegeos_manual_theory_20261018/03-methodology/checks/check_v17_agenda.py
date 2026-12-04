#!/usr/bin/env python3
"""Check for the GE's v1.7 agenda (the Principal's instruction 2026-12-04T10:38:37Z, "yes prepare the v1.7 agenda"), written before it.
G1 the agenda exists; states it is preparation, not rule text, and decides nothing; cites the freeze (2026-12-03T11:33:15Z point 5)
   and the S0723 agenda decision (07:29:14Z); says v1.6 stays in force until v1.7 is approved, synchronised and activated
G2 every candidate in the register (V17-nn) is classified exactly once in the agenda's classification table, under one of the
   classes A-F, and no ID is classified that the register lacks
G3 every class-A or class-B row cites evidence: a commit (9 hex) or a decision time
G4 A6 (the severity amendment) is named as an open decision kept apart, not a candidate row
G5 (added after the Principal's decision 2026-12-04T10:55:30Z and Phase A, 51c73bf1f) the agenda records A6 as decided (option B,
   10:55:30Z) and no longer as open; it cites the Phase A report and its origin rates (V1 8 of 94, the Professor's 5 of 12); it
   no longer reads C200's "3 of V2's 4" rows as evidence about V1's fixes alone
Usage: python3 -I 03-methodology/checks/check_v17_agenda.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
reg = (M / "RULEBOOK-v1.7-CANDIDATES.md").read_text(encoding="utf-8")
ids = sorted(set(re.findall(r"^\| (V17-\d\d) \|", reg, re.M)))
P = M / "RULEBOOK-v1.7-AGENDA-20261204.md"
if not P.exists():
    print("G1 FAIL: agenda not found"); sys.exit(1)
t = P.read_text(encoding="utf-8")
g1 = [s for s in ("not rule text", "decides nothing", "2026-12-03T11:33:15Z", "07:29:14Z", "2026-12-04T10:38:37Z",
                  "approved, synchronised and activated") if s not in t]
rows = re.findall(r"^\| (V17-\d\d) \| ([A-F]) \|(.*)$", t, re.M)
seen = [r[0] for r in rows]
g2 = [f"{i} classified {seen.count(i)}x" for i in ids if seen.count(i) != 1] + [f"{i} not in register" for i in seen if i not in ids]
g3 = [i for i, c, rest in rows if c in "AB" and not re.search(r"[0-9a-f]{9}|\d{2}:\d{2}:\d{2}Z", rest)]
g4 = [] if ("A6" in t and not re.search(r"^\| A6 \|", t, re.M)) else ["A6 not kept apart"]
g5 = [s for s in ("2026-12-04T10:55:30Z", "option B", "51c73bf1f", "8 of 94", "5 of 12") if s not in t]
g5 += [b for b in ("is an open decision for the Principal", "3 of V2's 4 \"in part\" rows were V1's stated fixes") if b in t]
R = [("G1", not g1, "status, freeze, route", g1), ("G2", not g2, f"every candidate classified once ({len(ids)})", g2),
     ("G3", not g3, "A and B rows cite evidence", g3), ("G4", not g4, "A6 kept apart", g4),
     ("G5", not g5, "A6 decided; Phase A origin finding", g5)]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
