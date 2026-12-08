"""Check of TRIAL-8196-REPORT.md against package b382eb27a §9 item 4 and §6 (structure only; not the judgement)."""
import pathlib,re,sys,subprocess
P=pathlib.Path('03-methodology/TRIAL-8196-REPORT.md')
fails=[]
def ok(c,m):
    if not c: fails.append(m)
t=P.read_text(encoding='utf-8') if P.exists() else ''
ok(t!='','R0 report exists')
for i in range(1,10): ok(re.search(rf'\|\s*AC{i}\s*\|',t),f'R1 AC{i} row')
for h in ['Raw counts','initial','final','Comparison with §8.196','Access audit','Effort','Limits','Unresolved','Deviations','[V]','[I]','[R]']:
    ok(h in t,f'R2 contains {h!r}')
for c in ['information gained','information lost','clarified','misclassified','omitted idea','alternative newly recognised','verification finding','not resolvable from the sources']:
    ok(c in t.lower(),f'R3 category {c!r} (case-insensitive)')
for sha in ['0788f3bc9','dc3360b0d','4ab095ee2','63997aa88']: ok(sha in t,f'R4 cites {sha}')
ok('The Principal decides' in t,'R5 decision left to the Principal')
ok(not re.search(r'trial (is|was) (successful|a success)|(?<!whether )the trial passed\b',t,re.I),'R6 no declaration of success')
live=subprocess.run(['git','diff','--quiet','HEAD','--','06-theory/manuscript/chapter_08/'],cwd='.').returncode
ok(live==0,'R7 live book unchanged')
for f in fails: print('FAIL',f)
print('all checks pass' if not fails else f'{len(fails)} failing'); sys.exit(1 if fails else 0)
