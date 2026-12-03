#!/usr/bin/env python3
"""Check for the v1.7 candidate register (RULEBOOK-v1.7-CANDIDATES.md). Written before the register.
The register records candidates; it opens no v1.7 work (freeze, decision 2026-12-03T11:33:15Z point 5) and decides nothing.
K1 exists; states it opens no v1.7 work and decides nothing; cites the freeze
K2 each candidate row: an ID (V17-nn), a source with a commit or decision time, occurrences, the evidence that would justify it, a status
K3 the known candidates are present: the qualifications draft (edd7399b7, a9b097365); record restatements outside the qualifier
   checks (C194 E-26/E-29); verifier starting context exposing outcomes (C194 V2); P3 question-driven spans (G2, c389c8655)
K4 kept apart, not candidates: A6 (an open decision) and window_briefs.py (a tooling fix awaiting authorisation)
Usage: python3 -I 03-methodology/checks/check_v17_candidates.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
P = M / "RULEBOOK-v1.7-CANDIDATES.md"; D = P.read_text(encoding="utf-8") if P.exists() else ""
rows = [l for l in D.splitlines() if re.match(r"^\| V17-\d\d \|", l)]
ok2 = bool(rows) and all(len(l.split("|")) >= 8 and re.search(r"[0-9a-f]{9}|\d{4}-\d{2}-\d{2}T", l) for l in rows)
tbl = "\n".join(rows)
R = [("K1", "opens no v1.7 work" in D and "decides nothing" in D and "2026-12-03T11:33:15Z" in D, "status and freeze"),
     ("K2", ok2, "each row complete", ),
     ("K3", all(k in tbl for k in ("edd7399b7", "a9b097365", "E-26", "E-29", "V2", "c389c8655", "V17-07", "derived status", "171017865")), "the known candidates"),
     ("K4", "A6" in D and "window_briefs.py" in D and "not candidates" in D and "A6" not in tbl, "A6 and the tool fix kept apart")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
