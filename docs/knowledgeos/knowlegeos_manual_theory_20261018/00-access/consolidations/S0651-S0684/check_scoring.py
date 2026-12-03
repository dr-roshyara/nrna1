#!/usr/bin/env python3
"""Check of the planted-gap scoring for consolidation S0651-S0684 (Rulebook v1.5 §12 item 5; protocol (a), the Principal
2026-12-02T23:18:03Z). Written before the result and the release."""
import hashlib, pathlib, re, sys
L = pathlib.Path(__file__).resolve().parents[3]
F = L / "06-theory/manuscript/review/CONSOLIDATION-S0651-S0684"
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
reps = ["REPORT-A", "REPORT-B", "REPORT-C", "REPORT-D", "REPORT-D2", "REPORT-E", "REPORT-E2", "REPORT-G", "REPORT-H", "INTEGRATION-REPORT"]
ok = all((F / f"SHA256-{r}.txt").read_text().split()[0] == hashlib.sha256((F / f"{r}.md").read_bytes()).hexdigest() for r in reps)
ck("K1", ok, "all ten reports match their sha256 at receipt")
key, man = F / "PLANTED-GAP-ANSWER-KEY.md", F / "PLANTED-GAP-COPY-MANIFEST.txt"
ck("K2", key.exists() and man.exists() and hashlib.sha256(key.read_bytes()).hexdigest().startswith("5b07c786507ebcf7")
   and hashlib.sha256(man.read_bytes()).hexdigest().startswith("9110b525872f7125"), "key and manifest released unedited (hashes equal the sealing entry)")
t = (F / "PLANTED-GAP-RESULT.md").read_text(encoding="utf-8") if (F / "PLANTED-GAP-RESULT.md").exists() else ""
ck("K3", all(re.search(rf"^\| P{i} \|", t, re.M) for i in range(1, 5)) and "Score" in t and "Series" in t, "each plant scored; score and series stated")
ck("K4", "Stage-2 guard" in t and all(s in t for s in ("§6.3 L50", "§8.14 L57", "§8.182 L28", "§8.185 L19")), "stage-2 guard names every plant site")
ck("K5", "Validity notes" in t and "coding test" in t and not re.search(r"\d+(\.\d+)? ?%", t), "validity notes; exclusion from the coding test; counts, not rates")
for c, ok, l in R: print(("PASS" if ok else "FAIL"), c, l)
f = [c for c, ok, _ in R if not ok]; print("\nall pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
