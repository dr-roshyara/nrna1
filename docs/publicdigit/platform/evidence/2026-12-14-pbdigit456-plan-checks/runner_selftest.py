#!/usr/bin/env python3
"""Self-test of run-plan-checks.py (PBDIGIT-456 plan Rev 1.8, R13-05).

usage: python3 -I runner_selftest.py
Each case copies the runner into a temporary folder with one planted check, its expected-failures.json and a
SHA256SUMS, runs it, and asserts the runner's verdict. A case prints 'PASS <name>' or 'FAIL <name>: <why>'.
"""
import hashlib, json, os, subprocess, sys, tempfile, shutil

here = os.path.dirname(os.path.abspath(__file__))
runner = os.path.join(here, 'run-plan-checks.py')

GOOD = "print('a known failure'); print('1 failing'); import sys; sys.exit(1)\n"
CASES = [
    # name, check source, expected list, tamper sums?, runner must exit 0?
    ('good: pinned failure matches', GOOD, ['a known failure'], False, True),
    ('good: clean check', "print('ALL GREEN'); print('0 failing')\n", [], False, True),
    ('crash with no stdout', "raise SystemExit(open('/nonexistent/x').read())\n", [], False, False),
    ('crash after partial output', "print('a known failure')\nraise RuntimeError('boom')\n", ['a known failure'], False, False),
    ('missing N failing line', "print('a known failure')\nimport sys; sys.exit(1)\n", ['a known failure'], False, False),
    ('N failing count mismatch', "print('a known failure'); print('2 failing'); import sys; sys.exit(1)\n", ['a known failure'], False, False),
    ('exit code 2', "print('ALL GREEN'); print('0 failing'); import sys; sys.exit(2)\n", [], False, False),
    ('stderr output', "import sys; print('ALL GREEN'); print('0 failing'); sys.stderr.write('warning\\n')\n", [], False, False),
    ('exit 0 with failures listed', "print('a known failure'); print('1 failing')\n", ['a known failure'], False, False),
    ('SHA256SUMS mismatch', GOOD, ['a known failure'], True, False),
]

def sha(p):
    return hashlib.sha256(open(p, 'rb').read()).hexdigest()

bad = 0
for name, src, want, tamper, must_pass in CASES:
    d = tempfile.mkdtemp()
    try:
        shutil.copy(runner, os.path.join(d, 'run-plan-checks.py'))
        open(os.path.join(d, 'c_check.py'), 'w').write(src)
        json.dump({'c_check.py': want}, open(os.path.join(d, 'expected-failures.json'), 'w'))
        files = ['c_check.py', 'expected-failures.json', 'run-plan-checks.py']
        with open(os.path.join(d, 'SHA256SUMS'), 'w') as s:
            for f in files:
                s.write(f"{sha(os.path.join(d, f))}  {f}\n")
        if tamper:
            open(os.path.join(d, 'c_check.py'), 'a').write('# edited after sealing\n')
        r = subprocess.run([sys.executable, '-I', os.path.join(d, 'run-plan-checks.py'), d], capture_output=True, text=True)
        passed = r.returncode == 0
        if passed == must_pass:
            print(f"PASS {name}")
        else:
            bad += 1
            print(f"FAIL {name}: runner exit {r.returncode}, expected {'0' if must_pass else 'non-zero'}")
    finally:
        shutil.rmtree(d)
print(f"{bad} failing")
sys.exit(1 if bad else 0)
