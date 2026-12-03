#!/usr/bin/env python3
"""Check for the GE's preparation of the next theory turn (decision R-2/R-3, 2026-12-03T18:13:42Z). Written before the preparation.
P1 status: a preparation, not a commission or a research question; decides nothing; opens at S0723's development agenda; cites the decision
P2 extends §9.22 (part 2), no second model: the six Fd rows without proof tables named (2, 9b, 14, 16, 21, 30), law 1 as the pattern
P3 premises decided vs open listed; disproof conditions; sources (book-only, reading position unchanged); limits
P4 (amendment 2026-12-03, after the adviser review) methods: statement before code; extend the existing finite models (ce_model.py), no
   second model; minimal countermodels; SMT only as a recorded method (z3 not installed); row 30 scoped to T9-18; a bound proves only within it
Usage: python3 -I 03-methodology/checks/check_turn_preparation_derivation_chain.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
P = M / "THEORY-TURN-PREPARATION-DERIVATION-CHAIN-PART2-20261203.md"; t = P.read_text(encoding="utf-8") if P.exists() else ""
rows = re.findall(r"^\| \*\*(2|9b|14|16|21|30)\*\* \|", t, re.M)
R = [("P1", all(k in t for k in ("preparation", "not a commission", "decides nothing", "S0723", "development agenda", "2026-12-03T18:13:42Z")), "status"),
     ("P2", sorted(rows) == sorted(["2", "9b", "14", "16", "21", "30"]) and "§9.22.4" in t and "no second" in t, "the six rows; extends §9.22"),
     ("P3", all(k in t for k in ("Decided premises", "Open, not to be used as decided", "DC2-", "book-only", "reading position", "Limits")), "premises, disproof, sources, limits"),
     ("P4", all(k in t for k in ("before any code", "ce_model.py", "minimal countermodel", "z3", "T9-18", "only within its bound", "Amended 2026-12-03")), "methods amended")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
