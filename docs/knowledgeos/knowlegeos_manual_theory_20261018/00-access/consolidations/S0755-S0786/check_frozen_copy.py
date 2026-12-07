#!/usr/bin/env python3
"""Check of the frozen copy for the consolidation S0755-S0786. No planted-gap test runs here (commission §4; decision
2026-12-07T15:32:19Z), so the copy must equal the working book at the freeze, byte for byte. Written before the copy (RED first),
in the form of S0724-S0754's check_frozen_copy.py with the plant checks replaced by "no file differs". Freeze point: the briefs'
commit ee01991cc. The manifest is COPY-MANIFEST.sha256 in this folder (00-access, which no reader opens).
F1 expected set derived from the freeze commit, non-trivial
F2 the copy holds exactly the expected files
F3 no file of the copy differs from the freeze commit
F4 no 00-access path and no handover in the copy; no key, manifest or plant file in the reviewers' folder
F5 the working book equals the freeze commit for every expected file
F6 the manifest lists every copy file once with its sha256, matching the copy
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_frozen_copy.py"""
import hashlib, pathlib, re, subprocess, sys
HERE = pathlib.Path(__file__).resolve().parent; LANE = HERE.parents[2]
BASE = "ee01991cc"
FOLD = LANE / "06-theory/manuscript/review/CONSOLIDATION-S0755-S0786"; COPY = FOLD / "BOOK-UNDER-REVIEW"; MAN = HERE / "COPY-MANIFEST.sha256"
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
check("F1 the expected set is derived from the freeze commit and is non-trivial", len(EXP) > 340, len(EXP))
check("F2 the copy holds exactly the expected files", bool(HAVE) and HAVE == EXP, f"missing {len(set(EXP)-set(HAVE))}, extra {len(set(HAVE)-set(EXP))}")
blob = {p: git("show", f"{BASE}:{pre}{p}") for p in EXP}
diff = [p for p in EXP if not (COPY / p).exists() or (COPY / p).read_bytes() != blob[p]]
check("F3 no file of the copy differs from the freeze commit", bool(HAVE) and not diff, diff[:5])
inf = [f.name for f in FOLD.iterdir() if f.is_file() and re.search(r"KEY|MANIFEST|PLANT", f.name, re.I)]
check("F4 no 00-access path or handover in the copy; no key, manifest or plant file in the reviewers' folder",
      bool(HAVE) and not any("00-access" in p or "HANDOVER" in p for p in HAVE) and not inf, inf)
wb = [p for p in EXP if (LANE / p).read_bytes() != blob[p]]
check("F5 the working book equals the freeze commit for every expected file", not wb, wb[:5])
m = {}
if MAN.exists():
    for line in MAN.read_text(encoding="utf-8").splitlines():
        h, _, p = line.partition("  "); m[p] = h
ok6 = bool(HAVE) and sorted(m) == HAVE and all(hashlib.sha256((COPY / p).read_bytes()).hexdigest() == m[p] for p in HAVE)
check("F6 the manifest lists every copy file once with its sha256, matching the copy", ok6, f"{len(m)} rows, {len(HAVE)} files")
print(f"\n{len(fails)} failing" if fails else "\nall passed")
sys.exit(1 if fails else 0)
