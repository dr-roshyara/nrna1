# Service-provider roles and PublicDigit Governance Engineer authority: strategic and tactical proposal (2026-11-18, revision 3)

| | |
|---|---|
| **Status** | **PROPOSAL, self-authored, awaiting independent review.** §1 lists accepted decisions. §2 lists the Principal's answers to O-1 … O-7, **recorded as PROPOSED PRINCIPAL DECISIONS, PENDING VERIFICATION AND FORMAL RECORDING** (no D-numbers). §4 is the tactical proposal. §5 lists the business decisions still open. |
| **Authorises nothing** | **No implementation, migration, permission change, production configuration change or deployment** is authorised by this document or by the answers in §2. **The initial Owner identity is undecided.** |
| **Decision record wins** | D-311, D-313, D-314 and D-315 keep their recorded meaning; nothing here rewrites them. |
| **Revision 3** | records the Principal's answers (§2); corrects two defects of revision 2 that the Principal DDD review found: **"exactly one Owner every day"** (now: at most one, vacancy allowed) and **"callers treat `Undetermined` as `Refused`"** (now: three distinct outcomes); separates evidence-based authority from the technical execution of the bootstrap. |

## 1. Accepted decisions (unchanged)

| Decision | Content |
|---|---|
| D-84, D-84a | The platform owner appoints Geography stewards and matter reviewers; four-eyes approval from the second steward onwards; a recorded conflict declaration. |
| D-311 | Owner, Administrator, PublicDigit Governance Engineer; hybrid authority. The role alone grants nothing; Administrator access is never governance authority; platform authority never becomes organisation authority; everything traceable. |
| D-313 | The Owner is D-84's platform owner, recorded in an append-only formal Platform record; no conflicting concurrent Owner records. |
| D-314 | Geography authority only through a D-84 steward appointment by the Owner; unscoped; no parallel publication authority. |
| D-315 | "PublicDigit Governance Engineer"; open-ended appointments with an optional end date; several per person; only the Owner appoints and ends them, by recorded acts. |

## 2. Proposed Principal answers (PENDING VERIFICATION AND FORMAL RECORDING; no D-numbers)

| Question | Answer | Meaning as recorded here |
|---|---|---|
| O-1 Initial Owner bootstrap | **A** | **A controlled one-time bootstrap with formal evidence.** An Administrator **executes** it technically; the Administrator neither chooses nor validates the Owner. Where the authority comes from is open (§5, B-1). |
| Initial Owner identity | **to be determined** | no person is selected |
| O-2 Owner succession | **C** | the current Owner's route, with the service provider's **legal representative as a fallback** when the Owner is unavailable (the conditions are open: §5, B-2 … B-4) |
| O-3 Separate models | **A** | the Administrator's operational assignment is separate from Governance Engineer appointments and from service-operation grants |
| O-4 Charter narrowing | **A** | narrowing is refused while appointments exceeding the new charter remain in force; they must first be ended explicitly |
| O-5 Steward eligibility | **A** | only a person with a **current** PublicDigit Governance Engineer appointment may be appointed as a Geography steward |
| O-7 Owner self-appointment | **A** | allowed, with a recorded conflict declaration |
| Owner continuity | **A** | at most one Owner in force at any time; a vacancy is permitted; Owner-only authority fails closed during it |
| O-6 Capability matrices | **deferred** | no Administrator matrix and no further Governance Engineer capability is designed here |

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
| Where its authority comes from | an **Owner bootstrap authorisation**: a small document (the initial Owner's `PersonRef`, the effective date, references to the evidence documents and their SHA-256 fingerprints), **signed with the Principal's Ed25519 key on the Principal's own machine**. **This reuses the D-288 migration-approval signing mechanism** (`ManifestSigner`, `platform:migrations:sign`): the deployed application only **verifies** against the configured public key. An Administrator cannot produce a valid authorisation. Final choice: §5, B-1. |
| One-time and atomic | a database uniqueness constraint (one bootstrap entry) plus a transaction. A second run is refused: "the Owner history is not empty". |
| Incomplete or contradictory evidence | the signature does not verify, a referenced document's fingerprint does not match, or the `PersonRef` is unknown to Identity: **refused, nothing recorded**. The command explains which check failed. |

### 4.3 Succession and fallback

| Route | Proposal | Still open |
|---|---|---|
| **Current Owner** | one recorded act by the Owner in force: the successor's term starts on day *d*, and the Owner's own term ends on *d*. Both are written together, so there is no overlap and no unintended gap. | — |
| **Legal-representative fallback** | used only when the Owner **cannot act**. It records a successor (and, where applicable, the end of the former term) **with evidence of the representative's authority**. | **B-2:** what counts as "cannot act". **B-3:** what evidence of the representative's authority, and how it is verified. **B-4:** may the fallback end a term that is still in force (removal), or only fill a vacancy? |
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
| What a steward can do once their Governance Engineer appointment ends | **B-5**, open (§5). |

## 5. Business decisions still open (plain language)

| # | Question | Options | Recommendation |
|---|---|---|---|
| **B-1** | **Who vouches for the bootstrap evidence?** | **A** the Principal signs the bootstrap authorisation with the D-288 key (the Administrator only runs the command) · **B** two Administrators confirm it (four-eyes; weaker: both are operators) · **C** an external notary's attestation is uploaded and checked by hand | **A**: it reuses an accepted mechanism, and nobody can forge it on the server |
| **B-2** | **When is the Owner "unable to act"** for the fallback? | **A** only on objective, recorded facts: the Owner's term has ended (resignation, death or legal removal, each evidenced) · **B** also when the Owner is unreachable for a set period (needs a definition and a notice procedure) | **A**: "unreachable" is subjective and could be abused |
| **B-3** | **What proves the legal representative's authority?** | **A** an official extract (e.g. a commercial-register entry) plus the representative's own Identity `PersonRef`, signed as in B-1 · **B** a document uploaded by an Administrator and accepted on its face | **A**. If the service provider has **several** representatives who may only act jointly, the act needs all the required persons, otherwise `Undetermined`. This depends on the provider's articles, so **you must state it.** |
| **B-4** | **May the fallback remove an Owner still in force?** | **A** no: it only fills a vacancy (B-2 A makes the vacancy) · **B** yes, with evidence of a legal removal act | **A**. A removal is then recorded as the legal act ending the term (B-2 A), and the fallback fills the vacancy afterwards. |
| **B-5** | **A steward whose Governance Engineer appointment ends** | **A** the stewardship is ended in Geography in the same act (needs the Owner's recorded act in Geography) · **B** the stewardship stays, but new publications wait (`Undetermined`) until the Owner acts | **B**: Geography's roster is never changed automatically by Platform; the Owner decides explicitly |
| **B-6** | **The initial Owner** | — | your choice; nothing is implemented until it is named |
| O-6 | capability matrices | deferred | name the operations each role needs first |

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

**Found conflict: none.** One point needs care: O-5 A changes Geography's **application** code (one port, one check). It is not its domain or design, but it **is** a change to accepted Geography code and needs an explicit go when implementation is authorised.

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

## 8. Implementation plan, once authorised (strict TDD; NOT authorised)

| Step | RED first | Administrator instructions |
|---|---|---|
| R-1 `PlatformOwnerHistory`, bootstrap (B-1), the current-Owner succession | refuse overlap; allow vacancy; vacancy means no Owner; a second bootstrap refused; a bad signature, fingerprint or unknown person refused with nothing recorded | migration (D-288 control); configure the public key; run the bootstrap once with the Principal-signed authorisation |
| R-2 fallback succession (B-2 … B-4) | only from a vacancy; representative evidence verified; disputed evidence → `Undetermined`, nothing recorded | as R-1 |
| R-3 charter, appointments, `AdministratorAssignment`, `PlatformAuthorityPort` (three outcomes) | O-4, O-7, D-315 | migration |
| R-4 Geography eligibility (O-5, B-5) | a steward without a current appointment refused; `Undetermined` waits; four-eyes unchanged | none |

**Traceability:** D-84, D-84a, D-104, D-148, D-167, D-170, D-173, D-267, D-288, D-291, D-311, D-313, D-314, D-315 · PBDIGIT-360 · PL-07, PL-09, PL-14, GEO-04.
