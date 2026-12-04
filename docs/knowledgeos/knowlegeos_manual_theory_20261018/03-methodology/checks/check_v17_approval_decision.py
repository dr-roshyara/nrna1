#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's approval of Rulebook v1.7, 2026-12-04T12:26:51Z, and for the
approved file's state.
A1 an addendum headed 2026-12-04T12:26:51Z; the Principal's words verbatim ("approve v1.7 as recommended"); the approved text named by
   commit bef609a95 and sha256 02d1e2f2...
A2 "as recommended" spelled out from RULEBOOK-v1.7-APPROVAL-PACKAGE.md §7: approved; the five departures confirmed; O4 reworded at
   synchronisation; verifier access to cited lines of an excluded-list source the Professor checked allowed; the stop list pointed to
   at synchronisation; the approval record is this entry; synchronisation in two parts
A3 the Departures section copied into this entry verbatim; what it does not decide (activation, A6 in force before its test, X-6,
   synchronisation of shared documents during the consolidation); v1.6 in force until activation
A4 RULEBOOK-v1.7.md: header says APPROVED 2026-12-04T12:26:51Z and not in force until its activation; the Departures section is gone;
   the rule text above it is unchanged from bef609a95 apart from the Status row
Usage: python3 -I 03-methodology/checks/check_v17_approval_decision.py"""
import pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T12:26:51Z.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
old = subprocess.run(["git", "show", "bef609a95:./RULEBOOK-v1.7.md"], cwd=M, capture_output=True, text=True).stdout
olddep = old.split("\n## Departures from the draft", 1)[1] if "\n## Departures from the draft" in old else "@@"
a1 = [s for s in ("\"approve v1.7 as recommended\"", "bef609a95", "02d1e2f2f62feb26fd65edd5fc6231dd397aee74616d53fe1ff919e8cd53c941") if s not in a] if a else ["addendum not found"]
a2 = [s for s in ("approved", "departures", "confirmed", "O4", "at synchronisation", "cited lines", "excluded-list source", "stop list",
                  "approval record is this entry", "two parts") if s not in a]
a3 = (["Departures section not copied verbatim"] if olddep.strip() not in a else []) + \
     [s for s in ("does not decide", "activation", "S0651", "X-6", "during the consolidation", "`RULEBOOK-v1.6.md` stays in force") if s not in a]
t = (M / "RULEBOOK-v1.7.md").read_text(encoding="utf-8")
stat = next((l for l in t.splitlines() if l.startswith("| Status |")), "")
strip = lambda s: "\n".join(l for l in s.split("\n## Departures from the draft", 1)[0].splitlines() if not l.startswith("| Status |"))
a4 = [s for s in ("APPROVED 2026-12-04T12:26:51Z", "not in force until its activation") if s not in stat]
a4 += ["Departures section still present"] if "## Departures from the draft" in t else []
a4 += [] if strip(t).rstrip() == strip(old).rstrip() else ["rule text changed beyond the Status row"]
R = [("A1", a1, "addendum, words, approved text"), ("A2", a2, "as recommended, spelled out"), ("A3", a3, "departures moved; limits"), ("A4", a4, "approved file state")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
