# EKS-98 — Guide 04: a rollback that cannot re-track the log; complete lists of destructive operations and refused paths (GF97-1 … GF97-5)

- **Raised:** 2026-11-27.
- **Source:** `docs/eks/architecture/brainstorming/20261127-2330-eks-97-independent-review.md` (verdict ACCEPT WITH CHANGES; no BLOCKER or MAJOR).
- **Class:** documentation follow-up to EKS-97.
- **Status:** **DEFERRED · NOT AUTHORISED** (Principal, 2026-11-27). The GF97-1 interim precaution stays in force in `.claude/CONTEXT.md`. *Superseded:* PLANNED · NOT AUTHORISED. **Documentation only.**
- **Interim rule until then** (also in `.claude/CONTEXT.md`): after any `git revert` of `a589db3f8`, keep or re-add the `.gitignore` rule and run `git rm --cached engineering/verification/observations/briefing.jsonl` **before** restoring the backup.

## Purpose
Following the guide's rollback can never put local operational evidence back under version control. The guide names every common operation that destroys an ignored file, and its list of refused paths does not read as complete when it is not.

## Scope (only if authorised; doc guards first, per the existing convention)
- **GF97-1:** step 4 says, after a revert:
  1. keep or re-add the ignore rule;
  2. untrack the log again with `git rm --cached`;
  3. only then restore the backup.
- **GF97-2:** name `git restore --source=<old commit>`, `git clean -x/-X` and `git stash --all` as destructive too; back up first.
- **GF97-3:** "everything outside these `code_path`s is refused, for example …", plus a note that the `election` key maps to `app/Domain/Election`.
- **GF97-4:** state the merge case precisely (a branch that changed the tracked log).
- **GF97-5:** run from the repository root (say so); verify with `cmp` or `sha256sum` against the backup, not `wc -l`.

## Non-goals
- No change to the bindings, code, schema or classifier.
- No EKS-96, 84, 86 or 87.
