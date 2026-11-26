# First working journey S-2a-2 (G-4 read side): discovery report, proposed contract and Principal decision list

| | |
|---|---|
| **Status** | **DISCOVERY / DESIGN ONLY — NOT AUTHORISED FOR IMPLEMENTATION.** Decides nothing, allocates no decision number, authorises nothing |
| **Revision** | **Rev 2 (2026-11-26):** every finding F-1 … F-16 of the independent review `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-plan-independent-review.md` (`f3489aff3`) is addressed; see §12 for where. **Rev 1:** the initial discovery (superseded in place) |
| **Author** | Session A, read-only discovery. **Not an independent review** |
| **Commission** | the Principal's S-2a-2 discovery and design instruction (2026-11-26) |
| **Candidate plan** | `docs/plans/20261126-2255-first-working-journey-s2a-2-g4-read-side-plan.md` (rev 2, CANDIDATE) |
| **Baseline** | `election-flow-updated` at `92fac7951` (S-2a-1 merged `18da41b08`, D-402) |
| **Labels** | **VERIFIED** (read in the repository) · **DECIDED** (a recorded decision) · **PROPOSED** (this design) · **PD** (needs a Principal decision) |

## 1. Repository state observed (VERIFIED)
- **Branch and head:** `election-flow-updated`, head `92fac7951` at discovery. S-2a-1 is merged (`18da41b08`) and recorded as accepted (D-402).
- **Other sessions' work:** 13 tracked files are modified and uncommitted, and there are several untracked files. All of it is untouched.
- **S-2a-1 worktree:** `nrna1-gov-s2a1` and its branch still exist; deletion is not authorised.
- **Next free numbers:** decision D-403; backlog PBDIGIT-414.

## 2. Authoritative sources examined
**Decisions (register §11.x, VERIFIED text):**

| Decision | What it says, as it bears on S-2a-2 |
|---|---|
| D-148 | The registrar records from evidence; the platform creates no authority |
| D-167, D-181 | Never assign authority by default. A declared gap means the act is recorded but takes no effect (`Undetermined`) |
| D-202 (2), (5) … (7) | A decision is explainable. (2): competence per part, worked out, asserted, a declared gap "with D-181's effect", or a contradiction. (5): dates. (6): what each part decided. (7): what PublicDigit knew, and when |
| D-216 (1) | One knowledge boundary `governanceClosedThrough`, read by closing then reading. Beyond it, AuthorityCheck is `Unknown` ("no `NotAuthorised` recorded") |
| **D-300** | **Only a part whose competence is worked out or asserted can be the basis of an organisational action.** A declared gap, a contradiction, or a missing or unrecognised evaluation never authorises: fail closed. No action-type matching |
| D-355 | Membership acts needing competence are decided by an organ's resolution part. **AuthorityCheck answers from that part's competence evaluation** |
| D-357 | Queries answer as known at the query moment; earlier knowledge is refused. **Fail-closed:** a basis whose validity cannot be established never yields `Authorised` |
| D-358 | Every term stores its basis, so that AuthorityCheck can explain its answer (term, competence kind, citation, decision reference). Cited here only as the editor-check precedent for explainable answers |
| D-366 | GQ-3: every Governance query uses the one boundary, close then read |
| D-383 … D-390 | The import. Attested recording is not admission (D-384). The attestation scope, and the importer gains no authority (D-387). Never more or different rows (D-387). Ownership (D-389) |
| D-391 | G-2: the registrar's self-designation safeguards |
| D-392 | The member number |
| D-396 … D-399 | The S-2a split, **with G-2 as a separately authorised slice**. Attestations are immutable facts; consumers cite exactly one part and **refuse conflicting package fingerprints for the same package id** (D-397). TD-1 and TD-2 (D-398). No withdrawal or supersession (D-399) |
| D-400 … D-402 | S-2a-1 plan accepted (its §21 states **"G-2 is independent"**) and go; the printable-ASCII rule; acceptance |

**Documents:**
- technical contract `2026-11-26-first-working-journey-technical-contract.md`, especially TC-3, TC-5, TC-7 (G-4 lifecycle "used once, at execution"), TC-9 row 1 ("read the attesting part **(P, V)**"), and the "derived" note that `record-attested-membership` follows from D-384;
- parent plan `docs/plans/20261126-2036-…` (rev 3);
- S-2a-1 plan `docs/plans/20261126-2106-…` §21;
- developer guides `governance/17`, `18`, `20`, `21`, `22`.

## 3. Existing implementation patterns (VERIFIED)
| # | Fact | Evidence |
|---|---|---|
| P-1 | **A Governance AuthorityCheck exists, for the newsletter editor only:** close, then read the boundary (not closed → `Unknown`); the actor's term; the term's basis part; then `Authorised` with a citation, `NotAuthorised` or `Unknown` with a reason.<br>**A final readonly Application class with port dependencies.** No explicit binding of its own, but **resolvable through the existing port bindings**: the PostgreSQL test builds it with `app->make(...)` | `FunctionalOfficeAuthorityCheck.php`; `GovernanceOrganisationalServiceProvider.php:28-37`; `PostgresFunctionalOfficeAuthorityTest` |
| P-2 | **The published `AuthorityAnswer`:**<br>• verdict and reason; `closedThrough`;<br>• `tenureRef`, `positionRef`, `competenceKind`;<br>• `citation` (**one string**, `ruleRef (policyVersion)`, built at `FunctionalOfficeAuthorityCheck.php:124-125`);<br>• `resolutionRef`, `partRef`.<br>**`authorised()` requires a tenure and a position.** It has **no** field for the organ, the sitting, the dates or a rule fingerprint. No test reflects on its shape | `PublishedLanguage/AuthorityAnswer.php`, `AuthorityVerdict.php` |
| P-3 | **The knowledge boundary:** `KnowledgeBoundaryQuery::asKnownNow` returns **only `Closed` or `NotClosed`**. `HistoryNotKept` comes only from `asKnownAt(τ)`, which takes an earlier τ. **The S-2a-2 questions take no τ, so `history-not-kept` cannot occur in them** | `KnowledgeBoundaryQuery.php:45-52` vs `:56-60` |
| P-4 | **Competence (`CompetenceEvaluation`):**<br>• `isAuthorising()` is true for worked out or asserted (`:71`).<br>• **Worked out:** carries a grant provision and version (`ruleRef`, `policyVersion`), **no `RuleCitation`**.<br>• **Asserted:** carries `RuleCitation(provision, documentVersion, fingerprint)`, a sitting, a recorder, a recording authority and an attachment.<br>• Declared gap and contradiction carry a diagnostic.<br>**The editor check maps every non-authorising kind to `NotAuthorised` (`competence-not-established`), citing D-300** | `CompetenceEvaluation.php`, `RuleCitation.php`, `FunctionalOfficeAuthorityCheck.php` docblock |
| P-5 | **Reading a resolution:** `ResolutionRepository::findResolution(organisation, id)` is the only read port. **No query by part type or content** | `Ports/ResolutionRepository.php` |
| P-6 | **Organisation isolation:**<br>• one database per organisation;<br>• `RoutedGovernanceStore` and `RoutedGovernanceKnowledge` throw `NotTheRoutedOrganisation` for any organisation but the routed one;<br>• **in addition, `findResolution` filters by `organisation_id` in SQL** (`PostgresGovernanceStore.php:90`);<br>• resolution ids are per organisation | `Infrastructure/Organisational/*` |
| P-7 | **`RegisterAttestation::fromPart(Part): ?self`:** six fields; null for another type or a malformed part | `Domain/Organisational/RegisterAttestation.php` |
| P-8 | **A part:** id, type, content (strings), `effectiveOn` (a Governance `Day`), evaluation.<br>**A resolution:** organisation, deciding organ, `SittingRef(ref, date: Day, evidenceRef)`, decision date, procedure evidence, recorder (`PersonRef`), recording authority, parts | `Part.php`, `Resolution.php`, `SittingRef.php` |
| P-9 | **Corrections (GC-7) are domain-only;** no repository or persistence | `Resolution::correct`; grep |
| P-10 | **Governance has no publication, visibility or "discoverable" concept** | grep of `Domain/` and `Application/Organisational` |
| P-11 | **Membership's consumer port:**<br>• `AuthorityCheckPort::check(tenant, AuthorityRequest) → AuthorityDecision`;<br>• **no `record-attested-membership` case in `MembershipAct`**;<br>• `AuthorityRequest` **refuses `partRef` for any act that is not pushed**, and has no field for P, fP, V or fV;<br>• `AuthorityRequest::at` is "the decision date the authority is evaluated for" (D-12) | `Membership/Application/Organisational/Ports/*` |
| P-12 | **Precedent: the authority is the part's own evaluation.** `PushedPartAuthority::evidenceOf` builds:<br>• `AuthorityEvidence::of(actor = organ ref, capacity = 'organ:<organ>', ruleRef = provision, policyVersion = provision version, result, checkedAt, competenceVerified, basis)`;<br>• `AuthorityBasis::of(outcome, reason, evaluatedFor, competenceKind, decisionRef = part id, evidence = [fingerprint, sitting ref, …])` | `Push/PushedPartAuthority.php`; `Membership/Domain/Organisational/AuthorityEvidence.php:40`, `AuthorityBasis.php:48` |
| P-13 | **No Governance type in the published-language baseline,** and no external import of `PublishedLanguage\*`. Under A-3 (`ArchitectureRatchet.php:201`), whatever another context imports from Governance must be listed there | `tests/Architecture/baselines/published-language.json` |
| P-14 | **PostgreSQL tests exist:** `PostgresFunctionalOfficeAuthorityTest`, which includes a "held head" boundary case and `test_another_organisation_is_refused`, plus `PostgresParticipationRuleTest` and `PostgresGovernanceKnowledgeTest` | `tests/Feature/Contexts/Governance/Organisational/` |
| P-15 | **PBDIGIT-413 (command fingerprint, invalid UTF-8) does not affect a query** | backlog item |

## 4. The business question

### 4.1 DECIDED
- **Purpose (D-383, D-384, D-387):** a joining organisation's existing register is **recorded**, row by row (Importable rows of the attested snapshot only), as existing memberships with attested provenance. **This is not admission.**
- **Authority:** the organ's attestation part (D-355 pattern). **The importer gains no authority.**
- **Basis rule (D-300):** only worked-out or asserted competence can be a basis.
- **Consumption contract (D-397):** cite exactly one part; refuse conflicting package fingerprints for the same package id; never choose silently.
- **Contract limits:** D-398 (format only; S-5 recomputes); D-399 (no withdrawal or supersession); D-396 (Governance owns the lookup and the answer; D-357 / D-366; organisation isolation).
- **G-2 is independent** of S-2a-2: D-396 makes it a separate slice, and the S-2a-1 plan §21, accepted by D-400 (1), says "G-2 is independent". *(Rev 1's PD-7 is withdrawn as already decided.)*
- **Derived:** `record-attested-membership` is a Membership act kind (S-4's work).

### 4.2 What the answer means (PROPOSED)
> *"As known now in organisation O, resolution part (r, p) is a recorded attestation by organ X of package P with fingerprint fP, as validated in snapshot V with fingerprint fV; its competence is worked out or asserted (D-300), with this citation; and it is in effect on day d. Recording memberships for the Importable rows of exactly (P, V) on day d therefore rests on that part."*

**It does NOT authorise:**
- any row outside V's Importable set, or of another P or V;
- any change to a recorded membership (D-388);
- any admission;
- running the import (Organisation's, D-389);
- any person.

**It does not say:** that the rows or fingerprints are correct.

**Scope:** organisation-, resolution- and part-specific, and package-level. Governance holds no rows (D-389).

### 4.3 Inputs (PROPOSED)
| Supplied by the caller | Retrieved by Governance |
|---|---|
| organisation O | the boundary (close, then read) |
| the citation (r, p) | resolution r in O and its part p |
| P, fP, V, fV (what the caller holds) | the part's type, its six fields, its evaluation, its `effectiveOn`, the organ, the sitting, the decision date |
| **d, the recording day** (the meaning is PD-4) | |

**The importer is not an input.** Who may *run* an import is S-5's (Organisation) concern.

### 4.4 "Published lookup" is a published-language query, not a publication status (finding)
- **Basis:** P-10.
- **What the commission's cases reduce to:** "not published or discoverable" means "not found in O as known now".
- **Callers:** in-process application code only; no endpoint.

## 5. Proposed contract (PROPOSED; options marked PD)

### 5.1 Request signatures (fixes F-7)
**Both entry points take primitives or Shared types only, so no Governance Domain type ever needs to be published:**
- `RegisterAttestationLookup::find(TenantId $organisation, string $resolutionRef, string $partRef): RegisterAttestationAnswer`
- `AttestedMembershipAuthorityCheck::check(TenantId $organisation, string $resolutionRef, string $partRef, string $package, string $packageFingerprint, string $snapshot, string $snapshotFingerprint, int $dayOrdinal): AuthorityAnswer`

**Notes:**
- `TenantId` is Shared (A-6), so importable already.
- The `Day`, `ResolutionId` and `PartId` value objects are built inside Governance.
- **A malformed id or a negative ordinal is not an exception:** it answers `NotFound` / `NotAuthorised` (`no-such-attestation`). Nothing with that id can exist.

**What S-4 and S-5 must later publish (PD-6 (b): when first imported):** `RegisterAttestationLookup`, `AttestedMembershipAuthorityCheck`, `PublishedLanguage\RegisterAttestationAnswer` (with its outcome enum), `PublishedLanguage\AuthorityAnswer`, `PublishedLanguage\AuthorityVerdict`. **Nothing from Governance `Domain`.**

### 5.2 C-1, the lookup
**Outcomes:**

| Outcome | When | Content |
|---|---|---|
| **Found** | boundary closed; r is in O; p is in r; p is an attest-register-package part that reads as a `RegisterAttestation` | `closedThrough`, r, p, the six fields, `organRef`, `sittingRef` (**`SittingRef::ref` only**, PD-5), `decisionDay` and `effectiveDay` (Governance day ordinals, labelled as such), `competenceKind`, `ruleRef`, `policyVersion`, `ruleFingerprint` (asserted only, otherwise null) |
| **NotFound** `no-such-attestation` | boundary closed; r is not in O, p is not in r, the id is malformed, **or p is another part type** | `closedThrough`, the reason |
| **Unknown** `boundary-not-closed` | the boundary is not closed | `closedThrough`, the reason |
| **Unknown** `basis-not-established` | an attest part that does not read as a `RegisterAttestation` (unreachable after D-400 recording; fail-closed) | `closedThrough`, the reason |

**Reason vocabulary (fixes F-3, F-8):** one shared "not found" reason, `no-such-attestation`, for both C-1 and C-2 and for every not-found cause. A distinct "another type" reason would tell a caller that (r, p) exists as some other part. One reason is simpler and reveals less.

**Never returned:**
- the recorder;
- the recording authority;
- the procedure evidence;
- **the sitting's date and its `evidenceRef` (the minutes)**;
- other parts;
- any personal data.

### 5.3 C-2, the authority answer
**Steps:**
1. **Boundary:** if it is not closed, `Unknown` `boundary-not-closed`.
2. **Read and check the part** as in C-1.
   - Not found (any cause): `NotAuthorised` `no-such-attestation`.
   - Malformed: `Unknown` `basis-not-established`.
   - **Why NotAuthorised here, while the editor check gives Unknown for an unknown basis (fixes F-9):**
     - the editor check follows a basis reference *stored in Governance's own term*. If that reference is missing, Governance's own record is incomplete, so validity cannot be established.
     - here the citation is *supplied by the caller*. With the boundary closed, Governance's knowledge is complete (G-Q1 (d)), so "no such part in O" is a sound negative.
3. **Match:** `RegisterAttestation::attests(P, fP, V, fV)` (exact equality). Any difference: `NotAuthorised` `attestation-does-not-match`. **There is no computation (D-398) and no reference-date comparison (TD-2).**
4. **Effective day:** if d is before `effectiveOn`, `NotAuthorised` `part-not-yet-in-effect` (PD-4).
5. **Competence (D-300; PD-3):**
   - worked out or asserted: `Authorised`;
   - contradiction: `NotAuthorised` `competence-not-established`;
   - declared gap: PD-3.
6. **`Authorised`:** through `AuthorityAnswer::authorisedByPart(...)` (PD-2), with exactly the fields of §5.4.

**Not re-checked:** the organ's later end, later resolutions, other attestations (D-397, D-399; PD-4).

### 5.4 The fields an organ-part `Authorised` answer carries (fixes F-2)
Each field is checked against what S-4 must hand to Membership: `AuthorityEvidence::of` / `AuthorityBasis::of`, as in `PushedPartAuthority::evidenceOf` (P-12).

| New nullable property on `AuthorityAnswer` | Value | Membership needs it as |
|---|---|---|
| `organRef` | the deciding organ id | `actor`, and `capacity = 'organ:' . organRef` (built by S-4) |
| `ruleRef` | `evaluation->ruleRef()`: the grant provision (worked out) or the cited provision (asserted) | `ruleRef` |
| `policyVersion` | `evaluation->policyVersion()` | `policyVersion` |
| `ruleFingerprint` | `RuleCitation::$fingerprint`, **asserted only; null for worked out** | an `evidence[]` entry |
| `sittingRef` | `SittingRef::ref` | an `evidence[]` entry |
| `decisionDay` | the resolution's decision date (Governance day ordinal) | `evaluatedFor` (S-4 converts it; PL-13) |
| `effectiveDay` | the part's `effectiveOn` (ordinal) | explanation only |

- **Existing properties reused unchanged:**
  - `verdict`, `reason`, `closedThrough`;
  - `competenceKind` (`competenceVerified` = worked out, as in P-12);
  - `resolutionRef`, `partRef` (`decisionRef`);
  - `citation` (the same `ruleRef (policyVersion)` string, kept for parity).
- **`tenureRef` and `positionRef` are null. `positionRef` is never reused for the organ.**
- **`checkedAt`** is the consumer's instant, as in P-12, not Governance's.
- **This changes the published shape:** seven new nullable properties and one new factory. **`authorised()` and all existing values are unchanged**, and no current test reflects on the shape (P-2).

### 5.5 Citation and provenance
- **D-202 explainability:** §5.2 and §5.4 cover the organ, the sitting (2)…(3), the dates (5), what was decided (6), and `closedThrough` (7).
- **Consumers store the answer** (D-357).
- **No notice comes from a read;** G-2 is a separate slice (§4.1).

### 5.6 Isolation and security
- **Only O's routed store is read.** A request naming a non-routed O raises `NotTheRoutedOrganisation`, which is an error, not an answer (§7 row 7).
- **Another organisation's resolution:** when organisation B, routed to its own database, asks for A's (r, p), the answer is `no-such-attestation`. **This is indistinguishable from "missing"** (§7 row 6); the SQL `organisation_id` filter (P-6) is a second guard.
- **Infrastructure failure:** an exception, never a negative answer.
- **No personal data.**

## 6. Ownership and dependency direction (PROPOSED)
```
Organisation S-5 ──(published C-1)──▶ Governance
Membership S-4 adapter (implements Membership AuthorityCheckPort) ──(published C-2)──▶ Governance
Governance ──▶ its own store only
```
**By layer:**
- **Domain:** `RegisterAttestation::attests(...)` (pure).
- **Application:**
  - `RegisterAttestationLookup` and `AttestedMembershipAuthorityCheck` (final readonly; existing ports `KnowledgeBoundaryQuery`, `ResolutionRepository`);
  - `PublishedLanguage\RegisterAttestationAnswer`;
  - `AuthorityAnswer::authorisedByPart` plus seven nullable properties.
- **Infrastructure and interface:** none new.
- **No new binding:** both classes resolve through the existing port bindings (P-1).
- **Baseline:** no change in S-2a-2 (PD-6).

**Constraint handed on to S-4 (not built, F-14):**
- Membership's `AuthorityRequest` must carry, for `record-attested-membership`, the citation (r, p) and P, fP, V, fV.
- **It currently refuses `partRef` for non-pushed acts,** so S-4 must extend the request and relax that invariant for this act (an S-4 contract item).

## 7. Failure and ambiguity cases (PROPOSED)
| # | Case | Lookup (C-1) | Authority (C-2) |
|---|---|---|---|
| 1 | no part at (r, p), or r is unknown | NotFound `no-such-attestation` | NotAuthorised `no-such-attestation` |
| 2 | r exists, but p is not in it | NotFound `no-such-attestation` | NotAuthorised `no-such-attestation` |
| 3 | p is another part type | NotFound `no-such-attestation` | NotAuthorised `no-such-attestation` |
| 4 | an attest part that does not read as complete | Unknown `basis-not-established` | Unknown `basis-not-established` |
| 5 | a value supplied by the caller differs | — | NotAuthorised `attestation-does-not-match` |
| 6 | **B, routed to its own database, asks for A's (r, p)** | NotFound `no-such-attestation` (the same as 1) | NotAuthorised `no-such-attestation` |
| 7 | a request naming a non-routed organisation | exception `NotTheRoutedOrganisation` | exception |
| 8 | boundary not closed | Unknown `boundary-not-closed` | Unknown `boundary-not-closed` |
| 9 | several attestations of P exist | not visible; one citation per request | the same; no selection (D-397) |
| 10 | another part attests P with another fingerprint | **not detectable by any consumer under PD-1 A** (§9 PD-1) | the same |
| 11 | declared-gap competence | Found (kind shown) | PD-3 |
| 12 | contradiction | Found | NotAuthorised `competence-not-established` |
| 13 | d is before the effective day | Found | NotAuthorised `part-not-yet-in-effect` |
| 14 | the reference date is later than d | Found | **not compared** (TD-2): Authorised if the rest holds |
| 15 | the caller is unauthorised | n/a (in-process; no endpoint) | n/a; the importer is never an authority |
| 16 | the database is unavailable | exception | exception |
| 17 | the same attestation is executed again on a later day | — | **Authorised again** for any d ≥ `effectiveOn` (no lifecycle state in Governance). Duplicates are prevented by Membership's add-only refusal (TC-3). See PD-4 |

**`history-not-kept` cannot occur:** neither question takes τ (P-3).

## 8. Out of scope
- **Later slices:** S-2b, S-3, S-4 (`MembershipAct` case, `AuthorityRequest` extension, adapter, `RecordAttestedMembership`), S-5, G-2.
- **Not built here:**
  - search by package (PD-1 B);
  - withdrawal or supersession;
  - an HTTP API or a provider binding;
  - a published-language baseline change.
- **Unrelated work:** newsletter, forum, import, member-number policy.
- **Separate defects and follow-ups:** PBDIGIT-413; the S-1 follow-ups.

## 9. Principal decision list
| PD | Question | Why it matters | Options | Consequences | Recommendation | Left undecided |
|---|---|---|---|---|---|---|
| **PD-1** | **How is D-397's "refuse conflicting package fingerprints for the same package id" to be met, and so how does a consumer find an attestation?** | **Option A *interprets* a recorded decision (D-397).** The technical contract's TC-9 row 1 describes the published query as "read the attesting part **(P, V)**", a lookup by package | **A: citation only.** The operator supplies (r, p); C-1 and C-2 read that one part. D-397's conflict refusal is met **only against the cited part and the package S-5 holds**, which is immutable (D-388) and recomputed by S-5 (D-398).<br>**B: citation plus a list by package id.** A new published query returns *every* attest part for P with its fingerprints, never selecting. S-5 refuses if any two disagree, or if any disagrees with its recomputation | **A:**<br>• no new port, least exposure;<br>• **a conflicting second attestation of P is undetectable by any consumer**;<br>• TC-9 row 1's "(P, V)" wording would need correcting to "(r, p)".<br>**B:**<br>• a new repository method over `gov_resolutions.parts` (jsonb containment), possibly an index and so a migration;<br>• D-397 met literally;<br>• a larger S-2a-2 or a follow-on slice | **A, if the Principal confirms the narrower reading of D-397 for this journey.** S-5's recomputation against its own immutable package prevents executing anything other than what was attested. **B, if the conflict *detection* that D-397 states is required literally** | whether B is needed later (S-5) |
| **PD-2** | **How is an organ-part `Authorised` answer published?** | Model integrity (P-2); S-4 must build Membership evidence without parsing strings (P-12) | **(i)** extend `AuthorityAnswer` with **seven nullable properties** (`organRef`, `ruleRef`, `policyVersion`, `ruleFingerprint`, `sittingRef`, `decisionDay`, `effectiveDay`) and a factory `authorisedByPart`; tenure and position null; `positionRef` never reused.<br>**(ii)** a new published type `PartAuthorityAnswer` carrying the same fields, with the existing `AuthorityVerdict` | **(i):**<br>• one authority answer for both tenure-based and part-based authority, which S3-1e's admission parts (D-355) will reuse;<br>• the published shape grows; existing values unchanged.<br>**(ii):**<br>• a clean shape per authority kind;<br>• a second answer type, and consumers handle two | **(i)**, because one authority language exists already (ES-005.4: extend, never a second) and S-3-1e needs the same fields | — |
| **PD-3** | **What does a declared-gap competence on the attest part answer?** | D-300 forbids a gap from authorising; it does not decide the label. D-202 (2) and D-181 say "Undetermined, no effect". The S3-1d-2 editor check answers `NotAuthorised` | **(a)** gap → `Unknown` (`competence-undetermined`); contradiction → `NotAuthorised`.<br>**(b)** both → `NotAuthorised` | **(a):**<br>• follows D-181 and D-202 (2) literally, and is consistent with Membership's `AuthorityOutcome::Undetermined` and the `AuthorityVerdict` docblock;<br>• diverges from the editor check.<br>**(b):**<br>• consistent with the editor check;<br>• records "not authorised" where D-181 says undetermined | **(a)**; record the editor-check divergence as an observation, not a change | whether the editor check should follow (a separate item) |
| **PD-4** | **What does the day d mean, and which date rules apply?** | An answer must not invent temporal rules | **Confirm:**<br>• **(1) d is the recording day of the attested membership:** the day the membership fact is recorded, which is Membership's `AuthorityRequest::at` for that act (D-12, "the date the authority is evaluated for"). **S-4's adapter converts it into a Governance day ordinal** through PL-13 (not yet available; tests use ordinals).<br>• **(2)** d ≥ the part's `effectiveOn` is required.<br>• **(3)** later events do not affect the answer: the organ's end, later resolutions, other attestations (D-397, D-399).<br>• **(4)** the reference date is never compared (TD-2).<br>• **(5)** there is no lifecycle state in Governance, so the answer stays Authorised for any later d; re-execution is bounded only by Membership's add-only refusal. **This differs from TC-7's wording "used once, at execution"** | Not confirming any of these leaves the contract without a temporal rule | confirm (1) … (5) | the PL-13 conversion (P3) |
| **PD-5** | **What does the lookup expose?** | Information exposure; explainability | **(a)** §5.2: the six fields, the organ, **`SittingRef::ref` only**, the decision and effective days (as labelled ordinals), the competence kind, the rule ref and version, and the rule fingerprint (asserted only).<br>**(b)** also the sitting's minutes `evidenceRef` and the procedure evidence.<br>**(c)** omit the days until PL-13 P3 | **(a):** explainable; no document names.<br>**(b):** fuller evidence; document references leave Governance.<br>**(c):** less explainable | **(a)** | civil-date rendering |
| **PD-6** | **When do the Governance types enter the published-language baseline?** | A-3; publication is the owner's act | **(a)** in S-2a-2, with a test.<br>**(b)** when first imported (S-4 or S-5), using the list in §5.1 | **(a):** the contract is declared early.<br>**(b):** the baseline lists only what is imported; S-2a-2 changes no guard | **(b)** | — |

*(Rev 1's PD-7, "is G-2 a prerequisite?", is withdrawn: it is decided by D-396 and D-400 (1); see §4.1.)*

## 10. Limitations
- **No runtime path:** there is no runtime "today" (PL-13 P3) and no binding. Tests use caller-supplied ordinals.
- **Corrections:** once they are persisted (P-9), both queries must read the corrected citation.
- **No tests run:** discovery only.
- **Not independent:** the author also wrote S-2a-1.

## 11. Final recommendation
**S-2a-2 is bounded and reviewed** (READY WITH NON-BLOCKING FINDINGS, `f3489aff3`), and rev 2 addresses every finding.
- **The one remaining blocker to a GO:** the Principal's answers to PD-1 … PD-6.
- **PD-1 matters most:** it settles how D-397 is read.
- **PD-2 shapes the published authority language.**
- **No decision is taken here.**

## 12. Rev 2: where each review finding is addressed
| Finding | Where | Action |
|---|---|---|
| F-1 | §9 PD-1, §7 row 10 | PD-1 restated as an interpretation of D-397; TC-9 row 1 named; option B described |
| F-2 | §5.4, PD-2 | the seven fields named and checked against `PushedPartAuthority::evidenceOf`; `positionRef` not reused |
| F-3 | P-3, §5.2, §7 | `history-not-kept` stated as unreachable and removed from the vocabulary |
| F-4 | §2, P-4, PD-3 | D-300 and D-202 (2) added |
| F-5 | plan §6, §8 | tests added for I-6 and I-10 |
| F-6 | §5.2, PD-5 | `SittingRef::ref` only; date and minutes excluded and tested |
| F-7 | §5.1 | signatures use primitives and `TenantId`; the list to publish |
| F-8 | §5.2, §7 | one reason, `no-such-attestation` |
| F-9 | §5.3 step 2 | rationale added |
| F-10 | §2 (D-358), plan I-10 | D-358 summarised accurately; I-10 cites D-202 (6)/(7) and D-216 (1) |
| F-11 | §4.1 | PD-7 withdrawn as decided |
| F-12 | PD-4 (1) | the meaning of d defined |
| F-13 | §7 rows 6–7; plan step 14 | both PostgreSQL cases spelled out |
| F-14 | §6 | handed on as an S-4 contract item |
| F-15 | P-1, §6 | "no new binding; resolvable through existing bindings" |
| F-16 | §7 row 17, PD-4 (5) | the lifecycle consequence stated |

**Traceability:** D-148, D-167, D-181, D-202, D-216, D-300, D-355, D-357, D-358, D-366, D-383 … D-392, D-396 … D-402 · P-1 … P-15 · technical contract TC-3, TC-5, TC-7, TC-9 · independent review `f3489aff3`.
