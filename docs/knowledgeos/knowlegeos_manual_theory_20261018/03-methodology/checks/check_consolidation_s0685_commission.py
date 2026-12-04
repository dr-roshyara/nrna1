#!/usr/bin/env python3
"""Check for the GE's proposed commission of the consolidation S0685-S0723 (decisions 2026-12-04T11:11:05Z and 11:30:19Z), written
before it.
P1 a proposal: nothing started, frozen or dispatched; cites 11:11:05Z and 11:30:19Z; Rulebook v1.6 governs
P2 every window C194-C200 with its section and settlement commit; each commit exists
P3 rotation: Ch. 9, with its last full review (S0503-S0527); every Ch. 9 section file 09.01-09.23 exists
P4 the span's sections §8.188-§8.194 exist; the coverage basis names each window's STEP1-INVENTORY-W1.md, and each exists
P5 the review design of v1.6 §12: one full reader, a second blind reader on a different model, integration review, concordance,
   qualifier check, carry list, development agenda, coding, token measurement, settlement verifier
P6 the planted-gap test: states that S0651-S0684 carried one (so none is due under "every second"), that it is for the Principal to
   confirm, and that the protocol goes to the Principal before anything is commissioned; X-1 continues
P7 the sources decided not read (S0689, S0690, S0701, S0702, S0705, S0714, S0722) listed; the carry list CARRY-TO-S0685-ONWARD.md named
Usage: python3 -I 03-methodology/checks/check_consolidation_s0685_commission.py"""
import pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent; L = M.parent; T = L / "06-theory/manuscript"; R = T / "review"
P = R / "CONSOLIDATION-S0685-S0723-PROPOSED-COMMISSION.md"
if not P.exists():
    print("P1 FAIL: commission not found"); sys.exit(1)
t = P.read_text(encoding="utf-8")
p1 = [s for s in ("proposal", "Nothing in it is started, frozen or dispatched", "2026-12-04T11:11:05Z", "2026-12-04T11:30:19Z", "Rulebook v1.6") if s not in t]
W = {"C194": ("§8.188", "171017865"), "C195": ("§8.189", "399f9de77"), "C196": ("§8.190", "31ab4bac2"), "C197": ("§8.191", "38ba42e34"),
     "C198": ("§8.192", "80064811b"), "C199": ("§8.193", "8a8842408"), "C200": ("§8.194", "e2a8edcf1")}
p2 = []
for w, (s, h) in W.items():
    row = next((l for l in t.splitlines() if l.startswith(f"| {w} ")), "")
    if s not in row or h not in row: p2.append(f"{w} row lacks {s} or {h}")
    if subprocess.run(["git", "cat-file", "-e", h], cwd=L).returncode: p2.append(f"{h} not a commit")
p3 = [s for s in ("Ch. 9", "S0503–S0527") if s not in t]
p3 += [f"09.{i:02d} missing" for i in range(1, 24) if not list((T / "chapter_09").glob(f"09.{i:02d}-*.md"))]
p4 = [f"08.{n} missing" for n in range(188, 195) if not list((T / "chapter_08").glob(f"08.{n}-*.md"))]
dirs = [d for d in R.iterdir() if re.match(r"C(19[4-9]|200)-", d.name)]
p4 += [f"{d.name} inventory" for d in dirs if not (d / "STEP1-INVENTORY-W1.md").exists() or d.name not in t]
p4 += [] if len(dirs) == 7 else [f"{len(dirs)} window folders"]
p5 = [s for s in ("one full reader", "second reader", "different model", "integration review", "concordance", "qualifier check",
                  "carry list", "development agenda", "coding", "token measurement", "verifier") if s not in t]
pg = (re.search(r"^## .*[Pp]lanted-gap.*?(?=^## |\Z)", t, re.M | re.S) or [""])[0]
p6 = [s for s in ("S0651–S0684", "every second", "confirm", "before anything is commissioned") if s not in pg]
p6 += [] if "X-1 continues" in t else ["X-1 continues"]
p7 = [s for s in ("S0689", "S0690", "S0701", "S0702", "S0705", "S0714", "S0722", "CARRY-TO-S0685-ONWARD.md") if s not in t]
Rr = [("P1", p1, "proposal"), ("P2", p2, "windows"), ("P3", p3, "rotation Ch. 9"), ("P4", p4, "sections and coverage basis"),
      ("P5", p5, "review design"), ("P6", p6, "planted-gap and X-1"), ("P7", p7, "unread sources and carry list")]
for c, dd, l in Rr: print(("PASS " if not dd else "FAIL ") + c + " " + l + ("" if not dd else f" ({dd})"))
f = [c for c, dd, _ in Rr if dd]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
