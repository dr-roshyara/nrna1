#!/usr/bin/env python3
"""Check that the Principal's C193 resumption decision (2026-12-02T22:42:39Z) is recorded verbatim, with the GE's notes.
Written before the record."""
import pathlib, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
need = ["## Addendum 2026-12-02T22:42:39Z: C193 resumption", "Principal Decision – C193 Resumption and S0651–S0684 Consolidation Preparation",
        "Use the existing C193 source set, original brief and copy list.",
        "This decision authorises C193 resumption and settlement only.", "GE notes, for the Principal"]
miss = [k for k in need if k not in d]
print("PASS C1 recorded verbatim with GE notes" if not miss else f"FAIL C1 missing: {miss}")
sys.exit(1 if miss else 0)
