# EKS-122 K-2 S1–S3 — independent review (verbatim)

| Field | Value |
|---|---|
| **Status** | Review delivered: **ACCEPTABLE WITH CONDITIONS**. Not a Principal acceptance. Saved at the Principal's instruction "save the review report" (2026-12-03). |
| **Reviewer** | a fresh-context review agent with no access to the design conversation, dispatched by the implementing session. **Independence:** independent of the implementer's context, but the same model; not a human or separate-session review. |
| **Commission** | "EKS-122 — Independent Review of K-2 S1–S3" (Principal Reviewer, relayed by the Principal, 2026-12-03), passed verbatim; the dispatching session added only marked logistics (repository path, commit list, file paths, read-only test commands, scratch directory). |
| **Scope** | commits `55de20c4c` … `f84955795` (EKS-122 only); code under `scripts/knowledgeos/governance/engineering_path/`; backlog `docs/knowledgeos/backlog/EKS-122-k2-fix-effect-check.md`; plan `docs/plans/20261203-1822-eks-122-k2-fix-effect-s1-s3-plan.md`; guide `developer_guide/engineering_path/06_fix_effect_model.md`. |
| **Side effects** | none in the repository (the reviewer worked in scratch extracts and throwaway repositories). |

Below: the review as delivered, unedited.

---

## EKS-122 S1–S3 — Independent adversarial review

### 1. Verdict
**ACCEPTABLE WITH CONDITIONS.** No path to a false `COMPLIANT` and no write operation against a checkout was found. Two robustness defects (one broken checkout aborts the whole scan; the carrier-policy parser silently ignores misspelled keys, dropping obligations) should be corrected before S5; a few lower-severity items before S4/S5.

### 2. Verified facts (independently established)
- **Code read in full** at HEAD: `domain/fix_effect.py`, `domain/fix_declarations.py`, `application/fix_effect.py`, `adapters/checkout_facts.py`, the three test files, `test_architecture.py`, backlog record, plan, guide 06 and index. The engineering_path tree at HEAD equals `c33385cc6` (empty `git diff c33385cc6 HEAD` for that path).
- **Layering:** domain imports only `dataclasses/enum/typing/re`; application only domain + `json`; adapter imports application (`parse_identity_record`). No I/O in domain; enforced structurally by `test_architecture.py`.
- **Truth table:** I wrote my own specification from the backlog baseline and checked all 144 identity×requirement×effect×provenance combinations against `verdict()` — **0 mismatches**; exactly one COMPLIANT combination (OK, REQUIRED, IN_EFFECT, ACCEPTED). The test oracle in `test_fix_effect_domain.py` is a genuine partition-by-formula, not a copy of the production if-chain.
- **Missing evidence never yields COMPLIANT:** `provenance_of([])`→UNKNOWN; `assess` sets UNKNOWN_PROVENANCE when facts are incomplete; default effect is UNDETERMINED → verdict UNKNOWN for required; `effect_of([])` and any ISOLATION_FAILURE → UNDETERMINED.
- **Test runs (performed, HEAD):** engineering_path **700 passed**; `.claude/scripts/tests` **148 passed**.
- **RED states reproduced** in scratch `git archive` extracts: S1 `46caa89bd` 84 failed/135 passed (all `AssertionError`); S2 `268ec7d36` 46 failed/1 passed (40 DID NOT RAISE, 3 assertion, 3 StopIteration); S3 `c434a48ab` 15 failed/7 passed (9 KeyError, 4 assertion, 1 AttributeError, 1 ValueError). All behavioural failures against stubs, not import/collection errors. (The S3 KeyErrors come from stubs returning `{}` — behavioural, though weaker as RED evidence.)
- **Adapter git commands** (all read-only): `worktree list`, `rev-parse` (`--git-path`, `--git-dir`, `-q --verify HEAD:p`, `HEAD`), `hash-object --path` (no `-w`), `ls-files -c -o --exclude-standard` / `ls-files -s`, `for-each-ref`, `symbolic-ref -q HEAD` (read form). None writes index, refs or HEAD. Filesystem: `read_text/read_bytes/readlink/is_file/is_dir` only.
- **Edge experiments run** on throwaway repos in scratch (results in findings): `GIT_DIR` inherited, copied repository, nested worktree losing its `.git` file, broken `.git` pointer, regex trailing newlines, misspelled policy key.
- **Not verified by me:** the implementer's real-repository smoke run (8 checkouts UNIDENTIFIED; index/refs unchanged) — I ran nothing against real checkouts.

### 3. Findings
**F1 — Medium — one broken checkout aborts the whole observation.** `_abs_git_path` uses `check=True` (`adapters/checkout_facts.py:35`), called unguarded at `:84` and `:67`. A linked worktree whose `.git` file points to a missing gitdir makes `observe_checkouts` raise `CalledProcessError` (reproduced). Fail-closed, but one damaged checkout prevents assessing all others, and no `UNIDENTIFIED` row with a reason is produced. (It is not marked prunable because the main-side metadata still points to an existing directory.)

**F2 — Medium — carrier-policy shape check ignores unknown keys.** `domain/fix_declarations.py:371-377`: `{"EKS-1": {"requried": ["main"]}}` and an extra top-level key are accepted (reproduced); the requirement silently becomes `NO_REQUIREMENT`. Not a false COMPLIANT, but a typo removes an obligation without a message, contradicting "rejected, never repaired". The same holds for unknown keys in fix declarations (fix/component level).

**F3 — Medium (for S5) — required checkouts that are never observed are not reported.** `assess` only yields rows for observed checkouts. A policy checkout absent from the scan, present but unidentified (row has `checkout_id=None`), or a record carrying a policy checkout's uuid under a different `checkout_id` (resolves OK/NO_REQUIREMENT; uuid is only checked when the id is in the policy, `domain/fix_effect.py:217-219`) produces no "required checkout X: not found". Policy-set completeness must be checked before any aggregate result.

**F4 — Low — `Assessment.requirement` overstates.** An unidentified checkout gets `Requirement.NO_REQUIREMENT` (`application/fix_effect.py:86-87`). The verdict is correctly UNKNOWN, but the fact column asserts "no requirement" when it is unknown.

**F5 — Low — inherited `GIT_*` environment.** `_git` passes all of `os.environ` (`checkout_facts.py:26`). With `GIT_DIR` set (e.g. inside git hooks), every worktree reads the same identity → all `CONFLICT "duplicate checkout_id"` (reproduced). Fail-closed but wrong diagnosis; `GIT_INDEX_FILE` would likewise skew the fingerprint. Scrub `GIT_*` variables.

**F6 — Low — regex `$` accepts a trailing newline.** `^…$` with `.match` accepts `uuid + "\n"` in the identity record and policy (reproduced); same for `_HEX40/_HEX64/_FIX_ID`. Fail-closed (uuid mismatch → CONFLICT) but sloppy validation; use `fullmatch`.

**F7 — Low (conditional) — clean filters.** `hash-object --path` (`:100`) runs any `.gitattributes` clean filter; this machine configures `filter.lfs` globally. The repo's `.gitattributes` assigns no filter today, so nothing runs now; if a component were ever LFS-tracked, `git-lfs clean` could write to `.git/lfs`/run external code. Document or use `--no-filters` with an explicit comparison rule.

**F8 — Low (S4) — pytest exit 2 mapped to `UNDECLARED_DEPENDENCY`** (`domain/fix_effect.py:169-170`). Exit 2 means "interrupted / collection error"; the effect is conservative (UNDETERMINED), but the label asserts a diagnosis the exit code does not support (e.g. `INVALID_RUN`).

**F9 — design note, not a defect.** `effect_of` treats a single FAIL as NOT_IN_EFFECT even when sibling witnesses reported ENVIRONMENT_FAILURE / LOADED_OUTSIDE_COPY / UNDECLARED_DEPENDENCY in the same run. Consistent with "one proven failure suffices"; flag for S4 sandbox design only.

**Checked, no finding:** linked worktrees do not inherit main's identity (`--git-path` resolves to the per-worktree dir); copied repository scanned from the copy → main DRIFT, original linked worktrees truthfully reported as themselves; `git worktree move` → DRIFT; deleted / nested-and-lost worktrees → stale UNIDENTIFIED; copied identity files → CONFLICT; branch rename and detached HEAD keep identity; hermeticity is not claimed as verified anywhere (`isolation_ok` defaults to None → NOT_RUN; guide says "declared, not detected"); witness outcomes keep invalid witness / environment failure / missing or broken required component / behavioural FAIL distinct; versioning enforces contiguous versions from 1, explicit n→n+1 supersession with reason and decision_ref, v1 pinned to acceptance commit and parent, before-outcome must show the fix missing, after must PASS at the witness commit.

### 4. Test assessment
Exhaustive truth table with an independent oracle; stage-order witness tests; one rejection test per declaration rule; S3 tests against real throwaway git repos including index-mtime checks. Gaps: no test for a broken `.git` pointer (F1), unknown-key rejection (F2), whole-repository copy (only an identity-file copy), `GIT_*` environment, trailing newline, or policy-uuid-under-another-id. **Hook suite after the refactor:** the refactor commit (`c33385cc6`) records only "700/700". However `.claude/scripts/` neither references nor imports `engineering_path` (verified by grep), so a hook-suite rerun was immaterial to that refactor; I reran it at HEAD: 148 passed (that tree includes other sessions' changes).

### 5. Documentation assessment
Guide 06 and the index row are accurate to the code (two imprecisions: it states exit 2 → UNDECLARED_DEPENDENCY without caveat, F8; "copied-identity cases" is accurate but should not be read as whole-repository copy). The plan's deviation (declarations in the domain) is openly stated. **The `developer_guide/knowledgeos/` warning is a false positive:** `.claude/scripts/dev-guide-reminder.sh` derives the area from the first segment after `scripts/`, so all of `scripts/knowledgeos/**` maps to "knowledgeos"; it has no alias for `engineering_path`. The established home for this code (guides 01–05) is `developer_guide/engineering_path/`, and guide 06 there satisfies the Definition of Done. A duplicate under `developer_guide/knowledgeos/` is not needed. (Optional: an alias in the hook, as separate maintenance outside EKS-122.)

### 6. Required corrections
1. F1: catch per-checkout git failures in `observe_checkouts`/`_read_identity`; yield `UNIDENTIFIED` with a reason (e.g. "unreadable") instead of raising.
2. F2: reject unknown keys in the carrier policy (top level, per checkout, per fix), preferably in fix declarations too.
Should before S5 (not conditions for S1–S3 acceptance): F3 completeness check; F4, F5, F6.

### 7. Principal decisions still required (not technical findings)
Carrier-policy content and location; identity provisioning (who, with which path normalisation — records must contain resolved paths); sandbox-probe permission for S4; whether F9's "one failure suffices even with sibling environment problems" is accepted.

### 8. S4 readiness
**Ready:** the witness outcome model and `classify_witness` stage order; `effect_of` aggregation; declaration schema, versioning and qualification rules; `verify_witness_sources`; `assess`'s `effects` input; read-only checkout facts and the fingerprint for before/after integrity around runs.
**Not ready:** nothing produces a `WitnessObservation` (no sandbox, isolation or environment probes); `verify_witness_sources` not wired into `witness_valid`; static witnesses have no outcome-producing semantics; exit-2 label (F8); no YAML loader, real declarations or qualification evidence; no provisioned identities; F1/F2 corrections; F3 before S5.
