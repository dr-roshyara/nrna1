# Service-provider roles and Governance Engineer authority: strategic and tactical proposal (2026-11-18)

| | |
|---|---|
| **Status** | **PROPOSAL.** Nothing here is decided beyond D-311. No implementation, migration or permission change is authorised. |
| **Decides nothing** | It prepares the open decisions (§5). The decision record wins where it differs. |
| **Builds on** | D-311 (three roles; hybrid model) · D-84, D-84a (the platform owner appoints Geography stewards; four-eyes from the second steward; conflict declaration) · D-173 (Platform owns the service-operation grant record) · D-170 INV-ACCESS-1 · D-104 (workspace access ≠ authority) · D-148 (an organisation's founding registrar) · D-167, D-291 (no authority from hierarchy or role) · D-267 (Geography design closed) · PBDIGIT-360 (P-1 options) · register PL-07, PL-09, GEO-04 |
| **Author** | Session A. **Self-authored: needs independent review.** |

## 1. Business meaning

PublicDigit is a service with its own staff, and each customer organisation (a party, an association) governs itself. Two kinds of authority must never mix:
- **platform authority:** what the service provider may do for *all* organisations, for example publish official geography;
- **organisation authority:** what a committee of *one* organisation may decide (Governance context).

**Example.** A Governance Engineer authorised to publish Nepal's official district list can never, through that appointment, see Party A's member register, sit on its committees or approve its admissions. If PublicDigit staff need technical access to Party A's data, that is a separate, recorded **service-operation grant** (D-170, D-173), not a governance role.

## 2. Strategic DDD (the five ownership questions)

| Question | Answer |
|---|---|
| Which context owns service-provider roles, appointments and their authority? | **Platform.** D-173 already gives Platform the service-operation grant record; register PL-07 (Platform Owner authority) and PL-09 (operator vs customer organisations) are Platform rows. **Not Governance:** Governance is the organisation-internal model of committees, offices and resolutions (D-148, D-291). |
| Which contexts are affected? | **Identity** supplies the person reference (who). **Reference Geography** consumes authority through its **existing** ports (`PlatformOwnerAuthority`, steward roster), unchanged. **Every organisation context** is unaffected: rule D-311 (6). |
| Published-language interaction? | A narrow read port, "does person P hold platform capability C in scope S on day d?", answered by Platform. The same pattern as `PlatformOwnerAuthority`. |
| Does ownership change? | No. It realises the Platform ownership D-173 already records. |
| Does the context map change? | No new context. Platform gains a model it was already assigned. |

## 3. Interaction with accepted decisions

| Decision | How the model respects it |
|---|---|
| **D-84** | **The Geography publication authority already exists: the Geography steward,** appointed by the platform owner, with four-eyes approval from the second steward and a conflict-of-interest declaration. A Governance Engineer's Geography authority should be **a steward appointment under D-84**, not a second, parallel publication authority (ES-005.4: consume, never duplicate). |
| **D-84 has no scope** | A steward today may publish *all* changes; the roster records no country. A Governance Engineer authorised for "Nepal only" would require **scoped stewardship**, which changes D-84 and the closed Geography design (D-267). **This needs your explicit decision** (§5, Q-4). |
| **D-167, D-291** | Roles are never authority by themselves. The model answers only from **explicit, dated appointments**. |
| **D-104, D-170** | An Administrator's technical access into an organisation's data is a recorded service-operation grant, **never** governance authority. |
| **D-148** | An organisation's founding registrar is the organisation's act. No platform role can record, replace or act as an organisation's registrar. |

## 4. Tactical proposal (Platform context; for decision, not implementation)

| Element | Kind | Content and invariants |
|---|---|---|
| `PlatformOwnerRecord` | aggregate, append-only (PBDIGIT-360 option B) | who (PersonRef), from, until, the act and its evidence. **At most one Owner at a time.** The first record comes from a one-time bootstrap command. It answers the existing `PlatformOwnerAuthority` port; Geography code is unchanged. |
| `GovernanceEngineerCharter` | aggregate, versioned | the Owner's definition of the role: the **maximum** set of `PlatformCapability` values (e.g. `geography.source-stewardship`, `geography.publication`). Changing it is a recorded act of the Owner. |
| `ServiceAppointment` | aggregate, append-only | person, role (`Administrator` or `GovernanceEngineer`), granted capabilities **⊆ the charter in force**, scope (`ScopeRef`, e.g. a geography country set), from, optional until, the appointing act (by the Owner) and its evidence; ending is a separate recorded act. **Never revived** (as D-24). |
| `PlatformCapability`, `ScopeRef`, `AppointmentId` | value objects | a closed set of capabilities; an explicit scope; never "everything" by default. |
| `PlatformAuthorityPort` | read port (Platform answers it) | `holds(PersonRef, PlatformCapability, ScopeRef, Day): Authorised(evidence) / Refused / Undetermined`. **Fail-closed:** no record means refused. |
| Events | domain | `PlatformOwnerRecorded`, `CharterDefined`, `ServiceAppointmentMade`, `ServiceAppointmentEnded`: the traceability of D-311 (7). |

**Geography stays as it is.** Under the recommended reading of Q-3, the Owner appoints a Governance Engineer *as a steward* through the existing `StewardRosterService::appointSteward` (D-84). Platform records that the person is a Governance Engineer, and Geography records the stewardship. The four-eyes and conflict rules keep applying.

## 5. Decisions for the Principal (plain language)

| # | Question | Options | Recommendation |
|---|---|---|---|
| Q-1 | Is the **Owner** the "platform owner" of D-84 (P-1)? | A yes · B no, separate roles | **A.** Otherwise P-1 stays open and Geography stays blocked. |
| Q-2 | **How is the Owner recorded?** (PBDIGIT-360) | A configured person reference (no history) · B an append-only Platform record, bootstrapped once (needs a migration; the migration-approval control PL-05 is accepted) | **B.** D-311 (7) requires traceability; A has no history. |
| Q-3 | **What is a Governance Engineer's Geography authority?** | A a **D-84 steward appointment** made by the Owner (the role makes the person eligible; the stewardship is the authority) · B a new Platform capability that replaces D-84's roster | **A.** It keeps D-84's four-eyes and conflict rules, and no second authority is created. |
| Q-4 | **May a Geography authority be limited to some countries?** | A no: stewards stay unscoped, as D-84 is worded · B yes: amend D-84 to scoped stewardship (reopens part of the closed design, D-267) | **A for now.** Decide B only when a second country's steward is actually needed. |
| Q-5 | **The name "Governance Engineer"** is already a KnowledgeOS process role in this repository. | A keep it · B rename the product role (e.g. "Platform Steward Engineer") · C keep it, always written "PublicDigit Governance Engineer" | **C.** It is the least churn, and stays unambiguous. |
| Q-6 | **Appointments:** temporary or open-ended? Several scopes per person? Who ends them? | — | open-ended, with an optional end date; several explicit appointments allowed; only the Owner appoints and ends, each by a recorded act |

## 6. Implementation plan, once authorised (strict TDD)

| Step | RED test first | GREEN | Guide | Admin instructions |
|---|---|---|---|---|
| R-1 `PlatformOwnerRecord` (if Q-2 = B) | only the recorded person passes; an ended record no longer passes; everyone else is refused; a second concurrent Owner is refused | domain + Platform adapter for `PlatformOwnerAuthority`; production wiring test | `developer_guide/platform/…` | **yes:** migration, and the one-time bootstrap command |
| R-2 charter and appointments | capabilities ⊆ charter; no appointment without an Owner act; no authority after the end date; the Administrator has none | domain + `PlatformAuthorityPort` (fail-closed) | same | migration |
| R-3 Geography use (if Q-3 = A) | the Owner appoints a Governance Engineer as steward; four-eyes still holds | no Geography code change, only the Platform adapter | `reference_geography/…` | none |

**Not in any step:** organisation-level authority, membership access, committee seats.

**Traceability:** D-84, D-84a, D-104, D-148, D-167, D-170, D-173, D-267, D-291, D-311 · PBDIGIT-360 · PL-07, PL-09, GEO-04.
