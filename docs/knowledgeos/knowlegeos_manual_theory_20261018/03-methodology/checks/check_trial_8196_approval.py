#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's approval of the §8.196 trial, received at or before 2026-12-08T22:15:48Z
(the GE's first `date -u` after receipt, an upper bound): AskUserQuestion answers and a pasted decision instruction.
K1 an addendum headed 2026-12-08T22:15:48Z with the three answers verbatim and key sentences of the instruction
K2 what it decides (GE's reading marked): Option B; AC1-AC9; package b382eb27a; Professor commission now; verifier commission after the
   Professor's file is committed, in two stages; GE records, inserts the path, verifies, then executes the sequence; report; stop
K3 what it does not decide: Stage B, migration, authority, canonical theory, Rulebook, the hold, S0787, more sources, the rule text
Usage: python3 -I 03-methodology/checks/check_trial_8196_approval.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T22:15:48Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("Option B (Recommended)", "Approve both (Recommended)", "Send both in sequence (Recommended)",
                  "**Baseline:** APPROVE OPTION B", "**Trial package:** APPROVE the package at commit `b382eb27a` as the governing execution specification.",
                  "These approvals concern this five-source trial only.") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("6a8a08ff6", "BOOK-FROZEN-B", "two stages", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "Stage B", "migration", "S0787", "rule text") if s not in a]
R = [("K1", k1, "addendum, decisions verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
