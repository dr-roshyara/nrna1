"""Checks window_checks.py's argument handling (V17-16; the Principal's decision 2026-12-04T08:02:21Z, tests first).
The tool must refuse a --sources value not of the form S0000,S0000,..., a missing or empty --sources, and stray extra
arguments, before it runs any control or writes anything; and it must accept the correct forms, naming every source in
the report's header. The controls themselves are not tested here (their logic is unchanged by the fix).
Fixture: the settled §8.193 (C199, S0719 + S0720). All output goes to the scratch dir.
Run: python3 -I tmp/tools/test_window_checks.py <scratch dir>"""
import pathlib, shutil, subprocess, sys

W = pathlib.Path(__file__).resolve().parents[2]
TOOL = W / 'tmp/tools/window_checks.py'
SCR = pathlib.Path(sys.argv[1])
fails = []


def run(name, args):
    d = SCR / name
    shutil.rmtree(d, ignore_errors=True)
    d.mkdir(parents=True)
    out = d / 'CHECK-REPORT.md'
    p = subprocess.run([sys.executable, '-I', str(TOOL), '--section', '08.193', '--out', str(out)] + args,
                       cwd=W, capture_output=True, text=True, timeout=1800)
    return p, out, d / 'STAGE-EVENTS.tsv'


# Refusals: non-zero exit, a message naming the problem, and no side effect (no report, no STAGE-EVENTS line).
REFUSE = {
    'R1 space in one argument': ['--sources', 'S0719 S0720'],
    'R2 unquoted second source (stray argument)': ['--sources', 'S0719', 'S0720'],
    'R3 --sources missing': [],
    'R4 --sources empty': ['--sources', ''],
    'R5 empty item': ['--sources', 'S0719,,S0720'],
    'R6 trailing comma': ['--sources', 'S0719,'],
    'R7 lower case': ['--sources', 's0719,S0720'],
    'R8 three digits': ['--sources', 'S719,S0720'],
    'R9 --sources given no value': ['--sources'],
    'R10 misspelt option (stray)': ['--source', 'S0719,S0720'],
    'R11 semicolon separator': ['--sources', 'S0719;S0720'],
}
for name, args in REFUSE.items():
    p, out, ev = run(name.split()[0], args)
    msg = p.stdout + p.stderr
    if p.returncode == 0:
        fails.append(f'{name}: accepted (exit 0)')
    elif 'Traceback' in msg:
        fails.append(f'{name}: crashed instead of refusing: {msg.strip().splitlines()[-1]}')
    elif 'window_checks' not in msg or ('--sources' not in msg and 'argument' not in msg):
        fails.append(f'{name}: refused without naming the problem: {msg.strip()[:160]!r}')
    if out.exists() or ev.exists():
        fails.append(f'{name}: wrote a report or a STAGE-EVENTS line before refusing')

# Acceptance: exit 0, the header names every source, one STAGE-EVENTS line.
ACCEPT = {'A1 two sources': (['--sources', 'S0719,S0720'], 'Window sources: S0719, S0720.'),
          'A2 one source': (['--sources', 'S0719'], 'Window sources: S0719.')}
for name, (args, header) in ACCEPT.items():
    p, out, ev = run(name.split()[0], args)
    if p.returncode != 0:
        fails.append(f'{name}: refused (exit {p.returncode}): {(p.stdout + p.stderr).strip()[:160]!r}')
        continue
    if not out.exists() or header not in out.read_text(encoding='utf-8'):
        fails.append(f'{name}: header does not read {header!r}')
    if not ev.exists() or len(ev.read_text().splitlines()) != 2:
        fails.append(f'{name}: STAGE-EVENTS not one header and one line')

n = len(REFUSE) + len(ACCEPT)
for f in fails:
    print('FAIL', f)
print(f'\n{n - len({f.split(":")[0] for f in fails})} of {n} cases pass' if fails else f'\nall {n} cases pass')
sys.exit(1 if fails else 0)
