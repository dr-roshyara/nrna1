import sys
b=open('__REPO__/docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md',encoding='utf-8').read()
L=b.split('\n'); f=[]
def need(c,m):
    if not c: f.append(m)
def row(p): r=[l for l in L if l.startswith(p)]; return r[0] if r else ''
need('**Rev 1.6**' in L[2] and 'D-627 (2)' in L[2],'status not Rev 1.6 / D-627 (2)')
s3=b[b.index('## 3 ·'):b.index('## 4 ·')]
need('7823b93ac' in row('| 0 |') and 'D-627 (2)' in row('| 0 |'),'step 0 not recorded as done by 7823b93ac')
need('Commit-once (C1)**, staging' not in s3,'commit-once still a future step')
need('2,870' in s3 and 'machine check' in s3,'machine check of committed content missing')
need('git rm -f' in s3 and 'byte' in s3 and 'local modifications' in s3,'git rm -f after byte check (with reason) missing')
need('every commit' in s3 and '7 lines' in b,'interim: every commit modifies tracked log not stated')
need('2,870' in row('| F-4 |') and '7' in row('| F-4 |'),'F-4 not updated')
need('only the main tree' in row('| F-5 |').lower() and '7823b93ac' in row('| F-5 |'),'F-5 not updated')
need('7823b93ac' in row('| **T10'),'T10 not against 7823b93ac')
need('appended' in row('| **T11'),'T11 start state not updated')
need('git rm -f' in row('| **PF-7') and 'before' in row('| **PF-7'),'PF-7 not redefined')
s8=b[b.index('## 8 ·'):b.index('## 9 ·')]
need('commit-once of the old path' not in s8 and 'git rm -f' in s8,'BA wording stale')
need('No hook' in b and 'until' in b[b.index('## 14'):] if '## 14' in b else False,'no-change-until-authorised statement / §15 missing')
print('\n'.join(f) or 'ALL GREEN'); print(len(f),'failing'); sys.exit(1 if f else 0)
