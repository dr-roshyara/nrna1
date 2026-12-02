#!/usr/bin/env python3
"""Checks for RULEBOOK-v1.6-APPROVAL-PACKAGE.md (written before the package).

Decision addendum 2026-12-02T21:06:50Z: after the follow-up review, a final
approval package with the remaining Principal decisions; then stop.
"""
import hashlib
import pathlib
import re
import subprocess
import sys

HERE = pathlib.Path(__file__).resolve().parent.parent
PKG = HERE / "RULEBOOK-v1.6-APPROVAL-PACKAGE.md"
results = []


def check(cid, ok, label):
    results.append((cid, bool(ok), label))


def sha_ok(report):
    shaf = HERE / f"SHA256-{report}.txt"
    if not shaf.exists() or not (HERE / f"{report}.md").exists():
        return None
    want = shaf.read_text().split()[0]
    got = hashlib.sha256((HERE / f"{report}.md").read_bytes()).hexdigest()
    return want if want == got else None


text = PKG.read_text() if PKG.exists() else ""
check("P1", text and "2026-12-02T21:06:50Z" in text and "not approval" in text.lower()
      and "v1.5 remains authoritative" in text.lower(),
      "package exists; cites the decision; states it is not approval and v1.5 remains authoritative")

lane, theory = sha_ok("RULEBOOK-v1.6-FOLLOW-UP-REVIEW-LANE"), sha_ok("RULEBOOK-v1.6-FOLLOW-UP-REVIEW-THEORY")
check("P2", lane and theory and lane[:12] in text and theory[:12] in text,
      "both follow-up reports cited with their verified sha256")

majors = ["L-1", "L-2", "L-3", "L-4"] + [f"L-{i}" for i in range(6, 16)] + \
         ["T-1", "T-2", "T-3", "T-4", "T-8", "T-9", "T-10", "T-12", "T-14", "T-16", "T-17", "T-18"]
sec = text.split("## 2.", 1)[1].split("\n## ", 1)[0] if "## 2." in text else ""
rows = {m: re.search(r"^\| " + re.escape(m) + r" \|([^\n]*)", sec, re.M) for m in majors}
check("P3", len(majors) == 26 and all(r and r.group(1).count("|") >= 3 for r in rows.values()),
      "closure table: all 26 major findings, with both reviewers' verdicts")

sec3 = text.split("## 3.", 1)[1].split("\n## ", 1)[0] if "## 3." in text else ""
ids = [f"T2 N{i}" for i in range(1, 18)] + [f"L2 N{i}" for i in range(1, 27)]
missing = [i for i in ids if not re.search(re.escape(i) + r"(?!\d)", sec3)]
check("P4", sec3 and not missing, f"every new finding of both reports placed in a theme (missing: {missing[:6]})")

sec4 = text.split("## 4.", 1)[1].split("\n## ", 1)[0] if "## 4." in text else ""
check("P5", all(k in sec4 for k in ["L2 N6", "L2 N16", "L2 N12", "A6", "T2 N14", "T2 N15"]) and "[V]" in sec4,
      "GE verification of the decisive claims, labelled")

check("P6", "Errat" in text and "V14" in text and "the Principal's choice" in text,
      "errata of the GE's own records listed")

sec5 = text.split("## 5.", 1)[1].split("\n## ", 1)[0] if "## 5." in text else ""
check("P7", "disagree" in sec5.lower() and "L2 N22" in sec5,
      "the GE's disagreements with the reviewers stated")

sec6 = text.split("## 6.", 1)[1].split("\n## ", 1)[0] if "## 6." in text else ""
qs = re.findall(r"^\d+\. \*\*", sec6, re.M)
check("P8", len(qs) >= 6 and "Recommend" in sec6, "remaining Principal decisions numbered, each with a recommendation")

check("P9", re.search(r"^> ", text.split("## 7.", 1)[1] if "## 7." in text else "", re.M) is not None,
      "copy-ready decision text in a blockquote")

check("P10", "one model family" in text and "model diversity" in text,
      "independence limit stated")

root = HERE
while not (root / ".git").exists():
    root = root.parent
# pinned to the package's commit 433ea7047; the second correction round changes the draft afterwards, as authorised
r = subprocess.run(["git", "diff", "--quiet", "6cdeec3f3", "433ea7047", "--",
                    str(HERE / "RULEBOOK-v1.6-DRAFT.md"), str(HERE / "RULEBOOK-v1.6-TRACEABILITY.tsv"),
                    str(HERE / "RULEBOOK-v1.5.md"), str(HERE / "REVIEWER-INSTRUCTIONS.md")], cwd=root)
check("P11", r.returncode == 0, "draft, matrix, v1.5 and reviewer instructions unchanged from 6cdeec3f3 to the package (433ea7047)")

for cid, ok, label in results:
    print(("PASS" if ok else "FAIL"), cid, label)
fails = [c for c, ok, _ in results if not ok]
print("\nall checks pass" if not fails else f"\n{len(fails)} failing: {', '.join(fails)}")
sys.exit(1 if fails else 0)
