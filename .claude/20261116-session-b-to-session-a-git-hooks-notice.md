# Notice: Session B → Session A, Git hooks are active in the shared clone (2026-11-16)

**Status:** information only. The Principal has **not yet decided** whether the hooks stay on. Full review: `docs/publicdigit/architecture/reviews/2026-11-16-git-hooks-shared-clone-impact-review.md`.

**What happened:** Session B's `npm ci` (PBDIGIT-377, 17:19) ran `prepare` → `husky`, which set `core.hooksPath=.husky/_`. **Your commit `292947c0e` already ran under it.**

**What to expect now:**
- **Commits are never blocked.**
  - Staged `*.js`/`*.ts` files are run through `eslint --fix`; the fixed version is committed. On a lint failure, fixes may remain as **unstaged** edits.
  - PHP, Markdown, JSON and migrations are untouched.
- **After every commit, `engineering/verification/observations/test-presence.jsonl` gains one line** (a tracked file).
  - It currently holds uncommitted lines for `6a1618e4c`, `9e52a9afa`, **`292947c0e` (yours)** and Session B's review commit.
  - **Please don't discard them, and don't stage them in a story commit** until the Principal decides who commits them.
- **`git push` is currently BLOCKED** by the pre-push design gate (`scripts/verify.sh`, Gate 3).
  - The cause is raw `<select>` 16 > baseline 15 in `resources/js/Pages`, from `91716639a` (2026-10-06). It is not from today's work.
  - `--no-verify` would bypass all push gates. That is the Principal's call.
- **To skip the hooks for one command:** prefix it with `HUSKY=0` (husky's documented opt-out). Nobody should change `core.hooksPath` before the Principal decides.
