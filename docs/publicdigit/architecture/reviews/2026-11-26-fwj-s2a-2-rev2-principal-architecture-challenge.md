# Independent challenge review: S-2a-2 (G-4 read side), Rev 2 discovery report and candidate plan

*Commissioned by Session A on the Principal's challenge instruction (2026-11-26) and carried out by a fresh, read-only agent that wrote none of the reviewed documents. Saved by Session A, unchanged in substance. Not committed.*

## A. Review identity
| | |
|---|---|
| **Date** | 2026-11-26 |
| **Role** | Independent DDD and Hexagonal Architecture challenger. Read-only. **Not the decision-maker** |
| **Baseline** | `election-flow-updated`, HEAD `b472495ca` (verified with `git rev-parse`). 23 uncommitted entries of other sessions (13 tracked, 10 untracked) were left untouched |
| **Documents reviewed** | `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-g4-read-side-discovery-and-contract.md` (Rev 2) · `docs/plans/20261126-2255-first-working-journey-s2a-2-g4-read-side-plan.md` (Rev 2) · the prior review `…/2026-11-26-fwj-s2a-2-plan-independent-review.md` (`f3489aff3`), read as a guide only |
| **Source evidence examined** | **Decision register:** rows D-12, D-148, D-167, D-181, D-202, D-205, D-208, D-216, D-257, D-294, D-300, D-355, D-357, D-358, D-360, D-366, D-383 … D-392, D-396 … D-402.<br>**Documents:** the U-1 … U-4 decision brief `…/2026-11-26-fwj-s2a-g4-scope-and-contract-decision-brief.md`, which says it is kept as the basis of the decision record (the prior review did not read it); technical contract TC-3 … TC-9; the parent plan; the S-2a-1 plan §21.<br>**Governance code:** `FunctionalOfficeAuthorityCheck`, `KnowledgeBoundaryQuery`, `KnowledgeBoundary`, `KnowledgeState`, `BoundaryReading`, the ports `GovernanceKnowledge` and `ResolutionRepository`, `AuthorityAnswer`, `AuthorityVerdict`, `ParticipationRuleAnswer`, `RegisterAttestation`, `Resolution`, `Part`, `PartType`, `CompetenceEvaluation`, `CompetenceKind`, `RuleCitation`, `SittingRef`, `Day`, `PartId`, `ResolutionId`, `PostgresGovernanceKnowledge`, `RoutedGovernanceKnowledge`, `GovernanceDecisionLogCloser`, `PostgresGovernanceStore`, `RoutedGovernanceStore`, `GovernanceRecordDecoder`, the `gov_resolutions` migration, `GovernanceOrganisationalServiceProvider`.<br>**Membership code:** `AuthorityCheckPort`, `AuthorityRequest`, `AuthorityDecision`, `MembershipAct`, `PushedPartAuthority`, `PushedPart`, `PushedCompetence`, `AuthorityEvidence`, `AuthorityBasis`, `AuthorityOutcome`, `CompetenceKind`, `InterimRoleAuthority`, `DecideAndAppend`, `GovernanceMembershipPartPayload`.<br>**Tests and guards:** `ArchitectureRatchet`, `published-language.json`, `shared-contents.json`, `GovernanceReconstitutionGuardTest`, `FunctionalOfficeAuthorityCheckTest`, `InMemoryGovernanceStore`, `GovernancePostgresTestCase`, `PostgresFunctionalOfficeAuthorityTest` |
| **Tests run** | **None.** No claim in this review rests on a test run |
| **Status** | **This is not an implementation GO and not acceptance** |
| **Reviewer** | A same-model-family AI reviewer (Claude). Not a human or external review |

## B. Executive verdict
**REVISE BEFORE PRINCIPAL DECISION ROUND.**

**The slice is architecturally sound at its core:**
- Governance owns both answers;
- the ports are read-only;
- close-then-read is reused;
- the entry points take only primitive or Shared types;
- nothing is wired across contexts.

**But three decision items are framed so that the Principal would decide on a misstated basis:**
1. **PD-1 (D-397).** The decision brief behind D-397 (U-1 option (a)) states: **"S-5 refuses a package id whose fingerprints differ across attestations."** That is detection of conflicts across attestations, which Option A cannot deliver.
   - **The misstatement:** PD-1 presents A as meeting D-397 "against the cited part", and proposes correcting TC-9 row 1 to match.
   - **The missing option:** build citation-only now, **and record that a by-package Governance read is a prerequisite of S-5**.
2. **PD-2 / PD-4 (time).** The proposal is internally inconsistent about what the answer is "evaluated for":
   - d is mapped to `AuthorityRequest::at`, which means "the decision date the authority is evaluated for";
   - but `decisionDay` is mapped to Membership's `evaluatedFor`;
   - and the answer does not echo d at all.
   - **A misstated precedent:** the note that `checkedAt` is "the consumer's instant, as in P-12" is wrong. `PushedPartAuthority` uses Governance's `evaluatedAt`.
3. **PD-4 (`d ≥ effectiveOn`)** is presented as the whole temporal rule. **It is not sufficient:**
   - a retroactive `effectiveOn` lets d fall before the organ's decision day;
   - nothing bounds d from above.

**These are document revisions of bounded size, not architectural defects.** Once they are made, the package is ready for a decision round.

## C. Verified facts (separate from what the documents claim)
1. **D-397 (register line 2458) reads exactly:** "Attestations are immutable facts. S-2a-1 implements none of: a uniqueness rule …; automatic supersession; automatic selection of an authoritative attestation; conflict interpretation. Consumption contract: a consumer cites exactly one attesting part (resolution id and part id); it refuses conflicting package fingerprints for the same package id; it never silently chooses between attestations. Downstream, not decided here: the meaning of multiple snapshots, differing reference dates and contradictory later attestations."
2. **The U-1 brief** (`…scope-and-contract-decision-brief.md`, lines 40-55), recorded as D-397's basis:
   - the scenario "same package id, different fingerprint … package identity is broken … a consumer must refuse";
   - option (a): "**S-5 refuses a package id whose fingerprints differ across attestations**";
   - line 17: "The lookup comes from TC-9 #1, as an S-5 dependency".
3. **TC-9 row 1:** Organisation → Governance, "read the attesting part (P, V)", a new published query; on failure, refuse the run.
4. **No query by package exists.**
   - `ResolutionRepository` has only `findResolution` (`Ports/ResolutionRepository.php:15`).
   - Parts are stored in `gov_resolutions.parts jsonb` (migration `2026_11_19_400100…:81-92`).
   - **A containment query is technically possible without a migration;** an index is optional.
5. **`closeThenRead` writes:**
   - `GovernanceDecisionLogCloser.php:100` runs `INSERT INTO gov_decision_log_heads … ON CONFLICT DO NOTHING`, so the first query for an organisation creates its head row;
   - `:117` runs `UPDATE … SET closed_through`;
   - it sets the session `lock_timeout`, and may log a clock-regression warning;
   - `PostgresGovernanceKnowledge.php:25` throws `LogicException` inside an open transaction.
6. **`asKnownNow`** (`KnowledgeBoundaryQuery.php:26-33`) yields only Closed or NotClosed; `asKnownAt` is at `:36`. The discovery's P-3 cites ":45-52 vs :56-60", but the file has 52 lines: **the line references are wrong; the substance is right.**
7. **`Resolution::record`** (`Resolution.php:44-79`) does not relate `effectiveOn` to `decisionDate`. **A part may take effect before its decision day (retroactive) or after it (future).**
8. **`AuthorityAnswer`** (`PublishedLanguage/AuthorityAnswer.php:20-36`) has 9 properties; `authorised()` requires `tenureRef` and `positionRef`. **`competenceKind` already carries the value `recorded-from-evidence`, which is a basis kind, not a competence kind** (`FunctionalOfficeAuthorityCheck.php:91`).
9. **`ParticipationRuleAnswer`** publishes `?int $day` (line 23): **an int day ordinal in published language has a precedent.**
10. **`Day` is an ordinal** (`Day.php`; D-294). **Its origin (PQ-2) is "approved, unrecorded"** (register line 2330; PL-13 final readiness challenge line 201).
11. **`CompetenceEvaluation`:**
    - **worked out** has a provision and version, no `RuleCitation`, and `conditions` (`:164-167`);
    - **asserted** takes `ruleRef` and version from `RuleCitation`. **`RuleCitation::$fingerprint` is the rules *document's* fingerprint** ("A provision cited in a rules document on file …", `RuleCitation.php`);
    - `isAuthorising()` is at `:71`;
    - an asserted part's sitting must equal the resolution's (`Resolution.php:102-104, 200`).
12. **`PushedPartAuthority::evidenceOf`** (`:43-65`):
    - actor = the organ; capacity = `organ:<organ>`; `ruleRef` / `policyVersion` = the provision and its version;
    - **`checkedAt` = `$c->evaluatedAt`, Governance's evaluation instant**;
    - `competenceVerified` = worked out;
    - basis: Authorised; `evaluatedFor` = the part's decision date; `decisionRef` = the part id; evidence = `[fingerprint, sittingRef]`.

    **`PushedCompetence::$fingerprint` is a required non-null string** (`PushedCompetence.php:221`), even for worked out.
13. **The pull precedent** (`InterimRoleAuthority.php:61,69`): `evaluatedFor` = `$request->at`; `checkedAt` = the consumer's clock.
14. **`AuthorityBasis`:**
    - `evaluatedFor` is documented as "D-12: the decision date, distinct from checkedAt (τ)" (`:98`);
    - each evidence entry must be a non-empty string (`:125-129`);
    - Authorised requires a competence kind (`:119`).
15. **`AuthorityOutcome::Undetermined`** is documented as "the rules are silent **or** the sources are unavailable".
    - `DecideAndAppend::authorisationRefusal` maps it to `AuthorityUndetermined`.
    - **The authority is asked outside any transaction, once per attempt** (`DecideAndAppend.php:71`).
16. **`AuthorityRequest`** (`:73-76`) refuses `partRef` for acts that are not pushed. **`at` is a `TimePoint`: "the decision date the authority is evaluated for (D-12)".**
17. **Architecture guards:**
    - A-3 (`ArchitectureRatchet.php:201-203`) flags any cross-context import that is neither in Shared nor in `published-language.json`;
    - no Governance type is in that list;
    - `TenantId` is in `shared-contents.json:13`.
18. **The reconstitution guard** scans `app/` only, and `FunctionalOfficeAuthorityCheckTest.php:212, 333` already calls `reconstitute`.
19. **Test helpers:**
    - `GovernancePostgresTestCase::counts()` (`:149`) already counts every Governance table plus the outbox, **but excludes `gov_decision_log_heads`**;
    - **`seedResolution` (`:137`) seeds worked-out parts only**;
    - `InMemoryGovernanceStore` keys resolutions by `organisation|id` and has a `commits` counter.
20. **D-360 (3)** decides "in effect on the day evaluated (inclusive)" **for designate-editor parts only**.
21. **D-205:** (1) no Membership fact takes effect after it is recorded; (3) the effective date is not after the decision date.

## D. Decision consistency table
| Ref | Relevant meaning | Contract implication | Consistent? | Unresolved conflict |
|---|---|---|---|---|
| D-12 | competence is checked on the decision date; content applies on its effective date | competence comes from the part's recorded evaluation (decision day); effectiveness is checked on d | partly | what d is, and whether d may precede the decision day |
| D-148 | the registrar records from evidence; the platform creates no authority | no authority is derived from the importer | yes | — |
| D-167 / D-181 | never authorise by default; a gap is recorded and has no effect (`Undetermined`) | a gap never authorises | yes | the label (PD-3) |
| D-202 (2), (5)–(7) | explainable: organ, sitting, competence per part, dates, what was known | the answer carries the organ, the sitting, the rule, the days and `closedThrough` | mostly | **the evaluated-for day d is not carried** (PAF-2) |
| D-205 | Membership facts are never future-dated | a Governance answer for a future d is not bounded | n/a here | handed on to S-4 / PL-13 |
| D-216 (1) / D-366 | one boundary, close then read; beyond it `Unknown` | I-3 | yes | — |
| D-300 | only worked out or asserted is a basis; fail closed | I-7 | yes | — |
| D-355 | the authority answer comes from the part's competence evaluation | C-2 | yes | — |
| D-357 | answers as known now; fail closed; consumers store the answer | the stored answer must be self-describing | partly | **the answer lacks d** |
| D-358 | cited only as the explainability precedent | — | yes (Rev 2 corrected) | — |
| D-360 (3) | inclusive effective-day check, **editor parts only** | I-8 by analogy | by analogy only | **PD-4 (2) is a genuine extension** |
| D-384 / D-387 / D-388 | attested recording is not admission; never more or different rows; add-only | the answer is scoped to (P, V) | yes | — |
| D-389 | no cross-context writes; published ports | dependency direction | yes | — |
| D-396 | S-2a-2 = "the published attestation lookup **and** the authority answer" | C-1 and C-2 | yes | **D-396 does not fix the lookup's key; TC-9 #1 says (P, V)** |
| **D-397** | cite one part; **refuse conflicting package fingerprints for the same package id**; never choose silently | the conflict refusal needs visibility of every attestation of P | **not under Option A** | **PAF-1** |
| D-398 | format only; S-5 recomputes; the reference date is not compared | I-6 | yes | — |
| D-399 | no withdrawal or supersession | Authorised indefinitely for any d ≥ `effectiveOn` | yes | differs from TC-7's "used once" (a candidate's wording, not a decision) |
| D-400 … D-402 | S-2a-1 accepted; the printable-ASCII rule (D-401) | parts stored before D-401 (between `8d51e362d` and `695fdb656`) may now read as null | yes | **so `basis-not-established` is reachable** |

## E. Principal-attention findings

### PAF-1: D-397 (the most important)
**Finding.**
- **Option A does not satisfy D-397's second bullet,** under either its wording or its recorded intent.
- **What D-397 does and does not require:** it does not require S-2a-2 itself to deliver conflict detection. But the consumer (S-5) cannot meet the bullet without a Governance read by package.
- **What Rev 2 understates:** it presents A as meeting D-397 "against the cited part" and proposes correcting TC-9 to match.

**Four distinct capabilities:**
- **(A) verifying one supplied attestation:** what C-2's match and S-5's recomputation do;
- **(B) detecting conflicting attestations for the same package id:** needs every attestation of P;
- **(C) refusing to execute a package whose fingerprint conflicts with another recorded attestation:** needs (B);
- **(D) refusing silent selection:** met by an explicit citation (the operator chooses, the software does not).

**S-5's recomputation proves only (A):** the executed package's integrity against the cited part. That is integrity, not conflict detection.

| # | Scenario | What Governance knows | What the query returns (A) | What the consumer can establish (A) | What D-397 requires | Met under A? |
|---|---|---|---|---|---|---|
| 1 | one package, one attestation | one part | that part | the match and integrity; **it cannot establish that no conflict exists** | cite one | yes in fact, but not verifiable |
| 2 | two attestations, identical fingerprints | both | the cited one | the match | no conflict; cite one | yes |
| 3 | two attestations, different fP | both | the cited one only | nothing about the other | **refuse** | **no** |
| 4 | the consumer cites one while another exists | both | the cited one | as 2 or 3 | as 2 or 3 | yes for 2, no for 3 |
| 5 | the consumer cannot discover an alternative | all | the cited one | — | no silent choice | (D) yes; (C) no |
| 6 | S-5's recomputed fP differs from the cited fP | the cited part | the cited fP | the mismatch | integrity (D-398) | yes, **provided the recomputed fP, not a copy of the cited one, is passed to C-2** |
| 7 | the snapshot differs from the cited one | the cited V and fV | C-2 does not match | refuse | integrity; differing snapshots across attestations are **expressly undecided** by D-397 | yes for integrity; nothing more is required |
| 8 | a conflict outside the consumer's visibility | (a) another organisation: not in O's database; (b) recorded after the boundary closed; (c) in O, but not cited | — | none | (a) none (another organisation's ids); (b) a race, even under B; (c) refuse | (c) **no**; (b) unresolved under any option without a re-check at execution |

**Analysis.**
- **The brief behind D-397** names the consumer (S-5) and the test: fingerprints "differ **across attestations**".
- **The narrow reading** ("the cited part versus the executed package") collapses D-397's second bullet into D-398 TD-1, which already requires that recomputation. **A reading that makes a recorded bullet redundant is weak evidence of intent.**
- **The documents point to a lookup by package:** TC-9 row 1 "(P, V)" and brief line 17.
- **Conclusion: D-397 is not satisfied under Option A as framed.** It becomes satisfied under B, or under A′ once the Governance capability exists before S-5. **Only a recorded Principal decision can narrow D-397.**

**Risks:**
- **An organ's ambiguous will** (the same P attested with two contents) **gets executed on an operator's choice. D-397 forbids exactly that.**
- **"Correcting" TC-9 #1 now would erase the evidence of the requirement.**

**Recommendation.** Restate PD-1 with three options, quoting the U-1 brief:
- **A (narrow D-397):** needs an explicit, recorded decision.
- **A′ (recommended for consideration):** S-2a-2 stays citation-only, and a Governance read by package becomes a **recorded prerequisite of S-5** (a follow-on Governance slice). TC-9 #1 stays unchanged. **No interpretation of D-397 is needed now.**
- **B:** add the by-package read in S-2a-2.

**Sub-question for the Principal:** should **C-2** itself refuse when a conflict exists (Governance enforcing the rule), or only S-5? D-397 places the refusal on "a consumer", and S-4 is also a consumer.

### PAF-2: Completeness of `AuthorityAnswer`
**Finding.** The seven fields cover most of what Membership needs. One needed field is missing, one mapping is ambiguous, one name is misleading, and the type gains a hidden discriminator.

| Field | Assessment |
|---|---|
| organ (`organRef`) | needed (actor and capacity). The capacity `organ:<id>` is built by S-4, consistent with push. OK |
| capacity | derived by S-4; correct not to publish it |
| rule ref and rule version | needed. **Redundant with `citation`** (a derived string): acceptable only if documented as derived |
| **"rule fingerprint"** | **misnamed:** it is the rules *document's* fingerprint (`RuleCitation`).<br>• It is null for worked out, so S-4 must omit it from the evidence (`AuthorityBasis` rejects empty entries).<br>• Push always carries one, so attested evidence will differ by kind.<br>**Rename it** (for example `ruleDocumentFingerprint`) and state the worked-out omission explicitly |
| competence kind | existing. `competenceVerified` = worked out matches P-12. OK |
| competence-verified semantics | derived by S-4. OK |
| sitting (`sittingRef`) | the resolution's sitting, which equals an asserted evaluation's sitting (verified), so unambiguous. OK |
| resolution, part | existing. OK |
| decision day | **an ambiguous mapping** (see the evaluated-for day). Its origin (PQ-2) is unrecorded |
| effective day | "explanation only": justified by D-202 (5). OK |
| **evaluated-for day (d)** | **missing.** The answer does not say which day it authorises. D-357 has consumers store the answer, and `ParticipationRuleAnswer` echoes `day`. **Add it** |
| **checked-at instant** | **misstated.** P-12 uses Governance's `evaluatedAt`; the pull precedent uses the consumer's clock; `closedThrough` is the natural τ. **Specify which is meant** |
| knowledge boundary | `closedThrough`. OK |
| provenance and evidence list | derivable by S-4. The matched (P, fP, V, fV) is not echoed, but it is derivable from the immutable (r, p) (D-397). Acceptable; state it |

**The `evaluatedFor` conflict.**
- **PD-4 (1)** sets d = `AuthorityRequest::at` ("the date the authority is evaluated for"), and the pull precedent maps `at` to `evaluatedFor`.
- **§5.4** maps `decisionDay` to `evaluatedFor` instead, which is the push precedent.
- **The S-4 adapter is a pull adapter**, so this must be settled.
- **A coherent split:** `evaluatedFor` = d (the act's day); `decisionDay` = the competence evaluation date, carried as evidence.

**Option I versus Option II.**
- **Option I flattens a sum type** (a tenure basis, a registrar record, an organ part) into one record whose shape is signalled only by which fields are null. `competenceKind` already doubles as a basis discriminator (`recorded-from-evidence`).
- **The smallest coherent contract:** Option I **plus an explicit, non-null basis discriminator** (for example `basisKind`: `tenure` | `registrar-record` | `organ-part`), with each factory fixing which fields are non-null.
- **Option II** is semantically cleaner, but a second authority language (ES-005.4).
- **S3-1e reuse is real:** under D-355, admission parts answer from the part's evaluation, with the same field set. That is a reason to prefer extending the type, not to design S3-1e now.
- **The Principal decides PD-2.** The missing d, the `evaluatedFor` mapping and the naming are document fixes.

### PAF-3: Competence and a declared gap
| Recorded kind | D-300 | D-181 / D-202 (2) | Governance verdict (PD-3 (a)) | Membership outcome (S-4 mapping) | Permanent? |
|---|---|---|---|---|---|
| worked out | basis | — | Authorised | Authorised (`competenceVerified` = true) | — |
| asserted | basis | — | Authorised | Authorised (`competenceVerified` = false) | — |
| declared gap | never authorises | "recorded but takes no effect (`Undetermined`)" | Unknown `competence-undetermined` | Undetermined | **yes, for this part** (evaluations are never re-run; only a new resolution helps) |
| contradiction | never authorises | D-70 unchanged | NotAuthorised `competence-not-established` | NotAuthorised | yes |
| boundary not closed | — | — | Unknown `boundary-not-closed` | Undetermined | **no: transient** |

**Analysis.**
- **Both published vocabularies already merge the two "unknowns":** `AuthorityVerdict::Unknown` cites D-181, and Membership's `Undetermined` covers "rules silent **or** sources unavailable".
- **(a) is therefore consistent with D-181's own word.** The difference between "not yet known" and "known, recorded gap" survives **only in the reason string**:
  - `boundary-not-closed`: a retry may succeed;
  - `competence-undetermined`: a recorded, known gap; a retry will never succeed for this part.
- **(b)** records a "No" where D-181 says undetermined.

**Recommendation: (a), with two conditions:**
- the published docblock lists the closed reason set and says which reasons are transient;
- the S-4 contract must carry the Governance reason into `AuthorityBasis.reason` unchanged.

**A distinct verdict value is not warranted:** it would change published language without a business need.

**Still open:**
- **The editor-check divergence** (gap → NotAuthorised) remains an observation.
- **The Principal decides PD-3.**

### PAF-4: Temporal semantics
| Concept | Source | Representation | Owner | Used by C-2 |
|---|---|---|---|---|
| reference date | D-398 TD-2 | ISO civil date | Organisation | never compared |
| decision day | D-12, D-202 (2) | Governance `Day` | Governance | competence is fixed as of it; returned |
| part effective day | D-202 (5), D-12 | `Day` | Governance | d ≥ `effectiveOn` |
| authority evaluation day d | PD-4 (1) | supplied by the caller as an int | consumer | yes |
| knowledge boundary | D-216 / D-357 | epoch µs | Governance | `closedThrough` |
| Membership effective / recorded | D-205 | `TimePoint` | Membership | — |

**The challenge to `d ≥ effectiveOn`:**
- **Necessary:** yes, by analogy with D-360 (3) and D-12 ("applicable on its effective date"). It is an extension to G-4, so it rightly goes to the Principal.
- **Not sufficient:**
  1. **Retroactive `effectiveOn` < decision day:** a d before the organ's decision passes, which authorises recording "on" a day before the decision existed (fact C-7).
  2. **No upper bound:** a future d is answered from present knowledge. Governance has no "today" (PL-13 P3), so d is trusted from the caller.
  3. **A past d:** the answer can be stored as authority "for" a day long before the actual recording, so the evidence misstates when the act happened. D-205 constrains only the Membership fact.
- **The scope is correct:** the organ's later end is irrelevant, because competence is fixed on the decision day (D-12).
- **Repeated execution:** Authorised again (D-397, D-399). TC-7's "used once" is a candidate's wording, not a decision. Duplicates are prevented by TC-3, and no lifecycle tracker is created.
- **Corrections (P-9):** once persisted, `ruleRef` and the sitting may change as known now. Stored answers stay as historic evidence (D-357). The attestation fields cannot be corrected: `Resolution::correct` covers the sitting and the citation only.
- **D-397 / D-399 bypass:** not through time. The D-397 gap comes only from PAF-1.

**What the decisions settle:** competence is fixed on the decision day; the reference date is not compared; there is no supersession.

**What the Principal must decide:**
- the meaning of d;
- whether d ≥ max(`effectiveOn`, decision day);
- whether d is bounded above. Until PL-13 P3 it can only be bounded by the consumer, so record that as an S-4 constraint.

### PAF-5: Read-only and CQRS
**Finding.** The claim in I-10, "the only write is the boundary close", is accurate:
- the close writes the head row (inserted if absent, then updated) and session settings;
- it writes no fact, no decision-log entry and no outbox row;
- `findResolution` is a pure SELECT plus decoding.

**The proposed I-10 test is weak:**
- C-1 and C-2 receive no write port, so an in-memory "counting double" showing zero commits is tautological;
- the PostgreSQL check covers only `gov_resolutions` and the outbox.

**Recommendation:**
1. **A reflection or architecture test** that the constructors of both classes depend only on `KnowledgeBoundaryQuery` and `ResolutionRepository`.
2. **In PostgreSQL, assert the whole `counts()` map** (already in the harness, `:149`) is unchanged, and document that the head row may be created or updated.
3. **State in the contract that both questions throw inside an open transaction.** S-4 and S-5 must ask outside their transactions; `DecideAndAppend` already does.

### PAF-6: Published language and the ratchet
**Dependency direction:**
- the Membership Infrastructure adapter (S-4) → Governance Application (published);
- Organisation (S-5) → Governance Application (published);
- Governance → its own ports only.

**S-2a-2 itself introduces no A-1 … A-3 violation,** provided the new classes live under `Application/Organisational`, use no facades or Eloquent, and touch no other context.

**Points:**
- **`TenantId`** is Shared (A-6). OK.
- **`int $dayOrdinal`** has a precedent (`ParticipationRuleAnswer::$day`), but **its origin (PQ-2) is unrecorded, so a published int whose epoch is not a decision is a stability risk.**
  - Name it `day`, and document it as "organisation-local day ordinal (D-294); conversion via PL-13".
  - Consumers cannot produce real values until P3.
- **Concrete published classes:** publishing concrete `final` service classes ties consumers to their construction. This is acceptable, because the container resolves them (P-1). A published interface is optional, not required.
- **Deferring the baseline (PD-6 (b)) is safe:** A-3 fails at the first import that is not listed, so the guard forces the listing; deferral weakens nothing.
- **C-1 and C-2 as separate classes:** OK.

**No violations were identified.**

### PAF-7: Capability boundaries
- **C-1 is descriptive; C-2 is the decision.**
  - **The risk:** S-5 reads C-1's `Found` (which carries a competence kind) as authority, including for gap or contradiction parts.
  - **The fix:** state in C-1's docblock that `Found` is not authority; Membership authority is C-2 only.
- **Both perform the same boundary → find → `fromPart` classification.** Use one internal, unpublished reading step so that "not found" cannot diverge, and add a consistency test.
- **No universal authority framework:**
  - checking the part type `AttestRegisterPackage` is a specific act check in the style of D-360 F2, not D-300 option B; keep it explicit;
  - the PD-2 discriminator keeps `AuthorityAnswer` from becoming a generic bag.
- **The smallest useful capability:** C-2, plus whatever S-5 needs: C-1 (by citation), and a read by package per PAF-1.

## F. Additional findings
**Major**
- **F-A (PAF-1):** PD-1 omits the U-1 brief's statement ("S-5 refuses … across attestations") and the A′ option.
- **F-B (PAF-2, PAF-4):** the `at` / `evaluatedFor` / `decisionDay` mapping is inconsistent, and d is not echoed in the answer.
- **F-C (PAF-4):** there is no rule for d before the decision day under a retroactive `effectiveOn`, and no upper bound on d.

**Minor**
- **F-D:** "a negative ordinal → `no-such-attestation`" mislabels a malformed request as a missing attestation. Use a contract exception, or a distinct reason such as `invalid-request`.
- **F-E:** the §5.4 note "`checkedAt` … as in P-12" is factually wrong: P-12 uses Governance's `evaluatedAt`.
- **F-F:** the name `ruleFingerprint` is misleading: it is a document fingerprint.
- **F-G:** the P-3 line references are wrong (`KnowledgeBoundaryQuery.php` has 52 lines; the methods are at `:26` and `:36`).
- **F-H: a handed-on constraint is missing.** S-4 and S-5 must pass **recomputed** fP and fV to C-2. Passing values copied from C-1 makes the match a tautology.
- **F-I:** decoder failures (`InconsistentStoredRecord`, `ValueError`) surface as exceptions, while malformed attestation *content* gives Unknown. The documents should state that split.

**Observations**
- **F-J:** attest parts recorded before D-401 in development or test databases now read as null, so `basis-not-established` is reachable, not only "fail-closed theory".
- **F-K:** one C-2 call per imported row means one boundary write per row. Under concurrent Governance recording, NOWAIT gives Unknown, so rows wait. **This is an S-4 / S-5 throughput concern, not S-2a-2's.**
- **F-L:** the push contract requires a competence fingerprint even for worked out, but Governance's model has none. **This is a pre-existing D-257 mismatch, not introduced here.**

## G. Contract review
| Aspect | Assessment | Unresolved |
|---|---|---|
| Request | primitives plus `TenantId`; one citation; P, fP, V, fV; d | the meaning and bounds of d; the negative ordinal |
| Answer | verdict, reason, `closedThrough`, r, p, organ, sitting, rule, version, document fingerprint, days | the d echo; the basis discriminator; the fingerprint's name |
| Responsibilities | **Governance:** existence, match, effective day, competence. **S-5:** integrity and the conflict refusal. **Membership:** add-only | where the conflict refusal is enabled (PAF-1) |
| Dependencies | existing ports only (A′ or A); a new read under B | — |
| Invariants | I-1 … I-11 are sound | I-1 depends on PD-1; I-8 depends on PD-4 |
| Failure semantics | the 17-row table is coherent. Isolation: an exception for a non-routed organisation; "not found" for another organisation's record | F-D, F-I |
| Provenance | D-202 explainability covered | the evaluated-for day |
| Privacy | no recorder, recording authority, procedure evidence, sitting date or minutes; one reason hides other part types. **`attestation-does-not-match` reveals that (r, p) is an attestation to an in-process caller of the same organisation: acceptable** | — |
| Temporal | see PAF-4 | PD-4 |

## H. Test-plan challenge
- **Sound:** steps 1, 2, 5, 6, 8, 9, 10, 13 and 17. The order (domain → lookup → authority → PostgreSQL → planted fault) and the levels are correct.
- **Weak:**
  - step 3's in-memory isolation proves only the double's keying; the real proof is 16b;
  - step 15 is tautological (PAF-5);
  - 16e covers only two tables (use `counts()`).
- **Missing:**
  - a constructor-dependency test (for I-1 "no search" and I-10);
  - a test that C-1 and C-2 classify the same inputs identically;
  - a personal-data value guard on the C-2 `AuthorityAnswer` (step 12), not only on C-1;
  - **a PostgreSQL round trip of an *asserted* part:** `seedResolution` seeds worked-out parts only, so the jsonb path of the citation fingerprint is not exercised;
  - a case with d before the decision day (after PD-4);
  - a test of the negative-ordinal behaviour once F-D is decided.
- **Redundant:** none significant.
- **I-11** is proved only for the fields that exist. **Add the d echo once it is decided.**
- **STOP conditions** are adequate. **Add one:** stop if PQ-2 or PL-13 is recorded with day semantics that differ from the ordinals used.

## I. Principal decision brief (questions only; not answered here)
1. **PD-1 (D-397).**
   - **Business question:** must the platform refuse to execute when the organ attested one package id with conflicting contents?
   - **Architectural question:** where does a by-package Governance read live, and when?
   - **Options:**
     - **A:** narrow D-397, recorded;
     - **A′:** citation now, with the by-package read as a recorded S-5 prerequisite;
     - **B:** the by-package read now.
   - **Consequences:** A loses detection; A′ defers it; B grows the slice.
   - **Sub-question:** does C-2 also refuse on a conflict?
   - **References:** D-397, the U-1 brief §C, TC-9 #1, D-396, D-357.
   - **Uncertainty:** none about the text; the choice is policy.
2. **PD-2 (the shape of the authority answer).**
   - **Options:** (i) extend the existing type, with or without an explicit basis discriminator; (ii) a separate type.
   - **References:** D-355, D-202, ES-005.4.
3. **PD-3 (the gap label).**
   - **Options:** (a) Unknown, reason `competence-undetermined`; (b) NotAuthorised.
   - **References:** D-181, D-202 (2), D-300.
4. **PD-4 (time).**
   - **To decide:**
     - the meaning of d and its mapping to Membership's `evaluatedFor`;
     - d ≥ `effectiveOn`, and whether also d ≥ the decision day;
     - an upper bound (the consumer's obligation until PL-13 P3);
     - re-execution;
     - no reference-date comparison.
   - **References:** D-12, D-205, D-360 (3), D-398, D-399.
5. **PD-5 (exposure):** as framed; no change.
6. **PD-6 (baseline timing):** as framed; low stakes.

## J. Candidate plan disposition
**PLAN REQUIRES DOCUMENT REVISION.**
- **What is sound:** the slice structure, the ports, the test levels and the guards.
- **What needs revising:**
  - it assumes PD-1 A on a misstated basis;
  - it lacks the d echo and the `evaluatedFor` resolution;
  - its I-10 test strategy is weak;
  - its temporal invariant I-8 is incomplete.

None of this makes the plan architecturally unsound. **This is not implementation acceptance.**

## K. Recommended next sequence (bounded; no GO)
1. **Session A revises the discovery report and the plan:**
   - **PD-1:** restated with A / A′ / B, quoting the U-1 brief; TC-9 #1 left unchanged.
   - **PD-2:** the d echo, the `evaluatedFor` mapping, the fingerprint's name, and the discriminator as an option.
   - **PD-4:** the decision-day lower bound and the upper-bound question.
   - **Findings:** F-D, F-E, F-G, F-H and F-I fixed.
   - **Tests:** the test-plan changes from §H.
2. **Optional:** a short re-check of the revision (delta only).
3. **The Principal's decision round** on PD-1 … PD-6.
4. **If needed,** a plan revision; then plan acceptance and a separate implementation go.

## L. Repository safety report
- **This reviewer:**
  - created and modified no files;
  - made no code, test or migration change;
  - staged, committed and pushed nothing;
  - deleted no branch or worktree;
  - touched no database;
  - did not read `.env`;
  - ran no tests.
- **Commands used:** read-only only (`git rev-parse`, `git log`, `git show --stat`, `git status`, `cat`, `sed`, `grep`, `find`, `wc`).
- **Other sessions' work:** their 23 uncommitted entries are untouched.
- **This file:** saved by the parent session (Session A) as one new file, not staged and not committed.

*A same-model-family AI reviewer (Claude). Not human, not external, not acceptance, not a GO.*
