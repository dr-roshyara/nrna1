#!/usr/bin/env python3
"""Check of the ALTERNATIVE frozen copy (option B, base 6a8a08ff6: after §8.195 was settled in window C201, before §8.196 was drafted; instruction 2026-12-08T21:46:43Z) for the §8.196 trial (Stage A decisions 2026-12-08T21:38:28Z, condition 3.2). Written before the
copy (RED first), in the form of the consolidations' check_frozen_copy.py. Base: 20f32a948, the settlement of S0685-S0723, the last
commit before the S0724-S0754 span began (window C201's first draft, 4f1dfeff6, follows it). The copy is not the working book: it is
the book as it stood at the base. The manifest is COPY-MANIFEST.sha256 in this folder (00-access, which no trial session opens).
F1 expected set derived from the base, non-trivial (06-theory outside review/, plus the four search tools)
F2 the copy holds exactly the expected files
F3 no file of the copy differs from the base
F4 no reference to the trial material: no S0731, S0733, S0734, S0735, S0736 or §8.196 anywhere in the copy
F5 the eleven live-book files that cite the trial material: those that exist in the copy carry no reference (F4); §8.196-§8.201 and
   §8.204 are absent
F6 the manifest lists every copy file once with its sha256, matching the copy
Usage: python3 -I 00-access/trials/TRIAL-8196/check_frozen_copy.py"""
import hashlib, pathlib, re, subprocess, sys
HERE = pathlib.Path(__file__).resolve().parent; LANE = HERE.parents[2]
BASE = "6a8a08ff6"; COPY = LANE / "06-theory/manuscript/review/TRIAL-8196/BOOK-FROZEN-B"; MAN = HERE / "COPY-MANIFEST-B.sha256"
TOOLS = ["tmp/tools/book_search.py", "tmp/tools/book_synonyms.tsv", "tmp/tools/qualifier_check.py", "tmp/tools/term_concordance.py"]
LIVE11 = ["06-theory/THEORY-MAP.md", "06-theory/manuscript/chapter_08/08.00-index.md", "06-theory/manuscript/chapter_08/TODO.md",
          "06-theory/manuscript/SUMMARIES/08.SUMMARY.md", "06-theory/manuscript/chapter_08/08.99-change-log.md"]
ABSENT = ["08.196-", "08.197-", "08.198-", "08.199-", "08.200-", "08.201-", "08.204-"]
REF = re.compile(rb"S073[13456](?!\d)|\xc2\xa78\.196(?!\d)")
fails = []
def check(n, ok, why=""):
    print(("PASS " if ok else "FAIL ") + n + ("" if ok else f" ({why})"))
    if not ok: fails.append(n)
def git(*a): return subprocess.run(["git", *a], cwd=LANE, capture_output=True, check=True).stdout
pre = git("rev-parse", "--show-prefix").decode().strip()
tree = [p[len(pre):] for p in git("ls-tree", "-r", "--full-name", "--name-only", BASE, "06-theory", "tmp/tools").decode().splitlines()]
want = sorted(p for p in tree if (p.startswith("06-theory/") and "/review/" not in p) or p in TOOLS)
check("F1", len(want) > 300 and all(t in want for t in TOOLS), f"{len(want)} files")
have = sorted(str(p.relative_to(COPY)) for p in COPY.rglob("*") if p.is_file()) if COPY.is_dir() else []
check("F2", have == want, f"missing {len(set(want) - set(have))}, extra {len(set(have) - set(want))}")
diff = [p for p in want if p in have and (COPY / p).read_bytes() != git("show", f"{BASE}:{pre}{p}")]
check("F3", not diff, f"{len(diff)} differ, e.g. {diff[:3]}")
refs = [p for p in have if REF.search((COPY / p).read_bytes())]
check("F4", have and not refs, f"{refs[:5]}" if refs else "no copy")
absent = [a for a in ABSENT if any(a in p for p in have)]
check("F5", have and not absent and all(l in have for l in LIVE11), f"present: {absent}")
man = {}
if MAN.is_file():
    for l in MAN.read_text(encoding="utf-8").splitlines():
        h, p = l.split("  ", 1); man[p] = h
ok6 = bool(have) and sorted(man) == have and all(hashlib.sha256((COPY / p).read_bytes()).hexdigest() == man[p] for p in have)
check("F6", ok6, "manifest missing or differs")
print("\nall checks pass" if not fails else f"\n{len(fails)} failing"); sys.exit(1 if fails else 0)
