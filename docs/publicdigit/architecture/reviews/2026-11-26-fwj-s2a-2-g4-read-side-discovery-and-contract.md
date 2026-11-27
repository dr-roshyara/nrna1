# First working journey S-2a-2 (G-4 read side): discovery report, proposed contract and Principal decision list

| | |
|---|---|
| **Status** | **DISCOVERY / DESIGN ONLY — NOT AUTHORISED FOR IMPLEMENTATION.** Authorises nothing. **PD-1 … PD-6 were decided by the Principal on 2026-11-27 and are recorded as D-403 … D-408 (§9.1)** |
| **Revision** | **Rev 6 (2026-11-27):** a documentation correction for the independent verification `docs/publicdigit/architecture/reviews/2026-11-27-fwj-s2a-2-rev5-independent-verification.md` (of rev 5, `89485d49a`): V5-1 … V5-6 addressed (§17), under the Principal's Rev 6 instruction. **No decision is changed.**<br>**Rev 5 (2026-11-27):** the independent delta review `docs/publicdigit/architecture/reviews/2026-11-27-fwj-s2a-2-rev4-delta-review.md` (`fb3b83388`) is addressed: R4-1 … R4-7 are fixed and R4-8 … R4-11 documented, under the Principal's Rev 5 instruction. The Principal confirmed the R4-2 interpretation. §15 maps each finding.<br>**Rev 4 (2026-11-27):** the Principal decision round is incorporated:<br>• PD-1 A′; PD-2 I-b; PD-3 A; PD-4 rules 1–9; PD-5 A; PD-6 B;<br>• PQ-2 (the day-ordinal origin) is verified;<br>• `basisKind` compatibility is specified;<br>• §14 holds the self-challenge.<br>**Rev 3 (2026-11-27):** revised for the independent architecture challenge `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-rev2-principal-architecture-challenge.md` (`60d6981f8`, REVISE BEFORE PRINCIPAL DECISION ROUND). Every PAF-1 … PAF-7 and F-A … F-L item is addressed; §13 maps them.<br>**Rev 2 (2026-11-26):** the first review `…-fwj-s2a-2-plan-independent-review.md` (`f3489aff3`, F-1 … F-16) addressed.<br>**Rev 1:** the initial discovery. Earlier revisions are superseded in place |
| **Author** | Session A. **Not an independent review** |
| **Commission** | the Principal's S-2a-2 discovery and design instruction (2026-11-26); rev 3 by the Principal's instruction of 2026-11-27 |
| **Candidate plan** | `docs/plans/20261126-2255-first-working-journey-s2a-2-g4-read-side-plan.md` (rev 6, CANDIDATE) |
| **Baseline** | **Rev 6 is authored on** `election-flow-updated` at `89485d49a` (verified 2026-11-27); rev 6 is uncommitted. Rev 5 is committed in `89485d49a`, rev 3 and rev 4 in `46d9b21cd`. Rev 5 was authored at `fb3b83388`. S-2a-1 merged `18da41b08` (D-402); D-403 … D-408 recorded (`46d9b21cd`). **Rev 1–3 were authored at `92fac7951`, `b472495ca` and `60d6981f8` respectively (historical)** |
| **Labels** | **VERIFIED** (read in the repository) · **DECIDED** (a recorded decision) · **PROPOSED** (this design) · **PD** (needs a Principal decision) |

## 1. Repository state (VERIFIED at rev 6 authoring, 2026-11-27)
- **Branch and head:** `election-flow-updated`, head `89485d49a` (rev 5).
- **Other sessions' work:** 13 tracked files and several untracked ones are uncommitted and untouched.
- **S-2a-1 worktree:** `nrna1-gov-s2a1` and its branch still exist.
- **Next free numbers:** decision **D-409** (register §11.213 holds D-403 … D-408); backlog PBDIGIT-414.

## 2. Authoritative sources (VERIFIED text)
| Source | What it says, as it bears on S-2a-2 |
|---|---|
| D-12 | Competence is checked on the decision date; content must be applicable on its effective date |
| D-148 | Records from evidence; the platform creates no authority |
| D-167, D-181 | No default authority. A declared gap is recorded but takes no effect (`Undetermined`) |
| D-202 (2), (5) … (7) | Explainable: per-part competence (including "gap declared, with D-181's effect"), dates, what was decided, what was known and when |
| **D-205** | (1) No Membership fact takes effect after it is recorded (nothing is future-dated). (3) The effective date is not after the decision date |
| D-216 (1), D-366 | One boundary; close, then read. Beyond it, AuthorityCheck is `Unknown` ("no `NotAuthorised` recorded") |
| D-300 | Only worked-out or asserted competence is a basis. A gap, a contradiction, or a missing or unrecognised evaluation never authorises: fail closed |
| D-355 | Membership acts needing competence answer from the organ part's competence evaluation |
| D-357 | Answers as known now. Fail-closed. **Consumers store the answer they act on** |
| D-358 | Terms store their basis (the editor-check precedent for explainable answers) |
| **D-360 (3)** | A resolution-part basis authorises only if it is in effect on the day evaluated, inclusive. **This is decided for designate-editor parts only** |
| D-383 … D-392 | The import: attested recording is not admission (D-384); attestation scope, the importer gains no authority, never more or different rows (D-387); add-only (D-388); ownership (D-389) |
| D-396 | S-2a-2 = "the published attestation lookup **and** the attestation-based authority answer". **It does not fix the lookup's key.** G-2 is a separate slice |
| **D-397** | Exact text: *"Attestations are immutable facts. S-2a-1 implements none of: a uniqueness rule …; automatic supersession; automatic selection of an authoritative attestation; conflict interpretation. Consumption contract: a consumer cites exactly one attesting part (resolution id and part id); **it refuses conflicting package fingerprints for the same package id**; it never silently chooses between attestations. Downstream, not decided here: the meaning of multiple snapshots, differing reference dates and contradictory later attestations."* |
| **U-1 brief (D-397's basis)** | `2026-11-26-fwj-s2a-g4-scope-and-contract-decision-brief.md` §C:<br>• "same package id, **different fingerprint** … package identity is broken. Organisation must never reuse an id for different content (an S-5 invariant), and a consumer must refuse";<br>• option (a), adopted as D-397: "… **S-5 refuses a package id whose fingerprints differ across attestations**".<br>§B: "The lookup comes from TC-9 #1, as an S-5 dependency" |
| **TC-9 row 1** | Organisation → Governance: "read the attesting part **(P, V)**", a new published query; on failure, refuse the run |
| D-398 | TD-1: format only; S-5 recomputes. TD-2: the reference date is a civil date, never compared |
| D-399 | No withdrawal or supersession |
| D-400 … D-402 | S-2a-1 plan accepted (§21: "G-2 is independent"); printable ASCII (D-401); acceptance |

## 3. Existing patterns (VERIFIED)
| # | Fact | Evidence |
|---|---|---|
| P-1 | **The editor AuthorityCheck:** close, then read (not closed → `Unknown`); term; basis part; an answer with a reason or a citation. **A final readonly Application class with no binding of its own, resolvable through the existing port bindings** | `FunctionalOfficeAuthorityCheck.php`; `GovernanceOrganisationalServiceProvider.php:28-37`; `PostgresFunctionalOfficeAuthorityTest` (`app->make`) |
| P-2 | **`AuthorityAnswer`:** 9 properties.<br>• `authorised()` requires a tenure and a position.<br>• `citation` is one string, `ruleRef (policyVersion)`.<br>• **`competenceKind` already carries `recorded-from-evidence`, which is a basis kind, not a competence kind** (`FunctionalOfficeAuthorityCheck.php:91`).<br>• No test reflects on its shape | `PublishedLanguage/AuthorityAnswer.php:20-36` |
| P-3 | **The boundary:** `asKnownNow` (`KnowledgeBoundaryQuery.php:26`) returns only `Closed` or `NotClosed`. `HistoryNotKept` comes only from `asKnownAt(τ)` (`:36`). **No τ is taken here, so `history-not-kept` cannot occur** | the file (52 lines) |
| P-4 | **Competence:**<br>• worked out: a grant provision and version, **no `RuleCitation`**;<br>• asserted: `RuleCitation(provision, documentVersion, fingerprint)`, where **the fingerprint is the rules *document's***, plus a sitting that must equal the resolution's (`Resolution.php:102-104, 200`);<br>• `isAuthorising()` (`:71`);<br>• the editor check maps a non-authorising kind to `NotAuthorised`, citing D-300 | `CompetenceEvaluation.php`, `RuleCitation.php` |
| P-5 | `ResolutionRepository::findResolution` is the only read port (`:15`). **Parts are stored in `gov_resolutions.parts jsonb`** (migration `2026_11_19_400100…:81-92`). A containment query is technically possible without a migration; an index is optional | ports, migration |
| P-6 | **Isolation:**<br>• one database per organisation;<br>• `RoutedGovernance*` throw `NotTheRoutedOrganisation`;<br>• `findResolution` also filters by `organisation_id` in SQL (`PostgresGovernanceStore.php:90`) | Infrastructure |
| P-7 | `RegisterAttestation::fromPart`: six fields; null for another type or a malformed part. **Parts recorded before D-401 in development or test databases can now read as null** | `RegisterAttestation.php`; D-401 |
| P-8 | **A part:** id, type, content, `effectiveOn`, evaluation. **A resolution:** organisation, organ, `SittingRef(ref, date, evidenceRef)`, decision date, procedure evidence, recorder, recording authority, parts.<br>**`Resolution::record` does not relate `effectiveOn` to the decision date:** a part may be retroactive (effective before the decision) or future-dated | `Part.php`, `Resolution.php:44-79`, `SittingRef.php` |
| P-9 | Corrections are domain-only; there is no persistence | grep |
| P-10 | **Governance has no publication or visibility concept** | grep |
| P-11 | **Membership:**<br>• no `record-attested-membership` act;<br>• `AuthorityRequest` refuses `partRef` for non-pushed acts (`:73-76`) and has no P, fP, V or fV;<br>• `at` is a `TimePoint`, "the decision date the authority is evaluated for (D-12)";<br>• `DecideAndAppend` asks for authority **outside any transaction**, once per attempt (`:71`);<br>• `AuthorityOutcome::Undetermined` = "rules silent **or** sources unavailable" | `Membership/…/Ports/*`, `DecideAndAppend.php` |
| P-12 | **Push precedent, `PushedPartAuthority::evidenceOf` (`:43-65`):**<br>• actor = organ; capacity `organ:<id>`; `ruleRef` / `policyVersion`;<br>• **`checkedAt` = Governance's `evaluatedAt`**;<br>• `competenceVerified` = worked out;<br>• `evaluatedFor` = the part's decision date; `decisionRef` = part id; evidence `[fingerprint, sittingRef]`;<br>• **`PushedCompetence::$fingerprint` is required even for worked out** | `PushedPartAuthority.php`, `PushedCompetence.php:221` |
| P-13 | **Pull precedent, `InterimRoleAuthority` (`:61, :69`):** `evaluatedFor` = `$request->at`; `checkedAt` = the consumer's clock | `InterimRoleAuthority.php` |
| P-14 | **`AuthorityBasis`:**<br>• `evaluatedFor` is "D-12: the decision date, distinct from checkedAt (τ)" (`:98`);<br>• Authorised requires a competence kind (`:119`);<br>• evidence entries must be non-empty strings (`:125-129`) | `AuthorityBasis.php` |
| P-15 | **The boundary close writes:**<br>• `INSERT … gov_decision_log_heads … ON CONFLICT DO NOTHING` (`GovernanceDecisionLogCloser.php:100`), then `UPDATE … closed_through` (`:117`);<br>• the session `lock_timeout`;<br>• a possible clock-regression warning.<br>**It throws `LogicException` inside an open transaction** (`PostgresGovernanceKnowledge.php:25`). **No fact, log entry or outbox row is written** | Infrastructure |
| P-16 | **Ratchet:**<br>• A-3 (`ArchitectureRatchet.php:201-203`) flags any cross-context import outside Shared and `published-language.json`;<br>• no Governance type is listed;<br>• `TenantId` is Shared (`shared-contents.json:13`);<br>• **`ParticipationRuleAnswer` already publishes `?int $day`** | guards |
| P-17 | **The day origin (PQ-2), verified in rev 4:**<br>• **The code:** `Day` is "an organisation-local calendar date, as a day ordinal", with **no origin written in the code**; it **refuses negative ordinals** (`Day.php:13`).<br>• **The approval:** PQ-2 was approved as **option A, "Governance counts from 1 January of year 1"** (PL-13 principal decision brief §5 and its summary table: "From 1 January of year 1"). The fixed difference to Membership's 1970 epoch is 719 162 days.<br>• **Not recorded:** register line 2330 lists PQ-2 among the PL-13 approvals "not recorded here … await their own recording authorisation". PL-13 plan v4.1 calls it "APPROVED, UNRECORDED", needed before P3.<br>• **No conversion exists:** nothing converts `CalendarDate` → `Day` in the code; it is P3, not built. **D-356 forbids "informal or temporary date conversion"** | `Day.php`; PL-13 brief §5; register :2330; plan v4.1 :24, :243, :255; grep (no `CalendarDate`→`Day` code) |
| P-17a | **`AuthorityAnswer::authorised` has exactly two callers**, both in `FunctionalOfficeAuthorityCheck`:<br>• `:91`: a term whose basis is a registrar record; `competenceKind` `recorded-from-evidence`;<br>• `:124`: a term whose basis is a resolution part.<br>Tests assert those values (`FunctionalOfficeAuthorityCheckTest.php:161-164, 254-256`). **There is no consumer outside Governance.** The domain's `BasisKind` has `resolution-part`, `rule-effect` and `registrar-record` | grep; `BasisKind.php` |
| P-18 | **Test helpers:**<br>• `GovernancePostgresTestCase::counts()` (`:149`) counts every Governance table and the outbox, **excluding `gov_decision_log_heads`**;<br>• **`seedResolution` (`:132`) seeds worked-out parts only**;<br>• `InMemoryGovernanceStore` keys resolutions by `organisation|id`;<br>• `FunctionalOfficeAuthorityCheckTest` already uses `reconstitute` | tests |
| P-19 | **PBDIGIT-413 does not affect a query** | backlog |

## 4. The business question

### 4.1 DECIDED
- **Attested recording is not admission** (D-384). The organ's attestation part is the authority (D-355, D-387), and the importer has none.
- **Only worked-out or asserted competence authorises** (D-300).
- **D-397:**
  - cite one part;
  - **refuse conflicting package fingerprints for the same package id**: per its recorded basis, S-5 refuses a package id whose fingerprints differ *across attestations*;
  - never choose silently.
- **Other bounds:** D-398 (format only; S-5 recomputes); D-399 (no withdrawal or supersession); D-396 (Governance owns the lookup and the answer).
- **G-2 is independent** (D-396; D-400 (1)).

### 4.2 Four distinct capabilities (not to be conflated)
| | Capability | Who provides it |
|---|---|---|
| **(A)** | verify that one supplied attestation matches the package being executed | C-2's match, plus S-5's recomputation (D-398). **This is integrity** |
| **(B)** | detect conflicting attestations of the same package id | needs visibility of **every** attestation of P in O |
| **(C)** | refuse execution when such a conflict exists | needs (B). **This is D-397's second bullet** |
| **(D)** | never select silently | an explicit citation: the operator chooses, the software never does |

**S-5's recomputation proves only (A).** Reading D-397's second bullet as (A) would make it redundant with D-398 TD-1. So (A) alone does not meet D-397; **(B) and (C) are needed before S-5 can execute.**

### 4.3 What the authority answer means (PROPOSED)
> *"As known now in organisation O, part (r, p) is a recorded attestation by organ X of (P, fP, V, fV); its competence is worked out or asserted (D-300); it is in effect on day d; so recording memberships for the Importable rows of exactly (P, V) on day d rests on that part."*

**It does not establish:**
- that no conflicting attestation exists (capability (B); PD-1);
- that the rows or fingerprints are correct (S-5);
- who may run an import (S-5).

### 4.4 "Published lookup" is a published-language query (finding, from P-10)
- **No publication status exists.**
- **Callers:** in-process application code only; no endpoint.

## 5. Proposed contract (PROPOSED; options marked PD)

### 5.1 Request signatures
- `RegisterAttestationLookup::find(TenantId $organisation, string $resolutionRef, string $partRef): RegisterAttestationAnswer`
- `AttestedMembershipAuthorityCheck::check(TenantId $organisation, string $resolutionRef, string $partRef, string $package, string $packageFingerprint, string $snapshot, string $snapshotFingerprint, int $day): AuthorityAnswer`

**`$day`:** an *organisation-local day ordinal (D-294), the evaluated-for day d*, in the same ordinal space as the stored decision day and `effectiveOn`.

**What S-2a-2 does with it:** it only **compares** ordinals (d against the decision day and `effectiveOn`) and **echoes** d. Both are independent of the ordinal's origin.

**What it never does:** convert a civil date (D-356: no informal conversion).
- That conversion is P3's (PL-13). It needs PQ-2 to be **recorded** (approved, unrecorded; see P-17 for the decision record). **This contract states no origin** (R4-9).
- **That is S-4's prerequisite, not S-2a-2's.**

**The one origin-dependent assumption here:** d is non-negative (I-12), and that follows `Day`'s existing invariant. If PQ-2 were recorded otherwise (allowing negative ordinals), the plan stops (§15).

**A malformed request is a contract violation, not an answer (fixes F-D):**
- an empty or whitespace id, or a negative `$day`, throws `\InvalidArgumentException` before any read, as the existing value objects do;
- **"not found" is reserved for well-formed citations** that do not resolve.

**Must the caller pass recomputed fingerprints? (F-H, a consumer obligation):** S-4 and S-5 must pass the fP and fV they **recomputed** from the package they hold (D-398). **Passing values copied from C-1 makes the match a tautology.** C-2 cannot detect that; it is recorded as a downstream constraint (§6).

**Publication (D-408):** **S-2a-2 makes no baseline change.** The first context to import these types (S-4 or S-5) lists, in its own slice:
- `RegisterAttestationLookup`;
- `AttestedMembershipAuthorityCheck`;
- `PublishedLanguage\RegisterAttestationAnswer` and its outcome enum;
- `PublishedLanguage\AuthorityAnswer`;
- `PublishedLanguage\AuthorityVerdict`;
- **`PublishedLanguage\AuthorityBasisKind`** (decided, D-404).

**No Governance Domain type is ever listed.** Deferral weakens nothing: A-3 fails at the first unlisted import (P-16).

### 5.2 C-1, the lookup (descriptive; **not authority**)
| Outcome | When | Content |
|---|---|---|
| **Found** | boundary closed; (r, p) resolves in O to an attest part that reads as a `RegisterAttestation` | `closedThrough`, r, p, the six fields, `organRef`, `sittingRef` (**`SittingRef::ref` only**), `decisionDay`, `effectiveDay` (ordinals), `competenceKind`, `ruleRef`, `policyVersion`, `ruleDocumentFingerprint` (asserted only, else null) |
| **NotFound** `no-such-attestation` | boundary closed; r is not in O, p is not in r, or p is another part type | `closedThrough`, the reason |
| **Unknown** `boundary-not-closed` | the boundary is not closed | `closedThrough`, the reason |
| **Unknown** `basis-not-established` | an attest part whose content does not read as a `RegisterAttestation`. **Reachable:** parts recorded before D-401 (P-7) | `closedThrough`, the reason |

- **`Found` is not authority (PAF-7).** The published docblock says so. Authority comes only from C-2: a `Found` part may carry a gap or a contradiction.
- **Never returned:**
  - the recorder; the recording authority; the procedure evidence;
  - the sitting's date and its `evidenceRef` (the minutes);
  - other parts; personal data.
- **Decoder failures** (`InconsistentStoredRecord`, `ValueError`) mean the stored record itself is corrupt. **They surface as exceptions in both queries, as in every Governance read (F-I).** Only malformed attestation **content** gives `basis-not-established`.

### 5.3 C-2, the authority answer
**Steps:**
1. **Boundary:** not closed → `Unknown` `boundary-not-closed`.
2. **The shared internal reading step** (the same as C-1; PAF-7):
   - not found (any cause) → `NotAuthorised` `no-such-attestation`;
   - malformed → `Unknown` `basis-not-established`.

   **Why NotAuthorised and not Unknown:** unlike the editor check, which follows a basis reference *stored in Governance's own term*, this citation is **supplied by the caller**. With a closed boundary, Governance's knowledge is complete (G-Q1 (d)), so "no such part" is a sound negative.
3. **Match:** `RegisterAttestation::attests(P, fP, V, fV)` (exact equality). Any difference → `NotAuthorised` `attestation-does-not-match`. **No computation; no reference-date comparison** (D-398).
4. **Temporal rules (D-406):**
   - **rule (3):** d before `effectiveOn` → `NotAuthorised` `part-not-yet-in-effect`;
   - **rule (4):** d before the decision day → `NotAuthorised` `before-decision`;
   - **rule (5):** no upper bound: any later d, however far ahead, passes this step;
   - **rule (7):** the reference date is never compared.
5. **Competence (D-300; D-405):**
   - worked out or asserted → `Authorised`;
   - contradiction → `NotAuthorised` `competence-not-established`;
   - declared gap → `Unknown` `competence-undetermined`.
6. **`Authorised`** carries the §5.4 fields.

**There is no conflict step (D-403).**
- C-2 evaluates **only the cited part**. It neither discovers a package's other attestations nor detects conflicts.
- **An `Authorised` answer means only that the cited part authorises recording for (P, fP, V, fV) on day d under this contract.** It never means that no conflicting attestation exists.
- **Package-level conflict detection is a separate Governance prerequisite of S-5** (D-403). **S-5 cannot be authorised for execution before it exists.**

**Repeated questions (D-406 (8)):** Governance keeps no lifecycle state, so the same qualifying question is `Authorised` each time it is asked. **Duplicates are prevented by the consumer's add-only rules.**

**What the C-2 docblock states (D-406 (6), (9); R4-4):**
- the consuming context must impose its own upper bound on d (for Membership: D-205 (1));
- **Governance does not enforce, and does not claim to enforce, any downstream temporal rule.**

**C-2's own closed reason set** (R4-10): this set belongs to **`AttestedMembershipAuthorityCheck` only**.
- **The shared `AuthorityAnswer` type carries other questions' reasons too.** The editor check (`FunctionalOfficeAuthorityCheck`, verified rev 6) returns:
  - `no-valid-term` (`:59`);
  - `basis-not-established` (`:94`, `:98`, `:103`, `:114`);
  - `part-does-not-designate-an-editor` (`:106`);
  - **`part-not-yet-in-effect` (`:109`)**;
  - `part-designates-another-appointment` (`:117`);
  - `competence-not-established` (`:121`);
  - `boundary-not-closed` (the boundary state, via `asKnownNow`, `:53`).
- **`history-not-kept`** is listed in the `AuthorityAnswer` docblock (`:13-14`) and exists in `KnowledgeState` (`:18`). **It cannot be reached through the editor check**, which asks only `asKnownNow`; it comes only from `asKnownAt` (P-3).
- **A reason string means something only within the question that produced it.** The editor check and C-2 share the strings `part-not-yet-in-effect`, `basis-not-established`, `boundary-not-closed` and `competence-not-established`. **Shared strings do not imply shared semantics or one universal reason set.**
- **The editor set is not changed or re-documented by S-2a-2.**
- C-2's set is documented in the C-2 docblock, not as one universal set on the shared type.

| Reason | Verdict | Transient? |
|---|---|---|
| `boundary-not-closed` | Unknown | **yes:** a retry may succeed |
| `basis-not-established` | Unknown | no (the stored content) |
| `competence-undetermined` | Unknown | **no:** a recorded gap; only a new resolution helps |
| `no-such-attestation` | NotAuthorised | no |
| `attestation-does-not-match` | NotAuthorised | no |
| `part-not-yet-in-effect` | NotAuthorised | no for this d; a later d may succeed |
| `before-decision` | NotAuthorised | no for this d (D-406 (4)); a d on or after the decision day may succeed |
| `competence-not-established` | NotAuthorised | no |

**S-4 must carry the reason into `AuthorityBasis.reason` unchanged** (§6).

### 5.4 The authorised answer's fields (revised for PAF-2 and F-B, F-E, F-F)
| Property | Value | How Membership uses it (S-4, pull adapter) |
|---|---|---|
| `basisKind` (**new; non-null on every `Authorised` answer; null on `Unknown` and `NotAuthorised`, where no basis is established; DECIDED PD-2 I-b**) | a published enum `PublishedLanguage\AuthorityBasisKind`:<br>• `tenure`: a term whose basis is a resolution part;<br>• `registrar-record`: a term recorded from evidence (D-148);<br>• `organ-part`: an organ's resolution part directly (D-355).<br>**Every factory receives it explicitly; nothing is inferred from nulls or from `competenceKind`** | makes the shape explicit |
| `organRef` (new) | the deciding organ | `actor`; `capacity = 'organ:' . organRef` (built by S-4) |
| `ruleRef`, `policyVersion` (new) | `evaluation->ruleRef()`, `policyVersion()` | `ruleRef`, `policyVersion` |
| `ruleDocumentFingerprint` (new; **renamed**) | `RuleCitation::$fingerprint` (the rules document's), **asserted only; null for worked out** | an `evidence[]` entry when non-null. **For worked out, S-4 omits it** (`AuthorityBasis` rejects empty entries). The push contract's always-present fingerprint is a pre-existing D-257 mismatch (F-L), not repeated here |
| `sittingRef` (new) | `SittingRef::ref` | an `evidence[]` entry |
| **`day`** (new; **the echo of d**) | the evaluated-for day the answer authorises | **`evaluatedFor`** (pull precedent P-13: `evaluatedFor` = `at` = d). S-4 converts it through PL-13 |
| `decisionDay` (new) | the resolution's decision date: the competence evaluation date (D-12) | **evidence**, not `evaluatedFor` |
| `effectiveDay` (new) | the part's `effectiveOn` | explanation (D-202 (5)) |
| existing `competenceKind` | worked out or asserted | `competenceKind`; `competenceVerified` = worked out (P-12) |
| existing `resolutionRef`, `partRef` | r, p | `decisionRef` = p (with r) |
| existing `citation` | `ruleRef (policyVersion)`, **documented as derived** | — |
| existing `closedThrough` | the boundary read | **evidence entry (τ)** |
| existing `tenureRef`, `positionRef` | null | **never reused for the organ** |

**Interpretation of D-404, confirmed by the Principal (2026-11-27; R4-2):**
- **`basisKind` is non-null on every `Authorised` answer, and null on `Unknown` and `NotAuthorised` answers.**
- It is never inferred from empty fields or from other values, and **there is no default basis kind**.
- This is the interpretation of the published `AuthorityAnswer` for this plan. D-404 is not modified.
- No other existing field is discarded or changed by it.

**The three values** (R4-11; existing domain terminology):
- **`tenure`:** the actor holds a term (tenure) in an office, **and that term's stored basis is a resolution part** (domain `BasisKind::ResolutionPart`). Today: `FunctionalOfficeAuthorityCheck.php:124`.
- **`registrar-record`:** the actor holds a term **whose stored basis is a registrar record from evidence** (domain `BasisKind::RegistrarRecord`, D-148).
  - **This answer also carries a `tenureRef`.** "Tenure" therefore means only the resolution-part kind; the two kinds differ by the basis of the term.
  - It is **not** the register attestation (G-4), and it is never renamed "registrar attestation".
  - Today: `:91`.
- **`organ-part`:** **no term at all.** The authority is an organ's resolution part directly (D-355): for S-2a-2, the cited attest part. `tenureRef` and `positionRef` are null.

**Rule-effect terms** (`BasisKind::RuleEffect`) answer `Unknown` today, so they have no kind.

**`basisKind` compatibility (rev 5, a documented adjustment under PD-2; structural safeguard R4-3, Approach A):**
- **The change:** `AuthorityAnswer::authorised(...)` gains a required `AuthorityBasisKind $basisKind` argument.
- **The safeguard:** `authorised()` **refuses `AuthorityBasisKind::OrganPart` with `\InvalidArgumentException`**. An `organ-part` answer can be built **only** by `authorisedByPart(...)`, which sets that kind itself. So a tenure-shaped answer can never be labelled `organ-part`.
- **Its two existing callers** (P-17a) pass the kind **explicitly**: `:91` passes `RegistrarRecord`; `:124` passes `Tenure`.
- **Why Approach A, not B** (two new factories `authorisedByTenure` / `authorisedByRegistrarRecord`): A keeps the existing factory name and its call sites and adds one guard. B would rename the factory at both call sites for the same guarantee, which is more disruption and no new abstraction gained.
- **Why required, not defaulted:** a default would be an inference, which PD-2 forbids.
- **Unchanged:** every existing **assertion** and value, including `competenceKind` = `recorded-from-evidence` on the registrar path. **`basisKind` assertions are added** to those tests (plan step 18). No consumer outside Governance is affected.
- **Overloading remains:** that value still overloads `competenceKind`, but the shape is no longer inferred from it.
- **Not done here:** removing that overload would change a published value. It is an observation for a future slice, not done here.
- **Effect on the S3-1d-2 code:** the only change is those two call sites (plus the guard inside `AuthorityAnswer`).

**Day ordinals in docblocks (R4-9):**
- `day`, `decisionDay` and `effectiveDay` are documented **only** as "Governance `Day` ordinal (D-294); conversion from a calendar date only via PL-13 (D-356)".
- **No docblock or published text states an origin** (such as a starting date) until PQ-2 is recorded.
- **Naming note:** PD-2 named the second kind "registrar attestation". This document uses `registrar-record`, the existing domain value (`BasisKind::RegistrarRecord`, D-148), so that it is not confused with the *register* attestation (G-4). **The meaning is as decided.**

**`checkedAt` (fixes F-E):** Rev 2 wrongly said "as in P-12". P-12 (push) uses Governance's `evaluatedAt`; P-13 (pull) uses the consumer's clock. **S-4 is a pull adapter, so `checkedAt` = the consumer's clock at the call (P-13), with `closedThrough` carried as evidence of what Governance knew.** No Governance instant is needed, because `closedThrough` already states τ.

**Not echoed:** the matched (P, fP, V, fV). They are derivable from the immutable (r, p) (D-397), and the consumer holds them.

### 5.5 Isolation, read-only and transactions
- **Organisation scope:**
  - a request naming a non-routed organisation raises `NotTheRoutedOrganisation`;
  - another organisation's (r, p) asked by B, routed to its own database, gives `no-such-attestation`;
  - the SQL `organisation_id` filter is a second guard.
- **Read-only (PAF-5):**
  - the only write is the existing boundary close (P-15): the head row, inserted if absent, then updated;
  - no fact, decision-log entry or outbox row;
  - both classes depend only on `KnowledgeBoundaryQuery` and `ResolutionRepository`.
- **Transactions (contract):** both questions **throw inside an open transaction** (P-15). **S-4 and S-5 must ask outside their own transactions**, as `DecideAndAppend` already does (P-11).
- **Throughput (F-K, observation):** one C-2 call per row means one boundary write per row. Under concurrent recording, NOWAIT gives `Unknown`, so rows wait. **That is S-4 / S-5's concern.**

## 6. Ownership, dependency direction and downstream constraints
```
Organisation S-5 ──(published C-1)──▶ Governance
Organisation S-5 ──(by-package read: NOT S-2a-2; a separate Governance slice, a prerequisite of S-5, D-403)──▶ Governance
Membership S-4 pull adapter ──(published C-2)──▶ Governance
Governance ──▶ its own ports only
```
- **Domain:** `RegisterAttestation::attests` (pure).
- **Application:**
  - two final readonly classes and one internal reading step;
  - `PublishedLanguage\RegisterAttestationAnswer`;
  - `AuthorityAnswer` additions (PD-2).
- **Infrastructure:** none new (D-403: no by-package repository method in S-2a-2).
- **No new binding.**

**Handed on to S-4 (not built):**
1. **Extend `AuthorityRequest`** for `record-attested-membership`: the citation (r, p) and P, fP, V, fV. **Relax the "only pushed acts name a part" invariant for this act.**
2. **Pass recomputed fP and fV**, never values copied from C-1 (F-H).
3. **Map:**
   - `evaluatedFor` = d (`day`); `checkedAt` = the consumer's clock;
   - evidence = [`sittingRef`, `ruleDocumentFingerprint` if present, `decisionDay`, `closedThrough`];
   - reason unchanged.
4. **Bound d from above** (D-406 (6)): d is not after the recording time (D-205 (1)). Governance imposes no upper bound.
5. **Ask outside any transaction.**
6. **Requires PL-13 P3 to be *delivered*** (R4-8): the calendar-date → Governance `Day` conversion (D-356). That is needed to turn Membership's `at` into d. **Recording PQ-2 alone is not enough:** S-4 needs the built conversion, which itself needs PQ-2 recorded.
7. **Carry the reason unchanged** (D-405), and list the Governance published types it imports (D-408; §5.1).

**Handed on to S-5 (not built):**
- recompute both fingerprints;
- refuse across conflicting attestations once the by-package capability exists (PD-1);
- decide who may run an import.

## 7. Failure and ambiguity cases (PROPOSED)
| # | Case | C-1 | C-2 |
|---|---|---|---|
| 1 | r unknown, or p not in r | NotFound `no-such-attestation` | NotAuthorised `no-such-attestation` |
| 2 | p is another part type | NotFound `no-such-attestation` | NotAuthorised `no-such-attestation` |
| 3 | malformed request (empty id, negative day) | `InvalidArgumentException` | `InvalidArgumentException` |
| 4 | attestation content malformed (for example, recorded before D-401) | Unknown `basis-not-established` | Unknown `basis-not-established` |
| 5 | the stored record itself is corrupt (decoder) | exception | exception |
| 6 | a supplied value differs | — | NotAuthorised `attestation-does-not-match` |
| 7 | B, routed to its own database, asks for A's (r, p) | NotFound `no-such-attestation` | NotAuthorised `no-such-attestation` |
| 8 | a non-routed organisation is named | exception `NotTheRoutedOrganisation` | exception |
| 9 | the boundary is not closed | Unknown `boundary-not-closed` | Unknown `boundary-not-closed` |
| 10 | inside an open transaction | `LogicException` | `LogicException` |
| 11 | two attestations of P, same fingerprints | the cited one | Authorised (cited part only; **no conflict check**, D-403) |
| 12 | **two attestations of P, different fingerprints** | the cited one only | Authorised if the cited part qualifies. **The conflict is not detected in S-2a-2** (D-403); **detecting it is the by-package prerequisite of S-5** |
| 13 | a conflict recorded after the boundary closed | not seen | not seen (S-2a-2 detects no conflicts at all, D-403). **A race that exists regardless of conflict detection:** even the future by-package slice reads as known at its own moment, so S-5 should re-ask at execution |
| 14 | declared gap | Found (kind shown) | Unknown `competence-undetermined` |
| 15 | contradiction | Found | NotAuthorised `competence-not-established` |
| 16 | d before `effectiveOn` | Found | NotAuthorised `part-not-yet-in-effect` |
| 17 | d before the decision day (retroactive `effectiveOn`) | Found | NotAuthorised `before-decision` (D-406 (4)) |
| 18 | d in the future, however far | Found | **Authorised** if the part otherwise qualifies: no Governance upper bound (D-406 (5)). **The consumer bounds it** (D-406 (6); for S-4, D-205 (1)). Tested (plan step 12) |
| 19 | the reference date is later or earlier than d | Found | not compared (TD-2) |
| 20 | the same question asked again, on the same or a later day | — | **Authorised again** (D-406 (8), D-399; no lifecycle state). Duplicate prevention is the consumer's add-only rule (TC-3). Tested (plan step 12) |
| 21 | the database is unavailable | exception | exception |

## 8. Out of scope
- **Later slices:** S-2b, S-3, S-4, S-5, G-2.
- **The by-package read and any conflict detection** (D-403): a separate Governance slice, a prerequisite of S-5.
- **Not built:** withdrawal or supersession; an HTTP API; a binding; a baseline change.
- **Separate defects and follow-ups:** PBDIGIT-413; the S-1 follow-ups.
- **Unrelated work:** newsletter, forum, Geography.

## 9. Principal decisions

### 9.1 DECIDED (Principal, 2026-11-27; **recorded as D-403 … D-408**, register §11.213: PD-1 = D-403 … PD-6 = D-408)

**The Principal confirmed this interpretation of D-404 for this plan on 2026-11-27 (R4-2).** "Explicit, non-empty `basisKind`" means:
- **non-null on every `Authorised` answer**, and null on `Unknown` and `NotAuthorised`;
- never inferred, and **no default**.

D-404 itself is unchanged (§5.4).
| PD | Decision | What it fixes in the contract |
|---|---|---|
| **PD-1** | **A′.** S-2a-2 stays citation-specific. **D-397 and TC-9 stand unchanged.** A Governance by-package conflict-detection read is a **separate prerequisite before S-5**. C-2 does not discover packages or detect conflicts | **The consequence, recorded:** a citation-specific C-2 **cannot establish the absence of competing attestations** for the same package. An `Authorised` answer means "this cited part authorises", **never "no conflict exists"**. S-5 must not execute until the by-package capability exists (§6) |
| **PD-2** | **I-b.** Extend `AuthorityAnswer` with an explicit, non-empty `basisKind` (`tenure` / `registrar-record` / `organ-part`); no parallel type; no overloading of `positionRef`, `tenureRef` or other fields | §5.4, including the compatibility adjustment (two call sites pass the kind explicitly) |
| **PD-3** | **A.** A declared gap → `Unknown` / `competence-undetermined`; never Authorised; not converted to NotAuthorised | §5.3 reason table:<br>• **permanent** for that part: a recorded gap; only a new resolution changes it;<br>• **transient**: `boundary-not-closed`.<br>S-4 must carry the reason unchanged (§6); fail-closed for every act needing authority |
| **PD-4** | **Temporal rules 1–9:**<br>(1) d is the evaluation day (`evaluatedFor`);<br>(2) the answer echoes d;<br>(3) d ≥ the effective day;<br>(4) d ≥ the decision day;<br>(5) no upper bound in Governance;<br>(6) the consuming context imposes its own upper bound;<br>(7) no reference-date comparison;<br>(8) repeated answers are permitted;<br>(9) Governance never claims to have enforced downstream temporal rules | §5.3 steps 4 (`part-not-yet-in-effect`, `before-decision`); §5.4 `day`; §6 (S-4 bounds d, D-205 (1)). **PQ-2 verified (P-17):** it does not block S-2a-2, which only compares and echoes ordinals; it blocks S-4's conversion |
| **PD-5** | **A.** Sitting reference only; no sitting date, minutes or procedure evidence, personal data or unrelated information | §5.2 "never returned"; plan I-9 tests (names and values) |
| **PD-6** | **B.** No Governance published-language baseline change in S-2a-2. **The listing is a future obligation of the first importing slice** (S-4 or S-5; the list is in §5.1) | §5.1; A-3 enforces it at the first import |

### 9.2 Options as presented to the Principal (rev 3; kept as the decision basis)
| PD | Business question | Architectural question | Options | Consequences | Recommendation | Uncertainty, references |
|---|---|---|---|---|---|---|
| **PD-1** | **Must the platform refuse to execute when the organ attested one package id with conflicting contents?** D-397 says a consumer refuses. Its basis says S-5 refuses "across attestations" | Where does a Governance read **by package** live, and when? | **A: narrow D-397.** Citation only, and conflicts across attestations are not detected. **Needs a recorded decision that narrows D-397.**<br>**A′:** S-2a-2 stays citation-only. **A Governance by-package read becomes a recorded prerequisite of S-5** (its own Governance slice, before S-5). TC-9 #1 is unchanged. D-397 is met in full before anything executes.<br>**B:** add the by-package read to S-2a-2 (a new `ResolutionRepository` method over `parts` jsonb; no migration needed; an index optional) | **A:** the smallest; **an organ's ambiguous will could be executed on an operator's choice, which D-397 forbids.**<br>**A′:** small now; D-397 intact; one more Governance slice; S-5 blocked until it exists.<br>**B:** D-397 enabled now; a larger S-2a-2 (one port method, its PostgreSQL tests, a published list answer) | **A′:** it keeps S-2a-2 small without narrowing a recorded decision. **A is not recommended.** | **Sub-question:** should C-2 itself refuse on a conflict (Governance enforces), or only S-5 (consumer)? Under A′ this is answered when the by-package slice is planned. References: D-397, U-1 brief §B/§C, TC-9 #1, D-396, D-357 |
| **PD-2** | How is "authorised by an organ's resolution part" published? | Extend one type, or two types? | **(i-a)** extend `AuthorityAnswer` with the new nullable fields of §5.4 and `authorisedByPart`.<br>**(i-b)** as (i-a), **plus a non-null `basisKind`** (`tenure` / `registrar-record` / `organ-part`), each factory fixing which fields are set.<br>**(ii)** a separate `PartAuthorityAnswer` with the same fields | **(i-a):** one type whose shape is signalled only by nulls, with `competenceKind` already overloaded (P-2).<br>**(i-b):** one authority language with an explicit shape; reusable by S3-1e (D-355).<br>**(ii):** clean, but a second authority language (ES-005.4) | **(i-b)** | References: D-355, D-202, ES-005.4 |
| **PD-3** | A recorded declared-gap competence: "undetermined" or "no"? | Which verdict? | **(a)** `Unknown` `competence-undetermined`, contradiction `NotAuthorised`, with the reason set published and marked transient or permanent (§5.3), and S-4 passing the reason unchanged.<br>**(b)** both `NotAuthorised` | **(a):** follows D-181 and D-202 (2); matches Membership's `Undetermined` and the `AuthorityVerdict` docblock; the difference from "not yet known" survives in the reason. Diverges from the editor check.<br>**(b):** consistent with the editor check; records a "No" where D-181 says undetermined | **(a)**; the editor-check divergence stays an observation | References: D-181, D-202 (2), D-300 |
| **PD-4** | **On which day is the authority asked, and what limits it?** | The temporal rule of C-2 | Confirm or choose:<br>**(1) Meaning:** d is the day the attested membership is recorded (Membership's `at`, D-12); it maps to `evaluatedFor` and is echoed as `day`.<br>**(2)** d ≥ `effectiveOn` (inclusive): an extension of D-360 (3) to G-4.<br>**(3) Lower bound by the decision day:**<br>&nbsp;&nbsp;(a) not required;<br>&nbsp;&nbsp;(b) **d ≥ the decision day as well** (`before-decision`), so a retroactive part cannot authorise recording "on" a day before the organ decided.<br>**(4) Upper bound:** Governance cannot bound d (no "today"), so **S-4 must** (D-205 (1)) until PL-13 P3.<br>**(5)** No reference-date comparison (TD-2).<br>**(6)** Authorised on any later day; re-execution is limited by Membership's add-only rule, not Governance (TC-7's "used once" is a candidate's wording, not a decision) | Without (1), the stored answer is ambiguous about what it authorised. Without (3)(b), a retroactive part authorises before the decision existed | confirm (1), (2), **(3)(b)**, (4), (5), (6) | the ordinal's origin (PQ-2) is unrecorded. References: D-12, D-205, D-360 (3), D-398, D-399 |
| **PD-5** | What does the lookup expose? | Information exposure | **(a)** §5.2: the six fields, the organ, `SittingRef::ref` only, the days, the competence and the rule.<br>**(b)** add the minutes or procedure evidence.<br>**(c)** omit the days | **(a):** explainable, with no document names.<br>**(b):** document references leave Governance.<br>**(c):** less explainable | **(a)** | civil-date rendering (PL-13) |
| **PD-6** | When are the Governance types listed in the published-language baseline? | Timing of the A-3 baseline | **(a)** now, with a test.<br>**(b)** when first imported | **(b)** is safe: A-3 fails at the first unlisted import | **(b)** | — |

*(Rev 1's PD-7 was withdrawn in rev 2: decided by D-396 and D-400 (1).)*

## 10. Limitations
- **No runtime path:** no "today" (PL-13 P3) and no binding. Tests use ordinals.
- **PQ-2 is approved but unrecorded** (P-17). It does not affect S-2a-2's comparisons.
- **PQ-2 must be recorded before P3.**
- **S-4 requires PL-13 P3 to be *delivered*** (the calendar-date → Governance `Day` conversion, D-356). **Recording PQ-2 alone does not satisfy that dependency** (§6 item 6).
- **Corrections:** once persisted, the rule ref and sitting may change "as known now". Stored answers remain as historic evidence (D-357). **The attestation fields themselves are not correctable** (`Resolution::correct` covers the sitting and citation only).
- **No tests run;** the author is not independent.

## 11. Final recommendation (rev 6)
**Verdict: READY FOR PRINCIPAL PLAN ACCEPTANCE.** This is a readiness verdict. **It is neither plan acceptance nor implementation authorisation.**
- **The rev 5 verification:** it found READY WITH NON-BLOCKING FINDINGS. Rev 6 corrects V5-1 … V5-6 (§17).
- **What rev 5 said** (kept below).
- **The delta review:** R4-1 … R4-7 are fixed, and R4-8 … R4-11 are documented (§15).
- **R4-2:** the interpretation is confirmed by the Principal and recorded (§9.1, §5.4).
- **No blocker remains in this slice.**

**Outside the slice; not blockers of S-2a-2:**
- **(a)** PQ-2 must be recorded, and PL-13 P3 delivered, before S-4;
- **(b)** the by-package Governance slice is needed before S-5 (D-403);
- **(c)** `competenceKind` still carries `recorded-from-evidence` on the registrar path: an observation; `basisKind` makes the shape explicit.

**Recommended next gate (the Principal's):** an independent verification of rev 5, then plan acceptance, then a separate implementation go.

## 11-r4. Rev 4 recommendation (historical)
- **Verdict then:** READY WITH NON-BLOCKING FINDINGS.
- **Its findings:** the register recording (since done); PQ-2; the `competenceKind` observation; an optional delta review (since done, `fb3b83388`).

## 11a. Rev 3 recommendation (historical)
- **Rev 3 addressed every point of the architecture challenge.**
- **PD-1 stated plainly:** what D-397 and its basis require, and that option A would narrow a recorded decision.
- **The alternative, A′:** it meets D-397 without enlarging S-2a-2.

## 12. Revision history of findings
- **Rev 2:** F-1 … F-16 of the first review.
- **Rev 3:** the architecture challenge (below).

## 13. Rev 3: where each challenge item is addressed
| Item | Where | Action |
|---|---|---|
| PAF-1, F-A | §2 (D-397 text, U-1 brief, TC-9), §4.2, §7 rows 12–13, PD-1 | the four capabilities separated; options A / A′ / B; TC-9 #1 left unchanged; the sub-question kept |
| PAF-2, F-B | §5.4, PD-2, PD-4 (1) | `day` echoed; `evaluatedFor` = d; `decisionDay` as evidence; the `basisKind` option (i-b) |
| PAF-3 | §5.3 reason table, PD-3 | the closed reason set, marked transient or permanent; S-4 passes the reason unchanged |
| PAF-4, F-C | §5.3 step 4, §7 rows 16–20, PD-4 | the decision-day lower bound (option (3)(b)); the upper bound handed to S-4 (D-205 (1)) |
| PAF-5 | §5.5, plan steps 15–16 | constructor-dependency test; full `counts()` comparison; open-transaction contract |
| PAF-6 | §5.1 | `$day` named and documented; the publication list; deferral reasoned |
| PAF-7 | §5.2, §5.3 step 2 | "Found is not authority"; one internal reading step; consistency test |
| F-D | §5.1, §7 row 3 | `InvalidArgumentException` for a malformed request |
| F-E | §5.4 | `checkedAt` corrected: the consumer's clock (pull), `closedThrough` as evidence |
| F-F | §5.4 | renamed `ruleDocumentFingerprint`; worked-out omission stated |
| F-G | P-3 | line references corrected |
| F-H | §5.1, §6 | the recomputed-values obligation handed to S-4 and S-5 |
| F-I | §5.2, §7 row 5 | the decoder-exception and content-Unknown split stated |
| F-J | P-7, §5.2 | `basis-not-established` shown to be reachable |
| F-K | §5.5 | a throughput observation for S-4 / S-5 |
| F-L | §5.4 | the pre-existing D-257 mismatch noted, not repeated |
| §H tests | plan §8, §9 | asserted PostgreSQL round trip, consistency, C-2 privacy guard, before-decision, negative day, constructor dependencies, `counts()` |
| STOP addition | plan §15 | stop if PQ-2 or PL-13 is recorded with different day semantics |

## 14. Rev 4 self-challenge (historical; **superseded by §16**)
**Two of its claims were shown wrong** by the delta review (R4-6):
- **"Every PD is reflected consistently":** stale PD-1 B and PD-4 (b) text remained (R4-1), and the "non-null" interpretation was not disclosed (R4-2);
- **"Only the two S-2a-2 documents changed":** commit `46d9b21cd` also changed the register (D-403 … D-408), legitimately.

They are kept as written, for the record.

| Check | Result |
|---|---|
| **Every PD is reflected consistently** | **Yes:** §9.1 ↔ §5.1 … §5.4, §6, §7, and plan §1, §4, §6, §8, §11 |
| **No decision silently expanded** | **Yes.** PD-2's "registrar attestation" is named `registrar-record` (the existing domain value), with the meaning unchanged and the naming stated openly |
| **No existing decision weakened** | **Yes.** D-397 and TC-9 are unchanged. The S-5 prerequisite is stated. `Authorised` is documented as "not a no-conflict statement" |
| **The temporal rules are consistent** | **Yes.** d ≥ max(decision day, `effectiveOn`) gives two distinct reasons. No upper bound in Governance. No reference-date comparison. Repeats are allowed |
| **The day ordinal is unambiguous** | **Yes for S-2a-2:** it only compares and echoes. **PQ-2 is open for S-4** and recorded as a prerequisite |
| **No unsupported basis kind** | **Yes.** The three kinds map to existing realities: a term with a resolution-part basis (`:124`), a term recorded from evidence (`:91`), and an organ part (D-355). `rule-effect` terms answer Unknown today and get no kind |
| **Unknown and NotAuthorised are consistent** | **Yes.** Unknown means the boundary is not closed, the content is unreadable, or a gap is recorded. NotAuthorised means a definite negative. The closed set is in §5.3 |
| **No package-level conflict detection** | **Yes.** No port, query or by-package test is in the plan |
| **No Membership dependency in Governance** | **Yes.** The mapping is S-4's; Governance imports nothing from Membership |
| **No hidden persistence mutation** | **Yes.** Only the existing boundary close writes (P-15); proved by plan steps 2 and 22 |
| **No production implementation; unrelated work untouched** | **Yes.** Only the two S-2a-2 documents changed |
| **A finding of this check** | **One:** adding a *required* argument to `authorised()` changes a published factory's signature. **It is acceptable:** there is no consumer outside Governance (P-17a); it is necessary under PD-2 (no inference); its two call sites are named. **The plan's STOP condition covers any other caller found at implementation** |

## 15. Rev 5: where each delta-review finding is addressed
| Finding | Disposition | Where (discovery / plan) |
|---|---|---|
| R4-1 | **Fixed.**<br>• Stale PD-1 B / "under B" / "PD-4 (b), proposed" text is removed from the live contract: the conflict step in C-2 is deleted, and a "no conflict step (D-403)" paragraph is added.<br>• §7 rows 11–12 reworded ("cited part only; no conflict check").<br>• §6 and §8 reduced to D-403.<br>• **§9.2 and §13 keep the rev 3 option text as historical decision basis** | §5.3, §6, §7, §8; plan §2, §5 |
| R4-2 | **Confirmed by the Principal and recorded:** non-null on every Authorised answer; null on Unknown and NotAuthorised; no inference; no default | §9.1, §5.4; plan §1, §4 |
| R4-3 | **Fixed (Approach A):** `authorised()` refuses `OrganPart` (`\InvalidArgumentException`); an `organ-part` answer comes only from `authorisedByPart()`; a refusal test is added | §5.4; plan §4, §6 (I-14), §8 step 18 |
| R4-4 | **Fixed:**<br>• rule 5: a far-future d stays Authorised;<br>• rule 8: an identical repeated question stays Authorised;<br>• rules 6 and 9: C-2 docblock obligations | §5.3, §7 rows 18, 20; plan §7, §8 step 12 |
| R4-5 | **Fixed:** the baseline is `fb3b83388`; next free D-409; rev 3 and rev 4 committed in `46d9b21cd`; the historical authoring heads labelled | header, §1 |
| R4-6 | **Fixed:** the rev 4 self-challenge is marked historical with its two errors stated; a new rev 5 self-challenge (§16) replaces it; §5.4 reworded ("existing assertions unchanged; `basisKind` assertions added") | §14, §16, §5.4 |
| R4-7 | **Fixed:** `PublishedLanguage\AuthorityBasisKind` is listed unconditionally | §5.1 |
| R4-8 | **Documented:** S-4 requires PL-13 P3 to be **delivered**, not only PQ-2 recorded | §6 item 6; plan §11, §17 |
| R4-9 | **Documented:** the ordinal docblocks state no origin; "Governance `Day` ordinal (D-294); conversion only via PL-13 (D-356)" | §5.4; plan §4 |
| R4-10 | **Documented:** C-2's closed reason set is C-2's own; the shared type's editor reasons are not changed | §5.3; plan §7 |
| R4-11 | **Documented:** the precise meaning of `tenure`, `registrar-record` and `organ-part`, including that a `registrar-record` answer also carries a `tenureRef` | §5.4 |

## 16. Rev 5 self-challenge (the author's own check; **not an independent review; no tests run**)
| Check | Result |
|---|---|
| **No stale conflict-detection conditional in the live contract** | **Yes.** A search for "PD-1 B", "under B", "unless PD-1", "PD-4 (b)" and "(no conflict)" finds hits only in §9.2 (options as presented), §13 (the rev 3 map) and §14 (the historical self-challenge), all labelled historical |
| **D-403 … D-408 are faithful and unmodified** | **Yes.** The register is not edited in rev 5. The R4-2 interpretation is recorded in the documents, not in D-404 |
| **R4-3 safeguard and test** | **Yes:** plan §4, I-14, step 18 |
| **PD-4 rules 1–9** | **Yes.** Rules 1 and 2 (d is the evaluation day; echoed) in step 15. Rules 3 and 4 (effective-day and decision-day lower bounds) in step 12. Rules 5 and 8 (no upper bound; repeats) in step 12, **added**. Rule 7 (no reference-date comparison) in step 13. Rules 6 and 9 as C-2 docblock obligations (plan §7) |
| **S-4 depends on the delivery of P3** | **Yes:** §6 item 6; plan §11, §17 |
| **No day origin stated as a contract** | **Yes.** Only P-17 cites PQ-2's *approved, unrecorded* option as a fact about the decision record. The contract and docblocks state no origin |
| **C-2's reason set is question-specific** | **Yes:** §5.3 |
| **The basis-kind terms** | **Yes:** §5.4 |
| **Scope of rev 5's changes** | **Only the two S-2a-2 documents** (this report and the plan). **The register is not changed in rev 5.** Rev 3 and rev 4 (in `46d9b21cd`) also changed the register |
| **No implementation; no tests run; unrelated work untouched** | **Yes.** No code or test file changed. The assertion-level claims about existing tests rest on the delta review's reading and its one read-only unit run (19 tests OK), not on a run by this author |

**Traceability:** D-12, D-148, D-167, D-181, D-202, D-205, D-216, D-300, D-355, D-357, D-358, D-360, D-366, D-383 … D-392, D-396 … D-408 · U-1 brief · TC-3, TC-7, TC-9 · reviews `f3489aff3`, `60d6981f8`, `fb3b83388`, and the rev 5 verification (`2026-11-27-fwj-s2a-2-rev5-independent-verification.md`) · revisions `46d9b21cd` (rev 3 and rev 4), `89485d49a` (rev 5).

## 17. Rev 6: where each verification finding is addressed (author's check; not independent; no tests run)
| Finding | Disposition | Where |
|---|---|---|
| V5-1 | **Fixed in the plan:**<br>• the basis now names the discovery report rev 6 and the self-challenge §16 (with §17);<br>• the "optional delta review of rev 4" is marked done;<br>• the risk mitigation "record it in the register" is marked done (D-403);<br>• the traceability adds `fb3b83388`, `89485d49a` and D-403 … D-408 | plan §1, §16, traceability |
| V5-2 | **Fixed.** The editor-check reasons, verified in the source:<br>• the list now includes `part-not-yet-in-effect` (`:109`);<br>• `history-not-kept` is noted as present in the docblock but unreachable through `asKnownNow`;<br>• **reason strings are scoped to the question that produced them; a shared string implies no shared semantics** | §5.3 |
| V5-3 | **Fixed:** I-15 now says "Authorised again, with the same fields apart from `closedThrough`, which is read afresh" | plan I-15 |
| V5-4 | **Fixed:**<br>• the §6 diagram separates the by-package read as "NOT S-2a-2; a separate Governance slice, a prerequisite of S-5, D-403";<br>• §7 row 13 now says "a race that exists regardless of conflict detection".<br>**The historical §9.2, §13 and §14 are unchanged and labelled** | §6, §7 |
| V5-5 | **Fixed:** "S-4 requires PL-13 P3 *delivered*; recording PQ-2 alone does not satisfy it" | §10; plan §16 |
| V5-6 | **Fixed:**<br>• step 18 names its genuine RED: the `basisKind` assertions on the existing editor answers, and the `OrganPart` refusal;<br>• the `authorisedByPart` → `organ-part` assertion is marked as a re-check of step 15, already green | plan step 18 |

**Decisions:** D-403 … D-408 are unchanged; the register is not edited in rev 6.
