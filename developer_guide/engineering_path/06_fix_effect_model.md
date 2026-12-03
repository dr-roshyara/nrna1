# 06 — The fix-effect model: is an accepted EKS fix in effect where it must be? (EKS-122, S1–S3)

**Purpose.** An accepted EKS fix used to be verified only in the checkout where it was made. K-2 answers, for every checkout of the repository and every declared fix, three separate questions:

| Question | Answer type | Kind |
|---|---|---|
| Does the fix work here? | `Effect`: `IN_EFFECT` / `NOT_IN_EFFECT` / `UNDETERMINED` / `NOT_EVALUATED` | observation |
| Is what runs the accepted implementation? | `Provenance`: `ACCEPTED_IMPLEMENTATION` / `UNCOMMITTED_IMPLEMENTATION` / `UNKNOWN_PROVENANCE` | observation |
| Must this checkout carry it, and does it? | `Verdict`: `COMPLIANT` / `VIOLATION` / `UNKNOWN` / `NO_REQUIREMENT` / `EXCLUDED` | judgement against the Principal's carrier policy |

**Status.** S1–S3 are implemented and accepted by the Principal (2026-12-03; acceptance limited to the verified S1–S3 behaviour): the pure model, declaration validation, and read-only checkout facts. **No witness runs yet** (S4, the sandbox runner, is not authorised), so a required fix is always `UNDETERMINED` and its verdict `UNKNOWN`. That is the honest result, not a defect. There is no command yet (S5).

## Where it fits

| Layer | File | Contents |
|---|---|---|
| domain | `scripts/knowledgeos/governance/engineering_path/domain/fix_effect.py` | the enums, the facts (`WitnessObservation`, `ContentEvidence`, `ObservedCheckout`, `IdentityRecord`, `CarrierPolicy`) and the pure functions `classify_witness`, `effect_of`, `provenance_of`, `resolve_identities`, `requirement_for`, `requirement_of`, `should_run_witnesses`, `verdict` |
| domain | `domain/fix_declarations.py` | `FixDefinition`, `WitnessDefinition` (versioned), `parse_fix_declarations`, `parse_carrier_policy` (reject, never repair) |
| application | `application/fix_effect.py` | `verify_witness_sources` (git content at the pinned commit), `check_policy_against`, `parse_identity_record`, `assess` |
| adapter | `adapters/checkout_facts.py` | `list_worktrees`, `observe_checkouts`, `content_facts`, `fingerprint` (all read-only) |

The architecture test (`tests/test_architecture.py`) keeps the domain pure: no I/O, no hashing, no git.

## Design decisions

- **Behaviour proves effect; content hashes prove identity.** File hashes are never evidence of effect (EKS-119's accepted content `ad9f20ca` differs from main's `c294ab8c` because EKS-120 changed the file later, yet both are accepted). They are evidence of provenance only.
- **A failure is attributed by the declared role of a component, never by reading an error message.** Each fix declares its components as `REQUIRED_OWNED`, `REQUIRED_DEPENDENCY`, `ENVIRONMENT` or `OPTIONAL`.
- **Identity is provisioned, then only read.** The file `eks-checkout-id` sits in each checkout's own git directory, resolved with `git rev-parse --git-path`. A linked worktree never reads the common directory, so it never inherits main's identity. Branch, path and HEAD are only metadata.
- **Witnesses are immutable once qualified.** A replacement is a new version naming the version it replaces, a reason and the accepted record behind it.

## How it works

**1. One witness run** (`classify_witness`) is judged in a fixed stage order. A later stage counts only once the earlier ones passed:

```python
classify_witness(WitnessObservation(isolation_ok=True, environment_ok=True,
                                    absent=frozenset({"lib/b.py"})), components)
# -> WitnessOutcome.ABSENT_REQUIRED   when lib/b.py is declared REQUIRED_DEPENDENCY
```

| Order | Stage | Failure gives |
|---|---|---|
| 1 | witness valid (qualified, hash matches) | `INVALID_WITNESS` |
| 2 | isolation probes | `ISOLATION_FAILURE` |
| 3 | environment check, or an `ENVIRONMENT` component absent or broken | `ENVIRONMENT_FAILURE` |
| 4 | a required component absent | `ABSENT_REQUIRED` |
| 5 | a required component present but not loadable | `BROKEN_REQUIRED` |
| 6 | something undeclared failed to load | `UNDECLARED_DEPENDENCY` |
| 7 | code loaded from outside the copy | `LOADED_OUTSIDE_COPY` |
| 8 | timeout; then pytest exit 0 / 1 / anything else | `INVALID_RUN`; then `PASS` / `FAIL` / `INVALID_RUN` |

Exit code 2 means "interrupted or collection error". It is inconclusive (`INVALID_RUN`), not a diagnosis; an undeclared dependency is established only by stage 6 (review F8).

**2. A fix's effect** (`effect_of`): an isolation failure voids the run (`UNDETERMINED`); one `FAIL`, `ABSENT_REQUIRED` or `BROKEN_REQUIRED` is enough for `NOT_IN_EFFECT`; only all-`PASS` gives `IN_EFFECT`; anything else is `UNDETERMINED`.

*Why one failure suffices (review F9, kept by the Principal):* a failing outcome can only come from a valid witness whose own isolation and environment checks passed (stage order above), so it is a valid counterexample even when a sibling witness was inconclusive. An inconclusive observation is never counted as a failure.

**3. Provenance** (`provenance_of`) over the required components: any working content different from HEAD gives `UNCOMMITTED_IMPLEMENTATION`; otherwise any committed content outside the fix's accepted-content set gives `UNKNOWN_PROVENANCE`; otherwise `ACCEPTED_IMPLEMENTATION`. Missing facts never count as accepted.

**4. Identity** (`resolve_identities`): stale or no record → `UNIDENTIFIED` (reason `stale`, `missing`, `malformed`, `unreadable`, or `uninspectable` when git cannot inspect the checkout at all, e.g. a broken `.git` pointer; the scan continues with the other checkouts, review F1); a duplicate id or uuid among the scanned checkouts, or a uuid different from the policy's → `CONFLICT`; a recorded git directory or worktree path different from the observed one → `DRIFT`; else `OK`.

**The requirement** (`requirement_of`) is looked up in the policy only for an identity that is `OK`; otherwise it is `Requirement.UNKNOWN`, never "no requirement" (review F4).

**5. The verdict** (`verdict`), first matching rule wins:

| # | Condition | Verdict |
|---|---|---|
| 1 | identity not `OK` | `UNKNOWN` |
| 2 | excluded | `EXCLUDED` (witnesses not run) |
| 3 | no requirement | `NO_REQUIREMENT` |
| 4 | required, `NOT_IN_EFFECT` | `VIOLATION` |
| 5 | required, `IN_EFFECT`, `ACCEPTED_IMPLEMENTATION` | `COMPLIANT` |
| 6 | anything else | `UNKNOWN` |

**6. Assessment** (`assess`) combines observed checkouts, content facts and (from S4) witness effects into one `Assessment` row per checkout and fix.

```python
observed = observe_checkouts(Path("."))
content = {o.worktree_path: content_facts(Path(o.worktree_path), paths)
           for o in observed if not o.stale}
rows = assess(decls, policy, observed, content)          # effects omitted until S4
```

## How to use and extend

- **Declarations** are plain data (YAML loaded by an adapter; there is no loader yet). The valid shape is the `valid()` fixture in `tests/test_fix_effect_declarations.py`. Every problem is reported at once with its location, for example `fixes[0].witnesses[0].qualification.before.commit must be the fix's parent commit (version 1)`.
- **Qualification rule:** before the fix the witness must give `FAIL`, `ABSENT_REQUIRED` or `BROKEN_REQUIRED`; after it, `PASS`; version 1 is pinned to the fix's acceptance commit and its parent.
- **Replacing a witness:** add version n+1 with `supersedes: {version: n, reason, decision_ref}` and its own qualification. Never edit version n.
- **No real declaration or policy file exists yet:** the declarations need S4 qualification evidence, and the carrier policy is the Principal's decision.

## Testing

`python3 -m pytest scripts/knowledgeos/governance/engineering_path/tests -q` (779 tests after the follow-up).

- `test_fix_effect_domain.py`: all 192 combinations of identity (4) × requirement (4) × effect (4) × provenance (3), checked against an **independent oracle** written as one defining formula per verdict (not the production if-chain), plus "unknown never becomes compliant".
- `test_fix_effect_declarations.py`: one rejection test per rule; every problem listed; versioning; source verification with fake git reads.
- `test_fix_effect_checkouts.py`: throwaway git repositories with linked worktrees; moved, deleted, renamed, detached, copied-identity cases; before/after fingerprints and index modification times.

## Pitfalls

- **For the main checkout, its own git directory is the common directory.** A tool that read identity via `--git-common-dir` would make every linked worktree look like main. Always use `--git-path`.
- **Inherited `GIT_*` variables are dropped** from every adapter git call (inside a git hook, `GIT_DIR` would make every checkout read main's identity). Do not bypass `_git` (review F5).
- **Declarations and the policy accept only known keys** at every level; a misspelled key such as `requried` is rejected with its path (review F2). This catches typos in **keys** only: a misspelled **fix id** or **checkout id** is not caught here. A fix id unknown to the declarations is reported by `check_policy_against` (which `assess` does not call), and an unobserved or misspelled checkout id is the S5 completeness check (F3). Fix ids, witness ids, commits, sha256 values and UUIDs are anchored `\A…\Z`, so a trailing newline is invalid (review F6); **checkout ids have no format rule yet** (S5). `version` must be the integer `1` (`True` and `1.0` are rejected), and a policy fix entry must name at least one required or excluded checkout (follow-up).
- **Never use `git status` or `git diff` in this adapter:** they may refresh the index. `hash-object` without `-w`, `rev-parse`, `ls-files` and `for-each-ref` do not write.
- **The full fingerprint reads every tracked and non-ignored file.** It is meant for the integrity check around a run, not for frequent use on large checkouts.
- **Witness hermeticity is declared, not detected.** A test that reads the live repository (e.g. EKS-119's `test_t1b_live_repository_output_within_default_budget`) must not be selected as a witness.

**Traceability:** EKS-122 (`docs/knowledgeos/backlog/EKS-122-k2-fix-effect-check.md`); plan `docs/plans/20261203-1822-eks-122-k2-fix-effect-s1-s3-plan.md`; commits `46caa89bd` (S1 RED), `cd6e33b75` (S1 GREEN), `268ec7d36` (S2 RED), `3e58a4d50` (S2 GREEN), `c434a48ab` (S3 RED), `7ef436339` (S3 GREEN), `c33385cc6` (refactor); independent review `docs/eks/evaluation/20261203-1846-eks-122-s1-s3-independent-review.md`; review corrections `6de65a79e` (RED), `c1c6732b6` (GREEN); focused verification `docs/eks/evaluation/20261203-2046-eks-122-correction-slice-focused-verification.md`; follow-up `872f686a4` (RED), `488cc8240` (GREEN). S1–S3 ACCEPTED by the Principal (2026-12-03).
