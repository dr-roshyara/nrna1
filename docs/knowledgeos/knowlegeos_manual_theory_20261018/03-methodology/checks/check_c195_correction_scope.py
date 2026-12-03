#!/usr/bin/env python3
"""The GE's mechanical scope check on C195's corrections after verifier V1 (34d639c98), run before the second verifier is
commissioned. An EVIDENCE check, NOT a fidelity judgement: whether each correction matches its source and keeps its
qualifiers is the second verifier's judgement (Rulebook v1.6 §6.5 (2)); the GE never verifies. Written before the corrections.
C1 §9 cites V1 with its sha256 (b331820cfb95…)
C2 every V1 "faithful in part" item has an identifiable correction row ("V1 on <item>"), and so do the two further gaps
   (the title's C2 clause; §1's T4 conditions) and the settled status line
C3 the replaced wording is gone from §8.189, index row 204, map line 363 and the C195 change-log row: T4 cut short
   ("for B with K1 and EF)"), "cuts kinds", "interdependent", the title's "(§8.26 C1, C2)", "(L309)", "the complete set of
   dimensions and values", "awaiting its fidelity verifier", and an unmodalised "finds nothing necessary" (a line quoting §8.87 excepted)
C4 SETTLEMENT-DIFF.txt carries a section after V1
Usage: python3 -I 03-methodology/checks/check_c195_correction_scope.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"
R_ = T / "manuscript/review/C195-S0692-S0703"
st = (R_ / "SETTLEMENT.md").read_text(encoding="utf-8")
s9 = st.split("## 9.", 1)[-1] if "## 9." in st else ""
# Layout corrected 2026-12-03 after the first run on the finished corrections (disclosed): the check assumed C194's layout
# ("| E-nn | V1 on <item> |" rows; the diff appended to SETTLEMENT-DIFF.txt). C195 keeps the corrections in a table of their own,
# SETTLEMENT.md §10 ("| X-nn | <V1 rows> |", "| S-n |"), and the diff in CORRECTION-DIFF.txt. The substance required is unchanged:
# each V1 item, both gaps and the status line named by its own row; the diff present.
s10 = st.split("## 10.", 1)[1] if "## 10." in st else ""
rows = [l for l in st.splitlines() if re.match(r"^\| [A-Z]+-\S+ \| V1 on ", l)] + \
       [l for l in s10.splitlines() if re.match(r"^\| [XS]-\d+", l)]
items = ["E-01b", "E-03b", "E-06", "E-08a", "E-08d", "E-11a", "E-11b", "E-13a", "E-14c", "I-1", "M-1", "N-4"]
col2 = lambda r: r.split("|")[2] if r.count("|") > 3 else ""
miss = [i for i in items if not any(i in col2(r) for r in rows)]
gaps = {"title C2": lambda r: "title" in r.lower() and "C2" in r, "§1 T4": lambda r: "§1" in r and "T4" in r,
        "status": lambda r: "status" in r.lower()}
miss += [g for g, f in gaps.items() if not any(f(r) for r in rows)]
sec = next((T / "manuscript/chapter_08").glob("08.189-*.md")).read_text(encoding="utf-8")
idx = (T / "manuscript/chapter_08/08.00-index.md").read_text(encoding="utf-8").splitlines()
mp = (T / "THEORY-MAP.md").read_text(encoding="utf-8").splitlines()
row204 = next((l for l in idx if l.startswith("| 8.189 |")), "")
line363 = next((l for l in mp if l.startswith("- **Window C195**")), "")
log = "\n".join(l for l in (T / "manuscript/chapter_08/08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "settlement C195" in l)
places = {"§8.189": sec, "index 8.189": row204, "map C195": line363, "log C195": log}
OLD = ["for B with K1 and EF)", "cuts kinds", "interdependent", "its statuses the reply's own (§8.26 C1, C2)", "(L309)",
       "the complete set of dimensions and values", "awaiting its fidelity verifier"]
left = [f"{k}: {o}" for k, t in places.items() for o in OLD if o in t]
left += [f"{k}: finds nothing necessary" for k, t in places.items()
         for l in t.splitlines() if "finds nothing necessary" in l and "§8.87" not in l]
dif = (R_ / "SETTLEMENT-DIFF.txt").read_text(encoding="utf-8")
cdif = (R_ / "CORRECTION-DIFF.txt").read_text(encoding="utf-8") if (R_ / "CORRECTION-DIFF.txt").exists() else ""
R = [("C1", "VERIFIER-REPORT-V1.md" in s9 and "b331820cfb95" in s9, "§9 cites V1 with its sha256"),
     ("C2", not miss, "a correction row for each V1 item, both gaps and the status line", miss),
     ("C3", bool(row204) and bool(line363) and not left, "the replaced wording gone", left[:8]),
     ("C4", bool(re.search(r"^(---|\+\+\+|#+).*V1", dif, re.M)) or all(k in cdif for k in ("after V1", "08.189-", "08.00-index", "THEORY-MAP", "08.99-change-log")),
      "a diff after V1 covering §8.189, the index, the map and the change log", "")]
for c, ok, l, *d in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok or not d or not d[0] else f" ({d[0]})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
