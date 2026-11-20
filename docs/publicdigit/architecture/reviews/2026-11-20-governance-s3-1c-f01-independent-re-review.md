# Independent re-review: Governance S3-1c F-01 correction (PBDIGIT-389)

> **Record note (Session A, 2026-11-20).** The independent re-reviewer, a fresh Claude subagent with no access to the implementing session's context, returned this report as a message; it was not allowed to write files. Session A saved it here at the Principal's request ("yes write the review"). **The text is reproduced unchanged**, except that absolute scratch and temporary paths are replaced by `<scratch>` and `<tmp-evidence>` (they contain a personal account path or are throwaway). Its probe artefacts stay in the session's scratch folder and are not in the repository. None of the notes has been acted on; the Principal decides next.

## 1. Identity and independence
- I am a fresh Claude subagent (Opus 5.5). I did not write F-01. I am the same model family as the implementer, so this is not a human or external review.
- I changed nothing in the repository: no edits, staging, commits or stashes. Scratch files are only under `<scratch>/f01-rereview/`.
- Branch: `election-flow-updated`. HEAD was `d89c16416` at the start and `2e2d8d2ed` at the end. That commit was made by someone else during my run: a docs-only Forum fitness review (4 docs files, nothing under app/ or tests/). The F-01 correction is still uncommitted, and its diff (10 files, +149/−27 in app/ and tests/) is unchanged.

## 2. Scope and baseline
- Reviewed: the uncommitted diff in the 7 Governance code files, the 3 changed test files, the 3 new test files, guide 16, the guide 12 note, D-337 and plan Amendment 1 (A1.1–A1.10).
- `tests/Architecture/MembershipDecisionCreationTest.php` and `bootstrap/cache/services.php` are also modified in the working tree. Neither is part of F-01 (Membership MEM-04 guard extension and a generated provider cache). They need to be kept out of an F-01 commit.

## 3. Verdict
**F_01_CLOSED_WITH_NON_BLOCKING_NOTES**

## 4. Checks
1. **Option A in the Domain — CONFIRMED, with notes.**
   - `Organ::requireNoRecordedEnd()` (Organ.php:115-120) refuses on `endedOn !== null` whatever the date.
   - Office path: called inside `Position::create` (Position.php:49).
   - Term path: called by the Application handler `StartTenureHandler.php:62`, not inside `Position::startTenure`. This matches A1.9, but the term rule depends on the handler (F-R3).
   - These are the only call sites of `Position::create` and `startTenure` in app/.
   - In practice the term path only matters for legacy data. Ending a committee abolishes its offices (D-145), so `position_abolished` normally fires first (BR-A6).
   - Refusals write nothing (BR-A4), nothing is rewritten (BR-A5), and there is no auto-correction.
   - `organ_not_active` and `position_abolished` keep their reasons.
   - Exception: the new check sits before the `OtherOrganisation` check (Position.php:49-52). I confirmed with a scratch probe that a backdated office with a foreign unit scope in an ended committee now answers `organ_ended`; on a live committee it answers `other_organisation`. The docblock's claim "called after the existing checks" is therefore wrong for this one combination (F-R1).
2. **Every write path goes through `decide()` — CONFIRMED.**
   - `RecordingPipeline.php:53-77` is the only caller of `commit()` in app/.
   - All 9 handlers use the pipeline. No route, job or console command calls the handlers or the store.
   - The closer writes only `closed_through`, using NOWAIT. The relay touches only outbox rows.
   - `commit()` outside `decide()` still works and still locks the head (tests use it to seed data). It is not used in production, and nothing guards against it (F-R5).
3. **Reads after the head lock — CONFIRMED.**
   - Only the first recall and the authority check run before `decide()`.
   - The store has no identity map: every find re-reads from the database.
   - The scoped routed store gives one store and one connection per organisation, so reads inside `$work` share the decision transaction.
4. **Authority check outside the lock — CONFIRMED.**
   - No production `RecordingAuthorityPort` adapter is bound (service provider comment), so today it depends on no mutable Governance state.
   - The S3-1d time-of-check/time-of-use risk is written only in guide 16. It is not in the plan or backlog (F-R4).
5. **READ COMMITTED visibility after the wait — CONFIRMED (reproduced).**
   - `PostgresGovernanceStore.php:109` sets READ COMMITTED for the transaction.
   - Probe P8: the waiting child was set to session default REPEATABLE READ. It was seen waiting (`Lock`/`transactionid` on `SELECT … FOR UPDATE`), did not finish during the pause, and then refused with `organ_ended`, so it saw the winner's commit.
   - No repository test exercises that explicit isolation setting (F-R6).
6. **Rollback — CONFIRMED (reproduced).**
   - P3: a refused first command of a fresh organisation leaves no head row and no changes in any table.
   - P4: a duplicate-key error inside `decide` answers `concurrent_change`, nothing partial remains, the transaction level is back to 0, and both the same store and a new store record afterwards.
   - P5: nested `decide` throws LogicException. A commit inside `decide` followed by an exception is fully rolled back.
   - P11 (finding F-R2): `decide()` inside a caller's already-open transaction does **not** fail. It becomes a savepoint and answers `recorded`; the caller's rollback then undoes it. No production caller does this today.
7. **Idempotency — CONFIRMED (reproduced, P7).**
   - Same key recorded meanwhile, same fingerprint: replay found by the recall inside the lock.
   - Different fingerprint: `idempotency_key_reused`.
   - Row counts (recordings, DecisionLog, outbox) unchanged.
8. **Lock order — CONFIRMED.**
   - The head is taken first, in `decide` (store :110-111). Inside it, `write()` reads the head without locking it again (:160-166).
   - Closer: head only, NOWAIT. Probe P10: it returned in about 50 ms while a decision held the lock and read the committed boundary.
   - Relay: outbox rows only, `FOR UPDATE SKIP LOCKED`.
   - One head per organisation; row locks happen only under it. I see no deadlock path.
9. **Lock duration — CONFIRMED, with a minor deviation.**
   - Inside the lock: Governance reads and writes, plus `InterimRootUnitsAsAt` → `ContainerRoutedOrganisation::isRegistryRouted` → `ResolutionService::resolve`. That last call is a Platform registry database read, on the Establish and Attach paths only.
   - This contradicts the port docblock ("No call to another context … inside `$work`") and A1.4(4) ("No external call happens while the lock is held"). It is disclosed only in guide 16 (F-R4).
10. **Reproduced on the throwaway cluster — CONFIRMED.**
    - `PostgresDecisionTransactionRaceTest`: 7/7 green in 3 runs (51 assertions each).
    - The test proves waiting: a `pg_stat_activity` Lock wait, and command 2 not finished during the 1-second pause.
    - Weakness: T3 asserts only `refused`, not the reason (F-R7).
    - The original probe file no longer compiles against the new port (its `HookedUnitOfWork` has no `decide`). Run in one process it would block on itself. I adapted P1/P2 so the concurrent command runs on its own connection with `lock_timeout=300ms`:
      - P1: the concurrent EndOrgan got 55P03 (blocked). CreatePosition(40) recorded. The retried EndOrgan was refused `later_fact_recorded`, and the committee is still open.
      - P2: the concurrent CreatePosition(20) got 55P03. EndOrgan recorded. The retried CreatePosition was refused `organ_ended`, there is no office, and the later term was refused `unknown_position`.
      - Before the fix both probes recorded the invalid state.
    - Governance PostgreSQL: 42/42. Full isolated cluster: 671 tests, 19695 assertions, all pass.
11. **No accepted test weakened — CONFIRMED.** The only changes to existing tests are an added `decide()` on the two test doubles. The in-memory double returns clones, so a refusal cannot leak changes. The Membership architecture-test change only adds cases and is out of scope.
12. **Unit, architecture, deptrac.**
    - Governance Organisational unit tests: 96 + 106 + 22 = 224, all pass.
    - Architecture (phpunit.xml): 395 tests, 4 failures, the same 4 listed in the evidence file (Election ×2, the legacy GovernanceRuntime ConstitutionalBoundary test, Phase_C25).
    - deptrac: 0 violations, 0 errors.
    - I did not run mutation testing; I only read the evidence summary (826 mutants, 799 killed, 17 escaped).

## 5. Findings register
None of these blocks closure.

| ID | Severity | Where | Evidence | Consequence | Needed action |
|---|---|---|---|---|---|
| F-R1 | MINOR | Position.php:49-52, Organ.php:113 docblock | Scratch probe: backdated foreign-scope office in an ended committee now answers `organ_ended`; on a live committee, `other_organisation` | One existing refusal reason changes in a corner case, against D-337(2) "existing refusals keep their reasons"; docblock inaccurate | Principal confirms that order, or move the check after the `OtherOrganisation` check and fix the docblock |
| F-R2 | MINOR | PostgresGovernanceStore.php:103-107 | P11: `decide` inside an open transaction answers `recorded` via a savepoint; caller's rollback undoes it | A future caller could get a false `recorded` | Refuse when `transactionLevel() > 0`, as the closer does |
| F-R3 | OBSERVATION | StartTenureHandler.php:62 | The term-path rule is called by the handler, not by the Position aggregate | A future term path could skip it (only legacy data is affected) | Accept as A1.9 designed it, or add an architecture guard |
| F-R4 | MINOR | GovernanceUnitOfWork.php docblock; plan A1.4(4); guide 16 | Platform registry read inside the lock; S3-1d authority-check timing risk | Both are written only in a guide, not in the plan or backlog | Amend A1 or record them, e.g. as backlog/S3-1d input |
| F-R5 | OBSERVATION | PostgresGovernanceStore::commit | `commit()` outside `decide()` still allowed | Not used in production | Optional architecture test |
| F-R6 | EVIDENCE GAP | race tests | No repository test shows the READ COMMITTED setting matters (all sessions default to it) | Removing it would not be caught | Optional test, like P8 |
| F-R7 | MINOR | PostgresDecisionTransactionRaceTest T3 | T3 asserts only `refused` | A wrong refusal reason would still pass | Assert `position_abolished` |

## 6. What I reproduced vs only read
- **Reproduced myself:**
  - Governance Organisational unit tests (224).
  - Race test, 3 runs.
  - Governance PostgreSQL suite (42).
  - Full isolated cluster (671).
  - Architecture suite (395, 4 known failures) and deptrac.
  - Adapted original probes P1/P2.
  - My own probes P3, P4, P5, P7, P8, P9, P10, P11 plus a domain reason-order probe. 9/10 PostgreSQL probes passed; P11 failed by design and shows F-R2.
  - P9: two first commands on a fresh organisation. The second waited on the head insert and was refused `id_already_used`, leaving one DecisionLog entry.
- **Only read:** the RED evidence, mutation results and verify.sh output in `docs/publicdigit/governance/evidence/2026-11-20-pbdigit389-f01/`.
- Evidence directories: probes, races (3 runs), Governance PostgreSQL and full cluster, each in a throwaway `<tmp-evidence>` folder of `scripts/testing/membership-pg.sh`.
- Probe sources: `<scratch>/f01-rereview/probe/F01ReReviewProbeTest.php` and `<scratch>/f01-rereview/unit/ReasonOrderProbeTest.php`.

## 7. Remaining risks and open decisions
- Lock and validity:
  - The S3-1d authority answer is checked outside the lock (design needed in S3-1d).
  - Registry and, later, S4 `UnitsAsAt` latency inside the lock.
  - One lock per organisation serialises all Governance commands of that organisation (accepted trade-off).
- Decisions needed:
  - Principal decision on F-R1 (refusal-reason order).
  - Keep the unrelated Membership and services-cache changes out of the F-01 commit.
  - S3-1c acceptance is the Principal's decision. This re-review does not accept anything.

## 8. `git status --short`
Before and after are byte-identical (diffed). The list (abridged) is: `M` on `.claude/sessions/2026-11-18.md`, the 7 Governance app files, `bootstrap/cache/services.php`, governance and membership guides, plan, status, TODO, backlog 355/389, roadmap, decision register, `test-presence.jsonl`, `readme-session-id.md`, `MembershipDecisionCreationTest.php`, `InMemoryGovernanceStore.php`, `RecordingPipelineTest.php`. Untracked: `.claude/plans/flickering-dazzling-pike.md`, `.claude/sessions/2026-11-20.md`, guide 16, membership guide 44, two brainstorming DUPLICATE files, the brainstorming `governence/` folder, the evidence folder `2026-11-20-pbdigit389-f01/`, and the 3 new test files. Full lists: `status-before.txt` and `status-after.txt` in the f01-rereview scratch folder.
