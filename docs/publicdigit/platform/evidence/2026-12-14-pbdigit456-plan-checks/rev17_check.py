# PBDIGIT-456 plan Rev 1.7 check (PDGE's two gaps, 2026-12-14)
import sys
b=open('__REPO__/docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md',encoding='utf-8').read()
L=b.split('\n'); f=[]
def need(c,m):
    if not c: f.append(m)
need('**Rev 1.7**' in L[2],'status not Rev 1.7')
# (a) check-set disposition
need('## 15 ·' in b,'§15 plan checks missing')
s15=b[b.index('## 15 ·'):b.index('## 16 ·')] if '## 16 ·' in b else ''
need('R12-14' in s15 and 'D-627 (2)' in s15 and 'expected failure' in s15,'R12-14 disposition (cause, expected failure) missing')
need('step 0' in s15 and '7823b93ac' in s15,'replacement assertion not named')
need('run-plan-checks' in s15 and 'unexpected' in s15,'runner with pinned expected failures missing')
need('SHA-256' in s15 or 'sha256' in s15,'check scripts not pinned by hash')
# (b) concurrency
need('## 16 ·' in b,'§16 concurrency missing')
s16=b[b.index('## 16 ·'):] if '## 16 ·' in b else ''
need('FILE_APPEND' in s16 and 'LOCK_EX' in s16,'observer write model not stated')
need('7,200' in s16 and 'btrfs' in s16 and 'one `write()`' in s16,'measurement not stated')
need('network' in s16 and 'Windows' in s16,'limits of the measurement not stated')
need('commit hold' in s16 and 'stop' in s16,'move-window protection missing')
need('index' in s16 and 'staged' in s16,'shared-index hazard not stated')
need('T13' in b and 'PF-8' in b,'fixture/fault for the move window missing')
need('stage explicit paths' in b and 'No hook or `.gitignore` change' in b,'interim rule / no-change statement lost')
print('\n'.join(f) or 'ALL GREEN'); print(len(f),'failing'); sys.exit(1 if f else 0)
