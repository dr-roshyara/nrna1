# Independent Principal Review: S-5 Step 5, Slice 5.2 (recorder adapter), commit `f7890b8ac`

*Commissioned by Session A on the ChatGPT-drafted "Independent Principal Review: S-5 Step 5, Slice 5.2" instruction (2026-12-03). The scope names `MembershipLedgerIsolationTest` (D-495) explicitly. The reviewer returned the report as text; restoring the test-generated `bootstrap/cache/services.php` was the only permitted change. Fresh-context, read-only review agent. Saved verbatim below; not committed; no finding acted on.*

---

## 1. Scope and exact commit
- **Worktree:** `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5`, branch `organisation/s5-thin-import-coordinator`. `git worktree list` confirms it.
- **Commit:** HEAD = `f7890b8ac109e67b8bfa315ae844b95011589a61`; parent `ec1c95e56` (slice 5.1 closed, D-493).
- **Worktree state:**
  - Before: `git status --short` was empty (clean).
  - During: the test runs dirtied `bootstrap/cache/services.php`, as expected.
  - After: I restored it with `git -C <worktree> checkout -- bootstrap/cache/services.php`, and status is empty again.
  - No other file was modified, and nothing was written or committed in either tree.
  - No harness containers are left running.
- **Main tree:** HEAD is now `c59834a8c`, which differs from the session's `90cafdcd3` snapshot (other sessions' work). I did not touch it.

## 2. Governing decisions and sources inspected
- **Plan** `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md` (main tree, Rev 1.4.1). Sections read: §C.2 step c, §C.3 (the `recorderFingerprint` freeze), §C.4, §G (Adapter; Adapter against the real S-4 and Governance (5.2); Fixture S5G-4; planted faults), §H row 5.2, §J (stop conditions, risks), Progress, and the "Slice 5.2 preparation" notes.
  - The header still says "Slice 5.1 ONLY is authorised". I treated that as historical, as instructed.
- **Decision register:** D-489 (S5G-1 +5 types, S5G-4 (a′), S5G-6, S5G-8), D-494 (§11.291) and D-495 (§11.292).
- **Slice material:** the commit, evidence 30, `SHA256SUMS`, guide 12 part 2 and index row 12.
- **S-4 sources:**
  - `RecordAttestedMembership.php`: `fingerprint()` uses `get_object_vars` minus `idempotencyKey`, with the citation expanded, so it includes `tenantId`.
  - `CommandOutcome.php`: private constructor with exactly three factory forms.
  - `ApplicationRefusal.php`: 9 cases.
  - `RecordAttestedMembershipHandler.php`, `AttestedCitation.php`.
  - `MembershipServiceProvider.php:136-145`: the contextual `AuthorityCheckPort` → `GovernanceAttestedMembershipAuthority` binding for this handler only.
  - `GovernanceDays.php`.
- **Organisation sources:** `RowIntent`, `IsoDate`, `AttestationReadsPostgresTestCase`, `ImportPostgresTestCase`, `MembershipSourceScan`, `ArchitectureRatchet` (A-3).
- No source was missing. No source conflict blocked the review.

## 3. File-by-file scope verification (13 paths in the commit)

| Path | §H / decision | Verdict |
|---|---|---|
| `Application/Import/Ports/AttestedMembershipRecorder.php` (new) | §H; D-494 (1) signature | in scope |
| `Application/Import/Ports/RecorderAnswer.php` (new) | §H | in scope |
| `Infrastructure/Import/MembershipAttestedMembershipRecorder.php` (new) | §H | in scope |
| `Infrastructure/OrganisationServiceProvider.php` (+1 binding, +2 use lines, docblock line) | §H | in scope |
| `tests/Unit/.../MembershipAttestedMembershipRecorderTest.php` (new, 12 tests) | §H | in scope |
| `tests/Feature/.../MembershipAttestedMembershipRecorderPostgresTest.php` (new, 6 tests) | §H | in scope |
| `tests/Architecture/baselines/published-language.json` (+5) | §H; S5G-1 | in scope; exactly the five S5G-1 types |
| `tests/Architecture/MembershipAttestedRecordingCallerTest.php` (+1 entry) | §H | in scope |
| `tests/Architecture/MembershipLedgerIsolationTest.php` (+1 entry) | **D-495** (disclosed §H extension) | in scope by D-495 |
| `developer_guide/organisation/12_…md`, `00_index.md` | Definition of Done (guide) | documentation; expected |
| evidence `30-step5-slice5-2-recorder.md`, `SHA256SUMS` (+1 line) | evidence | expected |

- `git diff ec1c95e56 f7890b8ac` over `database/`, `app/Contexts/{Membership,Governance,Identity}` is empty. There is no migration and no production change in another context.
- No unexplained out-of-scope change.

## 4. DDD and context-boundary assessment
1. **Organisation owns the port, the answer and the adapter.** The port and `RecorderAnswer` are in Organisation Application; the adapter is in Organisation Infrastructure.
2. **Membership owns the fact; the adapter uses the published S-4 contract only.**
   - Its imports are exactly `RecordAttestedMembership`, `RecordAttestedMembershipHandler`, `CommandOutcome`, `AttestedCitation`, plus Governance's published `GovernanceDays`.
   - It never names `RefusalReason`; it reads only `->value`. `ApplicationRefusal` is also read only as `->value`.
   - ArchitectureRatchet A-3 passes.
3. **No Identity access.** No Identity symbol appears in the port, the answer or the adapter.
4. **Governance authority is evaluated inside S-4.**
   - The adapter makes no authority judgement.
   - It resolves the handler from the container, so Membership's own contextual binding injects Governance's real check.
   - No Organisation test overrides `AuthorityCheckPort` (grep-verified).
5. **No transaction around the S-4 call.** The adapter has no DB or transaction use at all. The PostgreSQL test pins Governance's in-transaction refusal.
6. **Answer to entry E (R51-9).** `RowIntent` has no entry field and S-4's command has none, so the recorder never receives E. The separation required by D-494 (2) holds, and no rule was invented.

**Conclusion:** no boundary violation found.

## 5. Recorder contract and exhaustive mapping
- **Translation (`answerFrom`):**
  - appended → `appended()`;
  - a domain refusal → `refusedByDomain($domain->value)`;
  - an application refusal → `refused($application->value, $outcome->authorityReason())`;
  - neither → `LogicException` (fail closed).
- **The "neither" branch is unreachable today.** `CommandOutcome`'s private constructor allows only the three forms, so the branch cannot be tested. That is acceptable.
- **No unknown answer becomes success.** `RecorderAnswer` has three private-constructor forms and cannot combine an authority reason with a domain refusal.
- **Strings are carried unchanged.** The unit tests iterate every `RefusalReason` case (49, count pinned) and every `ApplicationRefusal` case (9, count pinned), each with null, `boundary-not-closed` and `part-not-yet-in-effect`. There is no new vocabulary.
- **The adapter does not map appended → `recorded`.** That mapping is correctly left to 5.3, and the PostgreSQL test shows the original append on an identical resend (S5R-12) at adapter level.
- **Dates:**
  - The conversion is `GovernanceDays::dayOf(d) − GovernanceDays::dayOf(1970,1,1)` for start, term end, recording date and reference date. The reference date goes through `IsoDate`.
  - Round trips for the four §G dates pass, and `GovernanceDayConversionGuardTest` passes.
- **Fingerprint:**
  - `fingerprintOf(TenantId, RowIntent)` returns S-4's own `fingerprint()` of the built command, as D-494 (1) requires.
  - The tests pin: parity with an independently built command; stability; that a different key gives the same fingerprint (S-4 excludes it); and change with the recording date, the importer and the organisation.
  - The PostgreSQL test shows that S-4 returns `idempotency_key_conflict` when the same key is sent with another command.

## 6. PostgreSQL, routed S-4 and real C-2
- **Port resolution:** the port is resolved through the container, and the provider binding is asserted. The adapter resolves `RecordAttestedMembershipHandler` per call, after `forgetScopedInstances` in the test, so it uses the routed repository and the contextual real `GovernanceAttestedMembershipAuthority`.
- **Fixture (D-489 S5G-4 (a′)), unchanged Step 4 base:**
  - the organ comes from Governance's own `EstablishOrganHandler`, using the test doubles `StubRecordingAuthority` and `InMemoryUnitsAsAt` for organ establishment only;
  - the attestation is seeded with a **test-supplied** `CompetenceEvaluation::workedOut` through a Domain `Resolution::record` and the Governance store;
  - each attestation is confirmed through the real C-1.
  - **Disclosure:** the competence evaluation is supplied by the test fixture, not produced by Governance's resolution command. Plan §G, evidence 30 and the test docblock all disclose this.
- **Real C-2 is exercised (inferred, but specific):**
  - an append is authorised;
  - an earlier recording date yields `not_authorised` + `part-not-yet-in-effect`, Governance's own reason;
  - no Organisation test overrides the authority binding.
- **The harness holds the routed ledger.** The append, the identical resend, and the `membership_already_recorded` refusal under another key all ran on the routed organisation. The S5G-4 stop condition did not occur.
- **Propagation:** another organisation yields `NotTheRoutedOrganisation`, and a call inside a transaction yields Governance's `LogicException`.
- **Limitation:** no test asserts the physical database of the appended rows. Routing is shown through behaviour and through the exception for the wrong organisation.

## 7. Published language and the D-495 exemption
- **Published language.** The +5 entries are exactly D-489 S5G-1: `ApplicationRefusal`, `CommandOutcome`, `RecordAttestedMembership`, `RecordAttestedMembershipHandler`, `AttestedCitation`. `RefusalReason` is not added. The ratchet tests pass, including "every published entry names an existing type".
- **D-495 exemption.**
  - Exactly one literal path is added: `app/Contexts/Organisation/Infrastructure/Import/MembershipAttestedMembershipRecorder.php`.
  - `MembershipSourceScan::violations` uses `in_array($path, $allowlist, true)`, an exact match, so the exemption is neither a pattern nor a general one.
  - The PBDIGIT-398 replacement condition is written beside the entry.
  - The `FORBIDDEN` list is unchanged.
  - Both R5 tests pass, including the planted-dependency self-test.
- **Replacement condition (recorded):** when PBDIGIT-398 builds the per-file, per-symbol allowance in `MembershipSourceScan`, it replaces this file-level exemption. I did not implement it.

## 8. Reproducibility

| Command | Exit | Tests / assertions | Matches evidence | Notes |
|---|---|---|---|---|
| unit `MembershipAttestedMembershipRecorderTest` (`--no-configuration`) | 0 | 12 / 180 | yes | |
| PG harness, recorder test (pinned image; server 15.19; commit `f7890b8ac` in `run.txt`) | 0 (`suite.exit` 0) | 6 / 29, 1 deprecation | yes | evidence dir `.../scratchpad/review52/pg-recorder` |
| PG harness, `tests/Feature/Contexts/Organisation` | 0 | 229 / 926, 1 deprecation | yes | `.../scratchpad/review52/pg-org-dir` |
| unit `tests/Unit/Contexts/Organisation` | 0 | 617 / 1454 | yes | |
| `phpunit --testsuite Architecture` | 2 | 487 / 2902; **0 failures**; **72 errors, all SQLSTATE 08006** (no password, `nrna_test`): **NOT RUN, not passed**; 1 skipped | yes | |
| Architecture `--filter` on R5, caller tripwire, ratchet, day guard | 0 | 33 / 1415, all pass | n/a | targeted confirmation |

## 9. Fault injection and hash verification
- **Slice files:** all 9 slice-file SHA-256 values match evidence 30 §A exactly. `sha256sum -c SHA256SUMS` gives 30/30 OK, including evidence 30 (`3ff98c92…`).
- **Fault replays:** each fault was applied only to scratch copies under `.../scratchpad/review52/faults/`. Each faulted class was loaded through a scratch bootstrap; no repository file was edited.

| Fault | Hash | Behaviour |
|---|---|---|
| F1 | **reproduced** `88e655b9…3f23` | reproduced: fails exactly `test_every_application_refusal_is_carried_with_the_authoritys_reason_unchanged` |
| F2 | **reproduced** `4e6f18d0…e10c` | reproduced: 6 unit failures (the command, 4 day cases, fingerprint parity) |
| F3 | **reproduced** `ba2f893c…d5ed23` | reproduced: 2 unit failures (S-4 parity; changes with the organisation) |
| F4 | **not reproducible byte for byte** | reproduced: `Tests: 6, Failures: 2` on the PG harness, the two tests evidence 30 names |

- **F4 detail:** evidence 30 abbreviates the change with "…". Five plausible formattings each gave a different hash from the recorded `c0be0b52…`. I therefore accept that hash from the evidence only. The behaviour was reproduced with my own semantically identical variant (hash `f6ab20b0…`).

## 10. Findings

No BLOCKER and no MAJOR findings.

- **R52-1 (MINOR): the tripwire comment claims a guarantee that 5.3 has not built yet.**
  - *Where:* `tests/Architecture/MembershipAttestedRecordingCallerTest.php:21-24`.
  - *Governing text:* the tripwire's own docblock, line 14 ("its coordinator is added here deliberately, with the 'recording date ≤ today' guard"); D-489 S5G-2 and S5G-6.
  - *Evidence:* the new comment says "recording date ≤ today holds by construction" and names the executor as the only consumer. The adapter itself accepts any `RowIntent`. The "today" freezing and the one-consumer tripwire are 5.3 deliverables. Today the only reference to `AttestedMembershipRecorder` in `app/` is the provider binding (grep-verified), so containment currently rests on "no consumer" (D-455), which no test pins until S5G-6.
  - *Consequence:* a reader may believe the guard exists now.
  - *Blocks 5.2:* no.
  - *Disposition:* close at 5.3 with the S5G-6 tripwire, or add a dated clarification later. No 5.2 code change.
- **R52-2 (MINOR, documentation): guide index row 12 contradicts itself.**
  - *Where:* `developer_guide/organisation/00_index.md` row 12.
  - *Evidence:* the row says "slice 5.2 … awaiting its independent review" and also keeps "slices 5.2–5.6 not authorised". The guide body correctly says 5.3–5.6.
  - *Blocks 5.2:* no.
  - *Disposition:* correct to "5.3–5.6" in the next documentation touch.
- **R52-3 (OBSERVATION): the F4 hash cannot be independently reproduced.**
  - *Governing text:* D-489 S5G-8.
  - *Evidence:* the F4 change is described with an ellipsis, so its recorded hash can only be accepted, not reproduced. The behaviour was reproduced.
  - *Disposition:* in later slices, record each planted fault as an exact diff.
- **R52-4 (OBSERVATION): the domain-refusal strings are carried and counted, not pinned literally.**
  - *Where:* `MembershipAttestedMembershipRecorderTest:164-172`.
  - *Evidence:* the test checks that each `RefusalReason->value` is carried unchanged, and pins the count at 49. A renamed value with the same count would pass 5.2's tests. §G's "pinned against `RefusalReason`'s cases" is met as worded.
  - *Disposition:* 5.3's mapping tables naming literal strings, with "unlisted fails the run", close this. No 5.2 change.
- **R52-5 (OBSERVATION, residual scope of the D-495 exemption).**
  - *Evidence:* the exemption covers the whole file for every `FORBIDDEN` entry, including `Membership\Infrastructure\Organisational` and the raw ledger table names. A-3 still limits class references to the published language, but it does not scan table-name strings. A future edit adding raw ledger SQL to this file would not be caught by R5.
  - *Disposition:* this is the known gap D-495 (2) assigns to PBDIGIT-398. It is not a 5.2 defect. The docblock at lines 13 and 19-25 still describes the allowlist as "the ledger's own migrations" (pre-existing staleness, now also slightly inaccurate).
- **R52-6 (OBSERVATION, for 5.3 only): computing the fingerprint at freeze needs a placeholder intent.**
  - *Evidence:* §C.3 freezes `recorderFingerprint = fingerprintOf(O, intent)`. `RowIntent::of` requires a well-formed `recorderFingerprint`, and the port takes a `RowIntent`. So at c0 the executor must build a provisional intent, or the inputs must be decoupled. This is harmless, because the fingerprint excludes `recorderFingerprint`.
  - *Disposition:* 5.3 design note. Do not move it into 5.2.
- **R52-7 (OBSERVATION): `RecorderAnswer` refuses blank or padded refusal and authority strings with `InvalidArgumentException`.**
  - *Evidence:* this is a form check, not a business rule. An empty Governance authority reason would propagate as an exception (fail closed, classified by 5.3). Padded strings are not tested, only blank ones.
  - *Disposition:* none required.
- **V51-3:** deferred, not violated. There is no migration and no CHECK change, and no approved contract is contradicted.

## 11. Verdict
**ACCEPT.**
- The implementation matches plan §C.4 as read under D-494, §H, and D-495.
- Every claimed run, count and slice-file hash was reproduced independently.
- F1–F3 were reproduced exactly; F4 was reproduced in behaviour, with its hash accepted from the evidence.
- None of the findings blocks acceptance.

## 12. Conditions before Principal acceptance
- None blocking.
- Recommended, non-blocking, routed to later authorised work:
  - R52-1 is closed by 5.3's S5G-6 tripwire.
  - R52-2 is a one-word guide correction.
  - R52-3 is a practice note: exact diffs for planted faults.
  - R52-4 and R52-6 are carried into the 5.3 plan.
  - R52-5 stays with PBDIGIT-398, as D-495 (2) already says.

## 13. Slice 5.3 remains unauthorised
I implemented nothing, changed no file, and committed nothing. Slices 5.3–5.6, Steps 6–9, MEM-12, merge, push, production migration and production use all remain NOT authorised. This review authorises none of them.
