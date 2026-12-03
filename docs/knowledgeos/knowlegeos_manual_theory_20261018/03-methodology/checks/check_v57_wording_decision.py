#!/usr/bin/env python3
"""Check that the Principal's V5-7 wording decision (2026-12-03T11:03:49Z) is recorded verbatim, applied to nothing yet
(it takes effect "at approval"), and carried into the approval dossier §3. Written before the record.
Usage: python3 -I 03-methodology/checks/check_v57_wording_decision.py"""
import hashlib, pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T11:03:49Z.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
V = ('V5-7: the second coder\'s change-log sentence reads B, "only where its commission supplies them, each named in the '
     'commission by the Governance Engineer", replacing "by the Principal\'s grant (§7)", at approval.')
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
ck("V1", V in a, "the decision recorded verbatim")
ck("V2", all(k in a for k in ("does not approve v1.6", "draft is unchanged", "at approval")), "applied at approval only; not approval")
ds = (M / "RULEBOOK-v1.6-APPROVAL-DOSSIER.md").read_text(encoding="utf-8")
s3 = (re.search(r"^## 3\. .*?(?=^## 4\.)", ds, re.M | re.S) or [""])[0]
ck("V3", "2026-12-03T11:03:49Z" in s3 and "each named in the commission by the Governance Engineer" in s3, "dossier §3 carries the decided wording")
ck("V4", hashlib.sha256((M / "RULEBOOK-v1.6-DRAFT.md").read_bytes()).hexdigest().startswith("92d0c786"), "the draft unchanged")
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
