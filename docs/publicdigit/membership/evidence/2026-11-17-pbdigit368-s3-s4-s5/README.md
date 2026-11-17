# PBDIGIT-368 S-3 / S-4 / S-5 retirement evidence (2026-11-17)

| File | Result |
|---|---|
| `01-legacy-committee-suites-before.txt` | baseline: 26 failures in the legacy committee suites, before any change |
| `02-retirement-red.txt` | **RED:** the route scan lists the live retired actions. The two HTTP tests **already passed** (characterisation, not RED: the tenant session scope blocked the outsider; the S-4 fixture had no real member) |
| `03-retirement-and-s9-green.txt` | **GREEN 7** (route scan; HTTP characterisation; S-8; S-9 at the middleware level) |
| `04-legacy-committee-suites-after.txt` | 3 newly failing tests, each testing a retired capability (listed in guide `http/05`); none of the 26 fixed or hidden |
| `05-s9-mutant-killed.txt` | removing the S-9 early return fails the S-9 test (the middleware-level test was written after the fix) |
| `06-middleware-before.txt` / `07-middleware-after-identical.txt` | middleware + registration suites: **identical 16 pre-existing problems** (baseline at `00bcc5081`) |
| `08-architecture.txt` | 369, the 4 known Election failures only |
