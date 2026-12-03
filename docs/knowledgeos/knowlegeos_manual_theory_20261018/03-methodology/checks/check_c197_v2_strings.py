#!/usr/bin/env python3
"""The GE's string check on C197's fixes after V2 (decision 2026-12-03T22:11:42Z), written before the fixes; V2's exact wording
(VERIFIER-REPORT-V2.md, sha256 af263655c526…). An EVIDENCE check of exact strings, NOT a fidelity judgement (there is no third verifier).
G1 X-04 .1 item 5 carries the standing half              G2 X-09: §8.190 C4's reason "given for a dimension of the state observed",
G3 "of any dimension" absent from §8.191, index 206, map 365, row 320, SETTLEMENT outside §9 and §11 (the history of the fixes)
G4 X-15d .4 challenge C2: "(L284)" as "Decision state" and D* "(L323–331)"     G5 X-21 §4 names L3 and L98 as citing the section
G6 X-20 the R flags on THEORY-MAP.md:366 under the C198/W9 disposition        G7 misgrade: "status not intrinsic agreed for standing" (C2 header,
   index 206) and "*agreed for standing*" (body); "in form with status not intrinsic" absent         G8 C3 header "in form a minimality question"
G9 SETTLEMENT head: practice (1) at 19:04:20Z; its last correction row matches the last row of §10/§11; settled status lines name V2's report
   and this decision with no "awaiting" (practice (1): written in the settlement commit; §8.191 status, index 206, map 365, row 320, head)
G10 §5 names the tool behind any "of 273" quote count
Usage: python3 -I 03-methodology/checks/check_c197_v2_strings.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C197-S0707-S0711"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
sec = lambda n: st.split(f"## {n}.", 1)[1].split("\n## ", 1)[0] if f"## {n}." in st else ""
sf = next(C8.glob("08.191-*.md")).read_text(encoding="utf-8"); lines = sf.splitlines()
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
idx = first(C8 / "08.00-index.md", "| 8.191 |"); mp = first(T / "THEORY-MAP.md", "- **Window C197**")
r320 = next((l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "settlement C197" in l), "")
c2h = next((l for l in lines if l.startswith("**C2.")), ""); c3h = next((l for l in lines if l.startswith("**C3.")), "")
item5 = next((l for l in lines if re.match(r"^5\. ", l)), "")
dot4 = sf.split("## 8.191.4", 1)[1].split("\n## ", 1)[0] if "## 8.191.4" in sf else ""  # section .4 (narrowed before any fix: ".4 " matched "§5.4 C4")
st_hist = "\n".join(sec(n) for n in (9, 11)); st_rest = "\n".join(l for l in st.splitlines() if l not in st_hist.splitlines())
head = next((l for l in st.splitlines() if l.startswith("**Status:")), "")
xs = re.findall(r"^\| ([XY]-\d+)", sec(10) + "\n" + sec(11), re.M)
hm = re.search(r"([XY]-\d+)\b[^.]*?(?:in §1[01]|awaiting|; not committed|, not committed)", head)
V2 = "VERIFIER-REPORT-V2.md"; DT = "2026-12-03T22:11:42Z"
status = next((l for l in lines if l.startswith("Status:")), "")
sl = {"§8.191 status": status, "index 206": idx.split("):", 1)[0], "map 365": mp.split("):", 1)[0], "row 320": r320.split("):", 1)[0], "head": head}
bad9 = [k for k, t in sl.items() if not t or "awaiting" in t or V2 not in t or DT not in t]
if "19:04:20Z" not in (st.split("practice (1)", 1)[1][:90] if "practice (1)" in st else ""): bad9.append("practice (1) time")
s5 = [l for l in sec(5).splitlines() if "273" in l]
R = [("G1", "no place for the book's third answer, standing" in item5, ".1 item 5 standing half"),
     ("G2", sf.count("given for a dimension of the state observed") >= 2 and "(L264–278)" in sf, "C2 header and body: §8.190 C4's scope; L264–278"),
     ("G3", not any("of any dimension" in t for t in (sf, idx, mp, r320, st_rest)), "'of any dimension' absent outside the fix history"),
     ("G4", "\"Decision state\" among its dimension areas (L284)" in dot4 and "(L323–331)" in dot4, ".4 challenge C2"),
     ("G5", "L3 (the window header" in sec(4) and "L98 (the references row" in sec(4), "§4 L3 and L98"),
     ("G6", "The R flags on THEORY-MAP.md:366 (C198's map line) fall under the C198/W9 disposition" in sec(3),  # V2's count-free wording (tightened before any fix)
            "§3 R flags on map 366"),
     ("G7", "status not intrinsic agreed for standing" in c2h and "status not intrinsic agreed for standing" in idx
            and "*agreed for standing*" in sf and "in form with status not intrinsic" not in sf + idx + mp, "misgrade corrected"),
     ("G8", "in form a minimality question" in c3h, "C3 header 'in form'"),
     ("G9", not bad9 and bool(xs), f"head and settled status lines {bad9 if bad9 else ''}"),
     ("G10", all(".py" in l for l in s5), "§5 names the quote tool")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
