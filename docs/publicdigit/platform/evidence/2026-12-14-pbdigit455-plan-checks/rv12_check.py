import re,sys
R='__REPO__/docs/plans/'
a=open(R+'20261214-0926-pbdigit455-automatic-delivery-records-plan.md',encoding='utf-8').read()
b=open(R+'20261214-0954-pbdigit456-post-commit-tracked-write-plan.md',encoding='utf-8').read()
fails=[]
def need(c,m):
    if not c: fails.append(m)
def sec(s,start,end):
    i=s.index(start); return s[i:s.index(end,i)]
# R12-01
fx=sec(a,'- **Closure fixtures (N-01)','- **')  if False else a[a.index('- **Closure fixtures (N-01'):a.index('## 7 · Derivation')]
need(re.search(r'\(f\).*?T-6.*?start record.*?IN PROGRESS \(plan\).*?T-7.*?plan accepted',fx,re.S),'R12-01 (f) lacks T-6 plan start record before T-7')
need('recorded effects and start records' in fx and 'recorded effects only' not in fx,'R12-01 wording')
r11d=[l for l in a.split('\n') if l.startswith('| 11d |')][0]
need('T-6' in r11d,'R12-01 row 11d lacks T-6')
need('AUTHORISED (plan) → IN PROGRESS (plan accepted)' in a and 'refused' in r11d,'R12-01 negative (no illegal shortcut) case missing')
# R12-04
g=[l for l in a.split('\n') if l.startswith('- **`Guide:`')][0]
need('Proposed tightening' not in a,'R12-04 conditional wording remains')
need('cat-file -t' in g and 'blob' in g and 'tree' in g,'R12-04 blob check missing')
r11i=[l for l in a.split('\n') if l.startswith('| 11i |')][0]
need('if PDGE adopts' not in r11i and 'directory' in r11i and 'tree' in r11i,'R12-04 row 11i directory case conditional')
ac30=[l for l in a.split('\n') if l.startswith('- **AC-30**')][0]
need('blob' in ac30 and 'directory' in ac30,'R12-04 AC-30')
# R12-08 (S2 part) / R12-10
for t in ['Revision 6** (','Rev 6 (PDGE, in progress','issues protocol Rev 6','PBDIGIT-456 (Rev 1.3)','Protocol Rev 5 (PDGE) mirrors this in T-10']:
    need(t not in a,'R12-10/08 stale in 455: '+t)
need('490e3c0e4' in a,'455 does not cite protocol Rev 9')
# R12-09
t11=[l for l in a.split('\n') if 'T-11p' in l and 'start state' in l]
need(t11,'R12-09 T-11p start state not stated')
# 456
need('rm --cached' not in b.replace('not `git rm --cached`',''),'R12-11 git rm --cached remains in 456')
for t in ['single re-commission','re-commission of RV-20261214-07','Rev 6** in progress']:
    need(t not in b,'R12-10 stale in 456: '+t)
need('490e3c0e4' in b,'456 does not cite protocol Rev 9')
s0=[l for l in b.split('\n') if l.startswith('| 0 |')][0]
need('register row' in s0 and 'SHA-256' in s0,'R12-14 confirmation record not stated')
print('\n'.join(fails) or 'ALL GREEN'); print(len(fails),'failing'); sys.exit(1 if fails else 0)
