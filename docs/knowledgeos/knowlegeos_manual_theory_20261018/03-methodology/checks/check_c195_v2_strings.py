#!/usr/bin/env python3
"""The GE's string confirmation for C195 under the Principal's decision of 2026-12-03T17:35:52Z (option A, V2's exact fixes).
An evidence check, NOT a fidelity judgement. Written before the Professor applies the fixes (expected to fail until then).
T1 §1 W1-12: "can find nothing necessary"; no unmodalled "finds nothing necessary"
T2 §1 W1-08: "as a graded completeness beyond E10's licence"
T3 §1 W1-06: L306 cited for the question; "cites L309 only" gone
T4 §1 W1-09: the "can present" list a capability; "recorded as must-dos it does not give" gone
T5 status lines true and complete: §8.189 L5 and the change-log row give the V2 address with its folder; index row and map line
   give V2's scope (X-01–X-11); all four and SETTLEMENT.md's head line name the Principal's decision 2026-12-03T17:35:52Z;
   no "awaiting its fidelity verifier" in the head line
Usage: python3 -I 03-methodology/checks/check_c195_v2_strings.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"
R_ = T / "manuscript/review/C195-S0692-S0703"
st = (R_ / "SETTLEMENT.md").read_text(encoding="utf-8")
s1 = re.search(r"^## 1\..*?(?=^## 2\.)", st, re.M | re.S); s1 = s1.group(0) if s1 else ""
row = lambda k: "\n".join(l for l in s1.splitlines() if l.startswith(f"| {k} |"))
head = "\n".join(st.splitlines()[:8])
sec = next((T / "manuscript/chapter_08").glob("08.189-*.md")).read_text(encoding="utf-8").splitlines()
s_1 = next((l for l in sec if l.startswith("Status:")), "")
idx = next((l for l in (T / "manuscript/chapter_08/08.00-index.md").read_text(encoding="utf-8").splitlines() if l.startswith("| 8.189 |")), "")
mp = next((l for l in (T / "THEORY-MAP.md").read_text(encoding="utf-8").splitlines() if l.startswith("- **Window C195**")), "")
log = next((l for l in (T / "manuscript/chapter_08/08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "settlement C195" in l), "")
DEC, ADDR = "2026-12-03T17:35:52Z", "review/C195-S0692-S0703/VERIFIER-REPORT-V2.md"
w12, w08, w06, w09 = row("W1-12"), row("W1-08"), row("W1-06"), row("W1-09")
R = [("T1", "can find nothing necessary" in w12 and not re.search(r"(?<!can )finds nothing necessary", w12.split("*(")[0]), "§1 W1-12"),
     ("T2", "as a graded completeness beyond E10's licence" in w08, "§1 W1-08"),
     ("T3", "L306" in w06 and "cites L309 only" not in w06, "§1 W1-06"),
     ("T4", "capability" in w09 and "can present" in w09 and "recorded as must-dos it does not give" not in w09, "§1 W1-09 (b)"),
     ("T5", ADDR in s_1 and ADDR in log and "X-01" in idx and "X-01" in mp
            and all(DEC in t for t in (s_1, idx, mp, log, head)) and "awaiting its fidelity verifier" not in head, "status lines true and complete")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
