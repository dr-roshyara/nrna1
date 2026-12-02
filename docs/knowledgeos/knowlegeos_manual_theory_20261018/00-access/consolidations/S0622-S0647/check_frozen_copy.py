#!/usr/bin/env python3
"""Check of the frozen copy for consolidation S0622-S0647 (a consolidation without a planted-gap test: the copy
equals the working book at the freeze commit; Rulebook v1.5 §12; the prompt's item 2). Written before the copy
(RED first). Exit 0 = all pass."""
import hashlib, pathlib, subprocess, sys

HERE = pathlib.Path(__file__).resolve().parent
LANE = HERE.parents[2]
BASE = '4293ca241'                       # the Professor's preparation commit, the freeze point
COPY = LANE / '06-theory/manuscript/review/CONSOLIDATION-S0622-S0647/BOOK-UNDER-REVIEW'
TOOLS = ['tmp/tools/book_search.py', 'tmp/tools/book_synonyms.tsv', 'tmp/tools/qualifier_check.py',
         'tmp/tools/term_concordance.py']
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)

def git(*a): return subprocess.run(['git', *a], cwd=LANE, capture_output=True, check=True).stdout
pre = git('rev-parse', '--show-prefix').decode().strip()          # the lane's path inside the repository
tree = [p[len(pre):] for p in git('ls-tree', '-r', '--full-name', '--name-only', BASE, '06-theory', 'tmp/tools').decode().splitlines()]

def wanted(p):
    parts = p.split('/')
    if p in TOOLS: return True
    if parts[0] != '06-theory': return False
    if len(parts) == 2: return not parts[1].startswith('HANDOVER-')                  # 06-theory top files
    if parts[1] != 'manuscript': return False
    if len(parts) == 3: return True                                                 # manuscript top files
    if parts[2] == 'SUMMARIES': return True
    return parts[2].startswith('chapter_') and 'review' not in parts[3:-1] and len(parts) == 4   # chapter files only
EXP = sorted(p for p in tree if wanted(p))
HAVE = sorted(str(f.relative_to(COPY)) for f in COPY.rglob('*') if f.is_file()) if COPY.exists() else []

check('F1 the expected set is derived from the freeze commit and is non-trivial', len(EXP) > 300, len(EXP))
check('F2 the copy holds exactly the expected files (none missing, none extra)', bool(HAVE) and HAVE == EXP,
      f'missing {len(set(EXP) - set(HAVE))}, extra {len(set(HAVE) - set(EXP))}')
bad = [p for p in EXP if (COPY / p).exists() and (COPY / p).read_bytes() != git('show', f'{BASE}:{pre}{p}')]
check('F3 every file byte-identical to the freeze commit (verified file by file)', bool(HAVE) and HAVE == EXP and not bad, bad[:5])
check('F4 no 00-access path and no handover in the copy', not any('00-access' in p or 'HANDOVER' in p for p in HAVE))
REC = HERE / 'FROZEN-COPY-RECORD.md'
r = REC.read_text(encoding='utf-8') if REC.exists() else ''
man = hashlib.sha256('\n'.join(f'{hashlib.sha256((COPY / p).read_bytes()).hexdigest()}  {p}' for p in HAVE).encode()).hexdigest() if HAVE else ''
check('F5 record names the freeze commit, the file count and the manifest sha256', BASE in r and str(len(EXP)) in r and man and man in r)
print(f'\n{len(fails)} failing' if fails else '\nall passed')
sys.exit(1 if fails else 0)
