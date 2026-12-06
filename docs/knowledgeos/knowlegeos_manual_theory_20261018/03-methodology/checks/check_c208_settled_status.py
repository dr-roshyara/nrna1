#!/usr/bin/env python3
"""The GE's check on C208's settled status lines, written before them (practice (1): written only in the settlement commit).
Pattern: check_c207_settled_status.py, under Rulebook v1.7 (one verifier, on Sonnet; no V2).
S1 SETTLEMENT head: "Status: settled", V1 (sha256 4ceaea5c…) with 29 faithful / 5 faithful in part / 0 not faithful, V1's
   fixes applied in its exact wording, the GE's string check (check_c208_v1_fixes.py), practice (1) cited
   "(issued by 2026-12-03T19:04:20Z"; no "awaiting" and no "not committed"
S2 §8.202's status line, the index row of §8.202, map line 376 and change-log row(s) "C208": settled; none still reads "awaiting"
   or "not committed"; the section's status line names VERIFIER-REPORT-V1.md
S3 the GE's string check of V1's fixes still passes
S4 SETTLEMENT §7 records V1's own deviation (V1's report §8: one command beginning with `cd` and a shell variable, denied)
S5 SETTLEMENT records V1's observations given without a fix, each on a line naming V1 and "observation": E-14 with E-17 (the
   pairing of mode against evaluation), and T8-15
S6 SETTLEMENT records whether V1's optional fixes F2, F7, F8b and F13 were applied
Usage: python3 -I 03-methodology/checks/check_c208_settled_status.py"""
import pathlib, subprocess, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C208-S0774-S0778"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
head = next((l for l in st.splitlines() if l.startswith("**Status")), "")
need = ["**Status: settled**", "4ceaea5c", "29 faithful", "5 faithful in part", "0 not faithful",
        "check_c208_v1_fixes.py", "(issued by 2026-12-03T19:04:20Z"]
s1 = [n for n in need if n not in head] + [b for b in ("awaiting", "not committed") if b in head]
S = C8 / "08.202-a-knowledge-atom-an-assertion-truth-kept-from-truth-assessment-evidence-relative-to-a-proposition-and-an-epistemic-state-in-several-components.md"
sf = S.read_text(encoding="utf-8").splitlines()
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
places = {"§8.202 status": next((l for l in sf if l.startswith("Status:")), ""),
          "index row": first(C8 / "08.00-index.md", "| 8.202 |"), "map 376": first(T / "THEORY-MAP.md", "- **Window C208**"),
          "change log": "\n".join(l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "C208" in l)}
s2 = []
for k, t in places.items():
    if "settled" not in t: s2.append(f"{k}: no 'settled'")
    for b in ("awaiting", "not committed"):
        if b in t: s2.append(f"{k}: still '{b}'")
s2 += [f"§8.202 status: lacks {n}" for n in ("VERIFIER-REPORT-V1.md",) if n not in places["§8.202 status"]]
s3 = subprocess.run(["python3", "-I", str(L / "03-methodology/checks/check_c208_v1_fixes.py")], capture_output=True).returncode == 0
s7t = st.split("## 7.", 1)[1].split("\n## ", 1)[0] if "## 7." in st else ""
v = s7t.split("V1", 1)[1] if "V1" in s7t else ""
s4 = "cd" in v and "shell variable" in v and "denied" in v
ln = [l for l in st.splitlines() if "V1" in l and "observation" in l]
s5 = any("E-14" in l and "E-17" in l for l in ln) and any("T8-15" in l for l in ln)
s6 = all(x in st for x in ("F2", "F7", "F8b", "F13"))
R = [("S1", not s1, "SETTLEMENT head", s1), ("S2", not s2, "status lines settled", s2), ("S3", s3, "V1 fix strings still pass", []),
     ("S4", s4, "§7 records V1's own deviation", []), ("S5", s5, "V1's observations without a fix recorded", []),
     ("S6", s6, "optional fixes recorded", [])]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
