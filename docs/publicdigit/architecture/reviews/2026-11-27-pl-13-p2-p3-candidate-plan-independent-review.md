# PL-13 P2/P3 candidate plan: independent review (saved verbatim)

| | |
|---|---|
| **Status** | **A REVIEW. It decides nothing, accepts nothing and authorises nothing.** The candidate plan stays NOT ACCEPTED |
| **Reviewed** | `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md` at commit `ed608198f`, with its basis `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-discovery-report.md` |
| **Reviewer** | an independent, read-only subagent commissioned by Session A on 2026-11-27. It had no access to Session A's reasoning, only the repository and a written brief. It edited nothing |
| **Session A's spot-check** | confirmed in the code: F-1 (`GovernanceUnitOfWork` lock rule; `asAt` called inside `decide` at `EstablishOrganHandler.php:50`, `AttachUnitHandler.php:48`); F-2 (`UnitsAsAt::asAt(): ActiveUnits`); F-5 (manifest unsigned, no `.sig`; Governance `400100`…`400400` absent; gate skipped in `local`/`testing`; D-254/D-288 name the Human Arb Chief). The other findings were not separately re-verified |
| **Session A's position** | agrees with all findings; recommends option (a) for F-1. A rev 2 of the candidate plan is the proposed next step and needs its own go |

---

## Verdict: **REVISE**

P3a is sound and consistent with D-412 and D-415, apart from its guard (F-4). It could go forward on its own once F-4 is fixed. P3b has one conflict with an approved contract (F-1) and an undefined port semantic (F-2). P2 has gaps in its approval-manifest premise and its failure semantics (F-5, F-6). Fix those before the plan is accepted.

## Verified facts (read in the repository at ed608198f)
- **Decisions:** D-412 and D-415…D-418 are as the plan cites them (register lines 2530 and 2545–2548). D-415 amends only the placement clause.
- **P1 code exists and is unbound:**
  - `OrganisationCalendarQuery::localDateAt(TenantId, int $epochMicros)` takes the instant from its caller and has no clock. It catches only `CalendarStoreUnavailable` (`Application/Published/OrganisationCalendarQuery.php:32-38, 56-60`).
  - `OrganisationClock` is a non-published Application port. Its docblock still says "the application's clock" (`Ports/OrganisationClock.php:10`).
- **`UnitsAsAt::asAt(): ActiveUnits` has no "refused" or "undetermined" result** (`Governance/Application/Organisational/Ports/UnitsAsAt.php:55`).
- **The Governance lock contract:** `GovernanceUnitOfWork::decide` says "No call to another context that does I/O may happen inside `$work` while the lock is held" (`Ports/GovernanceUnitOfWork.php:28-31`).
  - `asAt` is called inside that closure: `EstablishOrganHandler.php:50`, `AttachUnitHandler.php:48`, via `RecordingPipeline.php:53-59`.
  - `InterimRootUnitsAsAtTest`'s routing double throws if the registry is read, "it runs inside the decision lock".
- **Membership already converts dates to days with a different epoch:**
  - `Membership/Infrastructure/Organisational/DateOrdinal.php` counts days from 1970 (`DateTimeImmutable`, `86400`);
  - `StorableValidTime.php:25` has `FIRST = -719_162`.
- **Migration approval:**
  - `database/migration-approvals/` holds only `manifest.json`, with no `.sig`. It is an unsigned draft of 267 entries (`63ec3184e`).
  - It lists **none** of Governance's organisation migrations (`400100`…`400400`).
  - The approval gate is skipped in `local` and `testing` (`MigrationApprovalServiceProvider`, `UNPROTECTED_ENVIRONMENTS`).
  - D-254 names the **Human Arb Chief** as the signer.
- **Migration naming:** Membership uses `…_300100`…`301100`, Platform's organisation set `…_300000/300400/300500`, Governance `…_400x00`. The `…_500x00` proposal does not clash. `OrganisationMigrationSetTest` reads `migration_paths` dynamically.
- **Precedents:**
  - Governance reads the organisation database's clock with `clock_timestamp()` (`GovernanceDecisionLogCloser.php:50`);
  - append-only triggers exist in Governance and Membership organisation migrations;
  - providers are registered in `config/app.php:211`.
- **`GovernanceOrganisationalPurityTest`** scans `Application/Organisational/**` (which includes P3a's location) and forbids `DateTime` and `date(` / `time(` / `now(`.

## Findings

**F-1 BLOCKER: P3b puts Organisation I/O inside Governance's decision lock** (§3 P3b, I-9, §7 P3b-3)
- The D-336/D-417 check in `InterimRootUnitsAsAt` would call the published query, which reads the organisation database. That happens inside `decide()`, which the Principal-approved S3-1c Amendment 1 contract forbids (D-339 rationale; evidence above).
- On PostgreSQL, a failed read on the same connection also aborts the surrounding transaction.
- The plan does not mention this.
- **Recommendation:** choose and record one of:
  - **(a)** resolve the existence start **before** the lock and pass it in. This is safe because existence is recorded once and never changes in EP-01 (D-378). The cost is a small change to the `RecordingPipeline`/handler (or port) signature.
  - **(b)** a Principal decision amending the lock rule for same-database calendar reads, with the aborted-transaction semantics analysed.
- Add a test that proves the chosen behaviour, in the style of the existing registry-read tripwire.

**F-2 MAJOR: "refuse" and "wait" cannot be expressed through `UnitsAsAt`** (I-9, §7 P3b-3)
- An empty `ActiveUnits` is a definite "unit not active", which would turn D-417's "undetermined" into a refusal.
- **Recommendation:** define the mechanism. For example, a typed undetermined answer or exception that `RecordingPipeline` maps to `GovernanceOutcome::waiting`, and a named `ApplicationRefusal` or rule for "before existence".
- List the affected files: `UnitsAsAt`, `RecordingPipeline`, the `InMemoryUnitsAsAt` double, and `ApplicationRefusal`.
- Specify the new abstract hooks of `UnitsAsAtContractTestCase` (an existence start per organisation; an organisation without one) and state that `InMemoryUnitsAsAtContractTest` must implement them too.

**F-3 MAJOR: where P3b gets "now" is unspecified, and I-12 has no test** (I-12, §7)
- The query needs `epochMicros`. Governance cannot import `OrganisationClock` (A-3).
- **Recommendation:** state the path:
  - either a new published method (such as `today(O)`), which is a change to the P1 published contract and must be named;
  - or Governance Infrastructure reads `clock_timestamp()` on the routed connection (precedent above).
- Add named tests:
  - P2: `OrganisationDatabaseClock` returns the database's clock, with a planted application-server-clock fault;
  - P3b: "today" uses it.
- Update the `OrganisationClock` docblock to D-418.

**F-4 MAJOR: the I-2 guard is unfalsifiable as worded, and over-broad** (I-2, §7 P3a-7)
- "a date ↔ day conversion" cannot be detected mechanically, and `DateOrdinal` already is one: a decided Membership representation (EP-Q6 = T1).
- A literal `719162` search misses `719_162`.
- **Recommendation:**
  - scope I-2 to Governance `Day`;
  - the guard normalises numeric separators and forbids `719162`, `gregoriantojd`, `cal_to_jd` and `jdto*` outside `GovernanceDays`;
  - it carries an explicit, reasoned allowlist (`DateOrdinal`, `StorableValidTime`) and documents its text-based blind spots;
  - specify how S-4 bridges `TimePoint` and `Day` through `GovernanceDays`, so the offset is never hard-coded by a consumer.

**F-5 MAJOR: the migration-approval premise is inaccurate and overstated** (§6, §8, §12)
- "Signed before any database run" cannot hold:
  - the manifest has never been signed;
  - Governance's organisation migrations are absent from it;
  - dev/test runs bypass the gate;
  - per-file sha256 would force a re-signature on every RED/GREEN schema edit.
- The plan also names the wrong signer (Principal instead of the D-254 Human Arb Chief).
- **Recommendation:**
  - state the actual manifest state;
  - draft the manifest entry once the schema is final;
  - require the signature before any **protected**-database run, not before isolated-harness runs;
  - record the missing Governance entries as a separate backlog item outside P2's scope.

**F-6 MAJOR: failure semantics are incomplete** (I-5, I-6, I-8)
- **(a)** `NotTheRoutedOrganisation` from the `Routed*` repositories escapes the query uncaught. Its handling in P3b is undefined.
- **(b)** `EstablishTimeZoneHandler` reads `$this->clock->now()` before its `try`. A database-clock failure therefore escapes raw, contradicting I-5. Fixing this changes a P1 Application class, so name it as in scope or not.
- **(c)** A `ZoneRules::localDateOf` failure is unmapped: a zone removed by a tzdb upgrade, or a year above 9999.
- **Recommendation:** add an exception-to-outcome table for each port method and each consumer, with a test per row.

**F-7 MINOR: I-3 "nothing is rewritten" has no test**
- **Recommendation:**
  - a `BEFORE UPDATE OR DELETE` trigger on `org_calendar_time_zone_settings` (existing precedent), with a test;
  - `UNIQUE(organisation, sequence)`;
  - a check that `effective_from` strictly increases.

**F-8 MINOR: test gaps in I-8 and I-9**
- Add: `existenceStart` with the store unavailable gives `Unknown`; `today` for a non-routed organisation.
- The I-9 boundary test must use a day **equal to** the existence start, plus start−1, so that the `<=` planted fault actually fails.

**F-9 MINOR: the isolation test is weak** (§7 P2-5)
- "Routed to B, A's calendar is absent" is trivially true with one database per organisation.
- **Recommendation:**
  - assert that `find`, `save` and `add` for A are refused while routed to B;
  - add a constraint tying the `organisation` column to `organisation_identity`, which the organisation migration set permits.

**F-10 MINOR: file list incomplete** (§3)
- Missing:
  - the provider registration in `config/app.php`;
  - dev/test-only gating per D-288;
  - the `InMemoryUnitsAsAt` double;
  - a citation of `GovernanceOrganisationalPurityTest`, which constrains P3a. Note that the `DateTimeImmutable` cross-check is allowed only under `tests/`.

**F-11 MINOR: dependency statements are stronger than the evidence** (§9)
- The master plan still lists S-4's dependency as "PL-13 P3 delivered" (`…minimal-execution-plan.md:58`), and D-411 says the sequence is unchanged. The plan should propose an annotation rather than assert "S-4 needs P3a".
- S-4's D-205(1) upper bound (effective date not after the recording date) needs a recording "today" for Membership. That belongs to MEM-06/S-4, so P3a alone does not fully unblock S-4. Say so.

**F-12 NIT**
- Widen the `organisations.timezone` guard to the Governance P3b adapter (D-239 binds consumers too).
- Cite the D-371 production gate (no production recording before a correction procedure) in §4.
- Do not present "P2 must merge before S-3" as decided: the master plan says no order is decided.

## Invariant → test coverage (judgment)
| Invariant | Coverage |
|---|---|
| I-1, I-4, I-10 | Adequate |
| I-6, I-11 | Adequate, subject to F-9 |
| I-3, I-5, I-8, I-9 | Partial (F-6, F-7, F-8) |
| I-2 | Infeasible as written (F-4) |
| I-12 | Untested (F-3) |

**The planted faults:**
- P3a's offset +1: meaningful.
- P2's removed version check: meaningful.
- P3b's `<=`: meaningful only once F-8's exact boundary day is in the test.

Missing invariants to add: the "now" source (F-3), lock discipline (F-1), and the exception-mapping table (F-6).
