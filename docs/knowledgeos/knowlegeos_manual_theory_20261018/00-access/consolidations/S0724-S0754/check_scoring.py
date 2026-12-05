#!/usr/bin/env python3
"""Check of the planted-gap scoring for the consolidation S0724-S0754 (Rulebook v1.7 §12 item 5; protocol decided
2026-12-05T08:11:34Z, 00-access/ACCESS-RECORD.md). Written before the result and the release, in the form of S0651-S0684's.
K1 all seven reports (A, B, D, D2, G, H, integration) match their sha256 at receipt
K2 key and manifest released unedited into the review folder (hashes equal the sealing entry 08:17:39Z)
K3 each plant P1-P4 scored; score and series stated
K4 the stage-2 guard names every plant site
K5 validity notes; plant-site findings excluded from coding and from the residual-defect count (M6); counts, not rates
Usage: python3 -I 00-access/consolidations/S0724-S0754/check_scoring.py"""
import hashlib, pathlib, re, sys
L = pathlib.Path(__file__).resolve().parents[3]
F = L / "06-theory/manuscript/review/CONSOLIDATION-S0724-S0754"
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
reps = ["REPORT-A", "REPORT-B", "REPORT-D", "REPORT-D2", "REPORT-G", "REPORT-H", "INTEGRATION-REPORT"]
ok = all((F / f"SHA256-{r}.txt").exists() and (F / f"SHA256-{r}.txt").read_text().split()[0] == hashlib.sha256((F / f"{r}.md").read_bytes()).hexdigest() for r in reps)
ck("K1", ok, "all seven reports match their sha256 at receipt")
key, man = F / "PLANTED-GAP-ANSWER-KEY.md", F / "PLANTED-GAP-COPY-MANIFEST.txt"
ck("K2", key.exists() and man.exists() and hashlib.sha256(key.read_bytes()).hexdigest() == "29afdd49048bc5ab378c349426bbad6fb6a99c053c53d32c08ef9d0bd7bbe4a2"
   and hashlib.sha256(man.read_bytes()).hexdigest() == "75f679399b3474479d53d490e81961ce60a8dd099202e465ef85ade653bac941", "key and manifest released unedited")
t = (F / "PLANTED-GAP-RESULT.md").read_text(encoding="utf-8") if (F / "PLANTED-GAP-RESULT.md").exists() else ""
ck("K3", all(re.search(rf"^\| P{i} \|", t, re.M) for i in range(1, 5)) and "Score" in t and "Series" in t, "each plant scored; score and series stated")
ck("K4", "Stage-2 guard" in t and all(s in t for s in ("§10.2 L123", "§8.193 L54", "§8.195 L62", "§8.197 L20")), "stage-2 guard names every plant site")
ck("K5", "Validity notes" in t and "coding" in t and "M6" in t and not re.search(r"\d+(\.\d+)? ?%", t), "validity notes; coding and M6 exclusions; counts, not rates")
for c, ok, l in R: print(("PASS" if ok else "FAIL"), c, l)
f = [c for c, ok, _ in R if not ok]; print("\nall pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
