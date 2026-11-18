# Service-provider roles and PublicDigit Governance Engineer authority: strategic and tactical proposal (2026-11-18, revision 8)

| | |
|---|---|
| **Status** | **PROPOSAL, self-authored, awaiting independent review.** §1 lists accepted decisions (D-311, D-313 … D-326). §2 lists the Principal's answers: **B-1 … B-5, E-1 … E-6, O-1 … O-5, O-7, Owner continuity, R-D, Q-D324 and S-1 … S-5 are CONFIRMED decisions (D-316 … D-326)**; B-6 (initial Owner) is undecided; O-6 is deferred. |
| **Authorises nothing** | **No implementation, migration, permission change, production configuration change or deployment** is authorised by this document or by the answers in §2. **The initial Owner identity is undecided.** It is needed only to **run** the real bootstrap, not for design, test-identity tests or the review. |
| **Decision record wins** | D-311, D-313, D-314 and D-315 keep their recorded meaning; nothing here rewrites them. |
| **Revision 8** | records **Q-D324 → D-326**: a dispute about the Owner personally is resolved by the legally authorised representatives alone (jointly, with evidence), and the Owner is excluded. D-324's general rule is unchanged. The open list shrinks accordingly. |
| **Revision 7** | records **R-D → D-324** (a dispute is resolved by the Owner and the legal representatives jointly, with evidence) and **S-1 … S-5 → D-325** (the bootstrap security design as recommended). The open list (§5) then held B-6, O-6, a question on D-324 (decided in revision 8), and the independent review. |
| **Revision 6** | records **F-R**: O-1, O-2, continuity → **D-322**; O-3, O-4, O-5, O-7 → **D-323**; O-6 deferred. Corrects **V-10**, which still called an already decided question (D-317 E-2) undecided, and the O-1 row's outdated note. Removes F-R from the open list. |
| **Revision 5** | records the Principal's confirmations: **B-1 … B-5 → D-316, D-317**; **E-1 … E-4 → D-317 … D-319**; **D-318's consequence (option A)**: an open dispute makes the affected authority Undetermined; **E-5 → D-320**, **E-6 → D-321**. Adds the design-level impact list (§10) and the review package (§11). Re-applied on 2026-11-18 after an editing incident had emptied this file; restored from `18d2bcdc5` first. |
| **Revision 4** | records the Principal's B-1 … B-6 answers (§2). Verifies the proposed reuse of the D-288 signer against the code, and adds **purpose separation, replay protection and key traceability** (§4.2a). Corrects **B-5**: a known end of eligibility is `Refused`, not `Undetermined`, and Platform never changes Geography's roster. Corrects revision 3's claim that "nothing can be built until the Owner is named". |
| **Revision 3** | records the Principal's answers (§2); corrects two defects of revision 2 that the Principal DDD review found: **"exactly one Owner every day"** (now: at most one, vacancy allowed) and **"callers treat `Undetermined` as `Refused`"** (now: three distinct outcomes); separates evidence-based authority from the technical execution of the bootstrap. |

## 1. Accepted decisions

| Decision | Content |
|---|---|
| D-84, D-84a | The platform owner appoints Geography stewards and matter reviewers; four-eyes approval from the second steward onwards; a recorded conflict declaration. |
| D-311 | Owner, Administrator, PublicDigit Governance Engineer; hybrid authority. The role alone grants nothing; Administrator access is never governance authority; platform authority never becomes organisation authority; everything traceable. |
| D-313 | The Owner is D-84's platform owner, recorded in an append-only formal Platform record; no conflicting concurrent Owner records. |
| D-314 | Geography authority only through a D-84 steward appointment by the Owner; unscoped; no parallel publication authority. |
| D-315 | "PublicDigit Governance Engineer"; open-ended appointments with an optional end date; several per person; only the Owner appoints and ends them, by recorded acts. |
| D-316 | bootstrap by the Principal's signature (the Administrator only executes); "unable to act" only on evidenced resignation, death or legal removal; representatives with official evidence, acting jointly; the fallback only fills a vacancy |
| D-317 | an ended Governance Engineer appointment: the stewardship stays as history, steward acts are refused; matter reviewers must also be current Governance Engineers; approvals are judged at the time given |
| D-318 | a dispute is its own evidence-supported entry; **while open, the affected authority is Undetermined, cannot be exercised, and waits** (option A); earlier valid acts are not rewritten. The resolution procedure is open |
| D-319 | `PlatformOwnerAuthority` becomes three-valued; Undetermined waits |
| D-320 | a valid submission stays valid after the submitter loses eligibility; new acts need eligibility at the act |
| D-321 | an open Owner dispute suspends only Owner-only acts; existing valid appointments stay effective; no general immunity |
| D-322 | the Owner model: controlled one-time bootstrap with formal evidence (O-1); the current Owner's succession with the legal-representative fallback (O-2); at most one Owner, vacancy permitted, fail-closed (continuity) |
| D-324 | an Owner dispute is resolved by the Owner and the legal representatives jointly, with evidence |
| D-326 | exception to D-324: a dispute about the Owner personally is resolved by the legally authorised representatives alone (jointly, with evidence); the Owner is excluded |
| D-325 | bootstrap security: purpose strings (S-1), the representation rule as evidence (S-2), a fixed installation id (S-3), the clone limit accepted with a short `notAfter` (S-4), re-attestation after a key compromise (S-5) |
| D-323 | role rules: separate Administrator model (O-3); no charter narrowing while exceeding appointments remain (O-4); only current Governance Engineers become stewards (O-5); Owner self-appointment with a conflict declaration (O-7); O-6 deferred |

## 2. Principal answers (rows marked CONFIRMED are decisions D-316 … D-326)

*Rows marked CONFIRMED are decisions (D-316 … D-326). Not decided: B-6 (the initial Owner); O-6 is deferred.*

| Question | Answer | Meaning as recorded here |
|---|---|---|
| O-1 Initial Owner bootstrap | **A, CONFIRMED (D-322)** | **A controlled one-time bootstrap with formal evidence.** An Administrator **executes** it technically; the Administrator neither chooses nor validates the Owner. Its authority is the Principal's signature (B-1, D-316). |
| Initial Owner identity | **to be determined** | no person is selected |
| O-2 Owner succession | **C, CONFIRMED (D-322)** | the current Owner's route, with the service provider's **legal representatives as a fallback** when the Owner is unavailable, under D-316 (B-2 … B-4) |
| O-3 Separate models | **A, CONFIRMED (D-323)** | the Administrator's operational assignment is separate from Governance Engineer appointments and from service-operation grants |
| O-4 Charter narrowing | **A, CONFIRMED (D-323)** | narrowing is refused while appointments exceeding the new charter remain in force; they must first be ended explicitly |
| O-5 Steward eligibility | **A, CONFIRMED (D-323)** | only a person with a **current** PublicDigit Governance Engineer appointment may be appointed as a Geography steward |
| O-7 Owner self-appointment | **A, CONFIRMED (D-323)** | allowed, with a recorded conflict declaration |
| Owner continuity | **A, CONFIRMED (D-322)** | at most one Owner in force at any time; a vacancy is permitted; Owner-only authority fails closed during it |
| O-6 Capability matrices | **deferred** | no Administrator matrix and no further Governance Engineer capability is designed here |
| B-1 Who vouches for the bootstrap | **A**, **CONFIRMED (D-316)** | the Principal signs the Owner bootstrap authorisation. **Confirmed: the Principal's signature is the authority that establishes the initial platform Owner**, not a technical approval. |
| B-2 Owner "unable to act" | **A**, **CONFIRMED (D-316)** | only objective, evidenced events: resignation, death, legally effective removal |
| B-3 Legal representative's authority | **A**, **CONFIRMED (D-316)** | an official register extract (or equivalent authoritative evidence) plus the representative's verified Identity `PersonRef`. **All legally required representatives act jointly**: the provider's legal representation rule is followed, never an assumed single representative |
| B-4 Fallback removes an Owner in office? | **A**, **CONFIRMED (D-316)** | no. A legal removal is first established and recorded as the end of the term (B-2 A); the fallback then fills the vacancy |
| B-5 Governance Engineer appointment ends | **B**, **CONFIRMED (D-317)** | the historical Geography stewardship stays recorded, but the person **cannot exercise steward authority or publish**: loss of eligibility is a **known fact** (`Refused`), not `Undetermined`. Geography changes its own records only through its own rules |
| B-6 Initial Owner | **to be determined** | required only before the real bootstrap is executed |
| E-1 Matter-reviewer eligibility | **A, CONFIRMED (D-317)** | only a current PublicDigit Governance Engineer may be appointed matter reviewer (D-84a) |
| E-2 Approval after the appointment ends | **A, CONFIRMED (D-317)** | judged at the time the approval is given; a valid approval stays valid |
| E-3 Disputes | **A, CONFIRMED (D-318); its consequence also confirmed (option A)** | a separate evidence-supported dispute entry, by the Owner or a legally authorised representative. While open, the affected authority is `Undetermined`, cannot be exercised, and waits; earlier valid acts are not rewritten |
| E-4 Three-valued Owner check | **A, CONFIRMED (D-319)** | `PlatformOwnerAuthority` becomes Authorised / Refused / Undetermined; Undetermined waits (Geography application change, later authorisation) |
| E-5 Submission after the submitter loses eligibility | **A, CONFIRMED (D-320)** | judged at the time of submission; a valid submission stays valid. Every **new** act needs eligibility at that act |
| R-D Dispute resolution | **A, CONFIRMED (D-324)** | resolved or closed by an act of the Owner and the legal representatives jointly, with evidence; until then D-318 / D-321 apply |
| Q-D324 Dispute about the Owner personally | **B, CONFIRMED (D-326)** | the legally authorised representatives resolve it jointly, with evidence; **the Owner is excluded**; D-318 / D-321 apply until then. Other disputes: D-324 |
| S-1 Purpose separation and keys | **CONFIRMED (D-325)** | a mandatory purpose string for every Owner act; a separate key pair only if the security review finds one key too broad |
| S-2 Representation rule | **CONFIRMED (D-325)** | supplied as evidence with the first fallback act |
| S-3 Installation id | **CONFIRMED (D-325)** | a fixed id written once at installation, never changed |
| S-4 Clone and replay limit | **CONFIRMED (D-325), risk accepted** | a short `notAfter`; production bootstrapped first |
| S-5 Compromised key | **CONFIRMED (D-325)** | re-attestation of the Owner record by a new key, as its own act |
| E-6 Scope of an open Owner dispute | **A, CONFIRMED (D-321)** | only **Owner-only** acts are suspended (appointing or ending Governance Engineers, stewards, matter reviewers; charter changes; succession). **Existing valid appointments stay effective**; no immunity for an appointment that was invalid or is independently challenged |

## 3. Strategic placement (unchanged)

| Context | Owns | Does not own |
|---|---|---|
| **Platform** | the Owner record, the bootstrap and succession acts; service-provider roles; the Governance Engineer charter and appointments; the Administrator assignment; capability evaluation; service-operation grants (D-173) | anything inside an organisation |
| **Identity** | `PersonRef` | roles, authority |
| **Reference Geography** | the steward roster and publication rules (D-84); four-eyes; conflict declarations per matter | who the Owner or a Governance Engineer is |
| **Governance** | each organisation's committees, offices, resolutions | anything platform-level |

## 4. Tactical proposal (revised)

### 4.1 Owner history: at most one, vacancy allowed

`PlatformOwnerHistory` (one aggregate per platform, append-only) holds `OwnerTerm` entries: `PersonRef`, from, optional until, the act (bootstrap, succession, fallback succession, ending) and its evidence.

| Invariant | Rule |
|---|---|
| **At most one in force** | no two terms overlap; a new term starts on or after the previous term's end |
| **Vacancy allowed** | the days between two terms, or after an end with no successor, have no Owner |
| **Fail closed in a vacancy** | `PlatformOwnerAuthority::isPlatformOwner` answers no for everyone; no Owner-only act can be performed; **no power passes to an Administrator or anyone else** |
| **Never rewritten** | an ended term is never extended or revived; a correction would be a separate, future process |
| **Auditable succession** | each act is an event (`OwnerTermStarted`, `OwnerTermEnded`) with its evidence |

### 4.2 Bootstrap: authority from evidence, execution by an Administrator

| Element | Proposal |
|---|---|
| What it is | the **first** `OwnerTerm` ever. Permitted **only when the history is empty**. A later vacancy is resolved by succession (§4.3), **never** by a second bootstrap. |
| Who executes it | an Administrator runs one console command (`platform:owner:bootstrap`). Running it **gives the Administrator no Owner authority**: the command only verifies and records. |
| Where its authority comes from | an **Owner bootstrap authorisation**: a small document (the initial Owner's `PersonRef`, the effective date, references to the evidence documents and their SHA-256 fingerprints), **signed with the Principal's Ed25519 key on the Principal's own machine** (B-1 A). It builds on the D-288 signing primitive, **with the additions of §4.2a**: the deployed application only **verifies**. An Administrator cannot produce a valid authorisation. |
| One-time and atomic | a database uniqueness constraint (one bootstrap entry) plus a transaction. A second run is refused: "the Owner history is not empty". |
| Incomplete or contradictory evidence | the signature does not verify, a referenced document's fingerprint does not match, or the `PersonRef` is unknown to Identity: **refused, nothing recorded**. The command explains which check failed. |

### 4.2a Verification of the D-288 signer (read-only, 2026-11-18) and the resulting requirements

**What the code does.** `ManifestSigner` (`app/Contexts/Platform/Infrastructure/MigrationApproval/`) signs and verifies Ed25519 over **raw bytes**. The secret key is used only on the Principal's machine (`platform:migrations:sign`). The server holds one public key, `migration_approval.public_key` ← `MIGRATION_APPROVAL_PUBLIC_KEY`. Error messages contain no key material. **There is no purpose separation, no key rotation and no replay protection**: none was needed for one manifest.

| Requirement for the bootstrap | Why | Proposal |
|---|---|---|
| **Purpose separation** | a signature over raw bytes is valid in any context that accepts those bytes | the signed bytes **start with a fixed context string** `PublicDigit/platform-owner-bootstrap/v1`, followed by the canonical JSON. The migration verifier never accepts it, and the bootstrap verifier accepts nothing else. *Optional, stronger:* a **separate key pair** for Owner acts (open point S-1) |
| **Replay protection** | "the history is empty" stops a second run on the same database, but not the **same authorisation on a fresh, empty database** (e.g. a staging copy) | the payload carries an **installation identifier** (the platform instance's id) and a **`notAfter`** date; the authorisation's id is stored, unique |
| **Key traceability** | there is one configured key and no rotation | the Owner term stores the **public-key fingerprint** that verified it, the authorisation's id and its full signed text, so the record stays verifiable after any later key change |
| **Integrity is not authenticity** | a SHA-256 fingerprint proves only that a document is unchanged | the fingerprints **bind** the authorisation to specific evidence documents. Their **authenticity** is vouched for by the signer, which B-1 confirms is the Principal's authority. The system never claims to judge a document's legal authenticity |
| **The same applies to fallback acts** (B-3) | the representatives' acts are equally powerful | the same signed-authorisation pattern, with purpose `PublicDigit/platform-owner-succession/v1`, signed by **every legally required representative** |

### 4.3 Succession and fallback

| Route | Proposal | Still open |
|---|---|---|
| **Current Owner** | one recorded act by the Owner in force: the successor's term starts on day *d*, and the Owner's own term ends on *d*. Both are written together, so there is no overlap and no unintended gap. | — |
| **Legal-representative fallback** | **only from a vacancy** (B-4 A), which arises only from an evidenced resignation, death or legal removal (B-2 A). It records the successor's term with **an official register extract (or equivalent) and the verified `PersonRef` of every legally required representative**, all signing jointly (B-3 A, §4.2a). | **S-2:** the provider's actual representation rule (who must act jointly) must be supplied as evidence; it is not assumed |
| Disputed or missing representative evidence | the authority answer is **`Undetermined`** (§4.4): nothing is recorded; the act waits until the evidence is complete. | — |

### 4.4 Three authority outcomes (correction of revision 2)

`PlatformAuthorityPort::holds(PersonRef, PlatformCapability, ScopeRef, Day)` answers:

| Outcome | Meaning | Command result | Audit | Later |
|---|---|---|---|---|
| `Authorised(evidence)` | the records establish the authority | the act proceeds | the evidence is recorded with the act | — |
| `Refused(reason)` | the records establish that the person **does not** hold it | **refused** | recorded as a refusal (a fact) | a retry is evaluated again |
| `Undetermined(reason)` | the authority **cannot be evaluated now** (a record unavailable or incomplete, evidence disputed) | **waiting**: blocked, but **not** a refusal | recorded as **undetermined**, never as a refusal | re-evaluated on retry; the user is told "authority cannot be established at the moment", not "you are not authorised" |

All three block an unauthorised act. The distinction follows D-291 (`Undetermined` waits) and the Governance pipeline's `Waiting` outcome (guide `developer_guide/governance/04`).

### 4.5 Other elements

| Element | Rule (answer in §2) |
|---|---|
| `GovernanceEngineerCharter` (versioned) | the maximum capability set. **O-4 A:** narrowing it is refused while an appointment in force exceeds the new set. |
| `GovernanceEngineerAppointment` (append-only) | capabilities ⊆ the charter; open-ended with an optional end; several per person; only the Owner appoints and ends (D-315). **O-7 A:** if the appointee is the Owner, a conflict declaration is required and recorded on the appointment. |
| `AdministratorAssignment` (**separate, O-3 A**) | operational role only. No governance capability; access into organisation data only through service-operation grants (D-170, D-173). Its capabilities are **deferred (O-6).** |
| Geography eligibility (**O-5 A**) | a new read port in Reference Geography's **application** layer, e.g. `GovernanceEngineerEligibility::isCurrentGovernanceEngineer(PersonRef, Day)`, answered by Platform. `StewardRosterService::appointSteward` refuses a person without a current appointment, and waits on `Undetermined`. **No change** to Geography's domain, its four-eyes rule, its per-matter conflict declaration or its design (D-267). The O-7 conflict declaration on the Platform appointment does **not** replace D-84's declarations in Geography. |
| A steward whose Governance Engineer appointment has ended (**B-5 B**) | Platform answers the eligibility port with **`Refused`** (the end is a known fact) from the end date onwards. Geography then refuses that person's steward acts: approving, publishing, conflict-free review. The **stewardship record stays** as history. **Platform never writes Geography's roster.** If the Owner wants it ended, the Owner uses Geography's own `StewardRosterService::endSteward`. `Undetermined` is answered **only** when Platform cannot evaluate the appointment (e.g. its record is unavailable). |
| Observation for the reviewer (not decided) | D-84 counts stewards for four-eyes approval. A steward who is still recorded but no longer eligible cannot approve, so a structural change may wait until an eligible second person exists. That is fail-closed and consistent, but worth confirming. |

## 5. Still open

| # | Item | Kind | Recommendation | Blocks |
|---|---|---|---|---|
| **S-1 review** | whether one Principal key is too broad (D-325 leaves this to the security review) | independent security review | — | R-1 |
| **B-6** | the initial Owner | Principal decision | — | only the real bootstrap |
| O-6 | capability matrices | deferred | — | — |
| **Review** | independent review of this revision (§11) | review | — | the implementation go |

## 6. Consistency check

| Decision | Result |
|---|---|
| D-84, D-84a | kept: the Owner appoints stewards; four-eyes and conflict declarations are unchanged and stay in Geography |
| D-313 | kept and made precise: append-only, no concurrent Owners, **vacancy allowed** (continuity A) |
| D-314 | kept: no Platform publication authority; eligibility (O-5 A) is an application-layer check in Geography, not a domain or design change, **so D-267 is not reopened** |
| D-315 | kept: only the Owner appoints and ends; open-ended; several per person |
| D-288 | reused (B-1 A), not changed |
| D-291 | followed: `Undetermined` waits |
| D-170, D-173 | the Administrator's access into organisations stays a service-operation grant |
| D-104, D-148, D-167 | no platform role gives workspace access, registrar status or authority inside an organisation |

**Found conflict: none.** D-320 and D-321 are consistent with D-317, D-318 and D-84 (they decide when eligibility is judged and what a dispute suspends; nothing in Geography's domain). One point needs care: O-5 A and B-5 B change Geography's **application** code. ~~one port, one check~~ **Corrected by the verification (§9): a check before every steward act (appoint, submit, approve, publish, conflict review), and a three-valued Owner port.** It is not a domain or design change, but it **is** a change to accepted Geography code and needs an explicit go when implementation is authorised.

## 7. Independent-review checklist

- [ ] every accepted decision (§1) preserved, and none rewritten
- [ ] the proposed answers (§2) clearly separated from the accepted decisions, with no D-number
- [ ] no open question (§5) silently decided
- [ ] the Owner history is append-only, at most one in force, vacancy allowed, never revived
- [ ] the bootstrap and the fallback cannot create authority from an unverified claim (signature, fingerprints, Identity `PersonRef`)
- [ ] `Undetermined` is never recorded or shown as a refusal
- [ ] platform authority never becomes organisation authority
- [ ] Identity alone supplies `PersonRef`
- [ ] Geography keeps its roster, four-eyes and conflict rules; only the O-5 port is added
- [ ] the Administrator assignment stays separate from appointments and service-operation grants
- [ ] **purpose separation, replay protection (installation id, `notAfter`, unique authorisation id) and key traceability** are in the design (§4.2a)
- [ ] B-5: a known end of eligibility is `Refused`; Platform never writes Geography's roster; `Undetermined` only when evaluation is impossible
- [ ] fallback acts need every legally required representative (B-3), only from a vacancy (B-4)

## 8. Implementation plan, once authorised (strict TDD; NOT authorised)

| Step | RED first | Administrator instructions |
|---|---|---|
| R-1 `PlatformOwnerHistory`, bootstrap (B-1), the current-Owner succession | refuse overlap; allow vacancy; vacancy means no Owner; a second bootstrap refused; a bad signature, fingerprint or unknown person refused with nothing recorded; **a migration-manifest signature refused as a bootstrap; a wrong installation id or an expired authorisation refused; a reused authorisation id refused** (test identities only; the real Owner is not needed) | migration (D-288 control); configure the public key; run the bootstrap once with the Principal-signed authorisation |
| R-2 fallback succession (B-2 … B-4) | only from a vacancy; representative evidence verified; disputed evidence → `Undetermined`, nothing recorded | as R-1 |
| R-3 charter, appointments, `AdministratorAssignment`, `PlatformAuthorityPort` (three outcomes) | O-4, O-7, D-315 | migration |
| R-4 Geography eligibility (O-5, B-5) | a steward without a current appointment refused; `Undetermined` waits; four-eyes unchanged | none |

**Traceability:** D-84, D-84a, D-104, D-148, D-167, D-170, D-173, D-267, D-288, D-291, D-311, D-313, D-314, D-315 · PBDIGIT-360 · PL-07, PL-09, PL-14, GEO-04.

## 9. Session A verification of revision 4 (self-review, 2026-11-18; NOT independent)

Each finding is marked: **[code]** proven by existing code · **[proposed]** in this design, not implemented · **[risk]** unresolved.

| # | Finding | Kind |
|---|---|---|
| V-1 | `ManifestSigner` signs and verifies Ed25519 over raw bytes. The secret key is read from a file on the Principal's machine (`SignManifestCommand`) and wiped from memory; the server holds one public key (`MIGRATION_APPROVAL_PUBLIC_KEY`). It has no purpose separation, no key id, no rotation and no replay protection. | [code] |
| V-2 | **No installation identifier exists** anywhere in `app`, `config` or the migrations. The replay protection of §4.2a is therefore entirely proposed. | [code] / [proposed] |
| V-3 | **Cloning limit:** a complete copy of an installation (database **and** environment) cannot be told apart from the original, so an authorisation could be replayed on a clone made **before** the bootstrap and **within** `notAfter`. Mitigations: a short `notAfter` (hours); bootstrap production first, so later clones already contain the Owner. **A restored pre-bootstrap backup** re-accepts the **same** authorisation and recreates the **same** Owner term (same person, date and evidence): reproduction, not new authority. | [risk] (bounded) |
| V-4 | **Key lifecycle:** to verify history after a rotation, the record must store the **public key itself** (not only its fingerprint) and a key id inside the signed text. A **compromised** key cannot prove that earlier signatures came before the compromise. Proposal: re-attestation of the Owner record by a new key, recorded as its own act. | [proposed] / [risk] |
| V-5 | **Bootstrap and succession are not interchangeable** only if each verifier accepts exactly one purpose string (§4.2a). Every security-relevant field must be inside the signed bytes: purpose, installation id, key id, initial Owner `PersonRef`, effective date, evidence fingerprints, authorisation id, `notAfter`. | [proposed] |
| V-6 | **Integrity, authenticity and authority are distinct.** The signature proves who signed. The fingerprints prove the documents are unchanged. The **signer's authority** comes from B-1 (pending confirmation). **The named Owner's identity** comes from Identity (`PersonRef`). The system judges none of the documents' legal authenticity. | [proposed] |
| V-7 | *(E-3 decided: D-318; its scope: D-321.)* **Succession atomicity:** one `PlatformOwnerHistory` aggregate holds the end and the successor's start, so both are written in one transaction. The fallback only acts from a vacancy. **"Disputed" must itself be a recorded fact** (a dispute entry with evidence); otherwise the system cannot know of a dispute and would see only valid or invalid signatures. | [proposed] / [risk] |
| V-8 | **Four-eyes "ever" rule:** `StewardRoster::secondStewardEverAppointedAt` stays true once a second steward has **ever** been appointed. Ending an ineligible person's stewardship does **not** bring back sole publication. If too few eligible stewards remain, a structural change **waits** (D-84: "if none is available, the change waits"). The existing route out is **D-84a**: the Owner appoints a **matter reviewer** for that matter (`mayActForAt` accepts one). Nothing is weakened. | [code] |
| V-9 | **B-5 B needs more than revision 4 said:** refusing an ineligible steward's acts needs the eligibility check before **every** steward act (appoint, submit, approve, publish, conflict review), in Geography's **application** services. `PublicationGovernance` is a pure domain function and cannot ask Platform. | [code] / correction |
| V-10 | **Approvals and submissions already given. Decided:** D-317 (E-2) and D-320 (E-5). A submission or approval is judged against the actor's eligibility **at the time it is performed**. A valid one **stays valid** if the actor's appointment ends before publication, and **publication does not re-check** earlier valid acts. Every **new** act (submit, approve, publish, confirm, conflict review) needs eligibility **at that act**. **Code today:** `PublicationGovernance::mayPublish` already replays each approval against the roster version **at approval** (consistent with D-317 for roster eligibility); the Platform eligibility check does not exist yet (an implementation gap, §10). | [code] / decided |
| V-11 | *(Decided: E-4, D-319: the port becomes three-valued.)* **Three outcomes cannot pass through today's port:** `PlatformOwnerAuthority::isPlatformOwner(): bool` is binary, and `StewardRosterService` throws `PlatformOwnerRequired` on `false`. `Undetermined` would silently become a refusal, unless the port becomes three-valued and the service gets a waiting path (Geography application change). | [code] |
| V-12 | **Boundaries hold:** no element gives membership, committee or voting authority in an organisation; Identity alone supplies `PersonRef`; the Administrator assignment is separate from service-operation grants. | [proposed], consistent with D-104, D-148, D-167, D-170, D-173 |
| V-13 | **The status facts block** is correct in the working tree (HEAD `d81e13c0a`, 146 ahead). The **committed** copy always lags one commit: a file cannot contain the hash of its own commit; the Stop hook refreshes it after each commit. | [code] (by design) |

## 10. Design-level impact list (what a later implementation would touch; NOT authorised)

| Context | Element | Change | Source |
|---|---|---|---|
| Platform | `PlatformOwnerHistory` (new aggregate) | Owner terms; bootstrap; succession; **dispute entries** (open or closed) | D-313, D-316, D-318 |
| Platform | `OwnerBootstrapAuthorisation`, `OwnerSuccessionAuthorisation` (new value objects) | signed payloads with purpose strings, installation id, key id, `notAfter` | D-316, §4.2a, S-1 … S-5 |
| Platform | `PlatformAuthorityPort` (new) | three outcomes; Owner-only acts Undetermined during an open dispute (D-321) | D-318, D-319, D-321 |
| Platform | `GovernanceEngineerCharter`, `GovernanceEngineerAppointment`, `AdministratorAssignment` (new) | as §4.5; **not** suspended by an Owner dispute (D-321) | D-311, D-315, D-321, D-323 |
| Platform → Geography | the adapter behind `PlatformOwnerAuthority`; a new eligibility port (e.g. `GovernanceEngineerEligibility`) | answered by Platform; **read only, never writes Geography** | D-314, D-317, D-319 |
| Geography (application) | `PlatformOwnerAuthority` | **bool → three outcomes** | D-319 |
| Geography (application) | `StewardRosterService::appointSteward`, `appointMatterReviewer` | Owner check (three outcomes; Undetermined during an Owner dispute) plus the appointee's eligibility | D-317, D-319, D-321 |
| Geography (application) | `StewardRosterService::endSteward`, `declareConflict` | Owner check for `endSteward` (three outcomes); a conflict declaration by an ineligible steward refused | D-317, D-319 |
| Geography (application) | `RevisionService::submit`, `approve` | the actor's eligibility **at the act** (D-317 E-2, D-320); earlier valid acts keep their validity | D-317, D-320 |
| Geography (application) | `PublishRevision::publish`, `ConfirmPublication::confirm` | no re-check of earlier valid submissions or approvals (D-317, D-320); the acting person's eligibility at the act | D-317, D-320 |
| Geography (domain) | `PublicationGovernance`, `StewardRoster` | **unchanged** (D-267) | — |
| Governance, Membership, Organisation | — | **none**: no platform role confers authority inside an organisation | D-104, D-148, D-167 |

## 11. Review package (for a later independent review)

| Item | Content |
|---|---|
| Subject | this file, revision 8, and `developer_guide/platform/15_service_provider_roles_proposed.md` |
| Decisions to check against | D-84, D-84a, D-104, D-148, D-167, D-170, D-173, D-267, D-288, D-291, D-311, D-313 … D-326 |
| Scope | Platform service-provider roles and their Geography integration; **out:** Membership, Forum, Newsletter, Governance internals |
| Checklist | §7 |
| Evidence | §9 (Session A verification V-1 … V-13, a **self-review**) and §10; code paths: `app/Contexts/Platform/Infrastructure/MigrationApproval/ManifestSigner.php`, `app/Contexts/ReferenceGeography/Application/{StewardRosterService,RevisionService,PublishRevision,ConfirmPublication}.php`, `app/Contexts/ReferenceGeography/Domain/{PublicationGovernance,StewardRoster}.php` |
| Questions for the reviewer | Is purpose-string separation enough, or is a separate key needed (D-325 leaves S-1's key question to you)? Are the accepted clone limit (S-4) and re-attestation (S-5) adequately specified? Is the D-324 / D-326 split (the Owner excluded from a dispute about themselves) complete, e.g. when the representatives are themselves disputed? Is the four-eyes "ever" rule with the D-84a route acceptable under ineligibility (V-8)? Is the temporal model (eligibility at the act; earlier valid acts stand, D-317, D-320) complete for every steward act? Is D-321's line between Owner-only acts and existing appointments clear enough? Is the impact list (§10) complete? |
| Status | **not reviewed independently; not accepted; not implemented** |
