#!/usr/bin/env python3
"""Check for the Principal's two decisions of 2026-12-03T17:56:42Z (answers to the GE's questions): the window_briefs.py
fix authorised; neutral draft commit subjects adopted as a standing practice. Written before the record.
B1 both answers verbatim with their questions
B2 the tool fix: test first; every settlement (window or consolidation) committed since the previous brief, the W9 case
   included; no rule changes
B3 the practice: window and section only, no findings; it is a practice, not rule text (v1.6 frozen); V17-05 stays a candidate
Usage: python3 -I 03-methodology/checks/check_brief_tool_and_subjects_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T17:56:42Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
R = [("B1", a.count('"Authorised (Recommended)"') == 1 and a.count('"Adopted (Recommended)"') == 1
            and "Tool fix: may the GE fix window_briefs.py" in a and "Working practice: from now on" in a, "verbatim"),
     ("B2", all(k in a for k in ("failing test first", "test_window_briefs.py", "consolidation", "W9", "changes no rule")), "the tool fix"),
     ("B3", all(k in a for k in ("window and section", "without findings", "not rule text", "V17-05")), "the practice")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
