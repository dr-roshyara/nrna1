# PBDIGIT-383 S-10 / S-11 evidence (2026-11-17)

| File | Result |
|---|---|
| `01-red-three-routes.txt` | **RED:** `test/generate-slug`, `v/{vslug}/test`, `debug-tenant` registered |
| `02-red-widened-scan.txt` | **RED:** the widened scan also finds `auth-test` |
| `03-green.txt` | **GREEN 8** (all security route tests) |
| `04-…before` / `05-…after` | voter-slug suites: 19 failures before; after, the same 19 plus `unauthenticated_user_cannot_generate_slug` (it tests the retired endpoint) |
| `06-architecture.txt` | 369, the 4 known Election failures only |
