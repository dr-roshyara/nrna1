# PBDIGIT-445 (proposed) in-force members plan Rev 1: independent review

- **Commissioned by:** Session A, 2026-12-09. This review is mandatory before implementation (EKS-127 D3).
- **Reviewer:** an independent, read-only subagent that did not write the plan. It ran nothing.
- **Object:** `docs/plans/20261209-0832-in-force-members-k4-root-audience-plan.md` Rev 1 (`07d063839`), under D-533.
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: REVISE (text only; the approach holds)
- **Sound and consistent with the records:** Q-1 (a), Q-2 (a), Q-5 (a), and K-4a as D-354's interim root audience.
- **Not ready to approve, because:**
  - **the K-4a.1 path list will hit stop conditions at GREEN.** Two existing guards are unlisted, as are the routed repository and the test double. The same omission caused S-5's D-495 stop.
  - **the INV-K proof is narrower than MEM-12's approved method,** and it omits D-490's preservation obligation.
  - **Q-7 rests on a false premise** and misapplies D-367.

## Code facts the plan states
| Claim | Result |
|---|---|
| C2 offers `byMembershipIds` and `byPersonRefs`, `MAX_KEYS = 1_000`, complete or refused | **True:** `CoverageKnownAt.php`:31, :42, :52, :65–80 |
| No member listing exists | **True for the ledger** (`MemberRepositoryPort.php`:28–30; `PersonRecordRepository.php`:36–51). "Anywhere" overstates it: legacy, non-authoritative code lists members (e.g. `MarkOverdueMembers.php`) |
| `AdmitMemberHandler` has no caller | **True.** Two code paths create a membership (`AdmitMemberHandler.php`:74, `RecordAttestedMembershipHandler.php`:79); one `INSERT INTO org_memberships` (`PostgresMemberRepository.php`:121) |
| S-5 obtains R before recording | **True:** `ImportRowExecutor.php`:279–303; `ReferenceCompletion.php`:57–59; then the recorder at :319; `MembershipAttestedMembershipRecorder.php`:52 |
| Membership `Instant` unit "unverified" | **Verifiable: epoch microseconds** (`InstantMicros.php`:10–13; `PostgresLedgerClockReader.php`:18). Organisation's is also microseconds (`Organisation/Domain/Calendar/Instant.php`:8–21). The translation is the identity |
| K-7 `forOrganisation(TenantId, Day)`, no consumer | **True:** `ParticipationRuleAsAt.php`:28 |
| The records cited | Correct, except **D-367, which is misapplied** (P445-6) |
| M-1's line anchors after the S-5 merge | **Still valid** |

## Findings
| Id | Sev | Finding | Evidence | Recommendation |
|---|---|---|---|---|
| P445-1 | **MAJOR** | The adapter must import `Membership\Application\Organisational\…` and `Membership\Domain\Organisational\…`. `MembershipLedgerIsolationTest` forbids both outside a file allowlist, and the plan does not list that test (the D-495 stop in S-5). | `tests/Architecture/MembershipLedgerIsolationTest.php`:26–46; register :3066 | List the test. The Principal grants an exact-file allowlist entry for the adapter (D-495 pattern), replaced later by PBDIGIT-398 |
| P445-2 | **MAJOR** | `referencesCarried` fails the architecture test that pins the port's exact method set (the D-75 / D-392 (10) "no matching mechanism" guard). | `tests/Architecture/OrganisationPersonRecordBoundaryTest.php`:96–104 | List it. The Principal decides that a listing of R is not a matching mechanism; extend the pinned list, citing the decision |
| P445-3 | **MAJOR** | Not every implementer is in the plan: `RoutedPersonRecordRepository` and `InMemoryPersonRecordRepository` (the double) also implement the port. | — | Add both; reclassify |
| P445-4 | **MAJOR** | C2's signature requires Membership **Domain** types (`PersonRef`, `Instant`). D-490 (MEM-12 §8 :198) says any other `Membership\…\Organisational` type must fail, and the A-3 ratchet rejects unlisted imports, so Q-3 (b) is not viable. | `CoverageKnownAt.php`:15, :18, :52; `ArchitectureRatchet.php`:201; precedent `published-language.json`:19 (`AttestedCitation`) | Q-3 becomes a list for the Principal: `CoverageKnownAt`, `CoverageKnownAtAnswer`, `CoverageKnownAtItem`, `CoverageInterval`, `CoverageKnownAtRefusal`, `Domain\Organisational\PersonRef`, `Domain\Organisational\Instant` |
| P445-5 | **MAJOR** | The INV-K inventory checks only who calls the handlers. The approved method also requires the callers of `MemberRepositoryPort::create`, every write naming `org_memberships` in `app/`, `database/`, `routes/`, `scripts/`, and the **preservation** inventory (omitted). A caller list cannot prove "R first". | MEM-12 :183, :187; migration `…500200_create_organisation_person_records.php`:47, :88–110 | K-4a.2 runs both inventories, asserts the triggers, and cites S-5's tests for the order |
| P445-6 | **MAJOR** | Q-7's premise is false. C2 has no date `d`: `knownAt` filters by `recordedAt`. The blueprint's `d` is T-2's. In MEM-12, `d` is the consumer's `asOf`, and τ is deferred to S-7 (M12R-17, D-490). D-367's "as known now" concerns K-7, not K-4. | `CoverageKnownAt.php`:42, :52; `Member.php`:168–173; blueprint :142; MEM-12 :172–174; register :2316 | Withdraw Q-7. K-4a takes τ from its caller and evaluates no consumer date |
| P445-7 | MEDIUM | "Every covered member" (Q-8) is undefined. A record with R and no membership gives an empty item (the founding registrar; a row S-4 refused). "Covered" could mean coverage ever, or coverage that contains the date of τ. | `CoverageKnownAt.php`:58; blueprint :204 | Define it. If it filters by a date, use `OrganisationCalendarQuery::localDateAt(τ)` (:40, A-03), with its refusals |
| P445-8 | MEDIUM | τ versus the closing step: C2 refuses τ > `closedThrough`; the closer returns the last committed value under contention, and throws inside a transaction. | `CoverageKnownAt.php`:27, :76–77; `LedgerClockCloser.php`:45–47, :83–90 | State: the same τ for every chunk; no enclosing transaction; a `BOUNDARY_NOT_CLOSED` refusal carries `closedThrough`; S-7 chooses τ |
| P445-9 | MEDIUM | The Instant unit is settled, yet left "to verify". | (code facts) | State it as fact; keep a pinning test; drop or recast stop condition :134 |
| P445-10 | MEDIUM | Q-4's tripwire would fail on day one (the S-5 recorder names Membership types), contradicts §3 :57, and duplicates the allowlist mechanism. | `MembershipAttestedMembershipRecorder.php`:8–11 | Use the D-495 exact-file allowlist plus A-3; no new tripwire |
| P445-11 | MEDIUM | Placement goes against convention: consumer-facing queries live in `Application/Published/`. `UnitId` does not exist; `RootUnitIdentity` returns a string. | `Application/Published/*`; `RootUnitIdentity.php`:22 | Put the query and its answer in `Application/Published/`; take the D-280 root-id string; no unit value object before S4 |
| P445-12 | MEDIUM | No succession path to S4. D-354: S4 "replaces or extends" (precedents D-280, `InterimRootUnitsAsAt`). | PBDIGIT-403 :13, :28 | A contract test that S4-f must also pass; note it in PBDIGIT-403 |
| P445-13 | MEDIUM | The refusal list is incomplete (`PersonStoreUnavailable`, `NotTheRoutedOrganisation`). Both stores must be read on the same routed organisation; the legacy central `org_memberships` is a different store. | `PersonRecordRepository.php`:35–48 | State that K-4a runs routed only, with the full refusal list |
| P445-14 | LOW | Where is the "records without R" count reported? In K-4's published answer it would expose a non-member count. | plan :108 | Evidence or a log entry only |
| P445-15 | LOW | K-7's F6 (vocabulary) bears on K-4's answer shape. | D-368 (register :2317) | K-4a passes raw intervals; it does not pre-empt F6 |
| P445-16 | LOW | Code facts cite a non-durable discovery report. | plan :22, :148 | Cite file:line in the plan |
| P445-17 | LOW | No Progress section; the risk-tier paths omit the guards, tests, routed repository, double and `published-language.json` (R2 per MEM-12 §12). | plan :80–91 | Reclassify the full list; add Progress |
| P445-18 | LOW | Date-dependent test risk: Ada's term ends 2027-01-14. | `ExecuteAttestedImportPostgresTest.php`:278 | Assert intervals or a pinned date |
| P445-19 | LOW | Q-2 is in effect decided by D-354 and the roadmap; the S-7 row lacks K-4. | `DEVELOPMENT-STATUS.md`:270; first-journey :61 | Present Q-2 as a confirmation; update the S-7 row on approval |

## Opinion on each question
- **Q-1:** (a), but only once INV-K is evidenced per P445-5. **What could defeat the inventory:**
  - a handler resolved by a class name held in a string;
  - raw SQL or ops tooling writing to `org_memberships`;
  - a new caller of `create` inside Membership;
  - a migration that drops or bypasses the triggers;
  - a non-routed binding pointing at the central store;
  - order: a caller list cannot prove "R first", so S-5's tests carry that.
- **Q-2:** (a), framed as a confirmation of D-354.
- **Q-3:** (a) is the only viable option, with the exact list of P445-4. K-4's own answer types are not listed until a consumer imports them.
- **Q-4:** neither option; use the D-495 allowlist plus A-3.
- **Q-5:** (a).
- **Q-6:** (a) is fine; (b) would also be safe.
- **Q-7:** withdraw it.
- **Q-8:** (a), once "covered" is defined.
- **Missing questions:**
  - the two guard edits (P445-1, P445-2);
  - the date filter for belonging (P445-7);
  - the succession contract (P445-12);
  - the refusal vocabulary and placement (P445-11, P445-13).

## Matters for the Principal
1. **Two existing guards must change,** each by an explicit decision, as D-495 was:
   - an exact-file allowlist entry in `MembershipLedgerIsolationTest`;
   - an extension of the port method list pinned under D-75 / D-392 (10).
2. **Publishing C2 lists Membership Domain value objects** (`PersonRef`, `Instant`). A precedent exists (`AttestedCitation`), but D-490 is worded more narrowly.
3. **Withdraw Q-7.** τ is S-7's choice (M12R-17), and D-367 concerns K-7.
4. **Decide whether K-4a filters scope membership by a date.** If so, use the organisation-local date of τ (A-03), not S-6e's "today".
5. **A text-only Rev 2** for P445-1 … P445-13, then a short check. No architectural direction changes.
