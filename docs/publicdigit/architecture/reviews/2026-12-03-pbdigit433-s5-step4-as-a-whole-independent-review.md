> Fresh, independent, read-only review of S-5 Step 4 as a whole (slices 4.1–4.5), commissioned by the Principal on 2026-12-03. The reviewer returned it as text. Session A saved it below this note without changes, except for removing the hand-back indentation. It accepts and authorises nothing.

# Independent review of PBDIGIT-433 S-5 Step 4 as a whole (slices 4.1–4.5)

**Reviewer:** an independent reviewer, read-only, commissioned 2026-12-03. I wrote none of this code. I accept nothing and authorise nothing; accepting Step 4 is the Principal's decision.

## 1. Verdict: ACCEPT WITH CONDITIONS

Step 4 as built at `c333484d0` matches plan Rev 2.3 §C–§F, the D-473 gate decisions and the later clarifications (D-474, D-477, D-478). I found no undisclosed deviation in production code.

- **Business rules hold in the code and are pinned by tests that discriminate:**
  - pre-check order with early stop;
  - R42-5 at both hand-offs (GB-4 and the date check get the exact part C-1 returned);
  - `today` read once;
  - a refused attempt is recorded inside `protect` with `RunInputs`;
  - a pass opens no run;
  - a malformed package id is refused before the lock; a well-formed unknown id gives `package-unknown` and nothing is recorded;
  - failures propagate;
  - the `cases()` exhaustiveness tests carry pinned counts (3, 3, 4).
- **Boundaries hold:** Domain and Application are free of Illuminate and Governance, there is no `gov_` table in Organisation, and nothing outside Organisation calls S-5.
- **Migration 500500 is correct** and does not weaken the Step 3 trigger.
- **My reruns reproduce evidence 26's figures:** unit 569/1225, Architecture 0 failures with 72 errors that all carry 08006, and Organisation PostgreSQL 198/757.

**The one condition is a records defect.** The story's Step 4 checklist still reads "[ ] Slices 4.4–4.5 (**not authorised**)". That contradicts the story's own status header, and it contradicts evidence 26 §H, which says the records were consolidated and verified consistent. Nothing technical blocks Step 4.

## 2. Scope, commits, worktree and index state

- **Worktree HEAD:** `c333484d057fb901b47c0ccefad604b6fb1a44c8`, as the commission expected.
- **Range `404eb2dcd..c333484d0`:** 11 commits, all Step 4 and all by the same author: `4ebb12341`, `cee20ba3e`, `8ca004a28`, `f4930dce3`, `dff3be8e4`, `3b30d0fdf`, `14d905870`, `930cfc2d2`, `3a86e4116`, `a69f153a2`, `c333484d0`. None is foreign. `c333484d0` changes only guide 11, its index, evidence 26 and `SHA256SUMS`; no production change.
- **Size:** 49 files changed (37 added, 12 modified). Of these, 19 are production files (13 added, 6 modified).
- **Before the reruns:** the worktree was clean (`git status --porcelain` printed nothing).
- **After the reruns:** the only change is ` M bootstrap/cache/services.php`, rewritten by the test runs as expected. I did not restore it. HEAD is unchanged, and nothing is staged or committed.
- **Main tree:** I only read it. Its pre-existing uncommitted changes were left alone. The uncommitted DEVELOPMENT-STATUS hunk is the auto §0 block (HEAD/commits/next-free), which is out of scope.
- **EKS:** I received no EKS instruction, briefing or hook input during this review.

## 3. Findings by question

### Q1. Does Step 4 conform to the plan?
- **§C types and reasons: VERIFIED** (I read the code).
  - `AttestedPart` (Domain) holds the citation as plain strings, the six fields byte for byte, and `CalendarDate` dates.
  - `PreCheckRefusal` has the nine reasons, and `retryable()` matches the §C table exactly.
  - `CitedPartAnswer` and `PackageAttestationsList` admit only the two listed reasons. The `none/consistent/conflicting/unknown` form is the approved D-474 clarification 1.
- **`RunInputs::isRunInputValue`: VERIFIED.** It uses `'/[^ \t\n\x0B\f\r]/u'`, checks `=== 1` and refuses NUL. It is the only PHP home of the rule: the command builds `RunInputs` rather than repeating the rule.
- **`RegisterPackage::isPackageId`: VERIFIED.** It reuses the existing `self::ID` constant, and `submit` is unchanged.
- **§D, §E and §F: VERIFIED.** See Q2 and Q4.
- **G1: VERIFIED** (diff and ratchet). Exactly the 7 entries were added to `published-language.json`. The ceilings are still 219/286 (`ArchitectureRatchetTest.php:49,59`; the file is untouched in the range).
- **G2b: VERIFIED** (diff).
  - The Step 3 test edits are exactly the 21 call sites (17 + 4), plus `FakeImportRunStore::open`, plus the raw INSERT gaining three columns. Every expected SQLSTATE and message is unchanged.
  - The S5S3F-6 change is the single `useReadPdo: false` argument.
- **G3–G5: VERIFIED.** See Q2.
- **G6: VERIFIED** (read). `AttestationReadsPostgresTestCase` seeds through Governance's Domain and Infrastructure store, with `StubRecordingAuthority` and `InMemoryUnitsAsAt`. Each seed is confirmed through the real C-1, and all of it stays under `tests/`.
- **G7: VERIFIED** (diff against parent §10).
  - The 13 added files are the 8 enumerated types, migration 500500, and 4 files parent §10 names (`AttestationReads`, `GovernanceAttestationReads`, `ExecuteAttestedImport(+Handler)`).
  - The 6 modified files are the 4 Step 3 run files, `RegisterPackage` and the provider.
  - The architecture test files carry the names parent §10 gives them.
- **Disclosed deviations, all approved:** the `PackageAttestationsList` form, unit-only range ends (D-474/2), the extra G6 test techniques (D-474/3) and public static mapping methods for the `cases()` tests.
- **Undisclosed deviation in production code:** none found.

### Q2. Business rules
- **Order and early stop: VERIFIED** (code at `ExecuteAttestedImportHandler.php:59–94`, plus tests). The sequence is: `find` (only `ImportStoreIntegrityFailure` from `find` becomes `package-integrity`, line 61–65) → null gives `package-unknown` → unparseable reference date gives `package-integrity` → C-1 → GB-4 → `today` → dates. The tests `test_a_c1_refusal_stops…`, `test_a_gb4_refusal_stops…` and `test_order_across_stages…` assert the read-call lists and the clock count.
- **R42-5: VERIFIED** (code at lines 80, 82, 88, 93, plus two tests that discriminate by construction).
  - In the GB-4 test, a listed part with the same citation but another snapshot fingerprint must refuse. A handler that took the listed part would compare it with itself and pass.
  - In the dates test, the listed part's effective date is 2099. The run must pass, and `assertSame($c1, $result->attested)` checks it is the very same instance.
- **`today` read once: VERIFIED** (one `today()` call; `clock->calls === 1` asserted on a pass and on a date refusal).
- **Refusal recorded with `RunInputs` inside `protect`: VERIFIED.**
  - Code: `refuse()` → `ImportRunLifecycle::open` → `protect`.
  - Unit tests assert `protected = true` and the command's inputs.
  - The PostgreSQL tests read `importer`, `resolution_ref` and `part_ref` back from the table.
- **A pass opens no run: VERIFIED** (unit `opened === []`; PostgreSQL `runRows() === []`).
- **Malformed id refused before the lock: VERIFIED.** The command's constructor throws, so the handler is never reached; the test asserts `acquired === 0`.
- **Well-formed unknown id: VERIFIED** by a unit test (lock acquired and released, no row) and the PostgreSQL test `test_a_well_formed_package_never_submitted…`.
- **Exceptions propagate: VERIFIED.** Seven named cases plus the rejected run write and the lost lock. Each asserts that no run was recorded and the lock was released once. The rejected-write fake is one-shot, which would expose a handler that retried.
- **Exhaustive enum mappings: VERIFIED.** `CalendarRefusal` (3), `RegisterAttestationOutcome` (3) and `PackageAttestationsOutcome` (4) each have a `cases()` test with a pinned count. The `default` arms are unreachable today and no test claims to exercise them, as M2 requires.
- **Governance reasons outside the listed two fail closed: VERIFIED.** A Governance `KnowledgeState` reason such as `history-not-kept` gives `AttestationAnswerUnexpected` (unit tests).

### Q3. DDD and hexagonal boundaries
- **Domain/Import: VERIFIED** by grep. It imports nothing outside Organisation.
- **Application/Import (including Ports): VERIFIED** by grep. Outside Organisation it imports only `Shared\…\{ActorId, TenantId}` and `Ramsey\Uuid\Uuid`. There is no Illuminate, Governance or Platform import.
- **Governance is reached only from `Infrastructure/Import/GovernanceAttestationReads.php`: VERIFIED** by grep. The only other Governance import in Organisation is the pre-Step 4 Calendar adapter.
  - The adapter imports only Governance's published language: C-1, GB-4, their answers and outcomes, `PackageAttestation` and `GovernanceDays`.
  - It translates every answer into `CitedPartAnswer`, `PackageAttestationsList`, `AttestedPart` and `CalendarDate`. No Governance type crosses the port.
  - It fails closed on unlisted reasons and on an incomplete Found.
  - I judge it a genuine translating anti-corruption layer.
- **No cross-context persistence in production: VERIFIED.** `grep -rn gov_ app/Contexts/Organisation` finds nothing. Governance persistence is touched only in `tests/` under G6.
- **No production caller outside Organisation: VERIFIED.** A grep over `app routes config database` for the S-5 type names finds nothing outside Organisation, and `OrganisationImportCallerTest` guards it.

### Q4. Persistence (migration 500500)
- **The never-NULL CHECK: VERIFIED BY REASONING** (read) **and by the PostgreSQL rerun.** It is the plan's predicate verbatim. A NULL column makes its own `IS NOT NULL` term false, so the CHECK is never NULL.
- **SQL string form: VERIFIED** (read). It is a nowdoc, a standard-conforming string, and not an E-string.
- **Trigger: VERIFIED** (diff against 500400's function).
  - The INSERT branch checks state first, then requires the inputs.
  - The UPDATE branch adds the exact comparison `(NEW.x IS NULL) <> (OLD.x IS NULL) OR NEW.x <> OLD.x`. For NULL → NULL that expression is NULL, so the IF does not raise and legacy rows can still be interrupted. For NULL → value it is TRUE.
  - Every other line of the function is byte-identical to 500400, so the Step 3 trigger is not weakened.
- **`down()` refuses: VERIFIED.** The migration is forward-only.
- **Real-PostgreSQL behaviour** (the trigger fires before the CHECK; the ARE `\v` is the vertical tab): **VERIFIED by my rerun** of `PostgresImportRunInputsTest` and the lock test inside the 198/757 green run, on server 15.19.

### Q5. Test quality
- **The tests discriminate: VERIFIED BY REASONING.** I replanted no faults. The R42-5 pair, the order tests, the one-shot rejected write, the `protect`-tracking fakes and the F1 discipline (each identity UPDATE is paired with a valid transition) each fail under the corresponding wrong implementation. The F2 per-case transaction discipline is implemented as D-478 requires.
- **GREEN-at-once cases are declared: VERIFIED** from evidence 19, 25 and 26 §D. They are C1, the caller test, F-1 and S5S3F-6.
- **RED was genuine:** NOT VERIFIED independently. I could not replay historical runs, so this rests on the recorded evidence, which is internally consistent.
- **Known evidence limitation:** OBS-1 (K2's command-test count is an inference) is carried correctly.

### Q6. Accuracy of evidence 26
- **`sha256sum -c SHA256SUMS`: VERIFIED** — 26/26 OK.
- **§B (commits and decisions): VERIFIED** against `git log`. "No foreign commit" is true.
- **§C: VERIFIED** for unit, Architecture and Organisation PostgreSQL by my reruns, which give identical figures. I did not rerun the full default suite (815 tests, 15 baseline failures), so that figure is NOT VERIFIED by me.
- **§E hash table: VERIFIED** for all 19 files. Each current hash prefix appears in the evidence files cited, at the last-change commit stated. Most evidence records only 8–16 hex characters, so "matches" holds at prefix level for 17 files and at full length for 2. I do not count this as an overstatement, but it should be described as a prefix match.
- **§F: VERIFIED** (my greps reproduce each claim).
- **§G: VERIFIED** against the 4.4 review and the verification report. The O-3 entry shortens the review's text and leaves out its order-test clause; this is cosmetic.
- **§H: OVERSTATED IN ONE POINT.** It says the story was consolidated and records were "verified consistent". The story's checklist line 54 still reads "[ ] Slices 4.4–4.5 (**not authorised**)" (MINOR M-1 below).

### Q7. Consistency of the records
- **Consistent, and none of them claims Step 4 accepted or Step 5 authorised:**
  - the story's status header;
  - plan Progress;
  - DEVELOPMENT-STATUS rows 83 and 199 and the Step 4 checklist line (the stale O-7 fragment is gone);
  - roadmap FWJ-S5;
  - the TODO row for PBDIGIT-433;
  - the top entry of `CONTEXT-publicdigit`.
- **Exception:** the story's checklist line 54 is stale (M-1).
- **Minor staleness, not contradictions:**
  - The plan header (line 3) still reads "Slice 4.1 only is authorised". This is historical approval text; Progress is current.
  - The DEVELOPMENT-STATUS "Last updated (manual sections)" cell still says 2026-11-30.

### Q8. Readiness for Step 5
**Nothing in Step 4 blocks Step 5.** Step 5's own plan must pick up the following:
- **O-2:** `handle()` drops `LockedRun::$release`; the Step 5 report has to decide whether to surface it.
- **G6 fixture redecision:** C-2 depends on how the competence evaluation was produced.
- **S4R-12:** run inputs cannot be read back through the port (`ImportRunRecord` and `runs()` do not carry them); the §6.8 report must not assume them.
- **Same-lock handover:** Step 5 continues inside the existing `underLock` body, so the handler's private `preCheck` path has to be extended rather than wrapped. Its first write is `open(Running, inputs)` through `protect`, with `ImportLockLost` meaning nothing executes.
- **`today` per intent:** Step 5 captures `today()` at each intent (Q-S5-6 (d)). The `today` inside `pre-checks-passed` serves the date checks only.
- **"Found is not authority":** C-2 is Step 5's concern.
- **Carried items:** PBDIGIT-439 (NUL at the Domain boundary), S5S3-13, the assertion-count variance and the id pattern repeated in four places.

## 4. Reruns
All runs were in the worktree, with outputs kept in `<scratch>/s4review/`.

| Command | Exit | Tests | Assertions | Passed | Failed | Errors | Skipped | Notes |
|---|---|---|---|---|---|---|---|---|
| `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation` | 0 | 569 | 1225 | 569 | 0 | 0 | 0 | |
| the same, `tests/Unit/Contexts/Organisation/Import` | 0 | 407 | 761 | 407 | 0 | 0 | 0 | |
| `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | 2 | 487 | 2896 | 414 executed and passed | 0 | 72 | 1 | All 72 error blocks contain SQLSTATE[08006]; they **did not run** and are not counted as passed. None is an OrganisationImport or ratchet test. Deprecations 4, PHPUnit deprecations 5. |
| harness `scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation` (pinned image) | 0 (suite exit 0) | 198 | 757 | 198 | 0 | 0 | 0 | Server 15.19; "OK, but there were issues!" (1 deprecation); 6m30s |
| full default suite | not run | — | — | — | — | — | — | Optional; not rerun, so evidence 26's 815/15 is not independently verified |

## 5. Findings

- **M-1 (MINOR, records):**
  - **Where:** `docs/publicdigit/backlog/PBDIGIT-433-s5-thin-organisation-import-coordinator.md:54` reads "- [ ] Slices 4.4–4.5 (**not authorised**)".
  - **Why it matters:** the same file's status header (line 3) says 4.4 is closed (D-484) and 4.5 is done (D-485). Evidence 26 §H also claims the story was consolidated and verified consistent.
  - **Proposed condition:** replace line 54 with checked 4.4 and 4.5 entries matching the header, and correct evidence 26 §H in a later evidence note (or say there that the claim was incomplete), without rewriting evidence 26.
- **O-1 (OBSERVATION):** evidence 26 §E says "match" where most recorded hashes are 8–16-character prefixes. It should say "prefix match", or full hashes should be recorded from Step 5 on.
- **O-2 (OBSERVATION):** the plan header (line 3) still reads "Slice 4.1 only is authorised", and the DEVELOPMENT-STATUS "Last updated (manual sections)" cell still says 2026-11-30. These are stale, not contradictory.
- **O-3 (OBSERVATION):** the concurrent PostgreSQL case is a same-session re-acquire (D-483 O-5). It is disclosed, and cross-process exclusion is proved by the Step 3 lock tests.
- **O-4 (OBSERVATION):** when C-1 returns Found but GB-4 returns None, the result is `conflicting-attestations`, which is non-retryable. This conforms to the plan (§C: "absent from the list (including None)"). Step 5 or the report may want to word this case so it is not read as a genuine conflict.
- **No BLOCKER and no MAJOR.**

## 6. Decisions for the Principal
1. Whether to accept Step 4 as a whole (D-486 envisaged), and whether M-1 must be fixed first or can be a condition.
2. Whether to require the optional full default suite to be rerun independently, since I did not rerun it.
3. Whether, and when, to authorise drafting the Step 5 EP-01 plan. It must carry O-2 (the dropped release outcome), the G6 fixture redecision, S4R-12, the same-lock handover, `today` per intent and the "found is not authority" / C-2 work.
4. Whether evidence from Step 5 on should record full file hashes (O-1).
