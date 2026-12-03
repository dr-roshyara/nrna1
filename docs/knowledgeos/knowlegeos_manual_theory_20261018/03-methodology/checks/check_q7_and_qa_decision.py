#!/usr/bin/env python3
"""Check that the Principal's decision of 2026-12-03T10:47:44Z (Q7: reading holds until v1.6; Q-A1 to Q-A5 accepted as
recommended; "prepare to finish v1.6 first") is recorded verbatim, without reading it as approval of v1.6, as authorisation
of the coding test (Q-A6), or as a waiver of the 2026-12-02T22:19:11Z §2 condition. Written before the record.
Usage: python3 -I 03-methodology/checks/check_q7_and_qa_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T10:47:44Z.*?(?=^## Addendum|\Z)", d, re.M | re.S)
a = m.group(0) if m else ""
need = ["the next window must start with v1.6", "Hold reading until v1.6 (Recommended)", "Accept all five (Recommended)",
        "so prepare to finish v1.6 firs", "Q-A6 is not decided", "does not approve v1.6", "2026-12-02T22:19:11Z §2 stands",
        "S0685 is not read"]
miss = [k for k in need if k not in a]
print("PASS Q1 recorded verbatim, with what it does not decide" if not miss else f"FAIL Q1 missing: {miss}")
sys.exit(1 if miss else 0)
