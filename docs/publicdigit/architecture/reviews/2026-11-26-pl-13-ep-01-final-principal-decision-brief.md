# PL-13 EP-01 v2: final Principal decision brief (U-1 … U-4)

| | |
|---|---|
| **Status** | **DECISION BRIEF. Decides nothing, assigns no decision number, changes no plan.** Read-only preparation |
| **Author** | Session A. It is the author of plan v2, so this is **not an independent review** |
| **Subject** | `2026-11-26-pl-13-ep-01-implementation-plan-candidate.md` (v2, unchanged) and the earlier brief `2026-11-26-pl-13-ep-01-principal-decision-brief.md` (unchanged) |

**Labels:** ACCEPTED DECISION · EXISTING CONTRACT · IMPLEMENTED BEHAVIOUR · CANDIDATE DESIGN · OBSERVATION · PRINCIPAL DECISION REQUIRED · RECOMMENDATION

## Disagreements with the review, stated first
1. **The phrase "the latest date for which the evidence establishes that the organisation already existed" would select the wrong date.**
   - Taken literally, it picks the *most recent* proof of existence, for example last year's minutes, which is needlessly late.
   - The review itself also says it "must not mean simply choosing the latest document date".
   - **Proposed precise wording:** *the earliest date on which reliable evidence establishes that the organisation existed, and which no other reliable evidence contradicts.*
   - With conflicting sources, this automatically yields the later, undisputed date (§7). The intent of the review is kept; only the wording changes.
2. **I propose a different order for the commit gate.** The review lists commit last, after Principal acceptance. In this repository's practice (I-4, S3-1d-4), the work is committed first and then reviewed and accepted. An independent review must examine a fixed commit, and committing never means acceptance.
   - **Recommendation:** commit after implementation and evidence, before review.
   - The P1 go explicitly authorises that one commit.
   - Acceptance is a separate act (§8).
3. **v2 itself contains two errors, found in this round** (§9, R-1 and R-2):
   - the development-establishment instruction in v2 §15 cannot work;
   - v2 overstates the runtime effect of the founding-date refusal.

## 1. Executive recommendation
- **Plan v2 is READY WITH CONDITIONS for a P1 go** (§14).
- **The decisive finding (IMPLEMENTED BEHAVIOUR):** Governance's own registrar-recording authority (`RecordingAuthorityPort`) **has no production adapter**. It is "not bound here: their adapters are S3-1d and a later slice" (`GovernanceOrganisationalServiceProvider.php:22`). So Governance's recording commands, including Establish and Attach, already **fail closed outside tests**.
- **This gives PL-13 an existing, accepted precedent for U-1:** an authority port in Organisation, with **no production adapter**, so the commands fail closed; fakes only in `tests/`.
  - It needs **no new dependency between contexts**;
  - it creates **no illusion of production authority**;
  - it leaves the real verification to a later decision.
- **The conditions:**
  - you decide U-1, U-2 and U-3 as recommended;
  - the founding-date wording is fixed;
  - the decisions are recorded by a separately authorised task;
  - Session A makes a small amendment to v2 (§11).

## 2. Verified sources
| Source | Content | Label |
|---|---|---|
| D-148 | when joining, the organisation submits its statutes and **a decision of its competent body naming a registrar**; the registrar records committees and office holders **from evidence**; entries are challengeable; the platform checks only that documents exist and **creates no authority**; "recording is not deciding" | ACCEPTED DECISION |
| D-160 | Release 1 serves only ledger organisations (the legacy store is excluded) | ACCEPTED DECISION |
| D-193 | Platform tenancy design accepted with conditions. R-B: platform contacts carry no authority. F-03: the registrar's claim. X-2: PersonRef → Account resolution by Identity | ACCEPTED DECISION |
| D-276, D-280 | interim `UnitsAsAt` root-only adapter; retired **only** in S4's unit-store commit; root id derived from the organisation id | ACCEPTED DECISION |
| D-336 (partly amended by D-356) | refuse days before registration, verified by extending `UnitsAsAtContractTestCase`; D-356 delivers it with PL-13 | ACCEPTED DECISION |
| D-339 | no registry read inside the decision lock | ACCEPTED DECISION |
| D-369, D-370 | time zone Organisation-owned, set by the owner or administrator, effective-dated, history kept; registration = own founding date with evidence; joining is separate | ACCEPTED DECISION |
| `Governance/Domain/Organisational/FoundingRegistrar.php` | recorded from evidence: `statutesRef` + `namingDecisionRef`; "**Recording it creates no authority**: the registrar's authority to record is answered by AuthorityCheck (S3-1d)" | EXISTING CONTRACT |
| `Governance/Application/Organisational/Ports/RecordingAuthorityPort.php` | "With no adapter there is no recording: the commands fail closed" | EXISTING CONTRACT |
| `GovernanceOrganisationalServiceProvider.php:22` | `RecordingAuthorityPort` is **not bound** | IMPLEMENTED BEHAVIOUR |
| `EstablishOrganHandler.php:27`, `AttachUnitHandler.php:26` | both require `RecordingAuthorityPort` | IMPLEMENTED BEHAVIOUR |
| `Platform/Domain/FoundingApplication.php` | records the founding evidence reference, **the registrar named by it (an account id)** and the initial contacts; "The registrar's claim (D-193 F-03) is not issued here" | IMPLEMENTED BEHAVIOUR |
| `Platform/Application/Published/` | only `RoutedOrganisation`, `TechnicalOperationPerformed`; **no published registrar query** | IMPLEMENTED BEHAVIOUR |
| Governance published language | `AuthorityAnswer`, `AuthorityVerdict`, `GovernanceFactRecorded`, `ParticipationRuleAnswer`; **no "is this the founding registrar?" query** | IMPLEMENTED BEHAVIOUR |
| Imports | Governance imports Organisation (`RootUnitIdentity` in `InterimRootUnitsAsAt`) and Platform; **Organisation imports no other context** | IMPLEMENTED BEHAVIOUR |
| `deptrac.yaml` | covers Contestation, Adjudication and Election only; **Organisation ↔ Governance is guarded only by the import ratchet** | IMPLEMENTED BEHAVIOUR |

## 3. U-1: who verifies the founding registrar?
**Facts:**
- **The founding registrar is an established concept, not a new role** (D-148; Governance's `FoundingRegistrar`).
- **Its legitimate basis:** the organisation's competent body's naming decision, together with the statutes (D-148).
- **Who verifies it today:** nobody at runtime.
  - Governance asks a `RecordingAuthorityPort` that has no adapter, so it fails closed.
  - S3-1d's AuthorityCheck is meant to answer it later.
- **The same person is named in two places (OBSERVATION):**
  - Platform's founding application (an account id);
  - Governance's registrar record (a person, with the naming decision).

  Which of them a future production check uses is not decided.

**Three things to keep apart:**

| | Meaning |
|---|---|
| **Actor** | who performs the act: the signed-in person (Identity; I-4 resolves the binding, I-6 the claim) |
| **Authority** | why the act is legitimate: the naming decision (D-148) |
| **Mechanism** | how Organisation's software checks it: **undecided** |

**Would Organisation → Governance create a cycle?** **Yes (OBSERVATION).** Governance already depends on Organisation's published language (`RootUnitIdentity`, and in PL-13 the calendar). An Organisation → Governance query would make the two contexts depend on each other. That is a context-map change, and you rejected it in the review.

**Options (business language):**

| Option | What it means | Consequence |
|---|---|---|
| **A** | Organisation asks "may this person record the calendar?" through its **own question**, and **nothing answers it yet**, so recording is refused everywhere except in tests. This is the pattern Governance already uses | no new dependency; no false authority; nobody can record a calendar outside tests until you decide how the check works |
| B | Organisation asks Governance whether the person is the registrar | creates mutual dependency; rejected in the review |
| C | Organisation asks Platform whether the person is the registrar named in the founding application | Platform is already upstream of everyone, so there is no cycle. But it needs a new published Platform query, and it treats a Platform record as authority, which conflicts with D-148 ("the platform … creates no authority") unless you decide otherwise |
| D | A coordinating step outside both contexts first checks Governance's AuthorityCheck, then calls Organisation | no dependency between the contexts; a new coordination component; to be designed later |

**Recommendation: A for PL-13** (P1, P2 and P3), with three safeguards:
1. no production binding of the question;
2. fakes only in `tests/`, with an architecture test proving that no provider binds a fake;
3. the production mechanism (C or D, or another) is **your decision before any runtime use**, together with I-6.

**What P1 must not assume:**
- that the registrar is identified by an account id, a person reference or a Governance record;
- that Platform or Governance answers;
- that a "registrar" flag exists anywhere.

The question carries only the organisation, the actor reference as an opaque value, and the act.

## 4. U-2: changing the time zone after the first setting
**The interpretation reviewed:**
- the registrar sets the first time zone;
- later changes wait for an administrator office;
- that office is not implemented in PL-13;
- the forward-only change rule exists in the domain.

**Checked against D-369 and PQ-4:**
- D-369 allows changes ("a change has an effective date"). It does not say *when* a change must become possible.
- PQ-4 governs *how* a change applies (from now on, with a reason), not *who* may make it.
- So refusing every change until an authorised office exists is **consistent with both**. It is a gap in authority, not a contradiction.

**What it means in practice:** a wrongly entered time zone cannot be fixed until the office exists.
- **Before production, that risk is nil:** PL-13 is development and test only (D-288), and with U-1 A nobody can set a time zone outside tests anyway.
- **It becomes real only at the first production use.**

**Options:**

| Option | Meaning | Consequence |
|---|---|---|
| **A** | changes are refused until the office is defined; the office is decided **before production** | coherent, invents nothing |
| B | the registrar may also make forward changes, with a reason, until the office exists | extends the registrar's role beyond D-148 (recording from evidence); your decision |

**Recommendation: A.**

**Design refinement (RECOMMENDATION):** keep the forward-only change rule **in the domain only**, with its test. **Do not add an application command that always refuses**: a command no one can use only adds code. P1 then has two application commands (`EstablishTimeZone`, `RecordFounding`). The change command is added together with the office.

**Does this need another decision?** Only your confirmation of A, and of the reading of D-369 that the registrar's first entry counts as "set by the organisation" (formerly U-2 of v2).

## 5. U-3: correcting a founding date
**Consequences of leaving correction out of P1:**
- **What P1 still guarantees:**
  - the founding date is recorded once, with evidence and its kind;
  - a second recording is refused;
  - history is never rewritten.
- **What it does not provide:** if a recorded founding date is wrong, there is no platform way to fix it.
  - A date that is **too early** lets Governance accept acts on days the organisation may not have existed (a legitimacy risk).
  - A date that is **too late** refuses genuine acts (safe).
- **Is this an unacceptable P1 risk?** **No.** P1 to P3 are development and test only. With U-1 A, no runtime recording exists at all.

  **It becomes a production gate:** before the first production founding date, a correction or challenge procedure must exist. D-148 already says entries "can be challenged", but no platform procedure implements that.

**Options:** **A** keep correction out of PL-13, as a production gate · B design correction now (a retroactive procedure, which the review rejected).

**Recommendation: A.**

**Explicitly deferred:**
- who may correct;
- what evidence is required;
- how Governance acts recorded under the old boundary are treated.

## 6. U-4: which decisions to record, and when
| Approved answer | Before P1 go? | Already covered by | Note |
|---|---|---|---|
| PQ-1 (registrar first, office deferred) | **yes**: it defines the authority question's meaning | D-148 (the registrar), D-369 (owner or administrator) | combine with U-1 A and U-2 A |
| PQ-2 (Day from 0001-01-01) | **no: before P3** | — | P1 does not touch `Day`; a technical contract with a business consequence |
| PQ-3 (first time zone from the founding date) | **yes** | — | shapes §9 of v2 |
| PQ-4 (forward only, with reason) | **yes** | partly D-369 (effective-dated, history kept) | the reason requirement is new |
| PQ-5 (conservative founding date) | **yes**, with the wording fix | D-370 (meaning) | §7 below |
| PQ-6 (MEM-06 separate) | no | `MembershipServiceProvider.php:125-128`; roadmap row MEM-06 | a confirmation; recording is optional |
| U-1 A, U-2 A, U-3 A | **yes** | U-1 A follows the existing pattern of `RecordingAuthorityPort` | new |
| F-1 (interim adapter extended, not replaced) | no new decision | D-276 | compliance, not a decision |

**Decision recording needs separate authorisation:** yes. Numbering is an administrative consequence of your approval; a narrowly scoped recording task follows.

## 7. Founding-date evidence scenarios
**Rule proposed for the wording (RECOMMENDATION):** *the founding date recorded is the earliest date on which reliable evidence establishes that the organisation existed, and which no other reliable evidence contradicts.* Its kind is:
- **Exact** when the evidence establishes the founding itself;
- **ExistedNoLaterThan** when it establishes existence only.

The Governance boundary is the same in both cases.

| # | Scenario | Safely established | Must not be inferred | Exact date may be recorded? | Status |
|---|---|---|---|---|---|
| 1 | reliable evidence of founding on a specific date (e.g. a founding protocol dated 12 March 1998) | founding on 12 March 1998 | — | **yes**: 1998-03-12, kind Exact | recorded |
| 2 | evidence of a year or period only ("founded in 1998") | existence **by the end** of that period | 1 January, mid-year or any day inside the period | **only the end bound**: 1998-12-31, kind ExistedNoLaterThan, **and only when the evidence states the period explicitly**. If an earlier dated document exists, use it (scenario 6) | recorded as a bound |
| 3 | two reliable sources contradict (one says 1995, the other 1998) | existence from the date **both** support: 1998 (from the later claim, precise as in 1 or 2) | that the earlier claim is right; an average | the later supported date, kind ExistedNoLaterThan, conflict noted | recorded with a conflict note; challengeable (D-148) |
| 4 | a PublicDigit joining date but no founding evidence | **nothing from the joining date** (D-370) | the joining date as founding | no. **But (OBSERVATION):** D-148 requires a dated decision of the competent body naming the registrar. That decision is itself reliable evidence that the organisation existed on its date, so scenario 4 should normally fall back to scenario 6 using the naming decision | recorded from the naming decision, or nothing |
| 5 | no reliable evidence | nothing | any date | no | **not established**: Governance refuses Establish and Attach (`FoundingNotEstablished`) |
| 6 | evidence of existence on a date (e.g. minutes of a meeting on 5 June 2001), but not of the founding | existence on 5 June 2001 | that it was founded then | yes, as a bound: 2001-06-05, kind ExistedNoLaterThan | recorded as a bound |

**Uncertainty never becomes an exact date.** Kind Exact is used only in scenario 1.

**Who judges "reliable":** the registrar, recording from evidence (D-148). The platform checks only that the evidence reference is present, never what it says.

## 8. P1 lifecycle gates
- **Finding:** v2 §17 bundles six different things into one acceptance list. **They should be separate gates**, because each has a different owner.

| Gate | What it means | Owner | Evidence |
|---|---|---|---|
| **A. Implementation complete** | the P1 criteria (domain rules, two commands, the query, refusals, isolation, scope limits) are met | Session A | the code |
| **B. Verification** | the failing test run (RED) is recorded before the code, then the passing run (GREEN); the Architecture suite shows no new failures beyond the 4 known ones (PBDIGIT-358) | Session A | evidence files |
| **C. Developer documentation** | the developer guide and its index are written (no administrator instructions: P1 has no runtime path) | Session A | guide |
| **F. Commit** | one commit with the story ID, **authorised by the P1 go** | Session A, under the go | commit hash |
| **D. Independent review** | a fresh reviewer examines the commit (G-34) | a reviewer you commission | review report |
| **E. Acceptance** | you accept or reject | **the Principal** | decision record |

**Recommended order:** A → B → C → F → D → E (see the second disagreement). No gate implies the next one.

## 9. Architectural risks and corrections
| # | Finding | Label | Recommendation |
|---|---|---|---|
| **R-1** | v2 §15 tells an operator to record a founding date on development databases "through the real command". **Under U-1 A no runtime authority exists, so that command refuses.** The instruction cannot work | OBSERVATION (v2 error) | remove it. There is no runtime establishment until the production mechanism is decided; tests establish their own data |
| **R-2** | v2 §15 says that after P3, Establish and Attach are refused for development organisations. **They already cannot run outside tests** (the authority port is unbound). So P3's refusal changes **test behaviour only** until S3-1d's authority adapter is bound | IMPLEMENTED BEHAVIOUR | correct the text; once the authority adapter exists, founding-date establishment must exist before it |
| R-3 | P1 acceptance item 3 (in v2 §17) requires daylight-saving and date-line tests "with PHP's tz data in tests only". **The real conversion is Infrastructure (P2).** Testing it in P1 means either a test-only copy of P2's adapter or a broadened P1 | CANDIDATE DESIGN inconsistency | P1 uses a deterministic fake with fixed offsets; **the real IANA, daylight-saving and date-line tests move to P2** |
| R-4 | an always-refusing `ChangeTimeZone` command | CANDIDATE DESIGN | domain rule only (§4) |
| R-5 | production-authority illusion | risk | no binding of `CalendarAuthority`; fakes only in `tests/`; an architecture test |
| R-6 | the registrar is named in two places (Platform's account, Governance's person) | OBSERVATION | do not choose in PL-13; it belongs to the U-1 production decision |
| R-7 | the Organisation ↔ Governance direction is guarded only by the import ratchet, not by deptrac | OBSERVATION | P1 adds an architecture test: Organisation imports no other context |
| — | D-276: the interim adapter is extended in P3, not replaced or retired; no S4, MEM-06, I-6, Geography or Membership scope | verified in v2 §13 and §17 | keep |
| — | the domain stays pure (no framework), hexagonal ports, organisation isolation, no cross-context tables, a schema-only migration (P2), fail-closed answers | verified in v2 | keep |

**P1 feasibility:** P1 can stay in memory and confined to Organisation's domain and application, **provided R-3 is applied.**

## 10. Recommended Principal decisions (RECOMMENDATIONS, not decisions)
- **U-1 A:** refuse calendar recording outside tests until you decide the production check. No new dependency between contexts.
- **U-2 A:** no time-zone changes until the administrator office is defined. The office is required before production. Confirm that the registrar's first entry satisfies D-369.
- **U-3 A:** no founding-date correction in PL-13. A correction or challenge procedure is required before the first production founding date.
- **PQ-5 wording:** use "earliest uncontradicted date" with the scenario table in §7, including the observation on the naming decision.
- **Gates:** separate, in the order of §8; the P1 go authorises the single commit.
- **v2 amendment:** R-1 … R-4, R-7, the PQ-5 wording and the gates.

## 11. Decisions required before plan acceptance
- U-1, U-2, U-3; the PQ-5 wording; the gate model.
- **Then a short v2 amendment by Session A:**
  - R-1 … R-4 and R-7;
  - remove `ChangeTimeZone` from P1's application;
  - the §7 rule;
  - the §8 gates.

## 12. Decisions required before the P1 go
- The above decisions, **recorded** (a separate, authorised recording task covering PQ-1, PQ-3, PQ-4, PQ-5, U-1 … U-3).
- Plan v2 (amended) accepted.
- PQ-2 may be recorded with them, or before P3.

## 13. Can safely stay deferred
- the production authority check (U-1's mechanism) and I-6;
- the administrator office;
- the founding-date correction procedure (production gate);
- PQ-2 until P3;
- MEM-06;
- S4 (the unit store and the interim adapter's retirement);
- the settings screen (P4);
- the choice between Platform's and Governance's registrar records.

## 14. Readiness
**READY WITH CONDITIONS for a P1 go.** The conditions:
1. U-1, U-2 and U-3 decided;
2. the PQ-5 wording fixed;
3. the decisions recorded;
4. v2 amended per §11 and accepted.

None needs further research.

## 15. Principal decision table (plain language)
| # | Question | Recommended answer |
|---|---|---|
| U-1 | How does the system check that the person entering the calendar is the organisation's founding registrar? | **For now it does not: recording is refused everywhere except in tests.** You decide the real check before anyone uses it for real |
| U-2 | Can the time zone be changed after it is first entered? | **Not yet.** Changes wait for an "organisation administrator" office, which must be defined before going live. The first entry by the registrar counts as the organisation setting it |
| U-3 | Can a recorded founding date be corrected? | **Not in this work.** A correction or challenge procedure must exist before the first real founding date is recorded |
| U-4 | When are the decisions written into the register? | **In a separate, small recording task, after you approve them**, before the P1 go |
| PQ-5 | Which date is recorded when the founding date is uncertain? | **The earliest date that reliable evidence proves the organisation existed, if no other reliable evidence contradicts it.** Marked "existed no later than" unless the founding itself is proven. Never 1 January, never the joining date |
| Gates | How is P1 finished? | Build → test evidence → guide → one commit (allowed by the go) → independent review → your acceptance, as separate steps |

**Traceability:**
- **Decisions:** D-148, D-160, D-193 (R-B, F-03, X-2), D-276, D-280, D-288, D-336, D-339, D-356, D-369, D-370;
- **Code:** `FoundingRegistrar.php`, `RecordingAuthorityPort.php`, `GovernanceOrganisationalServiceProvider.php:22`, `EstablishOrganHandler.php:27`, `AttachUnitHandler.php:26`, `FoundingApplication.php`, `Platform/Application/Published/`, `InterimRootUnitsAsAt.php`, `MembershipServiceProvider.php:125-128`, `deptrac.yaml`;
- **Documents:** plan v2; the earlier brief.
