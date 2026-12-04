#!/usr/bin/env python3
"""The GE's string check on C198's corrections after V1 (VERIFIER-REPORT-V1.md, sha256 ed14bba4…, 9d84c8bae), before V2's commission.
An EVIDENCE check of exact strings against V1's stated fixes, NOT a fidelity judgement (V2 judges). Written after the corrections
were applied (they reached the GE applied); its expected strings are V1's, fixed in the committed report.
V1 V1's fixes present where V1 names them   V2 replaced wordings absent from §8.192, index 207, map 366, change-log 321, W10
V3 SETTLEMENT head reads awaiting / not committed and cites practice (1) at 19:04:20Z   V4 every §10 row names its origin
Usage: python3 -I 03-methodology/checks/check_c198_v1_corrections.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C198-S0712-S0718"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
sec = lambda n: st.split(f"## {n}.", 1)[1].split("\n## ", 1)[0] if f"## {n}." in st else ""
sf = next(C8.glob("08.192-*.md")).read_text(encoding="utf-8"); title = sf.splitlines()[0]
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
idx = first(C8 / "08.00-index.md", "| 8.192 |"); mp = first(T / "THEORY-MAP.md", "- **Window C198**")
r321 = next((l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "settlement C198" in l), "")
w10 = (F / "W10-DEPENDENCY.md").read_text(encoding="utf-8")
c3h = next((l for l in sf.splitlines() if l.startswith("**C3.")), ""); c4h = next((l for l in sf.splitlines() if l.startswith("**C4.")), "")
item5 = next((l for l in sf.splitlines() if re.match(r"^5\. ", l)), "")
fix = [("E-01c title", title, "the first for an infinite relevant set"), ("R1 title", title, "identity through change open (T9-14)"),
       ("E-04d .1 item 5", item5, "the identity rule leaves open how identity survives change (T9-14)"),
       ("E-11d C3 header L342", c3h, "the kernel to preserve \"What is not represented\" (S0716 L342)"),
       ("E-11d C3 header Z1", c3h, "not §8.134 C3's Boundary Zero, which removes distinctions and is nearest Z1 (§5.4)"),
       ("E-11e C3 header", c3h, "for a ratio of counts where the relevant set is infinite, not shown where it is finite and not known"),
       ("E-12d C3 body", sf, "§8.134 C3's Boundary Zero is another sense, what remains when distinctions are removed, nearest Z1 (§5.4), not this boundary."),
       ("E-12e C3 body", sf, "a case §8.189 C1 does not treat, so \"meaningless\" is *not shown* there"),
       ("E-13a C4 header", c4h, "Rules 2 and 3 at 0% and 43%"),
       ("E-13d C4 header", c4h, "indeterminacy of translation merged with underdetermination by evidence, a homonym"),
       ("E-13d Rule 1", sf, "(L48–52), a homonym"), ("E-13g lineage", sf, "Rule 6 (L448–452, 69%)"),
       ("I-1 index", idx, "S0712 not shown independent of C194–C197, a presumption of shared lineage"),
       ("I-4 index", idx, "in direction under their premises, the first for an infinite relevant set"),
       ("R6 index", idx, "a rival within the line (§8.189 C1)"),
       ("M-1 map", mp, "S0712 not shown independent of C194–C197 (a presumption of shared lineage)"),
       ("M-2 map", mp, "E9 and E10 (within §5.4 C4's limit 1)"),
       ("M-3 map", mp, "stronger in wording than their source, in direction under their premises, the first for an infinite relevant set"),
       ("N-1 W10", w10, "(the record's undecidedness, typed absence; not its Boundary Zero)"),
       ("N-3 row 321 W1-03", r321, "not Boundary Zero)"), ("N-3 row 321 W1-04", r321, "for an infinite relevant set only"),
       ("§1 P-01 homonym", sec(1), "homonym")]
miss = [k for k, t, s in fix if s not in t]
old = ["S0716 L341", "Z1 for Boundary Zero", "where no finite relevant set is given", "where no such set is given", "the rules (L433–447, 77–88%)"]
places = {"§8.192": sf, "index 207": idx, "map 366": mp, "row 321": r321}
hits = [f"{k}: {o}" for k, t in places.items() for o in old if o in t]
head = next((l for l in st.splitlines() if l.startswith("**Status:")), "")
p1 = st.split("practice (1)", 1)[1][:90] if "practice (1)" in st else ""
h3 = [x for x, ok in (("awaiting/not committed", "awaiting" in head and "not committed" in head), ("practice (1) 19:04:20Z", "19:04:20Z" in p1)) if not ok]
rows = [l for l in sec(10).splitlines() if re.match(r"^\| X-\d", l)]
noorig = [l.split("|")[1].strip() for l in rows if not l.rstrip().rstrip("|").split("|")[-1].strip()]
R = [("V1", not miss, f"V1's fixes present ({len(fix)})", miss), ("V2", not hits, "replaced wordings absent", hits),
     ("V3", not h3, "SETTLEMENT head", h3), ("V4", bool(rows) and not noorig, f"every X row names its origin ({len(rows)} rows)", noorig)]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
