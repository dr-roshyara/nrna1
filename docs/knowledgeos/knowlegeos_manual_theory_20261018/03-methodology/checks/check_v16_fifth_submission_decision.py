#!/usr/bin/env python3
"""Check that the Principal's decision on the fifth-round submission (2026-12-03T09:39:13Z) is recorded verbatim, with the choices the
Principal made filled in, and the GE's clarification on V5-7. Written before the record."""
import pathlib, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
need = ["## Addendum 2026-12-03T09:39:13Z: Rulebook v1.6 fifth-round submission decided",
        "1. V5-1 to V5-10 and the parts resolved in part: carried, with a corrections-only edit of the record errors V5-1, V5-8, V5-9, V5-10, checked first, without a further verification.",
        "2. V5-7: the change-log grant is for the S0651 test only.",
        "3. V5-10: keep the role wording.",
        "This decision does not approve, synchronise or activate v1.6.",
        "V5-7 changes rule text", "carried to the approval decision"]
miss = [k for k in need if k not in d]
print("PASS C4 recorded verbatim with the choices made; V5-7 carried as a rule-text change" if not miss else f"FAIL C4 missing: {miss}")
sys.exit(1 if miss else 0)
