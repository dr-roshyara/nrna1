# Governance rule catalogue: five rule types (PROPOSAL)

| | |
|---|---|
| **Status** | **PROPOSED — not authorised.** Only Q-RC-1 is decided (**D-338**, 2026-11-21: rule-making competence is the fifth type; scope is a property of every rule). No aggregate, schema or code is approved. |
| **Date** | 2026-11-20 |
| **Author** | Session A, at the Principal's request (product direction "Option C — Hybrid", 2026-11-20) |
| **Backlog** | PBDIGIT-395 (Governance discovery: controlled configurability and constitutional rules) |
| **Builds on** | D-157 (Governance design), D-167 and D-291 (no authority by default; hierarchy grants nothing), D-300 (only *worked-out* or *asserted* competence authorises), D-202 (what a recorded decision must explain), D-332 (history restored, never re-judged), D-337 (order of recording) |

## 0. The direction the Principal chose (Option C, Hybrid)
- **PublicDigit's developers define the rule types** the software understands, and what each one means.
- **Each organisation decides which rules it adopts**, by its own formal decisions.
- **Authorised representatives record those rules** through structured forms.
- **Governance evaluates** requests against the recorded rules with deterministic code. No AI interpretation of constitutions, no uploaded code, no inferred authority.
- **Where legitimacy cannot be established automatically, a human verifies it.**

## 1. Where this fits in what already exists
- **The hook already exists.** In the accepted S3-1a model, a resolution part's competence is `CompetenceEvaluation::workedOut(grantProvision, grantVersion, conditions)`, `asserted(citation…)`, `gapDeclared` or `contradiction`. Under **D-300 only *worked out* or *asserted* authorises.** A **rule provision** is what a *worked-out* evaluation's `grantProvision` / `grantVersion` should name. The catalogue gives those grants a recorded, versioned home, so a "worked out" competence can be checked against a provision instead of being a free string.
- **Safeguard gap found (reconciliation 2026-11-20; not yet decided):** an *asserted* competence needs a citation with document version and fingerprint, a sitting, the recorder and recording authority, and a covering unit, and `RecordResolutionHandler` checks the document is on file. A *worked-out* competence is two free strings plus conditions, checked against nothing, yet authorises (`BasisResolver`). No production entry point creates one yet. **Design requirement:** *worked out* is valid only when it names a rule provision recorded and in force for that organisation and date; until provisions exist, no production path may create it.
- *Asserted* stays as it is: a registrar records a citation from the organisation's filed rules document when no structured provision exists yet.
- **Consequence for sequencing:** S3-1d's AuthorityCheck needs recorded provisions to answer "authorised" for a worked-out competence. The catalogue should be **designed before S3-1d's design**, and built with or before it. The register's S3-2 (K-7 participation rule, mandate events, delegation) overlaps with rule type 3 below.
- **Boundaries (unchanged):** Governance owns provisions, resolutions, offices, terms and the evaluation. Organisation supplies units, hierarchy and placement (Governance never decides that Ward 7 lies in Kathmandu District; it asks). Identity identifies the actor. Membership supplies membership standing where a rule requires it.

## 2. Shared parts of every provision (value objects, not rule types)
| Part | Meaning | Note |
|---|---|---|
| **RuleScope** | which units or bodies the provision covers: one unit; a unit and its subordinate units; all units of a level ("every ward") | unit facts come from Organisation's published contract (S4); until then only the root unit exists (D-276 A′) |
| **RuleValidity** | `effectiveFrom`, optional `effectiveUntil` (Governance `Day`), plus `recordedAt` | a replaced provision is preserved; acts are judged by the provision in force on their date (D-332). Day ↔ calendar: PL-13 (S4), as D-336 |
| **RuleSource** | the adopting resolution part, its filed evidence (statutes or rules document, version) and the provision on which the adoption itself relied | the chain of legitimacy (rule type 5) |
| **Actor form** | *collective* (the body decides by resolution), *individual office holder*, or *delegate* | a provision for a committee never makes its chair competent alone (section 5 B of the direction) |

## 3. The five rule types

### Type 1: Appointment authority
- **Business meaning:** who may fill an office.
- **Example:** "The District Committee appoints Ward Chairpersons of the wards in its district" (actor form: collective).
- **Required information:** the competent body (or office); the target office kind; actor form; RuleScope; RuleValidity; RuleSource.
- **Validation (technical):** body and office kind exist in this organisation; scope uses Organisation unit references; dates consistent; source resolution recorded.
- **Evaluation:** for a proposed `StartTenure` (or `Appoint` resolution part): an applicable provision exists for this office kind, this unit and this date, and the act comes from the competent body in the required actor form → **authorised**, with the provision cited. No provision → **not authorised**; facts unavailable → **undetermined** (waits; D-167).
- **Existing link:** `PartType::Appoint`; `StartTenureHandler`; `CompetenceEvaluation::workedOut`.

### Type 2: Removal and ending authority
- **Business meaning:** who may end a term early (vacate, remove).
- **Example:** "The body that appointed a Ward Chairperson may remove them, by resolution."
- **Required information:** as type 1, plus the permitted end reasons.
- **Evaluation:** `EndTenure` with `VacatedByDecision` → an applicable removal provision for the actor. Ends that are **rule effects** (D-145, D-66, expiry, death) are not governed by this type: they are not acts of a body.
- **Existing link:** `TenureEndReason`, D-24 (a vacancy needs a recorded decision).

### Type 3: Delegation
- **Business meaning:** a competent body lets another body or an office holder act for it, within limits.
- **Example:** "The National Committee delegates appointing District Secretaries to its Executive, until the next congress."
- **Required information:** the delegating provision (types 1, 2 or 4); the delegate; which acts; RuleScope (never wider than the delegator's); RuleValidity; whether sub-delegation is allowed (default: no).
- **Evaluation:** an act by the delegate is authorised only if the delegation and the underlying provision are both in force on the act's date, and the act falls inside both.
- **Existing link:** register GOV-07 (S3-2 "delegation", deferred by D-157).

### Type 4: Approval requirement
- **Business meaning:** an act by one body takes effect only once another body approves it.
- **Example:** "District Committees propose District Chairpersons; the National Committee approves."
- **Required information:** the act kind; the proposing body; the approving body; whether approval must precede the act's effective date; RuleScope; RuleValidity.
- **Evaluation:** the act is **pending** until a recorded approval exists. It is authorised only when both the proposal and the approval come from competent bodies. A missing approval never counts as consent.
- **Open:** whether a pending act is recorded (with a pending state) or only proposed. Q-RC-3.

### Type 5: Rule-making competence (proposed instead of "scope of authority")
- **Business meaning:** who may adopt, amend or withdraw provisions of types 1–4, and of this type itself.
- **Example:** "Only the Congress amends appointment rules; the Central Committee may adopt delegations."
- **Why it is needed:** a provision cannot prove its own legitimacy (direction §5 E). Every provision's RuleSource must point to an adopting resolution of a body competent under a type-5 provision. The chain ends at the **organisation's founding statutes** (filed evidence, as the founding registrar under D-148).
- **Evaluation:** recording, amending or withdrawing a provision is itself a Governance command that needs a type-5 basis. Without one, it is refused or **waits for human verification** (an *asserted* basis from the filed statutes, recorded by the registrar).
- **Scope** (the Principal's fifth item) becomes the shared value object **RuleScope**, a part of every provision rather than a separate rule.

## 4. Candidate model (to be decided)
| Concept | Proposed role |
|---|---|
| `RuleType` | code-defined, immutable catalogue entry (the five above); its meaning is changed only by a software release |
| `RuleProvision` | candidate **aggregate**: one adopted provision with its versions (replace = new version; never edited) |
| `RuleScope`, `RuleValidity`, `RuleSource`, `ActorForm` | value objects |
| Rule evaluation | part of S3-1d's AuthorityCheck (domain service), not a second evaluator |
| `AuthorityDecision` | the recorded, explainable outcome (authorised / not authorised / undetermined, with the provision cited), as D-202 requires |

Not proposed: a general rules engine, expression language, uploaded logic, or per-organisation code.

## 5. Questions for the Principal (to be asked one at a time)
- **Q-RC-1 — DECIDED (D-338, option A).** Was: is **type 5 (rule-making competence)** accepted in place of "scope of authority", with scope as a shared part of every provision?
- **Q-RC-2:** Who may **record** a provision in PublicDigit: only the registrar (as for resolutions), or also other officers? Recording is not deciding (D-148).
- **Q-RC-3:** Approval requirement: is the proposed act **recorded as pending**, or not recorded until approved?
- **Q-RC-4:** One aggregate **per provision**, or a versioned **rule set** per organisation (atomic amendment of several provisions)? This depends on how organisations amend their rules.
- **Q-RC-5:** Must the catalogue be in place **before S3-1d** (recommended), or may S3-1d first support only *asserted* competence?

## 6. Recommendation
Treat this catalogue as the S3-1d design input. Ask Q-RC-1 first; the other questions follow from it.

**Traceability:** Principal direction Option C (2026-11-20) · PBDIGIT-395 · brainstorming `docs/publicdigit/architecture/brainstorming/governence/` (not authoritative) · D-148, D-157, D-167, D-202, D-291, D-300, D-332, D-336, D-337 · register GOV-04, GOV-06, GOV-07.
