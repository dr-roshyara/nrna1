# PBDIGIT-447 G-1: Governance's published newsletter authority and participation answers — EP-01 plan proposal, Rev 1

- **Status:** **PROPOSED, Rev 1** — for an independent read-only review, then the Principal's decisions (Q-G1-1 … Q-G1-5). **Planning only. No implementation is authorised**; implementation needs its own GO. A separate story from PBDIGIT-446 (Communication) and PBDIGIT-448 (Organisation).
- **Owner:** Session A (Governance context, PublicDigit).
- **Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)**
- **Commissioned by:** the Principal's review of C-1 Rev 2.4.1 (2026-12-10), Part B: "establish the published Governance authority and participation contracts required by Newsletter R1; preserve Governance ownership".

## 1. Business purpose (minimum capability)
Newsletter R1 needs two answers from Governance, callable by Communication **without any Governance Domain type**:
1. **Authority** — is this person the newsletter editor for this series and unit on day d? (K-5; journey steps 1 and 3 of PBDIGIT-446.)
2. **Participation** — which standing receives newsletters on day d? (K-7; journey step 3; applied by Communication to K-4's intervals.)
Plus, per S-7 Q-13 (b), **which Governance answer authorises establishing and drafting a series** — a Governance decision Communication must not make. Nothing beyond what R1 needs: no permission engine, no Forum, no segmentation.

## 2. Authority and sources (verified)
| Source | What it fixes |
|---|---|
| D-408 | no Governance **Domain** type is listed as published language |
| S-7 plan Rev 2.4.1 Q-12 (a), D-548 | a separate Governance story publishes **primitive-typed Application entries** for K-5 and K-7 and resolves F5/F6, **before C-2** |
| S-7 Q-13 (b), ADR §2 item 5, D-300, D-60, D-361, blueprint §5.1 step 1 | Governance owns designation and authority; **which Governance answer authorises establishing, drafting (and later closing) a series is decided in G-1**; D-300 option B (action-type matching) is undecided; a series is created by a committee decision (blueprint step 1, D-60); a designation = (person, series, unit) (D-361) |
| D-368 (2) | K-7 accepted for development and test; **F5 (an explicit refusal verdict) and F6 (standing versus belonging; the `InForceUnrestricted` vocabulary) before the first consumer** |
| Review `2026-11-26-session-c-independent-s3-1d-4-gq-3-review.md` | a consumer would have to import `Day` (Domain), `ParticipationRuleAsAt` (final class), `ParticipationRuleAnswer` (unlisted; its `answered(int, int, ParticipationRule)` factory leaks a Domain type), and for K-5 `FunctionalOfficeAuthorityCheck`, `FunctionalAct`, `PersonRef`, `UnitRef`; a refused K-7 answer drops the day asked (:179) |
| `FunctionalOfficeAuthorityCheck::check(TenantId, PersonRef, FunctionalAct, Day): AuthorityAnswer` | K-5 today; `FunctionalAct::sendNewsletter(string $seriesRef, UnitRef $unit)` is the only act (D-300) |
| `ParticipationRuleAsAt::forOrganisation(TenantId, Day): ParticipationRuleAnswer` | K-7 today; `ParticipationRule::platformDefault()` (D-161): newsletters `in-force-and-not-suspended` |
| `AttestedMembershipAuthorityCheck::check(TenantId, string …, int $day)` | **the precedent** for a primitive-typed published Governance entry |
| `published-language.json` | lists `AuthorityAnswer`, `AuthorityVerdict`, `GovernanceDays` (and other Governance types); **not** `ParticipationRuleAnswer`, `ParticipationRuleAsAt`, `FunctionalOfficeAuthorityCheck` |
| Governance `PersonRef` (D-294) | opaque, non-empty |

## 3. DDD
- **Owner:** Governance — authority, designation, the participation rule. **Communication only consumes answers**; it never decides who may act.
- **Consumer:** Communication (PBDIGIT-446 C-2), through its own `EditorAuthority`, `ParticipationRule` and `SeriesDesignation` ports.
- **No new authority model:** the entries wrap the existing checks; Governance's rules (D-145, D-300, D-357, D-358, D-361) are unchanged.

## 4. Design (hexagonal; proposed, subject to Q-G1-1 … 5)
- **G-1a — primitive published entries (Application, Governance):**
  - `NewsletterEditorAuthority::check(TenantId $organisation, string $actorRef, string $seriesRef, string $unitRef, int $day): AuthorityAnswer` → builds `PersonRef`, `UnitRef`, `Day`, `FunctionalAct::sendNewsletter` internally and delegates to `FunctionalOfficeAuthorityCheck` unchanged. Invalid primitives → a refusal in `AuthorityAnswer`'s vocabulary, never an exception carrying the value. (Q-G1-1 on the unit argument; Q-G1-4 on the actor reference.)
  - `NewsletterParticipationRule::forDay(TenantId $organisation, int $day): ParticipationRuleAnswer` → delegates to `ParticipationRuleAsAt`.
- **G-1b — F5 and F6 (K-7's answer):** F5 — `ParticipationRuleAnswer` carries an explicit verdict (answered | refused) **and keeps the day asked in a refusal**; F6 — the standing vocabulary aligned (Q-G1-2); the published factory no longer takes the Domain `ParticipationRule` (an internal named constructor, or primitives).
- **G-1c — series operations (Q-G1-3):** the published answer that authorises establishing and drafting a series, in authority form (Authorised / NotAuthorised / Unknown + `closedThrough`; Unknown fails closed), as the Principal decides.
- **Publication:** list the new entries and `ParticipationRuleAnswer` (and any G-1c answer) in `published-language.json` — the provider's act; Communication's admission is C-2's (C-1 Q-C1-2, L4 `GOVERNANCE_ADMISSION` = this story's decision ID).

## 5. Risk tier
`npm run engineering-path:classify` on `app/Contexts/Governance/Application/Organisational/NewsletterAuthority.php`, `…/ParticipationRuleAsAt.php`, `…/PublishedLanguage/ParticipationRuleAnswer.php`, `tests/Architecture/baselines/published-language.json`, `tests/Unit/Contexts/Governance/Application/Organisational/NewsletterAuthorityTest.php` printed **R2**. (Final file names per §8 after Q-G1-1 … 5.)

## 6. Strict TDD
**Execution rule:** no production code before its behavioural test has been run and its failing result recorded; one behaviour at a time; minimum GREEN; refactor while green; no test weakened; planted faults; independent review; stop.

| # | Behaviour (test first) |
|---|---|
| G-T1 | the editor entry answers exactly what `FunctionalOfficeAuthorityCheck` answers for the same (person, series, unit, day) — Authorised, NotAuthorised and Unknown each (existing fixtures) |
| G-T2 | invalid primitives (empty actor, empty series, a day out of range) → refused, never an exception that carries the value |
| G-T3 | the participation entry answers `ParticipationRuleAsAt`'s answer; a refused answer **keeps the day asked** and states its verdict (F5) |
| G-T4 | the standing labels follow Q-G1-2's vocabulary (F6) |
| G-T5 | no published entry or answer exposes a Governance Domain type (an architecture test over the listed types' public signatures, D-408) |
| G-T6 | **tenant isolation** (Rule 9): two organisations; A's designation never authorises in B |
| G-T7 | series operations per Q-G1-3 |
| G-T8 | the A-3 listing; the ratchet does not rise |
Planted faults: pass a different unit to the wrapped check (G-T1 fails); drop the day from a refusal (G-T3 fails); leak `Day` in a signature (G-T5 fails).

## 7. Stop conditions
Q-G1-3 requires deciding D-300 option B (action-type matching) — **stop; that is the Principal's ARB decision, not G-1's**; any change to Governance's authority rules (D-145, D-300, D-357, D-358, D-361); any Communication or Organisation file; a RED failing for another reason; the file allowlist growing.

## 8. File allowlist (proposed; finalised with the decisions)
Governance Application: the two (or three, with G-1c) entry classes; `PublishedLanguage/ParticipationRuleAnswer.php` (F5/F6); `ParticipationRuleAsAt.php` only if F6 changes its labels; their unit tests under `tests/Unit/Contexts/Governance/Application/Organisational/`; one architecture test (G-T5); `tests/Architecture/baselines/published-language.json`; the Governance developer guide (one file) and index; evidence under `docs/publicdigit/governance/evidence/<date>-pbdigit447-g1/`; records. **Nothing else.**

## 9. Open decisions for the Principal
| # | Question | Options | Recommendation |
|---|---|---|---|
| **Q-G1-1** | The unit in the editor check | (a) `string $unitRef` passed by the consumer (Communication gets the root unit from Organisation's published `RootUnitIdentity`); (b) Governance resolves the organisation's root unit itself | **(a)** — Governance answers for the unit it is asked about; R1's "root only" stays Communication's scope rule, not hard-wired into Governance |
| **Q-G1-2** | F6: the standing vocabulary | (a) keep `in-force-and-not-suspended` / `belonging` (D-161's content) and **record** the mapping to M-TDD-01's `InForceUnrestricted` and Membership's C1/C2 facts; (b) rename to M-TDD-01's vocabulary | **(a)** — D-161 is the decided content; a recorded mapping closes F6 without renaming a decided rule |
| **Q-G1-3** | Which Governance answer authorises **establishing** and **drafting** a series (Q-13 (b)) — and later closing | (a) **the designation answer**: the actor is the designated editor (D-361) of this series and unit on d — Communication establishes its operational `Series` when a designation for it exists, and drafting is authorised by the same designation (no new act; `sendNewsletter` still authorises sending only); (b) **a new `FunctionalAct` per operation** — needs D-300 option B (action-type matching), undecided: an ARB decision first; (c) establishing requires a **committee decision** (blueprint §5.1 step 1, D-60) answered by a new published query; drafting by (a) | **(a) for drafting; for establishing, the Principal chooses (a) or (c)** — (a) is the smallest (a designation already names the series, D-361); (c) is the blueprint's letter. **(b) is not recommended for R1** (it opens D-300 B). Closing is deferred with C-2 (Q-C1-7) |
| **Q-G1-4** | **Which person reference is the actor?** Governance's `PersonRef` is opaque (D-294); designation records hold some reference; K-4 returns Organisation's R; D-225 gives each context its own `ContextPersonRef` | to be **established from the source before RED** (which reference Governance's designation records hold, and which reference C-2 can obtain for the signed-in editor) | **Establish, do not assume** — if it is not the reference C-2 can obtain without a new Identity contract, **stop and return** (it would be a cross-context mapping, not G-1's) |
| **Q-G1-5** | The review's F2, F3, F7 (documentation, comments, test labels) | (a) in G-1; (b) a later follow-up as D-368 says | **(b)** — not needed for the first consumer; keeps G-1 minimal |

## 10. Acceptance criteria
G-AC1: G-T1 … G-T8 pass, each with a recorded RED. G-AC2: planted faults caught. G-AC3: no published Governance type exposes a Domain type (D-408). G-AC4: D-368's F5 and F6 recorded as closed. G-AC5: Governance unit and PostgreSQL suites have no new failure (by test name); the ratchet does not rise.

## 11. Not in scope
Communication's ports and adapters (C-2); Forum moderation; segmentation; any new authority rule; S3-1d-3, T-1, S3-2; production.

## 12. Next actions
1. Independent read-only review of this plan. 2. The Principal's decisions Q-G1-1 … Q-G1-5 (Q-G1-3 may need an ARB step if (b) is chosen). 3. Q-G1-4 established from the source. 4. A separate implementation GO.

**Traceability:** D-408 · D-548 (S-7 Q-12 (a), Q-13 (b)) · D-368 (F5, F6) · D-300 · D-60 · D-361 · D-294 · D-225 · D-161 · S3-1d-2, S3-1d-4 · the 2026-11-26 S3-1d-4 review · PBDIGIT-446 journey steps 1 and 3 · CLAUDE.md Rule 9.
