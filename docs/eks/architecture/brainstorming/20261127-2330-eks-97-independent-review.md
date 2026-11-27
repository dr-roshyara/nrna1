# EKS-97 — Independent Review

- **Reviewer:** a fresh-context subagent, read-only. It is the same model family as the author, not a human reviewer.
- **Range:** `0b11a9951` (RED), `2014feb92` (GREEN).
- **Probes:** in `/tmp/eks97-review/`, including a synthetic git repository for the rollback semantics. The local briefing log's sha256 was unchanged (`ce2c9214…`).
- **Verdict:** **ACCEPT WITH CHANGES.** No BLOCKER or MAJOR finding. Three MINOR and three NIT findings, all documentation only.
- **Commission §7:** the minor findings are recorded in a follow-up story **without authorising it** (EKS-98).

## Findings

| ID | Severity | Finding | Disposition |
|---|---|---|---|
| GF97-1 | MINOR | **Rollback step 4 can re-track the log.** `a589db3f8` adds the ignore rule *and* untracks the log in one commit, so `git revert` of it **deletes the `.gitignore` rule and re-creates the tracked log** (reproduced). "Copy the backup back over whatever git left" then puts local operational evidence into a tracked file with no ignore rule, and the next `git commit -a` would publish it. That would reverse Principal decision C. | EKS-98. **Interim rule (recorded in CONTEXT):** after any such revert, keep (re-add) the ignore rule and `git rm --cached` the log **before** restoring the backup |
| GF97-2 | MINOR | The destructive operations are named incompletely: `git restore --source=<old commit>` (named in the commission's AF-2), `git clean -x/-X` and `git stash --all` also delete or replace ignored files. | EKS-98 |
| GF97-3 | MINOR | The list of refused production paths reads as complete but is not. Many other `app/` folders are refused too (e.g. `app/Domain/Voting`, `app/Services`, `app/Repositories`). The `election` key maps to `app/Domain/Election`, not `app/Contexts/Election`. | EKS-98: reword as "everything outside these `code_path`s is refused, for example …" |
| GF97-4 | NIT | The merge claim is broader than reproduced. Only a branch that **changed** the tracked log replaced it (a modify/delete conflict); an unchanged branch left it alone. The claim errs on the safe side. | EKS-98 (precision) |
| GF97-5 | NIT | The backup command uses a relative path (it must run from the repository root; not stated). Step 3 checks with `wc -l`; `cmp` or `sha256sum` against the backup is stronger. | EKS-98 |
| GF97-6 | NIT | The four doc guards are weak by design: literal phrases only. This is disclosed, and it is the existing convention. | Recorded |

## Verified correct (by the reviewer)
- **A′ alignment:** every A′ element is present in guide 04, which declares the CLAUDE.md instruction authoritative. There is no competing instruction, and the old wording is gone.
- **CLI claims:** 13 CLI cases confirmed against `/tmp` logs:
  - a production path or `--context membership` → briefing;
  - a tests path, `app/Http`, `app/Models`, `routes` or `app/Contexts/Identity` → `UNRESOLVED_PATH`;
  - no `--package`, or another context → `MISSING_PACKAGE`;
  - two contexts → `CONFLICTING_SCOPE`;
  - a bogus argument → exit 2; an internal error → exit 3 (by code inspection).
- **The unlisted `app/Contexts/*` folders** match the filesystem and the schema exactly.
- **Rollback semantics:** revert and checkout overwrite or delete the log, as stated. The commit range `70767cec1 … a589db3f8^` is correct. Step 2's JSON check runs. Removing the reminder entry touches no other hook.
- **AF-4:** the status box is accurate as worded.
- **RED first:** 4 xfail at RED, each failing on the old guide; 4 passed at GREEN.
- **Scope:** no change to `.claude/CLAUDE.md`, `.claude/settings.json`, `.gitignore`, the code, the schema or `pks`. 334 tests, 11 guards and knowledge-lint pass.
- **Local log:** 4 records; 2 dry-run records byte-identical to the history copy; 2 later Membership briefings cited by id in two `docs/plans/*-plan.md` files; all `agent_use: "not observed"`.
  - **Caveat:** the log records no actor. That a "parallel session" obtained them rests on the plan citations.

## Residual risks
- **Whether the registered hook fired in the parallel session's live repository session is unknown.** It depends on when that session started.
- `ExitPlanMode` is unverified. L1 only.
- The doc guards cannot detect drift between the guide's CLI claims and the real CLI.
