#!/usr/bin/env python3
"""Independent check of the frozen copy for the consolidation S0724-S0754 (a planted-gap test consolidation; protocol decided
2026-12-05T08:11:34Z, 00-access/ACCESS-RECORD.md; Rulebook v1.7 §12 item 1: "only the planted lines differ, one line each; no signal
added"). Written before the copy (RED first), in the form of S0651-S0684's. The key and the manifest are read from outside the
repository: argv[1] = the sealed key, argv[2] = the sealed copy manifest. Freeze point: the briefs' commit adf6db10f.
F1 expected set derived from the freeze commit, non-trivial
F2 the copy holds exactly the expected files
F3 exactly four files differ from the freeze commit
F4 one line each; line counts unchanged
F5 every difference matches a key entry (file and line)
F6 no signal word added at any plant site
F7 no 00-access path and no handover in the copy; no key or manifest in the reviewers' folder
F8 the working book equals the freeze commit for every expected file
F9 the sealed manifest lists every copy file once with its sha256, matching the copy
Usage: python3 -I 00-access/consolidations/S0724-S0754/check_frozen_copy.py <key> <manifest>"""
import hashlib, pathlib, re, subprocess, sys
HERE = pathlib.Path(__file__).resolve().parent; LANE = HERE.parents[2]
BASE = "adf6db10f"
FOLD = LANE / "06-theory/manuscript/review/CONSOLIDATION-S0724-S0754"; COPY = FOLD / "BOOK-UNDER-REVIEW"
KEY = pathlib.Path(sys.argv[1]) if len(sys.argv) > 1 else None
MAN = pathlib.Path(sys.argv[2]) if len(sys.argv) > 2 else None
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
check("F1 the expected set is derived from the freeze commit and is non-trivial", len(EXP) > 330, len(EXP))
check("F2 the copy holds exactly the expected files", bool(HAVE) and HAVE == EXP, f"missing {len(set(EXP)-set(HAVE))}, extra {len(set(HAVE)-set(EXP))}")
blob = {p: git("show", f"{BASE}:{pre}{p}") for p in EXP}
diff = [p for p in EXP if (COPY / p).exists() and (COPY / p).read_bytes() != blob[p]]
check("F3 exactly four files differ from the freeze commit", len(diff) == 4, diff)
one, lens, pairs = True, True, []
for p in diff:
    a, b = blob[p].decode().split("\n"), (COPY / p).read_text(encoding="utf-8").split("\n")
    lens &= len(a) == len(b)
    d = [i for i in range(min(len(a), len(b))) if a[i] != b[i]]
    one &= len(d) == 1
    if d: pairs.append((p, d[0] + 1, a[d[0]], b[d[0]]))
check("F4 one line each; line counts unchanged", one and lens and len(pairs) == 4)
k = KEY.read_text(encoding="utf-8") if KEY and KEY.exists() else ""
check("F5 every difference matches a key entry (file and line)", len(pairs) == 4 and all(f"`{p}` L{n}:" in k for p, n, _, _ in pairs))
words = re.compile(r"\b(plant\w*|planted|answer key|seeded)\b", re.I)
added = [(p, n) for p, n, a, b in pairs if len(words.findall(b)) > len(words.findall(a))]
check("F6 no signal word added at any plant site", bool(pairs) and not added, added)
inf = [f.name for f in FOLD.iterdir() if f.is_file() and re.search(r"KEY|MANIFEST|PLANT", f.name, re.I)]
check("F7 no 00-access path or handover in the copy; no key or manifest in the reviewers' folder", bool(HAVE) and not any("00-access" in p or "HANDOVER" in p for p in HAVE) and not inf, inf)
wb = [p for p in EXP if (LANE / p).read_bytes() != blob[p]]
check("F8 the working book equals the freeze commit for every expected file", not wb, wb[:5])
m = {}
if MAN and MAN.exists():
    for line in MAN.read_text(encoding="utf-8").splitlines():
        h, _, p = line.partition("  "); m[p] = h
ok9 = bool(HAVE) and sorted(m) == HAVE and all(hashlib.sha256((COPY / p).read_bytes()).hexdigest() == m[p] for p in HAVE)
check("F9 the sealed manifest lists every copy file once with its sha256, matching the copy", ok9, f"{len(m)} rows, {len(HAVE)} files")
print(f"\n{len(fails)} failing" if fails else "\nall passed")
sys.exit(1 if fails else 0)
