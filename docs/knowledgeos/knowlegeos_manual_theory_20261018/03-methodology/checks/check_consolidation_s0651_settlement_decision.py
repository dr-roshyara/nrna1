#!/usr/bin/env python3
"""Check that the Principal's settlement decision on consolidation S0651-S0684 (2026-12-03T09:34:38Z) is recorded verbatim, with Q7's
unfilled bracket read as no authorisation to resume reading. Written before the record."""
import pathlib, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
need = ["## Addendum 2026-12-03T09:34:38Z: consolidation S0651–S0684 settlement approved",
        "Consolidation S0651–S0684 settlement: approved as proposed (45aa7e4f9), with the Professor's recommendations on Q1 and Q3–Q6.",
        "Q2: SCOPE's \"no source after S0684\" means reading order only.",
        "For the S0651 coding test, the integration's codes for the E/E2 rows listed in proposal §6.3 are treated as unavailable.",
        "Q7: [X-1 continues and reading resumes at S0685 after the settlement / reading holds after the settlement].",
        "Q7 is not decided", "Stage 2 runs as proposal §11 states and stops after the handover."]
miss = [k for k in need if k not in d]
print("PASS C3 recorded verbatim; Q7's bracket read as not decided" if not miss else f"FAIL C3 missing: {miss}")
sys.exit(1 if miss else 0)
