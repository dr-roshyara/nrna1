# Organisation strategic discovery: structure, mandates and conventions, discovery record

**Status:** **PROPOSED discovery evidence. Not accepted, not ratified.** This record preserves an interactive discovery conversation between the Principal and Claude (Architecture Session A). It defines no bounded context, no tactical model, no ADR and no implementation. It changes no existing decision. The ratified Membership Architecture and the frozen Adjudication workstream are untouched.

**Note (2026-12-03, D-496, §11.293):** the status line above, and the §11 status line, describe this record **as it was opened on 8–9 November 2026**. They are not the current authority of its rows: **each row governs at the status it states itself** (working, accepted, ratified, ARB, approved for development and test, …); D-173 and D-214 superseded the opening status in effect. D-25 and D-102 remain provisional working decisions. The text above is kept as written.

**Placement:** `php scripts/doc-placement.php --scope=product-specific --domain=publicdigit` → `docs/publicdigit` (exit 0); `reviews/` convention.
**Baseline:** branch `election-flow-updated`, HEAD `f34fcf979`.
**Recorded by:** Claude (Architecture Session A), on the Principal's instruction "Yes, write the discovery record and session log" (8 November 2026). The recorder records; it does not decide.
**Roadmap phase:** Phase 1–2 discovery (Business-Domain Baseline toward Strategic DDD), `docs/plans/20261108-0303-organisational-baseline-to-tactical-design-roadmap-plan.md` Appendix B method (one question per turn).

---

## 0. How to read this record

| Label | Meaning |
|---|---|
| [D] | Formal decision by the Principal in the named capacity |
| [PK] | The Principal's practical knowledge of organisational practice. Valuable, but becomes [F] only with documentary support (an actual constitution or Governance Rules) |
| [F] | Documentary or code fact (code facts show what the software permits, not what practice is) |
| [I] | Inference by the recorder |
| [P] | Proposal. Not accepted |
| [H] | Hypothesis. Unconfirmed |
| [OQ] | Open question |
| [R] | Risk |

**Source quality.** Some answers reached the recorder only through a reviewer's summary pasted by the Principal, not in the Principal's own words. These are marked *(as reported)*. Answers the Principal typed directly are marked *(direct)*. The Principal may correct any *(as reported)* item.

**Scope of [PK].** The findings describe the Principal's experience of how organisations of this kind (political party, NRNA) usually operate. None is [F] for any particular organisation until its actual constitution and Governance Rules are read (planned NRNA documentation request, roadmap Appendix A).

---

## 1. Decisions made during this discovery

| # | Decision | Capacity / date | Notes |
|---|---|---|---|
| D-1 | PublicDigit supports multiple organisations, each with its own constitution, its own constitutional versions and its own governance rules. | [D][PO], 8 Nov 2026 | Accepted in conversation on the recommendation of a pasted analysis |
| D-1a | Qualifier: the rules come from each organisation's own competent acts. Platform configuration creates no authority (authority meaning C). | [D][PO], 8 Nov 2026 | |
| D-1b | Qualifier: there are no platform-wide default constitutional rules. Shared content can only be a template an organisation adopts by its own recorded act. | [D][PO], 8 Nov 2026 | |
| D-1c | Qualifier: D-1 sets a direction, not a mechanism. YAML rules, a "Constitutional Rules Engine" and the proposed five-part split are **not** adopted. | [D][PO], 8 Nov 2026 | |
| W-1 | Working term **"territorial assignment"** replaces "geographical affiliation" during discovery, because "affiliation" already has an adopted meaning (EM-VOC-002, `docs/publicdigit/architecture/context-map.md:72`). The canonical term is decided later. | Working agreement, 8 Nov 2026 | Not a ubiquitous-language decision |
| W-2 | Working term **"Highest Committee"**: the committee at the top of an organisation's committee structure, which governs between conventions and issues the Governance Rules. It sits **below** the General Convention (the highest *committee*, not the supreme organ). Each organisation keeps its own name as a label: political party — "Central Committee"; NRNA — "International Coordination Council". "Central Committee" is not used as the general term (it is one organisation's name, and the `committees` table already has a type value `central` [F code]). | Working agreement, 8 Nov 2026 (Principal: "Yes, Highest Committee; NRNA calls it International Coordination Council") | Not a ubiquitous-language decision. In this record "Highest Committee" replaces "Central Committee" wherever the role is meant; the verbatim answers in §6 keep the original words |

**Accepted as direction, not formal decisions [P]:**
- P-1: examine the existing Governance capabilities (ACT §11; D-4 adapter `app/…/InterimRoleAuthority.php:26-51`; `AuthorityEvidence`) before adding any new capability. No separate rules engine is assumed.
- P-2: a software evaluation result means "consistent with the interpretation the organisation approved (rule set version *n*)", never "legally valid". `UNDETERMINED` applies where no approved interpretation exists; a residual default rule (§2.2) is distinct from a missing rule.
- P-3: the organisation, not the platform operator, approves its own constitutional interpretations (requires discovery and formalisation).
- P-4: record decisions first (provision relied on, deciding organ, decision date, effective date); add evaluation in advance only when evidence justifies it.

**Not a decision:** the PHP / Laravel stack is an existing fact [F].

---

## 2. Findings

### 2.1 Two layers of rules

- [PK] The Congress / General Convention adopts the constitution. *(as reported)*
- [PK] The constitution sets the rules for the organisation, including rules for the Highest Committee and subordinate committees, and says how subordinate committees are set up. *(as reported)*
- [PK] The General Convention defines the recognised **committee types**. *(as reported)*
- [PK] The Highest Committee governs between Conventions within the constitutional framework and issues its own **Governance Rules**. *(as reported)*
- [PK] The Highest Committee's Governance Rules decide which body may approve an individual member's application for a territorial assignment. *(as reported; reported wording "should specify" — whether NRNA's rules actually do so is [OQ])*
- [I] Rules come in two layers made by different organs: constitution (General Convention) and Governance Rules (Highest Committee). Through its rules the Highest Committee can delegate decisions to lower bodies.
- [I] Every structural or assignment decision should cite its basis, which may be a constitutional provision or a Governance Rule. Both layers must be versioned so the rules that applied at the time of a decision can be reconstructed.

### 2.2 Residual competence

- [PK] A matter is reserved for the General Convention when the constitution says so explicitly. Not every structural change needs the Convention. *(as reported)*
- [PK] Otherwise the Highest Committee can decide structural matters by its own decision (residual competence). *(as reported)*
- [I] Four bases of competence must stay separate:

| Basis | Meaning | Competent organ |
|---|---|---|
| Explicit grant | The constitution gives the power to the Highest Committee | Highest Committee |
| Explicit reservation | The constitution reserves the matter | General Convention |
| Residual default | The constitution is silent on which organ decides | Highest Committee, under the residual rule ([PK]; source clause not yet found) |
| Unclear | Organ clear, but procedure, majority, timing or ratification not | Open; no default |

- [I] Residual competence answers *which organ*; it does not answer procedure, quorum, majority, effective date or ratification.

### 2.3 Structure: levels, units, committees

- [PK] The Highest Committee is the uppermost geographic-level committee; it defines subordinate levels and their names. These mostly follow official country levels but differ between organisations. NRNA has a worldwide baseline and its Highest Committee represents the worldwide organisation. *(as reported)*
- [PK] By written decision, the Highest Committee creates, modifies and dissolves **units**, **committees**, and **levels** (e.g. adding a Zone between District and Province), provided this does not contradict the constitution. *(as reported)*
- [PK] When a unit is dissolved, its committee ceases to exist automatically; no separate decision is needed (Option A). *(as reported)*
- [PK] When a district is divided, the original committee ends and the Highest Committee establishes two new committees. *(direct)*
- [I] Official administrative geography (state reference data) and organisation-defined territorial structure have different owners and purposes.
- [PK] V-1 ("Geography Context define the committee level") meant the organisation's own territorial structure (C4), not the official administrative map (C5). Keep C4 and C5 separate: different owners (organisation vs state), change triggers and lifecycles; they may be related (an organisation may adopt official boundaries) without being the same thing. *(direct, V-22)*
- [P] Whether C5 needs its own bounded context or is a reference-data capability is undecided. The existing `app/Contexts/Geography` is **not** renamed and its boundary is not decided (Principal qualification, V-22).
- [I] A committee belongs to exactly one unit and does not carry over into a new unit. Creating a unit and establishing its committee are separate acts; dissolution ends the committee as a *consequence* of the dissolution decision.
- [I] Lifecycles:

| Concept | Created by | Ends when |
|---|---|---|
| Committee type | General Convention | The constitution changes |
| Level | Highest Committee | Highest Committee decision |
| Unit | Highest Committee | Dissolved or divided |
| Committee | Highest Committee establishing act | Its unit ends or is divided |
| Mandate | Appointment or election | The next mandate begins (§2.4) |

- [PK] NRNA's Highest Committee is called the **International Coordination Council**. *(direct, with W-2)*
- [PK] NRNA: the top committee is level zero; below it continents, then countries, then states, then cities; all of these must be defined by the highest committee. *(direct, V-16; read as "international committee" and "continents" — reading to be confirmed)*
- [I] The worldwide scope is the **top level of a single hierarchy** (level 0), not a separate kind of scope. This answers open question 10 for NRNA, subject to confirmation of the reading.
- [I] The continent level is organisation-defined and has no counterpart in any national administrative geography; country, state and city may correspond to official geography in each country. This supports the earlier separation of official reference geography from organisation-defined territorial structure.
- [OQ] ~~Whether the levels below country may differ from country to country.~~ Answered by V-17:
- [PK] The Highest Committee defines the rule; the structure should be similar everywhere. Exceptions are possible but must be mentioned in the Highest Committee's **rule log**. *(direct, V-17)*
- [I] A standard level pattern applies to all branches by default; a deviation is valid only as an explicitly recorded exception. Uneven depth is therefore possible but must be traceable to a recorded rule.
- [I] "Rule log" is the first mention of a register in which the Highest Committee records its rules and exceptions. Its form (minutes, numbered resolutions, consolidated rulebook) is [OQ]; it is the likely documentary source for turning [PK] into [F].
- [PK] The Highest Committee records its rules both as resolutions in meeting minutes and consolidated into a rulebook. *(direct, V-18)*
- [I] Two kinds of record: the **resolution** (the dated act by which a rule is made or changed) and the **rulebook** (a consolidated statement of the rules currently in force). A decision's basis could cite either the resolution or a rulebook edition.
- [I] Observation only: resolutions resemble a dated sequence of acts and the rulebook a consolidated view derived from them; this may map onto the existing `ruleRef` / `policyVersion` placeholders (`InterimRoleAuthority.php:26-51`). No design implied.
- [PK] If a resolution and the rulebook disagree, the resolution prevails; the rulebook is only an editorial summary. *(direct, V-19)*
- [I] The resolution is the authoritative source of a rule; the rulebook has no authority of its own. A decision's basis should cite the resolution; rulebook text must be traceable back to the resolution(s) behind it.
- [I] General rules (Governance Rules) and individual acts (creating a unit, establishing a committee, assigning members, appointing interim office holders) are all made the same way: as resolutions of the Highest Committee. The resolution may be one carrier for both normative rules and particular decisions. To be confirmed.
- [OQ] ~~Which record prevails if a resolution and the rulebook diverge?~~ Answered by V-19. Can the rule in force on a past date be determined? Is the rulebook shared with members? (V-18 did not address the last two.)
- [PK] Besides geographic committees, wings exist; the Highest Committee creates them, with their own levels. *(direct, V-20)*
- [I] Wings are a second kind of committee structure, created by the Highest Committee (consistent with its residual competence). Findings tied to territorial units (a committee belongs to exactly one unit; a committee ends with its unit) are so far established only for **geographic** committees; whether they hold for wing committees is open.
- [OQ] "Own levels" may mean (a) wing committees sit on the same territorial units (e.g. a youth committee for District X), or (b) a wing has its own level structure independent of the geographic one. Also open: whether members join wings in addition to their territorial assignment (V-20 did not address this).
- [PK] Whether wing committees sit on the geographic units or on their own divisions, and what happens to them when a unit is dissolved, should be defined in the **Highest Committee rule book**. *(direct, V-21; term confirmed by the Principal: "highest committee rule book". Read with V-19: where a resolution and the rule book differ, the resolution prevails)*
- [I] There is no universal answer: each organisation decides. Committee placement therefore cannot be hard-wired to the geographic hierarchy; an organisation's rules may place a wing committee on a territorial unit or in a separate wing hierarchy.
- [PK] A wing (e.g. the youth wing) is a branch of the organisation with its own committees at each level. *(direct, V-26)*
- [I] A wing is organisational **structure** (a branch), not a kind of committee; its committees are organs (PO-DR07-01) related to the structure through `JurisdictionAssignment`. "At each level" suggests a wing committee is placed by both its wing and a level/unit (e.g. the youth committee for District X); the exact placement remains a Highest Committee rule-book matter (V-21).
- [PK] The Highest Committee first creates the wing as a whole organisational branch, including its levels; committees are then established within that branch. The wing exists independently of its committees. *(as reported, V-27 — the Principal's answer given within a pasted analysis)*
- [OQ] The exact sequence of formal acts (whether the wing-creation resolution defines all levels, or later resolutions add them) is **not** confirmed; the Principal asked that it not be recorded as [PK].
- [I] A wing has an identity and lifecycle of its own in the organisational structure, independent of its committees — the same pattern as a territorial unit (created first; committee established by a separate act, §2.3).
- [PK] A wing level or a territorial unit can exist temporarily without a committee; the Highest Committee acts for it until a committee exists. *(direct, V-28)*
- [I] Structure and organs are independent: a unit (territorial or wing) may exist with no committee. Competence for a unit without a committee falls to the **Highest Committee** (not to the next higher committee). Answers open question 6 (a divided unit's successors before their committees are established). V-28 covers a committee not yet existing; a committee that exists but is not functioning is not covered.
- [PK] For a unit without a committee, the Highest Committee can assign who takes the responsibility. *(direct, V-29 — refines V-28)*
- [I] The Highest Committee holds the responsibility by default and may delegate it (to a body or a person) by its own decision. Delegation is a Governance matter (competence); if the assignee is a person holding a position, the resulting mandate falls under Appointment (Authority). Whether the assignee may be another committee or only a person is [OQ].
- [F code] Wings are modelled today as committee types (`youth_wing`, `women_wing`; governance map `:57`). Implementation evidence only; diverges from V-26.
- [I] Observation: the `committees` table has its own `parent_committee_id` alongside a geographic reference [F code]. If committees follow units, two hierarchies could drift apart. Observation only.

### 2.4 Office holders and mandates

- [PK] Each organisation defines how committee office holders are selected. The two common approaches are direct appointment by the Highest Committee, or interim appointment followed by election. Within an organisation the practice does not differ by level. *(as reported)*
- [PK] An interim committee has the same authority and responsibilities as an elected one. *(as reported)*
- [PK] When elected office holders take over from interim ones, it is the **same committee**; only the office holders change. *(as reported)*
- [PK] The elected office holders take over automatically; no Highest Committee decision is needed. A handover of documents, records, assets and pending matters normally follows, but it is not a precondition for their authority. *(as reported)*
- [PK] The Highest Committee's rules set the term of office. *(direct)*
- [PK] When a term ends without an election, office holders continue until successors are elected; the Highest Committee can intervene. *(direct)*
- [I] Establishing a committee, selecting its office holders, and the office holder's mandate are three separate concepts. "Interim" describes the mandate, not the committee.
- [I] An interim mandate ends when the elected mandate begins; a regular mandate ends when successors take over, not on its end date. A unit is never left without office holders.
- [F] **Appointment (Authority)** is an existing bounded context, classified FROZEN ("Confirmed BC — Operational") and owning "Mandate truth" (BDR-03; `docs/publicdigit/architecture/context-map.md:79`), publishing `MandateGranted` / `MandateRevoked` (R-09, `:115`). Its relation to Governance is open (ARB-8, `:248`). Mandate findings in this section are business input to that context, not a proposal to move mandate ownership.
- [P] Authority passing and administrative handover are recorded separately; authority never depends on handover completion.
- [PK] Elected office holders take office when the new working period starts, not necessarily when the result is declared. Elections may be held early, with the new period starting later. Highest Committee rules can define the timing. *(direct, V-13)*
- [I] Election and taking office are separate events: the declared result fixes *who* holds the next mandate; the start of the working period fixes *when*. Between them, the outgoing office holders remain in office (consistent with V-12) and the elected persons hold a mandate that has not yet begun.
- [I] V-13 speaks of "the period of the new committee". Read with §2.4 (same committee across office-holder changes), this is taken to mean the new *term* of the same committee, not a new committee. To be confirmed.
- [OQ] Does the same timing apply to delegates?
- [PK] When an office holder leaves during the term, Highest Committee rules decide how the position is filled; usually the committee appoints a replacement. *(direct, V-14)*
- [I] A third way of filling an office: appointment by the committee itself (alongside interim appointment by the Highest Committee and election by the convention). The committee's competence here derives from the Highest Committee's rules.
- [I] The replacement's mandate is assumed to run until the end of the current term (the question was framed that way; not contradicted, not explicitly confirmed).
- [PK] One member may hold several mandates at the same time; Highest Committee rules decide any restrictions. *(direct, V-15)*
- [I] Mandates are independent of each other; compatibility rules (if any) are organisation-specific, versioned Governance Rules. No platform-wide incompatibility rule may be assumed (consistent with D-1b).

### 2.5 Territorial assignment of members

- [PK] On division, the Highest Committee decides how existing members are assigned to successor units. *(as reported)*
- [PK] The Highest Committee may assign a member to a unit other than the one they live in; residence is not mandatory. *(as reported)*
- [PK] A member may apply to work in another district, and the Highest Committee can approve it. *(as reported)*
- [PK] Outside restructuring, the Highest Committee can request a member's move by decision, but the member can reject it. *(direct)*
- [PK] A restructuring assignment is binding; the member cannot reject it. *(direct)*
- [PK] When a district is dissolved without successors, the Highest Committee assigns its members to another district (binding); by default they are attached to the higher unit (e.g. province). *(direct)*
- [PK] Attachment to the higher unit is temporary until the Highest Committee assigns a district. *(direct)*
- [PK] At a ward convention only ward members take part; at district level all members under the district; at province level all members under the province. *(direct)*
- [I] Members are normally assigned at the lowest level of the hierarchy; belonging to higher units follows from the structure, not from separate assignments. Restructuring a unit therefore changes members' higher-level belonging without individual decisions.
- [I] Residence (a fact about the person) and territorial assignment (the result of an organisational act) are separate facts.
- [I] Paths to an assignment:

| Path | Started by | Member can reject? |
|---|---|---|
| Restructuring | Highest Committee | No (binding) |
| Organisation's request | Highest Committee, by decision | Yes |
| Member's application | Member | n/a — the body named in the Governance Rules approves |
| Fallback after dissolution | Rule, as consequence of the dissolution decision | n/a — temporary |

- [PK] A person is admitted into a specific unit; a member is never without a unit. *(direct, V-23)*
- [I] The unit is part of the admission itself: territorial assignment is part of the membership fact, not a later, separate placement. "Never without a unit" confirms the invariant that every member always has a unit (with the temporary higher-unit fallback after a dissolution, V-5/V-6). Whether a member can hold **more than one** unit at a time is not yet confirmed.
- [PK] A member belongs to one geographic unit only; wing memberships come in addition. *(direct, V-24)*
- [I] Invariant confirmed: exactly one geographic territorial assignment per member at any time. Wing membership is a second, additional kind of assignment. Whether a member may belong to several wings is [OQ].
- [PK] When a member moves to another unit (restructuring, own application or accepted request), they remain the same member; only the territorial assignment changes. *(direct, V-32)*
- [I] The territorial relationship has a lifecycle of its own, separate from membership identity: created together with membership at admission (Membership act, V-23); changed by Governance decisions and structural change (Organisation), with no change to the membership; ended at the latest when the membership ends (assumed, not asked) or replaced by the fallback when its unit ends (V-5, V-6). Business input for DR-07b; ownership not decided.
- [H] Invariant candidate: every member always has exactly one territorial assignment, normally at the lowest level, and temporarily at a higher unit only after a dissolution.
- [H] "Wants to work in another district" is a *reason* value for an assignment, not a separate concept (model-integrity check).
- [F code] The code models the link as a member's application with `RESIDENCE` (eligibility required) or `EXCEPTION` (justification required) reasons, then approval (`app/Contexts/Membership/Domain/Membership/MembershipApplication.php:42-61`). The restructuring and organisation-request paths have no counterpart in the code.
- [F] `CommitteeAssociation` ownership is **unresolved** under PO-DR07-01 (`docs/publicdigit/architecture/strategic-design-status.md:61`; O-16 / DR-07b, context map `:249`). These findings supply business answers to that open item; they do not override any ratified decision.
- [F code] The approval act's competence is marked unverified in the interim adapter (`InterimRoleAuthority.php:26-51`: `ruleRef` `interim:legacy-MembershipPolicy:approveApplication`, `competenceVerified = false`). §2.1 indicates where the real answer lives: a provision of a version of the Highest Committee's Governance Rules.

### 2.6 Conventions and delegates

- [PK] Ward and district conventions are direct. At province and General Convention level, the Highest Committee's rules decide between all members and delegates. *(direct)*
- [PK] Delegates are elected by lower conventions; the number is fixed by Highest Committee rules. *(direct)*
- [PK] A unit's convention elects both its committee office holders and its delegates, at the same or at different sittings, as the Highest Committee's rules decide. *(direct)*
- [PK] The unit's own committee convenes its convention. *(direct)*
- [I] The convention is the electing body of its unit. A convention (lasting body) differs from a sitting (one meeting, possibly containing several elections).
- [I] Elections form a chain: lower conventions produce the delegates who form higher conventions.
- [I] A delegate mandate is a third kind of mandate (alongside appointed and elected office holders), elected in a lower unit to represent it at a higher convention.
- [I] A committee convenes the election of its own successors; the competence to start a unit's election rests with that unit's committee. A platform permission would only reflect that competence (authority meaning C ≠ A).
- [PK] A convention approves the previous annual report and makes decisions about future direction, within the Highest Committee's Governance Rules. Different committees may have different decision-making powers; the Highest Committee defines which committee may decide what. *(as reported, V-30 — the Principal's answer reached the recorder only through a pasted analysis)*
- [PK] The Highest Committee normally establishes committees' decision-making powers through general rules in its Governance Rules, rather than by separate grants for individual matters. *(as reported, V-31)*
- [I] A convention is a governing organ, not only an electoral event: it elects (via Election's process) and decides. C9 therefore sits with Governance; Election conducts the elections held at a convention.
- [I] Competence is normally general (per committee type or level, in the rule book); specific delegation may also exist (V-29), but its conditions are [OQ].
- [OQ] Can a committee change a decision its convention adopted, or must it return to the convention? (Queued.)
- [I] Observation: `VoterSourceStrategy` (`app/Domain/Election/Enum/VoterSourceStrategy.php:18-28`) chooses between enrolment-based and membership-based voter lists. A delegate-based electorate would be a different kind. Observation only (relates to context map R-16).

### 2.7 Strategic synthesis — working allocation (PROPOSAL, not a bounded-context decision)

Accepted by the Principal as the **working proposal** on 8 November 2026 ("Yes, record it and proceed to step 3"). It decides no bounded context.

**Capabilities (step 1, confirmed by the Principal as matching):** C1 making and recording rules · C2 deciding competence · C3 making organisational decisions · C4 organisation-defined territorial structure · C5 official reference geography · C6 committees · C7 mandates and office holding · C8a geographic territorial assignment · C8b wing membership · C9 conventions and delegates · C10 holding elections · C11 membership itself.

| Candidate home | Capabilities | Status of that home |
|---|---|---|
| Governance | C1, C2, C3, C6, C9 | Exists (ACT §11); committees are organs (PO-DR07-01) |
| Organisation | C4 | Candidate context; scope unresolved in the Context Map |
| Geography | C5 | `app/Contexts/Geography` exists; not renamed, boundary not decided; bounded context vs reference data open |
| Appointment (Authority) | C7 | FROZEN (BDR-03, "Mandate truth"); findings are business input, nothing moves |
| Membership | C8a, C8b, C11 | Ratified; C8 fits PO-ORG-MEM-01 Decision A (admission into a unit, V-23) and existing code |
| Election | C10 | Exists |

**Correction recorded.** An earlier chat proposal placed C7 in Governance; that conflicted with the frozen Appointment (Authority) context and was withdrawn (canonical-discovery miss by the recorder).

**Step 3 — relationships (PROPOSAL).** S-1 Geography→Organisation (reference units) · S-2 Governance→Organisation (structural decisions with effective date) · S-3 Organisation→Governance (unit identities) · S-4 Governance→Membership (assignment-changing decisions; fallback rule) · S-5 Organisation→Membership (units; structure for derived belonging) · S-6 Governance→Election (convention rules; convening) · S-7 Membership+Organisation→Election (direct electorate; cf. R-16) · S-8 Election→Appointment (results; mandate begins at start of term) · S-9 Governance→Appointment (interim/vacancy appointments, term and compatibility rules, intervention; cf. ARB-8) · S-10 Appointment→Election (delegate electorate) · S-11 Appointment→Governance (current office holders; cf. R-09). Pattern [I]: Governance decides with an effective date; each owner applies consequences in its own area.
- [PK] A structural resolution can be reversed only by new decisions; nothing reverses automatically. *(direct, V-25)*
- [I] All flows are forward-only: a reversal is a new decision with its own consequences, never an undo. History is append-only. Whether a restored unit keeps its old identity or is a new unit is [OQ].

**Open:** Governance–Appointment relationship (ARB-8); whether Governance is too large (T-B, re-judge after relationships are mapped); whether C5 is a bounded context or reference data.

### 2.8 Step 4 — consistency check (read-only) and accepted corrections

Four corrections **accepted by the Principal [ARCH], 8 November 2026, as stated** ("I accept all four proposals as stated, without modification"). Qualifications: territorial-assignment ownership undecided (DR-07b); Governance–Appointment stays ARB-8; Geography's boundary open; code observations are implementation evidence, not business rules; no commit or push authorised.

**Accepted corrections**
1. **C8 territorial assignment** is a **separate relationship outside the Membership aggregate**. Ownership (Membership context or Organisation) open under DR-07b. Admission into a unit creates both the membership and the territorial relationship; their consistency mechanism is a later architectural/tactical question.
2. **Eligibility (S-6, S-7):** Governance supplies convention rules; Membership and Organisation supply facts; Appointment supplies delegate mandates (S-10); **Election decides eligibility** (ratified ownership).
3. **`JurisdictionAssignment`** (proposed Governance vocabulary v1.5, A73 / register P-7; "the committee tree and the geography tree are related only through JurisdictionAssignment", ODA-01 `:117`) replaces the recorder's invented "committee placement".
4. This section records step 4.

**K — conflicts with ratified / frozen decisions**
- K-1 [F] Ratified act §10 (`docs/publicdigit/reviews/2026-10-08-membership-architecture-ratification-act.md:300-306`): the Membership aggregate must not absorb "committee participation" or "unrelated organisation structures". Canonical artifact §7 I5 (`…-membership-architecture-ratified.md:150`): "units, committee roles … each map to a type, a provenance, another relationship or another organisation". The earlier proposal "Membership owns C8" was too strong → correction 1.
- K-2 [F] C7 in Appointment (Authority) is consistent with BDR-03 (FROZEN). Proposed Governance vocabulary v1.5 also lists Appointment, Tenure, Mandate, Delegation; whether these are one context is ARB-8. Not settled here.

**D — divergence from an unratified proposal**
- D-1 [F] Context Map proposes Geography owns "GeoUnits, hierarchy, revisions" (governance map §4; XD-5 / O-11 open; `context-map.md:92`). The working allocation gives Geography only C5 and C4 to Organisation (basis: V-22). Proposal vs proposal; not reconciled silently.

**R — existing concepts and capabilities to reuse**

| Working concept | Existing | Assessment |
|---|---|---|
| C3 decision record | `GovernanceDecision` (`app/Contexts/Governance/Domain/GovernanceDecision.php:17-25`: committee, capability type, legitimacy, constitutional basis, trace, `effectiveFrom`, `decidedAt`) | Reuse; matches P-4 |
| C2 competence, approval | `GovernanceApprovalProcessManager`, `AuthorityGraphValidator`, `AuthorityEvidence`, D-4 adapter | Reuse; check against the two rule layers |
| Committee ↔ unit relation; wings | `JurisdictionAssignment` (proposed) | Reuse (correction 3) |
| C1, C2, C6, C9 | Governance ratified scope (act §11: competence, organs, authority, governance rules) | Consistent |
| Eligibility | Election ratified ownership (act §11) | Consistent after correction 2 |
| S-11 | Authorization (BDR-07, FROZEN) consumes mandates | Consistent |
| W-1 | EM-VOC-002 | Consistent |
| D-1 multi-organisation | Working Organisation; INV-ORG-SCOPE-1 | Consistent |

**C — code observations (implementation evidence, not business rules; no action)**
- C-a [F] `GeoLevelType` (`app/Contexts/Geography/Domain/Enums/GeoLevelType.php`) is a fixed enum of seven levels (province, district, municipality, ward, state, county, city); no international, continent or country level and no way to add levels. Diverges from V-16 / V-17 (Highest Committee defines and adds levels).
- C-b [F] `geo_administrative_units` holds official and organisation-specific units (nullable `organisation_id`): C4 and C5 in one table.

**Other observation:** project `CLAUDE.md` states Laravel 11 / PHP 8.2; `composer.lock` has `laravel/framework` v12.70.0 and `composer.json` requires PHP ^8.3. Observation only.

### 2.9 Strategic boundary assessment (working recommendations, not bounded-context decisions)

**Assessment 1 — Geography vs Organisation.** Accepted by the Principal as a **working architectural recommendation**, 8 November 2026; not a bounded-context decision; no code change authorised.

| Responsibility | Working home | Status |
|---|---|---|
| C4 organisation-defined territorial structure | Organisation domain | Accepted recommendation |
| C5 official reference geography | Reference-data capability | Accepted recommendation |
| C5 as a separate bounded context | — | Open |
| Existing `app/Contexts/Geography` | No renaming or restructuring | Unchanged |

Basis [I]: different authority (Highest Committee resolutions vs the state), lifecycle (decision-driven, forward-only vs external sync), language and consumers; "shared shape isn't shared meaning". Safeguards (Principal): Organisation must not become a catch-all (assess against registry, OrganisationAffiliation, BR-9); the current Geography implementation is not presumed to be the final architecture.

**Assessment 2 — Organisation.** Accepted by the Principal as a **working recommendation**, 8 November 2026 ("Yes, I accept the Organisation recommendation"); not a bounded-context decision.

| Item | Working home | Basis |
|---|---|---|
| Registry (the organisation itself) | Organisation | The organisation as an entity |
| Organisation-defined structure (C4, broadened): levels, territorial units, wing branches and their levels, hierarchy, forward-only history | Organisation | Own identity and lifecycle independent of committees (V-26–V-28); changed by Highest Committee resolutions |
| Organs within the structure (C6), related through `JurisdictionAssignment` | Governance | PO-DR07-01 |
| OrganisationAffiliation (platform access and roles) | Not justified by this assessment; BR-9 / INV-AFF-1 decide on their own merits | Platform permission ≠ organisational authority; avoids a catch-all |
| Provenance | Undecided (supporting concern) | — |

Organisation answers one question: "What is this organisation, and how is it divided?" Risks: name collision with the tenancy term Working Organisation; scope would grow if C8 (DR-07b) were later placed here.

**Assessment 3 — Governance.** Accepted by the Principal as a **working recommendation**, 8 November 2026 ("Yes, I accept the Governance recommendation"); not a bounded-context decision.

| Capability | Working home |
|---|---|
| C1 rules (constitution; Highest Committee resolutions; rule book as derived summary) | Governance |
| C2 competence (general, by committee type/level) and delegation (V-29, V-31) | Governance |
| C3 organisational decisions (forward-only; reuse `GovernanceDecision`) | Governance |
| C6 committees and other organs (`JurisdictionAssignment`) | Governance |
| C9 conventions as governing organs (composition, convening, sittings, decisions) | Governance |
| Elections held at a convention | Election |
| Resulting mandates | Appointment (Authority), FROZEN |

Governance answers: "who may decide what, through which organs, and what was decided?" No split proposed. Open: ARB-8; possible overlap of `RemoveCommitteeMemberCommand` (Governance code) with Appointment's mandate truth — for the ARB, meaning not verified.

---

## 3. Tensions

| # | Tension | Status |
|---|---|---|
| T-1 | The Highest Committee's rules set the composition of the General Convention, the organ from which the Highest Committee derives authority. Legitimate only if the constitution delegates it. | [OQ] — document review |
| T-2 | The General Convention defines committee types, but the Highest Committee may add levels. What committee does a new level (e.g. Zone) have if its type is not constitutionally recognised? | [OQ] |
| T-3 | Residual competence implies a default organ on constitutional silence, while P-2 treats missing interpretation as `UNDETERMINED`. Resolved in principle: a residual default (organ) is distinct from a missing rule (procedure); its source clause must still be found. | [I], source [OQ] |

## 4. Open questions

1. ~~When does an elected mandate take effect?~~ Answered by V-13 (§2.4): at the start of the new working period, which Highest Committee rules can define; open only for delegates.
2. What may the Highest Committee do when it intervenes on an overdue election (convene, appoint interim office holders, other)?
3. Is there a deadline for assigning members temporarily attached to a higher unit, and what rights do they have meanwhile? [I: they take part in the higher unit's convention only — unconfirmed]
4. Does a Highest Committee request to move take effect unless rejected, or only on acceptance?
5. Can a member bound to X1 by restructuring later apply to move to X2? [H: yes]
6. Can a divided unit's successors exist for a time without a committee; who acts meanwhile?
7. What happens to the records and pending matters of a committee that ends?
8. Duration of a delegate mandate; effect of restructuring on it; basis of delegate allocation.
9. Merge and rename: [H] merge ends both committees and establishes one; rename keeps the committee. Unconfirmed.
10. Is international scope (NRNA worldwide) a distinct organisational level rather than a territory; how do country-level bodies relate to the worldwide organisation?
11. Source of the fallback-to-higher-unit rule and of residual competence (constitution, Governance Rules or practice).
12. Division of responsibility between candidate responsibilities Governance (competence, decisions, validity), Organisation (structure and lifecycle) and Geography (reference identities and hierarchies). These are **not** accepted bounded contexts.

## 5. What this record does not do

- It decides no bounded-context boundary, aggregate, value object or port.
- It does not modify the ratified Membership Architecture, ACT §11, the Context Map, the Platform Rules Index or any ADR.
- It turns no [PK] into [F]. Documentary verification is pending the NRNA documentation request.
- It is not committed until the Principal approves (gate E).

## 6. Verbatim record of the Principal's direct answers

Exact wording as typed, in order (typos preserved). These are the primary evidence for every *(direct)* item above; where the summary in §2 and this wording differ, this wording governs.

| # | Question (short) | Principal's words |
|---|---|---|
| V-1 | How is a district committee defined? (earlier session) | "We should not define what is District committee. We should combine it with Geographical context. Geography Context define the committee level." |
| V-2 | Division: what happens to the original committee? | "The original committee ends; the Central Committee establishes two new committees." |
| V-3 | Can the Central Committee move a member without an application? | "Yes, the Central Committee can request the   member by decision but the member can reject . ." |
| V-4 | Can a member reject a restructuring assignment? | "Restructuring assignment is binding; the member cannot reject it." |
| V-5 | Dissolution without successors: what happens to members? | "Central Committee assigns them to another district; binding. default they are attached to higher unit such as province." |
| V-6 | Is province attachment temporary or permanent? | "Only temporary until the Central Committee assigns a district." |
| V-7 | Lowest level or designated level? | "normally if a ward convention happens, only the ward member take part . if district level convention then all  members under this district.  if province ,then all members under the province" |
| V-8 | Direct participation or delegates? | "Direct at ward and district;  Central committe rule fix whether the delegates or all memers at province and General Convention." |
| V-9 | How are delegates chosen? | "Elected by lower conventions; number fixed by Central Committee rules." |
| V-10 | Who elects committee office holders? | "The unit's convention elects both, at the same sitting or different sitting. this should be a rule defined by central committee" |
| V-11 | Who convenes a convention? | "The unit's own committee convenes; Central Committee rules define how long a committee office holder's time period exists" |
| V-12 | Term ends without an election? | "Office holders continue until successors are elected; Central Committee can intervene." |
| V-13 | When do elected office holders take office? | "When the result is declared; Central Committee rules can define otherwise. not when the results are declared but when the period of the new committee starts. sometimes people make election early and the working period of newly elected body starts later point of time." |
| V-14 | How is a mid-term vacancy filled? | "Central Committee rules decide; usually the committee appoints a replacement." |
| V-15 | Can one member hold several mandates? | "Yes, multiple mandates allowed; Central Committee rules decide restrictions." |
| V-16 | How do countries fit into NRNA's structure? | "nrna has internal committee which is zero level , then contents , then countries , then states and then city but all these must be defined by the highest committee." |
| V-17 | Same level pattern in every country? | "the central committee defines rule  and it should be everywhere similar structure . there might be exception but that should be mentioned in the rule log of central committee." |
| V-18 | How does the Highest Committee record its rules? | "Both; resolutions in minutes, consolidated into a rulebook" |
| V-19 | Resolution or rulebook — which counts? | "Resolution prevails; the rulebook is only an editorial summary" |
| V-20 | Do wings or other bodies exist? | "Yes, wings exist; Highest Committee creates them with own levels" |
| V-22 | What did "Geography Context define the committee level" (V-1) mean? | "Organisation's own territorial structure; keep C4 and C5 separate." (Accompanying pasted elaboration: "both, but separated by ownership"; do not yet rename the existing Geography context or decide its boundary.) |
| V-23 | Admitted into a unit, or to the organisation first? | "Admitted into a specific unit; never without a unit" |
| V-24 | More than one unit at a time? | "One geographic unit only; wings in addition" |
| V-25 | Does reversing a structural resolution reverse its consequences? | "New decisions are required; nothing reverses automatically" |
| V-26 | Is a wing a branch or a kind of committee? | "A branch with its own committees at each level" |
| V-27 | Wing created first, or through its first committee? | (within a pasted analysis) "the Highest Committee first creates the wing as a whole organisational branch, including its organisational levels; committees are then established within that branch." — with the qualification: "I would not yet record the precise resolution sequence as confirmed practical knowledge." |
| V-28 | Can a unit or wing level exist without a committee? | "Yes, temporarily; the Highest Committee acts until a committee exists" |
| V-29 | (refinement of V-28) | "highest committee can assign who takes the responsibility" |
| V-30 | Do conventions only elect? | (reported only through a pasted analysis; the Principal's own wording not available to the recorder) |
| V-31 | General rules or specific grants? | (reported only through a pasted analysis; the Principal's own wording not available to the recorder) |
| V-32 | Does moving unit change the membership itself? | "Same member; only the territorial assignment changes" |
| V-21 | Do wing committees sit on the geographic units or on their own divisions? | "this should be defined in the central committee rule book" — then, correcting the term: "highest committee rule book" |
| V-33 | Can a non-member belong to a unit? (holding an office or mandate excluded) | "yes as guest , worker/staff , observer etc but not as member." |
| V-34 | Who decides that a non-member belongs to a unit? | "depends on the capacity; staff formally appointed, guests just recorded" |
| V-35 | Does a staff appointment carry authority? | "depends on the position; some staff can sign, most cannot" |
| V-36 | What happens to unit belonging when membership ends? | "ends completely; a new act is needed, e.g. recorded as guest" |
| V-37 | Does a suspended member still belong to their unit? | "yes, still belongs to unit; suspension restricts rights only" |
| V-38 | Is joining a wing like unit belonging, or a separate admission? | "depends on the wing; organisation rules decide" |
| V-39 | Membership types; organisation-wide membership; higher-level committee service | **Reported summary, not a quotation.** A pasted analysis summarised the Principal's answer as: General Member and Active Member are membership types; membership is organisation-wide; the member belongs to the lowest unit; serving on a higher committee creates no second membership. The Principal's own wording is not available to the recorder |
| V-40 | How does an ordinary committee member get their place? (first answer) | **Reported, not directly verified.** A pasted analysis quotes the Principal as: "The General Assembly of Active Members elects the committee members or office holders". Practice of the organisations described; not a rule for all PublicDigit organisations |
| V-41 | Eligibility for higher-level committees | **Reported, not directly verified.** A pasted analysis gives example criteria: "at least 5 years as an Active Member" and "at least 2 years of service as a committee member or office holder at the lowest organisational level", stated there as illustrative. Examples of organisation-specific criteria; not a rule for all PublicDigit organisations |
| V-42 | Can a committee fill a place without an office (an "ordinary seat") itself? | "(b) committee appoints a replacement, like office holders" — after asking "what you mean by an ordinary seat ?" |
| V-43 | Does authority always come from a position? | "(3) positions created when needed, like acting coordinator." |
| V-44 | What can be ratified after the fact? | "both; individual actions as B-light" |
| V-45 | When a ratified appointment takes effect | **Reported, not typed directly.** A pasted analysis records the Principal's choice as option (c), "rule-governed case-by-case effect of appointment ratification" |
| V-46 | Is the number of places on a committee set by the rules? | "(1) set by rules; each place can be vacant" |
| V-47 | Is the chair its own place, or an office added to a member's place? | "(a) own place, elected directly into it" |
| V-48 | Can a committee be dissolved while its unit continues? | "(3) both, by organisation rules" |
| V-49 | When a district moves to another province, is it the same district? | "(a) same district; committee continues" |
| V-50 | When two districts merge: a new district, absorption, or the decision says which? | "(c) the decision says which; organisation rules decide" |
| V-51 | When a dissolved district is brought back: same district, a new one, or the decision says which? | "(c) the decision says which; organisation rules decide" |
| V-52 | When a province is dissolved, what happens to its districts? | "(c) move up to next higher level until reassigned" |
| V-53 | Can a member belong to more than one wing at a time? | "(c) organisation rules decide" |
| V-54 | Can a person be staff, or a guest, in more than one unit at a time? | "(c) organisation rules decide" |
| V-55 | At a delegate convention, does anyone take part by virtue of an office, without being elected? | "(c) organisation rules decide" |
| V-56 | When an elected delegate leaves before the higher convention, how is the place filled? | "(d) organisation rules decide" |
| V-57 | How long does a delegate hold the place? | (via paste, accepted) the pasted analysis recommended "Option C — Organisation rules decide"; the Principal answered "I accept the recommendation" |
| V-58 | When a represented unit is divided, merged or dissolved, what happens to its delegates' mandates? | "organisation rule decides" |
| V-59 | Who may enter an organ's decision into PublicDigit? | "(c) organisation rules decide" |

**Wording caveats.**
- V-7 answers the lowest-level question indirectly, through convention participation. "Members are assigned at the lowest level" (§2.5) is an [I] from V-7, qualified by "normally". It is not a confirmed rule.
- V-10 says the sitting arrangement "should be" a Highest Committee rule. Like the reported "should specify" in §2.1, this may be normative. Whether NRNA's rules actually contain it is [OQ].
- V-5's "default" was clarified by V-6 as temporary.

The eleven findings presented in conversation map to §2 as follows: 1 → §2.1; 2 → §2.2; 3–4 → §2.3; 5–6 → §2.4; 7–8 → §2.5; 9–11 → §2.6.

## 7. Traceability

Conversation: Architecture Session A, 8 November 2026 (one question per turn). Linked: roadmap plan `docs/plans/20261108-0303-organisational-baseline-to-tactical-design-roadmap-plan.md`; status record `docs/publicdigit/architecture/strategic-design-status.md`; PO-DR07-01; PO-ORG-MEM-01 and J-rec; context map R-16, O-16 / DR-07b, EM-VOC-002.

## 8. Continuation: Session B, 8 November 2026 (C8, ARB-8, consolidated map, Governance tactical model)

**Status.** PROPOSED discovery evidence, like the rest of this record. The working decisions below are the Principal's **working** decisions. None is ratified. None changes a ratified or frozen record. Each ARB act named here is still to be done.

**Source quality.** As in §0: *(direct)* means the Principal typed the answer in the conversation; *(as reported)* means it reached the recorder only through a pasted analysis. Several decisions were given as "I accept the recommendation" in reply to a pasted analysis; they are marked *(via paste, accepted)*.

### 8.1 Working decisions

| # | Decision | Source | Notes |
|---|---|---|---|
| D-2 | The roadmap's phase order stands. §2.7–2.9 of this record are provisional Phase 5 material until Phases 3 and 4 are accepted. | via paste, accepted | The roadmap's own status remains PROPOSED |
| D-3 | **Organisation owns C8** (belonging to units and wing branches, in every capacity), with the exclusions in §8.3. | via paste, accepted | Working decision; formal DR-07b act later |
| D-4 | **ARB-8 option (i):** Governance is the context BDR-03 calls "Appointment (Authority)". It owns positions and tenures, and therefore mandate truth. | direct: "Yes, I accept option (i) as a working decision." | BDR-03 explicitly confirmed a bounded context ("Confirmed BC — Operational", `docs/architecture/design/Round49-06_Boundary_Decision_Register.md:16`). This is therefore a **consolidation of bounded contexts**, to be recorded later by ADR, with a BDR v1.x addition and a Boundary Evolution History row. The v1.0 table keeps its wording |
| D-5 | Governance stays **one bounded context**, with internal modules for Rules, Organs and positions, and Decisions and competence. Rules is reconsidered only if rule interpretation develops its own lifecycle. | via paste, accepted | — |
| D-6 | **Retrospective effect is limited to ratification** (option C). Ordinary decisions take effect no earlier than the date they are made. | via paste, accepted | Act date and ratification date both kept; no separate "ratification effective date" |
| D-7 | **Mandate merge test (Round 50-02, open) settled:** no Mandate aggregate. Authority is held through the Position aggregate and its tenure history. `MandateGranted` / `MandateRevoked` stay unchanged, as integration events derived from tenures. Organ-to-organ delegation stays `AuthorityAssignment`. | direct: "Yes, I accept the Mandate merge test resolution." | Round 50-01 to be superseded later by ADR, with a note and its original text kept |
| D-8 | Both organ decisions and individual actions can be ratified; individual actions are recorded only when brought for ratification (B-light). | direct (V-44) | — |
| D-9 | When an appointment is ratified, the ratifying organ decides its effect each time, within the organisation's rules (RA-6a–RA-6d). | as reported (V-45) | — |
| D-10 | The **Governance tactical model** is accepted as the working baseline: aggregates RuleSet, Decision, Organ, Position, AuthorityAssignment. | direct: "Yes, I accept the Governance tactical model." | Qualifications in §8.6 stay in force. No implementation authorised |
| D-11 | Record the decisions in the repository before Organisation's tactical model. | Recommended by the recorder; endorsed by the Principal through a pasted analysis | A decision about **sequence** only. Permission to write these records and any commit or push are separate approvals |
| D-12 | A decision's **competence** is checked on its **decision date**, under the rules and structure in force that day; its **content** must be applicable on its **effective date**, otherwise it is recorded as inapplicable (which does not invalidate it) and a new decision follows. | direct: "(a) decision date." | Consistent with RA-3 (competence to ratify on the ratification date) |

### 8.2 Findings from V-33 to V-48 (summary; §6 wording governs)

- [PK] A person belongs to a unit **in a capacity**: member, staff, guest, observer, and wing member where the wing works that way (V-33, V-38). Non-members never belong as members.
- [PK] How a belonging starts depends on the capacity: members by admission, staff by formal engagement, guests by being recorded (V-34). Observers: [OQ].
- [PK] Whether a staff member has authority depends on the post (V-35). [P] Belonging and authority are separate facts; a post with powers is a Governance position, a post without powers is only a staff belonging with a job title.
- [PK] Member belonging ends completely when membership ends; anything further needs a new act (V-36). It is unaffected by suspension (V-37).
- [PK] How people join a wing is a property of the wing, set by the organisation's rules (V-38). [I] Under I5 (`…-membership-architecture-ratified.md:150`) a wing with its own admission is "another relationship", not a second membership.
- [PK, as reported] General Member and Active Member are membership types; membership is organisation-wide; higher-level committee service creates no second membership (V-39, reported summary). In the organisations described, places on committees are elected by the General Assembly of Active Members (V-40). Organisations set their own eligibility criteria for higher committees; the 5-year and 2-year figures are examples (V-41). None of V-39 to V-41 is a rule for all PublicDigit organisations.
- [PK] Committees fill vacancies in places without an office the same way as offices (V-42). No co-option of extra members.
- [PK] Authority always comes from a position; positions are created when needed, such as acting coordinator (V-43).
- [PK] Committee size is set by rules; each place can be vacant (V-46). The chair is its own place, elected directly (V-47). A committee can be dissolved while its unit continues, where the organisation's rules allow (V-48).

### 8.3 C8 (unit belonging), working model

- [P] One relationship: person, unit or wing branch, capacity, basis act, period. It never carries authority and never copies membership status.
- [P] Membership supplies only *membership ended*, which closes belongings whose capacity requires membership. Staff, guest and observer belongings are unaffected.
- [I] Restructuring: individual reassignment needs a decision; the temporary fallback to the higher unit (V-5, V-6) and higher-level belonging follow from the structure.
- Excluded from C8: membership truth, authority and mandates, competence and approval rules, voting rights, platform access.

### 8.4 Superseded statements in this record (not edited; superseded here)

- §2.5, the [I] at the V-23 bullet ("territorial assignment is part of the membership fact"): superseded by §2.8 correction 1 and D-3.
- §2.7, the table row "Membership: C8a, C8b, C11": C8 is superseded by D-3.
- W-1 "territorial assignment": **provisional** proposed replacement **"unit belonging"** (it covers wings and non-members; "affiliation" clashes with EM-VOC-002). W-1 stays in use until vocabulary decision O-14 is made; this is not a vocabulary decision.

### 8.5 Evidence found during Session B

- [F] BDR-03's evidence (EV-050/051) is Governance code: `Authority/…DelegationStatus`, `DelegationLifecyclePolicy`, `RemoveCommitteeMemberCommand`/`Handler` (`docs/architecture/design/Round49-04_Behavioral_Evidence_Dossier.md:35`). Governance was not a candidate in that register.
- [F] Round 50-01 `AGG — Mandate` takes its lifecycle from `DelegationStatus` (organ-to-organ delegation); Round 50-02 left its merge test "OPEN … NOT finalized" (`docs/architecture/design/Round50-02_Aggregate_Review.md:26`).
- [F] Election declares `OrganisationalAppointmentAuthority` as an external port, deliberately unimplemented (EM-OPEN-049). `ElectionCommittee` is Election's own aggregate; its seats are filled only through that authority (I-4, I-5).
- [F] `RemoveCommitteeMemberCommand` deletes an entry from the Governance `Committee` member→role map, with no basis, effective date or history.
- [F] `CommitteeAssociation` carries its own `MembershipStatus` with `suspend`/`restore`/`terminate`, and enforces no "one geographic unit" rule.

### 8.6 Open items carried forward

R-14 Membership → Governance (inferred, contract not validated) · observers on committees · change of committee size mid-term · RuleSet–Decision integration design · meaning of `GovernanceDecision` `Legitimacy` and `DecisionTrace` · event-flow and failure testing of the Organ → Position → tenure ending chain (effective date, safe to repeat, correct "as at" read models) · whether Finance consumes `ActRatified` · B-4 (Change Request authority for new consumers of Membership events) · C5 as its own bounded context · Organisation vs Working Organisation naming · vocabulary O-14.

**Linked:** `docs/publicdigit/reviews/2026-11-08-strategic-context-map-and-governance-tactical-model.md` (PROPOSED).

## 9. Continuation: Session B, 8 November 2026 (Organisation tactical model, cross-context contracts)

**Status.** PROPOSED discovery evidence, like the rest of this record. Working decisions only; none is ratified, none changes a ratified or frozen record, and none authorises implementation. Source labels as in §8: *(direct)*, *(via paste, accepted)* — a recommendation in a pasted analysis that the Principal accepted —, and *(as reported)* — a decision that reached the recorder only through a pasted analysis, then endorsed by "I accept the recommendation".

### 9.1 Working decisions

| # | Decision | Source |
|---|---|---|
| D-13 | Fallbacks (V-5, V-6, V-52) and merger successors (V-50) are worked out "as at" a date from the structure and the decisions; they are never written as changes to members' or units' records. | direct: "Yes, I accept the derived fallback principle" |
| D-14 | When a dissolved unit is brought back as the same unit, the decision bringing it back states whether former members and child units that were never reassigned return. If it says nothing, nobody returns. | via paste, accepted |
| D-15 | Successor continuity: child units and members of a unit that ends with a declared successor follow the successor, including through its later moves and its own later successor or fallback. A newer explicit reassignment takes precedence. | as reported |
| D-16 | Division: the division decision sets the general allocation of child units and members and is the authoritative basis; later decisions handle exceptions as newer records. | as reported |
| D-17 | A member belonging directly to a divided unit and not allocated falls back temporarily to the nearest active higher unit until a decision places them (consistent with V-5, V-6, V-23). | as reported |
| D-18 | A division may take effect with child units unallocated; they keep their identity and fall back temporarily to the nearest active higher unit. | as reported |
| D-19 | A fallback may skip a level. Confirms V-52; an organisation's rules forbidding this remain possible [OQ]. | via paste, accepted |
| D-20 | D-13 to D-19 are the working Organisation domain baseline; the aggregates stay under validation; R-15's direction is accepted, its contract open. | via paste, accepted |
| D-21 | Only the Highest Committee makes formal structural changes (create, change, move, merge, divide, dissolve units); lower committees may propose. Describes the organisations under discovery, not a platform rule (D-1). | as reported |
| D-22 | Organisation's working tactical model: aggregates Organisation (registry), Unit, PersonBelonging (per person and organisation); tree consistency by change sets and a tree version (option C); R-15 outline. | direct: "Yes, I accept the Organisation tactical model" |
| D-23 | R-6c: Governance owns the competence to appoint election officials and the appointment decision; Election owns its committee, officer roles and seats; four exchanges; EM-OPEN-066 and EM-OPEN-049 answered in form (the organ the organisation's rules make competent). | direct: "Yes, I accept the R-6c contract as a working decision" |
| D-24 | A position becomes vacant only by a formal decision of the competent organ; a later annulment of the holder's membership End does not give the seat back. | as reported |
| D-25 | B-4: the Principal approves Change Requests to the ratified Membership architecture; the Principal Reviewer is advisory. | as reported |
| D-26 | An appointment stays valid as made when Membership later corrects or voids the facts it relied on; neither it nor the decisions the appointee took part in are invalidated automatically; further action needs a formal Governance decision. | as reported |
| D-27 | After an exclusion is annulled, Organisation recalculates whether existing member belongings are effective from the corrected coverage; an earlier belonging may become effective again for the regained coverage; a later explicit belonging stays effective from its own date and takes precedence. No record is rewritten, no later decision cancelled. | via paste, accepted |

### 9.2 Findings and inferences (summary; §6 wording governs)

- [I] Division ends the original unit; its child units are moved (V-49) and keep their identity, so members belonging to them need no individual allocation. Only members belonging directly to the divided unit do.
- [I] A boundary adjustment never moves members automatically: belonging is fixed by an organisational act, not by residence (§2.5).
- [I] V-25 answered "Does reversing a structural resolution reverse its consequences?" (§6). It governs organisational decisions; a Membership annulment and Organisation's recalculation under D-13 and D-27 are not such a reversal.
- [I] Under D-12 and D-26, each context judges another context's facts as known when it acts, and never rewrites its own history afterwards.
- [I] A lapse is not an ending (ratified INV-3); a lapsed member's unit belonging continues.

### 9.3 Evidence found (Session B, continued)

- [F] Ratified Membership: one aggregate per (Person, Organisation); `seq` is "a total recording order per Membership"; a fact and its consequences commit atomically; every fact carries `effectiveAt`, `decidedAt`, `recordedAt`, `seq`; "deterministic and stable KnownAt" (`docs/publicdigit/reviews/2026-10-08-membership-architecture-ratified.md` §2, §5–§7).
- [F] Ratified Membership facts can change the past: Annul (ex tunc), Void, Correct (same document, §2).
- [F] Ratified §8 lists Election as the only consumer of Membership facts; "Changes only via an Architecture Decision / Change Request" (`:3`).
- [F] The only code event, `MembershipTerminated`, carries `committeeId` and no `PeriodId` (`app/Contexts/Membership/Domain/Membership/Events/MembershipTerminated.php`); it is not a suitable contract.
- [F] Election rules: EM-GOV-028 (appointing authority), EM-GOV-026, EM-GOV-029, EM-GOV-033, EM-GOV-056, EM-GOV-064 (closed list of vacancy grounds); EM-OPEN-049, EM-OPEN-066 (`docs/publicdigit/reviews/2026-08-16-EM-OPEN-049-authority-over-the-chief.md`; `docs/publicdigit/reviews/2026-10-09-committee-responsibility-authority-and-membership-boundary-discovery.md`).
- [F] B-4 is registered as open: "Which authority may approve a Change Request to the ratified Membership architecture?" (`docs/publicdigit/architecture/reviews/2026-11-07-oda-01-v1.3-correction-plan-approval-package.md:248`).

### 9.4 Superseded statements in this record (not edited; superseded here)

- §8.3, "Membership supplies only *membership ended*, which closes belongings whose capacity requires membership": the mechanism is superseded by the R-3 coverage contract (no closing record; effectiveness worked out from coverage, D-27). The business rule (V-36, V-37) is unchanged.
- §8.6, "R-14 Membership → Governance (inferred, contract not validated)": now a designed query contract (model document §12), still subject to the Change Request.

### 9.5 Open items carried forward

Observers' starting act · deadline for reassigning after a fallback · body that engages staff · lifecycle when an organisation ends · whether the single geographic member limit becomes an organisation rule · a seat filled on an appointment later found invalid and not ratified · vocabulary CQ-1 ("Election Committee") and O-14 · eligibility for election committee seats (EM-OPEN-069) · contracts R-1, R-2, R-5, R-6a, R-6b, R-7, R-8, R-10, R-11 · Organisation vs Working Organisation naming.

**Linked:** model document `docs/publicdigit/reviews/2026-11-08-strategic-context-map-and-governance-tactical-model.md` §9–§13 (PROPOSED).

## 10. Continuation: Session B, 8 November 2026 (remaining cross-context contracts)

**Status.** PROPOSED discovery evidence. Working decisions only; none is ratified or authorises implementation. Source labels as in §9.

### 10.1 Working decisions

| # | Decision | Source |
|---|---|---|
| D-28 | An elected person's tenure begins at the start of the working period after the result is published. A later successful challenge is a new change from its own effective date; it does not erase the tenure or invalidate what was done in it. Publication finality and adjudicative finality are distinct. | as reported |
| D-29 | R-1 (Governance → Organisation: `StructuralChangeSetsDecided`, `BelongingAllocationsDecided`) and R-2 (Organisation → Governance: `StructureAsAt`, `BelongingAsAt`, tree version recorded) are working designs. | direct: "Yes, I accept R-1 and R-2 as working designs." |
| D-30 | Within one resolution, each structural change set stands or falls on its own, unless the resolution declares a group of change sets indivisible; a division remains one change set. | direct: "(b) independent change sets unless declared indivisible" |
| D-31 | Official geography is its own platform-level bounded context (Reference Geography): official units, revisions, approval of submitted missing units. The organisation's own units are Organisation's. | direct: "(a) its own platform-level bounded context" |
| D-32 | The Election contract set R-5, R-6a, R-6b, R-7, R-8 is accepted as working designs, with four qualifications: taking part is not voting; one ballot per person is current software, not a platform rule (weighting [OQ]); a replacement delegate's mandate follows the applicable rule; restructuring consequences for delegates follow V-58. | direct: "yes i accept" (to the pasted recommendation with these qualifications) |

### 10.2 Findings and inferences

- [I] D-28's open question "is the published result itself the basis for holding office?": §2.4 records "The elected office holders take over automatically; no Highest Committee decision is needed" (as reported), and the convention elects while Election conducts (§2.6). So the published result is the convention's decision; Governance records it, and no separate act is needed unless an organisation's rules require one.
- [I] Who approves Election-side changes: Election's rules were adopted by "PO/ARB adoption acts" (`docs/publicdigit/reviews/2026-08-16-adoption-act-v3.md`), so the Principal, as PO and human ARB Chief.
- [E] Election predicates: "`Eligibility` — Election's (not a Membership predicate)" (ratified Membership architecture §4); supports Election applying candidacy criteria.
- [I] V-58 is applied by Governance once Organisation confirms a structural change set (R-1 reply).
- [F] BDR-08 freezes "Election Lifecycle" as a supporting subdomain; Election's boundaries come from the Membership act (§11, §12) and the adopted EM-GOV rules.

### 10.3 Evidence found

- [F] `VoterSourceStrategy` has two sources only, platform users (`election_only`) and the `Member` table (`full_membership`); "Election snapshot is sovereign … IMMUTABLE at election level" (`app/Domain/Election/Enum/VoterSourceStrategy.php`).
- [F] `ResultsPublishedEvent` carries `electionId, publishedBy, publishedAt, state` only (`app/Contexts/Elections/Domain/Events/ResultsPublishedEvent.php`).
- [F] No convention, delegate or candidacy-eligibility concept exists in Election code; regional voting matches `user.region` text (project `CLAUDE.md`).
- [F] `GovernanceDecision::record` rejects an effective date after the decision date and accepts earlier ones (`app/Contexts/Governance/Domain/GovernanceDecision.php`) — the inverse of D-6 and D-28.
- [F] `GeoAdministrativeUnit` has a fixed `parentId` and one `validFrom`/`validTo`; `GovernanceGeoUnitQueryService` reads unit tables directly.
- [F] Reference geography: landlord master, tenant copy with remapped IDs, `landlord_geo_id`, `is_official`, `code`; levels 6–8 are organisations' custom units in the same table; daily sync of "approved geography"; `GeographyCandidateService::submitMissingGeography` (`app/Contexts/Geography/`).
- [F] Authorization today: Laravel policies in `app/Policies` over platform roles; the D-4 adapter marks competence unverified.

### 10.4 Superseded statements (not edited; superseded here)

- §9.5's open item "contracts R-1, R-2, R-5, R-6a, R-6b, R-7, R-8, R-10, R-11" now has this status:

| Contract | Status |
|---|---|
| R-1, R-2 | Working designs [D] D-29, D-30 |
| R-5, R-6a, R-6b, R-7, R-8 | Working designs [D] D-32 |
| R-10 | Proposed [P]. D-31 settles the context boundary only; identity and temporal semantics open |
| R-11 | Proposed [P]. BDR-07 and V-59 set its constraints |
| R-3, R-14 | Proposed [P]; depend on the Membership §8 Change Request (not approved) |
| R-15 | Proposed [P] |

Accepting a bounded context (D-31) does not accept the contracts connecting to it.

### 10.5 Open items carried forward

A cancelled convention and delegate mandates · weighted votes through two participation routes · who keeps a person's residence · whether an ex officio seat carries a vote (organisation rule) · how an observer's belonging starts · deadline for reassigning after a fallback · body that engages staff · lifecycle when an organisation ends · vocabulary CQ-1 and O-14 · the Election-side changes and their PO/ARB act (model document §17).

**Linked:** model document §15–§19.

## 11. Continuation: Session B, 8–9 November 2026 (Governance tactical design, cross-context consistency, Election and Voting, Deliberation, Communication, Evidence integration)

**Status.** PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked **ARB** (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26). **Provenance:** *direct* = the Principal typed the answer · *via paste, accepted* = the Principal accepted a pasted review that recommended the option · *as reported* = a pasted review reported the Principal's choice and the Principal accepted that review.

### 11.1 Working decisions

| # | Decision | Provenance |
|---|---|---|
| D-33 | PublicDigit records evidence of how a decision was reached (meeting date, attendance, votes for, against, abstaining, minutes reference). It does not validate quorum or majority. Which evidence applies depends on the method of decision. | direct: "I accept option B." |
| D-34 | Every part of a resolution stands or falls on its own unless the resolution declares parts indivisible; a part depending on a failed part fails. Extends D-30 beyond structural change sets. | direct: "I accept option A" |
| D-35 | The Resolution is the unit of recording (one decider, one decision date, procedure evidence); the Part is the unit of validity and application. A part without competence is a recorded act, not an effective decision, until ratified. The decision log position records when PublicDigit learnt of a decision. | via paste, accepted |
| D-36 | When a resignation takes effect is decided by the organisation's rules; the rule version applied is identified. | as reported |
| D-37 | When a holder's death ends a tenure is decided by the organisation's rules. | direct: "organisation rule decide" |
| D-38 | A position's powers are held in the rules; Position references the provision defining them. A change of powers is a new rule version. | direct: "(b) keep powers in RuleSet, reference from Position" |
| D-39 | Position (with tenure history) is an aggregate referring to its powers provision; RuleProvision is the rule aggregate; RuleSet is a catalogue read model. | direct: "Yes, I accept the Position and RuleSet design" |
| D-40 | An indivisible group completed after its declared effective date still takes effect from the date the organ decided. A technical delay changes only knowledge time. | as reported (option A) |
| D-41 | Election does not fix an electorate while a pending indivisible restructuring affects its units and takes effect on or before the cut-off. It proceeds once the restructuring is completed or authoritatively settled. No timeout releases it. | as reported (option B) |
| D-42 | A snapshot built after its cut-off uses only facts recorded by the cut-off, plus the outcomes of restructuring decisions already recorded by then. | via paste, accepted (option A) |
| D-43 | A restructuring decided before the cut-off and still pending keeps blocking. If it completes, it enters the snapshot from its decided date; if a later competent decision pre-empts it, it is left out and the wait ends. A timeout, failed message or operator action is never pre-emption. | as reported (option A) |
| D-44 | Secret elections are in the current baseline; motion voting is a later, separate capability. | as reported (option C) |
| D-45 | Staged secret-ballot assurance: Level A (stored-data unlinkability) now; Level B (secrecy not depending on the operator) later. Level A is never presented as Level B. | as reported (option C) |
| D-46 | The per-network vote limit applies when voting rights are issued, inside Election. Voting holds no IP address. | via paste, accepted (option A) |
| D-47 | Replacement of a lost voting right follows the organisation's rules; default: no replacement. Where allowed: by election committee decision, with the number of replacements published with the result. | via paste, accepted (option D) |
| D-48 | The official result of every race is always published. Optional breakdowns only for groups at least as large as the organisation's rules set; none until a minimum is set. | via paste, accepted (option B) |
| D-49 | Escrow of the combined-ballot key for the challenge period follows the organisation's rules; default: destroyed at close. Escrow needs a stated purpose, dual control, fixed expiry and disclosure. | via paste, accepted (option C) |
| D-50 | Member deliberation is part of PublicDigit now (HD-P1). | direct: "option a" |
| D-51 | Governance owns a motion from the moment it is submitted (HD-P2). Before submission, Deliberation owns drafting, discussion and co-signatures. | direct: "(a) Governance owns it from submission" |
| D-52 | Whether supports are visible by name is decided by the organisation's rules per forum; default: counted only. Co-signatures are always named. | direct |
| D-53 | Whether and by whom a moderation decision is reviewed is decided by the organisation's rules; default: the independent tribunal through Contestation and Adjudication, with recusal of moderators in their own matters. | direct |
| D-54 | An organ must respond to a highly supported idea only where the organisation's rules set a duty; default: no duty. | direct |
| D-55 | Posting under real names or pseudonyms is decided by the organisation's rules per forum. Default real names (taken from the option text; not stated separately). | direct: "organisation's rule decide" |
| D-56 | Read access to geographic forums is decided by the organisation's rules per forum; default: own unit and the units above. Writing stays within the forum's scope; committee forums stay confidential. | direct |
| D-57 | Newsletters reach members and other known participants now; outside subscribers come later as a separate capability. | direct: "(c) members now, outside subscribers later" |
| D-58 | When the rules are silent, nobody may send newsletters in an organisation's name until a competent Governance organ designates an editor for the series and scope. | direct: "I accept option A" |
| D-59 | A newsletter is for official purposes only, never for advertising a candidacy. | direct |
| D-60 | Who may send newsletters is decided by the committee in a meeting (a decision at a sitting). | direct |
| D-61 | An editor who is a candidate is not restricted; protection comes from D-59. | direct: "I accept option A" |
| D-62 | PublicDigit has a personal-messaging capability; each organisation decides whether to use it. | direct |
| D-63 | Private messages not reported by a participant can be read only by order of the independent tribunal in a case, limited to what the order names, with every access recorded. | via paste, accepted (option C) |
| D-64 | The organisation's rules decide which organ switches messaging on and how; default: the committee at a formal sitting. | as reported (option C) |
| D-65 | When competence genuinely cannot be determined from the organisation's rules (a declared gap, not missing platform data), the organisation's rules decide; default: effective until challenged. | via paste, accepted (option C) |
| D-66 | When an occupied position is abolished, the organisation's rules decide; if silent, the tenure ends on the abolition's effective date. History is kept. | via paste, accepted (option C) |
| D-67 | **ARB.** EPIC-001's and EPIC-002's Adjudication are one bounded context; EPIC-001's Determination is extended with EPIC-002's inputs (COL-1 to COL-3), outputs (COL-5a/b) and D1. Closes the reconciliation deferred on 2026-07-25. | direct: "I accept your recommendation" (option b) |
| D-68 | **ARB.** In R-11, `termRef` identifies the basis of a mandate: a tenure or an AuthorityAssignment (delegation). R-11 is not amended. Governance revokes when the delegation, the underlying authority or the delegator's supporting powers end. | as reported (option A) |
| D-69 | When two rules grant an individual the same power under different conditions, the organisation's rules decide precedence; if none is declared, every applicable condition must be met. Uncertainty never creates authority for an individual. | as reported (option D) |
| D-70 | When the rules on an organ's competence contradict each other, the organisation's rules decide precedence; if none is declared, the decision is effective until challenged, and the contradiction goes to the rule-making organ. | via paste, accepted (option C) |

### 11.2 Findings that are evidence, not decisions

- [E] The current vote-casting code links voters to ballots in fourteen ways (F1 to F14): vote ID in the voter's step record; vote ID logged with the slug; a receipt hash of vote ID, user ID and election ID; a vote hash recomputable from the code row; identical timestamps; time-ordered vote UUIDs; cast IP on the code row; code update and vote insert in one transaction (same `xmin`); per-voter audit file; queued emails; adjacent access-log entries; a receipt that reveals ballot content; unencrypted receipt codes. F1 and F2 were already recorded as known gaps (`tests/Feature/Characterization/Phase1/BallotAnonymityCharacterizationTest.php:145-176`). Backlog item `PBDIGIT-337`.
- [E] The membership newsletter audiences include `election_voted` and `election_not_voted` and read other contexts' tables directly (`app/Services/NewsletterService.php:34-36, 113-132`).
- [E] The ratified Membership documents contain no contact details; the ratified Identity scope is person identity and identity equivalence only.
- [E] Membership's ratified KnownAt is defined over `recordedAt ≤ τ`, but the code takes `recordedAt` from the application clock before commit (`PostgresMemberRepository.php:219`), which can break ratified property P3 for queries just after τ.
- [E] No rule anywhere states whether filing a challenge suspends the challenged decision.
- [E] Round 50-05 defines `MandateGranted(mandateId · holderId · scope · termRef · grantedAt)`, producer Appointment, consumers Authorization and Audit; `termRef` has no further definition.

### 11.3 Open question awaiting the Principal

**Adjudication question 1:** between filing and determination, does a challenged decision stay effective, with only the tribunal able to suspend it by interim measure (recommended, as the default under the organisation's rules), or is it suspended automatically?

### 11.4 Open items carried forward

Organisation rules: ex officio rights of a suspended holder; joint organs when one unit ends; transfer of submissions after restructuring; withdrawal after submission; candidates messaging during campaigns. Legal: subscription default, electronic convocation, retention, GDPR Art. 9. Technical: Record-Fixing key management; the Level A security review; RFC 9474 feasibility in the stack.

**Linked:** model document §20–§26.

### 11.5 Decision D-71 (answers §11.3)

| # | Decision | Provenance |
|---|---|---|
| D-71 | Between filing and determination, a challenged decision stays effective unless the organisation's rules provide otherwise. Only the tribunal can suspend it, by an interim measure. Applies to decisions effective under D-65 and D-70, to moderation decisions (D-53) and to election results. | direct: "(c) organisation rules decide, stays effective by default" |

### 11.6 Decision D-72 (ARB)

| # | Decision | Provenance |
|---|---|---|
| D-72 | **ARB.** BDR-03 v1.2: Appointment (Authority) is a capability within Governance, not a separate bounded context. Governance owns the authoritative facts (positions, tenures, delegations, effective powers) and, through its Appointment capability, derives and publishes `MandateGranted` / `MandateRevoked`. Round 50-05, R-11, D-68 and BDR-07 unchanged. The Mandate aggregate question (Round 50-01, Round 50-02, D-7) is not decided by this act. Act: `docs/adr/ADR_20261109_0833_Appointment_Authority_Consolidated_into_Governance.md`; register `Round49-06` amended append-only. | direct: "Yes, I accept the BDR-03 v1.2 act" |

### 11.7 Decision D-73 (ARB)

| # | Decision | Provenance |
|---|---|---|
| D-73 | **ARB.** Membership Change Request CR-01 revision 2 accepted under D-25: C0 (Organisation boundary), C1 (`MembershipCoverageResolved`, complete coverage), C2 (`CoverageKnownAt` with τ), C3 (membership facts for Governance; Governance decides qualification), C4 (τ for Election's predicate queries). Appended to the ratified documents by addition only. The `closedThrough` proof and one shared τ per multi-context operation are mandatory technical requirements. | as reported (accepted review, 2026-11-09) |

### 11.8 Decision D-74 (ARB)

| # | Decision | Provenance |
|---|---|---|
| D-74 | **ARB.** Round 50-01 `AGG — Mandate` is superseded: there is no Mandate aggregate. Authority is held through Position (tenures, restrictions) and AuthorityAssignment (delegation); `MandateGranted` / `MandateRevoked` are derived by Governance's Appointment capability. Round 50-02's merge test is closed (neither; composition is a read model). Round 50-05 unchanged. Formalises D-7. Act: `docs/adr/ADR_20261109_1024_Supersede_Round50-01_Mandate_Aggregate.md`. | direct: "Yes, I accept superseding the Mandate aggregate" |

### 11.9 Decision D-75 (ARB)

| # | Decision | Provenance |
|---|---|---|
| D-75 | **ARB.** XD-3 Identity act: one canonical Person owned by Identity (bare `PersonId`); a different opaque `PersonRef` per organisation, resolvable only by Identity; no cross-organisation disclosure; names and contact details organisation-local (owner per INV-AFF-1); Person ≠ Account, no linking or takeover by matching email or name; membership end, access removal, suspension and deletion are separate acts; C-1 to C-5 bind every mechanism. Open: L1 / L2, K4, legal questions, INV-AFF-1. Act: `2026-11-09-identity-xd3-arb-act.md`. | direct: "Yes I accept XD-3" |

### 11.10 Decision D-76

| # | Decision | Provenance |
|---|---|---|
| D-76 | Whether a power may be delegated is decided by the organisation's rules; **when they are silent, it may not**. A delegated power may be delegated further only if both the rules and the delegation itself permit it. Absences are covered by acting posts or organ decisions. | direct: "i accept your recommendation" (option c) |

### 11.11 Decision D-77 (ARB)

| # | Decision | Provenance |
|---|---|---|
| D-77 | **ARB.** C2 (`CoverageKnownAt`, CR-01 / D-73) also accepts `personRefs[]` as an alternative key. Additive, meaning unchanged. Noted on CR-01 §10 and in the ratified artifact's CR-01 amendment. | direct: "i accept our recommendtation" |

### 11.12 Decision D-78

| # | Decision | Provenance |
|---|---|---|
| D-78 | When a rule withdraws permission to delegate an authority, **the rule-changing organ may specify the transition** for existing delegations (a defined period, until original expiry, or another stated transition). **If it is silent, affected delegations end on the new rule's effective date.** A delegation stays valid until then (subject to earlier expiry or revocation); acts validly done before termination stay valid. From termination the former delegate cannot exercise the withdrawn authority on that delegation; any continuing authority needs an independent basis. Only the affected powers are affected; unaffected scope of the same delegation continues. D-76 unchanged. Answers the open question in model document §37. | as reported (option C; accepted review, 2026-11-09) |

### 11.13 Decision D-79

| # | Decision | Provenance |
|---|---|---|
| D-79 | How members are placed in, or transferred between, units is decided by the organisation's rules. **By default, only individual acts** (an allocation, a transfer decision, or an admission naming the unit) create or change a belonging; an address may produce a **suggestion**, which creates nothing until a responsible person or organ confirms it. Placement by a residence rule is possible only where the organisation's rules expressly adopt it, and that rule is then recorded as the basis. (Organisation question 1.) | direct: "(c) organisation rules decide, individual acts by default" |

### 11.14 Decision D-80

| # | Decision | Provenance |
|---|---|---|
| D-80 | A person's address and the committee structure are two different things. An address in District X does not associate the person with the unit or committee of District X. A unit's coverage says nothing about who lives there. Consistent with D-79: an address may at most produce a suggestion. | direct: "make sure that address of a person and committee structure is two different things. having address in District X does not mean , it is associated with the same committee." |

### 11.15 Decision D-81

| # | Decision | Provenance |
|---|---|---|
| D-81 | **Geographical levels (L-1, option B).** Levels 0 (World), 1 (continent / region) and 2 (country) are global. Levels 3–10 are **classification positions in each country's dated profile**: the profile assigns each class of that country one position, positions strictly increase along containment and may be skipped, and a level is never computed by counting parents. **Addresses and committees read the same profile;** within one country and date no position has two meanings. Profile contents (for example what "5 = Bezirk, 6 = Street" means for Germany) are set per country and are not decided by this ruling. | direct: "I accept L-1 option B" |

### 11.16 Decision D-82

| # | Decision | Provenance |
|---|---|---|
| D-82 | **Official Geography and organisation-defined local areas (Geography Question 1, option A + C).** Reference Geography publishes only geographical facts supported by competent official sources. An organisation may define its own local areas (toles, settlements, neighbourhoods) as organisation-owned facts where official subdivisions are insufficient. Such areas are not official geographical units, receive no Reference Geography identity, are not platform-wide provisional references, belong to the organisation that defines them, are governed by its rules, may be used for organisational structure and committee coverage, and never by themselves determine member belonging or electoral entitlement (D-79, D-80). | via paste, accepted: the Principal's ruling "Geography Question 1 — Option A + C" as recorded in the Principal DDD Architect's note of 2026-11-09, accepted by the Principal in this session ("I accept the recommendations written in the document") |

**D-82 provenance corrected (append-only note, 2026-11-09):** **direct**. The Principal states: "The Principal explicitly ruled Option A+C in the conversation on 9 November 2026. Record this as a direct Principal ruling." The table text above is unchanged.

### 11.17 Decision D-83

| # | Decision | Provenance |
|---|---|---|
| D-83 | **Streets as address components (L-2, option ii).** Streets are address components where relevant, not official Reference Geography units. PublicDigit does not maintain a global street register. Street precision does not establish official street identity. Organisations may describe street-based areas under D-82. | **direct**, ruling of 9 November 2026 (the Principal: "Record D-83 as the Principal's direct ruling of 9 November 2026") |

### 11.18 Decision D-84

| # | Decision | Provenance |
|---|---|---|
| D-84 | **Publication governance of Reference Geography (S-1, option C, rule as worded):** "The platform owner appoints Geography stewards. A steward assesses and publishes official geographical references on recorded evidence: instrument, authenticity, covering mandate, applicability, and any precedence rule applied. Publication never creates official status. While only one steward exists, that steward may publish all changes, with a recorded conflict-of-interest declaration. From the appointment of a second steward, every structural change requires approval by a second, independent natural person; if none is available, the change waits. Organisations may object to a published fact with counter-evidence; the fact changes only by a correction or a recorded dispute." | direct: "I accept S-1 option C with the rule as worded" |

**Note (2026-11-09, not part of the decision):** the Principal DDD Architect's review submitted with the ruling proposes a conflict-of-interest amendment (a declaration does not resolve a material conflict). Put to the Principal as a separate question; D-84 stands as worded unless amended.

### 11.19 Amendment D-84a (conflict of interest)

| # | Amendment | Provenance |
|---|---|---|
| D-84a | **Amends D-84** (D-84's text above is unchanged and remains the record of the original ruling). **Reason:** a conflict-of-interest declaration makes a conflict visible but does not make the declarer impartial; D-84 as worded let a conflicted sole steward decide alone. **Rule:** a Geography steward must not decide a matter in which they have a **material conflict**, meaning a direct organisational interest (holding office in, acting for, or having submitted for an organisation that brought the matter or whose position the outcome favours) **combined with a judgment between competing positions** (an objection, a missing-unit submission, a dispute, a precedence question, an assessment between competing instruments). Such a matter waits for a non-conflicted steward or for an **independent reviewer appointed by the platform owner for that matter alone**: a different natural person with no material connection to the organisations or parties concerned, who declares independence; the appointment, declaration and decision are recorded. The reviewer has authority for that matter only, holds no standing publication authority, and never creates official status. **Mere association with an organisation does not prevent routine publication:** an uncontested official instrument whose mandate, authenticity and applicability are not in question, or a routine correction with no competing claim, may be published by the steward with the recorded evidence and declaration. | via paste, accepted: the Principal DDD Architect's commission states "The Principal has accepted the recommendations in the latest review, including the proposed conflict-of-interest refinement to D-84", accepted by the Principal ("I accept the recommendations written in the document"), answering the explicit question "amend D-84 or keep it as worded" |

### 11.20 Decision D-85

| # | Decision | Provenance |
|---|---|---|
| D-85 | **Level 1 regions (L-3, option A).** Level 1 holds the five UN M49 regions: Africa, Americas, Asia, Europe, Oceania. They are **statistical groupings**; their authority is the UN Statistics Division's competence in statistical classification, not territorial or political. They imply no political affiliation, sovereignty or legal boundary. PublicDigit defines no competing continent classification. Organisation-defined international regions remain the organisations' own (D-82). M49 sub-regions are **not** part of level 1; they may be considered later as a separately identified grouping. D-81 is unchanged. | **direct**, 2026-11-09: the ruling "L-3, Option A" given in the Principal DDD Architect's session, recorded as direct at the Principal's instruction ("The provenance should be recorded as a direct Principal ruling"), accepted in this session |

### 11.21 Decision D-86

| # | Decision | Provenance |
|---|---|---|
| D-86 | **Countries and areas at level 2 (L-4, policy A′).** (1) Level 2 holds neutral **"country or area"** entries; an entry asserts no sovereignty, recognition or political status. (2) PublicDigit owns each entry's identity; ISO 3166-1 and M49 codes are external identifiers only. (3) **ISO 3166-1 entries are admitted by default** under platform policy; admission permits an entry to exist and is not recognition; changes to the ISO list are handled through governed publication (D-84, D-84a) and never silently rewrite history. (4) **Any other entry is admitted only by an explicit, recorded Principal decision.** (5) Level-1 region membership (D-85) only from allowed evidence (a published M49 row, a verified special-purpose code recorded as such, or an explicit platform-policy assignment); never by inference. (6) No relationship between level-2 entries is recorded in the baseline; future relations must be typed and sourced, never classification containment. Display names (L-4b) and region assignment where no M49 row exists (L-4c) remain separate questions. | direct: "yes i accept option A." clarified as "yes A'" |

### 11.22 Decision D-87

| # | Decision | Provenance |
|---|---|---|
| D-87 | **Display names of countries and areas (L-4b, option C).** The name shown to users for a country or area is the **Unicode CLDR** territory display name **in the user's language**: CLDR's standard form, with CLDR's short form only where space is tight. Official source names (ISO 3166-1, UN M49 and others) are kept as **attributed alternative names** visible in the place's details. PublicDigit authors no names and settles no naming dispute itself; a new CLDR release is evidence for a name revision, a non-structural change under D-84. Organisations continue to name their own units freely (D-82). Any exception to the CLDR rule requires a further explicit Principal decision. | direct: "I accept L-4b option C" |

### 11.23 Decision D-88 (interpretation of D-84)

| # | Decision | Provenance |
|---|---|---|
| D-88 | **Second person under D-84 (interpretation T).** D-84's "second, independent natural person" is second to **the steward who prepared and assessed the change**. From the appointment of a second steward, a structural change requires approval by a natural person (a steward or a matter reviewer under D-84a, a distinct canonical person) **other than the steward who prepared and assessed it**. The preparer can never approve their own structural change; two persons suffice. D-84 and D-84a are otherwise unchanged. | direct: "I accept option T" |

### 11.24 Decision D-89 (interpretation of D-84: the second-person threshold)

| # | Decision | Provenance |
|---|---|---|
| D-89 | **Option L (latching).** From the **first appointment of a second steward**, the requirement that every structural change be approved by a second, independent natural person (D-84, as interpreted by D-88) **remains permanently active**. It does not cease when the second steward's appointment ends. Consequences: a sole remaining steward cannot publish a structural change alone; a structural change waits until an eligible independent second person is available; a matter reviewer appointed under D-84a may provide that review for the particular matter; non-structural changes remain governed by D-84; the governance record must show when the threshold first activated. Resolves the divergence between D-84's clauses "while only one steward exists…" and "from the appointment of a second steward…". | via paste, accepted: "Principal ruling accepted — D-84 Option L", recorded in the Principal DDD Architect's note of 2026-11-09 and accepted by the Principal in this session ("I accept the recommendations written in the document") |

### 11.25 Decision D-90 (published facts after a defective approval is discovered)

| # | Decision | Provenance |
|---|---|---|
| D-90 | **Option K (keep, flagged).** If, after publication, Identity establishes that the second person who approved a structural change was the same natural person as someone who prepared or assessed it (so D-88 was not met in substance), the approval is recorded as **valid when given but substantively defective**; a **governance finding** is recorded; **history is not rewritten**. The published facts **stay in force**, visibly marked **approval-defective** in their explanation and in a published notice, until a valid second person **confirms** them (appended) or a **correction** replaces them. Consuming contexts see the flag and apply their own rules. Retroactive voiding and suspension are not used. | direct: "K" (answer to the question "K or S?", 2026-11-09) |

### 11.26 Decision D-91 (ADMISSION is structural)

| # | Decision | Provenance |
|---|---|---|
| D-91 | **ADMISSION of a country-or-area entry is a structural change** under D-84. Admission changes what exists in the register. ISO 3166-1 entries remain admitted by default and non-ISO entries still need the Principal's explicit decision (D-86); these are **admission authority**. Separately, **publication governance** applies: once D-89 is active, every admission publication requires an independent second person (D-88). Changing an existing entry's name or external identifier does not become structural because it concerns that entry. | via paste, accepted: "ADMISSION is STRUCTURAL. Accepted on 10 November 2026", recorded in the Principal DDD Architect's note and accepted by the Principal ("I accept the recommendations written in the document"), answering the question "structural or not structural?" |

### 11.27 Decision D-92 (GROUPING is non-structural)

| # | Decision | Provenance |
|---|---|---|
| D-92 | **GROUPING is a non-structural change** under D-84: moving a country-or-area entry to another UN M49 level-1 region **on the evidence of a published M49 row or a verified special-purpose code** (D-86 (5)). One eligible steward may publish it, with evidence, valid dates and history kept; D-84a applies if the matter is contested. Organisations decide what a regrouping means for their own coverage (D-79, D-80, D-82). **Region assignment by an explicit platform-policy assignment is not covered; it stays with L-4c (deferred).** | direct, 2026-11-10: "Non-structural (Recommended)", the answer to the question "GROUPING … structural or non-structural?" |

### 11.28 Decision D-93 (Reference Geography baseline ratified)

| # | Decision | Provenance |
|---|---|---|
| D-93 | **The Reference Geography strategic baseline (§C), tactical DDD design v3.11 and the baseline coherence assessment are ratified as PublicDigit's architectural baseline for Reference Geography.** Ratification accepts the domain design only; PO-1 to PO-8 and the Identity contract remain implementation proof obligations; L-4c, Q-2, Japanese classification, naming policies and address ownership remain deferred; no implementation is authorised. Act: `2026-11-10-reference-geography-baseline-ratification-act.md`. | direct, 2026-11-10: "Ratify (Recommended)" |

### 11.29 Decisions D-94 and D-95 (ARB authority; Geography roadmap exception)

| # | Decision | Provenance |
|---|---|---|
| D-94 | **ARB authority.** The Principal, acting as Human ARB Chief, exercises the final Human ARB authority for PublicDigit. **No separate ARB body is currently constituted.** Any future change to the ARB's composition or authority requires an explicit Principal decision. D-93 and the earlier acts recorded as ARB acts (including D-67, D-72 to D-75, D-77) **stand as recorded**; their dates, provenance and meaning are not rewritten. Closes the open authority question "whether the ARB and the Human ARB are the same authority" (status record §9a; roadmap phase 2b). | via paste, accepted: "Ruling 1 — Human ARB authority", in the Principal DDD Architect's note of 2026-11-10, accepted by the Principal ("I accept the recommendations written in the document") |
| D-95 | **Reference Geography roadmap exception.** Reference Geography was **intentionally** ratified (D-93) ahead of the phase order of `docs/plans/20261108-0303-organisational-baseline-to-tactical-design-roadmap-plan.md`, justified by its platform-level responsibility (D-31) and the need to fix its boundaries before Organisation's strategic baseline. **The roadmap's remaining sequence and the ratified Geography design are unchanged;** D-2 continues to apply to everything else. | via paste, accepted: "Ruling 2 — Reference Geography roadmap exception", same note, same acceptance |

### 11.30 Decision D-96 (Membership ratification under D-94)

| # | Decision | Provenance |
|---|---|---|
| D-96 | **D-94 also confirms the Membership ratification of 2026-10-08** made by "the Principal Reviewer" (a human act, `docs/publicdigit/reviews/2026-10-08-membership-architecture-ratification-act.md`): the Principal Reviewer acted with the Human ARB authority described in D-94. The ratified Membership architecture stands as recorded; its date, provenance and content are not rewritten. D-25 (the Principal approves Change Requests; the Principal Reviewer is advisory) is unchanged. | direct, 2026-11-10: "Yes, confirm it (Recommended)", the answer to the question "Does D-94 also confirm the Membership ratification?" |

### 11.31 Decision D-97 (Organisation scope: written rules of any form; ODA-M-20, first part)

| # | Decision | Provenance |
|---|---|---|
| D-97 | **PublicDigit serves organisations that have written rules of any form:** a formal constitution (statutes), **or** a rules document the organisation has adopted by a recorded decision. **Organisations governed only by unwritten custom are not in scope**, because competence (D-12) and powers (D-38) must be traceable to a written provision. Where a formal statute exists, it is recorded. In the candidate definition (ODA-01 §3.1), "under its own constitution (statutes)" reads as **"under its own written rules (a constitution or an adopted rules document)"**. Answers the first part of ODA-M-20; whether companies, memberless foundations and unions are in scope remains open. The meaning of "Organisation" as a whole (ODA-M-2) is not yet ruled. | direct, 2026-11-10: "B", the answer to the question "A, B or C?" (A formal statutes only; B written rules of any form; C unwritten rules too) |

### 11.32 Decision D-98 (kinds of body in scope; ODA-M-20, second part)

| # | Decision | Provenance |
|---|---|---|
| D-98 | **In scope now: membership-based bodies** with written rules (D-97): political parties, associations (including diaspora associations), unions, and federations of such bodies. **Companies and memberless foundations are not in scope now;** they may be added **later, as a separate capability, by their own Principal decision and discovery**. D-32's "one ballot per person" and the ratified Membership model are **not reopened**. Completes ODA-M-20. ODA-M-2 (the meaning of "Organisation" as a whole) is not yet ruled; federations are named as a kind of body only, and BR-13a (no cross-organisation governance now) is unchanged. | direct, 2026-11-10: "C", the answer to the question "A, B or C?" (A membership-based only, permanently; B every body with written rules, now; C membership-based now, the others later as a separate capability) |

### 11.33 Decision D-99 (sections: unit or separate organisation; ODA-E-1)

| # | Decision | Provenance |
|---|---|---|
| D-99 | **Whether a section (a wing, a branch, a chapter, a "sister organisation") is part of an organisation or a separate organisation is decided by where its authority comes from.** If it exists **under the parent's written rules**, it is a **unit or wing of the parent** (belonging under D-3; its committees act under the parent's authority). If it has **its own written rules adopted by its own members** (D-97), it is a **separate Organisation**, with its own registry, members and governance; **PublicDigit gives the other organisation no governing power over it** (BR-13a), and their data stay separate. Each case is determined from the organisations' own documents; nothing is hard-coded. Where the documents are not on file (e.g. NRNA), the classification is **UNKNOWN**, never assumed. Answers ODA-E-1. | direct, 2026-11-10: "C", the answer to the question "A, B or C?" (A always a unit; B always a separate organisation; C decided by where its authority comes from) |

### 11.34 Decision D-100 (the meaning of "Organisation"; ODA-M-2)

| # | Decision | Provenance |
|---|---|---|
| D-100 | **Definition.** "An Organisation is a self-governing, membership-based collective body (a political party, association, union or federation of such bodies) with its own identity and purpose, governed by written rules: either a constitution or another rules document formally adopted by a recorded decision. It conducts its internal affairs through the organs and office holders authorised under those rules, subject to applicable law and other binding external rules." **Federation note:** "A federation is in scope where its members take part as natural persons, directly or as delegates. Membership of organisations in a federation is not modelled now (BR-13a)." **Explanatory principles (unchanged from ODA-01 §3.1 and D-99):** identity persists through changes of name, structure, rules, leadership and status; it does not depend on PublicDigit, and its authority is independent of the software; Membership, Governance, Election and other capabilities serve it, none constitutes it; a platform record is not an Organisation and tenancy is not part of the definition; sections are classified under D-99. "Subject to applicable law" qualifies the organisation's conduct; it is not a PublicDigit promise to interpret law. Consolidates D-97, D-98, D-99 and Decision A; answers ODA-M-2. The vocabulary question O-14 is otherwise unchanged. | direct, 2026-11-10: "Refined + federation note (Recommended)", the answer to the question "Which version do you accept?" |

### 11.35 Decision D-101 (ownership of affiliation records and the person profile; INV-AFF-1 / BR-9, ownership part)

| # | Decision | Provenance |
|---|---|---|
| D-101 | **Each organisation owns its affiliation records** (a person's association with that organisation, in a capacity: User, Member, Worker, Guest, voter) **and its own record of each person** (the organisation-local person profile: name, contact details, address as supplied, with its components and resolution). They are kept within that organisation and never disclosed to another organisation (XD-3 §2 items 3 to 5). **The sign-in discovery mechanism is not decided here:** it is left to Identity's tactical design, within XD-3's conditions C-1 to C-5, once its feasibility has been evaluated; **no mechanism is foreclosed** (the stored minimal mapping L1 and the keyed derivation L2 both remain open). Answers the ownership part of BR-9 and of INV-AFF-1; INV-AFF-1's stricter "no persisted central register" wording is **not adopted** and remains a proposal tied to the mechanism. **Settles address ownership** (previously a recommendation in the Geography baseline §2a and §C.2): the organisation-local person profile, within Organisation. Membership does not own it (staff and guests have addresses, V-54). D-79 and D-80 (an address never establishes belonging) are unchanged. | direct, 2026-11-10: "B", the answer to the question "A, B or C?" (A adopt INV-AFF-1 as worded; B decide ownership now, mechanism later; C leave it open) |

### 11.36 Decision D-102 (Identity's responsibility boundary: account lifecycle and authentication; authorisation stays with each owning context)

| # | Decision | Provenance |
|---|---|---|
| D-102 | **Identity establishes and manages the trusted relationship between a human Person, their PublicDigit Account and the authenticated session.** It owns: registration and Account creation; **verification of the login address** (the credential; contact addresses stay in the organisation's own person profile, D-101); authentication and login; password reset and recovery (recovery without the login address remains open, P-I3); Account suspension and lifecycle (R-XD3c-1…5); session management; connecting an existing Person to an Account through an organisation-issued claim (D-75); and the sign-in **discovery mechanism** (still undecided, D-101). **The application/presentation layer orchestrates the registration and sign-in screens but must not implement Identity's business rules.** **Identity is not the permission authority:** access to an organisation's workspace follows that organisation's rules; membership is Membership's; belonging is Organisation's; election eligibility is Election's; ballots are Voting's (VO-1); official authority is Governance's. Selecting an organisation sets a working context and grants nothing. Account creation never creates an affiliation or a Membership (D-100, D-101). Registration without a claim may exist; its journey is still to be designed. No separate bounded context for registration. Authentication technology (Laravel today; Keycloak or another provider possible later behind a port) does not change this boundary. | via paste, accepted: the Principal DDD Architect's notes of 2026-11-10 ("Identity … should not own all authorisation decisions"; "record this as an accepted working architectural direction … not yet a ratified architecture decision"), accepted by the Principal ("I accept the recommendations written in the document"). Recorded with two precisions by the recorder: "e-mail verification" read as login-address verification; "organisation discovery and selection" split into Identity's discovery mechanism and a session working context. |

### 11.37 Decisions D-103 … D-105 (Organisation baseline coherence: B-2, B-3, B-1 with B-4)

| # | Decision | Provenance |
|---|---|---|
| D-103 | **The affiliation capacity "Member" reflects Membership's facts; it never establishes membership.** An organisation cannot make a person a formal member by recording an affiliation. Whether, and since when, a person is a member is stated only by Membership (RAT), which Organisation consumes through the ratified CR-01 contract (C1 `MembershipCoverageResolved`, C2 `CoverageKnownAt`; D-73, D-77). One source of membership truth. D-101's list of capacities is unchanged; this ruling fixes what "Member" means in it. | via paste, accepted: coherence review 2026-11-10 decision B-2, option (a) "reflection", recommended in the Principal DDD Architect's note of 2026-11-10 ("accept B-1, B-2 option A, B-3 and B-4"), accepted by the Principal ("I accept the recommendations written in the document") |
| D-104 | **Workspace access is a distinct business fact, owned by the Organisation:** granted under the organisation's own rules, technically enforced by Authorization (which owns no business-domain truth). It is not implied by an Account, by sign-in, by selecting a working organisation, by an affiliation or by Membership, and it can be withdrawn without changing any of those (D-100, D-102). | as D-103 (decision B-3) |
| D-105 | **(B-1)** The Organisation strategic baseline is corrected before its acceptance decision: it cites the ratified Membership → Organisation contract (CR-01 C1/C2) instead of describing that contract as absent or provisional; it distinguishes **Membership time coverage** (Membership's term) from **unit coverage** (the territory a unit serves, D-80); it states D-103 and D-104. **(B-4)** The Principal rulings D-79, D-80, D-97 … D-105 remain **separate decision acts**, referenced by the baseline; accepting the baseline does not re-ratify or absorb them. | as D-103 (decisions B-1 and B-4) |

### 11.38 Decision D-106 (Organisation strategic baseline accepted)

| # | Decision | Provenance |
|---|---|---|
| D-106 | **The Organisation strategic architecture (baseline v1.0, revision 2c, §13: eight architectural conclusions) is accepted.** D-79, D-80 and D-97 … D-105 remain separate acts (Decision B; D-105 B-4). Working decisions D-1 … D-30, the §8.3 working model, BR-10, BR-11 and D-102 remain provisional. No tactical design fixed; no implementation authorised. Act: `2026-11-10-organisation-strategic-baseline-acceptance-act.md`. | direct, 2026-11-10: Decision A "Accept (Recommended)", Decision B "Keep as separate acts (Recommended)", confirmed for revision 2c: "Yes, 2c; record it here" |

### 11.39 Decisions D-107 … D-110 (people register: O-1, O-2, O-3; one registration)

| # | Decision | Provenance |
|---|---|---|
| D-107 | **(O-1) Registration creates an Account only, and no affiliation of any kind.** The bootstrap PublicDigit record is platform infrastructure (D-100) and holds **no affiliations**; platform welcome, demo and onboarding are platform features, not organisational relationships. **Supersedes the "User affiliation" parts of BR-2, BR-8 and BR-12** (approved 2026-11-01/02): BR-2 and BR-8 are re-read as "a person who registers becomes a registered user of PublicDigit, i.e. holds an Account"; BR-12's statement that registrants are **not** affiliated with the operator organisation stands; its clause that the bootstrap holds "the User affiliation created at registration" is superseded. The texts of BR-2, BR-8, BR-12 are not rewritten (an amendment note is appended to their record). The accepted Organisation baseline (D-106) lists BR-2, BR-8, BR-12 among approved rules; this ruling governs where they conflict. | via paste, accepted: Principal DDD Architect's note of 2026-11-10, §8 "O-1: A — Account creation only; no affiliation", accepted by the Principal ("I accept the recommendations written in the document") |
| D-108 | **(O-2) "User" is not a standard affiliation capacity of an Organisation.** A person can be in an organisation's register with no capacity at all. Workspace access is its own fact (D-104). A login account is never a reason for an affiliation. An organisation's own rules may later name additional relationships, recorded explicitly (organisation-specific capacities remain UNKNOWN until statutes are on file). Narrows D-101's example list of capacities by removing "User". | as D-107 ("O-2: Drop as a standard affiliation capacity") |
| D-109 | **(O-3) In election-only organisations, the voter-related relationship is the Organisation's record** (an affiliation in the capacity "voter", in the organisation's own people register), **and Election consumes it as an input.** Being recorded as a voter **never** creates eligibility or entitlement: Election alone decides the electorate, eligibility and entitlement at τ, and Voting enforces ballot rules (RAT boundary; VO-1). | as D-107 ("O-3: A — Organisation records voter-related relationship; Election decides entitlement") |
| D-110 | **One registration, one Account, many organisations.** A person registers once with PublicDigit, verifies one login address and holds one Account (XD-3: zero or one Account per Person, RAT), and maintains relationships with several organisations through it. **Registration and authentication are never repeated per organisation.** Each organisation independently owns its person record, profile, affiliations and workspace-access decisions; connecting the Account to an organisation's record follows Identity's claim process (mechanism open, P-I1). Not a guarantee of uniqueness: because matching by e-mail or name is forbidden (D-75), a duplicate registration can occur and is resolved only by Identity's explicit act (C-5). | via paste, accepted: the Principal DDD Architect's note of 2026-11-10 ("one registration and one account, with multiple independently managed organisational relationships"), accepted by the Principal; uniqueness caveat added by the recorder from D-75/C-5 |

### 11.40 Decision D-111 (single platform identity, independent organisational data ownership)

| # | Decision | Provenance |
|---|---|---|
| D-111 | **Single platform identity, independent organisational data ownership.** A human registers once on PublicDigit and holds one platform Account (D-110; XD-3 0..1). **Identity** owns the platform identity: the canonical Person, organisation-scoped `PersonRef` issuance and resolution, the Account, login-address verification, authentication, sessions, the account lifecycle, claims and the discovery mechanism (XD-3, RAT; D-102). **Each Organisation's business data belongs to that organisation**: its people records and profiles, affiliations and voter-related relationships, workspace-access decisions, its membership records, its election records and its finance records and transactions. No other organisation sees them, and PublicDigit does not become their owner by providing the login. **Precisions (recorder):** (1) "belongs to the organisation" is **data ownership and isolation**; the bounded contexts that hold the rules stay as they are, each one context applied per organisation: Membership owns membership truth (RAT), Election owns the electorate, eligibility and entitlement (RAT boundary; the organisation's voter relationship is its input, D-109), Finance owns payment and settlement (RAT), Organisation owns people records, affiliation and access (D-101, D-104). (2) **Logical** separation is the invariant; whether an organisation's data (including Finance) sits in a **separate physical database** is the open tenancy decision (D-1 option C candidate; HD-8), not decided here. (3) Identity's minimised discovery information (C-4, mechanism open) is platform access infrastructure, not ownership of organisational records. | via paste, accepted: Principal DDD Architect's note of 2026-11-10 ("Agreed. This is now an accepted working architecture direction (WD)"; invariant "Single Platform Identity, Independent Organisational Data Ownership"), presented by the Principal; precisions (1)–(3) added by the recorder against XD-3 (RAT), the Membership act (RAT) and the open tenancy decision |

### 11.41 Decision D-112 (amendment note A-1 to the accepted Organisation baseline)

| # | Decision | Provenance |
|---|---|---|
| D-112 | **An append-only amendment note A-1 is added to the accepted Organisation strategic baseline** (`docs/publicdigit/architecture/reviews/2026-11-10-organisation-strategic-baseline-v1.0.md`): it names the statements whose reading changed under **D-107** (registration creates an Account only; the "User affiliation" parts of BR-2, BR-8 and BR-12 superseded) and **D-108** ("User" is not a standard affiliation capacity), states the current reading, and leaves the accepted text unchanged. **D-106 stays accepted**; the note is a separate act. | direct, 2026-11-10: "Approve the note (Recommended)", the answer to the question "Approve an append-only amendment note to the accepted Organisation baseline (D-106)?" |

### 11.42 Decision D-113 (P1 / P-I1 / K4: identity scope; reference at import, Person at claim)

| # | Decision | Provenance |
|---|---|---|
| D-113 | **(R2b)** **PublicDigit's canonical Person represents people who have registered.** When an organisation records someone who has not registered, **Identity issues that organisation's opaque `PersonRef` without creating a Person.** When the person registers and **validly claims** the record (an **organisation-issued one-time claim code** plus a **verified login address**; **possession of a `PersonRef` proves nothing**), Identity **binds** the reference to their Person. **Binding is not a merge.** **At most one of an organisation's references may be bound to one Person**; a second is refused and reported to that organisation. **Clarifies two accepted texts, without editing them:** (1) the Principal's import clarification of 2026-11-01 (XD-3b §1) and **BR-10**: no Person is created at import; the reference is still issued at import; (2) **XD-3b §2a**: the claim code is tied to the organisation's `PersonRef`, not to a `PersonId`. **Answers K4 and P-I1.** Unchanged and still open: the issuance and discovery mechanism (L1 / L2, P-I2), merge policy beyond "binding is not a merge" (C-5), legal questions (OQ-3a-1 and others). Ratified Membership, Election and Finance are unchanged. Brief: `docs/publicdigit/architecture/reviews/2026-11-10-p1-identity-scope-decision-brief.md` (§11, §12). | direct, 2026-11-10: "R2b, accept (Recommended)", the answer to the P1 question stating the proposition and both clarifications |

### 11.43 Decision D-114 (no effective member without a unit: the root unit by default; §50.12 of the model document)

| # | Decision | Provenance |
|---|---|---|
| D-114 | **Every effective member belongs to a geographic unit on every date. Where no lower unit applies, that unit is the organisation's root unit** (the top unit, whose organ is the Highest Committee or its equivalent; members belong to the unit, not to the committee, PO-DR07-01). **An organisation may start with only its root unit; all members then belong to it.** When a lower unit is created (for example province X), **members move down to it only on a basis under D-79**: an allocation in the creating decision or a later placement act, **or** a residence rule the organisation's written rules expressly adopt, recorded as the basis; **an address alone never moves anyone (D-80)**. **Members not moved stay where they are** (for example, in province Y, members not allocated to its new districts D1 and D2 stay in Y; members of no province stay in the root unit). The same applies at every level. This answers §50.12 of the 2026-11-08 model document **neither as A nor as B: there is always a unit, because the root unit always exists**; an organisation that admits members "centrally" admits them into its root unit. Not decided here: how many geographic belongings a member may hold (the organisation's rules; V-24 [PK]); wings and other capacities. | direct, 2026-11-10: "yes but the effective member is associated to upper unit in that case. Suppose an organication can only have first the highest committee. All mebmers are assocaited with that highest committee. Two months later, a province X make an unit and province committee. All members related to that province X are under that province X and the rest member still stay under the highest committeee. … in the third month The provoince Y creates its District D1 and D2. all members related to D1 are under D1, all members related to D2 are under D2. but the rest member of province Y are still under Y." **Recorder's reading** (stated to the Principal): "related to" is read under D-79 and D-80 (allocation act or adopted residence rule; never an address alone); "under the highest committee" is read as belonging to the root unit |

### 11.44 Decision D-115 (working direction: default authority for geographical allocation within a province)

| # | Decision | Provenance |
|---|---|---|
| D-115 | **WD (working direction, not a constitutional rule).** **A province's committee is the default authority for deciding geographical allocation within that province, unless the highest committee decides differently.** It applies **where the organisation's written rules do not settle the competence**; where they do, the rules govern (D-97, D-106). A decision of the highest committee on the same scope prevails over the province committee's. Modelled as a default, never assumed regardless of the written rules. Also recorded with it (same source): **closing an organisational unit is a governed structural transition** whose coverage, dependent allocations and member belongings are reassessed and resolved, never a deletion; historical records stay available. | via paste, accepted: the Principal DDD Architect's notes of 2026-11-10 ("Province Y's Committee is the default authority for deciding geographical allocation within Province Y, unless the highest committee decides differently"; "Model this as a default authority arrangement, not as a universal constitutional rule"; the reverse-lifecycle section), accepted by the Principal ("I accept the recommendations written in the document") |

### 11.45 Decisions D-116 and D-117 (allocation rules versus individual decisions; effect on existing members)

| # | Decision | Provenance |
|---|---|---|
| D-116 | **(Q-1, option a)** Default where the organisation's written rules are silent: **an individual exception** (an act that expressly places a member **notwithstanding the allocation rules**) **prevails over a general allocation rule while it stands.** It ends by an act ending it, a later decision for that member, a later decision of an equal or higher authority that **expressly addresses it**, or the closure of its destination (the member then re-derives by the rules and is flagged). **An ordinary placement** (an allocation, a transfer, an admission naming a unit; D-79) **is a floor:** the rules may still place the member further down. | direct, 2026-11-10: "(a) Exception wins (Recommended)" |
| D-117 | **(Q-2, option a)** **A new allocation rule applies to all qualifying members, existing and future, from its effective date**; nothing changes before that date (no retroactive effect); valid exceptions under D-116 remain. | direct, 2026-11-10: "(a) All members from its date (Recommended)" |

### 11.46 Decisions D-118 … D-121 (answers to IR-OTD-01 H-1, H-2 with M-1, H-4, M-5)

| # | Decision | Provenance |
|---|---|---|
| D-118 | **(H-1)** Platform default: **one geographic member belonging per member per date**; wing belongings and staff, guest or other non-member capacities are additional. An organisation's written rules may allow more. | direct, 2026-11-10: "One by default (Recommended)" |
| D-119 | **(H-2, M-1)** **A higher body's decision prevails over a lower body's on the same scope, whatever their order**; a lower body's later act cannot undo it. **An exception may be granted only by the authority of the rule it overrides, or a higher one.** **An area allocation targets only a direct child of its scope;** a higher body overrides a lower scope's rule **by deciding within that scope** (D-115), never by a rule that jumps past it. The organisation's written rules may provide otherwise. | direct, 2026-11-10: "Higher prevails; override in scope (Recommended)" |
| D-120 | **(H-4)** **An organisation has its root unit for as long as it has effective members:** the root is established before the first admission and **cannot be closed while any membership coverage exists**. Dissolving the whole organisation is a separate act, not a unit closure. | direct, 2026-11-10: "Yes, root required (Recommended)" |
| D-121 | **(M-5)** **"Awaiting placement" means only that no rule or act places the member** (they sit in the fallback unit). Members whose new unit the rules determine after a closure receive a separate **"moved by closure: review"** notice, not the flag. | direct, 2026-11-10: "Only unanswered cases (Recommended)" |

### 11.47 Decision D-122 (D-118 confirmed; no silent displacement by a new root)

| # | Decision | Provenance |
|---|---|---|
| D-122 | **(1) D-118 stands** (one geographic member unit per member per date by default; an organisation's written rules may allow more), confirmed after the Principal DDD Architect recommended replacing it with "no platform default". **(2) When an organisation inserts a new top unit above its existing root, members whose effective unit is the old root without a recorded placement stay with the old root** (now a child unit) **unless the restructuring decision moves them**; no silent displacement. The notice for members whose unit the rules re-determine after a closure (D-121) is named **`PlacementReviewNeeded`**. | direct, 2026-11-10: "Keep D-118 (one by default)"; "Stay unless decided (Recommended)" |

### 11.48 Decisions D-123 … D-135 (strategic baseline closure: Election entitlement, people register, fees)

Source: `docs/publicdigit/architecture/reviews/2026-11-10-principal-strategic-baseline-decision-paper.md` (Decisions 1–9; wording there governs where this summary is shorter). All are **working directions (WD)**, not ratified. Provenance quotes the Principal's selected answer, given directly in session on 2026-11-10.

| # | Decision | Provenance |
|---|---|---|
| D-123 | **(R-ID′, voting channels)** **Entitlement does not depend on an Account.** Election decides entitlement on the organisation's electorate entry. A right is issued through a **channel the organisation's rules authorise for that election**: by default online to a Person **bound by claim** to the entry's reference (D-113); where authorised, another channel (for example a one-time credential to contact details the organisation has verified, or in-person issuance by the election committee). **Each electorate entry receives at most one right across all channels**, and each claimed Person at most one. Before opening, the election committee is shown the number of entitled entries without a claimed Person; the result reports "entitled, no right issued". Postal or paper voting is out of scope (UNKNOWN). | direct, 2026-11-10: "Channels by rules (Recommended)" |
| D-124 | **(P4, duplicates after an Identity merge)** Two of an organisation's entries resolving to one Person after an Identity merge are **one voter**. Same races: one right. Different races: **that person's whole right is held** until the organisation names the governing entry, then released; unresolved at close means no vote, recorded. Archived or pending entries are not in the electorate. A disputed merge follows Identity's answer at issuance; reversal after voting goes to Contestation. **No whole-election block.** The number of held rights is published. **Guarantee wording:** "At most one right per electorate entry, and per canonical Person where entries are claimed; duplicate Persons are handled once Identity has merged them. PublicDigit does not guarantee one right per human while duplicates remain undetected." The organisation may merge its own records under its rules (IR-OPR-01 F-8). | direct, 2026-11-10: "Accept as written (Recommended)" |
| D-125 | **(E-3′a, electoral divisions)** An organisation may define **electoral division schemes** and assign the people it records (its register entry, by `PersonRef`) to divisions, by individual act, authorised import or adopted residence rule, **never by an address or an organisation area alone** (D-79, D-80, D-82). Assignments have effective periods and a recorded basis, and **grant no organisational belonging, rights, forum, audience or authority**. Election reads them as at its cut-off, as known then (Organisation → Election contract, to be added). A post district is a set of units or a set of divisions. Without an assignment, no regional race from that scheme unless the rules provide a fallback assignment. Applies to membership-mode and election-only organisations; independent of Membership and of the voter relationship. Accepted in principle; used where an organisation's rules need it. | direct, 2026-11-10: "Accept in principle (Recommended)" |
| D-126 | **(E-3′b)** A second division assignment **in the same scheme** for the same date is **refused when assigned, unless the organisation's written rules allow it**; where allowed, D-127 governs at election time. | direct, 2026-11-10: "Refused unless rules allow (Recommended)" |
| D-127 | **(E-4′, overlaps)** A genuine overlap exists only where a voter qualifies for races filling seats of **the same organ through alternative constituencies** and the written rules do not say whether that is allowed. Nested districts and races for different organs are not overlaps. **Only the affected races** are held until the authority the rules name decides (D-65 if none); other races proceed if the election committee so decides. No default entitlement is invented. | direct, 2026-11-10: "Hold affected races (Recommended)" |
| D-128 | **(E-5′, secrecy)** PublicDigit **describes each race's secrecy layer by layer** (stored-data unlinkability; secrecy while voting; inference from published results; its own claims; the organisation's constitutional requirement) and **never as more than holds**. A race below the organisation's minimum opens only on a recorded decision of the authority the written rules name; **no operational decision overrides a written secret-ballot requirement**. No platform-wide number. | direct, 2026-11-10: "Accept (Recommended)" |
| D-129 | **(P2, archiving; M1)** A register entry may be archived **only when no current relationship remains**; the "Member" capacity reflecting an active Membership (D-103) counts. Archiving **never** ends Membership, retires a `PersonRef`, ends an affiliation or withdraws access by itself; each is its owner's separate act. New relationships on an archived entry are refused. Unarchiving is allowed, forward-only. Supersedes the cascade in people-register design rev. 3 (to be corrected in rev. 4). | direct, 2026-11-10: "Only if nothing active (Recommended)" |
| D-130 | **(P3, capacities)** Worker and Guest relationships may overlap, each with its own description. **At most one active standing voter relationship per register entry.** No capacity implies another; unit capacities, offices (Governance) and workspace access (D-104) are separate facts; **no employment model**. The rules may add limits. | direct, 2026-11-10: "Accept (Recommended)" |
| D-131 | **(P5, P6)** **P5:** election-only organisations keep a **standing voter relationship** (D-109): not Membership, not entitlement, not the carrier of a division. **P6:** the stages recorded, reference issued, claimed, voter relationship confirmed, entitled at T, right issued are never merged; **pending is never a voter** (shown to the committee as a count); the row key is the organisation's own identifier, otherwise file plus row as **an import occurrence only**; re-import applies corrections with the import as basis; **omission never archives**; **an import never creates an Account** (D-107). | direct, 2026-11-10: "Accept (Recommended)" |
| D-132 | **(G-1, fees and voting)** PublicDigit supports **both** arrangements, as the written rules determine. **A:** arrears change Membership status only by Membership's own act on Finance evidence; Election uses C4 unchanged (needs the separate ARB act on the FeePaid direction between Finance and Membership). **B:** Membership continues; Election obtains a **Finance settlement fact for the rule's fee period, as known at its cut-off**, and applies the rule (Finance → Election contract, to be added). **No payment predicate in C4.** A disputed or indeterminate fact with silent rules **holds** the affected right; it is never assumed. | direct, 2026-11-10: "Support both (Recommended)" |
| D-133 | **(E-1, E-2)** **E-1:** a central account field (`users.region` or any other) never determines a voter's regional ballot; Election decides from the organisation's facts at its cut-off. **E-2:** each regional post has a post district defined by Election per election (units or divisions, D-125); the voter's regional ballot is fixed at cut-off T (τ = T) and kept in the snapshot; **display, preview, right issuance and final-cast validation use that one decision**. | direct, 2026-11-10: "Accept all three (Recommended)" |
| D-134 | **(E-6′, regional candidacy)** Whether a candidate for a regional post must belong to its district (unit or division) is the organisation's rule (Governance criteria, R-6a; Election applies). Where it applies, Election checks at the time the rule names, **by default the nomination cut-off**. A later change is reported to the election committee, which decides under the rules; after the ballot is fixed, Contestation (D-71). **No automatic removal**; no platform limit on standing in several districts. | as D-133 |
| D-135 | **(P7(a), confirmation, not a new rule)** D-107 and D-113 **apply to every current and legacy flow**. The legacy voter import's silent e-mail linking and its account creation (`app/Services/VoterImportService.php:268-278`; PBDIGIT-341) contradict them. **Release condition:** the people register's first capability goes live only after containment. Authorising the containment work is a separate act. | direct, 2026-11-10: "Confirm (Recommended)" |

### 11.49 Decision D-136 (nested areas: authority before specificity)

| # | Decision | Provenance |
|---|---|---|
| D-136 | **A higher body's allocation governs every area it covers, including contained areas, whatever the order.** A lower body cannot narrow or carve out part of it by a more specific allocation, **unless the organisation's written rules expressly give the lower body that competence** (an identifiable provision). **Where that competence is unknown or not established, the lower body's conflicting allocation does not take effect: it is refused and reported.** **Among allocations of equal authority, the most specific area wins.** Applies D-119 to nested areas (IR-OTD-01-C2 item 2). | direct, 2026-11-10: "Accept authority-first (Recommended)", the answer to the question stating this rule |

### 11.50 Decisions D-137 … D-139 (amendments to D-123, D-124, D-131 after the final validation)

*Numbering note: these were authorised as "D-136 … D-138"; a parallel session had already recorded D-136 (§11.49, nested areas), so they are recorded as D-137 … D-139 with unchanged content.*

Source: `docs/publicdigit/architecture/reviews/2026-11-10-strategic-decision-paper-final-validation.md` (B-1…B-4). Each **amends** the named entry; the earlier entry and its provenance stand unchanged and are read together with the amendment. **Working directions (WD)**, not ratified. Recording authorised by the Principal: "Authorise recording (Recommended)".

| # | Decision | Provenance |
|---|---|---|
| D-137 | **(amends D-123; B-1)** Every authorised voting channel states its **assurance model**: the evidence it relies on, who verifies it, and how issuance is recorded. A code delivered to an e-mail address or telephone number **proves control of that contact only**, and PublicDigit says so; the organisation records how it verified the contact. In-person issuance requires the issuer's identity-document check and, **by default, a second authorised member as witness**; the organisation's written rules may waive the witness, in which case the issuance record and the election's published assurance state **"single issuer"**. One issuance authorisation per electorate entry whatever the channel; a disputed authorisation is held. Issuance authorisation, blind credential and ballot remain separate; the ballot is submitted online and anonymously. | direct, 2026-11-10: "Witness unless rules waive (Recommended)" |
| D-138 | **(amends D-124; B-2 and B-4)** The electorate snapshot fixed at cut-off T is **never changed by later identity knowledge**. At issuance, "at most one right per claimed Person" applies using **Identity's binding as known at issuance**. Entries known to be one Person **with identical races receive one right, recorded against the duplicate case, without the platform choosing an entry**; with different races the right is held until the organisation names the governing entry. **An issued blind credential cannot be revoked individually**; duplicates found afterwards are recorded and may be contested (D-71) without identifying any ballot. The organisation checks its own register for likely duplicates before issuance using only its own data; PublicDigit may flag, never declares, sameness; Identity alone merges Persons; the organisation alone resolves its entries. **Guarantee:** at most one issuance authorisation per electorate entry across channels and at most one right per claimed Person; **no guarantee of one right per human while duplicate entries or Persons remain undetected.** | direct, 2026-11-10: "One right, no entry chosen (Recommended)" |
| D-139 | **(amends D-131; B-3)** The stages depend on the organisation's mode. **Membership mode:** register entry → `PersonRef` → claim (only for the claimed channel) → **Membership's own facts** (an import never creates Membership) → entitled at T (C4 at τ = T, plus unit or division) → issuance through an authorised channel. **Election-only mode:** register entry → `PersonRef` → claim (as above) → **standing voter relationship confirmed** ("pending" is never a voter) → entitled at T (voter relationship at τ, plus unit or division) → issuance. **Claiming is a channel requirement, never a condition of entitlement.** No import creates an Account, a Membership or a right. | direct, 2026-11-10: "Accept (Recommended)" |

### 11.51 Decision D-140 (an overridden lower allocation resumes when the higher one ends)

| # | Decision | Provenance |
|---|---|---|
| D-140 | **A lower body's allocation that a higher body's allocation overrides (D-119, D-136) is not ended, only without effect while the higher allocation stands.** **When the higher allocation ends** (removed, superseded, or lapsed because its destination closed), **the lower allocation applies again from that date**, and every member whose unit changes as a result receives a **`PlacementReviewNeeded`** notice (D-122). An allocation **refused at adoption** was never effective and never applies. | direct, 2026-11-10: "Resumes, with review (Recommended)", the answer to the question on suspended allocations |

### 11.52 Decisions D-141 … D-143 (strategic closure: F-1 reading, DR-07b closure, O-14 vocabulary)

Source: `docs/publicdigit/architecture/reviews/2026-11-10-strategic-baseline-consolidation-review.md` §7 (F-1, F-4). **Working directions (WD)**, not ratified. Recording authorised by the Principal: "Record D-140…D-142 (Recommended)". *Numbering note: authorised as D-140 … D-142; a parallel session had already recorded D-140 (§11.51), so they are recorded as D-141 … D-143 with unchanged content.*

| # | Decision | Provenance |
|---|---|---|
| D-141 | **(F-1, interpretation)** The ratified Membership text "Election-Only → ImportedVoterRegistry … does not require Membership" (ratification act §12) decides that **election-only voting needs no Membership** and that **Election's own architecture governs**; **it does not assign ownership of the registry**. Under D-109 and D-139, Organisation owns the standing voter relationship and Election consumes it to build each election's electorate; Election owns its per-election electorate entry ("ElectionMembership", act §11). **The ratified text is unchanged; no ownership moves.** | direct, 2026-11-10: "Confirm the reading (Recommended)" |
| D-142 | **(DR-07b, closure)** Ownership of unit belonging is **formally settled by CR-01 C0 (D-73)**: "Organisation owns organisational structure and person-to-unit belonging". D-3 is thereby formalised; **DR-07b's ownership question is closed.** The disposition of the legacy `CommitteeAssociation` is a tactical matter for Organisation and Membership. | direct, 2026-11-10: "Confirm closed by C0 (Recommended)" |
| D-143 | **(O-14, closure with glossary note)** **Member:** a Membership fact (Organisation's "Member" capacity reflects it, D-103). **Role:** an affiliation capacity (D-101, D-130), a unit capacity where the rules recognise it (V-33), or a Governance office held for a term; never interchangeable; no "User" capacity (D-108). **Observer:** a unit capacity. **"ElectionMembership"** (ratified, act §11) means **an entry in one election's electorate**, not Membership; new texts say **"electorate entry"**, with ElectionMembership as its synonym. | direct, 2026-11-10: "Close with glossary note (Recommended)" |

### 11.53 Decision D-144 (DR-07a: Governance owns committees)

Source: `docs/publicdigit/architecture/reviews/2026-11-10-dr07a-committee-ownership-decision-brief.md`; full paper `docs/publicdigit/reviews/2026-11-02-governance-dr07-committee-ownership-decision-paper.md` (option A, §8, §13).

| # | Decision | Provenance |
|---|---|---|
| D-144 | **ARB act (D-94; the Principal as PO, Membership owner and ARB chief).** **DR-07a decided: option A, with B as the cutover mechanism.** **Governance owns committees (organs), their positions, appointments and terms of office**; Membership supplies membership facts only; Organisation supplies the unit a committee serves (D-106, D-142). **ADR-0001's location clause is superseded; its CQRS principle stays.** The existing Membership committee code is **frozen as a behavioural reference** until a Governance model reaches parity, then retired; the Governance stub write path (`api/v1/governance/committees/{id}/members`) is recorded as a gap. **Not decided:** migration, code or schema changes (each separately authorised; the M-1 … M-5 independent review gates migration); committee powers' content (written rules, O-8 … O-10); classification of existing `committees` rows (O-16); `CommitteeAssociation` (D-142: Organisation and Membership). | direct, 2026-11-10: "A, Governance owns (Recommended)" |

### 11.54 Decision D-145 (a committee ends with its unit when nothing else is said)

Source: `docs/publicdigit/architecture/reviews/2026-11-10-governance-committee-discovery-gap-analysis.md` §3 G-2.

| # | Decision | Provenance |
|---|---|---|
| D-145 | **When a unit ends** (dissolved, divided, merged or absorbed) **and neither the deciding act nor the organisation's written rules say what happens to its committee, the committee ends on the unit's end date:** its terms of office and delegations end, mandates are revoked, and pending matters pass to a **named successor committee, otherwise lapse**. **The Highest Committee is competent for the area until a new committee is established.** The deciding act or the written rules may provide otherwise (V-48, V-50, V-58). Affected committees, terms and delegations appear in the closure impact report. | direct, 2026-11-10: "Ends with its unit (Recommended)" |

### 11.55 Decision D-146 (minimum product package)

| # | Decision | Provenance |
|---|---|---|
| D-146 | **The minimum package PublicDigit offers is: Membership, Newsletter and Membership Forum.** Product scope only: it changes no ownership, ratification or earlier ruling. Contexts needed for it: Membership (RAT), Communication (newsletter; D-57 … D-61), Deliberation (forum; D-50 … D-56), and the parts of Organisation, Governance and Identity these depend on. Election and Voting are outside the minimum package. | direct, 2026-11-10: "my minimum package to offer is now : membership , newsletter and membership forum" |

### 11.56 Decision D-147 (structure in the first release)

| # | Decision | Provenance |
|---|---|---|
| D-147 | **The first release of the minimum package (D-146) supports organisational units and placement of members by individual act** (D-79), every member belonging to the top unit by default (D-114). Unit forums and unit-targeted newsletters work on that basis. **Area allocation rules (§51) and the use of Reference Geography come in a later release**; their designs stand unchanged. Release scope only; no ruling changes. | direct, 2026-11-10: "Units, placement by act (Recommended)" |

### 11.57 Decision D-148 (bootstrap: founding registrar by act)

Source: `docs/publicdigit/reviews/2026-11-10-governance-thin-slice-minimum-package.md` §8 OQ-1.

| # | Decision | Provenance |
|---|---|---|
| D-148 | **When an organisation joins PublicDigit, it submits its written rules (statutes) and a decision of its competent body naming a registrar.** The registrar records the organisation's current committees and office holders **from evidence** (e.g. the last congress or election minutes). **Every such entry is marked "recorded from evidence" and can be challenged.** The platform only checks that the documents exist; **it creates no authority** (D-1a). The registrar's recording authority comes from the organisation's decision (V-59), and recording is not deciding (G-6). | direct, 2026-11-10: "Founding registrar by act (Recommended)" |

### 11.58 Decisions D-149, D-150 (admission and moderation when the rules are silent)

Source: `docs/publicdigit/reviews/2026-11-10-governance-thin-slice-minimum-package.md` §8 OQ-2, OQ-3.

| # | Decision | Provenance |
|---|---|---|
| D-149 | **When an organisation's filed rules do not say who admits members, nobody may approve membership applications until a competent committee decides, at a sitting, which body or office admits members** (as D-58 for newsletters). Applications wait as pending; **admission authority is never assumed or inferred.** | direct, 2026-11-10: "Nobody until designated (Recommended)" |
| D-150 | **A forum for which no moderator is designated (for it, or for a containing forum where the rules allow) is read-only:** members can read it; **posting opens once a competent committee designates a moderator covering it at a sitting.** No unmoderated posting; no assumed moderator. | direct, 2026-11-10: "Read-only until moderated (Recommended)" |

### 11.59 Decisions D-151, D-152 (newsletter opt-out; forum access by unit level)

Source: `docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md` §6 and the Principal's statement on forum access.

| # | Decision | Provenance |
|---|---|---|
| D-151 | **Members may opt out of any newsletter series, per series, and re-subscribe later.** Formal notices (e.g. convocations) are not affected. Editors see how many opted out, never who. *[LQ] Counsel to confirm the legal basis for sending newsletters to members.* | direct, 2026-11-10: "Yes, per series (Recommended)" |
| D-152 | **Forum access follows the organisation's unit levels:** a unit's forum is accessible to the members belonging to that unit **or any unit below it**. A ward forum is for that ward's members; a district forum for all members within the district; the top unit's forum for all members. **Confirms the D-56 default** (a member reads their own unit's forum and those above it), stated from the forum's side. Levels are the organisation's units (D-147), not the official map. Committees' own forums stay confidential to their office holders (D-56). | direct, 2026-11-10: "Forum access is based on the geographic level. e.g. only ward members can access the ward forum. district level forum can be accessed by all members within the district . etc highest committee forum is accessed by all members." |

### 11.60 Decision D-153 (who writes in a forum when the rules are silent)

| # | Decision | Provenance |
|---|---|---|
| D-153 | **When the organisation's rules are silent, the members with membership coverage in a forum's scope (D-152) may write in it; pending applicants, workers and guests may read where they belong but not write.** Suspension is not applied in release 1, because the ratified Membership contract does not supply it to Organisation or Deliberation. Applying it later needs a Membership change request (ARB act). The organisation's rules may provide otherwise. | direct, 2026-11-10: "Effective members only (Recommended)" |

### 11.61 Decision D-154 (units and placement when the rules are silent)

Source: `docs/publicdigit/architecture/reviews/2026-11-10-minimum-package-coherence-check.md` K-1.

| # | Decision | Provenance |
|---|---|---|
| D-154 | **When the organisation's filed rules are silent:** (1) **nobody may decide structural changes** (create, change, move or end units below the top unit) **until a competent committee designates, at a sitting, the body or office that may** (as D-149); (2) **the body that admits a member may name the member's unit in the admission act** (D-79); **later transfers only by a designated body**. Otherwise members belong to the top unit (D-114). Nothing is assumed or inferred. | direct, 2026-11-10: "Designated, plus at admission (Recommended)" |

### 11.62 Decision D-155 (equal-highest bodies must agree to move a scheme's map version)

Source: `docs/publicdigit/architecture/reviews/2026-11-10-ir-otd-04-independent-validation.md` L-5; model document §51.4 A-8.

| # | Decision | Provenance |
|---|---|---|
| D-155 | **When the written rules are silent and several bodies share the highest authority in an allocation scheme, moving the scheme's confirmed Geography position in a way that affects their allocations needs the act of all of them**, or of the body the written rules designate as the scheme's competent authority. **No body's allocations change how they apply without its act.** A binding default, not a working direction. | direct, 2026-11-10: "Default: all must agree (Recommended)" |

### 11.63 Decisions D-156 … D-158 (acceptance of the minimum-package tactical designs)

Act: `docs/publicdigit/reviews/2026-11-10-minimum-package-tactical-designs-acceptance-act.md`.

| # | Decision | Provenance |
|---|---|---|
| D-156 | **Accepted: Organisation tactical design §49–§51** (model document, SHA-256 `2bc6b65c206488bd1a94ea6d1c8e00045d496b9db89eecdfac16e2f4c1dcf488`) as the tactical baseline. **Rests on self-review by one model (IR-OTD-01 … IR-OTD-04, deepseek-chat), not on independent validation.** Release 1 builds §49–§50 and the reduced descent (D-147); **building the area rules (§51 allocation) requires an independent review first.** | direct, 2026-11-10: "Accept, §51 build gated (Recommended)" |
| D-157 | **Accepted: Governance thin slice for the minimum package** (`docs/publicdigit/reviews/2026-11-10-governance-thin-slice-minimum-package.md`, SHA-256 `0f89507f12dba25d6644cb9ee10740f2e88553d0855b73066f73de287cffcf47`), incl. the D-154 addition. Reviewed only by its author. **Round 7 (committee precedence) remains a proposal**, to be accepted with the area-rules release. | direct, 2026-11-10: "Accept (Recommended)" |
| D-158 | **Accepted: Newsletter and Forum design for the minimum package** (`docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md`, SHA-256 `8b2be45d7c898b4a67d6e92f246ef91de4c5f9b684e8c8556a5b486cbb8f8835`). Reviewed only by its author. **Counsel's confirmation of the legal basis for newsletters (D-151 [LQ]) is still required before launch.** | direct, 2026-11-10: "Accept (Recommended)" |

### 11.64 Decision D-159 (existing units are recorded from evidence at joining)

Source: `docs/publicdigit/architecture/reviews/2026-11-10-integrated-baseline-architecture-review.md` §12.

| # | Decision | Provenance |
|---|---|---|
| D-159 | **When an organisation joins with an existing structure, the founding registrar (D-148) records its existing units from evidence** (statutes, last congress minutes, unit lists), **each marked "recorded from evidence" and challengeable.** This is recording, not deciding (G-6); the records carry the evidence as their basis (S-7). **Only later changes** to the structure need a designated body (D-154). | direct, 2026-11-10: "Registrar records from evidence (Recommended)" |

### 11.65 Decision D-160 (release 1 serves ledger organisations only)

Source: `docs/publicdigit/reviews/2026-11-10-membership-cr01-c1-c2-implementation-specification.md`.

| # | Decision | Provenance |
|---|---|---|
| D-160 | **Release 1 (D-146, D-147) serves only organisations whose authoritative membership store is the ratified membership ledger** (D-6 / R10, gate C-1). **New organisations start on the ledger from joining** (no data migration); **existing organisations join release 1 after their cutover** (gate C-1 … C-10). **CR-01 C1/C2 are answered only from the ledger; for an organisation on the legacy store they are refused.** No interim adapter over the legacy store. | direct, 2026-11-10: "Ledger organisations only (Recommended)" |

### 11.66 Decision D-161 (standing in C1/C2; good standing for forum write and newsletters)

Source: `docs/publicdigit/architecture/reviews/2026-11-10-membership-c1-c2-contract-conformance-review.md` §10; CR-02 `docs/publicdigit/reviews/2026-11-10-membership-change-request-cr-02-standing-in-c1-c2.md`.

| # | Decision | Provenance |
|---|---|---|
| D-161 | **ARB act (D-94): CR-02 accepted.** C1/C2 also carry the **`inForce`** and **`suspended`** intervals (ratified predicates), as known at τ; additive; Membership returns facts only; belonging stays on coverage. **Product rule:** **only members in good standing (in force and not suspended) may write in forums and receive newsletters; lapsed and suspended members can still read the forums they belong to.** **Amends D-153** (its "suspension is not applied in release 1" no longer holds; the rest of D-153 stands) and the audience rule of the D-158 design. | direct, 2026-11-10: "Add standing to C1/C2 (Recommended)" |

### 11.67 Decision D-162 (C1/C2 implementation specification accepted)

| # | Decision | Provenance |
|---|---|---|
| D-162 | **Accepted: Membership CR-01 C1/C2 implementation specification** (`docs/publicdigit/reviews/2026-11-10-membership-cr01-c1-c2-implementation-specification.md`, SHA-256 `b7c9bb43b94760285f0670c5257ca2b7d858dea24f68b5384e14af0ef6c5d5bc`, incl. §11 corrections and CR-02 standing) as the tactical design. **Reviewed only by its author** (conformance review 2026-11-10, not independent). **Condition: when implementation is separately approved, it starts with the ledger-clock concurrency proof tests (A1–A3); if they fail, the design returns to the Principal.** No implementation authorised by this act. | direct, 2026-11-11: "Accept, proofs gate build (Recommended)" |

### 11.68 Decision D-163 (release 1 includes renewal and suspension)

Source: `docs/publicdigit/architecture/reviews/2026-11-11-whole-baseline-strategic-coherence-assessment.md` B-1.

| # | Decision | Provenance |
|---|---|---|
| D-163 | **Release 1 includes the ratified Membership facts Renew and Suspend / Restore** on the ledger. **Each admission records its term as the organisation's rules set it (open-ended allowed); there is no platform default term.** **Renewals, suspensions and restorations are recorded by an authorised office, checked through Governance's AuthorityCheck** (new act kinds `renew-membership`, `suspend-membership`, `restore-membership`; when the rules are silent, nobody until a committee designates, as D-149). **Payment stays outside PublicDigit in release 1**: a renewal records the organisation's decision or confirmation, not a payment (Finance and FeePaid later). Makes D-161 effective. Product scope only; no ratified text changes (the facts are ratified, §56–§61). | direct, 2026-11-11: "Build renew + suspend (Recommended)" |

**Terminology note on D-161 (2026-11-11, recorder; meaning unchanged):** the ratified Membership glossary defines **`Standing` = dues compliance (E0b-S)**. **D-161's "good standing" means `InForce ∧ ¬Suspended`, named `Active`** in the designs from now on, so that the ratified word keeps its single meaning. The ratified `Standing` is not used in release 1. Source: `docs/publicdigit/reviews/2026-11-11-membership-kernel-renew-suspend-restore-design.md` §0.

**Terminology note 2 on D-161 (2026-11-11, recorder; meaning unchanged; supersedes the name in note 1):** **`Active` is not used**, because ratified Membership §3 already uses `active(f)` for a fact's liveness. **D-161's condition (in force and not suspended) is named `InForceUnrestricted`**: a name derived by consumers, not a Membership fact and not a contract field. CR-02's fields (`inForce`, `suspended`) are unchanged.

### 11.69 Decision D-164 (physical separation: one central platform database, one database per organisation)

Source: Principal DDD Architect note on physical tenancy (2026-11-11); D-111 precision (2) left this open (HD-8; D-1 option C candidate). Analysis, not authoritative: `docs/publicdigit/brainstorming/multi-database-system/` (read only).

| # | Decision | Provenance |
|---|---|---|
| D-164 | **Binding architectural principle (ARB act, D-94): one central platform database plus one separate database per organisation.** **Central holds only:** person registration and the login Account, authentication and sessions, the organisation registry, the **association between an Account and an organisation** (routing to that organisation's database), and **shared platform reference data** (e.g. Reference Geography, D-31). **Each organisation's own database holds all of its business data:** people records and profiles, affiliations and capacities, workspace-access decisions, units and belonging, membership, governance, forums, newsletters, elections, finance, its outbox/inbox and audit. **The central association never establishes membership, voter status, office, access or authority.** Closes the physical-tenancy part of HD-8 (the tenancy *owner* question remains as recorded). Database routing and connection design are tactical. | direct, 2026-11-11: "Adopt per-organisation DB (Recommended)" |

### 11.70 Decision D-165 (platform staff access to organisation business content)

Source: `docs/publicdigit/architecture/reviews/2026-11-11-multi-database-boundary-tactical-design.md` §13.8 (ISO-8).

| # | Decision | Provenance |
|---|---|---|
| D-165 | **PublicDigit's own operators look at an organisation's business content** (people records, members, posts, newsletters, decisions) **only on that organisation's written request or under a legal obligation; every such access is recorded and reported to the organisation.** **Technical operations** (provisioning, migrations, backups, restores) **continue without reading business content as part of their function.** A trust and privacy commitment under D-111 (PublicDigit does not own organisations' data). | direct, 2026-11-11: "Only on request, recorded (Recommended)" |

### 11.71 Decision D-166 (access to an organisation's database only by the organisation's grant; amends D-165)

| # | Decision | Provenance |
|---|---|---|
| D-166 | **Amends D-165.** **Platform staff and administrators may access an organisation's database only if the organisation provides the access.** (1) **Technical operations** (provisioning, migrations, backups, restores) are **granted once by the organisation when it joins**, as part of the service terms; they **never read business content**. (2) **Looking at business content** (people records, members, posts, newsletters, decisions) **needs a separate grant from the organisation for each case**; **every access is recorded and reported to the organisation.** **D-165's "or under a legal obligation" is no longer a ground for platform staff access.** *[LQ] (recorder): what PublicDigit must do if compelled by law to disclose data is for counsel; this decision does not answer it.* | direct, 2026-11-11: "the pltform staff or administrator can have access to organisation database only if the organisation provides the access" + "Content: case by case (Recommended)" |

### 11.72 Decisions D-167, D-168 (H-1: silence rules and D-1a / D-1b)

Source: `docs/publicdigit/architecture/reviews/2026-11-11-h1-silence-rules-and-strategic-baseline-completion.md` §B–§C; consolidation review §11.5 (H-1).

| # | Decision | Provenance |
|---|---|---|
| D-167 | **PublicDigit never assigns authority by default.** **Where an organisation's rules are silent on who may act, the act waits until a competent body designates someone** (as D-58, D-149, D-150, D-154). **Amends, without rewriting them:** **D-145** — its sentence "the Highest Committee is competent for the area until a new committee is established" no longer applies; until a committee is established for the area or a body is designated, **acts needing that area's committee wait** (the rest of D-145 stands); **D-53** — the default "the independent tribunal" no longer applies; a moderation challenge is **recorded and waits** until the rules or a designation name the reviewing body; **D-64** — messaging stays **off** until a designated body switches it on; **D-115** (WD) — **withdrawn as a default**. **Product-level defaults that assign no authority** (visibility, display, participation conditions: D-52, D-55, D-56, D-114, D-140, D-152, D-153, D-161) **stay**, apply only while the rules are silent, **are displaced by any written rule**, and are **labelled "platform default (D-nn)"** wherever they affect a record or decision. D-1a and D-1b hold without exception. | direct, 2026-11-11: "Never (Recommended)" |
| D-168 | **D-161 is an overridable platform default:** "only members in force and not suspended may write in forums and receive newsletters; lapsed and suspended members can still read" applies while the organisation's rules are silent; **an organisation's written rules may provide otherwise**; labelled "platform default (D-161)". | direct, 2026-11-11: "Overridable default (Recommended)" |

### 11.73 Decisions D-169 … D-171 (after IR-R1-02)

Source: `docs/publicdigit/architecture/reviews/2026-11-11-ir-r1-02-independent-review.md` F-05, F-06, F-07 (review by deepseek-chat, **not independent**; the Principal stated that no independent reviewer is available).

| # | Decision | Provenance |
|---|---|---|
| D-169 | **Re-acceptance of the current texts of four accepted designs** (their correction notes since acceptance are thereby accepted; each note is traced to a finding or decision inside the file): **D-156** Organisation §49–§51, model document SHA-256 `1e9eaf31ee575b51f6ad5d4a9f27baa93946a7faed52f41293d3f81f9a7be79c`; **D-157** Governance thin slice `69f475cfb23c1603f86fa1bc1dfa9500362f3755cf8009b1c3717a7ae05d3547`; **D-158** Newsletter and Forum `8453d81c9848af4acdacbe41217665862e100042296a18414fc40d3fa9fb0ce0`; **D-162** C1/C2 specification `5ea99458cb4e34a089f435b5487e0e99fdce2f90387c09872f9a26a69c336b2e`. **The reviews behind these texts were self-reviews or by deepseek-chat, not independent; acceptance rests on them, as the Principal decided, because no independent reviewer is available.** Conditions of the original acts stand (§51 build gated; proof tests first; counsel for newsletters). | direct, 2026-11-11: "Re-accept current texts (Recommended)" |
| D-170 | **Amends the mechanism of D-166 (meaning unchanged):** when an organisation's database cannot record a case grant (failed migration, corruption, backup inspection), **the organisation's authorised person gives the grant through the platform; it is held centrally as a pending grant record (metadata only, no business content), used for that one case, recorded and reported, and copied into the organisation's database when it works again.** Without such a grant, content access is refused. | direct, 2026-11-11: "Grant recorded centrally, then copied (Recommended)" |
| D-171 | **Office-holder count defaults are platform defaults under D-167:** "editor exclusive, moderator non-exclusive" applies only while the rules and the creating decision are silent, is displaced by either, and is labelled "platform default (D-171)". | direct, 2026-11-11: "Labelled platform default (Recommended)" |

### 11.74 Decision D-172 (D-154(2) under D-167)

Source: `docs/publicdigit/architecture/reviews/2026-11-11-ir-r1-02-independent-review.md` (GPT-6, independent of the package authorship) H-1.

| # | Decision | Provenance |
|---|---|---|
| D-172 | **D-167 governs D-154(2). Amends D-154(2), without rewriting it:** the body that admits a member **may place the member in a unit only where the organisation's rules or a competent committee's designation give it that competence** (the designation of an admitting body may include placement). **Otherwise the member belongs to the top unit (D-114, labelled platform default) until a designated body places them.** The two-act request (`admit` + `place-member`) returns an outcome per act; `place-member` without such competence is `Undetermined`. | direct, 2026-11-11: "D-167 governs (Recommended)" |

### 11.75 Decision D-173 (strategic baseline accepted)

| # | Decision | Provenance |
|---|---|---|
| D-173 | **Accepted: the PublicDigit strategic baseline through D-172** (act `docs/publicdigit/reviews/2026-11-11-strategic-baseline-acceptance-act.md`): the bounded contexts and three-kind ownership; **a Platform (tenancy) context owns the organisation registry, database locator and status, the service-operation grant record and D-170 pending grants (closes HD-8's owner part)**; the cross-cutting rules (D-1a, D-73, D-166 / D-170 INV-ACCESS-1, D-167, D-168, D-171, D-172); the release-1 scope. **Re-records the fingerprints of D-156, D-157, D-158 and D-162** (superseding D-169's). **Basis: one independent review (IR-R1-02, GPT-6) plus self-reviews.** Tactical designs S1 and S2 are not accepted by this act; no implementation is authorised. | direct, 2026-11-11: "Accept (Recommended)" |

### 11.76 Decisions D-174, D-175 (Platform tenancy: grantor when the database is down; joining counterparty)

Source: `docs/publicdigit/architecture/reviews/2026-11-11-platform-tenancy-tactical-design.md` §0, Q-P1, Q-P2.

| # | Decision | Provenance |
|---|---|---|
| D-174 | **Specifies the grantor in D-170:** each organisation designates, **by its own committee decision**, one or more **platform contacts** who may give a case grant through the platform **while its database cannot record it**. **Platform keeps only their account / `PersonRef` references centrally** (no other data). The designation is set up at joining (part of the founding documents, D-148) and changeable by the organisation's competent decision; changes are recorded in the organisation's database and mirrored to the Platform list. Grants given this way are used for one case only, reported to the organisation, and copied into its database on recovery. **When the database works, grants follow the normal AuthorityCheck route.** | direct, 2026-11-11: "Designated platform contacts (Recommended)" |
| D-175 | **Before an organisation becomes operational, PublicDigit verifies its own commercial counterparty:** the identity of the person accepting the service terms and their stated link to the organisation (e.g. a signed service agreement and a contact check). **This is PublicDigit's decision about whom it serves; it creates no constitutional authority (D-1a)**: the organisation's internal authority still comes only from its own documents (D-148, D-159). Registration stays `provisioning` until verified. | direct, 2026-11-11: "Verify counterparty (Recommended)" |

### 11.77 Decision D-176 (platform contacts: which list governs the emergency route)

Source: `docs/publicdigit/architecture/reviews/2026-11-11-platform-tenancy-tactical-design.md` revision 2, R-A, Q-P3.

| # | Decision | Provenance |
|---|---|---|
| D-176 | **For the D-170 / D-174 emergency route only, the platform's registered contact list governs:** a designation counts **once registered on the platform**, and a **removal takes effect once registered there**. **The organisation may register additions and removals directly with the platform at any time, including while its database is down**, through another current platform contact or its verified service counterparty (D-175), **citing the organisation's decision**. **Every grant given through this route is reported at once to all current contacts** (and to the organisation's database on recovery). A removal not yet registered is the organisation's to register. When the database works, the normal AuthorityCheck route applies and the organisation's own records govern. | direct, 2026-11-11: "Platform list governs, organisation can update it directly (Recommended)" |

### 11.78 Decisions D-177, D-178 (tactical designs accepted; Platform sent for review)

| # | Decision | Provenance |
|---|---|---|
| D-177 | **Accepted: Membership Renew / Suspend / Restore tactical design, revision 6** (`docs/publicdigit/reviews/2026-11-11-membership-kernel-renew-suspend-restore-design.md`, SHA-256 `2ec5028fc6a2c90ddb75231050466c4fc3c2d2379cce9efe15e5cc7fbfcbf9a0`). Basis: one independent review (IR-R1-02, GPT-6) plus self-reviews. **Build gated:** implementation starts with the ledger-clock and group-transaction proof tests (as D-162). No implementation authorised by this act. | direct, 2026-11-11: "Accept (Recommended)" |
| D-178 | **Accepted: multi-database boundary tactical design, revision 5** (`docs/publicdigit/architecture/reviews/2026-11-11-multi-database-boundary-tactical-design.md`, SHA-256 `507a12904ee17dc352003701f01cb98aac3e9e1708c5ad50594ac67c71c0e203`). Basis: one independent review (IR-R1-02) plus self-reviews. **Build gated** on the isolation (ISO-1 … ISO-10) and INV-ACCESS-1 release-criteria proofs; legal questions open. No implementation authorised. **The Platform (tenancy) design is not accepted: the Principal chose "accept after a review"** (independent review first). | direct, 2026-11-11: "Accept (Recommended)"; Platform: "Accept after a review" |

### 11.79 Decisions D-179, D-180 (security notices; protection against list capture)

Source: `docs/publicdigit/architecture/reviews/2026-11-11-platform-tenancy-tactical-design.md` revision 4, Q-P4, Q-P5 (findings H-4, H-5 of a deepseek-chat review, not independent).

| # | Decision | Provenance |
|---|---|---|
| D-179 | **Narrow exception to INV-ID-3:** Identity sends **account-security notices** to the account's **verified login address**: a grant the holder gave; a change to the holder's platform-contact role; an emergency grant or contact change in an organisation where the holder is a platform contact (incl. a removed contact's own removal). **Nothing else is ever sent there.** INV-ID-3 otherwise unchanged (the login identifier is never used to find, create or bind any record). | direct, 2026-11-11: "Security notice to login address (Recommended)" |
| D-180 | **Amends D-176 (adds a safeguard):** a platform contact **added through the emergency (direct) route can give a case grant only 24 hours after registration**; **removals take effect at once**. Contacts designated through the organisation's own database are unaffected. All emergency changes are notified to every current and removed contact and the counterparty (D-179). | direct, 2026-11-11: "24h wait for new contacts (Recommended)" |

### 11.80 Decision D-181 (D-65 under D-167: a declared competence gap establishes no authority)

Source: Principal decision brief in conversation, 2026-11-11 (H-1 verification: D-65 found to give effect, by platform default, to an act whose competence cannot be found in the organisation's rules; not covered by D-167 or D-172). *Numbering note: authorised as "D-169"; parallel sessions had already recorded D-169 … D-180, so it is recorded as D-181 with unchanged content.* A new Principal decision after the baseline acceptance (D-173, change control §2 of the act); consistent with the accepted cross-cutting rule "authority only from the organisation's rules or designations".

| # | Decision | Provenance |
|---|---|---|
| D-181 | **D-167 governs D-65. Amends D-65, without rewriting it:** where competence cannot be determined from the organisation's rules (a declared gap), **no body is established as competent; the act is recorded but takes no effect (`Undetermined`) until the rules are amended or a competent body designates who decides.** An organisation's written rules may adopt a presumption of validity. **D-65's default "effective until challenged" no longer applies**; D-71's and D-127's references to D-65 read accordingly. **D-70 (contradictory rules) is unchanged.** | direct, 2026-11-11: "D-167 governs (Recommended)"; recording: "Record as D-169 (Recommended)" |

### 11.81 Decision D-182 (emergency grants need two contacts)

Source: IR-P-02 (GPT-6, independent review of Platform design revision 4) F-01; brief in the session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-182 | **Adds to D-174 and D-176 (without rewriting them):** **an emergency case grant given through the platform (D-170) needs the approval of two different current platform contacts.** An organisation with **only one** current contact **cannot use the emergency route** and waits until its database can record a grant through the normal route. A contact added through the emergency route counts only after D-180's 24 hours. All approvals and changes are notified per D-179. | direct, 2026-11-11: "Two contacts must agree (Recommended)" |

### 11.82 Decision D-183 (only organisation-recorded contacts approve emergency grants)

Source: IR-P-02-R (GPT-6, focused independent re-review of Platform design revision 5) F-01-R / P-1; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-183 | **Adds to D-180 and D-182 (without rewriting them):**<br>- **Only a contact whose designation is recorded in the organisation's own database can be one of the two approvers of an emergency case grant** (D-182). Once the grant has been copied, that record is the organisation's copy of the platform contact list.<br>- **A contact added directly to the platform** (D-176):<br>&nbsp;&nbsp;- receives notices (D-179) and may withdraw a grant;<br>&nbsp;&nbsp;- **becomes an approver only once the organisation's own records confirm the designation.** D-180's 24 hours no longer suffice on their own for approval.<br>- **If removals leave fewer than two such contacts, the emergency route is unavailable** and the organisation waits for the normal route (as D-182 provides for a single-contact organisation).<br>- **Accepted consequence:** removals can block emergency grants until recovery. This denies a service; it grants no access. | direct, 2026-11-11: "Only organisation-recorded contacts approve (Recommended)" |

### 11.83 Decision D-184 (precedence of direct contact registrations during an outage)

Source: IR-P-02-R (GPT-6) F-03-R / P-2; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-184 | **Adds to D-176 (without rewriting it):** while the organisation's database cannot answer, **direct registrations are ordered by the date of the organisation decision they cite**, and the later cited decision prevails.<br>- **Refused:**<br>&nbsp;&nbsp;- a registration citing a decision **older** than the one behind the current entry (stale);<br>&nbsp;&nbsp;- a registration citing a **future** date.<br>- **Same cited date, different decisions:** the registration **already applied stays**, the later one is refused, and **both are flagged** for validation at recovery.<br>- **Same decision submitted again:** idempotent.<br>- **On recovery the organisation's own records govern and replace the platform list** (D-176). D-184 governs only the outage period and **establishes no constitutional validity** (validity comes only from Governance, D-181). | direct, 2026-11-11: "Cited decision date wins (Recommended)" |

*Recorder note on D-183 (2026-11-11):*
- The Principal pasted an advisor's proposed "working decision". It proposed keeping D-180's 24 hours as sufficient for approval, accepting the accomplice risk, and requiring no minimum membership duration.
- **Asked to choose, the Principal confirmed D-183** ("Keep D-183 (Recommended)"); the proposal was not adopted.
- **D-183 requires no minimum membership duration.**

### 11.84 Decision D-185 (`pending` is a platform status; clarification of D-175)

Source: IR-P-02-R (GPT-6) F-07-R1 / P-4; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-185 | **`pending` is a platform registry status preceding `provisioning`:** the application is recorded and **no technical operation** takes place until the counterparty is verified (D-175) and the service-operation grant is recorded (D-166). **The Principal authorises a clarification note on D-175**, which changes no behaviour. | direct, 2026-11-11: "Pending is a status; add note (Recommended)" |

*Clarification note on D-175 (authorised by D-185; D-175's text is not rewritten):*
- **D-175's "registration stays `provisioning` until verified" reads as "no technical operation until verified".**
- **This is realised by the status `pending`, which precedes `provisioning`.**

### 11.85 Decision D-186 (both approvers current when an emergency grant is completed)

Source: IR-P-02-R2 (GPT-6) R2-1 / P-1; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-186 | **Clarifies D-182 and D-183 (without rewriting them):** an emergency case grant becomes `given` only if, **at the moment of the second approval, both approvers are current contacts recorded in the organisation's own database** (D-183).<br>- If the first approver has been removed meanwhile, **the request lapses** and must be started again by an eligible contact.<br>- **A grant already `given` is not undone** by a later removal; it is reported and can be withdrawn. | direct, 2026-11-11: "Both current at 2nd approval (Recommended)" |

### 11.86 Decision D-187 (pause emergency access during the recovery handover)

Source: IR-P-02-R2 (GPT-6) R2-3 / P-3; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-187 | **Adds to D-170 and D-176 (without rewriting them):** **once the organisation's database can answer again and copying of an emergency case grant into it has begun, every protected operation under that grant is refused** until the organisation's own copy is present and checked (for both `live-database` and `backup-copy` work). From then on, the organisation's copy governs (D-176: when the database works, the organisation's records govern).<br>- **Withdrawal on the platform by any current contact remains available and immediate throughout.**<br>- **Accepted consequence:** a short pause in emergency work during the handover. | direct, 2026-11-11: "Pause until copy is present (Recommended)" |

### 11.87 Decision D-188 (grants approved under a designation that fails validation are suspended)

Source: IR-P-02-R3 (GPT-6) R3-2 / P-R3-1; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-188 | **Adds to D-181, D-182 and D-186 (without rewriting them):** when recovery validation finds that **the designation of a contact who approved an emergency case grant** is `NotAuthorised` or `Undetermined`, **that grant is suspended on reconciliation.**<br>- No further access under it unless the organisation authorises or reissues it **through its normal route**.<br>- The grant and the designation are reported to the organisation.<br>- **Access that already took place cannot be undone;** it is reported.<br>- **D-186's rule that a later *removal* does not undo a `given` grant is unchanged.** D-188 concerns a designation that was never validly established, not a later removal. | direct, 2026-11-11: "Suspend the grant (Recommended)" |

### 11.88 Decision D-189 (maximum duration of one operation under a case grant)

Source: IR-P-02-R3 (GPT-6) R3-7; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-189 | **A single protected operation under a case grant may run at most 15 minutes** (**platform default (D-189)**, in the D-167 / D-171 sense of a labelled default). **The organisation's grant may set a shorter limit, never a longer one.**<br>- **Deadline** = the earlier of grant expiry and this limit; **no result is delivered after the deadline.**<br>- Longer work is split into several operations, each admitted and checked separately.<br>- **It creates no authority**; it only bounds access already granted. | direct, 2026-11-11: "15 minutes, grant may shorten (Recommended)" |

### 11.89 Decision D-190 (Governance AuthorityCheck act kinds for the Platform)

Source: IR-P-02-R5 (GPT-6) R5-01; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-190 | **Authorises extending Governance's AuthorityCheck contract with two act kinds, consumed by the Platform (tenancy) context.** They are to be defined in a **Governance thin-slice addition note** (as for D-163), ratified together with the Platform acceptance:<br>- **`designate-platform-contacts`:** the subject is one designation (decision, part, designated person);<br>- **`give-case-grant`:** a case grant given **through the organisation's normal route**, while its database works (D-174).<br><br>**Both are answered from the organisation's own rules, on the decision date (D-12).**<br>- **Where the rules are silent: `Undetermined` until a competent body designates who decides (D-167, D-181).**<br>- **Accepted consequence:** an organisation whose rules are silent must make the contact designation at joining, in its founding documents (D-174). Otherwise it has no platform contacts and no emergency route.<br>- **The emergency route itself is unchanged** (D-174, D-176, D-182 … D-188).<br>- **Platform remains a consumer; it creates no authority.** | direct, 2026-11-11: "Authorise both (Recommended)" |

### 11.90 Decision D-191 (D-176 and D-184 govern D-174's "no other data")

Source: IR-P-02-R5 (GPT-6) R5-10; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-191 | **D-176 and D-184 govern D-174's "no other data", without rewriting it.** For each platform-contact entry the platform may also hold centrally:<br>- **the cited decision reference and date;**<br>- **the document digests** (fingerprints, never the documents);<br>- **the sender;**<br>- **the validation outcome and its evidence reference.**<br><br>**Metadata only:** no decision texts, minutes or rules (D-164). These entries are replaced by the organisation's records on recovery (D-176). **No other rule changes.** | direct, 2026-11-11: "Later decisions govern (Recommended)" |

### 11.91 Decision D-192 (last resort when a staff operation cannot be stopped)

Source: IR-P-02-R6 (GPT-6) F-05; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-192 | **Adds to D-166 and D-189 (without rewriting them):** if a protected staff operation continues after its deadline and the database process ignores cancellation and termination, **the last resort is a forced restart of the database server hosting that organisation's database.**<br>- **Where other organisations' databases share that server, they accept a brief outage.** Each affected organisation receives an incident report.<br>- **Access never continues past the deadline undetected:** a denial of service is preferred to continued access (as D-183, D-187).<br>- The operation is recorded as "access may have occurred" unless termination is confirmed.<br>- **D-164's hosting layout (shared or dedicated servers) is unchanged.** | direct, 2026-11-11: "Restart the server (Recommended)" |

### 11.92 Decision D-193 (Platform (tenancy) tactical design accepted with conditions)

Source: IR-P-02-R7 (GPT-6, final bounded independent review: READY FOR PRINCIPAL CONSIDERATION; no design defect); session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-193 | **The Platform (tenancy) tactical design, revision 11, is ACCEPTED WITH CONDITIONS.**<br><br>**(1) Accepted text:** `docs/publicdigit/architecture/reviews/2026-11-11-platform-tenancy-tactical-design.md` at SHA-256 `e3772d2e8e266d909a1328cb2205b1d9271e47c0890caf5be8984d5724d4e005`. An appended status note (file now `245db3e69fdd1e10f1d6251ff8071733cf2b82bfd0560d8bee6718a54e258696`) is the only later change.<br><br>**(2) Governance ratification, in this act (D-190):** the AuthorityCheck addition for `designate-platform-contacts` and `give-case-grant` (revision 11, R11-1) is appended to the accepted Governance thin slice. Fingerprints of the thin slice: before `eea71356da5e8b9585f2f84d9acc4c8a5ec8e17424d843b62e1bb0b4b8fca284`, after `bdf9bb3dafe08fbc9a3ca0d54d082a40af2e9a3e9f386860a592cb9ceeb413c4`. **This closes X-1a.** **It does not decide the per-part persistence of `ruleRef` / `policyVersion`** (that stays under X-3).<br><br>**(3) Conditions; until each is met, contact promotion and normal-route grant checks fail closed:**<br>- **X-2:** an accepted Identity operation resolving an organisation `PersonRef` to its bound Account (Identity, I-TDD-02). No email matching and no Platform-side inference;<br>- **X-3:** an accepted Governance contract for the decision-log rules (GD-11, GD-12) and for per-Resolution-part evidence persistence.<br><br>**(4) Build gates:** the 53 proof obligations of `2026-11-11-platform-proof-obligation-register.md` (SHA-256 `a3fe00f28f8fe70c388891cbf36042f428bc69a70d1efdf9d24f3cc8e129fb18`), all NOT EXECUTED, must pass against the target database before release.<br><br>**(5) What this decision is not:**<br>- **No implementation is authorised.**<br>- **Whether the emergency route (D-170, D-174 … D-188) ships in release 1 is a separate Product Owner decision**, still to be taken.<br>- No accepted decision is reopened. | direct, 2026-11-11: "Accept with conditions (Recommended)" |

### 11.93 Decision D-194 (who may record the end of a membership)

Source: whole-baseline strategic DDD coherence review (2026-11-11) G-2 / P-1; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-194 | **Where the organisation's rules are silent, the end of a membership (ratified fact `End(kind)`) is recorded per kind.**<br><br>**(1) Resignation is the member's own act.** It takes effect on the member's declaration, **without any body's decision**. It is recorded either:<br>- by the member themselves (self-service, through their own binding, Identity I-TDD-02); or<br>- by an office the rules or a designation empower to record membership facts.<br><br>**(2) Expulsion only by the body the rules name.** If they name none, it waits until a competent body designates one (D-167, D-181).<br><br>**(3) Death and other kinds** are recorded **from evidence** by an office the rules or a designation empower; otherwise they wait (D-167).<br><br>**Effects:**<br>- Governance gains the corresponding AuthorityCheck act kinds in an addition note, as for D-163 and D-190 (Governance completion).<br>- For a resignation, the check is that **the actor is the member concerned**, or an empowered recording office.<br>- **This assigns no authority by default:** it states the member's own right to leave.<br><br>**[LQ]:** counsel to confirm the statutory right to leave at any time (e.g. the German Parties Act) and its effective time. | direct, 2026-11-11: "Per kind, as recommended" |

### 11.94 Decision D-195 (I-TDD-02 scope accepted, with additions)

Source: whole-baseline strategic DDD coherence review (2026-11-11) G-1 / P-2; session of 2026-11-11.

| # | Decision | Provenance |
|---|---|---|
| D-195 | **The I-TDD-02 scope (`docs/publicdigit/architecture/reviews/2026-11-10-identity-i-tdd-02-scope.md`) is accepted** (its entry criterion E-4), **with three additions:**<br>**(1) Resolution in both directions:**<br>- a signed-in Account → the person's `PersonRef` in this organisation, for every act;<br>- an organisation's `PersonRef` → its bound Account, for Platform (X-2, D-193).<br><br>**(2) The founding registrar's one-time bootstrap claim** (D-148, D-178).<br><br>**(3) Refusal when Identity cannot answer.**<br><br>**I-TDD-02 is to be written in this session as a tactical design only.** It needs an **independent review** before the Principal accepts it (IS §4 item 7). **No implementation is authorised.** | direct, 2026-11-11: "Accept scope + additions (Recommended)" |

### 11.95 Decision D-196 (claim-code competence: one act kind `manage-claims`)

Source: I-TDD-02 revision 12 (`b6d54798…`) §21 P-A; GPT-6 limited review PASS (2026-11-12); session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-196 | **Option A1. Authorises extending Governance's AuthorityCheck contract with one act kind, `manage-claims`, consumed by Identity**, covering **issuing, replacing and revoking** an ordinary claim code.<br>- A claim code establishes an identity binding only; **it grants no membership and no access.**<br>- **Who holds the competence:** the office or body the organisation's rules or a designation empower. **Rules silent → `Undetermined` until a competent body designates** (D-167, D-181).<br>- **Authority is evaluated at each act** (D-12); having issued a code confers nothing later.<br>- **Ratification route (as D-190):** the Governance addition note (I-TDD-02 §10.3, A1 row) is appended to the Governance thin slice **in the act that accepts I-TDD-02**.<br>- **The bootstrap claim is not checked with this act kind** (D-148, D-178, D-195). | direct, 2026-11-12: "A1: one competence (Recommended)" |

### 11.96 Decision D-197 (no automatic claim lock; throttling only)

Source: I-TDD-02 revision 12 §21 P-A4; session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-197 | **No automatic security lock on claim codes.** Protection is **throttling only** (per code and per client, INV-ID-9), plus the organisation's own replacement or revocation (D-196).<br>- **Reason:** an automatic lock could be triggered deliberately to deny the legitimate holder their registration.<br>- **A bounded lock policy may be proposed separately later** (as R-XD3c-3 requires an approved security policy for emergency account actions). | direct, 2026-11-12: "Defer; throttling only (Recommended)" |

### 11.97 Decision D-198 (founding information reaches provisioning by resubmission; nothing personal held centrally)

Source: I-TDD-02 revision 12 §9.1–§9.4, §21 P-B; session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-198 | **Option B2.**<br>- **At application:** Platform keeps only the evidence metadata D-191 permits (fingerprints, document references, dates, sender, match results). **No founding people's names or addresses, no document bytes or decision texts are held centrally.**<br>- **At provisioning:** the verified counterparty, as messenger (D-175, D-176), **resubmits the founding documents and the founding contacts' details straight into the organisation's own database**; the fingerprints must match; provisioning stops on a mismatch; it resubmits if provisioning fails.<br>- **D-164, D-166, D-191 and Platform H-2 are unchanged.**<br>- **Not decided here:** whether the registrar-address trust risk is accepted (**B-T1 / B-T2**), which stays **open until Platform D-7** is resolved. | direct, 2026-11-12: "B2: resubmit at setup (Recommended)" |

### 11.98 Decision D-199 (claim-code validity periods)

Source: I-TDD-02 revision 12 §6.3, §21 P-C and P-C2; session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-199 | **Options C1 + BW-1.**<br>- **Ordinary claim codes:** the period is set by the organisation's rules or a decision of a body they empower. **Where they are silent: 14 days, labelled "platform default (D-199)".** **Platform-wide maximum: 30 days;** a longer requested period is capped at 30 and the cap is recorded.<br>- **The founding registrar's bootstrap code: the same 14-day platform default**, because the organisation's own rules cannot be read before it is `operational`.<br>- **Both defaults assign no authority** (D-167; method as D-171).<br>- **The values 14 and 30 are product policy set by this decision.** | direct, 2026-11-12: "C1 + BW-1: 14 days, max 30 (Recommended)" |

### 11.99 Decision D-200 (Identity tactical design I-TDD-02 accepted with conditions)

Source: GPT-6 limited independent review of revision 12, PASS (`docs/publicdigit/architecture/reviews/2026-11-12-i-tdd-02-rev12-independent-review.md`); session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-200 | **The Identity tactical design I-TDD-02 (claims and bindings), revision 12, is ACCEPTED WITH CONDITIONS.**<br><br>**(1) Accepted text:** `docs/publicdigit/architecture/reviews/2026-11-11-i-tdd-02-identity-claims-and-bindings-tactical-design.md` at SHA-256 `b6d54798a3d7b2da09f5da4f872d92fa45e7e051ac507f50968d41cc8dc0fb44`. An appended status note (file now `2b5f6e92374c08357db47d1a3a9dcde51b53316602c657fc3ddf0f5f62a1d018`) is the only later change. Revisions 1–11 are kept as history.<br><br>**(2) Applies:** D-196, D-197, D-198, D-199.<br><br>**(3) Governance ratification (D-196 route):** the `manage-claims` AuthorityCheck addition is appended to the accepted Governance thin slice (before `bdf9bb3dafe08fbc9a3ca0d54d082a40af2e9a3e9f386860a592cb9ceeb413c4`, after `a6dfd66b8b0d12682f25c16d1454240d55531230a94cf2e24ab969c01e397f40`).<br><br>**(4) Conditions:**<br>- **B-T1 / B-T2 (registrar-address trust risk) to be decided after Platform D-7.** Until then, a bootstrap claim is issued **only if that risk is explicitly accepted for the organisation being set up**, or setup waits;<br>- dependencies: the `end-membership` act kinds (D-194); Governance X-3; P-I2 (`PersonRef` issuance mechanism, keeping INV-REF-2); legal questions (retention, `PersonRef` classification, resignation effective time).<br><br>**(5) Build and release gates:** PI-1 … PI-16, PI-17a, PI-18 … PI-48 (all NOT EXECUTED) must pass on the target database; **security assessment PI-17b** must be carried out before release.<br><br>**(6) Effects on Platform:** **D-193's condition X-2 is met at design level by R-2** (§8). It remains a build gate until implemented and proved.<br><br>**(7) No implementation is authorised. No accepted decision is reopened.** | direct, 2026-11-12: "Accept with conditions (Recommended)" |

### 11.100 Decision D-201 (resignation timing where the rules are silent)

Source: Governance completion strategic discovery (2026-11-12), open question 1; session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-201 | **Adds to D-194 (without rewriting it).** Where the organisation's rules are silent on timing:<br>- **a member may state an effective date for their resignation that is no earlier than their declaration;**<br>- **without a stated date, the resignation takes effect at once;**<br>- **the member may withdraw the resignation before its effective date**; after that date, re-entry needs a new admission (BD-1).<br><br>**Organisation rules on notice periods or timing take precedence.**<br>**[LQ]:** counsel to confirm the legal effective time, including any statutory right to leave with immediate effect.<br>**[TD], for M-TDD-01, not decided here:** which ratified Membership fact represents a withdrawal before the effective date, **without changing any ratified invariant**. | direct, 2026-11-12: "Later date allowed, withdrawable (Recommended)" |

### 11.101 Decision D-202 (business requirement for Governance decision records: X-3)

Source: Governance completion strategic discovery (2026-11-12), open question 2; session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-202 | **A recorded Governance decision must let the organisation explain later:**<br>**(1)** which organ decided, and at which sitting or by which method;<br>**(2)** whether that organ was competent under the rules in force on the decision date, **evaluated per part**. Recorded as *worked out*, *asserted* (cited, not machine-checked), *gap declared* (with D-181's effect: no effect while undetermined) or *contradiction*. **Never re-run automatically;**<br>**(3)** which rule provisions and rule versions were relied on;<br>**(4)** what evidence supported it;<br>**(5)** the decision date and each part's effective date;<br>**(6)** what each part decided;<br>**(7)** what PublicDigit knew and when: gap-free log positions, record times that never decrease (GD-11, GD-12);<br>**(8)** **corrections and challenges never rewrite history.**<br>&nbsp;&nbsp;- A correction is a new fact that fixes only the record to match the evidence, made under recording authority (V-59, G-6).<br>&nbsp;&nbsp;- Changing what was decided needs a new decision.<br>&nbsp;&nbsp;- A pending challenge changes nothing (D-71).<br>&nbsp;&nbsp;- Tribunal remedies are separate applied facts (governance model §40.1, §41.5).<br><br>**Settles the business meaning of Platform condition X-3 (D-193) and Identity's dependency (D-200).** The tactical Governance completion lifts the existing proposed model (§20.1, §33, §40–§41) into an accepted addition. **Adjudication stays frozen.** | direct, 2026-11-12: "Complete as listed (Recommended)" |

### 11.102 Decision D-203 (`competenceKind = ownAct` for a member's own resignation)

Source: Governance completion tactical design revision 2 §2.3 (option O-A); session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-203 | **Authorises adding the value `ownAct` to the AuthorityCheck answer's `competenceKind`**, valid **only** for `record-resignation` in its self-service form (**actor = subject**, both the organisation's `PersonRef`):<br>- **`ruleRef`:** the organisation's provision on resignation if it has one, else "D-194";<br>- **`competenceVerified` = true;**<br>- **it assigns no authority to anyone else** (D-167).<br><br>**Ratified together with the acceptance of the Governance completion design** (route as D-190 / D-193, D-196 / D-200). **Not yet appended to the thin slice.** | direct, 2026-11-12: "Approve ownAct (Option A) (Recommended)" |

### 11.103 Decision D-204 (D-201 realised without future-dated ledger facts; D-5(b) kept)

Source: conflict found while preparing M-TDD-01 (2026-11-12). **D-201** allows a future-dated resignation, withdrawable before its date. The **Membership PO decision D-5(b)** (2026-10-11, ratified per the Membership readiness audit) says "backdating allowed; **future-dated admissions and endings refused**", because "scheduling is a different capability". The kernel enforces it (`Member.php`, `EffectiveDateAfterDecisionDate`). Session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-204 | **D-5(b) is kept unchanged. D-201 is realised as a scheduled declaration outside the Membership ledger:**<br>- **a resignation with a later effective date** is held by Membership as a **scheduled resignation declaration**, not as a ledger fact (as an application waits outside the Member aggregate, D-2), carrying its Governance answer (`record-resignation`, D-203) and the member's declaration;<br>- **on the effective date** Membership records `End(resignation)` **dated that day**. **No ledger fact is ever future-dated;**<br>- **withdrawal before the date cancels the scheduled declaration.** **No Annul is needed**, and the open Annul question (Governance completion §2.4) is withdrawn;<br>- **until the date the membership is unchanged**: rights, forums and newsletters as before; the feeds (C1 / C2) show the end only once recorded.<br><br>**D-201's business rule is unchanged.** | direct, 2026-11-12: "A: scheduled declaration (Recommended)" |

*Recorder's correction note on D-204 (2026-11-12, by D-205):* D-204's proviso "no ratified or kernel rule changes" (in the question's option A) was **wrong**. The kernel enforces D-5(b) as **"effective date not after decision date"** (`Member.php`, `EffectiveDateAfterDecisionDate`; Slice 1a contract line 79). A scheduled resignation recorded on its effective date still has its effective date after its decision (declaration) date. **D-205 settles this.**

### 11.104 Decision D-205 (D-5(b) clarified narrowly for scheduled resignations)

Source: correction of D-204 (2026-11-12); session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-205 | **Clarifies D-5(b), without rewriting it:**<br>**(1)** **No Membership fact may take effect after the time it is recorded** (`effectiveAt` ≤ the recording date): **nothing is future-dated in the ledger**.<br>**(2)** **Exactly one case may take effect after its decision date: `End(resignation)` recorded on its effective date from a scheduled resignation declaration** (D-204). Its `decidedAt` stays the declaration date, so **the record states truthfully when the member decided**.<br>**(3)** Every other fact keeps the existing guard (effective date not after decision date).<br><br>**Consequence:** the kernel guard `EffectiveDateAfterDecisionDate` gains that **single exception**, to be designed in M-TDD-01 and proved by a test. **Backdating rules are unchanged.** | direct, 2026-11-12: "1: narrow exception (Recommended)" |

### 11.105 Decision D-206 (authority to correct, void and annul membership records)

Source: author's review of M-TDD-01 rev 2 (2026-11-12) F-4 / G-1; session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-206 | **Authority for the ratified correction operations on Membership facts** (the ratified algebra itself is unchanged):<br>- **Correct** (a real fact recorded wrongly): **an office with recording authority, with evidence**;<br>- **Void** (the record never reflected reality): **an office with recording authority, with evidence.** **Reported to the organisation and challengeable**, as for records made from evidence (D-148, D-159);<br>- **Annul** (a valid decision set aside): **a new decision of the body competent for the original act**, or **a tribunal determination remedy** (D-67, applied as a fact; Adjudication stays frozen).<br><br>**Rules silent on recording authority → `Undetermined`; nothing is corrected or voided** (D-167). **Governance gains the corresponding act kinds in an addition note** (as D-163, D-190), ratified with the Governance completion acceptance. | direct, 2026-11-12: "Recorder with evidence (Recommended)" |

### 11.106 Decision D-207 (forum reading by pending applicants)

Source: author's review of M-TDD-01 rev 2 (2026-11-12) F-7 / G-2; session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-207 | **Clarifies D-153 (without rewriting it):** a pending applicant has **no belonging by virtue of the application** (an application is Membership's and stays outside the Member, D-2).<br>- **An applicant reads forums only where an authorised body has placed them in the capacity Guest** (D-101), by a placement act (`place-person`, authority as D-154 / D-172; rules silent → `Undetermined`).<br>- **Otherwise they read nothing until admitted.**<br>- **No new capacity and no new Membership → Organisation contract.** | direct, 2026-11-12: "B: only if placed as Guest (Recommended)" |

### 11.107 Decision D-208 (Governance completion design accepted with conditions)

Source: IR-GM-01 (GPT-6) and its limited re-check IR-GM-01-R1 (READY FOR PRINCIPAL CONSIDERATION); session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-208 | **The Governance completion tactical design, revision 5, is ACCEPTED WITH CONDITIONS.**<br><br>**(1) Accepted text:** `docs/publicdigit/architecture/reviews/2026-11-12-governance-completion-tactical-design.md` at `a29821dabf7ca48b9dbb82a8c14bde2a32dd78906884e8b4bf3ba0c51d513f2c` (reviewed `04e41258…` plus the GC-17 wording requested by IR-GM-01-R1). Status note appended; file now `697f174e893051283025cbfb6c88b1ea074b2487725c6d3158976f26a0b79398`.<br><br>**(2) Ratification:** the Governance addition note is appended to the thin slice (before `a6dfd66b8b0d12682f25c16d1454240d55531230a94cf2e24ab969c01e397f40`, after `e36896c43b6cb852316faec6855c2b9d001aa1fd686ea7b3a5cdb1cb154ee10f`). It covers:<br>- **`ownAct` (D-203);**<br>- `record-resignation`, `exclude-member`, `record-death` (D-194);<br>- `correct-membership-record`, `void-membership-record` and the two Annul routes (D-206);<br>- `place-person` (D-207);<br>- GD-1, GD-11, GD-12 and the per-part evidence (D-202).<br><br>**(3) X-3** (D-193, D-200) **is closed at design level;** it remains a build gate.<br><br>**(4) Build gates:** GC-1 … GC-17 (not executed).<br><br>**(5) No implementation is authorised. No accepted decision is reopened.** | direct, 2026-11-12: "Accept with conditions (Recommended)" |

### 11.108 Decision D-209 (ledger-clock amendment accepted with conditions, ARB)

Source: IR-GM-01 and IR-GM-01-R1 (GPT-6, READY FOR PRINCIPAL CONSIDERATION); session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-209 | **The C1 / C2 ledger-clock amendment, revision 2, is ACCEPTED WITH CONDITIONS by the ARB, as an addition to D-162 (mechanism only).**<br><br>**(1) Accepted text:** `docs/publicdigit/architecture/reviews/2026-11-12-c1-c2-ledger-clock-amendment-proposal.md` at `a6d9b05f45906f701170efbdf1c3d1af5763d3ad4394b85765884908a059362e` (reviewed `35739576…` plus the LC-6 wording requested by IR-GM-01-R1). Status note appended; file now `6ac7e192b260e8abc5712bd7bb8b6c3a1baa75f0a4ba9af5ddf6952f39edd4b5`.<br><br>**(2) Mechanism:**<br>- one database clock (`clock_timestamp()`);<br>- appends and the `closedThrough` step refuse and retry on regression; equality allowed; **no timestamp adjusted**;<br>- due scheduled resignations are recorded before `closedThrough` passes their date (M-TDD-01 D-1; D-204, D-205).<br><br>**(3) Unchanged:** the C1 / C2 shapes, refusals and the meaning of `closedThrough`. **The accepted specification text is not edited;** a pointer note is appended (before `5ea99458cb4e34a089f435b5487e0e99fdce2f90387c09872f9a26a69c336b2e`, after `193b4102b1e6a1e5b30775d6248ec1ee13a57b36e41395bf92170b8514218a48`).<br><br>**(4) Membership's part of PO-8 (D-93) is resolved at design level.**<br><br>**(5) Build gates:** LC-1 … LC-6 and A1 … A3 (not executed).<br><br>**(6) No implementation is authorised. No accepted decision is reopened.** | direct, 2026-11-12: "Accept with conditions (Recommended)" |

### 11.109 Decision D-210 (M-TDD-01 accepted with conditions)

Source: IR-GM-01 and IR-GM-01-R1 (GPT-6, READY FOR PRINCIPAL CONSIDERATION); session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-210 | **M-TDD-01 revision 4 (Membership lifecycle and release-1 integration: Membership, Organisation, Newsletter, Forum) is ACCEPTED WITH CONDITIONS.**<br><br>**(1) Accepted text:** `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md` at `b4aba1687e3cfcbc3171bd731ef1248b01ce2b9d25400431fdb80659b790c137`. Status note appended; file now `56c7840923531ca5d176e7caf3850ceed3ae74ceb273ba71af5db6563ef26f0b`.<br><br>**(2) Dependencies accepted:** D-208, D-209.<br><br>**(3) Build gates:** MI-1 … MI-14 and A1 … A3 (not executed).<br><br>**(4) Before launch:**<br>- newsletter legal basis, resignation effective time, retention [LQ];<br>- the mail provider's idempotency and deduplication over the retry period [EXT];<br>- monitoring for stuck scheduled executions and clock anomalies [EXT].<br><br>**(5) Still open, unchanged:**<br>- Geography PO-1 … PO-8 and the Identity platform-level person reference (later release);<br>- the D-156 fingerprint drift, to be reconciled at the next Organisation acceptance act.<br><br>**(6) No implementation is authorised;** implementation needs an EP-01-approved plan. **No accepted decision is reopened.** | direct, 2026-11-12: "Accept with conditions (Recommended)" |

### 11.110 Recorder correction (no decision): the "D-156 fingerprint drift" does not exist

- D-173 (§11.75; acceptance act §2) **re-recorded** the Organisation §49–§51 text (D-156) at `1e9eaf31ee575b51f6ad5d4a9f27baa93946a7faed52f41293d3f81f9a7be79c`, superseding the earlier value. The file hashes to that value today.
- The statements that D-156 "cites `2bc6b65c…`" and that drift remains open are **wrong**: the IR-GM-01 commission (file 01 §1 row 17), IR-GM-01 C-06, and **D-210 (5) second bullet**. They were the recorder's error (Claude), carried into the review.
- **Nothing else in D-210 changes.** Source: strategic DDD baseline assessment 2026-11-12, §1.

### 11.111 Decisions D-211, D-212 (subdomain classification; exclusion by a party tribunal)

Source: strategic DDD baseline assessment `docs/publicdigit/architecture/reviews/2026-11-12-strategic-ddd-baseline-assessment.md` (`e077ed3e89bbe589aadd401decd989c66f82734725f42d4fac5509bfeea9fc7f`), §8 P-A and P-B; session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-211 | **(HD-3 closed) Subdomain classification.**<br>- **Core:** Governance (authority under the organisation's own rules; decision records) and Voting (anonymous ballots). Contestation and Adjudication are core, **labelled "not yet built"**.<br>- **Supporting:** Membership (keeps its ratified rigour), Organisation, Election lifecycle (BDR-08, unchanged), Deliberation, Communication.<br>- **Generic:** Identity, Platform, Reference Geography (D-31), mail delivery (bought).<br><br>**Classification only:** it changes no boundary, ownership or ratified invariant. | direct, 2026-11-12: "Governance + Voting core (Recommended)" |
| D-212 | **Exclusion when the organisation's rules give it to a tribunal.**<br>- **The tribunal decides in Adjudication**, on an exclusion application filed by the body the rules name (for example the board).<br>- **Governance applies the Determination** as its own applied fact; no Resolution is created (consistent with D-202 item 8 and Governance rev 5 §2.5 route 2).<br>- **Membership records `End(exclusion)`** with the Determination and its application as decision provenance (RA §9 pattern).<br>- **Interim suspension** by the body the rules empower uses the existing Suspend act kind (D-163).<br><br>**Consequences:**<br>- D-194 (2) is **not changed**; D-208's organ route stays as the route where the rules name an organ.<br>- A **change request to the frozen Adjudication context** (one case kind) and a **Governance addition** (one exclusion route) are needed **before** tribunal exclusion is offered.<br>- **Until then, such exclusions wait (D-167).** Not a release-1 gate unless a launching party requires it.<br><br>**[LQ]:** counsel to confirm §10 (4)–(5) PartG. | direct, 2026-11-12: "Tribunal in Adjudication (Recommended)" |

### 11.112 Decision D-213 (newsletter audience: D-161 and D-57 together)

Source: Strategic DDD baseline v1.1 revision 3 (`docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md`), U-7 and Appendix F; session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-213 | **Clarifies D-161 with D-57 (no rule reopened).** The newsletter audience of a series is:<br>- **(1) members of the scope,** filtered by the participation rule: the organisation's written rule, **else "platform default (D-161)": in force and not suspended** (D-168);<br>- **(2) persons in the other capacities the series' creating decision names** (D-57, D-58; D-158 `Series`), **by their own valid belonging in the scope.** The membership-standing filter does not apply to them; they have no membership standing.<br><br>Opt-outs (D-151) and contact rules apply to both.<br><br>**Consequence (tactical):** Organisation needs an audience query by capacity in scope, at the send's τ, alongside K-4. To be specified in the Newsletter slice.<br><br>No change to D-161's forum rules. | direct, 2026-11-12: "Members filtered; named capacities too (Recommended)" |

### 11.113 Decision D-214 (Strategic DDD Baseline v1.1 ratified)

Source: IR-R1C-01 (GPT-6), S1 verdict "READY FOR RATIFICATION" (`docs/publicdigit/architecture/reviews/2026-11-12-ir-r1c-01-independent-review.md`, `663facf2…`); session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-214 | **The PublicDigit Strategic DDD Baseline v1.1, revision 4, is RATIFIED** as the consolidated strategic model of D-173 … D-213. **It adds no rule; the decision record governs where they differ.**<br><br>**(1) Ratified text:** `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md` at `8e74bb6dc45964b6090834cb09c03ac4f71d6b0988ff2fa189310251142e8080`. Status note appended; file now `a292bb4aac9755cc72923c03ac496ef3326818dc7f369dedd9a6d5d0d31c3e94`.<br><br>**(2) E-1 confirmed:** the conformance note at the end of the multi-database boundary design (after D-178) is a conformance note **implementing D-185 and D-193** (Platform rev 11 H-3, M-3, M-8), and through them D-166, D-170 and D-175. **The note itself is not edited**; its original attribution ("D-166 / D-170 / D-175 via Platform design revision 4") is corrected here.<br><br>**(3) Fingerprints re-recorded (D-173 §2 change control; supersede D-173's table):**<br>- D-156 `1e9eaf31ee575b51f6ad5d4a9f27baa93946a7faed52f41293d3f81f9a7be79c`;<br>- D-157 `e36896c43b6cb852316faec6855c2b9d001aa1fd686ea7b3a5cdb1cb154ee10f`;<br>- D-158 `22929c16ee32b44a86d887bffcc5317e550facaef1629b7a723e52a36ee24d6c`;<br>- D-162 `193b4102b1e6a1e5b30775d6248ec1ee13a57b36e41395bf92170b8514218a48`;<br>- D-177 `c631cc4a4b228fdda5402227d62248ca54f03b6c2dfeb60bfd945411ebc9991e`;<br>- D-178 `430ed58f780ae9ef27523966a45002f910c3c00b8a56cbb9753529fa7e823704`;<br>- D-193 `245db3e69fdd1e10f1d6251ff8071733cf2b82bfd0560d8bee6718a54e258696`;<br>- D-200 `2b5f6e92374c08357db47d1a3a9dcde51b53316602c657fc3ddf0f5f62a1d018`;<br>- D-208 `697f174e893051283025cbfb6c88b1ea074b2487725c6d3158976f26a0b79398`;<br>- D-209 `6ac7e192b260e8abc5712bd7bb8b6c3a1baa75f0a4ba9af5ddf6952f39edd4b5`;<br>- D-210 `56c7840923531ca5d176e7caf3850ceed3ae74ceb273ba71af5db6563ef26f0b`.<br><br>Each was verified on 2026-11-12 to differ from its accepted text only by notes listed in decision entries (baseline §10).<br><br>**(4) Banners applied:**<br>- `context-map.md` superseded (before `614e1bf0cb639dd04b78bea3669a19551927bbc4a5b383f95db69cca29c25a6d`, after `83fef6a48e321037e34da1a342ada4b2e32ecd3f4569dc7aa20a774f000051e4`);<br>- `strategic-design-status.md` historical (before `6ed98c781bbb523ecdaee602d86cc869a2ff95c16588352adfac9bad8b5dbf34`, after `9d675a2d3ebd3df20fa2013cb2d15d69df9a35697125e8f2a1e38c55d27cbd2e`).<br><br>This closes post-correction review P-7 and the acceptance act's "context map and status record lag" note.<br><br>**(5) Still open:** U-5, U-9 (pending T-1, T-2); U-1, U-2, U-3, U-4, U-6, U-8, U-10.<br><br>**(6) No implementation authorised. No decision reopened.** | direct, 2026-11-12: "Ratify now (Recommended)" |

### 11.114 Decision D-215 (T-2 and K-C1 accepted, ARB)

Source: IR-R1C-01 and IR-R1C-01-R1 (GPT-6): T-2 and K-C1 "READY FOR ARB ACCEPTANCE" (`docs/publicdigit/architecture/reviews/2026-11-12-ir-r1c-01-r1-limited-recheck.md`, `b8121427…`); session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-215 | **ARB act (D-94). Accepted, as written in the release-1 blueprint revision 4** (`docs/publicdigit/architecture/reviews/2026-11-12-release-1-tactical-completion-and-implementation-blueprint.md`, `c08ebc3563db4d7da76d3182c42ffa405471cd869fdff2a42d3fa92fd8b87855`):<br><br>**(1) T-2:** Organisation's queries `CapacityBelongingAsAt` and `CapacityBelongingOfPersonAsAt` (§4 T-2, rules 1–6):<br>- non-member capacities only; `Member` refused;<br>- **never consults Membership; K-4 unchanged and gains no parameter;**<br>- an empty answer is never "not a member";<br>- one audience entry per person, with every qualifying basis (D-213);<br>- **combined with K-4: the same τ, with T-2's date the organisation-local date of τ;**<br>- reading never implies posting (D-153, D-161, D-168).<br>**Closes baseline U-9.**<br><br>**(2) K-C1:** V-5 (COR-4 Q-2, strictly increasing `recordedAt` per membership) is kept **by refusal and retry, never by adjustment**. Equal readings across different memberships stay allowed (D-209).<br><br>**(3) Build gates:** T2-1 … T2-5, KC1-1, KC1-2; for K-C1 also G1d-1 (the retryable clock refusal outcome, §6 G-1d). **Not executed.**<br><br>**(4) Not accepted by this act:** T-1 (with G-Q1) and T-4, pending a limited re-check.<br><br>**(5) No implementation authorised; no decision reopened.** | direct, 2026-11-12: "Accept both (Recommended)" |

### 11.115 Decision D-216 (T-1 and T-4 accepted, ARB; release-1 tactical design complete)

Source: IR-R1C-01-R2 (GPT-6): T-1 and T-4 "READY FOR ARB ACCEPTANCE", no new contradictions (`docs/publicdigit/architecture/reviews/2026-11-12-ir-r1c-01-r2-limited-recheck.md`, `aa4cee14…`); session of 2026-11-12.

| # | Decision | Provenance |
|---|---|---|
| D-216 | **ARB act (D-94). Accepted, as written in the release-1 blueprint revision 4** (`docs/publicdigit/architecture/reviews/2026-11-12-release-1-tactical-completion-and-implementation-blueprint.md`, `c08ebc3563db4d7da76d3182c42ffa405471cd869fdff2a42d3fa92fd8b87855`; status note appended, file now `1c1fb171ed2f2ecb58be5bef73b319454e5f3242fd5df98c4263244a2e2988b7`):<br><br>**(1) T-1** `OfficeCoverageAsAt` (moderator, forum) returns only valid tenures. **With G-Q1:** one per-organisation Governance completeness point, `governanceClosedThrough`, on the DecisionLog head:<br>- **extends GD-12 by addition** (refuse a recording at or before the boundary; a NOWAIT closing step with a regression guard);<br>- **used by `OfficeCoverageAsAt`, AuthorityCheck and K-7**, close then read;<br>- beyond it: T-1 `Refused`, AuthorityCheck `Unknown` (no `NotAuthorised` recorded), K-7 refused;<br>- **no change to any business meaning** (D-157, D-208, D-210).<br>**Closes baseline U-5.**<br><br>**(2) T-4:**<br>- the newsletter snapshot stores the contact slot `(personRef, email)`, never an address;<br>- `ResolveDeliveryContact` reads the current contact at each delivery (D-210 §7 items 3, 9);<br>- `NoContact{NO_CURRENT_CONTACT}` excludes with the reason recorded; `Unavailable` stays queued;<br>- never the login address (INV-ID-3).<br><br>**(3) With D-215, the release-1 tactical design is complete.**<br><br>**(4) Build gates:** T1-1 … T1-7, GQ-1 … GQ-3, T4-1 … T4-5, G1d-1 and the rest of §10 (not executed).<br><br>**(5) Open, for the Organisation slice:** the selection rule when several contacts are current and the profile designates none.<br><br>**(6) No implementation authorised; no decision reopened.** | direct, 2026-11-12: "Accept both (Recommended)" |

### 11.116 Recorder note (no decision): blueprint build order reconciled

- **What:** the accepted release-1 blueprint (D-215, D-216) has a traceability note appended (before `1c1fb171ed2f2ecb58be5bef73b319454e5f3242fd5df98c4263244a2e2988b7`, after `3ad25014c0955140219aa9dc477afa4085a0c02f6a37d97e6b21bc11a481f5a7`).
- **What it says:** its §10 slice order is superseded for implementation by the build order the Principal approved with the slice-1 plan (2026-11-12, plan §13).
- **Unchanged:** contracts, slice contents and D-147.

### 11.117 Decision D-217 (core domain refined: legitimate, participatory self-governance)

Source: Principal, 2026-11-12, in discussion of D-211 ("the core domain is not only Voting … digitalisation of the organisation"; "organisations always have problems to manage the membership fees and the duration of membership"). Analysis given in the session: the whole purpose (digitalising the organisation) is the product domain, not a core subdomain. Within it, participatory motion-making, financial transparency and the fee-to-standing rules are differentiating.

| # | Decision | Provenance |
|---|---|---|
| D-217 | **Refines D-211 (D-211 stays in the record). Subdomain classification:**<br><br>**Core — legitimate, participatory self-governance:**<br>- **Governance:** authority under the organisation's own rules; decision records;<br>- **Voting:** anonymous ballots;<br>- **Contestation and Adjudication:** labelled "not yet built";<br>- **participatory motion-making:** members' ideas developed in discussion and carried into motions and committee decisions (Deliberation before submission, Governance after, D-51);<br>- **financial transparency:** showing members and authorities how money was decided and used under the organisation's rules;<br>- **dues and standing:** how membership fees decide standing and rights under the organisation's own rules, with provable history.<br><br>**Supporting:**<br>- Membership (keeps its ratified rigour);<br>- Organisation;<br>- Election lifecycle (BDR-08);<br>- the ordinary member forum;<br>- newsletters;<br>- the Finance ledger of fee obligations and payments.<br><br>**Generic:**<br>- Identity, Platform, Reference Geography (D-31), mail delivery;<br>- **payment processing** (collection, direct debit, receipts, reconciliation).<br><br>**Classification only.** No boundary, ownership or ratified invariant changes:<br>- **dues and standing is a collaboration, not a merged module.** Governance holds the fee rules; Finance holds obligations and payments; **Membership records the consequence** (renew, lapse, suspend) **by its own act on Finance evidence (D-132)**.<br><br>**Release scope unchanged:** Finance stays outside release 1 (D-146); release 1 keeps term, renewal, suspension and lapse in the ledger (D-163).<br><br>**Open question (for the Finance slice, not decided):** many statutes **strike a member off for long non-payment**. In the ratified model an unpaid term is **lapsed (still a member), not ended**, and the closed list of ending kinds (resignation, exclusion, death, legacy) has **no "struck off"**. To be decided, with real statutes, before Finance is designed:<br>- a lapse;<br>- a deemed resignation;<br>- or a new ending kind (a ratified-model change). | direct, 2026-11-12: "yes, record it as a new decision" |

### 11.118 Decision D-218 (product principles)

Source: the Principal's product philosophy (2026-11-12), inspired by the Principal's reading of Antonio Gramsci; the Principal DDD review of the same day (five refinements). **Ratified by the Principal on 2026-11-12, with the guarantees note.**

| # | Decision | Provenance |
|---|---|---|
| D-218 | **Adopts the PublicDigit Product Principles** (`docs/publicdigit/architecture/publicdigit-product-principles.md`, revision 2, SHA-256 `19f387681c415891e9625111bdd9663d6e8a40f16a080009aa369a044cf9a2f4`), including the five refinements to principles 0, 3, 6, 7 and 8.<br><br>**(1) What they do:** they guide product design, feature choices, defaults, visibility and tactical design reviews. **Every future tactical design assesses the relevant design tests and records any conflict or justified deviation.**<br><br>**(2) What they never do:**<br>- create organisational authority or act on an organisation's behalf;<br>- override an organisation's statutes or rules;<br>- change context ownership or boundaries;<br>- authorise implementation;<br>- add features to release 1, or change the accepted implementation sequence.<br><br>**The design tests are product-design criteria, not organisational rules, constitutional requirements or universal acceptance conditions.**<br><br>**(3) Precedence:**<br>1. applicable law;<br>2. the organisation's own rules, within the law;<br>3. accepted architecture and domain decisions;<br>4. the principles.<br><br>**Guarantees note (ratified):** the platform's protective invariants (vote secrecy, isolation, append-only history, refusal when unestablished) govern how PublicDigit itself behaves. **Where an organisation's rule would require breaching one, PublicDigit does not provide that function. It never breaches the invariant.**<br><br>**(4) Inspiration, recorded accurately:**<br>- **"Catalyst" is the Principal's image;**<br>- Gramsci's own terms are the "Modern Prince", the *collective intellectual*, hegemony through consent, and democratic centralism "in movement" as against bureaucratic centralism (not Bordiga's "organic centralism").<br><br>**(5) Unchanged:** D-211 and D-217 (the core-domain classification), D-147, and every accepted design. | direct, 2026-11-12: "ratify D-218 with the guarantees note and commit" |

### 11.119 Decision D-219 (slice 2: four Principal answers; slice 1 accepted)

Source: Principal DDD review "Slice 1 closure and Slice 2 decision" (2026-11-12), whose recommendations the Principal accepted ("I accept the recommendations written in the document"). Answers Q-S2-1 … Q-S2-4 of `docs/publicdigit/architecture/reviews/2026-11-12-platform-organisation-routing-isolation-tactical-design.md`.

| # | Decision | Provenance |
|---|---|---|
| D-219 | **(0) Membership slice 1 (PBDIGIT-343) is accepted**, with the qualifications recorded in its plan's task 10. It is not production-ready.<br><br>**(1) Q-S2-1, derived ledger rule (option A).** In release 1, **every organisation served through the Platform registry uses the Membership ledger.** "Its authoritative store is the ledger" (D-160, gate C-1) is **derived from registry service; no separate flag is stored.** **Condition: enforced, not assumed:**<br>- provisioning cannot mark an organisation `operational` before its organisation database, the Membership ledger schema, its identity row and its ledger clock row are in place;<br>- no legacy organisation can receive a registry entry in release 1;<br>- if the rule cannot be established, Membership fails closed (`SOURCE_NOT_LEDGER`).<br><br>The cutover of existing organisations (C-1 … C-10) stays outside release 1 and may need stored state then.<br><br>**(2) Q-S2-2, one shared hostname (option B).** The person selects an organisation after login. **Every selection is checked against the account's current bindings** (ISO-3). A URL, header, body parameter or stale session never establishes it alone. Per-organisation hostnames may be added later without changing the model.<br><br>**(3) Q-S2-3: the application-level emergency route (D-170, D-174 … D-188) is deferred from release 1.** This settles D-193 (5).<br>**Not deferred:** backups, monitoring, database recovery and authorised technical operations under the joining grant (D-166 (1), ISO-8). These are operational duties, distinct from emergency access to organisation content.<br><br>**(4) Q-S2-4, one PostgreSQL cluster with a separate database per organisation (option A).** **The cluster is a shared failure domain:** an outage affects every organisation on it. Backup and restore are per organisation database and must be rehearsed before launch. | direct, 2026-11-12: Principal accepted the review's recommendations |

### 11.120 Decision D-220 (clarifications of D-217 and D-218)

Source: Principal DDD review "what to do now" (2026-11-12). **D-217 and D-218 stand as decided; nothing in them is rewritten.** On ratification, the D-218 document gets revision 3 with the exact wording below, and the fingerprint in D-218 is re-pinned by an appended note.

| # | Decision | Provenance |
|---|---|---|
| D-220 | **RATIFIED by the Principal, 2026-11-12.**<br><br>**(1) D-217 classifies business capabilities, not bounded contexts.**<br>- A core capability may be delivered by several contexts, **each keeping its ownership**.<br>- Where D-217 names a context (Governance, Voting, Contestation, Adjudication), it means the capability that context owns.<br>- **Participatory motion-making:** Deliberation, a supporting context, owns drafting, discussion and co-signatures before submission; Governance owns the motion from submission (D-51).<br>- **Dues and standing:** Governance owns the fee rules (rules on file); Finance owns obligations and payments. **The written rules choose one of D-132's two arrangements:**<br>&nbsp;&nbsp;- **(A)** arrears change membership status **only by Membership's own act on Finance evidence**;<br>&nbsp;&nbsp;- **(B)** membership continues, and Election obtains a Finance settlement fact instead.<br>&nbsp;&nbsp;**This corrects the precision of D-217's "Membership records the consequence (D-132)", which describes arrangement A only.** D-217's classification is unchanged.<br>- **Financial transparency:** Finance owns the financial facts. **Who may see them follows the organisation's rules; no decision yet designs that capability** (Finance is outside release 1, D-146). **No ownership moves to Governance or any other context.**<br>- **D-217 never justifies merging contexts.**<br><br>**(2) D-218 principle 0, replacing "How levels 2 and 3 meet":**<br>- **Organisational rules govern organisational affairs:** who has authority, what may be decided, and how the organisation operates (D-1a, D-97, D-167, D-168).<br>- **Platform guarantees limit which functions PublicDigit provides:** vote secrecy, isolation between organisations, append-only history, refusal when an answer cannot be established.<br>- **Architecture implements those guarantees. It gives PublicDigit no authority over the organisation's affairs.**<br>- **Product principles guide design within those boundaries.**<br><br>This is **not** a rule that PublicDigit's architecture outranks an organisation's constitution. It states the limits of the service PublicDigit is willing and able to provide. Where a rule asks for a function outside them (for example a voter-to-ballot list), PublicDigit does not offer it, and the organisation remains free to act outside the platform.<br><br>**(3) D-218 principle 8: the resignation bullet is replaced by these bullets** (the current text states unconditionally what D-194 states only where the rules are silent):<br>- **Where the organisation's rules are silent, resignation is the member's own act:** it takes effect on the member's declaration, without any body's decision (D-194 (1)).<br>- It is recorded by the member (self-service, the `ownAct` competence of D-203, ratified but not yet appended to the Governance thin slice) or by an empowered recording office (D-194 (1)).<br>- **Where the rules provide for resignation, they govern** (D-203 `ruleRef`), subject to applicable law.<br>- [LQ] counsel to confirm the statutory right to leave and its effective time (D-194).<br>- The ratified Membership architecture is unchanged. | direct, 2026-11-12: "ratify D-220 and D-221, approve the plan and commit" |

### 11.121 Decision D-221 (Q-S2-5: central organisation job queue)

Source: slice 2 delta revision 3, §3.10 … §3.10.2 (`docs/publicdigit/architecture/reviews/2026-11-12-platform-organisation-routing-isolation-tactical-design.md`); Principal DDD review of 2026-11-12, which recommends yes with five conditions. **Compatible with D-164 and D-219; changes neither.**

| # | Decision | Provenance |
|---|---|---|
| D-221 | **RATIFIED by the Principal, 2026-11-12.** **The queue for organisation jobs is held in the central database:**<br>- the table `organisation_jobs`, used only by the separate queue connection `organisation`;<br>- failures in the standard `failed_jobs`, identified by `connection = 'organisation'`.<br><br>**This is transport infrastructure, not an organisation's business record (D-164).** **Conditions, all required:**<br>**(1)** only identifiers and transport metadata are stored centrally: organisation id, operation key, aggregate ids, attempt data;<br>**(2)** no Eloquent model, personal data or business content in any payload, including failed-job payloads;<br>**(3)** every attempt resolves the organisation again through the Platform registry (`ResolutionService`); nothing about routing is taken from the payload;<br>**(4)** failed-job storage follows the installed Laravel mechanism (one global failer, verified 12.71.0) and is proved by test T-23;<br>**(5)** work that depends on a committed organisation transaction is produced through that organisation's outbox; direct dispatch inside an open organisation transaction is refused (T-24, T-25).<br><br>**The legacy queue connection (`sync`) and its behaviour are unchanged** (T-19). **Revisit** if an organisation's data obligations ever forbid even identifiers centrally; the alternative is a queue in each organisation database. | direct, 2026-11-12: "ratify D-220 and D-221, approve the plan and commit" |

**Appended note to D-218 (2026-11-12, after D-220):**
- The principles document is now **revision 3**, applying D-220 (2) and (3).
- **Fingerprint:** revision 2 `19f387681c415891e9625111bdd9663d6e8a40f16a080009aa369a044cf9a2f4` → revision 3 `0465df57ec3680adca886295e73c3f586782d88fb7cfa01498c9ce0542ed507d`.
- D-218's text is unchanged; this note records the only later change.

### 11.122 Decision D-222 (slice 2: the Laravel multi-database mechanism is custom)

Source: evaluation `docs/publicdigit/architecture/reviews/2026-11-12-platform-laravel-multi-database-mechanism-evaluation.md` and its probe evidence; the Principal DDD review of 2026-11-12, recommendations accepted by the Principal.

| # | Decision | Provenance |
|---|---|---|
| D-222 | **Option B is chosen: a small custom Laravel integration.**<br>- `ServedOrganisationRepository`, `ResolutionService`, an immutable `OrganisationContext`, and an `OrganisationConnectionFactory` that creates **one connection name per organisation** and **never re-points a shared name**;<br>- request and job middleware establish and clear the context.<br><br>**Spatie Laravel Multitenancy is not installed for this purpose.**<br><br>**Preserved:**<br>- the explicit connection per organisation;<br>- Laravel's default connection stays central;<br>- every accepted isolation rule (ISO-1 … ISO-11, D-219, D-221).<br><br>**T-26 is added as an executable proof obligation:** a connection object held from organisation A's context, used after organisation B's work starts, still reaches A only (the probe of the evaluation, §2).<br><br>**Technical choice only:** no ownership, topology or accepted rule changes. | direct, 2026-11-12: Principal accepted the review's recommendations ("I approve option B …") |

### 11.123 Decision D-223 (late recording of a scheduled resignation; clarifies D-205 (2))

Source: reconciliation `docs/publicdigit/architecture/reviews/2026-11-12-integrated-tactical-baseline-reconciliation.md` §3; the Principal DDD review of 2026-11-13 (option 1 recommended), accepted by the Principal.

| # | Decision | Provenance |
|---|---|---|
| D-223 | **D-205 (2) reads: `End(resignation)` from a scheduled resignation declaration (D-204), recorded on or after its effective date, never before.**<br><br>**A recording after the effective date is backdating under D-5(b):**<br>- `decidedAt` = the declaration date;<br>- `effectiveAt` = the scheduled date;<br>- `recordedAt` = the actual recording time.<br><br>**Not broadened:**<br>- scheduled resignation only;<br>- D-205 (1) unchanged (nothing future-dated);<br>- every other fact keeps the existing guard.<br><br>**The knowledge boundary keeps the answers truthful:** `closedThrough` cannot pass the effective date until the End is recorded (D-209, MI-10), so no answer "as known at τ" ignores it.<br><br>**Proof:** MI-1 (read with "on or after") and MI-15a … f, appended to M-TDD-01 by a status note (fingerprint `56c7840923531ca5…` → `8863c22a87d9cf7f…`). | direct, 2026-11-13: Principal accepted the review's recommendations (option 1) |

### 11.124 Decision D-224 (Decision G: Reference Geography is prioritised; D-147 unchanged)

Source: the Principal DDD review of 2026-11-13, accepted by the Principal. Settles Decision G and finding G-1 of the reconciliation.

| # | Decision | Provenance |
|---|---|---|
| D-224 | **Reference Geography is prioritised as a standalone central context.** Order of design work:<br>**(1)** the **minimum Identity person-reference contract** that Geography's approval roster needs (G-1, U-2). **Not an Identity redesign;**<br>**(2)** Reference Geography's standalone tactical completion against D-93 / v3.11, with its own proofs (PO-1 … PO-7);<br>**(3)** its implementation, test-first.<br><br>**Then** Membership (after Platform, Organisation and Governance dependencies), the Forum and the Newsletter, as before.<br><br>**Platform slice 2 (PBDIGIT-345) continues in parallel.**<br><br>**D-147 unchanged:** Geography–Organisation integration (K-9, coverage, allocation rules) stays a later release. **Geography never decides belonging** (D-79, D-80). | direct, 2026-11-13: Principal accepted the review's recommendations ("prioritise Geography") |

### 11.125 Decision D-225 (Identity → Reference Geography: the platform-level person reference)

Source: `docs/publicdigit/architecture/reviews/2026-11-13-identity-platform-person-reference-for-reference-geography.md` (D-224 (1)).

| # | Decision | Provenance |
|---|---|---|
| D-225 | **The minimal Identity contract IG-1 … IG-6 is ACCEPTED.** Accepted text: SHA-256 `15d31dc79bc29c942f51b1d281bbef6680c9c4def37d93c6dd1c62d57db26f72`; with its status line `60d32826d5fcf10792e16b70e3f938df7708e066eb810612d23770bb30522d4f`.<br><br>**Q-IG-1 = (a):** a platform-level context receives **one opaque `ContextPersonRef` per (Person, context)**:<br>- never reused, resolvable only by Identity, no reverse lookup;<br>- **never the bare `PersonId`** (consistent with D-75's per-consumer pattern).<br><br>**Q-IG-2 = yes:** Geography stewards, second persons and matter reviewers act **through their own Identity Account** (`ActingContextRef`), never a `PlatformOperator` identity (D-193 H-3). D-88 compares Identity's canonical Persons.<br><br>**Adds** to Identity:<br>- one reference kind;<br>- the query `ActingContextRef`;<br>- the notices `PersonsMerged` and `PersonMergeReversed`, emitted only by Identity's explicit merge act (C-5). The merge procedure P-I3 stays deferred, and until it exists no notice is emitted.<br><br>**Changes** no Identity aggregate, invariant or accepted flow, and no Geography rule.<br><br>**Closes:** baseline U-2, reconciliation G-1, and the v3.11 §8 [TU].<br><br>**Proof:** IG-P1 … IG-P8 (not executed). **Residual risk, accepted:** two Accounts of one person that Identity never merges are not detected (I-TDD-02 §0 item 5). | direct, 2026-11-13: "accept the contract with Q-IG-1 (a) and Q-IG-2 yes" |

### 11.126 Decision D-226 (Reference Geography standalone completion accepted; Q-G-2, Q-G-1)

Source: `docs/publicdigit/architecture/reviews/2026-11-13-reference-geography-standalone-tactical-completion.md` (D-224 (2)); Principal DDD review of 2026-11-13, accepted by the Principal.

| # | Decision | Provenance |
|---|---|---|
| D-226 | **The standalone tactical completion of Reference Geography is ACCEPTED** (text with its clarifications: SHA-256 `8feb5a7c835ba8762bf986d71fa9ef67397d2e3ef7e489215e10966727fd2fd7`). It consumes v3.11 (D-93), which governs where they differ.<br><br>**§8 (G-0 … G-8) is the approved implementation sequence,** strict TDD. **G-0 starts now** (story PBDIGIT-346).<br><br>**Q-G-2 = YES:** G-0 creates a minimal Identity Person, one per legacy `users` row, lazily. **Safeguard:** a transitional mapping, never proof that one human holds one account. Two references mean "not known to be the same person". The independence check and its record say "as known to Identity at roster version v" (§5a). IG-4 / IG-5 unchanged.<br><br>**Q-G-1 = as recommended:**<br>- World; the five M49 regions (UNSD names, source-attributed); ISO 3166-1 countries and areas; Nepal's territorial scheme, re-entered as evidenced revisions;<br>- **every claim needs evidence competent for that fact and level**; the existing seeder is input, not evidence;<br>- further countries on a customer need.<br><br>**Clarification A:** claims are fully immutable; publication adds a `refgeo_publications` row and changes no claim.<br><br>**Unchanged:** D-93, D-147, D-224, D-225; the legacy `App\Contexts\Geography` is not patched. | direct, 2026-11-13: "accept the design with Q-G-2 yes and Q-G-1 as recommended" |

### 11.127 Decision D-227 (authority and evidence time; targeted amendment of v3.11 §5)

Source: G-2c open questions Q3 and Q4 (`developer_guide/reference_geography/04_g2c_validator.md`); Principal DDD review of 2026-11-13; ratified by the Principal.

| # | Decision | Provenance |
|---|---|---|
| D-227 | **Amends v3.11 §5's read-set row "Evidence citing mandates and rules → those registry claims at the claim's valid time", and the §5.2 queries `competence(issuer, kind, t)`, `mandate(m, t)` and `rule(r, t)`, for authority-dependent instruments:**<br>**(1)** an issuer's **territorial competence** (D-82) is assessed at **the date the instrument was issued or adopted**;<br>**(2)** the **mandates and precedence rules relied on** for that instrument are assessed at that same date;<br>**(3)** an evidence version representing an authority-dependent instrument records its **issuer and issue/adoption date**. Evidence types where these do not apply (e.g. a duplicate-search assessment) carry none;<br>**(4)** a **dispute** on relied-upon evidence is recorded and visible. **It does not by itself change a value, prove a claim false or invalidate it.** The validator never adjudicates disputes or creates authority.<br><br>**Unchanged:**<br>- the claim's own effective interval and every other v3.11 rule;<br>- the reads are still recorded as dependencies (§5.2);<br>- D-93 is not reopened. | direct, 2026-11-13: Principal ratified ("D-227 — Authority and evidence") |

### 11.128 Decision D-228 (endings versus corrections: the basis carries the difference)

Source: G-2c open question Q1; Principal DDD review of 2026-11-13; approved by the Principal.

| # | Decision | Provenance |
|---|---|---|
| D-228 | **Within v3.11's insert-only model (§3, §5.1):**<br>- a **real-world ending** is a `none` claim in the EXISTENCE slot from the ending date, **based on the authoritative instrument**;<br>- a **correction** of an erroneous earlier assertion is a `none` claim **with a correction basis** (v3.11 §3: a withdrawal rests on "instrument or correction"); a `Correction` basis kind makes this explicit;<br>- **published claims are never edited**; if the end is known when the place is entered, a bounded existence interval remains valid;<br>- a **succession** is recorded separately: its event kind and successor references. **Division, merger and absorption need successors and end the predecessor;** a partial split (v3.11 §3) names successors and the predecessor continues (closure document G-5, `SuccessorSet`). No other event kinds. | direct, 2026-11-13: Principal approved ("Q1 — Endings and corrections") |

### 11.129 Decision D-229 (Q-DS: the duplicate search is supplementary, not a basis)

Source: the G-2 acceptance review, revision 2, §4 (Q-DS, a genuine conflict between v3.11 I-4 and D-82 / v3.11 §3 under the one-basis claim model); Principal DDD review of 2026-11-13; approved by the Principal.

**This is a new Principal decision.** It amends I-4. The original I-4 wording permitted a duplicate-search assessment *instead of* an instrument.

| # | Decision | Provenance |
|---|---|---|
| D-229 | **Q-DS Option A (cumulative evidence). Amends v3.11 §1 I-4; consistent with D-82, D-227 and the §3 basis column:**<br>**(1)** every new geographical **Existence** claim cites a **competent establishing instrument** (D-82, D-227, §3 "Territorial");<br>**(2)** where applicable, a recorded **duplicate-search assessment** is **additional** evidence that the place is not already represented in the atlas. It is recorded as a Revision assessment, and **never substitutes for the instrument**;<br>**(3)** a duplicate-search assessment **alone never establishes** a geographical unit;<br>**(4)** "establishing instrument" **does not mean only the original founding document**: a later competent official instrument or source qualifies if it genuinely establishes the fact and meets the authority and evidence rules;<br>**(5)** no weakening of D-82 and no generic `Other` exception. The F-2 rule stands: only an explicitly identified, attributed cartographic source may support a **Boundary** as a non-instrument basis, and only that claim kind. A withdrawal rests on an instrument or a correction (§3, D-228).<br><br>**Also accepted with it:** G-2 findings F-1 (option (a): a country change re-checks the subtree) and F-2 (the narrowed boundary basis).<br>**Unchanged:** D-82, D-83, D-91, D-227, D-228, Q2. | direct, 2026-11-13: Principal approved ("I approve Q-DS Option A (cumulative evidence)") |

### 11.130 Decision D-230 (Q-G3-1: judgment matters are classified conservatively)

Source: the G-3 tactical assessment (`docs/publicdigit/architecture/reviews/2026-11-13-reference-geography-g3-tactical-assessment.md`, Q-G3-1); Principal DDD review of 2026-11-13; adopted by the Principal.

| # | Decision | Provenance |
|---|---|---|
| D-230 | **Applies D-84a. Who classifies a judgment matter (fail closed):**<br>**(1)** a matter is a **judgment matter** when a recognised trigger exists (a dispute, an objection, a missing-unit submission, a precedence assessment), when **anyone involved flags** it as involving competing positions, or when competing evidence leaves **reasonable doubt** whether it is routine;<br>**(2)** the classification **cannot be removed** by the submitter, preparer, assessor or a potentially interested steward;<br>**(3)** an uncertain matter **stays a judgment matter until an independent, authorised person resolves it.** A steward with a relevant interest never decides that classification;<br>**(4)** with **no eligible independent decider,** the decision is **refused or held.** It never silently proceeds.<br><br>**Authority check (Session A, from D-84a):**<br>- the fallback route already exists: a non-conflicted steward, **or a matter reviewer appointed by the platform owner for that matter alone**, who declares independence;<br>- the platform owner **appoints**; the reviewer **decides** that matter only;<br>- **no decision defines an authority to *remove* a classification.**<br><br>**So the implementation offers no removal at all.** This is stricter than (3) and needs no new authority. An independent steward or reviewer decides the matter itself, as a judgment matter. Reclassifying would only ever help a conflicted person decide it.<br><br>**Unchanged:** D-84, D-84a, D-88, D-89, D-90. | direct, 2026-11-13: Principal adopted ("I accept the recommendations written in the document": the Q-G3-1 recommended policy) |

### 11.131 Decision D-231 (G-7: display names of the five level-1 regions — D-87 extended)

Source: the G-6c acceptance audit and G-7 decision brief (Reference Geography tactical baseline v3.11 §9 "Not decided (kept open): names of the five regions"; §17); Principal DDD review of 2026-11-14; approved by the Human Arb Chief ("G-7 policy approved: Option A — Extend D-87").

| # | Decision | Provenance |
|---|---|---|
| D-231 | **Option A: D-87 is extended to the five level-1 regions (D-85: Africa, Americas, Asia, Europe, Oceania).** The name shown to users for a level-1 region is the **Unicode CLDR** display name **in the user's language**, resolved exactly as for countries and areas (v3.11 §9: the locale chain, the short form falling back to the standard form, the marked platform fallback). The UN M49 names are kept as **attributed alternative names** (SOURCE_NAME). PublicDigit authors no region name. D-87's own text is unchanged; any further exception still requires an explicit Principal decision. Not covered: names of territorial units below country level (v3.11 §11), and the starting value of the platform default locale (both G-8). | direct: "G-7 policy approved — Option A — Extend D-87", 2026-11-14 |

### 11.132 Decision D-232 (G-8: default locale, languages, sub-country names, entries outside ISO 3166-1)

Source: the G-8 decision brief (G-7 completion report, 2026-11-14; v3.11 §9, §17; D-86 (4)); answered by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-232 | **(D1) The platform default locale starts as `en`.** Published as the PLATFORM_DEFAULT_LOCALE fact (a non-structural revision); used only when a user's locale chain has no CLDR name, and always marked PLATFORM_FALLBACK. A later change is an ordinary governed revision.<br>**(D2) The initial CLDR display names are loaded for the platform's interface languages only: German (`de`), English (`en`) and Nepali (`ne`)**, from one CLDR release (the newest at load time), standard and short forms where CLDR has them. Further languages are later non-structural revisions.<br>**(D3) Units below country level (v3.11 §17, Nepal's provinces, districts, local levels) carry official source names only** (the competent Nepali authority's names, in Nepali, plus an official romanisation where one is published), as attributed SOURCE_NAME claims; **no display-name rule** for them is defined now (CLDR subdivision names may be considered later).<br>**(D4) Entries outside ISO 3166-1 (e.g. Kosovo, XK) are admitted only on a customer need,** each by its own explicit Principal decision (D-86 (4)). | direct: "D1 en, D2 option a, D3 option a, D4 on customer need", 2026-11-14 |

### 11.133 Decision D-233 (PBDIGIT-345 task 10: the Platform–Membership routing contract)

Source: `docs/publicdigit/architecture/reviews/2026-11-14-platform-membership-routing-contract-proposal.md` (Stage A, commit `f7ac00787`) and the Principal DDD review of it; answered by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-233 | **(D-1) Platform is an OPEN HOST.**<br>- Platform publishes the organisation-routing contract: `RoutedOrganisation` (application level, Laravel-free) and `RoutedOrganisationConnection` (infrastructure level, a narrowly scoped published integration contract, explicitly allowlisted).<br>- Organisation-owned contexts consume it through their **own Infrastructure adapters** only. Platform depends on no business context.<br>- Membership's Domain and Application never see Laravel's `Connection` or Platform implementation details.<br>**(D-2) M-2 re-checks the registry on every call** (ResolutionService through the published contract). Correctness takes precedence over one central read.<br>**(D-3) C2's accepted check order is preserved.** No organisation context answers `CROSS_ORGANISATION`. `SOURCE_NOT_LEDGER` answers a call where the routed context exists but its organisation is not registry-routable now. The non-registry case must be representable in the existing Platform design; no context is invented for a test.<br>**(D-4) T-12 is two suites:** the 135 slice-1 tests unchanged, plus an integration suite on real organisation databases through the connection factory.<br>**Condition:** the consistency between the registry check and the connection is defined and tested before Stage B (proposal §8). | direct: "I accept the recommendations" (Principal DDD review of task 10 Stage A, recommending D-1 A, D-2 A, D-3 and D-4 as proposed, plus the consistency condition), 2026-11-14 |

### 11.134 Decision D-234 (PBDIGIT-345 task 12, T-17: how a restored organisation database returns to service)

Source: the task 12a report (2026-11-15), Options A and B; the Principal DDD review recommending A; answered by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-234 | **Option A: restore IN PLACE.** The accepted locator rule is **unchanged:** written once, by provisioning only (D-193 scenario 9; `LocatorAlreadyAssigned`). No relocation transition.<br>**The restore drill** restores a backup into an isolated **scratch** database that no registry entry points to, so it is **never routable**. It verifies the identity row and the L-1 facts on the copy, then removes the copy. It is a backup-verification exercise only.<br>**A real recovery:**<br>- the organisation is first taken out of routing (`SchemaState` → `migration-failed`; status unchanged), through the operator channel under the joining grant;<br>- the backup is restored into **its own** database at its own locator;<br>- it returns to routing **only** through the existing `migration-repair` (re-applied migrations, identity binding verified, L-1 readiness facts), never by manual activation.<br>**Consequence accepted:** an in-place restore overwrites the damaged database; keep a separate copy first if it must be investigated. **Option B (relocation)** stays out unless investigating damaged databases becomes a business need, by its own decision. | direct: "Option A, proceed with the restore drill T-17", 2026-11-15 |

### 11.135 Decision D-235 (PBDIGIT-345 accepted: release 1, slice 2, Platform routing and organisation isolation)

Source: the task 14 acceptance package (`81a8a336f`; evidence `docs/publicdigit/platform/evidence/2026-11-15-pbdigit345-task14/`); the Principal DDD review recommending acceptance; answered by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-235 | **PBDIGIT-345 is ACCEPTED** as a completed implementation and evidence slice (tasks 0–14).<br><br>**Basis** (the implementer's own verification, **not** an independent audit):<br>- isolated PostgreSQL cluster 410 and database-free 560 tests passed;<br>- 22 task 14 checks passed over committed content;<br>- evidence checksums verified;<br>- T-1 … T-26 mapped to passing tests;<br>- all 53 D-193 obligations individually classified (47 out of scope, 3 not proven, 3 blocked, 0 failed, 0 wholly proven);<br>- the 4 known architecture-suite failures retained and documented.<br><br>**This acceptance does NOT:**<br>1. declare the 53 D-193 obligations fulfilled;<br>2. close PBDIGIT-351, 352 or 353;<br>3. authorise production deployment;<br>4. authorise operational organisation migrations;<br>5. establish Platform Owner authority;<br>6. establish production Identity bindings (PBDIGIT-349);<br>7. accept the Geography source-permission and migration-approval gaps;<br>8. represent the four architecture failures as passing.<br><br>**PBDIGIT-351 stays a go-live blocker:** restore drills stay development and test only until its controls are implemented and proven. | direct: "I accept PBDIGIT-345", with the Principal decision text "I formally ACCEPT PBDIGIT-345 … as a completed implementation and evidence slice", 2026-11-15 |

### 11.136 Decision D-236 (release-1 slice S2, Membership lifecycle: Q-1 and EP-01)

Source: the S2 readiness assessment and plan (`docs/plans/20261115-0510-release-1-build-slice-s2-membership-lifecycle-plan.md`, `9a94616a5`); the Principal DDD review; answered by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-236 | **(Q-1) Option A.** "Membership standing" means the **`inForce` and `suspended` intervals already published through C1 / C2** (D-162, CR-02).<br>- S2 makes them accurate through the lifecycle.<br>- **No separate `MembershipStanding` query contract in S2;** C2 is not duplicated; no contract without an accepted release-1 consumer.<br>- A Governance-facing membership query (baseline R-2) is designed when an actual consumer and requirement exist.<br>- **The ratified `Standing` keeps its meaning: dues standing, unused in release 1.**<br><br>**(EP-01) The S2 plan is APPROVED in full, S2-1 … S2-6, unchanged:**<br>1. Renew and the admission-term rule;<br>2. Suspend / Restore;<br>3. resign now (including self-service) and record a death;<br>4. scheduled resignation (withdrawal, execution, late execution);<br>5. Correct / Void with recording authority;<br>6. Membership's side of Governance-pushed decisions (exclusion, grouped renewals, Annul), **with test producers only until Governance S3; no substitute Governance authority or producer.**<br><br>Every act uses `AuthorityCheckPort`; the production adapter stays **unbound and fail-closed until S3** (G-3). Development and test only. | direct: "Option A for Q-1; plan approved, start S2-1", 2026-11-15 |

### 11.137 Decision D-237 (PBDIGIT-354 Q-2: correcting a Renew's `until`, D-177 row 20)

Source: the S2-1 report and plan §7a (`docs/plans/20261115-0510-release-1-build-slice-s2-membership-lifecycle-plan.md`), Options A and B; the Principal DDD review recommending A; answered by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-237 | **Q-2 Option A.** For D-177 row 20 ("Correct a Renew's `until`"):<br>**(1)** a Correct of a Renew may set its `until` to **any date strictly after that renewal's start (`effectiveAt`), or to open-ended (∞)**;<br>**(2)** D-205's rule (an effective date not after its decision date) applies to **effective dates**. It does **not** stop a corrected `until` from lying after the correction's decision date: a term's end is not an effective date;<br>**(3)** the original Renew and its Correct stay **separately and historically traceable**. The Correct is a new append-only fact; nothing is overwritten or erased; `knownAt(τ)` before the Correct's recording still shows the original `until`;<br>**(4)** the existing correction, provenance, temporal-resolution and append-only rules are otherwise unchanged (decision date, effective date and corrected end date stay distinct).<br>**Implementation:** S2-5 (Correct / Void). Until then the kernel keeps refusing (`CorrectionOfRenewNotSupported`). **No accepted decision is reopened.** | direct: "I approve Q-2 Option A. Record this as my Principal decision", 2026-11-15 |

### 11.138 Decision D-238 (PBDIGIT-354 Q-3: Membership's authority contract aligned with Governance's AuthorityCheck before S2-3)

Source: the S2-3 readiness finding (plan §7b, `99d854009`), Options A–C; the Principal DDD review recommending A; accepted by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-238 | **Q-3 Option A.** S2-3 is delivered in two parts:<br>- **S2-3a:** Membership's consumer-owned authority port and its persisted evidence are aligned with the accepted AuthorityCheck (D-208 §1–§2, C-1a; D-203). The **request** carries the act kind, the actor and the **subject** (`requestRef`: the member's `PersonRef`, the period where applicable, a resignation's declared effective date where applicable, a request id). The **answer** keeps the six ratified fields and adds the **basis**: `outcome` (Authorised · NotAuthorised · **Undetermined**), `evaluatedFor`, `competenceKind` (incl. **`ownAct`**, valid **only** for self-service `record-resignation` with actor = subject), `decisionRef`, `evidence`;<br>- **S2-3b:** resign now (self-service and recorder) and record a death, on that contract. **After S2-3a is reviewed.**<br><br>**Rules:**<br>- Admit, End, Renew, Suspend and Restore keep their behaviour, **except that a pull exclusion is refused:** `exclude-member` is Governance-push only (S2-6);<br>- End asks `record-resignation` / `record-death` by kind, not one generic act;<br>- **historical evidence stays readable; a missing basis means "not recorded"** and is never reconstructed, inferred or backfilled; no fact is rewritten;<br>- no new authority, no Governance bypass, no production adapter. Production stays fail-closed until S3.<br><br>This aligns a technical contract with accepted decisions. **It does not change who has authority.** | direct: "I accept the recommendations written in the document" (the document: "The Principal approves Q-3 Option A"), 2026-11-15 |

### 11.139 Decision D-239 (PBDIGIT-354 Q-4: the calendar that decides a scheduled resignation is due)

Source: the S2-4 preflight (plan §7c, `930afb435`), Options A–C; the Principal DDD review recommending A; accepted by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-239 | **Q-4 Option A.**<br>- Membership defines and owns a **consumer-side port `OrganisationCalendar`**: *"what is this organisation's local calendar date at instant t?"*<br>- **Organisation (S4) owns the production implementation**, because it owns the organisation's own settings.<br><br>**Membership must not:** read the legacy central `organisations` table (incl. `organisations.timezone`); own an organisation-wide time-zone setting; use UTC as a universal substitute.<br><br>**Until S4 provides the implementation, execution stays fail-closed:** production keeps `NoDueScheduledResignations` (nothing can be scheduled in production before S3 anyway). Development and tests use an explicit test calendar.<br><br>Authorises S2-4 (S2-4a … d) with the production calendar binding deferred to S4. Z1 (2026-10-09) is **superseded only in its source** (`organisations.timezone`); the principle "the domain never sees a time zone" stands. | direct: "I accept the recommendations written in the document" (the document: "Q-4 APPROVED: Option A"), 2026-11-15 |

### 11.140 Decision D-240 (PBDIGIT-354 Q-5: a competing Membership End while a scheduled resignation is pending)

Source: the PBDIGIT-354 S2-4d finding (plan §7d), Q-5 Options A–C; the Principal DDD review recommending A; approved by the Human Arb Chief on 2026-11-15.

| # | Decision | Provenance |
|---|---|---|
| D-240 | **Q-5 Option A.**<br><br>**The rule:** while a `ScheduledResignation` for a Membership period remains `scheduled`, Membership **refuses any other Membership End for that same period whose effective date is on or after the scheduled resignation date.**<br>- It applies to an immediate resignation, a death-related Membership End and a Governance-pushed exclusion alike.<br>- The refusal makes clear that **the scheduled resignation takes effect first**.<br>- The declaration stays pending. The competing command neither executes it nor substitutes another effective date.<br>- The confirming process then records it as `End(resignation)` on the member's declared date.<br><br>**Temporal boundary:** an otherwise valid End effective **strictly before** the scheduled date keeps the accepted behaviour: the period ends earlier and the declaration becomes `superseded` (MI-3). Unchanged.<br><br>**Death-fact distinction:**<br>- Recording a death as a fact about a person is **not** a Membership End. D-240 does not prohibit recording that fact, including after the scheduled date.<br>- What it prohibits is a death-related Membership End effective on or after the pending date being used to displace the scheduled resignation.<br>- The person-related death fact and the Membership ledger End are distinct records, and stay distinct in implementation and audit history.<br><br>**Governance distinction:** a Governance-pushed exclusion is a Membership-ending action, not a person fact. If it is effective on or after the pending date, Membership refuses it as inapplicable because the scheduled resignation takes effect first. Governance's competence and the push authority boundary are unchanged.<br><br>**Implementation constraints:**<br>- enforce in the Membership domain / command boundary, test-first, within the S2-4 and ledger-clock concurrency model;<br>- the check and the competing End are protected against races with execution;<br>- no organisation-calendar dependency: the competing effective date is compared with the declaration's scheduled date;<br>- append-only facts, provenance, authority checks, period identity and fail-closed behaviour are preserved, and no declaration or historical fact is rewritten or erased.<br><br>**Scope:** resolves Q-5 for S2-4 and PBDIGIT-354. No new authority source; no change to the meaning of a death fact or to Governance's authority; no production calendar binding. | direct: "I approve Q-5 Option A for PublicDigit Membership S2-4. Prepare the exact decision record and the Session A implementation instructions. Preserve the distinction between a death fact and a Membership End." (Human Arb Chief, 2026-11-15) |

### 11.141 Decisions D-241 … D-243 (PBDIGIT-354 S2-5: Q-6, Q-7, Q-8, the scope of Correct / Void in release 1)

Source: the S2-5 preflight (plan §7e, `46cf8cc8c`), Options A–C / A–B; the Principal DDD review recommending A for each; accepted by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-241 | **Q-6 Option A.** **A Suspend's dates (its start and its restriction end) cannot be corrected in release 1.** A wrong suspension is **Voided** and recorded again; a restriction that should end earlier gets a **Restore**. The kernel refuses a Correct of a Suspend. D-177 row 14 (a Correct changes a **Restore's** date) is unchanged and is implemented. | direct: "I accept the recommendations written in the document" (the document: "Q-6: Option A — a Suspend's dates cannot be corrected in Release 1. Void an incorrect suspension and record it again; use Restore to end a restriction earlier."), 2026-11-16 |
| D-242 | **Q-7 Option A.** **A Renew's start date cannot be corrected.** A Correct of a Renew corrects **only its `until`**, under D-237. A wrong start: Void the Renew and record the correct renewal. A Correct of a Renew therefore always means its `until`; no "which date" field is needed. | as D-241 ("Q-7: Option A — a Renew's start date cannot be corrected. Correct only its until boundary under D-237."), 2026-11-16 |
| D-243 | **Q-8 Option A.** "A Void is reported to the organisation" (D-206) is met in S2-5 by:<br>- recording the Void with the responsible officer, the authority answer and the supporting evidence reference (the "recorded from evidence, challengeable" marking, D-148 / D-159);<br>- making its effect visible through the existing C1 membership feed.<br><br>**A dedicated notification is outside S2-5** (backlog PBDIGIT-357). | as D-241 ("Q-8: Option A — record the Void with the responsible officer, authority answer and supporting evidence, and make it visible through the existing C1 membership feed. A dedicated notification is outside S2-5."), 2026-11-16 |

**Still open:** Q-9 (a Correct moving an End onto or after the date of a declaration that End had already superseded), found in S2-5a after the review was written (plan §7e).

### 11.142 Decision D-244 (PBDIGIT-349 R-9: Identity implementation authorisation, I-1 … I-3, development and test only)

*Numbering note (2026-11-16): first written in the Identity branch as "D-241, §11.141". Session A then recorded D-241 … D-243 (Membership Q-6 … Q-8) in the canonical register, so the next free number when this entry was brought into the merge was **D-244**. The decision itself and its effective date are unchanged.*

Source: the I-3 review correction R-9 (the gap between D-200 (7) and the approval recorded in the PBDIGIT-349 plan and story), Options A–C in the Session B decision package of 2026-11-15; the Principal DDD review recommending B; approved by the Human Arb Chief on 2026-11-15. Recorded by Session B in the Identity worktree; **it enters the canonical register only when the Identity branch is committed and merged, and its number must be re-verified then.** Its effect runs from the approval, not from that recording (clause (8)).

| # | Decision | Provenance |
|---|---|---|
| D-244 | **R-9 Option B. Identity implementation authorisation, PBDIGIT-349. Adds to D-200 (7) without rewriting it: D-200's acceptance and conditions stand.**<br><br>**(1) Authorised, for development and testing only:** the Identity tactical design I-TDD-02 (D-200) steps **I-1** (organisation person references), **I-2** (ordinary claims: issue, replace and revoke under `manage-claims`) and **I-3** (claim redemption and the Identity binding). Each step in strict TDD, on its own branch, merged only by the Principal after review.<br>**(2) I-4 is NOT authorised** (Identity's adapter for Platform's `IdentityBindings` and the acting-reference adapter R-1). I-4 needs a **separate Principal decision after I-3 has been accepted.**<br>**(3) Existing tactical choices, recorded:** P-I2 = **L1**, a stored central reference table; the Account is the existing `users` row (transitional).<br>**(4) Still prohibited:** production rollout and production claim issuance; bootstrap claims (I-6); claim-first registration (I-7); the relay of Identity's outbox to organisations before Organisation S4; running Identity's central migrations outside authorised test conditions.<br>**(5) Gates in force:** D-200 (4) B-T1 / B-T2, D-200 (5) PI-1 … PI-48 and the security assessment PI-17b, and every other applicable release gate.<br>**(6) Not ratified here:** the throttling values (5 per code, 10 per client, 900 seconds) stay provisional [TU].<br>**(7) Not decided or established here:** production readiness.<br>**(8) Record:** the Principal's earlier development and test approval (2026-11-15) was recorded in the PBDIGIT-349 plan and story. **I-1 and I-2 were merged into `election-flow-updated` (merge `30d438592`) before this decision entry existed.** The Principal approved Option B on **2026-11-15 (19:08 CET)**; this entry was written into the Identity worktree's copy of the register the same day (19:09 CET). **It takes effect from that approval (2026-11-15)** (Principal's choice, 2026-11-16: "I: From your approval"). **Canonical recording date:** [added when it enters the canonical register on merge]. It is **not backdated**.<br>**(9) Separate decisions:** the acceptance of I-3, its commit and its merge each remain separate Principal decisions. **Development/testing authorisation is not production authorisation; I-3 implementation is not I-3 acceptance; I-3 acceptance is not I-3 merge authorisation.** | *(as reported)* Human Arb Chief, 2026-11-15: decision table pasted by the Principal ("R-9: Option B approved … I-4: separate future approval"), with the Principal's own words "I accept the recommendations written in the document" |

### 11.143 Decision D-245 (PBDIGIT-354 Q-9: correcting an ending after it superseded a scheduled resignation)

Source: the S2-5a finding; the decision paper in the S2 plan §7f (`e2302a27c`); the Principal DDD review recommending A; accepted by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-245 | **Q-9 Option A.**<br><br>**The rule:** Membership **refuses a Correct that would move the end of a membership period onto or after the date of a scheduled resignation of that period which is `superseded`** (superseded because the period ended earlier, MI-3). The refusal says the superseded scheduled resignation takes effect first. The member's declared date stays authoritative (D-201, D-240).<br><br>**The remedy** uses only existing acts, each with authority and evidence:<br>1. **Void** the wrong ending, which reopens the period;<br>2. **record the resignation effective on the declared date**, citing the member's declaration (backdating, D-5(b)).<br><br>**Unchanged:** a Correct to a date strictly **before** the declaration's date; "superseded is final" (M-TDD-01 §5.2, so no revival); the D-240 rule for a `scheduled` declaration.<br><br>**Implementation:** the same check, at the same append point and under the same locks as D-240; judged by period and date (no link column, no migration). | direct: "I accept the recommendations written in the document" (the document: "My recommendation is Q-9 A … refuse the correction and preserve the member's declared resignation date"), 2026-11-16 |

### 11.144 Decisions D-246 … D-250 (PBDIGIT-354 S2-6: the Governance → Membership push, Q-10 … Q-14)

Source: the S2-6 contract preflight (`docs/publicdigit/membership/reviews/2026-11-16-s2-6-governance-membership-contract-preflight.md`, `f74a763ca`); the Principal DDD review recommending Q-10 … Q-13 A and Q-14 deferred; accepted by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-246 | **Q-10 Option A. A pushed Governance part effective in the future is held, not refused.** Membership keeps it as a **pending application outside the ledger** and applies it on its effective date in the confirming step, by the same mechanism as a scheduled resignation (D-204, D-209, D-239). Nothing future-dated enters the ledger (D-205 (1)). **Production execution needs the Organisation calendar (D-239)**, as scheduled resignations do. | direct: "I accept the recommendations written in the document" (the document §5: "Q-10: A"), 2026-11-16 |
| D-247 | **Q-11 Option A. Out-of-order arrival:** a part whose target is not yet applied in Membership (e.g. an Annul arriving before the exclusion it annuls) is **refused as inapplicable ("target not yet applied")**, its outcome recorded. **Governance owns the order of its own decisions and re-sends after the target is applied.** Membership holds no waiting store and is not an ordering engine; no ordering ADR (ADR-MP unchanged). | as D-246 ("Q-11: A") |
| D-248 | **Q-12 Option A. Reporting back:** in S2-6 Membership **records every outcome** (applied / inapplicable + reason) in the organisation's own database and exposes it through a **Membership query port**. **The Governance-facing report (event or query) is designed with its consumer in Governance S3**; no Published-Language contract without an accepted consumer (as D-236 for standing). | as D-246 ("Q-12: A") |
| D-249 | **Q-13 Option A. The push message schema:** Session A drafts a **Membership-consumer schema** from accepted fields only (D-202 §3.1 part record; D-208 §2 subject shapes; D-177 C-3 / M-8 group key) and **submits it for the Principal's approval before any S2-6 code**. The test producer emits the accepted schema; Governance S3's producer conforms or proposes a revision. | as D-246 ("Q-13: A") |
| D-250 | **Q-14 deferred to Governance S3.** Whether and how a **correction of Governance's own record** (rev 5 §3.3, e.g. a mistyped effective date) reaches Membership is decided with S3. **S2-6 applies decisions only.** | as D-246 ("Q-14: Defer to Governance S3") |

**Not changed:** the S2-6 scope (D-236); D-240 / D-245 apply to every pushed End; tribunal exclusion (D-212) still waits.

### 11.145 Decisions D-251 … D-256 (PBDIGIT-359: the migration-approval control) and design approval

Source: the design `docs/publicdigit/architecture/reviews/2026-11-16-platform-migration-approval-control-design.md` (`53a0b7762`) §20; the Principal DDD review of 2026-11-16 recommending adoption of the six answers and approval of the design; accepted by the Human Arb Chief ("I accept the recommendations written in the document", 2026-11-16). **The review labels every answer "A"; the design's letters differ for Q-M-2 and Q-M-3. The decisions below are recorded by substance.**

| # | Decision | Provenance |
|---|---|---|
| D-251 | **Q-M-1:** only the **Human Arb Chief** approves a production migration, for now. Revisit when the Platform Owner (PBDIGIT-360) is decided. | direct, as above |
| D-252 | **Q-M-2: approval is proved by an Ed25519-signed manifest.** The Human Arb Chief alone holds the private key; the deployed application verifies with a **public key held outside the repository**. A Git commit is not approval. A missing key, a missing signature or a failed verification refuses everything. (Design option **B**.) | as D-251 |
| D-253 | **Q-M-3: a database is protected if the environment is not `local` / `testing` (unset = production) OR the target database carries the marker `publicdigit.migration_approval = 'required'`.** Either signal suffices; a classification error counts as protected. (Design option **B**.) | as D-251 |
| D-254 | **Q-M-4: the baseline is every existing migration file, reviewed and signed once by the Human Arb Chief.** Signing is a real approval act; the agent prepares unsigned material only. | as D-251 |
| D-255 | **Q-M-5: execution evidence is an append-only table in each target database** (central and each organisation's own). | as D-251 |
| D-256 | **Q-M-6: `--pretend` is allowed without approval,** provided it is proved to change nothing and to bypass nothing. | as D-251 |

**Design approval:** the design (`53a0b7762`) is **APPROVED for test-first implementation**, with the Principal review's proof obligations:
- every route resolves to the guarded migrator;
- no direct construction bypasses it;
- the marker cannot be removed by an ordinary application migration without approval;
- the private key is never in the repository;
- manifest changes, key rotation and approval references are auditable;
- refusals have no partial effect;
- `--pretend` changes nothing.

**PBDIGIT-359 stays OPEN until Principal acceptance.**

### 11.146 Decisions D-257 … D-259 (PBDIGIT-354 S2-6: the push contract and annulment rules)

Source: `docs/publicdigit/membership/reviews/2026-11-16-s2-6-push-message-contract-proposal.md` (`556b52945`); the Principal DDD review of 2026-11-16 recommending "Approve D-249, Q-15 Option A, Q-16 Option A", subject to implementation checks; accepted by the Human Arb Chief ("I accept the recommendations written in the document", 2026-11-16).

| # | Decision | Provenance |
|---|---|---|
| D-257 | **The push contract version 1 (proposal §3) is APPROVED** as the Governance → Membership Published Language: event type `governance.membership-part`, schema `publicdigit.governance.membership-part` v1. **Subject to the implementation checks** of the review: identity and versioning, organisation and subject isolation, authority kept as evidence, deterministic future-dated and annulment behaviour, group size and transaction boundary, and independent tests of duplicate, conflicting and out-of-order delivery. A check that finds a material ambiguity **stops for a decision; the contract is not silently changed.** | direct, as above |
| D-258 | **Q-15 Option A:** an annulment names its target **by part** (`target.partId`) when the target came from a push, and **by Membership fact reference** (`target.factRef`) for an act recorded directly in Membership. | as D-257 |
| D-259 | **Q-16 Option A:** an annulment arriving while its target part is **held** (D-246, not yet in effect) **cancels the held application.** Nothing enters the ledger; both outcomes are recorded. | as D-257 |

### 11.147 Decisions D-260 … D-262 (PBDIGIT-354 S2-6a closeout: D-247 reading, fingerprint canonical form, Q-18)

Source: the S2-6a implementation record (contract §10, `c3ce3053d`); the Principal DDD review of 2026-11-16 §2; accepted by the Human Arb Chief ("I accept the recommendations written in the document", 2026-11-16). Two of the review's recommendations were conditional; how each condition is met is stated.

| # | Decision | Provenance |
|---|---|---|
| D-260 | **The D-247 reading is CONFIRMED.** `inapplicable(target-not-yet-applied)` is the one NON-FINAL outcome: a redelivery of the same part decides again, so Governance's re-send (D-247) works with idempotency by `partId` (D-257). Every other outcome is final. | direct, as above ("My recommendation is to confirm this interpretation") |
| D-261 | **The content-fingerprint canonical form is APPROVED as written precisely** in the contract §11 (`docs/publicdigit/membership/reviews/2026-11-16-s2-6-push-message-contract-proposal.md`): object keys sorted bytewise at every depth; lists in order; compact; UTF-8 unescaped and not normalised; `/` unescaped; control characters as lowercase `\u00xx`; integers only; null ≠ missing, with every v1 top-level member always sent; no empty objects, no duplicate keys; the top-level `contentFingerprint` excluded; `sha256:` + 64 lowercase hex. **Governance S3 must produce exactly these bytes.** The review's condition ("only after the canonicalisation rules are written precisely") is met by §11. | as D-260 |
| D-262 | **Q-18 Option C:** an annulment by Membership fact names **the person and the fact**: `target = { "personRef", "factRef" }`. **The review's condition is met by the schema:** Governance holds the member's PersonRef (D-208 §2.2); `org_memberships` is UNIQUE (organisation_id, person_ref), so one person has exactly one membership record per organisation; `org_membership_facts` is UNIQUE (organisation_id, membership_id, fact_id). Together they name exactly one fact, inside the organisation only. **This amends contract v1 §3.1 before any producer exists** (no version change). Implementation: the next authorised Membership step; until then a bare `factRef` held by several members stays `target-ambiguous` (fail closed). | as D-260 ("Option C if Governance already holds a stable person reference and Membership can guarantee an unambiguous match") |

### 11.148 Decisions D-263 … D-265 (PBDIGIT-369: the G-M2 Reference Geography read contract)

Source: `docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-g-m2-read-contract-proposal.md` (`e1386f488`). Explicit Principal approval of 2026-11-16 ("Principal approval recorded … G-M2 read contract Approved; G-Q1 Option A Approved; Q-F6 Option A Approved"), confirmed by the Human Arb Chief.

| # | Decision | Provenance |
|---|---|---|
| D-263 | **The G-M2 read contract is APPROVED** (proposal §C): search (`/geography/k/{position}/search`), publication history (`…/publications`), publication detail with D-90 approval status (`…/publications/{publication}`), and the place page's publications. Inertia GET pages, `auth`, pinned by position; published types only; no write, no person data, no domain change. | direct, as above |
| D-264 | **G-Q1 Option A:** a dedicated, read-only `publicationsConcerning(unitId, knowledge, limit)` is added to the published `GeographyReadModel`. Query logic stays in the application / read-model layer; the controller never scans the feed. | as D-263 |
| D-265 | **Q-F6 Option A:** every signed-in user may see publication history and approval status. | as D-263 |

**Not decided:** P-1 (steward appointment) and P-3 (source permissions) stay open. **PBDIGIT-359** remains the production gate for migrations and publication; this approval authorises neither.

### 11.149 Decisions D-266 … D-268 (PBDIGIT-373: working order, Geography design gate, place publications)

Source: `docs/publicdigit/architecture/reviews/2026-11-16-four-context-status-baseline.md` §4 (`1cb6c33df`). Explicit Principal decision record of 2026-11-16 ("Q-G-A Option A — APPROVED; Q-22 YES — APPROVED; Q-23 NO — APPROVED").

| # | Decision | Provenance |
|---|---|---|
| D-266 | **(Q-G-A) The working order of implementation is:** (1) complete Membership S2; (2) Governance S3; (3) Organisation S4; (4) Membership Forum S5; (5) Newsletter S6. **Reference Geography production-readiness work continues in parallel** and does not reopen its design. **Qualification:** this sets the order only. It answers none of Q-17, Q-19, Q-20, Q-21, and it authorises no slice or production release by itself; S3 and S4 follow D-157, D-156 and D-216. | direct, 2026-11-16: "Q-G-A — Option A — APPROVED" |
| D-267 | **(Q-22) The Reference Geography design gate is CLOSED.** D-93 and D-226 remain the design; G-M2 is assessed against them and is no new baseline. **Remaining Geography work is production readiness:** P-1 Platform Owner authority; P-2 the migration-approval control and its acceptance (PBDIGIT-359); P-3 source permissions; P-4 the atomic checkpoint at the first feed consumer; P-5 Organisation integration (later release, D-147). **No production migration, publication, import or source use is authorised by this decision; no new Geography discovery or tactical redesign is authorised.** | direct, 2026-11-16: "Q-22 — YES — APPROVED" |
| D-268 | **(Q-23) No child-change list on a place's publication list.** D-264's subject-based meaning stays: a publication concerns a place when the place is its subject; a change to a child does not concern the parent. Children are inspected through the hierarchy views at a date. **No new read method, prop or frontend contract.** Reconsider only on an evidenced Organisation coverage-review requirement and a new Principal approval. | direct, 2026-11-16: "Q-23 — NO — APPROVED" |

**Not decided (stay OPEN):** Q-17 (annulling a grouped renewal part, before S2-6c); Q-19, Q-20, Q-21 (S2-6b held parts). **Next free: D-269.**

### 11.150 Decisions D-269 … D-273 (PBDIGIT-354 S2 completion; Governance S3-1 in parallel)

Source: `docs/publicdigit/membership/reviews/2026-11-16-s2-completion-decision-package.md` (`16e50ec5c`) and `…/2026-11-16-s2-6b-held-parts-preflight.md`. Explicit Principal answers of 2026-11-16 to a direct question: Q-24 "B: start S3-1 now", Q-17 / Q-19 … Q-21 "All as recommended (A)".

| # | Decision | Provenance |
|---|---|---|
| D-269 | **(Q-24 B) A narrow exception to D-266:** **Governance S3-1** (organs/committees, functional offices, appointments, tenure, AuthorityCheck by the actual office holder at the act's time) **may be implemented in parallel** with the remainder of Membership S2. D-266 otherwise stands: no Organisation S4, Forum or Newsletter work is authorised by this; S3-1 follows D-157, D-214, D-216 and uses no legacy owner/admin role as authority. | direct, 2026-11-16 |
| D-270 | **(Q-19 A) Amends D-205: exactly two exceptions** to "a fact never takes effect after its decision date": (1) the executed scheduled resignation (unchanged); (2) **the executed held Governance exclusion** (D-246): an End of kind exclusion, recorded on or after its effective date, keeping the part's own decision date and evidence. A dedicated kernel decision; every other fact keeps the rule. | direct, 2026-11-16 |
| D-271 | **(Q-20 A) A future-dated annulment is refused**: outcome `inapplicable(annulment-has-no-future-date)`, final. Governance sends an immediate annulment, or a future exclusion if it means "from a date". | direct, 2026-11-16 |
| D-272 | **(Q-21 A) An annulment that cancels a held part (D-259):** the held part's outcome is **`cancelled`** (new, final); the annulment's outcome is **`applied`**, naming the member and **no fact**. The receipts check is relaxed so that `applied` may have an empty fact list **only for an annulment**; one migration at central / organisation parity, under PBDIGIT-359. | direct, 2026-11-16 |
| D-273 | **(Q-17 A) An annulment by `partId` whose target produced several facts (a grouped renewal)** sets aside **all** of them **in one transaction, all or nothing**: if any one cannot be annulled, nothing changes and the outcome is `inapplicable` with the reason; one `applied` outcome names every fact (D-73, "never partial"). | direct, 2026-11-16 |

**Next free: D-274.** No production migration or release is authorised by these decisions (PBDIGIT-359).

### 11.151 Decisions D-274 … D-275 (PBDIGIT-354 S2-6c: grouped renewals)

Source: `docs/publicdigit/membership/reviews/2026-11-16-s2-6c-grouped-renewals-design.md` (`987d138cf`) §6. Explicit Principal answers of 2026-11-16 to a direct question: Q-25 "A: refuse it", Q-26 "A: no event now".

| # | Decision | Provenance |
|---|---|---|
| D-274 | **(Q-25 A) A future-dated renewal part is refused**: outcome `inapplicable(renewal-has-no-future-date)`, final, as D-271 for annulments. D-205 (3) and D-270's "exactly two exceptions" stand; a renewal is sent on its effective date (Governance may hold it). D-246's holding applies to exclusions only. | direct, 2026-11-16 |
| D-275 | **(Q-26 A) No `RenewalGroupApplied` outbox event now.** D-248 governs: a group's outcome is its part's recorded outcome, queried per part. D-177 M-2's event is deferred until Governance S3 names a consumer. M-2's marker (M-8 uniqueness) stands. | direct, 2026-11-16 |

**Next free: D-276.**

### 11.152 Decisions D-276 … D-279 (Governance S3-1; PBDIGIT-368)

Source: `docs/publicdigit/architecture/reviews/2026-11-17-session-a-decision-package-s3-1-security-s2-geography.md` (`2fa50cbd3`) and the plan `docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md`. Explicit Principal answers of 2026-11-17 to a direct question.

| # | Decision | Provenance |
|---|---|---|
| D-276 | **(Q-27 A′) Until Organisation S4, Governance learns active units only through a read port `UnitsAsAt` owned by Organisation, whose interim adapter knows exactly ONE unit: the organisation's root unit** (D-114), active from the organisation's registration. Governance owns no unit; the port never writes; lower-unit committees wait for S4. **Retirement rule:** S4 replaces the interim adapter in the same commit that creates Organisation's unit store, keeping the root unit's identity. | direct, 2026-11-17: "A′: root unit only" |
| D-277 | **(Q-28 A) The new Governance model lives in `app/Contexts/Governance/{Domain,Application,Infrastructure}/Organisational/`**, beside the frozen legacy committee / authority / approval code, with an architecture test forbidding imports in either direction. | direct, 2026-11-17 |
| D-278 | **The Governance S3-1 plan is APPROVED** (EP-01), as amended by D-276 / D-277: organs, offices (incl. editor and moderator), appointments and tenure, the registrar (D-148), the DecisionLog with `governanceClosedThrough`, AuthorityCheck by the actual office holder, T-1. Strict TDD; no production migration (PBDIGIT-359). | direct, 2026-11-17: "Approve" |
| D-279 | **PBDIGIT-368:** the debug routes (**S-8**, with **S-9**) are **removed now**. The legacy committee screens and API (**S-3, S-4, S-5**) are **retired**, coordinated with Session B; Governance S3 replaces them. **No owner/admin authority shortcut** (D-167). S-6, S-7: later slices. | direct, 2026-11-17: "Retire S-3/4/5; remove S-8 now" |

**Next free: D-280.** Membership S2 acceptance (G1-1) remains with the Principal.

### 11.153 Decisions D-280 … D-281 (root-unit identity; PBDIGIT-383 S-10, S-11)

Explicit Principal answers of 2026-11-17 to a direct question.

| # | Decision | Provenance |
|---|---|---|
| D-280 | **The root unit's identity (D-276) is derived from the organisation:** `rootUnitId = UUID v5(fixed PublicDigit namespace, organisation id)`. The interim `UnitsAsAt` adapter returns it; **Organisation S4 creates its root unit with exactly that id** (no temporary id, no remapping). **One contract test**, run against the interim adapter and later against S4's, proves they agree; roots of two organisations never coincide. | direct, 2026-11-17: "Derived from the org id" |
| D-281 | **PBDIGIT-383 S-10 and S-11 are removed now:** `GET /test/generate-slug` (self-generated voter slug) and `GET /elections/{slug}/debug-tenant`, test-first. Exploitability is verified and recorded in the slice. | direct, 2026-11-17: "Remove it now" |

**Next free: D-282.**

### 11.154 Decisions D-282 … D-284 (PBDIGIT-383)

Source: `docs/publicdigit/architecture/reviews/2026-11-17-pbdigit383-s11b-s12-s13-decision-paper.md` (`3f8334ded`). Explicit Principal answers of 2026-11-17 to a direct question.

| # | Decision | Provenance |
|---|---|---|
| D-282 | **Ratifies the removal of `v/{vslug}/test` (S-10's companion) and `elections/{slug}/auth-test` (S-11b)**, done beyond D-281's wording in `2132c1d65`. Both stay removed. | direct, 2026-11-17: "Ratify both removals" |
| D-283 | **S-12: the unauthenticated Governance API v1 routes (`routes/api/governance_v1.php`) are retired.** Governance S3 will publish accepted read contracts (P-14). | direct, 2026-11-17: "A: retire them" |
| D-284 | **S-13: harden now, retire later.** The legacy committee-management and member geography / search routes get `ensure.organisation` and URL-organisation-scoped bindings now. They are retired when Governance S3 / Organisation S4 replace them. **The owner/admin role remains only legacy screen access (D-104), never Governance authority (D-167).** | direct, 2026-11-17: "B: harden, retire later" |

**Next free: D-285.**

### 11.155 Decisions D-285 … D-286 (PBDIGIT-383 S-13 verification)

Explicit Principal answers of 2026-11-17 to a direct question, after the S-13 verification showed: with the session on A, B's committee **list** switched the session to B (`ensure.organisation`), but B's committee **edit** answered 404, because route-model binding ran under the session's organisation before any middleware.

| # | Decision | Provenance |
|---|---|---|
| D-285 | **On the S-13 legacy screens, the URL decides the organisation.** Committees and members are bound **within the URL's organisation** (explicit organisation filter; no general tenant bypass). `ensure.organisation` then requires membership and switches the session, as it already does for the list. `organisation.bound` stays as defence in depth. Applies to the S-13 routes only. | direct, 2026-11-17: "URL decides" |
| D-286 | **After creating a committee, the legacy `store` redirects to the committee list** (`committees.index` of the URL's organisation) with the existing success message. It replaces the redirect to the retired `committee.dashboard` (stale code from D-279). | direct, 2026-11-17: "Committee list" |

**Next free: D-287.**

### 11.156 Decision D-287 (G1-1: Membership S2 acceptance)

Explicit Principal decision of 2026-11-18 on G1-1 (decision brief R1, Group 1; Principal Decision Pack R1 §3 A), on the evidence of `docs/publicdigit/membership/reviews/2026-11-17-membership-s2-acceptance-package.md`.

| # | Decision | Provenance |
|---|---|---|
| D-287 | **Membership S2 (PBDIGIT-354) is ACCEPTED WITH CONDITIONS, for its defined implementation scope** (S2-1 … S2-6c, plan D-236).<br>- **(1) MI-15f is aligned with D-270.** It reads: *no fact other than the two exceptions of D-270 takes effect after its decision date*. The two exceptions are **(a) the executed scheduled resignation** and **(b) the executed held Governance exclusion** (D-246). D-270 itself is unchanged; no new exception is introduced.<br>- **(2) The 200-member cap is accepted for release 1.** It applies to a **group renewal that must succeed for all members or none** (D-177 C-3, D-273). A larger group must be divided into separate groups. **Ungrouped renewals have no such cap.** The implementation and its measurement are unchanged.<br>- **(3) Proof obligations P-O-1 … P-O-5 stay OPEN** as tracked follow-up obligations (PBDIGIT-385). They are **not blockers** to this acceptance and are **not completed** by it.<br>- **(4) Boundaries:** this acceptance authorises **no production migration**, does **not** sign the migration baseline (G1-4 / PBDIGIT-359), decides neither P-1 nor P-3, and does **not** authorise Governance S3-1a or any Organisation, Forum or Newsletter work. Membership is **not** production-ready (P-O-3). | direct, 2026-11-18: "Accept with conditions" (G1-1 option A) |

**Next free: D-288.**

### 11.157 Decision D-288 (G1-4: the migration-approval control and the production baseline)

Explicit Principal decision of 2026-11-18 on G1-4 (Option B), on the evidence of `docs/publicdigit/platform/reviews/2026-11-18-g1-4-migration-baseline-review-brief.md` and the re-verification `docs/publicdigit/platform/evidence/2026-11-18-pbdigit359-reverify/`.

| # | Decision | Provenance |
|---|---|---|
| D-288 | **(G1-4 Option B) Two separate matters:**<br>- **(A) The PBDIGIT-359 migration-approval control is ACCEPTED** as the required mechanism protecting production database migrations (design D-251 … D-256, unchanged).<br>- **(B) The production migration baseline is NOT approved and NOT signed.**<br>&nbsp;&nbsp;- The drafted manifest (`database/migration-approvals/manifest.json`, 267 entries, SHA-256 `a50a4924…b44f`) stays **unsigned**.<br>&nbsp;&nbsp;- Its placeholder approval fields are not an approval.<br>&nbsp;&nbsp;- The **42 new-model migrations** first receive a documented migration-by-migration readiness review.<br>&nbsp;&nbsp;- The **legacy migrations** receive a production-state assessment. Session A has no production access and verifies no production state.<br>**Boundaries:**<br>- no signing, no signing key and no signature file;<br>- no production database marked;<br>- no production migration and no production deployment;<br>- **the Human Arb Chief alone decides the later signing** (D-251, D-254).<br>**Production migrations remain locked.** | direct, 2026-11-18: "Option B" |

**Next free: D-289.**

### 11.158 Decision D-289 (migration review: environments, F-1, F-2, Q-C)

Principal answers of 2026-11-18 to the architecture-based migration review (`docs/publicdigit/platform/reviews/2026-11-18-g1-4-architecture-based-migration-readiness-review.md` §12) and to the follow-up question on production.

| # | Decision | Provenance |
|---|---|---|
| D-289 | **(1) Production fact, stated by the Principal:** Election is the live production system. **Membership is in the development phase:** no Membership functionality is in production.<br>**(2) F-1 (PBDIGIT-386): option A.** Establish the production state before any change; the migration file stays unchanged until a further decision.<br>**(3) F-2 (PBDIGIT-387): option A.** Establish the production state first; if pending, correct it to a no-op; if applied, remove the table by a new forward migration. Each is a separate, test-first, authorised change; nothing is changed by this decision.<br>**(4) Q-C: option B.** The live Election product's schema is its own class **L (live Election product)**, distinct from retired legacy (class B).<br>**Boundaries:** D-288 stands. The baseline stays unsigned and production migrations stay locked. No migration file, manifest entry, key or signature is changed. | direct, 2026-11-18: "I accept the recommendations written in the document" (F-1 A, F-2 A, Q-C B) and "Membership is still in developement phase." |

**Next free: D-290.**

### 11.159 Decision D-290 (G1-5: status of the business-rules baseline Revision 1.2.1)

Explicit Principal decision of 2026-11-18 on G1-5 (decision brief R1, Group 1), with the business-rules baseline (`docs/publicdigit/architecture/brainstorming/20261117_1028_principal_ddd_architecture_business_rules_baseline_rev1.md` → `docs/publicdigit/architecture/publicdigit-principal-ddd-architecture-revision-1.2.1.md`) and its review chain (self-review; 1.1, 1.2 and 1.2.1 reports in `docs/publicdigit/architecture/reviews/2026-11-17-…`).

| # | Decision | Provenance |
|---|---|---|
| D-290 | **(G1-5 Option A) Revision 1.2.1 is a WORKING REFERENCE ONLY. It is not ratified and is not an authoritative specification.**<br>- **(1)** Each of its business rules enters the architecture only by a **separate Principal decision** (A-9), with its reconciliation against the record.<br>- **(2)** No rule may be implemented merely because it appears there.<br>- **(3)** Its contradictions with accepted decisions stay **visible and open** until decided, in particular C-1 against **D-167**, C-2 against **D-172**, and A-3 against **D-207** (Q-207).<br>- **(4)** It may guide discovery and name missing requirements; it never overrides the record, the ratified strategic baseline (D-214) or accepted tactical designs. | direct, 2026-11-18: "G1-5 — Option A selected" |

**Next free: D-291.**

### 11.160 Decision D-291 (C-1 / A-2: acting responsibility of a higher committee)

Explicit Principal decision of 2026-11-18 on C-1 / A-2 (Revision 1.3 §12.3 (5), §25; Membership roadmap §4), recommended Option A.

| # | Decision | Provenance |
|---|---|---|
| D-291 | **(A-2 Option A) D-167 stays unchanged, and MBR-047 … 049 are read consistently with it.**<br>- **(1)** A higher committee may act for a lower unit **only** when **(a)** the organisation's formally adopted rules explicitly permit that committee to perform the act, **or (b)** a competent body formally designates it for that unit and act kind.<br>- **(2)** **Organisational hierarchy alone never grants authority**; it only names candidates.<br>- **(3)** Without (a) or (b), the authority answer is **`Undetermined` and the act waits.**<br>- **(4)** C-1 is resolved for MBR-047 … 049 (T-08). The same principle (2) means MBR-013's "lowest available committee recommends" (T-06) is not a platform default either; it applies only through (a) or (b).<br>**Not decided by this:** the Governance model (`ActingResponsibility` record, its aggregate, how a rule clause is represented, precedence; Revision 1.3 §12.3 (2), (4)) stays **[PRO]** for S3 tactical design. **A-2b** (an optional coverage-rule template) stays **open**. **No implementation is authorised; Governance S3-1a still needs its own go.** | Principal, 2026-11-18, relayed to Session A in the pasted confirmation "Agreed. I will treat this as your Principal DDD decision for C-1 / A-2 … Decision accepted", with "I accept the recommendations written in the document". *The Principal's own answer to the question was not visible to Session A; the relayed record is cited.* |

**Next free: D-292.**

### 11.161 Decision D-292 (P-O-4 accepted; PBDIGIT-388 authorised)

Explicit Principal decision of 2026-11-18 on the two questions of the D-291 report.

| # | Decision | Provenance |
|---|---|---|
| D-292 | **(1) P-O-4 is ACCEPTED** as fulfilling the mutation-testing proof obligation **for its declared scope**: Membership Domain and Application (`…/Organisational/`), with the database-free tests. Evidence: `docs/publicdigit/membership/evidence/2026-11-18-pbdigit385-p-o-4-mutation/`. **The PostgreSQL-specific infrastructure proofs stay separate obligations**, each with its own evidence and acceptance status.<br>**(2) PBDIGIT-388 is AUTHORISED:** all 11 verified test-only items. Conditions:<br>&nbsp;&nbsp;(a) test-first RED → GREEN;<br>&nbsp;&nbsp;(b) no accepted business rule changed;<br>&nbsp;&nbsp;(c) **no production code changed under this authorisation**;<br>&nbsp;&nbsp;(d) if a test needs a production change, **stop and ask**;<br>&nbsp;&nbsp;(e) re-run the relevant mutation tests with complete evidence;<br>&nbsp;&nbsp;(f) backlog, developer guide, session log and DEVELOPMENT-STATUS updated.<br>**Not authorised:** Governance S3-1a, Organisation S4, production migrations, deployment or any other scope. | direct, 2026-11-18: "Accept P-O-4 and authorise PBDIGIT-388." (with the conditions above, in the Principal's words) |

**Next free: D-293.**

### 11.162 Decisions D-293, D-294 (PBDIGIT-388 accepted; Governance S3-1a go)

Explicit Principal decisions of 2026-11-18, on the Principal DDD Architect's recommendation, accepted by the Principal ("I accept the recommendations written in the document").

| # | Decision | Provenance |
|---|---|---|
| D-293 | **PBDIGIT-388 is ACCEPTED** within the scope D-292 authorised: 11 test-only items; evidence commits `d72d72c8b`, `b018fa406`; mutation re-run in `docs/publicdigit/membership/evidence/2026-11-18-pbdigit388-mutation-rerun/`.<br>**Not closed by this:** P-O-1 (17 of 18), P-O-2, P-O-3 and the PostgreSQL-only proofs. **No production authorisation.** | Principal, 2026-11-18, accepting the architect's recommendation "Decision A — PBDIGIT-388: ACCEPT" |
| D-294 | **Governance S3-1a implementation is AUTHORISED**: the exact S3-1a of the plan approved by D-278 (`docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md` §5).<br>**Bound by:** D-167 (unchanged); D-291; D-276 (`UnitsAsAt`); D-277 (`…/Organisational/`); D-280 (`UnitRef`). Hierarchy never confers authority; `Undetermined` waits; strict TDD.<br>**Not authorised:** S3-1b … S3-1e and the rest of S3; Organisation S4; S5; S6; production migrations or deployment; baseline signing; frontend screens; changes to accepted rules. | Principal, 2026-11-18, accepting "Decision B — Governance S3-1a: GO". *Session A notes that the architect's summary listed S3-1b … S3-1d elements (registrar, DecisionLog, AuthorityCheck); per D-278 §5 they are later steps, and are not read into this go.* |

**Next free: D-295.**

### 11.163 Decisions D-295 … D-299 (S3-1a accepted; joint committee; S3-1b go; two deferrals)

Explicit Principal decisions of 2026-11-18, on the Principal DDD Architect's recommendation, accepted by the Principal ("I accept the recommendations written in the document"). The architect's recommendations for decisions 4 and 5 differed from the choices recorded here (it recommended "B or C" and "B"); **the Principal's choices are what is recorded.**

| # | Decision | Provenance |
|---|---|---|
| D-295 | **Governance S3-1a is ACCEPTED**, including the two organisation-isolation corrections in commit `b192395da`. Implementation commits: `8e935f5c3`, `df52384bb`, `cd5d12355`, `b192395da`. Evidence as reported: 53 domain tests, 4 architecture-guard tests, Architecture suite 374 with the 4 known Election failures (PBDIGIT-358); domain mutation 398 of 415 killed (4 equivalent escapes, 13 not covered). **The mutation score is not a proof of correctness.**<br>**This acceptance applies to S3-1a only.** It does not accept S3-1b … S3-1e, authorise production use, or certify production readiness. | Principal, 2026-11-18: "1. Accept Governance S3-1a? A — Accept S3-1a" |
| D-296 | **When one unit of a joint committee ends, the effect is determined by the organisation's constitution or a formal resolution (option C).** PublicDigit does **not** automatically continue the committee for its remaining units, and does **not** automatically end the whole committee. A governing provision or formal resolution that clearly determines the outcome is applied. **If the governing basis is absent, ambiguous or insufficient, the matter remains unresolved and the action waits.** No platform-wide default rule is created; the fail-closed behaviour stays wherever the basis cannot be established. | Principal, 2026-11-18: "2. … C — Constitution or formal resolution decides; otherwise wait" |
| D-297 | **Governance S3-1b is AUTHORISED** within the scope proposed in Session A's 18 November 2026 report: the application layer in `app/Contexts/Governance/Application/Organisational/`:<br>(1) the commands `EstablishOrgan`, `AttachUnit`, `DetachUnit`, `EndOrgan`, `CreatePosition`, `StartTenure`, `EndTenure`, `RecordResolution`;<br>(2) repository ports;<br>(3) the `UnitsAsAt` port and its contract test (D-276, D-280), **without** the interim adapter, which is S3-1c;<br>(4) the registrar bootstrap (D-148): recorded from evidence, challengeable, recording is not deciding;<br>(5) a tenure cannot start when its organ is not active; D-145 applied when a committee ends;<br>(6) `ResolutionRecorded`;<br>(7) idempotency per command.<br>**Bound by** D-167, D-291, D-276, D-277, D-280, **D-296** and **D-298**; strict TDD.<br>**Not authorised:** S3-1c (persistence, DecisionLog, `governanceClosedThrough`), S3-1d (AuthorityCheck, `OfficeCoverageAsAt`), S3-1e (Membership wiring), migrations, production work, frontend, Events & Calendar, the committee-kind rule. | Principal, 2026-11-18: "3. Authorise Governance S3-1b? A — Yes, within the proposed scope" |
| D-298 | **The proposal "one active committee of its own per unit and kind" (round 7) is DEFERRED and not accepted.** It is not implemented, enforced or assumed, and no substitute rule is introduced. It stays open for a later Principal decision. | Principal, 2026-11-18: "4. Committee-kind rule: C — Defer the decision" |
| D-299 | **Events & Calendar is DEFERRED**: no discovery and no implementation now. It is revisited only after the existing accepted implementation sequence, and it is **not** added to the register as approved work. (It is distinct from the Organisation calendar of D-239.) | Principal, 2026-11-18: "5. Events & Calendar discovery: B — Defer" |

**Next free: D-300.**

### 11.164 Decisions D-300 … D-303 (S3-1b review findings F-1, F-2; correction go; TODO tooling)

Explicit Principal decisions of 2026-11-18, on the Principal DDD Architect's recommendation, accepted by the Principal ("I accept the recommendations written in the document"). They answer Session A's verification of S3-1b (findings F-1, F-2).

| # | Decision | Provenance |
|---|---|---|
| D-300 | **(F-1, option A) Only a resolution part whose competence evaluation is *worked out* or *asserted* can be the basis of an organisational action.** A declared gap, a contradiction, or a missing or unrecognised evaluation never authorises: fail closed. **No action-type matching** (option B is not decided). Detailed authority verification stays in S3-1d. | Principal, 2026-11-18: "Decision 1 — F-1: A" |
| D-301 | **(F-2, option B) Detaching a unit from a joint committee, or ending a joint committee, requires a formally recorded resolution part whose competence satisfies D-300**, within the constitutional or formal basis of D-296. **Evidence alone does not authorise these changes;** it may still be recorded as supporting material. No new constitutional decision model; no Organisation S4 work. | Principal, 2026-11-18: "Decision 2 — F-2: B" |
| D-302 | **The S3-1b corrections are AUTHORISED**, limited to D-300 and D-301, plus a regression test for an empty or missing resolution part, and the affected developer guides and the stale Governance index wording. **This is not an acceptance of S3-1b.** S3-1c, S3-1d, S3-1e and Organisation S4 stay unauthorised. | Principal, 2026-11-18: "Decision 3 — Yes, within S3-1b, limited to my decisions" |
| D-303 | **The two TODO-tooling refinements are a SEPARATE tooling task**, never mixed with S3-1b: (1) visible failure reporting instead of the silent `2>/dev/null \|\| true`; (2) verify and narrow the PublicDigit-only trigger paths. The register and the backlog stay the sources; there is no competing source of truth. | Principal, 2026-11-18: "Decision 4 — separate tooling task" |

**Next free: D-304.**

### 11.165 Decisions D-304 … D-307 (temporal integrity of Governance records; Refused; merge gate)

Explicit Principal decisions of 2026-11-18, on the Principal DDD Architect's recommendation, accepted by the Principal ("I accept the recommendations written in the document"). They answer Session A's self-review of S3-1b (BLOCKER-1, MINOR-1) and the tooling question.

| # | Decision | Provenance |
|---|---|---|
| D-304 | **(BLOCKER-1, option A) A committee end, a unit detachment or an office abolition is REFUSED when its effective date is earlier than a relevant fact already recorded for that committee or office** (a later unit attachment or detachment, a later office, a later term or a later recorded term end). The command makes no change. **Later facts are never voided or rewritten** (option B rejected). A genuine historical correction needs a separately designed correction process, which is not part of this decision. | Principal, 2026-11-18: "1. BLOCKER-1: A" |
| D-305 | **The accepted S3-1a domain code (D-295) may be changed where strictly necessary to implement D-304, test-first.** This permission does not reopen the S3-1a design and authorises no unrelated refactoring. | Principal, 2026-11-18: "2. Implementation permission: Yes" |
| D-306 | **(MINOR-1, option A) A joint-committee detach or end without the required resolution returns `Refused`:** nothing is recorded, no pending request is created, nothing resumes automatically. D-296's "the action waits" is the business requirement (no change without a valid basis); `Refused` is the technical outcome. | Principal, 2026-11-18: "3. MINOR-1: A" |
| D-307 | **`developer_guide/merge_gate/` is shared repository infrastructure and does not trigger the PublicDigit TODO list** (D-303 tooling). | Principal, 2026-11-18: "4. TODO tooling: B" |

**Not decided by these:** acceptance of S3-1b; S3-1c. S3-1b stays implemented, awaiting the Principal's acceptance.

**Next free: D-308.**

### 11.166 Decision D-308 (same-day office abolition and a recorded term)

Explicit Principal decision of 2026-11-18, on the Principal DDD Architect's question, accepted by the Principal ("I accept the recommendations written in the document").

| # | Decision | Provenance |
|---|---|---|
| D-308 | **An office abolition dated on the same calendar day as the start of an already-recorded term is REFUSED (option A)**, as D-304 refuses an abolition dated earlier. Example: an office abolished on 15 June while a chair's recorded term begins on 15 June is refused. The office is not abolished, the term is neither closed nor rewritten, and nothing else changes; the two same-day events are not reinterpreted. This confirms the behaviour implemented in `2965ea623` (`Position::abolish`); **no code change follows from it.** | Principal, 2026-11-18: "Decision 1 — same-day office/tenure events: A — Refuse the abolition" |

**Next free: D-309.**

### 11.167 Decision D-309 (same-day committee end and a recorded term; tests G1, G2)

Explicit Principal decision of 2026-11-18, answering Session A's question 1 of its readiness report (G1, G2, with the recommendation to refuse).

| # | Decision | Provenance |
|---|---|---|
| D-309 | **A committee end dated on the same day a recorded term of one of its offices starts is REFUSED**, like D-308 for abolition: the committee does not end, no office or term changes, and the command commits nothing. This confirms the behaviour of `2965ea623` (`Position::organEnded`, applied by `EndOrgan` / `DetachUnit` under D-145); **no code change follows.** The test-only additions G1 (this case) and G2 (D-308's refusal changes nothing) are authorised. | Principal, 2026-11-18: "yes, add G1 and G2 tests" (answering "should a committee end on the same day a recorded term starts be refused, like D-308? I recommend yes") |

**Next free: D-310.**

### 11.168 Decision D-310 (COM-04: the legacy newsletter's sending is frozen)

Explicit Principal decision of 2026-11-18, on the Principal DDD Architect's recommendation (Session A's readiness report, question 2), accepted by the Principal.

| # | Decision | Provenance |
|---|---|---|
| D-310 | **(COM-04, option A) The legacy Newsletter temporarily stops all NEW outbound newsletter publication sends** until the legal basis, consent and retention (COM-03 / U-3) are clarified **and** the Principal explicitly authorises resumption or replacement.<br>**Stop:** new campaigns or issues; newly scheduled publications.<br>**Preserve, untouched:** subscriber records, consent history, templates, drafts, sent-message history, archives (no deletion, rewriting or migration).<br>**Not covered:** essential transactional or service emails (and so not unsubscribe handling).<br>**Not:** a retirement or removal of the legacy Newsletter, nor an approval of the new Newsletter or its legal basis.<br>**Enforcement:** the mechanism is to be inspected and reported first; production sending configuration, infrastructure and other email services are not changed without explicit authorisation. | Principal, 2026-11-18: "Decision accepted — COM-04 Option A" (relayed by the Principal DDD Architect) |

**Next free: D-311.**

### 11.169 Decision D-311 (service-provider roles; the Governance Engineer authority model)

Explicit Principal decision of 2026-11-18, on the Principal DDD Architect's recommendation, accepted by the Principal. It sets the **direction**, not a permission matrix and not an implementation.

| # | Decision | Provenance |
|---|---|---|
| D-311 | **PublicDigit distinguishes three service-provider roles: Owner, Administrator, Governance Engineer. The Governance Engineer authority model is HYBRID (option C).**<br>(1) The Owner defines the Governance Engineer role and its **maximum** permissible authority.<br>(2) The Owner appoints individual Governance Engineers.<br>(3) Each appointment states the person's actual authority and scope.<br>(4) A Governance Engineer has **only** the authority explicitly assigned; holding the role grants nothing by itself.<br>(5) Administrator privileges do not imply governance authority.<br>(6) Platform-wide authority stays separate from each organisation's own authority: a platform appointment never grants authority inside an organisation.<br>(7) Authority assignments and their exercise are traceable.<br>A Governance Engineer **may be assigned** platform-level Reference Geography authority (source stewardship, official publication) within an explicit scope.<br>**Not decided:** the permission matrix; appointment and removal procedure; temporary or permanent authority; multiple scopes; how the Owner itself is recorded (P-1, PBDIGIT-360); implementation. **No code, migration or permission change is authorised.** | Principal, 2026-11-18: "Accepted — Hybrid Option C" (relayed by the Principal DDD Architect) |

**Next free: D-312.**

### 11.170 Decision D-312 (COM-04 freeze enforced in code; queued sends stop)

Explicit Principal decision of 2026-11-18, answering Session A's questions 1 and 2 on D-310.

| # | Decision | Provenance |
|---|---|---|
| D-312 | **(1) The D-310 freeze is ENFORCED IN CODE, test-first,** as proposed in `developer_guide/newsletter/11-com-04-sending-freeze.md`. One flag, `newsletter.legacy_sending_frozen`, is **frozen by default** (a missing value means frozen); sending through `NewsletterService::dispatch()` is refused while frozen, and the draft is kept.<br>**(2) Campaigns already queued or in progress STOP:** the batch jobs send nothing while frozen; recipients not yet sent stay `pending` and the campaign is not marked failed.<br>Unsubscribe, bounce handling, transactional mail, queues and mail configuration are not changed. **Lifting the freeze** is an administrator act, taken only after the Principal's explicit authorisation (D-310). | Principal, 2026-11-18: "yes, enforce the freeze in code and stop queued sends" |

**Next free: D-313.**

### 11.171 Decisions D-313 … D-315 (Owner, Geography authority, PublicDigit Governance Engineer appointments)

Explicit Principal decisions of 2026-11-18, answering questions Q-1 … Q-6 of `docs/publicdigit/architecture/reviews/2026-11-18-service-provider-roles-strategic-and-tactical-proposal.md` ("10 selections accepted", relayed by the Principal DDD Architect). **Q-7 and Q-8 of the same set (enforce the newsletter freeze; stop queued sends) were already decided as D-312 and implemented in `e9f00330d` (PBDIGIT-390); they are not recorded twice.** These decisions refine D-311; **they authorise no implementation, migration or permission change.**

| # | Decision | Provenance |
|---|---|---|
| D-313 | **(Q-1 A, Q-2 B) The PublicDigit Owner is the "platform owner" of D-84, and is recorded in an append-only formal Platform record** (the appointment act, its evidence, effective dates; no conflicting concurrent Owner records). **Still open:** who the initial Owner is; the bootstrap and its evidence; succession and removal. | Principal, 2026-11-18: "1A, 2B" |
| D-314 | **(Q-3 A, Q-4 A) A PublicDigit Governance Engineer receives Geography authority only through an explicit D-84 steward appointment by the Owner**; D-84's four-eyes approval, conflict declaration and publication rules apply unchanged, and no parallel Platform publication authority exists. **Geography stewardship stays unscoped** (no country-specific stewardship; D-84 and D-267 are not reopened). | Principal, 2026-11-18: "3A, 4A" |
| D-315 | **(Q-5 C, Q-6 A/A/A) The product role is named "PublicDigit Governance Engineer"** (always in full, distinct from the KnowledgeOS process role). Its appointments are **open-ended with an optional end date**; **a person may hold several explicit appointments**; **only the Owner appoints and ends them, each by a recorded act.** Holding the role grants nothing by itself (D-311 (4)). **Still open:** the capability matrices (Administrator, Governance Engineer), evidence and conflict controls beyond D-84, the scope model for non-Geography capabilities. | Principal, 2026-11-18: "5C, 6a A, 6b A, 6c A" |

**Next free: D-316.**

### 11.172 Decisions D-316 … D-319 (Owner bootstrap and succession; Geography eligibility; disputes; three authority outcomes)

Explicit Principal confirmations of 2026-11-18 of answers B-1 … B-5 and E-1 … E-4 in `docs/publicdigit/architecture/reviews/2026-11-18-service-provider-roles-strategic-and-tactical-proposal.md` (revision 4 and its Session A verification §9). They refine D-311 and D-313 … D-315. **No implementation, migration, permission change, key change, production configuration change or deployment is authorised by them.** The answers to O-1 … O-7 are **not** covered and stay recorded as proposed.

| # | Decision | Provenance |
|---|---|---|
| D-316 | **Owner bootstrap and succession.**<br>**(B-1)** The Principal signs the Owner bootstrap authorisation; **the Principal's signature is the authority that establishes the initial platform Owner** (not a technical approval). An Administrator only executes the bootstrap.<br>**(B-2)** The Owner is "unable to act" only on objective, evidenced events: resignation, death or legally effective removal.<br>**(B-3)** A legal representative's authority is proven by an official register extract (or equivalent authoritative evidence) plus the representative's verified Identity `PersonRef`; **all legally required representatives act jointly**, following the service provider's actual representation rule.<br>**(B-4)** The legal-representative fallback only fills a vacancy; it never removes an Owner in office. A legal removal is first established and recorded as the end of the term. | Principal, 2026-11-18: "yes, B-1 to B-5 confirmed" |
| D-317 | **Geography steward eligibility.**<br>**(B-5)** When a PublicDigit Governance Engineer appointment ends, the historical Geography stewardship stays recorded, but the person can no longer exercise steward authority or publish: the loss of eligibility is a known fact (refused, not undetermined). Platform never writes Geography's roster; Geography changes its records only through its own rules.<br>**(E-1)** Only a currently appointed PublicDigit Governance Engineer may be appointed as a Geography **matter reviewer** (D-84a), as for stewards.<br>**(E-2)** An approval is evaluated against eligibility **at the time it is given**; an approval validly given while eligible stays valid if the appointment later ends. | Principal, 2026-11-18: "B-1 to B-5 confirmed; E-1 to E-4: A" |
| D-318 | **(E-3) A dispute about Owner or succession evidence is recorded as a separate, evidence-supported entry**, filed by the Owner or a legally authorised representative. While a recorded dispute is open, the affected authority is **undetermined**: it **cannot be exercised**, the process **waits**, and it is never treated as authorised nor silently converted to refused (**consequence confirmed by the Principal as option A**, 2026-11-18). An open dispute does not rewrite or erase earlier valid acts. **Not decided:** how a dispute is resolved or closed (R-D). *Which authority counts as "affected": decided later by D-321 (only Owner-only authority).* | Principal, 2026-11-18: "E-3 — A"; the consequence: "D-318 – Option A" (confirmed after the Principal DDD review) |
| D-319 | **(E-4) Geography's Owner authority check becomes three-valued: Authorised, Refused, Undetermined.** Undetermined blocks and waits; it never silently becomes Refused. This is a change to Geography's **application** code (the port `PlatformOwnerAuthority` and its callers), to be implemented only under a later authorisation; Geography's domain and its closed design (D-267) are unchanged. | Principal, 2026-11-18: "E-4 — A" |

**Next free: D-320.**

### 11.173 Decisions D-320, D-321 (validity of a submission; scope of an open Owner dispute)

Explicit Principal confirmations of 2026-11-18 of questions E-5 and E-6 of the service-provider roles proposal (revision 5). They refine D-317 and D-318. **No implementation is authorised by them.**

| # | Decision | Provenance |
|---|---|---|
| D-320 | **(E-5, option A) A Geography steward must be eligible when submitting a revision; a valid submission stays valid if the submitter later loses PublicDigit Governance Engineer eligibility**, as D-317 (E-2) holds for approvals. Eligibility is still checked for **every new** steward act: a person whose appointment has ended cannot submit or approve anew. A previously completed act keeps its validity; eligibility for a future act is judged at that act. | Principal, 2026-11-18: "E-5 – A – valid at submission; remains valid" |
| D-321 | **(E-6, option A) An open, evidence-supported dispute about Owner authority or succession (D-318) suspends only Owner-only authority**: appointing or ending Governance Engineers, Geography stewards and matter reviewers; charter changes; succession. Those acts are Undetermined and wait. **Existing valid appointments stay effective**: Governance Engineer and Geography steward appointments are not suspended automatically, and Geography keeps operating under them, subject to its own rules. Earlier valid acts are not invalidated. **Limits:** D-321 does not validate an appointment that was invalid when made, and does not prevent an independently justified dispute or ending of an individual appointment. It is no general immunity. | Principal, 2026-11-18: "E-6 – A – suspend only Owner-only authority" |

**Next free: D-322.**

### 11.174 Decisions D-322, D-323 (F-R: the Owner model and the service-provider role rules)

Explicit Principal confirmation of 2026-11-18 ("F-R") of answers O-1 … O-5, O-7 and Owner continuity **exactly as documented** in revision 5 of `docs/publicdigit/architecture/reviews/2026-11-18-service-provider-roles-strategic-and-tactical-proposal.md`. They refine D-311 and D-313 … D-321, whose meanings are unchanged. **O-6 (capability matrices) stays deferred. The initial Owner identity stays undecided. No implementation, real bootstrap, permission change, production configuration change or deployment is authorised.**

| # | Decision | Provenance |
|---|---|---|
| D-322 | **The Owner model.**<br>**(O-1 A)** The first Owner is established by a **controlled one-time bootstrap with formal evidence**. An Administrator only executes it, and neither chooses nor validates the Owner; its authority is the Principal's signature (D-316).<br>**(O-2 C)** Succession takes the current Owner's route, with the service provider's **legal representatives as a fallback** under D-316's conditions.<br>**(Continuity A)** **At most one Owner is in force at any time; a vacancy is permitted**, during which Owner-only authority fails closed and passes to no one. | Principal, 2026-11-18: F-R, "confirm O-1 to O-7 and Owner continuity as documented" |
| D-323 | **Service-provider role rules.**<br>**(O-3 A)** The Administrator's operational assignment is a **separate model** from PublicDigit Governance Engineer appointments and from service-operation grants.<br>**(O-4 A)** Narrowing the Governance Engineer charter is **refused while appointments exceeding the new charter remain in force**; they must first be ended explicitly.<br>**(O-5 A)** Only a person with a **current** PublicDigit Governance Engineer appointment may be appointed **Geography steward** (matter reviewers: D-317).<br>**(O-7 A)** The Owner may appoint themselves as PublicDigit Governance Engineer, **with a recorded conflict declaration**; D-84's conflict and four-eyes rules in Geography still apply.<br>**(O-6)** deferred: no capability matrix is decided. | Principal, 2026-11-18: F-R |

**Next free: D-324.**

### 11.175 Decisions D-324, D-325 (dispute resolution; the bootstrap security design)

Explicit Principal decisions of 2026-11-18 on R-D and S-1 … S-5 of `docs/publicdigit/architecture/reviews/2026-11-18-service-provider-roles-strategic-and-tactical-proposal.md` (revision 6, §5). **No implementation, key change, production configuration change or deployment is authorised.**

| # | Decision | Provenance |
|---|---|---|
| D-324 | **(R-D, option A) A recorded Owner dispute (D-318) is resolved or closed by an act of the Owner and the service provider's legal representatives jointly, with evidence.** Until that act, D-318 and D-321 apply: Owner-only authority is Undetermined. *Exception for a dispute about the Owner personally: **D-326**.* | Principal, 2026-11-18: "R-D: A" |
| D-325 | **(S-1 … S-5, as recommended) The bootstrap security design:**<br>**(S-1)** Every Owner act is signed with a **mandatory purpose string** (`PublicDigit/platform-owner-bootstrap/v1`, `…/platform-owner-succession/v1`). A **separate key pair** for Owner acts is adopted only if the independent security review finds one Principal key too broad.<br>**(S-2)** The service provider's actual legal representation rule is **supplied as evidence with the first fallback act**; it is not assumed.<br>**(S-3)** The installation identifier is a **fixed id written once at installation, never changed**.<br>**(S-4)** The residual risk that a complete clone made **before** the bootstrap could replay the authorisation **within** its validity is **accepted**, with a **short `notAfter`** and **production bootstrapped first**.<br>**(S-5)** After a key compromise, the Owner record is **re-attested by a new key**, recorded as its own act. | Principal, 2026-11-18: "S-1 to S-5 as recommended" |

**Next free: D-326.**

### 11.176 Decision D-326 (a dispute about the Owner personally)

Explicit Principal decision of 2026-11-18 on question Q-D324 of the service-provider roles proposal (revision 7). **A narrow exception to D-324; D-324's general rule is unchanged.** No implementation is authorised.

| # | Decision | Provenance |
|---|---|---|
| D-326 | **(Q-D324, option B) When a dispute concerns the Owner personally (their own authority), the Owner does not take part in resolving it: the service provider's legally authorised representatives resolve it jointly, with supporting evidence**, all legally required representatives acting together under the actual representation rule, evidenced as D-325 (S-2) requires. The Owner neither decides, approves nor supplies the resolving authority.<br>Until it is resolved, **D-318 and D-321 apply**: the affected Owner-only authority stays Undetermined; existing valid appointments stay effective; earlier valid acts are not rewritten.<br>**Every other dispute** follows D-324: the Owner and the legal representatives jointly, with evidence. | Principal, 2026-11-18: "Q-D324: Option B" |

| Situation | Who resolves the dispute |
|---|---|
| the dispute does not concern the Owner personally | the Owner and the legally authorised representatives, jointly, with evidence (D-324) |
| the dispute concerns the Owner personally | the legally authorised representatives, jointly, with evidence; **the Owner is excluded** (D-326) |

### 11.177 Decision D-327 (Identity I-3 accepted for development and test)

Explicit Principal decision of 2026-11-18, accepting the recommendation of the review package `docs/publicdigit/architecture/reviews/2026-11-18-identity-i3-acceptance-review-package.md` (finding READY_FOR_PRINCIPAL_ACCEPTANCE). **Adds to D-244 without changing its scope.**

| # | Decision | Provenance |
|---|---|---|
| D-327 | **(1) Identity step I-3 (claim redemption and the Identity binding; commits `fcaba62ca` and the review corrections `d78090e6f`, PBDIGIT-349) is ACCEPTED for development and test only, under D-244 (1).**<br>**(2) Conditions carried, OPEN, into the separate production decision (D-244 (4)):** **C-1** ratification of the redemption-throttle values (5 / 10 / 900 s); **C-2** load evidence for lock behaviour and the absence of deadlocks under load (PI-34, PI-36, the remaining PI-15 interleavings); **C-3** the PI-17b security assessment. None is complete.<br>**(3) The recorded TDD deviations (R-4, R-8) and the residuals C-4 … C-9 of the package are noted, not corrected.**<br>**(4) Not authorised by this decision:** I-4 (the `IdentityBindings` adapter and the acting-reference adapter R-1), production rollout, real claim issuance, M-S1. **D-244 (2) is now satisfied as to its precondition:** an EP-01 plan for I-4 may be prepared; I-4 code needs its own authorisation after that plan is approved.<br>**(5) The review was an AI repository review (Session A, which did not write I-3), not an external or human security review.** | Principal, 2026-11-18: "I accept the recommendations written in the document" (review of the I-3 package and the four-area readiness plan) |

### 11.178 Decision D-328 (Governance S3-1b accepted for development and test; B-1 closed)

Explicit Principal decision of 2026-11-19 (Option A), after the independent review (`docs/publicdigit/architecture/reviews/2026-11-19-governance-s3-1b-independent-review.md`, NOT_READY because of B-1) and the independent re-review of the correction (`…-2026-11-19-governance-s3-1b-b1-independent-re-review.md`, B-1_CLOSED_WITH_NON_BLOCKING_NOTES). Both reviews were by fresh Claude subagents of the author's model family: independent of the authoring session, **not human or external audits.**

| # | Decision | Provenance |
|---|---|---|
| D-328 | **(1) Governance S3-1b (application layer, PBDIGIT-389; D-297, corrected under D-300 … D-302, D-304 … D-306 and B-1) is ACCEPTED for development and test.**<br>**(2) B-1 is CLOSED:** `Organ::establish` refuses a duplicate unit (`DuplicateUnit`); `Organ::attach` refuses a period overlapping a recorded period of the same unit (`AttachmentPeriodOverlaps`); refused acts change nothing. This narrow amendment to the accepted S3-1a `Organ` was authorised by the Principal (Option A, 2026-11-19); **S3-1a remains accepted under D-295.**<br>**(3) Carried forward, open:** N-1 two regression tests (attaching before an open recorded period; in a gap before a recorded period) in the next suitable Governance step; **F-1** real-store concurrency, transactions and lost-update protection, and **F-2** actual event delivery, as S3-1c acceptance criteria; the 25 remaining mutation survivors (classified non-blocking or equivalent, **not defects**) triaged before S3-1d; Q-1 … Q-4 of the independent review undecided, presented one at a time when needed; the committee-kind rule stays deferred (D-298). N-2 (an attachment before a recorded period of the same unit is refused, a consequence of the open-ended period) and N-3 (refusal order, cosmetic) are noted, not decided.<br>**(4) Not authorised by this decision:** S3-1c, S3-1d, S3-1e, production readiness or deployment. **PBDIGIT-389 stays IN PROGRESS** until S3-1 is complete. | Principal, 2026-11-19: "I accept Governance S3-1b for development and testing, with B-1 corrected and independently re-reviewed. I authorise the restricted commit of the B-1 correction and its associated review evidence only." |

### 11.179 Decisions D-329 … D-331 (frontend: PBDIGIT-380 accepted; Election Suspend button; X-8 legacy freeze)

Explicit Principal decisions of 2026-11-19, given on GPT-6's decision request after the review of Session B's frontend status report (`docs/publicdigit/frontend/2026-11-19-session-b-frontend-status-report.md`). Recorded by Session B.

| # | Decision | Provenance |
|---|---|---|
| D-329 | **PBDIGIT-380 is ACCEPTED** (option A): the Voter Management "Voted" filter uses the shared `Dropdown` (commit `9bb85c454`), including `Dropdown`'s `ariaLabel`, keyboard selection and `size` corrections. **Acceptance covers the evidence collected** (`docs/publicdigit/frontend/evidence/2026-11-19-pbdigit380/`: Chrome and Firefox headless at 375 / 768 / 1280 px, keyboard path, tests). **It claims no further accessibility certification:** no screen-reader session, no Safari, no live application frame. | direct, 2026-11-19: "PBDIGIT-380 — Accepted — Option A" |
| D-330 | **Election Suspend button (option B):** when the server says the current officer may not suspend the election, **the button stays visible, disabled, with the reason shown** (as `resources/js/Pages/Election/Management.vue` renders it today). **The backend alone decides and enforces whether suspension is permitted**; the disabled button is an explanation, not a security control. The frontend test is aligned to this. No permission rule changes. | direct, 2026-11-19: "Election Suspend button — Option B" |
| D-331 | **X-8 (option A): NEW FEATURE development is frozen in the legacy Membership, Fee and Newsletter screens.**<br>**Allowed:** security fixes; critical defect fixes; necessary maintenance to keep existing functionality safe and operational.<br>**Not allowed without a new Principal decision:** new business features in legacy screens; expanding legacy workflows; re-implementing new-model domain capabilities in legacy code.<br>**Not implied:** no deletion of legacy code, no data migration, no disabling of screens, no change of production behaviour, no retirement date.<br>**Relation to D-310 / D-312:** those decisions already freeze the legacy newsletter's *sending* (COM-04, enforced in code). D-331 neither lifts nor changes them. | direct, 2026-11-19: "X-8 legacy freeze — Option A" (decision brief R1, G1-3) |

### 11.180 Decisions D-332, D-333 (Governance S3-1c design: rebuilding stored records; event delivery boundary)

Explicit Principal decisions of 2026-11-19 on questions Q-C1 and Q-C2 of the S3-1c plan (`docs/plans/20261119-0252-governance-s3-1c-persistence-decision-log-and-event-relay-plan.md`). **Numbering:** the Principal's review text called them "D-329" and "D-330"; those numbers were already taken (§11.179), so they are recorded as D-332 and D-333. **Design decisions only: S3-1c implementation is not authorised.**

| # | Decision | Provenance |
|---|---|---|
| D-332 | **(Q-C1, option A) Each accepted S3-1a aggregate (`Organ`, `Position`, `Resolution`, `FoundingRegistrar`) gets a dedicated reconstruction factory that restores it from its persisted facts, including its recorded history, without replaying the original commands and without re-running current business rules.** Only the persistence decoder may call it; an architecture guard enforces this. A narrow amendment to the accepted S3-1a domain (D-295), effective when S3-1c is authorised. Precedent: `Member::fromLog`. | Principal, 2026-11-19: Q-C1 "Option A — Restore original facts" |
| D-333 | **(Q-C2, option A) S3-1c proves reliable delivery to the relay boundary, not to Audit:** (1) Governance events are written to the organisation's outbox in the **same transaction** as the Governance changes; (2) the relay dispatches them to a registered receiver; (3) tests prove receipt; (4) tests prove safe re-delivery after a failure or restart, with nothing lost and no unsafe duplicate processing. **(5) The Audit bounded context, its consumer and its permanent records are separate future work (PBDIGIT-391). S3-1c must not claim delivery to Audit; that can be claimed only once an Audit consumer exists.** | Principal, 2026-11-19: Q-C2 "Option A — reliable relay delivery; Audit later" |

### 11.181 Decision D-334 (PBDIGIT-392 accepted: Election frontend test stabilisation)

Explicit Principal decision of 2026-11-19 (option A), on GPT-6's review of Session B's report. Recorded by Session B. **Numbering:** D-332 and D-333 are §11.180 (Governance S3-1c design), recorded by Session A.

| # | Decision | Provenance |
|---|---|---|
| D-334 | **PBDIGIT-392 is ACCEPTED** (commit `6aa1491ca`).<br>**The acceptance covers exactly the documented work and evidence:**<br>- five test files load again (mock hoisting, the `composables` path case, `resolve.extensions` aligned with the build, `vi.stubEnv`, i18n in the two vote-spec mounts);<br>- the Election Suspend tests encode D-330;<br>- the mutation probes as reported;<br>- the verification results obtained (Vitest 477 passed / 19 failed / 3 skipped; ratchet, design check, build, `verify.sh` green).<br>**It is NOT acceptance of the whole Election test suite:** PBDIGIT-393 (18 stale vote-spec tests) and PBDIGIT-394 (the architecture-guard finding) stay open. | direct, 2026-11-19: "PBDIGIT-392 — Accept (A)" |

### 11.182 Decision D-335 (Governance S3-1c plan revision 3 approved for development and test)

| # | Decision | Provenance |
|---|---|---|
| D-335 | **Governance S3-1c plan revision 3 (`docs/plans/20261119-0252-governance-s3-1c-persistence-decision-log-and-event-relay-plan.md`) is APPROVED for development and test only** (PBDIGIT-389), under D-332 and D-333: aggregate persistence and rebuild, the whole-command transaction, DecisionLog and `governanceClosedThrough` (D-216), the outbox with at-least-once relay and durable idempotent receiver processing by `event_id` (no exactly-once transport, no delivery to Audit), version checks and database uniqueness, organisation isolation, the interim root-unit-only `UnitsAsAt`, the two B-1 tests (N-1). **Not authorised:** S3-1d, S3-1e, the Audit consumer (PBDIGIT-391), Organisation S4 integration, PBDIGIT-395, any production migration, deployment or production data operation, any new product or constitutional rule. | Principal, 2026-11-19: "Governance S3-1c plan revision 3 is approved for development and testing." |

### 11.183 Decision D-336 (PL-13, option A: the pre-registration date restriction is deferred to Organisation S4)

Explicit Principal decision of 2026-11-19 on the open point of Governance S3-1c step 6 (interim root-unit `UnitsAsAt`, D-276 A′). **A temporary implementation limitation, not a waiver.** No implementation is authorised.

| # | Decision | Provenance |
|---|---|---|
| D-336 | **(PL-13, option A) The restriction "the interim `UnitsAsAt` answers only for dates on or after the organisation's registration; earlier dates are refused" (approved S3-1 plan D-278 §7a, the interim adapter of D-276 A′ / D-280) is DEFERRED until Organisation S4 supplies the organisation calendar (PL-13: the mapping of a Governance `Day` to the organisation's calendar date).**<br>**(1)** D-280 (root-unit identity derived from the organisation id; S4 creates its root unit with exactly that id; one contract test for both adapters) and the plan's restriction **remain in force**; nothing is waived or rewritten.<br>**(2)** Until S4, `InterimRootUnitsAsAt` does **not** refuse days before the organisation's registration; this limitation is documented in the adapter, guide `governance/15` and `organisation/01`.<br>**(3)** **Organisation S4 obligation:** supply the calendar mapping (PL-13) and implement and **verify** the refusal of days before registration (extend `UnitsAsAtContractTestCase` with that case and run it against S4's adapter), before the interim adapter is retired.<br>**(4)** No day-to-date mapping or calendar semantics may be invented in Governance S3-1c.<br>**(5)** Not accepted by this decision: S3-1c (independent review pending); not authorised: S3-1d, S3-1e, PBDIGIT-391, PBDIGIT-395, PBDIGIT-397. | Principal, 2026-11-19: "PL-13 approved — Option A: defer the pre-registration-date restriction for the interim Governance `UnitsAsAt` implementation until Organisation S4 provides the required calendar mapping. Preserve D-280 unchanged." |

### 11.184 Decision D-337 (S3-1c F-01: Amendment 1 approved, A2 decision transaction; Option A, no office or term after a recorded committee end)

Explicit Principal decisions of 2026-11-19/20 on the independent review's F-01 (`docs/publicdigit/architecture/reviews/2026-11-19-governance-s3-1c-independent-review.md`) and on the gap found while verifying Amendment 1. Development and test only.

| # | Decision | Provenance |
|---|---|---|
| D-337 | **(1) Amendment 1 of the S3-1c plan is APPROVED with option A2:** every Governance command decides AND commits in ONE transaction that first locks the organisation's DecisionLog head (`GovernanceUnitOfWork::decide`); the first request-key recall and the authority question stay outside the lock; the recall is repeated under it.<br>**(2) Option A (business rule): once a committee's END IS RECORDED, no new office or term may be recorded in it afterwards, even when its proposed effective date is earlier than or equal to the end date.** The order of recording decides. **No automatic correction:** the late act is refused, never recorded-and-closed. D-145, D-304, D-12 and G-I1 are unchanged; existing refusals keep their reasons. A historical-correction procedure, if ever needed, is a separate decision.<br>**(3) Not authorised:** F-02 … F-05, EG-1, EG-2, PBDIGIT-397, S3-1d, S3-1e, PBDIGIT-391, PBDIGIT-395, Organisation S4, any production work. S3-1c is **not accepted**; a fresh independent re-review comes first. | Principal, 2026-11-19: "A2 is now approved"; 2026-11-20: "Principal decision recorded: Option A … Once a committee's ending has been formally recorded, no new office or tenure may subsequently be recorded in that committee, even if the proposed effective date is before the committee's ending date." |

### 11.185 Decision D-338 (Governance rule catalogue Q-RC-1: rule-making competence is the fifth rule type)

Explicit Principal decision of 2026-11-21 (answer "A: add rule-making"), on `docs/publicdigit/architecture/reviews/2026-11-20-governance-rule-catalogue-proposal.md` §5 Q-RC-1. Product direction for PBDIGIT-395 discovery only.

| # | Decision | Provenance |
|---|---|---|
| D-338 | **(Q-RC-1, option A) PublicDigit records who may adopt, amend and withdraw an organisation's governance rules: *rule-making competence* is the fifth rule type of the catalogue** (with appointment, removal and ending, delegation, approval requirement). **Scope is not a rule type: it is a property of every rule (RuleScope).** **Conditions:** the chain of legitimacy starts at the organisation's filed founding statutes through the existing founding-registrar bootstrap (D-148; recording evidence is not deciding); human verification where legitimacy cannot be established automatically. **Does NOT decide:** Q-RC-2 … Q-RC-5, any aggregate, schema or code; **no implementation is authorised**; PBDIGIT-395 stays open. | Principal, 2026-11-21: "Q-RC-1 … = A: add rule-making (Recommended)" |

### 11.186 Decision D-339 (S3-1c F-R4, option 3: the interim UnitsAsAt reads no registry inside the decision lock)

Explicit Principal decision of 2026-11-21 (answer "Option 3 + re-review") on the F-R4 investigation of the F-01 re-review (`docs/publicdigit/architecture/reviews/2026-11-20-governance-s3-1c-f01-independent-re-review.md`). Development and test only.

| # | Decision | Provenance |
|---|---|---|
| D-339 | **(F-R4, option 3) The interim `InterimRootUnitsAsAt` answers only for Platform's published `RoutedOrganisation::current()` organisation and no longer asks `isRegistryRouted`**, so no read of Platform's registry happens inside the Governance decision lock (Establish, Attach). Eligibility stays checked when the operation is routed (E-1 per request, E-2 per job attempt); a registry change after that takes effect at the next request or attempt (D-233, routing proposal §8.2, unchanged). Membership's `RegistryRoutedLedgerSource` (D-2) is unchanged. **Also authorised:** a fresh read-only independent re-review of F-R1, F-R2, F-R6, F-R7 and this change. **Not authorised:** commit, S3-1c acceptance, S3-1d, S3-1e. | Principal, 2026-11-21: "F-01 gate … = Option 3 + re-review (Recommended)" |

**Confirmation (no new number), Principal 2026-11-21, answer "A: Governance separate":** Governance stays a **separate bounded context** beside Identity, Geography, Organisation, Membership, Forum and Newsletter (D-157); Organisation owns units and hierarchy, Governance owns authority, offices, resolutions and mandates. The accepted sequence stands: Membership S2 → Governance S3 → Organisation S4 → Forum S5 → Newsletter S6, with the Geography production prerequisites in parallel.

### 11.187 Decision D-340 (Governance S3-1c accepted for development and test)

Explicit Principal decisions of 2026-11-21 (decision form "Governance S3-1c — Principal decisions": 1 A, 2 A, 3 A, 4 A). Development and test only.

| # | Decision | Provenance |
|---|---|---|
| D-340 | **(1) Governance S3-1c is ACCEPTED for development and test:** persistence, DecisionLog, at-least-once event relay with idempotent processing (D-332, D-333, D-335), the F-01 correction (D-337: A2 decision transaction; no office or term after a recorded committee end) and its reviewed follow-ups F-R1, F-R2, F-R4 (D-339), F-R6, F-R7; implementation commit `cad0a001c`. Independent re-review verdict `F01_FOLLOWUPS_CLOSED_WITH_NON_BLOCKING_NOTES` (`docs/publicdigit/architecture/reviews/2026-11-21-governance-s3-1c-f01-follow-ups-independent-re-review.md`). The four Architecture failures are pre-existing and unrelated (committed evidence 2026-10-14 and 2026-11-17). **NOT:** production readiness, production migrations, deployment, S3-1d (AuthorityCheck), S3-1e (Membership integration), or acceptance of the whole Governance context. PBDIGIT-389 stays open. **(2) Failed-COMMIT availability risk:** recorded as follow-up **PBDIGIT-399** (Governance and Membership together); not fixed now; current behaviour fails closed. **(3)** The independent re-review is preserved as a repository document. **(4)** Commit 1 only (`cad0a001c`); no second commit authorised. **Standing acceptance condition:** a future production `FiledDocuments` adapter does no external I/O inside the Governance decision lock. | Principal, 2026-11-21: decision form answers 1 A ("Accept for development and test"), 2 A ("Track as a later Governance/Membership follow-up"), 3 A ("Save permanently in the repository"), 4 A ("Commit 1 only, after exact-path verification") |

### 11.188 Decisions D-341 … D-346 (IR-P-04: membership registration, historical import and the placement contract)

Explicit Principal answers of 2026-11-21, recorded as [PA] in `docs/publicdigit/architecture/reviews/2026-11-21-membership-registration-placement-contract-ir-p04.md` (§2, §12) and formalised here under PBDIGIT-400 (Principal authorisation of 2026-11-22). Business decisions only: the proposed `SuppliedPlacementInformation` schema, the Organisation pending-request model, the ARB recommendations and the unresolved import policies are **not** decided here.

| # | Decision | Provenance |
|---|---|---|
| D-341 | **(IR-P-04 Option A) Membership registration does not wait for Organisation S4.** A unit the applicant supplies is kept as **unconfirmed placement information**; it does not establish official placement (Organisation owns placement: D-73, D-142, D-172). | Principal, 2026-11-21 [PA], IR-P-04 §2 "Option A" |
| D-342 | **(IR-P-04 Decision 1) Attested historical membership may be imported without a term;** no formal term or other missing historical evidence is invented. | Principal, 2026-11-21 [PA], IR-P-04 §2 "Decision 1" |
| D-343 | **(IR-P-04 Decision 2) An explicit Membership → Organisation contract for supplied placement information is approved in principle** (answers Q-207 for this case). **Its mechanism and schema are not chosen:** subject to ARB review. | Principal, 2026-11-21 [PA], IR-P-04 §2 "Decision 2" |
| D-344 | **(IR-P-04 Decision 3) The labelled root-unit default (D-114, D-172) remains until an authorised Organisation placement act.** | Principal, 2026-11-21 [PA], IR-P-04 §2 "Decision 3" |
| D-345 | **(OQ-04-1 = a) A historical register row without a known start date is refused and reported** with the reason "start date unavailable". No date is invented or estimated. | Principal, 2026-11-21 [PA], IR-P-04 §12 "OQ-04-1 = (a)" |
| D-346 | **(OQ-04-2 = yes) A historical row without a source term is recorded as open-ended and in force only where the organisation's filed written rules establish that membership does not expire, with those rules recorded as the basis;** otherwise it is recorded as "no term recorded" and starts lapsed (D-177 §3). **Design requirement, not an accepted schema:** the applicable rules version, the filed evidence and its link to the membership record still need design. | Principal, 2026-11-21 [PA], IR-P-04 §12 "OQ-04-2 = yes" |

### 11.189 Decisions D-347 … D-349 (Forum release 1: P-2, P-3a, P-7)

Explicit Principal answers of 2026-11-21, recorded as [PA] in `docs/publicdigit/architecture/reviews/2026-11-20-forum-principal-decision-and-arb-resolution-package.md` (:45, :192, :203, :226) and formalised here under PBDIGIT-400. The other Forum answers (P-8, P-9, P-11 etc.) are **not** formalised here.

| # | Decision | Provenance |
|---|---|---|
| D-347 | **(P-2, Option C) The K-7 posting-authorisation query `ParticipationRuleAsAt` is built in Governance S3-1d.** It is answered on the same `governanceClosedThrough` as T-1 and AuthorityCheck (GQ-2, GQ-3). **The rule itself is unchanged** (D-161, D-168): a member in good standing may post; suspended or lapsed members read only; recording organisation-specific written participation rules stays in S3-2. **Decides where the rule is built, not a new policy.** Communication's accepted use of K-7 as the Newsletter audience filter (M-TDD-01, D-210; D-213) is unchanged. **Not a consequence of P-2:** a forum with no covering moderator is read-only (D-150); that each ward forum needs its own moderator holds only if the ARB accepts direct-only coverage (ARB-1 (3), still a proposal). | Principal, 2026-11-21 [PA]: "P-2: Option C" |
| D-348 | **(P-3a, Option 1) The Identity I-4 plan** (`docs/plans/20261118-2036-identity-i4-acting-reference-and-identity-bindings-plan.md`) **is approved for development and test.** I-4 reads an already-established account-to-membership link; it never creates one; no e-mail matching; the claim-code process is respected. **Plan approval is not implementation authorisation:** a separate explicit Principal go is required. Production stays under D-244. | Principal, 2026-11-21 [PA]: "P-3a: Option 1" |
| D-349 | **(P-7, Option 1) No ward closing in the first Forum release.** Closing is **deferred to a later release, not cancelled.** Deferred with it, and only these: S4-h (cross-context unit-closing workflow, PBDIGIT-403/404), S4-i (historical-belonging query, ORG-11), S5-g (archive reading, PBDIGIT-405); and therefore ARB-1 (5), ARB-4, the archived-forum mechanics (P-9) and the closure fallback. **Not deferred:** ward creation, official placement, the normal K-4 belonging query, unit lifecycle events (Organisation S4). The earlier closing answers ([PA] P-8, P-9, P-11 (1)–(3)) are kept for that later release, not formalised here. | Principal, 2026-11-21 [PA]: "P-7: Option 1" |

**Unchanged by D-341 … D-349:** D-214 (the ratified Strategic DDD Baseline: **13 bounded contexts**, baseline §3; *corrected 2026-11-22: this note first said "nine", a Session A recording error; no decision changed*) and D-266 (Membership S2 → Governance S3 → Organisation S4 → Forum S5 → Newsletter S6).

### 11.190 Decision D-350 (PBDIGIT-399: implementation approval for the Governance failed-COMMIT cleanup)

Explicit Principal decisions of 2026-11-22 on the PBDIGIT-399 decision package. **An implementation approval, not a business rule.** Development and test only.

| # | Decision | Provenance |
|---|---|---|
| D-350 | **(1, Option A) The minimal Governance-only correction is approved, test-first:** after a failed COMMIT, `PostgresGovernanceStore::decide()` cleans up Laravel's transaction state and rethrows the original failure; a cleanup failure never hides it; no automatic retry; atomicity, request-key/fingerprint idempotency, F-R2, locking and D-337 unchanged; no Membership, Platform or shared-component change; no schema change. **(2, Option A)** Session A's PBDIGIT-399 wording is approved, with the qualification that the G2 test (backend terminated **before** COMMIT is sent) does not prove the ambiguous case of a successful COMMIT whose answer is lost. **Not authorised:** commit, push, merge, deployment, production migration; PBDIGIT-399 stays open until independent review and Principal acceptance. D-214, D-266, D-347, D-348 unchanged. **(3) Accepted 2026-11-23** for development and test after two independent reviews (`docs/publicdigit/architecture/reviews/2026-11-23-pbdigit399-independent-review.md`, `…-final-independent-review.md`), with its limitations recorded in PBDIGIT-399; not production readiness. | Principal, 2026-11-22: "Implementation: Option A — implement the minimal Governance-only transaction correction, test-first"; "Documentation: Option A — approve Session A's proposed PBDIGIT-399 wording, with the qualification …" |

### 11.191 Decisions D-351 … D-353 (delivery order Option C; sender authority D-58 kept; newsletter legal review)

Explicit Principal (Product Owner) decisions of 2026-11-23 on Session A's assessment "Membership first, basic Newsletter Release 1" (decision form: Decision 1 "Yes — adopt Option C", Decision 2 "Keep D-58", Decision 4 "Commission legal review"). **Decision 3 (who owns the newsletter e-mail address) is NOT recorded here** (later decided as **D-354**, option a): the answer given ("Identity owns it") conflicts with D-102, D-179 and the ratified baseline (D-214 §3) and is returned to the Principal first (Session A's report of 2026-11-23; legal brief §5). Nothing here authorises implementation.

| # | Decision | Provenance |
|---|---|---|
| D-351 | **(Option C) Amends D-266, without rewriting it: the working order of implementation becomes** (1) Governance S3-1d and Identity I-4 in parallel; (2) Governance S3-1e and the completion of Membership (application and admission, import, identity integration, member read contracts and screens); (3) **Newsletter Release 1**: series and issues at the **root unit** scope (D-114), audience = members in good standing under D-161, D-168, D-213 (1), opt-out per series (D-151), sender = the designated editor (D-58), recipient list frozen at sending, delivery records; (4) Organisation S4; (5) **Newsletter Release 2**: lower-unit scopes and the named capacities of D-213 (2); (6) Membership Forum. **Reference Geography production readiness continues in parallel** (unchanged). **Business reason:** a party can communicate with its members before wards, committees and roles exist (D-114: an organisation may start with only its root unit). **Unchanged:** D-214's 13 bounded contexts and every boundary; the audience rules D-161, D-168, D-213; D-58; D-269. As with D-266, this sets the order only and authorises no slice: each needs its own EP-01 plan and the Principal's go. | Principal, 2026-11-23: "Decision 1 — Yes — adopt Option C (recommended)" |
| D-352 | **D-58 is kept unchanged:** only an editor designated by a competent Governance organ for the series and scope may send newsletters in the organisation's name. **No platform-operator or administrator exception, no temporary operator:** operating the software confers no party authority (D-102, D-167). Consequence: Governance S3-1d (office coverage and AuthorityCheck for the editor office, `PositionKind::newsletterEditor`) is a prerequisite of Newsletter Release 1. | Principal, 2026-11-23: "Decision 2 — Keep D-58: only a formally designated Newsletter Editor (recommended)" |
| D-353 | **Counsel's review of the newsletter legal basis (D-151 [LQ], D-158, COM-03 / U-3) is to be commissioned now**, before Release 1, on the brief `docs/publicdigit/reviews/2026-11-23-u3-newsletter-legal-review-brief.md`. Development and testing of Newsletter Release 1 need not wait; **production sending stays blocked** until counsel's answer is recorded and the Principal authorises sending (D-158, D-310 unchanged). Recording this decision is not evidence that counsel has been contacted. | Principal, 2026-11-23: "Decision 4 — Commission legal review now" |

### 11.192 Decision D-354 (the newsletter delivery address: the organisation's member profile)

Explicit Principal decision of 2026-11-23, answering the question Session A returned on Decision 3 (the first answer, "Identity owns it", conflicted with D-102, D-179 and D-214 §3 and was not recorded).

| # | Decision | Provenance |
|---|---|---|
| D-354 | **(Option a) The e-mail address a newsletter is delivered to is the contact address in the organisation's own person profile** (D-101: name, contact details, owned by Organisation, kept within the organisation). **Newsletter (Communication) reads it only through a published Organisation interface** and never stores a competing master copy (it keeps only what a delivery record needs). **Unchanged:** Identity owns and verifies only the **login address** (D-102); nothing but account-security notices is sent there (D-179); D-113 (unregistered members are reached through the organisation's profile, not Identity). **Consequence for D-351:** Newsletter Release 1 needs a small Organisation capability **before S4**: the contact-profile query (and the interim "all members belong to the root unit" audience answer, D-114), owned by Organisation and replaced or extended by S4. Its exact contract is a tactical design item; nothing is authorised. | Principal, 2026-11-23: "(a)" (keep the existing model: the organisation's member profile holds the contact address) |

### 11.193 Decisions D-355 … D-357 (answers to the S3-1d plan's open questions)

Explicit Principal acceptance of 2026-11-23 of the recommendations on the S3-1d plan (`docs/plans/20261123-0904-governance-s3-1d-authority-check-office-coverage-participation-rule-plan.md` §8): Q-S3D-1 option A, Q-S3D-2 option A, Q-S3D-3 "bring forward the minimum calendar capability", Q-S3D-4 "add a fail-closed test; do not implement annulment", Q-S3D-5 "yes, direct coverage only". **Neither the plan's final approval nor the implementation go is given by these decisions.**

| # | Decision | Provenance |
|---|---|---|
| D-355 | **(Q-S3D-1, option A) In release 1, admitting a member (and the other Membership acts that need competence) is decided by a competent organ's recorded resolution:** each admission is a part of a resolution of that organ (one resolution may admit several applicants), and **AuthorityCheck answers from that part's competence evaluation** (worked out or asserted, D-300). **Not decided here:** an organ authorising an individual officer to decide admissions on its behalf is **delegation** (catalogue rule type 3, D-338; register GOV-07, S3-2) and recorded grants per office and act kind are D-300 option B; both stay for later. **Consequence:** S3-1e needs an "admit member" kind of resolution part in Governance. Blocks S3-1e, not S3-1d-1 … 4. | Principal, 2026-11-23: "Q-S3D-1 — Option A" (recommendation accepted) |
| D-356 | **(Q-S3D-3) The minimum organisation calendar (PL-13: the mapping between Governance's `Day` and the organisation's calendar date, and "today" for the organisation) is brought forward** as a small Organisation capability, delivered **before S3-1e and Newsletter Release 1**, not with the whole of S4. **Partly amends D-336** (which deferred PL-13 to S4); D-336's restriction that the interim `UnitsAsAt` refuses days before registration is delivered with it. No informal or temporary date conversion. Its exact contract needs its own EP-01 plan. | Principal, 2026-11-23: "Q-S3D-3 — bring forward the minimum Organisation calendar capability" (recommendation accepted) |
| D-357 | **S3-1d design answers:** **(Q-S3D-2, option A)** Governance's queries answer only for τ = the query moment (close, then read the current state); a question about an earlier knowledge state is **refused with a reason**, never guessed; no migration; consumers store the answer they act on. **(Q-S3D-4)** annulment is not implemented; S3-1d adds a **fail-closed test**: a basis whose validity cannot be established never yields `Authorised` or `Covered`. T1-4 and T1-6 are proven later with Contestation and Adjudication. **(Q-S3D-5)** forum coverage is **direct only** (each forum needs its own designated moderator; otherwise read-only, D-150); containing-forum coverage waits for a recordable rule and ARB-1 (3). **(Q-S3D-6)** implementation on `election-flow-updated` (verified at each step; stop if the repository state differs). | Principal, 2026-11-23: "Q-S3D-2: Option A"; "Q-S3D-5: Yes"; Q-S3D-4 recommendation accepted; Q-S3D-6 per the plan |

### 11.194 Decisions D-358, D-359 (S3-1d: the stored basis of a term; S3-1d-1 accepted)

Explicit Principal decision of 2026-11-23 ("I follow your recommendation") on Session A's S3-1d-1 verification and S3-1d-2 readiness report (decision F: option A recommended; acceptance of S3-1d-1; the go for S3-1d-2).

| # | Decision | Provenance |
|---|---|---|
| D-358 | **(Option A) Every term (tenure) stores its basis** (the resolution part, or the registrar record from evidence) in Governance's own record (`gov_tenures` and the `Position` aggregate), **so that AuthorityCheck can explain every answer** (thin slice §6.2: term, competence kind, citation, decision reference; D-202) and apply D-357's fail-closed rule. **A schema migration is approved for development and test** (no production migration; D-288). Terms recorded before the migration have no stored basis: **their validity cannot be established, so they never yield `Authorised`** (D-357). A term recorded by the registrar from evidence (D-148) is answered as **"recorded from evidence"** with its evidence reference, and remains challengeable; the platform creates no authority. **Not chosen:** rebuilding the basis from the event history (B) or answering without a citation (C). | Principal, 2026-11-23: "I follow your recommendation" (option A recommended) |
| D-359 | **Governance S3-1d-1 (the knowledge boundary for queries, commit `9945aed07`) is ACCEPTED for development and test**, after the independent review `S3_1D_1_READY_WITH_NON_BLOCKING_NOTES` (`docs/publicdigit/architecture/reviews/2026-11-23-s3-1d-1-independent-review.md`); notes F4–F7 applied to the documentation, the two code-comment corrections and the two regression tests (F5) remain open. **The go for S3-1d-2 is given** (development and test). Not production readiness; PBDIGIT-389 stays in progress. | Principal, 2026-11-23: "I follow your recommendation" |

### 11.195 Decision D-360 (S3-1d-2 corrected: root-unit newsletter editor only; appointment-evidence checks)

Explicit Principal decisions of 2026-11-23 on the S3-1d-2 independent review (`docs/publicdigit/architecture/reviews/2026-11-23-s3-1d-2-independent-review.md`, verdict NOT_READY): the Forum scope (Option A), F1 and F2 (Option A).

| # | Decision | Provenance |
|---|---|---|
| D-360 | **(1, Forum Option A)** S3-1d-2's deliverable is **newsletter editor authority only**; forum moderator authority leaves it (deferred to the Forum phase) through a **separate correction**; commit `90bc00b43` stays unchanged in history. **(2, F1)** the editor's **unit** is checked explicitly: the act names the unit (`sendNewsletter(series, unit)`) and only an editor office of that series AND unit authorises; a series name never identifies its unit; release 1 asks about the organisation's root unit (D-114, D-351). **(3, F2, Option A)** a resolution-part basis authorises only if the part is a **designate-editor** part and is **in effect on the day** evaluated (inclusive); this specific appointment-evidence check is **not** general action-type matching (D-300 option B stays undecided). **Open (returned to the Principal):** whether the part names *this* person, series and unit cannot be checked, because a part's content has no defined fields; nothing is invented. The write path (BasisResolver at StartTenure) does not yet apply these checks: follow-up PBDIGIT-410. Development and test only. | Principal, 2026-11-23: "Option A" (Forum scope); "F1"; "F2 decision accepted" (Option A) |

### 11.196 Decision D-361 (a designate-editor resolution part names its person, series and unit)

Explicit Principal decision of 2026-11-23 ("option A") on the question D-360 returned: what a designate-editor part must state so that AuthorityCheck can tie it to the term it is cited for.

| # | Decision | Provenance |
|---|---|---|
| D-361 | **(Option A) A designate-editor resolution part states, as defined fields, the person designated, the newsletter series and the unit.** They are **checked when the resolution is recorded** (a designate-editor part without them is refused), and **AuthorityCheck compares them with the term** it is cited for (the term's holder, the editor office's series and unit): a part naming another person, series or unit → not authorised; a part recorded before this rule, without the fields → its support cannot be established → unknown (never authorised, D-357). Closes the open point of D-360 (3). Not general action-type matching (D-300 option B stays undecided); other part types are unchanged. Development and test only. | Principal, 2026-11-23: "option A" |

### 11.197 Decision D-362 (S3-1d-2 accepted for development and test)

Explicit Principal decision of 2026-11-23, Option A ("Principal decision accepted. S3-1d-2 is now accepted for development and test"), on Session A's report of the D-360/D-361 correction and both of its reviews.

| # | Decision | Provenance |
|---|---|---|
| D-362 | **Governance S3-1d-2 (AuthorityCheck for the root-unit newsletter editor; every term stores its basis, D-358) is ACCEPTED for development and test.** It comprises:<br>• the original implementation `90bc00b43`, kept unchanged in history;<br>• the D-360/D-361 correction `71e31b1e6`;<br>• the documentation and review follow-up `a9b7d3555`.<br><br>Evidence:<br>• the correction review `2026-11-23-s3-1d-2-correction-independent-review.md`;<br>• the supplementary D-361 review `2026-11-23-s3-1d-2-d361-supplementary-independent-review.md`.<br><br>Both reviews returned READY WITH NON-BLOCKING NOTES. Both are AI subagents of the same model family, not human or external reviews.<br><br>**Not production readiness:** no production migration (migration `400400` stays development and test, D-288), and no newsletter sending (D-310).<br><br>**Stay open and not authorised:**<br>• PBDIGIT-410 (term write-path checks);<br>• PBDIGIT-411 (designation value checks; the unit-ownership rule is a future Principal decision, recommended option A: verify through an Organisation published contract);<br>• the S3-1d-1 follow-ups (D-359);<br>• S3-1d-3, S3-1d-4 and S3-1e.<br><br>PBDIGIT-389 stays in progress. | Principal, 2026-11-23: Option A, "S3-1d-2 is now accepted for development and test" |

### 11.198 Decisions D-363, D-364 (Identity I-4: design corrections; implementation go)

Explicit Principal decisions of 2026-11-26, following Session A's read-only I-4 readiness review (2026-11-23) and plan reconciliation: Decision 1 Option A, Decision 2 Option A, a separate branch and worktree, production blocked; then "I-4 go".

| # | Decision | Provenance |
|---|---|---|
| D-363 | **Identity I-4 plan corrections (amends the D-348 plan; DD-1 … DD-9 unchanged):**<br>**(1, Decision 1 A)** R-1 also answers the existing I-2 port `SessionActorRefs`; `NoActingRefYet` is replaced; one R-1 only. Claim operations may pass the placeholder when a valid binding exists, but **always still need valid Governance `manage-claims` evidence**; no redesign of claims or Governance authority.<br>**(2, Decision 2 A)** a person's bindings in an organisation are those of the canonical Person **and of every Person merged into it** (I-TDD-02 §18); 0 → NotBound, 1 → Bound(R), 2 or more → Ambiguous (refused), unreadable → Unavailable; the existing merge representation and 16-hop bound only; no merge feature, no new table, no change to merge rules or binding immutability.<br>**(3, C-2)** Platform's account-based `isBound` resolves the given account through the same Identity rule; **(4, C-3)** its adapter lives in Platform Infrastructure.<br>**(5)** separate branch `identity/pbdigit-349-i4` in its own worktree (Q-I4-1); the Principal merges. Plan amendment §4a. | Principal, 2026-11-26: Decision 1 "A", Decision 2 "A", separate branch and worktree |
| D-364 | **Identity I-4 implementation is AUTHORISED for development and test only**, per the D-348 plan as corrected by D-363, strictly test-first, on `identity/pbdigit-349-i4`; a commit per step; **no push and no merge** without the Principal's approval. **Not authorised:** production rollout, migration or configuration (D-244 (4); D-327 C-1 … C-3 stay open); Membership, Forum, Newsletter, Governance or Organisation changes. Not acceptance. | Principal, 2026-11-26: "I-4 go" |

### 11.199 Decision D-365 (Identity I-4 accepted for development and test; merge authorised)

Explicit Principal decision of 2026-11-26 on the I-4 independent review (`docs/publicdigit/architecture/reviews/2026-11-26-pbdigit-349-i4-independent-review.md`, READY WITH NON-BLOCKING NOTES).

| # | Decision | Provenance |
|---|---|---|
| D-365 | **(1) Identity I-4 (PBDIGIT-349; the scope of D-363, D-364 and the amended plan, with its documented deviations and limitations) is ACCEPTED for development and test.** The independent review is accepted as sufficient evidence; it was an AI agent of the same model family, not a human or external review.<br>**(2) Merge authorised:** `identity/pbdigit-349-i4` into `election-flow-updated`, after the pre-merge hygiene (OBS-8, the generated `bootstrap/cache/services.php`, must not enter the merge). **No push.**<br>**(3) Findings:**<br>• MIN-1, MIN-2, MIN-3, OBS-1, OBS-3 → one test-hardening follow-up item, recorded only, not authorised;<br>• OBS-2 → may be tracked separately as a TDD evidence-process improvement;<br>• OBS-4 (503 instead of 403 where the Identity tables are missing) → accepted with release awareness;<br>• OBS-5, OBS-6, OBS-7, OBS-9 → deferred.<br>**(4) Not closed and not authorised:** PI-17b (security assessment) stays open; production, migration and configuration stay under D-244 (4) and D-327 C-1 … C-3; no further Identity slice; the follow-up item is not an implementation go. | Principal, 2026-11-26: "Approved for development/test. Merge authorised with pre-merge hygiene. Follow-up test-hardening backlog authorised. No push. No production authorisation." |

### 11.200 Decisions D-366 … D-368 (GQ-3 reconciled with D-357; Newsletter R1 temporal contract; S3-1d-4 go and acceptance)

Explicit Principal decisions of 2026-11-26 on the S3-1d-4 independent review (`docs/publicdigit/architecture/reviews/2026-11-26-s3-1d-4-independent-review.md`, PRINCIPAL DECISION REQUIRED) and the decision brief (`docs/publicdigit/architecture/reviews/2026-11-26-s3-1d-4-gq3-principal-decision-brief.md`): recommendations PD-1 … PD-4 adopted.

| # | Decision | Provenance |
|---|---|---|
| D-366 | **(PD-1, Option M) GQ-3 reconciled with D-357, a contract reconciliation, not a new proof.** GQ-3 (blueprint rev 4 §8: "T-1, AuthorityCheck and K-7 at one τ read one and the same `governanceClosedThrough`") means that **every Governance query uses the one per-organisation `governanceClosedThrough`, close then read** (G-Q1 (a); D-216 (1); its origin IR-R1C-01-R1 §3.4, written when τ was a query input). Under D-357 each query answers as known at its own moment: **identical boundary values across separate calls are not required, and none was proven.** The evidence is the shared-head refusal (holding the head makes AuthorityCheck and K-7 both refuse); the "non-decreasing boundaries" assertion is **not** GQ-3 evidence (review F3). **GQ-3's T-1 part remains open** until S3-1d-3. | Principal, 2026-11-26: PD-1 adopted ("I accept the recommendations written in the document") |
| D-367 | **(PD-2) Newsletter R1 temporal contract** (D-73; M-TDD-01 rev 4 §7; blueprint §5.1; thin slice §6.4). In one send:<br>• the editor's AuthorityCheck is **re-checked at send time** and stored with the issue;<br>• the audience (K-4) and the participation rule (K-7) apply **at the send's one τ**;<br>• the snapshot records the answers and the temporal basis the send acts on.<br>While no written participation rule can be recorded, K-7's answer as known now is its answer at any τ. **Constraint: S3-2 must not make written participation rules recordable until K-7 can satisfy the send's temporal contract.** This is a constraint only; **no shared-τ API, combined query, cache or rule-history mechanism is designed or authorised.** | Principal, 2026-11-26: PD-2 adopted |
| D-368 | **(PD-3, PD-4) Governance S3-1d-4 (`ParticipationRuleAsAt`, K-7; commit `3659a0785`).**<br>**(1) The implementation go of 2026-11-26** ("Implementation GO: Governance S3-1d-4", development and test only) **is recorded here**; it had not been recorded because that go's prompt forbade register edits.<br>**(2) ACCEPTED for development and test**, under D-366's reading, with the independent review's non-blocking findings:<br>• **F5** (an explicit refusal verdict) and **F6** (standing versus belonging; the `InForceUnrestricted` vocabulary): **before the first consumer**;<br>• **F2, F3, F7**: documentation, comment and test-label corrections in a later authorised follow-up;<br>• **F9, F10**: observations (`day` is provenance only).<br>**(3) Not:** production or production migration; Newsletter R1 readiness; S3-1d-3 or T-1; S3-2; any further implementation. PBDIGIT-389 stays in progress. | Principal, 2026-11-26: PD-3 and PD-4 adopted |

### 11.201 Decisions D-369, D-370 (the organisation's time zone; its founding date)

Explicit Principal decisions of 2026-11-26 on DM-7 and DM-8 of the decision brief `docs/publicdigit/architecture/reviews/2026-11-26-dm-1-to-dm-8-principal-decision-brief.md` (Option A for both), with the Principal's own refinement of DM-7.

| # | Decision | Provenance |
|---|---|---|
| D-369 | **(DM-7, Option A, refined) The organisation's time zone is an authoritative fact owned by Organisation** (D-239):<br>• it is **set in the organisation's settings by the organisation's owner or administrator**;<br>• it is never inferred from server configuration, a user's location or an informal override (D-356);<br>• **a change has an effective date, and earlier mappings are preserved** (history kept).<br>**Not decided here:**<br>• who counts as the organisation's "owner or administrator" in the new model. The legacy organisation roles are excluded for registry organisations (D-160); platform contacts carry no authority (D-193 R-B); PublicDigit's service-provider roles (D-311) are not the organisation's. This is an open question for the PL-13 plan;<br>• the technical representation (aggregate, storage, API, events): PL-13's design. | Principal, 2026-11-26: DM-7 Option A; "timezone must be set in organisation's setting by the organsiation onwer or administrator of the organisation" |
| D-370 | **(DM-8, Option A) "Registration" in D-276 and D-336 means the organisation's own founding date, supported by its founding evidence.** It is the historical boundary for Governance's root-unit existence (days before it are refused, D-336, delivered with PL-13 per D-356). **The day the organisation joins PublicDigit is a separate fact** and never redefines the organisation's history. How the founding date is recorded and evidenced is PL-13's design.<br>*Annotation (2026-11-26): refined by **D-371** (established existence, with its basis); the text above is unchanged.* | Principal, 2026-11-26: DM-8 Option A |

### 11.202 Decisions D-371 … D-374 (PL-13: established existence, conflicting evidence, period evidence, the calendar's start)

**Source:** explicit Principal decisions of 2026-11-26 on D1 … D4 of `docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-final-semantic-temporal-challenge.md` §10. The Principal accepted the recommendations of the Principal DDD Architect's review of that report ("I accept the recommendations written in the document"; the review's §4: D1 yes, D2 record with declared conflict, D3 no automatic date from a period, D4 time zone only from its establishment instant).

**Not recorded here:** the earlier PL-13 approvals of 2026-11-26 (PQ-1, PQ-2, PQ-4, PQ-6; U-1 … U-3; the lifecycle gates). They await their own recording authorisation. PQ-3 is withdrawn by D-374; PQ-5's content is replaced by D-371 … D-373.

| # | Decision | Provenance |
|---|---|---|
| D-371 | **(D1) Established existence: refines D-370.** Governance's historical boundary (D-336) is the organisation's **established existence**, a fact owned by Organisation:<br>• **a date recorded by the founding registrar from evidence** (D-148);<br>• **with its basis:** **founding established** (the evidence establishes that the organisation was founded on that date), or **existence established** (the evidence establishes only that the organisation existed on that date; it was founded on or before it).<br>**Rules:**<br>• a date with the *existence established* basis **is never presented as the founding date**;<br>• the PublicDigit joining date is never used (D-370 unchanged on this point);<br>• **the platform checks only:** an evidence reference is present, the basis is stated, the date is a valid calendar date. It never judges the content of the evidence (D-148);<br>• Governance applies its own rule (D-336) to this fact. **Days before the date are refused**; with no established existence, Governance acts that need it are refused (fail-closed).<br>**Refined:** D-370's "the organisation's own founding date, supported by its founding evidence" now reads "the organisation's established existence date with its basis". D-370's other content stands (joining is separate; the boundary never redefines history).<br>**Not decided:** correction and challenge of a recorded date. This is a production gate: no production recording before a correction or challenge procedure is decided. | Principal, 2026-11-26: D1 "Yes — allow established existence" |
| D-372 | **(D2) Conflicting evidence: the registrar may record a defensible determination, and must declare known conflicting evidence.**<br>**The registrar:**<br>• references the supporting evidence;<br>• makes an explicit declaration: either "no conflicting evidence known", or "conflicting evidence known", referencing it;<br>• records their determination, **or records nothing**.<br>**The system does not adjudicate the conflict and conceals no declared conflict.** The record stays challengeable (D-148).<br>**Deferred:** a formal correction or challenge mechanism (the production gate of D-371). **No Evidence or Adjudication subsystem is created.** | Principal, 2026-11-26: D2 "Record with declared conflict" |
| D-373 | **(D3) No automatic date from a period.**<br>• A statement of a year or period (e.g. "founded during 1998") **is not converted into an exact date**: not by the software, and not as a recorded determination.<br>• The registrar may record a date only where reliable evidence establishes that date (for example, a dated document showing existence), with the basis of D-371.<br>• **The software never derives a date.**<br>**Not decided:** a deliberate domain rule interpreting period statements. It would need its own Principal decision. | Principal, 2026-11-26: D3 "No automatic date from a period" |
| D-374 | **(D4) The calendar answers only from the moment the organisation's first time zone is established.**<br>• For an instant before that establishment instant, the organisation's local-date answer is a **refusal**, never a date.<br>• **Withdraws the approved but unrecorded PQ-3** ("the first time zone applies from the founding date"). Amendment A-6 of the reconciliation proposal is therefore unnecessary.<br>• **A historical extension (answers before the establishment instant) is added only when a real consumer requires it, with its own decision.**<br>**Effect on Governance:** none. Its boundary compares dates (D-336, D-371), and every existing caller asks about the current moment. D-369 (effective-dated, history kept) is unchanged. | Principal, 2026-11-26: D4 "Timezone only from its establishment instant" |

### 11.203 Decisions D-375 … D-381 (PL-13 EP-01 P1 prerequisites)

**Source:** the Principal reviewed and **accepted the PL-13 EP-01 implementation plan v4.1** (`docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-implementation-plan-v4.1-candidate.md`), acknowledged PD-1, and explicitly authorised recording the decisions below ("I accept the recommendations written in the document", 2026-11-26). Each decision is recorded **within the scope stated in plan v4.1** (sections cited).

**Not decided here:**
- **the P1 implementation go** (separate);
- PQ-2 (a P3 prerequisite);
- PQ-6 (MEM-06);
- PQ-3 stays withdrawn (D-374); PQ-5 stays replaced (D-371 … D-373).

| # | Decision | Provenance |
|---|---|---|
| D-375 | **(PD-1) The `CalendarDate` year range 1 … 9999 is a technical representation bound, not a domain rule** (plan v4.1 §3). It can be revised without a domain decision. | Principal, 2026-11-26: PD-1 acknowledged |
| D-376 | **(U-1) In EP-01, the authority to record calendar facts is an Organisation-owned application port, `CalendarAuthority`, with no production implementation** (plan v4.1 §5, §8):<br>• no class under `app/` implements it; test doubles exist only under `tests/`; the commands are therefore not wired and fail closed outside tests;<br>• the actor is an opaque reference (`Shared` `ActorId`);<br>• no Organisation → Governance dependency is introduced;<br>• no Platform account, platform contact or registrar record is treated as authority.<br>**The production mechanism is a Principal decision before any runtime use, together with I-6.** | Principal, 2026-11-26: U-1 Option A |
| D-377 | **(U-2) EP-01 exposes no application command for changing the time-zone setting** (plan v4.1 §4.1, §5):<br>• the domain change method exists for domain behaviour and tests only;<br>• changes wait for an organisation administrator office, which must be defined and authorised before production;<br>• the founding registrar's initial establishment is read as the organisation setting its time zone under D-369.<br>**No administrator office, role or permission is defined by this decision.** | Principal, 2026-11-26: U-2 Option A |
| D-378 | **(U-3) In EP-01, established existence may be recorded only once.** This is an **EP-01 restriction**, pending a correction or challenge procedure, **not a permanent domain invariant** (plan v4.1 §4.2):<br>• it is guaranteed by the repository port's atomic refusal (`AlreadyRecorded`), not by an earlier read (§4.3);<br>• **no correction workflow exists**;<br>• a correction or challenge procedure is a production gate (D-371). | Principal, 2026-11-26: U-3 Option A |
| D-379 | **(PQ-4) A later time-zone setting, when an authorised change exists, is forward-only and reasoned** (plan v4.1 §4.1):<br>• `effectiveFrom` is not earlier than its recording instant;<br>• it is strictly after the last setting's `effectiveFrom`;<br>• it carries a non-empty reason;<br>• earlier settings are never rewritten (D-369). | Principal, 2026-11-26: PQ-4 Option A |
| D-380 | **The P1 lifecycle gates are separate** (plan v4.1 §14):<br>**A** implementation complete · **B** verification evidence (the RED run before the code, the GREEN run, the Architecture suite with no new failures beyond the known ones, in the dedicated worktree) · **C** developer documentation · **D** a fixed commit, **only if the implementation go authorises it** · **E** independent review of that commit · **F** Principal acceptance.<br>**No gate implies the next.** Acceptance does not authorise merge; merge does not authorise push; push does not authorise a production migration; a production migration does not authorise sending newsletters. | Principal, 2026-11-26: lifecycle gates |
| D-381 | **(PQ-1) Registrar first:**<br>• **the founding registrar (D-148)**, acting on the organisation's founding decision and evidence, **is the authority basis for the initial establishment of the time zone and the recording of established existence**;<br>• a future organisation administrator office may manage later settings, but its definition and permissions are **deferred**.<br>**In P1 this gives `CalendarAuthority`'s question its meaning only; no check is implemented (D-376).** | Principal, 2026-11-26: PQ-1 Option A |

### 11.204 Decision D-382 (PL-13 EP-01 plan v4.1 accepted)

| # | Decision | Provenance |
|---|---|---|
| D-382 | **The PL-13 EP-01 implementation plan v4.1 is ACCEPTED** (EP-01), as the plan for **P1 only**: `docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-implementation-plan-v4.1-candidate.md`. The file name keeps "candidate"; this decision is its acceptance.<br>**Recorded prerequisites:** D-375 … D-381.<br>**Its scope and safeguards are unchanged:** the §2 scope, the §15 file boundaries and dedicated worktree, the §16 exclusions, and the gates of D-380.<br>**Not authorised:**<br>• **P1 implementation**: it needs a separate, explicit implementation go;<br>• P2, P3, MEM-06;<br>• production migration, deployment, merge, push.<br>Where the plan's labels say "APPROVED, UNRECORDED" for items now recorded as D-375 … D-381, the register governs. | Principal, 2026-11-26: "accept v4.1 as the implementation plan"; recording authorised ("I accept the recommendations written in the document") |

### 11.205 Decisions D-383 … D-386 (first working journey: DM-4, DM-1, I-6 in principle, DM-6 in principle)

**Source:**
- the Principal DDD Architect's review (2026-11-26) of Session C's brief `docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-principal-decision-brief.md`, which builds on Session A's brief `…/2026-11-26-dm-1-to-dm-8-principal-decision-brief.md`. *Provenance annotation (2026-11-26, finding F-1): that advisory review existed only in the conversation. A faithful excerpt, with the Principal's acceptance recorded separately, is saved at `docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-principal-architect-advisory-review-provenance.md`*;
- the Principal's acceptance of that review's recommendations ("I accept the recommendations written in the document").

**The review accepted:**
- DM-4 and DM-1 as recommended;
- **I-6 and DM-6 in principle, with safeguards**;
- and it required that **the pilot organisation be named before the I-6 risk is accepted**.

**Recorded accordingly:**
- **No implementation is authorised.**
- **The pilot risk acceptance of D-200 (4) is NOT recorded**: no pilot organisation has been named.

| # | Decision | Provenance |
|---|---|---|
| D-383 | **(DM-4, option a) An organisation joining PublicDigit may bring its own existing member register as its starting record. That is joining, not the migration excluded by D-160.**<br>• **Guard:** this route **must never be used to move a legacy PublicDigit organisation's data** (for example, by exporting the legacy store and re-importing it). That is the cutover, kept out of Release 1 (D-160, D-219 (1)).<br>• The guard is to be enforced in the import's contract, its tests and, where appropriate, an architecture guard.<br>• D-160 is unchanged (read by its stated purpose). | Principal, 2026-11-26: DM-4 as recommended |
| D-384 | **(DM-1, option a) The first members enter the new membership record by an attested import of the organisation's existing register.** Each row records an **existing** membership with attested provenance (D-148: recorded from evidence). **It is not an admission.**<br>**Three business events are kept distinct:**<br>• **admission:** a new membership event (D-149, D-355);<br>• **attested recording:** recording an existing membership from the organisation's evidence;<br>• **migration** of legacy PublicDigit data, excluded (D-383).<br>**Existing members are not re-admitted by a new resolution**: that would record admissions that never happened. New members later use the application journey.<br>**Acceptance condition for the future import:** success is not "rows inserted". **The import must establish each member's standing from evidence** (a recorded term, or the filed statute basis of D-346). Otherwise members start lapsed (D-177 §3) and receive no newsletter (D-161): **the "empty audience" risk is on the first journey's critical path.**<br>**Still open before the import is built:** DM-2 (who attests), DM-3 (duplicates and bad rows), DM-5 (orchestration), and the D-346 basis design. The statute basis is **per organisation**; no statute pattern is hard-coded. | Principal, 2026-11-26: DM-1 as recommended |
| D-385 | **(I-6, option a, IN PRINCIPLE) The founding registrar's first access uses the accepted bootstrap design** (I-TDD-02 rev 12 §9; D-198, D-199, D-200), **together with Platform founding step 6**, for development and test, when authorised.<br>**Its invariants are kept:**<br>• one bootstrap per organisation for its lifetime (INV-CLM-2);<br>• the account is bound to the registrar's organisation person reference;<br>• **a bootstrap claim is identity binding only and confers no constitutional authority**: the registrar's authority comes from the recorded founding decision (D-148, D-196);<br>• no Platform staff, platform contact or counterparty verification is an authority source (D-1a, D-167, D-175, D-193 R-B).<br>**NOT decided or authorised here:**<br>• **the I-6 go** (D-244 (4) still prohibits bootstrap claims);<br>• **the D-200 (4) acceptance of the registrar-address risk, which requires a named pilot organisation and is not recorded**;<br>• the general B-T1 / B-T2 rule (after Platform D-7);<br>• production (D-200 (5), PI-17b). | Principal, 2026-11-26: I-6 accepted in principle; the pilot organisation is to be named before the risk is accepted |
| D-386 | **(DM-6, option a, IN PRINCIPLE) The holder of `manage-claims` (D-196) is an office designated by a recorded resolution part of the organisation**, following the editor pattern (D-361). **The first such designation may name the founding registrar**, because there is one bootstrap per organisation (INV-CLM-2), and otherwise no second person could ever be enabled.<br>**Safeguards:**<br>• **the bootstrap binding itself does not grant `manage-claims`**;<br>• the first designation needs **a valid authoritative basis that is not circular**: a resolution of the organisation's competent body (for example, part of the founding decision or a board resolution), recorded from evidence by the registrar (D-148, D-167), challengeable, and checked by AuthorityCheck at each act (D-12).<br>**The exact chain of evidence and authority** by which the first designation is recorded is **an implementation-plan contract item**, not a reopening of Identity.<br>**NOT authorised:** the Governance `manage-claims` act, the "designate claims officer" part type, or any implementation. | Principal, 2026-11-26: DM-6 accepted in principle, with the safeguard that the first `manage-claims` designation needs a non-circular authoritative basis (the bootstrap confers no `manage-claims`) *(provenance wording corrected 2026-11-26, finding F-6; the decision text is unchanged)* |

*Annotation to D-383 (2026-11-26, finding F-5; the decision text is unchanged):*
- **The Principal's accepted substantive requirement:** the own-register route **must not become a legacy PublicDigit migration route**.
- **The enforcement sentence** ("in the import's contract, its tests and, where appropriate, an architecture guard") **comes from the advisory review** ("a boundary that must be preserved in the business decision, implementation contract, tests and architecture guards where appropriate"; provenance record above).
- It describes how the requirement is to be preserved. **It is not a separate decision and authorises no implementation.**

### 11.206 Decisions D-387 … D-391 (first working journey: import contract and first-officer authority)

**Source:**
- the decision brief `docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-import-and-bootstrap-contract-decision-brief.md` (rev 4), A-1 … A-5;
- the Principal DDD Architect's advisory recommendation (conversation, 2026-11-26): "Approve A-1, A-2, A-3, A-4 and A-5 as recommended", A-5 "with safeguards 1–5";
- the Principal's acceptance: "I accept the recommendations written in the document".

**Recorded within the brief's scope.**
- **Not authorised:** the import, I-6, the bootstrap, Governance G-1 … G-5, Organisation's person profile, PL-13 P2/P3, or any implementation.
- **Not decided:**
  - the brief's implementation contract candidates (§9 B), including **how a row's correspondence to a recorded membership is recognised** (Membership stores no member number);
  - C-1 (the pilot and its D-200 (4) risk acceptance).

| # | Decision | Provenance |
|---|---|---|
| D-387 | **(A-1) Attestation scope.**<br>• The competent organ's resolution part attests **one exact register package** (identity and content fingerprint; the register's reference date) **together with its validation snapshot** (the outcome of each row under a named validation version).<br>• The importer is recorded as importer and gains no authority.<br>• **The executable set is the rows Importable in that snapshot.**<br>• Execution re-checks each row and **may record fewer rows (reported as "changed since attestation"), never more or different ones.** Any other change needs a new attestation.<br>• The snapshot's standing projection is **informational** and binds nothing later. | Principal, 2026-11-26: A-1 approved as recommended |
| D-388 | **(A-2) Row outcomes; an import never changes recorded memberships.**<br>**Outcomes:**<br>• Importable;<br>• Refused with a reason (no known start date, D-345; invalid shape; a period instead of a date);<br>• Importable but projected lapsed (no term and no applicable determination, D-346);<br>• Held: the same member twice within a package (**every such row**); correspondence to a recorded membership with different facts; contradictory values;<br>• Already recorded: correspondence with identical facts.<br>**Rules:**<br>• **an import only adds memberships for members with none recorded, and never duplicates, changes, ends, re-terms or overwrites a recorded one.** Such changes go only through ordinary Membership acts;<br>• **no matching on names or contacts, and no merging;**<br>• refused and held rows stay outside the membership facts and are reported;<br>• **an attested package is never changed.** Corrections come as a new package (complete or supplemental), attested on its own; there is no delta import.<br>**How correspondence is recognised is not decided here** (an implementation contract; the member number is not thereby made a membership identity or matching key). | Principal, 2026-11-26: A-2 approved as recommended |
| D-389 | **(A-3) Organisation coordinates the import; each context owns its own facts.**<br>• Organisation owns the import process (packages, validation snapshots, per-row status, report), person records and contacts (D-101, D-354).<br>• Identity issues the organisation-local `PersonRef` (I-1).<br>• Membership owns the attested membership facts and its own import source record for supplied unit information.<br>• **The coordinator writes no other context's facts; it uses their published ports.**<br>• The failure, recovery and idempotency contract belongs to the implementation plan. No saga, bus or distributed transaction is presumed, and no cross-context atomicity is assumed. | Principal, 2026-11-26: A-3 approved as recommended |
| D-390 | **(A-4) "Membership does not expire" is a recorded statute determination.**<br>• The competent organ records **one determination**: the filed statutes document (checked as filed; its fingerprint as the version), the clause, the determination, and **an explicit cohort expressed in the attested package's rows**.<br>• **Each covered membership refers to the determination; the evidence is not copied.**<br>• A row may fall under at most one determination; a row under two is Held.<br>• **The software never interprets statute text.**<br>• **A missing term never by itself means open-ended:** without an applicable determination the row is "no term recorded" and lapsed (D-346, D-177 §3).<br>• Current standing and newsletter eligibility are evaluated at their own dates (PL-13 calendar; D-161). The import does not make anyone in force by itself.<br>• D-346 is applied, not changed. | Principal, 2026-11-26: A-4 approved as recommended |
| D-391 | **(A-5) The founding registrar may record an adopted resolution that designates themselves**, under five safeguards:<br>**(1)** the resolution is the competent organ's adopted act: the registrar records it and does not author, alter or decide it;<br>**(2)** the recorded part cites the filed resolution document;<br>**(3)** the record is challengeable (D-148);<br>**(4)** the organisation's organs or initial contacts are notified of the recorded designation;<br>**(5)** the bootstrap binding is never cited as authority (D-385, D-386).<br>**The authority chain stays non-circular:** recording rests on the founding decision (D-148); `manage-claims` rests on the recorded designation (D-386). **No adapter, part type or act is authorised.** | Principal, 2026-11-26: A-5 approved with safeguards 1–5 |

### 11.207 Decision D-392 (first working journey: how an import row finds its person, PDR-1)

**Source:**
- the technical contract `docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-technical-contract.md` TC-2 (PDR-1);
- the Principal DDD Architect's recommendation (conversation, 2026-11-26): "PDR-1 — Option A accepted", with safeguards;
- the Principal's acceptance: "I accept the recommendations written in the document".

**A business decision only; no implementation is authorised.**

| # | Decision | Provenance |
|---|---|---|
| D-392 | **(PDR-1, Option A) The organisation's member number is an organisation-local attribute of Organisation's own person record** (D-101), **owned by the Organisation context**. It may be used to let an import row correspond to an existing Organisation person record. The correspondence chain is: **import row → Organisation person record → Identity `PersonRef` (issued by Identity) → Membership record (Membership's own facts)**.<br>**The member number is not:**<br>• a global person identifier;<br>• an Identity `PersonRef`;<br>• a Membership identifier;<br>• a universal matching key;<br>• authority to merge people.<br>**Safeguards:**<br>(1) member numbers are organisation-local;<br>(2) **their uniqueness and reuse policy is to be defined explicitly within the Organisation context** (not decided here);<br>(3) a member number alone never triggers automatic merging of people;<br>(4) **missing, ambiguous, conflicting or unreliable correspondence is Held for human resolution** (D-388);<br>(5) Identity alone issues `PersonRef`;<br>(6) Membership alone owns membership facts;<br>(7) the add-only import never overwrites, alters or duplicates a recorded membership (D-388);<br>(8) correspondence resolution is auditable;<br>(9) a syntactically valid number is not thereby reliable;<br>(10) no alternative identity-matching mechanism is created.<br>**Not decided:** the uniqueness and reuse policy; the conflict-resolution procedure; persistence; the algorithm. These belong to the technical contract and plan, and come back to the Principal where they are business rules. | Principal, 2026-11-26: PDR-1 Option A accepted, with safeguards 1–10 |

### 11.208 Decision D-393 (first working journey: plan approved; S-1 go)

**Source:**
- the Principal DDD Architect's recommendation (conversation, 2026-11-26): "Approve plan and GO for S-1", with acceptance conditions 1–11;
- the Principal's acceptance: "I accept the recommendations written in the document".

| # | Decision | Provenance |
|---|---|---|
| D-393 | **(1) The first-working-journey minimal execution plan** (`docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`, rev 2) **is APPROVED as the plan.** Its slices S-2a … S-7 and the conditional G-2/G-3 each still need their own go.<br>**(2) S-1 is AUTHORISED, for development and test only:** Governance's `RecordingAuthorityPort` adapter (G-1), answering whether the founding registrar may record (technical contract TC-7).<br>**Conditions:**<br>• tests first (RED, then GREEN);<br>• the registrar's own office, holder and commencement day are validated;<br>• refusals are tested for another person, office, organisation and a premature day;<br>• unfiled documents are rejected;<br>• the bootstrap is never consulted;<br>• the existing `RecordingPipeline` tests stay green;<br>• architecture guard tests;<br>• gates A–F (D-380);<br>• no new Architecture failures beyond the 4 known ones (PBDIGIT-358);<br>• a developer guide;<br>• **no production wiring**.<br>**(3) Not authorised:**<br>• G-2 … G-5;<br>• any change to Identity, Organisation, Membership or Platform;<br>• production;<br>• PL-13 P2/P3, I-6, the import;<br>• push or merge.<br>**One commit of S-1 on a dedicated branch is authorised** (D-380 D).<br>**(4) Unchanged:**<br>• the open policy items (member-number uniqueness and reuse; the held-row resolver; MEM-12; C-1; PL-13 P1 acceptance);<br>• D-351 and D-356. | Principal, 2026-11-26: plan approved, GO for S-1 |

### 11.209 Decisions D-394, D-395 (PL-13 P1 and first-journey S-1 accepted and integrated)

**Source:**
- the Principal DDD Architect's decision package (conversation, 2026-11-26), items 1–8;
- the Principal's acceptance: "I accept the recommendations written in the document".

| # | Decision | Provenance |
|---|---|---|
| D-394 | **PL-13 EP-01 P1 (organisation calendar core) is ACCEPTED for development and test**: implementation `4a1d60008`; independent review `73ccca30a` (ACCEPTABLE WITH NON-BLOCKING FINDINGS).<br>• **R-2 and R-3 are non-blocking follow-ups.**<br>• The pre-merge database-backed Architecture gate is accepted as partial; it is **verified after the merge**.<br>• **Integration into `election-flow-updated` authorised**, before S-1.<br>• **Not authorised:** PL-13 P2, P3; production; push. | Principal, 2026-11-26: decision package items 1–3, 8 |
| D-395 | **First-journey S-1 (G-1, the founding-registrar recording-authority adapter) is ACCEPTED for development and test.**<br>• **Commits `a309af40a` and `85da16815` are ratified** as the complete S-1 (the second adds a test D-393 required). It is not squashed.<br>• **F-3** (Undetermined, i.e. waiting, where authority cannot be established; fail-closed) is accepted.<br>• **F-4, F-5, F-6 are non-blocking follow-ups.**<br>• The pre-merge database gate is accepted as partial; it is verified after the merge.<br>• **Integration authorised**, after PL-13 P1.<br>• **Not authorised:** binding G-1, G-2 … G-5, any next slice, production, push. | Principal, 2026-11-26: decision package items 4–8 |

### 11.210 Decisions D-396 … D-399 (first working journey S-2a: scope and G-4 contract, U-1 … U-4)

**Source:**
- the decision brief `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-g4-scope-and-contract-decision-brief.md` and the candidate plan `docs/plans/20261126-2106-first-working-journey-s2a-g4-register-package-attestation-plan.md` (rev 2);
- the Principal DDD Architect's recommendation (conversation, 2026-11-26), ratified by the Principal ("I accept the recommendations written in the document": U-4 B, U-1 (a), U-2 TD-1 and TD-2, U-3 defer).

**None of these authorises S-2a-1 implementation.** S-2a-1 still needs plan acceptance and an explicit go.

| # | Decision | Provenance |
|---|---|---|
| D-396 | **(U-4, Option B) The S-2a row of the D-393 plan is split into independently authorised slices:**<br>• **S-2a-1:** G-4 register-package attestation **recording only**;<br>• **S-2a-2:** the G-4 read side, i.e. the published attestation lookup **and** the attestation-based authority answer (`record-attested-membership`). Governance owns both; the D-357 / D-366 query boundary applies; organisation isolation;<br>• **G-2:** the D-391 citation and notice safeguard, planned and authorised separately;<br>• **S-4:** Membership consumes Governance's authority answer;<br>• **S-5:** execution and fingerprint integrity verification.<br>*(The published lookup was not in the original S-2a row; it enters through S-2a-2.)*<br>**Only the slicing of the D-393 plan is amended;** no other sequence or decision changes. | Principal, 2026-11-26: U-4 Option B |
| D-397 | **(U-1, Option (a)) Attestations are immutable facts.**<br>**S-2a-1 implements none of:**<br>• a uniqueness rule for package attestations;<br>• automatic supersession;<br>• automatic selection of an authoritative attestation;<br>• conflict interpretation.<br>**Consumption contract:**<br>• a consumer **cites exactly one attesting part** (resolution id and part id);<br>• it **refuses conflicting package fingerprints** for the same package id;<br>• it **never silently chooses** between attestations.<br>**Downstream, not decided here:** the meaning of multiple snapshots, differing reference dates and contradictory later attestations. | Principal, 2026-11-26: U-1 Option (a) |
| D-398 | **(U-2) The G-4 technical contract.**<br>**TD-1, fingerprints:** `sha256:` followed by 64 lowercase hexadecimal characters.<br>• Organisation owns the canonical serialisation, and computes the package and snapshot fingerprints.<br>• Governance validates the format only when recording, and receives no package rows or personal data.<br>• S-5 recomputes and verifies both fingerprints.<br>• **The canonical serialisation is a required S-5 contract item;** it is not implemented in S-2a-1.<br>**TD-2, reference date:** ISO civil date `YYYY-MM-DD`, meaning **the date as of which the Organisation declares the register true**.<br>• No time zone; no PL-13 conversion.<br>• **No comparison with the Governance resolution's decision date in S-2a-1**, so no unrecorded `Day`-origin rule is introduced. | Principal, 2026-11-26: TD-1 and TD-2 approved |
| D-399 | **(U-3) Withdrawal, supersession and annulment are deferred.** S-2a-1 records an immutable attestation fact. It neither implements nor removes these mechanisms. **Challengeability is preserved** through the organisation's processes (D-148). Any platform mechanism for annulment or supersession is outside S-2a-1. | Principal, 2026-11-26: U-3 defer |

### 11.211 Decision D-400 (S-2a-1 plan accepted; implementation go)

| # | Decision | Provenance |
|---|---|---|
| D-400 | **(1) The S-2a-1 plan** `docs/plans/20261126-2106-first-working-journey-s2a-g4-register-package-attestation-plan.md` (rev 3) **is ACCEPTED.**<br>**(2) S-2a-1 is AUTHORISED for development and test:**<br>• `PartType::AttestRegisterPackage`;<br>• the `RegisterAttestation` value object (exactly the six D-398 fields);<br>• the recording-time check in `Resolution::record`, with `Violation::RegisterAttestationIncomplete` (not re-run on reconstitution);<br>• the `PartInput` docblock;<br>• the plan's tests, including the PostgreSQL round-trip in the isolated harness;<br>• a developer guide and evidence.<br>**One dedicated branch and worktree, and one implementation commit, are authorised.**<br>**(3) Conditions:**<br>• verify the repository first; preserve unrelated work; show domain purity;<br>• **no migration, decoder redesign or production binding (G-1 stays unbound)**;<br>• stop and ask if a new rule or a persistence change becomes necessary;<br>• no new Architecture failures beyond the known baseline (verified, not assumed).<br>**(4) Not authorised:** S-2a-2, G-2, S-2b, S-4, S-5; any lookup, uniqueness, supersession, withdrawal, canonical serialisation or fingerprint recomputation; changes to other contexts; push; merge. **Implementation completion is not acceptance.** | Principal, 2026-11-26: "ACCEPT THE S-2a-1 PLAN" and the S-2a-1 implementation go ("I accept the recommendations written in the document") |

### 11.212 Decisions D-401, D-402 (S-2a-1 identifier character set; S-2a-1 accepted and integrated)

**Source:**
- the Principal DDD Architect's review of S-2a-1 and its independent review `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-1-independent-review.md` (conversation, 2026-11-26), ratified by the Principal ("I accept the recommendations written in the document");
- the Principal's answer to Session A's merge-gate question: "Merge now; 413 separate".

| # | Decision | Provenance |
|---|---|---|
| D-401 | **(F-1/F-2) The register attestation's opaque identifiers are printable ASCII.**<br>• **`package` and `snapshot`:** 1–128 characters in the range 0x21–0x7E.<br>• **`validationVersion`:** non-empty, in the range 0x21–0x7E, **with no maximum length approved**.<br>• **What this refuses:** whitespace (including Unicode whitespace), control characters, NUL, DEL, non-ASCII characters and invalid UTF-8.<br>• **Scope:** a technical constraint on the Governance contract only, not a statement about the Organisation's business data or names.<br>• **The six-field D-398 contract is unchanged.** | Principal, 2026-11-26: F-1 Option A |
| D-402 | **First-journey S-2a-1 (G-4 register-package attestation recording) is ACCEPTED for development and test.**<br>• **Commits:** implementation `8d51e362d`; independent review `11627a4ed` (ACCEPTABLE WITH NON-BLOCKING FINDINGS); corrective follow-up `695fdb656` (D-401, plus F-3: the G-1 refusal reason asserted).<br>• **Findings:** F-4 is optional and not done; F-5 is a reminder for S-5's contract; F-6 is accepted.<br>• **F-7:** closed by the post-merge main-tree Architecture run, **403 tests with only the 4 known PBDIGIT-358 failures**.<br>• **Integrated** into `election-flow-updated` as merge `18da41b08`.<br>• **The F-2 requirement is met at the domain rule.** Invalid UTF-8 sent through any Governance command is pre-empted by `Recording::fingerprint` (a `JsonException`, pre-existing, all 8 commands). That is **PBDIGIT-413, kept separate and not authorised**.<br>• **Not authorised:** S-2a-2, G-2, S-2b, S-4, S-5; PBDIGIT-413; binding G-1; production; push. | Principal, 2026-11-26: S-2a-1 acceptance and merge authorisation; "Merge now; 413 separate" |

### 11.213 Decisions D-403 … D-408 (first working journey S-2a-2, the G-4 read side: Principal decision round PD-1 … PD-6)

**Source:**
- the discovery report `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-g4-read-side-discovery-and-contract.md` (rev 3 options, rev 4 §9.1);
- the independent architecture challenge `…/2026-11-26-fwj-s2a-2-rev2-principal-architecture-challenge.md` (`60d6981f8`);
- the Principal DDD Architect's recommendations, accepted by the Principal (conversation, 2026-11-27: "I accept the recommendations written in the document"; recording: "commit and record the decisions").

**None of these accepts the S-2a-2 plan or authorises its implementation.** Plan acceptance and an explicit implementation go are still required.

| # | Decision | Provenance |
|---|---|---|
| D-403 | **(PD-1, Option A′) S-2a-2 is citation-specific; D-397 and TC-9 stand unchanged.**<br>• The lookup (C-1) and the authority answer (C-2) read exactly the cited part (resolution id and part id). **They neither discover a package's attestations nor detect conflicts.**<br>• **Consequence, recorded:**<br>&nbsp;&nbsp;- a citation-specific answer cannot establish that no competing attestation of the same package exists;<br>&nbsp;&nbsp;- "Authorised" never means "no conflict exists".<br>• **A Governance read by package (conflict detection, D-397 second bullet; TC-9 #1) is a separate prerequisite of S-5.** It is its own Governance slice, with its own plan and go. **S-5 must not be authorised for execution before that capability exists.**<br>• Whether C-2 itself must also refuse on a conflict is decided when that slice is planned. | Principal, 2026-11-27: PD-1 A′ |
| D-404 | **(PD-2, Option I-b) The published `AuthorityAnswer` is extended with an explicit basis kind; there is no parallel answer type.**<br>• The `basisKind` values are `tenure` (a term whose basis is a resolution part), `registrar-record` (a term recorded from evidence, D-148) and `organ-part` (an organ's resolution part directly, D-355).<br>• It is **set on every Authorised answer**, and is never inferred from empty fields or from `competenceKind`.<br>• **No overloading** of `positionRef`, `tenureRef` or other fields.<br>• **Compatibility:** the existing `authorised()` factory receives the kind explicitly, at its two existing call sites; existing values are unchanged.<br>*(Named "registrar attestation" in the decision prompt; recorded under the existing domain value `registrar-record`, so it is not confused with the register attestation (G-4). The meaning is as decided.)* | Principal, 2026-11-27: PD-2 I-b |
| D-405 | **(PD-3, Option A) A declared competence gap on the attest part answers `Unknown` with the reason `competence-undetermined`** (D-181, D-202 (2), D-300).<br>• **Never** Authorised, and **not** converted to NotAuthorised; a contradiction is NotAuthorised (`competence-not-established`).<br>• **The published reason set is closed**, and marks which reasons are transient (`boundary-not-closed`) and which are permanent for the part (a recorded gap).<br>• **Consumers (S-4) carry the reason unchanged**; fail-closed for every act needing authority.<br>• The S3-1d-2 editor check's mapping is not changed by this decision. | Principal, 2026-11-27: PD-3 A |
| D-406 | **(PD-4) The temporal contract of the attestation authority answer:**<br>**(1)** d is the authority evaluation day (the consumer's `evaluatedFor`);<br>**(2)** the answer echoes d;<br>**(3)** d ≥ the part's effective day;<br>**(4)** d ≥ the resolution's decision day;<br>**(5)** Governance imposes no upper bound in S-2a-2;<br>**(6)** the consuming context imposes its own upper bound (for Membership, D-205 (1));<br>**(7)** no comparison of d with the attestation's reference date (D-398 TD-2);<br>**(8)** repeated answers for qualifying days are permitted, because Governance keeps no lifecycle state; duplicates are prevented by the consumer's add-only rules;<br>**(9)** Governance never claims to enforce downstream temporal rules.<br>**PQ-2 (the day-ordinal origin) remains approved but unrecorded:**<br>• S-2a-2 only compares and echoes ordinals and never converts dates (D-356);<br>• **recording PQ-2 is a prerequisite of PL-13 P3 and S-4**, not of S-2a-2. | Principal, 2026-11-27: PD-4 accepted |
| D-407 | **(PD-5, Option A) The lookup exposes the sitting reference only** (`SittingRef::ref`). **Not exposed:** the sitting date, minutes or minutes evidence, procedure evidence, the recorder, the recording authority, other parts, personal data. **Exposed:** the six attestation fields, the organ, the decision and effective days, the competence kind, and the rule reference, version and rules-document fingerprint (asserted only). | Principal, 2026-11-27: PD-5 A |
| D-408 | **(PD-6, Option B) No Governance published-language baseline change in S-2a-2.** The first context to import the Governance answer types (S-4 or S-5) lists them in `published-language.json` in its own slice. The A-3 ratchet enforces that at the first import. **No Governance Domain type is ever listed.** | Principal, 2026-11-27: PD-6 B |

### 11.214 Decision D-409 (S-2a-2 plan rev 6 accepted; implementation go)

**Source:** the Principal's instruction "Principal DDD Architect Instruction — S-2a-2: G-4 Read Side Implementation, Rev 6 Accepted Plan — Explicit Implementation GO" (conversation, 2026-11-27). It is recorded on 2026-11-27 at the Principal's instruction to remedy independent-review finding IR-3 (`docs/publicdigit/architecture/reviews/2026-11-27-fwj-s2a-2-implementation-independent-review.md`).

**This entry records an authorisation already given. It decides nothing new and widens nothing.**

| # | Decision | Provenance |
|---|---|---|
| D-409 | **(1) Plan acceptance:** the S-2a-2 implementation plan `docs/plans/20261126-2255-first-working-journey-s2a-2-g4-read-side-plan.md`, **rev 6** (with the discovery and contract report `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-g4-read-side-discovery-and-contract.md`, rev 6), **is ACCEPTED**.<br>**(2) Implementation go, S-2a-2 only, within plan §4:**<br>• the citation-specific lookup (C-1, `RegisterAttestationLookup`) and the `record-attested-membership` authority answer (C-2, `AttestedMembershipAuthorityCheck`);<br>• the approved published types (`RegisterAttestationAnswer`, `AuthorityBasisKind`) and the `AuthorityAnswer` extension with the Approach A safeguard;<br>• the temporal contract, organisation isolation and read-only behaviour;<br>• the 24-step test-first sequence, unit, PostgreSQL (isolated harness) and architecture verification, the planted fault, the evidence and the developer guide.<br>**Bound by D-403 … D-408**, unchanged.<br>**(3) Not authorised:**<br>• commit, merge, push or deployment (each needs its own Principal authorisation);<br>• S-2b, S-3, S-4, S-5;<br>• by-package conflict detection;<br>• PL-13 P3; recording PQ-2;<br>• G-2; PBDIGIT-413;<br>• any new port, binding, migration or route;<br>• any change to D-403 … D-408. | Principal, 2026-11-27: "ACCEPTED the Rev 6 S-2a-2 implementation plan" and "AUTHORISED implementation of S-2a-2. This is an explicit implementation GO" |

### 11.215 Decision D-410 (S-2a-2 accepted and merged)

**Source:**
- the Principal's commit authorisation (2026-11-27) and merge authorisation ("I AUTHORISE THE MERGE OF S-2a-2 ONLY (commit 7fb201ccb) INTO election-flow-updated using --no-ff");
- the Principal's confirmation to merge onto the moved base;
- the Principal DDD Architect's post-merge review, recommending acceptance, which the Principal accepted on 2026-11-27 ("I accept the recommendations written in the document").

| # | Decision | Provenance |
|---|---|---|
| D-410 | **First-working-journey S-2a-2 (the G-4 read side: the citation-specific lookup and the `record-attested-membership` authority answer) is ACCEPTED for development and test.**<br>• **Implementation:** commit `7fb201ccb`, under plan rev 6 and D-409, bound by D-403 … D-408.<br>• **Independent implementation review:** ACCEPTABLE WITH NON-BLOCKING FINDINGS; IR-1 … IR-6 remediated in the same commit.<br>• **Integrated** into `election-flow-updated` as merge `7d029ebaf` (`--no-ff`). The base had moved to `b151b4c24` (EKS-57 … 59, another session); there was no overlap and no conflict, and the Principal confirmed.<br>• **Post-merge, main tree** (evidence `docs/publicdigit/governance/evidence/2026-11-27-fwj-s2a-2/` files 39–42):<br>&nbsp;&nbsp;- the Architecture suite: 403 tests, **only the 4 known PBDIGIT-358 failures** (baseline exceptions, not regressions), 0 errors;<br>&nbsp;&nbsp;- the Governance Organisational unit suites: 398 OK;<br>&nbsp;&nbsp;- the Governance PostgreSQL suite: 77 OK (pinned `postgres:15@sha256:7da5d534…`).<br>• **Not production readiness.**<br>• **Not authorised:** push; deployment; removing the S-2a-2 worktree or branch (a separate gate); S-2b, S-3, S-4, S-5; the by-package conflict-detection read (D-403, a prerequisite of S-5); PL-13 P3; recording PQ-2; G-2; PBDIGIT-413. | Principal, 2026-11-27: commit and merge authorisations; S-2a-2 accepted on the post-merge review |

### 11.216 Decisions D-411 … D-414 (Phase 1 master execution plan; DB-1 … DB-3)

**Source:**
- the master execution plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` (rev 4);
- the decision brief `docs/publicdigit/architecture/reviews/2026-11-27-first-working-journey-phase-1-decision-brief.md`;
- the Principal DDD Architect's review recommending acceptance and options A for DB-1 … DB-4, accepted by the Principal on 2026-11-27 ("I accept the recommendations written in the document").

**DB-4 (C-1, the pilot organisation) is NOT recorded.** Its option A requires the Principal to **name** the pilot organisation, and no name has been given. **None of these decisions authorises any implementation.**

| # | Decision | Provenance |
|---|---|---|
| D-411 | **Rev 4 of the first-working-journey plan is ACCEPTED as the single Phase 1 master execution plan** (the Minimum Working Capability).<br>• **Adopted:** the acceptance criteria A-1 … A-12; the four states (DONE, ACTIVE, BLOCKED BY DECISION, NOT AUTHORISED); the prerequisite gates GB-1 … GB-5; the per-slice evidence standard; the Phase 1 exclusions.<br>• **The D-393 slice ids are authoritative.** The brainstorm `20261126_2141_minimum_capability_path.md` is superseded as the working plan, and **its slice labels are not used**.<br>• **No slice, sequence or decision is changed. Every slice still needs its own plan and go.** | Principal, 2026-11-27: "Accept Phase 1 Master Plan Rev 4" (recommendation accepted) |
| D-412 | **(DB-1, PQ-2 recorded as approved on 2026-11-26) Governance's `Day` ordinal counts days from 0001-01-01 (day 0); ordinals are non-negative.**<br>• The fixed offset to Membership's 1970-01-01 epoch is 719 162 days.<br>• **The conversion lives in Governance Infrastructure (PL-13 P3)**; the Domain imports nothing from Organisation or Membership. **No informal conversion** (D-356).<br>• **This records an earlier approval; it is not a new decision.** Evidence: PL-13 plan v3 ("PQ-2 APPROVED, UNRECORDED: `Day` counts from 0001-01-01"); the register's note "the earlier PL-13 approvals of 2026-11-26 (PQ-1, PQ-2, …) … await their own recording authorisation"; PL-13 plan v4.1 ("needed before P3").<br>• **Effect:** PL-13 P3 may now be planned (gate GB-2 closed). Nothing is authorised. | Principal, 2026-11-26 (approval); recorded 2026-11-27 on DB-1 option A |
| D-413 | **(DB-2, option A; D-392 (2)) Within one organisation, a member number belongs to at most one Organisation person record, for all time: it is never reused as identity.**<br>• A register row whose member number was ever held by a **different** person record is **Held** for human resolution (D-392 (4), D-414).<br>• **Unchanged:** the member number is still never an identity, a `PersonRef`, a membership id, a matching key or merge authority (D-392).<br>• **Options B and C (reuse after an end; a per-organisation policy) are not adopted.** They may come later as their own decision.<br>• **Effect:** S-3 and S-5 are no longer blocked by this rule. | Principal, 2026-11-27: DB-2 option A |
| D-414 | **(DB-3, option A; D-392 "not decided", D-388) Held import rows are resolved by cause:**<br>**(i) Data problems** (a duplicate row within the package, contradictory values, a missing or invalid member number) are resolved **only by a new attested package** from the competent organ (D-388: an attested package is never changed).<br>**(ii) Correspondence problems** (does the row belong to an existing Organisation person record, or to a new person?) are resolved by **the founding registrar's audited decision, recorded from evidence** (D-148): who, when, the evidence and the chosen or new person record. It is **challengeable**.<br>**Limits:**<br>• **the registrar decides only which person record the row corresponds to, never membership facts** (Membership alone owns them, D-392 (6));<br>• the importer gains no authority (D-387);<br>• no merging (D-392 (3)).<br>**Not adopted:** option B (a designated register officer: possible later, as its own decision); option C.<br>**The decision-record format is an S-5 plan item.** | Principal, 2026-11-27: DB-3 option A |

### 11.217 Decisions D-415 … D-418 (PL-13 P2/P3 discovery: PD-1 … PD-4)

**Source:**
- the discovery report `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-discovery-report.md`;
- the candidate plan `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md`;
- the Principal DDD Architect's review recommending options A, accepted by the Principal on 2026-11-27 ("I accept the recommendations written in the document").

**None of these accepts the candidate plan or authorises any implementation** (P2, P3a, P3b, S-3, S-4, S-6, S-7). **The D-393 slice ids and the master plan (D-411) are unchanged.**

| # | Decision | Provenance |
|---|---|---|
| D-415 | **(PD-1, option A) PL-13 P3 is split into two slices:**<br>• **P3a:** one pure conversion between calendar dates and Governance `Day` (D-412);<br>• **P3b:** the organisation's "today", the existence start as a `Day`, the D-336 refusal, and the bindings.<br>**Proposed order:** P3a → P2 → P3b.<br>**Placement:** P3a is published from **Governance Application/PublishedLanguage**, so that consumers never import Governance Infrastructure (A-3).<br>• **This amends one clause of D-412** ("the conversion lives in Governance Infrastructure"), as the discovery report showed.<br>• **D-412's substance is unchanged:** day 0 = 0001-01-01; non-negative; one conversion only; the Governance Domain imports nothing from Organisation or Membership; no informal conversion (D-356).<br>• The conversion is framework-free, with no dependency on PHP's `calendar` extension. | Principal, 2026-11-27: PD-1 option A, including the placement |
| D-416 | **(PD-2, option A) The authority to record calendar facts outside tests is a separate follow-on capability, planned alongside S-6** (the founding registrar's sign-in).<br>• **It is not part of P2.**<br>• **D-376 stays in force:** no `CalendarAuthority` implementation in `app/` until that capability is discovered, planned, reviewed and authorised.<br>• **Any new Governance published query it needs** (for example, "is this actor the founding registrar?") **needs its own discovery and approval.**<br>• **Consequence, recorded:** until it exists, no calendar fact can be recorded outside tests, so no organisation has a "today". | Principal, 2026-11-27: PD-2 option A |
| D-417 | **(PD-3, option A; D-336) When an organisation's existence date is not recorded, Governance fails closed:**<br>• **the existence start is "not recorded", and whatever depends on it answers undetermined (Unknown or waits), never as if the organisation existed;**<br>• in particular, the interim `UnitsAsAt` refuses days before a recorded existence start, and **waits when no existence start is recorded** (P3b);<br>• **consequence, recorded:** acts that need units wait until the existence date is recorded. Recording it is therefore an early step of the founding journey (with D-416). | Principal, 2026-11-27: PD-3 option A |
| D-418 | **(PD-4, option A) An organisation's "now", for its calendar and its "today", is the organisation database's clock:**<br>• the same clock as Governance's knowledge boundary;<br>• **not the application server's clock**;<br>• P2's `OrganisationClock` adapter reads it. | Principal, 2026-11-27: PD-4 option A |

### 11.218 Decision D-419 (correction of D-417's outcome: reconciled with D-371)

**Source:** a conflict found by Session A on 2026-11-27 while writing Rev 2 of the PL-13 P2/P3 candidate plan (review finding F-2):
- **D-371** says that with no established existence, Governance acts that need it are **refused** (fail-closed);
- **D-417**, recorded the same day from PD-3, said they **wait**.

The PD-3 option text in the discovery report did not cite D-371. **That omission was Session A's.**

| # | Decision | Provenance |
|---|---|---|
| D-419 | **(Corrects D-417's outcome wording; D-371 stands as written.) In a Governance act that needs the organisation's units:**<br>• **existence not recorded** (the calendar answers that no established existence exists) → **a named refusal** (`GovernanceOutcome::refused` with its own `ApplicationRefusal` case), never "waiting";<br>• **a day before the recorded existence start** → a named refusal (D-336, D-371);<br>• **"waiting"** (`GovernanceOutcome::waiting`) only when the answer cannot be determined, for example when the calendar store is unavailable;<br>• **in every case nothing is recorded, and Governance never acts as if the organisation existed.** D-417's substance (fail closed) is unchanged; only its "waits" wording is replaced.<br>**Not decided here:** the refusal case names, which are a plan matter (Rev 2). **This decision accepts no plan and authorises no implementation.** | Principal, 2026-11-27: "A: named refusal (Recommended)" |

### 11.219 Decisions D-420 … D-421 (PL-13 P2/P3: the two-phase `UnitsAsAt` contract; plan Rev 2.3 accepted)

**Source:**
- the plan `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md`, Rev 2.3 (`2a58d6c9c`; draft decision §16);
- three independent reviews:
  - `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-candidate-plan-independent-review.md` (REVISE);
  - `…-rev-2-1-second-independent-review.md` (ACCEPT WITH CHANGES);
  - `…-rev-2-2-focused-independent-review.md` (ACCEPT WITH CHANGES, no blocker; R2-5 asks for this record);
- the Principal's GO of 2026-11-27 ("GO — PL-13 P2/P3 Rev 2.3 + D-420"), with the proposed D-420 wording.

**Session A's traceability correction to that wording:**
- the S4 retirement rule ("same contract test") is in **D-276**;
- **D-280** is the derived root-unit identity, with one contract test for both adapters.

**Story:** PBDIGIT-416.

| # | Decision | Provenance |
|---|---|---|
| D-420 | **Two-phase `UnitsAsAt` preparation and decision-time contract.** Scope: Governance's `UnitsAsAt` port, its interim adapter, and Organisation S4's future adapter.<br>**(1) Preparation phase:** `UnitsAsAt::prepare(TenantId $organisation): UnitsView`<br>• obtains the authoritative Organisation facts the answer needs, including the established-existence start (D-371), and performs all necessary cross-context I/O **before** the Governance decision lock is entered;<br>• returns a prepared `UnitsView` **bound to that organisation**.<br>**(2) Decision phase:** `UnitsView::asAt(Day): UnitsAnswer`<br>• answers **deterministically from the prepared in-memory state, without cross-context I/O**;<br>• `UnitsAnswer` is `active(ActiveUnits)` / `beforeExistence` / `existenceNotEstablished` / `undetermined`.<br>**Constraints:**<br>• Organisation facts stay owned and sourced by Organisation;<br>• Governance consumes them only through Organisation's published contract and Governance-owned types;<br>• **callers cannot supply or fabricate Organisation-owned facts**: `UnitsView` is implemented only in Infrastructure, and `ExistenceStart::recorded` is constructed only by Governance's calendar adapter (private constructor; token-based architecture test; plan I-14);<br>• no cross-context I/O inside the decision lock (D-339);<br>• the interim adapter keeps the fail-closed existence semantics of D-336, D-356, D-371 and D-419;<br>• the contract tests enforce the two-phase contract (D-336 (3)).<br>**Replaces** the single-call `asAt(TenantId, Day): ActiveUnits` shape authorised in **D-297 (3)**.<br>**Binds S4's adapter** through D-276's retirement rule ("same contract test") and D-280's single contract test, unless a separately accepted decision changes it.<br>**Not decided:** how S4 keeps its prepared view fresh between `prepare` and the lock (plan R-12; for S4's own plan).<br>**This decision does NOT:**<br>• authorise any implementation (P3a, P2, P3b);<br>• authorise a migration, a production change or deployment;<br>• authorise `CalendarAuthority` (D-376, D-416) or PBDIGIT-414;<br>• change D-411's sequence;<br>• waive any gate. | Principal, 2026-11-27: "GO — PL-13 P2/P3 Rev 2.3 + D-420" (proposed wording; traceability corrected as noted) |
| D-421 | **The PL-13 P2/P3 implementation plan, Rev 2.3, is ACCEPTED** (gate GB-3 of the master plan D-411; story PBDIGIT-416).<br>**The acceptance check passed:**<br>• R2-1 … R2-10 resolved in the plan (§17);<br>• consistent with D-420;<br>• D-411's master plan unchanged (last changed `e6974b628`);<br>• no accepted decision changed;<br>• within PBDIGIT-416 and GB-3;<br>• the migration manifest out of scope (unchanged since `63ec3184e`; PBDIGIT-414 separate);<br>• order P3a → P2 → P3b kept;<br>• **each slice keeps its own GO.**<br>**Implementation is NOT AUTHORISED: P3a, P2 and P3b each need a separate go.** | Principal, 2026-11-27: the same GO ("formally accept Rev 2.3 if and only if all acceptance conditions … are satisfied") |

### 11.220 Decision D-422 (PL-13 P3a accepted for development and test)

**Source:**
- branch `governance/pl13-p3a-governance-days` (worktree `../nrna1-pl13-p3a`), base `4c1044dd7`, with three commits:
  - implementation `5cf82b87e`;
  - independent implementation review `767143294` (`docs/publicdigit/architecture/reviews/2026-11-27-pl13-p3a-independent-implementation-review.md`, ACCEPT WITH CHANGES, no blocker or major);
  - review follow-up `62cf6214e` (P3a-1 … P3a-7 fixed under the Principal's go "fix P3a-1 to P3a-7 in the worktree");
- evidence `docs/publicdigit/governance/evidence/2026-11-27-pl13-p3a/` (files 00a … 16, `SHA256SUMS`);
- guide `developer_guide/governance/24_pl13_p3a_governance_days.md`;
- story PBDIGIT-416;
- the accepted plan Rev 2.3 (D-421).

| # | Decision | Provenance |
|---|---|---|
| D-422 | **PL-13 P3a — `GovernanceDays`, the one pure conversion between a calendar date and a Governance Day (D-412, D-415) — is ACCEPTED for development and test**, as of commit `62cf6214e`.<br>**The basis:**<br>• the reviewer's exhaustive check: all 3 652 059 days of 0001-01-01 … 9999-12-31 against PHP's calendar, 0 mismatches;<br>• test-first evidence: RED, then GREEN; the planted +1 offset detected (13 of 27 tests) and restored by hash;<br>• Governance new-model unit 621 OK;<br>• the I-2 guard: 10 tests, including a planted stale exemption;<br>• production code unchanged since `5cf82b87e`;<br>• tested-code hashes `f0a640d4…021932` (`5cf82b87e`) and `81a2b063…3176f7b` (`62cf6214e`).<br>**Recorded limits:**<br>• the follow-up `62cf6214e` was verified by Session A, **not independently re-reviewed**; the Principal accepted without a further review;<br>• the worktree's Architecture run errors on its 72 database-backed tests (no `.env`, by rule), so **the authoritative main-tree run (only the 4 known PBDIGIT-358 failures allowed) belongs to the merge**;<br>• plan I-2's exemption for `DateOrdinal` is unused, because that file contains nothing the guard forbids (review P3a-2).<br>**NOT authorised:**<br>• the merge, which needs a separate go and a base check, because the main branch has moved since `4c1044dd7`;<br>• P2 and P3b;<br>• migrations, provider wiring, deployment;<br>• any change to D-411. | Principal, 2026-11-27: "I accept P3a for development and test; record D-422." (A pasted advisory note proposed using D-422 for the corrective work instead; that work was already done and committed, so the Principal's own wording was recorded) |

### 11.221 Decision D-423 (the minimum target: Membership → Newsletter → root-level knowledge-sharing Forum)

**Source:**
- the read-only audit `docs/publicdigit/architecture/reviews/2026-11-27-minimum-target-dependency-audit.md` (§1, §10 step 0, §11 gate 1);
- the Principal's words on 2026-11-27: "we finish the necessary calander work for implementing minimum capability we defined : membership->newsletter->knoweledge sharing forum at root level", then "yes record D-423";
- the Principal DDD Architect's GO of 2026-11-27 ("Recording D-423 …").

| # | Decision | Provenance |
|---|---|---|
| D-423 | **The minimum target of PublicDigit's first working capability is: Membership → Newsletter → a root-level knowledge-sharing Forum.**<br>**(1) Scope amendment.** This **amends D-411's exclusion** of "the Membership Forum" (master plan rev 4 §8) **for the root-level knowledge-sharing Forum only**, and **amends D-351's order**, which placed the Membership Forum last (step 6). The root-level Forum now belongs to the minimum target, after Newsletter Release 1. D-351's other steps are unchanged.<br>**(2) The Forum is kept small.** It is a root-level knowledge-sharing capability. **Not included unless an accepted rule requires it:** unit forums, notifications, challenges, moderation infrastructure, wider deliberation. The accepted Forum rules apply unchanged (D-150 … D-153, D-158, D-161, D-168, D-357, D-360).<br>**(3) Sequencing — recommended, not decided here.** Read-only first: D-150 allows a forum without a moderator to be read-only. Posting comes later, with moderator coverage (S3-1d-3, deferred by D-360). The Principal decides this when the Forum slice is planned.<br>**(4) Every dependency must be justified against this target** (audit §6, §10). Calendar work: P2 and P3b-1 (Governance's "today") are needed; P3b-2 (the existence boundary in `UnitsAsAt`, D-420) is not (see D-425).<br>**This decision authorises no implementation.** The Forum still needs its own Deliberation-context plan and go. DB-4 remains open. | Principal, 2026-11-27 (words above) |

### 11.222 Decision D-424 (PL-13 P2 accepted for development and test)

**Source:**
- the branch `organisation/pl13-p2-calendar-store` (worktree `../nrna1-pl13-p2`), base `b64cace64`, tip `28fd4624e`:
  - implementation `6ac6b07a7`;
  - independent review `42ac0bd19` (`docs/publicdigit/architecture/reviews/2026-11-27-pl13-p2-independent-implementation-review.md`, ACCEPT WITH CHANGES; P2-1 major);
  - review follow-up `f9fbe620f` (P2-1 … P2-10);
  - evidence `28fd4624e`;
- the evidence `docs/publicdigit/organisation/evidence/2026-11-27-pl13-p2/` (00a … 24, `SHA256SUMS`);
- guide `developer_guide/organisation/03_pl13_p2_organisation_calendar_store.md`;
- the plan Rev 2.3 (D-421); D-423 (the dependency audit §6: P2 is needed for the minimum target).

| # | Decision | Provenance |
|---|---|---|
| D-424 | **PL-13 P2 — the organisation calendar store is ACCEPTED for development and test**, as of `28fd4624e`. It comprises:<br>• the append-only tables in each organisation's own database (migration `…_500100`, with TRUNCATE refused);<br>• the routed PostgreSQL repositories;<br>• PHP's IANA zone rules with `ZoneRulesUnusable`;<br>• the organisation database's clock (D-418);<br>• the published `today()`;<br>• `OrganisationServiceProvider`, with `CalendarAuthority` NOT bound.<br>**Verified before acceptance (Session A, 2026-11-27):**<br>• lineage `b64cace64` → `28fd4624e`, four commits;<br>• evidence `SHA256SUMS` all OK;<br>• tested-code hash `ef409a15…c7577a7` reproduced for `f9fbe620f`;<br>• `manifest.json` untouched;<br>• Organisation unit 88 OK;<br>• the P2 PostgreSQL set 40 OK in the isolated harness on the committed tip.<br>**Recorded limits:**<br>• **the review follow-up `f9fbe620f` was verified by Session A, NOT independently re-reviewed**;<br>• the migration is not in the approval manifest (PBDIGIT-414), so no protected-database run;<br>• the authoritative main-tree Architecture run belongs to the merge;<br>• no organisation can hold calendar facts outside tests until D-416 (and DB-4).<br>**NOT authorised by this decision:** the merge's conflict resolution (raised separately), P3b-2, D-416, deployment. | Principal DDD Architect's GO, 2026-11-27 ("Proceeding with PL-13 P2 acceptance and merge, subject to verification …"), the Principal's "continue with steps 2 and 3" |

### 11.223 Decision D-425 (PL-13 P3b split: P3b-1 "today" authorised, P3b-2 the `UnitsAsAt` existence boundary deferred)

**Source:**
- the minimum target dependency audit (§6, §11 gate 4);
- D-423;
- the Principal DDD Architect's GO of 2026-11-27 ("Amending the P3b plan to separate P3b-1 (OrganisationDays.today) from P3b-2 (UnitsAsAt existence boundary), and proceeding with P3b-1 only"), with the Principal's "continue with steps 2 and 3".

| # | Decision | Provenance |
|---|---|---|
| D-425 | **The accepted PL-13 plan (D-421, Rev 2.3) is amended: P3b is split.**<br>**(1) P3b-1 — Governance's authoritative "today"** is AUTHORISED for development and test:<br>• a Governance Application port `OrganisationDays::today(TenantId): DayAnswer` (a `Day`, or undetermined);<br>• its Infrastructure adapter over Organisation's published `OrganisationCalendarQuery::today()` (P2, D-418), converting only through `GovernanceDays` (P3a, D-412, D-356);<br>• the provider binding;<br>• the published-language baseline entries.<br>No UTC or server-local date; no caller-supplied date for "today". The existing Governance checks already take a `Day` and are **not changed** (D-357, D-362, D-368); their future callers (newsletter send, forum post) obtain the day from `OrganisationDays::today`. No Governance decision handler may depend on `OrganisationDays` (no other-context I/O inside a decision lock, D-339).<br>**(2) P3b-2 — the two-phase `UnitsAsAt` existence boundary (D-420), together with `OrganisationDays::existenceStart` and the refusals of D-417 / D-419,** is DEFERRED. It is not part of the minimum target (D-423; audit §6): it protects Governance unit acts, not sending or posting. Building it before D-416 would make those acts refuse everywhere (plan R-6).<br>**The deferral is recorded, not a waiver:** D-336's restriction stays unenforced by the interim adapter exactly as D-336 (2) documents ("until"). D-356's coupling and D-420's contract stand, and apply when P3b-2 is authorised.<br>**(3) Not authorised:** P3b-2, D-416 (`CalendarAuthority`), DB-4 / I-6 / S-6, Membership, Newsletter, Forum implementation, deployment. | Principal DDD Architect's GO, 2026-11-27; the Principal's "continue with steps 2 and 3" |

### 11.224 Decision D-426 (P3b-1 deferred too: the calendar code for the minimum target is complete)

**Source:** Session A stopped before implementing P3b-1 (EP rule: implementation would invalidate the approved plan) and raised the finding below. The Principal answered on 2026-11-27: "Defer P3b-1 too (Recommended)".

**The finding:**
- the authorised P3b-1 was a **Governance-internal** Application port, `OrganisationDays::today`;
- the minimum journey's callers that need a day — the newsletter send (Communication) and forum posting (Deliberation) — are **other contexts**, which may not import a Governance Application port (A-3);
- they pass the day to Governance's checks themselves (`FunctionalOfficeAuthorityCheck::check(…, Day)`, `ParticipationRuleAsAt::forOrganisation(…, Day)`);
- they can obtain it from merged **published** contracts: Organisation's `OrganisationCalendarQuery::today()` (P2, D-424) and Governance's `GovernanceDays::dayOf()` (P3a, D-422), which D-415 placed in Governance's published language for exactly this.

| # | Decision | Provenance |
|---|---|---|
| D-426 | **Amends D-425 (1): P3b-1 is DEFERRED together with P3b-2.** It has no consumer in the minimum target (D-423), and building it would add a port nothing uses.<br>**(1)** A consumer that needs "today" as a Governance `Day` (Communication for the newsletter send, D-367; Deliberation for forum posting) takes it as `GovernanceDays::dayOf(…)` applied to `OrganisationCalendarQuery::today()`. It does so **within its own slice, test-first**, with these rules:<br>• an answer that is not a date (`Unavailable`, `NotEstablished`, `BeforeCalendar`) is treated as **undetermined**: the act waits or is refused, never defaulted;<br>• **no UTC or server date** (D-239, D-418);<br>• **no other conversion** (D-356; the guard of I-2).<br>**(2)** With P1 (D-394), P3a (D-422) and P2 (D-424) merged, **the calendar CODE the minimum target needs is complete.** What still prevents any real organisation from having a "today" is the calendar-recording authority (D-416), planned with S-6 and therefore behind **DB-4**.<br>**(3)** P3b (P3b-1 and P3b-2: `OrganisationDays`, the two-phase `UnitsAsAt` of D-420, `existenceStart`, and the D-417 / D-419 refusals) moves to its own backlog item, **PBDIGIT-418**, and needs its own go. D-336's restriction stays unenforced by the interim adapter, as D-336 (2) documents. D-420's contract stands for when P3b is authorised.<br>**(4) Not authorised:** P3b, D-416, DB-4 / I-6 / S-6, any Membership, Newsletter or Forum implementation. | Principal, 2026-11-27: "Defer P3b-1 too (Recommended)" |

### 11.225 Decision D-427 (DB-4 resolved by option A′: a synthetic pilot organisation; the I-6 go for development and test)

**Source:** the DB-4 decision-readiness review (`docs/publicdigit/architecture/reviews/2026-11-27-db-4-decision-readiness-review.md`) recommended "decide A or A′, together with the I-6 go for development and test only". The Principal answered on 2026-11-27: "A′ synthetic org (Recommended)". That option read: "A made-up dev/test organisation with test addresses and no real people, plus the I-6 go for dev/test only."

| # | Decision | Provenance |
|---|---|---|
| D-427 | **DB-4 (the master plan's "C-1", meaning the pilot-organisation decision of D-411 §5 and §10, NOT the cutover gates C-1 … C-10 of D-160 / D-219) is RESOLVED by option A′.**<br>**(1) The pilot organisation** named for D-385 and D-200 (4) is a **synthetic development and test organisation**:<br>• **Working name:** "PublicDigit Synthetic Pilot". The label may be changed in the S-6 plan without changing this decision.<br>• **No real people:** every person, registrar and address is fabricated.<br>• **Addresses** use only the reserved `.test` top-level domain (RFC 6761), which cannot deliver to a real mailbox.<br>**(2) The D-200 (4) registrar-address risk is ACCEPTED for this synthetic organisation only.** It covers development and test only. Because no real address exists, the accepted risk is practically nil.<br>**(3) The I-6 go is GIVEN for development and test only.** This adds to D-244 (4) without rewriting it: bootstrap claims may be implemented and issued for the synthetic organisation in development and test. **Production bootstrap claims stay prohibited.**<br>**(4) Unchanged:** the D-385 invariants:<br>• one bootstrap per organisation for its lifetime (INV-CLM-2);<br>• binding to the registrar's organisation person reference;<br>• a bootstrap claim confers no constitutional authority (D-148, D-196);<br>• no Platform staff or contact is an authority source.<br>**(5) Implementation is governed by the normal process.** I-6 together with Platform founding step 6 and the calendar-recording authority (D-416) is S-6. It is planned as **one EP-01 plan** and needs **the Principal's approval of that plan before any code**. This decision authorises the plan, not the code.<br>**(6) Still required before production:**<br>• a **real** pilot organisation, named, with its own D-200 (4) risk acceptance (or the general B-T1 / B-T2 rule after Platform D-7);<br>• PI-17b;<br>• D-200 (5).<br>A′ does not satisfy those. | Principal, 2026-11-27: "A′ synthetic org (Recommended)" |

### 11.226 Decision D-428 (safeguards for the synthetic pilot organisation; adds to D-427 without rewriting it)

**Source:** the Principal DDD Architect's review of DB-4 and I-6 (2026-11-27) recommended A′ with nine safeguards. The Principal accepted that review's recommendations on 2026-11-27 ("I accept the recommendations written in the document"). D-427 had already been recorded, so the safeguards it does not state explicitly are recorded here.

| # | Decision | Provenance |
|---|---|---|
| D-428 | **Adds to D-427; D-427's text stands.** The synthetic pilot organisation and the I-6 go for development and test are bound by these safeguards:<br>**(1) Labelling.** The organisation is visibly labelled as a fictitious development/test organisation in its recorded name and in the seed or fixture that creates it.<br>**(2) Synthetic identities.** Every person is fabricated, including the registrar. No real person is represented as an authorised registrar, office-holder or member.<br>**(3) Synthetic data only.** No real political organisation, no real member data, no real residential or postal address, and no sensitive real-world membership data (Art. 9 GDPR: political opinion).<br>**(4) No production derivation.** No production authority, production credential, production access or real-world organisational legitimacy derives from D-427 or this decision.<br>**(5) Calendar recording.** The calendar-recording authority (D-416) is exercised for this organisation only in authorised development and test environments.<br>**(6) Migrations and deployment.** Protected or production database migrations, and deployments, stay separately gated. Development and test runs use the isolated harness.<br>**(7) A real pilot** needs its own Principal decision. That decision covers the organisation's name and its own D-200 (4) acceptance, or the B-T1 / B-T2 rule after Platform D-7.<br>**(8) Delivery of the one-time code.** `.test` addresses are undeliverable by design (D-427 (1)). The S-6 plan must therefore state how the registrar's one-time code reaches the tester in development and test without a real mailbox. **That path must be impossible to enable in production.**<br>**(9) Scope.** D-427 and D-428 authorise the **S-6 EP-01 plan** (story PBDIGIT-419), **not its code**. Implementation needs the Principal's approval of that plan. | Principal, 2026-11-27: acceptance of the Principal DDD Architect's DB-4 / I-6 review; safeguard (8) added by Session A as a disagreement-first note |

### 11.227 Decision D-429 (the S-6 plan Rev 1 is approved; S-6a and S-6d are authorised; GB-1 planning is authorised)

| # | Decision | Provenance |
|---|---|---|
| D-429 | **(1) The S-6 plan Rev 1** (`docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md`, commit `ee0e8efa2`) **is APPROVED**, including its recommended design decisions:<br>• **DD-5:** two independent production locks, `BootstrapClaimsPermitted` in Identity and a Platform-owned `RegistrarCodeDelivery` whose default binding refuses; the development adapter accepts `.test` addresses only and writes to a dedicated file;<br>• **DD-6:** the entry points;<br>• **DD-7:** `registrarAccount` stays as the platform contact.<br>**(2) Authorised for development and test, test-first, each in its own worktree:**<br>• **S-6a:** I-6 in Identity;<br>• **S-6d:** the redemption entry point.<br>Each needs an independent review and the Principal's acceptance before its merge.<br>**(3) GB-1:** discovery and an EP-01 plan are authorised (the `FiledDocuments` adapter and a dev/test binding). **Its code is not.**<br>**(4) Not authorised:** S-6c, S-6e and Q-1. They return in plan Rev 2. | Principal, 2026-11-27: "Approve, S-6a + S-6d (Recommended)"; GB-1: "Yes, plan GB-1 next (Recommended)" |

### 11.228 Decisions D-430 (S-6a accepted for development and test) and D-431 (GB-1 plan Rev 1 approved)

**Source:** the Principal DDD Architect's review of 2026-11-27 (Decision A: "ACCEPT S-6a for development and test, subject to the normal merge and main-tree verification"; Decisions B–E on GB-1) and the Principal decision "GB-1 Rev 1 — APPROVED". The Principal accepted both: "I accept the recommendations written in the document". **Session A supplies evidence only (EP-02, R-34).** Its acceptance audit is listed as evidence, not as the acceptance.

| # | Decision | Provenance |
|---|---|---|
| D-430 | **S-6a (I-6, the founding registrar's bootstrap claim; story PBDIGIT-419) is ACCEPTED for development and test**, as of branch `identity/s6a-i6-bootstrap-claim` at `8bda23ab8` (slice `2417ce763` + review follow-up).<br>**(1) Evidence:**<br>• the independent review (ACCEPT WITH CHANGES; `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit419-s6a-independent-implementation-review.md`) and its follow-up;<br>• evidence `docs/publicdigit/identity/evidence/2026-11-27-pbdigit419-s6a/` (01–22, `SHA256SUMS`);<br>• Session A's pre-merge audit (2026-11-27): the only caller of the bootstrap store is `IssueBootstrapClaim`; the lock and the store are bound once; the setting defaults to off; the allow-list is `local` / `testing`; the window is pinned to 14 days; audit rows carry reasons only; there are no framework imports in Domain or Application; the checksums verify.<br>**(2) Disclosed limitations, which stay disclosed:**<br>• the partial planted fault F3 (slot insert kept, lock removed) is NOT caught: the insert serialises the tested interleaving;<br>• the Architecture suite against a database is verified only after the merge (S6a-7);<br>• "O is in `provisioning`" and "synthetic organisation only" are **not enforced by Identity**: they are an S-6c acceptance criterion (S6a-6).<br>**(3) Conditions:** the merge (`--no-ff`) and main-tree verification follow. Production stays prohibited (D-244 (4), D-428); the migration stays dev/test only.<br>**(4) Not authorised by this acceptance:** S-6c, S-6e, production, or any bootstrap claim for a real organisation. | Principal, 2026-11-27: acceptance of the Principal DDD Architect's Decision A |
| D-431 | **The GB-1 plan Rev 1** (`docs/plans/20261127-1900-gb1-governance-filed-documents-plan.md`; story PBDIGIT-420) **is APPROVED**, and **GB-1 implementation is AUTHORISED** for development and test, test-first, with synthetic pilot data only:<br>**(G-1)** founding documents are stored append-only in the **organisation's own database**: bytes (`bytea`, synthetic documents up to 5 MB), reference, media type, fingerprint, byte length and filing time;<br>**(G-2)** the fingerprint is D-398 TD-1 (`sha256:` + 64 lowercase hex), **computed by the store from the stored bytes**; an expected fingerprint is checked, never trusted;<br>**(G-3)** a Governance application filing command, `FileFoundingDocument`, and a write port separate from the read port `FiledDocuments`, **plus the binding of `RecordingAuthorityPort` to `FoundingRegistrarRecordingAuthority`**;<br>**(G-4)** the development/test binding reuses the existing D-288 production lock. **Its sufficiency must be verified and recorded as an acceptance criterion of GB-1.** No new security subsystem unless the existing mechanism proves inadequate.<br>**Excluded:**<br>• S-6c integration and any production founding workflow;<br>• the upload pipeline or UI (PI-16);<br>• S-2 resolution documents;<br>• a generic document platform or central document storage;<br>• unrelated context expansion.<br>GB-1's acceptance is a separate review and decision. | Principal, 2026-11-27: "Principal DDD Decision — GB-1 Rev 1: APPROVED", accepted by the Principal |

### 11.229 Decision D-432 (GB-1 accepted for development and test)

| # | Decision | Provenance |
|---|---|---|
| D-432 | **GB-1 (the filed founding documents and the recording-authority binding; story PBDIGIT-420) is ACCEPTED for development and test**, as of branch `governance/gb1-filed-documents` at `26c0f717a` (the slice `333d6ac15` plus the review follow-up).<br>**(1) Evidence:**<br>• the independent review (ACCEPT WITH CHANGES; `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit420-gb1-independent-implementation-review.md`), all ten findings followed up;<br>• evidence `docs/publicdigit/governance/evidence/2026-11-27-pbdigit420-gb1/` (01–25, `SHA256SUMS`, tested-code hashes);<br>• planted faults F1 … F8 caught.<br>**(2) Disclosed limitations, which stay disclosed:**<br>• whether PostgreSQL's `\S` and PCRE treat Unicode spaces such as NBSP the same way is not verified;<br>• organisation databases prepared before migration `400500` lack the table (re-prepare in development);<br>• nothing files documents until S-6c;<br>• the Architecture suite against a database is verified after the merge;<br>• the 13 legacy unit errors and 17 legacy committee PostgreSQL failures are pre-existing (baselines in evidence `11b` and `15`; PBDIGIT-421).<br>**(3) Conditions:** the merge (`--no-ff`) and main-tree verification follow. Production stays locked by D-288; signing migration `400500` belongs to PBDIGIT-414 and to the Human Arb Chief alone.<br>**(4) Not authorised by this acceptance:** S-6c, S-6e, any upload path, production. | Principal, 2026-11-27: "Accept, merge, verify (Recommended)" |

### 11.230 Decision D-433 (the S-6 plan Rev 2 is approved: founding step 6 and the calendar authority; S-6c-1 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-433 | **The S-6 plan Rev 2** (`docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md` §14, commit `347493ec1`) **is APPROVED with these decisions:**<br>**(Q-4)** Founding step 6 runs in the **dedicated provisioning process**, which binds its own `OrganisationContext` and so is a routed operation for **exactly its one organisation**. Routing for every other process still starts only at `operational`. Platform calls Governance and Identity through a Platform-owned port, `FoundingRecords`, whose adapter sits in Platform Infrastructure (the existing consumer-owned-port pattern, baselined).<br>**(Q-5)** The founding registrar's local entry E is the fixed, opaque `founding:registrar`, and `IssueReference(O, E)` is idempotent. No name is stored in this slice. The `.test` address is used only to deliver the code and is never stored (D-166, B2). **S-3 must adopt this entry** rather than create a second one.<br>**(Q-6)** The founding registrar's Governance `PersonRef` **is** Identity's R (its 32-hex value) for this path (cf. D-113).<br>**(Q-7)** The initial contacts' local entries and `PersonRef`s are **deferred**. `markOperational`'s contact-account check is unchanged.<br>**(Q-8)** "Synthetic pilot only" is enforced by three independent gates in step 6:<br>• the environment is `local` or `testing`;<br>• the organisation id is in the configuration allow-list `platform.synthetic_pilots` (empty by default);<br>• the organisation is in `provisioning`.<br>Identity's bootstrap lock (S-6a) is the fourth.<br>**(Q-1)** Option **A**: a new Governance **published** query, `FoundingRegistrarQuery` ("is this `PersonRef` the organisation's recorded founding registrar on this day, with its documents filed?"), listed in `published-language.json`, and an Organisation Infrastructure adapter implementing `CalendarAuthority`. Organisation's Domain and Application import nothing new (D-376). The `ActorId` carries R, produced at the HTTP edge. The bootstrap binding is never cited as authority (D-391 (5)). This is the discovery and approval D-416 requires.<br>**Authorised now:** **S-6c-1** (founding step 6 in Platform: the step log, `FoundingRecords`, `RegistrarCodeDelivery` with a refusing default and the DD-5 (2) development adapter, and the Q-8 gates), development and test only, test-first, in its own worktree.<br>**Not yet authorised:** S-6c-2, S-6e-1 and S-6e-2, each needing its own go; production. | Principal, 2026-11-27: "Approve all, start S-6c-1 (Recommended)" |

### 11.231 Decision D-434 (S-6c-1, founding step 6, accepted for development and test)

| # | Decision | Provenance |
|---|---|---|
| D-434 | **S-6c-1 (founding step 6 in Platform: the founding records; story PBDIGIT-419) is ACCEPTED for development and test**, as of branch `platform/s6c1-founding-step-6` at `b304d778d` (the slice `64dcb8e03`, evidence `9b64e6a57`, closeout `1f4961686`, and the review fixes).<br>**(1) Evidence:**<br>• the independent review (ACCEPT WITH CHANGES; `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit419-s6c1-independent-implementation-review.md`); findings S6c1-1 … S6c1-12 fixed, S6c1-10 partly; S6c1-13 moved to PBDIGIT-422;<br>• evidence `docs/publicdigit/platform/evidence/2026-11-27-pbdigit419-s6c1/` (01–35, `SHA256SUMS`, tested-code hashes `bfe48b8c…` and `cbd946f8…`, each equal to the committed code);<br>• planted faults F1 … F7 and P1 … P3 caught.<br>**(2) The three differences from the approved S-6c-1 row (plan §14.6a, review S6c1-5) are ACCEPTED as the design:**<br>• a separate application service `RecordFoundingRecords`, not a method of `FoundOrganisation`;<br>• six consumer-owned ports in place of the one `FoundingRecords` port named in D-433 Q-4, answered by two adapters (`GovernanceFoundingRecords`, `IdentityFoundingRegistrar`);<br>• `FoundingSubmission` in Application, not Domain.<br>**(3) Disclosed limitations, which stay disclosed:**<br>• the founding lock is session-level (a transaction-pooling proxy would defeat it); two real children racing is not staged;<br>• no structured refusal line (S6c1-10, second half); a changed office or date is refused with the opaque `idempotency_key_reused`;<br>• the child's context release is ensured by `finally`, not observed;<br>• production refusal is proven by the unit and architecture locks, not by a production run.<br>**(4) Conditions:** the merge (`--no-ff`) and main-tree verification follow. Production stays locked (D-288, D-428; four independent locks).<br>**(5) Not authorised by this acceptance:** production provisioning, deployment, S-6c-2, S-6e-1, S-6e-2, the PBDIGIT-422 reissue, a real code delivery, unrelated feature work. S-6d stays authorised by D-429 but is not started by this decision. The next milestone after main-tree verification is a **separate decision gate for S-6c-2**. | Principal, 2026-11-27: "Accept, merge, verify (Recommended)"; the Principal DDD Architect's directive "GO — D-434": orchestration stays in Application rather than in an aggregate; the six ports are accepted where each is a distinct boundary; `FoundingSubmission` is process input, not a Domain concept |

### 11.232 Decision D-435 (S-6d, the claim-redemption page, accepted for development and test)

| # | Decision | Provenance |
|---|---|---|
| D-435 | **S-6d (the page `/identity/claims/redeem` where a signed-in, verified person redeems a claim code, over I-3's `RedeemClaim`; story PBDIGIT-419) is ACCEPTED for development and test**, as of branch `identity/s6d-redeem-claim-page` at `36d06d484` (the slice `91463fe1c` and the review fixes; plan §15).<br>**(1) Evidence:**<br>• the independent review (ACCEPT WITH CHANGES; `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit419-s6d-independent-implementation-review.md`), its findings fixed; S6d-14 and S6d-15 moved to PBDIGIT-423;<br>• evidence `docs/publicdigit/identity/evidence/2026-11-27-pbdigit419-s6d/` (01–15, `SHA256SUMS`, tested-code hashes `57db6d53…` and `76d3f320…`, each equal to the committed code);<br>• planted faults Q1 … Q3 and R1 … R4 caught.<br>**(2) Accepted as the design:**<br>• **one neutral message for every refusal** (PI-8), instead of §8's "wrong / expired / used" wording (plan §15.3); conditions of the person's own account are handled by `auth` and `verified`;<br>• the three §15.4 deviations recorded in plan §15.9: no form validation (a typed string is cut to 128 characters and handed to `RedeemClaim`); no global `dontFlash` entry for `code`; `onFinish` only on the page.<br>**(3) Disclosed limitations, which stay disclosed:**<br>• the closed page does nothing for any method, but is not fully hidden (CSRF 419, method 405);<br>• end-to-end evidence from founding step 6 to this page comes with S-6c-2;<br>• the German wording needs a native speaker's confirmation before any production use;<br>• response timing and the throttle's client key behind a proxy are open production-readiness points (PBDIGIT-423).<br>**(4) Conditions:** the merge (`--no-ff`) and main-tree verification follow. The page stays closed outside `local`/`testing` and unless `IDENTITY_REDEMPTION_ENTRY_ENABLED` is on; I-3's production conditions C-1 … C-3 (D-327) stay open.<br>**(5) Not authorised by this acceptance:** production, S-6c-2, S-6e-1, S-6e-2, PBDIGIT-422, PBDIGIT-423. | Principal, 2026-11-27: "Accept, merge, verify (Recommended)" |

### 11.233 Decision D-436 (S-6c-2 split: S-6c-2a, the integrated A-2 evidence, authorised; the founding command deferred)

| # | Decision | Provenance |
|---|---|---|
| D-436 | **The S-6c-2 gate (plan §16, Rev 3) is decided as split (§16.11):**<br>**(1) Authorised now — S-6c-2a, evidence only,** development and test, test-first: one PostgreSQL end-to-end test that runs founding steps 1–6 through `FoundOrganisation` and `RecordFoundingRecords` for a synthetic pilot, then redeems the delivered code through the S-6d route `/identity/claims/redeem`, and asserts that R of O is bound to the synthetic registrar's own Person. **Test code only; no production code change.** Q-14 is satisfied by it.<br>**(2) Deferred — S-6c-2b, the command `platform:found-synthetic-pilot`.** Its design (§16.4) and the recommended answers Q-9 … Q-13 stay on record, not decided, until Membership work needs a live synthetic pilot by hand.<br>**(3) Next after S-6c-2a:** prepare the decision gate for the **minimum Membership capability** (the minimum journey Membership → Newsletter → Forum). Founding infrastructure must not grow into an extended programme.<br>**(4) Not authorised:** S-6c-2b, S-6e, PBDIGIT-422, PBDIGIT-423, production. | Principal, 2026-11-27: "S-6c-2a only, then Membership (Recommended)", after the Principal DDD Architect's review ("prepare S-6c-2 as a tightly bounded gate … then move decisively into the minimum Membership capability"); it replaces the earlier dialog answer "Approve all, start S-6c-2" |

### 11.234 Decision D-437 (S-6c-2a, the integrated A-2 evidence, accepted)

| # | Decision | Provenance |
|---|---|---|
| D-437 | **S-6c-2a (D-436 (1); story PBDIGIT-419) is ACCEPTED for development and test**, as of branch `platform/s6c2a-a2-end-to-end-evidence` at `af87e477c`: the PostgreSQL end-to-end test in which founding steps 1–6 run for the synthetic pilot, the founding registrar redeems the delivered code on the S-6d page, and R of O is bound to their own Person. **With it, the minimum journey's A-2 (the founding registrar's first sign-in) is met for the synthetic pilot**, with integrated evidence.<br>**(1) Evidence:** `docs/publicdigit/platform/evidence/2026-11-27-pbdigit419-s6c2a/` (01–04, `SHA256SUMS`); test code only (no production change); planted fault A1 (a wrong delivered code) caught; A2 disclosed as correctly outside this test (S6c1-2 proven elsewhere); PostgreSQL Platform + Identity 253 OK. No separate independent review: the slice changes no production code (the Principal's choice).<br>**(2) Conditions:** the merge (`--no-ff`) and main-tree verification follow.<br>**(3) Next:** the decision gate for the **minimum Membership capability** (D-436 (3)).<br>**(4) Not authorised:** S-6c-2b, S-6e, production. | Principal, 2026-11-27: "Accept, merge, verify (Recommended)" |

### 11.235 Decision D-438 (the minimum Membership capability gate: S-4 first; P3 met by P3a; S-4 tactical design authorised; records correction)

| # | Decision | Provenance |
|---|---|---|
| D-438 | **The minimum Membership capability gate** (`docs/plans/20261127-2247-minimum-membership-capability-gate-plan.md`, the FWJ-DA findings) **is decided with Q-M1 … Q-M5 = (a):**<br>**(Q-M1)** The first Membership capability on the minimum path is **S-4, `RecordAttestedMembership`**: Membership records the members of an attested register as attested membership facts (D-384, D-389). Admission (MEM-07) stays off the minimum path.<br>**(Q-M2)** D-406's "**PL-13 P3 delivered**" (review R4-8: the conversion of Membership's `at` into a Governance ordinal) **is met by P3a `GovernanceDays`** (D-412, D-422; merged; D-426 (2)).<br>**(Q-M3)** **Authorised: the S-4 tactical design only** — an EP-01 plan with its test list, reclassified paths and its own Engineering briefing; **no code**. It must first answer whether D-205 (1)'s bound (`effectiveAt` ≤ the recording date) can use already-recorded dates or needs the organisation's "today" (S-6e); if S-6e is needed, the plan says so and S-6e comes first.<br>**(Q-M4)** Each later item on the path to A-11 (S-3, S-2b, GB-4, GB-5 / MEM-12, S-5, S-6e, S-7) is challenged against the minimum target **when it is planned**; each answer is its own decision.<br>**(Q-M5)** Backlog item **PBDIGIT-424** corrects the twelve contradictory records the audit found (documentation only).<br>**Not authorised:** S-4 implementation; S-3, S-2b, GB-4, GB-5, MEM-12, S-5, S-6e, S-7; production. | Principal, 2026-11-27: "Approve all (Recommended)" |

### 11.236 Decision D-439 (S-4 tactical design approved with T-1 … T-6; S-4 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-439 | **The S-4 tactical design** (`docs/plans/20261127-2254-s4-record-attested-membership-tactical-design-plan.md`) **is APPROVED with T-1 … T-6 = (a):**<br>**(T-1)** The recording date is **supplied by the caller**, as in every existing Membership act, and S-4 enforces D-205 (1) as `effectiveAt` ≤ the recording date. **S-6e is not a prerequisite of S-4.** Disclosed limit: until the organisation has a "today" (S-6e), nothing proves the supplied recording date is not itself in the future; when S-6e lands, the caller (S-5) adds "recording date ≤ the organisation's today".<br>**(T-2)** The authority evaluation day d = the recording date (converted to a Governance day, +719 162, D-412).<br>**(T-3)** `effectiveAt` ≤ the register's TD-2 reference date (a Membership rule; D-406 (7) binds Governance only).<br>**(T-4)** A holder with a recorded membership → outcome `already-recorded`: no fact, no overwrite (D-388).<br>**(T-5)** Open-ended terms are refused in S-4 until S-2b's determination exists (D-390); a termless row is recorded as "no term recorded".<br>**(T-6)** The attested provenance on each fact (the citation, importer, note) is S-4's import source record (D-389); a per-package record belongs to S-5.<br>**Authorised now:** **S-4** for development and test, test-first, in its own worktree; an independent review and the Principal's acceptance before merge. The Governance adapter answers `RecordAttested` only (not MEM-05). Nothing in production calls S-4 until S-5.<br>**Not authorised:** S-5, S-2b, S-3, GB-4, GB-5 / MEM-12, S-6e, S-7; production. | Principal, 2026-11-27: "Approve all, start S-4 (Recommended)" |

### 11.237 Decision D-440 (S-4 review: T-4 refined into D-388's two outcomes; T-3's reference date stored and disclosed as caller-supplied; all findings to be fixed)

| # | Decision | Provenance |
|---|---|---|
| D-440 | **On the S-4 independent review** (`docs/publicdigit/architecture/reviews/2026-11-27-pbdigit401-s4-independent-implementation-review.md`, ACCEPT WITH CHANGES):<br>**(1) S4-2 — D-439 T-4 is refined to follow D-388:** a holder with a recorded membership gets **`membership_already_recorded`** when the existing attested Admit has **identical facts** (start, term, citation) and **`membership_held_different_facts`** when the facts differ. Nothing is ever overwritten in either case.<br>**(2) S4-3 — D-439 T-3 is refined:** the register's reference date (TD-2) is **stored with the citation on every fact**, so the T-3 check can be audited; it is **disclosed as caller-supplied**, like the recording date (T-1). Checking it against the package is an explicit obligation of S-5 (D-387). No new Governance read in S-4.<br>**(3) All other findings (S4-1, S4-4, S4-5, the minors and nits) are fixed in the S-4 worktree**, test-first; S-4 then returns for acceptance. No merge before that.<br>**Not changed:** T-1, T-2, T-5, T-6. | Principal, 2026-11-28: "Two outcomes (Recommended)"; "Store it, disclose trust (Recommended)"; "Yes, fix all (Recommended)" |

### 11.238 Decision D-441 (S-4, RecordAttestedMembership, accepted for development and test)

| # | Decision | Provenance |
|---|---|---|
| D-441 | **S-4 (Membership `RecordAttestedMembership`: the members of an attested register recorded as attested membership facts, not an admission; PBDIGIT-401 / FWJ S-4) is ACCEPTED for development and test**, as of branch `membership/s4-record-attested-membership` at `db4c0d0c1` (`22ca4b522`, `92a808a15` and the review fixes under D-440).<br>**(1) Evidence:** the independent review (ACCEPT WITH CHANGES; `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit401-s4-independent-implementation-review.md`), all findings fixed or disclosed; evidence `docs/publicdigit/membership/evidence/2026-11-27-pbdigit401-s4/` (01–13, `SHA256SUMS`, tested-code hashes equal to the committed code); planted faults U1, F1–F3, G1–G6 caught.<br>**(2) The accepted design:** D-439 T-1 … T-6 as refined by D-440; `Member::decideAttestedAdmit` (D-388's two outcomes); `CommandOutcome::authorityReason()` (additive, D-405); four Governance types listed as published language (D-408) and Platform's stale `GovernanceDays` baseline entry removed (ceilings 216 / 283); only S-4's handler is given the Governance adapter (`AuthorityCheckPort` unbound, MEM-05 untouched).<br>**(3) Disclosed limits, which stay disclosed:** the recording date and the register's reference date are caller-supplied (a future recording date would also step past D-406 (3)/(4)); containment is the tripwire that nothing in `app/` calls S-4 until S-5, which adds "recording date ≤ the organisation's today" once S-6e exists; transaction and malformed-input exceptions escape the handler (S-5 obligations); D-387 and D-403 are S-5 preconditions.<br>**(4) Conditions:** merge (`--no-ff`) and main-tree verification follow.<br>**(5) Not authorised:** S-5, S-2b, S-3, GB-4, GB-5 / MEM-12, S-6e, S-7, MEM-05; production. The next step on the minimum path is a decision gate, challenged per D-438 (Q-M4). | Principal, 2026-11-28: "Accept, merge, verify (Recommended)" |

### 11.239 Decision D-442 (the next minimum-path steps after S-4: order, MEM-12 and S-2b challenged, GB-4 tactical design authorised)

| # | Decision | Provenance |
|---|---|---|
| D-442 | **The next-step gate** (`docs/plans/20261128-0818-next-minimum-path-step-gate-plan.md`, D-438 Q-M4) **is decided with Q-N1 … Q-N4 = (a):**<br>**(Q-N1) Order:** **GB-4** (Governance by-package conflict read, D-403) → **S-3** (Organisation person record, member number, contacts) → **S-6e** (the organisation's "today", D-416) → **S-5** (a thin Organisation import coordinator: one package, one snapshot) → **MEM-12** standing read → **S-7** (Newsletter R1). Each keeps its own gate, plan, test-first build, review and acceptance.<br>**(Q-N2)** **MEM-12 is no longer a prerequisite of S-5** (amends MP:59): correspondence uses S-4's own outcomes (D-440 (1)). MEM-12's standing projection is planned before S-7.<br>**(Q-N3)** **S-2b is deferred**: the synthetic pilot's attested register states terms; termless rows stay "no term recorded" (D-390) and outside the audience until S-2b.<br>**(Q-N4)** **Authorised now: the GB-4 tactical design only** (an EP-01 plan with its test list, resting on D-397, D-403 and the S-2a-2 contract; no code), including the question D-403 left open (whether C-2 itself must refuse on a conflict).<br>**Not authorised:** GB-4 implementation, S-3, S-6e, S-5, MEM-12, S-7, S-2b; production. | Principal, 2026-11-28: "Approve all (Recommended)" |

### 11.240 Decision D-443 (GB-4 tactical design Rev 2 accepted; GB-4 implementation authorised)

| # | Decision | Provenance |
|---|---|---|
| D-443 | **The GB-4 tactical design Rev 2** (`docs/plans/20261128-0838-gb4-governance-by-package-conflict-read-tactical-design-plan.md`; story PBDIGIT-425) **is ACCEPTED**, and **GB-4's implementation is AUTHORISED** for development and test, test-first, in its own worktree, with an independent review and the Principal's acceptance before merge.<br>**The approved design:** (Q-G1 A) C-2 also refuses on a package fingerprint conflict (`not-authorised` / `conflicting-attestations`); (Q-G2 A) differences in snapshot, snapshot fingerprint, reference date, validation version and identical duplicates are reported, not classified as conflicts; (Q-G3 A) every recorded attestation of the package counts, irrespective of effect day or competence; unreadable relevant evidence fails closed (`basis-not-established`); (Q-G4 A) the D-407 field allow-list and deterministic ordering; (Q-G5 A) a PostgreSQL jsonb scan, no migration or index; (Q-G6 A) no day parameter; **(§8a) knowledge-boundary coherence:** C-2 closes the boundary exactly once per answer and reads both the cited part and the package's attestations within that one closed boundary through an internal reader; C-2 never calls the public read, which closes its own boundary once (D-357, D-366, D-399).<br>**Not authorised:** S-5, S-3, S-6e, MEM-12, S-7, S-2b, PBDIGIT-424, any migration or index, changes to C-1, cross-context persistence access, production, merge, push, deployment. | Principal, 2026-11-28: the Principal DDD Architect's review of Rev 2 adopted ("I accept the recommendations written in the document"; "GB-4 implementation is now authorised") |

### 11.241 Decision D-444 (GB-4, the by-package read of register attestations and C-2's conflict refusal, accepted for development and test)

| # | Decision | Provenance |
|---|---|---|
| D-444 | **GB-4 (Governance `RegisterPackageAttestations::list` and C-2's `conflicting-attestations` refusal; PBDIGIT-425 / FWJ-GB4) is ACCEPTED for development and test**, as of branch `governance/gb4-by-package-conflict-read` at `7dfaf29f1` (`c90651dfe` and the review follow-up).<br>**(1) Evidence:** the independent review (ACCEPT WITH CHANGES; `docs/publicdigit/architecture/reviews/2026-11-28-pbdigit425-gb4-independent-implementation-review.md`); findings GB4-1 … GB4-11 fixed test-first or disclosed; evidence `docs/publicdigit/governance/evidence/2026-11-28-pbdigit425-gb4/` (01–12, `SHA256SUMS`, tested-code hash `aecd7db1…` equal to the committed code); planted faults P1, P3–P6 and F1–F6 caught (F2, F3 on PostgreSQL).<br>**(2) The accepted design:** D-443 (Q-G1 … Q-G6 = A, §8a); a part's package is read exactly as C-1/C-2 read it (GB4-1); ids ordered byte-wise (GB4-8); the port is `findResolutionsAttestingPackage(): list<Resolution>` (naming deviation from plan §6, GB4-11).<br>**(3) Disclosed limits, which stay disclosed:** an undecodable matching resolution raises, never answers, and blocks every question about its package until repaired (GB4-5); an attest part naming no package (missing key, array/object) is unseen by by-package reads (GB4-6; Domain string-only content is backlog PBDIGIT-426); the read may include facts recorded after `closedThrough` (GB4-7); the SQL `organisation_id` filter (P2) is unobservable because the schema refuses another organisation's rows (GB4-4, tested).<br>**(4) Conditions:** merge (`--no-ff`) and main-tree verification follow. D-403's prerequisite for S-5 is met by this read.<br>**(5) Not authorised:** S-3, S-6e, S-5 (no import implementation), MEM-12, S-7 (no newsletter sending), S-2b, PBDIGIT-426; production deployment and production migrations; removal of the GB-4 branch or worktree (kept until explicitly authorised). The next step on the minimum path is S-3's gate (D-442 order). | Principal, 2026-11-28: "Fix all, test-first (Recommended)"; "Accept, merge, verify (Recommended)"; the Human Arb Chief's directive "D-444 Acceptance, GB-4 Merge and Main-Tree Verification" ("I … accept GB-4 (PBDIGIT-425) … Acceptance is limited to development and test") |

### 11.242 Decision D-445 (root-Forum Release 1 gate: posting in the minimum target, the moderation minimum, one slice)

| # | Decision | Provenance |
|---|---|---|
| D-445 | **The root-Forum Release 1 decision gate** (`docs/plans/20261128-1103-forum-r1-decision-gate-plan.md`; story PBDIGIT-428; inventory `docs/publicdigit/architecture/reviews/2026-11-28-pbdigit428-forum-canonical-discovery-inventory.md`) **is decided:**<br>**(M-1 = b) Posting belongs to the minimum target.** D-423's "root-level knowledge-sharing Forum" means a root Forum that eligible members can post in, under the accepted participation rules (D-152, D-153, D-161, D-168, K-7) and D-150's moderator rule. A read-only Forum alone does not meet D-423.<br>**(M-2 = a) The moderation minimum is exactly what accepted rules name, and nothing else:** a forum-moderator designation with a **direct-coverage** check before posting opens (D-150, D-357; T-1 `OfficeCoverageAsAt`, D-216); moderator **authority** `AuthorityCheck(moderate(forum))` checked at each act (K-5; the Forum phase per D-360); a **recorded `ModerationAct`** with reason and basis (hide, restore, lock, link duplicates; history never deleted; D-158 design :94, :114); a moderation **challenge recorded and waiting**, the act staying in effect meanwhile, with no reviewing workflow (D-167, D-71). **Not included:** notifications, reporting queues, review or appeal workflows, automated moderation, analytics, any reviewing body, unit or committee forums.<br>**(M-3 = b) One delivery slice.** D-423 (3)'s "read-only first" (recommended, not decided there) is **not adopted**: read access, posting eligibility, moderator coverage, authority-checked moderation acts and recorded challenges are planned, built, reviewed and accepted as **one** coherent slice (internal test-first steps allowed). No intermediate read-only release.<br>**Clarification (not a new rule):** R1's content model is D-158's forum with threads and posts. **Topics stay open** (Q-D4, PBDIGIT-347) for the Forum's tactical design. The idea → proposal → agenda material appended to PBDIGIT-347 stays **undecided input**; agenda pathways are Governance's constitutional rules.<br>**Not changed:** D-442's order and the minimum journey (the Forum stays after S-7); D-51, D-52, D-54, D-150 … D-153, D-158, D-161, D-167, D-168, D-357, D-360 apply unchanged.<br>**This decision authorises no implementation.** The Forum needs its own Deliberation-context tactical design, plan and go at its turn. | Principal, 2026-11-28: "M-1: Option (b)"; "M-2: Option (a) — implement exactly the moderation minimum required by accepted decisions, and no additional moderation capabilities"; "M-3: Option (b) — one coherent delivery slice" (the Principal DDD Architect's review, adopted: "I accept the recommendations written in the document") |

### 11.243 Decision D-446 (S-3 tactical design Rev 2 approved; Q-S3 answers; S-3 implementation authorised)

| # | Decision | Provenance |
|---|---|---|
| D-446 | **The S-3 tactical design Rev 2** (`docs/plans/20261128-1124-s3-organisation-person-record-tactical-design-plan.md`; story PBDIGIT-427; independent review APPROVE WITH CHANGES, S3P-1 … S3P-14 accepted) **is APPROVED**, and **S-3's implementation is AUTHORISED** for development and test, test-first, in its own worktree, with an independent review and the Principal's acceptance before merge.<br>**Answers:** **(Q-S3-1 a)** the member number is an opaque string of 1–64 printable ASCII characters (0x21–0x7E), stored exactly as supplied and compared by exact equality (case and leading zeros significant); empty or out-of-shape = "missing or invalid" (D-414 (i)). **(Q-S3-2 a)** a person record may exist without a member number. **(Q-S3-3 a, ii)** TC-8's fields only (name, contact e-mail, member number, import origin); no postal address; the name is optional. **(Q-S3-4 a)** Organisation stores the R Identity issued for the record (a reference; only Identity resolves R, context map :373). **(Q-S3-5 a)** Organisation reaches `IssueReference` through an Organisation-owned port and Infrastructure adapter; **this is accepted as meeting D-389's "published ports"** for Identity's issuing operation (precedent D-433 Q-4); the architecture-ratchet increase is measured and disclosed (expected +3 / +4). **(Q-S3-6 a)** `AdoptFoundingRegistrarEntry` idempotently creates the record with E = `founding:registrar` (no name, no number, no contact) and stores the same R already issued; Organisation's constant is pinned equal to Platform's by a test. **(Q-S3-7a a)** a contact e-mail is replaced in place with a change marker; the old address is not kept. **(Q-S3-7b)** S-3 holds synthetic data only (development and test); **a retention and erasure decision is required before any real personal data**, accounting for the append-only tables. **(Q-S3-9 a)** no actor-facing entry point: a caller tripwire over `app/` and `routes/` proves nothing calls S-3's commands until S-5. **(Q-S3-10 a)** at most one member number per record; it may be assigned once to a record that has none (if never held by another record) and then never changes or is removed. **(Q-S3-11 a)** the `founding:registrar` record carries no contact e-mail in S-3.<br>**Withdrawn:** Q-S3-8 (decided by D-414: the correspondence-decision record is S-5's).<br>**Not authorised:** S-5, S-6e, MEM-12, S-7, the Forum; any change to Identity, Membership or Platform code; a postal address; the migration-approval manifest (PBDIGIT-414); production (D-288); merge, push, deployment. | Principal, 2026-11-28: "Approve all, start S-3 (Recommended)" |

### 11.244 Decision D-447 (S-3 review: all findings to be fixed; a member number on the registrar's record allowed, assigned once)

| # | Decision | Provenance |
|---|---|---|
| D-447 | **On the S-3 independent implementation review** (`docs/publicdigit/architecture/reviews/2026-11-28-pbdigit427-s3-independent-implementation-review.md`, ACCEPT WITH CHANGES):<br>**(1) S3I-8 — the founding registrar's record (`founding:registrar`) may be given a member number, assigned once like any record** (only if no other record ever held it, D-413; then never changed, D-446 Q-S3-10). Reason: S-5's correspondence decision (D-414 (ii)) may match a register row to the registrar's existing record; refusing would force a second record for the same person, against D-433 Q-5 ("adopt, not a second"). Q-S3-6 (adoption without a number) and Q-S3-11 (no contact) are unchanged.<br>**(2) All other findings (S3I-1 … S3I-7) are fixed in the S-3 worktree, test-first**; S3I-9 is recorded as a disclosed observation. S-3 then returns for acceptance. No merge before that. | Principal, 2026-11-28: "Fix all, test-first (Recommended)"; "Allow, assigned once (Recommended)" |

### 11.245 Decision D-448 (S-3, the Organisation person record, accepted for development and test)

| # | Decision | Provenance |
|---|---|---|
| D-448 | **S-3 (the Organisation person record: organisation-local member number, contact e-mail, Identity's reference R, and the published contact read; PBDIGIT-427 / FWJ-S3) is ACCEPTED for development and test**, as of branch `organisation/s3-person-record` at `a91736398` (`4357ed255`, `b7d2efb76`, `c325faef5` and the review follow-up under D-447).<br>**(1) Evidence:** the independent plan review (APPROVE WITH CHANGES, S3P-1 … S3P-14) and implementation review (ACCEPT WITH CHANGES, S3I-1 … S3I-9; S3I-1 … S3I-7 fixed, S3I-8 decided by D-447 (1), S3I-9 disclosed); evidence `docs/publicdigit/organisation/evidence/2026-11-28-pbdigit427-s3/` (01–12, `SHA256SUMS`, tested-code hash `c2604d3e…` equal to the committed code); planted faults F1–F11 caught.<br>**(2) The accepted design:** D-446 (Q-S3-1 … Q-S3-11) as refined by D-447; migration `2026_11_28_500200` (organisation databases only); the published `PersonContactQuery` with four answers (contact, no-contact, unknown-person, unavailable), to be listed in `published-language.json` by its first consumer (S-7); the architecture ratchet raised by 3 (219 / 286) for the consumer-owned Identity adapter.<br>**(3) Disclosed limits, which stay disclosed:** synthetic data only — a retention and erasure decision is required before any real personal data (D-446 Q-S3-7b), accounting for the append-only tables; a reused recording key with a different payload returns the existing record; the constraint mapping depends on PostgreSQL's message format and fails closed if it changes; S3I-9 hardening not applied; the S-3 commands have no caller until S-5 (tripwire).<br>**(4) Conditions:** merge (`--no-ff`) and main-tree verification follow; the worktree and branch are kept until their removal is authorised.<br>**(5) Not authorised:** S-6e, S-5, MEM-12, S-7, the Forum; the migration-approval manifest (PBDIGIT-414); production deployment and migrations. The next step on the minimum path is S-6e's gate (D-442 order). | Principal, 2026-11-28: "Accept, merge, verify (Recommended)" |

### 11.246 Decision D-449 (S-6e narrowed: the calendar-recording authority and the time zone only)

| # | Decision | Provenance |
|---|---|---|
| D-449 | **S-6e (PBDIGIT-419; D-442 step 3) is narrowed to S-6e-1 plus recording the organisation's time zone only**, proven end to end by a test (as S-6c-2a was).<br>**(1) In scope:** the Governance published query `FoundingRegistrarQuery` (approved by D-433 Q-1), the Organisation adapter implementing `CalendarAuthority`, its binding, the absence guard replaced by an "exactly this one implementation" guard (S-6 plan R-4); the founding registrar establishing the time zone, after which `OrganisationCalendarQuery::today()` answers.<br>**(2) Deferred to S-6c-2b** (the founding command for a hands-on synthetic pilot, D-436 (2)): S-6e-2's signed-in page and the established-existence recording flow.<br>**(3) Why** (inventory `docs/publicdigit/architecture/reviews/2026-11-29-s6e-canonical-discovery-inventory.md`): `today()` already exists (D-424, D-426 (2)); S-5's guard "recording date ≤ the organisation's today" (D-439 T-1, D-441 (3)) needs only a recorded time zone; no organisation exists outside tests to use a page on.<br>**Not changed:** D-442's order; D-381 (the registrar is the authority basis for both calendar acts); D-433. **This decision authorises the tactical design only — not implementation.** | Principal, 2026-11-29: "Narrow: authority + time zone (Recommended)" |

### 11.247 Decision D-450 (record of the Principal's act: GB-5 / MEM-12 B0 plan Rev 3 approved with B-1 and B-2)

| # | Decision | Provenance |
|---|---|---|
| D-450 | **Recording only — no new decision.** The Principal approved **GB-5 / MEM-12 B0 plan Rev 3** (`docs/plans/20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md`, committed `2cffd88c1`) with:<br>**B-1:** retain T-1 … T-7 (T-5 included); B0 stays tests and evidence over the existing C2 `CoverageKnownAt` contract — no production code, no contract change, no new Membership read model, no weakening of isolation or architecture constraints.<br>**B-2:** the B0 evidence is limited to the **Membership-side contribution relevant to A-9** and must not claim A-9 is satisfied.<br>**Story:** a new PublicDigit story, not PBDIGIT-365 → **PBDIGIT-429** (verified the next free id; created 2026-11-29).<br>**Implementation** authorised once the story id is confirmed, in the same (EKS-108) implementing session, scope T-1 … T-7 and the bounded developer-guide change only, **subject to a mandatory pre-test gate**: positively verify the Membership PostgreSQL harness connects to an isolated test database, not the development database; if not confirmed, no test runs — stop and report.<br>**Not recorded as decided (open):** whether this act also decides plan §10 F-1 (running B0 before S-5, ahead of its D-442 position, §8). D-442's order is not changed by this row. | The Principal, 2026-11-29, adopted from "Principal DDD Architect — Assessment of the EKS Engineer's Report"; recorded in EKS-108 commit `2a538ea57`; recorded here by Session A |

### 11.248 Decision D-451 (GB-5 / MEM-12 B0 sequencing, plan F-1: B0 may run before S-5)

| # | Decision | Provenance |
|---|---|---|
| D-451 | **B0 (PBDIGIT-429) is authorised to execute before S-5.** This resolves plan Rev 3 §8 / §10 **F-1**, left open by D-450: B0 may run before S-5 as a bounded tests-and-evidence slice against the existing Membership C2 `CoverageKnownAt` contract.<br>**(1) Applies only** to PBDIGIT-429 and its approved scope: T-1 … T-7 and the bounded developer-guide change, under D-450's mandatory pre-test database-isolation gate, which **remains absolute** (positively verify that the Membership PostgreSQL harness connects to an isolated test database, not the development database; if not confirmed, no test runs).<br>**(2) Not changed:** D-442's order for the actual MEM-12 standing work and downstream delivery; D-450's scope. **Not authorised:** S-5, Organisation K-4 / `MembersOfScopeAsAt` / `MembershipCoveragePort` or any standing projection, S-7 / Newsletter, M-S1, S-2b, S-6e implementation.<br>**(3) Boundaries kept:** no production code; no Membership contract change; no new Membership read model or authority; no weakening of organisation isolation; no claim that A-9 is satisfied (B-2); no scope beyond PBDIGIT-429. | The Principal, 2026-11-29, adopting the recommended act in "Principal DDD Architect Review — Session A Report" ("I follow the writing"); recorded by Session A |

### 11.249 Decision D-452 (S-6e plan Rev 2.1 approved; Q-E1 … Q-E5, D-S1, D-S2 decided; implementation authorised)

| # | Decision | Provenance |
|---|---|---|
| D-452 | **S-6e tactical design plan Rev 2.1** (`docs/plans/20261129-1516-s6e-calendar-recording-authority-tactical-design-plan.md`, commit `604c6e087`; PBDIGIT-419; reviews: Rev 1 independent review, Rev 2 independent validation, both APPROVE WITH CHANGES, applied) **is approved**, with:<br>**Q-E1 = (a):** `CalendarAuthority::mayRecord` gains `Instant $at`; the two P1 handlers pass the instant they already read.<br>**Q-E2 = (a), a named single-purpose exception:** the authority day is the calendar date of `$at` in `Etc/GMT+12` (UTC−12), computed only through `ZoneRules::localDateOf` and converted with `GovernanceDays::dayOf`. It applies **only** to the founding-registrar calendar-authority check, for **both** calendar acts; it narrowly overrides D-356 and D-426 (1) (and D-239 only as the basis D-426 (1) cites) for that check alone; no hand-written conversion; **not a precedent** for any other Organisation feature and never a fallback for `today()`. Accepted consequence: a correct refusal may last up to 26 hours after local commencement (UTC+14); a retry then succeeds.<br>**Q-E3 = (a):** the adapter authorises both `EstablishTimeZone` and `RecordEstablishedExistence` (D-381); no existence flow is built (D-449).<br>**Q-E4 = (a):** a caller tripwire — no `app/` or `routes/` caller of the two calendar handlers until the page or S-6c-2b is authorised.<br>**Q-E5 = (a):** `FoundingRegistrarQuery` closes the knowledge boundary, then reads (D-357, D-366); not closed → `false`; asked inside an open transaction → the `\LogicException` propagates.<br>**D-S1 = (A):** extract the internal Governance Application rule `FoundingRegistrarEligibility` (two steps), used by the new query and by `FoundingRegistrarRecordingAuthority` (GB-1, D-431) **behaviour-preserving**: characterisation tests first (answer kinds, exact reasons and evidence, read sequence, office precedence); the D-391 (5) boundary guard extended to both new files; no redesign of the registrar model.<br>**D-S2 (a) = (i):** operational failures — store failures and the adapter's `ZoneRulesUnusable` — **propagate**; they are never converted to `false` or `true`. **D-S2 (b):** a tenant mismatch (`NotTheRoutedOrganisation`) **propagates**, as `today()` does.<br>**The query stays `bool`** (D-433); its docblock states the `false` collapse (transient / undetermined / refused) and that it is not a recording authority.<br>**Implementation authorised** for development and test only (D-288), test-first in worktree `../nrna1-s6e`, within plan Rev 2.1 §3 and §8 and its stop conditions (§9): strict hexagonal layering; the positive database-isolation gate; planted-fault evidence; regression; developer guide; story update; independent implementation review; **stop for the Principal's acceptance**. **No merge, production migration, deployment or release** without a separate act. **Not authorised:** S-5, K-4, S-7, the page, S-6c-2b, the existence flow. D-442's order unchanged. | The Principal, 2026-11-29: "Approve all as recommended (Recommended)", on the Principal DDD Architect's review of Rev 2 ("I follow the writing"); recorded by Session A |

### 11.250 Decision D-453 (S-6e implementation review: fix all findings test-first; the eligibility rule's shape accepted)

| # | Decision | Provenance |
|---|---|---|
| D-453 | On the independent implementation review of S-6e (`docs/publicdigit/architecture/reviews/2026-11-30-pbdigit419-s6e-independent-implementation-review.md`, ACCEPT WITH CHANGES; S6EI-1 … S6EI-10): **(1) fix all findings test-first** on branch `organisation/s6e-calendar-recording-authority`, within D-452's scope: S6EI-1 run the Organisation PostgreSQL feature tests on the isolated harness and correct the regression evidence; S6EI-2 the adapter answers only the two decided acts (exhaustive match, the enum pinned); S6EI-4 build plan §7.4 case (4) "a document not filed" end to end (the state is reachable by an insert; no invariant is disabled) and correct the wrong stated reason; S6EI-5 … S6EI-7 strengthen the conversion and binding guards and record each run's test paths. **(2) S6EI-3 accepted and disclosed:** `FoundingRegistrarEligibility` exposes four step methods plus `isEligible` rather than the plan's two steps; behaviour is preserved (verified line by line by the reviewer); no code change. **Not changed:** D-452's scope and answers; acceptance and merge remain separate acts. | The Principal, 2026-11-30: "Fix all, test-first (Recommended)" and "Accept, disclose it (Recommended)"; recorded by Session A |

### 11.251 Decision D-454 (S-6e accepted for development and test)

| # | Decision | Provenance |
|---|---|---|
| D-454 | **S-6e (the calendar-recording authority; PBDIGIT-419; D-449, D-452) is ACCEPTED for development and test**, as of branch `organisation/s6e-calendar-recording-authority` at `e67978498` (tested-code hash `9c4d4140dce6a17f`), on the independent implementation review (ACCEPT WITH CHANGES) with every finding fixed test-first under D-453 (S6EI-3 accepted and disclosed). **Merge** into `election-flow-updated` (`--no-ff`) and main-tree verification (including `tests/Feature/Contexts/Organisation` on the isolated harness) are authorised. **Production remains locked (D-288).** The calendar commands still have **no production caller** (D-452 Q-E4); the page (S-6e-2) and S-6c-2b keep their own gates. Not authorised by this act: S-5, K-4, S-7. The worktree `../nrna1-s6e` and the branch are kept until their removal is authorised. | The Principal, 2026-11-30: "Accept, merge, verify (Recommended)"; recorded by Session A |

### 11.252 Decision D-455 (S-5 scoped: the thin import coordinator for the synthetic pilot)

| # | Decision | Provenance |
|---|---|---|
| D-455 | **S-5 (D-442 step 4; story PBDIGIT-433)** is scoped, on the inventory `docs/publicdigit/architecture/reviews/2026-11-30-s5-canonical-discovery-inventory.md`:<br>**(Q-S5-1) Minimal:** one package and one validation snapshot; validation (D-388, D-392, D-413), execution (S-3 person record → Identity R → S-4 attested membership, add-only), and a report. **Held rows are reported only;** their resolution by the founding registrar (D-414) is its own later slice. Re-running is idempotent; no further resumption machinery.<br>**(Q-S5-2) Source:** an in-process, synthetic submission, proven end to end by a PostgreSQL test; **no production entry point** (as S-6e).<br>**(Q-S5-3) Canonical serialisation (D-398 TD-1):** **RFC 8785 (JSON Canonicalization Scheme)** for the package and snapshot fingerprints, owned by Organisation.<br>**(Q-S5-4) Contacts:** the row's contact email is imported into the S-3 person record.<br>**Still for the plan:** the row columns and validation version (Q-S5-5) and the recording-date rule (Q-S5-6), within D-441 (3) ("recording date ≤ the organisation's today").<br>**This decision scopes only; it authorises the tactical design, not implementation.** D-442's order and D-387, D-388, D-392, D-397, D-398, D-403, D-413, D-414 are unchanged. | The Principal, 2026-11-30: "Minimal, held rows reported", "In-process, test-proven", "RFC 8785 JCS", "Yes, import contacts" (all Recommended); recorded by Session A |

### 11.253 Decision D-456 (B0 accepted: GB-5 / MEM-12 Membership-side evidence)

| # | Decision | Provenance |
|---|---|---|
| D-456 | **B0 (PBDIGIT-429; plan Rev 3 approved D-450; sequencing D-451) is ACCEPTED for development and test**, as of branch `membership/pbdigit429-b0-c2-attested-evidence` at `b86e8bdd8` (`68ffd42f4`, `a7c75a1eb`, `7e3827e18`, `b86e8bdd8`): tests and evidence only, no production change; T-1 … T-7; the gate deviation accepted earlier (EKS-108 `36971c764`); independent review `docs/publicdigit/architecture/reviews/2026-11-29-pbdigit429-b0-independent-review.md` APPROVE WITH CHANGES (0 MAJOR, 3 MINOR), evidence corrected in `b86e8bdd8`.<br>**(1) Boundary (B-2):** this is **only the Membership-side contribution relevant to A-9; A-9 is not satisfied.**<br>**(2) Merge** into `election-flow-updated` (`--no-ff`) and main-tree verification are authorised, **without the guide-46 row in `developer_guide/membership/00_index.md`** (that file carries another session's uncommitted guide-44 change); guide 46 itself is merged and its index row is added once the guide-44 row is committed (as for S-4's guide-45 row).<br>**(3) Note:** B0's "assertion difference observed, unexplained" matches S-6e evidence 09h: identical tests and failures; the difference comes only from passing concurrency tests whose assertion counts vary per run.<br>**Not authorised:** K-4, the Organisation standing projection, M-S1, S-7. | The Principal, 2026-11-30: "Accept, merge, verify (Recommended)" and "Merge without the row (Recommended)"; recorded by Session A |

### 11.254 Decision D-457 (S-5 plan Rev 2.1 approved; Q-S5-5 … Q-S5-13 decided; implementation authorised)

| # | Decision | Provenance |
|---|---|---|
| D-457 | **The S-5 tactical design plan Rev 2.1** (`docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md`, commit `7dd1e6fac`; PBDIGIT-433; independent review of Rev 1 REJECT as written, Rev 2 independent validation APPROVE WITH CHANGES, corrections applied) **is approved**, with:<br>**Q-S5-5 (a):** the closed register contract of plan §5.0–§5.1 (six string fields), validation version `organisation-import/v1`; a blank name is absent.<br>**Q-S5-6 (d):** a row's recording date is the organisation's `today()` at the moment its write-ahead S-4 intent is created, frozen and resent verbatim until S-4 answers; only an S-4 refusal releases it; no exception ever does.<br>**Q-S5-7 (a):** an in-house RFC 8785 implementation restricted to objects, arrays, strings and null over a closed ASCII schema, built on a typed tree, with the plan's vectors; if a vector cannot be met, back to the Principal.<br>**Q-S5-8 (a):** an invalid contact e-mail Refuses the row (invalid shape, D-388); contacts are written only when S-5 creates the person record.<br>**Q-S5-9 (b):** a member number held by a person record not created from this (package, row) makes the row **Held** (resolution later under D-414 (ii)); disclosed: corrections should come as supplemental packages meanwhile.<br>**Q-S5-10 (a):** the run is refused unless every attestation of the package agrees on (fp(P), V, fp(V), referenceDate, version); keys and guard per (organisation, package); disclosed: a later disagreeing attestation blocks the package's waiting rows until a new package is attested.<br>**Q-S5-11 (a):** `termEnd ≤ startDate` is **Held** (contradictory values, D-388, D-414 (i)).<br>**Q-S5-12 (a):** a reference date after the organisation's today refuses the run (retryable) — a business choice.<br>**Q-S5-13 (i):** the minimal published list (Governance C-1 / GB-4 services and answer types; Membership `RecordAttestedMembership`, its handler, `CommandOutcome`, `ApplicationRefusal`, and `AttestedCitation` disclosed as a Domain value); `RefusalReason` is not listed and is read as string values pinned by a test.<br>**Scope reading confirmed (D-455):** the write-ahead intents and run states are a correctness requirement of idempotent re-run, not resumption machinery; D-414's decision-record format is deferred with held-row resolution.<br>**Implementation authorised** for development and test only (D-288), test-first in worktree `../nrna1-s5`, within plan Rev 2.1 §3, §10 and its stop conditions (§11); fail-closed exception policy; positive database-isolation gate; planted-fault evidence; regression including `tests/Feature/Contexts/Organisation`; developer guide; story update; independent implementation review; **stop for the Principal's acceptance**. **No merge, production migration, deployment or release** without a separate act. **Not authorised:** held-row resolution (D-414), a production entry point, MEM-12, S-7, K-4. D-442's order unchanged. | The Principal, 2026-11-30: "Approve all as recommended (Recommended)"; recorded by Session A |

### 11.255 Decision D-458 (S-5 Step 1 accepted subject to its minor fixes; Step 2 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-458 | **S-5 Step 1** (restricted RFC 8785, the fingerprint contract, the identifier contract; branch `organisation/s5-thin-import-coordinator` at `6e747db2e`) **is accepted as a step, subject to fixing S5S1-1 … S5S1-3 test-first** before Step 2 builds on it (independent review `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-step1-independent-review.md`, ACCEPT WITH CHANGES): S5S1-1 numbers and booleans refused at run time, not only under `strict_types`; S5S1-2 member names containing `"` and `\` covered by tests; S5S1-3 a malformed member entry refused with `JcsRefused`; each UTF-8 safeguard tested on its own.<br>**Step 2 is then authorised** (plan Rev 2.1 §13 step 2: the Domain package, snapshot and row-outcome rules of §5.0–§5.1, and the Application fingerprint port), test-first, honouring S5S1-7 (the Application port does not name Infrastructure types). Stop for the Principal after Step 2. **This is a step acceptance, not S-5's acceptance;** no merge. | The Principal, 2026-11-30: "Fix minors, then Step 2 (Recommended)"; recorded by Session A |

### 11.256 Decision D-459 (S-5 Step 2 accepted subject to its fixes; Step 3 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-459 | **S-5 Step 2** (the Domain package, snapshot and row-outcome rules, the Application fingerprint port; branch `organisation/s5-thin-import-coordinator` at `73bfd6936`) **is accepted as a step, subject to fixing S5S2-1 … S5S2-5 test-first** (independent review `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-step2-independent-review.md`, ACCEPT WITH CHANGES): S5S2-1 tests pinning the order of rules 2–6; S5S2-2 an unexpected holdings value fails closed; S5S2-3 every fingerprinted outcome string pinned; S5S2-4 the Domain `PackageRow` refuses non-string values at run time; S5S2-5 the empty-string cases tested.<br>**Confirmed reading (S5S2-5):** an empty `startDate` is `start-date-unavailable` (Refused), like a missing one.<br>**Step 3 is then authorised** (plan Rev 2.1 §13 step 3: submission, the organisation-database store and migration — development and test only — the session advisory lock, and the S-3 member-number holdings), test-first, with S5S2-4 (the submission input refuses numbers, booleans and invalid UTF-8) and S5S2-8 (Organisation computes fp(P) itself at submission; never trusts a supplied one) built in, caveat A (the lock/session premise proven in the isolated test) binding. Stop for the Principal after Step 3. **A step acceptance, not S-5's;** no merge. | The Principal, 2026-11-30: "Fix all, then Step 3 (Recommended)"; recorded by Session A |

### 11.257 Decision D-460 (S-5 Step 3.2 accepted; Step 3.3 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-460 | **S-5 Step 3.2** (Organisation-owned import store and its development/test migration; branch `organisation/s5-thin-import-coordinator` at `f3077531d`; evidence 10) **is accepted as a step** on Session A's reported evidence. **A step acceptance, not S-5's; no merge.**<br>**F1:** snapshot ids MAY repeat across packages of one organisation; a snapshot is subordinate to its package and is no lookup identity (option A).<br>**F2:** NUL refusal at the Domain boundary is a deferred follow-up, **PBDIGIT-439** (not authorised); Step 3.3 is not expanded for it.<br>**F3:** the store cannot detect a consistent rewrite of content and both fingerprints; the execution-time attestation comparison stays mandatory.<br>**F4:** the run's exception policy reads the SQLSTATE of the database error kept inside `ImportStoreUnavailable`; only the allow-list waits; everything else fails closed.<br>**F5:** the lock-ownership proof runs on the backend that executes each protected write.<br>**Holdings** stay with Organisation's own person records (no Membership dependency).<br>**Step 3.3 is authorised** (run lock and the minimum run lifecycle), test-first, on the isolated harness; 3.4 and 3.5 stay gated; stop after 3.3.<br>**Step 3.3 design answers (the Principal, 2026-11-30, all as recommended):** (a) the run history goes in a NEW organisation-database migration `2026_11_30_500400_create_organisation_import_runs.php` (the accepted 3.2 migration is unchanged; a disclosed deviation from the plan's one-file list); (b) an attempt that cannot take the lock is NOT recorded — no write without the lock; the caller gets `refused (run-in-progress)` as a result only; (c) the importer and the cited part are added to the run in Step 4, with C-1's types. | The Principal, 2026-11-30: "Principal DDD Architect Review — S-5 Step 3.2" (accept 3.2, authorise 3.3) and the three Step 3.3 answers; recorded by Session A |

### 11.258 Decision D-461 (S-5 Step 3.3 accepted with conditions; conditions fixed now)

| # | Decision | Provenance |
|---|---|---|
| D-461 | **S-5 Step 3.3** (run lock, ownership proof, minimum run lifecycle; branch `organisation/s5-thin-import-coordinator` at `494fd4fcd`; evidence 11) **is accepted as a step WITH CONDITIONS** (independent read-only review `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-step3-3-independent-review.md`, `887bfe139`: ACCEPT WITH CONDITIONS, no BLOCKER/MAJOR).<br>**Conditions, fixed test-first NOW as a 3.3 follow-up (before Step 3.4):**<br>• **S5S3-1:** ending a run is scoped to the lease's package;<br>• **S5S3-2:** `protect` commits only if the operation left exactly its own transaction open, else rolls back fully and refuses;<br>• **S5S3-3:** tests for an errored ownership proof and a failed BEGIN.<br>**Recorded:** S5S3-9 accepted deviation (D-460 (a)). **S5S3-10:** the Application/Infrastructure files Step 3.3 added in the plan's directories are within the plan's intent (§6.2 run history, CAS, exception policy). The observations S5S3-4/5 (hardening) are NOT part of this follow-up. **Step 3.4 is NOT authorised by this act.** A step acceptance, not S-5's; no merge. | The Principal, 2026-12-01: "accept with conditions, fix S5S3-1 to S5S3-3 test-first now"; recorded by Session A |

### 11.259 Decision D-462 (the S-5 Step 3.3 follow-up extended to the accepted observations)

| # | Decision | Provenance |
|---|---|---|
| D-462 | **Extends D-461's follow-up** (D-461's text unchanged). In the same test-first follow-up, before Step 3.4:<br>• **S5S3-4:** lock acquisition and release use the write connection;<br>• **S5S3-5:** the ownership proof requires an EXCLUSIVE session lock;<br>• **S5S3-6/-7:** the guide and evidence wording is corrected (a refused COMMIT on a live session, a broken connection, an unknown COMMIT outcome and lock loss by session termination are distinguished);<br>• **S5S3-8:** the exact PBDIGIT-432 failure names are persisted as baseline evidence;<br>• **S5S3-10:** the added files are recorded with their reason.<br>**S5S3-13** (one Governance harness connection error in the reviewer's run) stays documented as observed, cause not established — neither a regression nor proven harmless.<br>**Step 3.4 is not authorised.** | The Principal, 2026-12-01: "Principal DDD Architect review — S-5 Step 3.3" (commission: close S5S3-1 … S5S3-3 and the accepted observations S5S3-4 … S5S3-8); recorded by Session A |

### 11.260 Decision D-463 (S-5 Step 3.3 follow-up accepted with conditions; C1 and C2 fixed now)

| # | Decision | Provenance |
|---|---|---|
| D-463 | **The Step 3.3 review follow-up `5df4cc501`** (D-461, D-462; evidence 12) **is accepted WITH CONDITIONS** (independent read-only review `docs/publicdigit/architecture/reviews/2026-12-01-pbdigit433-s5-step3-3-follow-up-independent-review.md`, `c645ce619`: ACCEPT WITH CONDITIONS, no BLOCKER/MAJOR).<br>**C2 (S5S3F-2), fixed NOW test-first (option (a)):** before COMMIT, `protect` re-checks that the backend pid and `txid_current()` captured with the ownership proof are unchanged and that the exclusive lock is still held, with a PostgreSQL test for "commit, begin, write" (including a silent reconnect) and a planted fault.<br>**C1 (S5S3F-1) and S5S3F-3, fixed in the same follow-up:** guide 09 says `protect` cannot undo an operation's own commit (it only refuses to report success); the `ImportRunLifecycle` docblock no longer says the release outcome is "always" reported. Recorded in a new evidence 13; evidence 12 and earlier decision texts are not rewritten.<br>**S5S3-13** stays open under observation (cause not established). **Step 3.4 is NOT authorised.** | The Principal, 2026-12-01: "Fix now, test-first" (C2) and "Yes, same follow-up" (C1); recorded by Session A |

### 11.261 Decision D-464 (S-5 Step 3.3 accepted and closed; Step 3.4 authorised, plan first)

| # | Decision | Provenance |
|---|---|---|
| D-464 | **S-5 Step 3.3 is ACCEPTED and CLOSED.**<br>• the second follow-up `1b8601344` (evidence 13) is accepted;<br>• independent review `docs/publicdigit/architecture/reviews/2026-12-01-pbdigit433-s5-step3-3-second-follow-up-independent-review.md` (`59dd2198d`): ACCEPT, no conditions.<br>**Observations S5S3G-1** (ImportLock docblocks: protected operations leave only their own proven transaction open and never manage transactions), **S5S3G-2** (guide 09 snippet) and **S5S3G-3** (a test: an operation's own commit stays committed while `protect` refuses it; the reconnect test asserts no open transaction) are **carried into Step 3.4**, as a separate small commit labelled as the 3.3 carry-over.<br>**S5S3-13** stays documented under observation (cause unknown).<br>**Step 3.4 is authorised**, narrowly: Organisation's member-number holdings adapter from Organisation's OWN person records (S-3, D-392), test-first, fail closed; no Membership or Identity persistence access; no Step 3.5, attestation reads, intents or execution. **Discovery, implementation plan and test matrix first; implementation after the Principal approves the plan.** A step act, not S-5's acceptance; no merge. | The Principal, 2026-12-01: "Principal DDD Architect Analysis — Independent Review of the S-5 Step 3.3 Second Follow-up" (accept and close 3.3; commission Step 3.4); recorded by Session A |

### 11.262 Decision D-465 (S-5 Step 3.4 plan approved; implementation authorised)

| # | Decision | Provenance |
|---|---|---|
| D-465 | **The S-5 Step 3.4 plan `docs/plans/20261201-2042-s5-step3-4-organisation-number-holdings-plan.md` (`0a06d1027`) is APPROVED as written.** `PersonRecordNumberHoldings` is placed in Organisation's **Application** layer, composing only Organisation's own `PersonRecordRepository` port.<br>**Test-first implementation is authorised:**<br>• Phase A: the Step 3.3 carry-over S5S3G-1 … S5S3G-3, committed separately;<br>• Phase B: the holdings class, the `NumberHoldings` binding, T1–T14, faults H1–H5, evidence 14, guide 10.<br>**Not authorised:** Step 3.5 (Step 3's close-out) and plan Steps 4–9 (attestation reads, pre-checks, intents, execution, report); merge; push; production entry point. | The Principal, 2026-12-01: "Principal DDD Architect review — S-5 Step 3.4" (approve the candidate plan unchanged; implementation commission); recorded by Session A |

### 11.263 Decision D-466 (S-5 Step 3.4 accepted with condition C1; C1 fixed now)

| # | Decision | Provenance |
|---|---|---|
| D-466 | **S-5 Step 3.4** (`e9757402b`, member-number holdings; carry-over `53a666a8c`; evidence 14) **is accepted WITH CONDITION C1** (independent review `docs/publicdigit/architecture/reviews/2026-12-01-pbdigit433-s5-step3-4-independent-review.md`, `99973100d`: ACCEPT WITH CONDITIONS, no BLOCKER/MAJOR).<br>**C1 (S5S4-1, S5S4-2) is fixed NOW, test-first:** the `NumberHoldings` docblock says `array<array-key, NumberHolding>` (PHP stores decimal-integer strings such as "42" as integer keys); guide 10's wording is corrected; one test feeds the holdings for a numeric-looking number through `RegisterValidation` (held by another record → Held `number-already-held`; own record → not held). **No behaviour change and no port-contract change** (a value-object port was not chosen).<br>Observations S5S4-3 … S5S4-5 are recorded, not conditions. **Step 3.5 is NOT authorised.** | The Principal, 2026-12-01: "Accept; fix C1 now, test-first"; recorded by Session A |

### 11.264 Decision D-467 (S-5 Step 3.4 closed)

| # | Decision | Provenance |
|---|---|---|
| D-467 | **Condition C1 of Step 3.4 is confirmed closed** (`3a8d6aa11`: `NumberHoldings` documented as `array<array-key, NumberHolding>`, guide 10 corrected, end-to-end numeric-number test, fault K1 caught; evidence 15). **S-5 Step 3.4 is ACCEPTED and CLOSED** (implementation `e9757402b`, carry-over `53a666a8c`). A step acceptance, not S-5's. **No merge** (the branch stays unmerged until S-5 is accepted, plan §13 step 9). **Step 3.5 (Step 3's close-out) is NOT authorised by this act.** | The Principal, 2026-12-01: "confirm C1, close Step 3.4"; recorded by Session A |

### 11.265 Decision D-468 (S-5 Step 3.5 authorised: Step 3 close-out)

| # | Decision | Provenance |
|---|---|---|
| D-468 | **S-5 Step 3.5 is authorised:** the consolidated close-out of Steps 3.0–3.4.<br>**In scope:** consolidated regression with failures compared by name to the baseline; consolidated RED/GREEN and planted-fault evidence; an evidence and guide consistency audit; the observations carried forward (S5S3-13, S5S4-3 … S5S4-5, PBDIGIT-439, the 15 baseline failures); status and handover records; a close-out report.<br>**No new production code.** The close-out ends with READY or NOT READY FOR INDEPENDENT REVIEW; Session A does not self-accept.<br>**Not authorised:** Step 4, Step 5, merge (including an interim merge), push, production migration or entry point, new business rules. | The Principal, 2026-12-01: "Principal DDD Architect review — Session A report" (Step 3.5 commission); recorded by Session A |

### 11.266 Decision D-469 (S-5 Step 3 accepted as a whole)

| # | Decision | Provenance |
|---|---|---|
| D-469 | **S-5 Step 3 is ACCEPTED as a whole** (close-out `b925d53c8`, evidence 16; independent review `docs/publicdigit/architecture/reviews/2026-12-01-pbdigit433-s5-step3-close-out-independent-review.md`, `573cab39c`: ACCEPT WITH CONDITIONS, no BLOCKER/MAJOR, every result reproduced).<br>**Explicitly named (C2):**<br>• **Step 3.0** (the session-lock premise, `48dd1dbb0`; evidence 08/08b);<br>• **Step 3.1** (package submission, `25d15283e`; evidence 09);<br>• Step 3.2 (D-460), Step 3.3 (D-464) and Step 3.4 (D-467).<br>Steps 3.0–3.2 had no independent code review before the close-out review, which read them in full and found no defect.<br>**C1 (S5S35-1) fixed now, documentation only:** the four stale status records are corrected; the overstated "verified consistent" of evidence 16 §H is corrected in a new evidence 17; `.claude/CONTEXT-publicdigit.md` gets the S-5 state (S5S35-5); S5S3-11, S5S3F-4 and S5S3F-6 join the observation register (S5S35-3).<br>A step acceptance, not S-5's. **Step 4 is NOT authorised; no merge.** | The Principal, 2026-12-02: "Accept Step 3; fix C1 now"; recorded by Session A |

### 11.267 Decision D-470 (S-5 Step 4 plan authorised, plan only)

| # | Decision | Provenance |
|---|---|---|
| D-470 | **Preparation of the S-5 Step 4 tactical plan (attestation reads and pre-checks) is authorised, PLAN ONLY**: a candidate for the Principal's review and approval. **No Step 4 implementation, no Step 5, no merge** (the branch stays unmerged until S-5 is accepted as a whole and a merge is separately authorised; the foreign commit `e97f3612d` is to be handled at that gate). | The Principal, 2026-12-02: "PublicDigit — S-5 Step 3 review and next step" (Step 4 tactical plan commission); recorded by Session A |

### 11.268 Decision D-471 (EKS-118 P3-3: PBDIGIT-430 designated as the Organisation pilot task)

| # | Decision | Provenance |
|---|---|---|
| D-471 | **PBDIGIT-430** (correct `PhpIanaZoneRules::isKnown()` so that only constructible, valid time-zone identifiers count as known) **is authorised as the designated real Organisation task of the EKS-118 CAP-03 Organisation Curation Pilot (prerequisite P3-3).**<br>**Implementer:** a fresh Claude Code implementation session commissioned for PBDIGIT-430, **Session O-430** (not Session A; Session A wrote the story and is primed).<br>**Conditions:**<br>(1) bounded to this task and its necessary tests, verification and evidence;<br>(2) the implementer starts the knowledge-needs log per EKS-118 plan §7.1 **before** consuming any Organisation briefing;<br>(3) the log records the questions, timestamps and whether each answer came before or after briefing consumption;<br>(4) **no Organisation briefing is consumed before G-2 is separately passed**;<br>(5) **this act does NOT authorise implementation, package creation, briefing consumption, production deployment or merging**;<br>(6) PBDIGIT-430 stays the task basis; any material scope expansion needs separate review and authorisation.<br>It fulfils the Principal-authorisation component of P3-3. **It does not pass G-2 and does not start Phase 4.** Reproduction (2026-12-02, PHP 8.5.11): `DateTimeZone::listIdentifiers(ALL_WITH_BC)` lists 600 ids, of which `leapseconds` and `tzdata.zi` cannot be constructed. | The Principal, 2026-12-02: "Principal Act — P3-3 Authorisation for EKS-118"; recorded by Session A |

### 11.269 Decision D-472 (S-5 Step 4 plan revisions authorised, plan only)

| # | Decision | Provenance |
|---|---|---|
| D-472 | **Records the authorisation of the S-5 Step 4 plan revisions, plan only, under D-470:**<br>• **Rev 2** (`dd23a7223`), answering the first independent review (`dc9495722`);<br>• **Rev 2.1**, answering the second independent review (`docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-plan-rev2-independent-review.md`, ACCEPT WITH CONDITIONS; S4R-1 MAJOR: the Rev 2 all-or-nothing CHECK yields NULL for partial inputs).<br>Rev 2.1 changes §D, §F and §G and the notes the review asks for; a re-review may be limited to those sections.<br>**The gates G1, G2a, G2b, G3–G6 and the acceptance of the deviation from parent §10's file list (S4R-10) remain open for the Principal's act. No implementation is authorised.** | The Principal, 2026-12-02: the Rev 2 authorisation, and "save it and write Rev 2.1"; recorded by Session A |

### 11.270 Decision D-473 (S-5 Step 4 plan Rev 2.3 approved; gates G1–G7 decided; Slice 4.1 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-473 | **The S-5 Step 4 tactical plan `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` Rev 2.3 is APPROVED**, subject to the gate decisions and implementation conditions below. Rev 2.2 and Rev 2.3 were prepared on the Principal's plan-only instructions of 2026-12-02 (under D-470/D-472); Rev 2.2 was independently verified (fourth review, delivered as text, not saved: ACCEPT WITH CONDITIONS, M1–M4 MINOR), and Rev 2.3 answers M1–M4 and the accepted observations. **No further general plan review**; settled design questions are reopened only on new implementation evidence.<br>**Gates:**<br>• **G1 ACCEPT:** the seven published-language entries for C-1 and GB-4 (D-457 Q-S5-13 (i)); the ratchet proof is mandatory in Slice 4.1.<br>• **G2a ACCEPT AS DESIGN:** migration 500500 as in plan §D; real-PostgreSQL RED/GREEN is mandatory in Slice 4.3 (the ARE-escape reading and the trigger/constraint ordering are documented assumptions until then).<br>• **G2b ACCEPT:** only the disclosed `RunInputs` contract extension, the listed production edits, the 21 test call sites plus `FakeImportRunStore::open`, and the S5S3F-6 one-argument fix.<br>• **G3 ACCEPT:** a passing pre-check creates no running run; the same-lock Step 4/5 handover is preserved.<br>• **G4 ACCEPT CONDITIONALLY:** the `cases()` exhaustiveness tests with pinned enum counts are mandatory.<br>• **G5 ACCEPT:** malformed package ids are refused before the lock; well-formed unknown ids take the normal lock path (`package-unknown`, unrecorded).<br>• **G6 ACCEPT option (a):** the test-only Governance fixture helper, subject to every Rev 2.3 restriction (confined to `tests/`; `StubRecordingAuthority`, `InMemoryUnitsAsAt`; each seeded attestation confirmed through the real C-1; reconsidered at Step 5).<br>• **G7 ACCEPT:** only the eight enumerated new Domain/Application/Ports types and migration 500500, plus the disclosed edits to accepted files.<br>**D-460 (c) reading (the Principal, 2026-12-02; a clarification, not a new rule):** "with C-1's types" means the types of the published C-1 contract (`TenantId` + plain strings); Organisation imports no Governance identifier type; the importer stays Organisation's `ActorId`.<br>**Authorised: Slice 4.1 only** (plan §H), after this record is committed, test-first. **Not authorised:** Slices 4.2–4.5, Step 5, merge, push, production migration, deployment. Completion of 4.1 does not authorise 4.2. The conditions are decisions, **not verified implementation evidence**. | The Principal, 2026-12-02: "Principal review — S-5 Step 4, Rev 2.3" and "Principal Instruction — Approve S-5 Step 4 Rev 2.3 and Execute Slice 4.1"; recorded by Session A |

### 11.271 Decision D-474 (S-5 Step 4 slice 4.1 accepted with conditions C1–C3; review dispositions)

| # | Decision | Provenance |
|---|---|---|
| D-474 | **S-5 Step 4 slice 4.1** (attestation reads; `4ebb12341`, evidence 18) **is ACCEPTED WITH CONDITIONS** on the independent read-only review `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-1-independent-review.md` (ACCEPT WITH CONDITIONS; no BLOCKER/MAJOR; F41-1 … F41-7 MINOR).<br>**Conditions, all to close before slice 4.2:**<br>• **C1 (F41-1):** a GB-4 mapping test asserting all ten item values, each distinct; a planted `referenceDate` ↔ `validationVersion` swap must turn it RED;<br>• **C2 (F41-2 … F41-6):** a dated evidence correction (12 of 14 PostgreSQL tests seed through the G6 helper; range ends unit-only; damaged-row and boundary-lock techniques; the architecture test path; the caller test; the planted-fault restoration statement), evidence 18 not rewritten;<br>• **C3 (F41-7):** the story's stale Step 4 status corrected; the other plan §I/§L records updated or their deferral to 4.5 recorded.<br>**Dispositions (the Principal, 2026-12-02):**<br>• **range ends:** unit-only testing ACCEPTED as an explicit, justified deviation from plan §G's PostgreSQL list (pure conversion arithmetic; the fixture's organ starts at day 10); PostgreSQL range-end verification is **not** claimed;<br>• **F41-5:** the checks move into `OrganisationImportBoundaryTest.php` (the name parent §10 lists) and the extra file is removed; no exception to §10;<br>• **F41-6:** the "no S-5 caller outside Organisation" test is added now, in `OrganisationImportCallerTest.php` (named in §10);<br>• **G6:** the damaged-row insert and the boundary-head lock are accepted as test-only techniques beside the helper, disclosed;<br>• **`PackageAttestationsList`** as `none()` / `consistent(list)` / `conflicting(list)` is the approved Organisation-owned representation (plan clarification; no Governance enum in the port);<br>• the other disclosed choices stand: `public static` mapping methods, unreachable `default` arms and Found-without-field guard, `history-not-kept` failing closed.<br>**The review report is committed with this record.** Slice 4.1 is **formally closed only when C1–C3 are evidenced and the Principal confirms the closure**; the original commit `4ebb12341` is not amended. **Slice 4.2 is NOT authorised**; nor are 4.3–4.5, Step 5, merge, push or production use. | The Principal, 2026-12-02: "Session A — Authorised Work Order: Slice 4.1, close independent review conditions" (decisions 1–8); recorded by Session A |

### 11.272 Decision D-475 (S-5 Step 4 slice 4.1 formally CLOSED)

| # | Decision | Provenance |
|---|---|---|
| D-475 | **S-5 Step 4 slice 4.1 (attestation reads) is formally CLOSED.**<br>**Basis:**<br>• the original independent review `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-1-independent-review.md` (ACCEPT WITH CONDITIONS; preserved with D-474);<br>• the fresh independent verification `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-1-conditions-verification.md` (C1–C3 VERIFIED WITH CONDITIONS), committed verbatim with this record.<br>**Conditions:** **C1** and **C2** independently verified as satisfied. **C3** was partly satisfied; its two remaining items are corrected in this record's commit and verified by exact-text check:<br>• **V1:** DEVELOPMENT-STATUS's S-5 "Where it stands" cell no longer says attestation reads are still to come;<br>• **V2:** the attribution of the three S-5 DEVELOPMENT-STATUS edits to commit `6cfe7b448` is recorded in the PBDIGIT-433 story.<br>**Unchanged:** D-474's dispositions and accepted deviations stay in force (range ends unit-only; G6 test-only techniques; the two §10 test names; the `none`/`consistent`/`conflicting` representation). Production code is unchanged since `4ebb12341`, which was not amended (corrections `cee20ba3e`).<br>**Limits of the evidence (not claimed beyond them):** the verification judged the C1 planted swap by reasoning and did not repeat it; the 72 Architecture-suite errors are SQLSTATE 08006 (those tests could not execute and did not pass); the 158-test Organisation PostgreSQL suite was not rerun by the verifier, and the full default suite has not run since evidence 16 (it is planned at 4.5).<br>**Observations, not conditions:**<br>• **OBS-S41-IDX (shared git index):** another session's commit `6cfe7b448` included Session A's staged edits because sessions share the main tree's index. A single occurrence, recorded as an observation only: **no EKS rule, no methodology change** (ES-006.1; methodology frozen). Mitigation: Session A stages and commits in one step (endorsed by the Principal). Reconsider only on recurrence.<br>• **O-1** (verification): hypothetical evasions of `OrganisationImportCallerTest` (namespace or group aliases, case, unscanned directories); none exists; no change authorised.<br>• **O-2** (verification): the TODO generator strips backticks; cosmetic; no fix authorised.<br>**Slice 4.2 has not started and is NOT authorised**; nor are 4.3–4.5, Step 5, merge, push or production use. | The Principal, 2026-12-02: "Session A — Authorised Instructions: V1/V2 Corrections and Slice 4.1 Closure"; recorded by Session A |

### 11.273 Decision D-476 (S-5 Step 4 slice 4.2 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-476 | **S-5 Step 4 slice 4.2 is AUTHORISED, test-first**, as plan `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` Rev 2.3 §H defines it: `PreCheckRefusal` (Domain) and `ImportPreChecks` (Application, pure, no I/O), with their unit tests; every pre-check table row, edge and order pinned; planted faults caught; the `CalendarRefusal` `cases()` exhaustiveness test (the remaining part of D-473 G4's condition). Depends on 4.1 (closed, D-475) and G7 (D-473).<br>**Not authorised:** slices 4.3–4.5 (incl. migration 500500, `RunInputs`, the command and handler, `PreCheckResult`), Step 5, merge, push, production use. Stop after 4.2 and report for review. | The Principal, 2026-12-02: "Authorise Slice 4.2 only, test-first; record as D-476"; recorded by Session A |

### 11.274 Decision D-477 (S-5 Step 4 slice 4.2 accepted with conditions)

| # | Decision | Provenance |
|---|---|---|
| D-477 | **S-5 Step 4 slice 4.2** (`PreCheckRefusal`, `ImportPreChecks`; `8ca004a28`, evidence 20) **is ACCEPTED WITH CONDITIONS** on the independent read-only review `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-2-independent-review.md` (ACCEPT WITH CONDITIONS; no BLOCKER/MAJOR), committed verbatim with this record.<br>**Conditions (OPEN at this record; closed only when their evidence is available):**<br>• **R42-1:** correct guide 11's "How to use it" snippet (unbound `$cited`, `$stored`, …);<br>• **R42-2:** a GB-4 near-equality test (trailing space or case on one field of a listed item), run GREEN against the correct code and proven by a planted `trim`/case fault in the GB-4 comparison (RED), with pre-fault and post-restoration hashes;<br>• **R42-3:** `AttestationAnswerUnexpected`'s docblock corrected to its actual use (documentation only).<br>**Observations:** R42-4 (evidence 20 §G process incident; hash-before-fault adopted as practice); **R42-5** (the cited part checked by GB-4 must be the part C-1 verified, never reconstructed or substituted — **carried into slice 4.4 as an explicit test invariant**); R42-6, R42-7 non-actionable. The evidence 20 §G limitation needs no re-run.<br>**Not authorised:** slice 4.3 (pending a separate readiness review and Principal decision), 4.4, 4.5, Step 5, merge, push, production use. | The Principal, 2026-12-02: "Principal decision D-477 — accept Slice 4.2 with conditions"; recorded by Session A |

### 11.275 Decision D-478 (S-5 slice 4.2 closed; slice 4.3 readiness recorded; 4.3 NOT authorised)

| # | Decision | Provenance |
|---|---|---|
| D-478 | **(1) S-5 Step 4 slice 4.2 is formally CLOSED.** D-477's conditions are closed on evidence 21 (`f4930dce3`), checked against each condition:<br>• **R42-1:** guide 11's snippet binds every variable before use and states the R42-5 invariant;<br>• **R42-2:** the GB-4 near-equality test is present and GREEN (6 tests); planted trim and case-fold faults turned it RED, and the pre-fault and post-restoration hashes match (`aee89408…`);<br>• **R42-3:** `AttestationAnswerUnexpected`'s docblock names both sources (`d32fd6f5…`), with the code identical once comments are stripped.<br>**This closure rests on the implementer's evidence;** the Principal ruled that no further independent review of these small corrections is needed (D-477 discussion). R42-4 and R42-5 stay as recorded (R42-5 is a slice 4.4 test invariant).<br>**(2) Slice 4.3 readiness is recorded:** the independent, read-only readiness review `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-3-readiness-review.md` found **READY WITH CONDITIONS**: no BLOCKER or MAJOR, and **no open design question** (plan Rev 2.3 suffices). It is committed with this record.<br>**Controls for any authorisation of 4.3** (conditions on implementation and verification, not redesign):<br>• **F1:** each UPDATE identity test on a running row pairs the input change with an otherwise valid transition (e.g. running → interrupted) and pins "identity never changes", so the transition rule cannot mask a broken identity rule;<br>• **F2:** each CHECK-level case runs in an explicit `beginTransaction()` → `SET LOCAL session_replication_role = replica` → one bound INSERT; an accepted row is read back before the rollback; nothing follows a refused statement; `rollBack()` sits in `finally`; never `$db->transaction(closure)`;<br>• **F3:** the regression includes the harness runs of `tests/Feature/Contexts/Platform/OrganisationMigrationsTest.php`, `MigrationApprovalPostgresTest.php` and `tests/Feature/Contexts/Governance/Organisational`, reported as passed, skipped or not executed (the default suite skips every PostgreSQL test).<br>**Observations, handled proportionately:**<br>• F4: state the exception `RunInputs` throws and which layer refuses each importer value;<br>• F5: write one `ADD COLUMN` per column;<br>• F7: the `\v` fault in a single-quoted pattern;<br>• F8: guide 09's `open()` example updated in 4.3; guide 11's stale 4.2 status corrected now (`dff3be8e4`);<br>• F10: the planted-fault split between 4.3 and 4.4 stated in the evidence;<br>• F6 and F9: noted;<br>• **F11: no length limit on run inputs. Recorded only; none is introduced without a business or technical requirement and an authorised change.**<br>**Slice 4.3 is NOT authorised by this record;** it needs a separate Principal decision. 4.4, 4.5, Step 5, merge, push and production use are not authorised. Readiness is not acceptance: the PostgreSQL behaviour (NULL combinations, constraints, regex escapes, trigger ordering and messages) still needs real proof. | The Principal, 2026-12-02: "Principal DDD Architect assessment" (close the 4.2 conditions if evidence 21 supports them; record the 4.3 readiness verdict and F1–F3; authorise 4.3 only by a separate decision); recorded by Session A |

### 11.276 Decision D-479 (S-5 Step 4 slice 4.3 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-479 | **S-5 Step 4 slice 4.3 is AUTHORISED, test-first, ONLY** as plan Rev 2.3 §D/§G/§H define it, **under D-478's controls F1–F3** (and its observations F4, F5, F7, F8 and F10, to be stated in the evidence):<br>• migration `2026_12_02_500500_add_run_inputs_to_organisation_import_runs` (G2a);<br>• `RunInputs` with `isRunInputValue`;<br>• `ImportRunStore::open` / `ImportRunLifecycle::open` taking `RunInputs`, with the listed production edits and the S5S3F-6 one-argument fix (G2b);<br>• the permitted Step 3 test edits;<br>• the legacy-row test, the [PHP] and [CHECK] character matrix, and trigger tests pinned to P0001 plus message;<br>• the 4.3 planted faults;<br>• **real-PostgreSQL RED/GREEN proof, which is mandatory.**<br>**Stop conditions** (plan §H) stand, including any PostgreSQL contradiction of the ARE-escape reading or of the trigger/constraint ordering: back to the Principal, never a weakened test.<br>**Stop after 4.3 for an independent review.** Not authorised: 4.4 (command, handler, `PreCheckResult`), 4.5, Step 5, merge, push, production migration or use. | The Principal, 2026-12-02: "Authorise Slice 4.3 only as D-479, under D-478's controls F1–F3; stop after 4.3 for independent review"; recorded by Session A |

### 11.277 Decision D-480 (S-5 Step 4 slice 4.3 accepted with conditions; remediation authorised)

| # | Decision | Provenance |
|---|---|---|
| D-480 | **S-5 Step 4 slice 4.3** (run inputs, migration 500500; `3b30d0fdf`, evidence 22) **is ACCEPTED WITH CONDITIONS** on the independent read-only review `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-3-independent-review.md` (no BLOCKER or MAJOR; no code, migration or test defect), committed verbatim with this record.<br>**Conditions (OPEN):**<br>• **R43-1:** evidence correction of planted fault M2's mechanism;<br>• **R43-2:** `RunInputs`' exception message corrected. **A message-text change to production code is authorised:** no change to the rule, the value matrix or the exception class;<br>• **R43-3:** guide 09's closure example made executable.<br>**Also authorised now:**<br>• the evidence corrections O-1 (`ActorId` also refuses `"0"`), O-4 (P1 kept the NUL clause) and O-5 (errors and failures kept apart);<br>• **O-3:** three per-column CHECK tests (only one column whitespace-only), each proven by a planted removal of that column's regex term (hash before and after). Test-only; the production predicate and migration 500500 are not changed;<br>• a regression rerun including the three F3 suites;<br>• evidence 23 (evidence 22 is preserved).<br>O-2 is an observation; O-6 (the full default suite) is deferred to 4.5.<br>**The conditions close only after a fresh independent verification and a separate Principal decision (D-481 envisaged).** **Slice 4.4 is NOT authorised** (a separate decision, D-482 envisaged); nor are merge, push or production use. | The Principal, 2026-12-02: "Principal Commission — PublicDigit PBDIGIT-433, S-5 Step 4 Slice 4.3 Remediation and Closure"; recorded by Session A |

### 11.278 Decision D-481 (S-5 Step 4 slice 4.3 accepted and closed)

| # | Decision | Provenance |
|---|---|---|
| D-481 | **S-5 Step 4 slice 4.3** (run inputs: migration 500500, `RunInputs`, `open(…, RunInputs)`; `3b30d0fdf`, evidence 22) **is ACCEPTED, and conditions R43-1, R43-2 and R43-3 (D-480) are CLOSED.**<br>**Basis:**<br>• the remediation `14d905870` (evidence 23);<br>• the fresh, independent, read-only verification `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-3-remediation-verification.md` — **ACCEPT**, with no BLOCKER, MAJOR or MINOR, and observations OBS-1 to OBS-3 needing no action. It reran every authorised suite (unit; architecture files; PostgreSQL run-inputs 27, Step 3 lock 29/108, Organisation 185, and the F3 suites 6/17/105, all passed) and found migration 500500 byte-identical to `3b30d0fdf`. It is committed verbatim with this record.<br>**Limits of the evidence (not claimed beyond them):**<br>• the historical RED outputs and planted faults Q1–Q3 are recorded, judged by the verifier by reasoning and not repeated;<br>• the full Architecture suite was not rerun by the verifier (last recorded: 0 failures, 72 × 08006 could not execute);<br>• the full default suite is a slice 4.5 requirement (O-6).<br>**Still in force:** D-478's controls and observations; R42-5 (a slice 4.4 test invariant); O-2 as an observation.<br>**Slice 4.4 is NOT authorised** (a separate decision, D-482 envisaged); nor are 4.5, Step 5, merge, push or production use. | The Principal, 2026-12-02: "Record D-481: accept Slice 4.3 and close R43-1–R43-3; commit the verification report. Slice 4.4 not yet authorised."; recorded by Session A |

### 11.279 Decision D-482 (S-5 Step 4 slice 4.4 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-482 | **S-5 Step 4 slice 4.4 ONLY is AUTHORISED, test-first,** under plan Rev 2.3 and D-478's controls:<br>• the `ExecuteAttestedImport` command, validated **before any lock** (package id through `RegisterPackage::isPackageId`; run inputs through `RunInputs`);<br>• its handler, in the plan's §C order: `underLock` (stale runs marked) → `ImportStore::find` (`package-unknown` unrecorded; an integrity failure from `find` only → recorded `package-integrity`; an unparseable stored reference date → recorded `package-integrity`) → C-1 → GB-4 → `today` read once → dates. The first refusal stops it and is recorded through `protect` with `RunInputs`; a pass returns `pre-checks-passed` and opens **no** run; exceptions propagate;<br>• `PreCheckResult`;<br>• `RegisterPackage::isPackageId` (`public static` over the existing constant; no behaviour change);<br>• the plan §G handler and end-to-end tests and the slice 4.4 planted faults.<br>**R42-5 is a mandatory test invariant for BOTH hand-offs:** the part given to the GB-4 check AND to the date check is the exact `AttestedPart` the C-1 read returned; never reconstructed, re-read or substituted.<br>No automatic retry is added. Lock ordering, transactions and release are unchanged.<br>**Stop after 4.4 for an independent review.** **Not authorised:** 4.5, Step 5, merge, push, production use. | The Principal, 2026-12-02: "Record D-482: Authorise Slice 4.4 only — ExecuteAttestedImport command, handler, PreCheckResult and RegisterPackage::isPackageId — test-first under plan Rev 2.3 and D-478 controls; R42-5 is a mandatory test invariant for both the GB-4 and the date hand-off; stop after 4.4 for independent review. 4.5, Step 5, merge, push and production use remain unauthorised."; recorded by Session A |

### 11.280 Decision D-483 (S-5 Step 4 slice 4.4 accepted with conditions)

| # | Decision | Provenance |
|---|---|---|
| D-483 | **S-5 Step 4 slice 4.4** (`ExecuteAttestedImport`, its handler, `PreCheckResult`, `RegisterPackage::isPackageId`; `930cfc2d2`, evidence 24) **is ACCEPTED WITH CONDITIONS** on the independent read-only review `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-4-independent-review.md` (ACCEPT WITH CONDITIONS; no BLOCKER/MAJOR; production code matches plan §C, D-482 and R42-5; every rerun reproduced), committed verbatim with this record.<br>**Conditions (OPEN at this record), to be closed NOW:**<br>• **F-1:** three PostgreSQL end-to-end refusal tests through the production wiring — `attestation-unavailable` (busy knowledge boundary), `attestation-unreadable` (an unreadable stored attestation) and `reference-date-in-future` (a package with a future reference date), each reading the recorded row and its inputs from the table. Tests only;<br>• **F-2:** evidence 25 stating each planted fault K1–K10's exact code change (no replanting).<br>**Also authorised:** O-6 (guide 11's "How to use" snippet binds `$organisation`) and O-7 (the stale "→ slices 4.3–4.5 →" fragment in DEVELOPMENT-STATUS). O-1 … O-5 stay observations (O-2, the dropped release outcome, is noted for the Step 5 report).<br>**Slice 4.5 is NOT authorised**; nor are Step 5, merge, push or production use. | The Principal, 2026-12-02: "Record D-483: accept Slice 4.4 with conditions F-1 (three PostgreSQL refusal tests, now) and F-2 (evidence 25 with the exact fault changes); fix O-6 and O-7; commit the review report. Slice 4.5 not authorised."; recorded by Session A |

### 11.281 Decision D-484 (S-5 Step 4 slice 4.4 accepted and closed)

| # | Decision | Provenance |
|---|---|---|
| D-484 | **ACCEPT. S-5 Step 4 slice 4.4** (`ExecuteAttestedImport`, its handler, `PreCheckResult`, `RegisterPackage::isPackageId`; `930cfc2d2`, evidence 24) **is CLOSED, together with D-483's conditions F-1 and F-2.**<br>**Confirmed:**<br>• **F-1:** the three required PostgreSQL refusal tests (`attestation-unavailable`, `attestation-unreadable`, `reference-date-in-future`) are implemented (`3a86e4116`) and independently verified;<br>• **F-2:** the K1–K10 evidence (evidence 25) is accepted, subject to the documented evidence limitation OBS-1 below;<br>• **O-6** (guide 11's example) and **O-7** (the stale DEVELOPMENT-STATUS fragment, records commit `ff0026e88`) are complete, as the verification report confirms.<br>**Basis:** the fresh, independent, read-only verification `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step4-slice4-4-remediation-verification.md` — **ACCEPT**; no BLOCKER, MAJOR or MINOR; two observations. It confirmed that the remediation `930cfc2d2..3a86e4116` changed four files and no production code, and that the production hashes equal evidence 24's. **Its reruns** (harness, PostgreSQL 15.19, commit `3a86e4116`): `ExecuteAttestedImportPostgresTest` 13 tests / 90 assertions; `tests/Feature/Contexts/Organisation` 198 / 757; `ExecuteAttestedImportHandlerTest` (unit) 19 / 103. All passed; no failures, errors or skips. The report is accepted and committed verbatim with this record.<br>**Limits of the evidence (not claimed beyond them):** the verifier replanted no faults. It judged K1–K10 by reasoning against the committed code. The full default suite and the full Architecture suite were not rerun (a slice 4.5 requirement).<br>**OBS-1 (evidence-record completeness; not a defect):**<br>• the fault log records one handler-test failure for K2;<br>• the command test (`ExecuteAttestedImportTest`) was not run, or not reported, for K2;<br>• removing the constructor check would be expected to fail that test's 7 malformed-id cases, as under K1. **This is an inference, not an observed or independently rerun result;**<br>• no fault was replanted, by Session A or the verifier. No defect in the committed implementation is identified.<br>**OBS-2 (cosmetic):** DEVELOPMENT-STATUS's S-5 row read "4.5 not authorised → slice 4.5 (close-out) → Step 5", which is redundant but not contradictory. It does not affect closure. The D-484 status update rewrites that same row.<br>**Still in force:** D-478's controls; O-1 … O-5 of D-483 as observations (O-2 is noted for the Step 5 report).<br>**NOT authorised:** slice 4.5 (a separate Principal decision); Step 5 implementation or execution; production migration; production import execution; merge; push; any production deployment or sending of data. No repository-wide architecture audit is a condition of this decision. | The Principal, 2026-12-03 (explicit approval): "Scope A — PublicDigit S-5. Record D-484: close Slice 4.4 and conditions F-1 and F-2; confirm O-6 and O-7 as completed; commit the independent verification report with the closure record; and document OBS-1 and OBS-2 with their evidence limitations. Slice 4.5 is not yet authorised. Step 5 and production execution remain unauthorised. Do not conduct a repository-wide architecture audit as a prerequisite for D-484."; recorded by Session A |

### 11.282 Decision D-485 (S-5 Step 4 slice 4.5 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-485 | **S-5 Step 4 slice 4.5 ONLY (the Step 4 close-out) is AUTHORISED, test-first,** under plan Rev 2.3 §H (4.5: "evidence, guide 11, records"; depends on 4.1–4.4 and G7; acceptance "regression by name; independent review") and §I. Scope:<br>• **regression by name:** Organisation unit; the Architecture suite; Import and Organisation PostgreSQL through the isolated harness; and **the full default suite once**, its failure names compared with the recorded baseline. Every 08006 and every failure is counted by name and never called "passed";<br>• **a consolidated audit of slices 4.1–4.4**, from the records: commits, decisions, RED/GREEN, the planted-fault families with a production-hash audit, an architecture audit of Step 4's boundaries with evidence, and the carried observations. No fault is replanted;<br>• **close-out evidence 26**, guide 11 and the index, and the records consolidation (story, plan, DEVELOPMENT-STATUS, roadmap, TODO, CONTEXT, session log).<br>**No production code change is expected.** "Test-first" here means that the regression runs come before any close-out claim. A defect found would be a stop condition: it is reported to the Principal, never fixed inside 4.5.<br>**Stop after 4.5** for the independent review of Step 4 as a whole and the Principal's acceptance of Step 4.<br>**Not authorised:** Step 5 (its own plan and approval), production migration, production import execution, merge, push, deployment and production data. | The Principal, 2026-12-03: "Authorise Slice 4.5 only, test-first; record as D-485"; recorded by Session A |

### 11.283 Decision D-486 (S-5 Step 4 accepted as a whole, with condition M-1)

| # | Decision | Provenance |
|---|---|---|
| D-486 | **S-5 Step 4 as a whole (slices 4.1–4.5; worktree `c333484d0`) is ACCEPTED WITH CONDITION M-1.** It gives attestation reads, pure pre-checks, run inputs (migration 500500), and the command and handler up to `pre-checks-passed` or a recorded refusal.<br>**Basis:** the fresh, independent, read-only review `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step4-as-a-whole-independent-review.md` — **ACCEPT WITH CONDITIONS**; no BLOCKER or MAJOR. It found:<br>• conformance to plan Rev 2.3 and to G1–G7, with no undisclosed deviation;<br>• that the business rules hold;<br>• that the boundaries hold: the Governance adapter is "a genuine translating anti-corruption layer"; no `gov_` table; no outside caller;<br>• that migration 500500 is correct;<br>• that its reruns reproduce unit 569/1225, Architecture 0 failures (72 × 08006 not run) and Organisation PostgreSQL 198/757.<br>The report is committed verbatim with this record.<br>**Condition M-1 (OPEN at this record):** the story's Step 4 checklist still reads "Slices 4.4–4.5 (not authorised)", and evidence 26 §H overstated the consistency check. To be closed by:<br>• correcting the checklist;<br>• evidence 27, which corrects evidence 26 §H without rewriting it.<br>**Limits of the evidence:** the reviewer did not rerun the full default suite (evidence 26's 815/15-by-name is Session A's run only). Historical RED runs were not replayed. No fault was replanted.<br>**Observations recorded, not conditions:**<br>• O-1: most recorded hashes are prefixes; "match" means prefix match;<br>• O-2: stale header and date texts;<br>• O-3: the concurrent case is same-session;<br>• O-4: C-1 Found with GB-4 None gives non-retryable `conflicting-attestations`; the Step 5 report should not word it as a genuine conflict.<br>**For the Step 5 plan:** the review's Q8 list — O-2 of D-483 (the dropped release outcome), the G6 fixture redecision, S4R-12, the same-lock handover, `today` per intent, and "found is not authority" / C-2.<br>**NOT authorised:** Step 5, including drafting its plan (a separate decision); production migration; production import execution; merge; push; deployment; production data. | The Principal, 2026-12-03: "Record D-486: accept Step 4 with condition M-1"; recorded by Session A |

### 11.284 Decision D-487 (S-5 Step 4 condition M-1 closed; Step 4 accepted and closed)

| # | Decision | Provenance |
|---|---|---|
| D-487 | **Condition M-1 (D-486) is CLOSED. S-5 Step 4 as a whole (slices 4.1–4.5; worktree `c333484d0`) is ACCEPTED AND CLOSED.**<br>**Basis:** Session A's correction, accepted by the Principal without a further verification:<br>• the story's Step 4 checklist now has checked 4.4 and 4.5 entries matching its status header (main tree `d233c02b2`);<br>• evidence 27 (worktree `1e022413d`) corrects evidence 26 §H, which had overstated the consistency check, and restates §E as prefix matches (17 files match a 16-hex prefix, 2 the full hash), recording the full hashes of the 19 Step 4 production files at `c333484d0`. Evidence 26 is not rewritten.<br>**Limits of the evidence (not claimed beyond them):** M-1 was a records correction only; no test was rerun for it. The full default suite (815; the 15 baseline failures identical by name) remains Session A's run only (D-486).<br>**Still in force, as observations:** D-486 O-1 … O-4; D-483 O-2 (the dropped release outcome) carried to the Step 5 plan.<br>**NOT authorised by this record:** Step 5 implementation; production migration; production import execution; merge; push; deployment; production data. | The Principal, 2026-12-03: "Close M-1 (D-487)."; recorded by Session A |

### 11.285 Decision D-488 (S-5 Step 5 plan drafting authorised; plan only)

| # | Decision | Provenance |
|---|---|---|
| D-488 | **Drafting the S-5 Step 5 EP-01 plan ONLY is AUTHORISED** (parent plan Rev 2.1 §13 step 5: execution steps a–d with the mapping tables, the write-ahead intents and the cumulative report).<br>**The plan must carry the Q8 items of the Step 4 review** (D-486):<br>• O-2 of D-483 (`LockedRun::$release` dropped by the handler);<br>• the G6 fixture redecision (C-2 depends on how the competence evaluation was produced);<br>• S4R-12 (run inputs are not readable through the port);<br>• the same-lock handover (the private pre-check path is extended, not wrapped; the first write is `open(Running, inputs)` through `protect`; `ImportLockLost` means nothing executes);<br>• `today` per intent (Q-S5-6 (d));<br>• "found is not authority" / C-2;<br>• D-486 O-4 (C-1 Found with GB-4 None worded as not a genuine conflict);<br>• the carried items (PBDIGIT-439, S5S3-13, the assertion-count variance, the repeated id pattern);<br>• D-486 O-1 (full hashes from Step 5 on) as a recommendation for the Principal.<br>**Plan only:** the plan is a CANDIDATE; it goes to an independent review and then to the Principal's approval. **No implementation, no test, no migration and no production change are authorised.** Not authorised: Step 5 implementation, production migration, production import execution, merge, push, deployment, production data. | The Principal, 2026-12-03: "Authorise drafting the Step 5 plan only (EP-01), carrying the review's Q8 items; no implementation."; recorded by Session A |

### 11.286 Decision D-489 (S-5 Step 5 plan gates S5G-1 … S5G-9 and questions Q-A … Q-E; the end-to-end proof; commit authority; MEM-12 planning)

| # | Decision | Provenance |
|---|---|---|
| D-489 | **The Principal accepts the D-489 draft's recommendations in full** (draft `docs/publicdigit/reviews/2026-12-03-pbdigit433-d489-draft-principal-decisions.md`, from the independent review `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-plan-independent-review.md`, ACCEPT WITH CONDITIONS).<br>**(1) S-5 Step 5 gates:**<br>• **S5G-1:** the Membership published-language confirmation (+5: `RecordAttestedMembership`, `RecordAttestedMembershipHandler`, `CommandOutcome`, `ApplicationRefusal`, `AttestedCitation`; `RefusalReason` not listed) is accepted.<br>• **S5G-2: option (c).** The single `today` established by the pre-check is passed explicitly to execution and used for every new intent created in that run. Kept intents keep their original date on later retries. This is the reading of D-457 Q-S5-6 (d) and parent plan §6.4; D-457's text is not rewritten. The Step 4 plan §C (lines 199, 233) is read as forbidding only implicit reuse, by a dated clarification.<br>• **S5G-3:** the lock-release result is surfaced in the call result only. It is not persisted, not in the cumulative report, and never affects run state or counts.<br>• **S5G-4: option (a′).** The existing Step 4 fixture plus a real C-2 authority check, with S-4 resolved through its routed container wiring. **Stop** if the test harness cannot hold the routed Membership ledger. The test-supplied competence evaluation is disclosed.<br>• **S5G-5:** the migration 500600 design is accepted **conditionally on S5R-7**. Its PostgreSQL behaviour stays unverified until slice 5.1's RED tests.<br>• **S5G-6:** both tripwires are accepted (`AttestedMembershipRecorder` has exactly one consumer, the executor; the executor names no Identity type), in `OrganisationImportBoundaryTest` and `OrganisationImportCallerTest`, excluding the adapter and the provider binding from "consumer".<br>• **S5G-7:** accepted **subject to a complete affected-file and test list**, including `PreCheckResult`, `ExecuteAttestedImportPostgresTest.php`, the S5G-6 tests and the Step 4 test edits.<br>• **S5G-8:** full SHA-256 evidence, including before and after every planted fault.<br>• **S5G-9:** an independent review after each slice 5.1–5.5, and a review of Step 5 as a whole after slice 5.6.<br>**(2) Questions:**<br>• **Q-A:** D-473 G3 ("a passing pre-check creates no running run") was Step 4-scoped and **is superseded for Step 5** by parent §6.2: a passing pre-check opens a `running` run, through `protect`, before any row executes. The unit (`ExecuteAttestedImportHandlerTest.php:273-279`) and PostgreSQL (`ExecuteAttestedImportPostgresTest.php:104-111`) assertions are inverted in slice 5.4. D-473 and the Step 4 evidence are not rewritten.<br>• **Q-B:** D-486 O-2 (the stale header and date texts) is **closed as historical**; the approved text is not rewritten.<br>• **Q-C:** committing the independent review report is authorised.<br>• **Q-D:** the Step 5 plan Rev 1.1 is authorised as a **text-only** revision, with a finding-to-disposition traceability table and its diff.<br>• **Q-E:** committing this record and Rev 1.1 is authorised.<br>**(3) The end-to-end proof of the minimum capability** starts with an **attested register import**, not an application journey: founded organisation → attested register imported (S-5) → in-force members (Membership standing) → Newsletter R1 (authorised editor, eligible audience) → an eligible member reads and posts in the root Forum. The Newsletter proof is against the synthetic pilot; **no real sending is authorised**. PBDIGIT-402 (the application journey), geographical expansion and elections stay outside it.<br>**(4) Commit authority:** an explicitly authorised implementation or documentation slice includes committing **its own** files: exact paths, no unrelated staging, commands and hashes reported. No push, merge, deployment, production migration or real sending.<br>**(5) MEM-12:** **tactical planning only** is authorised, in parallel with S-5, without touching S-5 files or interfering with the Step 5 review. It is limited to the Membership standing read Communication and Deliberation need: standing at a specified point in time, organisation isolation, one authoritative Membership source, no second Membership authority, and the evidence and acceptance criteria for A-9.<br>**Not authorised:** Step 5 implementation (slice 5.1 needs Rev 1.1's independent check, its approval and a separate go); MEM-12 implementation; production migration; production import; merge; push; deployment; real newsletter sending. **The conditions S5R-1 … S5R-16 must be traceable in Rev 1.1. Accepting the recommendations does not show that PostgreSQL behaviour or implementation correctness has been demonstrated.** | The Principal, 2026-12-03 ("Principal decision — D-489 and minimum-capability critical path": "I accept the proposed D-489 recommendations in full, with the explicit dispositions below"); recorded by Session A |

### 11.287 Decision D-490 (S-5 Step 5 plan Rev 1.2/1.3 decisions; MEM-12 Rev 2/2.1 decisions; INV-K ownership; routed C2 read-only evidence)

| # | Decision | Provenance |
|---|---|---|
| D-490 | **The Principal's decisions of 2026-12-03 on the S-5 Step 5 plan and the MEM-12 plan.** Documentation only.<br>**(1) S-5 Step 5:**<br>• On the Rev 1.1 focused check (`docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-plan-rev1-1-focused-check.md`): Rev 1.2 authorised, text only (F11-1 … F11-10). **The additional Step 4 test and helper edits fall under S5G-7** (a complete affected-file list) and **do not extend Q-A**; Q-A remains the decision superseding G3. Rev 1.2: `a6e2a754b`.<br>• On the Rev 1.2 focused check (`…-rev1-2-focused-check.md`, ACCEPT WITH CORRECTIONS): **Rev 1.3 authorised, text only** (F12-1 … F12-8). **Accepted:** the broader `outcome-unknown` trigger (a kept intent not referenced by the latest result, including when a later run waits at step a or b); **one** `end(failed, own-store-failure)` attempt after a failed final run-end write. **A lost lock is never treated as an ordinary store failure**, and no further state transition follows it. `unexpected-exception` covers any other non-transient exception, including the import executor's own code. The reason vocabulary is unchanged; the `reason` CHECK is format-only. Rev 1.3: `fbe0c1c84`.<br>**(2) MEM-12:**<br>• On the Rev 1 review (`…/2026-12-03-mem12-standing-read-plan-independent-review.md`, REVISE): Rev 2 authorised, text only. C1 intake is not proof of completeness; the CR-01 asOf/τ semantics are reused; **PBDIGIT-398 is the canonical guard proposal, with Organisation's exception narrowed to the specific authorised adapter path** (least privilege); B0's isolation evidence is retargeted with planted faults; **M-1 waits until S-5 has completed** (D-442 Q-N1); M-2 and M-3 are deferred; A-9 requires an authorised, testable read-side contract, not a screen; the legacy `members` table, `App\Models\Member`, and Organisation's member number or capacity are not Membership standing; the send-time τ is deferred to S-7. **PQ-1** (standing reaches Communication and Deliberation only through K-4), **PQ-2** (no option until the completeness invariant is explicit), **PQ-3** (deferred to K-4), **PQ-4** (a confirmation of the accepted organisation-local date rule), **PQ-5** (option (c)), **PQ-6** (through PBDIGIT-398), **PQ-7** (PBDIGIT-429 not reopened), **PQ-8** (A-9 shared by MEM-12 and K-4; S-7 re-proves). Rev 2: `f10d20624`.<br>• On the Rev 2 review (`…/2026-12-03-mem12-standing-read-plan-rev2-independent-review.md`, ACCEPT WITH CONDITIONS): **Rev 2.1 authorised, text only** (M2R-1 … M2R-11). **INV-K** ("every Membership holder of O has an Organisation person record carrying R") is **owned by Organisation for both establishment and preservation**: no later Organisation action may silently remove, erase, merge or detach a holder's R. The earlier PQ-1/4/5/6/7 decisions are preserved, not reopened. **A routed, planted-fault read-only check is added to M-1** (B0 T-7 covered only non-routed calls). M1-T1 is dropped; B0 T-4 and T-5 are reused with planted faults; M1-T6 is routed only; M1-T4 kept. A one-line pointer to the least-privilege decision is added to PBDIGIT-398. Rev 2.1: `1f088a8d1`.<br>**(3) Records:** the four review reports are committed separately.<br>**Limits:** INV-K is stated, not proven; no PostgreSQL behaviour and no implementation correctness is demonstrated by any of these plans.<br>**NOT authorised:** S-5 slice 5.1 or any slice (each needs the plan's approval and its own go); MEM-12 implementation; Newsletter or Forum implementation; guard implementation; production migration; real imports; real newsletter sending; push; merge; deployment. | The Principal, 2026-12-03 ("Principal Architecture Review — 3 December 2026" and "PublicDigit — Principal Instructions: S-5 Rev 1.3, MEM-12 Rev 2.1 and D-490"); recorded by Session A |

### 11.288 Decision D-491 (S-5 Step 5 plan approved; slice 5.1 authorised; MEM-12 Rev 2.4 and M1-T6 option A; MP:35)

| # | Decision | Provenance |
|---|---|---|
| D-491 | **The Principal's decisions of 2026-12-03 closing the S-5 Step 5 and MEM-12 correction cycle.**<br>**(1) S-5 Step 5:**<br>• The plan `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md` **Rev 1.4.1 (`779e0559f`) is APPROVED**. Its short check returned ACCEPT; the observations F15-1 and F15-2 do not block it.<br>• **Slice 5.1 ONLY is AUTHORISED for implementation**, test-first: the row store (`RowIntent`, `RowResult`, `RowWaitingReason`, `RunFailureReason`, the `ImportRowStore` port, `PostgresImportRowStore`, `RoutedImportRowStore`, the provider binding) and migration 500600, as §C, §D, §G, §H and §I specify. An authorised slice commits its own files (D-489 (4)).<br>• **Confirmed from the D-491 draft:** P-1 (a lock lost during any `end(failed)` attempt throws a new `ImportLockLost` with the original as `previous` and the secondary's message carried; never `ImportRunEndFailed`; no further transition); P-2 (Rev 1.4, 1.4.1, 2.2 and 2.3 as text-only corrections).<br>**(2) MEM-12** (`docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md`):<br>• **Rev 2.4 authorised**, text only (M23R-1, M23R-2), **with no further review**; Rev 2.4 (`ddbbabe4b`) is the approved plan. **M-1 is NOT authorised:** it waits until S-5 Steps 5–9 are completed and accepted (D-442 Q-N1).<br>• **M1-T6: option A — a NEW decision that changes D-490's M1-T6 direction** (it is not attributed to D-490): no separate M1-T6 test; the fault "organisation check removed" (`CoverageKnownAt::answer`) is planted against the existing B0 T-4, all production bindings real, with RED at `MembershipThroughRoutingTest.php`:660, and the faulted file restored with its full SHA-256 verified.<br>• **Confirmed from the D-491 draft:** P-3 (M1-T8: no Membership fact, membership, command or C1 change; only `closed_through` advances; valid while the closer uses `NoDueScheduledResignations`); P-4 (the B0 T-4 fault in `findByHolder`, opening A's database explicitly, with the Rev 2.4 guard; RED at `:653` in the B iteration); P-6 (M1-T8 in `MembershipThroughRoutingTest.php`, no support file); P-7 (the INV-K inventories; INV-K expected to hold, not proven); P-8 (M1-T8's positive GREEN evidence).<br>**(3) MP:35:** **A-9's owner is MEM-12 + K-4.** MEM-12 delivers Membership's authoritative standing read; Organisation's K-4 delivers the consumer-facing composition and contract; S-7 re-proves the consumer journey. Recorded in the master plan.<br>**(4) Records:** the four short-check reports are committed (`92296a018`, `5f00c036b`, `6a938d2d3`, `b1a96b0e0`).<br>**Limits:** a plan's approval is not evidence that its implementation works; INV-K is not proven; no PostgreSQL behaviour of migration 500600 is demonstrated by this record.<br>**NOT authorised:** S-5 slices 5.2–5.6 and Steps 6–9; MEM-12 M-1; K-4; PBDIGIT-398 guards; Newsletter; Forum; production migration or data; real imports; real newsletter sending; push; merge; deployment. | The Principal, 2026-12-03, in the decision dialog: "Approve + go for 5.1" (approve Rev 1.4.1 and authorise slice 5.1 only); "Rev 2.4 + option A" (text-only Rev 2.4; M1-T6 option A, recorded as a new decision); "Record D-491 + accept MP:35" ("Record D-491 as drafted with today's answers; record A-9's owner as MEM-12 + K-4"); "Commit all four". Confirmed in "PublicDigit — Principal Execution Order" (2026-12-03). Recorded by Session A |

### 11.289 Decision D-492 (S-5 slice 5.1 accepted with conditions R51-1/R51-2; a test-only follow-up authorised)

| # | Decision | Provenance |
|---|---|---|
| D-492 | **The Principal's decision of 2026-12-03 on S-5 Step 5 slice 5.1** (worktree `249dc48c1`, evidence 28; independent review `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-slice5-1-independent-review.md`: ACCEPT WITH CONDITIONS).<br>**(1)** Slice 5.1 is **ACCEPTED WITH CONDITIONS R51-1 and R51-2.**<br>**(2)** A **test-only follow-up inside slice 5.1's own files** is AUTHORISED:<br>• **R51-1:** PostgreSQL cases where a release is combined with another change (a text column; `initial_term_until` NULL → value and value → NULL; `run_id` or `frozen_at`), each refused with P0001 and the trigger message; the planted fault "remove `OR kept <> OLD`" with full hashes;<br>• **R51-2:** a new evidence 29 corrects evidence 28 §B.3 (evidence 28 is not rewritten); `SHA256SUMS` updated;<br>• **R51-3:** the run trigger's own message on `TRUNCATE org_import_runs CASCADE` pinned in the NEW `PostgresImportRowStoreTest`; the accepted `PostgresImportRunLockTest` is not edited again;<br>• **R51-4:** the database-failure case asserts `ImportStoreUnavailable`;<br>• **R51-10:** one guide line on `RowIntent` holding plain strings (Domain cannot depend on the Application's `ImportIdentifiers`).<br>**(3)** No production change. R51-5 … R51-9 stay recorded observations for slices 5.3 and 5.5. Closing slice 5.1 after the follow-up remains the Principal's decision. Slices 5.2–5.6 remain NOT authorised; no merge, push or production use. | the Principal, 2026-12-03 (AskUserQuestion: "Accept + authorise fix"; "Commit it" for the review report) |

### 11.290 Decision D-493 (the recorder-fingerprint reading ratified; S-5 slice 5.1 closed)

| # | Decision | Provenance |
|---|---|---|
| D-493 | **The Principal's decision of 2026-12-03 closing S-5 Step 5 slice 5.1** (verification of the D-492 follow-up: `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-slice5-1-d492-follow-up-verification.md`, VERIFIED WITH OBSERVATIONS).<br>**(1) Ratified, as a clarification of plan Rev 1.4.1 §D (V51-2):** the `^sha256:[0-9a-f]{64}$` CHECK applies to the intent's two **citation** fingerprints (`package_fingerprint`, `snapshot_fingerprint`); the **recorder** fingerprint is S-4's own command fingerprint as §C.3 defines it (`<label>:<64 lowercase hex>`, S-4 source `RecordAttestedMembership.php:44`: `record-attested:` + sha256 hex), checked as `^[a-z][a-z-]*:[0-9a-f]{64}$` in `RowIntent` and in the migration CHECK `org_import_row_intents_recorder_fingerprint`. §D's approved text is not rewritten; this decision governs its reading.<br>**(2) Slice 5.1 is CLOSED** (worktree `249dc48c1` + follow-up `8f6307b8d`; evidence 28, 29).<br>**(3) Noted:** V51-1 — the F6 faulted-file hash `7f6d3da0…1576` reproduces from the exact two-line change (line 107 of the migration replaced by `IF OLD.released_at IS NOT NULL OR NEW.released_at IS NULL` and, on the next line indented 19 spaces, `OR ROW(kept.person_ref, kept.initial_term_until, kept.run_id, kept.frozen_at) <> ROW(OLD.person_ref, OLD.initial_term_until, OLD.run_id, OLD.frozen_at) THEN`), reproduced by Session A in a scratch copy on 2026-12-03; evidence 29 had shown it on one line. V51-3 — the recorder CHECK accepts any `<label>:`; an optional tightening to `record-attested:` in a later authorised slice. V51-4 — R51-5 … R51-9 are to be named in the slice 5.3 and 5.5 plans (R51-9 also at 5.2).<br>**(4)** No code change. **Slice 5.2 is NOT authorised by this decision** (the Principal: "Not yet"); slices 5.3–5.6, merge, push and production use remain NOT authorised. | the Principal, 2026-12-03 (AskUserQuestion: "Ratify + close"; "Commit it"; slice 5.2 "Not yet") |

### 11.291 Decision D-494 (S-5 slice 5.2 authorised; the recorder fingerprint signature read with the organisation; R51-9 at 5.3 only)

| # | Decision | Provenance |
|---|---|---|
| D-494 | **The Principal's decisions of 2026-12-03 on the S-5 slice 5.2 preparation** (plan Rev 1.4.1, "Slice 5.2 preparation" notes, `5a71cb1fb`).<br>**(1) Ratified, as a clarification of plan §C.4:** the recorder port's fingerprint method is read as **`fingerprintOf(TenantId, RowIntent): string`** (the same parameters as `record(TenantId, RowIntent)`), because S-4's `RecordAttestedMembership::fingerprint()` hashes every command field including `tenantId` (`RecordAttestedMembership.php:40-44`). The adapter never reads the routed organisation implicitly. §C.4's text is not rewritten; this decision governs its reading.<br>**(2) R51-9 (the form of entry E) is handled at slice 5.3 only:** E is Organisation's S-3 `PersonEntry`, which the recorder never receives; at 5.3 the executor writes E from a `PersonEntry` value, pinned by a 5.3 test. No new migration.<br>**(3) Slice 5.2 ONLY is AUTHORISED**, test-first, within plan §H (new: `Ports/AttestedMembershipRecorder`, `Ports/RecorderAnswer`, `Infrastructure/Import/MembershipAttestedMembershipRecorder`; edited: `OrganisationServiceProvider`; tests: the unit and PostgreSQL recorder tests; `baselines/published-language.json` +5 per S5G-1; `MembershipAttestedRecordingCallerTest` admits the adapter). No Membership, Governance or Identity production change. Stop after the slice for its independent review. Slices 5.3–5.6, merge, push and production use remain NOT authorised. V51-3 is not part of 5.2. | the Principal, 2026-12-03 (AskUserQuestion: "5.3 only"; "Ratify"; "GO for S-5 slice 5.2") |

### 11.292 Decision D-495 (S-5 slice 5.2: the R5 ledger-isolation guard admits the recorder adapter, one exact file)

| # | Decision | Provenance |
|---|---|---|
| D-495 | **The Principal's decision of 2026-12-03 on a stop condition met in S-5 slice 5.2.** The accepted guard `tests/Architecture/MembershipLedgerIsolationTest.php` (R5, PBDIGIT-271: Election-only eligibility never consults the Membership ledger) forbids any code outside Membership from naming `Membership\Application\Organisational` or `Membership\Domain\Organisational`, where S-4's published types (S5G-1) live; the recorder adapter therefore failed it. Plan Rev 1.4.1 §H did not list this test.<br>**(1)** Its `ALLOWLIST` admits **exactly one file**, `app/Contexts/Organisation/Infrastructure/Import/MembershipAttestedMembershipRecorder.php` (the guard's own convention: one exact file per change, never a pattern), as a **disclosed §H extension**. Reason: it is the Organisation → Membership **write** path through Membership's published S-4, not Election eligibility; the ArchitectureRatchet A-3 rule still limits the file to the published-language types.<br>**(2) Condition:** when PBDIGIT-398 builds the per-file, per-symbol allowance in `MembershipSourceScan` (MEM-12 plan Rev 2.4, R2), it **replaces** this file-level exemption.<br>**(3)** No other guard is changed; slice 5.2 otherwise stays within §H and D-494. | the Principal, 2026-12-03 (AskUserQuestion: "A: exact-file allowlist") |

### 11.293 Decision D-496 (K-1: each row of this record governs at the status it states)

| # | Decision | Provenance |
|---|---|---|
| D-496 | **The Principal's decision of 2026-12-03 on K-1 (the authority of this decision record).**<br>**(1)** Each row of this record governs **at the status it states itself**: working, accepted, ratified, ARB, approved for development and test, and so on.<br>**(2)** The record's header ("PROPOSED discovery evidence. Not accepted, not ratified.") and the §11 status line ("Working decisions only …") describe the record **as it was opened on 8–9 November 2026**. **D-173** (acceptance of D-1 … D-172 as recorded) and **D-214** (the ratified baseline: the decision record governs) supersede them in effect. The header and §11 texts are not rewritten; a header note points here.<br>**(3)** **D-25 and D-102 remain provisional working decisions.**<br>**(4)** This decision changes no other row's status and authorises no implementation. | the Principal, 2026-12-03 (EKS-118 K-1; evidence `docs/eks/evaluation/20261203-2229-eks-118-k1-authority-evidence-dossier.md`, `e19646f48`); recorded by Session A |

### 11.294 Decision D-497 (S-5 slice 5.2 accepted and closed)

| # | Decision | Provenance |
|---|---|---|
| D-497 | **The Principal's decision of 2026-12-03 on S-5 Step 5 slice 5.2** (worktree `f7890b8ac`, evidence 30; independent review `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-slice5-2-independent-review.md`, `4b330f7ab`: **ACCEPT**, no blocker, no major).<br>**(1) Slice 5.2 is ACCEPTED and CLOSED.**<br>**(2) R52-2** (guide index row 12 said "slices 5.2–5.6 not authorised"): corrected to 5.3–5.6, as a documentation-only commit in the worktree.<br>**(3) R52-3 settled:** the exact F4 change was: line 52 of the adapter, `return self::answerFrom($this->container->make(RecordAttestedMembershipHandler::class)->handle($command));`, replaced by five lines — `try {`, that same `return` statement indented four more spaces, `} catch (\Throwable) {`, `return RecorderAnswer::refused('not_authorised', null);`, `}` — at the file's 8/12-space indentation. Applied by Session A to a scratch copy on 2026-12-03, it reproduces the recorded hash `c0be0b52…62cf1`. From now on, planted faults are recorded as exact diffs.<br>**(4) Carried into slice 5.3's go:** R52-1 (the "recording date ≤ today" guarantee and the S5G-6 one-consumer tripwire arrive with the executor); R52-4 (the mapping tables name the S-4 strings literally; unlisted fails the run); R52-6 (computing the fingerprint at c0 needs a provisional intent, since the fingerprint excludes `recorderFingerprint`); plus R51-5, R51-6, R51-9. **R52-5** (the D-495 exemption also covers table-name strings in that file) stays with PBDIGIT-398 (D-495 (2)). R52-7: no action.<br>**(5)** No code change. **Slice 5.3 is NOT authorised** (the Principal: "Not yet"); slices 5.4–5.6, merge, push and production use remain NOT authorised. | the Principal, 2026-12-03 (AskUserQuestion: "Accept + close"; "Commit it"; slice 5.3 "Not yet") |

### 11.295 Decision D-498 (S-5 slice 5.3 design decisions P1–P3; slice 5.3 not yet authorised)

| # | Decision | Provenance |
|---|---|---|
| D-498 | **The Principal's decisions on the S-5 slice 5.3 preparation** (plan Rev 1.4.1, "Slice 5.3 preparation" notes, `7eee551fe`).<br>**(1) P1 — a gap in the plan, closed:** when an S-4 refusal **fails the run**, the row's frozen intent is **kept**. That covers the integrity list, `idempotency_key_conflict`, `conflicting-attestations`, `no-such-attestation` / `attestation-does-not-match` / `competence-not-established`, and any unlisted string. The intent is not released and no row result is written. The run ends `failed (<reason>)`, and the row reads `outcome-unknown` (re-run required) until a re-run resends the same intent. Only an S-4 refusal whose table row is a row result (waiting or final) releases the intent together with that result (§C.2, §E unchanged).<br>**(2) P2 — R52-6:** the executor computes the recorder fingerprint at c0 from an **executor-private provisional intent**: the same fields, with the fixed placeholder `record-attested:` + 64 zeros. This is valid because S-4's fingerprint excludes that field. It then freezes the intent with the real value. A test pins that the provisional and frozen intents give the same fingerprint. No change to the closed slices 5.1 or 5.2.<br>**(3) P3:** `ImportRowExecutorTest` adds **seeded property-based state-machine tests**, with no new dependency. They use fixed seeds and record the seeds and iteration counts in evidence. They check on every run: at most one kept intent per row; S-4 never appends twice for a row; a final row is never re-judged; an exception never releases an intent; a lost lock never ends a run; every run ends in exactly one allowed state.<br>**(4)** Carried into slice 5.3: R51-5, R51-6, R51-9 (E via `PersonEntry::fromString`; a malformed E → `unexpected-exception`, F12-4), R52-1 (the S5G-6 tripwire), R52-4 (literal strings, count pins, `unlisted-answer`), R52-6.<br>**(5) Slice 5.3 is NOT yet authorised** (the Principal: "Record decisions only"). Slices 5.4–5.6, merge, push and production use remain NOT authorised. | the Principal (AskUserQuestion, session of 2026-12-03/04: P1 "Keep the intent"; P2 "Provisional intent"; P3 "Yes"; "Record decisions only") |

### 11.296 Decision D-499 (EKS-118 E-5: PBDIGIT-430 implementation authorised for development and test only; one Organisation briefing)

| # | Decision | Provenance |
|---|---|---|
| D-499 | **The Principal's decision of 2026-12-03 on EKS-118 E-5 / PBDIGIT-430** ("authorise E-5"; "Yes, dev and test only").<br>**(1) PBDIGIT-430's implementation is AUTHORISED for development and test only:**<br>• **What:** the test-first fix of `PhpIanaZoneRules::isKnown`, so that it accepts only identifiers `\DateTimeZone` can construct. Today it accepts `leapseconds` and `tzdata.zi`.<br>• **Who and where:** **Session O-430**, a fresh session, in its own worktree on branch `organisation/pbdigit430-iana-zone-known`.<br>• **Conditions:** D-471's conditions **1–3 and 6** still apply.<br>**(2) One Organisation briefing is AUTHORISED** for this task as **EKS-118 E-5**, under **ARB ruling R-104**. O-430 commits its knowledge-needs log **before** it runs the briefing.<br>**(3)** D-471 condition 5 is **lifted only in part**: the part that forbids implementation and briefing consumption, and only for this implementation and this one briefing.<br>**(4) NOT authorised:** merge, push, deployment and production use. Acceptance and merge remain separate acts. | the Principal, 2026-12-03 (EKS-118 E-5); evidence `docs/eks/evaluation/20261203-2300-eks-118-e5-commission-session-o430.md` §A and §B2 (`97924e76b`) and the EKS-118 plan, E-5 row; recorded by Session A |

*Annotation to D-499 (the Principal, 2026-12-04):* D-471 condition 4 is fulfilled, not lifted: G-2 was passed on 2026-12-02 (EKS-118 plan §5; `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md` lines 101–103, Principal Act "G-2: Start of EKS-118 CAP-03 Organisation Curation Pilot", which authorised E-1 and E-2 only); E-5, the briefing, was authorised by this decision (D-499 (2)). ARB ruling R-104 does not replace condition 4; it only allows the reviewed package to be shown in the briefing. O-430 may run the briefing after its knowledge-needs log is committed.

### 11.297 Decision D-500 (S-5 slice 5.3 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-500 | **The Principal's GO for S-5 Step 5 slice 5.3, the executor.** **Slice 5.3 ONLY is AUTHORISED**, test-first, within plan Rev 1.4.1 §C.2, §G and §H, and D-498:<br>• new `Application/Import/{ImportRowExecutor, ImportRunEndFailed}`;<br>• new `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest`, including D-498 (3)'s seeded property-based state-machine tests;<br>• edited `tests/Architecture/{OrganisationPersonRecordCallerTest, OrganisationImportCallerTest (the S5G-6 one-consumer tripwire), OrganisationImportBoundaryTest}`.<br>The slice covers: the mapping tables, naming the strings literally, with count pins and `unlisted-answer`; steps a–d; the fingerprint check before every send; crash windows (a)–(d); the run-end and lock-loss rules. It carries R51-5, R51-6, R51-9, R52-1, R52-4 and R52-6.<br>Stop after the slice for its independent review. Slices 5.4–5.6, merge, push and production use remain NOT authorised. A path outside §H is a stop condition. | the Principal, 2026-12-04 (AskUserQuestion: "GO for S-5 slice 5.3") |

### 11.298 Decision D-501 (S-5 slice 5.3 accepted with conditions C1–C3; one follow-up authorised)

| # | Decision | Provenance |
|---|---|---|
| D-501 | **The Principal's decision on S-5 Step 5 slice 5.3** (worktree `fb9854db1`, evidence 31; independent review `docs/publicdigit/architecture/reviews/2026-12-04-pbdigit433-s5-step5-slice5-3-independent-review.md`: ACCEPT WITH CONDITIONS, no blocker).<br>**(1) Slice 5.3 is ACCEPTED WITH CONDITIONS C1–C3.**<br>**(2) One follow-up inside slice 5.3's own files is AUTHORISED:**<br>• **C1 (R53-1):** the minimal production fix in `ImportRowExecutor`. The new intent and its recorder fingerprint are built **before**, and outside, the protected write. A failure there is recorded as `unexpected-exception` (F12-4, §C.7), with a test.<br>• **C2 (R53-2):** tests that kill the reviewer's mutants M1, M2, M3, M6, M9, M10, M12 and M13. The doubles fail when S-3 or S-4 runs inside `protect`. The F11-6 and F12-6 second-attempt cases are covered. **Allowed for M2/M10 only:** a behaviour-preserving extraction, in `ImportRowExecutor`, of the person-answer check ("no entry E" / "no R" → integrity) into a public static function that tests call directly, because the real S-3 handler can never produce those answers.<br>• **C3 (R53-3, R53-4):** the property test makes lost locks, run-failing (`fail:`) answers and own-store faults actually occur, and replaces the invariants that only the doubles guaranteed with ones that test the executor. The real adapter's provisional-equals-frozen fingerprint is pinned. The evidence states truthfully what each invariant proves.<br>• A new **evidence 32** corrects evidence 31's two overclaims (the c0 path's reason; "all six invariants checked"). Every planted fault is recorded as an exact diff with full hashes. The plan's stale Progress line (S-2) is corrected.<br>**(3)** The observations R53-5 … R53-9 and the plan tension S-1 stay on record. **A short independent verification of the follow-up precedes closing slice 5.3.** Slices 5.4–5.6, merge, push and production use remain NOT authorised. | the Principal, 2026-12-04 (AskUserQuestion: "Accept + authorise C1–C3"; "Commit it"; "Allow the extraction") |

### 11.299 Decision D-502 (PBDIGIT-430 accepted for development and test, with conditions)

| # | Decision | Provenance |
|---|---|---|
| D-502 | **The Principal's decision of 2026-12-04: PBDIGIT-430 is ACCEPTED for development and test**, with conditions. PBDIGIT-430 makes `PhpIanaZoneRules::isKnown` accept only identifiers that the tzdb lists and `\DateTimeZone` constructs. The acceptance holds as of branch `organisation/pbdigit430-iana-zone-known` tip `83b788bc6`; the code is unchanged since `4fde98759` (verified by Session A: an empty diff over `app/`, `tests/`, `database/` and `config/`).<br>**Evidence:**<br>• the implementation review `docs/publicdigit/architecture/reviews/2026-12-04-pbdigit430-independent-implementation-review.md` (on the branch; **ACCEPT**; launched by the implementer);<br>• the integration re-check `docs/publicdigit/architecture/reviews/2026-12-04-pbdigit430-integration-recheck.md` (`6500ea7eb`; **ACCEPT WITH CONDITIONS**; launched by the EKS session, not the implementer).<br>**Conditions:**<br>(a) The PostgreSQL calendar harness result ("43 OK") comes from the implementer only.<br>(b) 72 Architecture tests error without a test database, at the base and at the tip alike. They are errors, not passes.<br>(c) The whole-listing test is the only guard that works on every platform. On bundled-tzdb builds the `leapseconds` checks pass even without the fix.<br>(d) The narrow catch (`DateInvalidTimeZoneException`) is deliberate and needs PHP ≥ 8.3.<br>(e) The evidence folder is dated 2026-12-03 although the work was done on 2026-12-04. It is not renamed, because the checksums use its path.<br>(f) From the EKS-118 E-6 evaluation (`0a943d8d7`, §6.1): the use record's reasoning for D-452 D-S2 (a) is inaccurate. A stored id never reaches the authority check, which uses only `Etc/GMT+12`. The conclusion and the code are unaffected, and the evidence files are not edited (the Principal's decision).<br>(g) **PBDIGIT-440 stays open:** the production PHP version and tzdb source; the `^8.3` versus `8.4.1` floor; and CLAUDE.md still naming PHP 8.2.<br>**Not authorised:** merge, push, deployment and production use. **D-499 (4) still applies.** The merge needs a separate authorisation from the Principal. The story's stale line-5 heading is fixed at merge time, not now (the story file differs on the branch; editing it on main would add a merge conflict). | the Principal, 2026-12-04 ("PBDIGIT-430 accepted, with conditions"; a one-off exception to Session A's scope charter); recorded by Session A |

### 11.300 Decision D-503 (S-5 slice 5.3 closed after a second, test-only follow-up)

| # | Decision | Provenance |
|---|---|---|
| D-503 | **The Principal's decision on the independent verification of the slice 5.3 follow-up** (`docs/publicdigit/architecture/reviews/2026-12-07-pbdigit433-s5-step5-slice5-3-follow-up-verification.md`, `b1590aa05`: **VERIFIED WITH OBSERVATIONS**; C1–C3 met, scope clean).<br>**(1) "Small fix, then close":** one more follow-up inside slice 5.3's own files, with no production change:<br>• a test that kills M9b;<br>• a check whether M9c can be reached, with a test if it can;<br>• a new evidence 33 that corrects evidence 32's three overclaims (the `:289` divergence; "results are append-only" is structural; M9's scope).<br>Slice 5.3 then closes **without another review**.<br>**(2) Done in worktree `6e2fcaa1a`** (evidence 33):<br>• M9b is killed by `test_a_transient_error_at_step_a_waits_with_no_intent_even_with_a_kept_intent_m9b`, replayed on a scratch copy (mutated-file hash `17ec1ea4…`, the verifier's).<br>• M9c, and its sibling M9d, cannot be reached while an intent is kept: a person record's R is set once and never cleared (D-446 Q-S3-4), so step a answers `already-recorded` with R and step b is skipped. No test was added; they are disclosed as surviving and unreachable.<br>• The `:289` divergence is accepted: the real S-3 cannot reach it.<br>• Results: `ImportRowExecutorTest` 69/2748; Organisation unit 686/4202. The executor is unchanged (`550e5949…`).<br>**(3) S-5 Step 5 slice 5.3 is CLOSED.** The verifier's observations (the M12 guard fires on save only; the pin tests one non-placeholder fingerprint value) stay on record, not acted on. Slices 5.4–5.6, merge, push and production use remain NOT authorised; each further slice needs its own GO. | the Principal, 2026-12-07 (AskUserQuestion: "Small fix, then close"); recorded by Session A |

### 11.301 Decision D-504 (S-5 slice 5.4 authorised; two plan gaps settled)

| # | Decision | Provenance |
|---|---|---|
| D-504 | **The Principal's GO for S-5 Step 5 slice 5.4, the handover and result.** **Slice 5.4 ONLY is AUTHORISED**, test-first, within plan Rev 1.4.1 §C.1, §C.5, §G and §H 5.4:<br>• new `Application/Import/ImportExecutionResult`;<br>• edited `ExecuteAttestedImportHandler`, `PreCheckResult` (the `stored` value of a pass; docblock :19-20; the `passed()` signature) and `OrganisationServiceProvider` (binding, if one is needed);<br>• edited `ExecuteAttestedImportHandlerTest` and `ExecuteAttestedImportPostgresTest`, as §B and §C.1 list them, plus the end-to-end pass and the waiting path, without the report.<br>**Two plan gaps settled before RED:**<br>**(G-1)** `executed` carries **no counts**: `executed(run, state, ended)` plus `interrupted` and `release`. The executor returns only `{state, ended}`, and the counts come from slice 5.5's report alone, so there is one source and no read after the run has ended. This is a disclosed deviation from §C.5's "counts per final outcome and per waiting reason".<br>**(G-2)** The handler unit test builds the **real `ImportRowExecutor` over fake ports** and the People doubles. §G's "the executor, as a test double" cannot be met because the class is `final`. No new production file and no interface.<br>Stop after the slice for its independent review. Slices 5.5–5.6, merge, push and production use remain NOT authorised. A path outside §H 5.4 is a stop condition.<br>**EKS:** briefing `86cd8417aabc4083aff9ab7515619bcc` (Organisation package, exit 0). It supplies no S-5 Step 5 decision; D-489 and D-491 govern. | the Principal, 2026-12-07 ("GO for S-5 slice 5.4"; AskUserQuestion: "No counts; report has them", "Real executor over fakes"); recorded by Session A |

### 11.302 Decision D-505 (S-5 slice 5.4 accepted with conditions C1–C3; one test-only follow-up authorised)

| # | Decision | Provenance |
|---|---|---|
| D-505 | **The Principal's decision on S-5 Step 5 slice 5.4** (worktree `337cbb7f9`, evidence 34; independent review `docs/publicdigit/architecture/reviews/2026-12-07-pbdigit433-s5-step5-slice5-4-independent-review.md`, `4796cb8d8`: ACCEPT WITH CONDITIONS, no blocker, no major).<br>**(1) Slice 5.4 is ACCEPTED WITH CONDITIONS C1–C3.**<br>**(2) One test-only follow-up inside slice 5.4's own test files is AUTHORISED; no production change:**<br>• **C1 (R54-1):** a handler test in which the run's end loses its compare-and-set, asserting `ended === false` (kills M4).<br>• **C2 (R54-2):** a handler test with a different clock date, asserting that the intent's recording date is the pass's `today` (kills M2).<br>• **C3 (R54-3):** `release` and `interrupted` asserted on a non-executed (refused) result (kills M10).<br>• **Also:**<br>– a test that kills M9 (R54-5: the run id that `open` returned is the one executed and ended);<br>– the R42-5 test is renamed so that it no longer claims "that very instance" (R54-4);<br>– a new **evidence 35** corrects evidence 34's overclaims (4219 → 4221 assertions; the §B item 3 attribution; "the pass's `today`"), records the undisclosed import and helper edits (R54-6), and replays each fault with full hashes.<br>**(3)** R54-7 (dead members of `PreCheckResult`), R54-8 and R54-9 stay on record, not acted on. **A short independent verification of the follow-up precedes closing slice 5.4.** Slices 5.5–5.6, merge, push and production use remain NOT authorised. | the Principal, 2026-12-07 (AskUserQuestion: "Accept + test-only fix"); recorded by Session A |

### 11.303 Decision D-506 (S-5 slice 5.4 closed)

| # | Decision | Provenance |
|---|---|---|
| D-506 | **S-5 Step 5 slice 5.4 (the handover and result) is CLOSED.** The independent verification of the D-505 follow-up (`docs/publicdigit/architecture/reviews/2026-12-07-pbdigit433-s5-step5-slice5-4-follow-up-verification.md`, `145204c5b`) is **VERIFIED WITH OBSERVATIONS**:<br>• every D-505 condition is met at worktree `e9e4a687b` (evidence 35);<br>• no production file changed;<br>• M2, M4, M9 and M10 are killed, with hashes matching the review's;<br>• handler test 27/131; Organisation unit 694/4230.<br>**On record, not acted on:**<br>• two wording points in evidence 35 (the `use`-count method; "now refuses" for a guard that existed before, hard-coded);<br>• M5 survives as a disclosed limit;<br>• no one has checked whether M9 and M2 are killed on PostgreSQL;<br>• R54-7, R54-8 and R54-9.<br>Slices 5.5–5.6, merge, push and production use remain NOT authorised; each needs its own GO. | the Principal, 2026-12-07 (AskUserQuestion: "Close 5.4"); recorded by Session A |

### 11.304 Decision D-507 (S-5 slice 5.5 authorised; two report readings settled)

| # | Decision | Provenance |
|---|---|---|
| D-507 | **The Principal's GO for S-5 Step 5 slice 5.5, the cumulative report.** **Slice 5.5 ONLY is AUTHORISED**, test-first, within plan Rev 1.4.1 §C.6, §G "Report" and §H 5.5:<br>• new `Application/Import/ImportReport` and its answer types;<br>• new `tests/Unit/Contexts/Organisation/Import/ImportReportTest` and `tests/Feature/Contexts/Organisation/Import/ImportReportPostgresTest`.<br>**Two readings settled before RED:**<br>**(R-1)** The D-486 O-4 wording ("the cited part is absent from the package's attestation list, or the package's attestations disagree") applies **only to runs refused `conflicting-attestations` at the pre-check** (Step 4's case). A run that failed mid-run with that reason keeps its plain reason.<br>**(R-2)** For a package that was never submitted, the report is **null** (no report), like Step 4's `package-unknown`.<br>Stop after the slice for its independent review. Slice 5.6, merge, push and production use remain NOT authorised. A path outside §H 5.5 is a stop condition.<br>**EKS:** briefing `41d900b642b14d9e9de0a52a8746d1a7` (Organisation package, exit 0). It supplies no S-5 Step 5 decision; D-489 and D-491 govern. | the Principal, 2026-12-07 ("GO for S-5 slice 5.5"; AskUserQuestion: "Refused runs only; null"); recorded by Session A |

### 11.305 Decision D-508 (S-5 slice 5.5 accepted with conditions; one test-only follow-up authorised; PBDIGIT-443 opened)

| # | Decision | Provenance |
|---|---|---|
| D-508 | **The Principal's decision on S-5 Step 5 slice 5.5, the cumulative report** (worktree `8e511e3a1`, evidence 36; independent review `docs/publicdigit/architecture/reviews/2026-12-07-pbdigit433-s5-step5-slice5-5-independent-review.md`, `859c4ef8f`: ACCEPT WITH CONDITIONS; the code is correct against §C.6, and the scope is clean).<br>**(1) Slice 5.5 is ACCEPTED WITH CONDITIONS.**<br>**(2) One follow-up inside slice 5.5's own test files and guide is AUTHORISED; no production change:**<br>• **R55-1:** a run refused with another reason carries no O-4 note (kills M2);<br>• **R55-2:** an outcome-unknown row in the counts test (kills M1 in the unit suite);<br>• **R55-3:** an outcome-unknown row's `result` and `reason` asserted null (kills M6);<br>• **R55-4:** the personal-data test covers all four states (kills M5);<br>• **R55-5:** one PostgreSQL assertion comparing the outcome-unknown row's citation with `org_import_row_intents`;<br>• **R55-6:** guide 12 part 5 corrected (the report is consistent when no run is in progress);<br>• a new **evidence 37** with each fault replayed and full hashes.<br>**(3) PBDIGIT-443 is opened** for R55-6's snapshot consistency (a port or adapter change, outside §H 5.5), not scheduled.<br>**(4)** R55-7 and R55-8 stay on record, not acted on. **A short independent verification of the follow-up precedes closing slice 5.5.** Slice 5.6, merge, push and production use remain NOT authorised. | the Principal, 2026-12-07 (AskUserQuestion: "Accept + test fix + backlog"); recorded by Session A |

### 11.306 Decision D-509 (S-5 slice 5.5 closed)

| # | Decision | Provenance |
|---|---|---|
| D-509 | **S-5 Step 5 slice 5.5 (the cumulative report) is CLOSED.** The independent verification of the D-508 follow-up (`docs/publicdigit/architecture/reviews/2026-12-07-pbdigit433-s5-step5-slice5-5-follow-up-verification.md`, `585ceb648`) is **VERIFIED WITH OBSERVATIONS**:<br>• R55-1 … R55-6 are met at worktree `a8046746d` (evidence 37);<br>• no production file changed;<br>• M1, M2, M5, M6 and the verifier's M7 are killed;<br>• `ImportReportTest` 15/40; Organisation unit 709/4270.<br>**On record, not acted on:**<br>• not-yet-attempted counting is now guarded by one test only (the personal-data precondition);<br>• the R55-5 query relies on the tenant connection;<br>• evidence 37's wording points;<br>• the PostgreSQL result (3/32) rests on the implementer's run;<br>• R55-7, R55-8;<br>• PBDIGIT-443 (open).<br>Slice 5.6, merge, push and production use remain NOT authorised; slice 5.6 needs its own GO. | the Principal, 2026-12-07 (AskUserQuestion: "Close 5.5"); recorded by Session A |

### 11.307 Decision D-510 (S-5 slice 5.6, the Step 5 close-out, authorised)

| # | Decision | Provenance |
|---|---|---|
| D-510 | **The Principal's GO for S-5 Step 5 slice 5.6, the Step 5 close-out.** **Slice 5.6 ONLY is AUTHORISED**, within plan Rev 1.4.1 §H 5.6 and §I:<br>• regression by name;<br>• the fault audit with full hashes (consolidating slices 5.1–5.5);<br>• the closing evidence, guide 12 and the records.<br>**No production or test file is expected to change;** any such change is a stop-and-report. The evidence states explicitly that it implies nothing about Steps 6–9, S-5's acceptance, merge or production use. Then the **independent review of Step 5 as a whole** (S5G-9), and the Principal's decision. Steps 6–9, merge, push and production use remain NOT authorised. | the Principal, 2026-12-07 ("GO for S-5 slice 5.6"); recorded by Session A |

### 11.308 Decision D-511 (S-5 Step 5 accepted with conditions and closed)

| # | Decision | Provenance |
|---|---|---|
| D-511 | **The Principal's decision on S-5 Step 5 as a whole** (gate S5G-9; worktree `674c1e241..9a7367452`, evidence 28–38; whole-step review `docs/publicdigit/architecture/reviews/2026-12-07-pbdigit433-s5-step5-whole-step-review.md`, `7a70a9e1e`: ACCEPT WITH CONDITIONS, no blocker, no major; the parts fit end to end).<br>**(1) Step 5 is ACCEPTED WITH CONDITIONS ("Accept, correct, carry"):**<br>• **(a) Records only, no code:** a corrective evidence 39 for evidence 38:<br>&nbsp;&nbsp;– R5X-3: "step b keyed on the outcome name" is killed, not equivalent;<br>&nbsp;&nbsp;– the B.3 wording (R5X-1);<br>&nbsp;&nbsp;– the partial M6/M12 mapping;<br>&nbsp;&nbsp;– the status of R53-5 … R53-9 (R5X-4).<br>• **(b) Every carry-over is named for the S-5 Step 6–8 plan:**<br>&nbsp;&nbsp;– R53-7 → Step 6;<br>&nbsp;&nbsp;– R5X-7, R5X-9 (and PBDIGIT-443 if wanted) → Step 7;<br>&nbsp;&nbsp;– R5X-1, R5X-2, R5X-5, R5X-6, R53-5 and the unplanted plan faults → Step 8.<br>**(2) Condition (a) is done:** worktree `b9fe033bf`, evidence 39. Session A checked that `app/` and `tests/` are unchanged since `9a7367452`. Condition (b) is listed in evidence 39 §B; it binds the Step 6–8 plan when that plan is prepared.<br>**(3) S-5 Step 5 is CLOSED.** The latent R5X-5 (a shape reason against the results' `reason` CHECK) is accepted until Step 8. Steps 6–9, S-5's acceptance, merge, push and production use remain NOT authorised; the Step 6–8 plan needs its own authority. | the Principal, 2026-12-08 (AskUserQuestion: "Accept, correct, carry"); recorded by Session A |

### 11.309 Decision D-512 (S-5 Steps 6–8 plan: preparation authorised)

| # | Decision | Provenance |
|---|---|---|
| D-512 | **The Principal authorises Session A to PREPARE the plan for S-5 Steps 6–8** (parent plan Rev 2.1 §13 steps 6–8: guards and tripwires; PostgreSQL end to end, including races and recovery; planted faults, regression, guide and evidence). The plan must carry every carry-over of evidence 39 §B (D-511 (1)(b)). **Plan only:** no slice, no code, no test is authorised. The plan gets an independent review and the Principal's approval before any slice; each slice then needs its own GO. Step 9, S-5's acceptance, merge, push and production use remain NOT authorised. | the Principal, 2026-12-08 ("Prepare the S-5 Steps 6–8 plan"); recorded by Session A |

### 11.310 Decision D-513 (S-5 Steps 6–8 plan Rev 2.1 approved; J-1 … J-8 decided)

| # | Decision | Provenance |
|---|---|---|
| D-513 | **The Principal APPROVES the S-5 Steps 6–8 plan, Rev 2.1** (`docs/plans/20261208-0707-s5-steps6-8-guards-recovery-faults-plan.md`, `0bfcd0784`; Rev 1 review `baed6b702` ACCEPT WITH CONDITIONS; Rev 2 check READY WITH CORRECTIONS, answered in Rev 2.1). **The decisions, as recommended:**<br>• **J-1 (a):** R53-7 is fixed; the executor's outer catch classifies by the exception chain (slice 6.2, test-first).<br>• **J-2 (a):** the S-4 refusal staged through the handler is `authority-boundary`; `authority-date` is disclosed as unreachable by construction.<br>• **J-3 (a):** PBDIGIT-443 is out of this plan.<br>• **J-4 (a):** the executor writes a CHECK-safe reason for all four `invalid-shape:<field>` reasons (slice 8.2, test-first).<br>• **J-5 (a):** R5X-6's behaviour is kept and pinned by a test, with a plan note.<br>• **J-6 (a):** one independent review per step (6, 7, 8), plus a review of Steps 6–8 as a whole.<br>• **J-7 (a):** the test's Domain attestation seeding (S5G-4 (a′)) stays, disclosed as a fixture limit; C2 is asserted per row, as the register states it.<br>• **J-8 (a):** the deviations of plan §H are acknowledged: R5X-9's "authority-date" and "S5R-11" wording; the two-package case staged both interleaved and sequentially, with single outcomes.<br>**No slice is authorised by this approval.** Each slice (6.1 … 8.3) needs its own GO. Step 9, S-5's acceptance, merge, push and production use remain NOT authorised. | the Principal, 2026-12-08 (AskUserQuestion: "Approve as recommended"); recorded by Session A |

### 11.311 Decision D-514 (S-5 slice 6.1 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-514 | **The Principal's GO for S-5 slice 6.1, the guards** (plan Rev 2.1 §C.1 items 1–4, §D 6.1; D-513). **Slice 6.1 ONLY is AUTHORISED**, test-only:<br>• G-INT, G-CTX, G-SQL and G-PR;<br>• edited `tests/Architecture/OrganisationImportCallerTest.php` and `tests/Architecture/OrganisationImportBoundaryTest.php`;<br>• each guard is proven by a planted fault on a temporary worktree, including the three Boundary faults (a Membership import in Organisation Domain, a second consumer of the recorder, the executor naming Identity).<br>**No production file.** If G-SQL fails on an existing file, that is a stop-and-report. Slice 6.2 and later need their own GO. | the Principal, 2026-12-08 ("GO for S-5 slice 6.1"); recorded by Session A |

### 11.312 Decision D-515 (S-5 slice 6.2 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-515 | **The Principal's GO for S-5 slice 6.2, R53-7** (plan Rev 2.1 §C.1 item 5, §D 6.2; J-1 (a), D-513). **Slice 6.2 ONLY is AUTHORISED**, test-first:<br>• edit `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php`, the outer catch of `execute()` only: it classifies by the exception chain, so a wrapped `ImportLockLost` propagates with no `end` attempt;<br>• edit `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php`.<br>No other production file. Then the independent review of Step 6 (slices 6.1 and 6.2; J-6). Slices 7.1 and later need their own GO. | the Principal, 2026-12-08 ("GO for S-5 slice 6.2"); recorded by Session A |

### 11.313 Decision D-516 (S-5 Step 6 accepted with conditions; slice 6.3 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-516 | **The Principal's decision on S-5 Step 6** (slices 6.1 `88fafd2ff` and 6.2 `8af53d6f3`; independent review `docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step6-independent-review.md`, `2eddc6049`: ACCEPT WITH CONDITIONS; the 6.2 fix is sound; no current violation).<br>**(1) Step 6 is ACCEPTED WITH CONDITIONS.**<br>**(2) Slice 6.3 is AUTHORISED**, test-first and test-only, in the two Architecture files plan §D already lists (`OrganisationImportCallerTest.php`, `OrganisationImportBoundaryTest.php`):<br>• **R6-1:** G-CTX resolves a single-segment group prefix (`use App\{…}`) and compares names case-insensitively;<br>• **R6-2:** G-SQL adds `USING`, comma-separated `FROM` lists, lower-case SQL (excluding prose) and quoted identifiers; the remaining limits (concatenation, constants, query-builder `from`/`join`, `COPY`, `FROM (`) are disclosed in the docblock;<br>• **R6-3:** a CTE named like a table cannot shadow one;<br>• **R6-5:** the non-vacuity test is sharpened per file;<br>• a self-test sample for every blind spot; evidence 42.<br>**No production file.**<br>**(3) R6-4** (a transient exception reaching the outer catch) goes into slice 8.1. R6-6 and R6-7 stay on record.<br>**(4)** A short independent verification of slice 6.3 precedes closing Step 6. Slices 7.1 and later need their own GO. | the Principal, 2026-12-08 (AskUserQuestion: "Accept + small fix slice"); recorded by Session A |

### 11.314 Decision D-517 (S-5 Step 6 closed after the wording correction)

| # | Decision | Provenance |
|---|---|---|
| D-517 | **The Principal's decision on the slice 6.3 verification** (`docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step6-slice6-3-verification.md`, `e60d8bc94`: VERIFIED WITH OBSERVATIONS; the six review survivors are killed; "a CTE cannot shadow a table" is false for tables without `_`; heredoc reading was unpinned; G-SQL residuals undisclosed; none present in today's code).<br>**(1) "Correct wording, then close":** a tiny test-only follow-up: true docblocks, guide and evidence; one heredoc sample; every remaining blind spot **disclosed, not closed**. The SQL scanner is accepted as a text heuristic. Step 6 closes on Session A's check, with no further independent review.<br>**(2) Done:** worktree `e199ffd2e` (the test docblocks, +2 samples, evidence 43) and `313b2f6fb` (guide 13, the edit that had not applied in `e199ffd2e`). `OrganisationImportBoundaryTest` 49/64. V1 (heredoc reading removed) is now killed by the two samples. No production file changed.<br>**(3) S-5 Step 6 is CLOSED:** slices 6.1, 6.2 and 6.3 plus this follow-up. R6-4 goes to slice 8.1 (D-516). R6-6, R6-7 and the slice 4.1 Governance checks' group-`use` limit (O1) stay on record. Slices 7.1 and later need their own GO. | the Principal, 2026-12-08 (AskUserQuestion: "Correct wording, then close"); recorded by Session A |

### 11.315 Decision D-518 (S-5 slice 7.1 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-518 | **The Principal's GO for S-5 slice 7.1, PostgreSQL recovery, refusals, C2, R5X-7 and personal data** (plan Rev 2.1 §C.2 items 1–9 and 13, technique notes; §D 7.1; D-513). **Slice 7.1 ONLY is AUTHORISED**, test-only:<br>• new `tests/Feature/Contexts/Organisation/Import/ImportRecoveryPostgresTest.php`, run in the isolated harness;<br>• faults are staged only by one-shot, targeted, test-only container overrides (`instance()`), never by a production seam;<br>• each GREEN-at-once test is proven by a planted fault.<br>**No production file.** A test showing a production defect, or a staging needing a production seam, is a stop-and-report. Slice 7.2 and later need their own GO. | the Principal, 2026-12-08 ("GO for S-5 slice 7.1"); recorded by Session A |

### 11.316 Decision D-519 (S-5 slice 7.2 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-519 | **The Principal's GO for S-5 slice 7.2, PostgreSQL concurrency and isolation** (plan Rev 2.1 §C.2 items 10–12; §D 7.2; D-513, J-7 (a), J-8 (a)). **Slice 7.2 ONLY is AUTHORISED**, test-only:<br>• new `tests/Feature/Contexts/Organisation/Import/ImportConcurrencyIsolationPostgresTest.php`, run in the isolated harness;<br>• the two-connection race at the handler;<br>• two packages carrying one member number, interleaved (a one-shot recorder override runs package 2's import inside package 1's first S-4 call) and sequential, each with its single outcome;<br>• organisation B untouched end to end;<br>• each GREEN-at-once test proven by a planted fault.<br>**No production file.** A revealed production defect, or a staging needing a production seam, is a stop-and-report. Then the independent review of Step 7. | the Principal, 2026-12-08 ("GO for S-5 slice 7.2"); recorded by Session A |

### 11.317 Decision D-520 (S-5 Step 7 accepted with conditions; slice 7.3 authorised; PBDIGIT-444 opened)

| # | Decision | Provenance |
|---|---|---|
| D-520 | **The Principal's decision on S-5 Step 7** (slices 7.1 `ab3809d81` and 7.2 `9800e255c`; independent review `docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step7-independent-review.md`, `e3a3cafcb`: ACCEPT WITH CONDITIONS; no blocker).<br>**(1) Step 7 is ACCEPTED WITH CONDITIONS ("Fix tests + backlog").**<br>**(2) Slice 7.3 is AUTHORISED**, test-only, in the two Step 7 test files:<br>• **R7-2:** the later day is observed: the clock double counts its reads, and run 2's S-4 call carries the first day while the clock says the next day; the instant lies inside the zone history;<br>• **R7-3:** no new intent is frozen for a kept row on the re-run;<br>• **R7-5:** after window d, the intent is kept;<br>• **R7-6:** the two backends' `pg_backend_pid()` differ;<br>• **R7-7:** the overrides are tied to a named row, or the order dependence is disclosed;<br>• **R7-1, R7-4:** the evidence and guide wording is narrowed to what is proven (the personal-data logs and report legs; window b's `issued` by reading);<br>• evidence 46.<br>**No production file.**<br>**(3) PBDIGIT-444 is opened** (not scheduled) for the reviewer's production observation: an S-3 `PersonRecordIntegrityFailure` chains a `QueryException` whose message carries the name and e-mail bindings. Outside S-5's scope; no S-3 change is authorised.<br>**(4) R7-11 is accepted:** evidence 44 prints the **synthetic** name and e-mail strings it asserts against (precedent: evidence 02). R7-8 … R7-10 stay on record.<br>**(5)** A short independent check of slice 7.3 precedes closing Step 7. Slices 8.1 and later need their own GO. | the Principal, 2026-12-08 (AskUserQuestion: "Fix tests + backlog"); recorded by Session A |

### 11.318 Decision D-521 (S-5 Step 7 closed after the wording correction)

| # | Decision | Provenance |
|---|---|---|
| D-521 | **The Principal's decision on the slice 7.3 check** (`docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step7-slice7-3-verification.md`, `2ae8b7cd8`: VERIFIED WITH OBSERVATIONS; every D-520 condition met; no production file changed).<br>**(1) "Fix wording, then close":** stale guide lines and one test comment are corrected (row-targeted overrides; traceability to D-520 and evidence 46). Evidence 47 limits evidence 46's "proof is §C" (R7-5 assertion-only; R7-7 without a fault) and notes the weak zone-bound check. Wording only; no assertion changed.<br>**(2) Done:** worktree `4950ff6f0` (evidence 47).<br>**(3) S-5 Step 7 is CLOSED:** slices 7.1, 7.2 and 7.3 plus this follow-up. PBDIGIT-444 (open), R7-8 … R7-10 and the verifier's observations stay on record. Slices 8.1 and later need their own GO. | the Principal, 2026-12-08 (AskUserQuestion: "Fix wording, then close"); recorded by Session A |

### 11.319 Decision D-522 (S-5 slice 8.1 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-522 | **The Principal's GO for S-5 slice 8.1, the unit gaps** (plan Rev 2.1 §C.3 items 1 and 3, §D 8.1; J-5 (a), D-513; D-516 (3)). **Slice 8.1 ONLY is AUTHORISED**, test-only, in `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` and its doubles:<br>• **R5X-1:** a lost lock on the final `end` gives exactly one `end` call, and the very lock-loss instance propagates;<br>• **R5X-2:** `keptIntents`, holdings-read and `freeze` failures each fail the run `own-store-failure`;<br>• **R53-5:** a re-run citing another agreeing part, or naming another importer, resends the kept intent unchanged;<br>• **R5X-6:** the lost original reason when `end(failed, <reason>)` throws, pinned, with a plan note;<br>• **R6-4:** a transient exception reaching the outer catch fails the run `unexpected-exception`.<br>Each new test is proven by a planted fault on a scratch copy. **No production file.** A test revealing a production defect is a stop-and-report. Slices 8.2 and 8.3 need their own GO. | the Principal, 2026-12-08 ("GO for S-5 slice 8.1"); recorded by Session A |

### 11.320 Decision D-523 (the slice 8.1 review; test-only fix-up slice 8.1b)

| # | Decision | Provenance |
|---|---|---|
| D-523 | **The Principal's decision on the slice 8.1 review** (`docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step8-slice8-1-independent-review.md`, `518ac38a4`: ACCEPT WITH CONDITIONS). **"Fix-up slice 8.1b"**, test-only, in `ImportRowExecutorTest.php` and its doubles:<br>• **R81-1:** record every attempted end (including those that throw); assert the first is `[run-1, failed, idempotency-key-conflict]`; re-plant R1/R2;<br>• **R81-2:** a test with a kept intent, so the pre-send `fingerprintOf` throws first and the run fails `unexpected-exception`; plant R5;<br>• **R81-3:** R53-5 also as part-only and importer-only tests;<br>• **R81-4, R81-5:** the guide wording; the mutant texts recorded.<br>**No production file.** Then a short independent check; then the Principal closes slice 8.1. Slices 8.2 and 8.3 need their own GO. | the Principal, 2026-12-08 (AskUserQuestion: "Fix-up slice 8.1b"); recorded by Session A |

### 11.321 Decision D-524 (slice 8.1b check; touch-up, then slice 8.1 closes)

| # | Decision | Provenance |
|---|---|---|
| D-524 | **The Principal's decision on the slice 8.1b check** (`docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step8-slice8-1b-verification.md`, `b07885f9c`: VERIFIED WITH OBSERVATIONS).<br>**(1) "Touch-up, then close":** test-only. The recorder double records each `fingerprintOf` input, and the R81-2 test asserts that the throwing call carried the kept intent's stored fingerprint (not `PROVISIONAL_FINGERPRINT`); F81-5 is planted against it. The R81-2 docblock and message are corrected. Evidence 50 corrects evidence 49 §C's R2 note ("differs" is unsupported) and §A's silence about `c32c5a4e4`. No production file.<br>**(2) Slice 8.1 closes on Session A's run** (as D-521). Slices 8.2 and 8.3 need their own GO. | the Principal, 2026-12-08 (AskUserQuestion: "Touch-up, then close"); recorded by Session A |

### 11.322 Decision D-525 (S-5 slice 8.2 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-525 | **The Principal's GO for S-5 slice 8.2, R5X-5** (plan Rev 2.1 §C.3 item 2; J-4 = (a), D-513). **Slice 8.2 ONLY is AUTHORISED.**<br>• **Production:** `ImportRowExecutor.php` maps the `changed-since-attestation` reason through one pure function before it is written (`:` → `-`; each capital → `-` + lower case; CHECK-safe reasons unchanged).<br>• **Tests, test-first:** the unit row-store double asserts the results CHECK `^[a-z][a-z0-9_-]{0,63}$` on every stored reason; a RED test with a stored snapshot declaring a row Importable that re-validation refuses with `invalid-shape:<field>`; a guard test over every reason `RegisterValidation` can produce.<br>• **Faults:** planted to prove the tests.<br>• **Regression:** unit plus the Organisation PostgreSQL directory.<br>• **Boundaries:** no change to `RegisterValidation` or the fingerprints; the Step 5 pins (`number-already-held`, `member-number-held-by-another-record`) are unchanged.<br>Slice 8.3 needs its own GO. | the Principal, 2026-12-09 ("GO for S-5 slice 8.2"); recorded by Session A |

### 11.323 Decision D-526 (the slice 8.2 review; fix-up 8.2b; R82-6 to slice 8.3)

| # | Decision | Provenance |
|---|---|---|
| D-526 | **The Principal's decision on the slice 8.2 review** (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit433-s5-step8-slice8-2-independent-review.md`, `2c013365f`: ACCEPT WITH CONDITIONS; the production fix is sound and within D-525).<br>**(1) "Fix-up 8.2b, PG in 8.3":** test and documentation only, plus a docblock-only touch of `storableReason` (R82-5):<br>• **R82-1:** record that the report can show both spellings (the snapshot's raw `validationReason`, the stored mapped `reason`), in guide part 7 and an evidence note;<br>• **R82-2:** multi-capital samples;<br>• **R82-3:** `/D` on the double's CHECK;<br>• **R82-4:** the guard counts the `$refuse`/`$hold` call sites against the literals found, and asserts that `RowOutcome::of(` is used only with `null`;<br>• **R82-5:** the docblock narrowed to the pinned reasons.<br>The surviving faults R1/R2 are re-planted.<br>**(2) Slice 8.2 closes on Session A's run** (as D-521, D-524).<br>**(3) R82-6:** a PostgreSQL test writing one mapped `invalid-shape-*` result is part of slice 8.3, and a condition for closing Step 8.<br>**(4) Not decided:** a single reason vocabulary (it would touch the report or fp(V)). Slice 8.3 needs its own GO. | the Principal, 2026-12-09 (AskUserQuestion: "Fix-up 8.2b, PG in 8.3"); recorded by Session A |

### 11.324 Decision D-527 (S-5 slice 8.3 authorised: the Step 8 close-out)

| # | Decision | Provenance |
|---|---|---|
| D-527 | **The Principal's GO for S-5 slice 8.3** (plan Rev 2.1 §C.3 items 4–7; D-526 (3)). **Slice 8.3 ONLY is AUTHORISED.** No production file changes.<br>**(1) Planted faults,** on scratch copies or a temporary worktree:<br>• the parent §8 faults with no planting record: skip the fp recompute; a re-run reading a new today; the unlock removed; JCS over associative arrays; a step wrapped in a transaction on the routed connection around S-4; a contact written on an existing record;<br>• Step 7's own faults: window c's append not re-sent; the isolation check pointed at A; C2 asked for another organisation.<br>**(2) R82-6:** one PostgreSQL test writing a mapped `invalid-shape-*` result through the real CHECK, added to the existing `ImportRecoveryPostgresTest.php` (no new test file).<br>**(3) Regression:**<br>• Organisation, Governance, Identity, Platform and Membership, unit and PostgreSQL;<br>• Architecture (the 08006 errors counted as not run, by name);<br>• the full isolated suite compared test by test with the 15 PBDIGIT-432 failures.<br>**(4) The rest:** the Step 9 readiness matrix; guide 13 part 8; the close-out evidence; the records.<br>**Rules:** a fault that survives, or a needed production change, is a stop-and-report. Then the independent reviews of Step 8 and of Steps 6–8 as a whole. | the Principal, 2026-12-09 ("GO for S-5 slice 8.3"); recorded by Session A |

### 11.325 Decision D-528 (slice 8.3 stop-and-report: F83-P1 survives; the People test added)

| # | Decision | Provenance |
|---|---|---|
| D-528 | **Session A's stop-and-report in slice 8.3** (D-527): the parent §8 fault F83-P1 ("a contact written on an existing record", violating §6.5 "contacts only at creation") survives all 725 Organisation unit tests and all 248 Organisation PostgreSQL tests. The production code is correct; no test replays `RecordPerson` with another contact.<br>**The Principal: "Add the People test".** Slice 8.3 is extended by ONE test-only change in the existing `tests/Unit/Contexts/Organisation/People/Application/RecordPersonHandlerTest.php`: a replay with another contact (same recording key; same import origin) returns `already-recorded` and leaves the stored contact and its source unchanged. F83-P1 must then be killed. No production change. The rest of slice 8.3 continues under D-527. | the Principal, 2026-12-09 (AskUserQuestion: "Add the People test"); recorded by Session A |

### 11.326 Decision D-529 (the Step 8 review; fix-up 8.3b; Step 8 closes; limits carried to Step 9)

| # | Decision | Provenance |
|---|---|---|
| D-529 | **The Principal's decision on the Step 8 and Steps 6–8 review** (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit433-s5-step8-and-steps6-8-independent-review.md`, `93c6c4249`: Step 8 ACCEPT WITH CONDITIONS; Steps 6–8 READY WITH CONDITIONS).<br>**(1) "Fix-up 8.3b, then close":** test and records only.<br>• **R8-1:** the whole Organisation PostgreSQL directory run at HEAD; the evidence 53 §E and matrix R1 wording corrected (the full isolated suite has no Organisation directory).<br>• **R8-2:** a People data set whose first record has no contact; the reviewer's surviving fault R8-F4 re-planted.<br>• **R8-3:** the Membership unit baseline re-run at the branch point `331270ee6`.<br>• **R8-4, R8-5, R8-6, R8-7:** corrected.<br>**(2) Step 8 closes on Session A's run** (as D-521, D-524, D-526).<br>**(3) Carried to S-5 Step 9 as named acceptance limits, not re-litigated:**<br>• PBDIGIT-444 (the P7c GAP: personal data in production S-3 exception chains);<br>• PBDIGIT-443;<br>• the evidence 54 deviations;<br>• R5X-6 (J-5 (a));<br>• the two reason spellings (D-526 (4));<br>• R8-9 (People rules under an unchanged validation version).<br>**S-5 Step 9 needs its own GO.** | the Principal, 2026-12-09 (AskUserQuestion: "Fix-up 8.3b, then close"); recorded by Session A |

### 11.327 Decision D-530 (S-5 Step 9: the independent review only)

| # | Decision | Provenance |
|---|---|---|
| D-530 | **The Principal's GO for S-5 Step 9, REVIEW ONLY**, on ChatGPT's principal-review commission (2026-12-09) with Session A's three refinements.<br>**(1) Authorised:** a fresh, independent, read-only reviewer inspects the WHOLE S-5 implementation and its evidence, and writes a review with findings, evidence references, severity, and a recommendation (READY FOR PRINCIPAL ACCEPTANCE / ACCEPT WITH CONDITIONS / NOT READY).<br>**(2) The refinements:**<br>• a top-down reading order: plans → decisions → code → evidence 01–56, with evidence 54 read only with 55;<br>• the reviewer MAY run the isolated PostgreSQL harness (a throwaway container; no repository edits) to reproduce the Organisation PostgreSQL directory and the full suite independently;<br>• the reviewer stays read-only, and Session A saves its report and commits it.<br>**(3) Mandatory assessments:**<br>• PBDIGIT-444: trace the path and the actual exposure boundary (S-5 has no HTTP or routes caller); not a confirmed breach, no fix;<br>• PBDIGIT-443;<br>• the evidence 54/55 deviations;<br>• R8-9 (from its recorded definition);<br>• R8-4 (unexplained unless proven);<br>• the regression interpretation (identical failing sets ≠ passing suites; the raw logs are not durable).<br>**(4) NOT authorised:** code, test, migration, plan or evidence changes; remediation; merge, push, deployment, production migration; newsletter sending; treating the Step 8 closure as acceptance of S-5. **Acceptance and any merge remain separate Principal decisions.** | the Principal, 2026-12-09 (AskUserQuestion: "GO, review only, with harness"); recorded by Session A |

### 11.328 Decision D-531 (S-5 ACCEPTED for development and test, with named limits)

| # | Decision | Provenance |
|---|---|---|
| D-531 | **The Principal accepts S-5** (PBDIGIT-433, the Organisation import coordinator) **for development and test**, within the D-455 thin scope. Basis:<br>• the Step 9 independent review (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit433-s5-step9-independent-review.md`, `12fb5fc29`/`0b86e03a1`: ACCEPT WITH CONDITIONS);<br>• its four conditions, all recorded (evidence 57, worktree `75f84d1f2`; PBDIGIT-444 updated `f3cdd39f3`);<br>• the full isolated suite re-run 815/15, the failing set identical to the baseline, no errors;<br>• Organisation PostgreSQL 249/1120, reproduced independently.<br>**Accepted state:** worktree `organisation/s5-thin-import-coordinator` at `75f84d1f2`.<br>**Named limits (evidence 57 §D/§E):**<br>• **PBDIGIT-444** (an e-mail demonstrated in exception chains; scope incl. `RecordPersonHandler:78` and `PostgresImportStore::save`): **no production entry point, logger or exception reporter before resolution**;<br>• **synthetic data only**, pending a retention/erasure decision;<br>• **no actor authorisation** (S9-6): an entry point needs an authorisation design;<br>• **the connection-pooling premise** (direct or session-pooled connections only);<br>• PBDIGIT-443 (+ S9-8);<br>• the evidence 54 deviations as corrected by 55 (reading order: evidence 56);<br>• R5X-6; the two reason spellings; R8-4 (open; totals vary per run); R8-9 / S9-5; S9-3; S9-4 (disclosed, guide 13 part 9);<br>• the D-495 file-level allowance.<br>**NOT production-ready. NOT authorised:** merge, push, deployment, production migration, production data, any production entry point. **A local merge needs a separate Principal authorisation**, followed by main-tree verification. | the Principal, 2026-12-09 (AskUserQuestion: "Accept for dev/test, with limits"); recorded by Session A |

### 11.329 Decision D-532 (S-5 local merge authorised)

| # | Decision | Provenance |
|---|---|---|
| D-532 | **The Principal authorises the LOCAL merge of `organisation/s5-thin-import-coordinator` (`75f84d1f2`, the D-531 accepted state) into `election-flow-updated`.** Basis: Session A's read-only pre-merge assessment (READY WITH CONDITIONS; `git merge-tree`: 3 conflicts, none on another session's uncommitted path).<br>**(1) The resolutions:**<br>• `.claude/scripts/inject-context.sh` and `.claude/scripts/tests/test_inject_context.py`: keep the target's version (S-5's copy equals the target's earlier `eccfbb8aa`; the target has EKS-120);<br>• `developer_guide/organisation/00_index.md`: keep both rows numbered 06 (S-5's `06_s5_step1_…` and PBDIGIT-430's `06_pbdigit430_…`) unchanged; the duplicate number is disclosed, not renumbered.<br>**(2) Rules:**<br>• stage only the merge's own files; never `git add -A`; other sessions' uncommitted changes untouched;<br>• **no push**, no deployment, no production anything;<br>• D-531's limits stay in force.<br>**(3) Verification on a temporary detached worktree at the merge commit** (never in the main tree, whose `services.php` is another session's change): Organisation unit; Organisation PostgreSQL (249 expected); Architecture (72 × 08006 known; `BoundedContextMapCompletenessTest` checked); the full isolated suite (15 known); the diff scope. Then the worktree is removed.<br>**(4) Stop and report** any unexpected conflict, staged file or test difference. Rollback, if ever needed, is a `git revert -m 1` of the merge commit, and needs a Principal decision. | the Principal, 2026-12-09 (AskUserQuestion: "GO: local merge, no push"); recorded by Session A |

### 11.330 Decision D-533 (GO: plan the in-force members stage; planning only)

| # | Decision | Provenance |
|---|---|---|
| D-533 | **The Principal's GO to PLAN the "in-force members" stage** of the minimum capability (after S-5, D-531/D-532; before Newsletter R1 and the root Forum): who is a member of an organisation, in force, at a stated point in time, as the audience source for Newsletter and Forum. **Planning only (EP-03 readiness, EP-01 plan) → the Principal's approval.** No code, test, migration or data change is authorised. Canonical discovery first: the stage is already modelled as A-9 = **MEM-12** (Membership's standing read; plan Rev 2.4 approved, D-491; slice M-1 gated on S-5) **+ K-4** (Organisation's `MembersOfScopeAsAt`); existing plans are consumed or extended, never duplicated. | the Principal, 2026-12-09 ("GO: plan in-force members", after a business-language explanation); recorded by Session A |

### 11.331 Decision D-534 (in-force members plan: Rev 2, then a short check)

| # | Decision | Provenance |
|---|---|---|
| D-534 | **The Principal's decision on the Rev 1 review** (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-in-force-members-plan-rev1-review.md`, `5919b880f`: REVISE, text only). Session A writes **Rev 2 (text only)** answering P445-1 … P445-19:<br>• the two guard changes become explicit Principal questions (D-495 pattern);<br>• the full INV-K inventory (creation and preservation);<br>• Q-7 withdrawn; "covered" defined;<br>• `Application/Published/` placement; the refusal list; the S4 succession contract;<br>• the full path list reclassified.<br>**Then an independent short check; then the Principal decides the questions and approves.** Planning only; no implementation. | the Principal, 2026-12-09 (AskUserQuestion: "Write Rev 2, then short check"); recorded by Session A |

### 11.332 Decision D-535 (in-force members plan: Rev 2.1, then a brief re-check)

| # | Decision | Provenance |
|---|---|---|
| D-535 | **The Principal's decision on the Rev 2 short check** (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-in-force-members-plan-rev2-short-check.md`, `65fb0abdc`: NOT VERIFIED; the approach holds). Session A writes **Rev 2.1 (text only)**:<br>• Q-C recommends **filtering by the organisation-local date of τ** (accepted M-TDD-01 rev 4, D-210), with a calendar refusal and a pinned τ in tests;<br>• **every** port implementer found by grep;<br>• the full preservation search (MEM-12 :187);<br>• C2's real refusals mapped; other exceptions propagate;<br>• placement per the area convention;<br>• Q-A's shortfall against the least-privilege decision (MEM-12 :198) made an explicit choice.<br>**Then the briefest independent re-check, then the Principal's decisions.** Planning only. | the Principal, 2026-12-09 (AskUserQuestion: "Rev 2.1, then brief re-check"); recorded by Session A |

### 11.333 Decision D-536 (in-force members plan Rev 2.2 APPROVED; PBDIGIT-445)

| # | Decision | Provenance |
|---|---|---|
| D-536 | **The Principal approves `docs/plans/20261209-0832-in-force-members-k4-root-audience-plan.md` Rev 2.2** (`52666d440`). Basis:<br>• the review REVISE (`5919b880f`);<br>• Rev 2;<br>• the short check NOT VERIFIED (`65fb0abdc`);<br>• Rev 2.1;<br>• the re-check VERIFIED WITH OBSERVATIONS (`3e2a30843`);<br>• Rev 2.2's wording fixes.<br>**Answers, all as recommended:**<br>• **Q-1 (a):** keys from Organisation person records carrying R, with the INV-K creation and preservation inventories (plan §5 (i)–(vii));<br>• **Q-2 confirmed:** K-4a is D-354's interim root audience now, story **PBDIGIT-445**; the S-7 dependency and the PBDIGIT-403 note are updated;<br>• **Q-3 approved:** `published-language.json` lists `Membership\Application\Organisational\CoverageKnownAt`, `…\PublishedLanguage\{CoverageKnownAtAnswer, CoverageKnownAtItem, CoverageInterval, CoverageKnownAtRefusal}` and `Membership\Domain\Organisational\{PersonRef, Instant}`, for Organisation's single adapter;<br>• **Q-A (b):** an exact-file allowlist entry in `MembershipLedgerIsolationTest` for `app/Contexts/Organisation/Infrastructure/Audience/MembershipCoverageAdapter.php`, **plus** a test banning any `org_membership` string in that file; with A-3 this meets MEM-12 :198; replaced later by PBDIGIT-398;<br>• **Q-B approved:** a listing of R (`referencesCarried`) is **not a matching mechanism** under D-75 / D-392 (10); the pinned method list is extended;<br>• **Q-C confirmed** (accepted M-TDD-01 rev 4, D-210): a member of the scope is a person whose coverage, half-open `[from, to)`, contains `d = localDateAt(τ)`; lapsed and suspended members are included, ended members excluded;<br>• **Q-5:** `MembersOfScopeAsAt` only; **Q-6:** M-1 first; **Q-8:** raw intervals returned; K-4 decides no right.<br>**NOT authorised:** any implementation. **Each slice (M-1, K-4a.1, K-4a.2, K-4a.3) needs its own GO.** | the Principal, 2026-12-09 (AskUserQuestion: "Approve, all as recommended"); recorded by Session A |

### 11.334 Decision D-537 (M-1 accepted after docs fix-up M-1b; PBDIGIT-445)

| # | Decision | Provenance |
|---|---|---|
| D-537 | **The Principal's decision on the M-1 independent review** (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-m1-independent-review.md`: ACCEPT WITH CONDITIONS; M1R-1 MEDIUM, M1R-2 … M1R-10 LOW) of commit `5871233a4` (branch `membership/pbdigit445-m1-tests`, base `d1726a8da`), implemented under the Principal's "GO for M-1" (2026-12-09) after the read-only preflight and the execution-boundary clarification. **Session A makes a documentation-only fix-up M-1b, then M-1 is closed:**<br>• M-1b fixes M1R-1 (guide 48's wrong pitfall; the fault-diff comment kept as evidence and declared wrong), M1R-2, M1R-7, M1R-8, M1R-9 and M1R-10; **no test changes**, so all RED/GREEN and regression evidence stays valid;<br>• **named limits** (K-4a.2 or a later test slice): M1R-3 (unknown holder's item half asserted), M1R-4 (no item count), M1R-5 (each organisation's digest brackets only its own calls), M1R-6 (R-7 documented, not asserted);<br>• on M-1b, **M-1 is ACCEPTED for development and test** (MEM-12 Rev 2.4 §9, §11; A-9 Membership half evidenced in part: criteria 1, 3 and the read-only part of 4).<br>**NOT authorised:** the local merge into `election-flow-updated` (needs its own GO); K-4a.1 and later slices (each its own GO); push, deployment. | the Principal, 2026-12-09 (AskUserQuestion: "Docs fix-up M-1b, then close (Recommended)"); recorded by Session A on the M-1 branch |

### 11.335 Decision D-538 (M-1 merged locally into `election-flow-updated`; PBDIGIT-445)

| # | Decision | Provenance |
|---|---|---|
| D-538 | **The Principal authorises the local merge of M-1** (branch `membership/pbdigit445-m1-tests`: `5871233a4` tests, `78418c0c0` M-1b docs) into `election-flow-updated`, **by the method Session A proposed**: a guarded fast-forward (`git update-ref` with old value `d1726a8da`), per-path index and file updates for M-1's 87 paths, and the other sessions' exact uncommitted patches re-applied to the two shared files; criterion: `DEVELOPMENT-STATUS.md` diff byte-identical, `00_index.md` changed lines identical (M-1's row becomes context). The D-532 `git merge` could not run (two shared files had uncommitted edits).<br>**Outcome (Session A, 2026-12-09):** fast-forward `d1726a8da` → `78418c0c0` (merge-tree clean; tree `69a50852a…` = M-1's); 83 uncommitted main-tree entries identical before and after, none staged; both criteria met at the merge. **Verification of `78418c0c0`** (M-1 worktree, clean at that commit; failing names compared): Membership unit 928 tests, the same 69 errors; Architecture the same 72 (= evidence 58); Organisation unit OK 731; full harness 816 tests, the same 15 failures, 0 errors (= evidence 58, PBDIGIT-432). **No new failures beyond the known pre-existing set.**<br>**Disclosed:** after the merge, the project's Stop hook `development-status-sync.sh` regenerated `DEVELOPMENT-STATUS.md`'s AUTO-STATUS block (HEAD, commits ahead, next free number) in the working copy, so that uncommitted diff now shows the new HEAD instead of `d1726a8da`. It is the hook's automatic block, not manual work; it was not reverted.<br>**NOT authorised:** push; K-4a.1 (its own GO); removal of the temporary worktrees. | the Principal, 2026-12-09 (AskUserQuestion: "GO: fast-forward + 00_index criterion (Recommended)"); recorded by Session A |

**Correction to D-538 (2026-12-09, Session A, by the Principal's instruction after the read-only post-merge preflight; D-538's text above is not rewritten):**
- **`DEVELOPMENT-STATUS.md`:** D-538 calls its uncommitted change another session's work. **It was not.** Before and after the merge, the file's only uncommitted change lay inside its AUTO-STATUS block (lines 47–60), regenerated by the Stop hook `development-status-sync.sh`. No manual work of any session was in that file.
- **`engineering/verification/observations/test-presence.jsonl`:** D-538 does not mention it. The commit hook appended one line for `74daa8ac9` (17:12:22Z; valid JSON; unique; still uncommitted). That the file's earlier uncommitted content stayed intact is **inferred** (an append-only diff, one new line), **not proven byte for byte**: no snapshot was taken before that commit. The two M-1 commits made in the M-1 worktree left no entry in either copy; the cause is not established.
- **Process:** Session A continued to the records commit after an integrity stop condition. The side effects proved benign; the continuation was nevertheless a deviation. From now on: stop, preserve the index state, and ask the Principal.

### 11.336 Decision D-539 (GO for K-4a.1, with four port-owned types added to the path list; PBDIGIT-445)

| # | Decision | Provenance |
|---|---|---|
| D-539 | **The Principal gives the GO for slice K-4a.1** (R2) of `docs/plans/20261209-0832-in-force-members-k4-root-audience-plan.md` Rev 2.2 (D-536), after the post-merge integrity preflight. **Path-list amendment:** the plan's §8 names no Organisation-owned type for what `MembershipCoveragePort` returns, and D-536's guard exceptions (Q-A, Q-3) cover only the adapter file, so the port may not return Membership's types. Added, all R2 by the classifier, following the Calendar precedent (`Application/Calendar/Ports/` holds its own value types): `app/Contexts/Organisation/Application/Audience/Ports/MembershipCoverageReading.php`, `MembershipCoverageItem.php`, `CoverageSpan.php`, `MembershipCoverageRefusal.php`. Only the adapter imports Membership's 7 published types (Q-3).<br>**Conditions (the Principal's reviewer's execution instruction):** a dedicated worktree and branch from the verified merged state; test-first; the main tree untouched; **stop on any integrity failure, preserve the index, ask**; no `MembersOfScopeAsAt` (K-4a.2); M1R-3 … M1R-6 remain named limits; independent read-only review; then stop.<br>**NOT authorised:** K-4a.2, K-4a.3, merging K-4a.1 (its own GO), push, deployment. | the Principal, 2026-12-09 (AskUserQuestion: "GO, with the 4 port types (Recommended)"); recorded by Session A |

### 11.337 Decision D-540 (K-4a.1 accepted after fix-up K-4a.1b; PBDIGIT-445)

| # | Decision | Provenance |
|---|---|---|
| D-540 | **The Principal's decision on the K-4a.1 independent review** (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-k4a1-independent-review.md`: ACCEPT WITH CONDITIONS; no blocker or major) of commit `aa07431e0` (branch `organisation/pbdigit445-k4a1`, base `38e7f7c41`), implemented under D-539. **Session A makes a documentation-only fix-up K-4a.1b, then K-4a.1 is closed:**<br>• fixed: K41R-1 and K41R-2 (guide 14 overclaims), K41R-3 and K41R-4 (evidence headings; the Organisation PostgreSQL directory re-run on the committed `aa07431e0`);<br>• **named limits** for K-4a.2 or later: K41R-5 (the adapter's two fail-closed checks untested; unreachable through the real C2), K41R-6 (`refused()` does not enforce which refusal carries `closedThrough`), K41R-7 (the in-memory double's order untested);<br>• **recorded:** guide 14 part 1 is written under the standing developer-guide Definition of Done, not as K-4a.3's work (K41R-8); one scripted `app/` edit was a **process deviation** against the manual-editing rule, with no code consequence (K41R-9);<br>• on K-4a.1b, **K-4a.1 is ACCEPTED for development and test.**<br>**NOT authorised:** merging `organisation/pbdigit445-k4a1` (its own GO); K-4a.2 and K-4a.3 (each its own GO); push, deployment. | the Principal, 2026-12-09 (AskUserQuestion: "Fix-up K-4a.1b, then close (Recommended)"); recorded by Session A on the K-4a.1 branch |

### 11.338 Decision D-541 (K-4a.1 merged locally into `election-flow-updated`; PBDIGIT-445)

| # | Decision | Provenance |
|---|---|---|
| D-541 | **The Principal authorises the local merge of K-4a.1** (branch `organisation/pbdigit445-k4a1`: `aa07431e0` code, `e66666c76` K-4a.1b docs) by the guarded fast-forward method of D-538.<br>**Outcome (Session A, 2026-12-09):** read-only preflight first (fast-forward possible; merge-tree clean; one overlap, `DEVELOPMENT-STATUS.md`, whose uncommitted change is only the Stop hook's AUTO-STATUS block; the main tree had 84 entries, the new one being another lane's untracked `docs/eks/business_strategy/`, untouched). `update-ref` `38e7f7c41` → `e66666c76` (49 added, 19 modified); per-path updates; the AUTO-STATUS diff re-applied **byte-identical except git's blob-hash line**; 84 entries identical, none staged. **Verification of `e66666c76`** (the K-4a.1 worktree, clean at that commit; failing names compared with the M-1 baseline): Organisation unit OK 744; Architecture the same 72; Membership unit the same 69; full harness 816 tests, the same 15 failures, 0 errors; Organisation PostgreSQL OK 253 on `aa07431e0`, valid for `e66666c76` because K-4a.1b changed no code or test file. **No new failures beyond the known pre-existing set.**<br>**NOT authorised:** push; K-4a.2 (its own GO). | the Principal, 2026-12-09 (AskUserQuestion: "GO: guarded fast-forward (Recommended)"); recorded by Session A |

### 11.339 Decision D-542 (GO for K-4a.2, with two published types added to the path list; PBDIGIT-445)

| # | Decision | Provenance |
|---|---|---|
| D-542 | **The Principal gives the GO for slice K-4a.2** (R2) of `docs/plans/20261209-0832-in-force-members-k4-root-audience-plan.md` Rev 2.2 (D-536), after K-4a.1's acceptance (D-540) and merge (D-541): `MembersOfScopeAsAt` (root check; the organisation-local date of τ; chunking at one τ; every refusal; no empty-on-refusal; propagation), the INV-K inventory test, the S4 contract test, and the PostgreSQL end-to-end test with a pinned τ. **Path-list amendment:** §5 returns "the members" with their raw intervals, but §8 names no published type for a member or an interval. Added, R2, so that the published contract stays independent of the internal port (K-4a.1's `MembershipCoverageItem`/`CoverageSpan` remain adapter-side): `app/Contexts/Organisation/Application/Published/MemberOfScope.php` (the person reference as a string; coverage, in force, suspended) and `app/Contexts/Organisation/Application/Published/ScopeInterval.php` (`[from, to)`, raw). Pre-check: the INV-K pinned sets (i)–(iv) still equal the plan's.<br>**Conditions:** a dedicated worktree and branch from the merged state; test-first; the main tree untouched; stop on any integrity failure, preserve the index, ask; K41R-5 and K41R-7 pinned where K-4a.2 reaches them; M1R-3 … M1R-6 remain named limits; independent read-only review; then stop.<br>**NOT authorised:** K-4a.3, merging K-4a.2 (its own GO), push, deployment. | the Principal, 2026-12-09 ("GO for K-4a.2"; AskUserQuestion: "Add 2 published types (Recommended)"); recorded by Session A |

### 11.340 Decision D-543 (K-4a.2 accepted after fix-up K-4a.2b; PBDIGIT-445)

| # | Decision | Provenance |
|---|---|---|
| D-543 | **The Principal's decision on the K-4a.2 independent review** (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-k4a2-independent-review.md`: ACCEPT WITH CONDITIONS; no blocker or major) of commits `ee096b456` and `8d893d94d` (branch `organisation/pbdigit445-k4a2`, base `7362e9470`), implemented under D-542. **Session A makes fix-up K-4a.2b (tests and docs; no behaviour change), then K-4a.2 is closed:**<br>• **K42R-1:** `person-store-unavailable` leaves the S4 succession contract (it exists because K-4a's keys come from Organisation's person records; S4 may derive keys otherwise) and becomes a K-4a-own test; fault Q6 re-run and still caught;<br>• K42R-2, K42R-3: the contract's hook docs; contract tests for the boundary refusal carrying its boundary and for a gap between coverage spans;<br>• K42R-8: a person-store propagation test; INV-K's unscanned roots named;<br>• K42R-7: `MembersOfScopeAnswer::members()` documents that order is not part of the contract (a docblock; no behaviour change);<br>• K42R-4, K42R-5, K42R-6, K42R-9: wording (fixtures stated: scripted clock, registry and factory bindings, `FakeAuthority`; README corrections; plan §12);<br>• **named limits:** `MembersOfScopeAnswer::refused()` does not enforce which refusal carries closedThrough (as K41R-6); no test that a calendar exception propagates; Ada carries two expectations end to end;<br>• on K-4a.2b, **K-4a.2 is ACCEPTED for development and test.**<br>**NOT authorised:** merging `organisation/pbdigit445-k4a2` (its own GO); K-4a.3 (its own GO); push, deployment. The INV-K fault worktree `../nrna1-k4a2-invk-faults` is left for the Principal. | the Principal, 2026-12-09 (AskUserQuestion: "Fix-up K-4a.2b (tests+docs), then close (Recommended)"); recorded by Session A on the K-4a.2 branch |

### 11.341 Decision D-544 (K-4a.2 merged locally into `election-flow-updated`; PBDIGIT-445)

| # | Decision | Provenance |
|---|---|---|
| D-544 | **The Principal authorises the local merge of K-4a.2** (branch `organisation/pbdigit445-k4a2`: `ee096b456`, `8d893d94d`, `9813dc5f0`, `02c7ae6a4`) by the guarded fast-forward method (D-538, D-541), and, when the CEH session's uncommitted lines in `.claude/sessions/2026-12-09.md` could not be re-applied automatically (both appended at the file's end), decides that **those 5 lines go, byte-identical and uncommitted, at the end of the merged file**.<br>**Outcome (Session A, 2026-12-09):** preflight (fast-forward possible; merge-tree clean; 75 paths, 67 added, 8 modified; overlaps: the session log and `DEVELOPMENT-STATUS.md`'s AUTO-STATUS block); `update-ref` `7362e9470` → `02c7ae6a4`; per-path updates; the AUTO-STATUS diff identical except git's blob-hash line; the CEH lines identical, appended at the end; 86 main-tree entries identical (the two new since the K-4a.2 GO are the CEH session's), none staged. **Verification:** the merged code equals `9813dc5f0` (Organisation unit OK 769, Architecture the same 72, Organisation PostgreSQL OK 256 on that commit); the full harness ran on `ee096b456` (816, the same 15, 0 errors) and the changes since lie outside its directories. **No new failures beyond the known pre-existing set.**<br>**NOT authorised:** push; K-4a.3 (its own GO); worktree cleanup. | the Principal, 2026-12-09 ("merge nrna1-pbdigit445-k4a2"; AskUserQuestion: "At the end, after K-4a.2's entries (Recommended)"); recorded by Session A |

### 11.342 Decision D-545 (GO for K-4a.3, the PBDIGIT-445 close-out)

| # | Decision | Provenance |
|---|---|---|
| D-545 | **The Principal gives the GO for slice K-4a.3** of `docs/plans/20261209-0832-in-force-members-k4-root-audience-plan.md` Rev 2.2 (D-536): guide 14's close-out, the evidence, the five-context regression, the records. **Records and verification only; no production or test code.** Done directly on `election-flow-updated` with explicit paths (no merge needed); other sessions' uncommitted lines kept by the blob method.<br>**Outcome (Session A, 2026-12-09):** the merged `dac48a384` against the pre-PBDIGIT-445 baseline `d1726a8da`, both in temporary detached worktrees: unit Organisation OK 731 → 769, Membership 921 → 928 (the same 69), Governance 809 (the same 13), Identity OK 41, Platform OK 202; Organisation PostgreSQL OK 256; full harness 816 (the same 15, 0 errors); Architecture 558 (the same 72). **No new failures beyond the known pre-existing set.** Evidence `docs/publicdigit/organisation/evidence/2026-12-09-pbdigit445-k4a3/`; guide 14 part 3 (A-9: evidenced at the development-and-test level on both halves; "Communication and Deliberation consume K-4 only" awaits S-7, which re-proves A-9, D-489 (3)).<br>**NOT decided here:** closing PBDIGIT-445 (the Principal, after the independent review); S-7 (its own plan and GO); push. | the Principal, 2026-12-09 ("K-4a.3 close-out"); recorded by Session A |

**Correction to D-545 (D-546; review K43R-1; D-545's text is not rewritten):** D-545's "A-9: evidenced at the development-and-test level on both halves" overstates. Correct: **A-9 is evidenced in part on both halves**, at the development-and-test level. Open: (a) the Membership half's "no second authority" awaits the PBDIGIT-398 guard, and its read-only evidence holds only while R-7 holds (M1R-6); (b) "Communication and Deliberation consume K-4 only" awaits S-7, which re-proves A-9 (D-489 (3)).

### 11.343 Decision D-546 (PBDIGIT-445 CLOSED for development and test)

| # | Decision | Provenance |
|---|---|---|
| D-546 | **The Principal closes PBDIGIT-445 (in-force members: MEM-12 M-1 and Organisation's K-4a interim root audience) for development and test**, after the close-out review (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-k4a3-independent-review.md`: ACCEPT WITH CONDITIONS; no blocker or major) and the wording fixes K43R-1 … K43R-7 (the correction note to D-545 above; guide 14 part 3; the K-4a.3 evidence README; plan header and §11/§12; records).<br>**Closed:** M-1 (D-537, D-538), K-4a.1 (D-540, D-541), K-4a.2 (D-543, D-544), K-4a.3 (D-545); all merged locally into `election-flow-updated`; the five-context regression shows no new failures beyond the known pre-existing set.<br>**Not claimed:** A-9 satisfied (evidenced in part; open items above); production readiness; push.<br>**Carried forward:** the named limits in the four reviews' Disposition columns (authoritative); PBDIGIT-398 (the per-symbol guard); `AdmitMemberHandler` must state INV-K when its journey is designed; S4-f must extend `MembersOfScopeAsAtContract` (PBDIGIT-403).<br>**Next:** S-7 Newsletter R1 (its own plan and GO); the temporary worktrees await the Principal's cleanup decision. | the Principal, 2026-12-10 (AskUserQuestion: "Fix wording, then close (Recommended)"); recorded by Session A |

### 11.344 Decision D-547 (GO for S-7 Newsletter R1 planning only)

| # | Decision | Provenance |
|---|---|---|
| D-547 | **The Principal gives the GO for S-7 Newsletter R1 planning and read-only discovery only**, after PBDIGIT-445's closure (D-546), following the Principal's reviewer's instruction. Session A produced `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 1 (PROPOSED): Communication as a new context; R1 per D-351 (3) and D-367; ports over K-4, K-7, K-5 and the contact read; a `.test`-only development mail adapter; no production entry point (D-455, PBDIGIT-444); no real sending (D-489); eleven open decisions Q-1 … Q-11 for the Principal (τ; the `Day` for K-5/K-7; applying K-7; the contact shape vs T-4; the Communication guard; the published-language listing; opt-out in R1; the mail adapter; body format; S-6 completeness; the story PBDIGIT-446). Risk tier R2 by the classifier; the delivery slice recommended as R3-equivalent.<br>**NOT authorised:** any code, test, migration, configuration, sending, merge, push, deployment or worktree cleanup; any slice. Next: an independent review of the plan, then the Principal's decisions. | the Principal, 2026-12-10 (the reviewer's "GO: plan S-7" instruction, adopted by the Principal); recorded by Session A |

### 11.345 Decision D-548 (S-7 Newsletter R1 plan APPROVED; ADR; PBDIGIT-446; C-0 authorised)

| # | Decision | Provenance |
|---|---|---|
| D-548 | **The Principal approves `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 2.4.1** (review trail: Rev 1 REVISE; Rev 2 verified with observations; Rev 2.1 and Rev 2.3 accept with conditions; Rev 2.4 verified with observations; the Principal's reviewer's reviews of Rev 1 and Rev 2.2), **adopting the Principal's reviewer's recommended answers:** Q-1 **(d)** τ from an additive published `OrganisationCalendarQuery::now()` (O-1; D-418 (3) single reader); Q-2 the organisation-local day of τ; Q-3 K-7 applied only after Governance resolves D-368 F5/F6; **Q-4 (a): for R1, D-216 (2), blueprint T4-4 and M-TDD-01 rev 4 delivery-protocol rows 3 and 9 are amended** (no contact reference in the snapshot; `PersonContactQuery` at delivery; delivery records keep personRef, state, reason, times); Q-5 the wide Communication guard first; Q-6 only Application published types listed, never Domain types; Q-7 per-series opt-out by the member, re-subscribe allowed, counts only for editors; Q-8 a `.test`-only development adapter and a refusing default; Q-9 plain text; Q-10 S-6 done for the pilot (S-7 does not exercise sign-in); Q-11 story **PBDIGIT-446**; Q-12 **(a)** a separate Governance story G-1 (proposed PBDIGIT-447) before C-2, D-408 kept; Q-13 **(b)** Governance owns designation and authority; sending by K-5 `sendNewsletter`; the authority for establishing, drafting and closing a series is decided in G-1 (D-300 B undecided); Q-14 no route, controller, command, job, scheduler, logger or exception reporter; **Q-15 (a) as corrected: for R1, M-TDD-01 rev 4 rows 4–6 are amended** (`outcome-unknown`, never retried automatically and never success; retry narrowed to bounded `failed`; blueprint T4-5 kept; accepted risk: loss rather than duplication until provider idempotency exists).<br>**ADR** `docs/publicdigit/adr/ADR_20261210_1200_Communication_Context_And_Newsletter_R1_Boundaries.md` ACCEPTED. **Slice C-0 authorised** (the guard first; the context skeleton; test-first; independent review; then stop).<br>**NOT authorised:** C-1 … C-5, G-1, O-1 (each its own GO); push; real sending; any production entry point. | the Principal, 2026-12-10 ("follow the suggestions … if you agree with the plan write ADR first and the plan then start for the implementation", adopting the Principal's reviewer's decision table); recorded by Session A |

### 11.346 Decision D-549 (PBDIGIT-446 C-0 CLOSED; the guard's open findings carried into C-1)

| # | Decision | Provenance |
|---|---|---|
| D-549 | **C-0 of PBDIGIT-446 is CLOSED for development and test**: the Communication boundary guard `tests/Architecture/CommunicationBoundaryTest.php` (first test of the context), the skeleton `app/Contexts/Communication/README.md`, the `communication` entry of `bounded-contexts.yaml`, guide `developer_guide/communication/01`, evidence `docs/publicdigit/communication/evidence/2026-12-10-pbdigit446-c0` and `…-c0b`. Branch `communication/pbdigit446-c0`: `0d0cf39f6` (C-0), `626f64b77` and `21876577d` (the fix-up C-0b, on the Principal's GO "fix-up C-0b, all 9, then close"). Review trail: C-0 ACCEPT WITH CONDITIONS (C0R-1 … 9); re-check 1 VERIFIED WITH OBSERVATIONS (C0bR-1 … 6, completed); re-check 2 VERIFIED WITH OBSERVATIONS, nothing blocks closing. **Carried into C-1 as its first RED, before C-1's first PHP file:** C0b2R-1 (whitespace around the group separator), C0b2R-2 (a comment in `use`; lower-case namespace folders), C0b2R-3 (guide: the folder check fails closed and depends on the file system), C0b2R-4 (decide aliases of published classes; align the guide on Shared), C0b2R-5 (a PCRE error must fail closed) — **by replacing import-text matching with name resolution through PHP's tokenizer**; C0b2R-6 recorded as known limits. **NOT authorised:** the merge into `election-flow-updated` (the Principal's separate decision); C-1, G-1, O-1, C-2 … C-5 (each its own GO). | the Principal, 2026-12-10 ("Close C-0; token-based guard first in C-1"); recorded by Session A |

**Addendum to D-549 (2026-12-10; the decision text is unchanged):** the Principal's reviewer's assessment of C-0b (`docs/publicdigit/architecture/reviews/2026-12-10-pbdigit446-c0b-principal-review-and-response.md`) adds two items to C-1's first RED, verified as open: (a) **C0R-6 in full** — an explicit, repository-grounded allowlist of the other contexts' **published** Application contracts (today Organisation `Application\Published\…`; Governance's after G-1), replacing "any Application namespace"; (b) **an exact class inventory** for the membership-family and legacy-newsletter models and classes, replacing the families `Member\w*` and `…Newsletter…`. The assessment's "do not close C-0" was written against an earlier state; D-549 stands unless the Principal reopens it as C-0c.


### 11.347 Decision D-550 (PBDIGIT-446 C-0 merged locally into `election-flow-updated`)

| # | Decision | Provenance |
|---|---|---|
| D-550 | **GO — local integration of PBDIGIT-446 C-0**, limited to: revalidate the HEADs, a clean index, the merge tree and the working-tree status immediately before merging; an ordinary two-parent `git merge --no-ff` of `communication/pbdigit446-c0` into `election-flow-updated` only if all preconditions match the reviewed evidence; exactly one append-only test-presence observation by the canonical observer; verify the parents, the 48-added/1-modified change set, other sessions' work, and the guard and context-map tests in a separate worktree; record. **Strict boundaries:** no push, deployment, rebase or history rewrite; no cleanup of branches or worktrees; no C-1 or other implementation; no unrelated files; stop on any failed precondition.<br>**Executed (Session A, 2026-12-10):** merge **`d3c5c0671`** (parent 1 `2cc01e75d`, parent 2 `21876577d`; tree `f7204256b` = the trial tree; 48 A + 1 M); the 88 uncommitted entries of other sessions unchanged; one test-presence line (2,612 → 2,613, prefix byte-identical); `CommunicationBoundaryTest` OK (73), `BoundedContextMapCompletenessTest` OK (7) at `d3c5c0671`. Evidence `docs/publicdigit/communication/evidence/2026-12-10-pbdigit446-c0-merge/`. The Architecture suite was not re-run; its last result is a baseline comparison (72 × 08006), not a clean pass. **NOT authorised:** push; cleanup; the C-1 plan's approval and C-1; G-1; O-1; C-2 … C-5. PBDIGIT-444 remains a production blocker. | the Principal, 2026-12-10 (the Principal's reviewer's "Principal decision D-550: GO — local integration of PBDIGIT-446 C-0", forwarded with "follow the prompts"); recorded by Session A |


### 11.348 Decision D-551 (Newsletter R1 prerequisites: the architectural decisions on C-1, O-1 and G-1; PBDIGIT-446, PBDIGIT-447, PBDIGIT-448, PBDIGIT-450)

| # | Decision | Provenance |
|---|---|---|
| D-551 | **The Principal decides the architectural questions of the Newsletter R1 prerequisite plans. No implementation GO is implied by this decision.** Decided on the final decision package (`docs/publicdigit/architecture/reviews/2026-12-11-newsletter-r1-prerequisites-decision-package.md` §0, Rev 3, blob SHA-256 `b0fb4d9c…8639`), which describes C-1 Rev 2.4.10 (`2a3a7578…7f61`), O-1 Rev 1.5.1 (`27716df3…ad61`) and G-1 Rev 2.6 (`91356aae…7451`) at commit `68aa6ecc9`.<br>**C-1 (PBDIGIT-446):**<br>• **Q-C1-10 (i):** an exact Domain function allowlist of **129 functions** (Appendix A = Appendix B; L6 at run time).<br>• **Q-C1-11 (a):** no date class in the Communication Domain; τ is `int` epoch µs and d a `Y-m-d` string; D-20's public-input type allowlist and `final` Domain classes; no public `array`/`iterable`/`mixed`/`object` input. The plan keeps its stated limit: static name and type rules are not runtime object-flow analysis.<br>• **Q-C1-12 (a):** no `iterator_to_array`, no `ctype_*`; literal `'UTF-8'` for `mb_*`; named permitted sort flags only; a statically checked `sprintf`/`vsprintf` grammar; PCRE without `/u` a stated limit.<br>• **Q-C1-13 (b):** `%e` and `%E` **remain refused** (minimum permitted capability; no C-1b need); negative tests prove the refusal; runtime checks (L8) cover the admitted conversions only.<br>**O-1 (PBDIGIT-448):**<br>• **Q-O1-1 YES:** no stored time zone → `NotEstablished`; the clock is not read; no PHP, system or application fallback.<br>• **Q-O1-2 (b):** C-2 lists the types it first imports (D-408 and S-7 Q-6/§8 unchanged); O-1 lists nothing.<br>**G-1 (PBDIGIT-447):**<br>• **Q-G1-1 (b)** root unit through Governance's port; **Q-G1-2 (a)** D-161 labels and scope statement; **Q-G1-5 (c)** in-scope corrections, remainder PBDIGIT-449; **Q-G1-6 (b)** C-2 lists the Governance types it first imports (D-408); **Q-G1-7 (a)** malformed input throws before reads (malformed → exception; unauthorised → NotAuthorised; not establishable → Unknown; infrastructure failure → propagates); **Q-G1-8 (a)** Governance port and Infrastructure adapter; **Q-G1-9 (a)** no closing operation in R1 — Communication invents none; Governance stays responsible for series status.<br>• **Q-G1-3 (c):** D-158's distinction is kept — (1) a committee decision **establishes** the newsletter series; (2) a committee decision **designates** its editor (D-361's part names person, series and unit and does **not** establish the series); (3) Governance **evaluates** whether the designated editor may draft or send. **Drafting and sending require a designated editor and an established, not-ended series.** **Send authority = K-5 `sendNewsletter` ∧ series established ∧ not ended, composed inside Governance**; the editor/drafting answer requires the same series condition.<br>• **Refinement of ADR `ADR_20261210_1200` §2 item 5 and D-367** (both said sending is authorised by K-5 `sendNewsletter`): the published `NewsletterSendAuthority` answer includes the series condition; K-5 remains Governance's internal authority evaluation; **K-5's existing published contract and behaviour are unchanged**. D-158, D-408 and S-7 are not changed.<br>• **Communication consumes `NewsletterSendAuthority` and `NewsletterEditorDesignation` only, never K-5 (`FunctionalOfficeAuthorityCheck`) directly**, and never combines Governance facts itself.<br>• **Q-G1-3 implementation (a1):** a shared designation evaluation internal to Governance, used by K-5 and G-1c; not via the `sendNewsletter` act; not a second authority owner; K-5 protected by regression tests.<br>• **Q-G1-4:** D-433 Q-6 extended — editor designations' and tenures' `PersonRef` is Identity's organisation-scoped R (`OrganisationPersonRef`, the 32-hex string), held by Governance as an opaque `PersonRef`, never importing Identity's Domain type; not `ContextPersonRef`.<br>• **PBDIGIT-450** (the Governance-owned series-establishment decision and an internal, unpublished series-status evaluation) **is a prerequisite of G-1a and G-1c**; it needs a GO to prepare its plan and, after an independent review, a **separate** implementation GO. G-1a and G-1c each need their own GO after PBDIGIT-450 is accepted; G-1b may proceed independently.<br>**Gates (unchanged):** separate implementation GOs for C-1a, O-1, G-1b; C-1b after C-1a's acceptance; C-2 after O-1, all of G-1 and PBDIGIT-450 are accepted. **Worktree cleanup is not authorised** (a separate decision). | the Principal, 2026-12-11, on the Principal's reviewer's "Principal review — Newsletter R1 final decision package" |

### 11.349 Decision D-552 (Newsletter R1: GO-1, GO-2, GO-3 granted; PBDIGIT-450 plan accepted with Q-450-1 … 7; G-1 Rev 2.8 accepted; PBDIGIT-446, PBDIGIT-447, PBDIGIT-448, PBDIGIT-450)
| # | Decision | Provenance |
|---|---|---|
| D-552 | **The Principal decides the Newsletter R1 GO requests** (`docs/publicdigit/architecture/reviews/2026-12-11-newsletter-r1-go-requests.md`, at `5e3c35e6d`; plan checksums in its §1).<br>**(1) Implementation GOs granted, each independently:**<br>• **GO-1 — C-1a** (the Communication dependency guard; C-1 plan Rev 2.4.11; no C-1b);<br>• **GO-2 — O-1** (Organisation's published `now()`; O-1 plan Rev 1.5.2; no change to `today()`, `localDateAt()` or the publication list);<br>• **GO-3 — G-1b** (the Governance participation answer; G-1 plan Rev 2.8 §4 G-1b, §8a; no G-1a, G-1c, root-unit port or K-5 change).<br>Each runs in its own worktree from a recorded base commit with a recorded baseline, strict TDD (behavioural RED, minimum GREEN), regression by test name and architecture checks; then independent review and the Principal's acceptance.<br>**(2) GO-4 (i): the PBDIGIT-450 plan Rev 1.4 is accepted**, with **Q-450-1 (a)**, **Q-450-2 (a)**, **Q-450-3 (c)**, **Q-450-4 (a)**, **Q-450-5 (a) under reading (i)** — D-158's "committee" is read consistently with D-58's "competent Governance organ", so the part's competence evaluation is the test (an interpretation of the existing decisions, recorded as such), **Q-450-6 (a)**, **Q-450-7 (c)** — limited to the Newsletter R1 answers G-1a and G-1c, not a Governance-wide solution (PBDIGIT-451 stays separate).<br>**(3) G-1 plan Rev 2.8 is accepted** (its head re-check, G-T12, applies because Q-450-7 (c) is ruled).<br>**Not authorised:** PBDIGIT-450 implementation (GO-4 (ii) follows the reviewed revision of GO request §5a (2)/(3)); G-1a, G-1c, C-1b, C-2; PBDIGIT-451; merge, push, deployment, cleanup. | direct, 2026-12-11 (Principal's answers in Session A: GO-1, GO-2, GO-3 granted; "Accept, Q-450-5 (i)"; "(c) + accept G-1 2.8") |

### 11.350 Decision D-553 (Newsletter R1 acceptance: G-1b accepted; O-1 pending evidence; C-1a not accepted yet; PBDIGIT-446, PBDIGIT-447, PBDIGIT-448)
| # | Decision | Provenance |
|---|---|---|
| D-553 | **The Principal decides acceptance of the three D-552 slices**, each independently:<br>**(1) G-1b / PBDIGIT-447 — ACCEPTED** (branch `governance/pbdigit447-g1b`: `851aba3b7`, `4cbb16d38`, `49d6ca4d1`), with the limitations retained: the published factories validate the standings only (`day`, `source`, `label`, `reason` are not validated; G1bR-4); the recorded process deviations stay documented (Step 0 not in the plan; the evidence folder name; records outside the branch; G1bR-7).<br>**(2) O-1 / PBDIGIT-448 — ACCEPTANCE PENDING EVIDENCE:** Session A provides evidence that each behavioural test went RED genuinely before implementation, and the consequences of running the failing tests as one batch. Step 0 stays a documented process deviation. **Production code is not changed merely to eliminate the deviation.**<br>**(3) C-1a / PBDIGIT-446 — NOT ACCEPTED YET:** Session A prepares the plan amendment for C1aR-2, resolves C1aR-3, C1aR2-1 and the two plan contradictions (`\sprintf()` without arguments against F10 (i); the non-existent `Illuminate\Support\collect`), and submits the revised plan for independent review **before requesting further implementation authorisation**.<br>**Acceptance does not authorise** merging, pushing, cleanup or dependent implementation (C-1b, C-2, G-1a, G-1c); each needs its own explicit authorisation. **All branches, commits and review evidence are preserved.** | direct, 2026-12-12 (Principal's answers in Session A: "Accept G-1b"; "Adopt both" — the reviewer's positions on O-1 and C-1a adopted as decisions), on the Principal's reviewer's acceptance recommendation |

### 11.351 Decision D-554 (Newsletter R1: O-1 accepted; C-1 Q-C1-14 … 18 ruled (a); GO for the C-1a revision C-1a-r; PBDIGIT-446, PBDIGIT-448)
| # | Decision | Provenance |
|---|---|---|
| D-554 | **(1) O-1 / PBDIGIT-448 — ACCEPTED** (branch `organisation/pbdigit448-o1`: `b9d7223c3`, `30e5f169f`, `206d9e988`, `c0ed33a18`), on the per-test RED evidence (README §7: each of the 11 tests RED alone against Step 0, 0 errors, reasons identical to the batch). **Two process deviations are recorded permanently:** (i) the declaration-only first step (Step 0) was added although the plan did not specify it; (ii) the failing tests were executed as one batch, not individually. The historical record is not rewritten and does not claim exact compliance with the planned TDD sequence.<br>**(2) C-1 plan Rev 2.4.14 (`2e1da014d`) — Q-C1-14 (a), Q-C1-15 (a), Q-C1-16 (a), Q-C1-17 (a: ratified), Q-C1-18 (a).** Recorded explicitly: the callable-method restriction (F10 (j): `__invoke`, `call`, `bind`, `bindTo`, `uasort`, `uksort`, and `unserialize`, `__unserialize`, `__wakeup`) is an **intentional fail-closed architectural restriction that applies even to the Domain's own methods** of those names — not a PHP language requirement; callable-array evaluation follows **PHP's actual key normalisation**, and the bool/float-key relaxation has explicit behavioural tests (CE-18) on the resulting array semantics; **the stated limitations remain limitations** and are not presented as closed routes.<br>**(3) GO granted — the C-1a revision slice C-1a-r**, narrowly: the same branch `communication/pbdigit446-c1a`, exact base `8700caeff`; only the Rev 2.4.14 changes (§34, §34.8, §34.9); strict TDD with **eight individual recorded RED runs in the fixed order** of §34.8 R2412-8; the planned planted faults and controls; minimum implementation; regression and architecture checks by test name; complete evidence; independent review; then the complete C-1a slice returns to the Principal for acceptance.<br>**C-1a itself is not accepted** (D-553 (3) stands until that acceptance). **Not authorised:** merge, push, worktree cleanup, C-1b, other Newsletter slices, PBDIGIT-450 or PBDIGIT-451 implementation, any additional scope. | direct, 2026-12-12 (Principal's answers in Session A: "Accept O-1"; "(a) on all five"; "Grant GO"), on the Principal's reviewer's recommendation |

### 11.352 Decision D-555 (C-1a after C-1a-r: C1arR-1 closed, I1 and I2 narrowed, P1/P2 recorded, acceptance withheld pending the follow-up C-1a-f; PBDIGIT-446)
| # | Decision | Provenance |
|---|---|---|
| D-555 | **(1) C1arR-1 — CLOSE.** In the Communication Domain, a class declaration (named or anonymous) that **extends** an internal class which is, or descends from, an internal class whose constructor has a class-name parameter (today `IteratorIterator` and its internal descendants, computed by Reflection and pinned) is refused. This closes all four routes: the reviewer's three (`parent::__construct` with a runtime name; a named subclass inheriting the constructor; an anonymous subclass) and a fourth found by Session A and verified at runtime (a subclass of a descendant such as `FilterIterator` calling `\IteratorIterator::__construct($i, $c)` directly, which autoloads the runtime name). `new` of those classes stays governed by F10 (h′) and is not further restricted.<br>**(2) I1 — NARROWED.** Outside callable positions, the method part of a two-item array is refused only when it contains `::` (a scope-qualified method name, the only form that changes which class resolves the method). Ordinary data such as `implode(' ', [$this->first, 'von Neumann'])` is allowed. Callable positions stay strict (plain identifier). The reviewer's position-only wording was **not** adopted: a plain-argument array can still be called later by code outside the Domain, so the plain-argument check remains, narrowed by content.<br>**(3) I2 — NARROWED.** In C1aR2-1 a string counts as class-like only if it can resolve to a class: it contains `\`, names a loaded class-like, starts with `App\`, is a registered alias (case-insensitive: Laravel's default aliases, the literal `aliases` keys of `config/app.php`, the `extra.laravel.aliases` of installed packages), or Composer's registered class loader can locate it without loading it. Capitalisation alone is no longer evidence (`['Draft', ...$more]`, `['Issue', "sent {$n}"]` allowed; `['DB', ...$m]` still refused).<br>**(4) P1 and P2 — recorded permanently as process deviations of C-1a-r:** **P1** — a null-key test literal was removed after the passing run, and the output of the first passing run was not retained; **P2** — behaviour 8 (L9) produced no RED against the working scan; its RED evidence comes from a scratch copy of the base scan `8700caeff` and the planted fault F5. The historical record is not rewritten; it is not claimed that all eight behaviours had an individual RED against the working implementation.<br>**(5) C-1a acceptance — WITHHELD** until the follow-up slice **C-1a-f** (items 1–3) is planned, independently reviewed, separately authorised, implemented test-first, independently reviewed and returned to the Principal.<br>**(6) Planning authorised:** Session A prepares the follow-up as C-1 plan Rev 2.4.15 and obtains its independent review; committing the documentation (plan, register, records) is authorised. **Not authorised:** any change to the guard, tests or application code; implementation of C-1a-f; merge, push, worktree cleanup, C-1b, other Newsletter slices, PBDIGIT-450 or PBDIGIT-451 implementation. | direct, 2026-12-12 (Principal's answers in Session A: "Refuse extends"; "Refuse only '::'"; "Resolvable names"; "Yes, and commit docs"), on the Principal's reviewer's recommendation, with Session A's refinements of I1/I2 and the fourth route |

### 11.353 Decision D-556 (C-1 Q-C1-19 ruled (a); GO for the C-1a follow-up slice C-1a-f; the status record extends DEVELOPMENT-STATUS; PBDIGIT-446)
| # | Decision | Provenance |
|---|---|---|
| D-556 | **(1) Q-C1-19 — (a).** In the Communication Domain, a static call `X::__construct(…)` whose X resolves to `IteratorIterator` or one of its internal descendants (S_k, C-1 plan §35.3) is refused (**F10 (k′)**), closing the trait and closure variant (R2415-4). The rule is narrow: ordinary constructors, `new` of these classes (F10 (h′)) and Domain data structures stay allowed, with positive controls.<br>**(2) GO granted — C-1a-f only:** branch `communication/pbdigit446-c1a`, exact base `163d1779b`; only C-1 plan Rev 2.4.16 (§35 as amended by §35.12): F10 (k) and F10 (k′), I1 narrowed to `::`, I2 narrowed to resolvable names; the plan's file allowlist; strict TDD (one recorded behavioural RED per behaviour before its GREEN, B1 → B1b → B2 → B3), planted faults, positive controls, regression by test name, complete evidence, developer guide; then a fresh independent read-only review and return to the Principal with a recommendation. **This GO is not acceptance of C-1a.**<br>**(3) Status record:** the per-slice status (states kept distinct: proposed, authorised, implemented, tested, independently reviewed, accepted, merged, released; deviations visible; traceability for G-1b and O-1) **extends `docs/publicdigit/DEVELOPMENT-STATUS.md`**; no second status file.<br>**Not authorised:** C-1b; PBDIGIT-450 implementation (GO-4 (i) and (ii) remain separate decisions); G-1a, G-1c, C-2 … C-5; changes to O-1 or G-1b; merges or rebasing; push; worktree cleanup; any expansion of the published-language allowlist. | direct, 2026-12-12 (Principal's answers in Session A: "(a) + grant GO"; "Extend DEVELOPMENT-STATUS"), on the Principal's reviewer's recommendation |

### 11.354 Decision D-557 (C-1 C1afR-1 ruled (a); GO for the narrow follow-up C-1a-g; PBDIGIT-446)
| # | Decision | Provenance |
|---|---|---|
| D-557 | **(1) C1afR-1 — (a).** In the Communication Domain, a static `parent::`, `self::` or `static::__construct(…)` call (including its first-class-callable form) whose **nearest enclosing function** is a closure or arrow function, or a method of a **trait**, is refused (**F10 (k″)**): there the class those keywords mean is bound only at runtime, so the scan cannot resolve it, and the call can autoload a runtime class name through `IteratorIterator`'s constructor (verified at runtime by the C-1a-f review). An ordinary `parent::__construct(…)` in a class's own methods, including an anonymous class's constructor written inside a closure, stays allowed and keeps F10 (k)/(k′).<br>**(2) GO granted — C-1a-g only:** branch `communication/pbdigit446-c1a`, exact base `825ad2dba`; only C-1 plan Rev 2.4.17 (§35.13) after its short independent plan review; preserve all existing C-1a behaviour; strict TDD (recorded behavioural RED before GREEN), planted faults, positive controls, regression by test name, evidence, developer guide; then a fresh independent review and return to the Principal for the decision on C-1a as a whole.<br>**Not authorised:** acceptance of C-1a; C-1b; unrelated guard changes; merge; push; cleanup; any other slice. | direct, 2026-12-13 (Principal's answer in Session A: "(a) + authorise"), on the Principal's reviewer's recommendation |

### 11.355 Decision D-558 (C-1 D-557 (1) widened after the plan review of Rev 2.4.17 (REVISE); plan revision only; Session A role transition; PBDIGIT-446)
| # | Decision | Provenance |
|---|---|---|
| D-558 | **(1) D-557 (1) WIDENED — option (a).** The objective is unchanged: no Domain code may reach a constructor whose class is bound only at runtime, because that can autoload a runtime class name (through `IteratorIterator`'s constructor). Besides the static `parent::`, `self::` and `static::__construct(…)` call, the rule also covers the other forms shown at runtime by the plan review R2417-1 … 7: `$this->__construct(…)` (instance call, nullsafe included), `new parent(…)`, `new self(…)`, `new static(…)`, a callable naming `__construct` (for example `[$this, '__construct']`, `[parent::class, '__construct']`), and PHP 8.4 **property hooks** as a fourth runtime-bound position beside traits, closures and arrow functions. **Conditions:** no blanket prohibition of legitimate Domain constructors, callbacks or property access (positive controls required); the precise prohibited behaviour is defined against the allowed behaviour; the PHP version boundary is verified (composer `php: ^8.3`; CI 8.2/8.3; runtime 8.5.11); R2417-3, R2417-5 and R2417-7 are incorporated.<br>**(2) Authority:** Session A may **revise the C-1a-g plan only** (Rev 2.4.18) and obtain a fresh independent plan review. **D-557 (2)'s implementation authority is suspended:** implementation needs a **separate Principal GO** after the revised plan passes review. Strict TDD, faults, positive controls, regression, evidence and a fresh implementation review stay required.<br>**(3) Role transition:** the session that ran the PDGE report (Stages 1/2, 2026-12-13) closes that reporting activity, keeps its report as written, and **returns to Session A** for this plan revision; it does not present its own plan or implementation as independent review. Future PDGE reporting runs in a separate session.<br>**Not authorised:** implementation; C-1a acceptance; C-1b; merge; push; cleanup. | direct, 2026-12-13 (Principal's answers in Session A: "(a) Widen, plan only"; "Return to Session A"), on the Principal's reviewer's recommendation |

### 11.356 Decision D-559 (C-1 plan review of Rev 2.4.18 REVISE — R2418-1: the explicit instance `__construct` call and the `__construct` callable refused in the whole Domain; plan revision only; PBDIGIT-446)
| # | Decision | Provenance |
|---|---|---|
| D-559 | **(1) R2418-1 — the two forms are extended to the whole Domain.** Forms **F2** (an explicit instance call `<expr>->__construct(…)` / `?->__construct(…)`, first-class-callable form included) and **F4** (a callable-shaped array naming `__construct`, read through PHP's key normalisation) of F10 (k″) are refused **in every Domain position**, not only in runtime-bound positions: the receiver's class is itself bound at runtime, and the plan review showed at runtime that both autoload a class named in data. Forms **F1** (`parent|self|static::__construct(…)`) and **F3** (`new parent|self|static(…)`) stay limited to the runtime-bound positions of D-558 (1). This amends D-558 (1)'s position limit for F2 and F4 only; its objective and conditions are unchanged.<br>**(2) Authority:** plan revision only (Rev 2.4.19) with a fresh independent plan review; implementation still needs a separate Principal GO (D-558 (2)).<br>**Not authorised:** implementation; C-1a acceptance; C-1b; merge; push; cleanup. | direct, 2026-12-13 (Principal's answer in Session A: "Extend to whole Domain"), on the plan review R2418-1 |

### 11.357 Decision D-560 (C-1a-g implementation GO after plan Rev 2.4.20; PBDIGIT-446)
| # | Decision | Provenance |
|---|---|---|
| D-560 | **GO for C-1a-g** as planned in the C-1 plan §35.13 – §35.16 (Rev 2.4.20, plan review ACCEPT WITH CONDITIONS applied), from base `825ad2dba` on `communication/pbdigit446-c1a`, within the allowlist of §35.13.5. It authorises the strict test-first build (recorded REDs per behaviour B4a … B4d before GREEN, planted faults, regression by test name), the evidence under `followup-g/`, guide 02, branch commits, and a fresh independent implementation review. Limit L-e stands as planned.<br>**Not authorised:** C-1a acceptance (the Principal decides after the review); C-1b; merge; push; cleanup; PBDIGIT-452. | direct, 2026-12-13 (Principal: "GO for C-1a-g") |

### 11.358 Decision D-561 (C-1a-g implementation review ACCEPT WITH CONDITIONS: C1agR-1 recorded as limit L-f; C-1a ACCEPTED for development and test; PBDIGIT-446)
| # | Decision | Provenance |
|---|---|---|
| D-561 | **(1) C1agR-1 → limit L-f.** A callable array naming `'__construct'` whose first item is by-reference or spread (`[&$o, '__construct']`, `[...[$o], '__construct']`) is not refused outside callable positions. This is a **stated limit**: no code change. Guide 02 is corrected so the F4 claim requires a plain first item, and states L-f. Branch commit `d75dbe391`, README §G-R. C1agR-2 … 4 are accepted as notes.<br>**(2) C-1a ACCEPTED for development and test, as a whole:** the name-resolving Communication Domain guard, C-1a with C-1a-r, C-1a-f and C-1a-g, on `communication/pbdigit446-c1a` up to `d75dbe391`. The acceptance was effective once the L-f correction was committed and verified (checksums 330/330 OK, clean tree). It closes D-555 (5)'s withholding. Permanent deviations P1/P2 (D-555) and limits L-b … L-f stand.<br>**(3) Next:** Session A may **plan** C-1b (the Communication domain foundation). The plan needs a fresh independent plan review and a separate GO.<br>**Not authorised:** merge (a separate decision; PBDIGIT-452 must be settled first); push; cleanup; C-1b implementation. | direct, 2026-12-13 (Principal's answers in Session A: "Record limit L-f"; "Accept once L-f recorded"), on the C-1a-g implementation review |

**Next free: D-562.** (Session C's prepared PBDIGIT-400 handover entries assume no number and take the next free numbers when recorded.)
