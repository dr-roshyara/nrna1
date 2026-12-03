#!/usr/bin/env python3
"""The GE's string confirmation for C194 E-26 and E-29 under the Principal's decision of 2026-12-03T13:40:00Z (option A).
An evidence check, NOT a fidelity judgement: it confirms only that V2's exact wording stands where the decision puts it and
that the replaced wording is gone. Written before the Professor applies the fixes (expected to fail until then).
S1 SETTLEMENT.md §1, row W1-02: the decided wording; the old "The vendor's release a supersession of the version" gone
S2 §8.188: "in §8.14 C3's sense (CON-0214, provisional)"; "in the book's sense" gone
S3 08.99 change-log, the C194 row: "CON-0214 (b), provisional"; every "determine = derive" followed by " under a reflexive closure"
S4 SETTLEMENT.md §9 cites VERIFIER-REPORT-V2.md with its sha256 (4afd7a89905c…)
Usage: python3 -I 03-methodology/checks/check_c194_e26_e29_strings.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent
T = L / "06-theory/manuscript"
st = (T / "review/C194-S0685-S0691/SETTLEMENT.md").read_text(encoding="utf-8")
s1 = re.search(r"^## 1\..*?(?=^## 2\.)", st, re.M | re.S); s1 = s1.group(0) if s1 else ""
w102 = "\n".join(l for l in s1.splitlines() if "W1-02" in l)
sec = next((T / "chapter_08").glob("08.188-*.md")).read_text(encoding="utf-8")
log = [l for l in (T / "chapter_08/08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "settlement C194" in l]
row = "\n".join(log)
s9 = st.split("## 9.", 1)[-1] if "## 9." in st else ""
# S1 accepts a sentence-initial capital only (corrected 2026-12-03 after the first run: the restated row begins a sentence,
# "Supersession …"; the words are unchanged; disclosed in the commit and to the Principal).
S1W = "upersession is declared by a governed act (§8.14 C3 L43; CON-0214, provisional); the vendor's release does not by itself make 2.69 superseded"
R = [("S1", re.search(r"[Ss]" + re.escape(S1W), w102) is not None
       and "is an organisation's act (§1.14.1)" in w102 and "The vendor's release a supersession" not in w102, "SETTLEMENT §1 W1-02"),
     ("S2", "in §8.14 C3's sense (CON-0214, provisional)" in sec and "in the book's sense" not in sec, "§8.188 L35"),
     ("S3", len(log) == 1 and "CON-0214 (b), provisional" in row and "determine = derive" in row
       and not re.search(r"determine = derive(?! under a reflexive closure)", row), "the change-log row"),
     ("S4", "VERIFIER-REPORT-V2.md" in s9 and "4afd7a89905c" in s9, "§9 cites V2 with its sha256")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
