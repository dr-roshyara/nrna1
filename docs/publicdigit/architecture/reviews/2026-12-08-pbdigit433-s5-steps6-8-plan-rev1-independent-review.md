# PBDIGIT-433 S-5 Steps 6–8 plan, CANDIDATE Rev 1 (`4c57542c0`): independent review (P678)

- **Commissioned by:** Session A, under D-512, 2026-12-08.
- **Reviewer:** an independent, read-only subagent that did not write the plan.
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: ACCEPT WITH CONDITIONS — the plan needs a revision (Rev 2) before approval
- There is no BLOCKER. The direction is sound: test-only guards, one Organisation production fix, the PostgreSQL staging done through container overrides, no migration.
- Five MAJOR findings need fixing first.

**What the reviewer ran (read-only):**
- `OrganisationImportBoundaryTest` OK (6, 14);
- `OrganisationImportCallerTest` OK (14, 14);
- `ImportRowExecutorTest` OK (69, 2748);
- the classifier: **R2** reproduced, with the same per-path tiers;
- the worktree stayed clean.

One scratch file (`svc_before.txt`) was written to the scratchpad root instead of `review678/`.

**Not done:**
- PostgreSQL;
- the decision register's D-references;
- whether every Step 1–4 planted fault was really planted (only the P678-4 items were searched).

## Findings
| Id | Severity | Plan § | Finding (facts) | Correction |
|---|---|---|---|---|
| P678-1 | MAJOR | C.2 item 2, I | **No clock fixture exists in the PostgreSQL harness.** The organisation's `today` is `clock_timestamp()` on the routed connection (`OrganisationDatabaseClock.php:36-40`, bound at `OrganisationServiceProvider.php:79`). The only clock doubles are unit doubles. As written, 7.1 would hit its own stop condition. | Bind the `OrganisationClock` port to a fixed-instant test double via `$this->app->instance(...)` for the second run (the `PersonReferences` precedent, `ExecuteAttestedImportPostgresTest.php:336, :346`). The instant must lie inside the zone history (zone from 2026-01-10). The resend still works because S-4 answers from the idempotency key first (`DecideAndAppend.php:59-61`). Remove "existing". |
| P678-2 | MAJOR | C.2 item 3 | **Window d is mis-specified.** The parent §6.2 defines (d) as the result write failing: the run fails `own-store-failure`, and recovery rests on a–c. Every result write runs inside `ImportLock::protect`, which is one transaction (`ImportRowExecutor.php:441-444`; `PostgresImportRunLockTest.php:215`). A decorator that "lets `appendResult` commit, then throws" throws inside the transaction: the result is rolled back. The re-run then resends → `recorded`; it does not "find the result final". | Restate (d): the decorator throws on `appendResult` → `own-store-failure`, intent kept with no result → re-run → `recorded`, one membership, fact and result. "Result committed, then an exception" is a different case (an `ImportLock` decorator throwing after `protect` returns); name it separately if wanted. |
| P678-3 | MAJOR | B, C.2, H | **Parent §8 items 1–2 are not fully covered:**<br>• **The attestation through Governance's commands:** not done. The harness seeds it through a Domain `Resolution::record` (`AttestationReadsPostgresTestCase.php:97-101`). The Step 5 plan (line 509) left option (b), `RecordResolutionHandler`, "to parent step 7, if the Principal wants it"; this plan dropped it.<br>• **"C2 states them":** no Import PostgreSQL test reads Membership's C2. The end-to-end test counts `org_memberships` rows only. C2 is the published proof of "in-force members".<br>• **"Founded (S-6c-1) with its zone (S-6e)":** the harness uses `establishOrgan` and a direct zone save. | Add **J-7** (the attestation through Governance's command: in this plan, or out with a reason). Add a C2 in-force assertion, or disclose why not. State how item 1 is met, or disclose it as a fixture limit under S5G-4. |
| P678-4 | MAJOR | C.3 item 4 | **The parent §8 planted-fault list is not reconciled.** No planting record was found (evidence 01–39) for "an Organisation Domain import of a Membership type" or "a second consumer of the recorder". The first is detectable by **no** test today (the existing check covers Governance only, `OrganisationImportBoundaryTest.php:51-60`); G-CTX will be the first. | Add a table mapping every parent §8 planted fault (including the Rev 2 additions: the run state without CAS, the unlock removed) to its evidence id, or to "planted in slice x.y". Plant both Boundary faults in 6.1. |
| P678-5 | MAJOR | C.3 item 3, J-5 | **J-5 rests on a false fact.** A table-driven run failure is a *return value*: `executeRow` returns a `RunFailureReason`, then `finish(…, Failed, $stop->value)` (`ImportRowExecutor.php:244-246`). If that `end` throws, `finish` calls `$fail(OwnStoreFailure, $e)` (:465-468), and on success `$fail` rethrows `$e`, the first end's exception (:186-188). **No exception carries the original reason**, so (a)'s rationale is false. (b), "carry the reason in `ImportRunEndFailed`", applies only when the second `end` also fails (:189-192). | Restate J-5's facts and options. For example (b′): `finish` passes the table reason into the propagated exception. Or keep (a) with the correct rationale: the original reason is lost from the row and the exception, and a re-run reproduces it. |
| P678-6 | MINOR | C.1 item 3 | **G-SQL as written would fail today:** `PostgresSessionImportLock.php:42-47, 61, 81, 100` names `pg_locks`, `pg_database` and a CTE alias `k`; comments and prose contain "from the" and similar. Otherwise only `org_import_*` tables are named. | Extract from string literals only, with comments stripped. Allow-list system catalogs and `WITH x AS` CTE names. Also flag `->table(` and `DB::table(`. Keep the self-test. |
| P678-7 | MINOR | C.1 item 2 | **G-CTX is narrower than the parent** ("Organisation Domain and Application import no other context"). Today all Organisation Domain and Application files import only `Shared\Domain\ValueObjects\{TenantId, ActorId}` (plus `Ramsey\Uuid`). The existing test cannot see group `use`. | Cover all of Organisation Domain and Application. Allow only those two Shared value objects. Detect group `use` and any `App\` outside Organisation. |
| P678-8 | MINOR | C.1 item 1 | **G-INT:** the parent names the *commands*. The provider exemption is unnecessary (the names appear only in `Application/Import`) and would allow the provider to register an entry point. The routes/config clause duplicates `OrganisationImportCallerTest.php:55-78`. | Add the commands, `ImportRunLifecycle` and `PackageImportReport`; drop the provider exemption; note the routes/config part already exists. |
| P678-9 | MINOR | B, C.1 | **The parent tripwire "the executor never names `PersonReferences`" is unpinned.** `PersonReferences` is an Organisation port, so the namespace check misses it. | List the gap in §B and add the check. |
| P678-10 | MINOR | C.3 item 2, J-4 | **The J-4 (a) mapping is incomplete.** `RegisterValidation.php:72-82` produces four reasons (`invalid-shape:startDate`, `:termEnd`, `:name`, `:contactEmail`), and all four fail the CHECK. The mapping correctly belongs in the executor, since fp(V) includes the reason (`ImportFingerprints.php:21`). No Step 5 assertion breaks (:325, :390). | Map all four (or a general rule), and state the RED (e.g. a fake store asserting the CHECK pattern on `appendResult`). |
| P678-11 | MINOR | C.2 item 8 | **Two packages run sequentially fail at re-validation:** `changed-since-attestation`/`number-already-held`, not S-3's `member-number-held-by-another-record`; `held` is unreachable. The parent says "executed concurrently". | Pin the single expected outcome. Either stage an interleaving (a recorder decorator on package 1 runs package 2's handler between rows; the locks are per package, so no seam is needed), or disclose the deviation. |
| P678-12 | MINOR | C.2 item 10 | **Personal data:** the parent includes **logs**. A `QueryException` message embeds the SQL bindings. | Assert over the whole exception chain and the harness log output. |
| P678-13 | MINOR | C.2 item 4, J-2, H | **`authority-date` through the handler is unreachable by construction:**<br>• the pre-check requires today ≥ the effective and decision days (`ImportPreChecks.php:90-94`);<br>• the recording day is that same today (`ImportRowExecutor.php:348-359`);<br>• C-2 compares the same day (`AttestedMembershipAuthorityCheck.php:97-101`).<br>Evidence 39 R5X-9 names "authority-date, then a later day → recorded" and "the two-connection race (S5R-11)". The plan stages others. | In §H, mark both as deviations from the binding wording, with this evidence, for the Principal's acknowledgment. |
| P678-14 | MINOR | C.2 | **Crash windows a and b on PostgreSQL are missing.** The whole-step review asked for a–d; the parent asks for a simulated crash that "completes with no duplicates". Existing tests cover the `interrupted` marking only. | Add a and b (a `PersonReferences` decorator, no new seam), or disclose them as unit-only. |
| P678-15 | OBSERVATION | header | The EKS record is labelled "unedited in substance", and its scope line is paraphrased. The project rule (EKS-85 step 2) requires an unedited copy. | Copy it unedited. |
| P678-16 | OBSERVATION | I | `forgetInstance` removes only `instance()` bindings, not `bind()`. | Say `instance()` explicitly. |
| P678-17 | OBSERVATION | E vs D | §E lists `ImportReport.php`, which no slice edits. `PostgresImportRowStore.php` is a "possible G-SQL fix target" outside §D's table. | State that a G-SQL failure on that file is a stop. |
| P678-18 | OBSERVATION | C.3 item 4 | The "plain transaction around S-4" fault must open the transaction on the **routed** connection; on the default connection it would wrongly survive. | — |
| P678-19 | OBSERVATION | — | Step 9 will need a final matrix: every parent §6.6 and §8 item → its test and evidence id. | The 8.3 evidence produces it. |

## Parent-coverage summary
- **Already done:**
  - the S-4 handler naming, the recorder's one consumer, the S-3 tripwire, the outside-Organisation caller check;
  - the happy path and re-run;
  - the tampering trigger and the second package with the same id (`PostgresImportStoreTest.php:128, :253, :341`; `ExecuteAttestedImportPostgresTest.php:224`);
  - the conflicting attestation (`ExecuteAttestedImportPostgresTest.php:149`);
  - Identity unavailable;
  - the `interrupted` marking;
  - the planted faults recorded in evidence 01, 21 and 38.
- **Missing or mis-specified:** see P678-3, P678-4, P678-9, P678-11, P678-12, P678-14 and P678-2.

## Feasibility of the Step 7 staging
- **Window c and d decorators: feasible.** The ports are `bind`, the handler autowires the executor, and the tests resolve the handler per call, so `instance()` takes effect. A transient exception must carry a classified SQLSTATE. Window d cannot "commit, then throw" (P678-2).
- **The later-day clock:** no fixture; override `OrganisationClock` (P678-1).
- **The boundary hold: feasible.** The technique is in `ExecuteAttestedImportPostgresTest.php:76-89`. C-2 returns `boundary-not-closed` (`AttestedMembershipAuthorityCheck.php:65-68`; NOWAIT, so no deadlock). Wrap only `record()`. The mapping is `wait:authority-boundary`, released with its result.
- **`idempotency_key_conflict`: feasible.** An appended in-effect intent under the S-5 key, differing for example in the importer (the precedent `MembershipAttestedMembershipRecorderPostgresTest.php:74-83`).
- **R5X-7:** removal is impossible short of disabling triggers (migration 500200 :80-83, :107-108; the FK at :67). The "unreachable, with the trigger text" branch is expected.

## Design items
- **R53-7:** correct and minimal (a few lines). The RED is reproducible with the real classifier. No upstream catch keys on the type.
- **G-INT, G-CTX, G-SQL:** testable after P678-6 … P678-9.

## Matters for the Principal
- **J-1 (a):** agree.
- **J-2 (a):** agree, recording the unreachability and the R5X-9 deviation.
- **J-3 (a):** agree.
- **J-4 (a):** agree, once all four reasons are covered.
- **J-5:** cannot be decided on Rev 1's facts; corrected options first.
- **J-6 (a):** agree.
- **Missing:**
  - **J-7:** the Governance-command attestation and the C2 read;
  - acknowledgment of the R5X-9 and S5R-11 deviations;
  - the sequential-versus-concurrent two-package case.
- **Nothing here implies anything** about Steps 6–9, acceptance, merge, push or production use.
