## EKS-113 independent review: the classifier now refuses directory arguments

**Verdict: ACCEPT.** I found no blocking defect. Findings 1–5 below are minor or observations; none is a condition for acceptance.

### Facts (each observed by running it)

**Suite and calibration**
- The EKS suite gives **394 passed**.
- `npm run engineering-path:rules-check` gives **17 rules, calibration 74/74**.

**Scope**
- `git diff b0575f719^ 98eef7c24` touches only these files:
  - `adapters/cli.py`
  - `adapters/repository_paths.py` (17 lines added; `to_repository_relative` is unchanged)
  - `tests/test_cli_classify.py`
  - guide 05 and `00_index.md`
  - the plan and the story
- `domain/`, `pks/` and `briefing_cli.py` are untouched. There are no uncommitted changes under `engineering_path/`, `pks/` or `developer_guide/engineering_path/`.

**1. Can a directory still get a tier? Not in any form I tried.**
- Probed against the real rules and the real repo, every form was refused with exit 1 and no tier:
  - `app/Services/Voting` and the same with a trailing `/`
  - `app\Services\Voting` and the same with a trailing `\`
  - `./…`, `…/.`, `…/Sub/..`, `app//Services//Voting`, a trailing `"/ "`
  - an absolute directory path, with or without `/`, given through the alias root `/home/nab-raj…` (which resolves to the `/home/d0f38…` physical root)
  - `app/Contexts/Membership/Domain`
- The repository root (`.`, `./`, absolute, absolute with `/`) is refused: "names the repository root".
- `''` and `'  '` are refused: "empty path".
- In a synthetic repo under /tmp, these were also refused:
  - a symlink inside the repo pointing to a directory inside it (relative and absolute forms);
  - a symlink to a directory outside the repo;
  - an alias root (absolute path, and `--repo-root <alias>`);
  - `--repo-root` given absolute or relative while running from `/tmp`.
- **Mixed case on Linux:** `app/services/voting` and `APP` get R1. They do not exist on this case-sensitive filesystem, so they are treated as planned files. This is the existing case-sensitivity limit already documented in guide 05, not a directory leak.

**2. Are any file paths wrongly refused? None found.**
- These still classify:
  - an existing file (R3);
  - a deleted or planned file (`app/Services/Voting/x.php`: R3);
  - a planned file in a planned folder (test T5);
  - an absolute file path, including from another cwd with `--repo-root` (R3);
  - a symlinked file (relative and absolute);
  - a broken symlink (classified as a file).
- `app/Contexts/Membership/Domain/NewFolder` gets R2: this is the documented residual, and it is caught by the `/**` rule.

**3. The briefing is unaffected.**
- By code: only `cli.py:119` calls `refuse_directory`. `briefing_cli.py` calls only `to_repository_relative`, which is unchanged.
- By run: `briefing --path` with `app/Contexts/Membership`, `…/Membership/` and `…/Membership/Domain` (observations written to /tmp) all returned exit 0 with outcome `briefing`.
- An existing guard test also covers it: `test_briefing.py::test_trailing_slash_directory_path_resolves`.

**4. RED is genuine and the tests test the right properties.**
- I extracted `b0575f719` to /tmp and ran the tests with `--runxfail`: **8 failed, 4 passed**. So the RED tests do fail before the fix.
- Mutation on the GREEN code, one branch disabled at a time:
  - without the trailing-slash branch, 1 test fails (`t2[src/NewFolder/]`);
  - without the `is_dir` branch, 5 tests fail.
- So both branches are covered. The commit's claim "check disabled fails all 8" is plausible for disabling both branches together.
- The tests assert observable properties: exit code, no tier in the output, the reason names a directory, the whole request is refused, and the JSON shape.

### Findings

1. **Low (tests).** `test_defect_reproduced_with_synthetic_rules` has the same body as `test_t5_existing_file_keeps_its_tier`.
   - It does not reproduce the defect (directory → R1). It only asserts file → R3.
   - So the "4 regression tests" are really 3 distinct ones.
   - **Remedy:** rename it, or drop it in a later slice.
2. **Low (test gaps).** Three forms that work in my probes have no test:
   - a trailing `\`;
   - `dir/.` and `dir/x/..`;
   - a symlink to a directory.
   - **Remedy:** optional extra parametrisations in a later slice.
3. **Low (robustness, reasoned, not probed).** `Path.is_dir` in Python 3.13 swallows only ENOENT, ENOTDIR, EBADF and ELOOP.
   - So EACCES on an unreadable parent would raise `PermissionError` out of `_classify` as a traceback, not a clean refusal.
   - It would still exit non-zero with no tier, so it fails closed.
   - I could not probe it: a `chmod 000` probe was denied.
   - **Remedy:** optionally catch `OSError` and turn it into `PathRefused`. Backlog only.
4. **Observation (existing EKS-75 behaviour, out of scope).** Relative paths are normalised lexically and never resolved. Absolute paths are resolved.
   - So a file reached through an in-repo directory symlink gets different tiers by form: `app/LinkDir/A.php` gives R1, while its absolute form resolves to `app/Services/Voting/A.php` and gives R3.
   - EKS-113 neither causes nor worsens this, but it is a separate under-tiering path.
   - **Remedy:** record it as a separate backlog candidate; do not extend this story.
5. **Info (docs).**
   - In guide 05, the "Unchanged: absolute and `./` forms behave as before" line is accurate for files. Read on its own, it could suggest absolute directory paths are still tiered. A wording nit.
   - The module docstring of `repository_paths.py` still describes only the EKS-75 contract. `refuse_directory` has its own accurate docstring.

### Deviations and the developer guide

- **T-7 became a verification command instead of an EKS test: justified.** EKS-71 bars EKS tests from reading product rules, and the test file's header says so. The recorded result reproduces exactly: `app/Services/Voting` and `…/Membership/Domain` are refused, while their files get R3 and R2.
- **The check is a separate function from `to_repository_relative`: justified and verified.** Putting it inside the shared function would have broken the briefing's directory paths and its guard test.
- **Guide 05 matches the code**, apart from the nit in finding 5:
  - the function name and signature;
  - the two refusal conditions and the order they are called in;
  - the exact message text, exit 1, the whole request refused, and the JSON shape;
  - the test counts (8 + 4);
  - the RED and GREEN commit hashes.
- **The documented residual is real and correctly scoped.** A planned folder written without a trailing `/` is classified literally. A protected prefix ending in `/**` still gives it that tier (probe: `…/Domain/NewFolder` got R2). It escapes only rules that target specific file names.

### What holds
Every constraint you listed is met:
- existing directories and trailing `/` are refused;
- a directory mixed with files refuses the whole request;
- the message is clear and no tier is printed;
- this matches EKS-75's fail-closed behaviour;
- file, deleted-file and absolute-path classification are unchanged;
- there is no change to the risk rules, the calibration data (74/74), the domain matching or `pks/`.

Probe files are under `/tmp/eks113.9YyS`. No repository files were written.
