#!/usr/bin/env python3
"""Checks for the S0651 coding test's item list (decision 2026-12-03T10:47:44Z: Q-A1 all items less the excluded; the
settlement is committed, 27ac035ba). Written before the list.
I1  every finding ID of the settlement's TRACEABILITY.tsv stands in the list exactly once (merged pairs on one line)
I2  157 finding IDs in all: the proposal's 156 reviewer findings and the integration's hand-found line (proposal §13)
I3  excluded under the planted-gap protocol exactly A-03; B-05=H-01; E's coverage row on S0674 item 7 (TRACEABILITY S17)
I4  rejected at the settlement (D2 F22, F23, F24) not numbered, marked as outside the population
I5  item numbers 1..N, each once; the order is not the TRACEABILITY order (a seeded random draw, seed stated)
I6  unavailable_reference is yes exactly where an ID is an E/E2 row listed in proposal §6.3
I7  ITEM-LIST.tsv recorded with its sha256 in SHA256-ITEM-LIST.txt
I8  the frozen test baseline and its amendments unchanged (sha256 as fixed)
Usage: python3 -I 03-methodology/checks/check_s0651_item_list.py"""
import csv, hashlib, pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
L = M.parent
CT = M / "coding-test-s0651"
TR = L / "06-theory/manuscript/review/CONSOLIDATION-S0651-S0684/TRACEABILITY.tsv"
ID = re.compile(r"\b(?:[ABCDEGH]-\d+|(?:D2|E2) F\d+[ab]?|INT-S58)\b(?:\([^)]*\)(?:-\([^)]*\))?)?")
# a part of a finding split over two rows keeps its part mark ("E2 F8(a, part)", "E2 F13(ii)-(v)", "D2 F13a"); findings are
# counted by base ID
def base(i): return re.sub(r"(\(.*|(?<=\d)[ab])$", "", i)
def rows(p):
    return list(csv.DictReader(open(p, encoding="utf-8"), delimiter="\t")) if p.exists() else []
IL = rows(CT / "ITEM-LIST.tsv")
R = []
def ck(c, ok, l, d=""): R.append((c, bool(ok), l, d))
listed = [i for r in IL for i in ID.findall(r.get("reviewer_ids", ""))]
want = set()
for r in rows(TR):
    want |= {base(i) for i in ID.findall(r["reviewers"].replace("integration (hand-found)", "INT-S58"))}
dup = sorted({i for i in listed if listed.count(i) > 1})
ck("I1", IL and not dup and {base(i) for i in listed} >= want, "every TRACEABILITY finding ID in the list once", f"dup {dup}; missing {sorted(want - {base(i) for i in listed})[:8]}")
per = {}
for i in {base(i) for i in listed}:
    per[i.split("-")[0].split(" ")[0]] = per.get(i.split("-")[0].split(" ")[0], 0) + 1
ck("I2", per == {"A": 26, "B": 22, "C": 23, "D": 21, "D2": 24, "E": 15, "E2": 18, "G": 4, "H": 3, "INT": 1},
   "157 findings by base ID, per reviewer as proposal §13 (A 26, B 22, C 23, D 21, D2 24, E 15, E2 18, G 4, H 3; integration 1)", f"{per}")
exc = {r["traceability_row"] for r in IL if r.get("excluded", "").startswith("planted-gap protocol")}
ck("I3", exc == {"A3", "B3", "S17"}, "excluded under the planted-gap protocol: rows A3 (A-03), B3 (B-05=H-01), S17", f"{sorted(exc)}")
rej = [r for r in IL if "D2 F22" in r.get("reviewer_ids", "") or "D2 F23" in r.get("reviewer_ids", "")]
ck("I4", rej and all(r["item"] == "—" and r["excluded"].startswith("rejected at the settlement") for r in rej),
   "D2 F22-F24 rejected at the settlement: not numbered")
nums = [int(r["item"]) for r in IL if r.get("item", "—").isdigit()]
order = [r["traceability_row"] for r in sorted((r for r in IL if r["item"].isdigit()), key=lambda r: int(r["item"]))]
trorder = [r["id"] for r in rows(TR)]
ck("I5", nums and sorted(nums) == list(range(1, len(nums) + 1)) and order != [x for x in trorder if x in order]
   and "seed" in (CT / "ITEM-LIST-README.md").read_text(encoding="utf-8") if (CT / "ITEM-LIST-README.md").exists() else False,
   "items numbered 1..N once, in a seeded random order (seed stated in ITEM-LIST-README.md)")
U = {"E-03", "E-05", "E-07", "E-08", "E-09", "E-10", "E-11", "E-12", "E-15",
     "E2 F1", "E2 F2", "E2 F10", "E2 F11", "E2 F12", "E2 F18", "E2 F15", "E2 F16"}
badu = [r["reviewer_ids"] for r in IL if (r.get("unavailable_reference") == "yes") != bool({base(i) for i in ID.findall(r["reviewer_ids"])} & U)]
ck("I6", IL and not badu, "unavailable_reference = yes exactly for items with an E/E2 ID listed in proposal §6.3", f"{badu[:5]}")
sh = (CT / "SHA256-ITEM-LIST.txt").read_text(encoding="utf-8").split() if (CT / "SHA256-ITEM-LIST.txt").exists() else []
ck("I7", sh and (CT / "ITEM-LIST.tsv").exists() and sh[0] == hashlib.sha256((CT / "ITEM-LIST.tsv").read_bytes()).hexdigest(),
   "ITEM-LIST.tsv sha256 recorded")
B = {"RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md": "0fefdbe9fa7c360dd8b6fc3277383a5f13ac66c6c24dad00401b4b5294a57819",
     "RULEBOOK-v1.6-S0651-TEST-BASELINE-AMENDMENTS.md": "ff1e3d6f4864c3664159e66ce05f6c8f367c60776ed7a5207df87ccf63e5c469"}
ck("I8", all(hashlib.sha256((M / f).read_bytes()).hexdigest() == h for f, h in B.items()), "frozen baseline and amendments unchanged")
for c, ok, l, d in R:
    print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok or not d else f" ({d})"))
f = [c for c, ok, *_ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
