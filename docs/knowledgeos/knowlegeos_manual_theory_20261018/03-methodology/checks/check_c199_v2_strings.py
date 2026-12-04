#!/usr/bin/env python3
"""The GE's string check on C199's fixes after V2 (VERIFIER-REPORT-V2.md, sha256 0c4290d3…, 242ecc301), written BEFORE the fixes.
An EVIDENCE check that V2's exact wording is applied where V2 names it, NOT a fidelity judgement. Standing default (2026-12-04T07:15:22Z):
V2 found nothing not faithful and gave exact wording for every 'in part' row (X-01, X-16, X-25, X-26) and restatement (R-1 to R-5).
J1 V2's fixes present   J2 replaced wordings absent   J3 SETTLEMENT has a §11 recording V2's fixes, each row naming V2
Usage: python3 -I 03-methodology/checks/check_c199_v2_strings.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C199-S0719-S0720"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
sec = lambda n: st.split(f"## {n}.", 1)[1].split("\n## ", 1)[0] if f"## {n}." in st else ""
sf = next(C8.glob("08.193-*.md")).read_text(encoding="utf-8")
w10 = (F / "W10-DEPENDENCY.md").read_text(encoding="utf-8"); wn = (F / "WINDOW-NOTES.md").read_text(encoding="utf-8")
corr = "\n".join(l for l in (F / "STAGE-EVENTS.tsv").read_text(encoding="utf-8").splitlines() if l.startswith("correct"))
across = next((l for l in sf.splitlines() if l.startswith("- **Across the sources.**")), "")
fix = [("X-01 Across", across, 'and its review calls it "stronger than the previous synthesis in one respect" (L439)'),
       ("X-16 .4", sf, "by Ω infinite, the sources' hypothesis, and by D* infinite, a reading (C1, C3)"),
       ("X-25 W10", w10, "precedes both closes (S0719 22:54:28Z; S0720 22:54:43Z)"),
       ("X-26 STAGE-EVENTS correct row", corr, "precedes both closes (S0719 22:54:28Z; S0720 22:54:43Z)"),
       ("R-1 C2 Lineage", sf, 'and reports the classical texts themselves ("From the texts:", L23–34; L44–45, L203, L221)'),
       ("R-2 .2 (viii)", sf, 'with no premise stated on its size beyond "may be unbounded" (L1988), the "genuinely unbounded" of L1640 being said of Ω'),
       ("R-3 §1 W1-09", sec(1), '*(after V1, X-01, X-02: S0719 reports a document; S0720\'s synthesis reports the texts themselves, "From the texts:", L23–34, L44–45)*'),
       ("R-4 §1 W1-03", sec(1), '*(after V1, X-08, X-09: the stated premise for Ω also at L1469; "an infinite set" (L1713) not said to be D*)*'),
       ("R-5 WINDOW-NOTES", wn, '*(after V1, X-01: there S0720\'s synthesis reports the texts themselves, "From the texts:"; the document is S0719\'s, L3, L37, L178)*')]
miss = [k for k, t, s in fix if s not in t]
old = [("Across", across, 'calls it stronger than "the previous synthesis" (L439)'), ("§8.193", sf, "by Ω and D* infinite, a reading (C1, C3)"),
       ("W10", w10, "precedes S0720's close at 22:54:43Z and is not after both closes"), ("STAGE-EVENTS", corr, "is not after both closes"),
       ("§8.193", sf, "and the document on the classical texts (L23–34, L44–45, L203, L221)"),
       ("§8.193", sf, 'beyond "unbounded" (L1640)')]
hits = [f"{k}: {o}" for k, t, o in old if o in t]
s11 = sec(11); rows = [l for l in s11.splitlines() if re.match(r"^\| \S", l) and not l.startswith("| ---") and "V2" in l]
j3 = [] if s11 and len(rows) >= 9 else [f"§11 rows naming V2: {len(rows)} of 9"]
R = [("J1", not miss, f"V2's fixes present ({len(fix)})", miss), ("J2", not hits, "replaced wordings absent", hits), ("J3", not j3, "§11 records V2's fixes", j3)]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
