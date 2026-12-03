#!/usr/bin/env python3
"""The GE's string check on C196's fixes after V2 (decision 2026-12-03T18:59:12Z, option A, and K-6), written before the fixes.
An EVIDENCE check of exact strings, NOT a fidelity judgement (there is no third verifier).
T1 SETTLEMENT §1 W1-01 carries "enumerable by the observer", no "neither enumerable"
T2 every line naming index row 203 or map line 362 as "not touched" (SETTLEMENT, §3, change-log row 319) marks it superseded (X-11 or K-4)
T3 the X-10 and X-11 rows cite C194's commit 171017865
T4 K-6: C194's SETTLEMENT head no longer reads "NOT committed" and names "settled" and 171017865; a §10 row K-6
T5 §9 cites VERIFIER-REPORT-V2.md with its sha256 (d3357ad5c34c…)
T7 (decision 2026-12-03T19:04:39Z) every "not enumerable" in §1 W1-01 reads "not enumerable by the observer"
T6 the settled status lines (§8.190, index 205, map 364, SETTLEMENT head, change-log row 319's status) name review/C196-S0706/VERIFIER-REPORT-V2.md and the
   decision 2026-12-03T18:59:12Z, and none reads "awaiting"
Usage: python3 -I 03-methodology/checks/check_c196_v2_strings.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; RV = T / "manuscript/review"
st = (RV / "C196-S0706/SETTLEMENT.md").read_text(encoding="utf-8")
s1 = st.split("## 1.", 1)[1].split("\n## ", 1)[0] if "## 1." in st else ""
w101 = next((l for l in s1.splitlines() if l.startswith("| W1-01 ")), "")
s9 = st.split("## 9.", 1)[1].split("\n## ", 1)[0] if "## 9." in st else ""
s10 = st.split("## 10.", 1)[1] if "## 10." in st else ""
log = (T / "manuscript/chapter_08/08.99-change-log.md").read_text(encoding="utf-8").splitlines()
row319 = [l for l in log if l.startswith("| 2026-12-03 | settlement C196")]
# V2's three places only (SETTLEMENT's note near the head, §3, change-log row 319); §2 is the historical change record and is
# not rewritten (narrowed before any fix, 2026-12-03, disclosed in the commit).
s2 = st.split("## 2.", 1)[1].split("\n## ", 1)[0] if "## 2." in st else ""
outside2 = [l for l in st.splitlines() if l not in s2.splitlines()]
nt = [l for l in outside2 + row319 if re.search(r"[Nn]ot touched", l) and re.search(r"\b203\b|\b362\b", l)]
bad_nt = [l[:80] for l in nt if not re.search(r"X-11|K-4|supersed", l)]
x1011 = [l for l in s10.splitlines() if re.match(r"^\| X-1[01]", l)]
c194 = (RV / "C194-S0685-S0691/SETTLEMENT.md").read_text(encoding="utf-8").splitlines()
c194head = "\n".join(c194[:8])
sec = next((T / "manuscript/chapter_08").glob("08.190-*.md")).read_text(encoding="utf-8")
secst = next((l for l in sec.splitlines() if "Status:" in l), "")
idx = next((l for l in (T / "manuscript/chapter_08/08.00-index.md").read_text(encoding="utf-8").splitlines() if l.startswith("| 8.190 |")), "")
mp = next((l for l in (T / "THEORY-MAP.md").read_text(encoding="utf-8").splitlines() if l.startswith("- **Window C196**")), "")
head = next((l for l in st.splitlines() if "Status:" in l), "")
V2 = "review/C196-S0706/VERIFIER-REPORT-V2.md"; DT = "2026-12-03T18:59:12Z"
st6 = {"§8.190": secst, "index 205": idx, "map 364": mp, "SETTLEMENT head": head,
       "change-log C196": (row319[0].split("):", 1)[0] if row319 else "")}  # its status parenthesis (added before any fix)
miss6 = [k for k, t in st6.items() if not t or "awaiting" in t or "not committed" in t or V2 not in t or DT not in t]
R = [("T1", "enumerable by the observer" in w101 and "neither enumerable" not in w101, "§1 W1-01"),
     ("T2", bool(nt) is False or not bad_nt, "no unmarked 'not touched' for 203/362", bad_nt),
     ("T3", len(x1011) >= 2 and all("171017865" in l for l in x1011), "X-10, X-11 cite 171017865"),
     ("T4", "NOT committed" not in c194head and "171017865" in c194head and "settled" in c194head
            and any(l.startswith("| K-6") for l in s10.splitlines()), "K-6: C194's head"),
     ("T5", "VERIFIER-REPORT-V2.md" in s9 and "d3357ad5c34c" in s9, "§9 cites V2"),
     ("T6", not miss6, "settled status lines", miss6),
     ("T7", bool(w101) and all(w101[m.end():m.end() + 16] == " by the observer" for m in re.finditer("not enumerable", w101)), "§1 W1-01 scope")]
for c, ok, l, *dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok or not dd or not dd[0] else f" ({dd[0]})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
