#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T13:36:40Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on the Professor's process proposal PROCESS-PROPOSAL-CONCEPTS-FIRST.md
(abde5a3c7, sha256 f76f9865...0d0a), P1-P3 and its Q5; P4 not put.
K1 an addendum headed 2026-12-08T13:36:40Z quoting the four answers verbatim, naming the proposal, abde5a3c7 and f76f9865
K2 what it decides (GE's reading marked): P1 triage (K-C, K-P, K-F) from this consolidation on, full treatment for K-C only, one
   script-checked batch pass for K-P and K-F, with the wider promotion (any copy reading as a stronger agreement than its claim, e.g.
   dropping "in direction", "in part" or "Int step", is K-C); P2 copies generated from claim headers (ID, verdict word, label) by a
   script the GE writes and tests, from the next window, existing rows regenerated in the next consolidation's batch pass; P3 the
   verifier on K-C rows only, K-P and K-F by the GE's string script; a Principal exception to the methodology freeze; the GE drafts the
   amendment of Rulebook v1.7 §4 and §6.5 with its checks, in force when the Principal approves that text; until then what is adopted
   applies to this consolidation by this decision
K3 what it does not decide: P4 (the development agenda and its order), not put; the amendment text; the generator script's design;
   the batch pass's checks; whether summaries keep any prose
Usage: python3 -I 03-methodology/checks/check_s0755_process_proposal_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T13:36:40Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Adopt, wider promotion (Recommended)"', '"Adopt (Recommended)"', '"Amend, freeze exception (Recommended)"')
k1 = [s for s in ans + ("PROCESS-PROPOSAL-CONCEPTS-FIRST.md", "abde5a3c7", "f76f9865") if s not in a] if a else ["addendum not found"]
if a and a.count('"Adopt (Recommended)"') < 2: k1.append('P2 and P3 answers')
k2 = [s for s in ("P1", "K-C", "K-P", "K-F", "batch pass", "wider promotion", "stronger agreement", "P2", "generated", "ID, verdict word, label",
                  "next window", "regenerated", "P3", "K-C rows only", "string script", "exception to the methodology freeze",
                  "drafts the amendment", "§4", "§6.5", "approves", "this consolidation", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "P4", "not put", "amendment text", "generator", "prose") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
