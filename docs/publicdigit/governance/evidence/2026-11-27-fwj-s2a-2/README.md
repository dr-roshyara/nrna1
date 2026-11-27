# First working journey S-2a-2 (G-4 read side): implementation evidence

- **Go:** the Principal accepted the rev 6 plan and gave the implementation GO (2026-11-27). **Both are recorded as D-409** (register §11.214, added in the IR-3 remediation). The decisions bound are D-403 … D-408.
- **Plan:** `docs/plans/20261126-2255-first-working-journey-s2a-2-g4-read-side-plan.md` (rev 6), §8 steps 1–24.
- **Branch:** `governance/fwj-s2a-2-g4-read-side`. **Worktree:** `<worktree>`. **Base:** `base-commit.txt` (`7413de5f7`).
- **State:** the work is uncommitted, as instructed. `vendor/` is a local copy of the main tree's, so Composer's relative paths resolve to the worktree.
- **Personal paths** are redacted as `<worktree>`, `<home>` and `<scratch>`.
- **Unit runs:** `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php <paths>`.

## TDD sequence (truthful: RED shown where a step had one)
| Step | Files | Result |
|---|---|---|
| 1 domain `attests` (I-5) | `01-step01-red`, `01-step01-green` | **RED** 7 errors (method missing) → GREEN 73 tests |
| 2 constructor dependencies (I-1, I-10) | `02-step02-*` | **RED** 2 errors (classes missing) → GREEN |
| 3 malformed request (I-12) | `03-step03-*` | **RED** 4 errors (methods missing) → GREEN; spies show 0 boundary closes and 0 reads |
| 4 C-1 boundary not closed (I-3) | `04-step04-*` | **RED** (the step marker) → GREEN |
| 5 C-1 not found, another organisation included (I-2) | `05-step05-*` | **RED** → GREEN; introduces the shared internal reading step (PAF-7) |
| 6 C-1 Found fields (I-11) | `06-step06-*` | **RED** 2 errors → GREEN |
| 7 C-1 nothing withheld (I-9) | `07-step07-guard-passed-at-once` | **passed at once: a guard, not a RED** (step 6 had already built the minimal answer) |
| 8 C-1 unreadable content (I-4) | `08-step08-*` | **RED** → GREEN |
| 9 C-2 boundary (I-3) | `09-step09-*` | **RED** → GREEN |
| 10 C-2 not found (I-1, I-2) | `10-step10-*` | **RED** → GREEN; also adds `AuthorityBasisKind` and a null `basisKind` (no factory sets it yet) |
| 11 C-2 mismatch (I-5) | `11-step11-*` | **RED** 4 errors → GREEN |
| 12 temporal rules 3, 4, 5, 8 (I-8, I-15) | `12-step12-*` | **RED** 2 errors → GREEN.<br>**Disclosed:** before the GREEN, one assertion of the new test (the boundary-call count, never reached in the RED run) was corrected from a wrong expression to `3` |
| 13 reference date / no hashing (I-6) | `13-step13-guard-passed-at-once` | **passed at once: a guard, not a RED** |
| 14 competence (I-7) | `14-step14-*` | **RED** 1 failure (fingerprint) → GREEN; gap → Unknown `competence-undetermined`, contradiction → NotAuthorised |
| 15 organ-part fields and `day` echo (I-11, I-9) | `15-step15-*` | **RED** 1 failure (`organRef`) → GREEN |
| 16 C-2 unreadable content (I-4) | `16-step16-*` | **RED** → GREEN; no step marker remains in `app/` |
| 17 C-1/C-2 consistency (I-13) | `17-step17-guard-passed-at-once` | **passed at once: a consistency guard** (both use the one reading step) |
| 18 `basisKind` compatibility (PD-2, I-14) | `18-step18-red`, `18-step18-green` | **The genuine RED (as rev 6 V5-6 states): 3 failures:**<br>• the `OrganPart` refusal;<br>• the `basisKind` assertion on the **existing** resolution-part editor answer (`tenure`);<br>• the same on the registrar-record editor answer (`registrar-record`).<br>**Re-checks, already green (not REDs):** `authorisedByPart` gives `organ-part` (step 15); Unknown and NotAuthorised have a null kind (step 10).<br>**GREEN:** 47 tests |
| 18b | `18b-governance-organisational-unit-regression` | Governance Organisational unit suites: **396 tests, 1648 assertions, OK** |
| 19–23 PostgreSQL | `19-23-postgresql-first-run-*`, `19-23-postgresql-governance-organisational.txt`, `19-23-postgresql-harness-run.txt` | **First run:** 6 of 7 new tests passed, **1 error from a test typo** (`check(1_000_000)` passed the day as the organisation), corrected to `check(day: 1_000_000)`.<br>**Then the whole Governance Organisational PostgreSQL suite: 77 tests, 371 assertions, OK** (1 deprecation, pre-existing).<br>The image digest and server version are in the harness file.<br>**These steps verify behaviour built in steps 1–18 against real PostgreSQL; no RED was expected** |
| 24 planted fault | `24-planted-fault-match-disabled`, `24-planted-fault-restoration.txt`, `24-planted-fault-restored-green` | **Disabling the match** fails the **4 I-5 mismatch tests**. **Restored by hand:** the file hash is identical before and after; there is no residue in the slice's changes; GREEN again |

## IR-5: what each RED proves (disclosure added after the independent implementation review, 2026-11-27)
**The "RED" labels above are made precise here.** No evidence file was changed or rerun for this.

| Kind of RED | Steps | What it proves | What it does not prove |
|---|---|---|---|
| **Missing symbol**: the class or method did not exist yet | 1 (`attests`), 2 (the classes), 3 (`find` / `check`) | the test exercises the new symbol | that the assertions tell right from wrong; step 1's assertions are also backed by the planted fault (I-5) |
| **Placeholder `LogicException('S-2a-2: not yet specified (plan step N)')`**: a deliberate marker that the path was not yet implemented | **4, 5, 6, 8, 9, 10, 11, 12, 16** (nine runs) | the test reaches that path, and the marker is replaced by real behaviour in the GREEN (no marker remains in `app/`) | **that the assertions are discriminating.** Their strength rests on reading the assertions (the independent review §D found them adequate), on the I-5 planted fault (step 24), and on the IR-2 planted regression (files 31–32) |
| **A failed behavioural assertion** | **14** (the rules-document fingerprint was null), **15** (`organRef` was null), **18** (the `OrganPart` refusal, and the `basisKind` on the two existing editor answers) | the assertions reject the wrong behaviour | — |
| **A guard that passed at once** (not a RED) | 7, 13, 17 | the property held when the guard was written | that the guard would catch a regression; for step 7 / I-9 the sitting-date gap was later closed by IR-2 |
| **Integration verification** (no RED expected) | 19–23 (PostgreSQL) | the behaviour holds on real PostgreSQL | — |

## Remediation of the independent implementation review (IR-1 … IR-6), 2026-11-27
The review is `docs/publicdigit/architecture/reviews/2026-11-27-fwj-s2a-2-implementation-independent-review.md` (ACCEPTABLE WITH NON-BLOCKING FINDINGS). The remediation was authorised by the Principal.

| Finding | What was done | Evidence |
|---|---|---|
| IR-4 the tested-diff hash | **Reproduced before any remediation change:** the original `b4120b6e…` is matched exactly. **The cause of the reviewer's mismatch:** the original procedure sorted the untracked paths under the session locale (`LANG=en_US.UTF-8`) and wrote a header line `=== <path>` before each file. Neither was stated. **The procedure is now a script** that pins the locale; `LC_ALL=C` gives a different, expected hash | `tested-diff-hash.sh`; `29-ir4-hash-reproduction.txt` |
| IR-2 the sitting date never exposed | **The fixture can now make the sitting date differ from the decision day.** New tests: one C-1, one C-2 (sitting on day 38, decision on day 40), asserting `decisionDay` = 40 and that day 38 appears in no field.<br>**They passed at once against the correct code (a guard, not a RED).** Their sensitivity is shown by **planting the regression by hand**: `decisionDay` built from `sitting()->date`, in both classes. **Exactly the 2 new tests fail; all 25 earlier tests passed with the regression in place** (the gap the review found). The code was restored by hand, with hashes identical | `30-ir2-tests-against-correct-code`; `31-ir2-planted-sitting-date-regression`; `32-ir2-restoration`; `33-ir2-restored-green` |
| IR-1 the editor reason documentation | **On `AuthorityAnswer`, documentation only:**<br>• the editor check's reasons are restored, labelled as the editor check's, with verdicts as the code returns them (`FunctionalOfficeAuthorityCheck` `:53-121`);<br>• `history-not-kept` is noted as unreachable there;<br>• the false "lists theirs" claim is removed.<br>**No code change** | `34-ir1-ir6-green` |
| IR-6 the registrar-record null fields | an additive assertion: the 8 organ-part fields are null on the registrar-record editor answer | `34-ir1-ir6-green` |
| IR-3 the acceptance and GO | **recorded as D-409** (register §11.214, this branch); the plan's status, §18 and §19 are updated | the register; the plan |
| IR-5 the RED disclosure | the section above | — |

**Verification after the remediation:**

| File | What ran | Result |
|---|---|---|
| `35-remediation-slice-tests` | S-2a-2 and editor tests | 122 tests, 665 assertions, OK |
| `36-remediation-governance-organisational-regression` | the Governance Organisational unit suites | 398 tests, 1655 assertions, OK |
| `37-remediation-architecture-guards` | the four guards | 35 tests, 1304 assertions, OK; the published-language baseline unchanged |
| `38-tested-code-diff-after-remediation.sha256` | the hash of the remediated code, by the same script | `44d0fcf7…` |

**PostgreSQL was not rerun.** The remediation changed no PostgreSQL test file and no production behaviour (only a docblock); files 19–23 still stand.

**Reproducing a hash:** from the worktree root, `bash docs/publicdigit/governance/evidence/2026-11-27-fwj-s2a-2/tested-diff-hash.sh en_US.UTF-8`. It is valid only while the slice is uncommitted on base `7413de5f7`.

## Verification
| File | Command | Result |
|---|---|---|
| `25-architecture-guards.txt` | `ArchitectureRatchetTest`, `GovernanceOrganisationalPurityTest`, `GovernanceRecordingAuthorityBoundaryTest`, `GovernanceReconstitutionGuardTest` | **35 tests, 1304 assertions, OK** (no new ratchet row; no baseline change, D-408) |
| `26-full-architecture-suite-in-worktree.txt` | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | 391 tests: **0 assertion failures, 72 errors, all `SQLSTATE[08006]` database-connection errors** (no `.env` in the worktree, by design). **The database-backed run (only the 4 known PBDIGIT-358 failures expected) belongs to the main tree after an authorised merge** |
| `27-final-governance-unit-regression.txt` | `tests/Unit/Contexts/Governance` (all) | 719 tests; **13 errors, pre-existing and environmental**: two legacy geo-response test classes boot Laravel, which the PBDIGIT-283 guard refuses without `phpunit.xml`. **The same 13 errors occur on the base tree** (684 tests). None is in an S-2a-2 file |
| `28-tested-code-diff.sha256` | **as first written:** "`sha256` over `git diff -- app tests` plus the new untracked `app/` and `tests/` files (sorted)". **That was too vague to reproduce (IR-4).** The exact procedure is `tested-diff-hash.sh` (locale `en_US.UTF-8`; a `=== <path>` header line per untracked file), reproduced in `29-ir4-hash-reproduction.txt` | the tested code state before the remediation |

## Commit, merge and post-merge verification (main tree)
- **Commit:** `7fb201ccb` on `governance/fwj-s2a-2-g4-read-side` (commit authorised by the Principal, 2026-11-27; 83 files; `bootstrap/cache/services.php` excluded).
- **Merge:** `7d029ebaf` into `election-flow-updated`, `--no-ff`, merge authorised by the Principal (2026-11-27).
  - **Parents:** `b151b4c24` (EKS-57 … 59, another session's work) and `7fb201ccb`.
  - **The base had moved** from `7413de5f7`, so the merge **stopped** and proceeded only on the Principal's confirmation. No file overlapped, and there were no conflicts.
- **Accepted:** D-410.

| File | Command (main tree, after the merge) | Result |
|---|---|---|
| `39-post-merge-full-architecture-main-tree.txt` | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | **403 tests, 2740 assertions: 4 failures, 0 errors, 0 connection errors.** The 4 failures are **exactly the known PBDIGIT-358 baseline exceptions** (ElectionLifecycleStateConsistency, ElectionStateMachineConsistency, GovernanceRuntime ConstitutionalBoundary, Phase_C25), **not regressions introduced by S-2a-2.** The suite is not green; the merge added no failure |
| `40-post-merge-governance-organisational-unit.txt` | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational tests/Unit/Contexts/Governance/Domain/Organisational tests/Unit/Contexts/Governance/Infrastructure/Organisational` | **398 tests, 1655 assertions, OK** |
| `41-post-merge-postgresql-governance-organisational.txt`, `42-post-merge-postgresql-harness-run.txt` | `MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational` | **77 tests, 371 assertions, OK** (1 deprecation, pre-existing). Run at commit `7d029ebaf`; PostgreSQL 15.19 |

`SHA256SUMS` covers every file here except itself.
