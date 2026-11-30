"""Checks window_briefs.py against a settled window (C156): every window-specific value is derived from that
window, none carried over from another. Run: python3 -I tmp/tools/test_window_briefs.py <scratch dir>"""
import pathlib, subprocess, sys

W = pathlib.Path(__file__).resolve().parents[2]
out = pathlib.Path(sys.argv[1]) / 'test-window-briefs-C156'
r = subprocess.run([sys.executable, '-I', str(W / 'tmp/tools/window_briefs.py'), '--window', 'C156',
                    '--sources', 'S0568,S0569,S0570', '--section', '08.150', '--out-dir', str(out),
                    '--date', '2026-11-30'], capture_output=True, text=True)
assert r.returncode == 0, r.stderr
saved = W / '06-theory/manuscript/review/C156-S0568-S0570'
s1 = (out / 'BRIEF-W-STEP1.md').read_text()
assert s1 == (saved / 'BRIEF-W-STEP1.md').read_text(), 'step 1 differs from the saved C156 brief'
s2 = (out / 'BRIEF-W-STEP2.md').read_text()
for want in ['C156 REVIEW REPORT', '(C1–C2; §8.150.3 by source)', 'C152–C155', 'C156-S0568-S0570/COPY-LIST-STEP2.txt',
             'c156-w-*.txt', 'S0568, S0569 and S0570', 'settlement of C155 (§8.149', '5. C2:']:
    assert want in s2, f'step 2 lacks {want!r}'
for stale in ['C155 REVIEW', 'c155-w', '§8.149.3', 'C1–C3', '§08.']:
    assert stale not in s2, f'step 2 carries {stale!r}'
cl = (out / 'COPY-LIST-STEP2.txt').read_text().splitlines()
assert not any('/review/' in l for l in cl), 'copy list holds a review folder file'
assert not any('/tmp/tools/' in l and '-run-' in l for l in cl), 'copy list holds a tool run output'
print('test_window_briefs: all checks passed')
