#!/usr/bin/env python3
"""Independent check of the frozen copy for the consolidation S0685-S0723: no planted-gap test (decision 2026-12-04T11:43:59Z), so
"the frozen copy equals the working book" (Rulebook v1.6 §12). Written before the copy. The freeze point is the Professor's briefs
commit 00b11f64f; the file set follows the S0651-S0684 practice (06-theory top files except handovers; manuscript top files,
SUMMARIES and chapter files; four tools).
F1 expected set derived from the freeze commit, non-trivial
F2 the copy holds exactly the expected files
F3 every file byte-equal to the freeze commit (no plants, no edits)
F4 the working book equals the freeze commit for every expected file (the copy equals the working book at the freeze)
F5 COPY-MANIFEST.txt in the consolidation folder lists every copy file once with its sha256, matching the copy
F6 no 00-access path, no handover, no answer key or plant file in the copy or the folder
Usage: python3 -I 00-access/consolidations/S0685-S0723/check_frozen_copy.py"""
import hashlib, pathlib, subprocess, sys
HERE = pathlib.Path(__file__).resolve().parent; LANE = HERE.parents[2]
BASE = "00b11f64f"
FOLD = LANE / "06-theory/manuscript/review/CONSOLIDATION-S0685-S0723"; COPY = FOLD / "BOOK-UNDER-REVIEW"
TOOLS = ["tmp/tools/book_search.py", "tmp/tools/book_synonyms.tsv", "tmp/tools/qualifier_check.py", "tmp/tools/term_concordance.py"]
fails = []
def check(n, ok, why=""):
    print(("PASS " if ok else "FAIL ") + n + ("" if ok else f" — {why}"))
    if not ok: fails.append(n)
def git(*a): return subprocess.run(["git", *a], cwd=LANE, capture_output=True, check=True).stdout
pre = git("rev-parse", "--show-prefix").decode().strip()
tree = [p[len(pre):] for p in git("ls-tree", "-r", "--full-name", "--name-only", BASE, "06-theory", "tmp/tools").decode().splitlines()]
def wanted(p):
    parts = p.split("/")
    if p in TOOLS: return True
    if parts[0] != "06-theory": return False
    if len(parts) == 2: return not parts[1].startswith("HANDOVER-")
    if parts[1] != "manuscript": return False
    if len(parts) == 3: return True
    if parts[2] == "SUMMARIES": return True
    return parts[2].startswith("chapter_") and len(parts) == 4
EXP = sorted(p for p in tree if wanted(p))
HAVE = sorted(str(f.relative_to(COPY)) for f in COPY.rglob("*") if f.is_file()) if COPY.exists() else []
check("F1 expected set from the freeze commit, non-trivial", len(EXP) > 331, len(EXP))
check("F2 the copy holds exactly the expected files", bool(HAVE) and HAVE == EXP, f"missing {sorted(set(EXP)-set(HAVE))[:5]}, extra {sorted(set(HAVE)-set(EXP))[:5]}")
blob = {p: git("show", f"{BASE}:{pre}{p}") for p in EXP}
diff = [p for p in EXP if not (COPY / p).exists() or (COPY / p).read_bytes() != blob[p]]
check("F3 every copy file byte-equal to the freeze commit", not diff, diff[:5])
wt = [p for p in EXP if (LANE / p).read_bytes() != blob[p]]
check("F4 the working book equals the freeze commit", not wt, wt[:5])
man = FOLD / "COPY-MANIFEST.txt"
rows = [l.split("  ", 1) for l in man.read_text(encoding="utf-8").splitlines() if l.strip()] if man.exists() else []
mp = {p: h for h, p in rows}
bad = [p for p in EXP if mp.get(p) != hashlib.sha256((COPY / p).read_bytes()).hexdigest()] if HAVE else EXP
check("F5 the manifest lists every copy file once with its sha256", rows and len(mp) == len(rows) == len(EXP) and not bad, f"rows {len(rows)}, bad {bad[:3]}")
names = HAVE + [f.name for f in FOLD.iterdir()]
check("F6 no 00-access, handover, answer key or plant file", not any(s in n.upper() for n in names for s in ("00-ACCESS", "HANDOVER", "ANSWER-KEY", "PLANT")))
print(f"\n{len(fails)} failing" if fails else "\nall passed"); sys.exit(1 if fails else 0)
