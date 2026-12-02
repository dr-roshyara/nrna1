#!/usr/bin/env python3
"""Check that the Principal's commission of the S0651–S0684 consolidation (2026-12-02T23:01:39Z) is recorded verbatim, with the frozen
rule version the S0651 coding test now tests. Written before the record."""
import hashlib, pathlib, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
sha = hashlib.sha256((M / "RULEBOOK-v1.6-DRAFT.md").read_bytes()).hexdigest()
need = ["## Addendum 2026-12-02T23:01:39Z: consolidation S0651–S0684 commissioned",
        "I commission the consolidation of S0651–S0684 now, knowing that its findings will precede the fourth-round §10 corrections",
        "[The fourth round is authorised / is not authorised now.", "not treated as authorised", sha, "GE notes, for the Principal"]
miss = [k for k in need if k not in d]
print("PASS C2 recorded verbatim; bracket read as no authorisation; frozen draft sha256 recorded" if not miss else f"FAIL C2 missing: {miss}")
sys.exit(1 if miss else 0)
