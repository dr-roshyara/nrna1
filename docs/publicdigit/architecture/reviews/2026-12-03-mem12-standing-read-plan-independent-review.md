# Independent review: MEM-12 standing read at a point in time, tactical plan CANDIDATE Rev 1

**Subject:** `docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md` (commit `30d287712`, unchanged in the working tree)
**Reviewer:** fresh, independent, read-only session. I did not write the plan. I recommend; the Principal decides.
**Date:** 2026-12-03

## 1 Verdict: REVISE

The plan keeps to D-489 (5) in its overall shape. It authorises no implementation and decides neither A-6 nor S-2b (§7 :125–129). Its direction-rule reading (PQ-1) is correct. Its citations into the B0 plan, the register and M-TDD-01 check out almost everywhere.

Five MAJOR findings stand in the way of approval as written:

1. **PQ-2 (a) rests on a completeness route that the ratified contract rules out.** The plan relies on C1 intake being "caught up to closedThrough" (R-3, :110, :240). CR-01 :29 (D-73) says a consumer *"can never infer from events that it has 'everything up to τ'"*.
2. **Canonical discovery missed CR-01 §2 and §7 and the existing tests that prove them.** The "two times" semantics are already ratified (`asOf`/τ). M1-T2 duplicates existing evidence. The plan's claims that this is "added" and "not stated as a rule anywhere" are inaccurate.
3. **DD-M3 and M3-T1 restate the existing backlog item PBDIGIT-398 without citing it.** The two differ in substance, which risks a second guard mechanism.
4. **The isolation evidence borrowed from B0 is represented as stronger than B0's own guide records.** Guide 46 says T-4 has no planted fault.
5. **"M-1 does not wait for S-5" (:170) reorders D-442 Q-N1 implicitly.** D-451 permitted that only for PBDIGIT-429.

None of these is a BLOCKER. A Rev 2 can correct all of them as text and as Principal questions. The test list should shrink and be retargeted (§3 F).

## 2 Baseline and documents read

Branch `election-flow-updated`, HEAD `ebe57e8a1`. The subject file is as committed in `30d287712`.

I read these myself:
- **The plans:** the plan in full; the B0 plan `docs/plans/20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md` in full; the master plan (A-6 :32, A-9 :35, A-11 :37, GB-5 :71, §8 :104–108).
- **The register** `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, rows D-25 :491, D-73 :658, D-77 :682, D-101 :831, D-103 :843, D-111 :866, D-160 :1068, D-161 :1076, D-162 :1082, D-164 :1102, D-168 :1125, D-209 :1425, D-210 :1433, D-213 :1456, D-367 :2314, D-384 :2383, D-390 :2410, D-411 :2529, D-423 :2608, D-442 :2746, D-445 :2764, D-450 :2794, D-451 :2800, D-456 :2830, D-489 :3028.
- **Accepted design records:** CR-01 (`docs/publicdigit/reviews/2026-11-09-membership-change-request-cr-01-…md`, :17–29, :45–75); CR-02 :30–37; M-TDD-01 rev 4 :55–80 and :160–175; the C1/C2 specification (`…-cr01-c1-c2-implementation-specification.md`, :86–135, :175–192).
- **Production code:** `CoverageKnownAt.php`; the four C2 Published Language types and `MembershipCoverageResolved.php`; `Ports/MemberRepositoryPort.php`; `Ports/OrganisationCalendar.php`; `Organisation/Domain/People/PersonRecord.php`.
- **Test code and harness:** `tests/Architecture/MembershipLedgerIsolationTest.php`; `tests/Architecture/Support/MembershipSourceScan.php`; `tests/Architecture/baselines/published-language.json`; `CoverageKnownAtTest.php`; `PostgresCoverageKnownAtTest.php`; `AttestedMembershipStandingThroughC2Test.php`; `MembershipThroughRoutingTest.php` (:642, :672); `scripts/testing/membership-pg.sh` :1–30.
- **Guide 46:** `developer_guide/membership/46_mem12_b0_c2_over_attested_memberships.md` :53–80.
- **Consumer records:** PBDIGIT-405 (:26–29), PBDIGIT-406 (:17–21), PBDIGIT-428 (grep only), PBDIGIT-398 (in full), the frontend requirements (:43, :57, :75, :104–105).
- **S-5 Step 5 plan:** the cited lines, in the current version and at `44179f926`.
- **Project rules:** `.claude/CLAUDE.md` (EP-01, EKS-77, EKS-85, Operating Loop).

I re-ran the classifier (§3 I).

## 3 Findings by question

### A. Scope fidelity

- **Within scope.**
  - The objective (:14–16) matches D-489 (5) item by item: point in time, isolation, one source, no second authority, A-9 criteria.
  - Nothing is implemented, and A-6 and S-2b are left with D-442 Q-N3 (:127–128).
- **Wording of the quotation.** The plan quotes the commission (:6) and says it "matches the register". The register (:3028 (5)) has the same substance in different words. This is an OBSERVATION.
- **A Principal decision taken implicitly (MAJOR, M12R-5).**
  - Slice M-1's precondition says it "does not wait for S-5" (:170).
  - D-442 Q-N1 orders S-5 → MEM-12 → S-7 (:2746).
  - D-451 (1) lets B0 run before S-5 and "applies only to PBDIGIT-429" (:2800).
  - D-489 (5) authorises planning "in parallel", not implementation out of order.
  - Approving this plan as written would therefore reorder D-442 without a decision. B0 raised the same matter explicitly as F-1 (B0 :208). Here it must be a Principal question.
- **Scope creep (MINOR, M12R-9).**
  - M-2 (a production change to Membership's Published Language plus a Change Request act) and M-3 (the guard and the Published Language listing for K-4) go beyond "the standing read needed".
  - Both are conditional, which limits the creep. M-3 overlaps PBDIGIT-398 (see H).
  - The master plan's §8 excludes "every … Membership act … the journey does not need" (:107).

### B. Canonical discovery and the reuse of B0

- **Accurate reuse.** The table at :22–30 accurately reuses DD-1, DD-2, DD-3, the direction rule, F-2, F-3, F-8 and R-2. I checked every B0 line it cites.
- **Wrong location for two B0 tests (MINOR).** Row :28 places the evidence for T-1 … T-7 in `AttestedMembershipStandingThroughC2Test.php`. T-4 and T-5 are in fact in `MembershipThroughRoutingTest.php`:642 and :672.
- **The two-times semantics are not new (MAJOR, M12R-2).**
  - CR-01 §2 (:17–24, ratified by D-73) already defines the two times: *"`asOf` and `τ` are never interchangeable"*, with `KnownAt(φ, asOf, τ)`.
  - CR-01 §7 (:75 ff.) is exactly the retroactive scenario: an End recorded after the cut-off but effective before it.
  - That scenario is already evidenced:
    - `CoverageKnownAtTest.php`:117–133 ("not a member, asked on 10 December");
    - `PostgresCoverageKnownAtTest.php`:90–106 (with the real closer);
    - `PostgresCoverageKnownAtTest.php`:113–144 (a suspension that is absent at τ = 200 and present at τ = 1 000).
  - M-TDD-01 K-3 `EffectiveMembersAsAt(scopeUnit, asOf, τ)` (:60) is an accepted Organisation query that already carries both times.
  - The plan's "What this plan adds: (a) … two times, not one" (:32) is therefore inaccurate.
  - So is "Not evidenced: … a fact recorded after τ with an effective date before d" (:54), which contradicts the plan's own citation of :109–124.
  - So is "it is not stated as a rule anywhere" (:97).
- **B0's evidence gaps are not carried over (MAJOR, M12R-4).** Guide 46 :70–75 records them:
  - T-4 per-database isolation: **"no planted fault"**;
  - T-4 CROSS_ORGANISATION: not demonstrated with the second layer absent (F-T4 was caught as SOURCE_NOT_LEDGER);
  - T-3 C2 equality: "never shown to fail";
  - T-5 the raising registry: no planted fault.

  The plan cites B0 T-4 and T-5 as settled isolation evidence (:102, :159) and cites T-1 … T-5 for completeness (:157). It mentions none of these limitations, although isolation is a named D-489 (5) item.

### C. Ownership and direction (PQ-1)

- **The reading is correct.**
  - CR-02:37: *"Communication and Deliberation receive standing through Organisation, never from Membership directly."*
  - M-TDD-01 :76–77 (D-210).
  - M-TDD-01 §7 step 5: *"Contact = the organisation's person profile (D-101)"*.
  - D-101 :831 puts contact details in the organisation-local person profile.

  Reading the commission's phrase as "contacts belong to Organisation" is sound, and confirming it under PQ-1 is fair.
- **A residual path not addressed (MINOR, M12R-14).** The legacy `members` table and `App\Models\Member` could serve as a second membership source for Communication or Deliberation.
  - PBDIGIT-398 :13 flags exactly this.
  - `MembershipLedgerIsolationTest` (:39–49) forbids only the ledger namespaces and tables.
  - DD-M3 inherits that blind spot.
- **A second residual path.** Organisation's member number and "Member" capacity (D-103 :843 "reflection") must not be read as standing.

  The plan's §5.6 (:116–118) and §6 (:120–123) correctly exclude a C1 projection for "as at τ" answers. They should also exclude these two sources explicitly.

### D. Point-in-time semantics (τ, d)

- **Correct against the code and the records.**
  - τ is a ledger-clock `Instant`: `CoverageKnownAt.php`:42, :87, :91; D-209.
  - C2 has no `asOf`: specification :115.
  - Intervals are `[from, to)`: `CoverageInterval` docblock; specification K-6 :178.
- **PQ-4 is fair but mostly confirmatory.**
  - B0 DD-2 (approved in Rev 3 under D-450) already says "at the organisation-local date of τ", and the plan lists DD-2 as "reused unchanged" (:25).
  - D-390 (:2410) adds: "Current standing and newsletter eligibility are evaluated at their own dates (PL-13 calendar)".
  - So the plan both reuses DD-2 and asks the Principal to decide it (:97, :202). That is an internal inconsistency (MINOR, folded into M12R-2).
- **Wrong port cited (MINOR, M12R-11).** :97 names `OrganisationCalendar::localDateAt` as the consumer's mechanism. That interface is a Membership port, defined for Membership's own closing step (`OrganisationCalendar.php`:16–26). Communication cannot use a Membership port under D-210. The consumer needs Organisation's S-6e "today" directly.
- **Retroactive facts.** The plan handles them correctly in concept (:98). The evidence already exists (see B).
- **OBSERVATION.** The plan does not say how a send obtains a τ that C2 accepts (τ ≤ `closedThrough`; "Callers wanting 'now' use the returned boundary as τ", :27). D-367 forbids designing a shared-τ API. S-7 should note this.

### E. The in-force set (PQ-2)

- **The completeness argument fails (MAJOR, M12R-1).**
  - CR-01 :29 (D-73): *"Event publication has no completeness meaning … a consumer can never infer from events that it has 'everything up to τ'. Completeness is obtained only through the queries C2 to C4."*
  - The specification repeats it at :100.
  - So the plan's statement at :110 that "completeness depends on Organisation's C1 intake being caught up to `closedThrough`" cannot be established by design.
  - R-3's proposed mitigation (:240, "compare C1 intake `seq` high-water with `closedThrough`") also compares incommensurable quantities. `seq` is per membership stream; `closedThrough` is a ledger instant in microseconds.
  - The only part of option (a) that could be complete is the person-record key set: R on `PersonRecord`, which is optional (`PersonRecord.php`:36, :148). It is complete only if **every Membership holder in O has an Organisation person record carrying R**. No accepted record that I found states that invariant. It holds for S-5 imports (S-5 plan :213) but is unproven for other admission paths.
  - Labelling (a) "Accepted design" (:110) overstates the record. The specification's "Rebuild: C2 … for all known memberships" (:125) accepts rebuilding over *known* keys; it does not claim that the known set is complete.
  - The silent-drop risk (a member missing from the audience) bears directly on D-384's "empty audience" concern. Its owner and its proof should be explicit, and possibly settled before K-4 is planned.
- **Options (b) and (c) are fairly assessed.** (b) does change the ratified C2 and needs a Change Request under D-25. (c) conflicts with specification §7 and D-210.
  - Given CR-01 :29, (b) should not be framed as "only if K-4's plan shows (a) cannot be complete". (a) can never be *shown* complete from C1; only an invariant can make it complete.

### F. Tests M1-T1 … T4, M2, M3

- **M1-T1 (MINOR, M12R-8).**
  - Each item is resolved independently per key at the given τ (`CoverageKnownAt.php`:80, :83–100), so "union of pages = single read" is close to a tautology.
  - "Appends between pages are invisible at τ" is the same property as CR-01 §7 and T-1, which are already evidenced.
  - More than 1 000 *members* is unnecessary. A second page needs only more than 1 000 *keys*, and unknown personRefs give empty items with `seq` 0 (:58). Callers may also page at any size. R-4's cost is therefore self-inflicted.
  - The named planted fault, "a repository that ignores τ", cannot be planted. `MemberRepositoryPort` takes no τ (:28–30); τ is applied in `CoverageKnownAt::item`. B0's F-T1 had the same mismatch and planted the fault in `CoverageKnownAt::item` instead (guide 46 :57).
  - The novel residue is two-organisation paging and an independent boundary per organisation. That is marginal.
- **M1-T2 duplicates existing tests (M12R-2).** It should be dropped, or justified only if the attested path resolves differently. It does not: the kernel is shared.
- **M1-T3 (MINOR, M12R-7).** In M-1 nothing in Membership evaluates d.
  - "Evaluate d = u − 1 and d = u" either tests test-side arithmetic (as the `covers` helper in `CoverageKnownAtTest.php`:105–112 already does) or duplicates B0 T-1's exact `inForce = [[e, u)]`.
  - It belongs to M2-T1…T4, if anywhere.
- **M1-T4 (MINOR, M12R-6).** "A consumer stub … rejected by the test double's contract" tests a test double.
  - Refusal for an unclosed boundary is already tested (`CoverageKnownAtTest.php`:197–216).
  - A genuine Membership-side K-5 gap does exist. `CoverageKnownAtAnswer::items()` throws on a refused answer (:24–31 of that type, "a refusal is never 'not a member'"), and grep finds no test that asserts it.
  - Retarget M1-T4 to that, with the planted fault "`items()` returns [] on refusal".
- **Better targets for M-1 (M12R-4).** The isolation gaps B0 left open: a planted fault for "a repository bound to one connection", and CROSS_ORGANISATION with the routed-source layer stubbed true.
- **M2, M3.** Conditional; see H and PQ-3.
- **Harness.** The plan uses the harness correctly (:139). The script confirms the pinned digest and the positive identity gate (`membership-pg.sh`:5–23).

### G. A-9 acceptance criteria

- **The split is appropriate.** It mirrors specification K-7 (:179–183, "two halves of one contract … each has its own tests and 'done'") and B0 B-2.
- **Criteria 1–4 (:157–160) are verifiable, but they inherit the evidence gaps** of M12R-2 and M12R-4. Criterion 3 should require planted-fault evidence for isolation, not B0 T-4 as it stands.
- **The consumer half (:163) is stated briefly but is objective.**
- **PQ-8 is well posed as far as it goes.** But MP:35 names MEM-12 as A-9's sole owner, so option (a) implies amending the master plan's A-9 attribution to MEM-12 + K-4. The plan should say so.
- **D-489 (3)** defines the end-to-end proof (import → in-force members → Newsletter → Forum). It supports "S-7 re-proves it" and should be cited.
- **A question is missing (M12R-12).** Does A-9's "observed through an authorised read side" also require a human-observable read (the roadmap's MEM-12 "Member and administrator read contracts" and M-S1)? Or only the K-4 consumer path? The plan excludes M-S1 by D-489 (5), rightly, but A-9 may not.

### H. Guard shape (DD-M3) and Published Language timing (PQ-6)

- **PBDIGIT-398 is not consumed (MAJOR, M12R-3).** `docs/publicdigit/backlog/PBDIGIT-398-forum-journey-boundary-guards.md` (NEW, not authorised) already specifies:
  - a narrow exception for Organisation only, on the types listed in `published-language.json`;
  - Communication/Deliberation guards covering *any* Membership type, `App\Models\Member`, `members` and `org_membership_*`;
  - each part with planted cases, as the first test of S4, S5 and S6.

  PBDIGIT-406 S6-a (:17) points to it. The plan does not cite it. DD-M3 differs from it: DD-M3 allowlists "only Organisation's adapter path", while PBDIGIT-398 allows `app/Contexts/Organisation/**`. Under Phase 3 ("consume or extend, never a second"), DD-M3 must be reconciled with PBDIGIT-398, and the choice between the two scopes is a Principal question.
- **The stated mechanism cannot catch the stated fault (MINOR, M12R-10).**
  - `MembershipSourceScan::violations` exempts an allowlisted file entirely (:65–66) and matches literal prefixes (:69–70).
  - Putting the adapter on `ALLOWLIST` would therefore *not* catch "the Organisation adapter naming `org_membership_facts`" (:134). Nor could it separate C2's Published Language from the rest of `Application\Organisational`.
  - DD-M3 needs a per-file, per-symbol allowance in `tests/Architecture/Support/MembershipSourceScan.php`, which is shared by three guards (also `GovernanceReconstitutionGuardTest`, `MembershipDecisionCreationTest`).
  - That path is missing from §12. "Without a new test file" is literally true but understates the change.
- **PQ-6 (a) is sound.** It is consistent with S5G-1 (D-489 (1)), where S-5 lists Membership types with their first consumer.
- **The coordination rule and stop condition S-3 (:135, :193) are adequate in substance.**
- **Stale line citations (MINOR, M12R-13).** The cited S-5 Step 5 plan lines (:356, :390, :449) are stale. The relevant lines are :87–88, :491 and :587 now, and :82–83, :347 and :425 at `44179f926`.

### I. EP-01 completeness and risk tier

- **Present:** objective, background, risk tier, design decisions, checklist, progress, risks, open questions, next actions, traceability, the briefing line on its own line (:222), and the EKS contribution record.
- **Missing: an explicit Scope / Not-in-scope section (MINOR, M12R-15).** Scope is scattered across :16, §11 and §13. B0 had §3.
- **Operating Loop Phases 5 (Stewardship) and 6 (Impact classification) are not explicit.** OBSERVATION.
- **The EKS record says "1 conflict(s) and 6 gap(s) (listed above)" (:234), but the plan names only K-1 and G-7.** The other five gaps are not reproduced. The record is unedited, but the plan should reproduce or point to the list. OBSERVATION.
- **The guide filename is inconsistent** (:170 versus :186). It is acknowledged at :188. OBSERVATION.
- **Risk tier.** I re-ran `npm run --silent engineering-path:classify` on the plan's paths plus `tests/Architecture/Support/MembershipSourceScan.php` and an illustrative `CoverageKnownAtAnswerTest.php`. It printed **R2**:
  - R2: `CoverageKnownAtItem.php`, `StandingOn.php`, `MembershipLedgerIsolationTest.php`, `MembershipSourceScan.php`, `published-language.json`;
  - R0: the Feature and Unit tests and the guide paths.

  The plan's R2 for the set, and R0 for M-1 alone, are supported. If M-1 is retargeted, it stays R0 as long as it touches only `tests/Feature`, `tests/Unit` and `developer_guide`.

### J. The Principal questions

Assessed in §4. Missing questions:
- the sequencing of M-1 relative to S-5 (M12R-5);
- reconciling DD-M3 with PBDIGIT-398 (M12R-3);
- the owner and proof of key-set completeness (M12R-1);
- whether A-9 includes a human-observable read (M12R-12).

## 4 Assessment of PQ-1 … PQ-8

- **PQ-1: agree (a).** CR-02:37, D-210 and M-TDD-01 §7 step 5 (D-101) support the reading directly.
- **PQ-2: disagree with the framing; (a) only with conditions.** C1 cannot evidence completeness (CR-01:29). Restate (a) as "person-record R keys, complete iff every holder has an Organisation person record with R". Name the owner and the proof of that invariant, and keep (b) as the fallback if the invariant cannot be established.
- **PQ-3: disagree with (b); prefer (a), or defer to K-4's plan.**
  - Under D-210 and DD-M3, the helper could be called only from Organisation's adapter. The divergence it aims to prevent lies downstream, in Organisation's value objects and the K-7 evaluation, which it cannot reach.
  - It moves d-evaluation into Membership's Published Language, which CR-01 C2 deliberately left out ("No `asOf`").
  - It is an R2 change plus a Change Request with no consumer, which runs against F-8's first-consumer practice.
- **PQ-4: agree (a).** But record it as a confirmation of B0 DD-2 (approved under D-450) and of D-390's "own dates (PL-13 calendar)", not as an open rule. Correct the reference to `OrganisationCalendar`.
- **PQ-5: agree (c).** It leaves A-6 and S-2b with D-442 Q-N3. MEM-12 changes nothing.
- **PQ-6: agree (a).** It is consistent with F-8 and S5G-1. Coordinate the guard with PBDIGIT-398.
- **PQ-7: agree (a).** A new story; PBDIGIT-429 is DONE.
- **PQ-8: agree (a), with S-7 re-proving end to end per D-489 (3).** Add: amend MP:35's owner attribution, and decide whether A-9 needs a human-observable read.

## 5 Findings register

| Id | Severity | Location | Evidence | Correction or decision required | Category |
|---|---|---|---|---|---|
| M12R-1 | MAJOR | plan :110, :114, :200, :240, :271 | CR-01 :29 and specification :100: C1 has no completeness meaning. `PersonRecord` R is optional (:36, :148). `seq` is per stream; `closedThrough` is an instant. | Rewrite option (a) and R-3. Completeness rests only on a person-record invariant that is not yet stated; name its owner and proof, or choose (b). Remove "Accepted design" from (a). | plan defect / Principal question |
| M12R-2 | MAJOR | plan :32, :54, :97, :98, :144, :158, :202, :270 | CR-01 §2 :17–24 and §7 :75 ff. (D-73); M-TDD-01 K-3 :60; `CoverageKnownAtTest.php`:117–133; `PostgresCoverageKnownAtTest.php`:90–106, :113–144; B0 DD-2 (D-450). | Cite CR-01 §2 as the canonical home of (τ, d). Drop M1-T2, or justify it against existing tests. Recast PQ-4 as a confirmation. Resolve the DD-2 reuse-versus-question inconsistency. | plan defect |
| M12R-3 | MAJOR | plan §8 :134, §9 M3-T1, §13 DD-M3 | `PBDIGIT-398-forum-journey-boundary-guards.md` (scope: Organisation-wide exception; Communication/Deliberation guard incl. legacy `members` and `App\Models\Member`); PBDIGIT-406 :17 (S6-a). | Consume or extend PBDIGIT-398. Raise the scope difference (the Organisation adapter path versus `app/Contexts/Organisation/**`) as a Principal question. | plan defect / conflict between proposals |
| M12R-4 | MAJOR | plan :28, :102, :157–159 | Guide 46 :60, :70–75: T-4 has no planted fault for per-database isolation; CROSS_ORGANISATION not shown with the second layer absent; T-3 equality never shown to fail; T-5 raise has no planted fault. | State these limits. Make A-9 Membership-half criterion 3 require planted-fault isolation evidence, and retarget M-1 to close the T-4 gaps. | plan defect |
| M12R-5 | MAJOR | plan :170 | D-442 Q-N1 (:2746): S-5 → MEM-12. D-451 (1) (:2800): "applies only to PBDIGIT-429". D-489 (5): planning in parallel only. | Add a Principal question on whether M-1 may run before S-5, as B0's F-1 did. Remove the assertion from the precondition. | Principal question / conflict between decisions |
| M12R-6 | MINOR | plan :146 (M1-T4) | Refusal already tested (`CoverageKnownAtTest.php`:197–216). `CoverageKnownAtAnswer::items()` throwing on refusal has no test found by grep. | Retarget to "a refused answer's `items()` throws", with the planted fault `items()` returns []. Drop the consumer stub. | plan defect |
| M12R-7 | MINOR | plan :145 (M1-T3) | No d-evaluation exists in Membership in M-1. B0 T-1 already asserts `inForce = [[e, u)]`. | Drop M1-T3, or move it into M2. | plan defect |
| M12R-8 | MINOR | plan :143 (M1-T1), :240 R-4 | Per-key resolution (`CoverageKnownAt.php`:80, :83–100). Unknown keys give an empty item (:58). The repository has no τ (`MemberRepositoryPort.php`:28–30). | Use more than 1 000 *keys* (mostly unknown) or small pages; plant the fault in `CoverageKnownAt::item`; keep only the novel two-organisation paging residue, or drop the test. | plan defect / implementation concern |
| M12R-9 | MINOR | plan §11 M-2, M-3 | D-489 (5) "limited to"; master plan §8 :107. | Mark M-2 and M-3 as outside the D-489 (5) minimum unless the Principal includes them; defer M-3 to PBDIGIT-398 or K-4. | Principal question |
| M12R-10 | MINOR | plan :134, §12 | `MembershipSourceScan.php`:65–70: a file-level exemption and literal prefix matching. Three guards share the scanner. | Specify a per-file, per-symbol allowance and add `MembershipSourceScan.php` (R2) to the paths. | plan defect / implementation concern |
| M12R-11 | MINOR | plan :97, :270 | `OrganisationCalendar.php`:16–26 is a Membership port for its own closing step. | The consumer's d comes from Organisation's S-6e "today", not from the Membership port. | plan defect |
| M12R-12 | MINOR | plan §10, §14 PQ-8 | MP:35 (A-9 owner MEM-12, "observed through an authorised read side"). Roadmap MEM-12 "Member and administrator read contracts" (B0 :53). | Add a Principal question: does A-9 require a human-observable read? Note that PQ-8 (a) amends MP:35's owner attribution. | Principal question |
| M12R-13 | MINOR | plan :53, :135, :273 | The S-5 Step 5 plan's current lines are :87–88, :491 and :587 (:82–83, :347 and :425 at `44179f926`). | Correct the line citations. | plan defect |
| M12R-14 | MINOR | plan §5.6, §8 | PBDIGIT-398 :13 (legacy `members`, `App\Models\Member`). D-103 (the "Member" capacity is a reflection). | State explicitly that neither the legacy store nor Organisation's member number or capacity may serve as standing. Cover the legacy store in the guard. | plan defect / future observation |
| M12R-15 | MINOR | plan (structure) | `.claude/CLAUDE.md` plan contents; B0 §3. | Add an explicit Scope / Not-in-scope section. Optionally make Phases 5 and 6 explicit. | plan defect |
| M12R-16 | OBSERVATION | plan :28; :234; :170 versus :186; :6 | T-4 and T-5 are in `MembershipThroughRoutingTest.php`:642 and :672. The EKS gaps are "listed above" but not listed. The guide filename differs between two places. The D-489 wording is a paraphrase. | Text fixes. | plan defect |
| M12R-17 | OBSERVATION | plan §5.3 | C2 accepts only τ ≤ `closedThrough` (`CoverageKnownAt.php`:27, :76). D-367 forbids a shared-τ API. | S-7's plan must say how a send's τ is chosen. | future observation |

## 6 Recommendations for the Principal

1. **Return the plan for a Rev 2 (text only).** It should correct M12R-1 … M12R-4 and the MINOR items, and carry an independent check of Rev 2 before approval.
2. **Decide explicitly whether M-1 may run before S-5 (M12R-5).** If not, M-1 waits for its D-442 position.
3. **On PQ-2, adopt no option until Rev 2 states the completeness condition correctly.** Consider recording as a Principal question who owns, and who proves, "every Membership holder in O has an Organisation person record with R". Alternatively, accept (b) as the route if that invariant cannot be established.
4. **On PQ-3, prefer (a), or defer the question to K-4's plan.**
5. **Direct that guard work for K-4, Communication and Deliberation proceed through PBDIGIT-398**, not a new DD-M3 formulation, and decide between the two scopes (Organisation-wide or the adapter path only).
6. **Narrow M-1 to properties not yet evidenced:**
   - a refused answer's `items()` throws;
   - B0 T-4's missing planted faults for isolation;
   - optionally two-organisation paging using unknown keys.

   Drop M1-T2 and M1-T3.
7. **Decide, under PQ-8, whether A-9 also requires a human-observable read**, and amend MP:35's owner attribution if A-9 is split.

## 7 Limitations

- I did not run any test, so I do not know whether the existing tests pass on the current tree.
- "No test of `items()` throwing" rests on grep only (no `CoverageKnownAtAnswer` test plus `LogicException` match apart from a clock stub). A test that names neither could exist.
- I read PBDIGIT-428 only by grep. I did not read the frontend document, PBDIGIT-405 or PBDIGIT-406 beyond the cited lines, nor M-TDD-01 beyond :55–80 and :160–175.
- I did not verify the EKS briefing's content or re-run it.
- I did not check whether any accepted record states the person-record completeness invariant beyond the records listed in §2. "No accepted record that I found" is bounded by that reading.
- Other sessions commit concurrently. Line numbers are as of HEAD `ebe57e8a1`.

## 8 Confirmation

I created, edited, moved and deleted no file, and made no git write. I ran no test, migration, composer or writing script, and did not read `.env` or any secret. Commands run: file reads, grep/ls/sed/awk, `git log`/`git show`/`git status`, and the print-only `npm run --silent engineering-path:classify`.
