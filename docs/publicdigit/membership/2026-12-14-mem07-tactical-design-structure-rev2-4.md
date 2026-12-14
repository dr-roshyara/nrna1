# MEM-07 — tactical design, part 1: structure (decisions 1–3) — Revision 2.4

**Status: DRAFT Rev 2.4 — not reviewed, not approved.** PD-Architect, 2026-12-14, under the Role Activation Act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-architect.md`. Design only (D-581 (1)): **no slice plan, no code.**
**Revises:** Revision 2.3 (`2026-12-14-mem07-tactical-design-structure-rev2-3.md`, committed `fcf8caa2c`, sha256 `4416ff4e8719611baa79511b8f49b2cad3722cc121b4aa23e8efaf5a2d503ab8`). Revision 2.3 revised 2.2 (`2820a79c2`).
**Answers (Rev 2.4):**
- re-review **RV-20261214-03** (REVISE AND RESUBMIT; `docs/publicdigit/reviews/2026-12-14-RV-20261214-03-mem07-part1-rev2-3-review-report.md`, sha256 `2bd8ca88e1345e57e67fb9a59946de5700c7eda49ab31f16932d956f2e95f3c9`): findings **N-01 … N-07** and referrals **P-1 … P-5**;
- the Principal's **D-614** (PBDIGIT-454: option B′) and the person-record referral **R-M1** (PBDIGIT-454 design Rev 1.2, `3b293e98f`).

**Answered by Rev 2.3, unchanged:** RV-20261214-01 F-01 … F-11; D-589 … D-593.
**Plan:** `docs/plans/20261214-1059-pd-architect-three-design-revisions-plan.md`. **Test first:** the checks in Appendix A failed before this file existed, and pass now.
**Earlier revisions** (1 … 2.3) and all review reports are **not edited**.
**C-1b is paused** while this revision is open (D-588 (1)).

**Labels:** **[A]** accepted (a decision record) · **[P]** proposed by this design · **[U]** unresolved (referred).

---

## 00 · The four-question start rule (D-593)

| Question | Answer |
|---|---|
| **Which minimum-capability step does this advance?** | **Membership**, the first step of *Membership → Newsletter → root-level Forum* (D-423): the new-member application journey MEM-07, which D-568 places **before Newsletter R1** |
| **Which accepted decision authorises it?** | **D-589 … D-592** (the Principal's rulings, which require this revision), D-570 (design revision), D-588 (1) (MEM-07 first, C-1b paused), D-581 (1) (design ownership) |
| **Which dependency does it satisfy?** | the **accepted MEM-07 part 1 design** that decisions 4–8, the MEM-07 slice plan (D-581 (2)) and its Build Authorisation (D-579) all need. **It depends on:** the person-record prerequisite (PBDIGIT-454, B′ ruled by D-614) and Identity I-4 (`ActingRef`) for T0 |
| **What evidence proves completion?** | this revision **committed**, an **independent re-review** under RB-17 with no unresolved MAJOR finding, and the **Principal's acceptance**. None is claimed here |

---

## 0c · What changed from Revision 2.2

| Source | Change | Where |
|---|---|---|
| **D-589 / F-01** | **S-4 is removed as the admission path.** The path is re-derived from D-1, D-2 and D-163 and **reuses the existing admit act** (`AdmitMemberHandler` → `Member::decideAdmit`). The design shows how that act preserves the declaration, the authorised decision and the term. The favourable decision carries the **term**. B-4 is restated. No duplicate write path | §1.2, §1.4 B-4, §3.3 T7, §5 |
| **D-590 / F-02** | **effective date = decision date.** "Or later" is removed. No scheduled recording. Ex-6 corrected. Consistency with D-5(b), D-205 and the ledger guard shown | §2.1, §3.3, §3.4, §1.2 |
| **D-591 / F-03** | a **controlled closing mechanism is PROPOSED** (§4a), covering all five points. **No state, transition or closing behaviour is settled**; it returns to the Principal. Every non-terminal state without an actor-independent exit is listed | §4a, §3.1b |
| **D-592 / F-07** | **INV-7 removed** as an invariant; moved to the **inputs of decision 8** | §3.3, §5 |
| **D-593** | the four-question block | §00 |
| **F-04** | start transition **T0**, the **edit/amend commands**, the **trigger** of T2/T3/T5, and **T6/T7 when not Authorised** | §3.2, §3.3 |
| **F-05** | **`AuthorityEvidence` named as consumed.** `office` **dropped** (derived from the evidence). **Evaluation dates** stated. **T7's evidence recorded in `Decided`** for both outcomes. Verified competence → **R-5 (open, with the Principal)** | §2.1, §2.4, §3.3 |
| **F-06** | **B-3 restated:** the port exists; no Governance adapter answers recommend or admit. **S3-1e / GOV-05 added as a dependency** | §1.4, §5 |
| **F-08** | the source of the named unit is stated as a **referral (Q-R6)**, with options | §2.3, §6 |
| **F-09** | "no free text" relabelled **[P, under D-574's delegation]** | §2.4, INV-6, AC-M-1 |
| **F-10** | the record of Revision 2.2's unlisted changes, completed: the T7 guard "a valid `RecommendationRecord` exists"; INV-6 placed in §3.3; INV-7 | §0c note |
| **F-11** | baseline citation corrected to **:165** | §1.4 B-1 |
| **Q-R1** | reworded under D-589 (S-4 no longer presumed); still **open, decision 5** | §4, §6 |
| PDGE observation | **verified as a journey gap** and named as dependency **DEP-J1** (an Organisation person record for an admitted applicant). **Not resolved** | §5, §6 |

**F-10 note, for the record:** Revision 2.2 also introduced:
- the T7 guard "a valid `RecommendationRecord` exists" (Revision 2.1's T7 lacked it);
- INV-6's placement in §3.3;
- INV-7.

Its §0b omitted all three. INV-7 is withdrawn here (D-592).

---

## 0d · What changed from Revision 2.3 (RV-20261214-03; D-614; R-M1)

**Disagreements:** none. I re-read the code behind N-01 and N-05:
- `AdmitMember.php:18` carries `effectiveAt` as a separate caller field;
- Membership holds **no** `ActingRef` consumer today (search of `app/Contexts/Membership`, 2026-12-14).

| Finding | Severity | Disposition | Where |
|---|---|---|---|
| N-01 | MAJOR | **Accepted.**<br>- **T0 now requires `Bound(R)`** for the organisation, through a new Membership-owned port over Identity I-4 (`ActingRef`). `NotBound` → "ask to join the organisation's records first"; `Ambiguous` / `Unavailable` → refused.<br>- **DEP-J1 is reclassified** as a prerequisite of T0, resolved in design by PBDIGIT-454 option **B′** (D-614).<br>- **The Identity dependency is named** (B-5, §5).<br>- **R-X1 and R-X2 are stated per R.** Under B′ the officer's review keeps one human to one R in O before any binding (D-614 (1)).<br>- P-1 and P-2 are in §6. | §2.1, §1.4 B-5, §3.3 T0, §3.4 AC-T0, §4, §5, §6 |
| N-02 | MODERATE | **Accepted.** AC-S-3 is restated to depend on Q-R6. Its exclusion of Reference Geography (D-584) is kept | §3.4 |
| N-03 | MODERATE | **Accepted.** §4a point (4) now discloses the case that remains: an application waiting in **Complete or Recommended** with no one acting (including a permanently `Undetermined` authority) still **locks** the person out under R-X1, unless trigger (c) is adopted. Stated for each option; the choice stays with the Principal (P-3) | §4a (4) |
| N-04 | MINOR | **Accepted.** Ex-5 is corrected: no `office` | §3.4 |
| N-05 | MINOR | **Accepted.** New **AC-D-7**: the Admit's own `effectiveAt` equals the decision date | §3.4 |
| N-06 | MINOR | **Accepted.**<br>- Stated plainly: **accepting part 1 adopts option A** (the decision is performed through the Admit). Decision 5 keeps only A's transaction and idempotency (P-4).<br>- The T7 guard's act for an **unfavourable** outcome now depends on decision 6. | §1.2, §3.3 T7 |
| N-07 | MINOR | **Accepted.**<br>- (a) T1: "no *other* open application".<br>- (b) E1 and E2 edit the declaration and the scope only; CI-1 and CI-2 (person, organisation) are fixed.<br>- (c) Citations: `AdmitMemberHandler.php:23-27` (INV-M) and `:54` (`AuthorityRequest`); `docs/publicdigit/TODO.md:87`.<br>- (d) PBDIGIT-402 is cited on both sides (:43 and :48).<br>- (e) Q-R6 option C narrows **D-568's condition**; D-583 permits `NoUnitNamed` in addition. | §3.3, §1.2, §4a (2), §2.3 |
| Observation | — | Option A of Q-R6 brings in applicant-typed free text, which S7 PR-8 (no real personal data before a retention decision) covers. Noted for decision 8 and the retention decision; not a design change | §2.3 |

**Also new:** T7's decision date is subject to the calendar design's **Q-CAL-5** (PL-13 Rev 1.1, `2ef2c5c2f`): whether an application admission's decision date is the organisation's today, with no caller override. Not settled here.

---

## Decision 1 · The aggregate boundary

### 1.1 Already decided [A]

The application is its own aggregate, outside the Member aggregate:
- **D-2** (discovery preparation `2026-11-03-…-preparation.md:297`): *"no pending Member: the application stays outside the Member aggregate; approval records Admit"*;
- **D-207** (register :1411);
- **D-149** (register :1012).

### 1.2 The admission path (D-589; F-01) [A + P]

**[A] D-589:**
- The admission path is derived from **D-1, D-2 and D-163**. It must preserve **the applicant's declaration, the organisation's authorised admission decision and the membership term**.
- The existing Membership `admit` act is the **preferred candidate**.
- **No duplicate write path.**
- S-4 `RecordAttestedMembership` is **not** the admission path: it records "ONE row of an attested register … not an admission" (`RecordAttestedMembership.php:10-11`), and D-1 limits attested evidence to migration.
- D-566 and D-570 stand only where they do not conflict.

**The derivation:**

| Requirement | Rule | How the existing admit act already satisfies it (code read 2026-12-14) |
|---|---|---|
| **exactly one recognised basis — the applicant's declaration** | **D-1**: "every admission carries exactly one recognised basis (declaration, statutory-rule reference, or attested historical evidence for migration only)" (:296) | `AdmitMember::$declarationRef` → `Provenance::decision($actor, $evidence, $declarationRef)`. `Member::decideAdmit` **refuses** a decision provenance without a declaration reference: `RefusalReason::AdmissionBasisMissing` (`Member.php`, comment "D-1 = C1") |
| **approval records Admit** | **D-2** (:297) | `Member::decideAdmit(...)` → `accept(new Admit(...))`. The handler re-uses the person's existing Member, or creates one atomically (INV-M) (`AdmitMemberHandler.php:23-27, :70-79`) |
| **the organisation's authorised decision** | D-2, D-149, D-566 (Governance decides, via AuthorityCheck) | `AuthorityRequest(MembershipAct::Admit, actor, person, …, at = decisionDate, …)` through `AuthorityCheckPort`, and the resulting `AuthorityEvidence` stored in the Admit's provenance (`AuthorityRequest` built at `AdmitMemberHandler.php:54`) |
| **the term** | **D-163**: "each admission records its term as the organisation's rules set it (open-ended allowed); there is no platform default term" | `initialTermUntil` or `initialTermUnlimited` is required; otherwise `RefusalReason::AdmissionTermRequired`, refused before anyone is asked (`AdmitMemberHandler.php:49-53`) |
| **effective date = decision date** | **D-590**; D-205 (1), (3); D-5(b) | `decideAdmit` refuses `effectiveAt > decisionDate` (`EffectiveDateAfterDecisionDate`). Under D-590 the application passes `effectiveAt = decisionDate`, which the guard accepts |

**Conclusion [P]:** the existing admit act carries every requirement D-589 names. **MEM-07 reuses it and adds no ledger write.** What MEM-07 must supply to it:
- the **actor** (the person exercising admission authority);
- the **person** (the applicant's `PersonRef`);
- a **declaration reference** (from `ApplicantDeclaration`, §2.1);
- the **decision date**, which is also the effective date;
- the **term**, finite or open-ended, which the decision must therefore carry (§3.3 T7).

**How the decision and the Admit relate — options [P]:**

| | Option | Trade-off |
|---|---|---|
| **A** | **The favourable decision is made by performing the admit act.** One application use case asks `AuthorityCheck` once (`admit-member`, at the decision date), runs `decideAdmit` through the existing `DecideAndAppend` loop, and **only if the Admit is accepted** moves the application to `Decided (favourable)`, citing the Admit's `FactId` and the `AuthorityEvidence` | **no decided-but-unrecorded admission** (the F-02 risk); one authority check; one truth. **Recommended** |
| B | Record `Decided (favourable)` first, then perform the Admit separately | two steps that can diverge; re-creates the "decided, never recorded" gap F-02 named |

**DR-1 kept [A-derived]:** `Decided (favourable)` **asserts no current membership.** Standing is read only from the ledger, because later facts (End, Suspend) change it.

**Accepting part 1 adopts option A (N-06).** Option A is written into the operative rules (T7, INV-9, AC-D-4). So accepting this design **selects** it; it is not left to decision 5. The Principal should accept or reject it knowingly (**P-4**).

**Transactional and idempotency detail of option A** — whether the application's change and the Admit share one transaction, or are ordered with the idempotency key — is **deferred decision 5** (§5).

### 1.3 Relation to the legacy application models (D-572) [A + P]

Unchanged from Revision 2.2:
- `AdmissionApplication`, `AdmissionApplicationId` and `AdmissionApplicationState`, in `Domain\Admission\`;
- **ARC-1:** no dependency on `Domain\Application\` or `Domain\Membership\MembershipApplication`.

The reviewer confirmed the names are sound and found no collision (RV §7).

### 1.4 Boundaries and layering [A + P]

| Layer | Holds | May not |
|---|---|---|
| **Domain** (`Domain\Admission\`) | the aggregate, its value objects, states, invariants. **It receives authority results as data** (`AuthorityEvidence`) | call any port or service; know Governance, Organisation or the ledger handlers |
| **Application** (Membership) | the use cases (start, edit, submit and check, amend, recommend, decide-and-admit). It owns `AuthorityCheckPort` and **reuses the existing admit act** | read another context's tables or internals |
| **Infrastructure** (Membership) | adapters translating published contracts | put business rules in a translation |

| ID | Rule | Source |
|---|---|---|
| **B-1** | **Membership does not read Organisation.** The named unit is stored as stated, never resolved | baseline **:165** (corrected, F-11); Option A (PBDIGIT-402); D-568 |
| **B-2** | **Organisation owns placement.** NS-1 … NS-5 hold | baseline §4a; D-207; D-172; D-583 |
| **B-3** (restated, F-06) | **Governance owns authority and the admission decision.** The consumer-owned port **exists**: `Application/Organisational/Ports/AuthorityCheckPort::check(TenantId, AuthorityRequest): AuthorityDecision`. **It is unbound, except for S-4's handler**, which is given `GovernanceAttestedMembershipAuthority`. That adapter answers **`record-attested-membership` ONLY** and refuses every other act without asking (`GovernanceAttestedMembershipAuthority.php:23-26`; `MembershipServiceProvider.php:136-145`). **Today, no Governance adapter answers recommending or admitting.** Wiring the port to Governance is **S3-1e / GOV-05** (PBDIGIT-389; `NEEDS_TACTICAL_DESIGN`; depends on GOV-04 and PL-13) — **a named dependency** (§5). `MembershipAct` has `admit-member` but **no act for recommending** (decision 6) | baseline :105; D-566; D-574; docs/publicdigit/TODO.md:87 |
| **B-5** (new, N-01) | **Membership depends on Identity I-4 for T0.** The start of an application asks "who is the signed-in person in this organisation?" through a **new Membership-owned consumer port**, answered by an Infrastructure adapter over Identity's `ActingRef` (`Bound(R)` / `NotBound` / `Ambiguous` / `Unavailable`). Membership holds no such port today. It reads nothing of Identity's tables. **Not** an Organisation read: B-1 is unaffected | PBDIGIT-402 (S6:5 "Identity I-4"); D-363 (2); R-M1 |
| **B-4** (restated, D-589) | **The only membership write path is the existing admit act** (`AdmitMemberHandler` / `Member::decideAdmit`, through `DecideAndAppend`). **S-4 is not used for admission.** The aggregate calls nothing. No other context's tables are written | D-589; D-1; D-2; D-163 |

---

## Decision 2 · The value objects

### 2.1 Overview

| Value object | Reuse or new | Content | Fixed by |
|---|---|---|---|
| `AdmissionApplicationId` | new | identity | Decision 1 |
| applicant | **reuse `Organisational\PersonRef`** | the organisation reference R **to which the signed-in person is bound** (`Bound(R)`, R-M1). Under PBDIGIT-454 B′ (D-614), a newcomer obtains R by a request, an officer's review and a redeemed claim, **before** T0 | D-562; D-614; R-M1 |
| organisation | tenant scoping | the organisation applied to | D-562 |
| `ApplicantDeclaration` | new | the declaration accepted, the moment it was made, and **a stable reference** that becomes the Admit's `declarationRef` (D-1) | D-564, **D-589** |
| `UnconfirmedScope` | new | `NamedUnit` \| `NoUnitNamed`; never a placement. **The content of `NamedUnit` depends on Q-R6** (§2.3) | D-564, D-568, D-583, D-584 |
| `CompletenessFinding` | new | failed E3 items | D-573 |
| `RecommendationRecord` | new | recommender, recommendation date, **`AuthorityEvidence`**; no stance; no note | D-565, D-574, D-587 |
| **authority evidence** | **reuse `Organisational\AuthorityEvidence`** (with its `AuthorityBasis`) | actor, capacity, ruleRef, policyVersion, result, checkedAt, competenceVerified, basis | **F-05**; `AuthorityEvidence.php:16-25` |
| **decision outcome** (in `Decided`) | new | outcome; decision date (= effective date); the T7 `AuthorityEvidence`; if favourable, **the term** and the Admit's `FactId` | D-566, **D-589**, **D-590**, D-163 |
| dates | **reuse `Organisational\TimePoint`** (finite) | decision date; term end | D-590, D-575 |

**Whether `ApplicantDeclaration`'s reference reuses an existing identifier type** (e.g. `Organisational\DeclarationId`, whose current use is not checked here) **is a slice-plan detail.** The design requires only that the reference be stable and non-empty, as `decideAdmit` requires.

### 2.2 Reuse

`PersonRef`, `TimePoint` and now **`AuthorityEvidence`** are reused from `Domain\Organisational\`. That is coupling inside one bounded context, as Revision 2.2 disclosed. **No copies are created.**

### 2.3 `UnconfirmedScope` [A: D-583, D-584; source U]

The two variants are unchanged (`NamedUnit` · `NoUnitNamed`), as are CI-3 and NS-1 … NS-5.

**Where the named unit comes from (F-08) [U] — Q-R6:**
- Membership may not read Organisation (B-1).
- Organisation publishes **no unit listing** today beyond `RootUnitIdentity` (C-1 plan §2.3 (1)). In R1 Organisation knows only the root unit (interim K-4 root form).

| | Option | Trade-off |
|---|---|---|
| **A** | `NamedUnit` holds a **free-text label** the applicant types, recorded verbatim and **not an identifier**. Organisation interprets it later, when it places the member | needs no Organisation read and no listing; consistent with B-1, D-584 (the applicant names an Organisation unit in words) and "unconfirmed information". **Recommended for R1** |
| B | `NamedUnit` holds an **Organisation unit identifier** that the presentation layer obtains from an Organisation **published** unit listing | precise, but **the listing does not exist** (a new Organisation dependency), and in R1 it could list only the root |
| C | defer naming a unit until Organisation S4; R1 offers only `NoUnitNamed` | simplest, but narrows **D-568's condition** ("may name a unit or region"); D-583 permits `NoUnitNamed` *in addition* (N-07 e) — **not recommended** |

### 2.4 `RecommendationRecord` [A: D-565, D-574, D-587; P: shape]

| Field | Content |
|---|---|
| `recommender` | `PersonRef` of the person who acted |
| `recommendedOn` | the recommendation's calendar date (= the evaluation date of the T6 check) |
| `authorityEvidence` | the `AuthorityEvidence` returned for that act |

- **`office` is dropped (F-05 b).** Governance's statement of the capacity the person acted in is `AuthorityEvidence::capacity()`, and its basis is `basis()`. A separately supplied office would be caller-supplied authority, contrary to `AuthorityRequest.php:35`, and could diverge from the evidence.
- **No stance [A: D-587].** **No free text [P, under D-574's delegation]** (F-09): within E4 (who and when). Excluding the note needs no ruling.

---

## Decision 3 · States and transitions

### 3.1 The state list [A: D-582]

Seven states: **Draft · Submitted · Returned · Complete · Recommended · Decided · Closed after returns.**
- Two terminal **states**: Decided, Closed after returns.
- Three terminal **outcomes**: favourable, unfavourable, closed after returns.
- Two returns; **the third failed check closes** (D-571).

### 3.1a `Returned` vs `Draft` — decided [A: D-582]

`Returned` is a separate state.

**Revision 2.2's INV-7 ("a returned application cannot be discarded") is withdrawn** (D-592). It is an input to decision 8, not an invariant.

### 3.1b Exits from non-terminal states (F-03)

| State | Exit | Actor-independent? | If nobody acts |
|---|---|---|---|
| Draft | T1 (applicant submits) | **no** | **stays open** → covered by the D-591 proposal (§4a) |
| Submitted | T2 / T3 / T5 (the check) | **yes**: the check runs in the same operation as T1/T4 (§3.3) | does not wait |
| Returned | T4 (applicant resubmits) | **no** | **stays open** → D-591 proposal |
| Complete | T6 (the designated office recommends, authorised) | no | **waits, as sanctioned:** "Applications wait as pending" (D-149) while authority is undetermined. Indefinite waiting by an inactive office → D-591 proposal, trigger (c) |
| Recommended | T7 (the admission authority decides, authorised) | no | waits, as sanctioned (D-149). **A refused Admit** (e.g. already a member) → Q-R1 and the D-591 proposal |

**What the person can do today, without the D-591 mechanism:** nothing that ends an open application. Withdrawal is out of R1 (decision 8). **That is the gap D-591 requires closed.**

### 3.2 Diagram

```
 T0 start ──▶ Draft ──T1 submit──▶ Submitted ──T2 check passes──▶ Complete ──T6 recommend──▶ Recommended ──T7 decide──▶ Decided ■
              ↻ E1 edit            │   ▲                                                                    outcome: favourable (Admit accepted)
                                   │   │ T4 resubmit                                                                 | unfavourable
         T3 check fails AND        ▼   │
         returnCount < 2         Returned ↻ E2 amend
         (returnCount + 1)

 Submitted ──T5 check fails AND returnCount = 2 (the third failure)──▶ Closed after returns ■

 ■ terminal state · the check (T2/T3/T5) runs in the same operation as T1 and T4 · the D-591 closing proposal (§4a) adds nothing here until ruled
```

### 3.3 Transition and command table

| # | From → To | Actor | Guard | Effect |
|---|---|---|---|---|
| **T0** (F-04; N-01) | (none) → Draft | **the applicant** (D-563) | **`ActingRef` for O = `Bound(R)`** (B-5, R-M1), and applicant = that R (D-562); **R-X1** (no open application for R at this organisation) and **R-X2** (R is not already a member). `NotBound` → refused: "ask to join the organisation's records first" (PBDIGIT-454 B′); `Ambiguous` / `Unavailable` → refused, nothing recorded | a new application; `returnCount` = 0 |
| **E1** (F-04) | Draft → Draft | the applicant | — | edit **the declaration and the scope only** (either variant). CI-1 and CI-2 (person, organisation) are fixed at T0 (N-07 b) |
| T1 | Draft → Submitted | the applicant | **no *other* open application** for R at the organisation (R-X1, N-07 a); R-X2 | the content is fixed; **the check (T2/T3/T5) runs immediately in the same operation** |
| T2 | Submitted → Complete | **Membership, mechanical** (D-573) | CI-1 … CI-4 hold | finding empty |
| T3 | Submitted → Returned | Membership, mechanical | the check fails **and** `returnCount < 2` | `returnCount` + 1; the finding names the failed items |
| **E2** (F-04) | Returned → Returned | the applicant | — | amend **the declaration and the scope only**; CI-1 and CI-2 are fixed (N-07 b) |
| T4 | Returned → Submitted | the applicant | R-X2 | content fixed; **the check runs immediately** |
| T5 | Submitted → Closed after returns | Membership, mechanical | the check fails **and** `returnCount = 2` | terminal; the person may apply again (D-569) |
| T6 | Complete → Recommended | the designated office, through a person | `AuthorityCheck` = `Authorised` **at the recommendation date** | `RecommendationRecord` with evidence |
| T6′ (F-04) | Complete → Complete | — | `AuthorityCheck` = `NotAuthorised` / `Undetermined` / unavailable | **nothing recorded**; it waits (D-149, D-167, D-238) |
| T7 | Recommended → Decided | **the admission authority** (D-566), through a person | a valid `RecommendationRecord` (D-565); its content does not constrain the outcome (D-587); `AuthorityCheck` = `Authorised` **at the decision date**: for a favourable outcome the `admit-member` act; **for an unfavourable outcome, the act decision 6 names** (N-06). **Favourable:** the decision carries the **term** (D-163) and **effective date = decision date** (D-590), **and the existing admit act accepts the Admit** (option A, §1.2) | terminal. `Decided` records the outcome, the decision date, **the T7 `AuthorityEvidence`** (both outcomes, F-05 e), and if favourable the term and the Admit's `FactId` |
| **T7′** (F-04) | Recommended → Recommended | — | `AuthorityCheck` not `Authorised` | **nothing recorded**; it waits |
| T7″ | Recommended → Recommended | — | favourable, but **the Admit is refused** (e.g. a membership in force already exists) | nothing recorded on the application → **Q-R1** (decision 5) and the D-591 proposal, trigger (a) |

**Evaluation dates (F-05 c):**
- T6 is evaluated at the **recommendation date**, and T7 at the **decision date**.
- Each is the organisation's calendar date of the act, supplied by the caller (D-5(a) Z1, as `AdmitMember::$decisionDate` is). **For T7, this is open:** the calendar design's **Q-CAL-5** asks whether an application admission's decision date is the organisation's today with no caller override (PL-13 Rev 1.1). Not settled here.
- The domain reads no clock.

**Which act Governance checks for an unfavourable decision** — the same `admit-member` competence, or a separate act — is **decision 6**. The design records the evidence either way.

**Invariants:**
- INV-1, INV-1a: `returnCount` ∈ {0, 1, 2}; only T3 increments it; T5 fires on the third failure.
- INV-2: no return without a non-empty finding (D-573).
- INV-3: the check is mechanical; A-1 is settled for R1 (D-573).
- **INV-4 (corrected, D-590, D-575):** in `Decided` the effective date **equals** the decision date and **cannot change**.
- INV-5: no transition lets Membership decide admission. T5 ends an application only mechanically.
- **INV-6:** no stance **[A: D-587]**; no free text **[P, under D-574's delegation]** (F-09). The office cannot block.
- **INV-7: withdrawn** (D-592).
- INV-8: `NamedUnit` and `NoUnitNamed` are treated alike by the check (D-583).
- **INV-9 [P] (D-589, option A):** `Decided (favourable)` exists **only if** the existing admit act accepted the Admit, and it cites that Admit's `FactId`.
- **INV-10 [P] (F-05 e):** every `Decided` holds the `AuthorityEvidence` of T7, whatever the outcome.

**Verified competence (F-05 d) [U] — R-5, open with the Principal:**
- An answer can be `Authorised` with `competenceVerified = false`.
- The interim adapter grants admission to owner and admin (`InterimRoleAuthority.php:49`).
- **This design records `competenceVerified` as given and does not decide whether `false` suffices.** That is R-5, against D-149's "admission authority is never assumed or inferred".

### 3.4 Acceptance criteria (design level) and examples

The completeness items CI-1 … CI-4 and AC-Q-1 … AC-Q-4, AC-R-1, AC-R-2, AC-S-1, AC-S-2 and AC-M-2 are **unchanged** from Revision 2.2 (D-583, D-584, D-571 unchanged). **AC-S-3 is restated below** (N-02).

**Changed or added:**

| ID | Criterion | Source |
|---|---|---|
| **AC-M-1** (relabelled) | a `RecommendationRecord` holds recommender · date · `AuthorityEvidence`; **no stance [A: D-587]; no note [P, D-574 delegation]**; **no separately supplied office** | D-587, F-05, F-09 |
| **AC-T0** (extended, N-01) | `start` is refused, and nothing is recorded, when `ActingRef` for O answers **`NotBound`** (message: ask to join the organisation's records first), **`Ambiguous`** or **`Unavailable`**; and when R has an open application at the organisation (R-X1) or a membership in force there (R-X2) | F-04; N-01; R-M1 |
| **AC-S-3** (restated, N-02) | `UnconfirmedScope` accepts **no Reference Geography reference** (`ReferenceUnitId`; D-584). **What a `NamedUnit` holds follows Q-R6:** under option A a free-text label, under option B an Organisation unit reference, under option C no `NamedUnit` in R1 | D-584, D-147, Q-R6 |
| **AC-T1** | submitting runs the check in the same operation; an application never rests in `Submitted` waiting for someone | F-04 |
| **AC-W** | T6 or T7 with an answer other than `Authorised` records nothing and leaves the state unchanged | F-04; D-149 |
| **AC-D-1** (kept) | T7 requires a valid `RecommendationRecord`; Governance's outcome is not constrained by it | D-565, D-566, D-587 |
| **AC-D-2** (kept) | no read contract derives standing from `Decided` | DR-1 |
| **AC-D-3** (corrected) | **effective date = decision date**, and it cannot change | D-590, D-575 |
| **AC-D-4** | a favourable `Decided` exists only with an accepted Admit carrying the applicant's declaration reference, the term and the T7 evidence | D-589, D-1, D-163, INV-9 |
| **AC-D-5** | a favourable decision without a term is refused before anything is recorded (`AdmissionTermRequired`) | D-163 |
| **AC-D-6** | every `Decided` (both outcomes) holds the T7 `AuthorityEvidence` | INV-10 |
| **AC-D-7** (new, N-05) | the Admit performed at T7 carries **`effectiveAt` equal to the decision date** (`AdmitMember.php:18` is a separate caller field; `decideAdmit` alone would accept an earlier one) | D-590, N-05 |

**Examples:** Ex-1 … Ex-4 are unchanged. **Ex-5 is corrected (N-04):** the designated office recommends → `Recommended` with **who · when · evidence** (the capacity is in the evidence; there is no separate `office`). There is no "for" or "against" (D-587). **Ex-6 is corrected (F-02):** Governance decides favourably on 14 March with an open-ended term. In the same operation, the existing admit act records an Admit effective **14 March** (= the decision date), citing the applicant's declaration and the T7 evidence. The application becomes `Decided (favourable)` citing the Admit. **Nothing is future-dated; nothing is scheduled.**

---

## 4 · Rules that span aggregates

- **R-X1** (one open application per person per organisation; option A: an application-service check plus a partial unique constraint over **open** states) is **unchanged**. **Its lock-out risk (F-03 (3)) is what D-591 requires removed** (§4a, point 4).
- **R-X2** (no application from a member) is checked on T0, T1 and T4 (refusing the command).
- **Both work per R, not per human being (N-01).** Two references for one human in one organisation would defeat both. **Under PBDIGIT-454 option B′ (D-614 (1))**, an officer reviews every newcomer's request against the organisation's records **before** any binding, so one human holds one R in O. That review is the safeguard, not R-X1 or R-X2. **P-2** (the Principal): confirm that no further rule is needed in Membership.

**Q-R1 (reworded under D-589) [U], decision 5:**
- A person becomes a member by another route (e.g. an authorised import, PBDIGIT-401) **while their application is open**.
- **At T7 the existing admit act then refuses the Admit.** What happens to the application?
- Under option A, the application holds **no favourable decision** (T7″), so DR-1 is never at risk. But the application is left in `Recommended`.
- The open question is **the application's outcome**, not a contradiction with the ledger. **This overlaps D-591 trigger (a)**, so the Principal may rule both together.

---

## 4a · PROPOSAL — controlled closing of applications that would otherwise stay open (D-591) [P — for a separate ruling]

**Nothing in this section is settled.** D-582's seven states stand until the Principal rules. No transition is added to §3.3 on the strength of this proposal.

**(1) Triggers:**

| # | Trigger | Detected by | Applies in |
|---|---|---|---|
| (a) | **membership established by another valid route** (e.g. an authorised import) | Membership's own ledger, same context: at T0/T1/T4 (R-X2) **or** when T7's Admit is refused because a membership is in force | Draft, Returned, Complete, Recommended |
| (b) | **no applicant action** for a period **N** | the time since the last applicant command (start, E1/E2, T1/T4) | Draft, Returned |
| (c) | **no office or authority action** for a period **M** | time in Complete or Recommended | Complete, Recommended — **sensitive:** D-149 sanctions waiting while authority is undetermined. **Recommended: (c) is NOT a trigger in R1**, unless the Principal decides otherwise |

**N (and M, if (c) is adopted) are business values for the Principal.** This design picks no number.

**Mechanism options:**

| | Option | Trade-off |
|---|---|---|
| **A** | **one new terminal state, `Closed`, with a reason** (`membership-established-otherwise` · `no-applicant-action`). It is reached **mechanically** by Membership, like T5: no discretion and no Governance decision | explicit, auditable, releases R-X1. **Adds a state, which needs the Principal's ruling.** **Recommended** |
| B | reuse `Closed after returns` for these cases | conflates a ruled meaning (D-569, D-571) with new ones — **not recommended** |
| C | no new state: R-X1 ignores applications that are stale or superseded, so they stay open but no longer block | no state change, but an application that "looks live" remains, which is what the E8 recommendation rejected (A10:45) |

**When (b) is evaluated (if A is adopted):**
- **(i) lazily, when the same person starts a new application.** An open application past N is closed first, then T0 proceeds. **No scheduler is needed.** **Recommended for R1.**
- (ii) by a periodic sweep. This needs an operational runner, which Membership does not have for this in R1.

**(2) Notification:**
- R1 sends **no notification**. *Note (N-07 d):* PBDIGIT-402 says so at :43, but its acceptance criterion at :48 says the admission "sends the admission message". The story conflicts with itself. This proposal follows :43, and the conflict is for the story's owner.
- The closure, its reason and its date are **visible in the applicant's own view** (the MEM-12 read contract).
- If the Principal wants a message, that is a separate, later capability.

**(3) Record and audit:** a closure records:
- the **reason**;
- the **date**;
- the **triggering evidence** — for (a), the `FactId` of the membership found; for (b), the date of the last applicant command and N.

It writes **nothing to the ledger**. The application's history (declaration, findings, recommendation) is kept.

**(4) No blocking of a later application, and what still blocks (corrected, N-03):**
- `Closed` is terminal, so R-X1's open-state constraint releases.
- Under (b)(i), a person starting anew is never blocked by their own stale application **in Draft or Returned**.
- Under (a), the person is a member, and R-X2 applies by design.
- **What remains:** an application waiting in **Complete or Recommended** with no one acting, including a permanently `Undetermined` authority, **still locks the person out** under R-X1, because trigger (b) does not apply there and (c) is recommended out of R1. D-149 sanctions waiting "when an organisation's filed rules do not say who admits". It does not sanction a designated office that never acts.

| Mechanism | Complete or Recommended, nobody acting |
|---|---|
| A, with (a) and (b) only | **locked out** until someone acts |
| A, plus (c) with a period M | released after M; closes without a decision, against the sensitivity noted in (1) |
| C (R-X1 ignores stale applications) | released, but the application stays "live" |

**This is the remaining gap against D-591's "must not permanently prevent".** The Principal chooses (**P-3**). My earlier recommendation (no (c) in R1) stands, now with its cost stated.

**(5) Interaction with the register and the lifecycle:**
- **Membership keeps authority over its lifecycle.** The closure only reads Membership's own ledger (same context; no Organisation or Governance read).
- It never writes or alters a membership fact.
- It never substitutes for a Governance decision: a closed application was **not refused**.
- D-571's return bound and D-582's states are unchanged, except for the addition the Principal may rule.

**What the Principal is asked to rule:**
- option A, B or C;
- the reasons (a), (b) and (c);
- N, and M if (c) is adopted;
- (b)(i) or (ii);
- whether R1 needs a notification.

---

## 5 · Dependencies (named, not resolved)

| Depends on | What part 1 needs from it |
|---|---|
| **Decision 4** (the decision's shape) | the outcome's exact shape: term, evidence, `FactId` reference (INV-9, INV-10) |
| **Decision 5** (the admission invocation) | option A's transaction and idempotency; **Q-R1**; T7″ |
| **Decision 6** (the authority port's use) | the act for **recommending** (none in `MembershipAct`); the act for an **unfavourable** decision; request content; unavailable answers |
| **S3-1e / GOV-05** (PBDIGIT-389) (F-06) | **a Governance adapter for `AuthorityCheckPort`** that answers recommend and admit. Today the port is unbound except for S-4. `NEEDS_TACTICAL_DESIGN`; depends on GOV-04 and PL-13 (TODO.md:87) |
| **Decision 7** (events) | what other contexts learn, and when |
| **Decision 8** (out-of-R1 list) | withdrawal, expiry; **INV-7 as an input** (D-592) |
| **D-591 ruling** | the closing mechanism (§4a) |
| **R-5** (optional, the Principal) | whether `competenceVerified = false` suffices for T6 or T7 |
| **Q-R6** (§2.3) | the content of `NamedUnit` |
| **The person-record prerequisite (N-01; was DEP-J1)** — **a prerequisite of T0**, not only of the newsletter | A newcomer has no R in O until Organisation records them and Identity binds them. **Designed in PBDIGIT-454**, option **B′ ruled by D-614**: a request, an officer's review, the existing claim, then redemption. Open there: BQ-1 (self-service request) and BQ-2 (claim delivery). **Owner: Organisation (with Identity's existing claim).** |
| **Identity I-4 (`ActingRef`) through a new Membership port (B-5)** | T0's `Bound(R)` guard. Membership has no consumer of it today |
| **The calendar: Q-CAL-5** (PL-13 Rev 1.1) | whether T7's decision date is the organisation's today, with no caller override |
| **DEP-J1, as it stood in Rev 2.3 (kept for the record) — an Organisation person record for an admitted applicant (journey Membership → Newsletter)** | **Verified fact:** K-4's audience keys are "every R Organisation's person records carry (`referencesCarried`; INV-K)" (`Organisation/Application/Published/MembersOfScopeAsAt.php`, docblock item 3). Delivery reads the contact from Organisation's person profile (D-354, D-101). **Verified fact:** Organisation's person-record use cases (S-3) "have NO actor-facing caller until S-5" (`OrganisationServiceProvider.php:59-60`); S-5 is the import path. **Consequence:** a person admitted through MEM-07 holds a membership, but **unless Organisation has a person record carrying their reference (with a contact), K-4 will not list them and no newsletter can reach them.** No creation path for a self-service applicant is evident. **Owner: Organisation (D-101).** **Not resolved here**; it is a journey dependency for the Principal (§6) |

---

## 6 · Open questions

**Resolved since Revision 2.2:** R-1 (D-589), R-2 (D-590), R-3 (D-591, which asks for this proposal), R-4 (D-592).

| ID | Question | Class | Who | Recommendation |
|---|---|---|---|---|
| **D-591 proposal** | the closing mechanism (§4a) | **essential before implementation** (D-591 requires it); **not blocking the review** | the Principal | option A; triggers (a) and (b), not (c); (b)(i) lazy; no notification in R1; N for the Principal |
| **Q-R1** (reworded) | the application's outcome when T7's Admit is refused because the person is already a member | **essential, decision 5** | the Principal | none yet. It may be ruled together with D-591 trigger (a) |
| **R-5** | must T6/T7 evidence show verified competence? | optional (RV §12) | the Principal | none; the design records the flag |
| **Q-R6** | the content of `NamedUnit`: free label, unit identifier, or none in R1 | **essential before implementation** (it fixes the type); not blocking the review | the Principal | **A — a free-text label** in R1 |
| **DEP-J1 → the person-record prerequisite** | **reclassified: a prerequisite of T0** (N-01). Designed in PBDIGIT-454; B′ ruled (D-614) | essential | the Principal (Organisation) | **ruled in part (D-614)**; BQ-1 and BQ-2 open |
| **P-1 / R-M1** | does D-562's "any person holding an Identity `PersonRef`" mean an R bound in O, so T0 requires `Bound(R)`? | **essential** | the Principal | **yes**. Under B′ the newcomer holds R before applying, so D-562's literal condition is met (PBDIGIT-454 Rev 1.2, RF-1 part 1) |
| **P-2** | with R-X1 and R-X2 per R, is the B′ officer review a sufficient safeguard against one human applying under two references? | essential | the Principal | **yes**, under D-614 (1); no extra Membership rule |
| **P-3** | the case left by N-03: an application waiting in Complete or Recommended with nobody acting | essential, with the D-591 ruling | the Principal | none beyond §4a's table; my default stands, with its cost stated |
| **P-4** | accepting part 1 adopts option A (decision through the Admit): confirm that it belongs to part 1 | essential | the Principal | **yes**, part 1 |
| **P-5** | Q-R6, with AC-S-3 now consistent | essential before implementation | the Principal | A, a free-text label |

**Gate outcome:**
- **Ready for an independent re-review.**
- **Not accepted. Not ready for implementation:** the D-591 proposal, Q-R1 and Q-R6 need rulings first, and no slice plan (D-581 (2)) or Build Authorisation (D-579) exists.

---

## 7 · Review requirement (re-review under RB-17; depth by tier, D-585 — R2)

**Artefacts:**
- this revision, committed, with its SHA-256 in the commission;
- Revision 2.2 (`2820a79c2`) and the RV-20261214-01 report (verbatim, as relayed);
- register §11.359, §11.360, §11.363, §11.364 and **§11.366** (D-589 … D-593), operative text;
- discovery preparation `2026-11-03-…:296-297` (D-1, D-2, D-5(b));
- register D-163, D-205, D-149, D-167;
- code, read only:
  - `AdmitMemberHandler.php`, `AdmitMember.php`, `Member.php` (`decideAdmit`);
  - `RecordAttestedMembership.php`;
  - `AuthorityCheckPort.php`, `AuthorityRequest.php`, `AuthorityEvidence.php`, `AuthorityBasis.php`;
  - `GovernanceAttestedMembershipAuthority.php`, `MembershipServiceProvider.php:136-145`, `InterimRoleAuthority.php`;
  - `Organisation/Application/Published/MembersOfScopeAsAt.php`, `OrganisationServiceProvider.php:40-60`;
- TODO.md:87 (GOV-05).

**A reviewer should challenge:**
1. **F-01 … F-11:** does each finding's proposed correction appear, as §0c claims?
2. **D-589:**
   - Does the existing admit act really carry the declaration (D-1), the authorised decision, the term (D-163) and the effective date (D-590), as §1.2 shows?
   - Is anything missing that only S-4 had?
   - Is there any second write path?
3. **Option A (§1.2):** does performing the Admit as part of T7 remove the decided-but-unrecorded gap? Does it put any Governance decision into Membership's hands?
4. **D-590:** is "or later" gone everywhere (T7, INV-4, AC-D-3, Ex-6)? Is the D-205 guard satisfied with no scheduled recording?
5. **D-591 (§4a):**
   - Are all five points covered?
   - Is anything in §3 or elsewhere presented as settled that only the proposal contains?
   - Is (c)'s exclusion consistent with D-149?
6. **D-592:** is INV-7 gone as an invariant, and present only as a decision-8 input?
7. **F-04:** are T0, E1, E2, the T2/T3/T5 trigger, T6′ and T7′ complete? Can any application rest in `Submitted`?
8. **F-05:**
   - Is `AuthorityEvidence` consumed with no copy?
   - Is dropping `office` correct?
   - Are the evaluation dates right?
   - Is T7's evidence recorded for both outcomes?
   - Is R-5 left open?
9. **F-06:** is B-3 now a true statement of the code? Is S3-1e/GOV-05 a named dependency?
10. **F-08 / Q-R6:** is option A consistent with B-1 and D-584?
11. **Q-R1:** reworded without presuming S-4, and not quietly resolved?
12. **DEP-J1:** is the verified gap stated accurately, and left unresolved and owned by Organisation?
13. **D-593:** does §00 answer the four questions truthfully?
14. **Anything presented as settled that the record does not settle**, or the reverse.
15. (Rev 2.4) **N-01 … N-07:** does each disposition in §0d appear in the text?
16. (Rev 2.4) **T0 and B-5:** is a Membership-owned port over `ActingRef` the right shape, and does it keep B-1 (no Organisation read)?
17. (Rev 2.4) **R-X1 and R-X2 per R:** is resting on B′'s officer review sound under D-614?
18. (Rev 2.4) **§4a (4):** is the remaining lock-out stated fully and neutrally?

---

## What this document is not

Not reviewed. Not approved. Not accepted. Not a slice plan. Not an implementation authorisation. The closing mechanism is **a proposal only**. Q-R1, R-5, Q-R6 and P-1 … P-5 are open for the Principal.

## Traceability

RV-20261214-03 N-01 … N-07 and P-1 … P-5 · D-614 · PBDIGIT-454 Rev 1.2 (`3b293e98f`) · PL-13 Rev 1.1 (`2ef2c5c2f`) · Rev 2.3 `4416ff4e…3ab8` (`fcf8caa2c`) · RV-20261214-01 F-01 … F-11 and referrals R-1 … R-5 (relayed verbatim by PDGE, 2026-12-14; not yet filed) · D-589 … D-593 (§11.366; `92a6cf325`, `205e12888`) · D-581 … D-587 (§11.363–§11.364) · D-562 … D-575 · D-1, D-2, D-5(b) (2026-11-03 discovery preparation :296-297, table §7.3) · D-163 (:1092) · D-205 (:1395) · D-149 · D-167 · D-207 · D-238 · D-354 · D-101 · D-588 (1) · baseline :105, :165, §4a · PBDIGIT-402 · PBDIGIT-389 / GOV-05 (TODO.md:87) · code read, not changed: `Application/Organisational/{AdmitMemberHandler,AdmitMember,RecordAttestedMembership}.php`, `Application/Organisational/Ports/{AuthorityCheckPort,AuthorityRequest,MembershipAct}.php`, `Domain/Organisational/{Member,AuthorityEvidence,PersonRef,TimePoint}.php`, `Infrastructure/Providers/MembershipServiceProvider.php:136-145`, `Infrastructure/Adapters/Governance/GovernanceAttestedMembershipAuthority.php`, `Organisation/Application/Published/{MembersOfScopeAsAt,MemberOfScope}.php`, `Organisation/Infrastructure/OrganisationServiceProvider.php:40-60` · Revision 2.2 `6d02c64e…9a3a` (`2820a79c2`).

## Appendix A · The acceptance checks (written before this revision)

```python
"""Acceptance checks for MEM-07 part 1 Rev 2.4 (written BEFORE the revision)."""
import re, sys
try: t=open(sys.argv[1]).read().split("## Appendix A")[0]
except FileNotFoundError: print("FAIL: Rev 2.4 does not exist"); sys.exit(1)
f=[]
def need(c,m):
    if not c: f.append(m)
need("4416ff4e" in t and "2bd8ca88" in t, "cites Rev 2.3 and RV-03 hashes")
for k in ["N-01","N-02","N-03","N-04","N-05","N-06","N-07"]:
    need(re.search(rf"^\| {k} \|", t, re.M), f"disposition row {k}")
for p in ["P-1","P-2","P-3","P-4","P-5"]:
    need(p in t, f"referral {p} carried")
need("D-614" in t and "R-M1" in t, "D-614 and R-M1 applied")
need(re.search(r"\*\*T0\*\*[^\n]*Bound\(R\)", t), "T0 guard requires Bound(R)")
need("NotBound" in t and "Ambiguous" in t and "Unavailable" in t, "AC-T0 refusal cases")
need("B-5" in t and "ActingRef" in t, "Identity I-4 dependency named")
need("per R" in t, "R-X1/R-X2 scope per R stated")
need("AC-D-7" in t and "effectiveAt" in t, "N-05 AC")
need("adopts option A" in t, "N-06 stated plainly")
need("no *other* open application" in t or "no other open application" in t, "N-07 (a)")
need("Q-CAL-5" in t, "calendar dependency for the decision date")
need("Complete or Recommended" in t and "lock" in t.lower(), "N-03 disclosure")
need("D-568" in t and "condition" in t, "N-07 (e)")
need("23-27" in t and ":54" in t and "docs/publicdigit/TODO.md:87" in t, "N-07 (c) citations")
need("prerequisite of T0" in t, "DEP-J1 reclassified")
need("not reviewed" in t.lower() or "Not reviewed" in t, "status honest")
print("\n".join("FAIL: "+x for x in f) if f else "PASS: all checks"); sys.exit(1 if f else 0)
```
