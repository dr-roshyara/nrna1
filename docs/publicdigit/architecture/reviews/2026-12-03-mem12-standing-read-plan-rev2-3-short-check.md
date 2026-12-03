# Short check: MEM-12 standing read plan Rev 2.3 (`e21120fcf`)

**Reviewer:** fresh, independent, read-only. **Subject:** `docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md` Rev 2.3, checked against `git diff cb71061bd e21120fcf`, the Rev 2.2 short check (M22R-1 … M22R-5) and the code.

## Verdict: **ACCEPT WITH CORRECTIONS**

Rev 2.3 handles M22R-2 through M22R-5 properly. The M1-T6 change is held at a real decision gate and is not applied silently. The M1-T8 GREEN assertions are now positive. The wording fixes are in place. The new M22R-1 mechanism works in the **B iteration of the reads**, but as written it **breaks the test's own setup**, so it never reaches the RED it requires (M23R-1, MAJOR).

The cause is that the fault opens a connection with the same name as the routed connection. `OrganisationConnectionFactory` derives the name from the organisation id alone. So in A's setup the fault's `establish`/`release` purges the routed A connection, and the very next write fails with `InvalidArgumentException` before line :653 is reached. A one-line guard in the fault text fixes this. Two smaller M1-T8 precision points remain (M23R-2).

## M22R-1 … M22R-5

| Id | Status | Evidence |
|---|---|---|
| M22R-1 | **PARTLY** | Plan §9, B0 T-4 row: the fault opens A's database through `app(OrganisationConnectionFactory)->establish(new ResolvedOrganisation(A, registry->find(A)->locator()))`, builds `new PostgresMemberRepository($ctx->connection, $this->clock)`, and calls `release` in a `finally`. RED is required at :653 in the B iteration only, and the S-6 exclusion is stated. The signatures match the code: `establish(ResolvedOrganisation)` :38, `release(OrganisationContext)` :94, `ResolvedOrganisation(TenantId, DatabaseLocator)`, `PostgresMemberRepository(Connection, LedgerClockReader)` :58, `ServedOrganisationRepository::find(): ?ServedOrganisation`. **But setup fails (M23R-1).** |
| M22R-2 | **ADDRESSED** | The premise is corrected: `ContainerRoutedOrganisation::isRegistryRouted` returns `false` for a non-current organisation (:37–38), so no substitution is needed. Decision gate G-M1T6 is in §9 and §14 Q2. Option (C) is withdrawn. The interim state is (B), all production bindings real. The proposal sits in the D-491 draft as P-5′ (`docs/publicdigit/reviews/2026-12-03-pbdigit433-d491-draft-principal-decisions.md`:27, "Until confirmed, Rev 2.3 keeps (B)"). It is not attributed to D-490. |
| M22R-3 | **ADDRESSED** (minor precision, see M23R-2) | §9 M1-T8 now requires: `closed_through` = R_call and strictly greater than before (consistent with `LedgerClockCloser.php`:75–78); complete answers; per-organisation `seq`/term; the unknown holder empty; a τ defined from scripted readings. The weak `≥` is gone. |
| M22R-4 | **ADDRESSED** | §9: "Membership's per-organisation tables plus `outbox_events`", with the Platform, Governance and Organisation tables named out of scope; R-6 updated to match. |
| M22R-5 | **ADDRESSED** | §9 harness: `MembershipThroughRoutingTest.php` fixture (setUp :85–116, `routedTo` :142–152); `MembershipPostgresTestCase` alone has no routing support. |

## Answers

**(2) Is the explicit-connection fault technically valid, and does RED occur at :653 in the B iteration only?** Partly. The types, container availability and B-iteration behaviour are all valid:
- **Container availability:** inside the faulted method, the factory (:111) and the registry (:112) are both available from the container.
- **Clock:** `$this->clock` exists on `RoutedMemberRepository`.
- **Connection naming in the B iteration:** while the test is routed to B, A's connection name `org_0b9e…` differs from B's `org_1c8f…`, and A's configuration was cleared by the earlier `release`. So `establish` succeeds and the routed B connection is untouched.
- **Release:** `release` in the `finally` clears only A's name.
- **The B-iteration RED:** :651 passes because the boundary closes on B's own connection. `findByHolder(B, PB)` on A's database returns null, because `PostgresMemberRepository.php`:107–108 filters on `organisation_id`. `assertSame(1, 0)` then fails at :653.

**It fails earlier, in setup.** `recordAttested(A)` (:644) runs routed to A. `RecordAttestedMembershipHandler` calls `findByHolder` through `DecideAndAppend::run` (`$find()` :66; handler :65). The sequence is:
1. `appliedCommand` runs on the routed connection X_A.
2. The faulted `findByHolder` calls `establish(A)`, which runs `DB::purge('org_<A>')` and disconnects X_A (factory :48). The fault's own `release` then sets the name's configuration to null (:99–103).
3. `create()` goes through `on()` and gets X_A back. X_A has no PDO, so it reconnects through `DatabaseManager::reconnect('org_<A>')`.
4. That reconnect throws `InvalidArgumentException: Database connection [org_…] not configured` (`DatabaseManager::configuration` :220–221).

So the test stops at :644 with an unrelated exception. Under S-6 that does not count as evidence. The plan's claims that "the A iteration passes" and that setup succeeds do not hold as written.

**(3) Is M22R-2 handled as a decision gate?** Yes. Options (A), (B) and (C) are stated: (A) is recommended, (B) is the interim, (C) is withdrawn. The change is named as a new Principal decision that alters D-490's direction (§9, §14 Q2, §18 checklist, Authorisation row). Nothing is applied silently. A side note for option (A): the existing comment at :658 says a wrongly passing call "completes". With the organisation check removed, the real source would instead return `SOURCE_NOT_LEDGER`. RED at :660 still holds either way.

**(4) Are the M1-T8 GREEN assertions positive and consistent with how `closed_through` is written and with the scripted clock?** Yes, in substance:
- Each close reads the clock exactly once (`LedgerClockCloser.php`:62).
- `LedgerClockRow::ensure` and the repository's read paths do not read the clock, which matches T-4 scripting one reading per call (:649, :658).
- `closed_through = max(closed, reading)` (:77), so with R_call above the current value, "equals R_call" holds.
- The `seq` and term assertions mirror T-4 (:653–656).

Precision gaps are in M23R-2.

**(5) Regression and scope.** §1.2 and the D-490 bullets are unchanged. Status still says "No implementation is authorised". Commit `e21120fcf` touches only the plan (1 file, +43/−19). The other files in the `cb71061bd..e21120fcf` range come from the intermediate commits `7a37774d9` and `779e0559f`.

## Findings

- **M23R-1 (MAJOR).** As written, the B0 T-4 fault (§9) breaks setup at :644. The fault's `establish`/`release` of A uses the same connection name as the routed A connection, because names derive only from the organisation id (factory :27–30, :46). In A's `recordAttested`, the handler's `findByHolder` (:65) purges the routed connection, and the next `create` throws `InvalidArgumentException`. RED at :653 is never reached.
  - **Correction (text only):** the fault opens A's database **only when the routed organisation is not A**. For example: `if ($tenant->value() === <A>) return $this->on($tenant)->findByHolder($tenant, $holder);`, and otherwise the explicit establish/repository/release path. The meaning stays "the read always uses A's database".
  - With the guard, B's setup works: `findByHolder(B, PB)` on A returns null, then `create` runs on B. The A iteration passes, and RED is at :653 in the B iteration only.
  - The plan should also state that the setup's `findByHolder` call (handler :65) passes through the fault.
- **M23R-2 (MINOR).** M1-T8 precision:
  - (a) `closed_through` is NULL until the first close: the column is nullable, and `LedgerClockRow` inserts only `organisation_id`. So "strictly greater than its value before" is undefined for the first call. State "NULL or < R_call".
  - (b) The closer does not advance if the reading is below `last_recorded_at` (:65). State R_call > max(`last_recorded_at` (100), `closed_through`), strictly increasing across the three calls.
  - (c) The answer's accessor is `closedThroughMicros()` (`CoverageKnownAtAnswer.php`:31), not `closedThrough`. The table column is a `timestamptz(6)`, so compare it through the `InstantMicros` micros expression, not the raw value.

## Limitations

No test was run. Laravel purge/reconnect behaviour was read from `vendor/laravel/framework` (`DatabaseManager` :299–331, :214–222; `Connection` :1012–1031), not executed. `DecideAndAppend`'s ordering (`answerFromKey`, then `$find`, then `$create`) was read from source. I did not review the D-491 draft beyond P-5′, P-8 and §5–6, and I did not review the S-5 plan.

## Confirmation

I changed no file, made no git write, ran no tests or scripts, and did not read `.env`.
