#!/usr/bin/env python3
"""Checks for the fourth-round submission (decision 2026-12-02T23:07:18Z, Decision 1 §4.7 and §7). Written before the package."""
import hashlib, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
P = M / "RULEBOOK-v1.6-FOURTH-ROUND-SUBMISSION.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
ck("S1", t and "2026-12-02T23:07:18Z" in t and "does not approve" in t and "v1.5 remains authoritative" in t, "cites the decision; approves nothing; v1.5 authoritative")
sha = (M / "SHA256-RULEBOOK-v1.6-VERIFICATION-4.txt").read_text().split()[0]
ck("S2", sha in t and sha == hashlib.sha256((M / "RULEBOOK-v1.6-VERIFICATION-4.md").read_bytes()).hexdigest(), "verification 4 cited by its sha256, which matches")
need = ["NEW-4", "NEW-6", "NEW-7", "NEW-13"] + [f"V3-{i}" for i in range(1, 10)] + [f"V4-{i}" for i in range(1, 9)]
ck("S3", all(n in t for n in need), f"every finding and every new defect reported (missing: {[n for n in need if n not in t]})")
ck("S4", "unverified" in t and "rejected" in t and "stage 6" in t, "the [consistent] claims reported as confirmed, in part, rejected or unverified")
ck("S5", "to the Principal" in t and "no second verifier" in t and "closes nothing" in t, "open items to the Principal; no second verifier; the GE closes nothing")
ck("S6", "synchronisation" in t and "not prepared" in t, "synchronisation preparation stated, with its state and the reason")
ck("S7", re.search(r"^> ", t, re.M) is not None and not re.search(r"v1\.6 is (now )?(approved|in force|active)", t, re.I), "copy-ready decision text; no approval claim")
# S8 pinned to its period (decision 2026-12-03T08:04:21Z): the fifth round changes these files by authority; S8 tests that
# nothing changed between verification 4 (8f346e6e5) and the submission commit (ab95d585a).
d = subprocess.run(["git", "diff", "--quiet", "8f346e6e5", "ab95d585a", "--", "RULEBOOK-v1.6-DRAFT.md", "RULEBOOK-v1.6-TRACEABILITY.tsv",
                    "RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md", "RULEBOOK-v1.6-CORRECTION-4-CLOSURE-MATRIX.md", "checks/check_rulebook_v16_correction4.py"], cwd=M)
ck("S8", d.returncode == 0, "nothing the verifier verified was changed afterwards by the GE")
ck("S9", t.count("[V]") >= 5, "the GE's own checks of the verifier's decisive claims are labelled")
for c, ok, l in R: print(("PASS" if ok else "FAIL"), c, l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
