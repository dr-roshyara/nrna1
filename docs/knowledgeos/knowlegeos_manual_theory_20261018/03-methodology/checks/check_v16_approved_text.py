#!/usr/bin/env python3
"""Checks for the published Rulebook v1.6 (P-1) with the rule-text changes of the approval (decision 2026-12-03T11:33:15Z,
point 2; V5-7 2026-12-03T11:03:49Z). Written before the text (test-first, point 3). The draft stays the candidate record.
A1  RULEBOOK-v1.6.md exists; title without "(DRAFT)"; Status APPROVED citing 2026-12-03T11:33:15Z, the draft record and
    activation on the GE's record of passing checks
A2  V5-2 B: a reason for every code; a code without one is returned; the "code only" fallback deleted
A3  V5-3 A with Owner 1 B: the stage the finding's own scope had reached; a milestone review placed as a consolidation;
    a theory turn's first detector unavailable; the old "same rule" sentence gone
A4  V5-4 A: the reconstruction-miss scope includes content carried split or narrowed
A5  V5-5 A: the locus is a one-code field; locus figures provisional until a later span
A6  V5-6 A with C: confirmed findings only; several raising classes each recorded, the figure under each
A7  V5-7 B: "each named in the commission by the Governance Engineer"; "by the Principal's grant (§7)" gone
A8  each change marked "(decided 2026-12-03T11:33:15Z" (6 marks: V5-2..V5-6, Owner 1) and V5-7 citing 11:03:49Z
A9  nothing else changed: same line count as the draft; lines differ only in the title, the Status row and the four §10 sites
A10 the draft unchanged (sha256 92d0c786...)
Usage: python3 -I 03-methodology/checks/check_v16_approved_text.py"""
import hashlib, pathlib, sys
M = pathlib.Path(__file__).resolve().parent.parent
D = (M / "RULEBOOK-v1.6-DRAFT.md").read_text(encoding="utf-8")
p = M / "RULEBOOK-v1.6.md"
V = p.read_text(encoding="utf-8") if p.exists() else ""
dl, vl = D.split("\n"), V.split("\n")
st = next((l for l in vl if l.startswith("| Status |")), "")
R = []
def ck(c, ok, l, d=""): R.append((c, bool(ok), l, d))
ck("A1", V and "(DRAFT)" not in vl[0] and st.startswith("| Status | **APPROVED**") and all(k in st for k in ("2026-12-03T11:33:15Z", "RULEBOOK-v1.6-DRAFT.md", "8f7e53247", "the Governance Engineer records")),
   "published, APPROVED, citing the decision, the draft record and the activation rule")
ck("A2", "a code without a reason is returned to its coder before agreement is computed" in V and "the other coder sees the code only" not in V
   and "or the code only where no reason is recorded" not in V, "V5-2 B")
ck("A3", all(k in V for k in ("at the stage that the finding's own scope", "A milestone review is placed as a consolidation",
   "a finding raised in a theory turn, or by its settlement verifier, has the first detector **unavailable**")) and "is placed by the same rule, at the stage current" not in V,
   "V5-3 A with Owner 1 B")
ck("A4", "the source's content is stated wrongly, not carried into the book, or carried split or narrowed" in V, "V5-4 A")
ck("A5", "Class, reconstruction-miss class with its locus, location" in V and "locus figures are provisional" in V, "V5-5 A, locus provisional")
ck("A6", "The per-window figure counts confirmed findings only" in V and "gives the figure under each reviewer's class" in V, "V5-6 A with C")
ck("A7", "only where its commission supplies them, each named in the commission by the Governance Engineer" in V and "by the Principal's grant (§7)" not in V, "V5-7 B")
ck("A8", V.count("(decided 2026-12-03T11:33:15Z") >= 6 and "(decided 2026-12-03T11:03:49Z" in V, "the decision marks", f"{V.count('(decided 2026-12-03T11:33:15Z')}")
diff = [i for i in range(min(len(dl), len(vl))) if dl[i] != vl[i]]
sites = {0, 4} | {i for i, l in enumerate(dl) if any(k in l for k in ("the two coders' reasons for each disagreement are recorded",
          "the source's content is stated wrongly or not carried into the book", "by the Principal's grant (§7)",
          "placed at the stage current at the date of its report"))}
ck("A9", V and len(dl) == len(vl) and set(diff) <= sites, "only the title, the Status row and the decided sites changed", f"{sorted(set(diff) - sites)[:5]}")
ck("A10", hashlib.sha256(D.encode("utf-8")).hexdigest().startswith("92d0c786"), "the draft unchanged")
for c, ok, l, d in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok or not d else f" ({d})"))
f = [c for c, ok, *_ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
