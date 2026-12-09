# PBDIGIT-433 S-5 Step 9: independent implementation review (D-530, review only)

- **Commissioned by:** Session A, 2026-12-09, under D-530: ChatGPT's commission with three refinements (a top-down reading order; the isolated harness allowed; Session A saves the report).
- **Reviewer:** a fresh, independent, read-only subagent that wrote none of S-5.
- **Object:** worktree `organisation/s5-thin-import-coordinator` HEAD `ed39d52129d8ee5edd6e2abaf04a81fb9c08dcf1` (branch point `331270ee6`; 67 commits; 217 files); main tree `26e060d11`.
- **Report:** saved below in substance. Session A added only this header and the note at the end of §6.
- **The Principal decides.**

Engineering briefing: skipped — read-only review (D-530), not a product change. The reviewer ran no EKS tool. The EKS briefings recorded in the S-5 plans (`d3463541…` refused; `6aec3cbf…` from the non-authoritative Membership pilot; `ff4529f0…` Organisation) were read only, and no conclusion rests on them (the reviewer's addendum, answering the Principal's question "are you getting help from eks?").

## 1. Executive decision
**ACCEPT WITH CONDITIONS.** The conditions are about records and evidence. No verified defect in S-5's own code blocks acceptance **for development and test (D-455 scope)**. Production readiness is separate: real data needs the retention/erasure decision, PBDIGIT-444, and an authorisation design for any entry point. The reviewer's full-suite run did not finish before handback.

## 2. The state reviewed
- **Worktree:** clean at the start. After the reviewer's runs, `bootstrap/cache/services.php` was modified (Session A has restored it). Nothing else changed.
- **Main tree:** untouched; no tests were run there.

## 3. Scope and inventory
- **Production, all in Organisation:**
  - `Domain/Import` (17 files), `Application/Import` (24 plus 24 ports), `Infrastructure/Import` (22, including `Jcs/`);
  - 4 organisation migrations (500300–500600);
  - bindings in `OrganisationServiceProvider`.
- **Other contexts:** zero changes in S-3 People production code, Membership, Governance, Identity and Platform (verified by diff).
- **One out-of-story chore:** EKS-119 `inject-context.sh` (`e97f3612d`, declared as having no story).
- **Tests:**
  - Unit Import: 563 tests;
  - Feature Import (PostgreSQL): 15 files;
  - Architecture: `OrganisationImportCallerTest`, `OrganisationImportBoundaryTest`, plus edits to 3 tripwires and the published-language baseline (12 entries).
- **Documentation:** guides 06–13; evidence 01–56.

## 4. Architecture and DDD
- **Ownership holds:**
  - Organisation owns P, V, runs, intents, results and the report, in its own database, bound to `organisation_identity`;
  - Membership is written only through S-4's published command (the adapter);
  - Identity is reached only through S-3 (tripwire T3);
  - Governance is read only through C-1 and GB-4.
- **Domain and Application import no other context** apart from Shared `TenantId` and `ActorId` (G-CTX). Day conversion happens only in Infrastructure, through `GovernanceDays`.
- **The S-4 adapter** reads `RefusalReason` by `->value`, with the exhaustiveness pins (49 and 9).
- **`MembershipLedgerIsolationTest:41`** allows the recorder file as a whole (D-495, pending PBDIGIT-398). Accepted, but weaker than a per-symbol rule.
- **The integrity chain is sound:**
  - fp(P) and fp(V) are recomputed on `find` and before `save`;
  - the six fields are compared by exact equality;
  - only V's Importable rows are iterated.
- **JCS** is a typed tree, sorted with `strcmp`; it never substitutes invalid UTF-8. **UUIDv5** uses a fixed namespace and length-prefixed names.

## 5. Implementation and security
- **Lock:** a session advisory lock on the routed write connection. `protect` proves the lock first inside its transaction and re-checks the pid, txid and lock before commit; a failed rollback disconnects; release runs in `finally`. The premise tests prove that a lost session is silent to Laravel.
- **Lifecycle:** compare-and-set `end`; a trigger allows only running → terminal; a partial unique index allows one running run; stale runs are interrupted under the lock.
- **Intents and results:**
  - first writer wins (`ON CONFLICT … DO NOTHING`, then a re-read);
  - immutable apart from a single release; results append-only;
  - the fingerprint is re-asserted before every send;
  - a release only happens together with a result;
  - no exception releases an intent;
  - windows a–d are covered on PostgreSQL.
- **Exception policy:** fail closed. Only class 08, 40001, 40P01, 55P03 and 57014 are transient.
- **Entry points:** no `app/`, `routes/` or `config/` caller (grep; T5 and G-INT). **No authorisation of the triggering actor**: the importer is an opaque `ActorId` (D-387), and authority rests on C-2 inside S-4. Acceptable with no entry point; a precondition for any future one.
- **Data exposure:** the report carries no name or e-mail. The stored package keeps names and e-mails permanently, and triggers forbid erasure: the disclosed premise (S5P-15, caveat E), synthetic data only.

## 6. Tests and regression (the reviewer's own runs)
| Run | Result | Compared with |
|---|---|---|
| Unit `Organisation/Import` | OK 563 / 3891 | — |
| Unit `Organisation/People` | OK 61 / 178 | — |
| Unit `Organisation` | OK 729 / 4363 | = evidence 55 §C |
| Harness `tests/Feature/Contexts/Organisation` at `ed39d5212` | 249 / 1120, `suite.exit` 0 | = evidence 55 R8-1 |
| Architecture | 541 / 2964, 72 errors (08006), Skipped 1 | the failing-name sha256 `e72a257a…be3b` = evidence 56 |
| Harness, full suite | **NOT FINISHED** at handback | — |

**The unfinished run:** its progress line showed a block of `E` from about test 715 onward, which B0 does not show at that point. The cause is not established, and the reviewer says it must not be read as a regression or as a pass.

**Not run:** the Membership, Governance, Identity and Platform unit directories.

**Interpretation:**
- Evidence 56's equal hashes prove only identical failing-name sets.
- The raw logs are not durable.
- Organisation's PostgreSQL tests run only when their directory is named.

**Test quality:** high. The weaknesses are the evidence 54/55 deviations.

*Session A note (not the reviewer's):* the run's `suite.txt` stopped growing at 07:04, with no `suite.exit` and no harness process left. The run was cut off, not completed. Session A re-runs the full suite (condition 1); its result is recorded separately.

## 7. Mandatory assessments
**PBDIGIT-444**
- **Origin:** `PostgresPersonRecordRepository.php:120-121` chains a `QueryException`, whose message interpolates every binding (`QueryException::formatMessage`).
- **Propagation:** not caught by `ReferenceCompletion` or `RecordPersonHandler`. The executor's `external()` classifies it Fatal, ends the run `failed/unexpected-exception` and rethrows the original chain, which leaves the handler.
- **Demonstrated** (the reviewer's scratch probe in the isolated harness, a staged Identity fault returning an R already held):
  - the chain is `PersonRecordIntegrityFailure → UniqueConstraintViolationException → PDOException`;
  - **the e-mail is in the chain: YES; the name: no** (the UPDATE path in `ReferenceCompletion`).
- **Hypothetical:** the trigger needs Identity to issue a duplicate R, or a unique rule S-3 does not know. The INSERT path (name and e-mail) is reachable by the same mechanism.
- **Same mechanism, also found:**
  - `RecordPersonHandler.php:78` (an unexplained `PersonRecordConflict`);
  - **S-5's own `PostgresImportStore::save`**, which wraps any database error during the row INSERTs (e.g. a lost connection) in `ImportStoreUnavailable` or `ImportStoreIntegrityFailure` with the `QueryException` (name, e-mail) as previous. That path is reachable by any database failure.
- **Exposure boundary today:** no `app/`, `routes/` or `config/` caller, so the chain ends at PHPUnit output. S-5 logs nothing, the report stores enum strings, and no column stores exception text.
- **Controls:** they **constrain** it (no entry point; synthetic data). They do not **prevent** it, and the P7c test does not detect it.
- **Verdict:** not a breach. It must be resolved before any production entry point, logger or exception reporter.

**PBDIGIT-443**
- OPEN, and correctly described: `ImportReport::of` makes 4–5 reads with no shared snapshot.
- `PostgresImportRunStore::runs()` reads on the default PDO, unlike the other reads (`useReadPdo: false`). Today there is no read/write split.
- Consistent when no run holds the lock.
- Low relevance to acceptance (read-only, no consumer, documented). **Non-blocking**; a named limit.

**R8-4**
- Remains **unexplained**.
- B0 `9229c4afd` is an ancestor of the branch point, with no `app/`, `database/`, `config/` or `composer.lock` change between them. The suite files, configuration and bootstrap are identical. B0 ran on the main tree with its uncommitted state.
- So the difference comes from S-5's own changes (its migrations and bindings run during the suite) or from the environment; neither is established.
- It does not affect the Organisation results. It weakens only "identical full-suite behaviour".

**R8-9** (from the Step 8 review and evidence 55 §D)
- The shape rules come from People value objects under an unchanged `organisation-import/v1`.
- **Added consequence, verified by reading:**
  - a row with a **kept intent** skips re-validation but still calls `RecordPerson`;
  - `RecordPersonHandler` checks shape **before** its replay lookup;
  - so a stricter People rule makes step a return `invalid-input`, which is `fail:integrity`;
  - every later run then fails the same way, and the package's other rows are blocked;
  - after window c, the row is `outcome-unknown` for good.
- Hypothetical; an input to the versioning rule.

## 8. Evidence 54/55 deviations
- **Confirmed:**
  - U1: typed construction;
  - U9/P3c: proven on PostgreSQL (F83-S);
  - V2: proven by the generic fail-closed rule (`external()` plus the classifier send every non-database exception to Fatal);
  - P2a: `ImportStore::save`, `validate($p, [])`, `seedAttestation`;
  - P4b: in-process;
  - R1: Architecture compared only on the worktree; the reviewer did not run the main tree either, to avoid overwriting another session's `services.php`;
  - T7: a heuristic.
- **Corrections hold:** the R8-1 withdrawal; U21/F15 covered; People 61.
- **New:** parent plan §6.5 promises "a test guard refuses non-`.test` addresses in the S-5 tests". No such guard exists, and it is untracked. All e-mails in the Organisation tests end in `.test` today, but nothing enforces it.

## 9. Findings register
| ID | Severity | Blocking | Category | Reference | Finding | Action | Status |
|---|---|---|---|---|---|---|---|
| S9-1 | MAJOR (production) / MINOR (dev-test) | no for dev-test; yes before any entry point or real data | verified exposure path | `PostgresPersonRecordRepository.php:120-121`, `ImportRowExecutor::external`, the probe | The PBDIGIT-444 chain is demonstrated on the real path: the e-mail is in it. | Keep it as a named limit; add the probe's result to PBDIGIT-444. | known, now demonstrated |
| S9-2 | MINOR | no | design weakness | `PostgresImportStore::save`; `RecordPersonHandler.php:78` | S-5's submission store, and S-3's unexplained conflict, chain `QueryException`s carrying name and e-mail. | Extend PBDIGIT-444's scope, or open a backlog item. | **new** |
| S9-3 | MINOR | no | plan deviation | parent §6.5 | The promised `.test`-only test guard does not exist and is untracked. | Record it as a deviation, or add it later under its own GO. | **new** |
| S9-4 | OBSERVATION | no | accepted limitation | `ImportRowExecutor::external`; `ImportLockSessionPremiseTest:133` | External S-3 and S-4 calls are not lock-proven. After a silent reconnect, external writes can continue until the next protected write raises `ImportLockLost`. Safety rests on idempotency. Not disclosed anywhere. | Disclose it in guide 12 or 13. | **new** |
| S9-5 | OBSERVATION | no | later work | R8-9 | A stricter People rule can permanently fail the runs of a package with kept intents. | Record it with R8-9. | **new** |
| S9-6 | OBSERVATION | no | later work | `ExecuteAttestedImportHandler` | No authorisation of the triggering actor (D-387, D-455). | A precondition of any entry point. | new as a condition |
| S9-7 | MINOR | no | missing evidence | §6 | The full-suite run is incomplete; its errors are unexplained; R8-4 is open. | Session A completes it and compares. | **new** |
| S9-8 | OBSERVATION | no | hygiene | `PostgresImportRunStore::runs()` | Reads on the default PDO. | Fold into PBDIGIT-443. | new |

Re-verified as recorded: PBDIGIT-443; R5X-6; the two reason spellings; the evidence 54 deviations; the D-495 file-level allowance.

## 10. Limitations
- **Not reproduced:**
  - the planted faults (the evidence hashes were relied on);
  - the other contexts' unit runs;
  - the main-tree Architecture comparison;
  - the full suite.
- **Verified by reading only:** the JCS bytes, and the Governance and Membership behaviour S-5 relies on.
- **Not verified:** the deployment precondition that the lock premise holds (a direct or session-pooled connection, never transaction pooling).
- The raw logs are not durable.

## 11. Conditions before Principal acceptance
1. **The full-suite result:** completed or re-run, with the count, the failing names and the assertion count recorded against B0 and `fullpg-now.txt`. If the `E` block is real and not environmental: **stop**.
2. **PBDIGIT-444:** the probe result added, and the scope extended (or a new item) for S9-2. It stays a named limit: "no production entry point, logger or exception reporter before resolution".
3. **S9-3, S9-4, S9-5:** recorded as limits or deviations, with the D-529 (3) list.
4. **The production gates restated as acceptance limits:** synthetic data only; the retention/erasure decision; entry-point authorisation (S9-6); the connection-pooling premise.

## 12. Not authorised by this review
Acceptance, merge, push, deployment, production migration, and any code, test, plan or evidence change remain separate Principal decisions.
