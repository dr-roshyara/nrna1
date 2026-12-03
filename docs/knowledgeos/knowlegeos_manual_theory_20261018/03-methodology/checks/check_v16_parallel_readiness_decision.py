#!/usr/bin/env python3
"""Check that the Principal's parallel v1.6 readiness commission (2026-12-03T09:51:24Z) is recorded verbatim, with the GE's three
amendments as issued. Written before the record."""
import pathlib, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
need = ["## Addendum 2026-12-03T09:51:24Z: parallel v1.6 readiness preparation commissioned",
        "Issue with GE amendments (Recommended)", "# Principal Commission — Parallel v1.6 Readiness Preparation",
        "This commission does not approve v1.6, authorise the S0651 coding test, authorise synchronisation or activate v1.6.",
        "## 8. Stop conditions", "The purpose of this commission is to eliminate avoidable waiting time, not to bypass governance gates.",
        "drawn only after the settlement is committed", "empty templates", "grant it by name"]
miss = [k for k in need if k not in d]
print("PASS C5 recorded verbatim with the three amendments" if not miss else f"FAIL C5 missing: {miss}")
sys.exit(1 if miss else 0)
