#!/usr/bin/env python3
"""Run the PBDIGIT-455/456 plan checks against pinned expected failures (PBDIGIT-456 plan §15, Rev 1.8 R13-05).

usage: python3 -I run-plan-checks.py <repository root>
1. SHA256SUMS in this folder is verified first; any listed file missing or changed fails the run before a check runs.
2. Each check is run from a temporary copy with __REPO__ replaced by the root. Its result is valid only if:
   it exits 0 or 1; it writes nothing to stderr; its last stdout line is 'N failing' and N equals the failure lines
   it printed; exit 0 exactly when N is 0. Anything else (a crash, a missing or wrong count) fails the run.
3. A valid result passes only if its failing assertions equal, exactly and by name, its list in expected-failures.json:
   a NEW failure fails the run, and so does an expected failure that no longer occurs (unexpected pass).
"""
import hashlib, json, os, re, subprocess, sys, tempfile

here = os.path.dirname(os.path.abspath(__file__))
root = os.path.abspath(sys.argv[1])
ok = True

sums = os.path.join(here, 'SHA256SUMS')
if not os.path.isfile(sums):
    print('FAIL SHA256SUMS missing'); sys.exit(1)
for line in open(sums):
    if not line.strip():
        continue
    digest, name = line.rstrip('\n').split('  ', 1)
    p = os.path.join(here, name)
    if not os.path.isfile(p) or hashlib.sha256(open(p, 'rb').read()).hexdigest() != digest:
        print(f'FAIL SHA256SUMS: {name} missing or changed'); ok = False
if not ok:
    sys.exit(1)

expected = json.load(open(os.path.join(here, 'expected-failures.json')))
for name, want in expected.items():
    src = open(os.path.join(here, name)).read().replace('__REPO__', root)
    with tempfile.NamedTemporaryFile('w', suffix='.py', delete=False) as t:
        t.write(src)
    r = subprocess.run([sys.executable, '-I', t.name], capture_output=True, text=True)
    os.unlink(t.name)
    out = [l for l in r.stdout.splitlines() if l]
    problems = []
    if r.returncode not in (0, 1):
        problems.append(f'exit code {r.returncode}')
    if r.stderr:
        problems.append('stderr: ' + r.stderr.strip().splitlines()[-1][:120])
    m = re.fullmatch(r'(\d+) failing', out[-1]) if out else None
    got = [l for l in out[:-1] if l != 'ALL GREEN'] if m else []
    if not m:
        problems.append("no closing 'N failing' line")
    elif int(m.group(1)) != len(got):
        problems.append(f'count {m.group(1)} but {len(got)} failure lines')
    elif (r.returncode == 0) != (len(got) == 0):
        problems.append(f'exit {r.returncode} with {len(got)} failures')
    if problems:
        ok = False
        print(f'FAIL {name}: invalid result: ' + '; '.join(problems))
        continue
    new = sorted(set(got) - set(want)); gone = sorted(set(want) - set(got))
    status = 'OK' if not new and not gone else 'FAIL'
    ok &= status == 'OK'
    print(f'{status} {name}: failing {len(got)}, expected {len(want)}')
    for x in new: print(f'   NEW failure: {x}')
    for x in gone: print(f'   unexpected pass (expected failure gone): {x}')
sys.exit(0 if ok else 1)
