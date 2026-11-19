# Independent review: Governance S3-1c (PBDIGIT-389)

> **Record note (Session A, 2026-11-19).** The independent reviewer, a fresh Claude subagent with no access to the implementing session's context, returned this report as a message; it was not allowed to write files. Session A saved it here at the Principal's request ("yes save the report"). **The text is reproduced unchanged**, except that absolute scratch-folder paths are replaced by `<scratch>` (they contain a personal account path). Its probe artefacts are not in the repository; they stayed in the session's scratch folder. Session A checked on disk that both F-01 probes fail as reported (`Tests: 2, Failures: 2`). No finding has been fixed; the Principal decides next.

## 1. Review identity and independence
- I am a fresh subagent and did not implement S3-1c. I am the same model family as the implementer, so this is not a human or external review.
- I did not modify any repository file. No git write commands were run. All scratch files are under `<scratch>/s31c-review/`.
- `bootstrap/cache/services.php` md5 was the same before and after my runs (`5cb9f7ca…`).
- Branch `election-flow-updated`, HEAD `000a03246b4fcbd0b2d09bf3c00dbb7d33f60e3b`.

## 2. Scope and authoritative baseline
**Plan and authorisation**
- Plan `docs/plans/20261119-0252-…-plan.md`, revision 3, approved by D-335 for development and test only.
- Revision 4 adds technical clarifications only: durable same-transaction dedupe, a fresh store per command, and "structural" rebuild consistency.
- Parent plan: D-278 §7a.
- Decisions checked: D-216, D-276, D-277, D-278, D-280, D-332, D-333, D-335, D-336.

**Commit range**
- Implementation: `2aacfe9c8` (step 1) … `1370175b8` (step 7), on top of `1abb6bb53` (the D-332/333/335 record).
- Documentation only, after the implementation: `3ecdec9f0`, `bf6a02722`, `0811ece34`, `f36049ad5` (revision 4 label), `000a03246` (D-336).

**What I examined**
- Every changed file in `app/` (Governance Domain, Application and Infrastructure; Organisation `RootUnitIdentity`).
- The 3 migrations, config, all new tests, guides 10–15 and `organisation/01`, the evidence folder (SHA256SUMS verify OK), and both earlier S3-1b reviews.

**Limitations**
- I did not reproduce PHPStan or `scripts/verify.sh`.
- I did not run Infection on the Infrastructure code.
- I did not check out the base commit to confirm the 4 Architecture failures existed before S3-1c. I inferred it: the failing tests target Election code that S3-1c did not touch.

## 3. Executive verdict
**FAIL.** One material defect (F-01, MAJOR) in the F-1 concurrency scope that this slice was meant to close. I reproduced it on the throwaway cluster. Everything else is sound or minor, but F-1 cannot be called closed while F-01 stands. I do not declare acceptance.

## 4. Requirement-by-requirement assessment
**A. Reconstruction (D-332)**
- Each aggregate has a `reconstitute` factory. They do not re-run business rules, raise no events, and preserve identity and history.
- They do check structure (organisation, ordering, empty periods, B-1 overlap, G-I1, duplicate ids, part self-consistency).
- The guard (`GovernanceReconstitutionGuardTest`, 8 tests) passes and covers import, fully qualified, alias, case, same-namespace and first-class callable forms. It does not cover dynamic or reflection calls; this limit is documented.
- Versions live in the store, not the domain. Acceptable.
- Corrupt stored state fails closed, but not always as `InconsistentStoredRecord` (F-05).

**B. One transaction per command**
- In `PostgresGovernanceStore::write` (`:110-152`), the head, aggregates, recording, DecisionLog entry, head update and outbox rows are all written inside one `$db->transaction`.
- The failure-injection tests (after aggregates / recording / outbox) leave nothing behind and the retry then records. This is DB atomicity only; delivery is a separate concern, correctly kept apart.

**C. Concurrency, versions, uniqueness**
- **Working:**
  - Version compare-and-set (`claim`, `:180-192`).
  - Primary-key uniqueness, with SQLSTATE 23505 mapped to `ConcurrentChange` and then to the refusal `concurrent_change`.
  - All commits of one organisation are serialised by the head row lock.
  - My run of the forked races: one exclusive holder, one registrar, one committee, one key with replay on retry, and the outdated write refused.
  - `scoped` routed store, with the routing refusal checked on every call.
  - Lock order is head first, so deadlock risk is negligible.
- **Defect:** the store only version-checks aggregates the command *writes*. Aggregates a command only *read* to decide are not checked. This is a cross-aggregate write skew → **F-01**.
- The "exclusive office" protection depends on the office's version, not a database constraint. This is documented and effective for the store path (OBSERVATION O-1).

**D. DecisionLog and `governanceClosedThrough`**
- The log is gapless: `seq` comes from the locked head, and the entries are immutable (trigger).
- NOWAIT close, regression guard on both paths, refuses to run inside a transaction, returns the last committed value when busy.
- My probe P3 (forked): a commit blocked behind a close that advanced the boundary records after the new boundary (`recorded_at` .918 > `closed_through` .912). PostgreSQL re-evaluates the row after the wait, so no false close occurs.
- No consumer is claimed (the closer is not wired; that is S3-1d). **NO FINDING.**

**E. Relay and idempotent receiver (D-333)**
- Cases 1–8 are covered (`PostgresGovernanceRelayTest`). Only at-least-once is claimed; no Audit claim. `event_id` is stable across redeliveries.
- The "receiver" is a test harness only. Cases 3 and 5 therefore prove the harness's own durable dedupe plus the relay's redelivery of the same `event_id`. There is no production receiver; the code documents this honestly (PBDIGIT-391).
- Unregistered types are dead-lettered by the shared relay. All 9 types are registered. I checked statically that each event's fields match the hydrator's field list.
- Only OrganEstablished is relayed end to end, and only 3 of the 9 types go through the real outbox encoder in a PostgreSQL test (EG-2).
- The `event_id` is random, and the payload carries no link to the source command (idempotency key or DecisionLog `seq`) (O-3).

**F. Organisation boundary and D-336**
- `RootUnitIdentity` (Organisation published language) derives UUID v5 from the lower-cased organisation id and is in the published-language baseline.
- `InterimRootUnitsAsAt` returns the root unit only, for the routed organisation only. The contract test runs against it, and the two organisations' roots differ. D-277 purity tests pass.
- D-336 is reflected accurately in the adapter docblock, guide `governance/15`, guide `organisation/01` and the register. No calendar semantics are invented.
- One misattribution: the plan's progress line 111 calls the date refusal "D-280's" (F-04).
- The S4 obligation is explicit in the docs. It is not yet encoded as a pending or incomplete test in `UnitsAsAtContractTestCase`. The root-identity agreement assertion that D-280 asks for sits in the interim-only subclass, not in the shared contract case (O-4).

**G. Architecture and DDD** — see §7.

**H. Tests, verification, mutation** — see §6 and §8.

## 5. Findings register
**F-01 · MAJOR · blocks acceptance: yes — cross-aggregate write skew (F-1 not closed)**
- **Where:** `PostgresGovernanceStore.php:179-192` (version check only for written aggregates); `CreatePositionHandler` (organ read, not written); `OrganEndEffect`/`EndOrganHandler` (offices loaded before commit); `StartTenureHandler` (organ read).
- **Requirement:** plan §4 item 4 and §5 task 5 ("two commands on one committee: one recorded, one refused"); F-1; D-145 (offices end with their committee).
- **What happens:** a command that reads a committee to decide, but does not write it, is not protected against a concurrent change to that committee.
- **Reproduction** (deterministic interleaving of two full handlers, each with its own fresh store, on the throwaway cluster; `probe/S31cReviewWriteSkewProbeTest.php`):
  - *P1:* CreatePosition loads the live committee; EndOrgan(30) commits; CreatePosition commits. Result: an office created on day 40 in a committee that ended on day 30 is recorded.
  - *P2:* EndOrgan loads the committee and its offices; CreatePosition(day 20) commits; EndOrgan commits. Result: the committee is ended but the new office is never abolished (D-145 broken). A later StartTenure from day 25 is recorded, and the office still has a holder on day 100.
  - RecordResolution vs EndOrgan has the same shape by code inspection (not probed).
- **Consequence:** a persisted, apparently valid office holder in an ended committee. S3-1d's AuthorityCheck and OfficeCoverageAsAt would answer from that record.
- **Correction needed:** decide and implement read-dependency protection. Options: version-check or lock aggregates that were read for a decision (e.g. Changes or the store tracking read dependencies), or lock the committee row in these commands. Add a regression test for each racing pair. This may change the port, so under EP-01 the implementer should present it as a plan amendment for approval.

**F-02 · MINOR · blocks: no — no immutability triggers on some tables**
- **Where:** migration `400100`.
- **Requirement:** plan §4 item 1, "immutability triggers for recorded facts".
- **What happens:** `gov_organs`, `gov_organ_attachments`, `gov_positions` and `gov_tenures` have no trigger. Holder, from-days and units can be updated, and rows deleted, at the database level. Only the end fields should be settable, and only from null to a value. Guide 11 does not call these tables "recorded once" (correctly), but the plan's wording is not fully met.
- **Needed:** a trigger allowing only null→value on the end columns and refusing DELETE, or a recorded Principal waiver.

**F-03 · MINOR · blocks: no — misleading test name**
- **Where:** `PostgresGovernanceConcurrencyTest.php:204-226`.
- **What happens:** the test is called "concurrent end and attach … never both apply", but attach on day 20 then end on day 30 is legitimate. It asserts only that there is at most one district period and that recordings match outcomes.
- **Needed:** rename it, or assert the real invariant.

**F-04 · MINOR (documentation) · blocks: no — wrong decision cited**
- **Where:** plan line 111.
- **What happens:** the pre-registration date refusal is attributed to D-280. D-336 correctly attributes it to D-278 §7a.
- **Needed:** correct the progress line.

**F-05 · MINOR · blocks: no — corrupt data not always reported as inconsistent**
- **Where:** `GovernanceRecordDecoder.php:166-180`, and value-object construction inside the decoder.
- **What happens:** corrupt JSON or enum values raise `ValueError`, `TypeError` or `InvalidArgumentException`, not `InvalidArgumentException`'s intended wrapper `InconsistentStoredRecord`. It still fails closed, but not with the documented type.
- **Needed:** wrap decoding failures.

**EG-1 · EVIDENCE GAP · blocks: no — no mutation testing on Infrastructure**
- The Infrastructure layer carries most of S3-1c's logic: compare-and-set, decoder, closer, outbox, routed store.
- Needed: a PostgreSQL-backed mutation run, or an explicit waiver.

**EG-2 · EVIDENCE GAP · blocks: no — most event types not tested end to end**
- 6 of the 9 event types (ResolutionRecorded, TenureEnded, PositionAbolished, OrganEnded, OrganAttachmentChanged, FoundingRegistrarRecorded) never go encoder → outbox → hydrator in a PostgreSQL test. The hydrator test uses hand-written payloads.
- Needed: one round-trip test per type.

**Observations (no action required for acceptance)**
- **O-1:** exclusive-office protection rests on the version, not a database constraint.
- **O-2:** the store is scoped per request or job, not strictly per command. It is still safe, because versions are kept per loaded object.
- **O-3:** the event payload has no reference to the source command or DecisionLog entry. Relevant for PBDIGIT-391.
- **O-4:** the D-280 agreement assertion and the D-336 S4 case are not in the shared `UnitsAsAtContractTestCase`.
- **O-5:** other SQLSTATEs (deadlock 40P01, serialisation 40001) surface as errors. Unlikely given the head-first lock order.
- **O-6:** `EventRegistryCompletenessTest` and `EVENT_TYPES` are hand-maintained lists, so a new event class would not be detected automatically.
- **O-7:** `DEVELOPMENT-STATUS.md` (both HEAD and working tree) still says S3-1c is "awaiting approval".
- **O-8:** the "664 OK" claim is literally "OK, but there were issues! (1 deprecation)".

## 6. Verification results
**Reproduced by me**

| Run | Command / scope | Result |
|---|---|---|
| Governance unit | `phpunit --no-configuration`, Domain + Application + Infrastructure Organisational | 106 + 85 + 22 = **213 OK** |
| Architecture | `tests/Architecture`, project config | **395 tests, 4 failures** (ElectionLifecycleStateConsistency, ElectionStateMachineConsistency, ConstitutionalBoundary code-creation 302, Phase_C25 `'not eligible'` in ElectionController). All outside S3-1c's files. |
| Guards | Reconstitution guard 8, Organisational purity 5, Domain purity 27, EventRegistryCompleteness 2 | all OK |
| deptrac | `deptrac analyse` | **0 violations** |
| Governance PostgreSQL | `--testsuite GovernancePostgres`, throwaway cluster | **35 OK** (1 deprecation) |
| Full isolated cluster | throwaway cluster | **664 tests, 19,604 assertions, OK** (1 deprecation), exit 0 |
| Write-skew probe P1, P2 | throwaway cluster | **both FAIL** → F-01 |
| Boundary probe P3 | forked, throwaway cluster | passes (D sound) |
| Infection | Domain + Application | **818 / 791 killed, 17 escaped, 10 not covered** |

- The full-cluster assertion count is 19,604 versus 19,618 in the evidence. It is the same test count; the difference fits the randomised race and outcome tests.
- My Infection figure matches the claim (790 + the later ConcurrentChange kill).

**Only seen in the evidence, not reproduced:** PHPStan greenfield scope (28 errors in Election/Adjudication), PHPStan level max on Governance (PBDIGIT-397), and `scripts/verify.sh` passing.

## 7. DDD and architecture assessment
**Sound**
- Layering: no Laravel in Domain or Application (purity tests and deptrac green).
- `ConcurrentChange` is an Application port exception. `InconsistentStoredRecord` is a pure-PHP Domain exception.
- Ownership:
  - Governance owns its records.
  - Organisation owns root-unit identity, published and consumed, never generated by Governance.
  - Platform owns routing (published `RoutedOrganisation` / `RoutedOrganisationConnection`).
  - The relay is the shared one.
- D-277 separation holds: a separate service provider, and the purity test passes.
- Rebuild does not re-ask Organisation (consistent with D-332).

**Deficiency**
- The consistency boundary is wrong for multi-aggregate rules. The application layer checks committee state (D-145, "office of a live committee", "term only while the committee is active"), but the persistence layer protects only the written aggregates (F-01).
- This is a gap in executing the accepted design, not a request for a redesign.

## 8. Mutation and evidence assessment
**Current survivors (27):** the 25 historical survivors from the S3-1b register, unchanged, plus 2 new ones.
- H-22 (`Resolution::organisation()` visibility) is now killed.
- H-12 is still a PCOV artefact.

**The 2 new survivors are equivalent.** They are `Resolution.php:93` (`sitting?->` and `recorder?->` inside `reconstitute`):
- Because `CompetenceEvaluation` is a final readonly class with a private constructor, an Asserted evaluation can only come from `asserted()` (non-nullable `SittingRef` / `PersonRef`) or `withCorrectedCitation` (which copies them).
- The decoder builds Asserted evaluations only through `asserted()`.
- So the null branch is unreachable, as for H-24/H-25.

**Historical survivors earmarked for "S3-1c"**
- H-14/H-15 (PartId), H-26/H-27 (TenureId) and H-4..H-6 (CorrectionId) are still uncovered.
- They do not affect S3-1c's behaviour: rebuild compares ids by `value()` keys, and corrections are not persisted (no Changes field).
- H-16/H-17 (PositionId) remain relevant before S3-1d.
- No survivor reveals an untested S3-1c invariant within the mutated scope. The untested invariant (F-01) is outside what mutation testing can show, and Infrastructure was not mutated (EG-1).

**Evidence quality:** honest and checksummed. "F-1 closed" is overstated (F-01).

## 9. Acceptance recommendation
**Proven**
- Whole-command atomicity.
- Write-write concurrency on one aggregate, and database uniqueness of ids, registrar and keys.
- The `governanceClosedThrough` boundary, including under contention.
- At-least-once relay with stable `event_id`, and the harness's durable dedupe.
- Organisation isolation and routing.
- Rebuild factories and their guard.
- The D-336 limitation, documented accurately.

**Uncertain:** Infrastructure test strength (EG-1); 6 event types not round-tripped (EG-2).

**Must be resolved before acceptance:** F-01, either corrected with regression tests for CreatePosition / StartTenure / RecordResolution vs EndOrgan, or explicitly re-scoped by the Principal. If the fix changes the port, a plan amendment is needed under EP-01.

**Recommendation:** do not accept S3-1c yet. Fix F-01 (MINOR F-02..F-05 and EG-1/EG-2 can follow), then hold a short independent re-review.

## 10. Explicit non-authorisations
I did not start S3-1d, S3-1e, PBDIGIT-391, PBDIGIT-395, PBDIGIT-397, Organisation S4, or any production work, and proposed no new product rule. All PostgreSQL runs used `scripts/testing/membership-pg.sh`. I did not touch the development database or `.env`.

**`git status --short` before and after (identical; `diff` reported no difference):**
```
 M .claude/sessions/2026-11-18.md
 M bootstrap/cache/services.php
 M developer_guide/membership/00_index.md
 M developer_guide/membership/08_slice2a_admit_end_command_rules.md
 M docs/publicdigit/DEVELOPMENT-STATUS.md
 M docs/publicdigit/TODO.md
 M docs/publicdigit/backlog/PBDIGIT-355-decision-creation-guard-misses-s2-facts.md
 M docs/publicdigit/implementation-roadmap.md
 M engineering/verification/observations/test-presence.jsonl
 M readme-session-id.md
 M tests/Architecture/MembershipDecisionCreationTest.php
?? .claude/plans/flickering-dazzling-pike.md
?? developer_guide/membership/44_mem04_fact_creation_guard_for_s2_facts.md
?? docs/publicdigit/architecture/brainstorming/20261117_1026_decisions_me001_me002_DUPLICATE.md
?? docs/publicdigit/architecture/brainstorming/20261117_1026_member_experience_design_DUPLICATE.md
?? docs/publicdigit/architecture/brainstorming/governence/
```

**Scratch artefacts** (in `<scratch>/s31c-review/`):
- `probe/S31cReviewWriteSkewProbeTest.php` and `pg-probe/suite.txt` (F-01)
- `probe/S31cReviewBoundaryProbeTest.php` and `pg-probe2/suite.txt` (D)
- `pg-gov/suite.txt`, `pg-full/suite.txt`
- `mut/infection.json`, `mut/summary.txt`
