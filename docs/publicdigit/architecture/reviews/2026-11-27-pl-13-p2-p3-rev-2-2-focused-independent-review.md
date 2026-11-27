# PL-13 P2/P3 candidate plan Rev 2.2: focused independent review (saved verbatim)

| | |
|---|---|
| **Status** | **A REVIEW. It decides nothing, accepts nothing and authorises nothing.** The candidate plan stays NOT ACCEPTED |
| **Reviewed** | `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md`, Rev 2.2 at commit `91c0d1475` (Rev 2.1 `2e37fc0ab`); story PBDIGIT-416 |
| **Reviewer** | a fresh, independent, read-only subagent commissioned by Session A on 2026-11-27, with the repository and a written brief only (not one of the two earlier reviewers, and without Session A's reasoning). It edited nothing |
| **Session A's spot-check** | confirmed in the code: R2-1 (exactly 19 test files construct the two handlers, and `GovernancePostgresTestCase` is not one of them); R2-5 (D-297 (3) authorised "the `UnitsAsAt` port and its contract test (D-276, D-280)"). The other facts were not separately re-verified |
| **Next** | Session A's position is given in the reply to the Principal. Any Rev 2.3 and any decision record need their own go |

---

# Focused review: PL-13 P2/P3 candidate plan, Rev 2.2 (`91c0d1475`)

**Verdict: ACCEPT WITH CHANGES.** I found no blockers and no conflict with any accepted decision. N-1 and N-2 are substantively resolved. What remains is test-specification gaps, one wrong file count, one unspecified logging mechanism, and one decision that should be recorded. This review authorises nothing. The plan's §1, §4 and §13 consistently say "not accepted, not authorised", and nothing in it implies an implementation go.

## Verified facts (code at `91c0d1475`)
- **Pipeline order:** `RecordingPipeline::run` does `recall`, then the authority check, then `decide`, then `recall` again, then the closure. A `GovernanceOutcome` returned from the closure passes through unchanged (`app/Contexts/Governance/Application/Organisational/RecordingPipeline.php:35-68`). The `@param` already allows `GovernanceOutcome` (l.32).
- **Rollback:** `PostgresGovernanceStore::decide` rolls back when `commit()` was not called. It refuses to run inside an open transaction (`Infrastructure/Organisational/PostgresGovernanceStore.php:123-145`). So a `waiting` from the closure records nothing, and a `prepare` that runs before `run` cannot affect the transaction.
- **Closure order:**
  - Establish: `IdAlreadyUsed` → basis → `Day::of` → `asAt` (`EstablishOrganHandler.php:40-50`).
  - Attach: `UnknownOrgan` → basis → `Day::of` → `asAt` (`AttachUnitHandler.php:39-48`).
  - The only callers of `asAt` in `app/` are these two handlers. Nothing in `app/` or `routes/` constructs or resolves either handler.
- **Constructing test files:** exactly 19 test files construct the handlers: 11 Feature and 8 Unit. **`GovernancePostgresTestCase` is not one of them.** It builds `InMemoryUnitsAsAt` (l.84), and all 11 Feature tests take their `$this->units` from it.
- **In-memory store:** `InMemoryGovernanceStore::decide` just returns `$work()` (`tests/Unit/.../Doubles/InMemoryGovernanceStore.php:101-104`).
- **Current contract:** `UnitsAsAtContractTestCase` has 5 cases, all over two organisations. The interim adapter's contract subject is an anonymous wrapper that routes to whichever organisation is asked (`tests/Unit/Contexts/Governance/Infrastructure/Organisational/InterimRootUnitsAsAtTest.php:52-60`).
- **Purity test:** `GovernanceOrganisationalPurityTest` checks only `use` imports in Application (l.105), not inline fully qualified class names.
- **`isKnown` has another caller:** `ZoneRules::isKnown` is also called to validate input (`Organisation/Application/Calendar/EstablishTimeZoneHandler.php:47`). The vanished-zone check would sit in `OrganisationCalendarQuery`, which is in Application/Published.
- **Clock port:** `OrganisationClock::now()` takes no organisation.
- **Manifest (N-2):** the plan never modifies the manifest. §3 l.105, §8 l.390-396, §11 l.434, §12 l.450-457 and R-2 all agree, and D-254 / D-288 (B) are respected.
- **The approval gate in local/testing:** it still protects a database that carries the marker (`Platform/Infrastructure/MigrationApproval/EnvironmentAndMarkerClassifier.php:33-40`).
- **Decision record:** the register's next free number is D-420. The two-phase port is recorded only in the plan, in PBDIGIT-416 and in DEVELOPMENT-STATUS.

## N-1 … N-8 resolution

| # | Status | Note |
|---|---|---|
| N-1 | **Resolved (design)**, test-spec residue | No caller passes an Organisation fact in. There is no other-context I/O inside the lock. D-356 is met: the refusal comes from the interim adapter's view. D-336 (3) is met: the contract is extended. See R2-2 and R2-4 |
| N-2 | **Resolved** | No manifest edit and no drafting command; the proposed entry goes in the evidence; the update is left to PBDIGIT-414 |
| N-3 | **Resolved** | Row 6 matches the code. Row 7 is imprecise (R2-6) |
| N-4 | **Partly resolved** | The lock-aware double is well designed. The file count is wrong (R2-1) |
| N-5 | **Resolved in substance** | The decision not to add a refusal case is sound (below). The logging mechanism is unspecified (R2-3) |
| N-6 | **Resolved** | l.95, l.192, l.205; the `InterimRootUnitsAsAt` docblock is covered by the file list |
| N-7 | **Partly resolved** | The Day-0 default is only in `CommandTestCase`; `GovernancePostgresTestCase` also needs it (R2-1) |
| N-8 | **Resolved** | |

**Judgment on N-5:** widening `CalendarRefusal::Unavailable` instead of adding a case is sound. There is no consumer of `CalendarRefusal` outside Organisation's own tests. The Governance reaction (wait) is the same, and the repair is operational in both cases. The vanished-zone case affects only `today`, which has no consumer in P3b, so the existence boundary does not depend on it. This passes the model-integrity test: it is another value of an existing dimension, not a new dimension.

## Judgments on the two-phase design (focus 1)
- **Dependency direction:** the interim adapter (Governance Infrastructure) calls Governance's own `OrganisationDays` port, which is bound to a Governance Infrastructure adapter over Organisation's published query. That points inward and is sound. It also keeps the one conversion (I-2) and the provenance rule (I-14) in one place.
- **Ownership (D-276):** the fact is sourced by the adapter that answers, so ownership holds.
- **Lock and rollback (D-339, D-419):** no other-context I/O happens inside the lock, the waiting outcome inside the closure is safe, and the rollback is correct.
- **Staleness (D-378):** the only possible staleness is "not recorded" turning into "recorded" between `prepare` and the lock, and that fails closed. Deferring S4's view freshness (R-12) to S4's plan is appropriate.

## New findings

**R2-1 MINOR: the test-file inventory and the Day-0 default are wrong** (§3 P3b l.199; §7 P3b-11; §15 N-4 and N-7)
- **Evidence:** 19 files = 11 Feature + 8 Unit. `tests/Feature/Contexts/Governance/Organisational/GovernancePostgresTestCase.php:84` is a separate, 20th file, and it feeds `$this->units` to all 11 Feature tests.
- **Change:**
  - list `GovernancePostgresTestCase` separately;
  - set the `Recorded(Day 0)` default there as well as in `CommandTestCase`;
  - do not make the double itself default to a recorded existence, because that would hide fail-closed behaviour.

**R2-2 MINOR: two contract cases cannot be run against every adapter as written** (§3 P3b Contract; §7 P3b-3)
- **Facts:** `InMemoryUnitsAsAt` has no routing, and the interim contract subject always routes to the organisation asked. So "`prepare` for a non-routed organisation" cannot fail for either. The contract also has no hook for counting source reads.
- **Change:**
  - keep the non-routed case adapter-specific by moving the existing `test_f_r4_*` tests (`InterimRootUnitsAsAtTest.php:68-85`) onto `prepare`, or add a `nonRoutedOrganisation()` hook;
  - specify the purity case black-box: `prepare`, then change the source through `givenExistence`, then `asAt` must still give the old answer;
  - state that the five existing cases call `givenExistence` for **both** organisations.

**R2-3 MINOR: the operator-warning mechanism is unspecified** (§3 P2 l.87-90; §6 A)
- **Facts:**
  - The detection sits in `OrganisationCalendarQuery`, which is in Application, where facades are banned.
  - Logging inside `PhpIanaZoneRules::isKnown` would also fire whenever someone enters an invalid zone id at the establish step (`EstablishTimeZoneHandler.php:47`).
- **Change:** name the mechanism. For example: `PhpIanaZoneRules::localDateOf` throws a named Application exception (zone unusable / date out of range) and writes the warning in Infrastructure; the query maps that exception to `Unavailable`. Alternatively, define an Application port for operator alerts.

**R2-4 MINOR: "callers cannot fabricate … by the architecture tests" is stronger than a textual test can show** (§3 l.152; I-14; §7 P3b-9)
- **Change:** require the following, and state that what remains undetectable is left to review:
  - `ExistenceStart` has a private constructor, so it can be built only through its named constructors;
  - the scan is done on tokens and catches anonymous classes, aliased imports and multi-interface `implements` lists;
  - the scan forbids fully qualified `…\Governance\Infrastructure\…` references in Governance Application, which the purity test does not check today.
- **Forward note:** S4's view must not construct `ExistenceStart::recorded`; otherwise I-14 must be revised in S4's plan.

**R2-5 MINOR (governance): the port-shape change binds S4 but is not recorded as a decision** (§3 P3b; §15)
- **Facts:** `prepare` + `UnitsView` replaces the `UnitsAsAt` shape authorised in D-297 (3). Through "same contract test" (D-276's retirement rule, D-280), it also binds S4.
- **Change:** the plan-acceptance act should record this as a decision (next free number D-420). The decision should cite D-297 (3), D-276, D-280 and R-12. There is no conflict; the record is missing, and that is all.

**R2-6 NIT: the precedence table (§6 B)**
- Row 7 should name the actual order: `UnknownOrgan` (`AttachUnitHandler.php:39-41`), then the basis refusal (l.43-45), then the units answer.
- Give the defensive `$view->organisation()` check its own row.
- The last three rows (a stored date `GovernanceDays` rejects; `today`) are unnumbered and belong in a separate conversion table.

**R2-7 NIT: R-12 says "it cannot go stale in EP-01"**
- This contradicts §3 l.153. Reword to: "it can go stale only from not recorded to recorded, which fails closed."

**R2-8 NIT: the approval gate (§8 l.389, §12 l.451)**
- "Where the approval gate is not applied" holds only for an unmarked database (`EnvironmentAndMarkerClassifier.php:35-40`). Add "unless marked".

**R2-9 NIT: the demo note (R-6, §12 l.461)**
- No `app/` or `routes/` entry point resolves either handler. The demo refusal therefore applies only once they are wired; say so.

**R2-10 NIT: under-specified details**
- **`today` and routing:** `OrganisationClock::now()` takes no organisation. State that a non-routed `today` raises `NotTheRoutedOrganisation` before any clock read, and is never answered `Unavailable` (I-6).
- **The spy (§7 P3b-6):** `SpyUnitsAsAt` must return a spying view, and source reads are observed in `InMemoryOrganisationDays`. Name both.

## Regression and decision check
- **Earlier findings:**
  - F-1 … F-12 still hold. F-6 (c) and F-7 are now complete.
  - D-419's outcomes are unchanged (I-9, §6 B).
  - I-1 … I-14 each have a named test; I-14 needs R2-4.
  - §11's acceptance criteria are restored.
- **Stale wording:** no Rev 2.1 wording ("passed in memory as an argument") remains outside the history row.
- **Decisions:** no conflict with D-239, D-254, D-276, D-280, D-288, D-297, D-336, D-339, D-356, D-357, D-371, D-374, D-376, D-378, D-411, D-412, D-415 … D-419, or with master plan rev 4 (A-1, GB-3, S-4 and S-7 dependencies). D-280 and D-297 are relevant here and are not cited in the plan's traceability line; add them.
