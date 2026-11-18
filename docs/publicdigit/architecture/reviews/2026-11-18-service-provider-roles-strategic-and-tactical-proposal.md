# Service-provider roles and PublicDigit Governance Engineer authority: strategic and tactical proposal (2026-11-18, revision 2)

| | |
|---|---|
| **Status** | **§1 records accepted decisions; §3 is a PROPOSAL; §4 lists open decisions; §5 is not authorised.** No implementation, migration or permission change is authorised. |
| **Decides nothing** | The decision record wins where this document differs. |
| **Builds on** | D-84, D-84a · D-104 · D-148 · D-167, D-291 · D-170 INV-ACCESS-1 · D-173 · D-267 · D-288 · **D-311, D-313, D-314, D-315** · PBDIGIT-360 · register PL-07, PL-09, GEO-04 |
| **Revision 2** | Revision 1 asked Q-1 … Q-6; the Principal answered them (D-313 … D-315). Revision 2 records the answers, challenges its own tactical design (§3.2), and asks only what is still open. |
| **Author** | Session A. **Self-authored: needs independent review.** |

## 1. Accepted decisions (not proposals)

| Decision | Content |
|---|---|
| D-311 | Three service-provider roles: **Owner, Administrator, PublicDigit Governance Engineer.** Hybrid authority: the Owner defines the maximum, and appoints individuals, each with explicit authority and scope. The role alone grants nothing. Administrator access is never governance authority. Platform authority never becomes authority inside an organisation. Everything is traceable. |
| D-313 | **The Owner is D-84's platform owner,** recorded in an **append-only formal Platform record** (act, evidence, effective dates; no conflicting concurrent Owner records). |
| D-314 | A Governance Engineer's Geography authority comes **only** from a **D-84 steward appointment by the Owner.** Four-eyes approval and the conflict declaration are unchanged. Stewardship stays **unscoped**. No parallel publication authority exists. |
| D-315 | The name is **"PublicDigit Governance Engineer"**, always in full. Appointments are **open-ended with an optional end date**; **several per person**; **only the Owner appoints and ends them, by recorded acts.** |

## 2. Strategic placement (unchanged, now consistent with D-313 … D-315)

| Context | Owns | Does not own |
|---|---|---|
| **Platform** | the Owner record; service-provider roles; the Governance Engineer charter; service-provider appointments; platform capabilities and their evaluation; service-operation grants (D-173) | anything inside an organisation |
| **Identity** | the canonical person reference (`PersonRef`) | roles or authority |
| **Reference Geography** | its steward roster and publication rules (D-84), behind its existing ports `PlatformOwnerAuthority` and `StewardRosterService` | who the Owner is |
| **Governance** | each organisation's committees, offices, appointments and resolutions | anything platform-level |

**Example.** A PublicDigit Governance Engineer appointed as Geography steward can publish Nepal's district list (with the second steward's approval once there are two). The same person has no access to Party A's members or committees. Technical support inside Party A's data needs a separate service-operation grant (D-170).

## 3. Tactical proposal

### 3.1 Elements

| Element | Kind | Content and invariants |
|---|---|---|
| `PlatformOwnerRecord` | aggregate, append-only (D-313) | who (`PersonRef`), from, optional until, the act, its evidence. **Exactly one Owner in force on any day**: a new record must start on or after the end of the previous one, and periods never overlap. It answers the existing `PlatformOwnerAuthority` port, so no Geography code changes. |
| `GovernanceEngineerCharter` | aggregate, versioned | the Owner's maximum set of `PlatformCapability` for the role (D-311 (1)). Each version is a recorded act of the Owner. |
| `GovernanceEngineerAppointment` | aggregate, append-only | person, granted capabilities ⊆ the charter version in force, `ScopeRef` per capability (where a scope applies), from, optional until (D-315), the Owner's appointing act and evidence. Ending is a separate recorded act of the Owner. Never revived. Several per person (D-315). |
| `PlatformCapability`, `ScopeRef`, `AppointmentId` | value objects | a closed set; an explicit scope; never "everything" by default. |
| `PlatformAuthorityPort` | read port, answered by Platform | `holds(PersonRef, PlatformCapability, ScopeRef, Day)`: `Authorised(evidence)`, `Refused`, or `Undetermined` when the record is unavailable. **Fail-closed:** no record means refused. |
| Events | domain | `PlatformOwnerRecorded`, `PlatformOwnerEnded`, `CharterVersionDefined`, `GovernanceEngineerAppointed`, `GovernanceEngineerAppointmentEnded`. |

**Geography integration (D-314):** the Owner appoints a person as steward through the existing `StewardRosterService::appointSteward`. Geography's code is unchanged; only the Platform adapter behind `PlatformOwnerAuthority` is new.

### 3.2 Challenges to revision 1 (Session A's own design)

| Revision-1 element | Challenge | Revision 2 |
|---|---|---|
| one `ServiceAppointment` for Administrator **and** Governance Engineer | The Administrator holds **operational** permissions (platform configuration, support), and their access to an organisation's data runs through **service-operation grants** (D-170, D-173). Those have their own lifecycle, including pending grants. Mixing them with governance appointments would blur exactly the separation D-311 (5) requires. | **Separate models:** `GovernanceEngineerAppointment` here; the Administrator's assignment and the service-operation grants as separate Platform elements. Decision **O-3**. |
| "capabilities ⊆ charter" checked once | If the Owner **narrows** the charter later, existing appointments would exceed it. | Decision **O-4**. |
| the Governance Engineer's Geography authority as a Platform capability | D-314 puts it in the steward roster, so Platform holds **no** Geography publication capability. A Governance Engineer appointment therefore makes a person *a Governance Engineer*; the stewardship is a separate act in Geography. | Open: is the stewardship **restricted** to Governance Engineers? Decision **O-5**. |
| `ScopeRef` for everything | Geography is unscoped (D-314). No other capability exists yet. | The scope model is decided per capability when one is defined (**O-6**). |
| `Undetermined` | When would Platform not know? Only if its record is unavailable. | Callers treat it as refused, the same as D-291's waiting rule. |

## 4. Open decisions (plain language)

| # | Question | Options | Recommendation |
|---|---|---|---|
| **O-1** | **Who is the first Owner, and how is the first record made?** | A a one-time bootstrap command run by the Administrator, citing evidence (e.g. the service provider's founding document or a signed act) · B the first record is created inside the signed production migration baseline (D-288) | **A**, the same pattern as PBDIGIT-360. The person is your decision. |
| **O-2** | **How does the Owner change** (succession, resignation, removal)? | A the current Owner records the successor's appointment and the end of their own, in one act · B the service provider's legal representative records it, with evidence · C both, with B as the fallback when the Owner is unavailable | **C**: otherwise a missing Owner blocks Geography for good. |
| **O-3** | **Separate models** for the Administrator and the Governance Engineer (§3.2)? | A separate (recommended) · B one appointment model | **A** |
| **O-4** | **The charter is narrowed later.** What happens to appointments that exceed it? | A the narrowing is refused until those appointments are ended (explicit acts only) · B the exceeding capabilities stop authorising from the narrowing date, recorded | **A**: it is traceable, and nothing changes silently (as D-304). |
| **O-5** | **May the Owner appoint a Geography steward who is not a PublicDigit Governance Engineer?** | A no: Geography asks Platform whether the person holds a current Governance Engineer appointment (a change to Geography's **application** code: one port and one check, not to its domain or design) · B yes: the steward appointment alone is enough | **A**: it follows D-314's wording ("a Governance Engineer receives Geography authority through …"). It touches Geography's application layer, so it needs your explicit go. |
| **O-6** | **Administrator capability matrix and Governance Engineer capabilities beyond Geography** | — | Propose them in a separate tactical step, once you name what the Administrator and the Governance Engineer must be able to do. |
| **O-7** | **Evidence and conflict rules beyond D-84** (e.g. may the Owner appoint themselves as a Governance Engineer?) | A allowed, with a recorded conflict declaration (as D-84 for a single steward) · B never | **A** while PublicDigit has one person in these roles; review when there are more. |

## 5. Implementation plan, once authorised (strict TDD; NOT authorised)

| Step | RED first | GREEN | Guide | Administrator instructions |
|---|---|---|---|---|
| R-1 `PlatformOwnerRecord` + bootstrap (O-1) | only the recorded Owner passes `PlatformOwnerAuthority`; an ended record no longer passes; overlapping records are refused; no record means refused | domain + Platform adapter; production wiring test | `developer_guide/platform/…` | **yes:** migration (D-288 control), the one-time bootstrap command and its evidence |
| R-2 charter and Governance Engineer appointments | capabilities ⊆ charter; only the Owner appoints and ends; open-ended with optional end; several per person; never revived | domain + `PlatformAuthorityPort` | same | migration |
| R-3 Geography eligibility (only if O-5 = A) | appointing a non-Governance-Engineer steward is refused; four-eyes still holds | one port and one check in `StewardRosterService` | `reference_geography/…` | none |

**Never in any step:** organisation-level authority, membership access, committee seats, production configuration changes.

**Traceability:** D-84, D-84a, D-104, D-148, D-167, D-170, D-173, D-267, D-288, D-291, D-311, D-313, D-314, D-315 · PBDIGIT-360 · PL-07, PL-09, GEO-04.
