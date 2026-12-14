# PBDIGIT-452 · R11-1 topology verification (read-only, by PDGE)

**Status:** evidence record, 2026-12-14.
- Produced by PDGE under the Principal's instruction "RV-11 findings and PBDIGIT-452 next steps", assignment 2, pasted in the PDGE session.
- **It does not decide anything.** No conclusion here is a ruling. The merge route stays the Principal's decision (D-620 (2) and R11-1).
- **Subject:** finding R11-1 of the RV-20261214-11 report (`docs/publicdigit/reviews/2026-12-14-RV-20261214-11-pbdigit452-narrow-re-review-report.md`). The report is filed byte-exact as `b07465d76`, SHA-256 `a646363d0ff7eea0694cf73ee9785b6c61b351b2d25158308e2f2a695133d73d`, which matches the reviewer's original.

**How the evidence was taken:** read-only git commands in the PDGE session, at local HEAD after `41953c10f`.
- **No branch, working tree or reference was changed.**
- No merge, push or fetch was made.
- `git merge-tree --write-tree` computes a trial merge in the object database only. It writes unreferenced objects, and no branch, working tree or reference.

## 1 · Commands and outputs (verbatim, trimmed only where marked)

```text
$ git rev-parse eec93d919 origin/main
eec93d9191164df2a68c41d381272d325196f729
e698cfdbb269f1b598815240d62384d32051b5fd

$ git log -1 --format='%H %ci %s' origin/main
e698cfdbb269f1b598815240d62384d32051b5fd 2026-08-05 16:11:25 +0200 docs(governance): add post-PB003 repository programme state assessment

$ git merge-base --is-ancestor origin/main eec93d919; echo "exit=$?"
exit=0

$ git merge-base origin/main eec93d919
e698cfdbb269f1b598815240d62384d32051b5fd

$ git rev-list --count origin/main..eec93d919
6512
$ git rev-list --count eec93d919..origin/main
0
$ git rev-list --count --merges origin/main..eec93d919
31

$ git log --reverse --format='%H %ci' origin/main..eec93d919   (first and last line only)
912988a389c7834ad8e6c51def8f25d51cc27ec7 2026-08-05 18:11:02 +0200
eec93d9191164df2a68c41d381272d325196f729 2026-12-14 07:55:26 +0100

$ git diff --shortstat origin/main eec93d919
 39702 files changed, 10676463 insertions(+), 24312 deletions(-)

$ git diff --name-only origin/main eec93d919 | cut -d/ -f1-2 | sort | uniq -c | sort -rn | head -15
  29043 docs/knowledgeos
   6170 docs/publicdigit
   1009 app/Contexts
    754 public/build
    383 tests/Unit
    256 tests/Feature
    206 docs/eks
    174 verification/zero-algebra
    167 research/knowledgeos-sim
    155 resources/js
    123 docs/plans
    107 .claude/sessions
    105 scripts/lib
     68 tests/Architecture
     60 scripts/knowledgeos

$ git diff --name-only origin/main eec93d919 -- app | wc -l
1129

$ git diff --name-only origin/main eec93d919 -- docs/knowledge
docs/knowledge/_meta/OWNERS
docs/knowledge/portal/graph/knowledge-graph.md
docs/knowledge/portal/packages/README.md
docs/knowledge/portal/packages/organisation.yaml
docs/knowledge/schema/bounded-contexts.yaml

$ git show origin/main:composer.json | grep -n '"laravel/framework"\|"php"'
11:        "php": "^8.2",
15:        "laravel/framework": "^11.0",
$ git show eec93d919:composer.json | grep -n '"laravel/framework"\|"php"'
11:        "php": "^8.3",
15:        "laravel/framework": "^12.0",

$ git merge-tree --write-tree origin/main eec93d919 ; echo exit
71a0f25cee2832425273e0637e6701c6ff51823a      (exit 0: no conflict)
$ git rev-parse eec93d919^{tree}
71a0f25cee2832425273e0637e6701c6ff51823a

$ git log -1 --format=%ci origin/main ; ls -l .git/FETCH_HEAD   (date of the last fetch)
2026-08-05 16:11:25 +0200 ; 2026-11-16

$ git rev-list --count origin/election-flow-updated..eec93d919
2094
```

## 2 · What the evidence shows

**Verified** (by the commands above, against the local repository):
1. `origin/main` (`e698cfdbb…`, 2026-08-05) **is an ancestor of** `eec93d919`, the plan's starting point. It is also their merge base, and `main` has nothing that `eec93d919` lacks.
2. A branch starting at `eec93d919` and merged into `main` **would bring 6,512 commits** (31 of them merges), from 2026-08-05 to 2026-12-14. The diff is **39,702 files** (about 10.7 million lines added), including **1,129 files under `app/`**.
3. **The trial merge result is exactly `eec93d919`'s tree** (`71a0f25c…`), with no conflict. In effect, the merge is a fast-forward of `main` to the working line.
4. **The Laravel 12 line would enter `main`:** `composer.json` moves from `laravel/framework ^11.0` (`php ^8.2`) on `main` to `^12.0` (`php ^8.3`) at `eec93d919`.
5. The five `docs/knowledge/**` files the plan names **are in the diff**. **But they are 5 of 39,702 files.** The plan's NF-2 reasoning ("the PR diff touches 5 docs/knowledge files") is literally true, but it describes a pull request whose diff is the whole working line.

**Not verified:**
- **Whether `origin/main` is current.** The last fetch was on 2026-11-16, so GitHub's `main` may have moved since. A `git fetch` would change references, so PDGE did not run it. It needs the Principal's permission, or a GitHub read. If `main` has moved, the counts change, and the trial merge may conflict.
- The local `election-flow-updated` is 2,094 commits ahead of `origin/election-flow-updated`. **The remote working line has not been pushed for some time.** Pushing the slice branch (D-609 (1)) would therefore publish those commits too.

**Source-declared** (not checked by PDGE): the reviewer's statement that `main` is "a Laravel 11 line". It is consistent with item 4.

## 3 · Consequence for the decision (facts only; PDGE does not decide)
- The repair as planned (branch from `eec93d919`, PR to `main`, merge into `main`) is, in repository terms, **the integration of the whole working line into `main`**: about four months of work, including the Laravel 12 upgrade.
- **The repair itself is a few files.**
- **The one push** in D-609 (1) would also publish 2,094 or more unpushed commits of the working line.
- **PDGE's own error (recorded):** the D-620 (2) question said that bringing the working line to main "is a separate matter". On these facts it is not.

**Traceability:** RV-20261214-11 (R11-1, NF-2); D-609 (1), D-610 (1), D-620 (1)–(2); PBDIGIT-452 plan Rev 1.6 (`20ae810bd`).
