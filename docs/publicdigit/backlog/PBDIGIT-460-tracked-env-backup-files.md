# PBDIGIT-460 · Tracked environment backup files (`.env.back_20260419_0138`, `.env.backup-laravel12`)

**Status:** PROPOSED · prepared by PDGE as discovered work (from PD-Architect's R11-1 assessment, observation O-1, `b2ef3fe0e`). Not authorised.

## The fact (names only; contents not read)
- `git ls-files` lists `.env.back_20260419_0138` and `.env.backup-laravel12` as **tracked**. They were last changed in `091b726fd` (2026-04-19).
- PD-Architect reports them **present on `origin/main` and on the working line** (V-7).
- Both are **deleted in the local working tree** but still tracked, so they remain in the history.
- **The contents were not read:** session rules forbid reading `.env.back*` and `.env.backup*`. **Whether they contain secrets is unknown.**

## Why it matters
Files of this kind normally hold credentials (database, mail, API keys). If they do, the secrets are in the repository's history and on GitHub. Deleting the files now would not remove them from the history.

## For the Principal (decisions, not PDGE's)
1. **Who owns it?** Recommended: the Principal, or whoever administers the credentials.
2. The owner checks, outside these AI sessions, whether the files hold real secrets.
3. If they do: **rotate the affected credentials first.** Then decide whether to remove the files from tracking, and whether to clean the history. A history rewrite is a destructive, force-push-level act, and it needs an explicit decision.
4. Add `.env.back*` and `.env.backup*` to `.gitignore` (a small separate change).

## Added 2026-12-14 (D-626 (2)): the remote branch `origin/result`
- **What it is:** a GitHub-only branch with 4 commits from Aug–Sep 2025 and 142 files. **23 of them are `.xlsx` or `.csv`**, including `voter_list_20250810_0456.csv` and `user_info.xlsx`.
- **Its contents were not opened.** It probably holds **personal data (voters, users) on GitHub.**
- **For the owner (outside the AI sessions):**
  1. check the contents;
  2. if they are real personal data, decide on removal and on any data-protection notification duties;
  3. decide whether the branch is needed at all.

**Not authorised by this item:** any file removal, history rewrite, push or credential change.

**Traceability:** PD-Architect R11-1 assessment V-7 and O-1; PBDIGIT-452.
