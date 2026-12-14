#!/usr/bin/env python3
"""Run the PBDIGIT-455/456 plan checks against pinned expected failures (PBDIGIT-456 plan §15).

usage: python3 -I run-plan-checks.py <repository root>
Each check is run from a temporary copy with __REPO__ replaced by the root. A check passes the run only if its
failing assertions equal, exactly and by name, its list in expected-failures.json: a NEW failure fails the run, and
so does an expected failure that no longer occurs (unexpected pass), so a known failure can never hide a new one.
"""
import json, os, subprocess, sys, tempfile

here = os.path.dirname(os.path.abspath(__file__))
root = os.path.abspath(sys.argv[1])
expected = json.load(open(os.path.join(here, 'expected-failures.json')))
ok = True
for name, want in expected.items():
    src = open(os.path.join(here, name)).read().replace('__REPO__', root)
    with tempfile.NamedTemporaryFile('w', suffix='.py', delete=False) as t:
        t.write(src)
    out = subprocess.run([sys.executable, '-I', t.name], capture_output=True, text=True).stdout.splitlines()
    os.unlink(t.name)
    got = [l for l in out if l and l != 'ALL GREEN' and not l.endswith(' failing')]
    new = sorted(set(got) - set(want)); gone = sorted(set(want) - set(got))
    status = 'OK' if not new and not gone else 'FAIL'
    ok &= status == 'OK'
    print(f"{status} {name}: failing {len(got)}, expected {len(want)}")
    for x in new: print(f"   NEW failure: {x}")
    for x in gone: print(f"   unexpected pass (expected failure gone): {x}")
sys.exit(0 if ok else 1)
