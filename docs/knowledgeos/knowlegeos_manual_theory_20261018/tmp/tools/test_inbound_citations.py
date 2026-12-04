#!/usr/bin/env python3
"""Tests for inbound_citations.py refusing input it cannot read (the Principal's decision 2026-12-04T06:17:30Z), written before
the fix. A fixture book in a scratch directory; the real book is not read.
1 a claim "§8.192 C1" cited elsewhere: exit 0, one claim-level line
2 the range "§8.192 C1–C4" (C198's case): non-zero exit, the target named on stderr, nothing on stdout
3 an unrecognised target ("foo"): refused as in 2
4 a claim whose home section is not found ("§8.999 C1"): refused as in 2
5 a concept ID ("CON-0083"): exit 0, both lines that carry it (a concept ID has no home section)
6 no target: refused
7 one readable and one unreadable target: refused before any listing (nothing on stdout)
Usage: python3 -I tmp/tools/test_inbound_citations.py <scratch dir>"""
import pathlib, subprocess, sys
TOOL = pathlib.Path(__file__).resolve().parent / "inbound_citations.py"
root = pathlib.Path(sys.argv[1]).resolve() / "inbound-fixture"
c8 = root / "06-theory/manuscript/chapter_08"; c8.mkdir(parents=True, exist_ok=True)
(c8 / "08.192-fixture.md").write_text("# 8.192 Fixture\n\n**C1. A claim [CON-0083 · term].**\n\n**C4. Another claim.**\n", encoding="utf-8")
(c8 / "08.193-fixture.md").write_text("# 8.193 Fixture\n\nThis cites §8.192 C1 and CON-0083.\n", encoding="utf-8")
(root / "06-theory/THEORY-MAP.md").write_text("- map line citing §8.192\n", encoding="utf-8")
def run(*targets):
    p = subprocess.run([sys.executable, "-I", str(TOOL), "--root", str(root), *targets], capture_output=True, text=True)
    return p.returncode, p.stdout, p.stderr
res = []
rc, out, err = run("§8.192 C1"); res.append(("1 claim", rc == 0 and "-- claim: 1" in out))
for name, t in (("2 range", "§8.192 C1–C4"), ("3 unrecognised", "foo"), ("4 home not found", "§8.999 C1")):
    rc, out, err = run(t); res.append((name, rc != 0 and t in err and out == ""))
rc, out, err = run("CON-0083"); res.append(("5 concept", rc == 0 and "-- concept: 2" in out))  # a concept ID has no home: its defining line counts too
rc, out, err = run(); res.append(("6 no target", rc != 0 and out == ""))
rc, out, err = run("§8.192 C1", "§8.192 C1–C4"); res.append(("7 mixed", rc != 0 and out == "" and "§8.192 C1–C4" in err))
for n, ok in res: print(("PASS " if ok else "FAIL ") + n)
f = [n for n, ok in res if not ok]; print("\nall tests pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
