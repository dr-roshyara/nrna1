# PBDIGIT-450: Governance — the committee decision establishing a newsletter series, and its internal status evaluation — EP-01 plan, Rev 1.4

- **Status:** **PROPOSED, Rev 1.4 — plan only, NOT AUTHORISED for implementation.** The independent review of **Rev 1.3** (the Principal's review of 2026-12-11 commissioned it, with Findings A–E) returned **REVISE (R13-1 … R13-10)**; all are applied (§17). A short re-check of the Rev 1.4 rows follows (§17). Rev 1.3 status: The independent review of **Rev 1.2** (the first review of the revised plan; it confirmed the temporal diagnosis from the code) returned **REVISE (R12-1 … R12-10)**; all 10 findings are applied (§16). Rev 1.3 has **not** been re-reviewed; a short re-check of the changed rows is offered (§12). Rev 1.2 status: Rev 1.2 answers the Principal's review of 2026-12-11 (PR3-1 … PR3-3, §15): the temporal semantics are verified in code and corrected (§4.2a, **Q-450-7**). The independent review covers **Rev 1.2 itself**. Rev 1.1 status: Prepared under the Principal's instruction "D-551 and Newsletter R1 next gates", Part C (2026-12-11).
  - The independent review of Rev 1 returned **REVISE** (PR450-1 … PR450-11); all 11 findings are applied (§14).
  - **Next:** the Principal accepts the plan and rules Q-450-1 … Q-450-7; then a **separate implementation GO**. Strict TDD first.
- **Owner:** Session A (Governance context, PublicDigit).
- **Risk tier:** **R2** (EP-01 plan required) — `npm run engineering-path:classify` on the §8 production paths, 2026-12-11. Domain and Application paths are R2; `PostgresGovernanceStore.php` and `RoutedGovernanceStore.php` are R1. Reclassify if Q-450-3 (c) adds paths (all are R1/R2).
- **Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)**
- **Decision basis:** **D-551** (Q-G1-3 (c); PBDIGIT-450 is a prerequisite of G-1a and G-1c), D-158, D-351 (3)/(5), D-58, D-60, D-361, D-357, D-366, D-397, D-297, D-408.

| Rev | Date | Change |
|---|---|---|
| 1.4 | 2026-12-11 | Independent review of Rev 1.3: REVISE (R13-1 … 10, §17): `seriesOf` accepts **strings only**; T-6c (with T-4b, T-6b) mandatory in AC-1 and §8; the Step 0 skeleton returns a declared sentinel (no exception) so every RED is an assertion failure; the phantom G-T11 citation replaced by G-1 Rev 2.8's G-T12 and a §11 gate; (c)'s comparison, scope and limits specified; corruption poisoning stated and tested; an untrimmed `seriesRef` input refused; transaction citations corrected; absent-series SQL clause |
| 1.3 | 2026-12-11 | Independent review of Rev 1.2: REVISE (R12-1 … 10, §16). The close–read window is **tested** (T-6c, the GB-4 seam); **Q-450-7 re-posed with a strict option (c) that needs no migration** (re-read the head after the evidence reads; fail closed), now recommended for the authority answers; the decision-log join removed. One trim set shared by PHP and SQL; the witness and Ended rules made existential across parts; regex `\z`; the GB-4 asymmetry stated; T-6b RED stated; sources re-verified at `48f18afc8`; Q-450-6/7 order; the GO record corrected |
| 1.2 | 2026-12-11 | The Principal's review (§15): **§4.2a temporal semantics verified against the code and corrected.** `closedThrough` is a *completeness* bound, not a visibility bound; the evidence read is not bounded by it — identically for K-5; no stored answer is recomputed (D-357). Rev 1.1's read-after-close argument withdrawn. **Q-450-7** added (accept and state, or a Governance-wide bounded read — backlog PBDIGIT-451). New tests T-4b (as known now) and T-6b (completeness). Q-450-6 carried into the GO request |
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

## 2. Sources (verified 2026-12-11 at `68aa6ecc9`; re-verified at `48f18afc8` — no `app/` or `tests/` change between the two)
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
  - **`seriesOf(array $content): ?string`** is the single series reader, used both by `fromPart` and by the Application evaluation (PR450-1). It returns the value only if it **`is_string`** (R13-1: the contract types part content as `array<string,string>` — `PartInput.php:10`, `Part.php:10,17` — and every series parameter is a `string`, `PositionKind.php:27`, `FunctionalAct.php:25`; nothing enforces it at run time, so a JSON number or boolean is **not** cast: `42` must never become series "42"), **trimmed with the explicit set `" \t\n\r\0\x0B"`** — the same set the SQL narrowing uses (`btrim(x, E' \t\n\r\x0B')`; PostgreSQL text cannot hold `\0`, so the sets are equivalent for stored values; R12-3); it returns null for a missing, **non-string** (number, boolean, null, array, object) or empty-after-trim value — refused at recording (`SeriesEstablishmentIncomplete`) and Unknown when read.
  - **`fromPart(Part): ?self`** returns null when:
    - the part has another type;
    - `seriesOf` is null;
    - `unit` is not a scalar, or is not a **canonical lower-case UUID** after the same trim (`/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\z/` — **`\z`, not `$`**, so a trailing newline never passes; the form `UnitRef::of` produces; PR450-3, R12-7). `establishes` compares the **trimmed** stored unit with the asked unit; `evaluateWithin`'s input check applies the same regex **without** trimming (an untrimmed input is malformed);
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
1. **Malformed input, before any read** (D-551 Q-G1-7 (a)) → `\InvalidArgumentException`, value-free: `seriesRef` empty, **or not equal to its own trim** (an untrimmed input is malformed, exactly as for the unit; K-5 compares untrimmed, `FunctionalAct.php:40`; R13-7), or `unitId` not a canonical lower-case UUID.
2. **Boundary not closed** → `\LogicException`. The evaluation never closes the boundary; the caller closes once (D-366; G-1 Rev 2.7 §4).
3. **Candidates:** `findResolutionsEstablishingSeries($organisation, $seriesRef)` (a superset, §4.3). Then, part by part, keep the parts of type `EstablishNewsletterSeries` whose **`seriesOf(content)` is null** (unreadable) **or equals `$seriesRef`** (already proven trimmed by step 1).
   - **Consequence, stated (R13-6):** an unreadable part matches **every** requested series, so **one** unreadable establishment makes the answer **Unknown for every series of that organisation**. Through the application such a part cannot be recorded (`fromPart` null → refused at recording), so it arises only from direct database corruption; resolutions are immutable and no correction path exists in R1, so the effect is **permanent until repaired by an operational act outside this story**. This is the GB-4 fail-closed rule, kept for R1; weakening it is a Principal decision, not proposed here. *These are the "matching parts".*
4. **Verdict, in this exact precedence:**

| Step | Condition | Verdict | Reason |
|---|---|---|---|
| a | any matching part with `fromPart` null | **Unknown** | `establishment-unreadable` |
| b | no matching part names this unit | **NotEstablished** | `no-establishing-decision` |
| c | parts name the unit, but none is in effect on d (`effectiveOn` > d) | **NotEstablished** | `decision-not-yet-in-effect` |
| d | parts are in effect, but none `isAuthorising()` | **NotEstablished** | `competence-not-established` |
| e | otherwise, the **counting parts** are those in effect and authorising; a counting part is **valid** if its unit is in `UnitsAsAt::asAt($organisation, $part->effectiveOn)` — **checked for every counting part, not only the earliest** (R12-4) | see f–h | — |
| f | no counting part is valid | **NotEstablished** | `scope-unit-not-active` (a typo or a future unit is never "Ended"; PR450-4) |
| g | some part is valid, and the unit is **not** in `UnitsAsAt::asAt($organisation, $day)` | **Ended** | `scope-unit-ended` (D-158 :55) |
| h | otherwise | **Established** | null |

**The witness** (Ended or Established) is the **earliest valid** part by (`effectiveOn` ordinal, then `resolutionRef` by `strcmp`, then `partRef` by `strcmp`).

- **Unknown dominates Established, deliberately.** The GB-4 fail-closed rule: unreadable evidence of this series is never ignored. This differs from K-5, which returns Authorised at the first valid term (`FunctionalOfficeAuthorityCheck.php:74`) (PR450-6).
- **`UnitsAsAt` answers are checked:** organisation and day must equal the request, otherwise `GovernanceRuleViolation(ActiveUnitsMismatch)`, the `Organ.php:263` precedent. `NotTheRoutedOrganisation` and infrastructure exceptions **propagate**: an infrastructure failure is never a refusal.
- **The witness is not a selection between competing facts (PR450-7).** D-397 forbids automatically selecting among attestations, where a consumer must never choose silently. Here the question is **existential** — does *any* competent, in-effect decision establish S at U? The verdict depends only on whether **some** part is valid (rows e–h are evaluated over all counting parts); the witness is only the part *cited*, by a total, deterministic order. Whether that suffices is the Principal's point under Q-450-4.
- **Reading after the close:** see §4.2a (Rev 1.2). Rev 1.1's argument here was not proven and is withdrawn.

**`SeriesStatusAnswer`** (new, internal):
- `verdict`, a **`SeriesStatusVerdict`** backed enum: `established` | `not-established` | `ended` | `unknown`;
- `reason` (as in the table);
- `closedThrough`;
- for Established and Ended: `resolutionRef`, `partRef`, and **`effectiveOn`** — the witness's effective-day ordinal (renamed from `establishedOn`).

There is no personal data.

**The port:** `Ports\ResolutionRepository::findResolutionsEstablishingSeries(TenantId $organisation, string $seriesRef): list<Resolution>`. It returns **a superset that cannot hide a matching part**, §4.3.

**`PartInput`:** docblock only. `RecordResolutionHandler.php:64` maps any value through `PartType::tryFrom`.

### 4.2a Temporal semantics — verified against the code (Rev 1.2; the Principal's review PR3-2)
**Facts (2026-12-11, HEAD `48f18afc8`):**
1. **The close.** `KnowledgeBoundaryQuery::asKnownNow` (`app/Contexts/Governance/Application/Organisational/KnowledgeBoundaryQuery.php`) closes, then reads `governanceClosedThrough`. It is "closed only when the committed boundary reaches the moment the question arrived: after it, nothing can still be recorded at or before that moment (A-01)". `RecordingAtOrBeforeBoundaryRefused` enforces this at recording.
2. **The read is outside the close.** `PostgresGovernanceKnowledge::closeThenRead` runs **outside any transaction** (it throws if one is open). Every later evidence read (`findResolution`, the position reads, and the planned `findResolutionsEstablishingSeries`) is a **separate statement**, at the default isolation, filtered by organisation and id or kind only.
3. **No recording time on a resolution.** `gov_resolutions` has **no recording-time column** (migration `2026_11_19_400100…`:81-92). The time lives in `gov_decision_log`/`gov_recordings`, with no column linking it to the resolution row.
4. **K-5 behaves the same.** `FunctionalOfficeAuthorityCheck::check` closes, then reads tenures and resolutions with the same unbounded statements. **This is verified in code, not assumed** (Rev 1.1 asserted it).
5. **D-357 (Q-S3D-2 A):** queries answer only for τ = the query moment; an earlier knowledge state is **refused** (`HistoryNotKept`); "consumers store the answer they act on". D-366: one close per answer.

**Consequences:**
- **(i) `closedThrough` is a completeness bound, not a visibility bound.** Everything recorded at or before the question's moment *is* visible. A part committed **after** the close but **before** the read *may* also be visible. Such a part has a recording time greater than `closedThrough`.
- **(ii) This can turn an answer positive.** A part committed in that window can make the answer Established, so an answer stamped `closedThrough = X` may rest on evidence recorded after X. The window runs from the close until the **caller's last evidence read**. It is caller-controlled, not inherently short: `KnowledgeBoundary` is a value with a public `closed(int)` factory and carries **no organisation and no age**, so `evaluateWithin` can check only `isClosed()` (R12-2). `UnitsAsAt` (Organisation's answer) is not bounded by the boundary at all. **Rev 1.1's claim that it is sound because nothing can be revoked is withdrawn:** that argument ignored the positive direction.
- **(iii) No stored or historical answer is ever recomputed.** Governance keeps no history: D-357 refuses an earlier knowledge state, and a consumer stores the answer it acted on, with its `closedThrough` (C-2 stores the authority answer with the issue, D-367). A **new** query about a **past** day d, made after a later establishment, answers Established. That is the intended "as known now about day d" meaning, not a change to an earlier answer; T-4b proves it.
- **(iv) Compatibility.** The behaviour is compatible with D-357's "τ = the query moment", because the read happens at or after that moment. It is **not exactly** what the docblock sentence "the current state is the knowledge as at it" suggests: that sentence holds for completeness only. **The same imprecision already exists in K-5** (`FunctionalOfficeAuthorityCheck.php:54` closes; `:61`, `:69`, `:98` read through `PostgresGovernanceStore.php:57`, `:82`, `:90`, all unbounded) **and in every Governance query.**
- **(v) The asymmetry with GB-4 (R12-8).** For attestations, post-close evidence can only *add a refusal* (a conflict), and `PackageAttestationReader.php:19-20` argues soundness from exactly that. Here post-close evidence can only *add Established*: the permissive direction. GB-4's argument is the one Rev 1.2 withdrew for this story; it does not transfer.

**The options (Q-450-7; re-posed in Rev 1.3, R12-2):**
- **(a)** Accept and state: "complete through `closedThrough`; may include evidence recorded between the close and the read", as K-5 does today.
- **(b)** A per-resolution recording time (**a migration**) and reads filtered by `≤ closedThrough`, Governance-wide. *Rev 1.2's "join through the decision log" is removed: no column links a resolution to its log entry, so no join is possible without a migration.*
- **(c) — no migration; recommended for the authority answers.** **After its last evidence read, the closing caller re-reads the decision-log head.** If `last_recorded_at` is later than `closedThrough`, something was recorded during the window, and the answer is **Unknown** (`knowledge-moved-during-read`), never a guess; the caller may simply ask again.
  - **Why it is sound under READ COMMITTED:** a recording writes its resolution **and** updates the head in **one** transaction (the body `PostgresGovernanceStore.php:228-262` runs inside `transaction($body)` at `:270`, or inside `decide()`'s `beginTransaction` at `:151`; R13-8). Any post-close resolution the evidence reads saw is therefore reflected in a head read made afterwards (READ COMMITTED: each statement takes a new snapshot; `last_recorded_at` is monotone, the `regressed` guard `:238`).
  - **The exact comparison (R13-5):** against the **caller's** integer `closedThrough` (epoch microseconds), never the head's current `closed_through` (later closes move it): `SELECT (extract(epoch FROM last_recorded_at) * 1000000)::bigint > ?` — the closer's own conversion (`GovernanceDecisionLogCloser.php:73`; numeric on PostgreSQL ≥ 14), **never** `to_timestamp(double)`. **Strict `>` is exact:** a commit is refused at `clock_timestamp() <= closed_through` under the head lock (`PostgresGovernanceStore.php:234-239`), and a close meeting a locked head returns the older committed value (`GovernanceDecisionLogCloser.php:53, :68`), so no post-close recording can equal `closedThrough`; `last_seq` is not needed. Other closes move only `closed_through`, so they cause no false Unknown.
  - **Order:** the re-check is the closer's **last** Governance read — after the designation reads (a1) and after `evaluateWithin`.
  - **The cost:** any recording **of the same organisation** in the window — related or not — yields Unknown (fail closed; per organisation, other organisations unaffected); its frequency depends on that organisation's recording rate.
  - **What it does not cover (R13-5, the Principal's point 3):** Organisation's reads (`UnitsAsAt`, the root unit) are **outside** the Governance decision log and in no snapshot with the boundary (`UnitsAsAt.php:11-20`: no boundary parameter). Today they are pure derivations with no database read (`InterimRootUnitsAsAt.php:36-45`, `RootUnitIdentity.php:15-25`), so there is no exposure in R1. **After Organisation S4** they are not covered by the head re-check; no cross-context snapshot is claimed.
  - **Where it lives:** in the **closer**, not in `evaluateWithin` — for Newsletter R1 that is **G-1a and G-1c** (they close once, D-366). It needs one read method on the `GovernanceKnowledge` port, its adapters and the port's test doubles — **specified in G-1 Rev 2.8** (G-T12); the Governance-wide application to K-5, K-7 and T-1 is **PBDIGIT-451**.
  - **Its consequence:** in that rare window, G-1a may answer Unknown where K-5 alone would answer Authorised. G-T1's equality then holds outside the window, and Communication never consumes K-5 (D-551).

**For this story,** under every option: `evaluateWithin` stays a pure evaluation over the evidence it reads (it cannot see the head); T-6c pins that it **does** see post-close evidence, so the closer's obligation under (c) is explicit and testable.

**Tests added:**
- **T-4b** (`NewsletterSeriesStatusTest`, unit; behavioural): about a past day d, ask → NotEstablished; record an establishment with `effectiveOn` ≤ d; ask again → Established. The first `SeriesStatusAnswer` value is unchanged (answers are immutable values; nothing recomputes them). *RED: after Step 0 the skeleton answers Unknown/`skeleton`, so the first assertion (`not-established`) fails as an assertion.*
- **T-6b** (`PostgresSeriesEstablishmentTest`, PostgreSQL; completeness): an establishment committed **before** `asKnownNow` is always visible to `evaluateWithin` with that boundary. *RED (R12-9): after Step 0 the Postgres store returns `[]`, so the assertion `verdict === established` fails.*
- **T-6c** (`PostgresSeriesEstablishmentTest`, PostgreSQL; **the close–read window, deterministic**, R12-1): through the repository seam used by `PostgresPackageAttestationsTest.php:266-300`, commit an establishment **after** `asKnownNow` and **before** `findResolutionsEstablishingSeries` runs; assert the evaluation **sees** it (Established, with the earlier `closedThrough`). This pins the evaluation's unbounded read, which the closer must answer for under Q-450-7 (c), or accept under (a). *RED: after Step 0 the store returns `[]` and the skeleton answers Unknown/`skeleton`, so the assertion `verdict === established` fails.* The T-6, T-6b and T-6c REDs are recorded **after T-4 is green** (the real evaluation over the skeleton store), so they fail for the store, not for the evaluation. Under Q-450-7 (c), the closer's fail-closed re-check is **not** tested here: it is G-1 Rev 2.8's **G-T12** (R13-4).

### 4.3 Infrastructure (`app/Contexts/Governance/Infrastructure/Organisational/`)
- **`PostgresGovernanceStore::findResolutionsEstablishingSeries`:** resolutions of `organisation_id` with an `establish-newsletter-series` part where:
  - `btrim(part->'content'->>'series', E' \t\n\r\x0B') = ?` with the bound argument already trimmed by the same set in PHP (R12-3);
  - **or** `jsonb_typeof(part->'content'->'series')` is not `'string'`;
  - **or** `part->'content'->'series' IS NULL` (absent; not the `?` operator, which also matches a JSON array containing the string `"series"`; R13-9).

  So a padded, mistyped or missing series is always returned, and the reader decides (PR450-1). The order is deterministic; there is no migration, table or index.
- **`RoutedGovernanceStore`:** routed delegation.
- **Q-450-3 (c) only:** `OrganisationRootUnitFromOrganisation` (adapter → `RootUnitIdentity::rootUnitId`) and its binding in `GovernanceOrganisationalServiceProvider` — the design G-1 Rev 2.7 §4 already specified, moved forward and reused by G-1a.

### 4.4 Who records in R1
The existing `RecordResolution` use case. **Under Q-450-3 (c), `RecordResolutionHandler` refuses an establishment whose unit is not the organisation's root unit** (Application check through the `OrganisationRootUnit` port, before the Domain record; a new `Violation::SeriesScopeNotRoot`). It works like `EstablishOrganHandler`'s `UnitsAsAt` read and adds no Domain read.

## 5. Tests — strict TDD first
**Step 0, declared skeleton (PR450-9) — no behaviour, no RED claimed, committed to the worktree before the first RED:**
- the `PartType` case;
- an empty `SeriesEstablishment` with `fromPart` returning null;
- `NewsletterSeriesStatus::evaluateWithin` returning a **declared sentinel** — `SeriesStatusAnswer` Unknown with reason **`skeleton`** — and doing nothing else (no read, no input check, no boundary check) (R13-3). No test expects the reason `skeleton`, and **every Unknown assertion in T-4 and T-6 asserts the reason too** (`establishment-unreadable`, never the verdict alone; re-check F3), so every T-4/T-4b assertion on (verdict, reason, witness) **fails as an assertion**, never as a PHPUnit error; the malformed-input and not-closed cases fail because **no exception is thrown**;
- `SeriesStatusAnswer` and `SeriesStatusVerdict`;
- the new interface method, with the **five** implementations (Postgres, Routed, InMemory, the anonymous doubles at `AttestationReadSideTestCase.php:97` and `PostgresPackageAttestationsTest.php:278`) returning `[]`.

The skeleton exists so that every RED below fails **on an assertion about behaviour**, never on a missing class or a fatal error. The full existing suites must stay green after Step 0; that is recorded.

**Then each row:** a recorded RED (command; HEAD plus "uncommitted changes"; exit status; the failing assertion with its intended reason) → the minimum GREEN → refactoring only while green. A RED failing for another reason stops the slice.

| # | Test (file) | Behaviour proven |
|---|---|---|
| T-1 | `SeriesEstablishmentTest` (Unit Domain, new) | **Accepted and refused fields:** both fields → value; `series`/`unit` missing, empty, whitespace, **JSON array or object, number (`42`), boolean (`true`, `false`) or null** → null (no exception), and through `Resolution::record` → `SeriesEstablishmentIncomplete` (R13-1); `unit` upper-case, non-UUID or `"<uuid>\n"` (trailing newline, after trim allowed; an untrimmed **input** to `evaluateWithin` with a trailing newline → `InvalidArgumentException`) → as specified (R12-7); `capacities` absent, `null`, `''` or `[]` → value; `capacities` `['x']`, `{}`-with-keys or `'board'` → null. **Matching:** `seriesOf` trims; `establishes` compares the series byte-wise and the unit exactly |
| T-2 | `ResolutionTest` (extended) | refuses an incomplete establishment (`SeriesEstablishmentIncomplete`); accepts a complete one; accepts an establishment **and** a designate-editor part for the same series in one resolution; reconstitution of a stored incomplete part does not throw |
| T-3 | `RecordResolutionTest` (extended) | `'establish-newsletter-series'` recorded end to end through `PartInput`; incomplete forms refused. **Under Q-450-3 (c):** a non-root unit is refused (`SeriesScopeNotRoot`) and the root accepted |
| T-4 | `NewsletterSeriesStatusTest` (Unit Application, new; in-memory store; a `UnitsAsAt` double honouring `UnitsAsAtContractTestCase`) | **one case per row a–h**; *a designate-editor part alone → NotEstablished*; **Ended** (active on `effectiveOn`, inactive on d) **through the real evaluation and the real port interface**; **an earlier part whose unit was inactive on its `effectiveOn` plus a later valid part → Established, the later part cited (R12-4)**; **a never-active unit → NotEstablished `scope-unit-not-active`, not Ended**; **padded stored series `" S "` → Established**; **witness order** (two counting parts → the earlier `effectiveOn`; equal days → `strcmp` order); **Unknown beats Established** (one unreadable plus one valid part); `ActiveUnitsMismatch` for a double answering another organisation or day; boundary not closed → `LogicException`; malformed series or non-canonical unit → `InvalidArgumentException` with **zero** repository or units calls (call-counting doubles); an infrastructure exception from `UnitsAsAt` propagates |
| T-5 | Tenant isolation (`NewsletterSeriesStatusTest`, its own named test) | an establishment in A never establishes in B, even with the same series and A's unit id; B's `UnitsAsAt` is consulted for B (Rule 9, two `TenantId`s) |
| T-6 | `PostgresSeriesEstablishmentTest` (Feature, new; `GovernancePostgresTestCase`; the isolated harness only) | through the real store: found; another series and another organisation not found (**its own named test for the `organisation_id` filter**); padded `" S "`, **tab- and newline-padded `"\tS\n"`** found (R12-3); number-, boolean-, array- and object-typed `series` and an absent `series` are all returned (the superset), and the evaluation answers Unknown — **including when asked about a *different* series, "S2" (the poisoning, R13-6)**; content round-trips |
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
| SQL trims spaces only (`btrim(x)`) | T-6 tab/newline-padded series |
| evaluate only the earliest counting part for unit activity | T-4 "earlier part's unit inactive, later part's active → Established" |
| unit regex with `$` instead of `\z` | T-1 trailing-newline unit |
| compare the unit case-insensitively | T-1 upper-case unit |
| ignore `capacities` | T-1 capacities |
| drop the `organisation_id` filter | T-6 organisation test |
| drop the non-string clause | T-6 superset test |
| move `SeriesStatusAnswer` into `PublishedLanguage\` | T-7 |

**The stated limit:** Ended cannot occur in live R1, because the root never leaves `UnitsAsAt`. It is proven through the port double on the real evaluation path, and G-1's G-T11 (the establishment composition) reuses that seam.

## 6. Acceptance criteria
- **AC-1:** Step 0 is recorded with green suites. T-1 … T-6, **and T-4b, T-6b and T-6c — each mandatory, named, with a recorded RED** (R13-2), each have a recorded RED for the intended reason and pass. T-7 passes with its planted fault caught. R-1 shows no new failure by name.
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
- A strict temporal bound (Q-450-7 (b)) or any read-path change to the knowledge boundary appears necessary.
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
- `…/NewsletterSeriesStatusTest.php` (new; T-4, T-4b, T-5);
- `…/Doubles/InMemoryGovernanceStore.php`;
- `…/AttestationReadSideTestCase.php` (double gains the method; no assertion change);
- `tests/Feature/Contexts/Governance/Organisational/PostgresPackageAttestationsTest.php` (likewise);
- `…/PostgresSeriesEstablishmentTest.php` (new; T-6, T-6b, T-6c);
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
| **Q-450-7** (Rev 1.2; re-posed in Rev 1.3) | Temporal semantics (§4.2a): may an answer include evidence recorded between the knowledge-boundary close and the read? | (a) accept and state, as K-5 and every Governance query do today; (b) a per-resolution recording time (migration) and bounded reads, Governance-wide (PBDIGIT-451); **(c) no migration: the closing caller re-reads the decision-log head after its evidence reads and answers Unknown (`knowledge-moved-during-read`) if anything was recorded after `closedThrough`** — in G-1a/G-1c for Newsletter R1; Governance-wide via PBDIGIT-451 | **(c) for the composed authority answers (G-1a/G-1c)** — it closes the Governance window the Principal's review objects to, without a migration (Organisation's reads are not covered after S4, §4.2a); PBDIGIT-450's evaluation itself is unchanged under every option (T-6c pins its read); Governance-wide (c) or (b) later via PBDIGIT-451 |

## 11. Sequencing
1. This plan → independent review (done: REVISE, applied) → **the Principal's acceptance and rulings Q-450-1 … 7** → a **separate implementation GO**.
2. Implementation (Step 0, then strict TDD) → independent review → acceptance (a register D-entry).
3. **Gate (R13-4):** no GO for G-1a or G-1c before **G-1 Rev 2.8** (the head re-check, G-T12) is independently reviewed and, if Q-450-7 is ruled (c), accepted.
4. Then **separate** GOs for G-1a and G-1c, consuming `NewsletterSeriesStatus::evaluateWithin` within their single close (and, under Q-450-3 (c), the port built here).
5. C-2 after O-1, all of G-1 and PBDIGIT-450 are accepted.

## 12. Progress
- [x] Sources verified at `68aa6ecc9`; risk tier R2; Rev 1.
- [x] Independent read-only review of Rev 1: REVISE (PR450-1 … 11).
- [x] Rev 1.1.
- [x] Rev 1.2 (the Principal's review: temporal semantics, Q-450-7).
- [x] Independent read-only review of Rev 1.2: REVISE (R12-1 … 10).
- [x] Rev 1.3.
- [x] Independent review of Rev 1.3: REVISE (R13-1 … 10).
- [x] Rev 1.4; G-1 Rev 2.8.
- [x] Short re-check of the Rev 1.4 / G-1 Rev 2.8 rows: ACCEPT WITH CONDITIONS (F1–F8), applied (§18).
- [ ] The Principal's acceptance and rulings Q-450-1 … 7.
- [ ] The Principal's implementation GO.

## 13. Traceability
D-158 (:28, :55, :64) · D-351 (3)/(5) · D-551 · D-58 · D-60 · D-361 · D-357 · D-366 · D-397 · D-400 (`8d51e362d`) · D-443 · D-297 · D-408 · G-1 plan Rev 2.8 §4, §8, G-T10, G-T11, G-T12 · CLAUDE.md Rule 9 · backlog stub `docs/publicdigit/backlog/PBDIGIT-450-governance-newsletter-series-establishment-decision.md`.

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

## 15. Traceability of the Principal's review (2026-12-11, PR3-1 … PR3-3)
| Id | Rev 1.2 |
|---|---|
| PR3-1 Q-450-6 missing from the GO request | the GO request §5 now lists Q-450-1 … Q-450-7 with their exact questions (no ruling made by Session A) |
| PR3-2 temporal consistency | §4.2a: verified in code that the read is not bounded by `closedThrough`; it is a completeness bound; K-5 is identical; no stored answer is recomputed (D-357); Rev 1.1's argument withdrawn; Q-450-7; T-4b, T-6b; PBDIGIT-451 for a Governance-wide strict bound |
| PR3-3 an independent review of the revised plan | commissioned on **Rev 1.2** (Rev 1.1 plus the §4.2a correction), so the reviewed text is the text submitted; recorded in the review record |

## 16. Traceability of the independent review of Rev 1.2 (R12-1 … R12-10)
| Id | Rev 1.3 |
|---|---|
| R12-1 (major) | T-6c tests the close–read window deterministically (the GB-4 seam); "nondeterministic" removed |
| R12-2 (major) | Q-450-7 re-posed: (c) re-read the head, no migration — recommended for G-1a/G-1c; the decision-log join removed; caller-controlled window and organisation-less boundary stated; PBDIGIT-451 and GO-4 updated |
| R12-3 (major) | one trim set for PHP and SQL; tab/newline T-6 case; planted fault |
| R12-4 (major) | validity of the unit checked for every counting part; the witness is the earliest valid part; test and planted fault; the "same answer" claim corrected |
| R12-5 (major) | GO-4 now says the Rev 1.2 review happened with REVISE, and Rev 1.3 is not re-reviewed |
| R12-6 (major) | checksums recomputed after the final edit (GO request §1) |
| R12-7 | `\z` regex; the trimmed-unit comparison stated; trailing-newline cases |
| R12-8 | the GB-4 asymmetry stated (§4.2a (v)) |
| R12-9 | T-6b's RED stated |
| R12-10 | sources re-verified at `48f18afc8`; Q-450-6/7 order; backlog stub revision |

## 17. Traceability of the independent review of Rev 1.3 (R13-1 … R13-10; the Principal's Findings A–E)
| Id | Rev 1.4 |
|---|---|
| R13-1 (major; Finding B) | `seriesOf` strings only; numbers and booleans refused at recording, Unknown when read; T-1 and T-6 cases |
| R13-2 (major; Finding A) | AC-1 and §8 name T-4b, T-6b and T-6c as mandatory |
| R13-3 (major) | Step 0 skeleton returns Unknown/`skeleton` and throws nothing: every RED is an assertion failure; the not-closed and malformed cases have a RED |
| R13-4 (major; Finding E) | the phantom G-T11 citation replaced by G-1 Rev 2.8 G-T12; §11 gate |
| R13-5 (Finding D) | (c): strict `>` on the caller's integer `closedThrough` in bigint microseconds; last read; per organisation; Organisation reads not covered after S4 |
| R13-6 (Finding C) | poisoning stated (corruption only, permanent) and tested with a different series |
| R13-7 | untrimmed `seriesRef` input refused, as the unit |
| R13-8 | transaction citations `:270`, `:151` (also PBDIGIT-451) |
| R13-9 | absent series as `-> 'series' IS NULL` |
| R13-10 | PBDIGIT-451 constraint wording; G-1 status line |

## 18. Re-check of the Rev 1.4 rows and G-1 Rev 2.8 (independent, read-only): ACCEPT WITH CONDITIONS → applied
| Id | Applied |
|---|---|
| F1 (major) | G-T12: "recording in the window, then a second close, then the re-check → Unknown" catches the wrong-value fault; "later close only" stays the no-false-Unknown control |
| F2 | G-T11 table: "head moved → Unknown, dominates all" (only under (c)); G-T12 case with designation NotAuthorised |
| F3 | T-6 REDs after T-4 is green; every Unknown assertion also asserts the reason |
| F4 | the `>=` fault caught by a PostgreSQL equal-value case |
| F5 | G-T12 path `tests/Feature/Contexts/Governance/Organisational/` |
| F6 | citation `:234-239` |
| F7 | §13 cites G-1 Rev 2.8 and G-T12 |
| F8 | G-1 changelog row points to §17/§18 |

