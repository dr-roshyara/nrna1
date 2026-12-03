#!/usr/bin/env python3
"""Check for recording the Principal's short note to the Professor (issued between 2026-12-03T18:30:52Z, the commit d5db07de9
it cites, and 18:32:14Z, when the Professor's acknowledgement was relayed). Written before the record.
N1 the note verbatim, with the time bounds stated as bounds (the exact time was not given)
N2 point (2) recorded as a working practice, not rule text; v1.6 unchanged
Usage: python3 -I 03-methodology/checks/check_short_note_practice.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T18:32:14Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
R = [("N1", "keep research progress (what is proved, what is open) separate from implementation progress" in a
            and "18:30:52Z" in a and "exact time" in a and "d5db07de9" in a, "verbatim with bounds"),
     ("N2", "working practice" in a and "not rule text" in a, "a practice")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
