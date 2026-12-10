# PBDIGIT-447 G-1: Governance's published newsletter authority and participation answers — EP-01 plan proposal, Rev 2.5

- **Status:** **PROPOSED, Rev 2.5 — for a final focused independent review, then the Principal's decisions and a separate implementation GO.** The Principal's reviewer's final review (2026-12-11): architecture supported; **Q-G1-6 only after D-408 is checked** → checked (§9): **the accepted rule is first-importer listing, so the recommendation changes to (b)**; **Q-G1-3: the blueprint §5.1 question answered from the source** (§9). **Implementation, when authorised, is strict TDD first.**
- **Owner:** Session A (Governance context, PublicDigit).
- **Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)**
- **Commissioned by:** the Principal's review of C-1 Rev 2.4.1 (2026-12-10), Part B.

## 0. Revision history
| Rev | Date | Change |
|---|---|---|
| 2.5 | 2026-12-11 | The Principal's reviewer's final review: D-408/D-548/S-7 quoted, **Q-G1-6 recommendation changed to (b)** (C-2 lists on first import); blueprint rev 3 §5.1 row 1 and D-361/D-60 quoted for Q-G1-3; G-T8 conditional |
| 2.4 | 2026-12-10 | Re-check of Rev 2.3 (RC-6 … RC-8, §17): test files named; Q-G1-1 row aligned with the port; factory parameter names and validation |
| 2.3 | 2026-12-10 | Focused review of Rev 2.2 (X-1 … X-10 for G-1, §16): **the root unit through a new Governance port `OrganisationRootUnit` and an Infrastructure adapter** (D-297); `ParticipationRuleAnswer`'s exact primitive factory; G-AC1 and G-T9 RED classes; F3 rename declared, F2/F7 remainder to backlog PBDIGIT-449; infrastructure failures in Q-G1-7; R's join with K-4 stated |
| 2.1 | 2026-12-10 | Check of Rev 2 (CHK-11 … 13, §15): G-1c's implementation route stated honestly — a behaviour-preserving extraction from `FunctionalOfficeAuthorityCheck` (allowlist extended, K-5 proven unchanged) or the same evaluation under a second published name; the root unit taken from `RootUnitIdentity::rootUnitId`; the approved signature cited to the S-7 plan's Q-12 row |
| 2 | 2026-12-10 | Review of Rev 1 (G1P-1 … 15): Q-G1-1 re-posed with D-548's approved shape (no unit argument) as the default; `UnitRef`'s two-part identity; G-1c defined; Q-G1-3 re-analysed (a designate-editor part is a committee decision; a series-creation decision needs a new part type → stop; drafting is not `sendNewsletter` reuse); the D-300 stop restated; Q-G1-4 answered from the source (R, per D-433 Q-6, D-75, K-4); F6's scope statement; malformed input throws (precedent); the day contract; the allowlist corrected; the published surface completed; who lists; names; G-T5 scope; isolation cases |
| 1 | 2026-12-10 | First version (`48e67aca8`) |

## 1. Business purpose (minimum capability)
Newsletter R1 needs from Governance, callable by Communication **without any Governance Domain type** (D-408):
1. **Send authority** — is this person the newsletter editor for this series at the root unit on day d? (K-5; PBDIGIT-446 journey steps 1 and 3.)
2. **Participation** — which standing receives newsletters on day d? (K-7; journey step 3.)
3. **Drafting authority** (and the basis for establishing a local series) — S-7 Q-13 (b): a Governance answer Communication must not invent.
Nothing beyond R1: no permission engine, no Forum, no segmentation, no new authority rule.

## 2. Authority and sources (verified)
| Source | What it fixes |
|---|---|
| D-408 | no Governance **Domain** type is published language; "the first context to import the Governance answer types lists them … in its own slice" |
| **D-548 (S-7 Q-12 (a)); the signature is in the S-7 plan's Q-12 row (`docs/plans/20261210-0815-s7-newsletter-r1-plan.md`:140), which D-548 approves (CHK-13)** | a Governance story publishes primitive Application entries: **the editor check `(TenantId, string $actorRef, string $seriesRef, int $day)` for the root unit** and **the participation rule `(TenantId, int $day)`**, answering published types, plus F5/F6, before C-2 |
| S-7 Q-13 (b), §4 ports (`SeriesDesignation` → "G-1's designation query"), §7, §8 | Governance owns designation and authority; which answer authorises establishing and drafting is decided in G-1; **S-7 Q-13 option (a) — using K-5 `sendNewsletter` for create/draft/close — was withdrawn** |
| D-60, D-361, blueprint rev 3 §5.1 row 1 | who may send is decided by a committee; a designation = (person, series, unit), recorded by a **designate-editor resolution part — itself a committee decision at a sitting**; D-361: designation checks are "not action-type matching"; blueprint row 1: series creation by AuthorityCheck (D-58, D-60) |
| D-300 | no action-type matching; option B undecided |
| `PartType` | `create-office`, `appoint`, `end-term`, `designate-editor`, `designate-moderator`, `attest-register-package` — **no series-creation part type** |
| D-368 (2); the 2026-11-26 S3-1d-4 review (:82–90, :103, :179, :256–257) | **F5**: an explicit refusal verdict (unlike `AuthorityAnswer`); a refusal drops the day asked (:179). **F6**: the standing **vs belonging** asymmetry — reading carries belonging, newsletters carry standing only; the audience is belonging-in-scope ∧ in force and unrestricted; recommendation: document in the Published Language that belonging/scope is applied by the consumer, and align naming |
| `FunctionalOfficeAuthorityCheck::check(TenantId, PersonRef, FunctionalAct, Day): AuthorityAnswer` | K-5; `FunctionalAct::sendNewsletter(string $seriesRef, UnitRef $unit)` is the only act |
| `ParticipationRuleAsAt::forOrganisation(TenantId, Day)` | K-7; calls `ParticipationRuleAnswer::refused($closedThrough, $reason)` (no day) and `answered(int, int, ParticipationRule)` (a Domain type in a published factory) |
| `UnitRef::of(string $organisationId, string $unitId)` | **two UUIDs**; `EditorDesignation` stores the unit id |
| `UnitsAsAt` port, `InterimRootUnitsAsAt` | Governance already derives the organisation's root unit itself |
| `AttestedMembershipAuthorityCheck`, `FoundingRegistrarQuery` | **the primitive-entry precedent: a malformed request throws `\InvalidArgumentException` before any read**, with a value-free message |
| `Day` (D-412), `GovernanceDays` (D-415) | a day ordinal, day 0 = 0001-01-01; the organisation-local date; converted only through `GovernanceDays`; bounded 0 … 3 652 058; for K-7 the day is provenance only (F10) |
| `published-language.json` | lists `AuthorityAnswer`, `AuthorityVerdict`, `GovernanceDays`, `AttestedMembershipAuthorityCheck`, `FoundingRegistrarQuery`; **not** `ParticipationRuleAnswer`, `ParticipationRuleAsAt`, `FunctionalOfficeAuthorityCheck`, `AuthorityBasisKind` (the type of `AuthorityAnswer->basisKind`) |
| **D-433 Q-6**, D-75, D-113 | "the founding registrar's Governance `PersonRef` **is** Identity's R (its 32-hex value) for this path"; one opaque person reference per organisation (D-75) |
| `MemberOfScope::$personRef` (K-4) | R |
| D-225 | `ContextPersonRef` is for **platform-level** contexts (e.g. Geography), not organisation contexts |
| `StartTenure.person`, `EditorDesignation.person` | accept any opaque string; **no production writer exists** (only tests) |

## 3. DDD
- **Owner:** Governance — authority, designation, the participation rule. Communication only consumes answers.
- **Consumer:** Communication (PBDIGIT-446 C-2) through its `EditorAuthority`, `ParticipationRule` and `SeriesDesignation` ports.
- **No new authority rule, act or part type** in G-1 (§7).

## 4. Design (hexagonal; per the recommendations in §9)
- **G-1a — the send check:** `NewsletterSendAuthority::check(TenantId $organisation, string $actorRef, string $seriesRef, int $day): AuthorityAnswer` — **D-548's approved shape** (Q-G1-1 (b)): Governance takes the root unit through **a new Governance Application port `Ports\OrganisationRootUnit::rootUnitIdOf(TenantId): string`**, implemented in Infrastructure by `OrganisationRootUnitFromOrganisation`, which calls Organisation's published `RootUnitIdentity::rootUnitId($organisation)` (as the Infrastructure class `InterimRootUnitsAsAt` already does) and is bound in `GovernanceOrganisationalServiceProvider` — **because D-297's `GovernanceOrganisationalPurityTest` forbids the Application layer to import another context** ("units come through the `UnitsAsAt` port"; X-1); not from `UnitsAsAt`, whose `ActiveUnits` cannot pick the root once several units exist (CHK-12) — builds `UnitRef::of($organisation->value(), $rootUnitId)`, `PersonRef`, `Day` and `FunctionalAct::sendNewsletter`, and delegates to `FunctionalOfficeAuthorityCheck` **unchanged**. Named for its act, so it is never reused for drafting (G1P-13). **Malformed input** (empty actor or series, `$day` < 0 or > 3 652 058) **throws `\InvalidArgumentException` before any read, with a value-free message** (the precedent; G1P-8). **The day contract (G1P-9):** `$day` is a Governance day ordinal (D-412) of the organisation-local date, obtained through `GovernanceDays`.
- **G-1b — participation:** `NewsletterParticipationRule::forDay(TenantId $organisation, int $day): ParticipationRuleAnswer`, same input policy and day contract, delegating to `ParticipationRuleAsAt`. **F5:** `ParticipationRuleAnswer` gains an explicit verdict (a new published enum `ParticipationVerdict`: `answered` | `refused`) and **keeps the day asked in a refusal**. **Its published factories take only primitives (X-2):** `answered(int $closedThrough, int $day, string $source, string $label, string $toReceiveNewsletters, string $toPost, string $toRead)` — **parameter names match the properties** (RC-8); **each standing is validated against `StandingRequirement`'s values** (`in-force-and-not-suspended`, `belonging`), used only inside the class, and an unknown value throws (a programming error) and `refused(?int $closedThrough, int $day, string $reason)` — `ParticipationRuleAsAt` maps the Domain `ParticipationRule` to these strings itself (PHP has no package visibility, so no Domain-typed factory can stay "internal"); a consumer's test double can build either answer. **F6** (Q-G1-2 (a)): the labels stay D-161's (`in-force-and-not-suspended` / `belonging`) with a recorded mapping to M-TDD-01's `InForceUnrestricted` and Membership's C1/C2 facts, **and `ParticipationRuleAnswer`'s documentation states that for newsletters belonging/scope is applied by the consumer through K-4's scope; the rule carries standing only** (G1P-7).
- **G-1c — drafting and the series' existence (per Q-G1-3 (a)):** `NewsletterEditorDesignation::check(TenantId $organisation, string $actorRef, string $seriesRef, int $day): AuthorityAnswer` — **an actor-centred check**: Authorised when the actor holds a valid editor term for exactly this series at the root unit on d, based on a valid designate-editor part. It **returns no other person's identity** (D-151) and lists no designations. Communication establishes its local operational `Series` the first time an authorised designated editor acts for that `seriesRef`, and authorises drafting with the same check. Sending stays G-1a.
  **The honest implementation fact (CHK-11, verified in `FunctionalOfficeAuthorityCheck.php`):** K-5's `sendNewsletter` evaluation has **no condition specific to sending** — it is exactly "a valid designated-editor term for this series × unit with an established basis": the series-and-unit match *is* `FunctionalAct::isCoveredBy`, the `FunctionalOffices::officesFor(TenantId, FunctionalAct)` port needs a `FunctionalAct`, and the term-and-basis steps are the private `fromBasis`. So **G-1c's answer is identical to G-1a's today**, and there are two honest routes (Q-G1-3 (a1)/(a2)): **(a1) a behaviour-preserving extraction** — move the coverage match and `fromBasis` into a shared Governance service used by both K-5 and G-1c, with **no change to any authority rule**; `FunctionalOfficeAuthorityCheck.php` and its test join the allowlist; G-T1 proves K-5 unchanged; or **(a2) the same evaluation under a second published name** — G-1c builds `FunctionalAct::sendNewsletter` internally and delegates to K-5, stated plainly as "the designated-editor answer, which today equals the send answer"; no Governance file other than the new class changes. Either way, **no new act, part type or rule**.
- **Publication (Q-G1-6):** under **(b), recommended, G-1 lists nothing** (D-408: C-2, the first importer, lists); under (a), an explicit amendment, G-1 lists `NewsletterSendAuthority`, `NewsletterParticipationRule`, `NewsletterEditorDesignation`, `ParticipationRuleAnswer`, `ParticipationVerdict` and `AuthorityBasisKind` (so a consumer's test double can build `AuthorityAnswer::authorised(…)`, G1P-11). `AuthorityAnswer` is already listed and Domain-free and **is sufficient** — but its term answers do not echo the asked day, actor, series or unit, **so the consumer stores its own d** (G1P-11).

## 4a. The contract in full (the Principal's review, 2026-12-10)
**Published types (exact; all in `App\Contexts\Governance\Application\Organisational\`, owned by Governance):** `NewsletterSendAuthority`, `NewsletterEditorDesignation`, `NewsletterParticipationRule` (entries); `PublishedLanguage\ParticipationRuleAnswer`, `PublishedLanguage\ParticipationVerdict` (new enum: `answered` | `refused`), `PublishedLanguage\AuthorityBasisKind` (existing, now listed); `PublishedLanguage\AuthorityAnswer` and `AuthorityVerdict` (already listed, unchanged). **Versioning:** named additive changes in the docblocks ("S3-1d G-1 (PBDIGIT-447)"); nothing existing changes. **Sequence (Q-G1-6 (b), recommended):** G-1 creates and tests them; **C-2 lists the ones it imports** (D-408) **and** admits them to Communication's consumer allowlist — two distinct acts in one reviewed slice.

**Q-G1-1 — the unit cannot be chosen by the caller:** the entries take no unit; Governance uses its `OrganisationRootUnit` port (adapter → `RootUnitIdentity::rootUnitId($organisation)`; D-297) and builds `UnitRef::of($organisation->value(), $rootUnitId)` itself. A test (G-T6) proves that a designation at any other unit, including a unit of another organisation, never authorises.

**Q-G1-3 (a2) — two published names, one evaluation, stated in the contract:** `NewsletterSendAuthority` answers "may send"; `NewsletterEditorDesignation` answers "is the designated editor (and so may draft and may establish the local series)". **Both docblocks state that today both use the same evaluation** (a valid designated-editor term for this series at the root unit, with an established basis — K-5's), and that **two names do not mean two independent authority rules**; a future divergence would be a recorded Governance decision. `FunctionalOfficeAuthorityCheck` is **not changed** (no extraction); its existing `FunctionalOfficeAuthorityCheckTest` stays green, unchanged (G-T9).

**Q-G1-4 — the exact reference:**
| Aspect | Fact (verified) |
|---|---|
| Name | **R** — Identity's `OrganisationPersonRef` (`app/Contexts/Identity/Domain/OrganisationPersonRef.php`; I-TDD-02 §2) |
| Issuing owner | **Identity**, through `IssueReference::issue(TenantId $organisation, LocalEntryRef $entry): OrganisationPersonRef` (the port D-446 Q-S3-5 a accepted as meeting D-389's "published ports") |
| Scope and uniqueness | issued to **exactly one organisation** (INV-REF-1), **once per local entry** (INV-REF-2); 32 lower-case hex; carries no data and grants nothing |
| How it crosses contexts | **as a plain string** — no Identity type is on `published-language.json`; Organisation carries it as `MemberOfScope::$personRef` (K-4, D-542), Governance holds it as its opaque `PersonRef` (D-294) |
| Not to be confused with | Identity's `ContextPersonRef` — one per (Person, context) for **platform-level** contexts (D-225, Q-IG-1 (a)); not an organisation's R |
| Authority | **D-433 Q-6**: "The founding registrar's Governance `PersonRef` **is** Identity's R (its 32-hex value) for this path (cf. D-113)" |
| Proposed decision | **extend D-433 Q-6 to newsletter editor tenures and designations**: their Governance `PersonRef` is **the same R that K-4's `MemberOfScope::$personRef` returns for that person's organisation record** — uniqueness is per local entry, not per human, so K-5 and K-4 join only on that exact R (X-7). G-1 accepts any non-empty string (opacity); the R form is not enforced by G-1. G-1 receives R as `string $actorRef`, never interprets it (Governance's `PersonRef` stays opaque), and publishes no Identity type |

**Q-G1-5 — F2, F3, F7 exactly** (the S3-1d-4 independent review, :253–258; D-368 (2): "a later authorised follow-up"):
| Finding | What | Where | In G-1? |
|---|---|---|---|
| F2 | docblocks claim a disproved property (false confidence) | `PostgresParticipationRuleTest.php`:22–23; also `KnowledgeBoundaryQuery.php`:12–13 and guide 17 :22 | **the test-file part, yes** (G-1 already edits that file); the rest later |
| F3 | a monotonic assertion presented as GQ-3 proof cannot tell right from wrong | `PostgresParticipationRuleTest.php`:98–102 | **yes** — relabelled in its message and docblock as an S3-1d-1 property; **the test name `test_gq3_authority_check_and_k7_read_one_per_organisation_boundary` is kept** so the by-name suite comparison stays valid (X-5) |
| F7 | stale status; `history-not-kept` cannot occur | guide 20 :3, :28; `ParticipationRuleAnswer.php`:15 | **the `ParticipationRuleAnswer.php` part, yes** (G-1 rewrites that docblock for F5/F6); guide 20 later |
None of them changes behaviour, and deferring the rest leaves no ambiguity in G-1's contract: they are wording in files outside it. **The deferred remainder (`KnowledgeBoundaryQuery.php`:12–13, guide 17 :22, guide 20 :3/:28) is backlog item PBDIGIT-449** (X-5).

**Q-G1-7 — malformed input versus a negative answer:**
| Case | Result |
|---|---|
| **Malformed contract input** — empty **or whitespace-only** `$actorRef` or `$seriesRef` (as `PersonRef` and `FunctionalAct` trim), `$day` < 0, or `$day` > 3 652 058 (**`GovernanceDays::LAST_DAY` — this upper bound extends the precedent, which checks only < 0**) | `\InvalidArgumentException` **before any read**, value-free message (precedent: `AttestedMembershipAuthorityCheck`, `FoundingRegistrarQuery`) — a programming error of the caller |
| **Well-formed request, the person is not the editor** (another series, another person, a term not in effect, an ended term) | `AuthorityAnswer` **NotAuthorised**, with its reason — **never an exception** |
| **Well-formed request, validity cannot be established** (boundary not closed, unknown basis) | `AuthorityAnswer` **Unknown** — fails closed for the consumer, **never an exception** |
| **Infrastructure failure** — the store is unavailable, or `NotTheRoutedOrganisation` from `GovernanceKnowledge::closeThenRead` | **propagates as an exception** (as K-5 and K-7 do today), **never** NotAuthorised or Unknown; the consumer refuses the send with an explicit reason (X-6) |
| **Well-formed participation request, boundary not closed** | `ParticipationRuleAnswer` refused, with verdict `refused`, the reason and the day asked (F5) |

| # | Added test |
|---|---|
| G-T2b | a well-formed request for a non-editor answers NotAuthorised and throws nothing; an unknown basis answers Unknown and throws nothing |
| G-T9 | (i) `FunctionalOfficeAuthorityCheckTest` passes unchanged — **regression evidence, no RED claimed**; (ii) `NewsletterSendAuthority` and `NewsletterEditorDesignation` answer identically for the same input — its RED is the behavioural failure against a stub `NewsletterEditorDesignation` that answers NotAuthorised, never "class not found" (X-3) |
| G-T10 | `OrganisationRootUnit`'s adapter answers `RootUnitIdentity::rootUnitId` for the organisation asked; the Application entries reach the root only through the port; `GovernanceOrganisationalPurityTest` stays green (X-1) |

## 5. Risk tier
`npm run engineering-path:classify` on the final names — `app/Contexts/Governance/Application/Organisational/NewsletterSendAuthority.php`, `…/NewsletterParticipationRule.php`, `…/NewsletterEditorDesignation.php`, `…/ParticipationRuleAsAt.php`, `…/PublishedLanguage/ParticipationRuleAnswer.php`, `…/PublishedLanguage/ParticipationVerdict.php`, `tests/Architecture/baselines/published-language.json` — to be re-run at the GO; the Rev 1 names and the reviewer's re-run on the §4 names printed **R2** (G1P-13).

## 6. Strict TDD
**Execution rule:** no production code before its behavioural test has been run and its failing result recorded; one behaviour at a time; minimum GREEN; refactor while green; **no test weakened; any inverted assertion declared before the code changes**; planted faults; independent review; stop.

| # | Behaviour (test first) |
|---|---|
| G-T1 | `NewsletterSendAuthority` answers exactly what `FunctionalOfficeAuthorityCheck` answers for the same (person, series, root unit, day) — Authorised, NotAuthorised, Unknown (existing fixtures) |
| G-T2 | malformed input (empty actor, empty series, `$day` < 0, `$day` > 3 652 058) throws `\InvalidArgumentException` **before any read**, with no input value in the message (G1P-8, G1P-9) |
| G-T3 | `NewsletterParticipationRule` answers `ParticipationRuleAsAt`'s answer; a refusal states its verdict **and keeps the day asked** (F5) |
| G-T4 | labels are D-161's; the documented mapping exists; **the answer states that belonging/scope is the consumer's** (F6, G1P-7) |
| G-T5 | **no listed Governance type exposes a Domain type** in its public methods, static factories or public properties (constructor injection of Application ports excluded); planted fault: a `Day` parameter (G1P-14) |
| G-T6 | **tenant isolation** (Rule 9): a designation in A never authorises in B; **the root unit is A's own** — a unit id of B is never used for A (G1P-2); K-7's answer and refusal per tenant (G1P-15) |
| G-T7 | `NewsletterEditorDesignation`: Authorised for the designated editor of exactly this series and root unit on d; NotAuthorised for another series, another person, a term not yet in effect, an ended term; Unknown when the basis cannot be established; **no other person's identity** in any answer |
| G-T8 | **only if Q-G1-6 (a):** the published list contains the §4 types (a reviewed data change, no RED). Under (b) G-T8 moves to C-2; **G-T5 checks the new entries' public signatures directly**, independent of the list |
Planted faults: resolve another unit than the root (G-T1/G-T6 fail); drop the day from a refusal (G-T3 fails); leak `Day` (G-T5 fails); let `NewsletterEditorDesignation` answer for a different series (G-T7 fails).

## 7. Stop conditions
- **A behaviour-preserving extraction (Q-G1-3 (a1)) is not a rule change** and is allowed if G-T1 proves K-5's answers unchanged; **any new `FunctionalAct`, part type, or change to Governance's authority rules** (D-58/D-60 act scope, D-145, D-300, D-357, D-358, D-361) — D-300 option B is one reason among others (G1P-5); **a series-creation decision would need a new part type → stop** (G1P-4);
- G-1c cannot be built from the existing term-and-basis steps without such a change;
- any Communication or Organisation file; the file allowlist growing; a RED failing for another reason.

## 8. File allowlist
Governance Application: `NewsletterSendAuthority.php`, `NewsletterParticipationRule.php`, `NewsletterEditorDesignation.php`, **`Ports/OrganisationRootUnit.php`** (new); Governance Infrastructure: **`Organisational/OrganisationRootUnitFromOrganisation.php`** (new) and **`Organisational/GovernanceOrganisationalServiceProvider.php`** (one binding) (X-1); **if Q-G1-3 (a1): `FunctionalOfficeAuthorityCheck.php` (extraction only), one new shared service class, and `tests/Unit/Contexts/Governance/Application/Organisational/FunctionalOfficeAuthorityCheckTest.php` (unchanged assertions; must stay green)** (CHK-11); `PublishedLanguage/ParticipationRuleAnswer.php` (F5/F6; **plus, only if Q-G1-5 (c), F7's wording**), `PublishedLanguage/ParticipationVerdict.php` (new); **`ParticipationRuleAsAt.php`** (it calls the refusal without a day and the Domain-typed factory — G1P-10); tests: the three new unit tests (`NewsletterSendAuthorityTest`, `NewsletterEditorDesignationTest` — **carries G-T9 (ii), whose RED runs against a stub answering NotAuthorised** — and `NewsletterParticipationRuleTest`), **`tests/Unit/Contexts/Governance/Infrastructure/Organisational/OrganisationRootUnitFromOrganisationTest.php` (G-T10)** (RC-6); **`tests/Unit/…/ParticipationRuleAsAtTest.php`** and **`tests/Feature/…/PostgresParticipationRuleTest.php`** (extended; inverted assertions declared — G1P-10; **plus, only if Q-G1-5 (c), the F2/F3 wording**); one architecture test for G-T5; `tests/Architecture/baselines/published-language.json` **only if Q-G1-6 (a)**; the Governance guide (one file, next number) and index; evidence `docs/publicdigit/governance/evidence/<date>-pbdigit447-g1/`; records (register, PBDIGIT-447, session log, CONTEXT). **Nothing else.**

## 9. Decisions for the Principal
| # | Question | Options | Recommendation |
|---|---|---|---|
| **Q-G1-1** | The unit in the send check | **(b) D-548's approved shape** — no unit argument; Governance resolves the root unit itself, **through its `OrganisationRootUnit` port (Q-G1-8)** (RC-7); **(a)** a unit argument — **an amendment of D-548**, and it must be the unit UUID only, built into `UnitRef::of($organisation, $unitId)` (G1P-2) | **(b)** — approved, feasible, and keeps R1's root-only scope where D-548 put it (G1P-1). Rev 1's recommendation of (a) is withdrawn: it departed from D-548 without saying so |
| **Q-G1-2** | F6 | (a) keep D-161's labels, record the mapping, **and state that belonging/scope is the consumer's (via K-4)**; (b) rename to M-TDD-01's vocabulary | **(a)** |
| **Q-G1-3** *(Principal: (a2) provisionally supported)* | What authorises **drafting**, and what establishes a **series**? (S-7 Q-13 (b)) | **(a)** the **designation**: a designate-editor part is itself a committee decision at a sitting naming series and unit (D-60, D-361) — **the source (verified 2026-12-11):** blueprint rev 3 §5.1 row 1: "a series exists, **created by a committee decision at a sitting, naming scope unit and any non-member capacities**"; contract "series creation: AuthorityCheck (D-58, D-60)"; refusal "no decision → no series" — **the blueprint's status is PROPOSED, revision 3**; D-60: "Who may send newsletters is decided by the committee in a meeting (a decision at a sitting)"; D-361: a designate-editor resolution part "states, as defined fields, the person designated, the newsletter series and the unit", checked when recorded. **So a designation is a committee decision at a sitting naming the series and its unit; R1 has no non-member capacities (root members only) — on that reading it satisfies row 1 for R1.** This is an interpretation for the Principal to confirm, not a recorded decision; drafting and the local series are authorised by `NewsletterEditorDesignation` (G-1c), **whose answer today equals K-5's** (no send-specific condition exists) — implemented as **(a1) a behaviour-preserving extraction** shared by K-5 and G-1c, or **(a2) the same evaluation under a second published name** (§4, CHK-11); **(c)** a separate recorded **series-creation decision** — a new part type, outside G-1 (stop; its own story); (b) a new `FunctionalAct` per operation — outside G-1 (stop) | **(a) with (a2)** — the smallest honest route: one new class, no change to K-5, and the plan says plainly that the designated-editor answer equals the send answer today; (a1) is the cleaner long-term shape but touches K-5 (proven unchanged by its tests). If the Principal reads blueprint row 1 as requiring a distinct series-creation decision, choose (c) and G-1 stops for a Governance recording-model story |
| **Q-G1-4** | Which person reference is the actor? | **R** (Identity's 32-hex reference), as D-433 Q-6 fixes for the founding registrar "for this path"; D-75 (one opaque reference per organisation); K-4 returns R; D-225's `ContextPersonRef` is for platform-level contexts, not candidates here; no production writer of tenures or designations exists, and in R1 C-2 has no sign-in path (S-7 Q-10, Q-14) — the in-process caller supplies R | **The Principal extends D-433 Q-6 from the founding registrar's path to editor tenures and designations: their `PersonRef` is R** — a ruling, not a new Identity contract; future writers of tenures and designations must store R (G1P-6) |
| **Q-G1-5** | The review's F2, F3, F7 (exact meanings in §4a) | (a) all in G-1; (b) all later (D-368); (c) **the parts in files G-1 already edits** (`PostgresParticipationRuleTest.php` F2/F3, `ParticipationRuleAnswer.php` F7) in G-1, the rest later | **(c)** — Rev 2.1 recommended (b); revised because G-1 edits those files anyway and would otherwise leave known-false text in them |
| **Q-G1-6** | Who lists the Governance types? | (a) G-1 lists them (the provider) — **an amendment of D-408**; (b) C-2, the first importing slice, lists them, **as D-408 decides**. **Source evidence (verified 2026-12-11):** **D-408** — "The first context to **import** the Governance answer types (S-4 or S-5) **lists them in `published-language.json` in its own slice**. The A-3 ratchet enforces that at the first import. No Governance Domain type is ever listed."; **D-548** — "Q-6 only Application published types listed, never Domain types"; "Q-12 (a) a separate Governance story G-1 … before C-2, **D-408 kept**"; **S-7 Q-6** — the listing rule, with K-4, calendar, contact and "Q-12's new Governance entries" named and "the exact list fixed in each slice"; **S-7 §8 C-2 row** — "the listing (Q-6)" is C-2's. **So the accepted rule is: the first importing slice lists.** | **(b) — keep D-408** (Rev 2.4's (a) withdrawn: it would have changed an accepted decision under the label of a "reading"). G-1 then changes no published list; G-T5 checks the new entries' public signatures directly (no Domain type), and C-2 lists them on first import. **(a) remains available as an explicit amendment of D-408** |
| **Q-G1-8** | How Governance reaches the root unit without breaking D-297 (X-1) | (a) a Governance port `OrganisationRootUnit` + Infrastructure adapter calling `RootUnitIdentity`, bound in the provider (the `UnitsAsAt` pattern); (b) amend D-297's purity test to admit `RootUnitIdentity` in the Application layer | **(a)** — keeps D-297 intact; three small files; (b) weakens an accepted architecture rule |
| **Q-G1-7** | Malformed input | (a) throw `\InvalidArgumentException` before any read, value-free (the precedent); (b) a refusal in `AuthorityAnswer`'s vocabulary — a new reason to name | **(a)** (G1P-8) |

## 10. Acceptance criteria
G-AC1: G-T1 … G-T8, G-T2b, G-T9 (ii) and G-T10 pass, each with a recorded RED; G-T8 is a reviewed data change and G-T9 (i) regression evidence — no RED claimed for either (X-3). G-AC2: planted faults caught. G-AC3: no listed Governance type exposes a Domain type (D-408). G-AC4: D-368's F5 and F6 recorded as closed — F6 including the belonging/scope statement. G-AC5: Governance unit and PostgreSQL suites have no new failure (by test name); the ratchet does not rise.

## 11. Not in scope
Communication's ports and adapters (C-2); Forum moderation; segmentation; any new authority rule, act or part type; writers of tenures and designations; S3-1d-3, T-1, S3-2; production.

## 12. Next actions
1. A short re-check of Rev 2.3. 2. The Principal's decisions Q-G1-1 … Q-G1-8. 3. A separate implementation GO (strict TDD first).

## 13. Traceability
D-408 · D-548 (Q-12 (a), Q-13 (b)) · D-368 (F5, F6) · D-300 · D-60 · D-361 · D-151 · D-294 · D-75 · D-113 · D-433 Q-6 · D-225 · D-161 · D-412 · D-415 · blueprint rev 3 §5.1 · the 2026-11-26 S3-1d-4 review · PBDIGIT-446 journey steps 1 and 3 · CLAUDE.md Rule 9.

## 14. Traceability of the review of Rev 1 (G1P-1 … G1P-15)
| Id | Rev 2 |
|---|---|
| G1P-1 (major) | Q-G1-1: D-548's shape (b) is the default; (a) named as an amendment; Rev 1's recommendation withdrawn |
| G1P-2 (major) | the unit is Governance's own root (`UnitsAsAt`), built as `UnitRef::of(organisation, unitId)`; G-T6 case |
| G1P-3 (major) | G-1c defined: `NewsletterEditorDesignation`, actor-centred, no listing, no other person; G-T7 |
| G1P-4 (major) | Q-G1-3 re-analysed: a designate-editor part is a committee decision; (c) needs a new part type → stop; (a) is not `sendNewsletter` reuse |
| G1P-5 | stop condition: any new act, part type or authority-rule change; D-300 B one reason |
| G1P-6 (major) | Q-G1-4 answered: R, extending D-433 Q-6 by ruling |
| G1P-7 (major) | F6 includes the belonging/scope statement; G-T4; G-AC4 |
| G1P-8 (major) | malformed input throws before any read (precedent); Q-G1-7 |
| G1P-9 | the day contract; out of range = < 0 or > 3 652 058 |
| G1P-10 (major) | `ParticipationRuleAsAt.php` and its two tests on the allowlist; inverted assertions declared |
| G1P-11 | `ParticipationVerdict` and `AuthorityBasisKind` listed; `AuthorityAnswer` sufficient; the consumer stores its own d |
| G1P-12 | Q-G1-6: who lists, as the Principal's reading of D-408 |
| G1P-13 | names `NewsletterSendAuthority`, `NewsletterEditorDesignation`; reclassify at the GO |
| G1P-14 | G-T5 scope defined, with a planted fault |
| G1P-15 | isolation: the unit; K-7 per tenant |

## 15. Traceability of the check of Rev 2 (CHK-11 … CHK-13)
| Id | Rev 2.1 |
|---|---|
| CHK-11 (major) | §4 G-1c: the honest fact that its answer equals K-5's today; routes (a1) extraction / (a2) second published name; Q-G1-3 recommends (a)+(a2); §7 allows a behaviour-preserving extraction; §8 conditional allowlist |
| CHK-12 | the root unit from `RootUnitIdentity::rootUnitId`, not `UnitsAsAt` |
| CHK-13 | the signature cited to the S-7 plan's Q-12 row |

## 16. Traceability of the focused review of Rev 2.2 (X-1 … X-10, G-1 part)
| Id | Rev 2.3 |
|---|---|
| X-1 (major) | root unit through a Governance port and Infrastructure adapter (D-297's purity test); §8 extended; G-T10; Q-G1-8 |
| X-2 | `ParticipationRuleAnswer`'s primitive factories stated exactly |
| X-3 | G-AC1 lists G-T2b, G-T9, G-T10; G-T9 (i) regression, no RED; G-T9 (ii) behavioural RED |
| X-5 | F3's test name kept; §8 F2/F3/F7 conditional on (c); remainder PBDIGIT-449 |
| X-6 | infrastructure failures propagate, never a negative answer; whitespace; the upper bound named as an extension |
| X-7 | R joins K-4 only as the same R; G-1 does not enforce its form |
| X-10 | §12 duplicates removed |

Risk tier re-run for the new files (Rev 2.3): `Ports/OrganisationRootUnit.php` and `NewsletterSendAuthority.php` **R2**; the adapter and the provider R1 — **the plan stays R2**.

## 17. Traceability of the re-check of Rev 2.3 (RC-6 … RC-8)
| Id | Rev 2.4 |
|---|---|
| RC-6 | §8 names the four test files; G-T9 (ii)'s home and stub RED |
| RC-7 | Q-G1-1 row: through the port |
| RC-8 | factory parameter names = properties; values validated against `StandingRequirement` |
