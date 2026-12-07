#!/usr/bin/env python3
"""The GE's check on C210's settled status lines, written before them (practice (1): written only in the settlement commit).
Pattern: check_c209_settled_status.py, under Rulebook v1.7 (one verifier, on Sonnet; no V2).
S1 SETTLEMENT head: "Status: settled", V1 (sha256 8b31efb6…) with 28 faithful / 15 faithful in part / 0 not faithful, V1's
   fixes applied in its exact wording, the GE's string check (check_c210_v1_fixes.py), practice (1) cited
   "(issued by 2026-12-03T19:04:20Z"; no "awaiting" and no "not committed"
S2 §8.204's status line, the index row of §8.204, map line 378 and change-log row(s) "C210": settled; none still reads "awaiting"
   or "not committed"; the section's status line names VERIFIER-REPORT-V1.md
S3 the GE's string check of V1's fixes still passes
S4 SETTLEMENT §7 records V1's own deviations (V1's report §8: regex greps on the contents of named book files; whole-file
   searches of sources open only at cited lines, among them S0776)
S5 SETTLEMENT records V1's observations given without a fix, each on a line naming V1 and "observation": .4's input listing at
   L86; the reason S0786 gives for renaming a_t (L567–573); the brief's question numbered 12 against the commission's 11; W1's
   own `grep -n -o -E` not carried in §7 item 8; the time of working practice (1) not found in the files V1 could open
   ("upper bound")
S6 SETTLEMENT records whether V1's optional fixes F9b, F13, F14, F15, F16, F17, F20, F22, F23 and F24 were applied
S7 the V1 fixes' diff: SETTLEMENT names SETTLEMENT-DIFF-V1.txt, and the file exists in the C210 folder (the Professor's
   before-copies, as the Professor stated before the fixes)
Usage: python3 -I 03-methodology/checks/check_c210_settled_status.py"""
import pathlib, subprocess, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C210-S0784-S0786"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
head = next((l for l in st.splitlines() if l.startswith("**Status")), "")
need = ["**Status: settled**", "8b31efb6", "28 faithful", "15 faithful in part", "0 not faithful",
        "check_c210_v1_fixes.py", "(issued by 2026-12-03T19:04:20Z"]
s1 = [n for n in need if n not in head] + [b for b in ("awaiting", "not committed") if b in head]
S = C8 / "08.204-knowledge-a-typed-model-not-a-ladder-a-knowledge-state-relative-to-its-knower-a-type-system-that-uses-inclusion-for-components-and-coherence-kept-from-conflict-freedom.md"
sf = S.read_text(encoding="utf-8").splitlines()
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
places = {"§8.204 status": next((l for l in sf if l.startswith("Status:")), ""),
          "index row": first(C8 / "08.00-index.md", "| 8.204 |"), "map 378": first(T / "THEORY-MAP.md", "- **Window C210**"),
          "change log": "\n".join(l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "C210" in l)}
s2 = []
for k, t in places.items():
    if "settled" not in t: s2.append(f"{k}: no 'settled'")
    for b in ("awaiting", "not committed"):
        if b in t: s2.append(f"{k}: still '{b}'")
s2 += [f"§8.204 status: lacks {n}" for n in ("VERIFIER-REPORT-V1.md",) if n not in places["§8.204 status"]]
s3 = subprocess.run(["python3", "-I", str(L / "03-methodology/checks/check_c210_v1_fixes.py")], capture_output=True).returncode == 0
s7t = st.split("## 7.", 1)[1].split("\n## ", 1)[0] if "## 7." in st else ""
v = s7t.split("V1", 1)[1] if "V1" in s7t else ""
s4 = "regex" in v and "S0776" in v
ln = [l for l in st.splitlines() if "V1" in l and "observation" in l]
s5 = all(any(x in l for l in ln) for x in ("L86", "L567", "question 12", "-o -E", "upper bound"))
s6 = all(x in st for x in ("F9b", "F13", "F14", "F15", "F16", "F17", "F20", "F22", "F23", "F24"))
s7 = "SETTLEMENT-DIFF-V1.txt" in st and (F / "SETTLEMENT-DIFF-V1.txt").exists()
R = [("S1", not s1, "SETTLEMENT head", s1), ("S2", not s2, "status lines settled", s2), ("S3", s3, "V1 fix strings still pass", []),
     ("S4", s4, "§7 records V1's own deviations", []), ("S5", s5, "V1's observations without a fix recorded", []),
     ("S6", s6, "optional fixes recorded", []), ("S7", s7, "the V1 fixes' diff named and present", [])]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
