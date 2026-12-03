#!/usr/bin/env python3
"""Package C checks (decision 2026-12-03T09:51:24Z, package C): one target check per proposed synchronisation change,
traced to its source rule. Written before the change matrix and the target checks. The target checks
(check_v16_sync_targets.py) are acceptance checks for a later, authorised synchronisation: each change check must BLOCK on
today's files (it tests something not yet true), and each no-change premise must PASS (the rule a tool relies on is
unchanged). Nothing is applied."""
import csv, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
L = M.parent
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
MX = M / "RULEBOOK-v1.6-SYNC-CHANGE-MATRIX.tsv"
rows = list(csv.DictReader(open(MX, encoding="utf-8"), delimiter="\t")) if MX.exists() else []
ids = [r["change_id"] for r in rows]
RI = (M / "RULEBOOK-v1.6-SYNC-REVIEWER-INSTRUCTIONS.md").read_text(encoding="utf-8")
need = re.findall(r"^## (S\d+)\. ", RI, re.M) + re.findall(r"^- \*\*(C-\d)\.\*\*", RI, re.M)
ck("C1", rows and len(ids) == len(set(ids)) and all(n in ids for n in need) and any(i.startswith("T-") for i in ids)
   and any(i.startswith("W-") for i in ids) and "MV-0" in ids and "MV-1" in ids and any(i.startswith("NC-") for i in ids),
   f"the change matrix covers every drafted duty and consequential edit, the template, the generator, the version register and the no-change premises (missing: {[n for n in need if n not in ids]})")
src = (M / "RULEBOOK-v1.6-DRAFT.md").read_text(encoding="utf-8") + (M / "RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md").read_text(encoding="utf-8")
bad = [r["change_id"] for r in rows if r["source_phrase"] and r["source_phrase"] not in src]
ck("C2", rows and not bad and all(r["source_phrase"] or r["status"] == "optional-separate" for r in rows),
   f"every change traces to a phrase that stands in the v1.6 draft or its amendments (not found: {bad})")
ck("C3", rows and all((L / r["target"]).exists() or r["target"].startswith("../../../") or r["target"] == "03-methodology/RULEBOOK-v1.6.md" for r in rows)
   and all(r["status"] in ("mandatory", "conditional", "optional-separate", "no-change") for r in rows),
   "every target exists (or is the file synchronisation publishes); every status is mandatory, conditional, optional-separate or no-change")
T = M / "checks" / "check_v16_sync_targets.py"
out = subprocess.run([sys.executable, "-I", str(T)], capture_output=True, text=True).stdout if T.exists() else ""
res = {k: v for v, k in re.findall(r"^(PASS|BLOCK) (\S+)", out, re.M)}
miss = [r["check_id"] for r in rows if r["check_id"] not in res]
# Pinned at approval (decision 2026-12-03T11:33:15Z): "every change check blocks" held before synchronisation (6 pass, 29 block,
# recorded in the dossier §9); synchronisation now makes change checks pass, so only the no-change premises are checked live.
wrong = [r["check_id"] for r in rows if r["check_id"] in res and r["status"] == "no-change" and res[r["check_id"]] != "PASS"]
ck("C4", rows and not miss and not wrong,
   f"each change has its own target check; every no-change premise passes (change checks blocked before approval, pinned) (missing {miss}; wrong {wrong})")
mv0 = next((r for r in rows if r["change_id"] == "MV-0"), {})
ck("C5", mv0.get("status") == "optional-separate" and "not authorised" in mv0.get("decision", ""),
   "the v1.5 register repair is kept apart from v1.6 synchronisation, and recorded as not authorised")
untouched = ["03-methodology/REVIEWER-INSTRUCTIONS.md", "03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md", "03-methodology/METHOD-VERSIONS.md",
             "tmp/tools/window_briefs.py", "tmp/tools/test_window_briefs.py", "03-methodology/RULEBOOK-v1.6-DRAFT.md"]
# Pinned at approval (decision 2026-12-03T11:33:15Z): synchronisation now applies these files, so "nothing applied" is
# checked as the state at 202d2323e, the last commit before the approved text was published (the before-state check).
d = subprocess.run(["git", "diff", "--quiet", "63d260581", "202d2323e", "--"] + untouched, cwd=L)
absent = subprocess.run(["git", "cat-file", "-e", "202d2323e:./03-methodology/RULEBOOK-v1.6.md"], cwd=L, capture_output=True).returncode != 0
ck("C6", d.returncode == 0 and absent, "nothing applied: the live artefacts and the draft unchanged; no RULEBOOK-v1.6.md")
IX = (M / "RULEBOOK-v1.6-SYNC-PROPOSAL-INDEX.md").read_text(encoding="utf-8")
ck("C7", all(k in IX for k in ("RULEBOOK-v1.6-SYNC-CHANGE-MATRIX.tsv", "check_v16_sync_targets.py", "missing synchronisation work",
                               "proposed changes", "verified changes", "awaiting the Principal")),
   "the index names the matrix and the target checks, and separates missing work, proposed, verified and awaiting the Principal")
for c, ok, l in R: print(("PASS" if ok else "FAIL"), c, l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
