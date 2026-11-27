# S-6c-1 (founding step 6): independent implementation review

| | |
|---|---|
| **Story / slice** | PBDIGIT-419, slice S-6c-1 (founding step 6: documents, registrar R, bootstrap code, development delivery, the dedicated process) |
| **Reviewed** | branch `platform/s6c1-founding-step-6`, base `7cacda7e2` → `1f4961686` (code commits `6e0522d9d`, `7bb568f24`, `c984e6774`, `e81743258`, `64dcb8e03`) |
| **Specification** | S-6 plan §5 (DD-5 (2)) and §14 (Rev 2); D-433; D-427, D-428, D-430, D-432, D-166, D-148, D-244, D-288; I-TDD-02 §9.2–9.4, §4; Platform design F-02, F-03 |
| **Reviewer** | an independent reviewer subagent commissioned by Session A on 2026-11-27 at the Principal's request ("ask a subagent to review S-6c-1"). It received the code, the specification and the decisions, **not** the author's conclusions. Read-only |
| **Status of this record** | the reviewer's report, saved verbatim below (the scratch path is shortened). **It is evidence and a recommendation, not acceptance.** Acceptance is the Principal's (EP-02) |

---

## Verdict: ACCEPT WITH CHANGES

There is no blocker. I found no route that issues or delivers a code in production. The core sequence is in the right order, and the normal crash windows repair themselves, because Identity's reissue revokes earlier bootstrap claims (PostgresClaims::issueBootstrap revokes every `issued` bootstrap claim before inserting a new one). That keeps at most one valid code at a time.

Two edge-window defects are real, though. One is concurrency, which the guide gets wrong. The other is a crash followed by redemption. Neither has a test.

## Findings

| ID | Sev | file:line | Finding | Evidence / scenario | Recommended fix |
|---|---|---|---|---|---|
| S6c1-1 | **major** | <worktree>/app/Contexts/Platform/Application/WriteFoundingRecords.php:66-80; guide 16:140 | **Two concurrent step-6 runs can leave the registrar with only a revoked code, while the log says "delivered".** Nothing serialises step 6 per organisation. The guide says "the step log's primary key makes the later one fail", but that holds only when both runs start an op at the same moment. | Run1: no current op → starts A → issue(A) gives code A → pauses. Run2: current = A, undelivered → issue(A) answers already-issued → starts B → issue(B) revokes A → delivers B → marks B delivered. Run1 resumes: delivers code A, and the atomic rename **overwrites the file with the revoked A**, then marks A delivered. Current = B, delivered, so every later run returns at line 67. The registrar is stuck and step 6 can never repair it. | Take a per-organisation `pg_advisory_lock` on the central session in the child for the whole of `write()`; or re-check that `$op` is still the latest op before deliver/markDelivered. Correct the guide's limitation text and add a two-process test. |
| S6c1-2 | **major** | WriteFoundingRecords.php:72-77 | **A crash between delivery and markDelivered, followed by redemption, makes step 6 refuse forever.** | The code is delivered, then the process crashes before line 80. The registrar redeems the code. On a repeat, issue(A) answers already-issued (Identity checks the op id before it checks redemption), so the run starts B, and issue(B) is refused with `BootstrapRedeemed` (or `ReferenceBound`). Every repeat appends another undelivered op row and throws FoundingStepRefused. This contradicts "repeating the step resumes it". It is only reachable once S-6d exists, but the design is in this slice. | Treat `BootstrapRedeemed` / `ReferenceBound` on the reissue path as "complete" (stop, nothing to deliver), or have Identity tell you so. Add unit and end-to-end tests for this crash window. |
| S6c1-3 | minor | <worktree>/app/Contexts/Platform/Application/FoundingSubmission.php:23-28 | `__debugInfo` and `jsonSerialize` hide the bytes and the address, but the properties are `public readonly`. `var_export`, `serialize`, `(array)` and `get_object_vars` all expose them. I verified this by running it: var_export, serialize and the array cast each leak the address or the bytes. The unit test only checks `print_r` and `json_encode`. | D-166; I-TDD-02 §9.4; plan R-7 | Make the properties private with accessors; make `__serialize` throw; add `#[\SensitiveParameter]` to `$bytes`/`$address`/`$code` in the port and adapter signatures; extend the test. |
| S6c1-4 | minor | <worktree>/app/Contexts/Platform/Infrastructure/DevelopmentFileRegistrarCodeDelivery.php:46 | The development file stores the **address** (`address: …`) indefinitely under storage. D-433 Q-5 says "The `.test` address is used only to deliver the code and is never stored". The end-to-end test asserts that the address *is* in the file. | D-433 Q-5 | Write the organisation id and the code only, or justify keeping the address as a recorded DD-5 (2) detail. |
| S6c1-5 | minor | plan §14.5 S-6c-1 row; §14.3 | The implementation differs from the approved row in ways the §14.6a "recorded design detail" does not mention: (a) the row names `FoundOrganisation::recordFoundingRecords(TenantId, FoundingSubmission)`, but a separate `RecordFoundingRecords` class was built instead; (b) one `FoundingRecords` port (D-433 Q-4 names it) became six ports; (c) `Domain/FoundingSubmission` (§14.3) sits in Application. | D-433 Q-4; §14.5 | Record the three differences in §14.6a for the Principal (no code change needed if accepted). |
| S6c1-6 | minor | tests/Architecture (absent) | Plan R-6 promised an **architecture test** that the `OrganisationContext` binding happens only inside the dedicated process. None was added. `FoundingRecordsInDedicatedProcess` is also missing from `OrganisationRoutingDefaultConnectionTest::ORGANISATION_CODE` and from OrganisationProvisioningProcessTest's "requireFor first" rule. Today it is protected only by the runtime `requireFor` call. | plan §14.6 R-6 | Add both entries to the guards, plus a guard that only the command uses `FoundingRecordsInDedicatedProcess`. |
| S6c1-7 | minor | FoundingStep6EndToEndTest | R-7 promised "a test that the code appears only in the dedicated file". Nothing checks the child's stdout/stderr, the parent's exceptions or `storage/logs` for the code. The lock test only scans the source of one class statically. | plan R-7 | Assert that the code is absent from the child's output and from laravel.log in the end-to-end test. |
| S6c1-8 | minor | WriteFoundingRecords.php:70-79 | The claim is issued **before** the run learns whether delivery is possible. With the refusing default, or with a non-`.test` address, every run issues, revokes and reissues, adds a log row and an Identity audit row, and throws the code away. This fails closed, but it is avoidable churn. | DD-5 (2) | Check that delivery is possible and the address is acceptable before calling Identity, or add a cheap `canDeliver()` check. |
| S6c1-9 | minor | tests | Missing cases: a crash between the log write and the claim (retry answers "issued" on the same op); already-issued twice (line 76); a crash between delivery and markDelivered; a repeat with a changed submission. A changed office or date replays under the fixed key and is refused with `idempotency_key_reused`. That fails closed, but no test covers it and the operator message is opaque. Also untested: empty or malformed stdin (no codec test exists). | — | Add the unit and end-to-end cases. |
| S6c1-10 | nit | <worktree>/app/Contexts/Platform/Infrastructure/ProcessOrganisationProvisioner.php:51-57 | The error classification reads the last line of stderr **plus stdout**, and the 500-character redaction cap can cut a refusal message short. A malformed submission (`InvalidArgumentException`) or a bad date surfaces as ProvisioningFailed rather than a refusal. `0000-01-01` passes FoundingSubmission (I verified this) and then `GovernanceDays::dayOf` throws in the child, **after** the documents are filed and R is issued. | — | Validate the year range in `FoundingSubmission::of`. Consider a structured error line, e.g. a `REFUSED:` prefix. |
| S6c1-11 | nit | DevelopmentFileRegistrarCodeDelivery.php:42 | It calls `chmod 0700` on a pre-existing configured directory every time. If the directory is shared, such as /tmp, this throws or changes the directory's permissions. | — | Refuse a directory you don't own, rather than chmod-ing it. |
| S6c1-12 | nit | guide 16:136 | It says evidence "01–24", but 25 exists. Calling `RecordFoundingRecords` "the administrator's side" is fine, since no command exists (S-6c-2). | — | Fix the range. |
| S6c1-13 | observation | WriteFoundingRecords.php:67 | Once an op is marked delivered, step 6 never reissues, even if the code expired after 14 days unredeemed. A deliberate reissue path is outside D-433's scope. | — | Record a backlog item rather than extend this slice. |

**Things that check out:**
- **Gates:** the gate is re-checked in the child (the synthetic pilot and `provisioning`).
- **Production locks:**
  - EnvironmentSyntheticPilots allows only `local`/`testing`, with a strict `in_array`;
  - the development delivery's constructor throws outside `local`/`testing`;
  - the refusing default is used unless the flag is set;
  - the lock test plants a bypass for every rule L1–L6;
  - Identity's lock is the fourth gate.
- **Child-process errors:** QueryException bindings cannot reach the child's error line. GB-1's PostgresFiledDocuments sanitises its exception, IdentityUnavailable carries only the class name, and the JSON and submission errors carry no values.
- **Dedicated process:** `requireFor` runs first, the locator comes from the registry, and `finally` forgets the binding and the scoped instances and releases the connection. The step log uses the central default connection, outside any transaction.
- **Ports and adapters:** the adapters call only application commands; I found no table access. The Platform Application layer imports only its own ports and Domain. No Governance rule is duplicated: the "documents filed" check stays in Governance, which is why F6 is caught.
- **Step-log table:** the append-only and set-once trigger is correct. Concurrent starts fail closed on the PK because of `MAX+1`.
- **Scope:** nothing from S-6c-2, S-6d or S-6e was added.
- **`registrarFrom` → `GovernanceDays::dayOf(y,m,d)`** is correct for valid dates. Year 0 is the exception (S6c1-10).

## What I verified, and how
- `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Platform tests/Architecture/PlatformFoundingStep6LockTest.php tests/Architecture/PlatformIdentityBoundaryTest.php`: **OK, 197 tests, 495 assertions.**
- The same runner on ArchitectureRatchetTest, OrganisationProvisioningProcessTest and OrganisationRoutingDefaultConnectionTest: **OK, 26 tests.** The ceilings are 217/284, and the 11 baseline entries are classed "legitimate (consumer-owned port)".
- The isolated harness (pinned postgres:15 image) on FoundingStep6EndToEndTest and PostgresFoundingStepLogTest: **suite exit 0, 10 tests, 49 assertions, 1 deprecation.** Evidence is in the scratchpad directory `review-s6c1/`.
- Evidence:
  - `sha256sum -c SHA256SUMS`: all 26 entries OK;
  - `tested-diff-hash.sh 7cacda7e2 64dcb8e03` reproduces `bfe48b8c…7f19`;
  - `git diff 64dcb8e03 HEAD` touches no code roots;
  - the slice deletes and renames no files, so the `--diff-filter=M` recipe misses nothing;
  - the limitation stated in 25 (no pre-commit hash) is honest and accurate.
- I read every new and changed source file, the migration, the provider wiring, both developer guides' claims against the code, Identity's `issueBootstrap` (the revoke-on-reissue and op-id-before-redeemed order), and Governance's RecordingPipeline (same key with another fingerprint is refused).
- I probed FoundingSubmission with php -r (the var_export, serialize and array-cast leaks; year 0 accepted).

## What I could not verify
- The two concurrency and crash scenarios (S6c1-1, S6c1-2). They are reasoned from the code; I did not reproduce them, because that needs fault injection or two processes.
- Planted faults F1–F7: I read their records (19 and 20 are meaningful: F6 is caught by Governance's own check, F7 by `NotTheRoutedOrganisation`) but did not re-run them.
- The full Architecture suite against a database, and the 323-test regression run.
- Behaviour in a real `production` environment.
- Whether Ignition or other exception renderers expose the public FoundingSubmission properties in a trace.
- I did not open `developer_guide/database/08` in depth beyond its index entry.
