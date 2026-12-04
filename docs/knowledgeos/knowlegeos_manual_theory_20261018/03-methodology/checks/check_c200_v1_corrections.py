#!/usr/bin/env python3
"""The GE's string check on C200's corrections after V1 (VERIFIER-REPORT-V1.md, sha256 a770d869…, 6381bb0b7), before V2's commission.
An EVIDENCE check of exact strings against V1's stated fixes, NOT a fidelity judgement (V2 judges). Written after the corrections
were applied (they reached the GE applied); its expected strings are V1's, fixed in the committed report. The Professor's own
wordings (X-23, the X-26 note, X-27, X-28) are V2's to judge, and go to the Principal if V2 does not accept them (standing default,
07:15:22Z); the check only confirms they are present and say they are the Professor's.
C1 V1's fixes present where V1 names them   C2 replaced wordings absent   C3 the status places read awaiting V2 / not committed
C4 every §10 row names its origin           C5 STAGE-EVENTS keeps its `read` row and has an appended `correct` row
Usage: python3 -I 03-methodology/checks/check_c200_v1_corrections.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C200-S0721-S0723"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
sec = lambda n: st.split(f"## {n}.", 1)[1].split("\n## ", 1)[0] if f"## {n}." in st else ""
sf = next(C8.glob("08.194-*.md")).read_text(encoding="utf-8")
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
idx = first(C8 / "08.00-index.md", "| 8.194 |"); mp = first(T / "THEORY-MAP.md", "- **Window C200**")
log = "\n".join(l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "C200" in l)
w10 = (F / "W10-DEPENDENCY.md").read_text(encoding="utf-8"); wn = (F / "WINDOW-NOTES.md").read_text(encoding="utf-8")
ev = (F / "STAGE-EVENTS.tsv").read_text(encoding="utf-8")
line = lambda pre: next((l for l in sf.splitlines() if l.startswith(pre)), "")
title, c1h, c3h = line("# "), line("**C1."), line("**C3.")
fix = [
 ("E-01b title", title, "(a defined universe, in both; assessed coverage; effort)"),
 ("E-01d/E-07a C1 header four", c1h, "four in part for their spans"),
 ("E-07a C1 header CON-0082", c1h, "CON-0082's \"L449-466\", the invalid case at L477–490"),
 ("E-02b .1 item 3", sf, "agree in direction with the kinds the book keeps apart for six of the ten"),
 ("E-02c .1 item 4", sf, "never what all of them miss in the same way"),
 ("E-02e .1 item 6", sf, "Both tie it to a defined universe; one then counts the dimensions assessed, and the other asks only whether the space has been tried, keeping coverage apart from completeness."),
 ("E-04 Across", sf, "Both tie completeness to a defined bounded universe (S0721 L1419–1423; S0723 L1210)."),
 ("E-04 Across modal", sf, "\"we might measure\" Coverage(K, U)"),
 ("E-05 (vi)", sf, "LL-01 asks that completeness be \"demonstrated relative to a defined bounded universe\" (L1210)"),
 ("E-08a C1 body", sf, "Four spans are short of the passage they cite: CON-0082's \"S0721 L449-466\" holds the boxed distinction and the no-evidence case"),
 ("E-15b", sf, "its example's contexts governance frameworks (L529–531)"),
 ("E-15d roles", sf, "the LL list, each item mapped (*The LL list and the pair*), supporting/viewpoint"),
 ("E-17", sf, "in the example the contexts are governance frameworks, and"),
 ("E-18", sf, "(a defined universe, in both, S0723 L1210 as S0721 L1421; assessed coverage; effort)"),
 ("E-20", sf, "with D* infinite, as the sources state their hypothesis (infinite, L83, L103–109; \"potentially unbounded\", S0721 L93)"),
 ("E-21 b1", sf, "the four spans"),
 ("E-21 b3", sf, "(a defined universe, in both; assessed coverage; effort; C2, C3)"),
 ("E-24 .5", sf, "supporting/viewpoint, each item mapped (C3, *The LL list and the pair*)"),
 ("restatement 1, .1 item 1", sf, "Four line spans are a little short"),
 ("restatement 2, .1 item 1", sf, "except that one warning the book quotes concerns the file's own list of states, not the list the book applies it to."),
 ("restatement 3, C3 header", c3h, "LL-01–LL-10 each mapped above"),
 ("I-1 index four", idx, "four in part"),
 ("I-1 index CON-0082", idx, "CON-0082's L449–466, the invalid case at L477–490;"),
 ("I-3 index", idx, "a restatement within the line of a coverage percentage (§8.189 C1 [Ded])"),
 ("I-4 index", idx, "K_t ≠ K* for finite K_t with D* infinite a restatement (§8.190 C2 [Ded])"),
 ("restatement 4, index", idx, "a restatement within the line of S0703 (§8.189 C4)"),
 ("M-1 map", mp, "four in part"),
 ("N-1 WINDOW-NOTES", wn, "an `ls` of three patterns"),
 ("N-1 §7", sec(7), "an `ls` of three patterns"),
 ("N-2 W10", w10, "foresaw T9-15 only as \"may be reached\""),
 ("restatement 5, §1 intro", sec(1), "(the coverage point on who discovers dimensions located by the Professor at S0721 L1474 and S0723 L380–382; W1 gave S0721 L20–21, L32, S0723 L8, L18)"),
 ("restatement 5, §1 W1-11", sec(1), "the example's contexts governance frameworks (L529–531)"),
 ("§3-5 QC", sec(3), "H C3 \"in form\", \"only\": closed in C3 *Lenses, logic, probability*"),
 ("§4 R3", sec(4), "02.08 L261–262, 05.04 L66, L91 and the register rows L83–84 are the homes C1 reports in part or with a shifted referent, reassess, reported to the consolidation (§3)"),
]
miss = [k for k, t, s in fix if s not in t]
old = [("§8.194", sf, "three in part for their spans"), ("§8.194", sf, "Three spans are short"),
       ("§8.194", sf, "One measures it against a defined universe, one counts"),
       ("§8.194", sf, "S0721 measures it, for a bounded domain"),
       ("§8.194", sf, "LL-01–LL-10 restatements within the line"), ("§8.194", sf, "Two line spans are a little short"),
       ("§8.194", sf, "the contexts are governance frameworks, and" if "in the example the contexts" not in sf else "\x00"),
       ("index 209", idx, "three in part"), ("index 209", idx, "a restatement of S0703 (§8.189 C4)"),
       ("index 209", idx, "K_t ≠ K* for finite K_t a restatement"), ("map 368", mp, "three in part"),
       ("WINDOW-NOTES", wn, "an `ls` of five patterns"), ("SETTLEMENT §7", sec(7), "an `ls` of five patterns"),
       ("SETTLEMENT §4", sec(4), "none is regraded here, so none is affected")]
hits = [f"{k}: {o}" for k, t, o in old if o in t]
head = next((l for l in st.splitlines() if l.startswith("**Status:")), "")
places = {"SETTLEMENT head": head, "section status": line("Status:"), "index": idx[:500], "map": mp[:300], "change log": log}
h3 = [k for k, t in places.items() if not ("awaiting V2" in t or "awaiting its second verifier" in t)]
if "not committed" not in head: h3.append("SETTLEMENT head: not committed")
rows = [l for l in sec(10).splitlines() if re.match(r"^\| X-\d", l)]
noorig = [l.split("|")[1].strip() for l in rows if not l.rstrip().rstrip("|").split("|")[-1].strip()]
prof = [x for x in ("X-23", "X-27", "X-28") if not any(l.startswith(f"| {x} ") and "Professor" in l for l in rows)]
evrows = [l.split("\t")[0] for l in ev.splitlines() if l.strip()]
c5 = [x for x, ok in (("read row kept", "read" in evrows), ("correct row appended", "correct" in evrows)) if not ok]
R = [("C1", not miss, f"V1's fixes present ({len(fix)})", miss), ("C2", not hits, "replaced wordings absent", hits),
     ("C3", not h3, "status places awaiting V2", h3),
     ("C4", len(rows) >= 28 and not noorig and not prof, f"every X row names its origin ({len(rows)} rows)", noorig + prof),
     ("C5", not c5, "STAGE-EVENTS", c5)]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
