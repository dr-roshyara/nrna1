#!/usr/bin/env python3
"""Check for the GE's Rulebook v1.7 draft (change set against v1.6), written before it (the Principal's decision 2026-12-04T11:11:05Z:
"open the S0723 consolidation, decide class B on the draft").
D1 status: a draft; decides nothing; cites 11:11:05Z and A6's decision 10:55:30Z; v1.6 in force until v1.7 is approved, synchronised
   and activated; section numbers kept
D2 every class-A candidate (V17-08, V17-12, V17-13, V17-14, V17-15, V17-17) has one change entry "### C-nn (V17-xx ..., class A)" with
   a v1.6 location (§n), proposed text (a "> " block) and evidence (a 9-hex commit); V17-09 and V17-10 are named in V17-13's entry
D3 A6: an entry carries the added line verbatim and states that the critical grade, F1-F4 and the critical stop are unchanged
D4 every class-B candidate (V17-04, V17-05, V17-07, V17-11, V17-18) has one entry "### B-nn (V17-xx, class B)" with the three options,
   a GE recommendation and "Principal's decision: open"
D5 classes C and D (V17-01, V17-02, V17-03, V17-06) listed as unchanged; V17-16 as done; no V17 ID outside the register
D6 every "v1.6 now:" quotation is a verbatim substring of RULEBOOK-v1.6.md (the draft quotes v1.6 exactly)
D7 the [P5] question, synchronisation targets, the path to activation and Limits are stated
Usage: python3 -I 03-methodology/checks/check_rulebook_v17_draft.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
P = M / "RULEBOOK-v1.7-DRAFT.md"
if not P.exists():
    print("D1 FAIL: draft not found"); sys.exit(1)
t = P.read_text(encoding="utf-8"); v16 = (M / "RULEBOOK-v1.6.md").read_text(encoding="utf-8")
reg = set(re.findall(r"^\| (V17-\d\d) \|", (M / "RULEBOOK-v1.7-CANDIDATES.md").read_text(encoding="utf-8"), re.M))
def entries(kind):
    out = {}
    for m in re.finditer(rf"^### {kind}-\d\d \(([^)]*)\).*?(?=^### |^## |\Z)", t, re.M | re.S):
        for i in re.findall(r"V17-\d\d", m.group(1)[:7] + m.group(1)): out.setdefault(i, []).append(m.group(0))
    return out
d1 = [s for s in ("draft", "decides nothing", "2026-12-04T11:11:05Z", "2026-12-04T10:55:30Z", "approved, synchronised and activated",
                  "section numbers") if s not in t]
A = entries("C"); d2 = []
for i in ("V17-08", "V17-12", "V17-13", "V17-14", "V17-15", "V17-17"):
    e = [x for x in A.get(i, []) if re.match(rf"### C-\d\d \({i}\b[^)]*class A\)", x)]
    if len(e) != 1: d2.append(f"{i}: {len(e)} entries"); continue
    e = e[0]
    if not re.search(r"§\d", e): d2.append(f"{i}: no v1.6 location")
    if not re.search(r"^> ", e, re.M): d2.append(f"{i}: no proposed text")
    if not re.search(r"`[0-9a-f]{9}`", e): d2.append(f"{i}: no commit evidence")
e13 = "".join(x for x in A.get("V17-13", []) if x.startswith("### C-") and "(V17-13" in x[:20])
d2 += [f"V17-13 entry lacks {j}" for j in ("V17-09", "V17-10") if j not in e13]
added = '"A finding in the reconstruction (.2), in the tail or in a record is normal unless settling it changes a claim\'s verdict, scope, status or home."'
a6 = (re.search(r"^### C-\d\d \(A6.*?(?=^### |^## |\Z)", t, re.M | re.S) or [""])[0]
d3 = [s for s in (added, "F1–F4", "critical stop", "unchanged") if s not in a6]
B = entries("B"); d4 = []
for i in ("V17-04", "V17-05", "V17-07", "V17-11", "V17-18"):
    e = [x for x in B.get(i, []) if re.match(rf"### B-\d\d \({i}, class B\)", x)]
    if len(e) != 1: d4.append(f"{i}: {len(e)} entries"); continue
    d4 += [f"{i}: lacks {s}" for s in ("enter v1.7", "tooling only", "wait", "GE recommends", "Principal's decision: open") if s not in e[0]]
uc = (re.search(r"^## .*[Uu]nchanged.*?(?=^## |\Z)", t, re.M | re.S) or [""])[0]
d5 = [f"{i} not listed as unchanged" for i in ("V17-01", "V17-02", "V17-03", "V17-06") if i not in uc]
d5 += [] if "V17-16" in uc else ["V17-16 not listed"]
d5 += [f"{i} not in register" for i in set(re.findall(r"V17-\d\d", t)) - reg]
quotes = re.findall(r"\*\*v1\.6 now:\*\* \"(.+?)\"(?= ?(?:\(|$|;|\.))", t, re.M)
d6 = [q[:60] for q in quotes if q not in v16] + ([] if quotes else ["no v1.6 quotations"])
d7 = [s for s in ("[P5]", "## Synchronisation", "## Path to activation", "## Limits") if s not in t]
R = [("D1", d1, "status"), ("D2", d2, "class A entries"), ("D3", d3, "A6 as decided"), ("D4", d4, "class B entries"),
     ("D5", d5, "unchanged candidates"), ("D6", d6, f"v1.6 quoted verbatim ({len(quotes)})"), ("D7", d7, "P5, sync, path, limits")]
for c, dd, l in R: print(("PASS " if not dd else "FAIL ") + c + " " + l + ("" if not dd else f" ({dd})"))
f = [c for c, dd, _ in R if dd]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
