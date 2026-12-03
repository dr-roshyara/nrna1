# Short check: MEM-12 standing read tactical plan, CANDIDATE Rev 2.2

**Subject:** `docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md`, Rev 2.2 (`cb71061bd`), compared with Rev 2.1 (`1f088a8d1`) using `git diff 1f088a8d1 cb71061bd -- <plan>`.
**Reviewer:** a fresh, independent, read-only session. I wrote nothing under review. I recommend; the Principal decides.
**Date:** 2026-12-03. Line numbers refer to the plan as committed at `cb71061bd`.

## 1 Verdict: ACCEPT WITH CORRECTIONS

Rev 2.2 answers M21R-1, M21R-3, M21R-5, M21R-6, M21R-7 and M21R-8 in full. The M1-T8 property is now objective: four bindings, a named table set, the routed connection, non-vacuity, an all-column digest, the clock table excluded and asserted on its own, and the validity condition. The INV-K inventories are repeatable and say "expected to hold".

Two places still rest on a premise the code does not support:
- **M22R-1 (MAJOR).** The B0 T-4 fault is now in the right method, but as written it cannot run. While the test is routed to B, "organisation A's routed connection" does not exist:
  - `connectionFor(A)` throws `NotTheRoutedOrganisation`;
  - A's connection was purged when the earlier routing ended.

  So the natural reading of the fault fails by exception before `:653`, and S-6 would stop it. This is the same "wrong reason" pattern as M21R-2.
- **M22R-2 (MINOR, a choice for the Principal).** M1-T6's reason for substituting the source is factually wrong. The real `RegistryRoutedLedgerSource` returns `false` for a non-current organisation; it does not throw. The existing B0 T-4 already makes the same routed cross-organisation call with all production bindings (`:659–660`).

Both corrections are text only. Neither changes the plan's direction. I reasoned from the code and ran nothing.

## 2 M21R-1 … M21R-8

| Id | Status | Evidence |
|---|---|---|
| M21R-1 | **ADDRESSED** | Property restated :211 and :276 (crit. 4). Four bindings :222–226, which match provider :115–122. `closed_through` asserted explicitly :240. Clock table excluded :233. R-6 corrected :326. R-7 validity condition :242, :327 (`LedgerClockCloser.php` :40; provider :126–129; `ScheduledResignationExecutor.php` :64). See M22R-3 on how strong the `closed_through` assertion is. |
| M21R-2 | **PARTLY** | Fault moved to `findByHolder` only, with the reason given (:208). RED required at :653/:654. S-6 extended :313, :250. **But the fault's mechanism cannot be implemented as worded (M22R-1).** |
| M21R-3 | **ADDRESSED** | Tables named :227–233. Routed connection :234. Non-vacuity :235. Digest expression :236. Registry out of scope :241. Scope wording: M22R-4. |
| M21R-4 | **PARTLY** | Real and substituted bindings, the reason and the RED assertion are all stated (:213–219). The stated reason is wrong, and the test duplicates B0 T-4 :659–660 (M22R-2). |
| M21R-5 | **ADDRESSED** | Tests go into `MembershipThroughRoutingTest` (:246, :302), with no support file. R-5 corrected :325. One leftover sentence at :202 (M22R-5). |
| M21R-6 | **ADDRESSED** | Establishment search widened to every write naming `org_memberships`, including `scripts/` (:178). Preservation inventory stated (:182). "Expected to hold by construction; evidenced only by …" (:179). |
| M21R-7 | **ADDRESSED** | "(this)" appears only on Rev 2.2 (:20). The withdrawn list is relabelled (:21). M12R-1 no longer says "owner proposal" (:333). M12R-12's "§14 Q1" (:344) now correctly points to MP:35. "Where in the plan" header (:331). |
| M21R-8 | **ADDRESSED** | :193 and :295 attribute the timing to Rev 1's PQ-6 recommendation (a). |

## 3 Answers

### Q2: is M1-T8 objectively verifiable and non-vacuous?

**Mostly, yes.**
- The bindings, tables, connection, digest and exclusions are all stated.
- The non-vacuity before the calls (≥ 1 fact and ≥ 1 C1 row per organisation) is stated.

**Completeness of the named table set.**
- **Complete for Membership and C1.** The per-organisation Membership migrations create ten tables: `org_memberships`, `_facts`, `_commands`, `_ledger_clocks`, `_scheduled_resignations`, `_declaration_commands`, `_push_receipts`, `_push_groups`, `_push_receipt_facts` and `_held_parts`. The plan names all nine non-clock tables plus `outbox_events`.
- **Not complete for the per-organisation database as a whole.** `config/organisation_routing.php` :21–26 also applies the following tables, and the plan does not name them:
  - Platform: `organisation_identity`, `platform_migration_executions`;
  - Governance: ten `gov_*` tables;
  - Organisation: `org_calendar_*` (three tables), `org_member_numbers`, `org_person_records`.

  The stated property ("no Membership fact, membership, command or C1 event") does not need them. But :227 and R-6 describe the set as derived "from the per-organisation migrations", which is ambiguous (M22R-4).

**The planted fault is caught.**
- `org_membership_facts` has no trigger in the per-organisation set.
- `findByHolder` runs on every `byPersonRefs` key after the boundary closes (`CoverageKnownAt.php` :55, :75–80), including for τ-before-facts and for the unknown holder.
- An UPDATE that changes a value alters `md5(string_agg(t::text …))`. The fact primary key `(organisation_id, membership_id, seq)` (300100 :54) gives a deterministic ORDER BY.

**Two weaknesses (M22R-3):**
- In GREEN, nothing asserts that the calls actually reached the boundary and the repository. Only the RED run shows that.
- The "advance" assertion is `≥`, which also passes when nothing advanced.

### Q3: the T-4 fault location and RED at :653/:654

**The location is correct.** `findByHolder` (:43–46) is a read only. The setup's writes go through `create`/`append` → `on()` and stay unaffected.

**The mechanism as worded cannot run.**
- `RoutedOrganisationConnection::connectionFor` throws `NotTheRoutedOrganisation` for any organisation that is not the current routed one (interface :18; `RoutedMemberRepository` docblock :22–23).
- `routedTo` releases its context (:150), and `OrganisationConnectionFactory::release` purges the named connection (factory :18, :94).
- So in the B iteration, "A's routed connection" is neither obtainable nor cached. A fault written as `connectionFor(A)` throws at :650, before :653.

**If the fault opens A's database explicitly, RED does occur at :653 with setup intact.** For example, the fault can call `OrganisationConnectionFactory::establish` with A's registry locator, build a `PostgresMemberRepository` on that connection, and release it afterwards. Then:
1. The A iteration passes, because A reads its own database.
2. In the B iteration, :651 is complete: the boundary closes on B's own connection.
3. `findByHolder(B, PB)` on A's database filters `organisation_id = B` (`PostgresMemberRepository.php` :108) and returns null.
4. The own item is empty, so `assertSame(1, 0)` fails at **:653**.

### Q4: is the M1-T6 arrangement sound?

**GREEN: yes.** `answer` refuses at :68–71, before the source, boundary or repository is reached.

**Under the planted fault, with the source double returning `false` for O_B:** the call returns `SOURCE_NOT_LEDGER`, and the test fails at the `CROSS_ORGANISATION` assertion. Yes.

**The increment is real.** The working organisation comes from the real `RoutedWorkingOrganisation` → `ContainerRoutedOrganisation::current()`. The unit test uses a stub (`CoverageKnownAtTest.php` :42, :180–188).

**The reason for the substitution is wrong.** The real source calls `ContainerRoutedOrganisation::isRegistryRouted`, which **returns `false`** when the organisation is not the current one (:37–38); it does not throw. So with **all four production bindings**, the faulted call also returns `SOURCE_NOT_LEDGER` and fails at the assertion. The boundary and the repository are never reached.

**It duplicates existing coverage.** That is exactly what B0 T-4 :658–660 already does: routed to `$own`, it asks for `$other` and asserts `CrossOrganisation`, with the production bindings. Its comment at :658 anticipates this fault.

**Alternatives for the Principal:**
- **(A) Recommended.** Write no new M1-T6 test. Plant "organisation check removed" (`CoverageKnownAt.php` :68–71) against the existing B0 T-4, with RED at **:660**. All bindings stay real, and this is consistent with "B0 T-4/T-5 reused, not duplicated" (D-490).
- **(B)** Keep a new M1-T6 with all production bindings and no double. Same RED, but it duplicates :659–660.
- **(C)** Keep the plan's arrangement. It works, but it substitutes a binding without need, and its stated premise must be corrected.

### Q5: regression, authorisation and scope

- **No regression.** §1.2 :31–50 is unchanged in substance from Rev 2.1, and the D-490 items are intact (§14 :318; §21).
- **Nothing authorises implementation.** See header :5, §11 M-1 "its own go" :293, and §18 :387.
- **Scope of the commit.** `git show --stat cb71061bd` shows only the plan (+88/−31).
- **D-491.** The header says the decision is "to be recorded as D-491" (:6). Commit `7a37774d9` states that D-491 is drafted, not recorded. That is consistent.

## 4 Findings

| Id | Severity | Location | Finding | Correction |
|---|---|---|---|---|
| M22R-1 | MAJOR | §9 B0 T-4 row :208 | "The read always uses organisation A's routed connection" cannot be obtained while routed to B. `connectionFor(A)` throws `NotTheRoutedOrganisation`, and A's connection was purged at release (factory :94). The natural implementation fails at :650, not :653. | Specify that the fault opens A's database itself: `OrganisationConnectionFactory::establish` with A's registry locator, a `PostgresMemberRepository` on that connection, released afterwards. State that RED is expected at **:653** in the B iteration (:654 is not reached). Make this a precondition of S-6. |
| M22R-2 | MINOR (Principal choice) | §9 M1-T6 :210, :213–219; §22 :421 | The real source returns `false`; it does not throw (`ContainerRoutedOrganisation.php` :37–38). The substitution is therefore unnecessary. The routed cross-organisation call with all production bindings already exists at B0 T-4 :659–660. | Choose (A), (B) or (C) from Q4. I recommend (A). At minimum, correct the premise at :216. |
| M22R-3 | MINOR | §9 M1-T8 :237–240 | GREEN does not show that the calls reached the boundary and the repository. `≥` does not show an advance. The fixture's clock is scripted, and an unexpected reading throws (:113), so "τ now" has no real meaning in this fixture. | Assert that each call's answer is complete (or is the expected refusal for τ after the boundary). Assert that `closed_through` equals the scripted reading, or is strictly greater than before. Express τ relative to the scripted readings. |
| M22R-4 | OBSERVATION | :227; R-6 :326 | The table set is complete for Membership and C1. The other tables in the per-organisation database (Platform, Governance, Organisation) are not named, while the text says "from the per-organisation migrations". | Say "Membership's per-organisation tables plus `outbox_events`". Either list the other contexts' tables as out of scope, or include them at no real cost. |
| M22R-5 | OBSERVATION | §9 :202 | "The routed harness is `MembershipPostgresTestCase` (as `MembershipThroughRoutingTest`)" sits awkwardly with R-5 :325. | Point to `MembershipThroughRoutingTest`'s fixture. |

## 5 Limitations
- I ran no test. Every RED and GREEN statement above is reasoned from the code.
- I did not read the B0 plan, D-490 or D-491. I did not read the S-5 plan.
- The table inventory is based on grep over the four migration paths in `config/organisation_routing.php`. Tables created dynamically elsewhere would be missed.
- I re-verified only the M21R rows and the code the brief named.

## 6 Confirmation
I created, edited and deleted no file, and made no git write. I ran no test, migration or script, and did not read `.env`. Commands run: `git show`/`diff`/`log`, `cat`, `sed`, `awk`, `grep`, `ls`.
