#!/usr/bin/env python3
"""The GE's string check on C198's fixes after V2 (decision 2026-12-04T06:30:44Z), written before the fixes; V2's exact wording
(VERIFIER-REPORT-V2.md, sha256 e3658883ba19…). An EVIDENCE check of exact strings, NOT a fidelity judgement (there is no third verifier).
H1 X-07: "where the relevant set is infinite, *in direction* with §8.189 C1" in C3's body
H2 C4's §8.107 caveats ("a homonym (§8.107)" or the change log's form) in the title, index 207, map 366, change-log row 321; .1 item 5's plain form
H3 references row "§5.4 (Z1, Z2; C2, C4)"
H4 X-29: SETTLEMENT §4 marks the range run as a tool-input error; §5 and §8 (iv) point to R3-CORRECTIONS.txt / X-29
H5 settled status lines (§8.192 status, index 207, map 366, row 321, SETTLEMENT head) name V2's report and this decision, no "awaiting";
   practice (1) cited at 19:04:20Z (practice (1): written in the settlement commit)
Usage: python3 -I 03-methodology/checks/check_c198_v2_strings.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C198-S0712-S0718"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
sec = lambda n: st.split(f"## {n}.", 1)[1].split("\n## ", 1)[0] if f"## {n}." in st else ""
sf = next(C8.glob("08.192-*.md")).read_text(encoding="utf-8"); lines = sf.splitlines(); title = lines[0]
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
idx = first(C8 / "08.00-index.md", "| 8.192 |"); mp = first(T / "THEORY-MAP.md", "- **Window C198**")
r321 = next((l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "settlement C198" in l), "")
item5 = next((l for l in lines if re.match(r"^5\. ", l)), "")
refs = next((l for l in lines if l.startswith("| Ch. 1")), "")
s8 = sec(8)
V2 = "VERIFIER-REPORT-V2.md"; DT = "2026-12-04T06:30:44Z"
status = next((l for l in lines if l.startswith("Status:")), ""); head = next((l for l in st.splitlines() if l.startswith("**Status:")), "")
sl = {"§8.192 status": status, "index 207": idx.split("):", 1)[0], "map 366": mp.split("):", 1)[0], "row 321": r321.split("):", 1)[0], "head": head}
bad5 = [k for k, t in sl.items() if not t or "awaiting" in t or V2 not in t or DT not in t]
if "19:04:20Z" not in (st.split("practice (1)", 1)[1][:90] if "practice (1)" in st else ""): bad5.append("practice (1) time")
hom = "indeterminacy of translation merged with underdetermination by evidence"
R = [("H1", "where the relevant set is infinite, *in direction* with §8.189 C1" in sf, "X-07 clause order"),
     ("H2", all(hom in t for t in (title, idx, mp, r321)) and "for meaning no counterpart" in title + idx + mp
            and "runs together two different theses" in item5, "C4's §8.107 caveats in every restatement"),
     ("H3", "§5.4 (Z1, Z2; C2, C4)" in refs, "references row Z1"),
     ("H4", "tool-input error" in sec(4) and "X-29" in sec(5) and "R3-CORRECTIONS.txt" in s8, "X-29 account, §5, §8 (iv)"),
     ("H5", not bad5, f"settled status lines {bad5 if bad5 else ''}")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
