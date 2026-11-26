# PL-13 EP-01 P1: implementation baseline preparation (report)

**Date:** 2026-11-26 · **Author:** Session A

**Kind:** documentation reconciliation and handover preparation. **It authorises no implementation.**

## 1. D-382 recorded
In the decision register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, new **§11.204**:

> **D-382:** The PL-13 EP-01 implementation plan v4.1 is ACCEPTED (EP-01), as the plan for **P1 only** (`…-implementation-plan-v4.1-candidate.md`; the file name keeps "candidate", and this decision is its acceptance).
> - **Recorded prerequisites:** D-375 … D-381.
> - **Its scope and safeguards are unchanged:** §2, §15, §16, and the gates of D-380.
> - **Not authorised:** P1 implementation (it needs a separate, explicit implementation go); P2, P3, MEM-06; production migration, deployment, merge, push.
> - Where the plan says "APPROVED, UNRECORDED" for items now recorded, the register governs.

## 2. Files modified
| File | Change |
|---|---|
| the decision register | §11.204 (D-382); next free number **D-383** |
| `docs/publicdigit/DEVELOPMENT-STATUS.md` | **one line:** "Next free decision number" D-382 → **D-383** |
| this report | created |

## 3. The next decision number
- The register says **D-383**, and so does the status file.
- **OBSERVATION:** the status file's snapshot block (HEAD, commit count, uncommitted count, next free number) is **regenerated** by `.claude/scripts/development-status-sync.php`. It takes the register's last "Next free" line, so it stays consistent automatically.
- **That block already held generator changes** (HEAD `9cfd8d857`, 243 commits, and D-382) before my one-line edit. **When the status file is committed, those generator lines go with it.**

## 4. The accepted plan is unchanged
v4.1, v4, v3 and v2 are unmodified. No status text says P1 has begun or been authorised (checked: the PL-13 mentions in `DEVELOPMENT-STATUS.md` concern D-336 and the S3-1 history only).

## 5. Base commit
| Check | Result |
|---|---|
| `9cfd8d857` exists and is `HEAD` of `election-flow-updated` | **VERIFIED** (no newer commit) |
| no code under `app/`, `tests/`, `routes/`, `database/`, `config/` has changed since it, except the other session's uncommitted `tests/Architecture/MembershipDecisionCreationTest.php` (not ours; not carried over) | **VERIFIED** (`git status`) |
| it contains plan v3 and D-369 … D-374 | VERIFIED |
| **it does not contain:** plans v4 and v4.1; the readiness, acceptance and reconciliation reports; D-375 … D-382; this report | **QUALIFICATION** |

**Recommendation:**
1. **First,** under an explicit commit authorisation, commit the PL-13 documents on `election-flow-updated`: the register, the status line, plans v4 and v4.1, the review and report files.
2. **Then** base the worktree on **that** commit, so that the implementation branch carries its accepted plan and decisions.
3. If that is not authorised, `9cfd8d857` is technically valid for the code, but the branch would lack its governing documents.

## 6. Proposed worktree and branch (not created)
| Item | Proposal | Check |
|---|---|---|
| branch | `organisation/pl-13-p1-calendar` | **unused** (VERIFIED: no branch matches `*pl-13*` or `*organisation-calendar*`) |
| worktree path | `../nrna1-pl13-p1` | **does not exist** (VERIFIED) |
| creation (at the go) | `git worktree add -b organisation/pl-13-p1-calendar ../nrna1-pl13-p1 <base>` | a fresh checkout **carries no uncommitted file** from the main tree |
| dependencies | `vendor/` is untracked; the new worktree needs its own (the `nrna1-identity-i4` precedent has its own `vendor/` directory) | `composer install` from the lock file at the go (no dependency change) |
| clean check | `git -C ../nrna1-pl13-p1 status --short` is empty after creation (except the untracked `vendor/`) | at the go |

**Protected, never touched:**
- the worktrees `nrna1-identity-i4`, `nrna1-s5-g1`, `.claude/worktrees/auditor-part-b-rerun-2` and `.claude/worktrees/kos-v11-ddd`;
- the separate directory `nrna1-laravel-upgrade` (not a registered worktree; OBSERVATION);
- the main working tree with the other sessions' uncommitted changes.

There is no clean, reset, prune or removal of any of these.

## 7. P1 file boundaries (plan v4.1 §15, unchanged)
- `app/Contexts/Organisation/Domain/Calendar/*`
- `app/Contexts/Organisation/Application/Calendar/*` (commands, handlers, ports, exceptions)
- `app/Contexts/Organisation/Application/Published/*`: the query and its answer types; **`RootUnitIdentity.php` is not modified**
- `tests/Unit/Contexts/Organisation/**` (including `Doubles/`)
- one `tests/Architecture/*` test (no `app/` implementation of `CalendarAuthority`)
- `developer_guide/organisation/*`
- `docs/publicdigit/organisation/evidence/*`

**Anything else → stop and report.** Nothing outside these boundaries is foreseen.

## 8. Verification checklist (D-380 gates)
| Gate | Item |
|---|---|
| A | tests 1 … 17 of plan v4.1 §13 written **first**; the RED run recorded (they fail for the absent classes or behaviour); then the minimal implementation |
| A | file-boundary check: `git diff --name-only <base>` lists only §7 paths |
| B | the GREEN run of the new unit tests (`php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation`), output kept as evidence |
| B | the Architecture suite (`php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture`) **in the worktree**: no failures beyond the 4 known ones (ElectionLifecycleStateConsistency, ElectionStateMachineConsistency, GovernanceRuntime ConstitutionalBoundary, Phase_C25; PBDIGIT-358); the ratchet with no new entry |
| B | evidence under `docs/publicdigit/organisation/evidence/2026-11-26-pl13-p1/`, redacted (no personal paths) |
| C | developer guide `developer_guide/organisation/<nn>_pl13_p1_…md` and `00_index.md`; the limitations stated (record-once is EP-01; references are not verified evidence; no production authority; fixed-offset zones only); **no administrator instructions** (no runtime path) |
| D | **one commit, only if the go authorises it**, on `organisation/pl-13-p1-calendar`; no push or merge |
| E | an independent review of that commit, commissioned separately |
| F | Principal acceptance, a separate decision |

**Nothing in this list was run.**

## 9. Blockers
**None for an implementation go.** The one qualification is the base commit (§5): decide whether to commit the PL-13 documents first.

**Not staged, not committed; no worktree, branch, code or test created.**
