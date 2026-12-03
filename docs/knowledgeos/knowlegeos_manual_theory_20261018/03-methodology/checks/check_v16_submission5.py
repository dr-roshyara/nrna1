#!/usr/bin/env python3
"""Checks for the fifth-round submission (decision 2026-12-03T08:04:21Z, item 1 and GE clarification 4). Written before the package."""
import hashlib, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
P = M / "RULEBOOK-v1.6-FIFTH-ROUND-SUBMISSION.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
ck("T1", t and "2026-12-03T08:04:21Z" in t and "does not approve" in t and "v1.5 remains authoritative" in t, "cites the decision; approves nothing; v1.5 authoritative")
sha = (M / "SHA256-RULEBOOK-v1.6-VERIFICATION-5.txt").read_text().split()[0]
ck("T2", sha in t and sha == hashlib.sha256((M / "RULEBOOK-v1.6-VERIFICATION-5.md").read_bytes()).hexdigest(), "verification 5 cited by its sha256, which matches")
need = [f"V4-{i}" for i in range(1, 9)] + ["RES-1", "RES-2", "RES-3"] + [f"V5-{i}" for i in range(1, 11)]
ck("T3", all(n in t for n in need), f"every finding and every new defect reported (missing: {[n for n in need if n not in t]})")
ck("T4", "unverified" in t and "in part" in t and "N6-02" in t, "the [consistent] claims reported as confirmed, in part or unverified")
ck("T5", "to the Principal" in t and "no further round" in t and "closes nothing" in t, "open items to the Principal; no further round; the GE closes nothing")
ck("T6", "synchronisation" in t and "separate proposal files" in t, "synchronisation preparation named as the next step, as separate proposal files")
ck("T7", re.search(r"^> ", t, re.M) is not None and not re.search(r"v1\.6 is (now )?(approved|in force|active)", t, re.I), "copy-ready decision text; no approval claim")
# T8 pinned to its period (decision 2026-12-03T09:39:13Z, item 1): the record corrections change some of these files by
# authority; T8 tests that nothing changed between verification 5 (062168bff) and the submission (63d260581).
d = subprocess.run(["git", "diff", "--quiet", "062168bff", "63d260581", "--", "RULEBOOK-v1.6-DRAFT.md", "RULEBOOK-v1.6-TRACEABILITY.tsv",
                    "RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md", "RULEBOOK-v1.6-CORRECTION-5-CLOSURE-MATRIX.md", "RULEBOOK-v1.6-CORRECTION-REPORT-5.md",
                    "RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md", "checks/check_rulebook_v16_correction5.py",
                    "checks/check_rulebook_v16_correction4.py"], cwd=M)
ck("T8", d.returncode == 0, "nothing the verifier verified was changed afterwards by the GE (since 062168bff)")
ck("T9", t.count("[V]") >= 5 and "my error" in t, "the GE's own checks of the verifier's decisive claims are labelled; the GE's own errors acknowledged")
for c, ok, l in R: print(("PASS" if ok else "FAIL"), c, l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
