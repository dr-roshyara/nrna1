# PL-13 EP-01: final domain-semantic and temporal challenge

| | |
|---|---|
| **Status** | **ANALYSIS. Makes no decision and authorises no implementation** (§12) |
| **Author** | Session A. It is the author of the documents challenged, so this is **not an independent review** |
| **Inputs** | the reconciliation proposal, the final brief, the first brief, plan v2 (all `2026-11-26-pl-13-ep-01-*`, unchanged) |

**Labels:** ACCEPTED DECISION · EXISTING CONTRACT · IMPLEMENTED BEHAVIOUR · VERIFIED TEST RESULT (none in this round) · OBSERVATION · CANDIDATE DESIGN · RECOMMENDATION · PRINCIPAL DECISION REQUIRED

## Disagreements, stated first
1. **Q-4 (the authority port's act vocabulary and what an absent binding looks like) is not a Principal decision.** In EP-01 no command is wired anywhere, so "absent binding" has only one possible form. The act names are internal and revisable while no implementation of the port exists (§7). I recommend removing Q-4 from the decision set.
2. **On Q-3, the Principal suggests that "directly stated dates only" may be too restrictive.**
   - I keep the recommendation, with a reason the earlier documents did not give: every joining organisation submits a decision naming its registrar (D-148). That decision is dated evidence of existence. *(ASSUMPTION: the decision carries a date.)*
   - So the restriction rarely leaves an organisation without any boundary.
   - Both options stay open (§6).
3. **This prompt forbids commits, while the standing instruction is to commit at the end of each step.** I follow the prompt. Nothing is staged or committed.

## 1. Executive assessment
- **The critical finding: A-6 governs a question that no consumer asks.**
  - **Every existing call to `localDateAt` asks about the current moment** (`ScheduledResignationExecutor.php:43`, `PostgresScheduledResignationStore.php:168`, `HeldExclusionExecutor.php:50`). Governance's planned "today" asks about "now" too.
  - **Governance's founding refusal compares two dates and uses no time zone.**
  - So the start of the first time-zone setting affects **no Governance answer, and no answer to any existing caller**.
- **A-6 is correct only under additional conditions** (§4 gives the proof and a counterexample).
- **The smaller alternative:** define the calendar only from the moment the time zone was set. This removes A-6 entirely, but it reopens the approved PQ-3 (PRINCIPAL DECISION REQUIRED).
- **The existence boundary:**
  - it is **one Organisation fact** (what the registrar established from the evidence, and on which basis);
  - Governance applies its own rule to that fact (D-336);
  - the "boundary" is Governance's use of the fact, **not a separate third fact**;
  - D-370 needs an explicit refinement.
- **Decision set:** five questions reduce to **four plain decisions** (§10).

## 2. Verified source findings
| # | Finding | Label |
|---|---|---|
| S-1 | every call to `localDateAt` passes the current reading time ("the close's own reading", `clock->now`): the three call sites above | IMPLEMENTED BEHAVIOUR |
| S-2 | Governance's `Day` is a local date (`Day.php`); the planned refusal compares `Day` with the boundary `Day` (plan v2 §11–§13). No time zone is involved | EXISTING CONTRACT + CANDIDATE DESIGN |
| S-3 | D-370: the boundary is "the organisation's own founding date, supported by its founding evidence" | ACCEPTED DECISION |
| S-4 | D-148: the registrar records **from evidence**; the record is challengeable; the platform checks only that the documents exist; the joining submission includes **a decision of the competent body naming the registrar** | ACCEPTED DECISION |
| S-5 | D-336 / D-356: Governance refuses days before registration; no informal conversion | ACCEPTED DECISION |
| S-6 | D-369: time zone effective-dated, history kept | ACCEPTED DECISION |
| S-7 | Governance's `RecordingAuthorityPort` is unbound, so its recording commands are not resolvable outside tests | IMPLEMENTED BEHAVIOUR (from code; not executed) |
| S-8 | D-276: the interim adapter is retired only in S4's unit-store commit | ACCEPTED DECISION |

## 3. The existence boundary: domain semantics
**Three distinct things:**

| Concept | What it is | Owner |
|---|---|---|
| **Founding event** | the organisation came into being on date F | a historical fact. It is rarely known exactly; when known, it is recorded as a fact |
| **Established existence** | the registrar has established from evidence that the organisation existed on date X, and on which **basis**: the founding itself (X = F) or existence only (F ≤ X) | **an Organisation fact.** It is a registrar's determination, challengeable (D-148) |
| **Governance's temporal constraint** | "refuse acts dated before X" | **a Governance rule** (D-336) applied to the Organisation fact |

**Answers to the questions put:**
- **Is the boundary an Organisation fact?**
  - No. *Established existence* is the Organisation fact.
  - The boundary is Governance's constraint derived from that fact.
  - **There is no third fact to store.**
- **Did the proposal conflate them?**
  - Partly. The name "existence boundary" for an Organisation concept imports Governance's use into Organisation's language.
  - **RECOMMENDATION:** Organisation publishes `establishedExistence(O) → {date, basis}`. "Boundary" stays Governance's word (its port, its refusal codes).
- **Does D-370 need refinement?** **Yes.** D-370 names only the founding event. Accepting existence-only evidence is a change of meaning (PRINCIPAL DECISION REQUIRED).
- **What is the smallest model?** One value object, `EstablishedExistence{date, basis, evidenceRefs, conflictDeclaration}` (§6); one command; one query.

**Alternatives:**

| Alternative | Consequence |
|---|---|
| **(i) one fact with a basis** (RECOMMENDATION) | smallest; the distinction survives in the basis |
| (ii) two separate facts: an optional founding date and the earliest established existence | more expressive (both can be shown); more model; no consumer needs both in PL-13 |
| (iii) D-370 literally, founding only | no organisation without proof of its founding could ever establish an organ |

**Are the bases `FoundingEstablished` and `ExistenceEstablished` sufficient?** Yes for directly stated dates. For period evidence, see §6.

## 4. Temporal analysis of A-6
**Symbols:**
- `E`: the instant the first setting (zone `Z`) is established;
- `X`: the established-existence date;
- `s(X)`: the first instant whose local date in `Z` is on or after `X`. It is well defined even when midnight is skipped, or a whole date is skipped at the date line;
- `R`: the instant `X` is recorded;
- `D`: the domain of `localDateAt`, i.e. the instants that receive a date and not a refusal.

**The rules:**
- v2 without A-6: `D = [s(X), ∞)` when `X` is recorded, else `[E, ∞)`.
- **A-6:** `D = [min(E, s(X)), ∞)` once `X` is recorded; before that, `[E, ∞)`.

**The property A-6 claims (P):** recording `X` never turns a date answer into a refusal, and never changes a date that was already given.

**Proof under conditions:**
1. Before `R`, `D₀ = [E, ∞)`; after `R`, `D₁ = [min(E, s(X)), ∞)`. Since `min(E, s(X)) ≤ E`, it follows that `D₀ ⊆ D₁`. **No refusal appears where a date was given.**
2. For every instant `t ≥ E`, the zone applied is the same before and after `R`: the setting with the latest effective-from that is at or before `t`. **No date changes.**
3. **This holds only if:**
   - **C1:** `X` is recorded at most once and never changed (U-3);
   - **C2:** the start is *derived* at query time, not stored by overwriting the setting record (history kept, D-369);
   - **C3:** `s(X)` is defined as "first instant with local date ≥ X";
   - **C4:** later settings take effect at or after the moment they are recorded, so they lie after `E` and never compete with the extension.

**Counterexample without C1:**
- `X` is first recorded as `X₁`, then corrected to `X₂ > X₁`, with `s(X₂) < E`.
- `D` shrinks from `[s(X₁), ∞)` to `[s(X₂), ∞)`.
- Instants in `[s(X₁), s(X₂))` change from dates to refusals. **P fails.**

**What P does not say:** anything about Governance's legitimacy. That comes from comparing `Day` with `X` (S-2), independently of `D`.

**Verdict: correct only under additional conditions (C1–C4).** It is not "proven for the stated semantics", because v2 does not state C2 and C3.

## 5. Timeline cases
For every case, Governance accepts a `Day d` only if `d ≥ X`, whatever the time zone (S-2).

| Case | Timeline | Effect on `D` (A-6) | Governance | New historical capability? | Date → refusal? |
|---|---|---|---|---|---|
| **A** | time zone set before the boundary date: `E < s(X)` | `D = [E, ∞)`; instants in `[E, s(X))` get dates earlier than `X` | refuses `d < X` (the date comparison) | none | no |
| **B** | time zone set after the boundary date: `s(X) < E` | `D` extends back to `s(X)`; zone `Z` is applied to `[s(X), E)` **before it was set** | unchanged | **yes**: dates for instants before `E`. This is PQ-3's intent | no |
| **C** | time zone set on the boundary date: `s(X) ≤ E` and `E`'s local date in `Z` is `X` | `D` extends to the start of day `X`, so the earlier instants of that day receive `X` | unchanged | minimal (part of one day) | no |
| **D** | `X` recorded after `E`: `R > E` | between `E` and `R`, `D = [E, ∞)`; after `R`, as case A or B | before `R`: everything refused (no `X`); after `R`: `d ≥ X` accepted | as A or B | no (C1) |
| **E** | `X` recorded later, with `X` before `E`'s local date | as case B | unchanged | yes, as B | no |
| **F** | `E`'s date in UTC differs from its date in `Z` | none: `D` and all dates are computed in `Z`; UTC is never used (D-239) | unchanged | none | no |
| **G** | daylight saving at midnight, or a skipped date, on `X` | `s(X)` is the first existing instant of `X`, or of the next date if `X` was skipped; if `X` was skipped, no instant receives `X`, but `Day X` still compares correctly | unchanged | none | no |

**Effect on real consumers:**
- Every caller asks about the current instant `now`, and `now ≥ max(E, R)`. **For every caller, A-6 makes no difference in any case.**
- Case B's new capability, dates for instants before `E`, has **no consumer in PL-13 or in existing code** (S-1).

**Smallest alternative (for the Principal's consideration):** **`D = [E, ∞)` always.**
- The calendar answers only from the moment the organisation set its time zone.
- C1–C4 and A-6 become unnecessary, and so does part of P1's test set.
- **It withdraws the approved PQ-3.** If a consumer later needs dates for earlier instants (for example, importing past events by their instants), the extension is added then, with A-6's conditions.

**RECOMMENDATION: this alternative.** It follows Gall's Law: keep the simplest form until a consumer needs more. PQ-3 has no consumer, and its rule needs four conditions to be safe. **The choice is the Principal's.**

## 6. Evidence and conflict analysis
| Evidence | What the source states | What it logically implies | Derived date? | What the registrar may record | What the software validates |
|---|---|---|---|---|---|
| founding protocol dated F | founding on F | — | no | `F`, basis `FoundingEstablished` | date valid; evidence reference present; basis stated |
| minutes dated X | existence on X | founding ≤ X | no | `X`, basis `ExistenceEstablished` | same |
| "founded during 1998" | founding in a period | existence by 1998-12-31 | **yes** (the end of the period) | **Q-3:** (a) nothing from this source (look for a dated document); or (b) `1998-12-31` with a third basis such as `FoundingPeriodStated`, labelled honestly | same; the software never computes the date |
| the decision naming the registrar, dated N | existence on N (a body of the organisation decided) | founding ≤ N | no | `N`, basis `ExistenceEstablished`, **only if the registrar chooses to**; never automatically | same |
| a joining date only | nothing about the organisation's history | — | — | nothing from it (D-370) | the joining date is not accepted as evidence (no field for it) |
| conflicting sources | different dates | — | — | the registrar's determination with its evidence, **or nothing** | below |
| no reliable evidence | — | — | — | nothing; Governance refuses | — |

**Conflict: the minimum needed so that nothing is concealed (RECOMMENDATION):**
- **`conflictDeclaration`** is **required, with no default**. It is either "no conflicting evidence known" or "conflicting evidence known", **listing the conflicting references**.
  - The registrar must state it explicitly.
  - A known conflict stays visible with the fact.
- **Not in EP-01:** challenge, adjudication, re-determination (U-3's production gate). PL-13 does not become an evidence platform.
- **The registrar's authority to determine despite a conflict** is the Principal's call (Q-2). D-148 gives recording from evidence, and the record is challengeable. Recording "a defensible determination with the conflict declared" fits that.

## 7. Authority-port analysis
| Layer | In EP-01 |
|---|---|
| **domain authority** (who legitimately may record) | the organisation's decision naming the registrar (D-148). **Not modelled in Organisation**; the domain enforces only its invariants |
| **application authorisation** | the command asks `CalendarAuthority::mayRecord(O, actor, act)`; any answer other than "allowed" refuses |
| **technical wiring** | **none in EP-01.** No implementation in `app/` and no command wired in a provider, in P1, P2 or P3 |
| **Identity actor resolution** | outside Organisation; later (I-6, the production mechanism). The actor is an opaque reference |

- **Future production implementation:** it can be added as an Infrastructure adapter **without changing the domain** (the domain never sees authority).
- **The act vocabulary:** two values, named after the two commands. Internal and revisable (disagreement 1).
- **Test doubles:** under `tests/` only, named as doubles; the guard is "no `app/` class implements the port".

## 8. P1 / P2 / P3 scope challenge
- **P1 needs none of the following:**
  - migrations, persistence, Infrastructure or production bindings;
  - Governance, Membership, Platform or Identity;
  - UI, the administrator office, a time-zone change command, a correction workflow.

  It needs only a **zone-rules port** (a valid zone, and the local date of an instant), faked with fixed offsets.
- **P1 guards:**
  - "Organisation imports only Organisation, Shared and approved libraries";
  - "Organisation Domain has no framework" (a precedent exists: `ReferenceGeographyDomainPurityTest`);
  - "no `app/` class implements `CalendarAuthority`".

  All three are cheap. The first **may duplicate the existing cross-context ratchet** (not verified this round): check before writing it, and reuse it if it covers the case.
- **With the §5 alternative, the A-6 tests disappear from P1** (only the domain `[E, ∞)` is tested).
- **P2:**
  - persistence, the real zone rules, the migration (development and test), compare-and-set;
  - the published-baseline entry for the new published types.

  Nothing from P2 has moved into P1.
- **P3:**
  - the Governance ports (existence boundary; "today", required by D-356);
  - the date arithmetic;
  - the interim adapter's one new refusal;
  - the contract test extended.

  **D-276 is preserved; nothing from P3 has moved into P1.**

## 9. Consolidated questions
| Earlier | Kind | Status |
|---|---|---|
| Q-1 (the boundary may rest on existence evidence) | **domain** | kept, as **D1** |
| Q-5 (names) | naming | merged into D1 (`establishedExistence`, two bases) |
| Q-2 (conflict) | **domain** | kept, as **D2** (the required declaration) |
| Q-3 (period dates) | **domain** | kept, as **D3** |
| PQ-3 vs the §5 alternative | **domain + temporal** | **new, as D4** (raised by this challenge) |
| Q-4 (act vocabulary, absent binding) | implementation detail | **removed** (§7) |
| Q-6 (branch) | operational | **outside this round**: set at the P1 go |

## 10. Recommended decision structure (plain language)
| # | Decision | Options | Session A recommends |
|---|---|---|---|
| **D1** | May an organisation that cannot prove its founding date still start using Governance, from a date on which it can prove it already existed? | **Yes**, recorded as "existed on" (refines D-370) · No, founding proof only | **Yes** |
| **D2** | If the evidence conflicts, what must the registrar do? | **Record their determination and must state the known conflict, listing the conflicting documents**, or record nothing · Record nothing whenever there is any conflict | **the first** |
| **D3** | If a document gives only a year ("founded in 1998"), may the registrar record a date from it? | **No: use a dated document instead** (the naming decision always exists) · Yes: the last day of that year, marked as coming from a stated period | **No** |
| **D4** | Should the calendar answer for moments before the organisation set its time zone? | **No: only from the moment it was set** (simpler; nothing needs earlier answers today) · Yes: back to the boundary date (the approved PQ-3; needs four safety conditions) | **No** (withdraws PQ-3) |

Nothing else in this round needs the Principal.

## 11. Readiness
- **After D1–D4:**
  - a separate recording task;
  - plan v3 (A-1 … A-14, with A-6 replaced by D4's outcome and A-3 using §3's names);
  - Principal plan acceptance;
  - a P1 go naming the branch and authorising one commit.
- **No further analysis round is needed.**

## 12. Authority statement
**This report decides nothing.** It records no decision, assigns no number, changes no plan and authorises no implementation, commit, push, merge, migration or production use. Every recommendation is Session A's.

**Traceability:**
- **Decisions:** D-148, D-239, D-276, D-336, D-339, D-356, D-369, D-370;
- **Code:** `ScheduledResignationExecutor.php:43`, `PostgresScheduledResignationStore.php:168`, `HeldExclusionExecutor.php:50`, `Day.php`, `GovernanceOrganisationalServiceProvider.php:22`, `tests/Architecture/ReferenceGeographyDomainPurityTest.php`;
- **Documents:** the reconciliation proposal §3–§5; plan v2 §9, §11–§13.
