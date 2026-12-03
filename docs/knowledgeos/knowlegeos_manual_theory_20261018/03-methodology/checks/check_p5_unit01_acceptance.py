#!/usr/bin/env python3
"""Check for the Principal's acceptance of P5 unit 01 (issued 2026-12-03T12:16:42Z). Written before the record.
U1 the acceptance recorded verbatim; U2 the unfilled order bracket stated as deciding nothing; U3 the unit's commit and
the GE's check named. Usage: python3 -I 03-methodology/checks/check_p5_unit01_acceptance.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T12:16:42Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
V = ('P5 unit 01 is accepted (7aa8e915a), with the GE\'s notes: the Relationships "holds" is the outline\'s mark (VALIDATED '
     'concepts, scoped), not a primitive result; the Authority outline mark goes to the next Ch. 1 consolidation.')
R = [("U1", V in a, "acceptance verbatim"), ("U2", "unfilled" in a and "decides nothing" in a, "order bracket decides nothing"),
     ("U3", "7aa8e915a" in a and "acceptance checks" in a, "the unit and the GE's check named")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
