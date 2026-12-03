#!/usr/bin/env python3
"""The GE's string check on C197's corrections after V1 (VERIFIER-REPORT-V1.md, sha256 8a8d7836…, b3f6a339e), before V2's commission.
An EVIDENCE check of exact strings against V1's stated fixes, NOT a fidelity judgement (V2 judges). Written after the corrections
were applied (they reached the GE applied); its expected strings are V1's, fixed in the committed report, not the Professor's.
V1 each of V1's fixes is present in the place it names
V2 the replaced wordings are absent from every restatement place (§8.191, index 206, map 365, change-log row 320, W10, SETTLEMENT §1/§3/§4)
V3 SETTLEMENT head: practice (1) cited 19:04:20Z; its count of X rows matches §10; reads awaiting/not committed
V4 every X row of §10 names its origin; rows not V1's exact fix are listed for V2
Usage: python3 -I 03-methodology/checks/check_c197_v1_corrections.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C197-S0707-S0711"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
sec = lambda n: st.split(f"## {n}.", 1)[1].split("\n## ", 1)[0] if f"## {n}." in st else ""
sf = next(C8.glob("08.191-*.md")).read_text(encoding="utf-8"); title = sf.splitlines()[0]
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
idx = first(C8 / "08.00-index.md", "| 8.191 |"); mp = first(T / "THEORY-MAP.md", "- **Window C197**")
r320 = next((l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "settlement C197" in l), "")
w10 = (F / "W10-DEPENDENCY.md").read_text(encoding="utf-8")
hdr = lambda c: next((l for l in sf.splitlines() if re.match(rf"^#+ .*\b{c}\b", l) or l.startswith(f"**{c}")), "")
fix = [("E-01d title", title, "and a restatement of context in identity (§8.65 C4)"),
       ("E-01f title", title, "the split has no place for standing"),
       ("I-12 index", idx, "no place for standing"),
       ("E-02d .1 item 4", sf, "That refines one earlier line (a semantic normal form) and restates another (context as part of identity)."),
       ("group 3 .1 item 5", sf, "the second agrees only in that a correct parse is not evidence"),
       ("E-04c", sf, "did not adopt"),
       ("E-06b C1", sf, "safety modal, with no counterpart and beyond the reach of scale types, and probability a measure outside D (§8.151 C2)"),
       ("E-08b/e C2", sf, "its evaluation in the kernel a divergence from \"regimes reason\" conditionally on CE's placement (§8.143 C1)"),
       ("I-6 index", idx, "its evaluation in the kernel a divergence from \"regimes reason\" conditionally on CE's placement"),
       ("E-08c C2", sf, "a divergence if read as a dimension of the state [Int; §8.190 C4"),
       ("E-08c D*", sf, "(L323–331)"),
       ("E-08c S0709", sf, "blindly"),
       ("E-10a C3", sf, "differing in binding one sentence to several dimensions, flagging ambiguity and weighting extraction (L122, L425, L448–457)"),
       ("E-10b C3", sf, "while E10's own source"),
       ("group 5 C4 header", sf, "its placement outside the core S0310's (§8.65 C5), not stated by S0711"),
       ("group 11 references", sf, "§5.4 (C2, C4)"),
       ("M-4 map", mp, "a social/governance dimension in the reply's typing"),
       ("M-5 map", mp, "context in identity a restatement (§8.65 C4)"),
       ("N-1 W10", w10, "on which the divergence from \"regimes reason\" for standing rests (§8.143 C1)"),
       ("N-3 row 320", r320, "no place for standing")]
miss = [k for k, t, s in fix if s not in t]
old = ["only as a dimension of the state", "only if read as", "of context in identity (§8.65 C4)", "which scale types do not reach (",
       "among the dimensions of 'our relationship with the object'", "declined for the summary", "standing, conditionally on CE's placement (§8.143 C1)",
       "derived as standing, conditionally", "a refinement of the semantic normal form (§8.56 C1), context in identity (§8.65 C4)", "§5.4 (C2)"]
places = {"§8.191": sf, "index 206": idx, "map 365": mp, "row 320": r320, "W10": w10, "S§1": sec(1), "S§3": sec(3), "S§4": sec(4)}
hits = [f"{k}: {o}" for k, t in places.items() for o in old if o in t and not (o == "of context in identity (§8.65 C4)" and "restatement of context in identity (§8.65 C4)" in t and t.count(o) == t.count("restatement of context in identity (§8.65 C4)"))]
head = next((l for l in st.splitlines() if l.startswith("**Status:")), "")
xs = sorted({int(n) for n in re.findall(r"^\| X-(\d+)", sec(10), re.M)}); m = re.search(r"X-01–X-(\d+)", head)
p1 = st.split("practice (1)", 1)[1][:80] if "practice (1)" in st else ""
h3 = []
if "19:04:20Z" not in p1: h3.append("practice (1) time")
if not m or not xs or int(m.group(1)) != xs[-1]: h3.append(f"head counts X-01–X-{m.group(1) if m else '?'}, §10 has X-{xs[-1] if xs else '?'}")
if "awaiting" not in head or "not committed" not in head: h3.append("head status")
rows = [l for l in sec(10).splitlines() if re.match(r"^\| X-\d", l)]
noorig = [l.split("|")[1].strip() for l in rows if not l.rstrip().rstrip("|").split("|")[-1].strip()]
notv1 = [l.split("|")[1].strip() for l in rows if l.rstrip().rstrip("|").split("|")[-1].strip() not in ("V1",)]
R = [("V1", not miss, f"V1's fixes present ({len(fix)})", miss), ("V2", not hits, "replaced wordings absent", hits),
     ("V3", not h3, "SETTLEMENT head", h3), ("V4", not noorig, "every X row names its origin", noorig)]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
print("for V2, rows whose wording is not V1's exact fix:", ", ".join(notv1))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
