# PL-13 P2/P3 candidate plan Rev 2.1: second independent review (saved verbatim)

| | |
|---|---|
| **Status** | **A REVIEW. It decides nothing, accepts nothing and authorises nothing.** The candidate plan stays NOT ACCEPTED |
| **Reviewed** | `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md`, Rev 2.1 at commit `2e37fc0ab` (history: Rev 1 `ed608198f`, Rev 2 `f6b473023`) |
| **Reviewer** | a fresh, independent, read-only subagent commissioned by Session A on 2026-11-27, with the repository and a written brief only (not the first reviewer, and without Session A's reasoning). It edited nothing |
| **Session A's spot-check** | confirmed in the code: N-2 (`DraftManifestCommand` drafts every migration file and requires `--ref/--by/--at` for new or changed files); N-4 (`InMemoryGovernanceStore::decide` just runs `$work()`, with no lock state). The other facts were not separately re-verified |
| **Next** | Session A's position and a proposed Rev 2.2 are given in the reply to the Principal. Each needs its own go |

---

## Verdict: ACCEPT WITH CHANGES

I found no conflict with an accepted decision, so there is no blocker. Rev 2.1 satisfies D-356 and D-336 (3) literally, keeps D-419's outcomes, and keeps D-339's lock rule. Two MAJOR findings must be fixed or explicitly accepted by the Principal before the plan is accepted:
- **N-1:** the design trusts the existence start that the caller passes in, and the contract binds S4 to that.
- **N-2:** the manifest-drafting step would do PBDIGIT-414's unauthorised work.

The other findings are text and test-specification fixes. Nothing in the plan implies authorisation to implement: §1, §4 and §13 are consistent on that.

## Verified facts (code at `2e37fc0ab`)
- **Pipeline order:** `RecordingPipeline::run` does `recall`, then the authority check, then `decide(...)`. Inside `decide` it does `recall` again and then the closure. A `GovernanceOutcome` returned from the closure is passed through unchanged (`app/Contexts/Governance/Application/Organisational/RecordingPipeline.php:35-67`).
- **Rollback:** `PostgresGovernanceStore::decide` rolls back whenever `commit()` was not called (`Infrastructure/Organisational/PostgresGovernanceStore.php:141-145`). A `waiting` returned from the closure therefore rolls back correctly. The closure's return type (`Changes|ApplicationRefusal`, `EstablishOrganHandler.php:118`, `AttachUnitHandler.php:172`) must be widened.
- **Callers of `asAt`:** only the two handlers call `UnitsAsAt::asAt` in `app/` (`EstablishOrganHandler.php:129`, `AttachUnitHandler.php:182`). Nothing in `app/` constructs or resolves either handler. 19 test files construct them, including **11 Feature tests** and `tests/Feature/Contexts/Governance/Organisational/GovernancePostgresTestCase.php:84`, which builds `InMemoryUnitsAsAt`.
- **The in-memory store has no lock state:** `InMemoryGovernanceStore::decide` just runs `$work()`, with no notion of "open" and no rollback (`tests/Unit/.../Doubles/InMemoryGovernanceStore.php:101-104`).
- **The lock rule** in `GovernanceUnitOfWork` reads: "No call to another context that does I/O … only in-process published facts" (`Ports/GovernanceUnitOfWork.php:236-238`). It still names only the routed identity and the root unit.
- **Docblocks that go stale:**
  - `OrganisationCalendarQuery`: "Not bound … its first consumer (P3) wires it" (`Organisation/Application/Published/OrganisationCalendarQuery.php:20`); P2 binds it.
  - `CalendarRefusal::Unavailable` is documented as "the store could not be read" only.
- **Clock read sits outside the `try`:** `EstablishTimeZoneHandler.php:36` and `RecordEstablishedExistenceHandler.php:37` read `clock->now()` before their `try`.
- **`ZoneRules::localDateOf`** declares no failure mode.
- **The FK precedent exists:** `organisation_identity` FK in `Membership/.../2026_11_16_300900_create_org_membership_push_receipts.php:35`.
- **Offset occurrences:** the only one in `app/` is `StorableValidTime.php:25` (`-719_162`). `DateOrdinal` contains no offset, so its allowlist entry is harmless but has no effect.
- **The manifest:**
  - 267 entries; SHA-256 `a50a4924…b44f`, which is the hash D-288 cites; never changed since `63ec3184e`;
  - exactly 4 inventory files are missing from it, all Governance `400x00`.
- **What `platform:migrations:manifest` does:** it rewrites the manifest from **every** migration file. Any new or changed file requires `--ref/--by/--at` (`Platform/Infrastructure/MigrationApproval/Console/DraftManifestCommand.php:8-11, 33-36`).
- **The Application import rule is already enforced:** Governance Application may not import Organisation (`tests/Architecture/GovernanceOrganisationalPurityTest.php:99`).

## First-review findings

| # | Status | Evidence / residual |
|---|---|---|
| F-1 | **RESOLVED** (design); test spec PARTIAL | The read happens before `pipeline->run` (plan l.112-115). The decide-time I/O is gone. The I-13 tripwire (l.311) needs a lock-aware unit-of-work double that does not exist: see N-4 |
| F-2 | **RESOLVED** | Typed `UnitsAnswer`, the two named refusals, the contract hooks, and the doubles are listed (l.120-156) |
| F-3 | **RESOLVED** | Published `today()`, `OrganisationDatabaseClock`, the docblock fix, P2-8. The planted-fault mechanism is deferred to RED (l.283) |
| F-4 | **RESOLVED** | Scoped to `Day`, normalised, self-test, blind spots stated |
| F-5 | **PARTIAL** | The state, the signer and the protected-run-only rule are corrected. The drafting step is unsound: N-2 |
| F-6 | **PARTIAL** | Tables A and B are added, and (a) and (b) are resolved. For (c), how `ZoneRules` signals a vanished zone is unspecified. Outcome precedence is missing: N-5 |
| F-7 | **RESOLVED** with an ambiguity | "a check, in the insert path and the repository" (l.67) does not say whether the database enforces strict increase, yet P2-3 tests that the database refuses it |
| F-8 | **RESOLVED** | P3b-2 and P3b-3 (start and start − 1) |
| F-9 | **RESOLVED** | P2-6 and the identity constraint (the precedent exists) |
| F-10 | **RESOLVED** | The test-file list is deferred to RED, but it undercounts: N-4 |
| F-11 | **RESOLVED** | §9 |
| F-12 | **RESOLVED** | §4, P2-9, §9 |

## New findings

**N-1 MAJOR: the Organisation-owned port now trusts a caller-supplied Organisation fact, and the contract binds S4 to that** (§3 P3b l.119-148; R-11 l.362)
- **Facts:**
  - D-276 makes `UnitsAsAt` "Organisation's answer". The port docblock says the same (`Ports/UnitsAsAt.php:12-16`).
  - Rev 2.1 makes the pre-existence refusal a pure function of an `ExistenceStart` argument. Governance obtains that argument from a second port (`OrganisationDays`).
  - The extended `UnitsAsAtContractTestCase` will require **every** adapter to obey the argument, including S4's (l.147). S4 will hold existence in its own store, so it must either trust the caller over its own data or diverge from the contract.
  - `ExistenceStart::recorded(Day)` will be publicly constructible in Governance Application. "Only `OrganisationDays` constructs `Recorded`" (R-11) is enforced by nothing; it is a statement stronger than the evidence.
- **Judgment:**
  - D-356 is met literally: the adapter does refuse. Substantively, though, the refusal is only as good as the caller.
  - Rev 2.1 also does not address the fact that S4's real `UnitsAsAt` will itself read Organisation's unit store, which is I/O inside the lock. The same problem will come back.
- **Recommendation:** choose one, and record the choice in §3 and §10.
  - **(a)** A two-phase port. `UnitsAsAt::prepare(TenantId): UnitsView` runs before the lock, does I/O and obtains existence itself through `OrganisationDays`. `UnitsView::asAt(Day): UnitsAnswer` is pure and runs inside the lock. This keeps the fact sourced by the adapter, cannot be fabricated, and generalises to S4.
  - **(b)** Keep Rev 2.1, but:
    - add an architecture test that `ExistenceStart::recorded(` appears only in `Infrastructure/Organisational/PublishedCalendarOrganisationDays` and under `tests/`;
    - make the I-13 test assert that the value passed equals the port's answer;
    - state in §10 and in the guide that S4's adapter is bound to the caller-supplied start, and that S4 must reconcile it or revise the contract.

**N-2 MAJOR: the manifest step would do PBDIGIT-414's unauthorised work and write approval attributions** (§3 P2 l.95; §8 l.331; §12 l.380)
- **Evidence:**
  - `DraftManifestCommand` drafts *every* file. Today exactly the 4 Governance files are missing, so P2's run would add them too. PBDIGIT-414 is `PLANNED_NOT_AUTHORISED`, and the plan itself puts it outside scope (l.326).
  - The command requires `--ref/--by/--at` approval fields. D-288 (B) says placeholder approval fields are not an approval.
  - The manifest is the artifact D-288 identifies by its hash.
- **Recommendation:**
  - P2 does **not** modify `manifest.json`.
  - Record the proposed entry (path, sha256) in the slice evidence.
  - Leave the manifest update to an authorised PBDIGIT-414 (or a successor) together with the D-288 (A) readiness review.
  - Fix §12 step 1 accordingly.

**N-3 MINOR: pre-lock read ordering is unstated** (§3 l.114, §6 B)
- The existence read now precedes the idempotency `recall` and the authority check. Replays and unauthorised attempts therefore cost an Organisation read.
- Outcome precedence is unspecified. For example: replay + `Undetermined` gives `replayed`; unauthorised + `Undetermined` gives `RecordingNotAuthorised`; `IdAlreadyUsed` and basis refusals come before `BeforeEstablishedExistence`, because of the closure order at `EstablishOrganHandler.php:120-129`.
- **Recommendation:** add precedence rows to §6 B, each with a test. Alternatively, justify that this ordering is acceptable.

**N-4 MINOR: the I-13 test and the file list are under-specified** (§7 P3b-5; §3 l.169)
- `InMemoryGovernanceStore` cannot report whether `decide` is open.
- **Recommendation:**
  - name the change (a lock-depth flag in the double), or name a dedicated spy unit of work;
  - list `GovernancePostgresTestCase` and the 11 Feature tests;
  - state that P3b-7 needs a new PostgreSQL test case that migrates both the Governance and the Organisation calendar sets with real adapters. The existing base uses `InMemoryUnitsAsAt`.

**N-5 MINOR: the vanished-zone mechanism and an overloaded `Unavailable`** (§3 P2 l.84; §6 A l.223-224)
- `ZoneRules` declares no failure mode. Specify one: `isKnown` checked before `localDateOf`, or a named exception.
- Mapping a vanished zone and an out-of-range year to `Unavailable` widens a published refusal whose docblock says "store could not be read". Downstream, Governance will wait indefinitely on what is really a configuration fault.
- **Recommendation:** either update the `CalendarRefusal` docblock as a named published-contract change, or justify why no separate case is needed (model-integrity check: a new value versus an overloaded one).

**N-6 MINOR: the D-336 (2) documentation goes stale** (§3 P3b)
- D-336 (2) requires the limitation to be documented in `developer_guide/governance/15_s3_1c_6_interim_root_unit_and_n1_tests.md` and `developer_guide/organisation/01_root_unit_identity.md`. Neither is in the file list.
- Also not listed: the `GovernanceUnitOfWork` docblock (l.236-238, which should name the passed `ExistenceStart`) and the `OrganisationCalendarQuery` docblock (l.20).
- **Recommendation:** add all four to the file lists.

**N-7 MINOR: existing tests' day ordinals** (§7 P3b-3, P3b-4)
- The existing tests use small `Day` ordinals (0, 10, 40). Under D-412 these are year-1 dates.
- **Recommendation:** state that `InMemoryOrganisationDays` defaults to `Recorded(Day 0)` in `CommandTestCase`, so that existing expectations are unchanged. Also state that the PostgreSQL end-to-end test uses realistic `GovernanceDays`-derived ordinals.

**N-8 NIT: wording**
- I-13, "Inside `decide()` only in-memory values are read" (l.143, l.210), is false as stated: the closure reads Governance's own store (`findOrgan`, `BasisResolver`). Reword to "no other-context I/O".
- §14's heading says "Rev 2" but its rows contain Rev 2.1 content.
- R-10's "verified by grep at RED time" should say it is already verified (two callers in `app/`).

## Decision check (judgment)
- **No conflict found** with D-239, D-254, D-288, D-336, D-339, D-356, D-357, D-371, D-374, D-376, D-378, D-411, D-412, D-415 … D-419, or with master plan rev 4 (l.51-69).
- **D-374:** the existence start uses only the existence record, not the time zone, so D-374's "no effect on Governance" holds.
- **D-276:** watch its retirement rule ("S4 replaces the interim adapter, same contract test"). N-1 is where it bites.
- **D-416 plus D-419:** in development environments, `EstablishOrgan` and `AttachUnit` will always be refused once P3b is bound, because no existence can be recorded outside tests. R-6 accepts this; it should be stated explicitly for anyone running a demo.

## Invariant → test coverage
- I-1 … I-12 each have a named test in §7.
- I-13 depends on N-4.
- I-2's guard is textual, and its blind spots are declared.
- The planted faults are meaningful: P3a offset +1; P2 version check; P3b `<=` with the start-day case; the I-13 move into the closure, once N-4 is fixed.
- The P2 clock planted fault is not yet falsifiable as written, because its mechanism is deferred to RED.
