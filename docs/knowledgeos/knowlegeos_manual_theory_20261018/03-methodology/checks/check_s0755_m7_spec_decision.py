#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T20:00:25Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, after an outside reviewer's analysis (the Principal: ChatGPT) of the GE's
proposed M7 and the GE's analysis of it, for the v1.7 methodology fitness review (hold 2026-12-08T19:52:53Z).
K1 an addendum headed 2026-12-08T20:00:25Z quoting the three answers verbatim and naming the hold 19:52:53Z
K2 what it decides (GE's reading marked): the M7 spec (boundary to the hold, batch pass and settlement excluded; four time kinds; activity
   not productivity; each control's added value; rework; decision types; [V]/[I]/[U]) with the GE's additions (principle map P1-P5;
   context limit as a cause; a cross-reference of existing finding IDs; bound of about 2-3 GE hours; unrecorded catches not
   reconstructed); the check before the sheet, shown to the Principal; an independent verifier classifies the [I] columns from records
   only; process records without book or corpus text may go to the outside reviewer; the earlier transcript a reported deviation
K3 what it does not decide: whether v1.7 is retained, amended or reconsidered; the verifier's commission; the earlier transcript's
   content; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_m7_spec_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T20:00:25Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Approve with additions (Recommended)"', '"Independent verifier (Recommended)"', '"Exception: process records (Recommended)"')
k1 = [s for s in ans + ("19:52:53Z", "ChatGPT") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("boundary", "excluded", "four time kinds", "activity", "added value", "rework", "decision types", "[V]", "[I]", "[U]",
                  "P1–P5", "context limit", "cross-reference", "2–3", "not reconstructed", "before the sheet", "independent verifier",
                  "records only", "book or corpus text", "reported deviation", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "retained, amended or reconsidered", "commission", "content", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
