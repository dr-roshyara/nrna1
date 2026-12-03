#!/usr/bin/env python3
"""The GE's mechanical scope check on C196's corrections after verifier V1 (9479edd35), run before the second verifier is
commissioned. An EVIDENCE check, NOT a fidelity judgement: whether each correction matches its source and keeps its
qualifiers is the second verifier's judgement (Rulebook v1.6 §6.5 (2)); the GE never verifies. Written before the corrections,
on the combined correction text the Principal sends the Professor (items 1-12, 2026-12-03).
C1 §9 cites V1 with its sha256 (54a3f25b3bda…)
C2 a correction row (SETTLEMENT §10) names each V1 item, K-4, K-5 and the Principal's note (b)
C3 the replaced wording is gone from §8.190, index row 205, map line 364 and the C196 change-log rows ("neither enumerable nor
   declared", "no one can list or declare", "no contract can be written", "calls the T1 determination correct", "restatement of
   correctness at its time", "read at C3 ("), and from SETTLEMENT §3 ("EXCLUDED-CORPUS.tsv` only")
C4 C194's index row 203 and map line 362 no longer read as a draft pending verification (K-4, K-5)
C5 a correction diff after V1 covering §8.190, the index, the map and the change log
Usage: python3 -I 03-methodology/checks/check_c196_correction_scope.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"
R_ = T / "manuscript/review/C196-S0706"
st = (R_ / "SETTLEMENT.md").read_text(encoding="utf-8")
s9 = st.split("## 9.", 1)[1].split("\n## ", 1)[0] if "## 9." in st else ""
s10 = st.split("## 10.", 1)[1] if "## 10." in st else ""
s3 = st.split("## 3.", 1)[1].split("\n## ", 1)[0] if "## 3." in st else ""
rows = [l for l in s10.splitlines() if l.startswith("| ") and not l.startswith("| ---")]
items = ["E-01a", "E-03", "E-04a", "E-07", "E-09a", "E-13", "E-14d", "E-15", "E-19", "E-23", "N-2", "N-3", "W1-16",
         "sharpened", "L206", "L317", "K-2", "K-4", "K-5"]
miss = [i for i in items if not any(i in r for r in rows)]
if not any("Principal's note (b)" in r for r in rows): miss.append("Principal's note (b)")
sec = next((T / "manuscript/chapter_08").glob("08.190-*.md")).read_text(encoding="utf-8")
idx = (T / "manuscript/chapter_08/08.00-index.md").read_text(encoding="utf-8").splitlines()
mp = (T / "THEORY-MAP.md").read_text(encoding="utf-8").splitlines()
row205 = next((l for l in idx if l.startswith("| 8.190 |")), ""); row203 = next((l for l in idx if l.startswith("| 8.188 |")), "")
line364 = next((l for l in mp if l.startswith("- **Window C196**")), ""); line362 = next((l for l in mp if l.startswith("- **Window C194**")), "")
log = "\n".join(l for l in (T / "manuscript/chapter_08/08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "C196" in l)
places = {"§8.190": sec, "index 8.190": row205, "map C196": line364, "log C196": log}
OLD = ["neither enumerable nor declared", "no one can list or declare", "no contract can be written",
       "calls the T1 determination correct", "restatement of correctness at its time", "read at C3 ("]
left = [f"{k}: {o}" for k, t in places.items() for o in OLD if o in t]
if "EXCLUDED-CORPUS.tsv` only" in s3: left.append("SETTLEMENT §3: EXCLUDED-CORPUS.tsv` only")
stale = [n for n, t in (("index 8.188", row203), ("map C194", line362)) if re.search(r"pending verification|\bdraft\b", t)]
cdif = (R_ / "CORRECTION-DIFF.txt").read_text(encoding="utf-8") if (R_ / "CORRECTION-DIFF.txt").exists() else ""
R = [("C1", "VERIFIER-REPORT-V1.md" in s9 and "54a3f25b3bda" in s9, "§9 cites V1 with its sha256"),
     ("C2", bool(rows) and not miss, "a §10 row for each V1 item, K-4, K-5 and note (b)", miss),
     ("C3", bool(row205) and bool(line364) and not left, "the replaced wording gone", left[:8]),
     ("C4", bool(row203) and bool(line362) and not stale, "C194's index 203 and map 362 not a pending draft", stale),
     ("C5", all(k in cdif for k in ("V1", "08.190-", "08.00-index", "THEORY-MAP", "08.99-change-log")),
      "a correction diff after V1 covering §8.190, the index, the map and the change log", "")]
for c, ok, l, *d in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok or not d or not d[0] else f" ({d[0]})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
