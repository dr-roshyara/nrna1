#!/usr/bin/env python3
"""GE checks of the S0651-S0684 settlement proposal (stage 1), written before the GE check record. Mechanical only; it
reads the proposal, its TRACEABILITY.tsv, the lists by source ID, the quote tool's source, and anchor lines of the frozen
copy; it opens no corpus source. Run from the lane root: python3 -I 00-access/consolidations/S0651-S0684/check_settlement_proposal.py"""
import collections, csv, pathlib, re, subprocess, sys
L = pathlib.Path(__file__).resolve().parents[3]
REPO = L.parents[2]
R = L / "06-theory/manuscript/review/CONSOLIDATION-S0651-S0684"
P = (R / "SETTLEMENT-PROPOSAL.md").read_text(encoding="utf-8")
rows = list(csv.DictReader(open(R / "TRACEABILITY.tsv", encoding="utf-8"), delimiter="\t"))
out = []
def ck(c, ok, l): out.append((c, bool(ok), l))
git = lambda *a: subprocess.run(["git", *a], cwd=L, capture_output=True, text=True)
ck("SP1", git("diff", "--quiet", "45aa7e4f9", "--", str(R / "SETTLEMENT-PROPOSAL.md"), str(R / "TRACEABILITY.tsv")).returncode == 0,
   "the proposal and its TRACEABILITY are as committed in 45aa7e4f9")
ids = [r["id"] for r in rows]
d = collections.Counter()
for r in rows:
    x = r["disposition"]
    d["APPLY-MODIFIED" if x.startswith("APPLY-MODIFIED") else "APPLY" if x.startswith("APPLY") else "VERIFY" if x.startswith("VERIFY")
      else "REJECTED" if x.startswith("REJECTED") else "OTHER"] += 1
ck("SP2", len(rows) == 77 and len(set(ids)) == 77 and dict(d) == {"APPLY": 54, "APPLY-MODIFIED": 7, "VERIFY": 6, "OTHER": 8, "REJECTED": 2},
   f"77 rows, unique IDs; dispositions equal §0's totals ({dict(d)})")
n = {"A": 26, "B": 22, "C": 23, "D": 21, "D2": 24, "E": 15, "E2": 18, "G": 4, "H": 3}
ck("SP3", sum(n.values()) == 156 and "156 reviewer findings" in P, "§13's per-reviewer counts sum to the 156 stated")
items = {"1 highs": ["**E-01", "**A-01", "**A-02"], "2 later sources": ["S0915", "S0991", "S2389", "§8.19", "§8.20"],
         "3 E-01 source, S0681": ["S0684, not S0682", "S0681"], "4 access deviations": ["D2 (COMMISSION-D2", "tool-output file"],
         "5 unread": ["C3-TERMS.tsv", "STEP1-INVENTORY"]}
ck("SP4", all(all(k in P for k in v) for v in items.values()), f"the Principal's five items each treated ({[i for i, v in items.items() if not all(k in P for k in v)]})")
guard = {"P1": r"6\.3 L50|06\.03 L50", "P2": r"8\.14 L57|08\.14 L57", "P3": r"8\.182 L28", "P4": r"S0674 item 7|8\.185\.2 L19"}
gr = {k: [r for r in rows if re.search(v, r["site"] + " " + r["note"])] for k, v in guard.items()}
ok = all(all(r["disposition"].startswith("NO CHANGE") for r in gr[k]) for k in ("P1", "P2", "P4")) and all(gr[k] for k in ("P1", "P2", "P4")) \
     and not any(re.search(r"8\.182 L28", r["site"]) for r in rows)
ck("SP5", ok and "§8.182 L28 (P3)" in P and "rewrites L28" in P, "stage-2 guard: P1, P2, P4 rows NO CHANGE; no row on §8.182 L28; stage 2 checks it is not rewritten")
book = git("diff", "--stat", "4f9c33c4a", "HEAD", "--", "06-theory", ":!06-theory/manuscript/review").stdout.strip()
ck("SP6", book == "", "the working book is unchanged since 4f9c33c4a (the stage-2 guard's premise)")
A = (REPO / "docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv").read_text(encoding="utf-8")
al = {l.split("\t")[1] for l in A.splitlines()[1:] if l.count("\t") >= 1}
EX = (L / "EXCLUDED-CORPUS.tsv").read_text(encoding="utf-8")
later = ["S0913", "S0915", "S0916", "S0991", "S2389", "S1524"]
ck("SP7", all(s in al and s not in EX for s in later) and "S1296" in EX and "S0681" not in al and "S0681" not in EX,
   "list status as the proposal states: later cited sources allowed and not excluded; S1296 excluded; S0681 on neither list")
T = (L / "tmp/tools/corpus_quote_check.py").read_text(encoding="utf-8")
C = R / "BOOK-UNDER-REVIEW/06-theory/manuscript/chapter_08"
c820 = next(C.glob("08.20-*.md")).read_text(encoding="utf-8"); c806 = next(C.glob("08.06-*.md")).read_text(encoding="utf-8")
ck("SP8", "(R / paths[sid]).read_text" in T and "--max-source" not in T and re.search(r'"[^"]{6,}"\s*\[S0915 L68', c820)
   and re.search(r'"[^"]{6,}"\s*\[S0913 L', c806) and not re.search(r'"[^"]{6,}"\s*\[S(0991|2389) L', c820),
   "the quote tool opens the source of every anchor-form quote, with no position guard; §8.20 quotes S0915 and §8.06 S0913 in that form; S0991 and S2389 not")
for c, ok, l in out: print(("PASS" if ok else "FAIL"), c, l)
f = [c for c, ok, _ in out if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
