# PBDIGIT-456 plan Rev 1.8 check (RV-20261214-13: R13-03, R13-04 per D-632 (4), R13-05, R13-07, R13-09; Q6 base commit)
import sys
b = open('__REPO__/docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md', encoding='utf-8').read()
L = b.split('\n'); f = []
def need(c, m):
    if not c: f.append(m)
def sec(h, nxt):
    return b[b.index(h):b.index(nxt)] if h in b and nxt in b else ''
need('**Rev 1.8**' in L[2], 'status not Rev 1.8')
s3 = sec('## 3 ·', '## 4 ·')
# R13-04 (D-632 (4)): mechanical guard
need('.git/info/exclude' in s3 and s3.find('.git/info/exclude') < s3.find('**Record, then copy'), 'R13-04 (c): ignore not before the copy')
need('GIT_INDEX_FILE' in s3 and 'commit-tree' in s3, 'R13-04 (a)/(b): C2 not built from a private index')
need('update-ref' in s3 and 'compare-and-swap' in s3, 'R13-04: no compare-and-swap publication of C2')
need('**Recovery' in s3 and 'never rewritten' in s3, 'R13-04: no recovery for a post-commit mismatch')
need('pre-commit' in s3 and 'advisory' in s3, 'plumbing commit skipping the advisory pre-commit hook not disclosed')
# R13-03: restart keeps every new-path line
need('append-only' in s3 and 'never truncated' in s3, 'R13-03: restart may overwrite the new path')
need('untracked and absent' in s3 and 'R12-11' in s3 and 'intent' in s3, 'R12-11 intent (old path untracked and absent) not kept after the mechanism change')
need('discard the new-path copy' not in s3, 'R13-03: the lossy restart instruction is still in §3')
s5 = sec('## 5 ·', '## 6 ·')
need('T13' in s5 and '(iv)' in s5 and '(i) and (ii) combined' in s5, 'R13-03: no combined T13 (i)+(ii) fixture')
need('PF-9' in s5 and 'PF-10' in s5 and 'PF-11' in s5, 'R13-03/R13-04: planted faults PF-9..PF-11 missing')
# R13-05
s15 = sec('## 15 ·', '## 16 ·')
need('runner_selftest.py' in s15 and 'stderr' in s15 and 'SHA256SUMS' in s15 and "'N failing'" in s15, 'R13-05: runner hardening not stated')
need('rev18_check.py' in s15, 'rev18 check not in the set')
# R13-07: S3 staleness
f9 = [l for l in L if l.startswith('| F-9 |')]
need(f9 and '2,806' not in f9[0] and 'D-618 (4)' not in f9[0] and '2,870' in f9[0], 'R13-07: F-9 still stale (2,806 lines / sample before commit-once)')
g = [l for l in L if 'developer guide (D-621)' in l and l.startswith('| **the slice')]
need(g and 'D-627 (2)' in g[0] and 'is a blob' in g[0], "R13-07: §4 guide row still cites D-618 (4) / 'exists'")
need('PDGE records Rev 1.6' not in b, "R13-07: §8 item 1 still 'PDGE records Rev 1.6'")
tr = sec('**Traceability:**', '## 9 ·')
need('Rev 11' in tr and '7eb506faf' in tr and 'D-632' in tr and 'D-633' in tr, 'R13-07: traceability lacks protocol Rev 11 / D-632 / D-633')
# R13-09 and Q6
need('2026-12-14-pbdigit456-plan-evidence' in b and 'f4-f5-accounting' in b and 'git-rm-refusal' in b and 'append-measure' in b, 'R13-09: evidence not filed / not cited')
f4 = [l for l in L if l.startswith('| F-4 |')]
need(f4 and 'post-merge' in f4[0], 'R13-09: F-4 count not explained')
f5 = [l for l in L if l.startswith('| F-5 |')]
need(f5 and 'own copy' in f5[0], 'R13-09: F-5 not explained')
need('macOS' in b, 'R13-09: macOS not mentioned in the limits')
base = [l for l in L if l.startswith('- **Base commit:**')]
need(base and 'abb5abd64' in base[0], 'Q6: base commit not updated')
need('D-633' in b and '455-1' in b, 'D-633 (critical path) not cited')
need('stage explicit paths' in b and 'No hook or `.gitignore` change' in b, 'interim rule / no-change statement lost')
print('\n'.join(f) or 'ALL GREEN'); print(len(f), 'failing'); sys.exit(1 if f else 0)
