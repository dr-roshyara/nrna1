# PBDIGIT-450: Governance — the committee decision establishing a newsletter series, and its internal status evaluation — EP-01 plan, Rev 1.1

- **Status:** **PROPOSED, Rev 1.1 — plan only, NOT AUTHORISED for implementation.** Prepared under the Principal's instruction "D-551 and Newsletter R1 next gates", Part C (2026-12-11).
  - The independent review of Rev 1 returned **REVISE** (PR450-1 … PR450-11); all 11 findings are applied (§14).
  - **Next:** the Principal accepts the plan and rules Q-450-1 … Q-450-6; then a **separate implementation GO**. Strict TDD first.
- **Owner:** Session A (Governance context, PublicDigit).
- **Risk tier:** **R2** (EP-01 plan required) — `npm run engineering-path:classify` on the §8 production paths, 2026-12-11. Domain and Application paths are R2; `PostgresGovernanceStore.php` and `RoutedGovernanceStore.php` are R1. Reclassify if Q-450-3 (c) adds paths (all are R1/R2).
- **Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)**
- **Decision basis:** **D-551** (Q-G1-3 (c); PBDIGIT-450 is a prerequisite of G-1a and G-1c), D-158, D-351 (3)/(5), D-58, D-60, D-361, D-357, D-366, D-397, D-297, D-408.

| Rev | Date | Change |
|---|---|---|
| 1.1 | 2026-12-11 | Independent review of Rev 1: REVISE (PR450-1 … 11, §14) → series read and narrowing made fail-closed (`seriesOf`, `btrim`/non-string superset); non-scalar content fails closed (`is_scalar` guards); canonical lower-case UUID units, malformed checked before reads; **Ended only if the unit was active on the effective day and is not on d**, otherwise NotEstablished `scope-unit-not-active`; ActiveUnits organisation and day checked; D-351 (3) root-only made explicit (**Q-450-3 re-posed, recommended (c)**); Q-450-6 `create-office` added; verdict precedence, witness order and reasons exact; D-397 citation corrected; the read-after-close argument stated; the skeleton step declared before the behavioural REDs; planted faults completed; guide number 27 reserved |
| 1 | 2026-12-11 | First plan, from the backlog stub `docs/publicdigit/backlog/PBDIGIT-450-governance-newsletter-series-establishment-decision.md` and D-551 |

## 1. Business purpose (the minimum capability)
The accepted Newsletter design D-158 (`docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md`) separates two committee acts:
- **:28:** "a committee decides to publish a series … **and** designates its editor at a sitting".
- **:55:** the Series "exists only by a recorded committee decision (D-58); ends when its scope unit ends … or by decision".
- **:64:** "Other capacities only if the series decision includes them".

D-551 keeps this distinction:

| # | Business fact | Recorded by | Status |
|---|---|---|---|
| (1) | A committee decision **establishes** the series | **this story:** a new resolution part type | new |
| (2) | A committee decision **designates** its editor | `designate-editor` (D-361): person, series, unit | **refers to** a series; does **not** establish one |
| (3) | Governance **evaluates** whether the designated editor may draft or send | G-1a/G-1c, composing (2) with this story's status evaluation | later, separate GOs |

**This story delivers (1) and the internal evaluation G-1 needs: is series S established, and not ended, at unit U on day d?** It gives Communication nothing directly.

**Newsletter Release 1 is root-only:** D-351 (3) puts "series and issues at the **root unit** scope (D-114)" in R1, and D-351 (5) puts "lower-unit scopes and the named capacities" in Release 2. This story keeps that boundary (Q-450-3).

**Not in this story:**
- a series-ending decision (D-551 Q-G1-9 (a));
- capacities (D-351 (5));
- non-root scopes;
- a published contract;
- Communication;
- any change to K-5, `designate-editor` or D-361's rules;
- scheduling, segmentation, generic series management, UI, HTTP or production writers.

## 2. Sources (verified 2026-12-11 at `68aa6ecc9`)
| Source | What it fixes for this plan |
|---|---|
| D-158 :28, :55, :64 | two acts; existence only by a recorded committee decision; end by scope-unit end or decision; capacities only if decided |
| D-351 (3), (5) | R1 = root-unit scope; lower units and capacities = Release 2 |
| D-551 | Q-G1-3 (c); send and draft require an established, not-ended series; composition inside Governance; internal and unpublished; two gates for this story |
| D-361; `EditorDesignation.php` | the designation's defined fields, checked at recording only (`Resolution::record`), never re-run at reconstitution. *Its `(string)` cast at `EditorDesignation.php:50` would throw on JSON arrays; this story does not copy that (PR450-2)* |
| S-2a-1 (D-400; `8d51e362d`) | the precedent: a new `PartType`, a Domain reader, a `Violation`, one recording check, the `PartInput` docblock, **no migration** (parts are jsonb; `GovernanceRecordDecoder.php:193` uses `PartType::from`; no exhaustive `match` over `PartType` exists) |
| GB-4 (D-443; `PackageAttestationReader.php`) | an **internal** reader that evaluates **within an already-closed boundary** and never closes it (D-366); the repository narrows to a superset, and the reader decides part by part through a field reader (`packageOf`, :65-70); fail closed; deterministic order (`strcmp`, :52) |
| `FunctionalOfficeAuthorityCheck::fromBasis` | a basis counts when the part exists, has the right type, is in effect (`effectiveOn` ≤ d), its fields match, and `CompetenceEvaluation::isAuthorising()` holds |
| `UnitsAsAt` (D-297) | "which units are active on day d" (Organisation's answer). The interim adapter answers the root only. `Organ::requireAttachable` (`Organ.php:261-264`) checks the answer's organisation and day (`ActiveUnitsMismatch`) |
| `UnitRef::of` | lower-cases the unit id and requires a UUID |
| D-357 | an answer is "as known at its moment" (the knowledge boundary) |
| D-297 / D-408 | the Application layer imports only Governance, the Domain and `TenantId`; nothing is published |

## 3. Strategic DDD (five questions)
- **Owner:** Governance.
- **Other contexts affected:** Organisation, read only through the existing `UnitsAsAt` port (and, under Q-450-3 (c), the `OrganisationRootUnit` port → Organisation's published `RootUnitIdentity`). Communication is not affected.
- **Published language:** none.
- **Ownership change:** none.
- **Context map:** unchanged.

## 4. Design (hexagonal)
### 4.1 Domain (`app/Contexts/Governance/Domain/Organisational/`)
- **`PartType::EstablishNewsletterSeries = 'establish-newsletter-series'`.**
- **`SeriesEstablishment`** (new, `final readonly`):
  - Defined fields: `series` and `unit`.
  - **`seriesOf(array $content): ?string`** is the single series reader, used both by `fromPart` and by the Application evaluation (PR450-1). It returns the value only if it `is_scalar`, cast to a string and **trimmed**; it returns null for a missing, non-scalar or empty-after-trim value.
  - **`fromPart(Part): ?self`** returns null when:
    - the part has another type;
    - `seriesOf` is null;
    - `unit` is not a scalar, or is not a **canonical lower-case UUID** after trim (`/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/`, the form `UnitRef::of` produces; PR450-3);
    - or the content has a `capacities` key that is **present and not empty** — i.e. not absent, `null`, `''` or `[]`; any other scalar, array or object counts (PR450-2; Q-450-2).
  - Every read is `is_scalar`/`is_array` guarded, **never a bare `(string)` cast**, so JSON arrays and objects yield null and never throw.
  - **`establishes(string $series, string $unitId): bool`:** the trimmed series equals the asked series **byte-wise**, and the unit equals exactly (both canonical).
- **`Violation::SeriesEstablishmentIncomplete`.**
- **`Resolution::record`:** a part of type `EstablishNewsletterSeries` with `fromPart` null → `GovernanceRuleViolation(SeriesEstablishmentIncomplete)`. It is checked at recording only.
- **No recording-time link to designations (Q-450-1 (a), recommended):** D-361 is unchanged; the composition happens at answer time (G-1). An establishment and a designation may be two parts of the same resolution.
- **No uniqueness at recording (Q-450-4):** several establishment parts may exist; see the witness rule in §4.2.

### 4.2 Application (`app/Contexts/Governance/Application/Organisational/`) — internal, unpublished
**`NewsletterSeriesStatus`** (new, `final readonly`; not under `PublishedLanguage\`; never listed or admitted) exposes:
`evaluateWithin(KnowledgeBoundary $closed, TenantId $organisation, string $seriesRef, string $unitId, Day $day): SeriesStatusAnswer`.

**Order of checks:**
1. **Malformed input, before any read** (D-551 Q-G1-7 (a)) → `\InvalidArgumentException`, value-free: `seriesRef` empty after trim, or `unitId` not a canonical lower-case UUID.
2. **Boundary not closed** → `\LogicException`. The evaluation never closes the boundary; the caller closes once (D-366; G-1 Rev 2.7 §4).
3. **Candidates:** `findResolutionsEstablishingSeries($organisation, $seriesRef)` (a superset, §4.3). Then, part by part, keep the parts of type `EstablishNewsletterSeries` whose **`seriesOf(content)` is null** (unreadable) **or equals `trim($seriesRef)`**. *These are the "matching parts".*
4. **Verdict, in this exact precedence:**

| Step | Condition | Verdict | Reason |
|---|---|---|---|
| a | any matching part with `fromPart` null | **Unknown** | `establishment-unreadable` |
| b | no matching part names this unit | **NotEstablished** | `no-establishing-decision` |
| c | parts name the unit, but none is in effect on d (`effectiveOn` > d) | **NotEstablished** | `decision-not-yet-in-effect` |
| d | parts are in effect, but none `isAuthorising()` | **NotEstablished** | `competence-not-established` |
| e | otherwise, the **witness** is the counting part with the smallest (`effectiveOn` ordinal, then `resolutionRef` by `strcmp`, then `partRef` by `strcmp`) | see f–h | — |
| f | the witness's unit is **not** in `UnitsAsAt::asAt($organisation, $witness->effectiveOn)` | **NotEstablished** | `scope-unit-not-active` (a typo or a future unit is never "Ended"; PR450-4) |
| g | it was active on `effectiveOn` and is **not** in `UnitsAsAt::asAt($organisation, $day)` | **Ended** | `scope-unit-ended` (D-158 :55) |
| h | otherwise | **Established** | null |

- **Unknown dominates Established, deliberately.** The GB-4 fail-closed rule: unreadable evidence of this series is never ignored. This differs from K-5, which returns Authorised at the first valid term (`FunctionalOfficeAuthorityCheck.php:74`) (PR450-6).
- **`UnitsAsAt` answers are checked:** organisation and day must equal the request, otherwise `GovernanceRuleViolation(ActiveUnitsMismatch)`, the `Organ.php:263` precedent. `NotTheRoutedOrganisation` and infrastructure exceptions **propagate**: an infrastructure failure is never a refusal.
- **The witness is not a selection between competing facts (PR450-7).** D-397 forbids automatically selecting among attestations, where a consumer must never choose silently. Here the question is **existential** — does *any* competent, in-effect decision establish S at U? Every such part gives the same answer; the witness is only the part *cited*, by a total, deterministic order. Whether that suffices is the Principal's point under Q-450-4.
- **Reading after the close is sound (PR450-8).** Unlike GB-4, a later-visible part could move this answer towards *Established*. The answer is "as known at its moment" (D-357). Parts are immutable once recorded, R1 has no withdrawal or ending decision, and the boundary's `closedThrough` is returned with the answer. A part recorded after the close but read anyway can only cite a decision that was already true of the organisation's record, never revoke one — **the same assumption K-5 already makes for designations**.

**`SeriesStatusAnswer`** (new, internal):
- `verdict`, a **`SeriesStatusVerdict`** backed enum: `established` | `not-established` | `ended` | `unknown`;
- `reason` (as in the table);
- `closedThrough`;
- for Established and Ended: `resolutionRef`, `partRef`, and **`effectiveOn`** — the witness's effective-day ordinal (renamed from `establishedOn`).

There is no personal data.

**The port:** `Ports\ResolutionRepository::findResolutionsEstablishingSeries(TenantId $organisation, string $seriesRef): list<Resolution>`. It returns **a superset that cannot hide a matching part**, §4.3.

**`PartInput`:** docblock only. `RecordResolutionHandler.php:64` maps any value through `PartType::tryFrom`.

### 4.3 Infrastructure (`app/Contexts/Governance/Infrastructure/Organisational/`)
- **`PostgresGovernanceStore::findResolutionsEstablishingSeries`:** resolutions of `organisation_id` with an `establish-newsletter-series` part where:
  - `btrim(part->'content'->>'series') = btrim(?)`;
  - **or** `jsonb_typeof(part->'content'->'series')` is not `'string'`;
  - **or** `series` is absent.

  So a padded, mistyped or missing series is always returned, and the reader decides (PR450-1). The order is deterministic; there is no migration, table or index.
- **`RoutedGovernanceStore`:** routed delegation.
- **Q-450-3 (c) only:** `OrganisationRootUnitFromOrganisation` (adapter → `RootUnitIdentity::rootUnitId`) and its binding in `GovernanceOrganisationalServiceProvider` — the design G-1 Rev 2.7 §4 already specified, moved forward and reused by G-1a.

### 4.4 Who records in R1
The existing `RecordResolution` use case. **Under Q-450-3 (c), `RecordResolutionHandler` refuses an establishment whose unit is not the organisation's root unit** (Application check through the `OrganisationRootUnit` port, before the Domain record; a new `Violation::SeriesScopeNotRoot`). It works like `EstablishOrganHandler`'s `UnitsAsAt` read and adds no Domain read.

## 5. Tests — strict TDD first
**Step 0, declared skeleton (PR450-9) — no behaviour, no RED claimed, committed to the worktree before the first RED:**
- the `PartType` case;
- an empty `SeriesEstablishment` with `fromPart` returning null;
- `NewsletterSeriesStatus` throwing `\LogicException('not implemented')`;
- `SeriesStatusAnswer` and `SeriesStatusVerdict`;
- the new interface method, with the **five** implementations (Postgres, Routed, InMemory, the anonymous doubles at `AttestationReadSideTestCase.php:97` and `PostgresPackageAttestationsTest.php:278`) returning `[]`.

The skeleton exists so that every RED below fails **on an assertion about behaviour**, never on a missing class or a fatal error. The full existing suites must stay green after Step 0; that is recorded.

**Then each row:** a recorded RED (command; HEAD plus "uncommitted changes"; exit status; the failing assertion with its intended reason) → the minimum GREEN → refactoring only while green. A RED failing for another reason stops the slice.

| # | Test (file) | Behaviour proven |
|---|---|---|
| T-1 | `SeriesEstablishmentTest` (Unit Domain, new) | **Accepted and refused fields:** both fields → value; `series`/`unit` missing, empty, whitespace, **JSON array or object** → null (no exception); `unit` upper-case or non-UUID → null; `capacities` absent, `null`, `''` or `[]` → value; `capacities` `['x']`, `{}`-with-keys or `'board'` → null. **Matching:** `seriesOf` trims; `establishes` compares the series byte-wise and the unit exactly |
| T-2 | `ResolutionTest` (extended) | refuses an incomplete establishment (`SeriesEstablishmentIncomplete`); accepts a complete one; accepts an establishment **and** a designate-editor part for the same series in one resolution; reconstitution of a stored incomplete part does not throw |
| T-3 | `RecordResolutionTest` (extended) | `'establish-newsletter-series'` recorded end to end through `PartInput`; incomplete forms refused. **Under Q-450-3 (c):** a non-root unit is refused (`SeriesScopeNotRoot`) and the root accepted |
| T-4 | `NewsletterSeriesStatusTest` (Unit Application, new; in-memory store; a `UnitsAsAt` double honouring `UnitsAsAtContractTestCase`) | **one case per row a–h**; *a designate-editor part alone → NotEstablished*; **Ended** (active on `effectiveOn`, inactive on d) **through the real evaluation and the real port interface**; **a never-active unit → NotEstablished `scope-unit-not-active`, not Ended**; **padded stored series `" S "` → Established**; **witness order** (two counting parts → the earlier `effectiveOn`; equal days → `strcmp` order); **Unknown beats Established** (one unreadable plus one valid part); `ActiveUnitsMismatch` for a double answering another organisation or day; boundary not closed → `LogicException`; malformed series or non-canonical unit → `InvalidArgumentException` with **zero** repository or units calls (call-counting doubles); an infrastructure exception from `UnitsAsAt` propagates |
| T-5 | Tenant isolation (`NewsletterSeriesStatusTest`, its own named test) | an establishment in A never establishes in B, even with the same series and A's unit id; B's `UnitsAsAt` is consulted for B (Rule 9, two `TenantId`s) |
| T-6 | `PostgresSeriesEstablishmentTest` (Feature, new; `GovernancePostgresTestCase`; the isolated harness only) | through the real store: found; another series and another organisation not found (**its own named test for the `organisation_id` filter**); padded `" S "` found; number-, array- and object-typed `series` and an absent `series` are all returned (the superset), and the evaluation answers Unknown; content round-trips |
| T-7 | `NewsletterSeriesStatusUnpublishedTest` (Architecture, new) | `NewsletterSeriesStatus`, `SeriesStatusAnswer` and `SeriesStatusVerdict` are not in `published-language.json` and not under `PublishedLanguage\`. **A guard over a ratchet; its RED is the planted fault** (listing `SeriesStatusAnswer`). Import purity is left to `GovernanceOrganisationalPurityTest` (R-1), not duplicated |
| R-1 | Regression | `FunctionalOfficeAuthorityCheckTest`, `GovernanceOrganisationalPurityTest`, the Governance Organisational unit suite, the Governance PostgreSQL suite and the Architecture suite: no new failure **by test name** against a baseline taken before Step 0 |

**Planted faults (each caught by exactly one named test, recorded):**

| Planted fault | Caught by |
|---|---|
| drop the effective-day check | T-4 `decision-not-yet-in-effect` |
| drop `isAuthorising` | T-4 `competence-not-established` |
| ignore `UnitsAsAt(d)` | T-4 Ended |
| treat a never-active unit as Ended | T-4 `scope-unit-not-active` |
| skip unreadable parts | T-4 Unknown-beats-Established |
| reverse the witness order | T-4 witness order |
| compare the series without trim | T-4 padded series |
| compare the unit case-insensitively | T-1 upper-case unit |
| ignore `capacities` | T-1 capacities |
| drop the `organisation_id` filter | T-6 organisation test |
| drop the non-string clause | T-6 superset test |
| move `SeriesStatusAnswer` into `PublishedLanguage\` | T-7 |

**The stated limit:** Ended cannot occur in live R1, because the root never leaves `UnitsAsAt`. It is proven through the port double on the real evaluation path, and G-1's G-T11 reuses that seam.

## 6. Acceptance criteria
- **AC-1:** Step 0 is recorded with green suites. T-1 … T-6 each have a recorded RED for the intended reason and pass. T-7 passes with its planted fault caught. R-1 shows no new failure by name.
- **AC-2:** every planted fault in §5 is caught by its named test.
- **AC-3:** no published-language change; no Communication, Membership or Identity file changed; Organisation is read through ports only; no migration.
- **AC-4:** `EditorDesignation.php`, `FunctionalOfficeAuthorityCheck.php`, `CompetenceEvaluation.php` and D-361's rules are unchanged (the diff and R-1).
- **AC-5:** developer guide `developer_guide/governance/27_…` (number **reserved** for PBDIGIT-450; G-1b takes the next free number); evidence with `SHA256SUMS`, `php -v`, the harness command and the base commit.
- **AC-6:** an independent read-only review, then the Principal's acceptance.

## 7. Stop conditions
- A change to `EditorDesignation`, K-5, D-361's rules or `CompetenceEvaluation` seems necessary.
- A migration, index or table seems necessary.
- Any file outside §8.
- `UnitsAsAt` cannot answer for `effectiveOn` or d.
- The superset cannot be made fail-closed.
- A RED fails for another reason, or Step 0 breaks an existing test.
- Anything would need publishing, or Communication would call this evaluation.
- A business question that D-158, D-351 or D-551 does not settle.

## 8. Exact file allowlist
**Production:**
- `app/Contexts/Governance/Domain/Organisational/PartType.php` (one case);
- `…/Domain/Organisational/SeriesEstablishment.php` (new);
- `…/Domain/Organisational/Violation.php` (one case; **two** under Q-450-3 (c));
- `…/Domain/Organisational/Resolution.php` (one check);
- `app/Contexts/Governance/Application/Organisational/NewsletterSeriesStatus.php` (new);
- `…/SeriesStatusAnswer.php` (new);
- `…/SeriesStatusVerdict.php` (new);
- `…/Ports/ResolutionRepository.php` (one method);
- `…/PartInput.php` (docblock);
- `app/Contexts/Governance/Infrastructure/Organisational/PostgresGovernanceStore.php` (one query method);
- `…/RoutedGovernanceStore.php` (one delegation).

**Tests:**
- `tests/Unit/Contexts/Governance/Domain/Organisational/SeriesEstablishmentTest.php` (new);
- `…/Domain/Organisational/ResolutionTest.php`;
- `tests/Unit/Contexts/Governance/Application/Organisational/RecordResolutionTest.php`;
- `…/NewsletterSeriesStatusTest.php` (new);
- `…/Doubles/InMemoryGovernanceStore.php`;
- `…/AttestationReadSideTestCase.php` (double gains the method; no assertion change);
- `tests/Feature/Contexts/Governance/Organisational/PostgresPackageAttestationsTest.php` (likewise);
- `…/PostgresSeriesEstablishmentTest.php` (new);
- `tests/Architecture/NewsletterSeriesStatusUnpublishedTest.php` (new).

**Additionally, only under Q-450-3 (c):**
- `…/Application/Organisational/Ports/OrganisationRootUnit.php` (new);
- `…/Application/Organisational/RecordResolutionHandler.php` (the root check; constructor gains the port);
- `…/Infrastructure/Organisational/OrganisationRootUnitFromOrganisation.php` (new);
- `…/Infrastructure/Organisational/GovernanceOrganisationalServiceProvider.php` (one binding);
- `tests/Unit/Contexts/Governance/Infrastructure/Organisational/OrganisationRootUnitFromOrganisationTest.php` (new; G-1's G-T10 adapter part, moved forward);
- the two other constructors of `RecordResolutionHandler`: `tests/Unit/Contexts/Governance/Application/Organisational/CompetentBasisTest.php` and `tests/Feature/Contexts/Governance/Organisational/PostgresDecisionTransactionRaceTest.php` (constructor argument only; no assertion change).

G-1's §8 then drops these entries (G-1a reuses them).

**Docs and records:** the guide 27 and its index; evidence under `docs/publicdigit/governance/evidence/<date>-pbdigit450/`; this plan; the backlog file; the register entry at acceptance; CONTEXT; the session log. **Nothing else.**

## 9. Evidence and environment
- A dedicated worktree and branch, `governance/pbdigit450`, from the then-current `election-flow-updated` HEAD, located under `/home` (not `/tmp`). Never test in the main tree.
- PostgreSQL only through the isolated harness; never `migrate:fresh`/`migrate:refresh` on a development database; synthetic data.
- Restore `bootstrap/cache/services.php` after runs.
- Each run recorded with HEAD, the command, the exit status and the output. The Architecture baseline is compared by name.
- No push, no merge without a separate GO.

## 10. Open questions for the Principal (with recommendations)
| # | Question | Options | Recommendation |
|---|---|---|---|
| Q-450-1 | Refuse a `designate-editor` part at recording when its series has no establishment? | (a) no — answer-time composition; D-361 unchanged; (b) yes — changes D-361's rules | **(a)** |
| Q-450-2 | Capacities in R1 | (a) refuse a present, non-empty `capacities` at recording; (b) record without interpreting; (c) model now | **(a)** — D-351 (5) puts the named capacities in Release 2; D-158 :64 makes them part of a decided series; fail closed |
| Q-450-3 | Keeping R1 root-only (D-351 (3)) | (a) record any unit id; only the root is ever asked in R1 — **this admits non-root establishments, contradicting D-351 (3) and the backlog stub; not recommended**; (b) recording-time check "unit active on the decision day" through `UnitsAsAt` — root-only today only because the interim adapter knows only the root, and it silently widens at Organisation S4; (c) **recording-time root check** through the `OrganisationRootUnit` port (G-1's designed port, moved forward), in `RecordResolutionHandler` | **(c)** — faithful to D-351 (3) and permanent until a Release-2 decision; it costs four production files and three test files (§8), and G-1a reuses the port |
| Q-450-4 | Several establishments of the same series and unit | (a) all are kept; the answer is existential, and the cited witness is the earliest by (`effectiveOn`, `resolutionRef`, `partRef`) — **this is not D-397's forbidden selection** (§4.2), which the Principal confirms; (b) refuse a second one at recording | **(a)**, with the Principal's confirmation of the existential reading |
| Q-450-5 | Must the deciding organ be a *committee* specifically? | (a) as for designations: the part's competence evaluation is the test; (b) an organ-kind check — a new authority rule → stop | **(a)** |
| Q-450-6 | `create-office` also names a series and unit (it creates the `newsletter-editor(seriesRef, unitScope)` office). Must it be preceded by, or combined with, an establishment? | (a) no — creating the office is a separate act; G-1's composed answer already requires the establishment for any authority; (b) refuse `create-office` for a newsletter-editor office whose series has no establishment — a new rule on `create-office` | **(a)** — the answers are protected by D-551's composition; (b) would change an existing part type's rules |

## 11. Sequencing
1. This plan → independent review (done: REVISE, applied) → **the Principal's acceptance and rulings Q-450-1 … 6** → a **separate implementation GO**.
2. Implementation (Step 0, then strict TDD) → independent review → acceptance (a register D-entry).
3. Then **separate** GOs for G-1a and G-1c, consuming `NewsletterSeriesStatus::evaluateWithin` within their single close (and, under Q-450-3 (c), the port built here).
4. C-2 after O-1, all of G-1 and PBDIGIT-450 are accepted.

## 12. Progress
- [x] Sources verified at `68aa6ecc9`; risk tier R2; Rev 1.
- [x] Independent read-only review of Rev 1: REVISE (PR450-1 … 11).
- [x] Rev 1.1.
- [ ] The Principal's acceptance and rulings Q-450-1 … 6.
- [ ] The Principal's implementation GO.

## 13. Traceability
D-158 (:28, :55, :64) · D-351 (3)/(5) · D-551 · D-58 · D-60 · D-361 · D-357 · D-366 · D-397 · D-400 (`8d51e362d`) · D-443 · D-297 · D-408 · G-1 plan Rev 2.7 §4, §8, G-T10, G-T11 · CLAUDE.md Rule 9 · backlog stub `docs/publicdigit/backlog/PBDIGIT-450-governance-newsletter-series-establishment-decision.md`.

## 14. Traceability of the independent review of Rev 1 (PR450-1 … PR450-11)
| Id | Rev 1.1 |
|---|---|
| PR450-1 (major) | `seriesOf` as the single reader; "matching part" defined; the `btrim`/non-string/absent superset; T-4 and T-6 padded cases |
| PR450-2 (major) | `is_scalar` guards, no bare casts; the capacities rule defined; T-1/T-6 array/object cases |
| PR450-3 (major) | canonical lower-case UUID unit; malformed checked before reads; T-1/T-4 cases |
| PR450-4 (major) | Ended only if active on `effectiveOn` and not on d; `scope-unit-not-active`; `ActiveUnitsMismatch` checked |
| PR450-5 (major) | D-351 (3)/(5) cited; Q-450-3 re-posed, (c) recommended; Q-450-6 `create-office`; Q-450-2 cites D-351 (5) |
| PR450-6 | the precedence table a–h, the witness key, `effectiveOn`, the reasons; Unknown-over-Established stated as deliberate |
| PR450-7 | D-397 not cited as support; the existential reading, put to the Principal under Q-450-4 |
| PR450-8 | the read-after-close argument |
| PR450-9 | Step 0 skeleton declared; behavioural REDs only; T-7 import check left to the purity test |
| PR450-10 | planted faults completed; each mapped to one named test |
| PR450-11 | guide number 27 reserved |
